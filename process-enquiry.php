<?php
require_once 'config.php';

// Auto-add missing columns safely
$conn->query("ALTER TABLE enquiries ADD COLUMN IF NOT EXISTS customer_id INT NULL DEFAULT NULL");
$conn->query("ALTER TABLE enquiries ADD COLUMN IF NOT EXISTS customer_email VARCHAR(100) NULL DEFAULT NULL");
$conn->query("ALTER TABLE enquiries ADD COLUMN IF NOT EXISTS admin_response TEXT NULL DEFAULT NULL");
$conn->query("ALTER TABLE enquiries ADD COLUMN IF NOT EXISTS responded_at TIMESTAMP NULL DEFAULT NULL");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name         = sanitize_input($_POST['name']);
    $contact_type = sanitize_input($_POST['contact_type']);
    $message      = isset($_POST['message']) ? sanitize_input($_POST['message']) : '';
    $customer_id  = is_logged_in() ? (int)$_SESSION['customer_id'] : null;
    $customer_email = is_logged_in() ? ($_SESSION['customer_email'] ?? '') : '';

    // Get contact based on type
    if ($contact_type == 'phone') {
        $contact = sanitize_input($_POST['phone']);
        if (!validate_phone($contact)) {
            echo "<script>alert('Phone number must be 10 digits'); window.history.back();</script>";
            exit;
        }
    } elseif ($contact_type == 'email') {
        $contact = sanitize_input($_POST['email']);
        if (!validate_email($contact)) {
            echo "<script>alert('Invalid email format'); window.history.back();</script>";
            exit;
        }
    } else {
        echo "<script>alert('Please select contact type'); window.history.back();</script>";
        exit;
    }

    // Insert with customer_id and customer_email
    $stmt = $conn->prepare(
        "INSERT INTO enquiries (customer_id, name, contact, contact_type, customer_email, message, status)
         VALUES (?, ?, ?, ?, ?, ?, 'new')"
    );
    $stmt->bind_param("isssss", $customer_id, $name, $contact, $contact_type, $customer_email, $message);

    if ($stmt->execute()) {
        $_SESSION['enq_success'] = 'Your enquiry has been submitted successfully! Our team will respond within 24 hours.';
        // Always go back to where the form was submitted from
        $referer = $_SERVER['HTTP_REFERER'] ?? '../index.php';
        header("Location: $referer");
        exit;
    } else {
        $_SESSION['enq_error'] = 'Error submitting enquiry. Please try again.';
        $referer = $_SERVER['HTTP_REFERER'] ?? '../index.php';
        header("Location: $referer");
        exit;
    }
} else {
    redirect('index.php');
}
