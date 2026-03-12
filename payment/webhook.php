<?php
/**
 * Paystack Webhook Handler
 * Millennium Model School
 */

require_once '../includes/config.php';
require_once '../includes/fees_functions.php';
require_once '../includes/paystack_integration.php';

// Log webhook activity
function logWebhook($event, $data, $status = 'received') {
    $logFile = '../logs/webhook_' . date('Y-m-d') . '.log';
    $logEntry = date('Y-m-d H:i:s') . " - Event: {$event}, Status: {$status}, Data: " . json_encode($data) . "\n";
    
    // Create logs directory if it doesn't exist
    $logDir = dirname($logFile);
    if (!is_dir($logDir)) {
        mkdir($logDir, 0755, true);
    }
    
    file_put_contents($logFile, $logEntry, FILE_APPEND | LOCK_EX);
}

// Get the payload
$payload = file_get_contents('php://input');
$signature = $_SERVER['HTTP_X_PAYSTACK_SIGNATURE'] ?? '';

// Log incoming webhook for debugging
logWebhook('incoming_webhook', [
    'payload_length' => strlen($payload),
    'signature_present' => !empty($signature),
    'signature_preview' => $signature ? substr($signature, 0, 20) . '...' : 'none',
    'headers' => array_filter($_SERVER, function($key) {
        return strpos($key, 'HTTP_') === 0;
    }, ARRAY_FILTER_USE_KEY)
]);

// For development/testing, you can temporarily disable signature validation
// Remove this block in production!
$skipSignatureValidation = false; // Set to true for testing only

if (!$skipSignatureValidation) {
    // Validate webhook signature
    $paystack = getPaystackInstance();
    if (!$paystack->validateWebhook($payload, $signature)) {
        http_response_code(400);
        logWebhook('signature_validation', [
            'error' => 'Invalid signature',
            'payload_preview' => substr($payload, 0, 200),
            'signature' => $signature
        ], 'failed');
        exit('Invalid signature');
    }
} else {
    logWebhook('signature_validation', ['message' => 'Signature validation skipped for testing'], 'warning');
}

// Parse the payload
$event = json_decode($payload, true);

if (!$event) {
    http_response_code(400);
    logWebhook('payload_parsing', ['error' => 'Invalid JSON'], 'failed');
    exit('Invalid JSON');
}

$eventType = $event['event'] ?? '';
$eventData = $event['data'] ?? [];

logWebhook($eventType, $eventData);

try {
    switch ($eventType) {
        case 'charge.success':
            handleChargeSuccess($eventData);
            break;
            
        case 'charge.failed':
            handleChargeFailed($eventData);
            break;
            
        case 'transfer.success':
            handleTransferSuccess($eventData);
            break;
            
        case 'transfer.failed':
            handleTransferFailed($eventData);
            break;
            
        default:
            logWebhook($eventType, $eventData, 'unhandled');
            break;
    }
    
    http_response_code(200);
    echo 'OK';
    
} catch (Exception $e) {
    error_log("Webhook processing error: " . $e->getMessage());
    logWebhook($eventType, ['error' => $e->getMessage()], 'error');
    http_response_code(500);
    echo 'Error processing webhook';
}

/**
 * Handle successful charge
 */
function handleChargeSuccess($data) {
    global $pdo;
    
    $reference = $data['reference'] ?? '';
    $amount = $data['amount'] ?? 0;
    $status = $data['status'] ?? '';
    
    if (empty($reference) || $status !== 'success') {
        logWebhook('charge.success', ['error' => 'Invalid charge data'], 'failed');
        return;
    }
    
    try {
        // Find the payment record
        $stmt = $pdo->prepare("SELECT * FROM fee_payments WHERE payment_reference = ?");
        $stmt->execute([$reference]);
        $payment = $stmt->fetch();
        
        if (!$payment) {
            logWebhook('charge.success', ['error' => 'Payment record not found', 'reference' => $reference], 'failed');
            return;
        }
        
        // Check if already processed
        if ($payment['payment_status'] === 'completed') {
            logWebhook('charge.success', ['message' => 'Payment already processed', 'reference' => $reference], 'duplicate');
            return;
        }
        
        // Update payment status
        $amountPaid = PaystackIntegration::koboToNaira($amount);
        
        $stmt = $pdo->prepare("
            UPDATE fee_payments 
            SET payment_status = 'completed', 
                payment_date = NOW(), 
                amount_paid = ?, 
                gateway_response = ?,
                updated_at = NOW()
            WHERE id = ?
        ");
        
        $stmt->execute([
            $amountPaid,
            json_encode($data),
            $payment['id']
        ]);
        
        // Send payment confirmation notification
        sendPaymentNotification($payment['student_id'], $payment['id'], 'payment_success');
        
        logWebhook('charge.success', [
            'message' => 'Payment completed successfully',
            'reference' => $reference,
            'amount' => $amountPaid,
            'payment_id' => $payment['id']
        ], 'processed');
        
    } catch (PDOException $e) {
        error_log("Database error in handleChargeSuccess: " . $e->getMessage());
        logWebhook('charge.success', ['error' => 'Database error', 'reference' => $reference], 'error');
        throw $e;
    }
}

/**
 * Handle failed charge
 */
function handleChargeFailed($data) {
    global $pdo;
    
    $reference = $data['reference'] ?? '';
    $status = $data['status'] ?? '';
    
    if (empty($reference)) {
        logWebhook('charge.failed', ['error' => 'Invalid charge data'], 'failed');
        return;
    }
    
    try {
        // Find the payment record
        $stmt = $pdo->prepare("SELECT * FROM fee_payments WHERE payment_reference = ?");
        $stmt->execute([$reference]);
        $payment = $stmt->fetch();
        
        if (!$payment) {
            logWebhook('charge.failed', ['error' => 'Payment record not found', 'reference' => $reference], 'failed');
            return;
        }
        
        // Update payment status
        $stmt = $pdo->prepare("
            UPDATE fee_payments 
            SET payment_status = 'failed', 
                gateway_response = ?,
                updated_at = NOW()
            WHERE id = ?
        ");
        
        $stmt->execute([
            json_encode($data),
            $payment['id']
        ]);
        
        // Send payment failure notification
        sendPaymentNotification($payment['student_id'], $payment['id'], 'payment_failed');
        
        logWebhook('charge.failed', [
            'message' => 'Payment failed',
            'reference' => $reference,
            'payment_id' => $payment['id']
        ], 'processed');
        
    } catch (PDOException $e) {
        error_log("Database error in handleChargeFailed: " . $e->getMessage());
        logWebhook('charge.failed', ['error' => 'Database error', 'reference' => $reference], 'error');
        throw $e;
    }
}

/**
 * Handle successful transfer (for refunds)
 */
function handleTransferSuccess($data) {
    // Handle transfer success if needed for refunds
    logWebhook('transfer.success', $data, 'processed');
}

/**
 * Handle failed transfer
 */
function handleTransferFailed($data) {
    // Handle transfer failure if needed for refunds
    logWebhook('transfer.failed', $data, 'processed');
}

/**
 * Send payment notification to student
 */
function sendPaymentNotification($studentId, $paymentId, $type) {
    global $pdo;
    
    try {
        $titles = [
            'payment_success' => 'Payment Successful',
            'payment_failed' => 'Payment Failed',
            'payment_due' => 'Payment Due Reminder',
            'payment_reminder' => 'Payment Reminder'
        ];
        
        $messages = [
            'payment_success' => 'Your school fee payment has been processed successfully. Thank you for your payment.',
            'payment_failed' => 'Your payment could not be processed. Please try again or contact support.',
            'payment_due' => 'You have outstanding school fees that are due for payment.',
            'payment_reminder' => 'This is a reminder that you have pending school fee payments.'
        ];
        
        $title = $titles[$type] ?? 'Payment Notification';
        $message = $messages[$type] ?? 'You have a payment notification.';
        
        $stmt = $pdo->prepare("
            INSERT INTO payment_notifications 
            (student_id, payment_id, notification_type, title, message) 
            VALUES (?, ?, ?, ?, ?)
        ");
        
        $stmt->execute([$studentId, $paymentId, $type, $title, $message]);
        
    } catch (PDOException $e) {
        error_log("Error sending payment notification: " . $e->getMessage());
    }
}
?>
