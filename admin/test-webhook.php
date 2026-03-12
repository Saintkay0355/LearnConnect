<?php
session_start();
require_once '../includes/config.php';
require_once '../includes/admin_auth.php';
require_once '../includes/paystack_integration.php';

// Require admin access
requireAdmin();

$testResult = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'test_signature') {
        $testPayload = $_POST['test_payload'] ?? '';
        $testSignature = $_POST['test_signature'] ?? '';
        
        if (empty($testPayload) || empty($testSignature)) {
            $error = 'Please provide both payload and signature for testing.';
        } else {
            try {
                $paystack = getPaystackInstance();
                $isValid = $paystack->validateWebhook($testPayload, $testSignature);
                
                if ($isValid) {
                    $testResult = 'success';
                } else {
                    $testResult = 'invalid';
                }
            } catch (Exception $e) {
                $error = 'Test failed: ' . $e->getMessage();
            }
        }
    } elseif ($action === 'generate_test') {
        // Generate a test webhook payload and signature
        $testPayload = json_encode([
            'event' => 'charge.success',
            'data' => [
                'id' => 123456789,
                'domain' => 'test',
                'status' => 'success',
                'reference' => 'TEST_' . time(),
                'amount' => 100000, // 1000 naira in kobo
                'message' => 'Test payment',
                'gateway_response' => 'Successful',
                'paid_at' => date('c'),
                'created_at' => date('c'),
                'channel' => 'card',
                'currency' => 'NGN',
                'customer' => [
                    'id' => 123456,
                    'first_name' => 'Test',
                    'last_name' => 'Student',
                    'email' => 'test@millenniumschool.edu'
                ]
            ]
        ]);
        
        // Generate signature using the secret key
        $config = getPaystackConfig();
        $testSignature = hash_hmac('sha512', $testPayload, $config['secret_key']);
        
        $_POST['test_payload'] = $testPayload;
        $_POST['test_signature'] = $testSignature;
    }
}

// Check webhook logs
$logFile = '../logs/webhook_' . date('Y-m-d') . '.log';
$recentLogs = [];
if (file_exists($logFile)) {
    $logs = file($logFile, FILE_IGNORE_NEW_LINES);
    $recentLogs = array_slice(array_reverse($logs), 0, 10);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Webhook Testing | Admin Panel</title>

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
            padding: 2rem 0;
        }

        .container {
            max-width: 900px;
        }

        .card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            border: none;
            margin-bottom: 1.5rem;
        }

        .card-header {
            background: transparent;
            border-bottom: 1px solid #e5e7eb;
            padding: 1.5rem;
            font-weight: 600;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 25px;
            font-weight: 600;
        }

        .log-entry {
            background: #f8f9fa;
            border-radius: 5px;
            padding: 0.75rem;
            margin-bottom: 0.5rem;
            font-family: 'Courier New', monospace;
            font-size: 0.85rem;
            border-left: 4px solid #6b7280;
        }

        .log-entry.error {
            border-left-color: #ef4444;
            background: #fef2f2;
        }

        .log-entry.warning {
            border-left-color: #f59e0b;
            background: #fffbeb;
        }

        .log-entry.success {
            border-left-color: #10b981;
            background: #f0fdf4;
        }

        .code-block {
            background: #1f2937;
            color: #f9fafb;
            padding: 1rem;
            border-radius: 5px;
            font-family: 'Courier New', monospace;
            font-size: 0.85rem;
            overflow-x: auto;
        }

        .alert-custom {
            border-radius: 10px;
            border: none;
            padding: 1rem 1.5rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="text-center mb-4">
            <h2 class="text-white">Webhook Testing Tool</h2>
            <p class="text-white-50">Test and debug Paystack webhook signature validation</p>
        </div>

        <!-- Test Results -->
        <?php if ($testResult === 'success'): ?>
            <div class="alert alert-success alert-custom">
                <i class="fas fa-check-circle me-2"></i>
                <strong>Signature Valid!</strong> The webhook signature validation passed.
            </div>
        <?php elseif ($testResult === 'invalid'): ?>
            <div class="alert alert-danger alert-custom">
                <i class="fas fa-times-circle me-2"></i>
                <strong>Signature Invalid!</strong> The webhook signature validation failed.
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-danger alert-custom">
                <i class="fas fa-exclamation-circle me-2"></i>
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <!-- Webhook Configuration Info -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Webhook Configuration</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <strong>Webhook URL:</strong><br>
                        <code><?php echo htmlspecialchars(PAYSTACK_WEBHOOK_URL); ?></code>
                    </div>
                    <div class="col-md-6">
                        <strong>Environment:</strong><br>
                        <span class="badge bg-<?php echo getPaystackEnvironment() === 'test' ? 'warning' : 'success'; ?>">
                            <?php echo ucfirst(getPaystackEnvironment()); ?>
                        </span>
                    </div>
                </div>
                
                <div class="mt-3">
                    <strong>Setup Instructions:</strong>
                    <ol class="mt-2">
                        <li>Go to your <a href="https://dashboard.paystack.com/#/settings/developer" target="_blank">Paystack Dashboard</a></li>
                        <li>Navigate to Settings → API Keys & Webhooks</li>
                        <li>Add this webhook URL: <code><?php echo htmlspecialchars(PAYSTACK_WEBHOOK_URL); ?></code></li>
                        <li>Select events: <code>charge.success</code>, <code>charge.failed</code></li>
                    </ol>
                </div>
            </div>
        </div>

        <!-- Signature Testing -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-key me-2"></i>Test Webhook Signature</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="">
                    <div class="row mb-3">
                        <div class="col-12">
                            <button type="submit" name="action" value="generate_test" class="btn btn-outline-primary">
                                <i class="fas fa-magic me-2"></i>Generate Test Data
                            </button>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="test_payload" class="form-label">Test Payload (JSON):</label>
                        <textarea class="form-control" id="test_payload" name="test_payload" rows="8" 
                                  placeholder="Paste webhook payload here..."><?php echo htmlspecialchars($_POST['test_payload'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="test_signature" class="form-label">Test Signature:</label>
                        <input type="text" class="form-control" id="test_signature" name="test_signature" 
                               placeholder="Paste X-Paystack-Signature header value here..."
                               value="<?php echo htmlspecialchars($_POST['test_signature'] ?? ''); ?>">
                    </div>
                    
                    <button type="submit" name="action" value="test_signature" class="btn btn-primary">
                        <i class="fas fa-check me-2"></i>Test Signature
                    </button>
                </form>
            </div>
        </div>

        <!-- Troubleshooting -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-tools me-2"></i>Troubleshooting</h5>
            </div>
            <div class="card-body">
                <h6>Common Issues & Solutions:</h6>
                
                <div class="mb-3">
                    <strong>1. Invalid Signature Error:</strong>
                    <ul>
                        <li>Check that your secret key is correct in <code>paystack_config.php</code></li>
                        <li>Ensure webhook URL is accessible from the internet</li>
                        <li>Verify the webhook URL in Paystack dashboard matches exactly</li>
                    </ul>
                </div>
                
                <div class="mb-3">
                    <strong>2. For Testing/Development:</strong>
                    <p>You can temporarily disable signature validation by editing <code>payment/webhook.php</code>:</p>
                    <div class="code-block">
$skipSignatureValidation = true; // Set to true for testing only
                    </div>
                    <div class="alert alert-warning mt-2">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Warning:</strong> Never disable signature validation in production!
                    </div>
                </div>
                
                <div class="mb-3">
                    <strong>3. Testing with ngrok (for local development):</strong>
                    <ol>
                        <li>Install ngrok: <code>npm install -g ngrok</code></li>
                        <li>Run: <code>ngrok http 80</code> (or your local port)</li>
                        <li>Use the ngrok URL for webhook: <code>https://abc123.ngrok.io/payment/webhook.php</code></li>
                    </ol>
                </div>
            </div>
        </div>

        <!-- Recent Webhook Logs -->
        <?php if (!empty($recentLogs)): ?>
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-list me-2"></i>Recent Webhook Logs</h5>
                </div>
                <div class="card-body">
                    <?php foreach ($recentLogs as $log): ?>
                        <?php
                        $logClass = '';
                        if (strpos($log, 'error') !== false || strpos($log, 'failed') !== false) {
                            $logClass = 'error';
                        } elseif (strpos($log, 'warning') !== false) {
                            $logClass = 'warning';
                        } elseif (strpos($log, 'success') !== false || strpos($log, 'processed') !== false) {
                            $logClass = 'success';
                        }
                        ?>
                        <div class="log-entry <?php echo $logClass; ?>">
                            <?php echo htmlspecialchars($log); ?>
                        </div>
                    <?php endforeach; ?>
                    
                    <?php if (count($recentLogs) === 0): ?>
                        <p class="text-muted">No recent webhook logs found.</p>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- Navigation -->
        <div class="text-center">
            <a href="test-paystack.php" class="btn btn-outline-light me-2">
                <i class="fas fa-vial me-2"></i>Paystack Test
            </a>
            <a href="fees-management.php" class="btn btn-outline-light me-2">
                <i class="fas fa-money-bill-wave me-2"></i>Fees Management
            </a>
            <a href="dashboard.php" class="btn btn-outline-light">
                <i class="fas fa-home me-2"></i>Dashboard
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Auto-format JSON in textarea
        document.getElementById('test_payload').addEventListener('blur', function() {
            try {
                const json = JSON.parse(this.value);
                this.value = JSON.stringify(json, null, 2);
            } catch (e) {
                // Invalid JSON, leave as is
            }
        });
    </script>
</body>
</html>
