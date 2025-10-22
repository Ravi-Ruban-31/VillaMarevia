<?php
require_once 'smtp_config.php';
// config.php
session_start();

// Database configuration
if (!defined('DB_HOST')) define('DB_HOST', 'localhost');
if (!defined('DB_NAME')) define('DB_NAME', 'villa_marevia');
if (!defined('DB_USER')) define('DB_USER', 'root'); 
if (!defined('DB_PASS')) define('DB_PASS', '');

// Application settings
if (!defined('SITE_NAME')) define('SITE_NAME', 'Villa Marevia');
if (!defined('CURRENCY_SYMBOL')) define('CURRENCY_SYMBOL', 'LKR');


// Site URL - CHANGE THIS TO YOUR ACTUAL WEBSITE URL
if (!defined('SITE_URL')) {
    // Auto-detect site URL for local development
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
    $host = $_SERVER['HTTP_HOST'];
    $script = str_replace(basename($_SERVER['SCRIPT_NAME']), '', $_SERVER['SCRIPT_NAME']);
    define('SITE_URL', $protocol . $host . $script);
}

// Admin email - CHANGE THIS TO YOUR ACTUAL ADMIN EMAIL
if (!defined('ADMIN_EMAIL')) define('ADMIN_EMAIL', 'admin@villamarevia.com');


// Database connection
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Authentication Helper Functions
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

function isAdmin() {
    return isLoggedIn() && isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function isGuide() {
    return isLoggedIn() && isset($_SESSION['role']) && $_SESSION['role'] === 'guide';
}

function isUser() {
    return isLoggedIn() && isset($_SESSION['role']) && $_SESSION['role'] === 'user';
}

function getCurrentUser() {
    if (!isLoggedIn()) {
        return null;
    }
    
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetch();
}

// Authentication requirement functions
function requireAdmin() {
    if (!isAdmin()) {
        header('Location: login.php?error=admin_access_required');
        exit;
    }
}

function requireGuide() {
    if (!isGuide()) {
        header('Location: login.php?error=guide_access_required');
        exit;
    }
}

function requireUser() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}

// Security functions
function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

function generateCSRFToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// Redirect function
function redirect($url, $message = null) {
    if ($message) {
        $_SESSION['flash_message'] = $message;
        $_SESSION['flash_type'] = 'success';
    }
    
    if (!headers_sent()) {
        header("Location: " . $url);
        exit;
    } else {
        echo "<script>window.location.href='$url';</script>";
        exit;
    }
}

// Flash message functions
function setFlashMessage($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlashMessage() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

// Format price function
function formatPrice($amount) {
    return CURRENCY_SYMBOL . ' ' . number_format($amount, 2);
}

// Generate unique booking reference
function generateBookingReference() {
    return 'VM' . date('Ymd') . str_pad(mt_rand(1, 9999), 4, '0', STR_PAD_LEFT);
}

// Get status badge class
function getStatusBadgeClass($status) {
    return match($status) {
        'confirmed', 'approved', 'paid', 'available' => 'badge-success',
        'pending' => 'badge-warning',
        'cancelled', 'rejected', 'failed', 'unavailable' => 'badge-danger',
        'completed' => 'badge-info',
        default => 'badge-warning'
    };
}

// Calculate booking total
function calculateBookingTotal($villa_price, $nights, $guests = 1) {
    return $villa_price * $nights * $guests;
}

// Validate date range
function validateDateRange($check_in, $check_out) {
    $check_in = new DateTime($check_in);
    $check_out = new DateTime($check_out);
    $today = new DateTime();
    
    if ($check_in < $today) {
        return "Check-in date cannot be in the past";
    }
    if ($check_out <= $check_in) {
        return "Check-out date must be after check-in date";
    }
    return true;
}

// Debug function
function debugSession() {
    echo "<pre>Session Data: ";
    print_r($_SESSION);
    echo "</pre>";
}

// ... existing config code ...

/**
 * Send booking confirmation emails
 */
function sendBookingEmails($booking, $experiences = [], $vehicles = [], $guides = []) {
    $admin_email = ADMIN_EMAIL ?? 'admin@villamarevia.com';
    $site_name = SITE_NAME ?? 'Villa Marevia';
    
    // Customer email
    sendEmailToCustomer($booking, $experiences, $vehicles, $guides, $site_name);
    
    // Admin email
    sendEmailToAdmin($booking, $experiences, $vehicles, $guides, $site_name, $admin_email);
    
    // Guide emails (if guides are booked)
    if (!empty($guides)) {
        sendEmailToGuides($booking, $guides, $site_name);
    }
}

function sendEmailToCustomer($booking, $experiences, $vehicles, $guides, $site_name) {
    $to = $booking['email'];
    $subject = "Booking Confirmation - {$site_name}";
    
    $message = "
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .header { background: #10b981; color: white; padding: 20px; text-align: center; }
            .content { padding: 20px; }
            .booking-details { background: #f8fafc; padding: 15px; border-radius: 8px; margin: 15px 0; }
            .total { background: #ecfeff; padding: 15px; border-radius: 8px; font-weight: bold; }
        </style>
    </head>
    <body>
        <div class='header'>
            <h1>✅ Booking Confirmed!</h1>
            <p>Thank you for choosing {$site_name}</p>
        </div>
        
        <div class='content'>
            <h2>Booking Reference: {$booking['booking_reference']}</h2>
            
            <div class='booking-details'>
                <h3>Guest Information</h3>
                <p><strong>Name:</strong> {$booking['full_name']}</p>
                <p><strong>Email:</strong> {$booking['email']}</p>
                
                <h3>Reservation Details</h3>
                <p><strong>Villa:</strong> {$booking['villa_name']}</p>
                <p><strong>Check-in:</strong> " . date('F j, Y', strtotime($booking['check_in'])) . "</p>
                <p><strong>Check-out:</strong> " . date('F j, Y', strtotime($booking['check_out'])) . "</p>
                <p><strong>Guests:</strong> {$booking['guests']}</p>
                <p><strong>Meal Plan:</strong> " . ucfirst($booking['meal_plan']) . "</p>
            </div>";
    
    if (!empty($experiences)) {
        $message .= "<h3>Experiences Booked:</h3><ul>";
        foreach ($experiences as $exp) {
            $message .= "<li>{$exp['experience_name']} - " . formatPrice($exp['price']) . "</li>";
        }
        $message .= "</ul>";
    }
    
    if (!empty($vehicles)) {
        $message .= "<h3>Vehicles Booked:</h3><ul>";
        foreach ($vehicles as $veh) {
            $message .= "<li>{$veh['vehicle_name']} - " . formatPrice($veh['rate']) . "</li>";
        }
        $message .= "</ul>";
    }
    
    if (!empty($guides)) {
        $message .= "<h3>Guides Booked:</h3><ul>";
        foreach ($guides as $guide) {
            $message .= "<li>{$guide['guide_name']} - " . formatPrice($guide['rate']) . "</li>";
        }
        $message .= "</ul>";
    }
    
    $message .= "
            <div class='total'>
                <p><strong>Total Amount: " . formatPrice($booking['total_amount']) . "</strong></p>
            </div>
            
            <p><strong>What's Next?</strong><br>
            Our team will contact you within 24 hours to confirm your booking details. 
            If you have any questions, please reply to this email.</p>
            
            <p>Best regards,<br>The {$site_name} Team</p>
        </div>
    </body>
    </html>";
    
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: {$site_name} <noreply@villamarevia.com>" . "\r\n";
    
    mail($to, $subject, $message, $headers);
}

function sendEmailToAdmin($booking, $experiences, $vehicles, $guides, $site_name, $admin_email) {
    $subject = "📋 New Booking - {$booking['booking_reference']}";
    
    $message = "
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; }
            .alert { background: #fef3c7; padding: 15px; border-radius: 8px; }
        </style>
    </head>
    <body>
        <h2>New Booking Received</h2>
        
        <div class='alert'>
            <strong>Booking Reference:</strong> {$booking['booking_reference']}<br>
            <strong>Guest:</strong> {$booking['full_name']} ({$booking['email']})<br>
            <strong>Amount:</strong> " . formatPrice($booking['total_amount']) . "
        </div>
        
        <h3>Booking Details:</h3>
        <p><strong>Villa:</strong> {$booking['villa_name']}</p>
        <p><strong>Dates:</strong> " . date('M j, Y', strtotime($booking['check_in'])) . " to " . date('M j, Y', strtotime($booking['check_out'])) . "</p>
        <p><strong>Guests:</strong> {$booking['guests']}</p>
        <p><strong>Payment Method:</strong> " . ucfirst($booking['payment_method']) . "</p>";
    
    if (!empty($guides)) {
        $message .= "<p><strong>Guides Booked:</strong> " . count($guides) . " guide(s)</p>";
    }
    
    if (!empty($booking['special_requests'])) {
        $message .= "<p><strong>Special Requests:</strong> {$booking['special_requests']}</p>";
    }
    
    $message .= "
        <p>Please process this booking in the admin panel.</p>
    </body>
    </html>";
    
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: {$site_name} <noreply@villamarevia.com>" . "\r\n";
    
    mail($admin_email, $subject, $message, $headers);
}

function sendEmailToGuides($booking, $guides, $site_name) {
    // Guide email mapping - you can expand this with real guide emails
    $guide_emails = [
        'Local Culture Guide' => 'guide-culture@villamarevia.com',
        'Adventure Guide' => 'guide-adventure@villamarevia.com',
        'Nature Guide' => 'guide-nature@villamarevia.com',
        'City Tour Guide' => 'guide-city@villamarevia.com'
    ];
    
    foreach ($guides as $guide) {
        $guide_email = $guide_emails[$guide['guide_name']] ?? 'guides@villamarevia.com';
        
        $subject = "🆕 New Booking Assignment - {$site_name}";
        
        $message = "
        <html>
        <body>
            <h2>New Booking Assignment</h2>
            <p>Hello <strong>{$guide['guide_name']}</strong>,</p>
            
            <p>You have been assigned to a new booking:</p>
            
            <div style='background: #f0f9ff; padding: 15px; border-radius: 8px;'>
                <strong>Guest:</strong> {$booking['full_name']}<br>
                <strong>Dates:</strong> " . date('M j, Y', strtotime($booking['check_in'])) . " to " . date('M j, Y', strtotime($booking['check_out'])) . "<br>
                <strong>Reference:</strong> {$booking['booking_reference']}<br>
                <strong>Your Rate:</strong> " . formatPrice($guide['rate']) . "
            </div>
            
            <p>Please check the booking details in the guide portal and confirm your availability.</p>
            
            <p>Best regards,<br>{$site_name} Team</p>
        </body>
        </html>";
        
        $headers = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
        $headers .= "From: {$site_name} <bookings@villamarevia.com>" . "\r\n";
        
        mail($guide_email, $subject, $message, $headers);
    }
}
?>