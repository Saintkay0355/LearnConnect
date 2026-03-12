<?php
/**
 * Simple Fee System Setup
 * Avoids index conflicts by creating tables and data step by step
 */

require_once 'includes/config.php';

$success = '';
$error = '';
$steps = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $transactionStarted = false;
    try {
        $pdo->beginTransaction();
        $transactionStarted = true;
        
        // Step 1: Create fee_categories table
        $steps[] = "Creating fee_categories table...";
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
        
        // Step 2: Create academic_sessions table
        $steps[] = "Creating academic_sessions table...";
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
        
        // Step 3: Create terms table
        $steps[] = "Creating terms table...";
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
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                UNIQUE KEY unique_session_term (session_id, term_name)
            )
        ");
        
        // Step 4: Create class_levels table
        $steps[] = "Creating class_levels table...";
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS class_levels (
                id INT AUTO_INCREMENT PRIMARY KEY,
                class_name VARCHAR(20) NOT NULL,
                class_order INT NOT NULL,
                is_active BOOLEAN DEFAULT TRUE,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                UNIQUE KEY unique_class_name (class_name)
            )
        ");
        
        // Step 5: Create fee_structure table
        $steps[] = "Creating fee_structure table...";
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
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                UNIQUE KEY unique_fee_structure (session_id, term_id, class_level_id, fee_category_id)
            )
        ");
        
        // Step 6: Create student_fee_assignments table
        $steps[] = "Creating student_fee_assignments table...";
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
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                UNIQUE KEY unique_student_fee (student_id, fee_structure_id)
            )
        ");
        
        // Step 7: Create payment_methods table
        $steps[] = "Creating payment_methods table...";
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
        
        // Step 8: Create fee_payments table
        $steps[] = "Creating fee_payments table...";
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS fee_payments (
                id INT AUTO_INCREMENT PRIMARY KEY,
                student_id INT NOT NULL,
                session_id INT NOT NULL,
                term_id INT NOT NULL,
                payment_reference VARCHAR(100) UNIQUE NOT NULL,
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
        
        // Step 9: Create payment_items table
        $steps[] = "Creating payment_items table...";
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS payment_items (
                id INT AUTO_INCREMENT PRIMARY KEY,
                payment_id INT NOT NULL,
                fee_category_id INT NOT NULL,
                amount DECIMAL(10,2) NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )
        ");
        
        // Step 10: Create payment_notifications table
        $steps[] = "Creating payment_notifications table...";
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
        
        // Step 11: Add columns to users table
        $steps[] = "Adding columns to users table...";
        try {
            $pdo->exec("ALTER TABLE users ADD COLUMN class_level_id INT NULL");
        } catch (PDOException $e) {
            if (strpos($e->getMessage(), 'Duplicate column') === false) {
                throw $e;
            }
        }
        
        try {
            $pdo->exec("ALTER TABLE users ADD COLUMN admission_number VARCHAR(50) NULL");
        } catch (PDOException $e) {
            if (strpos($e->getMessage(), 'Duplicate column') === false) {
                throw $e;
            }
        }
        
        try {
            $pdo->exec("ALTER TABLE users ADD COLUMN guardian_name VARCHAR(100) NULL");
        } catch (PDOException $e) {
            if (strpos($e->getMessage(), 'Duplicate column') === false) {
                throw $e;
            }
        }
        
        try {
            $pdo->exec("ALTER TABLE users ADD COLUMN guardian_phone VARCHAR(20) NULL");
        } catch (PDOException $e) {
            if (strpos($e->getMessage(), 'Duplicate column') === false) {
                throw $e;
            }
        }
        
        try {
            $pdo->exec("ALTER TABLE users ADD COLUMN guardian_email VARCHAR(100) NULL");
        } catch (PDOException $e) {
            if (strpos($e->getMessage(), 'Duplicate column') === false) {
                throw $e;
            }
        }
        
        // Step 12: Insert default data
        $steps[] = "Inserting default fee categories...";
        $pdo->exec("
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
        ");
        
        $steps[] = "Inserting class levels...";
        $pdo->exec("
            INSERT IGNORE INTO class_levels (class_name, class_order) VALUES
            ('JSS1', 1),
            ('JSS2', 2),
            ('JSS3', 3),
            ('SS1', 4),
            ('SS2', 5),
            ('SS3', 6)
        ");
        
        $steps[] = "Inserting academic session...";
        $pdo->exec("
            INSERT IGNORE INTO academic_sessions (session_name, start_date, end_date, is_current) VALUES
            ('2024/2025', '2024-09-01', '2025-07-31', TRUE)
        ");
        
        $steps[] = "Inserting terms...";
        $pdo->exec("
            INSERT IGNORE INTO terms (session_id, term_name, start_date, end_date, is_current) VALUES
            (1, 'First Term', '2024-09-01', '2024-12-20', TRUE),
            (1, 'Second Term', '2025-01-08', '2025-04-11', FALSE),
            (1, 'Third Term', '2025-04-28', '2025-07-31', FALSE)
        ");
        
        $steps[] = "Inserting payment methods...";
        $pdo->exec("
            INSERT IGNORE INTO payment_methods (method_name, display_name, is_online, is_active) VALUES
            ('paystack', 'Paystack (Card/Bank Transfer)', TRUE, TRUE),
            ('bank_transfer', 'Direct Bank Transfer', FALSE, TRUE),
            ('cash', 'Cash Payment', FALSE, TRUE),
            ('cheque', 'Cheque Payment', FALSE, TRUE)
        ");
        
        $pdo->commit();
        $transactionStarted = false;
        $success = 'Fee system database setup completed successfully! All tables and default data have been created.';

    } catch (Exception $e) {
        if ($transactionStarted && $pdo->inTransaction()) {
            $pdo->rollBack();
        }
        $error = 'Setup failed: ' . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple Fee Setup | Millennium Model School</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 2rem 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .setup-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            padding: 2rem;
            width: 100%;
            max-width: 700px;
            margin: 0 auto;
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 0.75rem 2rem;
            border-radius: 25px;
            font-weight: 600;
        }
        .step-item {
            padding: 0.5rem 0;
            border-bottom: 1px solid #f1f3f4;
        }
        .step-item:last-child {
            border-bottom: none;
        }
    </style>
</head>
<body>
    <div class="setup-card">
        <div class="text-center mb-4">
            <h2><i class="fas fa-rocket me-2"></i>Simple Fee System Setup</h2>
            <p class="text-muted">Conflict-free database setup for the school fees system</p>
        </div>

        <?php if ($success): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle me-2"></i><?php echo htmlspecialchars($success); ?>
                
                <?php if (!empty($steps)): ?>
                    <hr>
                    <h6>Setup Steps Completed:</h6>
                    <div class="small">
                        <?php foreach ($steps as $step): ?>
                            <div class="step-item">
                                <i class="fas fa-check text-success me-2"></i><?php echo htmlspecialchars($step); ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                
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
                
                <?php if (!empty($steps)): ?>
                    <hr>
                    <h6>Steps Completed Before Error:</h6>
                    <div class="small">
                        <?php foreach ($steps as $step): ?>
                            <div class="step-item">
                                <i class="fas fa-check text-success me-2"></i><?php echo htmlspecialchars($step); ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <?php if (!$success): ?>
            <div class="alert alert-info">
                <h6><i class="fas fa-info-circle me-2"></i>About This Setup</h6>
                <p>This simplified setup avoids index conflicts by creating tables step by step without complex indexes.</p>
                <p class="mb-0"><strong>Safe to run multiple times:</strong> Uses IF NOT EXISTS and IGNORE statements.</p>
            </div>

            <form method="POST" action="">
                <div class="d-grid">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-play me-2"></i>Run Simple Setup
                    </button>
                </div>
            </form>
        <?php endif; ?>

        <hr>
        <div class="text-center">
            <a href="cleanup-indexes.php" class="btn btn-outline-warning btn-sm">
                <i class="fas fa-broom me-2"></i>Cleanup Indexes
            </a>
            <a href="setup-database.php" class="btn btn-outline-secondary btn-sm">
                <i class="fas fa-database me-2"></i>Full Setup
            </a>
            <a href="admin/dashboard.php" class="btn btn-outline-secondary btn-sm">
                <i class="fas fa-home me-2"></i>Admin Dashboard
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
