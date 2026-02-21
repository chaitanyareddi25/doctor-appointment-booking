<?php
session_start();
require_once 'config.php';

// Check if user is logged in
$isLoggedIn = isset($_SESSION['user_id']);
$userName = $isLoggedIn ? $_SESSION['user_name'] : '';
$userId = $isLoggedIn ? $_SESSION['user_id'] : '';

// Fetch branches from database
$branches = [];
$branch_query = "SELECT * FROM branches ORDER BY is_headquarters DESC, city ASC";
$branch_result = mysqli_query($conn, $branch_query);
if ($branch_result && mysqli_num_rows($branch_result) > 0) {
    while ($row = mysqli_fetch_assoc($branch_result)) {
        $branches[] = $row;
    }
}

// Get branch statistics
$stats_query = "SELECT 
                    COUNT(*) as total_branches,
                    SUM(CASE WHEN has_emergency = 1 THEN 1 ELSE 0 END) as emergency_branches,
                    COUNT(DISTINCT city) as cities_covered
                FROM branches";
$stats_result = mysqli_query($conn, $stats_query);
$stats = mysqli_fetch_assoc($stats_result);

// Handle branch search/filter
$searchTerm = isset($_GET['search']) ? $_GET['search'] : '';
$filterRegion = isset($_GET['region']) ? $_GET['region'] : 'all';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Healify - Our Branches | Doctor Appointment Booking</title>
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
            max-width: 1300px;
            margin: 0 auto;
            padding: 2rem 5%;
        }
        
        /* Page Header */
        .page-header {
            text-align: center;
            margin-bottom: 3rem;
        }
        
        .page-title {
            font-size: 2.5rem;
            color: #0b4b6b;
            margin-bottom: 0.5rem;
        }
        
        .page-subtitle {
            font-size: 1.2rem;
            color: #3a5468;
            max-width: 700px;
            margin: 0 auto;
        }
        
        /* Branch Search/Filter */
        .search-section {
            background: white;
            border-radius: 50px;
            padding: 0.5rem;
            display: flex;
            max-width: 600px;
            margin: 2rem auto;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }
        
        .search-section input {
            flex: 1;
            border: none;
            padding: 1rem 1.5rem;
            font-size: 1rem;
            outline: none;
            background: transparent;
        }
        
        .search-section button {
            background: #0b4b6b;
            color: white;
            border: none;
            padding: 1rem 2rem;
            border-radius: 50px;
            cursor: pointer;
            transition: 0.3s;
            font-weight: 600;
        }
        
        .search-section button:hover {
            background: #2fb5a0;
        }
        
        /* Filter Tabs */
        .filter-tabs {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin: 2rem 0;
            flex-wrap: wrap;
        }
        
        .filter-tab {
            padding: 0.7rem 1.5rem;
            border: 2px solid #cde0e8;
            border-radius: 30px;
            background: white;
            color: #1e2b3c;
            cursor: pointer;
            transition: 0.3s;
            font-weight: 500;
            text-decoration: none;
            display: inline-block;
        }
        
        .filter-tab:hover, .filter-tab.active {
            background: #0b4b6b;
            color: white;
            border-color: #0b4b6b;
        }
        
        /* Branches Grid */
        .branches-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2rem;
            margin: 3rem 0;
        }
        
        .branch-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            transition: 0.3s;
            position: relative;
        }
        
        .branch-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(47,181,160,0.15);
        }
        
        .branch-image {
            height: 200px;
            background: linear-gradient(135deg, #0b4b6b, #2fb5a0);
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 4rem;
        }
        
        .branch-badge {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background: #ff6b6b;
            color: white;
            padding: 0.3rem 1rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        
        .branch-badge.main {
            background: #2fb5a0;
        }
        
        .branch-content {
            padding: 1.8rem;
        }
        
        .branch-name {
            font-size: 1.5rem;
            color: #0b4b6b;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .branch-name i {
            color: #2fb5a0;
            font-size: 1.2rem;
        }
        
        .branch-distance {
            display: inline-block;
            background: #e1f2f0;
            color: #0b4b6b;
            padding: 0.3rem 1rem;
            border-radius: 20px;
            font-size: 0.9rem;
            margin-bottom: 1rem;
        }
        
        .branch-details {
            margin: 1.5rem 0;
        }
        
        .branch-detail-item {
            display: flex;
            align-items: flex-start;
            margin-bottom: 1rem;
            gap: 1rem;
        }
        
        .branch-detail-item i {
            color: #2fb5a0;
            width: 20px;
            margin-top: 0.2rem;
        }
        
        .branch-detail-item p {
            color: #5a6f7e;
            line-height: 1.5;
            flex: 1;
        }
        
        .branch-detail-item a {
            color: #5a6f7e;
            text-decoration: none;
            transition: 0.3s;
        }
        
        .branch-detail-item a:hover {
            color: #2fb5a0;
        }
        
        .branch-hours {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 1rem;
            margin: 1.5rem 0;
        }
        
        .branch-hours h4 {
            color: #0b4b6b;
            margin-bottom: 0.5rem;
            font-size: 1rem;
        }
        
        .branch-hours p {
            color: #5a6f7e;
            font-size: 0.95rem;
            margin: 0.3rem 0;
        }
        
        .branch-hours i {
            color: #2fb5a0;
            width: 20px;
            margin-right: 0.5rem;
        }
        
        .branch-doctors {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin: 1.5rem 0;
            padding: 1rem 0;
            border-top: 1px solid #e1eef5;
            border-bottom: 1px solid #e1eef5;
        }
        
        .doctor-avatars {
            display: flex;
        }
        
        .doctor-avatar {
            width: 35px;
            height: 35px;
            background: #2fb5a0;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            margin-right: -10px;
            border: 2px solid white;
            font-size: 0.8rem;
        }
        
        .doctors-count {
            color: #0b4b6b;
            font-weight: 600;
        }
        
        .branch-actions {
            display: flex;
            gap: 1rem;
            margin-top: 1.5rem;
        }
        
        .btn {
            flex: 1;
            padding: 0.8rem;
            border: none;
            border-radius: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
            text-align: center;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-primary {
            background: #0b4b6b;
            color: white;
        }
        
        .btn-primary:hover {
            background: #07344d;
            transform: translateY(-2px);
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
        
        /* Map Section */
        .map-section {
            background: white;
            border-radius: 30px;
            padding: 2rem;
            margin: 4rem 0;
        }
        
        .map-section h2 {
            color: #0b4b6b;
            margin-bottom: 2rem;
            text-align: center;
        }
        
        .map-container {
            width: 100%;
            height: 450px;
            background: linear-gradient(135deg, #0b4b6b, #2fb5a0);
            border-radius: 20px;
            position: relative;
            overflow: hidden;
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
            font-size: 5rem;
            margin-bottom: 1.5rem;
            color: white;
        }
        
        .map-overlay h3 {
            font-size: 2rem;
            margin-bottom: 1rem;
        }
        
        .map-overlay p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            max-width: 500px;
        }
        
        .map-btn {
            background: white;
            color: #0b4b6b;
            padding: 1rem 2rem;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            transition: 0.3s;
        }
        
        .map-btn:hover {
            transform: scale(1.05);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }
        
        /* Stats Section */
        .branch-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            margin: 3rem 0;
            background: white;
            border-radius: 30px;
            padding: 3rem;
        }
        
        .branch-stat-item {
            text-align: center;
        }
        
        .branch-stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: #0b4b6b;
        }
        
        .branch-stat-label {
            color: #5a6f7e;
            margin-top: 0.5rem;
        }
        
        /* City Grid */
        .city-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 1rem;
            margin: 2rem 0;
        }
        
        .city-item {
            background: white;
            padding: 1.5rem;
            border-radius: 15px;
            text-align: center;
            text-decoration: none;
            color: #1e2b3c;
            transition: 0.3s;
            border: 2px solid transparent;
            display: block;
        }
        
        .city-item:hover {
            border-color: #2fb5a0;
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(47,181,160,0.1);
        }
        
        .city-item i {
            font-size: 2rem;
            color: #2fb5a0;
            margin-bottom: 0.5rem;
        }
        
        .city-item h4 {
            color: #0b4b6b;
            margin-bottom: 0.3rem;
        }
        
        .city-item p {
            color: #5a6f7e;
            font-size: 0.9rem;
        }
        
        /* Login Prompt */
        .login-prompt {
            background: #fff3cd;
            color: #856404;
            padding: 1rem;
            border-radius: 10px;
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
        
        /* No Results */
        .no-results {
            text-align: center;
            padding: 3rem;
            background: white;
            border-radius: 20px;
            margin: 2rem 0;
        }
        
        .no-results i {
            font-size: 3rem;
            color: #2fb5a0;
            margin-bottom: 1rem;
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
            .branches-grid {
                grid-template-columns: 1fr;
            }
            
            .branch-stats {
                grid-template-columns: 1fr 1fr;
                padding: 1.5rem;
            }
            
            .filter-tabs {
                flex-direction: column;
                align-items: stretch;
            }
            
            .search-section {
                flex-direction: column;
                border-radius: 20px;
            }
            
            .search-section button {
                border-radius: 20px;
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
            <a href="booking.php">Booking</a>
            <a href="branches.php" class="active">Branches</a>
            <a href="contact.php">Contact</a>
            
            <?php if ($isLoggedIn): ?>
                <div class="user-menu">
                    <span class="user-name"><i class="fas fa-user"></i> <?php echo htmlspecialchars($userName); ?></span>
                    <a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </div>
            <?php else: ?>
                <div class="auth-buttons">
                    <a href="login.php?redirect=branches" class="auth-btn login-btn"><i class="fas fa-sign-in-alt"></i> Login</a>
                    <a href="register.php" class="auth-btn register-btn"><i class="fas fa-user-plus"></i> Register</a>
                </div>
            <?php endif; ?>
        </div>
    </nav>

    <div class="container">
        <!-- Page Header -->
        <div class="page-header">
            <h1 class="page-title">Our Branches</h1>
            <p class="page-subtitle">Find the Healify medical center nearest to you. We have <?php echo $stats['total_branches'] ?? '12'; ?> branches across the country with state-of-the-art facilities.</p>
        </div>

        <?php if (!$isLoggedIn): ?>
            <div class="login-prompt">
                <i class="fas fa-info-circle"></i> 
                <a href="login.php?redirect=branches">Login</a> or <a href="register.php">register</a> to book appointments at any branch.
            </div>
        <?php endif; ?>

        <!-- Stats Section -->
        <div class="branch-stats">
            <div class="branch-stat-item">
                <div class="branch-stat-number"><?php echo $stats['total_branches'] ?? '12'; ?></div>
                <div class="branch-stat-label">Total Branches</div>
            </div>
            <div class="branch-stat-item">
                <div class="branch-stat-number"><?php echo $stats['cities_covered'] ?? '6'; ?></div>
                <div class="branch-stat-label">Cities Covered</div>
            </div>
            <div class="branch-stat-item">
                <div class="branch-stat-number"><?php echo $stats['emergency_branches'] ?? '4'; ?></div>
                <div class="branch-stat-label">24/7 Emergency</div>
            </div>
            <div class="branch-stat-item">
                <div class="branch-stat-number">45+</div>
                <div class="branch-stat-label">Specialists</div>
            </div>
        </div>

        <!-- Search Section -->
        <form method="GET" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" class="search-section">
            <input type="text" name="search" id="branchSearch" placeholder="Enter your city or area..." value="<?php echo htmlspecialchars($searchTerm); ?>">
            <button type="submit"><i class="fas fa-search"></i> Find Branch</button>
        </form>

        <!-- Filter Tabs -->
        <div class="filter-tabs">
            <a href="?region=all" class="filter-tab <?php echo $filterRegion == 'all' ? 'active' : ''; ?>">All Branches</a>
            <a href="?region=north" class="filter-tab <?php echo $filterRegion == 'north' ? 'active' : ''; ?>">North Region</a>
            <a href="?region=central" class="filter-tab <?php echo $filterRegion == 'central' ? 'active' : ''; ?>">Central Region</a>
            <a href="?region=south" class="filter-tab <?php echo $filterRegion == 'south' ? 'active' : ''; ?>">South Region</a>
            <a href="?region=24h" class="filter-tab <?php echo $filterRegion == '24h' ? 'active' : ''; ?>">24/7 Emergency</a>
        </div>

        <!-- City Quick Links -->
        <div class="city-grid">
            <?php
            // Get unique cities from branches
            $cities_query = "SELECT city, COUNT(*) as branch_count FROM branches GROUP BY city ORDER BY city";
            $cities_result = mysqli_query($conn, $cities_query);
            if ($cities_result && mysqli_num_rows($cities_result) > 0) {
                while ($city = mysqli_fetch_assoc($cities_result)) {
                    echo '<a href="?search=' . urlencode($city['city']) . '" class="city-item">';
                    echo '<i class="fas fa-city"></i>';
                    echo '<h4>' . htmlspecialchars($city['city']) . '</h4>';
                    echo '<p>' . $city['branch_count'] . ' branch' . ($city['branch_count'] > 1 ? 'es' : '') . '</p>';
                    echo '</a>';
                }
            } else {
                // Fallback static cities
                ?>
                <a href="?search=Tunis" class="city-item">
                    <i class="fas fa-city"></i>
                    <h4>Tunis</h4>
                    <p>3 branches</p>
                </a>
                <a href="?search=Sfax" class="city-item">
                    <i class="fas fa-city"></i>
                    <h4>Sfax</h4>
                    <p>2 branches</p>
                </a>
                <a href="?search=Sousse" class="city-item">
                    <i class="fas fa-city"></i>
                    <h4>Sousse</h4>
                    <p>2 branches</p>
                </a>
                <a href="?search=Nabeul" class="city-item">
                    <i class="fas fa-city"></i>
                    <h4>Nabeul</h4>
                    <p>1 branch</p>
                </a>
                <a href="?search=Bizerte" class="city-item">
                    <i class="fas fa-city"></i>
                    <h4>Bizerte</h4>
                    <p>1 branch</p>
                </a>
                <a href="?search=Gabès" class="city-item">
                    <i class="fas fa-city"></i>
                    <h4>Gabès</h4>
                    <p>1 branch</p>
                </a>
                <?php
            }
            ?>
        </div>

        <!-- Branches Grid -->
        <div class="branches-grid" id="branchesContainer">
            <?php
            // Filter branches based on search and region
            $filtered_branches = [];
            
            if (!empty($branches)) {
                foreach ($branches as $branch) {
                    $show_branch = true;
                    
                    // Apply search filter
                    if (!empty($searchTerm)) {
                        $searchLower = strtolower($searchTerm);
                        $branchCity = strtolower($branch['city'] ?? '');
                        $branchName = strtolower($branch['branch_name'] ?? '');
                        $branchAddress = strtolower($branch['address'] ?? '');
                        
                        if (strpos($branchCity, $searchLower) === false && 
                            strpos($branchName, $searchLower) === false && 
                            strpos($branchAddress, $searchLower) === false) {
                            $show_branch = false;
                        }
                    }
                    
                    // Apply region filter
                    if ($filterRegion != 'all' && $show_branch) {
                        if ($filterRegion == '24h') {
                            if (!($branch['has_emergency'] ?? false)) {
                                $show_branch = false;
                            }
                        } else {
                            $region = strtolower($branch['region'] ?? '');
                            if ($region != $filterRegion) {
                                $show_branch = false;
                            }
                        }
                    }
                    
                    if ($show_branch) {
                        $filtered_branches[] = $branch;
                    }
                }
            }
            
            // If no branches from database or filtered branches empty, show static branches
            if (empty($filtered_branches)) {
                // Use static branch data as fallback
                $static_branches = [
                    [
                        'id' => 1,
                        'branch_name' => 'Tunis City Center',
                        'city' => 'Tunis',
                        'address' => '24 Avenue de la Santé, 1002 Tunis',
                        'phone' => '+216 71 234 567',
                        'email' => 'tunis@healify.com',
                        'working_hours' => 'Mon-Fri: 8AM-8PM, Sat: 9AM-3PM',
                        'is_headquarters' => 1,
                        'has_emergency' => 1,
                        'region' => 'central',
                        'distance' => '0.5 km from center',
                        'doctors_count' => 15,
                        'doctor_initials' => ['SS', 'MJ', 'EW', 'JB']
                    ],
                    [
                        'id' => 2,
                        'branch_name' => 'Tunis North - La Marsa',
                        'city' => 'Tunis',
                        'address' => '45 Rue de la Plage, La Marsa 2070',
                        'phone' => '+216 71 234 568',
                        'email' => 'lamarsa@healify.com',
                        'working_hours' => 'Mon-Fri: 9AM-7PM, Sat: 9AM-2PM',
                        'is_headquarters' => 0,
                        'has_emergency' => 1,
                        'region' => 'north',
                        'distance' => 'La Marsa, 15 min from center',
                        'doctors_count' => 8,
                        'doctor_initials' => ['LD', 'RW', 'AK']
                    ],
                    [
                        'id' => 3,
                        'branch_name' => 'Sfax Center',
                        'city' => 'Sfax',
                        'address' => '78 Avenue Habib Bourguiba, Sfax 3000',
                        'phone' => '+216 74 234 567',
                        'email' => 'sfax@healify.com',
                        'working_hours' => 'Mon-Fri: 8:30AM-7:30PM, Sat: 9AM-2PM',
                        'is_headquarters' => 0,
                        'has_emergency' => 1,
                        'region' => 'south',
                        'distance' => 'City Center, Sfax',
                        'doctors_count' => 10,
                        'doctor_initials' => ['MB', 'FR', 'SZ']
                    ],
                    [
                        'id' => 4,
                        'branch_name' => 'Sousse Corniche',
                        'city' => 'Sousse',
                        'address' => '15 Boulevard du 14 Janvier, Sousse 4000',
                        'phone' => '+216 73 234 567',
                        'email' => 'sousse@healify.com',
                        'working_hours' => 'Mon-Fri: 8AM-8PM, Sat: 9AM-4PM',
                        'is_headquarters' => 0,
                        'has_emergency' => 1,
                        'region' => 'central',
                        'distance' => 'Corniche Area, Sousse',
                        'doctors_count' => 7,
                        'doctor_initials' => ['NT', 'HB', 'KA']
                    ],
                    [
                        'id' => 5,
                        'branch_name' => 'Nabeul Center',
                        'city' => 'Nabeul',
                        'address' => '32 Avenue Habib Thameur, Nabeul 8000',
                        'phone' => '+216 72 234 567',
                        'email' => 'nabeul@healify.com',
                        'working_hours' => 'Mon-Fri: 9AM-6PM, Sat: 9AM-1PM',
                        'is_headquarters' => 0,
                        'has_emergency' => 0,
                        'region' => 'north',
                        'distance' => 'City Center, Nabeul',
                        'doctors_count' => 5,
                        'doctor_initials' => ['AM', 'SB']
                    ],
                    [
                        'id' => 6,
                        'branch_name' => 'Bizerte Centre',
                        'city' => 'Bizerte',
                        'address' => '56 Rue Farhat Hached, Bizerte 7000',
                        'phone' => '+216 72 234 568',
                        'email' => 'bizerte@healify.com',
                        'working_hours' => 'Mon-Fri: 8:30AM-6:30PM, Sat: 9AM-2PM',
                        'is_headquarters' => 0,
                        'has_emergency' => 0,
                        'region' => 'north',
                        'distance' => 'Downtown Bizerte',
                        'doctors_count' => 4,
                        'doctor_initials' => ['FA', 'KG']
                    ],
                    [
                        'id' => 7,
                        'branch_name' => 'Gabès Medical Center',
                        'city' => 'Gabès',
                        'address' => '89 Avenue de la République, Gabès 6000',
                        'phone' => '+216 75 234 567',
                        'email' => 'gabes@healify.com',
                        'working_hours' => 'Mon-Fri: 8AM-6PM, Sat: 9AM-1PM',
                        'is_headquarters' => 0,
                        'has_emergency' => 0,
                        'region' => 'south',
                        'distance' => 'City Center, Gabès',
                        'doctors_count' => 3,
                        'doctor_initials' => ['MB', 'AH']
                    ]
                ];
                
                // Apply filters to static branches
                foreach ($static_branches as $branch) {
                    $show_branch = true;
                    
                    if (!empty($searchTerm)) {
                        $searchLower = strtolower($searchTerm);
                        if (strpos(strtolower($branch['city']), $searchLower) === false && 
                            strpos(strtolower($branch['branch_name']), $searchLower) === false && 
                            strpos(strtolower($branch['address']), $searchLower) === false) {
                            $show_branch = false;
                        }
                    }
                    
                    if ($filterRegion != 'all' && $show_branch) {
                        if ($filterRegion == '24h') {
                            if (!($branch['has_emergency'] ?? false)) {
                                $show_branch = false;
                            }
                        } else {
                            if ($branch['region'] != $filterRegion) {
                                $show_branch = false;
                            }
                        }
                    }
                    
                    if ($show_branch) {
                        $filtered_branches[] = $branch;
                    }
                }
            }
            
            // Display branches
            if (!empty($filtered_branches)) {
                foreach ($filtered_branches as $branch) {
                    $branchId = $branch['id'] ?? rand(1, 100);
                    $branchName = $branch['branch_name'] ?? 'Medical Center';
                    $city = $branch['city'] ?? 'City';
                    $address = $branch['address'] ?? 'Address not available';
                    $phone = $branch['phone'] ?? '+216 00 000 000';
                    $email = $branch['email'] ?? 'branch@healify.com';
                    $workingHours = $branch['working_hours'] ?? 'Mon-Fri: 8AM-8PM';
                    $isHeadquarters = $branch['is_headquarters'] ?? false;
                    $hasEmergency = $branch['has_emergency'] ?? false;
                    $distance = $branch['distance'] ?? 'City Center';
                    $doctorsCount = $branch['doctors_count'] ?? rand(3, 15);
                    $doctorInitials = $branch['doctor_initials'] ?? ['DR', 'MD'];
                    
                    echo '<div class="branch-card" data-city="' . htmlspecialchars($city) . '" data-region="' . ($branch['region'] ?? 'central') . '" data-emergency="' . ($hasEmergency ? 'yes' : 'no') . '">';
                    echo '<div class="branch-image">';
                    echo '<i class="fas fa-' . ($isHeadquarters ? 'hospital' : 'clinic-medical') . '"></i>';
                    if ($isHeadquarters) {
                        echo '<span class="branch-badge main">Headquarters</span>';
                    } elseif ($hasEmergency) {
                        echo '<span class="branch-badge">24/7 Emergency</span>';
                    }
                    echo '</div>';
                    
                    echo '<div class="branch-content">';
                    echo '<h3 class="branch-name"><i class="fas fa-map-marker-alt"></i> ' . htmlspecialchars($branchName) . '</h3>';
                    echo '<span class="branch-distance"><i class="fas fa-location-dot"></i> ' . htmlspecialchars($distance) . '</span>';
                    
                    echo '<div class="branch-details">';
                    echo '<div class="branch-detail-item">';
                    echo '<i class="fas fa-map-pin"></i>';
                    echo '<p>' . htmlspecialchars($address) . '</p>';
                    echo '</div>';
                    
                    echo '<div class="branch-detail-item">';
                    echo '<i class="fas fa-phone"></i>';
                    echo '<p><a href="tel:' . htmlspecialchars($phone) . '">' . htmlspecialchars($phone) . '</a></p>';
                    echo '</div>';
                    
                    echo '<div class="branch-detail-item">';
                    echo '<i class="fas fa-envelope"></i>';
                    echo '<p><a href="mailto:' . htmlspecialchars($email) . '">' . htmlspecialchars($email) . '</a></p>';
                    echo '</div>';
                    echo '</div>';
                    
                    echo '<div class="branch-hours">';
                    echo '<h4><i class="fas fa-clock"></i> Working Hours:</h4>';
                    $hoursArray = explode(', ', $workingHours);
                    foreach ($hoursArray as $hour) {
                        echo '<p><i class="fas fa-calendar-day"></i> ' . htmlspecialchars($hour) . '</p>';
                    }
                    echo '</div>';
                    
                    echo '<div class="branch-doctors">';
                    echo '<div class="doctor-avatars">';
                    foreach ($doctorInitials as $initial) {
                        echo '<div class="doctor-avatar">' . htmlspecialchars($initial) . '</div>';
                    }
                    echo '</div>';
                    echo '<span class="doctors-count">' . $doctorsCount . '+ Specialists Available</span>';
                    echo '</div>';
                    
                    echo '<div class="branch-actions">';
                    if ($isLoggedIn) {
                        echo '<a href="booking.php?branch=' . urlencode($branchName) . '" class="btn btn-primary"><i class="fas fa-calendar-check"></i> Book</a>';
                    } else {
                        echo '<a href="login.php?redirect=booking&branch=' . urlencode($branchName) . '" class="btn btn-primary"><i class="fas fa-calendar-check"></i> Book</a>';
                    }
                    echo '<a href="https://maps.google.com/?q=' . urlencode($address) . '" target="_blank" rel="noopener noreferrer" class="btn btn-outline"><i class="fas fa-directions"></i> Directions</a>';
                    echo '</div>';
                    
                    echo '</div>'; // Close branch-content
                    echo '</div>'; // Close branch-card
                }
            } else {
                echo '<div class="no-results">';
                echo '<i class="fas fa-search"></i>';
                echo '<h3>No branches found</h3>';
                echo '<p>Try adjusting your search or filter criteria</p>';
                echo '<a href="branches.php" class="btn btn-primary" style="display: inline-block; margin-top: 1rem; padding: 0.8rem 2rem;">Clear Filters</a>';
                echo '</div>';
            }
            ?>
        </div>

        <!-- Map Section -->
        <div class="map-section">
            <h2><i class="fas fa-map-marked-alt"></i> All Branches Location</h2>
            <div class="map-container">
                <div class="map-overlay">
                    <i class="fas fa-map-marked-alt"></i>
                    <h3>Healify Medical Centers</h3>
                    <p>We have <?php echo $stats['total_branches'] ?? '12'; ?> branches across <?php echo $stats['cities_covered'] ?? '6'; ?> cities</p>
                    <a href="https://maps.google.com/?q=Healify+Medical+Center+Tunisia" target="_blank" rel="noopener noreferrer" class="map-btn">
                        <i class="fas fa-directions"></i> View All on Google Maps
                    </a>
                </div>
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
            const currentPage = window.location.pathname.split('/').pop() || 'branches.php';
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

        // Filter branches by city when clicking city items
        function filterByCity(city) {
            window.location.href = '?search=' + encodeURIComponent(city);
        }

        // Handle emergency badge clicks
        document.querySelectorAll('.branch-badge').forEach(badge => {
            badge.addEventListener('click', function(e) {
                e.stopPropagation();
                if (this.textContent.includes('Emergency')) {
                    window.location.href = '?region=24h';
                }
            });
        });

        // Auto-scroll to results after search
        if (window.location.search.includes('search=') || window.location.search.includes('region=')) {
            setTimeout(() => {
                document.getElementById('branchesContainer').scrollIntoView({ behavior: 'smooth' });
            }, 100);
        }

        // Handle phone number clicks
        document.querySelectorAll('a[href^="tel:"]').forEach(link => {
            link.addEventListener('click', function(e) {
                console.log('Phone call initiated:', this.href);
            });
        });

        // Handle email clicks
        document.querySelectorAll('a[href^="mailto:"]').forEach(link => {
            link.addEventListener('click', function(e) {
                console.log('Email client opened:', this.href);
            });
        });
    </script>
</body>
</html>