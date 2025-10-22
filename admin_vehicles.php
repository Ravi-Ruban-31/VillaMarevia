<?php
require_once 'config.php';
requireAdmin();

// Handle Add/Edit Vehicle
// Handle Add/Edit Vehicle
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name']);
    $type = sanitize($_POST['type']);
    $capacity = (int)$_POST['capacity'];
    $price_per_day = (float)$_POST['price_per_day'];
    // Remove description and features until columns exist
    // $description = sanitize($_POST['description']);
    // $features = sanitize($_POST['features'] ?? '');
    $status = sanitize($_POST['status']);
    
    if (isset($_POST['id']) && $_POST['id']) {
        // Update vehicle - without description and features
        $stmt = $pdo->prepare("UPDATE vehicles SET name=?, type=?, capacity=?, price_per_day=?, status=? WHERE id=?");
        $stmt->execute([$name, $type, $capacity, $price_per_day, $status, $_POST['id']]);
        redirect('admin_vehicles.php', 'Vehicle updated successfully!');
    } else {
        // Insert new vehicle - without description and features
        $stmt = $pdo->prepare("INSERT INTO vehicles (name, type, capacity, price_per_day, status) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$name, $type, $capacity, $price_per_day, $status]);
        redirect('admin_vehicles.php', 'Vehicle added successfully!');
    }
}

// Handle status toggle
if (isset($_GET['toggle_status'])) {
    $vehicle_id = (int)$_GET['toggle_status'];
    $stmt = $pdo->prepare("UPDATE vehicles SET status = IF(status='available','unavailable','available') WHERE id = ?");
    $stmt->execute([$vehicle_id]);
    redirect('admin_vehicles.php', 'Vehicle status updated!');
}

// Handle delete
if (isset($_GET['delete'])) {
    $vehicle_id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM vehicles WHERE id = ?");
    $stmt->execute([$vehicle_id]);
    redirect('admin_vehicles.php', 'Vehicle deleted successfully!');
}

// Get all vehicles
$vehicles = $pdo->query("SELECT * FROM vehicles ORDER BY created_at DESC")->fetchAll();

$flash = getFlashMessage();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Vehicles - Admin</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .admin-layout { display: grid; grid-template-columns: 250px 1fr; min-height: 100vh; }
        .sidebar { background: #1f2937; color: #fff; padding: 20px; }
        .sidebar nav a { display: block; padding: 12px 16px; color: #d1d5db; text-decoration: none; margin-bottom: 4px; }
        .sidebar nav a.active { background: #374151; color: #fff; }
        .main-content { padding: 30px; }
        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .btn { padding: 10px 16px; border-radius: 8px; text-decoration: none; display: inline-block; cursor: pointer; border: none; }
        .btn-primary { background: #0ea5e9; color: #fff; }
        .btn-outline { background: #fff; color: #374151; border: 1px solid #d1d5db; }
        .btn-danger { background: #dc2626; color: #fff; }
        .btn-sm { padding: 6px 12px; font-size: 0.85rem; }
        table { width: 100%; border-collapse: collapse; background: #fff; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #e5e7eb; }
        th { background: #f9fafb; }
        .badge { padding: 4px 10px; border-radius: 999px; font-size: 0.85rem; }
        .badge-success { background: #d1fae5; color: #065f46; }
        .badge-danger { background: #fee2e2; color: #b91c1c; }
        .modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); }
        .modal-content { background: #fff; margin: 50px auto; padding: 20px; border-radius: 12px; width: 600px; max-width: 90%; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: 600; }
        .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 6px; }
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
                <a href="admin_vehicles.php" class="active">Vehicles</a>
                <a href="admin_guides.php">Guides</a>
                <a href="admin_users.php">Users</a>
                <a href="admin_reviews.php">Reviews</a>
                <a href="logout.php">Logout</a>
            </nav>
        </aside>
        
        <main class="main-content">
            <div class="page-header">
                <h1>Manage Vehicles</h1>
                <button class="btn btn-primary" onclick="showVehicleForm()">+ Add Vehicle</button>
            </div>
            
            <?php if ($flash): ?>
                <div class="alert alert-<?= $flash['type'] ?>"><?= htmlspecialchars($flash['message']) ?></div>
            <?php endif; ?>
            
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Type</th>
                        <th>Capacity</th>
                        <th>Price/Day</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($vehicles as $vehicle): ?>
                    <tr>
                        <td><?= htmlspecialchars($vehicle['name']) ?></td>
                        <td><?= htmlspecialchars($vehicle['type']) ?></td>
                        <td><?= $vehicle['capacity'] ?> seats</td>
                        <td><?= formatPrice($vehicle['price_per_day']) ?></td>
                        <td>
                            <span class="badge <?= $vehicle['status'] === 'available' ? 'badge-success' : 'badge-danger' ?>">
                                <?= ucfirst($vehicle['status']) ?>
                            </span>
                        </td>
                        <td>
                            <button class="btn btn-sm btn-outline" onclick='editVehicle(<?= json_encode($vehicle) ?>)'>Edit</button>
                            <a href="?toggle_status=<?= $vehicle['id'] ?>" class="btn btn-sm btn-outline">
                                <?= $vehicle['status'] === 'available' ? 'Make Unavailable' : 'Make Available' ?>
                            </a>
                            <a href="?delete=<?= $vehicle['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </main>
    </div>

    <!-- Vehicle Form Modal -->
    <div id="vehicleModal" class="modal">
        <div class="modal-content">
            <h3 id="modalTitle">Add Vehicle</h3>
            <form method="POST">
                <input type="hidden" name="id" id="vehicle_id">
                
                <div class="form-group">
                    <label>Name *</label>
                    <input type="text" name="name" id="vehicle_name" required>
                </div>
                
                <div class="form-group">
                    <label>Type *</label>
                    <select name="type" id="vehicle_type" required>
                        <option value="Sedan">Sedan</option>
                        <option value="SUV">SUV</option>
                        <option value="Van">Van</option>
                        <option value="Scooter">Scooter</option>
                        <option value="Jeep">Jeep</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Capacity (seats) *</label>
                    <input type="number" name="capacity" id="vehicle_capacity" required min="1">
                </div>
                
                <div class="form-group">
                    <label>Price per Day (<?= CURRENCY_SYMBOL ?>) *</label>
                    <input type="number" name="price_per_day" id="vehicle_price" step="0.01" min="0" required>
                </div>
                
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" id="vehicle_description" rows="4"></textarea>
                </div>
                
                <div class="form-group">
                    <label>Features (comma separated)</label>
                    <input type="text" name="features" id="vehicle_features" placeholder="AC, GPS, Bluetooth...">
                </div>
                
                <div class="form-group">
                    <label>Status</label>
                    <select name="status" id="vehicle_status" required>
                        <option value="available">Available</option>
                        <option value="unavailable">Unavailable</option>
                    </select>
                </div>
                
                <div style="display: flex; gap: 10px;">
                    <button type="submit" class="btn btn-primary">Save Vehicle</button>
                    <button type="button" class="btn btn-outline" onclick="closeModal()">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function showVehicleForm() {
            document.getElementById('modalTitle').textContent = 'Add Vehicle';
            document.getElementById('vehicle_id').value = '';
            document.getElementById('vehicle_name').value = '';
            document.getElementById('vehicle_type').value = 'Sedan';
            document.getElementById('vehicle_capacity').value = '';
            document.getElementById('vehicle_price').value = '';
            document.getElementById('vehicle_description').value = '';
            document.getElementById('vehicle_features').value = '';
            document.getElementById('vehicle_status').value = 'available';
            document.getElementById('vehicleModal').style.display = 'block';
        }
        
        function editVehicle(vehicle) {
            document.getElementById('modalTitle').textContent = 'Edit Vehicle';
            document.getElementById('vehicle_id').value = vehicle.id;
            document.getElementById('vehicle_name').value = vehicle.name;
            document.getElementById('vehicle_type').value = vehicle.type;
            document.getElementById('vehicle_capacity').value = vehicle.capacity;
            document.getElementById('vehicle_price').value = vehicle.price_per_day;
            document.getElementById('vehicle_description').value = vehicle.description || '';
            document.getElementById('vehicle_features').value = vehicle.features || '';
            document.getElementById('vehicle_status').value = vehicle.status;
            document.getElementById('vehicleModal').style.display = 'block';
        }
        
        function closeModal() {
            document.getElementById('vehicleModal').style.display = 'none';
        }
        
        window.onclick = function(event) {
            if (event.target == document.getElementById('vehicleModal')) {
                closeModal();
            }
        }
    </script>
</body>
</html>