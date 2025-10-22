<?php
require_once 'config.php';
requireAdmin();

if (isset($_GET['user_id'])) {
    $user_id = (int)$_GET['user_id'];
    
    // Check if already a guide
    $check = $pdo->prepare("SELECT id FROM guides WHERE user_id = ?");
    $check->execute([$user_id]);
    
    if (!$check->fetch()) {
        $stmt = $pdo->prepare("INSERT INTO guides (user_id, rate_per_day) VALUES (?, 50)");
        $stmt->execute([$user_id]);
        
        // Update user role
        $stmt = $pdo->prepare("UPDATE users SET role = 'guide' WHERE id = ?");
        $stmt->execute([$user_id]);
        
        echo "User promoted to guide successfully!";
    } else {
        echo "User is already a guide";
    }
} else {
    // List users to promote
    $users = $pdo->query("SELECT id, email, full_name, role FROM users WHERE role != 'admin'")->fetchAll();
    
    echo "<h2>Promote