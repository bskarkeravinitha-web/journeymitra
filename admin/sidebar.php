<aside class="admin-sidebar">
    <div class="admin-header">
        <h3><i class="fas fa-user-shield"></i> Admin Panel</h3>
        <p style="font-size: 12px; color: #aaa; margin-top: 5px;">JourneyMitra</p>
    </div>
    <ul class="admin-menu">
        <li><a href="dashboard.php" class="<?= basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : '' ?>">
            <i class="fas fa-tachometer-alt"></i> Dashboard
        </a></li>
        <li><a href="packages.php" class="<?= in_array(basename($_SERVER['PHP_SELF']), ['packages.php','add-package.php','edit-package.php']) ? 'active' : '' ?>">
            <i class="fas fa-box"></i> Packages
        </a></li>
        <li><a href="bookings.php" class="<?= basename($_SERVER['PHP_SELF']) == 'bookings.php' ? 'active' : '' ?>">
            <i class="fas fa-calendar-check"></i> Bookings
        </a></li>
        <li><a href="customers.php" class="<?= basename($_SERVER['PHP_SELF']) == 'customers.php' ? 'active' : '' ?>">
            <i class="fas fa-users"></i> Customers
        </a></li>
        <li><a href="enquiries.php" class="<?= basename($_SERVER['PHP_SELF']) == 'enquiries.php' ? 'active' : '' ?>">
            <i class="fas fa-question-circle"></i> Enquiries
        </a></li>
        <li><a href="contact-messages.php" class="<?= basename($_SERVER['PHP_SELF']) == 'contact-messages.php' ? 'active' : '' ?>">
            <i class="fas fa-envelope"></i> Contact Messages
        </a></li>
        <li><a href="reviews.php" class="<?= basename($_SERVER['PHP_SELF']) == 'reviews.php' ? 'active' : '' ?>">
            <i class="fas fa-star"></i> Reviews
        </a></li>
        <li><a href="reports.php" class="<?= basename($_SERVER['PHP_SELF']) == 'reports.php' ? 'active' : '' ?>">
            <i class="fas fa-chart-line"></i> Reports
        </a></li>
        <li><a href="../index.php" target="_blank">
            <i class="fas fa-globe"></i> View Website
        </a></li>
        <li><a href="../logout.php">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a></li>
    </ul>
</aside>