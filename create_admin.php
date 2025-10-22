<?php
require_once 'config.php';

// Only run this once
$check = $pdo->query("SELECT id FROM users WHERE email = 'admin@marevia.com'")->fetch();

if (!$check) {
    $password = password_hash('admin123', PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (email, password, full_name, role, status) VALUES (?, ?, ?, 'admin', 'active')");
    $stmt->execute(['admin@marevia.com', $password, 'Administrator']);
    echo "Admin user created: admin@marevia.com / admin123";
} else {
    echo "Admin user already exists";
    
    // Update password to ensure it's properly hashed
    $password = password_hash('admin123', PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE email = 'admin@marevia.com'");
    $stmt->execute([$password]);
    echo "<br>Admin password reset to: admin123";
}
?>