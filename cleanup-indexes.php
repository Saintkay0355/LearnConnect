<?php
/**
 * Cleanup Script for Duplicate Indexes
 * Run this if you get duplicate key errors during setup
 */

require_once 'includes/config.php';

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $indexesToCheck = [
            'idx_fee_structure_class_term' => 'fee_structure',
            'idx_student_assignments' => 'student_fee_assignments',
            'idx_payments_student_status' => 'fee_payments',
            'idx_payments_reference' => 'fee_payments',
            'idx_payments_paystack_ref' => 'fee_payments'
        ];
        
        $droppedCount = 0;
        $notFoundCount = 0;
        
        foreach ($indexesToCheck as $indexName => $tableName) {
            try {
                // Check if index exists
                $stmt = $pdo->prepare("SHOW INDEX FROM `{$tableName}` WHERE Key_name = ?");
                $stmt->execute([$indexName]);
                
                if ($stmt->fetch()) {
                    // Index exists, drop it
                    $pdo->exec("DROP INDEX `{$indexName}` ON `{$tableName}`");
                    $droppedCount++;
                } else {
                    $notFoundCount++;
                }
            } catch (PDOException $e) {
                // Table might not exist yet, which is fine
                if (strpos($e->getMessage(), "doesn't exist") === false) {
                    throw $e;
                }
                $notFoundCount++;
            }
        }
        
        $success = "Cleanup completed! Dropped {$droppedCount} indexes, {$notFoundCount} were not found (which is normal).";
        
    } catch (Exception $e) {
        $error = 'Cleanup failed: ' . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Index Cleanup | Millennium Model School</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .cleanup-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            padding: 2rem;
            width: 100%;
            max-width: 600px;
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
    <div class="cleanup-card">
        <div class="text-center mb-4">
            <h2><i class="fas fa-broom me-2"></i>Index Cleanup</h2>
            <p class="text-muted">Remove duplicate indexes that might cause setup errors</p>
        </div>

        <?php if ($success): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle me-2"></i><?php echo htmlspecialchars($success); ?>
                <hr>
                <div class="d-grid gap-2">
                    <a href="setup-database.php" class="btn btn-success">
                        <i class="fas fa-database me-2"></i>Now Run Database Setup
                    </a>
                    <a href="admin/dashboard.php" class="btn btn-outline-primary">
                        <i class="fas fa-home me-2"></i>Go to Admin Dashboard
                    </a>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle me-2"></i><?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <?php if (!$success): ?>
            <div class="alert alert-info">
                <h6><i class="fas fa-info-circle me-2"></i>About This Cleanup</h6>
                <p>This script will remove any existing indexes that might cause "Duplicate key name" errors during database setup.</p>
                <p class="mb-0"><strong>Safe to run:</strong> This only removes indexes, not data or tables.</p>
            </div>

            <div class="mb-4">
                <h5>Indexes to be cleaned:</h5>
                <ul class="list-group">
                    <li class="list-group-item">idx_fee_structure_class_term</li>
                    <li class="list-group-item">idx_student_assignments</li>
                    <li class="list-group-item">idx_payments_student_status</li>
                    <li class="list-group-item">idx_payments_reference</li>
                    <li class="list-group-item">idx_payments_paystack_ref</li>
                </ul>
            </div>

            <form method="POST" action="">
                <div class="d-grid">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-broom me-2"></i>Clean Up Indexes
                    </button>
                </div>
            </form>
        <?php endif; ?>

        <hr>
        <div class="text-center">
            <a href="setup-database.php" class="btn btn-outline-secondary">
                <i class="fas fa-database me-2"></i>Database Setup
            </a>
            <a href="index.php" class="btn btn-outline-secondary">
                <i class="fas fa-home me-2"></i>Homepage
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
