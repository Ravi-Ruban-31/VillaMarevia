<?php
require_once 'config.php';
requireGuide();

// Get guide info
$stmt = $pdo->prepare("SELECT g.*, u.full_name, u.email, u.phone FROM guides g JOIN users u ON g.user_id = u.id WHERE g.user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$guide = $stmt->fetch();

if (!$guide) {
    redirect('guide_dashboard.php', 'Guide profile not found', 'error');
}

$error = '';
$success = '';

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_profile'])) {
        // Profile update
        $rate_per_day = (float)$_POST['rate_per_day'];
        $status = sanitize($_POST['status']);
        $bio = sanitize($_POST['bio'] ?? '');
        $phone = sanitize($_POST['phone'] ?? '');
        
        try {
            $pdo->beginTransaction();
            
            // Update guide info
            $stmt = $pdo->prepare("UPDATE guides SET rate_per_day = ?, status = ?, bio = ? WHERE user_id = ?");
            $stmt->execute([$rate_per_day, $status, $bio, $_SESSION['user_id']]);
            
            // Update user phone
            $stmt = $pdo->prepare("UPDATE users SET phone = ? WHERE id = ?");
            $stmt->execute([$phone, $_SESSION['user_id']]);
            
            $pdo->commit();
            $success = 'Profile updated successfully!';
        } catch (Exception $e) {
            $pdo->rollBack();
            $error = 'Failed to update profile: ' . $e->getMessage();
        }
        
    } elseif (isset($_POST['change_password'])) {
        // Password change
        $current_password = $_POST['current_password'];
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];
        
        // Validate inputs
        if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
            $error = 'All password fields are required';
        } elseif ($new_password !== $confirm_password) {
            $error = 'New passwords do not match';
        } elseif (strlen($new_password) < 8) {
            $error = 'New password must be at least 8 characters long';
        } else {
            // Verify current password
            $stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
            $stmt->execute([$_SESSION['user_id']]);
            $user = $stmt->fetch();
            
            if ($user && password_verify($current_password, $user['password'])) {
                // Update password
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
                
                if ($stmt->execute([$hashed_password, $_SESSION['user_id']])) {
                    $success = 'Password changed successfully!';
                } else {
                    $error = 'Failed to update password';
                }
            } else {
                $error = 'Current password is incorrect';
            }
        }
    }
}

// Refresh guide data after update
$stmt = $pdo->prepare("SELECT g.*, u.full_name, u.email, u.phone FROM guides g JOIN users u ON g.user_id = u.id WHERE g.user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$guide = $stmt->fetch();

$flash = getFlashMessage();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile - Guide Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: system-ui; background: #f8fafc; }
        .guide-layout { display: grid; grid-template-columns: 250px 1fr; min-height: 100vh; }
        
        /* Sidebar */
        .sidebar { background: #1f2937; color: #fff; padding: 20px; }
        .sidebar h2 { margin: 0 0 10px; font-size: 1.3rem; }
        .sidebar nav a { display: block; padding: 12px 16px; color: #d1d5db; text-decoration: none; border-radius: 8px; margin-bottom: 4px; }
        .sidebar nav a:hover, .sidebar nav a.active { background: #374151; color: #fff; }
        .logout-btn { margin-top: 30px; padding: 10px; background: #dc2626; color: #fff; text-align: center; border-radius: 8px; text-decoration: none; display: block; }
        
        /* Main content */
        .main-content { padding: 30px; }
        .page-header { margin-bottom: 30px; }
        .page-header h1 { margin: 0 0 8px; font-size: 2rem; }
        
        /* Sections */
        .section { background: #fff; border: 1px solid #e5e7eb; border-radius: 12px; padding: 24px; margin-bottom: 30px; }
        .section h2 { margin: 0 0 20px; font-size: 1.3rem; color: #1f2937; border-bottom: 2px solid #f3f4f6; padding-bottom: 10px; }
        
        /* Forms */
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 600; color: #374151; }
        .form-group input, .form-group select, .form-group textarea { 
            width: 100%; 
            padding: 12px; 
            border: 1px solid #d1d5db; 
            border-radius: 8px; 
            font-size: 1rem;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .form-group input:focus, .form-group select:focus, .form-group textarea:focus { 
            outline: none; 
            border-color: #0ea5e9; 
            box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.1); 
        }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        
        /* Buttons */
        .btn { 
            padding: 12px 24px; 
            border-radius: 8px; 
            cursor: pointer; 
            border: none; 
            font-weight: 600;
            font-size: 0.95rem;
            transition: all 0.2s;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }
        .btn-primary { 
            background: linear-gradient(135deg, #0ea5e9, #22c55e); 
            color: #fff; 
        }
        .btn-primary:hover { 
            box-shadow: 0 4px 12px rgba(14, 165, 233, 0.3);
            transform: translateY(-1px);
        }
        .btn-outline { 
            background: #fff; 
            color: #374151; 
            border: 1px solid #d1d5db; 
        }
        .btn-outline:hover {
            background: #f9fafb;
            border-color: #9ca3af;
        }
        .btn-danger { 
            background: #dc2626; 
            color: #fff; 
        }
        .btn-danger:hover {
            background: #b91c1c;
        }
        
        /* Alerts */
        .alert { 
            padding: 14px 16px; 
            border-radius: 8px; 
            margin-bottom: 20px; 
            border: 1px solid;
        }
        .alert-success { 
            background: #f0fdf4; 
            border-color: #bbf7d0; 
            color: #166534; 
        }
        .alert-error { 
            background: #fef2f2; 
            border-color: #fecaca; 
            color: #991b1b; 
        }
        
        /* Help text */
        .help-text { 
            font-size: 0.85rem; 
            color: #6b7280; 
            margin-top: 6px; 
            display: block;
        }
        .required { color: #dc2626; }
        
        /* Password strength */
        .password-strength {
            margin-top: 8px;
            height: 4px;
            border-radius: 2px;
            background: #e5e7eb;
            overflow: hidden;
        }
        .password-strength-fill {
            height: 100%;
            transition: width 0.3s, background-color 0.3s;
        }
        
        /* Tabs */
        .tabs { display: flex; border-bottom: 1px solid #e5e7eb; margin-bottom: 24px; }
        .tab { 
            padding: 12px 24px; 
            cursor: pointer; 
            border-bottom: 2px solid transparent;
            font-weight: 600;
            color: #6b7280;
            transition: all 0.2s;
        }
        .tab.active { 
            color: #0ea5e9; 
            border-bottom-color: #0ea5e9; 
        }
        .tab-content { display: none; }
        .tab-content.active { display: block; }
        
        @media (max-width: 768px) {
            .guide-layout { grid-template-columns: 1fr; }
            .form-row { grid-template-columns: 1fr; }
            .tabs { flex-direction: column; }
            .tab { border-bottom: none; border-left: 2px solid transparent; }
            .tab.active { border-left-color: #0ea5e9; }
        }
    </style>
</head>
<body>
    <div class="guide-layout">
        <aside class="sidebar">
            <h2>Guide Panel</h2>
            <nav>
                <a href="guide_dashboard.php">Dashboard</a>
                <a href="guide_booking.php">My Bookings</a>
                <a href="guide_profile.php" class="active">Edit Profile</a>
            </nav>
            <a href="logout.php" class="logout-btn">Logout</a>
        </aside>
        
        <main class="main-content">
            <div class="page-header">
                <h1>Edit Profile</h1>
                <p>Manage your guide profile and account settings</p>
            </div>
            
            <?php if ($flash): ?>
                <div class="alert alert-<?= $flash['type'] ?>"><?= htmlspecialchars($flash['message']) ?></div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?= $error ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?= $success ?></div>
            <?php endif; ?>
            
            <div class="tabs">
                <div class="tab active" onclick="switchTab('profile')">Profile Information</div>
                <div class="tab" onclick="switchTab('password')">Change Password</div>
            </div>
            
            <!-- Profile Information Tab -->
            <div id="profile-tab" class="tab-content active">
                <div class="section">
                    <h2>Profile Information</h2>
                    <form method="POST">
                        <input type="hidden" name="update_profile" value="1">
                        
                        <div class="form-group">
                            <label>Full Name <span class="required">*</span></label>
                            <input type="text" value="<?= htmlspecialchars($guide['full_name']) ?>" disabled>
                            <span class="help-text">Contact admin to change your name</span>
                        </div>
                        
                        <div class="form-group">
                            <label>Email <span class="required">*</span></label>
                            <input type="email" value="<?= htmlspecialchars($guide['email']) ?>" disabled>
                            <span class="help-text">Contact admin to change your email</span>
                        </div>
                        
                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" name="phone" id="phone" value="<?= htmlspecialchars($guide['phone'] ?? '') ?>" placeholder="+94 77 123 4567">
                            <span class="help-text">Your contact number for bookings</span>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="rate_per_day">Daily Rate (<?= CURRENCY_SYMBOL ?>) <span class="required">*</span></label>
                                <input type="number" name="rate_per_day" id="rate_per_day" value="<?= $guide['rate_per_day'] ?>" step="0.01" min="0" required>
                                <span class="help-text">Your daily guiding rate</span>
                            </div>
                            
                            <div class="form-group">
                                <label for="status">Availability Status <span class="required">*</span></label>
                                <select name="status" id="status" required>
                                    <option value="available" <?= $guide['status'] === 'available' ? 'selected' : '' ?>>Available</option>
                                    <option value="unavailable" <?= $guide['status'] === 'unavailable' ? 'selected' : '' ?>>Unavailable</option>
                                </select>
                                <span class="help-text">Your current availability status</span>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="bio">Bio/Description</label>
                            <textarea name="bio" id="bio" rows="6" placeholder="Tell guests about your experience, specialties, languages spoken, and areas of expertise..."><?= htmlspecialchars($guide['bio'] ?? '') ?></textarea>
                            <span class="help-text">This will be shown to potential clients</span>
                        </div>
                        
                        <div style="display: flex; gap: 12px; margin-top: 24px;">
                            <button type="submit" class="btn btn-primary">Update Profile</button>
                            <a href="guide_dashboard.php" class="btn btn-outline">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Change Password Tab -->
            <div id="password-tab" class="tab-content">
                <div class="section">
                    <h2>Change Password</h2>
                    <form method="POST" id="passwordForm">
                        <input type="hidden" name="change_password" value="1">
                        
                        <div class="form-group">
                            <label for="current_password">Current Password <span class="required">*</span></label>
                            <input type="password" name="current_password" id="current_password" required>
                            <span class="help-text">Enter your current password</span>
                        </div>
                        
                        <div class="form-group">
                            <label for="new_password">New Password <span class="required">*</span></label>
                            <input type="password" name="new_password" id="new_password" required minlength="8">
                            <div class="password-strength">
                                <div class="password-strength-fill" id="passwordStrength"></div>
                            </div>
                            <span class="help-text">Minimum 8 characters with letters and numbers</span>
                        </div>
                        
                        <div class="form-group">
                            <label for="confirm_password">Confirm New Password <span class="required">*</span></label>
                            <input type="password" name="confirm_password" id="confirm_password" required minlength="8">
                            <span class="help-text" id="passwordMatch">Re-enter your new password</span>
                        </div>
                        
                        <div style="display: flex; gap: 12px; margin-top: 24px;">
                            <button type="submit" class="btn btn-primary">Change Password</button>
                            <button type="button" class="btn btn-outline" onclick="switchTab('profile')">Back to Profile</button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>

    <script>
        function switchTab(tabName) {
            // Hide all tab contents
            document.querySelectorAll('.tab-content').forEach(tab => {
                tab.classList.remove('active');
            });
            
            // Remove active class from all tabs
            document.querySelectorAll('.tab').forEach(tab => {
                tab.classList.remove('active');
            });
            
            // Show selected tab content
            document.getElementById(tabName + '-tab').classList.add('active');
            
            // Activate selected tab
            document.querySelectorAll('.tab').forEach(tab => {
                if (tab.textContent.includes(tabName === 'profile' ? 'Profile' : 'Password')) {
                    tab.classList.add('active');
                }
            });
        }
        
        // Password strength indicator
        document.getElementById('new_password').addEventListener('input', function() {
            const password = this.value;
            const strengthBar = document.getElementById('passwordStrength');
            let strength = 0;
            
            if (password.length >= 8) strength += 25;
            if (/[a-z]/.test(password)) strength += 25;
            if (/[A-Z]/.test(password)) strength += 25;
            if (/[0-9]/.test(password)) strength += 25;
            
            strengthBar.style.width = strength + '%';
            
            if (strength < 50) {
                strengthBar.style.backgroundColor = '#dc2626';
            } else if (strength < 75) {
                strengthBar.style.backgroundColor = '#f59e0b';
            } else {
                strengthBar.style.backgroundColor = '#10b981';
            }
        });
        
        // Password match checker
        document.getElementById('confirm_password').addEventListener('input', function() {
            const newPassword = document.getElementById('new_password').value;
            const confirmPassword = this.value;
            const matchText = document.getElementById('passwordMatch');
            
            if (confirmPassword === '') {
                matchText.textContent = 'Re-enter your new password';
                matchText.style.color = '#6b7280';
            } else if (newPassword === confirmPassword) {
                matchText.textContent = 'Passwords match!';
                matchText.style.color = '#10b981';
            } else {
                matchText.textContent = 'Passwords do not match';
                matchText.style.color = '#dc2626';
            }
        });
        
        // Form validation
        document.getElementById('passwordForm').addEventListener('submit', function(e) {
            const newPassword = document.getElementById('new_password').value;
            const confirmPassword = document.getElementById('confirm_password').value;
            
            if (newPassword !== confirmPassword) {
                e.preventDefault();
                alert('Please make sure your passwords match.');
                return false;
            }
            
            if (newPassword.length < 8) {
                e.preventDefault();
                alert('Password must be at least 8 characters long.');
                return false;
            }
        });
    </script>
</body>
</html>