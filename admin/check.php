<?php
/**
 * Admin System Diagnostic Script
 * Use this to check if the admin system is properly configured
 */

require_once '../includes/config.php';

$checks = [];
$allPassed = true;

// Check 1: Database connection
try {
    $pdo->query("SELECT 1");
    $checks['database'] = ['status' => 'pass', 'message' => 'Database connection successful'];
} catch (PDOException $e) {
    $checks['database'] = ['status' => 'fail', 'message' => 'Database connection failed: ' . $e->getMessage()];
    $allPassed = false;
}

// Check 2: Users table has admin role
try {
    $stmt = $pdo->query("SHOW COLUMNS FROM users LIKE 'role'");
    $roleColumn = $stmt->fetch();
    if ($roleColumn && strpos($roleColumn['Type'], 'admin') !== false) {
        $checks['role_enum'] = ['status' => 'pass', 'message' => 'Users table supports admin role'];
    } else {
        $checks['role_enum'] = ['status' => 'fail', 'message' => 'Users table does not support admin role'];
        $allPassed = false;
    }
} catch (PDOException $e) {
    $checks['role_enum'] = ['status' => 'fail', 'message' => 'Could not check role column: ' . $e->getMessage()];
    $allPassed = false;
}

// Check 3: Admin user exists
try {
    $stmt = $pdo->prepare("SELECT id, username, email, first_name, last_name FROM users WHERE role = 'admin'");
    $stmt->execute();
    $admins = $stmt->fetchAll();
    
    if (count($admins) > 0) {
        $adminList = array_map(function($admin) {
            return $admin['username'] . ' (' . $admin['email'] . ')';
        }, $admins);
        $checks['admin_users'] = ['status' => 'pass', 'message' => 'Admin users found: ' . implode(', ', $adminList)];
    } else {
        $checks['admin_users'] = ['status' => 'fail', 'message' => 'No admin users found'];
        $allPassed = false;
    }
} catch (PDOException $e) {
    $checks['admin_users'] = ['status' => 'fail', 'message' => 'Could not check admin users: ' . $e->getMessage()];
    $allPassed = false;
}

// Check 4: Admin tables exist
$adminTables = ['admin_settings', 'admin_activity_log', 'announcements'];
foreach ($adminTables as $table) {
    try {
        $stmt = $pdo->query("SHOW TABLES LIKE '$table'");
        if ($stmt->fetch()) {
            $checks["table_$table"] = ['status' => 'pass', 'message' => "Table $table exists"];
        } else {
            $checks["table_$table"] = ['status' => 'warning', 'message' => "Table $table does not exist (will be created when needed)"];
        }
    } catch (PDOException $e) {
        $checks["table_$table"] = ['status' => 'fail', 'message' => "Could not check table $table: " . $e->getMessage()];
    }
}

// Check 5: Session functionality
session_start();
if (session_status() === PHP_SESSION_ACTIVE) {
    $checks['sessions'] = ['status' => 'pass', 'message' => 'PHP sessions are working'];
} else {
    $checks['sessions'] = ['status' => 'fail', 'message' => 'PHP sessions are not working'];
    $allPassed = false;
}

// Check 6: File permissions
$writableFiles = ['../includes/config.php'];
foreach ($writableFiles as $file) {
    if (is_readable($file)) {
        $checks["file_" . basename($file)] = ['status' => 'pass', 'message' => basename($file) . ' is readable'];
    } else {
        $checks["file_" . basename($file)] = ['status' => 'fail', 'message' => basename($file) . ' is not readable'];
        $allPassed = false;
    }
}

// Check 7: Test admin authentication
if (isset($_POST['test_login'])) {
    $testUsername = $_POST['test_username'];
    $testPassword = $_POST['test_password'];
    
    try {
        $stmt = $pdo->prepare("SELECT id, username, password, role FROM users WHERE (username = ? OR email = ?) AND role = 'admin'");
        $stmt->execute([$testUsername, $testUsername]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($testPassword, $user['password'])) {
            $checks['test_auth'] = ['status' => 'pass', 'message' => 'Test authentication successful for user: ' . $user['username']];
        } else {
            $checks['test_auth'] = ['status' => 'fail', 'message' => 'Test authentication failed - invalid credentials'];
        }
    } catch (PDOException $e) {
        $checks['test_auth'] = ['status' => 'fail', 'message' => 'Test authentication error: ' . $e->getMessage()];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin System Diagnostics</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; padding: 2rem 0; }
        .diagnostic-card { background: white; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .check-item { padding: 1rem; border-bottom: 1px solid #eee; }
        .check-item:last-child { border-bottom: none; }
        .status-pass { color: #198754; }
        .status-fail { color: #dc3545; }
        .status-warning { color: #ffc107; }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="diagnostic-card">
                    <div class="card-header bg-primary text-white">
                        <h3 class="mb-0">
                            <i class="fas fa-stethoscope me-2"></i>
                            Admin System Diagnostics
                        </h3>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-<?php echo $allPassed ? 'success' : 'warning'; ?>">
                            <i class="fas fa-<?php echo $allPassed ? 'check-circle' : 'exclamation-triangle'; ?> me-2"></i>
                            <?php if ($allPassed): ?>
                                All critical checks passed! Your admin system should be working correctly.
                            <?php else: ?>
                                Some issues were found. Please review the details below.
                            <?php endif; ?>
                        </div>

                        <h5>System Checks:</h5>
                        <?php foreach ($checks as $checkName => $check): ?>
                            <div class="check-item">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <i class="fas fa-<?php echo $check['status'] === 'pass' ? 'check-circle status-pass' : ($check['status'] === 'fail' ? 'times-circle status-fail' : 'exclamation-triangle status-warning'); ?> me-2"></i>
                                        <strong><?php echo ucwords(str_replace('_', ' ', $checkName)); ?></strong>
                                    </div>
                                    <span class="badge bg-<?php echo $check['status'] === 'pass' ? 'success' : ($check['status'] === 'fail' ? 'danger' : 'warning'); ?>">
                                        <?php echo strtoupper($check['status']); ?>
                                    </span>
                                </div>
                                <div class="mt-2 text-muted">
                                    <?php echo htmlspecialchars($check['message']); ?>
                                </div>
                            </div>
                        <?php endforeach; ?>

                        <hr>
                        <h5>Test Admin Login:</h5>
                        <form method="POST" action="">
                            <div class="row">
                                <div class="col-md-4">
                                    <input type="text" class="form-control" name="test_username" placeholder="Username or Email" required>
                                </div>
                                <div class="col-md-4">
                                    <input type="password" class="form-control" name="test_password" placeholder="Password" required>
                                </div>
                                <div class="col-md-4">
                                    <button type="submit" name="test_login" class="btn btn-primary">
                                        <i class="fas fa-key me-1"></i>Test Login
                                    </button>
                                </div>
                            </div>
                        </form>

                        <hr>
                        <div class="d-flex gap-2">
                            <a href="setup.php" class="btn btn-warning">
                                <i class="fas fa-cog me-1"></i>Run Setup
                            </a>
                            <a href="login.php" class="btn btn-success">
                                <i class="fas fa-sign-in-alt me-1"></i>Go to Login
                            </a>
                            <a href="../index.php" class="btn btn-outline-secondary">
                                <i class="fas fa-home me-1"></i>Back to Website
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
