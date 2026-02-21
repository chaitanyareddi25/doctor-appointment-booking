<?php
session_start();
require_once 'config.php';

// Check if user is logged in
$isLoggedIn = isset($_SESSION['user_id']);
$userName = $isLoggedIn ? $_SESSION['user_name'] : '';
$userEmail = $isLoggedIn ? $_SESSION['user_email'] : '';
$userId = $isLoggedIn ? $_SESSION['user_id'] : '';

// Handle contact form submission
$contactSuccess = '';
$contactError = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['contact_submit'])) {
    // Get and sanitize form data
    $first_name = sanitize($_POST['first_name']);
    $last_name = sanitize($_POST['last_name']);
    $email = sanitize($_POST['email']);
    $phone = sanitize($_POST['phone']);
    $subject = sanitize($_POST['subject']);
    $message = sanitize($_POST['message']);
    
    // Validation
    if (empty($first_name) || empty($last_name) || empty($email) || empty($phone) || empty($subject) || empty($message)) {
        $contactError = "All fields are required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $contactError = "Invalid email format";
    } elseif (!preg_match('/^[\d\s\-\+\(\)]{8,20}$/', $phone)) {
        $contactError = "Invalid phone number format";
    } else {
        // Create contact_messages table if not exists
        $create_table = "CREATE TABLE IF NOT EXISTS contact_messages (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT,
            first_name VARCHAR(50) NOT NULL,
            last_name VARCHAR(50) NOT NULL,
            email VARCHAR(100) NOT NULL,
            phone VARCHAR(20) NOT NULL,
            subject VARCHAR(100) NOT NULL,
            message TEXT NOT NULL,
            status ENUM('unread', 'read', 'replied') DEFAULT 'unread',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
        )";
        mysqli_query($conn, $create_table);
        
        // Save contact message to database
        if ($isLoggedIn) {
            $insert_query = "INSERT INTO contact_messages (user_id, first_name, last_name, email, phone, subject, message) 
                            VALUES ('$userId', '$first_name', '$last_name', '$email', '$phone', '$subject', '$message')";
        } else {
            $insert_query = "INSERT INTO contact_messages (first_name, last_name, email, phone, subject, message) 
                            VALUES ('$first_name', '$last_name', '$email', '$phone', '$subject', '$message')";
        }
        
        if (mysqli_query($conn, $insert_query)) {
            // Send email notification (configure your mail settings)
            $to = "info@healify.com";
            $email_subject = "New Contact Form: $subject";
            $email_body = "Name: $first_name $last_name\n";
            $email_body .= "Email: $email\n";
            $email_body .= "Phone: $phone\n";
            $email_body .= "Message:\n$message\n\n";
            $email_body .= "Submitted from: " . $_SERVER['REMOTE_ADDR'];
            
            // Uncomment when email is configured
            // mail($to, $email_subject, $email_body, "From: $email");
            
            $contactSuccess = "Thank you for contacting us! We will respond within 2 hours.";
            
            // Clear form data after success
            $_POST = array();
        } else {
            $contactError = "Error sending message. Please try again.";
        }
    }
}

// Get branch information for map
$branches_query = "SELECT * FROM branches WHERE is_headquarters = 1 LIMIT 1";
$branches_result = mysqli_query($conn, $branches_query);
$headquarters = mysqli_fetch_assoc($branches_result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Healify - Contact Us | Doctor Appointment Booking</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f0f7fa;
            color: #1e2b3c;
        }
        
        .navbar {
            background: white;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            padding: 1rem 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        
        .logo {
            font-size: 1.8rem;
            font-weight: 700;
            color: #0b4b6b;
            text-decoration: none;
        }
        
        .logo i {
            color: #2fb5a0;
            margin-right: 8px;
        }
        
        .nav-links {
            display: flex;
            gap: 2rem;
            align-items: center;
        }
        
        .nav-links a {
            text-decoration: none;
            color: #1e3b4f;
            font-weight: 500;
            font-size: 1.1rem;
            transition: 0.3s;
        }
        
        .nav-links a:hover, .nav-links a.active {
            color: #2fb5a0;
            border-bottom: 3px solid #2fb5a0;
            padding-bottom: 5px;
        }
        
        .auth-buttons {
            display: flex;
            gap: 1rem;
            margin-left: 2rem;
        }
        
        .auth-btn {
            padding: 0.5rem 1.5rem;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 600;
            transition: 0.3s;
        }
        
        .login-btn {
            background: transparent;
            border: 2px solid #0b4b6b;
            color: #0b4b6b;
        }
        
        .login-btn:hover {
            background: #0b4b6b;
            color: white;
        }
        
        .register-btn {
            background: #2fb5a0;
            color: white;
        }
        
        .register-btn:hover {
            background: #0b4b6b;
        }
        
        .user-menu {
            display: flex;
            align-items: center;
            gap: 1.5rem;
            margin-left: 2rem;
        }
        
        .user-name {
            color: #0b4b6b;
            font-weight: 600;
        }
        
        .logout-btn {
            background: #ff6b6b;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 10px;
            text-decoration: none;
            transition: 0.3s;
        }
        
        .logout-btn:hover {
            background: #ff5252;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem 5%;
        }
        
        .page-title {
            font-size: 2.5rem;
            color: #0b4b6b;
            margin-bottom: 0.5rem;
        }
        
        .page-subtitle {
            font-size: 1.2rem;
            color: #3a5468;
            margin-bottom: 3rem;
            padding-bottom: 1rem;
            border-bottom: 3px solid #2fb5a0;
        }
        
        /* Quick Actions Bar */
        .quick-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin: 2rem 0 3rem;
        }
        
        .quick-action {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            text-align: center;
            text-decoration: none;
            color: #1e2b3c;
            transition: 0.3s;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            display: block;
        }
        
        .quick-action:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(47,181,160,0.2);
            background: #0b4b6b;
            color: white;
        }
        
        .quick-action:hover i {
            color: white;
        }
        
        .quick-action i {
            font-size: 2.5rem;
            color: #2fb5a0;
            margin-bottom: 1rem;
            transition: 0.3s;
        }
        
        .quick-action h4 {
            margin-bottom: 0.5rem;
            font-size: 1.2rem;
        }
        
        .quick-action p {
            font-size: 0.9rem;
            opacity: 0.8;
        }
        
        /* Contact Grid */
        .contact-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            margin: 2rem 0;
        }
        
        /* Contact Info Cards */
        .info-card {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            transition: 0.3s;
        }
        
        .info-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 35px rgba(47,181,160,0.15);
        }
        
        .info-card h3 {
            color: #0b4b6b;
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
            border-bottom: 2px solid #2fb5a0;
            padding-bottom: 0.5rem;
        }
        
        .info-item {
            display: flex;
            align-items: flex-start;
            margin-bottom: 1.5rem;
        }
        
        .info-icon {
            width: 50px;
            height: 50px;
            background: #e1f2f0;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 1rem;
            flex-shrink: 0;
        }
        
        .info-icon i {
            font-size: 1.5rem;
            color: #2fb5a0;
        }
        
        .info-content {
            flex: 1;
        }
        
        .info-content h4 {
            color: #0b4b6b;
            margin-bottom: 0.3rem;
            font-size: 1.1rem;
        }
        
        .info-content p {
            color: #5a6f7e;
            line-height: 1.6;
        }
        
        .info-content a {
            color: #5a6f7e;
            text-decoration: none;
            transition: 0.3s;
            display: inline-block;
            margin: 0.2rem 0;
        }
        
        .info-content a:hover {
            color: #2fb5a0;
            transform: translateX(5px);
        }
        
        /* Social Links */
        .social-links {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
            flex-wrap: wrap;
        }
        
        .social-link {
            width: 45px;
            height: 45px;
            background: #0b4b6b;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-decoration: none;
            transition: 0.3s;
        }
        
        .social-link:hover {
            background: #2fb5a0;
            transform: translateY(-3px) rotate(360deg);
        }
        
        /* Contact Form */
        .contact-form {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        }
        
        .contact-form h3 {
            color: #0b4b6b;
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
            border-bottom: 2px solid #2fb5a0;
            padding-bottom: 0.5rem;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: #0b4b6b;
            font-weight: 500;
        }
        
        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 1rem;
            border: 2px solid #cde0e8;
            border-radius: 15px;
            font-size: 1rem;
            transition: 0.3s;
            outline: none;
            background: white;
        }
        
        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            border-color: #2fb5a0;
            box-shadow: 0 0 0 3px rgba(47,181,160,0.1);
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }
        
        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .checkbox-group input {
            width: auto;
            margin-right: 0.5rem;
        }
        
        .checkbox-group label {
            margin-bottom: 0;
            font-weight: normal;
        }
        
        .checkbox-group a {
            color: #2fb5a0;
            text-decoration: none;
        }
        
        .checkbox-group a:hover {
            text-decoration: underline;
        }
        
        .submit-btn {
            background: #0b4b6b;
            color: white;
            border: none;
            padding: 1.2rem;
            border-radius: 15px;
            font-size: 1.2rem;
            font-weight: 600;
            cursor: pointer;
            width: 100%;
            transition: 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        
        .submit-btn:hover {
            background: #07344d;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(11,75,107,0.3);
        }
        
        .submit-btn i {
            font-size: 1.2rem;
        }
        
        /* Map Section */
        .map-section {
            margin: 3rem 0;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        
        .map-container {
            width: 100%;
            height: 400px;
            background: linear-gradient(135deg, #0b4b6b, #2fb5a0);
            position: relative;
        }
        
        .map-overlay {
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: white;
            text-align: center;
            padding: 2rem;
        }
        
        .map-overlay i {
            font-size: 4rem;
            margin-bottom: 1rem;
            color: white;
        }
        
        .map-overlay h3 {
            font-size: 2rem;
            margin-bottom: 1rem;
        }
        
        .map-overlay p {
            font-size: 1.2rem;
            margin-bottom: 1.5rem;
            opacity: 0.9;
        }
        
        .map-btn {
            background: white;
            color: #0b4b6b;
            border: none;
            padding: 1rem 2rem;
            border-radius: 50px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
            text-decoration: none;
            display: inline-block;
        }
        
        .map-btn:hover {
            transform: scale(1.05);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }
        
        /* FAQ Section */
        .faq-section {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            margin: 3rem 0;
        }
        
        .faq-section h3 {
            color: #0b4b6b;
            font-size: 1.8rem;
            margin-bottom: 2rem;
            text-align: center;
        }
        
        .faq-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }
        
        .faq-item {
            border-left: 4px solid #2fb5a0;
            padding-left: 1rem;
        }
        
        .faq-item h4 {
            color: #0b4b6b;
            margin-bottom: 0.5rem;
            font-size: 1.2rem;
        }
        
        .faq-item p {
            color: #5a6f7e;
            line-height: 1.6;
        }
        
        .faq-item a {
            color: #2fb5a0;
            text-decoration: none;
        }
        
        .faq-item a:hover {
            text-decoration: underline;
        }
        
        /* Alert Message */
        .alert-message {
            padding: 1rem;
            border-radius: 10px;
            margin-bottom: 1rem;
        }
        
        .alert-message.success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert-message.error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        /* Working Hours Badge */
        .hours-badge {
            background: #e1f2f0;
            border-radius: 10px;
            padding: 1rem;
            margin-top: 1rem;
            text-align: center;
        }
        
        .hours-badge i {
            color: #2fb5a0;
            margin-right: 0.5rem;
        }
        
        /* Login Prompt */
        .login-prompt {
            background: #e1f2f0;
            border-radius: 10px;
            padding: 1rem;
            margin: 1rem 0;
            text-align: center;
        }
        
        .login-prompt a {
            color: #0b4b6b;
            font-weight: 600;
            text-decoration: none;
        }
        
        .login-prompt a:hover {
            text-decoration: underline;
        }
        
        footer {
            background: #0b2a36;
            color: white;
            text-align: center;
            padding: 2rem;
            margin-top: 3rem;
        }
        
        .footer-links {
            display: flex;
            justify-content: center;
            gap: 2rem;
            margin: 1rem 0;
            flex-wrap: wrap;
        }
        
        .footer-links a {
            color: #2fb5a0;
            text-decoration: none;
            transition: 0.3s;
        }
        
        .footer-links a:hover {
            color: white;
        }
        
        @media (max-width: 768px) {
            .contact-grid {
                grid-template-columns: 1fr;
            }
            
            .form-row {
                grid-template-columns: 1fr;
            }
            
            .quick-actions {
                grid-template-columns: 1fr 1fr;
            }
            
            .nav-links {
                flex-wrap: wrap;
                justify-content: center;
            }
            
            .auth-buttons, .user-menu {
                margin-left: 0;
                margin-top: 1rem;
            }
        }
        
        @media (max-width: 480px) {
            .quick-actions {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <a href="index.php" class="logo">
            <i class="fas fa-stethoscope"></i> Healify
        </a>
        <div class="nav-links">
            <a href="index.php">Home</a>
            <a href="services.php">Services</a>
            <a href="booking.php">Booking</a>
            <a href="branches.php">Branches</a>
            <a href="contact.php" class="active">Contact</a>
            
            <?php if ($isLoggedIn): ?>
                <div class="user-menu">
                    <span class="user-name"><i class="fas fa-user"></i> <?php echo htmlspecialchars($userName); ?></span>
                    <a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </div>
            <?php else: ?>
                <div class="auth-buttons">
                    <a href="login.php?redirect=contact" class="auth-btn login-btn"><i class="fas fa-sign-in-alt"></i> Login</a>
                    <a href="register.php" class="auth-btn register-btn"><i class="fas fa-user-plus"></i> Register</a>
                </div>
            <?php endif; ?>
        </div>
    </nav>

    <div class="container">
        <h1 class="page-title">Contact Us</h1>
        <p class="page-subtitle">We're here to help you 24/7. Reach out anytime!</p>

        <?php if (!$isLoggedIn): ?>
            <div class="login-prompt">
                <i class="fas fa-info-circle"></i> 
                <a href="login.php?redirect=contact">Login</a> or <a href="register.php">register</a> to track your inquiries and get faster responses.
            </div>
        <?php endif; ?>

        <!-- Quick Actions Bar with Working Links -->
        <div class="quick-actions">
            <a href="tel:+21671234567" class="quick-action">
                <i class="fas fa-phone-alt"></i>
                <h4>Emergency Call</h4>
                <p>+216 71 234 567</p>
            </a>
            <a href="https://wa.me/21671234567?text=Hello%20Healify%2C%20I%20need%20assistance" class="quick-action" target="_blank" rel="noopener noreferrer">
                <i class="fab fa-whatsapp"></i>
                <h4>WhatsApp</h4>
                <p>Chat with us</p>
            </a>
            <a href="mailto:emergency@healify.com?subject=Emergency%20Assistance&body=Please%20contact%20me%20urgently" class="quick-action">
                <i class="fas fa-envelope"></i>
                <h4>Email</h4>
                <p>24/7 Support</p>
            </a>
            <a href="booking.php" class="quick-action">
                <i class="fas fa-calendar-check"></i>
                <h4>Book Online</h4>
                <p>Instant appointment</p>
            </a>
        </div>

        <!-- Main Contact Grid -->
        <div class="contact-grid">
            <!-- Left Column - Contact Information -->
            <div>
                <div class="info-card">
                    <h3><i class="fas fa-map-marker-alt" style="color: #2fb5a0; margin-right: 10px;"></i> Visit Us</h3>
                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fas fa-hospital"></i>
                        </div>
                        <div class="info-content">
                            <h4>Main Clinic</h4>
                            <p>24 Avenue de la Santé<br>1002 Tunis, Tunisia</p>
                            <a href="https://maps.google.com/?q=24+Avenue+de+la+Santé+Tunis" target="_blank" rel="noopener noreferrer" style="color: #2fb5a0; font-size: 0.9rem;">
                                <i class="fas fa-directions"></i> Get Directions
                            </a>
                        </div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="info-content">
                            <h4>Working Hours</h4>
                            <p>Monday - Friday: 8:00 AM - 8:00 PM<br>
                               Saturday: 9:00 AM - 3:00 PM<br>
                               Sunday: Closed (Emergency Only)</p>
                        </div>
                    </div>
                    
                    <div class="hours-badge">
                        <i class="fas fa-ambulance"></i>
                        <strong>Emergency:</strong> <a href="tel:+21671234568" style="color: #0b4b6b; text-decoration: none;">+216 71 234 568</a> (24/7)
                    </div>
                </div>

                <div class="info-card">
                    <h3><i class="fas fa-phone" style="color: #2fb5a0; margin-right: 10px;"></i> Contact Details</h3>
                    
                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fas fa-phone-alt"></i>
                        </div>
                        <div class="info-content">
                            <h4>Phone Numbers</h4>
                            <p>
                                <a href="tel:+21671234567"><i class="fas fa-phone"></i> +216 71 234 567</a> (Main)<br>
                                <a href="tel:+21671234568"><i class="fas fa-ambulance"></i> +216 71 234 568</a> (Emergency)<br>
                                <a href="tel:+21671234569"><i class="fas fa-calendar-alt"></i> +216 71 234 569</a> (Appointments)
                            </p>
                        </div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="info-content">
                            <h4>Email Addresses</h4>
                            <p>
                                <a href="mailto:info@healify.com"><i class="fas fa-envelope"></i> info@healify.com</a> (General)<br>
                                <a href="mailto:appointments@healify.com"><i class="fas fa-calendar-check"></i> appointments@healify.com</a> (Booking)<br>
                                <a href="mailto:emergency@healify.com"><i class="fas fa-exclamation-triangle"></i> emergency@healify.com</a> (24/7)
                            </p>
                        </div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fas fa-fax"></i>
                        </div>
                        <div class="info-content">
                            <h4>Fax</h4>
                            <p>+216 71 234 570</p>
                        </div>
                    </div>
                </div>

                <div class="info-card">
                    <h3><i class="fas fa-share-alt" style="color: #2fb5a0; margin-right: 10px;"></i> Follow Us</h3>
                    <div class="social-links">
                        <a href="https://facebook.com/healify" class="social-link" target="_blank" rel="noopener noreferrer"><i class="fab fa-facebook-f"></i></a>
                        <a href="https://twitter.com/healify" class="social-link" target="_blank" rel="noopener noreferrer"><i class="fab fa-twitter"></i></a>
                        <a href="https://instagram.com/healify" class="social-link" target="_blank" rel="noopener noreferrer"><i class="fab fa-instagram"></i></a>
                        <a href="https://linkedin.com/company/healify" class="social-link" target="_blank" rel="noopener noreferrer"><i class="fab fa-linkedin-in"></i></a>
                        <a href="https://youtube.com/healify" class="social-link" target="_blank" rel="noopener noreferrer"><i class="fab fa-youtube"></i></a>
                    </div>
                    <p style="margin-top: 1.5rem; color: #5a6f7e;">Follow us for health tips, updates, and special offers</p>
                </div>
            </div>

            <!-- Right Column - Contact Form -->
            <div>
                <div class="contact-form">
                    <h3><i class="fas fa-paper-plane" style="color: #2fb5a0; margin-right: 10px;"></i> Send us a Message</h3>
                    
                    <?php if ($contactSuccess): ?>
                        <div class="alert-message success">
                            <i class="fas fa-check-circle"></i> <?php echo $contactSuccess; ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($contactError): ?>
                        <div class="alert-message error">
                            <i class="fas fa-exclamation-circle"></i> <?php echo $contactError; ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" id="contactForm">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="first_name">First Name *</label>
                                <input type="text" id="first_name" name="first_name" placeholder="John" 
                                       value="<?php echo isset($_POST['first_name']) ? htmlspecialchars($_POST['first_name']) : ($isLoggedIn ? htmlspecialchars(explode(' ', $userName)[0] ?? '') : ''); ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="last_name">Last Name *</label>
                                <input type="text" id="last_name" name="last_name" placeholder="Doe" 
                                       value="<?php echo isset($_POST['last_name']) ? htmlspecialchars($_POST['last_name']) : ($isLoggedIn ? htmlspecialchars(explode(' ', $userName)[1] ?? '') : ''); ?>" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="email">Email Address *</label>
                            <input type="email" id="email" name="email" placeholder="john.doe@example.com" 
                                   value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ($isLoggedIn ? htmlspecialchars($userEmail) : ''); ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="phone">Phone Number *</label>
                            <input type="tel" id="phone" name="phone" placeholder="+216 XX XXX XXX" 
                                   value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="subject">Subject *</label>
                            <select id="subject" name="subject" required>
                                <option value="">-- Select a subject --</option>
                                <option value="appointment" <?php echo (isset($_POST['subject']) && $_POST['subject'] == 'appointment') ? 'selected' : ''; ?>>Book Appointment</option>
                                <option value="emergency" <?php echo (isset($_POST['subject']) && $_POST['subject'] == 'emergency') ? 'selected' : ''; ?>>Emergency</option>
                                <option value="feedback" <?php echo (isset($_POST['subject']) && $_POST['subject'] == 'feedback') ? 'selected' : ''; ?>>Feedback</option>
                                <option value="complaint" <?php echo (isset($_POST['subject']) && $_POST['subject'] == 'complaint') ? 'selected' : ''; ?>>Complaint</option>
                                <option value="information" <?php echo (isset($_POST['subject']) && $_POST['subject'] == 'information') ? 'selected' : ''; ?>>Information Request</option>
                                <option value="other" <?php echo (isset($_POST['subject']) && $_POST['subject'] == 'other') ? 'selected' : ''; ?>>Other</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="message">Message *</label>
                            <textarea id="message" name="message" rows="6" placeholder="How can we help you?" required><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>
                        </div>

                        <div class="form-group checkbox-group">
                            <input type="checkbox" id="terms" name="terms" required <?php echo isset($_POST['terms']) ? 'checked' : ''; ?>>
                            <label for="terms">I agree to the <a href="#" onclick="showTerms(); return false;">Terms and Conditions</a> and <a href="#" onclick="showPrivacy(); return false;">Privacy Policy</a></label>
                        </div>

                        <button type="submit" name="contact_submit" class="submit-btn">
                            <i class="fas fa-paper-plane"></i> Send Message
                        </button>
                    </form>

                    <div class="hours-badge" style="margin-top: 1.5rem;">
                        <i class="fas fa-clock"></i> 
                        <strong>Response Time:</strong> We typically respond within 2 hours during working hours
                    </div>
                </div>
            </div>
        </div>

        <!-- Map Section with Live Link -->
        <div class="map-section">
            <div class="map-container">
                <div class="map-overlay">
                    <i class="fas fa-map-marked-alt"></i>
                    <h3><?php echo $headquarters['branch_name'] ?? 'Healify Medical Center'; ?></h3>
                    <p><?php echo $headquarters['address'] ?? '24 Avenue de la Santé, 1002 Tunis, Tunisia'; ?></p>
                    <a href="https://maps.google.com/?q=<?php echo urlencode($headquarters['address'] ?? '24 Avenue de la Santé Tunis'); ?>" target="_blank" rel="noopener noreferrer" class="map-btn">
                        <i class="fas fa-directions"></i> Open in Google Maps
                    </a>
                </div>
            </div>
        </div>

        <!-- FAQ Section with Internal Links -->
        <div class="faq-section">
            <h3>Frequently Asked Questions</h3>
            <div class="faq-grid">
                <div class="faq-item">
                    <h4>📅 How do I book an appointment?</h4>
                    <p>You can book online through our <a href="booking.php">booking page</a>, call us at <a href="tel:+21671234569">+216 71 234 569</a>, or visit the clinic directly.</