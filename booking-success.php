<?php
require_once 'config.php';

// 🔒 Must be logged in
require_customer();

if (!isset($_GET['id'])) {
    redirect('packages.php');
}

$booking_id  = (int) $_GET['id'];
$customer_id = $_SESSION['customer_id'];


$booking_id = (int)$_GET['id'];
$query = "
    SELECT 
        b.*, 
        p.package_name, 
        p.place_name, 
        p.state,
        c.name,
        c.email,
        c.phone
    FROM bookings b
    JOIN packages p ON b.package_id = p.id
    JOIN customers c ON b.customer_id = c.id
    WHERE b.id = $booking_id
      AND b.customer_id = $customer_id
";

$result = $conn->query($query);

if($result->num_rows == 0) {
    redirect('packages.php');
}

$booking = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <style>
    body {
        visibility: hidden;
    }
   </style>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Request Sent - JourneyMitra</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    .success-container {
        max-width: 800px;
        margin: 80px auto;
        padding: 40px;
        text-align: center;
    }
    .success-icon {
        width: 100px;
        height: 100px;
        background: linear-gradient(135deg, #ff6b35, #f39c12);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 30px;
        animation: scaleIn 0.5s;
        box-shadow: 0 8px 30px rgba(255,107,53,0.35);
    }
    .success-icon i {
        font-size: 50px;
        color: #fff;
    }
    .success-container h1 {
        color: #e67e22;
        margin-bottom: 10px;
    }
    .success-container > p {
        color: #666;
        font-size: 16px;
        margin-bottom: 5px;
    }
    .booking-details {
        background: var(--light-color);
        padding: 30px;
        border-radius: 10px;
        margin: 30px 0;
        text-align: left;
    }
    .booking-details h3 {
        color: var(--dark-color);
        margin-bottom: 20px;
        border-bottom: 2px solid var(--primary-color);
        padding-bottom: 10px;
    }
    .detail-row {
        display: flex;
        justify-content: space-between;
        padding: 12px 0;
        border-bottom: 1px solid #ddd;
    }
    .detail-row:last-child {
        border-bottom: none;
    }
    .detail-label {
        font-weight: bold;
        color: #666;
    }
    .detail-value {
        color: var(--dark-color);
    }
    @keyframes scaleIn {
        from {
            transform: scale(0);
        }
        to {
            transform: scale(1);
        }
    }
    </style>
</head>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        document.body.style.visibility = "visible";
    });
</script>

<body>
    <?php include 'includes/header.php'; ?>
    
    <section class="success-container">
        <div class="success-icon">
            <i class="fas fa-paper-plane"></i>
        </div>
        
        <h1><?php echo (isset($_GET["paid"]) && $_GET["paid"]==1) ? "Payment Successful!" : "Booking Request Sent"; ?>! 🎉</h1>
        <p style="color:#666;font-size:16px;margin-bottom:4px;">Your booking request has been received successfully.</p>
        <p style="color:#e67e22;font-size:14px;font-weight:600;"><i class="fas fa-clock"></i> Awaiting admin confirmation — we'll contact you within 24 hours.</p>
        
        <?php if(isset($_SESSION['payment_txn'])): ?>
    <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:10px;padding:16px;margin-bottom:20px;text-align:left;">
        <div style="display:flex;align-items:center;gap:8px;margin-bottom:8px;">
            <i class="fas fa-check-circle" style="color:#16a34a;font-size:20px;"></i>
            <strong style="color:#15803d;">Payment Confirmed</strong>
        </div>
        <div style="font-size:13px;color:#166534;">
            <div><strong>Transaction ID:</strong> <?= htmlspecialchars($_SESSION['payment_txn']) ?></div>
            <div><strong>Method:</strong> <?= ucfirst($_SESSION['payment_method'] ?? 'Online') ?></div>
        </div>
    </div>
    <?php unset($_SESSION['payment_txn'], $_SESSION['payment_method']); endif; ?>
    <div class="booking-details">
            <h3>Booking Details</h3>
            
            <div class="detail-row">
                <span class="detail-label">Booking ID:</span>
                <span class="detail-value">#<?= $booking['id'] ?></span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Package:</span>
                <span class="detail-value"><?= htmlspecialchars($booking['package_name']) ?></span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Destination:</span>
                <span class="detail-value"><?= htmlspecialchars($booking['place_name']) ?>, <?= htmlspecialchars($booking['state']) ?></span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Name:</span>
                <span class="detail-value"><?= htmlspecialchars($booking['name']) ?></span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Email:</span>
                <span class="detail-value"><?= htmlspecialchars($booking['email']) ?></span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Phone:</span>
                <span class="detail-value"><?= htmlspecialchars($booking['phone']) ?></span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Travel Date:</span>
                <span class="detail-value"><?= date('d M, Y', strtotime($booking['travel_date'])) ?></span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Travelers:</span>
                <span class="detail-value"><?= $booking['num_adults'] ?> Adult(s), <?= $booking['num_children'] ?> Child(ren)</span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Total Amount:</span>
                <span class="detail-value" style="color: var(--primary-color); font-size: 20px; font-weight: bold;">₹<?= number_format($booking['total_amount']) ?></span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Status:</span>
                <span class="detail-value" style="color: var(--warning-color);">
                    <i class="fas fa-clock"></i> Pending Confirmation
                </span>
            </div>
        </div>
        
        <div style="background: #fff3cd; padding: 20px; border-radius: 8px; margin: 30px 0; border-left: 4px solid var(--warning-color);">
            <h4 style="color: #856404; margin-bottom: 10px;">
                <i class="fas fa-clock"></i> Awaiting Admin Confirmation
            </h4>
            <p style="color: #856404; text-align: left; line-height: 1.6;">
                Your booking request has been submitted successfully! Our admin team will review your booking and contact you within <strong>24 hours</strong> via email or phone to confirm the details and payment information.
            </p>
            <p style="color: #856404; text-align: left; margin-top: 10px;">
                <strong>Next Steps:</strong>
            </p>
            <ul style="color: #856404; text-align: left; margin-left: 20px; line-height: 1.8;">
                <li>Admin will verify package availability for your travel date</li>
                <li>You'll receive confirmation email with payment details</li>
                <li>Make payment as per admin instructions</li>
                <li>Receive final confirmed booking voucher</li>
            </ul>
            <p style="color: #856404; text-align: left; margin-top: 10px;">
                A confirmation email has been sent to <strong><?= htmlspecialchars($booking['email']) ?></strong>
            </p>
        </div>
        
        <div style="display: flex; gap: 20px; justify-content: center; flex-wrap: wrap;">
            <a href="packages.php" class="btn btn-secondary">
                <i class="fas fa-search"></i> Browse More Packages
            </a>
            <a href="index.php" class="btn btn-primary">
                <i class="fas fa-home"></i> Back to Home
            </a>
            <?php if(!is_logged_in()): ?>
            <a href="customer-register.php" class="btn btn-secondary">
                <i class="fas fa-user-plus"></i> Create Account to Track Booking
            </a>
            <?php endif; ?>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>
    
    <script src="js/main.js"></script>
</body>
</html>