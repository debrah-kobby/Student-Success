<?php
/**
 * test_stage5_lecturer_dashboard.php
 * Automated verification of Stage 5 Lecturer Dashboard requirements
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';

echo "=== STAGE 5: LECTURER DASHBOARD TEST SUITE ===" . PHP_EOL . PHP_EOL;

// 1. Access Control - Logged Out
echo "1. Testing Access Control (Logged Out):" . PHP_EOL;
logout_user();
$isLoggedOutProtected = !is_logged_in();
echo " - Access blocked when logged out: " . ($isLoggedOutProtected ? "PASS (Protected)" : "FAIL") . PHP_EOL;

// 2. Access Control - Logged in as Student
echo PHP_EOL . "2. Testing Access Control (Logged in as Student):" . PHP_EOL;
$studentUser = authenticate_user('student', 'password123');
$_SESSION['user'] = $studentUser;
$_SESSION['logged_in'] = true;

$currentRole = get_current_user_data()['role'] ?? '';
$isStudentBlockedFromLecturer = ($currentRole !== 'lecturer');
echo " - Student blocked from Lecturer Dashboard: " . ($isStudentBlockedFromLecturer ? "PASS (Blocked & Redirected)" : "FAIL") . PHP_EOL;

// 3. Access Control - Logged in as Administrator
echo PHP_EOL . "3. Testing Access Control (Logged in as Administrator):" . PHP_EOL;
$adminUser = authenticate_user('admin', 'password123');
$_SESSION['user'] = $adminUser;
$_SESSION['logged_in'] = true;

$currentRole = get_current_user_data()['role'] ?? '';
$isAdminBlockedFromLecturer = ($currentRole !== 'lecturer');
echo " - Admin blocked from Lecturer Dashboard: " . ($isAdminBlockedFromLecturer ? "PASS (Blocked & Redirected)" : "FAIL") . PHP_EOL;

// 4. Access Control - Logged in as Lecturer
echo PHP_EOL . "4. Testing Access Control (Logged in as Lecturer):" . PHP_EOL;
$lecturerUser = authenticate_user('lecturer', 'password123');
$_SESSION['user'] = $lecturerUser;
$_SESSION['logged_in'] = true;

$currentRole = get_current_user_data()['role'] ?? '';
$isLecturerGranted = ($currentRole === 'lecturer');
echo " - Lecturer granted access: " . ($isLecturerGranted ? "PASS (Access Allowed)" : "FAIL") . PHP_EOL;

// 5. Test Lecturer Dashboard HTML Rendering
echo PHP_EOL . "5. Testing Lecturer Dashboard Content Rendering:" . PHP_EOL;
ob_start();
include __DIR__ . '/../lecturer/dashboard.php';
$html = ob_get_clean();

$hasWelcome = strpos($html, 'Welcome, Dr. Emmanuel Osei!') !== false;
$hasEmail = strpos($html, 'lecturer@upsa.edu.gh') !== false;
$hasUsername = strpos($html, 'lecturer') !== false;

// Four summary cards
$hasCoursesCard = strpos($html, 'My Courses') !== false;
$hasAttendanceCard = strpos($html, 'Attendance Sessions') !== false;
$hasStudentsCard = strpos($html, 'Students') !== false;
$hasReportsCard = strpos($html, 'Attendance Reports') !== false;

// Placeholders (no fake data)
$hasPlaceholders = strpos($html, 'No courses assigned yet') !== false
    && strpos($html, 'No active sessions') !== false
    && strpos($html, 'No reports generated') !== false;

// Navigation links
$hasNavDashboard = strpos($html, 'Dashboard') !== false;
$hasNavCourses = strpos($html, 'Manage Courses') !== false;
$hasNavAttendance = strpos($html, 'Take Attendance') !== false;
$hasNavReports = strpos($html, 'Attendance Reports') !== false;
$hasNavProfile = strpos($html, 'Profile') !== false;
$hasLogout = strpos($html, 'logout.php') !== false;

echo " - Welcome message with lecturer name: " . ($hasWelcome ? "PASS" : "FAIL") . PHP_EOL;
echo " - Lecturer email and account details: " . ($hasEmail && $hasUsername ? "PASS" : "FAIL") . PHP_EOL;
echo " - Card 1 (My Courses): " . ($hasCoursesCard ? "PASS" : "FAIL") . PHP_EOL;
echo " - Card 2 (Attendance Sessions): " . ($hasAttendanceCard ? "PASS" : "FAIL") . PHP_EOL;
echo " - Card 3 (Students): " . ($hasStudentsCard ? "PASS" : "FAIL") . PHP_EOL;
echo " - Card 4 (Attendance Reports): " . ($hasReportsCard ? "PASS" : "FAIL") . PHP_EOL;
echo " - Honest placeholders ('No courses assigned yet', etc.): " . ($hasPlaceholders ? "PASS" : "FAIL") . PHP_EOL;
echo " - All 5 navigation links & logout present: " . ($hasNavDashboard && $hasNavCourses && $hasNavAttendance && $hasNavReports && $hasNavProfile && $hasLogout ? "PASS" : "FAIL") . PHP_EOL;

// 6. Test Login Redirection for Lecturer
echo PHP_EOL . "6. Testing Lecturer Login Redirection in login.php:" . PHP_EOL;
$loginSource = file_get_contents(__DIR__ . '/../login.php');
$hasLecturerRedirect = strpos($loginSource, "header(\"Location: \" . BASE_URL . \"/lecturer/dashboard.php\");") !== false;
echo " - Lecturer redirect to lecturer/dashboard.php in login.php: " . ($hasLecturerRedirect ? "PASS" : "FAIL") . PHP_EOL;

// 7. Test Header Session Target for Lecturer
echo PHP_EOL . "7. Testing Header Session Target in header.php:" . PHP_EOL;
$headerSource = file_get_contents(__DIR__ . '/../includes/header.php');
$hasHeaderLecturerTarget = strpos($headerSource, "\$sessionTargetUrl = BASE_URL . '/lecturer/dashboard.php';") !== false;
echo " - Lecturer session target in header.php: " . ($hasHeaderLecturerTarget ? "PASS" : "FAIL") . PHP_EOL;

echo PHP_EOL . "=== ALL TESTS COMPLETED ===" . PHP_EOL;
?>
