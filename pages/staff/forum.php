<?php
require_once '../../includes/config.php';
require_once '../../includes/auth.php';

// Require staff login
requireRole('staff');

$message = '';
$error = '';

// Handle new message
if ($_POST && isset($_POST['action']) && $_POST['action'] === 'send_message') {
    if (validateCSRFToken($_POST['csrf_token'] ?? '')) {
        $content = sanitizeInput($_POST['content']);

        if (!empty($content)) {
            $stmt = $pdo->prepare("INSERT INTO staff_chat_messages (user_id, content) VALUES (?, ?)");
            if ($stmt->execute([$_SESSION['user_id'], $content])) {
                // Redirect to prevent resubmission
                header('Location: forum.php');
                exit();
            } else {
                $error = 'Failed to send message.';
            }
        } else {
            $error = 'Please enter a message.';
        }
    }
}

// Get chat messages
try {
    $stmt = $pdo->prepare("
        SELECT scm.*, u.first_name, u.last_name, u.role
        FROM staff_chat_messages scm
        JOIN users u ON scm.user_id = u.id
        ORDER BY scm.created_at ASC
        LIMIT 100
    ");
    $stmt->execute();
    $messages = $stmt->fetchAll();

} catch (PDOException $e) {
    error_log("Staff Chat error: " . $e->getMessage());
    $messages = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Forum | LearnConnect Portal</title>

    <?php include '../../includes/portal_styles.php'; ?>

    <!-- Favicon -->
    <link rel="shortcut icon" href="../../images/scholarship.png" type="image/x-icon">

    <!-- Page-specific styles -->
    <style>
        .chat-messages {
            height: 400px;
            overflow-y: auto;
            padding: 1rem;
            background: #f8fafc;
            border-radius: 0.5rem;
            margin-bottom: 1rem;
            border: 1px solid #e2e8f0;
        }

        .message-bubble {
            border-radius: 18px;
            padding: 1rem 1.5rem;
            margin-bottom: 1rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            max-width: 80%;
            position: relative;
        }

        /* Different colors for different users */
        .message-bubble.user-message {
            background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
            color: white;
            margin-left: auto;
            border-bottom-right-radius: 6px;
        }

        .message-bubble.other-message {
            background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
            color: #1e293b;
            margin-right: auto;
            border-bottom-left-radius: 6px;
        }

        .message-bubble:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .message-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.5rem;
        }

        .message-author {
            display: flex;
            align-items: center;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .user-message .message-author {
            color: rgba(255, 255, 255, 0.9);
        }

        .other-message .message-author {
            color: #475569;
        }

        .message-content {
            line-height: 1.6;
        }

        .user-message .message-content {
            color: white;
        }

        .other-message .message-content {
            color: #1e293b;
        }

        .message-time {
            font-size: 0.8rem;
            opacity: 0.7;
        }

        .empty-state {
            color: #64748b !important;
            text-align: center;
            padding: 3rem;
        }

        .empty-state h5 {
            color: #475569 !important;
        }

        .author-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            color: var(--white);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.8rem;
            font-weight: 600;
            margin-right: 0.5rem;
        }

        .message-time {
            font-size: 0.8rem;
            color: var(--text-muted);
        }

        .message-content {
            color: var(--dark);
            line-height: 1.5;
        }

        .empty-chat {
            text-align: center;
            padding: 3rem;
            color: var(--text-muted);
        }

        .empty-chat i {
            font-size: 3rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }

        .chat-input-form {
            display: flex;
            gap: 0.5rem;
        }

        .chat-input {
            flex: 1;
            border: 2px solid var(--light);
            border-radius: 2rem;
            padding: 0.75rem 1.5rem;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .chat-input:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.1);
        }

        .send-btn {
            background: linear-gradient(135deg, var(--primary), var(--accent));
            border: none;
            border-radius: 50%;
            width: 48px;
            height: 48px;
            color: var(--white);
            font-size: 1.2rem;
            transition: all 0.3s ease;
        }

        .send-btn:hover {
            transform: scale(1.1);
            box-shadow: 0 4px 12px rgba(139, 92, 246, 0.3);
        }

        @media (max-width: 768px) {
            .chat-messages {
                height: 300px;
            }

            .message-bubble {
                padding: 0.75rem;
            }

            .author-avatar {
                width: 28px;
                height: 28px;
                font-size: 0.7rem;
            }
        }
    </style>
</head>
<body data-bs-spy="scroll" data-bs-target="#navbarNav">
    <?php include '../../includes/staff_navbar.php'; ?>

    <!-- Header -->
    <div class="dashboard-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8" data-aos="fade-right">
                    <h1 class="dashboard-title">Staff Chat</h1>
                    <p class="dashboard-subtitle">Private communication for staff members</p>
                </div>
                <div class="col-md-4 text-md-end" data-aos="fade-left">
                    <div class="text-white">
                        <i class="fas fa-users-cog me-2"></i>Staff Forum
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Content -->
    <div class="container my-5">
        <div class="row">
            <div class="col-12">
                <div class="card" data-aos="fade-up">
                    <div class="card-header">
                        <h5><i class="fas fa-users-cog me-2 text-primary"></i>Staff Chat Room</h5>
                    </div>
                    <div class="card-body">
                        <div class="online-count mb-3">
                            <i class="fas fa-circle text-success me-2"></i>
                            <span id="onlineCount">
                                <?php
                                // Get count of staff
                                $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM users WHERE role = 'staff' AND is_active = 1");
                                $stmt->execute();
                                echo $stmt->fetch()['count'];
                                ?> Staff Online
                            </span>
                        </div>

                        <!-- Chat Messages Area -->
                        <div class="chat-messages" id="chatMessages">
                    <?php if (empty($messages)): ?>
                        <div class="empty-state text-center py-5">
                            <i class="fas fa-comments fa-3x text-muted mb-3"></i>
                            <h5>Welcome to Staff Chat!</h5>
                            <p class="text-muted">Start the conversation with your colleagues.</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($messages as $index => $msg): ?>
                            <div class="message-bubble <?php echo $msg['user_id'] == $_SESSION['user_id'] ? 'user-message' : 'other-message'; ?>" data-aos="fade-up" data-aos-delay="<?php echo $index * 50; ?>">
                                <div class="message-header">
                                    <div class="message-author">
                                        <div class="author-avatar">
                                            <?php echo strtoupper(substr($msg['first_name'], 0, 1) . substr($msg['last_name'], 0, 1)); ?>
                                        </div>
                                        Dr. <?php echo htmlspecialchars($msg['first_name'] . ' ' . $msg['last_name']); ?>
                                        <span class="role-badge role-faculty">Faculty</span>
                                    </div>
                                    <div class="message-time"><?php echo timeAgo($msg['created_at']); ?></div>
                                </div>
                                <div class="message-content">
                                    <?php echo nl2br(htmlspecialchars($msg['content'])); ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <!-- Chat Input Area -->
                <div class="card-footer bg-light">
                    <?php if ($error): ?>
                        <div class="alert alert-danger alert-sm mb-3">
                            <i class="fas fa-exclamation-circle me-2"></i><?php echo $error; ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" class="d-flex align-items-end gap-3" id="chatForm">
                        <input type="hidden" name="action" value="send_message">
                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">

                        <div class="flex-grow-1">
                            <textarea class="form-control" name="content" rows="2"
                                    placeholder="Type your message..." required id="messageInput"
                                    style="border-radius: 25px; resize: none;"></textarea>
                        </div>
                        <button type="submit" class="btn btn-gradient-staff" style="border-radius: 50%; width: 50px; height: 50px;" id="sendBtn">
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>

    </div>

    <?php include '../../includes/portal_scripts.php'; ?>

    <script>

        // Auto-scroll to bottom of chat
        function scrollToBottom() {
            const chatMessages = document.getElementById('chatMessages');
            if (chatMessages) {
                chatMessages.scrollTop = chatMessages.scrollHeight;
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            // Scroll to bottom on page load
            scrollToBottom();

            // Focus on message input
            const messageInput = document.getElementById('messageInput');
            if (messageInput) {
                messageInput.focus();
            }

            // Handle Enter key for sending messages (Enter to submit, Shift+Enter for new line)
            if (messageInput) {
                messageInput.addEventListener('keydown', function(e) {
                    if (e.key === 'Enter' && !e.shiftKey) {
                        e.preventDefault();
                        const form = this.closest('form');
                        if (this.value.trim()) {
                            form.submit();
                        }
                    }
                });
            }

            // Add loading state to send button
            const chatForm = document.getElementById('chatForm');
            if (chatForm) {
                chatForm.addEventListener('submit', function() {
                    const sendBtn = document.getElementById('sendBtn');
                    const messageInput = document.getElementById('messageInput');

                    if (sendBtn && messageInput.value.trim()) {
                        sendBtn.disabled = true;
                        sendBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                    }
                });
            }

            // Auto-resize textarea
            if (messageInput) {
                messageInput.addEventListener('input', function() {
                    this.style.height = 'auto';
                    this.style.height = Math.min(this.scrollHeight, 120) + 'px';
                });
            }
        });

        // Auto-refresh chat every 10 seconds (optional - you can remove this if you don't want auto-refresh)
        setInterval(function() {
            // Only refresh if user is not typing
            const messageInput = document.getElementById('messageInput');
            if (messageInput && !messageInput.value.trim() && document.hasFocus()) {
                location.reload();
            }
        }, 10000);
    </script>
</body>
</html>
