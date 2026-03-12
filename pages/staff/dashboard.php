<?php
require_once '../../includes/config.php';
require_once '../../includes/auth.php';

// Require staff login
requireRole('staff');

// Get dashboard statistics
try {
    // Count unread messages
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM private_messages WHERE receiver_id = ? AND is_read = 0 AND is_deleted_by_receiver = 0");
    $stmt->execute([$_SESSION['user_id']]);
    $unreadMessages = $stmt->fetch()['count'];
    
    // Count active assignments
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM assignments WHERE staff_id = ? AND is_active = 1");
    $stmt->execute([$_SESSION['user_id']]);
    $activeAssignments = $stmt->fetch()['count'];
    
    // Count pending submissions (ungraded)
    $stmt = $pdo->prepare("
        SELECT COUNT(*) as count 
        FROM assignment_submissions s 
        JOIN assignments a ON s.assignment_id = a.id 
        WHERE a.staff_id = ? AND s.grade IS NULL
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $pendingSubmissions = $stmt->fetch()['count'];
    
    // Count total students
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM users WHERE role = 'student' AND is_active = 1");
    $stmt->execute();
    $totalStudents = $stmt->fetch()['count'];
    
    // Get recent submissions
    $stmt = $pdo->prepare("
        SELECT s.*, a.title as assignment_title, u.first_name, u.last_name, u.student_id
        FROM assignment_submissions s 
        JOIN assignments a ON s.assignment_id = a.id 
        JOIN users u ON s.student_id = u.id 
        WHERE a.staff_id = ?
        ORDER BY s.submitted_at DESC 
        LIMIT 5
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $recentSubmissions = $stmt->fetchAll();
    
    // Get recent messages
    $stmt = $pdo->prepare("
        SELECT pm.*, u.first_name, u.last_name 
        FROM private_messages pm 
        JOIN users u ON pm.sender_id = u.id 
        WHERE pm.receiver_id = ? AND pm.is_deleted_by_receiver = 0
        ORDER BY pm.created_at DESC 
        LIMIT 5
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $recentMessages = $stmt->fetchAll();
    
} catch (PDOException $e) {
    error_log("Staff Dashboard error: " . $e->getMessage());
    $unreadMessages = $activeAssignments = $pendingSubmissions = $totalStudents = 0;
    $recentSubmissions = $recentMessages = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Dashboard | LearnConnect Portal</title>

    <?php include '../../includes/portal_styles.php'; ?>
</head>
<body data-bs-spy="scroll" data-bs-target="#navbarNav">
    <?php include '../../includes/staff_navbar.php'; ?>

    <!-- Header -->
    <div class="dashboard-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8" data-aos="fade-right">
                    <h1 class="dashboard-title">Welcome, Dr. <?php echo $_SESSION['last_name']; ?>!</h1>
                    <p class="dashboard-subtitle">Effortlessly manage your courses and student interactions.</p>
                </div>
                <div class="col-md-4 text-md-end" data-aos="fade-left">
                    <div class="text-white">
                        <i class="fas fa-calendar-alt me-2"></i><?php echo date('l, F j, Y'); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Content -->
    <div class="container my-5">
        <!-- Stats Cards -->
        <div class="row g-4 mb-5">
            <div class="col-md-3 col-sm-6" data-aos="zoom-in" data-aos-delay="100">
                <div class="stats-card">
                    <div class="stats-icon" style="background: linear-gradient(135deg, #93C5FD, #1E40AF); color: var(--white);">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="stats-number"><?php echo $unreadMessages; ?></div>
                    <div class="stats-label">Unread Messages</div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6" data-aos="zoom-in" data-aos-delay="200">
                <div class="stats-card">
                    <div class="stats-icon" style="background: linear-gradient(135deg, #6EE7B7, #10B981); color: var(--white);">
                        <i class="fas fa-file-alt"></i>
                    </div>
                    <div class="stats-number"><?php echo $activeAssignments; ?></div>
                    <div class="stats-label">Active Assignments</div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6" data-aos="zoom-in" data-aos-delay="300">
                <div class="stats-card">
                    <div class="stats-icon" style="background: linear-gradient(135deg, #FBBF24, #D97706); color: var(--white);">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="stats-number"><?php echo $pendingSubmissions; ?></div>
                    <div class="stats-label">Pending Reviews</div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6" data-aos="zoom-in" data-aos-delay="400">
                <div class="stats-card">
                    <div class="stats-icon" style="background: linear-gradient(135deg, #C4B5FD, #8B5CF6); color: var(--white);">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stats-number"><?php echo $totalStudents; ?></div>
                    <div class="stats-label">Total Students</div>
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="row g-4">
            <div class="col-lg-6" data-aos="fade-up">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5><i class="fas fa-file-upload me-2 text-primary"></i>Recent Submissions</h5>
                        <a href="assignments.php" class="btn btn-sm btn-outline-primary">View All</a>
                    </div>
                    <div class="card-body p-0">
                        <?php if (empty($recentSubmissions)): ?>
                            <div class="empty-state">
                                <i class="fas fa-file-upload"></i>
                                <p>No recent submissions</p>
                            </div>
                        <?php else: ?>
                            <ul class="list-group list-group-flush">
                                <?php foreach ($recentSubmissions as $submission): ?>
                                    <li class="list-group-item">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <h6 class="mb-1 font-weight-semibold"><?php echo htmlspecialchars($submission['assignment_title']); ?></h6>
                                                <p class="mb-1 text-muted small">
                                                    By: <?php echo htmlspecialchars($submission['first_name'] . ' ' . $submission['last_name']); ?>
                                                    <?php if ($submission['student_id']): ?>
                                                        (<?php echo htmlspecialchars($submission['student_id']); ?>)
                                                    <?php endif; ?>
                                                </p>
                                                <small class="text-muted">Submitted: <?php echo timeAgo($submission['submitted_at']); ?></small>
                                            </div>
                                            <span class="badge bg-<?php echo $submission['grade'] ? 'success' : 'warning'; ?>">
                                                <?php echo $submission['grade'] ? 'Graded' : 'Pending'; ?>
                                            </span>
                                        </div>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5><i class="fas fa-envelope me-2 text-primary"></i>Recent Messages</h5>
                        <a href="messages.php" class="btn btn-sm btn-outline-primary">View All</a>
                    </div>
                    <div class="card-body p-0">
                        <?php if (empty($recentMessages)): ?>
                            <div class="empty-state">
                                <i class="fas fa-envelope"></i>
                                <p>No recent messages</p>
                            </div>
                        <?php else: ?>
                            <ul class="list-group list-group-flush">
                                <?php foreach ($recentMessages as $message): ?>
                                    <li class="list-group-item">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <h6 class="mb-1 font-weight-semibold"><?php echo htmlspecialchars($message['subject']); ?></h6>
                                                <p class="mb-1 text-muted small">
                                                    From: <?php echo htmlspecialchars($message['first_name'] . ' ' . $message['last_name']); ?>
                                                </p>
                                                <small class="text-muted"><?php echo timeAgo($message['created_at']); ?></small>
                                            </div>
                                            <?php if (!$message['is_read']): ?>
                                                <span class="badge bg-primary">New</span>
                                            <?php endif; ?>
                                        </div>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="row mt-5 g-4">
            <div class="col-12" data-aos="fade-up">
                <div class="quick-actions-card">
                    <div class="card-header">
                        <h5><i class="fas fa-bolt me-2 text-accent"></i>Quick Actions</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-3 col-sm-6">
                                <a href="assignments.php?action=create" class="btn btn-outline-primary w-100 py-3">
                                    <i class="fas fa-plus fa-lg me-2"></i>Create Assignment
                                </a>
                            </div>
                            <div class="col-md-3 col-sm-6">
                                <a href="messages.php?action=compose" class="btn btn-outline-success w-100 py-3">
                                    <i class="fas fa-paper-plane fa-lg me-2"></i>Send Message
                                </a>
                            </div>
                            <div class="col-md-3 col-sm-6">
                                <a href="assignments.php?tab=submissions" class="btn btn-outline-warning w-100 py-3">
                                    <i class="fas fa-check fa-lg me-2"></i>Grade Submissions
                                </a>
                            </div>
                            <div class="col-md-3 col-sm-6">
                                <a href="forum.php" class="btn btn-outline-info w-100 py-3">
                                    <i class="fas fa-comments fa-lg me-2"></i>Staff Discussion
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include '../../includes/portal_scripts.php'; ?>
</body>
</html>
