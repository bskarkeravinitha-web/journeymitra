<?php
require_once 'config.php';
if (is_logged_in()) redirect('customer/dashboard.php');

$error = null; $success = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = mysqli_real_escape_string($conn, $_POST['name'] ?? '');
    $email    = mysqli_real_escape_string($conn, $_POST['email'] ?? '');
    $phone    = mysqli_real_escape_string($conn, $_POST['phone'] ?? '');
    $address  = mysqli_real_escape_string($conn, $_POST['address'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    if (empty($name)||empty($email)||empty($phone)||empty($address)||empty($password)||empty($confirm)) {
        $error = "All fields are required.";
    } elseif (!validate_email($email)) {
        $error = "Invalid email address.";
    } elseif (!validate_phone($phone)) {
        $error = "Phone number must be exactly 10 digits.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters.";
    } elseif ($password !== $confirm) {
        $error = "Passwords do not match.";
    } else {
        $check = mysqli_query($conn, "SELECT id FROM customers WHERE email='$email' OR phone='$phone' LIMIT 1");
        if ($check && mysqli_num_rows($check) > 0) {
            $error = "Email or phone already registered.";
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $insert = mysqli_query($conn, "INSERT INTO customers (name,email,phone,address,password) VALUES ('$name','$email','$phone','$address','$hashedPassword')");
            if ($insert) { $success = "Registration successful! Please login."; }
            else { $error = "Registration failed. Please try again."; }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account — JourneyMitra</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    :root {
        --orange: #FF6B35;
        --orange-dark: #e05a26;
        --navy: #1a1a2e;
        --navy2: #16213e;
        --gold: #f7a240;
        --bg: #f7f8fc;
        --white: #fff;
        --gray: #6b7280;
        --border: #e5e7eb;
        --input-bg: #f9fafb;
        --shadow: 0 20px 60px rgba(26,26,46,.13);
    }
    html, body { width: 100%; overflow-x: hidden; }
    body {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: 'DM Sans', sans-serif;
        background: url('images/cbg.webp') center/cover no-repeat fixed;
        overflow-x: hidden;
        padding: 24px;
        position: relative;
    }
    body::before {
        content: '';
        position: fixed;
        inset: 0;
        background: rgba(10, 12, 18, 0.55);
        z-index: 0;
    }
    /* ── Right panel ── */
    .reg-right {
        position: relative;
        z-index: 1;
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        min-height: 100vh;
        max-width: 100%;
    }
    .reg-card {
        background: var(--white);
        border-radius: 20px;
        padding: 34px 40px;
        width: 100%;
        max-width: 540px;
        box-shadow: var(--shadow);
    }
    .reg-card h1 {
        font-family: 'Playfair Display', serif;
        font-size: 28px; color: var(--navy);
        margin-bottom: 6px;
    }
    .reg-card .reg-subtitle {
        color: var(--gray); font-size: 14px; margin-bottom: 28px;
    }
    /* Alert */
    .reg-alert {
        display: flex; align-items: flex-start; gap: 10px;
        padding: 12px 16px; border-radius: 10px;
        font-size: 14px; margin-bottom: 20px; font-weight: 500;
    }
    .reg-alert.error { background: #fef2f2; color: #dc2626; border-left: 3px solid #dc2626; }
    .reg-alert.success { background: #f0fdf4; color: #16a34a; border-left: 3px solid #16a34a; }
    /* Form */
    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    .form-group { margin-bottom: 14px; }
    .phone-row {
        display: flex;
        align-items: stretch;
        gap: 0;
    }
    .form-group label {
        display: block; font-size: 13px; font-weight: 600;
        color: var(--navy); margin-bottom: 6px; letter-spacing: .02em;
    }
    .input-wrap { position: relative; display: flex; align-items: center; }
    .input-wrap i.lead { display: none; }  /* Remove icons from inputs */
    .input-wrap {
        border: 1.5px solid var(--border);
        border-radius: 10px;
        background: var(--input-bg);
        transition: border-color .2s, box-shadow .2s, background .2s;
    }
    .input-wrap input, .input-wrap textarea, .input-wrap select {
        flex: 1; border: none; outline: none; background: transparent;
        padding: 13px 16px; font-size: 14px; color: #1f2937; width: 100%;
    }
    .input-wrap textarea { resize: vertical; min-height: 80px; padding-top: 12px; }
    .input-wrap input:focus, .input-wrap textarea:focus { outline: none; }
    .input-wrap.has-eye input { padding-right: 40px; }
    .input-wrap:focus-within {
        border-color: var(--orange);
        box-shadow: 0 0 0 3px rgba(255,107,53,.12);
        background: #fff;
    }
    .phone-row .input-wrap { border-top-left-radius: 0; border-bottom-left-radius: 0; }
    .phone-prefix-box {
        border: 1.5px solid var(--border);
        border-right: none;
        border-radius: 10px 0 0 10px;
        padding: 0 10px;
        display: flex;
        align-items: center;
        background: #f3f4f6;
        font-size: 14px;
        color: #374151;
        font-weight: 600;
        white-space: nowrap;
    }
    /* Strength bar */
    .pw-strength { margin-top: 6px; }
    .pw-bar { height: 4px; background: #e5e7eb; border-radius: 4px; overflow: hidden; }
    .pw-bar-fill { height: 100%; width: 0; border-radius: 4px; transition: width .3s, background .3s; }
    .pw-label { font-size: 11px; color: var(--gray); margin-top: 3px; }
    /* Submit */
    .reg-btn {
        width: 100%; padding: 14px;
        background: linear-gradient(135deg, var(--orange), var(--gold));
        color: #fff; border: none; border-radius: 10px;
        font-family: 'DM Sans', sans-serif;
        font-size: 16px; font-weight: 700; cursor: pointer;
        letter-spacing: .02em; margin-top: 4px;
        transition: transform .15s, box-shadow .15s;
        box-shadow: 0 6px 24px rgba(255,107,53,.35);
    }
    .reg-btn:hover { transform: translateY(-2px); box-shadow: 0 10px 30px rgba(255,107,53,.4); }
    .reg-btn i { margin-right: 8px; }
    /* Footer links */
    .reg-links { text-align: center; margin-top: 14px; font-size: 14px; color: var(--gray); }
    .reg-links a { color: var(--orange); font-weight: 600; text-decoration: none; }
    .reg-links a:hover { text-decoration: underline; }
    .reg-divider { display: flex; align-items: center; gap: 10px; margin: 12px 0 4px; }
    .reg-divider span { color: #d1d5db; font-size: 12px; }
    .reg-divider::before, .reg-divider::after { content: ''; flex: 1; height: 1px; background: var(--border); }
    /* Mobile */
    @media (max-width: 900px) {
        .reg-right { padding: 20px 12px; }
        .reg-card { padding: 32px 22px; }
        .form-row { grid-template-columns: 1fr; }
    }
    </style>
</head>
<body>
<!-- ── Right form panel ── -->
<div class="reg-right">
    <div class="reg-card">
        <h1>Create Account</h1>
        <p class="reg-subtitle">Fill in your details to get started — it's free!</p>

        <?php if ($error): ?>
        <div class="reg-alert error"><i class="fas fa-exclamation-circle"></i><?= htmlspecialchars($error) ?></div>
        <?php elseif ($success): ?>
        <div class="reg-alert success"><i class="fas fa-check-circle"></i><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <form method="POST" action="customer-register.php" id="regForm" novalidate>
            <!-- Full Name -->
            <div class="form-group">
                <label>Full Name *</label>
                <div class="input-wrap">
                    <input type="text" name="name" id="reg_name" placeholder="Your full name" required autocomplete="name">
                </div>
                <div class="field-err" id="reg_name_err" style="color:#dc2626;font-size:12px;margin-top:4px;"></div>
            </div>

            <!-- Email + Phone row -->
            <div class="form-row">
                <div class="form-group">
                    <label>Email *</label>
                    <div class="input-wrap">
                        <input type="email" name="email" id="reg_email" placeholder="you@example.com" required autocomplete="email">
                    </div>
                    <div class="field-err" id="reg_email_err" style="color:#dc2626;font-size:12px;margin-top:4px;"></div>
                </div>
                <div class="form-group">
                    <label>Phone *</label>
                    <div class="phone-row">
                        <div class="phone-prefix-box">🇮🇳 +91</div>
                        <div class="input-wrap" style="flex:1;">
                            <input type="tel" name="phone" id="reg_phone" placeholder="10-digit mobile" maxlength="10" required autocomplete="tel">
                        </div>
                    </div>
                    <div class="field-err" id="reg_phone_err" style="color:#dc2626;font-size:12px;margin-top:4px;"></div>
                </div>
            </div>

            <!-- Password + Confirm row -->
            <div class="form-row">
                <div class="form-group">
                    <label>Password *</label>
                    <div class="input-wrap has-eye">
                        <input type="password" name="password" id="reg_password" placeholder="Min 8 characters" required autocomplete="new-password">
                        <button type="button" class="eye-btn" onclick="toggleEye('reg_password',this)"><i class="fas fa-eye-slash"></i></button>
                    </div>
                    <div class="field-err" id="reg_password_err" style="color:#dc2626;font-size:12px;margin-top:4px;"></div>
                </div>
                <div class="form-group">
                    <label>Confirm Password *</label>
                    <div class="input-wrap has-eye">
                        <input type="password" name="confirm_password" id="reg_confirm" placeholder="Re-enter password" required autocomplete="new-password">
                        <button type="button" class="eye-btn" onclick="toggleEye('reg_confirm',this)"><i class="fas fa-eye-slash"></i></button>
                    </div>
                    <div class="field-err" id="reg_confirm_err" style="color:#dc2626;font-size:12px;margin-top:4px;"></div>
                </div>
            </div>

            <!-- Address -->
            <div class="form-group">
                <label>Address *</label>
                <div class="input-wrap">
                    <textarea name="address" id="reg_address" placeholder="Your home / city address" required></textarea>
                </div>
                <div class="field-err" id="reg_address_err" style="color:#dc2626;font-size:12px;margin-top:4px;"></div>
            </div>

            <button type="submit" class="reg-btn"><i class="fas fa-user-plus"></i> Create My Account</button>
        </form>

        <div class="reg-links">
            Already have an account? <a href="customer-login.php">Sign In</a>
            <div class="reg-divider"><span>or</span></div>
            <a href="index.php">Back to Home</a>
        </div>
    </div>
</div>

<script>
function toggleEye(fieldId, btn) {
    var inp = document.getElementById(fieldId);
    var icon = btn.querySelector('i');
    if (inp.type === 'password') {
        inp.type = 'text';
        icon.className = 'fas fa-eye';
    } else {
        inp.type = 'password';
        icon.className = 'fas fa-eye-slash';
    }
}

// Password strength
document.getElementById('reg_password').addEventListener('input', function() {
    var v = this.value, bar = document.getElementById('reg_pw_bar'), lbl = document.getElementById('reg_pw_label');
    var score = 0;
    if (v.length >= 6) score++;
    if (v.length >= 10) score++;
    if (/[A-Z]/.test(v)) score++;
    if (/[0-9]/.test(v)) score++;
    if (/[^A-Za-z0-9]/.test(v)) score++;
    var levels = [
        {w:'20%',bg:'#ef4444',t:'Very Weak'},
        {w:'40%',bg:'#f97316',t:'Weak'},
        {w:'60%',bg:'#eab308',t:'Fair'},
        {w:'80%',bg:'#22c55e',t:'Strong'},
        {w:'100%',bg:'#16a34a',t:'Very Strong'},
    ];
    var lvl = levels[Math.max(0, score-1)] || levels[0];
    bar.style.width = v.length ? lvl.w : '0';
    bar.style.background = lvl.bg;
    lbl.textContent = v.length ? lvl.t : '';
    lbl.style.color = lvl.bg;
});

// Basic validation
document.getElementById('regForm').addEventListener('submit', function(e) {
    var ok = true;
    function err(id, msg) { document.getElementById(id).textContent = msg; ok = false; }
    function clr(id) { document.getElementById(id).textContent = ''; }

    var name = document.getElementById('reg_name').value.trim();
    var email = document.getElementById('reg_email').value.trim();
    var phone = document.getElementById('reg_phone').value.trim();
    var pw = document.getElementById('reg_password').value;
    var cp = document.getElementById('reg_confirm').value;
    var addr = document.getElementById('reg_address').value.trim();

    if (!name || name.length < 2) err('reg_name_err', 'Please enter your full name.'); else clr('reg_name_err');
    if (!email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) err('reg_email_err', 'Enter a valid email.'); else clr('reg_email_err');
    if (!phone || !/^[6-9]\d{9}$/.test(phone)) err('reg_phone_err', '10-digit mobile starting with 6-9.'); else clr('reg_phone_err');
    if (!pw || pw.length < 6) err('reg_password_err', 'Password must be at least 6 characters.'); else clr('reg_password_err');
    if (!cp || cp !== pw) err('reg_confirm_err', 'Passwords do not match.'); else clr('reg_confirm_err');
    if (!addr || addr.length < 5) err('reg_address_err', 'Please enter your address.'); else clr('reg_address_err');

    if (!ok) e.preventDefault();
});
</script>
</body>
</html>