<?php
/**
 * Account Type Switcher Handler
 * 
 * Handles switching between account types for development testing.
 * Only available to superadmin users.
 * 
 * @package RMT
 * @since 2.1.0
 */

// Grab MySQL connection
require('../sql.php');
require_once('csrf.php');

// Verify user is logged in and has superuser permissions
if (!isset($_SESSION['pid']) || !rmt_is_superadmin_identity()) {
    // Not authorized - redirect
    header("Location: " . app_path("/openrequest.php?lang=") . ($_SESSION['lang'] ?? 'en'));
    exit();
}

// Get language
$lang_code = $_SESSION['lang'] ?? 'en';

if (!rmt_csrf_token_is_valid('account-type-switch', (string) ($_POST['csrf_token'] ?? ''))) {
    http_response_code(403);
    exit('Invalid request token.');
}

// Handle reset to superadmin's actual role
if (isset($_POST['reset_atype'])) {
    $_SESSION['atype'] = (int)($_SESSION['primary_atype'] ?? 3);
    $_SESSION['is_role_test_mode'] = 0;
    unset($_SESSION['test_team_ids']);
    unset($_SESSION['test_employee_id']);
    
    // Redirect back to settings page
    header("Location: " . app_path("/settings.php?lang={$lang_code}&status=success"));
    exit();
}

// Handle account type switch
if (isset($_POST['test_atype'])) {
    if (!rmt_can_test_account_types()) {
        http_response_code(403);
        exit('Account type testing is unavailable in this environment.');
    }

    $newAtype = mysqli_real_escape_string($link, $_POST['test_atype']);
    $testTeamId = mysqli_real_escape_string($link, $_POST['test_team_id'] ?? '');
    $testEmployeeId = mysqli_real_escape_string($link, $_POST['test_employee_id'] ?? '');
    
    // Verify this is a valid account type
    $result = mysqli_query($link, "SELECT id FROM tblaccounttype WHERE id = '{$newAtype}' AND status = 1");
    
    if (mysqli_num_rows($result) > 0) {
        // Valid account type - switch to it
        $_SESSION['atype'] = $newAtype;
             $_SESSION['is_role_test_mode'] = 1;

        if (in_array((int)$newAtype, [3, 4], true) && $testTeamId !== '' && ctype_digit($testTeamId)) {
			$teamCheck = mysqli_query($link, "SELECT id FROM tblteams WHERE id = '$testTeamId' AND status = 1 LIMIT 1");
            if ($teamCheck && mysqli_num_rows($teamCheck) > 0) {
                $_SESSION['test_team_ids'] = (string)$testTeamId;
            } else {
                unset($_SESSION['test_team_ids']);
            }
        } else {
            unset($_SESSION['test_team_ids']);
        }

        if ((int)$newAtype === 5 && $testEmployeeId !== '' && ctype_digit($testEmployeeId)) {
            $employeeCheck = mysqli_query($link, "SELECT id FROM tblusers WHERE id = '$testEmployeeId' AND status = 1 AND atype = 5 LIMIT 1");
            if ($employeeCheck && mysqli_num_rows($employeeCheck) > 0) {
                $_SESSION['test_employee_id'] = (string)$testEmployeeId;
            } else {
                unset($_SESSION['test_employee_id']);
            }
        } else {
            unset($_SESSION['test_employee_id']);
        }
    }
    
    // Redirect back to settings page
    header("Location: " . app_path("/settings.php?lang={$lang_code}&status=success"));
    exit();
}

// If no action specified, redirect to settings
header("Location: " . app_path("/settings.php?lang={$lang_code}"));
exit();
?>
