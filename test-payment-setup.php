<?php
/**
 * Test Payment Setup
 * Quick diagnostic tool to check if payment system is working
 */

require_once 'includes/config.php';
require_once 'includes/auth.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo "Please login first: <a href='login.php'>Login</a>";
    exit;
}

$tests = [];
$allPassed = true;

// Test 1: Check database connection
try {
    $stmt = $pdo->query("SELECT 1");
    $tests[] = ['name' => 'Database Connection', 'status' => 'PASS', 'message' => 'Connected successfully'];
} catch (Exception $e) {
    $tests[] = ['name' => 'Database Connection', 'status' => 'FAIL', 'message' => $e->getMessage()];
    $allPassed = false;
}

// Test 2: Check if fee tables exist
$requiredTables = [
    'fee_categories', 'academic_sessions', 'terms', 'class_levels', 
    'fee_structure', 'student_fee_assignments', 'payment_methods', 
    'fee_payments', 'payment_items', 'payment_notifications'
];

foreach ($requiredTables as $table) {
    try {
        $stmt = $pdo->query("SHOW TABLES LIKE '$table'");
        if ($stmt->rowCount() > 0) {
            $tests[] = ['name' => "Table: $table", 'status' => 'PASS', 'message' => 'Table exists'];
        } else {
            $tests[] = ['name' => "Table: $table", 'status' => 'FAIL', 'message' => 'Table missing'];
            $allPassed = false;
        }
    } catch (Exception $e) {
        $tests[] = ['name' => "Table: $table", 'status' => 'FAIL', 'message' => $e->getMessage()];
        $allPassed = false;
    }
}

// Test 3: Check if Paystack config exists
try {
    if (file_exists('includes/paystack_config.php')) {
        require_once 'includes/paystack_config.php';
        if (defined('PAYSTACK_SECRET_KEY') && defined('PAYSTACK_PUBLIC_KEY')) {
            $tests[] = ['name' => 'Paystack Configuration', 'status' => 'PASS', 'message' => 'Keys configured'];
        } else {
            $tests[] = ['name' => 'Paystack Configuration', 'status' => 'FAIL', 'message' => 'Keys not defined'];
            $allPassed = false;
        }
    } else {
        $tests[] = ['name' => 'Paystack Configuration', 'status' => 'FAIL', 'message' => 'Config file missing'];
        $allPassed = false;
    }
} catch (Exception $e) {
    $tests[] = ['name' => 'Paystack Configuration', 'status' => 'FAIL', 'message' => $e->getMessage()];
    $allPassed = false;
}

// Test 4: Check if process_payment.php exists
if (file_exists('pages/student/process_payment.php')) {
    $tests[] = ['name' => 'Payment Processor', 'status' => 'PASS', 'message' => 'File exists'];
} else {
    $tests[] = ['name' => 'Payment Processor', 'status' => 'FAIL', 'message' => 'process_payment.php missing'];
    $allPassed = false;
}

// Test 5: Check if student has class assigned
try {
    $stmt = $pdo->prepare("SELECT class_level_id FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();
    
    if ($user && $user['class_level_id']) {
        $tests[] = ['name' => 'Student Class Assignment', 'status' => 'PASS', 'message' => 'Class assigned'];
    } else {
        $tests[] = ['name' => 'Student Class Assignment', 'status' => 'FAIL', 'message' => 'No class assigned'];
        $allPassed = false;
    }
} catch (Exception $e) {
    $tests[] = ['name' => 'Student Class Assignment', 'status' => 'FAIL', 'message' => $e->getMessage()];
    $allPassed = false;
}

// Test 6: Check if fee data exists
try {
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM fee_categories");
    $result = $stmt->fetch();
    
    if ($result['count'] > 0) {
        $tests[] = ['name' => 'Fee Categories Data', 'status' => 'PASS', 'message' => $result['count'] . ' categories found'];
    } else {
        $tests[] = ['name' => 'Fee Categories Data', 'status' => 'FAIL', 'message' => 'No fee categories'];
        $allPassed = false;
    }
} catch (Exception $e) {
    $tests[] = ['name' => 'Fee Categories Data', 'status' => 'FAIL', 'message' => $e->getMessage()];
    $allPassed = false;
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment System Test | Millennium Model School</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            padding: 2rem 0;
        }
        .test-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            padding: 2rem;
            max-width: 800px;
            margin: 0 auto;
        }
        .test-item {
            padding: 1rem;
            margin: 0.5rem 0;
            border-radius: 8px;
            border-left: 4px solid;
        }
        .test-pass {
            background: #d4edda;
            border-left-color: #28a745;
            color: #155724;
        }
        .test-fail {
            background: #f8d7da;
            border-left-color: #dc3545;
            color: #721c24;
        }
        .overall-status {
            padding: 1.5rem;
            border-radius: 10px;
            text-align: center;
            margin-bottom: 2rem;
            font-size: 1.2rem;
            font-weight: 600;
        }
        .status-pass {
            background: #d4edda;
            color: #155724;
        }
        .status-fail {
            background: #f8d7da;
            color: #721c24;
        }
    </style>
</head>
<body>
    <div class="test-container">
        <h1 class="text-center mb-4">
            <i class="fas fa-cog me-2"></i>Payment System Diagnostic
        </h1>
        
        <div class="overall-status <?php echo $allPassed ? 'status-pass' : 'status-fail'; ?>">
            <i class="fas fa-<?php echo $allPassed ? 'check-circle' : 'exclamation-triangle'; ?> me-2"></i>
            <?php echo $allPassed ? 'All Tests Passed - Payment System Ready!' : 'Some Tests Failed - Setup Required'; ?>
        </div>
        
        <div class="test-results">
            <?php foreach ($tests as $test): ?>
                <div class="test-item <?php echo $test['status'] === 'PASS' ? 'test-pass' : 'test-fail'; ?>">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <strong><?php echo htmlspecialchars($test['name']); ?></strong>
                            <div class="small"><?php echo htmlspecialchars($test['message']); ?></div>
                        </div>
                        <div>
                            <span class="badge bg-<?php echo $test['status'] === 'PASS' ? 'success' : 'danger'; ?>">
                                <?php echo $test['status']; ?>
                            </span>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        
        <?php if (!$allPassed): ?>
            <div class="alert alert-warning mt-4">
                <h5><i class="fas fa-tools me-2"></i>Setup Required</h5>
                <p>Some components are missing. Please run the setup scripts:</p>
                <div class="d-grid gap-2">
                    <a href="setup-fees-basic.php" class="btn btn-primary">
                        <i class="fas fa-database me-2"></i>Run Database Setup
                    </a>
                    <a href="admin/setup-fees.php" class="btn btn-secondary">
                        <i class="fas fa-money-bill-wave me-2"></i>Setup Fee Structures
                    </a>
                </div>
            </div>
        <?php else: ?>
            <div class="alert alert-success mt-4">
                <h5><i class="fas fa-check-circle me-2"></i>System Ready</h5>
                <p>All components are working correctly. You can now test payments!</p>
                <div class="d-grid gap-2">
                    <a href="pages/student/fees.php" class="btn btn-success">
                        <i class="fas fa-credit-card me-2"></i>Go to Payment Page
                    </a>
                    <a href="pages/student/dashboard.php" class="btn btn-outline-primary">
                        <i class="fas fa-home me-2"></i>Back to Dashboard
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
