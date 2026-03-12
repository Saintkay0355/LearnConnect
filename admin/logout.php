<?php
session_start();
require_once '../includes/config.php';
require_once '../includes/admin_auth.php';

// Log admin logout if user is logged in
if (isAdmin()) {
    logAdminActivity($_SESSION['user_id'], 'logout', null, null, 'Admin logged out');
}

// Clear all session variables
$_SESSION = array();

// Destroy the session cookie
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Destroy the session
session_destroy();

// Redirect to main login page
header('Location: ../login.php?message=logged_out');
exit();
?>
