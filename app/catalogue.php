<?php
// Grab MySQL connection (includes session management)
require('sql.php');
/** @var mysqli $link */
require_once 'includes/helpers.php';

// Handle language from query string or session
if (isset($_GET['lang']) && in_array($_GET['lang'], ['en', 'fr'])) {
    $_SESSION['lang'] = $_GET['lang'];
}
if (!isset($_SESSION['lang'])) {
    $_SESSION['lang'] = 'en';
}

// Load language file
$langFile = require("lang/{$_SESSION['lang']}.php");

// Grab HTTPS check
require('includes/httpscheck.php');

// Conditional includes
if ($_SESSION['lang'] === 'fr') {
    require('includes/loggedincheck.php');
} else {
    require('includes/loggedincheck.php');
}

// Check if the user has the right priv's
if (!rmt_has_admin_access()) {
	$redirectPage = ($_SESSION['lang'] === 'fr') ? 'openrequest-fr.php' : 'openrequest-en.php';
	header("Location: " . app_path("/{$redirectPage}?status=accessdenied"));
	exit();
}

// Check if there is a status
if (!empty($_GET['status'])){
	$status = $_GET['status'];
}
else{
	$status = "";
}

// Determine which name column to use
$nameColumn = ($_SESSION['lang'] === 'fr') ? 'namefr' : 'nameen';
$teamNameColumn = ($_SESSION['lang'] === 'fr') ? 'team_namefr' : 'team_nameen';

$hasCatalogueContact = function_exists('rmt_db_column_exists')
	&& rmt_db_column_exists($link, 'tblcatalogue', 'contactid');

// =============================================================================
// PAGE FRONTMATTER - Define page metadata
// =============================================================================
$page = [
	'title' => [
		'en' => 'Catalogue',
		'fr' => 'Catalogue'
	],
	'description' => [
		'en' => 'Manage service catalogue and request categories',
		'fr' => 'Gérer le catalogue de services et les catégories de demandes'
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
			<h1 property="name" id="wb-cont"><?= htmlspecialchars($langFile['catalogue_heading']) ?></h1>
			
			<?php 
			if ($status == 'success') {
			?>
			<section class="alert alert-success">
				<h2><?= htmlspecialchars($langFile['success_heading']) ?></h2>
				<ul>
					<li><?= htmlspecialchars($langFile['success_message']) ?></li>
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
				<h2><?= htmlspecialchars($langFile['alert_failed_heading'] ?? $langFile['failed_heading']) ?></h2>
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
				<h2><?= htmlspecialchars($langFile['alert_failed_heading']) ?></h2>
				<ul>
					<li><?= htmlspecialchars($langFile['failed_message']) ?></li>
				</ul>
			</section>
			<?php
			}
			?>
			
<div class="pull-right"><a class="wb-lbx lbx-modal btn btn-primary mrgn-bttm-md" href="includes/add-catalogue.php"><?= htmlspecialchars($langFile['catalogue_add_button']) ?></a></div>
			<div class="clearfix"></div>
			<?php $tableName = 'tblcatalogue'; ?>
			
			<?php
			// Construct SQL statement
			if ($hasCatalogueContact) {
				$sql = "SELECT c.*, t.nameen AS team_nameen, t.namefr AS team_namefr
						FROM tblcatalogue c
						LEFT JOIN tblteams t ON t.id = c.contactid
						ORDER BY c.{$nameColumn} ASC";
			} else {
				$sql = "SELECT * FROM tblcatalogue ORDER BY {$nameColumn} ASC";
			}
			//echo $sql;
			
			$result = mysqli_query($link,$sql);
			//List it
			if(mysqli_num_rows($result)>0){
			?>
			<table class="wb-tables wb-tables-filter table table-striped table-hover" data-wb-tables='{ "ordering" : true }'>
				<thead>
					<tr>
						<th scope="col"><?= htmlspecialchars($langFile['catalogue_name_column']) ?></th>
						<th scope="col"><?= htmlspecialchars($langFile['status_column']) ?></th>
						<th scope="col"><?= htmlspecialchars($langFile['catalogue_contact_group_column'] ?? (($_SESSION['lang'] === 'fr') ? 'Équipes' : 'Teams')) ?></th>
						<th scope="col"><?= htmlspecialchars($langFile['catalogue_services_column']) ?></th>
						<th scope="col"><?= htmlspecialchars($langFile['actions_column']) ?></th>
					</tr>
				</thead>
				<tbody>
					<?php
						while($row = mysqli_fetch_array($result)){
							
						// Get catalogueid
						$catalogueid = $row['id'];
					?>
						<tr>
							<th scope="row"><?php echo htmlspecialchars($row[$nameColumn]);?><br /><?php if ($row['survey']==0) { echo '<span class="glyphicon glyphicon-warning-sign"></span> ' . htmlspecialchars($langFile['catalogue_surveys_not_sent']); } else { echo '<span class="glyphicon glyphicon-ok"></span> ' . htmlspecialchars($langFile['catalogue_surveys_sent']); }?></th>
							<td><?= htmlspecialchars((int)$row['status'] === 1 ? $langFile['active_label'] : $langFile['inactive_label']) ?></td>
							<td>
								<?php
								$contactGroupName = '';
								if ($hasCatalogueContact && !empty($row[$teamNameColumn])) {
									$contactGroupName = $row[$teamNameColumn];
								}

								if ($contactGroupName === '') {
									echo htmlspecialchars($langFile['catalogue_contact_group_unassigned'] ?? (($_SESSION['lang'] === 'fr') ? 'Non assigne' : 'Not assigned'));
								} else {
									echo htmlspecialchars($contactGroupName);
								}
								?>
							</td>
							<td>
							<?php 
							// Grab the services related to this catalogue item
							$sql2 = "SELECT * FROM tblservices WHERE catalogueid = '$catalogueid' AND status = '1' ORDER BY {$nameColumn} ASC";
							$result2 = mysqli_query($link,$sql2);	
							if(mysqli_num_rows($result2)>0){
							?>
								<ul>
							<?php
								while($row2 = mysqli_fetch_array($result2)){
							?>
									<li><?php echo htmlspecialchars($row2[$nameColumn]); if (!rmt_service_has_active_subservices($link, (int) $row2['id']) && !empty($row2['sds'])) { echo ' <small class="label label-success">' . (int)$row2['sds'] . ' ' . ($_SESSION['lang'] === 'fr' ? 'jour(s)' : 'day(s)') . '</small>'; } ?></li>
							<?php } ?>
								</ul>
							<?php } else {
								echo htmlspecialchars($langFile['catalogue_no_services']);
							} ?>
							</td>					
							<td>
								<a class="wb-lbx lbx-modal btn btn-primary btn-block" href="includes/edit-catalogue.php?id=<?php echo $row['id'];?>"><?= htmlspecialchars($langFile['edit_button']) ?><span class="wb-inv"> <?php echo htmlspecialchars($row[$nameColumn]) ?></span> <?= htmlspecialchars($langFile['catalogue_item_label']) ?></a> <a class="wb-lbx lbx-modal btn btn-primary btn-block" href="includes/delete-catalogue.php?id=<?php echo $row['id'];?>&lang=<?= $_SESSION['lang'] ?>"><?= htmlspecialchars($langFile['delete_button']) ?><span class="wb-inv"> <?php echo htmlspecialchars($row[$nameColumn]) ?></span> <?= htmlspecialchars($langFile['catalogue_item_label']) ?></a> <a class="btn btn-primary btn-block" href="<?= htmlspecialchars(app_path('')) ?>/catalogue-mgmt.php?id=<?php echo $catalogueid ?>&lang=<?= $_SESSION['lang'] ?>"><?= htmlspecialchars($langFile['catalogue_view_services']) ?></a>
							</td>
						</tr>
					<?php } ?>
				</tbody>
			</table>
			
			<?php } else { ?>
			<p><strong><?= htmlspecialchars($langFile['catalogue_no_items']) ?></strong></p>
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
