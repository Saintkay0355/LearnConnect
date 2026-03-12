<?php
/**
 * Quick Admin Setup Script
 * Simple setup without complex transactions
 */

require_once '../includes/config.php';

$message = '';
$error = '';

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
        $success = true;
        
        // Step 1: Update users table to support admin role
        try {
            $pdo->exec("ALTER TABLE users MODIFY COLUMN role ENUM('student', 'staff', 'admin') NOT NULL");
        } catch (PDOException $e) {
            // This might fail if already done, which is okay
        }
        
        // Step 2: Create admin user
        try {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            
            // Check if admin exists
            $stmt = $pdo->prepare("SELECT id FROM users WHERE role = 'admin' LIMIT 1");
            $stmt->execute();
            $adminExists = $stmt->fetch();
            
            if ($adminExists) {
                // Update existing admin
                $stmt = $pdo->prepare("
                    UPDATE users 
                    SET username = ?, email = ?, password = ?, first_name = ?, last_name = ?, is_active = 1 
                    WHERE role = 'admin'
                ");
                $stmt->execute([$username, $email, $hashedPassword, $firstName, $lastName]);
                $message = 'Admin user updated successfully!';
            } else {
                // Create new admin
                $stmt = $pdo->prepare("
                    INSERT INTO users (username, email, password, first_name, last_name, role, is_active) 
                    VALUES (?, ?, ?, ?, ?, 'admin', 1)
                ");
                $stmt->execute([$username, $email, $hashedPassword, $firstName, $lastName]);
                $message = 'Admin user created successfully!';
            }
            
        } catch (PDOException $e) {
            $error = 'Failed to create admin user: ' . $e->getMessage();
            $success = false;
        }
        
        // Step 3: Create admin tables (optional)
        if ($success) {
            try {
                // Admin activity log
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
                        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                    )
                ");
                
                // Admin settings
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
                
                $message .= ' Admin tables created successfully!';
                
            } catch (PDOException $e) {
                // Table creation failed, but admin user was created
                $message .= ' (Note: Some admin tables could not be created, but basic functionality will work)';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quick Admin Setup | Millennium Model School</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .setup-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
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
            color: #667eea;
            margin-bottom: 1rem;
        }
        .btn-setup {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            padding: 0.8rem 2rem;
            border-radius: 25px;
            font-weight: 600;
            width: 100%;
            transition: transform 0.2s;
        }
        .btn-setup:hover {
            transform: translateY(-2px);
            color: white;
        }
        .form-control {
            border-radius: 10px;
            border: 2px solid #e9ecef;
            padding: 0.75rem;
        }
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
    </style>
</head>
<body>
    <div class="setup-card">
        <div class="setup-header">
            <div class="setup-icon">
                <i class="fas fa-rocket"></i>
            </div>
            <h2>Quick Admin Setup</h2>
            <p class="text-muted">Set up your administrator account in seconds</p>
        </div>

        <?php if ($message): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle me-2"></i><?php echo htmlspecialchars($message); ?>
                <hr>
                <div class="d-grid gap-2">
                    <a href="login.php" class="btn btn-success">
                        <i class="fas fa-sign-in-alt me-2"></i>Login to Admin Panel
                    </a>
                    <a href="check.php" class="btn btn-outline-info">
                        <i class="fas fa-stethoscope me-2"></i>Run Diagnostics
                    </a>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle me-2"></i><?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <?php if (!$message): ?>
            <form method="POST" action="">
                <div class="mb-3">
                    <label for="first_name" class="form-label">
                        <i class="fas fa-user me-1"></i>First Name
                    </label>
                    <input type="text" class="form-control" id="first_name" name="first_name" required
                           value="<?php echo htmlspecialchars($_POST['first_name'] ?? 'Admin'); ?>">
                </div>

                <div class="mb-3">
                    <label for="last_name" class="form-label">
                        <i class="fas fa-user me-1"></i>Last Name
                    </label>
                    <input type="text" class="form-control" id="last_name" name="last_name" required
                           value="<?php echo htmlspecialchars($_POST['last_name'] ?? 'User'); ?>">
                </div>

                <div class="mb-3">
                    <label for="username" class="form-label">
                        <i class="fas fa-at me-1"></i>Username
                    </label>
                    <input type="text" class="form-control" id="username" name="username" required
                           value="<?php echo htmlspecialchars($_POST['username'] ?? 'admin'); ?>">
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">
                        <i class="fas fa-envelope me-1"></i>Email Address
                    </label>
                    <input type="email" class="form-control" id="email" name="email" required
                           value="<?php echo htmlspecialchars($_POST['email'] ?? 'admin@millenniumschool.edu'); ?>">
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label">
                        <i class="fas fa-lock me-1"></i>Password
                    </label>
                    <input type="password" class="form-control" id="password" name="password" required
                           placeholder="Enter a secure password (min 6 characters)">
                    <small class="text-muted">Choose a strong password for security</small>
                </div>

                <button type="submit" class="btn-setup">
                    <i class="fas fa-rocket me-2"></i>Create Admin Account
                </button>
            </form>

            <div class="text-center mt-3">
                <small class="text-muted">
                    <i class="fas fa-shield-alt me-1"></i>
                    This will create your administrator account and set up the admin system.
                </small>
            </div>

            <hr>
            <div class="text-center">
                <a href="../index.php" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-home me-1"></i>Back to Website
                </a>
                <a href="check.php" class="btn btn-outline-info btn-sm ms-2">
                    <i class="fas fa-stethoscope me-1"></i>System Check
                </a>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto-focus first field
        document.getElementById('first_name').focus();
        
        // Form validation
        document.querySelector('form')?.addEventListener('submit', function(e) {
            const password = document.getElementById('password').value;
            if (password.length < 6) {
                e.preventDefault();
                alert('Password must be at least 6 characters long.');
                return false;
            }
            
            // Show loading state
            const submitBtn = this.querySelector('button[type="submit"]');
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Setting up...';
            submitBtn.disabled = true;
        });
    </script>
</body>
</html>
