<?php 
require_once 'config.php';

$statesData = [];
$stateQuery = $conn->query("SELECT DISTINCT region, state FROM packages WHERE status='active' ORDER BY region, state");
if ($stateQuery) while ($row = $stateQuery->fetch_assoc()) $statesData[$row['region']][] = $row['state'];

$placeCatsData = [];
$catQuery = $conn->query("SELECT DISTINCT region, state, place_category FROM packages WHERE status='active' ORDER BY place_category");
if ($catQuery) while ($row = $catQuery->fetch_assoc()) $placeCatsData[$row['region']][$row['state']][] = $row['place_category'];

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$region = isset($_GET['region']) ? mysqli_real_escape_string($conn, $_GET['region']) : '';
$state  = isset($_GET['state'])  ? mysqli_real_escape_string($conn, $_GET['state'])  : '';
$place  = isset($_GET['place'])  ? mysqli_real_escape_string($conn, $_GET['place'])  : '';

$perPage     = 12;
$currentPage = max(1, (int)($_GET['page'] ?? 1));
$offset      = ($currentPage - 1) * $perPage;

$conditions = [];
if (!empty($search)) $conditions[] = "(package_name LIKE '%$search%' OR place_name LIKE '%$search%' OR state LIKE '%$search%' OR region LIKE '%$search%')";
if (!empty($region)) $conditions[] = "region = '$region'";
if (!empty($state))  $conditions[] = "state = '$state'";
if (!empty($place))  $conditions[] = "place_category = '$place'";

$where = !empty($conditions) ? " WHERE " . implode(" AND ", $conditions) : "";

$countResult = $conn->query("SELECT COUNT(*) as total FROM packages" . $where);
$totalRow    = $countResult->fetch_assoc();
$totalPkgs   = (int)$totalRow['total'];
$totalPages  = max(1, (int)ceil($totalPkgs / $perPage));
if ($currentPage > $totalPages) $currentPage = $totalPages;

if ($totalPkgs === 0) redirect('packages-not-available.php');

$orderBy = empty($region) ? 'RAND()' : 'place_category, package_name';
$result = $conn->query("SELECT * FROM packages{$where} ORDER BY $orderBy LIMIT $perPage OFFSET $offset");

$filtersApplied = !empty($search) || !empty($region) || !empty($state) || !empty($place);

function pageUrl($page) {
    $params = $_GET; $params['page'] = $page;
    return 'packages.php?' . http_build_query($params);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <style>body { visibility: hidden; }</style>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tour Packages - JourneyMitra</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    .pagination {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        padding: 44px 0 24px;
        flex-wrap: wrap;
    }
    .pagination a,
    .pagination span {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 44px;
        height: 44px;
        padding: 0 4px;
        border-radius: 10px;
        border: 1.5px solid #e0e0e0;
        font-size: 14px;
        font-weight: 600;
        color: #444;
        text-decoration: none;
        background: #fff;
        transition: all .2s;
        box-shadow: 0 1px 4px rgba(0,0,0,.06);
    }
    .pagination a:hover { background: var(--primary-color); border-color: var(--primary-color); color: #fff; box-shadow: 0 3px 10px rgba(255,107,53,.3); }
    .pagination .pg-active { background: var(--primary-color); border-color: var(--primary-color); color: #fff; pointer-events: none; box-shadow: 0 3px 10px rgba(255,107,53,.35); }
    .pagination .pg-dots { border: none; background: none; box-shadow: none; color: #bbb; font-size: 18px; min-width: 28px; }
    .pagination .pg-disabled { opacity: .3; pointer-events: none; }
    .pkg-count-info { text-align:center; font-size:13px; color:#999; margin-bottom:4px; }
    </style>
</head>
<script>document.addEventListener("DOMContentLoaded",()=>document.body.style.visibility="visible");</script>
<body>
    <?php include 'includes/header.php'; ?>
    
    <section class="page-header" style="background-image: url('images/top_banner1.jpg');">
        <div class="page-header-overlay">
            <div class="container">
                <h1>Explore Our Packages</h1>
                <p>Discover amazing destinations across India</p>
                <div class="breadcrumb"><ul>
                    <li><a href="index.php"><i class="fas fa-home"></i> Home</a></li>
                    <li><i class="fas fa-chevron-right"></i></li>
                    <li>Packages</li>
                </ul></div>
            </div>
        </div>
    </section>

    <section class="package-search">
        <div class="container">
            <form action="packages.php" method="GET" class="search-form">
                <div class="form-row">
                    <div class="form-group">
                        <label>Select Region</label>
                        <div class="input-icon"><i class="fas fa-map-marked-alt"></i>
                            <select name="region" id="region">
                                <option value="">Choose Region</option>
                                <option value="West India"  <?= $region=='West India'  ?'selected':'' ?>>West India</option>
                                <option value="North India" <?= $region=='North India' ?'selected':'' ?>>North India</option>
                                <option value="South India" <?= $region=='South India' ?'selected':'' ?>>South India</option>
                                <option value="East India"  <?= $region=='East India'  ?'selected':'' ?>>East India</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Select State</label>
                        <div class="input-icon"><i class="fas fa-flag"></i>
                            <select name="state" id="state">
                                <option value="">Select State</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Select Place Category</label>
                        <div class="input-icon"><i class="fas fa-hiking"></i>
                            <select name="place" id="place">
                                <option value="">All Categories</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <button type="submit" class="btn btn-search"><i class="fas fa-search"></i> Search Packages</button>
                    </div>
                </div>
            </form>
        </div>
    </section>

    <section class="packages-list" id="packagesSection">
        <div class="container">

            <?php if ($filtersApplied): ?>
            <div class="results-info">
                <p>Found <?= $totalPkgs ?> package(s)<?= $totalPages > 1 ? " &mdash; Page $currentPage of $totalPages" : '' ?></p>
            </div>
            <?php elseif ($totalPages > 1): ?>
            <p class="pkg-count-info">Showing <?= $offset+1 ?>–<?= min($offset+$perPage,$totalPkgs) ?> of <?= $totalPkgs ?> packages</p>
            <?php endif; ?>

            <?php if ($result && $result->num_rows > 0): ?>
            <div class="packages-grid">
                <?php while ($package = $result->fetch_assoc()): ?>
                <div class="package-card">
                    <div class="package-image">
                        <img src="images/packages/<?= implode('/', array_map('rawurlencode', explode('/', $package['image']))) ?>" loading="lazy" decoding="async" onerror="this.src='images/packages/default.jpg';">
                        <span class="package-price">₹<?= number_format($package['price']) ?></span>
                        <span class="package-region"><?= $package['region'] ?></span>
                    </div>
                    <div class="package-info">
                        <h3><?= htmlspecialchars($package['package_name']) ?></h3>
                        <p class="package-location"><i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($package['place_name']) ?>, <?= htmlspecialchars($package['state']) ?></p>
                        <p class="package-category"><i class="fas fa-tag"></i> <?= htmlspecialchars($package['place_category']) ?></p>
                        <p class="package-duration"><i class="fas fa-clock"></i> <?= htmlspecialchars($package['duration']) ?></p>
                        <p class="package-desc"><?= substr(htmlspecialchars($package['description']),0,120) ?>...</p>
                        <a href="package-details.php?id=<?= $package['id'] ?>" class="btn btn-secondary">View Details <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>

            <?php if ($totalPages > 1): ?>
            <nav class="pagination" aria-label="Packages pagination">

                <?php if ($currentPage > 1): ?>
                    <a href="<?= pageUrl($currentPage-1) ?>" class="arrow" title="Previous"><i class="fas fa-chevron-left"></i></a>
                <?php else: ?>
                    <span class="arrow pg-disabled"><i class="fas fa-chevron-left"></i></span>
                <?php endif; ?>

                <?php
                $pages = [];
                if ($totalPages <= 7) {
                    for ($i = 1; $i <= $totalPages; $i++) $pages[] = $i;
                } else {
                    $pages[] = 1;
                    if ($currentPage > 3) $pages[] = '...';
                    for ($i = max(2,$currentPage-1); $i <= min($totalPages-1,$currentPage+1); $i++) $pages[] = $i;
                    if ($currentPage < $totalPages-2) $pages[] = '...';
                    $pages[] = $totalPages;
                }
                foreach ($pages as $p): ?>
                    <?php if ($p === '...'): ?><span class="pg-dots">…</span>
                    <?php elseif ($p == $currentPage): ?><span class="pg-active"><?= $p ?></span>
                    <?php else: ?><a href="<?= pageUrl($p) ?>"><?= $p ?></a>
                    <?php endif; ?>
                <?php endforeach; ?>

                <?php if ($currentPage < $totalPages): ?>
                    <a href="<?= pageUrl($currentPage+1) ?>" class="arrow" title="Next"><i class="fas fa-chevron-right"></i></a>
                <?php else: ?>
                    <span class="arrow pg-disabled"><i class="fas fa-chevron-right"></i></span>
                <?php endif; ?>

            </nav>
            <?php endif; ?>

            <?php else: ?>
            <div class="no-packages">
                <i class="fas fa-exclamation-circle"></i>
                <h2>No Packages Available</h2>
                <p>Sorry, we couldn't find any packages matching your criteria.</p>
                <a href="packages.php" class="btn btn-primary">View All Packages</a>
            </div>
            <?php endif; ?>

        </div>
    </section>

    <?php include 'includes/footer.php'; ?>
    <script>
    window.serverStatesByRegion = <?= json_encode($statesData) ?>;
    window.serverPlaceCats = <?= json_encode($placeCatsData) ?>;
    window.__initialFilters = { region: "<?= addslashes($region) ?>", state: "<?= addslashes($state) ?>", place: "<?= addslashes($place) ?>" };
    </script>
    <script src="js/main.js"></script>
<script>
// On page load, if ?page param exists, scroll to packages section
document.addEventListener('DOMContentLoaded', function() {
    if (window.location.search.includes('page=')) {
        const el = document.getElementById('packagesSection');
        if (el) {
            // Small delay to let page render
            setTimeout(() => {
                const top = el.getBoundingClientRect().top + window.scrollY - 80;
                window.scrollTo({ top: top, behavior: 'smooth' });
            }, 120);
        }
    }
});
// Intercept all pagination link clicks
document.querySelectorAll('.pagination a').forEach(function(link) {
    link.addEventListener('click', function(e) {
        // Save scroll intent in sessionStorage
        sessionStorage.setItem('scrollToPkgs', '1');
    });
});
</script>
</body>
</html>
