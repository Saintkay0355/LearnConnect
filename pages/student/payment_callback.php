<?php
/**
 * Paystack Payment Callback Handler
 * Millennium Model School
 */

require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/paystack_config.php';

// Require student login
requireRole('student');

$success = false;
$message = '';
$paymentDetails = null;

if (isset($_GET['reference'])) {
    $reference = $_GET['reference'];
    
    try {
        // Verify payment with Paystack
        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL => "https://api.paystack.co/transaction/verify/" . $reference,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                "Authorization: Bearer " . PAYSTACK_SECRET_KEY,
            ],
        ]);
        
        $response = curl_exec($curl);
        $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);
        
        if ($httpCode === 200) {
            $paystackResponse = json_decode($response, true);
            
            if ($paystackResponse['status'] && $paystackResponse['data']['status'] === 'success') {
                // Payment successful - update database
                $stmt = $pdo->prepare("
                    UPDATE fee_payments 
                    SET payment_status = 'completed', 
                        amount_paid = ?, 
                        payment_date = NOW(),
                        gateway_response = ?
                    WHERE paystack_reference = ?
                ");
                
                $amountPaid = $paystackResponse['data']['amount'] / 100; // Convert from kobo
                $stmt->execute([
                    $amountPaid,
                    json_encode($paystackResponse),
                    $reference
                ]);
                
                // Get payment details
                $stmt = $pdo->prepare("
                    SELECT fp.*, u.first_name, u.last_name
                    FROM fee_payments fp
                    JOIN users u ON fp.student_id = u.id
                    WHERE fp.paystack_reference = ?
                ");
                $stmt->execute([$reference]);
                $paymentDetails = $stmt->fetch();
                
                $success = true;
                $message = 'Payment completed successfully!';
                
            } else {
                $message = 'Payment verification failed: ' . ($paystackResponse['message'] ?? 'Unknown error');
            }
        } else {
            $message = 'Failed to verify payment with Paystack';
        }
        
    } catch (Exception $e) {
        $message = 'Error verifying payment: ' . $e->getMessage();
    }
} else {
    $message = 'No payment reference provided';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Result | LearnConnect Portal</title>
    
    <?php include '../../includes/portal_styles.php'; ?>
    
    <style>
        .result-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        }
        
        .result-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            padding: 3rem;
            text-align: center;
            max-width: 500px;
            width: 90%;
        }
        
        .result-icon {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            margin: 0 auto 2rem;
            color: white;
        }
        
        .success-icon {
            background: var(--success-gradient);
        }
        
        .error-icon {
            background: var(--danger-gradient);
        }
        
        .result-title {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }
        
        .result-message {
            font-size: 1.1rem;
            margin-bottom: 2rem;
            color: var(--text-muted);
        }
        
        .payment-details {
            background: var(--light);
            border-radius: 10px;
            padding: 1.5rem;
            margin: 2rem 0;
            text-align: left;
        }
        
        .detail-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.5rem;
        }
        
        .detail-label {
            font-weight: 600;
            color: var(--text-muted);
        }
        
        .detail-value {
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="result-container">
        <div class="result-card">
            <?php if ($success): ?>
                <div class="result-icon success-icon">
                    <i class="fas fa-check"></i>
                </div>
                <h1 class="result-title text-success">Payment Successful!</h1>
                <p class="result-message"><?php echo htmlspecialchars($message); ?></p>
                
                <?php if ($paymentDetails): ?>
                    <div class="payment-details">
                        <h5 class="mb-3">Payment Details</h5>
                        <div class="detail-row">
                            <span class="detail-label">Reference:</span>
                            <span class="detail-value"><?php echo htmlspecialchars($paymentDetails['payment_reference']); ?></span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Amount:</span>
                            <span class="detail-value">₦<?php echo number_format($paymentDetails['amount_paid'], 2); ?></span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Date:</span>
                            <span class="detail-value"><?php echo date('M j, Y g:i A', strtotime($paymentDetails['payment_date'])); ?></span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Status:</span>
                            <span class="detail-value text-success">Completed</span>
                        </div>
                    </div>
                <?php endif; ?>
                
            <?php else: ?>
                <div class="result-icon error-icon">
                    <i class="fas fa-times"></i>
                </div>
                <h1 class="result-title text-danger">Payment Failed</h1>
                <p class="result-message"><?php echo htmlspecialchars($message); ?></p>
            <?php endif; ?>
            
            <div class="d-grid gap-2">
                <a href="fees.php" class="btn btn-primary">
                    <i class="fas fa-arrow-left me-2"></i>Back to Fees
                </a>
                <a href="dashboard.php" class="btn btn-outline-secondary">
                    <i class="fas fa-home me-2"></i>Go to Dashboard
                </a>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
