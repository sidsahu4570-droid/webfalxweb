<?php
/**
 * WebFalx - Dedicated Real Estate Meta Ads Campaign Landing Page (/realestateoffer)
 * Target Audience: Real Estate Developers, Builders, Property Dealers, Realtors & Consultants
 * Core Angle: Don't lose property buyers because they couldn't find project information in one place.
 * Primary Offer: Professional Real Estate Website + 1 MONTH FREE SOCIAL MEDIA MANAGEMENT (₹15,000 Value)
 */

require_once __DIR__ . '/includes/functions.php';

$success_message = '';
$error_message = '';
$lead_id_generated = '';

// -------------------------------------------------------------
// 1. FORM SUBMISSION PROCESSING
// -------------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Honeypot check - Bot protection
        if (!empty($_POST['website_hp'])) {
            flash_message('re_offer_success', 'Thank you! Your property website plan request has been received.', 'success');
            header('Location: ' . BASE_URL . 'realestateoffer');
            exit;
        }

        // CSRF Verification
        require_csrf_token();

        // Sanitize inputs
        $full_name        = sanitize_input($_POST['full_name'] ?? '');
        $business_name    = sanitize_input($_POST['business_name'] ?? '');
        $phone            = sanitize_input($_POST['phone'] ?? '');
        $email            = sanitize_input($_POST['email'] ?? '');
        $business_type    = sanitize_input($_POST['business_type'] ?? 'Real Estate Developer');
        $current_presence = sanitize_input($_POST['current_presence'] ?? 'No Website');

        // Required validation
        if (empty($full_name) || empty($business_name) || empty($phone)) {
            throw new Exception("Please fill in all required fields (Full Name, Business Name, and Phone/WhatsApp).");
        }

        if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception("Please enter a valid email address.");
        }

        if ($db === null) {
            throw new Exception("Our lead intake system is temporarily offline. Please contact us directly via WhatsApp or Phone.");
        }

        // Generate Lead Reference ID
        $lead_id_generated = 'RE-' . date('Ymd') . '-' . rand(1000, 9999);

        // Build lead details summary
        $lead_notes = "Real Estate Website + Free 1-Month Social Media Lead\n" .
                      "Business Type: {$business_type}\n" .
                      "Current Online Presence: {$current_presence}";

        // Save into existing leads table
        $stmt = $db->prepare("INSERT INTO `leads` (
            `lead_id`, `lead_type`, `full_name`, `company_name`, `business_type`, 
            `phone`, `email`, `service_interested`, `subject`, `message`, 
            `ip_address`, `user_agent`, `status`, `priority`
        ) VALUES (
            :lid, 'real_estate_offer', :name, :company, :btype, 
            :phone, :email, 'Real Estate Website + 1-Month Free Social Media', 
            :subject, :msg, :ip, :ua, 'New', 'High'
        )");

        $stmt->execute([
            ':lid'     => $lead_id_generated,
            ':name'    => $full_name,
            ':company' => $business_name,
            ':btype'   => $business_type,
            ':phone'   => $phone,
            ':email'   => $email ?: 'business@webfalx.com',
            ':subject' => "Real Estate Lead: {$business_name} ({$business_type})",
            ':msg'     => $lead_notes,
            ':ip'      => $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1',
            ':ua'      => $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown'
        ]);

        // Server error log for backup logging
        $log_dir = __DIR__ . '/logs';
        if (!file_exists($log_dir)) {
            mkdir($log_dir, 0755, true);
        }
        error_log("[REAL ESTATE LEAD] ID: {$lead_id_generated} | Name: {$full_name} | Company: {$business_name} | Phone: {$phone}\n", 3, $log_dir . '/error.log');

        flash_message('re_offer_success', "Congratulations, {$full_name}! Your Real Estate Website Plan & 1-Month Free Social Media offer slot has been reserved (Ref: {$lead_id_generated}). Our real estate technical specialist will reach out within 2 hours for your 15-minute strategy call.", 'success');
        header('Location: ' . BASE_URL . 'realestateoffer?submitted=1#lead-form');
        exit;

    } catch (Exception $e) {
        $error_message = $e->getMessage();
    }
}

$flash_success = flash_message('re_offer_success');
if ($flash_success) {
    $success_message = $flash_success['message'];
}

// Page Specific SEO Configurations
$page_seo = [
    'title' => 'Real Estate Website & 1 Month FREE Social Media | WebFalx Special Offer',
    'description' => 'Give property buyers one professional place to explore your projects, images, pricing, and amenities with WhatsApp enquiries. Plus 1 month free social media.',
    'canonical' => BASE_URL . 'realestateoffer'
];

require_once __DIR__ . '/includes/header.php';
?>

<!-- Minimal Header Override for Dedicated Campaign Focus -->
<style>
    /* Hide distraction navigation links on campaign landing page */
    .primary-navigation, .nav-actions .btn-secondary, .mobile-nav-toggle {
        display: none !important;
    }

    html {
        scroll-behavior: smooth;
    }

    /* Typography & Visual Identity */
    .re-gradient-text {
        background: linear-gradient(135deg, #38bdf8 0%, #a855f7 50%, #06b6d4 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        font-weight: 800;
    }

    .re-gradient-free-highlight {
        background: linear-gradient(135deg, #38bdf8 0%, #c084fc 50%, #06b6d4 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        font-weight: 900;
    }

    .re-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(239, 68, 68, 0.15);
        border: 1px solid rgba(239, 68, 68, 0.35);
        color: #fca5a5;
        padding: 5px 14px;
        border-radius: var(--radius-full);
        font-size: 0.8rem;
        font-weight: 700;
        text-transform: uppercase;
        margin-bottom: 0.75rem;
        white-space: nowrap;
    }

    .re-section {
        padding: 3.25rem 0;
    }

    /* Primary CTA Button */
    .btn-re-cta {
        background: linear-gradient(135deg, #2563eb 0%, #7c3aed 50%, #06b6d4 100%);
        color: #ffffff;
        font-family: var(--font-heading);
        font-weight: 700;
        padding: 1.1rem 2.5rem;
        font-size: 1.1rem;
        border-radius: var(--radius-full);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        box-shadow: 0 4px 20px rgba(37, 99, 235, 0.4);
        transition: transform var(--transition-fast), box-shadow var(--transition-fast);
        border: none;
        cursor: pointer;
        animation: pulseCTA 2.5s infinite;
        white-space: nowrap;
    }
    .btn-re-cta:hover {
        transform: translateY(-2px) scale(1.02);
        box-shadow: 0 8px 30px rgba(6, 182, 212, 0.6);
    }

    @keyframes pulseCTA {
        0%, 100% { box-shadow: 0 4px 20px rgba(37, 99, 235, 0.4); }
        50% { box-shadow: 0 8px 32px rgba(6, 182, 212, 0.6); }
    }

    /* Glass Cards */
    .re-card {
        background: linear-gradient(145deg, rgba(30, 41, 59, 0.75) 0%, rgba(15, 23, 42, 0.9) 100%);
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: var(--radius-md);
        padding: 1.5rem;
        transition: transform var(--transition-fast), border-color var(--transition-fast);
    }
    .re-card:hover {
        transform: translateY(-3px);
        border-color: rgba(6, 182, 212, 0.35);
    }

    /* Hero Free Bonus Card */
    .hero-bonus-card {
        background: linear-gradient(145deg, rgba(88, 28, 135, 0.3) 0%, rgba(15, 23, 42, 0.9) 100%);
        border: 1px solid rgba(168, 85, 247, 0.45);
        border-radius: var(--radius-md);
        padding: 1.25rem;
        box-shadow: 0 10px 30px rgba(168, 85, 247, 0.15);
        margin: 1rem 0;
    }

    /* Lead Form Card */
    .re-form-card {
        background: linear-gradient(145deg, #1e293b 0%, #0f172a 100%);
        border: 1px solid rgba(6, 182, 212, 0.4);
        border-radius: var(--radius-lg);
        padding: 2.25rem;
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.6), 0 0 30px rgba(6, 182, 212, 0.12);
    }
    .re-input {
        width: 100%;
        background: rgba(15, 23, 42, 0.85);
        border: 1px solid rgba(255, 255, 255, 0.15);
        border-radius: var(--radius-sm);
        padding: 0.75rem 1rem;
        color: #ffffff;
        font-size: 0.9rem;
        outline: none;
        transition: border-color var(--transition-fast);
    }
    .re-input:focus {
        border-color: var(--color-accent);
    }

    /* Journey Timeline Step */
    .journey-step-card {
        background: #1e293b;
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: var(--radius-sm);
        padding: 1rem;
        position: relative;
    }

    /* Feature Callout Tag */
    .showroom-tag {
        background: rgba(15, 23, 42, 0.85);
        border: 1px solid rgba(6, 182, 212, 0.4);
        border-radius: var(--radius-full);
        padding: 6px 14px;
        font-size: 0.8rem;
        color: #f1f5f9;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    /* Mobile Sticky Bar */
    .re-mobile-sticky {
        display: none;
        position: fixed;
        bottom: 0;
        left: 0;
        right: 0;
        background: rgba(15, 23, 42, 0.96);
        border-top: 1px solid rgba(6, 182, 212, 0.3);
        padding: 10px 16px;
        z-index: 9999;
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
    }

    @media (max-width: 768px) {
        .re-mobile-sticky { display: block; }
        .re-section { padding: 2rem 0; }
        .re-form-card { padding: 1.25rem; }
        body { padding-bottom: 65px; }
        .hero-bonus-grid { grid-template-columns: 1fr !important; }
        .comparison-grid { grid-template-columns: 1fr !important; }
    }
</style>

<div class="offer-page-wrapper">

    <!-- ========================================================================= -->
    <!-- 1. ABOVE-THE-FOLD HERO: REAL ESTATE HOOK & FREE SOCIAL MEDIA BONUS -->
    <!-- ========================================================================= -->
    <section class="re-section" style="padding-top: 1.5rem; padding-bottom: 2.5rem;">
        <div class="container">
            
            <div class="grid grid-2" style="align-items: center; gap: 2.5rem;">
                
                <!-- Left Column: Problem-Driven Hook + Bonus + CTA -->
                <div>
                    <!-- Campaign Badge -->
                    <div class="re-badge">
                        ⚡ LIMITED-TIME REAL ESTATE OFFER
                    </div>

                    <!-- Main Headline: Real Problem Hook -->
                    <h1 style="font-size: clamp(2.1rem, 4.2vw, 3.2rem); line-height: 1.15; font-weight: 800; margin-bottom: 0.75rem;">
                        Are Your Property Buyers Still Asking for Everything on WhatsApp?
                    </h1>

                    <!-- Second Supporting Line -->
                    <div style="font-size: clamp(1.2rem, 2.5vw, 1.5rem); font-weight: 800; color: #38bdf8; margin-bottom: 0.85rem; font-family: var(--font-heading);">
                        Give Buyers One Place to Explore Your Properties.
                    </div>

                    <!-- Supporting Copy -->
                    <p style="font-size: 1rem; line-height: 1.55; color: var(--color-text-secondary-dark); margin-bottom: 1rem;">
                        Showcase your projects, images, locations, pricing, and complete property details in one professional website — with direct enquiry options for buyers.
                    </p>

                    <!-- Free Social Media Offer Introduction -->
                    <div style="background: rgba(168, 85, 247, 0.15); border: 1px dashed rgba(168, 85, 247, 0.45); border-radius: var(--radius-sm); padding: 8px 14px; display: inline-flex; align-items: center; gap: 10px; margin-bottom: 1rem; flex-wrap: wrap;">
                        <span style="font-size: 0.82rem; color: #f3e8ff; font-weight: 700;">PLUS: GET <strong style="color: #38bdf8;">1 MONTH FREE</strong> SOCIAL MEDIA MANAGEMENT</span>
                        <span style="font-size: 0.78rem; color: #cbd5e1; text-decoration: line-through;">₹15,000/mo value</span>
                        <span style="background: #a855f7; color: #ffffff; font-size: 0.75rem; font-weight: 900; padding: 2px 8px; border-radius: 4px;">
                            → ₹0 FIRST MONTH
                        </span>
                    </div>

                    <!-- Psychological Statement -->
                    <div style="margin-bottom: 1.25rem;">
                        <div style="font-size: 0.95rem; font-weight: 700; color: #ffffff; line-height: 1.4;">
                            Look professional online. Showcase your properties. Get more enquiries.
                        </div>
                        <div style="font-size: 0.82rem; color: #94a3b8;">
                            One website. One month of content. One stronger digital presence.
                        </div>
                    </div>

                    <!-- Primary CTA -->
                    <div style="display: flex; flex-direction: column; gap: 6px; align-items: flex-start;">
                        <a href="#lead-form" class="btn-re-cta">
                            CLAIM MY FREE MONTH →
                        </a>
                        <span style="font-size: 0.8rem; color: #cbd5e1;">
                            Get your real estate website + free social media growth
                        </span>
                        <div style="font-size: 0.75rem; color: #fca5a5; margin-top: 2px;">
                            ⚡ Limited campaign availability • Free social media management available with website projects.
                        </div>
                    </div>
                </div>

                <!-- Right Column: Real Estate Website Preview Mockup -->
                <div class="re-hero-mockup-container" style="position: relative;">
                    
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px; font-size: 0.75rem; color: #94a3b8;">
                        <span style="font-weight: 700; color: var(--color-accent); letter-spacing: 1px; text-transform: uppercase;">⚡ 24/7 PROPERTY SHOWROOM</span>
                        <span style="color: #cbd5e1; font-size: 0.75rem;">Your buyers see this</span>
                    </div>

                    <!-- Desktop Browser Frame -->
                    <div class="re-desktop-browser" style="background: #0f172a; border: 1px solid rgba(255, 255, 255, 0.15); border-radius: 12px; overflow: hidden; box-shadow: 0 25px 60px rgba(0, 0, 0, 0.7), 0 0 30px rgba(6, 182, 212, 0.15); position: relative;">
                        
                        <!-- Browser Window Titlebar -->
                        <div style="background: #1e293b; padding: 8px 12px; display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid rgba(255, 255, 255, 0.08);">
                            <div style="display: flex; gap: 6px; align-items: center;">
                                <span style="width: 9px; height: 9px; border-radius: 50%; background: #ef4444; display: inline-block;"></span>
                                <span style="width: 9px; height: 9px; border-radius: 50%; background: #f59e0b; display: inline-block;"></span>
                                <span style="width: 9px; height: 9px; border-radius: 50%; background: #10b981; display: inline-block;"></span>
                            </div>
                            <div style="background: rgba(15, 23, 42, 0.8); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 4px; padding: 2px 14px; font-size: 0.7rem; color: #94a3b8; display: flex; align-items: center; gap: 6px; max-width: 220px; width: 100%; justify-content: center;">
                                <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="#10b981" stroke-width="2.5"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                                <span>yourdeveloperbrand.com</span>
                            </div>
                            <span style="font-size: 0.65rem; color: #10b981; font-weight: 700; display: flex; align-items: center; gap: 4px;">
                                <span style="width: 6px; height: 6px; border-radius: 50%; background: #10b981;"></span> Live Preview
                            </span>
                        </div>

                        <!-- Real Estate Website Content Canvas -->
                        <div style="background: #0b1120; font-size: 0.8rem; color: #f8fafc;">
                            
                            <!-- Real Estate Site Top Navigation -->
                            <div style="padding: 10px 16px; background: rgba(15, 23, 42, 0.95); border-bottom: 1px solid rgba(255, 255, 255, 0.06); display: flex; justify-content: space-between; align-items: center;">
                                <div style="display: flex; align-items: center; gap: 6px;">
                                    <span style="width: 18px; height: 18px; background: linear-gradient(135deg, #38bdf8, #818cf8); border-radius: 4px; display: inline-flex; align-items: center; justify-content: center; font-size: 0.65rem; font-weight: 900; color: #0f172a;">P</span>
                                    <strong style="font-size: 0.85rem; font-family: var(--font-heading); letter-spacing: 0.5px; color: #ffffff;">PRIME DEVELOPERS<span style="color: var(--color-accent);">.</span></strong>
                                </div>
                                <div style="display: flex; gap: 10px; font-size: 0.68rem; color: #cbd5e1; font-weight: 500;">
                                    <span style="color: #38bdf8;">Projects</span>
                                    <span>Villas</span>
                                    <span>Plots</span>
                                    <span>Contact</span>
                                </div>
                                <span style="background: var(--gradient-hero); color: #ffffff; font-size: 0.62rem; font-weight: 700; padding: 4px 8px; border-radius: 4px;">Book Visit</span>
                            </div>

                            <!-- Real Estate Site Hero with Architectural Photography -->
                            <div style="position: relative; height: 150px; background-image: url('https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?auto=format&fit=crop&w=1000&q=80'); background-size: cover; background-position: center; display: flex; flex-direction: column; justify-content: center; padding: 14px 18px;">
                                <div style="position: absolute; inset: 0; background: linear-gradient(90deg, rgba(11, 17, 32, 0.92) 0%, rgba(11, 17, 32, 0.7) 60%, rgba(11, 17, 32, 0.3) 100%);"></div>
                                
                                <div style="position: relative; z-index: 2; max-width: 300px;">
                                    <span style="background: rgba(6, 182, 212, 0.2); border: 1px solid rgba(6, 182, 212, 0.4); color: #38bdf8; font-size: 0.58rem; font-weight: 700; padding: 2px 6px; border-radius: 4px; display: inline-flex; align-items: center; gap: 4px; margin-bottom: 4px;">
                                        ✨ Complete Project Details
                                    </span>
                                    <h4 style="font-size: 1.05rem; line-height: 1.2; color: #ffffff; margin: 0 0 4px 0; font-family: var(--font-heading); font-weight: 800;">
                                        Luxury 3 &amp; 4 BHK Township
                                    </h4>
                                    <p style="font-size: 0.65rem; color: #cbd5e1; margin: 0 0 8px 0; line-height: 1.3;">
                                        Photos, floor plans, pricing &amp; amenities in one place.
                                    </p>
                                    <div style="display: flex; gap: 6px;">
                                        <span style="background: #2563eb; color: #ffffff; font-size: 0.62rem; font-weight: 700; padding: 3px 8px; border-radius: 4px;">View Projects</span>
                                        <span style="background: rgba(255, 255, 255, 0.12); color: #ffffff; font-size: 0.62rem; font-weight: 600; padding: 3px 6px; border-radius: 4px; border: 1px solid rgba(255, 255, 255, 0.2);">Instant Brochure</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Featured Properties Header -->
                            <div style="padding: 10px 14px 6px 14px; display: flex; justify-content: space-between; align-items: center;">
                                <div style="font-size: 0.8rem; font-weight: 700; color: #ffffff; font-family: var(--font-heading);">Ongoing &amp; Ready Projects</div>
                                <span style="font-size: 0.65rem; color: #38bdf8; font-weight: 600;">View All →</span>
                            </div>

                            <!-- 3 Realistic Property Cards Grid -->
                            <div style="padding: 0 12px 12px 12px; display: grid; grid-template-columns: repeat(3, 1fr); gap: 6px;">
                                
                                <!-- Card 1: Modern Villa -->
                                <div style="background: #1e293b; border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
                                    <div style="height: 65px; background-image: url('https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=400&q=80'); background-size: cover; background-position: center; position: relative; padding: 4px 6px; display: flex; justify-content: space-between; align-items: flex-start;">
                                        <span style="background: #2563eb; color: #ffffff; font-size: 0.52rem; font-weight: 800; padding: 1px 4px; border-radius: 2px;">VILLA</span>
                                        <span style="background: rgba(15, 23, 42, 0.85); color: #38bdf8; font-size: 0.6rem; font-weight: 800; padding: 1px 4px; border-radius: 2px;">₹1.85 Cr</span>
                                    </div>
                                    <div style="padding: 6px 4px; display: flex; flex-direction: column; justify-content: space-between; flex-grow: 1;">
                                        <div>
                                            <div style="font-size: 0.68rem; font-weight: 700; color: #ffffff; line-height: 1.1;">Emerald Villas</div>
                                            <div style="font-size: 0.56rem; color: #94a3b8; margin: 1px 0 3px 0;">📍 Indore, MP</div>
                                        </div>
                                        <div style="display: flex; gap: 2px; margin-top: 4px;">
                                            <span style="background: rgba(255,255,255,0.08); color: #ffffff; font-size: 0.52rem; font-weight: 600; padding: 2px 4px; border-radius: 2px; flex-grow: 1; text-align: center;">Details</span>
                                            <span style="background: #10b981; color: #ffffff; font-size: 0.52rem; font-weight: 700; padding: 2px 4px; border-radius: 2px;">💬 WhatsApp</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Card 2: Skyline Residences -->
                                <div style="background: #1e293b; border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
                                    <div style="height: 65px; background-image: url('https://images.unsplash.com/photo-1545324418-cc1a3fa10c00?auto=format&fit=crop&w=400&q=80'); background-size: cover; background-position: center; position: relative; padding: 4px 6px; display: flex; justify-content: space-between; align-items: flex-start;">
                                        <span style="background: #a855f7; color: #ffffff; font-size: 0.52rem; font-weight: 800; padding: 1px 4px; border-radius: 2px;">3 BHK</span>
                                        <span style="background: rgba(15, 23, 42, 0.85); color: #38bdf8; font-size: 0.6rem; font-weight: 800; padding: 1px 4px; border-radius: 2px;">₹92 Lakh</span>
                                    </div>
                                    <div style="padding: 6px 4px; display: flex; flex-direction: column; justify-content: space-between; flex-grow: 1;">
                                        <div>
                                            <div style="font-size: 0.68rem; font-weight: 700; color: #ffffff; line-height: 1.1;">Skyline Heights</div>
                                            <div style="font-size: 0.56rem; color: #94a3b8; margin: 1px 0 3px 0;">📍 Indore, MP</div>
                                        </div>
                                        <div style="display: flex; gap: 2px; margin-top: 4px;">
                                            <span style="background: rgba(255,255,255,0.08); color: #ffffff; font-size: 0.52rem; font-weight: 600; padding: 2px 4px; border-radius: 2px; flex-grow: 1; text-align: center;">Details</span>
                                            <span style="background: #10b981; color: #ffffff; font-size: 0.52rem; font-weight: 700; padding: 2px 4px; border-radius: 2px;">💬 WhatsApp</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Card 3: Premium Residence -->
                                <div style="background: #1e293b; border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
                                    <div style="height: 65px; background-image: url('https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=400&q=80'); background-size: cover; background-position: center; position: relative; padding: 4px 6px; display: flex; justify-content: space-between; align-items: flex-start;">
                                        <span style="background: #06b6d4; color: #0f172a; font-size: 0.52rem; font-weight: 800; padding: 1px 4px; border-radius: 2px;">PLOTS</span>
                                        <span style="background: rgba(15, 23, 42, 0.85); color: #38bdf8; font-size: 0.6rem; font-weight: 800; padding: 1px 4px; border-radius: 2px;">₹1.25 Cr</span>
                                    </div>
                                    <div style="padding: 6px 4px; display: flex; flex-direction: column; justify-content: space-between; flex-grow: 1;">
                                        <div>
                                            <div style="font-size: 0.68rem; font-weight: 700; color: #ffffff; line-height: 1.1;">Prime Plots</div>
                                            <div style="font-size: 0.56rem; color: #94a3b8; margin: 1px 0 3px 0;">📍 Indore, MP</div>
                                        </div>
                                        <div style="display: flex; gap: 2px; margin-top: 4px;">
                                            <span style="background: rgba(255,255,255,0.08); color: #ffffff; font-size: 0.52rem; font-weight: 600; padding: 2px 4px; border-radius: 2px; flex-grow: 1; text-align: center;">Details</span>
                                            <span style="background: #10b981; color: #ffffff; font-size: 0.52rem; font-weight: 700; padding: 2px 4px; border-radius: 2px;">💬 WhatsApp</span>
                                        </div>
                                    </div>
                                </div>

                            </div>

                            <!-- Lead Generation Conversion Banner inside Browser -->
                            <div style="margin: 0 12px 10px 12px; background: linear-gradient(135deg, rgba(37, 99, 235, 0.2) 0%, rgba(124, 58, 237, 0.2) 100%); border: 1px dashed rgba(6, 182, 212, 0.4); border-radius: 6px; padding: 6px 10px; display: flex; justify-content: space-between; align-items: center;">
                                <div>
                                    <div style="font-size: 0.68rem; font-weight: 700; color: #ffffff;">Want a custom site visit?</div>
                                    <div style="font-size: 0.58rem; color: #94a3b8;">Our sales desk will guide you.</div>
                                </div>
                                <span style="background: var(--color-accent); color: #0f172a; font-size: 0.6rem; font-weight: 800; padding: 3px 8px; border-radius: 4px; white-space: nowrap;">Request Callback</span>
                            </div>

                        </div>
                    </div>

                    <!-- Overlapping Smartphone Mockup -->
                    <div class="re-phone-preview" style="position: absolute; bottom: -15px; right: -10px; width: 145px; background: #0f172a; border: 3px solid rgba(6, 182, 212, 0.4); border-radius: 18px; box-shadow: 0 20px 40px rgba(0, 0, 0, 0.8); padding: 5px; z-index: 10;">
                        <div style="width: 28px; height: 3px; background: rgba(255, 255, 255, 0.3); border-radius: 2px; margin: 0 auto 5px auto;"></div>
                        
                        <div style="background: #1e293b; border-radius: 10px; overflow: hidden; font-size: 0.6rem;">
                            <div style="background: #0f172a; padding: 3px 5px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid rgba(255,255,255,0.08);">
                                <span style="font-weight: 800; color: #fff; font-size: 0.55rem;">PRIME DEV.</span>
                                <span style="color: var(--color-accent); font-size: 0.55rem;">☰</span>
                            </div>
                            <div style="height: 40px; background-image: url('https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?auto=format&fit=crop&w=300&q=80'); background-size: cover; background-position: center; position: relative; display: flex; align-items: center; padding: 3px;">
                                <div style="position: absolute; inset: 0; background: rgba(15, 23, 42, 0.65);"></div>
                                <span style="position: relative; z-index: 2; font-weight: 800; color: #fff; font-size: 0.5rem;">Township in Indore</span>
                            </div>
                            <div style="padding: 4px;">
                                <div style="font-weight: 700; color: #38bdf8; font-size: 0.6rem;">₹1.85 Cr</div>
                                <div style="font-weight: 600; color: #fff; font-size: 0.52rem;">Emerald Villas 4BHK</div>
                                <div style="background: #10b981; color: #fff; text-align: center; padding: 3px; border-radius: 3px; font-weight: 800; font-size: 0.52rem; margin-top: 3px;">
                                    💬 WhatsApp
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

            </div>

        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- 2. THE PROBLEM: BUYER JOURNEY FRICTION -->
    <!-- ========================================================================= -->
    <section class="re-section" style="background: #090e1a; border-top: var(--border-glass); border-bottom: var(--border-glass);">
        <div class="container" style="max-width: 920px;">
            <div style="text-align: center; margin-bottom: 2rem;">
                <span class="re-badge" style="background: rgba(239,68,68,0.1); color:#fca5a5;">THE REAL-WORLD PROBLEM</span>
                <h2 style="font-size: clamp(1.6rem, 3.5vw, 2.3rem); margin: 0.5rem 0 0.5rem 0;">
                    Imagine a Buyer Finds Your Property on Google...
                </h2>
                <p style="color: var(--color-text-secondary-dark); font-size: 0.95rem;">
                    Here is what happens when your project details are scattered across chats:
                </p>
            </div>

            <!-- Realistic Buyer Journey Timeline -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 12px; margin-bottom: 2rem;">
                <div class="journey-step-card">
                    <span style="color: #38bdf8; font-weight: 800; font-size: 0.8rem;">STEP 1</span>
                    <strong style="color: #fff; display: block; font-size: 0.9rem; margin: 4px 0 2px 0;">They find your property</strong>
                    <p style="font-size: 0.78rem; color: #94a3b8; margin: 0;">Buyer discovers your project online or via reference.</p>
                </div>

                <div class="journey-step-card">
                    <span style="color: #38bdf8; font-weight: 800; font-size: 0.8rem;">STEP 2</span>
                    <strong style="color: #fff; display: block; font-size: 0.9rem; margin: 4px 0 2px 0;">They want full details</strong>
                    <p style="font-size: 0.78rem; color: #94a3b8; margin: 0;">They want photos, pricing, layout, and exact location.</p>
                </div>

                <div class="journey-step-card" style="border-color: rgba(239,68,68,0.3); background: rgba(239,68,68,0.05);">
                    <span style="color: #fca5a5; font-weight: 800; font-size: 0.8rem;">STEP 3</span>
                    <strong style="color: #fff; display: block; font-size: 0.9rem; margin: 4px 0 2px 0;">Cannot find in one place</strong>
                    <p style="font-size: 0.78rem; color: #cbd5e1; margin: 0;">No official website to view the complete inventory.</p>
                </div>

                <div class="journey-step-card" style="border-color: rgba(239,68,68,0.3); background: rgba(239,68,68,0.05);">
                    <span style="color: #fca5a5; font-weight: 800; font-size: 0.8rem;">STEP 4</span>
                    <strong style="color: #fff; display: block; font-size: 0.9rem; margin: 4px 0 2px 0;">Message &amp; wait on chat</strong>
                    <p style="font-size: 0.78rem; color: #cbd5e1; margin: 0;">They have to ask repeated questions on WhatsApp.</p>
                </div>

                <div class="journey-step-card" style="border-color: rgba(239,68,68,0.4); background: rgba(239,68,68,0.08);">
                    <span style="color: #ef4444; font-weight: 800; font-size: 0.8rem;">STEP 5</span>
                    <strong style="color: #fca5a5; display: block; font-size: 0.9rem; margin: 4px 0 2px 0;">They compare competitors</strong>
                    <p style="font-size: 0.78rem; color: #cbd5e1; margin: 0;">Buyer loses interest and explores another developer.</p>
                </div>
            </div>

            <div style="background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.3); border-radius: var(--radius-md); padding: 1.25rem; text-align: center;">
                <h3 style="font-size: 1.15rem; color: #ffffff; margin: 0 0 4px 0;">
                    "Every extra step gives the buyer another reason to look elsewhere."
                </h3>
                <p style="font-size: 0.85rem; color: #fca5a5; margin: 0;">
                    Don't let high-budget property buyers slip away simply because your project details weren't easily accessible.
                </p>
            </div>
        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- 3. THE SOLUTION: 24/7 PROPERTY SHOWROOM (ONE LINK) -->
    <!-- ========================================================================= -->
    <section class="re-section">
        <div class="container" style="max-width: 900px;">
            <div style="text-align: center; margin-bottom: 2rem;">
                <span style="font-size: 0.8rem; color: var(--color-accent); font-weight: 800; letter-spacing: 1px; text-transform: uppercase;">THE SOLUTION</span>
                <h2 style="font-size: clamp(1.7rem, 3.5vw, 2.3rem); margin: 0.35rem 0 0.5rem 0;">
                    Put Your Entire Property Business in One Place.
                </h2>
                <p style="color: var(--color-text-secondary-dark); font-size: 1.05rem; margin: 0;">
                    Your website becomes your <strong style="color: #38bdf8;">24/7 property showroom.</strong>
                </p>
            </div>

            <!-- Showroom Interactive Callouts Banner -->
            <div style="background: linear-gradient(145deg, #1e293b 0%, #0f172a 100%); border: 1px solid rgba(6,182,212,0.3); border-radius: var(--radius-md); padding: 2rem; margin-bottom: 1.5rem;">
                <div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 10px; margin-bottom: 1.5rem;">
                    <span class="showroom-tag">📍 Prime Locations</span>
                    <span class="showroom-tag">📸 High-Res Images</span>
                    <span class="showroom-tag">💰 Clear Pricing</span>
                    <span class="showroom-tag">🏠 Project Details</span>
                    <span class="showroom-tag">📋 Master Amenities</span>
                    <span class="showroom-tag">📞 Direct Call</span>
                    <span class="showroom-tag" style="border-color: #10b981; color: #a7f3d0;">💬 WhatsApp Enquiry</span>
                </div>

                <div style="text-align: center; max-width: 680px; margin: 0 auto;">
                    <p style="font-size: 1.05rem; color: #cbd5e1; line-height: 1.6; margin: 0 0 1rem 0;">
                        Instead of sending photos, prices, locations and project details one by one on WhatsApp, <strong style="color:#ffffff;">simply send your website link.</strong>
                    </p>
                    <div style="font-family: var(--font-heading); font-size: 1.35rem; font-weight: 800; color: var(--color-accent); letter-spacing: 0.5px;">
                        "One Link. Everything They Need."
                    </div>
                </div>
            </div>

            <div style="text-align: center;">
                <a href="#lead-form" class="btn-re-cta">
                    GET MY PROPERTY SHOWROOM WEBSITE →
                </a>
            </div>
        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- 4. BEFORE VS AFTER COMPARISON -->
    <!-- ========================================================================= -->
    <section class="re-section" style="background: #090e1a; border-top: var(--border-glass); border-bottom: var(--border-glass);">
        <div class="container">
            <div style="text-align: center; max-width: 700px; margin: 0 auto 2.25rem auto;">
                <h2 style="font-size: clamp(1.6rem, 3.5vw, 2.2rem);">
                    Why Real Estate Businesses Make the Switch
                </h2>
            </div>

            <div class="grid grid-2 comparison-grid" style="gap: 1.5rem; align-items: stretch;">
                
                <!-- LEFT: WITHOUT A WEBSITE -->
                <div style="background: rgba(239, 68, 68, 0.05); border: 1px solid rgba(239, 68, 68, 0.25); border-radius: var(--radius-md); padding: 1.75rem;">
                    <div style="font-size: 0.8rem; color: #fca5a5; font-weight: 800; letter-spacing: 1px; text-transform: uppercase; margin-bottom: 0.5rem;">
                        WITHOUT A WEBSITE
                    </div>
                    <h3 style="font-size: 1.25rem; color: #ffffff; margin: 0 0 1.25rem 0;">
                        Scattered &amp; Repetitive Follow-ups
                    </h3>
                    <div style="display: flex; flex-direction: column; gap: 10px; font-size: 0.88rem; color: #cbd5e1;">
                        <div>❌ Repeated WhatsApp messages for basic questions</div>
                        <div>❌ Manually sending photos and floor plans repeatedly</div>
                        <div>❌ Repeating prices and configurations over and over</div>
                        <div>❌ Explaining project amenities and specifications again</div>
                        <div>❌ Buyer has to ask for location and landmark maps</div>
                        <div>❌ Information scattered across chats and portals</div>
                        <div>❌ Higher chance of buyer losing interest and exploring rivals</div>
                    </div>
                </div>

                <!-- RIGHT: WITH YOUR OWN WEBSITE (Visually Dominant) -->
                <div style="background: linear-gradient(145deg, rgba(37, 99, 235, 0.15) 0%, rgba(15, 23, 42, 0.95) 100%); border: 2px solid rgba(6, 182, 212, 0.5); border-radius: var(--radius-md); padding: 1.75rem; box-shadow: 0 15px 40px rgba(6, 182, 212, 0.15);">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem;">
                        <span style="font-size: 0.8rem; color: var(--color-accent); font-weight: 800; letter-spacing: 1px; text-transform: uppercase;">
                            WITH YOUR OWN WEBSITE
                        </span>
                        <span style="background: #10b981; color: #ffffff; font-size: 0.68rem; font-weight: 800; padding: 2px 8px; border-radius: 4px;">RECOMMENDED</span>
                    </div>
                    <h3 style="font-size: 1.25rem; color: #ffffff; margin: 0 0 1.25rem 0;">
                        One Professional Digital Asset
                    </h3>
                    <div style="display: flex; flex-direction: column; gap: 10px; font-size: 0.88rem; color: #f1f5f9;">
                        <div>✓ <strong>One link for everything:</strong> Share entire project in 1 tap</div>
                        <div>✓ <strong>Projects always available:</strong> 24/7 online inventory</div>
                        <div>✓ <strong>Photos in one place:</strong> High-res photo &amp; video gallery</div>
                        <div>✓ <strong>Pricing clearly displayed:</strong> Accurate pricing &amp; payment plans</div>
                        <div>✓ <strong>Location immediately visible:</strong> Google map integration</div>
                        <div>✓ <strong>Direct enquiry:</strong> Instant WhatsApp &amp; callback intake</div>
                        <div>✓ <strong>Professional first impression:</strong> Build buyer trust immediately</div>
                        <div>✓ <strong>Easier buyer decision:</strong> Faster sales conversions</div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- 5. FREE 1-MONTH SOCIAL MEDIA BONUS (₹15,000 VALUE) -->
    <!-- ========================================================================= -->
    <section class="re-section">
        <div class="container" style="max-width: 900px;">
            <div style="text-align: center; margin-bottom: 1.75rem;">
                <span class="re-badge" style="background: rgba(168, 85, 247, 0.15); border-color: rgba(168, 85, 247, 0.4); color: #c084fc;">
                    🎁 FREE FOR 1 MONTH
                </span>
                <h2 style="font-size: clamp(1.7rem, 3.8vw, 2.4rem); margin: 0.35rem 0 0.5rem 0;">
                    AND WE'LL HELP YOU LOOK ACTIVE ONLINE.
                </h2>
                <p style="color: var(--color-text-secondary-dark); font-size: 1rem; margin: 0;">
                    Complete Business Growth &amp; Brand Building Package attached to your website build.
                </p>
            </div>

            <div style="background: linear-gradient(145deg, rgba(88, 28, 135, 0.25) 0%, rgba(15, 23, 42, 0.95) 100%); border: 1px solid rgba(168, 85, 247, 0.45); border-radius: var(--radius-lg); padding: 2.25rem; box-shadow: 0 20px 50px rgba(168, 85, 247, 0.12);">
                
                <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid rgba(255,255,255,0.08); padding-bottom: 1rem; margin-bottom: 1.25rem; flex-wrap: wrap; gap: 10px;">
                    <div>
                        <div style="font-size: 1.25rem; font-weight: 800; color: #ffffff;">1 Month Social Media Management</div>
                        <div style="font-size: 0.85rem; color: #cbd5e1;">Branded posts, reels, stories and active social engagement</div>
                    </div>
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <span style="font-size: 0.9rem; color: #cbd5e1; text-decoration: line-through;">₹15,000/month value</span>
                        <span style="background: #a855f7; color: #ffffff; font-size: 0.85rem; font-weight: 900; padding: 4px 12px; border-radius: 4px;">
                            FREE — ₹0 FIRST MONTH
                        </span>
                    </div>
                </div>

                <!-- 11 Deliverables in 3 Columns / 2 Columns Mobile (All Editable HTML) -->
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 8px 14px; font-size: 0.85rem; color: #f1f5f9; margin-bottom: 1.5rem;">
                    <div style="display: flex; align-items: center; gap: 6px;"><span style="color:#c084fc; font-weight:800;">✓</span> 20 Premium Posts</div>
                    <div style="display: flex; align-items: center; gap: 6px;"><span style="color:#c084fc; font-weight:800;">✓</span> 8 Static Posts</div>
                    <div style="display: flex; align-items: center; gap: 6px;"><span style="color:#c084fc; font-weight:800;">✓</span> 4 Carousel Posts</div>
                    <div style="display: flex; align-items: center; gap: 6px;"><span style="color:#c084fc; font-weight:800;">✓</span> 4 Infographic Reels</div>
                    <div style="display: flex; align-items: center; gap: 6px;"><span style="color:#c084fc; font-weight:800;">✓</span> 2 UGC Reels</div>
                    <div style="display: flex; align-items: center; gap: 6px;"><span style="color:#c084fc; font-weight:800;">✓</span> 2 Motion Graphics</div>
                    <div style="display: flex; align-items: center; gap: 6px;"><span style="color:#c084fc; font-weight:800;">✓</span> 15 Stories</div>
                    <div style="display: flex; align-items: center; gap: 6px;"><span style="color:#c084fc; font-weight:800;">✓</span> Monthly Strategic Calendar</div>
                    <div style="display: flex; align-items: center; gap: 6px;"><span style="color:#c084fc; font-weight:800;">✓</span> Page Optimization</div>
                    <div style="display: flex; align-items: center; gap: 6px;"><span style="color:#c084fc; font-weight:800;">✓</span> Content Planning</div>
                    <div style="display: flex; align-items: center; gap: 6px;"><span style="color:#c084fc; font-weight:800;">✓</span> Monthly Reports</div>
                </div>

                <div style="text-align: center;">
                    <a href="#lead-form" class="btn-re-cta">
                        CLAIM MY FREE MONTH →
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- 6. WHAT YOUR REAL ESTATE WEBSITE INCLUDES & PREVIEW -->
    <!-- ========================================================================= -->
    <section class="re-section" style="background: #090e1a; border-top: var(--border-glass); border-bottom: var(--border-glass);">
        <div class="container">
            <div style="text-align: center; max-width: 700px; margin: 0 auto 2.25rem auto;">
                <span style="font-size: 0.8rem; color: var(--color-accent); font-weight: 800; letter-spacing: 1px; text-transform: uppercase;">COMPLETE SPECIFICATION</span>
                <h2 style="font-size: clamp(1.6rem, 3.5vw, 2.2rem); margin: 0.35rem 0 0.5rem 0;">
                    What Your Real Estate Website Includes
                </h2>
                <p style="color: var(--color-text-secondary-dark); font-size: 0.95rem;">
                    Everything built around buyer clarity, trust, and fast enquiries.
                </p>
            </div>

            <!-- Compact Feature Highlights -->
            <div class="grid grid-3" style="gap: 1rem; margin-bottom: 2rem;">
                <div class="re-card">
                    <strong style="color:#38bdf8; display:block; margin-bottom:4px;">✓ Custom Real Estate Design</strong>
                    <span style="font-size: 0.82rem; color: var(--color-text-secondary-dark);">Branded visual presentation for your agency or development firm.</span>
                </div>
                <div class="re-card">
                    <strong style="color:#38bdf8; display:block; margin-bottom:4px;">✓ Project &amp; Listing Showcase</strong>
                    <span style="font-size: 0.82rem; color: var(--color-text-secondary-dark);">Display apartments, villas, and plots with detailed specifications.</span>
                </div>
                <div class="re-card">
                    <strong style="color:#38bdf8; display:block; margin-bottom:4px;">✓ High-Res Image Galleries</strong>
                    <span style="font-size: 0.82rem; color: var(--color-text-secondary-dark);">Floor plans, virtual tours, and sample flat photography.</span>
                </div>
                <div class="re-card">
                    <strong style="color:#38bdf8; display:block; margin-bottom:4px;">✓ Location &amp; Map Integration</strong>
                    <span style="font-size: 0.82rem; color: var(--color-text-secondary-dark);">Interactive Google Maps to show connectivity and landmarks.</span>
                </div>
                <div class="re-card">
                    <strong style="color:#38bdf8; display:block; margin-bottom:4px;">✓ WhatsApp Enquiry Button</strong>
                    <span style="font-size: 0.82rem; color: var(--color-text-secondary-dark);">One-tap chat for instant buyer conversations.</span>
                </div>
                <div class="re-card">
                    <strong style="color:#38bdf8; display:block; margin-bottom:4px;">✓ 30-Day Post-Launch Support</strong>
                    <span style="font-size: 0.82rem; color: var(--color-text-secondary-dark);">Full technical assistance and updates after your website goes live.</span>
                </div>
            </div>

            <!-- Preview Callout -->
            <div style="background: rgba(30, 41, 59, 0.6); border: 1px solid rgba(255, 255, 255, 0.08); border-radius: var(--radius-sm); padding: 12px 18px; text-align: center; font-size: 0.85rem; color: #cbd5e1;">
                <span style="font-weight: 700; color: #38bdf8;">YOUR BUSINESS COULD LOOK LIKE THIS:</span> Mobile responsive • Fast loading • SEO-ready • Lead capture enabled
            </div>
        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- 7. SIMPLE 3-STEP PROCESS -->
    <!-- ========================================================================= -->
    <section class="re-section">
        <div class="container" style="max-width: 860px;">
            <div style="text-align: center; margin-bottom: 2rem;">
                <h2 style="font-size: clamp(1.5rem, 3.5vw, 2rem);">
                    From Property Listings to Your Own Website in 3 Steps
                </h2>
            </div>

            <div class="grid grid-3" style="gap: 1rem;">
                <div class="re-step-box">
                    <div class="re-step-num">01</div>
                    <strong style="color: #fff; font-size: 0.95rem; display: block; margin-bottom: 4px;">Tell Us About Your Business</strong>
                    <span style="font-size: 0.8rem; color: var(--color-text-secondary-dark);">Share your business, projects and requirements.</span>
                </div>
                <div class="re-step-box">
                    <div class="re-step-num">02</div>
                    <strong style="color: #fff; font-size: 0.95rem; display: block; margin-bottom: 4px;">We Build Your Website</strong>
                    <span style="font-size: 0.8rem; color: var(--color-text-secondary-dark);">We design your real-estate website around your brand and properties.</span>
                </div>
                <div class="re-step-box">
                    <div class="re-step-num">03</div>
                    <strong style="color: #fff; font-size: 0.95rem; display: block; margin-bottom: 4px;">Launch &amp; Grow</strong>
                    <span style="font-size: 0.8rem; color: var(--color-text-secondary-dark);">Go live and receive your FREE 1-month social media package.</span>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- 8. LEAD FORM — MAIN CONVERSION -->
    <!-- ========================================================================= -->
    <section id="lead-form" class="re-section" style="background: #090e1a; border-top: var(--border-glass); border-bottom: var(--border-glass); scroll-margin-top: 60px;">
        <div class="container" style="max-width: 780px;">

            <?php if ($success_message): ?>
                <div style="background: rgba(16,185,129,0.15); border: 1px solid #10b981; border-radius: var(--radius-sm); padding: 1.5rem; text-align: center; margin-bottom: 1.5rem;">
                    <h3 style="color: #10b981; font-size: 1.3rem; margin-bottom: 0.35rem;">🎉 Website Plan &amp; Free Month Reserved!</h3>
                    <p style="color: #ffffff; font-size: 0.95rem; margin: 0;"><?php echo esc($success_message); ?></p>
                </div>
                <!-- Meta Pixel Lead Event Trigger ONLY on genuine submission -->
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        if (typeof fbq === 'function') {
                            fbq('track', 'Lead');
                            console.log('Meta Pixel: Lead event fired successfully for Real Estate offer.');
                        }
                    });
                </script>
            <?php endif; ?>

            <?php if (!empty($error_message)): ?>
                <div style="background: rgba(239,68,68,0.15); border: 1px solid #ef4444; border-radius: var(--radius-sm); padding: 1rem; color: #fca5a5; font-size: 0.9rem; margin-bottom: 1rem;">
                    <?php echo esc($error_message); ?>
                </div>
            <?php endif; ?>

            <div class="re-form-card">
                <div style="text-align: center; margin-bottom: 1.5rem;">
                    <div class="re-badge" style="margin-bottom: 0.5rem; background: rgba(168,85,247,0.15); color: #c084fc; border-color: rgba(168,85,247,0.35);">
                        FREE CONSULTATION + 1-MONTH BONUS
                    </div>
                    <h2 style="font-size: clamp(1.6rem, 4vw, 2.2rem); color: #fff; margin-bottom: 0.35rem;">
                        Let's Build Your Property Business Online.
                    </h2>
                    <p style="color: var(--color-text-secondary-dark); font-size: 0.95rem; margin: 0;">
                        Tell us a little about your business and we'll show you what your website could look like.
                    </p>
                </div>

                <form action="<?php echo BASE_URL; ?>realestateoffer#lead-form" method="POST" style="display: flex; flex-direction: column; gap: 14px;">
                    <?php echo csrf_field(); ?>

                    <!-- Honeypot -->
                    <div style="display: none !important; visibility: hidden !important;">
                        <input type="text" name="website_hp" tabindex="-1" autocomplete="off">
                    </div>

                    <!-- Row 1: Full Name & Business Name -->
                    <div class="grid grid-2" style="gap: 12px;">
                        <div>
                            <label style="display: block; font-size: 0.8rem; font-weight: 600; color: #f1f5f9; margin-bottom: 4px;">Full Name *</label>
                            <input type="text" name="full_name" class="re-input" required placeholder="e.g. Rajesh Sharma" value="<?php echo esc_attr($_POST['full_name'] ?? ''); ?>">
                        </div>
                        <div>
                            <label style="display: block; font-size: 0.8rem; font-weight: 600; color: #f1f5f9; margin-bottom: 4px;">Business / Developer Name *</label>
                            <input type="text" name="business_name" class="re-input" required placeholder="e.g. Prime Developers" value="<?php echo esc_attr($_POST['business_name'] ?? ''); ?>">
                        </div>
                    </div>

                    <!-- Row 2: Phone/WhatsApp & Email -->
                    <div class="grid grid-2" style="gap: 12px;">
                        <div>
                            <label style="display: block; font-size: 0.8rem; font-weight: 600; color: #f1f5f9; margin-bottom: 4px;">Phone / WhatsApp *</label>
                            <input type="tel" name="phone" class="re-input" required placeholder="e.g. +91 98765 43210" value="<?php echo esc_attr($_POST['phone'] ?? ''); ?>">
                        </div>
                        <div>
                            <label style="display: block; font-size: 0.8rem; font-weight: 600; color: #f1f5f9; margin-bottom: 4px;">Email Address</label>
                            <input type="email" name="email" class="re-input" placeholder="e.g. rajesh@primedev.com" value="<?php echo esc_attr($_POST['email'] ?? ''); ?>">
                        </div>
                    </div>

                    <!-- Row 3: Business Type & Current Online Presence -->
                    <div class="grid grid-2" style="gap: 12px;">
                        <div>
                            <label style="display: block; font-size: 0.8rem; font-weight: 600; color: #f1f5f9; margin-bottom: 4px;">Business Type *</label>
                            <select name="business_type" class="re-input" style="background: #0f172a; color: #fff;">
                                <option value="Real Estate Developer" <?php echo (($_POST['business_type'] ?? '') === 'Real Estate Developer') ? 'selected' : ''; ?>>Real Estate Developer</option>
                                <option value="Builder" <?php echo (($_POST['business_type'] ?? '') === 'Builder') ? 'selected' : ''; ?>>Builder</option>
                                <option value="Property Dealer" <?php echo (($_POST['business_type'] ?? '') === 'Property Dealer') ? 'selected' : ''; ?>>Property Dealer</option>
                                <option value="Realtor / Broker" <?php echo (($_POST['business_type'] ?? '') === 'Realtor / Broker') ? 'selected' : ''; ?>>Realtor / Broker</option>
                                <option value="Real Estate Consultant" <?php echo (($_POST['business_type'] ?? '') === 'Real Estate Consultant') ? 'selected' : ''; ?>>Real Estate Consultant</option>
                                <option value="Property Business" <?php echo (($_POST['business_type'] ?? '') === 'Property Business') ? 'selected' : ''; ?>>Property Business</option>
                            </select>
                        </div>
                        <div>
                            <label style="display: block; font-size: 0.8rem; font-weight: 600; color: #f1f5f9; margin-bottom: 4px;">Current Online Presence *</label>
                            <select name="current_presence" class="re-input" style="background: #0f172a; color: #fff;">
                                <option value="No Website" <?php echo (($_POST['current_presence'] ?? '') === 'No Website') ? 'selected' : ''; ?>>No Website</option>
                                <option value="Old/Outdated Website" <?php echo (($_POST['current_presence'] ?? '') === 'Old/Outdated Website') ? 'selected' : ''; ?>>Old/Outdated Website</option>
                                <option value="Only WhatsApp" <?php echo (($_POST['current_presence'] ?? '') === 'Only WhatsApp') ? 'selected' : ''; ?>>Only WhatsApp</option>
                                <option value="Social Media Only" <?php echo (($_POST['current_presence'] ?? '') === 'Social Media Only') ? 'selected' : ''; ?>>Social Media Only</option>
                                <option value="Have a Website But Want a Better One" <?php echo (($_POST['current_presence'] ?? '') === 'Have a Website But Want a Better One') ? 'selected' : ''; ?>>Have a Website But Want a Better One</option>
                            </select>
                        </div>
                    </div>

                    <button type="submit" class="btn-re-cta" style="width: 100%; padding: 1.15rem; font-size: 1.1rem; margin-top: 6px;">
                        CLAIM MY FREE MONTH →
                    </button>

                    <div style="text-align: center; font-size: 0.8rem; color: #94a3b8;">
                        🔒 No obligation. We'll contact you to understand your business.
                    </div>
                </form>
            </div>

        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- 9. FINAL CTA -->
    <!-- ========================================================================= -->
    <section class="re-section" style="text-align: center; padding-top: 1rem; padding-bottom: 3.5rem;">
        <div class="container" style="max-width: 720px;">
            <h2 style="font-size: clamp(1.6rem, 3.8vw, 2.3rem); margin-bottom: 0.5rem;">
                Don't Make Buyers Chase You for Property Details.
            </h2>
            <p style="font-size: 1.05rem; color: var(--color-text-secondary-dark); margin-bottom: 1.25rem;">
                Give them one professional place to explore, trust and enquire.
            </p>
            
            <div style="background: rgba(168, 85, 247, 0.1); border: 1px dashed rgba(168, 85, 247, 0.35); border-radius: var(--radius-sm); padding: 10px 16px; margin: 0 auto 1.5rem auto; max-width: 580px;">
                <div style="font-size: 0.95rem; font-weight: 800; color: #fff;">Get Your Real Estate Website + 1 MONTH FREE SOCIAL MEDIA MANAGEMENT</div>
                <div style="font-size: 0.8rem; color: #cbd5e1;"><span style="text-decoration: line-through;">₹15,000 value</span> → <strong style="color: #38bdf8;">₹0 first month</strong></div>
            </div>

            <div style="display: flex; flex-direction: column; align-items: center; gap: 8px;">
                <a href="#lead-form" class="btn-re-cta">
                    CLAIM MY FREE MONTH →
                </a>
            </div>
        </div>
    </section>

</div>

<!-- Mobile Sticky Bottom CTA Bar -->
<div class="re-mobile-sticky">
    <a href="#lead-form" class="btn-re-cta" style="width: 100%; padding: 11px; font-size: 0.95rem;">
        🔥 CLAIM 1-MONTH FREE OFFER
    </a>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
