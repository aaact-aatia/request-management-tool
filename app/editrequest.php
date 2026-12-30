<?php

/**
 * Edit Request - Bilingual
 * Rebuilt from scratch with cleaner logic and better structure
 */

ob_start();
header('Cache-Control: no-store, no-cache, must-revalidate, private, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');

// Initialize
require('BlobStorage.php');
require('sql.php');
/** @var mysqli $link */
require('includes/httpscheck.php');
require('includes/calculate-bdays.php');
require('emailController.php');
require('includes/helpers.php');
require_once('includes/department-directory.php');

// Language detection
$lang = detectLanguage();
$langSuffix = $lang === 'fr' ? '-fr' : '';

// Security checks
if ($lang === 'fr') {
	require('includes/loggedincheck.php');
} else {
	require('includes/loggedincheck.php');
}

if (!canEditRequests()) {
	header("Location: " . app_path("/newrequest.php?lang=$lang&status=accessdenied"));
	exit();
}

// Get request ID
$requestuid = !empty($_GET['erid']) ? base64_decode($_GET['erid']) : getGetValue('id');

if (empty($requestuid)) {
	header("Location: " . app_path("/openrequest.php?lang=$lang&status=wrongid"));
	exit();
}

// Translations
$translations = [
	'en' => [
		'page_title' => 'Edit request',
		'tool_name' => 'Request Management Tool - Accessibility, Accommodation and Adaptive Computer Technology (AAACT)',
		'success_heading' => 'Success',
		'success_message' => 'You have successfully updated the database, thank you!',
		'updated_fields_label' => 'Updated fields',
		'status_changed_label' => 'Status changed',
		'failed_heading' => 'Failed',
		'failed_message' => 'The database update you requested did not work, please try again, thank you!',
		'upload_failed_heading' => 'File upload failed',
		'upload_failed_message' => 'One or more files could not be uploaded. Please review file type and size requirements, then try again.',
		'upload_success_heading' => 'Upload complete',
		'upload_success_message' => 'Your file upload was successful.',
		'upload_button' => 'Upload',
		'log_success_heading' => 'Communication log added',
		'log_success_message' => 'Your communication log entry and request changes were saved successfully.',
		'log_failed_heading' => 'Communication log not added',
		'log_failed_message' => 'Please add a communication log message before submitting.',
		'log_required_message' => 'Enter a communication log message before adding it.',
		'add_log_button' => 'Add communication log and update request',
		'unsaved_changes_warning' => 'You have unsaved request changes. Leave this page and discard them?',
		'request_id' => 'Request ID #',
		'request_title' => 'Request title',
		'request_subject' => 'Request subject',
		'first_sprint_start' => 'First Sprint Start Date',
		'first_sprint_end' => 'First Sprint End Date',
		'sprint_schedule' => 'Sprint Schedule',
		'sprint_defects' => 'Sprint Defect',
		'client_lastname' => 'Client last name',
		'client_firstname' => 'Client first name',
		'client_email' => 'Client email',
		'request_language' => 'Original requested language',
		'language_english' => 'English',
		'language_french' => 'French',
		'department_agency' => 'Department/agency',
		'select_department_agency' => 'Select a department or agency',
		'department_agency_hint' => 'Optional. Start typing a department, agency, or acronym, or enter another organization.',
		'department_agency_readonly_hint' => 'Department or agency recorded during intake. This field is read-only.',
		'department_agency_review' => 'Review needed: This value is not in the organization directory. Confirm it or select a recognized organization.',
		'department_agency_readonly_review' => 'Review needed: This value is not in the organization directory. Confirm it with the requester and ask an administrator to update it if needed.',
		'client_phone' => 'Client phone #',
		'date_received' => 'Date received',
		'date_updated' => 'Date updated',
		'date_required' => 'Date required',
		'coaching_session_date' => 'Requested coaching session date',
		'date_resolved' => 'Date resolved',
		'status' => 'Status',
		'select_status' => 'Select a status',
		'intended_audience' => 'What is the intended audience',
		'select_audience' => 'Select an audience type',
		'no' => 'No',
		'yes' => 'Yes',
		'catalogue_name' => 'Service area',
		'select_catalogue' => 'Select a service area',
		'service_name' => 'Service',
		'select_service' => 'Select a service',
		'subservice_name' => 'Specific need',
		'select_subservice' => 'Select a specific need',
		'attachments_heading' => 'Attachments',
		'attachment' => 'Attachment',
		'url_only' => 'URL only',
		'view_attachment' => 'View attachment',
		'files_heading' => 'Files',
		'upload_file' => 'Upload File',
		'checkbox' => 'CheckBox',
		'file_name' => 'File Name',
		'file_type' => 'File Type',
		'file_size' => 'File Size',
		'date_submitted' => 'Date Submitted',
		'action' => 'Action',
		'download' => 'Download',
		'delete' => 'Delete',
		'na' => 'N/A',
		'no_files_found' => 'No files found.',
		'select_all' => 'Select All',
		'download_all' => 'Download All',
		'communications_heading' => 'Communications',
		'communications_language_guidance' => 'To support WCAG language requirements, enter this communication log in English because this page is in English.',
		'view_existing_comms' => 'View existing communications',
		'add_new_commlog' => 'Add new AAACT communications log entry',
		'staff_use_only' => 'AAACT use only',
		'assigned_team_member' => 'Assigned AAACT team member',
		'select_team_member' => 'Select a team member',
		'reset_sla_timer' => 'Need to reset the SLA timer? Choose the new start date',
		'update_request' => 'Update request',
		'cancel' => 'Cancel',
		'back_to_request' => 'Back to request details',
		'resolved_email_status' => 'Resolved email to client',
		'resolved_email_sent' => 'Sent',
		'resolved_email_not_sent' => 'Not sent',
		'resolved_email_sent_on' => 'Sent on',
		'resolved_email_send_button' => 'Send resolved + survey email now',
		'resolved_email_missing_client' => 'Client email is required before sending this message.',
		'resolved_email_send_success' => 'Resolved + survey email was sent successfully.',
		'resolved_email_send_failed' => 'Failed to send resolved + survey email. Please try again.',
		'view_survey_links' => 'View survey links',
		'required' => 'required',
		'fieldset_request_details' => 'Request details',
		'fieldset_client_info' => 'Client information',
		'fieldset_dates' => 'Dates'
	],
	'fr' => [
		'page_title' => 'Modifier la demande',
		'tool_name' => 'Outil de gestion des demandes - Bureau de l\'accessibilité de la TI',
		'success_heading' => 'Succès',
		'success_message' => 'Vous avez mis à jour la base de données, merci!',
		'updated_fields_label' => 'Champs mis a jour',
		'status_changed_label' => 'Statut modifie',
		'failed_heading' => 'Échec',
		'failed_message' => 'La mise à jour de la base de données que vous avez demandée n\'a pas fonctionné, veuillez réessayer, merci!',
		'upload_failed_heading' => 'Échec du téléversement',
		'upload_failed_message' => 'Un ou plusieurs fichiers n\'ont pas pu être téléversés. Veuillez vérifier les types et tailles permis, puis réessayer.',
		'upload_success_heading' => 'Televersement termine',
		'upload_success_message' => 'Le televersement du fichier a reussi.',
		'upload_button' => 'Televerser',
		'log_success_heading' => 'Journal de communications ajoute',
		'log_success_message' => 'Votre entree de journal des communications et les modifications a la demande ont ete enregistrees.',
		'log_failed_heading' => 'Journal de communications non ajoute',
		'log_failed_message' => 'Veuillez ajouter un message au journal de communications avant de soumettre.',
		'log_required_message' => 'Saisissez un message dans le journal des communications avant de l ajouter.',
		'add_log_button' => 'Ajouter au journal et mettre a jour la demande',
		'unsaved_changes_warning' => 'Vous avez des modifications non enregistrées. Voulez-vous quitter cette page et les supprimer?',
		'request_id' => '# de la demande',
		'request_title' => 'Titre de la demande',
		'request_subject' => 'Objet de la demande',
		'first_sprint_start' => 'Date de début du premier sprint',
		'first_sprint_end' => 'Date de fin du premier sprint',
		'sprint_schedule' => 'Calendrier du sprint',
		'sprint_defects' => 'Défauts du sprint',
		'client_lastname' => 'Nom du client',
		'client_firstname' => 'Prénom du client',
		'client_email' => 'Courriel du client',
		'request_language' => 'Langue demandee initialement',
		'language_english' => 'Anglais',
		'language_french' => 'Francais',
		'department_agency' => 'Ministère/organisme',
		'select_department_agency' => 'Sélectionnez un ministère ou organisme',
		'department_agency_hint' => 'Facultatif. Commencez à saisir un ministère, un organisme ou un acronyme, ou entrez une autre organisation.',
		'department_agency_readonly_hint' => 'Ministère ou organisme enregistré lors de la demande initiale. Ce champ est en lecture seule.',
		'department_agency_review' => 'Vérification requise : cette valeur ne figure pas dans le répertoire des organisations. Confirmez-la ou sélectionnez une organisation reconnue.',
		'department_agency_readonly_review' => 'Vérification requise : cette valeur ne figure pas dans le répertoire des organisations. Confirmez-la auprès de la personne qui a fait la demande et demandez à un administrateur de la mettre à jour au besoin.',
		'client_phone' => 'Numéro de téléphone client',
		'date_received' => 'Date de réception',
		'date_updated' => 'Date de mise à jour',
		'date_required' => 'Date requise',
		'coaching_session_date' => 'Date de la séance de coaching demandée',
		'date_resolved' => 'Date de résolution',
		'status' => 'Statut',
		'select_status' => 'Sélectionnez un statut',
		'intended_audience' => 'Public cible',
		'select_audience' => 'Sélectionnez un type de public',
		'no' => 'Non',
		'yes' => 'Oui',
		'catalogue_name' => 'Domaine de service',
		'select_catalogue' => 'Sélectionnez un domaine de service',
		'service_name' => 'Service',
		'select_service' => 'Sélectionnez un service',
		'subservice_name' => 'Besoin précis',
		'select_subservice' => 'Sélectionnez un besoin précis',
		'attachments_heading' => 'Pièces jointes',
		'attachment' => 'Pièce jointe',
		'url_only' => 'URL uniquement',
		'view_attachment' => 'Consulter la pièce jointe',
		'files_heading' => 'Fichiers',
		'upload_file' => 'Télécharger un fichier',
		'checkbox' => 'Case à cocher',
		'file_name' => 'Nom du fichier',
		'file_type' => 'Type de fichier',
		'file_size' => 'Taille du fichier',
		'date_submitted' => 'Date de soumission',
		'action' => 'Action',
		'download' => 'Télécharger',
		'delete' => 'Supprimer',
		'na' => 'N/D',
		'no_files_found' => 'Aucun fichier trouvé.',
		'select_all' => 'Tout sélectionner',
		'download_all' => 'Tout télécharger',
		'communications_heading' => 'Communications',
		'communications_language_guidance' => 'Pour respecter les exigences linguistiques des WCAG, rédigez cette entrée du journal des communications en français, puisque cette page est en français.',
		'view_existing_comms' => 'Afficher les communications existantes',
		'add_new_commlog' => 'Ajouter une nouvelle entrée au journal des communications du AATIA',
		'staff_use_only' => 'À l\'usage du AATIA uniquement',
		'assigned_team_member' => 'Membre assigné de l\'équipe AATIA',
		'select_team_member' => 'Sélectionnez un membre de l\'équipe',
		'reset_sla_timer' => 'Besoin de réinitialiser la minuterie SLA? Choisissez la nouvelle date de début',
		'update_request' => 'Mettre à jour',
		'cancel' => 'Annuler',
		'back_to_request' => 'Retour aux details de la demande',
		'resolved_email_status' => 'Courriel de resolution au client',
		'resolved_email_sent' => 'Envoye',
		'resolved_email_not_sent' => 'Non envoye',
		'resolved_email_sent_on' => 'Envoye le',
		'resolved_email_send_button' => 'Envoyer le courriel de resolution + sondage',
		'resolved_email_missing_client' => 'Une adresse courriel client est requise avant l\'envoi.',
		'resolved_email_send_success' => 'Le courriel de resolution + sondage a ete envoye avec succes.',
		'resolved_email_send_failed' => 'Echec de l\'envoi du courriel de resolution + sondage. Veuillez reessayer.',
		'view_survey_links' => 'Voir les liens du sondage',
		'required' => 'requis',
		'fieldset_request_details' => 'Détails de la demande',
		'fieldset_client_info' => 'Renseignements sur le client',
		'fieldset_dates' => 'Dates'
	]
];

$t = $translations[$lang];
$sharedTranslations = require __DIR__ . "/lang/{$lang}.php";
$t['download_all'] = $sharedTranslations['attachment_download_selected'];
$t['select_file'] = $sharedTranslations['attachment_select_file'];
$t['select_file_to_download'] = $sharedTranslations['attachment_select_file_to_download'];
$t['delete_file_confirmation'] = $sharedTranslations['attachment_delete_file_confirmation'];
$t['image_preview_opened'] = $sharedTranslations['attachment_image_preview_opened'];
$t['image_preview_title'] = $sharedTranslations['attachment_image_preview_title'];
$t['preview_image'] = $sharedTranslations['attachment_preview_image'];
$t['close_image_preview'] = $sharedTranslations['attachment_close_image_preview'];

// ============================================================================
// FORM PROCESSING
// ============================================================================

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
	require('includes/editrequest-processing.php');
}

// ============================================================================
// FETCH REQUEST DATA
// ============================================================================

$status = getGetValue('status');
$focusTarget = getGetValue('focus');

$statusFallback = $_SESSION['edit_section_status'] ?? null;
unset($_SESSION['edit_section_status']);
if (
	empty($status)
	&& is_array($statusFallback)
	&& (int) ($statusFallback['request_id'] ?? 0) === (int) $requestuid
) {
	$status = (string)($statusFallback['status'] ?? '');
	if (empty($focusTarget)) {
		$focusTarget = (string)($statusFallback['focus'] ?? '');
	}
}

if (empty($focusTarget)) {
	if (in_array($status, ['uploadsuccess', 'uploadfailed'], true)) {
		$focusTarget = 'upload';
	} elseif (in_array($status, ['logsuccess', 'logfailed'], true)) {
		$focusTarget = 'log';
	} elseif (in_array($status, ['success', 'failed', 'resolvedemailsent', 'resolvedemailmissing', 'resolvedemailfailed'], true)) {
		$focusTarget = 'update';
	}
}
$result = mysqli_query($link, "SELECT requestid FROM tbltriage WHERE id = '$requestuid'");
$row = mysqli_fetch_assoc($result);
$requestid = $row['requestid'];

$pageTitle = $t['page_title'] . ' - a11y-' . $requestid;
$pageDescription = '';

include 'includes/template/head.php';

?>
<?php include 'includes/template/header.php'; ?>

<main role="main" property="mainContentOfPage" class="container">
	<h1 property="name" id="wb-cont"><?php echo $t['page_title']; ?> - a11y-<?php echo $requestid; ?></h1>
	<?php
	$uploadErrorFlash = $_SESSION['upload_error_message'] ?? null;
	unset($_SESSION['upload_error_message']);
	$uploadErrorMessage = '';
	if (is_array($uploadErrorFlash) && (int) ($uploadErrorFlash['request_id'] ?? 0) === (int) $requestuid) {
		$uploadErrorMessage = (string) ($uploadErrorFlash['message'] ?? '');
	} elseif (is_string($uploadErrorFlash) && $status === 'uploadfailed') {
		$uploadErrorMessage = $uploadErrorFlash;
	}

	$requestUpdateFeedback = $_SESSION['request_update_feedback'] ?? null;
	unset($_SESSION['request_update_feedback']);

	$statusChangeFeedback = is_array($requestUpdateFeedback['status_change'] ?? null)
		? $requestUpdateFeedback['status_change']
		: null;
	$changedFieldLabelsFeedback = is_array($requestUpdateFeedback['changed_fields'] ?? null)
		? array_values(array_filter(array_map('strval', $requestUpdateFeedback['changed_fields'])))
		: [];
	?>

	<?php if ($status == 'success'): ?>
		<section id="update-status-message" class="alert alert-success" role="status" aria-live="polite" tabindex="-1">
			<h2><?php echo $t['success_heading']; ?></h2>
			<ul>
				<li><?php echo $t['success_message']; ?></li>
				<?php if (!empty($statusChangeFeedback['from']) && !empty($statusChangeFeedback['to'])): ?>
					<li>
						<?php echo htmlspecialchars($t['status_changed_label'], ENT_QUOTES, 'UTF-8'); ?>:
						<?php echo htmlspecialchars((string) $statusChangeFeedback['from'], ENT_QUOTES, 'UTF-8'); ?>
						&rarr;
						<?php echo htmlspecialchars((string) $statusChangeFeedback['to'], ENT_QUOTES, 'UTF-8'); ?>
					</li>
				<?php endif; ?>
				<?php if (!empty($changedFieldLabelsFeedback)): ?>
					<li>
						<?php echo htmlspecialchars($t['updated_fields_label'], ENT_QUOTES, 'UTF-8'); ?>:
						<?php echo htmlspecialchars(implode(', ', $changedFieldLabelsFeedback), ENT_QUOTES, 'UTF-8'); ?>
					</li>
				<?php endif; ?>
			</ul>
		</section>
	<?php elseif ($status == 'resolvedemailsent'): ?>
		<section id="update-status-message" class="alert alert-success" role="status" aria-live="polite" tabindex="-1">
			<h2><?php echo $t['success_heading']; ?></h2>
			<ul>
				<li><?php echo $t['resolved_email_send_success']; ?></li>
			</ul>
		</section>
	<?php elseif ($status == 'failed'): ?>
		<section id="update-status-message" class="alert alert-danger" role="alert" aria-live="assertive" tabindex="-1">
			<h2><?php echo $t['failed_heading']; ?></h2>
			<ul>
				<li><?php echo $t['failed_message']; ?></li>
			</ul>
		</section>
	<?php elseif ($status == 'resolvedemailmissing'): ?>
		<section id="update-status-message" class="alert alert-danger" role="alert" aria-live="assertive" tabindex="-1">
			<h2><?php echo $t['failed_heading']; ?></h2>
			<ul>
				<li><?php echo $t['resolved_email_missing_client']; ?></li>
			</ul>
		</section>
	<?php elseif ($status == 'resolvedemailfailed'): ?>
		<section id="update-status-message" class="alert alert-danger" role="alert" aria-live="assertive" tabindex="-1">
			<h2><?php echo $t['failed_heading']; ?></h2>
			<ul>
				<li><?php echo $t['resolved_email_send_failed']; ?></li>
			</ul>
		</section>
	<?php endif; ?>

	<?php
	// Fetch request data
	$sql = "SELECT * FROM tbltriage WHERE id='$requestuid'";
	$result = mysqli_query($link, $sql);

	if (mysqli_num_rows($result) > 0) {
		$row = mysqli_fetch_assoc($result);

		$effectiveAtype = (int)($_SESSION['atype'] ?? 0);
		$isAdministrativeAccess = !isRoleTestMode() && (isSuperAdmin() || isAdmin());
		if ($effectiveAtype === 4 && !$isAdministrativeAccess) {
			$teamIds = getEffectiveTeamIds($link);
			$requestContactId = rmt_resolve_responsible_team_id(
				$link,
				(int) ($row['catalogueid'] ?? 0),
				(int) ($row['serviceid'] ?? 0),
				(int) ($row['subserviceid'] ?? 0)
			);

			if ($requestContactId <= 0 || !in_array((string)$requestContactId, $teamIds, true)) {
				header("Location: " . app_path("/requests.php?lang=$lang&status=accessdenied"));
				exit();
			}
		} elseif ($effectiveAtype === 5 && !$isAdministrativeAccess) {
			$effectiveEmployeeId = getEffectiveEmployeeUserId($link);
			if ((int)($row['workerid'] ?? 0) !== $effectiveEmployeeId) {
				header("Location: " . app_path("/requests.php?lang=$lang&status=accessdenied"));
				exit();
			}
		}

		$departmentAgency = '';
		$originalRequestLang = rmt_get_request_language($link, (int) $requestuid, $_SESSION['lang'] ?? 'en');
		$originalRequestLangLabel = ($originalRequestLang === 'fr') ? $t['language_french'] : $t['language_english'];
		$deptPrefixRegex = '/^(Department\/agency|Ministère\/organisme):\s*(.+)$/miu';

		$intakeResult = mysqli_query($link, "SELECT id, notes FROM tblcommlog WHERE triageid = '$requestuid' AND status = '1' ORDER BY id ASC");
		while ($intakeRow = mysqli_fetch_assoc($intakeResult)) {
			$intakeNote = trim((string)($intakeRow['notes'] ?? ''));
			if (preg_match($deptPrefixRegex, $intakeNote, $matches)) {
				$departmentAgency = trim($matches[2]);
			}
		}
		$departmentAgency = rmt_get_localized_department_name($link, $departmentAgency, $lang);
		$departments = rmt_get_department_directory($link, $lang);
		$departmentAgencyNeedsReview = $departmentAgency !== '' && !rmt_department_directory_contains($departments, $departmentAgency);
		$departmentOptions = rmt_department_directory_options($departments, $departmentAgency);
		$departmentInputValue = rmt_department_directory_input_value($departmentOptions, $departmentAgency);
	?>

		<form method="POST" enctype="multipart/form-data" action="editrequest.php?lang=<?php echo $lang; ?>&id=<?php echo $row['id']; ?>">

			<input type="hidden" name="requestlang" value="<?php echo htmlspecialchars($originalRequestLang, ENT_QUOTES, 'UTF-8'); ?>">

			<?php
			$inTestMode = isRoleTestMode();
			$canFullFieldEdit = rmt_has_admin_access();
			$isManagerAccount = ((int)($_SESSION['atype'] ?? 0) === 3);
			$isTeamLeadAccount = ((int)($_SESSION['atype'] ?? 0) === 4);
			$canEditStatusAndWorker = canEditRequests();
			$canEditRequestSubject = $canFullFieldEdit || $isManagerAccount || $isTeamLeadAccount;
			$canEditWorkerid = in_array((int)($_SESSION['atype'] ?? 0), [3, 4, 5], true) || $canFullFieldEdit;
			$canEditSlaTimer = $canFullFieldEdit || $isManagerAccount;
			$readonly = !$canFullFieldEdit;
			$serviceid = $row['serviceid'];
			$catalogueid = $row['catalogueid'];
			$dateRange = getDateRange(1);
			$dateRequiredLabel = ($catalogueid == 5 && $serviceid != 47) ? $t['coaching_session_date'] : $t['date_required'];
			?>

			<!-- Status and assignment (standalone row at top) -->
			<div class="row">
				<div class="col-md-6">
					<?php
					$statuses = getDropdownOptions($link, 'tblstatus', $lang);
					$statusOptions = [];
					while ($statusOption = mysqli_fetch_assoc($statuses)) {
						$statusOptions[] = $statusOption;
					}
					echo renderSelect('statusid', $t['status'], $statusOptions, $row['statusid'], true, $t['select_status'], !$canEditStatusAndWorker, true);
					?>
				</div>
				<div class="col-md-6">
					<div class="form-group">
						<label for="workerid"><span class="field-name"><?php echo $t['assigned_team_member']; ?>:</span></label>
						<select class="form-control full-width" id="workerid" name="workerid" <?php echo $canEditWorkerid ? '' : 'disabled="disabled"'; ?>>
							<option value="0"><?php echo $t['select_team_member']; ?></option>
							<?php
							$contactid = rmt_resolve_responsible_team_id(
								$link,
								(int) ($row['catalogueid'] ?? 0),
								(int) ($row['serviceid'] ?? 0),
								(int) ($row['subserviceid'] ?? 0)
							);
							if (!$contactid) {
								$contactid = 1;
							}

							$currentWorkerId = (int) ($row['workerid'] ?? 0);
							$currentWorkerIncluded = false;
							$result2 = mysqli_query($link, "SELECT * FROM tblusers WHERE status='1' AND atype <= 5 ORDER BY firstname ASC, lastname ASC");
							while ($row2 = mysqli_fetch_array($result2)) {
								$tarray = array_filter(explode(",", $row2['team']));
								if ($contactid && !in_array($contactid, $tarray)) {
									continue;
								}
								$isCurrentWorker = $currentWorkerId === (int) $row2['id'];
								$currentWorkerIncluded = $currentWorkerIncluded || $isCurrentWorker;
							?>
								<option value="<?php echo (int) $row2['id']; ?>" <?php echo $isCurrentWorker ? 'selected' : ''; ?>>
									<?php echo htmlspecialchars($row2['firstname'] . ' ' . $row2['lastname'], ENT_QUOTES, 'UTF-8'); ?>
								</option>
							<?php } ?>
							<?php if ($currentWorkerId > 0 && !$currentWorkerIncluded):
								$currentWorkerResult = mysqli_query($link, "SELECT firstname, lastname FROM tblusers WHERE id = '$currentWorkerId' LIMIT 1");
								$currentWorker = $currentWorkerResult ? mysqli_fetch_assoc($currentWorkerResult) : null;
								if ($currentWorker):
							?>
								<option value="<?php echo $currentWorkerId; ?>" selected>
									<?php echo htmlspecialchars(trim((string) $currentWorker['firstname'] . ' ' . (string) $currentWorker['lastname']), ENT_QUOTES, 'UTF-8'); ?>
								</option>
							<?php endif; endif; ?>
						</select>
						<?php if (!$canEditWorkerid): ?>
							<input type="hidden" name="workerid" value="<?php echo (int)($row['workerid'] ?? 0); ?>" />
						<?php endif; ?>
					</div>
				</div>
			</div>

			<!-- Fieldset: Request Details -->
			<fieldset>
				<legend><?php echo $t['fieldset_request_details']; ?></legend>

				<!-- Row: Request ID | Request Title -->
				<div class="row">
					<div class="col-md-6">
						<?php echo renderTextInput('requestid', $t['request_id'], $row['requestid'], false, true, 'text', '', true); ?>
					</div>
					<div class="col-md-6">
						<?php echo renderTextInput('requesttitle', $t['request_title'], $row['title'], false, true, 'text', '', true); ?>
					</div>
				</div>
				<div class="row">
					<div class="col-md-12">
						<?php echo renderTextInput('request_subject', $t['request_subject'], $row['request_subject'] ?? '', $canEditRequestSubject, !$canEditRequestSubject, 'text', 'maxlength="500"', true); ?>
					</div>
				</div>

				<!-- Row: Catalogue | Service -->
				<?php
				$catalogues = getDropdownOptions($link, 'tblcatalogue', $lang);
				$catalogueOptions = [];
				while ($catalogue = mysqli_fetch_assoc($catalogues)) {
					$catalogueOptions[] = $catalogue;
				}
				?>
				<div class="row">
					<div class="col-md-6">
						<div class="form-group">
							<label for="catalogueid"><span class="field-name"><?php echo $t['catalogue_name']; ?>: <strong>(<?php echo $t['required']; ?>)</strong></span></label>
							<select class="form-control full-width" id="catalogueid" name="catalogueid" onchange="ajax1(this.value, 'edit')" required <?php echo $readonly ? 'disabled="disabled"' : ''; ?>>
								<option value=""><?php echo $t['select_catalogue']; ?></option>
								<?php foreach ($catalogueOptions as $option): ?>
									<option value="<?php echo $option['id']; ?>" <?php echo ($row['catalogueid'] == $option['id']) ? 'selected' : ''; ?>>
										<?php echo $option['name']; ?>
									</option>
								<?php endforeach; ?>
							</select>
						</div>
					</div>
					<div class="col-md-6">
						<?php if (hasValue($row['catalogueid'])): ?>
							<?php $services = getServicesByCategory($link, $row['catalogueid'], $lang); ?>
							<?php if (mysqli_num_rows($services) > 0): ?>
							<div class="form-group divservice">
								<label for="serviceid"><span class="field-name"><?php echo $t['service_name']; ?>:</span></label>
								<select class="form-control full-width" id="serviceid" name="serviceid" onchange="ajax2(this.value, 'edit')" <?php echo $readonly ? 'disabled="disabled"' : ''; ?>>
									<option value=""><?php echo $t['select_service']; ?></option>
									<?php while ($service = mysqli_fetch_assoc($services)): ?>
										<option value="<?php echo $service['id']; ?>" <?php echo ($row['serviceid'] == $service['id']) ? 'selected' : ''; ?>>
											<?php echo $service['name']; ?>
										</option>
									<?php endwhile; ?>
								</select>
							</div>
							<?php else: ?>
								<div class="form-group divservice"></div>
							<?php endif; ?>
						<?php else: ?>
							<div class="form-group divservice"></div>
						<?php endif; ?>
					</div>
				</div>

				<!-- Row: Subservice -->
				<?php
				if (hasValue($row['serviceid'])) {
					$subservices = getSubservicesByService($link, $row['serviceid'], $lang);
					if (mysqli_num_rows($subservices) > 0) {
				?>
						<div class="row">
							<div class="col-md-6">
								<div class="form-group divsubservice">
									<label for="subserviceid"><span class="field-name"><?php echo $t['subservice_name']; ?>: <strong>(<?php echo $t['required']; ?>)</strong></span></label>
									<select class="form-control full-width" id="subserviceid" name="subserviceid" required <?php echo $readonly ? 'disabled="disabled"' : ''; ?>>
										<option value=""><?php echo $t['select_subservice']; ?></option>
										<?php while ($subservice = mysqli_fetch_assoc($subservices)): ?>
											<option value="<?php echo $subservice['id']; ?>" <?php echo ($row['subserviceid'] == $subservice['id']) ? 'selected' : ''; ?>>
												<?php echo $subservice['name']; ?>
											</option>
										<?php endwhile; ?>
									</select>
								</div>
							</div>
						</div>
				<?php
					} else {
						echo '<div class="form-group divsubservice"></div>';
					}
				} else {
					echo '<div class="form-group divsubservice"></div>';
				}
				?>

				<?php if ($row['subserviceid'] == 95): ?>
					<!-- Sprint fields (subserviceid 95 only) -->
					<div class="row">
						<div class="col-md-6">
							<?php echo renderDateInput('firstsprintstartdate', $t['first_sprint_start'], $row['firstsprintstartdate'], false, null, null, $readonly); ?>
						</div>
						<div class="col-md-6">
							<?php echo renderDateInput('firstsprintenddate', $t['first_sprint_end'], $row['firstsprintenddate'], false, null, null, $readonly); ?>
						</div>
					</div>
					<div class="row">
						<div class="col-md-6">
							<?php echo renderTextInput('sprintschedule', $t['sprint_schedule'], $row['sprintschedule'], false, $readonly, 'text', '', true); ?>
						</div>
						<div class="col-md-6">
							<?php echo renderTextInput('sprintdefects', $t['sprint_defects'], $row['sprintdefects'], false, $readonly, 'text', '', true); ?>
						</div>
					</div>
				<?php endif; ?>

			</fieldset>

			<!-- Fieldset: Client Information -->
			<fieldset>
				<legend><?php echo $t['fieldset_client_info']; ?></legend>

				<!-- Row: Client Last Name | Client First Name -->
				<div class="row">
					<div class="col-md-6">
						<?php echo renderTextInput('clientlname', $t['client_lastname'], $row['clientlname'], false, $readonly, 'text', '', true); ?>
					</div>
					<div class="col-md-6">
						<?php echo renderTextInput('clientfname', $t['client_firstname'], $row['clientfname'], false, $readonly, 'text', '', true); ?>
					</div>
				</div>

				<!-- Row: Client Email | Department/Agency from intake -->
				<div class="row">
					<div class="col-md-6">
						<?php echo renderTextInput('clientemail', $t['client_email'], $row['clientemail'], false, $readonly, 'email', '', true); ?>
					</div>
					<div class="col-md-6">
						<div class="form-group">
							<label for="departmentagency"><span class="field-name"><?php echo htmlspecialchars($t['department_agency'], ENT_QUOTES, 'UTF-8'); ?></span></label>
							<input
								type="text"
								class="form-control full-width"
								id="departmentagency"
								name="departmentagency"
								list="departmentagency-options"
								value="<?php echo htmlspecialchars($departmentInputValue, ENT_QUOTES, 'UTF-8'); ?>"
								autocomplete="off"
								aria-describedby="departmentagency-hint<?php echo $departmentAgencyNeedsReview ? ' departmentagency-review' : ''; ?>"
								<?php echo $readonly ? '' : 'placeholder="' . htmlspecialchars($t['select_department_agency'], ENT_QUOTES, 'UTF-8') . '"'; ?>
								<?php echo $readonly ? 'readonly="readonly"' : ''; ?>
							>
							<datalist id="departmentagency-options">
								<?php foreach ($departmentOptions as $department): ?>
									<option
										value="<?php echo htmlspecialchars($department['label'], ENT_QUOTES, 'UTF-8'); ?>"
										data-name="<?php echo htmlspecialchars($department['name'], ENT_QUOTES, 'UTF-8'); ?>"
										data-abbreviation="<?php echo htmlspecialchars(rmt_department_directory_abbreviation($department), ENT_QUOTES, 'UTF-8'); ?>"
									></option>
								<?php endforeach; ?>
							</datalist>
							<p id="departmentagency-hint"><?php echo htmlspecialchars($readonly ? $t['department_agency_readonly_hint'] : $t['department_agency_hint'], ENT_QUOTES, 'UTF-8'); ?></p>
							<?php if (!$readonly || $departmentAgencyNeedsReview): ?>
								<p id="departmentagency-review" class="alert alert-warning" role="status"<?php echo $departmentAgencyNeedsReview ? '' : ' hidden'; ?>><?php echo htmlspecialchars($readonly ? $t['department_agency_readonly_review'] : $t['department_agency_review'], ENT_QUOTES, 'UTF-8'); ?></p>
							<?php endif; ?>
						</div>
					</div>
				</div>

				<!-- Row: Request language and client phone -->
				<div class="row">
					<div class="col-md-6">
						<?php echo renderTextInput('requestlang_display', $t['request_language'], $originalRequestLangLabel, false, true, 'text', '', true); ?>
					</div>
					<div class="col-md-6">
						<?php echo renderTextInput('clientphone', $t['client_phone'], $row['clientphone'], false, $readonly, 'tel', 'data-rule-phoneUS="true"', true); ?>
					</div>
				</div>

				<?php if (in_array($catalogueid, [8, 9]) && hasValue($row['audienceid'] ?? null)): ?>
					<div class="row">
						<div class="col-md-6">
							<?php if (in_array($catalogueid, [8, 9]) && hasValue($row['audienceid'] ?? null)): ?>
								<?php
								$audienceOptions = [];
								if (function_exists('rmt_db_table_exists') && rmt_db_table_exists($link, 'tblaudience')) {
									$audiences = getDropdownOptions($link, 'tblaudience', $lang);
									while ($audience = mysqli_fetch_assoc($audiences)) {
										$audienceOptions[] = $audience;
									}
								} else {
									$audienceOptions[] = [
										'id' => (string) ($row['audienceid'] ?? '0'),
										'name' => $t['na'] . ' (' . (string) ($row['audienceid'] ?? '') . ')',
									];
								}
								echo renderSelect('audience', $t['intended_audience'], $audienceOptions, $row['audienceid'], true, $t['select_audience'], $readonly, true);
								?>
							<?php endif; ?>
						</div>
					</div>
				<?php endif; ?>

			</fieldset>

			<!-- Fieldset: Dates -->
			<fieldset>
				<legend><?php echo $t['fieldset_dates']; ?></legend>

				<!-- Row: Date Received | Date Updated -->
				<div class="row">
					<div class="col-md-6">
												<?php echo renderDateInput('datereceived', $t['date_received'], $row['datereceived'], false, $dateRange['min'], $dateRange['max'], true, true); ?>
					</div>
					<div class="col-md-6">
						<?php echo renderDateInput('dateupdated', $t['date_updated'], $row['dateupdated'], false, $dateRange['min'], $dateRange['max'], true); ?>
					</div>
				</div>

				<!-- Row: Date Required | Date Resolved -->
				<div class="row">
					<div class="col-md-6">
						<?php
						$dateRequiredMin = $dateRange['min'];
						$dateRequiredMax = $dateRange['max'];
						$storedDateRequired = substr((string) ($row['daterequired'] ?? ''), 0, 10);
						if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $storedDateRequired) && $storedDateRequired < $dateRequiredMin) {
							$dateRequiredMin = $storedDateRequired;
						}
						if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $storedDateRequired) && $storedDateRequired > $dateRequiredMax) {
							$dateRequiredMax = $storedDateRequired;
						}
						echo renderDateInput('daterequired', $dateRequiredLabel, $row['daterequired'], false, $dateRequiredMin, $dateRequiredMax, $readonly);
						?>
					</div>
					<?php if (rmt_is_terminal_status_id($link, $row['statusid'])): ?>
						<div class="col-md-6">
							<?php echo renderDateInput('dateresolved', $t['date_resolved'], $row['dateresolved'], false, $dateRange['min'], $dateRange['max'], true); ?>
						</div>
					<?php endif; ?>
				</div>

				<div class="row">
					<div class="col-md-6">
						<?php
						$eslatimer = $row['slatimer'];
						$slatimerValue = (empty($eslatimer) || is_null($eslatimer)) ? $row['datereceived'] : $eslatimer;
						if ($canEditSlaTimer) {
							$slatimerMin = date('Y-m-d', strtotime('-1 years'));
							$slatimerMax = date('Y-m-d', strtotime('+1 years'));
							$storedSlaTimer = substr((string) $slatimerValue, 0, 10);
							if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $storedSlaTimer) && $storedSlaTimer < $slatimerMin) {
								$slatimerMin = $storedSlaTimer;
							}
							if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $storedSlaTimer) && $storedSlaTimer > $slatimerMax) {
								$slatimerMax = $storedSlaTimer;
							}
						?>
							<div class="form-group">
								<label for="slatimer"><span class="field-name"><?php echo $t['reset_sla_timer']; ?>:</span></label>
								<input type="date" class="form-control" id="slatimer" name="slatimer"
									min="<?php echo htmlspecialchars($slatimerMin, ENT_QUOTES, 'UTF-8'); ?>"
									max="<?php echo htmlspecialchars($slatimerMax, ENT_QUOTES, 'UTF-8'); ?>"
									value="<?php echo htmlspecialchars($slatimerValue, ENT_QUOTES, 'UTF-8'); ?>" required />
							</div>
						<?php } else { ?>
							<input type="hidden" id="slatimer" name="slatimer" value="<?php echo htmlspecialchars($slatimerValue, ENT_QUOTES, 'UTF-8'); ?>" />
						<?php } ?>
					</div>
				</div>

			</fieldset>

			<div class="form-group form-buttons">
				<button type="submit" name="form_action" value="update_request" class="btn btn-primary"><?php echo $t['update_request']; ?></button>
				<a class="btn btn-default" href="viewrequest.php?lang=<?php echo $lang; ?>&erid=<?php echo base64_encode((string)$row['id']); ?>&reqid=<?php echo urlencode('a11y-' . $row['requestid']); ?>"><?php echo htmlspecialchars($t['cancel'], ENT_QUOTES, 'UTF-8'); ?></a>
			</div>

			<?php
			$resolvedEmailSentDate = rmt_get_resolved_email_sent_date($link, (int)$requestuid);
			$resolvedEmailSent = ($resolvedEmailSentDate !== null && $resolvedEmailSentDate !== '');
			$isResolvedStatus = rmt_is_resolved_status_id($link, (int)($row['statusid'] ?? 0));
			$catalogueSurveyResult = mysqli_query($link, "SELECT survey FROM tblcatalogue WHERE id = '" . (int) $catalogueid . "' LIMIT 1");
			$catalogueSurvey = $catalogueSurveyResult ? mysqli_fetch_assoc($catalogueSurveyResult) : null;
			$surveyEnabled = ((int) ($catalogueSurvey['survey'] ?? 0) === 1);
			$encodedRequestId = base64_encode((string)$requestuid);
			$returnToEdit = rawurlencode(app_path('/editrequest.php?lang=' . $lang . '&id=' . (int)$row['id']));
			?>
			<?php if ($isResolvedStatus): ?>
				<h2><?php echo $t['resolved_email_status']; ?></h2>
				<p>
					<strong><?php echo $resolvedEmailSent ? $t['resolved_email_sent'] : $t['resolved_email_not_sent']; ?></strong>
					<?php if ($resolvedEmailSent): ?>
						- <?php echo $t['resolved_email_sent_on']; ?> <?php echo htmlspecialchars($resolvedEmailSentDate, ENT_QUOTES, 'UTF-8'); ?>
					<?php endif; ?>
				</p>
				<?php if (!$resolvedEmailSent): ?>
					<?php if (!empty($row['clientemail'])): ?>
						<div class="form-group form-buttons">
							<button type="submit"
								class="btn btn-primary"
								formaction="<?= htmlspecialchars(app_url('client-survey-link.php?lang=' . urlencode($lang) . '&erid=' . urlencode($encodedRequestId) . '&return_to=' . $returnToEdit)) ?>"
								formmethod="post"
								name="email_action"
								value="send_resolved_email"><?php echo $t['resolved_email_send_button']; ?></button>
						</div>
					<?php else: ?>
						<p><?php echo $t['resolved_email_missing_client']; ?></p>
					<?php endif; ?>
				<?php endif; ?>
				<?php if ($surveyEnabled): ?>
					<p><a class="btn btn-default" href="<?= htmlspecialchars(app_url('client-survey-link.php?lang=' . urlencode($lang) . '&erid=' . urlencode($encodedRequestId))) ?>"><?php echo htmlspecialchars($t['view_survey_links'], ENT_QUOTES, 'UTF-8'); ?></a></p>
				<?php endif; ?>
			<?php endif; ?>

			<?php
			// Attachments section
			$attach1 = $row['attach1'];
			$attach2 = $row['attach2'];
			$attach3 = $row['attach3'];

			if (hasValue($attach1) || hasValue($attach2) || hasValue($attach3)):
			?>
				<h2><?php echo $t['attachments_heading']; ?></h2>
				<div class="row">
					<?php for ($i = 1; $i <= 3; $i++):
						$attachVar = "attach$i";
						$attachValue = $$attachVar;
						$viewLink = hasValue($attachValue)
							? ' - <a href="' . htmlspecialchars($attachValue, ENT_QUOTES, 'UTF-8') . '" target="_blank"><span class="glyphicon glyphicon-file"></span> ' . $t['view_attachment'] . ' ' . $i . '</a>'
							: '';
					?>
						<div class="col-md-6">
							<div class="form-group">
								<label for="attach<?php echo $i; ?>"><span class="field-name"><?php echo $t['attachment']; ?> <?php echo $i; ?> (<?php echo $t['url_only']; ?>)</span><?php echo $viewLink; ?></label>
								<input type="text" autocomplete="url" class="form-control full-width" id="attach<?php echo $i; ?>" name="attach<?php echo $i; ?>" value="<?php echo htmlspecialchars($attachValue ?? '', ENT_QUOTES, 'UTF-8'); ?>" <?php echo $readonly ? 'readonly="readonly"' : ''; ?>>
							</div>
						</div>
					<?php endfor; ?>
				</div>
			<?php endif; ?>

			<?php include 'includes/editrequest-files-section.php'; ?>

			<?php include 'includes/editrequest-communications-section.php'; ?>
		</form>

		<p>
			<a href="viewrequest.php?lang=<?php echo $lang; ?>&erid=<?php echo base64_encode((string)$row['id']); ?>&reqid=<?php echo urlencode('a11y-' . $row['requestid']); ?>"><?php echo htmlspecialchars($t['back_to_request'], ENT_QUOTES, 'UTF-8'); ?></a>
		</p>

	<?php
	}
	?>
	<?php include 'includes/template/page-details.php'; ?>
</main>

<?php include 'includes/template/footer.php'; ?>
<?php include 'includes/template/scripts.php'; ?>
<?php include 'includes/editrequest-scripts.php'; ?>

</body>

</html>
<?php mysqli_close($link); ?>