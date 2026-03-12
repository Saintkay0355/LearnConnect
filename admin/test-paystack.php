<?php
session_start();
require_once '../includes/config.php';
require_once '../includes/admin_auth.php';
require_once '../includes/paystack_integration.php';

// Require admin access
requireAdmin();

$testResults = [];
$overallStatus = 'success';

// Test 1: Configuration Check
try {
    $config = getPaystackConfig();
    if (empty($config['secret_key']) || $config['secret_key'] === 'sk_test_your_secret_key_here') {
        $testResults['config'] = [
            'status' => 'error',
            'message' => 'Paystack secret key not configured properly'
        ];
        $overallStatus = 'error';
    } elseif (empty($config['public_key']) || $config['public_key'] === 'pk_test_your_public_key_here') {
        $testResults['config'] = [
            'status' => 'error',
            'message' => 'Paystack public key not configured properly'
        ];
        $overallStatus = 'error';
    } else {
        $testResults['config'] = [
            'status' => 'success',
            'message' => 'Paystack configuration looks good',
            'details' => [
                'Environment' => getPaystackEnvironment(),
                'Secret Key' => substr($config['secret_key'], 0, 10) . '...',
                'Public Key' => substr($config['public_key'], 0, 10) . '...'
            ]
        ];
    }
} catch (Exception $e) {
    $testResults['config'] = [
        'status' => 'error',
        'message' => 'Configuration error: ' . $e->getMessage()
    ];
    $overallStatus = 'error';
}

// Test 2: Paystack Instance Creation
try {
    $paystack = getPaystackInstance();
    $testResults['instance'] = [
        'status' => 'success',
        'message' => 'Paystack instance created successfully'
    ];
} catch (Exception $e) {
    $testResults['instance'] = [
        'status' => 'error',
        'message' => 'Failed to create Paystack instance: ' . $e->getMessage()
    ];
    $overallStatus = 'error';
}

// Test 3: Database Tables Check
try {
    $requiredTables = [
        'fee_categories',
        'academic_sessions', 
        'terms',
        'class_levels',
        'fee_structure',
        'student_fee_assignments',
        'payment_methods',
        'fee_payments',
        'payment_items'
    ];
    
    $missingTables = [];
    foreach ($requiredTables as $table) {
        $stmt = $pdo->prepare("SHOW TABLES LIKE ?");
        $stmt->execute([$table]);
        if (!$stmt->fetch()) {
            $missingTables[] = $table;
        }
    }
    
    if (empty($missingTables)) {
        $testResults['database'] = [
            'status' => 'success',
            'message' => 'All required database tables exist'
        ];
    } else {
        $testResults['database'] = [
            'status' => 'warning',
            'message' => 'Some database tables are missing: ' . implode(', ', $missingTables),
            'action' => 'Run the fee system setup to create missing tables'
        ];
        if ($overallStatus === 'success') {
            $overallStatus = 'warning';
        }
    }
} catch (Exception $e) {
    $testResults['database'] = [
        'status' => 'error',
        'message' => 'Database check failed: ' . $e->getMessage()
    ];
    $overallStatus = 'error';
}

// Test 4: Sample Payment Test (if configuration is valid)
if ($testResults['config']['status'] === 'success' && $testResults['instance']['status'] === 'success') {
    try {
        // Test payment initialization with dummy data
        $testEmail = 'test@millenniumschool.edu';
        $testAmount = 1000; // 1000 naira
        $testReference = 'TEST_' . time();
        
        $paystack = getPaystackInstance();
        $result = $paystack->initializePayment($testEmail, $testAmount, $testReference, [
            'test' => true,
            'student_name' => 'Test Student'
        ]);
        
        if ($result['success']) {
            $testResults['payment_test'] = [
                'status' => 'success',
                'message' => 'Payment initialization test successful',
                'details' => [
                    'Reference' => $testReference,
                    'Amount' => '₦' . number_format($testAmount, 2),
                    'Authorization URL' => 'Generated successfully'
                ]
            ];
        } else {
            $testResults['payment_test'] = [
                'status' => 'error',
                'message' => 'Payment initialization test failed: ' . $result['message']
            ];
            $overallStatus = 'error';
        }
    } catch (Exception $e) {
        $testResults['payment_test'] = [
            'status' => 'error',
            'message' => 'Payment test error: ' . $e->getMessage()
        ];
        $overallStatus = 'error';
    }
} else {
    $testResults['payment_test'] = [
        'status' => 'skipped',
        'message' => 'Payment test skipped due to configuration issues'
    ];
}

// Test 5: Webhook URL Check
try {
    $webhookUrl = PAYSTACK_WEBHOOK_URL;
    if (filter_var($webhookUrl, FILTER_VALIDATE_URL)) {
        $testResults['webhook'] = [
            'status' => 'success',
            'message' => 'Webhook URL is properly configured',
            'details' => [
                'URL' => $webhookUrl,
                'Note' => 'Make sure this URL is set in your Paystack dashboard'
            ]
        ];
    } else {
        $testResults['webhook'] = [
            'status' => 'warning',
            'message' => 'Webhook URL needs to be configured properly',
            'action' => 'Update PAYSTACK_WEBHOOK_URL in paystack_config.php'
        ];
        if ($overallStatus === 'success') {
            $overallStatus = 'warning';
        }
    }
} catch (Exception $e) {
    $testResults['webhook'] = [
        'status' => 'error',
        'message' => 'Webhook check failed: ' . $e->getMessage()
    ];
    $overallStatus = 'error';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paystack Integration Test | Admin Panel</title>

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

        .test-container {
            max-width: 800px;
            margin: 0 auto;
        }

        .test-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            padding: 2rem;
            margin-bottom: 1.5rem;
        }

        .test-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .test-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
        }

        .test-icon.success { color: #10b981; }
        .test-icon.warning { color: #f59e0b; }
        .test-icon.error { color: #ef4444; }

        .test-item {
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            transition: all 0.3s ease;
        }

        .test-item.success {
            border-color: #10b981;
            background: #f0fdf4;
        }

        .test-item.warning {
            border-color: #f59e0b;
            background: #fffbeb;
        }

        .test-item.error {
            border-color: #ef4444;
            background: #fef2f2;
        }

        .test-item.skipped {
            border-color: #6b7280;
            background: #f9fafb;
        }

        .test-title {
            font-weight: 600;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
        }

        .test-title i {
            margin-right: 0.5rem;
        }

        .test-details {
            background: rgba(0, 0, 0, 0.05);
            border-radius: 5px;
            padding: 1rem;
            margin-top: 1rem;
            font-size: 0.9rem;
        }

        .test-action {
            background: rgba(59, 130, 246, 0.1);
            border: 1px solid #3b82f6;
            border-radius: 5px;
            padding: 0.75rem;
            margin-top: 1rem;
            color: #1e40af;
            font-size: 0.9rem;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 0.75rem 2rem;
            border-radius: 25px;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="test-container">
        <div class="test-card">
            <div class="test-header">
                <div class="test-icon <?php echo $overallStatus; ?>">
                    <i class="fas fa-<?php echo $overallStatus === 'success' ? 'check-circle' : ($overallStatus === 'warning' ? 'exclamation-triangle' : 'times-circle'); ?>"></i>
                </div>
                <h2>Paystack Integration Test</h2>
                <p class="text-muted">Testing Paystack configuration and integration</p>
            </div>

            <?php foreach ($testResults as $testName => $result): ?>
                <div class="test-item <?php echo $result['status']; ?>">
                    <div class="test-title">
                        <i class="fas fa-<?php echo $result['status'] === 'success' ? 'check-circle' : ($result['status'] === 'warning' ? 'exclamation-triangle' : ($result['status'] === 'error' ? 'times-circle' : 'minus-circle')); ?>"></i>
                        <?php echo ucwords(str_replace('_', ' ', $testName)); ?>
                    </div>
                    <div class="test-message">
                        <?php echo htmlspecialchars($result['message']); ?>
                    </div>
                    
                    <?php if (isset($result['details'])): ?>
                        <div class="test-details">
                            <strong>Details:</strong><br>
                            <?php foreach ($result['details'] as $key => $value): ?>
                                <strong><?php echo htmlspecialchars($key); ?>:</strong> <?php echo htmlspecialchars($value); ?><br>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (isset($result['action'])): ?>
                        <div class="test-action">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>Action Required:</strong> <?php echo htmlspecialchars($result['action']); ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>

            <div class="text-center mt-4">
                <a href="fees-management.php" class="btn btn-primary me-2">
                    <i class="fas fa-money-bill-wave me-2"></i>Go to Fees Management
                </a>
                <a href="setup-fees.php" class="btn btn-outline-secondary me-2">
                    <i class="fas fa-cog me-2"></i>Setup Fee System
                </a>
                <a href="dashboard.php" class="btn btn-outline-secondary">
                    <i class="fas fa-home me-2"></i>Dashboard
                </a>
            </div>

            <?php if ($overallStatus === 'error'): ?>
                <div class="alert alert-danger mt-4">
                    <h6><i class="fas fa-exclamation-triangle me-2"></i>Configuration Required</h6>
                    <p class="mb-2">To use Paystack payments, you need to:</p>
                    <ol class="mb-0">
                        <li>Get your Paystack API keys from <a href="https://dashboard.paystack.com/#/settings/developer" target="_blank">Paystack Dashboard</a></li>
                        <li>Update the keys in <code>includes/paystack_config.php</code></li>
                        <li>Set up webhook URL in your Paystack dashboard</li>
                        <li>Run the fee system setup if tables are missing</li>
                    </ol>
                </div>
            <?php elseif ($overallStatus === 'warning'): ?>
                <div class="alert alert-warning mt-4">
                    <h6><i class="fas fa-info-circle me-2"></i>Minor Issues Found</h6>
                    <p class="mb-0">Some configuration items need attention, but the system should work for basic functionality.</p>
                </div>
            <?php else: ?>
                <div class="alert alert-success mt-4">
                    <h6><i class="fas fa-check-circle me-2"></i>All Tests Passed!</h6>
                    <p class="mb-0">Your Paystack integration is properly configured and ready to accept payments.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
