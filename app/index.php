<?php
require_once __DIR__ . '/includes/session_start.php';
require('includes/httpscheck.php');

if (!isset($_GET['lang']) || !in_array($_GET['lang'], ['en', 'fr'], true)) {
    header('Location: ' . app_path('/index.php?lang=en'), true, 302);
    exit();
}

$lang = $_GET['lang'];
$_SESSION['lang'] = $lang;
$t = require __DIR__ . "/lang/{$lang}.php";

$pageTitle = $t['home_page_title'];
$pageDescription = $t['home_page_description'];
$extraStyles = '
    .rmt-home-actions {
        margin-top: 1.5em;
    }
';

include 'includes/template/head.php';
?>
<?php include 'includes/template/header.php'; ?>

<main role="main" property="mainContentOfPage" class="container">
    <h1 property="name" id="wb-cont"><?= htmlspecialchars($t['home_page_title']) ?></h1>
    <p><?= htmlspecialchars($t['home_page_description']) ?></p>

    <p class="rmt-home-actions">
        <a class="btn btn-primary"
           href="<?= htmlspecialchars(app_path('/openrequest.php?lang=' . $lang)) ?>"
           hreflang="<?= $lang ?>">
            <?= htmlspecialchars($t['home_request_link']) ?>
        </a>
    </p>

    <?php include 'includes/template/page-details.php'; ?>
</main>

<?php
include 'includes/template/footer.php';
include 'includes/template/scripts.php';
?>
</body>
</html>
