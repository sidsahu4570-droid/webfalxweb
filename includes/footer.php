<?php
/**
 * WebFalx Footer Component
 * Page wrap closures, dynamic links, CDN asset loading, and scripts integration
 */

require_once __DIR__ . '/functions.php';
?>
    </main> <!-- Close page-content from header -->

    <!-- Global Footer -->
    <footer class="main-footer">
        <div class="container">
            <div class="footer-grid">
                <!-- Brand Profile -->
                <div class="footer-brand">
                    <a href="<?php echo BASE_URL; ?>" class="logo-link" style="margin-bottom: var(--spacing-sm); text-decoration: none; display: inline-block;" aria-label="<?php echo esc(APP_NAME); ?>">
                        <span style="font-family: var(--font-heading); font-size: 1.6rem; font-weight: 800; color: #ffffff; letter-spacing: -0.5px; line-height: 1;">Web<span style="color: var(--color-accent);">Falx</span></span>
                    </a>
                    <p style="font-size: 0.9rem; line-height: 1.6; color: var(--color-text-secondary-dark); margin-bottom: 0.75rem;">
                        Websites. Apps. Business Systems. Growth. One partner for your digital infrastructure and scaling.
                    </p>
                    <div class="footer-socials">
                        <a href="<?php echo esc_attr(get_setting('social_linkedin', 'https://www.linkedin.com/company/webfalx/')); ?>" target="_blank" rel="noopener" class="social-icon-btn" aria-label="LinkedIn">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"></path><rect x="2" y="9" width="4" height="12"></rect><circle cx="4" cy="4" r="2"></circle></svg>
                        </a>

                        <a href="<?php echo esc_attr(get_setting('social_instagram', 'https://www.instagram.com/webfalx/')); ?>" target="_blank" rel="noopener" class="social-icon-btn" aria-label="Instagram">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg>
                        </a>
                    </div>
                </div>

                <!-- What We Do Links -->
                <div class="footer-links">
                    <h4>What We Do</h4>
                    <ul>
                        <li><a href="<?php echo BASE_URL; ?>services.php#web-dev">Web Development</a></li>
                        <li><a href="<?php echo BASE_URL; ?>services.php#mobile-apps">Mobile App Development</a></li>
                        <li><a href="<?php echo BASE_URL; ?>services.php#custom-software">Custom Software &amp; CRM</a></li>
                        <li><a href="<?php echo BASE_URL; ?>services.php#social-media">Social Media Marketing</a></li>
                        <li><a href="<?php echo BASE_URL; ?>services.php#social-media">Meta Ads &amp; Paid Growth</a></li>
                        <li><a href="<?php echo BASE_URL; ?>services.php#web-dev">E-commerce Stores</a></li>
                        <li><a href="<?php echo BASE_URL; ?>services.php#solutions">Connected Ecosystem</a></li>
                    </ul>
                </div>

                <!-- Sitemap Navigation Links -->
                <div class="footer-links">
                    <h4>Company</h4>
                    <ul>
                        <li><a href="<?php echo BASE_URL; ?>">Home</a></li>
                        <li><a href="<?php echo BASE_URL; ?>services.php">Services</a></li>
                        <li><a href="<?php echo BASE_URL; ?>portfolio.php">Case Studies</a></li>
                        <li><a href="<?php echo BASE_URL; ?>about.php">About Us</a></li>
                        <li><a href="<?php echo BASE_URL; ?>blog.php">Blog &amp; Insights</a></li>
                        <li><a href="<?php echo BASE_URL; ?>contact.php">Contact &amp; Quotes</a></li>
                        <li><a href="<?php echo BASE_URL; ?>data-deletion">Data Deletion</a></li>
                    </ul>
                </div>

                <!-- Contact details column -->
                <div class="footer-links">
                    <h4>Get In Touch</h4>
                    <p style="font-size: 0.9rem; margin-bottom: 0.5rem; color: var(--color-text-secondary-dark);">
                        <strong>Phone:</strong> <a href="tel:<?php echo esc_attr(APP_PHONE); ?>" style="color: var(--color-accent);"><?php echo esc(APP_PHONE); ?></a>
                    </p>
                    <p style="font-size: 0.9rem; color: var(--color-text-secondary-dark);">
                        <strong>Email:</strong> <a href="mailto:<?php echo esc_attr(get_setting('contact_email', 'business@webfalx.com')); ?>"><?php echo esc(get_setting('contact_email', 'business@webfalx.com')); ?></a>
                    </p>
                </div>
            </div>

            <!-- Footer Bottom copyrights -->
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> <?php echo esc(APP_NAME); ?>. All rights reserved. Crafting Digital Excellence.</p>
                <p>Designed and Built by <?php echo esc(APP_NAME); ?></p>
            </div>
        </div>
    </footer>

    <!-- Back to Top Button -->
    <button class="back-to-top" aria-label="Back to Top">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="19" x2="12" y2="5"></line><polyline points="5 12 12 5 19 12"></polyline></svg>
    </button>

    <!-- External Animation CDN Libraries (GSAP, ScrollTrigger) -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>

    <!-- Custom Client Application Engines with cache busting -->
    <?php
    $js_v = file_exists(__DIR__ . '/../assets/js/main.js') ? filemtime(__DIR__ . '/../assets/js/main.js') : '2.1.0';
    $anim_js_v = file_exists(__DIR__ . '/../assets/js/animations.js') ? filemtime(__DIR__ . '/../assets/js/animations.js') : '2.1.0';
    $cp_js_v = file_exists(__DIR__ . '/../assets/js/country-picker.js') ? filemtime(__DIR__ . '/../assets/js/country-picker.js') : '2.1.0';
    ?>
    <script src="<?php echo BASE_URL; ?>assets/js/country-picker.js?v=<?php echo $cp_js_v; ?>"></script>
    <script src="<?php echo BASE_URL; ?>assets/js/main.js?v=<?php echo $js_v; ?>"></script>
    <script src="<?php echo BASE_URL; ?>assets/js/animations.js?v=<?php echo $anim_js_v; ?>"></script>
</body>
</html>
