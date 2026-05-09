<?php 
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - JourneyMitra</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    .contact-cards {
        padding: 60px 0;
    }
    .cards-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 30px;
        margin-bottom: 50px;
    }
    .contact-card {
        background: #fff;
        padding: 40px 30px;
        border-radius: 10px;
        text-align: center;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        transition: transform 0.3s;
    }
    .contact-card:hover {
        transform: translateY(-10px);
    }
    .contact-card i {
        font-size: 50px;
        color: var(--primary-color);
        margin-bottom: 20px;
    }
    .contact-card h3 {
        color: var(--dark-color);
        margin-bottom: 15px;
    }
    .contact-card p {
        color: #666;
        line-height: 1.8;
    }
    .contact-card a {
        color: var(--secondary-color);
        text-decoration: none;
    }
    .contact-form-section {
        background: var(--light-color);
        padding: 60px 0;
    }
    .form-container {
        max-width: 800px;
        margin: 0 auto;
        background: #fff;
        padding: 50px;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }
    .success-message {
        background: #d4edda;
        color: #155724;
        padding: 15px;
        border-radius: 5px;
        margin-bottom: 20px;
        border: 1px solid #c3e6cb;
    }
    .error-message {
        background: #f8d7da;
        color: #721c24;
        padding: 15px;
        border-radius: 5px;
        margin-bottom: 20px;
        border: 1px solid #f5c6cb;
    }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <section class="page-header" style="background-image: url('images/top_banner3.jpg')">
        <div class="page-header-overlay">
            <div class="container">
                <h1>Contact Us</h1>
                <p>Get in touch with us for any queries</p>
                <div class="breadcrumb">
                    <ul>
                        <li><a href="index.php"><i class="fas fa-home"></i> Home</a></li>
                        <li><i class="fas fa-chevron-right"></i></li>
                        <li>Contact</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Information Cards -->
    <section class="contact-cards">
        <div class="container">
            <h2 style="text-align: center; margin-bottom: 50px; color: var(--dark-color);">Get In Touch</h2>
            <div class="cards-grid">
                <div class="contact-card">
                    <i class="fas fa-map-marker-alt"></i>
                    <h3>Visit Our Office</h3>
                    <p><?= COMPANY_ADDRESS ?></p>
                </div>
                
                <div class="contact-card">
                    <i class="fas fa-phone-alt"></i>
                    <h3>Call Us</h3>
                    <p>
                        <a href="tel:<?= COMPANY_PHONE ?>"><?= COMPANY_PHONE ?></a><br>
                        <small>Mon - Sat: 9:00 AM - 7:00 PM</small>
                    </p>
                </div>
                
                <div class="contact-card">
                    <i class="fas fa-envelope"></i>
                    <h3>Email Us</h3>
                    <p>
                        <a href="mailto:<?= COMPANY_EMAIL ?>"><?= COMPANY_EMAIL ?></a><br>
                        <small>We'll respond within 24 hours</small>
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Form -->
    <section class="contact-form-section">
        <div class="container">
            <div class="form-container">
                <h2 style="text-align: center; margin-bottom: 30px; color: var(--dark-color);">Send Us a Message</h2>
                
                <?php if(isset($_SESSION['success'])): ?>
                <div class="success-message">
                    <i class="fas fa-check-circle"></i> <?= $_SESSION['success'] ?>
                </div>
                <?php unset($_SESSION['success']); endif; ?>
                
                <?php if(isset($_SESSION['error'])): ?>
                <div class="error-message">
                    <i class="fas fa-exclamation-circle"></i> <?= $_SESSION['error'] ?>
                </div>
                <?php unset($_SESSION['error']); endif; ?>
                
                <form method="POST" action="process-contact.php" id="contactForm" novalidate>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Full Name *</label>
                            <input type="text" name="name" id="ct_name" placeholder="Your full name">
                            <div class="field-error" id="ct_name_err"><i class="fas fa-exclamation-circle"></i> <span></span></div>
                        </div>
                        <div class="form-group">
                            <label>Email Address *</label>
                            <input type="email" name="email" id="ct_email" placeholder="you@example.com">
                            <div class="field-error" id="ct_email_err"><i class="fas fa-exclamation-circle"></i> <span></span></div>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Phone Number</label>
                            <div class="phone-wrap" id="ct_phone_wrap">
                                <span class="phone-prefix">🇮🇳 +91</span>
                                <input type="tel" name="phone" id="ct_phone" maxlength="10" placeholder="10-digit mobile">
                            </div>
                            <div class="field-error" id="ct_phone_err"><i class="fas fa-exclamation-circle"></i> <span></span></div>
                        </div>
                        <div class="form-group">
                            <label>Subject</label>
                            <input type="text" name="subject" id="ct_subject" placeholder="What is this about?">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Message *</label>
                        <textarea name="message" id="ct_message" rows="6" placeholder="Write your message here..."></textarea>
                        <div class="field-error" id="ct_msg_err"><i class="fas fa-exclamation-circle"></i> <span></span></div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary" style="width: 100%;">
                        <i class="fas fa-paper-plane"></i> Send Message
                    </button>
                </form>
            </div>
        </div>
    </section>



    <?php include 'includes/footer.php'; ?>
    
    

    <script src="js/main.js"></script>
</body>
</html>