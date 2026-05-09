<?php
require_once '../config.php';
if(!isset($_SESSION['admin_id'])||empty($_SESSION['admin_id'])) { redirect('login.php'); }
if(!isset($_GET['id'])) { redirect('packages.php'); }

// Auto-add image columns
$conn->query("ALTER TABLE packages ADD COLUMN IF NOT EXISTS image2 VARCHAR(255) DEFAULT NULL");
$conn->query("ALTER TABLE packages ADD COLUMN IF NOT EXISTS image3 VARCHAR(255) DEFAULT NULL");
$conn->query("ALTER TABLE packages ADD COLUMN IF NOT EXISTS image4 VARCHAR(255) DEFAULT NULL");
$conn->query("ALTER TABLE packages ADD COLUMN IF NOT EXISTS image5 VARCHAR(255) DEFAULT NULL");

$package_id = (int)$_GET['id'];
$stmt = $conn->prepare("SELECT * FROM packages WHERE id=?");
$stmt->bind_param("i",$package_id);
$stmt->execute();
$package = $stmt->get_result()->fetch_assoc();
$stmt->close();
if(!$package) { redirect('packages.php'); }

$error=''; $success='';

function uploadImg($fileKey,$uploadDir) {
    if(!isset($_FILES[$fileKey])||$_FILES[$fileKey]['error']!==0) return null;
    $ext=strtolower(pathinfo($_FILES[$fileKey]['name'],PATHINFO_EXTENSION));
    if(!in_array($ext,['jpg','jpeg','png','webp','gif'])) return null;
    if(!is_dir($uploadDir)) mkdir($uploadDir,0755,true);
    $name=uniqid('pkg_').'.'.$ext;
    return move_uploaded_file($_FILES[$fileKey]['tmp_name'],$uploadDir.$name)?$name:null;
}

function deleteOldImg($old,$uploadDir) {
    if($old && $old!='default.jpg' && file_exists($uploadDir.$old)) unlink($uploadDir.$old);
}

if($_SERVER['REQUEST_METHOD']=='POST') {
    if(empty($_POST['region'])||empty($_POST['state'])||empty($_POST['place_category'])||
       empty($_POST['place_name'])||empty($_POST['package_name'])||empty($_POST['description'])||
       empty($_POST['duration'])||empty($_POST['price'])||empty($_POST['status'])) {
        $error='All fields marked with * are required';
    } else {
        $region=$_POST['region']; $state=$_POST['state'];
        $place_category=$_POST['place_category']; $place_name=$_POST['place_name'];
        $package_name=$_POST['package_name']; $description=$_POST['description'];
        $duration=$_POST['duration']; $price=(float)$_POST['price'];
        $highlights=$_POST['highlights']; $inclusions=$_POST['inclusions'];
        $exclusions=$_POST['exclusions']; $status=$_POST['status'];

        if($price<=0) { $error='Price must be greater than 0'; }
        else {
            $uploadDir='../images/packages/';
            // Handle each image slot
            $imgs = [];
            $slots = ['image','image2','image3','image4','image5'];
            foreach($slots as $key) {
                $new = uploadImg($key,$uploadDir);
                if($new) {
                    deleteOldImg($package[$key]??null,$uploadDir);
                    $imgs[$key] = $new;
                } elseif(isset($_POST["remove_$key"]) && $_POST["remove_$key"]=='1') {
                    deleteOldImg($package[$key]??null,$uploadDir);
                    $imgs[$key] = null;
                } else {
                    $imgs[$key] = $package[$key] ?? ($key==='image'?'default.jpg':null);
                }
            }

            $stmt2=$conn->prepare(
                "UPDATE packages SET region=?,state=?,place_category=?,place_name=?,package_name=?,
                 description=?,duration=?,price=?,image=?,image2=?,image3=?,image4=?,image5=?,
                 highlights=?,inclusions=?,exclusions=?,status=? WHERE id=?"
            );
            if(!$stmt2){$error='DB error: '.$conn->error;}
            else{
                $stmt2->bind_param("sssssssdsssssssssi",
                    $region,$state,$place_category,$place_name,$package_name,
                    $description,$duration,$price,
                    $imgs['image'],$imgs['image2'],$imgs['image3'],$imgs['image4'],$imgs['image5'],
                    $highlights,$inclusions,$exclusions,$status,$package_id);
                if($stmt2->execute()){
                    $success="Package updated successfully!";
                    $package=array_merge($package,$imgs,compact(
                        'region','state','place_category','place_name','package_name',
                        'description','duration','price','highlights','inclusions','exclusions','status'));
                } else { $error='Error: '.$stmt2->error; }
                $stmt2->close();
            }
        }
    }
}

$imgSlots = ['image'=>'Image 1 (Main)','image2'=>'Image 2','image3'=>'Image 3','image4'=>'Image 4','image5'=>'Image 5'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Edit Package - Admin</title>
<link rel="stylesheet" href="../css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
    .admin-container { display: flex; min-height: 100vh; }
    .admin-sidebar { width: 250px; background: #1a1a2e; color: #fff; flex-shrink: 0; position: sticky; top: 0; align-self: flex-start; height: 100vh; overflow-y: auto; }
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
    .help-text { font-size: 13px; color: #666; margin-top: 5px; }

/* 5-image edit grid */
.img-grid{display:grid;grid-template-columns:repeat(5,1fr);gap:14px;margin-bottom:6px;}
.img-slot{border:2px dashed #ddd;border-radius:10px;padding:12px 8px;text-align:center;position:relative;}
.img-slot:hover{border-color:var(--primary-color);}
.img-slot-num{display:inline-flex;align-items:center;justify-content:center;
    width:24px;height:24px;border-radius:50%;font-size:11px;font-weight:700;margin-bottom:6px;}
.img-slot-num.required{background:var(--primary-color);color:#fff;}
.img-slot-num.optional{background:#e8e8e8;color:#888;}
.img-slot label{font-size:11px;font-weight:600;color:#555;display:block;margin-bottom:6px;}
.img-slot input[type=file]{width:100%;font-size:10px;}
.current-thumb{width:100%;height:68px;object-fit:cover;border-radius:6px;margin-bottom:6px;}
.remove-img-btn{font-size:10px;color:#e74c3c;cursor:pointer;background:none;border:none;margin-top:4px;display:block;width:100%;text-align:center;}
.new-preview{width:100%;height:60px;object-fit:cover;border-radius:6px;margin-bottom:4px;display:none;border:2px solid var(--primary-color);}
@media(max-width:700px){.img-grid{grid-template-columns:repeat(2,1fr);}}
</style>
</head>
<body>
<div class="admin-container">
    <?php include 'sidebar.php'; ?>
    <div class="admin-content">
        <div class="admin-topbar">
            <h2>Edit Package</h2>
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
                            <select name="region" id="editRegion" required onchange="updateStatesEdit()">
                                <?php foreach(['West India','North India','South India','East India'] as $r): ?>
                                <option value="<?= $r ?>" <?= $package['region']==$r?'selected':'' ?>><?= $r ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>State *</label>
                            <select name="state" id="editState" required>
                                <option value="">Select State</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Place Category *</label>
                            <select name="place_category" required>
                                <?php foreach(['Ancient Temples','Historical','Coastal Getaways','Wildlife','Natural Beauty','Culture','Mountains','Beaches'] as $cat): ?>
                                <option value="<?= $cat ?>" <?= $package['place_category']==$cat?'selected':'' ?>><?= $cat ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Place Name *</label>
                            <input type="text" name="place_name" value="<?= htmlspecialchars($package['place_name']) ?>" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Package Name *</label>
                        <input type="text" name="package_name" value="<?= htmlspecialchars($package['package_name']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Description *</label>
                        <textarea name="description" rows="4" required><?= htmlspecialchars($package['description']) ?></textarea>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Duration *</label>
                            <input type="text" name="duration" value="<?= htmlspecialchars($package['duration']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Price (₹) *</label>
                            <input type="number" name="price" step="0.01" value="<?= $package['price'] ?>" required>
                        </div>
                    </div>

                    <!-- 5 Image Slots -->
                    <div class="form-group">
                        <label><i class="fas fa-images" style="color:var(--primary-color);"></i> Package Photos</label>
                        <div class="img-grid">
                            <?php $n=0; foreach($imgSlots as $key => $label):
                                $n++;
                                $cur = $package[$key] ?? null;
                            ?>
                            <div class="img-slot">
                                <div class="img-slot-num <?= $n===1?'required':'optional' ?>"><?= $n ?></div>
                                <label><?= $label ?></label>
                                <?php if($cur): ?>
                                    <img src="../images/packages/<?= htmlspecialchars($cur) ?>" class="current-thumb"
                                         onerror="this.src='../images/packages/default.jpg'" id="cur<?= $n ?>">
                                    <?php if($n > 1): ?>
                                    <label style="display:flex;align-items:center;gap:4px;justify-content:center;font-size:11px;color:#e74c3c;margin-top:4px;cursor:pointer;">
                                        <input type="checkbox" name="remove_<?= $key ?>" value="1" onchange="toggleRemove(this,<?= $n ?>)">
                                        Remove
                                    </label>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <div style="height:68px;background:#f8f9fa;border-radius:6px;display:flex;align-items:center;justify-content:center;margin-bottom:6px;color:#ccc;font-size:24px;"><i class="fas fa-image"></i></div>
                                <?php endif; ?>
                                <img class="new-preview" id="prev<?= $n ?>" src="" alt="New">
                                <input type="file" name="<?= $key ?>" accept="image/*"
                                       onchange="previewImg(this,'prev<?= $n ?>','cur<?= $n ?>')">
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="help-text"><i class="fas fa-info-circle"></i> Upload a new file to replace. Check "Remove" to delete extra images. Image 1 is always required.</div>
                    </div>

                    <div class="form-group">
                        <label>Highlights</label>
                        <textarea name="highlights" rows="3"><?= htmlspecialchars($package['highlights']) ?></textarea>
                    </div>
                    <div class="form-group">
                        <label>Inclusions</label>
                        <textarea name="inclusions" rows="3"><?= htmlspecialchars($package['inclusions']) ?></textarea>
                    </div>
                    <div class="form-group">
                        <label>Exclusions</label>
                        <textarea name="exclusions" rows="3"><?= htmlspecialchars($package['exclusions']) ?></textarea>
                    </div>
                    <div class="form-group">
                        <label>Status *</label>
                        <select name="status" required>
                            <option value="active" <?= $package['status']=='active'?'selected':'' ?>>Active</option>
                            <option value="inactive" <?= $package['status']=='inactive'?'selected':'' ?>>Inactive</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width:100%;padding:15px;"><i class="fas fa-save"></i> Update Package</button>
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
const currentState = '<?= addslashes($package['state']) ?>';

function updateStatesEdit() {
    const region = document.getElementById('editRegion').value;
    const sel = document.getElementById('editState');
    sel.innerHTML = '<option value="">Select State</option>';
    (statesByRegion[region]||[]).forEach(s=>{
        const o=document.createElement('option');
        o.value=s; o.textContent=s;
        if(s===currentState) o.selected=true;
        sel.appendChild(o);
    });
}
updateStatesEdit();

function previewImg(input, previewId, curId) {
    if(input.files && input.files[0]) {
        const reader=new FileReader();
        reader.onload=e=>{
            const prev=document.getElementById(previewId);
            prev.src=e.target.result; prev.style.display='block';
            const cur=document.getElementById(curId);
            if(cur) cur.style.display='none';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
function toggleRemove(cb, n) {
    const cur=document.getElementById('cur'+n);
    if(cur) cur.style.opacity = cb.checked ? '0.3' : '1';
}
</script>
</body>
</html>
