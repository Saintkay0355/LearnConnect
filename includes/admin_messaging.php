<?php
/**
 * Admin Messaging Functions
 * Millennium Model School - Admin System
 */

require_once 'config.php';

/**
 * Send message from admin to user(s)
 */
function sendAdminMessage($fromId, $toIds, $subject, $content, $priority = 'medium') {
    global $pdo;
    
    try {
        $pdo->beginTransaction();
        
        // Ensure toIds is an array
        if (!is_array($toIds)) {
            $toIds = [$toIds];
        }
        
        $messageIds = [];
        
        foreach ($toIds as $toId) {
            // Insert message
            $stmt = $pdo->prepare("
                INSERT INTO messages (from_user_id, to_user_id, subject, content, priority, created_at) 
                VALUES (?, ?, ?, ?, ?, NOW())
            ");
            
            $stmt->execute([$fromId, $toId, $subject, $content, $priority]);
            $messageIds[] = $pdo->lastInsertId();
        }
        
        $pdo->commit();
        
        // Log admin activity
        $recipientCount = count($toIds);
        logAdminActivity($fromId, 'send_message', 'message', null, "Sent message to {$recipientCount} recipient(s): {$subject}");
        
        return [
            'success' => true, 
            'message' => "Message sent successfully to {$recipientCount} recipient(s)",
            'message_ids' => $messageIds
        ];
        
    } catch (PDOException $e) {
        $pdo->rollBack();
        error_log("Send admin message error: " . $e->getMessage());
        return ['success' => false, 'message' => 'Failed to send message. Please try again.'];
    }
}

/**
 * Get admin messages (sent and received)
 */
function getAdminMessages($adminId, $type = 'all', $page = 1, $limit = 20) {
    global $pdo;
    
    try {
        $offset = ($page - 1) * $limit;
        $whereClause = "";
        $params = [];
        
        switch ($type) {
            case 'sent':
                $whereClause = "WHERE m.from_user_id = ?";
                $params[] = $adminId;
                break;
            case 'received':
                $whereClause = "WHERE m.to_user_id = ?";
                $params[] = $adminId;
                break;
            case 'all':
            default:
                $whereClause = "WHERE (m.from_user_id = ? OR m.to_user_id = ?)";
                $params = [$adminId, $adminId];
                break;
        }
        
        // Get total count
        $countStmt = $pdo->prepare("SELECT COUNT(*) FROM messages m $whereClause");
        $countStmt->execute($params);
        $totalMessages = $countStmt->fetchColumn();
        
        // Get messages
        $stmt = $pdo->prepare("
            SELECT m.*, 
                   sender.first_name as sender_first_name, 
                   sender.last_name as sender_last_name,
                   sender.username as sender_username,
                   sender.role as sender_role,
                   recipient.first_name as recipient_first_name, 
                   recipient.last_name as recipient_last_name,
                   recipient.username as recipient_username,
                   recipient.role as recipient_role
            FROM messages m
            LEFT JOIN users sender ON m.from_user_id = sender.id
            LEFT JOIN users recipient ON m.to_user_id = recipient.id
            $whereClause
            ORDER BY m.created_at DESC
            LIMIT ? OFFSET ?
        ");
        
        $params[] = $limit;
        $params[] = $offset;
        $stmt->execute($params);
        $messages = $stmt->fetchAll();
        
        return [
            'messages' => $messages,
            'total' => $totalMessages,
            'page' => $page,
            'limit' => $limit,
            'total_pages' => ceil($totalMessages / $limit)
        ];
        
    } catch (PDOException $e) {
        error_log("Get admin messages error: " . $e->getMessage());
        return ['messages' => [], 'total' => 0, 'page' => 1, 'limit' => $limit, 'total_pages' => 0];
    }
}

/**
 * Mark message as read
 */
function markMessageAsRead($messageId, $userId) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("
            UPDATE messages 
            SET is_read = 1, read_at = NOW() 
            WHERE id = ? AND to_user_id = ?
        ");
        
        $stmt->execute([$messageId, $userId]);
        
        return ['success' => true, 'message' => 'Message marked as read'];
        
    } catch (PDOException $e) {
        error_log("Mark message as read error: " . $e->getMessage());
        return ['success' => false, 'message' => 'Failed to mark message as read'];
    }
}

/**
 * Delete message
 */
function deleteMessage($messageId, $userId) {
    global $pdo;
    
    try {
        // Check if user is sender or recipient
        $stmt = $pdo->prepare("
            SELECT id, from_user_id, to_user_id, subject 
            FROM messages 
            WHERE id = ? AND (from_user_id = ? OR to_user_id = ?)
        ");
        $stmt->execute([$messageId, $userId, $userId]);
        $message = $stmt->fetch();
        
        if (!$message) {
            return ['success' => false, 'message' => 'Message not found or access denied'];
        }
        
        // Delete message
        $stmt = $pdo->prepare("DELETE FROM messages WHERE id = ?");
        $stmt->execute([$messageId]);
        
        // Log admin activity
        logAdminActivity($userId, 'delete_message', 'message', $messageId, "Deleted message: {$message['subject']}");
        
        return ['success' => true, 'message' => 'Message deleted successfully'];
        
    } catch (PDOException $e) {
        error_log("Delete message error: " . $e->getMessage());
        return ['success' => false, 'message' => 'Failed to delete message'];
    }
}

/**
 * Get message by ID
 */
function getMessageById($messageId, $userId) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("
            SELECT m.*, 
                   sender.first_name as sender_first_name, 
                   sender.last_name as sender_last_name,
                   sender.username as sender_username,
                   sender.role as sender_role,
                   recipient.first_name as recipient_first_name, 
                   recipient.last_name as recipient_last_name,
                   recipient.username as recipient_username,
                   recipient.role as recipient_role
            FROM messages m
            LEFT JOIN users sender ON m.from_user_id = sender.id
            LEFT JOIN users recipient ON m.to_user_id = recipient.id
            WHERE m.id = ? AND (m.from_user_id = ? OR m.to_user_id = ?)
        ");
        
        $stmt->execute([$messageId, $userId, $userId]);
        $message = $stmt->fetch();
        
        if ($message && $message['to_user_id'] == $userId && !$message['is_read']) {
            markMessageAsRead($messageId, $userId);
            $message['is_read'] = 1;
            $message['read_at'] = date('Y-m-d H:i:s');
        }
        
        return $message;
        
    } catch (PDOException $e) {
        error_log("Get message by ID error: " . $e->getMessage());
        return false;
    }
}

/**
 * Get users for messaging (students and staff)
 */
function getMessagingUsers($search = null, $role = null) {
    global $pdo;
    
    try {
        $whereClause = "WHERE role IN ('student', 'staff') AND is_active = 1";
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
        
        $stmt = $pdo->prepare("
            SELECT id, username, first_name, last_name, role, email, student_id, staff_id
            FROM users 
            $whereClause 
            ORDER BY first_name, last_name
            LIMIT 100
        ");
        
        $stmt->execute($params);
        return $stmt->fetchAll();
        
    } catch (PDOException $e) {
        error_log("Get messaging users error: " . $e->getMessage());
        return [];
    }
}

/**
 * Send bulk message to multiple users by role
 */
function sendBulkMessage($fromId, $targetRole, $subject, $content, $priority = 'medium') {
    global $pdo;
    
    try {
        // Get all active users of the specified role
        $stmt = $pdo->prepare("
            SELECT id FROM users 
            WHERE role = ? AND is_active = 1 AND id != ?
        ");
        $stmt->execute([$targetRole, $fromId]);
        $userIds = $stmt->fetchAll(PDO::FETCH_COLUMN);
        
        if (empty($userIds)) {
            return ['success' => false, 'message' => "No active {$targetRole}s found"];
        }
        
        return sendAdminMessage($fromId, $userIds, $subject, $content, $priority);
        
    } catch (PDOException $e) {
        error_log("Send bulk message error: " . $e->getMessage());
        return ['success' => false, 'message' => 'Failed to send bulk message'];
    }
}

/**
 * Get unread message count for user
 */
function getUnreadMessageCount($userId) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM messages WHERE to_user_id = ? AND is_read = 0");
        $stmt->execute([$userId]);
        return $stmt->fetchColumn();
        
    } catch (PDOException $e) {
        error_log("Get unread message count error: " . $e->getMessage());
        return 0;
    }
}

/**
 * Get message statistics for admin dashboard
 */
function getMessageStats($adminId) {
    global $pdo;
    
    try {
        $stats = [];
        
        // Total messages sent by admin
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM messages WHERE from_user_id = ?");
        $stmt->execute([$adminId]);
        $stats['sent'] = $stmt->fetchColumn();
        
        // Total messages received by admin
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM messages WHERE to_user_id = ?");
        $stmt->execute([$adminId]);
        $stats['received'] = $stmt->fetchColumn();
        
        // Unread messages for admin
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM messages WHERE to_user_id = ? AND is_read = 0");
        $stmt->execute([$adminId]);
        $stats['unread'] = $stmt->fetchColumn();
        
        // Messages sent today
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM messages WHERE from_user_id = ? AND DATE(created_at) = CURDATE()");
        $stmt->execute([$adminId]);
        $stats['sent_today'] = $stmt->fetchColumn();
        
        return $stats;
        
    } catch (PDOException $e) {
        error_log("Get message stats error: " . $e->getMessage());
        return ['sent' => 0, 'received' => 0, 'unread' => 0, 'sent_today' => 0];
    }
}
?>
