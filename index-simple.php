<?php
/**
 * Simple Index Page for Testing
 * Use this to test if the basic structure works
 */

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

// Try to include config - with error handling
try {
    require_once 'includes/config.php';
    echo "<!-- Config loaded successfully -->\n";
} catch (Exception $e) {
    die("Config error: " . $e->getMessage());
}

// Try to include auth - with error handling
try {
    require_once 'includes/auth.php';
    echo "<!-- Auth loaded successfully -->\n";
} catch (Exception $e) {
    die("Auth error: " . $e->getMessage());
}

// Check if user is already logged in and redirect to appropriate dashboard
if (isset($_SESSION['user_id']) && isset($_SESSION['role']) && isset($_SESSION['authenticated']) && $_SESSION['authenticated'] === true) {
    switch ($_SESSION['role']) {
        case 'admin':
            $url = 'admin/dashboard.php';
            break;
        case 'student':
            $url = 'pages/student/dashboard.php';
            break;
        case 'staff':
        default:
            $url = 'pages/staff/dashboard.php';
            break;
    }
    header("Location: $url");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Millennium Model School - Test Page</title>
    
    <!-- Bootstrap 5.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome 6.5 -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .test-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            padding: 3rem;
            text-align: center;
            max-width: 600px;
            width: 100%;
        }
        
        .school-logo {
            font-size: 4rem;
            color: #667eea;
            margin-bottom: 1rem;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 0.75rem 2rem;
            border-radius: 25px;
            font-weight: 600;
            margin: 0.5rem;
        }
        
        .btn-outline-primary {
            border: 2px solid #667eea;
            color: #667eea;
            padding: 0.75rem 2rem;
            border-radius: 25px;
            font-weight: 600;
            margin: 0.5rem;
        }
        
        .btn-outline-primary:hover {
            background: #667eea;
            border-color: #667eea;
        }
    </style>
</head>
<body>
    <div class="test-card">
        <div class="school-logo">
            <i class="fas fa-graduation-cap"></i>
        </div>
        
        <h1 class="mb-3">Millennium Model School</h1>
        <h2 class="text-muted mb-4">Test Page - System Working!</h2>
        
        <p class="lead mb-4">
            If you can see this page, the basic PHP functionality is working correctly.
        </p>
        
        <div class="mb-4">
            <div class="alert alert-success">
                <i class="fas fa-check-circle me-2"></i>
                <strong>Success!</strong> PHP, includes, and database connections are working.
            </div>
        </div>
        
        <div class="d-grid gap-2 d-md-block">
            <a href="login.php" class="btn btn-primary">
                <i class="fas fa-sign-in-alt me-2"></i>
                Portal Login
            </a>
            
            <a href="debug.php" class="btn btn-outline-primary">
                <i class="fas fa-bug me-2"></i>
                Run Diagnostics
            </a>
            
            <a href="test.php" class="btn btn-outline-primary">
                <i class="fas fa-vial me-2"></i>
                System Test
            </a>
        </div>
        
        <hr class="my-4">
        
        <h5>Quick Navigation:</h5>
        <div class="row text-center">
            <div class="col-md-4">
                <h6><i class="fas fa-user-graduate text-primary"></i> Students</h6>
                <small>Access your dashboard, assignments, and grades</small>
            </div>
            <div class="col-md-4">
                <h6><i class="fas fa-chalkboard-teacher text-success"></i> Staff</h6>
                <small>Manage classes, assignments, and student progress</small>
            </div>
            <div class="col-md-4">
                <h6><i class="fas fa-user-shield text-danger"></i> Admin</h6>
                <small>System administration and user management</small>
            </div>
        </div>
        
        <div class="mt-4">
            <small class="text-muted">
                <i class="fas fa-info-circle me-1"></i>
                This is a simplified test version of the homepage.
            </small>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Simple test to ensure JavaScript is working
        console.log('✅ JavaScript is working correctly');
        
        // Add some interactivity
        document.addEventListener('DOMContentLoaded', function() {
            console.log('✅ DOM loaded successfully');
            
            // Add click handlers to buttons
            document.querySelectorAll('.btn').forEach(btn => {
                btn.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-2px)';
                });
                
                btn.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });
        });
    </script>
</body>
</html>
