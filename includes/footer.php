<?php
/**
 * footer.php
 * 
 * Reusable Footer & Script Loader
 * --------------------------------
 * This file closes the <main> section opened in header.php and renders:
 * - University footer with quick links and copyright notice.
 * - Inclusion of our JavaScript file (main.js).
 * - Closing </body> and </html> tags.
 */
?>
    </main> <!-- End of #main-content -->

    <!-- Site Footer -->
    <footer class="site-footer">
        <div class="container footer-content">
            <div class="footer-column">
                <h3 class="footer-title"><?php echo SITE_NAME; ?></h3>
                <p class="footer-description">
                    Empowering students at <?php echo INSTITUTION_NAME; ?> with modern academic tools for attendance, academic performance tracking, and smart learning.
                </p>
            </div>

            <div class="footer-column">
                <h4 class="footer-heading">Core Modules</h4>
                <ul class="footer-links">
                    <li><a href="<?php echo BASE_URL; ?>/attendance/index.php">Smart Attendance</a></li>
                    <li><a href="<?php echo BASE_URL; ?>/gpa/index.php">GPA Calculator</a></li>
                    <li><a href="<?php echo BASE_URL; ?>/study-centre/index.php">Smart Study Centre</a></li>
                </ul>
            </div>

            <div class="footer-column">
                <h4 class="footer-heading">Portals</h4>
                <ul class="footer-links">
                    <li><a href="<?php echo BASE_URL; ?>/login.php?role=student">Student Portal</a></li>
                    <li><a href="<?php echo BASE_URL; ?>/login.php?role=lecturer">Lecturer Portal</a></li>
                    <li><a href="<?php echo BASE_URL; ?>/login.php?role=admin">Administrator Portal</a></li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <div class="container footer-bottom-inner">
                <p>&copy; <?php echo date('Y'); ?> <?php echo INSTITUTION_NAME; ?>. All rights reserved.</p>
                <p class="footer-tagline">Built for academic excellence.</p>
            </div>
        </div>
    </footer>

    <!-- Main JavaScript File -->
    <script src="<?php echo BASE_URL; ?>/assets/js/main.js"></script>
</body>
</html>
