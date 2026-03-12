<?php
/**
 * Basic Fee System Setup - No Transactions
 * Most reliable setup method
 */

require_once 'includes/config.php';

$success = '';
$error = '';
$results = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Step 1: Create fee_categories table
    try {
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS fee_categories (
                id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(100) NOT NULL,
                description TEXT,
                is_mandatory BOOLEAN DEFAULT TRUE,
                is_active BOOLEAN DEFAULT TRUE,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            )
        ");
        $results[] = ['step' => 'fee_categories table', 'status' => 'success'];
    } catch (Exception $e) {
        $results[] = ['step' => 'fee_categories table', 'status' => 'error', 'message' => $e->getMessage()];
    }
    
    // Step 2: Create academic_sessions table
    try {
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS academic_sessions (
                id INT AUTO_INCREMENT PRIMARY KEY,
                session_name VARCHAR(20) NOT NULL,
                start_date DATE NOT NULL,
                end_date DATE NOT NULL,
                is_current BOOLEAN DEFAULT FALSE,
                is_active BOOLEAN DEFAULT TRUE,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            )
        ");
        $results[] = ['step' => 'academic_sessions table', 'status' => 'success'];
    } catch (Exception $e) {
        $results[] = ['step' => 'academic_sessions table', 'status' => 'error', 'message' => $e->getMessage()];
    }
    
    // Step 3: Create terms table
    try {
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS terms (
                id INT AUTO_INCREMENT PRIMARY KEY,
                session_id INT NOT NULL,
                term_name ENUM('First Term', 'Second Term', 'Third Term') NOT NULL,
                start_date DATE NOT NULL,
                end_date DATE NOT NULL,
                is_current BOOLEAN DEFAULT FALSE,
                is_active BOOLEAN DEFAULT TRUE,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            )
        ");
        $results[] = ['step' => 'terms table', 'status' => 'success'];
    } catch (Exception $e) {
        $results[] = ['step' => 'terms table', 'status' => 'error', 'message' => $e->getMessage()];
    }
    
    // Step 4: Create class_levels table
    try {
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS class_levels (
                id INT AUTO_INCREMENT PRIMARY KEY,
                class_name VARCHAR(20) NOT NULL,
                class_order INT NOT NULL,
                is_active BOOLEAN DEFAULT TRUE,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )
        ");
        $results[] = ['step' => 'class_levels table', 'status' => 'success'];
    } catch (Exception $e) {
        $results[] = ['step' => 'class_levels table', 'status' => 'error', 'message' => $e->getMessage()];
    }
    
    // Step 5: Create fee_structure table
    try {
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS fee_structure (
                id INT AUTO_INCREMENT PRIMARY KEY,
                session_id INT NOT NULL,
                term_id INT NOT NULL,
                class_level_id INT NOT NULL,
                fee_category_id INT NOT NULL,
                amount DECIMAL(10,2) NOT NULL,
                due_date DATE,
                is_active BOOLEAN DEFAULT TRUE,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            )
        ");
        $results[] = ['step' => 'fee_structure table', 'status' => 'success'];
    } catch (Exception $e) {
        $results[] = ['step' => 'fee_structure table', 'status' => 'error', 'message' => $e->getMessage()];
    }
    
    // Step 6: Create student_fee_assignments table
    try {
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS student_fee_assignments (
                id INT AUTO_INCREMENT PRIMARY KEY,
                student_id INT NOT NULL,
                fee_structure_id INT NOT NULL,
                amount DECIMAL(10,2) NOT NULL,
                discount_amount DECIMAL(10,2) DEFAULT 0.00,
                discount_reason VARCHAR(255),
                due_date DATE,
                is_active BOOLEAN DEFAULT TRUE,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            )
        ");
        $results[] = ['step' => 'student_fee_assignments table', 'status' => 'success'];
    } catch (Exception $e) {
        $results[] = ['step' => 'student_fee_assignments table', 'status' => 'error', 'message' => $e->getMessage()];
    }
    
    // Step 7: Create payment_methods table
    try {
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS payment_methods (
                id INT AUTO_INCREMENT PRIMARY KEY,
                method_name VARCHAR(50) NOT NULL,
                display_name VARCHAR(100) NOT NULL,
                is_online BOOLEAN DEFAULT FALSE,
                is_active BOOLEAN DEFAULT TRUE,
                config JSON,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )
        ");
        $results[] = ['step' => 'payment_methods table', 'status' => 'success'];
    } catch (Exception $e) {
        $results[] = ['step' => 'payment_methods table', 'status' => 'error', 'message' => $e->getMessage()];
    }
    
    // Step 8: Create fee_payments table
    try {
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS fee_payments (
                id INT AUTO_INCREMENT PRIMARY KEY,
                student_id INT NOT NULL,
                session_id INT NOT NULL,
                term_id INT NOT NULL,
                payment_reference VARCHAR(100) NOT NULL,
                payment_method_id INT NOT NULL,
                total_amount DECIMAL(10,2) NOT NULL,
                amount_paid DECIMAL(10,2) NOT NULL,
                payment_status ENUM('pending', 'processing', 'completed', 'failed', 'cancelled', 'refunded') DEFAULT 'pending',
                payment_date DATETIME,
                paystack_reference VARCHAR(100),
                paystack_access_code VARCHAR(100),
                gateway_response JSON,
                receipt_number VARCHAR(50),
                notes TEXT,
                processed_by INT,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            )
        ");
        $results[] = ['step' => 'fee_payments table', 'status' => 'success'];
    } catch (Exception $e) {
        $results[] = ['step' => 'fee_payments table', 'status' => 'error', 'message' => $e->getMessage()];
    }
    
    // Step 9: Create payment_items table
    try {
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS payment_items (
                id INT AUTO_INCREMENT PRIMARY KEY,
                payment_id INT NOT NULL,
                fee_category_id INT NOT NULL,
                amount DECIMAL(10,2) NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )
        ");
        $results[] = ['step' => 'payment_items table', 'status' => 'success'];
    } catch (Exception $e) {
        $results[] = ['step' => 'payment_items table', 'status' => 'error', 'message' => $e->getMessage()];
    }
    
    // Step 10: Create payment_notifications table
    try {
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS payment_notifications (
                id INT AUTO_INCREMENT PRIMARY KEY,
                student_id INT NOT NULL,
                payment_id INT,
                notification_type ENUM('payment_due', 'payment_reminder', 'payment_success', 'payment_failed') NOT NULL,
                title VARCHAR(200) NOT NULL,
                message TEXT NOT NULL,
                is_read BOOLEAN DEFAULT FALSE,
                sent_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )
        ");
        $results[] = ['step' => 'payment_notifications table', 'status' => 'success'];
    } catch (Exception $e) {
        $results[] = ['step' => 'payment_notifications table', 'status' => 'error', 'message' => $e->getMessage()];
    }
    
    // Step 11: Add columns to users table
    $userColumns = [
        'class_level_id' => 'INT NULL',
        'admission_number' => 'VARCHAR(50) NULL',
        'guardian_name' => 'VARCHAR(100) NULL',
        'guardian_phone' => 'VARCHAR(20) NULL',
        'guardian_email' => 'VARCHAR(100) NULL'
    ];
    
    foreach ($userColumns as $column => $definition) {
        try {
            $pdo->exec("ALTER TABLE users ADD COLUMN {$column} {$definition}");
            $results[] = ['step' => "users.{$column} column", 'status' => 'success'];
        } catch (Exception $e) {
            if (strpos($e->getMessage(), 'Duplicate column') !== false) {
                $results[] = ['step' => "users.{$column} column", 'status' => 'exists'];
            } else {
                $results[] = ['step' => "users.{$column} column", 'status' => 'error', 'message' => $e->getMessage()];
            }
        }
    }
    
    // Step 12: Insert default data
    $dataInserts = [
        'fee_categories' => "
            INSERT IGNORE INTO fee_categories (name, description, is_mandatory) VALUES
            ('School Fees', 'Tuition and basic school fees', TRUE),
            ('Development Levy', 'School development and infrastructure', TRUE),
            ('Examination Fees', 'Internal and external examination fees', TRUE),
            ('Library Fees', 'Library usage and maintenance', TRUE),
            ('Sports Fees', 'Sports activities and equipment', FALSE),
            ('ICT Fees', 'Computer lab and technology fees', TRUE),
            ('Laboratory Fees', 'Science laboratory usage', TRUE),
            ('Hostel Fees', 'Boarding accommodation (if applicable)', FALSE),
            ('Transport Fees', 'School bus transportation', FALSE),
            ('Uniform Fees', 'School uniform and accessories', FALSE),
            ('Textbook Fees', 'Required textbooks and materials', TRUE),
            ('Extra-curricular Fees', 'Clubs and societies', FALSE)
        ",
        'class_levels' => "
            INSERT IGNORE INTO class_levels (class_name, class_order) VALUES
            ('JSS1', 1), ('JSS2', 2), ('JSS3', 3), ('SS1', 4), ('SS2', 5), ('SS3', 6)
        ",
        'academic_sessions' => "
            INSERT IGNORE INTO academic_sessions (session_name, start_date, end_date, is_current) VALUES
            ('2024/2025', '2024-09-01', '2025-07-31', TRUE)
        ",
        'terms' => "
            INSERT IGNORE INTO terms (session_id, term_name, start_date, end_date, is_current) VALUES
            (1, 'First Term', '2024-09-01', '2024-12-20', TRUE),
            (1, 'Second Term', '2025-01-08', '2025-04-11', FALSE),
            (1, 'Third Term', '2025-04-28', '2025-07-31', FALSE)
        ",
        'payment_methods' => "
            INSERT IGNORE INTO payment_methods (method_name, display_name, is_online, is_active) VALUES
            ('paystack', 'Paystack (Card/Bank Transfer)', TRUE, TRUE),
            ('bank_transfer', 'Direct Bank Transfer', FALSE, TRUE),
            ('cash', 'Cash Payment', FALSE, TRUE),
            ('cheque', 'Cheque Payment', FALSE, TRUE)
        "
    ];
    
    foreach ($dataInserts as $table => $sql) {
        try {
            $pdo->exec($sql);
            $results[] = ['step' => "{$table} data", 'status' => 'success'];
        } catch (Exception $e) {
            $results[] = ['step' => "{$table} data", 'status' => 'error', 'message' => $e->getMessage()];
        }
    }
    
    // Check results
    $successCount = count(array_filter($results, function($r) { return $r['status'] === 'success' || $r['status'] === 'exists'; }));
    $totalCount = count($results);
    
    if ($successCount === $totalCount) {
        $success = "Setup completed successfully! All {$totalCount} steps completed.";
    } else {
        $errorCount = $totalCount - $successCount;
        $success = "Setup mostly completed. {$successCount}/{$totalCount} steps successful, {$errorCount} had issues.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Basic Fee Setup | Millennium Model School</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 1rem 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .setup-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            padding: 2rem;
            width: 100%;
            max-width: 800px;
            margin: 0 auto;
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 0.75rem 2rem;
            border-radius: 25px;
            font-weight: 600;
        }
        .result-item {
            padding: 0.5rem;
            margin: 0.25rem 0;
            border-radius: 5px;
            font-size: 0.9rem;
        }
        .result-success { background: #d4edda; color: #155724; }
        .result-exists { background: #fff3cd; color: #856404; }
        .result-error { background: #f8d7da; color: #721c24; }
    </style>
</head>
<body>
    <div class="setup-card">
        <div class="text-center mb-4">
            <h2><i class="fas fa-database me-2"></i>Basic Fee System Setup</h2>
            <p class="text-muted">Simple, reliable setup without transactions</p>
        </div>

        <?php if ($success): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle me-2"></i><?php echo htmlspecialchars($success); ?>
                
                <hr>
                <h6>Setup Results:</h6>
                <div class="row">
                    <?php foreach ($results as $result): ?>
                        <div class="col-md-6">
                            <div class="result-item result-<?php echo $result['status']; ?>">
                                <i class="fas fa-<?php echo $result['status'] === 'success' ? 'check' : ($result['status'] === 'exists' ? 'info' : 'times'); ?> me-2"></i>
                                <?php echo htmlspecialchars($result['step']); ?>
                                <?php if (isset($result['message'])): ?>
                                    <br><small><?php echo htmlspecialchars($result['message']); ?></small>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <hr>
                <div class="d-grid gap-2">
                    <a href="admin/setup-fees.php" class="btn btn-success">
                        <i class="fas fa-money-bill-wave me-2"></i>Setup Fee Structures
                    </a>
                    <a href="admin/fees-management.php" class="btn btn-outline-primary">
                        <i class="fas fa-eye me-2"></i>View Fees Management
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
                <h6><i class="fas fa-info-circle me-2"></i>About This Setup</h6>
                <p>This is the most reliable setup method that:</p>
                <ul class="mb-0">
                    <li>Creates tables one by one without transactions</li>
                    <li>Shows detailed results for each step</li>
                    <li>Continues even if some steps fail</li>
                    <li>Safe to run multiple times</li>
                </ul>
            </div>

            <form method="POST" action="">
                <div class="d-grid">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-play me-2"></i>Run Basic Setup
                    </button>
                </div>
            </form>
        <?php endif; ?>

        <hr>
        <div class="text-center">
            <a href="setup-fees-simple.php" class="btn btn-outline-secondary btn-sm">
                <i class="fas fa-rocket me-2"></i>Simple Setup
            </a>
            <a href="cleanup-indexes.php" class="btn btn-outline-warning btn-sm">
                <i class="fas fa-broom me-2"></i>Cleanup
            </a>
            <a href="admin/dashboard.php" class="btn btn-outline-secondary btn-sm">
                <i class="fas fa-home me-2"></i>Dashboard
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
