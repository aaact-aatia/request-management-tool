<?php
require_once __DIR__ . '/session_start.php';

require('../sql.php');
/** @var mysqli $link */
require_once('admin-csv-tables.php');
require_once('helpers.php');

$lang = (isset($_GET['lang']) && in_array($_GET['lang'], ['en', 'fr'], true)) ? $_GET['lang'] : ($_SESSION['lang'] ?? 'en');
$_SESSION['lang'] = $lang;

if (!rmt_has_admin_access()) {
	header("Location: " . app_path("/openrequest.php?lang=$lang&status=accessdenied"));
	exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
	header("Location: " . app_path("/openrequest.php?lang=$lang"));
	exit();
}

// Get referrer page (the page the user was importing from)
$referrer = isset($_POST['referrer']) ? (string) $_POST['referrer'] : app_path('/openrequest.php');
// Validate referrer is from our app (basic safety check)
if (!app_is_local_url($referrer) || !preg_match('~^/[a-z0-9/_\-.]+\.php(?:[?\#].*)?$~i', $referrer)) {
	$referrer = app_path('/openrequest.php');
} elseif (app_base_path() !== '' && !str_starts_with($referrer, app_base_path() . '/')) {
	$referrer = app_path($referrer);
}

$table = isset($_POST['table']) ? $_POST['table'] : '';
$csvTables = rmt_get_admin_csv_tables();
if (!isset($csvTables[$table])) {
	$sep = (strpos($referrer, '?') === false) ? '?' : '&';
	header("location:$referrer{$sep}lang=" . urlencode($lang) . "&status=invalid_table");
	exit();
}

if (empty($_FILES['csv_file']) || !isset($_FILES['csv_file']['tmp_name']) || $_FILES['csv_file']['error'] !== UPLOAD_ERR_OK) {
	$sep = (strpos($referrer, '?') === false) ? '?' : '&';
	header("location:$referrer{$sep}lang=" . urlencode($lang) . "&status=no_file");
	exit();
}

$handle = fopen($_FILES['csv_file']['tmp_name'], 'r');
if ($handle === false) {
	$sep = (strpos($referrer, '?') === false) ? '?' : '&';
	header("location:$referrer{$sep}lang=" . urlencode($lang) . "&status=import_failed");
	exit();
}

$columns = $csvTables[$table]['columns'];

// Consume the UTF-8 BOM before CSV parsing so quoted first fields are recognized.
$possibleBom = fread($handle, 3);
if ($possibleBom !== chr(0xEF) . chr(0xBB) . chr(0xBF)) {
	rewind($handle);
}

// Ensure import expects headers compatible with the live schema.
// Some environments may still have legacy NOT NULL columns.
$schemaColumns = [];
$requiredExtraColumns = [];
$requiredNoDefaultColumns = [];
$columnsResult = mysqli_query($link, "SHOW COLUMNS FROM `$table`");
if ($columnsResult) {
	while ($columnMeta = mysqli_fetch_assoc($columnsResult)) {
		$field = (string)($columnMeta['Field'] ?? '');
		if ($field === '') {
			continue;
		}

		$schemaColumns[] = $field;
		$isAutoIncrement = stripos((string)($columnMeta['Extra'] ?? ''), 'auto_increment') !== false;
		$isRequired = strtoupper((string)($columnMeta['Null'] ?? 'YES')) === 'NO'
			&& $columnMeta['Default'] === null
			&& !$isAutoIncrement;

		if ($isRequired) {
			$requiredNoDefaultColumns[$field] = true;
		}

		if ($isRequired && !in_array($field, $columns, true)) {
			if ($table === 'tblusers' && $field === 'password') {
				continue;
			}
			$requiredExtraColumns[] = $field;
		}
	}
}

if (!empty($schemaColumns)) {
	$columns = array_values(array_filter($columns, function ($column) use ($schemaColumns) {
		return in_array($column, $schemaColumns, true);
	}));
}

if (!empty($requiredExtraColumns)) {
	// Legacy tblteams contact columns are auto-populated below when present in schema.
	if ($table === 'tblteams') {
		$requiredExtraColumns = array_values(array_filter($requiredExtraColumns, function ($column) {
			return !in_array($column, ['contactname', 'contactemail'], true);
		}));
	}

	$columns = array_values(array_unique(array_merge($columns, $requiredExtraColumns)));
}

// Skip comment rows and UTF-8 BOM
$header = null;
while (($header = fgetcsv($handle, 0, ',', '"', '')) !== false) {
	if (!empty($header)) {
		// Trim and remove UTF-8 BOM from first cell
		$firstCell = trim((string)($header[0] ?? ''));
		$firstCell = preg_replace('/^\xEF\xBB\xBF/', '', $firstCell);
		
		// Skip comment rows (start with #)
		if (strpos($firstCell, '#') === 0) {
			continue;
		}
		
		// Skip completely empty rows
		if (empty($firstCell)) {
			continue;
		}
		
		// Found the header row
		$header[0] = $firstCell;
		break;
	}
}

if ($header === false) {
	fclose($handle);
	$sep = (strpos($referrer, '?') === false) ? '?' : '&';
	header("location:$referrer{$sep}lang=" . urlencode($lang) . "&status=header_mismatch");
	exit();
}

$header = array_map('trim', $header);
$headerIndexes = array_flip($header);

$forbiddenColumns = $csvTables[$table]['forbidden_columns'] ?? [];
if (!empty(array_intersect($forbiddenColumns, $header))) {
	fclose($handle);
	$sep = (strpos($referrer, '?') === false) ? '?' : '&';
	header("location:$referrer{$sep}lang=" . urlencode($lang) . "&status=header_mismatch");
	exit();
}

// IDs are optional during import; omitting one lets MySQL auto-assign it.
$requiredColumns = array_values(array_filter($columns, function (string $column): bool {
	return $column !== 'id';
}));
$missingColumns = array_diff($requiredColumns, $header);
if (!empty($missingColumns)) {
	fclose($handle);
	$sep = (strpos($referrer, '?') === false) ? '?' : '&';
	header("location:$referrer{$sep}lang=" . urlencode($lang) . "&status=header_mismatch");
	exit();
}

$okCount = 0;
$failCount = 0;
$skipCount = 0;
$errorDetails = [];

while (($row = fgetcsv($handle, 0, ',', '"', '')) !== false) {
	// Skip empty rows and comment rows
	if (count($row) === 1 && trim((string)$row[0]) === '') {
		continue;
	}
	if (!empty($row[0]) && strpos(trim((string)$row[0]), '#') === 0) {
		continue;
	}
	
	// Every required header position must have a corresponding value in the row.
	$missingRowValue = null;
	foreach ($requiredColumns as $column) {
		$index = $headerIndexes[$column];
		if (!array_key_exists($index, $row)) {
			$missingRowValue = $column;
			break;
		}
	}
	if ($missingRowValue !== null) {
		$failCount++;
		$errorDetails[] = "Row is missing a value for required column: " . $missingRowValue;
		continue;
	}

	// Match values by header name so columns may be reordered.
	$assoc = [];
	foreach ($columns as $column) {
		if (!array_key_exists($column, $headerIndexes)) {
			$assoc[$column] = '';
			continue;
		}
		$assoc[$column] = $row[$headerIndexes[$column]] ?? '';
	}

	if ($table === 'tblusers') {
		$importAtype = trim((string)($assoc['atype'] ?? ''));
		$importSuperuser = trim((string)($assoc['is_superuser'] ?? ''));
		$importAdmin = trim((string)($assoc['is_admin'] ?? ''));
		if (!in_array($importAtype, ['3', '4', '5', '6'], true)) {
			$failCount++;
			$errorDetails[] = 'Invalid user account type; expected 3, 4, 5, or 6.';
			continue;
		}
		if (!in_array($importSuperuser, ['0', '1'], true) || !in_array($importAdmin, ['0', '1'], true)) {
			$failCount++;
			$errorDetails[] = 'Invalid user privilege flag; expected 0 or 1.';
			continue;
		}
	}

	// Legacy schema compatibility for tblteams.
	// If old required contact fields exist in DB, derive sensible defaults from team data.
	if ($table === 'tblteams') {
		$nameEn = trim((string)($assoc['nameen'] ?? ''));
		$nameFr = trim((string)($assoc['namefr'] ?? ''));
		$teamEmail = trim((string)($assoc['email'] ?? ''));
		$teamLeadUserId = trim((string)($assoc['team_lead_user_id'] ?? ''));

		if ($teamLeadUserId !== '') {
			$validatedTeamLeadId = filter_var($teamLeadUserId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
			if ($validatedTeamLeadId === false || !rmt_db_fetch_one(
				$link,
				'SELECT id FROM tblusers WHERE id = ? AND atype IN (3, 4) AND status = 1 LIMIT 1',
				'i',
				[$validatedTeamLeadId]
			)) {
				$failCount++;
				$errorDetails[] = 'Invalid team lead user ID; expected an active manager or team lead.';
				continue;
			}
		}

		if (!array_key_exists('contactname', $assoc) || trim((string)$assoc['contactname']) === '') {
			$assoc['contactname'] = ($nameEn !== '') ? $nameEn : (($nameFr !== '') ? $nameFr : 'Team Contact');
		}

		if (!array_key_exists('contactemail', $assoc) || trim((string)$assoc['contactemail']) === '') {
			$assoc['contactemail'] = $teamEmail;
		}
	}

	$idRaw = isset($assoc['id']) ? trim((string)$assoc['id']) : '';
	$idValue = ($idRaw !== '' && ctype_digit($idRaw)) ? (int)$idRaw : null;

	$insertColumnList = $columns;
	if ($table === 'tblusers') {
		$insertColumnList[] = 'password';
		$assoc['password'] = password_hash(bin2hex(random_bytes(32)), PASSWORD_DEFAULT);
	}
	if ($table === 'tblteams') {
		if (isset($requiredNoDefaultColumns['contactname']) && !in_array('contactname', $insertColumnList, true)) {
			$insertColumnList[] = 'contactname';
		}
		if (isset($requiredNoDefaultColumns['contactemail']) && !in_array('contactemail', $insertColumnList, true)) {
			$insertColumnList[] = 'contactemail';
		}
	}

	$insertColumns = [];
	$insertValues = [];
	$missingRequiredColumn = null;

	foreach ($insertColumnList as $column) {
		if ($column === 'id' && $idValue === null) {
			continue;
		}

		$insertColumns[] = "`$column`";
		if ($column === 'id' && $idValue !== null) {
			$insertValues[] = (string)$idValue;
			continue;
		}

		$value = trim((string)($assoc[$column] ?? ''));
		if ($value === '') {
			if ($column !== 'id' && isset($requiredNoDefaultColumns[$column])) {
				$missingRequiredColumn = $column;
				break;
			}
			$insertValues[] = 'NULL';
		} else {
			$insertValues[] = "'" . mysqli_real_escape_string($link, $value) . "'";
		}

	}

	if ($missingRequiredColumn !== null) {
		$failCount++;
		$errorDetails[] = "Missing required value for column: " . $missingRequiredColumn;
		continue;
	}

	if (empty($insertColumns)) {
		$failCount++;
		$errorDetails[] = "No columns to insert";
		continue;
	}

	$sql = "INSERT INTO `$table` (" . implode(', ', $insertColumns) . ") VALUES (" . implode(', ', $insertValues) . ")";

	try {
		if (mysqli_query($link, $sql)) {
			$okCount++;
		} elseif (mysqli_errno($link) === 1062) {
			$skipCount++;
		} else {
			$failCount++;
			$errorDetails[] = "SQL Error: " . mysqli_error($link);
		}
	} catch (mysqli_sql_exception $e) {
		if ((int)$e->getCode() === 1062) {
			$skipCount++;
		} else {
			$failCount++;
			$errorDetails[] = "SQL Exception: " . $e->getMessage();
		}
	}
}

fclose($handle);
mysqli_close($link);

$sep = (strpos($referrer, '?') === false) ? '?' : '&';

if ($okCount > 0 && $failCount === 0) {
	header("location:$referrer{$sep}lang=" . urlencode($lang) . "&status=import_success&count=$okCount&skipped=$skipCount");
	exit();
}

if ($okCount > 0 && $failCount > 0) {
	header("location:$referrer{$sep}lang=" . urlencode($lang) . "&status=import_partial&ok=$okCount&fail=$failCount&skipped=$skipCount");
	exit();
}

if ($skipCount > 0 && $failCount === 0) {
	header("location:$referrer{$sep}lang=" . urlencode($lang) . "&status=import_success&count=0&skipped=$skipCount");
	exit();
}

// All rows failed or no rows - provide diagnostic info
$errorMsg = '';
if (!empty($errorDetails)) {
	$errorMsg = '&error=' . urlencode($errorDetails[0]);
}

header("location:$referrer{$sep}lang=" . urlencode($lang) . "&status=import_failed" . $errorMsg);
exit();
