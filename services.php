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
    <title>Healify - Services | Doctor Appointment Booking</title>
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
        
        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin: 2rem 0;
        }
        
        .service-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            transition: 0.3s;
        }
        
        .service-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 30px rgba(47,181,160,0.15);
        }
        
        .service-header {
            background: linear-gradient(135deg, #0b4b6b, #2fb5a0);
            color: white;
            padding: 2rem;
            text-align: center;
        }
        
        .service-header i {
            font-size: 3.5rem;
            margin-bottom: 1rem;
        }
        
        .service-header h3 {
            font-size: 1.8rem;
        }
        
        .service-body {
            padding: 1.5rem;
        }
        
        .service-body p {
            color: #5a6f7e;
            margin-bottom: 1rem;
        }
        
        .service-features {
            list-style: none;
            margin: 1rem 0;
        }
        
        .service-features li {
            padding: 0.5rem 0;
            border-bottom: 1px solid #e1eef5;
        }
        
        .service-features i {
            color: #2fb5a0;
            margin-right: 10px;
        }
        
        .service-btn {
            background: #0b4b6b;
            color: white;
            border: none;
            padding: 0.8rem 1.5rem;
            border-radius: 30px;
            cursor: pointer;
            width: 100%;
            font-size: 1rem;
            font-weight: 600;
            transition: 0.3s;
            margin-top: 1rem;
        }
        
        .service-btn:hover {
            background: #07344d;
        }
        
        .special-offer {
            background: linear-gradient(135deg, #2fb5a0, #0b4b6b);
            color: white;
            border-radius: 30px;
            padding: 3rem;
            margin: 3rem 0;
            text-align: center;
        }
        
        .special-offer h2 {
            font-size: 2.2rem;
            margin-bottom: 1rem;
        }
        
        .special-offer p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            opacity: 0.95;
        }
        
        .offer-btn {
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
        
        .offer-btn:hover {
            transform: scale(1.05);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }
        
        .welcome-message {
            background: #e1f2f0;
            border-radius: 10px;
            padding: 0.5rem 1rem;
            margin-left: 1rem;
            color: #0b4b6b;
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
            <a href="index.php">Home</a>
            <a href="services.php" class="active">Services</a>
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
        <h1 class="page-title">Our Medical Services</h1>
        <p class="page-subtitle">Comprehensive healthcare solutions tailored to your needs</p>

        <?php
        // Fetch services from database (you can create a services table if needed)
        // For now, we'll use static data but make it dynamic
        
        $services = [
            [
                'icon' => 'fas fa-heart',
                'title' => 'Cardiology',
                'description' => 'Complete heart care from diagnosis to treatment',
                'features' => ['ECG & Echo', 'Stress Test', 'Angiography']
            ],
            [
                'icon' => 'fas fa-brain',
                'title' => 'Neurology',
                'description' => 'Expert care for brain and nervous system disorders',
                'features' => ['Headache Treatment', 'Epilepsy Care', 'Stroke Management']
            ],
            [
                'icon' => 'fas fa-bone',
                'title' => 'Orthopedics',
                'description' => 'Specialized treatment for bones, joints, and muscles',
                'features' => ['Joint Replacement', 'Sports Injury', 'Fracture Care']
            ],
            [
                'icon' => 'fas fa-lungs',
                'title' => 'Pulmonology',
                'description' => 'Comprehensive respiratory and lung care',
                'features' => ['Asthma Management', 'COPD Treatment', 'Sleep Studies']
            ],
            [
                'icon' => 'fas fa-child',
                'title' => 'Pediatrics',
                'description' => 'Specialized healthcare for children of all ages',
                'features' => ['Newborn Care', 'Vaccinations', 'Growth Monitoring']
            ],
            [
                'icon' => 'fas fa-female',
                'title' => 'Gynecology',
                'description' => 'Complete women\'s health and wellness services',
                'features' => ['Prenatal Care', 'Cancer Screening', 'Fertility Counseling']
            ]
        ];
        
        // You can also fetch from database if you have a services table
        // $query = "SELECT * FROM services ORDER BY id";
        // $result = mysqli_query($conn, $query);
        // if ($result && mysqli_num_rows($result) > 0) {
        //     while ($row = mysqli_fetch_assoc($result)) {
        //         $services[] = $row;
        //     }
        // }
        ?>

        <div class="services-grid">
            <?php foreach ($services as $service): ?>
            <div class="service-card">
                <div class="service-header">
                    <i class="<?php echo $service['icon']; ?>"></i>
                    <h3><?php echo $service['title']; ?></h3>
                </div>
                <div class="service-body">
                    <p><?php echo $service['description']; ?></p>
                    <ul class="service-features">
                        <?php foreach ($service['features'] as $feature): ?>
                        <li><i class="fas fa-check"></i> <?php echo $feature; ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <?php if ($isLoggedIn): ?>
                        <button class="service-btn" onclick="window.location.href='booking.php?service=<?php echo urlencode($service['title']); ?>'">
                            <i class="fas fa-calendar-check"></i> Book Appointment
                        </button>
                    <?php else: ?>
                        <button class="service-btn" onclick="window.location.href='login.php?redirect=booking&service=<?php echo urlencode($service['title']); ?>'">
                            <i class="fas fa-sign-in-alt"></i> Login to Book
                        </button>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="special-offer">
            <h2>First Time Patient?</h2>
            <p>Get 20% off on your first consultation + Free health checkup</p>
            <?php if ($isLoggedIn): ?>
                <a href="booking.php" class="offer-btn"><i class="fas fa-gift"></i> Claim Offer Now</a>
            <?php else: ?>
                <a href="register.php" class="offer-btn"><i class="fas fa-user-plus"></i> Register to Claim</a>
            <?php endif; ?>
        </div>

        <!-- Additional Info Section -->
        <div style="background: white; border-radius: 20px; padding: 2rem; margin: 2rem 0; text-align: center;">
            <h3 style="color: #0b4b6b; margin-bottom: 1rem;">Need Help Choosing a Service?</h3>
            <p style="color: #5a6f7e; margin-bottom: 1.5rem;">Our healthcare advisors are here to help you find the right specialist.</p>
            <a href="contact.php" class="offer-btn" style="background: #2fb5a0; color: white; text-decoration: none;">Contact Us</a>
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
            const currentPage = window.location.pathname.split('/').pop() || 'services.php';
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

        // Track service clicks
        document.querySelectorAll('.service-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const serviceCard = this.closest('.service-card');
                const serviceName = serviceCard.querySelector('h3').textContent;
                console.log('Service selected:', serviceName);
                
                <?php if (!$isLoggedIn): ?>
                // Store selected service in session storage for after login
                localStorage.setItem('selectedService', serviceName);
                <?php endif; ?>
            });
        });

        // Check for redirect after login
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('login') === 'success') {
            // Show welcome back message
            const alert = document.createElement('div');
            alert.style.cssText = 'position: fixed; top: 100px; right: 20px; background: #d4edda; color: #155724; padding: 1rem; border-radius: 10px; z-index: 1000;';
            alert.innerHTML = '<i class="fas fa-check-circle"></i> Welcome back! You can now book appointments.';
            document.body.appendChild(alert);
            setTimeout(() => alert.remove(), 5000);
        }
    </script>
</body>
</html>