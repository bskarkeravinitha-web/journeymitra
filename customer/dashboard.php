<?php
// ===============================
// Customer Dashboard
// ===============================

// Load configuration and DB
require_once '../config.php';

// Enforce customer login (NO duplicate checks)
require_customer();

// Logged-in customer id
$customer_id = $_SESSION['customer_id'];

// ===============================
// DASHBOARD STATISTICS
// ===============================

// Total bookings
$total_bookings = $conn->query(
    "SELECT COUNT(*) AS count 
     FROM bookings 
     WHERE customer_id = $customer_id"
)->fetch_assoc()['count'];

// Pending bookings
$pending_bookings = $conn->query(
    "SELECT COUNT(*) AS count 
     FROM bookings 
     WHERE customer_id = $customer_id 
       AND status = 'Pending'"
)->fetch_assoc()['count'];

// Confirmed bookings
$confirmed_bookings = $conn->query(
    "SELECT COUNT(*) AS count 
     FROM bookings 
     WHERE customer_id = $customer_id 
       AND status = 'Confirmed'"
)->fetch_assoc()['count'];

// Total amount spent (only confirmed bookings)
$total_spent = $conn->query(
    "SELECT SUM(total_amount) AS total 
     FROM bookings 
     WHERE customer_id = $customer_id 
       AND status = 'Confirmed'"
)->fetch_assoc()['total'] ?? 0;

// ===============================
// RECENT BOOKINGS
// ===============================
$recent_bookings = $conn->query(
    "SELECT b.*, p.package_name, p.place_name, p.state, p.image
     FROM bookings b
     JOIN packages p ON b.package_id = p.id
     WHERE b.customer_id = $customer_id
     ORDER BY b.created_at DESC
     LIMIT 5"
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Dashboard - JourneyMitra</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Main site CSS -->
    <link rel="stylesheet" href="../css/style.css">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- ===============================
         DASHBOARD CSS (INLINE AS REQUESTED)
         =============================== -->
    <style>
        .customer-container {
            display: flex;
            min-height: calc(100vh - 200px);
            background: var(--light-color);
        }

        /* Sidebar */
        .customer-sidebar {
            width: 260px;
            background: #fff;
            padding: 30px 0;
            box-shadow: 2px 0 10px rgba(0,0,0,0.05);
        }

        .customer-profile {
            text-align: center;
            padding: 0 20px 30px;
            border-bottom: 1px solid #eee;
        }

        .profile-avatar {
            width: 80px;
            height: 80px;
            background: var(--primary-color);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            color: #fff;
            font-size: 32px;
        }

        .customer-menu {
            list-style: none;
            padding: 20px 0;
        }

        .customer-menu li a {
            display: block;
            padding: 12px 25px;
            color: var(--dark-color);
            text-decoration: none;
            transition: all 0.3s;
        }

        .customer-menu li a:hover,
        .customer-menu li a.active {
            background: var(--light-color);
            color: var(--primary-color);
            border-left: 3px solid var(--primary-color);
        }

        .customer-menu li a i {
            margin-right: 10px;
            width: 20px;
        }

        /* Main content */
        .customer-main {
            flex: 1;
            padding: 30px;
        }

        .welcome-card {
            background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
            color: #fff;
            padding: 40px;
            border-radius: 15px;
            margin-bottom: 30px;
        }

        /* Stats */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .stat-box {
            background: #fff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            text-align: center;
        }

        .stat-box-link {
            text-decoration: none;
            color: inherit;
            display: block;
            transition: transform 0.2s, box-shadow 0.2s;
            cursor: pointer;
        }
        .stat-box-link:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 24px rgba(255,107,53,0.18);
        }
        .stat-box-link:hover h3 { color: var(--primary-color); }

        .stat-box i {
            font-size: 40px;
            color: var(--primary-color);
            margin-bottom: 15px;
        }

        .stat-box h3 {
            font-size: 32px;
            margin-bottom: 5px;
        }

        /* Sections */
        .section-card {
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            margin-bottom: 30px;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid var(--light-color);
        }

        /* Recent booking item */
        .booking-item {
            display: flex;
            gap: 20px;
            padding: 20px;
            border: 1px solid #eee;
            border-radius: 8px;
            margin-bottom: 15px;
        }

        .booking-image {
            width: 120px;
            height: 90px;
            border-radius: 8px;
            object-fit: cover;
        }

        .booking-meta {
            display: flex;
            gap: 20px;
            font-size: 14px;
            color: #666;
        }
    </style>
</head>

<body>

<?php include '../includes/header.php'; ?>

<div class="customer-container">
        <!-- Mobile sidebar toggle -->
        <div class="customer-topbar-mobile">
            <span class="page-label"><i class="fas fa-map-marked-alt" style="color:var(--primary-color);"></i> Dashboard</span>
            <button class="sidebar-toggle-btn" onclick="openSidebar()">
                <i class="fas fa-bars"></i>
            </button>
        </div>

    <!-- ===============================
         SIDEBAR
         =============================== -->
    <aside class="customer-sidebar" id="customerSidebar">
        <!-- Mobile close button -->
        <button class="sidebar-close" onclick="closeSidebar()"><i class="fas fa-times"></i></button>
        <div class="customer-profile">
            <div class="profile-avatar">
                <?= strtoupper(substr($_SESSION['customer_name'], 0, 1)) ?>
            </div>
            <h3><?= htmlspecialchars($_SESSION['customer_name']) ?></h3>
            <p style="font-size:14px;color:#666;">
                <?= htmlspecialchars($_SESSION['customer_email'] ?? '') ?>
            </p>
        </div>

        <ul class="customer-menu">
            <li><a href="dashboard.php" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
            <li><a href="my-bookings.php"><i class="fas fa-calendar-check"></i> My Bookings</a></li>
            <li><a href="my-reviews.php"><i class="fas fa-star"></i> My Reviews</a></li>
            <li><a href="my-enquiries.php"><i class="fas fa-comments"></i> My Enquiries</a></li>
            <li><a href="profile.php"><i class="fas fa-user-edit"></i> Profile</a></li>
            <li><a href="../packages.php"><i class="fas fa-search"></i> Browse Packages</a></li>
            <li style="margin:12px 0;border-top:1px solid #eee;"></li>
            <li><a href="../logout.php" style="color:#e74c3c;"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </aside>
    <!-- Mobile overlay -->
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

    <!-- ===============================
         MAIN DASHBOARD CONTENT
         =============================== -->
    <main class="customer-main">

        <div class="welcome-card">
            <h1>Welcome back, <?= htmlspecialchars(explode(' ', $_SESSION['customer_name'])[0]) ?> 👋</h1>
            <p>Track your bookings and plan your next trip with JourneyMitra.</p>
        </div>

        <!-- Statistics -->
        <div class="stats-grid">
            <a href="my-bookings.php" class="stat-box stat-box-link">
                <i class="fas fa-suitcase"></i>
                <h3><?= $total_bookings ?></h3>
                <p>Total Bookings</p>
            </a>
            <a href="my-bookings.php?status=pending" class="stat-box stat-box-link">
                <i class="fas fa-clock"></i>
                <h3><?= $pending_bookings ?></h3>
                <p>Pending</p>
            </a>
            <a href="my-bookings.php?status=confirmed" class="stat-box stat-box-link">
                <i class="fas fa-check-circle"></i>
                <h3><?= $confirmed_bookings ?></h3>
                <p>Confirmed</p>
            </a>
            <div class="stat-box">
                <i class="fas fa-rupee-sign"></i>
                <h3>₹<?= number_format($total_spent) ?></h3>
                <p>Total Spent</p>
            </div>
        </div>

        <!-- Recent Bookings -->
        <div class="section-card">
            <div class="section-header">
                <h2><i class="fas fa-history"></i> Recent Bookings</h2>
                <a href="my-bookings.php" class="btn btn-secondary">View All</a>
            </div>

            <?php if ($recent_bookings->num_rows > 0): ?>
                <?php while ($booking = $recent_bookings->fetch_assoc()): ?>
                <div class="booking-item">
                    <img
                        src="../images/packages/<?= htmlspecialchars($booking['image']) ?>"
                        class="booking-image"
                        onerror="this.src='../images/packages/default.jpg'"
                        loading="lazy"
                        decoding="async"
                    >
                    <div>
                        <h4><?= htmlspecialchars($booking['package_name']) ?></h4>
                        <p><?= htmlspecialchars($booking['place_name']) ?>, <?= htmlspecialchars($booking['state']) ?></p>
                        <div class="booking-meta">
                            <span><i class="fas fa-calendar"></i> <?= date('d M, Y', strtotime($booking['travel_date'])) ?></span>
                            <span><i class="fas fa-users"></i> <?= $booking['num_adults'] + $booking['num_children'] ?> Travelers</span>
                            <span><i class="fas fa-rupee-sign"></i> ₹<?= number_format($booking['total_amount']) ?></span>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>No bookings yet. <a href="../packages.php">Browse packages</a></p>
            <?php endif; ?>
        </div>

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
