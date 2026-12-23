<?php
// This is called through ajax on the product management page

// Start session
require_once __DIR__ . '/session_start.php';

// Set language from session
$lang_code = $_SESSION['lang'] ?? 'en';
$lang = require("../lang/{$lang_code}.php");

// Check if the user has the right priv's
if (!rmt_has_admin_access()) {
	header("Location: " . app_path("/openrequest.php?lang={$lang_code}&status=accessdenied"));
	exit();
}

// Grab MySQL connection
require('../sql.php');
/** @var mysqli $link */
require_once('helpers.php');
require_once('csrf.php');

// Now first get the ID
$catalogueid = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: 0;
$csrfToken = rmt_csrf_token('catalogue');

// Process the edit product form
if ($_SERVER['REQUEST_METHOD']=='POST'){
	if (!rmt_csrf_token_is_valid('catalogue', (string) ($_POST['csrf_token'] ?? ''))) {
		header("Location: " . app_path("/catalogue.php?lang={$lang_code}&status=failed"));
		exit();
	}

	$nameen = trim((string) ($_POST['nameen'] ?? ''));
	$namefr = trim((string) ($_POST['namefr'] ?? ''));
	$contactid = filter_var($_POST['contactid'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: 0;
	$survey = filter_var($_POST['survey'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 1]]);
	$requestSubjectType = rmt_normalize_request_subject_type($_POST['request_subject_type'] ?? '', true);
	$status = isset($_POST['status']) ? 1 : 0;
	
	if ($catalogueid <= 0 || $nameen === '' || $namefr === '' || $contactid <= 0 || $survey === false) {
		header("Location: " . app_path("/catalogue.php?lang={$lang_code}&status=failed"));
		exit();
	}
	
	$statement = rmt_db_execute(
		$link,
		'UPDATE tblcatalogue SET nameen = ?, namefr = ?, contactid = ?, request_subject_type = ?, survey = ?, status = ? WHERE id = ?',
		'ssisiii',
		[$nameen, $namefr, $contactid, $requestSubjectType, $survey, $status, $catalogueid]
	);
	mysqli_stmt_close($statement);
	
	// Now redirect
	header("Location: " . app_path("/catalogue.php?lang={$lang_code}&status=success"));
	exit();
}


$row2 = $catalogueid > 0
	? rmt_db_fetch_one($link, 'SELECT * FROM tblcatalogue WHERE id = ?', 'i', [$catalogueid])
	: null;

if ($row2) {
		$display_name = $lang_code === 'fr' ? $row2['namefr'] : $row2['nameen'];
?>
<section id="filter-id" class="modal-dialog modal-content overlay-def">
	<header class="modal-header">
		<h2 class="modal-title"><?php echo $lang_code === 'en' ? 'Edit' : 'Modifier l\'élément de catalogue'; ?> <?php echo htmlspecialchars($display_name); ?><?php echo $lang_code === 'en' ? ' catalogue item' : ''; ?></h2>
	</header>
	<div class="modal-body">
		<form method="post" action="<?= htmlspecialchars(app_path('')) ?>/includes/edit-catalogue.php?id=<?php echo $row2['id']; ?>">
		<input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
		<div class="form-group">
			<label for="nameen"><span class="field-name"><?php echo $lang_code === 'en' ? 'Name (english)' : 'Nom (anglais)'; ?>: <strong>(<?php echo $lang_code === 'en' ? 'required' : 'requis'; ?>)</strong></span></label>
			<input type="text" class="form-control full-width" id="nameen" name="nameen" value="<?php echo htmlspecialchars($row2['nameen']); ?>" required>
		</div>
		<div class="form-group">
			<label for="namefr"><span class="field-name"><?php echo $lang_code === 'en' ? 'Name (french)' : 'Nom (français)'; ?>: <strong>(<?php echo $lang_code === 'en' ? 'required' : 'requis'; ?>)</strong></span></label>
			<input type="text" class="form-control full-width" id="namefr" name="namefr" value="<?php echo htmlspecialchars($row2['namefr']); ?>" required>
		</div>
		<div class="form-group">
			<label for="contactid"><span class="field-name"><?php echo $lang_code === 'en' ? 'Team' : 'Équipe'; ?>: <strong>(<?php echo $lang_code === 'en' ? 'required' : 'requis'; ?>)</strong></span></label>
			<select class="form-control full-width" id="contactid" name="contactid" required>
				<option value=""<?php if (empty($row2['contactid'])) echo " selected"; ?> disabled><?php echo $lang_code === 'en' ? 'Select team' : 'Sélectionnez une équipe'; ?></option>
				<?php
				$sortField = $lang_code === 'fr' ? 'namefr' : 'nameen';
				$teamsSql = "SELECT * FROM tblteams WHERE status='1' ORDER BY {$sortField} ASC";
				$teamsResult = rmt_admin_query($link, $teamsSql, $lang_code);
				while ($teamRow = rmt_result_fetch_array($teamsResult)) {
					$teamName = $lang_code === 'fr' ? $teamRow['namefr'] : $teamRow['nameen'];
				?>
					<option value="<?php echo $teamRow['id']; ?>"<?php if((int)$teamRow['id'] === (int)($row2['contactid'] ?? 0)) echo " selected"; ?>><?php echo htmlspecialchars($teamName); ?></option>
				<?php } ?>
			</select>
		</div>
		<div class="form-group">
			<label for="survey"><span class="field-name"><?php echo $lang_code === 'en' ? 'Send survey' : 'Envoyer le sondage'; ?>: <strong>(<?php echo $lang_code === 'en' ? 'required' : 'requis'; ?>)</strong></span></label>
			<select class="form-control full-width" id="survey" name="survey" required>
				<option value="0"<?php if($row2['survey'] == 0) echo " selected"; ?>><?php echo $lang_code === 'en' ? 'No' : 'Non'; ?></option>
				<option value="1"<?php if($row2['survey'] == 1) echo " selected"; ?>><?php echo $lang_code === 'en' ? 'Yes' : 'Oui'; ?></option>
			</select>
		</div>
		<div class="form-group">
			<label for="request_subject_type"><span class="field-name"><?= $lang_code === 'fr' ? 'Type d’objet de la demande' : 'Request subject type' ?></span></label>
			<select class="form-control full-width" id="request_subject_type" name="request_subject_type">
				<option value=""<?= empty($row2['request_subject_type']) ? ' selected' : '' ?>><?= $lang_code === 'fr' ? 'Par défaut / Objet' : 'Default / Subject' ?></option>
				<option value="system"<?= $row2['request_subject_type'] === 'system' ? ' selected' : '' ?>><?= $lang_code === 'fr' ? 'Nom du système' : 'System name' ?></option>
				<option value="document"<?= $row2['request_subject_type'] === 'document' ? ' selected' : '' ?>><?= $lang_code === 'fr' ? 'Titre du document' : 'Document title' ?></option>
				<option value="subject"<?= $row2['request_subject_type'] === 'subject' ? ' selected' : '' ?>><?= $lang_code === 'fr' ? 'Objet' : 'Subject' ?></option>
			</select>
		</div>
		<div class="checkbox">
			<label for="status"><input type="checkbox" id="status" name="status" value="1"<?php if ((int)$row2['status'] === 1) echo ' checked'; ?>> <?= htmlspecialchars($lang['active_label']) ?></label>
		</div>
		<div class="form-group form-buttons">
			<button type="submit" class="btn btn-default"><?php echo $lang_code === 'en' ? 'Save' : 'Sauvegarder'; ?></button>
			<button type="button" class="btn btn-default popup-modal-dismiss"><?= $lang_code === 'fr' ? 'Annuler' : 'Cancel' ?></button>
		</div>
		</form>
	</div>
</section>
<?php
} else {
// Wrong ID so display an error message
?>
<section id="filter-id" class="modal-dialog modal-content overlay-def">
	<header class="modal-header">
		<h2 class="modal-title"><?php echo $lang_code === 'en' ? 'Oops something went wrong!' : 'Oups, quelque chose s\'est mal passé!'; ?></h2>
	</header>
	<div class="modal-body">
		<p><?php echo $lang_code === 'en' ? 'Sorry something went wrong with your request, please try again!' : 'Désolé, une erreur s\'est produite avec votre demande, veuillez réessayer!'; ?></p>
	</div>
</section>
<?php
}
// Close connection
mysqli_close($link);
?>
