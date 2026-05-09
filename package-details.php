<?php
require_once 'config.php';

// If no package id, go back
if (!isset($_GET['id'])) {
    redirect('packages.php');
}

$package_id = (int) $_GET['id'];

// Fetch package details
$result = mysqli_query(
    $conn,
    "SELECT * FROM packages WHERE id = '$package_id' AND status = 'active'"
);

$packageNotAvailable = false;

if (!$result || mysqli_num_rows($result) === 0) {
    $packageNotAvailable = true;
}
else {
    $package = mysqli_fetch_assoc($result);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
    <?= $packageNotAvailable
        ? 'Package Not Available - JourneyMitra'
        : htmlspecialchars($package['package_name']) . ' - JourneyMitra' ?>
    </title>

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    .package-details {
        padding: 60px 0;
    }
    .detail-container {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 40px;
        margin-bottom: 40px;
    }
    .package-main-image {
        width: 100%;
        height: 400px;
        object-fit: cover;
        border-radius: 10px;
        margin-bottom: 30px;
    }
    .detail-section {
        background: #fff;
        padding: 30px;
        border-radius: 10px;
        margin-bottom: 20px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    .detail-section h2 {
        color: var(--dark-color);
        margin-bottom: 20px;
        border-bottom: 2px solid var(--primary-color);
        padding-bottom: 10px;
    }
    .detail-section ul {
        list-style: none;
        padding: 0;
    }
    .detail-section ul li {
        padding: 8px 0;
        border-bottom: 1px solid #f0f0f0;
    }
    .detail-section ul li:before {
        content: "✓";
        color: var(--success-color);
        font-weight: bold;
        margin-right: 10px;
    }
    .booking-sidebar {
        position: sticky;
        top: 100px;
    }
    .price-box {
        background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
        color: #fff;
        padding: 30px;
        border-radius: 10px;
        text-align: center;
        margin-bottom: 20px;
    }
    .price-box h3 {
        font-size: 36px;
        margin: 10px 0;
    }
    .booking-form {
        background: #fff;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    .package-meta {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
        margin-bottom: 30px;
    }
    .meta-item {
        text-align: center;
        padding: 20px;
        background: var(--light-color);
        border-radius: 8px;
    }
    .meta-item i {
        font-size: 30px;
        color: var(--primary-color);
        margin-bottom: 10px;
    }
    @media (max-width: 768px) {
        .detail-container {
            grid-template-columns: 1fr;
        }
        .booking-sidebar {
            position: static;
        }
    }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <?php if (!$packageNotAvailable): ?>
    <section class="page-header" style="background-image: url('images/packages/<?= implode('/', array_map('rawurlencode', explode('/', $package['image']))) ?>')">
        <div class="page-header-overlay">
            <div class="container">
                <h1><?= htmlspecialchars($package['package_name']) ?></h1>
                <p><?= htmlspecialchars($package['place_name']) ?>, <?= htmlspecialchars($package['state']) ?></p>
                <div class="breadcrumb">
                    <ul>
                        <li><a href="index.php"><i class="fas fa-home"></i> Home</a></li>
                        <li><i class="fas fa-chevron-right"></i></li>
                        <li><a href="packages.php">Packages</a></li>
                        <li><i class="fas fa-chevron-right"></i></li>
                        <li><?= htmlspecialchars($package['place_name']) ?></li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    <?php endif; ?>
    
    <?php if ($packageNotAvailable): ?>
    <section class="package-details">
    <div class="container" style="text-align:center; padding:80px 20px;">
        <i class="fas fa-box-open" style="font-size:80px; color:#ccc;"></i>
        <h2 style="margin-top:20px;">Package Not Available</h2>
        <p style="color:#666; margin:15px 0;">
            Sorry, this package is no longer available or has been removed.
        </p>
        <a href="packages.php" class="btn btn-primary">
            View Available Packages
        </a>
    </div>
    </section>
    <?php else: ?>

   <section class="package-details">
        <div class="container">
            <div class="detail-container">
                <div class="package-content">
                    <!-- Photo Slider -->
                    <?php
                    // Build photos array from DB image columns (skip empty)
                    $photos = [];
                    foreach (['image','image2','image3','image4','image5'] as $col) {
                        if (!empty($package[$col])) $photos[] = htmlspecialchars($package[$col]);
                    }
                    if (empty($photos)) $photos = ['default.jpg'];
                    // Use different css pan/zoom classes for visual variety
                    $panEffects = ['zoom-in','pan-right','pan-left','zoom-out','pan-up'];
                    ?>
                    <div class="pkg-slider" id="pkgSlider">
                        <div class="pkg-slides">
                        <?php foreach($photos as $i => $photo): ?>
                            <div class="pkg-slide <?= $i === 0 ? 'active' : '' ?>">
                                <img src="images/packages/<?= implode('/', array_map('rawurlencode', explode('/', $photo))) ?>"
                                     class="pkg-img <?= $panEffects[$i] ?>"
                                     loading="<?= $i === 0 ? 'eager' : 'lazy' ?>"
                                     onerror="this.src='images/packages/default.jpg';"
                                     alt="<?= htmlspecialchars($package['package_name']) ?> - Photo <?= $i+1 ?>"
                                     onclick="openLightbox(this.src)"
                                     style="cursor:zoom-in;">
                            </div>
                        <?php endforeach; ?>
                        </div>

                        <!-- Arrows -->
                        <button class="pkg-arrow pkg-prev" onclick="pkgSlide(-1)">
                            <i class="fas fa-chevron-left"></i>
                        </button>
                        <button class="pkg-arrow pkg-next" onclick="pkgSlide(1)">
                            <i class="fas fa-chevron-right"></i>
                        </button>

                        <!-- Counter badge -->
                        <div class="pkg-counter"><span id="pkgCurrent">1</span> / <?= count($photos) ?></div>

                        <!-- Thumbnail strip -->
                        <div class="pkg-thumbs">
                        <?php foreach($photos as $i => $photo): ?>
                            <div class="pkg-thumb <?= $i === 0 ? 'active' : '' ?>" onclick="pkgGoTo(<?= $i ?>)">
                                <img src="images/packages/<?= implode('/', array_map('rawurlencode', explode('/', $photo))) ?>"
                                     onerror="this.src='images/packages/default.jpg';">
                            </div>
                        <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="package-meta">
                        <div class="meta-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <h4><?= htmlspecialchars($package['state']) ?></h4>
                            <p><?= htmlspecialchars($package['region']) ?></p>
                        </div>
                        <div class="meta-item">
                            <i class="fas fa-clock"></i>
                            <h4>Duration</h4>
                            <p><?= htmlspecialchars($package['duration']) ?></p>
                        </div>
                        <div class="meta-item">
                            <i class="fas fa-tag"></i>
                            <h4>Category</h4>
                            <p><?= htmlspecialchars($package['place_category']) ?></p>
                        </div>
                        <div class="meta-item">
                            <i class="fas fa-map-pin"></i>
                            <h4>Destination</h4>
                            <p><?= htmlspecialchars($package['place_name']) ?></p>
                        </div>
                    </div>

                    <div class="detail-section">
                        <h2><i class="fas fa-info-circle"></i> Package Overview</h2>
                        <p><?= nl2br(htmlspecialchars($package['description'])) ?></p>
                    </div>

                    <?php if($package['highlights']): ?>
                    <div class="detail-section">
                        <h2><i class="fas fa-star"></i> Highlights</h2>
                        <ul>
                            <?php 
                            $highlights = explode('|', $package['highlights']);
                            foreach($highlights as $highlight):
                            ?>
                            <li><?= htmlspecialchars($highlight) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <?php endif; ?>

                    <?php if($package['inclusions']): ?>
                    <div class="detail-section">
                        <h2><i class="fas fa-check-circle"></i> Inclusions</h2>
                        <ul>
                            <?php 
                            $inclusions = explode('|', $package['inclusions']);
                            foreach($inclusions as $inclusion):
                            ?>
                            <li><?= htmlspecialchars($inclusion) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <?php endif; ?>

                    <?php if($package['exclusions']): ?>
                    <div class="detail-section">
                        <h2><i class="fas fa-times-circle"></i> Exclusions</h2>
                        <ul>
                            <?php 
                            $exclusions = explode('|', $package['exclusions']);
                            foreach($exclusions as $exclusion):
                            ?>
                            <li><?= htmlspecialchars($exclusion) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <?php endif; ?>
                </div>

                <div class="booking-sidebar">
                    <div class="price-box">
                        <p>Starting From</p>
                        <h3>₹<?= number_format($package['price']) ?></h3>
                        <p>Per Person</p>
                    </div>

                    <div class="booking-form">
                        <?php if(isset($_SESSION['success'])): ?>
                        <div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin-bottom: 20px; border: 1px solid #c3e6cb;">
                            <i class="fas fa-check-circle"></i> <?= $_SESSION['success'] ?>
                        </div>
                        <?php unset($_SESSION['success']); endif; ?>
                        
                        <?php if(isset($_SESSION['error'])): ?>
                        <div style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px; margin-bottom: 20px; border: 1px solid #f5c6cb;">
                            <i class="fas fa-exclamation-circle"></i> <?= $_SESSION['error'] ?>
                        </div>
                        <?php unset($_SESSION['error']); endif; ?>
                        
                        <h3 style="margin-bottom: 20px; text-align: center; color: var(--dark-color);">
                            <i class="fas fa-calendar-check"></i> Book This Package
                        </h3>
                        <p style="text-align: center; color: #666; font-size: 14px; margin-bottom: 20px;">
                            Fill the form below and our team will confirm your booking within 24 hours
                        </p>

                        <?php if (!is_logged_in()): ?>
                        <!-- Guest: show login prompt, save package URL to session -->
                        <?php $_SESSION['redirect_after_login'] = 'package-details.php?id=' . $package['id']; ?>
                        <div style="text-align:center; padding:30px 20px; background:#fff8f0; border-radius:12px; border:2px dashed #ffd0b0;">
                            <i class="fas fa-lock" style="font-size:42px;color:var(--primary-color);margin-bottom:14px;display:block;"></i>
                            <h4 style="color:#1a1a2e;margin-bottom:8px;">Login Required to Book</h4>
                            <p style="color:#888;font-size:14px;margin-bottom:20px;">Please log in to your account to complete this booking.</p>
                            <a href="customer-login.php" class="btn btn-primary" style="padding:12px 32px;font-size:15px;">
                                <i class="fas fa-sign-in-alt"></i> Login &amp; Book
                            </a>
                            <p style="margin-top:14px;font-size:13px;color:#aaa;">
                                No account? <a href="customer-register.php" style="color:var(--primary-color);font-weight:600;">Register for free</a>
                            </p>
                        </div>
                        <?php else: ?>
                        <form action="process-booking.php" method="POST" id="bookingForm" novalidate>
                            <input type="hidden" name="package_id" value="<?= $package['id'] ?>">
                            
                            <div class="form-group">
                                <label>Full Name *</label>
                                <input type="text" name="name" id="bk_name" placeholder="Enter your full name">
                                <div class="field-error" id="bk_name_err"><i class="fas fa-exclamation-circle"></i> <span></span></div>
                            </div>
                            
                            <div class="form-group">
                                <label>Email Address *</label>
                                <input type="email" name="email" id="bk_email" placeholder="your@email.com">
                                <div class="field-error" id="bk_email_err"><i class="fas fa-exclamation-circle"></i> <span></span></div>
                            </div>
                            
                            <div class="form-group">
                                <label>Phone Number *</label>
                                <div class="phone-wrap" id="bk_phone_wrap">
                                    <span class="phone-prefix">🇮🇳 +91</span>
                                    <input type="tel" name="phone" id="bk_phone" maxlength="10" placeholder="10-digit mobile number">
                                </div>
                                <div class="field-error" id="bk_phone_err"><i class="fas fa-exclamation-circle"></i> <span></span></div>
                            </div>
                            
                            <div class="form-group">
                                <label>Travel Date *</label>
                                <input type="date" name="travel_date" id="bk_date" min="<?= date('Y-m-d') ?>">
                                <div class="field-error" id="bk_date_err"><i class="fas fa-exclamation-circle"></i> <span></span></div>
                            </div>
                            
                            <div class="form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                                <div class="form-group">
                                    <label>Number of Adults *</label>
                                    <input type="number" name="num_adults" id="bk_adults" min="1" value="1" onchange="calculateTotal()">
                                    <div class="field-error" id="bk_adults_err"><i class="fas fa-exclamation-circle"></i> <span></span></div>
                                </div>
                                
                                <div class="form-group">
                                    <label>Number of Children</label>
                                    <input type="number" name="num_children" min="0" value="0" onchange="calculateTotal()">
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label>Special Requests / Requirements</label>
                                <textarea name="special_requests" rows="3" placeholder="Any special requirements, dietary preferences, etc."></textarea>
                            </div>
                            
                            <div style="background: var(--light-color); padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                                <div style="display: flex; justify-content: space-between; align-items: center;">
                                    <span style="font-weight: 600; color: var(--dark-color);">Estimated Total:</span>
                                    <span id="totalAmount" style="font-size: 24px; font-weight: bold; color: var(--primary-color);">
                                        ₹<?= number_format($package['price']) ?>
                                    </span>
                                </div>
                                <small style="color: #666; display: block; margin-top: 5px;">
                                    * Final amount will be confirmed by admin
                                </small>
                            </div>
                            
                            <button type="submit" class="btn btn-primary" style="width: 100%;">
                                <i class="fas fa-paper-plane"></i> Submit Booking Request
                            </button>
                            
                            <p style="text-align: center; font-size: 12px; color: #666; margin-top: 15px;">
                                <i class="fas fa-info-circle"></i> Booking will be confirmed by admin within 24 hours
                            </p>
                        </form>
                        <?php endif; ?>
                    </div>
                    
                    <script>
                    function calculateTotal() {
                        const adults = parseInt(document.querySelector('input[name="num_adults"]').value) || 0;
                        const children = parseInt(document.querySelector('input[name="num_children"]').value) || 0;
                        const pricePerPerson = <?= $package['price'] ?>;
                        const total = adults * pricePerPerson;
                        document.getElementById('totalAmount').textContent = '₹' + total.toLocaleString('en-IN');
                    }
                    </script>
                </div>
            </div>
        </div>
    </section>

    <?php endif; ?>

    
    <?php include 'includes/footer.php'; ?>
    
    

    <script src="js/main.js"></script>
<script>
// ── Package Photo Slider ──────────────────────────────
(function(){
    const slides = document.querySelectorAll('.pkg-slide');
    const thumbs = document.querySelectorAll('.pkg-thumb');
    const counter = document.getElementById('pkgCurrent');
    let cur = 0, total = slides.length, timer;

    function goTo(n) {
        slides[cur].classList.remove('active');
        thumbs[cur].classList.remove('active');
        cur = (n + total) % total;
        slides[cur].classList.add('active');
        thumbs[cur].classList.add('active');
        if (counter) counter.textContent = cur + 1;
        // Re-trigger ken burns by toggling
        const img = slides[cur].querySelector('.pkg-img');
        if (img) { img.style.transform = ''; requestAnimationFrame(() => { img.style.transform = ''; }); }
    }

    window.pkgSlide = (dir) => { goTo(cur + dir); resetTimer(); };
    window.pkgGoTo  = (n)   => { goTo(n); resetTimer(); };

    function resetTimer() {
        clearInterval(timer);
        timer = setInterval(() => goTo(cur + 1), 4500);
    }

    // Touch swipe
    let tx = 0;
    const slider = document.getElementById('pkgSlider');
    if (slider) {
        slider.addEventListener('touchstart', e => { tx = e.touches[0].clientX; }, {passive:true});
        slider.addEventListener('touchend', e => {
            const diff = tx - e.changedTouches[0].clientX;
            if (Math.abs(diff) > 40) pkgSlide(diff > 0 ? 1 : -1);
        });
    }

    resetTimer();
})();
</script>

<!-- ── Lightbox with prev/next navigation ── -->
<style>
body.lb-active { overflow: hidden !important; }
#pkgLightbox {
    display: none;
    position: fixed;
    inset: 0;
    z-index: 99999;
    background: rgba(0,0,0,0.95);
    align-items: center;
    justify-content: center;
    touch-action: none;
}
#pkgLightbox.lb-open { display: flex; }
#lightboxImg {
    max-width: 86vw;
    max-height: 88vh;
    object-fit: contain;
    border-radius: 6px;
    cursor: default;
    box-shadow: 0 8px 60px rgba(0,0,0,0.7);
    user-select: none;
    -webkit-user-drag: none;
    animation: lbFade .18s ease;
}
@keyframes lbFade { from { opacity:0; transform:scale(.94); } to { opacity:1; transform:scale(1); } }
.lb-close-btn {
    position: fixed; top: 16px; right: 20px;
    background: rgba(255,255,255,0.12); border: none; color: #fff;
    font-size: 24px; width: 44px; height: 44px; border-radius: 50%;
    cursor: pointer; display: flex; align-items: center; justify-content: center;
    z-index: 100001; transition: background .2s;
}
.lb-close-btn:hover { background: rgba(255,255,255,0.28); }
.lb-nav-btn {
    position: fixed; top: 50%; transform: translateY(-50%);
    background: rgba(255,255,255,0.12); border: none; color: #fff;
    font-size: 20px; width: 50px; height: 50px; border-radius: 50%;
    cursor: pointer; display: flex; align-items: center; justify-content: center;
    z-index: 100001; transition: background .2s;
}
.lb-nav-btn:hover { background: rgba(255,107,53,0.75); }
.lb-prev { left: 18px; }
.lb-next { right: 18px; }
.lb-nav-btn:disabled { opacity: 0.25; cursor: default; }
.lb-counter {
    position: fixed; top: 18px; left: 50%; transform: translateX(-50%);
    background: rgba(0,0,0,0.5); color: #fff; font-size: 13px; font-weight: 600;
    padding: 4px 14px; border-radius: 20px; z-index: 100001;
}
.lb-dots {
    position: fixed; bottom: 20px; left: 50%; transform: translateX(-50%);
    display: flex; gap: 8px; z-index: 100001;
}
.lb-dot {
    width: 8px; height: 8px; border-radius: 50%;
    background: rgba(255,255,255,0.35); cursor: pointer; transition: background .2s;
    border: none; padding: 0;
}
.lb-dot.active { background: #ff6b35; }
.lb-hint {
    position: fixed; bottom: 48px; left: 50%; transform: translateX(-50%);
    color: rgba(255,255,255,0.3); font-size: 11px; letter-spacing: .4px;
    white-space: nowrap; pointer-events: none;
}
</style>

<div id="pkgLightbox" role="dialog" aria-modal="true">
    <!-- Close -->
    <button class="lb-close-btn" onclick="closeLightbox()" title="Close">&times;</button>
    <!-- Counter -->
    <span class="lb-counter" id="lbCounter">1 / 1</span>
    <!-- Prev -->
    <button class="lb-nav-btn lb-prev" id="lbPrev" onclick="lbNav(-1)" title="Previous">
        <i class="fas fa-chevron-left"></i>
    </button>
    <!-- Image — clicking image itself does nothing; clicking outside closes -->
    <img id="lightboxImg" src="" alt="Package photo" onclick="event.stopPropagation()">
    <!-- Next -->
    <button class="lb-nav-btn lb-next" id="lbNext" onclick="lbNav(1)" title="Next">
        <i class="fas fa-chevron-right"></i>
    </button>
    <!-- Dots -->
    <div class="lb-dots" id="lbDots"></div>
    <p class="lb-hint">← → keys &nbsp;·&nbsp; ESC to close</p>
</div>

<!-- Overlay click-to-close area (behind everything except image) -->
<div id="lbOverlayClose" onclick="closeLightbox()" style="position:fixed;inset:0;z-index:99998;"></div>

<script>
var _lbImages = [];
var _lbIndex  = 0;

// Collect all slide images on load
document.addEventListener('DOMContentLoaded', function() {
    _lbImages = Array.from(document.querySelectorAll('.pkg-img')).map(img => img.src);
    // Build dots
    buildLbDots();
});

function buildLbDots() {
    var dots = document.getElementById('lbDots');
    dots.innerHTML = '';
    _lbImages.forEach(function(_, i) {
        var btn = document.createElement('button');
        btn.className = 'lb-dot' + (i===0 ? ' active' : '');
        btn.onclick = function(e){ e.stopPropagation(); lbGoTo(i); };
        dots.appendChild(btn);
    });
}

function openLightbox(src) {
    // Find the index of clicked image
    var idx = _lbImages.indexOf(src);
    if (idx < 0) idx = 0;
    lbGoTo(idx, false);
    document.getElementById('pkgLightbox').classList.add('lb-open');
    document.getElementById('lbOverlayClose').style.display = 'block';
    document.body.classList.add('lb-active');
    document.addEventListener('touchmove', lbPreventScroll, { passive: false });
    document.addEventListener('keydown', lbKeyNav);
}

function closeLightbox() {
    document.getElementById('pkgLightbox').classList.remove('lb-open');
    document.getElementById('lbOverlayClose').style.display = 'none';
    document.body.classList.remove('lb-active');
    document.removeEventListener('touchmove', lbPreventScroll);
    document.removeEventListener('keydown', lbKeyNav);
}

function lbGoTo(idx, animate) {
    if (animate === undefined) animate = true;
    _lbIndex = Math.max(0, Math.min(idx, _lbImages.length - 1));
    var img = document.getElementById('lightboxImg');
    if (animate) { img.style.animation='none'; requestAnimationFrame(function(){ img.style.animation=''; }); }
    img.src = _lbImages[_lbIndex];
    // Counter
    document.getElementById('lbCounter').textContent = (_lbIndex+1) + ' / ' + _lbImages.length;
    // Dots
    document.querySelectorAll('.lb-dot').forEach(function(d, i){ d.classList.toggle('active', i===_lbIndex); });
    // Nav buttons
    document.getElementById('lbPrev').disabled = _lbIndex === 0;
    document.getElementById('lbNext').disabled = _lbIndex === _lbImages.length - 1;
    // Hide nav if only 1 image
    var showNav = _lbImages.length > 1;
    document.getElementById('lbPrev').style.display = showNav ? '' : 'none';
    document.getElementById('lbNext').style.display = showNav ? '' : 'none';
    document.getElementById('lbDots').style.display  = showNav ? '' : 'none';
    document.getElementById('lbCounter').style.display = showNav ? '' : 'none';
}

function lbNav(dir) {
    lbGoTo(_lbIndex + dir);
}

function lbKeyNav(e) {
    if (e.key === 'ArrowLeft')  lbNav(-1);
    if (e.key === 'ArrowRight') lbNav(1);
    if (e.key === 'Escape')     closeLightbox();
}

function lbPreventScroll(e) { e.preventDefault(); }
</script>
</body>
</html>