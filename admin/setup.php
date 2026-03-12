<?php
/**
 * Admin Setup Script
 * Run this once to set up the admin system
 */

require_once '../includes/config.php';

$message = '';
$error = '';

// Check if admin user already exists
try {
    $stmt = $pdo->prepare("SELECT id FROM users WHERE role = 'admin' LIMIT 1");
    $stmt->execute();
    $adminExists = $stmt->fetch();
} catch (PDOException $e) {
    $adminExists = false;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $firstName = trim($_POST['first_name']);
    $lastName = trim($_POST['last_name']);
    
    if (empty($username) || empty($email) || empty($password) || empty($firstName) || empty($lastName)) {
        $error = 'Please fill in all fields.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters long.';
    } else {
        try {
            // First, ensure the role enum includes 'admin' (this might fail, so do it separately)
            try {
                $pdo->exec("ALTER TABLE users MODIFY COLUMN role ENUM('student', 'staff', 'admin') NOT NULL");
            } catch (PDOException $e) {
                // If this fails, the column might already support admin or there's another issue
                // We'll continue and let the user creation fail if needed
            }

            // Create admin tables if they don't exist (these don't need transactions)
            $pdo->exec("
                CREATE TABLE IF NOT EXISTS admin_settings (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    setting_key VARCHAR(100) UNIQUE NOT NULL,
                    setting_value TEXT,
                    description TEXT,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
                )
            ");

            $pdo->exec("
                CREATE TABLE IF NOT EXISTS admin_activity_log (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    admin_id INT NOT NULL,
                    action VARCHAR(100) NOT NULL,
                    target_type VARCHAR(50),
                    target_id INT,
                    description TEXT,
                    ip_address VARCHAR(45),
                    user_agent TEXT,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    INDEX idx_admin_id (admin_id)
                )
            ");

            $pdo->exec("
                CREATE TABLE IF NOT EXISTS announcements (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    admin_id INT NOT NULL,
                    title VARCHAR(200) NOT NULL,
                    content TEXT NOT NULL,
                    target_audience ENUM('all', 'students', 'staff') DEFAULT 'all',
                    is_active BOOLEAN DEFAULT TRUE,
                    priority ENUM('low', 'medium', 'high') DEFAULT 'medium',
                    expires_at DATETIME NULL,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                    INDEX idx_admin_id (admin_id)
                )
            ");

            // Now start transaction for user operations
            $pdo->beginTransaction();

            // Hash the password
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            if ($adminExists) {
                // Update existing admin
                $stmt = $pdo->prepare("
                    UPDATE users
                    SET username = ?, email = ?, password = ?, first_name = ?, last_name = ?, role = 'admin', is_active = 1
                    WHERE role = 'admin'
                ");
                $stmt->execute([$username, $email, $hashedPassword, $firstName, $lastName]);
            } else {
                // Create new admin
                $stmt = $pdo->prepare("
                    INSERT INTO users (username, email, password, first_name, last_name, role, is_active)
                    VALUES (?, ?, ?, ?, ?, 'admin', 1)
                ");
                $stmt->execute([$username, $email, $hashedPassword, $firstName, $lastName]);
            }

            $pdo->commit();

            // Insert default settings (separate from transaction)
            try {
                $pdo->exec("
                    INSERT IGNORE INTO admin_settings (setting_key, setting_value, description) VALUES
                    ('school_name', 'Millennium Model School', 'Official school name'),
                    ('school_address', '123 Education Street, Learning City, LC 12345', 'School physical address'),
                    ('school_phone', '+1 (555) 123-4567', 'Main school phone number'),
                    ('school_email', 'info@millenniumschool.edu', 'Main school email address'),
                    ('academic_year', '2024-2025', 'Current academic year'),
                    ('semester', 'Fall 2024', 'Current semester'),
                    ('registration_open', 'true', 'Whether new registrations are allowed'),
                    ('maintenance_mode', 'false', 'System maintenance mode')
                ");
            } catch (PDOException $e) {
                // Settings insertion failed, but admin user was created successfully
            }

            $message = 'Admin system setup completed successfully! You can now login with your credentials.';

        } catch (PDOException $e) {
            // Only rollback if we have an active transaction
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $error = 'Setup failed: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Setup | Millennium Model School</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to bottom right, #1e1a3a, #3b0a57, #431c74);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .setup-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.4);
            padding: 2rem;
            width: 100%;
            max-width: 500px;
        }
        .setup-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        .setup-icon {
            font-size: 3rem;
            color: #dc3545;
            margin-bottom: 1rem;
        }
        .btn-setup {
            background: linear-gradient(135deg, #dc3545, #6f42c1);
            border: none;
            color: white;
            padding: 0.8rem 2rem;
            border-radius: 25px;
            font-weight: 600;
            width: 100%;
        }
        .btn-setup:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(220, 53, 69, 0.4);
            color: white;
        }
    </style>
</head>
<body>
    <div class="setup-card">
        <div class="setup-header">
            <div class="setup-icon">
                <i class="fas fa-shield-alt"></i>
            </div>
            <h2>Admin System Setup</h2>
            <p class="text-muted">Configure your administrator account</p>
        </div>

        <?php if ($message): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle me-2"></i><?php echo htmlspecialchars($message); ?>
                <hr>
                <a href="login.php" class="btn btn-success">
                    <i class="fas fa-sign-in-alt me-2"></i>Go to Admin Login
                </a>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle me-2"></i><?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <?php if (!$message): ?>
            <?php if ($adminExists): ?>
                <div class="alert alert-warning">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Admin user already exists.</strong> You can update the credentials below.
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="mb-3">
                    <label for="first_name" class="form-label">First Name</label>
                    <input type="text" class="form-control" id="first_name" name="first_name" required
                           value="<?php echo htmlspecialchars($_POST['first_name'] ?? 'System'); ?>">
                </div>

                <div class="mb-3">
                    <label for="last_name" class="form-label">Last Name</label>
                    <input type="text" class="form-control" id="last_name" name="last_name" required
                           value="<?php echo htmlspecialchars($_POST['last_name'] ?? 'Administrator'); ?>">
                </div>

                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" class="form-control" id="username" name="username" required
                           value="<?php echo htmlspecialchars($_POST['username'] ?? 'admin'); ?>">
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email Address</label>
                    <input type="email" class="form-control" id="email" name="email" required
                           value="<?php echo htmlspecialchars($_POST['email'] ?? 'admin@millenniumschool.edu'); ?>">
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password" required
                           placeholder="Enter a secure password (min 6 characters)">
                </div>

                <button type="submit" class="btn-setup">
                    <i class="fas fa-cog me-2"></i>Setup Admin System
                </button>
            </form>

            <div class="text-center mt-3">
                <small class="text-muted">
                    <i class="fas fa-lock me-1"></i>
                    This will create/update the admin user and set up required database tables.
                </small>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
