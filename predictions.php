<?php
require_once 'config.php';

// Get predictions based on filters
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action']) && $_GET['action'] === 'get_predictions') {
    $filter = isset($_GET['filter']) ? sanitize($_GET['filter']) : 'all';
    $page = isset($_GET['page']) ? intval($_GET['page']) : 1;
    $limit = 10;
    $offset = ($page - 1) * $limit;
    
    $query = "SELECT p.*, 
                     CASE 
                         WHEN p.status = 'pending' THEN 'pending'
                         WHEN p.status = 'won' THEN 'won'
                         WHEN p.status = 'lost' THEN 'lost'
                     END as result_status
              FROM predictions p 
              WHERE 1=1";
    
    $params = [];
    
    // Apply filters
    if ($filter === 'today') {
        $query .= " AND DATE(p.match_time) = CURDATE()";
    } elseif ($filter === 'yesterday') {
        $query .= " AND DATE(p.match_time) = DATE_SUB(CURDATE(), INTERVAL 1 DAY)";
    } elseif ($filter === 'week') {
        $query .= " AND YEARWEEK(p.match_time) = YEARWEEK(CURDATE())";
    }
    
    // For non-admin users, only show past predictions or predictions they have access to
    if (!isAdmin()) {
        $query .= " AND (p.match_time < NOW() OR p.status != 'pending'";
        
        if (isLoggedIn()) {
            $query .= " OR EXISTS (SELECT 1 FROM user_prediction_access upa WHERE upa.prediction_id = p.id AND upa.user_id = ?)";
            $params[] = $_SESSION['user_id'];
        }
        
        $query .= ")";
    }
    
    $query .= " ORDER BY p.match_time DESC LIMIT ? OFFSET ?";
    $params[] = $limit;
    $params[] = $offset;
    
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $predictions = $stmt->fetchAll();
    
    // Get total count for pagination
    $count_query = "SELECT COUNT(*) as total FROM predictions p WHERE 1=1";
    
    if ($filter === 'today') {
        $count_query .= " AND DATE(p.match_time) = CURDATE()";
    } elseif ($filter === 'yesterday') {
        $count_query .= " AND DATE(p.match_time) = DATE_SUB(CURDATE(), INTERVAL 1 DAY)";
    } elseif ($filter === 'week') {
        $count_query .= " AND YEARWEEK(p.match_time) = YEARWEEK(CURDATE())";
    }
    
    if (!isAdmin()) {
        $count_query .= " AND (p.match_time < NOW() OR p.status != 'pending'";
        
        if (isLoggedIn()) {
            $count_query .= " OR EXISTS (SELECT 1 FROM user_prediction_access upa WHERE upa.prediction_id = p.id AND upa.user_id = ?)";
        }
        
        $count_query .= ")";
    }
    
    $count_stmt = $pdo->prepare($count_query);
    $count_params = isLoggedIn() && !isAdmin() ? [$_SESSION['user_id']] : [];
    $count_stmt->execute($count_params);
    $total = $count_stmt->fetch()['total'];
    
    echo json_encode([
        'success' => true, 
        'predictions' => $predictions, 
        'total' => $total,
        'page' => $page,
        'total_pages' => ceil($total / $limit)
    ]);
    exit;
}

// Access prediction (for paid users)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'access_prediction') {
    if (!isLoggedIn()) {
        echo json_encode(['success' => false, 'message' => 'Please login to access predictions']);
        exit;
    }
    
    $prediction_id = intval($_POST['prediction_id']);
    
    // Check if user has active subscription
    if (!hasActiveSubscription($_SESSION['user_id'])) {
        echo json_encode(['success' => false, 'message' => 'You need an active subscription to access predictions']);
        exit;
    }
    
    // Check if prediction exists
    $stmt = $pdo->prepare("SELECT * FROM predictions WHERE id = ?");
    $stmt->execute([$prediction_id]);
    $prediction = $stmt->fetch();
    
    if (!$prediction) {
        echo json_encode(['success' => false, 'message' => 'Prediction not found']);
        exit;
    }
    
    // Record access
    $stmt = $pdo->prepare("INSERT INTO user_prediction_access (user_id, prediction_id) VALUES (?, ?)");
    $stmt->execute([$_SESSION['user_id'], $prediction_id]);
    
    echo json_encode(['success' => true, 'prediction' => $prediction]);
    exit;
}

// Admin: Add new prediction
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_prediction' && isAdmin()) {
    if (!validate_csrf($_POST['csrf_token'])) {
        echo json_encode(['success' => false, 'message' => 'CSRF token validation failed']);
        exit;
    }
    
    $country = sanitize($_POST['country']);
    $league = sanitize($_POST['league']);
    $team_home = sanitize($_POST['team_home']);
    $team_away = sanitize($_POST['team_away']);
    $match_time = sanitize($_POST['match_time']);
    $prediction_text = sanitize($_POST['prediction_text']);
    
    // Validate inputs
    if (empty($country) || empty($league) || empty($team_home) || empty($team_away) || empty($match_time) || empty($prediction_text)) {
        echo json_encode(['success' => false, 'message' => 'All fields are required']);
        exit;
    }
    
    // Insert prediction
    $stmt = $pdo->prepare("INSERT INTO predictions (country, league, team_home, team_away, match_time, prediction_text, created_by) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$country, $league, $team_home, $team_away, $match_time, $prediction_text, $_SESSION['user_id']]);
    
    echo json_encode(['success' => true, 'message' => 'Prediction added successfully']);
    exit;
}

// Admin: Update prediction results
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_prediction_result' && isAdmin()) {
    if (!validate_csrf($_POST['csrf_token'])) {
        echo json_encode(['success' => false, 'message' => 'CSRF token validation failed']);
        exit;
    }
    
    $prediction_id = intval($_POST['prediction_id']);
    $result = sanitize($_POST['result']);
    $status = sanitize($_POST['status']);
    
    // Validate inputs
    if (empty($prediction_id) || empty($result) || empty($status)) {
        echo json_encode(['success' => false, 'message' => 'All fields are required']);
        exit;
    }
    
    if (!in_array($status, ['won', 'lost', 'pending'])) {
        echo json_encode(['success' => false, 'message' => 'Invalid status']);
        exit;
    }
    
    // Update prediction
    $stmt = $pdo->prepare("UPDATE predictions SET result = ?, status = ?, updated_at = NOW() WHERE id = ?");
    $stmt->execute([$result, $status, $prediction_id]);
    
    echo json_encode(['success' => true, 'message' => 'Prediction updated successfully']);
    exit;
}
?>