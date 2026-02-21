<?php
require_once 'config.php';

// Check if user is logged in
if (!isLoggedIn()) {
    redirect('login.php');
}

$user = getCurrentUser();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Healify</title>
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
        }
        
        .navbar {
            background: white;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            padding: 1rem 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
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
        
        .user-menu {
            display: flex;
            align-items: center;
            gap: 1.5rem;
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
            margin: 2rem auto;
            padding: 0 5%;
        }
        
        .welcome-card {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        }
        
        .welcome-card h1 {
            color: #0b4b6b;
            margin-bottom: 0.5rem;
        }
        
        .welcome-card p {
            color: #5a6f7e;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin: 2rem 0;
        }
        
        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        
        .stat-card i {
            font-size: 2.5rem;
            color: #2fb5a0;
            margin-bottom: 1rem;
        }
        
        .stat-card h3 {
            color: #0b4b6b;
            margin-bottom: 0.5rem;
        }
        
        .actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin: 2rem 0;
        }
        
        .action-btn {
            background: #0b4b6b;
            color: white;
            text-decoration: none;
            padding: 1rem;
            border-radius: 10px;
            text-align: center;
            transition: 0.3s;
        }
        
        .action-btn:hover {
            background: #2fb5a0;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <a href="index.html" class="logo">
            <i class="fas fa-stethoscope"></i> Healify
        </a>
        <div class="user-menu">
            <span class="user-name">Welcome, <?php echo $user['first_name']; ?>!</span>
            <a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </nav>

    <div class="container">
        <div class="welcome-card">
            <h1>Welcome back, <?php echo $user['first_name'] . ' ' . $user['last_name']; ?>!</h1>
            <p>Email: <?php echo $user['email']; ?> | Role: <?php echo ucfirst($user['role']); ?></p>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <i class="fas fa-calendar-check"></i>
                <h3>Upcoming Appointments</h3>
                <p>2 appointments</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-history"></i>
                <h3>Past Appointments</h3>
                <p>5 appointments</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-file-medical"></i>
                <h3>Medical Records</h3>
                <p>3 records</p>
            </div>
        </div>

        <h2 style="color: #0b4b6b; margin: 2rem 0 1rem;">Quick Actions</h2>
        <div class="actions">
            <a href="booking.html" class="action-btn"><i class="fas fa-calendar-plus"></i> Book Appointment</a>
            <a href="branches.html" class="action-btn"><i class="fas fa-hospital"></i> Find Branch</a>
            <a href="contact.html" class="action-btn"><i class="fas fa-headset"></i> Contact Support</a>
        </div>
    </div>
</body>
</html>