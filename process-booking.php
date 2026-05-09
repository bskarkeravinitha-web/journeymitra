<?php
require_once 'config.php';

// Customer must be logged in
require_customer();

// Must be POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('packages.php');
}

$customer_id = $_SESSION['customer_id'];

// Collect & sanitize inputs
$package_id       = isset($_POST['package_id'])       ? (int)$_POST['package_id']                                        : 0;
$name             = isset($_POST['name'])             ? trim(mysqli_real_escape_string($conn, $_POST['name']))             : '';
$email            = isset($_POST['email'])            ? trim(mysqli_real_escape_string($conn, $_POST['email']))            : '';
$phone            = isset($_POST['phone'])            ? trim(mysqli_real_escape_string($conn, $_POST['phone']))            : '';
$travel_date      = isset($_POST['travel_date'])      ? trim(mysqli_real_escape_string($conn, $_POST['travel_date']))      : '';
$num_adults       = isset($_POST['num_adults'])       ? max(1, (int)$_POST['num_adults'])                                 : 1;
$num_children     = isset($_POST['num_children'])     ? max(0, (int)$_POST['num_children'])                               : 0;
$special_requests = isset($_POST['special_requests']) ? trim(mysqli_real_escape_string($conn, $_POST['special_requests'])) : '';

// Validate required fields
if (!$package_id || !$name || !$email || !$phone || !$travel_date) {
    $_SESSION['error'] = 'Please fill in all required fields.';
    redirect("package-details.php?id=$package_id");
}

// Fetch package price
$pkg_result = $conn->query("SELECT price FROM packages WHERE id = $package_id AND status = 'active'");
if (!$pkg_result || $pkg_result->num_rows === 0) {
    $_SESSION['error'] = 'Package not found or no longer available.';
    redirect('packages.php');
}
$package      = $pkg_result->fetch_assoc();
$price        = (float)$package['price'];
$total_amount = $price * $num_adults;

// Insert booking — status starts as 'pending' (awaiting admin confirmation)
$sql = "INSERT INTO bookings 
            (customer_id, package_id, name, email, phone, travel_date,
             num_adults, num_children, special_requests, total_amount, status, created_at)
        VALUES 
            ('$customer_id', '$package_id', '$name', '$email', '$phone', '$travel_date',
             '$num_adults', '$num_children', '$special_requests', '$total_amount', 'pending', NOW())";

if ($conn->query($sql)) {
    $booking_id = $conn->insert_id;
    redirect("booking-success.php?id=$booking_id");
} else {
    $_SESSION['error'] = 'Booking failed. Please try again.';
    redirect("package-details.php?id=$package_id");
}
