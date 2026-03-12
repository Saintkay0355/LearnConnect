<?php
require_once 'includes/config.php';

echo "<h2>Assignment Debug Information</h2>";

try {
    // Get all assignments
    $stmt = $pdo->prepare("SELECT * FROM assignments WHERE is_active = 1 ORDER BY due_date DESC");
    $stmt->execute();
    $assignments = $stmt->fetchAll();
    
    echo "<h3>All Active Assignments:</h3>";
    echo "<table border='1' style='border-collapse: collapse; width: 100%; margin: 10px 0;'>";
    echo "<tr><th>ID</th><th>Title</th><th>Due Date</th><th>Status</th><th>Staff ID</th></tr>";
    
    foreach ($assignments as $assignment) {
        $isOverdue = strtotime($assignment['due_date']) < time();
        $status = $isOverdue ? "OVERDUE" : "ACTIVE";
        $statusColor = $isOverdue ? "color: red;" : "color: green;";
        
        echo "<tr>";
        echo "<td>" . $assignment['id'] . "</td>";
        echo "<td>" . htmlspecialchars($assignment['title']) . "</td>";
        echo "<td>" . $assignment['due_date'] . "</td>";
        echo "<td style='$statusColor'><strong>$status</strong></td>";
        echo "<td>" . $assignment['staff_id'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    // Get all students
    $stmt = $pdo->prepare("SELECT id, first_name, last_name, email FROM users WHERE role = 'student'");
    $stmt->execute();
    $students = $stmt->fetchAll();
    
    echo "<h3>Student Assignment Status:</h3>";
    
    foreach ($students as $student) {
        echo "<h4>Student: " . htmlspecialchars($student['first_name'] . ' ' . $student['last_name']) . " (ID: " . $student['id'] . ")</h4>";
        
        // Current logic (only future due dates)
        $stmt = $pdo->prepare("
            SELECT COUNT(*) as count 
            FROM assignments a 
            LEFT JOIN assignment_submissions s ON a.id = s.assignment_id AND s.student_id = ?
            WHERE a.is_active = 1 AND a.due_date > NOW() AND s.id IS NULL
        ");
        $stmt->execute([$student['id']]);
        $currentCount = $stmt->fetch()['count'];
        
        // Better logic (all unsubmitted assignments)
        $stmt = $pdo->prepare("
            SELECT COUNT(*) as count 
            FROM assignments a 
            LEFT JOIN assignment_submissions s ON a.id = s.assignment_id AND s.student_id = ?
            WHERE a.is_active = 1 AND s.id IS NULL
        ");
        $stmt->execute([$student['id']]);
        $betterCount = $stmt->fetch()['count'];
        
        // Get detailed assignment info
        $stmt = $pdo->prepare("
            SELECT a.id, a.title, a.due_date,
                   CASE WHEN s.id IS NOT NULL THEN 'SUBMITTED' ELSE 'NOT SUBMITTED' END as status,
                   CASE WHEN a.due_date < NOW() THEN 'OVERDUE' ELSE 'ACTIVE' END as due_status
            FROM assignments a 
            LEFT JOIN assignment_submissions s ON a.id = s.assignment_id AND s.student_id = ?
            WHERE a.is_active = 1
            ORDER BY a.due_date DESC
        ");
        $stmt->execute([$student['id']]);
        $studentAssignments = $stmt->fetchAll();
        
        echo "<p><strong>Current Dashboard Count (only future due dates):</strong> $currentCount</p>";
        echo "<p><strong>Better Count (all unsubmitted):</strong> $betterCount</p>";
        
        echo "<table border='1' style='border-collapse: collapse; width: 100%; margin: 10px 0;'>";
        echo "<tr><th>Assignment</th><th>Due Date</th><th>Submission Status</th><th>Due Status</th></tr>";
        
        foreach ($studentAssignments as $assignment) {
            $statusColor = $assignment['status'] === 'SUBMITTED' ? 'color: green;' : 'color: red;';
            $dueColor = $assignment['due_status'] === 'OVERDUE' ? 'color: red;' : 'color: blue;';
            
            echo "<tr>";
            echo "<td>" . htmlspecialchars($assignment['title']) . "</td>";
            echo "<td>" . $assignment['due_date'] . "</td>";
            echo "<td style='$statusColor'><strong>" . $assignment['status'] . "</strong></td>";
            echo "<td style='$dueColor'><strong>" . $assignment['due_status'] . "</strong></td>";
            echo "</tr>";
        }
        echo "</table>";
        echo "<hr>";
    }
    
    echo "<h3>Recommended Fix:</h3>";
    echo "<div style='background: #fff3cd; border: 1px solid #ffeaa7; padding: 15px; margin: 20px 0; border-radius: 5px;'>";
    echo "<p><strong>The current logic only counts assignments with future due dates.</strong></p>";
    echo "<p>If you want to count ALL unsubmitted assignments (including overdue ones), the query should be:</p>";
    echo "<pre style='background: #f8f9fa; padding: 10px; border: 1px solid #dee2e6;'>";
    echo "SELECT COUNT(*) as count \n";
    echo "FROM assignments a \n";
    echo "LEFT JOIN assignment_submissions s ON a.id = s.assignment_id AND s.student_id = ?\n";
    echo "WHERE a.is_active = 1 AND s.id IS NULL";
    echo "</pre>";
    echo "<p>This will count both active and overdue assignments that haven't been submitted.</p>";
    echo "</div>";
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>Database Error: " . htmlspecialchars($e->getMessage()) . "</p>";
}
?>

<style>
body {
    font-family: Arial, sans-serif;
    margin: 20px;
    background-color: #f8f9fa;
}

table {
    background: white;
    padding: 10px;
}

th {
    background-color: #007bff;
    color: white;
    padding: 8px 12px;
}

td {
    padding: 8px 12px;
}

h2, h3, h4 {
    color: #333;
}

pre {
    font-family: 'Courier New', monospace;
}
</style>
