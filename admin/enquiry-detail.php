<?php
require_once '../config.php';
if(!is_admin_logged_in()) redirect('login.php');

// Auto-add missing columns if they don't exist (fixes "Unknown column" error)
$conn->query("ALTER TABLE enquiries ADD COLUMN IF NOT EXISTS customer_id INT NULL DEFAULT NULL");
$conn->query("ALTER TABLE enquiries ADD COLUMN IF NOT EXISTS customer_email VARCHAR(100) NULL DEFAULT NULL");
$conn->query("ALTER TABLE enquiries ADD COLUMN IF NOT EXISTS admin_response TEXT NULL DEFAULT NULL");
$conn->query("ALTER TABLE enquiries ADD COLUMN IF NOT EXISTS responded_at TIMESTAMP NULL DEFAULT NULL");

$enquiry_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Get enquiry details
$enquiry_result = $conn->query("SELECT * FROM enquiries WHERE id = $enquiry_id");

if($enquiry_result->num_rows == 0) {
    redirect('enquiries.php');
}

$enquiry = $enquiry_result->fetch_assoc();

// Handle response submission
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['admin_response'])) {
    $response = sanitize_input($_POST['admin_response']);
    
    $update_query = "UPDATE enquiries SET admin_response = ?, status = 'responded', responded_at = NOW() WHERE id = ?";
    $stmt = $conn->prepare($update_query);
    $stmt->bind_param("si", $response, $enquiry_id);
    
    if($stmt->execute()) {
        $_SESSION['success'] = "Response sent successfully! Customer will see this in their enquiry.";
        redirect("enquiry-detail.php?id=$enquiry_id");
    } else {
        $_SESSION['error'] = "Error sending response";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Enquiry Details - Admin</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f6fa; }
    .admin-container { display: flex; height: 100vh; overflow: hidden; }
    .admin-sidebar { width: 250px; background: #1a1a2e; color: #fff; position: fixed; height: 100vh; overflow-y: auto; }
    .admin-header { padding: 25px 20px; background: rgba(255,107,53,0.1); border-bottom: 2px solid var(--primary-color); }
    .admin-menu { list-style: none; padding: 20px 0; }
    .admin-menu li a { display: block; padding: 15px 25px; color: #fff; text-decoration: none; transition: all 0.3s; border-left: 3px solid transparent; }
    .admin-menu li a:hover, .admin-menu li a.active { background: rgba(255,107,53,0.1); border-left-color: var(--primary-color); }
    .admin-menu li a i { margin-right: 10px; width: 20px; }
    .admin-content { flex: 1; margin-left: 250px; background: #f5f6fa; }
    .admin-topbar { background: #fff; padding: 20px 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); display: flex; justify-content: space-between; align-items: center; }
    .admin-main { padding: 30px; }
    .breadcrumb { margin-bottom: 30px; }
    .breadcrumb a { color: var(--primary-color); text-decoration: none; margin-right: 10px; }
    .breadcrumb a:hover { text-decoration: underline; }
    .detail-card { background: #fff; border-radius: 10px; padding: 30px; box-shadow: 0 2px 15px rgba(0,0,0,0.08); margin-bottom: 30px; }
    .detail-row { display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-bottom: 25px; }
    .detail-row.full { grid-template-columns: 1fr; }
    .detail-item { }
    .detail-label { font-weight: 600; color: var(--dark-color); margin-bottom: 8px; font-size: 14px; text-transform: uppercase; letter-spacing: 0.5px; }
    .detail-value { color: #555; font-size: 15px; line-height: 1.6; }
    .badge { display: inline-block; padding: 6px 14px; border-radius: 20px; font-size: 12px; font-weight: bold; }
    .badge-new { background: #fff3cd; color: #856404; }
    .badge-responded { background: #d4edda; color: #155724; }
    .badge-closed { background: #f8d7da; color: #721c24; }
    .message-box { background: #f8f9fa; border-left: 4px solid var(--primary-color); padding: 20px; border-radius: 8px; margin-bottom: 30px; }
    .message-box h4 { margin-bottom: 12px; color: var(--dark-color); }
    .message-content { color: #555; line-height: 1.8; white-space: pre-wrap; }
    .response-form textarea { width: 100%; padding: 15px; border: 2px solid #e0e0e0; border-radius: 8px; font-family: inherit; font-size: 14px; resize: vertical; min-height: 200px; }
    .response-form textarea:focus { outline: none; border-color: var(--primary-color); box-shadow: 0 0 0 3px rgba(255,107,53,0.1); }
    .response-form { margin-top: 30px; }
    .response-form label { display: block; margin-bottom: 10px; font-weight: 600; color: var(--dark-color); }
    .btn-group { display: flex; gap: 10px; }
    .btn { padding: 12px 30px; border: none; border-radius: 6px; cursor: pointer; font-weight: 600; transition: all 0.3s; }
    .btn-primary { background: var(--primary-color); color: #fff; }
    .btn-primary:hover { background: #e55a2b; }
    .btn-secondary { background: #6c757d; color: #fff; }
    .btn-secondary:hover { background: #5a6268; }
    .btn-back { color: var(--primary-color); text-decoration: none; display: inline-flex; align-items: center; gap: 8px; margin-bottom: 20px; }
    .btn-back:hover { text-decoration: underline; }
    .response-list { margin-top: 30px; }
    .response-item { background: #e7f3ff; border-left: 4px solid var(--secondary-color); padding: 15px; border-radius: 6px; margin-bottom: 15px; }
    .response-item h5 { color: var(--secondary-color); margin-bottom: 8px; }
    .response-item .time { font-size: 12px; color: #888; }
    @media (max-width: 768px) {
        .admin-sidebar { transform: translateX(-100%); }
        .admin-content { margin-left: 0; }
        .detail-row { grid-template-columns: 1fr; }
    }
    </style>
</head>
<body>
    <div class="admin-container">
        <?php include 'sidebar.php'; ?>
        <div class="admin-content">
            <div class="admin-topbar">
                <h2>Enquiry Details</h2>
                <div><span style="color: #666;">Welcome, </span><strong><?= $_SESSION['admin_username'] ?></strong></div>
            </div>
            <div class="admin-main">
                <a href="enquiries.php" class="btn-back"><i class="fas fa-arrow-left"></i> Back to Enquiries</a>
                
                <?php if(isset($_SESSION['success'])): ?>
                <div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 6px; margin-bottom: 20px; border-left: 4px solid #28a745;">
                    <?= $_SESSION['success']; unset($_SESSION['success']); ?>
                </div>
                <?php endif; ?>
                
                <div class="detail-card">
                    <h3 style="margin-bottom: 20px; color: var(--dark-color);">Customer Enquiry #<?= $enquiry['id'] ?></h3>
                    
                    <div class="detail-row">
                        <div class="detail-item">
                            <div class="detail-label">Customer Name</div>
                            <div class="detail-value"><?= htmlspecialchars($enquiry['name']) ?></div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Status</div>
                            <span class="badge badge-<?= $enquiry['status'] ?>"><?= ucfirst($enquiry['status']) ?></span>
                        </div>
                    </div>
                    
                    <div class="detail-row">
                        <div class="detail-item">
                            <div class="detail-label">Contact Type</div>
                            <div class="detail-value"><?= ucfirst($enquiry['contact_type']) ?></div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Contact</div>
                            <div class="detail-value"><?= htmlspecialchars($enquiry['contact']) ?></div>
                        </div>
                    </div>
                    
                    <div class="detail-row">
                        <div class="detail-item">
                            <div class="detail-label">Email</div>
                            <div class="detail-value"><?= htmlspecialchars($enquiry['customer_email'] ?? 'Not provided') ?></div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Submitted On</div>
                            <div class="detail-value"><?= date('d M, Y h:i A', strtotime($enquiry['created_at'])) ?></div>
                        </div>
                    </div>
                    
                    <div class="detail-row full">
                        <div class="detail-item">
                            <div class="detail-label">Enquiry Message</div>
                            <div class="message-box">
                                <div class="message-content"><?= htmlspecialchars($enquiry['message']) ?: 'No message provided' ?></div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Display previous response if exists -->
                    <?php if($enquiry['admin_response']): ?>
                    <div class="detail-row full">
                        <div class="detail-item">
                            <div class="detail-label">Your Response</div>
                            <div class="response-item">
                                <h5>Response Sent on <?= date('d M, Y h:i A', strtotime($enquiry['responded_at'])) ?></h5>
                                <div class="message-content"><?= htmlspecialchars($enquiry['admin_response']) ?></div>
                            </div>
                        </div>
                    </div>
                    <?php else: ?>
                    <!-- Response form for new enquiries -->
                    <div class="detail-row full">
                        <div class="response-form">
                            <form method="POST">
                                <label for="response">Send Response to Customer:</label>
                                <textarea id="response" name="admin_response" required placeholder="Type your response here..."></textarea>
                                <div class="btn-group" style="margin-top: 15px;">
                                    <button type="submit" class="btn btn-primary"><i class="fas fa-paper-plane"></i> Send Response</button>
                                    <a href="enquiries.php" class="btn btn-secondary" style="text-decoration: none; display: inline-flex; align-items: center; gap: 8px;">Cancel</a>
                                </div>
                            </form>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
