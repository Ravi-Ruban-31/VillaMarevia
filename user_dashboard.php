<?php
require_once 'config.php';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

// Get user data
$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];
$user_email = $_SESSION['user_email'];
$user_role = $_SESSION['user_role'] ?? 'user';

// Demo bookings data
$demo_bookings = [
    [
        'id' => 1,
        'villa_name' => 'Ocean View Villa',
        'check_in' => date('Y-m-d', strtotime('+7 days')),
        'check_out' => date('Y-m-d', strtotime('+10 days')),
        'guests' => 2,
        'total_amount' => 145500.00,
        'status' => 'confirmed'
    ],
    [
        'id' => 2,
        'villa_name' => 'Luxury Retreat',
        'check_in' => date('Y-m-d', strtotime('+30 days')),
        'check_out' => date('Y-m-d', strtotime('+35 days')),
        'guests' => 4,
        'total_amount' => 386816.00,
        'status' => 'confirmed'
    ]
];

$demo_past_bookings = [
    [
        'id' => 3,
        'villa_name' => 'Family Paradise',
        'check_in' => date('Y-m-d', strtotime('-30 days')),
        'check_out' => date('Y-m-d', strtotime('-25 days')),
        'guests' => 6,
        'total_amount' => 271980.00,
        'status' => 'completed',
        'can_review' => true
    ]
];

// Fetch real reviews from database
$demo_reviews = [];
try {
    $conn = new mysqli('localhost', 'root', '', 'villa_marevia');
    
    if ($conn->connect_error) {
        throw new Exception("Connection failed: " . $conn->connect_error);
    }
    
    // Get user's reviews
    $stmt = $conn->prepare("SELECT id, villa_name, rating, review_title, review_text, stay_month, trip_type, created_at, helpful_count, status FROM reviews WHERE user_id = ? OR reviewer_email = ? ORDER BY created_at DESC");
    $stmt->bind_param("is", $user_id, $user_email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    while ($row = $result->fetch_assoc()) {
        $demo_reviews[] = [
            'id' => $row['id'],
            'villa_name' => $row['villa_name'],
            'rating' => $row['rating'],
            'review_title' => $row['review_title'],
            'review_text' => $row['review_text'],
            'stay_month' => $row['stay_month'],
            'trip_type' => $row['trip_type'],
            'review_date' => $row['created_at'],
            'helpful_count' => $row['helpful_count'],
            'status' => $row['status']
        ];
    }
    
    $stmt->close();
    $conn->close();
} catch (Exception $e) {
    error_log("Error fetching reviews: " . $e->getMessage());
    // Use demo data as fallback
    $demo_reviews = [
        [
            'id' => 1,
            'villa_name' => 'Mountain Escape',
            'rating' => 5,
            'review_text' => 'Absolutely amazing experience! The villa was pristine and the views were breathtaking. Will definitely come back again.',
            'review_date' => date('Y-m-d', strtotime('-50 days')),
            'helpful_count' => 3,
            'status' => 'approved'
        ]
    ];
}

$bookings = array_merge($demo_bookings, $demo_past_bookings);

// Get upcoming bookings
$upcoming_bookings = array_filter($bookings, function($booking) {
    return $booking['check_out'] >= date('Y-m-d');
});

// Get past bookings
$past_bookings = array_filter($bookings, function($booking) {
    return $booking['check_out'] < date('Y-m-d');
});

// Get bookings that can be reviewed
$reviewable_bookings = array_filter($past_bookings, function($booking) {
    return ($booking['can_review'] ?? false) && !($booking['has_reviewed'] ?? false);
});

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    
    if (!empty($name)) {
        $_SESSION['user_name'] = $name;
        $_SESSION['user_phone'] = $phone;
        $success_message = "Profile updated successfully!";
    } else {
        $error_message = "Please enter your name.";
    }
}

// Handle review submission - FIXED VALIDATION
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_review'])) {
    $booking_id = (int)$_POST['booking_id'];
    $rating = isset($_POST['rating']) ? (int)$_POST['rating'] : 0;
    $review_text = isset($_POST['review_text']) ? trim($_POST['review_text']) : '';
    
    if ($rating >= 1 && $rating <= 5 && !empty($review_text) && strlen($review_text) >= 10) {
        $success_message = "Thank you for your review!";
        // Here you would normally save to database
    } else {
        if ($rating < 1 || $rating > 5) {
            $error_message = "Please select a rating from 1 to 5 stars.";
        } elseif (empty($review_text)) {
            $error_message = "Please provide review text.";
        } elseif (strlen($review_text) < 10) {
            $error_message = "Review must be at least 10 characters long.";
        } else {
            $error_message = "Please provide both a rating and review text.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Dashboard - Villa Marevia</title>
    <style>
        :root {
            --primary: #0ea5e9;
            --primary-dark: #0369a1;
            --secondary: #64748b;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --light: #f8fafc;
            --dark: #1e293b;
            --border: #e2e8f0;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: #f1f5f9;
            color: #334155;
            line-height: 1.6;
        }
        
        .dashboard-container {
            display: grid;
            grid-template-columns: 280px 1fr;
            min-height: 100vh;
        }
        
        /* Sidebar */
        .sidebar {
            background: white;
            border-right: 1px solid var(--border);
            padding: 2rem 1.5rem;
            position: fixed;
            width: 280px;
            height: 100vh;
            overflow-y: auto;
        }
        
        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 2rem;
            text-decoration: none;
            color: var(--dark);
            font-weight: 800;
            font-size: 1.25rem;
        }
        
        .brand-logo {
            width: 40px;
            height: 40px;
            background: var(--primary);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
        }
        
        .nav-section {
            margin-bottom: 2rem;
        }
        
        .nav-title {
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--secondary);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 1rem;
        }
        
        .nav-links {
            list-style: none;
        }
        
        .nav-links li {
            margin-bottom: 0.5rem;
        }
        
        .nav-links a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0.75rem 1rem;
            text-decoration: none;
            color: var(--secondary);
            border-radius: 10px;
            transition: all 0.2s;
            font-weight: 500;
            cursor: pointer;
        }
        
        .nav-links a:hover,
        .nav-links a.active {
            background: var(--primary);
            color: white;
        }
        
        .nav-links .icon {
            width: 20px;
            height: 20px;
        }
        
        /* Main Content */
        .main-content {
            grid-column: 2;
            padding: 2rem;
        }
        
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }
        
        .welcome h1 {
            font-size: 1.875rem;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 0.5rem;
        }
        
        .welcome p {
            color: var(--secondary);
        }
        
        .user-menu {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .user-avatar {
            width: 48px;
            height: 48px;
            background: var(--primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 1.125rem;
        }
        
        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: 16px;
            border: 1px solid var(--border);
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        
        .stat-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 1rem;
        }
        
        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--light);
        }
        
        .stat-title {
            font-size: 0.875rem;
            color: var(--secondary);
            font-weight: 500;
        }
        
        .stat-value {
            font-size: 2rem;
            font-weight: 700;
            color: var(--dark);
            line-height: 1;
        }
        
        /* Sections */
        .section {
            background: white;
            border-radius: 16px;
            border: 1px solid var(--border);
            margin-bottom: 2rem;
            overflow: hidden;
        }
        
        .section-header {
            padding: 1.5rem;
            border-bottom: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .section-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--dark);
        }
        
        .section-actions {
            display: flex;
            gap: 0.5rem;
        }
        
        .section-body {
            padding: 1.5rem;
        }
        
        /* Tables */
        .bookings-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .bookings-table th,
        .bookings-table td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid var(--border);
        }
        
        .bookings-table th {
            font-weight: 600;
            color: var(--secondary);
            font-size: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        
        .booking-status {
            padding: 0.25rem 0.75rem;
            border-radius: 999px;
            font-size: 0.875rem;
            font-weight: 500;
        }
        
        .status-confirmed {
            background: #d1fae5;
            color: #065f46;
        }
        
        .status-completed {
            background: #e0e7ff;
            color: #3730a3;
        }
        
        /* Forms */
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: var(--dark);
        }
        
        .form-input,
        .form-textarea {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 1px solid var(--border);
            border-radius: 10px;
            font-size: 1rem;
            transition: border-color 0.2s;
            font-family: inherit;
        }
        
        .form-textarea {
            min-height: 120px;
            resize: vertical;
        }
        
        .form-input:focus,
        .form-textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.1);
        }
        
        /* Rating Input */
        .rating-input {
            display: flex;
            gap: 0.5rem;
            align-items: center;
            margin-bottom: 0.5rem;
        }
        
        .rating-star {
            font-size: 2rem;
            cursor: pointer;
            color: #d1d5db;
            transition: color 0.2s;
            user-select: none;
        }
        
        .rating-star:hover,
        .rating-star.active {
            color: #fbbf24;
        }
        
        .review-form {
            background: #f8fafc;
            padding: 1.5rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            border: 1px solid var(--border);
        }
        
        .btn {
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.2s;
            font-size: 1rem;
        }
        
        .btn-primary {
            background: var(--primary);
            color: white;
        }
        
        .btn-primary:hover {
            background: var(--primary-dark);
        }
        
        .btn-outline {
            background: transparent;
            color: var(--primary);
            border: 1px solid var(--primary);
        }
        
        .btn-outline:hover {
            background: var(--primary);
            color: white;
        }
        
        .btn-sm {
            padding: 0.5rem 1rem;
            font-size: 0.875rem;
        }
        
        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 3rem 2rem;
            color: var(--secondary);
        }
        
        .empty-state .icon {
            width: 64px;
            height: 64px;
            margin: 0 auto 1rem;
            background: var(--light);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--secondary);
        }
        
        /* Alert Messages */
        .alert {
            padding: 1rem 1.5rem;
            border-radius: 10px;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        
        .alert-success {
            background: #d1fae5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }
        
        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }
        
        /* Review Styles */
        .review-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 1rem;
        }
        
        .review-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1rem;
        }
        
        .review-villa {
            font-weight: 600;
            color: var(--dark);
            font-size: 1.125rem;
        }
        
        .review-date {
            color: var(--secondary);
            font-size: 0.875rem;
        }
        
        .star-rating {
            display: flex;
            gap: 0.25rem;
            margin: 0.5rem 0;
        }
        
        .star {
            color: #fbbf24;
        }
        
        .star-empty {
            color: #d1d5db;
        }
        
        .review-text {
            color: var(--dark);
            line-height: 1.6;
            margin-bottom: 1rem;
        }
        
        /* Responsive */
        @media (max-width: 1024px) {
            .dashboard-container {
                grid-template-columns: 1fr;
            }
            
            .sidebar {
                position: static;
                width: 100%;
                height: auto;
            }
            
            .main-content {
                grid-column: 1;
            }
        }
        
        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .bookings-table {
                display: block;
                overflow-x: auto;
            }
            
            .header {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }
        }
        
        /* Section display control */
        .dashboard-section {
            display: none;
        }
        
        .dashboard-section.active {
            display: block;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <a href="index.php" class="brand">
                <div class="brand-logo">VM</div>
                <span>Villa Marevia</span>
            </a>
            
            <div class="nav-section">
                <h3 class="nav-title">Main Menu</h3>
                <ul class="nav-links">
                    <li><a href="#overview" class="nav-link active" data-section="overview">
                        <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                        Overview
                    </a></li>
                    <li><a href="#bookings" class="nav-link" data-section="bookings">
                        <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        My Bookings
                    </a></li>
                    <li><a href="#reviews" class="nav-link" data-section="reviews">
                        <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                        </svg>
                        My Reviews
                    </a></li>
                    <li><a href="#profile" class="nav-link" data-section="profile">
                        <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        Profile Settings
                    </a></li>
                </ul>
            </div>
            
            <div class="nav-section">
                <h3 class="nav-title">Account</h3>
                <ul class="nav-links">
                    <li><a href="index.php" class="nav-link">
                        <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                        Back to Home
                    </a></li>
                    <li><a href="logout.php" class="nav-link">
                        <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        Logout
                    </a></li>
                </ul>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Header -->
            <div class="header">
                <div class="welcome">
                    <h1>Welcome back, <?php echo htmlspecialchars($user_name); ?>! 👋</h1>
                    <p>Here's what's happening with your bookings today.</p>
                </div>
                <div class="user-menu">
                    <div class="user-avatar">
                        <?php echo strtoupper(substr($user_name, 0, 1)); ?>
                    </div>
                </div>
            </div>

            <!-- Alert Messages -->
            <?php if (isset($success_message)): ?>
                <div class="alert alert-success">
                    <svg width="20" height="20" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    <?php echo $success_message; ?>
                </div>
            <?php endif; ?>
            
            <?php if (isset($error_message)): ?>
                <div class="alert alert-error">
                    <svg width="20" height="20" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                    </svg>
                    <?php echo $error_message; ?>
                </div>
            <?php endif; ?>

            <!-- Overview Section -->
            <section class="section dashboard-section active" id="overview-section">
                <div class="section-header">
                    <h2 class="section-title">Dashboard Overview</h2>
                </div>
                
                <!-- Stats Grid -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-header">
                            <div class="stat-icon">
                                <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <div>
                                <div class="stat-title">Total Bookings</div>
                                <div class="stat-value"><?php echo count($bookings); ?></div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-header">
                            <div class="stat-icon">
                                <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div>
                                <div class="stat-title">Upcoming Trips</div>
                                <div class="stat-value"><?php echo count($upcoming_bookings); ?></div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-header">
                            <div class="stat-icon">
                                <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/>
                                </svg>
                            </div>
                            <div>
                                <div class="stat-title">Pending Reviews</div>
                                <div class="stat-value"><?php echo count($reviewable_bookings); ?></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="section">
                    <div class="section-header">
                        <h2 class="section-title">Quick Actions</h2>
                    </div>
                    <div class="section-body">
                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
                            <a href="javascript:void(0)" class="btn btn-outline" onclick="showSection('bookings')">
                                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                View Bookings
                            </a>
                            <a href="javascript:void(0)" class="btn btn-outline" onclick="showSection('reviews')">
                                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                                </svg>
                               My Reviews
                            </a>
                            <a href="package.php" class="btn btn-primary">
                                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                </svg>
                                Book New Villa
                            </a>
                        </div>
                    </div>
                </div>
            </section>

            <!-- My Bookings Section -->
            <section class="section dashboard-section" id="bookings-section">
                <div class="section-header">
                    <h2 class="section-title">My Bookings</h2>
                    <div class="section-actions">
                        <a href="package.php" class="btn btn-primary">
                            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                            </svg>
                            New Booking
                        </a>
                    </div>
                </div>
                
                <div class="section-body">
                    <?php if (count($bookings) > 0): ?>
                        <h3 style="margin-bottom: 1rem; color: var(--dark);">Upcoming Bookings</h3>
                        <?php if (count($upcoming_bookings) > 0): ?>
                            <table class="bookings-table">
                                <thead>
                                    <tr>
                                        <th>Villa</th>
                                        <th>Check-in</th>
                                        <th>Check-out</th>
                                        <th>Guests</th>
                                        <th>Total</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($upcoming_bookings as $booking): ?>
                                    <tr>
                                        <td>
                                            <strong><?php echo htmlspecialchars($booking['villa_name']); ?></strong>
                                        </td>
                                        <td><?php echo date('M j, Y', strtotime($booking['check_in'])); ?></td>
                                        <td><?php echo date('M j, Y', strtotime($booking['check_out'])); ?></td>
                                        <td><?php echo $booking['guests']; ?> guests</td>
                                        <td>LKR <?php echo number_format($booking['total_amount'], 2); ?></td>
                                        <td>
                                            <span class="booking-status status-confirmed">Confirmed</span>
                                        </td>
                                        <td>
                                            <button class="btn btn-outline btn-sm">View Details</button>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <div class="empty-state">
                                <p>No upcoming bookings found.</p>
                            </div>
                        <?php endif; ?>

                        <h3 style="margin: 2rem 0 1rem 0; color: var(--dark);">Past Bookings</h3>
                        <?php if (count($past_bookings) > 0): ?>
                            <table class="bookings-table">
                                <thead>
                                    <tr>
                                        <th>Villa</th>
                                        <th>Check-in</th>
                                        <th>Check-out</th>
                                        <th>Guests</th>
                                        <th>Total</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($past_bookings as $booking): ?>
                                    <tr>
                                        <td>
                                            <strong><?php echo htmlspecialchars($booking['villa_name']); ?></strong>
                                        </td>
                                        <td><?php echo date('M j, Y', strtotime($booking['check_in'])); ?></td>
                                        <td><?php echo date('M j, Y', strtotime($booking['check_out'])); ?></td>
                                        <td><?php echo $booking['guests']; ?> guests</td>
                                        <td>LKR <?php echo number_format($booking['total_amount'], 2); ?></td>
                                        <td>
                                            <span class="booking-status status-completed">Completed</span>
                                        </td>
                                        <td>
                                            <?php if ($booking['can_review'] ?? false): ?>
                                                <button class="btn btn-primary btn-sm" onclick="showSection('reviews')">Write Review</button>
                                            <?php else: ?>
                                                <button class="btn btn-outline btn-sm">View Details</button>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <div class="empty-state">
                                <p>No past bookings found.</p>
                            </div>
                        <?php endif; ?>
                    <?php else: ?>
                        <div class="empty-state">
                            <div class="icon">
                                <svg width="32" height="32" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <h3>No bookings yet</h3>
                            <p>You haven't made any bookings yet. Start planning your next getaway!</p>
                            <a href="package.php" class="btn btn-primary" style="margin-top: 1rem;">Book Now</a>
                        </div>
                    <?php endif; ?>
                </div>
            </section>


                    <!-- Submitted Reviews -->
                    <h3 style="margin: 2rem 0 1rem 0; color: var(--dark);">My Reviews</h3>
                    <?php if (count($demo_reviews) > 0): ?>
                        <?php foreach ($demo_reviews as $review): ?>
                            <div class="review-card">
                                <div class="review-header">
                                    <div>
                                        <div class="review-villa"><?php echo htmlspecialchars($review['villa_name']); ?></div>
                                        <div class="review-date">Reviewed on <?php echo date('F j, Y', strtotime($review['review_date'])); ?></div>
                                    </div>
                                    <div class="star-rating">
                                        <?php for ($i = 1; $i <= 5; $i++): ?>
                                            <span class="<?php echo $i <= $review['rating'] ? 'star' : 'star-empty'; ?>">★</span>
                                        <?php endfor; ?>
                                    </div>
                                </div>
                                
                                <div class="review-text">
                                    <?php echo htmlspecialchars($review['review_text']); ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="empty-state">
                            <div class="icon">
                                <svg width="32" height="32" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                                </svg>
                            </div>
                            <h3>No reviews yet</h3>
                            <p>You haven't written any reviews yet. Reviews help other travelers make better decisions.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </section>

            <!-- Profile Settings Section -->
            <section class="section dashboard-section" id="profile-section">
                <div class="section-header">
                    <h2 class="section-title">Profile Settings</h2>
                </div>
                
                <div class="section-body">
                    <form method="POST" action="">
                        <div class="form-group">
                            <label class="form-label" for="name">Full Name</label>
                            <input type="text" class="form-input" id="name" name="name" 
                                   value="<?php echo htmlspecialchars($user_name); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label" for="email">Email Address</label>
                            <input type="email" class="form-input" id="email" 
                                   value="<?php echo htmlspecialchars($user_email); ?>" disabled>
                            <small style="color: var(--secondary); margin-top: 0.5rem; display: block;">
                                Email cannot be changed. Contact support if you need to update your email.
                            </small>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label" for="phone">Phone Number</label>
                            <input type="tel" class="form-input" id="phone" name="phone" 
                                   value="<?php echo htmlspecialchars($_SESSION['user_phone'] ?? ''); ?>" 
                                   placeholder="Enter your phone number">
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label" for="role">Account Type</label>
                            <input type="text" class="form-input" id="role" 
                                   value="<?php echo ucfirst($user_role); ?> Account" disabled>
                        </div>
                        
                        <button type="submit" name="update_profile" class="btn btn-primary">
                            Update Profile
                        </button>
                    </form>
                </div>
            </section>
        </main>
    </div>

    <script>
        // Simple tab navigation
        function showSection(sectionId) {
            console.log('Showing section:', sectionId);
            
            // Hide all sections
            document.querySelectorAll('.dashboard-section').forEach(section => {
                section.classList.remove('active');
            });
            
            // Show selected section
            const targetSection = document.getElementById(sectionId + '-section');
            if (targetSection) {
                targetSection.classList.add('active');
            }
            
            // Update active nav link
            document.querySelectorAll('.nav-link').forEach(link => {
                link.classList.remove('active');
                if (link.getAttribute('data-section') === sectionId) {
                    link.classList.add('active');
                }
            });
        }
        
        // Add click event to nav links
        document.addEventListener('DOMContentLoaded', function() {
            const navLinks = document.querySelectorAll('.nav-link[data-section]');
            
            navLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    const sectionId = this.getAttribute('data-section');
                    showSection(sectionId);
                });
            });
            
            // Show overview by default
            showSection('overview');
            
            // Initialize star rating functionality
            initializeStarRating();
        });

        // Star rating functionality - IMPROVED VERSION
        function initializeStarRating() {
            const allStars = document.querySelectorAll('.rating-star');
            
            allStars.forEach(star => {
                // Hover effect
                star.addEventListener('mouseenter', function() {
                    const rating = parseInt(this.getAttribute('data-rating'));
                    const bookingId = this.getAttribute('data-booking');
                    const stars = document.querySelectorAll(`.rating-star[data-booking="${bookingId}"]`);
                    
                    stars.forEach((s, index) => {
                        if (index < rating) {
                            s.classList.add('active');
                        } else {
                            s.classList.remove('active');
                        }
                    });
                });
                
                // Click to set rating
                star.addEventListener('click', function() {
                    const rating = parseInt(this.getAttribute('data-rating'));
                    const bookingId = this.getAttribute('data-booking');
                    const hiddenInput = document.getElementById('rating_' + bookingId);
                    const stars = document.querySelectorAll(`.rating-star[data-booking="${bookingId}"]`);
                    
                    // Set the value
                    if (hiddenInput) {
                        hiddenInput.value = rating;
                    }
                    
                    // Update visual state permanently
                    stars.forEach((s, index) => {
                        if (index < rating) {
                            s.style.color = '#fbbf24';
                        } else {
                            s.style.color = '#d1d5db';
                        }
                    });
                    
                    console.log('Rating set to:', rating);
                });
            });
            
            // Reset stars on mouse leave from container
            const ratingContainers = document.querySelectorAll('.rating-input');
            ratingContainers.forEach(container => {
                container.addEventListener('mouseleave', function() {
                    const stars = this.querySelectorAll('.rating-star');
                    const bookingId = stars[0]?.getAttribute('data-booking');
                    const hiddenInput = document.getElementById('rating_' + bookingId);
                    const currentRating = hiddenInput ? parseInt(hiddenInput.value) || 0 : 0;
                    
                    stars.forEach((s, index) => {
                        s.classList.remove('active');
                        if (index < currentRating) {
                            s.style.color = '#fbbf24';
                        } else {
                            s.style.color = '#d1d5db';
                        }
                    });
                });
            });
        }
    </script>
</body>
</html>