<?php
require_once 'config.php';
requireUser(); // Require user to be logged in

// Get booking reference from URL
$booking_reference = sanitize($_GET['reference'] ?? '');

if (empty($booking_reference)) {
    $_SESSION['error_message'] = 'Invalid booking reference';
    redirect('index.php');
    exit;
}

// Fetch booking details from database
try {
    $stmt = $pdo->prepare("
        SELECT b.*, u.full_name, u.email 
        FROM bookings b 
        JOIN users u ON b.user_id = u.id 
        WHERE b.booking_reference = ? AND b.user_id = ?
    ");
    $stmt->execute([$booking_reference, $_SESSION['user_id']]);
    $booking = $stmt->fetch();
    
    if (!$booking) {
        $_SESSION['error_message'] = 'Booking not found';
        redirect('index.php');
        exit;
    }
    
    // Fetch experiences
    $exp_stmt = $pdo->prepare("SELECT * FROM booking_experiences WHERE booking_id = ?");
    $exp_stmt->execute([$booking['id']]);
    $experiences = $exp_stmt->fetchAll();
    
    // Fetch vehicles
    $veh_stmt = $pdo->prepare("SELECT * FROM booking_vehicles WHERE booking_id = ?");
    $veh_stmt->execute([$booking['id']]);
    $vehicles = $veh_stmt->fetchAll();
    
    // Fetch guides
    $guide_stmt = $pdo->prepare("SELECT * FROM booking_guides WHERE booking_id = ?");
    $guide_stmt->execute([$booking['id']]);
    $guides = $guide_stmt->fetchAll();
    
} catch (Exception $e) {
    error_log("Booking confirmation error: " . $e->getMessage());
    $_SESSION['error_message'] = 'Error loading booking details';
    redirect('index.php');
    exit;
}

// Calculate nights
$check_in = new DateTime($booking['check_in']);
$check_out = new DateTime($booking['check_out']);
$nights = $check_in->diff($check_out)->days;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Confirmed - <?= SITE_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8fafc; }
        .confirmation-container { max-width: 800px; margin: 40px auto; padding: 20px; }
        .success-header { background: linear-gradient(135deg, #10b981, #059669); color: white; padding: 40px; border-radius: 16px 16px 0 0; text-align: center; }
        .success-icon { font-size: 64px; margin-bottom: 16px; }
        .success-title { font-size: 2rem; font-weight: 800; margin-bottom: 8px; }
        .success-subtitle { font-size: 1.1rem; opacity: 0.95; }
        .confirmation-card { background: white; border-radius: 0 0 16px 16px; padding: 32px; box-shadow: 0 10px 40px rgba(0,0,0,.1); }
        .reference-box { background: #f0fdf4; border: 2px dashed #10b981; border-radius: 12px; padding: 20px; margin: 24px 0; text-align: center; }
        .reference-label { font-size: 0.9rem; color: #065f46; font-weight: 600; margin-bottom: 8px; }
        .reference-number { font-size: 2rem; font-weight: 800; color: #059669; letter-spacing: 2px; font-family: monospace; }
        .detail-section { margin: 24px 0; padding: 20px; background: #f8fafc; border-radius: 12px; }
        .detail-row { display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid #e5e7eb; }
        .detail-row:last-child { border-bottom: none; }
        .detail-label { font-weight: 600; color: #374151; }
        .detail-value { color: #6b7280; }
        .total-row { background: #ecfeff; padding: 16px; border-radius: 8px; margin-top: 16px; }
        .total-row .detail-label, .total-row .detail-value { font-size: 1.3rem; font-weight: 800; color: #0891b2; }
        .status-badge { display: inline-block; padding: 6px 12px; border-radius: 999px; font-size: 0.85rem; font-weight: 700; }
        .status-pending { background: #fef3c7; color: #92400e; }
        .status-confirmed { background: #d1fae5; color: #065f46; }
        .action-buttons { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-top: 24px; }
        .btn { padding: 12px 24px; border-radius: 10px; font-weight: 700; text-decoration: none; text-align: center; display: inline-block; transition: .3s; border: none; cursor: pointer; }
        .btn-primary { background: #0ea5e9; color: white; }
        .btn-primary:hover { background: #0284c7; }
        .btn-secondary { background: #f3f4f6; color: #374151; border: 1px solid #e5e7eb; }
        .btn-secondary:hover { background: #e5e7eb; }
        .info-box { background: #dbeafe; border-left: 4px solid #3b82f6; padding: 16px; border-radius: 8px; margin: 20px 0; }
        .info-box p { margin: 0; color: #1e40af; }
        h3 { color: #111827; font-size: 1.3rem; font-weight: 800; margin: 24px 0 12px; }
        .item-list { list-style: none; padding: 0; }
        .item-list li { padding: 8px 0; border-bottom: 1px solid #e5e7eb; display: flex; justify-content: space-between; }
        .item-list li:last-child { border-bottom: none; }
        @media print {
            .action-buttons, .navbar { display: none; }
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php"><?= SITE_NAME ?></a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="index.php">Home</a>
            </div>
        </div>
    </nav>

    <div class="confirmation-container">
        <div class="success-header">
            <div class="success-icon">✅</div>
            <div class="success-title">Booking Confirmed!</div>
            <div class="success-subtitle">Your reservation has been successfully processed</div>
        </div>
        
        <div class="confirmation-card">
            <div class="reference-box">
                <div class="reference-label">YOUR BOOKING REFERENCE</div>
                <div class="reference-number"><?= htmlspecialchars($booking['booking_reference']) ?></div>
                <p style="margin-top: 12px; color: #065f46; font-size: 0.9rem;">
                    Please save this reference number for your records
                </p>
            </div>

            <div class="info-box">
                <p>
                    📧 A confirmation email has been sent to <strong><?= htmlspecialchars($booking['email']) ?></strong>
                </p>
            </div>

            <h3>Booking Details</h3>
            <div class="detail-section">
                <div class="detail-row">
                    <span class="detail-label">Status</span>
                    <span class="status-badge status-<?= $booking['status'] ?>">
                        <?= ucfirst($booking['status']) ?>
                    </span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Guest Name</span>
                    <span class="detail-value"><?= htmlspecialchars($booking['full_name']) ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Email</span>
                    <span class="detail-value"><?= htmlspecialchars($booking['email']) ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Booking Date</span>
                    <span class="detail-value"><?= date('M j, Y g:i A', strtotime($booking['created_at'] ?? 'now')) ?></span>
                </div>
            </div>

            <h3>Reservation Details</h3>
            <div class="detail-section">
                <div class="detail-row">
                    <span class="detail-label">Villa</span>
                    <span class="detail-value"><?= htmlspecialchars($booking['villa_name']) ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Check-in</span>
                    <span class="detail-value"><?= date('l, F j, Y', strtotime($booking['check_in'])) ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Check-out</span>
                    <span class="detail-value"><?= date('l, F j, Y', strtotime($booking['check_out'])) ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Duration</span>
                    <span class="detail-value"><?= $nights ?> night<?= $nights > 1 ? 's' : '' ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Guests</span>
                    <span class="detail-value"><?= $booking['guests'] ?> guest<?= $booking['guests'] > 1 ? 's' : '' ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Meal Plan</span>
                    <span class="detail-value"><?= ucfirst(str_replace('_', ' ', $booking['meal_plan'])) ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Payment Method</span>
                    <span class="detail-value"><?= ucfirst($booking['payment_method']) ?></span>
                </div>
                <?php if (!empty($booking['special_requests'])): ?>
                <div class="detail-row">
                    <span class="detail-label">Special Requests</span>
                    <span class="detail-value"><?= htmlspecialchars($booking['special_requests']) ?></span>
                </div>
                <?php endif; ?>
            </div>

            <?php if (!empty($experiences)): ?>
            <h3>Experiences</h3>
            <ul class="item-list">
                <?php foreach ($experiences as $exp): ?>
                <li>
                    <span><?= htmlspecialchars($exp['experience_name']) ?></span>
                    <span><?= formatPrice($exp['price']) ?></span>
                </li>
                <?php endforeach; ?>
            </ul>
            <?php endif; ?>

            <?php if (!empty($vehicles)): ?>
            <h3>Vehicles</h3>
            <ul class="item-list">
                <?php foreach ($vehicles as $veh): ?>
                <li>
                    <span><?= htmlspecialchars($veh['vehicle_name']) ?></span>
                    <span><?= formatPrice($veh['rate']) ?></span>
                </li>
                <?php endforeach; ?>
            </ul>
            <?php endif; ?>

            <?php if (!empty($guides)): ?>
            <h3>Guides</h3>
            <ul class="item-list">
                <?php foreach ($guides as $guide): ?>
                <li>
                    <span><?= htmlspecialchars($guide['guide_name']) ?></span>
                    <span><?= formatPrice($guide['rate']) ?></span>
                </li>
                <?php endforeach; ?>
            </ul>
            <?php endif; ?>

            <h3>Payment Summary</h3>
            <div class="detail-section">
                <div class="detail-row">
                    <span class="detail-label">Subtotal</span>
                    <span class="detail-value"><?= formatPrice($booking['subtotal']) ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Tax (12%)</span>
                    <span class="detail-value"><?= formatPrice($booking['tax_amount']) ?></span>
                </div>
                <div class="total-row detail-row">
                    <span class="detail-label">Total Amount</span>
                    <span class="detail-value"><?= formatPrice($booking['total_amount']) ?></span>
                </div>
            </div>

            <div class="action-buttons">
                <button class="btn btn-primary" onclick="window.print()">🖨️ Print Confirmation</button>
                <a href="index.php" class="btn btn-secondary">← Back to Home</a>
            </div>

            <div class="info-box" style="margin-top: 24px;">
                <p>
                    <strong>What's Next?</strong><br>
                    Our team will contact you within 24 hours to confirm your booking and discuss any special arrangements.
                    If you have any questions, please contact us at <strong>info@villamarevia.com</strong>
                </p>
            </div>
        </div>
    </div>

    <script>
        // Clear any stored package data
        try {
            localStorage.removeItem('vm_package');
        } catch(e) {}
    </script>
</body>
</html>