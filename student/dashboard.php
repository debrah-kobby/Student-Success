<?php
/**
 * student/dashboard.php
 * 
 * Student Dashboard - Student Success Hub
 * -----------------------------------------
 * University of Professional Studies, Accra (UPSA)
 * 
 * Stage 4:
 * - Restricted: Only logged-in students can access this page.
 * - Displays student personal and academic profile details.
 * - Displays 3 module summary cards (Attendance, GPA, Study Centre)
 *   with honest "Not available yet" placeholders.
 * - Includes quick navigation links and a logout option.
 */

// Step 1: Load configurations and authentication helper
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';

// Step 2: Access Control Check
// If the user is not logged in, redirect them immediately to login.php
if (!is_logged_in()) {
    header("Location: " . BASE_URL . "/login.php?error=unauthorized");
    exit;
}

// Retrieve the currently authenticated user's session data
$currentUser = get_current_user_data();

// Role Check: Verify that the logged-in user is indeed a student
if (($currentUser['role'] ?? '') !== 'student') {
    // If a lecturer or admin accidentally visits this URL, send them to login/home
    header("Location: " . BASE_URL . "/login.php");
    exit;
}

// Step 3: Set page title and load header
$pageTitle = "Student Dashboard";
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container dashboard-container">

    <!-- 1. Breadcrumb / Status Banner -->
    <div class="dashboard-breadcrumb">
        <span class="institution-pill"><?php echo INSTITUTION_NAME; ?></span>
        <span class="breadcrumb-separator">&rsaquo;</span>
        <span class="current-crumb">Student Portal</span>
    </div>

    <!-- 2. Welcome Banner Header -->
    <header class="dashboard-welcome-card" aria-labelledby="welcome-heading">
        <div class="welcome-text-col">
            <span class="badge badge-student" style="margin-bottom: 8px;">Active Student Account</span>
            <h1 id="welcome-heading" class="dashboard-welcome-title">
                Welcome back, <?php echo htmlspecialchars($currentUser['name']); ?>!
            </h1>
            <p class="dashboard-welcome-sub">
                Here is your academic overview at the University of Professional Studies, Accra (UPSA).
            </p>
            <div class="welcome-meta-row">
                <span class="welcome-meta-item">
                    <strong>Student ID:</strong> <?php echo htmlspecialchars($currentUser['student_id'] ?? 'N/A'); ?>
                </span>
                <span class="welcome-meta-divider">&bull;</span>
                <span class="welcome-meta-item">
                    <strong>Email:</strong> <?php echo htmlspecialchars($currentUser['email']); ?>
                </span>
                <span class="welcome-meta-divider">&bull;</span>
                <span class="welcome-meta-item">
                    <strong>Username:</strong> <?php echo htmlspecialchars($currentUser['username']); ?>
                </span>
            </div>
        </div>

        <div class="welcome-action-col">
            <a href="<?php echo BASE_URL; ?>/logout.php" class="btn btn-outline-light" aria-label="Log out of your account">
                &#9211; Log Out
            </a>
        </div>
    </header>

    <!-- 3. Prototype Information Notice -->
    <div class="alert alert-info" role="note" style="margin-bottom: 30px;">
        <strong>&#9432; Stage 4 Prototype Status:</strong>
        This is your student workspace. The cards below represent the three core modules (Attendance, GPA, and Study Centre). 
        Actual values are marked as <em>"Not available yet"</em> until each module is built in its respective development stage.
    </div>

    <!-- 4. Quick Navigation Bar -->
    <nav class="dashboard-nav-bar" aria-label="Dashboard Quick Navigation">
        <span class="quick-nav-label">Quick Jump:</span>
        <div class="quick-nav-links">
            <a href="#attendance-card" class="quick-nav-pill">&#128203; Attendance</a>
            <a href="#gpa-card" class="quick-nav-pill">&#128424; GPA Calculator</a>
            <a href="#study-centre-card" class="quick-nav-pill">&#128218; Study Centre</a>
            <a href="#student-profile" class="quick-nav-pill">&#128100; My Profile</a>
        </div>
    </nav>

    <!-- 5. Three Module Summary Cards (Grid) -->
    <section class="dashboard-modules-section" aria-labelledby="modules-overview-heading">
        <h2 id="modules-overview-heading" class="section-heading" style="font-size: 1.4rem; color: var(--color-primary); margin-bottom: 20px;">
            Academic Modules Overview
        </h2>

        <div class="dashboard-grid">
            
            <!-- Summary Card 1: Smart Attendance Overview -->
            <article class="summary-card" id="attendance-card">
                <div class="summary-card-header">
                    <span class="summary-card-icon" aria-hidden="true">&#128203;</span>
                    <span class="badge badge-warning">Pending Stage 7</span>
                </div>
                <h3 class="summary-card-title">Attendance Overview</h3>
                <p class="summary-card-description">
                    Track your classroom attendance verified via lecturer sequential headcount and location checks.
                </p>

                <!-- Metric placeholder (Honest placeholder - no fake calculations) -->
                <div class="metric-box">
                    <span class="metric-label">Semester Attendance Rate:</span>
                    <span class="metric-value placeholder-text">Not available yet</span>
                </div>

                <ul class="summary-detail-list">
                    <li>
                        <span>Recorded Classes:</span>
                        <strong>Not available yet</strong>
                    </li>
                    <li>
                        <span>Physical Headcount Number:</span>
                        <strong>Not assigned</strong>
                    </li>
                    <li>
                        <span>Verification Status:</span>
                        <span class="badge badge-secondary">Awaiting Stage 7</span>
                    </li>
                </ul>

                <div class="summary-card-footer">
                    <a href="<?php echo BASE_URL; ?>/attendance/index.php" class="btn btn-outline btn-block">
                        Go to Attendance Tracker &rarr;
                    </a>
                </div>
            </article>

            <!-- Summary Card 2: GPA Overview -->
            <article class="summary-card" id="gpa-card">
                <div class="summary-card-header">
                    <span class="summary-card-icon" aria-hidden="true">&#128424;</span>
                    <span class="badge badge-warning">Pending Stage 8</span>
                </div>
                <h3 class="summary-card-title">GPA Overview</h3>
                <p class="summary-card-description">
                    Calculate your semester GPA and cumulative CGPA using the official UPSA grading system.
                </p>

                <!-- Metric placeholder (Honest placeholder - no fake calculations) -->
                <div class="metric-box">
                    <span class="metric-label">Cumulative GPA (CGPA):</span>
                    <span class="metric-value placeholder-text">Not calculated yet</span>
                </div>

                <ul class="summary-detail-list">
                    <li>
                        <span>Current Semester GPA:</span>
                        <strong>Not calculated yet</strong>
                    </li>
                    <li>
                        <span>Completed Credit Hours:</span>
                        <strong>Not available yet</strong>
                    </li>
                    <li>
                        <span>Grading System:</span>
                        <span class="badge badge-secondary">Official UPSA Scale</span>
                    </li>
                </ul>

                <div class="summary-card-footer">
                    <a href="<?php echo BASE_URL; ?>/gpa/index.php" class="btn btn-outline btn-block">
                        Open GPA Calculator &rarr;
                    </a>
                </div>
            </article>

            <!-- Summary Card 3: Smart Study Centre Overview -->
            <article class="summary-card" id="study-centre-card">
                <div class="summary-card-header">
                    <span class="summary-card-icon" aria-hidden="true">&#128218;</span>
                    <span class="badge badge-warning">Pending Stage 9</span>
                </div>
                <h3 class="summary-card-title">Study Centre</h3>
                <p class="summary-card-description">
                    Upload course slides (.pdf, .ppt, .pptx), access key summaries, and revise with flashcards.
                </p>

                <!-- Metric placeholder (Honest placeholder - no fake calculations) -->
                <div class="metric-box">
                    <span class="metric-label">Uploaded Course Materials:</span>
                    <span class="metric-value placeholder-text">0 files available</span>
                </div>

                <ul class="summary-detail-list">
                    <li>
                        <span>Registered Courses:</span>
                        <strong>Pending Stage 9</strong>
                    </li>
                    <li>
                        <span>Study Summaries:</span>
                        <strong>Pending Stage 9</strong>
                    </li>
                    <li>
                        <span>Practice Flashcards:</span>
                        <span class="badge badge-secondary">Awaiting Stage 9</span>
                    </li>
                </ul>

                <div class="summary-card-footer">
                    <a href="<?php echo BASE_URL; ?>/study-centre/index.php" class="btn btn-outline btn-block">
                        Enter Study Centre &rarr;
                    </a>
                </div>
            </article>

        </div>
    </section>

    <!-- 6. Student Profile Section -->
    <section class="student-profile-section" id="student-profile" aria-labelledby="profile-heading" style="margin-top: 40px;">
        <div class="card">
            <div class="profile-card-header">
                <div>
                    <span class="section-tag">Account Information</span>
                    <h2 id="profile-heading" style="font-size: 1.4rem; color: var(--color-primary); margin-top: 4px;">
                        Student Profile Details
                    </h2>
                </div>
                <span class="badge badge-student">&#10004; Verified Student</span>
            </div>

            <p style="color: var(--color-text-muted); font-size: 0.95rem; margin-bottom: 20px;">
                Below are the official student credentials associated with your current session.
            </p>

            <div class="profile-grid">
                <div class="profile-field">
                    <span class="field-label">Full Name</span>
                    <span class="field-value"><?php echo htmlspecialchars($currentUser['name']); ?></span>
                </div>

                <div class="profile-field">
                    <span class="field-label">Student Index / ID</span>
                    <span class="field-value"><code><?php echo htmlspecialchars($currentUser['student_id'] ?? 'Not assigned'); ?></code></span>
                </div>

                <div class="profile-field">
                    <span class="field-label">Institutional Email</span>
                    <span class="field-value"><?php echo htmlspecialchars($currentUser['email']); ?></span>
                </div>

                <div class="profile-field">
                    <span class="field-label">Portal Username</span>
                    <span class="field-value"><?php echo htmlspecialchars($currentUser['username']); ?></span>
                </div>

                <div class="profile-field">
                    <span class="field-label">Assigned Role</span>
                    <span class="field-value">Undergraduate Student</span>
                </div>

                <div class="profile-field">
                    <span class="field-label">University</span>
                    <span class="field-value"><?php echo INSTITUTION_NAME; ?></span>
                </div>
            </div>

            <div class="profile-actions" style="margin-top: 25px; padding-top: 20px; border-top: 1px solid var(--color-border); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
                <span style="font-size: 0.88rem; color: var(--color-text-muted);">
                    Need to switch accounts or end your session?
                </span>
                <a href="<?php echo BASE_URL; ?>/logout.php" class="btn btn-outline" style="border-color: var(--color-danger); color: var(--color-danger);">
                    Log Out of Student Hub
                </a>
            </div>
        </div>
    </section>

</div>

<?php
// Step 4: Include reusable footer
require_once __DIR__ . '/../includes/footer.php';
?>
