<?php
require_once 'config.php';
requireGuide();

// Get guide info
$stmt = $pdo->prepare("SELECT id, name FROM guides WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$guide = $stmt->fetch();

if (!$guide) {
    redirect('guide_dashboard.php', 'Guide profile not found', 'error');
}

// Get bookings from booking_guides table
try {
    $bookings_stmt = $pdo->prepare("
        SELECT 
            bg.id as booking_guide_id,
            bg.booking_id,
            bg.guide_name,
            bg.rate,
            bg.created_at as guide_assigned_date,
            b.*,
            u.full_name as customer_name, 
            u.email as customer_email, 
            u.phone as customer_phone,
            v.name as villa_name
        FROM booking_guides bg
        INNER JOIN bookings b ON bg.booking_id = b.id
        LEFT JOIN users u ON b.user_id = u.id 
        LEFT JOIN villas v ON b.villa_id = v.id
        WHERE bg.guide_name = ? 
        ORDER BY b.created_at DESC
    ");
    $bookings_stmt->execute([$guide['name']]);
    $bookings = $bookings_stmt->fetchAll();
    
} catch (PDOException $e) {
    error_log("Guide bookings error: " . $e->getMessage());
    $bookings = [];
}

$flash = getFlashMessage();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bookings - Guide Dashboard</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: system-ui, -apple-system, sans-serif; background: #f8fafc; }
        .guide-layout { display: grid; grid-template-columns: 250px 1fr; min-height: 100vh; }
        .sidebar { background: #1f2937; color: #fff; padding: 20px; }
        .sidebar h2 { margin-bottom: 30px; font-size: 1.3rem; }
        .sidebar nav a { display: block; padding: 12px 16px; color: #d1d5db; text-decoration: none; border-radius: 8px; margin-bottom: 4px; }
        .sidebar nav a:hover, .sidebar nav a.active { background: #374151; color: #fff; }
        .logout-btn { margin-top: 30px; padding: 10px; background: #dc2626; color: #fff; text-align: center; border-radius: 8px; text-decoration: none; display: block; }
        .logout-btn:hover { background: #b91c1c; }
        .main-content { padding: 30px; }
        .page-header { margin-bottom: 30px; }
        .page-header h1 { font-size: 1.8rem; color: #1f2937; margin-bottom: 8px; }
        .section { background: #fff; border: 1px solid #e5e7eb; border-radius: 12px; padding: 20px; margin-bottom: 30px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #e5e7eb; }
        th { background: #f9fafb; font-weight: 600; color: #374151; }
        tr:hover { background: #f9fafb; }
        .badge { padding: 4px 10px; border-radius: 999px; font-size: 0.75rem; font-weight: 500; }
        .badge-success { background: #d1fae5; color: #065f46; }
        .badge-warning { background: #fef3c7; color: #92400e; }
        .badge-danger { background: #fee2e2; color: #b91c1c; }
        .badge-info { background: #dbeafe; color: #1e40af; }
        .alert { padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; }
        .alert-success { background: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; }
        .alert-error { background: #fee2e2; color: #b91c1c; border: 1px solid #fca5a5; }
        .alert-info { background: #dbeafe; color: #1e40af; border: 1px solid #93c5fd; }
        .text-muted { color: #6b7280; font-size: 0.875rem; }
        .btn { padding: 8px 16px; border-radius: 6px; text-decoration: none; display: inline-block; cursor: pointer; border: none; font-size: 0.875rem; font-weight: 500; }
        .btn-primary { background: #0ea5e9; color: #fff; }
        .btn-primary:hover { background: #0284c7; }
        .btn-outline { background: #fff; color: #374151; border: 1px solid #d1d5db; }
        .btn-outline:hover { background: #f9fafb; }
        .small { font-size: 0.875rem; }
        .mt-2 { margin-top: 0.5rem; }
    </style>
</head>
<body>
    <div class="guide-layout">
        <aside class="sidebar">
            <h2>Guide Panel</h2>
            <nav>
                <a href="guide_dashboard.php">Dashboard</a>
                <a href="guide_bookings.php" class="active">My Bookings</a>
                <a href="guide_availability.php">Availability</a>
                <a href="guide_profile.php">My Profile</a>
                <a href="guide_earnings.php">Earnings</a>
            </nav>
            <a href="logout.php" class="logout-btn">Logout</a>
        </aside>
        
        <main class="main-content">
            <div class="page-header">
                <h1>My Bookings</h1>
                <p class="text-muted">View all bookings assigned to you</p>
            </div>
            
            <?php if ($flash): ?>
                <div class="alert alert-<?= $flash['type'] ?? 'success' ?>">
                    <?= htmlspecialchars($flash['message']) ?>
                </div>
            <?php endif; ?>
            
            <div class="section">
                <?php if (empty($bookings)): ?>
                    <div class="alert alert-info">
                        <p>No bookings assigned to you yet.</p>
                        <p class="text-muted small mt-2">Bookings will appear here when customers request your guiding services.</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th>Booking ID</th>
                                    <th>Customer</th>
                                    <th>Villa</th>
                                    <th>Dates</th>
                                    <th>Status</th>
                                    <th>Amount</th>
                                    <th>Guide Rate</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($bookings as $booking): ?>
                                <tr>
                                    <td>
                                        <strong>#<?= $booking['booking_id'] ?></strong>
                                        <?php if (!empty($booking['booking_reference'])): ?>
                                            <br><small class="text-muted">Ref: <?= htmlspecialchars($booking['booking_reference']) ?></small>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <strong><?= htmlspecialchars($booking['customer_name'] ?? 'N/A') ?></strong><br>
                                        <small class="text-muted"><?= htmlspecialchars($booking['customer_email'] ?? '') ?></small><br>
                                        <?php if (!empty($booking['customer_phone'])): ?>
                                            <small class="text-muted"><?= htmlspecialchars($booking['customer_phone']) ?></small>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= htmlspecialchars($booking['villa_name'] ?? 'N/A') ?></td>
                                    <td>
                                        <strong><?= date('M j, Y', strtotime($booking['check_in'])) ?></strong><br>
                                        to <strong><?= date('M j, Y', strtotime($booking['check_out'])) ?></strong><br>
                                        <small class="text-muted">
                                            <?php
                                            $nights = 1;
                                            if (isset($booking['check_in']) && isset($booking['check_out'])) {
                                                $check_in = new DateTime($booking['check_in']);
                                                $check_out = new DateTime($booking['check_out']);
                                                $nights = $check_out->diff($check_in)->days;
                                            }
                                            echo $nights . ' night' . ($nights != 1 ? 's' : '');
                                            ?>
                                        </small>
                                    </td>
                                    <td>
                                        <?php
                                        $status = $booking['booking_status'] ?? $booking['status'] ?? 'pending';
                                        $statusClass = match($status) {
                                            'confirmed' => 'badge-success',
                                            'completed' => 'badge-info',
                                            'cancelled' => 'badge-danger',
                                            default => 'badge-warning'
                                        };
                                        ?>
                                        <span class="badge <?= $statusClass ?>"><?= ucfirst($status) ?></span>
                                    </td>
                                    <td>
                                        <strong>LKR <?= number_format($booking['total_amount'] ?? 0, 2) ?></strong>
                                    </td>
                                    <td>
                                        <strong>LKR <?= number_format($booking['rate'] ?? 0, 2) ?></strong>
                                    </td>
                                    <td>
                                        <div style="display: flex; gap: 8px;">
                                            <?php if ($status === 'confirmed'): ?>
                                                <button class="btn btn-primary btn-sm" 
                                                        onclick="viewBookingDetails(<?= $booking['booking_id'] ?>)">
                                                    View Details
                                                </button>
                                            <?php else: ?>
                                                <button class="btn btn-outline btn-sm" 
                                                        onclick="viewBookingDetails(<?= $booking['booking_id'] ?>)">
                                                    Details
                                                </button>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>

    <script>
        function viewBookingDetails(bookingId) {
            // You can implement a modal or redirect to booking details page
            alert('Booking details for #' + bookingId + '\nThis would show detailed booking information.');
            // Alternatively, redirect to a booking details page:
            // window.location.href = 'guide_booking_details.php?id=' + bookingId;
        }

        // Add some interactivity
        document.addEventListener('DOMContentLoaded', function() {
            const rows = document.querySelectorAll('tbody tr');
            rows.forEach(row => {
                row.addEventListener('click', function(e) {
                    if (!e.target.closest('button')) {
                        const bookingId = this.querySelector('td:first-child strong').textContent.replace('#', '');
                        viewBookingDetails(bookingId);
                    }
                });
            });
        });
    </script>
</body>
</html>