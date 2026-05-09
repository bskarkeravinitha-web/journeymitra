<?php
$customerName  = $_SESSION['customer_name']  ?? 'Customer';
$customerEmail = ($_SESSION['customer_email'] ?? '') ?? '';
$currentPage   = basename($_SERVER['PHP_SELF']);
?>

<aside class="customer-sidebar" id="customerSidebar">

    <!-- Mobile close button -->
    <button class="sidebar-close" id="sidebarClose" onclick="closeSidebar()">
        <i class="fas fa-times"></i>
    </button>

    <!-- Profile Summary -->
    <div class="customer-profile">
        <div class="profile-avatar">
            <?= strtoupper(substr($customerName, 0, 1)) ?>
        </div>
        <h3><?= htmlspecialchars($customerName) ?></h3>
        <?php if ($customerEmail): ?>
            <p style="font-size:13px;color:#888;margin-top:4px;">
                <?= htmlspecialchars($customerEmail) ?>
            </p>
        <?php endif; ?>
    </div>

    <!-- Navigation -->
    <ul class="customer-menu">

        <li>
            <a href="dashboard.php" class="<?= $currentPage === 'dashboard.php' ? 'active' : '' ?>">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
        </li>

        <li>
            <a href="my-bookings.php" class="<?= $currentPage === 'my-bookings.php' ? 'active' : '' ?>">
                <i class="fas fa-calendar-check"></i> My Bookings
            </a>
        </li>

        <li>
            <a href="my-reviews.php" class="<?= $currentPage === 'my-reviews.php' ? 'active' : '' ?>">
                <i class="fas fa-star"></i> My Reviews
            </a>
        </li>

        <li>
            <a href="my-enquiries.php" class="<?= $currentPage === 'my-enquiries.php' ? 'active' : '' ?>">
                <i class="fas fa-comments"></i> My Enquiries
            </a>
        </li>

        <li>
            <a href="profile.php" class="<?= $currentPage === 'profile.php' ? 'active' : '' ?>">
                <i class="fas fa-user-edit"></i> My Profile
            </a>
        </li>

        <li>
            <a href="../packages.php" class="<?= $currentPage === 'packages.php' ? 'active' : '' ?>">
                <i class="fas fa-search"></i> Browse Packages
            </a>
        </li>

        <li style="margin:15px 0;border-top:1px solid #eee;"></li>

        <li>
            <a href="../logout.php" style="color:#e74c3c;">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </li>

    </ul>
</aside>

<!-- Mobile overlay -->
<div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>
