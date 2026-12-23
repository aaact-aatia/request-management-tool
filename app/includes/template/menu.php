<?php
if (isset($_SERVER['SCRIPT_FILENAME']) && realpath(__FILE__) === realpath((string) $_SERVER['SCRIPT_FILENAME'])) {
    http_response_code(404);
    exit();
}


/**
 * Template: Desktop Navigation Menu
 * 
 * Renders the main navigation menu for desktop/tablet views.
 * Menu items are conditionally displayed based on authentication and permissions:
 * - $_SESSION['pid']: User is authenticated
 * - $_SESSION['is_superuser'] == 1: Super admin (full access)
 * - $_SESSION['is_admin'] == 1: Admin access
 */

// Set language from session (already initialized in header.php)
$lang_code = $_SESSION['lang'] ?? 'en';

// Resolve effective permissions for menu visibility
// Use permission flags for admin access instead of account type
$isTestingDifferentType = !empty($_SESSION['is_superuser']) && !empty($_SESSION['is_role_test_mode']);
$isSuperAdmin = rmt_has_superadmin_access();
$effectiveAtype = (int)($_SESSION['atype'] ?? 0);
$isAdminAccount = rmt_has_admin_access() && !$isSuperAdmin;
$isDirector = !empty($_SESSION['pid']) && $effectiveAtype === 6;
$isEmployee = !empty($_SESSION['pid']) && !$isAdminAccount && !$isSuperAdmin && $effectiveAtype === 5;
$isTeamScopedAccount = !empty($_SESSION['pid']) && !$isAdminAccount && !$isSuperAdmin && in_array($effectiveAtype, [3, 4], true);
$isGlobalOverviewAccount = $isAdminAccount || $isSuperAdmin;
$canSeeCoreNav = !empty($_SESSION['pid']) && (!isReadOnly() || $isDirector);

// Menu text translations
$menu_text = [
	'en' => [
		'nav_heading' => 'Main navigation menu',
		'overview' => 'Requests',
		'view_all' => 'View all requests',
		'view_my' => 'View my requests only',
		'view_resolved' => 'View closed requests',
		'new_request' => 'New request',
		'new_request_standard' => 'Standard request',
		'search' => 'Search requests',
		'reports' => 'Reports',
		'admin' => 'Administration',
		'contacts' => 'Teams',
		'catalogue' => 'Service catalogue',
		'holidays' => 'Holidays',
		'gcnotify_settings' => 'GC Notify settings',
		'notification_templates' => 'Notification templates',
		'organizations' => 'Organizations',
		'sources' => 'Sources',
		'status' => 'Status',
		'users' => 'Users',
		'csv_tools' => 'CSV import/export',
		'help' => 'Help',
		'version' => 'Version History'
	],
	'fr' => [
		'nav_heading' => 'Menu de navigation principal',
		'overview' => 'Demandes',
		'view_all' => 'Afficher toutes les demandes',
		'view_my' => 'Afficher mes demandes uniquement',
		'view_resolved' => 'Afficher les demandes fermées',
		'new_request' => 'Nouvelle demande',
		'new_request_standard' => 'Demande standard',
		'search' => 'Recherche d\'une demande',
		'reports' => 'Rapports',
		'admin' => 'Administration',
		'contacts' => 'Équipes',
		'catalogue' => 'Catalogue de services',
		'holidays' => 'Jours fériés',
		'gcnotify_settings' => 'Parametres GC Notify',
		'notification_templates' => 'Modeles de notification',
		'organizations' => 'Organisations',
		'sources' => 'Sources',
		'status' => 'Statuts',
		'users' => 'Utilisateurs',
		'csv_tools' => 'Import/export CSV',
		'help' => 'Aide',
		'version' => 'Historique des versions'
	]
];

$menuLangStrings = $menu_text[$lang_code];
?>
<nav role="navigation" id="wb-sm" data-trgt="mb-pnl" class="wb-menu visible-md visible-lg" typeof="SiteNavigationElement">
	<div class="pnl-strt container nvbar">
		<h2 class="wb-inv"><?= htmlspecialchars($menuLangStrings['nav_heading']) ?></h2>
		<div class="row">
			<ul class="list-inline menu" role="menubar">
				<?php
				if ($canSeeCoreNav) {
					if ($isEmployee || $isTeamScopedAccount || $isGlobalOverviewAccount || $isDirector) { ?>
						<li><a href="<?= htmlspecialchars(app_path('')) ?>/requests.php?lang=<?= $lang_code ?>" class="item"><?= htmlspecialchars($menuLangStrings['overview']) ?></a></li>
				<?php } else { ?>
					<li><a href="#" class="item"><?= htmlspecialchars($menuLangStrings['overview']) ?></a>
						<ul class="sm list-unstyled" id="s2" role="menu">
							<?php if (!$isEmployee) { ?>
							<li><a href="<?= htmlspecialchars(app_path('')) ?>/requests.php?lang=<?= $lang_code ?>"><?= htmlspecialchars($menuLangStrings['view_all']) ?></a></li>
							<?php if (!$isDirector) { ?>
								<li><a href="<?= htmlspecialchars(app_path('')) ?>/requests.php?lang=<?= $lang_code ?>"><?= htmlspecialchars($menuLangStrings['view_my']) ?></a></li>
							<?php } ?>
							<li><a href="<?= htmlspecialchars(app_path('')) ?>/indexresolved.php?lang=<?= $lang_code ?>"><?= htmlspecialchars($menuLangStrings['view_resolved']) ?></a></li>
							<?php } ?>
						</ul>
					</li>
				<?php } ?>
				<?php } ?>
					<li><a href="<?= htmlspecialchars(app_path('')) ?>/openrequest.php?lang=<?= $lang_code ?>" class="item"><?= htmlspecialchars($menuLangStrings['new_request']) ?></a></li>
				<?php if ($canSeeCoreNav) { ?>
					<li><a href="<?= htmlspecialchars(app_path('')) ?>/asearch.php?lang=<?= $lang_code ?>" class="item"><?= htmlspecialchars($menuLangStrings['search']) ?></a></li>
				<?php } ?>
				<?php if ($canSeeCoreNav && !$isEmployee) { ?>
					<li><a href="<?= htmlspecialchars(app_path('')) ?>/reports.php?lang=<?= $lang_code ?>" class="item"><?= htmlspecialchars($menuLangStrings['reports']) ?></a></li>
				<?php
				// Administration menu is restricted to admin/superadmin.
				if ($isAdminAccount || $isSuperAdmin) {
				?>
					<li><a href="#admin-menu" class="item"><?= htmlspecialchars($menuLangStrings['admin']) ?></a>
						<ul class="sm list-unstyled" id="admin-menu" role="menu">
							<li><a href="<?= htmlspecialchars(app_path('')) ?>/teams.php?lang=<?= $lang_code ?>"><?= htmlspecialchars($menuLangStrings['contacts']) ?></a></li>
							<li><a href="<?= htmlspecialchars(app_path('')) ?>/notification-templates.php?lang=<?= $lang_code ?>"><?= htmlspecialchars($menuLangStrings['notification_templates']) ?></a></li>
							<?php
							// Only Super admins can access this option
							if ($isSuperAdmin) {
							?>
							<li><a href="<?= htmlspecialchars(app_path('')) ?>/catalogue.php?lang=<?= $lang_code ?>"><?= htmlspecialchars($menuLangStrings['catalogue']) ?></a></li>
							<li><a href="<?= htmlspecialchars(app_path('')) ?>/holidays-mgmt.php?lang=<?= $lang_code ?>"><?= htmlspecialchars($menuLangStrings['holidays']) ?></a></li>
							<li><a href="<?= htmlspecialchars(app_path('')) ?>/gcnotify-settings.php?lang=<?= $lang_code ?>"><?= htmlspecialchars($menuLangStrings['gcnotify_settings']) ?></a></li>
							<?php } ?>
							<li><a href="<?= htmlspecialchars(app_path('')) ?>/organizations.php?lang=<?= $lang_code ?>"><?= htmlspecialchars($menuLangStrings['organizations']) ?></a></li>
							<li><a href="<?= htmlspecialchars(app_path('')) ?>/status.php?lang=<?= $lang_code ?>"><?= htmlspecialchars($menuLangStrings['status']) ?></a></li>
							<?php
							// Only Super admins can access this option
							if ($isSuperAdmin) {
							?>
								<li><a href="<?= htmlspecialchars(app_path('')) ?>/users.php?lang=<?= $lang_code ?>"><?= htmlspecialchars($menuLangStrings['users']) ?></a></li>
							<?php } ?>
						</ul>
					</li>
				<?php
				}
				?>
				<?php
				// Managers and team leads (not otherwise admins) manage their own team's templates.
				if (!$isAdminAccount && !$isSuperAdmin && in_array($effectiveAtype, [3, 4], true)) {
				?>
					<li><a href="<?= htmlspecialchars(app_path('')) ?>/notification-templates.php?lang=<?= $lang_code ?>" class="item"><?= htmlspecialchars($menuLangStrings['notification_templates']) ?></a></li>
				<?php
				}
				?>
				<?php } // end logged-in block ?>
				<li><a href="<?= htmlspecialchars(app_path('')) ?>/help.php?lang=<?= $lang_code ?>"><?= htmlspecialchars($menuLangStrings['help']) ?></a></li>
				<li><a href="<?= htmlspecialchars(app_path('')) ?>/version-history.php?lang=<?= $lang_code ?>"><?= htmlspecialchars($menuLangStrings['version']) ?></a></li>

			</ul>
		</div>
	</div>
</nav>