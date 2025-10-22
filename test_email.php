<?php
/**
 * Email Testing Script
 * Run this file to test your email system
 */

require_once 'config.php';
require_once 'email_functions.php';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email System Test</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background: #f5f5f5;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
            border-bottom: 3px solid #0ea5e9;
            padding-bottom: 10px;
        }
        .test-section {
            margin: 20px 0;
            padding: 20px;
            background: #f8fafc;
            border-radius: 8px;
            border-left: 4px solid #0ea5e9;
        }
        .success {
            background: #d1fae5;
            border-left-color: #10b981;
            color: #065f46;
        }
        .error {
            background: #fee2e2;
            border-left-color: #ef4444;
            color: #991b1b;
        }
        .info {
            background: #dbeafe;
            border-left-color: #3b82f6;
            color: #1e40af;
        }
        button {
            background: #0ea5e9;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
            margin: 10px 5px;
        }
        button:hover {
            background: #0284c7;
        }
        .log {
            background: #1f2937;
            color: #10b981;
            padding: 15px;
            border-radius: 6px;
            font-family: 'Courier New', monospace;
            font-size: 14px;
            margin: 10px 0;
            max-height: 300px;
            overflow-y: auto;
        }
        input[type="email"] {
            width: 100%;
            padding: 10px;
            border: 2px solid #e5e7eb;
            border-radius: 6px;
            font-size: 16px;
            margin: 10px 0;
        }
        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: bold;
            margin-left: 10px;
        }
        .badge-yes {
            background: #d1fae5;
            color: #065f46;
        }
        .badge-no {
            background: #fee2e2;
            color: #991b1b;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📧 Email System Test</h1>

        <?php
        // Check system status
        global $phpmailer_available;
        $email_dir = __DIR__ . '/emails_sent';
        $email_dir_exists = is_dir($email_dir);
        $email_dir_writable = $email_dir_exists && is_writable($email_dir);
        ?>

        <div class="test-section info">
            <h3>📊 System Status</h3>
            <p>
                <strong>PHPMailer Installed:</strong> 
                <span class="status-badge <?= $phpmailer_available ? 'badge-yes' : 'badge-no' ?>">
                    <?= $phpmailer_available ? '✅ YES' : '❌ NO' ?>
                </span>
            </p>
            <p>
                <strong>Email Directory:</strong> 
                <span class="status-badge <?= $email_dir_exists ? 'badge-yes' : 'badge-no' ?>">
                    <?= $email_dir_exists ? '✅ EXISTS' : '❌ MISSING' ?>
                </span>
            </p>
            <p>
                <strong>Directory Writable:</strong> 
                <span class="status-badge <?= $email_dir_writable ? 'badge-yes' : 'badge-no' ?>">
                    <?= $email_dir_writable ? '✅ YES' : '❌ NO' ?>
                </span>
            </p>
            <p><strong>SMTP Host:</strong> <?= SMTP_HOST ?></p>
            <p><strong>SMTP User:</strong> <?= SMTP_USERNAME ?></p>
        </div>

        <?php if (isset($_POST['test_email'])): ?>
            <div class="test-section">
                <h3>🧪 Test Results</h3>
                <?php
                $test_email = sanitize($_POST['test_email']);
                
                if (!filter_var($test_email, FILTER_VALIDATE_EMAIL)) {
                    echo '<div class="test-section error"><p>❌ Invalid email address!</p></div>';
                } else {
                    $subject = "Test Email from Villa Marevia";
                    $message = "
                    <!DOCTYPE html>
                    <html>
                    <head><meta charset='UTF-8'></head>
                    <body style='font-family: Arial; padding: 20px;'>
                        <div style='background: linear-gradient(135deg, #0ea5e9, #22c55e); color: white; padding: 30px; border-radius: 10px; text-align: center;'>
                            <h1>✅ Email Test Successful!</h1>
                            <p>Your email system is working correctly.</p>
                        </div>
                        <div style='padding: 20px;'>
                            <h2>System Information</h2>
                            <p><strong>Sent at:</strong> " . date('Y-m-d H:i:s') . "</p>
                            <p><strong>PHPMailer:</strong> " . ($phpmailer_available ? 'Installed' : 'Not installed') . "</p>
                            <p><strong>Method:</strong> " . ($phpmailer_available ? 'SMTP via PHPMailer' : 'Basic PHP mail()') . "</p>
                        </div>
                        <div style='background: #f0fdf4; padding: 15px; border-radius: 8px; margin-top: 20px;'>
                            <p style='margin: 0; color: #065f46;'>
                                <strong>✓ This is a test email from Villa Marevia booking system.</strong>
                            </p>
                        </div>
                    </body>
                    </html>
                    ";
                    
                    $result = sendEmail($test_email, $subject, $message, 'Test User');
                    
                    if ($result) {
                        echo '<div class="test-section success">';
                        echo '<p><strong>✅ Email processed successfully!</strong></p>';
                        echo '<p>Test email sent to: <strong>' . htmlspecialchars($test_email) . '</strong></p>';
                        
                        if (!$phpmailer_available) {
                            echo '<p><strong>📁 Email saved to:</strong> <code>emails_sent/</code> folder</p>';
                            echo '<p style="margin-top: 10px; padding: 10px; background: #fef3c7; border-radius: 6px; color: #92400e;">';
                            echo '<strong>Note:</strong> PHPMailer is not installed. Emails are being saved to files. ';
                            echo 'To send actual emails, install PHPMailer or configure your server\'s mail settings.';
                            echo '</p>';
                        } else {
                            echo '<p>Check your inbox (and spam folder) for the test email.</p>';
                        }
                        echo '</div>';
                        
                        // Show saved email location
                        if ($email_dir_exists) {
                            $files = glob($email_dir . '/SENT_*.html');
                            if (!empty($files)) {
                                rsort($files);
                                $latest = basename($files[0]);
                                echo '<p><strong>Latest saved email:</strong> <code>' . $latest . '</code></p>';
                            }
                        }
                    } else {
                        echo '<div class="test-section error">';
                        echo '<p>❌ Email sending failed!</p>';
                        echo '<p>Check the error log below for details.</p>';
                        echo '</div>';
                    }
                }
                ?>
            </div>

            <div class="test-section">
                <h3>📋 Recent Log Entries</h3>
                <div class="log">
                    <?php
                    $log_file = __DIR__ . '/error_log';
                    if (file_exists($log_file)) {
                        $log_lines = file($log_file);
                        $recent_logs = array_slice($log_lines, -15);
                        foreach ($recent_logs as $line) {
                            echo htmlspecialchars($line) . "\n";
                        }
                    } else {
                        echo "No error log found.";
                    }
                    ?>
                </div>
            </div>

            <?php if ($email_dir_exists): ?>
            <div class="test-section">
                <h3>📂 Saved Emails</h3>
                <?php
                $sent_files = glob($email_dir . '/SENT_*.html');
                $failed_files = glob($email_dir . '/FAILED_*.html');
                ?>
                <p><strong>Sent:</strong> <?= count($sent_files) ?> emails</p>
                <p><strong>Failed:</strong> <?= count($failed_files) ?> emails</p>
                
                <?php if (!empty($sent_files)): ?>
                    <p style="margin-top: 15px;"><strong>Recent sent emails:</strong></p>
                    <ul>
                        <?php 
                        rsort($sent_files);
                        foreach (array_slice($sent_files, 0, 5) as $file): 
                        ?>
                            <li>
                                <a href="emails_sent/<?= basename($file) ?>" target="_blank">
                                    <?= basename($file) ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
            <?php endif; ?>

        <?php endif; ?>

        <div class="test-section">
            <h3>🧪 Send Test Email</h3>
            <form method="POST">
                <label><strong>Enter your email address:</strong></label>
                <input 
                    type="email" 
                    name="test_email" 
                    placeholder="your-email@example.com"
                    required
                    value="<?= htmlspecialchars($_POST['test_email'] ?? '') ?>"
                >
                <button type="submit">📨 Send Test Email</button>
            </form>
        </div>

        <?php if (!$phpmailer_available): ?>
        <div class="test-section error">
            <h3>⚠️ PHPMailer Not Installed</h3>
            <p><strong>To install PHPMailer and enable actual email sending:</strong></p>
            <ol>
                <li>Open Command Prompt in your project folder</li>
                <li>Run: <code>cd C:\wamp64\www\VillaMarevia</code></li>
                <li>Run: <code>composer require phpmailer/phpmailer</code></li>
                <li>Refresh this page</li>
            </ol>
            <p style="margin-top: 15px;">
                <strong>Don't have Composer?</strong> Download it from: 
                <a href="https://getcomposer.org" target="_blank">https://getcomposer.org</a>
            </p>
            <p style="margin-top: 15px; padding: 10px; background: #dbeafe; border-radius: 6px;">
                <strong>Note:</strong> The system still works without PHPMailer! 
                Emails are saved to the <code>emails_sent/</code> folder so you can verify the booking process is working.
            </p>
        </div>
        <?php endif; ?>

        <div class="test-section info">
            <h3>📖 Next Steps</h3>
            <ol>
                <li><strong>Test the email system</strong> using the form above</li>
                <li><strong>Check the emails_sent folder</strong> to see saved emails</li>
                <li><strong>Install PHPMailer</strong> (optional) for actual email delivery</li>
                <li><strong>Configure SMTP settings</strong> in <code>smtp_config.php</code></li>
                <li><strong>Test a real booking</strong> to verify everything works</li>
            </ol>
        </div>

        <div style="margin-top: 20px; text-align: center;">
            <a href="index.php">
                <button>← Back to Home</button>
            </a>
            <a href="<?= $email_dir_exists ? 'emails_sent/' : '#' ?>">
                <button <?= !$email_dir_exists ? 'disabled' : '' ?>>
                    📂 View Saved Emails
                </button>
            </a>
        </div>
    </div>
</body>
</html>