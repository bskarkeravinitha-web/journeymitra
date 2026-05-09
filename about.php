<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - JourneyMitra</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    .about-section { padding: 60px 0; }
    .about-content { display: grid; grid-template-columns: 1fr 1fr; gap: 50px; align-items: center; margin-bottom: 60px; }
    .about-image { width: 100%; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
    .about-text h2 { font-size: 32px; color: var(--primary-color); margin-bottom: 20px; }
    .about-text p { line-height: 1.8; color: #666; margin-bottom: 15px; }
    .stats-boxes { display: grid; grid-template-columns: repeat(4, 1fr); gap: 30px; margin: 60px 0; }
    .stat-box { background: #fff; padding: 30px; border-radius: 10px; text-align: center; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
    .stat-box i { font-size: 50px; color: var(--primary-color); margin-bottom: 15px; }
    .stat-box h3 { font-size: 36px; color: var(--dark-color); margin-bottom: 10px; }
    .values-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 30px; }
    .value-card { background: #fff; padding: 40px 30px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); text-align: center; }
    .value-card i { font-size: 60px; color: var(--accent-color); margin-bottom: 20px; }
    .value-card h3 { font-size: 24px; color: var(--dark-color); margin-bottom: 15px; }
    @media (max-width: 768px) {
        .about-content, .stats-boxes, .values-grid { grid-template-columns: 1fr; }
    }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <section class="page-header" style="background-image: url('images/top_banner2.jpg')">
        <div class="page-header-overlay">
            <div class="container">
                <h1>About JourneyMitra</h1>
                <div class="breadcrumb">
                    <ul>
                        <li><a href="index.php">Home</a></li>
                        <li><i class="fas fa-chevron-right"></i></li>
                        <li>About Us</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section class="about-section">
        <div class="container">
            <div class="about-content">
                <div>
                    <img src="images/aboutus.png" alt="About JourneyMitra" class="about-image" onerror="this.src='images/packages/default.jpg'" loading="lazy" decoding="async">
                </div>
                <div class="about-text">
                    <h2>Your Trusted Travel Partner</h2>
                    <p>Welcome to JourneyMitra, your companion in exploring the incredible beauty and diversity of India. We are passionate about creating unforgettable travel experiences that connect you with the rich culture, stunning landscapes, and warm hospitality that India has to offer.</p>
                    <p>Since our inception, we have been dedicated to providing personalized travel solutions that cater to every traveler's unique needs. Whether you're seeking spiritual enlightenment at ancient temples, adventure in the mountains, relaxation on pristine beaches, or cultural immersion in vibrant cities, we have the perfect journey for you.</p>
                    <p>Our team of experienced travel experts works tirelessly to craft itineraries that showcase the best of India while ensuring comfort, safety, and value for money. We believe that travel is not just about visiting places – it's about creating memories that last a lifetime.</p>
                </div>
            </div>

            <div class="stats-boxes">
                <div class="stat-box">
                    <i class="fas fa-users"></i>
                    <h3>5000+</h3>
                    <p>Happy Travelers</p>
                </div>
                <div class="stat-box">
                    <i class="fas fa-map-marked-alt"></i>
                    <h3>150+</h3>
                    <p>Destinations</p>
                </div>
                <div class="stat-box">
                    <i class="fas fa-award"></i>
                    <h3>10+</h3>
                    <p>Years Experience</p>
                </div>
                <div class="stat-box">
                    <i class="fas fa-star"></i>
                    <h3>4.8/5</h3>
                    <p>Customer Rating</p>
                </div>
            </div>

            <div style="text-align: center; margin: 60px 0;">
                <h2 style="font-size: 36px; color: var(--dark-color); margin-bottom: 20px;">Our Core Values</h2>
                <p style="color: #666; max-width: 600px; margin: 0 auto 50px;">These principles guide everything we do and shape the experiences we create for our travelers.</p>
            </div>

            <div class="values-grid">
                <div class="value-card">
                    <i class="fas fa-heart"></i>
                    <h3>Customer First</h3>
                    <p>Your satisfaction and happiness are our top priorities. We go the extra mile to ensure your journey exceeds expectations.</p>
                </div>
                <div class="value-card">
                    <i class="fas fa-shield-alt"></i>
                    <h3>Safety & Security</h3>
                    <p>We prioritize your safety with carefully vetted partners, secure accommodations, and 24/7 support throughout your journey.</p>
                </div>
                <div class="value-card">
                    <i class="fas fa-hands-helping"></i>
                    <h3>Authentic Experiences</h3>
                    <p>We connect you with local cultures, traditions, and people for genuine, meaningful travel experiences.</p>
                </div>
                <div class="value-card">
                    <i class="fas fa-leaf"></i>
                    <h3>Responsible Travel</h3>
                    <p>We promote sustainable tourism that respects local communities, cultures, and the environment.</p>
                </div>
                <div class="value-card">
                    <i class="fas fa-handshake"></i>
                    <h3>Transparency</h3>
                    <p>No hidden costs, no surprises. We believe in honest communication and clear pricing.</p>
                </div>
                <div class="value-card">
                    <i class="fas fa-gem"></i>
                    <h3>Quality Service</h3>
                    <p>From booking to journey's end, we deliver exceptional service with attention to every detail.</p>
                </div>
            </div>

            <div style="background: linear-gradient(135deg, var(--primary-color), var(--accent-color)); color: #fff; padding: 60px 40px; border-radius: 15px; text-align: center; margin-top: 60px;">
                <h2 style="font-size: 32px; margin-bottom: 20px;">Ready to Start Your Journey?</h2>
                <p style="font-size: 18px; margin-bottom: 30px; opacity: 0.9;">Let us help you create memories that will last a lifetime</p>
                <div style="display: flex; gap: 20px; justify-content: center; flex-wrap: wrap;">
                    <a href="packages.php" class="btn" style="background: #fff; color: var(--primary-color); padding: 15px 40px;">Browse Packages</a>
                    <a href="contact.php" class="btn" style="background: transparent; border: 2px solid #fff; color: #fff; padding: 15px 40px;">Contact Us</a>
                </div>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>
    
    <script src="js/main.js"></script>
</body>
</html>