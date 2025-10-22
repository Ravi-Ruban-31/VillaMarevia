<?php
require_once 'config.php';

// Check if already logged in
if (isLoggedIn()) {
    // Check for pending package redirect FIRST
    if (isset($_SESSION['pending_package_redirect'])) {
        $redirect_url = $_SESSION['pending_package_redirect'];
        unset($_SESSION['pending_package_redirect']);
        
        // Restore package data if it exists
        if (isset($_SESSION['temp_booking_package'])) {
            $_SESSION['booking_package'] = $_SESSION['temp_booking_package'];
            unset($_SESSION['temp_booking_package']);
        }
        
        redirect($redirect_url);
        exit;
    }

    // Otherwise normal redirect based on role
    if (isAdmin()) {
        redirect('admin_dashboard.php');
    } elseif (isGuide()) {
        redirect('guide_dashboard.php');
    } else {
        redirect('index.php');
    }
    exit;
}

$error = '';
$success = '';

// Check for success message from registration
if (isset($_SESSION['registration_success']) && $_SESSION['registration_success']) {
    $success = $_SESSION['success_message'] ?? 'Registration successful! Please login.';
    unset($_SESSION['registration_success']);
    unset($_SESSION['success_message']);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($email) || empty($password)) {
        $error = 'Please enter both email and password';
    } else {
        $stmt = $pdo->prepare("SELECT id, email, password, full_name, role, status FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user && $user['status'] === 'active' && password_verify($password, $user['password'])) {
            // Set session variables
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['role'] = $user['role'];
            
            // Check for pending package redirect
            if (isset($_SESSION['pending_package_redirect'])) {
                $redirect_url = $_SESSION['pending_package_redirect'];
                unset($_SESSION['pending_package_redirect']);
                
                // Restore package data if it exists
                if (isset($_SESSION['temp_booking_package'])) {
                    $_SESSION['booking_package'] = $_SESSION['temp_booking_package'];
                    unset($_SESSION['temp_booking_package']);
                }
                
                redirect($redirect_url);
                exit;
            }
            
            // Normal redirect based on role
            if ($user['role'] === 'admin') {
                redirect('admin_dashboard.php');
            } elseif ($user['role'] === 'guide') {
                redirect('guide_dashboard.php');
            } else {
                redirect('index.php');
            }
            exit;
        } else {
            $error = 'Invalid email or password';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - <?= SITE_NAME ?></title>
    <style>
        .login-page { background: #f8fafc; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }
        .login-box { background: #fff; border: 1px solid #e5e7eb; border-radius: 16px; padding: 32px; max-width: 420px; width: 100%; box-shadow: 0 10px 40px rgba(0,0,0,.08); }
        .login-box h1 { margin: 0 0 8px; font-size: 1.8rem; }
        .login-box .subtitle { color: #6b7280; margin-bottom: 24px; }
        .alert { padding: 12px; border-radius: 10px; margin-bottom: 20px; }
        .alert-error { background: #fef2f2; border: 1px solid #fecaca; color: #b91c1c; }
        .alert-success { background: #f0fdf4; border: 1px solid #bbf7d0; color: #065f46; }
        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; margin-bottom: 6px; font-weight: 600; color: #374151; }
        .form-group input { width: 100%; height: 44px; padding: 0 12px; border: 1px solid #d1d5db; border-radius: 10px; font-size: 1rem; transition: all 0.3s ease; }
        .form-group input:focus { outline: none; border-color: #0ea5e9; box-shadow: 0 0 0 4px rgba(14,165,233,.15); }
        .btn-login { width: 100%; height: 48px; background: linear-gradient(135deg, #0ea5e9, #22c55e); color: #fff; border: none; border-radius: 10px; font-weight: 700; font-size: 1rem; cursor: pointer; transition: all 0.3s ease; }
        .btn-login:hover { box-shadow: 0 8px 28px rgba(14,165,233,.3); transform: translateY(-1px); }
        .footer-links { text-align: center; margin-top: 20px; }
        .footer-links a { color: #0ea5e9; text-decoration: none; font-weight: 500; }
        .footer-links a:hover { text-decoration: underline; }
        .demo-creds { background: #f0f9ff; border: 1px solid #bae6fd; border-radius: 10px; padding: 12px; margin-top: 20px; font-size: 0.9rem; }
        .demo-creds strong { color: #0c4a6e; }
        .remember-forgot { display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; }
        .remember-me { display: flex; align-items: center; gap: 8px; }
        .remember-me input { width: auto; }
    </style>
</head>
<body class="login-page">
    <div class="login-box">
        <h1>Sign In</h1>
        <p class="subtitle">Welcome back to Villa Marevia</p>
        
        <?php if ($success): ?>
            <div class="alert alert-success">
                <strong>Success!</strong> <?= $success ?>
            </div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert alert-error">
                <strong>Error:</strong> <?= $error ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" id="loginForm">
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" required value="<?= htmlspecialchars($email ?? '') ?>" placeholder="your@email.com">
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required placeholder="Enter your password">
            </div>
            
            <div class="remember-forgot">
                <label class="remember-me">
                    <input type="checkbox" name="remember" id="remember">
                    <span>Remember me</span>
                </label>
                <a href="forgot-password.php" class="forgot-link">Forgot password?</a>
            </div>
            
            <button type="submit" class="btn-login" id="loginBtn">
                Sign In
            </button>
        </form>
        
        
        <div class="footer-links">
            <p>Don't have an account? <a href="register.php">Sign up here</a></p>
            <a href="index.php">← Back to Home</a>
        </div>
    </div>

    <script>
        document.getElementById('loginForm').addEventListener('submit', function() {
            const loginBtn = document.getElementById('loginBtn');
            loginBtn.innerHTML = 'Signing In...';
            loginBtn.disabled = true;
        });

        document.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            const demo = urlParams.get('demo');
            
            if (demo === 'admin') {
                document.getElementById('email').value = 'admin@marevia.com';
                document.getElementById('password').value = 'admin123';
            } else if (demo === 'user') {
                document.getElementById('email').value = 'user@marevia.com';
                document.getElementById('password').value = 'user123';
            }
        });
    </script>
</body>
</html>