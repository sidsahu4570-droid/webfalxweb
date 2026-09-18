<?php
/**
 * WebFalx Admin Leads Console
 * Dynamic leads pipeline, priority edits, CSV export, notes logger, and performance counters
 */

$page_seo = [
    'title' => 'Project Leads Console | WebFalx Admin'
];

require_once __DIR__ . '/../includes/functions.php';
require_admin();

// 1. Handle CSV Export Action
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    try {
        if ($db === null) {
            throw new Exception("Database offline.");
        }
        
        $stmt = $db->query("SELECT lead_id, lead_type, full_name, phone, whatsapp, email, company_name, city, state, country, service_interested, budget, deadline, subject, message, status, priority, followup_date, created_at FROM leads ORDER BY id DESC");
        $leads = $stmt->fetchAll(PDO::FETCH_ASSOC);

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=webfalx_leads_' . date('Ymd') . '.csv');
        
        $output = fopen('php://output', 'w');
        // CSV Headers row
        fputcsv($output, ['Lead ID', 'Type', 'Full Name', 'Phone', 'WhatsApp', 'Email', 'Company', 'City', 'State', 'Country', 'Service', 'Budget', 'Timeline', 'Subject', 'Message', 'Status', 'Priority', 'Followup Date', 'Date Logged']);
        
        foreach ($leads as $row) {
            fputcsv($output, $row);
        }
        fclose($output);
        exit;
    } catch (Exception $e) {
        error_log("Failed to export leads CSV: " . $e->getMessage());
        echo 'Export failed: ' . $e->getMessage();
        exit;
    }
}

$error_message = '';
$success_message = '';

// 2. Handle Lead Status / Notes POST Update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action_type']) && $_POST['action_type'] === 'update_lead') {
    try {
        require_csrf_token();
        
        $lead_id_key = intval($_POST['id'] ?? 0);
        $status = sanitize_input($_POST['status'] ?? 'New');
        $priority = sanitize_input($_POST['priority'] ?? 'Medium');
        $assigned_staff = sanitize_input($_POST['assigned_staff'] ?? '');
        $notes = sanitize_input($_POST['notes'] ?? '');
        $followup_date = $_POST['followup_date'] ?: null;

        if ($lead_id_key > 0) {
            if ($db === null) {
                throw new Exception("Database offline.");
            }
            
            $stmt = $db->prepare("UPDATE leads SET status = :status, priority = :priority, assigned_staff = :staff, notes = :notes, followup_date = :fdate WHERE id = :id");
            $stmt->execute([
                'status' => $status,
                'priority' => $priority,
                'staff' => $assigned_staff,
                'notes' => $notes,
                'fdate' => $followup_date,
                'id' => $lead_id_key
            ]);
            
            flash_message('leads_flash', 'Lead details updated successfully.', 'success');
            header('Location: ' . BASE_URL . 'admin/manage-leads.php');
            exit;
        }
    } catch (Exception $ex) {
        $error_message = 'Failed to update lead: ' . $ex->getMessage();
    }
}

// 3. Handle Delete Lead Request
if (isset($_GET['action']) && $_GET['action'] === 'delete') {
    try {
        $id = intval($_GET['id'] ?? 0);
        if ($id > 0) {
            if ($db === null) {
                throw new Exception("Database offline.");
            }
            $stmt = $db->prepare("DELETE FROM leads WHERE id = :id");
            $stmt->execute(['id' => $id]);
            
            flash_message('leads_flash', 'Lead deleted successfully.', 'success');
            header('Location: ' . BASE_URL . 'admin/manage-leads.php');
            exit;
        }
    } catch (Exception $e) {
        $error_message = 'Failed to delete lead: ' . $e->getMessage();
    }
}

// 4. Calculate Statistics Widgets
$total_leads = 0;
$new_leads = 0;
$won_leads = 0;
$lost_leads = 0;
$pending_leads = 0;
$conversion_rate = 0;

if ($db !== null) {
    try {
        $total_leads = $db->query("SELECT COUNT(*) FROM leads")->fetchColumn();
        $new_leads = $db->query("SELECT COUNT(*) FROM leads WHERE status = 'New'")->fetchColumn();
        $won_leads = $db->query("SELECT COUNT(*) FROM leads WHERE status = 'Won'")->fetchColumn();
        $lost_leads = $db->query("SELECT COUNT(*) FROM leads WHERE status = 'Lost'")->fetchColumn();
        $pending_leads = $total_leads - $won_leads - $lost_leads;
        
        if ($total_leads > 0) {
            $conversion_rate = round(($won_leads / $total_leads) * 100, 1);
        }
    } catch (PDOException $ex) {
        error_log("Failed calculating dashboard metrics: " . $ex->getMessage());
    }
}

// 5. Fetch Filtered Leads List
$leads = [];
$search         = sanitize_input($_GET['search']    ?? '');
$status_filter  = sanitize_input($_GET['status']    ?? '');
$priority_filter= sanitize_input($_GET['priority']  ?? '');
$lead_type_filter = sanitize_input($_GET['lead_type'] ?? ''); // 'inquiry' | 'quote' | ''

if ($db !== null) {
    try {
        $query_str = "SELECT * FROM leads WHERE 1 = 1";
        $params = [];

        if (!empty($search)) {
            $query_str .= " AND (full_name LIKE :search OR email LIKE :search OR phone LIKE :search OR company_name LIKE :search OR lead_id LIKE :search)";
            $params['search'] = '%' . $search . '%';
        }

        if (!empty($status_filter)) {
            $query_str .= " AND status = :status";
            $params['status'] = $status_filter;
        }

        if (!empty($priority_filter)) {
            $query_str .= " AND priority = :priority";
            $params['priority'] = $priority_filter;
        }

        if (!empty($lead_type_filter)) {
            $query_str .= " AND lead_type = :lead_type";
            $params['lead_type'] = $lead_type_filter; // exact match: 'inquiry' or 'quote'
        }
        
        $query_str .= " ORDER BY id DESC";
        $stmt = $db->prepare($query_str);
        $stmt->execute($params);
        $leads = $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Failed searching leads log: " . $e->getMessage());
    }
}

require_once __DIR__ . '/admin_header.php';
?>

<h3 style="margin-bottom: var(--spacing-sm);">Leads Pipeline Console</h3>
<p style="margin-bottom: var(--spacing-md); color: var(--color-text-secondary-dark);">Review inbound project specifications, edit follow-up tasks, and track performance ratios.</p>

<!-- 1. Stats Counter Row -->
<div class="grid grid-4" style="margin-bottom: var(--spacing-md); gap: 10px;">
    <div class="glass-card" style="padding: 12px; text-align: center;">
        <div style="font-size: 1.75rem; font-weight: 800; color: #ffffff;"><?php echo $total_leads; ?></div>
        <div style="font-size: 0.72rem; color: var(--color-text-muted-dark); text-transform: uppercase;">Total leads</div>
    </div>
    <div class="glass-card" style="padding: 12px; text-align: center;">
        <div style="font-size: 1.75rem; font-weight: 800; color: #3b82f6;"><?php echo $new_leads; ?></div>
        <div style="font-size: 0.72rem; color: var(--color-text-muted-dark); text-transform: uppercase;">New Leads</div>
    </div>
    <div class="glass-card" style="padding: 12px; text-align: center;">
        <div style="font-size: 1.75rem; font-weight: 800; color: var(--color-success);"><?php echo $won_leads; ?></div>
        <div style="font-size: 0.72rem; color: var(--color-text-muted-dark); text-transform: uppercase;">Won Deals</div>
    </div>
    <div class="glass-card" style="padding: 12px; text-align: center;">
        <div style="font-size: 1.75rem; font-weight: 800; color: var(--color-accent);"><?php echo $conversion_rate; ?>%</div>
        <div style="font-size: 0.72rem; color: var(--color-text-muted-dark); text-transform: uppercase;">Conversion Rate</div>
    </div>
</div>

<!-- 2. Search & Export Controls bar -->
<div class="glass-card" style="padding: 1rem; margin-bottom: var(--spacing-sm);">
    <form action="" method="GET" style="display: flex; gap: var(--spacing-xs); flex-wrap: wrap; align-items: center; justify-content: space-between;">
        
        <div style="display: flex; gap: 8px; flex-wrap: wrap; flex: 1;">
            <input type="text" name="search" class="form-control" placeholder="Search by name, email, company..." value="<?php echo esc_attr($search); ?>" style="width: 260px; min-height: auto;">
            
            <select name="status" class="form-control" style="width: 140px; background: var(--color-bg-dark); cursor: pointer; min-height: auto;">
                <option value="">All Statuses</option>
                <option value="New" <?php echo $status_filter == 'New' ? 'selected' : ''; ?>>New</option>
                <option value="Contacted" <?php echo $status_filter == 'Contacted' ? 'selected' : ''; ?>>Contacted</option>
                <option value="In Discussion" <?php echo $status_filter == 'In Discussion' ? 'selected' : ''; ?>>Discussion</option>
                <option value="Quotation Sent" <?php echo $status_filter == 'Quotation Sent' ? 'selected' : ''; ?>>Quote Sent</option>
                <option value="Won" <?php echo $status_filter == 'Won' ? 'selected' : ''; ?>>Won</option>
                <option value="Lost" <?php echo $status_filter == 'Lost' ? 'selected' : ''; ?>>Lost</option>
                <option value="Spam" <?php echo $status_filter == 'Spam' ? 'selected' : ''; ?>>Spam</option>
            </select>

            <select name="priority" class="form-control" style="width: 130px; background: var(--color-bg-dark); cursor: pointer; min-height: auto;">
                <option value="">All Priorities</option>
                <option value="Low" <?php echo $priority_filter == 'Low' ? 'selected' : ''; ?>>Low</option>
                <option value="Medium" <?php echo $priority_filter == 'Medium' ? 'selected' : ''; ?>>Medium</option>
                <option value="High" <?php echo $priority_filter == 'High' ? 'selected' : ''; ?>>High</option>
            </select>

            <select name="lead_type" class="form-control" style="width: 155px; background: var(--color-bg-dark); cursor: pointer; min-height: auto;">
                <option value="">All Lead Types</option>
                <option value="inquiry" <?php echo $lead_type_filter === 'inquiry' ? 'selected' : ''; ?>>💬 General Inquiry</option>
                <option value="quote"   <?php echo $lead_type_filter === 'quote'   ? 'selected' : ''; ?>>📋 Request Estimate</option>
            </select>

            <button type="submit" class="btn btn-primary" style="padding: 0.5rem 1.25rem; font-size: 0.85rem; border-radius: var(--radius-sm); min-height: auto;">Filter</button>
        </div>

        <div>
            <a href="?export=csv" class="btn btn-secondary" style="padding: 0.5rem 1.25rem; font-size: 0.85rem; border-radius: var(--radius-sm); min-height: auto;">Export CSV</a>
        </div>
    </form>
</div>

<!-- 3. Leads Database Log Table -->
<style>
    .lead-input {
        background: #0f172a !important;
        border: 1px solid rgba(255, 255, 255, 0.2) !important;
        color: #ffffff !important;
        padding: 0.45rem 0.75rem !important;
        font-size: 0.82rem !important;
        border-radius: 6px !important;
        width: 100% !important;
        outline: none !important;
        transition: all 0.2s ease-in-out;
        box-sizing: border-box;
    }
    .lead-input::placeholder {
        color: #94a3b8 !important;
        opacity: 1 !important;
    }
    .lead-input:focus {
        border-color: #06b6d4 !important;
        box-shadow: 0 0 0 3px rgba(6, 182, 212, 0.25) !important;
        background: #1e293b !important;
    }
    select.lead-input {
        cursor: pointer;
    }
    select.lead-input option {
        background-color: #0f172a;
        color: #ffffff;
    }
    input[type="date"].lead-input::-webkit-calendar-picker-indicator {
        filter: invert(1) !important;
        cursor: pointer !important;
        opacity: 0.8;
    }
    input[type="date"].lead-input::-webkit-calendar-picker-indicator:hover {
        opacity: 1;
    }
    
    /* Sleek buttons styling */
    .btn-save-lead {
        background: linear-gradient(135deg, #2563eb 0%, #06b6d4 100%) !important;
        color: #ffffff !important;
        border: none !important;
        padding: 0.5rem 1rem !important;
        font-size: 0.8rem !important;
        font-weight: 600 !important;
        border-radius: 6px !important;
        cursor: pointer !important;
        transition: all 0.2s ease !important;
        box-shadow: 0 2px 8px rgba(37, 99, 235, 0.3) !important;
        text-align: center;
        flex: 1;
    }
    .btn-save-lead:hover {
        opacity: 0.92 !important;
        transform: translateY(-1px) !important;
        box-shadow: 0 4px 12px rgba(6, 182, 212, 0.4) !important;
    }
    
    .btn-delete-lead {
        background: rgba(239, 68, 68, 0.12) !important;
        color: #f87171 !important;
        border: 1px solid rgba(239, 68, 68, 0.35) !important;
        padding: 0.5rem 0.85rem !important;
        font-size: 0.8rem !important;
        font-weight: 600 !important;
        border-radius: 6px !important;
        text-decoration: none !important;
        transition: all 0.2s ease !important;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    .btn-delete-lead:hover {
        background: rgba(239, 68, 68, 0.25) !important;
        border-color: #ef4444 !important;
        color: #ffffff !important;
    }

    /* Table & Status Badges */
    .lead-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0 8px;
    }
    .lead-table th {
        color: #94a3b8;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        padding: 0.75rem 1rem;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }
    .lead-table td {
        vertical-align: top;
        padding: 1.1rem;
        background: rgba(15, 23, 42, 0.4);
        border-top: 1px solid rgba(255, 255, 255, 0.05);
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
    }
    .lead-table tr td:first-child {
        border-left: 1px solid rgba(255, 255, 255, 0.05);
        border-top-left-radius: 8px;
        border-bottom-left-radius: 8px;
    }
    .lead-table tr td:last-child {
        border-right: 1px solid rgba(255, 255, 255, 0.05);
        border-top-right-radius: 8px;
        border-bottom-right-radius: 8px;
    }
    .lead-table tr:hover td {
        background: rgba(15, 23, 42, 0.65);
    }

    .status-badge {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .status-new, .status-badge.status-new { background: rgba(59, 130, 246, 0.18); color: #60a5fa; border: 1px solid rgba(59, 130, 246, 0.4); }
    .status-contacted, .status-badge.status-contacted { background: rgba(168, 85, 247, 0.18); color: #c084fc; border: 1px solid rgba(168, 85, 247, 0.4); }
    .status-indiscussion, .status-badge.status-indiscussion { background: rgba(245, 158, 11, 0.18); color: #fbbf24; border: 1px solid rgba(245, 158, 11, 0.4); }
    .status-quotationsent, .status-badge.status-quotationsent { background: rgba(6, 182, 212, 0.18); color: #22d3ee; border: 1px solid rgba(6, 182, 212, 0.4); }
    .status-won, .status-badge.status-won { background: rgba(16, 185, 129, 0.22); color: #34d399; border: 1px solid rgba(16, 185, 129, 0.5); }
    .status-lost, .status-badge.status-lost { background: rgba(239, 68, 68, 0.18); color: #f87171; border: 1px solid rgba(239, 68, 68, 0.4); }
    .status-spam, .status-badge.status-spam { background: rgba(100, 116, 139, 0.2); color: #94a3b8; border: 1px solid rgba(100, 116, 139, 0.4); }
</style>

<div class="glass-card" style="padding: 1.25rem;">
    <h4 style="margin-bottom: 1.25rem; color: var(--color-accent); font-size: 1.2rem;">Inbound Lead Pipeline</h4>
    
    <div class="table-responsive" style="margin-top: 0;">
        <table class="admin-table lead-table">
            <thead>
                <tr>
                    <th style="width: 15%;">Lead ID / Date</th>
                    <th style="width: 22%;">Client Contact</th>
                    <th style="width: 33%;">Request Scope</th>
                    <th style="width: 30%;">Lead Status & Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($leads)): ?>
                    <tr>
                        <td colspan="4" style="text-align: center; color: var(--color-text-muted-dark); padding: var(--spacing-md) 0;">No leads found matching your search parameters.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($leads as $item): ?>
                        <tr>
                            <!-- Column 1: ID & Date -->
                            <td style="font-size: 0.85rem;">
                                <strong style="color: #ffffff; font-size: 0.9rem; font-family: monospace; display: block; margin-bottom: 4px;"><?php echo esc($item['lead_id']); ?></strong>
                                <span style="color: var(--color-text-muted-dark); font-size: 0.78rem; display: block; margin-bottom: 6px;"><?php echo date('M d, Y', strtotime($item['created_at'])); ?></span>
                                <span class="status-badge <?php echo 'status-' . strtolower(str_replace(' ', '', $item['status'])); ?>"><?php echo esc($item['status']); ?></span>
                            </td>

                            <!-- Column 2: Client Info -->
                            <td>
                                <strong style="color: #ffffff; font-size: 0.95rem; display: block; margin-bottom: 2px;"><?php echo esc($item['full_name']); ?></strong>
                                <div style="font-size: 0.82rem; color: var(--color-accent); margin-bottom: 2px;">
                                    <a href="mailto:<?php echo esc_attr($item['email']); ?>" style="color: var(--color-accent); text-decoration: none;"><?php echo esc($item['email']); ?></a>
                                </div>
                                <?php
                                    $clean_lead_wa = preg_replace('/[^0-9]/', '', $item['phone']);
                                ?>
                                <div style="font-size: 0.8rem; color: var(--color-text-secondary-dark); margin-bottom: 2px; display: flex; align-items: center; gap: 6px; flex-wrap: wrap;">
                                    <span>Tel: <strong style="color: #ffffff;"><?php echo esc($item['phone']); ?></strong></span>
                                    <?php if (!empty($clean_lead_wa)): ?>
                                        <a href="https://wa.me/<?php echo $clean_lead_wa; ?>" target="_blank" title="Chat on WhatsApp" style="color: #10b981; font-weight: 700; text-decoration: none; font-size: 0.72rem; background: rgba(16,185,129,0.15); border: 1px solid rgba(16,185,129,0.3); padding: 1px 6px; border-radius: 4px; display: inline-flex; align-items: center; gap: 3px;">💬 WhatsApp</a>
                                    <?php endif; ?>
                                </div>
                                <?php if (!empty($item['company_name'])): ?>
                                    <div style="font-size: 0.78rem; color: #a78bfa; font-weight: 600; margin-top: 4px;">Company: <?php echo esc($item['company_name']); ?></div>
                                <?php endif; ?>
                            </td>

                            <!-- Column 3: Request Scope -->
                            <td style="font-size: 0.85rem;">
                                <?php
                                    $raw_type = strtolower(trim($item['lead_type'] ?? 'inquiry'));
                                    if ($raw_type === 'quote') {
                                        $type_label = 'Request Estimate';
                                        $type_bg    = 'rgba(124,58,237,0.18)';
                                        $type_border = 'rgba(124,58,237,0.5)';
                                        $type_color = '#a78bfa';
                                        $type_icon  = '📋';
                                    } else {
                                        $type_label = 'General Inquiry';
                                        $type_bg    = 'rgba(6,182,212,0.12)';
                                        $type_border = 'rgba(6,182,212,0.4)';
                                        $type_color = '#22d3ee';
                                        $type_icon  = '💬';
                                    }
                                ?>
                                <span style="display: inline-block; background: <?php echo $type_bg; ?>; border: 1px solid <?php echo $type_border; ?>; color: <?php echo $type_color; ?>; font-size: 0.7rem; font-weight: 700; letter-spacing: 0.4px; text-transform: uppercase; padding: 3px 10px; border-radius: 20px; margin-bottom: 8px;">
                                    <?php echo $type_icon; ?> <?php echo $type_label; ?>
                                </span>
                                <div style="font-weight: 600; color: #ffffff; margin-bottom: 4px;">Service: <?php echo esc($item['service_interested'] ?: 'General Inquiry'); ?></div>
                                <div style="font-size: 0.78rem; color: var(--color-text-muted-dark); margin-bottom: 6px;">
                                    Budget: <span style="color: #ffffff;"><?php echo esc($item['budget'] ?: 'Not specified'); ?></span> | Deadline: <span style="color: #ffffff;"><?php echo esc($item['deadline'] ?: 'N/A'); ?></span>
                                </div>
                                <p style="font-size: 0.82rem; line-height: 1.45; color: var(--color-text-secondary-dark); background: rgba(0,0,0,0.2); padding: 8px 10px; border-radius: 4px; border: 1px solid rgba(255,255,255,0.05);"><?php echo nl2br(esc($item['message'])); ?></p>
                                
                                <?php if (!empty($item['file_path'])): ?>
                                    <div style="margin-top: 8px;">
                                        <a href="<?php echo BASE_URL . $item['file_path']; ?>" target="_blank" style="color: var(--color-accent); font-weight: 700; font-size: 0.78rem; display: inline-flex; align-items: center; gap: 4px;">📎 Download Attachment</a>
                                    </div>
                                <?php endif; ?>
                            </td>

                            <!-- Column 4: Form & Actions -->
                            <td>
                                <form action="" method="POST" style="display: flex; flex-direction: column; gap: 8px;">
                                    <input type="hidden" name="csrf_token" value="<?php echo esc_attr(get_csrf_token()); ?>">
                                    <input type="hidden" name="action_type" value="update_lead">
                                    <input type="hidden" name="id" value="<?php echo $item['id']; ?>">
                                    
                                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 6px;">
                                        <div>
                                            <label style="font-size: 0.7rem; text-transform: uppercase; color: #94a3b8; display: block; margin-bottom: 3px; font-weight: 600;">Status</label>
                                            <select name="status" class="lead-input">
                                                <option value="New" <?php echo $item['status'] == 'New' ? 'selected' : ''; ?>>New</option>
                                                <option value="Contacted" <?php echo $item['status'] == 'Contacted' ? 'selected' : ''; ?>>Contacted</option>
                                                <option value="In Discussion" <?php echo $item['status'] == 'In Discussion' ? 'selected' : ''; ?>>Discussion</option>
                                                <option value="Quotation Sent" <?php echo $item['status'] == 'Quotation Sent' ? 'selected' : ''; ?>>Quote Sent</option>
                                                <option value="Won" <?php echo $item['status'] == 'Won' ? 'selected' : ''; ?>>Won</option>
                                                <option value="Lost" <?php echo $item['status'] == 'Lost' ? 'selected' : ''; ?>>Lost</option>
                                                <option value="Spam" <?php echo $item['status'] == 'Spam' ? 'selected' : ''; ?>>Spam</option>
                                            </select>
                                        </div>

                                        <div>
                                            <label style="font-size: 0.7rem; text-transform: uppercase; color: #94a3b8; display: block; margin-bottom: 3px; font-weight: 600;">Priority</label>
                                            <select name="priority" class="lead-input">
                                                <option value="Low" <?php echo $item['priority'] == 'Low' ? 'selected' : ''; ?>>Low</option>
                                                <option value="Medium" <?php echo $item['priority'] == 'Medium' ? 'selected' : ''; ?>>Medium</option>
                                                <option value="High" <?php echo $item['priority'] == 'High' ? 'selected' : ''; ?>>High</option>
                                            </select>
                                        </div>
                                    </div>
                                    
                                    <div>
                                        <label style="font-size: 0.7rem; text-transform: uppercase; color: #94a3b8; display: block; margin-bottom: 3px; font-weight: 600;">Assign Staff</label>
                                        <input type="text" name="assigned_staff" class="lead-input" placeholder="Assign staff..." value="<?php echo esc_attr($item['assigned_staff']); ?>">
                                    </div>

                                    <div>
                                        <label style="font-size: 0.7rem; text-transform: uppercase; color: #94a3b8; display: block; margin-bottom: 3px; font-weight: 600;">Follow-up Date</label>
                                        <input type="date" name="followup_date" class="lead-input" value="<?php echo esc_attr($item['followup_date']); ?>">
                                    </div>
                                    
                                    <div>
                                        <label style="font-size: 0.7rem; text-transform: uppercase; color: #94a3b8; display: block; margin-bottom: 3px; font-weight: 600;">Internal Notes</label>
                                        <textarea name="notes" class="lead-input" placeholder="Enter notes..." rows="2" style="resize: vertical;"><?php echo esc($item['notes']); ?></textarea>
                                    </div>
                                    
                                    <div style="display: flex; gap: 8px; align-items: center; margin-top: 4px;">
                                        <button type="submit" class="btn-save-lead">Save Changes</button>
                                        <a href="?action=delete&id=<?php echo $item['id']; ?>" class="btn-delete-lead" onclick="return confirm('Are you sure you want to delete this lead?');">Delete</a>
                                    </div>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/admin_footer.php'; ?>
