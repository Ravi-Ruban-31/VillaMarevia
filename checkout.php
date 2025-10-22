<?php
require_once 'config.php';

// Check if package data was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['package_data'])) {
    $packageData = json_decode($_POST['package_data'], true);
    
    if ($packageData) {
        // Calculate meal price based on meal plan
        $mealRates = [
            'none' => 0,
            'breakfast' => 2500,
            'halfboard' => 5000,
            'fullboard' => 7500
        ];
        
        $mealPlan = $packageData['mealPlan'] ?? 'none';
        $mealRate = $mealRates[$mealPlan] ?? 0;
        
        // Get villa_id from database based on villa name
        $villa_id = 1; // Default
        if (!empty($packageData['villa']['name'])) {
            try {
                $villa_stmt = $pdo->prepare("SELECT id FROM villas WHERE name = ? LIMIT 1");
                $villa_stmt->execute([$packageData['villa']['name']]);
                $villa_row = $villa_stmt->fetch();
                if ($villa_row) {
                    $villa_id = $villa_row['id'];
                }
            } catch (Exception $e) {
                error_log("Error fetching villa_id: " . $e->getMessage());
            }
        }
        
        // Store in session
        $_SESSION['booking_package'] = [
            'check_in' => $packageData['checkin'] ?? '',
            'check_out' => $packageData['checkout'] ?? '',
            'guests' => (int)($packageData['guests'] ?? 2),
            'offer' => $packageData['offer'] ?? '',
            'villa_id' => $villa_id,
            'villa_name' => $packageData['villa']['name'] ?? '',
            'villa_price' => (float)($packageData['villa']['nightly'] ?? 0),
            'meal_plan' => $mealPlan,
            'meal_price' => $mealRate,
            'experiences' => $packageData['experiences'] ?? [],
            'vehicles' => $packageData['vehicles'] ?? [],
            'guides' => $packageData['guides'] ?? []
        ];
        
        // If not logged in, redirect to login
        if (!isLoggedIn()) {
            $_SESSION['temp_booking_package'] = $_SESSION['booking_package'];
            $_SESSION['pending_package_redirect'] = 'checkout.php';
            redirect('login.php?redirect=checkout');
            exit;
        }
    }
}

// Require user to be logged in
requireUser();

// Get package data from session
$package_data = $_SESSION['booking_package'] ?? null;

if (!$package_data) {
    $_SESSION['error_message'] = 'No package data found. Please build your package first.';
    redirect('package.php');
    exit;
}

// Ensure villa_id exists (set default if missing)
if (!isset($package_data['villa_id']) || empty($package_data['villa_id'])) {
    $package_data['villa_id'] = 1; // Default villa_id
    
    // Try to fetch from database if villa name exists
    if (!empty($package_data['villa_name'])) {
        try {
            $villa_stmt = $pdo->prepare("SELECT id FROM villas WHERE name = ? LIMIT 1");
            $villa_stmt->execute([$package_data['villa_name']]);
            $villa_row = $villa_stmt->fetch();
            if ($villa_row) {
                $package_data['villa_id'] = $villa_row['id'];
                $_SESSION['booking_package']['villa_id'] = $villa_row['id']; // Update session
            }
        } catch (Exception $e) {
            error_log("Error fetching villa_id in checkout: " . $e->getMessage());
        }
    }
}

// Ensure meal_price exists (for backwards compatibility)
if (!isset($package_data['meal_price'])) {
    $mealRates = [
        'none' => 0,
        'breakfast' => 2500,
        'halfboard' => 5000,
        'fullboard' => 7500
    ];
    $mealPlan = $package_data['meal_plan'] ?? 'none';
    $package_data['meal_price'] = $mealRates[$mealPlan] ?? 0;
}

// Calculate totals
$nights = (new DateTime($package_data['check_in']))->diff(new DateTime($package_data['check_out']))->days;
$villa_total = ($package_data['villa_price'] ?? 0) * $nights;
$meal_total = ($package_data['meal_price'] ?? 0) * ($package_data['guests'] ?? 2) * $nights;

$experiences_total = 0;
if (!empty($package_data['experiences'])) {
    foreach ($package_data['experiences'] as $experience) {
        $experiences_total += $experience['price'] ?? 0;
    }
}

$vehicles_total = 0;
if (!empty($package_data['vehicles'])) {
    foreach ($package_data['vehicles'] as $vehicle) {
        $vehicles_total += $vehicle['rate'] ?? 0;
    }
}

$guides_total = 0;
if (!empty($package_data['guides'])) {
    foreach ($package_data['guides'] as $guide) {
        $guides_total += $guide['rate'] ?? 0;
    }
}

$subtotal = $villa_total + $meal_total + $experiences_total + $vehicles_total + $guides_total;
$tax = $subtotal * 0.12;
$grand_total = $subtotal + $tax;

// Handle final booking submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['payment_method'])) {
    try {
        error_log("=== BOOKING SUBMISSION STARTED ===");
        
        $pdo->beginTransaction();
        
        // Generate booking reference
        $booking_reference = generateBookingReference();
        error_log("Generated booking reference: " . $booking_reference);
        
        // Ensure we have a valid villa_id
        $villa_id = $package_data['villa_id'] ?? 1;
        
        // Insert main booking
        $stmt = $pdo->prepare("
            INSERT INTO bookings 
            (user_id, booking_reference, check_in, check_out, guests, villa_id, villa_name, 
             villa_price, meal_plan, meal_price, experiences_total, vehicles_total, 
             guides_total, subtotal, tax_amount, total_amount, payment_method, special_requests, status) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')
        ");
        
        $booking_data = [
            $_SESSION['user_id'],
            $booking_reference,
            $package_data['check_in'],
            $package_data['check_out'],
            $package_data['guests'] ?? 2,
            $villa_id,
            $package_data['villa_name'] ?? 'Unknown Villa',
            $package_data['villa_price'] ?? 0,
            $package_data['meal_plan'] ?? 'none',
            $package_data['meal_price'] ?? 0,
            $experiences_total,
            $vehicles_total,
            $guides_total,
            $subtotal,
            $tax,
            $grand_total,
            sanitize($_POST['payment_method']),
            sanitize($_POST['special_requests'] ?? '')
        ];
        
        error_log("Booking data: " . print_r($booking_data, true));
        
        $result = $stmt->execute($booking_data);
        
        if (!$result) {
            throw new Exception("Failed to insert booking");
        }
        
        $booking_id = $pdo->lastInsertId();
        error_log("Booking created with ID: " . $booking_id);
        
        // Insert experiences
        if (!empty($package_data['experiences'])) {
            $exp_stmt = $pdo->prepare("INSERT INTO booking_experiences (booking_id, experience_name, price) VALUES (?, ?, ?)");
            foreach ($package_data['experiences'] as $experience) {
                $exp_stmt->execute([
                    $booking_id, 
                    $experience['name'] ?? 'Unknown Experience', 
                    $experience['price'] ?? 0
                ]);
            }
            error_log("Inserted " . count($package_data['experiences']) . " experiences");
        }
        
        // Insert vehicles
        if (!empty($package_data['vehicles'])) {
            $veh_stmt = $pdo->prepare("INSERT INTO booking_vehicles (booking_id, vehicle_name, rate) VALUES (?, ?, ?)");
            foreach ($package_data['vehicles'] as $vehicle) {
                $veh_stmt->execute([
                    $booking_id, 
                    $vehicle['name'] ?? 'Unknown Vehicle', 
                    $vehicle['rate'] ?? 0
                ]);
            }
            error_log("Inserted " . count($package_data['vehicles']) . " vehicles");
        }
        
        // Insert guides
        if (!empty($package_data['guides'])) {
            $guide_stmt = $pdo->prepare("INSERT INTO booking_guides (booking_id, guide_name, rate) VALUES (?, ?, ?)");
            foreach ($package_data['guides'] as $guide) {
                $guide_stmt->execute([
                    $booking_id, 
                    $guide['name'] ?? 'Unknown Guide', 
                    $guide['rate'] ?? 0
                ]);
            }
            error_log("Inserted " . count($package_data['guides']) . " guides");
        }
        
        $pdo->commit();
        error_log("Transaction committed successfully");
        
        // Send email notifications
        try {
            require_once 'email_functions.php';
            $email_results = sendAllBookingNotifications($booking_id);
            
            // Log email results
            error_log("Email notifications sent - Customer: " . ($email_results['customer'] ? 'Yes' : 'No') . 
                      ", Admin: " . ($email_results['admin'] ? 'Yes' : 'No') . 
                      ", Guides: " . ($email_results['guides'] ? 'Yes' : 'No'));
        } catch (Exception $e) {
            // Don't fail booking if email fails
            error_log("Email sending failed: " . $e->getMessage());
        }
        
        // Clear package data
        unset($_SESSION['booking_package']);
        error_log("Package data cleared from session");
        
        // Clear any output and redirect
ob_end_clean(); // Clear output buffer
header("Location: booking_confirmation.php?reference=" . $booking_reference);
exit;
        
    } catch (Exception $e) {
        $pdo->rollBack();
        error_log("Booking error: " . $e->getMessage());
        error_log("Stack trace: " . $e->getTraceAsString());
        $error = "Booking failed: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - <?= SITE_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .checkout-container { max-width: 800px; margin: 0 auto; padding: 20px; }
        .summary-card { background: #f8fafc; border-radius: 12px; padding: 20px; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php"><?= SITE_NAME ?></a>
        </div>
    </nav>

    <div class="checkout-container">
        <h1 class="mb-4">Checkout</h1>
        
        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <div class="row">
            <div class="col-md-8">
                <form method="POST">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">Special Requests</h5>
                        </div>
                        <div class="card-body">
                            <textarea name="special_requests" class="form-control" rows="4" placeholder="Any special requests or requirements..."></textarea>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">Payment Method</h5>
                        </div>
                        <div class="card-body">
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="radio" name="payment_method" value="card" id="card" checked>
                                <label class="form-check-label" for="card">
                                    Credit/Debit Card
                                </label>
                            </div>
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="radio" name="payment_method" value="bank" id="bank">
                                <label class="form-check-label" for="bank">
                                    Bank Transfer
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="payment_method" value="cash" id="cash">
                                <label class="form-check-label" for="cash">
                                    Pay at Property
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary btn-lg w-100">Complete Booking</button>
                        <a href="package.php" class="btn btn-outline-secondary w-100 mt-2">Back to Package</a>
                    </div>
                </form>
            </div>

            <div class="col-md-4">
                <div class="summary-card">
                    <h5 class="mb-3">Booking Summary</h5>
                    <div class="mb-2">
                        <strong>Dates:</strong><br>
                        <?= date('M j, Y', strtotime($package_data['check_in'])) ?> - <?= date('M j, Y', strtotime($package_data['check_out'])) ?><br>
                        <small class="text-muted"><?= $nights ?> nights</small>
                    </div>
                    <div class="mb-2">
                        <strong>Guests:</strong> <?= $package_data['guests'] ?>
                    </div>
                    <div class="mb-2">
                        <strong>Villa:</strong> <?= $package_data['villa_name'] ?>
                    </div>
                    
                    <hr>
                    
                    <div class="d-flex justify-content-between">
                        <span>Villa:</span>
                        <span><?= formatPrice($villa_total) ?></span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Meals:</span>
                        <span><?= formatPrice($meal_total) ?></span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Experiences:</span>
                        <span><?= formatPrice($experiences_total) ?></span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Vehicles:</span>
                        <span><?= formatPrice($vehicles_total) ?></span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Guides:</span>
                        <span><?= formatPrice($guides_total) ?></span>
                    </div>
                    
                    <hr>
                    
                    <div class="d-flex justify-content-between">
                        <strong>Subtotal:</strong>
                        <strong><?= formatPrice($subtotal) ?></strong>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Tax (12%):</span>
                        <span><?= formatPrice($tax) ?></span>
                    </div>
                    <div class="d-flex justify-content-between mt-2">
                        <strong>Total:</strong>
                        <strong class="text-primary"><?= formatPrice($grand_total) ?></strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>