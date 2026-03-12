<?php
session_start();
require_once 'includes/config.php';
require_once 'includes/auth.php';

function redirectByRole(){
    if(isset($_SESSION['user_id']) && isset($_SESSION['role'])){
        switch($_SESSION['role']){
            case 'admin':   $url='admin/dashboard.php'; break;
            case 'student': $url='pages/student/dashboard.php'; break;
            default:        $url='pages/staff/dashboard.php';
        }
        header("Location: $url");
        exit();
    }
}

if(isset($_SESSION['user_id']) && isset($_SESSION['role']) && isset($_SESSION['authenticated']) && $_SESSION['authenticated']===true){
    redirectByRole();
}

$error='';
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['action']) && $_POST['action']==='login'){
    $username=trim($_POST['username']);
    $password=$_POST['password'];
    if(empty($username)||empty($password)){
        $error="Please fill in all fields.";
    } else {
        if(authenticateUser($username,$password)){
            redirectByRole();
        } else {
            $error="Invalid username or password.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>LearnConnect | Secure Login</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #4f46e5;
            --primary-hover: #4338ca;
            --bg-body: #f8fafc;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --glass-bg: rgba(255, 255, 255, 0.9);
            --radius-lg: 24px;
            --radius-md: 16px;
            --shadow-subtle: 0 10px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.05);
            --shadow-heavy: 0 20px 50px -12px rgba(0, 0, 0, 0.15);
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-body);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            margin: 0;
            background-image: 
                radial-gradient(at 0% 0%, rgba(79, 70, 229, 0.05) 0px, transparent 50%),
                radial-gradient(at 100% 100%, rgba(6, 182, 212, 0.05) 0px, transparent 50%);
        }

        /* ── LAYOUT ── */
        .main-container {
            width: 100%;
            max-width: 1100px;
            display: grid;
            grid-template-columns: 1.1fr 0.9fr;
            background: #ffffff;
            border-radius: var(--radius-lg);
            overflow: hidden;
            box-shadow: var(--shadow-heavy);
            min-height: 700px;
        }

        /* ── LEFT PANEL (Visual) ── */
        .visual-panel {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            padding: 60px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .visual-panel::after {
            content: "";
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0; left: 0;
            background: url('https://www.transparenttextures.com/patterns/cubes.png');
            opacity: 0.1;
        }

        .brand-box {
            display: flex;
            align-items: center;
            gap: 15px;
            z-index: 2;
        }

        .brand-logo {
            width: 50px; height: 50px;
            background: white;
            border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            color: var(--primary);
            font-size: 24px;
            box-shadow: 0 10px 15px rgba(0,0,0,0.1);
        }

        .brand-text { font-weight: 800; font-size: 24px; letter-spacing: -0.5px; }

        .hero-content { z-index: 2; }
        .hero-content h1 { font-weight: 800; font-size: 42px; line-height: 1.1; margin-bottom: 20px; }
        .hero-content p { font-size: 18px; color: rgba(255,255,255,0.8); font-weight: 400; }

        /* ── RIGHT PANEL (Form) ── */
        .form-panel {
            padding: 80px 60px;
            background: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-header { margin-bottom: 40px; }
        .form-header h2 { font-weight: 800; font-size: 32px; margin-bottom: 10px; }
        .form-header p { color: var(--text-muted); font-size: 16px; }

        /* ── INPUT STYLING ── */
        .input-group-custom {
            position: relative;
            margin-bottom: 25px;
        }

        .input-group-custom label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--text-muted);
            margin-bottom: 10px;
            margin-left: 5px;
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-wrapper i {
            position: absolute;
            left: 20px;
            color: var(--text-muted);
            font-size: 18px;
            transition: 0.3s;
        }

        .form-control-lg {
            width: 100%;
            padding: 18px 20px 18px 55px !important;
            border-radius: var(--radius-md) !important;
            border: 2px solid #f1f5f9 !important;
            background: #f8fafc !important;
            font-size: 16px !important;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .form-control-lg:focus {
            background: #fff !important;
            border-color: var(--primary) !important;
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1) !important;
            outline: none;
        }

        .form-control-lg:focus + i { color: var(--primary); }

        .pwd-toggle {
            position: absolute;
            right: 20px;
            background: none;
            border: none;
            color: var(--text-muted);
            cursor: pointer;
            z-index: 10;
        }

        /* ── BUTTON ── */
        .btn-login {
            width: 100%;
            padding: 18px;
            border-radius: var(--radius-md);
            background: var(--primary);
            border: none;
            color: white;
            font-size: 16px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            transition: all 0.3s;
            margin-top: 10px;
            box-shadow: 0 10px 20px rgba(79, 70, 229, 0.2);
        }

        .btn-login:hover {
            background: var(--primary-hover);
            transform: translateY(-2px);
            box-shadow: 0 15px 25px rgba(79, 70, 229, 0.3);
        }

        /* ── ALERTS ── */
        .custom-alert {
            background: #fef2f2;
            border: 1px solid #fee2e2;
            color: #b91c1c;
            padding: 15px;
            border-radius: var(--radius-md);
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 14px;
            font-weight: 600;
        }

        /* ── UTILS ── */
        .footer-note {
            margin-top: 40px;
            text-align: center;
            font-size: 14px;
            color: var(--text-muted);
        }

        .footer-note a { color: var(--primary); text-decoration: none; font-weight: 600; }

        @media (max-width: 992px) {
            .main-container { grid-template-columns: 1fr; max-width: 550px; }
            .visual-panel { display: none; }
            .form-panel { padding: 50px 30px; }
        }
    </style>
</head>
<body>

<div class="main-container">
    <div class="visual-panel">
        <div class="brand-box">
            <div class="brand-logo"><i class="bi bi-mortarboard-fill"></i></div>
            <div class="brand-text">LearnConnect</div>
        </div>

        <div class="hero-content">
            <h1>The smarter way to <br><span style="color: #61faff;">Education.</span></h1>
            <p>Access your personalized dashboard, track your academic milestones, and stay connected with your mentors in one unified space.</p>
        </div>

        <div class="visual-footer">
            <div class="d-flex gap-4">
                <div>
                    <div style="font-weight:800; font-size: 20px;">1.2k+</div>
                    <div style="font-size: 12px; opacity: 0.7; text-transform: uppercase;">Students</div>
                </div>
                <div style="width: 1px; background: rgba(255,255,255,0.2);"></div>
                <div>
                    <div style="font-weight:800; font-size: 20px;">98%</div>
                    <div style="font-size: 12px; opacity: 0.7; text-transform: uppercase;">Success Rate</div>
                </div>
            </div>
        </div>
    </div>

    <div class="form-panel">
        <div class="form-header">
            <h2>Sign In</h2>
            <p>Please enter your institutional credentials.</p>
        </div>

        <?php if($error): ?>
        <div class="custom-alert">
            <i class="bi bi-exclamation-circle-fill"></i>
            <span><?php echo htmlspecialchars($error); ?></span>
        </div>
        <?php endif; ?>

        <form method="POST" id="loginForm">
            <input type="hidden" name="action" value="login">

            <div class="input-group-custom">
                <label>User Identity</label>
                <div class="input-wrapper">
                    <i class="bi bi-envelope-at"></i>
                    <input type="text" name="username" class="form-control-lg" placeholder="Username or Email" required>
                </div>
            </div>

            <div class="input-group-custom">
                <label>Password</label>
                <div class="input-wrapper">
                    <i class="bi bi-shield-lock"></i>
                    <input type="password" name="password" id="pwdInput" class="form-control-lg" placeholder="••••••••" required>
                    <button type="button" class="pwd-toggle" onclick="togglePwd()">
                        <i class="bi bi-eye" id="eyeIcon" style="position:static;"></i>
                    </button>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="remember">
                    <label class="form-check-label text-muted" for="remember" style="font-size: 14px;">Keep me logged in</label>
                </div>
                <a href="#" class="text-decoration-none fw-bold" style="font-size: 14px; color: var(--primary);">Forgot Access?</a>
            </div>

            <button type="submit" class="btn-login" id="loginBtn">
                <span>Sign Into Portal</span>
                <i class="bi bi-arrow-right"></i>
            </button>
        </form>

        <div class="footer-note">
            Trouble signing in? <a href="#">Contact Support</a>
            <div class="mt-4 opacity-50" style="font-size: 11px; letter-spacing: 1px;">
                &copy; <?php echo date('Y'); ?> LEARNCONNECT V3.0
            </div>
        </div>
    </div>
</div>

<script>
function togglePwd(){
    const inp = document.getElementById('pwdInput');
    const ico = document.getElementById('eyeIcon');
    if(inp.type === 'password'){
        inp.type = 'text';
        ico.classList.replace('bi-eye','bi-eye-slash');
    } else {
        inp.type = 'password';
        ico.classList.replace('bi-eye-slash','bi-eye');
    }
}

document.getElementById('loginForm').addEventListener('submit', function(){
    const btn = document.getElementById('loginBtn');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Authenticating...';
});
</script>

</body>
</html>