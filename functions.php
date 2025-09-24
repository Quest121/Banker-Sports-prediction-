<?php
// Generate CSRF token
function csrf_token() {
    return $_SESSION['csrf_token'];
}

// Validate CSRF token
function validate_csrf($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// Redirect to a page
function redirect($url) {
    header("Location: $url");
    exit;
}

// Sanitize input
function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

// Generate random token
function generateToken($length = 32) {
    return bin2hex(random_bytes($length));
}

// Format date
function formatDate($date, $format = 'Y-m-d H:i:s') {
    $datetime = new DateTime($date);
    return $datetime->format($format);
}

// Get user IP address
function getClientIP() {
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        return $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        return $_SERVER['HTTP_X_FORWARDED_FOR'];
    } else {
        return $_SERVER['REMOTE_ADDR'];
    }
}

// Validate email
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// Generate referral code
function generateReferralCode() {
    $characters = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $code = '';
    for ($i = 0; $i < 8; $i++) {
        $code .= $characters[rand(0, strlen($characters) - 1)];
    }
    return $code;
}

// Log activity
function logActivity($userId, $action, $details = '') {
    global $pdo;
    $ip = getClientIP();
    $stmt = $pdo->prepare("INSERT INTO activity_log (user_id, action, details, ip_address) VALUES (?, ?, ?, ?)");
    $stmt->execute([$userId, $action, $details, $ip]);
}

// Check if user has active subscription
function hasActiveSubscription($userId) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM user_subscriptions WHERE user_id = ? AND is_active = 1 AND end_date > NOW()");
    $stmt->execute([$userId]);
    return $stmt->fetch() !== false;
}

// Get user's subscription
function getUserSubscription($userId) {
    global $pdo;
    $stmt = $pdo->prepare("
        SELECT us.*, p.name as plan_name, p.description as plan_description 
        FROM user_subscriptions us 
        JOIN plans p ON us.plan_id = p.id 
        WHERE us.user_id = ? AND us.is_active = 1 AND us.end_date > NOW()
    ");
    $stmt->execute([$userId]);
    return $stmt->fetch();
}
?>