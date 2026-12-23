<?php
// This is called through ajax on the product management page

// Start session
require_once __DIR__ . '/session_start.php';

// Set language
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
$csrfToken = rmt_csrf_token('users');

// Process the add product form
if ($_SERVER['REQUEST_METHOD']=='POST'){
	if (!rmt_csrf_token_is_valid('users', (string) ($_POST['csrf_token'] ?? ''))) {
		header("Location: " . app_path("/users.php?lang={$lang_code}&status=failed"));
		exit();
	}

	$firstname = trim((string) ($_POST['firstname'] ?? ''));
	$lastname = trim((string) ($_POST['lastname'] ?? ''));
	$email = strtolower(trim((string) ($_POST['email'] ?? '')));
	$password = (string) ($_POST['password'] ?? '');
	$accounttype = filter_var($_POST['accounttype'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 3, 'max_range' => 6]]);
	$reportsToManager = !empty($_POST['reports_to_manager']);
	$managerId = 0;
	$isSuperuserRole = !empty($_POST['is_superuser_role']) ? 1 : 0;
	$isAdminRole = !empty($_POST['is_admin_role']) ? 1 : 0;
	if ($isSuperuserRole === 1) {
		$isAdminRole = 1;
	}

	$selectedTeams = [];
	if (!empty($_POST['teams']) && is_array($_POST['teams'])) {
		foreach ($_POST['teams'] as $teamid) {
			$teamid = (int)$teamid;
			if ($teamid > 0) {
				$selectedTeams[] = $teamid;
			}
		}
	}
	$selectedTeams = array_values(array_unique($selectedTeams));
	$teamstring = "";
	//exit();
	$date_now = date("Y-m-d H:i:s");
	$status = 1;
	$noerror = !filter_var($email, FILTER_VALIDATE_EMAIL) || $firstname === '' || $lastname === '' || $password === '' || $accounttype === false;
	if (!isSuperAdmin() && ($isSuperuserRole === 1 || $isAdminRole === 1)) {
		$noerror = true;
	}

	// Team assignment logic by account type
	// Note: Superuser role doesn't prevent team assignments; it's an additional privilege
	if ($accounttype == '6') {
		// Director: no teams
		$teamstring = "";
	} elseif ($accounttype == '5') {
		// Employee: 0 or 1 team
		if (count($selectedTeams) > 1) {
			$noerror = true;
		} else {
			$teamstring = !empty($selectedTeams) ? (string)$selectedTeams[0] : "";
		}
	} elseif ($accounttype == '4') {
		// Team Lead: teams are optional and may include multiple values
		$teamstring = !empty($selectedTeams) ? implode(',', $selectedTeams) : "";
	} elseif ($accounttype == '3') {
		// Manager: can optionally have multiple teams
		// (If superuser role is set, they can manage globally or per-team)
		$teamstring = !empty($selectedTeams) ? implode(',', $selectedTeams) : "";
	} else {
		$noerror = true;
	}

	if ($accounttype !== 5) {
		$reportsToManager = false;
	} elseif ($reportsToManager) {
		$teamId = (int) ($teamstring ?: 0);
		$manager = $teamId > 0
			? rmt_db_fetch_one($link, 'SELECT id FROM tblusers WHERE atype = 3 AND status = 1 AND FIND_IN_SET(?, team) > 0 ORDER BY firstname ASC, lastname ASC, id ASC LIMIT 1', 'i', [$teamId])
			: null;
		if ($manager === null) {
			$noerror = true;
		} else {
			$managerId = (int) $manager['id'];
		}
	}

	// If error detected send user back to modal dialog
	if ($noerror) {
		header("Location: " . app_path("/users.php?lang={$lang_code}&status=failed"));
		exit();
	}

	// Prevent fatal database errors on duplicate user email.
	$existingEmail = rmt_db_fetch_one($link, 'SELECT id FROM tblusers WHERE email = ? LIMIT 1', 's', [$email]);
	if ($existingEmail !== null) {
		header("Location: " . app_path("/users.php?lang={$lang_code}&status=duplicate_email"));
		exit();
	}
	
	$npassword = password_hash($password, PASSWORD_DEFAULT);
	
	// Create SQL statement
	$hasSuperRoleColumn = rmt_db_column_exists($link, 'tblusers', 'is_superuser');
	$hasAdminRoleColumn = rmt_db_column_exists($link, 'tblusers', 'is_admin');

	$insertColumns = "firstname, lastname, email, password, atype, manager_id, team, status";
	$placeholders = '?, ?, ?, ?, ?, ?, ?, ?';
	$types = 'ssssiisi';
	$params = [$firstname, $lastname, $email, $npassword, $accounttype, $managerId, $teamstring, $status];
	if ($hasSuperRoleColumn) {
		$insertColumns .= ', is_superuser';
		$placeholders .= ', ?';
		$types .= 'i';
		$params[] = $isSuperuserRole;
	}
	if ($hasAdminRoleColumn) {
		$insertColumns .= ', is_admin';
		$placeholders .= ', ?';
		$types .= 'i';
		$params[] = $isAdminRole;
	}

	$sql = "INSERT INTO tblusers ($insertColumns) VALUES ($placeholders)";
	try {
		$statement = rmt_db_execute($link, $sql, $types, $params);
		mysqli_stmt_close($statement);
	} catch (mysqli_sql_exception $e) {
		if ((int)$e->getCode() === 1062) {
			header("Location: " . app_path("/users.php?lang={$lang_code}&status=duplicate_email"));
			exit();
		}

		throw $e;
	}
	
	// Now redirect
	header("Location: " . app_path("/users.php?lang={$lang_code}&status=success"));
	exit();
}

// Translation keys
$translations = [
	'en' => [
		'modal_title' => 'Add new user',
		'first_name' => 'First name:',
		'last_name' => 'Last name:',
		'email' => 'Email:',
		'password' => 'Password:',
		'account_type' => 'Role:',
		'reports_to_manager' => 'Reports to manager',
		'reports_to_manager_hint' => 'The employee reports to the manager assigned to their team. The team lead remains the fallback when this is not selected.',
		'teams' => 'Team(s):',
		'required' => '(required)',
		'add_button' => 'Add',
		'add_in_progress_label' => 'Adding...',
		'add_in_progress_status' => 'Adding user, please wait...',
		'account_sort_field' => 'nameen',
		'team_sort_field' => 'nameen',
		'team_none_hint' => 'No team is assigned for Admin, Super Admin, and External accounts.',
		'team_single_hint' => 'Employee can have zero or one team. Team Lead and Manager can have multiple teams.',
		'extra_roles' => 'Extra permissions:',
		'extra_superuser' => 'Super Admin privileges',
		'extra_admin' => 'Admin privileges',
		'extra_roles_hint' => 'Only a Super Admin can assign these privileges. Super Admin overrides Admin.'
	],
	'fr' => [
		'modal_title' => 'Ajouter un nouvel utilisateur',
		'first_name' => 'Prénom:',
		'last_name' => 'Nom:',
		'email' => 'Courriel:',
		'password' => 'Mot de passe:',
		'account_type' => 'Role:',
		'reports_to_manager' => 'Relève du gestionnaire',
		'reports_to_manager_hint' => 'L’employé relève du gestionnaire affecté à son équipe. Le chef d’équipe demeure la personne par défaut si cette option n’est pas sélectionnée.',
		'teams' => 'Équipe(s):',
		'required' => '(requis)',
		'add_button' => 'Ajouter',
		'add_in_progress_label' => 'Ajout...',
		'add_in_progress_status' => 'Ajout de l\'utilisateur, veuillez patienter...',
		'account_sort_field' => 'namefr',
		'team_sort_field' => 'namefr',
		'team_none_hint' => 'Aucune équipe n\'est assignée aux comptes Administrateur, Super administrateur et Externe.',
		'team_single_hint' => 'Un Employé peut avoir zero ou une équipe. Un Chef d\'équipe et un Gestionnaire peuvent avoir plusieurs équipes.',
		'extra_roles' => 'Permissions supplémentaires :',
		'extra_superuser' => 'Privilèges de Super administrateur',
		'extra_admin' => 'Privilèges d\'administrateur',
		'extra_roles_hint' => 'Seul un Super administrateur peut attribuer ces privileges. Super administrateur remplace administrateur.'
	]
];

$t = $translations[$lang_code];
?>
<section id="filter-id" class="modal-dialog modal-content overlay-def">
	<header class="modal-header">
		<h2 class="modal-title"><?= htmlspecialchars($t['modal_title']) ?></h2>
	</header>
	<div class="modal-body">
		<form method="post" action="<?= htmlspecialchars(app_path('')) ?>/includes/add-users.php" data-busy-label="<?= htmlspecialchars($t['add_in_progress_label']) ?>" data-busy-status="<?= htmlspecialchars($t['add_in_progress_status']) ?>">
		<input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
		<div class="form-group">
			<label for="firstname"><span class="field-name"><?= htmlspecialchars($t['first_name']) ?> <strong><?= htmlspecialchars($t['required']) ?></strong></span></label>
			<input type="text" class="form-control" id="firstname" name="firstname" value="" required>
		</div>
		<div class="form-group">
			<label for="lastname"><span class="field-name"><?= htmlspecialchars($t['last_name']) ?> <strong><?= htmlspecialchars($t['required']) ?></strong></span></label>
			<input type="text" class="form-control" id="lastname" name="lastname" value="" required>
		</div>
		<div class="form-group">
			<label for="email"><span class="field-name"><?= htmlspecialchars($t['email']) ?> <strong><?= htmlspecialchars($t['required']) ?></strong></span></label>
			<input type="email" class="form-control" id="email" name="email" value="" required>
		</div>
		<div class="form-group">
			<label for="password"><span class="field-name"><?= htmlspecialchars($t['password']) ?> <strong><?= htmlspecialchars($t['required']) ?></strong></span></label>
			<input type="password" class="form-control" id="password" name="password" value="" required>
		</div>
		<div class="form-group">
			<label for="accounttype"><span class="field-name"><?= htmlspecialchars($t['account_type']) ?> <strong><?= htmlspecialchars($t['required']) ?></strong></span></label>
			<select class="form-control" id="accounttype" name="accounttype" required>
				<?php 
				$sql2 = "SELECT * FROM tblaccounttype WHERE status='1' AND id BETWEEN 3 AND 6 ORDER BY {$t['account_sort_field']} ASC";
				$result2 = rmt_admin_query($link,$sql2);	
				while($row2 = rmt_result_fetch_array($result2)){
					$accountname = ($lang_code === 'fr') ? $row2['namefr'] : $row2['nameen'];
				?>
					<option value="<?= htmlspecialchars($row2['id']) ?>"><?= htmlspecialchars($accountname) ?></option>
				<?php
				}
				?>
			</select>
		</div>
		<div class="form-group">
			<fieldset class="gc-chckbxrdio">
				<legend><?= htmlspecialchars($t['extra_roles']) ?></legend>
				<p class="small"><?= htmlspecialchars($t['extra_roles_hint']) ?></p>
				<ul class="list-unstyled lst-spcd-2">
					<li class="checkbox">
						<input type="checkbox" name="is_superuser_role" value="1" id="is-superuser-role" />
						<label for="is-superuser-role"><?= htmlspecialchars($t['extra_superuser']) ?></label>
					</li>
					<li class="checkbox">
						<input type="checkbox" name="is_admin_role" value="1" id="is-admin-role" />
						<label for="is-admin-role"><?= htmlspecialchars($t['extra_admin']) ?></label>
					</li>
				</ul>
			</fieldset>
		</div>
		<div class="form-group">
			<fieldset class="gc-chckbxrdio">
				<legend><?= htmlspecialchars($t['teams']) ?></legend>
				<p class="small"><?= htmlspecialchars($t['team_none_hint']) ?><br><?= htmlspecialchars($t['team_single_hint']) ?></p>
				<ul class="list-unstyled lst-spcd-2">
				<?php
				$sql3 = "SELECT * FROM tblteams ORDER BY {$t['team_sort_field']} ASC";
				$result3 = rmt_admin_query($link,$sql3);	
				while($row3 = rmt_result_fetch_array($result3)){
					$teamname = ($lang_code === 'fr') ? $row3['namefr'] : $row3['nameen'];
				?>
					<li class="checkbox">
						<input type="checkbox" class="team-option" name="teams[]" value="<?= htmlspecialchars($row3['id']) ?>" id="team-<?= htmlspecialchars($row3['id']) ?>" />
						<label for="team-<?= htmlspecialchars($row3['id']) ?>"><?= htmlspecialchars($teamname) ?></label>
					</li>
				<?php
				}
				?>
				</ul>
			</fieldset>
		</div>
		<div class="form-group gc-chckbxrdio">
			<div class="checkbox">
				<input type="checkbox" id="reports-to-manager" name="reports_to_manager" value="1">
				<label for="reports-to-manager"><?= htmlspecialchars($t['reports_to_manager']) ?></label>
			</div>
			<p class="small"><?= htmlspecialchars($t['reports_to_manager_hint']) ?></p>
		</div>
		<div class="form-group form-buttons">
			<button type="submit" class="btn btn-default"><?= htmlspecialchars($t['add_button']) ?></button>
			<button type="button" class="btn btn-default popup-modal-dismiss"><?= $lang_code === 'fr' ? 'Annuler' : 'Cancel' ?></button>
		</div>
		<div class="form-group">
			<p class="small wb-inv" data-add-user-status role="status" aria-live="polite" aria-atomic="true"></p>
		</div>
		<script src="<?= htmlspecialchars(app_path('')) ?>/public/js/user-teams.js"></script>
		</form>
	</div>
</section>
<?php
// Close connection
mysqli_close($link);
?>
