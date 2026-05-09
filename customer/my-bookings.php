<?php
require_once '../config.php';

if(!is_logged_in()) {
    redirect('../customer-login.php');
}

$customer_id = $_SESSION['customer_id'];

// Get filter
$status_filter = isset($_GET['status']) ? sanitize_input($_GET['status']) : 'all';

// Build query
$query = "SELECT b.*, p.package_name, p.place_name, p.state, p.image, p.duration 
          FROM bookings b 
          JOIN packages p ON b.package_id = p.id 
          WHERE b.customer_id = $customer_id";

if($status_filter != 'all') {
    $query .= " AND b.status = '$status_filter'";
}

$query .= " ORDER BY b.created_at DESC";
$bookings = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bookings - JourneyMitra</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    .customer-container { display: flex; min-height: calc(100vh - 200px); background: var(--light-color); }
    .customer-sidebar { width: 260px; background: #fff; flex-shrink: 0; box-shadow: 2px 0 10px rgba(0,0,0,0.06); }
    .customer-profile { text-align: center; padding: 28px 20px 22px; border-bottom: 1px solid #eee; }
    .profile-avatar { width: 72px; height: 72px; background: var(--primary-color); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 12px; color: #fff; font-size: 28px; font-weight: 700; }
    .customer-menu { list-style: none; padding: 16px 0; }
    .customer-menu li a { display: flex; align-items: center; gap: 10px; padding: 13px 24px; color: #444; text-decoration: none; transition: all .25s; border-left: 3px solid transparent; font-size: 15px; }
    .customer-menu li a:hover, .customer-menu li a.active { background: #fff8f4; color: var(--primary-color); border-left-color: var(--primary-color); font-weight: 600; }
    .customer-menu li a i { margin-right: 10px; width: 20px; }
    .customer-main { flex: 1; padding: 30px; }
    .page-title { margin-bottom: 30px; }
    .filter-tabs { display: flex; gap: 10px; margin-bottom: 30px; flex-wrap: wrap; }
    .filter-tab { padding: 10px 20px; background: #fff; border: 2px solid #eee; border-radius: 25px; text-decoration: none; color: var(--dark-color); transition: all 0.3s; }
    .filter-tab:hover, .filter-tab.active { background: var(--primary-color); color: #fff; border-color: var(--primary-color); }
    .booking-card { background: #fff; border-radius: 10px; padding: 25px; margin-bottom: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); }
    .booking-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; padding-bottom: 15px; border-bottom: 1px solid #eee; }
    .booking-content { display: flex; gap: 25px; }
    .booking-image { width: 200px; height: 150px; border-radius: 8px; object-fit: cover; }
    .booking-info { flex: 1; }
    .info-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px; margin: 15px 0; }
    .info-item { display: flex; align-items: center; gap: 10px; color: #666; font-size: 14px; }
    .info-item i { color: var(--primary-color); width: 20px; }
    .booking-actions { display: flex; gap: 10px; margin-top: 15px; }
    .no-bookings { text-align: center; padding: 60px 20px; background: #fff; border-radius: 10px; }
    @media (max-width: 768px) {
        .customer-container { flex-direction: column; }
        .customer-sidebar { width: 100%; }
        .booking-content { flex-direction: column; }
        .booking-image { width: 100%; height: 200px; }
    }
    </style>
</head>
<body>
    <?php include '../includes/header.php'; ?>
    
    <div class="customer-container">
        <!-- Mobile sidebar toggle (must be before sidebar include) -->
        <div class="customer-topbar-mobile">
            <span class="page-label"><i class="fas fa-calendar-check" style="color:var(--primary-color);"></i> My Bookings</span>
            <button class="sidebar-toggle-btn" onclick="openSidebar()">
                <i class="fas fa-bars"></i>
            </button>
        </div>
        <?php include 'sidebar.php'; ?>

        <main class="customer-main">
            <div class="page-title">
                <h1><i class="fas fa-calendar-check"></i> My Bookings</h1>
                <p style="color: #666; margin-top: 10px;">View and manage all your travel bookings</p>
            </div>

            <!-- Filter Tabs -->
            <div class="filter-tabs">
                <a href="my-bookings.php?status=all" class="filter-tab <?= $status_filter == 'all' ? 'active' : '' ?>">
                    <i class="fas fa-list"></i> All Bookings
                </a>
                <a href="my-bookings.php?status=pending" class="filter-tab <?= $status_filter == 'pending' ? 'active' : '' ?>">
                    <i class="fas fa-clock"></i> Pending
                </a>
                <a href="my-bookings.php?status=confirmed" class="filter-tab <?= $status_filter == 'confirmed' ? 'active' : '' ?>">
                    <i class="fas fa-check-circle"></i> Confirmed
                </a>
                <a href="my-bookings.php?status=cancelled" class="filter-tab <?= $status_filter == 'cancelled' ? 'active' : '' ?>">
                    <i class="fas fa-times-circle"></i> Cancelled
                </a>
            </div>

            <!-- Bookings List -->
            <?php if($bookings->num_rows > 0): ?>
                <?php while($booking = $bookings->fetch_assoc()): ?>
                <div class="booking-card">
                    <div class="booking-header">
                        <div>
                            <span style="color: #999; font-size: 14px;">Booking ID: #<?= $booking['id'] ?></span>
                            <span style="margin: 0 10px;">•</span>
                            <span style="color: #999; font-size: 14px;">Booked on: <?= date('d M, Y', strtotime($booking['created_at'])) ?></span>
                        </div>
                        <span class="badge badge-<?= $booking['status'] ?>"><?= ucfirst($booking['status']) ?></span>
                    </div>
                    
                    <div class="booking-content">
                        <img src="../images/packages/<?= $booking['image'] ?>" alt="<?= $booking['package_name'] ?>" class="booking-image" onerror="this.src='../images/packages/default.jpg'" loading="lazy" decoding="async">
                        
                        <div class="booking-info">
                            <h3 style="color: var(--dark-color); margin-bottom: 10px;"><?= htmlspecialchars($booking['package_name']) ?></h3>
                            <p style="color: #666; margin-bottom: 15px;">
                                <i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($booking['place_name']) ?>, <?= htmlspecialchars($booking['state']) ?>
                            </p>
                            
                            <div class="info-grid">
                                <div class="info-item">
                                    <i class="fas fa-calendar"></i>
                                    <span><strong>Travel Date:</strong> <?= date('d M, Y', strtotime($booking['travel_date'])) ?></span>
                                </div>
                                <div class="info-item">
                                    <i class="fas fa-clock"></i>
                                    <span><strong>Duration:</strong> <?= $booking['duration'] ?></span>
                                </div>
                                <div class="info-item">
                                    <i class="fas fa-users"></i>
                                    <span><strong>Travelers:</strong> <?= $booking['num_adults'] ?> Adult(s), <?= $booking['num_children'] ?> Child(ren)</span>
                                </div>
                                <div class="info-item">
                                    <i class="fas fa-rupee-sign"></i>
                                    <span><strong>Total Amount:</strong> ₹<?= number_format($booking['total_amount']) ?></span>
                                </div>
                            </div>
                            
                            <?php if($booking['special_requests']): ?>
                            <div style="background: var(--light-color); padding: 12px; border-radius: 6px; margin-top: 15px;">
                                <strong style="color: var(--dark-color);">Special Requests:</strong>
                                <p style="color: #666; margin-top: 5px; font-size: 14px;"><?= htmlspecialchars($booking['special_requests']) ?></p>
                            </div>
                            <?php endif; ?>

                            <?php if($booking['status'] == 'cancelled' && !empty($booking['cancellation_reason'])): ?>
                            <div style="background: #fff0f0; border-left: 4px solid #dc3545; padding: 14px 16px; border-radius: 6px; margin-top: 15px;">
                                <strong style="color: #dc3545;"><i class="fas fa-ban"></i> Cancellation Reason:</strong>
                                <p style="color: #721c24; margin-top: 6px; font-size: 14px;"><?= htmlspecialchars($booking['cancellation_reason']) ?></p>
                            </div>
                            <?php endif; ?>
                            
                            <div class="booking-actions">
                                <a href="../package-details.php?id=<?= $booking['package_id'] ?>" class="btn btn-secondary">
                                    <i class="fas fa-eye"></i> View Package
                                </a>
                                <?php if($booking['status'] == 'confirmed'): ?>
                                <?php if(empty($booking['payment_txn'])): ?>
                                <a href="../payment-booking.php?booking_id=<?= $booking['id'] ?>" class="btn btn-primary" style="background:linear-gradient(135deg,#27ae60,#2ecc71);">
                                    <i class="fas fa-lock"></i> Pay Now
                                </a>
                                <?php else: ?>
                                <span style="color:#27ae60;font-size:12px;font-weight:700;">
                                    <i class="fas fa-check-circle"></i> Paid (<?= htmlspecialchars($booking['payment_txn']) ?>)
                                </span>
                                <?php endif; ?>
                                <a href="my-reviews.php?write=<?= $booking['package_id'] ?>" class="btn btn-secondary">
                                    <i class="fas fa-star"></i> Write Review
                                </a>
                                <?php endif; ?>
                                <?php if($booking['status'] == 'pending'): ?>
                                <a href="cancel-booking.php?id=<?= $booking['id'] ?>" class="btn btn-secondary" onclick="return confirm('Are you sure you want to cancel this booking?')">
                                    <i class="fas fa-times"></i> Cancel Booking
                                </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="no-bookings">
                    <i class="fas fa-inbox" style="font-size: 60px; color: #ddd; margin-bottom: 20px;"></i>
                    <h2>No Bookings Found</h2>
                    <p style="color: #666; margin: 15px 0;">You haven't made any bookings yet. Start exploring our amazing packages!</p>
                    <a href="../packages.php" class="btn btn-primary">Browse Packages</a>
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