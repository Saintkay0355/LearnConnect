<?php
/**
 * Database Setup Script
 * Run this to set up the fee system database
 */

require_once 'includes/config.php';

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Read the SQL file
        $sqlFile = 'database/fees_schema.sql';
        if (!file_exists($sqlFile)) {
            throw new Exception('SQL file not found: ' . $sqlFile);
        }
        
        $sql = file_get_contents($sqlFile);
        
        // Split SQL into individual statements
        $statements = array_filter(array_map('trim', explode(';', $sql)));
        
        $pdo->beginTransaction();
        
        $executedCount = 0;
        $skippedCount = 0;
        
        foreach ($statements as $statement) {
            if (!empty($statement) && !preg_match('/^--/', $statement)) {
                try {
                    // Special handling for CREATE INDEX statements
                    if (preg_match('/CREATE INDEX IF NOT EXISTS (\w+)/', $statement, $matches)) {
                        $indexName = $matches[1];
                        $tableName = '';

                        // Extract table name from the statement
                        if (preg_match('/ON (\w+)\s*\(/', $statement, $tableMatches)) {
                            $tableName = $tableMatches[1];
                        }

                        // Check if index exists
                        $checkStmt = $pdo->prepare("SHOW INDEX FROM `{$tableName}` WHERE Key_name = ?");
                        $checkStmt->execute([$indexName]);

                        if (!$checkStmt->fetch()) {
                            // Index doesn't exist, create it
                            $createStatement = str_replace('CREATE INDEX IF NOT EXISTS', 'CREATE INDEX', $statement);
                            $pdo->exec($createStatement);
                            $executedCount++;
                        } else {
                            $skippedCount++;
                        }
                    } else {
                        // Regular statement
                        $pdo->exec($statement);
                        $executedCount++;
                    }
                } catch (PDOException $e) {
                    // Some statements might fail if they already exist, which is okay
                    if (strpos($e->getMessage(), 'already exists') === false &&
                        strpos($e->getMessage(), 'Duplicate entry') === false &&
                        strpos($e->getMessage(), 'Duplicate key') === false &&
                        strpos($e->getMessage(), 'Duplicate column') === false) {
                        throw $e;
                    }
                    $skippedCount++;
                }
            }
        }
        
        $pdo->commit();
        $success = "Database setup completed successfully! Executed {$executedCount} statements, skipped {$skippedCount} existing items.";
        
    } catch (Exception $e) {
        $pdo->rollBack();
        $error = 'Setup failed: ' . $e->getMessage();
    }
}

// Check current database status
$tables = [];
try {
    $stmt = $pdo->query("SHOW TABLES");
    while ($row = $stmt->fetch(PDO::FETCH_NUM)) {
        $tables[] = $row[0];
    }
} catch (PDOException $e) {
    $error = 'Could not check database: ' . $e->getMessage();
}

$feesTables = [
    'fee_categories',
    'academic_sessions',
    'terms',
    'class_levels',
    'fee_structure',
    'student_fee_assignments',
    'payment_methods',
    'fee_payments',
    'payment_items',
    'payment_notifications'
];

$existingFeesTables = array_intersect($tables, $feesTables);
$missingFeesTables = array_diff($feesTables, $tables);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Setup | Millennium Model School</title>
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
        .setup-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            padding: 2rem;
            width: 100%;
            max-width: 700px;
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 0.75rem 2rem;
            border-radius: 25px;
            font-weight: 600;
        }
        .table-status {
            font-size: 0.9rem;
        }
        .status-exists {
            color: #198754;
        }
        .status-missing {
            color: #dc3545;
        }
    </style>
</head>
<body>
    <div class="setup-card">
        <div class="text-center mb-4">
            <h2><i class="fas fa-database me-2"></i>Database Setup</h2>
            <p class="text-muted">Set up the school fees management system database</p>
        </div>

        <?php if ($success): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle me-2"></i><?php echo htmlspecialchars($success); ?>
                <hr>
                <div class="d-grid gap-2">
                    <a href="admin/setup-fees.php" class="btn btn-success">
                        <i class="fas fa-money-bill-wave me-2"></i>Setup Fee System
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

        <div class="mb-4">
            <h5>Current Database Status:</h5>
            <div class="table-responsive">
                <table class="table table-sm table-status">
                    <thead>
                        <tr>
                            <th>Table Name</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($feesTables as $table): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($table); ?></td>
                                <td>
                                    <?php if (in_array($table, $existingFeesTables)): ?>
                                        <span class="status-exists">
                                            <i class="fas fa-check-circle me-1"></i>Exists
                                        </span>
                                    <?php else: ?>
                                        <span class="status-missing">
                                            <i class="fas fa-times-circle me-1"></i>Missing
                                        </span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <?php if (!empty($missingFeesTables)): ?>
            <div class="alert alert-warning">
                <h6><i class="fas fa-exclamation-triangle me-2"></i>Missing Tables</h6>
                <p>The following tables need to be created:</p>
                <ul class="mb-0">
                    <?php foreach ($missingFeesTables as $table): ?>
                        <li><?php echo htmlspecialchars($table); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <form method="POST" action="">
                <div class="d-grid">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-play me-2"></i>Run Database Setup
                    </button>
                </div>
            </form>
        <?php else: ?>
            <div class="alert alert-success">
                <h6><i class="fas fa-check-circle me-2"></i>Database Ready</h6>
                <p class="mb-0">All required tables exist. You can now set up the fee system.</p>
            </div>

            <div class="d-grid gap-2">
                <a href="admin/setup-fees.php" class="btn btn-primary">
                    <i class="fas fa-money-bill-wave me-2"></i>Setup Fee System
                </a>
                <a href="admin/fees-management.php" class="btn btn-outline-primary">
                    <i class="fas fa-eye me-2"></i>View Fees Management
                </a>
            </div>
        <?php endif; ?>

        <hr>
        <div class="text-center">
            <a href="index.php" class="btn btn-outline-secondary">
                <i class="fas fa-home me-2"></i>Back to Homepage
            </a>
            <a href="admin/dashboard.php" class="btn btn-outline-secondary">
                <i class="fas fa-shield-alt me-2"></i>Admin Dashboard
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
