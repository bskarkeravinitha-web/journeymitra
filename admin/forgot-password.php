<?php
session_start();
require_once '../config.php';

if (isset($_SESSION['admin_id']) && !empty($_SESSION['admin_id'])) {
    header('Location: dashboard.php');
    exit();
}

$error   = '';
$success = '';
$step    = isset($_SESSION['admin_reset_id']) ? 2 : 1;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // STEP 1 — verify username
    if (isset($_POST['step']) && $_POST['step'] == 1) {
        $username = trim(mysqli_real_escape_string($conn, $_POST['username'] ?? ''));

        if (empty($username)) {
            $error = 'Please enter your admin username.';
        } elseif (strlen($username) < 3) {
            $error = 'Username must be at least 3 characters.';
        } else {
            $res = $conn->query("SELECT id, username FROM admin WHERE username='$username' LIMIT 1");
            if ($res && $res->num_rows > 0) {
                $admin = $res->fetch_assoc();
                $_SESSION['admin_reset_id']   = $admin['id'];
                $_SESSION['admin_reset_user'] = $admin['username'];
                $step    = 2;
                $success = 'Username verified! Now set your new password.';
            } else {
                $error = 'No admin account found with this username.';
            }
        }
    }

    // STEP 2 — reset password
    if (isset($_POST['step']) && $_POST['step'] == 2) {
        if (!isset($_SESSION['admin_reset_id'])) {
            $error = 'Session expired. Please start over.';
            $step  = 1;
        } else {
            $new_pass  = trim($_POST['new_password']     ?? '');
            $conf_pass = trim($_POST['confirm_password'] ?? '');

            if (empty($new_pass) || empty($conf_pass)) {
                $error = 'Please fill in both fields.';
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
                $admin_id = $_SESSION['admin_reset_id'];
                $hashed   = password_hash($new_pass, PASSWORD_BCRYPT);
                $stmt     = $conn->prepare("UPDATE admin SET password=? WHERE id=?");
                $stmt->bind_param("si", $hashed, $admin_id);
                if ($stmt->execute()) {
                    unset($_SESSION['admin_reset_id'], $_SESSION['admin_reset_user']);
                    $success = 'Password reset successful! Redirecting to login…';
                    echo '<script>setTimeout(()=>{ window.location.href="login.php"; }, 2000);</script>';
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
    <title>Reset Password - Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    * { margin:0; padding:0; box-sizing:border-box; }
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-image: url('../images/abg.jpg');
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
        background: rgba(0, 0, 0, 0.5);
        pointer-events: none;
        z-index: 0;
    }
    .card { position: relative; z-index: 1; }
    .card {
        background:#fff;
        border-radius:16px;
        padding:46px 42px;
        width:100%;
        max-width:430px;
        box-shadow:0 20px 60px rgba(0,0,0,0.3);
    }
    .logo { text-align:center; margin-bottom:28px; }
    .logo-icon { width:72px; height:72px; background:#FF6B35; border-radius:50%;
        display:flex; align-items:center; justify-content:center;
        margin:0 auto 14px; font-size:32px; color:#fff; }
    .logo h2 { font-size:24px; color:#1a1a2e; }
    .logo p  { font-size:13px; color:#888; margin-top:4px; }
    .steps { display:flex; margin-bottom:26px; }
    .step-it { flex:1; text-align:center; font-size:12px; font-weight:600; color:#ccc; padding-bottom:8px; position:relative; }
    .step-it.active { color:#FF6B35; }
    .step-it::after { content:''; display:block; height:3px; background:#eee; border-radius:3px; margin-top:6px; }
    .step-it.active::after { background:#FF6B35; }
    .form-group { margin-bottom:20px; }
    .form-group label { display:block; font-weight:600; font-size:13px; color:#444; margin-bottom:7px; }
    .form-group input { width:100%; padding:13px 14px; border:2px solid #e8e8e8; border-radius:9px; font-size:15px; transition:border-color 0.3s; }
    .form-group input:focus { outline:none; border-color:#FF6B35; box-shadow:0 0 0 3px rgba(255,107,53,.1); }
    .field-error { display:none; font-size:12px; color:#e74c3c; margin-top:5px; }
    .input-error { border-color:#e74c3c !important; }
    .btn-reset { width:100%; padding:14px; background:#FF6B35; color:#fff; border:none; border-radius:9px;
        font-size:16px; font-weight:700; cursor:pointer; transition:all 0.3s; }
    .btn-reset:hover { background:#e55a2b; transform:translateY(-2px); box-shadow:0 6px 20px rgba(255,107,53,.3); }
    .msg-err { background:#fff0f0; border:1px solid #fcc; color:#c33; padding:12px; border-radius:8px; font-size:14px; margin-bottom:18px; }
    .msg-ok  { background:#d4edda; border:1px solid #c3e6cb; color:#155724; padding:12px; border-radius:8px; font-size:14px; margin-bottom:18px; }
    .pw-bar { height:5px; background:#eee; border-radius:3px; margin-top:7px; overflow:hidden; }
    .pw-fill { height:100%; width:0; border-radius:3px; transition:width .3s,background .3s; }
    .pw-lbl  { font-size:11px; margin-top:4px; }
    .back-link { display:block; text-align:center; margin-top:18px; color:#667eea; font-size:14px; text-decoration:none; }
    .back-link:hover { text-decoration:underline; }
    @media(max-width:480px){ .card{ padding:28px 18px; } }
    </style>
</head>
<body>
<div class="card">
    <div class="logo">
        <div class="logo-icon">🔐</div>
        <h2>Reset Admin Password</h2>
        <p>Verify your username to reset access</p>
    </div>

    <div class="steps">
        <div class="step-it <?= $step == 1 ? 'active' : '' ?>">Step 1: Username</div>
        <div class="step-it <?= $step == 2 ? 'active' : '' ?>">Step 2: New Password</div>
    </div>

    <?php if ($error):  ?><div class="msg-err">⚠️ <?= htmlspecialchars($error) ?></div><?php endif; ?>
    <?php if ($success):?><div class="msg-ok">✓ <?= htmlspecialchars($success) ?></div><?php endif; ?>

    <?php if ($step == 1): ?>
    <form method="POST" id="adminFpForm1" novalidate>
        <input type="hidden" name="step" value="1">
        <div class="form-group">
            <label><i class="fas fa-user-shield" style="color:#FF6B35;"></i> Admin Username</label>
            <input type="text" name="username" id="fp_uname" placeholder="Enter your admin username" autofocus autocomplete="username">
            <div class="field-error" id="fp_uname_err"></div>
        </div>
        <button type="submit" class="btn-reset"><i class="fas fa-arrow-right"></i> Verify &amp; Continue</button>
    </form>

    <?php elseif ($step == 2): ?>
    <form method="POST" id="adminFpForm2" novalidate>
        <input type="hidden" name="step" value="2">
        <div class="form-group">
            <label><i class="fas fa-lock" style="color:#FF6B35;"></i> New Password</label>
            <input type="password" name="new_password" id="fp_np" placeholder="Min 8 chars, letter + number">
            <div class="pw-bar"><div class="pw-fill" id="pwFill"></div></div>
            <div class="pw-lbl" id="pwLbl"></div>
            <div class="field-error" id="fp_np_err"></div>
        </div>
        <div class="form-group">
            <label><i class="fas fa-lock" style="color:#FF6B35;"></i> Confirm Password</label>
            <input type="password" name="confirm_password" id="fp_cp" placeholder="Repeat new password">
            <div class="field-error" id="fp_cp_err"></div>
        </div>
        <button type="submit" class="btn-reset"><i class="fas fa-save"></i> Reset Password</button>
    </form>
    <?php endif; ?>

    <a href="login.php" class="back-link"><i class="fas fa-arrow-left"></i> Back to Login</a>
</div>

<script>
// Step 1: username validation
const f1 = document.getElementById('adminFpForm1');
if (f1) {
    f1.addEventListener('submit', e => {
        const el = document.getElementById('fp_uname');
        const err = document.getElementById('fp_uname_err');
        err.style.display = 'none'; el.classList.remove('input-error');
        if (el.value.trim().length < 3) {
            e.preventDefault();
            err.textContent = 'Username must be at least 3 characters.';
            err.style.display = 'block';
            el.classList.add('input-error');
        }
    });
}

// Step 2: password strength + validation
const npEl = document.getElementById('fp_np');
if (npEl) {
    npEl.addEventListener('input', function() {
        const v = this.value;
        let score = 0;
        if (v.length >= 8) score++;
        if (/[A-Za-z]/.test(v)) score++;
        if (/[0-9]/.test(v)) score++;
        if (/[^A-Za-z0-9]/.test(v)) score++;
        const fill = document.getElementById('pwFill');
        const lbl  = document.getElementById('pwLbl');
        const clrs = ['','#e74c3c','#f39c12','#3498db','#27ae60'];
        const lbls = ['','Weak','Fair','Good','Strong'];
        fill.style.width   = (score * 25) + '%';
        fill.style.background = clrs[score] || '#eee';
        lbl.textContent = score > 0 ? lbls[score] : '';
        lbl.style.color = clrs[score] || '#999';
    });
}
const f2 = document.getElementById('adminFpForm2');
if (f2) {
    f2.addEventListener('submit', e => {
        let ok = true;
        const nv = document.getElementById('fp_np').value;
        const cv = document.getElementById('fp_cp').value;
        const ne = document.getElementById('fp_np_err');
        const ce = document.getElementById('fp_cp_err');
        [ne, ce].forEach(x => { x.style.display='none'; });
        [document.getElementById('fp_np'), document.getElementById('fp_cp')].forEach(x => x.classList.remove('input-error'));
        if (nv.length < 8 || !/[A-Za-z]/.test(nv) || !/[0-9]/.test(nv)) {
            ne.textContent = 'Min 8 characters with at least one letter and one number.';
            ne.style.display = 'block';
            document.getElementById('fp_np').classList.add('input-error');
            ok = false;
        }
        if (nv !== cv) {
            ce.textContent = 'Passwords do not match.';
            ce.style.display = 'block';
            document.getElementById('fp_cp').classList.add('input-error');
            ok = false;
        }
        if (!ok) e.preventDefault();
    });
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
