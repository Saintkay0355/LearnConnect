<?php
session_start();
require_once '../includes/config.php';
require_once '../includes/admin_auth.php';
require_once '../includes/admin_messaging.php';

// Require admin access
requireAdmin();

$success = '';
$error = '';
$action = $_GET['action'] ?? 'inbox';
$messageId = $_GET['id'] ?? 0;
$toUserId = $_GET['to'] ?? 0;

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postAction = $_POST['action'] ?? '';
    
    switch ($postAction) {
        case 'send_message':
            $recipients = $_POST['recipients'] ?? [];
            $subject = trim($_POST['subject']);
            $content = trim($_POST['content']);
            $priority = $_POST['priority'] ?? 'medium';
            
            if (empty($recipients) || empty($subject) || empty($content)) {
                $error = 'Please fill in all required fields.';
            } else {
                $result = sendAdminMessage($_SESSION['user_id'], $recipients, $subject, $content, $priority);
                if ($result['success']) {
                    $success = $result['message'];
                    $action = 'sent'; // Redirect to sent messages
                } else {
                    $error = $result['message'];
                }
            }
            break;
            
        case 'send_bulk':
            $targetRole = $_POST['target_role'];
            $subject = trim($_POST['subject']);
            $content = trim($_POST['content']);
            $priority = $_POST['priority'] ?? 'medium';
            
            if (empty($targetRole) || empty($subject) || empty($content)) {
                $error = 'Please fill in all required fields.';
            } else {
                $result = sendBulkMessage($_SESSION['user_id'], $targetRole, $subject, $content, $priority);
                if ($result['success']) {
                    $success = $result['message'];
                    $action = 'sent';
                } else {
                    $error = $result['message'];
                }
            }
            break;
            
        case 'delete_message':
            $msgId = $_POST['message_id'];
            $result = deleteMessage($msgId, $_SESSION['user_id']);
            if ($result['success']) {
                $success = $result['message'];
            } else {
                $error = $result['message'];
            }
            break;
    }
}

// Get messages based on action
$page = max(1, $_GET['page'] ?? 1);
$limit = 20;

switch ($action) {
    case 'sent':
        $messagesData = getAdminMessages($_SESSION['user_id'], 'sent', $page, $limit);
        break;
    case 'inbox':
    default:
        $messagesData = getAdminMessages($_SESSION['user_id'], 'received', $page, $limit);
        break;
}

$messages = $messagesData['messages'];
$totalPages = $messagesData['total_pages'];
$totalMessages = $messagesData['total'];

// Get message stats
$messageStats = getMessageStats($_SESSION['user_id']);

// Get users for compose form
$users = [];
if ($action === 'compose') {
    $searchUsers = $_GET['search_users'] ?? '';
    $filterRole = $_GET['filter_role'] ?? 'all';
    $users = getMessagingUsers($searchUsers, $filterRole);
}

// Get specific message for view
$currentMessage = null;
if ($action === 'view' && $messageId) {
    $currentMessage = getMessageById($messageId, $_SESSION['user_id']);
    if (!$currentMessage) {
        $error = 'Message not found or access denied.';
        $action = 'inbox';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages | Admin Panel</title>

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

        .message-nav {
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            padding: 1rem;
            margin-bottom: 1.5rem;
        }

        .message-nav .nav-link {
            color: var(--text-dark);
            padding: 0.5rem 1rem;
            border-radius: 0.375rem;
            margin-right: 0.5rem;
        }

        .message-nav .nav-link.active {
            background: var(--admin-primary);
            color: white;
        }

        .message-item {
            border-bottom: 1px solid #f1f3f4;
            padding: 1rem;
            transition: var(--transition);
            cursor: pointer;
        }

        .message-item:hover {
            background: #f8f9fa;
        }

        .message-item:last-child {
            border-bottom: none;
        }

        .message-item.unread {
            background: #f8f9ff;
            border-left: 4px solid var(--admin-primary);
        }

        .message-header {
            display: flex;
            justify-content: between;
            align-items: center;
            margin-bottom: 0.5rem;
        }

        .message-sender {
            font-weight: 600;
            color: var(--text-dark);
        }

        .message-time {
            font-size: 0.8rem;
            color: var(--text-muted);
        }

        .message-subject {
            font-weight: 500;
            margin-bottom: 0.25rem;
        }

        .message-preview {
            color: var(--text-muted);
            font-size: 0.9rem;
        }

        .priority-badge {
            font-size: 0.7rem;
            padding: 0.2rem 0.5rem;
        }

        .compose-form {
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            padding: 1.5rem;
        }

        .user-select-item {
            padding: 0.5rem;
            border: 1px solid var(--border-color);
            border-radius: 0.375rem;
            margin-bottom: 0.5rem;
            cursor: pointer;
            transition: var(--transition);
        }

        .user-select-item:hover {
            background: #f8f9fa;
        }

        .user-select-item.selected {
            background: var(--admin-primary);
            color: white;
            border-color: var(--admin-primary);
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
                <a href="register-user.php" class="nav-link">
                    <i class="fas fa-user-plus"></i>
                    Register Users
                </a>
            </li>
            <li class="nav-item">
                <a href="messages.php" class="nav-link active">
                    <i class="fas fa-envelope"></i>
                    Messages
                    <?php if ($messageStats['unread'] > 0): ?>
                        <span class="badge bg-danger ms-auto"><?php echo $messageStats['unread']; ?></span>
                    <?php endif; ?>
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
            <h1 class="page-title">Messages</h1>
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

        <!-- Message Navigation -->
        <div class="message-nav">
            <ul class="nav nav-pills">
                <li class="nav-item">
                    <a class="nav-link <?php echo $action === 'inbox' ? 'active' : ''; ?>" href="messages.php?action=inbox">
                        <i class="fas fa-inbox me-2"></i>Inbox
                        <?php if ($messageStats['unread'] > 0): ?>
                            <span class="badge bg-light text-dark ms-2"><?php echo $messageStats['unread']; ?></span>
                        <?php endif; ?>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $action === 'sent' ? 'active' : ''; ?>" href="messages.php?action=sent">
                        <i class="fas fa-paper-plane me-2"></i>Sent
                        <span class="badge bg-light text-dark ms-2"><?php echo $messageStats['sent']; ?></span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $action === 'compose' ? 'active' : ''; ?>" href="messages.php?action=compose">
                        <i class="fas fa-edit me-2"></i>Compose
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $action === 'bulk' ? 'active' : ''; ?>" href="messages.php?action=bulk">
                        <i class="fas fa-bullhorn me-2"></i>Bulk Message
                    </a>
                </li>
            </ul>
        </div>

        <?php if ($action === 'compose'): ?>
            <!-- Compose Message Form -->
            <div class="compose-form">
                <h4><i class="fas fa-edit me-2"></i>Compose New Message</h4>
                <hr>
                
                <form method="POST" action="">
                    <input type="hidden" name="action" value="send_message">
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Search Users</label>
                            <input type="text" class="form-control" id="searchUsers" placeholder="Search by name, username, or email">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Filter by Role</label>
                            <select class="form-control" id="filterRole">
                                <option value="all">All Roles</option>
                                <option value="student">Students</option>
                                <option value="staff">Staff</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Priority</label>
                            <select class="form-control" name="priority">
                                <option value="low">Low</option>
                                <option value="medium" selected>Medium</option>
                                <option value="high">High</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Recipients *</label>
                        <div id="usersList" style="max-height: 200px; overflow-y: auto; border: 1px solid var(--border-color); border-radius: 0.375rem; padding: 0.5rem;">
                            <?php foreach ($users as $user): ?>
                                <div class="user-select-item" data-user-id="<?php echo $user['id']; ?>">
                                    <input type="checkbox" name="recipients[]" value="<?php echo $user['id']; ?>" 
                                           id="user_<?php echo $user['id']; ?>" style="display: none;"
                                           <?php echo $toUserId == $user['id'] ? 'checked' : ''; ?>>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <strong><?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></strong>
                                            <small class="text-muted">(@<?php echo htmlspecialchars($user['username']); ?>)</small>
                                        </div>
                                        <span class="badge bg-<?php echo $user['role'] === 'student' ? 'info' : 'success'; ?>">
                                            <?php echo ucfirst($user['role']); ?>
                                        </span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <small class="text-muted">Click on users to select them as recipients</small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="subject" class="form-label">Subject *</label>
                        <input type="text" class="form-control" id="subject" name="subject" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="content" class="form-label">Message *</label>
                        <textarea class="form-control" id="content" name="content" rows="6" required></textarea>
                    </div>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-paper-plane me-2"></i>Send Message
                        </button>
                        <a href="messages.php" class="btn btn-outline-secondary">
                            <i class="fas fa-times me-2"></i>Cancel
                        </a>
                    </div>
                </form>
            </div>

        <?php elseif ($action === 'bulk'): ?>
            <!-- Bulk Message Form -->
            <div class="compose-form">
                <h4><i class="fas fa-bullhorn me-2"></i>Send Bulk Message</h4>
                <hr>
                
                <form method="POST" action="">
                    <input type="hidden" name="action" value="send_bulk">
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="target_role" class="form-label">Target Audience *</label>
                            <select class="form-control" id="target_role" name="target_role" required>
                                <option value="">Select Target Audience</option>
                                <option value="student">All Students</option>
                                <option value="staff">All Staff</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Priority</label>
                            <select class="form-control" name="priority">
                                <option value="low">Low</option>
                                <option value="medium" selected>Medium</option>
                                <option value="high">High</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="subject" class="form-label">Subject *</label>
                        <input type="text" class="form-control" id="subject" name="subject" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="content" class="form-label">Message *</label>
                        <textarea class="form-control" id="content" name="content" rows="6" required></textarea>
                    </div>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-warning">
                            <i class="fas fa-bullhorn me-2"></i>Send Bulk Message
                        </button>
                        <a href="messages.php" class="btn btn-outline-secondary">
                            <i class="fas fa-times me-2"></i>Cancel
                        </a>
                    </div>
                </form>
            </div>

        <?php elseif ($action === 'view' && $currentMessage): ?>
            <!-- View Message -->
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-envelope me-2"></i><?php echo htmlspecialchars($currentMessage['subject']); ?>
                    </h5>
                    <div>
                        <span class="badge bg-<?php echo $currentMessage['priority'] === 'high' ? 'danger' : ($currentMessage['priority'] === 'medium' ? 'warning' : 'secondary'); ?>">
                            <?php echo ucfirst($currentMessage['priority']); ?> Priority
                        </span>
                    </div>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <strong>From:</strong> 
                            <?php echo htmlspecialchars($currentMessage['sender_first_name'] . ' ' . $currentMessage['sender_last_name']); ?>
                            <small class="text-muted">(@<?php echo htmlspecialchars($currentMessage['sender_username']); ?>)</small>
                            <span class="badge bg-<?php echo $currentMessage['sender_role'] === 'student' ? 'info' : ($currentMessage['sender_role'] === 'staff' ? 'success' : 'danger'); ?> ms-2">
                                <?php echo ucfirst($currentMessage['sender_role']); ?>
                            </span>
                        </div>
                        <small class="text-muted">
                            <?php echo date('M j, Y g:i A', strtotime($currentMessage['created_at'])); ?>
                        </small>
                    </div>
                    
                    <div class="message-content">
                        <?php echo nl2br(htmlspecialchars($currentMessage['content'])); ?>
                    </div>
                    
                    <hr>
                    <div class="d-flex gap-2">
                        <a href="messages.php?action=compose&to=<?php echo $currentMessage['from_user_id']; ?>" class="btn btn-primary btn-sm">
                            <i class="fas fa-reply me-1"></i>Reply
                        </a>
                        <form method="POST" style="display: inline;">
                            <input type="hidden" name="action" value="delete_message">
                            <input type="hidden" name="message_id" value="<?php echo $currentMessage['id']; ?>">
                            <button type="submit" class="btn btn-outline-danger btn-sm" 
                                    onclick="return confirm('Are you sure you want to delete this message?')">
                                <i class="fas fa-trash me-1"></i>Delete
                            </button>
                        </form>
                        <a href="messages.php" class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-arrow-left me-1"></i>Back to Messages
                        </a>
                    </div>
                </div>
            </div>

        <?php else: ?>
            <!-- Message List -->
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-<?php echo $action === 'sent' ? 'paper-plane' : 'inbox'; ?> me-2"></i>
                        <?php echo $action === 'sent' ? 'Sent Messages' : 'Inbox'; ?>
                        (<?php echo number_format($totalMessages); ?>)
                    </h5>
                    <a href="messages.php?action=compose" class="btn btn-primary btn-sm">
                        <i class="fas fa-edit me-1"></i>Compose
                    </a>
                </div>
                <div class="card-body p-0">
                    <?php if (empty($messages)): ?>
                        <div class="text-center py-5">
                            <i class="fas fa-envelope fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No messages found</h5>
                            <p class="text-muted">
                                <?php echo $action === 'sent' ? 'You haven\'t sent any messages yet.' : 'Your inbox is empty.'; ?>
                            </p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($messages as $message): ?>
                            <div class="message-item <?php echo !$message['is_read'] && $message['to_user_id'] == $_SESSION['user_id'] ? 'unread' : ''; ?>"
                                 onclick="window.location.href='messages.php?action=view&id=<?php echo $message['id']; ?>'">
                                <div class="message-header">
                                    <div class="message-sender">
                                        <?php if ($action === 'sent'): ?>
                                            To: <?php echo htmlspecialchars($message['recipient_first_name'] . ' ' . $message['recipient_last_name']); ?>
                                            <span class="badge bg-<?php echo $message['recipient_role'] === 'student' ? 'info' : 'success'; ?> ms-2">
                                                <?php echo ucfirst($message['recipient_role']); ?>
                                            </span>
                                        <?php else: ?>
                                            From: <?php echo htmlspecialchars($message['sender_first_name'] . ' ' . $message['sender_last_name']); ?>
                                            <span class="badge bg-<?php echo $message['sender_role'] === 'student' ? 'info' : ($message['sender_role'] === 'staff' ? 'success' : 'danger'); ?> ms-2">
                                                <?php echo ucfirst($message['sender_role']); ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="badge priority-badge bg-<?php echo $message['priority'] === 'high' ? 'danger' : ($message['priority'] === 'medium' ? 'warning' : 'secondary'); ?>">
                                            <?php echo ucfirst($message['priority']); ?>
                                        </span>
                                        <span class="message-time">
                                            <?php echo date('M j, g:i A', strtotime($message['created_at'])); ?>
                                        </span>
                                    </div>
                                </div>
                                <div class="message-subject">
                                    <?php echo htmlspecialchars($message['subject']); ?>
                                </div>
                                <div class="message-preview">
                                    <?php echo htmlspecialchars(substr($message['content'], 0, 100)) . (strlen($message['content']) > 100 ? '...' : ''); ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Pagination -->
            <?php if ($totalPages > 1): ?>
                <nav class="mt-4">
                    <ul class="pagination justify-content-center">
                        <?php if ($page > 1): ?>
                            <li class="page-item">
                                <a class="page-link" href="?action=<?php echo $action; ?>&page=<?php echo $page - 1; ?>">
                                    <i class="fas fa-chevron-left"></i>
                                </a>
                            </li>
                        <?php endif; ?>
                        
                        <?php for ($i = max(1, $page - 2); $i <= min($totalPages, $page + 2); $i++): ?>
                            <li class="page-item <?php echo $i === $page ? 'active' : ''; ?>">
                                <a class="page-link" href="?action=<?php echo $action; ?>&page=<?php echo $i; ?>">
                                    <?php echo $i; ?>
                                </a>
                            </li>
                        <?php endfor; ?>
                        
                        <?php if ($page < $totalPages): ?>
                            <li class="page-item">
                                <a class="page-link" href="?action=<?php echo $action; ?>&page=<?php echo $page + 1; ?>">
                                    <i class="fas fa-chevron-right"></i>
                                </a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </nav>
            <?php endif; ?>
        <?php endif; ?>
    </main>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // User selection for compose form
        document.querySelectorAll('.user-select-item').forEach(item => {
            item.addEventListener('click', function() {
                const checkbox = this.querySelector('input[type="checkbox"]');
                checkbox.checked = !checkbox.checked;
                this.classList.toggle('selected', checkbox.checked);
            });
        });

        // Search and filter users
        document.getElementById('searchUsers')?.addEventListener('input', function() {
            const search = this.value.toLowerCase();
            const role = document.getElementById('filterRole').value;
            filterUsers(search, role);
        });

        document.getElementById('filterRole')?.addEventListener('change', function() {
            const search = document.getElementById('searchUsers').value.toLowerCase();
            const role = this.value;
            filterUsers(search, role);
        });

        function filterUsers(search, role) {
            document.querySelectorAll('.user-select-item').forEach(item => {
                const text = item.textContent.toLowerCase();
                const userRole = item.querySelector('.badge').textContent.toLowerCase();
                
                const matchesSearch = !search || text.includes(search);
                const matchesRole = role === 'all' || userRole.includes(role);
                
                item.style.display = matchesSearch && matchesRole ? 'block' : 'none';
            });
        }

        // Auto-refresh message count every 30 seconds
        setInterval(() => {
            fetch('messages.php?action=count')
                .then(response => response.json())
                .then(data => {
                    if (data.unread > 0) {
                        document.querySelector('.nav-link .badge')?.textContent = data.unread;
                    }
                })
                .catch(() => {});
        }, 30000);
    </script>
</body>
</html>
