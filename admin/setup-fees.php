<?php
session_start();
require_once '../includes/config.php';
require_once '../includes/admin_auth.php';
require_once '../includes/fees_functions.php';

// Require admin access
requireAdmin();

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'setup_fees') {
        try {
            $pdo->beginTransaction();
            
            // Run the fees schema SQL
            $sqlFile = '../database/fees_schema.sql';
            if (file_exists($sqlFile)) {
                $sql = file_get_contents($sqlFile);
                
                // Split SQL into individual statements
                $statements = array_filter(array_map('trim', explode(';', $sql)));
                
                foreach ($statements as $statement) {
                    if (!empty($statement) && !preg_match('/^--/', $statement)) {
                        try {
                            $pdo->exec($statement);
                        } catch (PDOException $e) {
                            // Some statements might fail if they already exist, which is okay
                            if (strpos($e->getMessage(), 'already exists') === false && 
                                strpos($e->getMessage(), 'Duplicate entry') === false) {
                                throw $e;
                            }
                        }
                    }
                }
            }
            
            // Set up sample fee structure for current session
            $currentSession = getCurrentSessionAndTerm();
            if ($currentSession) {
                $sessionId = $currentSession['session_id'];
                $termId = $currentSession['term_id'];
                
                // Sample fee amounts for different classes
                $feeStructures = [
                    'JSS1' => [
                        'School Fees' => 45000,
                        'Development Levy' => 5000,
                        'Examination Fees' => 3000,
                        'Library Fees' => 2000,
                        'ICT Fees' => 4000,
                        'Laboratory Fees' => 3500,
                        'Textbook Fees' => 8000
                    ],
                    'JSS2' => [
                        'School Fees' => 47000,
                        'Development Levy' => 5000,
                        'Examination Fees' => 3000,
                        'Library Fees' => 2000,
                        'ICT Fees' => 4000,
                        'Laboratory Fees' => 3500,
                        'Textbook Fees' => 8000
                    ],
                    'JSS3' => [
                        'School Fees' => 50000,
                        'Development Levy' => 5000,
                        'Examination Fees' => 4000,
                        'Library Fees' => 2000,
                        'ICT Fees' => 4000,
                        'Laboratory Fees' => 4000,
                        'Textbook Fees' => 8000
                    ],
                    'SS1' => [
                        'School Fees' => 55000,
                        'Development Levy' => 6000,
                        'Examination Fees' => 5000,
                        'Library Fees' => 2500,
                        'ICT Fees' => 5000,
                        'Laboratory Fees' => 5000,
                        'Textbook Fees' => 10000
                    ],
                    'SS2' => [
                        'School Fees' => 58000,
                        'Development Levy' => 6000,
                        'Examination Fees' => 5000,
                        'Library Fees' => 2500,
                        'ICT Fees' => 5000,
                        'Laboratory Fees' => 5000,
                        'Textbook Fees' => 10000
                    ],
                    'SS3' => [
                        'School Fees' => 60000,
                        'Development Levy' => 6000,
                        'Examination Fees' => 6000,
                        'Library Fees' => 2500,
                        'ICT Fees' => 5000,
                        'Laboratory Fees' => 5000,
                        'Textbook Fees' => 10000
                    ]
                ];
                
                foreach ($feeStructures as $className => $fees) {
                    // Get class level ID
                    $stmt = $pdo->prepare("SELECT id FROM class_levels WHERE class_name = ?");
                    $stmt->execute([$className]);
                    $classLevelId = $stmt->fetchColumn();
                    
                    if ($classLevelId) {
                        foreach ($fees as $categoryName => $amount) {
                            // Get fee category ID
                            $stmt = $pdo->prepare("SELECT id FROM fee_categories WHERE name = ?");
                            $stmt->execute([$categoryName]);
                            $categoryId = $stmt->fetchColumn();
                            
                            if ($categoryId) {
                                // Insert or update fee structure
                                $stmt = $pdo->prepare("
                                    INSERT INTO fee_structure 
                                    (session_id, term_id, class_level_id, fee_category_id, amount, due_date) 
                                    VALUES (?, ?, ?, ?, ?, DATE_ADD(CURDATE(), INTERVAL 30 DAY))
                                    ON DUPLICATE KEY UPDATE amount = VALUES(amount), due_date = VALUES(due_date)
                                ");
                                $stmt->execute([$sessionId, $termId, $classLevelId, $categoryId, $amount]);
                            }
                        }
                    }
                }
                
                // Assign fees to existing students
                $stmt = $pdo->prepare("
                    SELECT u.id, u.class_level_id 
                    FROM users u 
                    WHERE u.role = 'student' AND u.is_active = 1 AND u.class_level_id IS NOT NULL
                ");
                $stmt->execute();
                $students = $stmt->fetchAll();
                
                foreach ($students as $student) {
                    assignFeesToStudent($student['id'], $student['class_level_id'], $sessionId, $termId);
                }
            }
            
            $pdo->commit();
            $success = 'Fee system setup completed successfully! Fee structures have been created for all classes and assigned to existing students.';
            
        } catch (Exception $e) {
            $pdo->rollBack();
            $error = 'Setup failed: ' . $e->getMessage();
        }
    }
}

// Check if fees are already set up
$feesSetup = false;
try {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM fee_structure");
    $stmt->execute();
    $feesSetup = $stmt->fetchColumn() > 0;
} catch (PDOException $e) {
    // Tables don't exist yet
}

// Get current statistics if setup
$stats = null;
if ($feesSetup) {
    $stats = getFeeStatistics();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setup Fee System | Admin Panel</title>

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

        .setup-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            padding: 2rem;
            width: 100%;
            max-width: 700px;
        }

        .setup-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .setup-icon {
            font-size: 3rem;
            color: #667eea;
            margin-bottom: 1rem;
        }

        .btn-setup {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            padding: 0.8rem 2rem;
            border-radius: 25px;
            font-weight: 600;
            width: 100%;
            transition: transform 0.2s;
        }

        .btn-setup:hover {
            transform: translateY(-2px);
            color: white;
        }

        .feature-list {
            list-style: none;
            padding: 0;
        }

        .feature-list li {
            padding: 0.5rem 0;
            border-bottom: 1px solid #f1f3f4;
        }

        .feature-list li:last-child {
            border-bottom: none;
        }

        .feature-list i {
            color: #10b981;
            margin-right: 0.5rem;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 1rem;
            margin-top: 1.5rem;
        }

        .stat-item {
            text-align: center;
            padding: 1rem;
            background: #f8f9fa;
            border-radius: 10px;
        }

        .stat-number {
            font-size: 1.5rem;
            font-weight: 700;
            color: #667eea;
        }

        .stat-label {
            font-size: 0.8rem;
            color: #6b7280;
        }
    </style>
</head>
<body>
    <div class="setup-card">
        <div class="setup-header">
            <div class="setup-icon">
                <i class="fas fa-money-bill-wave"></i>
            </div>
            <h2>School Fees System Setup</h2>
            <p class="text-muted">Initialize the comprehensive school fees management system</p>
        </div>

        <?php if ($success): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle me-2"></i><?php echo htmlspecialchars($success); ?>
                
                <?php if ($stats): ?>
                    <div class="stats-grid">
                        <div class="stat-item">
                            <div class="stat-number"><?php echo $stats['total_students']; ?></div>
                            <div class="stat-label">Students</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number">₦<?php echo number_format($stats['total_expected']); ?></div>
                            <div class="stat-label">Expected Revenue</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number">6</div>
                            <div class="stat-label">Class Levels</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number">12</div>
                            <div class="stat-label">Fee Categories</div>
                        </div>
                    </div>
                <?php endif; ?>
                
                <hr>
                <div class="d-grid gap-2">
                    <a href="fees-management.php" class="btn btn-success">
                        <i class="fas fa-eye me-2"></i>View Fees Management
                    </a>
                    <a href="dashboard.php" class="btn btn-outline-primary">
                        <i class="fas fa-home me-2"></i>Back to Dashboard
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
            <?php if ($feesSetup): ?>
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Fee system is already set up!</strong> You can manage fees from the admin panel.
                    
                    <?php if ($stats): ?>
                        <div class="stats-grid">
                            <div class="stat-item">
                                <div class="stat-number"><?php echo $stats['total_students']; ?></div>
                                <div class="stat-label">Students</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-number">₦<?php echo number_format($stats['total_expected']); ?></div>
                                <div class="stat-label">Expected Revenue</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-number">₦<?php echo number_format($stats['total_collected']); ?></div>
                                <div class="stat-label">Collected</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-number"><?php echo $stats['collection_percentage']; ?>%</div>
                                <div class="stat-label">Collection Rate</div>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <hr>
                    <div class="d-grid gap-2">
                        <a href="fees-management.php" class="btn btn-primary">
                            <i class="fas fa-eye me-2"></i>Manage Fees
                        </a>
                        <form method="POST" style="display: inline;">
                            <input type="hidden" name="action" value="setup_fees">
                            <button type="submit" class="btn btn-outline-warning w-100" 
                                    onclick="return confirm('This will reset and recreate the fee structure. Continue?')">
                                <i class="fas fa-redo me-2"></i>Recreate Fee Structure
                            </button>
                        </form>
                    </div>
                </div>
            <?php else: ?>
                <div class="mb-4">
                    <h5>What will be set up:</h5>
                    <ul class="feature-list">
                        <li><i class="fas fa-check"></i> Database tables for fee management</li>
                        <li><i class="fas fa-check"></i> Fee categories (School Fees, Development Levy, etc.)</li>
                        <li><i class="fas fa-check"></i> Class levels (JSS1 to SS3)</li>
                        <li><i class="fas fa-check"></i> Academic sessions and terms</li>
                        <li><i class="fas fa-check"></i> Fee structure for all classes</li>
                        <li><i class="fas fa-check"></i> Payment methods including Paystack</li>
                        <li><i class="fas fa-check"></i> Fee assignments for existing students</li>
                        <li><i class="fas fa-check"></i> Payment tracking and history</li>
                    </ul>
                </div>

                <form method="POST" action="">
                    <input type="hidden" name="action" value="setup_fees">
                    <button type="submit" class="btn-setup">
                        <i class="fas fa-rocket me-2"></i>Setup Fee System
                    </button>
                </form>

                <div class="text-center mt-3">
                    <small class="text-muted">
                        <i class="fas fa-info-circle me-1"></i>
                        This will create all necessary tables and sample data for the fee system.
                    </small>
                </div>
            <?php endif; ?>

            <hr>
            <div class="text-center">
                <a href="dashboard.php" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i>Back to Dashboard
                </a>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Form submission loading state
        document.querySelector('form')?.addEventListener('submit', function() {
            const submitBtn = this.querySelector('button[type="submit"]');
            if (submitBtn && !submitBtn.classList.contains('btn-outline-warning')) {
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Setting up...';
                submitBtn.disabled = true;
            }
        });
    </script>
</body>
</html>
