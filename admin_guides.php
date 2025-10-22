<?php
require_once 'config.php';
requireAdmin();

// Get all guides with user information
try {
    $guides = $pdo->query("
        SELECT g.*, u.status as user_status, u.role 
        FROM guides g 
        LEFT JOIN users u ON g.user_id = u.id 
        ORDER BY g.created_at DESC
    ")->fetchAll();
} catch (PDOException $e) {
    error_log("Error fetching guides: " . $e->getMessage());
    $guides = [];
}

// Handle status updates
if (isset($_GET['toggle_status'])) {
    $guide_id = (int)$_GET['toggle_status'];
    $stmt = $pdo->prepare("UPDATE guides SET status = IF(status='available','unavailable','available') WHERE id = ?");
    $stmt->execute([$guide_id]);
    redirect('admin_guides.php', 'Guide status updated!');
}

// Handle delete
if (isset($_GET['delete'])) {
    $guide_id = (int)$_GET['delete'];
    
    try {
        $pdo->beginTransaction();
        
        // First get the user_id from the guide
        $stmt = $pdo->prepare("SELECT user_id FROM guides WHERE id = ?");
        $stmt->execute([$guide_id]);
        $guide = $stmt->fetch();
        
        if ($guide) {
            // Delete the guide record
            $stmt = $pdo->prepare("DELETE FROM guides WHERE id = ?");
            $stmt->execute([$guide_id]);
            
            // Also delete the user account
            $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
            $stmt->execute([$guide['user_id']]);
        }
        
        $pdo->commit();
        redirect('admin_guides.php', 'Guide deleted successfully!');
    } catch (PDOException $e) {
        $pdo->rollBack();
        error_log("Error deleting guide: " . $e->getMessage());
        redirect('admin_guides.php', 'Error deleting guide!');
    }
}

$flash = getFlashMessage();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Guides - Admin</title>
    <style>
        /* Your existing CSS styles remain the same */
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: system-ui, -apple-system, sans-serif; background: #f8fafc; }
        .admin-layout { display: grid; grid-template-columns: 250px 1fr; min-height: 100vh; }
        .sidebar { background: #1f2937; color: #fff; padding: 20px; }
        .sidebar h2 { margin-bottom: 30px; font-size: 1.3rem; }
        .sidebar nav a { display: block; padding: 12px 16px; color: #d1d5db; text-decoration: none; margin-bottom: 4px; border-radius: 6px; }
        .sidebar nav a:hover, .sidebar nav a.active { background: #374151; color: #fff; }
        .main-content { padding: 30px; }
        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .page-header h1 { font-size: 1.8rem; color: #1f2937; }
        table { width: 100%; border-collapse: collapse; background: #fff; border-radius: 12px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #e5e7eb; }
        th { background: #f9fafb; font-weight: 600; color: #374151; }
        tr:hover { background: #f9fafb; }
        .badge { padding: 4px 10px; border-radius: 999px; font-size: 0.75rem; font-weight: 500; }
        .badge-success { background: #d1fae5; color: #065f46; }
        .badge-danger { background: #fee2e2; color: #b91c1c; }
        .badge-info { background: #dbeafe; color: #1e40af; }
        .btn { padding: 8px 16px; border-radius: 6px; text-decoration: none; display: inline-block; cursor: pointer; border: none; font-size: 0.875rem; font-weight: 500; }
        .btn-primary { background: #0ea5e9; color: #fff; }
        .btn-primary:hover { background: #0284c7; }
        .btn-outline { background: #fff; color: #374151; border: 1px solid #d1d5db; }
        .btn-outline:hover { background: #f9fafb; }
        .btn-danger { background: #dc2626; color: #fff; }
        .btn-danger:hover { background: #b91c1c; }
        .btn-sm { padding: 6px 12px; font-size: 0.75rem; }
        .alert { padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; }
        .alert-success { background: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; }
        .btn-group { display: flex; gap: 8px; }
        .text-muted { color: #6b7280; font-size: 0.875rem; }
        .actions-cell { white-space: nowrap; }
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
                <a href="admin_guides.php" class="active">Guides</a>
                <a href="admin_users.php">Users</a>
                <a href="logout.php">Logout</a>
            </nav>
        </aside>
        
        <main class="main-content">
            <div class="page-header">
                <h1>Manage Guides</h1>
                <a href="admin_create_guide.php" class="btn btn-primary">+ Add New Guide</a>
            </div>
            
            <?php if ($flash): ?>
                <div class="alert alert-success">
                    <?= htmlspecialchars($flash) ?>
                </div>
            <?php endif; ?>
            
            <?php if (empty($guides)): ?>
                <div class="alert alert-info">
                    No guides found. <a href="admin_create_guide.php" class="btn btn-primary btn-sm">Add your first guide</a>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Specialization</th>
                                <th>Experience</th>
                                <th>Rate/Day</th>
                                <th>Status</th>
                                <th class="actions-cell">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($guides as $guide): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($guide['name'] ?? 'Unnamed Guide') ?></strong></td>
                                <td><?= htmlspecialchars($guide['email'] ?? '') ?></td>
                                <td>
                                    <?php if (!empty($guide['phone'])): ?>
                                        <?= htmlspecialchars($guide['phone']) ?>
                                    <?php else: ?>
                                        <span class="text-muted">Not provided</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (!empty($guide['specialization'])): ?>
                                        <?= htmlspecialchars($guide['specialization']) ?>
                                    <?php else: ?>
                                        <span class="text-muted">Not set</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (!empty($guide['experience_years'])): ?>
                                        <?= $guide['experience_years'] ?> years
                                    <?php else: ?>
                                        <span class="text-muted">Not set</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (!empty($guide['rate_per_day'])): ?>
                                        LKR <?= number_format($guide['rate_per_day'], 2) ?>
                                    <?php else: ?>
                                        <span class="text-muted">Not set</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php
                                    $status = $guide['status'] ?? 'unavailable';
                                    $statusClass = $status === 'available' ? 'badge-success' : 'badge-danger';
                                    ?>
                                    <span class="badge <?= $statusClass ?>">
                                        <?= ucfirst($status) ?>
                                    </span>
                                </td>
                                <td class="actions-cell">
                                    <div class="btn-group">
                                        <a href="admin_edit_guide.php?id=<?= $guide['id'] ?>" class="btn btn-sm btn-outline">Edit</a>
                                        <a href="?toggle_status=<?= $guide['id'] ?>" class="btn btn-sm btn-outline">
                                            <?= ($guide['status'] ?? 'unavailable') === 'available' ? 'Make Unavailable' : 'Make Available' ?>
                                        </a>
                                        <a href="?delete=<?= $guide['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this guide? This will also delete their user account.')">Delete</a>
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

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const deleteLinks = document.querySelectorAll('a[href*="delete"]');
            deleteLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    if (!confirm('Are you sure you want to delete this guide? This will also delete their user account and cannot be undone.')) {
                        e.preventDefault();
                    }
                });
            });
        });
    </script>
</body>
</html>