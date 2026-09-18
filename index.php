<?php
/**
 * WebFalx Homepage
 * Fully Dynamic, 4-Pillar Digital Solutions Architecture (Web, Mobile Apps, Custom CRM/Software, Social Media Growth)
 * Integrated with Admin & Database
 */

require_once __DIR__ . '/includes/functions.php';

// 1. Fetch active sections in display order
$active_sections = [];
if ($db !== null) {
    try {
        $stmt = $db->prepare("SELECT section_key FROM homepage_sections WHERE is_active = 1 ORDER BY display_order ASC");
        $stmt->execute();
        $active_sections = $stmt->fetchAll(PDO::FETCH_COLUMN);
    } catch (PDOException $e) {
        error_log("Failed to fetch homepage sections layout: " . $e->getMessage());
    }
}

// Fallback order in case database connection fails
if (empty($active_sections)) {
    $active_sections = ['hero', 'capability_strip', 'services', 'ecosystem', 'why_choose', 'industries', 'technologies', 'process', 'portfolio', 'stats', 'testimonials', 'faq', 'blog', 'cta'];
} else {
    // Ensure new sections are integrated into active layout if missing
    if (!in_array('capability_strip', $active_sections)) {
        array_splice($active_sections, 2, 0, 'capability_strip');
    }
    if (!in_array('ecosystem', $active_sections)) {
        $srv_index = array_search('services', $active_sections);
        array_splice($active_sections, ($srv_index !== false ? $srv_index + 1 : 4), 0, 'ecosystem');
    }
    if (!in_array('industries', $active_sections)) {
        $wc_index = array_search('why_choose', $active_sections);
        array_splice($active_sections, ($wc_index !== false ? $wc_index + 1 : 6), 0, 'industries');
    }
    if (!in_array('technologies', $active_sections)) {
        $ind_index = array_search('industries', $active_sections);
        array_splice($active_sections, ($ind_index !== false ? $ind_index + 1 : 7), 0, 'technologies');
    }
}
$active_sections = array_values(array_diff($active_sections, ['trust_bar']));

// Page Specific SEO Configurations
$page_seo = [
    'title' => get_setting('site_title', 'WebFalx | Websites, Mobile Apps, Custom CRM & Social Media Growth'),
    'description' => get_setting('site_description', 'WebFalx builds complete digital infrastructure: custom websites, mobile apps, custom software/CRM, and high-ROI social media growth engines.')
];

require_once __DIR__ . '/includes/header.php';
?>

<?php
// Loop through and render each active section dynamically
foreach ($active_sections as $section_key) {
    switch ($section_key) {
        
        // ==========================================
        // HERO SECTION
        // ==========================================
        case 'hero':
            $hero = get_content_block('hero_section', [
                'title' => 'Websites, Apps, Business Systems & Digital Growth',
                'subtitle' => 'DIGITAL INFRASTRUCTURE & SCALING',
                'content' => 'WebFalx combines custom engineering, intelligent business software, and performance social media marketing to build, automate, and grow your digital presence.'
            ]);
            $hero_title = $hero['title'];
            $hero_subtitle = $hero['subtitle'];
            $hero_content = $hero['content'];
            
            // Fetch typing animation terms
            $typing_terms_raw = get_setting('hero_typing_terms', 'Real Estate Businesses,Growing Startups,Clinics & Healthcare,E-commerce Brands,Corporate Enterprises');
            $typing_terms_array = array_map('trim', explode(',', $typing_terms_raw));
            $typing_terms_json = json_encode($typing_terms_array);
            $first_typing_term = $typing_terms_array[0] ?? 'Real Estate Businesses';
            
            // Find longest term to serve as the sizing ghost
            $longest_typing_term = $typing_terms_array[0] ?? 'Corporate Enterprises';
            foreach ($typing_terms_array as $term) {
                if (mb_strlen($term) > mb_strlen($longest_typing_term)) {
                    $longest_typing_term = $term;
                }
            }
            ?>
            <section id="hero" class="section hero-section" style="padding: var(--spacing-xl) 0 var(--spacing-md) 0; overflow: hidden; display: flex; align-items: center;">
                <div class="container hero-container" style="position: relative; z-index: 2;">
                    <div class="hero-grid-layout">
                        <!-- Left Hero Column -->
                        <div class="hero-left reveal-left">
                            <span class="hero-badge">
                                ⚡ WEBSITES • APPS • SOFTWARE • GROWTH
                            </span>
                            
                            <h1 class="hero-main-title">
                                <span class="hero-title-main">
                                    <span class="hero-title-part1">Websites, Apps, Business</span>
                                    <span class="hero-title-part2">Systems, &amp; Digital Growth</span>
                                </span>
                                <div class="hero-audience">
                                    <span class="hero-for">Digital Solutions for</span>
                                    <div class="hero-audience-grid">
                                        <!-- Invisible Sizing Ghost Container: Locks maximum width & height for all phrases at 0ms -->
                                        <div class="hero-audience-ghost-container" aria-hidden="true">
                                            <?php foreach ($typing_terms_array as $term): ?>
                                                <div class="hero-ghost-item">
                                                    <span class="gradient-text"><?php echo esc($term); ?></span><span class="typed-cursor">|</span>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>

                                        <!-- Visible Typing Component layered in exact same grid cell -->
                                        <div class="hero-audience-visible">
                                            <span id="typing-text" class="gradient-text" data-words="<?php echo esc_attr($typing_terms_json); ?>"><?php echo esc($first_typing_term); ?></span><span class="typed-cursor">|</span>
                                        </div>
                                    </div>
                                </div>
                            </h1>
                            
                            <p style="font-size: 1.1rem; line-height: 1.6; margin-bottom: var(--spacing-md); max-width: 520px; color: var(--color-text-secondary-dark);">
                                <?php echo esc($hero_content); ?>
                            </p>
                            
                            <!-- Trust Badges & Ratings -->
                            <div style="display: flex; flex-wrap: wrap; gap: var(--spacing-md); align-items: center; margin-bottom: var(--spacing-md);">

                                <div style="font-size: 0.85rem; color: var(--color-text-secondary-dark);">
                                    <strong style="color: #ffffff; font-size: 0.95rem;">150+</strong> Solutions Deployed
                                </div>
                                <div style="width: 1px; height: 20px; background: rgba(255,255,255,0.1);"></div>
                                <div style="font-size: 0.85rem; color: var(--color-accent); font-weight: 600;">
                                    One Digital Partner
                                </div>
                            </div>
                            
                            <div style="display: flex; gap: var(--spacing-sm); flex-wrap: wrap;">
                                <a href="<?php echo BASE_URL; ?>contact.php" class="btn btn-primary">Tell Us What You Need</a>
                                <a href="tel:<?php echo esc_attr(APP_PHONE); ?>" class="btn btn-secondary">Call: <?php echo esc(APP_PHONE); ?></a>
                            </div>
                        </div>

                        <!-- Right Column (Connected Digital Ecosystem Visual Elements) -->
                        <div class="hero-right reveal-right" style="position: relative; min-height: 400px;">
                            <!-- Premium 3D Multi-Solution Frame -->
                            <div class="glass-card card-3d" style="padding: 1.25rem; position: relative; z-index: 5; box-shadow: var(--shadow-glass); border-color: rgba(6,182,212,0.25);">
                                <!-- Top Bar -->
                                <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid rgba(255, 255, 255, 0.08); padding-bottom: 0.5rem; margin-bottom: 0.75rem;">
                                    <div style="display: flex; gap: 6px;">
                                        <span style="width: 8px; height: 8px; border-radius: 50%; background: var(--color-danger);"></span>
                                        <span style="width: 8px; height: 8px; border-radius: 50%; background: var(--color-warning);"></span>
                                        <span style="width: 8px; height: 8px; border-radius: 50%; background: var(--color-success);"></span>
                                    </div>
                                    <span style="font-size: 0.7rem; color: var(--color-accent); font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px;">WebFalx Digital Suite</span>
                                </div>

                                <!-- 4 Solution Pills -->
                                <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 8px; margin-bottom: 12px;">
                                    <div style="background: rgba(37,99,235,0.12); border: 1px solid rgba(37,99,235,0.3); border-radius: var(--radius-sm); padding: 8px 10px;">
                                        <div style="font-size: 0.68rem; color: #93c5fd; font-weight: 700;">🌐 WEB &amp; STORE</div>
                                        <div style="font-size: 0.8rem; font-weight: 800; color: #ffffff;">99.8% Speed &amp; CRO</div>
                                    </div>
                                    <div style="background: rgba(124,58,237,0.12); border: 1px solid rgba(124,58,237,0.3); border-radius: var(--radius-sm); padding: 8px 10px;">
                                        <div style="font-size: 0.68rem; color: #c084fc; font-weight: 700;">📱 MOBILE APPS</div>
                                        <div style="font-size: 0.8rem; font-weight: 800; color: #ffffff;">iOS + Android Native</div>
                                    </div>
                                    <div style="background: rgba(6,182,212,0.12); border: 1px solid rgba(6,182,212,0.3); border-radius: var(--radius-sm); padding: 8px 10px;">
                                        <div style="font-size: 0.68rem; color: #67e8f9; font-weight: 700;">⚙️ CUSTOM CRM</div>
                                        <div style="font-size: 0.8rem; font-weight: 800; color: #ffffff;">Automated Pipeline</div>
                                    </div>
                                    <div style="background: rgba(16,185,129,0.12); border: 1px solid rgba(16,185,129,0.3); border-radius: var(--radius-sm); padding: 8px 10px;">
                                        <div style="font-size: 0.68rem; color: #86efac; font-weight: 700;">🚀 SOCIAL &amp; ADS</div>
                                        <div style="font-size: 0.8rem; font-weight: 800; color: #ffffff;">Continuous Inquiries</div>
                                    </div>
                                </div>

                                <!-- Connected Activity Graph -->
                                <svg viewBox="0 0 300 95" style="width: 100%; height: auto; display: block; overflow: visible;">
                                    <defs>
                                        <linearGradient id="gradient-chart" x1="0" y1="0" x2="0" y2="1">
                                            <stop offset="0%" stop-color="var(--color-accent)" stop-opacity="0.35"/>
                                            <stop offset="100%" stop-color="var(--color-accent)" stop-opacity="0"/>
                                        </linearGradient>
                                    </defs>
                                    <path d="M 0,85 L 30,65 L 70,75 L 120,40 L 170,55 L 220,25 L 260,35 L 300,10 L 300,95 L 0,95 Z" fill="url(#gradient-chart)"/>
                                    <path d="M 0,85 L 30,65 L 70,75 L 120,40 L 170,55 L 220,25 L 260,35 L 300,10" fill="none" stroke="var(--color-accent)" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <circle cx="120" cy="40" r="3.5" fill="var(--color-primary)"/>
                                    <circle cx="220" cy="25" r="3.5" fill="var(--color-secondary)"/>
                                    <circle cx="300" cy="10" r="4.5" fill="var(--color-accent)" class="pulse-element"/>
                                </svg>

                                <div style="border-top: 1px solid rgba(255,255,255,0.06); padding-top: 8px; margin-top: 8px; display: flex; justify-content: space-between; font-size: 0.72rem; color: #94a3b8;">
                                    <span>One Connected Business System</span>
                                    <strong style="color: #10b981;">● All Systems Operational</strong>
                                </div>
                            </div>
                            <!-- Background glow blobs -->
                            <div style="position: absolute; width: 150px; height: 150px; background: radial-gradient(circle, rgba(124,58,237,0.3) 0%, rgba(0,0,0,0) 70%); top: -20px; right: 0; z-index: 1; pointer-events: none;"></div>
                            <div style="position: absolute; width: 160px; height: 160px; background: radial-gradient(circle, rgba(6,182,212,0.2) 0%, rgba(0,0,0,0) 70%); bottom: -40px; left: 0; z-index: 1; pointer-events: none;"></div>
                        </div>
                    </div>
                </div>
            </section>
            <?php
            break;



        // ==========================================
        // 2. CAPABILITY STATEMENT (From Digital Presence to Digital Infrastructure)
        // ==========================================
        case 'capability_strip':
            ?>
            <section class="section capability-strip-section" style="padding: 2.5rem 0; background: radial-gradient(circle at center, rgba(37, 99, 235, 0.08) 0%, rgba(15, 23, 42, 0) 70%);">
                <div class="container" style="max-width: 860px; text-align: center;">
                    <div style="font-size: 0.8rem; font-weight: 800; color: var(--color-accent); letter-spacing: 2px; text-transform: uppercase; margin-bottom: 0.5rem;">
                        WEBSITE • APP • SOFTWARE • GROWTH
                    </div>
                    <h2 style="font-size: clamp(1.8rem, 3.8vw, 2.5rem); margin: 0 0 0.75rem 0; line-height: 1.2;">
                        From Digital Presence to Digital Infrastructure.
                    </h2>
                    <p style="font-size: 1.05rem; line-height: 1.6; color: var(--color-text-secondary-dark); margin: 0 auto; max-width: 720px;">
                        Whether you need a high-converting website, custom mobile app, tailored CRM, or a complete social media growth system — WebFalx builds the technology and marketing around your business.
                    </p>
                </div>
            </section>
            <?php
            break;

        // ==========================================
        // 3. FOUR MAJOR SERVICE CATEGORIES ("WHAT WE BUILD")
        // ==========================================
        case 'services':
            ?>
            <section id="services" class="section services-section" style="background: #090e1a; border-top: var(--border-glass); border-bottom: var(--border-glass);">
                <div class="container reveal">
                    <div style="text-align: center; max-width: 780px; margin: 0 auto 3rem auto;">
                        <span style="font-family: var(--font-heading); font-size: 0.8rem; font-weight: 700; color: var(--color-accent); letter-spacing: 2px; text-transform: uppercase;">WHAT WE BUILD</span>
                        <h2 style="margin-top: 0.5rem; line-height: 1.2; font-size: clamp(1.8rem, 3.8vw, 2.6rem);">
                            Everything Your Business Needs to Go Digital.
                        </h2>
                        <p style="color: var(--color-text-secondary-dark); font-size: 1.05rem; margin-top: 0.5rem; line-height: 1.5;">
                            From your first website to a complete business app, CRM and growth engine — we design, build and scale digital systems around your business.
                        </p>
                    </div>
                    
                    <div class="grid grid-2" style="gap: 1.75rem; align-items: stretch;">
                        
                        <!-- 01 — WEBSITES & E-COMMERCE -->
                        <div class="glass-card glow-card" style="padding: 2rem; border-radius: var(--radius-md); display: flex; flex-direction: column; justify-content: space-between; border-top: 3px solid var(--color-primary);">
                            <div>
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.75rem;">
                                    <span style="font-size: 0.8rem; font-weight: 800; color: var(--color-primary); letter-spacing: 1px;">01 — WEB SOLUTIONS</span>
                                    <span style="background: rgba(37,99,235,0.15); color: #93c5fd; font-size: 0.7rem; font-weight: 700; padding: 2px 8px; border-radius: 4px;">High Conversion</span>
                                </div>

                                <h3 style="font-size: 1.45rem; margin-bottom: 0.5rem; color: #ffffff;">Websites &amp; E-commerce</h3>
                                <p style="font-size: 0.92rem; line-height: 1.55; color: var(--color-text-secondary-dark); margin-bottom: 1.25rem;">
                                    High-performance websites, stores and conversion-focused digital experiences built around your business.
                                </p>

                                <div style="display: flex; flex-wrap: wrap; gap: 6px; margin-bottom: 1.25rem;">
                                    <span style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08); font-size: 0.75rem; color: #cbd5e1; padding: 3px 8px; border-radius: 4px;">Business Websites</span>
                                    <span style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08); font-size: 0.75rem; color: #cbd5e1; padding: 3px 8px; border-radius: 4px;">Real Estate Websites</span>
                                    <span style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08); font-size: 0.75rem; color: #cbd5e1; padding: 3px 8px; border-radius: 4px;">E-commerce</span>
                                    <span style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08); font-size: 0.75rem; color: #cbd5e1; padding: 3px 8px; border-radius: 4px;">Shopify</span>
                                    <span style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08); font-size: 0.75rem; color: #cbd5e1; padding: 3px 8px; border-radius: 4px;">Landing Pages</span>
                                    <span style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08); font-size: 0.75rem; color: #cbd5e1; padding: 3px 8px; border-radius: 4px;">Website Redesign</span>
                                    <span style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08); font-size: 0.75rem; color: #cbd5e1; padding: 3px 8px; border-radius: 4px;">SEO Ready</span>
                                    <span style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08); font-size: 0.75rem; color: #cbd5e1; padding: 3px 8px; border-radius: 4px;">Lead Generation</span>
                                </div>
                            </div>

                            <div style="border-top: 1px solid rgba(255,255,255,0.06); padding-top: 1rem;">
                                <a href="<?php echo BASE_URL; ?>services.php#web-dev" style="font-size: 0.85rem; font-weight: 700; color: var(--color-primary); text-transform: uppercase; letter-spacing: 0.5px; display: inline-flex; align-items: center; gap: 4px;">
                                    Explore Web Development &rarr;
                                </a>
                            </div>
                        </div>

                        <!-- 02 — MOBILE APP DEVELOPMENT -->
                        <div class="glass-card glow-card" style="padding: 2rem; border-radius: var(--radius-md); display: flex; flex-direction: column; justify-content: space-between; border-top: 3px solid var(--color-secondary);">
                            <div>
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.75rem;">
                                    <span style="font-size: 0.8rem; font-weight: 800; color: var(--color-secondary); letter-spacing: 1px;">02 — MOBILE APPS</span>
                                    <span style="background: rgba(124,58,237,0.15); color: #c084fc; font-size: 0.7rem; font-weight: 700; padding: 2px 8px; border-radius: 4px;">iOS &amp; Android</span>
                                </div>

                                <h3 style="font-size: 1.45rem; margin-bottom: 0.5rem; color: #ffffff;">Mobile App Development</h3>
                                <p style="font-size: 0.92rem; line-height: 1.55; color: var(--color-text-secondary-dark); margin-bottom: 1.25rem;">
                                    Custom mobile applications designed around your customers, team and business workflow.
                                </p>

                                <div style="display: flex; flex-wrap: wrap; gap: 6px; margin-bottom: 1rem;">
                                    <span style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08); font-size: 0.75rem; color: #cbd5e1; padding: 3px 8px; border-radius: 4px;">Android Apps</span>
                                    <span style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08); font-size: 0.75rem; color: #cbd5e1; padding: 3px 8px; border-radius: 4px;">iOS Apps</span>
                                    <span style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08); font-size: 0.75rem; color: #cbd5e1; padding: 3px 8px; border-radius: 4px;">Cross-Platform</span>
                                    <span style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08); font-size: 0.75rem; color: #cbd5e1; padding: 3px 8px; border-radius: 4px;">Customer Apps</span>
                                    <span style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08); font-size: 0.75rem; color: #cbd5e1; padding: 3px 8px; border-radius: 4px;">Booking Apps</span>
                                    <span style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08); font-size: 0.75rem; color: #cbd5e1; padding: 3px 8px; border-radius: 4px;">Marketplace Apps</span>
                                    <span style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08); font-size: 0.75rem; color: #cbd5e1; padding: 3px 8px; border-radius: 4px;">Delivery Apps</span>
                                    <span style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08); font-size: 0.75rem; color: #cbd5e1; padding: 3px 8px; border-radius: 4px;">Real Estate Apps</span>
                                </div>

                                <div style="font-size: 0.72rem; color: #94a3b8; margin-bottom: 0.5rem;">
                                    <em>* Technology depends on requirements (Flutter, React Native, Kotlin, Swift, APIs, Firebase).</em>
                                </div>
                            </div>

                            <div style="border-top: 1px solid rgba(255,255,255,0.06); padding-top: 1rem;">
                                <a href="<?php echo BASE_URL; ?>services.php#mobile-apps" style="font-size: 0.85rem; font-weight: 700; color: var(--color-secondary); text-transform: uppercase; letter-spacing: 0.5px; display: inline-flex; align-items: center; gap: 4px;">
                                    Build My App &rarr;
                                </a>
                            </div>
                        </div>

                        <!-- 03 — CUSTOM SOFTWARE & CRM -->
                        <div class="glass-card glow-card" style="padding: 2rem; border-radius: var(--radius-md); display: flex; flex-direction: column; justify-content: space-between; border-top: 3px solid var(--color-accent);">
                            <div>
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.75rem;">
                                    <span style="font-size: 0.8rem; font-weight: 800; color: var(--color-accent); letter-spacing: 1px;">03 — BUSINESS SYSTEMS</span>
                                    <span style="background: rgba(6,182,212,0.15); color: #67e8f9; font-size: 0.7rem; font-weight: 700; padding: 2px 8px; border-radius: 4px;">Your Workflow</span>
                                </div>

                                <h3 style="font-size: 1.45rem; margin-bottom: 0.5rem; color: #ffffff;">Custom Software &amp; CRM</h3>
                                <p style="font-size: 0.92rem; line-height: 1.55; color: var(--color-text-secondary-dark); margin-bottom: 1.25rem;">
                                    Stop forcing your business into generic software. We build custom systems around the way your team actually works.
                                </p>

                                <div style="display: flex; flex-wrap: wrap; gap: 6px; margin-bottom: 1rem;">
                                    <span style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08); font-size: 0.75rem; color: #cbd5e1; padding: 3px 8px; border-radius: 4px;">Lead Management</span>
                                    <span style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08); font-size: 0.75rem; color: #cbd5e1; padding: 3px 8px; border-radius: 4px;">Sales Pipeline</span>
                                    <span style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08); font-size: 0.75rem; color: #cbd5e1; padding: 3px 8px; border-radius: 4px;">WhatsApp Auto-Responder</span>
                                    <span style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08); font-size: 0.75rem; color: #cbd5e1; padding: 3px 8px; border-radius: 4px;">Task &amp; Appointments</span>
                                    <span style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08); font-size: 0.75rem; color: #cbd5e1; padding: 3px 8px; border-radius: 4px;">Admin Dashboards</span>
                                    <span style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08); font-size: 0.75rem; color: #cbd5e1; padding: 3px 8px; border-radius: 4px;">API Integrations</span>
                                    <span style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08); font-size: 0.75rem; color: #cbd5e1; padding: 3px 8px; border-radius: 4px;">Reports &amp; Analytics</span>
                                    <span style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08); font-size: 0.75rem; color: #cbd5e1; padding: 3px 8px; border-radius: 4px;">Mobile CRM</span>
                                </div>

                                <div style="font-size: 0.8rem; font-weight: 700; color: var(--color-accent); margin-bottom: 0.5rem;">
                                    "Your workflow. Your software."
                                </div>
                            </div>

                            <div style="border-top: 1px solid rgba(255,255,255,0.06); padding-top: 1rem;">
                                <a href="<?php echo BASE_URL; ?>services.php#custom-software" style="font-size: 0.85rem; font-weight: 700; color: var(--color-accent); text-transform: uppercase; letter-spacing: 0.5px; display: inline-flex; align-items: center; gap: 4px;">
                                    Build My System &rarr;
                                </a>
                            </div>
                        </div>

                        <!-- 04 — SOCIAL MEDIA MARKETING -->
                        <div class="glass-card glow-card" style="padding: 2rem; border-radius: var(--radius-md); display: flex; flex-direction: column; justify-content: space-between; border-top: 3px solid #10b981;">
                            <div>
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.75rem;">
                                    <span style="font-size: 0.8rem; font-weight: 800; color: #10b981; letter-spacing: 1px;">04 — DIGITAL GROWTH</span>
                                    <span style="background: rgba(16,185,129,0.15); color: #86efac; font-size: 0.7rem; font-weight: 700; padding: 2px 8px; border-radius: 4px;">Paid &amp; Organic</span>
                                </div>

                                <h3 style="font-size: 1.45rem; margin-bottom: 0.5rem; color: #ffffff;">Social Media Marketing</h3>
                                <p style="font-size: 0.92rem; line-height: 1.55; color: var(--color-text-secondary-dark); margin-bottom: 1.25rem;">
                                    Strategy, content, creative production, community management and paid campaigns designed to turn attention into business.
                                </p>

                                <div style="display: flex; flex-wrap: wrap; gap: 6px; margin-bottom: 1.25rem;">
                                    <span style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08); font-size: 0.75rem; color: #cbd5e1; padding: 3px 8px; border-radius: 4px;">Social Strategy</span>
                                    <span style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08); font-size: 0.75rem; color: #cbd5e1; padding: 3px 8px; border-radius: 4px;">Content Calendar</span>
                                    <span style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08); font-size: 0.75rem; color: #cbd5e1; padding: 3px 8px; border-radius: 4px;">Instagram &amp; FB</span>
                                    <span style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08); font-size: 0.75rem; color: #cbd5e1; padding: 3px 8px; border-radius: 4px;">LinkedIn &amp; YouTube</span>
                                    <span style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08); font-size: 0.75rem; color: #cbd5e1; padding: 3px 8px; border-radius: 4px;">Reels &amp; Short Videos</span>
                                    <span style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08); font-size: 0.75rem; color: #cbd5e1; padding: 3px 8px; border-radius: 4px;">Meta Ads Funnels</span>
                                    <span style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08); font-size: 0.75rem; color: #cbd5e1; padding: 3px 8px; border-radius: 4px;">Lead Generation</span>
                                    <span style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08); font-size: 0.75rem; color: #cbd5e1; padding: 3px 8px; border-radius: 4px;">Monthly Reports</span>
                                </div>
                            </div>

                            <div style="border-top: 1px solid rgba(255,255,255,0.06); padding-top: 1rem;">
                                <a href="<?php echo BASE_URL; ?>services.php#social-media" style="font-size: 0.85rem; font-weight: 700; color: #10b981; text-transform: uppercase; letter-spacing: 0.5px; display: inline-flex; align-items: center; gap: 4px;">
                                    Grow My Brand &rarr;
                                </a>
                            </div>
                        </div>

                    </div>
                </div>
            </section>
            <?php
            break;

        // ==========================================
        // 4. ONE DIGITAL ECOSYSTEM (CONNECTED ARCHITECTURE)
        // ==========================================
        case 'ecosystem':
            ?>
            <section id="ecosystem" class="section ecosystem-section" style="padding: 3.5rem 0;">
                <div class="container reveal" style="max-width: 1040px;">
                    <div style="text-align: center; max-width: 780px; margin: 0 auto 2.5rem auto;">
                        <span style="font-family: var(--font-heading); font-size: 0.8rem; font-weight: 700; color: var(--color-accent); letter-spacing: 2px; text-transform: uppercase;">THE WEBFALX ADVANTAGE</span>
                        <h2 style="font-size: clamp(1.8rem, 3.8vw, 2.5rem); margin: 0.35rem 0 0.5rem 0; line-height: 1.2;">
                            One Digital Ecosystem. Not Four Separate Tools.
                        </h2>
                        <p style="color: var(--color-text-secondary-dark); font-size: 1.05rem; line-height: 1.5; margin: 0;">
                            We don't just build individual digital assets. We connect them into one synchronized business ecosystem that acquires, manages, and retains customers.
                        </p>
                    </div>

                    <!-- Visual Flow Pipeline Card -->
                    <div class="glass-card glow-card" style="padding: 2.25rem 1.75rem; border-radius: var(--radius-lg); border: 1px solid rgba(6,182,212,0.3);">
                        
                        <div style="text-align: center; margin-bottom: 1.5rem;">
                            <span style="font-size: 0.8rem; color: #94a3b8; font-weight: 700; text-transform: uppercase; letter-spacing: 1px;">
                                END-TO-END BUSINESS AUTOMATION PIPELINE
                            </span>
                        </div>

                        <!-- Responsive Flow Sequence (Linear Row on Desktop / Vertical Timeline on Mobile) -->
                        <div class="pipeline-flow-container">
                            <div class="pipeline-step">
                                <div class="pipeline-pill" style="background: rgba(16,185,129,0.15); border: 1px solid #10b981; color: #a7f3d0;">
                                    📢 Social Media / Ads
                                </div>
                                <span class="pipeline-arrow">&rarr;</span>
                            </div>

                            <div class="pipeline-step">
                                <div class="pipeline-pill" style="background: rgba(37,99,235,0.15); border: 1px solid var(--color-primary); color: #93c5fd;">
                                    🌐 Website / Landing Page
                                </div>
                                <span class="pipeline-arrow">&rarr;</span>
                            </div>

                            <div class="pipeline-step">
                                <div class="pipeline-pill" style="background: rgba(6,182,212,0.15); border: 1px solid var(--color-accent); color: #67e8f9;">
                                    📩 Lead Capture
                                </div>
                                <span class="pipeline-arrow">&rarr;</span>
                            </div>

                            <div class="pipeline-step">
                                <div class="pipeline-pill" style="background: rgba(124,58,237,0.15); border: 1px solid var(--color-secondary); color: #c084fc;">
                                    ⚙️ Custom CRM
                                </div>
                                <span class="pipeline-arrow">&rarr;</span>
                            </div>

                            <div class="pipeline-step">
                                <div class="pipeline-pill" style="background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.15); color: #ffffff;">
                                    👥 Sales Team &amp; Auto Follow-up
                                </div>
                                <span class="pipeline-arrow">&rarr;</span>
                            </div>

                            <div class="pipeline-step">
                                <div class="pipeline-pill" style="background: rgba(124,58,237,0.15); border: 1px solid #a855f7; color: #e9d5ff;">
                                    📱 Mobile App / Portal
                                </div>
                                <span class="pipeline-arrow">&rarr;</span>
                            </div>

                            <div class="pipeline-step">
                                <div class="pipeline-pill" style="background: rgba(16,185,129,0.15); border: 1px solid #10b981; color: #a7f3d0;">
                                    📊 Revenue &amp; Analytics
                                </div>
                            </div>
                        </div>

                        <!-- Real-World Demonstration Box -->
                        <div style="background: rgba(15, 23, 42, 0.7); border: 1px solid rgba(255, 255, 255, 0.08); border-radius: var(--radius-sm); padding: 1.25rem;">
                            <div style="font-size: 0.85rem; font-weight: 700; color: #ffffff; margin-bottom: 8px;">
                                Example Real Estate / Business Workflow:
                            </div>
                            <div style="font-size: 0.8rem; color: #cbd5e1; line-height: 1.6; display: flex; flex-wrap: wrap; gap: 6px; align-items: center;">
                                <span style="background: rgba(255,255,255,0.06); padding: 2px 8px; border-radius: 4px; color: #ffffff; font-weight: 600;">Meta Ad</span> <span style="color: var(--color-accent); font-weight: 700;">&rarr;</span>
                                <span style="background: rgba(255,255,255,0.06); padding: 2px 8px; border-radius: 4px; color: #ffffff; font-weight: 600;">Landing Page</span> <span style="color: var(--color-accent); font-weight: 700;">&rarr;</span>
                                <span style="background: rgba(255,255,255,0.06); padding: 2px 8px; border-radius: 4px; color: #ffffff; font-weight: 600;">Lead Form</span> <span style="color: var(--color-accent); font-weight: 700;">&rarr;</span>
                                <span style="background: rgba(255,255,255,0.06); padding: 2px 8px; border-radius: 4px; color: #ffffff; font-weight: 600;">Instant CRM Entry</span> <span style="color: var(--color-accent); font-weight: 700;">&rarr;</span>
                                <span style="background: rgba(255,255,255,0.06); padding: 2px 8px; border-radius: 4px; color: #ffffff; font-weight: 600;">Sales Executive Alert</span> <span style="color: var(--color-accent); font-weight: 700;">&rarr;</span>
                                <span style="background: rgba(255,255,255,0.06); padding: 2px 8px; border-radius: 4px; color: #ffffff; font-weight: 600;">WhatsApp Follow-Up</span> <span style="color: var(--color-accent); font-weight: 700;">&rarr;</span>
                                <span style="background: rgba(255,255,255,0.06); padding: 2px 8px; border-radius: 4px; color: #ffffff; font-weight: 600;">Customer App</span> <span style="color: var(--color-accent); font-weight: 700;">&rarr;</span>
                                <span style="background: rgba(16,185,129,0.2); border: 1px solid rgba(16,185,129,0.4); padding: 2px 8px; border-radius: 4px; color: #a7f3d0; font-weight: 700;">Closed Deal 🎉</span>
                            </div>
                        </div>

                    </div>
                </div>
            </section>
            <?php
            break;

        // ==========================================
        // 5. WHY CHOOSE WEBFALX
        // ==========================================
        case 'why_choose':
            ?>
            <section id="about" class="section why-choose-section" style="background: #090e1a; border-top: var(--border-glass); border-bottom: var(--border-glass);">
                <div class="container reveal">
                    <div style="text-align: center; max-width: 700px; margin: 0 auto var(--spacing-lg) auto;">
                        <span style="font-family: var(--font-heading); font-size: 0.8rem; font-weight: 700; color: var(--color-secondary); letter-spacing: 2px; text-transform: uppercase;">WHY WE DIFFER</span>
                        <h2 style="margin-top: 0.5rem; line-height: 1.2;">Engineered for Real Business Growth &amp; Scalability</h2>
                    </div>
                    
                    <div class="grid grid-3">
                        <div class="glass-card glow-card" style="padding: var(--spacing-md); border-radius: var(--radius-md);">
                            <div style="width: 50px; height: 50px; border-radius: 50%; background: rgba(37,99,235,0.1); border: 1px solid var(--color-primary); display: flex; align-items: center; justify-content: center; margin-bottom: var(--spacing-sm);">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="var(--color-primary)" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M8 14s1.5 2 4 2 4-2 4-2"/><line x1="9" x2="9.01" y1="9" y2="9"/><line x1="15" x2="15.01" y1="9" y2="9"/></svg>
                            </div>
                            <span style="font-size: 0.75rem; font-weight: 700; color: var(--color-primary); letter-spacing: 1px; text-transform: uppercase;">FULL STACK SCOPE</span>
                            <h3 style="font-size: 1.35rem; margin: 0.25rem 0 0.5rem 0;">Web + App + CRM</h3>
                            <p style="font-size: 0.95rem;">You don't need 4 separate vendors. We design, code, and connect your entire digital product lineup.</p>
                        </div>
                        
                        <div class="glass-card glow-card" style="padding: var(--spacing-md); border-radius: var(--radius-md);">
                            <div style="width: 50px; height: 50px; border-radius: 50%; background: rgba(124,58,237,0.1); border: 1px solid var(--color-secondary); display: flex; align-items: center; justify-content: center; margin-bottom: var(--spacing-sm);">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="var(--color-secondary)" stroke-width="2"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
                            </div>
                            <span style="font-size: 0.75rem; font-weight: 700; color: var(--color-secondary); letter-spacing: 1px; text-transform: uppercase;">CLEAN CODE STANDARDS</span>
                            <h3 style="font-size: 1.35rem; margin: 0.25rem 0 0.5rem 0;">Speed &amp; Reliability</h3>
                            <p style="font-size: 0.95rem;">We build custom architectures without template bloat, ensuring ultra-fast load speed and top performance.</p>
                        </div>
                        
                        <div class="glass-card glow-card" style="padding: var(--spacing-md); border-radius: var(--radius-md);">
                            <div style="width: 50px; height: 50px; border-radius: 50%; background: rgba(6,182,212,0.1); border: 1px solid var(--color-accent); display: flex; align-items: center; justify-content: center; margin-bottom: var(--spacing-sm);">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="var(--color-accent)" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                            </div>
                            <span style="font-size: 0.75rem; font-weight: 700; color: var(--color-accent); letter-spacing: 1px; text-transform: uppercase;">REVENUE FOCUS</span>
                            <h3 style="font-size: 1.35rem; margin: 0.25rem 0 0.5rem 0;">Inquiries &amp; Conversions</h3>
                            <p style="font-size: 0.95rem;">Every layout and social campaign is constructed to generate verified enquiries, qualified calls, and sales.</p>
                        </div>
                    </div>
                </div>
            </section>
            <?php
            break;

        // ==========================================
        // 6. INDUSTRY USE CASES
        // ==========================================
        case 'industries':
            $industries_list = [
                ['name' => 'Real Estate', 'icon' => '🏢', 'solutions' => 'Website • Property Portal • Lead CRM • WhatsApp Automation • Mobile App • Social Media • Meta Ads'],
                ['name' => 'Healthcare & Clinics', 'icon' => '🩺', 'solutions' => 'Website • Appointment Booking • Patient Intake Portal • CRM • Mobile App • Digital Marketing'],
                ['name' => 'E-commerce & Retail', 'icon' => '🛍️', 'solutions' => 'Shopify • Custom Store • Mobile Shopping App • CRM • Meta Ads • Social Media'],
                ['name' => 'Education & Institutes', 'icon' => '🎓', 'solutions' => 'Website • Student Portal • Admin Management • Mobile App • CRM • Social Media'],
                ['name' => 'Fitness & Wellness', 'icon' => '🏋️', 'solutions' => 'Website • Membership Booking • Workout App • WhatsApp Reminders • Social Media'],
                ['name' => 'Hospitality & Restaurants', 'icon' => '🍽️', 'solutions' => 'Menu Showcase • Table Reservations • Food Delivery App • Local SEO • Instagram Growth'],
                ['name' => 'Architecture & Interior', 'icon' => '📐', 'solutions' => 'Visual Portfolio Website • High-End Project Showcase • Inquiry CRM • Meta Ads'],
                ['name' => 'Professional Services & Startups', 'icon' => '💼', 'solutions' => 'Corporate Website • Custom Software • Client Portal • Lead Pipeline • Growth Engine']
            ];
            ?>
            <section class="section industries-section" style="padding: 3.5rem 0;">
                <div class="container reveal">
                    <div style="text-align: center; max-width: 720px; margin: 0 auto 2.5rem auto;">
                        <span style="font-family: var(--font-heading); font-size: 0.8rem; font-weight: 700; color: var(--color-accent); letter-spacing: 2px; text-transform: uppercase;">PROVEN DOMAINS</span>
                        <h2 style="font-size: clamp(1.7rem, 3.5vw, 2.3rem); margin: 0.35rem 0 0.5rem 0;">
                            Solutions Engineered for Your Industry
                        </h2>
                    </div>

                    <div class="grid grid-2" style="gap: 1rem;">
                        <?php foreach ($industries_list as $ind): ?>
                            <div class="glass-card glow-card" style="padding: 1.25rem; border-radius: var(--radius-sm); display: flex; align-items: flex-start; gap: 14px;">
                                <div style="font-size: 1.75rem; line-height: 1;"><?php echo $ind['icon']; ?></div>
                                <div>
                                    <h3 style="font-size: 1.1rem; color: #ffffff; margin: 0 0 4px 0;"><?php echo esc($ind['name']); ?></h3>
                                    <div style="font-size: 0.8rem; color: var(--color-accent); font-weight: 600; line-height: 1.4;">
                                        <?php echo esc($ind['solutions']); ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </section>
            <?php
            break;

        // ==========================================
        // 7. GROUPED TECHNOLOGY STACK
        // ==========================================
        case 'technologies':
            ?>
            <section class="section tech-section" style="background: #090e1a; border-top: var(--border-glass); border-bottom: var(--border-glass); padding: 3.5rem 0;">
                <div class="container reveal">
                    <div style="text-align: center; max-width: 720px; margin: 0 auto 2.5rem auto;">
                        <span style="font-family: var(--font-heading); font-size: 0.8rem; font-weight: 700; color: var(--color-secondary); letter-spacing: 2px; text-transform: uppercase;">TECHNICAL MASTERY</span>
                        <h2 style="font-size: clamp(1.7rem, 3.5vw, 2.3rem); margin: 0.35rem 0 0.5rem 0;">
                            Technologies We Build With
                        </h2>
                        <p style="font-size: 0.9rem; color: var(--color-text-secondary-dark); margin: 0;">
                            Technology stack is selected according to your project's requirements, performance needs, and scale.
                        </p>
                    </div>

                    <div class="grid grid-4" style="gap: 1.25rem;">
                        
                        <!-- Web Stack -->
                        <div class="re-card" style="padding: 1.25rem;">
                            <h4 style="font-size: 0.85rem; color: var(--color-primary); font-weight: 800; text-transform: uppercase; margin-bottom: 0.75rem;">WEB &amp; STORE</h4>
                            <div style="display: flex; flex-wrap: wrap; gap: 4px; font-size: 0.78rem; color: #cbd5e1;">
                                <span style="background: rgba(255,255,255,0.04); padding: 2px 6px; border-radius: 3px;">PHP 8</span>
                                <span style="background: rgba(255,255,255,0.04); padding: 2px 6px; border-radius: 3px;">JavaScript</span>
                                <span style="background: rgba(255,255,255,0.04); padding: 2px 6px; border-radius: 3px;">HTML5/CSS3</span>
                                <span style="background: rgba(255,255,255,0.04); padding: 2px 6px; border-radius: 3px;">React</span>
                                <span style="background: rgba(255,255,255,0.04); padding: 2px 6px; border-radius: 3px;">Next.js</span>
                                <span style="background: rgba(255,255,255,0.04); padding: 2px 6px; border-radius: 3px;">Shopify</span>
                                <span style="background: rgba(255,255,255,0.04); padding: 2px 6px; border-radius: 3px;">Liquid</span>
                            </div>
                        </div>

                        <!-- Mobile Stack -->
                        <div class="re-card" style="padding: 1.25rem;">
                            <h4 style="font-size: 0.85rem; color: var(--color-secondary); font-weight: 800; text-transform: uppercase; margin-bottom: 0.75rem;">MOBILE APPS</h4>
                            <div style="display: flex; flex-wrap: wrap; gap: 4px; font-size: 0.78rem; color: #cbd5e1;">
                                <span style="background: rgba(255,255,255,0.04); padding: 2px 6px; border-radius: 3px;">Flutter</span>
                                <span style="background: rgba(255,255,255,0.04); padding: 2px 6px; border-radius: 3px;">Dart</span>
                                <span style="background: rgba(255,255,255,0.04); padding: 2px 6px; border-radius: 3px;">React Native</span>
                                <span style="background: rgba(255,255,255,0.04); padding: 2px 6px; border-radius: 3px;">Kotlin (Android)</span>
                                <span style="background: rgba(255,255,255,0.04); padding: 2px 6px; border-radius: 3px;">Swift (iOS)</span>
                            </div>
                        </div>

                        <!-- Database & Backend -->
                        <div class="re-card" style="padding: 1.25rem;">
                            <h4 style="font-size: 0.85rem; color: var(--color-accent); font-weight: 800; text-transform: uppercase; margin-bottom: 0.75rem;">BACKEND &amp; DATA</h4>
                            <div style="display: flex; flex-wrap: wrap; gap: 4px; font-size: 0.78rem; color: #cbd5e1;">
                                <span style="background: rgba(255,255,255,0.04); padding: 2px 6px; border-radius: 3px;">MySQL</span>
                                <span style="background: rgba(255,255,255,0.04); padding: 2px 6px; border-radius: 3px;">PostgreSQL</span>
                                <span style="background: rgba(255,255,255,0.04); padding: 2px 6px; border-radius: 3px;">Firebase</span>
                                <span style="background: rgba(255,255,255,0.04); padding: 2px 6px; border-radius: 3px;">REST APIs</span>
                                <span style="background: rgba(255,255,255,0.04); padding: 2px 6px; border-radius: 3px;">Node.js</span>
                            </div>
                        </div>

                        <!-- Integrations -->
                        <div class="re-card" style="padding: 1.25rem;">
                            <h4 style="font-size: 0.85rem; color: #10b981; font-weight: 800; text-transform: uppercase; margin-bottom: 0.75rem;">INTEGRATIONS</h4>
                            <div style="display: flex; flex-wrap: wrap; gap: 4px; font-size: 0.78rem; color: #cbd5e1;">
                                <span style="background: rgba(255,255,255,0.04); padding: 2px 6px; border-radius: 3px;">WhatsApp API</span>
                                <span style="background: rgba(255,255,255,0.04); padding: 2px 6px; border-radius: 3px;">Payment Gateways</span>
                                <span style="background: rgba(255,255,255,0.04); padding: 2px 6px; border-radius: 3px;">Google Maps</span>
                                <span style="background: rgba(255,255,255,0.04); padding: 2px 6px; border-radius: 3px;">Meta Pixel</span>
                                <span style="background: rgba(255,255,255,0.04); padding: 2px 6px; border-radius: 3px;">Cloud Services</span>
                            </div>
                        </div>

                    </div>
                </div>
            </section>
            <?php
            break;

        // ==========================================
        // 8. OUR PROCESS TIMELINE
        // ==========================================
        case 'process':
            $steps = [
                ['step_number' => '01', 'title' => 'Discovery & Scope', 'description' => 'We analyze your business workflow, customer journeys, and project requirements.'],
                ['step_number' => '02', 'title' => 'System Architecture', 'description' => 'We design high-fidelity UI wireframes and database/API schemas.'],
                ['step_number' => '03', 'title' => 'Development & Testing', 'description' => 'Clean custom coding with speed optimizations and security checks.'],
                ['step_number' => '04', 'title' => 'Launch & Growth', 'description' => 'Production deployment and active marketing funnels to scale your brand.']
            ];
            ?>
            <section id="process" class="section process-section">
                <div class="container reveal">
                    <div style="text-align: center; max-width: 700px; margin: 0 auto var(--spacing-lg) auto;">
                        <span style="font-family: var(--font-heading); font-size: 0.8rem; font-weight: 700; color: var(--color-secondary); letter-spacing: 2px; text-transform: uppercase;">IMPLEMENTATION PIPELINE</span>
                        <h2 style="margin-top: 0.5rem; line-height: 1.2;">How We Bring Your Digital Systems to Life</h2>
                    </div>
                    
                    <div class="grid grid-4" style="gap: 1rem;">
                        <?php foreach ($steps as $step): ?>
                            <div class="re-step-box">
                                <div class="re-step-num"><?php echo esc($step['step_number']); ?></div>
                                <h4 style="font-size: 1rem; color: #ffffff; margin-bottom: 4px;"><?php echo esc($step['title']); ?></h4>
                                <p style="font-size: 0.82rem; color: var(--color-text-secondary-dark); margin: 0; line-height: 1.4;"><?php echo esc($step['description']); ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </section>
            <?php
            break;

        // ==========================================
        // 9. FEATURED PORTFOLIO
        // ==========================================
        case 'portfolio':
            $projects = [
                [
                    'title' => 'Apex Medical Intake Portal',
                    'category' => 'Custom CRM & Healthcare',
                    'technology' => 'PHP 8, MySQL, Twilio, Vanilla JS',
                    'description' => 'Custom patient intake and automated SMS reminder CRM that reduced clinical check-in delays by 68%.',
                    'thumbnail_url' => 'https://images.unsplash.com/photo-1576091160550-2173dba999ef?q=80&w=600',
                    'website_url' => BASE_URL . 'portfolio.php'
                ],
                [
                    'title' => 'Vanguard Luxury Store',
                    'category' => 'E-commerce & Shopify',
                    'technology' => 'Shopify Liquid, JavaScript, WebP',
                    'description' => 'High-conversion luxury apparel digital store with sub-second page loads and dynamic AJAX cart.',
                    'thumbnail_url' => 'https://images.unsplash.com/photo-1441986300917-64674bd600d8?q=80&w=600',
                    'website_url' => BASE_URL . 'portfolio.php'
                ],
                [
                    'title' => 'Horizon Real Estate Portal',
                    'category' => 'Real Estate Web & WhatsApp',
                    'technology' => 'PHP, MySQL, Leaflet Maps, WhatsApp API',
                    'description' => 'Interactive property listing showroom with verified WhatsApp enquiry routing and lead capture.',
                    'thumbnail_url' => 'https://images.unsplash.com/photo-1560518883-ce09059eeffa?q=80&w=600',
                    'website_url' => BASE_URL . 'portfolio.php'
                ]
            ];
            ?>
            <section id="work" class="section portfolio-section" style="background: #090e1a; border-top: var(--border-glass); border-bottom: var(--border-glass);">
                <div class="container reveal">
                    <div style="text-align: center; max-width: 700px; margin: 0 auto var(--spacing-lg) auto;">
                        <span style="font-family: var(--font-heading); font-size: 0.8rem; font-weight: 700; color: var(--color-accent); letter-spacing: 2px; text-transform: uppercase;">SELECTED CASE STUDIES</span>
                        <h2 style="margin-top: 0.5rem; line-height: 1.2;">Digital Systems &amp; High-ROI Campaigns</h2>
                    </div>
                    
                    <div class="grid grid-3" style="gap: 1.5rem;">
                        <?php foreach ($projects as $project): ?>
                            <div class="glass-card project-card" style="padding: 0; display: flex; flex-direction: column; justify-content: space-between;">
                                <div>
                                    <div class="project-thumb-container" style="height: 200px; overflow: hidden;">
                                        <img src="<?php echo esc_attr($project['thumbnail_url']); ?>" alt="<?php echo esc_attr($project['title']); ?>" class="project-thumb" loading="lazy" style="width: 100%; height: 100%; object-fit: cover;">
                                    </div>
                                    <div style="padding: 1.5rem;">
                                        <div class="project-category" style="font-size: 0.75rem; color: var(--color-accent); font-weight: 700; text-transform: uppercase; margin-bottom: 4px;"><?php echo esc($project['category']); ?></div>
                                        <h3 style="font-size: 1.25rem; margin-bottom: 0.5rem; color: #ffffff;"><?php echo esc($project['title']); ?></h3>
                                        <p style="font-size: 0.85rem; margin-bottom: 1rem; line-height: 1.5; color: var(--color-text-secondary-dark);"><?php echo esc($project['description']); ?></p>
                                        <span class="project-tech" style="font-size: 0.75rem; color: #94a3b8; display: block;">Tech: <?php echo esc($project['technology']); ?></span>
                                    </div>
                                </div>
                                
                                <div style="padding: 0 1.5rem 1.5rem 1.5rem;">
                                    <a href="<?php echo BASE_URL; ?>contact.php" class="btn btn-primary" style="width: 100%; padding: 0.6rem; font-size: 0.8rem; text-align: center;">
                                        Inquire Similar Solution
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </section>
            <?php
            break;

        // ==========================================
        // 10. ANIMATED STATISTICS
        // ==========================================
        case 'stats':
            ?>
            <section class="section stats-section" style="padding: 2.5rem 0;">
                <div class="container">
                    <div class="grid grid-4" style="gap: 1rem;">
                        <div class="glass-card" style="text-align: center; padding: 1.25rem;">
                            <div style="font-size: 2.25rem; font-family: var(--font-heading); font-weight: 800; color: #ffffff;">150+</div>
                            <div style="font-size: 0.75rem; text-transform: uppercase; color: var(--color-text-muted-dark); letter-spacing: 0.5px;">Solutions Deployed</div>
                        </div>
                        <div class="glass-card" style="text-align: center; padding: 1.25rem;">
                            <div style="font-size: 2.25rem; font-family: var(--font-heading); font-weight: 800; color: var(--color-accent);">95+</div>
                            <div style="font-size: 0.75rem; text-transform: uppercase; color: var(--color-text-muted-dark); letter-spacing: 0.5px;">Web &amp; E-commerce</div>
                        </div>
                        <div class="glass-card" style="text-align: center; padding: 1.25rem;">
                            <div style="font-size: 2.25rem; font-family: var(--font-heading); font-weight: 800; color: var(--color-secondary);">25+</div>
                            <div style="font-size: 0.75rem; text-transform: uppercase; color: var(--color-text-muted-dark); letter-spacing: 0.5px;">Custom CRMs &amp; Apps</div>
                        </div>
                        <div class="glass-card" style="text-align: center; padding: 1.25rem;">
                            <div style="font-size: 2.25rem; font-family: var(--font-heading); font-weight: 800; color: #10b981;">100%</div>
                            <div style="font-size: 0.75rem; text-transform: uppercase; color: var(--color-text-muted-dark); letter-spacing: 0.5px;">Code Ownership</div>
                        </div>
                    </div>
                </div>
            </section>
            <?php
            break;

        // ==========================================
        // 11. CLIENT TESTIMONIALS
        // ==========================================
        case 'testimonials':
            $testimonials = [
                ['name' => 'Sarah Jenkins', 'role' => 'CEO, Vanguard Apparel', 'text' => 'WebFalx engineered a bespoke Shopify store that cut our page load times in half and drove a noticeable increase in conversions.'],
                ['name' => 'Dr. Raymond Mercer', 'role' => 'Director, Apex Medical', 'text' => 'The custom patient intake and WhatsApp notification CRM eliminated manual paperwork across our three clinics.'],
                ['name' => 'Rajesh Sharma', 'role' => 'Founder, Prime Realty', 'text' => 'Having our property website and social media campaigns managed under one agency gives us a seamless pipeline of genuine property buyers.']
            ];
            ?>
            <section id="testimonials" class="section testimonials-section" style="background: #090e1a; border-top: var(--border-glass); border-bottom: var(--border-glass);">
                <div class="container reveal">
                    <div style="text-align: center; max-width: 700px; margin: 0 auto var(--spacing-lg) auto;">
                        <span style="font-family: var(--font-heading); font-size: 0.8rem; font-weight: 700; color: var(--color-secondary); letter-spacing: 2px; text-transform: uppercase;">CLIENT SUCCESS</span>
                        <h2 style="margin-top: 0.5rem; line-height: 1.2;">What Business Leaders Say About WebFalx</h2>
                    </div>
                    
                    <div class="grid grid-3" style="gap: 1.25rem;">
                        <?php foreach ($testimonials as $item): ?>
                            <div class="glass-card glow-card" style="padding: 1.5rem; display: flex; flex-direction: column; justify-content: space-between;">
                                <div>
                                    <div style="color: var(--color-warning); font-size: 1rem; margin-bottom: 0.5rem;">
                                        &#9733;&#9733;&#9733;&#9733;&#9733;
                                    </div>
                                    <p style="font-style: italic; font-size: 0.9rem; line-height: 1.6; color: #ffffff;">
                                        "<?php echo esc($item['text']); ?>"
                                    </p>
                                </div>
                                <div style="margin-top: 1rem; border-top: 1px solid rgba(255,255,255,0.06); padding-top: 0.75rem;">
                                    <h4 style="font-size: 0.95rem; color: #ffffff; margin: 0;"><?php echo esc($item['name']); ?></h4>
                                    <span style="font-size: 0.75rem; color: var(--color-accent);"><?php echo esc($item['role']); ?></span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </section>
            <?php
            break;

        // ==========================================
        // 12. FAQS ACCORDION
        // ==========================================
        case 'faq':
            $faqs = [
                ['q' => 'Can WebFalx build our website, mobile app, and CRM together?', 'a' => 'Yes. That is our core advantage. We can design and develop your customer website, mobile apps for Android/iOS, and custom internal CRM dashboard as a unified business ecosystem.'],
                ['q' => 'Do we own the custom source code and database?', 'a' => 'Yes, 100%. Once project milestones are delivered, you have full ownership of your source code, database architectures, and intellectual property.'],
                ['q' => 'What technologies do you use for mobile apps?', 'a' => 'We select the technology based on your project goals: Flutter and React Native for cross-platform efficiency, or native Kotlin (Android) and Swift (iOS) for platform-specific hardware requirements.'],
                ['q' => 'How does the social media marketing bonus work?', 'a' => 'For selected web and app development projects, we provide 1 month of full-service social media management (creative posts, reels, strategy, and page optimization) worth ₹15,000 completely free to jumpstart your brand presence.']
            ];
            ?>
            <section class="section faq-section">
                <div class="container reveal">
                    <div style="text-align: center; max-width: 700px; margin: 0 auto var(--spacing-lg) auto;">
                        <span style="font-family: var(--font-heading); font-size: 0.8rem; font-weight: 700; color: var(--color-accent); letter-spacing: 2px; text-transform: uppercase;">COMMON INQUIRIES</span>
                        <h2 style="margin-top: 0.5rem; line-height: 1.2;">Resolving Your Digital Strategy Questions</h2>
                    </div>
                    
                        <div class="faq-accordion" style="max-width: 800px; margin: 0 auto;">
                            <?php foreach ($faqs as $faq): ?>
                                <div class="glass-card faq-card" style="border-radius: var(--radius-sm); margin-bottom: 10px;">
                                    <div class="faq-header">
                                        <h4 style="font-size: 1rem; color: #ffffff; margin: 0;"><?php echo esc($faq['q']); ?></h4>
                                        <div class="faq-icon">+</div>
                                    </div>
                                    <div class="faq-body">
                                        <div class="faq-content">
                                            <p style="font-size: 0.9rem; color: var(--color-text-secondary-dark); line-height: 1.6; margin: 0;"><?php echo esc($faq['a']); ?></p>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                </div>
            </section>
            <?php
            break;

        // ==========================================
        // 13. LATEST BLOGS
        // ==========================================
        case 'blog':
            ?>
            <section id="blog" class="section blogs-section" style="background: #090e1a; border-top: var(--border-glass); border-bottom: var(--border-glass);">
                <div class="container reveal">
                    <div style="text-align: center; max-width: 700px; margin: 0 auto var(--spacing-lg) auto;">
                        <span style="font-family: var(--font-heading); font-size: 0.8rem; font-weight: 700; color: var(--color-secondary); letter-spacing: 2px; text-transform: uppercase;">RESOURCE CENTER</span>
                        <h2 style="margin-top: 0.5rem; line-height: 1.2;">Latest Web, App &amp; Growth Insights</h2>
                    </div>
                    
                    <div class="grid grid-3" style="gap: 1.25rem;">
                        <div class="glass-card" style="padding: 1.25rem; display: flex; flex-direction: column; justify-content: space-between;">
                            <div>
                                <span style="font-size: 0.75rem; color: var(--color-accent); font-weight: 700; text-transform: uppercase;">WEB ENGINEERING</span>
                                <h3 style="font-size: 1.15rem; margin: 6px 0; color: #ffffff;">Why Custom Code Outperforms Generic Page Builders</h3>
                                <p style="font-size: 0.85rem; color: var(--color-text-secondary-dark); line-height: 1.5;">How low-latency architectures boost Google Core Web Vitals and conversions.</p>
                            </div>
                            <div style="margin-top: 1rem; border-top: 1px solid rgba(255,255,255,0.06); padding-top: 0.5rem;">
                                <a href="<?php echo BASE_URL; ?>blog.php" style="font-size: 0.8rem; font-weight: 700; color: var(--color-accent);">Read Article &rarr;</a>
                            </div>
                        </div>

                        <div class="glass-card" style="padding: 1.25rem; display: flex; flex-direction: column; justify-content: space-between;">
                            <div>
                                <span style="font-size: 0.75rem; color: var(--color-secondary); font-weight: 700; text-transform: uppercase;">BUSINESS SYSTEMS</span>
                                <h3 style="font-size: 1.15rem; margin: 6px 0; color: #ffffff;">Automating Real Estate &amp; Clinic Inquiries with Custom CRM</h3>
                                <p style="font-size: 0.85rem; color: var(--color-text-secondary-dark); line-height: 1.5;">Connecting instant WhatsApp auto-responders to prevent lost buyer leads.</p>
                            </div>
                            <div style="margin-top: 1rem; border-top: 1px solid rgba(255,255,255,0.06); padding-top: 0.5rem;">
                                <a href="<?php echo BASE_URL; ?>blog.php" style="font-size: 0.8rem; font-weight: 700; color: var(--color-secondary);">Read Article &rarr;</a>
                            </div>
                        </div>

                        <div class="glass-card" style="padding: 1.25rem; display: flex; flex-direction: column; justify-content: space-between;">
                            <div>
                                <span style="font-size: 0.75rem; color: #10b981; font-weight: 700; text-transform: uppercase;">PAID GROWTH</span>
                                <h3 style="font-size: 1.15rem; margin: 6px 0; color: #ffffff;">Meta Ads Strategy: Turning Cold Traffic into High-Intent Leads</h3>
                                <p style="font-size: 0.85rem; color: var(--color-text-secondary-dark); line-height: 1.5;">The psychological landing page framework that doubles lead intake.</p>
                            </div>
                            <div style="margin-top: 1rem; border-top: 1px solid rgba(255,255,255,0.06); padding-top: 0.5rem;">
                                <a href="<?php echo BASE_URL; ?>blog.php" style="font-size: 0.8rem; font-weight: 700; color: #10b981;">Read Article &rarr;</a>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <?php
            break;

        // ==========================================
        // 14. FINAL CTA SECTION
        // ==========================================
        case 'cta':
            $wa_number = preg_replace('/[^0-9]/', '', get_setting('whatsapp_number', '916266273414'));
            $wa_text = urlencode("Hello WebFalx team! I would like to discuss a custom digital project (Web / App / CRM / Marketing).");
            $whatsapp_url = "https://wa.me/{$wa_number}?text={$wa_text}";
            ?>
            <section id="contact" class="section cta-section" style="padding: var(--spacing-lg) 0; overflow: hidden; position: relative;">
                <div class="gradient-blob blob-secondary" style="bottom: auto; top: -10%; left: -10%; opacity: 0.1;"></div>
                
                <div class="container reveal" style="position: relative; z-index: 2;">
                    <div class="glass-card glow-card" style="text-align: center; padding: var(--spacing-lg) var(--spacing-md); position: relative; overflow: hidden; border-radius: var(--radius-lg);">
                        <div style="position: absolute; top: -50%; left: -50%; width: 200%; height: 200%; background: var(--gradient-dark-glow); z-index: 1; pointer-events: none;"></div>
                        
                        <div style="position: relative; z-index: 2; max-width: 760px; margin: 0 auto;">
                            <span style="font-family: var(--font-heading); font-size: 0.8rem; font-weight: 700; color: var(--color-accent); letter-spacing: 2px; text-transform: uppercase; margin-bottom: 0.5rem; display: block;">
                                LET'S BUILD YOUR DIGITAL SOLUTION
                            </span>
                            <h2 class="gradient-text" style="font-size: clamp(2rem, 4vw, 2.75rem); margin-bottom: var(--spacing-sm); line-height: 1.2;">
                                Ready to Upgrade Your Digital Infrastructure?
                            </h2>
                            <p style="margin-bottom: var(--spacing-md); font-size: 1.1rem; color: var(--color-text-secondary-dark);">
                                Whether you need a high-conversion website, custom mobile app, CRM automation, or an active social media growth engine — tell us what you need.
                            </p>
                            
                            <div style="display: flex; gap: var(--spacing-sm); justify-content: center; flex-wrap: wrap;">
                                <a href="<?php echo BASE_URL; ?>contact.php" class="btn btn-primary">Tell Us What You Need</a>
                                <a href="<?php echo esc_attr($whatsapp_url); ?>" target="_blank" rel="noopener" class="btn btn-secondary" style="background: rgba(16, 185, 129, 0.15); border-color: rgba(16, 185, 129, 0.3); color: var(--color-success);">
                                    WhatsApp Discussion
                                </a>
                                <a href="tel:<?php echo esc_attr(APP_PHONE); ?>" class="btn btn-secondary">Call: <?php echo esc(APP_PHONE); ?></a>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <?php
            break;
    }
}

require_once __DIR__ . '/includes/footer.php';
?>
