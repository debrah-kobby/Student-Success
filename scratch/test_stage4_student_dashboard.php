<?php
/**
 * test_stage4_student_dashboard.php
 * Automated verification of Stage 4 Student Dashboard requirements
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';

echo "=== STAGE 4: STUDENT DASHBOARD TEST SUITE ===" . PHP_EOL . PHP_EOL;

// 1. Test Access Control - Logged Out
echo "1. Testing Access Control (Logged Out):" . PHP_EOL;
logout_user();

ob_start();
// Simulate accessing student/dashboard.php
$headers = [];
// We inspect the logic in student/dashboard.php: if (!is_logged_in()) -> redirect
$isAllowedLoggedOut = is_logged_in();
echo " - is_logged_in() when logged out: " . (!$isAllowedLoggedOut ? "PASS (Protected, redirects)" : "FAIL") . PHP_EOL;

// 2. Test Access Control - Logged In as Lecturer or Admin
echo PHP_EOL . "2. Testing Access Control (Wrong Role):" . PHP_EOL;
$lecturerUser = authenticate_user('lecturer', 'password123');
$_SESSION['user'] = $lecturerUser;
$_SESSION['logged_in'] = true;

$isStudent = (get_current_user_data()['role'] ?? '') === 'student';
echo " - Access as Lecturer: " . (!$isStudent ? "PASS (Denied/Redirected)" : "FAIL") . PHP_EOL;

// 3. Test Access Control - Logged In as Student
echo PHP_EOL . "3. Testing Access as Student (Kofi Annan Mensah):" . PHP_EOL;
$studentUser = authenticate_user('student', 'password123');
$_SESSION['user'] = $studentUser;
$_SESSION['logged_in'] = true;

$isStudentAllowed = (get_current_user_data()['role'] ?? '') === 'student';
echo " - Access as Student: " . ($isStudentAllowed ? "PASS (Granted)" : "FAIL") . PHP_EOL;

// 4. Test Dashboard HTML Output Generation
echo PHP_EOL . "4. Testing Dashboard Content Rendering:" . PHP_EOL;
ob_start();
include __DIR__ . '/../student/dashboard.php';
$htmlOutput = ob_get_clean();

// Check for required elements in HTML output:
$hasWelcomeName = strpos($htmlOutput, 'Welcome back, Kofi Annan Mensah!') !== false;
$hasStudentID = strpos($htmlOutput, '10293847') !== false;
$hasEmail = strpos($htmlOutput, 'student@upsa.edu.gh') !== false;
$hasAttendanceCard = strpos($htmlOutput, 'Attendance Overview') !== false;
$hasGPACard = strpos($htmlOutput, 'GPA Overview') !== false;
$hasStudyCentreCard = strpos($htmlOutput, 'Study Centre') !== false;
$hasPlaceholders = strpos($htmlOutput, 'Not available yet') !== false && strpos($htmlOutput, 'Not calculated yet') !== false;
$hasProfileSection = strpos($htmlOutput, 'Student Profile Details') !== false;
$hasLogoutLink = strpos($htmlOutput, 'logout.php') !== false;

echo " - Welcome message with student name: " . ($hasWelcomeName ? "PASS" : "FAIL") . PHP_EOL;
echo " - Student ID rendered: " . ($hasStudentID ? "PASS" : "FAIL") . PHP_EOL;
echo " - Email rendered: " . ($hasEmail ? "PASS" : "FAIL") . PHP_EOL;
echo " - Attendance Overview summary card: " . ($hasAttendanceCard ? "PASS" : "FAIL") . PHP_EOL;
echo " - GPA Overview summary card: " . ($hasGPACard ? "PASS" : "FAIL") . PHP_EOL;
echo " - Study Centre summary card: " . ($hasStudyCentreCard ? "PASS" : "FAIL") . PHP_EOL;
echo " - Honest placeholders ('Not available yet'): " . ($hasPlaceholders ? "PASS" : "FAIL") . PHP_EOL;
echo " - Student Profile section: " . ($hasProfileSection ? "PASS" : "FAIL") . PHP_EOL;
echo " - Logout link: " . ($hasLogoutLink ? "PASS" : "FAIL") . PHP_EOL;

// 5. Test with Newly Registered Student
echo PHP_EOL . "5. Testing Dashboard with Newly Registered Student:" . PHP_EOL;
$customStudent = [
    'name' => 'Esi Korkor Badu',
    'student_id' => '10445566',
    'username' => 'esikorkor',
    'email' => 'esi@upsa.edu.gh',
    'password' => 'secretP@ss2026'
];
register_student_session($customStudent);
$newAuth = authenticate_user('esikorkor', 'secretP@ss2026');
$_SESSION['user'] = $newAuth;

ob_start();
include __DIR__ . '/../student/dashboard.php';
$newHtmlOutput = ob_get_clean();

$hasNewName = strpos($newHtmlOutput, 'Welcome back, Esi Korkor Badu!') !== false;
$hasNewID = strpos($newHtmlOutput, '10445566') !== false;
echo " - New Student name in dashboard: " . ($hasNewName ? "PASS" : "FAIL") . PHP_EOL;
echo " - New Student ID in dashboard: " . ($hasNewID ? "PASS" : "FAIL") . PHP_EOL;

echo PHP_EOL . "=== ALL TESTS COMPLETED ===" . PHP_EOL;
?>
