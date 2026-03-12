<?php
/**
 * Payment Success Page
 * Handles Paystack payment callback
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
                $success = true;
                $message = 'Payment completed successfully!';
                $paymentDetails = $paystackResponse['data'];
                
                // In real app, update database here
                error_log("Payment verified: Reference=$reference, Amount=" . ($paymentDetails['amount'] / 100));
                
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
    
    <!-- Bootstrap 5.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome 6.5 -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }
        
        .result-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
            padding: 3rem;
            text-align: center;
            max-width: 500px;
            width: 100%;
        }
        
        .result-icon {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            margin: 0 auto 2rem;
            color: white;
        }
        
        .success-icon {
            background: linear-gradient(135deg, #10b981, #059669);
        }
        
        .error-icon {
            background: linear-gradient(135deg, #ef4444, #dc2626);
        }
        
        .result-title {
            font-size: 2rem;
            font-weight: 800;
            margin-bottom: 1rem;
        }
        
        .result-message {
            font-size: 1.1rem;
            margin-bottom: 2rem;
            color: #64748b;
        }
        
        .payment-details {
            background: #f8fafc;
            border-radius: 12px;
            padding: 1.5rem;
            margin: 2rem 0;
            text-align: left;
        }
        
        .detail-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.75rem;
            padding-bottom: 0.75rem;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .detail-row:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }
        
        .detail-label {
            font-weight: 600;
            color: #64748b;
        }
        
        .detail-value {
            font-weight: 600;
            color: #1e293b;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 0.75rem 2rem;
            border-radius: 25px;
            font-weight: 600;
        }
        
        .btn-outline-secondary {
            border-color: #e2e8f0;
            color: #64748b;
            border-radius: 25px;
            padding: 0.75rem 2rem;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="result-container">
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
                        <span class="detail-value"><?php echo htmlspecialchars($paymentDetails['reference']); ?></span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Amount:</span>
                        <span class="detail-value">₦<?php echo number_format($paymentDetails['amount'] / 100, 2); ?></span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Date:</span>
                        <span class="detail-value"><?php echo date('M j, Y g:i A', strtotime($paymentDetails['paid_at'])); ?></span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Status:</span>
                        <span class="detail-value text-success">Completed</span>
                    </div>
                    <?php if (isset($paymentDetails['authorization']['channel'])): ?>
                        <div class="detail-row">
                            <span class="detail-label">Method:</span>
                            <span class="detail-value"><?php echo ucfirst($paymentDetails['authorization']['channel']); ?></span>
                        </div>
                    <?php endif; ?>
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
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
