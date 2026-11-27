<?php
/**
 * config.php
 * 
 * Application Configuration File
 * --------------------------------
 * This file is included at the beginning of our PHP pages.
 * It manages:
 * 1. PHP Sessions (to keep users logged in).
 * 2. Global website settings (website name, institution name, and base URL).
 */

// 1. Start a PHP session if one has not already been started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 2. Global website constants
define('SITE_NAME', 'Student Success Hub');
define('INSTITUTION_NAME', 'University of Professional Studies, Accra (UPSA)');
define('SITE_TAGLINE', 'Smart Attendance, GPA Calculator & Study Centre');

// 3. Base URL helper for links, CSS, and JavaScript
// When using PHP built-in server (e.g. localhost:8000), BASE_URL is empty ('')
// When running in XAMPP htdocs (e.g. localhost/G5_attend), BASE_URL is '/G5_attend'
if (isset($_SERVER['SCRIPT_NAME']) && strpos($_SERVER['SCRIPT_NAME'], '/G5_attend') === 0) {
    define('BASE_URL', '/G5_attend');
} else {
    define('BASE_URL', '');
}
?>
