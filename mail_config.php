<?php
// mail_config.php

// Enable PHP mail logging for debugging
ini_set("mail.log", "/tmp/mail.log");
ini_set("mail.add_x_header", TRUE);

// SMTP configuration (if using SMTP)
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', 'your_email@gmail.com');
define('SMTP_PASSWORD', 'your_app_password');
define('SMTP_ENCRYPTION', 'tls');

// Email settings
define('EMAIL_FROM', 'noreply@bankerbets.com');
define('EMAIL_FROM_NAME', 'BANKERBETS');
define('EMAIL_REPLY_TO', 'support@bankerbets.com');

// Function to send email using PHP's mail() function
function sendEmail($to, $subject, $message, $headers = '') {
    if (empty($headers)) {
        $headers = "From: " . EMAIL_FROM_NAME . " <" . EMAIL_FROM . ">\r\n";
        $headers .= "Reply-To: " . EMAIL_REPLY_TO . "\r\n";
        $headers .= "MIME-Version: 1.0\r\n";
        $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    }
    
    // Send email
    $success = mail($to, $subject, $message, $headers);
    
    // Log the email attempt
    error_log("Email sent to: $to, Subject: $subject, Success: " . ($success ? 'Yes' : 'No'));
    
    return $success;
}

// Function to send email using SMTP (if you have PHPMailer or similar)
function sendEmailSMTP($to, $subject, $message) {
    // This would require a library like PHPMailer
    // For now, we'll use the basic mail() function
    return sendEmail($to, $subject, $message);
}

// Function to send verification email
function sendVerificationEmail($email, $name, $token) {
    $subject = "Verify Your BANKERBETS Account";
    $verification_link = SITE_URL . "/verify.php?token=" . $token;
    
    $message = "
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset='UTF-8'>
        <title>Email Verification</title>
    </head>
    <body>
        <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;'>
            <h2>Welcome to BANKERBETS, $name!</h2>
            <p>Thank you for creating an account. Please verify your email address to activate your account.</p>
            <p><a href='$verification_link' style='background-color: #3498db; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px; display: inline-block;'>Verify Email Address</a></p>
            <p>Or copy and paste this link into your browser:</p>
            <p>$verification_link</p>
            <p>If you didn't create this account, please ignore this email.</p>
            <br>
            <p>Best regards,<br>The BANKERBETS Team</p>
        </div>
    </body>
    </html>";
    
    return sendEmail($email, $subject, $message);
}
?>