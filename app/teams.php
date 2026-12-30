<?php
/**
 * Consolidated Bilingual Teams Management Page
 *
 * This page uses the shared language file system.
 * The language is determined by $_SESSION['lang'].
 *
 * @package RMT
 * @since 2.0.0
 */

// Start session
require_once __DIR__ . '/includes/session_start.php';

// Grab HTTPS check
require('includes/httpscheck.php');

// Grab MySQL connection
require('sql.php');
/** @var mysqli $link */

// Handle language from query string or session
if (isset($_GET['lang']) && in_array($_GET['lang'], ['en', 'fr'])) {
	$_SESSION['lang'] = $_GET['lang'];
}

// Set default language if not set
if (!isset($_SESSION['lang']) || !in_array($_SESSION['lang'], ['en', 'fr'])) {
	$_SESSION['lang'] = 'en';
}

// Load language file
$langFile = require("lang/{$_SESSION['lang']}.php");

// Security check
if ($_SESSION['lang'] === 'fr') {
	require('includes/loggedincheck.php');
} else {
	require('includes/loggedincheck.php');
}

// Check if the user has the right priv's
if (rmt_has_admin_access()) {
} else {
	header("Location: " . app_path("/openrequest.php?lang={$_SESSION['lang']}&status=accessdenied"));
	exit();
}

// Check if there is a status
if (!empty($_GET['status'])){
	$status = $_GET['status'];
}
else{
	$status = "";
}

// =============================================================================
// PAGE FRONTMATTER - Define page metadata
// =============================================================================
$page = [
	'title' => [
		'en' => 'Teams',
		'fr' => 'Équipes'
	],
	'description' => [
		'en' => 'Manage teams and escalation information',
		'fr' => 'Gérer les équipes et les informations d\'escalade'
	]
];

// Store language code for templates (header.php needs $lang)
$lang = $_SESSION['lang'];

// Extract values for current language
$pageTitle = $page['title'][$lang];
$pageDescription = $page['description'][$lang];

// Include template head
include 'includes/template/head.php';
?>
	<?php include 'includes/template/header.php'; ?>
		<main role="main" property="mainContentOfPage" class="container">
			<h1 property="name" id="wb-cont"><?= htmlspecialchars($langFile['teams_heading']) ?></h1>
			
			<?php 
			if ($status == 'success') {
			?>
			<section class="alert alert-success">
				<h2><?= htmlspecialchars($langFile['success_heading']) ?></h2>
				<ul>
					<li><?= htmlspecialchars($langFile['teams_success_message']) ?></li>
				</ul>
			</section>
			<?php
			} elseif ($status == 'import_success') {
			?>
			<section class="alert alert-success">
				<h2><?= htmlspecialchars($langFile['success_heading']) ?></h2>
				<ul>
					<li><?= htmlspecialchars(sprintf($langFile['admin_csv_import_success'] ?? 'Inserted %d record(s); skipped %d duplicate record(s)', (int) ($_GET['count'] ?? 0), (int) ($_GET['skipped'] ?? 0))) ?></li>
				</ul>
			</section>
			<?php
			} elseif ($status == 'import_partial') {
			?>
			<section class="alert alert-warning">
				<h2><?= htmlspecialchars($langFile['warning_heading'] ?? 'Warning') ?></h2>
				<ul>
					<li><?= htmlspecialchars(sprintf($langFile['admin_csv_import_partial'] ?? 'Inserted %d record(s); %d failed; skipped %d duplicate record(s)', (int) ($_GET['ok'] ?? 0), (int) ($_GET['fail'] ?? 0), (int) ($_GET['skipped'] ?? 0))) ?></li>
				</ul>
			</section>
			<?php
			} elseif ($status == 'import_failed' || $status == 'header_mismatch' || $status == 'no_file' || $status == 'invalid_table') {
			?>
			<section class="alert alert-danger">
				<h2><?= htmlspecialchars($langFile['failed_heading']) ?></h2>
				<ul>
					<?php
					if ($status == 'header_mismatch') {
						echo '<li>' . htmlspecialchars($langFile['admin_csv_header_mismatch'] ?? 'CSV header mismatch. Export a template first, then re-import with the same columns.') . '</li>';
					} elseif ($status == 'no_file') {
						echo '<li>' . htmlspecialchars($langFile['admin_csv_no_file'] ?? 'Please choose a CSV file before importing.') . '</li>';
					} elseif ($status == 'invalid_table') {
						echo '<li>' . htmlspecialchars($langFile['admin_csv_invalid_table'] ?? 'Invalid administration table selected.') . '</li>';
					} elseif ($status == 'import_failed') {
						echo '<li>' . htmlspecialchars($langFile['admin_csv_import_failed'] ?? 'Import failed. Please check the CSV file format.') . '</li>';
						if (!empty($_GET['error'])) {
							echo '<li><strong>Details:</strong> ' . htmlspecialchars($_GET['error']) . '</li>';
						}
					}
					?>
				</ul>
			</section>
			<?php
			} elseif ($status == 'failed') {
			?>
			<section class="alert alert-danger">
				<h2><?= htmlspecialchars($langFile['failed_heading']) ?></h2>
				<ul>
					<li><?= htmlspecialchars($langFile['teams_failed_message']) ?></li>
				</ul>
			</section>
			<?php
			}
			?>
			
			<div class="pull-right"><a class="wb-lbx lbx-modal btn btn-primary mrgn-bttm-md" href="includes/add-teams.php"><?= htmlspecialchars($langFile['teams_add_button']) ?></a></div>
			<div class="clearfix"></div>
			<?php $tableName = 'tblteams'; ?>
			
			<?php
			// Determine which field to use for team name based on language
			$teamNameField = ($_SESSION['lang'] === 'fr') ? 'namefr' : 'nameen';
			$canEditTeams = rmt_has_admin_access() || in_array((int)($_SESSION['atype'] ?? 0), [3, 4], true);
			
			// Construct SQL statement
			$sql = "SELECT * FROM tblteams ORDER BY $teamNameField ASC";
			//echo $sql;
			
			$result = mysqli_query($link,$sql);
			//List it
			if(mysqli_num_rows($result)>0){
			?>
			<table class="wb-tables wb-tables-filter table table-striped table-hover" data-wb-tables='{ "ordering" : true }'>
				<thead>
					<tr>
						<th scope="col"><?= htmlspecialchars($langFile['teams_name_column']) ?></th>
						<th scope="col"><?= htmlspecialchars($langFile['teams_email_column']) ?></th>
						<th scope="col"><?= $_SESSION['lang'] === 'fr' ? 'Chef d\'équipe' : 'Team Lead' ?></th>
						<?php if ($canEditTeams) { ?>
						<th scope="col"><?= htmlspecialchars($langFile['teams_actions']) ?></th>
						<?php } ?>
					</tr>
				</thead>
				<tbody>
				<?php
					while($row = mysqli_fetch_array($result)){
				?>
					<tr>
						<th scope="row"><a href="team-details.php?lang=<?php echo urlencode($lang); ?>&id=<?php echo (int)$row['id']; ?>"><?php echo htmlspecialchars($row[$teamNameField]); ?></a></th>
						<td><?php echo $row['email'];?></td>
						<td>
							<?php
							$leadName = '—';
							$leadId = (int)($row['team_lead_user_id'] ?? 0);
							if ($leadId > 0) {
								$leadResult = mysqli_query($link, "SELECT firstname, lastname FROM tblusers WHERE id='" . $leadId . "' AND status='1' LIMIT 1");
								$leadRow = mysqli_fetch_assoc($leadResult);
								if (!empty($leadRow)) {
									$leadName = $leadRow['firstname'] . ' ' . $leadRow['lastname'];
								}
							}
							echo htmlspecialchars($leadName);
							?>
						</td>
						<?php if ($canEditTeams) { ?>
						<td>
									<a class="wb-lbx lbx-modal btn btn-primary btn-block" href="includes/edit-teams.php?id=<?php echo $row['id'];?>&lang=<?php echo $lang;?>"><?= htmlspecialchars($langFile['teams_edit']) ?><span class="wb-inv"> <?php echo $row[$teamNameField] ?></span> <?= htmlspecialchars($langFile['teams_team_label']) ?></a><?php if (rmt_has_admin_access()) {?> <a class="wb-lbx lbx-modal btn btn-primary btn-block" href="includes/delete-teams.php?id=<?php echo $row['id'];?>&lang=<?php echo $lang;?>"><?= htmlspecialchars($langFile['teams_delete']) ?><span class="wb-inv"> <?php echo $row[$teamNameField] ?></span> <?= htmlspecialchars($langFile['teams_team_label']) ?></a><?php } ?>
						</td>
						<?php } ?>
					</tr>
				<?php } ?>
			</tbody>
			</table>
			
			<?php } else { ?>
			<p><strong><?= htmlspecialchars($langFile['teams_no_teams']) ?></strong></p>
			<?php } ?>
			<?php include('includes/admin-csv-buttons.php'); ?>
			
			<?php include 'includes/template/page-details.php'; ?>
		</main>
		
		<?php include 'includes/template/footer.php'; include 'includes/template/scripts.php'; ?>
	</body>
</html>
<?php
// Close connection
mysqli_close($link);
?>
