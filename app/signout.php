<?php
require_once __DIR__ . '/includes/session_start.php';

// Language detection
$lang = isset($_GET['lang']) && $_GET['lang'] === 'fr' ? 'fr' : 'en';
		
unset($_SESSION["pid"]);
unset($_SESSION["firstname"]);
unset($_SESSION["email"]);
unset($_SESSION["atype"]);
unset($_SESSION["primary_atype"]);
unset($_SESSION["is_role_test_mode"]);
unset($_SESSION["is_superuser"]);
unset($_SESSION["is_admin"]);
unset($_SESSION['edit_section_status']);
unset($_SESSION['upload_error_message']);

header("location:signin.php?lang=$lang&loggedout=true"); 
exit();
