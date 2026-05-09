<?php
require_once 'config.php';
require_customer();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('customer/my-bookings.php');

$booking_id     = (int)($_POST['booking_id'] ?? 0);
$payment_method = trim($_POST['payment_method'] ?? 'card');
$customer_id    = $_SESSION['customer_id'];

// Verify booking is confirmed and unpaid
$b = $conn->query("SELECT * FROM bookings WHERE id=$booking_id AND customer_id=$customer_id AND status='confirmed'");
if (!$b || $b->num_rows === 0) {
    $_SESSION['error'] = 'Invalid booking.';
    redirect('customer/my-bookings.php');
}
$booking = $b->fetch_assoc();
if (!empty($booking['payment_txn'])) {
    redirect('customer/my-bookings.php'); // already paid
}

// Generate transaction ID
$txn = 'JM' . strtoupper(substr($payment_method,0,2)) . date('YmdHis') . rand(100,999);

// Save payment info
$m = mysqli_real_escape_string($conn, $payment_method);
$t = mysqli_real_escape_string($conn, $txn);
$conn->query("UPDATE bookings SET payment_txn='$t', payment_method='$m' WHERE id=$booking_id");

$_SESSION['payment_txn']    = $txn;
$_SESSION['payment_method'] = $payment_method;
$_SESSION['success'] = "Payment successful! Transaction ID: $txn";

redirect("booking-success.php?id=$booking_id&paid=1");
