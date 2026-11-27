<?php
/**
 * logout.php
 * 
 * Safely Terminates the Current User Session
 * -------------------------------------------
 * University of Professional Studies, Accra (UPSA)
 */

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';

// Clear session variables
logout_user();

// Redirect to login page with logout confirmation notice
header("Location: " . BASE_URL . "/login.php?logout=1");
exit;
?>
