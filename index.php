<?php
session_start();
require_once 'config.php';

// Check if user is logged in
$isLoggedIn = isset($_SESSION['user_id']);
$userName = $isLoggedIn ? $_SESSION['user_name'] : '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Healify - Home | Doctor Appointment Booking</title>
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
        
        /* Navigation */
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
        
        /* Container */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem 5%;
        }
        
        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, #ffffff 0%, #e1f2f0 100%);
            border-radius: 30px;
            padding: 3rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin: 2rem 0;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        }
        
        .hero-content {
            flex: 1;
        }
        
        .hero-content h1 {
            font-size: 2.8rem;
            color: #0b4b6b;
            margin-bottom: 1rem;
            line-height: 1.2;
        }
        
        .hero-content h1 span {
            color: #2fb5a0;
        }
        
        .hero-content p {
            font-size: 1.2rem;
            color: #3a5468;
            margin-bottom: 2rem;
            max-width: 500px;
        }
        
        .hero-image {
            background: #2fb5a0;
            color: white;
            padding: 2rem;
            border-radius: 50%;
            width: 280px;
            height: 280px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 5rem;
            box-shadow: 0 20px 30px rgba(47,181,160,0.3);
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
        
        .btn {
            background: #0b4b6b;
            color: white;
            border: none;
            padding: 1rem 2.5rem;
            border-radius: 50px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
            text-decoration: none;
            display: inline-block;
            margin-right: 1rem;
        }
        
        .btn i {
            margin-right: 10px;
        }
        
        .btn:hover {
            background: #07344d;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(11,75,107,0.2);
        }
        
        .btn-outline {
            background: transparent;
            border: 2px solid #0b4b6b;
            color: #0b4b6b;
        }
        
        .btn-outline:hover {
            background: #0b4b6b;
            color: white;
        }
        
        /* Features Section */
        .section-title {
            font-size: 2.2rem;
            color: #0b4b6b;
            margin: 3rem 0 1.5rem;
            text-align: center;
            position: relative;
        }
        
        .section-title:after {
            content: '';
            display: block;
            width: 80px;
            height: 4px;
            background: #2fb5a0;
            margin: 1rem auto;
            border-radius: 2px;
        }
        
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
            margin: 2rem 0;
        }
        
        .feature-card {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            transition: 0.3s;
            text-decoration: none;
            color: inherit;
            display: block;
        }
        
        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(47,181,160,0.15);
            background: linear-gradient(135deg, #ffffff, #f0fbf9);
        }
        
        .feature-card i {
            font-size: 3rem;
            color: #2fb5a0;
            margin-bottom: 1rem;
        }
        
        .feature-card h3 {
            font-size: 1.5rem;
            margin-bottom: 1rem;
            color: #0b4b6b;
        }
        
        .feature-card p {
            color: #5a6f7e;
        }
        
        /* Stats Section */
        .stats {
            display: flex;
            justify-content: space-around;
            background: linear-gradient(135deg, #0b4b6b, #2fb5a0);
            color: white;
            padding: 3rem;
            border-radius: 30px;
            margin: 3rem 0;
            flex-wrap: wrap;
            gap: 2rem;
        }
        
        .stat-item {
            text-align: center;
            flex: 1;
            min-width: 150px;
        }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: white;
            margin-bottom: 0.5rem;
        }
        
        .stat-label {
            font-size: 1.1rem;
            opacity: 0.9;
        }
        
        /* Doctors Section */
        .doctors-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin: 2rem 0;
        }
        
        .doctor-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            transition: 0.3s;
            text-decoration: none;
            color: inherit;
            display: block;
        }
        
        .doctor-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(47,181,160,0.15);
        }
        
        .doctor-image {
            height: 200px;
            background: linear-gradient(135deg, #0b4b6b, #2fb5a0);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 4rem;
        }
        
        .doctor-info {
            padding: 1.5rem;
            text-align: center;
        }
        
        .doctor-info h3 {
            color: #0b4b6b;
            margin-bottom: 0.5rem;
        }
        
        .doctor-info p {
            color: #5a6f7e;
            margin-bottom: 1rem;
        }
        
        .doctor-specialty {
            background: #e1f2f0;
            color: #0b4b6b;
            padding: 0.3rem 1rem;
            border-radius: 20px;
            display: inline-block;
            font-size: 0.9rem;
            font-weight: 600;
        }
        
        /* Testimonials */
        .testimonials {
            background: white;
            border-radius: 30px;
            padding: 3rem;
            margin: 3rem 0;
        }
        
        .testimonial-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }
        
        .testimonial-card {
            background: #f0f7fa;
            border-radius: 20px;
            padding: 2rem;
            position: relative;
        }
        
        .testimonial-card i.fa-quote-left {
            color: #2fb5a0;
            font-size: 2rem;
            opacity: 0.3;
            margin-bottom: 1rem;
        }
        
        .testimonial-text {
            font-style: italic;
            margin-bottom: 1.5rem;
            color: #1e2b3c;
        }
        
        .testimonial-author {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .author-avatar {
            width: 50px;
            height: 50px;
            background: #2fb5a0;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
        }
        
        .author-info h4 {
            color: #0b4b6b;
            margin-bottom: 0.2rem;
        }
        
        .author-info p {
            color: #5a6f7e;
            font-size: 0.9rem;
        }
        
        /* CTA Section */
        .cta-section {
            background: linear-gradient(135deg, #0b4b6b, #2fb5a0);
            border-radius: 30px;
            padding: 4rem;
            text-align: center;
            color: white;
            margin: 3rem 0;
        }
        
        .cta-section h2 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }
        
        .cta-section p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }
        
        .cta-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
        }
        
        .cta-btn {
            background: white;
            color: #0b4b6b;
            border: none;
            padding: 1rem 2.5rem;
            border-radius: 50px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
            text-decoration: none;
            display: inline-block;
        }
        
        .cta-btn:hover {
            transform: scale(1.05);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }
        
        .cta-btn-outline {
            background: transparent;
            border: 2px solid white;
            color: white;
        }
        
        .cta-btn-outline:hover {
            background: white;
            color: #0b4b6b;
        }
        
        /* Emergency Banner */
        .emergency-banner {
            background: #ff6b6b;
            color: white;
            border-radius: 20px;
            padding: 1.5rem;
            margin: 2rem 0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 1rem;
        }
        
        .emergency-banner i {
            font-size: 2rem;
            margin-right: 1rem;
        }
        
        .emergency-banner a {
            background: white;
            color: #ff6b6b;
            padding: 0.8rem 2rem;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            transition: 0.3s;
        }
        
        .emergency-banner a:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        /* Footer */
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
            .hero {
                flex-direction: column;
                text-align: center;
                padding: 2rem;
            }
            
            .hero-content p {
                margin: 0 auto 2rem;
            }
            
            .hero-image {
                margin-top: 2rem;
                width: 200px;
                height: 200px;
                font-size: 3.5rem;
            }
            
            .cta-section {
                padding: 2rem;
            }
            
            .cta-section h2 {
                font-size: 2rem;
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
    </style>
</head>
<body>
    <nav class="navbar">
        <a href="index.php" class="logo">
            <i class="fas fa-stethoscope"></i> Healify
        </a>
        <div class="nav-links">
            <a href="index.php" class="active">Home</a>
            <a href="services.php">Services</a>
            <a href="booking.php">Booking</a>
            <a href="branches.php">Branches</a>
            <a href="contact.php">Contact</a>
            
            <?php if ($isLoggedIn): ?>
                <div class="user-menu">
                    <span class="user-name"><i class="fas fa-user"></i> <?php echo htmlspecialchars($userName); ?></span>
                    <a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </div>
            <?php else: ?>
                <div class="auth-buttons">
                    <a href="login.php" class="auth-btn login-btn"><i class="fas fa-sign-in-alt"></i> Login</a>
                    <a href="register.php" class="auth-btn register-btn"><i class="fas fa-user-plus"></i> Register</a>
                </div>
            <?php endif; ?>
        </div>
    </nav>

    <div class="container">
        <!-- Hero Section with Links -->
        <div class="hero">
            <div class="hero-content">
                <h1>Your Health, <span>Our Priority</span></h1>
                <p>Book appointments with trusted doctors in seconds. 24/7 online scheduling at your convenience.</p>
                <div>
                    <a href="booking.php" class="btn"><i class="fas fa-calendar-plus"></i> Book Appointment</a>
                    <a href="services.php" class="btn btn-outline"><i class="fas fa-stethoscope"></i> Our Services</a>
                </div>
                <div style="margin-top: 2rem;">
                    <a href="tel:+21671234567" style="color: #0b4b6b; text-decoration: none; margin-right: 1.5rem;">
                        <i class="fas fa-phone-alt" style="color: #2fb5a0;"></i> Emergency: +216 71 234 567
                    </a>
                    <a href="https://wa.me/21671234567" target="_blank" style="color: #0b4b6b; text-decoration: none;">
                        <i class="fab fa-whatsapp" style="color: #25D366;"></i> WhatsApp
                    </a>
                </div>
            </div>
            <div class="hero-image">
                <i class="fas fa-user-md"></i>
            </div>
        </div>

        <!-- Emergency Banner -->
        <div class="emergency-banner">
            <div>
                <i class="fas fa-ambulance"></i>
                <strong>24/7 Emergency Services Available</strong> - Immediate assistance for critical cases
            </div>
            <a href="tel:+21671234568"><i class="fas fa-phone-alt"></i> Call Emergency</a>
        </div>

        <!-- Features Section with Links -->
        <h2 class="section-title">Why Choose Healify?</h2>
        <div class="features-grid">
            <a href="services.php" class="feature-card">
                <i class="fas fa-user-md"></i>
                <h3>Expert Doctors</h3>
                <p>40+ specialist doctors with 10+ years of experience in various fields</p>
            </a>
            <a href="booking.php" class="feature-card">
                <i class="fas fa-clock"></i>
                <h3>24/7 Availability</h3>
                <p>Book appointments anytime, anywhere with our round-the-clock service</p>
            </a>
            <a href="contact.php" class="feature-card">
                <i class="fas fa-shield-alt"></i>
                <h3>Secure & Private</h3>
                <p>Your medical data is encrypted and never shared with third parties</p>
            </a>
        </div>

        <!-- Stats Section -->
        <div class="stats">
            <div class="stat-item">
                <div class="stat-number">15,000+</div>
                <div class="stat-label">Happy Patients</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">45+</div>
                <div class="stat-label">Specialist Doctors</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">98%</div>
                <div class="stat-label">Satisfaction Rate</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">24/7</div>
                <div class="stat-label">Support Available</div>
            </div>
        </div>

        <!-- Featured Doctors Section -->
        <h2 class="section-title">Our Featured Specialists</h2>
        <div class="doctors-grid">
            <?php
            // Fetch doctors from database
            $doctors_query = "SELECT d.*, u.first_name, u.last_name FROM doctors d 
                              JOIN users u ON d.user_id = u.id 
                              LIMIT 4";
            $doctors_result = mysqli_query($conn, $doctors_query);
            
            if ($doctors_result && mysqli_num_rows($doctors_result) > 0) {
                while ($doctor = mysqli_fetch_assoc($doctors_result)) {
                    $initials = substr($doctor['first_name'], 0, 1) . substr($doctor['last_name'], 0, 1);
                    echo '<a href="booking.php?doctor=' . urlencode($doctor['first_name'] . ' ' . $doctor['last_name']) . '" class="doctor-card">
                            <div class="doctor-image">
                                <i class="fas fa-user-circle"></i>
                            </div>
                            <div class="doctor-info">
                                <h3>Dr. ' . htmlspecialchars($doctor['first_name'] . ' ' . $doctor['last_name']) . '</h3>
                                <p class="doctor-specialty">' . htmlspecialchars($doctor['specialization']) . '</p>
                                <p>' . htmlspecialchars($doctor['experience']) . '+ years experience</p>
                                <span style="color: #2fb5a0;">Book Appointment →</span>
                            </div>
                        </a>';
                }
            } else {
                // Fallback static doctors if database is empty
                ?>
                <a href="booking.php?doctor=dr-smith" class="doctor-card">
                    <div class="doctor-image">
                        <i class="fas fa-user-circle"></i>
                    </div>
                    <div class="doctor-info">
                        <h3>Dr. Sarah Smith</h3>
                        <p class="doctor-specialty">Cardiologist</p>
                        <p>15+ years experience</p>
                        <span style="color: #2fb5a0;">Book Appointment →</span>
                    </div>
                </a>
                <a href="booking.php?doctor=dr-johnson" class="doctor-card">
                    <div class="doctor-image">
                        <i class="fas fa-user-circle"></i>
                    </div>
                    <div class="doctor-info">
                        <h3>Dr. Michael Johnson</h3>
                        <p class="doctor-specialty">Neurologist</p>
                        <p>12+ years experience</p>
                        <span style="color: #2fb5a0;">Book Appointment →</span>
                    </div>
                </a>
                <a href="booking.php?doctor=dr-williams" class="doctor-card">
                    <div class="doctor-image">
                        <i class="fas fa-user-circle"></i>
                    </div>
                    <div class="doctor-info">
                        <h3>Dr. Emily Williams</h3>
                        <p class="doctor-specialty">Pediatrician</p>
                        <p>10+ years experience</p>
                        <span style="color: #2fb5a0;">Book Appointment →</span>
                    </div>
                </a>
                <a href="booking.php?doctor=dr-brown" class="doctor-card">
                    <div class="doctor-image">
                        <i class="fas fa-user-circle"></i>
                    </div>
                    <div class="doctor-info">
                        <h3>Dr. James Brown</h3>
                        <p class="doctor-specialty">Orthopedist</p>
                        <p>18+ years experience</p>
                        <span style="color: #2fb5a0;">Book Appointment →</span>
                    </div>
                </a>
                <?php
            }
            ?>
        </div>

        <!-- Testimonials -->
        <div class="testimonials">
            <h2 class="section-title">What Our Patients Say</h2>
            <div class="testimonial-grid">
                <div class="testimonial-card">
                    <i class="fas fa-quote-left"></i>
                    <p class="testimonial-text">"Excellent service! Booked an appointment online and saw the doctor within 30 minutes. Very professional staff."</p>
                    <div class="testimonial-author">
                        <div class="author-avatar">JD</div>
                        <div class="author-info">
                            <h4>John Doe</h4>
                            <p>Cardiology Patient</p>
                        </div>
                    </div>
                </div>
                <div class="testimonial-card">
                    <i class="fas fa-quote-left"></i>
                    <p class="testimonial-text">"The online booking system is so convenient. Dr. Sarah was amazing and took time to explain everything."</p>
                    <div class="testimonial-author">
                        <div class="author-avatar">MS</div>
                        <div class="author-info">
                            <h4>Mary Smith</h4>
                            <p>Neurology Patient</p>
                        </div>
                    </div>
                </div>
                <div class="testimonial-card">
                    <i class="fas fa-quote-left"></i>
                    <p class="testimonial-text">"Great experience with my child's checkup. The pediatrician was patient and kind. Highly recommended!"</p>
                    <div class="testimonial-author">
                        <div class="author-avatar">RJ</div>
                        <div class="author-info">
                            <h4>Robert Johnson</h4>
                            <p>Pediatrics Parent</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Links Section -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin: 3rem 0;">
            <a href="services.php" style="background: white; padding: 1.5rem; border-radius: 15px; text-align: center; text-decoration: none; color: #0b4b6b; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
                <i class="fas fa-list-ul" style="font-size: 2rem; color: #2fb5a0; margin-bottom: 0.5rem; display: block;"></i>
                <h4>View All Services</h4>
            </a>
            <a href="booking.php" style="background: white; padding: 1.5rem; border-radius: 15px; text-align: center; text-decoration: none; color: #0b4b6b; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
                <i class="fas fa-calendar-check" style="font-size: 2rem; color: #2fb5a0; margin-bottom: 0.5rem; display: block;"></i>
                <h4>Check Availability</h4>
            </a>
            <a href="branches.php" style="background: white; padding: 1.5rem; border-radius: 15px; text-align: center; text-decoration: none; color: #0b4b6b; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
                <i class="fas fa-map-marker-alt" style="font-size: 2rem; color: #2fb5a0; margin-bottom: 0.5rem; display: block;"></i>
                <h4>Find Our Location</h4>
            </a>
            <a href="tel:+21671234567" style="background: white; padding: 1.5rem; border-radius: 15px; text-align: center; text-decoration: none; color: #0b4b6b; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
                <i class="fas fa-headset" style="font-size: 2rem; color: #2fb5a0; margin-bottom: 0.5rem; display: block;"></i>
                <h4>24/7 Support</h4>
            </a>
        </div>

        <!-- CTA Section -->
        <div class="cta-section">
            <h2>Ready to Book Your Appointment?</h2>
            <p>Join thousands of satisfied patients who trust Healify for their healthcare needs</p>
            <div class="cta-buttons">
                <a href="booking.php" class="cta-btn"><i class="fas fa-calendar-plus"></i> Book Now</a>
                <a href="contact.php" class="cta-btn cta-btn-outline"><i class="fas fa-comment"></i> Contact Us</a>
                <a href="tel:+21671234567" class="cta-btn cta-btn-outline"><i class="fas fa-phone"></i> Call Us</a>
            </div>
        </div>
    </div>

    <footer>
        <div class="footer-links">
            <a href="index.php">Home</a>
            <a href="services.php">Services</a>
            <a href="booking.php">Booking</a>
            <a href="branches.php">Branches</a>
            <a href="contact.php">Contact</a>
            <a href="tel:+21671234567">Emergency</a>
            <a href="mailto:info@healify.com">Email</a>
        </div>
        <p>&copy; 2025 Healify. All rights reserved. | Compassionate care at your fingertips</p>
        <p style="margin-top: 1rem; font-size: 0.9rem;">
            <i class="fas fa-phone"></i> <a href="tel:+21671234567" style="color: #2fb5a0; text-decoration: none;">+216 71 234 567</a> | 
            <i class="fas fa-envelope"></i> <a href="mailto:info@healify.com" style="color: #2fb5a0; text-decoration: none;">info@healify.com</a>
        </p>
    </footer>

    <script>
        // Handle active navigation
        document.addEventListener('DOMContentLoaded', function() {
            const currentPage = window.location.pathname.split('/').pop() || 'index.php';
            document.querySelectorAll('.nav-links a').forEach(link => {
                if (link.getAttribute('href') === currentPage) {
                    link.classList.add('active');
                }
            });
        });

        // Smooth scroll to top when clicking logo
        document.querySelector('.logo').addEventListener('click', function(e) {
            e.preventDefault();
            window.scrollTo({ top: 0, behavior: 'smooth' });
            window.location.href = 'index.php';
        });

        // Handle doctor card clicks with query parameters
        document.querySelectorAll('.doctor-card').forEach(card => {
            card.addEventListener('click', function(e) {
                const href = this.getAttribute('href');
                if (href) {
                    localStorage.setItem('selectedDoctor', this.querySelector('h3').textContent);
                }
            });
        });

        // Handle emergency banner click
        document.querySelector('.emergency-banner a').addEventListener('click', function(e) {
            console.log('Emergency call initiated');
        });

        // Add to any page that might receive doctor parameter from homepage
        const urlParams = new URLSearchParams(window.location.search);
        const doctorParam = urlParams.get('doctor');
        if (doctorParam && window.location.pathname.includes('booking.php')) {
            console.log('Pre-selecting doctor:', doctorParam);
        }
    </script>
</body>
</html>