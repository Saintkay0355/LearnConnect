<?php
require_once '../../includes/config.php';
require_once '../../includes/auth.php';

// Require student login
requireRole('student');

$message = '';
$error = '';

// Handle new message
if ($_POST && isset($_POST['action']) && $_POST['action'] === 'send_message') {
    if (validateCSRFToken($_POST['csrf_token'] ?? '')) {
        $content = sanitizeInput($_POST['content']);

        if (!empty($content)) {
            $stmt = $pdo->prepare("INSERT INTO student_chat_messages (user_id, content) VALUES (?, ?)");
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
        FROM student_chat_messages scm
        JOIN users u ON scm.user_id = u.id
        ORDER BY scm.created_at ASC
        LIMIT 100
    ");
    $stmt->execute();
    $messages = $stmt->fetchAll();

} catch (PDOException $e) {
    error_log("Student Chat error: " . $e->getMessage());
    $messages = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Forum | LearnConnect Portal</title>

    <?php include '../../includes/portal_styles.php'; ?>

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
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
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
            line-height: 1.6;
        }

        .user-message .message-content {
            color: white;
        }

        .other-message .message-content {
            color: #1e293b;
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
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            border: none;
            border-radius: 50%;
            width: 48px;
            height: 48px;
            color: white;
            font-size: 1.2rem;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
        }

        .send-btn:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 20px rgba(16, 185, 129, 0.5);
            background: linear-gradient(135deg, #059669 0%, #047857 100%);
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
    <?php include '../../includes/student_navbar.php'; ?>

    <!-- Header -->
    <div class="dashboard-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8" data-aos="fade-right">
                    <h1 class="dashboard-title">Student Chat</h1>
                    <p class="dashboard-subtitle">Connect with your fellow students</p>
                </div>
                <div class="col-md-4 text-md-end" data-aos="fade-left">
                    <div class="text-white">
                        <i class="fas fa-users me-2"></i>Student Forum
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
                        <h5><i class="fas fa-comments me-2 text-primary"></i>Student Chat Room</h5>
                    </div>
                    <div class="card-body">
                        <div class="online-count mb-3">
                            <i class="fas fa-circle text-success me-2"></i>
                            <span id="onlineCount">
                                <?php
                                // Get count of students
                                $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM users WHERE role = 'student' AND is_active = 1");
                                $stmt->execute();
                                echo $stmt->fetch()['count'];
                                ?> Students Online
                            </span>
                        </div>

                        <!-- Chat Messages Area -->
                        <div class="chat-messages" id="chatMessages">
                <?php if (empty($messages)): ?>
                    <div class="empty-chat">
                        <i class="fas fa-comments"></i>
                        <h5>Welcome to Student Chat!</h5>
                        <p>Start a conversation with your fellow students. Share ideas, ask questions, and collaborate!</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($messages as $message): ?>
                        <div class="message-bubble <?php echo $message['user_id'] == $_SESSION['user_id'] ? 'user-message' : 'other-message'; ?>">
                            <div class="message-header">
                                <div class="message-author">
                                    <div class="author-avatar">
                                        <?php echo strtoupper(substr($message['first_name'], 0, 1) . substr($message['last_name'], 0, 1)); ?>
                                    </div>
                                    <?php echo htmlspecialchars($message['first_name'] . ' ' . $message['last_name']); ?>
                                </div>
                                <div class="message-time"><?php echo timeAgo($message['created_at']); ?></div>
                            </div>
                            <div class="message-content">
                                <?php echo nl2br(htmlspecialchars($message['content'])); ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

                        </div>

                        <!-- Chat Input Area -->
                        <div class="chat-input-area mt-3">
                            <?php if ($error): ?>
                                <div class="alert alert-danger mb-3"><?php echo htmlspecialchars($error); ?></div>
                            <?php endif; ?>

                            <form method="POST" class="chat-input-form" id="chatForm">
                                <input type="hidden" name="action" value="send_message">
                                <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">

                                <textarea class="chat-input" name="content" rows="1"
                                        placeholder="Type your message..." required id="messageInput"></textarea>
                                <button type="submit" class="send-btn" id="sendBtn">
                                    <i class="fas fa-paper-plane"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include '../../includes/portal_scripts.php'; ?>

    <script>
        // Auto-scroll to bottom of chat
        function scrollToBottom() {
            const chatMessages = document.getElementById('chatMessages');
            chatMessages.scrollTop = chatMessages.scrollHeight;
        }

        // Initialize chat
        document.addEventListener('DOMContentLoaded', function() {
            scrollToBottom();

            // Focus on message input
            const messageInput = document.getElementById('messageInput');
            if (messageInput) {
                messageInput.focus();
            }
        });

        // Handle Enter key for sending messages
        document.getElementById('messageInput').addEventListener('keydown', function(e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                const form = this.closest('form');
                if (this.value.trim()) {
                    form.submit();
                }
            }
        });

        // Add typing indicator (placeholder for real-time features)
        let typingTimer;
        document.getElementById('messageInput').addEventListener('input', function() {
            clearTimeout(typingTimer);

            // Show typing indicator
            const sendBtn = document.getElementById('sendBtn');
            sendBtn.innerHTML = '<i class="fas fa-ellipsis-h"></i>';

            // Hide typing indicator after 1 second
            typingTimer = setTimeout(() => {
                sendBtn.innerHTML = '<i class="fas fa-paper-plane"></i>';
            }, 1000);
        });

        // Form submission with loading state
        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', function() {
                const sendBtn = document.getElementById('sendBtn');
                sendBtn.disabled = true;
                sendBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
            });
        });

        // Auto-refresh chat every 30 seconds (for demo purposes)
        setInterval(function() {
            // In a real application, this would use AJAX to fetch new messages
            // For now, we'll just add a subtle visual indicator
            const onlineCount = document.getElementById('onlineCount');
            onlineCount.style.opacity = '0.7';
            setTimeout(() => {
                onlineCount.style.opacity = '1';
            }, 500);
        }, 30000);

        // Add smooth animations to new messages
        const observer = new MutationObserver(function(mutations) {
            mutations.forEach(function(mutation) {
                mutation.addedNodes.forEach(function(node) {
                    if (node.classList && node.classList.contains('message-bubble')) {
                        node.style.opacity = '0';
                        node.style.transform = 'translateY(20px)';
                        setTimeout(() => {
                            node.style.transition = 'all 0.3s ease';
                            node.style.opacity = '1';
                            node.style.transform = 'translateY(0)';
                        }, 100);
                    }
                });
            });
        });

        observer.observe(document.getElementById('chatMessages'), {
            childList: true,
            subtree: true
        });
    </script>
</body>
</html>
