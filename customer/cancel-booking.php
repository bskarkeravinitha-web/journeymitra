<?php
require_once '../config.php';

/*
  STANDARD CUSTOMER PROTECTION
  (do not use is_logged_in manually)
*/
require_customer();

// Validate booking id
if (!isset($_GET['id'])) {
    redirect('my-bookings.php');
}

$booking_id  = (int) $_GET['id'];
$customer_id = $_SESSION['customer_id'];

// Verify booking belongs to this customer
$check = $conn->query(
    "SELECT id FROM bookings 
     WHERE id = $booking_id 
     AND customer_id = $customer_id 
     AND status = 'Pending'"
);

if ($check && $check->num_rows === 1) {

    // Update booking status
    $conn->query(
        "UPDATE bookings 
         SET status = 'Cancelled' 
         WHERE id = $booking_id"
    );

    $_SESSION['success'] = "Booking cancelled successfully.";

} else {
    $_SESSION['error'] = "Invalid or already processed booking.";
}

// Redirect back
redirect('my-bookings.php');
