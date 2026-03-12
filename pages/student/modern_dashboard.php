<?php
require_once '../../includes/config.php';
require_once '../../includes/auth.php';

// Require student login
requireRole('student');

// Get dashboard statistics
try {
    // Count unread messages
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM private_messages WHERE receiver_id = ? AND is_read = 0 AND is_deleted_by_receiver = 0");
    $stmt->execute([$_SESSION['user_id']]);
    $unreadMessages = $stmt->fetch()['count'];
    
    // Count available assignments
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM assignments WHERE is_active = 1 AND due_date >= CURDATE()");
    $stmt->execute();
    $availableAssignments = $stmt->fetch()['count'];
    
    // Count submitted assignments
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM assignment_submissions WHERE student_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $submittedAssignments = $stmt->fetch()['count'];
    
    // Count graded assignments
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM assignment_submissions WHERE student_id = ? AND grade IS NOT NULL");
    $stmt->execute([$_SESSION['user_id']]);
    $gradedAssignments = $stmt->fetch()['count'];
    
} catch (PDOException $e) {
    error_log("Student Dashboard error: " . $e->getMessage());
    $unreadMessages = $availableAssignments = $submittedAssignments = $gradedAssignments = 0;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard | LearnConnect Portal</title>

    <?php include '../../includes/portal_styles.php'; ?>

    <style>
        :root {
            --primary: #3b82f6;
            --primary-dark: #2563eb;
            --secondary: #06b6d4;
            --accent: #8b5cf6;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --dark: #1f2937;
            --light: #f8fafc;
            --white: #ffffff;
            --gray-100: #f3f4f6;
            --gray-200: #e5e7eb;
            --gray-300: #d1d5db;
            --gray-400: #9ca3af;
            --gray-500: #6b7280;
            --gray-600: #4b5563;
            --gray-700: #374151;
            --gray-800: #1f2937;
            --gray-900: #111827;
            
            --font-primary: 'Inter', sans-serif;
            --font-secondary: 'Poppins', sans-serif;
            
            --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
            --shadow: 0 1px 3px 0 rgb(0 0 0 / 0.1), 0 1px 2px -1px rgb(0 0 0 / 0.1);
            --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
            --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);
            --shadow-xl: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1);
            
            --border-radius: 0.75rem;
            --border-radius-lg: 1rem;
            --border-radius-xl: 1.5rem;
            
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: var(--font-primary);
            background: linear-gradient(135deg, #3b82f6 0%, #06b6d4 100%);
            min-height: 100vh;
            color: var(--gray-800);
            line-height: 1.6;
        }

        /* Modern Navbar */
        .modern-navbar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            padding: 1rem 0;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: var(--shadow-lg);
        }

        .navbar-brand {
            font-family: var(--font-secondary);
            font-size: 1.75rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-decoration: none;
        }

        .navbar-brand i {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-right: 0.5rem;
        }

        .nav-pills .nav-link {
            border-radius: var(--border-radius);
            padding: 0.75rem 1.5rem;
            margin: 0 0.25rem;
            font-weight: 500;
            color: var(--gray-600);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .nav-pills .nav-link:hover,
        .nav-pills .nav-link.active {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: var(--white);
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        .nav-pills .nav-link i {
            margin-right: 0.5rem;
        }

        .user-dropdown {
            background: var(--white);
            border-radius: var(--border-radius-lg);
            padding: 0.5rem 1rem;
            box-shadow: var(--shadow);
            border: 1px solid var(--gray-200);
            transition: var(--transition);
        }

        .user-dropdown:hover {
            box-shadow: var(--shadow-lg);
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            font-weight: 600;
            margin-right: 0.75rem;
        }

        /* Dashboard Content */
        .dashboard-container {
            padding: 3rem 0;
        }

        .welcome-section {
            text-align: center;
            margin-bottom: 3rem;
            color: var(--white);
        }

        .welcome-section h1 {
            font-family: var(--font-secondary);
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 1rem;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .welcome-section p {
            font-size: 1.25rem;
            opacity: 0.9;
            margin-bottom: 0;
        }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .stat-card {
            background: var(--white);
            border-radius: var(--border-radius-xl);
            padding: 2.5rem;
            box-shadow: var(--shadow-xl);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, var(--primary) 0%, var(--secondary) 100%);
        }

        .stat-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: var(--shadow-xl);
        }

        .stat-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1.5rem;
        }

        .stat-icon {
            width: 80px;
            height: 80px;
            border-radius: var(--border-radius-lg);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: var(--white);
            position: relative;
        }

        .stat-icon::before {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: inherit;
            background: inherit;
            opacity: 0.1;
            transform: scale(1.2);
        }

        .stat-number {
            font-size: 3rem;
            font-weight: 800;
            color: var(--gray-800);
            line-height: 1;
            margin-bottom: 0.5rem;
        }

        .stat-label {
            font-size: 1.1rem;
            color: var(--gray-500);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .stat-trend {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-top: 1rem;
            font-size: 0.9rem;
            font-weight: 500;
        }

        .trend-up {
            color: var(--success);
        }

        .trend-down {
            color: var(--danger);
        }

        /* Quick Actions */
        .quick-actions {
            background: var(--white);
            border-radius: var(--border-radius-xl);
            padding: 2.5rem;
            box-shadow: var(--shadow-xl);
            margin-bottom: 2rem;
        }

        .quick-actions h3 {
            font-family: var(--font-secondary);
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--gray-800);
            margin-bottom: 2rem;
            text-align: center;
        }

        .actions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
        }

        .action-btn {
            background: var(--white);
            border: 2px solid var(--gray-200);
            border-radius: var(--border-radius-lg);
            padding: 2rem;
            text-decoration: none;
            color: var(--gray-700);
            transition: var(--transition);
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 1rem;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .action-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
            transition: var(--transition);
        }

        .action-btn:hover {
            border-color: var(--primary);
            color: var(--primary);
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }

        .action-btn:hover::before {
            left: 100%;
        }

        .action-icon {
            width: 80px;
            height: 80px;
            border-radius: var(--border-radius-lg);
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: var(--white);
            transition: var(--transition);
        }

        .action-btn:hover .action-icon {
            transform: scale(1.1) rotate(5deg);
        }

        .action-label {
            font-weight: 600;
            font-size: 1.1rem;
        }

        .action-desc {
            font-size: 0.9rem;
            color: var(--gray-500);
            margin: 0;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .welcome-section h1 {
                font-size: 2rem;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
                gap: 1rem;
            }
            
            .stat-card {
                padding: 1.5rem;
            }
            
            .actions-grid {
                grid-template-columns: 1fr;
            }
            
            .nav-pills {
                flex-direction: column;
                gap: 0.5rem;
            }
        }

        /* Animations */
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }

        .floating {
            animation: float 3s ease-in-out infinite;
        }

        /* Badge */
        .nav-badge {
            position: absolute;
            top: -8px;
            right: -8px;
            background: var(--danger);
            color: var(--white);
            font-size: 0.7rem;
            padding: 0.2rem 0.4rem;
            border-radius: 50px;
            min-width: 18px;
            text-align: center;
        }
    </style>
</head>
<body data-bs-spy="scroll" data-bs-target="#navbarNav">
    <?php include '../../includes/student_navbar.php'; ?>

    <!-- Dashboard Content -->
    <div class="dashboard-container">
        <div class="container">
            <!-- Welcome Section -->
            <div class="welcome-section" data-aos="fade-down">
                <h1 class="floating">Welcome back, <?php echo htmlspecialchars($_SESSION['first_name']); ?>!</h1>
                <p><?php echo date('l, F j, Y'); ?> • Ready to learn something amazing today?</p>
            </div>

            <!-- Stats Grid -->
            <div class="stats-grid">
                <div class="stat-card" data-aos="fade-up" data-aos-delay="100">
                    <div class="stat-header">
                        <div>
                            <div class="stat-number"><?php echo $unreadMessages; ?></div>
                            <div class="stat-label">Unread Messages</div>
                        </div>
                        <div class="stat-icon" style="background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);">
                            <i class="fas fa-envelope"></i>
                        </div>
                    </div>
                    <div class="stat-trend trend-up">
                        <i class="fas fa-arrow-up"></i>
                        <span>New communications</span>
                    </div>
                </div>

                <div class="stat-card" data-aos="fade-up" data-aos-delay="200">
                    <div class="stat-header">
                        <div>
                            <div class="stat-number"><?php echo $availableAssignments; ?></div>
                            <div class="stat-label">Available Assignments</div>
                        </div>
                        <div class="stat-icon" style="background: linear-gradient(135deg, #10b981 0%, #047857 100%);">
                            <i class="fas fa-tasks"></i>
                        </div>
                    </div>
                    <div class="stat-trend trend-up">
                        <i class="fas fa-arrow-up"></i>
                        <span>Ready to complete</span>
                    </div>
                </div>

                <div class="stat-card" data-aos="fade-up" data-aos-delay="300">
                    <div class="stat-header">
                        <div>
                            <div class="stat-number"><?php echo $submittedAssignments; ?></div>
                            <div class="stat-label">Submitted Work</div>
                        </div>
                        <div class="stat-icon" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);">
                            <i class="fas fa-upload"></i>
                        </div>
                    </div>
                    <div class="stat-trend trend-up">
                        <i class="fas fa-arrow-up"></i>
                        <span>Assignments completed</span>
                    </div>
                </div>

                <div class="stat-card" data-aos="fade-up" data-aos-delay="400">
                    <div class="stat-header">
                        <div>
                            <div class="stat-number"><?php echo $gradedAssignments; ?></div>
                            <div class="stat-label">Graded Work</div>
                        </div>
                        <div class="stat-icon" style="background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);">
                            <i class="fas fa-star"></i>
                        </div>
                    </div>
                    <div class="stat-trend trend-up">
                        <i class="fas fa-arrow-up"></i>
                        <span>Feedback received</span>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="quick-actions" data-aos="fade-up" data-aos-delay="500">
                <h3>Quick Actions</h3>
                <div class="actions-grid">
                    <a href="assignments.php" class="action-btn">
                        <div class="action-icon">
                            <i class="fas fa-tasks"></i>
                        </div>
                        <div class="action-label">View Assignments</div>
                        <p class="action-desc">Check your current tasks</p>
                    </a>
                    
                    <a href="messages.php" class="action-btn">
                        <div class="action-icon">
                            <i class="fas fa-paper-plane"></i>
                        </div>
                        <div class="action-label">Send Message</div>
                        <p class="action-desc">Contact your instructors</p>
                    </a>
                    
                    <a href="assignments.php?tab=graded" class="action-btn">
                        <div class="action-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <div class="action-label">View Grades</div>
                        <p class="action-desc">Check your progress</p>
                    </a>
                    
                    <a href="forum.php" class="action-btn">
                        <div class="action-icon">
                            <i class="fas fa-comments"></i>
                        </div>
                        <div class="action-label">Join Discussion</div>
                        <p class="action-desc">Connect with classmates</p>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <?php include '../../includes/portal_scripts.php'; ?>

    <script>
            offset: 50
        });

        // Add dynamic hover effects
        document.querySelectorAll('.stat-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-10px) scale(1.02)';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0) scale(1)';
            });
        });

        // Add ripple effect to action buttons
        document.querySelectorAll('.action-btn').forEach(btn => {
            btn.addEventListener('click', function(e) {
                const ripple = document.createElement('span');
                const rect = this.getBoundingClientRect();
                const size = Math.max(rect.width, rect.height);
                const x = e.clientX - rect.left - size / 2;
                const y = e.clientY - rect.top - size / 2;
                
                ripple.style.width = ripple.style.height = size + 'px';
                ripple.style.left = x + 'px';
                ripple.style.top = y + 'px';
                ripple.classList.add('ripple');
                
                this.appendChild(ripple);
                
                setTimeout(() => {
                    ripple.remove();
                }, 600);
            });
        });

        // Add floating animation to welcome text
        const welcomeText = document.querySelector('.floating');
        if (welcomeText) {
            setInterval(() => {
                welcomeText.style.transform = 'translateY(-5px)';
                setTimeout(() => {
                    welcomeText.style.transform = 'translateY(0)';
                }, 1500);
            }, 3000);
        }
    </script>
</body>
</html>
