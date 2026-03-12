<?php
require_once '../../includes/config.php';
require_once '../../includes/auth.php';

// Require staff login
requireRole('staff');

$message = '';
$error = '';

// Handle sending message
if ($_POST && isset($_POST['action']) && $_POST['action'] === 'send_message') {
    if (validateCSRFToken($_POST['csrf_token'] ?? '')) {
        $receiverId = (int)$_POST['receiver_id'];
        $subject = sanitizeInput($_POST['subject']);
        $content = sanitizeInput($_POST['content']);
        
        if ($receiverId && !empty($subject) && !empty($content)) {
            $stmt = $pdo->prepare("INSERT INTO private_messages (sender_id, receiver_id, subject, content) VALUES (?, ?, ?, ?)");
            if ($stmt->execute([$_SESSION['user_id'], $receiverId, $subject, $content])) {
                $message = 'Message sent successfully!';
            } else {
                $error = 'Failed to send message.';
            }
        } else {
            $error = 'Please fill in all fields.';
        }
    }
}

// Handle marking message as read
if ($_GET && isset($_GET['read']) && is_numeric($_GET['read'])) {
    $messageId = (int)$_GET['read'];
    $stmt = $pdo->prepare("UPDATE private_messages SET is_read = 1 WHERE id = ? AND receiver_id = ?");
    $stmt->execute([$messageId, $_SESSION['user_id']]);
}

// Handle chat view - get conversation between two users
$chatUserId = isset($_GET['chat']) ? (int)$_GET['chat'] : null;
$conversation = [];
if ($chatUserId) {
    try {
        // Get conversation between current user and selected user
        $stmt = $pdo->prepare("
            SELECT pm.*,
                   sender.first_name as sender_first_name, sender.last_name as sender_last_name, sender.role as sender_role,
                   receiver.first_name as receiver_first_name, receiver.last_name as receiver_last_name, receiver.role as receiver_role
            FROM private_messages pm
            JOIN users sender ON pm.sender_id = sender.id
            JOIN users receiver ON pm.receiver_id = receiver.id
            WHERE (pm.sender_id = ? AND pm.receiver_id = ? AND pm.is_deleted_by_sender = 0)
               OR (pm.sender_id = ? AND pm.receiver_id = ? AND pm.is_deleted_by_receiver = 0)
            ORDER BY pm.created_at ASC
        ");
        $stmt->execute([$_SESSION['user_id'], $chatUserId, $chatUserId, $_SESSION['user_id']]);
        $conversation = $stmt->fetchAll();

        // Mark messages as read
        $stmt = $pdo->prepare("UPDATE private_messages SET is_read = 1 WHERE sender_id = ? AND receiver_id = ? AND is_read = 0");
        $stmt->execute([$chatUserId, $_SESSION['user_id']]);

        // Get chat partner info
        $stmt = $pdo->prepare("SELECT first_name, last_name, role FROM users WHERE id = ?");
        $stmt->execute([$chatUserId]);
        $chatPartner = $stmt->fetch();

    } catch (PDOException $e) {
        error_log("Chat error: " . $e->getMessage());
        $conversation = [];
        $chatPartner = null;
    }
}

// Get messages
try {
    $tab = $_GET['tab'] ?? 'inbox';
    
    if ($tab === 'inbox') {
        $stmt = $pdo->prepare("
            SELECT pm.*, u.first_name, u.last_name, u.role, u.student_id, u.staff_id 
            FROM private_messages pm 
            JOIN users u ON pm.sender_id = u.id 
            WHERE pm.receiver_id = ? AND pm.is_deleted_by_receiver = 0
            ORDER BY pm.created_at DESC
        ");
        $stmt->execute([$_SESSION['user_id']]);
    } else {
        $stmt = $pdo->prepare("
            SELECT pm.*, u.first_name, u.last_name, u.role, u.student_id, u.staff_id 
            FROM private_messages pm 
            JOIN users u ON pm.receiver_id = u.id 
            WHERE pm.sender_id = ? AND pm.is_deleted_by_sender = 0
            ORDER BY pm.created_at DESC
        ");
        $stmt->execute([$_SESSION['user_id']]);
    }
    $messages = $stmt->fetchAll();
    
    // Get all users for compose dropdown
    $stmt = $pdo->prepare("SELECT id, first_name, last_name, role, student_id, staff_id FROM users WHERE id != ? AND is_active = 1 ORDER BY role DESC, first_name");
    $stmt->execute([$_SESSION['user_id']]);
    $users = $stmt->fetchAll();
    
} catch (PDOException $e) {
    error_log("Staff Messages error: " . $e->getMessage());
    $messages = [];
    $users = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages | LearnConnect Portal</title>

    <?php include '../../includes/portal_styles.php'; ?>

    <!-- Favicon -->
    <link rel="shortcut icon" href="../../images/scholarship.png" type="image/x-icon">

    <style>
        /* Messages-specific styles */
        .messages-container {
            max-width: 1400px;
            margin: 2rem auto;
            padding: 0 1rem;
        }

        .messages-card {
            background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-md);
            overflow: hidden;
            margin-bottom: 2rem;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .messages-header {
            background: var(--staff-gradient);
            color: white;
            padding: 2rem;
            position: relative;
            overflow: hidden;
        }

        .messages-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grid" width="10" height="10" patternUnits="userSpaceOnUse"><path d="M 10 0 L 0 0 0 10" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="0.5"/></pattern></defs><rect width="100" height="100" fill="url(%23grid)"/></svg>');
            opacity: 0.3;
        }

        .messages-header .container {
            position: relative;
            z-index: 1;
        }

        .messages-title {
            font-size: 2rem;
            font-weight: 800;
            margin: 0;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }

        .messages-subtitle {
            opacity: 0.9;
            font-size: 1.1rem;
            margin-top: 0.5rem;
        }

        .message-item {
            background: linear-gradient(135deg, #2d3748 0%, #4a5568 100%);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: var(--border-radius);
            padding: 1.5rem;
            margin-bottom: 1rem;
            transition: var(--transition);
            cursor: pointer;
            position: relative;
            border-left: 4px solid var(--staff-gradient);
            color: white;
        }

        .message-item:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        .message-item.unread {
            border-left: 4px solid var(--warning-color);
            background: linear-gradient(135deg, rgba(245, 158, 11, 0.05) 0%, rgba(245, 158, 11, 0.02) 100%);
        }

        .sender-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--staff-gradient);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 0.9rem;
        }

        .message-subject {
            font-weight: 600;
            color: var(--dark-color);
        }

        .message-preview {
            line-height: 1.5;
        }

        .compose-btn {
            background: var(--staff-gradient);
            border: none;
            border-radius: var(--border-radius-sm);
            color: white;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            transition: var(--transition);
        }

        .compose-btn:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
            color: white;
        }
            background: #fff5f5;
        }

        .message-sender {
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 0.5rem;
        }

        .message-subject {
            font-size: 1.1rem;
            font-weight: 500;
            color: #495057;
            margin-bottom: 0.5rem;
        }

        .message-preview {
            color: #6c757d;
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }

        .message-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.8rem;
            color: #adb5bd;
        }

        /* Role badges are now handled by portal_styles.php */

        /* Enhanced text colors for dark backgrounds */
        .message-sender {
            color: #e2e8f0 !important;
            font-weight: 600;
        }

        .message-subject {
            color: #f1f5f9 !important;
        }

        .message-preview {
            color: #cbd5e0 !important;
        }

        .message-meta {
            color: #a0aec0 !important;
        }

        .empty-chat {
            color: #cbd5e0 !important;
        }

        /* Tab styling for dark theme */
        .nav-tabs {
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .nav-tabs .nav-link {
            color: #cbd5e0;
            border: none;
        }

        .nav-tabs .nav-link.active {
            background: var(--staff-gradient);
            color: white;
            border: none;
        }

        .compose-btn {
            background: var(--staff-gradient);
            border: none;
            border-radius: 50px;
            padding: 0.75rem 2rem;
            color: white;
            font-weight: 600;
            transition: var(--transition);
        }

        .compose-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 154, 158, 0.4);
        }

        .empty-state {
            text-align: center;
            padding: 3rem;
            color: #6c757d;
        }

        .empty-state i {
            font-size: 4rem;
            margin-bottom: 1rem;
            opacity: 0.5;
            color: #ff9a9e;
        }

        /* Message Actions */
        .message-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .message-content-wrapper {
            flex: 1;
            cursor: pointer;
        }

        .message-actions {
            display: flex;
            gap: 0.5rem;
            opacity: 1;
            transition: all 0.3s ease;
        }

        .message-actions .btn {
            font-weight: 600;
            border-radius: 20px;
            padding: 0.4rem 1rem;
            font-size: 0.8rem;
            transition: all 0.3s ease;
        }

        .message-actions .btn-outline-primary {
            background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
            border: none;
            color: white;
            box-shadow: 0 2px 8px rgba(139, 92, 246, 0.3);
        }

        .message-actions .btn-outline-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(139, 92, 246, 0.4);
        }

        .message-actions .btn-outline-success {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            border: none;
            color: white;
            box-shadow: 0 2px 8px rgba(16, 185, 129, 0.3);
        }

        .message-actions .btn-outline-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.4);
        }

        /* Chat Interface */
        .chat-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1050;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .chat-container {
            background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
            border-radius: 15px;
            width: 90%;
            max-width: 600px;
            height: 80vh;
            display: flex;
            flex-direction: column;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .chat-header {
            background: var(--primary-gradient);
            color: white;
            padding: 1rem;
            border-radius: 15px 15px 0 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .chat-user-info {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .chat-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
        }

        .chat-messages {
            flex: 1;
            overflow-y: auto;
            padding: 1rem;
            background: linear-gradient(135deg, #2d3748 0%, #4a5568 100%);
        }

        .chat-message {
            margin-bottom: 1rem;
        }

        .chat-message.sent {
            text-align: right;
        }

        .chat-message.received {
            text-align: left;
        }

        .chat-message .message-bubble {
            display: inline-block;
            max-width: 70%;
            padding: 0.75rem 1rem;
            border-radius: 18px;
            background: linear-gradient(135deg, #4a5568 0%, #718096 100%);
            color: white;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .chat-message.sent .message-bubble {
            background: var(--staff-gradient);
            color: white;
            font-weight: 500;
        }

        .chat-message .message-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.5rem;
            font-size: 0.85rem;
        }

        .chat-message .message-time {
            text-align: right;
            margin-bottom: 0.5rem;
            font-size: 0.75rem;
        }

        .chat-message.sent .message-header,
        .chat-message.sent .message-time {
            color: rgba(255, 255, 255, 0.8);
        }

        .chat-input-area {
            padding: 1rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
            border-radius: 0 0 15px 15px;
        }

        .empty-chat {
            text-align: center;
            padding: 3rem 1rem;
            color: #6c757d;
        }

        .empty-chat i {
            font-size: 3rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }

        @media (max-width: 768px) {
            .messages-container {
                margin: 1rem auto;
                padding: 0 0.5rem;
            }

            .messages-content {
                padding: 1rem;
            }

            .message-item {
                padding: 1rem;
            }

            .chat-container {
                width: 95%;
                height: 90vh;
            }
        }
    </style>
</head>
<body data-bs-spy="scroll" data-bs-target="#navbarNav">
    <?php include '../../includes/staff_navbar.php'; ?>

    <!-- Modern Messages Header -->
    <div class="messages-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="messages-title">
                        <i class="fas fa-envelope me-2"></i>Staff Messages
                    </h1>
                    <p class="messages-subtitle">Communicate with students and colleagues</p>
                </div>
                <div class="col-md-4 text-md-end">
                    <button class="btn btn-light btn-modern" data-bs-toggle="modal" data-bs-target="#composeModal">
                        <i class="fas fa-plus me-2"></i>Compose Message
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="messages-container">
        <!-- Alert Messages -->
        <?php if ($error): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert" data-aos="fade-down">
                <i class="fas fa-exclamation-circle me-2"></i><?php echo $error; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if ($message): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert" data-aos="fade-down">
                <i class="fas fa-check-circle me-2"></i><?php echo $message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="messages-card" data-aos="fade-up">
            <!-- Tabs -->
            <div class="card-header">
                <ul class="nav nav-tabs card-header-tabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <a class="nav-link <?php echo $tab === 'inbox' ? 'active' : ''; ?>" href="?tab=inbox">
                            <i class="fas fa-inbox me-2"></i>Inbox
                            <?php
                            $unreadCount = array_filter($messages, function($msg) use ($tab) {
                                return $tab === 'inbox' && !$msg['is_read'];
                            });
                            if ($tab === 'inbox' && count($unreadCount) > 0): ?>
                                <span class="badge bg-warning ms-1"><?php echo count($unreadCount); ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link <?php echo $tab === 'sent' ? 'active' : ''; ?>" href="?tab=sent">
                            <i class="fas fa-paper-plane me-2"></i>Sent
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Messages Content -->
            <div class="card-body">
                <?php if (empty($messages)): ?>
                    <div class="empty-state" data-aos="fade-up">
                        <i class="fas fa-envelope-open"></i>
                        <h5>No messages found</h5>
                        <p>Your <?php echo $tab; ?> is empty. Start communicating with students and colleagues!</p>
                        <button class="btn btn-gradient-staff btn-modern" data-bs-toggle="modal" data-bs-target="#composeModal">
                            <i class="fas fa-plus me-2"></i>Send Message
                        </button>
                    </div>
                <?php else: ?>
                    <div class="messages-list">
                        <?php foreach ($messages as $index => $msg): ?>
                            <div class="message-item <?php echo !$msg['is_read'] && $tab === 'inbox' ? 'unread' : ''; ?>"
                                 onclick="<?php echo $tab === 'inbox' && !$msg['is_read'] ? 'markAsRead(' . $msg['id'] . ')' : ''; ?>"
                                 data-aos="fade-up" data-aos-delay="<?php echo $index * 100; ?>">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div class="flex-grow-1">
                                        <div class="message-sender d-flex align-items-center mb-2">
                                            <div class="sender-avatar me-2">
                                                <?php echo strtoupper(substr($msg['first_name'], 0, 1) . substr($msg['last_name'], 0, 1)); ?>
                                            </div>
                                            <div>
                                                <strong><?php echo htmlspecialchars($msg['first_name'] . ' ' . $msg['last_name']); ?></strong>
                                                <span class="badge bg-<?php echo $msg['role'] === 'staff' ? 'primary' : 'info'; ?> ms-2">
                                                    <?php echo ucfirst($msg['role']); ?>
                                                </span>
                                                <?php if ($msg['student_id']): ?>
                                                    <small class="text-muted ms-2">(<?php echo htmlspecialchars($msg['student_id']); ?>)</small>
                                                <?php elseif ($msg['staff_id']): ?>
                                                    <small class="text-muted ms-2">(<?php echo htmlspecialchars($msg['staff_id']); ?>)</small>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <h6 class="message-subject mb-2"><?php echo htmlspecialchars($msg['subject']); ?></h6>
                                        <p class="message-preview text-muted mb-2">
                                            <?php echo htmlspecialchars(substr($msg['content'], 0, 120)) . (strlen($msg['content']) > 120 ? '...' : ''); ?>
                                        </p>
                                        <div class="message-meta">
                                            <small class="text-muted">
                                                <i class="fas fa-clock me-1"></i><?php echo timeAgo($msg['created_at']); ?>
                                            </small>
                                        </div>
                                    </div>
                                    <div class="message-actions">
                                        <?php if (!$msg['is_read'] && $tab === 'inbox'): ?>
                                            <span class="badge bg-warning mb-2 glow">New</span>
                                        <?php endif; ?>
                                        <div class="btn-group-vertical btn-group-sm">
                                            <?php if ($tab === 'inbox'): ?>
                                                <button class="btn btn-outline-primary btn-sm" onclick="event.stopPropagation(); openReplyModal(<?php echo $msg['sender_id']; ?>, '<?php echo htmlspecialchars($msg['first_name'] . ' ' . $msg['last_name'], ENT_QUOTES); ?>')">
                                                    <i class="fas fa-reply me-1"></i>Reply
                                                </button>
                                                <button class="btn btn-outline-success btn-sm" onclick="event.stopPropagation(); window.location.href='?chat=<?php echo $msg['sender_id']; ?>'">
                                                    <i class="fas fa-comments me-1"></i>Chat
                                                </button>
                                            <?php else: ?>
                                                <button class="btn btn-outline-success btn-sm" onclick="event.stopPropagation(); window.location.href='?chat=<?php echo $msg['receiver_id']; ?>'">
                                                    <i class="fas fa-comments me-1"></i>Chat
                                                </button>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Chat Interface -->
    <?php if ($chatUserId && $chatPartner): ?>
    <div class="chat-overlay" id="chatOverlay">
        <div class="chat-container">
            <div class="chat-header">
                <div class="chat-user-info">
                    <div class="chat-avatar">
                        <?php echo strtoupper(substr($chatPartner['first_name'], 0, 1) . substr($chatPartner['last_name'], 0, 1)); ?>
                    </div>
                    <div>
                        <h6 class="mb-0"><?php echo htmlspecialchars($chatPartner['first_name'] . ' ' . $chatPartner['last_name']); ?></h6>
                        <small class="text-muted"><?php echo ucfirst($chatPartner['role']); ?></small>
                    </div>
                </div>
                <div class="chat-actions">
                    <button class="btn btn-sm btn-outline-light" onclick="window.location.href='messages.php'">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>

            <div class="chat-messages" id="chatMessages">
                <?php if (empty($conversation)): ?>
                    <div class="empty-chat">
                        <i class="fas fa-comments"></i>
                        <p>No messages yet. Start the conversation!</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($conversation as $msg): ?>
                        <div class="chat-message <?php echo $msg['sender_id'] == $_SESSION['user_id'] ? 'sent' : 'received'; ?>">
                            <div class="message-bubble">
                                <?php if ($msg['subject'] !== 'Chat Message' && $msg['subject'] !== 'Reply'): ?>
                                    <div class="message-header">
                                        <strong><?php echo htmlspecialchars($msg['subject']); ?></strong>
                                        <small class="text-muted"><?php echo timeAgo($msg['created_at']); ?></small>
                                    </div>
                                <?php else: ?>
                                    <div class="message-time">
                                        <small class="text-muted"><?php echo timeAgo($msg['created_at']); ?></small>
                                    </div>
                                <?php endif; ?>
                                <div class="message-text">
                                    <?php echo nl2br(htmlspecialchars($msg['content'])); ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <div class="chat-input-area">
                <form method="POST" class="d-flex gap-2">
                    <input type="hidden" name="action" value="send_message">
                    <input type="hidden" name="receiver_id" value="<?php echo $chatUserId; ?>">
                    <input type="hidden" name="subject" value="Chat Message">
                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">

                    <textarea class="form-control" name="content" rows="1" placeholder="Type your message..." required style="resize: none; border-radius: 25px;"></textarea>
                    <button type="submit" class="btn" style="background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%); border: none; border-radius: 50%; width: 45px; height: 45px; color: white; font-weight: 600; box-shadow: 0 4px 12px rgba(139, 92, 246, 0.3); transition: all 0.3s ease;">
                        <i class="fas fa-paper-plane"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Compose Modal -->
    <div class="modal fade" id="composeModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-paper-plane me-2"></i>Compose Message
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="send_message">
                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">

                        <div class="mb-3">
                            <label for="receiver_id" class="form-label">To *</label>
                            <select class="form-select" id="receiver_id" name="receiver_id" required>
                                <option value="">Select recipient...</option>
                                <optgroup label="Staff Members">
                                    <?php foreach ($users as $user): ?>
                                        <?php if ($user['role'] === 'staff'): ?>
                                            <option value="<?php echo $user['id']; ?>">
                                                Dr. <?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?>
                                                <?php if ($user['staff_id']): ?>
                                                    - <?php echo $user['staff_id']; ?>
                                                <?php endif; ?>
                                            </option>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </optgroup>
                                <optgroup label="Students">
                                    <?php foreach ($users as $user): ?>
                                        <?php if ($user['role'] === 'student'): ?>
                                            <option value="<?php echo $user['id']; ?>">
                                                <?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?>
                                                <?php if ($user['student_id']): ?>
                                                    - <?php echo $user['student_id']; ?>
                                                <?php endif; ?>
                                            </option>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </optgroup>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="subject" class="form-label">Subject *</label>
                            <input type="text" class="form-control" id="subject" name="subject" required
                                   placeholder="Enter message subject">
                        </div>

                        <div class="mb-3">
                            <label for="content" class="form-label">Message *</label>
                            <textarea class="form-control" id="content" name="content" rows="6" required
                                      placeholder="Type your message here..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="fas fa-times me-2"></i>Cancel
                        </button>
                        <button type="submit" class="btn btn-gradient-staff btn-modern">
                            <i class="fas fa-paper-plane me-2"></i>Send Message
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php include '../../includes/portal_scripts.php'; ?>

    <script>
            offset: 100
        });

        function markAsRead(messageId) {
            window.location.href = '?read=' + messageId + '&tab=inbox';
        }

        function openReplyModal(receiverId, receiverName) {
            // Set the receiver
            document.getElementById('receiver_id').value = receiverId;

            // Set a default subject for replies
            document.getElementById('subject').value = 'Reply';

            // Update modal title
            document.querySelector('#composeModal .modal-title').innerHTML =
                '<i class="fas fa-reply me-2"></i>Reply to ' + receiverName;

            // Focus on content field instead of subject
            setTimeout(() => {
                document.getElementById('content').focus();
            }, 500);

            // Show the modal
            const modal = new bootstrap.Modal(document.getElementById('composeModal'));
            modal.show();
        }

        // Auto-scroll chat to bottom
        <?php if ($chatUserId): ?>
        document.addEventListener('DOMContentLoaded', function() {
            const chatMessages = document.getElementById('chatMessages');
            if (chatMessages) {
                chatMessages.scrollTop = chatMessages.scrollHeight;
            }
        });
        <?php endif; ?>

        document.addEventListener('DOMContentLoaded', function() {
            // Add loading states to forms
            document.querySelectorAll('form').forEach(form => {
                form.addEventListener('submit', function() {
                    const submitBtn = form.querySelector('button[type="submit"]');
                    if (submitBtn) {
                        submitBtn.classList.add('loading');
                        submitBtn.disabled = true;
                    }
                });
            });

            // Add hover effects to message items
            document.querySelectorAll('.message-item').forEach(item => {
                item.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-2px)';
                });

                item.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });

            // Auto-focus on recipient select when modal opens
            const composeModal = document.getElementById('composeModal');
            if (composeModal) {
                composeModal.addEventListener('shown.bs.modal', function() {
                    document.getElementById('receiver_id').focus();
                });
            }

            // Add character counter to message textarea
            const messageTextarea = document.getElementById('content');
            if (messageTextarea) {
                const maxLength = 1000;
                const counter = document.createElement('small');
                counter.className = 'text-muted';
                counter.style.float = 'right';
                messageTextarea.parentNode.appendChild(counter);

                function updateCounter() {
                    const remaining = maxLength - messageTextarea.value.length;
                    counter.textContent = `${remaining} characters remaining`;
                    counter.style.color = remaining < 100 ? '#dc3545' : '#6c757d';
                }

                messageTextarea.addEventListener('input', updateCounter);
                updateCounter();
            }
        });
    </script>
</body>
</html>
