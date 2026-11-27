<?php
/**
 * register.php
 * 
 * Student Registration Page
 * --------------------------
 * University of Professional Studies, Accra (UPSA)
 * 
 * In this stage (Stage 3):
 * - Only Students are permitted to self-register.
 * - Lecturer and Administrator accounts are provisioned via administrative channels.
 * - Student registrations are temporarily saved into the PHP session for testing.
 * - Once PostgreSQL is connected in Stage 11, this same form will insert records
 *   into our PostgreSQL "users" table.
 */

// Step 1: Load configurations and authentication helper
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';

// If a user is already logged in, redirect them to login page to view their session
if (is_logged_in()) {
    header("Location: " . BASE_URL . "/login.php");
    exit;
}

// Initialize variables for form state and error messages
$errors = [];
$successMessage = "";

// Form input placeholders (used to retain values if validation fails)
$formData = [
    'name' => '',
    'student_id' => '',
    'email' => '',
    'username' => ''
];

// Step 2: Handle Form Submission (POST method)
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    // Collect and sanitize user inputs
    $formData['name'] = trim($_POST['full_name'] ?? '');
    $formData['student_id'] = trim($_POST['student_id'] ?? '');
    $formData['email'] = trim($_POST['email'] ?? '');
    $formData['username'] = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    // Validation 1: Check that all required fields are filled
    if (empty($formData['name'])) {
        $errors[] = "Full Name is required.";
    }

    if (empty($formData['student_id'])) {
        $errors[] = "Student ID is required.";
    }

    if (empty($formData['email'])) {
        $errors[] = "Email address is required.";
    } elseif (!filter_var($formData['email'], FILTER_VALIDATE_EMAIL)) {
        // Validation 2: Ensure valid email format
        $errors[] = "Please provide a valid email address (e.g., student@upsa.edu.gh).";
    }

    if (empty($formData['username'])) {
        $errors[] = "Username is required.";
    } elseif (strlen($formData['username']) < 3) {
        $errors[] = "Username must be at least 3 characters long.";
    }

    // Validation 3: Password security and confirmation check
    if (empty($password)) {
        $errors[] = "Password is required.";
    } elseif (strlen($password) < 8) {
        $errors[] = "Password must be at least 8 characters long for security.";
    }

    if ($password !== $confirmPassword) {
        $errors[] = "Password and Confirm Password do not match.";
    }

    // Validation 4: Check if username or email is already taken
    if (empty($errors)) {
        if (user_exists($formData['username'], $formData['email'])) {
            $errors[] = "An account with that username or email already exists.";
        }
    }

    // Step 3: If no validation errors, register the student
    if (empty($errors)) {
        // Prepare data package
        $newStudentData = [
            'name' => $formData['name'],
            'student_id' => $formData['student_id'],
            'email' => $formData['email'],
            'username' => $formData['username'],
            'password' => $password
        ];

        // Save into session store
        register_student_session($newStudentData);

        // Redirect to login page with a success flag
        header("Location: " . BASE_URL . "/login.php?registered=1");
        exit;
    }
}

// Step 4: Set page title and load reusable header
$pageTitle = "Student Registration";
require_once __DIR__ . '/includes/header.php';
?>

<div class="container auth-wrapper">
    <div class="auth-card">
        
        <!-- Header Banner within Form Card -->
        <div class="auth-header">
            <span class="auth-badge">Student Portal</span>
            <h1 class="auth-title">Create Student Account</h1>
            <p class="auth-subtitle">
                Register to track attendance, calculate your semester GPA, and access lecture study materials.
            </p>
        </div>

        <!-- Temporary Database Notice (Explains prototype status honestly) -->
        <div class="alert alert-info" role="note">
            <strong>&#9432; Prototype Notice:</strong>
            PostgreSQL will be connected in a later stage. Your registration is saved in the current PHP session so you can test logging in immediately.
        </div>

        <!-- Role Policy Notice: Explains why only students self-register -->
        <div class="alert alert-secondary" role="note">
            <strong>&#128188; Faculty &amp; Staff Notice:</strong>
            Self-registration is restricted to students. Lecturer and Administrator accounts are provisioned by the UPSA IT Directorate.
            <a href="<?php echo BASE_URL; ?>/login.php#demo-accounts" class="alert-link">Click here to view demo login accounts</a>.
        </div>

        <!-- Validation Error Messages -->
        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger" role="alert" aria-live="assertive">
                <h2 style="font-size: 1rem; margin-bottom: 6px;">Please correct the following errors:</h2>
                <ul class="error-list">
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <!-- Student Registration Form -->
        <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="POST" class="auth-form" novalidate>
            
            <!-- Full Name -->
            <div class="form-group">
                <label for="full_name" class="form-label">Full Name <span class="required" aria-hidden="true">*</span></label>
                <input 
                    type="text" 
                    id="full_name" 
                    name="full_name" 
                    class="form-control" 
                    placeholder="e.g. Kwame Mensah" 
                    value="<?php echo htmlspecialchars($formData['name']); ?>" 
                    required 
                    autocomplete="name"
                >
            </div>

            <!-- Student ID -->
            <div class="form-group">
                <label for="student_id" class="form-label">UPSA Student ID <span class="required" aria-hidden="true">*</span></label>
                <input 
                    type="text" 
                    id="student_id" 
                    name="student_id" 
                    class="form-control" 
                    placeholder="e.g. 10293847" 
                    value="<?php echo htmlspecialchars($formData['student_id']); ?>" 
                    required 
                    autocomplete="off"
                >
                <small class="form-hint">Your 8-digit university index number.</small>
            </div>

            <!-- Email Address -->
            <div class="form-group">
                <label for="email" class="form-label">University / Personal Email <span class="required" aria-hidden="true">*</span></label>
                <input 
                    type="email" 
                    id="email" 
                    name="email" 
                    class="form-control" 
                    placeholder="e.g. kmensah@upsa.edu.gh" 
                    value="<?php echo htmlspecialchars($formData['email']); ?>" 
                    required 
                    autocomplete="email"
                >
            </div>

            <!-- Username -->
            <div class="form-group">
                <label for="username" class="form-label">Username <span class="required" aria-hidden="true">*</span></label>
                <input 
                    type="text" 
                    id="username" 
                    name="username" 
                    class="form-control" 
                    placeholder="e.g. kmensah" 
                    value="<?php echo htmlspecialchars($formData['username']); ?>" 
                    required 
                    autocomplete="username"
                >
                <small class="form-hint">At least 3 characters. You can use this to log in.</small>
            </div>

            <!-- Password -->
            <div class="form-group">
                <label for="password" class="form-label">Password <span class="required" aria-hidden="true">*</span></label>
                <div class="password-wrapper">
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        class="form-control" 
                        placeholder="Create a secure password" 
                        required 
                        autocomplete="new-password"
                    >
                    <button type="button" class="btn-toggle-password" onclick="togglePasswordVisibility('password', this)" aria-label="Toggle password visibility">
                        Show
                    </button>
                </div>
                <small class="form-hint">Must be at least 8 characters long.</small>
            </div>

            <!-- Confirm Password -->
            <div class="form-group">
                <label for="confirm_password" class="form-label">Confirm Password <span class="required" aria-hidden="true">*</span></label>
                <div class="password-wrapper">
                    <input 
                        type="password" 
                        id="confirm_password" 
                        name="confirm_password" 
                        class="form-control" 
                        placeholder="Retype your password" 
                        required 
                        autocomplete="new-password"
                    >
                    <button type="button" class="btn-toggle-password" onclick="togglePasswordVisibility('confirm_password', this)" aria-label="Toggle confirm password visibility">
                        Show
                    </button>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="form-actions">
                <button type="submit" class="btn btn-accent btn-lg btn-block">Complete Registration</button>
            </div>

        </form>

        <!-- Footer Link to Login -->
        <div class="auth-card-footer">
            <p>Already have an account? <a href="<?php echo BASE_URL; ?>/login.php" class="auth-link">Login here &rarr;</a></p>
        </div>

    </div>
</div>

<?php
// Step 5: Include reusable footer
require_once __DIR__ . '/includes/footer.php';
?>
