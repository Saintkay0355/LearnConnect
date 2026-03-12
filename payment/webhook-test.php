<?php
/**
 * Test Webhook Handler (No Signature Validation)
 * Use this for testing webhook functionality without signature validation
 * DO NOT USE IN PRODUCTION!
 */

require_once '../includes/config.php';
require_once '../includes/fees_functions.php';
require_once '../includes/paystack_integration.php';

// Log webhook activity
function logTestWebhook($event, $data, $status = 'received') {
    $logFile = '../logs/webhook_test_' . date('Y-m-d') . '.log';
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
logTestWebhook('incoming_webhook', [
    'method' => $_SERVER['REQUEST_METHOD'],
    'payload_length' => strlen($payload),
    'signature_present' => !empty($signature),
    'signature' => $signature,
    'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? '',
    'ip_address' => $_SERVER['REMOTE_ADDR'] ?? '',
    'headers' => array_filter($_SERVER, function($key) {
        return strpos($key, 'HTTP_') === 0;
    }, ARRAY_FILTER_USE_KEY)
]);

// Parse the payload
$event = json_decode($payload, true);

if (!$event) {
    http_response_code(400);
    logTestWebhook('payload_parsing', ['error' => 'Invalid JSON', 'payload' => $payload], 'failed');
    exit('Invalid JSON');
}

$eventType = $event['event'] ?? '';
$eventData = $event['data'] ?? [];

logTestWebhook($eventType, $eventData);

try {
    switch ($eventType) {
        case 'charge.success':
            handleChargeSuccessTest($eventData);
            break;
            
        case 'charge.failed':
            handleChargeFailedTest($eventData);
            break;
            
        default:
            logTestWebhook($eventType, $eventData, 'unhandled');
            break;
    }
    
    http_response_code(200);
    echo 'OK - Test webhook processed';
    
} catch (Exception $e) {
    error_log("Test webhook processing error: " . $e->getMessage());
    logTestWebhook($eventType, ['error' => $e->getMessage()], 'error');
    http_response_code(500);
    echo 'Error processing test webhook';
}

/**
 * Handle successful charge (test version)
 */
function handleChargeSuccessTest($data) {
    global $pdo;
    
    $reference = $data['reference'] ?? '';
    $amount = $data['amount'] ?? 0;
    $status = $data['status'] ?? '';
    
    logTestWebhook('charge.success', [
        'reference' => $reference,
        'amount' => $amount,
        'status' => $status,
        'processing' => 'started'
    ]);
    
    if (empty($reference) || $status !== 'success') {
        logTestWebhook('charge.success', ['error' => 'Invalid charge data'], 'failed');
        return;
    }
    
    try {
        // Find the payment record
        $stmt = $pdo->prepare("SELECT * FROM fee_payments WHERE payment_reference = ?");
        $stmt->execute([$reference]);
        $payment = $stmt->fetch();
        
        if (!$payment) {
            logTestWebhook('charge.success', [
                'error' => 'Payment record not found', 
                'reference' => $reference,
                'note' => 'This might be a test payment or the reference might not exist in the database'
            ], 'failed');
            return;
        }
        
        // Check if already processed
        if ($payment['payment_status'] === 'completed') {
            logTestWebhook('charge.success', [
                'message' => 'Payment already processed', 
                'reference' => $reference
            ], 'duplicate');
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
        
        logTestWebhook('charge.success', [
            'message' => 'Payment completed successfully',
            'reference' => $reference,
            'amount_paid' => $amountPaid,
            'payment_id' => $payment['id']
        ], 'processed');
        
    } catch (PDOException $e) {
        error_log("Database error in handleChargeSuccessTest: " . $e->getMessage());
        logTestWebhook('charge.success', [
            'error' => 'Database error: ' . $e->getMessage(), 
            'reference' => $reference
        ], 'error');
        throw $e;
    }
}

/**
 * Handle failed charge (test version)
 */
function handleChargeFailedTest($data) {
    global $pdo;
    
    $reference = $data['reference'] ?? '';
    $status = $data['status'] ?? '';
    
    logTestWebhook('charge.failed', [
        'reference' => $reference,
        'status' => $status,
        'processing' => 'started'
    ]);
    
    if (empty($reference)) {
        logTestWebhook('charge.failed', ['error' => 'Invalid charge data'], 'failed');
        return;
    }
    
    try {
        // Find the payment record
        $stmt = $pdo->prepare("SELECT * FROM fee_payments WHERE payment_reference = ?");
        $stmt->execute([$reference]);
        $payment = $stmt->fetch();
        
        if (!$payment) {
            logTestWebhook('charge.failed', [
                'error' => 'Payment record not found', 
                'reference' => $reference,
                'note' => 'This might be a test payment or the reference might not exist in the database'
            ], 'failed');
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
        
        logTestWebhook('charge.failed', [
            'message' => 'Payment marked as failed',
            'reference' => $reference,
            'payment_id' => $payment['id']
        ], 'processed');
        
    } catch (PDOException $e) {
        error_log("Database error in handleChargeFailedTest: " . $e->getMessage());
        logTestWebhook('charge.failed', [
            'error' => 'Database error: ' . $e->getMessage(), 
            'reference' => $reference
        ], 'error');
        throw $e;
    }
}

// If accessed via GET, show simple status page
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <title>Test Webhook Endpoint</title>
        <style>
            body { font-family: Arial, sans-serif; margin: 40px; background: #f5f5f5; }
            .container { background: white; padding: 30px; border-radius: 10px; max-width: 600px; margin: 0 auto; }
            .status { padding: 15px; border-radius: 5px; margin: 20px 0; }
            .success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
            .warning { background: #fff3cd; color: #856404; border: 1px solid #ffeaa7; }
            .info { background: #d1ecf1; color: #0c5460; border: 1px solid #bee5eb; }
            code { background: #f8f9fa; padding: 2px 6px; border-radius: 3px; }
        </style>
    </head>
    <body>
        <div class="container">
            <h2>🧪 Test Webhook Endpoint</h2>
            
            <div class="status info">
                <strong>Status:</strong> Test webhook endpoint is active and ready to receive webhooks.
            </div>
            
            <div class="status warning">
                <strong>⚠️ Warning:</strong> This is a test endpoint with signature validation disabled. 
                Do not use in production!
            </div>
            
            <h3>Usage:</h3>
            <p>Use this URL in your Paystack dashboard for testing:</p>
            <code><?php echo (isset($_SERVER['HTTPS']) ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']; ?></code>
            
            <h3>Supported Events:</h3>
            <ul>
                <li><code>charge.success</code> - Payment successful</li>
                <li><code>charge.failed</code> - Payment failed</li>
            </ul>
            
            <h3>Logs:</h3>
            <p>Check webhook activity in: <code>logs/webhook_test_<?php echo date('Y-m-d'); ?>.log</code></p>
            
            <p><a href="../admin/test-webhook.php">← Back to Webhook Testing Tool</a></p>
        </div>
    </body>
    </html>
    <?php
    exit;
}
?>
