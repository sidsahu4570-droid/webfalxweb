<?php
/**
 * WebFalx Dedicated Solutions Page
 * Unified Digital Ecosystem: Websites & E-Commerce, Mobile Apps, Custom Software & CRM, Social Media & Marketing, Business Automation & Integrations, Industry Blueprints
 */

require_once __DIR__ . '/includes/functions.php';

// Global configurations override for SEO Meta
$page_seo = [
    'title' => 'Digital Solutions for Businesses | WebFalx',
    'description' => 'WebFalx provides custom digital solutions including website development, mobile app development, custom CRM software, social media marketing, and business automation. Build your connected digital ecosystem.',
    'keywords' => 'digital solutions, website development, mobile app development, custom software, CRM development, social media marketing, business automation, WebFalx'
];

require_once __DIR__ . '/includes/header.php';
?>

<!-- 1. Solutions Hero Banner -->
<section class="section solutions-hero" style="padding: var(--spacing-xl) 0 var(--spacing-md) 0; overflow: hidden; background: linear-gradient(180deg, #090e1a 0%, var(--color-bg-dark) 100%);">
    <div class="container reveal">
        <div style="max-width: 860px; margin: 0 auto; text-align: center;">
            <span style="display: inline-flex; align-items: center; gap: 6px; font-family: var(--font-heading); font-size: 0.8rem; font-weight: 700; color: var(--color-accent); letter-spacing: 2px; text-transform: uppercase; background: rgba(6,182,212,0.1); border: 1px solid rgba(6,182,212,0.25); padding: 4px 14px; border-radius: var(--radius-full); margin-bottom: 0.85rem;">
                ⚡ DIGITAL SOLUTIONS
            </span>
            <h1 class="gradient-text" style="font-size: clamp(2.4rem, 4.8vw, 3.6rem); line-height: 1.15; margin: 0.25rem 0 0.85rem 0;">
                Digital Solutions Built Around Your Business
            </h1>
            <p style="font-size: 1.125rem; line-height: 1.65; color: var(--color-text-secondary-dark); margin: 0 auto 1.75rem auto; max-width: 720px;">
                Rather than isolated services, WebFalx designs, builds, connects, automates, and scales complete digital infrastructure tailored to your exact business goals.
            </p>
            
            <!-- Hero Action Buttons -->
            <div style="display: flex; gap: var(--spacing-sm); justify-content: center; flex-wrap: wrap; margin-bottom: 2rem;">
                <a href="<?php echo BASE_URL; ?>contact.php" class="btn btn-primary" style="padding: 0.75rem 1.75rem;">
                    Tell Us What You Need
                </a>
                <a href="<?php echo BASE_URL; ?>services.php" class="btn btn-secondary" style="padding: 0.75rem 1.75rem;">
                    View Our Services
                </a>
            </div>

            <!-- Trust Pills -->
            <div style="display: flex; justify-content: center; flex-wrap: wrap; gap: 1rem; align-items: center;">
                <span style="font-size: 0.85rem; color: #ffffff; background: rgba(255,255,255,0.04); border: var(--border-glass); padding: 6px 16px; border-radius: var(--radius-full); display: flex; align-items: center; gap: 6px;">
                    <strong style="color: var(--color-accent);">150+</strong> Solutions Deployed
                </span>
                <span style="font-size: 0.85rem; color: #ffffff; background: rgba(255,255,255,0.04); border: var(--border-glass); padding: 6px 16px; border-radius: var(--radius-full); display: flex; align-items: center; gap: 6px;">
                    <strong style="color: var(--color-accent);">100%</strong> Custom Engineering
                </span>
                <span style="font-size: 0.85rem; color: #ffffff; background: rgba(255,255,255,0.04); border: var(--border-glass); padding: 6px 16px; border-radius: var(--radius-full); display: flex; align-items: center; gap: 6px;">
                    <strong style="color: var(--color-accent);">Unified</strong> Digital Ecosystem
                </span>
            </div>
        </div>
    </div>
</section>

<!-- 2. Solutions Quick Navigation Panel -->
<section class="section filter-panel-section" style="padding: 1rem 0; position: relative; z-index: 10;">
    <div class="container reveal">
        <div class="glass-card search-filter-wrapper" style="padding: 0.85rem 1.25rem; border-radius: var(--radius-sm); display: flex; justify-content: center; flex-wrap: wrap; gap: 8px;">
            <a href="#web-ecommerce" class="filter-btn" style="text-decoration: none;">01. Web &amp; E-Commerce</a>
            <a href="#mobile-apps" class="filter-btn" style="text-decoration: none;">02. Mobile Apps</a>
            <a href="#software-crm" class="filter-btn" style="text-decoration: none;">03. Custom CRM &amp; Software</a>
            <a href="#marketing-growth" class="filter-btn" style="text-decoration: none;">04. Social &amp; Growth</a>
            <a href="#automation-integrations" class="filter-btn" style="text-decoration: none;">05. Business Automation</a>
            <a href="#industry-solutions" class="filter-btn" style="text-decoration: none;">06. Industry Solutions</a>
            <a href="#solution-finder" class="filter-btn" style="text-decoration: none; color: var(--color-accent); font-weight: 700;">★ Find Your Solution</a>
        </div>
    </div>
</section>


<!-- ========================================================================= -->
<!-- SOLUTION 1: WEBSITE & E-COMMERCE SOLUTIONS -->
<!-- ========================================================================= -->
<section id="web-ecommerce" class="section solution-category-section" style="padding: 4rem 0; border-top: var(--border-glass);">
    <div class="container reveal">
        <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 2.25rem; flex-wrap: wrap; gap: 1rem;">
            <div>
                <span style="font-size: 0.8rem; font-weight: 800; color: var(--color-accent); letter-spacing: 1.5px; text-transform: uppercase;">SOLUTION 01</span>
                <h2 style="font-size: clamp(1.8rem, 3.5vw, 2.4rem); margin: 0.25rem 0 0.4rem 0; color: #ffffff;">
                    Website &amp; E-Commerce Solutions
                </h2>
                <p style="color: var(--color-text-secondary-dark); font-size: 1rem; margin: 0; max-width: 680px;">
                    Custom-engineered, high-performance web presences designed to turn casual visitors into active leads, buyers, and loyal clients.
                </p>
            </div>
            <a href="<?php echo BASE_URL; ?>contact.php" class="btn btn-primary" style="padding: 0.6rem 1.4rem; font-size: 0.85rem;">
                Tell Us What You Need &rarr;
            </a>
        </div>

        <!-- 6 Solution Feature Cards -->
        <div class="grid grid-3" style="gap: 1.25rem; margin-bottom: 2rem;">
            <div class="glass-card glow-card" style="padding: 1.5rem; border-radius: var(--radius-md);">
                <div style="font-size: 1.8rem; margin-bottom: 10px;">🌐</div>
                <h3 style="font-size: 1.2rem; color: #fff; margin-bottom: 6px;">Business &amp; Corporate Websites</h3>
                <p style="font-size: 0.9rem; color: var(--color-text-secondary-dark); line-height: 1.55; margin-bottom: 1rem;">
                    Custom corporate sites built with clean code, lightning speed, and strategic lead pathways to establish instant industry authority.
                </p>
                <div style="font-size: 0.78rem; color: var(--color-accent); font-weight: 600;">✓ Fast Load • Conversion-Focused</div>
            </div>

            <div class="glass-card glow-card" style="padding: 1.5rem; border-radius: var(--radius-md);">
                <div style="font-size: 1.8rem; margin-bottom: 10px;">🏢</div>
                <h3 style="font-size: 1.2rem; color: #fff; margin-bottom: 6px;">Real Estate &amp; Property Sites</h3>
                <p style="font-size: 0.9rem; color: var(--color-text-secondary-dark); line-height: 1.55; margin-bottom: 1rem;">
                    High-end property portals featuring interactive listing filters, virtual tour showcases, and instant WhatsApp inquiry routing.
                </p>
                <div style="font-size: 0.78rem; color: var(--color-accent); font-weight: 600;">✓ Property Portals • Instant Intake</div>
            </div>

            <div class="glass-card glow-card" style="padding: 1.5rem; border-radius: var(--radius-md);">
                <div style="font-size: 1.8rem; margin-bottom: 10px;">🛍️</div>
                <h3 style="font-size: 1.2rem; color: #fff; margin-bottom: 6px;">E-Commerce &amp; Shopify Stores</h3>
                <p style="font-size: 0.9rem; color: var(--color-text-secondary-dark); line-height: 1.55; margin-bottom: 1rem;">
                    Tailored liquid and custom e-commerce storefronts with AJAX slide-out carts, multi-currency support, and optimized checkout funnels.
                </p>
                <div style="font-size: 0.78rem; color: var(--color-accent); font-weight: 600;">✓ Shopify &amp; Custom • High AOV</div>
            </div>

            <div class="glass-card glow-card" style="padding: 1.5rem; border-radius: var(--radius-md);">
                <div style="font-size: 1.8rem; margin-bottom: 10px;">🎯</div>
                <h3 style="font-size: 1.2rem; color: #fff; margin-bottom: 6px;">Conversion Landing Pages</h3>
                <p style="font-size: 0.9rem; color: var(--color-text-secondary-dark); line-height: 1.55; margin-bottom: 1rem;">
                    Single-purpose, high-converting campaign landing pages built specifically to maximize paid Meta and Google Ad ROI.
                </p>
                <div style="font-size: 0.78rem; color: var(--color-accent); font-weight: 600;">✓ Ad-Optimized • High Conversion</div>
            </div>

            <div class="glass-card glow-card" style="padding: 1.5rem; border-radius: var(--radius-md);">
                <div style="font-size: 1.8rem; margin-bottom: 10px;">⚡</div>
                <h3 style="font-size: 1.2rem; color: #fff; margin-bottom: 6px;">Custom PHP &amp; Web Apps</h3>
                <p style="font-size: 0.9rem; color: var(--color-text-secondary-dark); line-height: 1.55; margin-bottom: 1rem;">
                    Bespoke web applications built from scratch with PHP, MySQL, and modern JavaScript to power complex business requirements.
                </p>
                <div style="font-size: 0.78rem; color: var(--color-accent); font-weight: 600;">✓ 100% Custom • No Bloat</div>
            </div>

            <div class="glass-card glow-card" style="padding: 1.5rem; border-radius: var(--radius-md);">
                <div style="font-size: 1.8rem; margin-bottom: 10px;">🚀</div>
                <h3 style="font-size: 1.2rem; color: #fff; margin-bottom: 6px;">Website Redesigns &amp; Overhauls</h3>
                <p style="font-size: 0.9rem; color: var(--color-text-secondary-dark); line-height: 1.55; margin-bottom: 1rem;">
                    Transform outdated, slow legacy websites into modern, high-speed digital assets with improved UI/UX and mobile performance.
                </p>
                <div style="font-size: 0.78rem; color: var(--color-accent); font-weight: 600;">✓ Speed Optimization • Modern UI</div>
            </div>
        </div>
    </div>
</section>


<!-- ========================================================================= -->
<!-- SOLUTION 2: MOBILE APP SOLUTIONS -->
<!-- ========================================================================= -->
<section id="mobile-apps" class="section solution-category-section" style="padding: 4rem 0; border-top: var(--border-glass); background: rgba(0,0,0,0.15);">
    <div class="container reveal">
        <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 2.25rem; flex-wrap: wrap; gap: 1rem;">
            <div>
                <span style="font-size: 0.8rem; font-weight: 800; color: var(--color-accent); letter-spacing: 1.5px; text-transform: uppercase;">SOLUTION 02</span>
                <h2 style="font-size: clamp(1.8rem, 3.5vw, 2.4rem); margin: 0.25rem 0 0.4rem 0; color: #ffffff;">
                    Mobile App Solutions
                </h2>
                <p style="color: var(--color-text-secondary-dark); font-size: 1rem; margin: 0; max-width: 680px;">
                    Native and cross-platform mobile applications engineered for intuitive user experiences, fast performance, and seamless business operations.
                </p>
            </div>
            <a href="<?php echo BASE_URL; ?>contact.php" class="btn btn-primary" style="padding: 0.6rem 1.4rem; font-size: 0.85rem;">
                Tell Us What You Need &rarr;
            </a>
        </div>

        <!-- Tech Stack Highlights -->
        <div style="display: flex; gap: 1rem; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap;">
            <span style="font-size: 0.8rem; color: var(--color-text-muted-dark); text-transform: uppercase; font-weight: 700;">Engineered With:</span>
            <span class="hero-badge" style="margin: 0; font-size: 0.75rem;">Flutter</span>
            <span class="hero-badge" style="margin: 0; font-size: 0.75rem;">React Native</span>
            <span class="hero-badge" style="margin: 0; font-size: 0.75rem;">Kotlin</span>
            <span class="hero-badge" style="margin: 0; font-size: 0.75rem;">Swift</span>
        </div>

        <!-- 6 Mobile App Cards -->
        <div class="grid grid-3" style="gap: 1.25rem; margin-bottom: 2rem;">
            <div class="glass-card glow-card" style="padding: 1.5rem; border-radius: var(--radius-md);">
                <div style="font-size: 1.8rem; margin-bottom: 10px;">📱</div>
                <h3 style="font-size: 1.2rem; color: #fff; margin-bottom: 6px;">Android &amp; iOS Applications</h3>
                <p style="font-size: 0.9rem; color: var(--color-text-secondary-dark); line-height: 1.55; margin-bottom: 1rem;">
                    Full-lifecycle mobile app development from initial UI wireframing to Google Play and Apple App Store deployment.
                </p>
                <div style="font-size: 0.78rem; color: var(--color-accent); font-weight: 600;">✓ Play Store &amp; App Store Deployment</div>
            </div>

            <div class="glass-card glow-card" style="padding: 1.5rem; border-radius: var(--radius-md);">
                <div style="font-size: 1.8rem; margin-bottom: 10px;">⚡</div>
                <h3 style="font-size: 1.2rem; color: #fff; margin-bottom: 6px;">Cross-Platform Mobile Apps</h3>
                <p style="font-size: 0.9rem; color: var(--color-text-secondary-dark); line-height: 1.55; margin-bottom: 1rem;">
                    Single codebase applications powered by Flutter and React Native delivering 60fps native performance across iOS and Android.
                </p>
                <div style="font-size: 0.78rem; color: var(--color-accent); font-weight: 600;">✓ Single Codebase • Native Speed</div>
            </div>

            <div class="glass-card glow-card" style="padding: 1.5rem; border-radius: var(--radius-md);">
                <div style="font-size: 1.8rem; margin-bottom: 10px;">📅</div>
                <h3 style="font-size: 1.2rem; color: #fff; margin-bottom: 6px;">Customer &amp; Booking Apps</h3>
                <p style="font-size: 0.9rem; color: var(--color-text-secondary-dark); line-height: 1.55; margin-bottom: 1rem;">
                    Intuitive mobile tools for appointment scheduling, service bookings, push notifications, and customer loyalty rewards.
                </p>
                <div style="font-size: 0.78rem; color: var(--color-accent); font-weight: 600;">✓ Push Alerts • Booking Calendar</div>
            </div>

            <div class="glass-card glow-card" style="padding: 1.5rem; border-radius: var(--radius-md);">
                <div style="font-size: 1.8rem; margin-bottom: 10px;">🛵</div>
                <h3 style="font-size: 1.2rem; color: #fff; margin-bottom: 6px;">Marketplace &amp; Delivery Apps</h3>
                <p style="font-size: 0.9rem; color: var(--color-text-secondary-dark); line-height: 1.55; margin-bottom: 1rem;">
                    Multi-tier mobile platforms supporting customer orders, driver GPS tracking, partner merchant dashboards, and payment gateways.
                </p>
                <div style="font-size: 0.78rem; color: var(--color-accent); font-weight: 600;">✓ Live Tracking • Multi-User Roles</div>
            </div>

            <div class="glass-card glow-card" style="padding: 1.5rem; border-radius: var(--radius-md);">
                <div style="font-size: 1.8rem; margin-bottom: 10px;">🔑</div>
                <h3 style="font-size: 1.2rem; color: #fff; margin-bottom: 6px;">Real Estate Mobile Apps</h3>
                <p style="font-size: 0.9rem; color: var(--color-text-secondary-dark); line-height: 1.55; margin-bottom: 1rem;">
                    Mobile property search applications with saved searches, agent chat integration, map-based filtering, and inquiry routing.
                </p>
                <div style="font-size: 0.78rem; color: var(--color-accent); font-weight: 600;">✓ Map Search • Agent Chat</div>
            </div>

            <div class="glass-card glow-card" style="padding: 1.5rem; border-radius: var(--radius-md);">
                <div style="font-size: 1.8rem; margin-bottom: 10px;">🏢</div>
                <h3 style="font-size: 1.2rem; color: #fff; margin-bottom: 6px;">Custom Business Mobile Apps</h3>
                <p style="font-size: 0.9rem; color: var(--color-text-secondary-dark); line-height: 1.55; margin-bottom: 1rem;">
                    Dedicated internal mobile tools for field sales reps, service technicians, inventory auditors, and team task management.
                </p>
                <div style="font-size: 0.78rem; color: var(--color-accent); font-weight: 600;">✓ Internal Tools • Offline Sync</div>
            </div>
        </div>
    </div>
</section>


<!-- ========================================================================= -->
<!-- SOLUTION 3: CUSTOM SOFTWARE & CRM SOLUTIONS -->
<!-- ========================================================================= -->
<section id="software-crm" class="section solution-category-section" style="padding: 4rem 0; border-top: var(--border-glass);">
    <div class="container reveal">
        <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 2.25rem; flex-wrap: wrap; gap: 1rem;">
            <div>
                <span style="font-size: 0.8rem; font-weight: 800; color: var(--color-accent); letter-spacing: 1.5px; text-transform: uppercase;">SOLUTION 03</span>
                <h2 style="font-size: clamp(1.8rem, 3.5vw, 2.4rem); margin: 0.25rem 0 0.4rem 0; color: #ffffff;">
                    Custom Software &amp; CRM Solutions
                </h2>
                <p style="color: var(--color-text-secondary-dark); font-size: 1.05rem; margin: 0; max-width: 680px; font-weight: 500;">
                    <strong style="color: var(--color-accent);">Software built around your workflow.</strong> Replace fragmented spreadsheets and off-the-shelf SaaS fees with custom business management platforms.
                </p>
            </div>
            <a href="<?php echo BASE_URL; ?>contact.php" class="btn btn-primary" style="padding: 0.6rem 1.4rem; font-size: 0.85rem;">
                Tell Us What You Need &rarr;
            </a>
        </div>

        <!-- 6 Software & CRM Feature Cards -->
        <div class="grid grid-3" style="gap: 1.25rem; margin-bottom: 2rem;">
            <div class="glass-card glow-card" style="padding: 1.5rem; border-radius: var(--radius-md);">
                <div style="font-size: 1.8rem; margin-bottom: 10px;">📊</div>
                <h3 style="font-size: 1.2rem; color: #fff; margin-bottom: 6px;">Lead Management &amp; Sales Pipelines</h3>
                <p style="font-size: 0.9rem; color: var(--color-text-secondary-dark); line-height: 1.55; margin-bottom: 1rem;">
                    Capture, assign, and track incoming leads from all channels on a visual status board with zero lost inquiries.
                </p>
                <div style="font-size: 0.78rem; color: var(--color-accent); font-weight: 600;">✓ Kanban Pipeline • Auto Lead Assign</div>
            </div>

            <div class="glass-card glow-card" style="padding: 1.5rem; border-radius: var(--radius-md);">
                <div style="font-size: 1.8rem; margin-bottom: 10px;">💬</div>
                <h3 style="font-size: 1.2rem; color: #fff; margin-bottom: 6px;">WhatsApp &amp; Follow-Up Automation</h3>
                <p style="font-size: 0.9rem; color: var(--color-text-secondary-dark); line-height: 1.55; margin-bottom: 1rem;">
                    Auto-trigger instant WhatsApp messages, appointment reminders, and follow-up sequences directly from lead status changes.
                </p>
                <div style="font-size: 0.78rem; color: var(--color-accent); font-weight: 600;">✓ Instant WhatsApp • Auto Reminders</div>
            </div>

            <div class="glass-card glow-card" style="padding: 1.5rem; border-radius: var(--radius-md);">
                <div style="font-size: 1.8rem; margin-bottom: 10px;">📈</div>
                <h3 style="font-size: 1.2rem; color: #fff; margin-bottom: 6px;">CRM Dashboards &amp; Analytics</h3>
                <p style="font-size: 0.9rem; color: var(--color-text-secondary-dark); line-height: 1.55; margin-bottom: 1rem;">
                    Real-time operational dashboards visualizing revenue pipeline, sales team response rates, and marketing lead attribution.
                </p>
                <div style="font-size: 0.78rem; color: var(--color-accent); font-weight: 600;">✓ Real-Time Metrics • Lead Reports</div>
            </div>

            <div class="glass-card glow-card" style="padding: 1.5rem; border-radius: var(--radius-md);">
                <div style="font-size: 1.8rem; margin-bottom: 10px;">👥</div>
                <h3 style="font-size: 1.2rem; color: #fff; margin-bottom: 6px;">Staff Management &amp; Role Access</h3>
                <p style="font-size: 0.9rem; color: var(--color-text-secondary-dark); line-height: 1.55; margin-bottom: 1rem;">
                    Granular permission levels for administrators, sales managers, staff agents, and support reps with full audit logs.
                </p>
                <div style="font-size: 0.78rem; color: var(--color-accent); font-weight: 600;">✓ Multi-Role Access • Audit Trail</div>
            </div>

            <div class="glass-card glow-card" style="padding: 1.5rem; border-radius: var(--radius-md);">
                <div style="font-size: 1.8rem; margin-bottom: 10px;">🔌</div>
                <h3 style="font-size: 1.2rem; color: #fff; margin-bottom: 6px;">API Integrations &amp; Webhooks</h3>
                <p style="font-size: 0.9rem; color: var(--color-text-secondary-dark); line-height: 1.55; margin-bottom: 1rem;">
                    Connect Meta Lead Ads, payment gateways, ERP systems, and third-party APIs into one synchronized software backplane.
                </p>
                <div style="font-size: 0.78rem; color: var(--color-accent); font-weight: 600;">✓ Meta Sync • Payment Gateways</div>
            </div>

            <div class="glass-card glow-card" style="padding: 1.5rem; border-radius: var(--radius-md);">
                <div style="font-size: 1.8rem; margin-bottom: 10px;">🔐</div>
                <h3 style="font-size: 1.2rem; color: #fff; margin-bottom: 6px;">Customer Portals &amp; Mobile CRM</h3>
                <p style="font-size: 0.9rem; color: var(--color-text-secondary-dark); line-height: 1.55; margin-bottom: 1rem;">
                    Self-service client portals for document uploads, project tracking, invoices, and mobile-optimized admin management on the go.
                </p>
                <div style="font-size: 0.78rem; color: var(--color-accent); font-weight: 600;">✓ Client Portal • Mobile Access</div>
            </div>
        </div>
    </div>
</section>


<!-- ========================================================================= -->
<!-- SOLUTION 4: SOCIAL MEDIA & DIGITAL MARKETING -->
<!-- ========================================================================= -->
<section id="marketing-growth" class="section solution-category-section" style="padding: 4rem 0; border-top: var(--border-glass); background: rgba(0,0,0,0.15);">
    <div class="container reveal">
        <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 2.25rem; flex-wrap: wrap; gap: 1rem;">
            <div>
                <span style="font-size: 0.8rem; font-weight: 800; color: var(--color-accent); letter-spacing: 1.5px; text-transform: uppercase;">SOLUTION 04</span>
                <h2 style="font-size: clamp(1.8rem, 3.5vw, 2.4rem); margin: 0.25rem 0 0.4rem 0; color: #ffffff;">
                    Social Media &amp; Digital Marketing Solutions
                </h2>
                <p style="color: var(--color-text-secondary-dark); font-size: 1rem; margin: 0; max-width: 680px;">
                    Strategic content production and high-ROAS paid acquisition campaigns connected directly to your custom website and CRM sales funnel.
                </p>
            </div>
            <a href="<?php echo BASE_URL; ?>contact.php" class="btn btn-primary" style="padding: 0.6rem 1.4rem; font-size: 0.85rem;">
                Tell Us What You Need &rarr;
            </a>
        </div>

        <!-- 6 Marketing Cards -->
        <div class="grid grid-3" style="gap: 1.25rem; margin-bottom: 2rem;">
            <div class="glass-card glow-card" style="padding: 1.5rem; border-radius: var(--radius-md);">
                <div style="font-size: 1.8rem; margin-bottom: 10px;">🎯</div>
                <h3 style="font-size: 1.2rem; color: #fff; margin-bottom: 6px;">Social Strategy &amp; Brand Positioning</h3>
                <p style="font-size: 0.9rem; color: var(--color-text-secondary-dark); line-height: 1.55; margin-bottom: 1rem;">
                    Data-driven brand messaging, audience segmentation, competitor analysis, and monthly content calendars aligned with revenue targets.
                </p>
                <div style="font-size: 0.78rem; color: var(--color-accent); font-weight: 600;">✓ Brand Strategy • Content Calendar</div>
            </div>

            <div class="glass-card glow-card" style="padding: 1.5rem; border-radius: var(--radius-md);">
                <div style="font-size: 1.8rem; margin-bottom: 10px;">🎬</div>
                <h3 style="font-size: 1.2rem; color: #fff; margin-bottom: 6px;">Reels &amp; Short-Video Production</h3>
                <p style="font-size: 0.9rem; color: var(--color-text-secondary-dark); line-height: 1.55; margin-bottom: 1rem;">
                    High-engagement Instagram Reels, YouTube Shorts, motion graphics, and video ads scripted and edited for high viral reach.
                </p>
                <div style="font-size: 0.78rem; color: var(--color-accent); font-weight: 600;">✓ High Engagement • Video Editing</div>
            </div>

            <div class="glass-card glow-card" style="padding: 1.5rem; border-radius: var(--radius-md);">
                <div style="font-size: 1.8rem; margin-bottom: 10px;">📲</div>
                <h3 style="font-size: 1.2rem; color: #fff; margin-bottom: 6px;">Multi-Channel Account Management</h3>
                <p style="font-size: 0.9rem; color: var(--color-text-secondary-dark); line-height: 1.55; margin-bottom: 1rem;">
                    End-to-end management of Instagram, Facebook, LinkedIn, and YouTube channels with consistent publishing and community engagement.
                </p>
                <div style="font-size: 0.78rem; color: var(--color-accent); font-weight: 600;">✓ Instagram • FB • LinkedIn • YouTube</div>
            </div>

            <div class="glass-card glow-card" style="padding: 1.5rem; border-radius: var(--radius-md);">
                <div style="font-size: 1.8rem; margin-bottom: 10px;">🔥</div>
                <h3 style="font-size: 1.2rem; color: #fff; margin-bottom: 6px;">Meta Ads &amp; High-ROAS Campaigns</h3>
                <p style="font-size: 0.9rem; color: var(--color-text-secondary-dark); line-height: 1.55; margin-bottom: 1rem;">
                    High-converting Facebook and Instagram ad campaigns optimized for verified lead generation, sales, and low cost per acquisition.
                </p>
                <div style="font-size: 0.78rem; color: var(--color-accent); font-weight: 600;">✓ Verified Leads • High ROAS</div>
            </div>

            <div class="glass-card glow-card" style="padding: 1.5rem; border-radius: var(--radius-md);">
                <div style="font-size: 1.8rem; margin-bottom: 10px;">✨</div>
                <h3 style="font-size: 1.2rem; color: #fff; margin-bottom: 6px;">Page &amp; Profile Optimization</h3>
                <p style="font-size: 0.9rem; color: var(--color-text-secondary-dark); line-height: 1.55; margin-bottom: 1rem;">
                    Professional revamp of social media bios, story highlight covers, lead forms, custom links, and visual aesthetics.
                </p>
                <div style="font-size: 0.78rem; color: var(--color-accent); font-weight: 600;">✓ Profile Branding • Highlight Covers</div>
            </div>

            <div class="glass-card glow-card" style="padding: 1.5rem; border-radius: var(--radius-md);">
                <div style="font-size: 1.8rem; margin-bottom: 10px;">📊</div>
                <h3 style="font-size: 1.2rem; color: #fff; margin-bottom: 6px;">Analytics &amp; Funnel Reporting</h3>
                <p style="font-size: 0.9rem; color: var(--color-text-secondary-dark); line-height: 1.55; margin-bottom: 1rem;">
                    Transparent monthly reporting mapping marketing ad spend directly to lead volume, website visits, and CRM pipeline conversions.
                </p>
                <div style="font-size: 0.78rem; color: var(--color-accent); font-weight: 600;">✓ Attribution • ROI Reports</div>
            </div>
        </div>
    </div>
</section>


<!-- ========================================================================= -->
<!-- SOLUTION 5: BUSINESS AUTOMATION & INTEGRATIONS -->
<!-- ========================================================================= -->
<section id="automation-integrations" class="section solution-category-section" style="padding: 4rem 0; border-top: var(--border-glass);">
    <div class="container reveal">
        <div style="max-width: 800px; margin: 0 auto 3rem auto; text-align: center;">
            <span style="font-size: 0.8rem; font-weight: 800; color: var(--color-accent); letter-spacing: 1.5px; text-transform: uppercase;">SOLUTION 05</span>
            <h2 style="font-size: clamp(2rem, 4vw, 2.6rem); margin: 0.25rem 0 0.5rem 0; color: #ffffff;">
                Business Automation &amp; Connected Integrations
            </h2>
            <p style="color: var(--color-text-secondary-dark); font-size: 1.05rem; line-height: 1.6;">
                Instead of running separate disconnected tools, WebFalx connects every customer touchpoint into one continuous automated revenue engine.
            </p>
        </div>

        <!-- Interactive Connected Workflow Visual Grid -->
        <div style="background: rgba(15, 23, 42, 0.6); border: var(--border-glass); border-radius: 16px; padding: 2rem; box-shadow: var(--shadow-glass); margin-bottom: 2.5rem;">
            <h3 style="font-size: 1.15rem; color: #ffffff; text-align: center; margin-bottom: 1.75rem; letter-spacing: 0.5px;">
                ⚡ THE WEBFALX CONNECTED REVENUE PIPELINE
            </h3>

            <div class="grid grid-4" style="gap: 1rem; position: relative;">
                <!-- Step 1 -->
                <div style="background: rgba(255,255,255,0.03); border: 1px solid rgba(6,182,212,0.2); padding: 1.25rem; border-radius: 10px; text-align: center;">
                    <div style="font-size: 0.75rem; font-weight: 800; color: var(--color-accent); margin-bottom: 4px;">STEP 01</div>
                    <h4 style="font-size: 1rem; color: #fff; margin-bottom: 6px;">Social Media &amp; Ads</h4>
                    <p style="font-size: 0.8rem; color: var(--color-text-secondary-dark); margin: 0;">Targeted Meta Ads &amp; organic content drive qualified interest.</p>
                </div>

                <!-- Step 2 -->
                <div style="background: rgba(255,255,255,0.03); border: 1px solid rgba(6,182,212,0.2); padding: 1.25rem; border-radius: 10px; text-align: center;">
                    <div style="font-size: 0.75rem; font-weight: 800; color: var(--color-accent); margin-bottom: 4px;">STEP 02</div>
                    <h4 style="font-size: 1rem; color: #fff; margin-bottom: 6px;">Landing Page &amp; Site</h4>
                    <p style="font-size: 0.8rem; color: var(--color-text-secondary-dark); margin: 0;">Visitors land on high-speed conversion pages with instant forms.</p>
                </div>

                <!-- Step 3 -->
                <div style="background: rgba(255,255,255,0.03); border: 1px solid rgba(6,182,212,0.2); padding: 1.25rem; border-radius: 10px; text-align: center;">
                    <div style="font-size: 0.75rem; font-weight: 800; color: var(--color-accent); margin-bottom: 4px;">STEP 03</div>
                    <h4 style="font-size: 1rem; color: #fff; margin-bottom: 6px;">Automated Lead Capture</h4>
                    <p style="font-size: 0.8rem; color: var(--color-text-secondary-dark); margin: 0;">Forms automatically validate &amp; log customer data instantly.</p>
                </div>

                <!-- Step 4 -->
                <div style="background: rgba(255,255,255,0.03); border: 1px solid rgba(6,182,212,0.2); padding: 1.25rem; border-radius: 10px; text-align: center;">
                    <div style="font-size: 0.75rem; font-weight: 800; color: var(--color-accent); margin-bottom: 4px;">STEP 04</div>
                    <h4 style="font-size: 1rem; color: #fff; margin-bottom: 6px;">Custom CRM Pipeline</h4>
                    <p style="font-size: 0.8rem; color: var(--color-text-secondary-dark); margin: 0;">Leads land directly on visual sales boards for rep assignment.</p>
                </div>

                <!-- Step 5 -->
                <div style="background: rgba(255,255,255,0.03); border: 1px solid rgba(6,182,212,0.2); padding: 1.25rem; border-radius: 10px; text-align: center;">
                    <div style="font-size: 0.75rem; font-weight: 800; color: var(--color-accent); margin-bottom: 4px;">STEP 05</div>
                    <h4 style="font-size: 1rem; color: #fff; margin-bottom: 6px;">Sales Team Alert</h4>
                    <p style="font-size: 0.8rem; color: var(--color-text-secondary-dark); margin: 0;">Instant push notifications &amp; email alerts sent to sales reps.</p>
                </div>

                <!-- Step 6 -->
                <div style="background: rgba(255,255,255,0.03); border: 1px solid rgba(6,182,212,0.2); padding: 1.25rem; border-radius: 10px; text-align: center;">
                    <div style="font-size: 0.75rem; font-weight: 800; color: var(--color-accent); margin-bottom: 4px;">STEP 06</div>
                    <h4 style="font-size: 1rem; color: #fff; margin-bottom: 6px;">WhatsApp Follow-Up</h4>
                    <p style="font-size: 0.8rem; color: var(--color-text-secondary-dark); margin: 0;">Auto-send greeting &amp; brochure via WhatsApp in under 30s.</p>
                </div>

                <!-- Step 7 -->
                <div style="background: rgba(255,255,255,0.03); border: 1px solid rgba(6,182,212,0.2); padding: 1.25rem; border-radius: 10px; text-align: center;">
                    <div style="font-size: 0.75rem; font-weight: 800; color: var(--color-accent); margin-bottom: 4px;">STEP 07</div>
                    <h4 style="font-size: 1rem; color: #fff; margin-bottom: 6px;">Mobile App / Portal</h4>
                    <p style="font-size: 0.8rem; color: var(--color-text-secondary-dark); margin: 0;">Clients access booking, documents, or order tracking on mobile.</p>
                </div>

                <!-- Step 8 -->
                <div style="background: rgba(255,255,255,0.03); border: 1px solid rgba(6,182,212,0.2); padding: 1.25rem; border-radius: 10px; text-align: center;">
                    <div style="font-size: 0.75rem; font-weight: 800; color: var(--color-accent); margin-bottom: 4px;">STEP 08</div>
                    <h4 style="font-size: 1rem; color: #fff; margin-bottom: 6px;">Revenue &amp; Analytics</h4>
                    <p style="font-size: 0.8rem; color: var(--color-text-secondary-dark); margin: 0;">Full analytics attribution from ad click to final invoice payment.</p>
                </div>
            </div>
        </div>

        <div class="grid grid-3" style="gap: 1.25rem;">
            <div class="glass-card" style="padding: 1.5rem; border-radius: var(--radius-md);">
                <h4 style="color: #fff; font-size: 1.05rem; margin-bottom: 8px;">⚡ Eliminate Manual Data Entry</h4>
                <p style="font-size: 0.88rem; color: var(--color-text-secondary-dark); line-height: 1.5; margin: 0;">
                    Stop copy-pasting lead details across spreadsheets. Data flows automatically between your ads, website, and internal CRM.
                </p>
            </div>

            <div class="glass-card" style="padding: 1.5rem; border-radius: var(--radius-md);">
                <h4 style="color: #fff; font-size: 1.05rem; margin-bottom: 8px;">⏱️ Sub-Minute Lead Response Time</h4>
                <p style="font-size: 0.88rem; color: var(--color-text-secondary-dark); line-height: 1.5; margin: 0;">
                    Connect automated WhatsApp &amp; email follow-ups so new leads receive instant response before competitors can react.
                </p>
            </div>

            <div class="glass-card" style="padding: 1.5rem; border-radius: var(--radius-md);">
                <h4 style="color: #fff; font-size: 1.05rem; margin-bottom: 8px;">🎯 100% Pipeline Visibility</h4>
                <p style="font-size: 0.88rem; color: var(--color-text-secondary-dark); line-height: 1.5; margin: 0;">
                    Monitor exact conversion rates, sales team activity, and marketing ROI from one unified executive dashboard.
                </p>
            </div>
        </div>
    </div>
</section>


<!-- ========================================================================= -->
<!-- SOLUTION 6: INDUSTRY-SPECIFIC DIGITAL SOLUTIONS -->
<!-- ========================================================================= -->
<section id="industry-solutions" class="section solution-category-section" style="padding: 4rem 0; border-top: var(--border-glass); background: rgba(0,0,0,0.15);">
    <div class="container reveal">
        <div style="max-width: 800px; margin: 0 auto 3rem auto; text-align: center;">
            <span style="font-size: 0.8rem; font-weight: 800; color: var(--color-accent); letter-spacing: 1.5px; text-transform: uppercase;">SOLUTION 06</span>
            <h2 style="font-size: clamp(2rem, 4vw, 2.6rem); margin: 0.25rem 0 0.5rem 0; color: #ffffff;">
                Industry-Specific Digital Solutions
            </h2>
            <p style="color: var(--color-text-secondary-dark); font-size: 1.05rem; line-height: 1.6;">
                Tailored digital blueprints engineered to solve the unique operational and marketing challenges of your sector.
            </p>
        </div>

        <!-- 10 Industry Cards Grid -->
        <div class="grid grid-3" style="gap: 1.25rem;">
            <!-- 1. Real Estate -->
            <div class="glass-card glow-card" style="padding: 1.5rem; border-radius: var(--radius-md);">
                <div style="font-size: 1.8rem; margin-bottom: 8px;">🏙️</div>
                <h3 style="font-size: 1.15rem; color: #fff; margin-bottom: 6px;">Real Estate &amp; Construction</h3>
                <p style="font-size: 0.88rem; color: var(--color-text-secondary-dark); line-height: 1.5; margin-bottom: 0.75rem;">
                    Property showcase portals, interactive project maps, WhatsApp lead intake, site visit booking, and custom broker CRM software.
                </p>
                <div style="font-size: 0.75rem; color: var(--color-accent); font-weight: 600;">Portals • WhatsApp Intake • Lead CRM</div>
            </div>

            <!-- 2. Healthcare -->
            <div class="glass-card glow-card" style="padding: 1.5rem; border-radius: var(--radius-md);">
                <div style="font-size: 1.8rem; margin-bottom: 8px;">🏥</div>
                <h3 style="font-size: 1.15rem; color: #fff; margin-bottom: 6px;">Healthcare &amp; Clinics</h3>
                <p style="font-size: 0.88rem; color: var(--color-text-secondary-dark); line-height: 1.5; margin-bottom: 0.75rem;">
                    Doctor appointment booking platforms, patient record management, automated SMS reminders, and review generation systems.
                </p>
                <div style="font-size: 0.75rem; color: var(--color-accent); font-weight: 600;">Booking • Patient Portals • Reminders</div>
            </div>

            <!-- 3. E-Commerce & Retail -->
            <div class="glass-card glow-card" style="padding: 1.5rem; border-radius: var(--radius-md);">
                <div style="font-size: 1.8rem; margin-bottom: 8px;">🛍️</div>
                <h3 style="font-size: 1.15rem; color: #fff; margin-bottom: 6px;">E-Commerce &amp; D2C Brands</h3>
                <p style="font-size: 0.88rem; color: var(--color-text-secondary-dark); line-height: 1.5; margin-bottom: 0.75rem;">
                    High-speed storefronts, inventory synchronization, payment gateways, Meta ad funnels, and abandoned cart recovery.
                </p>
                <div style="font-size: 0.75rem; color: var(--color-accent); font-weight: 600;">Storefronts • Cart Recovery • Paid Ads</div>
            </div>

            <!-- 4. Education -->
            <div class="glass-card glow-card" style="padding: 1.5rem; border-radius: var(--radius-md);">
                <div style="font-size: 1.8rem; margin-bottom: 8px;">🎓</div>
                <h3 style="font-size: 1.15rem; color: #fff; margin-bottom: 6px;">Education &amp; Institutes</h3>
                <p style="font-size: 0.88rem; color: var(--color-text-secondary-dark); line-height: 1.5; margin-bottom: 0.75rem;">
                    Student admission portals, course enrollment systems, fee payment gateways, and automated lead follow-up tools.
                </p>
                <div style="font-size: 0.75rem; color: var(--color-accent); font-weight: 600;">Admissions • Course Portals • Lead Funnels</div>
            </div>

            <!-- 5. Fitness & Wellness -->
            <div class="glass-card glow-card" style="padding: 1.5rem; border-radius: var(--radius-md);">
                <div style="font-size: 1.8rem; margin-bottom: 8px;">💪</div>
                <h3 style="font-size: 1.15rem; color: #fff; margin-bottom: 6px;">Fitness &amp; Wellness Centers</h3>
                <p style="font-size: 0.88rem; color: var(--color-text-secondary-dark); line-height: 1.5; margin-bottom: 0.75rem;">
                    Gym membership portals, class schedule booking apps, subscription auto-renewals, and WhatsApp notification alerts.
                </p>
                <div style="font-size: 0.75rem; color: var(--color-accent); font-weight: 600;">Member Apps • Class Booking • Auto-Renew</div>
            </div>

            <!-- 6. Hospitality & Dining -->
            <div class="glass-card glow-card" style="padding: 1.5rem; border-radius: var(--radius-md);">
                <div style="font-size: 1.8rem; margin-bottom: 8px;">🍽️</div>
                <h3 style="font-size: 1.15rem; color: #fff; margin-bottom: 6px;">Hospitality &amp; Dining</h3>
                <p style="font-size: 0.88rem; color: var(--color-text-secondary-dark); line-height: 1.5; margin-bottom: 0.75rem;">
                    Online table reservations, digital QR code menus, customer loyalty apps, and localized social media marketing.
                </p>
                <div style="font-size: 0.75rem; color: var(--color-accent); font-weight: 600;">Reservations • QR Menus • Social Ads</div>
            </div>

            <!-- 7. Architecture & Interior Design -->
            <div class="glass-card glow-card" style="padding: 1.5rem; border-radius: var(--radius-md);">
                <div style="font-size: 1.8rem; margin-bottom: 8px;">📐</div>
                <h3 style="font-size: 1.15rem; color: #fff; margin-bottom: 6px;">Architecture &amp; Interior Design</h3>
                <p style="font-size: 0.88rem; color: var(--color-text-secondary-dark); line-height: 1.5; margin-bottom: 0.75rem;">
                    Visual portfolio websites, project enquiry qualification forms, client presentation portals, and Instagram Reels growth.
                </p>
                <div style="font-size: 0.75rem; color: var(--color-accent); font-weight: 600;">Visual Portfolios • Qualification • Reels</div>
            </div>

            <!-- 8. Professional Services -->
            <div class="glass-card glow-card" style="padding: 1.5rem; border-radius: var(--radius-md);">
                <div style="font-size: 1.8rem; margin-bottom: 8px;">💼</div>
                <h3 style="font-size: 1.15rem; color: #fff; margin-bottom: 6px;">Professional Services</h3>
                <p style="font-size: 0.88rem; color: var(--color-text-secondary-dark); line-height: 1.5; margin-bottom: 0.75rem;">
                    Legal, accounting, and consulting websites, consultation scheduling tools, document vaults, and client onboarding software.
                </p>
                <div style="font-size: 0.75rem; color: var(--color-accent); font-weight: 600;">Consultation Booking • Client Vaults</div>
            </div>

            <!-- 9. Startups & SaaS -->
            <div class="glass-card glow-card" style="padding: 1.5rem; border-radius: var(--radius-md);">
                <div style="font-size: 1.8rem; margin-bottom: 8px;">🚀</div>
                <h3 style="font-size: 1.15rem; color: #fff; margin-bottom: 6px;">Startups &amp; Tech Ventures</h3>
                <p style="font-size: 0.88rem; color: var(--color-text-secondary-dark); line-height: 1.5; margin-bottom: 0.75rem;">
                    Rapid MVP web &amp; mobile app development, investor showcase platforms, product landing pages, and user acquisition.
                </p>
                <div style="font-size: 0.75rem; color: var(--color-accent); font-weight: 600;">Rapid MVP • App Dev • User Growth</div>
            </div>

            <!-- 10. Corporate Businesses -->
            <div class="glass-card glow-card" style="padding: 1.5rem; border-radius: var(--radius-md);">
                <div style="font-size: 1.8rem; margin-bottom: 8px;">🏢</div>
                <h3 style="font-size: 1.15rem; color: #fff; margin-bottom: 6px;">Corporate Enterprises</h3>
                <p style="font-size: 0.88rem; color: var(--color-text-secondary-dark); line-height: 1.5; margin-bottom: 0.75rem;">
                    Multi-department software systems, custom ERP/CRM platforms, role-based access, and enterprise data security.
                </p>
                <div style="font-size: 0.75rem; color: var(--color-accent); font-weight: 600;">Enterprise ERP • Multi-Role • Security</div>
            </div>
        </div>
    </div>
</section>


<!-- ========================================================================= -->
<!-- SOLUTION FINDER: "WHAT DO YOU NEED?" INTERACTIVE DECISION FLOW -->
<!-- ========================================================================= -->
<section id="solution-finder" class="section solution-category-section" style="padding: 4rem 0; border-top: var(--border-glass);">
    <div class="container reveal">
        <div style="max-width: 800px; margin: 0 auto 3rem auto; text-align: center;">
            <span style="font-size: 0.8rem; font-weight: 800; color: var(--color-accent); letter-spacing: 1.5px; text-transform: uppercase;">SOLUTION FINDER</span>
            <h2 style="font-size: clamp(2rem, 4vw, 2.6rem); margin: 0.25rem 0 0.5rem 0; color: #ffffff;">
                Find the Right Solution for Your Goal
            </h2>
            <p style="color: var(--color-text-secondary-dark); font-size: 1.05rem; line-height: 1.6;">
                Not sure exactly what tech stack or service you need? Match your primary business objective with the ideal WebFalx solution.
            </p>
        </div>

        <div class="grid grid-3" style="gap: 1.25rem;">
            <!-- Goal 1 -->
            <div class="glass-card" style="padding: 1.75rem; border-radius: var(--radius-md); display: flex; flex-direction: column; justify-content: space-between;">
                <div>
                    <span style="font-size: 0.75rem; font-weight: 800; color: var(--color-text-muted-dark); text-transform: uppercase;">REQUIREMENT 01</span>
                    <h3 style="font-size: 1.25rem; color: #fff; margin: 0.35rem 0 0.5rem 0;">Need a High-Impact Website?</h3>
                    <p style="font-size: 0.9rem; color: var(--color-text-secondary-dark); line-height: 1.55; margin-bottom: 1.25rem;">
                        You want a modern, ultra-fast website or e-commerce store that presents your business professionally and converts visitors into leads.
                    </p>
                </div>
                <a href="#web-ecommerce" class="btn btn-secondary" style="padding: 0.6rem 1.2rem; font-size: 0.85rem; text-align: center; text-decoration: none;">
                    Website &amp; E-Commerce Solutions &rarr;
                </a>
            </div>

            <!-- Goal 2 -->
            <div class="glass-card" style="padding: 1.75rem; border-radius: var(--radius-md); display: flex; flex-direction: column; justify-content: space-between;">
                <div>
                    <span style="font-size: 0.75rem; font-weight: 800; color: var(--color-text-muted-dark); text-transform: uppercase;">REQUIREMENT 02</span>
                    <h3 style="font-size: 1.25rem; color: #fff; margin: 0.35rem 0 0.5rem 0;">Need a Custom Mobile App?</h3>
                    <p style="font-size: 0.9rem; color: var(--color-text-secondary-dark); line-height: 1.55; margin-bottom: 1.25rem;">
                        You want a custom Android or iOS mobile application for your customers, bookings, marketplace orders, or internal field staff.
                    </p>
                </div>
                <a href="#mobile-apps" class="btn btn-secondary" style="padding: 0.6rem 1.2rem; font-size: 0.85rem; text-align: center; text-decoration: none;">
                    Mobile App Solutions &rarr;
                </a>
            </div>

            <!-- Goal 3 -->
            <div class="glass-card" style="padding: 1.75rem; border-radius: var(--radius-md); display: flex; flex-direction: column; justify-content: space-between;">
                <div>
                    <span style="font-size: 0.75rem; font-weight: 800; color: var(--color-text-muted-dark); text-transform: uppercase;">REQUIREMENT 03</span>
                    <h3 style="font-size: 1.25rem; color: #fff; margin: 0.35rem 0 0.5rem 0;">Need Custom Software &amp; CRM?</h3>
                    <p style="font-size: 0.9rem; color: var(--color-text-secondary-dark); line-height: 1.55; margin-bottom: 1.25rem;">
                        You want custom business software to manage lead pipelines, WhatsApp follow-ups, staff permissions, and real-time operational reports.
                    </p>
                </div>
                <a href="#software-crm" class="btn btn-secondary" style="padding: 0.6rem 1.2rem; font-size: 0.85rem; text-align: center; text-decoration: none;">
                    Custom Software &amp; CRM &rarr;
                </a>
            </div>

            <!-- Goal 4 -->
            <div class="glass-card" style="padding: 1.75rem; border-radius: var(--radius-md); display: flex; flex-direction: column; justify-content: space-between;">
                <div>
                    <span style="font-size: 0.75rem; font-weight: 800; color: var(--color-text-muted-dark); text-transform: uppercase;">REQUIREMENT 04</span>
                    <h3 style="font-size: 1.25rem; color: #fff; margin: 0.35rem 0 0.5rem 0;">Need More Customer Leads?</h3>
                    <p style="font-size: 0.9rem; color: var(--color-text-secondary-dark); line-height: 1.55; margin-bottom: 1.25rem;">
                        You want strategic social media management, high-performing Reels, and Meta ad campaigns that deliver consistent qualified buyers.
                    </p>
                </div>
                <a href="#marketing-growth" class="btn btn-secondary" style="padding: 0.6rem 1.2rem; font-size: 0.85rem; text-align: center; text-decoration: none;">
                    Social &amp; Marketing Solutions &rarr;
                </a>
            </div>

            <!-- Goal 5 -->
            <div class="glass-card" style="padding: 1.75rem; border-radius: var(--radius-md); grid-column: span 2; display: flex; flex-direction: column; justify-content: space-between; border-color: rgba(6,182,212,0.35);">
                <div>
                    <span style="font-size: 0.75rem; font-weight: 800; color: var(--color-accent); text-transform: uppercase;">REQUIREMENT 05</span>
                    <h3 style="font-size: 1.35rem; color: #fff; margin: 0.35rem 0 0.5rem 0;">Need Everything Connected into One System?</h3>
                    <p style="font-size: 0.95rem; color: var(--color-text-secondary-dark); line-height: 1.55; margin-bottom: 1.25rem;">
                        You want a complete, end-to-end digital ecosystem combining custom website, mobile app, CRM automation, and performance marketing into one seamless partner solution.
                    </p>
                </div>
                <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
                    <a href="<?php echo BASE_URL; ?>contact.php" class="btn btn-primary" style="padding: 0.7rem 1.5rem; font-size: 0.9rem; text-decoration: none;">
                        Tell Us What You Need &rarr;
                    </a>
                    <a href="tel:<?php echo esc_attr(APP_PHONE); ?>" class="btn btn-secondary" style="padding: 0.7rem 1.5rem; font-size: 0.9rem; text-decoration: none;">
                        Call: <?php echo esc(APP_PHONE); ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- ========================================================================= -->
<!-- FINAL CALL TO ACTION SECTION -->
<!-- ========================================================================= -->
<section id="final-cta" class="section cta-section" style="padding: 5rem 0; border-top: var(--border-glass); background: linear-gradient(180deg, var(--color-bg-dark) 0%, #090e1a 100%);">
    <div class="container reveal">
        <div class="glass-card" style="max-width: 860px; margin: 0 auto; padding: 3rem 2rem; border-radius: 20px; text-align: center; border-color: rgba(6,182,212,0.3); box-shadow: 0 20px 50px rgba(0,0,0,0.5);">
            <span style="font-family: var(--font-heading); font-size: 0.8rem; font-weight: 700; color: var(--color-accent); letter-spacing: 2px; text-transform: uppercase;">
                LET'S TALK SOLUTIONS
            </span>
            <h2 style="font-size: clamp(2.2rem, 4.5vw, 3.2rem); color: #ffffff; margin: 0.4rem 0 0.85rem 0; line-height: 1.15;">
                Tell Us What You Want to Build.
            </h2>
            <p style="font-size: 1.1rem; color: var(--color-text-secondary-dark); max-width: 650px; margin: 0 auto 2rem auto; line-height: 1.6;">
                Explain your business requirements, and our engineering team will design, connect, and deploy the right custom digital solution for your company.
            </p>
            
            <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
                <a href="<?php echo BASE_URL; ?>contact.php" class="btn btn-primary" style="padding: 0.85rem 2rem; font-size: 0.95rem;">
                    Tell Us What You Need
                </a>
                <a href="tel:<?php echo esc_attr(APP_PHONE); ?>" class="btn btn-secondary" style="padding: 0.85rem 2rem; font-size: 0.95rem;">
                    Call: <?php echo esc(APP_PHONE); ?>
                </a>
            </div>
        </div>
    </div>
</section>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
