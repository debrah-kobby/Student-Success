<?php
/**
 * test_stage3_security.php
 * Automated verification of Stage 3 security requirements
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';

echo "=== STAGE 3 SECURITY TEST SUITE ===" . PHP_EOL . PHP_EOL;

// 1. Verify Demo Accounts exist and use password_hash()
echo "1. Testing Demo Accounts Password Hashing:" . PHP_EOL;
$users = get_all_users();
foreach ($users as $u) {
    if ($u['id'] <= 3) {
        $isHashed = password_get_info($u['password_hash'])['algo'] !== 0;
        echo " - [{$u['role']}] '{$u['username']}': hash check = " . ($isHashed ? "PASS (Valid bcrypt/algo hash)" : "FAIL") . PHP_EOL;
    }
}

// 2. Test Login Authentication with password_verify() for all 3 demo accounts
echo PHP_EOL . "2. Testing Authentication via password_verify() for 3 Demo Accounts:" . PHP_EOL;
$studentAuth = authenticate_user('student', 'password123');
echo " - Student login ('student', 'password123'): " . ($studentAuth && $studentAuth['role'] === 'student' ? "PASS" : "FAIL") . PHP_EOL;

$lecturerAuth = authenticate_user('lecturer@upsa.edu.gh', 'password123');
echo " - Lecturer login ('lecturer@upsa.edu.gh', 'password123'): " . ($lecturerAuth && $lecturerAuth['role'] === 'lecturer' ? "PASS" : "FAIL") . PHP_EOL;

$adminAuth = authenticate_user('admin', 'password123');
echo " - Admin login ('admin', 'password123'): " . ($adminAuth && $adminAuth['role'] === 'admin' ? "PASS" : "FAIL") . PHP_EOL;

// 3. Test Invalid Password
$badAuth = authenticate_user('student', 'wrongpassword');
echo " - Bad password rejection ('student', 'wrongpassword'): " . ($badAuth === null ? "PASS (Rejected)" : "FAIL") . PHP_EOL;

// 4. Test Student Registration with password_hash() and raw storage
echo PHP_EOL . "3. Testing Student Registration with password_hash():" . PHP_EOL;
$testStudentData = [
    'name' => 'Abena Mansa & Co.',
    'student_id' => '10887766',
    'username' => 'abena',
    'email' => 'abena@upsa.edu.gh',
    'password' => 'securePass2026' // >= 8 chars
];
register_student_session($testStudentData);

// Check that the registered student is in session and password is NOT plain text
$registered = $_SESSION['registered_users'][0] ?? null;
if ($registered) {
    $hasPlainPassword = isset($registered['password']);
    $hasHash = isset($registered['password_hash']);
    $isBcrypt = password_get_info($registered['password_hash'])['algo'] !== 0;
    $rawNameStored = $registered['name'] === 'Abena Mansa & Co.'; // raw, not &amp;

    echo " - Plain text password absent: " . (!$hasPlainPassword ? "PASS" : "FAIL") . PHP_EOL;
    echo " - Secure password_hash present: " . ($hasHash && $isBcrypt ? "PASS" : "FAIL") . PHP_EOL;
    echo " - Stored raw value (not double escaped): " . ($rawNameStored ? "PASS" : "FAIL") . PHP_EOL;
} else {
    echo " - Registration failed: FAIL" . PHP_EOL;
}

// 5. Test Login with Newly Registered Student
echo PHP_EOL . "4. Testing Login with Newly Registered Student:" . PHP_EOL;
$newStudentAuth = authenticate_user('abena', 'securePass2026');
echo " - Login by username ('abena', 'securePass2026'): " . ($newStudentAuth && $newStudentAuth['name'] === 'Abena Mansa & Co.' ? "PASS" : "FAIL") . PHP_EOL;

$newStudentAuthEmail = authenticate_user('abena@upsa.edu.gh', 'securePass2026');
echo " - Login by email ('abena@upsa.edu.gh', 'securePass2026'): " . ($newStudentAuthEmail ? "PASS" : "FAIL") . PHP_EOL;

$newStudentWrongPass = authenticate_user('abena', 'wrongPass');
echo " - Wrong password rejection for new student: " . ($newStudentWrongPass === null ? "PASS" : "FAIL") . PHP_EOL;

// 6. Test Session Login and Logout
echo PHP_EOL . "5. Testing Session Login and Logout:" . PHP_EOL;
$_SESSION['user'] = $newStudentAuth;
$_SESSION['logged_in'] = true;
echo " - is_logged_in() before logout: " . (is_logged_in() ? "PASS" : "FAIL") . PHP_EOL;

logout_user();
echo " - is_logged_in() after logout: " . (!is_logged_in() ? "PASS" : "FAIL") . PHP_EOL;
echo " - get_current_user_data() after logout: " . (get_current_user_data() === null ? "PASS" : "FAIL") . PHP_EOL;

echo PHP_EOL . "=== ALL TESTS COMPLETED ===" . PHP_EOL;
?>
