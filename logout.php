<?php
require_once 'config.php';

// Ensure session is active
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Detect user type before clearing
$is_admin    = isset($_SESSION['admin_id']);
$is_customer = isset($_SESSION['customer_id']);

// Unset all session variables
$_SESSION = [];
session_unset();

// Delete session cookie on client
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"] ?? '/',
        $params["domain"] ?? '',
        $params["secure"] ?? false,
        $params["httponly"] ?? false
    );
}

// Destroy the session
if (session_status() === PHP_SESSION_ACTIVE) {
    session_destroy();
}

// Redirect correctly using BASE_URL-aware redirect()
if ($is_admin) {
    redirect('admin/login.php');
}

if ($is_customer) {
    redirect('customer-login.php');
}

// Fallback
redirect('index.php');