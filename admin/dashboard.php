<?php
require_once '../config.php';

// Check if admin is logged in
if(!isset($_SESSION['admin_id']) || empty($_SESSION['admin_id'])) {
    redirect('login.php');
}

// Get statistics
$total_packages = $conn->query("SELECT COUNT(*) as count FROM packages")->fetch_assoc()['count'];
$total_bookings = $conn->query("SELECT COUNT(*) as count FROM bookings")->fetch_assoc()['count'];
$total_customers = $conn->query("SELECT COUNT(*) as count FROM customers")->fetch_assoc()['count'];
$pending_bookings = $conn->query("SELECT COUNT(*) as count FROM bookings WHERE status='pending'")->fetch_assoc()['count'];
$total_revenue = $conn->query("SELECT SUM(total_amount) as revenue FROM bookings WHERE status='confirmed'")->fetch_assoc()['revenue'] ?? 0;
$new_enquiries = $conn->query("SELECT COUNT(*) as count FROM enquiries WHERE status='new'")->fetch_assoc()['count'];

// Get recent bookings
$recent_bookings = $conn->query("SELECT b.*, p.package_name FROM bookings b 
                                  JOIN packages p ON b.package_id = p.id 
                                  ORDER BY b.created_at DESC LIMIT 10");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - JourneyMitra</title>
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
    .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 25px; margin-bottom: 40px; }
    .stat-card { background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 2px 15px rgba(0,0,0,0.08); border-left: 4px solid var(--primary-color); }
    .stat-card h3 { font-size: 36px; color: var(--primary-color); margin-bottom: 10px; }
    .stat-card p { color: #666; font-size: 14px; }
    .stat-card i { float: right; font-size: 40px; color: rgba(255,107,53,0.2); }
    .stat-card-link { text-decoration: none; display: block; transition: transform 0.2s, box-shadow 0.2s; cursor: pointer; }
    .stat-card-link:hover { transform: translateY(-4px); box-shadow: 0 8px 25px rgba(0,0,0,0.13); border-left-color: #e55a2b; }
    .stat-card-link:hover h3 { color: #e55a2b; }
    .stat-card-link:hover p { color: #333; }
    .data-table { background: #fff; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 15px rgba(0,0,0,0.08); }
    .table-header { background: var(--dark-color); color: #fff; padding: 20px; font-size: 18px; font-weight: 600; }
    table { width: 100%; border-collapse: collapse; }
    th { background: #f8f9fa; padding: 15px; text-align: left; font-weight: 600; color: var(--dark-color); }
    td { padding: 15px; border-bottom: 1px solid #eee; }
    .badge { padding: 6px 12px; border-radius: 15px; font-size: 12px; font-weight: bold; }
    .badge-pending { background: #fff3cd; color: #856404; }
    .badge-confirmed { background: #d4edda; color: #155724; }
    .badge-cancelled { background: #f8d7da; color: #721c24; }
    </style>
</head>
<body>
    <div class="admin-container">
        <!-- Sidebar -->
        <?php include 'sidebar.php'; ?>

        <!-- Main Content -->
        <div class="admin-content">
            <div class="admin-topbar">
                <h2>Dashboard</h2>
                <div>
                    <span style="color: #666;">Welcome, </span>
                    <strong><?= $_SESSION['admin_username'] ?></strong>
                </div>
            </div>

            <div class="admin-main">
                <!-- Statistics Cards -->
                <div class="stats-grid">
                    <a href="packages.php" class="stat-card stat-card-link">
                        <i class="fas fa-box"></i>
                        <h3><?= $total_packages ?></h3>
                        <p>Total Packages</p>
                    </a>
                    <a href="bookings.php" class="stat-card stat-card-link">
                        <i class="fas fa-calendar-check"></i>
                        <h3><?= $total_bookings ?></h3>
                        <p>Total Bookings</p>
                    </a>
                    <a href="customers.php" class="stat-card stat-card-link">
                        <i class="fas fa-users"></i>
                        <h3><?= $total_customers ?></h3>
                        <p>Registered Customers</p>
                    </a>
                    <a href="bookings.php?status=pending" class="stat-card stat-card-link">
                        <i class="fas fa-clock"></i>
                        <h3><?= $pending_bookings ?></h3>
                        <p>Pending Bookings</p>
                    </a>
                    <a href="bookings.php?status=confirmed" class="stat-card stat-card-link">
                        <i class="fas fa-rupee-sign"></i>
                        <h3>₹<?= number_format($total_revenue) ?></h3>
                        <p>Total Revenue</p>
                    </a>
                    <a href="enquiries.php" class="stat-card stat-card-link">
                        <i class="fas fa-question-circle"></i>
                        <h3><?= $new_enquiries ?></h3>
                        <p>New Enquiries</p>
                    </a>
                </div>

                <!-- Recent Bookings -->
                <div class="data-table">
                    <div class="table-header">
                        <i class="fas fa-list"></i> Recent Bookings
                    </div>
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Package</th>
                                <th>Customer</th>
                                <th>Travel Date</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($booking = $recent_bookings->fetch_assoc()): ?>
                            <tr>
                                <td>#<?= $booking['id'] ?></td>
                                <td><?= htmlspecialchars($booking['package_name']) ?></td>
                                <td><?= htmlspecialchars($booking['name']) ?></td>
                                <td><?= date('d M, Y', strtotime($booking['travel_date'])) ?></td>
                                <td>₹<?= number_format($booking['total_amount']) ?></td>
                                <td>
                                    <span class="badge badge-<?= $booking['status'] ?>">
                                        <?= ucfirst($booking['status']) ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="bookings.php?id=<?= $booking['id'] ?>" style="color: var(--primary-color);">
                                        <i class="fas fa-eye"></i>
                                    </a>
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