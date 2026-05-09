<?php 
require_once 'config.php';

$statesData = [];
$stateQuery = $conn->query("SELECT DISTINCT region, state FROM packages WHERE status='active' ORDER BY region, state");
if ($stateQuery) while ($row = $stateQuery->fetch_assoc()) $statesData[$row['region']][] = $row['state'];

$placeCatsData = [];
$catQuery = $conn->query("SELECT DISTINCT region, state, place_category FROM packages WHERE status='active' ORDER BY place_category");
if ($catQuery) while ($row = $catQuery->fetch_assoc()) $placeCatsData[$row['region']][$row['state']][] = $row['place_category'];

$celebrity_reviews = [
    [
        'display_name' => 'Ranveer Singh',
        'rating'       => 5,
        'review'       => 'JourneyMitra took me on an unforgettable adventure! The Golden Desert Safari in Jaisalmer was pure magic — camel rides at sunset, bonfire under the stars. Every thrill-seeker must do this!',
        'package_name' => 'Golden Jaisalmer Desert Safari',
        'pkg_image'    => 'slider/s1.jpg',
        'place_name'   => 'Jaisalmer',
        'state'        => 'Rajasthan',
    ],
    [
        'display_name' => 'Deepika Padukone',
        'rating'       => 5,
        'review'       => 'A truly soul-refreshing experience. Floating on a houseboat through emerald Kerala canals, fresh coconut seafood, and the most peaceful sunrise I have ever witnessed. JourneyMitra makes perfection look effortless.',
        'package_name' => 'Kerala Backwaters Cruise',
        'pkg_image'    => 'slider/sl2.jpg',
        'place_name'   => 'Alleppey',
        'state'        => 'Kerala',
    ],
    [
        'display_name' => 'Virat Kohli',
        'rating'       => 4,
        'review'       => 'Between my cricket schedule I always look for a quick escape. The Coorg Hill Station package gave me exactly that — misty mountains, coffee plantation walks, and total serenity. Flawlessly handled!',
        'package_name' => 'Coorg Coffee Trails',
        'pkg_image'    => 'slider/s3.avif',
        'place_name'   => 'Coorg',
        'state'        => 'Karnataka',
    ],
    [
        'display_name' => 'Priyanka Chopra',
        'rating'       => 4,
        'review'       => 'JourneyMitra showed me India like never before. The Varanasi Spiritual Journey was deeply moving — the Ganga Aarti at dusk, ancient ghats, and warm hospitality left me completely speechless.',
        'package_name' => 'Varanasi Spiritual Journey',
        'pkg_image'    => 'slider/s1.jpg',
        'place_name'   => 'Varanasi',
        'state'        => 'Uttar Pradesh',
    ],
    [
        'display_name' => 'MS Dhoni',
        'rating'       => 3,
        'review'       => 'A champion team deserves champion travel! The Ladakh bike expedition was the greatest adventure I could have asked for. Breathtaking passes, pristine lakes, zero network — pure bliss. Flawless experience!',
        'package_name' => 'Ladakh Bike Expedition',
        'pkg_image'    => 'slider/sl2.jpg',
        'place_name'   => 'Leh',
        'state'        => 'Ladakh',
    ],
];

// ── Real customer reviews from DB ─────────────────────────────────────────
$db_reviews = [];
$r1 = $conn->query(
    "SELECT r.id, r.name AS display_name, r.rating, r.review,
            p.package_name, p.image AS pkg_image, p.place_name, p.state
     FROM reviews r
     LEFT JOIN packages p ON r.package_id = p.id
     WHERE r.status='approved'
     ORDER BY r.created_at DESC LIMIT 10"
);
if ($r1) while ($row = $r1->fetch_assoc()) $db_reviews[] = $row;

// Add default celebrity reviews alongside real customer reviews
$all_reviews = array_merge($celebrity_reviews, $db_reviews);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <style>
    body {
        visibility: hidden;
    }
    </style>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JourneyMitra - Discover India with Us</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=Manrope:wght@400;600;700&display=swap">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        document.body.style.visibility = "visible";
    });
</script>

<body>
    <?php include 'includes/header.php'; ?>
    
    <!-- Hero Slider -->
    <section class="hero-slider">
        <div class="slider-container">
            <!-- Slide 1 -->
            <div class="slide active" style="background-image:url('images/slider/slider.jpg');">
                <!-- <div class="slide-overlay"></div>
                <div class="slide-content">
                    <span class="slide-tag"><i class="fas fa-map-marker-alt"></i> Incredible India</span>
                    <h1>Explore the <span class="slide-highlight">Beauty</span> of India</h1>
                    <p>Discover breathtaking destinations, ancient temples & vibrant cultures</p>
                    <div class="slide-btns">
                        <a href="packages.php" class="slide-btn-primary">Explore Packages <i class="fas fa-arrow-right"></i></a>
                        <a href="#search-section" class="slide-btn-outline">Plan Your Trip</a>
                    </div>
                </div> -->
            </div>
            <!-- Slide 2 -->
            <!-- <div class="slide" style="background-image: url('images/slider/sl2.jpg')">
                <div class="slide-overlay"></div>
                <div class="slide-content">
                    <span class="slide-tag"><i class="fas fa-umbrella-beach"></i> Coastal Escapes</span>
                    <h1>Pristine <span class="slide-highlight">Beaches</span> Await You</h1>
                    <p>From Goa's golden shores to Kerala's backwaters — paradise is closer than you think</p>
                    <div class="slide-btns">
                        <a href="packages.php?place=Beaches" class="slide-btn-primary">Beach Packages <i class="fas fa-arrow-right"></i></a>
                        <a href="contact.php" class="slide-btn-outline">Get in Touch</a>
                    </div>
                </div>
            </div> -->
            <!-- Slide 3 -->
            <!-- <div class="slide" style="background-image: url('images/slider/s3.avif')">
                <div class="slide-overlay"></div>
                <div class="slide-content">
                    <span class="slide-tag"><i class="fas fa-mountain"></i> Adventure Awaits</span>
                    <h1>Himalayan <span class="slide-highlight">Adventures</span> Call You</h1>
                    <p>Trek through misty mountains, ancient monasteries and snow-capped Himalayan peaks</p>
                    <div class="slide-btns">
                        <a href="packages.php?place=Mountains" class="slide-btn-primary">Adventure Tours <i class="fas fa-arrow-right"></i></a>
                        <a href="about.php" class="slide-btn-outline">About Us</a>
                    </div>
                </div>
            </div> -->
        </div>
    </section>

    <!-- Search Section (below slider, like packages page) -->
    <section class="package-search home-slider-search">
        <div class="container">
            <h2>Discover Your Perfect Destination</h2>
            <form action="search.php" method="GET" class="search-form">
                <div class="form-row">
                    <div class="form-group">
                        <label><span class="step-badge">Step 1</span> Select Region</label>
                        <div class="input-icon">
                            <i class="fas fa-map-marked-alt"></i>
                            <select name="region" id="region" required>
                                <option value="">Choose Region</option>
                                <option value="West India">West India</option>
                                <option value="North India">North India</option>
                                <option value="South India">South India</option>
                                <option value="East India">East India</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label><span class="step-badge step-inactive" id="step2-badge">Step 2</span> Select State</label>
                        <div class="input-icon">
                            <i class="fas fa-flag"></i>
                            <select name="state" id="state" required>
                                <option value="">Select State</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label><span class="step-badge step-inactive" id="step3-badge">Step 3</span> Select Place Category</label>
                        <div class="input-icon">
                            <i class="fas fa-hiking"></i>
                            <select name="place" id="place" required>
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


    <!-- Featured Packages by Region -->
    <section class="featured-packages">
        <div class="container">
            <h2>Explore India by Region</h2>

            
<!-- West India -->
            <div class="region-section">
                <h3><i class="fas fa-map-marker-alt"></i> West India</h3>
                <div class="carousel-container" data-region="west">
                    <div class="packages-grid region-packages">
                        <?php
                        $west_packages = $conn->query("SELECT * FROM packages WHERE region='West India' AND status='active' ORDER BY RAND() LIMIT 6");
                        while($package = $west_packages->fetch_assoc()):
                        ?>
                        <div class="package-card">
                            <div class="package-image">
                                <img src="images/packages/<?= implode('/', array_map('rawurlencode', explode('/', $package['image']))) ?>" alt="<?= $package['package_name'] ?>" onerror="this.src='images/packages/default.jpg'" loading="lazy" decoding="async">
                                <span class="package-price">₹<?= number_format($package['price']) ?></span>
                            </div>
                            <div class="package-info">
                                <h3><?= htmlspecialchars($package['package_name']) ?></h3>
                                <p class="package-location">
                                    <i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($package['place_name']) ?>, <?= htmlspecialchars($package['state']) ?>
                                </p>
                                <p class="package-duration">
                                    <i class="fas fa-clock"></i> <?= htmlspecialchars($package['duration']) ?>
                                </p>
                                <p class="package-desc"><?= substr(htmlspecialchars($package['description']), 0, 100) ?>...</p>
                                <a href="package-details.php?id=<?= $package['id'] ?>" class="btn btn-secondary">View Details</a>
                            </div>
                        </div>
                        <?php endwhile; ?>
                        <a href="packages.php?region=West%20India" class="view-more-card">
                            <div class="view-more-content">
                                <i class="fas fa-arrow-right"></i>
                                <p>View More<br>Packages</p>
                            </div>
                        </a>
                    </div>
                    
                    <div class="scroll-hint"><i class="fas fa-chevron-down"></i></div>
                </div>
            </div>

            <!-- North India -->
            <div class="region-section">
                <h3><i class="fas fa-map-marker-alt"></i> North India</h3>
                <div class="carousel-container" data-region="north">
                    <div class="packages-grid region-packages">
                        <?php
                        $north_packages = $conn->query("SELECT * FROM packages WHERE region='North India' AND status='active' ORDER BY RAND() LIMIT 6");
                        while($package = $north_packages->fetch_assoc()):
                        ?>
                        <div class="package-card">
                            <div class="package-image">
                                <img src="images/packages/<?= implode('/', array_map('rawurlencode', explode('/', $package['image']))) ?>" alt="<?= $package['package_name'] ?>" onerror="this.src='images/packages/default.jpg'" loading="lazy" decoding="async">
                                <span class="package-price">₹<?= number_format($package['price']) ?></span>
                            </div>
                            <div class="package-info">
                                <h3><?= htmlspecialchars($package['package_name']) ?></h3>
                                <p class="package-location">
                                    <i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($package['place_name']) ?>, <?= htmlspecialchars($package['state']) ?>
                                </p>
                                <p class="package-duration">
                                    <i class="fas fa-clock"></i> <?= htmlspecialchars($package['duration']) ?>
                                </p>
                                <p class="package-desc"><?= substr(htmlspecialchars($package['description']), 0, 100) ?>...</p>
                                <a href="package-details.php?id=<?= $package['id'] ?>" class="btn btn-secondary">View Details</a>
                            </div>
                        </div>
                        <?php endwhile; ?>
                        <a href="packages.php?region=North%20India" class="view-more-card">
                            <div class="view-more-content">
                                <i class="fas fa-arrow-right"></i>
                                <p>View More<br>Packages</p>
                            </div>
                        </a>
                    </div>
                    
                    <div class="scroll-hint"><i class="fas fa-chevron-down"></i></div>
                </div>
            </div>

            <!-- South India -->
            <div class="region-section">
                <h3><i class="fas fa-map-marker-alt"></i> South India</h3>
                <div class="carousel-container" data-region="south">
                    <div class="packages-grid region-packages">
                        <?php
                        $south_packages = $conn->query("SELECT * FROM packages WHERE region='South India' AND status='active' ORDER BY RAND() LIMIT 6");
                        while($package = $south_packages->fetch_assoc()):
                        ?>
                        <div class="package-card">
                            <div class="package-image">
                                <img src="images/packages/<?= implode('/', array_map('rawurlencode', explode('/', $package['image']))) ?>" alt="<?= $package['package_name'] ?>" onerror="this.src='images/packages/default.jpg'" loading="lazy" decoding="async">
                                <span class="package-price">₹<?= number_format($package['price']) ?></span>
                            </div>
                            <div class="package-info">
                                <h3><?= htmlspecialchars($package['package_name']) ?></h3>
                                <p class="package-location">
                                    <i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($package['place_name']) ?>, <?= htmlspecialchars($package['state']) ?>
                                </p>
                                <p class="package-duration">
                                    <i class="fas fa-clock"></i> <?= htmlspecialchars($package['duration']) ?>
                                </p>
                                <p class="package-desc"><?= substr(htmlspecialchars($package['description']), 0, 100) ?>...</p>
                                <a href="package-details.php?id=<?= $package['id'] ?>" class="btn btn-secondary">View Details</a>
                            </div>
                        </div>
                        <?php endwhile; ?>
                        <a href="packages.php?region=South%20India" class="view-more-card">
                            <div class="view-more-content">
                                <i class="fas fa-arrow-right"></i>
                                <p>View More<br>Packages</p>
                            </div>
                        </a>
                    </div>
                    
                    <div class="scroll-hint"><i class="fas fa-chevron-down"></i></div>
                </div>
            </div>

            <!-- East India -->
            <div class="region-section">
                <h3><i class="fas fa-map-marker-alt"></i> East India</h3>
                <div class="carousel-container" data-region="east">
                    <div class="packages-grid region-packages">
                        <?php
                        $east_packages = $conn->query("SELECT * FROM packages WHERE region='East India' AND status='active' ORDER BY RAND() LIMIT 6");
                        $east_count = $east_packages ? $east_packages->num_rows : 0;
                        if ($east_count == 0) {
                            // Fallback: East India packages not yet imported into DB
                            $east_fallback = [
                                ['id'=>0,'package_name'=>'Kaziranga National Park','place_name'=>'Kaziranga','state'=>'Assam','duration'=>'3 Days','price'=>8500,'description'=>'UNESCO World Heritage — Kaziranga has the highest density of one-horned rhinos.','image'=>'east india/kaziranga-national-park-assam.webp'],
                                ['id'=>0,'package_name'=>'Darjeeling Tea Hills Retreat','place_name'=>'Darjeeling','state'=>'West Bengal','duration'=>'4 Days','price'=>8500,'description'=>'The Queen of the Hills — Darjeeling with its UNESCO toy train and tea garden tours.','image'=>'east india/darjeeling-hills-west-bengal.jpg'],
                                ['id'=>0,'package_name'=>'Puri Beach Odisha','place_name'=>'Puri','state'=>'Odisha','duration'=>'3 Days','price'=>5500,'description'=>'Sacred and scenic Puri Beach with the Jagannath Temple and golden sands.','image'=>'east india/puri-beach-odisha.jpg'],
                                ['id'=>0,'package_name'=>'Kamakhya Temple Guwahati','place_name'=>'Guwahati','state'=>'Assam','duration'=>'2 Days','price'=>3500,'description'=>'One of India\'s most powerful Shakti Peethas — the Kamakhya Temple.','image'=>'east india/kamakhya-temple-dispur-assam.jpg'],
                            ];
                            foreach ($east_fallback as $package):
                        ?>
                        <div class="package-card">
                            <div class="package-image">
                                <img src="images/packages/<?= implode('/', array_map('rawurlencode', explode('/', $package['image']))) ?>" alt="<?= $package['package_name'] ?>" onerror="this.src='images/packages/default.jpg'" loading="lazy">
                                <span class="package-price">₹<?= number_format($package['price']) ?></span>
                            </div>
                            <div class="package-info">
                                <h3><?= htmlspecialchars($package['package_name']) ?></h3>
                                <p class="package-location"><i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($package['place_name']) ?>, <?= htmlspecialchars($package['state']) ?></p>
                                <p class="package-duration"><i class="fas fa-clock"></i> <?= htmlspecialchars($package['duration']) ?></p>
                                <p class="package-desc"><?= substr(htmlspecialchars($package['description']), 0, 100) ?>...</p>
                                <a href="packages.php?region=East+India" class="btn btn-secondary">View Details</a>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        <?php } else { while($package = $east_packages->fetch_assoc()):
                        ?>
                        <div class="package-card">
                            <div class="package-image">
                                <img src="images/packages/<?= implode('/', array_map('rawurlencode', explode('/', $package['image']))) ?>" alt="<?= $package['package_name'] ?>" onerror="this.src='images/packages/default.jpg'" loading="lazy" decoding="async">
                                <span class="package-price">₹<?= number_format($package['price']) ?></span>
                            </div>
                            <div class="package-info">
                                <h3><?= htmlspecialchars($package['package_name']) ?></h3>
                                <p class="package-location">
                                    <i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($package['place_name']) ?>, <?= htmlspecialchars($package['state']) ?>
                                </p>
                                <p class="package-duration">
                                    <i class="fas fa-clock"></i> <?= htmlspecialchars($package['duration']) ?>
                                </p>
                                <p class="package-desc"><?= substr(htmlspecialchars($package['description']), 0, 100) ?>...</p>
                                <a href="package-details.php?id=<?= $package['id'] ?>" class="btn btn-secondary">View Details</a>
                            </div>
                        </div>
                        <?php endwhile; } ?>
                        <a href="packages.php?region=East%20India" class="view-more-card">
                            <div class="view-more-content">
                                <i class="fas fa-arrow-right"></i>
                                <p>View More<br>Packages</p>
                            </div>
                        </a>
                    </div>
                    
                    <div class="scroll-hint"><i class="fas fa-chevron-down"></i></div>
                </div>
            </div>
        </div>
    </section>


    <!-- ── Reviews (dark testimonial slider) ── -->
    <section class="reviews-section reviews-dark" id="reviewsSection">
        <div class="container">
            <div class="reviews-top">
                <!-- <span class="reviews-tag">Testimonials</span> -->
                <h2 class="reviews-title">What our Clients are <span class="reviews-highlight">Saying</span></h2>
                <p class="reviews-subtitle">Discover real stories from travelers who unlocked growth, efficiency, and success with JourneyMitra.</p>
            </div>

            <div class="reviews-stage" id="reviewsStage"></div>

            <div class="reviews-controls">
                <button class="reviews-nav prev" type="button" aria-label="Previous reviews">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <div class="reviews-dots" id="reviewsDots"></div>
                <button class="reviews-nav next" type="button" aria-label="Next reviews">
                    <i class="fas fa-chevron-right"></i>
                </button>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

    <!-- reviewsData MUST come before main.js so the carousel script can read it -->

    <script>
    window.serverStatesByRegion = <?= json_encode($statesData) ?>;
    window.serverPlaceCats = <?= json_encode($placeCatsData) ?>;
    const reviewsData = <?= json_encode(array_values($all_reviews)) ?>;
    // reviewsData is array of customer reviews from DB
    </script>
    <script src="js/main.js"></script>
</body>
</html>