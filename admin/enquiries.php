<!-- admin/enquiries.php -->
<?php
require_once '../config.php';
if(!is_admin_logged_in()) redirect('login.php');

if(isset($_GET['action']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $action = $_GET['action'];
    if($action == 'delete') $conn->query("DELETE FROM enquiries WHERE id=$id");
    redirect('enquiries.php');
}

$enquiries = $conn->query("SELECT * FROM enquiries ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Enquiries - Admin</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    .admin-container { display: flex; height: 100vh; overflow: hidden; }
    .admin-sidebar { width: 250px; background: #1a1a2e; color: #fff; min-height: 100vh; flex-shrink: 0; position: sticky; top: 0; height: 100vh; overflow-y: auto; }
    .admin-header { padding: 25px 20px; background: rgba(255,107,53,0.1); border-bottom: 2px solid var(--primary-color); }
    .admin-menu { list-style: none; padding: 20px 0; }
    .admin-menu li a { display: block; padding: 15px 25px; color: #fff; text-decoration: none; transition: all 0.3s; border-left: 3px solid transparent; }
    .admin-menu li a:hover, .admin-menu li a.active { background: rgba(255,107,53,0.1); border-left-color: var(--primary-color); }
    .admin-menu li a i { margin-right: 10px; width: 20px; }
    .admin-content { flex: 1; background: #f5f6fa; overflow-y: auto; height: 100vh; }
    .admin-topbar { background: #fff; padding: 20px 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); display: flex; justify-content: space-between; align-items: center; }
    .admin-main { padding: 30px; }
    .data-table { background: #fff; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 15px rgba(0,0,0,0.08); }
    .table-header { background: var(--dark-color); color: #fff; padding: 20px; }
    table { width: 100%; border-collapse: collapse; }
    th { background: #f8f9fa; padding: 15px; text-align: left; font-weight: 600; color: var(--dark-color); border-bottom: 2px solid #eee; }
    td { padding: 15px; border-bottom: 1px solid #eee; }
    tr:hover { background: #f9f9f9; }
    .badge { padding: 6px 12px; border-radius: 15px; font-size: 12px; font-weight: bold; }
    .badge-new { background: #fff3cd; color: #856404; }
    .badge-responded { background: #d4edda; color: #155724; }
    .badge-closed { background: #f8d7da; color: #721c24; }
    .action-btns { display: flex; gap: 5px; }
    .btn-sm { padding: 8px 14px; font-size: 12px; border-radius: 4px; text-decoration: none; display: inline-block; color: #fff; transition: all 0.3s; border: none; cursor: pointer; }
    .btn-view { background: var(--primary-color); }
    .btn-view:hover { background: #e55a2b; }
    .btn-delete { background: #dc3545; }
    .btn-delete:hover { background: #c82333; }
    .status-icon { margin-right: 5px; }
    .customer-badge { background: #e7f3ff; color: var(--secondary-color); padding: 4px 8px; border-radius: 4px; font-size: 11px; }
    </style>
</head>
<body>
    <div class="admin-container">
        <?php include 'sidebar.php'; ?>
        <div class="admin-content">
            <div class="admin-topbar">
                <h2>Enquiries Management</h2>
                <div><span style="color: #666;">Welcome, </span><strong><?= $_SESSION['admin_username'] ?></strong></div>
            </div>
            <div class="admin-main">
                <div class="data-table">
                    <div class="table-header">
                        <i class="fas fa-question-circle"></i> All Enquiries (<?= $enquiries->num_rows ?>)
                    </div>
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Customer & Contact</th>
                                <th>Message Preview</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($enq = $enquiries->fetch_assoc()): ?>
                            <tr>
                                <td><strong>#<?= $enq['id'] ?></strong></td>
                                <td>
                                    <?= htmlspecialchars($enq['name']) ?>
                                    <br><span class="customer-badge"><i class="fas fa-user"></i> <?= htmlspecialchars($enq['contact']) ?></span>
                                </td>
                                <td><?= substr(htmlspecialchars($enq['message']), 0, 50) ?>...</td>
                                <td><span class="badge badge-<?= $enq['status'] ?>"><i class="status-icon fas fa-circle-notch"></i><?= ucfirst($enq['status']) ?></span></td>
                                <td><?= date('d M, Y', strtotime($enq['created_at'])) ?></td>
                                <td>
                                    <div class="action-btns">
                                        <a href="enquiry-detail.php?id=<?= $enq['id'] ?>" class="btn-sm btn-view"><i class="fas fa-eye"></i> View & Respond</a>
                                        <a href="enquiries.php?action=delete&id=<?= $enq['id'] ?>" class="btn-sm btn-delete" onclick="return confirm('Delete this enquiry?')"><i class="fas fa-trash"></i> Delete</a>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
