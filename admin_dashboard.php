<?php
require_once 'config.php';

// Simple admin check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Get basic statistics
try {
    $total_bookings = $pdo->query("SELECT COUNT(*) FROM bookings")->fetchColumn();
    $total_users = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'customer'")->fetchColumn();
    $total_villas = $pdo->query("SELECT COUNT(*) FROM villas")->fetchColumn();
    $total_guides = $pdo->query("SELECT COUNT(*) FROM guides")->fetchColumn();
    $revenue = $pdo->query("SELECT COALESCE(SUM(total_amount), 0) FROM bookings WHERE booking_status = 'confirmed' OR status = 'confirmed'")->fetchColumn();
} catch (Exception $e) {
    $total_bookings = $total_users = $total_villas = $total_guides = $revenue = 0;
}

// Get recent bookings
try {
    $recent_bookings = $pdo->query("
        SELECT b.*, u.full_name as customer_name, v.name as villa_name 
        FROM bookings b 
        LEFT JOIN users u ON b.user_id = u.id 
        LEFT JOIN villas v ON b.villa_id = v.id 
        ORDER BY b.created_at DESC 
        LIMIT 5
    ")->fetchAll();
} catch (Exception $e) {
    $recent_bookings = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Villa Marevia</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: system-ui; background: #f8fafc; }
        .admin-layout { display: grid; grid-template-columns: 250px 1fr; min-height: 100vh; }
        
        /* Sidebar */
        .sidebar { background: #1f2937; color: #fff; padding: 20px; }
        .sidebar h2 { margin: 0 0 30px; font-size: 1.3rem; }
        .sidebar nav a { display: block; padding: 12px 16px; color: #d1d5db; text-decoration: none; border-radius: 8px; margin-bottom: 4px; }
        .sidebar nav a:hover, .sidebar nav a.active { background: #374151; color: #fff; }
        .logout-btn { margin-top: 30px; padding: 10px; background: #dc2626; color: #fff; text-align: center; border-radius: 8px; text-decoration: none; display: block; }
        
        /* Main content */
        .main-content { padding: 30px; }
        .page-header { margin-bottom: 30px; }
        .page-header h1 { margin: 0 0 8px; font-size: 2rem; }
        .page-header p { color: #6b7280; margin: 0; }
        
        /* Stats cards */
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 40px; }
        .stat-card { background: #fff; border: 1px solid #e5e7eb; border-radius: 12px; padding: 20px; text-align: center; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .stat-card h3 { margin: 0 0 8px; color: #6b7280; font-size: 0.9rem; }
        .stat-card .stat-value { font-size: 2rem; font-weight: 800; color: #0ea5e9; margin: 0; }
        
        /* Tables */
        .section { background: #fff; border: 1px solid #e5e7eb; border-radius: 12px; padding: 20px; margin-bottom: 30px; }
        .section h2 { margin: 0 0 20px; font-size: 1.3rem; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #e5e7eb; }
        th { background: #f9fafb; font-weight: 600; }
        .badge { padding: 4px 8px; border-radius: 999px; font-size: 0.75rem; font-weight: 600; }
        .badge-success { background: #d1fae5; color: #065f46; }
        .badge-warning { background: #fef3c7; color: #92400e; }
        .badge-danger { background: #fee2e2; color: #b91c1c; }
        .btn { padding: 8px 16px; border-radius: 6px; text-decoration: none; display: inline-block; }
        .btn-primary { background: #0ea5e9; color: #fff; }
        .btn-outline { background: #fff; color: #374151; border: 1px solid #d1d5db; }
        .quick-actions { display: flex; gap: 10px; margin-bottom: 30px; flex-wrap: wrap; }
    </style>
</head>
<body>
    <div class="admin-layout">
        <!-- Sidebar -->
        <aside class="sidebar">
            <h2>Admin Panel</h2>
            <nav>
                <a href="admin_dashboard.php" class="active">Dashboard</a>
                <a href="admin_bookings.php">Bookings</a>
                <a href="admin_villas.php">Villas</a>
                <a href="admin_users.php">Users</a>
                <a href="admin_guides.php">Guides</a>
                <a href="admin_vehicles.php">Vehicles</a>
                <a href="logout.php" class="logout-btn">Logout</a>
            </nav>
        </aside>
        
        <!-- Main Content -->
        <main class="main-content">
            <div class="page-header">
                <h1>Dashboard</h1>
                <p>Welcome back, <?= htmlspecialchars($_SESSION['user_name']) ?></p>
            </div>
            
            <!-- Quick Actions -->
            <div class="quick-actions">
                <a href="admin_bookings.php" class="btn btn-primary">View All Bookings</a>
                <a href="admin_villas.php" class="btn btn-outline">Manage Villas</a>
                <a href="admin_users.php" class="btn btn-outline">Manage Users</a>
            </div>
            
            <!-- Stats Grid -->
            <div class="stats-grid">
                <div class="stat-card">
                    <h3>Total Bookings</h3>
                    <p class="stat-value"><?= $total_bookings ?></p>
                </div>
                <div class="stat-card">
                    <h3>Total Customers</h3>
                    <p class="stat-value"><?= $total_users ?></p>
                </div>
                <div class="stat-card">
                    <h3>Available Villas</h3>
                    <p class="stat-value"><?= $total_villas ?></p>
                </div>
                <div class="stat-card">
                    <h3>Active Guides</h3>
                    <p class="stat-value"><?= $total_guides ?></p>
                </div>
                <div class="stat-card">
                    <h3>Total Revenue</h3>
                    <p class="stat-value">LKR <?= number_format($revenue, 2) ?></p>
                </div>
            </div>
            
            <!-- Recent Bookings -->
            <div class="section">
                <h2>Recent Bookings</h2>
                <?php if (empty($recent_bookings)): ?>
                    <p>No recent bookings found.</p>
                <?php else: ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Reference</th>
                                <th>Customer</th>
                                <th>Villa</th>
                                <th>Check-in</th>
                                <th>Amount</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recent_bookings as $booking): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($booking['booking_reference'] ?? '#' . $booking['id']) ?></strong></td>
                                <td><?= htmlspecialchars($booking['customer_name']) ?></td>
                                <td><?= htmlspecialchars($booking['villa_name'] ?? 'N/A') ?></td>
                                <td><?= date('M d, Y', strtotime($booking['check_in'])) ?></td>
                                <td>LKR <?= number_format($booking['total_amount'], 2) ?></td>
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
                <?php endif; ?>
            </div>
        </main>
    </div>
</body>
</html>