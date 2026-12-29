<?php
require('sql.php');
/** @var mysqli $link */
require('includes/httpscheck.php');
require('includes/helpers.php');
require('includes/loggedincheck.php');
require('emailController.php');

$lang = detectLanguage();
$t = require("lang/{$lang}.php");

if (!rmt_has_superadmin_access()) {
    header("Location: " . app_path("/gcnotify-settings.php?lang={$lang}&status=forbidden"));
    exit();
}

$pageTitle = $t['gcnotify_log_heading'];
$pageDescription = $t['gcnotify_log_intro'];
$filters = [
    'request_id' => trim((string) ($_GET['request_id'] ?? '')),
    'result' => trim((string) ($_GET['result'] ?? '')),
    'recipient' => trim((string) ($_GET['recipient'] ?? '')),
];
$allowedResults = ['sent', 'failed', 'disabled', 'missing_api_key', 'missing_configuration', 'redirect_skipped'];
if (!in_array($filters['result'], $allowedResults, true)) {
    $filters['result'] = '';
}

$records = [];
$groups = [];
$loadFailed = !rmt_gcnotify_delivery_log_ensure();
$totalRecords = 0;
$pageNumber = max(1, (int) ($_GET['page'] ?? 1));
$pageSize = 50;

if (!$loadFailed) {
    $conditions = [];
    $types = '';
    $params = [];
    if ($filters['request_id'] !== '') {
        $conditions[] = 'request_id LIKE ?';
        $types .= 's';
        $params[] = '%' . $filters['request_id'] . '%';
    }
    if ($filters['result'] !== '') {
        $conditions[] = 'result = ?';
        $types .= 's';
        $params[] = $filters['result'];
    }
    if ($filters['recipient'] !== '') {
        $conditions[] = '(intended_recipient LIKE ? OR final_recipient LIKE ?)';
        $types .= 'ss';
        $recipientPattern = '%' . $filters['recipient'] . '%';
        $params[] = $recipientPattern;
        $params[] = $recipientPattern;
    }
    $where = $conditions === [] ? '' : ' WHERE ' . implode(' AND ', $conditions);

    $groupExpression = "CONCAT(request_id, CHAR(31), event, CHAR(31), DATE_FORMAT(datecreated, '%Y-%m-%d %H:%i'))";
    $countRow = rmt_db_fetch_one(
        $link,
        "SELECT COUNT(*) AS total FROM (SELECT {$groupExpression} AS group_key FROM tblgcnotifydeliverylog{$where} GROUP BY {$groupExpression}) grouped",
        $types,
        $params
    );
    $totalRecords = (int) ($countRow['total'] ?? 0);
    $pageNumber = min($pageNumber, max(1, (int) ceil($totalRecords / $pageSize)));
    $offset = ($pageNumber - 1) * $pageSize;

    $statement = rmt_db_execute(
        $link,
        "SELECT {$groupExpression} AS group_key, l.id
         FROM tblgcnotifydeliverylog l"
        . $where
        . " GROUP BY {$groupExpression} ORDER BY MAX(l.datecreated) DESC, MAX(l.id) DESC LIMIT ? OFFSET ?",
        $types . 'ii',
        array_merge($params, [$pageSize, $offset])
    );
    $result = mysqli_stmt_get_result($statement);
    $groupKeys = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $groupKeys[] = (string) $row['group_key'];
    }
    mysqli_stmt_close($statement);

    if ($groupKeys !== []) {
        $keyPlaceholders = implode(', ', array_fill(0, count($groupKeys), '?'));
        $statement = rmt_db_execute(
            $link,
            "SELECT {$groupExpression} AS group_key, l.*, t.title
             FROM tblgcnotifydeliverylog l
             LEFT JOIN tbltriage t ON t.id = l.triageid
             WHERE {$groupExpression} IN ({$keyPlaceholders})
             ORDER BY l.datecreated DESC, l.id DESC",
            str_repeat('s', count($groupKeys)),
            $groupKeys
        );
        $result = mysqli_stmt_get_result($statement);
        while ($row = mysqli_fetch_assoc($result)) {
            $records[] = $row;
        }
        mysqli_stmt_close($statement);
    }

    foreach ($records as $record) {
        $groupKey = (string) $record['group_key'];
        if (!isset($groups[$groupKey])) {
            $groups[$groupKey] = [
                'request_id' => (string) $record['request_id'],
                'title' => (string) ($record['title'] ?? ''),
                'event' => (string) $record['event'],
                'audience' => (string) $record['audience'],
                'mode' => (string) $record['mode'],
                'datecreated' => (string) $record['datecreated'],
                'attempts' => [],
                'sent' => 0,
                'failed' => 0,
            ];
        }
        $groups[$groupKey]['attempts'][] = $record;
        if ((string) $record['result'] === 'sent') {
            $groups[$groupKey]['sent']++;
        } else {
            $groups[$groupKey]['failed']++;
        }
    }
}

$totalPages = max(1, (int) ceil($totalRecords / $pageSize));
$resultLabels = [
    'sent' => $t['gcnotify_log_status_sent'],
    'failed' => $t['gcnotify_log_status_failed'],
    'disabled' => $t['gcnotify_log_status_disabled'],
    'missing_api_key' => $t['gcnotify_log_status_missing_api_key'],
    'missing_configuration' => $t['gcnotify_log_status_missing_configuration'],
    'redirect_skipped' => $t['gcnotify_log_status_redirect_skipped'],
];
$filterQuery = http_build_query(array_filter(array_merge($filters, ['lang' => $lang]), static fn($value) => $value !== ''));

include 'includes/template/head.php';
?>
<?php include 'includes/template/header.php'; ?>
<main property="mainContentOfPage" class="container">
    <h1 property="name" id="wb-cont"><?php echo htmlspecialchars($t['gcnotify_log_heading']); ?></h1>
    <p><?php echo htmlspecialchars($t['gcnotify_log_intro']); ?></p>
    <p><a href="<?= htmlspecialchars(app_path('')) ?>/gcnotify-settings.php?lang=<?php echo urlencode($lang); ?>"><?php echo htmlspecialchars($t['gcnotify_log_settings_link']); ?></a></p>

    <?php if ($loadFailed): ?>
        <div class="alert alert-danger" role="alert">
            <p><?php echo htmlspecialchars($t['gcnotify_log_load_failed']); ?></p>
        </div>
    <?php else: ?>
        <section>
            <h2><?php echo htmlspecialchars($t['gcnotify_log_filters']); ?></h2>
            <form method="get" action="<?= htmlspecialchars(app_path('')) ?>/gcnotify-log.php" class="form-horizontal">
                <input type="hidden" name="lang" value="<?php echo htmlspecialchars($lang); ?>">
                <div class="form-group">
                    <label class="col-sm-3 control-label" for="request_id"><?php echo htmlspecialchars($t['gcnotify_log_filter_request']); ?></label>
                    <div class="col-sm-9">
                        <input class="form-control" id="request_id" name="request_id" type="search" value="<?php echo htmlspecialchars($filters['request_id']); ?>">
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-sm-3 control-label" for="recipient"><?php echo htmlspecialchars($t['gcnotify_log_filter_recipient']); ?></label>
                    <div class="col-sm-9">
                        <input class="form-control" id="recipient" name="recipient" type="search" value="<?php echo htmlspecialchars($filters['recipient']); ?>">
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-sm-3 control-label" for="result"><?php echo htmlspecialchars($t['gcnotify_log_filter_result']); ?></label>
                    <div class="col-sm-9">
                        <select class="form-control" id="result" name="result">
                            <option value=""><?php echo htmlspecialchars($t['gcnotify_log_all_results']); ?></option>
                            <?php foreach ($resultLabels as $value => $label): ?>
                                <option value="<?php echo htmlspecialchars($value); ?>" <?php echo $filters['result'] === $value ? 'selected' : ''; ?>><?php echo htmlspecialchars($label); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <div class="col-sm-offset-3 col-sm-9">
                        <button class="btn btn-primary" type="submit"><?php echo htmlspecialchars($t['gcnotify_log_apply']); ?></button>
                        <a class="btn btn-default" href="<?= htmlspecialchars(app_path('')) ?>/gcnotify-log.php?lang=<?php echo urlencode($lang); ?>"><?php echo htmlspecialchars($t['gcnotify_log_clear']); ?></a>
                    </div>
                </div>
            </form>
        </section>

        <section class="mrgn-tp-lg">
            <h2><?php echo htmlspecialchars($t['gcnotify_log_results']); ?></h2>
            <?php if ($groups === []): ?>
                <div class="alert alert-info"><p><?php echo htmlspecialchars($t['gcnotify_log_empty']); ?></p></div>
            <?php else: ?>
                <p><?php echo sprintf(htmlspecialchars($t['gcnotify_log_group_count']), $totalRecords); ?></p>
                <?php foreach ($groups as $groupIndex => $group): ?>
                    <?php
                    $groupId = 'gcnotify-group-' . preg_replace('/[^a-z0-9-]/i', '-', (string) $groupIndex);
                    $overallStatus = $group['failed'] === 0
                        ? $t['gcnotify_log_all_sent']
                        : ($group['sent'] === 0 ? $t['gcnotify_log_all_failed'] : $t['gcnotify_log_partial']);
                    $captionId = $groupId . '-caption';
                    ?>
                    <details class="panel panel-default mrgn-bttm-md">
                        <summary class="panel-heading">
                            <strong><?php echo htmlspecialchars($group['request_id']); ?></strong>
                            — <time datetime="<?php echo htmlspecialchars(date('c', strtotime($group['datecreated']))); ?>"><?php echo htmlspecialchars($group['datecreated']); ?></time>
                            — <?php echo htmlspecialchars($group['event']); ?>
                            — <strong><?php echo htmlspecialchars($overallStatus); ?></strong>
                            (<?php echo sprintf(htmlspecialchars($t['gcnotify_log_attempt_summary']), count($group['attempts']), $group['sent'], $group['failed']); ?>)
                            <span class="wb-inv">. <?php echo htmlspecialchars($t['gcnotify_log_open_group']); ?></span>
                        </summary>
                        <div class="panel-body">
                            <?php if ($group['title'] !== ''): ?><p><strong><?php echo htmlspecialchars($t['gcnotify_log_request']); ?>:</strong> <?php echo htmlspecialchars($group['title']); ?></p><?php endif; ?>
                            <p>
                                <strong><?php echo htmlspecialchars($t['gcnotify_log_event']); ?>:</strong> <?php echo htmlspecialchars($group['audience'] . ' / ' . $group['event']); ?>
                                <strong class="mrgn-lft-md"><?php echo htmlspecialchars($t['gcnotify_log_mode']); ?>:</strong> <?php echo htmlspecialchars($group['mode']); ?>
                            </p>
                            <div class="table-responsive" role="region" tabindex="0" aria-labelledby="<?php echo htmlspecialchars($captionId); ?>">
                                <table class="table table-striped">
                                    <caption id="<?php echo htmlspecialchars($captionId); ?>"><?php echo sprintf(htmlspecialchars($t['gcnotify_log_group_caption']), htmlspecialchars($group['request_id'])); ?></caption>
                                    <thead>
                                        <tr>
                                            <th scope="col"><?php echo htmlspecialchars($t['gcnotify_log_recipient']); ?></th>
                                            <th scope="col"><?php echo htmlspecialchars($t['gcnotify_log_role']); ?></th>
                                            <th scope="col"><?php echo htmlspecialchars($t['gcnotify_log_result']); ?></th>
                                            <th scope="col"><?php echo htmlspecialchars($t['gcnotify_log_details']); ?></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($group['attempts'] as $record): ?>
                                            <tr>
                                                <th scope="row">
                                                    <?php echo htmlspecialchars((string) $record['final_recipient']); ?>
                                                    <?php if ($record['intended_recipient'] !== $record['final_recipient']): ?><br><small><?php echo htmlspecialchars($t['gcnotify_log_intended']); ?>: <?php echo htmlspecialchars((string) $record['intended_recipient']); ?></small><?php endif; ?>
                                                </th>
                                                <td><?php echo htmlspecialchars((string) $record['recipient_role']); ?></td>
                                                <td>
                                                    <strong><?php echo htmlspecialchars($resultLabels[$record['result']] ?? (string) $record['result']); ?></strong>
                                                    <?php if (!empty($record['http_status'])): ?><br><?php echo htmlspecialchars($t['gcnotify_log_http']); ?> <?php echo (int) $record['http_status']; ?><?php endif; ?>
                                                </td>
                                                <td>
                                                    <?php if (!empty($record['error_summary'])): ?><p><?php echo htmlspecialchars((string) $record['error_summary']); ?></p><?php endif; ?>
                                                    <?php if (!empty($record['provider_id'])): ?><p><?php echo htmlspecialchars($t['gcnotify_log_provider_id']); ?>: <?php echo htmlspecialchars((string) $record['provider_id']); ?></p><?php endif; ?>
                                                    <?php if (empty($record['error_summary']) && empty($record['provider_id'])): ?><?php echo htmlspecialchars($t['gcnotify_log_no_details']); ?><?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </details>
                <?php endforeach; ?>

                <?php if ($totalPages > 1): ?>
                    <nav aria-label="<?php echo htmlspecialchars($t['gcnotify_log_pagination']); ?>">
                        <ul class="pagination">
                            <?php if ($pageNumber > 1): ?><li><a href="?<?php echo htmlspecialchars($filterQuery); ?>&amp;page=<?php echo $pageNumber - 1; ?>"><?php echo htmlspecialchars($t['gcnotify_log_previous']); ?></a></li><?php endif; ?>
                            <li class="active"><span aria-current="page"><?php echo htmlspecialchars($t['gcnotify_log_page']); ?> <?php echo $pageNumber; ?> <?php echo htmlspecialchars($t['gcnotify_log_of']); ?> <?php echo $totalPages; ?></span></li>
                            <?php if ($pageNumber < $totalPages): ?><li><a href="?<?php echo htmlspecialchars($filterQuery); ?>&amp;page=<?php echo $pageNumber + 1; ?>"><?php echo htmlspecialchars($t['gcnotify_log_next']); ?></a></li><?php endif; ?>
                        </ul>
                    </nav>
                <?php endif; ?>
            <?php endif; ?>
        </section>
    <?php endif; ?>

    <?php include 'includes/template/page-details.php'; ?>
</main>
<?php include 'includes/template/footer.php'; include 'includes/template/scripts.php'; ?>
</body>
</html>
