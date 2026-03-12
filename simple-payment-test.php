<?php
/**
 * Simple Payment Test
 * Basic test to see if payment processing works
 */

require_once 'includes/config.php';
require_once 'includes/auth.php';
require_once 'includes/paystack_config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo "Please login first: <a href='login.php'>Login</a>";
    exit;
}

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Simple test payment data
        $studentId = $_SESSION['user_id'];
        $amount = 1000; // ₦10.00 test amount
        $reference = 'TEST_' . $studentId . '_' . time();
        
        // Get student email
        $stmt = $pdo->prepare("SELECT email, first_name, last_name FROM users WHERE id = ?");
        $stmt->execute([$studentId]);
        $student = $stmt->fetch();
        
        if (!$student) {
            throw new Exception('Student not found');
        }
        
        // Prepare Paystack data
        $paystackData = [
            'email' => $student['email'],
            'amount' => $amount * 100, // Convert to kobo
            'reference' => $reference,
            'currency' => 'NGN',
            'callback_url' => 'http://localhost/final/simple-payment-test.php?callback=1',
            'metadata' => [
                'student_id' => $studentId,
                'student_name' => $student['first_name'] . ' ' . $student['last_name'],
                'test_payment' => true
            ]
        ];
        
        // Initialize Paystack transaction
        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL => "https://api.paystack.co/transaction/initialize",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => json_encode($paystackData),
            CURLOPT_HTTPHEADER => [
                "Authorization: Bearer " . PAYSTACK_SECRET_KEY,
                "Content-Type: application/json",
            ],
        ]);
        
        $response = curl_exec($curl);
        $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        $curlError = curl_error($curl);
        curl_close($curl);
        
        if ($curlError) {
            throw new Exception('CURL Error: ' . $curlError);
        }
        
        if ($httpCode !== 200) {
            throw new Exception('HTTP Error: ' . $httpCode . ' - ' . $response);
        }
        
        $paystackResponse = json_decode($response, true);
        
        if (!$paystackResponse) {
            throw new Exception('Invalid JSON response from Paystack');
        }
        
        if (!$paystackResponse['status']) {
            throw new Exception('Paystack Error: ' . ($paystackResponse['message'] ?? 'Unknown error'));
        }
        
        // Success - redirect to Paystack
        $authUrl = $paystackResponse['data']['authorization_url'];
        header("Location: $authUrl");
        exit;
        
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}

// Handle callback
if (isset($_GET['callback'])) {
    $message = "Payment callback received! In a real system, we would verify the payment here.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple Payment Test</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f8f9fa;
            padding: 2rem 0;
        }
        .test-container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <div class="test-container">
        <h2>Simple Payment Test</h2>
        <p>This is a basic test to check if Paystack integration is working.</p>
        
        <?php if ($message): ?>
            <div class="alert alert-success">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert alert-danger">
                <strong>Error:</strong> <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <div class="card">
            <div class="card-body">
                <h5>Test Payment Details</h5>
                <ul>
                    <li><strong>Amount:</strong> ₦10.00 (Test amount)</li>
                    <li><strong>Student:</strong> <?php echo htmlspecialchars($_SESSION['first_name'] ?? 'Unknown'); ?></li>
                    <li><strong>Paystack Keys:</strong> 
                        <?php if (defined('PAYSTACK_SECRET_KEY')): ?>
                            <span class="text-success">✓ Configured</span>
                        <?php else: ?>
                            <span class="text-danger">✗ Missing</span>
                        <?php endif; ?>
                    </li>
                </ul>
                
                <form method="POST">
                    <button type="submit" class="btn btn-primary">
                        Test Paystack Payment (₦10.00)
                    </button>
                </form>
            </div>
        </div>
        
        <div class="mt-3">
            <h6>Debug Information:</h6>
            <small class="text-muted">
                <strong>Secret Key:</strong> <?php echo defined('PAYSTACK_SECRET_KEY') ? substr(PAYSTACK_SECRET_KEY, 0, 20) . '...' : 'Not defined'; ?><br>
                <strong>Public Key:</strong> <?php echo defined('PAYSTACK_PUBLIC_KEY') ? substr(PAYSTACK_PUBLIC_KEY, 0, 20) . '...' : 'Not defined'; ?><br>
                <strong>User ID:</strong> <?php echo $_SESSION['user_id'] ?? 'Not set'; ?><br>
                <strong>User Email:</strong> <?php echo $_SESSION['email'] ?? 'Not set'; ?>
            </small>
        </div>
        
        <div class="mt-4">
            <a href="pages/student/fees.php" class="btn btn-outline-secondary">
                Back to Fees Page
            </a>
            <a href="test-payment-setup.php" class="btn btn-outline-info">
                Run Full Diagnostic
            </a>
        </div>
    </div>
</body>
</html>
