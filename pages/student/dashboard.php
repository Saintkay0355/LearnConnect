<?php
require_once '../../includes/config.php';
require_once '../../includes/auth.php';

// Check if fees functions exist
if (file_exists('../../includes/fees_functions.php')) {
    require_once '../../includes/fees_functions.php';
}

// Require student login
requireRole('student');

// Get dashboard statistics
try {
    // Count unread messages
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM private_messages WHERE receiver_id = ? AND is_read = 0 AND is_deleted_by_receiver = 0");
    $stmt->execute([$_SESSION['user_id']]);
    $unreadMessages = $stmt->fetch()['count'];
    
    // Count pending assignments
    $stmt = $pdo->prepare("
        SELECT COUNT(*) as count 
        FROM assignments a 
        LEFT JOIN assignment_submissions s ON a.id = s.assignment_id AND s.student_id = ?
        WHERE a.is_active = 1 AND a.due_date > NOW() AND s.id IS NULL
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $pendingAssignments = $stmt->fetch()['count'];
    
    // Count forum topics in student and general categories
    $stmt = $pdo->prepare("
        SELECT COUNT(*) as count 
        FROM forum_topics ft 
        JOIN forum_categories fc ON ft.category_id = fc.id 
        WHERE fc.access_level IN ('student', 'general')
    ");
    $stmt->execute();
    $forumTopics = $stmt->fetch()['count'];
    
    // Get recent assignments
    $stmt = $pdo->prepare("
        SELECT a.*, u.first_name, u.last_name,
               CASE WHEN s.id IS NOT NULL THEN 'submitted' ELSE 'pending' END as status
        FROM assignments a 
        JOIN users u ON a.staff_id = u.id
        LEFT JOIN assignment_submissions s ON a.id = s.assignment_id AND s.student_id = ?
        WHERE a.is_active = 1 AND a.due_date > NOW()
        ORDER BY a.due_date ASC 
        LIMIT 5
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $recentAssignments = $stmt->fetchAll();
    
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

    // Get fee information if fees system is available
    $feeBalance = 0;
    $totalFees = 0;
    $totalPaid = 0;
    if (function_exists('getStudentFeeStatus')) {
        try {
            $currentSessionTerm = getCurrentSessionAndTerm();
            if ($currentSessionTerm) {
                $feeAssignments = getStudentFeeStatus($_SESSION['user_id'], $currentSessionTerm['session_id'], $currentSessionTerm['term_id']);
                $totalFees = array_sum(array_column($feeAssignments, 'amount')) - array_sum(array_column($feeAssignments, 'discount_amount'));
                $totalPaid = array_sum(array_column($feeAssignments, 'amount_paid'));
                $feeBalance = array_sum(array_column($feeAssignments, 'balance'));
            }
        } catch (Exception $e) {
            // Fees system not available or error occurred
            error_log("Fee system error: " . $e->getMessage());
        }
    }

} catch (PDOException $e) {
    error_log("Dashboard error: " . $e->getMessage());
    $unreadMessages = $pendingAssignments = $forumTopics = 0;
    $recentAssignments = $recentMessages = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard | LearnConnect Portal</title>

    <?php include '../../includes/portal_styles.php'; ?>

    <!-- Page-specific styles -->
    <style>
        /* Dashboard badge styling for better visibility */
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

        .badge.bg-primary {
            background: var(--primary-gradient) !important;
            color: white !important;
            font-weight: 600;
        }

        /* Card hover effects */
        .card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
            transition: all 0.3s ease;
        }
    </style>
</head>
<body data-bs-spy="scroll" data-bs-target="#navbarNav">
    <?php include '../../includes/student_navbar.php'; ?>

    <!-- Header -->
    <div class="dashboard-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8" data-aos="fade-right">
                    <h1 class="dashboard-title">Welcome back, <?php echo $_SESSION['first_name']; ?>!</h1>
                    <p class="dashboard-subtitle">Here's what's happening in your academic world today.</p>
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
                    <div class="stats-icon" style="background: linear-gradient(135deg, #FBBF24, #D97706); color: var(--white);">
                        <i class="fas fa-file-alt"></i>
                    </div>
                    <div class="stats-number"><?php echo $pendingAssignments; ?></div>
                    <div class="stats-label">Pending Assignments</div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6" data-aos="zoom-in" data-aos-delay="300">
                <div class="stats-card">
                    <div class="stats-icon" style="background: linear-gradient(135deg, #6EE7B7, #10B981); color: var(--white);">
                        <i class="fas fa-comments"></i>
                    </div>
                    <div class="stats-number"><?php echo $forumTopics; ?></div>
                    <div class="stats-label">Forum Topics</div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6" data-aos="zoom-in" data-aos-delay="400">
                <div class="stats-card">
                    <div class="stats-icon" style="background: linear-gradient(135deg, #F87171, #DC2626); color: var(--white);">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                    <div class="stats-number">₦<?php echo number_format($feeBalance, 0); ?></div>
                    <div class="stats-label">Fee Balance</div>
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="row g-4">
            <div class="col-lg-6" data-aos="fade-up">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5><i class="fas fa-file-alt me-2 text-primary"></i>Recent Assignments</h5>
                        <a href="assignments.php" class="btn btn-sm btn-outline-primary">View All</a>
                    </div>
                    <div class="card-body p-0">
                        <?php if (empty($recentAssignments)): ?>
                            <div class="empty-state">
                                <i class="fas fa-file-alt"></i>
                                <p>No pending assignments</p>
                            </div>
                        <?php else: ?>
                            <ul class="list-group list-group-flush">
                                <?php foreach ($recentAssignments as $assignment): ?>
                                    <li class="list-group-item">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <h6 class="mb-1 font-weight-semibold"><?php echo htmlspecialchars($assignment['title']); ?></h6>
                                                <p class="mb-1 text-muted small">
                                                    By: <?php echo htmlspecialchars($assignment['first_name'] . ' ' . $assignment['last_name']); ?>
                                                </p>
                                                <small class="text-muted">Due: <?php echo formatDate($assignment['due_date']); ?></small>
                                            </div>
                                            <span class="badge bg-<?php echo $assignment['status'] === 'submitted' ? 'success' : 'warning'; ?>">
                                                <?php echo ucfirst($assignment['status']); ?>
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
                                <a href="messages.php?action=compose" class="btn btn-outline-primary w-100 py-3">
                                    <i class="fas fa-paper-plane fa-lg me-2"></i>Send Message
                                </a>
                            </div>
                            <div class="col-md-3 col-sm-6">
                                <a href="fees.php" class="btn btn-outline-danger w-100 py-3">
                                    <i class="fas fa-money-bill-wave fa-lg me-2"></i>Pay School Fees
                                </a>
                            </div>
                            <div class="col-md-3 col-sm-6">
                                <a href="forum.php" class="btn btn-outline-success w-100 py-3">
                                    <i class="fas fa-comments fa-lg me-2"></i>Join Discussion
                                </a>
                            </div>
                            <div class="col-md-3 col-sm-6">
                                <a href="assignments.php" class="btn btn-outline-warning w-100 py-3">
                                    <i class="fas fa-upload fa-lg me-2"></i>Submit Assignment
                                </a>
                            </div>
                        </div>
                        <div class="row g-3 mt-2">
                            <div class="col-md-6 col-sm-6">
                                <a href="profile.php" class="btn btn-outline-info w-100 py-3">
                                    <i class="fas fa-user-edit fa-lg me-2"></i>Update Profile
                                </a>
                            </div>
                            <div class="col-md-6 col-sm-6">
                                <a href="grades.php" class="btn btn-outline-secondary w-100 py-3">
                                    <i class="fas fa-chart-line fa-lg me-2"></i>View Grades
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
