<?php
require_once 'config.php';
requireAdmin();

// Handle booking confirmation
if (isset($_GET['confirm'])) {
    $booking_id = (int)$_GET['confirm'];
    $stmt = $pdo->prepare("UPDATE bookings SET status = 'confirmed' WHERE id = ?");
    $stmt->execute([$booking_id]);
    redirect('admin_bookings.php', 'Booking confirmed successfully!');
}

// Handle booking cancellation
if (isset($_GET['cancel'])) {
    $booking_id = (int)$_GET['cancel'];
    $stmt = $pdo->prepare("UPDATE bookings SET status = 'cancelled' WHERE id = ?");
    $stmt->execute([$booking_id]);
    redirect('admin_bookings.php', 'Booking cancelled!');
}

// Handle status updates via POST (for notes)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_booking'])) {
    $booking_id = (int)$_POST['booking_id'];
    $status = sanitize($_POST['status']);
    $admin_notes = sanitize($_POST['admin_notes'] ?? '');
    
    $stmt = $pdo->prepare("UPDATE bookings SET status = ?, admin_notes = ? WHERE id = ?");
    $stmt->execute([$status, $admin_notes, $booking_id]);
    redirect('admin_bookings.php', 'Booking updated!');
}

// Get all bookings with related data - FIXED QUERY
try {
    // First, let's check what columns actually exist in the bookings table
    $bookings_query = "
        SELECT b.*, 
               u.full_name as customer_name,
               u.email as customer_email,
               u.phone as customer_phone,
               v.name as villa_name
        FROM bookings b
        LEFT JOIN users u ON b.user_id = u.id
        LEFT JOIN villas v ON b.villa_id = v.id
        ORDER BY b.created_at DESC
    ";
    
    $bookings = $pdo->query($bookings_query)->fetchAll();
} catch (PDOException $e) {
    // If the above fails, try a minimal query
    try {
        $bookings_query = "
            SELECT b.*, 
                   u.full_name as customer_name,
                   u.email as customer_email
            FROM bookings b
            LEFT JOIN users u ON b.user_id = u.id
            ORDER BY b.created_at DESC
        ";
        $bookings = $pdo->query($bookings_query)->fetchAll();
    } catch (PDOException $e2) {
        die("Error fetching bookings: " . $e2->getMessage());
    }
}

$flash = getFlashMessage();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Bookings - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .admin-layout { display: grid; grid-template-columns: 250px 1fr; min-height: 100vh; }
        .sidebar { background: #1f2937; color: #fff; padding: 20px; }
        .sidebar nav a { display: block; padding: 12px 16px; color: #d1d5db; text-decoration: none; margin-bottom: 4px; border-radius: 6px; }
        .sidebar nav a.active { background: #374151; color: #fff; }
        .sidebar nav a:hover { background: #4b5563; }
        .main-content { padding: 30px; background: #f9fafb; }
        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .btn { padding: 8px 16px; border-radius: 6px; text-decoration: none; display: inline-block; cursor: pointer; border: none; font-size: 0.875rem; }
        .btn-primary { background: #0ea5e9; color: #fff; }
        .btn-success { background: #10b981; color: #fff; }
        .btn-danger { background: #dc2626; color: #fff; }
        .btn-outline { background: #fff; color: #374151; border: 1px solid #d1d5db; }
        .btn-sm { padding: 6px 12px; font-size: 0.75rem; }
        .table { background: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        .table th { background: #f9fafb; font-weight: 600; padding: 12px; }
        .table td { padding: 12px; vertical-align: top; }
        .badge { padding: 4px 10px; border-radius: 999px; font-size: 0.75rem; font-weight: 500; }
        .badge-pending { background: #fef3c7; color: #92400e; }
        .badge-confirmed { background: #d1fae5; color: #065f46; }
        .badge-cancelled { background: #fee2e2; color: #b91c1c; }
        .badge-completed { background: #dbeafe; color: #1e40af; }
        .modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; }
        .modal-content { background: #fff; margin: 50px auto; padding: 24px; border-radius: 12px; width: 500px; max-width: 90%; }
        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; margin-bottom: 6px; font-weight: 600; color: #374151; }
        .form-control { width: 100%; padding: 8px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 0.875rem; }
        .alert { padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; }
        .alert-success { background: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; }
        .alert-info { background: #dbeafe; color: #1e40af; border: 1px solid #93c5fd; }
        .btn-group { display: flex; gap: 6px; flex-wrap: wrap; }
        .text-muted { color: #6b7280 !important; font-size: 0.875rem; }
    </style>
</head>
<body>
    <div class="admin-layout">
        <aside class="sidebar">
            <h2 class="h4 mb-4">Admin Panel</h2>
            <nav>
                <a href="admin_dashboard.php">Dashboard</a>
                <a href="admin_bookings.php" class="active">Bookings</a>
                <a href="admin_villas.php">Villas</a>
                <a href="admin_vehicles.php">Vehicles</a>
                <a href="admin_guides.php">Guides</a>
                <a href="admin_users.php">Users</a>
                <a href="logout.php">Logout</a>
            </nav>
        </aside>
        
        <main class="main-content">
            <div class="page-header">
                <h1 class="h2">Manage Bookings</h1>
            </div>
            
            <?php if ($flash): ?>
                <div class="alert alert-success">
                    <?= htmlspecialchars($flash['message']) ?>
                </div>
            <?php endif; ?>
            
            <?php if (empty($bookings)): ?>
                <div class="alert alert-info">
                    No bookings found. Bookings will appear here when customers make reservations.
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Booking ID</th>
                                <th>Customer</th>
                                <th>Villa</th>
                                <th>Dates</th>
                                <th>Total Amount</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($bookings as $booking): ?>
                            <tr>
                                <td><strong>#<?= $booking['id'] ?></strong></td>
                                <td>
                                    <div>
                                        <strong><?= htmlspecialchars($booking['customer_name'] ?? 'N/A') ?></strong><br>
                                        <small class="text-muted"><?= htmlspecialchars($booking['customer_email'] ?? '') ?></small><br>
                                        <?php if (isset($booking['customer_phone']) && $booking['customer_phone']): ?>
                                            <small class="text-muted"><?= htmlspecialchars($booking['customer_phone']) ?></small>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td><?= htmlspecialchars($booking['villa_name'] ?? 'N/A') ?></td>
                                <td>
                                    <div>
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
                                    </div>
                                </td>
                                <td>
                                    <strong>LKR <?= number_format($booking['total_amount'] ?? 0, 2) ?></strong>
                                </td>
                                <td>
                                    <span class="badge badge-<?= $booking['status'] ?>">
                                        <?= ucfirst($booking['status']) ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group">
                                        <?php if ($booking['status'] === 'pending'): ?>
                                            <a href="?confirm=<?= $booking['id'] ?>" class="btn btn-sm btn-success">Confirm</a>
                                            <a href="?cancel=<?= $booking['id'] ?>" class="btn btn-sm btn-danger">Cancel</a>
                                        <?php elseif ($booking['status'] === 'confirmed'): ?>
                                            <a href="?cancel=<?= $booking['id'] ?>" class="btn btn-sm btn-danger">Cancel</a>
                                        <?php endif; ?>
                                        <button class="btn btn-sm btn-outline" onclick="editBooking(<?= htmlspecialchars(json_encode($booking)) ?>)">Edit</button>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </main>
    </div>

    <!-- Edit Booking Modal -->
    <div id="editBookingModal" class="modal">
        <div class="modal-content">
            <h3 class="h4 mb-3">Edit Booking</h3>
            <form method="POST" id="editBookingForm">
                <input type="hidden" name="booking_id" id="edit_booking_id">
                <input type="hidden" name="update_booking" value="1">
                
                <div class="form-group">
                    <label>Status</label>
                    <select name="status" id="edit_status" class="form-control" required>
                        <option value="pending">Pending</option>
                        <option value="confirmed">Confirmed</option>
                        <option value="cancelled">Cancelled</option>
                        <option value="completed">Completed</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Admin Notes</label>
                    <textarea name="admin_notes" id="edit_admin_notes" rows="4" class="form-control" placeholder="Add any admin notes here..."></textarea>
                </div>
                
                <div class="form-actions" style="display: flex; gap: 10px; justify-content: flex-end;">
                    <button type="submit" class="btn btn-primary">Update Booking</button>
                    <button type="button" class="btn btn-outline" onclick="closeEditModal()">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function editBooking(booking) {
            document.getElementById('edit_booking_id').value = booking.id;
            document.getElementById('edit_status').value = booking.status;
            document.getElementById('edit_admin_notes').value = booking.admin_notes || '';
            document.getElementById('editBookingModal').style.display = 'block';
        }

        function closeEditModal() {
            document.getElementById('editBookingModal').style.display = 'none';
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            if (event.target == document.getElementById('editBookingModal')) {
                closeEditModal();
            }
        }

        // Add confirmation for actions
        document.addEventListener('DOMContentLoaded', function() {
            const actionLinks = document.querySelectorAll('a[href*="confirm"], a[href*="cancel"]');
            actionLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    const action = this.href.includes('confirm') ? 'confirm' : 'cancel';
                    if (!confirm(`Are you sure you want to ${action} this booking?`)) {
                        e.preventDefault();
                    }
                });
            });
        });
    </script>
</body>
</html>