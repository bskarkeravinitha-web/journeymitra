<?php
require_once '../config.php';

if(!is_logged_in()) {
    redirect('../customer-login.php');
}

$customer_id = $_SESSION['customer_id'];

// Get customer data
$customer_query = "SELECT * FROM customers WHERE id = $customer_id";
$customer = $conn->query($customer_query)->fetch_assoc();

// Handle profile update
if(isset($_POST['update_profile'])) {
    $name = sanitize_input($_POST['name']);
    $email = sanitize_input($_POST['email']);
    $phone = sanitize_input($_POST['phone']);
    $address = sanitize_input($_POST['address']);
    
    if(!validate_email($email)) {
        $error = "Invalid email format";
    } elseif(!validate_phone($phone)) {
        $error = "Phone must be 10 digits";
    } else {
        $update_query = "UPDATE customers SET name=?, email=?, phone=?, address=? WHERE id=?";
        $stmt = $conn->prepare($update_query);
        $stmt->bind_param("ssssi", $name, $email, $phone, $address, $customer_id);
        
        if($stmt->execute()) {
            $_SESSION['customer_name'] = $name;
            $_SESSION['customer_email'] = $email;
            $success = "Profile updated successfully!";
            $customer = $conn->query($customer_query)->fetch_assoc();
        } else {
            $error = "Error updating profile";
        }
    }
}

// Handle password change
if(isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    if(!password_verify($current_password, $customer['password'])) {
        $pwd_error = "Current password is incorrect";
    } elseif($new_password != $confirm_password) {
        $pwd_error = "New passwords do not match";
    } elseif(strlen($new_password) < 6) {
        $pwd_error = "Password must be at least 6 characters";
    } else {
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $update_query = "UPDATE customers SET password=? WHERE id=?";
        $stmt = $conn->prepare($update_query);
        $stmt->bind_param("si", $hashed_password, $customer_id);
        
        if($stmt->execute()) {
            $pwd_success = "Password changed successfully!";
        } else {
            $pwd_error = "Error changing password";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - JourneyMitra</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    .customer-container { display: flex; min-height: calc(100vh - 200px); background: var(--light-color); }
    .customer-sidebar { width: 260px; background: #fff; padding: 30px 0; box-shadow: 2px 0 10px rgba(0,0,0,0.05); }
    .customer-profile { text-align: center; padding: 0 20px 30px; border-bottom: 1px solid #eee; }
    .profile-avatar { width: 80px; height: 80px; background: var(--primary-color); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px; color: #fff; font-size: 32px; }
    .customer-menu { list-style: none; padding: 20px 0; }
    .customer-menu li a { display: block; padding: 12px 25px; color: var(--dark-color); text-decoration: none; transition: all 0.3s; }
    .customer-menu li a:hover, .customer-menu li a.active { background: var(--light-color); color: var(--primary-color); border-left: 3px solid var(--primary-color); }
    .customer-menu li a i { margin-right: 10px; width: 20px; }
    .customer-main { flex: 1; padding: 30px; max-width: 800px; }
    .profile-section { background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); margin-bottom: 30px; }
    .section-title { font-size: 20px; color: var(--dark-color); margin-bottom: 20px; padding-bottom: 15px; border-bottom: 2px solid var(--light-color); }
    .alert-success { background: #d4edda; color: #155724; padding: 12px; border-radius: 5px; margin-bottom: 20px; border: 1px solid #c3e6cb; }
    .alert-error { background: #f8d7da; color: #721c24; padding: 12px; border-radius: 5px; margin-bottom: 20px; border: 1px solid #f5c6cb; }
    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
    @media (max-width: 768px) {
        .customer-container { flex-direction: column; }
        .customer-sidebar { width: 100%; }
        .form-row { grid-template-columns: 1fr; }
    }
    </style>
</head>
<body>
    <?php include '../includes/header.php'; ?>
    
    <div class="customer-container">
        <!-- Mobile sidebar toggle -->
        <div class="customer-topbar-mobile">
            <span class="page-label"><i class="fas fa-user-edit" style="color:var(--primary-color);"></i> My Profile</span>
            <button class="sidebar-toggle-btn" onclick="openSidebar()">
                <i class="fas fa-bars"></i>
            </button>
        </div>

        <?php include 'sidebar.php'; ?>

        <main class="customer-main">
            <h1 style="margin-bottom: 30px;"><i class="fas fa-user-edit"></i> My Profile</h1>

            <!-- Profile Information -->
            <div class="profile-section">
                <h2 class="section-title">Profile Information</h2>
                
                <?php if(isset($success)): ?>
                <div class="alert-success"><i class="fas fa-check-circle"></i> <?= $success ?></div>
                <?php endif; ?>
                
                <?php if(isset($error)): ?>
                <div class="alert-error"><i class="fas fa-exclamation-circle"></i> <?= $error ?></div>
                <?php endif; ?>
                
                <form method="POST" action="" id="profileForm" novalidate>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Full Name *</label>
                            <input type="text" name="name" id="pf_name" value="<?= htmlspecialchars($customer['name']) ?>" placeholder="Your full name">
                            <div class="field-error" id="pf_name_err"><i class="fas fa-exclamation-circle"></i> <span></span></div>
                        </div>
                        <div class="form-group">
                            <label>Email Address *</label>
                            <input type="email" name="email" id="pf_email" value="<?= htmlspecialchars($customer['email']) ?>" placeholder="you@example.com">
                            <div class="field-error" id="pf_email_err"><i class="fas fa-exclamation-circle"></i> <span></span></div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Phone Number *</label>
                        <div class="phone-wrap" id="pf_phone_wrap">
                            <span class="phone-prefix">🇮🇳 +91</span>
                            <input type="tel" name="phone" id="pf_phone" maxlength="10"
                                   value="<?= htmlspecialchars($customer['phone']) ?>" placeholder="10-digit mobile">
                        </div>
                        <div class="field-error" id="pf_phone_err"><i class="fas fa-exclamation-circle"></i> <span></span></div>
                    </div>
                    
                    <div class="form-group">
                        <label>Address</label>
                        <textarea name="address" rows="3"><?= htmlspecialchars($customer['address']) ?></textarea>
                    </div>
                    
                    <button type="submit" name="update_profile" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update Profile
                    </button>
                </form>
            </div>

            <!-- Change Password -->
            <div class="profile-section">
                <h2 class="section-title">Change Password</h2>
                
                <?php if(isset($pwd_success)): ?>
                <div class="alert-success"><i class="fas fa-check-circle"></i> <?= $pwd_success ?></div>
                <?php endif; ?>
                
                <?php if(isset($pwd_error)): ?>
                <div class="alert-error"><i class="fas fa-exclamation-circle"></i> <?= $pwd_error ?></div>
                <?php endif; ?>
                
                <form method="POST" action="" id="passwordForm" novalidate>
                    <div class="form-group">
                        <label>Current Password *</label>
                        <div style="position:relative;display:flex;align-items:center;"><input type="password" name="current_password" id="pf_curpass" placeholder="Enter current password" style="padding-right:44px;width:100%;"><button type="button" onclick="toggleEye('pf_curpass',this)" tabindex="-1" style="position:absolute;right:12px;background:none;border:none;cursor:pointer;color:#94a3b8;font-size:15px;"><i class="fas fa-eye-slash"></i></button></div>
                        <div class="field-error" id="pf_curpass_err"><i class="fas fa-exclamation-circle"></i> <span></span></div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>New Password *</label>
                            <div style="position:relative;display:flex;align-items:center;"><input type="password" name="new_password" id="pf_newpass" placeholder="Min 8 characters" style="padding-right:44px;width:100%;"><button type="button" onclick="toggleEye('pf_newpass',this)" tabindex="-1" style="position:absolute;right:12px;background:none;border:none;cursor:pointer;color:#94a3b8;font-size:15px;"><i class="fas fa-eye-slash"></i></button></div>
                            <div class="pw-strength-bar" id="pf_pw_bar"></div>
                            <div class="pw-strength-label" id="pf_pw_label"></div>
                            <div class="field-error" id="pf_newpass_err"><i class="fas fa-exclamation-circle"></i> <span></span></div>
                        </div>
                        <div class="form-group">
                            <label>Confirm New Password *</label>
                            <div style="position:relative;display:flex;align-items:center;"><input type="password" name="confirm_password" id="pf_cpass" placeholder="Confirm new password" style="padding-right:44px;width:100%;"><button type="button" onclick="toggleEye('pf_cpass',this)" tabindex="-1" style="position:absolute;right:12px;background:none;border:none;cursor:pointer;color:#94a3b8;font-size:15px;"><i class="fas fa-eye-slash"></i></button></div>
                            <div class="field-error" id="pf_cpass_err"><i class="fas fa-exclamation-circle"></i> <span></span></div>
                        </div>
                    </div>
                    
                    <button type="submit" name="change_password" class="btn btn-primary">
                        <i class="fas fa-key"></i> Change Password
                    </button>
                </form>
            </div>

            <!-- Account Information -->
            <div class="profile-section">
                <h2 class="section-title">Account Information</h2>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div>
                        <p style="color: #666; margin-bottom: 5px;">Member Since</p>
                        <p style="font-weight: 600;"><?= date('d M, Y', strtotime($customer['created_at'])) ?></p>
                    </div>
                    <div>
                        <p style="color: #666; margin-bottom: 5px;">Customer ID</p>
                        <p style="font-weight: 600;">#<?= $customer['id'] ?></p>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <?php include '../includes/footer.php'; ?>
    
    <script src="../js/main.js"></script>

<script>
function openSidebar() {
    document.getElementById('customerSidebar').classList.add('active');
    document.getElementById('sidebarOverlay').classList.add('active');
    document.body.style.overflow = 'hidden';
}
function closeSidebar() {
    document.getElementById('customerSidebar').classList.remove('active');
    document.getElementById('sidebarOverlay').classList.remove('active');
    document.body.style.overflow = '';
}
</script>

<script>
function toggleEye(fieldId, btn) {
    var inp = document.getElementById(fieldId);
    var icon = btn.querySelector('i');
    if (inp.type === 'password') { inp.type='text'; icon.className='fas fa-eye'; }
    else { inp.type='password'; icon.className='fas fa-eye-slash'; }
}
</script>
</body>
</html>