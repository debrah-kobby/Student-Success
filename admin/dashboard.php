<?php
/**
 * admin/dashboard.php
 * 
 * Administrator Dashboard - Student Success Hub
 * -----------------------------------------------
 * University of Professional Studies, Accra (UPSA)
 * 
 * Stage 6:
 * - Restricted: Only logged-in administrators can access this page.
 * - Displays administrator account details and welcome message.
 * - Displays 4 summary cards:
 *   1. Total Students
 *   2. Total Lecturers
 *   3. Total Courses
 *   4. System Activities
 * - Includes quick navigation links and a logout option.
 * - Displays honest placeholder text for features pending database integration.
 */

// Step 1: Load configurations and authentication helper
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';

// Step 2: Access Control Check
// Check 1: Ensure user is logged in
if (!is_logged_in()) {
    header("Location: " . BASE_URL . "/login.php?error=unauthorized_admin");
    exit;
}

// Retrieve currently authenticated user
$currentUser = get_current_user_data();

// Check 2: Verify user role is strictly 'admin'
if (($currentUser['role'] ?? '') !== 'admin') {
    // If student, route to student dashboard; if lecturer, route to lecturer dashboard
    if (($currentUser['role'] ?? '') === 'student') {
        header("Location: " . BASE_URL . "/student/dashboard.php");
    } elseif (($currentUser['role'] ?? '') === 'lecturer') {
        header("Location: " . BASE_URL . "/lecturer/dashboard.php");
    } else {
        header("Location: " . BASE_URL . "/login.php");
    }
    exit;
}

// Step 3: Set page title and load reusable header
$pageTitle = "Administrator Dashboard";
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container dashboard-container">

    <!-- 1. Breadcrumb / Status Banner -->
    <div class="dashboard-breadcrumb">
        <span class="institution-pill"><?php echo INSTITUTION_NAME; ?></span>
        <span class="breadcrumb-separator">&rsaquo;</span>
        <span class="current-crumb">Administrator Portal</span>
    </div>

    <!-- 2. Welcome Banner Header -->
    <header class="dashboard-welcome-card" aria-labelledby="welcome-heading">
        <div class="welcome-text-col">
            <span class="badge badge-admin" style="margin-bottom: 8px;">System Administrator &bull; Access Level 1</span>
            <h1 id="welcome-heading" class="dashboard-welcome-title">
                Welcome, <?php echo htmlspecialchars($currentUser['name']); ?>!
            </h1>
            <p class="dashboard-welcome-sub">
                Central System Administration &bull; University of Professional Studies, Accra (UPSA)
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
                    <strong>Role:</strong> System Administrator
                </span>
            </div>
        </div>

        <div class="welcome-action-col">
            <a href="<?php echo BASE_URL; ?>/logout.php" class="btn btn-outline-light" aria-label="Log out of administrator account">
                &#9211; Log Out
            </a>
        </div>
    </header>

    <!-- 3. Prototype Information Notice -->
    <div class="alert alert-info" role="note" style="margin-bottom: 30px;">
        <strong>&#9432; Stage 6 Prototype Status:</strong>
        This is the Administrator Dashboard. The cards below represent institutional management features (Student Records, Faculty Management, Course Registry, and Audit Logs). 
        Actual values are marked as <em>"Not available yet"</em> until the PostgreSQL database is connected in Stage 11.
    </div>

    <!-- 4. Quick Navigation Bar -->
    <nav class="dashboard-nav-bar" aria-label="Administrator Dashboard Navigation">
        <span class="quick-nav-label">Navigation:</span>
        <div class="quick-nav-links">
            <a href="<?php echo BASE_URL; ?>/admin/dashboard.php" class="quick-nav-pill active-pill">&#128737; Dashboard</a>
            <a href="#students-card" class="quick-nav-pill">&#127891; Manage Students</a>
            <a href="#lecturers-card" class="quick-nav-pill">&#128188; Manage Lecturers</a>
            <a href="#courses-card" class="quick-nav-pill">&#128218; Manage Courses</a>
            <a href="#reports-card" class="quick-nav-pill">&#128202; System Reports</a>
            <a href="#admin-profile" class="quick-nav-pill">&#128100; Profile</a>
        </div>
    </nav>

    <!-- 5. Four Summary Cards Section -->
    <section class="dashboard-modules-section" aria-labelledby="admin-overview-heading">
        <h2 id="admin-overview-heading" class="section-heading" style="font-size: 1.4rem; color: var(--color-primary); margin-bottom: 20px;">
            System Administration Overview
        </h2>

        <div class="dashboard-grid-4">
            
            <!-- Summary Card 1: Total Students -->
            <article class="summary-card" id="students-card">
                <div class="summary-card-header">
                    <span class="summary-card-icon" aria-hidden="true">&#127891;</span>
                    <span class="badge badge-warning">Pending Database</span>
                </div>
                <h3 class="summary-card-title">Total Students</h3>
                <p class="summary-card-description">
                    Manage student user accounts, verify student index numbers, and oversee enrollment status.
                </p>

                <!-- Metric placeholder (Honest placeholder - no fake counts) -->
                <div class="metric-box">
                    <span class="metric-label">Enrolled Students:</span>
                    <span class="metric-value placeholder-text">Not available yet</span>
                </div>

                <ul class="summary-detail-list">
                    <li>
                        <span>Database Status:</span>
                        <strong>Pending Stage 11</strong>
                    </li>
                    <li>
                        <span>Session Registrations:</span>
                        <strong><?php echo isset($_SESSION['registered_users']) ? count($_SESSION['registered_users']) : 0; ?> prototype account(s)</strong>
                    </li>
                    <li>
                        <span>Student Verification:</span>
                        <span class="badge badge-secondary">Pending Database</span>
                    </li>
                </ul>

                <div class="summary-card-footer">
                    <a href="#students-card" class="btn btn-outline btn-block">
                        Manage Students &rarr;
                    </a>
                </div>
            </article>

            <!-- Summary Card 2: Total Lecturers -->
            <article class="summary-card" id="lecturers-card">
                <div class="summary-card-header">
                    <span class="summary-card-icon" aria-hidden="true">&#128188;</span>
                    <span class="badge badge-warning">Pending Database</span>
                </div>
                <h3 class="summary-card-title">Total Lecturers</h3>
                <p class="summary-card-description">
                    Provision faculty accounts, manage academic departments, and assign teaching authorizations.
                </p>

                <!-- Metric placeholder (Honest placeholder - no fake counts) -->
                <div class="metric-box">
                    <span class="metric-label">Active Faculty:</span>
                    <span class="metric-value placeholder-text">Not available yet</span>
                </div>

                <ul class="summary-detail-list">
                    <li>
                        <span>Account Provisioning:</span>
                        <strong>IT Admin Controlled</strong>
                    </li>
                    <li>
                        <span>Faculty Department:</span>
                        <strong>UPSA Academic Staff</strong>
                    </li>
                    <li>
                        <span>Database Records:</span>
                        <span class="badge badge-secondary">Pending Stage 11</span>
                    </li>
                </ul>

                <div class="summary-card-footer">
                    <a href="#lecturers-card" class="btn btn-outline btn-block">
                        Manage Lecturers &rarr;
                    </a>
                </div>
            </article>

            <!-- Summary Card 3: Total Courses -->
            <article class="summary-card" id="courses-card">
                <div class="summary-card-header">
                    <span class="summary-card-icon" aria-hidden="true">&#128218;</span>
                    <span class="badge badge-warning">Pending Database</span>
                </div>
                <h3 class="summary-card-title">Total Courses</h3>
                <p class="summary-card-description">
                    Configure institutional course catalog, official credit hour weightings, and faculty assignments.
                </p>

                <!-- Metric placeholder (Honest placeholder - no fake counts) -->
                <div class="metric-box">
                    <span class="metric-label">Registered Courses:</span>
                    <span class="metric-value placeholder-text">Not available yet</span>
                </div>

                <ul class="summary-detail-list">
                    <li>
                        <span>Grading System:</span>
                        <strong>Official UPSA Scale</strong>
                    </li>
                    <li>
                        <span>Credit Multipliers:</span>
                        <strong>1 to 6 Credit Hours</strong>
                    </li>
                    <li>
                        <span>Catalog Registry:</span>
                        <span class="badge badge-secondary">Pending Stage 11</span>
                    </li>
                </ul>

                <div class="summary-card-footer">
                    <a href="#courses-card" class="btn btn-outline btn-block">
                        Manage Courses &rarr;
                    </a>
                </div>
            </article>

            <!-- Summary Card 4: System Activities -->
            <article class="summary-card" id="reports-card">
                <div class="summary-card-header">
                    <span class="summary-card-icon" aria-hidden="true">&#128737;</span>
                    <span class="badge badge-warning">Pending Database</span>
                </div>
                <h3 class="summary-card-title">System Activities</h3>
                <p class="summary-card-description">
                    Monitor system authentication logs, active attendance sessions, and platform integrity checks.
                </p>

                <!-- Metric placeholder (Honest placeholder - no fake counts) -->
                <div class="metric-box">
                    <span class="metric-label">System Audit Status:</span>
                    <span class="metric-value placeholder-text">Not available yet</span>
                </div>

                <ul class="summary-detail-list">
                    <li>
                        <span>Password Protection:</span>
                        <strong>password_hash() Active</strong>
                    </li>
                    <li>
                        <span>Active Session:</span>
                        <strong>1 Administrator Online</strong>
                    </li>
                    <li>
                        <span>Audit Log Engine:</span>
                        <span class="badge badge-secondary">Pending Stage 11</span>
                    </li>
                </ul>

                <div class="summary-card-footer">
                    <a href="#reports-card" class="btn btn-outline btn-block">
                        System Reports &rarr;
                    </a>
                </div>
            </article>

        </div>
    </section>

    <!-- 6. Administrator Profile Section -->
    <section class="admin-profile-section" id="admin-profile" aria-labelledby="profile-heading" style="margin-top: 40px;">
        <div class="card">
            <div class="profile-card-header">
                <div>
                    <span class="section-tag">Administrator Profile</span>
                    <h2 id="profile-heading" style="font-size: 1.4rem; color: var(--color-primary); margin-top: 4px;">
                        Administrator Account Details
                    </h2>
                </div>
                <span class="badge badge-admin">&#10004; Verified System Administrator</span>
            </div>

            <p style="color: var(--color-text-muted); font-size: 0.95rem; margin-bottom: 20px;">
                Below are the official system administrator credentials associated with your active session.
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
                    <span class="field-value">System Administrator</span>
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
                    Log Out of Administrator Hub
                </a>
            </div>
        </div>
    </section>

</div>

<?php
// Step 4: Include reusable footer
require_once __DIR__ . '/../includes/footer.php';
?>
