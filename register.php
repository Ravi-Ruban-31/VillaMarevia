<?php
require_once 'config.php';

if (isLoggedIn()) {
    redirect('index.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = sanitize($_POST['full_name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $phone = sanitize($_POST['phone'] ?? '');
    
    // Validation
    if (empty($full_name) || empty($email) || empty($password) || empty($confirm_password)) {
        $error = 'Please fill all required fields';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters';
    } else {
        // Check if email already exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        
        if ($stmt->fetch()) {
            $error = 'Email already registered';
        } else {
            // Create user
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $role = 'user'; // Default role
            
            $stmt = $pdo->prepare("INSERT INTO users (full_name, email, password, phone, role, status) VALUES (?, ?, ?, ?, ?, 'active')");
            
            if ($stmt->execute([$full_name, $email, $hashed_password, $phone, $role])) {
                // Set success message in session and redirect to login
                $_SESSION['registration_success'] = true;
                $_SESSION['success_message'] = 'Registration successful! Please login with your credentials.';
                redirect('login.php');
            } else {
                $error = 'Registration failed. Please try again.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - <?= SITE_NAME ?></title>
    <link rel="stylesheet" href="style.css">
    <style>
        .register-page { background: #f8fafc; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }
        .register-box { background: #fff; border: 1px solid #e5e7eb; border-radius: 16px; padding: 32px; max-width: 480px; width: 100%; box-shadow: 0 10px 40px rgba(0,0,0,.08); }
        .register-box h1 { margin: 0 0 8px; font-size: 1.8rem; }
        .register-box .subtitle { color: #6b7280; margin-bottom: 24px; }
        .alert { padding: 12px; border-radius: 10px; margin-bottom: 20px; }
        .alert-error { background: #fef2f2; border: 1px solid #fecaca; color: #b91c1c; }
        .alert-success { background: #f0fdf4; border: 1px solid #bbf7d0; color: #065f46; }
        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; margin-bottom: 6px; font-weight: 600; color: #374151; }
        .form-group input { width: 100%; height: 44px; padding: 0 12px; border: 1px solid #d1d5db; border-radius: 10px; font-size: 1rem; }
        .form-group input:focus { outline: none; border-color: #0ea5e9; box-shadow: 0 0 0 4px rgba(14,165,233,.15); }
        .btn-register { width: 100%; height: 48px; background: linear-gradient(135deg, #0ea5e9, #22c55e); color: #fff; border: none; border-radius: 10px; font-weight: 700; font-size: 1rem; cursor: pointer; transition: all 0.3s ease; }
        .btn-register:hover { box-shadow: 0 8px 28px rgba(14,165,233,.3); transform: translateY(-1px); }
        .footer-links { text-align: center; margin-top: 20px; }
        .footer-links a { color: #0ea5e9; text-decoration: none; font-weight: 500; }
        .footer-links a:hover { text-decoration: underline; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        @media (max-width: 480px) { .form-row { grid-template-columns: 1fr; } }
        .password-strength { margin-top: 4px; font-size: 0.85rem; }
        .strength-weak { color: #ef4444; }
        .strength-medium { color: #f59e0b; }
        .strength-strong { color: #10b981; }
    </style>
</head>
<body class="register-page">
    <div class="register-box">
        <h1>Create Account</h1>
        <p class="subtitle">Join Villa Marevia to book your perfect stay</p>
        
        <?php if ($error): ?>
            <div class="alert alert-error">
                <strong>Error:</strong> <?= $error ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" id="registerForm">
            <div class="form-group">
                <label for="full_name">Full Name *</label>
                <input type="text" id="full_name" name="full_name" required value="<?= htmlspecialchars($full_name ?? '') ?>" placeholder="Enter your full name">
            </div>
            
            <div class="form-group">
                <label for="email">Email Address *</label>
                <input type="email" id="email" name="email" required value="<?= htmlspecialchars($email ?? '') ?>" placeholder="your@email.com">
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="password">Password *</label>
                    <input type="password" id="password" name="password" required minlength="6" placeholder="At least 6 characters">
                    <div id="passwordStrength" class="password-strength"></div>
                </div>
                
                <div class="form-group">
                    <label for="confirm_password">Confirm Password *</label>
                    <input type="password" id="confirm_password" name="confirm_password" required placeholder="Re-enter your password">
                    <div id="passwordMatch" class="password-strength"></div>
                </div>
            </div>
            
            <div class="form-group">
                <label for="phone">Phone Number</label>
                <input type="tel" id="phone" name="phone" value="<?= htmlspecialchars($phone ?? '') ?>" placeholder="Optional">
            </div>
            
            <button type="submit" class="btn-register" id="submitBtn">
                Create Account
            </button>
        </form>
        
        <div class="footer-links">
            <p>Already have an account? <a href="login.php">Sign in here</a></p>
            <a href="index.php">← Back to Home</a>
        </div>
    </div>

    <script>
        // Password strength indicator
        const passwordInput = document.getElementById('password');
        const confirmInput = document.getElementById('confirm_password');
        const strengthText = document.getElementById('passwordStrength');
        const matchText = document.getElementById('passwordMatch');
        const submitBtn = document.getElementById('submitBtn');

        passwordInput.addEventListener('input', function() {
            const password = this.value;
            let strength = '';
            let color = '';
            
            if (password.length === 0) {
                strength = '';
            } else if (password.length < 6) {
                strength = 'Weak - at least 6 characters';
                color = 'strength-weak';
            } else if (password.length < 8) {
                strength = 'Medium';
                color = 'strength-medium';
            } else {
                strength = 'Strong';
                color = 'strength-strong';
            }
            
            strengthText.textContent = strength;
            strengthText.className = 'password-strength ' + color;
            
            checkPasswordsMatch();
        });

        confirmInput.addEventListener('input', checkPasswordsMatch);

        function checkPasswordsMatch() {
            const password = passwordInput.value;
            const confirm = confirmInput.value;
            
            if (confirm.length === 0) {
                matchText.textContent = '';
            } else if (password === confirm) {
                matchText.textContent = 'Passwords match';
                matchText.className = 'password-strength strength-strong';
            } else {
                matchText.textContent = 'Passwords do not match';
                matchText.className = 'password-strength strength-weak';
            }
        }

        // Form submission loading state
        document.getElementById('registerForm').addEventListener('submit', function() {
            submitBtn.innerHTML = 'Creating Account...';
            submitBtn.disabled = true;
        });
    </script>
</body>
</html>