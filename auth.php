<?php
require_once 'config.php';
require_once 'mail_config.php';

// Handle user registration
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'register') {
    if (!validate_csrf($_POST['csrf_token'])) {
        echo json_encode(['success' => false, 'message' => 'CSRF token validation failed']);
        exit;
    }
    
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $referral_code = isset($_POST['referral_code']) ? sanitize($_POST['referral_code']) : null;
    
    // Validate inputs
    if (empty($name) || empty($email) || empty($password) || empty($confirm_password)) {
        echo json_encode(['success' => false, 'message' => 'All fields are required']);
        exit;
    }
    
    if (!isValidEmail($email)) {
        echo json_encode(['success' => false, 'message' => 'Invalid email format']);
        exit;
    }
    
    if ($password !== $confirm_password) {
        echo json_encode(['success' => false, 'message' => 'Passwords do not match']);
        exit;
    }
    
    if (strlen($password) < 6) {
        echo json_encode(['success' => false, 'message' => 'Password must be at least 6 characters']);
        exit;
    }
    
    // Check if email already exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        echo json_encode(['success' => false, 'message' => 'Email already registered']);
        exit;
    }
    
    // Check referral code if provided
    $referred_by = null;
    if ($referral_code) {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE referral_code = ?");
        $stmt->execute([$referral_code]);
        $referrer = $stmt->fetch();
        if ($referrer) {
            $referred_by = $referrer['id'];
        }
    }
    
    // Generate referral code for new user
    $user_referral_code = generateReferralCode();
    
    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    // Generate verification token
    $verification_token = generateToken();
    
    // Insert user
    $stmt = $pdo->prepare("INSERT INTO users (name, email, password, referral_code, referred_by, verification_token) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$name, $email, $hashed_password, $user_referral_code, $referred_by, $verification_token]);
    
    // Send verification email
    $verification_sent = sendVerificationEmail($email, $name, $verification_token);
    
    if (!$verification_sent) {
        error_log("Failed to send verification email to: $email");
    }
    
    echo json_encode(['success' => true, 'message' => 'Registration successful. Please check your email for verification instructions.']);
    exit;
}

// Handle user login
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'login') {
    if (!validate_csrf($_POST['csrf_token'])) {
        echo json_encode(['success' => false, 'message' => 'CSRF token validation failed']);
        exit;
    }
    
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];
    
    // Validate inputs
    if (empty($email) || empty($password)) {
        echo json_encode(['success' => false, 'message' => 'Email and password are required']);
        exit;
    }
    
    // Get user
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    
    if (!$user || !password_verify($password, $user['password'])) {
        echo json_encode(['success' => false, 'message' => 'Invalid email or password']);
        exit;
    }
    
    if (!$user['email_verified']) {
        echo json_encode(['success' => false, 'message' => 'Please verify your email address before logging in']);
        exit;
    }
    
    // Set session variables
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['user_name'] = $user['name'];
    $_SESSION['user_role'] = $user['is_admin'] ? 'admin' : 'user';
    
    // Update last login
    $stmt = $pdo->prepare("UPDATE users SET last_login = NOW() WHERE id = ?");
    $stmt->execute([$user['id']]);
    
    // Log activity
    logActivity($user['id'], 'login', 'User logged in');
    
    echo json_encode(['success' => true, 'message' => 'Login successful', 'is_admin' => $user['is_admin']]);
    exit;
}

// Handle admin login
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'admin_login') {
    if (!validate_csrf($_POST['csrf_token'])) {
        echo json_encode(['success' => false, 'message' => 'CSRF token validation failed']);
        exit;
    }
    
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];
    
    // Validate inputs
    if (empty($email) || empty($password)) {
        echo json_encode(['success' => false, 'message' => 'Email and password are required']);
        exit;
    }
    
    // Get admin user
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND is_admin = 1");
    $stmt->execute([$email]);
    $admin = $stmt->fetch();
    
    if (!$admin || !password_verify($password, $admin['password'])) {
        echo json_encode(['success' => false, 'message' => 'Invalid admin credentials']);
        exit;
    }
    
    if (!$admin['email_verified']) {
        echo json_encode(['success' => false, 'message' => 'Please verify your email address before logging in']);
        exit;
    }
    
    // Set session variables
    $_SESSION['user_id'] = $admin['id'];
    $_SESSION['user_email'] = $admin['email'];
    $_SESSION['user_name'] = $admin['name'];
    $_SESSION['user_role'] = 'admin';
    
    // Update last login
    $stmt = $pdo->prepare("UPDATE users SET last_login = NOW() WHERE id = ?");
    $stmt->execute([$admin['id']]);
    
    // Log activity
    logActivity($admin['id'], 'admin_login', 'Admin logged in');
    
    echo json_encode(['success' => true, 'message' => 'Admin login successful', 'is_admin' => true]);
    exit;
}

// Handle resend verification email
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'resend_verification') {
    if (!validate_csrf($_POST['csrf_token'])) {
        echo json_encode(['success' => false, 'message' => 'CSRF token validation failed']);
        exit;
    }
    
    $email = sanitize($_POST['email']);
    
    // Check if user exists
    $stmt = $pdo->prepare("SELECT id, name, email_verified FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    
    if (!$user) {
        echo json_encode(['success' => false, 'message' => 'Email not found']);
        exit;
    }
    
    if ($user['email_verified']) {
        echo json_encode(['success' => false, 'message' => 'Email already verified']);
        exit;
    }
    
    // Generate new verification token
    $verification_token = generateToken();
    
    // Update user with new token
    $stmt = $pdo->prepare("UPDATE users SET verification_token = ? WHERE email = ?");
    $stmt->execute([$verification_token, $email]);
    
    // Send verification email
    $verification_sent = sendVerificationEmail($email, $user['name'], $verification_token);
    
    if (!$verification_sent) {
        error_log("Failed to send verification email to: $email");
        echo json_encode(['success' => false, 'message' => 'Failed to send verification email']);
        exit;
    }
    
    echo json_encode(['success' => true, 'message' => 'Verification email sent']);
    exit;
}

// Handle forgot password
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'forgot_password') {
    if (!validate_csrf($_POST['csrf_token'])) {
        echo json_encode(['success' => false, 'message' => 'CSRF token validation failed']);
        exit;
    }
    
    $email = sanitize($_POST['email']);
    
    // Check if user exists
    $stmt = $pdo->prepare("SELECT id, name FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    
    if (!$user) {
        echo json_encode(['success' => false, 'message' => 'Email not found']);
        exit;
    }
    
    // Generate reset token
    $reset_token = generateToken();
    $reset_expires = date('Y-m-d H:i:s', strtotime('+1 hour'));
    
    // Update user with reset token
    $stmt = $pdo->prepare("UPDATE users SET reset_token = ?, reset_expires = ? WHERE email = ?");
    $stmt->execute([$reset_token, $reset_expires, $email]);
    
    // Send reset email
    $reset_link = SITE_URL . "/reset_password.php?token=" . $reset_token;
    $subject = "Password Reset Request";
    
    $message = "
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset='UTF-8'>
        <title>Password Reset</title>
    </head>
    <body>
        <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;'>
            <h2>Password Reset Request</h2>
            <p>Hello {$user['name']},</p>
            <p>You requested a password reset. Please click the link below to reset your password:</p>
            <p><a href='$reset_link' style='background-color: #3498db; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px; display: inline-block;'>Reset Password</a></p>
            <p>Or copy and paste this link into your browser:</p>
            <p>$reset_link</p>
            <p>This link will expire in 1 hour.</p>
            <p>If you didn't request this, please ignore this email.</p>
            <br>
            <p>Best regards,<br>The BANKERBETS Team</p>
        </div>
    </body>
    </html>";
    
    $headers = "From: " . EMAIL_FROM_NAME . " <" . EMAIL_FROM . ">\r\n";
    $headers .= "Reply-To: " . EMAIL_REPLY_TO . "\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    
    $email_sent = mail($email, $subject, $message, $headers);
    
    if (!$email_sent) {
        error_log("Failed to send password reset email to: $email");
        echo json_encode(['success' => false, 'message' => 'Failed to send password reset email']);
        exit;
    }
    
    echo json_encode(['success' => true, 'message' => 'Password reset instructions sent']);
    exit;
}

// Handle logout
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    if (isLoggedIn()) {
        logActivity($_SESSION['user_id'], 'logout', 'User logged out');
    }
    
    session_unset();
    session_destroy();
    
    if (isset($_SERVER['HTTP_REFERER'])) {
        header('Location: ' . $_SERVER['HTTP_REFERER']);
    } else {
        header('Location: index.php');
    }
    exit;
}
?>