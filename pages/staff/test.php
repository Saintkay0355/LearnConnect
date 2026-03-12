```php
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

    <!-- Additional Custom CSS -->
    <style>
        :root {
            --primary: #1E40AF;
            --accent: #8B5CF6;
            --success: #10B981;
            --warning: #F59E0B;
            --danger: #EF4444;
            --light: #F8FAFC;
            --dark: #1F2937;
            --background: #111827;
            --white: #FFFFFF;
            --text-muted: #9CA3AF;
            --font-primary: 'Inter', sans-serif;
            --font-secondary: 'Poppins', sans-serif;
        }

        body {
            font-family: var(--font-primary);
            background-color: var(--background);
            color: var(--light);
            line-height: 1.6;
        }

        /* Navbar */
        .navbar {
            background: var(--dark);
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.3);
            padding: 1.5rem 0;
        }

        .navbar-brand {
            font-family: var(--font-secondary);
            font-size: 2rem;
            font-weight: 700;
            color: var(--white);
            transition: color 0.3s ease, transform 0.3s ease;
        }

        .navbar-brand:hover {
            color: var(--accent);
            transform: scale(1.05);
        }

        .nav-link {
            font-family: var(--font-secondary);
            font-size: 1.3rem;
            font-weight: 500;
            color: var(--white);
            padding: 0.75rem 1.5rem;
            position: relative;
            transition: all 0.3s ease;
        }

        .nav-link:hover, .nav-link.active {
            color: var(--accent);
            transform: translateY(-2px);
        }

        .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 4px;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            background: linear-gradient(90deg, var(--primary), var(--accent));
            transition: width 0.3s ease;
        }

        .nav-link:hover::after, .nav-link.active::after {
            width: 80%;
        }

        .dropdown-menu {
            background: var(--dark);
            border: none;
            border-radius: 1rem;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
            padding: 1rem 0;
            min-width: 240px;
        }

        .dropdown-item {
            font-size: 1.1rem;
            color: var(--white);
            padding: 0.75rem 2rem;
            transition: all 0.3s ease;
        }

        .dropdown-item:hover {
            background: var(--accent);
            color: var(--white);
            padding-left: 2.5rem;
        }

        /* Header */
        .dashboard-header {
            background: linear-gradient(135deg, var(--primary), var(--accent));
            color: var(--white);
            padding: 4.5rem 0;
            border-radius: 0 0 2rem 2rem;
            position: relative;
            overflow: hidden;
        }

        .dashboard-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('data:image/svg+xml,%3Csvg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"%3E%3Cpath fill="%23ffffff" fill-opacity="0.2" d="M0,192L48,181.3C96,171,192,149,288,144C384,139,480,149,576,176C672,203,768,245,864,245.3C960,245,1056,203,1152,176C1248,149,1344,139,1392,133.3L1440,128L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"%3E%3C/path%3E%3C/svg%3E') no-repeat bottom;
            opacity: 0.25;
        }

        .dashboard-title {
            font-family: var(--font-secondary);
            font-size: 3.25rem;
            font-weight: 700;
            letter-spacing: -0.03em;
        }

        .dashboard-subtitle {
            font-size: 1.3rem;
            font-weight: 400;
            opacity: 0.9;
        }

        /* Stats Cards */
        .stats-card {
            background: var(--white);
            border-radius: 1rem;
            padding: 2rem;
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.2);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .stats-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 10px 24px rgba(0, 0, 0, 0.3);
        }

        .stats-icon {
            width: 4.5rem;
            height: 4.5rem;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.25rem;
            margin-bottom: 1.5rem;
            transition: transform 0.4s ease, box-shadow 0.3s ease;
        }

        .stats-card:hover .stats-icon {
            transform: scale(1.1);
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.2);
        }

        .stats-number {
            font-family: var(--font-secondary);
            font-size: 3rem;
            font-weight: 700;
            color: var(--dark);
        }

        .stats-label {
            font-size: 1rem;
            font-weight: 500;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.1em;
        }

        /* Cards */
        .card {
            background: var(--white);
            border: none;
            border-radius: 1rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            transition: all 0.3s ease;
        }

        .card:hover {
            transform: translateY(-6px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
        }

        .card-header {
            background: var(--white);
            border-bottom: none;
            padding: 1.75rem;
            font-family: var(--font-secondary);
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--dark);
        }

        .list-group-item {
            background: var(--white);
            border: none;
            padding: 1.5rem 1.75rem;
            color: var(--dark);
            transition: all 0.3s ease;
        }

        .list-group-item:hover {
            background: var(--light);
            cursor: pointer;
        }

        /* Quick Actions Card */
        .quick-actions-card {
            background: var(--card-bg);
            border-radius: 1rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            transition: all 0.3s ease;
        }

        .quick-actions-card .card-header {
            background: var(--card-bg);
            color: var(--light);
        }

        /* Buttons */
        .btn {
            border-radius: 0.75rem;
            font-family: var(--font-secondary);
            font-weight: 500;
            padding: 0.85rem 1.75rem;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            transition: all 0.3s ease;
        }

        .btn:hover {
            transform: translateY(-4px);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.3);
        }

        .btn-outline-primary {
            border-color: var(--accent);
            color: var(--accent);
        }

        .btn-outline-primary:hover {
            background: var(--accent);
            color: var(--white);
        }

        .btn-outline-success:hover {
            background: var(--success);
            color: var(--white);
        }

        .btn-outline-warning:hover {
            background: var(--warning);
            color: var(--white);
        }

        .btn-outline-info:hover {
            background: var(--primary);
            color: var(--white);
        }

        /* Badges */
        .badge {
            border-radius: 0.5rem;
            padding: 0.5rem 1rem;
            font-size: 0.95rem;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        /* Empty States */
        .empty-state {
            padding: 3rem;
            text-align: center;
            color: var(--text-muted);
        }

        .empty-state i {
            font-size: 4rem;
            margin-bottom: 1.5rem;
            opacity: 0.6;
        }

        /* Animations */
        [data-aos] {
            transition-duration: 800ms;
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: var(--background);
        }

        ::-webkit-scrollbar-thumb {
            background: var(--accent);
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--primary);
        }
    </style>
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

    <script>
            offset: 120
        });

        // Animate stats numbers
        function animateValue(element, start, end, duration) {
            let startTimestamp = null;
            const step = (timestamp) => {
                if (!startTimestamp) startTimestamp = timestamp;
                const progress = Math.min((timestamp - startTimestamp) / duration, 1);
                element.textContent = Math.floor(progress * (end - start) + start);
                if (progress < 1) {
                    window.requestAnimationFrame(step);
                }
            };
            window.requestAnimationFrame(step);
        }

        document.querySelectorAll('.stats-number').forEach(element => {
            const value = parseInt(element.textContent);
            element.textContent = '0';
            animateValue(element, 0, value, 2000);
        });

        // Card and button interactions
        document.querySelectorAll('.stats-card, .list-group-item, .btn').forEach(item => {
            item.addEventListener('click', () => {
                item.style.transform = 'scale(0.97)';
                setTimeout(() => {
                    item.style.transform = 'scale(1)';
                }, 150);
            });
        });

        // Hover effect for navbar links
        document.querySelectorAll('.nav-link').forEach(link => {
            link.addEventListener('mouseenter', () => {
                link.style.transition = 'all 0.3s ease';
            });
            link.addEventListener('click', (e) => {
                const href = link.getAttribute('href');
                if (href !== '#') {
                    e.preventDefault();
                    window.location.href = href;
                }
            });
        });

        // Tooltip initialization
        const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
        const tooltipList = [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl));
    </script>
</body>
</html>
```