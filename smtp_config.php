<?php
/**
 * SMTP Configuration for Email Sending
 * 
 * Instructions for different email providers:
 */

// ====================================
// OPTION 1: GMAIL SMTP
// ====================================
// 1. Enable 2-Factor Authentication on your Gmail account
// 2. Generate App Password: https://myaccount.google.com/apppasswords
// 3. Use the 16-character app password below

define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', 'gururaja100100@gmail.com');  // Your Gmail address
define('SMTP_PASSWORD', 'ttiy zxkf nesw txsj');   // Gmail App Password (16 chars)
define('SMTP_FROM_EMAIL', 'villamarevia@gmail.com');
define('SMTP_FROM_NAME', 'Villa Marevia');
define('SMTP_REPLY_TO', 'info@villamarevia.com');

// ====================================
// OPTION 2: SENDGRID (Recommended for Production)
// ====================================
// Sign up at: https://sendgrid.com
// Create an API key and use it as password

/*
define('SMTP_HOST', 'smtp.sendgrid.net');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', 'apikey');  // Literally the word "apikey"
define('SMTP_PASSWORD', 'YOUR_SENDGRID_API_KEY');
define('SMTP_FROM_EMAIL', 'noreply@villamarevia.com');
define('SMTP_FROM_NAME', 'Villa Marevia');
define('SMTP_REPLY_TO', 'info@villamarevia.com');
*/

// ====================================
// OPTION 3: MAILGUN
// ====================================
// Sign up at: https://mailgun.com

/*
define('SMTP_HOST', 'smtp.mailgun.org');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', 'postmaster@yourdomain.mailgun.org');
define('SMTP_PASSWORD', 'YOUR_MAILGUN_PASSWORD');
define('SMTP_FROM_EMAIL', 'noreply@villamarevia.com');
define('SMTP_FROM_NAME', 'Villa Marevia');
define('SMTP_REPLY_TO', 'info@villamarevia.com');
*/

// ====================================
// OPTION 4: AWS SES
// ====================================
/*
define('SMTP_HOST', 'email-smtp.us-east-1.amazonaws.com');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', 'YOUR_AWS_ACCESS_KEY');
define('SMTP_PASSWORD', 'YOUR_AWS_SECRET_KEY');
define('SMTP_FROM_EMAIL', 'noreply@villamarevia.com');
define('SMTP_FROM_NAME', 'Villa Marevia');
define('SMTP_REPLY_TO', 'info@villamarevia.com');
*/

// ====================================
// OPTION 5: CUSTOM SMTP (Your hosting provider)
// ====================================
// Check your hosting provider's documentation for SMTP details
/*
define('SMTP_HOST', 'mail.yourdomain.com');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', 'noreply@villamarevia.com');
define('SMTP_PASSWORD', 'your-email-password');
define('SMTP_FROM_EMAIL', 'noreply@villamarevia.com');
define('SMTP_FROM_NAME', 'Villa Marevia');
define('SMTP_REPLY_TO', 'info@villamarevia.com');
*/
?>