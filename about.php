<?php
/**
 * WebFalx About Us Page
 * Premium, fully dynamic, company-focused presentation of WebFalx digital capabilities, company story, process approach, and technology stack.
 */

require_once __DIR__ . '/includes/functions.php';

// Fetch Dynamic Content Blocks
$story_block = get_content_block('about_story', [
    'title' => 'Engineering Digital Infrastructure & Growth',
    'subtitle' => 'THE WEBFALX ORIGINS',
    'content' => 'WebFalx was founded with one clear mission: to build custom-coded websites, mobile applications, business software/CRM systems, and performance marketing engines that run quickly, operate smoothly, and scale revenues.'
]);

$mission_block = get_content_block('about_mission', [
    'title' => 'Unified Digital Systems',
    'subtitle' => 'OUR MISSION',
    'content' => 'To build secure, fast, and high-conversion digital architectures — from web and mobile apps to automated CRMs — that maximize company revenues.'
]);

$vision_block = get_content_block('about_vision', [
    'title' => 'One Complete Growth Partner',
    'subtitle' => 'OUR VISION',
    'content' => 'To establish WebFalx as the global benchmark for custom web development, mobile applications, intelligent business software, and paid social growth.'
]);

// Fetch database records for dynamic widgets
$core_values = [];
$milestones = [];
$technologies = [];
$industries = [];
$certifications = [];
$awards = [];

if ($db !== null) {
    try {
        $core_values = $db->query("SELECT * FROM core_values WHERE is_active = 1 ORDER BY display_order ASC")->fetchAll();
        $milestones = $db->query("SELECT * FROM company_milestones WHERE is_active = 1 ORDER BY display_order ASC")->fetchAll();
        $technologies = $db->query("SELECT * FROM technologies WHERE is_active = 1 ORDER BY display_order ASC")->fetchAll();
        $industries = $db->query("SELECT * FROM industries_served WHERE is_active = 1 ORDER BY display_order ASC")->fetchAll();
        $certifications = $db->query("SELECT * FROM certifications WHERE is_active = 1 ORDER BY display_order ASC")->fetchAll();
        $awards = $db->query("SELECT * FROM awards WHERE is_active = 1 ORDER BY display_order ASC")->fetchAll();
    } catch (PDOException $e) {
        error_log("Failed to fetch about resource logs: " . $e->getMessage());
    }
}

// Stats variables
$happy_clients = get_setting('stat_happy_clients', '120');
$years_exp = get_setting('stat_years_experience', '8');
$completed_proj = get_setting('stat_total_projects', '150');

$page_seo = [
    'title' => 'About WebFalx | Custom Web Development, Mobile Apps & Digital Growth Partner',
    'description' => 'WebFalx is a premium digital technology agency combining web engineering, mobile app development, custom software/CRM systems, and performance marketing to scale businesses.'
];

require_once __DIR__ . '/includes/header.php';
?>

<!-- 1. Premium Hero Section -->
<section class="section about-hero" style="padding: var(--spacing-xl) 0 var(--spacing-md) 0; overflow: hidden; background: linear-gradient(180deg, #090e1a 0%, var(--color-bg-dark) 100%);">
    <div class="abstract-glow-shape" style="top: 10%; left: 5%; width: 250px; height: 250px; background: var(--color-accent);"></div>
    <div class="abstract-glow-shape" style="bottom: 10%; right: 5%; width: 300px; height: 300px; background: var(--color-secondary);"></div>

    <div class="container reveal" style="position: relative; z-index: 2;">
        <div style="max-width: 840px; margin: 0 auto; text-align: center;">
            <span style="font-family: var(--font-heading); font-size: 0.8rem; font-weight: 700; color: var(--color-accent); letter-spacing: 2px; text-transform: uppercase;"><?php echo esc(APP_NAME); ?> &bull; DIGITAL TECHNOLOGY &amp; GROWTH</span>
            <h1 class="gradient-text" style="font-size: clamp(2.4rem, 4.5vw, 3.5rem); line-height: 1.15; margin-top: 0.5rem; margin-bottom: var(--spacing-sm);">Custom Web Engineering, Mobile Apps &amp; Growth Systems</h1>
            <p style="font-size: 1.15rem; color: var(--color-text-secondary-dark); line-height: 1.6;">WebFalx is a full-service technology partner combining custom software engineering, mobile app development, intelligent business systems, and data-driven marketing to build, automate, and scale your brand.</p>
            
            <div style="display: flex; gap: var(--spacing-sm); justify-content: center; margin-top: var(--spacing-md); flex-wrap: wrap;">
                <a href="<?php echo BASE_URL; ?>contact.php" class="btn btn-primary">Tell Us What You Need</a>
                <a href="<?php echo BASE_URL; ?>portfolio.php" class="btn btn-secondary">View Case Studies</a>
            </div>
        </div>
    </div>
</section>

<!-- 2. Company Story, Mission & Vision -->
<section id="story" class="section story-section" style="border-top: var(--border-glass);">
    <div class="container reveal">
        <div class="grid grid-2" style="align-items: center; gap: var(--spacing-md);">
            <div class="reveal-left">
                <span style="font-family: var(--font-heading); font-size: 0.8rem; font-weight: 700; color: var(--color-accent); letter-spacing: 2px; text-transform: uppercase;"><?php echo esc($story_block['subtitle']); ?></span>
                <h2 style="font-size: 2.25rem; margin-top: 0.5rem; margin-bottom: var(--spacing-sm); color: #ffffff;"><?php echo esc($story_block['title']); ?></h2>
                <p style="font-size: 1.05rem; line-height: 1.65; color: var(--color-text-secondary-dark); margin-bottom: 1rem;">
                    <?php echo esc($story_block['content']); ?>
                </p>
                <p style="font-size: 0.95rem; line-height: 1.6; color: var(--color-text-secondary-dark);">
                    Instead of relying on heavy third-party templates or disconnected plugins, we engineer streamlined, high-speed digital assets that give businesses a measurable competitive edge in user experience, lead generation, and operations.
                </p>
            </div>
            
            <div class="reveal-right" style="display: flex; flex-direction: column; gap: var(--spacing-sm);">
                <div class="glass-card glow-card" style="border-color: rgba(6,182,212,0.25); padding: 1.5rem;">
                    <span style="font-size: 0.72rem; color: var(--color-accent); font-weight: 800; letter-spacing: 1px; text-transform: uppercase; display: block; margin-bottom: 4px;">PURPOSE &amp; GOALS</span>
                    <h3 style="color: #ffffff; font-size: 1.25rem; margin-bottom: 6px;"><?php echo esc($mission_block['title']); ?></h3>
                    <p style="font-size: 0.9rem; color: var(--color-text-secondary-dark); line-height: 1.5;"><?php echo esc($mission_block['content']); ?></p>
                </div>
                <div class="glass-card glow-card" style="border-color: rgba(124,58,237,0.25); padding: 1.5rem;">
                    <span style="font-size: 0.72rem; color: var(--color-secondary); font-weight: 800; letter-spacing: 1px; text-transform: uppercase; display: block; margin-bottom: 4px;">GLOBAL STANDARD</span>
                    <h3 style="color: #ffffff; font-size: 1.25rem; margin-bottom: 6px;"><?php echo esc($vision_block['title']); ?></h3>
                    <p style="font-size: 0.9rem; color: var(--color-text-secondary-dark); line-height: 1.5;"><?php echo esc($vision_block['content']); ?></p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 3. What We Do — 4 Core Digital Pillars -->
<section class="section capabilities-section" style="background: #090e1a; border-top: var(--border-glass); border-bottom: var(--border-glass);">
    <div class="container reveal">
        <div style="text-align: center; max-width: 720px; margin: 0 auto var(--spacing-lg) auto;">
            <span style="font-family: var(--font-heading); font-size: 0.8rem; font-weight: 700; color: var(--color-accent); letter-spacing: 2px; text-transform: uppercase;">WHAT WE DO</span>
            <h2 style="color: #ffffff; margin-top: 0.4rem;">WebFalx Core Digital Pillars</h2>
            <p style="color: var(--color-text-secondary-dark); font-size: 0.95rem; margin-top: 0.5rem;">Four interconnected service disciplines built to equip your business with a complete digital ecosystem.</p>
        </div>

        <div class="grid grid-4" style="gap: var(--spacing-sm);">
            <div class="glass-card glow-card" style="padding: 1.5rem; border-radius: var(--radius-md); display: flex; flex-direction: column;">
                <div style="font-size: 0.75rem; font-weight: 800; color: var(--color-accent); letter-spacing: 1px; margin-bottom: 0.75rem;">01 &bull; WEB &amp; E-COMMERCE</div>
                <h3 style="font-size: 1.2rem; color: #ffffff; margin-bottom: 8px;">Custom Web Systems</h3>
                <p style="font-size: 0.85rem; color: var(--color-text-secondary-dark); line-height: 1.5; flex: 1;">Bespoke corporate websites, high-conversion Shopify stores, landing pages, and web apps built for fast loading and maximum conversions.</p>
                <a href="<?php echo BASE_URL; ?>services.php#web-dev" style="font-size: 0.8rem; color: var(--color-accent); font-weight: 600; text-decoration: none; margin-top: 1rem; display: inline-flex; align-items: center; gap: 4px;">Learn More &rarr;</a>
            </div>

            <div class="glass-card glow-card" style="padding: 1.5rem; border-radius: var(--radius-md); display: flex; flex-direction: column;">
                <div style="font-size: 0.75rem; font-weight: 800; color: var(--color-secondary); letter-spacing: 1px; margin-bottom: 0.75rem;">02 &bull; MOBILE APPS</div>
                <h3 style="font-size: 1.2rem; color: #ffffff; margin-bottom: 8px;">Mobile Applications</h3>
                <p style="font-size: 0.85rem; color: var(--color-text-secondary-dark); line-height: 1.5; flex: 1;">Native and cross-platform iOS and Android mobile apps designed for seamless user experiences, customer portals, and mobile commerce.</p>
                <a href="<?php echo BASE_URL; ?>services.php#mobile-apps" style="font-size: 0.8rem; color: var(--color-secondary); font-weight: 600; text-decoration: none; margin-top: 1rem; display: inline-flex; align-items: center; gap: 4px;">Learn More &rarr;</a>
            </div>

            <div class="glass-card glow-card" style="padding: 1.5rem; border-radius: var(--radius-md); display: flex; flex-direction: column;">
                <div style="font-size: 0.75rem; font-weight: 800; color: #38bdf8; letter-spacing: 1px; margin-bottom: 0.75rem;">03 &bull; SOFTWARE &amp; CRM</div>
                <h3 style="font-size: 1.2rem; color: #ffffff; margin-bottom: 8px;">Custom Software &amp; CRM</h3>
                <p style="font-size: 0.85rem; color: var(--color-text-secondary-dark); line-height: 1.5; flex: 1;">Tailored business CRM systems, lead pipeline management, automated administrative dashboards, and operational software.</p>
                <a href="<?php echo BASE_URL; ?>services.php#custom-software" style="font-size: 0.8rem; color: #38bdf8; font-weight: 600; text-decoration: none; margin-top: 1rem; display: inline-flex; align-items: center; gap: 4px;">Learn More &rarr;</a>
            </div>

            <div class="glass-card glow-card" style="padding: 1.5rem; border-radius: var(--radius-md); display: flex; flex-direction: column;">
                <div style="font-size: 0.75rem; font-weight: 800; color: #a78bfa; letter-spacing: 1px; margin-bottom: 0.75rem;">04 &bull; DIGITAL MARKETING</div>
                <h3 style="font-size: 1.2rem; color: #ffffff; margin-bottom: 8px;">Social &amp; Paid Growth</h3>
                <p style="font-size: 0.85rem; color: var(--color-text-secondary-dark); line-height: 1.5; flex: 1;">High-ROI Meta and Google ad campaigns, social media management, content production, and technical SEO strategies that drive qualified leads.</p>
                <a href="<?php echo BASE_URL; ?>services.php#social-media" style="font-size: 0.8rem; color: #a78bfa; font-weight: 600; text-decoration: none; margin-top: 1rem; display: inline-flex; align-items: center; gap: 4px;">Learn More &rarr;</a>
            </div>
        </div>
    </div>
</section>

<!-- 4. Our Structured Approach / Process -->
<section class="section process-section">
    <div class="container reveal">
        <div style="text-align: center; max-width: 720px; margin: 0 auto var(--spacing-lg) auto;">
            <span style="font-family: var(--font-heading); font-size: 0.8rem; font-weight: 700; color: var(--color-secondary); letter-spacing: 2px; text-transform: uppercase;">OUR METHODOLOGY</span>
            <h2 style="color: #ffffff; margin-top: 0.4rem;">How WebFalx Delivers Digital Results</h2>
            <p style="color: var(--color-text-secondary-dark); font-size: 0.95rem; margin-top: 0.5rem;">A disciplined, business-focused workflow engineered for clarity, speed, and long-term scalability.</p>
        </div>

        <div class="grid grid-3" style="gap: var(--spacing-sm);">
            <div class="glass-card" style="padding: 1.25rem;">
                <div style="font-size: 1.5rem; font-weight: 800; color: var(--color-accent); margin-bottom: 6px;">01</div>
                <h4 style="color: #ffffff; font-size: 1.1rem; margin-bottom: 6px;">Discovery &amp; Strategy</h4>
                <p style="font-size: 0.85rem; color: var(--color-text-secondary-dark); line-height: 1.5;">We thoroughly analyze your business goals, target audience, and operational requirements to formulate a strategic project blueprint.</p>
            </div>

            <div class="glass-card" style="padding: 1.25rem;">
                <div style="font-size: 1.5rem; font-weight: 800; color: var(--color-accent); margin-bottom: 6px;">02</div>
                <h4 style="color: #ffffff; font-size: 1.1rem; margin-bottom: 6px;">Architecture &amp; Planning</h4>
                <p style="font-size: 0.85rem; color: var(--color-text-secondary-dark); line-height: 1.5;">We define tech stacks, database schemas, API integrations, and UI wireframes to ensure seamless system interoperability.</p>
            </div>

            <div class="glass-card" style="padding: 1.25rem;">
                <div style="font-size: 1.5rem; font-weight: 800; color: var(--color-accent); margin-bottom: 6px;">03</div>
                <h4 style="color: #ffffff; font-size: 1.1rem; margin-bottom: 6px;">UI/UX Engineering</h4>
                <p style="font-size: 0.85rem; color: var(--color-text-secondary-dark); line-height: 1.5;">We craft visually compelling, conversion-optimized interfaces tailored for mobile responsiveness and dark-mode aesthetic perfection.</p>
            </div>

            <div class="glass-card" style="padding: 1.25rem;">
                <div style="font-size: 1.5rem; font-weight: 800; color: var(--color-secondary); margin-bottom: 6px;">04</div>
                <h4 style="color: #ffffff; font-size: 1.1rem; margin-bottom: 6px;">Custom Development</h4>
                <p style="font-size: 0.85rem; color: var(--color-text-secondary-dark); line-height: 1.5;">Our engineering team writes clean, modular, low-latency code for web, mobile apps, and custom software without template bloat.</p>
            </div>

            <div class="glass-card" style="padding: 1.25rem;">
                <div style="font-size: 1.5rem; font-weight: 800; color: var(--color-secondary); margin-bottom: 6px;">05</div>
                <h4 style="color: #ffffff; font-size: 1.1rem; margin-bottom: 6px;">QA &amp; Deployment</h4>
                <p style="font-size: 0.85rem; color: var(--color-text-secondary-dark); line-height: 1.5;">Comprehensive cross-browser testing, mobile device audits, and performance tuning before launching to your production domain.</p>
            </div>

            <div class="glass-card" style="padding: 1.25rem;">
                <div style="font-size: 1.5rem; font-weight: 800; color: var(--color-secondary); margin-bottom: 6px;">06</div>
                <h4 style="color: #ffffff; font-size: 1.1rem; margin-bottom: 6px;">Scaling &amp; Growth</h4>
                <p style="font-size: 0.85rem; color: var(--color-text-secondary-dark); line-height: 1.5;">Continuous monitoring, conversion rate optimization, and digital marketing scaling to grow leads and revenue month over month.</p>
            </div>
        </div>
    </div>
</section>

<!-- 5. Core Values -->
<?php if (!empty($core_values)): ?>
    <section class="section values-section" style="background: #090e1a; border-top: var(--border-glass); border-bottom: var(--border-glass);">
        <div class="container reveal">
            <div style="text-align: center; max-width: 700px; margin: 0 auto var(--spacing-lg) auto;">
                <span style="font-family: var(--font-heading); font-size: 0.8rem; font-weight: 700; color: var(--color-accent); letter-spacing: 2px; text-transform: uppercase;">VALUES SYSTEM</span>
                <h2 style="color: #ffffff; margin-top: 0.4rem;">Why Businesses Partner With WebFalx</h2>
            </div>
            
            <div class="grid grid-4">
                <?php foreach ($core_values as $val): ?>
                    <div class="glass-card glow-card" style="border-radius: var(--radius-md); padding: 1.25rem;">
                        <div style="color: var(--color-accent); margin-bottom: 8px; font-weight: 800; font-size: 1.25rem;">
                            &#9670;
                        </div>
                        <h3 style="font-size: 1.15rem; color: #ffffff; margin-bottom: 6px;"><?php echo esc($val['name']); ?></h3>
                        <p style="font-size: 0.85rem; line-height: 1.5; color: var(--color-text-secondary-dark);"><?php echo esc($val['description']); ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
<?php endif; ?>

<!-- 6. Milestones (If present) -->
<?php if (!empty($milestones)): ?>
    <section class="section timeline-section">
        <div class="container reveal">
            <div style="text-align: center; max-width: 700px; margin: 0 auto var(--spacing-lg) auto;">
                <span style="font-family: var(--font-heading); font-size: 0.8rem; font-weight: 700; color: var(--color-secondary); letter-spacing: 2px; text-transform: uppercase;">GROWTH MILESTONES</span>
                <h2 style="color: #ffffff; margin-top: 0.4rem;">The WebFalx Evolution Timeline</h2>
            </div>
            
            <div class="vertical-timeline">
                <?php foreach ($milestones as $mile): ?>
                    <div class="timeline-milestone">
                        <div class="milestone-year"><?php echo esc($mile['year']); ?></div>
                        <div class="glass-card" style="display: flex; gap: var(--spacing-sm); align-items: center; flex-wrap: wrap; padding: 1rem;">
                            <?php if ($mile['image_url']): ?>
                                <img src="<?php echo esc_url($mile['image_url']); ?>" alt="<?php echo esc_attr($mile['title']); ?>" style="width: 100px; height: 75px; object-fit: cover; border-radius: var(--radius-sm);">
                            <?php endif; ?>
                            <div style="flex: 1; min-width: 200px;">
                                <h4 style="color: #ffffff; font-size: 1.15rem; margin-bottom: 4px;"><?php echo esc($mile['title']); ?></h4>
                                <p style="font-size: 0.85rem; color: var(--color-text-secondary-dark);"><?php echo esc($mile['description']); ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
<?php endif; ?>

<!-- 7. Tech Stack & Industries Served -->
<?php if (!empty($technologies) || !empty($industries)): ?>
    <section class="section tech-industries-section" style="background: #090e1a; border-top: var(--border-glass); border-bottom: var(--border-glass);">
        <div class="container reveal">
            <div class="grid grid-2" style="gap: var(--spacing-md); align-items: start;">
                <?php if (!empty($technologies)): ?>
                    <div class="reveal-left">
                        <h3 style="font-size: 1.5rem; color: #ffffff; margin-bottom: 1rem;">Engineering Stack</h3>
                        <div style="display: flex; flex-wrap: wrap; gap: 8px;">
                            <?php foreach ($technologies as $tech): ?>
                                <span style="font-size: 0.8rem; padding: 6px 12px; background: rgba(255,255,255,0.03); border: var(--border-glass); border-radius: var(--radius-sm); color: #ffffff; font-weight: 500;"><?php echo esc($tech['name']); ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if (!empty($industries)): ?>
                    <div class="reveal-right">
                        <h3 style="font-size: 1.5rem; color: #ffffff; margin-bottom: 1rem;">Industries We Serve</h3>
                        <div style="display: flex; flex-direction: column; gap: var(--spacing-xs);">
                            <?php foreach ($industries as $ind): ?>
                                <div class="glass-card" style="padding: 12px 16px;">
                                    <h4 style="font-size: 1rem; color: #ffffff; margin-bottom: 2px;"><?php echo esc($ind['name']); ?></h4>
                                    <p style="font-size: 0.82rem; color: var(--color-text-secondary-dark);"><?php echo esc($ind['description']); ?></p>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
<?php endif; ?>

<!-- 8. Conversion CTA -->
<section id="contact" class="section cta-section" style="padding: var(--spacing-lg) 0;">
    <div class="container reveal">
        <div class="glass-card glow-card" style="text-align: center; padding: var(--spacing-lg) var(--spacing-md); position: relative; overflow: hidden; border-radius: var(--radius-lg);">
            <div style="position: absolute; top: -50%; left: -50%; width: 200%; height: 200%; background: var(--gradient-dark-glow); z-index: 1; pointer-events: none;"></div>
            
            <div style="position: relative; z-index: 2; max-width: 720px; margin: 0 auto;">
                <span style="font-family: var(--font-heading); font-size: 0.8rem; font-weight: 700; color: var(--color-accent); letter-spacing: 2px; text-transform: uppercase;">START YOUR DIGITAL PROJECT</span>
                <h2 class="gradient-text" style="font-size: 2.4rem; margin-bottom: var(--spacing-sm); line-height: 1.2;">Let's Collaborate On Your Product</h2>
                <p style="margin-bottom: var(--spacing-md); font-size: 1.05rem; color: var(--color-text-secondary-dark);">Partner with WebFalx today for custom web engineering, mobile app development, CRM software, and performance digital growth.</p>
                <div style="display: flex; gap: var(--spacing-sm); justify-content: center; flex-wrap: wrap;">
                    <a href="tel:<?php echo esc_attr(APP_PHONE); ?>" class="btn btn-primary">Call: <?php echo esc(APP_PHONE); ?></a>
                    <a href="mailto:<?php echo esc_attr(get_setting('contact_email', 'business@webfalx.com')); ?>" class="btn btn-secondary">Email WebFalx Team</a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
