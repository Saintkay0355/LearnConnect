<?php
session_start();
require_once '../includes/config.php';
require_once '../includes/admin_auth.php';

// Require admin access
requireAdmin();

$success = '';
$error = '';
$registeredUser = null;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'username' => trim($_POST['username']),
        'email' => trim($_POST['email']),
        'first_name' => trim($_POST['first_name']),
        'last_name' => trim($_POST['last_name']),
        'role' => $_POST['role'],
        'phone' => trim($_POST['phone']),
        'department' => trim($_POST['department']),
        'student_id' => trim($_POST['student_id']),
        'staff_id' => trim($_POST['staff_id']),
        'password' => $_POST['password']
    ];

    // Validation
    if (empty($data['username']) || empty($data['email']) || empty($data['first_name']) || 
        empty($data['last_name']) || empty($data['role'])) {
        $error = 'Please fill in all required fields.';
    } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (!empty($data['password']) && strlen($data['password']) < 6) {
        $error = 'Password must be at least 6 characters long.';
    } else {
        $result = adminRegisterUser($data);
        if ($result['success']) {
            $success = $result['message'];
            $registeredUser = $result;
            // Clear form data
            $_POST = [];
        } else {
            $error = $result['message'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register User | Admin Panel</title>

    <!-- Bootstrap 5.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Font Awesome 6.5 -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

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

        .card-body {
            padding: 1.25rem;
        }

        .form-label {
            font-weight: 500;
            margin-bottom: 0.5rem;
            color: var(--text-dark);
        }

        .form-control {
            border: 1px solid var(--border-color);
            border-radius: 0.375rem;
            padding: 0.75rem;
            transition: var(--transition);
        }

        .form-control:focus {
            border-color: var(--admin-primary);
            box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
        }

        .btn-admin {
            background: var(--admin-primary);
            border-color: var(--admin-primary);
            color: white;
            padding: 0.75rem 1.5rem;
            font-weight: 500;
        }

        .btn-admin:hover {
            background: #c82333;
            border-color: #bd2130;
            color: white;
        }

        .alert {
            border: none;
            border-radius: var(--border-radius);
            padding: 1rem;
            margin-bottom: 1.5rem;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
        }

        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
        }

        .role-dependent {
            display: none;
        }

        .credentials-box {
            background: #f8f9fa;
            border: 1px solid var(--border-color);
            border-radius: var(--border-radius);
            padding: 1.5rem;
            margin-top: 1rem;
        }

        .credential-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.5rem;
        }

        .credential-item:last-child {
            margin-bottom: 0;
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .main-content {
                margin-left: 0;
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
                <a href="register-user.php" class="nav-link active">
                    <i class="fas fa-user-plus"></i>
                    Register Users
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
            <h1 class="page-title">Register New User</h1>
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

        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-user-plus me-2"></i>User Registration Form
                    </div>
                    <div class="card-body">
                        <?php if ($success): ?>
                            <div class="alert alert-success">
                                <i class="fas fa-check-circle me-2"></i><?php echo htmlspecialchars($success); ?>
                            </div>
                            
                            <?php if ($registeredUser): ?>
                                <div class="credentials-box">
                                    <h5><i class="fas fa-key me-2"></i>User Credentials</h5>
                                    <p class="text-muted mb-3">Please provide these credentials to the user:</p>
                                    
                                    <div class="credential-item">
                                        <strong>Username:</strong>
                                        <span class="badge bg-primary"><?php echo htmlspecialchars($registeredUser['username'] ?? $data['username']); ?></span>
                                    </div>
                                    
                                    <div class="credential-item">
                                        <strong>Password:</strong>
                                        <span class="badge bg-warning text-dark"><?php echo htmlspecialchars($registeredUser['password']); ?></span>
                                    </div>
                                    
                                    <?php if (!empty($registeredUser['student_id'])): ?>
                                        <div class="credential-item">
                                            <strong>Student ID:</strong>
                                            <span class="badge bg-info"><?php echo htmlspecialchars($registeredUser['student_id']); ?></span>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <?php if (!empty($registeredUser['staff_id'])): ?>
                                        <div class="credential-item">
                                            <strong>Staff ID:</strong>
                                            <span class="badge bg-success"><?php echo htmlspecialchars($registeredUser['staff_id']); ?></span>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <div class="mt-3">
                                        <small class="text-muted">
                                            <i class="fas fa-info-circle me-1"></i>
                                            The user can login at: <a href="../login.php" target="_blank"><?php echo SITE_URL; ?>/login.php</a>
                                        </small>
                                    </div>
                                </div>
                            <?php endif; ?>
                        <?php endif; ?>

                        <?php if ($error): ?>
                            <div class="alert alert-danger">
                                <i class="fas fa-exclamation-circle me-2"></i><?php echo htmlspecialchars($error); ?>
                            </div>
                        <?php endif; ?>

                        <form method="POST" action="" id="registerForm">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="first_name" class="form-label">First Name *</label>
                                    <input type="text" class="form-control" id="first_name" name="first_name" required
                                           value="<?php echo htmlspecialchars($_POST['first_name'] ?? ''); ?>">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="last_name" class="form-label">Last Name *</label>
                                    <input type="text" class="form-control" id="last_name" name="last_name" required
                                           value="<?php echo htmlspecialchars($_POST['last_name'] ?? ''); ?>">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="username" class="form-label">Username *</label>
                                    <input type="text" class="form-control" id="username" name="username" required
                                           value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label">Email Address *</label>
                                    <input type="email" class="form-control" id="email" name="email" required
                                           value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="role" class="form-label">Role *</label>
                                    <select class="form-control" id="role" name="role" required>
                                        <option value="">Select Role</option>
                                        <option value="student" <?php echo ($_POST['role'] ?? '') === 'student' ? 'selected' : ''; ?>>Student</option>
                                        <option value="staff" <?php echo ($_POST['role'] ?? '') === 'staff' ? 'selected' : ''; ?>>Staff</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="phone" class="form-label">Phone Number</label>
                                    <input type="tel" class="form-control" id="phone" name="phone"
                                           value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="department" class="form-label">Department</label>
                                <input type="text" class="form-control" id="department" name="department"
                                       value="<?php echo htmlspecialchars($_POST['department'] ?? ''); ?>">
                            </div>

                            <!-- Student-specific fields -->
                            <div id="student-fields" class="role-dependent">
                                <div class="mb-3">
                                    <label for="student_id" class="form-label">Student ID</label>
                                    <input type="text" class="form-control" id="student_id" name="student_id"
                                           placeholder="Leave empty to auto-generate"
                                           value="<?php echo htmlspecialchars($_POST['student_id'] ?? ''); ?>">
                                    <small class="text-muted">If left empty, a student ID will be automatically generated.</small>
                                </div>
                            </div>

                            <!-- Staff-specific fields -->
                            <div id="staff-fields" class="role-dependent">
                                <div class="mb-3">
                                    <label for="staff_id" class="form-label">Staff ID</label>
                                    <input type="text" class="form-control" id="staff_id" name="staff_id"
                                           placeholder="Leave empty to auto-generate"
                                           value="<?php echo htmlspecialchars($_POST['staff_id'] ?? ''); ?>">
                                    <small class="text-muted">If left empty, a staff ID will be automatically generated.</small>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" class="form-control" id="password" name="password"
                                       placeholder="Leave empty to auto-generate">
                                <small class="text-muted">If left empty, a random password will be generated.</small>
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-admin">
                                    <i class="fas fa-user-plus me-2"></i>Register User
                                </button>
                                <button type="reset" class="btn btn-outline-secondary">
                                    <i class="fas fa-undo me-2"></i>Reset Form
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-info-circle me-2"></i>Registration Guidelines
                    </div>
                    <div class="card-body">
                        <h6>Required Fields:</h6>
                        <ul class="list-unstyled">
                            <li><i class="fas fa-check text-success me-2"></i>First Name</li>
                            <li><i class="fas fa-check text-success me-2"></i>Last Name</li>
                            <li><i class="fas fa-check text-success me-2"></i>Username</li>
                            <li><i class="fas fa-check text-success me-2"></i>Email Address</li>
                            <li><i class="fas fa-check text-success me-2"></i>Role</li>
                        </ul>

                        <h6 class="mt-3">Auto-Generated:</h6>
                        <ul class="list-unstyled">
                            <li><i class="fas fa-magic text-info me-2"></i>Student/Staff ID</li>
                            <li><i class="fas fa-magic text-info me-2"></i>Password (if not provided)</li>
                        </ul>

                        <h6 class="mt-3">After Registration:</h6>
                        <ul class="list-unstyled">
                            <li><i class="fas fa-envelope text-warning me-2"></i>Provide credentials to user</li>
                            <li><i class="fas fa-link text-primary me-2"></i>Direct them to login page</li>
                            <li><i class="fas fa-user-cog text-secondary me-2"></i>User can update profile</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Show/hide role-specific fields
        document.getElementById('role').addEventListener('change', function() {
            const role = this.value;
            const studentFields = document.getElementById('student-fields');
            const staffFields = document.getElementById('staff-fields');
            
            // Hide all role-specific fields
            studentFields.style.display = 'none';
            staffFields.style.display = 'none';
            
            // Show relevant fields
            if (role === 'student') {
                studentFields.style.display = 'block';
            } else if (role === 'staff') {
                staffFields.style.display = 'block';
            }
        });

        // Trigger change event on page load to show correct fields
        document.getElementById('role').dispatchEvent(new Event('change'));

        // Form submission loading state
        document.getElementById('registerForm').addEventListener('submit', function() {
            const submitBtn = this.querySelector('button[type="submit"]');
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Registering...';
            submitBtn.disabled = true;
        });

        // Auto-generate username from name
        function generateUsername() {
            const firstName = document.getElementById('first_name').value.toLowerCase();
            const lastName = document.getElementById('last_name').value.toLowerCase();
            if (firstName && lastName) {
                const username = firstName + '.' + lastName;
                document.getElementById('username').value = username;
            }
        }

        document.getElementById('first_name').addEventListener('blur', generateUsername);
        document.getElementById('last_name').addEventListener('blur', generateUsername);
    </script>
</body>
</html>
