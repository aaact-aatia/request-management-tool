<?php
if (isset($_SERVER['SCRIPT_FILENAME']) && realpath(__FILE__) === realpath((string) $_SERVER['SCRIPT_FILENAME'])) {
    http_response_code(404);
    exit();
}

/**
 * Template: Head Section
 * Loads WET4 CSS and JavaScript resources
 * 
 * Expected variables from page:
 * - $pageTitle: The page title (will be appended with app name and org)
 * - $pageDescription (optional): Meta description for the page
 * - $extraStyles (optional): Page-level CSS injected as an inline style block
 */
require_once(__DIR__ . '/../config.php');

$config = get_app_config();
$langCode = $_SESSION['lang'] ?? 'en';
if (!in_array($langCode, ['en', 'fr'], true)) {
	$langCode = 'en';
}
$htmlLang = htmlspecialchars($langCode, ENT_QUOTES, 'UTF-8');
$pageDescription = $pageDescription ?? '';
$otherLang = $langCode === 'en' ? 'fr' : 'en';
$alternateUrl = function_exists('get_language_toggle_url') ? get_language_toggle_url() : null;

// Build full page title: "Page Title - App Name - Organization"
$appName = $config['app']['name'][$langCode];
$orgName = $config['app']['organization'][$langCode];
$fullPageTitle = $pageTitle . ' - ' . $appName . ' - ' . $orgName;
?>
<!DOCTYPE html>
<html class="no-js" lang="<?= $htmlLang ?>" xml:lang="<?= $htmlLang ?>" dir="ltr">
	<head>
		<meta charset="utf-8">
		<script>
			(function (doc) {
				if (/(^|[?&])wbdisable=true(?:&|$)/.test(window.location.search)) {
					return;
				}

				var className = 'rmt-wet-pending';
				doc.documentElement.classList.add(className);
				window.setTimeout(function () {
					if (!doc.querySelector('#wb-sm details')) {
						doc.documentElement.classList.remove(className);
					}
				}, 5000);
			}(document));
		</script>

		<!-- Web Experience Toolkit (WET) / Boîte à outils de l'expérience Web (BOEW)
		wet-boew.github.io/wet-boew/License-en.html / wet-boew.github.io/wet-boew/Licence-fr.html -->

		<title><?= htmlspecialchars($fullPageTitle) ?></title>
		<meta content="width=device-width,initial-scale=1" name="viewport">
		<meta name="description" content="<?= htmlspecialchars($pageDescription) ?>">
		<script>window.RMT_BASE_PATH = <?= json_encode(app_base_path(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;</script>

		<?php if ($alternateUrl !== null): ?>
		<link rel="alternate" hreflang="<?= $otherLang ?>" href="<?= htmlspecialchars($alternateUrl, ENT_QUOTES, 'UTF-8') ?>" />
		<?php endif; ?>
		
		<!-- WET4 Stylesheets -->
		<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.1/css/all.css" integrity="sha384-50oBUHEmvpQ+1lW4y57PTFmhCaXp0ML5d60M1M7uH2+nqUivzIebhndOJK28anvf" crossorigin="anonymous"/>
		<link rel="stylesheet" href="https://www.canada.ca/etc/designs/canada/wet-boew/css/wet-boew.min.css"/>
		<link rel="stylesheet" href="https://www.canada.ca/etc/designs/canada/wet-boew/css/theme.min.css"/>
		<link rel="stylesheet" href="<?= htmlspecialchars(app_path('')) ?>/includes/template/app.css">

		<style>
			.wb-eqht-grd .panel.hght-inhrt {
				display: flex;
				flex-direction: column;
			}

			.wb-eqht-grd .panel.hght-inhrt .panel-body {
				flex: 1 1 auto;
			}
		</style>

		<?php if (!empty($extraStyles)): ?>
		<style>
		<?= $extraStyles ?>
		</style>
		<?php endif; ?>

		<!-- Dublin Core Metadata -->
		<meta name="dcterms.title" content="<?= htmlspecialchars($fullPageTitle) ?>" />
		<meta name="dcterms.description" content="<?= htmlspecialchars($pageDescription) ?>" />
		<meta name="dcterms.language" content="<?= $htmlLang ?>" />
		<meta name="dcterms.modified" content="<?= date('Y-m-d') ?>" />
	</head>
