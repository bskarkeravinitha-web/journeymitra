<?php
require_once 'config.php';
// Get search context from URL params if any
$search = isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '';
$region = isset($_GET['region']) ? htmlspecialchars($_GET['region']) : '';
$state  = isset($_GET['state'])  ? htmlspecialchars($_GET['state'])  : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>No Packages Found — JourneyMitra</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    .nf-hero {
        min-height: 100vh;
        background: linear-gradient(135deg, #1a1a2e 0%, #16213e 60%, #0f3460 100%);
        display: flex; flex-direction: column;
        align-items: center; justify-content: center;
        padding: 40px 20px;
        position: relative;
        overflow: hidden;
    }
    /* Animated floating circles */
    .nf-hero::before, .nf-hero::after {
        content: '';
        position: absolute;
        border-radius: 50%;
        opacity: 0.06;
        animation: floatBubble 8s ease-in-out infinite;
    }
    .nf-hero::before {
        width: 500px; height: 500px;
        background: #FF6B35;
        top: -150px; right: -100px;
        animation-delay: 0s;
    }
    .nf-hero::after {
        width: 350px; height: 350px;
        background: #f7a240;
        bottom: -100px; left: -80px;
        animation-delay: 3s;
    }
    @keyframes floatBubble {
        0%, 100% { transform: translateY(0) scale(1); }
        50% { transform: translateY(-30px) scale(1.05); }
    }

    /* Plane animation */
    .nf-plane-track {
        position: absolute;
        top: 30%;
        left: -120px;
        animation: flyPlane 7s linear infinite;
        opacity: 0.18;
        font-size: 60px;
    }
    @keyframes flyPlane {
        from { left: -120px; }
        to   { left: 110%; }
    }

    .nf-card {
        position: relative;
        z-index: 10;
        background: rgba(255,255,255,0.04);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border: 1px solid rgba(255,255,255,0.1);
        border-radius: 28px;
        padding: 60px 52px 52px;
        max-width: 580px;
        width: 100%;
        text-align: center;
        box-shadow: 0 40px 80px rgba(0,0,0,0.4);
    }

    /* Icon */
    .nf-icon-wrap {
        width: 100px; height: 100px;
        border-radius: 50%;
        background: linear-gradient(135deg, #FF6B35, #f7a240);
        display: flex; align-items: center; justify-content: center;
        margin: 0 auto 28px;
        font-size: 46px; color: #fff;
        box-shadow: 0 12px 40px rgba(255,107,53,0.45);
        animation: pulseBounce 2.5s ease-in-out infinite;
    }
    @keyframes pulseBounce {
        0%, 100% { transform: translateY(0) scale(1); }
        50% { transform: translateY(-8px) scale(1.04); }
    }

    .nf-card h1 {
        font-size: 30px;
        font-weight: 900;
        color: #fff;
        margin-bottom: 14px;
        line-height: 1.2;
    }
    .nf-card h1 span { color: #FF6B35; }

    .nf-card p {
        color: rgba(255,255,255,0.65);
        font-size: 15px;
        line-height: 1.7;
        margin-bottom: 0;
    }

    /* Search context pill */
    .nf-context {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        background: rgba(255,107,53,0.15);
        border: 1px solid rgba(255,107,53,0.3);
        color: #f7a240;
        padding: 7px 16px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 600;
        margin: 18px auto 0;
    }

    /* Divider */
    .nf-divider {
        width: 60px; height: 3px;
        background: linear-gradient(90deg, #FF6B35, #f7a240);
        border-radius: 2px;
        margin: 24px auto 28px;
    }

    /* Action buttons */
    .nf-actions {
        display: flex;
        gap: 14px;
        justify-content: center;
        flex-wrap: wrap;
        margin-bottom: 28px;
    }
    .nf-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 13px 26px;
        border-radius: 12px;
        font-size: 14px;
        font-weight: 700;
        text-decoration: none;
        transition: all .2s;
        border: none;
        cursor: pointer;
    }
    .nf-btn-primary {
        background: linear-gradient(135deg, #FF6B35, #f7a240);
        color: #fff;
        box-shadow: 0 6px 20px rgba(255,107,53,.4);
    }
    .nf-btn-primary:hover { transform: translateY(-3px); box-shadow: 0 10px 28px rgba(255,107,53,.5); }
    .nf-btn-outline {
        background: rgba(255,255,255,0.08);
        color: #fff;
        border: 1.5px solid rgba(255,255,255,0.2);
    }
    .nf-btn-outline:hover { background: rgba(255,255,255,0.15); transform: translateY(-2px); }
    .nf-btn-ghost {
        background: rgba(255,107,53,0.1);
        color: #f7a240;
        border: 1.5px solid rgba(255,107,53,0.25);
    }
    .nf-btn-ghost:hover { background: rgba(255,107,53,0.2); transform: translateY(-2px); }

    /* Quick region links */
    .nf-regions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        justify-content: center;
        margin-bottom: 28px;
    }
    .nf-region-tag {
        padding: 7px 14px;
        background: rgba(255,255,255,0.06);
        border: 1px solid rgba(255,255,255,0.12);
        color: rgba(255,255,255,0.75);
        border-radius: 20px;
        font-size: 12.5px;
        font-weight: 600;
        text-decoration: none;
        transition: all .2s;
    }
    .nf-region-tag:hover { background: #FF6B35; color: #fff; border-color: #FF6B35; }

    /* Footer tip */
    .nf-tip {
        font-size: 13px;
        color: rgba(255,255,255,0.4);
    }
    .nf-tip a { color: #FF6B35; text-decoration: none; font-weight: 600; }
    .nf-tip a:hover { text-decoration: underline; }

    /* Responsive */
    @media(max-width:600px) {
        .nf-card { padding: 44px 28px 36px; }
        .nf-card h1 { font-size: 24px; }
        .nf-actions { flex-direction: column; align-items: center; }
    }
    </style>
</head>
<body>
<?php include 'includes/header.php'; ?>

<section class="nf-hero">
    <!-- Flying plane -->
    <div class="nf-plane-track">✈️</div>

    <div class="nf-card">
        <!-- Animated icon -->
        <div class="nf-icon-wrap">
            <i class="fas fa-map-marked-alt"></i>
        </div>

        <h1>No Packages <span>Found</span></h1>

        <?php if($search || $region || $state): ?>
        <div class="nf-context">
            <i class="fas fa-search"></i>
            No results for
            <?php
            $parts = [];
            if($search) $parts[] = '"'.$search.'"';
            if($region) $parts[] = $region;
            if($state)  $parts[] = $state;
            echo implode(' · ', $parts);
            ?>
        </div>
        <?php endif; ?>

        <div class="nf-divider"></div>

        <p>We couldn't find any packages matching your filters. Try exploring our popular destinations or broaden your search to discover amazing India!</p>

        <!-- Action buttons -->
        <div class="nf-actions" style="margin-top:28px;">
            <a href="packages.php" class="nf-btn nf-btn-primary">
                <i class="fas fa-compass"></i> Browse All Packages
            </a>
            <a href="index.php" class="nf-btn nf-btn-outline">
                <i class="fas fa-home"></i> Back to Home
            </a>
        </div>

        <!-- Quick region shortcuts -->
        <p style="color:rgba(255,255,255,0.45);font-size:12px;margin-bottom:12px;">Explore by region</p>
        <div class="nf-regions">
            <a href="packages.php?region=North+India"  class="nf-region-tag">🏔️ North India</a>
            <a href="packages.php?region=South+India"  class="nf-region-tag">🌴 South India</a>
            <a href="packages.php?region=East+India"   class="nf-region-tag">🌊 East India</a>
            <a href="packages.php?region=West+India"   class="nf-region-tag">🏜️ West India</a>
        </div>

        <p class="nf-tip">
            Want a custom trip? <a href="contact.php">Talk to our travel experts</a>
        </p>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
</body>
</html>
