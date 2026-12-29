<?php
require_once __DIR__ . '/env.php';

function rmt_gcnotify_delivery_log_ensure(): bool
{
	global $link;

	if (!($link instanceof mysqli)) {
		return false;
	}

	static $initialized = false;
	if ($initialized) {
		return true;
	}

	$sql = "CREATE TABLE IF NOT EXISTS tblgcnotifydeliverylog (
		id INT NOT NULL AUTO_INCREMENT,
		triageid INT NULL,
		request_id VARCHAR(50) NOT NULL DEFAULT '',
		team_id INT NULL,
		audience VARCHAR(20) NOT NULL DEFAULT '',
		event VARCHAR(50) NOT NULL DEFAULT '',
		recipient_role VARCHAR(50) NOT NULL DEFAULT '',
		intended_recipient VARCHAR(255) NOT NULL DEFAULT '',
		final_recipient VARCHAR(255) NOT NULL DEFAULT '',
		mode VARCHAR(20) NOT NULL DEFAULT '',
		result VARCHAR(50) NOT NULL,
		http_status INT NULL,
		error_summary VARCHAR(500) NOT NULL DEFAULT '',
		provider_id VARCHAR(128) NOT NULL DEFAULT '',
		createdby INT NULL,
		datecreated TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
		PRIMARY KEY (id),
		KEY idx_gcnotify_delivery_date (datecreated),
		KEY idx_gcnotify_delivery_triage (triageid),
		KEY idx_gcnotify_delivery_result (result)
	) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

	try {
		$initialized = mysqli_query($link, $sql) !== false;
	} catch (mysqli_sql_exception $error) {
		error_log('GC Notify delivery log table could not be initialized: ' . $error->getMessage());
		return false;
	}

	if (!$initialized) {
		error_log('GC Notify delivery log table could not be initialized: ' . mysqli_error($link));
	}

	return $initialized;
}

function rmt_gcnotify_delivery_error_summary(string $response, string $curlError = ''): string
{
	if ($curlError !== '') {
		return function_exists('mb_substr') ? mb_substr($curlError, 0, 500, 'UTF-8') : substr($curlError, 0, 500);
	}

	$decoded = json_decode($response, true);
	$messages = [];
	$errors = is_array($decoded['errors'] ?? null) ? $decoded['errors'] : [];
	foreach ($errors as $providerError) {
		$message = is_array($providerError) ? trim((string) ($providerError['message'] ?? '')) : '';
		if ($message !== '') {
			$messages[] = $message;
		}
	}

	$summary = $messages !== [] ? implode('; ', $messages) : trim((string) ($decoded['message'] ?? ''));
	return function_exists('mb_substr') ? mb_substr($summary, 0, 500, 'UTF-8') : substr($summary, 0, 500);
}

function rmt_gcnotify_log_delivery(array $details): void
{
	global $link;

	if (!rmt_gcnotify_delivery_log_ensure()) {
		return;
	}

	try {
		$requestId = trim((string) ($details['request_id'] ?? ''));
		$triageId = isset($details['triage_id']) ? (int) $details['triage_id'] : 0;
		if ($triageId <= 0 && $requestId !== '') {
			$row = rmt_db_fetch_one($link, 'SELECT id FROM tbltriage WHERE requestid = ? LIMIT 1', 's', [$requestId]);
			$triageId = (int) ($row['id'] ?? 0);
		}

		$teamId = (int) ($details['team_id'] ?? 0);
		$statement = rmt_db_execute(
			$link,
			'INSERT INTO tblgcnotifydeliverylog (
				triageid, request_id, team_id, audience, event, recipient_role,
				intended_recipient, final_recipient, mode, result, http_status,
				error_summary, provider_id, createdby
			) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
			'isisssssssissi',
			[
				$triageId > 0 ? $triageId : null,
				$requestId,
				$teamId > 0 ? $teamId : null,
				(string) ($details['audience'] ?? ''),
				(string) ($details['event'] ?? ''),
				(string) ($details['recipient_role'] ?? ''),
				(string) ($details['intended_recipient'] ?? ''),
				(string) ($details['final_recipient'] ?? ''),
				(string) ($details['mode'] ?? ''),
				(string) ($details['result'] ?? 'failed'),
				isset($details['http_status']) ? (int) $details['http_status'] : null,
				(string) ($details['error_summary'] ?? ''),
				(string) ($details['provider_id'] ?? ''),
				(int) ($_SESSION['pid'] ?? 0),
			]
		);
		mysqli_stmt_close($statement);
	} catch (mysqli_sql_exception $error) {
		error_log('GC Notify delivery attempt could not be logged: ' . $error->getMessage());
	}
}

function rmt_notify_mode(): string
{
	$defaultMode = app_is_production() ? 'live' : 'redirect';
	$mode = strtolower((string) app_setting('NOTIFY_MODE', $defaultMode));

	if (!in_array($mode, ['live', 'redirect', 'disabled'], true)) {
		return $defaultMode;
	}

	return $mode;
}

function rmt_notify_redirect_recipient(string $recipientType = 'general'): ?string
{
	if (!empty($_SESSION['email']) && filter_var($_SESSION['email'], FILTER_VALIDATE_EMAIL)) {
		return $_SESSION['email'];
	}

	return rmt_notify_override_recipient($recipientType);
}

function rmt_notify_override_recipient(string $recipientType = 'general'): ?string
{

	$candidates = [];
	if ($recipientType === 'client') {
		$candidates[] = 'NOTIFY_OVERRIDE_CLIENT_EMAIL';
	}

	if ($recipientType === 'internal') {
		$candidates[] = 'NOTIFY_OVERRIDE_INTERNAL_EMAIL';
	}

	$candidates[] = 'NOTIFY_OVERRIDE_EMAIL';
	$candidates[] = 'GCNOTIFY_TEST_EMAIL';

	foreach ($candidates as $key) {
		$value = app_setting($key);
		if ($value !== null && $value !== '' && filter_var($value, FILTER_VALIDATE_EMAIL)) {
			return $value;
		}
	}

	return null;
}

function rmt_notify_force_override_recipient(): bool
{
	$rawValue = strtolower(trim((string) app_setting('NOTIFY_REDIRECT_FORCE_OVERRIDE', 'false')));

	return in_array($rawValue, ['1', 'true', 'yes', 'on'], true);
}

function sendEmail($emailAddress, $templateId, $personalisation, array $options = [])
{
	if (function_exists('app_dev_notification_preview_begin_batch')) {
		app_dev_notification_preview_begin_batch();
	}

	$recipientType = $options['recipientType'] ?? 'general';
	$recipientRole = trim((string) ($options['recipientRole'] ?? ''));
	$originalRecipient = trim((string) $emailAddress);
	$mode = rmt_notify_mode();
	$personalisationPayload = is_array($personalisation)
		? $personalisation
		: json_decode((string) $personalisation, true);

	if (!is_array($personalisationPayload)) {
		$personalisationPayload = [];
	}

	$logBase = [
		'triage_id' => (int) ($options['triageId'] ?? 0),
		'team_id' => (int) ($options['teamId'] ?? 0),
		'request_id' => (string) ($personalisationPayload['requestid'] ?? ''),
		'audience' => $recipientType === 'client' ? 'client' : 'employee',
		'event' => (string) ($personalisationPayload['notification_event'] ?? ''),
		'recipient_role' => $recipientRole,
		'intended_recipient' => $originalRecipient,
		'mode' => $mode,
	];
	$recordPreview = static function (string $result, string $finalRecipient = '') use ($recipientType, $recipientRole, $originalRecipient, $mode): void {
		app_dev_notification_preview_add([
			'recipientType' => $recipientType,
			'recipientRole' => $recipientRole,
			'intendedRecipient' => $originalRecipient,
			'finalRecipient' => $finalRecipient,
			'mode' => $mode,
			'result' => $result,
		]);
	};

	if ($originalRecipient === '' || $templateId === '') {
		error_log('GC Notify skipped: missing recipient or template ID.');
		$recordPreview('skipped');
		rmt_gcnotify_log_delivery($logBase + [
			'final_recipient' => '',
			'result' => 'missing_configuration',
			'error_summary' => $originalRecipient === '' ? 'Missing recipient.' : 'Missing template ID.',
		]);
		return false;
	}

	if ($mode === 'disabled') {
		error_log(sprintf('GC Notify disabled: skipped %s notification to %s.', $recipientType, $originalRecipient));
		$recordPreview('disabled');
		rmt_gcnotify_log_delivery($logBase + [
			'final_recipient' => '',
			'result' => 'disabled',
		]);
		return false;
	}

	$finalRecipient = $originalRecipient;
	$fallbackRedirectRecipient = null;
	if ($mode === 'redirect') {
		$overrideRecipient = rmt_notify_override_recipient($recipientType);
		$redirectRecipient = rmt_notify_force_override_recipient()
			? ($overrideRecipient ?? rmt_notify_redirect_recipient($recipientType))
			: rmt_notify_redirect_recipient($recipientType);

		if ($redirectRecipient === null) {
			error_log(sprintf('GC Notify redirect skipped: no safe redirect recipient configured for %s notification to %s.', $recipientType, $originalRecipient));
			$recordPreview('redirect_skipped');
			rmt_gcnotify_log_delivery($logBase + [
				'final_recipient' => '',
				'result' => 'redirect_skipped',
				'error_summary' => 'No safe redirect recipient configured.',
			]);
			return false;
		}

		$finalRecipient = $redirectRecipient;

		if ($overrideRecipient !== null && strcasecmp($overrideRecipient, $finalRecipient) !== 0) {
			$fallbackRedirectRecipient = $overrideRecipient;
		}
	}

	if (strtolower(trim((string) app_env('APP_ENV', 'production'))) === 'development') {
		$developmentRole = strtoupper($recipientRole);
		$developmentRole = match ($developmentRole) {
			'TEAM_LEAD' => 'LEAD',
			'' => strtoupper((string) $recipientType),
			default => $developmentRole,
		};
		$personalisationPayload['subject'] = $developmentRole . ': ' . (string) ($personalisationPayload['subject'] ?? '');
	}

	$apiKey = app_env('GCNOTIFY_API_KEY', '');
	if ($apiKey === '') {
		error_log('GC Notify skipped: GCNOTIFY_API_KEY is missing.');
		$recordPreview('missing_api_key', $finalRecipient);
		rmt_gcnotify_log_delivery($logBase + [
			'final_recipient' => $finalRecipient,
			'result' => 'missing_api_key',
			'error_summary' => 'GCNOTIFY_API_KEY is missing.',
		]);
		return false;
	}

	$replyToId = trim((string) ($options['replyToId'] ?? ''));
	if ($replyToId === '') {
		$replyToId = trim((string) app_setting('GCNOTIFY_EMAIL_REPLY_TO_ID', ''));
	}
	$send = static function (string $recipient) use ($templateId, $personalisationPayload, $apiKey, $replyToId): array {
		$payload = [
			'email_address' => $recipient,
			'template_id' => $templateId,
			'personalisation' => $personalisationPayload,
		];

		if ($replyToId !== '') {
			$payload['email_reply_to_id'] = $replyToId;
		}

		$curlOptions = [
			CURLOPT_URL => 'https://api.notification.canada.ca/v2/notifications/email',
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_ENCODING => '',
			CURLOPT_MAXREDIRS => 10,
			CURLOPT_FOLLOWLOCATION => true,
			CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			CURLOPT_CUSTOMREQUEST => 'POST',
			CURLOPT_POSTFIELDS => json_encode($payload),
			CURLOPT_HTTPHEADER => [
				'Content-Type: application/json',
				'Authorization: ApiKey-v1 ' . $apiKey,
			],
		];

		$curlOptions = array_replace($curlOptions, app_gcnotify_curl_timeout_options(), app_gcnotify_curl_tls_options());

		$curl = curl_init();
		curl_setopt_array($curl, $curlOptions);

		$response = curl_exec($curl);
		$error = curl_error($curl);
		$httpCode = (int) curl_getinfo($curl, CURLINFO_HTTP_CODE);
		curl_close($curl);

		return [
			'error' => $error,
			'httpCode' => $httpCode,
			'response' => (string) $response,
		];
	};

	$attempt = $send($finalRecipient);
	$error = (string) $attempt['error'];
	$httpCode = (int) $attempt['httpCode'];
	$response = (string) $attempt['response'];
	$responsePayload = json_decode($response, true);
	$providerId = is_array($responsePayload) ? (string) ($responsePayload['id'] ?? '') : '';
	$attemptResult = $error === '' && $httpCode >= 200 && $httpCode < 300 ? 'sent' : 'failed';
	rmt_gcnotify_log_delivery($logBase + [
		'final_recipient' => $finalRecipient,
		'result' => $attemptResult,
		'http_status' => $httpCode > 0 ? $httpCode : null,
		'error_summary' => $attemptResult === 'failed'
			? rmt_gcnotify_delivery_error_summary($response, $error)
			: '',
		'provider_id' => $providerId,
	]);

	if (
		$mode === 'redirect'
		&& $fallbackRedirectRecipient !== null
		&& $error === ''
		&& in_array($httpCode, [400, 401, 403], true)
	) {
		error_log(sprintf('GC Notify redirect retry: primary redirect recipient %s rejected (HTTP %d), retrying with override recipient %s.', $finalRecipient, $httpCode, $fallbackRedirectRecipient));
		$finalRecipient = $fallbackRedirectRecipient;
		$attempt = $send($finalRecipient);
		$error = (string) $attempt['error'];
		$httpCode = (int) $attempt['httpCode'];
		$response = (string) $attempt['response'];
		$responsePayload = json_decode($response, true);
		$providerId = is_array($responsePayload) ? (string) ($responsePayload['id'] ?? '') : '';
		$attemptResult = $error === '' && $httpCode >= 200 && $httpCode < 300 ? 'sent' : 'failed';
		rmt_gcnotify_log_delivery($logBase + [
			'final_recipient' => $finalRecipient,
			'result' => $attemptResult,
			'http_status' => $httpCode > 0 ? $httpCode : null,
			'error_summary' => $attemptResult === 'failed'
				? rmt_gcnotify_delivery_error_summary($response, $error)
				: '',
			'provider_id' => $providerId,
		]);
	}

	if ($error !== '') {
		error_log(sprintf('GC Notify request failed for %s recipient %s (original %s): %s', $recipientType, $finalRecipient, $originalRecipient, $error));
		$recordPreview('failed', $finalRecipient);
		return false;
	}

	if ($httpCode < 200 || $httpCode >= 300) {
		error_log(sprintf('GC Notify returned HTTP %d for %s recipient %s (original %s). Response: %s', $httpCode, $recipientType, $finalRecipient, $originalRecipient, (string) $response));
		$recordPreview('failed', $finalRecipient);
		return false;
	}

	$recordPreview('sent', $finalRecipient);

	return true;
}
?>