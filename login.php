<?php
/**
 * login.php
 * 
 * Multi-Role Login Page
 * ---------------------
 * University of Professional Studies, Accra (UPSA)
 * 
 * Supports:
 * 1. Students
 * 2. Lecturers
 * 3. Administrators
 * 
 * In this stage (Stage 3):
 * - Authenticates against preconfigured demonstration accounts and any students
 *   registered during the current session via includes/auth.php.
 * - Displays active session details if the user is currently logged in.
 * - Shows an honest prototype note explaining that PostgreSQL will be integrated in a later stage.
 */

// Step 1: Load configurations and authentication helper
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';

// Initialize state variables
$errorMessage = "";
$successMessage = "";
$usernameOrEmail = "";

// Check for redirect notification flags (e.g. registered=1, logout=1, error=unauthorized)
if (isset($_GET['registered']) && $_GET['registered'] == '1') {
    $successMessage = "Your student account was created successfully! Please sign in below.";
} elseif (isset($_GET['logout']) && $_GET['logout'] == '1') {
    $successMessage = "You have been logged out safely.";
} elseif (isset($_GET['error']) && $_GET['error'] === 'unauthorized') {
    $errorMessage = "Access restricted: Please log in as a student to view the Student Dashboard.";
} elseif (isset($_GET['error']) && $_GET['error'] === 'unauthorized_lecturer') {
    $errorMessage = "Access restricted: Please log in with a lecturer account to view the Lecturer Dashboard.";
} elseif (isset($_GET['error']) && $_GET['error'] === 'unauthorized_admin') {
    $errorMessage = "Access restricted: Please log in with an administrator account to view the Administrator Dashboard.";
}

// Step 2: Handle Login Submission (POST method)
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $usernameOrEmail = trim($_POST['username_or_email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Validation 1: Required fields
    if (empty($usernameOrEmail) || empty($password)) {
        $errorMessage = "Please enter both your Username/Email and your Password.";
    } else {
        // Validation 2: Authenticate user using our modular helper
        $authenticatedUser = authenticate_user($usernameOrEmail, $password);

        if ($authenticatedUser) {
            // Save user info in session
            $_SESSION['user'] = [
                'id' => $authenticatedUser['id'],
                'name' => $authenticatedUser['name'],
                'username' => $authenticatedUser['username'],
                'email' => $authenticatedUser['email'],
                'role' => $authenticatedUser['role'],
                'student_id' => $authenticatedUser['student_id'] ?? null
            ];
            $_SESSION['logged_in'] = true;

            // Direct users to their respective dashboards based on role
            if ($authenticatedUser['role'] === 'student') {
                header("Location: " . BASE_URL . "/student/dashboard.php");
                exit;
            } elseif ($authenticatedUser['role'] === 'lecturer') {
                header("Location: " . BASE_URL . "/lecturer/dashboard.php");
                exit;
            } elseif ($authenticatedUser['role'] === 'admin') {
                header("Location: " . BASE_URL . "/admin/dashboard.php");
                exit;
            }

            $successMessage = "Welcome back, " . htmlspecialchars($authenticatedUser['name']) . "! You are logged in.";
        } else {
            $errorMessage = "Invalid credentials. Please verify your username/email and password.";
        }
    }
}

// Check if user is currently logged in
$currentUser = get_current_user_data();

// Step 3: Set page title and load header
$pageTitle = "Login to Portal";
require_once __DIR__ . '/includes/header.php';
?>

<div class="container auth-wrapper">
    <div class="auth-card">
        
        <!-- Header Banner -->
        <div class="auth-header">
            <span class="auth-badge">Campus Portal</span>
            <h1 class="auth-title">Sign In</h1>
            <p class="auth-subtitle">
                Access your Student, Lecturer, or Administrator academic workspace.
            </p>
        </div>

        <!-- Prototype Notice (Explains temporary mock state) -->
        <div class="alert alert-info" role="note">
            <strong>&#9432; Prototype Notice:</strong>
            PostgreSQL will be connected in a later stage. Authentication currently checks our structured demo accounts and session-registered students.
        </div>

        <!-- Success Message -->
        <?php if (!empty($successMessage)): ?>
            <div class="alert alert-success" role="alert" aria-live="polite">
                &#10004; <?php echo htmlspecialchars($successMessage); ?>
            </div>
        <?php endif; ?>

        <!-- Error Message -->
        <?php if (!empty($errorMessage)): ?>
            <div class="alert alert-danger" role="alert" aria-live="assertive">
                &#9888; <?php echo htmlspecialchars($errorMessage); ?>
            </div>
        <?php endif; ?>

        <?php if ($currentUser): ?>
            <!-- ------------------------------------------------------------------
                 ACTIVE LOGGED-IN SESSION VIEW
                 Shows who is currently authenticated in the PHP session.
                 ------------------------------------------------------------------ -->
            <div class="logged-in-box" aria-labelledby="session-title">
                <div class="logged-in-header">
                    <span class="session-indicator" aria-hidden="true">&#9679;</span>
                    <h2 id="session-title" style="font-size: 1.2rem; color: var(--color-primary); margin: 0;">
                        Active Session Detected
                    </h2>
                </div>

                <div class="user-profile-summary">
                    <div class="profile-row">
                        <span class="profile-label">Name:</span>
                        <strong class="profile-value"><?php echo htmlspecialchars($currentUser['name']); ?></strong>
                    </div>
                    <div class="profile-row">
                        <span class="profile-label">User Role:</span>
                        <span class="badge badge-role badge-<?php echo htmlspecialchars($currentUser['role']); ?>">
                            <?php echo ucfirst(htmlspecialchars($currentUser['role'])); ?>
                        </span>
                    </div>
                    <div class="profile-row">
                        <span class="profile-label">Username:</span>
                        <span class="profile-value"><?php echo htmlspecialchars($currentUser['username']); ?></span>
                    </div>
                    <div class="profile-row">
                        <span class="profile-label">Email:</span>
                        <span class="profile-value"><?php echo htmlspecialchars($currentUser['email']); ?></span>
                    </div>
                    <?php if (!empty($currentUser['student_id'])): ?>
                        <div class="profile-row">
                            <span class="profile-label">Student ID:</span>
                            <span class="profile-value"><?php echo htmlspecialchars($currentUser['student_id']); ?></span>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="session-actions" style="margin-top: 20px; display: flex; gap: 10px; flex-wrap: wrap;">
                    <?php if (($currentUser['role'] ?? '') === 'student'): ?>
                        <a href="<?php echo BASE_URL; ?>/student/dashboard.php" class="btn btn-accent">
                            Go to Student Dashboard &rarr;
                        </a>
                    <?php elseif (($currentUser['role'] ?? '') === 'lecturer'): ?>
                        <a href="<?php echo BASE_URL; ?>/lecturer/dashboard.php" class="btn btn-accent">
                            Go to Lecturer Dashboard &rarr;
                        </a>
                    <?php elseif (($currentUser['role'] ?? '') === 'admin'): ?>
                        <a href="<?php echo BASE_URL; ?>/admin/dashboard.php" class="btn btn-accent">
                            Go to Administrator Dashboard &rarr;
                        </a>
                    <?php endif; ?>
                    <a href="<?php echo BASE_URL; ?>/logout.php" class="btn btn-outline" style="border-color: var(--color-danger); color: var(--color-danger);">
                        Log Out of Session
                    </a>
                    <a href="<?php echo BASE_URL; ?>/index.php" class="btn btn-primary">
                        Return to Homepage &rarr;
                    </a>
                </div>

                <p class="form-hint" style="margin-top: 15px;">
                    <em>Note: Logging in automatically directs you to your dedicated role workspace.</em>
                </p>
            </div>

        <?php else: ?>
            <!-- ------------------------------------------------------------------
                 STANDARD LOGIN FORM (Displayed when not logged in)
                 ------------------------------------------------------------------ -->
            <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="POST" class="auth-form" novalidate>
                
                <!-- Username or Email -->
                <div class="form-group">
                    <label for="username_or_email" class="form-label">Username or Email <span class="required" aria-hidden="true">*</span></label>
                    <input 
                        type="text" 
                        id="username_or_email" 
                        name="username_or_email" 
                        class="form-control" 
                        placeholder="e.g. student or student@upsa.edu.gh" 
                        value="<?php echo htmlspecialchars($usernameOrEmail); ?>" 
                        required 
                        autocomplete="username"
                    >
                </div>

                <!-- Password -->
                <div class="form-group">
                    <label for="login_password" class="form-label">Password <span class="required" aria-hidden="true">*</span></label>
                    <div class="password-wrapper">
                        <input 
                            type="password" 
                            id="login_password" 
                            name="password" 
                            class="form-control" 
                            placeholder="Enter your password" 
                            required 
                            autocomplete="current-password"
                        >
                        <button type="button" class="btn-toggle-password" onclick="togglePasswordVisibility('login_password', this)" aria-label="Toggle password visibility">
                            Show
                        </button>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="form-actions">
                    <button type="submit" class="btn btn-accent btn-lg btn-block">Sign In</button>
                </div>

            </form>

            <!-- Link to Registration -->
            <div class="auth-card-footer">
                <p>New UPSA student? <a href="<?php echo BASE_URL; ?>/register.php" class="auth-link">Create an account here &rarr;</a></p>
            </div>

        <?php endif; ?>

        <!-- ------------------------------------------------------------------
             TEMPORARY DEMONSTRATION TEST ACCOUNTS PANEL
             Clearly identified as temporary demonstration accounts for evaluation.
             ------------------------------------------------------------------ -->
        <aside class="demo-accounts-box" id="demo-accounts" aria-labelledby="demo-title">
            <h2 id="demo-title" class="demo-title">&#128737; Temporary Demonstration Test Accounts</h2>
            <p class="demo-desc">
                These are temporary test accounts configured with <code>password_hash()</code> for testing the prototype prior to database setup:
            </p>

            <div class="demo-table-wrapper">
                <table class="demo-table">
                    <thead>
                        <tr>
                            <th>Role</th>
                            <th>Username</th>
                            <th>Password</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><span class="badge badge-role badge-student">Student</span></td>
                            <td><code>student</code></td>
                            <td><code>password123</code></td>
                        </tr>
                        <tr>
                            <td><span class="badge badge-role badge-lecturer">Lecturer</span></td>
                            <td><code>lecturer</code></td>
                            <td><code>password123</code></td>
                        </tr>
                        <tr>
                            <td><span class="badge badge-role badge-admin">Administrator</span></td>
                            <td><code>admin</code></td>
                            <td><code>password123</code></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <small class="form-hint" style="display: block; margin-top: 10px;">
                You can also register a new student account at <a href="<?php echo BASE_URL; ?>/register.php">Register</a> and log in with it during your session.
            </small>
        </aside>

    </div>
</div>

<?php
// Step 4: Include footer
require_once __DIR__ . '/includes/footer.php';
?>
