<?php
require_once 'config.php';
if (is_logged_in()) redirect('customer/dashboard.php');

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = "Email and password are required.";
    } else {
        $em = mysqli_real_escape_string($conn, $email);
        $customer = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM customers WHERE email='$em' LIMIT 1"));
        if ($customer && password_verify($password, $customer['password'])) {
            $_SESSION['customer_id']    = $customer['id'];
            $_SESSION['customer_name']  = $customer['name'];
            $_SESSION['customer_email'] = $customer['email'];
            $redir = $_SESSION['redirect_after_login'] ?? 'customer/dashboard.php';
            unset($_SESSION['redirect_after_login']);
            redirect($redir);
        } else {
            $error = "Invalid email or password.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Login — JourneyMitra</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    body {
        min-height: 100vh;
        display: flex; align-items: center; justify-content: center;
        font-family: 'Segoe UI', system-ui, sans-serif;
        background: url('images/cbg.webp') center/cover no-repeat fixed;
        padding: 20px;
        overflow: hidden;
        position: relative;
    }
    body::before {
        content: '';
        position: fixed; inset: 0;
        background: rgba(0,0,0,0.52);
        z-index: 0;
    }
    .login-wrap {
        position: relative; z-index: 10;
        background: #fff;
        border-radius: 24px;
        box-shadow: 0 40px 100px rgba(0,0,0,0.6);
        width: 100%; max-width: 460px;
        padding: 48px 44px 40px;
    }
    .lh { text-align: center; margin-bottom: 32px; }
    .lh-icon {
        width: 62px; height: 62px; border-radius: 50%;
        background: linear-gradient(135deg,#FF6B35,#f7a240);
        display: flex; align-items: center; justify-content: center;
        margin: 0 auto 16px;
        font-size: 26px; color: #fff;
        box-shadow: 0 8px 24px rgba(255,107,53,0.4);
    }
    .lh h1 { font-size: 26px; color: #1a1a2e; font-weight: 800; margin-bottom: 6px; }
    .lh p  { font-size: 14px; color: #6b7280; }
    .err-box {
        background: #fef2f2; border: 1px solid #fecaca;
        color: #dc2626; border-radius: 10px;
        padding: 11px 14px; font-size: 13px;
        margin-bottom: 20px; display: flex; align-items: center; gap: 8px;
    }
    .fg { margin-bottom: 20px; }
    .fg label {
        display: block; font-size: 13px; font-weight: 600;
        color: #374151; margin-bottom: 8px;
        display: flex; align-items: center; gap: 7px;
    }
    .fg label i { color: #FF6B35; font-size: 13px; }
    .fg-input {
        display: flex; align-items: center;
        border: 1.5px solid #e5e7eb; border-radius: 12px;
        background: #f9fafb; overflow: hidden;
        transition: border-color .2s, box-shadow .2s;
    }
    .fg-input:focus-within {
        border-color: #FF6B35;
        box-shadow: 0 0 0 3px rgba(255,107,53,.12);
        background: #fff;
    }
    .fg-input input {
        flex: 1; border: none; outline: none; background: transparent;
        padding: 13px 16px; font-size: 15px; color: #1f2937;
    }
    .fg-input input::placeholder { color: #9ca3af; }
    .eye-btn {
        padding: 0 14px; background: none; border: none;
        cursor: pointer; color: #9ca3af; font-size: 16px;
        display: flex; align-items: center; transition: color .2s;
    }
    .eye-btn:hover { color: #FF6B35; }
    .ferr { font-size: 12px; color: #dc2626; margin-top: 5px; min-height: 17px; }
    .btn-login {
        width: 100%; padding: 14px;
        background: linear-gradient(135deg,#FF6B35,#f7a240);
        color: #fff; border: none; border-radius: 12px;
        font-size: 16px; font-weight: 700; cursor: pointer;
        display: flex; align-items: center; justify-content: center; gap: 8px;
        transition: transform .2s, box-shadow .2s; margin-top: 8px;
    }
    .btn-login:hover { transform: translateY(-2px); box-shadow: 0 10px 28px rgba(255,107,53,.45); }
    .divider { display: flex; align-items: center; gap: 12px; margin: 22px 0; }
    .divider hr { flex: 1; border: none; border-top: 1px solid #f3f4f6; }
    .divider span { font-size: 12px; color: #9ca3af; }
    .lf { text-align: center; }
    .lf p { font-size: 14px; color: #4b5563; margin-bottom: 14px; }
    .lf a.reg { color: #FF6B35; font-weight: 700; text-decoration: none; }
    .lf a.reg:hover { text-decoration: underline; }
    .lf-links { display: flex; justify-content: center; align-items: center; gap: 8px; }
    .lf-links a { color: #9ca3af; font-size: 13px; text-decoration: none; display: flex; align-items: center; gap: 4px; }
    .lf-links a:hover { color: #FF6B35; }
    .lf-links span { color: #e5e7eb; }
    </style>
</head>
<body>

<div class="login-wrap">
    <div class="lh">
        <div class="lh-icon"><i class="fas fa-user"></i></div>
        <h1>Customer Login</h1>
        <p>Access your bookings and profile</p>
    </div>

    <?php if ($error): ?>
    <div class="err-box"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" id="clForm" novalidate>
        <div class="fg">
            <label><i class="fas fa-envelope"></i> Email Address</label>
            <div class="fg-input">
                <input type="email" name="email" id="cl_email" placeholder="you@example.com" autocomplete="email" required>
            </div>
            <div class="ferr" id="cl_email_err"></div>
        </div>
        <div class="fg">
            <label><i class="fas fa-lock"></i> Password</label>
            <div class="fg-input">
                <input type="password" name="password" id="cl_pass" placeholder="Enter your password" autocomplete="current-password" required>
                <button type="button" class="eye-btn" onclick="togglePw('cl_pass',this)" tabindex="-1">
                    <i class="fas fa-eye-slash"></i>
                </button>
            </div>
            <div class="ferr" id="cl_pass_err"></div>
        </div>
        <button type="submit" class="btn-login"><i class="fas fa-sign-in-alt"></i> Login</button>
    </form>

    <div class="divider"><hr><span>or</span><hr></div>
    <div class="lf">
        <p>Don't have an account? <a href="customer-register.php" class="reg">Create account</a></p>
        <div class="lf-links">
            <a href="customer-forgot-password.php"><i class="fas fa-key"></i> Forgot Password?</a>
            <span>|</span>
            <a href="index.php"><i class="fas fa-home"></i> Back to Home</a>
        </div>
    </div>
</div>

<script>
function togglePw(id,btn){var i=document.getElementById(id),ic=btn.querySelector('i');if(i.type==='password'){i.type='text';ic.className='fas fa-eye';}else{i.type='password';ic.className='fas fa-eye-slash';}}
document.getElementById('clForm').addEventListener('submit',function(e){
    var ok=true;
    var em=document.getElementById('cl_email'),ep=document.getElementById('cl_email_err');
    var pm=document.getElementById('cl_pass'),pp=document.getElementById('cl_pass_err');
    if(!em.value.trim()||!em.value.includes('@')){ep.textContent='Enter a valid email.';ok=false;}else ep.textContent='';
    if(!pm.value.trim()){pp.textContent='Password is required.';ok=false;}else pp.textContent='';
    if(!ok)e.preventDefault();
});
</script>
</body>
</html>
