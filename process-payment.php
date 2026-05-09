<?php
require_once 'config.php';
require_customer();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('packages.php');
}

$customer_id      = $_SESSION['customer_id'];
$package_id       = (int)($_POST['package_id'] ?? 0);
$name             = trim(mysqli_real_escape_string($conn, $_POST['name'] ?? ''));
$email            = trim(mysqli_real_escape_string($conn, $_POST['email'] ?? ''));
$phone            = trim(mysqli_real_escape_string($conn, $_POST['phone'] ?? ''));
$travel_date      = trim(mysqli_real_escape_string($conn, $_POST['travel_date'] ?? ''));
$num_adults       = max(1, (int)($_POST['num_adults'] ?? 1));
$num_children     = max(0, (int)($_POST['num_children'] ?? 0));
$special_requests = trim(mysqli_real_escape_string($conn, $_POST['special_requests'] ?? ''));
$total_amount     = (float)($_POST['total_amount'] ?? 0);
$payment_method   = trim($_POST['payment_method'] ?? 'card');

// Generate dummy payment transaction ID
$txn_id = 'JM' . strtoupper(substr($payment_method,0,2)) . date('YmdHis') . rand(100,999);

// Insert booking as 'pending' (admin confirms)
$sql = "INSERT INTO bookings
    (customer_id, package_id, name, email, phone, travel_date,
     num_adults, num_children, special_requests, total_amount, status, created_at)
    VALUES
    ('$customer_id','$package_id','$name','$email','$phone','$travel_date',
     '$num_adults','$num_children','$special_requests','$total_amount','pending',NOW())";

if ($conn->query($sql)) {
    $booking_id = $conn->insert_id;
    $_SESSION['payment_txn']    = $txn_id;
    $_SESSION['payment_method'] = $payment_method;
    redirect("booking-success.php?id=$booking_id&paid=1");
} else {
    $_SESSION['error'] = 'Booking failed. Please try again.';
    redirect("package-details.php?id=$package_id");
}
