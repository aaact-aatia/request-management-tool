<?php
// Detect language from query parameter, default to English  
$lang = isset($_GET['lang']) && $_GET['lang'] === 'fr' ? 'fr' : 'en';

// Language-aware column selection for database queries
$nameField = $lang == 'fr' ? 'namefr' : 'nameen';

// Translations
$translations = [
	'en' => [
		'page_title' => 'Request details - a11y-',
		'title_suffix' => ' - Request Management Tool - Accessibility, Accommodation and Adaptive Computer Technology (AAACT)',
		'success' => 'Success',
		'success_updated' => 'You have successfully updated the request, thank you!',
		'success_status_updated' => 'Status updated from %s to %s.',
		'success_fields_updated' => 'Request details updated:',
		'success_submitted' => 'You have successfully submitted a new request, details are below. Thank you!',
		'success_submitted_with_request' => 'Request %s has been successfully submitted, details are below. Thank you!',
		'success_css' => 'You have successfully submitted the client satisfaction survey. Thank you!',
		'success_css_sent' => 'You have successfully marked the survey as sent. Thank you!',
		'edit' => 'Edit',
		'delete' => 'Delete',
		'request' => 'request',
		'request_number' => 'Request number',
		'escalation_required' => 'Request is now past SLA, escalation required!',
		'past_sla' => 'Request is now past SLA!',
		'close_to_sla' => 'Request is close to SLA!',
		'urgent_review' => 'New request needs urgent review to determine proper service catalogue selection!',
		'fieldset_request_details' => 'Request details',
		'fieldset_client_info' => 'Client information',
		'fieldset_dates' => 'Dates',
		'title' => 'Title',
		'request_subject' => 'Request subject',
		'additional_info' => 'Additional information',
		'last_name' => 'Last name',
		'first_name' => 'First name',
		'client_email' => 'Client email',
		'request_language' => 'Original requested language',
		'language_english' => 'English',
		'language_french' => 'French',
		'send_email' => 'Send email',
		'department_agency' => 'Department/agency',
		'no_department_selected' => 'No department selected',
		'client_phone' => 'Client phone number',
		'source' => 'Source',
		'sprint_start' => 'Sprint Start Date',
		'sprint_end' => 'Sprint End Date',
		'sprint_schedule' => 'Sprint Schedule',
		'view_sprint_schedule' => 'View Sprint Schedule',
		'sprint_defect' => 'Sprint Defect',
		'view_sprint_defect' => 'View Sprint Defect',
		'date_received' => 'Date received',
		'sla_due_date' => 'SLA due date',
		'sla_days_required' => 'SLA days required',
		'business_days' => 'business days',
		'date_updated' => 'Date updated',
		'date_required' => 'Date required',
		'coaching_date' => 'Requested coaching session date',
		'date_resolved' => 'Date resolved',
		'status' => 'Status',
		'audience' => 'Audience',
		'details_new_window' => 'details (will open in a new window)',
		'yes' => 'Yes',
		'no' => 'No',
		'catalogue_name' => 'Service area',
		'service_name' => 'Service',
		'subservice_name' => 'Specific need',
		'assigned_member' => 'Assigned AAACT team member',
		'files' => 'Files',
		'checkbox' => 'CheckBox',
		'file_name' => 'File Name',
		'file_type' => 'File Type',
		'file_size' => 'File Size',
		'date_submitted' => 'Date Submitted',
		'action' => 'Action',
		'no_files' => 'No files found.',
		'select_all' => 'Select All',
		'download_all' => 'Download All',
		'download' => 'Download',
		'css_completed' => 'Client satisfaction survey',
		'resolved_email_status' => 'Resolved email to client',
		'resolved_email_sent' => 'Sent',
		'resolved_email_not_sent' => 'Not sent',
		'resolved_email_sent_on' => 'Sent on',
		'resolved_email_send_button' => 'Send resolved + survey email now',
		'resolved_email_missing_client' => 'Client email is missing for this request.',
		'resolved_email_send_success' => 'Resolved email sent to the client.',
		'resolved_email_send_failed' => 'Email could not be sent. Please verify GC Notify settings and try again.',
		'completed' => 'completed',
		'not_completed' => 'not completed',
		'overall_satisfaction' => 'Over-all satisfaction',
		'response_time' => 'Response time',
		'comments' => 'Comments',
		'na' => 'N/A',
		'css_send' => 'Use the resolved email action above to send the survey links.',
		'view_links' => 'Open client notification page',
		'view_survey_links' => 'View survey links',
		'survey_sent' => 'Survey was sent',
		'resend' => 'resend?',
		'mark_sent' => 'Mark survey as sent',
		'request_attachments' => 'Request attachments',
		'attachment_url' => 'Attachment',
		'delete_comment' => 'Delete comment',
		'no_comms' => 'No communications available!',
		'status_change_log' => 'Status change log',
		'status_change_previous' => 'Previous status',
		'status_change_new' => 'New status',
		'status_change_changed_on' => 'Changed on',
		'status_change_actor' => 'Changed by',
		'status_change_type' => 'Change type',
		'status_change_assignment_from' => 'Assignment from',
		'status_change_assignment_to' => 'Assignment to',
		'status_change_type_status' => 'Status change',
		'status_change_type_assignment' => 'Assignment change',
		'status_change_type_status_and_assignment' => 'Status and assignment change',
		'status_change_sla_due' => 'SLA due date snapshot',
		'status_change_sla_elapsed' => 'SLA elapsed snapshot',
		'status_change_no_entries' => 'No status changes logged yet.',
		'other_change_log' => 'Other request changes',
		'other_change_field' => 'Field',
		'other_change_old' => 'Previous value',
		'other_change_new' => 'New value',
		'other_change_no_entries' => 'No other request changes logged yet.',
		'other_change_client_comms' => 'Client communication log update',
		'other_change_staff_comms' => 'Staff communication log update',
		'other_change_staff_note' => 'Staff note added',
		'other_change_uploaded_file' => 'Uploaded file',
		'other_change_request_title' => 'Request title update',
		'other_change_survey_link_sent' => 'Client survey link',
		'other_change_survey_sent_value' => 'Sent (send #%d)',
		'other_change_survey_resent_value' => 'Resent (send #%d)',
		'change_log_staff_note' => 'Staff note',
		'change_log_client_communication' => 'Client communication',
		'change_log' => 'Request change log',
		'change_log_type_other' => 'Request information update',
		'change_log_summary' => 'Change',
		'change_log_previous' => 'From',
		'change_log_new' => 'To',
		'change_log_from' => 'From',
		'change_log_to' => 'To',
		'unassigned' => 'Unassigned',
		'change_log_details' => 'Details',
		'change_log_details_close' => 'Close details',
		'unknown_user' => 'Unknown user',
		'not_found_title' => 'Request not found!',
		'not_found_msg' => 'Sorry something went wrong with your request, please try again!',
		'delete_confirm' => 'Are you sure you want to delete this file?',
		'delete_success' => 'File deleted successfully!',
	],
	'fr' => [
		'page_title' => 'Détails de la demande - a11y-',
		'title_suffix' => ' - Outil de gestion des demandes - Bureau de l\'accessibilité des TI',
		'success' => 'Succès',
		'success_updated' => 'Vous avez mis à jour la demande avec succès, merci!',
		'success_status_updated' => 'Le statut a ete mis a jour de %s a %s.',
		'success_fields_updated' => 'Details de la demande mis a jour :',
		'success_submitted' => 'Vous avez soumis une nouvelle demande avec succès, les détails sont ci-dessous. Merci!',
		'success_submitted_with_request' => 'Demande %s soumise avec succès, les détails sont ci-dessous. Merci!',
		'success_css' => 'Vous avez soumis le sondage de satisfaction de la clientèle avec succès. Merci!',
		'success_css_sent' => 'Vous avez marqué le sondage comme envoyé avec succès. Merci!',
		'edit' => 'Modifier',
		'delete' => 'Supprimer',
		'request' => 'demande',
		'request_number' => 'Numéro de demande',
		'escalation_required' => 'La demande a dépassé le NdS, escalade requise!',
		'past_sla' => 'La demande a dépassé le NdS!',
		'close_to_sla' => 'La demande est proche de la NPS!',
		'urgent_review' => 'Une nouvelle demande nécessite un examen urgent pour déterminer la sélection appropriée du catalogue de services!',
		'fieldset_request_details' => 'Détails de la demande',
		'fieldset_client_info' => 'Renseignements sur le client',
		'fieldset_dates' => 'Dates',
		'title' => 'Titre',
		'request_subject' => 'Objet de la demande',
		'additional_info' => 'Renseignements supplémentaires',
		'last_name' => 'Nom',
		'first_name' => 'Prénom',
		'client_email' => 'Courriel du client',
		'request_language' => 'Langue demandee initiale',
		'language_english' => 'Anglais',
		'language_french' => 'Francais',
		'send_email' => 'Envoyer un courriel',
		'department_agency' => 'Ministère/organisme',
		'no_department_selected' => 'Aucun ministère ou organisme sélectionné',
		'client_phone' => 'Numéro de téléphone client',
		'source' => 'Source',
		'sprint_start' => 'Date de début du sprint',
		'sprint_end' => 'Date de fin du sprint',
		'sprint_schedule' => 'Calendrier du sprint',
		'view_sprint_schedule' => 'Voire le calendrier du sprint',
		'sprint_defect' => 'Défauts du sprint',
		'view_sprint_defect' => 'Voire les défauts du sprint',
		'date_received' => 'Date de réception',
		'sla_due_date' => 'Date d\'échéance du SLA',
		'sla_days_required' => 'Jours SLA requis',
		'business_days' => 'jours ouvrables',
		'date_updated' => 'Date mise à jour',
		'date_required' => 'Date requise',
		'coaching_date' => 'Date de la séance de coaching demandée',
		'date_resolved' => 'Date de résolution',
		'status' => 'Statut',
		'audience' => 'Audience',
		'details_new_window' => 'details (will open in a new window)',
		'yes' => 'Oui',
		'no' => 'Non',
		'catalogue_name' => 'Domaine de service',
		'service_name' => 'Service',
		'subservice_name' => 'Besoin précis',
		'assigned_member' => 'Membre de l\'équipe du AATIA assigné',
		'files' => 'Fichiers',
		'checkbox' => 'Case à cocher',
		'file_name' => 'Nom du fichier',
		'file_type' => 'Type de fichier',
		'file_size' => 'Taille du fichier',
		'date_submitted' => 'Date de soumission',
		'action' => 'Action',
		'no_files' => 'Aucun fichier trouvé.',
		'select_all' => 'Tout sélectionner',
		'download_all' => 'Tout télécharger',
		'download' => 'Télécharger',
		'css_completed' => 'Sondage de satisfaction de la clientèle',
		'resolved_email_status' => 'Courriel de resolution au client',
		'resolved_email_sent' => 'Envoye',
		'resolved_email_not_sent' => 'Non envoye',
		'resolved_email_sent_on' => 'Envoye le',
		'resolved_email_send_button' => 'Envoyer le courriel de resolution + sondage',
		'resolved_email_missing_client' => 'Le courriel du client est manquant pour cette demande.',
		'resolved_email_send_success' => 'Le courriel de resolution a ete envoye au client.',
		'resolved_email_send_failed' => 'Le courriel n\'a pas pu etre envoye. Verifiez la configuration de GC Notify et reessayez.',
		'completed' => 'complété',
		'not_completed' => 'non complété',
		'overall_satisfaction' => 'Satisfaction globale',
		'response_time' => 'Temps de réponse',
		'comments' => 'Commentaires',
		'na' => 'S.O.',
		'css_send' => 'Utilisez l\'action de courriel de resolution ci-dessus pour envoyer les liens du sondage.',
		'view_links' => 'Ouvrir la page de notification client',
		'view_survey_links' => 'Voir les liens du sondage',
		'survey_sent' => 'Le sondage a été envoyé',
		'resend' => 'renvoyer?',
		'mark_sent' => 'Marquer le sondage comme envoyé',
		'request_attachments' => 'Pièces jointes de la demande',
		'attachment_url' => 'Pièce jointe',
		'delete_comment' => 'Supprimer le commentaire',
		'no_comms' => 'Aucune communication disponible!',
		'status_change_log' => 'Journal des changements de statut',
		'status_change_previous' => 'Statut precedent',
		'status_change_new' => 'Nouveau statut',
		'status_change_changed_on' => 'Date du changement',
		'status_change_actor' => 'Modifie par',
		'status_change_type' => 'Type de changement',
		'status_change_assignment_from' => 'Affectation precedente',
		'status_change_assignment_to' => 'Nouvelle affectation',
		'status_change_type_status' => 'Changement de statut',
		'status_change_type_assignment' => 'Changement d affectation',
		'status_change_type_status_and_assignment' => 'Changement de statut et d affectation',
		'status_change_sla_due' => 'Date d echeance SLA (instantane)',
		'status_change_sla_elapsed' => 'SLA ecoule (instantane)',
		'status_change_no_entries' => 'Aucun changement de statut enregistre.',
		'other_change_log' => 'Autres changements de la demande',
		'other_change_field' => 'Champ',
		'other_change_old' => 'Valeur precedente',
		'other_change_new' => 'Nouvelle valeur',
		'other_change_no_entries' => 'Aucun autre changement enregistre.',
		'other_change_client_comms' => 'Mise a jour du journal des communications client',
		'other_change_staff_comms' => 'Mise a jour du journal des communications du personnel',
		'other_change_staff_note' => 'Note du personnel ajoutee',
		'other_change_uploaded_file' => 'Fichier televerse',
		'other_change_request_title' => 'Mise a jour du titre de la demande',
		'other_change_survey_link_sent' => 'Lien du sondage client',
		'other_change_survey_sent_value' => 'Envoye (envoi no %d)',
		'other_change_survey_resent_value' => 'Renvoye (envoi no %d)',
		'change_log_staff_note' => 'Note du personnel',
		'change_log_client_communication' => 'Communication avec le client',
		'change_log' => 'Journal des changements de la demande',
		'change_log_type_other' => 'Mise a jour des informations de la demande',
		'change_log_summary' => 'Changement',
		'change_log_previous' => 'De',
		'change_log_new' => 'À',
		'change_log_from' => 'De',
		'change_log_to' => 'À',
		'unassigned' => 'Non assigné',
		'change_log_details' => 'Details',
		'change_log_details_close' => 'Fermer les détails',
		'unknown_user' => 'Utilisateur inconnu',
		'not_found_title' => 'Demande introuvable!',
		'not_found_msg' => 'Désolé, quelque chose s\'est mal passé avec votre demande, veuillez réessayer!',
		'delete_confirm' => 'Êtes-vous sûr de vouloir supprimer ce fichier?',
		'delete_success' => 'Fichier supprimé avec succès!',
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

function buildSuccessDetailMessages(array $translations, array $feedback): array {
	$messages = [
		'messages' => [],
		'changed_fields' => [],
	];

	$statusChange = $feedback['status_change'] ?? null;
	if (is_array($statusChange)) {
		$statusFrom = trim((string) ($statusChange['from'] ?? ''));
		$statusTo = trim((string) ($statusChange['to'] ?? ''));
		if ($statusFrom !== '' && $statusTo !== '' && $statusFrom !== $statusTo) {
			$messages['messages'][] = sprintf($translations['success_status_updated'], $statusFrom, $statusTo);
		}
	}

	$changedFields = $feedback['changed_fields'] ?? [];
	if (is_array($changedFields) && !empty($changedFields)) {
		$cleanFields = array_values(array_filter(array_map('trim', $changedFields), static function ($field) {
			return $field !== '';
		}));

		if (!empty($cleanFields)) {
			$messages['changed_fields'] = $cleanFields;
		}
	}

	return $messages;
}

// Start session
require_once __DIR__ . '/includes/session_start.php';
require('BlobStorage.php');
// Grab HTTPS check
require('includes/httpscheck.php');
require('includes/sla-calculator.php');
require('includes/helpers.php');

$isClientSubmissionView = false;
if (($_GET['client'] ?? '') === '1') {
	$clientToken = (string) ($_GET['token'] ?? '');
	$clientRequestId = filter_var($_GET['rid'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'default' => 0]]);
	$clientTokenRequests = $_SESSION['client_request_view_tokens'] ?? [];
	if ($clientToken !== '' && isset($clientTokenRequests[$clientToken])
		&& (int) $clientTokenRequests[$clientToken] === $clientRequestId) {
		$isClientSubmissionView = true;
		$triageid = $clientRequestId;
	} else {
		header("Location: " . app_path("/openrequest.php?lang={$lang}&status=failed"));
		exit();
	}
}

if (!$isClientSubmissionView) {
	require('includes/loggedincheck.php');
}

$status = getGetValue('status');
$successDetailMessages = ['messages' => [], 'changed_fields' => []];
if ($status === 'success') {
	$feedback = [];
	if (isset($_SESSION['request_update_feedback']) && is_array($_SESSION['request_update_feedback'])) {
		$feedback = $_SESSION['request_update_feedback'];
		unset($_SESSION['request_update_feedback']);
	}

	$successDetailMessages = buildSuccessDetailMessages($t, $feedback);
}
require('emailController.php');
// Include file for calculating business days
require('includes/calculate-bdays.php');
/** @var array $holidays */

// Grab MySQL connection
require('sql.php');
/** @var mysqli $link */

// Set session language from query parameter
$_SESSION['lang'] = $lang;

// Now first get the request ID
$triageid = $isClientSubmissionView ? $triageid : null;
if (!empty($_GET['rid']))
{
	$triageid = $_GET['rid'];
}

// Check if there was an email request ID
if (!empty($_GET['erid']))
{
	// There is a request email id so grab it
	$triageid = base64_decode($_GET['erid']);
}

if ($isClientSubmissionView) {
	$triageid = filter_var($triageid, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'default' => 0]]);
	if ($triageid !== $clientRequestId) {
		header("Location: " . app_path("/openrequest.php?lang={$lang}&status=failed"));
		exit();
	}
}

$triageid = (int) filter_var($triageid, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'default' => 0]]);
if ($triageid <= 0) {
	if ($isClientSubmissionView) {
		header("Location: " . app_path("/openrequest.php?lang={$lang}&status=failed"));
	} else {
		header("Location: " . app_path("/requests.php?lang={$lang}&status=wrongid"));
	}
	exit();
}

// Create encoded request ID
$nrequestid = base64_encode($triageid);

// Check if there is a status
if (!empty($_GET['status'])){
	$status = $_GET['status'];
}
else{
	$status = "";
}
		
// Construct SQL statement
$sql = "SELECT * FROM tbltriage WHERE id=$triageid";

$result = mysqli_query($link,$sql);
if ($isClientSubmissionView && (!$result || mysqli_num_rows($result) === 0)) {
	header("Location: " . app_path("/openrequest.php?lang={$lang}&status=failed"));
	exit();
}
//List it
if(mysqli_num_rows($result)>0){
	while($row = mysqli_fetch_array($result)){
		if (!$isClientSubmissionView && !rmt_can_access_request($link, $row)) {
			header("Location: " . app_path("/requests.php?lang=$lang&status=accessdenied"));
			exit();
		}
		
		// We need to calculate if ticket is close to SLA (or on the date) or if past SLA and grab the names
		$subserviceid = $row['subserviceid'];
		$serviceid = $row['serviceid'];
		$catalogueid = $row['catalogueid'];
		$statusid = $row['statusid'];
		$audienceid = $row['audienceid'] ?? null;

		$sla = 0;
		$dsla = 0;
		$overdue = false;
		$doverdue = false;
		$closedue = false;
		$uReview = false;
		$tarraycontactid = null;
		$subservicename = '';
		$servicename = '';
		$cataloguename = '';
		$departmentAgency = '';
		$requestLanguageCode = rmt_get_request_language($link, (int) $triageid, $lang);
		$requestLanguageLabel = ($requestLanguageCode === 'fr') ? $t['language_french'] : $t['language_english'];
		
		if ($subserviceid!=0) {
			// Sub-service is not empty so grab the name
		$result2 = mysqli_query($link, "SELECT $nameField, sds, contactid FROM tblsubservices WHERE id = '$subserviceid'");
		$row2 = mysqli_fetch_array($result2);
		if ($row2 !== null) {
			$subservicename = $row2[0];
			$sla = $row2[1];
			$dsla = $sla * 2;
			$tarraycontactid = $row2[2];
			}
			
		}
		
		if ($serviceid!="" AND $serviceid!=0) {
			// Sub-service is not empty so grab the name
		$result2 = mysqli_query($link, "SELECT $nameField, sds, contactid FROM tblservices WHERE id = '$serviceid'");
		$row2 = mysqli_fetch_array($result2);
		$servicename = $row2 ? $row2[0] : '';
		if ($sla==0) {
			if ($serviceid==21 || $serviceid==22 || $serviceid==23 || $serviceid==24) {
				$sla = 15;
				$dsla = $sla * 2;
			} else {
				$sla = $row2 ? $row2[1] : 0;
				$dsla = $sla * 2;
			}
		}
		if ($tarraycontactid==0 || $tarraycontactid===null) {
			$tarraycontactid = $row2 ? $row2[2] : 0;
		}
	} else {
		$uReview = true;
	}
	$tarraycontactid = rmt_resolve_responsible_team_id($link, (int) $catalogueid, (int) $serviceid, (int) $subserviceid);
	
	if ($catalogueid!=0) {
		// Sub-service is not empty so grab the name
		$result2 = mysqli_query($link, "SELECT $nameField FROM tblcatalogue WHERE id = '$catalogueid'");
		$row2 = mysqli_fetch_array($result2);
		$cataloguename = $row2 ? $row2[0] : '';
	}
	$subservicename = rmt_request_hierarchy_name($row, 'subservice', $lang, $subservicename);
	$servicename = rmt_request_hierarchy_name($row, 'service', $lang, $servicename);
	$cataloguename = rmt_request_hierarchy_name($row, 'catalogue', $lang, $cataloguename);

		$effectiveAtype = (int)($_SESSION['atype'] ?? 0);
		if ($effectiveAtype === 4) {
			$teamIds = getEffectiveTeamIds($link);
			if (empty($tarraycontactid) || !in_array((string)$tarraycontactid, $teamIds, true)) {
				header("Location: " . app_path("/requests.php?lang=$lang&status=accessdenied"));
				exit();
			}
		}

		if ($audienceid!=0 && $audienceid != null) {
			if (function_exists('rmt_db_table_exists') && rmt_db_table_exists($link, 'tblaudience')) {
				// Sub-service is not empty so grab the name
				$result2 = mysqli_query($link, "SELECT $nameField FROM tblaudience WHERE id = '$audienceid'");
				$row2 = mysqli_fetch_array($result2);
				$audiencename = $row2 ? $row2[0] : '';
			} else {
				$audiencename = (string) $audienceid;
			}
		}
		
		if ($statusid==10) { 
			$uReview = true;
		}

		$deptResult = mysqli_query($link, "SELECT notes FROM tblcommlog WHERE triageid = '$triageid' AND status = '1' ORDER BY id ASC");
		if ($deptResult && mysqli_num_rows($deptResult) > 0) {
			while ($deptRow = mysqli_fetch_assoc($deptResult)) {
				if (preg_match('/^(Department\/agency|Ministère\/organisme):\s*(.+)$/miu', (string)$deptRow['notes'], $matches)) {
					$departmentAgency = trim($matches[2]);
					break;
				}
			}
		}
		
		// Grab the date it was received
		$slatimer = $row['slatimer'];
		if ($slatimer=="" OR is_null($slatimer)) {
			$datereceived = $row['datereceived'];
		} else {
			$datereceived = $slatimer;
		}
		$ndatereceived = date('Y-m-d H:i:s', strtotime($datereceived . ' +1 day'));
		 
		// Calculate the business days
		//$cBdays = getWorkingDays($ndatereceived,date('Y-m-d'),$holidays);
		$cBdays = calculateSLA($link, $row['requestid'], $ndatereceived);

		$sla2 = $sla - 1;
		$suppressSlaWarning = rmt_is_resolved_status_id($link, $row['statusid']) || in_array((int)$row['statusid'], [5, 6], true);
		// Now check if the SLA is close
		if ($uReview==false) {
			if ($cBdays > $dsla) {
				$doverdue = true;
			}
			if ($cBdays > $sla) {
				$overdue = true;
			}
			if ($cBdays == $sla) {
				$closedue = true;
			}
			
			if ($cBdays >= $sla2) {
				$closedue = true;
			}
		}

		if ($isClientSubmissionView) {
			$clientSubmissionMessage = sprintf($t['success_submitted_with_request'], (string) $row['requestid']);
			$pageTitle = $clientSubmissionMessage;
			$pageDescription = '';
			include 'includes/template/head.php';
			include 'includes/template/header.php';
			?>
			<main role="main" property="mainContentOfPage" class="container">
				<h1 property="name" id="wb-cont"><?= htmlspecialchars($clientSubmissionMessage, ENT_QUOTES, 'UTF-8') ?></h1>
				<h2><?= htmlspecialchars($t['fieldset_request_details'], ENT_QUOTES, 'UTF-8') ?></h2>
				<dl class="colcount-sm-2">
					<div style="break-inside: avoid;">
						<dt><?= htmlspecialchars($t['request_number'], ENT_QUOTES, 'UTF-8') ?></dt>
						<dd><?= htmlspecialchars((string) $row['requestid'], ENT_QUOTES, 'UTF-8') ?></dd>
					</div>
					<div style="break-inside: avoid;">
						<dt><?= htmlspecialchars($t['title'], ENT_QUOTES, 'UTF-8') ?></dt>
						<dd><?= htmlspecialchars((string) ($row['title'] ?? ''), ENT_QUOTES, 'UTF-8') ?></dd>
					</div>
					<?php if (!empty($row['request_subject'])): ?>
					<div style="break-inside: avoid;">
						<dt><?= htmlspecialchars($t['request_subject'], ENT_QUOTES, 'UTF-8') ?></dt>
						<dd><?= htmlspecialchars((string) $row['request_subject'], ENT_QUOTES, 'UTF-8') ?></dd>
					</div>
					<?php endif; ?>
					<?php if (!empty($row['additionalinfo'])): ?>
					<div style="break-inside: avoid;">
						<dt><?= htmlspecialchars($t['additional_info'], ENT_QUOTES, 'UTF-8') ?></dt>
						<dd><?= nl2br(htmlspecialchars((string) $row['additionalinfo'], ENT_QUOTES, 'UTF-8')) ?></dd>
					</div>
					<?php endif; ?>
					<?php if ($catalogueid != 0): ?>
					<div style="break-inside: avoid;"><dt><?= htmlspecialchars($t['catalogue_name'], ENT_QUOTES, 'UTF-8') ?></dt><dd><?= htmlspecialchars($cataloguename, ENT_QUOTES, 'UTF-8') ?></dd></div>
					<?php endif; ?>
					<?php if ($serviceid != 0): ?>
					<div style="break-inside: avoid;"><dt><?= htmlspecialchars($t['service_name'], ENT_QUOTES, 'UTF-8') ?></dt><dd><?= htmlspecialchars($servicename, ENT_QUOTES, 'UTF-8') ?></dd></div>
					<?php endif; ?>
					<?php if ($subserviceid != 0 && $subservicename !== ''): ?>
					<div style="break-inside: avoid;"><dt><?= htmlspecialchars($t['subservice_name'], ENT_QUOTES, 'UTF-8') ?></dt><dd><?= htmlspecialchars($subservicename, ENT_QUOTES, 'UTF-8') ?></dd></div>
					<?php endif; ?>
					<div style="break-inside: avoid;"><dt><?= htmlspecialchars($t['department_agency'], ENT_QUOTES, 'UTF-8') ?></dt><dd><?= htmlspecialchars($departmentAgency !== '' ? $departmentAgency : $t['no_department_selected'], ENT_QUOTES, 'UTF-8') ?></dd></div>
					<?php if (!empty($row['daterequired'])): ?>
					<div style="break-inside: avoid;"><dt><?= htmlspecialchars($t['date_required'], ENT_QUOTES, 'UTF-8') ?></dt><dd><?= htmlspecialchars((string) $row['daterequired'], ENT_QUOTES, 'UTF-8') ?></dd></div>
					<?php endif; ?>
					<?php if (!empty($row['firstsprintstartdate'])): ?>
					<div style="break-inside: avoid;"><dt><?= htmlspecialchars($t['sprint_start'], ENT_QUOTES, 'UTF-8') ?></dt><dd><?= htmlspecialchars((string) $row['firstsprintstartdate'], ENT_QUOTES, 'UTF-8') ?></dd></div>
					<?php endif; ?>
					<?php if (!empty($row['firstsprintenddate'])): ?>
					<div style="break-inside: avoid;"><dt><?= htmlspecialchars($t['sprint_end'], ENT_QUOTES, 'UTF-8') ?></dt><dd><?= htmlspecialchars((string) $row['firstsprintenddate'], ENT_QUOTES, 'UTF-8') ?></dd></div>
					<?php endif; ?>
					<?php if (!empty($row['sprintschedule'])): ?>
					<div style="break-inside: avoid;"><dt><?= htmlspecialchars($t['sprint_schedule'], ENT_QUOTES, 'UTF-8') ?></dt><dd><a href="<?= htmlspecialchars((string) $row['sprintschedule'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($t['view_sprint_schedule'], ENT_QUOTES, 'UTF-8') ?></a></dd></div>
					<?php endif; ?>
					<?php if (!empty($row['sprintdefects'])): ?>
					<div style="break-inside: avoid;"><dt><?= htmlspecialchars($t['sprint_defect'], ENT_QUOTES, 'UTF-8') ?></dt><dd><a href="<?= htmlspecialchars((string) $row['sprintdefects'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($t['view_sprint_defect'], ENT_QUOTES, 'UTF-8') ?></a></dd></div>
					<?php endif; ?>
				</dl>
				<h2><?= htmlspecialchars($t['fieldset_client_info'], ENT_QUOTES, 'UTF-8') ?></h2>
				<dl class="colcount-sm-2">
					<div style="break-inside: avoid;"><dt><?= htmlspecialchars($t['first_name'], ENT_QUOTES, 'UTF-8') ?></dt><dd><?= htmlspecialchars((string) ($row['clientfname'] ?? ''), ENT_QUOTES, 'UTF-8') ?></dd></div>
					<div style="break-inside: avoid;"><dt><?= htmlspecialchars($t['last_name'], ENT_QUOTES, 'UTF-8') ?></dt><dd><?= htmlspecialchars((string) ($row['clientlname'] ?? ''), ENT_QUOTES, 'UTF-8') ?></dd></div>
					<div style="break-inside: avoid;"><dt><?= htmlspecialchars($t['client_email'], ENT_QUOTES, 'UTF-8') ?></dt><dd><?= htmlspecialchars((string) ($row['clientemail'] ?? ''), ENT_QUOTES, 'UTF-8') ?></dd></div>
				</dl>
				<?php include 'includes/template/page-details.php'; ?>
			</main>
			<?php include 'includes/template/footer.php'; ?>
			<?php include 'includes/template/scripts.php'; ?>
			</body>
			</html>
			<?php
			mysqli_close($link);
			exit();
		}
?>
	<?php
		$requestDisplayTitle = implode(' - ', array_filter([
			trim((string) ($row['requestid'] ?? '')),
			trim((string) $servicename),
			trim((string) ($row['title'] ?? '')),
		], static fn (string $value): bool => $value !== ''));
		$pageTitle = $requestDisplayTitle . $t['title_suffix'];
	$pageDescription = '';
	include 'includes/template/head.php';
	include 'includes/template/header.php';
	?>
		<main role="main" property="mainContentOfPage" class="container">
				<h1 property="name" id="wb-cont"><?= htmlspecialchars($requestDisplayTitle, ENT_QUOTES, 'UTF-8') ?></h1>
			
			<?php 
			if ($status == 'success') {
			?>
			<section id="request-update-success" class="alert alert-success" role="alert" aria-live="assertive" aria-atomic="true" tabindex="-1">
				<h2><?= $t['success'] ?></h2>
				<p><?= htmlspecialchars($t['success_updated'], ENT_QUOTES, 'UTF-8'); ?></p>
				<?php if (!empty($successDetailMessages['messages']) || !empty($successDetailMessages['changed_fields'])): ?>
				<ul>
					<?php foreach ($successDetailMessages['messages'] as $successMessage): ?>
					<li><?= htmlspecialchars($successMessage, ENT_QUOTES, 'UTF-8'); ?></li>
					<?php endforeach; ?>
					<?php if (!empty($successDetailMessages['changed_fields'])): ?>
					<li>
						<?= htmlspecialchars($t['success_fields_updated'], ENT_QUOTES, 'UTF-8'); ?>
						<ul>
							<?php foreach ($successDetailMessages['changed_fields'] as $changedField): ?>
							<li><?= htmlspecialchars($changedField, ENT_QUOTES, 'UTF-8'); ?></li>
							<?php endforeach; ?>
						</ul>
					</li>
					<?php endif; ?>
				</ul>
				<?php endif; ?>
			</section>
			<script>
				document.addEventListener('DOMContentLoaded', function () {
					var successAlert = document.getElementById('request-update-success');
					if (successAlert) {
						successAlert.focus();
					}
				});
			</script>
			<?php 
			} elseif ($status == 'newrequestcomplete') {
			?>
			<section class="alert alert-success">
				<h2><?= $t['success'] ?></h2>
				<ul>
					<li><?= $t['success_submitted'] ?></li>
				</ul>
			</section>
			<?php } elseif ($status == 'csscomplete') {
			?>
			<section class="alert alert-success">
				<h2><?= $t['success'] ?></h2>
				<ul>
					<li><?= $t['success_css'] ?></li>
				</ul>
			</section>
			<?php } elseif ($status == 'csssent') {
			?>
			<section class="alert alert-success">
				<h2><?= $t['success'] ?></h2>
				<ul>
					<li><?= $t['success_css_sent'] ?></li>
				</ul>
			</section>
			<?php } ?>
			<?php
				$canShowEditControls = !empty($_SESSION['pid']) && canEditRequests();
				$canEditThisRequest = false;
				$canDeleteThisRequest = canDeleteRequests();
				$isManagerAccount = ((int)($_SESSION['atype'] ?? 0) === 3);
				$isEmployeeAccount = ((int)($_SESSION['atype'] ?? 0) === 5);
				$effectiveEmployeeId = getEffectiveEmployeeUserId($link);
				// Only authenticated users with edit permissions can see request controls.
			if ($canShowEditControls && (isSuperAdmin() || isAdmin() || $isManagerAccount)) {	
				$canEditThisRequest = true;
			?>
			<div class="pull-right">
			<p><a class="btn btn-primary" href="editrequest.php?lang=<?php echo $lang; ?>&erid=<?php echo base64_encode($row['id']);?>&reqid=<?php echo urlencode('a11y-' . $row['requestid']); ?>">Edit <span class="wb-inv"> a11y-<?php echo $row['requestid'];?> request</span></a><?php if ($canDeleteThisRequest) { ?> <a class="wb-lbx lbx-modal btn btn-primary" href="includes/delete-request.php?id=<?php echo $row['id'];?>">Delete<span class="wb-inv"> a11y-<?php echo $row['requestid'];?> request</span> </a><?php } ?></p>
			</div>
			<div class="clearfix"></div>
			<?php
				} elseif ($canShowEditControls) {
				// User is 3 (Manager) or 4 (Team Leader) so check if they have permission to edit this request
				if ($isEmployeeAccount) {
					if ((int)($row['workerid'] ?? 0) === $effectiveEmployeeId) {
						$canEditThisRequest = true;
					}
				} else {
					$tarray = getEffectiveTeamIds($link);
					if(in_array($tarraycontactid, $tarray)) {
						$canEditThisRequest = true;
					}
				}
				if ($canEditThisRequest) {
			?>
			<div class="pull-right">
				<p><a class="btn btn-primary" href="editrequest.php?lang=<?php echo $lang; ?>&erid=<?php echo base64_encode($row['id']);?>&reqid=<?php echo urlencode('a11y-' . $row['requestid']); ?>">Edit <span class="wb-inv"> a11y-<?php echo $row['requestid'];?> request</span></a><?php if ($canDeleteThisRequest) { ?> <a class="wb-lbx lbx-modal btn btn-primary" href="includes/delete-request.php?id=<?php echo $row['id'];?>">Delete<span class="wb-inv"> a11y-<?php echo $row['requestid'];?> request</span> </a><?php } ?></p>
			</div>
			<div class="clearfix"></div>
			<?php 
					}
				}
			?>
			
			<?php if (!$suppressSlaWarning) { ?>
			<?php if ($doverdue) { ?>
			<div class="alert alert-danger">
				<p><?= $t['escalation_required'] ?></p>
			</div>
			<?php } elseif ($overdue) {
			?>
			<div class="alert alert-danger">
				<p><?= $t['past_sla'] ?></p>
			</div>
			<?php } elseif ($closedue) { ?>
			<div class="alert alert-warning">
			   <p><?= $t['close_to_sla'] ?></p>
			</div>
			<?php } elseif ($uReview && canEditRequests()) { ?>
			<div class="alert alert-info">
			   <p><?= $t['urgent_review'] ?></p>
			</div>
			<?php } ?>
			<?php } ?>

			<?php
			// Grab the status name
			$result2 = mysqli_query($link, "SELECT $nameField FROM tblstatus WHERE id = '$statusid'");
			$row2 = mysqli_fetch_array($result2);
			$statusname = $row2 ? $row2[0] : '';
			?>

			<h2><?= htmlspecialchars($t['fieldset_request_details']) ?></h2>
			<dl class="colcount-sm-2">
				<div style="break-inside: avoid;">
					<dt><?= $t['title'] ?></dt>
					<dd><?php echo htmlspecialchars($row['title'] ?? '') ?></dd>
				</div>
				<?php if (!empty($row['request_subject'])) { ?>
				<div style="break-inside: avoid;">
					<dt><?= $t['request_subject'] ?></dt>
					<dd><?php echo htmlspecialchars($row['request_subject']) ?></dd>
				</div>
				<?php } ?>
				<?php if (!empty($row['additionalinfo'])) { ?>
				<div style="break-inside: avoid;">
					<dt><?= $t['additional_info'] ?></dt>
					<dd><?php echo nl2br(htmlspecialchars($row['additionalinfo'], ENT_QUOTES, 'UTF-8')) ?></dd>
				</div>
				<?php } ?>
				<div style="break-inside: avoid;">
					<dt><?= $t['status'] ?></dt>
					<dd><?php echo $statusname ?></dd>
				</div>
				<?php if ($catalogueid != 0) { ?>
				<div style="break-inside: avoid;">
					<dt><?= $t['catalogue_name'] ?></dt>
					<dd><?php echo $cataloguename ?></dd>
				</div>
				<?php } ?>
				<?php if ($serviceid != 0) { ?>
				<div style="break-inside: avoid;">
					<dt><?= $t['service_name'] ?></dt>
					<dd><?php echo $servicename; ?></dd>
				</div>
				<?php } ?>
				<?php if ($subserviceid != 0 && !empty($subservicename)) { ?>
				<div style="break-inside: avoid;">
					<dt><?= $t['subservice_name'] ?></dt>
					<dd><?php echo $subservicename ?></dd>
				</div>
				<?php } ?>
				<?php if ($catalogueid == 9 && $audienceid != 0 && $audienceid != null) { ?>
				<div style="break-inside: avoid;">
					<dt><?= $t['audience'] ?></dt>
					<dd><?php echo $audiencename ?></dd>
				</div>
				<?php } ?>
				<div style="break-inside: avoid;">
					<dt><?= $t['department_agency'] ?></dt>
					<dd><?php echo $departmentAgency !== '' ? htmlspecialchars($departmentAgency, ENT_QUOTES, 'UTF-8') : htmlspecialchars($t['no_department_selected'], ENT_QUOTES, 'UTF-8'); ?></dd>
				</div>
				<?php if ($row['firstsprintstartdate'] != "") { ?>
				<div style="break-inside: avoid;">
					<dt><?= $t['sprint_start'] ?></dt>
					<dd><?php echo htmlspecialchars($row['firstsprintstartdate']) ?></dd>
				</div>
				<?php } ?>
				<?php if ($row['firstsprintenddate'] != "") { ?>
				<div style="break-inside: avoid;">
					<dt><?= $t['sprint_end'] ?></dt>
					<dd><?php echo htmlspecialchars($row['firstsprintenddate']) ?></dd>
				</div>
				<?php } ?>
				<?php if (isset($row['sprintschedule']) && $row['sprintschedule'] != "") { ?>
				<div style="break-inside: avoid;">
					<dt><?= $t['sprint_schedule'] ?></dt>
					<dd><a href="<?php echo htmlspecialchars($row['sprintschedule']) ?>"><?= $t['view_sprint_schedule'] ?></a></dd>
				</div>
				<?php } ?>
				<?php if (isset($row['sprintdefects']) && $row['sprintdefects'] != "") { ?>
				<div style="break-inside: avoid;">
					<dt><?= $t['sprint_defect'] ?></dt>
					<dd><a href="<?php echo htmlspecialchars($row['sprintdefects']) ?>"><?= $t['view_sprint_defect'] ?></a></dd>
				</div>
				<?php } ?>
				<?php
				// Check if the account is admin level to show the assigned member.
			if (rmt_has_admin_access() || $_SESSION['atype'] == '3' || $_SESSION['atype'] == '4' || $_SESSION['atype'] == '5') {
					$workerid = $row['workerid'];
					if ($workerid != 0 AND $workerid != "") {
						$result2 = mysqli_query($link, "SELECT firstname, lastname FROM tblusers WHERE id = '$workerid'");
						$row2 = $result2 ? mysqli_fetch_assoc($result2) : null;
						$ufirstname = $row2['firstname'] ?? '';
						$ulastname = $row2['lastname'] ?? '';
						$assignedName = trim($ufirstname . ' ' . $ulastname);
						if ($assignedName === '') {
							$assignedName = ($lang === 'fr') ? 'Utilisateur indisponible' : 'User unavailable';
						}
				?>
				<div style="break-inside: avoid;">
					<dt><?= $t['assigned_member'] ?></dt>
					<dd><?php echo htmlspecialchars($assignedName, ENT_QUOTES, 'UTF-8') ?></dd>
				</div>
				<?php
					}
				}
				?>
			</dl>

			<?php if ($_SESSION['pid'] != "") { ?>
			<h2><?= htmlspecialchars($t['fieldset_client_info']) ?></h2>
			<dl class="colcount-sm-2">
				<?php if ($row['clientfname'] != "") { ?>
				<div style="break-inside: avoid;">
					<dt><?= $t['first_name'] ?></dt>
					<dd><?php echo htmlspecialchars($row['clientfname']) ?></dd>
				</div>
				<?php } ?>
				<?php if ($row['clientlname'] != "") { ?>
				<div style="break-inside: avoid;">
					<dt><?= $t['last_name'] ?></dt>
					<dd><?php echo htmlspecialchars($row['clientlname']) ?></dd>
				</div>
				<?php } ?>
				<?php if ($row['clientemail'] != "") { ?>
				<div style="break-inside: avoid;">
					<dt><?= $t['client_email'] ?></dt>
					<dd><a href="mailto:<?php echo htmlspecialchars($row['clientemail']) ?>?Subject=a11y-<?php echo $row['requestid'] ?> - <?php echo htmlspecialchars($row['title']) ?>"><?php echo htmlspecialchars($row['clientemail']) ?> <span class="glyphicon glyphicon-envelope"></span><span class="wb-inv">- <?= $t['send_email'] ?></span></a></dd>
				</div>
				<?php } ?>
				<div style="break-inside: avoid;">
					<dt><?= $t['request_language'] ?></dt>
					<dd><?php echo htmlspecialchars($requestLanguageLabel, ENT_QUOTES, 'UTF-8'); ?></dd>
				</div>
				<?php if ($row['clientphone'] != "") { ?>
				<div style="break-inside: avoid;">
					<dt><?= $t['client_phone'] ?></dt>
					<dd><?php echo htmlspecialchars($row['clientphone']) ?></dd>
				</div>
				<?php } ?>
			</dl>
			<?php } ?>

			<h2><?= htmlspecialchars($t['fieldset_dates']) ?></h2>
			<dl class="colcount-sm-2">
				<div style="break-inside: avoid;">
					<dt><?= $t['date_received'] ?></dt>
					<dd><?php echo htmlspecialchars($row['datereceived']) ?></dd>
				</div>
				<?php if ($sla > 0 && $statusid != 4 && $statusid != 5) {
					require_once('includes/sla-calculator.php');
					$businessDaysAdded = 0;
					$currentDate = date('Y-m-d', strtotime($datereceived));

					while ($businessDaysAdded < $sla) {
						$currentDate = date('Y-m-d', strtotime($currentDate . ' +1 day'));
						if (isBusinessDay($currentDate, $link)) {
							$businessDaysAdded++;
						}
					}
					$slaDueDate = $currentDate;
				?>
				<div style="break-inside: avoid;">
					<dt><?= $t['sla_days_required'] ?></dt>
					<dd><?php echo $sla; ?> <?= $t['business_days'] ?></dd>
				</div>
				<div style="break-inside: avoid;">
					<dt><?= $t['sla_due_date'] ?></dt>
					<dd><?php echo date('Y-m-d', strtotime($slaDueDate)); ?> <?php $daysRemaining = getWorkingDays(date('Y-m-d'), $slaDueDate, $holidays); if ($daysRemaining > 0) { echo '<span class="text-muted">(' . $daysRemaining . ' ' . $t['business_days'] . ')</span>'; } elseif ($daysRemaining == 0) { echo '<span class="label label-warning">' . ($nameField === 'namefr' ? 'Dû aujourd\'hui' : 'Due today') . '</span>'; } else { echo '<span class="label label-danger">' . ($nameField === 'namefr' ? 'En retard' : 'Overdue') . '</span>'; } ?></dd>
				</div>
				<?php } ?>
				<?php if ($row['dateupdated'] != "") { ?>
				<div style="break-inside: avoid;">
					<dt><?= $t['date_updated'] ?></dt>
					<dd><?php echo htmlspecialchars($row['dateupdated']) ?></dd>
				</div>
				<?php } ?>
				<?php if ($row['daterequired'] != "") { ?>
				<div style="break-inside: avoid;">
					<dt><?php if (($catalogueid == 5) AND ($serviceid != 47)) { ?><?= $t['coaching_date'] ?><?php } else { ?><?= $t['date_required'] ?><?php } ?></dt>
					<dd><?php echo htmlspecialchars($row['daterequired']) ?></dd>
				</div>
				<?php } ?>
								<?php if ($row['dateresolved'] != "" && rmt_is_terminal_status_id($link, $row['statusid'])) { ?>
				<div style="break-inside: avoid;">
					<dt><?= $t['date_resolved'] ?></dt>
					<dd><?php echo htmlspecialchars($row['dateresolved']) ?></dd>
				</div>
				<?php } ?>
			</dl>

			<?php
		if (rmt_has_admin_access() || $_SESSION['atype'] == 5 || $_SESSION['atype'] == 3 || $_SESSION['atype'] == 4 || $_SESSION['atype'] == 6)
			{
			?>
			
			
			<style>
        .image-preview {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 1000;
        }

        .image-preview img {
            max-width: 90%;
            max-height: 90%;
            border-radius: 10px;
        }

        .close-btn {
            position: absolute;
            top: 15px;
            right: 20px;
            background: transparent;
            border: none;
            font-size: 30px;
            color: white;
            cursor: pointer;
        }

        .close-btn:focus {
            outline: 2px solid white;
        }

        .sr-only {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            border: 0;
        }
        </style>




<?php 
$blobStorage = new AzureBlobStorageManager();
require_once __DIR__ . '/includes/csrf.php';
?>

            <h2><?= $t['files'] ?></h2>
            <br>

            <?php
            $requestid = $row['requestid'];
			$result_files = mysqli_query($link, "SELECT f.*, t.catalogueid, t.serviceid, t.subserviceid, t.workerid FROM tblfiles f INNER JOIN tbltriage t ON t.requestid = f.requestid WHERE f.requestid = '$requestid'");
            $validImageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp', 'tiff', 'svg', 'ico'];
            
            if (mysqli_num_rows($result_files) > 0) {
            ?>

            <table class="wb-tables table" data-wb-tables="{ &quot;ordering&quot;: true, &quot;searching&quot;: true }"
                id="fileTable">
                <thead>
                    <tr>
                        <th scope="col"><?= $t['checkbox'] ?></th>
                        <th scope="col"><?= $t['file_name'] ?></th>
                        <th scope="col"><?= $t['file_type'] ?></th>
                        <th scope="col"><?= $t['file_size'] ?></th>
                        <th scope="col"><?= $t['date_submitted'] ?></th>
                        <th scope="col"><?= $t['action'] ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    while($file = mysqli_fetch_array($result_files)) {
                        $fileExtension = strtolower($file['type']);
						$fileName = htmlspecialchars((string) $file['name'], ENT_QUOTES, 'UTF-8');
						$downloadUrl = htmlspecialchars($blobStorage->getFileUrl((string) $file['code']), ENT_QUOTES, 'UTF-8');
						$selectFileLabel = htmlspecialchars(sprintf($t['select_file'], (string) $file['name']), ENT_QUOTES, 'UTF-8');
                        echo "<tr>";
						echo "<td><input type='checkbox' class='fileCheckbox' value='" . $fileName . "' aria-label='" . $selectFileLabel . "'></td>";
                        echo "<th scope='row'>";
                        if (in_array($fileExtension, $validImageExtensions)){ 
							$previewLabel = htmlspecialchars(sprintf($t['preview_image'], (string) $file['name']), ENT_QUOTES, 'UTF-8');
							echo "<button type='button' class='image-link btn btn-link' data-src='" . htmlspecialchars($blobStorage->getInlineFileUrl((string) $file['code']), ENT_QUOTES, 'UTF-8') . "' data-name='" . $fileName . "' aria-label='" . $previewLabel . "'>" . $fileName . "</button>";
                        } else {
							echo "<a href='" . $downloadUrl . "'>" . $fileName . "</a>";
                        }
                        echo "</th>";
                        echo "<td>" . $file['type'] . "</td>";
                        echo "<td>" . $file['size'] .  " KB" ."</td>";
						$fileDate = trim((string)($file['dateadded'] ?? $file['date'] ?? ''));
						if ($fileDate === '') {
							$fileDate = $blobStorage->getFileLastModified((string) $file['code']) ?? $t['na'];
						}
						echo "<td>" . htmlspecialchars((string) $fileDate, ENT_QUOTES, 'UTF-8') . "</td>";
                        echo "<td>
								<a href='" . $downloadUrl . "' class='btn btn-primary download-btn'
									data-name='" . $fileName . "'
						   data-file='" . htmlspecialchars((string) $file['code'], ENT_QUOTES, 'UTF-8') . "'>" . htmlspecialchars($t['download'], ENT_QUOTES, 'UTF-8') . "</a>
					";
						if (rmt_can_delete_file($link, $file)) {
							echo "<form method='post' action='" . htmlspecialchars(app_path('/includes/delete-file.php'), ENT_QUOTES, 'UTF-8') . "' style='display:inline;'>";
							echo "<input type='hidden' name='file_id' value='" . (int) $file['id'] . "'>";
							echo "<input type='hidden' name='request_id' value='" . (int) $row['id'] . "'>";
							echo "<input type='hidden' name='csrf_token' value='" . htmlspecialchars(rmt_csrf_token('file-delete'), ENT_QUOTES, 'UTF-8') . "'>";
							echo "<button type='submit' class='btn btn-danger' onclick=\"return confirm('" . htmlspecialchars($t['delete_file_confirmation'], ENT_QUOTES, 'UTF-8') . "');\">" . htmlspecialchars($t['delete'], ENT_QUOTES, 'UTF-8') . "</button></form>";
						}
						echo "</td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>

            <br>
            <div class="form-group">
                <input type="checkbox" id="selectAll">
                <label for="selectAll"><span class="field-name"><?= $t['select_all'] ?></span></label>
            </div>
			<button type="button" class="btn btn-primary" id="downloadAll" data-no-selection-message="<?= htmlspecialchars($t['select_file_to_download'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($t['download_all'], ENT_QUOTES, 'UTF-8') ?></button>

            <?php
            } else {
                echo "<p>" . $t['no_files'] . "</p>";
            }
            ?>




<?php } ?>

			<?php if($_SESSION['pid']!=""){ ?>
			<?php
			// Check if status is resolved, if it is then display the client satisfaction survey status
			if (rmt_is_resolved_status_id($link, $statusid)){
			$resolvedClientEmail = trim((string) ($row['clientemail'] ?? ''));
			$resolvedActionStatus = '';

			// Check if surveys are enabled for this catalogue
			$catalogueSurveySql = "SELECT survey FROM tblcatalogue WHERE id = '$catalogueid'";
			$catalogueSurveyResult = mysqli_query($link, $catalogueSurveySql);
			$catalogueSurveyRow = mysqli_fetch_array($catalogueSurveyResult);
			$surveyEnabled = ((int) ($catalogueSurveyRow['survey'] ?? 0) === 1);
			$allowResolvedEmailSendInView = false;

			if ($allowResolvedEmailSendInView && $_SERVER['REQUEST_METHOD'] === 'POST' && (($_POST['email_action'] ?? '') === 'send_resolved_email')) {
				if (!$canEditThisRequest) {
					$resolvedActionStatus = 'failed';
				} else {
				if ($resolvedClientEmail === '') {
					$resolvedActionStatus = 'missing_email';
				} else {
					$encodedTriageId = base64_encode((string) $triageid);
					$encodedRequestPublicId = urlencode('a11y-' . (string) $row['requestid']);
					$frSurveyLink = app_url('client-survey.php?lang=fr&erid=' . $encodedTriageId . '&reqid=' . $encodedRequestPublicId);
					$enSurveyLink = app_url('client-survey.php?lang=en&erid=' . $encodedTriageId . '&reqid=' . $encodedRequestPublicId);

					$senderId = isset($_SESSION['pid']) ? (int) $_SESSION['pid'] : 0;
					$senderName = '';
					if ($senderId > 0) {
						$senderRes = mysqli_query($link, "SELECT firstname, lastname FROM tblusers WHERE id = '$senderId' LIMIT 1");
						if ($senderRes && $senderRow = mysqli_fetch_assoc($senderRes)) {
							$senderName = trim(($senderRow['firstname'] ?? '') . ' ' . ($senderRow['lastname'] ?? ''));
						}
					}

					$resolvedContext = [
						'requestid' => (string) $row['requestid'],
						'client_fname' => (string) ($row['clientfname'] ?? ''),
						'client_lname' => (string) ($row['clientlname'] ?? ''),
						'assigned_by' => $senderName,
					];
					if ($surveyEnabled) {
						$resolvedContext['survey_link_en'] = $enSurveyLink;
						$resolvedContext['survey_link_fr'] = $frSurveyLink;
					}

					$category = rmt_notification_template_category('resolved');
					$personalisation = [
						'requestid' => (string) $row['requestid'],
						'requesttitle' => (string) ($row['title'] ?? ''),
						'client_fname' => (string) ($row['clientfname'] ?? ''),
						'client_lname' => (string) ($row['clientlname'] ?? ''),
						'notification_event' => 'resolved',
						'template_category_id' => $category['id'],
						'template_category_name_en' => $category['name_en'],
						'template_category_name_fr' => $category['name_fr'],
						'subject' => rmt_notification_subject('resolved', 'client', $requestLanguageCode, ['requestid' => (string) $row['requestid']], $link, $tarraycontactid, (int) $serviceid, (int) $subserviceid),
						'message' => rmt_notification_message('resolved', 'client', $requestLanguageCode, $resolvedContext, $link, $tarraycontactid, (int) $serviceid, (int) $subserviceid),
					];

					$templateId = app_notify_template_id('notification_generic');
					$sent = false;
					if (rmt_notification_should_send($link, (int) $triageid, (int) $tarraycontactid, 'client', 'resolved', $resolvedClientEmail)) {
						$sent = sendEmail($resolvedClientEmail, $templateId, json_encode($personalisation), ['recipientType' => 'client']);
					}
					// Internal notification to Lead and Manager
					rmt_send_internal_notifications($link, (int) $triageid, (int) $tarraycontactid, (int) $serviceid, (int) $subserviceid, 'resolved', ['lead', 'manager'], $personalisation, (int) ($row['workerid'] ?? 0));
					if ($sent) {
						if ($surveyEnabled) {
							$currentSurveySentCount = (int) ($row['cssurvey'] ?? 0);
							$updatedSurveySentCount = ($currentSurveySentCount <= 0) ? 1 : ($currentSurveySentCount + 1);
							mysqli_query($link, "UPDATE tbltriage SET cssurvey = '$updatedSurveySentCount' WHERE id = '$triageid'");
							$row['cssurvey'] = $updatedSurveySentCount;
						}

						$senderId = isset($_SESSION['pid']) ? (int) $_SESSION['pid'] : 0;
						rmt_mark_resolved_email_sent($link, (int) $triageid, $senderId);
						$resolvedActionStatus = 'success';
					} else {
						$resolvedActionStatus = 'failed';
					}
				}
					}
			}

			$resolvedEmailSentDate = rmt_get_resolved_email_sent_date($link, (int) $triageid);
			$resolvedEmailSent = ($resolvedEmailSentDate !== null && $resolvedEmailSentDate !== '');
			?>
			<h2><?= htmlspecialchars($t['resolved_email_status']) ?></h2>
			<?php if ($resolvedActionStatus === 'success'): ?>
			<p class="text-success"><strong><?= htmlspecialchars($t['resolved_email_send_success']) ?></strong></p>
			<?php elseif ($resolvedActionStatus === 'failed'): ?>
			<p class="text-danger"><strong><?= htmlspecialchars($t['resolved_email_send_failed']) ?></strong></p>
			<?php elseif ($resolvedActionStatus === 'missing_email'): ?>
			<p class="text-danger"><strong><?= htmlspecialchars($t['resolved_email_missing_client']) ?></strong></p>
			<?php endif; ?>
			<p>
				<strong><?= htmlspecialchars($resolvedEmailSent ? $t['resolved_email_sent'] : $t['resolved_email_not_sent']) ?></strong>
				<?php if ($resolvedEmailSent): ?>
				- <?= htmlspecialchars($t['resolved_email_sent_on']) ?> <?= htmlspecialchars($resolvedEmailSentDate) ?>
				<?php endif; ?>
			</p>
			<?php if ($allowResolvedEmailSendInView && !$resolvedEmailSent && $canEditThisRequest): ?>
				<?php if ($resolvedClientEmail !== ''): ?>
				<form method="post" action="" class="form-inline mrgn-bttm-md">
					<input type="hidden" name="email_action" value="send_resolved_email">
					<button type="submit" class="btn btn-primary"><?= htmlspecialchars($t['resolved_email_send_button']) ?></button>
				</form>
				<?php else: ?>
				<p><?= htmlspecialchars($t['resolved_email_missing_client']) ?></p>
				<?php endif; ?>
			<?php endif; ?>
			<?php if ($surveyEnabled) {
			?>
			<p><a class="btn btn-default" href="<?= htmlspecialchars(app_url('client-survey-link.php?lang=' . urlencode($lang) . '&erid=' . urlencode(base64_encode((string) $triageid)))) ?>"><?= htmlspecialchars($t['view_survey_links']) ?></a></p>
			<?php
				// Status is resolved and surveys are enabled, so first check if a client survey has been completed.
				$surveySql = "SELECT * FROM tblcss WHERE requestid='$triageid' AND status=1";
				$surveyResult = mysqli_query($link,$surveySql);
				//List it
				if(mysqli_num_rows($surveyResult)>0){
					while($surveyRow = mysqli_fetch_array($surveyResult)){
						$overall = $surveyRow['overall'];
						$response = $surveyRow['response'];
						$comments = $surveyRow['comments'];
						if ($comments=="") {
							$comments = "N/A";
						}
					}				
			?>
			<h2><?= htmlspecialchars($t['css_completed']) ?> <span class="glyphicon glyphicon-ok"></span><span class="wb-inv"><?= htmlspecialchars($t['completed']) ?></span></h2>
				<dt><?= htmlspecialchars($t['response_time']) ?></dt>
				<dd><?php echo $response ?>/10</dd>
				<dt><?= htmlspecialchars($t['comments']) ?></dt>
				<dd><?php echo $comments ?></dd>
			</dl>
			<?php
				} else {
					$surveySentCount = (int) ($row['cssurvey'] ?? 0);
			?>
			<h2><?= htmlspecialchars($t['css_completed']) ?> <span class="glyphicon glyphicon-remove"></span><span class="wb-inv"><?= htmlspecialchars($t['not_completed']) ?></span></h2>
			
			<p><?= htmlspecialchars($t['css_send']) ?></p>
			<?php if ($surveySentCount>=1) { ?><p><span class="label label-success"><?= htmlspecialchars($t['survey_sent']) ?> (<?php echo $surveySentCount ?>)</span></p><?php } ?>
			
			<?php
				}
			}
			}
			?>			
			<?php
			// Check if attachments
			$attach1 = $row['attach1'];
			$attach2 = $row['attach2'];
			$attach3 = $row['attach3'];
			
			if ($attach1!="" OR $attach2!="" OR $attach3!="") {
			?>
			<h2>Request attachments</h2>
			
			<ul>
			<?php if ($attach1!="") {?><li><a href="<?php echo $attach1 ?>" target="_blank"><span class="wb-inv">Attachment 1 URL </span><?php echo $attach1 ?></a></li><?php } ?>
			<?php if ($attach2!="") {?><li><a href="<?php echo $attach2 ?>" target="_blank"><span class="wb-inv">Attachment 2 URL </span><?php echo $attach2 ?></a></li><?php } ?>
			<?php if ($attach3!="") {?><li><a href="<?php echo $attach3 ?>" target="_blank"><span class="wb-inv">Attachment 3 URL </span><?php echo $attach3 ?></a></li><?php } ?>
			</ul>
			<?php	
			}
			?>
			<?php } ?>

			<?php
			$canViewStatusChangeLog = !empty($_SESSION['pid']);

			if ($canViewStatusChangeLog) {
				$hasPreviousStatusColumn = rmt_table_has_column($link, 'StatusHistory', 'previousStatusID');
				$hasActorUserColumn = rmt_table_has_column($link, 'StatusHistory', 'actorUserID');
				$hasChangeTypeColumn = rmt_table_has_column($link, 'StatusHistory', 'changeType');
				$hasPreviousWorkerColumn = rmt_table_has_column($link, 'StatusHistory', 'previousWorkerID');
				$hasNewWorkerColumn = rmt_table_has_column($link, 'StatusHistory', 'newWorkerID');
				$hasSlaDueDateColumn = rmt_table_has_column($link, 'StatusHistory', 'slaDueDate');
				$hasSlaElapsedColumn = rmt_table_has_column($link, 'StatusHistory', 'slaElapsedBusinessDays');
				$hasRequestFieldHistoryTable = rmt_table_has_column($link, 'RequestFieldHistory', 'requestID');

				$requestIdEscaped = mysqli_real_escape_string($link, (string) $row['requestid']);
				$previousStatusSelect = $hasPreviousStatusColumn
					? 'sh.previousStatusID AS previousStatusID'
					: "(SELECT sh_prev.statusID FROM StatusHistory sh_prev WHERE sh_prev.requestID = sh.requestID AND sh_prev.id < sh.id ORDER BY sh_prev.id DESC LIMIT 1) AS previousStatusID";
				$actorUserSelect = $hasActorUserColumn ? 'sh.actorUserID AS actorUserID' : 'NULL AS actorUserID';
				$changeTypeSelect = $hasChangeTypeColumn ? 'sh.changeType AS changeType' : "'status_change' AS changeType";
				$previousWorkerSelect = $hasPreviousWorkerColumn ? 'sh.previousWorkerID AS previousWorkerID' : 'NULL AS previousWorkerID';
				$newWorkerSelect = $hasNewWorkerColumn ? 'sh.newWorkerID AS newWorkerID' : 'NULL AS newWorkerID';
				$slaDueDateSelect = $hasSlaDueDateColumn ? 'sh.slaDueDate AS slaDueDate' : 'NULL AS slaDueDate';
				$slaElapsedSelect = $hasSlaElapsedColumn ? 'sh.slaElapsedBusinessDays AS slaElapsedBusinessDays' : 'NULL AS slaElapsedBusinessDays';

				$statusHistorySql = "SELECT sh.id, sh.changeTimeStamp, sh.statusID AS newStatusID, $previousStatusSelect, $actorUserSelect, $changeTypeSelect, $previousWorkerSelect, $newWorkerSelect, $slaDueDateSelect, $slaElapsedSelect FROM StatusHistory sh WHERE sh.requestID = '$requestIdEscaped' ORDER BY sh.id DESC";
				$statusHistoryResult = mysqli_query($link, $statusHistorySql);

				$statusMap = [];
				$statusMapResult = mysqli_query($link, "SELECT id, $nameField AS status_name FROM tblstatus");
				if ($statusMapResult && mysqli_num_rows($statusMapResult) > 0) {
					while ($statusMapRow = mysqli_fetch_assoc($statusMapResult)) {
						$statusMap[(int)$statusMapRow['id']] = (string)$statusMapRow['status_name'];
					}
				}
				$userNameCache = [];
				$changeLogRows = [];
				$assignmentHistoryKeys = [];
			?>
			<?php if ($statusHistoryResult && mysqli_num_rows($statusHistoryResult) > 0) {
				while ($historyRow = mysqli_fetch_assoc($statusHistoryResult)) {
						$changeTypeRaw = (string)($historyRow['changeType'] ?? 'status_change');
						$changeTypeLabel = $t['status_change_type_status'];
						if ($changeTypeRaw === 'assignment_change') {
							$changeTypeLabel = $t['status_change_type_assignment'];
						} elseif ($changeTypeRaw === 'status_and_assignment_change') {
							$changeTypeLabel = $t['status_change_type_status_and_assignment'];
						}

						$previousStatusId = (int)($historyRow['previousStatusID'] ?? 0);
						$newStatusId = (int)($historyRow['newStatusID'] ?? 0);
						$previousStatusLabel = $previousStatusId > 0 && isset($statusMap[$previousStatusId]) ? $statusMap[$previousStatusId] : $t['na'];
						$newStatusLabel = $newStatusId > 0 && isset($statusMap[$newStatusId]) ? $statusMap[$newStatusId] : $t['na'];

						$actorUserId = (int)($historyRow['actorUserID'] ?? 0);
						$actorLabel = $t['na'];
						if ($actorUserId > 0) {
							if (!isset($userNameCache[$actorUserId])) {
								$actorUserEscaped = mysqli_real_escape_string($link, (string)$actorUserId);
								$actorResult = mysqli_query($link, "SELECT firstname, lastname FROM tblusers WHERE id = '$actorUserEscaped' LIMIT 1");
								$actorRow = $actorResult ? mysqli_fetch_assoc($actorResult) : null;
								$actorName = trim(((string)($actorRow['firstname'] ?? '')) . ' ' . ((string)($actorRow['lastname'] ?? '')));
								$userNameCache[$actorUserId] = $actorName !== '' ? $actorName : $t['unknown_user'];
							}
							$actorLabel = $userNameCache[$actorUserId];
						}

						$previousWorkerId = (int)($historyRow['previousWorkerID'] ?? 0);
						$newWorkerId = (int)($historyRow['newWorkerID'] ?? 0);
						$previousWorkerLabel = $t['unassigned'];
						$newWorkerLabel = $t['unassigned'];
						if ($previousWorkerId > 0) {
							if (!isset($userNameCache[$previousWorkerId])) {
								$previousWorkerEscaped = mysqli_real_escape_string($link, (string)$previousWorkerId);
								$previousWorkerResult = mysqli_query($link, "SELECT firstname, lastname FROM tblusers WHERE id = '$previousWorkerEscaped' LIMIT 1");
								$previousWorkerRow = $previousWorkerResult ? mysqli_fetch_assoc($previousWorkerResult) : null;
								$previousWorkerName = trim(((string)($previousWorkerRow['firstname'] ?? '')) . ' ' . ((string)($previousWorkerRow['lastname'] ?? '')));
								$userNameCache[$previousWorkerId] = $previousWorkerName !== '' ? $previousWorkerName : $t['unknown_user'];
							}
							$previousWorkerLabel = $userNameCache[$previousWorkerId];
						}
						if ($newWorkerId > 0) {
							if (!isset($userNameCache[$newWorkerId])) {
								$newWorkerEscaped = mysqli_real_escape_string($link, (string)$newWorkerId);
								$newWorkerResult = mysqli_query($link, "SELECT firstname, lastname FROM tblusers WHERE id = '$newWorkerEscaped' LIMIT 1");
								$newWorkerRow = $newWorkerResult ? mysqli_fetch_assoc($newWorkerResult) : null;
								$newWorkerName = trim(((string)($newWorkerRow['firstname'] ?? '')) . ' ' . ((string)($newWorkerRow['lastname'] ?? '')));
								$userNameCache[$newWorkerId] = $newWorkerName !== '' ? $newWorkerName : $t['unknown_user'];
							}
							$newWorkerLabel = $userNameCache[$newWorkerId];
						}

						$slaDueDateLabel = !empty($historyRow['slaDueDate']) ? (string)$historyRow['slaDueDate'] : $t['na'];
						$slaElapsedLabel = isset($historyRow['slaElapsedBusinessDays']) && $historyRow['slaElapsedBusinessDays'] !== null
							? (int)$historyRow['slaElapsedBusinessDays'] . ' ' . $t['business_days']
							: $t['na'];
						$isAssignmentChange = in_array($changeTypeRaw, ['assignment_change', 'status_and_assignment_change'], true);
						if ($isAssignmentChange) {
							$assignmentHistoryKeys[
								implode('|', [
									$previousWorkerId,
									$newWorkerId,
									$actorUserId,
									substr((string)$historyRow['changeTimeStamp'], 0, 10),
								])
							] = true;
						}
						$assignmentDetails = $t['status_change_type_assignment'] . ";\n"
							. $t['change_log_from'] . ': ' . $previousWorkerLabel . ";\n"
							. $t['change_log_to'] . ': ' . $newWorkerLabel;
						$statusDetails = $isAssignmentChange
							? $assignmentDetails
							: implode('; ', [
								$t['change_log_previous'] . ': ' . $previousStatusLabel,
								$t['change_log_new'] . ': ' . $newStatusLabel,
								$t['status_change_assignment_from'] . ': ' . $previousWorkerLabel,
								$t['status_change_assignment_to'] . ': ' . $newWorkerLabel,
								$t['status_change_sla_due'] . ': ' . $slaDueDateLabel,
								$t['status_change_sla_elapsed'] . ': ' . $slaElapsedLabel,
							]);
						$statusChangedOn = (string)$historyRow['changeTimeStamp'];
						$statusEventId = (int)$historyRow['id'];
						$statusRow = [
							'log_id' => 'status:#' . $statusEventId,
							'type' => $changeTypeLabel,
							'previous' => $previousStatusLabel,
							'new' => $newStatusLabel,
							'summary' => $isAssignmentChange ? $previousWorkerLabel . ' / ' . $newWorkerLabel : $previousStatusLabel . ' / ' . $newStatusLabel,
							'details' => $statusDetails,
							'assignment_from' => $previousWorkerLabel,
							'assignment_to' => $newWorkerLabel,
							'changed_on' => $statusChangedOn,
							'actor' => $actorLabel,
							'sla_due' => $slaDueDateLabel,
							'sla_elapsed' => $slaElapsedLabel,
							'event_id' => $statusEventId,
							'details_id' => 'status-change-' . $statusEventId,
						];
						if ($changeTypeRaw === 'status_and_assignment_change') {
							$assignmentRow = $statusRow;
							$assignmentRow['type'] = $t['status_change_type_assignment'];
							$assignmentRow['summary'] = $previousWorkerLabel . ' / ' . $newWorkerLabel;
							$assignmentRow['details'] = $assignmentDetails;
							$assignmentRow['event_id'] = $statusEventId * 2;
							$assignmentRow['details_id'] = 'status-change-' . $statusEventId . '-assignment';
							$statusRow['type'] = $t['status_change_type_status'];
							$statusRow['summary'] = $previousStatusLabel . ' / ' . $newStatusLabel;
							$statusRow['details'] = implode('; ', [
								$t['change_log_previous'] . ': ' . $previousStatusLabel,
								$t['change_log_new'] . ': ' . $newStatusLabel,
								$t['status_change_sla_due'] . ': ' . $slaDueDateLabel,
								$t['status_change_sla_elapsed'] . ': ' . $slaElapsedLabel,
							]);
							$statusRow['event_id'] = ($statusEventId * 2) + 1;
							$statusRow['details_id'] = 'status-change-' . $statusEventId . '-status';
							$changeLogRows[] = $assignmentRow;
							$changeLogRows[] = $statusRow;
						} else {
							$changeLogRows[] = $statusRow;
						}
					}
			}
			if ($hasRequestFieldHistoryTable) {
				$triageIdEscaped = mysqli_real_escape_string($link, (string) $triageid);
				$otherChangeSql = "SELECT rfh.id, rfh.fieldName, rfh.oldValue, rfh.newValue, rfh.actorUserID, rfh.changeTimeStamp
					FROM RequestFieldHistory rfh
					WHERE (rfh.requestID = '$requestIdEscaped' OR (rfh.fieldName = 'survey_link_sent' AND rfh.requestID = '$triageIdEscaped'))
					  AND NOT (rfh.fieldName = 'staff_note_added' AND EXISTS (
						  SELECT 1
						  FROM tbladminlog staffLog
						  INNER JOIN tbltriage staffRequest ON staffRequest.id = staffLog.triageid
						  WHERE staffRequest.requestid = rfh.requestID
							AND staffLog.status = '1'
							AND staffLog.notes = rfh.newValue
							AND staffLog.creatorid = rfh.actorUserID
					  ))
					ORDER BY rfh.id DESC";
				$otherChangeResult = mysqli_query($link, $otherChangeSql);
				if ($otherChangeResult && mysqli_num_rows($otherChangeResult) > 0) {
					$otherChangeFieldMap = [
						'request_subject' => $t['request_subject'],
						'request_title' => $t['other_change_request_title'],
						'client_last_name' => $t['last_name'],
						'client_first_name' => $t['first_name'],
						'client_email' => $t['client_email'],
						'client_phone' => $t['client_phone'],
						'department_agency' => $t['department_agency'],
						'date_received' => $t['date_received'],
						'date_updated' => $t['date_updated'],
						'date_required' => $t['date_required'],
						'date_resolved' => $t['date_resolved'],
						'sla_timer' => $t['sla_due_date'],
						'intended_audience' => $t['audience'],
						'catalogue_name' => $t['catalogue_name'],
						'service_name' => $t['service_name'],
						'subservice_name' => $t['subservice_name'],
						'assigned_team_member' => $t['assigned_member'],
						'sprint_schedule' => $t['sprint_schedule'],
						'sprint_defects' => $t['sprint_defect'],
						'first_sprint_start' => $t['sprint_start'],
						'first_sprint_end' => $t['sprint_end'],
						'attachment_1' => $t['attachment_url'] . ' 1',
						'attachment_2' => $t['attachment_url'] . ' 2',
						'attachment_3' => $t['attachment_url'] . ' 3',
						'client_communication_log' => $t['other_change_client_comms'],
						'staff_communication_log' => $t['other_change_staff_comms'],
						'staff_note_added' => $t['other_change_staff_note'],
						'uploaded_file' => $t['other_change_uploaded_file'],
						'survey_link_sent' => $t['other_change_survey_link_sent'],
					];

					$catalogueValueMap = ['0' => $t['na']];
					$catalogueValueResult = mysqli_query($link, "SELECT id, $nameField AS label FROM tblcatalogue");
					while ($catalogueValueResult && $catalogueValueRow = mysqli_fetch_assoc($catalogueValueResult)) {
						$catalogueValueMap[(string) ((int) ($catalogueValueRow['id'] ?? 0))] = trim((string) ($catalogueValueRow['label'] ?? ''));
					}

					$serviceValueMap = ['0' => $t['na']];
					$serviceValueResult = mysqli_query($link, "SELECT id, $nameField AS label FROM tblservices");
					while ($serviceValueResult && $serviceValueRow = mysqli_fetch_assoc($serviceValueResult)) {
						$serviceValueMap[(string) ((int) ($serviceValueRow['id'] ?? 0))] = trim((string) ($serviceValueRow['label'] ?? ''));
					}

					$subserviceValueMap = ['0' => $t['na']];
					$subserviceValueResult = mysqli_query($link, "SELECT id, $nameField AS label FROM tblsubservices");
					while ($subserviceValueResult && $subserviceValueRow = mysqli_fetch_assoc($subserviceValueResult)) {
						$subserviceValueMap[(string) ((int) ($subserviceValueRow['id'] ?? 0))] = trim((string) ($subserviceValueRow['label'] ?? ''));
					}

					$audienceValueMap = ['0' => $t['na']];
					if (function_exists('rmt_db_table_exists') && rmt_db_table_exists($link, 'tblaudience')) {
						$audienceValueResult = mysqli_query($link, "SELECT id, $nameField AS label FROM tblaudience");
						while ($audienceValueResult && $audienceValueRow = mysqli_fetch_assoc($audienceValueResult)) {
							$audienceValueMap[(string) ((int) ($audienceValueRow['id'] ?? 0))] = trim((string) ($audienceValueRow['label'] ?? ''));
						}
					}

					$assignedMemberValueMap = ['0' => $t['na']];
					$assignedMemberValueResult = mysqli_query($link, "SELECT id, firstname, lastname FROM tblusers");
					while ($assignedMemberValueResult && $assignedMemberValueRow = mysqli_fetch_assoc($assignedMemberValueResult)) {
						$assignedMemberName = trim(((string) ($assignedMemberValueRow['firstname'] ?? '')) . ' ' . ((string) ($assignedMemberValueRow['lastname'] ?? '')));
						$assignedMemberValueMap[(string) ((int) ($assignedMemberValueRow['id'] ?? 0))] = $assignedMemberName !== '' ? $assignedMemberName : $t['unknown_user'];
					}

					$resolveHistoryDisplayValue = static function (string $fieldName, $rawValue) use ($catalogueValueMap, $serviceValueMap, $subserviceValueMap, $audienceValueMap, $assignedMemberValueMap, $t): string {
						if ($rawValue === null || $rawValue === '') {
							return $t['na'];
						}

						$valueKey = trim((string) $rawValue);
						if ($fieldName === 'catalogue_name') {
							return $catalogueValueMap[$valueKey] ?? $valueKey;
						}

						if ($fieldName === 'service_name') {
							return $serviceValueMap[$valueKey] ?? $valueKey;
						}

						if ($fieldName === 'subservice_name') {
							return $subserviceValueMap[$valueKey] ?? $valueKey;
						}

						if ($fieldName === 'intended_audience') {
							return $audienceValueMap[$valueKey] ?? $valueKey;
						}

						if ($fieldName === 'assigned_team_member') {
							return $assignedMemberValueMap[$valueKey] ?? $valueKey;
						}

						if ($fieldName === 'survey_link_sent') {
							$sendNumber = max(1, (int) $valueKey);
							return $sendNumber === 1
								? sprintf($t['other_change_survey_sent_value'], $sendNumber)
								: sprintf($t['other_change_survey_resent_value'], $sendNumber);
						}

						return $valueKey;
					};
				while ($otherRow = mysqli_fetch_assoc($otherChangeResult)) {
						$fieldNameRaw = (string)($otherRow['fieldName'] ?? '');
						if ($fieldNameRaw === 'assigned_team_member') {
							$assignmentKey = implode('|', [
								(int)($otherRow['oldValue'] ?? 0),
								(int)($otherRow['newValue'] ?? 0),
								(int)($otherRow['actorUserID'] ?? 0),
								substr((string)($otherRow['changeTimeStamp'] ?? ''), 0, 10),
							]);
							if (isset($assignmentHistoryKeys[$assignmentKey])) {
								continue;
							}
						}
						$fieldNameLabel = $otherChangeFieldMap[$fieldNameRaw] ?? ($fieldNameRaw !== '' ? $fieldNameRaw : $t['na']);
						$oldValueLabel = $resolveHistoryDisplayValue($fieldNameRaw, $otherRow['oldValue'] ?? null);
						$newValueLabel = $resolveHistoryDisplayValue($fieldNameRaw, $otherRow['newValue'] ?? null);

						$otherActorUserId = (int)($otherRow['actorUserID'] ?? 0);
						$otherActorLabel = $t['na'];
						if ($otherActorUserId > 0) {
							if (!isset($userNameCache[$otherActorUserId])) {
								$otherActorEscaped = mysqli_real_escape_string($link, (string)$otherActorUserId);
								$otherActorResult = mysqli_query($link, "SELECT firstname, lastname FROM tblusers WHERE id = '$otherActorEscaped' LIMIT 1");
								$otherActorRow = $otherActorResult ? mysqli_fetch_assoc($otherActorResult) : null;
								$otherActorName = trim(((string)($otherActorRow['firstname'] ?? '')) . ' ' . ((string)($otherActorRow['lastname'] ?? '')));
								$userNameCache[$otherActorUserId] = $otherActorName !== '' ? $otherActorName : $t['unknown_user'];
							}
							$otherActorLabel = $userNameCache[$otherActorUserId];
						}
					$changeLogRows[] = [
						'log_id' => 'field:#' . (int)$otherRow['id'],
						'type' => $fieldNameLabel,
						'previous' => $fieldNameLabel . ': ' . $oldValueLabel,
						'new' => $newValueLabel,
						'summary' => $oldValueLabel . ' / ' . $newValueLabel,
						'details' => $fieldNameLabel . '; ' . $t['change_log_previous'] . ': ' . $oldValueLabel . '; ' . $t['change_log_new'] . ': ' . $newValueLabel,
						'assignment_from' => $t['na'],
						'assignment_to' => $t['na'],
						'changed_on' => (string)($otherRow['changeTimeStamp'] ?? ''),
						'actor' => $otherActorLabel,
						'sla_due' => $t['na'],
						'sla_elapsed' => $t['na'],
						'event_id' => (int)$otherRow['id'],
						'details_id' => 'field-change-' . (int)$otherRow['id'],
					];
				}
			}

			$canViewStaffLogs = canViewCommunicationLogs();
			if ($canViewStaffLogs) {
				$adminLogResult = mysqli_query(
					$link,
					"SELECT id, dateadded, timeadded, notes, language_code, creatorid
					 FROM tbladminlog
					 WHERE triageid = '$triageid' AND status = '1'
					 ORDER BY id DESC"
				);
				while ($adminLogRow = $adminLogResult ? mysqli_fetch_assoc($adminLogResult) : null) {
					$adminActorId = (int)($adminLogRow['creatorid'] ?? 0);
					$adminActorLabel = $t['na'];
					if ($adminActorId > 0) {
						if (!isset($userNameCache[$adminActorId])) {
							$adminActorEscaped = mysqli_real_escape_string($link, (string)$adminActorId);
							$adminActorResult = mysqli_query($link, "SELECT firstname, lastname FROM tblusers WHERE id = '$adminActorEscaped' LIMIT 1");
							$adminActorRow = $adminActorResult ? mysqli_fetch_assoc($adminActorResult) : null;
							$adminActorName = trim(((string)($adminActorRow['firstname'] ?? '')) . ' ' . ((string)($adminActorRow['lastname'] ?? '')));
							$userNameCache[$adminActorId] = $adminActorName !== '' ? $adminActorName : $t['unknown_user'];
						}
						$adminActorLabel = $userNameCache[$adminActorId];
					}
					$adminNotes = (string)($adminLogRow['notes'] ?? '');
					$adminEntryLanguage = in_array((string)($adminLogRow['language_code'] ?? ''), ['en', 'fr'], true)
						? (string)$adminLogRow['language_code']
						: '';
					$changeLogRows[] = [
						'log_id' => 'staff:#' . (int)$adminLogRow['id'],
						'type' => $t['change_log_staff_note'],
						'previous' => $t['other_change_staff_note'],
						'new' => $adminNotes,
						'summary' => $t['other_change_staff_note'],
						'details' => $adminNotes,
						'language_code' => $adminEntryLanguage,
						'assignment_from' => $t['na'],
						'assignment_to' => $t['na'],
							'changed_on' => (string)($adminLogRow['timeadded'] ?? $adminLogRow['dateadded'] ?? ''),
						'actor' => $adminActorLabel,
						'sla_due' => $t['na'],
						'sla_elapsed' => $t['na'],
						'event_id' => (int)$adminLogRow['id'],
						'details_id' => 'staff-log-' . (int)$adminLogRow['id'],
					];
				}

				$clientLogResult = mysqli_query(
					$link,
					"SELECT id, dateadded, timeadded, notes, creatorid
					 FROM tblcommlog
					 WHERE triageid = '$triageid' AND status = '1'
					 ORDER BY id DESC"
				);
				while ($clientLogRow = $clientLogResult ? mysqli_fetch_assoc($clientLogResult) : null) {
					$clientActorId = (int)($clientLogRow['creatorid'] ?? 0);
					$clientActorLabel = $t['na'];
					if ($clientActorId > 0) {
						if (!isset($userNameCache[$clientActorId])) {
							$clientActorEscaped = mysqli_real_escape_string($link, (string)$clientActorId);
							$clientActorResult = mysqli_query($link, "SELECT firstname, lastname FROM tblusers WHERE id = '$clientActorEscaped' LIMIT 1");
							$clientActorRow = $clientActorResult ? mysqli_fetch_assoc($clientActorResult) : null;
							$clientActorName = trim(((string)($clientActorRow['firstname'] ?? '')) . ' ' . ((string)($clientActorRow['lastname'] ?? '')));
							$userNameCache[$clientActorId] = $clientActorName !== '' ? $clientActorName : $t['unknown_user'];
						}
						$clientActorLabel = $userNameCache[$clientActorId];
					}
					$clientNotes = (string)($clientLogRow['notes'] ?? '');
					$isDepartmentNote = preg_match('/^(Department\/agency|Ministère\/organisme):\s*/mi', $clientNotes) === 1;
					$clientLogType = $isDepartmentNote ? $t['department_agency'] : $t['change_log_client_communication'];
					$clientLogSummary = $isDepartmentNote ? $t['department_agency'] : $t['other_change_client_comms'];
					$changeLogRows[] = [
						'log_id' => 'client:#' . (int)$clientLogRow['id'],
						'type' => $clientLogType,
						'previous' => $t['other_change_client_comms'],
						'new' => $clientNotes,
						'summary' => $clientLogSummary,
						'details' => $clientNotes,
						'assignment_from' => $t['na'],
						'assignment_to' => $t['na'],
							'changed_on' => (string)($clientLogRow['timeadded'] ?? $clientLogRow['dateadded'] ?? ''),
						'actor' => $clientActorLabel,
						'sla_due' => $t['na'],
						'sla_elapsed' => $t['na'],
						'event_id' => (int)$clientLogRow['id'],
						'details_id' => 'client-log-' . (int)$clientLogRow['id'],
					];
				}
			}

			usort($changeLogRows, static function (array $left, array $right): int {
				$leftTime = strtotime($left['changed_on']) ?: 0;
				$rightTime = strtotime($right['changed_on']) ?: 0;
				return ($rightTime <=> $leftTime) ?: ($right['event_id'] <=> $left['event_id']);
			});
			?>
			<h2><?= htmlspecialchars($t['change_log']) ?></h2>
			<?php if (!empty($changeLogRows)) { ?>
			<table class="wb-tables table table-striped" data-paging="false" data-order='[[3, "desc"]]'>
				<caption><?= htmlspecialchars($t['change_log']) ?></caption>
				<thead>
					<tr>
						<th scope="col"><?= htmlspecialchars($t['status_change_type']) ?></th>
						<th scope="col"><?= htmlspecialchars($t['change_log_summary']) ?></th>
						<th scope="col"><?= htmlspecialchars($t['status_change_actor']) ?></th>
						<th scope="col"><?= htmlspecialchars($t['status_change_changed_on']) ?></th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ($changeLogRows as $changeLogRow) { ?>
					<tr>
						<td><?= htmlspecialchars($changeLogRow['type']) ?></td>
						<td><?= htmlspecialchars($changeLogRow['summary'] ?? ($changeLogRow['previous'] . ' / ' . $changeLogRow['new'])) ?></td>
						<td><?= htmlspecialchars($changeLogRow['actor']) ?></td>
						<td>
							<a href="#<?= htmlspecialchars($changeLogRow['details_id'], ENT_QUOTES, 'UTF-8') ?>" class="wb-lbx lbx-modal">
								<?= htmlspecialchars($changeLogRow['changed_on'], ENT_QUOTES, 'UTF-8') ?>
								<span class="wb-inv"> - <?= htmlspecialchars($changeLogRow['type'] . ' ' . $t['change_log_details'], ENT_QUOTES, 'UTF-8') ?></span>
							</a>
						</td>
					</tr>
					<?php } ?>
				</tbody>
			</table>
			<?php foreach ($changeLogRows as $changeLogRow) { ?>
			<section id="<?= htmlspecialchars($changeLogRow['details_id'], ENT_QUOTES, 'UTF-8') ?>" class="mfp-hide modal-dialog modal-content overlay-def">
				<header class="modal-header">
					<h2 class="modal-title"><?= htmlspecialchars($t['change_log_details'], ENT_QUOTES, 'UTF-8') ?></h2>
				</header>
				<div class="modal-body">
					<dl>
						<dt><?= htmlspecialchars($t['status_change_type']) ?></dt>
						<dd><?= htmlspecialchars($changeLogRow['type']) ?></dd>
						<dt><?= htmlspecialchars($t['change_log_summary']) ?></dt>
						<dd><?= htmlspecialchars($changeLogRow['summary'] ?? '') ?></dd>
						<dt><?= htmlspecialchars($t['change_log_details']) ?></dt>
						<?php
						$logLanguage = in_array((string)($changeLogRow['language_code'] ?? ''), ['en', 'fr'], true)
							? (string)$changeLogRow['language_code']
							: '';
						$logLanguageAttribute = $logLanguage !== '' && $logLanguage !== $lang
							? ' lang="' . htmlspecialchars($logLanguage, ENT_QUOTES, 'UTF-8') . '"'
							: '';
						?>
						<dd<?= $logLanguageAttribute ?>><?= nl2br(htmlspecialchars($changeLogRow['details'] ?? '', ENT_QUOTES, 'UTF-8')) ?></dd>
						<dt><?= htmlspecialchars($t['status_change_changed_on']) ?></dt>
						<dd><?= htmlspecialchars($changeLogRow['changed_on']) ?></dd>
						<dt><?= htmlspecialchars($t['status_change_actor']) ?></dt>
						<dd><?= htmlspecialchars($changeLogRow['actor']) ?></dd>
					</dl>
					<button type="button" class="btn btn-default popup-modal-dismiss">
						<?= htmlspecialchars($t['change_log_details_close'], ENT_QUOTES, 'UTF-8') ?>
					</button>
				</div>
			</section>
			<?php } ?>
			<?php } else { ?>
			<p><?= htmlspecialchars($t['status_change_no_entries']) ?></p>
			<?php } ?>
			<?php } ?>
			<?php } ?>
			
			<?php include 'includes/template/page-details.php'; ?>
		</main>
		<div class="image-preview" id="imagePreview" role="dialog" aria-modal="true" aria-labelledby="imagePreviewTitle" aria-hidden="true" data-opened-message="<?= htmlspecialchars($t['image_preview_opened'], ENT_QUOTES, 'UTF-8') ?>" style="display:none">
			<h2 id="imagePreviewTitle" class="sr-only"><?= htmlspecialchars($t['image_preview_title'], ENT_QUOTES, 'UTF-8') ?></h2>
			<button type="button" class="close-btn" id="closePreview" aria-label="<?= htmlspecialchars($t['close_image_preview'], ENT_QUOTES, 'UTF-8') ?>">&times;</button>
		<img id="previewImage" src="" alt="">
        <p id="imageAnnouncement" class="sr-only" aria-live="assertive"></p>
    </div>
		<?php include 'includes/template/footer.php'; ?>
		<?php include 'includes/template/scripts.php'; ?>
		<script src="<?= htmlspecialchars(app_path('')) ?>/public/js/file-manager.js?v=<?= (int) @filemtime(__DIR__ . '/public/js/file-manager.js') ?>"></script>
	</body>

</html>
<?php
	}
} else { 
// Wrong ID so display an error message
?>
	<?php
	$pageTitle = $t['not_found_title'];
	$pageDescription = '';
	include 'includes/template/head.php';
	include 'includes/template/header.php';
	?>
		<main role="main" property="mainContentOfPage" class="container">
			<h1 property="name" id="wb-cont"><?= $t['not_found_title'] ?></h1>
			
			<p><?= $t['not_found_msg'] ?></p>
			<?php include 'includes/template/page-details.php'; ?>
		</main>
		<?php include 'includes/template/footer.php'; ?>
		<?php include 'includes/template/scripts.php'; ?>
	</body>
</html>
<?php
}
// Close connection
mysqli_close($link);
?>