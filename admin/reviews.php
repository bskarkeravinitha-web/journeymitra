<?php
require_once '../config.php';
if(!is_admin_logged_in()) redirect('login.php');

// ── Handle customer review actions ────────────────────────────────────────
if(isset($_GET['action']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $action = $_GET['action'];
    if($action=='approve') $conn->query("UPDATE reviews SET status='approved' WHERE id=$id");
    elseif($action=='reject') $conn->query("UPDATE reviews SET status='rejected' WHERE id=$id");
    elseif($action=='delete') $conn->query("DELETE FROM reviews WHERE id=$id");
    $_SESSION['success'] = 'Review updated.';
    redirect('reviews.php');
}

// Fetch customer reviews
$cust_reviews = $conn->query("SELECT r.*, p.package_name FROM reviews r
                               LEFT JOIN packages p ON r.package_id = p.id
                               ORDER BY r.created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reviews — JourneyMitra Admin</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    * { margin:0; padding:0; box-sizing:border-box; }
    .admin-container { display:flex; height:100vh; overflow:hidden; }
    .admin-sidebar { width:250px; background:#1a1a2e; color:#fff; min-height:100vh; flex-shrink:0; position:sticky; top:0; height:100vh; overflow-y:auto; }
    .admin-header { padding:25px 20px; background:rgba(255,107,53,.1); border-bottom:2px solid var(--primary-color); }
    .admin-header h3 { color:#fff; font-size:18px; }
    .admin-menu { list-style:none; padding:20px 0; }
    .admin-menu li a { display:block; padding:15px 25px; color:#fff; text-decoration:none; transition:all .3s; border-left:3px solid transparent; }
    .admin-menu li a:hover,.admin-menu li a.active { background:rgba(255,107,53,.1); border-left-color:var(--primary-color); color:#ff6b35; }
    .admin-menu li a i { margin-right:10px; width:20px; }
    .admin-content { flex:1; background:#f5f6fa; overflow-y:auto; height:100vh; }
    .admin-topbar { background:#fff; padding:20px 30px; box-shadow:0 2px 10px rgba(0,0,0,.1); display:flex; justify-content:space-between; align-items:center; }
    .admin-main { padding:30px; }
    .data-table { background:#fff; border-radius:12px; overflow:hidden; box-shadow:0 2px 14px rgba(0,0,0,.07); }
    .table-header { background:#1a1a2e; color:#fff; padding:18px 22px; font-size:16px; font-weight:600; display:flex; align-items:center; gap:10px; }
    .table-header i { color:#FF6B35; }
    table { width:100%; border-collapse:collapse; }
    th { background:#f8f9fa; padding:14px 16px; text-align:left; font-weight:600; color:#333; white-space:nowrap; }
    td { padding:14px 16px; border-bottom:1px solid #eee; vertical-align:middle; font-size:14px; }
    .badge { padding:5px 12px; border-radius:20px; font-size:11px; font-weight:700; text-transform:uppercase; }
    .badge-pending  { background:#fff3cd; color:#856404; }
    .badge-approved { background:#d4edda; color:#155724; }
    .badge-rejected { background:#f8d7da; color:#721c24; }
    .stars { color:#ffc107; }
    .action-btns { display:flex; gap:6px; flex-wrap:wrap; }
    .btn-sm { padding:5px 12px; font-size:12px; border-radius:4px; text-decoration:none; display:inline-block; color:#fff; font-weight:600; cursor:pointer; border:none; }
    .alert-success { background:#d4edda; color:#155724; padding:14px 18px; border-radius:8px; margin-bottom:20px; }
    .no-data { text-align:center; padding:40px; color:#999; }
    </style>
</head>
<body>
<div class="admin-container">
    <?php include 'sidebar.php'; ?>
    <div class="admin-content">
        <div class="admin-topbar">
            <h2><i class="fas fa-star" style="color:#ffc107;margin-right:8px;"></i> Customer Reviews</h2>
            <div><span style="color:#666">Welcome, </span><strong><?= htmlspecialchars($_SESSION['admin_username'] ?? 'Admin') ?></strong></div>
        </div>
        <div class="admin-main">

            <?php if(isset($_SESSION['success'])): ?>
            <div class="alert-success"><i class="fas fa-check-circle"></i> <?= $_SESSION['success'] ?><?php unset($_SESSION['success']); ?></div>
            <?php endif; ?>

            <div class="data-table">
                <div class="table-header">
                    <i class="fas fa-users"></i>
                    Customer Reviews (<?= $cust_reviews ? $cust_reviews->num_rows : 0 ?>)
                </div>
                <?php if($cust_reviews && $cust_reviews->num_rows > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Customer</th>
                            <th>Package</th>
                            <th>Rating</th>
                            <th>Review</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php while($r = $cust_reviews->fetch_assoc()): ?>
                    <tr>
                        <td>#<?= $r['id'] ?></td>
                        <td><strong><?= htmlspecialchars($r['name']) ?></strong></td>
                        <td><?= htmlspecialchars($r['package_name'] ?? '—') ?></td>
                        <td>
                            <span class="stars">
                                <?= str_repeat('★', (int)$r['rating']) ?><?= str_repeat('☆', 5-(int)$r['rating']) ?>
                            </span>
                        </td>
                        <td style="max-width:300px;"><?= htmlspecialchars(substr($r['review'], 0, 80)) ?>...</td>
                        <td><span class="badge badge-<?= $r['status'] ?>"><?= ucfirst($r['status']) ?></span></td>
                        <td><?= date('d M Y', strtotime($r['created_at'])) ?></td>
                        <td>
                            <div class="action-btns">
                                <?php if($r['status'] !== 'approved'): ?>
                                <a href="reviews.php?action=approve&id=<?= $r['id'] ?>" class="btn-sm" style="background:#28a745">Approve</a>
                                <?php endif; ?>
                                <?php if($r['status'] !== 'rejected'): ?>
                                <a href="reviews.php?action=reject&id=<?= $r['id'] ?>" class="btn-sm" style="background:#ffc107;color:#333">Reject</a>
                                <?php endif; ?>
                                <a href="reviews.php?action=delete&id=<?= $r['id'] ?>" class="btn-sm" style="background:#dc3545" onclick="return confirm('Delete this review?')">Delete</a>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
                <?php else: ?>
                <div class="no-data"><i class="fas fa-star" style="font-size:48px;color:#eee;display:block;margin-bottom:12px;"></i>No customer reviews yet.</div>
                <?php endif; ?>
            </div>

        </div>
    </div>
</div>
</body>
</html>
