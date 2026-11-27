<?php
/**
 * WebFalx Public User Data Deletion Instructions Page
 * Accessible publicly at /data-deletion without authentication.
 */

require_once __DIR__ . '/includes/functions.php';

$deletion_email = 'webfalxx@gmail.com';
$mailto_subject = 'Data Deletion Request - WebFalx Automation';
$mailto_body = "Hello WebFalx Team,\n\nI am requesting the deletion of my personal data collected through WebFalx Automation and its WhatsApp integration.\n\nRegistered Phone Number (with country code): \nFull Name (optional): \nAdditional Details (optional): \n\nPlease verify and process this data deletion request.\n\nThank you.";
$mailto_href = 'mailto:' . $deletion_email
    . '?subject=' . rawurlencode($mailto_subject)
    . '&body=' . rawurlencode($mailto_body);

$page_seo = [
    'title' => 'Data Deletion Instructions | WebFalx',
    'description' => 'Instructions on how users can request deletion of personal data collected through WebFalx Automation and its WhatsApp integration.',
    'keywords' => 'WebFalx data deletion, WebFalx Automation, WhatsApp integration data deletion, user privacy, data removal request',
    'canonical' => BASE_URL . 'data-deletion'
];

require_once __DIR__ . '/includes/header.php';
?>

<!-- 1. Hero Section -->
<section class="section" style="padding: var(--spacing-xl) 0 var(--spacing-md) 0; overflow: hidden; background: linear-gradient(180deg, #090e1a 0%, var(--color-bg-dark) 100%); position: relative;">
    <div class="abstract-glow-shape" style="top: 10%; left: 5%; width: 260px; height: 260px; background: var(--color-accent);"></div>
    <div class="abstract-glow-shape" style="bottom: 5%; right: 5%; width: 300px; height: 300px; background: var(--color-secondary);"></div>

    <div class="container reveal" style="position: relative; z-index: 2;">
        <div style="max-width: 820px; margin: 0 auto; text-align: center;">
            <span class="hero-badge">USER PRIVACY &bull; DATA DELETION</span>
            <h1 class="gradient-text" style="font-size: clamp(2.2rem, 4.5vw, 3.4rem); line-height: 1.15; margin-top: 0.35rem; margin-bottom: var(--spacing-sm);">
                Data Deletion Instructions
            </h1>
            <p style="font-size: 1.1rem; color: var(--color-text-secondary-dark); line-height: 1.65; max-width: 720px; margin: 0 auto;">
                Learn how to request the deletion of your personal data collected through <strong style="color: #ffffff;">WebFalx Automation</strong> and its <strong style="color: #ffffff;">WhatsApp integration</strong>.
            </p>
        </div>
    </div>
</section>

<!-- 2. Scope & Request Method Overview -->
<section class="section" style="padding: var(--spacing-md) 0; border-top: var(--border-glass);">
    <div class="container reveal">
        <div class="grid grid-2" style="gap: var(--spacing-md); align-items: stretch;">

            <!-- Scope Card -->
            <div class="glass-card glow-card" style="padding: 2rem; display: flex; flex-direction: column; justify-content: space-between;">
                <div>
                    <span style="font-family: var(--font-heading); font-size: 0.75rem; font-weight: 800; color: var(--color-accent); letter-spacing: 1.5px; text-transform: uppercase; display: block; margin-bottom: 0.5rem;">
                        SCOPE OF THIS POLICY
                    </span>
                    <h2 style="font-size: 1.65rem; color: #ffffff; margin-bottom: 0.85rem;">
                        WebFalx Automation &amp; WhatsApp Integration
                    </h2>
                    <p style="color: var(--color-text-secondary-dark); font-size: 0.95rem; line-height: 1.65; margin-bottom: 1rem;">
                        If you have interacted with a workflow, inquiry channel, or automated messaging experience powered by <strong style="color: #ffffff;">WebFalx Automation</strong> and its <strong style="color: #ffffff;">WhatsApp integration</strong>, you may request the deletion of personal data associated with your phone number.
                    </p>
                    <ul style="list-style: none; display: flex; flex-direction: column; gap: 0.65rem; font-size: 0.92rem; color: var(--color-text-secondary-dark);">
                        <li style="display: flex; align-items: flex-start; gap: 10px;">
                            <span style="color: var(--color-accent); font-weight: 700;">&#10003;</span>
                            <span>Your registered WhatsApp / contact phone number and profile name</span>
                        </li>
                        <li style="display: flex; align-items: flex-start; gap: 10px;">
                            <span style="color: var(--color-accent); font-weight: 700;">&#10003;</span>
                            <span>Conversation logs and inquiry details submitted via the integration</span>
                        </li>
                        <li style="display: flex; align-items: flex-start; gap: 10px;">
                            <span style="color: var(--color-accent); font-weight: 700;">&#10003;</span>
                            <span>Associated automation and contact metadata stored in our systems</span>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Official Contact Method Card -->
            <div class="glass-card glow-card" style="padding: 2rem; border-color: rgba(6, 182, 212, 0.3); display: flex; flex-direction: column; justify-content: space-between;">
                <div>
                    <span style="font-family: var(--font-heading); font-size: 0.75rem; font-weight: 800; color: var(--color-secondary); letter-spacing: 1.5px; text-transform: uppercase; display: block; margin-bottom: 0.5rem;">
                        OFFICIAL SUBMISSION CHANNEL
                    </span>
                    <h2 style="font-size: 1.65rem; color: #ffffff; margin-bottom: 0.85rem;">
                        Submit a Deletion Request via Email
                    </h2>
                    <p style="color: var(--color-text-secondary-dark); font-size: 0.95rem; line-height: 1.65; margin-bottom: 1.25rem;">
                        To request deletion of your personal data, please send an email to the official WebFalx privacy and support contact address:
                    </p>

                    <div style="background: rgba(15, 23, 42, 0.75); border: 1px solid rgba(6, 182, 212, 0.3); border-radius: var(--radius-sm); padding: 1rem 1.25rem; margin-bottom: 1.25rem;">
                        <span style="display: block; font-size: 0.72rem; text-transform: uppercase; letter-spacing: 1px; color: var(--color-text-muted-dark); margin-bottom: 4px;">Official Contact Email</span>
                        <a href="mailto:<?php echo esc_attr($deletion_email); ?>" style="font-family: var(--font-heading); font-size: 1.2rem; font-weight: 700; color: var(--color-accent); word-break: break-all;">
                            <?php echo esc($deletion_email); ?>
                        </a>
                    </div>
                </div>

                <div style="display: flex; flex-wrap: wrap; gap: 0.75rem;">
                    <a href="<?php echo esc_attr($mailto_href); ?>" class="btn btn-primary" style="flex: 1; min-width: 210px;">
                        Email Deletion Request
                    </a>
                    <a href="<?php echo BASE_URL; ?>contact.php" class="btn btn-secondary">
                        General Contact
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- 3. Step-by-Step Deletion Instructions -->
<section class="section" style="padding: var(--spacing-md) 0; background: #090e1a; border-top: var(--border-glass); border-bottom: var(--border-glass);">
    <div class="container reveal">
        <div style="text-align: center; max-width: 720px; margin: 0 auto var(--spacing-md) auto;">
            <span style="font-family: var(--font-heading); font-size: 0.8rem; font-weight: 700; color: var(--color-accent); letter-spacing: 2px; text-transform: uppercase;">STEP-BY-STEP GUIDE</span>
            <h2 style="color: #ffffff; margin-top: 0.4rem;">How to Request Data Deletion</h2>
            <p style="color: var(--color-text-secondary-dark); font-size: 0.95rem; margin-top: 0.5rem;">
                Follow the steps below so our team can accurately locate, verify, and process your request.
            </p>
        </div>

        <div class="grid grid-3" style="gap: var(--spacing-sm);">
            <div class="glass-card" style="padding: 1.75rem;">
                <div style="font-family: var(--font-heading); font-size: 1.6rem; font-weight: 800; color: var(--color-accent); margin-bottom: 0.5rem;">01</div>
                <h3 style="font-size: 1.2rem; color: #ffffff; margin-bottom: 0.6rem;">Send an Email to WebFalx</h3>
                <p style="font-size: 0.9rem; color: var(--color-text-secondary-dark); line-height: 1.6;">
                    Compose a new email addressed to <a href="mailto:<?php echo esc_attr($deletion_email); ?>" style="color: var(--color-accent); font-weight: 600;"><?php echo esc($deletion_email); ?></a> with a clear subject line such as <em>"Data Deletion Request &ndash; WebFalx Automation"</em>.
                </p>
            </div>

            <div class="glass-card" style="padding: 1.75rem;">
                <div style="font-family: var(--font-heading); font-size: 1.6rem; font-weight: 800; color: var(--color-secondary); margin-bottom: 0.5rem;">02</div>
                <h3 style="font-size: 1.2rem; color: #ffffff; margin-bottom: 0.6rem;">Include Required Details</h3>
                <p style="font-size: 0.9rem; color: var(--color-text-secondary-dark); line-height: 1.6;">
                    In the body of your email, clearly include your <strong style="color: #ffffff;">registered phone number</strong> (with country code) and your explicit <strong style="color: #ffffff;">request for data deletion</strong> related to WebFalx Automation and its WhatsApp integration.
                </p>
            </div>

            <div class="glass-card" style="padding: 1.75rem;">
                <div style="font-family: var(--font-heading); font-size: 1.6rem; font-weight: 800; color: #38bdf8; margin-bottom: 0.5rem;">03</div>
                <h3 style="font-size: 1.2rem; color: #ffffff; margin-bottom: 0.6rem;">Verification &amp; Processing</h3>
                <p style="font-size: 0.9rem; color: var(--color-text-secondary-dark); line-height: 1.6;">
                    Our team will review and verify your request to confirm ownership of the registered phone number before taking action. Once verified, eligible personal data is removed subject to applicable legal retention obligations.
                </p>
            </div>
        </div>

        <!-- Recommended Email Template -->
        <div class="glass-card" style="margin-top: var(--spacing-md); padding: 1.75rem; border-color: rgba(124, 58, 237, 0.25);">
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; margin-bottom: 1rem;">
                <div>
                    <span style="font-size: 0.72rem; font-weight: 800; color: var(--color-secondary); letter-spacing: 1.2px; text-transform: uppercase;">EMAIL TEMPLATE</span>
                    <h3 style="font-size: 1.2rem; color: #ffffff; margin-top: 0.2rem;">Suggested Deletion Request Format</h3>
                </div>
                <a href="<?php echo esc_attr($mailto_href); ?>" class="btn btn-secondary" style="padding: 0.55rem 1.25rem; font-size: 0.85rem;">
                    Open in Email App &rarr;
                </a>
            </div>
            <div style="background: rgba(15, 23, 42, 0.85); border: var(--border-glass); border-radius: var(--radius-sm); padding: 1.25rem; font-size: 0.9rem; color: #cbd5e1; line-height: 1.7;">
                <div><strong style="color: #ffffff;">To:</strong> <?php echo esc($deletion_email); ?></div>
                <div><strong style="color: #ffffff;">Subject:</strong> Data Deletion Request - WebFalx Automation</div>
                <div style="margin-top: 0.75rem;">
                    Hello WebFalx Team,<br><br>
                    I am requesting the deletion of my personal data collected through WebFalx Automation and its WhatsApp integration.<br><br>
                    <strong>Registered Phone Number (with country code):</strong> +[Country Code] [Phone Number]<br>
                    <strong>Full Name (optional):</strong> [Your Name]<br>
                    <strong>Request:</strong> Please delete my personal data associated with this phone number.<br><br>
                    Thank you.
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 4. Verification, Processing & Legal Retention Notices -->
<section class="section" style="padding: var(--spacing-md) 0;">
    <div class="container reveal">
        <div class="grid grid-2" style="gap: var(--spacing-md); align-items: start;">

            <div class="glass-card" style="padding: 1.75rem;">
                <span style="font-size: 0.75rem; font-weight: 800; color: var(--color-accent); letter-spacing: 1.2px; text-transform: uppercase; display: block; margin-bottom: 0.4rem;">
                    VERIFICATION PROCESS
                </span>
                <h3 style="font-size: 1.3rem; color: #ffffff; margin-bottom: 0.75rem;">Request Verification &amp; Review</h3>
                <p style="font-size: 0.92rem; color: var(--color-text-secondary-dark); line-height: 1.65; margin-bottom: 0.75rem;">
                    To protect user privacy and prevent unauthorized removal of data, all deletion requests are verified before any data is deleted. We may contact you via your email or registered phone number to confirm that you are the authorized owner of the number in our records.
                </p>
                <p style="font-size: 0.92rem; color: var(--color-text-secondary-dark); line-height: 1.65;">
                    Deletion is <strong style="color: #ffffff;">not automatic or immediate</strong>. Requests are handled manually following verification, and we will follow up via email once your request has been reviewed and processed.
                </p>
            </div>

            <div class="glass-card" style="padding: 1.75rem;">
                <span style="font-size: 0.75rem; font-weight: 800; color: var(--color-secondary); letter-spacing: 1.2px; text-transform: uppercase; display: block; margin-bottom: 0.4rem;">
                    RETENTION EXCEPTIONS
                </span>
                <h3 style="font-size: 1.3rem; color: #ffffff; margin-bottom: 0.75rem;">Legal &amp; Compliance Retention</h3>
                <p style="font-size: 0.92rem; color: var(--color-text-secondary-dark); line-height: 1.65; margin-bottom: 0.75rem;">
                    Where applicable legal, regulatory, accounting, fraud-prevention, or security retention requirements apply, WebFalx may be required to retain specific records for the period mandated by law rather than deleting them immediately.
                </p>
                <p style="font-size: 0.92rem; color: var(--color-text-secondary-dark); line-height: 1.65;">
                    If any portion of your data cannot be deleted due to an active legal retention obligation, we will restrict its use to compliance purposes and inform you accordingly.
                </p>
            </div>

        </div>
    </div>
</section>

<!-- 5. Frequently Asked Questions -->
<section class="section" style="padding: var(--spacing-md) 0 var(--spacing-lg) 0; background: #090e1a; border-top: var(--border-glass);">
    <div class="container reveal">
        <div style="text-align: center; max-width: 700px; margin: 0 auto var(--spacing-md) auto;">
            <span style="font-family: var(--font-heading); font-size: 0.8rem; font-weight: 700; color: var(--color-accent); letter-spacing: 2px; text-transform: uppercase;">FREQUENTLY ASKED QUESTIONS</span>
            <h2 style="color: #ffffff; margin-top: 0.4rem;">Data Deletion Questions</h2>
        </div>

        <div class="faq-accordion">
            <div class="glass-card faq-card" style="border-radius: var(--radius-sm);">
                <div class="faq-header">
                    <h4>What information must I provide in my deletion request?</h4>
                    <div class="faq-icon">+</div>
                </div>
                <div class="faq-body">
                    <div class="faq-content">
                        <p>Please send your email to <a href="mailto:<?php echo esc_attr($deletion_email); ?>" style="color: var(--color-accent);"><?php echo esc($deletion_email); ?></a> and include your registered phone number (with country code) along with a clear statement requesting the deletion of your personal data from WebFalx Automation and its WhatsApp integration.</p>
                    </div>
                </div>
            </div>

            <div class="glass-card faq-card" style="border-radius: var(--radius-sm);">
                <div class="faq-header">
                    <h4>Is my data deleted automatically or immediately when I email?</h4>
                    <div class="faq-icon">+</div>
                </div>
                <div class="faq-body">
                    <div class="faq-content">
                        <p>No. Deletion is not automatic or immediate. Each request goes through identity and ownership verification before any records are deleted, and applicable legal retention requirements may apply.</p>
                    </div>
                </div>
            </div>

            <div class="glass-card faq-card" style="border-radius: var(--radius-sm);">
                <div class="faq-header">
                    <h4>Why does WebFalx verify requests before deleting data?</h4>
                    <div class="faq-icon">+</div>
                </div>
                <div class="faq-body">
                    <div class="faq-content">
                        <p>Verification ensures that deletion requests come from the rightful owner of the registered phone number and prevents unauthorized parties from altering or erasing someone else's data.</p>
                    </div>
                </div>
            </div>

            <div class="glass-card faq-card" style="border-radius: var(--radius-sm);">
                <div class="faq-header">
                    <h4>What happens if legal retention requirements apply to my records?</h4>
                    <div class="faq-icon">+</div>
                </div>
                <div class="faq-body">
                    <div class="faq-content">
                        <p>Any personal data not subject to legal retention requirements will be deleted after verification. If specific records must be retained under applicable law or regulatory obligations, those records are retained only as required and will not be used for marketing or general automation.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
