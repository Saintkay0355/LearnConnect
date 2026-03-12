<?php
session_start();
require_once '../includes/config.php';
require_once '../includes/admin_auth.php';
require_once '../includes/fees_functions.php';

// Require admin access
requireAdmin();

$success = '';
$error = '';

// Get filter parameters
$classFilter = $_GET['class'] ?? 'all';
$statusFilter = $_GET['status'] ?? 'all';
$searchTerm = $_GET['search'] ?? '';

// Get current session and term
$currentSessionTerm = getCurrentSessionAndTerm();
if (!$currentSessionTerm) {
    $error = 'No active academic session found. Please set up the current session and term.';
}

// Get class levels
$classLevels = getClassLevels();

// Get students with fee status
$students = [];
if ($currentSessionTerm) {
    $classLevelId = ($classFilter !== 'all') ? $classFilter : null;
    $students = getAllStudentsWithFeeStatus($classLevelId, $currentSessionTerm['session_id'], $currentSessionTerm['term_id']);
    
    // Apply search filter
    if ($searchTerm) {
        $students = array_filter($students, function($student) use ($searchTerm) {
            return stripos($student['first_name'] . ' ' . $student['last_name'], $searchTerm) !== false ||
                   stripos($student['student_id'], $searchTerm) !== false ||
                   stripos($student['admission_number'], $searchTerm) !== false;
        });
    }
    
    // Apply status filter
    if ($statusFilter !== 'all') {
        $students = array_filter($students, function($student) use ($statusFilter) {
            if ($statusFilter === 'paid') {
                return $student['balance'] <= 0;
            } elseif ($statusFilter === 'partial') {
                return $student['total_paid'] > 0 && $student['balance'] > 0;
            } elseif ($statusFilter === 'unpaid') {
                return $student['total_paid'] == 0;
            }
            return true;
        });
    }
}

// Get fee statistics
$feeStats = getFeeStatistics();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fees Management | Admin Panel</title>

    <!-- Bootstrap 5.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Font Awesome 6.5 -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- DataTables -->
    <link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">

    <!-- Favicon -->
    <link rel="shortcut icon" href="../images/scholarship.png" type="image/x-icon">

    <style>
        :root {
            --primary-gradient: linear-gradient(to bottom right, #1e1a3a, #3b0a57, #431c74);
            --secondary-gradient: linear-gradient(135deg, #6f42c1, #3b82f6);
            --admin-primary: #dc3545;
            --admin-secondary: #6f42c1;
            --admin-success: #198754;
            --admin-warning: #ffc107;
            --admin-info: #0dcaf0;
            --text-dark: #333;
            --text-muted: #666;
            --bg-light: #f8f9fa;
            --border-color: #dee2e6;
            --shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
            --shadow-lg: 0 1rem 3rem rgba(0, 0, 0, 0.175);
            --border-radius: 0.5rem;
            --transition: all 0.3s ease;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--bg-light);
            color: var(--text-dark);
        }

        .sidebar {
            background: var(--primary-gradient);
            min-height: 100vh;
            width: 250px;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            transition: var(--transition);
        }

        .sidebar-header {
            padding: 1.5rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar-brand {
            color: white;
            font-size: 1.2rem;
            font-weight: 700;
            text-decoration: none;
        }

        .sidebar-nav {
            padding: 1rem 0;
        }

        .nav-item {
            margin-bottom: 0.25rem;
        }

        .nav-link {
            color: rgba(255, 255, 255, 0.8);
            padding: 0.75rem 1.5rem;
            display: flex;
            align-items: center;
            text-decoration: none;
            transition: var(--transition);
        }

        .nav-link:hover,
        .nav-link.active {
            color: white;
            background-color: rgba(255, 255, 255, 0.1);
        }

        .nav-link i {
            width: 20px;
            margin-right: 0.75rem;
        }

        .main-content {
            margin-left: 250px;
            padding: 2rem;
        }

        .top-bar {
            background: white;
            padding: 1rem 2rem;
            margin: -2rem -2rem 2rem -2rem;
            box-shadow: var(--shadow);
            display: flex;
            justify-content: between;
            align-items: center;
        }

        .page-title {
            font-size: 1.5rem;
            font-weight: 600;
            margin: 0;
            color: var(--text-dark);
        }

        .user-info {
            display: flex;
            align-items: center;
            margin-left: auto;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--admin-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            margin-right: 0.75rem;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: white;
            border-radius: var(--border-radius);
            padding: 1.5rem;
            box-shadow: var(--shadow);
            transition: var(--transition);
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
            margin-bottom: 1rem;
        }

        .stat-number {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 0.25rem;
        }

        .stat-label {
            color: var(--text-muted);
            font-size: 0.9rem;
        }

        .card {
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            border: none;
        }

        .card-header {
            background: transparent;
            border-bottom: 1px solid var(--border-color);
            padding: 1.25rem;
            font-weight: 600;
        }

        .filters {
            background: white;
            padding: 1.5rem;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            margin-bottom: 1.5rem;
        }

        .status-badge {
            font-size: 0.75rem;
            padding: 0.25rem 0.5rem;
            border-radius: 0.375rem;
        }

        .status-paid {
            background-color: #d4edda;
            color: #155724;
        }

        .status-partial {
            background-color: #fff3cd;
            color: #856404;
        }

        .status-unpaid {
            background-color: #f8d7da;
            color: #721c24;
        }

        .table th {
            border-top: none;
            font-weight: 600;
            color: var(--text-dark);
            font-size: 0.875rem;
        }

        .table td {
            font-size: 0.875rem;
            vertical-align: middle;
        }

        .btn-sm {
            padding: 0.25rem 0.5rem;
            font-size: 0.75rem;
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .main-content {
                margin-left: 0;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <nav class="sidebar">
        <div class="sidebar-header">
            <a href="dashboard.php" class="sidebar-brand">
                <i class="fas fa-shield-alt me-2"></i>
                Admin Panel
            </a>
        </div>
        
        <ul class="sidebar-nav">
            <li class="nav-item">
                <a href="dashboard.php" class="nav-link">
                    <i class="fas fa-tachometer-alt"></i>
                    Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a href="users.php" class="nav-link">
                    <i class="fas fa-users"></i>
                    User Management
                </a>
            </li>
            <li class="nav-item">
                <a href="register-user.php" class="nav-link">
                    <i class="fas fa-user-plus"></i>
                    Register Users
                </a>
            </li>
            <li class="nav-item">
                <a href="fees-management.php" class="nav-link active">
                    <i class="fas fa-money-bill-wave"></i>
                    Fees Management
                </a>
            </li>
            <li class="nav-item">
                <a href="messages.php" class="nav-link">
                    <i class="fas fa-envelope"></i>
                    Messages
                </a>
            </li>
            <li class="nav-item">
                <a href="announcements.php" class="nav-link">
                    <i class="fas fa-bullhorn"></i>
                    Announcements
                </a>
            </li>
            <li class="nav-item">
                <a href="reports.php" class="nav-link">
                    <i class="fas fa-chart-bar"></i>
                    Reports
                </a>
            </li>
            <li class="nav-item">
                <a href="settings.php" class="nav-link">
                    <i class="fas fa-cog"></i>
                    Settings
                </a>
            </li>
            <li class="nav-item">
                <a href="../index.php" class="nav-link">
                    <i class="fas fa-home"></i>
                    School Website
                </a>
            </li>
            <li class="nav-item">
                <a href="logout.php" class="nav-link">
                    <i class="fas fa-sign-out-alt"></i>
                    Logout
                </a>
            </li>
        </ul>
    </nav>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Top Bar -->
        <div class="top-bar">
            <h1 class="page-title">Fees Management</h1>
            <div class="user-info">
                <div class="user-avatar">
                    <?php echo strtoupper(substr($_SESSION['first_name'], 0, 1) . substr($_SESSION['last_name'], 0, 1)); ?>
                </div>
                <div>
                    <div class="fw-semibold"><?php echo htmlspecialchars($_SESSION['full_name']); ?></div>
                    <small class="text-muted">Administrator</small>
                </div>
            </div>
        </div>

        <?php if ($success): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle me-2"></i><?php echo htmlspecialchars($success); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="fas fa-exclamation-circle me-2"></i><?php echo htmlspecialchars($error); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if ($currentSessionTerm): ?>
            <!-- Current Session Info -->
            <div class="alert alert-info">
                <i class="fas fa-calendar me-2"></i>
                <strong>Current Session:</strong> <?php echo htmlspecialchars($currentSessionTerm['session_name']); ?> - 
                <?php echo htmlspecialchars($currentSessionTerm['term_name']); ?>
            </div>

            <!-- Fee Statistics -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon" style="background: var(--admin-info);">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-number"><?php echo number_format($feeStats['total_students']); ?></div>
                    <div class="stat-label">Total Students</div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon" style="background: var(--admin-warning);">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                    <div class="stat-number">₦<?php echo number_format($feeStats['total_expected'], 2); ?></div>
                    <div class="stat-label">Expected Revenue</div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon" style="background: var(--admin-success);">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-number">₦<?php echo number_format($feeStats['total_collected'], 2); ?></div>
                    <div class="stat-label">Amount Collected</div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon" style="background: var(--admin-primary);">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <div class="stat-number">₦<?php echo number_format($feeStats['total_outstanding'], 2); ?></div>
                    <div class="stat-label">Outstanding Balance</div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon" style="background: var(--admin-secondary);">
                        <i class="fas fa-percentage"></i>
                    </div>
                    <div class="stat-number"><?php echo $feeStats['collection_percentage']; ?>%</div>
                    <div class="stat-label">Collection Rate</div>
                </div>
            </div>

            <!-- Filters -->
            <div class="filters">
                <form method="GET" action="" class="row g-3">
                    <div class="col-md-3">
                        <label for="class" class="form-label">Filter by Class</label>
                        <select class="form-control" id="class" name="class">
                            <option value="all" <?php echo $classFilter === 'all' ? 'selected' : ''; ?>>All Classes</option>
                            <?php foreach ($classLevels as $class): ?>
                                <option value="<?php echo $class['id']; ?>" <?php echo $classFilter == $class['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($class['class_name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="status" class="form-label">Payment Status</label>
                        <select class="form-control" id="status" name="status">
                            <option value="all" <?php echo $statusFilter === 'all' ? 'selected' : ''; ?>>All Status</option>
                            <option value="paid" <?php echo $statusFilter === 'paid' ? 'selected' : ''; ?>>Fully Paid</option>
                            <option value="partial" <?php echo $statusFilter === 'partial' ? 'selected' : ''; ?>>Partially Paid</option>
                            <option value="unpaid" <?php echo $statusFilter === 'unpaid' ? 'selected' : ''; ?>>Unpaid</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="search" class="form-label">Search Students</label>
                        <input type="text" class="form-control" id="search" name="search" 
                               placeholder="Name, Student ID, or Admission Number" 
                               value="<?php echo htmlspecialchars($searchTerm); ?>">
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary me-2">
                            <i class="fas fa-search me-1"></i>Filter
                        </button>
                        <a href="fees-management.php" class="btn btn-outline-secondary">
                            <i class="fas fa-undo me-1"></i>Reset
                        </a>
                    </div>
                </form>
            </div>

            <!-- Students Fee Status Table -->
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-table me-2"></i>Students Fee Status (<?php echo count($students); ?> students)
                    </h5>
                    <div>
                        <a href="fee-structure.php" class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-cog me-1"></i>Manage Fee Structure
                        </a>
                        <a href="payment-reports.php" class="btn btn-success btn-sm">
                            <i class="fas fa-chart-line me-1"></i>Payment Reports
                        </a>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover" id="feesTable">
                            <thead>
                                <tr>
                                    <th>Student</th>
                                    <th>Class</th>
                                    <th>Total Fees</th>
                                    <th>Amount Paid</th>
                                    <th>Balance</th>
                                    <th>Status</th>
                                    <th>Last Payment</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($students)): ?>
                                    <tr>
                                        <td colspan="8" class="text-center py-4 text-muted">
                                            <i class="fas fa-users fa-2x mb-2"></i><br>
                                            No students found matching your criteria.
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($students as $student): ?>
                                        <?php
                                        $status = 'unpaid';
                                        $statusClass = 'status-unpaid';
                                        if ($student['balance'] <= 0) {
                                            $status = 'Fully Paid';
                                            $statusClass = 'status-paid';
                                        } elseif ($student['total_paid'] > 0) {
                                            $status = 'Partially Paid';
                                            $statusClass = 'status-partial';
                                        } else {
                                            $status = 'Unpaid';
                                        }
                                        ?>
                                        <tr>
                                            <td>
                                                <div>
                                                    <div class="fw-semibold"><?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?></div>
                                                    <small class="text-muted">
                                                        ID: <?php echo htmlspecialchars($student['student_id'] ?: $student['admission_number'] ?: 'N/A'); ?>
                                                    </small>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge bg-info"><?php echo htmlspecialchars($student['class_name'] ?: 'Not Assigned'); ?></span>
                                            </td>
                                            <td>₦<?php echo number_format($student['total_fees_assigned'], 2); ?></td>
                                            <td>₦<?php echo number_format($student['total_paid'], 2); ?></td>
                                            <td>
                                                <span class="fw-semibold <?php echo $student['balance'] > 0 ? 'text-danger' : 'text-success'; ?>">
                                                    ₦<?php echo number_format($student['balance'], 2); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="status-badge <?php echo $statusClass; ?>">
                                                    <?php echo $status; ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php if ($student['last_payment_date']): ?>
                                                    <small><?php echo date('M j, Y', strtotime($student['last_payment_date'])); ?></small>
                                                <?php else: ?>
                                                    <small class="text-muted">No payments</small>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <div class="btn-group btn-group-sm">
                                                    <a href="student-fees.php?id=<?php echo $student['id']; ?>" 
                                                       class="btn btn-outline-primary" title="View Details">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="record-payment.php?student_id=<?php echo $student['id']; ?>" 
                                                       class="btn btn-outline-success" title="Record Payment">
                                                        <i class="fas fa-plus"></i>
                                                    </a>
                                                    <a href="payment-history.php?student_id=<?php echo $student['id']; ?>" 
                                                       class="btn btn-outline-info" title="Payment History">
                                                        <i class="fas fa-history"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </main>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
    
    <script>
        $(document).ready(function() {
            // Initialize DataTable
            $('#feesTable').DataTable({
                "pageLength": 25,
                "order": [[1, "asc"], [0, "asc"]], // Sort by class, then name
                "columnDefs": [
                    { "orderable": false, "targets": [7] } // Disable sorting on Actions column
                ],
                "language": {
                    "search": "Search students:",
                    "lengthMenu": "Show _MENU_ students per page",
                    "info": "Showing _START_ to _END_ of _TOTAL_ students",
                    "emptyTable": "No students found"
                }
            });
        });

        // Auto-refresh every 5 minutes
        setTimeout(() => {
            location.reload();
        }, 300000);
    </script>
</body>
</html>
