<?php
require_once 'includes/config.php';

echo "<h2>Reset Test Account Passwords</h2>";
echo "<p>This script will reset passwords for test accounts to 'password123'</p>";

try {
    // Hash the password
    $hashedPassword = password_hash('password123', PASSWORD_DEFAULT);
    
    // Update all user passwords to the same known password for testing
    $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE role IN ('staff', 'student')");
    $stmt->execute([$hashedPassword]);
    
    echo "<p style='color: green;'><strong>✅ Passwords updated successfully!</strong></p>";
    
    // Get 2 staff members
    $stmt = $pdo->prepare("SELECT id, first_name, last_name, email FROM users WHERE role = 'staff' LIMIT 2");
    $stmt->execute();
    $staff = $stmt->fetchAll();
    
    // Get 2 students
    $stmt = $pdo->prepare("SELECT id, first_name, last_name, email FROM users WHERE role = 'student' LIMIT 2");
    $stmt->execute();
    $students = $stmt->fetchAll();
    
    echo "<h3>Staff Test Accounts:</h3>";
    echo "<table border='1' style='border-collapse: collapse; margin: 10px 0;'>";
    echo "<tr><th>Name</th><th>Email</th><th>Password</th><th>Login Link</th></tr>";
    
    foreach ($staff as $user) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) . "</td>";
        echo "<td><strong>" . htmlspecialchars($user['email']) . "</strong></td>";
        echo "<td><strong>password123</strong></td>";
        echo "<td><a href='login.php?email=" . urlencode($user['email']) . "' target='_blank'>Login</a></td>";
        echo "</tr>";
    }
    echo "</table>";
    
    echo "<h3>Student Test Accounts:</h3>";
    echo "<table border='1' style='border-collapse: collapse; margin: 10px 0;'>";
    echo "<tr><th>Name</th><th>Email</th><th>Password</th><th>Login Link</th></tr>";
    
    foreach ($students as $user) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) . "</td>";
        echo "<td><strong>" . htmlspecialchars($user['email']) . "</strong></td>";
        echo "<td><strong>password123</strong></td>";
        echo "<td><a href='login.php?email=" . urlencode($user['email']) . "' target='_blank'>Login</a></td>";
        echo "</tr>";
    }
    echo "</table>";
    
    echo "<h3>Quick Test Instructions:</h3>";
    echo "<ol>";
    echo "<li>Copy any email from the tables above</li>";
    echo "<li>Go to <a href='login.php' target='_blank'>login.php</a></li>";
    echo "<li>Enter the email and password: <strong>password123</strong></li>";
    echo "<li>You should be redirected to the appropriate dashboard</li>";
    echo "</ol>";
    
    echo "<h3>Chat Forum Links:</h3>";
    echo "<ul>";
    echo "<li><strong>Staff Chat:</strong> <a href='pages/staff/forum.php' target='_blank'>Staff Forum</a></li>";
    echo "<li><strong>Student Chat:</strong> <a href='pages/student/forum.php' target='_blank'>Student Forum</a></li>";
    echo "<li><strong>General Chat (Staff View):</strong> <a href='pages/staff/general-forum.php' target='_blank'>General Forum - Staff</a></li>";
    echo "<li><strong>General Chat (Student View):</strong> <a href='pages/student/general-forum.php' target='_blank'>General Forum - Student</a></li>";
    echo "</ul>";
    
    echo "<div style='background: #fff3cd; border: 1px solid #ffeaa7; padding: 15px; margin: 20px 0; border-radius: 5px;'>";
    echo "<h4>⚠️ Important Notes:</h4>";
    echo "<ul>";
    echo "<li>Make sure you've run the <strong>chat_tables.sql</strong> script first!</li>";
    echo "<li>All passwords are now set to: <strong>password123</strong></li>";
    echo "<li>Delete this file after testing for security</li>";
    echo "</ul>";
    echo "</div>";
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>Database Error: " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<p>Make sure the database connection is working and the users table exists.</p>";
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
    width: 100%;
    max-width: 800px;
}

th {
    background-color: #007bff;
    color: white;
    padding: 10px;
    text-align: left;
}

td {
    padding: 10px;
    border-bottom: 1px solid #eee;
}

a {
    color: #007bff;
    text-decoration: none;
}

a:hover {
    text-decoration: underline;
}

ol, ul {
    line-height: 1.6;
}
</style>
