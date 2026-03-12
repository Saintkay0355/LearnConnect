<?php
require_once '../../includes/config.php';
require_once '../../includes/auth.php';

// Require student login
requireRole('student');

$message = '';
$error = '';

// Handle assignment submission
if ($_POST && isset($_POST['action']) && $_POST['action'] === 'submit_assignment') {
    if (validateCSRFToken($_POST['csrf_token'] ?? '')) {
        $assignmentId = (int)$_POST['assignment_id'];
        $submissionText = sanitizeInput($_POST['submission_text'] ?? '');
        
        // Check if assignment exists and is active
        $stmt = $pdo->prepare("SELECT * FROM assignments WHERE id = ? AND is_active = 1 AND due_date > NOW()");
        $stmt->execute([$assignmentId]);
        $assignment = $stmt->fetch();
        
        if ($assignment) {
            // Check if already submitted
            $stmt = $pdo->prepare("SELECT id FROM assignment_submissions WHERE assignment_id = ? AND student_id = ?");
            $stmt->execute([$assignmentId, $_SESSION['user_id']]);
            
            if ($stmt->fetch()) {
                $error = 'You have already submitted this assignment.';
            } else {
                // Handle file upload
                $fileName = '';
                $filePath = '';
                $fileSize = 0;
                
                if (isset($_FILES['assignment_file']) && $_FILES['assignment_file']['error'] === UPLOAD_ERR_OK) {
                    $uploadDir = '../../uploads/assignments/';
                    $fileName = $_FILES['assignment_file']['name'];
                    $fileSize = $_FILES['assignment_file']['size'];
                    $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                    
                    // Validate file
                    if ($fileSize > MAX_FILE_SIZE) {
                        $error = 'File size exceeds maximum limit of ' . (MAX_FILE_SIZE / 1024 / 1024) . 'MB.';
                    } elseif (!in_array($fileExt, ALLOWED_FILE_TYPES)) {
                        $error = 'File type not allowed. Allowed types: ' . implode(', ', ALLOWED_FILE_TYPES);
                    } else {
                        // Generate unique filename
                        $uniqueFileName = time() . '_' . $_SESSION['user_id'] . '_' . $fileName;
                        $filePath = $uploadDir . $uniqueFileName;
                        
                        if (move_uploaded_file($_FILES['assignment_file']['tmp_name'], $filePath)) {
                            // File uploaded successfully
                        } else {
                            $error = 'Failed to upload file.';
                        }
                    }
                }
                
                if (empty($error)) {
                    // Insert submission
                    $stmt = $pdo->prepare("
                        INSERT INTO assignment_submissions (assignment_id, student_id, file_name, file_path, file_size, submission_text) 
                        VALUES (?, ?, ?, ?, ?, ?)
                    ");
                    
                    if ($stmt->execute([$assignmentId, $_SESSION['user_id'], $fileName, $filePath, $fileSize, $submissionText])) {
                        $message = 'Assignment submitted successfully!';
                    } else {
                        $error = 'Failed to submit assignment.';
                    }
                }
            }
        } else {
            $error = 'Assignment not found or deadline has passed.';
        }
    }
}

// Get assignments
try {
    // Get all assignments
    $stmt = $pdo->prepare("
        SELECT a.*, u.first_name, u.last_name,
               s.id as submission_id, s.submitted_at, s.grade, s.feedback
        FROM assignments a
        JOIN users u ON a.staff_id = u.id
        LEFT JOIN assignment_submissions s ON a.id = s.assignment_id AND s.student_id = ?
        WHERE a.is_active = 1
        ORDER BY a.due_date ASC
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $assignments = $stmt->fetchAll();

    // Separate assignments into categories
    $pendingAssignments = [];
    $gradedAssignments = [];

    foreach ($assignments as $assignment) {
        if (!empty($assignment['submission_id']) && !empty($assignment['grade'])) {
            $gradedAssignments[] = $assignment;
        } else {
            $pendingAssignments[] = $assignment;
        }
    }

} catch (PDOException $e) {
    error_log("Assignments error: " . $e->getMessage());
    $assignments = [];
    $pendingAssignments = [];
    $gradedAssignments = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assignments | LearnConnect Portal</title>

    <?php include '../../includes/portal_styles.php'; ?>

    <!-- Page-specific styles -->
    <style>
        /* Assignment status badges with better visibility */
        .badge.bg-warning {
            background: var(--warning-gradient) !important;
            color: white !important;
            font-weight: 600;
        }

        .badge.bg-success {
            background: var(--success-gradient) !important;
            color: white !important;
            font-weight: 600;
        }

        .badge.bg-danger {
            background: var(--danger-gradient) !important;
            color: white !important;
            font-weight: 600;
        }

        /* Button styling */
        .btn-primary {
            background: var(--primary-gradient);
            border: none;
            font-weight: 600;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(59, 130, 246, 0.4);
        }

        /* Card hover effects */
        .card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
            transition: all 0.3s ease;
        }

        /* Tab styling for better visibility */
        .nav-tabs .nav-link {
            color: var(--dark);
            font-weight: 500;
            border-radius: 10px 10px 0 0;
        }

        .nav-tabs .nav-link.active {
            background: var(--primary-gradient);
            color: white !important;
            border-color: transparent;
        }

        .nav-tabs .nav-link:hover {
            color: var(--primary);
        }

        /* Badge styling */
        .nav-tabs .badge {
            font-size: 0.7rem;
            padding: 0.3rem 0.6rem;
        }
    </style>
</head>
<body data-bs-spy="scroll" data-bs-target="#navbarNav">
    <?php include '../../includes/student_navbar.php'; ?>

    <div class="container my-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="fas fa-file-alt me-2"></i>My Assignments</h2>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i><?php echo $error; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if ($message): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i><?php echo $message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Tabs -->
        <div class="card mb-4">
            <div class="card-header">
                <ul class="nav nav-tabs card-header-tabs" id="assignmentTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="pending-tab" data-bs-toggle="tab" data-bs-target="#pending" type="button" role="tab">
                            <i class="fas fa-clock me-2"></i>Pending Assignments
                            <?php if (count($pendingAssignments) > 0): ?>
                                <span class="badge bg-warning ms-1"><?php echo count($pendingAssignments); ?></span>
                            <?php endif; ?>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="graded-tab" data-bs-toggle="tab" data-bs-target="#graded" type="button" role="tab">
                            <i class="fas fa-star me-2"></i>Graded Assignments
                            <?php if (count($gradedAssignments) > 0): ?>
                                <span class="badge bg-success ms-1"><?php echo count($gradedAssignments); ?></span>
                            <?php endif; ?>
                        </button>
                    </li>
                </ul>
            </div>

            <div class="tab-content" id="assignmentTabContent">
                <!-- Pending Assignments Tab -->
                <div class="tab-pane fade show active" id="pending" role="tabpanel">
                    <div class="card-body">
                        <?php if (empty($pendingAssignments)): ?>
                            <div class="text-center py-5">
                                <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                                <h5>All assignments completed!</h5>
                                <p class="text-muted">Great job! You're all caught up with your assignments.</p>
                            </div>
                        <?php else: ?>
                            <div class="row">
                                <?php foreach ($pendingAssignments as $assignment): ?>
                    <?php
                    $isOverdue = strtotime($assignment['due_date']) < time();
                    $isSubmitted = !empty($assignment['submission_id']);
                    $daysLeft = ceil((strtotime($assignment['due_date']) - time()) / (60 * 60 * 24));
                    ?>
                    <div class="col-lg-6 mb-4">
                        <div class="card h-100">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h6 class="mb-0"><?php echo htmlspecialchars($assignment['title']); ?></h6>
                                <?php if ($isSubmitted): ?>
                                    <span class="badge bg-success">Submitted</span>
                                <?php elseif ($isOverdue): ?>
                                    <span class="badge bg-danger">Overdue</span>
                                <?php else: ?>
                                    <span class="badge bg-warning">Pending</span>
                                <?php endif; ?>
                            </div>
                            <div class="card-body">
                                <p class="text-muted small mb-2">
                                    <i class="fas fa-user me-1"></i>
                                    <?php echo htmlspecialchars($assignment['first_name'] . ' ' . $assignment['last_name']); ?>
                                </p>
                                
                                <p class="mb-3"><?php echo nl2br(htmlspecialchars($assignment['description'])); ?></p>
                                
                                <div class="row text-center mb-3">
                                    <div class="col-6">
                                        <small class="text-muted">Due Date</small>
                                        <div class="fw-bold <?php echo $isOverdue ? 'text-danger' : ''; ?>">
                                            <?php echo formatDate($assignment['due_date']); ?>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <small class="text-muted">Time Left</small>
                                        <div class="fw-bold <?php echo $daysLeft <= 1 ? 'text-danger' : ($daysLeft <= 3 ? 'text-warning' : ''); ?>">
                                            <?php 
                                            if ($isOverdue) {
                                                echo 'Overdue';
                                            } elseif ($daysLeft == 0) {
                                                echo 'Due Today';
                                            } else {
                                                echo $daysLeft . ' day' . ($daysLeft > 1 ? 's' : '');
                                            }
                                            ?>
                                        </div>
                                    </div>
                                </div>
                                
                                <?php if ($isSubmitted): ?>
                                    <div class="alert alert-success">
                                        <i class="fas fa-check-circle me-2"></i>
                                        Submitted on <?php echo formatDate($assignment['submitted_at']); ?>
                                        <?php if ($assignment['grade']): ?>
                                            <br><strong>Grade: <?php echo $assignment['grade']; ?></strong>
                                        <?php endif; ?>
                                        <?php if ($assignment['feedback']): ?>
                                            <br><em>Feedback: <?php echo htmlspecialchars($assignment['feedback']); ?></em>
                                        <?php endif; ?>
                                    </div>
                                <?php elseif (!$isOverdue): ?>
                                    <button class="btn btn-primary w-100" data-bs-toggle="modal" data-bs-target="#submitModal<?php echo $assignment['id']; ?>">
                                        <i class="fas fa-upload me-2"></i>Submit Assignment
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Assignment Modal -->
                    <?php if (!$isSubmitted && !$isOverdue): ?>
                    <div class="modal fade" id="submitModal<?php echo $assignment['id']; ?>" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Submit: <?php echo htmlspecialchars($assignment['title']); ?></h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <form method="POST" enctype="multipart/form-data">
                                    <div class="modal-body">
                                        <input type="hidden" name="action" value="submit_assignment">
                                        <input type="hidden" name="assignment_id" value="<?php echo $assignment['id']; ?>">
                                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                        
                                        <div class="mb-3">
                                            <label for="assignment_file<?php echo $assignment['id']; ?>" class="form-label">Upload File</label>
                                            <input type="file" class="form-control" id="assignment_file<?php echo $assignment['id']; ?>" name="assignment_file">
                                            <small class="text-muted">
                                                Allowed types: <?php echo implode(', ', ALLOWED_FILE_TYPES); ?> 
                                                (Max: <?php echo MAX_FILE_SIZE / 1024 / 1024; ?>MB)
                                            </small>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label for="submission_text<?php echo $assignment['id']; ?>" class="form-label">Additional Comments</label>
                                            <textarea class="form-control" id="submission_text<?php echo $assignment['id']; ?>" name="submission_text" rows="4" placeholder="Optional: Add any comments about your submission..."></textarea>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-paper-plane me-2"></i>Submit Assignment
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Graded Assignments Tab -->
                <div class="tab-pane fade" id="graded" role="tabpanel">
                    <div class="card-body">
                        <?php if (empty($gradedAssignments)): ?>
                            <div class="text-center py-5">
                                <i class="fas fa-star fa-3x text-warning mb-3"></i>
                                <h5>No graded assignments yet</h5>
                                <p class="text-muted">Once your assignments are graded, they will appear here with your scores and feedback.</p>
                            </div>
                        <?php else: ?>
                            <div class="row">
                                <?php foreach ($gradedAssignments as $assignment): ?>
                                    <div class="col-lg-6 mb-4">
                                        <div class="card h-100 border-success">
                                            <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                                                <h6 class="mb-0 fw-bold"><?php echo htmlspecialchars($assignment['title']); ?></h6>
                                                <span class="badge bg-light text-success fs-6"><?php echo htmlspecialchars($assignment['grade']); ?></span>
                                            </div>
                                            <div class="card-body">
                                                <p class="text-muted mb-3"><?php echo htmlspecialchars($assignment['description']); ?></p>

                                                <div class="row mb-3">
                                                    <div class="col-6">
                                                        <small class="text-muted">Instructor</small>
                                                        <div class="fw-bold"><?php echo htmlspecialchars($assignment['first_name'] . ' ' . $assignment['last_name']); ?></div>
                                                    </div>
                                                    <div class="col-6">
                                                        <small class="text-muted">Submitted</small>
                                                        <div class="fw-bold"><?php echo formatDate($assignment['submitted_at']); ?></div>
                                                    </div>
                                                </div>

                                                <?php if ($assignment['feedback']): ?>
                                                    <div class="alert alert-info">
                                                        <strong><i class="fas fa-comment me-2"></i>Feedback:</strong>
                                                        <div class="mt-2"><?php echo nl2br(htmlspecialchars($assignment['feedback'])); ?></div>
                                                    </div>
                                                <?php endif; ?>

                                                <div class="d-flex justify-content-between align-items-center">
                                                    <span class="text-muted">Grade: <strong class="text-success"><?php echo htmlspecialchars($assignment['grade']); ?></strong></span>
                                                    <small class="text-muted">Due: <?php echo formatDate($assignment['due_date']); ?></small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include '../../includes/portal_scripts.php'; ?>

    <script>
        // Handle tab switching from URL parameters
        document.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            const tab = urlParams.get('tab');

            if (tab === 'graded') {
                activateTab('graded-tab', 'graded');
            }
        });

        function activateTab(tabId, paneId) {
            // Use Bootstrap's tab API for proper activation
            const targetTab = document.getElementById(tabId);
            const targetPane = document.getElementById(paneId);

            if (targetTab && targetPane) {
                // Remove active from all tabs and panes in this tab group
                const tabContainer = targetTab.closest('.nav-tabs');
                const contentContainer = targetPane.closest('.tab-content');

                if (tabContainer) {
                    tabContainer.querySelectorAll('.nav-link').forEach(tab => {
                        tab.classList.remove('active');
                        tab.setAttribute('aria-selected', 'false');
                    });
                }

                if (contentContainer) {
                    contentContainer.querySelectorAll('.tab-pane').forEach(pane => {
                        pane.classList.remove('show', 'active');
                    });
                }

                // Activate target tab and pane
                targetTab.classList.add('active');
                targetTab.setAttribute('aria-selected', 'true');
                targetPane.classList.add('show', 'active');
            }
        }
    </script>
</body>
</html>
