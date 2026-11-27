<?php
/**
 * about.php
 * 
 * About Page - Student Success Hub
 * ---------------------------------
 * University of Professional Studies, Accra (UPSA)
 * 
 * Provides background information on the platform, its mission,
 * the three core user roles, and how it aligns with university standards.
 */

// Step 1: Load configuration
require_once __DIR__ . '/includes/config.php';

// Step 2: Set page title
$pageTitle = "About";

// Step 3: Include header
require_once __DIR__ . '/includes/header.php';
?>

<div class="container" style="padding-top: 40px; padding-bottom: 50px;">
    
    <!-- Page Header Banner -->
    <header class="section-header text-center">
        <span class="section-tag">About The Platform</span>
        <h1 class="section-title">About Student Success Hub</h1>
        <p class="section-subtitle">
            An academic support initiative built for the University of Professional Studies, Accra (UPSA).
        </p>
    </header>

    <!-- Main Overview Card -->
    <article class="card">
        <h2 style="color: var(--color-primary); margin-bottom: 16px; font-size: 1.5rem;">Our Mission</h2>
        <p style="font-size: 1.05rem; line-height: 1.7; margin-bottom: 16px;">
            The <strong>Student Success Hub</strong> was created to address everyday academic challenges faced by students and faculty at 
            <strong><?php echo INSTITUTION_NAME; ?></strong>. We believe technology should make university processes more transparent, 
            fair, and accessible.
        </p>
        <p style="font-size: 1.05rem; line-height: 1.7; color: var(--color-text-muted);">
            By providing verified attendance recording, reliable GPA calculation, and structured study material repositories, 
            the platform helps students stay on track toward graduation while giving faculty reliable academic records.
        </p>
    </article>

    <!-- The Three Pillars Grid -->
    <section aria-labelledby="pillars-heading" style="margin-top: 40px;">
        <h2 id="pillars-heading" style="color: var(--color-primary); font-size: 1.4rem; margin-bottom: 20px;">The Three Core Pillars</h2>
        
        <div class="grid-3">
            <div class="feature-box">
                <div class="feature-icon" aria-hidden="true">&#128203;</div>
                <h3 class="feature-title">Integrity in Attendance</h3>
                <p class="feature-text">
                    Attendance is built on physical count verification. Lecturers count the actual students in the lecture hall and issue sequential numbers (1, 2, 3...), making proxy signing virtually impossible.
                </p>
            </div>

            <div class="feature-box">
                <div class="feature-icon" aria-hidden="true">&#128424;</div>
                <h3 class="feature-title">Accurate GPA Calculation</h3>
                <p class="feature-text">
                    Calculations are based strictly on official UPSA grading scales and credit-hour weighting. Students can track both semester GPA and cumulative CGPA transparently.
                </p>
            </div>

            <div class="feature-box">
                <div class="feature-icon" aria-hidden="true">&#128218;</div>
                <h3 class="feature-title">Centralized Study Materials</h3>
                <p class="feature-text">
                    Course lecture notes (.pdf, .ppt, .pptx) are organized by course code and lecture week, ensuring students always have quick access to study resources during revision.
                </p>
            </div>
        </div>
    </section>

    <!-- University User Roles -->
    <section aria-labelledby="roles-heading" style="margin-top: 50px;">
        <h2 id="roles-heading" style="color: var(--color-primary); font-size: 1.4rem; margin-bottom: 20px;">Who Uses the System?</h2>
        
        <div class="grid-3">
            <div class="card">
                <h3 style="color: var(--color-primary); margin-bottom: 8px;">Students</h3>
                <p style="color: var(--color-text-muted); font-size: 0.95rem;">
                    Sign in to record classroom attendance using physical numbers, calculate GPAs, and access course notes.
                </p>
            </div>

            <div class="card">
                <h3 style="color: var(--color-primary); margin-bottom: 8px;">Lecturers</h3>
                <p style="color: var(--color-text-muted); font-size: 0.95rem;">
                    Launch attendance sessions, verify physical headcounts, monitor submissions in real time, and export CSV reports.
                </p>
            </div>

            <div class="card">
                <h3 style="color: var(--color-primary); margin-bottom: 8px;">Administrators</h3>
                <p style="color: var(--color-text-muted); font-size: 0.95rem;">
                    Oversee student and faculty records, manage university course registries, and review system audit logs.
                </p>
            </div>
        </div>
    </section>

    <!-- Return Home CTA -->
    <div style="text-align: center; margin-top: 40px;">
        <a href="<?php echo BASE_URL; ?>/index.php" class="btn btn-primary btn-lg">&larr; Back to Home</a>
        <a href="<?php echo BASE_URL; ?>/login.php" class="btn btn-accent btn-lg">Access Portal &rarr;</a>
    </div>

</div>

<?php
// Step 4: Include footer
require_once __DIR__ . '/includes/footer.php';
?>
