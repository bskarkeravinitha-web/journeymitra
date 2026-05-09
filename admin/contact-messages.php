<!-- admin/contact-messages.php -->
<?php
require_once '../config.php';
if(!is_admin_logged_in()) redirect('login.php');

// Auto-create table if not exists
$conn->query("CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) DEFAULT NULL,
    subject VARCHAR(200) DEFAULT NULL,
    message TEXT NOT NULL,
    status ENUM('new','read','replied') DEFAULT 'new',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

if(isset($_GET['action']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $action = $_GET['action'];
    if($action == 'read') $conn->query("UPDATE contact_messages SET status='read' WHERE id=$id");
    elseif($action == 'replied') $conn->query("UPDATE contact_messages SET status='replied' WHERE id=$id");
    elseif($action == 'delete') $conn->query("DELETE FROM contact_messages WHERE id=$id");
    redirect('contact-messages.php');
}

$messages = $conn->query("SELECT * FROM contact_messages ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Contact Messages - Admin</title>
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
    th { background: #f8f9fa; padding: 15px; text-align: left; font-weight: 600; color: var(--dark-color); }
    td { padding: 15px; border-bottom: 1px solid #eee; }
    .badge { padding: 6px 12px; border-radius: 15px; font-size: 12px; font-weight: bold; }
    .badge-new { background: #fff3cd; color: #856404; }
    .badge-read { background: #d4edda; color: #155724; }
    .badge-replied { background: #d1ecf1; color: #0c5460; }
    .action-btns { display: flex; gap: 5px; }
    .btn-sm { padding: 5px 10px; font-size: 12px; border-radius: 4px; text-decoration: none; display: inline-block; color: #fff; }
    </style>
</head>
<body>
    <div class="admin-container">
        <?php include 'sidebar.php'; ?>
        <div class="admin-content">
            <div class="admin-topbar">
                <h2>Contact Messages</h2>
                <div><span style="color: #666;">Welcome, </span><strong><?= $_SESSION['admin_username'] ?></strong></div>
            </div>
            <div class="admin-main">
                <div class="data-table">
                    <div class="table-header"><i class="fas fa-envelope"></i> All Messages (<?= $messages->num_rows ?>)</div>
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Subject</th>
                                <th>Message</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($msg = $messages->fetch_assoc()): ?>
                            <tr>
                                <td>#<?= $msg['id'] ?></td>
                                <td><strong><?= htmlspecialchars($msg['name']) ?></strong></td>
                                <td><?= htmlspecialchars($msg['email']) ?></td>
                                <td><?= htmlspecialchars($msg['phone']) ?: '-' ?></td>
                                <td><?= htmlspecialchars($msg['subject']) ?: '-' ?></td>
                                <td><?= substr(htmlspecialchars($msg['message']), 0, 50) ?>...</td>
                                <td><span class="badge badge-<?= $msg['status'] ?>"><?= ucfirst($msg['status']) ?></span></td>
                                <td><?= date('d M, Y', strtotime($msg['created_at'])) ?></td>
                                <td>
                                    <div class="action-btns">
                                        <a href="contact-messages.php?action=read&id=<?= $msg['id'] ?>" class="btn-sm" style="background:#17a2b8">Read</a>
                                        <a href="contact-messages.php?action=replied&id=<?= $msg['id'] ?>" class="btn-sm" style="background:#28a745">Replied</a>
                                        <a href="contact-messages.php?action=delete&id=<?= $msg['id'] ?>" class="btn-sm" style="background:#dc3545" onclick="return confirm('Delete?')">Delete</a>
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
