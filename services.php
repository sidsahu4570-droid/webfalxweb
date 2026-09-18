<?php
/**
 * WebFalx Services Catalog Page
 * 4 Primary Digital Categories: Web & E-commerce, Mobile App Development, Custom Software & CRM, Social Media Marketing
 */

require_once __DIR__ . '/includes/functions.php';

// Global configurations override for SEO Meta
$page_seo = [
    'title' => 'Digital Solutions: Web, Mobile Apps, Custom CRM & Social Media Growth | WebFalx',
    'description' => 'Explore WebFalx digital capabilities: Custom Websites & E-commerce, Android/iOS Mobile Apps, Tailored CRM & Software Systems, and High-ROI Social Media Marketing.'
];

require_once __DIR__ . '/includes/header.php';
?>

<!-- 1. Services Hero Banner -->
<section class="section services-hero" style="padding: var(--spacing-xl) 0 var(--spacing-md) 0; overflow: hidden; background: linear-gradient(180deg, #090e1a 0%, var(--color-bg-dark) 100%);">
    <div class="container reveal">
        <div style="max-width: 820px; margin: 0 auto; text-align: center;">
            <span style="display: inline-flex; align-items: center; gap: 6px; font-family: var(--font-heading); font-size: 0.8rem; font-weight: 700; color: var(--color-accent); letter-spacing: 2px; text-transform: uppercase; background: rgba(6,182,212,0.1); border: 1px solid rgba(6,182,212,0.25); padding: 4px 12px; border-radius: var(--radius-full); margin-bottom: 0.75rem;">
                ⚡ COMPLETE DIGITAL INFRASTRUCTURE
            </span>
            <h1 class="gradient-text" style="font-size: clamp(2.4rem, 4.5vw, 3.4rem); line-height: 1.15; margin: 0.25rem 0 0.75rem 0;">
                Web, Apps, Software &amp; Growth — Built Around Your Business
            </h1>
            <p style="font-size: 1.1rem; line-height: 1.6; color: var(--color-text-secondary-dark); margin: 0 auto; max-width: 680px;">
                From high-conversion websites to custom mobile apps, tailored CRM systems, and data-driven marketing campaigns — we design, engineer, and scale digital systems for your business.
            </p>
        </div>
    </div>
</section>

<!-- 2. Fast Navigation Category Pills -->
<section class="section filter-panel-section" style="padding: 1rem 0; position: relative; z-index: 10;">
    <div class="container reveal">
        <div class="glass-card search-filter-wrapper" style="padding: 0.85rem 1.25rem; border-radius: var(--radius-sm); display: flex; justify-content: center; flex-wrap: wrap; gap: 8px;">
            <a href="#web-dev" class="filter-btn" style="text-decoration: none;">01. Web &amp; E-commerce</a>
            <a href="#mobile-apps" class="filter-btn" style="text-decoration: none;">02. Mobile App Development</a>
            <a href="#custom-software" class="filter-btn" style="text-decoration: none;">03. Custom Software &amp; CRM</a>
            <a href="#social-media" class="filter-btn" style="text-decoration: none;">04. Social Media Marketing</a>
            <a href="#solutions" class="filter-btn" style="text-decoration: none; color: var(--color-accent); font-weight: 700;">★ Connected Ecosystem</a>
        </div>
    </div>
</section>

<!-- ========================================================================= -->
<!-- CATEGORY A: WEB & E-COMMERCE DEVELOPMENT -->
<!-- ========================================================================= -->
<section id="web-dev" class="section services-category-section" style="padding: 4rem 0; border-top: var(--border-glass);">
    <div class="container reveal">
        
        <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 2.25rem; flex-wrap: wrap; gap: 1rem;">
            <div>
                <span style="font-size: 0.8rem; font-weight: 800; color: var(--color-primary); letter-spacing: 1.5px; text-transform: uppercase;">CATEGORY 01</span>
                <h2 style="font-size: clamp(1.8rem, 3.5vw, 2.4rem); margin: 0.25rem 0 0.4rem 0; color: #ffffff;">
                    Websites &amp; E-commerce Development
                </h2>
                <p style="color: var(--color-text-secondary-dark); font-size: 1rem; margin: 0; max-width: 650px;">
                    High-performance websites, stores, and conversion-focused digital experiences engineered without template bloat.
                </p>
            </div>
            <a href="<?php echo BASE_URL; ?>contact.php" class="btn btn-primary" style="padding: 0.6rem 1.4rem; font-size: 0.85rem;">
                Explore Web Scope &rarr;
            </a>
        </div>

        <!-- 4 Web Cards Grid -->
        <div class="grid grid-4" style="gap: 1.25rem; margin-bottom: 2rem;">
            <div class="glass-card glow-card" style="padding: 1.5rem; border-radius: var(--radius-md);">
                <div style="font-size: 1.6rem; margin-bottom: 8px;">🌐</div>
                <h3 style="font-size: 1.15rem; color: #fff; margin-bottom: 6px;">Business Websites</h3>
                <p style="font-size: 0.85rem; color: var(--color-text-secondary-dark); line-height: 1.5; margin-bottom: 1rem;">
                    Custom corporate and service business websites designed for instant authority and high lead generation.
                </p>
                <div style="font-size: 0.75rem; color: var(--color-accent); font-weight: 600;">✓ Fast Load • SEO Ready</div>
            </div>

            <div class="glass-card glow-card" style="padding: 1.5rem; border-radius: var(--radius-md);">
                <div style="font-size: 1.6rem; margin-bottom: 8px;">🏢</div>
                <h3 style="font-size: 1.15rem; color: #fff; margin-bottom: 6px;">Real Estate Websites</h3>
                <p style="font-size: 0.85rem; color: var(--color-text-secondary-dark); line-height: 1.5; margin-bottom: 1rem;">
                    Property showroom platforms with interactive maps, image galleries, and instant WhatsApp enquiry integration.
                </p>
                <div style="font-size: 0.75rem; color: var(--color-accent); font-weight: 600;">✓ Listings • WhatsApp Intake</div>
            </div>

            <div class="glass-card glow-card" style="padding: 1.5rem; border-radius: var(--radius-md);">
                <div style="font-size: 1.6rem; margin-bottom: 8px;">🛍️</div>
                <h3 style="font-size: 1.15rem; color: #fff; margin-bottom: 6px;">Shopify &amp; Custom E-com</h3>
                <p style="font-size: 0.85rem; color: var(--color-text-secondary-dark); line-height: 1.5; margin-bottom: 1rem;">
                    Luxury Liquid storefronts and headless architectures with AJAX slide-out carts and frictionless checkouts.
                </p>
                <div style="font-size: 0.75rem; color: var(--color-accent); font-weight: 600;">✓ Sub-second Load • High AOV</div>
            </div>

            <div class="glass-card glow-card" style="padding: 1.5rem; border-radius: var(--radius-md);">
                <div style="font-size: 1.6rem; margin-bottom: 8px;">🎯</div>
                <h3 style="font-size: 1.15rem; color: #fff; margin-bottom: 6px;">Landing Pages &amp; Redesigns</h3>
                <p style="font-size: 0.85rem; color: var(--color-text-secondary-dark); line-height: 1.5; margin-bottom: 1rem;">
                    Meta Ads and Google Ads landing pages designed using cognitive psychology to double conversion rates.
                </p>
                <div style="font-size: 0.75rem; color: var(--color-accent); font-weight: 600;">✓ A/B Tested • High ROI</div>
            </div>
        </div>

        <!-- Technologies Strip -->
        <div style="background: rgba(30, 41, 59, 0.5); border: 1px solid rgba(255, 255, 255, 0.08); border-radius: var(--radius-sm); padding: 12px 18px; display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; font-size: 0.82rem; color: #cbd5e1; gap: 10px;">
            <div><strong>Tech Stack:</strong> PHP 8 • JavaScript • HTML5/CSS3 • React • Next.js • Shopify Liquid • MySQL • Tailwind</div>
            <span style="color: var(--color-primary); font-weight: 700;">100% Custom Coded</span>
        </div>

    </div>
</section>

<!-- ========================================================================= -->
<!-- CATEGORY B: MOBILE APP DEVELOPMENT -->
<!-- ========================================================================= -->
<section id="mobile-apps" class="section services-category-section" style="background: #090e1a; padding: 4rem 0; border-top: var(--border-glass); border-bottom: var(--border-glass);">
    <div class="container reveal">
        
        <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 2.25rem; flex-wrap: wrap; gap: 1rem;">
            <div>
                <span style="font-size: 0.8rem; font-weight: 800; color: var(--color-secondary); letter-spacing: 1.5px; text-transform: uppercase;">CATEGORY 02</span>
                <h2 style="font-size: clamp(1.8rem, 3.5vw, 2.4rem); margin: 0.25rem 0 0.4rem 0; color: #ffffff;">
                    Apps Built Around Your Business.
                </h2>
                <p style="color: var(--color-text-secondary-dark); font-size: 1rem; margin: 0; max-width: 680px;">
                    From customer-facing apps to internal team applications, we design and develop custom mobile experiences for Android and iOS.
                </p>
            </div>
            <a href="<?php echo BASE_URL; ?>contact.php" class="btn btn-secondary" style="padding: 0.6rem 1.4rem; font-size: 0.85rem; border-color: var(--color-secondary); color: #c084fc;">
                Build My Mobile App &rarr;
            </a>
        </div>

        <!-- 3 Mobile App Scope Cards -->
        <div class="grid grid-3" style="gap: 1.5rem; margin-bottom: 2rem;">
            <div class="glass-card glow-card" style="padding: 1.75rem; border-radius: var(--radius-md); border-top: 3px solid var(--color-secondary);">
                <div style="font-size: 1.75rem; margin-bottom: 10px;">📱</div>
                <h3 style="font-size: 1.25rem; color: #fff; margin-bottom: 8px;">Customer Apps</h3>
                <p style="font-size: 0.88rem; color: var(--color-text-secondary-dark); line-height: 1.55; margin-bottom: 1rem;">
                    Give your customers a faster way to browse, book, buy, communicate or manage their account right from their pocket.
                </p>
                <div style="font-size: 0.78rem; color: #c084fc; font-weight: 600;">
                    ✓ Booking • E-commerce • Real Estate • Accounts
                </div>
            </div>

            <div class="glass-card glow-card" style="padding: 1.75rem; border-radius: var(--radius-md); border-top: 3px solid var(--color-secondary);">
                <div style="font-size: 1.75rem; margin-bottom: 10px;">💼</div>
                <h3 style="font-size: 1.25rem; color: #fff; margin-bottom: 8px;">Business &amp; Operations Apps</h3>
                <p style="font-size: 0.88rem; color: var(--color-text-secondary-dark); line-height: 1.55; margin-bottom: 1rem;">
                    Put your business operations in your team's pocket. Field sales, task tracking, inventory audits, and delivery staff coordination.
                </p>
                <div style="font-size: 0.78rem; color: #c084fc; font-weight: 600;">
                    ✓ Field Agents • Staff Portals • Delivery • Tasks
                </div>
            </div>

            <div class="glass-card glow-card" style="padding: 1.75rem; border-radius: var(--radius-md); border-top: 3px solid var(--color-secondary);">
                <div style="font-size: 1.75rem; margin-bottom: 10px;">🌐</div>
                <h3 style="font-size: 1.25rem; color: #fff; margin-bottom: 8px;">Marketplace &amp; Platforms</h3>
                <p style="font-size: 0.88rem; color: var(--color-text-secondary-dark); line-height: 1.55; margin-bottom: 1rem;">
                    Connect customers, vendors, service providers and administrators in one responsive, secure ecosystem.
                </p>
                <div style="font-size: 0.78rem; color: #c084fc; font-weight: 600;">
                    ✓ Multi-Vendor • On-Demand • Service Portals
                </div>
            </div>
        </div>

        <!-- WHAT WE CAN BUILD TAGS -->
        <div style="background: rgba(15, 23, 42, 0.7); border: 1px solid rgba(255, 255, 255, 0.08); border-radius: var(--radius-md); padding: 1.5rem; margin-bottom: 1.25rem;">
            <div style="font-size: 0.8rem; font-weight: 800; color: #c084fc; letter-spacing: 1px; text-transform: uppercase; margin-bottom: 0.75rem;">
                WHAT WE CAN BUILD:
            </div>
            <div style="display: flex; flex-wrap: wrap; gap: 8px; font-size: 0.8rem; color: #cbd5e1;">
                <span style="background: rgba(255,255,255,0.04); padding: 4px 10px; border-radius: 4px;">Real Estate Apps</span>
                <span style="background: rgba(255,255,255,0.04); padding: 4px 10px; border-radius: 4px;">E-commerce Apps</span>
                <span style="background: rgba(255,255,255,0.04); padding: 4px 10px; border-radius: 4px;">Education &amp; Student Apps</span>
                <span style="background: rgba(255,255,255,0.04); padding: 4px 10px; border-radius: 4px;">Healthcare &amp; Clinic Apps</span>
                <span style="background: rgba(255,255,255,0.04); padding: 4px 10px; border-radius: 4px;">Fitness &amp; Membership</span>
                <span style="background: rgba(255,255,255,0.04); padding: 4px 10px; border-radius: 4px;">Food Delivery &amp; Restaurant</span>
                <span style="background: rgba(255,255,255,0.04); padding: 4px 10px; border-radius: 4px;">Appointment Booking</span>
                <span style="background: rgba(255,255,255,0.04); padding: 4px 10px; border-radius: 4px;">Marketplaces</span>
                <span style="background: rgba(255,255,255,0.04); padding: 4px 10px; border-radius: 4px;">Logistics &amp; Tracking</span>
                <span style="background: rgba(255,255,255,0.04); padding: 4px 10px; border-radius: 4px;">Service Businesses</span>
                <span style="background: rgba(255,255,255,0.04); padding: 4px 10px; border-radius: 4px;">Property Management</span>
                <span style="background: rgba(255,255,255,0.04); padding: 4px 10px; border-radius: 4px;">Custom Business Tools</span>
            </div>
        </div>

        <!-- APP TECH STRIP -->
        <div style="background: rgba(30, 41, 59, 0.4); border: 1px solid rgba(255, 255, 255, 0.08); border-radius: var(--radius-sm); padding: 12px 18px; font-size: 0.8rem; color: #94a3b8; display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 8px;">
            <div><strong>Mobile Technologies:</strong> Flutter • React Native • Kotlin • Swift • Firebase • REST APIs • Push Notifications • Maps • Payments • Auth</div>
            <div><em>* Selected according to project requirements and performance needs.</em></div>
        </div>

    </div>
</section>

<!-- ========================================================================= -->
<!-- CATEGORY C: CUSTOM SOFTWARE & CRM -->
<!-- ========================================================================= -->
<section id="custom-software" class="section services-category-section" style="padding: 4rem 0;">
    <div class="container reveal">
        
        <div style="text-align: center; max-width: 780px; margin: 0 auto 3rem auto;">
            <span style="font-size: 0.8rem; font-weight: 800; color: var(--color-accent); letter-spacing: 1.5px; text-transform: uppercase;">CATEGORY 03</span>
            <h2 style="font-size: clamp(1.8rem, 3.8vw, 2.5rem); margin: 0.25rem 0 0.5rem 0; color: #ffffff; line-height: 1.2;">
                Your Business Doesn't Work Like Everyone Else. <br>
                <span class="re-gradient-text">Why should your software?</span>
            </h2>
            <p style="color: var(--color-text-secondary-dark); font-size: 1.05rem; margin: 0 auto; max-width: 680px;">
                Stop forcing your business into rigid, overpriced generic SaaS. We build custom CRM and operational systems around the way your team actually works.
            </p>
        </div>

        <!-- Interactive Visual CRM Dashboard Mockup -->
        <div class="glass-card glow-card" style="padding: 1.75rem; border-radius: var(--radius-lg); border: 1px solid rgba(6,182,212,0.35); margin-bottom: 2.5rem;">
            
            <!-- Dashboard Top Header Bar -->
            <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid rgba(255, 255, 255, 0.08); padding-bottom: 1rem; margin-bottom: 1.25rem; flex-wrap: wrap; gap: 10px;">
                <div style="display: flex; align-items: center; gap: 10px;">
                    <span style="background: linear-gradient(135deg, #06b6d4, #38bdf8); color: #0f172a; font-weight: 900; padding: 4px 10px; border-radius: 4px; font-size: 0.8rem;">CRM</span>
                    <strong style="font-size: 1.1rem; color: #ffffff;">Executive Sales &amp; Operations Portal</strong>
                </div>
                <div style="display: flex; gap: 8px; font-size: 0.75rem;">
                    <span style="background: rgba(16,185,129,0.2); color: #a7f3d0; border: 1px solid #10b981; padding: 3px 10px; border-radius: 4px; font-weight: 700;">● Live Pipeline</span>
                    <span style="background: rgba(255,255,255,0.06); color: #cbd5e1; padding: 3px 10px; border-radius: 4px;">WhatsApp Auto-Active</span>
                </div>
            </div>

            <!-- Dashboard Mini Metrics Row -->
            <div class="grid grid-4" style="gap: 10px; margin-bottom: 1.25rem;">
                <div style="background: rgba(15,23,42,0.8); border: 1px solid rgba(255,255,255,0.06); border-radius: var(--radius-sm); padding: 10px;">
                    <div style="font-size: 0.7rem; color: #94a3b8; text-transform: uppercase;">Total Active Leads</div>
                    <div style="font-size: 1.3rem; font-weight: 800; color: #38bdf8;">142</div>
                    <div style="font-size: 0.68rem; color: #10b981;">+24 this week</div>
                </div>
                <div style="background: rgba(15,23,42,0.8); border: 1px solid rgba(255,255,255,0.06); border-radius: var(--radius-sm); padding: 10px;">
                    <div style="font-size: 0.7rem; color: #94a3b8; text-transform: uppercase;">Follow-Ups Scheduled</div>
                    <div style="font-size: 1.3rem; font-weight: 800; color: #c084fc;">38</div>
                    <div style="font-size: 0.68rem; color: #cbd5e1;">12 pending today</div>
                </div>
                <div style="background: rgba(15,23,42,0.8); border: 1px solid rgba(255,255,255,0.06); border-radius: var(--radius-sm); padding: 10px;">
                    <div style="font-size: 0.7rem; color: #94a3b8; text-transform: uppercase;">Conversion Rate</div>
                    <div style="font-size: 1.3rem; font-weight: 800; color: #10b981;">28.4%</div>
                    <div style="font-size: 0.68rem; color: #10b981;">+6.2% vs last month</div>
                </div>
                <div style="background: rgba(15,23,42,0.8); border: 1px solid rgba(255,255,255,0.06); border-radius: var(--radius-sm); padding: 10px;">
                    <div style="font-size: 0.7rem; color: #94a3b8; text-transform: uppercase;">Pipeline Value</div>
                    <div style="font-size: 1.3rem; font-weight: 800; color: #ffffff;">$428,000</div>
                    <div style="font-size: 0.68rem; color: #67e8f9;">Real-time sync</div>
                </div>
            </div>

            <!-- Pipeline Visual Stages -->
            <div style="background: rgba(15, 23, 42, 0.9); border: 1px solid rgba(255, 255, 255, 0.08); border-radius: var(--radius-sm); padding: 1rem;">
                <div style="font-size: 0.75rem; color: #cbd5e1; font-weight: 700; margin-bottom: 8px;">CUSTOM PIPELINE STAGES</div>
                <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 8px; font-size: 0.75rem;">
                    <div style="background: #1e293b; padding: 8px; border-radius: 4px; border-top: 2px solid #38bdf8;">
                        <strong style="color: #fff;">1. New Inquiries (42)</strong>
                        <div style="font-size: 0.68rem; color: #94a3b8; margin-top: 4px;">Website &amp; Meta Ads</div>
                    </div>
                    <div style="background: #1e293b; padding: 8px; border-radius: 4px; border-top: 2px solid #a855f7;">
                        <strong style="color: #fff;">2. Contacted / WA (58)</strong>
                        <div style="font-size: 0.68rem; color: #94a3b8; margin-top: 4px;">Auto-reply dispatched</div>
                    </div>
                    <div style="background: #1e293b; padding: 8px; border-radius: 4px; border-top: 2px solid #f59e0b;">
                        <strong style="color: #fff;">3. Meeting / Visit (26)</strong>
                        <div style="font-size: 0.68rem; color: #94a3b8; margin-top: 4px;">Calendar booked</div>
                    </div>
                    <div style="background: #1e293b; padding: 8px; border-radius: 4px; border-top: 2px solid #10b981;">
                        <strong style="color: #fff;">4. Won / Closed (16)</strong>
                        <div style="font-size: 0.68rem; color: #94a3b8; margin-top: 4px;">Invoice generated</div>
                    </div>
                </div>
            </div>

        </div>

        <!-- 6 Core CRM Modules -->
        <div class="grid grid-3" style="gap: 1.25rem; margin-bottom: 2rem;">
            <div class="re-card">
                <div style="font-size: 1.5rem; margin-bottom: 6px;">📥</div>
                <h3 style="font-size: 1.15rem; color: #fff; margin-bottom: 4px;">LEADS</h3>
                <p style="font-size: 0.85rem; color: var(--color-text-secondary-dark); line-height: 1.5;">
                    Capture, assign, qualify and track every enquiry automatically from all marketing channels.
                </p>
            </div>

            <div class="re-card">
                <div style="font-size: 1.5rem; margin-bottom: 6px;">⚡</div>
                <h3 style="font-size: 1.15rem; color: #fff; margin-bottom: 4px;">AUTOMATION</h3>
                <p style="font-size: 0.85rem; color: var(--color-text-secondary-dark); line-height: 1.5;">
                    Automate repetitive follow-ups, team task assignments, and stage notifications without manual work.
                </p>
            </div>

            <div class="re-card">
                <div style="font-size: 1.5rem; margin-bottom: 6px;">💬</div>
                <h3 style="font-size: 1.15rem; color: #fff; margin-bottom: 4px;">COMMUNICATION</h3>
                <p style="font-size: 0.85rem; color: var(--color-text-secondary-dark); line-height: 1.5;">
                    Connect WhatsApp, email, SMS and calling channels directly into client records for immediate follow-up.
                </p>
            </div>

            <div class="re-card">
                <div style="font-size: 1.5rem; margin-bottom: 6px;">📊</div>
                <h3 style="font-size: 1.15rem; color: #fff; margin-bottom: 4px;">REPORTING</h3>
                <p style="font-size: 0.85rem; color: var(--color-text-secondary-dark); line-height: 1.5;">
                    See live business performance, sales team metrics, and conversion statistics on clean visual dashboards.
                </p>
            </div>

            <div class="re-card">
                <div style="font-size: 1.5rem; margin-bottom: 6px;">🔗</div>
                <h3 style="font-size: 1.15rem; color: #fff; margin-bottom: 4px;">INTEGRATIONS</h3>
                <p style="font-size: 0.85rem; color: var(--color-text-secondary-dark); line-height: 1.5;">
                    Connect your website, ads, forms, payment gateways, accounting, and third-party APIs seamlessly.
                </p>
            </div>

            <div class="re-card">
                <div style="font-size: 1.5rem; margin-bottom: 6px;">📱</div>
                <h3 style="font-size: 1.15rem; color: #fff; margin-bottom: 4px;">MOBILE ACCESS</h3>
                <p style="font-size: 0.85rem; color: var(--color-text-secondary-dark); line-height: 1.5;">
                    Give your executive team and field agents instant access to client history and tasks on the move.
                </p>
            </div>
        </div>

        <div style="text-align: center;">
            <a href="<?php echo BASE_URL; ?>contact.php" class="btn btn-primary">
                Build My Custom System &rarr;
            </a>
        </div>

    </div>
</section>

<!-- ========================================================================= -->
<!-- CATEGORY D: SOCIAL MEDIA MARKETING -->
<!-- ========================================================================= -->
<section id="social-media" class="section services-category-section" style="background: #090e1a; padding: 4rem 0; border-top: var(--border-glass); border-bottom: var(--border-glass);">
    <div class="container reveal">
        
        <div style="text-align: center; max-width: 800px; margin: 0 auto 3rem auto;">
            <span style="font-size: 0.8rem; font-weight: 800; color: #10b981; letter-spacing: 1.5px; text-transform: uppercase;">CATEGORY 04</span>
            <h2 style="font-size: clamp(1.8rem, 3.8vw, 2.5rem); margin: 0.25rem 0 0.5rem 0; color: #ffffff; line-height: 1.2;">
                Social Media That Does More Than Fill Your Feed.
            </h2>
            <p style="color: var(--color-text-secondary-dark); font-size: 1.05rem; margin: 0 auto; max-width: 680px;">
                We handle the strategy, content, creative production, publishing, community and paid growth behind your social presence.
            </p>
        </div>

        <!-- 5 Pillars Architecture Grid -->
        <div class="grid grid-3" style="gap: 1.25rem; margin-bottom: 2rem;">
            
            <!-- Pillar 1 -->
            <div class="glass-card glow-card" style="padding: 1.5rem; border-radius: var(--radius-md);">
                <span style="font-size: 0.75rem; color: #10b981; font-weight: 800; letter-spacing: 1px;">01 — STRATEGY</span>
                <h3 style="font-size: 1.2rem; color: #fff; margin: 4px 0 8px 0;">Audience &amp; Positioning</h3>
                <div style="display: flex; flex-direction: column; gap: 4px; font-size: 0.82rem; color: #cbd5e1;">
                    <div>✓ Audience &amp; competitor research</div>
                    <div>✓ Core content pillar mapping</div>
                    <div>✓ Platform selection strategy</div>
                    <div>✓ Monthly campaign planning</div>
                </div>
            </div>

            <!-- Pillar 2 -->
            <div class="glass-card glow-card" style="padding: 1.5rem; border-radius: var(--radius-md);">
                <span style="font-size: 0.75rem; color: #10b981; font-weight: 800; letter-spacing: 1px;">02 — CONTENT</span>
                <h3 style="font-size: 1.2rem; color: #fff; margin: 4px 0 8px 0;">Creative Production</h3>
                <div style="display: flex; flex-direction: column; gap: 4px; font-size: 0.82rem; color: #cbd5e1;">
                    <div>✓ Static posts &amp; high-value carousels</div>
                    <div>✓ Engaging Reels &amp; short video edits</div>
                    <div>✓ Stories, hooks &amp; persuasive copy</div>
                    <div>✓ Monthly strategic content calendar</div>
                </div>
            </div>

            <!-- Pillar 3 -->
            <div class="glass-card glow-card" style="padding: 1.5rem; border-radius: var(--radius-md);">
                <span style="font-size: 0.75rem; color: #10b981; font-weight: 800; letter-spacing: 1px;">03 — MANAGEMENT</span>
                <h3 style="font-size: 1.2rem; color: #fff; margin: 4px 0 8px 0;">Publishing &amp; Community</h3>
                <div style="display: flex; flex-direction: column; gap: 4px; font-size: 0.82rem; color: #cbd5e1;">
                    <div>✓ Profile optimization &amp; branding</div>
                    <div>✓ Timely scheduling &amp; publishing</div>
                    <div>✓ Comment &amp; DM response management</div>
                    <div>✓ Active community engagement</div>
                </div>
            </div>

            <!-- Pillar 4 -->
            <div class="glass-card glow-card" style="padding: 1.5rem; border-radius: var(--radius-md);">
                <span style="font-size: 0.75rem; color: #10b981; font-weight: 800; letter-spacing: 1px;">04 — PAID GROWTH</span>
                <h3 style="font-size: 1.2rem; color: #fff; margin: 4px 0 8px 0;">Meta Ads &amp; Paid Funnels</h3>
                <div style="display: flex; flex-direction: column; gap: 4px; font-size: 0.82rem; color: #cbd5e1;">
                    <div>✓ Lead generation &amp; conversion campaigns</div>
                    <div>✓ Retargeting warm prospects</div>
                    <div>✓ Continuous creative A/B testing</div>
                    <div>✓ Budget &amp; ROAS optimization</div>
                </div>
            </div>

            <!-- Pillar 5 -->
            <div class="glass-card glow-card" style="padding: 1.5rem; border-radius: var(--radius-md);">
                <span style="font-size: 0.75rem; color: #10b981; font-weight: 800; letter-spacing: 1px;">05 — ANALYTICS</span>
                <h3 style="font-size: 1.2rem; color: #fff; margin: 4px 0 8px 0;">Performance Tracking</h3>
                <div style="display: flex; flex-direction: column; gap: 4px; font-size: 0.82rem; color: #cbd5e1;">
                    <div>✓ Reach, impressions &amp; engagement metrics</div>
                    <div>✓ Lead intake &amp; conversion tracking</div>
                    <div>✓ Transparent monthly reporting</div>
                    <div>✓ Actionable growth recommendations</div>
                </div>
            </div>

            <!-- Platform Strip Card -->
            <div class="glass-card glow-card" style="padding: 1.5rem; border-radius: var(--radius-md); display: flex; flex-direction: column; justify-content: space-between;">
                <div>
                    <span style="font-size: 0.75rem; color: var(--color-accent); font-weight: 800; letter-spacing: 1px;">PLATFORMS WE MANAGE</span>
                    <h3 style="font-size: 1.2rem; color: #fff; margin: 4px 0 8px 0;">Omnichannel Reach</h3>
                    <div style="display: flex; flex-wrap: wrap; gap: 6px; font-size: 0.8rem; color: #f1f5f9; margin-top: 8px;">
                        <span style="background: rgba(255,255,255,0.06); padding: 4px 8px; border-radius: 4px;">Instagram</span>
                        <span style="background: rgba(255,255,255,0.06); padding: 4px 8px; border-radius: 4px;">Facebook</span>
                        <span style="background: rgba(255,255,255,0.06); padding: 4px 8px; border-radius: 4px;">LinkedIn</span>
                        <span style="background: rgba(255,255,255,0.06); padding: 4px 8px; border-radius: 4px;">YouTube</span>
                        <span style="background: rgba(255,255,255,0.06); padding: 4px 8px; border-radius: 4px;">X (Twitter)</span>
                    </div>
                </div>
                <div style="font-size: 0.75rem; color: #94a3b8; margin-top: 10px;">
                    <em>* Organic authority + targeted paid advertising.</em>
                </div>
            </div>

        </div>

        <div style="text-align: center;">
            <a href="<?php echo BASE_URL; ?>contact.php" class="btn btn-primary">
                Grow My Social Presence &rarr;
            </a>
        </div>

    </div>
</section>

<!-- ========================================================================= -->
<!-- 5. CONNECTED DIGITAL ECOSYSTEM SECTION -->
<!-- ========================================================================= -->
<section id="solutions" class="section ecosystem-section" style="padding: 4rem 0;">
    <div class="container reveal" style="max-width: 980px;">
        <div style="text-align: center; max-width: 760px; margin: 0 auto 2.5rem auto;">
            <span style="font-family: var(--font-heading); font-size: 0.8rem; font-weight: 700; color: var(--color-accent); letter-spacing: 2px; text-transform: uppercase;">THE UNIFIED SOLUTION</span>
            <h2 style="font-size: clamp(1.8rem, 3.8vw, 2.5rem); margin: 0.35rem 0 0.5rem 0; line-height: 1.2;">
                One Digital Ecosystem. Not Four Separate Tools.
            </h2>
            <p style="color: var(--color-text-secondary-dark); font-size: 1.05rem; line-height: 1.5; margin: 0;">
                We don't just build individual digital assets. We connect them into one business ecosystem.
            </p>
        </div>

        <div class="glass-card glow-card" style="padding: 2.25rem; border-radius: var(--radius-lg); border: 1px solid rgba(6,182,212,0.35);">
            <div style="display: flex; flex-wrap: wrap; justify-content: center; align-items: center; gap: 8px 12px; margin-bottom: 1.75rem;">
                <div style="background: rgba(16,185,129,0.15); border: 1px solid #10b981; border-radius: var(--radius-sm); padding: 8px 12px; font-size: 0.8rem; font-weight: 700; color: #a7f3d0;">
                    📢 Meta Ads / Social
                </div>
                <span style="color: var(--color-accent); font-weight: 800;">&rarr;</span>
                <div style="background: rgba(37,99,235,0.15); border: 1px solid var(--color-primary); border-radius: var(--radius-sm); padding: 8px 12px; font-size: 0.8rem; font-weight: 700; color: #93c5fd;">
                    🌐 Landing Page / Website
                </div>
                <span style="color: var(--color-accent); font-weight: 800;">&rarr;</span>
                <div style="background: rgba(6,182,212,0.15); border: 1px solid var(--color-accent); border-radius: var(--radius-sm); padding: 8px 12px; font-size: 0.8rem; font-weight: 700; color: #67e8f9;">
                    📩 Lead Capture
                </div>
                <span style="color: var(--color-accent); font-weight: 800;">&rarr;</span>
                <div style="background: rgba(124,58,237,0.15); border: 1px solid var(--color-secondary); border-radius: var(--radius-sm); padding: 8px 12px; font-size: 0.8rem; font-weight: 700; color: #c084fc;">
                    ⚙️ Custom CRM
                </div>
                <span style="color: var(--color-accent); font-weight: 800;">&rarr;</span>
                <div style="background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.15); border-radius: var(--radius-sm); padding: 8px 12px; font-size: 0.8rem; font-weight: 700; color: #ffffff;">
                    💬 WhatsApp Follow-up
                </div>
                <span style="color: var(--color-accent); font-weight: 800;">&rarr;</span>
                <div style="background: rgba(124,58,237,0.15); border: 1px solid #a855f7; border-radius: var(--radius-sm); padding: 8px 12px; font-size: 0.8rem; font-weight: 700; color: #e9d5ff;">
                    📱 Mobile App
                </div>
                <span style="color: var(--color-accent); font-weight: 800;">&rarr;</span>
                <div style="background: rgba(16,185,129,0.15); border: 1px solid #10b981; border-radius: var(--radius-sm); padding: 8px 12px; font-size: 0.8rem; font-weight: 700; color: #a7f3d0;">
                    📊 Closed Revenue
                </div>
            </div>

            <div style="text-align: center; border-top: 1px solid rgba(255,255,255,0.08); padding-top: 1.25rem;">
                <a href="<?php echo BASE_URL; ?>contact.php" class="btn btn-primary" style="padding: 0.85rem 2rem;">
                    Discuss Your Business Ecosystem &rarr;
                </a>
            </div>
        </div>
    </div>
</section>

<!-- 6. Global Conversion CTA Segment -->
<section id="contact" class="section cta-section" style="padding: var(--spacing-lg) 0; border-top: var(--border-glass);">
    <div class="container reveal">
        <div class="glass-card glow-card" style="text-align: center; padding: var(--spacing-lg) var(--spacing-md); position: relative; overflow: hidden; border-radius: var(--radius-lg);">
            <div style="position: absolute; top: -50%; left: -50%; width: 200%; height: 200%; background: var(--gradient-dark-glow); z-index: 1; pointer-events: none;"></div>
            
            <div style="position: relative; z-index: 2; max-width: 720px; margin: 0 auto;">
                <span style="font-family: var(--font-heading); font-size: 0.8rem; font-weight: 700; color: var(--color-accent); letter-spacing: 2px; text-transform: uppercase;">READY TO GET STARTED?</span>
                <h2 class="gradient-text" style="font-size: clamp(2rem, 4vw, 2.5rem); margin-bottom: var(--spacing-sm); line-height: 1.2;">
                    Tell Us What You Need
                </h2>
                <p style="margin-bottom: var(--spacing-md); font-size: 1.05rem; color: var(--color-text-secondary-dark);">
                    Whether you need a custom website, mobile app, CRM software, or social media growth — our senior technical team is ready to consult.
                </p>
                <div style="display: flex; gap: var(--spacing-sm); justify-content: center; flex-wrap: wrap;">
                    <a href="<?php echo BASE_URL; ?>contact.php" class="btn btn-primary">Tell Us What You Need</a>
                    <a href="tel:<?php echo esc_attr(APP_PHONE); ?>" class="btn btn-secondary">Call: <?php echo esc(APP_PHONE); ?></a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
