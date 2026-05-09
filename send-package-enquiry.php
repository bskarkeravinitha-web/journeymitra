<?php
require_once 'config.php';

// Check if customer is logged in
if(!is_customer_logged_in()) {
    $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
    $_SESSION['error'] = "Please login first to send an enquiry";
    redirect('customer-login.php');
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $customer_id = $_SESSION['customer_id'];
    $package_id = (int)$_POST['package_id'];
    $package_name = sanitize_input($_POST['package_name']);
    $travel_date = isset($_POST['travel_date']) ? sanitize_input($_POST['travel_date']) : '';
    $num_travelers = isset($_POST['num_travelers']) ? (int)$_POST['num_travelers'] : 1;
    $message = isset($_POST['message']) ? sanitize_input($_POST['message']) : '';
    
    $name = $_SESSION['customer_name'];
    $email = $_SESSION['customer_email'];
    $phone = $_SESSION['customer_phone'];
    
    // Create detailed message for admin
    $full_message = "Package Enquiry for: $package_name\n\n";
    $full_message .= "Customer Details:\n";
    $full_message .= "Name: $name\n";
    $full_message .= "Email: $email\n";
    $full_message .= "Phone: $phone\n";
    if($travel_date) $full_message .= "Preferred Travel Date: $travel_date\n";
    $full_message .= "Number of Travelers: $num_travelers\n\n";
    if($message) $full_message .= "Message/Requirements:\n$message";
    
    // Insert into enquiries table with all customer info
    $insert_query = "INSERT INTO enquiries (customer_id, name, contact, contact_type, customer_email, customer_phone, message, status) 
                     VALUES (?, ?, ?, 'phone', ?, ?, ?, 'new')";
    
    $stmt = $conn->prepare($insert_query);
    $stmt->bind_param("isssss", $customer_id, $name, $phone, $email, $phone, $full_message);
    
    if($stmt->execute()) {
        $_SESSION['success'] = "Your enquiry has been sent successfully! Our team will respond within 24 hours. You can track the response in your dashboard.";
        redirect("package-details.php?id=$package_id#enquiry-success");
    } else {
        $_SESSION['error'] = "Error sending enquiry. Please try again.";
        redirect("package-details.php?id=$package_id");
    }
} else {
    redirect('packages.php');
}
?>