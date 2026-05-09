<?php
require_once '../config.php';
if (!is_logged_in()) redirect('../customer-login.php');

// Auto-add missing columns
$conn->query("ALTER TABLE enquiries ADD COLUMN IF NOT EXISTS customer_id INT NULL DEFAULT NULL");
$conn->query("ALTER TABLE enquiries ADD COLUMN IF NOT EXISTS customer_email VARCHAR(100) NULL DEFAULT NULL");
$conn->query("ALTER TABLE enquiries ADD COLUMN IF NOT EXISTS admin_response TEXT NULL DEFAULT NULL");
$conn->query("ALTER TABLE enquiries ADD COLUMN IF NOT EXISTS responded_at TIMESTAMP NULL DEFAULT NULL");

$customer_id   = $_SESSION['customer_id'];
$customer_name = $_SESSION['customer_name'] ?? 'Customer';

// Flash messages
$success = $_SESSION['success'] ?? null; unset($_SESSION['success']);
$error   = $_SESSION['error']   ?? null; unset($_SESSION['error']);

// Fetch enquiries by customer_id (primary) OR name (legacy fallback)
$stmt = $conn->prepare(
    "SELECT * FROM enquiries
     WHERE customer_id = ? OR (customer_id IS NULL AND name = ?)
     ORDER BY created_at DESC"
);
$stmt->bind_param("is", $customer_id, $customer_name);
$stmt->execute();
$enquiries = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Enquiries - JourneyMitra</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    .customer-container { display:flex; min-height:calc(100vh - 160px); background:#f5f6fa; }
    .customer-sidebar { width:260px; background:#fff; box-shadow:2px 0 10px rgba(0,0,0,0.06); flex-shrink:0; }
    .customer-profile { text-align:center; padding:28px 20px 22px; border-bottom:1px solid #eee; }
    .profile-avatar { width:72px; height:72px; background:var(--primary-color); border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto 12px; color:#fff; font-size:28px; font-weight:700; }
    .customer-menu { list-style:none; padding:16px 0; }
    .customer-menu li a { display:flex; align-items:center; gap:10px; padding:13px 24px; color:#444; text-decoration:none; transition:all .25s; border-left:3px solid transparent; font-size:15px; }
    .customer-menu li a:hover, .customer-menu li a.active { background:#fff8f4; color:var(--primary-color); border-left-color:var(--primary-color); font-weight:600; }
    .customer-main { flex:1; padding:32px 36px; }

    .page-title { margin-bottom:28px; }
    .page-title h1 { font-size:26px; color:#1a1a2e; margin-bottom:4px; }
    .page-title p  { color:#888; font-size:14px; }

    .alert { padding:14px 18px; border-radius:8px; margin-bottom:22px; display:flex; align-items:center; gap:10px; font-size:14px; }
    .alert-success { background:#d4edda; color:#155724; }
    .alert-error   { background:#f8d7da; color:#721c24; }

    /* Enquiry cards */
    .enq-card { background:#fff; border-radius:14px; padding:26px; box-shadow:0 2px 14px rgba(0,0,0,0.07); margin-bottom:20px; border-left:5px solid var(--primary-color); transition:box-shadow .2s; }
    .enq-card:hover { box-shadow:0 4px 24px rgba(0,0,0,0.12); }
    .enq-top { display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:18px; gap:12px; flex-wrap:wrap; }
    .enq-id { font-size:13px; color:#aaa; margin-bottom:4px; }
    .enq-date { font-size:13px; color:#aaa; }
    .badge { padding:6px 14px; border-radius:20px; font-size:12px; font-weight:700; }
    .badge-new       { background:#fff3cd; color:#856404; }
    .badge-responded { background:#d4edda; color:#155724; }
    .badge-closed    { background:#f8d7da; color:#721c24; }

    .msg-box { background:#f8f9fa; border-left:4px solid #ccc; padding:14px 16px; border-radius:8px; margin-bottom:14px; }
    .msg-box .label { font-size:11px; font-weight:700; text-transform:uppercase; color:#999; letter-spacing:.5px; margin-bottom:6px; }
    .msg-box .text  { color:#444; font-size:14px; line-height:1.75; white-space:pre-wrap; }

    .resp-box { background:#eaf4ff; border-left:4px solid #3498db; padding:14px 16px; border-radius:8px; margin-bottom:14px; }
    .resp-box .label { font-size:11px; font-weight:700; text-transform:uppercase; color:#3498db; letter-spacing:.5px; margin-bottom:6px; }
    .resp-box .text  { color:#1a1a2e; font-size:14px; line-height:1.75; white-space:pre-wrap; }
    .resp-time { font-size:12px; color:#888; margin-top:6px; }

    .waiting { background:#fff8e1; border-left:4px solid #ffc107; padding:12px 16px; border-radius:8px; color:#856404; font-size:14px; }

    .empty-box { text-align:center; padding:60px 20px; background:#fff; border-radius:14px; }
    </style>
</head>
<body>
<?php include '../includes/header.php'; ?>

<div class="customer-container">
 <!-- Mobile sidebar toggle -->
        <div class="customer-topbar-mobile">
            <span class="page-label"><i class="fas fa-map-marked-alt" style="color:var(--primary-color);"></i> My Enquiries</span>
            <button class="sidebar-toggle-btn" onclick="openSidebar()">
                <i class="fas fa-bars"></i>
            </button>
        </div><?php ?>

    <?php include 'sidebar.php'; ?>
    <main class="customer-main">
        <div class="page-title">
            <h1><i class="fas fa-comments" style="color:var(--primary-color);"></i> My Enquiries</h1>
            <p>Track all your enquiries and admin responses here</p>
        </div>
        <?php if ($success): ?>
        <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= htmlspecialchars($success) ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
        <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <?php if ($enquiries->num_rows > 0): ?>
            <?php while ($enq = $enquiries->fetch_assoc()): ?>
            <div class="enq-card">
                <div class="enq-top">
                    <div>
                        <div class="enq-id">Enquiry #<?= $enq['id'] ?></div>
                        <div class="enq-date"><i class="fas fa-clock"></i> <?= date('d M, Y — h:i A', strtotime($enq['created_at'])) ?></div>
                    </div>
                    <span class="badge badge-<?= $enq['status'] ?>">
                        <?php if ($enq['status'] === 'new'): ?>
                            <i class="fas fa-hourglass-half"></i> Pending
                        <?php elseif ($enq['status'] === 'responded'): ?>
                            <i class="fas fa-check-circle"></i> Responded
                        <?php else: ?>
                            <i class="fas fa-times-circle"></i> Closed
                        <?php endif; ?>
                    </span>
                </div>

                <!-- Contact info -->
                <div style="font-size:13px;color:#888;margin-bottom:14px;">
                    <i class="fas fa-<?= $enq['contact_type'] === 'email' ? 'envelope' : 'phone' ?>"></i>
                    <?= htmlspecialchars($enq['contact']) ?>
                </div>

                <!-- Your message -->
                <div class="msg-box">
                    <div class="label"><i class="fas fa-comment-alt"></i> Your Message</div>
                    <div class="text"><?= htmlspecialchars($enq['message'] ?: 'No message provided') ?></div>
                </div>

                <!-- Admin response -->
                <?php if (!empty($enq['admin_response'])): ?>
                <div class="resp-box">
                    <div class="label"><i class="fas fa-reply"></i> Admin Response</div>
                    <div class="text"><?= htmlspecialchars($enq['admin_response']) ?></div>
                    <?php if ($enq['responded_at']): ?>
                    <div class="resp-time"><i class="fas fa-clock"></i> Responded on <?= date('d M, Y h:i A', strtotime($enq['responded_at'])) ?></div>
                    <?php endif; ?>
                </div>
                <?php else: ?>
                <div class="waiting">
                    <i class="fas fa-hourglass-half"></i> Awaiting admin response — our team will reply within 24 hours.
                </div>
                <?php endif; ?>
            </div>
            <?php endwhile; ?>
        <?php else: ?>
        <div class="empty-box">
            <i class="fas fa-inbox" style="font-size:56px;color:#ddd;display:block;margin-bottom:16px;"></i>
            <h3 style="color:#555;">No Enquiries Yet</h3>
            <p style="color:#999;margin-top:8px;">Submit an enquiry from our homepage and track responses here.</p>
            <a href="../index.php#enquiry" class="btn btn-primary" style="margin-top:20px;display:inline-block;">
                <i class="fas fa-paper-plane"></i> Send Enquiry
            </a>
        </div>
        <?php endif; ?>
    </main>
</div>

<?php include '../includes/footer.php'; ?>
<script src="../js/main.js"></script>

<script>
function openSidebar() {
    document.getElementById('customerSidebar').classList.add('active');
    document.getElementById('sidebarOverlay').classList.add('active');
    document.body.style.overflow = 'hidden';
}
function closeSidebar() {
    document.getElementById('customerSidebar').classList.remove('active');
    document.getElementById('sidebarOverlay').classList.remove('active');
    document.body.style.overflow = '';
}
</script>
</body>
</html>
