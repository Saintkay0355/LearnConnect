<?php
session_start();
require_once '../includes/config.php';
require_once '../includes/fees_functions.php';
require_once '../includes/paystack_integration.php';

$success = '';
$error = '';
$paymentData = null;

// Get payment reference from URL
$reference = $_GET['reference'] ?? '';

if (empty($reference)) {
    $error = 'Invalid payment reference.';
} else {
    // Verify payment
    $verificationResult = verifyAndCompletePayment($reference);
    
    if ($verificationResult['success']) {
        $success = $verificationResult['message'];
        $paymentData = $verificationResult['payment_data'];
        $transactionData = $verificationResult['transaction_data'];
        
        // Get student details for the payment
        $stmt = $pdo->prepare("
            SELECT u.first_name, u.last_name, u.email, cl.class_name,
                   s.session_name, t.term_name
            FROM fee_payments fp
            JOIN users u ON fp.student_id = u.id
            LEFT JOIN class_levels cl ON u.class_level_id = cl.id
            JOIN academic_sessions s ON fp.session_id = s.id
            JOIN terms t ON fp.term_id = t.id
            WHERE fp.payment_reference = ?
        ");
        $stmt->execute([$reference]);
        $studentInfo = $stmt->fetch();
        
        // Get payment items
        $stmt = $pdo->prepare("
            SELECT pi.*, fc.name as category_name
            FROM payment_items pi
            JOIN fee_categories fc ON pi.fee_category_id = fc.id
            WHERE pi.payment_id = ?
        ");
        $stmt->execute([$paymentData['id']]);
        $paymentItems = $stmt->fetchAll();
        
    } else {
        $error = $verificationResult['message'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Verification | Millennium Model School</title>

    <!-- Bootstrap 5.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome 6.5 -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Favicon -->
    <link rel="shortcut icon" href="../images/scholarship.png" type="image/x-icon">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .verification-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            padding: 2rem;
            width: 100%;
            max-width: 600px;
            text-align: center;
        }

        .verification-icon {
            font-size: 4rem;
            margin-bottom: 1rem;
        }

        .success-icon {
            color: #10b981;
        }

        .error-icon {
            color: #ef4444;
        }

        .verification-title {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .payment-details {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 1.5rem;
            margin: 1.5rem 0;
            text-align: left;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.5rem 0;
            border-bottom: 1px solid #e9ecef;
        }

        .detail-row:last-child {
            border-bottom: none;
        }

        .detail-label {
            font-weight: 600;
            color: #6b7280;
        }

        .detail-value {
            font-weight: 500;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 0.75rem 2rem;
            border-radius: 25px;
            font-weight: 600;
            margin: 0.5rem;
        }

        .btn-outline-secondary {
            border-color: #6b7280;
            color: #6b7280;
            padding: 0.75rem 2rem;
            border-radius: 25px;
            font-weight: 600;
            margin: 0.5rem;
        }

        .payment-items {
            margin-top: 1rem;
        }

        .payment-item {
            display: flex;
            justify-content: space-between;
            padding: 0.5rem 0;
            border-bottom: 1px solid #e9ecef;
        }

        .payment-item:last-child {
            border-bottom: none;
            font-weight: 600;
            background: #f1f5f9;
            margin-top: 0.5rem;
            padding: 0.75rem;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <div class="verification-card">
        <?php if ($success && $paymentData): ?>
            <!-- Success State -->
            <div class="verification-icon success-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            
            <h2 class="verification-title text-success">Payment Successful!</h2>
            
            <p class="text-muted mb-4">
                Your payment has been processed successfully. Thank you for your payment.
            </p>

            <div class="payment-details">
                <div class="detail-row">
                    <span class="detail-label">Student Name:</span>
                    <span class="detail-value"><?php echo htmlspecialchars($studentInfo['first_name'] . ' ' . $studentInfo['last_name']); ?></span>
                </div>
                
                <div class="detail-row">
                    <span class="detail-label">Class:</span>
                    <span class="detail-value"><?php echo htmlspecialchars($studentInfo['class_name'] ?: 'Not Assigned'); ?></span>
                </div>
                
                <div class="detail-row">
                    <span class="detail-label">Session:</span>
                    <span class="detail-value"><?php echo htmlspecialchars($studentInfo['session_name']); ?></span>
                </div>
                
                <div class="detail-row">
                    <span class="detail-label">Term:</span>
                    <span class="detail-value"><?php echo htmlspecialchars($studentInfo['term_name']); ?></span>
                </div>
                
                <div class="detail-row">
                    <span class="detail-label">Payment Reference:</span>
                    <span class="detail-value"><?php echo htmlspecialchars($paymentData['payment_reference']); ?></span>
                </div>
                
                <div class="detail-row">
                    <span class="detail-label">Payment Date:</span>
                    <span class="detail-value"><?php echo date('M j, Y g:i A', strtotime($paymentData['payment_date'])); ?></span>
                </div>
                
                <div class="detail-row">
                    <span class="detail-label">Amount Paid:</span>
                    <span class="detail-value text-success fw-bold">₦<?php echo number_format($paymentData['amount_paid'], 2); ?></span>
                </div>

                <?php if (!empty($paymentItems)): ?>
                    <div class="payment-items">
                        <h6 class="mt-3 mb-2">Payment Breakdown:</h6>
                        <?php foreach ($paymentItems as $item): ?>
                            <div class="payment-item">
                                <span><?php echo htmlspecialchars($item['category_name']); ?></span>
                                <span>₦<?php echo number_format($item['amount'], 2); ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="mt-4">
                <?php if (isset($_SESSION['user_id']) && $_SESSION['role'] === 'student'): ?>
                    <a href="../pages/student/fees.php" class="btn btn-primary">
                        <i class="fas fa-arrow-left me-2"></i>Back to Fees
                    </a>
                    <a href="../pages/student/dashboard.php" class="btn btn-outline-secondary">
                        <i class="fas fa-home me-2"></i>Dashboard
                    </a>
                <?php else: ?>
                    <a href="../login.php" class="btn btn-primary">
                        <i class="fas fa-sign-in-alt me-2"></i>Login to Portal
                    </a>
                <?php endif; ?>
                
                <button onclick="window.print()" class="btn btn-outline-secondary">
                    <i class="fas fa-print me-2"></i>Print Receipt
                </button>
            </div>

        <?php else: ?>
            <!-- Error State -->
            <div class="verification-icon error-icon">
                <i class="fas fa-times-circle"></i>
            </div>
            
            <h2 class="verification-title text-danger">Payment Verification Failed</h2>
            
            <p class="text-muted mb-4">
                <?php echo htmlspecialchars($error ?: 'We could not verify your payment. Please contact support if you believe this is an error.'); ?>
            </p>

            <?php if ($reference): ?>
                <div class="payment-details">
                    <div class="detail-row">
                        <span class="detail-label">Payment Reference:</span>
                        <span class="detail-value"><?php echo htmlspecialchars($reference); ?></span>
                    </div>
                </div>
            <?php endif; ?>

            <div class="mt-4">
                <?php if (isset($_SESSION['user_id']) && $_SESSION['role'] === 'student'): ?>
                    <a href="../pages/student/fees.php" class="btn btn-primary">
                        <i class="fas fa-arrow-left me-2"></i>Back to Fees
                    </a>
                    <a href="../pages/student/dashboard.php" class="btn btn-outline-secondary">
                        <i class="fas fa-home me-2"></i>Dashboard
                    </a>
                <?php else: ?>
                    <a href="../login.php" class="btn btn-primary">
                        <i class="fas fa-sign-in-alt me-2"></i>Login to Portal
                    </a>
                <?php endif; ?>
                
                <a href="mailto:support@millenniumschool.edu" class="btn btn-outline-secondary">
                    <i class="fas fa-envelope me-2"></i>Contact Support
                </a>
            </div>
        <?php endif; ?>

        <div class="mt-4 pt-3 border-top">
            <small class="text-muted">
                <i class="fas fa-shield-alt me-1"></i>
                Secured by Paystack | Millennium Model School
            </small>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Auto-redirect after successful payment (optional)
        <?php if ($success && isset($_SESSION['user_id'])): ?>
            setTimeout(() => {
                if (confirm('Payment successful! Would you like to return to your dashboard?')) {
                    window.location.href = '../pages/student/dashboard.php';
                }
            }, 5000);
        <?php endif; ?>
    </script>
</body>
</html>
