<?php
require_once '../config.php';
if(!is_admin_logged_in()) { redirect('login.php'); }

// Auto-add image2-5 columns if not exist
$conn->query("ALTER TABLE packages ADD COLUMN IF NOT EXISTS image2 VARCHAR(255) DEFAULT NULL");
$conn->query("ALTER TABLE packages ADD COLUMN IF NOT EXISTS image3 VARCHAR(255) DEFAULT NULL");
$conn->query("ALTER TABLE packages ADD COLUMN IF NOT EXISTS image4 VARCHAR(255) DEFAULT NULL");
$conn->query("ALTER TABLE packages ADD COLUMN IF NOT EXISTS image5 VARCHAR(255) DEFAULT NULL");

$error = ''; $success = '';

// Helper: upload one image slot
function uploadImg($fileKey, $uploadDir) {
    if (!isset($_FILES[$fileKey]) || $_FILES[$fileKey]['error'] !== 0) return null;
    $ext = strtolower(pathinfo($_FILES[$fileKey]['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ['jpg','jpeg','png','webp','gif'])) return null;
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
    $name = uniqid('pkg_') . '.' . $ext;
    return move_uploaded_file($_FILES[$fileKey]['tmp_name'], $uploadDir . $name) ? $name : null;
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    if(empty($_POST['region'])||empty($_POST['state'])||empty($_POST['place_category'])||
       empty($_POST['place_name'])||empty($_POST['package_name'])||empty($_POST['description'])||
       empty($_POST['duration'])||empty($_POST['price'])||empty($_POST['status'])) {
        $error = 'All fields marked with * are required';
    } else {
        $region         = sanitize_input($_POST['region']);
        $state          = sanitize_input($_POST['state']);
        $place_category = sanitize_input($_POST['place_category']);
        $place_name     = sanitize_input($_POST['place_name']);
        $package_name   = sanitize_input($_POST['package_name']);
        $description    = sanitize_input($_POST['description']);
        $duration       = sanitize_input($_POST['duration']);
        $price          = (float)$_POST['price'];
        $highlights     = sanitize_input($_POST['highlights']);
        $inclusions     = sanitize_input($_POST['inclusions']);
        $exclusions     = sanitize_input($_POST['exclusions']);
        $status         = sanitize_input($_POST['status']);

        if($price <= 0) { $error = 'Price must be greater than 0'; }
        else {
            $uploadDir = "../images/packages/";
            $image  = uploadImg('image',  $uploadDir) ?? 'default.jpg';
            $image2 = uploadImg('image2', $uploadDir);
            $image3 = uploadImg('image3', $uploadDir);
            $image4 = uploadImg('image4', $uploadDir);
            $image5 = uploadImg('image5', $uploadDir);

            $stmt = $conn->prepare(
                "INSERT INTO packages (region,state,place_category,place_name,package_name,description,
                 duration,price,image,image2,image3,image4,image5,highlights,inclusions,exclusions,status)
                 VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)"
            );
            if (!$stmt) { $error = 'DB error: '.$conn->error; }
            else {
                $stmt->bind_param("sssssssdsssssssss",
                    $region,$state,$place_category,$place_name,$package_name,$description,
                    $duration,$price,$image,$image2,$image3,$image4,$image5,
                    $highlights,$inclusions,$exclusions,$status);
                if($stmt->execute()) {
                    $success = "Package added successfully!";
                    echo '<script>setTimeout(()=>window.location.href="packages.php",1000);</script>';
                } else { $error = 'Error: '.$stmt->error; }
                $stmt->close();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Add Package - Admin</title>
<link rel="stylesheet" href="../css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
    .admin-container { display: flex; min-height: 100vh; }
    .admin-sidebar { width: 250px; background: #1a1a2e; color: #fff; min-height: 100vh; flex-shrink: 0; position: sticky; top: 0; height: 100vh; overflow-y: auto; }
    .admin-header { padding: 25px 20px; background: rgba(255,107,53,0.1); border-bottom: 2px solid var(--primary-color); }
    .admin-header h3 { color: #fff; font-size: 16px; }
    .admin-menu { list-style: none; padding: 20px 0; }
    .admin-menu li a { display: flex; align-items: center; padding: 15px 25px; color: #fff; text-decoration: none; transition: all 0.3s; border-left: 3px solid transparent; font-size: 14px; }
    .admin-menu li a:hover, .admin-menu li a.active { background: rgba(255,107,53,0.1); border-left-color: var(--primary-color); color: #ff6b35; }
    .admin-menu li a i { margin-right: 10px; width: 20px; }
    .admin-content { flex: 1; background: #f5f6fa; overflow-y: auto; }
    .admin-topbar { background: #fff; padding: 20px 30px; box-shadow: 0 2px 10px rgba(0,0,0,.1); display: flex; justify-content: space-between; align-items: center; }
    .admin-main { padding: 30px; max-width: 1000px; }
    .form-card { background: #fff; padding: 40px; border-radius: 10px; box-shadow: 0 2px 15px rgba(0,0,0,.08); }
    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
    .form-group { margin-bottom: 20px; }
    .form-group label { display: block; margin-bottom: 8px; font-weight: 600; color: var(--dark-color); }
    .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px; font-size: 14px; }
    .form-group textarea { resize: vertical; }
    .help-text { font-size: 13px; color: #666; margin-top: 5px; }</style>
</head>
<body>
<div class="admin-container">
    <?php include 'sidebar.php'; ?>
    <div class="admin-content">
        <div class="admin-topbar">
            <h2>Add New Package</h2>
            <a href="packages.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back</a>
        </div>
        <div class="admin-main">
            <div class="form-card">
                <?php if($error): ?><div style="background:#f8d7da;color:#721c24;padding:15px;border-radius:5px;margin-bottom:20px;"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?></div><?php endif; ?>
                <?php if($success): ?><div style="background:#d4edda;color:#155724;padding:15px;border-radius:5px;margin-bottom:20px;"><i class="fas fa-check-circle"></i> <?= htmlspecialchars($success) ?></div><?php endif; ?>

                <form method="POST" enctype="multipart/form-data">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Region *</label>
                            <select name="region" id="addRegion" required onchange="updateStatesAdd()">
                                <option value="">Select Region</option>
                                <option value="West India">West India</option>
                                <option value="North India">North India</option>
                                <option value="South India">South India</option>
                                <option value="East India">East India</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>State *</label>
                            <select name="state" id="addState" required>
                                <option value="">First select region</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Place Category *</label>
                            <select name="place_category" required>
                                <option value="">Select Category</option>
                                <?php foreach(['Ancient Temples','Historical','Coastal Getaways','Wildlife','Natural Beauty','Culture','Mountains','Beaches'] as $cat): ?>
                                <option value="<?= $cat ?>"><?= $cat ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Place Name *</label>
                            <input type="text" name="place_name" required placeholder="e.g., Somnath, Manali">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Package Name *</label>
                        <input type="text" name="package_name" required placeholder="e.g., Divine Somnath Temple Tour">
                    </div>
                    <div class="form-group">
                        <label>Description *</label>
                        <textarea name="description" rows="4" required placeholder="Describe the package..."></textarea>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Duration *</label>
                            <input type="text" name="duration" required placeholder="e.g., 3 Days / 2 Nights">
                        </div>
                        <div class="form-group">
                            <label>Price (₹) *</label>
                            <input type="number" name="price" step="0.01" required placeholder="e.g., 9999">
                        </div>
                    </div>

                    <!-- 5 Image Slots -->
                    <div class="form-group">
                        <label><i class="fas fa-images" style="color:var(--primary-color);"></i> Package Photos</label>
                        <div class="img-grid">
                            <?php
                            $slots = ['Image 1 (Main)*','Image 2','Image 3','Image 4','Image 5'];
                            foreach($slots as $i => $label):
                                $n = $i + 1;
                                $key = $n === 1 ? 'image' : "image$n";
                                $req = $n === 1 ? 'required' : '';
                            ?>
                            <div class="img-slot">
                                <div class="img-slot-num <?= $n===1?'required':'optional' ?>"><?= $n ?></div>
                                <label><?= $label ?></label>
                                <img class="img-preview" id="prev<?= $n ?>" src="" alt="">
                                <input type="file" name="<?= $key ?>" accept="image/*" <?= $req ?>
                                       onchange="previewImg(this,'prev<?= $n ?>')">
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="help-text"><i class="fas fa-info-circle"></i> Image 1 is required (main/cover). Images 2–5 are optional extra photos for the slider.</div>
                    </div>

                    <div class="form-group">
                        <label>Highlights</label>
                        <textarea name="highlights" rows="3" placeholder="Separate with | e.g., Visit Temple|Beach Tour|Local Shopping"></textarea>
                        <div class="help-text">Separate items with | (pipe symbol)</div>
                    </div>
                    <div class="form-group">
                        <label>Inclusions</label>
                        <textarea name="inclusions" rows="3" placeholder="e.g., Hotel Stay|Breakfast|Transport"></textarea>
                        <div class="help-text">Separate items with | (pipe symbol)</div>
                    </div>
                    <div class="form-group">
                        <label>Exclusions</label>
                        <textarea name="exclusions" rows="3" placeholder="e.g., Lunch|Dinner|Entry Fees"></textarea>
                        <div class="help-text">Separate items with | (pipe symbol)</div>
                    </div>
                    <div class="form-group">
                        <label>Status *</label>
                        <select name="status" required>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width:100%;padding:15px;font-size:16px;">
                        <i class="fas fa-save"></i> Add Package
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
const statesByRegion = {
    'West India':  ['Gujarat','Rajasthan','Maharashtra','Goa'],
    'North India': ['Punjab','Haryana','Uttar Pradesh','Himachal Pradesh','Uttarakhand','Jammu and Kashmir'],
    'South India': ['Tamil Nadu','Karnataka','Kerala','Andhra Pradesh','Telangana'],
    'East India':  ['Odisha','West Bengal','Bihar','Assam','Sikkim']
};
function updateStatesAdd() {
    const region = document.getElementById('addRegion').value;
    const sel = document.getElementById('addState');
    sel.innerHTML = '<option value="">Select State</option>';
    (statesByRegion[region] || []).forEach(s => {
        const o = document.createElement('option'); o.value = s; o.textContent = s; sel.appendChild(o);
    });
}
function previewImg(input, previewId) {
    const img = document.getElementById(previewId);
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => { img.src = e.target.result; img.style.display = 'block'; };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
</body>
</html>
