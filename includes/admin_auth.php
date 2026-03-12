<?php
/**
 * Admin Authentication Functions
 * Millennium Model School - Admin System
 */

require_once 'config.php';
require_once 'auth.php';

/**
 * Check if user is admin
 */
function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

/**
 * Require admin access (redirect if not admin)
 */
function requireAdmin() {
    if (!isAdmin()) {
        header('Location: ' . SITE_URL . '/admin/login.php');
        exit();
    }
}

/**
 * Admin login function
 */
function authenticateAdmin($username, $password) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("SELECT id, username, email, password, first_name, last_name, role, is_active FROM users WHERE (username = ? OR email = ?) AND role = 'admin' AND is_active = 1");
        $stmt->execute([$username, $username]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password'])) {
            // Set session variables
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['first_name'] = $user['first_name'];
            $_SESSION['last_name'] = $user['last_name'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['full_name'] = $user['first_name'] . ' ' . $user['last_name'];
            $_SESSION['authenticated'] = true;
            $_SESSION['admin_authenticated'] = true;
            
            // Log admin login
            logAdminActivity($user['id'], 'login', null, null, 'Admin logged in');
            
            // Update last login
            $updateStmt = $pdo->prepare("UPDATE users SET updated_at = CURRENT_TIMESTAMP WHERE id = ?");
            $updateStmt->execute([$user['id']]);
            
            return true;
        }
        
        return false;
    } catch (PDOException $e) {
        error_log("Admin authentication error: " . $e->getMessage());
        return false;
    }
}

/**
 * Register new user (admin function)
 */
function adminRegisterUser($data) {
    global $pdo;
    
    try {
        // Check if username or email already exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$data['username'], $data['email']]);
        
        if ($stmt->fetch()) {
            return ['success' => false, 'message' => 'Username or email already exists'];
        }
        
        // Generate random password if not provided
        $password = $data['password'] ?? generateRandomPassword();
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        // Generate student/staff ID if not provided
        if ($data['role'] === 'student' && empty($data['student_id'])) {
            $data['student_id'] = generateStudentId();
        } elseif ($data['role'] === 'staff' && empty($data['staff_id'])) {
            $data['staff_id'] = generateStaffId();
        }
        
        // Insert new user
        $stmt = $pdo->prepare("
            INSERT INTO users (username, email, password, first_name, last_name, role, phone, department, student_id, staff_id, is_active) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1)
        ");
        
        $stmt->execute([
            $data['username'],
            $data['email'],
            $hashedPassword,
            $data['first_name'],
            $data['last_name'],
            $data['role'],
            $data['phone'] ?? null,
            $data['department'] ?? null,
            $data['role'] === 'student' ? $data['student_id'] : null,
            $data['role'] === 'staff' ? $data['staff_id'] : null
        ]);
        
        $userId = $pdo->lastInsertId();
        
        // Log admin activity
        logAdminActivity($_SESSION['user_id'], 'create_user', 'user', $userId, "Created new {$data['role']}: {$data['username']}");
        
        return [
            'success' => true, 
            'message' => 'User registered successfully',
            'user_id' => $userId,
            'password' => $password,
            'student_id' => $data['student_id'] ?? null,
            'staff_id' => $data['staff_id'] ?? null
        ];
        
    } catch (PDOException $e) {
        error_log("Admin registration error: " . $e->getMessage());
        return ['success' => false, 'message' => 'Registration failed. Please try again.'];
    }
}

/**
 * Get all users with pagination and filtering
 */
function getAllUsers($page = 1, $limit = 20, $role = null, $search = null) {
    global $pdo;
    
    try {
        $offset = ($page - 1) * $limit;
        $whereClause = "WHERE 1=1";
        $params = [];
        
        if ($role && $role !== 'all') {
            $whereClause .= " AND role = ?";
            $params[] = $role;
        }
        
        if ($search) {
            $whereClause .= " AND (first_name LIKE ? OR last_name LIKE ? OR username LIKE ? OR email LIKE ?)";
            $searchTerm = "%$search%";
            $params = array_merge($params, [$searchTerm, $searchTerm, $searchTerm, $searchTerm]);
        }
        
        // Get total count
        $countStmt = $pdo->prepare("SELECT COUNT(*) FROM users $whereClause");
        $countStmt->execute($params);
        $totalUsers = $countStmt->fetchColumn();
        
        // Get users
        $stmt = $pdo->prepare("
            SELECT id, username, email, first_name, last_name, role, phone, department, 
                   student_id, staff_id, is_active, created_at, updated_at
            FROM users 
            $whereClause 
            ORDER BY created_at DESC 
            LIMIT ? OFFSET ?
        ");
        
        $params[] = $limit;
        $params[] = $offset;
        $stmt->execute($params);
        $users = $stmt->fetchAll();
        
        return [
            'users' => $users,
            'total' => $totalUsers,
            'page' => $page,
            'limit' => $limit,
            'total_pages' => ceil($totalUsers / $limit)
        ];
        
    } catch (PDOException $e) {
        error_log("Get all users error: " . $e->getMessage());
        return ['users' => [], 'total' => 0, 'page' => 1, 'limit' => $limit, 'total_pages' => 0];
    }
}

/**
 * Update user status (activate/deactivate)
 */
function updateUserStatus($userId, $isActive) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("UPDATE users SET is_active = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?");
        $stmt->execute([$isActive ? 1 : 0, $userId]);
        
        $action = $isActive ? 'activate_user' : 'deactivate_user';
        logAdminActivity($_SESSION['user_id'], $action, 'user', $userId, "User status changed to " . ($isActive ? 'active' : 'inactive'));
        
        return ['success' => true, 'message' => 'User status updated successfully'];
        
    } catch (PDOException $e) {
        error_log("Update user status error: " . $e->getMessage());
        return ['success' => false, 'message' => 'Failed to update user status'];
    }
}

/**
 * Delete user
 */
function deleteUser($userId) {
    global $pdo;
    
    try {
        // Get user info for logging
        $stmt = $pdo->prepare("SELECT username, role FROM users WHERE id = ?");
        $stmt->execute([$userId]);
        $user = $stmt->fetch();
        
        if (!$user) {
            return ['success' => false, 'message' => 'User not found'];
        }
        
        // Delete user
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$userId]);
        
        logAdminActivity($_SESSION['user_id'], 'delete_user', 'user', $userId, "Deleted user: {$user['username']} ({$user['role']})");
        
        return ['success' => true, 'message' => 'User deleted successfully'];
        
    } catch (PDOException $e) {
        error_log("Delete user error: " . $e->getMessage());
        return ['success' => false, 'message' => 'Failed to delete user'];
    }
}

/**
 * Log admin activity
 */
function logAdminActivity($adminId, $action, $targetType = null, $targetId = null, $description = null) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("
            INSERT INTO admin_activity_log (admin_id, action, target_type, target_id, description, ip_address, user_agent) 
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        
        $stmt->execute([
            $adminId,
            $action,
            $targetType,
            $targetId,
            $description,
            $_SERVER['REMOTE_ADDR'] ?? null,
            $_SERVER['HTTP_USER_AGENT'] ?? null
        ]);
        
    } catch (PDOException $e) {
        error_log("Log admin activity error: " . $e->getMessage());
    }
}

/**
 * Generate random password
 */
function generateRandomPassword($length = 8) {
    $characters = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
    $password = '';
    for ($i = 0; $i < $length; $i++) {
        $password .= $characters[rand(0, strlen($characters) - 1)];
    }
    return $password;
}

/**
 * Generate student ID
 */
function generateStudentId() {
    $year = date('Y');
    $random = str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
    return "STU{$year}{$random}";
}

/**
 * Generate staff ID
 */
function generateStaffId() {
    $year = date('Y');
    $random = str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT);
    return "STF{$year}{$random}";
}

/**
 * Get dashboard statistics
 */
function getDashboardStats() {
    global $pdo;
    
    try {
        $stats = [];
        
        // Total users by role
        $stmt = $pdo->prepare("SELECT role, COUNT(*) as count FROM users WHERE is_active = 1 GROUP BY role");
        $stmt->execute();
        $roleCounts = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
        
        $stats['total_students'] = $roleCounts['student'] ?? 0;
        $stats['total_staff'] = $roleCounts['staff'] ?? 0;
        $stats['total_admins'] = $roleCounts['admin'] ?? 0;
        $stats['total_users'] = array_sum($roleCounts);
        
        // Recent registrations (last 30 days)
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)");
        $stmt->execute();
        $stats['recent_registrations'] = $stmt->fetchColumn();
        
        // Active announcements
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM announcements WHERE is_active = 1 AND (expires_at IS NULL OR expires_at > NOW())");
        $stmt->execute();
        $stats['active_announcements'] = $stmt->fetchColumn();
        
        // Total messages (if messages table exists)
        try {
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM messages");
            $stmt->execute();
            $stats['total_messages'] = $stmt->fetchColumn();
        } catch (PDOException $e) {
            $stats['total_messages'] = 0;
        }
        
        return $stats;
        
    } catch (PDOException $e) {
        error_log("Get dashboard stats error: " . $e->getMessage());
        return [
            'total_students' => 0,
            'total_staff' => 0,
            'total_admins' => 0,
            'total_users' => 0,
            'recent_registrations' => 0,
            'active_announcements' => 0,
            'total_messages' => 0
        ];
    }
}
?>
