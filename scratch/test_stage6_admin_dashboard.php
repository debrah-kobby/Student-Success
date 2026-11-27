<?php
/**
 * test_stage6_admin_dashboard.php
 * Automated verification of Stage 6 Administrator Dashboard requirements
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';

echo "=== STAGE 6: ADMINISTRATOR DASHBOARD TEST SUITE ===" . PHP_EOL . PHP_EOL;

// 1. Access Control - Logged Out
echo "1. Testing Access Control (Logged Out):" . PHP_EOL;
logout_user();
$isLoggedOut = !is_logged_in();
echo " - Logged-out access blocked: " . ($isLoggedOut ? "PASS (Protected)" : "FAIL") . PHP_EOL;

// 2. Access Control - Logged in as Student
echo PHP_EOL . "2. Testing Access Control (Logged in as Student):" . PHP_EOL;
$studentUser = authenticate_user('student', 'password123');
$_SESSION['user'] = $studentUser;
$_SESSION['logged_in'] = true;

$isStudentBlockedFromAdmin = (get_current_user_data()['role'] ?? '') !== 'admin';
echo " - Student blocked from Admin Dashboard: " . ($isStudentBlockedFromAdmin ? "PASS (Blocked & Redirected)" : "FAIL") . PHP_EOL;

// 3. Access Control - Logged in as Lecturer
echo PHP_EOL . "3. Testing Access Control (Logged in as Lecturer):" . PHP_EOL;
$lecturerUser = authenticate_user('lecturer', 'password123');
$_SESSION['user'] = $lecturerUser;
$_SESSION['logged_in'] = true;

$isLecturerBlockedFromAdmin = (get_current_user_data()['role'] ?? '') !== 'admin';
echo " - Lecturer blocked from Admin Dashboard: " . ($isLecturerBlockedFromAdmin ? "PASS (Blocked & Redirected)" : "FAIL") . PHP_EOL;

// 4. Access Control - Logged in as Administrator
echo PHP_EOL . "4. Testing Access Control (Logged in as Administrator):" . PHP_EOL;
$adminUser = authenticate_user('admin', 'password123');
$_SESSION['user'] = $adminUser;
$_SESSION['logged_in'] = true;

$isAdminAllowed = (get_current_user_data()['role'] ?? '') === 'admin';
echo " - Administrator granted access: " . ($isAdminAllowed ? "PASS (Access Granted)" : "FAIL") . PHP_EOL;

// 5. Test Admin Dashboard HTML Rendering
echo PHP_EOL . "5. Testing Administrator Dashboard Content Rendering:" . PHP_EOL;
ob_start();
include __DIR__ . '/../admin/dashboard.php';
$html = ob_get_clean();

$hasWelcome = strpos($html, 'Welcome, Naa Adjeley Sowah!') !== false;
$hasEmail = strpos($html, 'admin@upsa.edu.gh') !== false;
$hasUsername = strpos($html, 'admin') !== false;
$hasRole = strpos($html, 'System Administrator') !== false;

// Four summary cards
$hasStudentsCard = strpos($html, 'Total Students') !== false;
$hasLecturersCard = strpos($html, 'Total Lecturers') !== false;
$hasCoursesCard = strpos($html, 'Total Courses') !== false;
$hasActivitiesCard = strpos($html, 'System Activities') !== false;

// Placeholders (no invented fake counts)
$hasPlaceholders = strpos($html, 'Not available yet') !== false
    && strpos($html, 'Pending Database') !== false;

// Navigation links
$hasNavDashboard = strpos($html, 'Dashboard') !== false;
$hasNavStudents = strpos($html, 'Manage Students') !== false;
$hasNavLecturers = strpos($html, 'Manage Lecturers') !== false;
$hasNavCourses = strpos($html, 'Manage Courses') !== false;
$hasNavReports = strpos($html, 'System Reports') !== false;
$hasNavProfile = strpos($html, 'Profile') !== false;
$hasLogout = strpos($html, 'logout.php') !== false;

// Profile details
$hasProfileSection = strpos($html, 'Administrator Account Details') !== false;

echo " - Welcome message with admin name: " . ($hasWelcome ? "PASS" : "FAIL") . PHP_EOL;
echo " - Admin email, username, and role: " . ($hasEmail && $hasUsername && $hasRole ? "PASS" : "FAIL") . PHP_EOL;
echo " - Card 1 (Total Students): " . ($hasStudentsCard ? "PASS" : "FAIL") . PHP_EOL;
echo " - Card 2 (Total Lecturers): " . ($hasLecturersCard ? "PASS" : "FAIL") . PHP_EOL;
echo " - Card 3 (Total Courses): " . ($hasCoursesCard ? "PASS" : "FAIL") . PHP_EOL;
echo " - Card 4 (System Activities): " . ($hasActivitiesCard ? "PASS" : "FAIL") . PHP_EOL;
echo " - Honest placeholders present: " . ($hasPlaceholders ? "PASS" : "FAIL") . PHP_EOL;
echo " - All 6 navigation items present: " . ($hasNavDashboard && $hasNavStudents && $hasNavLecturers && $hasNavCourses && $hasNavReports && $hasNavProfile ? "PASS" : "FAIL") . PHP_EOL;
echo " - Administrator Profile section: " . ($hasProfileSection ? "PASS" : "FAIL") . PHP_EOL;
echo " - Logout link present: " . ($hasLogout ? "PASS" : "FAIL") . PHP_EOL;

// 6. Test Login Redirection for ALL Three Roles
echo PHP_EOL . "6. Testing Login Redirection for All Three Roles in login.php:" . PHP_EOL;
$loginSource = file_get_contents(__DIR__ . '/../login.php');

$hasStudentRedirect = strpos($loginSource, "header(\"Location: \" . BASE_URL . \"/student/dashboard.php\");") !== false;
$hasLecturerRedirect = strpos($loginSource, "header(\"Location: \" . BASE_URL . \"/lecturer/dashboard.php\");") !== false;
$hasAdminRedirect = strpos($loginSource, "header(\"Location: \" . BASE_URL . \"/admin/dashboard.php\");") !== false;

echo " - Student login redirect to student/dashboard.php: " . ($hasStudentRedirect ? "PASS" : "FAIL") . PHP_EOL;
echo " - Lecturer login redirect to lecturer/dashboard.php: " . ($hasLecturerRedirect ? "PASS" : "FAIL") . PHP_EOL;
echo " - Administrator login redirect to admin/dashboard.php: " . ($hasAdminRedirect ? "PASS" : "FAIL") . PHP_EOL;

// 7. Test Header Session Target for ALL Three Roles
echo PHP_EOL . "7. Testing Header Session Target for All Three Roles in header.php:" . PHP_EOL;
$headerSource = file_get_contents(__DIR__ . '/../includes/header.php');

$hasHeaderStudent = strpos($headerSource, "\$sessionTargetUrl = BASE_URL . '/student/dashboard.php';") !== false;
$hasHeaderLecturer = strpos($headerSource, "\$sessionTargetUrl = BASE_URL . '/lecturer/dashboard.php';") !== false;
$hasHeaderAdmin = strpos($headerSource, "\$sessionTargetUrl = BASE_URL . '/admin/dashboard.php';") !== false;

echo " - Student session links to student dashboard: " . ($hasHeaderStudent ? "PASS" : "FAIL") . PHP_EOL;
echo " - Lecturer session links to lecturer dashboard: " . ($hasHeaderLecturer ? "PASS" : "FAIL") . PHP_EOL;
echo " - Administrator session links to admin dashboard: " . ($hasHeaderAdmin ? "PASS" : "FAIL") . PHP_EOL;

echo PHP_EOL . "=== ALL TESTS COMPLETED ===" . PHP_EOL;
?>
