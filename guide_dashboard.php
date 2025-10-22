<?php
require_once 'config.php';
requireGuide();

$guide_id = $_SESSION['user_id'];

// Get guide information
$user_stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$user_stmt->execute([$guide_id]);
$user = $user_stmt->fetch();

$guide_stmt = $pdo->prepare("SELECT * FROM guides WHERE user_id = ?");
$guide_stmt->execute([$guide_id]);
$guide = $guide_stmt->fetch();

// If guide profile doesn't exist, create a basic one
if (!$guide) {
    $insert_stmt = $pdo->prepare("INSERT INTO guides (user_id, name, email, phone, rate_per_day, status) VALUES (?, ?, ?, ?, 5000, 'available')");
    $insert_stmt->execute([$guide_id, $user['full_name'], $user['email'], $user['phone']]);
    $guide_stmt->execute([$guide_id]);
    $guide = $guide_stmt->fetch();
}

// Handle status toggle
if (isset($_GET['toggle_status'])) {
    $new_status = $guide['status'] === 'available' ? 'unavailable' : 'available';
    $stmt = $pdo->prepare("UPDATE guides SET status = ? WHERE user_id = ?");
    $stmt->execute([$new_status, $guide_id]);
    redirect('guide_dashboard.php', 'Status updated to ' . $new_status . '!');
}

// Handle availability update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_availability'])) {
    $date = $_POST['date'];
    $is_available = isset($_POST['is_available']) ? 1 : 0;
    $notes = sanitize($_POST['notes'] ?? '');
    
    $check_stmt = $pdo->prepare("SELECT id FROM guide_availability WHERE guide_id = ? AND date = ?");
    $check_stmt->execute([$guide['id'], $date]);
    
    if ($check_stmt->fetch()) {
        $stmt = $pdo->prepare("UPDATE guide_availability SET is_available = ?, notes = ? WHERE guide_id = ? AND date = ?");
        $stmt->execute([$is_available, $notes, $guide['id'], $date]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO guide_availability (guide_id, date, is_available, notes) VALUES (?, ?, ?, ?)");
        $stmt->execute([$guide['id'], $date, $is_available, $notes]);
    }
    redirect('guide_dashboard.php', 'Availability updated!');
}

// Get statistics - FIXED QUERY (using guide_assigned instead of guide_id)
try {
    $stats_stmt = $pdo->prepare("
        SELECT 
            COUNT(*) as total_bookings,
            SUM(CASE WHEN booking_status = 'confirmed' AND check_in >= CURDATE() THEN 1 ELSE 0 END) as upcoming_bookings,
            SUM(CASE WHEN booking_status = 'completed' THEN 1 ELSE 0 END) as completed_bookings
        FROM bookings 
        WHERE guide_assigned = ?
    ");
    $stats_stmt->execute([$guide['id']]);
    $stats = $stats_stmt->fetch();
} catch (PDOException $e) {
    // Try alternative column names
    try {
        $stats_stmt = $pdo->prepare("
            SELECT 
                COUNT(*) as total_bookings,
                SUM(CASE WHEN status = 'confirmed' AND check_in >= CURDATE() THEN 1 ELSE 0 END) as upcoming_bookings,
                SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed_bookings
            FROM bookings 
            WHERE selected_guide = ? OR assigned_guide = ?
        ");
        $stats_stmt->execute([$guide['id'], $guide['id']]);
        $stats = $stats_stmt->fetch();
    } catch (PDOException $e2) {
        error_log("Guide stats error: " . $e2->getMessage());
        $stats = ['total_bookings' => 0, 'upcoming_bookings' => 0, 'completed_bookings' => 0];
    }
}

// Get upcoming bookings - FIXED QUERY
try {
    $upcoming_bookings = $pdo->prepare("
        SELECT b.*, u.full_name as customer_name, u.phone as customer_phone, 
               v.name as villa_name, v.location as villa_location
        FROM bookings b
        LEFT JOIN users u ON b.user_id = u.id
        LEFT JOIN villas v ON b.villa_id = v.id
        WHERE b.guide_assigned = ? AND b.booking_status = 'confirmed' AND b.check_in >= CURDATE()
        ORDER BY b.check_in ASC
        LIMIT 10
    ");
    $upcoming_bookings->execute([$guide['id']]);
    $bookings = $upcoming_bookings->fetchAll();
} catch (PDOException $e) {
    // Try alternative column names
    try {
        $upcoming_bookings = $pdo->prepare("
            SELECT b.*, u.full_name as customer_name, u.phone as customer_phone, 
                   v.name as villa_name, v.location as villa_location
            FROM bookings b
            LEFT JOIN users u ON b.user_id = u.id
            LEFT JOIN villas v ON b.villa_id = v.id
            WHERE (b.selected_guide = ? OR b.assigned_guide = ?) AND b.status = 'confirmed' AND b.check_in >= CURDATE()
            ORDER BY b.check_in ASC
            LIMIT 10
        ");
        $upcoming_bookings->execute([$guide['id'], $guide['id']]);
        $bookings = $upcoming_bookings->fetchAll();
    } catch (PDOException $e2) {
        error_log("Guide bookings error: " . $e2->getMessage());
        $bookings = [];
    }
}

// Get recent completed bookings - FIXED QUERY
try {
    $completed_bookings = $pdo->prepare("
        SELECT b.*, u.full_name as customer_name, v.name as villa_name
        FROM bookings b
        LEFT JOIN users u ON b.user_id = u.id
        LEFT JOIN villas v ON b.villa_id = v.id
        WHERE b.guide_assigned = ? AND b.booking_status = 'completed'
        ORDER BY b.check_in DESC
        LIMIT 5
    ");
    $completed_bookings->execute([$guide['id']]);
    $recent_completed = $completed_bookings->fetchAll();
} catch (PDOException $e) {
    // Try alternative column names
    try {
        $completed_bookings = $pdo->prepare("
            SELECT b.*, u.full_name as customer_name, v.name as villa_name
            FROM bookings b
            LEFT JOIN users u ON b.user_id = u.id
            LEFT JOIN villas v ON b.villa_id = v.id
            WHERE (b.selected_guide = ? OR b.assigned_guide = ?) AND b.status = 'completed'
            ORDER BY b.check_in DESC
            LIMIT 5
        ");
        $completed_bookings->execute([$guide['id'], $guide['id']]);
        $recent_completed = $completed_bookings->fetchAll();
    } catch (PDOException $e2) {
        error_log("Guide completed bookings error: " . $e2->getMessage());
        $recent_completed = [];
    }
}

// Get availability for next 7 days
try {
    $availability = $pdo->prepare("
        SELECT * FROM guide_availability 
        WHERE guide_id = ? AND date >= CURDATE() AND date <= DATE_ADD(CURDATE(), INTERVAL 7 DAY)
        ORDER BY date ASC
    ");
    $availability->execute([$guide['id']]);
    $availability_data = $availability->fetchAll();
} catch (PDOException $e) {
    error_log("Guide availability error: " . $e->getMessage());
    $availability_data = [];
}

$flash = getFlashMessage();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guide Dashboard - <?= SITE_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .dashboard-layout { display: grid; grid-template-columns: 250px 1fr; min-height: 100vh; }
        .sidebar { background: #1f2937; color: #fff; padding: 20px; }
        .sidebar nav a { display: block; padding: 12px 16px; color: #d1d5db; text-decoration: none; margin-bottom: 4px; border-radius: 6px; }
        .sidebar nav a.active { background: #374151; color: #fff; }
        .sidebar nav a:hover { background: #4b5563; }
        .main-content { padding: 30px; background: #f9fafb; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .stat-card { background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); text-align: center; }
        .stat-number { font-size: 2rem; font-weight: bold; margin-bottom: 8px; }
        .stat-label { color: #6b7280; font-size: 0.9rem; }
        .card { background: #fff; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); margin-bottom: 20px; }
        .card-header { background: #f9fafb; padding: 15px 20px; border-bottom: 1px solid #e5e7eb; font-weight: 600; display: flex; justify-content: space-between; align-items: center; }
        .badge { padding: 4px 8px; border-radius: 999px; font-size: 0.75rem; font-weight: 500; }
        .badge-success { background: #d1fae5; color: #065f46; }
        .badge-warning { background: #fef3c7; color: #92400e; }
        .badge-danger { background: #fee2e2; color: #b91c1c; }
        .badge-info { background: #dbeafe; color: #1e40af; }
        .availability-calendar { display: grid; grid-template-columns: repeat(auto-fit, minmax(120px, 1fr)); gap: 10px; }
        .availability-day { border: 1px solid #e5e7eb; border-radius: 8px; padding: 12px; text-align: center; }
        .availability-day.available { background: #d1fae5; border-color: #10b981; }
        .availability-day.unavailable { background: #fee2e2; border-color: #ef4444; }
        .availability-day.booked { background: #dbeafe; border-color: #3b82f6; }
        .btn-group-sm { display: flex; gap: 8px; }
        .status-toggle { display: flex; align-items: center; gap: 10px; }
        .switch { position: relative; display: inline-block; width: 50px; height: 24px; }
        .switch input { opacity: 0; width: 0; height: 0; }
        .slider { position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0; background-color: #ccc; transition: .4s; border-radius: 24px; }
        .slider:before { position: absolute; content: ""; height: 16px; width: 16px; left: 4px; bottom: 4px; background-color: white; transition: .4s; border-radius: 50%; }
        input:checked + .slider { background-color: #10b981; }
        input:checked + .slider:before { transform: translateX(26px); }
    </style>
</head>
<body>
    <div class="dashboard-layout">
        <aside class="sidebar">
            <h2 class="h4 mb-4">Guide Panel</h2>
            <div class="mb-4 p-3 bg-secondary rounded">
                <div class="fw-bold"><?= htmlspecialchars($guide['name'] ?? 'Guide') ?></div>
                <div class="small text-light"><?= htmlspecialchars($guide['email'] ?? 'No email') ?></div>
                <div class="small text-light">Rating: <?= number_format($guide['rating'] ?? 0, 1) ?> ⭐</div>
                <div class="small text-light">Status: 
                    <span style="color: <?= ($guide['status'] ?? 'available') === 'available' ? '#10b981' : '#ef4444' ?>">
                        <?= ucfirst($guide['status'] ?? 'available') ?>
                    </span>
                </div>
            </div>
            <nav>
                <a href="guide_dashboard.php" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                <a href="guide_booking.php"><i class="fas fa-calendar-check"></i> My Bookings</a>
                <a href="guide_availability.php"><i class="fas fa-calendar-day"></i> Availability</a>
                <a href="guide_profile.php"><i class="fas fa-user-edit"></i> My Profile</a>
              
                <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </nav>
        </aside>
        
        <main class="main-content">
            <div class="page-header d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h2">Guide Dashboard</h1>
                    <p class="text-muted mb-0">Welcome back, <?= htmlspecialchars($guide['name'] ?? 'Guide') ?>!</p>
                </div>
                <div class="status-toggle">
                    <span>Available:</span>
                    <label class="switch">
                        <input type="checkbox" <?= ($guide['status'] ?? 'available') === 'available' ? 'checked' : '' ?> onchange="toggleStatus()">
                        <span class="slider"></span>
                    </label>
                </div>
            </div>
            
            <?php if ($flash): ?>
                <div class="alert alert-<?= $flash['type'] ?? 'success' ?> alert-dismissible fade show">
                    <?= htmlspecialchars($flash['message']) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <!-- Statistics Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-number text-primary"><?= $stats['upcoming_bookings'] ?? 0 ?></div>
                    <div class="stat-label">Upcoming Bookings</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number text-success"><?= $stats['completed_bookings'] ?? 0 ?></div>
                    <div class="stat-label">Completed Tours</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number text-warning"><?= number_format($guide['rating'] ?? 0, 1) ?> ⭐</div>
                    <div class="stat-label">Average Rating</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number text-info">LKR <?= number_format($guide['rate_per_day'] ?? 0, 2) ?></div>
                    <div class="stat-label">Daily Rate</div>
                </div>
            </div>

            <div class="row">
                <!-- Upcoming Bookings -->
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <span>Upcoming Bookings</span>
                            <a href="guide_bookings.php" class="btn btn-sm btn-outline-primary">View All</a>
                        </div>
                        <div class="card-body">
                            <?php if (empty($bookings)): ?>
                                <p class="text-muted text-center py-4">No upcoming bookings scheduled.</p>
                            <?php else: ?>
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Customer</th>
                                                <th>Villa</th>
                                                <th>Date & Time</th>
                                                <th>Contact</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($bookings as $booking): ?>
                                            <tr>
                                                <td>
                                                    <strong><?= htmlspecialchars($booking['customer_name'] ?? 'N/A') ?></strong>
                                                </td>
                                                <td><?= htmlspecialchars($booking['villa_name'] ?? 'N/A') ?></td>
                                                <td>
                                                    <div class="small">
                                                        <strong><?= date('M j, Y', strtotime($booking['check_in'])) ?></strong><br>
                                                        <span class="text-muted">9:00 AM - 5:00 PM</span>
                                                    </div>
                                                </td>
                                                <td>
                                                    <?php if (!empty($booking['customer_phone'])): ?>
                                                        <a href="tel:<?= htmlspecialchars($booking['customer_phone']) ?>" class="btn btn-sm btn-outline-success">
                                                            <i class="fas fa-phone"></i> Call
                                                        </a>
                                                    <?php else: ?>
                                                        <span class="text-muted">No phone</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <?php
                                                    $status = $booking['booking_status'] ?? $booking['status'] ?? 'pending';
                                                    $statusClass = $status === 'confirmed' ? 'badge-success' : 
                                                                 ($status === 'cancelled' ? 'badge-danger' : 'badge-warning');
                                                    ?>
                                                    <span class="badge <?= $statusClass ?>"><?= ucfirst($status) ?></span>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Recent Completed Bookings -->
                    <div class="card">
                        <div class="card-header">Recently Completed</div>
                        <div class="card-body">
                            <?php if (empty($recent_completed)): ?>
                                <p class="text-muted">No recently completed bookings.</p>
                            <?php else: ?>
                                <div class="list-group list-group-flush">
                                    <?php foreach ($recent_completed as $booking): ?>
                                    <div class="list-group-item">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <strong><?= htmlspecialchars($booking['customer_name'] ?? 'N/A') ?></strong>
                                                <div class="text-muted small"><?= htmlspecialchars($booking['villa_name'] ?? 'N/A') ?></div>
                                            </div>
                                            <div class="text-end">
                                                <div class="small"><?= date('M j, Y', strtotime($booking['check_in'])) ?></div>
                                                <span class="badge badge-info">Completed</span>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions & Availability -->
                <div class="col-md-4">
                    <!-- Quick Actions -->
                    <div class="card">
                        <div class="card-header">Quick Actions</div>
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                <a href="guide_availability.php" class="btn btn-primary">
                                    <i class="fas fa-calendar-plus"></i> Set Availability
                                </a>
                                <a href="guide_profile.php" class="btn btn-outline-primary">
                                    <i class="fas fa-user-edit"></i> Update Profile
                                </a>
                                
                            </div>
                        </div>
                    </div>

                    <!-- This Week's Availability -->
                    <div class="card">
                        <div class="card-header">This Week's Availability</div>
                        <div class="card-body">
                            <?php if (empty($availability_data)): ?>
                                <p class="text-muted small">No availability set for this week. Click below to set your availability.</p>
                            <?php else: ?>
                                <div class="availability-calendar">
                                    <?php
                                    for ($i = 0; $i < 7; $i++) {
                                        $date = date('Y-m-d', strtotime("+$i days"));
                                        $day_name = date('D', strtotime($date));
                                        $day_num = date('j', strtotime($date));
                                        
                                        $is_booked = false;
                                        foreach ($bookings as $booking) {
                                            if ($booking['check_in'] == $date) {
                                                $is_booked = true;
                                                break;
                                            }
                                        }
                                        
                                        $availability = null;
                                        foreach ($availability_data as $av) {
                                            if ($av['date'] == $date) {
                                                $availability = $av;
                                                break;
                                            }
                                        }
                                        
                                        $status_class = 'available';
                                        $status_text = 'Available';
                                        
                                        if ($is_booked) {
                                            $status_class = 'booked';
                                            $status_text = 'Booked';
                                        } elseif ($availability && !$availability['is_available']) {
                                            $status_class = 'unavailable';
                                            $status_text = 'Unavailable';
                                        }
                                        ?>
                                        <div class="availability-day <?= $status_class ?>">
                                            <div class="fw-bold"><?= $day_name ?></div>
                                            <div class="small"><?= $day_num ?></div>
                                            <div class="small mt-1"><?= $status_text ?></div>
                                        </div>
                                        <?php
                                    }
                                    ?>
                                </div>
                            <?php endif; ?>
                            <div class="mt-3 text-center">
                                <a href="guide_availability.php" class="btn btn-sm btn-outline-primary">Manage Calendar</a>
                            </div>
                        </div>
                    </div>

                    <!-- Profile Summary -->
                    <div class="card">
                        <div class="card-header">Profile Summary</div>
                        <div class="card-body">
                            <div class="mb-2">
                                <strong>Specialization:</strong><br>
                                <?= htmlspecialchars($guide['specialization'] ?? 'Not set') ?>
                            </div>
                            <div class="mb-2">
                                <strong>Experience:</strong><br>
                                <?= $guide['experience_years'] ?? 0 ?> years
                            </div>
                            <div class="mb-2">
                                <strong>Languages:</strong><br>
                                <?= htmlspecialchars($guide['languages'] ?? 'Not set') ?>
                            </div>
                            <div class="text-center mt-3">
                                <a href="guide_profile.php" class="btn btn-sm btn-primary">Edit Profile</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        function toggleStatus() {
            window.location.href = 'guide_dashboard.php?toggle_status=1';
        }

        // Auto-refresh every 5 minutes to check for new bookings
        setTimeout(() => {
            window.location.reload();
        }, 300000); // 5 minutes
    </script>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>