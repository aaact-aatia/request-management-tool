<?php
/**
 * Client Survey Link Helper - Manual survey links for staff use when notifications are unavailable.
 */

require('sql.php');
/** @var mysqli $link */
require('includes/helpers.php');
require('emailController.php');

if (isset($_GET['lang']) && in_array($_GET['lang'], ['en', 'fr'], true)) {
    $_SESSION['lang'] = $_GET['lang'];
}

if (!isset($_SESSION['lang']) || !in_array($_SESSION['lang'], ['en', 'fr'], true)) {
    $_SESSION['lang'] = 'en';
}

$lang = $_SESSION['lang'];
$requestLanguage = $lang;
$langFile = require("lang/{$lang}.php");

require('includes/httpscheck.php');
require('includes/loggedincheck.php');

$triageId = 0;
if (!empty($_GET['erid'])) {
    $triageId = (int)base64_decode((string)$_GET['erid']);
} elseif (!empty($_GET['id'])) {
    $triageId = (int)$_GET['id'];
}

$status = '';
$request = null;
$actionStatus = '';

if ($triageId <= 0) {
    $status = 'failed';
} else {
    $sql = "SELECT id, requestid, title, clientfname, clientlname, clientemail, statusid, catalogueid, serviceid, subserviceid FROM tbltriage WHERE id = '$triageId' LIMIT 1";
    $result = mysqli_query($link, $sql);
    if ($result && mysqli_num_rows($result) > 0) {
        $request = mysqli_fetch_assoc($result);
    } else {
        $status = 'failed';
    }
}

$surveyEnabled = false;
if ($request !== null) {
    $requestLanguage = rmt_get_request_language($link, (int) $request['id'], $lang);
    $catalogueId = (int)$request['catalogueid'];
    $surveyResult = mysqli_query($link, "SELECT survey FROM tblcatalogue WHERE id = '$catalogueId' LIMIT 1");
    if ($surveyResult && mysqli_num_rows($surveyResult) > 0) {
        $surveyRow = mysqli_fetch_assoc($surveyResult);
        $surveyEnabled = ((int)$surveyRow['survey'] === 1);
    }
}

$encodedTriageId = $request !== null ? base64_encode((string)$request['id']) : '';
$encodedRequestPublicId = $request !== null ? urlencode('a11y-' . (string)$request['requestid']) : '';
$frLink = app_url('client-survey.php?lang=fr&erid=' . $encodedTriageId . '&reqid=' . $encodedRequestPublicId);
$enLink = app_url('client-survey.php?lang=en&erid=' . $encodedTriageId . '&reqid=' . $encodedRequestPublicId);

$returnTo = isset($_GET['return_to']) ? trim((string)$_GET['return_to']) : '';
$expectedEditRequestPath = app_path('/editrequest.php');
$isValidReturnTo = app_is_local_url($returnTo)
    && parse_url($returnTo, PHP_URL_PATH) === $expectedEditRequestPath;

if ($request !== null && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = isset($_POST['email_action']) ? trim((string) $_POST['email_action']) : '';
    $clientEmail = trim((string) ($request['clientemail'] ?? ''));

    if ($clientEmail === '') {
        $actionStatus = 'missing_email';
    } elseif ($action === 'send_resolved_email') {
        $requestTeamId = rmt_resolve_responsible_team_id(
            $link,
            (int) $request['catalogueid'],
            (int) ($request['serviceid'] ?? 0),
            (int) ($request['subserviceid'] ?? 0)
        );
        $templateId = app_notify_template_id('notification_generic');
        $category = rmt_notification_template_category('resolved');
        $senderId = isset($_SESSION['pid']) ? (int) $_SESSION['pid'] : 0;
        $senderName = '';
        if ($senderId > 0) {
            $senderRes = mysqli_query($link, "SELECT firstname, lastname FROM tblusers WHERE id = '$senderId' LIMIT 1");
            if ($senderRes && $senderRow = mysqli_fetch_assoc($senderRes)) {
                $senderName = trim(($senderRow['firstname'] ?? '') . ' ' . ($senderRow['lastname'] ?? ''));
            }
        }

        $resolvedContext = [
            'requestid' => (string) $request['requestid'],
            'client_fname' => (string) ($request['clientfname'] ?? ''),
            'client_lname' => (string) ($request['clientlname'] ?? ''),
            'assigned_by' => $senderName,
        ];
        if ($surveyEnabled) {
            $resolvedContext['survey_link_en'] = $enLink;
            $resolvedContext['survey_link_fr'] = $frLink;
        }
        $resolvedMessage = rmt_notification_message('resolved', 'client', $requestLanguage, $resolvedContext, $link, $requestTeamId, (int) ($request['serviceid'] ?? 0), (int) ($request['subserviceid'] ?? 0));

        $personalisation = [
            'requestid' => (string) $request['requestid'],
            'requesttitle' => (string) $request['title'],
            'client_fname' => (string) ($request['clientfname'] ?? ''),
            'client_lname' => (string) ($request['clientlname'] ?? ''),
            'notification_event' => 'resolved',
            'template_category_id' => $category['id'],
            'template_category_name_en' => $category['name_en'],
            'template_category_name_fr' => $category['name_fr'],
            'subject' => rmt_notification_subject('resolved', 'client', $requestLanguage, [
                'requestid' => (string) $request['requestid'],
            ], $link, $requestTeamId, (int) ($request['serviceid'] ?? 0), (int) ($request['subserviceid'] ?? 0)),
            'message' => $resolvedMessage,
        ];

        $teamRow = rmt_db_fetch_one($link, 'SELECT reply_to_id FROM tblteams WHERE id = ? AND status = 1 LIMIT 1', 'i', [$requestTeamId]);
        $replyToId = trim((string) ($teamRow['reply_to_id'] ?? ''));
        $sent = false;
        if (rmt_notification_should_send($link, (int) $request['id'], $requestTeamId, 'client', 'resolved', $clientEmail)) {
            $sent = sendEmail($clientEmail, $templateId, json_encode($personalisation), ['recipientType' => 'client', 'replyToId' => $replyToId]);
        }
        if ($sent) {
            if ($surveyEnabled) {
                $result3 = mysqli_query($link, "SELECT cssurvey FROM tbltriage WHERE id = '$triageId'");
                $row3 = $result3 ? mysqli_fetch_array($result3) : null;
                $surveySentCount = $row3[0] ?? 0;
                $updatedSurveySentCount = (empty($surveySentCount) ? 1 : ((int) $surveySentCount + 1));
                mysqli_query($link, "UPDATE tbltriage SET cssurvey = '$updatedSurveySentCount' WHERE id = '$triageId'");
            }

            $senderId = isset($_SESSION['pid']) ? (int) $_SESSION['pid'] : 0;
            if ($surveyEnabled) {
                rmt_log_client_survey_sent($link, (int) $request['id'], $senderId, $updatedSurveySentCount);
            }
            rmt_mark_resolved_email_sent($link, (int) $request['id'], $senderId);
            $actionStatus = 'resolved_sent';
        } else {
            $actionStatus = 'send_failed';
        }
    }

    if ($isValidReturnTo && $action === 'send_resolved_email') {
        $returnStatus = 'resolvedemailfailed';
        if ($actionStatus === 'resolved_sent') {
            $returnStatus = 'resolvedemailsent';
        } elseif ($actionStatus === 'missing_email') {
            $returnStatus = 'resolvedemailmissing';
        }

        $separator = (strpos($returnTo, '?') !== false) ? '&' : '?';
        header('Location: ' . $returnTo . $separator . 'status=' . urlencode($returnStatus));
        exit();
    }
}

$pageTitle = $langFile['client_survey_link_page_title'];
$pageDescription = '';
require_once 'includes/config.php';

include 'includes/template/head.php';
include 'includes/template/header.php';
?>
<main role="main" property="mainContentOfPage" class="container">
    <h1 property="name" id="wb-cont"><?= htmlspecialchars($langFile['client_survey_link_heading']) ?></h1>

    <?php if ($status === 'failed' || $request === null): ?>
    <section class="alert alert-danger">
        <h2><?= htmlspecialchars($langFile['client_survey_failed_heading']) ?></h2>
        <ul>
            <li><?= htmlspecialchars($langFile['client_survey_failed_message']) ?></li>
        </ul>
    </section>
    <?php else: ?>

    <h2>a11y-<?= htmlspecialchars((string)$request['requestid']) ?> - <?= htmlspecialchars((string)$request['title']) ?></h2>

    <p>
        <strong><?= htmlspecialchars($langFile['client_survey_link_survey_status_label']) ?>:</strong>
        <?= htmlspecialchars($surveyEnabled ? $langFile['client_survey_link_survey_status_enabled'] : $langFile['client_survey_link_survey_status_disabled']) ?>
    </p>

    <?php if (!$surveyEnabled): ?>
    <section class="alert alert-warning">
        <p><?= htmlspecialchars($langFile['client_survey_link_survey_disabled']) ?></p>
    </section>
    <?php endif; ?>

    <?php if ($actionStatus === 'resolved_sent'): ?>
    <section class="alert alert-success">
        <p><?= htmlspecialchars($langFile['client_survey_link_resolved_sent']) ?></p>
    </section>
    <?php elseif ($actionStatus === 'missing_email'): ?>
    <section class="alert alert-danger">
        <p><?= htmlspecialchars($langFile['client_survey_link_missing_email']) ?></p>
    </section>
    <?php elseif ($actionStatus === 'send_failed'): ?>
    <section class="alert alert-danger">
        <p><?= htmlspecialchars($langFile['client_survey_link_send_failed']) ?></p>
    </section>
    <?php endif; ?>

    <form method="post" action="<?= htmlspecialchars(app_url('client-survey-link.php?lang=' . urlencode($lang) . '&erid=' . urlencode($encodedTriageId))) ?>">
        <div class="form-group form-buttons">
            <button type="submit" class="btn btn-primary" name="email_action" value="send_resolved_email">
                <?= htmlspecialchars($langFile['client_survey_link_send_resolved']) ?>
            </button>
        </div>
    </form>

    <?php if ($surveyEnabled): ?>
    <p><?= htmlspecialchars($langFile['client_survey_link_intro']) ?></p>

    <div class="form-group">
        <p class="mrgn-tp-sm"><a href="<?= htmlspecialchars($frLink) ?>"><?= htmlspecialchars($langFile['client_survey_link_french']) ?></a></p>
    </div>

    <div class="form-group">
        <p class="mrgn-tp-sm"><a href="<?= htmlspecialchars($enLink) ?>"><?= htmlspecialchars($langFile['client_survey_link_english']) ?></a></p>
    </div>
    <?php endif; ?>

    <p>
        <a class="btn btn-default" href="<?= htmlspecialchars(app_url('viewrequest.php?lang=' . urlencode($lang) . '&erid=' . urlencode($encodedTriageId))) ?>">
            <?= htmlspecialchars($langFile['client_survey_link_back_request']) ?>
        </a>
    </p>
    <?php endif; ?>

    <?php include 'includes/template/page-details.php'; ?>
</main>
<?php
include 'includes/template/footer.php';
include 'includes/template/scripts.php';

mysqli_close($link);
?>