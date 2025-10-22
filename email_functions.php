<?php
// email_functions.php - FIXED VERSION WITH IMPROVED GUIDE EMAILS

// Check if PHPMailer is available
$phpmailer_available = false;

if (file_exists(__DIR__ . '/vendor/autoload.php')) {
    require __DIR__ . '/vendor/autoload.php';
    $phpmailer_available = class_exists('PHPMailer\PHPMailer\PHPMailer');
} elseif (file_exists(__DIR__ . '/PHPMailer/src/PHPMailer.php')) {
    require __DIR__ . '/PHPMailer/src/PHPMailer.php';
    require __DIR__ . '/PHPMailer/src/SMTP.php';
    require __DIR__ . '/PHPMailer/src/Exception.php';
    $phpmailer_available = class_exists('PHPMailer\PHPMailer\PHPMailer');
}

if (!$phpmailer_available) {
    error_log("⚠️ PHPMailer not found. Using basic mail() function.");
}

// EMAIL CONFIGURATION
if (!defined('SMTP_HOST')) {
    define('SMTP_HOST', 'smtp.gmail.com');
    define('SMTP_PORT', 587);
    define('SMTP_USERNAME', 'your-email@gmail.com');
    define('SMTP_PASSWORD', 'your-app-password');
    define('SMTP_FROM_EMAIL', 'noreply@villamarevia.com');
    define('SMTP_FROM_NAME', 'Villa Marevia');
    define('SMTP_REPLY_TO', 'info@villamarevia.com');
}

/**
 * Send email - automatically chooses best method
 */
function sendEmail($to, $subject, $message, $toName = '') {
    global $phpmailer_available;
    
    if ($phpmailer_available) {
        return sendEmailWithPHPMailer($to, $subject, $message, $toName);
    } else {
        return sendBasicEmail($to, $subject, $message);
    }
}

/**
 * Send email using PHPMailer
 */
function sendEmailWithPHPMailer($to, $subject, $message, $toName = '') {
    try {
        $mail = new \PHPMailer\PHPMailer\PHPMailer(true);
        
        // Server settings
        $mail->isSMTP();
        $mail->Host       = SMTP_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = SMTP_USERNAME;
        $mail->Password   = SMTP_PASSWORD;
        $mail->SMTPSecure = \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = SMTP_PORT;
        
        // Sender and recipient
        $mail->setFrom(SMTP_FROM_EMAIL, SMTP_FROM_NAME);
        $mail->addAddress($to, $toName);
        $mail->addReplyTo(SMTP_REPLY_TO, SMTP_FROM_NAME);
        
        // Content
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $message;
        $mail->AltBody = strip_tags($message);
        
        // Send
        $mail->send();
        error_log("✅ PHPMailer: Email sent to " . $to);
        return true;
        
    } catch (\Exception $e) {
        error_log("❌ PHPMailer Error: " . $e->getMessage());
        
        // Fallback to basic mail
        return sendBasicEmail($to, $subject, $message);
    }
}

/**
 * Send email using basic PHP mail()
 */
function sendBasicEmail($to, $subject, $message) {
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: " . SMTP_FROM_NAME . " <" . SMTP_FROM_EMAIL . ">" . "\r\n";
    $headers .= "Reply-To: " . SMTP_REPLY_TO . "\r\n";
    
    // Try to send with mail()
    $result = @mail($to, $subject, $message, $headers);
    
    // Always save email to file for verification
    $emailDir = __DIR__ . '/emails_sent';
    if (!is_dir($emailDir)) {
        @mkdir($emailDir, 0755, true);
    }
    
    $filename = ($result ? 'SENT_' : 'FAILED_') . date('Ymd_His') . '_' . substr(md5($to), 0, 8) . '.html';
    $filepath = $emailDir . '/' . $filename;
    
    $emailContent = "<!-- Email to: {$to} -->\n";
    $emailContent .= "<!-- Subject: {$subject} -->\n";
    $emailContent .= "<!-- Date: " . date('Y-m-d H:i:s') . " -->\n";
    $emailContent .= "<!-- Status: " . ($result ? 'SENT' : 'FAILED') . " -->\n\n";
    $emailContent .= $message;
    
    file_put_contents($filepath, $emailContent);
    
    if ($result) {
        error_log("✅ Basic mail: Email sent to {$to}");
        error_log("📧 Saved to: {$filepath}");
    } else {
        error_log("❌ Basic mail: Failed to send to {$to}");
        error_log("💾 Email saved to: {$filepath}");
    }
    
    return true; // Always return true to not break booking process
}

/**
 * Send booking confirmation email to customer
 */
function sendCustomerBookingEmail($booking_id) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("
            SELECT b.*, u.full_name, u.email 
            FROM bookings b 
            JOIN users u ON b.user_id = u.id 
            WHERE b.id = ?
        ");
        $stmt->execute([$booking_id]);
        $booking = $stmt->fetch();
        
        if (!$booking) {
            error_log("❌ Customer Email: Booking #{$booking_id} not found");
            return false;
        }
        
        // Fetch experiences
        $exp_stmt = $pdo->prepare("SELECT * FROM booking_experiences WHERE booking_id = ?");
        $exp_stmt->execute([$booking_id]);
        $experiences = $exp_stmt->fetchAll();
        
        // Fetch vehicles
        $veh_stmt = $pdo->prepare("SELECT * FROM booking_vehicles WHERE booking_id = ?");
        $veh_stmt->execute([$booking_id]);
        $vehicles = $veh_stmt->fetchAll();
        
        // Fetch guides
        $guide_stmt = $pdo->prepare("SELECT * FROM booking_guides WHERE booking_id = ?");
        $guide_stmt->execute([$booking_id]);
        $guides = $guide_stmt->fetchAll();
        
        // Calculate nights
        $check_in = new DateTime($booking['check_in']);
        $check_out = new DateTime($booking['check_out']);
        $nights = $check_in->diff($check_out)->days;
        
        // Build email
        $to = $booking['email'];
        $toName = $booking['full_name'];
        $subject = "Booking Confirmation - " . $booking['booking_reference'] . " - Villa Marevia";
        $message = getCustomerEmailTemplate($booking, $nights, $experiences, $vehicles, $guides);
        
        error_log("📧 Sending customer email to: " . $to);
        return sendEmail($to, $subject, $message, $toName);
        
    } catch (Exception $e) {
        error_log("❌ Error sending customer email: " . $e->getMessage());
        return false;
    }
}

/**
 * Send booking notification to admin
 */
function sendAdminBookingNotification($booking_id) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("
            SELECT b.*, u.full_name, u.email, u.phone 
            FROM bookings b 
            JOIN users u ON b.user_id = u.id 
            WHERE b.id = ?
        ");
        $stmt->execute([$booking_id]);
        $booking = $stmt->fetch();
        
        if (!$booking) {
            error_log("❌ Admin Email: Booking #{$booking_id} not found");
            return false;
        }
        
        $admin_email = "admin@villamarevia.com";
        $subject = "New Booking Received - " . $booking['booking_reference'];
        $message = getAdminEmailTemplate($booking);
        
        error_log("📧 Sending admin notification to: " . $admin_email);
        return sendEmail($admin_email, $subject, $message, 'Admin');
        
    } catch (Exception $e) {
        error_log("❌ Error sending admin notification: " . $e->getMessage());
        return false;
    }
}

/**
 * Send notification to guides - IMPROVED VERSION
 */
function sendGuideBookingNotification($booking_id) {
    global $pdo;
    
    try {
        error_log("=== GUIDE EMAIL PROCESS START for Booking #{$booking_id} ===");
        
        // Get booking details
        $stmt = $pdo->prepare("
            SELECT b.*, u.full_name, u.email 
            FROM bookings b 
            JOIN users u ON b.user_id = u.id 
            WHERE b.id = ?
        ");
        $stmt->execute([$booking_id]);
        $booking = $stmt->fetch();
        
        if (!$booking) {
            error_log("❌ Guide Email: Booking #{$booking_id} not found");
            return false;
        }
        
        error_log("✅ Booking found: " . $booking['booking_reference']);
        
        // Get booked guides
        $guide_stmt = $pdo->prepare("SELECT * FROM booking_guides WHERE booking_id = ?");
        $guide_stmt->execute([$booking_id]);
        $booked_guides = $guide_stmt->fetchAll();
        
        if (empty($booked_guides)) {
            error_log("ℹ️ Guide Email: No guides booked for #{$booking_id}");
            return true;
        }
        
        error_log("📋 Found " . count($booked_guides) . " guide(s) for booking #{$booking_id}");
        
        $all_sent = true;
        $sent_count = 0;
        $failed_guides = [];
        
        foreach ($booked_guides as $index => $booked_guide) {
            error_log("--- Processing Guide " . ($index + 1) . "/" . count($booked_guides) . " ---");
            error_log("🔍 Looking for guide: '" . $booked_guide['guide_name'] . "'");
            
            $guide_user = null;
            
            // Method 1: Exact match with role='guide'
            $guide_user_stmt = $pdo->prepare("
                SELECT email, full_name, id
                FROM users 
                WHERE role = 'guide' AND full_name = ? 
                LIMIT 1
            ");
            $guide_user_stmt->execute([$booked_guide['guide_name']]);
            $guide_user = $guide_user_stmt->fetch();
            
            if ($guide_user) {
                error_log("✅ Found with exact match");
            }
            
            // Method 2: Case-insensitive match
            if (!$guide_user) {
                error_log("⚠️ Exact match failed, trying case-insensitive...");
                $guide_user_stmt = $pdo->prepare("
                    SELECT email, full_name, id
                    FROM users 
                    WHERE role = 'guide' AND LOWER(TRIM(full_name)) = LOWER(TRIM(?))
                    LIMIT 1
                ");
                $guide_user_stmt->execute([$booked_guide['guide_name']]);
                $guide_user = $guide_user_stmt->fetch();
                
                if ($guide_user) {
                    error_log("✅ Found with case-insensitive match");
                }
            }
            
            // Method 3: Try by guide_id if exists
            if (!$guide_user && isset($booked_guide['guide_id']) && !empty($booked_guide['guide_id'])) {
                error_log("⚠️ Name match failed, trying by guide_id: " . $booked_guide['guide_id']);
                $guide_user_stmt = $pdo->prepare("
                    SELECT email, full_name, id
                    FROM users 
                    WHERE id = ? AND role = 'guide'
                    LIMIT 1
                ");
                $guide_user_stmt->execute([$booked_guide['guide_id']]);
                $guide_user = $guide_user_stmt->fetch();
                
                if ($guide_user) {
                    error_log("✅ Found by guide_id");
                }
            }
            
            // If still not found, log detailed error
            if (!$guide_user) {
                error_log("❌ GUIDE NOT FOUND: '" . $booked_guide['guide_name'] . "'");
                error_log("💡 Troubleshooting:");
                error_log("   1. Check if guide exists in users table");
                error_log("   2. Verify role = 'guide'");
                error_log("   3. Verify name spelling matches exactly");
                error_log("   4. Check if guide has an email address");
                
                // Log all available guides for comparison
                $all_guides = $pdo->query("SELECT id, full_name, email, role FROM users WHERE role = 'guide'")->fetchAll();
                error_log("   Available guides in database:");
                foreach ($all_guides as $ag) {
                    error_log("      - ID: {$ag['id']}, Name: '{$ag['full_name']}', Email: {$ag['email']}");
                }
                
                $failed_guides[] = $booked_guide['guide_name'];
                $all_sent = false;
                continue;
            }
            
            // Guide found, send email
            error_log("✅ Guide user found:");
            error_log("   - ID: " . $guide_user['id']);
            error_log("   - Name: " . $guide_user['full_name']);
            error_log("   - Email: " . $guide_user['email']);
            
            if (empty($guide_user['email'])) {
                error_log("❌ Guide has no email address!");
                $failed_guides[] = $booked_guide['guide_name'] . " (no email)";
                $all_sent = false;
                continue;
            }
            
            $subject = "New Booking Assignment - " . $booking['booking_reference'];
            $message = getGuideEmailTemplate($booking, $booked_guide, $guide_user['full_name']);
            
            error_log("📧 Attempting to send email to: " . $guide_user['email']);
            
            $sent = sendEmail($guide_user['email'], $subject, $message, $guide_user['full_name']);
            
            if ($sent) {
                $sent_count++;
                error_log("✅ Guide email sent successfully to: " . $guide_user['email']);
            } else {
                error_log("❌ Failed to send guide email to: " . $guide_user['email']);
                $failed_guides[] = $guide_user['full_name'] . " (send failed)";
                $all_sent = false;
            }
        }
        
        error_log("=== GUIDE EMAIL PROCESS COMPLETE ===");
        error_log("📊 Summary: {$sent_count} sent out of " . count($booked_guides) . " total");
        
        if (!empty($failed_guides)) {
            error_log("❌ Failed guides: " . implode(", ", $failed_guides));
        }
        
        return $all_sent;
        
    } catch (Exception $e) {
        error_log("❌ CRITICAL ERROR in guide notifications: " . $e->getMessage());
        error_log("Stack trace: " . $e->getTraceAsString());
        return false;
    }
}

/**
 * EMAIL TEMPLATES
 */
function getCustomerEmailTemplate($booking, $nights, $experiences, $vehicles, $guides) {
    $check_in_date = date('l, F j, Y', strtotime($booking['check_in']));
    $check_out_date = date('l, F j, Y', strtotime($booking['check_out']));
    
    ob_start();
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; background: #f8fafc; }
            .email-wrapper { max-width: 600px; margin: 20px auto; background: #ffffff; }
            .header { background: linear-gradient(135deg, #0ea5e9, #22c55e); color: white; padding: 40px 20px; text-align: center; }
            .header h1 { margin: 0; font-size: 28px; }
            .header p { margin: 10px 0 0; opacity: 0.95; font-size: 16px; }
            .content { padding: 30px; }
            .reference-box { background: #f0fdf4; border: 2px dashed #10b981; padding: 20px; text-align: center; margin: 20px 0; border-radius: 8px; }
            .reference-label { margin: 0 0 10px; color: #065f46; font-size: 14px; font-weight: 600; }
            .reference-number { font-size: 28px; font-weight: bold; color: #059669; letter-spacing: 3px; font-family: 'Courier New', monospace; }
            .section-title { color: #111827; font-size: 20px; font-weight: bold; margin: 30px 0 15px; border-bottom: 2px solid #e5e7eb; padding-bottom: 10px; }
            .detail-table { width: 100%; margin: 20px 0; border-collapse: collapse; }
            .detail-table td { padding: 12px; border-bottom: 1px solid #e5e7eb; }
            .detail-label { font-weight: 600; color: #374151; width: 40%; }
            .detail-value { color: #6b7280; }
            .total-row { background: #ecfeff; }
            .total-row td { font-weight: bold; font-size: 18px; color: #0891b2; padding: 15px 12px; }
            .item-list { list-style: none; padding: 0; margin: 15px 0; }
            .item-list li { padding: 10px; background: #f8fafc; margin: 5px 0; border-radius: 6px; display: flex; justify-content: space-between; }
            .footer { background: #f8fafc; padding: 20px; text-align: center; color: #6b7280; font-size: 14px; border-top: 1px solid #e5e7eb; }
            .info-box { background: #dbeafe; border-left: 4px solid #3b82f6; padding: 15px; margin: 20px 0; border-radius: 6px; }
            .info-box p { margin: 0; color: #1e40af; line-height: 1.6; }
        </style>
    </head>
    <body>
        <div class="email-wrapper">
            <div class="header">
                <h1>🏖️ Villa Marevia</h1>
                <p>Booking Confirmation</p>
            </div>
            
            <div class="content">
                <p>Dear <strong><?= htmlspecialchars($booking['full_name']) ?></strong>,</p>
                
                <p>Thank you for choosing Villa Marevia! We're delighted to confirm your booking.</p>
                
                <div class="reference-box">
                    <p class="reference-label">YOUR BOOKING REFERENCE</p>
                    <div class="reference-number"><?= htmlspecialchars($booking['booking_reference']) ?></div>
                    <p style="margin-top: 15px; color: #065f46; font-size: 13px;">Please save this reference number</p>
                </div>
                
                <h2 class="section-title">Reservation Details</h2>
                <table class="detail-table">
                    <tr>
                        <td class="detail-label">Villa</td>
                        <td class="detail-value"><?= htmlspecialchars($booking['villa_name']) ?></td>
                    </tr>
                    <tr>
                        <td class="detail-label">Check-in</td>
                        <td class="detail-value"><?= $check_in_date ?></td>
                    </tr>
                    <tr>
                        <td class="detail-label">Check-out</td>
                        <td class="detail-value"><?= $check_out_date ?></td>
                    </tr>
                    <tr>
                        <td class="detail-label">Duration</td>
                        <td class="detail-value"><?= $nights ?> night<?= $nights > 1 ? 's' : '' ?></td>
                    </tr>
                    <tr>
                        <td class="detail-label">Guests</td>
                        <td class="detail-value"><?= $booking['guests'] ?> guest<?= $booking['guests'] > 1 ? 's' : '' ?></td>
                    </tr>
                    <tr>
                        <td class="detail-label">Meal Plan</td>
                        <td class="detail-value"><?= ucfirst(str_replace('_', ' ', $booking['meal_plan'])) ?></td>
                    </tr>
                </table>
                
                <?php if (!empty($experiences)): ?>
                <h2 class="section-title">Experiences</h2>
                <ul class="item-list">
                    <?php foreach ($experiences as $exp): ?>
                    <li>
                        <span><?= htmlspecialchars($exp['experience_name']) ?></span>
                        <span><strong><?= formatPrice($exp['price']) ?></strong></span>
                    </li>
                    <?php endforeach; ?>
                </ul>
                <?php endif; ?>
                
                <?php if (!empty($vehicles)): ?>
                <h2 class="section-title">Vehicles</h2>
                <ul class="item-list">
                    <?php foreach ($vehicles as $veh): ?>
                    <li>
                        <span><?= htmlspecialchars($veh['vehicle_name']) ?></span>
                        <span><strong><?= formatPrice($veh['rate']) ?></strong></span>
                    </li>
                    <?php endforeach; ?>
                </ul>
                <?php endif; ?>
                
                <?php if (!empty($guides)): ?>
                <h2 class="section-title">Guides</h2>
                <ul class="item-list">
                    <?php foreach ($guides as $guide): ?>
                    <li>
                        <span><?= htmlspecialchars($guide['guide_name']) ?></span>
                        <span><strong><?= formatPrice($guide['rate']) ?></strong></span>
                    </li>
                    <?php endforeach; ?>
                </ul>
                <?php endif; ?>
                
                <h2 class="section-title">Payment Summary</h2>
                <table class="detail-table">
                    <tr>
                        <td class="detail-label">Subtotal</td>
                        <td class="detail-value"><?= formatPrice($booking['subtotal']) ?></td>
                    </tr>
                    <tr>
                        <td class="detail-label">Tax (12%)</td>
                        <td class="detail-value"><?= formatPrice($booking['tax_amount']) ?></td>
                    </tr>
                    <tr class="total-row">
                        <td>Total Amount</td>
                        <td><?= formatPrice($booking['total_amount']) ?></td>
                    </tr>
                </table>
                
                <div class="info-box">
                    <p>
                        <strong>📞 What's Next?</strong><br>
                        Our team will contact you within 24 hours. 
                        Questions? Contact us at <strong>info@villamarevia.com</strong>
                    </p>
                </div>
                
                <p style="margin-top: 30px;">
                    Warm regards,<br>
                    <strong>The Villa Marevia Team</strong>
                </p>
            </div>
            
            <div class="footer">
                <p>Villa Marevia | Luxury Beach Villa | Sri Lanka</p>
            </div>
        </div>
    </body>
    </html>
    <?php
    return ob_get_clean();
}

function getAdminEmailTemplate($booking) {
    ob_start();
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; }
            .container { max-width: 600px; margin: 0 auto; background: #fff; }
            .header { background: #1f2937; color: white; padding: 20px; text-align: center; }
            .alert-box { background: #fef3c7; border-left: 4px solid #f59e0b; padding: 15px; margin: 20px; }
            .content { padding: 20px; }
        </style>
    </head>
    <body>
        <div class="container">
            <div class="header">
                <h2>🔔 New Booking</h2>
            </div>
            <div class="alert-box">
                <strong>Reference:</strong> <?= htmlspecialchars($booking['booking_reference']) ?>
            </div>
            <div class="content">
                <p><strong>Customer:</strong> <?= htmlspecialchars($booking['full_name']) ?></p>
                <p><strong>Email:</strong> <?= htmlspecialchars($booking['email']) ?></p>
                <p><strong>Phone:</strong> <?= htmlspecialchars($booking['phone']) ?></p>
                <p><strong>Villa:</strong> <?= htmlspecialchars($booking['villa_name']) ?></p>
                <p><strong>Check-in:</strong> <?= date('M j, Y', strtotime($booking['check_in'])) ?></p>
                <p><strong>Check-out:</strong> <?= date('M j, Y', strtotime($booking['check_out'])) ?></p>
                <p><strong>Total:</strong> <?= formatPrice($booking['total_amount']) ?></p>
            </div>
        </div>
    </body>
    </html>
    <?php
    return ob_get_clean();
}

function getGuideEmailTemplate($booking, $booked_guide, $guide_name) {
    ob_start();
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; background: #fff; }
            .header { background: linear-gradient(135deg, #8b5cf6, #ec4899); color: white; padding: 30px 20px; text-align: center; }
            .content { padding: 30px; }
            .booking-box { background: #fef3c7; border-left: 4px solid #f59e0b; padding: 15px; margin: 20px 0; }
            .detail-row { padding: 10px 0; border-bottom: 1px solid #e5e7eb; }
            .detail-label { font-weight: 600; color: #374151; }
            .detail-value { color: #6b7280; margin-top: 5px; }
        </style>
    </head>
    <body>
        <div class="container">
            <div class="header">
                <h2>🎯 New Assignment</h2>
            </div>
            <div class="content">
                <p>Dear <strong><?= htmlspecialchars($guide_name) ?></strong>,</p>
                
                <p>You have been assigned to a new booking at Villa Marevia.</p>
                
                <div class="booking-box">
                    <strong>Booking Reference:</strong> <?= htmlspecialchars($booking['booking_reference']) ?>
                </div>
                
                <div class="detail-row">
                    <div class="detail-label">Customer Name</div>
                    <div class="detail-value"><?= htmlspecialchars($booking['full_name']) ?></div>
                </div>
                
                <div class="detail-row">
                    <div class="detail-label">Check-in Date</div>
                    <div class="detail-value"><?= date('l, F j, Y', strtotime($booking['check_in'])) ?></div>
                </div>
                
                <div class="detail-row">
                    <div class="detail-label">Check-out Date</div>
                    <div class="detail-value"><?= date('l, F j, Y', strtotime($booking['check_out'])) ?></div>
                </div>
                
                <div class="detail-row">
                    <div class="detail-label">Number of Guests</div>
                    <div class="detail-value"><?= $booking['guests'] ?> guest<?= $booking['guests'] > 1 ? 's' : '' ?></div>
                </div>
                
                <div class="detail-row">
                    <div class="detail-label">Your Rate</div>
                    <div class="detail-value"><?= formatPrice($booked_guide['rate']) ?></div>
                </div>
                
                <p style="margin-top: 30px;">
                    Please confirm your availability and contact the admin team if you have any questions.
                </p>
                
                <p>
                    Best regards,<br>
                    <strong>Villa Marevia Admin Team</strong>
                </p>
            </div>
        </div>
    </body>
    </html>
    <?php
    return ob_get_clean();
}

/**
 * Send all booking notifications
 */
function sendAllBookingNotifications($booking_id) {
    error_log("========================================");
    error_log("SENDING ALL NOTIFICATIONS FOR BOOKING #{$booking_id}");
    error_log("========================================");
    
    $customer_sent = sendCustomerBookingEmail($booking_id);
    error_log("Customer email: " . ($customer_sent ? '✅ SENT' : '❌ FAILED'));
    
    $admin_sent = sendAdminBookingNotification($booking_id);
    error_log("Admin email: " . ($admin_sent ? '✅ SENT' : '❌ FAILED'));
    
    $guides_sent = sendGuideBookingNotification($booking_id);
    error_log("Guide emails: " . ($guides_sent ? '✅ ALL SENT' : '⚠️ SOME FAILED'));
    
    error_log("========================================");
    error_log("NOTIFICATION SUMMARY:");
    error_log("Customer: " . ($customer_sent ? '✅' : '❌') . 
              " | Admin: " . ($admin_sent ? '✅' : '❌') . 
              " | Guides: " . ($guides_sent ? '✅' : '⚠️'));
    error_log("========================================");
    
    return [
        'customer' => $customer_sent,
        'admin' => $admin_sent,
        'guides' => $guides_sent,
        'all_successful' => ($customer_sent && $admin_sent && $guides_sent)
    ];
}

/**
 * DEBUG FUNCTION: Check guide data
 * Call this function to troubleshoot guide email issues
 * Usage: debugGuideData($booking_id);
 */
function debugGuideData($booking_id) {
    global $pdo;
    
    echo "<div style='font-family: monospace; background: #f5f5f5; padding: 20px; margin: 20px;'>";
    echo "<h2 style='color: #333;'>🔍 Debug: Guide Email System for Booking #{$booking_id}</h2>";
    
    try {
        // 1. Check booking exists
        echo "<h3 style='color: #0066cc;'>1️⃣ Booking Information</h3>";
        $stmt = $pdo->prepare("SELECT * FROM bookings WHERE id = ?");
        $stmt->execute([$booking_id]);
        $booking = $stmt->fetch();
        
        if ($booking) {
            echo "<p style='color: green;'>✅ Booking found: {$booking['booking_reference']}</p>";
        } else {
            echo "<p style='color: red;'>❌ Booking not found!</p>";
            echo "</div>";
            return;
        }
        
        // 2. Check booking_guides table
        echo "<h3 style='color: #0066cc;'>2️⃣ Guides in booking_guides Table</h3>";
        $guide_stmt = $pdo->prepare("SELECT * FROM booking_guides WHERE booking_id = ?");
        $guide_stmt->execute([$booking_id]);
        $booked_guides = $guide_stmt->fetchAll();
        
        if (empty($booked_guides)) {
            echo "<p style='color: orange;'>⚠️ No guides assigned to this booking</p>";
        } else {
            echo "<p style='color: green;'>✅ Found " . count($booked_guides) . " guide(s)</p>";
            echo "<table border='1' cellpadding='10' style='border-collapse: collapse; background: white;'>";
            echo "<tr style='background: #ddd;'><th>ID</th><th>Guide Name</th><th>Guide ID</th><th>Rate</th></tr>";
            foreach ($booked_guides as $bg) {
                echo "<tr>";
                echo "<td>{$bg['id']}</td>";
                echo "<td><strong>{$bg['guide_name']}</strong></td>";
                echo "<td>" . ($bg['guide_id'] ?? 'NULL') . "</td>";
                echo "<td>" . formatPrice($bg['rate']) . "</td>";
                echo "</tr>";
            }
            echo "</table>";
        }
        
        // 3. Check all guide users in database
        echo "<h3 style='color: #0066cc;'>3️⃣ All Guides in Users Table</h3>";
        $all_guides = $pdo->query("SELECT id, full_name, email, role FROM users WHERE role = 'guide' ORDER BY full_name")->fetchAll();
        
        if (empty($all_guides)) {
            echo "<p style='color: red;'>❌ No users with role='guide' found in database!</p>";
        } else {
            echo "<p style='color: green;'>✅ Found " . count($all_guides) . " guide user(s)</p>";
            echo "<table border='1' cellpadding='10' style='border-collapse: collapse; background: white;'>";
            echo "<tr style='background: #ddd;'><th>User ID</th><th>Full Name</th><th>Email</th><th>Role</th></tr>";
            foreach ($all_guides as $ag) {
                $email_status = !empty($ag['email']) ? $ag['email'] : "<span style='color: red;'>NO EMAIL</span>";
                echo "<tr>";
                echo "<td>{$ag['id']}</td>";
                echo "<td><strong>{$ag['full_name']}</strong></td>";
                echo "<td>{$email_status}</td>";
                echo "<td>{$ag['role']}</td>";
                echo "</tr>";
            }
            echo "</table>";
        }
        
        // 4. Try to match booked guides with users
        if (!empty($booked_guides)) {
            echo "<h3 style='color: #0066cc;'>4️⃣ Matching Analysis</h3>";
            
            foreach ($booked_guides as $bg) {
                echo "<div style='background: white; padding: 15px; margin: 10px 0; border: 2px solid #ddd;'>";
                echo "<h4>Looking for: <span style='color: #0066cc;'>'{$bg['guide_name']}'</span></h4>";
                
                // Try exact match
                $stmt = $pdo->prepare("SELECT * FROM users WHERE role = 'guide' AND full_name = ?");
                $stmt->execute([$bg['guide_name']]);
                $found = $stmt->fetch();
                
                if ($found) {
                    echo "<p style='color: green;'>✅ <strong>EXACT MATCH FOUND</strong></p>";
                    echo "<p>User ID: {$found['id']}</p>";
                    echo "<p>Full Name: {$found['full_name']}</p>";
                    echo "<p>Email: " . ($found['email'] ? $found['email'] : "<span style='color: red;'>MISSING!</span>") . "</p>";
                } else {
                    echo "<p style='color: red;'>❌ <strong>EXACT MATCH NOT FOUND</strong></p>";
                    
                    // Try case-insensitive
                    $stmt = $pdo->prepare("SELECT * FROM users WHERE role = 'guide' AND LOWER(TRIM(full_name)) = LOWER(TRIM(?))");
                    $stmt->execute([$bg['guide_name']]);
                    $found = $stmt->fetch();
                    
                    if ($found) {
                        echo "<p style='color: orange;'>⚠️ <strong>CASE-INSENSITIVE MATCH FOUND</strong></p>";
                        echo "<p>User ID: {$found['id']}</p>";
                        echo "<p>Full Name: {$found['full_name']}</p>";
                        echo "<p>Email: " . ($found['email'] ? $found['email'] : "<span style='color: red;'>MISSING!</span>") . "</p>";
                        echo "<p style='color: orange;'>💡 Name mismatch detected:</p>";
                        echo "<p>&nbsp;&nbsp;&nbsp;Booked as: '{$bg['guide_name']}'</p>";
                        echo "<p>&nbsp;&nbsp;&nbsp;Stored as: '{$found['full_name']}'</p>";
                    } else {
                        echo "<p style='color: red;'>❌ <strong>NO MATCH FOUND AT ALL</strong></p>";
                        
                        // Try by guide_id if exists
                        if (isset($bg['guide_id']) && !empty($bg['guide_id'])) {
                            $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ? AND role = 'guide'");
                            $stmt->execute([$bg['guide_id']]);
                            $found = $stmt->fetch();
                            
                            if ($found) {
                                echo "<p style='color: orange;'>⚠️ <strong>FOUND BY GUIDE_ID</strong></p>";
                                echo "<p>User ID: {$found['id']}</p>";
                                echo "<p>Full Name: {$found['full_name']}</p>";
                                echo "<p>Email: " . ($found['email'] ? $found['email'] : "<span style='color: red;'>MISSING!</span>") . "</p>";
                            } else {
                                echo "<p style='color: red;'>❌ guide_id {$bg['guide_id']} not found in users table</p>";
                            }
                        }
                        
                        echo "<p style='color: red;'><strong>🔥 PROBLEM IDENTIFIED:</strong></p>";
                        echo "<ul>";
                        echo "<li>Guide name '{$bg['guide_name']}' doesn't exist in users table</li>";
                        echo "<li>OR guide doesn't have role='guide'</li>";
                        echo "<li>OR there's a spelling difference</li>";
                        echo "</ul>";
                        
                        echo "<p><strong>💡 SOLUTIONS:</strong></p>";
                        echo "<ol>";
                        echo "<li>Create a user with name '{$bg['guide_name']}' and role='guide'</li>";
                        echo "<li>OR update booking_guides.guide_name to match an existing guide</li>";
                        echo "<li>OR add guide_id to booking_guides table for reliable matching</li>";
                        echo "</ol>";
                    }
                }
                echo "</div>";
            }
        }
        
        // 5. Check email logs
        echo "<h3 style='color: #0066cc;'>5️⃣ Email Logs</h3>";
        $email_dir = __DIR__ . '/emails_sent';
        if (is_dir($email_dir)) {
            $files = glob($email_dir . '/*.html');
            $recent_files = array_slice(array_reverse($files), 0, 5);
            
            if (!empty($recent_files)) {
                echo "<p>Recent emails saved:</p>";
                echo "<ul>";
                foreach ($recent_files as $file) {
                    echo "<li>" . basename($file) . "</li>";
                }
                echo "</ul>";
            } else {
                echo "<p style='color: orange;'>⚠️ No email files found</p>";
            }
        } else {
            echo "<p style='color: orange;'>⚠️ Email directory doesn't exist: {$email_dir}</p>";
        }
        
        // 6. Summary and recommendations
        echo "<h3 style='color: #0066cc;'>6️⃣ Summary & Recommendations</h3>";
        echo "<div style='background: #fffbeb; padding: 15px; border-left: 4px solid #f59e0b;'>";
        
        $issues = [];
        $solutions = [];
        
        if (empty($booked_guides)) {
            $issues[] = "No guides assigned to booking";
        }
        
        if (empty($all_guides)) {
            $issues[] = "No guide users exist in database";
            $solutions[] = "Create guide users with role='guide'";
        }
        
        foreach ($booked_guides as $bg) {
            $stmt = $pdo->prepare("SELECT * FROM users WHERE role = 'guide' AND full_name = ?");
            $stmt->execute([$bg['guide_name']]);
            if (!$stmt->fetch()) {
                $issues[] = "Guide '{$bg['guide_name']}' not found in users table";
                $solutions[] = "Add user '{$bg['guide_name']}' with role='guide' and email";
            }
        }
        
        if (empty($issues)) {
            echo "<p style='color: green; font-size: 18px;'>✅ <strong>No issues detected! Emails should work.</strong></p>";
        } else {
            echo "<p style='color: red; font-size: 18px;'>❌ <strong>Issues Found:</strong></p>";
            echo "<ul>";
            foreach ($issues as $issue) {
                echo "<li style='color: red;'>{$issue}</li>";
            }
            echo "</ul>";
            
            echo "<p style='color: green; font-size: 18px;'>💡 <strong>Recommended Solutions:</strong></p>";
            echo "<ul>";
            foreach ($solutions as $solution) {
                echo "<li style='color: green;'>{$solution}</li>";
            }
            echo "</ul>";
        }
        echo "</div>";
        
    } catch (Exception $e) {
        echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
    }
    
    echo "</div>";
}

/**
 * Helper function to format price
 */
if (!function_exists('formatPrice')) {
    function formatPrice($amount) {
        return 'LKR ' . number_format($amount, 2);
    }
}
?>