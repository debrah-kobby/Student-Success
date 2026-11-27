<?php
/**
 * index.php
 * 
 * Student Success Hub - Homepage
 * --------------------------------
 * University of Professional Studies, Accra (UPSA)
 * 
 * This is the public landing page of the Student Success Hub.
 * It introduces the university platform, highlights the three core modules
 * (Attendance Tracker, GPA Calculator, Study Centre), and provides clear
 * navigation for Students, Lecturers, and Administrators.
 */

// Step 1: Load application configuration (Session handling and constants)
require_once __DIR__ . '/includes/config.php';

// Step 2: Set the custom page title for the browser tab
$pageTitle = "Home - University Academic Support Platform";

// Step 3: Include the reusable page header and navigation
require_once __DIR__ . '/includes/header.php';
?>

<!-- 1. Hero Section: Welcoming university banner with quick access buttons -->
<section class="hero-section" aria-labelledby="hero-heading">
    <div class="container hero-layout">
        
        <!-- Hero Left Column: Main Introduction -->
        <div class="hero-text">
            <span class="hero-badge">University of Professional Studies, Accra</span>
            <h1 id="hero-heading" class="hero-title">Empowering Your Academic Journey at UPSA</h1>
            <p class="hero-description">
                The Student Success Hub is your unified academic support platform. 
                Record verified classroom attendance, calculate accurate semester GPAs, and access curated lecture study materials—all in one place.
            </p>
            <div class="hero-buttons">
                <a href="<?php echo BASE_URL; ?>/login.php" class="btn btn-accent btn-lg" aria-label="Login to your user portal">Login to Portal</a>
                <a href="<?php echo BASE_URL; ?>/register.php" class="btn btn-outline-light btn-lg" aria-label="Register a new student account">Register Account</a>
                <a href="#about-section" class="btn btn-text" aria-label="Learn more about the platform">Learn More &darr;</a>
            </div>
        </div>

        <!-- Hero Right Column: Highlights Card -->
        <aside class="hero-highlight-card" aria-label="Key Platform Highlights">
            <div class="highlight-item">
                <span class="highlight-icon" aria-hidden="true">&#127891;</span>
                <div>
                    <strong>3 University Portals</strong>
                    <p>Dedicated access for Students, Lecturers, and Administrators.</p>
                </div>
            </div>

            <div class="highlight-item">
                <span class="highlight-icon" aria-hidden="true">&#128203;</span>
                <div>
                    <strong>Physical Attendance</strong>
                    <p>Sequential physical numbers eliminate proxy attendance.</p>
                </div>
            </div>

            <div class="highlight-item">
                <span class="highlight-icon" aria-hidden="true">&#128424;</span>
                <div>
                    <strong>UPSA Grading System</strong>
                    <p>Grade calculations strictly aligned with official UPSA standards.</p>
                </div>
            </div>
        </aside>

    </div>
</section>

<!-- 2. Portal Access Section: Quick entry cards for each user role -->
<section class="section-portals" aria-labelledby="portals-heading">
    <div class="container">
        <div class="section-header text-center">
            <span class="section-tag">Campus Portals</span>
            <h2 id="portals-heading" class="section-title">Select Your Academic Portal</h2>
            <p class="section-subtitle">
                Access your personalized workspace tailored to your university role.
            </p>
        </div>

        <div class="grid-3">
            <!-- Student Portal Card -->
            <article class="portal-card">
                <div class="portal-card-header">
                    <span class="portal-icon" aria-hidden="true">&#127891;</span>
                    <span class="portal-role-tag">Student</span>
                </div>
                <h3>Student Portal</h3>
                <p>
                    Enter your assigned seat number during lectures, calculate your semester GPA and CGPA, and review lecture notes and flashcards.
                </p>
                <a href="<?php echo BASE_URL; ?>/login.php?role=student" class="btn btn-primary btn-block">
                    Student Login &rarr;
                </a>
            </article>

            <!-- Lecturer Portal Card -->
            <article class="portal-card">
                <div class="portal-card-header">
                    <span class="portal-icon" aria-hidden="true">&#128188;</span>
                    <span class="portal-role-tag">Lecturer</span>
                </div>
                <h3>Lecturer Portal</h3>
                <p>
                    Launch lecture attendance sessions, allocate physical sequential headcount numbers, view real-time check-ins, and export CSV reports.
                </p>
                <a href="<?php echo BASE_URL; ?>/login.php?role=lecturer" class="btn btn-primary btn-block">
                    Lecturer Login &rarr;
                </a>
            </article>

            <!-- Administrator Portal Card -->
            <article class="portal-card">
                <div class="portal-card-header">
                    <span class="portal-icon" aria-hidden="true">&#128737;</span>
                    <span class="portal-role-tag">Administrator</span>
                </div>
                <h3>Administrator Portal</h3>
                <p>
                    Manage registered student records, lecturer assignments, course registries, and review comprehensive academic system logs.
                </p>
                <a href="<?php echo BASE_URL; ?>/login.php?role=admin" class="btn btn-outline btn-block">
                    Admin Login &rarr;
                </a>
            </article>
        </div>
    </div>
</section>

<!-- 3. Core Academic Modules Section -->
<section class="section-modules" aria-labelledby="modules-heading">
    <div class="container">
        <div class="section-header text-center">
            <span class="section-tag">Core Features</span>
            <h2 id="modules-heading" class="section-title">Built for Real University Needs</h2>
            <p class="section-subtitle">
                Three focused academic tools designed to support integrity, transparency, and exam readiness.
            </p>
        </div>

        <div class="modules-grid">
            <!-- Module 1: Smart Attendance Tracker -->
            <article class="module-card">
                <div class="module-badge">Module 1</div>
                <div class="module-icon" aria-hidden="true">&#128203;</div>
                <h3 class="module-title">Smart Attendance Tracker</h3>
                <p class="module-desc">
                    A secure classroom attendance mechanism based on the lecturer's direct physical headcount.
                </p>
                <ul class="module-features">
                    <li><strong>Physical Numbering:</strong> Lecturer counts students present and issues sequential numbers (1, 2, 3...).</li>
                    <li><strong>Single-Use Validation:</strong> Each attendance number can only be claimed once, preventing reuse.</li>
                    <li><strong>One Entry Per Student:</strong> Students can only record attendance once per lecture session.</li>
                    <li><strong>Location Verification:</strong> Geolocation check assists in ensuring students are physically in class.</li>
                    <li><strong>CSV Export:</strong> Lecturers can download complete attendance sheets anytime.</li>
                </ul>
            </article>

            <!-- Module 2: Official UPSA GPA Calculator -->
            <article class="module-card">
                <div class="module-badge">Module 2</div>
                <div class="module-icon" aria-hidden="true">&#128424;</div>
                <h3 class="module-title">UPSA GPA Calculator</h3>
                <p class="module-desc">
                    Accurate academic calculations aligned with the official University of Professional Studies, Accra grading system.
                </p>
                <ul class="module-features">
                    <li><strong>Official UPSA Scale:</strong> Uses authorized grade point values and credit-hour multipliers.</li>
                    <li><strong>Semester & CGPA:</strong> Compute individual semester GPA and cumulative CGPA across academic years.</li>
                    <li><strong>Transparent Formula:</strong> Full breakdown showing Grade Points, Credit Hours, and Quality Points.</li>
                    <li><strong>Multi-Course Entry:</strong> Add as many courses as you take in a semester with simple inputs.</li>
                    <li><strong>Review Past Semesters:</strong> Retain previous semester results to calculate updated cumulative standing.</li>
                </ul>
            </article>

            <!-- Module 3: Smart Study Centre -->
            <article class="module-card">
                <div class="module-badge">Module 3</div>
                <div class="module-icon" aria-hidden="true">&#128218;</div>
                <h3 class="module-title">Smart Study Centre</h3>
                <p class="module-desc">
                    A centralized learning hub for lecture materials and exam preparation.
                </p>
                <ul class="module-features">
                    <li><strong>Strict File Validation:</strong> Safely upload authorized course slides (.pdf, .ppt, and .pptx).</li>
                    <li><strong>Course & Week Sorting:</strong> Organize materials neatly by course code and lecture week.</li>
                    <li><strong>Learning Structure:</strong> Prepared architecture for simplified summaries and concept flashcards.</li>
                    <li><strong>Exam Practice:</strong> Designed to support revision questions based on lecture slides.</li>
                    <li><strong>Revisit Notes:</strong> Saved course materials remain accessible throughout the semester.</li>
                </ul>
            </article>
        </div>
    </div>
</section>

<!-- 4. About Section: Explaining the purpose and integrity of the platform -->
<section class="section-about" id="about-section" aria-labelledby="about-heading">
    <div class="container">
        <article class="about-card">
            <div class="about-content">
                <span class="section-tag">About The Platform</span>
                <h2 id="about-heading" class="about-title">Why Student Success Hub Was Created</h2>
                <p>
                    The <strong>Student Success Hub</strong> is an academic support platform designed specifically for the 
                    <strong>University of Professional Studies, Accra (UPSA)</strong>. University students frequently face three major hurdles:
                    inaccurate or proxy-riddled manual attendance registers, uncertainty around GPA and credit calculation, and scattered lecture slides before exam periods.
                </p>
                <p>
                    By uniting attendance, grade tracking, and lecture notes into a single accessible portal, Student Success Hub promotes academic discipline and gives every student the tools they need to excel.
                </p>
                
                <div class="about-points">
                    <div class="about-point">
                        <span class="point-check" aria-hidden="true">&#10004;</span>
                        <div>
                            <strong>Fair Attendance:</strong>
                            Eliminates proxy sign-ins by requiring students to enter the physical number assigned by their lecturer during headcount.
                        </div>
                    </div>

                    <div class="about-point">
                        <span class="point-check" aria-hidden="true">&#10004;</span>
                        <div>
                            <strong>Grade Clarity:</strong>
                            Removes confusion with a clear, step-by-step breakdown of how grade points combine into your UPSA GPA and CGPA.
                        </div>
                    </div>

                    <div class="about-point">
                        <span class="point-check" aria-hidden="true">&#10004;</span>
                        <div>
                            <strong>Organized Revision:</strong>
                            Keeps lecture materials structured by course and week so students never lose track of vital exam study resources.
                        </div>
                    </div>
                </div>
            </div>
        </article>
    </div>
</section>

<!-- 5. Call To Action (CTA) Section: Clear Register and Login prompt -->
<section class="section-cta" aria-labelledby="cta-heading">
    <div class="container text-center">
        <h2 id="cta-heading" class="cta-title">Ready to Enhance Your Academic Experience?</h2>
        <p class="cta-subtitle">
            Join UPSA students, lecturers, and administrators on the Student Success Hub today.
        </p>
        <div class="cta-buttons">
            <a href="<?php echo BASE_URL; ?>/register.php" class="btn btn-accent btn-lg" aria-label="Create a new account">
                Register as a Student
            </a>
            <a href="<?php echo BASE_URL; ?>/login.php" class="btn btn-outline-light btn-lg" aria-label="Sign in to your account">
                Sign In to Your Account
            </a>
        </div>
    </div>
</section>

<?php
// Step 4: Include the reusable page footer and script loader
require_once __DIR__ . '/includes/footer.php';
?>
