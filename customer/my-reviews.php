<?php
require_once '../config.php';
require_customer();

$customer_id   = $_SESSION['customer_id'];
$customer_name = $_SESSION['customer_name'] ?? 'Customer';

// ── Handle DELETE ──────────────────────────────────────────
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $rid = (int)$_GET['delete'];
    $conn->query("DELETE FROM reviews WHERE id=$rid AND customer_id=$customer_id AND status='pending'");
    $_SESSION['success'] = 'Review deleted.';
    header("Location: my-reviews.php"); exit;
}

// ── Handle SUBMIT REVIEW ───────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pkg_id  = (int)$_POST['package_id'];
    $rating  = max(1, min(5, (int)$_POST['rating']));
    $review  = trim(mysqli_real_escape_string($conn, $_POST['review']));
    $nm      = mysqli_real_escape_string($conn, $customer_name);

    if (!$pkg_id || !$review) {
        $_SESSION['error'] = 'Please fill in all fields.';
    } else {
        // Must have confirmed booking
        $ok = $conn->query("SELECT id FROM bookings WHERE customer_id=$customer_id AND package_id=$pkg_id AND status='confirmed' LIMIT 1");
        if (!$ok || $ok->num_rows === 0) {
            $_SESSION['error'] = 'You can only review packages with a confirmed booking.';
        } else {
            // No duplicate
            $dup = $conn->query("SELECT id FROM reviews WHERE customer_id=$customer_id AND package_id=$pkg_id LIMIT 1");
            if ($dup && $dup->num_rows > 0) {
                $_SESSION['error'] = 'You already reviewed this package.';
            } else {
                $conn->query("INSERT INTO reviews (customer_id,package_id,name,rating,review,status,created_at)
                              VALUES ($customer_id,$pkg_id,'$nm',$rating,'$review','pending',NOW())");
                $_SESSION['success'] = 'Review submitted! It will appear publicly after admin approval.';
            }
        }
    }
    header("Location: my-reviews.php"); exit;
}

// ── Data fetches ───────────────────────────────────────────
// All my reviews
$myReviews = $conn->query("SELECT r.*, p.package_name, p.place_name, p.state, p.image
    FROM reviews r JOIN packages p ON r.package_id=p.id
    WHERE r.customer_id=$customer_id ORDER BY r.created_at DESC");

// Confirmed bookings not yet reviewed
$pending = $conn->query("
    SELECT DISTINCT b.package_id, p.package_name, p.place_name, p.image
    FROM bookings b JOIN packages p ON b.package_id=p.id
    WHERE b.customer_id=$customer_id AND b.status='confirmed'
      AND b.package_id NOT IN (SELECT package_id FROM reviews WHERE customer_id=$customer_id)
");
$pendingList = [];
if ($pending) while ($r = $pending->fetch_assoc()) $pendingList[] = $r;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Reviews - JourneyMitra</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    .customer-container{display:flex;min-height:calc(100vh - 160px);background:#f5f6fa;}
    .customer-sidebar{width:260px;background:#fff;box-shadow:2px 0 10px rgba(0,0,0,0.06);flex-shrink:0;}
    .customer-profile{text-align:center;padding:28px 20px 22px;border-bottom:1px solid #eee;}
    .profile-avatar{width:72px;height:72px;background:var(--primary-color);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 12px;color:#fff;font-size:28px;font-weight:700;}
    .customer-menu{list-style:none;padding:16px 0;}
    .customer-menu li a{display:flex;align-items:center;gap:10px;padding:13px 24px;color:#444;text-decoration:none;transition:all .25s;border-left:3px solid transparent;font-size:15px;}
    .customer-menu li a:hover,.customer-menu li a.active{background:#fff8f4;color:var(--primary-color);border-left-color:var(--primary-color);font-weight:600;}
    .customer-main{flex:1;padding:32px 36px;}

    /* alerts */
    .alert{padding:14px 18px;border-radius:8px;margin-bottom:22px;display:flex;align-items:center;gap:10px;font-size:14px;}
    .alert-success{background:#d4edda;color:#155724;}
    .alert-error  {background:#f8d7da;color:#721c24;}

    /* section headings */
    .sec-title{font-size:20px;font-weight:700;color:#1a1a2e;margin-bottom:18px;display:flex;align-items:center;gap:8px;}

    /* pending to review */
    .pkg-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:14px;margin-bottom:36px;}
    .pkg-card{background:#fff;border-radius:12px;overflow:hidden;box-shadow:0 2px 12px rgba(0,0,0,0.07);border-top:3px solid var(--primary-color);cursor:pointer;transition:transform .2s;}
    .pkg-card:hover{transform:translateY(-3px);}
    .pkg-card img{width:100%;height:100px;object-fit:cover;}
    .pkg-card-body{padding:14px;}
    .pkg-card h4{font-size:14px;color:#1a1a2e;margin-bottom:4px;}
    .pkg-card p{font-size:12px;color:#888;}
    .btn-review-now{display:inline-flex;align-items:center;gap:6px;margin-top:10px;background:var(--primary-color);color:#fff;padding:7px 16px;border-radius:20px;font-size:12px;font-weight:700;border:none;cursor:pointer;}

    /* review form modal */
    .modal-bg{display:none;position:fixed;inset:0;background:rgba(0,0,0,0.5);z-index:9999;align-items:center;justify-content:center;}
    .modal-bg.open{display:flex;}
    .modal-box{background:#fff;border-radius:16px;padding:32px;width:500px;max-width:95vw;box-shadow:0 12px 48px rgba(0,0,0,0.2);animation:popIn .2s ease;}
    @keyframes popIn{from{transform:scale(.9);opacity:0}to{transform:scale(1);opacity:1}}
    .modal-box h3{color:#1a1a2e;margin-bottom:6px;font-size:20px;}
    .modal-pkg-name{color:var(--primary-color);font-size:13px;font-weight:600;margin-bottom:20px;}
    .star-pick{display:flex;flex-direction:row-reverse;justify-content:flex-end;gap:4px;margin-bottom:20px;}
    .star-pick input{display:none;}
    .star-pick label{font-size:36px;color:#ddd;cursor:pointer;transition:color .15s;}
    .star-pick input:checked ~ label,
    .star-pick label:hover,
    .star-pick label:hover ~ label{color:#ffc107;}
    .modal-box textarea{width:100%;border:2px solid #e0e0e0;border-radius:8px;padding:13px;font-size:14px;resize:vertical;min-height:110px;outline:none;font-family:inherit;transition:border .2s;}
    .modal-box textarea:focus{border-color:var(--primary-color);}
    .char-hint{font-size:12px;color:#aaa;text-align:right;margin:4px 0 18px;}
    .modal-footer{display:flex;justify-content:flex-end;gap:10px;}
    .btn-cancel-modal{padding:10px 20px;background:#eee;color:#555;border:none;border-radius:8px;cursor:pointer;font-weight:600;}
    .btn-submit-review{padding:10px 22px;background:var(--primary-color);color:#fff;border:none;border-radius:8px;cursor:pointer;font-weight:700;font-size:15px;}
    .btn-submit-review:hover{background:#e05e00;}

    /* my review cards */
    .review-card{background:#fff;border-radius:12px;padding:22px;margin-bottom:16px;box-shadow:0 2px 12px rgba(0,0,0,0.07);}
    .review-top{display:flex;justify-content:space-between;align-items:flex-start;gap:12px;flex-wrap:wrap;margin-bottom:14px;}
    .review-pkg-info{display:flex;gap:12px;align-items:center;}
    .review-pkg-info img{width:60px;height:46px;border-radius:7px;object-fit:cover;}
    .review-pkg-info h4{font-size:15px;color:#1a1a2e;margin-bottom:3px;}
    .review-pkg-info p{font-size:12px;color:#888;}
    .stars-row{color:#ffc107;font-size:16px;letter-spacing:1px;}
    .star-empty{color:#e0e0e0;}
    .review-text{background:#f9f9f9;border-radius:8px;padding:13px 16px;font-size:14px;color:#555;line-height:1.7;margin-bottom:12px;}
    .review-meta{display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px;}
    .badge{padding:4px 12px;border-radius:20px;font-size:11px;font-weight:700;text-transform:uppercase;}
    .badge-pending {background:#fff3cd;color:#856404;}
    .badge-approved{background:#d4edda;color:#155724;}
    .badge-rejected{background:#f8d7da;color:#721c24;}
    .btn-del{background:none;border:1px solid #dc3545;color:#dc3545;padding:4px 12px;border-radius:20px;font-size:12px;cursor:pointer;text-decoration:none;}
    .btn-del:hover{background:#dc3545;color:#fff;}
    .empty-box{text-align:center;padding:54px 20px;background:#fff;border-radius:12px;}
    </style>
</head>
<body>
<?php include '../includes/header.php'; ?>

<div class="customer-container">
 <!-- Mobile sidebar toggle -->
        <div class="customer-topbar-mobile">
            <span class="page-label"><i class="fas fa-map-marked-alt" style="color:var(--primary-color);"></i> My Reviews</span>
            <button class="sidebar-toggle-btn" onclick="openSidebar()">
                <i class="fas fa-bars"></i>
            </button>
        </div><?php ?>
    <?php include 'sidebar.php'; ?>
    <main class="customer-main">

        <?php if(isset($_SESSION['success'])): ?>
        <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= $_SESSION['success'] ?><?php unset($_SESSION['success']); ?></div>
        <?php endif; ?>
        <?php if(isset($_SESSION['error'])): ?>
        <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?= $_SESSION['error'] ?><?php unset($_SESSION['error']); ?></div>
        <?php endif; ?>

        <!-- ── Packages awaiting review ── -->
        <?php if (!empty($pendingList)): ?>
        <div class="sec-title"><i class="fas fa-edit" style="color:var(--primary-color);"></i> Write a Review (<?= count($pendingList) ?>)</div>
        <div class="pkg-grid">
            <?php foreach ($pendingList as $pkg): ?>
            <div class="pkg-card" onclick="openReviewModal(<?= $pkg['package_id'] ?>, '<?= htmlspecialchars(addslashes($pkg['package_name'])) ?>')">
                <img src="../images/packages/<?= htmlspecialchars($pkg['image']) ?>" onerror="this.src='../images/packages/default.jpg'">
                <div class="pkg-card-body">
                    <h4><?= htmlspecialchars($pkg['package_name']) ?></h4>
                    <p><i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($pkg['place_name']) ?></p>
                    <button class="btn-review-now"><i class="fas fa-star"></i> Write Review</button>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <!-- ── My submitted reviews ── -->
        <div class="sec-title"><i class="fas fa-star" style="color:#ffc107;"></i> My Reviews (<?= $myReviews->num_rows ?>)</div>

        <?php if ($myReviews->num_rows > 0): ?>
            <?php while ($rv = $myReviews->fetch_assoc()): ?>
            <div class="review-card">
                <div class="review-top">
                    <div class="review-pkg-info">
                        <img src="../images/packages/<?= htmlspecialchars($rv['image']) ?>" onerror="this.src='../images/packages/default.jpg'">
                        <div>
                            <h4><?= htmlspecialchars($rv['package_name']) ?></h4>
                            <p><i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($rv['place_name']) ?>, <?= htmlspecialchars($rv['state']) ?></p>
                            <div class="stars-row" style="margin-top:5px;">
                                <?php for ($s=1;$s<=5;$s++): ?>
                                <i class="fas fa-star <?= $s<=$rv['rating']?'':'star-empty' ?>"></i>
                                <?php endfor; ?>
                            </div>
                        </div>
                    </div>
                    <span class="badge badge-<?= $rv['status'] ?>"><?= ucfirst($rv['status']) ?></span>
                </div>
                <div class="review-text">"<?= htmlspecialchars($rv['review']) ?>"</div>
                <div class="review-meta">
                    <small style="color:#aaa;"><i class="fas fa-clock"></i> <?= date('d M, Y', strtotime($rv['created_at'])) ?></small>
                    <?php if ($rv['status'] === 'pending'): ?>
                    <a href="my-reviews.php?delete=<?= $rv['id'] ?>" class="btn-del" onclick="return confirm('Delete this review?')">
                        <i class="fas fa-trash"></i> Delete
                    </a>
                    <?php endif; ?>
                </div>
            </div>
            <?php endwhile; ?>
        <?php else: ?>
        <div class="empty-box">
            <i class="fas fa-star" style="font-size:52px;color:#eee;display:block;margin-bottom:14px;"></i>
            <h3 style="color:#555;">No Reviews Yet</h3>
            <p style="color:#999;margin-top:8px;">After a confirmed trip, share your experience here!</p>
            <a href="my-bookings.php" class="btn btn-primary" style="margin-top:18px;display:inline-block;">View My Bookings</a>
        </div>
        <?php endif; ?>

    </main>
</div>

<!-- ── Review Modal ── -->
<div class="modal-bg" id="reviewModal">
    <div class="modal-box">
        <h3><i class="fas fa-star" style="color:#ffc107;"></i> Write Your Review</h3>
        <div class="modal-pkg-name" id="modalPkgName"></div>
        <form method="POST" action="my-reviews.php">
            <input type="hidden" name="package_id" id="modalPkgId">
            <div style="margin-bottom:6px;font-weight:600;font-size:14px;color:#333;">Your Rating *</div>
            <div class="star-pick">
                <?php for ($i=5;$i>=1;$i--): ?>
                <input type="radio" name="rating" id="sr<?=$i?>" value="<?=$i?>" <?=$i==5?'checked':''?>>
                <label for="sr<?=$i?>"><i class="fas fa-star"></i></label>
                <?php endfor; ?>
            </div>
            <div style="margin-bottom:6px;font-weight:600;font-size:14px;color:#333;">Your Review *</div>
            <textarea name="review" id="reviewTa" maxlength="600" required placeholder="Share your experience — highlights, tips, what you loved most…"></textarea>
            <div class="char-hint"><span id="charN">0</span>/600</div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel-modal" onclick="closeModal()">Cancel</button>
                <button type="submit" class="btn-submit-review"><i class="fas fa-paper-plane"></i> Submit</button>
            </div>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
<script>
function openReviewModal(pkgId, pkgName) {
    document.getElementById('modalPkgId').value = pkgId;
    document.getElementById('modalPkgName').innerHTML = '<i class="fas fa-suitcase"></i> ' + pkgName;
    document.getElementById('reviewTa').value = '';
    document.getElementById('charN').textContent = '0';
    document.getElementById('reviewModal').classList.add('open');
    document.getElementById('reviewTa').focus();
}
function closeModal() { document.getElementById('reviewModal').classList.remove('open'); }
document.getElementById('reviewModal').addEventListener('click', function(e){ if(e.target===this) closeModal(); });
document.getElementById('reviewTa').addEventListener('input', function(){ document.getElementById('charN').textContent = this.value.length; });
</script>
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
</body>
</html>
