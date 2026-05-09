<?php
require_once 'config.php';

// Load states for cascade dropdowns
$statesData = [];
$sq = $conn->query("SELECT DISTINCT region, state FROM packages WHERE status='active' ORDER BY region, state");
if ($sq) while ($row = $sq->fetch_assoc()) $statesData[$row['region']][] = $row['state'];

$placeCatsData = [];
$cq = $conn->query("SELECT DISTINCT region, state, place_category FROM packages WHERE status='active' ORDER BY place_category");
if ($cq) while ($row = $cq->fetch_assoc()) $placeCatsData[$row['region']][$row['state']][] = $row['place_category'];

$region = isset($_GET['region']) ? sanitize_input($_GET['region']) : '';
$state  = isset($_GET['state'])  ? sanitize_input($_GET['state'])  : '';
$place  = isset($_GET['place'])  ? sanitize_input($_GET['place'])  : '';

$r = $region ? mysqli_real_escape_string($conn, $region) : '';
$s = $state  ? mysqli_real_escape_string($conn, $state)  : '';
$p = $place  ? mysqli_real_escape_string($conn, $place)  : '';

// ── Smart 4-level fallback search ─────────────────────────────────────────
// Level 1: Exact match  — region + state + category
// Level 2: Same region  + same category (drop state)
// Level 3: Same category only (any region / state)
// Level 4: No packages available — show empty state

$result      = null;
$match_level = 0;   // 1=exact, 2=region+cat, 3=cat only, 0=nothing

function runQuery($conn, $where) {
    return mysqli_query($conn, "SELECT * FROM packages WHERE status='active' AND $where ORDER BY created_at DESC");
}

// Level 1 — exact
if ($r && $s && $p) {
    $res = runQuery($conn, "region='$r' AND state='$s' AND place_category='$p'");
    if ($res && mysqli_num_rows($res) > 0) { $result = $res; $match_level = 1; }
} elseif ($r && $s) {
    $res = runQuery($conn, "region='$r' AND state='$s'");
    if ($res && mysqli_num_rows($res) > 0) { $result = $res; $match_level = 1; }
} elseif ($r && $p) {
    $res = runQuery($conn, "region='$r' AND place_category='$p'");
    if ($res && mysqli_num_rows($res) > 0) { $result = $res; $match_level = 1; }
} elseif ($r) {
    $res = runQuery($conn, "region='$r'");
    if ($res && mysqli_num_rows($res) > 0) { $result = $res; $match_level = 1; }
} elseif ($p) {
    $res = runQuery($conn, "place_category='$p'");
    if ($res && mysqli_num_rows($res) > 0) { $result = $res; $match_level = 1; }
}

// Level 2 — same region + same category (only when state caused the miss)
if (!$result && $r && $s && $p) {
    $res = runQuery($conn, "region='$r' AND place_category='$p'");
    if ($res && mysqli_num_rows($res) > 0) { $result = $res; $match_level = 2; }
}

// Also level 2 — same region only (when category caused the miss)
if (!$result && $r && $p) {
    $res = runQuery($conn, "region='$r'");
    if ($res && mysqli_num_rows($res) > 0) { $result = $res; $match_level = 2; }
}

// Level 3 — same category across all regions
if (!$result && $p) {
    $res = runQuery($conn, "place_category='$p'");
    if ($res && mysqli_num_rows($res) > 0) { $result = $res; $match_level = 3; }
}

// Level 3b — same region any category (last resort before empty)
if (!$result && $r) {
    $res = runQuery($conn, "region='$r'");
    if ($res && mysqli_num_rows($res) > 0) { $result = $res; $match_level = 3; }
}

// Build human-readable "you searched for" string
$searched_parts = [];
if ($region) $searched_parts[] = $region;
if ($state)  $searched_parts[] = $state;
if ($place)  $searched_parts[] = $place;
$searched_label = implode(' › ', $searched_parts);

// Build fallback message
$fallback_msg = '';
if ($match_level === 2) {
    if ($r && $p)
        $fallback_msg = "No <strong>$state</strong> packages found for <strong>$place</strong>. Showing other <strong>$place</strong> packages in <strong>$region</strong>.";
    else
        $fallback_msg = "No exact match found. Showing other packages in <strong>$region</strong>.";
} elseif ($match_level === 3) {
    if ($p)
        $fallback_msg = "No packages found in <strong>$region</strong> for <strong>$place</strong>. Showing <strong>$place</strong> packages from other regions.";
    elseif ($r)
        $fallback_msg = "No <strong>$place</strong> packages found. Showing other packages in <strong>$region</strong>.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <style>body { visibility: hidden; }</style>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Results - JourneyMitra</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    .fallback-banner {
        display:flex; align-items:flex-start; gap:14px;
        background:#fff8f0; border:1.5px solid #ffd9b8;
        border-left:5px solid var(--primary-color);
        padding:18px 22px; border-radius:10px; margin-bottom:28px;
    }
    .fallback-banner i { color:var(--primary-color); font-size:22px; flex-shrink:0; margin-top:2px; }
    .fallback-banner p { margin:0; color:#555; font-size:15px; line-height:1.6; }
    .fallback-banner .searched { font-size:13px; color:#999; margin-top:4px; }
    .results-count {
        font-size:15px; color:#666; margin-bottom:24px;
        padding:10px 16px; background:#f8f9fa; border-radius:8px;
        display:inline-block;
    }
    .results-count strong { color:var(--dark-color); }
    </style>
</head>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        document.body.style.visibility = "visible";
    });
</script>

<body>
    <?php include 'includes/header.php'; ?>

    <section class="package-search">
        <div class="container">
            <h2>Refine Your Search</h2>
            <form action="search.php" method="GET" class="search-form">
                <div class="form-row">
                    <div class="form-group">
                        <label>Select Region</label>
                        <div class="input-icon">
                            <i class="fas fa-map-marked-alt"></i>
                            <select name="region" id="region">
                                <option value="">All Regions</option>
                                <option value="West India"  <?= $region == 'West India'  ? 'selected' : '' ?>>West India</option>
                                <option value="North India" <?= $region == 'North India' ? 'selected' : '' ?>>North India</option>
                                <option value="South India" <?= $region == 'South India' ? 'selected' : '' ?>>South India</option>
                                <option value="East India"  <?= $region == 'East India'  ? 'selected' : '' ?>>East India</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Select State</label>
                        <div class="input-icon">
                            <i class="fas fa-flag"></i>
                            <select name="state" id="state">
                                <option value="">All States</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Select Place Category</label>
                        <div class="input-icon">
                            <i class="fas fa-hiking"></i>
                            <select name="place" id="place">
                                <option value="">All Categories</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <button type="submit" class="btn btn-search">
                            <i class="fas fa-search"></i> Search Packages
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </section>

    <section class="packages-list">
        <div class="container">

            <?php if ($match_level > 1 && $fallback_msg): ?>
            <div class="fallback-banner">
                <i class="fas fa-info-circle"></i>
                <div>
                    <p><?= $fallback_msg ?></p>
                    <?php if ($searched_label): ?>
                    <p class="searched"><i class="fas fa-search"></i> You searched: <em><?= htmlspecialchars($searched_label) ?></em></p>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>

            <?php if ($result && mysqli_num_rows($result) > 0): ?>
                <div class="results-count">
                    <?php if ($match_level === 1): ?>
                        <i class="fas fa-check-circle" style="color:#27ae60;"></i>
                        Found <strong><?= mysqli_num_rows($result) ?></strong> package(s) matching your search
                    <?php else: ?>
                        <i class="fas fa-th-large" style="color:var(--primary-color);"></i>
                        Showing <strong><?= mysqli_num_rows($result) ?></strong> related package(s)
                    <?php endif; ?>
                </div>
                <div class="packages-grid">
                    <?php while ($package = $result->fetch_assoc()): ?>
                    <div class="package-card">
                        <div class="package-image">
                            <img src="images/packages/<?= implode('/', array_map('rawurlencode', explode('/', $package['image']))) ?>"
                                 loading="lazy" decoding="async"
                                 onerror="this.src='images/packages/default.jpg';">
                            <span class="package-price">₹<?= number_format($package['price']) ?></span>
                            <span class="package-region"><?= htmlspecialchars($package['region']) ?></span>
                        </div>
                        <div class="package-info">
                            <h3><?= htmlspecialchars($package['package_name']) ?></h3>
                            <p class="package-location">
                                <i class="fas fa-map-marker-alt"></i>
                                <?= htmlspecialchars($package['place_name']) ?>, <?= htmlspecialchars($package['state']) ?>
                            </p>
                            <p class="package-category">
                                <i class="fas fa-tag"></i> <?= htmlspecialchars($package['place_category']) ?>
                            </p>
                            <p class="package-duration">
                                <i class="fas fa-clock"></i> <?= htmlspecialchars($package['duration']) ?>
                            </p>
                            <p class="package-desc"><?= substr(htmlspecialchars($package['description']), 0, 120) ?>...</p>
                            <a href="package-details.php?id=<?= $package['id'] ?>" class="btn btn-secondary">
                                View Details <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </div>

            <?php else: ?>
                <div class="no-packages">
                    <i class="fas fa-map-marked-alt" style="font-size:64px;color:#ddd;display:block;margin-bottom:20px;"></i>
                    <h2>No Packages Available</h2>
                    <p style="color:#888;margin:10px 0 24px;">
                        <?php if ($searched_label): ?>
                            We couldn't find any packages for <strong><?= htmlspecialchars($searched_label) ?></strong>.
                        <?php else: ?>
                            No packages match your search criteria.
                        <?php endif; ?>
                    </p>
                    <a href="packages.php" class="btn btn-primary"><i class="fas fa-th-large"></i> Browse All Packages</a>
                </div>
            <?php endif; ?>

        </div>
    </section>

    <?php include 'includes/footer.php'; ?>
    <script src="js/main.js"></script>
    <script>
    (function() {
        const initialRegion = "<?= addslashes($region) ?>";
        const initialState  = "<?= addslashes($state) ?>";
        const initialPlace  = "<?= addslashes($place) ?>";
        function setInitials() {
            const regionEl = document.getElementById('region');
            const stateEl  = document.getElementById('state');
            const placeEl  = document.getElementById('place');
            if (!regionEl) return;
            if (initialRegion) { regionEl.value = initialRegion; regionEl.dispatchEvent(new Event('change')); }
            setTimeout(() => {
                if (stateEl && initialState) { stateEl.value = initialState; stateEl.dispatchEvent(new Event('change')); }
                setTimeout(() => { if (placeEl && initialPlace) placeEl.value = initialPlace; }, 50);
            }, 50);
        }
        document.readyState === 'loading' ? document.addEventListener('DOMContentLoaded', setInitials) : setInitials();
    })();
    </script>
<script>
window.serverStatesByRegion = <?= json_encode($statesData) ?>;
    window.serverPlaceCats = <?= json_encode($placeCatsData) ?>;
    window.__initialFilters = { region: "<?= addslashes($region) ?>", state: "<?= addslashes($state) ?>", place: "<?= addslashes($place) ?>" };
</script>
</body>
</html>
