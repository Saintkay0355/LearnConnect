<?php
require_once '../../includes/config.php';
require_once '../../includes/auth.php';

// Require staff login
requireRole('staff');

$success_message = '';
$error_message = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $student_id = $_POST['student_id'];
        $subject = $_POST['subject'];
        $class_level = $_POST['class_level'];
        $term = $_POST['term'];
        $session = $_POST['session'];
        $ca_score = floatval($_POST['ca_score']);
        $exam_score = floatval($_POST['exam_score']);
        $remarks = $_POST['remarks'] ?? '';
        
        // Validate scores
        if ($ca_score < 0 || $ca_score > 40) {
            throw new Exception("CA score must be between 0 and 40");
        }
        if ($exam_score < 0 || $exam_score > 60) {
            throw new Exception("Exam score must be between 0 and 60");
        }
        
        // Check if result already exists
        $stmt = $pdo->prepare("SELECT id FROM student_results WHERE student_id = ? AND subject = ? AND class_level = ? AND term = ? AND session = ?");
        $stmt->execute([$student_id, $subject, $class_level, $term, $session]);
        
        if ($stmt->fetch()) {
            // Update existing result
            $stmt = $pdo->prepare("
                UPDATE student_results 
                SET ca_score = ?, exam_score = ?, remarks = ?, uploaded_by = ?, updated_at = CURRENT_TIMESTAMP
                WHERE student_id = ? AND subject = ? AND class_level = ? AND term = ? AND session = ?
            ");
            $stmt->execute([$ca_score, $exam_score, $remarks, $_SESSION['user_id'], $student_id, $subject, $class_level, $term, $session]);
            $success_message = "Result updated successfully!";
        } else {
            // Insert new result
            $stmt = $pdo->prepare("
                INSERT INTO student_results (student_id, subject, class_level, term, session, ca_score, exam_score, remarks, uploaded_by)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([$student_id, $subject, $class_level, $term, $session, $ca_score, $exam_score, $remarks, $_SESSION['user_id']]);
            $success_message = "Result uploaded successfully!";
        }
        
    } catch (Exception $e) {
        $error_message = $e->getMessage();
    }
}

// Get students for dropdown
try {
    $stmt = $pdo->prepare("SELECT id, first_name, last_name, student_id FROM users WHERE role = 'student' AND is_active = 1 ORDER BY first_name, last_name");
    $stmt->execute();
    $students = $stmt->fetchAll();
} catch (PDOException $e) {
    $students = [];
}

// Get subjects for dropdown
try {
    $stmt = $pdo->prepare("SELECT DISTINCT subject FROM class_subjects ORDER BY subject");
    $stmt->execute();
    $subjects = $stmt->fetchAll();
} catch (PDOException $e) {
    $subjects = [];
}

// Get recent results uploaded by this staff
try {
    $stmt = $pdo->prepare("
        SELECT sr.*, u.first_name, u.last_name, u.student_id as student_number
        FROM student_results sr
        JOIN users u ON sr.student_id = u.id
        WHERE sr.uploaded_by = ?
        ORDER BY sr.created_at DESC
        LIMIT 10
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $recent_results = $stmt->fetchAll();
} catch (PDOException $e) {
    $recent_results = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Results | Staff Portal</title>
    
    <?php include '../../includes/portal_styles.php'; ?>
    
    <style>
        .results-form {
            background: linear-gradient(135deg, #fef7ff, #f3e8ff);
            border-radius: 25px;
            padding: 2.5rem;
            box-shadow: 0 15px 35px rgba(139, 92, 246, 0.15);
            border: 2px solid rgba(139, 92, 246, 0.2);
            position: relative;
            overflow: hidden;
        }

        .results-form::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #ff6b6b, #4ecdc4, #45b7d1, #96ceb4, #feca57);
        }

        .form-group {
            margin-bottom: 1.8rem;
        }

        .form-label {
            font-weight: 700;
            color: #4c1d95;
            margin-bottom: 0.8rem;
            font-size: 0.95rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-control, .form-select {
            border: 2px solid #e0e7ff;
            border-radius: 15px;
            padding: 1rem 1.2rem;
            transition: all 0.3s ease;
            background: linear-gradient(135deg, #ffffff, #f8fafc);
            font-weight: 500;
        }

        .form-control:focus, .form-select:focus {
            border-color: #8b5cf6;
            box-shadow: 0 0 0 0.3rem rgba(139, 92, 246, 0.15);
            transform: translateY(-2px);
        }
        
        .btn-upload {
            background: linear-gradient(135deg, #667eea, #764ba2);
            border: none;
            color: white;
            padding: 1rem 2.5rem;
            border-radius: 30px;
            font-weight: 700;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .btn-upload:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(102, 126, 234, 0.4);
            color: white;
        }

        .recent-results {
            background: linear-gradient(135deg, #fff7ed, #fef3c7);
            border-radius: 25px;
            padding: 2.5rem;
            box-shadow: 0 15px 35px rgba(251, 146, 60, 0.15);
            border: 2px solid rgba(251, 146, 60, 0.2);
            position: relative;
            overflow: hidden;
        }

        .recent-results::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #feca57, #ff9ff3, #54a0ff, #5f27cd);
        }

        .result-item {
            padding: 1.5rem;
            border-bottom: 2px solid rgba(251, 146, 60, 0.1);
            transition: all 0.3s ease;
            border-radius: 15px;
            margin-bottom: 0.5rem;
        }

        .result-item:hover {
            background: linear-gradient(135deg, #fef3c7, #fed7aa);
            transform: translateX(5px);
            box-shadow: 0 5px 15px rgba(251, 146, 60, 0.2);
        }

        .result-item:last-child {
            border-bottom: none;
        }
        
        .grade-badge {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 700;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .grade-A { background: linear-gradient(135deg, #10b981, #059669); color: white; }
        .grade-B { background: linear-gradient(135deg, #3b82f6, #1d4ed8); color: white; }
        .grade-C { background: linear-gradient(135deg, #f59e0b, #d97706); color: white; }
        .grade-D { background: linear-gradient(135deg, #ef4444, #dc2626); color: white; }
        .grade-E { background: linear-gradient(135deg, #8b5cf6, #7c3aed); color: white; }
        .grade-F { background: linear-gradient(135deg, #6b7280, #4b5563); color: white; }
    </style>
</head>
<body data-bs-spy="scroll" data-bs-target="#navbarNav">
    <?php include '../../includes/staff_navbar.php'; ?>

    <!-- Header -->
    <div class="dashboard-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8" data-aos="fade-right">
                    <h1 class="dashboard-title">Upload Student Results</h1>
                    <p class="dashboard-subtitle">Upload and manage student academic results</p>
                </div>
                <div class="col-md-4 text-md-end" data-aos="fade-left">
                    <div class="text-white">
                        <i class="fas fa-chart-line me-2"></i>Results Management
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Content -->
    <div class="container my-5">
        <?php if ($success_message): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert" data-aos="fade-down">
                <i class="fas fa-check-circle me-2"></i><?php echo $success_message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if ($error_message): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert" data-aos="fade-down">
                <i class="fas fa-exclamation-circle me-2"></i><?php echo $error_message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="row">
            <!-- Upload Form -->
            <div class="col-lg-8 mb-4">
                <div class="results-form" data-aos="fade-up">
                    <h3 class="mb-4"><i class="fas fa-upload me-2"></i>Upload Result</h3>
                    
                    <form method="POST" id="resultsForm">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="student_id" class="form-label">Student</label>
                                    <select class="form-select" id="student_id" name="student_id" required>
                                        <option value="">Select Student</option>
                                        <?php foreach ($students as $student): ?>
                                            <option value="<?php echo $student['id']; ?>">
                                                <?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name'] . ' (' . $student['student_id'] . ')'); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="subject" class="form-label">Subject</label>
                                    <select class="form-select" id="subject" name="subject" required>
                                        <option value="">Select Subject</option>
                                        <?php foreach ($subjects as $subject): ?>
                                            <option value="<?php echo htmlspecialchars($subject['subject']); ?>">
                                                <?php echo htmlspecialchars($subject['subject']); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="class_level" class="form-label">Class</label>
                                    <select class="form-select" id="class_level" name="class_level" required>
                                        <option value="">Select Class</option>
                                        <option value="JSS1">JSS 1</option>
                                        <option value="JSS2">JSS 2</option>
                                        <option value="JSS3">JSS 3</option>
                                        <option value="SS1">SS 1</option>
                                        <option value="SS2">SS 2</option>
                                        <option value="SS3">SS 3</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="term" class="form-label">Term</label>
                                    <select class="form-select" id="term" name="term" required>
                                        <option value="">Select Term</option>
                                        <option value="First Term">First Term</option>
                                        <option value="Second Term">Second Term</option>
                                        <option value="Third Term">Third Term</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="session" class="form-label">Session</label>
                                    <input type="text" class="form-control" id="session" name="session" 
                                           placeholder="e.g., 2023/2024" pattern="[0-9]{4}/[0-9]{4}" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="ca_score" class="form-label">CA Score (out of 40)</label>
                                    <input type="number" class="form-control" id="ca_score" name="ca_score" 
                                           min="0" max="40" step="0.01" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="exam_score" class="form-label">Exam Score (out of 60)</label>
                                    <input type="number" class="form-control" id="exam_score" name="exam_score" 
                                           min="0" max="60" step="0.01" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="remarks" class="form-label">Remarks (Optional)</label>
                            <textarea class="form-control" id="remarks" name="remarks" rows="3" 
                                      placeholder="Additional comments about the student's performance"></textarea>
                        </div>
                        
                        <div class="text-center">
                            <button type="submit" class="btn btn-upload">
                                <i class="fas fa-upload me-2"></i>Upload Result
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Recent Results -->
            <div class="col-lg-4">
                <div class="recent-results" data-aos="fade-up" data-aos-delay="200">
                    <h4 class="mb-4"><i class="fas fa-history me-2"></i>Recent Uploads</h4>
                    
                    <?php if (empty($recent_results)): ?>
                        <div class="text-center text-muted py-4">
                            <i class="fas fa-chart-line fa-3x mb-3"></i>
                            <p>No results uploaded yet</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($recent_results as $result): ?>
                            <div class="result-item">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h6 class="mb-1"><?php echo htmlspecialchars($result['first_name'] . ' ' . $result['last_name']); ?></h6>
                                        <small class="text-muted"><?php echo htmlspecialchars($result['subject']); ?> - <?php echo htmlspecialchars($result['class_level']); ?></small>
                                        <div class="mt-1">
                                            <small class="text-muted"><?php echo htmlspecialchars($result['term'] . ' ' . $result['session']); ?></small>
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <span class="grade-badge grade-<?php echo $result['grade']; ?>">
                                            <?php echo $result['grade']; ?>
                                        </span>
                                        <div class="mt-1">
                                            <small class="text-muted"><?php echo number_format($result['total_score'], 1); ?>%</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <?php include '../../includes/portal_scripts.php'; ?>
    
    <script>
        // Calculate total score automatically
        document.getElementById('ca_score').addEventListener('input', calculateTotal);
        document.getElementById('exam_score').addEventListener('input', calculateTotal);
        
        function calculateTotal() {
            const caScore = parseFloat(document.getElementById('ca_score').value) || 0;
            const examScore = parseFloat(document.getElementById('exam_score').value) || 0;
            const total = caScore + examScore;
            
            // You could add a total display here if needed
        }
        
        // Form validation
        document.getElementById('resultsForm').addEventListener('submit', function(e) {
            const caScore = parseFloat(document.getElementById('ca_score').value);
            const examScore = parseFloat(document.getElementById('exam_score').value);
            
            if (caScore < 0 || caScore > 40) {
                e.preventDefault();
                alert('CA score must be between 0 and 40');
                return;
            }
            
            if (examScore < 0 || examScore > 60) {
                e.preventDefault();
                alert('Exam score must be between 0 and 60');
                return;
            }
        });
    </script>
</body>
</html>
