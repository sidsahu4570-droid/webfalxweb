<?php
/**
 * WebFalx Admin Layout Header
 * Shared authentication enforcement, stylesheet linkage, and dashboard layouts
 */

require_once __DIR__ . '/../includes/functions.php';

// Secure access checks
require_admin();

// Dynamic SEO titles for admin sections
$admin_title = $page_seo['title'] ?? 'WebFalx Administration Console';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo esc($admin_title); ?></title>
    
    <!-- Load design system styles -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Outfit:wght@500;600;700;800&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/animations.css">
    
    <style>
        .admin-dashboard-container {
            width: 100%;
            max-width: 100% !important;
            margin: 0;
            padding: 0 var(--spacing-md) var(--spacing-lg) var(--spacing-md);
        }
        
        .admin-sidebar-toggle-btn {
            display: none;
        }

        .admin-layout-grid {
            display: flex;
            gap: var(--spacing-md);
            align-items: flex-start;
            position: relative;
        }
        
        @media (min-width: 1025px) {
            .admin-sidebar {
                position: fixed;
                top: 90px;
                left: var(--spacing-md);
                width: 280px;
                height: calc(100vh - 105px);
                overflow-y: auto;
                z-index: 90;
            }
            
            .admin-main {
                flex: 1;
                margin-left: 296px;
                min-width: 0;
            }
        }

        /* Custom scrollbar for sidebar menu */
        .admin-sidebar::-webkit-scrollbar {
            width: 5px;
        }
        .admin-sidebar::-webkit-scrollbar-track {
            background: transparent;
        }
        .admin-sidebar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 10px;
        }
        .admin-sidebar::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.15);
        }

        .admin-sidebar-menu {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        .admin-sidebar-menu a {
            display: block;
            padding: 0.7rem 1rem;
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid rgba(255, 255, 255, 0.04);
            border-radius: var(--radius-sm);
            font-size: 0.9rem;
            font-weight: 500;
            transition: all var(--transition-fast);
        }
        .admin-sidebar-menu a:hover,
        .admin-sidebar-menu a.active {
            background: var(--gradient-hero);
            color: #ffffff;
            border-color: transparent;
            transform: translateX(4px);
        }
        .menu-category-title {
            font-size: 0.7rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            color: var(--color-accent);
            padding: 0.75rem 0.5rem 0.25rem 0.5rem;
            margin-top: 0.4rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }
        .menu-category-title:first-child {
            margin-top: 0;
            padding-top: 0.1rem;
        }
        .admin-content-box {
            padding: var(--spacing-md);
        }
        .table-responsive {
            width: 100%;
            overflow-x: auto;
            margin-top: 1.5rem;
        }
        .admin-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }
        .admin-table th, .admin-table td {
            padding: 0.85rem 1rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            font-size: 0.9rem;
        }
        .admin-table th {
            font-family: var(--font-heading);
            font-weight: 600;
            color: #ffffff;
            background: rgba(255, 255, 255, 0.02);
        }
        .admin-table tr:hover {
            background: rgba(255, 255, 255, 0.01);
        }
        .action-link {
            font-size: 0.8rem;
            text-transform: uppercase;
            font-weight: 700;
            letter-spacing: 0.5px;
            margin-right: 0.75rem;
        }
        .action-edit { color: var(--color-accent); }
        .action-delete { color: var(--color-danger); }
        
        .admin-sidebar-overlay {
            display: none;
            position: fixed;
            top: 80px;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.6);
            z-index: 98;
            backdrop-filter: blur(3px);
        }
        
        @media (max-width: 1024px) {
            .admin-layout-grid {
                display: block;
            }
            .admin-main {
                margin-left: 0;
                width: 100%;
            }
            .admin-sidebar-toggle-btn {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                background: rgba(255, 255, 255, 0.04);
                border: 1px solid rgba(255, 255, 255, 0.08);
                color: #ffffff;
                padding: 0.45rem 0.9rem;
                font-size: 0.8rem;
                font-weight: 600;
                border-radius: var(--radius-sm);
                cursor: pointer;
                transition: all var(--transition-fast);
                outline: none;
            }
            .admin-sidebar-toggle-btn:hover {
                background: rgba(255, 255, 255, 0.08);
            }
            .admin-sidebar {
                position: fixed;
                top: 80px;
                left: -300px;
                bottom: 0;
                width: 280px;
                height: calc(100vh - 80px);
                z-index: 999;
                transition: left 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                background: var(--color-bg-dark);
                border-right: 1px solid rgba(255, 255, 255, 0.05);
            }
            .admin-sidebar.active {
                left: 0;
            }
            .admin-sidebar-overlay.active {
                display: block;
            }
            .admin-sidebar .glass-card {
                height: 100%;
                border: none;
                border-radius: 0;
                background: transparent;
                box-shadow: none;
            }
        }
    </style>
</head>
<body style="cursor: default;">

    <!-- Simplified Header for Admin Area -->
    <header class="navbar-header scrolled">
        <div class="container navbar-container">
            <div style="display: flex; align-items: center;">
                <button class="admin-sidebar-toggle-btn" id="adminSidebarToggle" type="button" aria-label="Toggle Sidebar" style="margin-right: 12px;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display: block;"><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>
                </button>
                <a href="<?php echo BASE_URL; ?>admin/dashboard.php" class="logo-link" style="display: flex; align-items: center; gap: 10px; text-decoration: none;">
                    <span style="font-family: var(--font-heading); font-size: 1.3rem; font-weight: 800; color: #ffffff; letter-spacing: -0.5px; line-height: 1;">Web<span style="color: var(--color-accent);">Falx</span></span>
                    <span style="font-size: 0.75rem; font-weight: 800; color: var(--color-accent); text-transform: uppercase; letter-spacing: 1px; background: rgba(6,182,212,0.12); padding: 2px 8px; border-radius: 4px; border: 1px solid rgba(6,182,212,0.25);">Admin</span>
                </a>
            </div>
            <div>
                <a href="<?php echo BASE_URL; ?>" target="_blank" class="btn btn-secondary" style="padding: 0.4rem 1rem; font-size: 0.8rem;">View Website</a>
                <a href="<?php echo BASE_URL; ?>admin/logout.php" class="btn btn-primary" style="padding: 0.4rem 1rem; font-size: 0.8rem; background: var(--color-danger); box-shadow: none; margin-left: 0.5rem;">Sign Out</a>
            </div>
        </div>
    </header>

    <div class="admin-sidebar-overlay" id="adminSidebarOverlay"></div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var toggleBtn = document.getElementById('adminSidebarToggle');
            var sidebar = document.querySelector('.admin-sidebar');
            var overlay = document.getElementById('adminSidebarOverlay');

            if (sidebar) {
                var STORAGE_KEY = 'admin_sidebar_scroll_top';

                function saveSidebarScroll() {
                    if (sidebar) {
                        try {
                            sessionStorage.setItem(STORAGE_KEY, sidebar.scrollTop.toString());
                        } catch (e) {}
                    }
                }

                // Restore saved scroll position from sessionStorage
                try {
                    var savedScroll = sessionStorage.getItem(STORAGE_KEY);
                    if (savedScroll !== null) {
                        sidebar.scrollTop = parseInt(savedScroll, 10);
                    }
                } catch (e) {}

                // Ensure active link remains visible inside the sidebar viewport
                var activeLink = sidebar.querySelector('a.active');
                if (activeLink) {
                    var sidebarRect = sidebar.getBoundingClientRect();
                    var activeRect = activeLink.getBoundingClientRect();

                    if (activeRect.top < sidebarRect.top || activeRect.bottom > sidebarRect.bottom) {
                        activeLink.scrollIntoView({ block: 'nearest', behavior: 'instant' });
                        saveSidebarScroll();
                    }
                }

                // Event listeners to save scroll state
                var links = sidebar.querySelectorAll('a');
                links.forEach(function(link) {
                    link.addEventListener('click', function() {
                        saveSidebarScroll();
                        if (window.innerWidth <= 1024 && toggleBtn && overlay) {
                            sidebar.classList.remove('active');
                            overlay.classList.remove('active');
                        }
                    });
                });

                var scrollTimeout;
                sidebar.addEventListener('scroll', function() {
                    clearTimeout(scrollTimeout);
                    scrollTimeout = setTimeout(saveSidebarScroll, 100);
                });

                window.addEventListener('beforeunload', saveSidebarScroll);

                if (toggleBtn && overlay) {
                    function toggleSidebar() {
                        sidebar.classList.toggle('active');
                        overlay.classList.toggle('active');
                    }
                    toggleBtn.addEventListener('click', toggleSidebar);
                    overlay.addEventListener('click', toggleSidebar);
                }
            }
        });
    </script>

    <main class="page-content" style="padding-top: 80px; min-height: calc(100vh - 80px);">
        <div class="container admin-dashboard-container">
            <div class="admin-layout-grid">
                
                <!-- Administration Sidebar Navigation -->
                <aside class="admin-sidebar">
                    <div class="glass-card">
                        <ul class="admin-sidebar-menu">
                            <li class="menu-category-title">📊 Main Overview</li>
                            <li><a href="dashboard.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">Console Overview</a></li>

                            <li class="menu-category-title">🌐 Website Content</li>
                            <li><a href="settings.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'settings.php' ? 'active' : ''; ?>">General Settings</a></li>
                            <li><a href="hero-settings.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'hero-settings.php' ? 'active' : ''; ?>">Homepage & Hero</a></li>
                            <li><a href="section-manager.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'section-manager.php' ? 'active' : ''; ?>">Layout Sections</a></li>
                            <li><a href="menu-manager.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'menu-manager.php' ? 'active' : ''; ?>">Navigation Menu</a></li>
                            <li><a href="manage-about.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'manage-about.php' ? 'active' : ''; ?>">About Us Content</a></li>

                            <li class="menu-category-title">💼 Services & Portfolio</li>
                            <li><a href="manage-services.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'manage-services.php' ? 'active' : ''; ?>">Services List</a></li>
                            <li><a href="manage-categories.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'manage-categories.php' ? 'active' : ''; ?>">Service Categories</a></li>
                            <li><a href="manage-portfolio.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'manage-portfolio.php' ? 'active' : ''; ?>">Portfolio Projects</a></li>
                            <li><a href="manage-portfolio-categories.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'manage-portfolio-categories.php' ? 'active' : ''; ?>">Portfolio Categories</a></li>
                            <li><a href="manage-process.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'manage-process.php' ? 'active' : ''; ?>">Workflow Process</a></li>
                            <li><a href="manage-testimonials.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'manage-testimonials.php' ? 'active' : ''; ?>">Testimonials</a></li>
                            <li><a href="manage-logos.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'manage-logos.php' ? 'active' : ''; ?>">Client Logos</a></li>
                            <li><a href="manage-faqs.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'manage-faqs.php' ? 'active' : ''; ?>">FAQs Accordion</a></li>

                            <li class="menu-category-title">📝 Blog & Media</li>
                            <li><a href="manage-blogs.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'manage-blogs.php' ? 'active' : ''; ?>">Blog CMS</a></li>
                            <li><a href="manage-media.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'manage-media.php' ? 'active' : ''; ?>">Media Manager</a></li>

                            <li class="menu-category-title">📈 Leads & Clients</li>
                            <li><a href="manage-leads.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'manage-leads.php' ? 'active' : ''; ?>">Leads Pipeline</a></li>
                            <li><a href="manage-inquiries.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'manage-inquiries.php' ? 'active' : ''; ?>">Service Inquiries</a></li>
                            <li><a href="manage-clients.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'manage-clients.php' ? 'active' : ''; ?>">Client Portal</a></li>

                            <li class="menu-category-title">🎯 Marketing & Appearance</li>
                            <li><a href="seo-manager.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'seo-manager.php' ? 'active' : ''; ?>">SEO & Redirects</a></li>
                            <li><a href="theme-settings.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'theme-settings.php' ? 'active' : ''; ?>">Theme & Styling</a></li>

                            <li class="menu-category-title">⚙️ System & Advanced</li>
                            <li><a href="manage-contact-settings.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'manage-contact-settings.php' ? 'active' : ''; ?>">Email & SMTP Settings</a></li>
                            <li><a href="manage-automation.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'manage-automation.php' ? 'active' : ''; ?>">Business Automation</a></li>
                            <li><a href="performance-settings.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'performance-settings.php' ? 'active' : ''; ?>">System Health & Logs</a></li>
                            <li><a href="backup-manager.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'backup-manager.php' ? 'active' : ''; ?>">Database Backups</a></li>
                            <li><a href="activity-logs.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'activity-logs.php' ? 'active' : ''; ?>">Activity Audit Logs</a></li>
                            <li><a href="manage-users.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'manage-users.php' ? 'active' : ''; ?>">Admin User Seats</a></li>

                            <li class="menu-category-title">👤 Account</li>
                            <li><a href="change-password.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'change-password.php' ? 'active' : ''; ?>">Update Password</a></li>
                        </ul>
                    </div>
                </aside>
                
                <!-- Right Side Admin workspace -->
                <section class="admin-main reveal">
                    <div class="glass-card admin-content-box">
                        <?php display_flash_messages(); ?>
