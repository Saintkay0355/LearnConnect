<?php
/**
 * Paystack Configuration
 * Millennium Model School
 * 
 * IMPORTANT: Replace the test keys with your actual Paystack keys
 */

// REAL KEY REMOVED - NEVER COMMIT SECRETS!

// LIVE KEYS ARE NOW ACTIVE - REAL PAYMENTS WILL BE PROCESSED
// To switch back to test mode, replace with test keys:
// define('PAYSTACK_SECRET_KEY', 'sk_test_your_test_secret_key_here');
// define('PAYSTACK_PUBLIC_KEY', 'pk_test_your_test_public_key_here');

// Webhook URL (set this in your Paystack dashboard)
define('PAYSTACK_WEBHOOK_URL', 'http://localhost/final/payment/webhook.php');

// Payment settings
define('PAYMENT_CURRENCY', 'NGN');
define('PAYMENT_CALLBACK_URL', 'http://localhost/final/payment/verify.php');

/**
 * Get Paystack configuration
 */
function getPaystackConfig() {
    return [
        'secret_key' => PAYSTACK_SECRET_KEY,
        'public_key' => PAYSTACK_PUBLIC_KEY,
        'currency' => PAYMENT_CURRENCY,
        'callback_url' => PAYMENT_CALLBACK_URL,
        'webhook_url' => PAYSTACK_WEBHOOK_URL
    ];
}

/**
 * Validate Paystack configuration
 */
function validatePaystackConfig() {
    $config = getPaystackConfig();
    
    $errors = [];
    
    if (empty($config['secret_key']) || $config['secret_key'] === 'sk_test_your_secret_key_here') {
        $errors[] = 'Paystack secret key is not configured';
    }
    
    if (empty($config['public_key']) || $config['public_key'] === 'pk_test_your_public_key_here') {
        $errors[] = 'Paystack public key is not configured';
    }
    
    if (!filter_var($config['callback_url'], FILTER_VALIDATE_URL)) {
        $errors[] = 'Invalid callback URL';
    }
    
    if (!filter_var($config['webhook_url'], FILTER_VALIDATE_URL)) {
        $errors[] = 'Invalid webhook URL';
    }
    
    return [
        'valid' => empty($errors),
        'errors' => $errors
    ];
}

/**
 * Check if Paystack is properly configured
 */
function isPaystackConfigured() {
    $validation = validatePaystackConfig();
    return $validation['valid'];
}

/**
 * Get Paystack environment (test or live)
 */
function getPaystackEnvironment() {
    $secretKey = PAYSTACK_SECRET_KEY;
    return strpos($secretKey, 'sk_test_') === 0 ? 'test' : 'live';
}

/**
 * Format amount for Paystack (convert to kobo)
 */
function formatAmountForPaystack($amount) {
    return intval($amount * 100); // Convert naira to kobo
}

/**
 * Format amount from Paystack (convert from kobo)
 */
function formatAmountFromPaystack($amount) {
    return floatval($amount / 100); // Convert kobo to naira
}

/**
 * Generate payment metadata
 */
function generatePaymentMetadata($studentId, $sessionId, $termId, $feeItems = []) {
    global $pdo;
    
    try {
        // Get student details
        $stmt = $pdo->prepare("
            SELECT u.first_name, u.last_name, u.email, u.student_id, cl.class_name
            FROM users u
            LEFT JOIN class_levels cl ON u.class_level_id = cl.id
            WHERE u.id = ?
        ");
        $stmt->execute([$studentId]);
        $student = $stmt->fetch();
        
        // Get session and term details
        $stmt = $pdo->prepare("
            SELECT s.session_name, t.term_name
            FROM academic_sessions s
            JOIN terms t ON s.id = t.session_id
            WHERE s.id = ? AND t.id = ?
        ");
        $stmt->execute([$sessionId, $termId]);
        $sessionTerm = $stmt->fetch();
        
        return [
            'student_id' => $studentId,
            'student_name' => $student['first_name'] . ' ' . $student['last_name'],
            'student_email' => $student['email'],
            'student_number' => $student['student_id'],
            'class' => $student['class_name'] ?: 'Not Assigned',
            'session' => $sessionTerm['session_name'] ?: 'Unknown Session',
            'term' => $sessionTerm['term_name'] ?: 'Unknown Term',
            'payment_type' => 'school_fees',
            'fee_items' => $feeItems,
            'timestamp' => date('Y-m-d H:i:s'),
            'school_name' => 'Millennium Model School'
        ];
        
    } catch (Exception $e) {
        error_log("Error generating payment metadata: " . $e->getMessage());
        return [
            'student_id' => $studentId,
            'payment_type' => 'school_fees',
            'timestamp' => date('Y-m-d H:i:s'),
            'school_name' => 'Millennium Model School'
        ];
    }
}

/**
 * Log payment activity
 */
function logPaymentActivity($action, $data, $level = 'info') {
    $logFile = '../logs/payment_' . date('Y-m-d') . '.log';
    $logEntry = date('Y-m-d H:i:s') . " [{$level}] {$action}: " . json_encode($data) . "\n";
    
    // Create logs directory if it doesn't exist
    $logDir = dirname($logFile);
    if (!is_dir($logDir)) {
        mkdir($logDir, 0755, true);
    }
    
    file_put_contents($logFile, $logEntry, FILE_APPEND | LOCK_EX);
}

/**
 * Sanitize payment reference
 */
function sanitizePaymentReference($reference) {
    // Remove any non-alphanumeric characters except hyphens and underscores
    return preg_replace('/[^a-zA-Z0-9\-_]/', '', $reference);
}

/**
 * Validate payment amount
 */
function validatePaymentAmount($amount) {
    $amount = floatval($amount);
    
    if ($amount <= 0) {
        return ['valid' => false, 'message' => 'Amount must be greater than zero'];
    }
    
    if ($amount > 1000000) { // 1 million naira limit
        return ['valid' => false, 'message' => 'Amount exceeds maximum limit'];
    }
    
    return ['valid' => true, 'amount' => $amount];
}

/**
 * Get payment status display
 */
function getPaymentStatusDisplay($status) {
    $statuses = [
        'pending' => ['label' => 'Pending', 'class' => 'warning', 'icon' => 'clock'],
        'processing' => ['label' => 'Processing', 'class' => 'info', 'icon' => 'spinner'],
        'completed' => ['label' => 'Completed', 'class' => 'success', 'icon' => 'check-circle'],
        'failed' => ['label' => 'Failed', 'class' => 'danger', 'icon' => 'times-circle'],
        'cancelled' => ['label' => 'Cancelled', 'class' => 'secondary', 'icon' => 'ban'],
        'refunded' => ['label' => 'Refunded', 'class' => 'info', 'icon' => 'undo']
    ];
    
    return $statuses[$status] ?? ['label' => ucfirst($status), 'class' => 'secondary', 'icon' => 'question'];
}

/**
 * Format currency for display
 */
function formatCurrency($amount, $currency = 'NGN') {
    switch ($currency) {
        case 'NGN':
            return '₦' . number_format($amount, 2);
        case 'USD':
            return '$' . number_format($amount, 2);
        default:
            return $currency . ' ' . number_format($amount, 2);
    }
}

/**
 * Get payment method display
 */
function getPaymentMethodDisplay($method) {
    $methods = [
        'paystack' => ['label' => 'Paystack (Card/Bank)', 'icon' => 'credit-card', 'color' => 'primary'],
        'bank_transfer' => ['label' => 'Bank Transfer', 'icon' => 'university', 'color' => 'info'],
        'cash' => ['label' => 'Cash Payment', 'icon' => 'money-bill', 'color' => 'success'],
        'cheque' => ['label' => 'Cheque Payment', 'icon' => 'file-invoice', 'color' => 'warning']
    ];
    
    return $methods[$method] ?? ['label' => ucfirst($method), 'icon' => 'payment', 'color' => 'secondary'];
}
?>
