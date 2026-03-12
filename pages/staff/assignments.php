<?php
require_once '../../includes/config.php';
require_once '../../includes/auth.php';

// Require staff login
requireRole('staff');

$message = '';
$error = '';

// Handle assignment creation
if ($_POST && isset($_POST['action']) && $_POST['action'] === 'create_assignment') {
    if (validateCSRFToken($_POST['csrf_token'] ?? '')) {
        $title = sanitizeInput($_POST['title']);
        $description = sanitizeInput($_POST['description']);
        $dueDate = $_POST['due_date'];
        
        if (!empty($title) && !empty($description) && !empty($dueDate)) {
            $stmt = $pdo->prepare("INSERT INTO assignments (staff_id, title, description, due_date) VALUES (?, ?, ?, ?)");
            if ($stmt->execute([$_SESSION['user_id'], $title, $description, $dueDate])) {
                $message = 'Assignment created successfully!';
            } else {
                $error = 'Failed to create assignment.';
            }
        } else {
            $error = 'Please fill in all required fields.';
        }
    }
}

// Handle assignment deletion
if ($_POST && isset($_POST['action']) && $_POST['action'] === 'delete_assignment') {
    if (validateCSRFToken($_POST['csrf_token'] ?? '')) {
        $assignmentId = (int)$_POST['assignment_id'];

        // Verify the assignment belongs to the current staff member
        $stmt = $pdo->prepare("SELECT id FROM assignments WHERE id = ? AND staff_id = ?");
        $stmt->execute([$assignmentId, $_SESSION['user_id']]);

        if ($stmt->fetch()) {
            // Delete the assignment (submissions will be deleted due to CASCADE)
            $stmt = $pdo->prepare("DELETE FROM assignments WHERE id = ? AND staff_id = ?");
            if ($stmt->execute([$assignmentId, $_SESSION['user_id']])) {
                $message = 'Assignment deleted successfully!';
            } else {
                $error = 'Failed to delete assignment.';
            }
        } else {
            $error = 'Assignment not found or you do not have permission to delete it.';
        }
    }
}

// Handle grading
if ($_POST && isset($_POST['action']) && $_POST['action'] === 'grade_submission') {
    if (validateCSRFToken($_POST['csrf_token'] ?? '')) {
        $submissionId = (int)$_POST['submission_id'];
        $grade = sanitizeInput($_POST['grade']);
        $feedback = sanitizeInput($_POST['feedback']);

        $stmt = $pdo->prepare("UPDATE assignment_submissions SET grade = ?, feedback = ?, graded_at = NOW() WHERE id = ?");
        if ($stmt->execute([$grade, $feedback, $submissionId])) {
            $message = 'Submission graded successfully!';
        } else {
            $error = 'Failed to grade submission.';
        }
    }
}

// Get assignments and submissions
try {
    $stmt = $pdo->prepare("
        SELECT a.*, 
               COUNT(s.id) as submission_count,
               COUNT(CASE WHEN s.grade IS NULL THEN 1 END) as pending_count
        FROM assignments a 
        LEFT JOIN assignment_submissions s ON a.id = s.assignment_id
        WHERE a.staff_id = ?
        GROUP BY a.id
        ORDER BY a.created_at DESC
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $assignments = $stmt->fetchAll();
    
    // Get recent submissions for grading
    $stmt = $pdo->prepare("
        SELECT s.*, a.title as assignment_title, u.first_name, u.last_name, u.student_id
        FROM assignment_submissions s
        JOIN assignments a ON s.assignment_id = a.id
        JOIN users u ON s.student_id = u.id
        WHERE a.staff_id = ? AND s.grade IS NULL
        ORDER BY s.submitted_at DESC
        LIMIT 10
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $pendingSubmissions = $stmt->fetchAll();

    // Get all graded submissions
    $stmt = $pdo->prepare("
        SELECT s.*, a.title as assignment_title, u.first_name, u.last_name, u.student_id, u.email
        FROM assignment_submissions s
        JOIN assignments a ON s.assignment_id = a.id
        JOIN users u ON s.student_id = u.id
        WHERE a.staff_id = ? AND s.grade IS NOT NULL
        ORDER BY s.graded_at DESC
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $gradedSubmissions = $stmt->fetchAll();
    
} catch (PDOException $e) {
    error_log("Staff assignments error: " . $e->getMessage());
    $assignments = [];
    $pendingSubmissions = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assignment Management | LearnConnect Portal</title>

    <?php include '../../includes/portal_styles.php'; ?>

    <!-- Page-specific styles -->
    <style>
        /* Assignment-specific styling for better visibility */
        .btn-gradient-staff {
            background: var(--staff-gradient);
            border: none;
            color: white;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-gradient-staff:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(139, 92, 246, 0.4);
            color: white;
        }

        /* Pending status styling */
        .badge.bg-warning {
            background: var(--warning-gradient) !important;
            color: white !important;
            font-weight: 600;
        }

        .text-warning {
            color: var(--warning) !important;
            font-weight: 600;
        }

        /* Graded status styling */
        .badge.bg-success {
            background: var(--success-gradient) !important;
            color: white !important;
            font-weight: 600;
        }

        /* Tab styling for better visibility */
        .nav-tabs .nav-link {
            color: var(--dark);
            font-weight: 500;
        }

        .nav-tabs .nav-link.active {
            background: var(--staff-gradient);
            color: white !important;
            border-color: transparent;
        }

        .nav-tabs .nav-link:hover {
            color: var(--accent);
        }

        /* Card hover effects */
        .hover-lift:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }

        /* Stats mini styling */
        .stats-mini-icon.text-warning {
            color: var(--warning) !important;
        }

        .fw-bold.text-warning {
            color: var(--warning) !important;
            font-size: 1.2rem;
        }
    </style>

    <!-- Favicon -->
    <link rel="shortcut icon" href="../../images/scholarship.png" type="image/x-icon">
</head>
<body data-bs-spy="scroll" data-bs-target="#navbarNav">
    <?php include '../../includes/staff_navbar.php'; ?>

    <!-- Modern Dashboard Header -->
    <div class="dashboard-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="dashboard-title">Assignment Management</h1>
                    <p class="dashboard-subtitle">Create, manage, and grade assignments for your students.</p>
                </div>
                <div class="col-md-4 text-md-end">
                    <div class="text-white">
                        <i class="fas fa-calendar-alt me-2"></i>
                        <?php echo date('l, F j, Y'); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container my-5">
        <!-- Alert Messages -->
        <?php if ($error): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert" data-aos="fade-down">
                <i class="fas fa-exclamation-circle me-2"></i><?php echo $error; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if ($message): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert" data-aos="fade-down">
                <i class="fas fa-check-circle me-2"></i><?php echo $message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Modern Tabs -->
        <div class="card mb-4" data-aos="fade-up">
            <div class="card-header">
                <ul class="nav nav-tabs card-header-tabs" id="assignmentTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="assignments-tab" data-bs-toggle="tab" data-bs-target="#assignments" type="button" role="tab">
                            <i class="fas fa-file-alt me-2"></i>My Assignments
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="submissions-tab" data-bs-toggle="tab" data-bs-target="#submissions" type="button" role="tab">
                            <i class="fas fa-clock me-2"></i>Pending Grading
                            <?php if (count($pendingSubmissions) > 0): ?>
                                <span class="badge bg-warning ms-1" style="background: var(--warning-gradient) !important; color: white !important;"><?php echo count($pendingSubmissions); ?></span>
                            <?php endif; ?>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="graded-tab" data-bs-toggle="tab" data-bs-target="#graded" type="button" role="tab">
                            <i class="fas fa-star me-2"></i>Graded Submissions
                            <?php if (count($gradedSubmissions) > 0): ?>
                                <span class="badge bg-success ms-1" style="background: var(--success-gradient) !important; color: white !important;"><?php echo count($gradedSubmissions); ?></span>
                            <?php endif; ?>
                        </button>
                    </li>
                </ul>
            </div>

            <div class="card-body">
                <div class="tab-content" id="assignmentTabContent">
                    <!-- Assignments Tab -->
                    <div class="tab-pane fade show active" id="assignments" role="tabpanel">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h4 class="mb-0"><i class="fas fa-file-alt me-2"></i>My Assignments</h4>
                            <button class="btn btn-gradient-staff btn-modern" data-bs-toggle="modal" data-bs-target="#createAssignmentModal">
                                <i class="fas fa-plus me-2"></i>Create Assignment
                            </button>
                        </div>

                        <?php if (empty($assignments)): ?>
                            <div class="empty-state" data-aos="fade-up">
                                <i class="fas fa-file-alt"></i>
                                <h5>No assignments created yet</h5>
                                <p>Create your first assignment to get started with managing student work.</p>
                                <button class="btn btn-gradient-staff btn-modern" data-bs-toggle="modal" data-bs-target="#createAssignmentModal">
                                    <i class="fas fa-plus me-2"></i>Create Assignment
                                </button>
                            </div>
                        <?php else: ?>
                            <div class="row">
                                <?php foreach ($assignments as $assignment): ?>
                                    <div class="col-lg-6 mb-4" data-aos="fade-up" data-aos-delay="<?php echo array_search($assignment, $assignments) * 100; ?>">
                                        <div class="card hover-lift">
                                            <div class="card-header d-flex justify-content-between align-items-center">
                                                <h6 class="mb-0 fw-bold"><?php echo htmlspecialchars($assignment['title']); ?></h6>
                                                <span class="badge bg-<?php echo $assignment['is_active'] ? 'success' : 'secondary'; ?>">
                                                    <?php echo $assignment['is_active'] ? 'Active' : 'Inactive'; ?>
                                                </span>
                                            </div>
                                            <div class="card-body">
                                                <p class="mb-4 text-muted"><?php echo nl2br(htmlspecialchars($assignment['description'])); ?></p>

                                                <div class="row text-center mb-4">
                                                    <div class="col-4">
                                                        <div class="stats-mini">
                                                            <div class="stats-mini-icon">
                                                                <i class="fas fa-calendar-alt"></i>
                                                            </div>
                                                            <small class="text-muted">Due Date</small>
                                                            <div class="fw-bold">
                                                                <?php echo formatDate($assignment['due_date']); ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-4">
                                                        <div class="stats-mini">
                                                            <div class="stats-mini-icon text-primary">
                                                                <i class="fas fa-file-upload"></i>
                                                            </div>
                                                            <small class="text-muted">Submissions</small>
                                                            <div class="fw-bold text-primary">
                                                                <?php echo $assignment['submission_count']; ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-4">
                                                        <div class="stats-mini">
                                                            <div class="stats-mini-icon text-warning">
                                                                <i class="fas fa-clock"></i>
                                                            </div>
                                                            <small class="text-muted">Pending</small>
                                                            <div class="fw-bold text-warning">
                                                                <?php echo $assignment['pending_count']; ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="d-grid gap-2">
                                                    <button class="btn btn-outline-primary" onclick="viewSubmissions(<?php echo $assignment['id']; ?>)">
                                                        <i class="fas fa-eye me-2"></i>View Submissions
                                                    </button>
                                                    <button class="btn btn-outline-danger" onclick="confirmDeleteAssignment(<?php echo $assignment['id']; ?>, '<?php echo htmlspecialchars($assignment['title'], ENT_QUOTES); ?>')">
                                                        <i class="fas fa-trash me-2"></i>Delete Assignment
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Submissions Tab -->
                    <div class="tab-pane fade" id="submissions" role="tabpanel">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h4 class="mb-0"><i class="fas fa-clock me-2"></i>Pending Grading</h4>
                            <span class="badge bg-warning fs-6" style="background: var(--warning-gradient) !important; color: white !important; font-weight: 600;"><?php echo count($pendingSubmissions); ?> Pending</span>
                        </div>

                        <?php if (empty($pendingSubmissions)): ?>
                            <div class="empty-state" data-aos="fade-up">
                                <i class="fas fa-check-circle text-success"></i>
                                <h5>All caught up!</h5>
                                <p>No submissions pending grading. Great work!</p>
                            </div>
                        <?php else: ?>
                            <div class="row">
                                <?php foreach ($pendingSubmissions as $submission): ?>
                                    <div class="col-lg-6 mb-4" data-aos="fade-up" data-aos-delay="<?php echo array_search($submission, $pendingSubmissions) * 100; ?>">
                                        <div class="card hover-lift">
                                            <div class="card-header d-flex justify-content-between align-items-center">
                                                <h6 class="mb-0 fw-bold"><?php echo htmlspecialchars($submission['assignment_title']); ?></h6>
                                                <span class="badge bg-warning" style="background: var(--warning-gradient) !important; color: white !important; font-weight: 600;">Pending</span>
                                            </div>
                                            <div class="card-body">
                                                <div class="student-info mb-3">
                                                    <div class="d-flex align-items-center mb-2">
                                                        <i class="fas fa-user-graduate me-2 text-primary"></i>
                                                        <strong>Student:</strong>
                                                        <span class="ms-2"><?php echo htmlspecialchars($submission['first_name'] . ' ' . $submission['last_name']); ?></span>
                                                        <?php if ($submission['student_id']): ?>
                                                            <span class="badge bg-light text-dark ms-2"><?php echo htmlspecialchars($submission['student_id']); ?></span>
                                                        <?php endif; ?>
                                                    </div>

                                                    <div class="d-flex align-items-center mb-2">
                                                        <i class="fas fa-calendar-alt me-2 text-info"></i>
                                                        <strong>Submitted:</strong>
                                                        <span class="ms-2"><?php echo formatDate($submission['submitted_at']); ?></span>
                                                    </div>

                                                    <?php if ($submission['file_name']): ?>
                                                        <div class="d-flex align-items-center mb-2">
                                                            <i class="fas fa-file-download me-2 text-success"></i>
                                                            <strong>File:</strong>
                                                            <a href="<?php echo $submission['file_path']; ?>" target="_blank" class="btn btn-sm btn-outline-success ms-2">
                                                                <i class="fas fa-download me-1"></i><?php echo htmlspecialchars($submission['file_name']); ?>
                                                            </a>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>

                                                <?php if ($submission['submission_text']): ?>
                                                    <div class="submission-text mb-3">
                                                        <strong><i class="fas fa-comment me-2"></i>Comments:</strong>
                                                        <div class="mt-2 p-3 bg-light rounded"><?php echo nl2br(htmlspecialchars($submission['submission_text'])); ?></div>
                                                    </div>
                                                <?php endif; ?>

                                                <div class="d-grid">
                                                    <button class="btn btn-gradient-staff btn-modern" onclick="openGradeModal(<?php echo $submission['id']; ?>, '<?php echo htmlspecialchars($submission['assignment_title'], ENT_QUOTES); ?>', '<?php echo htmlspecialchars($submission['first_name'] . ' ' . $submission['last_name'], ENT_QUOTES); ?>')">
                                                        <i class="fas fa-star me-2"></i>Grade Submission
                                                    </button>
                                                </div>
                                    </div>
                                </div>
                            </div>


                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Graded Submissions Tab -->
            <div class="tab-pane fade" id="graded" role="tabpanel">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="mb-0"><i class="fas fa-star me-2"></i>Graded Submissions</h4>
                    <span class="badge bg-success fs-6" style="background: var(--success-gradient) !important; color: white !important; font-weight: 600;"><?php echo count($gradedSubmissions); ?> Graded</span>
                </div>

                <?php if (empty($gradedSubmissions)): ?>
                    <div class="empty-state" data-aos="fade-up">
                        <i class="fas fa-star text-warning"></i>
                        <h5>No graded submissions yet</h5>
                        <p>Once you grade student submissions, they will appear here with their scores and feedback.</p>
                    </div>
                <?php else: ?>
                    <!-- Graded Submissions Table -->
                    <div class="table-responsive" data-aos="fade-up">
                        <table class="table table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>Student</th>
                                    <th>Assignment</th>
                                    <th>Grade</th>
                                    <th>Submitted</th>
                                    <th>Graded</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($gradedSubmissions as $submission): ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-sm me-3">
                                                    <div class="avatar-initial bg-primary rounded-circle">
                                                        <?php echo strtoupper(substr($submission['first_name'], 0, 1) . substr($submission['last_name'], 0, 1)); ?>
                                                    </div>
                                                </div>
                                                <div>
                                                    <h6 class="mb-0"><?php echo htmlspecialchars($submission['first_name'] . ' ' . $submission['last_name']); ?></h6>
                                                    <small class="text-muted"><?php echo htmlspecialchars($submission['email']); ?></small>
                                                    <?php if ($submission['student_id']): ?>
                                                        <br><small class="text-muted">ID: <?php echo htmlspecialchars($submission['student_id']); ?></small>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <h6 class="mb-1"><?php echo htmlspecialchars($submission['assignment_title']); ?></h6>
                                            <?php if ($submission['file_name']): ?>
                                                <small class="text-muted">
                                                    <i class="fas fa-file me-1"></i><?php echo htmlspecialchars($submission['file_name']); ?>
                                                </small>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span class="badge bg-<?php echo $submission['grade'] >= 70 ? 'success' : ($submission['grade'] >= 50 ? 'warning' : 'danger'); ?> fs-6">
                                                <?php echo number_format($submission['grade'], 1); ?>%
                                            </span>
                                        </td>
                                        <td>
                                            <small class="text-muted">
                                                <?php echo formatDate($submission['submitted_at']); ?>
                                            </small>
                                        </td>
                                        <td>
                                            <small class="text-muted">
                                                <?php echo formatDate($submission['graded_at']); ?>
                                            </small>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <?php if ($submission['file_name']): ?>
                                                    <a href="../../uploads/assignments/<?php echo htmlspecialchars($submission['file_path']); ?>"
                                                       class="btn btn-outline-primary" target="_blank" title="Download File">
                                                        <i class="fas fa-download"></i>
                                                    </a>
                                                <?php endif; ?>
                                                <button class="btn btn-outline-secondary"
                                                        onclick="viewFeedback('<?php echo htmlspecialchars($submission['feedback'], ENT_QUOTES); ?>', '<?php echo htmlspecialchars($submission['first_name'] . ' ' . $submission['last_name'], ENT_QUOTES); ?>')"
                                                        title="View Feedback">
                                                    <i class="fas fa-comment"></i>
                                                </button>
                                                <button class="btn btn-outline-warning"
                                                        onclick="openGradeModal(<?php echo $submission['id']; ?>, '<?php echo htmlspecialchars($submission['assignment_title'], ENT_QUOTES); ?>', '<?php echo htmlspecialchars($submission['first_name'] . ' ' . $submission['last_name'], ENT_QUOTES); ?>', <?php echo $submission['grade']; ?>, '<?php echo htmlspecialchars($submission['feedback'], ENT_QUOTES); ?>')"
                                                        title="Edit Grade">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    </div>

    <!-- Create Assignment Modal -->
    <div class="modal fade" id="createAssignmentModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-plus me-2"></i>Create New Assignment</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="create_assignment">
                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                        
                        <div class="mb-3">
                            <label for="title" class="form-label">Assignment Title *</label>
                            <input type="text" class="form-control" id="title" name="title" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="description" class="form-label">Description *</label>
                            <textarea class="form-control" id="description" name="description" rows="5" required></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label for="due_date" class="form-label">Due Date *</label>
                            <input type="datetime-local" class="form-control" id="due_date" name="due_date" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="fas fa-times me-2"></i>Cancel
                        </button>
                        <button type="submit" class="btn btn-gradient-staff btn-modern">
                            <i class="fas fa-save me-2"></i>Create Assignment
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Grade Submission Modal -->
    <div class="modal fade" id="gradeModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Grade Submission</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" id="gradeForm">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="grade_submission">
                        <input type="hidden" name="submission_id" id="gradeSubmissionId">
                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">

                        <div class="mb-3">
                            <label class="form-label"><strong>Assignment:</strong></label>
                            <p id="gradeAssignmentTitle" class="text-muted"></p>
                        </div>

                        <div class="mb-3">
                            <label class="form-label"><strong>Student:</strong></label>
                            <p id="gradeStudentName" class="text-muted"></p>
                        </div>

                        <div class="mb-3">
                            <label for="gradeInput" class="form-label">Grade *</label>
                            <input type="number" class="form-control" id="gradeInput" name="grade" min="0" max="100" step="0.1" required>
                            <div class="form-text">Enter a grade between 0 and 100</div>
                        </div>

                        <div class="mb-3">
                            <label for="feedbackInput" class="form-label">Feedback</label>
                            <textarea class="form-control" id="feedbackInput" name="feedback" rows="4" placeholder="Provide feedback to the student..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Save Grade
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Feedback Modal -->
    <div class="modal fade" id="feedbackModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Feedback</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label"><strong>Student:</strong></label>
                        <p id="feedbackStudentName" class="text-muted"></p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label"><strong>Feedback:</strong></label>
                        <div id="feedbackContent" class="p-3 bg-light rounded"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <?php include '../../includes/portal_scripts.php'; ?>

    <script>

        function viewSubmissions(assignmentId) {
            // Switch to the submissions tab with smooth animation
            const submissionsTab = document.getElementById('submissions-tab');
            submissionsTab.click();

            // Scroll to top of content
            document.querySelector('.container').scrollIntoView({
                behavior: 'smooth'
            });
        }

        // Set minimum date to today for due date input
        document.addEventListener('DOMContentLoaded', function() {
            const dueDateInput = document.getElementById('due_date');
            if (dueDateInput) {
                dueDateInput.min = new Date().toISOString().slice(0, 16);
            }
        });

        // Add loading states to forms
        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', function() {
                const submitBtn = form.querySelector('button[type="submit"]');
                if (submitBtn) {
                    submitBtn.classList.add('loading');
                    submitBtn.disabled = true;
                }
            });
        });

        // Enhanced tab switching with animations
        document.querySelectorAll('[data-bs-toggle="tab"]').forEach(tab => {
            tab.addEventListener('shown.bs.tab', function() {
                // Refresh AOS animations for newly visible content
                AOS.refresh();
            });
        });

        // Open grade modal and populate with submission data
        function openGradeModal(submissionId, assignmentTitle, studentName, currentGrade = '', currentFeedback = '') {
            // Set the submission ID
            document.getElementById('gradeSubmissionId').value = submissionId;

            // Set the assignment title and student name
            document.getElementById('gradeAssignmentTitle').textContent = assignmentTitle;
            document.getElementById('gradeStudentName').textContent = studentName;

            // Set current values (for editing) or clear for new grading
            document.getElementById('gradeInput').value = currentGrade;
            document.getElementById('feedbackInput').value = currentFeedback;

            // Show the modal
            const modal = new bootstrap.Modal(document.getElementById('gradeModal'));
            modal.show();
        }

        // View feedback modal
        function viewFeedback(feedback, studentName) {
            document.getElementById('feedbackStudentName').textContent = studentName;
            document.getElementById('feedbackContent').innerHTML = feedback ? feedback.replace(/\n/g, '<br>') : '<em class="text-muted">No feedback provided</em>';

            const modal = new bootstrap.Modal(document.getElementById('feedbackModal'));
            modal.show();
        }

        // Delete assignment confirmation
        function confirmDeleteAssignment(assignmentId, assignmentTitle) {
            if (confirm(`Are you sure you want to delete the assignment "${assignmentTitle}"?\n\nThis action cannot be undone and will also delete all student submissions for this assignment.`)) {
                // Create a form to submit the delete request
                const form = document.createElement('form');
                form.method = 'POST';
                form.style.display = 'none';

                // Add CSRF token
                const csrfInput = document.createElement('input');
                csrfInput.type = 'hidden';
                csrfInput.name = 'csrf_token';
                csrfInput.value = '<?php echo generateCSRFToken(); ?>';
                form.appendChild(csrfInput);

                // Add action
                const actionInput = document.createElement('input');
                actionInput.type = 'hidden';
                actionInput.name = 'action';
                actionInput.value = 'delete_assignment';
                form.appendChild(actionInput);

                // Add assignment ID
                const idInput = document.createElement('input');
                idInput.type = 'hidden';
                idInput.name = 'assignment_id';
                idInput.value = assignmentId;
                form.appendChild(idInput);

                // Submit the form
                document.body.appendChild(form);
                form.submit();
            }
        }

        // Handle tab switching from URL parameters
        document.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            const tab = urlParams.get('tab');

            console.log('URL tab parameter:', tab); // Debug log

            if (tab === 'pending' || tab === 'submissions') {
                console.log('Activating submissions tab'); // Debug log
                activateTab('submissions-tab', 'submissions');
            } else if (tab === 'graded') {
                console.log('Activating graded tab'); // Debug log
                activateTab('graded-tab', 'graded');
            }
        });

        function activateTab(tabId, paneId) {
            console.log('Activating tab:', tabId, 'pane:', paneId); // Debug log

            // Use Bootstrap's tab API for proper activation
            const targetTab = document.getElementById(tabId);
            const targetPane = document.getElementById(paneId);

            console.log('Target tab found:', !!targetTab, 'Target pane found:', !!targetPane); // Debug log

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

                console.log('Tab activated successfully'); // Debug log
            } else {
                console.error('Tab or pane not found:', tabId, paneId); // Debug log
            }
        }
    </script>
</body>
</html>
