<?php
require_once 'config.php';
requireAdmin();

if (isset($_GET['id'])) {
    $booking_id = (int)$_GET['id'];
    
    $stmt = $pdo->prepare("
        SELECT b.*, 
               u.full_name as customer_name,
               u.email as customer_email,
               u.phone as customer_phone,
               v.name as villa_name,
               v.location as villa_location,
               g.name as guide_name,
               g.rate_per_day as guide_rate,
               veh.name as vehicle_name,
               veh.price_per_day as vehicle_rate
        FROM bookings b
        LEFT JOIN users u ON b.user_id = u.id
        LEFT JOIN villas v ON b.villa_id = v.id
        LEFT JOIN guides g ON b.guide_id = g.id
        LEFT JOIN vehicles veh ON b.vehicle_id = veh.id
        WHERE b.id = ?
    ");
    $stmt->execute([$booking_id]);
    $booking = $stmt->fetch();
    
    if ($booking) {
        echo "
        <div class='booking-details'>
            <h4>Booking #{$booking['id']}</h4>
            <div class='detail-section'>
                <h5>Customer Information</h5>
                <p><strong>Name:</strong> {$booking['customer_name']}</p>
                <p><strong>Email:</strong> {$booking['customer_email']}</p>
                <p><strong>Phone:</strong> {$booking['customer_phone']}</p>
            </div>
            <div class='detail-section'>
                <h5>Booking Details</h5>
                <p><strong>Villa:</strong> {$booking['villa_name']} ({$booking['villa_location']})</p>
                <p><strong>Check-in:</strong> " . date('M j, Y', strtotime($booking['check_in'])) . "</p>
                <p><strong>Check-out:</strong> " . date('M j, Y', strtotime($booking['check_out'])) . "</p>
                <p><strong>Guests:</strong> {$booking['guests']}</p>
            </div>
            <div class='detail-section'>
                <h5>Additional Services</h5>
                " . ($booking['guide_name'] ? "<p><strong>Guide:</strong> {$booking['guide_name']} (" . formatPrice($booking['guide_rate']) . ")</p>" : "") . "
                " . ($booking['vehicle_name'] ? "<p><strong>Vehicle:</strong> {$booking['vehicle_name']} (" . formatPrice($booking['vehicle_rate']) . ")</p>" : "") . "
            </div>
            <div class='detail-section'>
                <h5>Pricing</h5>
                <p><strong>Total Amount:</strong> " . formatPrice($booking['total_amount']) . "</p>
                <p><strong>Status:</strong> <span class='badge badge-{$booking['status']}'>" . ucfirst($booking['status']) . "</span></p>
            </div>
            " . ($booking['admin_notes'] ? "<div class='detail-section'><h5>Admin Notes</h5><p>{$booking['admin_notes']}</p></div>" : "") . "
            " . ($booking['customer_notes'] ? "<div class='detail-section'><h5>Customer Notes</h5><p>{$booking['customer_notes']}</p></div>" : "") . "
        </div>
        ";
    } else {
        echo "<p>Booking not found.</p>";
    }
}
?>