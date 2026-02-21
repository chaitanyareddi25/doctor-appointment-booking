<?php
session_start();
require_once 'config.php';

// Check if user is logged in
$isLoggedIn = isset($_SESSION['user_id']);
$userName = $isLoggedIn ? $_SESSION['user_name'] : '';
$userId = $isLoggedIn ? $_SESSION['user_id'] : '';

// Get parameters from URL if coming from other pages
$selectedDoctorParam = isset($_GET['doctor']) ? $_GET['doctor'] : '';
$selectedServiceParam = isset($_GET['service']) ? $_GET['service'] : '';
$selectedBranchParam = isset($_GET['branch']) ? $_GET['branch'] : '';

// Fetch doctors from database for dropdown
$doctors = [];
$doctor_query = "SELECT d.*, u.first_name, u.last_name, u.email 
                 FROM doctors d 
                 JOIN users u ON d.user_id = u.id 
                 WHERE u.role = 'doctor'";
$doctor_result = mysqli_query($conn, $doctor_query);
if ($doctor_result && mysqli_num_rows($doctor_result) > 0) {
    while ($row = mysqli_fetch_assoc($doctor_result)) {
        $doctors[] = $row;
    }
}

// Fetch branches from database
$branches = [];
$branch_query = "SELECT * FROM branches ORDER BY is_headquarters DESC";
$branch_result = mysqli_query($conn, $branch_query);
if ($branch_result && mysqli_num_rows($branch_result) > 0) {
    while ($row = mysqli_fetch_assoc($branch_result)) {
        $branches[] = $row;
    }
}

// Handle appointment booking
$bookingSuccess = '';
$bookingError = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['book_appointment'])) {
    if (!$isLoggedIn) {
        $bookingError = "Please login to book an appointment";
    } else {
        $doctor_id = sanitize($_POST['doctor_id']);
        $branch_id = sanitize($_POST['branch_id']);
        $appointment_date = sanitize($_POST['appointment_date']);
        $appointment_time = sanitize($_POST['appointment_time']);
        $symptoms = sanitize($_POST['symptoms']);
        
        // Validate inputs
        if (empty($doctor_id) || empty($branch_id) || empty($appointment_date) || empty($appointment_time)) {
            $bookingError = "Please select doctor, branch, date and time";
        } else {
            // Check if slot is already booked
            $check_query = "SELECT id FROM appointments 
                           WHERE doctor_id = '$doctor_id' 
                           AND appointment_date = '$appointment_date' 
                           AND appointment_time = '$appointment_time' 
                           AND status != 'cancelled'";
            $check_result = mysqli_query($conn, $check_query);
            
            if (mysqli_num_rows($check_result) > 0) {
                $bookingError = "This time slot is already booked. Please select another time.";
            } else {
                // Insert appointment
                $insert_query = "INSERT INTO appointments (patient_id, doctor_id, branch_id, appointment_date, appointment_time, symptoms, status) 
                                VALUES ('$userId', '$doctor_id', '$branch_id', '$appointment_date', '$appointment_time', '$symptoms', 'confirmed')";
                
                if (mysqli_query($conn, $insert_query)) {
                    $bookingSuccess = "Appointment booked successfully! A confirmation has been sent to your email.";
                } else {
                    $bookingError = "Error booking appointment: " . mysqli_error($conn);
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Healify - Book Appointment | Doctor Appointment Booking</title>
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
            margin-bottom: 2rem;
        }
        
        .booking-container {
            display: grid;
            grid-template-columns: 1fr 1.2fr;
            gap: 2rem;
            margin: 2rem 0;
        }
        
        /* Calendar Styles */
        .calendar-section {
            background: white;
            border-radius: 20px;
            padding: 1.8rem;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        }
        
        .calendar-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }
        
        .calendar-header h3 {
            font-size: 1.5rem;
            color: #0b4b6b;
        }
        
        .calendar-nav {
            display: flex;
            gap: 1rem;
        }
        
        .calendar-nav button {
            background: none;
            border: 2px solid #2fb5a0;
            color: #2fb5a0;
            width: 35px;
            height: 35px;
            border-radius: 50%;
            cursor: pointer;
            transition: 0.3s;
        }
        
        .calendar-nav button:hover {
            background: #2fb5a0;
            color: white;
        }
        
        .weekdays {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            text-align: center;
            font-weight: 600;
            color: #0b4b6b;
            margin-bottom: 1rem;
        }
        
        .calendar-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 8px;
        }
        
        .calendar-day {
            aspect-ratio: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f0f7fa;
            border-radius: 50%;
            cursor: pointer;
            transition: 0.3s;
            font-weight: 500;
        }
        
        .calendar-day:hover {
            background: #2fb5a0;
            color: white;
        }
        
        .calendar-day.selected {
            background: #0b4b6b;
            color: white;
        }
        
        .calendar-day.empty {
            background: transparent;
            cursor: default;
            pointer-events: none;
        }
        
        .calendar-day.disabled {
            background: #e0e7ed;
            color: #999;
            cursor: not-allowed;
            text-decoration: line-through;
        }
        
        .calendar-day.disabled:hover {
            background: #e0e7ed;
            color: #999;
        }
        
        /* Time Slots Section */
        .time-slots-section {
            background: white;
            border-radius: 20px;
            padding: 1.8rem;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        }
        
        .selected-date {
            background: #e1f2f0;
            padding: 1rem;
            border-radius: 15px;
            margin-bottom: 1.5rem;
            text-align: center;
        }
        
        .selected-date h4 {
            color: #0b4b6b;
            font-size: 1.2rem;
        }
        
        .slot-category {
            margin-bottom: 1.5rem;
        }
        
        .slot-category h5 {
            color: #0b4b6b;
            margin-bottom: 0.8rem;
            font-size: 1.1rem;
        }
        
        .slot-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(80px, 1fr));
            gap: 10px;
        }
        
        .time-slot {
            background: #f0f7fa;
            padding: 0.7rem;
            text-align: center;
            border-radius: 10px;
            cursor: pointer;
            transition: 0.3s;
            font-weight: 500;
        }
        
        .time-slot:hover {
            background: #2fb5a0;
            color: white;
        }
        
        .time-slot.selected {
            background: #0b4b6b;
            color: white;
        }
        
        .time-slot.booked {
            background: #e0e7ed;
            color: #999;
            cursor: not-allowed;
            text-decoration: line-through;
        }
        
        .time-slot.booked:hover {
            background: #e0e7ed;
            color: #999;
        }
        
        /* Doctor Selection */
        .doctor-selection {
            margin: 2rem 0;
        }
        
        .doctor-select, .branch-select {
            width: 100%;
            padding: 1rem;
            border: 2px solid #cde0e8;
            border-radius: 15px;
            font-size: 1rem;
            outline: none;
            background: white;
            margin-bottom: 1rem;
        }
        
        .doctor-select:focus, .branch-select:focus {
            border-color: #2fb5a0;
        }
        
        .doctor-select:disabled, .branch-select:disabled {
            background: #f5f5f5;
            cursor: not-allowed;
        }
        
        .symptoms-input {
            width: 100%;
            padding: 1rem;
            border: 2px solid #cde0e8;
            border-radius: 15px;
            font-size: 1rem;
            outline: none;
            margin: 1rem 0;
            resize: vertical;
        }
        
        .symptoms-input:focus {
            border-color: #2fb5a0;
        }
        
        /* Booking Button */
        .book-btn {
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
            margin-top: 1.5rem;
        }
        
        .book-btn:hover:not(:disabled) {
            background: #07344d;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(11,75,107,0.3);
        }
        
        .book-btn:disabled {
            background: #ccc;
            cursor: not-allowed;
            transform: none;
        }
        
        .confirmation-message {
            margin-top: 1rem;
            padding: 1rem;
            border-radius: 10px;
            text-align: center;
        }
        
        .confirmation-message.success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .confirmation-message.error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .info-box {
            background: #e1f2f0;
            border-radius: 15px;
            padding: 1.5rem;
            margin: 2rem 0;
        }
        
        .info-box i {
            color: #2fb5a0;
            margin-right: 10px;
        }
        
        .info-box a {
            color: #0b4b6b;
            text-decoration: none;
        }
        
        .info-box a:hover {
            color: #2fb5a0;
            text-decoration: underline;
        }
        
        .appointment-summary {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 1rem;
            margin: 1rem 0;
            border-left: 4px solid #2fb5a0;
        }
        
        .appointment-summary p {
            margin: 0.5rem 0;
            color: #1e2b3c;
        }
        
        .login-prompt {
            background: #fff3cd;
            color: #856404;
            padding: 1rem;
            border-radius: 10px;
            margin-bottom: 1rem;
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
        
        .quick-links {
            display: flex;
            justify-content: center;
            gap: 2rem;
            margin: 2rem 0;
            flex-wrap: wrap;
        }
        
        .quick-link {
            color: #0b4b6b;
            text-decoration: none;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            background: white;
            transition: 0.3s;
        }
        
        .quick-link:hover {
            background: #2fb5a0;
            color: white;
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

        /* Loading State */
        .loading {
            opacity: 0.6;
            pointer-events: none;
        }
        
        @media (max-width: 768px) {
            .booking-container {
                grid-template-columns: 1fr;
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
            <a href="index.php">Home</a>
            <a href="services.php">Services</a>
            <a href="booking.php" class="active">Booking</a>
            <a href="branches.php">Branches</a>
            <a href="contact.php">Contact</a>
            
            <?php if ($isLoggedIn): ?>
                <div class="user-menu">
                    <span class="user-name"><i class="fas fa-user"></i> <?php echo htmlspecialchars($userName); ?></span>
                    <a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </div>
            <?php else: ?>
                <div class="auth-buttons">
                    <a href="login.php?redirect=booking" class="auth-btn login-btn"><i class="fas fa-sign-in-alt"></i> Login</a>
                    <a href="register.php" class="auth-btn register-btn"><i class="fas fa-user-plus"></i> Register</a>
                </div>
            <?php endif; ?>
        </div>
    </nav>

    <div class="container">
        <h1 class="page-title">Book Your Appointment</h1>
        <p class="page-subtitle">Select your preferred date and time</p>
        
        <!-- Quick Links Navigation -->
        <div class="quick-links">
            <a href="services.php" class="quick-link"><i class="fas fa-stethoscope"></i> View Services</a>
            <a href="branches.php" class="quick-link"><i class="fas fa-hospital"></i> Our Branches</a>
            <a href="contact.php" class="quick-link"><i class="fas fa-phone"></i> Contact Support</a>
            <?php if ($isLoggedIn): ?>
                <a href="dashboard.php" class="quick-link"><i class="fas fa-user"></i> My Dashboard</a>
            <?php endif; ?>
        </div>
        
        <?php if (!$isLoggedIn): ?>
            <div class="login-prompt">
                <i class="fas fa-info-circle"></i> 
                Please <a href="login.php?redirect=booking">login</a> or <a href="register.php">register</a> to book an appointment.
                <br><small>After login, you'll be redirected back to complete your booking.</small>
            </div>
        <?php endif; ?>
        
        <?php if ($bookingSuccess): ?>
            <div class="confirmation-message success">
                <i class="fas fa-check-circle"></i> <?php echo $bookingSuccess; ?>
                <br><small><a href="dashboard.php">View your appointments</a> or <a href="booking.php">book another</a></small>
            </div>
        <?php endif; ?>
        
        <?php if ($bookingError): ?>
            <div class="confirmation-message error">
                <i class="fas fa-exclamation-circle"></i> <?php echo $bookingError; ?>
            </div>
        <?php endif; ?>

        <div class="booking-container">
            <!-- Calendar Section -->
            <div class="calendar-section">
                <div class="calendar-header">
                    <h3 id="monthYear">March 2025</h3>
                    <div class="calendar-nav">
                        <button id="prevMonth" title="Previous Month"><i class="fas fa-chevron-left"></i></button>
                        <button id="nextMonth" title="Next Month"><i class="fas fa-chevron-right"></i></button>
                    </div>
                </div>
                <div class="weekdays">
                    <div>Mon</div>
                    <div>Tue</div>
                    <div>Wed</div>
                    <div>Thu</div>
                    <div>Fri</div>
                    <div>Sat</div>
                    <div>Sun</div>
                </div>
                <div class="calendar-grid" id="calendarGrid"></div>
                <p style="margin-top: 1rem; color: #5a6f7e; font-size: 0.9rem;">
                    <i class="fas fa-info-circle"></i> Click on a date to select
                </p>
            </div>

            <!-- Time Slots Section -->
            <div class="time-slots-section">
                <div class="selected-date" id="selectedDateDisplay">
                    <h4><i class="far fa-calendar-check"></i> Select a date from calendar</h4>
                </div>

                <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" id="bookingForm">
                    <div class="doctor-selection">
                        <select class="doctor-select" id="doctor_id" name="doctor_id" <?php echo !$isLoggedIn ? 'disabled' : ''; ?> required>
                            <option value="">-- Select Doctor --</option>
                            <?php if (!empty($doctors)): ?>
                                <?php foreach ($doctors as $doctor): ?>
                                    <option value="<?php echo $doctor['id']; ?>" 
                                        <?php echo ($selectedDoctorParam && strpos($selectedDoctorParam, $doctor['first_name']) !== false) ? 'selected' : ''; ?>>
                                        Dr. <?php echo htmlspecialchars($doctor['first_name'] . ' ' . $doctor['last_name']); ?> 
                                        (<?php echo htmlspecialchars($doctor['specialization']); ?>)
                                    </option>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <option value="1">Dr. Sarah Smith (Cardiologist)</option>
                                <option value="2">Dr. Michael Johnson (Neurologist)</option>
                                <option value="3">Dr. Emily Williams (Pediatrician)</option>
                                <option value="4">Dr. James Brown (Orthopedist)</option>
                            <?php endif; ?>
                        </select>
                        
                        <select class="branch-select" id="branch_id" name="branch_id" <?php echo !$isLoggedIn ? 'disabled' : ''; ?> required>
                            <option value="">-- Select Branch --</option>
                            <?php if (!empty($branches)): ?>
                                <?php foreach ($branches as $branch): ?>
                                    <option value="<?php echo $branch['id']; ?>" 
                                        <?php echo ($selectedBranchParam && strpos($selectedBranchParam, $branch['branch_name']) !== false) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($branch['branch_name']); ?> 
                                        <?php echo $branch['is_headquarters'] ? '(Headquarters)' : ''; ?>
                                        <?php echo $branch['has_emergency'] ? ' - 24/7 Emergency' : ''; ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <option value="1">Tunis City Center (Headquarters)</option>
                                <option value="2">Tunis North - La Marsa</option>
                                <option value="3">Sfax Center</option>
                                <option value="4">Sousse Corniche</option>
                            <?php endif; ?>
                        </select>
                    </div>

                    <div id="timeSlotsContainer" style="display: none;">
                        <div class="slot-category">
                            <h5>Morning Slots (8:00 AM - 12:00 PM)</h5>
                            <div class="slot-grid" id="morningSlots"></div>
                        </div>

                        <div class="slot-category">
                            <h5>Afternoon Slots (1:00 PM - 5:00 PM)</h5>
                            <div class="slot-grid" id="afternoonSlots"></div>
                        </div>

                        <div class="slot-category">
                            <h5>Evening Slots (6:00 PM - 8:00 PM)</h5>
                            <div class="slot-grid" id="eveningSlots"></div>
                        </div>
                    </div>

                    <div id="noSlotsMessage" style="display: none; text-align: center; padding: 2rem; color: #5a6f7e;">
                        <i class="fas fa-calendar-times" style="font-size: 3rem; color: #2fb5a0; margin-bottom: 1rem;"></i>
                        <h4>No slots available for this date</h4>
                        <p>Please select another date or <a href="contact.php">contact us</a> for assistance.</p>
                    </div>

                    <div id="appointmentSummary" class="appointment-summary" style="display: none;"></div>
                    
                    <input type="hidden" name="appointment_date" id="appointment_date">
                    <input type="hidden" name="appointment_time" id="appointment_time">
                    
                    <textarea name="symptoms" class="symptoms-input" placeholder="Briefly describe your symptoms (optional)" rows="3" <?php echo !$isLoggedIn ? 'disabled' : ''; ?>></textarea>

                    <button type="submit" name="book_appointment" class="book-btn" id="bookBtn" <?php echo !$isLoggedIn ? 'disabled' : ''; ?>>
                        <i class="fas fa-calendar-check"></i> Confirm Appointment
                    </button>
                </form>
                
                <?php if (!$isLoggedIn): ?>
                    <p style="text-align: center; margin-top: 1rem;">
                        <a href="login.php?redirect=booking" style="color: #2fb5a0;">Login to book</a> | 
                        <a href="register.php" style="color: #2fb5a0;">New user? Register</a>
                    </p>
                <?php endif; ?>
            </div>
        </div>

        <div class="info-box">
            <i class="fas fa-info-circle"></i> 
            <strong>Working Hours:</strong> Monday - Friday: 8:00 AM - 8:00 PM | Saturday: 9:00 AM - 3:00 PM | Sunday: Closed 
            <br><small>Emergency? Call <a href="tel:+21671234568">+216 71 234 568</a> (24/7)</small>
        </div>
        
        <!-- Help Section -->
        <div style="background: white; border-radius: 20px; padding: 2rem; margin: 2rem 0; text-align: center;">
            <h3 style="color: #0b4b6b; margin-bottom: 1rem;">Need Help?</h3>
            <p style="color: #5a6f7e; margin-bottom: 1.5rem;">Our support team is here to assist you with your booking.</p>
            <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
                <a href="tel:+21671234569" class="btn btn-outline" style="text-decoration: none; padding: 0.8rem 1.5rem;"><i class="fas fa-phone"></i> Call Us</a>
                <a href="mailto:appointments@healify.com" class="btn btn-outline" style="text-decoration: none; padding: 0.8rem 1.5rem;"><i class="fas fa-envelope"></i> Email Us</a>
                <a href="contact.php" class="btn btn-outline" style="text-decoration: none; padding: 0.8rem 1.5rem;"><i class="fas fa-comment"></i> Contact Form</a>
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
            <?php if ($isLoggedIn): ?>
                <a href="dashboard.php">Dashboard</a>
            <?php endif; ?>
        </div>
        <p>&copy; 2025 Healify. All rights reserved. | Compassionate care at your fingertips</p>
        <p style="margin-top: 1rem; font-size: 0.9rem;">
            <i class="fas fa-phone"></i> <a href="tel:+21671234567" style="color: #2fb5a0; text-decoration: none;">+216 71 234 567</a> | 
            <i class="fas fa-envelope"></i> <a href="mailto:info@healify.com" style="color: #2fb5a0; text-decoration: none;">info@healify.com</a>
        </p>
    </footer>

    <script>
        // Calendar and Booking Logic
        let currentDate = new Date();
        let selectedDate = null;
        let selectedSlot = null;
        let isLoggedIn = <?php echo $isLoggedIn ? 'true' : 'false'; ?>;

        const monthNames = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];
        
        // Mock booked slots (in real app, this would come from backend)
        const bookedSlots = {
            '2025-03-15': ['09:00', '10:30', '14:00', '18:30'],
            '2025-03-16': ['11:00', '15:30', '19:00'],
            '2025-03-17': ['08:30', '09:30', '16:00'],
            '2025-03-18': ['10:00', '13:00', '17:30'],
            '2025-03-19': ['09:00', '14:30', '18:00'],
            '2025-03-20': ['09:30', '16:00', '19:30'],
            '2025-03-21': ['08:00', '11:30', '15:00'],
            '2025-03-22': ['10:30', '13:30', '17:00']
        };

        // Available time slots (all possible slots)
        const morningSlotsList = ['08:00', '08:30', '09:00', '09:30', '10:00', '10:30', '11:00', '11:30'];
        const afternoonSlotsList = ['13:00', '13:30', '14:00', '14:30', '15:00', '15:30', '16:00', '16:30', '17:00'];
        const eveningSlotsList = ['18:00', '18:30', '19:00', '19:30'];

        function generateCalendar() {
            const year = currentDate.getFullYear();
            const month = currentDate.getMonth();
            
            document.getElementById('monthYear').textContent = `${monthNames[month]} ${year}`;
            
            const firstDay = new Date(year, month, 1).getDay(); // 0 = Sunday
            const daysInMonth = new Date(year, month + 1, 0).getDate();
            const today = new Date();
            
            // Adjust for Monday first (convert Sunday = 0 to 6, Monday = 1 to 0, etc.)
            let startDay = firstDay === 0 ? 6 : firstDay - 1;
            
            let calendarHTML = '';
            
            // Empty cells for days before month starts
            for (let i = 0; i < startDay; i++) {
                calendarHTML += '<div class="calendar-day empty"></div>';
            }
            
            // Fill in the days
            for (let day = 1; day <= daysInMonth; day++) {
                const dateStr = `${year}-${String(month+1).padStart(2,'0')}-${String(day).padStart(2,'0')}`;
                const isSelected = selectedDate === dateStr;
                
                // Check if date is in the past
                const dateToCheck = new Date(year, month, day);
                const isPastDate = dateToCheck < new Date(today.getFullYear(), today.getMonth(), today.getDate());
                
                if (isPastDate) {
                    calendarHTML += `<div class="calendar-day disabled" data-date="${dateStr}">${day}</div>`;
                } else {
                    calendarHTML += `<div class="calendar-day ${isSelected ? 'selected' : ''}" data-date="${dateStr}">${day}</div>`;
                }
            }
            
            document.getElementById('calendarGrid').innerHTML = calendarHTML;
            
            // Add click handlers to calendar days
            document.querySelectorAll('.calendar-day:not(.empty):not(.disabled)').forEach(day => {
                day.addEventListener('click', function() {
                    if (!isLoggedIn) {
                        if (confirm('Please login to select a date. Would you like to login now?')) {
                            window.location.href = 'login.php?redirect=booking';
                        }
                        return;
                    }
                    
                    // Remove selected class from all days
                    document.querySelectorAll('.calendar-day').forEach(d => d.classList.remove('selected'));
                    // Add selected class to clicked day
                    this.classList.add('selected');
                    selectedDate = this.dataset.date;
                    
                    // Set hidden input
                    document.getElementById('appointment_date').value = selectedDate;
                    
                    // Format date for display
                    const [year, month, day] = selectedDate.split('-');
                    const displayDate = new Date(year, month-1, day);
                    const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
                    
                    document.getElementById('selectedDateDisplay').innerHTML = 
                        `<h4><i class="far fa-calendar-check"></i> ${displayDate.toLocaleDateString('en-US', options)}</h4>`;
                    
                    // Reset slot selection
                    selectedSlot = null;
                    document.getElementById('appointment_time').value = '';
                    document.querySelectorAll('.time-slot').forEach(slot => {
                        slot.classList.remove('selected');
                    });
                    
                    // Load available slots for selected date
                    loadTimeSlots(selectedDate);
                });
            });
        }

        function loadTimeSlots(date) {
            const morningContainer = document.getElementById('morningSlots');
            const afternoonContainer = document.getElementById('afternoonSlots');
            const eveningContainer = document.getElementById('eveningSlots');
            const timeSlotsContainer = document.getElementById('timeSlotsContainer');
            const noSlotsMessage = document.getElementById('noSlotsMessage');
            
            // Clear previous slots
            morningContainer.innerHTML = '';
            afternoonContainer.innerHTML = '';
            eveningContainer.innerHTML = '';
            
            // Get booked slots for this date
            const bookedForDate = bookedSlots[date] || [];
            
            // Check if it's a weekend
            const dateObj = new Date(date);
            const dayOfWeek = dateObj.getDay(); // 0 = Sunday, 6 = Saturday
            
            let hasSlots = false;
            
            // Morning slots (not available on Sunday)
            if (dayOfWeek !== 0) { // Not Sunday
                morningSlotsList.forEach(time => {
                    const isBooked = bookedForDate.includes(time);
                    const slotClass = isBooked ? 'time-slot booked' : 'time-slot';
                    const slot = document.createElement('div');
                    slot.className = slotClass;
                    slot.textContent = time;
                    if (!isBooked) {
                        slot.addEventListener('click', () => selectTimeSlot(slot, time));
                    }
                    morningContainer.appendChild(slot);
                    if (!isBooked) hasSlots = true;
                });
            }
            
            // Afternoon slots (available all days except Sunday)
            if (dayOfWeek !== 0) { // Not Sunday
                afternoonSlotsList.forEach(time => {
                    const isBooked = bookedForDate.includes(time);
                    const slotClass = isBooked ? 'time-slot booked' : 'time-slot';
                    const slot = document.createElement('div');
                    slot.className = slotClass;
                    slot.textContent = time;
                    if (!isBooked) {
                        slot.addEventListener('click', () => selectTimeSlot(slot, time));
                    }
                    afternoonContainer.appendChild(slot);
                    if (!isBooked) hasSlots = true;
                });
            }
            
            // Evening slots (Monday to Friday only)
            if (dayOfWeek !== 0 && dayOfWeek !== 6) { // Not Sunday or Saturday
                eveningSlotsList.forEach(time => {
                    const isBooked = bookedForDate.includes(time);
                    const slotClass = isBooked ? 'time-slot booked' : 'time-slot';
                    const slot = document.createElement('div');
                    slot.className = slotClass;
                    slot.textContent = time;
                    if (!isBooked) {
                        slot.addEventListener('click', () => selectTimeSlot(slot, time));
                    }
                    eveningContainer.appendChild(slot);
                    if (!isBooked) hasSlots = true;
                });
            }
            
            // Show/hide containers based on slot availability
            if (hasSlots) {
                timeSlotsContainer.style.display = 'block';
                noSlotsMessage.style.display = 'none';
            } else {
                timeSlotsContainer.style.display = 'none';
                noSlotsMessage.style.display = 'block';
            }
        }

        function selectTimeSlot(slotElement, time) {
            // Remove selected class from all slots
            document.querySelectorAll('.time-slot').forEach(slot => {
                slot.classList.remove('selected');
            });
            
            // Add selected class to clicked slot
            slotElement.classList.add('selected');
            selectedSlot = time;
            
            // Set hidden input
            document.getElementById('appointment_time').value = time;
            
            // Update appointment summary
            updateAppointmentSummary();
        }

        function updateAppointmentSummary() {
            const summaryDiv = document.getElementById('appointmentSummary');
            const doctorSelect = document.getElementById('doctor_id');
            const branchSelect = document.getElementById('branch_id');
            
            if (selectedDate && selectedSlot && doctorSelect.value && branchSelect.value) {
                const doctorName = doctorSelect.options[doctorSelect.selectedIndex].text;
                const branchName = branchSelect.options[branchSelect.selectedIndex].text;
                const [year, month, day] = selectedDate.split('-');
                const displayDate = new Date(year, month-1, day);
                const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
                
                summaryDiv.innerHTML = `
                    <h4>Appointment Summary:</h4>
                    <p><i class="fas fa-user-md" style="color: #2fb5a0;"></i> <strong>Doctor:</strong> ${doctorName}</p>
                    <p><i class="fas fa-hospital" style="color: #2fb5a0;"></i> <strong>Branch:</strong> ${branchName}</p>
                    <p><i class="fas fa-calendar-alt" style="color: #2fb5a0;"></i> <strong>Date:</strong> ${displayDate.toLocaleDateString('en-US', options)}</p>
                    <p><i class="fas fa-clock" style="color: #2fb5a0;"></i> <strong>Time:</strong> ${selectedSlot}</p>
                `;
                summaryDiv.style.display = 'block';
            } else {
                summaryDiv.style.display = 'none';
            }
        }

        // Initialize calendar
        generateCalendar();

        // Event Listeners
        document.getElementById('prevMonth').addEventListener('click', function() {
            currentDate.setMonth(currentDate.getMonth() - 1);
            generateCalendar();
            resetSelections();
        });

        document.getElementById('nextMonth').addEventListener('click', function() {
            currentDate.setMonth(currentDate.getMonth() + 1);
            generateCalendar();
            resetSelections();
        });

        function resetSelections() {
            selectedDate = null;
            selectedSlot = null;
            document.getElementById('selectedDateDisplay').innerHTML = 
                '<h4><i class="far fa-calendar-check"></i> Select a date from calendar</h4>';
            document.getElementById('timeSlotsContainer').style.display = 'none';
            document.getElementById('noSlotsMessage').style.display = 'none';
            document.getElementById('appointmentSummary').style.display = 'none';
            document.getElementById('appointment_date').value = '';
            document.getElementById('appointment_time').value = '';
        }

        document.getElementById('doctor_id').addEventListener('change', updateAppointmentSummary);
        document.getElementById('branch_id').addEventListener('change', updateAppointmentSummary);

        document.getElementById('bookingForm').addEventListener('submit', function(e) {
            if (!isLoggedIn) {
                e.preventDefault();
                window.location.href = 'login.php?redirect=booking';
                return;
            }
            
            if (!selectedDate || !selectedSlot) {
                e.preventDefault();
                alert('Please select a date and time slot');
            }
        });

        // Handle active navigation
        document.addEventListener('DOMContentLoaded', function() {
            const currentPage = window.location.pathname.split('/').pop() || 'booking.php';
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

        // Check for selected doctor/branch from URL
        window.addEventListener('load', function() {
            <?php if (!empty($selectedDoctorParam)): ?>
            console.log('Pre-selected doctor: <?php echo $selectedDoctorParam; ?>');
            <?php endif; ?>
            
            <?php if (!empty($selectedBranchParam)): ?>
            console.log('Pre-selected branch: <?php echo $selectedBranchParam; ?>');
            <?php endif; ?>
        });
    </script>
</body>
</html>