<?php
/**
 * School Fees Management Functions
 * Millennium Model School
 */

require_once 'config.php';

/**
 * Get all students with their fee status
 */
function getAllStudentsWithFeeStatus($classLevelId = null, $sessionId = null, $termId = null) {
    global $pdo;
    
    try {
        // Get current session and term if not provided
        if (!$sessionId) {
            $stmt = $pdo->prepare("SELECT id FROM academic_sessions WHERE is_current = 1 LIMIT 1");
            $stmt->execute();
            $sessionId = $stmt->fetchColumn();
        }
        
        if (!$termId) {
            $stmt = $pdo->prepare("SELECT id FROM terms WHERE session_id = ? AND is_current = 1 LIMIT 1");
            $stmt->execute([$sessionId]);
            $termId = $stmt->fetchColumn();
        }
        
        $whereClause = "WHERE u.role = 'student' AND u.is_active = 1";
        $params = [$sessionId, $termId];
        
        if ($classLevelId) {
            $whereClause .= " AND u.class_level_id = ?";
            $params[] = $classLevelId;
        }
        
        $sql = "
            SELECT 
                u.id,
                u.username,
                u.first_name,
                u.last_name,
                u.email,
                u.student_id,
                u.admission_number,
                u.class_level_id,
                cl.class_name,
                u.guardian_name,
                u.guardian_phone,
                u.guardian_email,
                COALESCE(SUM(sfa.amount - sfa.discount_amount), 0) as total_fees_assigned,
                COALESCE(SUM(CASE WHEN fp.payment_status = 'completed' THEN pi.amount ELSE 0 END), 0) as total_paid,
                COALESCE(SUM(sfa.amount - sfa.discount_amount), 0) - COALESCE(SUM(CASE WHEN fp.payment_status = 'completed' THEN pi.amount ELSE 0 END), 0) as balance,
                COUNT(DISTINCT CASE WHEN fp.payment_status = 'completed' THEN fp.id END) as payments_count,
                MAX(fp.payment_date) as last_payment_date
            FROM users u
            LEFT JOIN class_levels cl ON u.class_level_id = cl.id
            LEFT JOIN student_fee_assignments sfa ON u.id = sfa.student_id AND sfa.is_active = 1
            LEFT JOIN fee_structure fs ON sfa.fee_structure_id = fs.id AND fs.session_id = ? AND fs.term_id = ?
            LEFT JOIN fee_payments fp ON u.id = fp.student_id AND fp.session_id = ? AND fp.term_id = ?
            LEFT JOIN payment_items pi ON fp.id = pi.payment_id
            $whereClause
            GROUP BY u.id, u.username, u.first_name, u.last_name, u.email, u.student_id, u.admission_number, u.class_level_id, cl.class_name, u.guardian_name, u.guardian_phone, u.guardian_email
            ORDER BY cl.class_order, u.first_name, u.last_name
        ";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute(array_merge($params, $params));
        return $stmt->fetchAll();
        
    } catch (PDOException $e) {
        error_log("Get students with fee status error: " . $e->getMessage());
        return [];
    }
}

/**
 * Get fee structure for a class and term
 */
function getFeeStructure($classLevelId, $sessionId = null, $termId = null) {
    global $pdo;
    
    try {
        if (!$sessionId) {
            $stmt = $pdo->prepare("SELECT id FROM academic_sessions WHERE is_current = 1 LIMIT 1");
            $stmt->execute();
            $sessionId = $stmt->fetchColumn();
        }
        
        if (!$termId) {
            $stmt = $pdo->prepare("SELECT id FROM terms WHERE session_id = ? AND is_current = 1 LIMIT 1");
            $stmt->execute([$sessionId]);
            $termId = $stmt->fetchColumn();
        }
        
        $stmt = $pdo->prepare("
            SELECT 
                fs.*,
                fc.name as category_name,
                fc.description as category_description,
                fc.is_mandatory,
                cl.class_name,
                s.session_name,
                t.term_name
            FROM fee_structure fs
            JOIN fee_categories fc ON fs.fee_category_id = fc.id
            JOIN class_levels cl ON fs.class_level_id = cl.id
            JOIN academic_sessions s ON fs.session_id = s.id
            JOIN terms t ON fs.term_id = t.id
            WHERE fs.class_level_id = ? AND fs.session_id = ? AND fs.term_id = ? AND fs.is_active = 1
            ORDER BY fc.is_mandatory DESC, fc.name
        ");
        
        $stmt->execute([$classLevelId, $sessionId, $termId]);
        return $stmt->fetchAll();
        
    } catch (PDOException $e) {
        error_log("Get fee structure error: " . $e->getMessage());
        return [];
    }
}

/**
 * Get student's fee assignments and payment status
 */
function getStudentFeeStatus($studentId, $sessionId = null, $termId = null) {
    global $pdo;
    
    try {
        if (!$sessionId) {
            $stmt = $pdo->prepare("SELECT id FROM academic_sessions WHERE is_current = 1 LIMIT 1");
            $stmt->execute();
            $sessionId = $stmt->fetchColumn();
        }
        
        if (!$termId) {
            $stmt = $pdo->prepare("SELECT id FROM terms WHERE session_id = ? AND is_current = 1 LIMIT 1");
            $stmt->execute([$sessionId]);
            $termId = $stmt->fetchColumn();
        }
        
        $stmt = $pdo->prepare("
            SELECT 
                sfa.*,
                fc.name as category_name,
                fc.description as category_description,
                fc.is_mandatory,
                fs.due_date,
                COALESCE(SUM(CASE WHEN fp.payment_status = 'completed' THEN pi.amount ELSE 0 END), 0) as amount_paid,
                (sfa.amount - sfa.discount_amount) - COALESCE(SUM(CASE WHEN fp.payment_status = 'completed' THEN pi.amount ELSE 0 END), 0) as balance
            FROM student_fee_assignments sfa
            JOIN fee_structure fs ON sfa.fee_structure_id = fs.id
            JOIN fee_categories fc ON fs.fee_category_id = fc.id
            LEFT JOIN fee_payments fp ON sfa.student_id = fp.student_id AND fp.session_id = ? AND fp.term_id = ?
            LEFT JOIN payment_items pi ON fp.id = pi.payment_id AND pi.fee_category_id = fc.id
            WHERE sfa.student_id = ? AND fs.session_id = ? AND fs.term_id = ? AND sfa.is_active = 1
            GROUP BY sfa.id, fc.id
            ORDER BY fc.is_mandatory DESC, fc.name
        ");
        
        $stmt->execute([$sessionId, $termId, $studentId, $sessionId, $termId]);
        return $stmt->fetchAll();
        
    } catch (PDOException $e) {
        error_log("Get student fee status error: " . $e->getMessage());
        return [];
    }
}

/**
 * Get payment history for a student
 */
function getStudentPaymentHistory($studentId, $limit = 20) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("
            SELECT 
                fp.*,
                s.session_name,
                t.term_name,
                pm.display_name as payment_method,
                GROUP_CONCAT(CONCAT(fc.name, ': ₦', FORMAT(pi.amount, 2)) SEPARATOR ', ') as payment_breakdown
            FROM fee_payments fp
            JOIN academic_sessions s ON fp.session_id = s.id
            JOIN terms t ON fp.term_id = t.id
            JOIN payment_methods pm ON fp.payment_method_id = pm.id
            LEFT JOIN payment_items pi ON fp.id = pi.payment_id
            LEFT JOIN fee_categories fc ON pi.fee_category_id = fc.id
            WHERE fp.student_id = ?
            GROUP BY fp.id
            ORDER BY fp.created_at DESC
            LIMIT ?
        ");
        
        $stmt->execute([$studentId, $limit]);
        return $stmt->fetchAll();
        
    } catch (PDOException $e) {
        error_log("Get student payment history error: " . $e->getMessage());
        return [];
    }
}

/**
 * Create fee assignments for a student based on class fee structure
 */
function assignFeesToStudent($studentId, $classLevelId, $sessionId = null, $termId = null) {
    global $pdo;
    
    try {
        if (!$sessionId) {
            $stmt = $pdo->prepare("SELECT id FROM academic_sessions WHERE is_current = 1 LIMIT 1");
            $stmt->execute();
            $sessionId = $stmt->fetchColumn();
        }
        
        if (!$termId) {
            $stmt = $pdo->prepare("SELECT id FROM terms WHERE session_id = ? AND is_current = 1 LIMIT 1");
            $stmt->execute([$sessionId]);
            $termId = $stmt->fetchColumn();
        }
        
        $pdo->beginTransaction();
        
        // Get fee structure for the class
        $feeStructure = getFeeStructure($classLevelId, $sessionId, $termId);
        
        foreach ($feeStructure as $fee) {
            // Check if assignment already exists
            $stmt = $pdo->prepare("
                SELECT id FROM student_fee_assignments 
                WHERE student_id = ? AND fee_structure_id = ?
            ");
            $stmt->execute([$studentId, $fee['id']]);
            
            if (!$stmt->fetch()) {
                // Create new assignment
                $stmt = $pdo->prepare("
                    INSERT INTO student_fee_assignments 
                    (student_id, fee_structure_id, amount, due_date) 
                    VALUES (?, ?, ?, ?)
                ");
                $stmt->execute([$studentId, $fee['id'], $fee['amount'], $fee['due_date']]);
            }
        }
        
        $pdo->commit();
        return ['success' => true, 'message' => 'Fees assigned successfully'];
        
    } catch (PDOException $e) {
        $pdo->rollBack();
        error_log("Assign fees to student error: " . $e->getMessage());
        return ['success' => false, 'message' => 'Failed to assign fees'];
    }
}

/**
 * Get class levels
 */
function getClassLevels() {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM class_levels WHERE is_active = 1 ORDER BY class_order");
        $stmt->execute();
        return $stmt->fetchAll();
        
    } catch (PDOException $e) {
        error_log("Get class levels error: " . $e->getMessage());
        return [];
    }
}

/**
 * Get current academic session and term
 */
function getCurrentSessionAndTerm() {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("
            SELECT 
                s.id as session_id,
                s.session_name,
                t.id as term_id,
                t.term_name
            FROM academic_sessions s
            JOIN terms t ON s.id = t.session_id
            WHERE s.is_current = 1 AND t.is_current = 1
            LIMIT 1
        ");
        $stmt->execute();
        return $stmt->fetch();
        
    } catch (PDOException $e) {
        error_log("Get current session and term error: " . $e->getMessage());
        return null;
    }
}

/**
 * Generate payment reference
 */
function generatePaymentReference($studentId) {
    $timestamp = time();
    $random = mt_rand(1000, 9999);
    return "MMS{$studentId}{$timestamp}{$random}";
}

/**
 * Create payment record
 */
function createPaymentRecord($studentId, $sessionId, $termId, $paymentMethodId, $totalAmount, $feeItems) {
    global $pdo;
    
    try {
        $pdo->beginTransaction();
        
        $paymentReference = generatePaymentReference($studentId);
        
        // Create payment record
        $stmt = $pdo->prepare("
            INSERT INTO fee_payments 
            (student_id, session_id, term_id, payment_reference, payment_method_id, total_amount, amount_paid, payment_status) 
            VALUES (?, ?, ?, ?, ?, ?, 0, 'pending')
        ");
        $stmt->execute([$studentId, $sessionId, $termId, $paymentReference, $paymentMethodId, $totalAmount]);
        
        $paymentId = $pdo->lastInsertId();
        
        // Create payment items
        foreach ($feeItems as $item) {
            $stmt = $pdo->prepare("
                INSERT INTO payment_items (payment_id, fee_category_id, amount) 
                VALUES (?, ?, ?)
            ");
            $stmt->execute([$paymentId, $item['fee_category_id'], $item['amount']]);
        }
        
        $pdo->commit();
        
        return [
            'success' => true,
            'payment_id' => $paymentId,
            'payment_reference' => $paymentReference
        ];
        
    } catch (PDOException $e) {
        $pdo->rollBack();
        error_log("Create payment record error: " . $e->getMessage());
        return ['success' => false, 'message' => 'Failed to create payment record'];
    }
}

/**
 * Update payment status
 */
function updatePaymentStatus($paymentId, $status, $gatewayResponse = null, $amountPaid = null) {
    global $pdo;
    
    try {
        $sql = "UPDATE fee_payments SET payment_status = ?, updated_at = NOW()";
        $params = [$status];
        
        if ($status === 'completed') {
            $sql .= ", payment_date = NOW()";
            if ($amountPaid) {
                $sql .= ", amount_paid = ?";
                $params[] = $amountPaid;
            }
        }
        
        if ($gatewayResponse) {
            $sql .= ", gateway_response = ?";
            $params[] = json_encode($gatewayResponse);
        }
        
        $sql .= " WHERE id = ?";
        $params[] = $paymentId;
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        
        return ['success' => true, 'message' => 'Payment status updated'];
        
    } catch (PDOException $e) {
        error_log("Update payment status error: " . $e->getMessage());
        return ['success' => false, 'message' => 'Failed to update payment status'];
    }
}

/**
 * Get fee statistics
 */
function getFeeStatistics($sessionId = null, $termId = null) {
    global $pdo;
    
    try {
        if (!$sessionId) {
            $stmt = $pdo->prepare("SELECT id FROM academic_sessions WHERE is_current = 1 LIMIT 1");
            $stmt->execute();
            $sessionId = $stmt->fetchColumn();
        }
        
        if (!$termId) {
            $stmt = $pdo->prepare("SELECT id FROM terms WHERE session_id = ? AND is_current = 1 LIMIT 1");
            $stmt->execute([$sessionId]);
            $termId = $stmt->fetchColumn();
        }
        
        $stats = [];
        
        // Total students
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE role = 'student' AND is_active = 1");
        $stmt->execute();
        $stats['total_students'] = $stmt->fetchColumn();
        
        // Total fees expected
        $stmt = $pdo->prepare("
            SELECT COALESCE(SUM(sfa.amount - sfa.discount_amount), 0)
            FROM student_fee_assignments sfa
            JOIN fee_structure fs ON sfa.fee_structure_id = fs.id
            WHERE fs.session_id = ? AND fs.term_id = ? AND sfa.is_active = 1
        ");
        $stmt->execute([$sessionId, $termId]);
        $stats['total_expected'] = $stmt->fetchColumn();
        
        // Total collected
        $stmt = $pdo->prepare("
            SELECT COALESCE(SUM(amount_paid), 0)
            FROM fee_payments
            WHERE session_id = ? AND term_id = ? AND payment_status = 'completed'
        ");
        $stmt->execute([$sessionId, $termId]);
        $stats['total_collected'] = $stmt->fetchColumn();
        
        // Outstanding balance
        $stats['total_outstanding'] = $stats['total_expected'] - $stats['total_collected'];
        
        // Students who have paid
        $stmt = $pdo->prepare("
            SELECT COUNT(DISTINCT student_id)
            FROM fee_payments
            WHERE session_id = ? AND term_id = ? AND payment_status = 'completed'
        ");
        $stmt->execute([$sessionId, $termId]);
        $stats['students_paid'] = $stmt->fetchColumn();
        
        // Students with outstanding fees
        $stats['students_outstanding'] = $stats['total_students'] - $stats['students_paid'];
        
        // Collection percentage
        $stats['collection_percentage'] = $stats['total_expected'] > 0 ? 
            round(($stats['total_collected'] / $stats['total_expected']) * 100, 2) : 0;
        
        return $stats;
        
    } catch (PDOException $e) {
        error_log("Get fee statistics error: " . $e->getMessage());
        return [
            'total_students' => 0,
            'total_expected' => 0,
            'total_collected' => 0,
            'total_outstanding' => 0,
            'students_paid' => 0,
            'students_outstanding' => 0,
            'collection_percentage' => 0
        ];
    }
}
?>
