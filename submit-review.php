<?php
session_start();
require_once 'config.php';

// Enable error reporting for debugging (remove in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // 1. Validate all required fields
        $required = ['rating', 'villa', 'stay_month', 'name', 'email', 'title', 'body', 'consent'];
        foreach ($required as $field) {
            if (empty($_POST[$field])) {
                $_SESSION['error_message'] = "Please fill all required fields";
                header('Location: write-review.php?error=1');
                exit;
            }
        }
        
        // 2. Sanitize and validate input
        $rating = intval($_POST['rating']);
        $villa = htmlspecialchars(trim($_POST['villa']));
        $name = htmlspecialchars(trim($_POST['name']));
        $email = filter_var(trim($_POST['email']), FILTER_VALIDATE_EMAIL);
        $title = htmlspecialchars(trim($_POST['title']));
        $body = htmlspecialchars(trim($_POST['body']));
        $stay_month = $_POST['stay_month'];
        
        // 3. Validate individual fields
        if ($rating < 1 || $rating > 5) {
            $_SESSION['error_message'] = "Please select a valid rating (1-5 stars)";
            header('Location: write-review.php?error=1');
            exit;
        }
        
        if (!$email) {
            $_SESSION['error_message'] = "Please enter a valid email address";
            header('Location: write-review.php?error=1');
            exit;
        }
        
        if (strlen(trim($_POST['body'])) < 10) {
            $_SESSION['error_message'] = "Review must be at least 10 characters long";
            header('Location: write-review.php?error=1');
            exit;
        }
        
        // 4. Handle file uploads
        $uploaded_photos = [];
        if (!empty($_FILES['photos']['name'][0])) {
            // Create uploads directory if it doesn't exist
            $upload_dir = 'uploads/reviews/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }
            
            $max_files = 5;
            $max_size = 5 * 1024 * 1024; // 5MB
            $allowed_types = ['image/jpeg', 'image/png', 'image/jpg'];
            
            $file_count = count($_FILES['photos']['name']);
            for ($i = 0; $i < min($file_count, $max_files); $i++) {
                if ($_FILES['photos']['error'][$i] === UPLOAD_ERR_OK) {
                    // Check file type and size
                    $file_type = $_FILES['photos']['type'][$i];
                    $file_size = $_FILES['photos']['size'][$i];
                    $file_name = $_FILES['photos']['name'][$i];
                    
                    if (in_array($file_type, $allowed_types) && $file_size <= $max_size) {
                        // Generate unique filename
                        $extension = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
                        $filename = uniqid() . '_' . time() . '.' . $extension;
                        $upload_path = $upload_dir . $filename;
                        
                        // Move uploaded file
                        if (move_uploaded_file($_FILES['photos']['tmp_name'][$i], $upload_path)) {
                            $uploaded_photos[] = $filename;
                        }
                    }
                }
            }
        }
        
        // 5. Prepare data for database
        $photos_json = !empty($uploaded_photos) ? json_encode($uploaded_photos) : null;
        $trip_type = !empty($_POST['trip_type']) ? htmlspecialchars(trim($_POST['trip_type'])) : null;
        
        // 6. Save to database
        $stmt = $pdo->prepare("INSERT INTO reviews 
                              (rating, villa, stay_month, name, email, trip_type, title, body, photos, status, created_at) 
                              VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending', NOW())");
        
        $result = $stmt->execute([
            $rating, 
            $villa, 
            $stay_month . '-01', // Convert to full date
            $name, 
            $email, 
            $trip_type, 
            $title, 
            $body, 
            $photos_json
        ]);
        
        if ($result) {
            // Success - redirect with success message
            $_SESSION['success_message'] = "Thank you for your review! It will be published after moderation.";
            header('Location: write-review.php?success=1');
            exit;
        } else {
            throw new Exception("Database insert failed");
        }
        
    } catch (PDOException $e) {
        // Database error
        error_log("Database error in submit-review.php: " . $e->getMessage());
        $_SESSION['error_message'] = "Database error. Please try again.";
        header('Location: write-review.php?error=1');
        exit;
        
    } catch (Exception $e) {
        // General error
        error_log("Error in submit-review.php: " . $e->getMessage());
        $_SESSION['error_message'] = "Sorry, there was an error submitting your review. Please try again.";
        header('Location: write-review.php?error=1');
        exit;
    }
    
} else {
    // If not POST request, redirect back
    header('Location: write-review.php');
    exit;
}
?>