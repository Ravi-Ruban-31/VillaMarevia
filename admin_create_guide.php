<?php
require_once 'config.php';
requireAdmin();

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $rate_per_day = floatval($_POST['rate_per_day'] ?? 0);
    $specialization = trim($_POST['specialization'] ?? '');
    $experience_years = intval($_POST['experience_years'] ?? 0);
    $languages = trim($_POST['languages'] ?? '');
    $description = trim($_POST['description'] ?? '');

    // Validation
    if (empty($name)) {
        $errors[] = "Name is required";
    }
    
    if (empty($email)) {
        $errors[] = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format";
    }
    
    if (empty($password)) {
        $errors[] = "Password is required";
    } elseif (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters long";
    } elseif ($password !== $confirm_password) {
        $errors[] = "Passwords do not match";
    }

    if (empty($errors)) {
        try {
            $pdo->beginTransaction();

            // Check if email already exists in users table
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            
            if ($stmt->fetch()) {
                $errors[] = "A user with this email already exists";
            } else {
                // Hash the password
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                
                // 1. First, create user account
                $stmt = $pdo->prepare("
                    INSERT INTO users (email, password, full_name, phone, role, status, created_at) 
                    VALUES (?, ?, ?, ?, 'guide', 'active', NOW())
                ");
                
                $userResult = $stmt->execute([
                    $email,
                    $hashed_password,
                    $name,
                    $phone
                ]);
                
                if ($userResult) {
                    $user_id = $pdo->lastInsertId();
                    
                    // 2. Then, create guide profile
                    $stmt = $pdo->prepare("
                        INSERT INTO guides 
                        (user_id, name, email, phone, specialization, experience_years, languages, description, rate_per_day, status, created_at) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'available', NOW())
                    ");
                    
                    $guideResult = $stmt->execute([
                        $user_id,
                        $name,
                        $email,
                        $phone,
                        $specialization,
                        $experience_years,
                        $languages,
                        $description,
                        $rate_per_day
                    ]);
                    
                    if ($guideResult) {
                        $pdo->commit();
                        redirect('admin_guides.php', 'Guide created successfully!');
                    } else {
                        $pdo->rollBack();
                        $errors[] = "Failed to create guide profile";
                    }
                } else {
                    $pdo->rollBack();
                    $errors[] = "Failed to create user account";
                }
            }
        } catch (PDOException $e) {
            $pdo->rollBack();
            error_log("Error creating guide: " . $e->getMessage());
            $errors[] = "Database error: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Guide - Admin</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: system-ui, -apple-system, sans-serif; background: #f8fafc; }
        .admin-layout { display: grid; grid-template-columns: 250px 1fr; min-height: 100vh; }
        .sidebar { background: #1f2937; color: #fff; padding: 20px; }
        .sidebar h2 { margin-bottom: 30px; font-size: 1.3rem; }
        .sidebar nav a { display: block; padding: 12px 16px; color: #d1d5db; text-decoration: none; margin-bottom: 4px; border-radius: 6px; }
        .sidebar nav a:hover, .sidebar nav a.active { background: #374151; color: #fff; }
        .main-content { padding: 30px; }
        .page-header { margin-bottom: 30px; }
        .page-header h1 { font-size: 1.8rem; color: #1f2937; margin-bottom: 10px; }
        .form-container { max-width: 600px; background: #fff; padding: 30px; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-weight: 500; color: #374151; }
        .form-control { width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 1rem; }
        .form-control:focus { outline: none; border-color: #0ea5e9; box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.1); }
        .btn { padding: 10px 20px; border-radius: 6px; text-decoration: none; display: inline-block; cursor: pointer; border: none; font-size: 0.875rem; font-weight: 500; }
        .btn-primary { background: #0ea5e9; color: #fff; }
        .btn-primary:hover { background: #0284c7; }
        .btn-outline { background: #fff; color: #374151; border: 1px solid #d1d5db; }
        .btn-outline:hover { background: #f9fafb; }
        .alert { padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; }
        .alert-danger { background: #fee2e2; color: #b91c1c; border: 1px solid #fecaca; }
        .text-muted { color: #6b7280; font-size: 0.875rem; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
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
                <h1>Add New Guide</h1>
                <p class="text-muted">Create a new guide account with login credentials</p>
            </div>
            
            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <strong>Error!</strong>
                    <ul style="margin-left: 20px; margin-top: 8px;">
                        <?php foreach ($errors as $error): ?>
                            <li><?= htmlspecialchars($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
            
            <div class="form-container">
                <form method="POST" action="">
                    <div class="form-group">
                        <label for="name">Full Name *</label>
                        <input type="text" id="name" name="name" class="form-control" 
                               value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email Address *</label>
                        <input type="email" id="email" name="email" class="form-control" 
                               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="password">Password *</label>
                            <input type="password" id="password" name="password" class="form-control" required>
                            <p class="text-muted">Minimum 6 characters</p>
                        </div>
                        
                        <div class="form-group">
                            <label for="confirm_password">Confirm Password *</label>
                            <input type="password" id="confirm_password" name="confirm_password" class="form-control" required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" name="phone" class="form-control" 
                                   value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="rate_per_day">Rate per Day (LKR)</label>
                            <input type="number" id="rate_per_day" name="rate_per_day" class="form-control" 
                                   value="<?= htmlspecialchars($_POST['rate_per_day'] ?? '5000') ?>" step="0.01" min="0">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="specialization">Specialization</label>
                            <input type="text" id="specialization" name="specialization" class="form-control" 
                                   value="<?= htmlspecialchars($_POST['specialization'] ?? '') ?>" 
                                   placeholder="e.g., Historical, Wildlife, Adventure">
                        </div>
                        
                        <div class="form-group">
                            <label for="experience_years">Experience (years)</label>
                            <input type="number" id="experience_years" name="experience_years" class="form-control" 
                                   value="<?= htmlspecialchars($_POST['experience_years'] ?? '1') ?>" min="0" max="50">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="languages">Languages</label>
                        <input type="text" id="languages" name="languages" class="form-control" 
                               value="<?= htmlspecialchars($_POST['languages'] ?? '') ?>" 
                               placeholder="e.g., English, Sinhala, Tamil">
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" class="form-control" rows="4" 
                                  placeholder="Tell us about this guide's background and expertise..."><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">Create Guide</button>
                        <a href="admin_guides.php" class="btn btn-outline">Cancel</a>
                    </div>
                </form>
            </div>
        </main>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const password = document.getElementById('password');
            const confirmPassword = document.getElementById('confirm_password');
            
            function validatePassword() {
                if (password.value !== confirmPassword.value) {
                    confirmPassword.setCustomValidity("Passwords don't match");
                } else {
                    confirmPassword.setCustomValidity('');
                }
            }
            
            password.addEventListener('change', validatePassword);
            confirmPassword.addEventListener('keyup', validatePassword);
        });
    </script>
</body>
</html>