<?php
/**
 * header.php
 * 
 * Reusable Header & Navigation Bar
 * --------------------------------
 * This file contains the top part of our HTML document:
 * - HTML5 Doctype, <head> tags, page title, and CSS links.
 * - Accessibility skip link for screen readers and keyboard users.
 * - Main navigation bar that appears across all public pages.
 * 
 * By separating the header into this file, any changes we make here
 * will automatically update on every page that includes it.
 */

// If a page hasn't set its own custom title, use the default site name
$currentTitle = isset($pageTitle) ? $pageTitle . " | " . SITE_NAME : SITE_NAME . " - " . INSTITUTION_NAME;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="UPSA Student Success Hub - Academic platform for attendance, GPA calculation, and smart study resources.">
    <title><?php echo htmlspecialchars($currentTitle); ?></title>

    <!-- Main Stylesheet -->
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/main.css">
</head>
<body>
    <!-- Accessibility Skip Link: Allows keyboard and screen-reader users to jump straight to the content -->
    <a href="#main-content" class="skip-link">Skip to main content</a>

    <!-- Top University Banner -->
    <div class="top-bar">
        <div class="container top-bar-content">
            <span class="institution-name"><?php echo INSTITUTION_NAME; ?></span>
            <span class="system-tag"><?php echo SITE_TAGLINE; ?></span>
        </div>
    </div>

    <!-- Main Navigation Bar -->
    <header class="site-header">
        <div class="container navbar">
            <a href="<?php echo BASE_URL; ?>/index.php" class="brand-logo" aria-label="Student Success Hub Home">
                <span class="logo-badge">SSH</span>
                <span class="logo-text">Student Success Hub</span>
            </a>

            <!-- Navigation Links -->
            <nav class="nav-menu" id="navMenu" aria-label="Primary Navigation">
                <ul class="nav-list">
                    <li class="nav-item">
                        <a href="<?php echo BASE_URL; ?>/index.php" class="nav-link">Home</a>
                    </li>
                    <li class="nav-item">
                        <a href="<?php echo BASE_URL; ?>/about.php" class="nav-link">About</a>
                    </li>
                    <?php if (isset($_SESSION['user']) && !empty($_SESSION['user'])): ?>
                        <?php 
                            $userRole = $_SESSION['user']['role'] ?? '';
                            if ($userRole === 'student') {
                                $sessionTargetUrl = BASE_URL . '/student/dashboard.php';
                            } elseif ($userRole === 'lecturer') {
                                $sessionTargetUrl = BASE_URL . '/lecturer/dashboard.php';
                            } elseif ($userRole === 'admin') {
                                $sessionTargetUrl = BASE_URL . '/admin/dashboard.php';
                            } else {
                                $sessionTargetUrl = BASE_URL . '/login.php';
                            }
                        ?>
                        <li class="nav-item">
                            <a href="<?php echo $sessionTargetUrl; ?>" class="nav-link user-session-pill" title="Go to Dashboard">
                                &#128100; <?php echo htmlspecialchars($_SESSION['user']['name']); ?> (<?php echo ucfirst(htmlspecialchars($_SESSION['user']['role'])); ?>)
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="<?php echo BASE_URL; ?>/logout.php" class="nav-link nav-btn-logout">Logout</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a href="<?php echo BASE_URL; ?>/login.php" class="nav-link nav-btn-outline">Login</a>
                        </li>
                        <li class="nav-item">
                            <a href="<?php echo BASE_URL; ?>/register.php" class="nav-link nav-btn-primary">Register</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Main Content Container starts here; each page closes it and includes footer.php -->
    <main id="main-content" class="main-content" tabindex="-1">
