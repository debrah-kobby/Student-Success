<?php
/**
 * lecturer/dashboard.php
 * 
 * Lecturer Dashboard - Student Success Hub
 * -----------------------------------------
 * University of Professional Studies, Accra (UPSA)
 * 
 * Stage 5:
 * - Restricted: Only logged-in lecturers can access this page.
 * - Displays lecturer account details and welcome message.
 * - Displays 4 summary cards:
 *   1. My Courses
 *   2. Attendance Sessions
 *   3. Students
 *   4. Attendance Reports
 * - Includes quick navigation links and a logout option.
 * - Displays honest placeholder text for features pending Stage 7.
 */

// Step 1: Load configurations and authentication helper
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';

// Step 2: Access Control Check
// Check 1: Ensure user is logged in
if (!is_logged_in()) {
    header("Location: " . BASE_URL . "/login.php?error=unauthorized_lecturer");
    exit;
}

// Retrieve currently authenticated user
$currentUser = get_current_user_data();

// Check 2: Verify user role is 'lecturer'
if (($currentUser['role'] ?? '') !== 'lecturer') {
    // If student, send to student dashboard; otherwise send to login
    if (($currentUser['role'] ?? '') === 'student') {
        header("Location: " . BASE_URL . "/student/dashboard.php");
    } else {
        header("Location: " . BASE_URL . "/login.php");
    }
    exit;
}

// Step 3: Set page title and load reusable header
$pageTitle = "Lecturer Dashboard";
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container dashboard-container">

    <!-- 1. Breadcrumb / Status Banner -->
    <div class="dashboard-breadcrumb">
        <span class="institution-pill"><?php echo INSTITUTION_NAME; ?></span>
        <span class="breadcrumb-separator">&rsaquo;</span>
        <span class="current-crumb">Lecturer Portal</span>
    </div>

    <!-- 2. Welcome Banner Header -->
    <header class="dashboard-welcome-card" aria-labelledby="welcome-heading">
        <div class="welcome-text-col">
            <span class="badge badge-lecturer" style="margin-bottom: 8px;">Faculty Account &bull; Lecturer</span>
            <h1 id="welcome-heading" class="dashboard-welcome-title">
                Welcome, <?php echo htmlspecialchars($currentUser['name']); ?>!
            </h1>
            <p class="dashboard-welcome-sub">
                Faculty Workspace &bull; University of Professional Studies, Accra (UPSA)
            </p>
            <div class="welcome-meta-row">
                <span class="welcome-meta-item">
                    <strong>Email:</strong> <?php echo htmlspecialchars($currentUser['email']); ?>
                </span>
                <span class="welcome-meta-divider">&bull;</span>
                <span class="welcome-meta-item">
                    <strong>Username:</strong> <?php echo htmlspecialchars($currentUser['username']); ?>
                </span>
                <span class="welcome-meta-divider">&bull;</span>
                <span class="welcome-meta-item">
                    <strong>Role:</strong> Lecturer / Faculty Member
                </span>
            </div>
        </div>

        <div class="welcome-action-col">
            <a href="<?php echo BASE_URL; ?>/logout.php" class="btn btn-outline-light" aria-label="Log out of lecturer account">
                &#9211; Log Out
            </a>
        </div>
    </header>

    <!-- 3. Prototype Information Notice -->
    <div class="alert alert-info" role="note" style="margin-bottom: 30px;">
        <strong>&#9432; Stage 5 Prototype Status:</strong>
        This is the Lecturer Dashboard. The cards below represent faculty features for course management, physical attendance sessions, student tracking, and CSV reports. 
        Actual values are marked as <em>"Not available yet"</em> until Module 1 (Smart Attendance Tracker) is built in Stage 7.
    </div>

    <!-- 4. Quick Navigation Bar -->
    <nav class="dashboard-nav-bar" aria-label="Lecturer Dashboard Navigation">
        <span class="quick-nav-label">Navigation:</span>
        <div class="quick-nav-links">
            <a href="<?php echo BASE_URL; ?>/lecturer/dashboard.php" class="quick-nav-pill active-pill">&#128188; Dashboard</a>
            <a href="#courses-card" class="quick-nav-pill">&#128218; Manage Courses</a>
            <a href="#attendance-card" class="quick-nav-pill">&#128203; Take Attendance</a>
            <a href="#reports-card" class="quick-nav-pill">&#128202; Attendance Reports</a>
            <a href="#lecturer-profile" class="quick-nav-pill">&#128100; Profile</a>
        </div>
    </nav>

    <!-- 5. Four Summary Cards Section -->
    <section class="dashboard-modules-section" aria-labelledby="lecturer-overview-heading">
        <h2 id="lecturer-overview-heading" class="section-heading" style="font-size: 1.4rem; color: var(--color-primary); margin-bottom: 20px;">
            Teaching &amp; Attendance Overview
        </h2>

        <div class="dashboard-grid-4">
            
            <!-- Summary Card 1: My Courses -->
            <article class="summary-card" id="courses-card">
                <div class="summary-card-header">
                    <span class="summary-card-icon" aria-hidden="true">&#128218;</span>
                    <span class="badge badge-warning">Pending Stage 7</span>
                </div>
                <h3 class="summary-card-title">My Courses</h3>
                <p class="summary-card-description">
                    Manage your assigned teaching courses, semester class schedules, and enrolled cohorts.
                </p>

                <!-- Metric placeholder (Honest placeholder - no fake calculations) -->
                <div class="metric-box">
                    <span class="metric-label">Assigned Courses:</span>
                    <span class="metric-value placeholder-text">No courses assigned yet</span>
                </div>

                <ul class="summary-detail-list">
                    <li>
                        <span>Active Semesters:</span>
                        <strong>Pending Stage 7</strong>
                    </li>
                    <li>
                        <span>Teaching Load:</span>
                        <strong>Not available yet</strong>
                    </li>
                    <li>
                        <span>Course Registration:</span>
                        <span class="badge badge-secondary">Awaiting Stage 7</span>
                    </li>
                </ul>

                <div class="summary-card-footer">
                    <a href="#courses-card" class="btn btn-outline btn-block">
                        Manage Courses &rarr;
                    </a>
                </div>
            </article>

            <!-- Summary Card 2: Attendance Sessions -->
            <article class="summary-card" id="attendance-card">
                <div class="summary-card-header">
                    <span class="summary-card-icon" aria-hidden="true">&#128203;</span>
                    <span class="badge badge-warning">Pending Stage 7</span>
                </div>
                <h3 class="summary-card-title">Attendance Sessions</h3>
                <p class="summary-card-description">
                    Launch live attendance sessions, assign sequential physical numbers, and verify check-ins.
                </p>

                <!-- Metric placeholder (Honest placeholder - no fake calculations) -->
                <div class="metric-box">
                    <span class="metric-label">Active Attendance Session:</span>
                    <span class="metric-value placeholder-text">No active sessions</span>
                </div>

                <ul class="summary-detail-list">
                    <li>
                        <span>Physical Headcount:</span>
                        <strong>Sequential (1, 2, 3...)</strong>
                    </li>
                    <li>
                        <span>Location Verification:</span>
                        <strong>50m Radius (GPS)</strong>
                    </li>
                    <li>
                        <span>Anti-Proxy Security:</span>
                        <span class="badge badge-secondary">Single-use Number</span>
                    </li>
                </ul>

                <div class="summary-card-footer">
                    <a href="<?php echo BASE_URL; ?>/attendance/index.php" class="btn btn-outline btn-block">
                        Take Attendance &rarr;
                    </a>
                </div>
            </article>

            <!-- Summary Card 3: Students -->
            <article class="summary-card" id="students-card">
                <div class="summary-card-header">
                    <span class="summary-card-icon" aria-hidden="true">&#128101;</span>
                    <span class="badge badge-warning">Pending Stage 7</span>
                </div>
                <h3 class="summary-card-title">Students</h3>
                <p class="summary-card-description">
                    View student attendance histories, individual check-in percentages, and attendance eligibility.
                </p>

                <!-- Metric placeholder (Honest placeholder - no fake calculations) -->
                <div class="metric-box">
                    <span class="metric-label">Enrolled Students:</span>
                    <span class="metric-value placeholder-text">Not available yet</span>
                </div>

                <ul class="summary-detail-list">
                    <li>
                        <span>Exam Eligibility:</span>
                        <strong>75% Attendance Rule</strong>
                    </li>
                    <li>
                        <span>Flagged Proxies:</span>
                        <strong>0 detected</strong>
                    </li>
                    <li>
                        <span>Student Verification:</span>
                        <span class="badge badge-secondary">Awaiting Stage 7</span>
                    </li>
                </ul>

                <div class="summary-card-footer">
                    <a href="#students-card" class="btn btn-outline btn-block">
                        View Student Lists &rarr;
                    </a>
                </div>
            </article>

            <!-- Summary Card 4: Attendance Reports -->
            <article class="summary-card" id="reports-card">
                <div class="summary-card-header">
                    <span class="summary-card-icon" aria-hidden="true">&#128202;</span>
                    <span class="badge badge-warning">Pending Stage 7</span>
                </div>
                <h3 class="summary-card-title">Attendance Reports</h3>
                <p class="summary-card-description">
                    Generate comprehensive attendance sheets and export verified classroom logs for faculty records.
                </p>

                <!-- Metric placeholder (Honest placeholder - no fake calculations) -->
                <div class="metric-box">
                    <span class="metric-label">Exportable Records:</span>
                    <span class="metric-value placeholder-text">No reports generated</span>
                </div>

                <ul class="summary-detail-list">
                    <li>
                        <span>Export Format:</span>
                        <strong>CSV Spreadsheet (.csv)</strong>
                    </li>
                    <li>
                        <span>Semester Summary:</span>
                        <strong>Not available yet</strong>
                    </li>
                    <li>
                        <span>Audit Trail:</span>
                        <span class="badge badge-secondary">Awaiting Stage 7</span>
                    </li>
                </ul>

                <div class="summary-card-footer">
                    <a href="#reports-card" class="btn btn-outline btn-block">
                        Attendance Reports &rarr;
                    </a>
                </div>
            </article>

        </div>
    </section>

    <!-- 6. Lecturer Profile Section -->
    <section class="lecturer-profile-section" id="lecturer-profile" aria-labelledby="profile-heading" style="margin-top: 40px;">
        <div class="card">
            <div class="profile-card-header">
                <div>
                    <span class="section-tag">Faculty Profile</span>
                    <h2 id="profile-heading" style="font-size: 1.4rem; color: var(--color-primary); margin-top: 4px;">
                        Lecturer Account Details
                    </h2>
                </div>
                <span class="badge badge-lecturer">&#10004; Verified Faculty Member</span>
            </div>

            <p style="color: var(--color-text-muted); font-size: 0.95rem; margin-bottom: 20px;">
                Below are the official faculty credentials associated with your active session.
            </p>

            <div class="profile-grid">
                <div class="profile-field">
                    <span class="field-label">Full Name</span>
                    <span class="field-value"><?php echo htmlspecialchars($currentUser['name']); ?></span>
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
                    <span class="field-value">Faculty Member &bull; Lecturer</span>
                </div>

                <div class="profile-field">
                    <span class="field-label">Institution</span>
                    <span class="field-value"><?php echo INSTITUTION_NAME; ?></span>
                </div>

                <div class="profile-field">
                    <span class="field-label">Account Status</span>
                    <span class="field-value"><strong style="color: var(--color-success);">&#9679; Active</strong></span>
                </div>
            </div>

            <div class="profile-actions" style="margin-top: 25px; padding-top: 20px; border-top: 1px solid var(--color-border); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
                <span style="font-size: 0.88rem; color: var(--color-text-muted);">
                    Need to switch accounts or end your session?
                </span>
                <a href="<?php echo BASE_URL; ?>/logout.php" class="btn btn-outline" style="border-color: var(--color-danger); color: var(--color-danger);">
                    Log Out of Lecturer Hub
                </a>
            </div>
        </div>
    </section>

</div>

<?php
// Step 4: Include reusable footer
require_once __DIR__ . '/../includes/footer.php';
?>
