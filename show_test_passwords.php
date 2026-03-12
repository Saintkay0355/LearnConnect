<?php
require_once 'includes/config.php';

echo "<h2>Test Account Passwords</h2>";
echo "<p><strong>Note:</strong> This script is for testing purposes only. Remove it in production!</p>";

try {
    // Get 2 staff members
    $stmt = $pdo->prepare("SELECT id, first_name, last_name, email FROM users WHERE role = 'staff' LIMIT 2");
    $stmt->execute();
    $staff = $stmt->fetchAll();
    
    // Get 2 students
    $stmt = $pdo->prepare("SELECT id, first_name, last_name, email FROM users WHERE role = 'student' LIMIT 2");
    $stmt->execute();
    $students = $stmt->fetchAll();
    
    echo "<h3>Staff Accounts:</h3>";
    echo "<table border='1' style='border-collapse: collapse; margin: 10px 0;'>";
    echo "<tr><th>Name</th><th>Email</th><th>Password</th><th>Portal Link</th></tr>";
    
    foreach ($staff as $user) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) . "</td>";
        echo "<td>" . htmlspecialchars($user['email']) . "</td>";
        echo "<td><strong>password123</strong></td>";
        echo "<td><a href='pages/staff/dashboard.php' target='_blank'>Staff Portal</a></td>";
        echo "</tr>";
    }
    echo "</table>";
    
    echo "<h3>Student Accounts:</h3>";
    echo "<table border='1' style='border-collapse: collapse; margin: 10px 0;'>";
    echo "<tr><th>Name</th><th>Email</th><th>Password</th><th>Portal Link</th></tr>";
    
    foreach ($students as $user) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) . "</td>";
        echo "<td>" . htmlspecialchars($user['email']) . "</td>";
        echo "<td><strong>password123</strong></td>";
        echo "<td><a href='pages/student/dashboard.php' target='_blank'>Student Portal</a></td>";
        echo "</tr>";
    }
    echo "</table>";
    
    echo "<h3>Forum Links for Testing:</h3>";
    echo "<ul>";
    echo "<li><strong>Staff Forum:</strong> <a href='pages/staff/forum.php' target='_blank'>Staff Chat Room</a></li>";
    echo "<li><strong>Student Forum:</strong> <a href='pages/student/forum.php' target='_blank'>Student Chat Room</a></li>";
    echo "<li><strong>General Forum (Staff):</strong> <a href='pages/staff/general-forum.php' target='_blank'>General Discussion (Staff View)</a></li>";
    echo "<li><strong>General Forum (Student):</strong> <a href='pages/student/general-forum.php' target='_blank'>General Discussion (Student View)</a></li>";
    echo "</ul>";
    
    echo "<h3>Database Setup Required:</h3>";
    echo "<p><strong>Important:</strong> You need to run the chat_tables.sql script first to create the required tables:</p>";
    echo "<pre style='background: #f5f5f5; padding: 10px; border: 1px solid #ddd;'>";
    echo "1. Open phpMyAdmin or MySQL command line\n";
    echo "2. Select the 'student_lecturer_portal' database\n";
    echo "3. Run the SQL from chat_tables.sql file\n";
    echo "\nOr use command line:\n";
    echo "mysql -u root -p student_lecturer_portal < chat_tables.sql";
    echo "</pre>";
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>Database Error: " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<p>Make sure the database is set up correctly and the main tables exist.</p>";
}
?>

<style>
body {
    font-family: Arial, sans-serif;
    margin: 20px;
    background-color: #f8f9fa;
}

h2, h3 {
    color: #333;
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

a {
    color: #007bff;
    text-decoration: none;
}

a:hover {
    text-decoration: underline;
}

pre {
    font-family: 'Courier New', monospace;
}
</style>
