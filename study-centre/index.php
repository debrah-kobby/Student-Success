<?php
/**
 * study-centre/index.php
 * 
 * Smart Study Centre - Module Placeholder
 * ----------------------------------------
 * Scheduled for Stage 9
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';

$pageTitle = "Smart Study Centre - Pending Stage 9";
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container" style="padding-top: 40px; padding-bottom: 50px;">
    <div class="card text-center" style="max-width: 650px; margin: 0 auto; padding: 40px 30px;">
        <span class="badge badge-warning" style="margin-bottom: 15px; font-size: 0.85rem;">Module 3 &bull; Pending Stage 9</span>
        <h1 style="color: var(--color-primary); font-size: 1.8rem; margin-bottom: 12px;">Smart Study Centre</h1>
        <p style="color: var(--color-text-muted); font-size: 1.05rem; line-height: 1.6; margin-bottom: 25px;">
            This module will handle lecture slides upload (.pdf, .ppt, .pptx), course organization by week, and revision flashcards.
            It is scheduled for implementation in <strong>Stage 9</strong>.
        </p>
        <div style="display: flex; justify-content: center; gap: 15px; flex-wrap: wrap;">
            <a href="<?php echo BASE_URL; ?>/student/dashboard.php" class="btn btn-primary">&larr; Return to Student Dashboard</a>
            <a href="<?php echo BASE_URL; ?>/index.php" class="btn btn-outline">Homepage</a>
        </div>
    </div>
</div>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>
