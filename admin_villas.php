<?php
require_once 'config.php';
requireAdmin();

// Handle Add/Edit Villa
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name']);
    $price_per_night = (float)$_POST['price_per_night'];
    $status = sanitize($_POST['status']);
    
    if (isset($_POST['id']) && $_POST['id']) {
        // Update villa
        try {
            $stmt = $pdo->prepare("UPDATE villas SET name=?, price_per_night=?, status=?, updated_at=NOW() WHERE id=?");
            $stmt->execute([$name, $price_per_night, $status, $_POST['id']]);
            redirect('admin_villas.php', 'Villa updated successfully!');
        } catch (PDOException $e) {
            error_log("Update error: " . $e->getMessage());
            redirect('admin_villas.php', 'Error updating villa!', 'error');
        }
    } else {
        // Insert new villa
        try {
            $stmt = $pdo->prepare("INSERT INTO villas (name, price_per_night, status, created_at, updated_at) VALUES (?, ?, ?, NOW(), NOW())");
            $stmt->execute([$name, $price_per_night, $status]);
            redirect('admin_villas.php', 'Villa added successfully!');
        } catch (PDOException $e) {
            error_log("Insert error: " . $e->getMessage());
            redirect('admin_villas.php', 'Error adding villa!', 'error');
        }
    }
}

// Handle status toggle - FIXED WITH PROPER DEBUGGING
if (isset($_GET['toggle_status'])) {
    $villa_id = (int)$_GET['toggle_status'];
    
    error_log("DEBUG - Toggle Status Requested for ID: " . $villa_id);
    
    try {
        // First check if villa exists and get current status
        $check_stmt = $pdo->prepare("SELECT id, name, status FROM villas WHERE id = ?");
        $check_stmt->execute([$villa_id]);
        $villa = $check_stmt->fetch();
        
        if (!$villa) {
            error_log("DEBUG - Villa not found for ID: " . $villa_id);
            redirect('admin_villas.php', 'Error: Villa not found!', 'error');
        }
        
        // Determine new status
        $current_status = $villa['status'];
        $new_status = ($current_status === 'active') ? 'inactive' : 'active';
        
        error_log("DEBUG - Current Status: " . $current_status);
        error_log("DEBUG - New Status: " . $new_status);
        
        // Update status
        $stmt = $pdo->prepare("UPDATE villas SET status = ?, updated_at = NOW() WHERE id = ?");
        $stmt->execute([$new_status, $villa_id]);
        
        $rows_affected = $stmt->rowCount();
        error_log("DEBUG - Rows Affected: " . $rows_affected);
        
        if ($rows_affected > 0) {
            redirect('admin_villas.php', 'Villa "' . htmlspecialchars($villa['name']) . '" status changed to ' . $new_status . '!');
        } else {
            redirect('admin_villas.php', 'Error: Could not update villa status!', 'error');
        }
    } catch (PDOException $e) {
        error_log("Status toggle error: " . $e->getMessage());
        redirect('admin_villas.php', 'Error updating villa status!', 'error');
    }
}

// Handle delete
if (isset($_GET['delete'])) {
    $villa_id = (int)$_GET['delete'];
    
    // Verify villa exists first
    try {
        $check_stmt = $pdo->prepare("SELECT id, name FROM villas WHERE id = ?");
        $check_stmt->execute([$villa_id]);
        $villa = $check_stmt->fetch();
        
        if (!$villa) {
            redirect('admin_villas.php', 'Error: Villa not found!', 'error');
        }
        
        // First check if villa has any bookings
        $booking_check = $pdo->prepare("SELECT COUNT(*) as booking_count FROM bookings WHERE villa_id = ?");
        $booking_check->execute([$villa_id]);
        $has_bookings = $booking_check->fetch()['booking_count'] > 0;
        
        if ($has_bookings) {
            // Use soft delete if there are bookings
            $stmt = $pdo->prepare("UPDATE villas SET status = 'deleted', updated_at = NOW() WHERE id = ?");
            $stmt->execute([$villa_id]);
            
            if ($stmt->rowCount() > 0) {
                redirect('admin_villas.php', 'Villa "' . htmlspecialchars($villa['name']) . '" has been soft deleted (had existing bookings)!');
            } else {
                redirect('admin_villas.php', 'Error: Could not delete villa!', 'error');
            }
        } else {
            // Use hard delete if no bookings
            $stmt = $pdo->prepare("DELETE FROM villas WHERE id = ?");
            $stmt->execute([$villa_id]);
            
            if ($stmt->rowCount() > 0) {
                redirect('admin_villas.php', 'Villa "' . htmlspecialchars($villa['name']) . '" has been permanently deleted!');
            } else {
                redirect('admin_villas.php', 'Error: Could not delete villa!', 'error');
            }
        }
        
    } catch (PDOException $e) {
        error_log("Delete error: " . $e->getMessage());
        
        // If hard delete fails, try soft delete as fallback
        try {
            $stmt = $pdo->prepare("UPDATE villas SET status = 'deleted', updated_at = NOW() WHERE id = ?");
            $stmt->execute([$villa_id]);
            
            if ($stmt->rowCount() > 0) {
                redirect('admin_villas.php', 'Villa "' . htmlspecialchars($villa['name']) . '" has been marked as deleted!');
            } else {
                redirect('admin_villas.php', 'Error: Could not delete villa!', 'error');
            }
        } catch (PDOException $e2) {
            error_log("Soft delete fallback error: " . $e2->getMessage());
            redirect('admin_villas.php', 'Error: Database constraint prevents deletion!', 'error');
        }
    }
}

// Get all villas
try {
    // Check if 'deleted' status exists in the table
    $status_check = $pdo->query("SELECT DISTINCT status FROM villas")->fetchAll(PDO::FETCH_COLUMN);
    
    if (in_array('deleted', $status_check)) {
        $villas = $pdo->query("SELECT * FROM villas WHERE status != 'deleted' ORDER BY id DESC")->fetchAll();
    } else {
        $villas = $pdo->query("SELECT * FROM villas ORDER BY id DESC")->fetchAll();
    }
} catch (PDOException $e) {
    error_log("Error fetching villas: " . $e->getMessage());
    $villas = [];
}

$flash = getFlashMessage();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Villas - Admin</title>
    <style>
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
        .btn { padding: 10px 16px; border-radius: 8px; text-decoration: none; display: inline-block; cursor: pointer; border: none; font-size: 0.875rem; font-weight: 500; transition: all 0.2s; }
        .btn-primary { background: #0ea5e9; color: #fff; }
        .btn-primary:hover { background: #0284c7; }
        .btn-outline { background: #fff; color: #374151; border: 1px solid #d1d5db; }
        .btn-outline:hover { background: #f9fafb; }
        .btn-danger { background: #dc2626; color: #fff; }
        .btn-danger:hover { background: #b91c1c; }
        .btn-warning { background: #d97706; color: #fff; }
        .btn-warning:hover { background: #b45309; }
        .btn-success { background: #16a34a; color: #fff; }
        .btn-success:hover { background: #15803d; }
        .btn-sm { padding: 6px 12px; font-size: 0.75rem; }
        table { width: 100%; border-collapse: collapse; background: #fff; border-radius: 12px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #e5e7eb; }
        th { background: #f9fafb; font-weight: 600; color: #374151; }
        tr:hover { background: #f9fafb; }
        .badge { padding: 4px 10px; border-radius: 999px; font-size: 0.75rem; font-weight: 500; }
        .badge-success { background: #d1fae5; color: #065f46; }
        .badge-danger { background: #fee2e2; color: #b91c1c; }
        .badge-warning { background: #fef3c7; color: #92400e; }
        .modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; }
        .modal-content { background: #fff; margin: 50px auto; padding: 24px; border-radius: 12px; width: 500px; max-width: 90%; max-height: 80vh; overflow-y: auto; }
        .modal-content h3 { margin-bottom: 20px; font-size: 1.25rem; color: #1f2937; }
        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; margin-bottom: 6px; font-weight: 600; color: #374151; }
        .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 10px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 0.875rem; }
        .form-group input:focus, .form-group select:focus, .form-group textarea:focus { outline: none; border-color: #0ea5e9; box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.1); }
        .alert { padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; }
        .alert-success { background: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; }
        .alert-error { background: #fee2e2; color: #b91c1c; border: 1px solid #fca5a5; }
        .alert-info { background: #dbeafe; color: #1e40af; border: 1px solid #93c5fd; }
        .btn-group { display: flex; gap: 8px; }
        .actions-cell { white-space: nowrap; }
        .text-muted { color: #6b7280; }
    </style>
</head>
<body>
    <div class="admin-layout">
        <aside class="sidebar">
            <h2>Admin Panel</h2>
            <nav>
                <a href="admin_dashboard.php">Dashboard</a>
                <a href="admin_bookings.php">Bookings</a>
                <a href="admin_villas.php" class="active">Villas</a>
                <a href="admin_vehicles.php">Vehicles</a>
                <a href="admin_guides.php">Guides</a>
                <a href="admin_users.php">Users</a>
                <a href="admin_reviews.php">Reviews</a>
                <a href="logout.php">Logout</a>
            </nav>
        </aside>
        
        <main class="main-content">
            <div class="page-header">
                <h1>Manage Villas</h1>
                <button class="btn btn-primary" onclick="showVillaForm()">+ Add Villa</button>
            </div>
            
            <?php if ($flash): ?>
                <div class="alert alert-<?= strpos($flash, 'Error') !== false ? 'error' : 'success' ?>">
                    <?= htmlspecialchars($flash) ?>
                </div>
            <?php endif; ?>
            
            <?php if (empty($villas)): ?>
                <div class="alert alert-info">
                    No villas found. Click "Add Villa" to create your first villa.
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Price/Night</th>
                                <th>Status</th>
                                <th class="actions-cell">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($villas as $villa): ?>
                            <tr>
                                <td><?= $villa['id'] ?></td>
                                <td><strong><?= htmlspecialchars($villa['name'] ?? 'Unnamed Villa') ?></strong></td>
                                <td>
                                    <?php if (isset($villa['price_per_night']) && $villa['price_per_night'] > 0): ?>
                                        LKR <?= number_format($villa['price_per_night'], 2) ?>
                                    <?php else: ?>
                                        <span class="text-muted">Not set</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php
                                    $status = $villa['status'] ?? 'inactive';
                                    $statusClass = $status === 'active' ? 'badge-success' : 'badge-danger';
                                    ?>
                                    <span class="badge <?= $statusClass ?>">
                                        <?= ucfirst($status) ?>
                                    </span>
                                </td>
                                <td class="actions-cell">
                                    <div class="btn-group">
                                        <button class="btn btn-sm btn-outline" onclick='editVilla(<?= json_encode($villa) ?>)'>Edit</button>
                                        <?php if ($villa['status'] === 'active'): ?>
                                            <a href="?toggle_status=<?= $villa['id'] ?>" class="btn btn-sm btn-warning">Deactivate</a>
                                        <?php else: ?>
                                            <a href="?toggle_status=<?= $villa['id'] ?>" class="btn btn-sm btn-success">Activate</a>
                                        <?php endif; ?>
                                        <a href="?delete=<?= $villa['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirmDelete(<?= $villa['id'] ?>, '<?= htmlspecialchars(addslashes($villa['name'])) ?>')">Delete</a>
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

    <!-- Villa Form Modal -->
    <div id="villaModal" class="modal">
        <div class="modal-content">
            <h3 id="modalTitle">Add Villa</h3>
            <form method="POST" id="villaForm">
                <input type="hidden" name="id" id="villa_id">
                
                <div class="form-group">
                    <label>Name *</label>
                    <input type="text" name="name" id="villa_name" required>
                </div>
                
                <div class="form-group">
                    <label>Price per Night (LKR)</label>
                    <input type="number" name="price_per_night" id="villa_price" step="0.01" min="0" value="0">
                </div>
                
                <div class="form-group">
                    <label>Status</label>
                    <select name="status" id="villa_status" required>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
                
                <div style="display: flex; gap: 10px; justify-content: flex-end;">
                    <button type="submit" class="btn btn-primary">Save Villa</button>
                    <button type="button" class="btn btn-outline" onclick="closeModal()">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function showVillaForm() {
            document.getElementById('modalTitle').textContent = 'Add Villa';
            document.getElementById('villa_id').value = '';
            document.getElementById('villa_name').value = '';
            document.getElementById('villa_price').value = '';
            document.getElementById('villa_status').value = 'active';
            document.getElementById('villaModal').style.display = 'block';
        }
        
        function editVilla(villa) {
            document.getElementById('modalTitle').textContent = 'Edit Villa';
            document.getElementById('villa_id').value = villa.id;
            document.getElementById('villa_name').value = villa.name || '';
            document.getElementById('villa_price').value = villa.price_per_night || '';
            document.getElementById('villa_status').value = villa.status || 'active';
            document.getElementById('villaModal').style.display = 'block';
        }
        
        function closeModal() {
            document.getElementById('villaModal').style.display = 'none';
        }
        
        function confirmDelete(villaId, villaName) {
            return confirm('Are you sure you want to delete Villa #' + villaId + ' "' + villaName + '"? This action cannot be undone.');
        }
        
        // Close modal when clicking outside
        window.onclick = function(event) {
            if (event.target == document.getElementById('villaModal')) {
                closeModal();
            }
        }

        // Prevent form resubmission on page refresh
        if (window.history.replaceState) {
            window.history.replaceState(null, null, window.location.href);
        }
    </script>
</body>
</html>