<?php
/**
 * WebFalx Navigation Bar Component
 * Responsive Header navigation with session awareness, 4-pillar Services mega-menu, and CTA action
 */

require_once __DIR__ . '/functions.php';
?>
<header class="navbar-header">
    <div class="container navbar-container">
        <a href="<?php echo BASE_URL; ?>" class="logo-link" aria-label="<?php echo esc(APP_NAME); ?>" style="text-decoration: none; display: flex; align-items: center;">
            <span style="font-family: var(--font-heading); font-size: 1.5rem; font-weight: 800; color: #ffffff; letter-spacing: -0.5px; line-height: 1;">Web<span style="color: var(--color-accent);">Falx</span></span>
        </a>
        
        <!-- Navigation Menu -->
        <nav class="primary-navigation" aria-label="Primary navigation">
            <ul id="primary-menu" class="nav-menu">
                <li><a href="<?php echo BASE_URL; ?>index.php" class="nav-link">Home</a></li>
                
                <!-- Services Mega-Menu Dropdown -->
                <li class="nav-item-dropdown">
                    <a href="<?php echo BASE_URL; ?>services.php" class="nav-link">
                        Services
                        <svg class="nav-dropdown-icon" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="6 9 12 15 18 9"></polyline>
                        </svg>
                    </a>
                    
                    <div class="nav-mega-menu">
                        <div class="mega-menu-grid">
                            <!-- Column 1: Web Development -->
                            <div class="mega-column">
                                <h4>Web &amp; E-com</h4>
                                <ul style="list-style: none; padding: 0; margin: 0;">
                                    <li><a href="<?php echo BASE_URL; ?>services.php#web-dev">Business Websites</a></li>
                                    <li><a href="<?php echo BASE_URL; ?>services.php#web-dev">E-commerce Stores</a></li>
                                    <li><a href="<?php echo BASE_URL; ?>services.php#web-dev">Landing Pages</a></li>
                                    <li><a href="<?php echo BASE_URL; ?>services.php#web-dev">Shopify Development</a></li>
                                </ul>
                            </div>

                            <!-- Column 2: Mobile App Development -->
                            <div class="mega-column">
                                <h4>Mobile Apps</h4>
                                <ul style="list-style: none; padding: 0; margin: 0;">
                                    <li><a href="<?php echo BASE_URL; ?>services.php#mobile-apps">Android Apps</a></li>
                                    <li><a href="<?php echo BASE_URL; ?>services.php#mobile-apps">iOS Apps</a></li>
                                    <li><a href="<?php echo BASE_URL; ?>services.php#mobile-apps">Cross-Platform Apps</a></li>
                                    <li><a href="<?php echo BASE_URL; ?>services.php#mobile-apps">Customer &amp; Booking Apps</a></li>
                                </ul>
                            </div>

                            <!-- Column 3: Custom Software & CRM -->
                            <div class="mega-column">
                                <h4>Software &amp; CRM</h4>
                                <ul style="list-style: none; padding: 0; margin: 0;">
                                    <li><a href="<?php echo BASE_URL; ?>services.php#custom-software">Custom CRM Systems</a></li>
                                    <li><a href="<?php echo BASE_URL; ?>services.php#custom-software">Business Automation</a></li>
                                    <li><a href="<?php echo BASE_URL; ?>services.php#custom-software">Lead Pipelines</a></li>
                                    <li><a href="<?php echo BASE_URL; ?>services.php#custom-software">Admin Dashboards</a></li>
                                </ul>
                            </div>

                            <!-- Column 4: Marketing & Growth -->
                            <div class="mega-column">
                                <h4>Marketing &amp; Growth</h4>
                                <ul style="list-style: none; padding: 0; margin: 0;">
                                    <li><a href="<?php echo BASE_URL; ?>services.php#social-media">Social Media Strategy</a></li>
                                    <li><a href="<?php echo BASE_URL; ?>services.php#social-media">Meta Ads &amp; Paid Growth</a></li>
                                    <li><a href="<?php echo BASE_URL; ?>services.php#social-media">Content &amp; Reels Production</a></li>
                                    <li><a href="<?php echo BASE_URL; ?>services.php#social-media">Technical SEO Growth</a></li>
                                </ul>
                            </div>
                        </div>

                        <div class="mega-menu-footer">
                            <span>One partner for your digital infrastructure and growth.</span>
                            <a href="<?php echo BASE_URL; ?>services.php">View All Services →</a>
                        </div>
                    </div>
                </li>

                <li><a href="<?php echo BASE_URL; ?>solutions.php" class="nav-link">Solutions</a></li>
                <li><a href="<?php echo BASE_URL; ?>portfolio.php" class="nav-link">Portfolio</a></li>
                <li><a href="<?php echo BASE_URL; ?>about.php" class="nav-link">About</a></li>
                <li><a href="<?php echo BASE_URL; ?>blog.php" class="nav-link">Blog</a></li>
                <li><a href="<?php echo BASE_URL; ?>contact.php" class="nav-link">Contact</a></li>
                
                <?php if (is_admin_logged_in()): ?>
                    <li><a href="<?php echo BASE_URL; ?>admin/dashboard.php" class="nav-link" style="color: var(--color-accent);">Admin Panel</a></li>
                <?php endif; ?>
            </ul>
        </nav>

        <!-- CTA Call Button -->
        <div class="nav-actions" style="display: flex; align-items: center; gap: 0.5rem;">
            <a href="tel:<?php echo esc_attr(APP_PHONE); ?>" class="btn btn-secondary" style="padding: 0.5rem 1.1rem; font-size: 0.8rem; border-radius: var(--radius-full);">
                Call
            </a>
            <a href="<?php echo BASE_URL; ?>contact.php" class="btn btn-primary" style="padding: 0.5rem 1.25rem; font-size: 0.8rem; border-radius: var(--radius-full);">
                Get Quote
            </a>
            
            <!-- Mobile Menu Toggle Button -->
            <button class="mobile-nav-toggle" type="button" aria-label="Toggle navigation" aria-expanded="false" aria-controls="primary-menu" style="margin-left: 0.5rem;">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </div>
</header>
