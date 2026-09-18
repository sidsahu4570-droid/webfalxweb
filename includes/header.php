<?php
/**
 * WebFalx Header Component
 * Global document wrapper with dynamic SEO configurations, loading overlays, and navigation
 */

require_once __DIR__ . '/functions.php';

// Generate SEO data using whatever override the parent page sets
$seo = get_seo_data($page_seo ?? []);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    
    <!-- Core SEO Meta Tags -->
    <title><?php echo esc($seo['title']); ?></title>
    <meta name="description" content="<?php echo esc($seo['description']); ?>">
    <?php if (!empty($seo['keywords'])): ?>
    <meta name="keywords" content="<?php echo esc($seo['keywords']); ?>">
    <?php endif; ?>
    
    <!-- Canonical Reference -->
    <link rel="canonical" href="<?php echo esc_attr($seo['canonical']); ?>">
    
    <!-- Open Graph (Facebook / LinkedIn) Meta tags -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?php echo esc($seo['title']); ?>">
    <meta property="og:description" content="<?php echo esc($seo['description']); ?>">
    <meta property="og:image" content="<?php echo esc_attr($seo['og_image']); ?>">
    <meta property="og:url" content="<?php echo esc_attr($seo['canonical']); ?>">
    <meta property="og:site_name" content="<?php echo esc(APP_NAME); ?>">
    
    <!-- Twitter Card Meta tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo esc($seo['title']); ?>">
    <meta name="twitter:description" content="<?php echo esc($seo['description']); ?>">
    <meta name="twitter:image" content="<?php echo esc_attr($seo['og_image']); ?>">
    
    <!-- Favicon & Brand Icons -->
    <link rel="icon" type="image/png" href="<?php echo BASE_URL; ?>assets/images/favicon.png">
    <link rel="apple-touch-icon" href="<?php echo BASE_URL; ?>assets/images/logo-icon.png">
    
    <!-- Fonts - Luxury Typography Integration -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Outfit:wght@400;500;600;700;800&display=swap">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Stylesheets with dynamic cache-busting -->
    <?php
    $style_v = file_exists(__DIR__ . '/../assets/css/style.css') ? filemtime(__DIR__ . '/../assets/css/style.css') : '2.1.0';
    $anim_v  = file_exists(__DIR__ . '/../assets/css/animations.css') ? filemtime(__DIR__ . '/../assets/css/animations.css') : '2.1.0';
    $cp_css_v = file_exists(__DIR__ . '/../assets/css/country-picker.css') ? filemtime(__DIR__ . '/../assets/css/country-picker.css') : '2.1.0';
    ?>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css?v=<?php echo $style_v; ?>">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/animations.css?v=<?php echo $anim_v; ?>">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/country-picker.css?v=<?php echo $cp_css_v; ?>">
    
    <!-- Dynamic Theme Styling variables injection & Critical Navigation Styles -->
    <style>
        :root {
            --color-primary: <?php echo esc(get_setting('theme_color_primary', '#2563eb')); ?>;
            --color-secondary: <?php echo esc(get_setting('theme_color_secondary', '#7c3aed')); ?>;
            --color-accent: <?php echo esc(get_setting('theme_color_accent', '#06b6d4')); ?>;
            --color-bg-dark: <?php echo esc(get_setting('theme_color_bg_dark', '#0f172a')); ?>;
            --font-body: <?php echo esc(get_setting('theme_font_family', 'Inter, sans-serif')); ?>;
            --radius-md: <?php echo esc(get_setting('theme_border_radius', '0.5rem')); ?>;
            --transition-medium: <?php echo esc(get_setting('theme_animation_speed', '0.3s')); ?>;
        }

        /* Critical Dropdown & Navigation Alignment Isolation */
        @media (min-width: 1025px) {
            .nav-menu {
                display: flex;
                align-items: center;
                list-style: none;
                gap: var(--spacing-md);
                margin: 0;
                padding: 0;
            }
            .nav-menu > li {
                display: flex;
                align-items: center;
                margin: 0;
                padding: 0;
            }
            .nav-item-dropdown:hover .nav-mega-menu,
            .nav-item-dropdown:focus-within .nav-mega-menu {
                opacity: 1;
                visibility: visible;
                transform: translateX(-50%) translateY(0);
                pointer-events: auto;
            }
        }

        .nav-link {
            font-family: var(--font-heading);
            font-weight: 500;
            font-size: 0.95rem;
            color: var(--color-text-secondary-dark);
            position: relative;
            padding: 0.5rem 0;
            display: inline-flex;
            align-items: center;
            line-height: 1.2;
            vertical-align: middle;
            text-decoration: none;
        }
        .nav-item-dropdown {
            position: relative;
            display: flex;
            align-items: center;
            margin: 0;
            padding: 0;
        }
        .nav-dropdown-icon {
            display: inline-block;
            vertical-align: middle;
            margin-left: 5px;
            transition: transform 0.2s ease;
        }
        .nav-item-dropdown:hover .nav-dropdown-icon {
            transform: rotate(180deg);
        }
        .nav-mega-menu {
            position: absolute;
            top: calc(100% + 10px);
            left: 50%;
            transform: translateX(-50%) translateY(8px);
            width: 720px;
            max-width: 90vw;
            background: rgba(15, 23, 42, 0.98);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(6, 182, 212, 0.3);
            border-radius: 12px;
            padding: 1.25rem;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.7), 0 0 30px rgba(6, 182, 212, 0.12);
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transition: opacity 0.25s ease, transform 0.25s ease, visibility 0.25s ease;
            z-index: 99999;
            text-align: left;
        }
        /* Invisible Hover Bridge between link and mega menu card */
        .nav-mega-menu::before {
            content: '';
            position: absolute;
            top: -20px;
            left: 0;
            right: 0;
            height: 20px;
            background: transparent;
            display: block;
        }
        .mega-menu-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1rem;
        }
        .mega-column {
            display: flex;
            flex-direction: column;
        }
        .mega-column h4 {
            font-family: 'Outfit', sans-serif;
            font-size: 0.75rem;
            font-weight: 800;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: var(--color-accent);
            margin: 0 0 0.6rem 0;
            padding-bottom: 0.35rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }
        .mega-column ul {
            list-style: none !important;
            padding: 0 !important;
            margin: 0 !important;
            display: flex;
            flex-direction: column;
            gap: 0.4rem;
        }
        .mega-column ul li {
            list-style: none !important;
            margin: 0 !important;
            padding: 0 !important;
        }
        .mega-column ul li a {
            font-size: 0.8rem;
            color: #cbd5e1;
            text-decoration: none;
            transition: color 0.2s ease, padding-left 0.2s ease;
            display: block;
            white-space: nowrap;
        }
        .mega-column ul li a:hover {
            color: #ffffff;
            padding-left: 4px;
        }
        .mega-menu-footer {
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            margin-top: 1rem;
            padding-top: 0.75rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.75rem;
            color: #94a3b8;
        }
        .mega-menu-footer a {
            color: var(--color-accent);
            font-weight: 700;
            text-decoration: none;
        }
        @media (max-width: 1024px) {
            .nav-menu {
                display: none;
                position: absolute;
                top: calc(100% + 0.85rem);
                left: 0;
                right: 0;
                flex-direction: column;
                gap: 0.25rem;
                padding: 0.75rem;
                margin: 0;
                background: rgba(15, 23, 42, 0.98);
                backdrop-filter: blur(20px);
                -webkit-backdrop-filter: blur(20px);
                border: 1px solid rgba(6, 182, 212, 0.3);
                border-radius: 12px;
                box-shadow: 0 20px 50px rgba(0, 0, 0, 0.7);
                z-index: 9999;
            }
            .nav-menu.active {
                display: flex !important;
            }
            .nav-item-dropdown {
                flex-direction: column;
                align-items: flex-start;
                width: 100%;
            }
            .nav-mega-menu {
                position: static;
                width: 100%;
                max-width: 100%;
                transform: none !important;
                display: none;
                opacity: 1;
                visibility: visible;
                pointer-events: auto;
                box-shadow: none;
                background: rgba(15, 23, 42, 0.6);
                border: 1px solid rgba(255, 255, 255, 0.08);
                padding: 0.75rem;
                margin-top: 0.35rem;
            }
            .nav-item-dropdown.mobile-open .nav-mega-menu {
                display: block !important;
            }
            .mega-menu-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 0.75rem;
            }
        }
        @media (max-width: 580px) {
            .mega-menu-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
    
    <!-- Schema.org Structured Data Hook (JSON-LD) -->
    <?php
    $schemaJson = get_setting('schema_organization_json');
    if (!empty($schemaJson)):
    ?>
    <script type="application/ld+json">
        <?php echo $schemaJson; // Output raw schema json since it is controlled database admin content ?>
    </script>
    <?php endif; ?>
    <!-- Meta Pixel Code -->
    <script>
    !function(f,b,e,v,n,t,s)
    {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
    n.callMethod.apply(n,arguments):n.queue.push(arguments)};
    if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
    n.queue=[];t=b.createElement(e);t.async=!0;
    t.src=v;s=b.getElementsByTagName(e)[0];
    s.parentNode.insertBefore(t,s)}(window, document,'script',
    'https://connect.facebook.net/en_US/fbevents.js');
    fbq('init', '1351725287090825');
    fbq('track', 'PageView');
    </script>
    <noscript><img height="1" width="1" style="display:none"
    src="https://www.facebook.com/tr?id=1351725287090825&ev=PageView&noscript=1"
    alt="Meta Pixel" /></noscript>
    <!-- End Meta Pixel Code -->
</head>
<body>

    <!-- 2. Premium Page Loader -->
    <div class="page-loader">
        <div class="loader-inner">
            <div class="loader-logo">
                <span style="font-family: var(--font-heading); font-size: 2rem; font-weight: 800; color: #ffffff; letter-spacing: -0.5px;">Web<span style="color: var(--color-accent);">Falx</span></span>
            </div>
            <div class="loader-bar">
                <div class="loader-progress"></div>
            </div>
        </div>
    </div>

    <!-- 3. Ambient Background Gradient Blobs Wrapper to prevent horizontal overflow -->
    <div class="gradient-blobs-wrapper" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; overflow: hidden; pointer-events: none; z-index: 0;">
        <div class="gradient-blob blob-primary"></div>
        <div class="gradient-blob blob-secondary"></div>
        <div class="gradient-blob blob-accent"></div>
    </div>

    <!-- 4. Global Navigation Header -->
    <?php require_once __DIR__ . '/navbar.php'; ?>
    
    <!-- Page Body Wrapper (closed in footer) -->
    <main class="page-content" style="padding-top: 80px; min-height: calc(100vh - 80px);">
