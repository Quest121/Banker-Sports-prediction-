<?php
require_once 'config.php';

// Admin access only
if (!isAdmin()) {
    header('HTTP/1.0 403 Forbidden');
    echo 'Access denied';
    exit;
}

// Get dashboard statistics
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action']) && $_GET['action'] === 'get_stats') {
    // Total users
    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM users");
    $stmt->execute();
    $total_users = $stmt->fetch()['total'];
    
    // Total subscribers
    $stmt = $pdo->prepare("SELECT COUNT(DISTINCT user_id) as total FROM user_subscriptions WHERE is_active = 1 AND end_date > NOW()");
    $stmt->execute();
    $total_subscribers = $stmt->fetch()['total'];
    
    // Total revenue
    $stmt = $pdo->prepare("SELECT SUM(amount) as total FROM payments WHERE status = 'completed'");
    $stmt->execute();
    $total_revenue = $stmt->fetch()['total'] ?? 0;
    
    // Today's revenue
    $stmt = $pdo->prepare("SELECT SUM(amount) as total FROM payments WHERE status = 'completed' AND DATE(created_at) = CURDATE()");
    $stmt->execute();
    $today_revenue = $stmt->fetch()['total'] ?? 0;
    
    // Weekly revenue
    $stmt = $pdo->prepare("SELECT SUM(amount) as total FROM payments WHERE status = 'completed' AND YEARWEEK(created_at) = YEARWEEK(CURDATE())");
    $stmt->execute();
    $weekly_revenue = $stmt->fetch()['total'] ?? 0;
    
    // Monthly revenue
    $stmt = $pdo->prepare("SELECT SUM(amount) as total FROM payments WHERE status = 'completed' AND YEAR(created_at) = YEAR(CURDATE()) AND MONTH(created_at) = MONTH(CURDATE())");
    $stmt->execute();
    $monthly_revenue = $stmt->fetch()['total'] ?? 0;
    
    echo json_encode([
        'success' => true,
        'stats' => [
            'total_users' => $total_users,
            'total_subscribers' => $total_subscribers,
            'total_revenue' => $total_revenue,
            'today_revenue' => $today_revenue,
            'weekly_revenue' => $weekly_revenue,
            'monthly_revenue' => $monthly_revenue
        ]
    ]);
    exit;
}

// Get recent transactions
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action']) && $_GET['action'] === 'get_transactions') {
    $page = isset($_GET['page']) ? intval($_GET['page']) : 1;
    $limit = 10;
    $offset = ($page - 1) * $limit;
    
    $stmt = $pdo->prepare("
        SELECT p.*, u.name as user_name, pl.name as plan_name 
        FROM payments p 
        JOIN users u ON p.user_id = u.id 
        JOIN plans pl ON p.plan_id = pl.id 
        ORDER BY p.created_at DESC 
        LIMIT ? OFFSET ?
    ");
    $stmt->bindValue(1, $limit, PDO::PARAM_INT);
    $stmt->bindValue(2, $offset, PDO::PARAM_INT);
    $stmt->execute();
    $transactions = $stmt->fetchAll();
    
    // Get total count
    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM payments");
    $stmt->execute();
    $total = $stmt->fetch()['total'];
    
    echo json_encode([
        'success' => true,
        'transactions' => $transactions,
        'total' => $total,
        'page' => $page,
        'total_pages' => ceil($total / $limit)
    ]);
    exit;
}

// Get users list
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action']) && $_GET['action'] === 'get_users') {
    $page = isset($_GET['page']) ? intval($_GET['page']) : 1;
    $limit = 10;
    $offset = ($page - 1) * $limit;
    
    $stmt = $pdo->prepare("
        SELECT u.*, 
               (SELECT COUNT(*) FROM payments p WHERE p.user_id = u.id AND p.status = 'completed') as total_payments,
               (SELECT SUM(amount) FROM payments p WHERE p.user_id = u.id AND p.status = 'completed') as total_spent
        FROM users u 
        ORDER BY u.created_at DESC 
        LIMIT ? OFFSET ?
    ");
    $stmt->bindValue(1, $limit, PDO::PARAM_INT);
    $stmt->bindValue(2, $offset, PDO::PARAM_INT);
    $stmt->execute();
    $users = $stmt->fetchAll();
    
    // Get total count
    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM users");
    $stmt->execute();
    $total = $stmt->fetch()['total'];
    
    echo json_encode([
        'success' => true,
        'users' => $users,
        'total' => $total,
        'page' => $page,
        'total_pages' => ceil($total / $limit)
    ]);
    exit;
}

// Update settings
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_settings') {
    if (!validate_csrf($_POST['csrf_token'])) {
        echo json_encode(['success' => false, 'message' => 'CSRF token validation failed']);
        exit;
    }
    
    foreach ($_POST as $key => $value) {
        if (strpos($key, 'setting_') === 0) {
            $setting_key = substr($key, 8);
            $setting_value = sanitize($value);
            
            // Check if setting exists
            $stmt = $pdo->prepare("SELECT id FROM settings WHERE setting_key = ?");
            $stmt->execute([$setting_key]);
            
            if ($stmt->fetch()) {
                // Update existing setting
                $stmt = $pdo->prepare("UPDATE settings SET setting_value = ?, updated_at = NOW() WHERE setting_key = ?");
                $stmt->execute([$setting_value, $setting_key]);
            } else {
                // Insert new setting
                $stmt = $pdo->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (?, ?)");
                $stmt->execute([$setting_key, $setting_value]);
            }
        }
    }
    
    echo json_encode(['success' => true, 'message' => 'Settings updated successfully']);
    exit;
}

// Upload logo
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'upload_logo') {
    if (!validate_csrf($_POST['csrf_token'])) {
        echo json_encode(['success' => false, 'message' => 'CSRF token validation failed']);
        exit;
    }
    
    if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
        $file_tmp_path = $_FILES['logo']['tmp_name'];
        $file_name = $_FILES['logo']['name'];
        $file_size = $_FILES['logo']['size'];
        $file_type = $_FILES['logo']['type'];
        
        // Validate file type
        $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
        if (!in_array($file_type, $allowed_types)) {
            echo json_encode(['success' => false, 'message' => 'Only JPG, JPEG, PNG & GIF files are allowed']);
            exit;
        }
        
        // Validate file size (max 2MB)
        if ($file_size > 2097152) {
            echo json_encode(['success' => false, 'message' => 'File size must be less than 2MB']);
            exit;
        }
        
        // Generate unique filename
        $file_extension = pathinfo($file_name, PATHINFO_EXTENSION);
        $new_file_name = 'logo_' . time() . '.' . $file_extension;
        $upload_path = 'uploads/' . $new_file_name;
        
        // Move uploaded file
        if (move_uploaded_file($file_tmp_path, $upload_path)) {
            // Update setting
            $stmt = $pdo->prepare("UPDATE settings SET setting_value = ? WHERE setting_key = 'website_logo'");
            $stmt->execute([$new_file_name]);
            
            echo json_encode(['success' => true, 'message' => 'Logo uploaded successfully', 'file_name' => $new_file_name]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to upload logo']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'No file uploaded or upload error']);
    }
    exit;
}
?>