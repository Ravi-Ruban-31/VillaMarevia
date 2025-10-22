<?php
require_once 'config.php';

// Log every request to this file
error_log("=== save_package.php was called ===");
error_log("Request method: " . $_SERVER['REQUEST_METHOD']);
error_log("Request URI: " . $_SERVER['REQUEST_URI']);

// This endpoint saves package data from localStorage to PHP session
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');
    
    try {
        $json = file_get_contents('php://input');
        $packageData = json_decode($json, true);
        
        if (!$packageData) {
            echo json_encode(['success' => false, 'error' => 'Invalid package data']);
            exit;
        }
        
        // Store in session
        $_SESSION['booking_package'] = [
            'check_in' => $packageData['checkin'] ?? '',
            'check_out' => $packageData['checkout'] ?? '',
            'guests' => (int)($packageData['guests'] ?? 2),
            'offer' => $packageData['offer'] ?? '',
            'villa_id' => 1, // You'll need to map villa name to ID
            'villa_name' => $packageData['villa']['name'] ?? '',
            'villa_price' => (float)($packageData['villa']['nightly'] ?? 0),
            'meal_plan' => $packageData['mealPlan'] ?? 'none',
            'meal_price' => 0, // Will be calculated in checkout
            'experiences' => $packageData['experiences'] ?? [],
            'vehicles' => $packageData['vehicles'] ?? [],
            'guides' => $packageData['guides'] ?? []
        ];
        
        echo json_encode(['success' => true]);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
} else {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Method not allowed']);
}
?>