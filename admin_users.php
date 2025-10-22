<?php
require_once 'config.php';
requireAdmin();

// Handle user actions
if (isset($_GET['toggle_status'])) {
    $user_id = (int)$_GET['toggle_status'];
    $stmt = $pdo->prepare("UPDATE users SET status = IF(status='active','inactive','active') WHERE id = ?");
    $stmt->execute([$user_id]);
    redirect('admin_users.php', 'User status updated!');
}

if (isset($_GET['make_guide'])) {
    $user_id = (int)$_GET['make_guide'];
    
    // Check if already a guide
    $check = $pdo->prepare("SELECT id FROM guides WHERE user_id = ?");
    $check->execute([$user_id]);
    
    if (!$check->fetch()) {
        // Create guide profile
        $stmt = $pdo->prepare("INSERT INTO guides (user_id, rate_per_day) VALUES (?, 50)");
        $stmt->execute([$user_id]);
        
        // Update user role
        $stmt = $pdo->prepare("UPDATE users SET role = 'guide' WHERE id = ?");
        $stmt->execute([$user_id]);
        
        redirect('admin_users.php', 'User promoted to guide!');
    }
}

if (isset($_GET['delete'])) {
    $user_id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("UPDATE users SET status = 'deleted' WHERE id = ? AND role != 'admin'");
    $stmt->execute([$user_id]);
    redirect('admin_users.php', 'User deleted!');
}

// Get all users - simplified
$users = $pdo->query("SELECT * FROM users WHERE status != 'deleted' ORDER BY created_at DESC")->fetchAll();

// You can add booking counts and guide status later if needed
foreach ($users as &$user) {
    $user['booking_count'] = 0; // Default value
    $user['is_guide'] = 0; // Default value
}
unset($user); // Break reference

$flash = getFlashMessage();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - Admin</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .admin-layout { display: grid; grid-template-columns: 250px 1fr; min-height: 100vh; }
        .sidebar { background: #1f2937; color: #fff; padding: 20px; }
        .sidebar nav a { display: block; padding: 12px 16px; color: #d1d5db; text-decoration: none; margin-bottom: 4px; }
        .sidebar nav a.active { background: #374151; color: #fff; }
        .main-content { padding: 30px; }
        .page-header { margin-bottom: 30px; }
        .btn { padding: 6px 12px; border-radius: 6px; text-decoration: none; display: inline-block; cursor: pointer; border: none; font-size: 0.85rem; }
        .btn-primary { background: #0ea5e9; color: #fff; }
        .btn-outline { background: #fff; color: #374151; border: 1px solid #d1d5db; }
        .btn-success { background: #10b981; color: #fff; }
        .btn-danger { background: #dc2626; color: #fff; }
        table { width: 100%; border-collapse: collapse; background: #fff; border: 2px solid #000; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #e5e7eb; border-right: 1px solid #e5e7eb; }
        th { background: #f9fafb; font-weight: bold; color: #000; }
        
        /* SIMPLE GUARANTEED VISIBLE STYLES */
        .role-badge, .status-badge {
            padding: 8px 12px;
            border-radius: 4px;
            font-weight: bold;
            font-size: 0.9rem;
            display: inline-block;
            border: 2px solid #000;
        }
        
        /* Role colors */
        .role-admin { background: #ffd700; color: #000; }
        .role-guide { background: #87ceeb; color: #000; }
        .role-customer { background: #90ee90; color: #000; }
        
        /* Status colors */
        .status-active { background: #32cd32; color: #000; }
        .status-inactive { background: #ff6b6b; color: #000; }
        .status-deleted { background: #a9a9a9; color: #000; }
        
        .alert { padding: 12px; border-radius: 8px; margin-bottom: 20px; }
        .alert-success { background: #d1fae5; border: 1px solid #10b981; color: #065f46; }
    </style>
</head>
<body>
    <div class="admin-layout">
        <aside class="sidebar">
            <h2>Admin Panel</h2>
            <nav>
                <a href="admin_dashboard.php">Dashboard</a>
                <a href="admin_bookings.php">Bookings</a>
                <a href="admin_villas.php">Villas</a>
                <a href="admin_vehicles.php">Vehicles</a>
                <a href="admin_guides.php">Guides</a>
                <a href="admin_users.php" class="active">Users</a>
                <a href="admin_reviews.php">Reviews</a>
                <a href="logout.php">Logout</a>
            </nav>
        </aside>
        
        <main class="main-content">
            <div class="page-header">
                <h1>Manage Users</h1>
                <p>Manage customer accounts and user roles</p>
            </div>
            
            <?php if ($flash): ?>
                <div class="alert alert-success"><?= htmlspecialchars($flash['message']) ?></div>
            <?php endif; ?>
            
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Role</th>
                        <th>Bookings</th>
                        <th>Status</th>
                        <th>Joined</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($users)): ?>
                        <tr>
                            <td colspan="8" style="text-align: center; padding: 40px;">
                                No users found in the system.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($users as $user): ?>
                        <tr>
                            <td>
                                <strong><?= htmlspecialchars($user['full_name']) ?></strong>
                                <?php if ($user['is_guide'] > 0): ?>
                                    
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($user['email']) ?></td>
                            <td><?= htmlspecialchars($user['phone'] ?? 'N/A') ?></td>
                            <td>
                                <?php
                                $role = $user['role'] ?? 'customer';
                                $status = $user['status'] ?? 'active';
                                ?>
                                <span class="role-badge role-<?= $role ?>">
                                    <?= strtoupper($role) ?>
                                </span>
                            </td>
                            <td><?= $user['booking_count'] ?></td>
                            <td>
                                <span class="status-badge status-<?= $status ?>">
                                    <?= strtoupper($status) ?>
                                </span>
                            </td>
                            <td><?= date('M d, Y', strtotime($user['created_at'])) ?></td>
                            <td>
                                <?php if ($role != 'admin'): ?>
                                    <a href="?toggle_status=<?= $user['id'] ?>" class="btn btn-outline">
                                        <?= $status === 'active' ? 'Deactivate' : 'Activate' ?>
                                    </a>
                                    
                                    <?php if ($role == 'customer' && $user['is_guide'] == 0): ?>
                                        <a href="?make_guide=<?= $user['id'] ?>" class="btn btn-success" onclick="return confirm('Make this user a guide?')">Make Guide</a>
                                    <?php endif; ?>
                                    
                                    <a href="?delete=<?= $user['id'] ?>" class="btn btn-danger" onclick="return confirm('Delete this user?')">Delete</a>
                                <?php else: ?>
                                    <span class="role-badge role-admin">ADMIN</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </main>
    </div>
</body>
</html>