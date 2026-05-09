<?php
require_once 'config.php';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = sanitize_input($_POST['name']);
    $email = sanitize_input($_POST['email']);
    $phone = isset($_POST['phone']) ? sanitize_input($_POST['phone']) : '';
    $subject = isset($_POST['subject']) ? sanitize_input($_POST['subject']) : '';
    $message = sanitize_input($_POST['message']);
    
    // Validate email
    if(!validate_email($email)) {
        $_SESSION['error'] = "Invalid email format";
        redirect('contact.php');
    }
    
    // Validate phone if provided
    if($phone && !validate_phone($phone)) {
        $_SESSION['error'] = "Phone number must be 10 digits";
        redirect('contact.php');
    }
    
    // Insert into database
    $insert_query = "INSERT INTO contact_messages (name, email, phone, subject, message, status) 
                     VALUES (?, ?, ?, ?, ?, 'new')";
    
    $stmt = $conn->prepare($insert_query);
    $stmt->bind_param("sssss", $name, $email, $phone, $subject, $message);
    
    if($stmt->execute()) {
        $_SESSION['success'] = "Thank you for contacting us! We'll get back to you soon.";
    } else {
        $_SESSION['error'] = "Error sending message. Please try again.";
    }
    
    redirect('contact.php');
} else {
    redirect('contact.php');
}
?>