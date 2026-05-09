<?php
require_once 'config.php';

if (is_logged_in()) {
    redirect('customer/dashboard.php');
}

$error   = '';
$success = '';
$step    = isset($_SESSION['cust_reset_id']) ? 2 : 1;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // STEP 1: verify email
    if (isset($_POST['step']) && $_POST['step'] == 1) {
        $email = trim(mysqli_real_escape_string($conn, $_POST['email'] ?? ''));
        if (empty($email)) {
            $error = 'Please enter your registered email address.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Please enter a valid email address.';
        } else {
            $res = $conn->query("SELECT id, name FROM customers WHERE email='$email' LIMIT 1");
            if ($res && $res->num_rows > 0) {
                $cust = $res->fetch_assoc();
                $_SESSION['cust_reset_id']   = $cust['id'];
                $_SESSION['cust_reset_name'] = $cust['name'];
                $step    = 2;
                $success = 'Email verified! Now set your new password.';
            } else {
                $error = 'No account found with this email address.';
            }
        }
    }

    // STEP 2: reset password
    if (isset($_POST['step']) && $_POST['step'] == 2) {
        if (!isset($_SESSION['cust_reset_id'])) {
            $error = 'Session expired. Please start over.';
            $step  = 1;
        } else {
            $new_pass  = $_POST['new_password']     ?? '';
            $conf_pass = $_POST['confirm_password'] ?? '';

            if (empty($new_pass) || empty($conf_pass)) {
                $error = 'Please fill in both password fields.';
                $step  = 2;
            } elseif (strlen($new_pass) < 8) {
                $error = 'Password must be at least 8 characters.';
                $step  = 2;
            } elseif (!preg_match('/[A-Za-z]/', $new_pass) || !preg_match('/[0-9]/', $new_pass)) {
                $error = 'Password must contain at least one letter and one number.';
                $step  = 2;
            } elseif ($new_pass !== $conf_pass) {
                $error = 'Passwords do not match.';
                $step  = 2;
            } else {
                $cust_id = $_SESSION['cust_reset_id'];
                $hashed  = password_hash($new_pass, PASSWORD_BCRYPT);
                $stmt    = $conn->prepare("UPDATE customers SET password=? WHERE id=?");
                $stmt->bind_param("si", $hashed, $cust_id);
                if ($stmt->execute()) {
                    unset($_SESSION['cust_reset_id'], $_SESSION['cust_reset_name']);
                    $success = 'Password reset successful! Redirecting to login…';
                    echo '<script>setTimeout(()=>{ window.location.href="customer-login.php"; }, 2000);</script>';
                } else {
                    $error = 'Error updating password. Please try again.';
                    $step  = 2;
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - JourneyMitra</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    * { margin:0; padding:0; box-sizing:border-box; }
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        background-image: url('images/cbg.webp');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        background-repeat: no-repeat;
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }
    body::before {
        content: '';
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.45);
        pointer-events: none;
        z-index: 0;
    }
    .card { position: relative; z-index: 1; }
    .card {
        background: #fff;
        border-radius: 20px;
        padding: 48px 44px;
        width: 100%;
        max-width: 440px;
        box-shadow: 0 24px 64px rgba(0,0,0,0.18);
    }
    .logo {
        text-align: center;
        margin-bottom: 30px;
    }
    .logo-icon {
        width: 72px; height: 72px;
        background: linear-gradient(135deg, #ff6b35, #f7a240);
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        margin: 0 auto 14px;
        font-size: 30px; color: #fff;
    }
    .logo h2 { font-size: 22px; color: #1a1a2e; margin-bottom: 4px; }
    .logo p  { font-size: 13px; color: #888; }
    /* Steps */
    .steps { display: flex; gap: 0; margin-bottom: 28px; }
    .step-it {
        flex: 1; text-align: center; font-size: 12px;
        font-weight: 600; color: #ccc;
        padding-bottom: 8px; position: relative;
    }
    .step-it.active { color: #ff6b35; }
    .step-it::after {
        content: ''; display: block; height: 3px;
        background: #eee; border-radius: 3px; margin-top: 6px;
    }
    .step-it.active::after { background: #ff6b35; }
    /* Form */
    .form-group { margin-bottom: 20px; }
    .form-group label { display: block; font-weight: 600; font-size: 13px; color: #444; margin-bottom: 7px; }
    .form-group input {
        width: 100%; padding: 13px 15px;
        border: 2px solid #e8e8e8;
        border-radius: 10px; font-size: 15px;
        transition: border-color 0.3s, box-shadow 0.3s;
        outline: none;
    }
    .form-group input:focus {
        border-color: #ff6b35;
        box-shadow: 0 0 0 3px rgba(255,107,53,.12);
    }
    .input-error { border-color: #e74c3c !important; }
    .input-ok    { border-color: #27ae60 !important; }
    .field-error { font-size: 12px; color: #e74c3c; margin-top: 5px; display: none; }
    /* Password strength */
    .pw-strength-bar {
        height: 5px; border-radius: 3px;
        background: #eee; margin-top: 7px; overflow: hidden;
    }
    .pw-strength-fill {
        height: 100%; width: 0;
        border-radius: 3px;
        transition: width 0.3s, background 0.3s;
    }
    .pw-strength-label { font-size: 11px; color: #aaa; margin-top: 4px; }
    /* Alerts */
    .alert {
        padding: 14px 16px; border-radius: 10px;
        margin-bottom: 20px; font-size: 14px;
        display: flex; align-items: flex-start; gap: 10px;
    }
    .alert-error   { background: #fdf0f0; color: #c0392b; border: 1px solid #f5c6cb; }
    .alert-success { background: #f0fdf4; color: #27ae60; border: 1px solid #c3e6cb; }
    .alert i { margin-top: 2px; flex-shrink: 0; }
    /* Button */
    .btn-primary {
        width: 100%; padding: 14px;
        background: linear-gradient(135deg, #ff6b35, #f7a240);
        color: #fff; border: none;
        border-radius: 10px; font-size: 15px;
        font-weight: 700; cursor: pointer;
        transition: opacity 0.2s, transform 0.2s;
        letter-spacing: 0.3px;
    }
    .btn-primary:hover { opacity: 0.92; transform: translateY(-1px); }
    .back-link {
        text-align: center;
        margin-top: 18px;
        font-size: 13px;
        color: #888;
    }
    .back-link a { color: #ff6b35; font-weight: 600; text-decoration: none; }
    .back-link a:hover { text-decoration: underline; }
    @media (max-width: 480px) {
        .card { padding: 32px 22px; }
    }
    </style>
</head>
<body>
<div class="card">
    <div class="logo">
        <div class="logo-icon"><i class="fas fa-key"></i></div>
        <h2>Forgot Password</h2>
        <p><?= $step === 1 ? 'Enter your registered email to continue' : 'Set a strong new password' ?></p>
    </div>

    <!-- Steps indicator -->
    <div class="steps">
        <div class="step-it <?= $step >= 1 ? 'active' : '' ?>">① Verify Email</div>
        <div class="step-it <?= $step >= 2 ? 'active' : '' ?>">② New Password</div>
    </div>

    <?php if ($error): ?>
    <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
    <div class="alert alert-success"><i class="fas fa-check-circle"></i><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <?php if ($step === 1): ?>
    <!-- STEP 1: Email -->
    <form method="POST" action="" id="forgotStep1Form" novalidate>
        <input type="hidden" name="step" value="1">
        <div class="form-group">
            <label><i class="fas fa-envelope" style="color:#ff6b35;margin-right:6px;"></i>Registered Email</label>
            <input type="email" name="email" id="fp_email" placeholder="Enter your email address" autocomplete="email">
            <div class="field-error" id="fp_email_err"></div>
        </div>
        <button type="submit" class="btn-primary"><i class="fas fa-arrow-right"></i> Verify Email</button>
    </form>

    <?php else: ?>
    <!-- STEP 2: New password -->
    <form method="POST" action="" id="forgotStep2Form" novalidate>
        <input type="hidden" name="step" value="2">
        <div class="form-group">
            <label><i class="fas fa-lock" style="color:#ff6b35;margin-right:6px;"></i>New Password</label>
            <div style="position:relative;display:flex;align-items:center;"><input type="password" name="new_password" id="fp_newpass" placeholder="Min 8 chars, 1 letter + 1 number" style="padding-right:44px;width:100%;"><button type="button" onclick="toggleEye('fp_newpass',this)" tabindex="-1" style="position:absolute;right:12px;background:none;border:none;cursor:pointer;color:#94a3b8;font-size:15px;"><i class="fas fa-eye-slash"></i></button></div>
            <div class="pw-strength-bar"><div class="pw-strength-fill" id="fpStrengthFill"></div></div>
            <div class="pw-strength-label" id="fpStrengthLabel"></div>
            <div class="field-error" id="fp_newpass_err"></div>
        </div>
        <div class="form-group">
            <label><i class="fas fa-lock" style="color:#ff6b35;margin-right:6px;"></i>Confirm Password</label>
            <div style="position:relative;display:flex;align-items:center;"><input type="password" name="confirm_password" id="fp_confpass" placeholder="Re-enter your new password" style="padding-right:44px;width:100%;"><button type="button" onclick="toggleEye('fp_confpass',this)" tabindex="-1" style="position:absolute;right:12px;background:none;border:none;cursor:pointer;color:#94a3b8;font-size:15px;"><i class="fas fa-eye-slash"></i></button></div>
            <div class="field-error" id="fp_confpass_err"></div>
        </div>
        <button type="submit" class="btn-primary"><i class="fas fa-check"></i> Reset Password</button>
    </form>
    <?php endif; ?>

    <div class="back-link" style="text-align:center;margin-top:18px;display:flex;justify-content:center;gap:20px;flex-wrap:wrap;">
        <a href="customer-login.php" style="color:#ff6b35;font-size:13px;text-decoration:none;font-weight:600;">
            <i class="fas fa-arrow-left"></i> Back to Login
        </a>
        <a href="index.php" style="color:#888;font-size:13px;text-decoration:none;">
            <i class="fas fa-home"></i> Back to Home
        </a>
    </div>
</div>

<script>
// Step 1 validation
const form1 = document.getElementById('forgotStep1Form');
if (form1) {
    form1.addEventListener('submit', function(e) {
        const email = document.getElementById('fp_email');
        const err   = document.getElementById('fp_email_err');
        const val   = email.value.trim();
        const re    = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!val) {
            showErr(email, err, 'Email is required.'); e.preventDefault();
        } else if (!re.test(val)) {
            showErr(email, err, 'Enter a valid email address.'); e.preventDefault();
        } else {
            clearErr(email, err);
        }
    });
}

// Step 2 validation + strength bar
const form2 = document.getElementById('forgotStep2Form');
if (form2) {
    const np = document.getElementById('fp_newpass');
    const cp = document.getElementById('fp_confpass');
    const fill = document.getElementById('fpStrengthFill');
    const lbl  = document.getElementById('fpStrengthLabel');

    if (np) {
        np.addEventListener('input', function() {
            const v = this.value;
            let score = 0;
            if (v.length >= 8) score++;
            if (/[A-Za-z]/.test(v) && /[0-9]/.test(v)) score++;
            if (v.length >= 12) score++;
            if (/[^A-Za-z0-9]/.test(v)) score++;
            const levels = [
                {w:'0%',  c:'#e74c3c', t:''},
                {w:'25%', c:'#e74c3c', t:'Weak'},
                {w:'50%', c:'#f39c12', t:'Fair'},
                {w:'75%', c:'#2ecc71', t:'Good'},
                {w:'100%',c:'#27ae60', t:'Strong'},
            ];
            const l = levels[score];
            fill.style.width = l.w;
            fill.style.background = l.c;
            lbl.textContent = l.t;
            lbl.style.color = l.c;
        });
    }

    form2.addEventListener('submit', function(e) {
        let ok = true;
        const npv = np ? np.value : '';
        const cpv = cp ? cp.value : '';
        const npe = document.getElementById('fp_newpass_err');
        const cpe = document.getElementById('fp_confpass_err');

        if (!npv) {
            showErr(np, npe, 'Password is required.'); ok = false;
        } else if (npv.length < 8) {
            showErr(np, npe, 'At least 8 characters required.'); ok = false;
        } else if (!/[A-Za-z]/.test(npv) || !/[0-9]/.test(npv)) {
            showErr(np, npe, 'Must contain at least one letter and one number.'); ok = false;
        } else {
            clearErr(np, npe);
        }

        if (!cpv) {
            showErr(cp, cpe, 'Please confirm your password.'); ok = false;
        } else if (cpv !== npv) {
            showErr(cp, cpe, 'Passwords do not match.'); ok = false;
        } else {
            clearErr(cp, cpe);
        }

        if (!ok) e.preventDefault();
    });
}

function showErr(input, errEl, msg) {
    if (input) input.classList.add('input-error');
    if (errEl) { errEl.textContent = msg; errEl.style.display = 'block'; }
}
function clearErr(input, errEl) {
    if (input) { input.classList.remove('input-error'); input.classList.add('input-ok'); }
    if (errEl) { errEl.style.display = 'none'; }
}
</script>
<script>
function toggleEye(inputId, btn) {
    var inp = document.getElementById(inputId);
    var icon = btn.querySelector('i');
    if (!inp) return;
    if (inp.type === 'password') {
        inp.type = 'text';
        icon.classList.replace('fa-eye-slash', 'fa-eye');
    } else {
        inp.type = 'password';
        icon.classList.replace('fa-eye', 'fa-eye-slash');
    }
}
</script>
</body>
</html>
