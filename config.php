<?php

// ===============================
// DATABASE CONFIGURATION
// ===============================
// XAMPP USERS: Make sure MySQL is STARTED in XAMPP Control Panel
// The green indicator next to MySQL must be ON (port 3306).
// ---------------------------------------------------------------
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');          // Default XAMPP: blank password
define('DB_NAME', 'journeymitra');
define('DB_PORT', 3306);

// Disable auto-throw so we can show a friendly error page
mysqli_report(MYSQLI_REPORT_OFF);
$conn = @new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);

if ($conn->connect_error) {
    $errCode = $conn->connect_errno;
    $errMsg  = $conn->connect_error;
    http_response_code(503);
    echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Database Error — JourneyMitra</title>
<style>
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:Segoe UI,sans-serif;background:#f4f4f4;display:flex;
     align-items:center;justify-content:center;min-height:100vh;padding:20px}
.card{background:#fff;border-radius:12px;padding:40px 44px;max-width:640px;
      width:100%;box-shadow:0 4px 30px rgba(0,0,0,.12)}
.icon{font-size:52px;margin-bottom:14px}
h1{color:#c0392b;font-size:22px;margin-bottom:6px}
h2{color:#333;font-size:15px;font-weight:700;margin:22px 0 8px}
p{color:#555;line-height:1.7;margin-bottom:6px}
ol{counter-reset:s;list-style:none}
ol li{counter-increment:s;padding:10px 0 10px 46px;border-bottom:1px solid #f0f0f0;
      position:relative;color:#444;line-height:1.6}
ol li::before{content:counter(s);position:absolute;left:0;top:10px;width:30px;
              height:30px;border-radius:50%;background:#e74c3c;color:#fff;
              display:flex;align-items:center;justify-content:center;
              font-weight:700;font-size:13px}
.code{background:#1a1a2e;color:#a8ff78;padding:13px 16px;border-radius:6px;
      font-family:monospace;font-size:13px;margin:8px 0}
.warn{background:#fff3cd;border-left:4px solid #ffc107;padding:12px 16px;
      border-radius:4px;font-size:13px;color:#856404;margin-top:18px}
a{color:#e74c3c}
</style></head><body><div class="card">
<div class="icon">🔌</div>
<h1>Cannot Connect to MySQL</h1>
<p>JourneyMitra cannot reach the MySQL server. MySQL is most likely <strong>not running</strong>.</p>
<h2>Fix in 3 steps:</h2>
<ol>
<li><strong>Open XAMPP Control Panel</strong> from your taskbar or Start Menu.</li>
<li><strong>Click Start next to MySQL.</strong> The row turns green when running.<br>
    <small>If it fails, change MySQL port to <b>3307</b> in XAMPP → MySQL → Config,<br>
    then update DB_PORT in config.php to 3307.</small></li>
<li><strong>Import the database:</strong> open <a href="http://localhost/phpmyadmin" target="_blank">phpMyAdmin</a>,
    create database <code>journeymitra</code>, import <code>journeymitra.sql</code>.</li>
</ol>
<h2>config.php settings (should match your XAMPP):</h2>
<div class="code">DB_HOST = localhost | DB_USER = root | DB_PASS = (blank) | DB_PORT = 3306</div>
<div class="warn"><strong>Error ' . $errCode . ':</strong> ' . htmlspecialchars($errMsg) . '</div>
</div></body></html>';
    exit();
}

mysqli_report(MYSQLI_REPORT_STRICT);
$conn->set_charset("utf8mb4");

// ===============================
// SESSION
// ===============================
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ===============================
// COMPANY INFO
// ===============================
define('COMPANY_NAME',    'JourneyMitra');
define('COMPANY_EMAIL',   'info@journeymitra.com');
define('COMPANY_PHONE',   '+91 98765 43210');
define('COMPANY_ADDRESS', 'Shop No. 15, Heritage Plaza, M.G. Road, Pune, Maharashtra 411001');

// ===============================
// HELPERS
// ===============================
function sanitize_input($data) { return trim($data); }
function validate_email($email) { return filter_var($email, FILTER_VALIDATE_EMAIL); }
function validate_phone($phone) { return preg_match('/^[0-9]{10}$/', $phone); }

if (!defined('BASE_URL')) {
    $configDir = str_replace('\\', '/', dirname(__FILE__));
    $docRoot   = str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']);
    $basePath  = rtrim(str_replace($docRoot, '', $configDir), '/');
    $scheme    = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    define('BASE_URL', $scheme . '://' . $_SERVER['HTTP_HOST'] . $basePath);
}

function redirect($url) {
    if (strpos($url, 'http') === 0) { header("Location: $url"); exit(); }
    if ($url[0] === '/')            { header("Location: $url"); exit(); }
    $callerDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_FILENAME']));
    $docRoot   = str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']);
    $callerWeb = rtrim(str_replace($docRoot, '', $callerDir), '/');
    $scheme    = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    header("Location: $scheme://{$_SERVER['HTTP_HOST']}$callerWeb/" . ltrim($url, '/'));
    exit();
}

function is_logged_in()       { return isset($_SESSION['customer_id']) && !empty($_SESSION['customer_id']); }
function is_admin_logged_in() { return isset($_SESSION['admin_id'])    && !empty($_SESSION['admin_id']); }
function require_admin()      { if (!is_admin_logged_in()) redirect('login.php'); }
function require_customer()   { if (!is_logged_in())       redirect('customer-login.php'); }
?>
