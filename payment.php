 <?php
require_once 'config.php';
require_once 'NowPaymentsAPI.php';

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Please login to continue']);
    exit;
}

// Handle payment initiation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'initiate_payment') {
    if (!validate_csrf($_POST['csrf_token'])) {
        echo json_encode(['success' => false, 'message' => 'CSRF token validation failed']);
        exit;
    }
    
    $plan_id = intval($_POST['plan_id']);
    $payment_method = sanitize($_POST['payment_method']);
    
    // Get plan details
    $stmt = $pdo->prepare("SELECT * FROM plans WHERE id = ?");
    $stmt->execute([$plan_id]);
    $plan = $stmt->fetch();
    
    if (!$plan) {
        echo json_encode(['success' => false, 'message' => 'Invalid plan selected']);
        exit;
    }
    
    // Generate transaction ID
    $transaction_id = 'TX' . time() . rand(1000, 9999);
    
    // Create payment record
    $stmt = $pdo->prepare("INSERT INTO payments (user_id, plan_id, amount, payment_method, transaction_id, status) VALUES (?, ?, ?, ?, ?, 'pending')");
    $stmt->execute([$_SESSION['user_id'], $plan_id, $plan['price'], $payment_method, $transaction_id]);
    $payment_id = $pdo->lastInsertId();
    
    // Handle different payment methods
    if ($payment_method === 'crypto') {
        // Initialize NowPayments API
        $nowpayments = new NowPaymentsAPI(getSetting('nowpayments_api_key'));
        
        // Create payment
        $payment_data = [
            'price_amount' => $plan['price'],
            'price_currency' => 'usd',
            'pay_currency' => 'btc',
            'ipn_callback_url' => SITE_URL . '/ipn.php',
            'order_id' => $transaction_id,
            'order_description' => $plan['name'] . ' subscription',
            'success_url' => SITE_URL . '/payment_success.php',
            'cancel_url' => SITE_URL . '/payment_cancel.php'
        ];
        
        $response = $nowpayments->createPayment($payment_data);
        $response_data = json_decode($response, true);
        
        if (isset($response_data['payment_id'])) {
            // Update payment with NowPayments ID
            $stmt = $pdo->prepare("UPDATE payments SET gateway_payment_id = ?, gateway_response = ? WHERE id = ?");
            $stmt->execute([$response_data['payment_id'], $response, $payment_id]);
            
            echo json_encode([
                'success' => true, 
                'message' => 'Payment initiated', 
                'payment_url' => $response_data['invoice_url'],
                'payment_id' => $payment_id
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to create payment: ' . $response]);
        }
    } else {
        // For other payment methods, redirect to their payment pages
        echo json_encode([
            'success' => true, 
            'message' => 'Redirect to payment gateway', 
            'redirect' => true,
            'payment_id' => $payment_id
        ]);
    }
    exit;
}

// Handle payment verification
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'verify_payment') {
    $payment_id = intval($_POST['payment_id']);
    
    // Get payment details
    $stmt = $pdo->prepare("SELECT * FROM payments WHERE id = ? AND user_id = ?");
    $stmt->execute([$payment_id, $_SESSION['user_id']]);
    $payment = $stmt->fetch();
    
    if (!$payment) {
        echo json_encode(['success' => false, 'message' => 'Payment not found']);
        exit;
    }
    
    if ($payment['status'] === 'completed') {
        echo json_encode(['success' => true, 'message' => 'Payment already completed']);
        exit;
    }
    
    // Check payment status based on method
    if ($payment['payment_method'] === 'crypto') {
        $nowpayments = new NowPaymentsAPI(getSetting('nowpayments_api_key'));
        $response = $nowpayments->getPaymentStatus($payment['gateway_payment_id']);
        $response_data = json_decode($response, true);
        
        if (isset($response_data['payment_status']) && $response_data['payment_status'] === 'finished') {
            // Update payment status
            $stmt = $pdo->prepare("UPDATE payments SET status = 'completed', updated_at = NOW() WHERE id = ?");
            $stmt->execute([$payment_id]);
            
            // Create subscription
            $end_date = date('Y-m-d H:i:s', strtotime("+{$payment['duration']} days"));
            $stmt = $pdo->prepare("INSERT INTO user_subscriptions (user_id, plan_id, payment_id, end_date) VALUES (?, ?, ?, ?)");
            $stmt->execute([$_SESSION['user_id'], $payment['plan_id'], $payment_id, $end_date]);
            
            // Handle referral earnings if applicable
            $user_stmt = $pdo->prepare("SELECT referred_by FROM users WHERE id = ?");
            $user_stmt->execute([$_SESSION['user_id']]);
            $user = $user_stmt->fetch();
            
            if ($user && $user['referred_by']) {
                $referral_earnings = $payment['amount'] * 0.1; // 10% referral earnings
                
                // Add earnings to referrer's balance
                $stmt = $pdo->prepare("UPDATE users SET balance = balance + ? WHERE id = ?");
                $stmt->execute([$referral_earnings, $user['referred_by']]);
                
                // Record referral earnings
                $stmt = $pdo->prepare("INSERT INTO referral_earnings (referrer_id, referred_id, payment_id, amount) VALUES (?, ?, ?, ?)");
                $stmt->execute([$user['referred_by'], $_SESSION['user_id'], $payment_id, $referral_earnings]);
            }
            
            echo json_encode(['success' => true, 'message' => 'Payment completed successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Payment not yet confirmed']);
        }
    } else {
        // For other payment methods, implement their verification logic
        echo json_encode(['success' => false, 'message' => 'Payment verification not implemented for this method']);
    }
    exit;
}
?>