<?php
/**
 * User Setup Script
 * Run this once to create sample users with known passwords
 */

require_once 'includes/config.php';

echo "<h2>Setting up sample users...</h2>";

// Sample users to create
$users = [
    // Staff/Lecturers
    [
        'username' => 'dr_smith',
        'email' => 'john.smith@university.edu',
        'password' => 'password123',
        'first_name' => 'John',
        'last_name' => 'Smith',
        'role' => 'staff',
        'department' => 'Computer Science',
        'staff_id' => 'STAFF002'
    ],
    [
        'username' => 'prof_johnson',
        'email' => 'mary.johnson@university.edu',
        'password' => 'password123',
        'first_name' => 'Mary',
        'last_name' => 'Johnson',
        'role' => 'staff',
        'department' => 'Mathematics',
        'staff_id' => 'STAFF003'
    ],
    [
        'username' => 'dr_williams',
        'email' => 'david.williams@university.edu',
        'password' => 'password123',
        'first_name' => 'David',
        'last_name' => 'Williams',
        'role' => 'staff',
        'department' => 'Physics',
        'staff_id' => 'STAFF004'
    ],
    
    // Students
    [
        'username' => 'alice_brown',
        'email' => 'alice.brown@student.edu',
        'password' => 'student123',
        'first_name' => 'Alice',
        'last_name' => 'Brown',
        'role' => 'student',
        'department' => 'Computer Science',
        'student_id' => 'STU001'
    ],
    [
        'username' => 'bob_davis',
        'email' => 'bob.davis@student.edu',
        'password' => 'student123',
        'first_name' => 'Bob',
        'last_name' => 'Davis',
        'role' => 'student',
        'department' => 'Computer Science',
        'student_id' => 'STU002'
    ],
    [
        'username' => 'carol_wilson',
        'email' => 'carol.wilson@student.edu',
        'password' => 'student123',
        'first_name' => 'Carol',
        'last_name' => 'Wilson',
        'role' => 'student',
        'department' => 'Mathematics',
        'student_id' => 'STU003'
    ],
    [
        'username' => 'daniel_moore',
        'email' => 'daniel.moore@student.edu',
        'password' => 'student123',
        'first_name' => 'Daniel',
        'last_name' => 'Moore',
        'role' => 'student',
        'department' => 'Physics',
        'student_id' => 'STU004'
    ],
    [
        'username' => 'emma_taylor',
        'email' => 'emma.taylor@student.edu',
        'password' => 'student123',
        'first_name' => 'Emma',
        'last_name' => 'Taylor',
        'role' => 'student',
        'department' => 'Computer Science',
        'student_id' => 'STU005'
    ],
    [
        'username' => 'frank_anderson',
        'email' => 'frank.anderson@student.edu',
        'password' => 'student123',
        'first_name' => 'Frank',
        'last_name' => 'Anderson',
        'role' => 'student',
        'department' => 'Mathematics',
        'student_id' => 'STU006'
    ],
    [
        'username' => 'grace_thomas',
        'email' => 'grace.thomas@student.edu',
        'password' => 'student123',
        'first_name' => 'Grace',
        'last_name' => 'Thomas',
        'role' => 'student',
        'department' => 'Physics',
        'student_id' => 'STU007'
    ]
];

try {
    // First, update the admin password to something known
    $adminPassword = password_hash('admin123', PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE username = 'admin'");
    $stmt->execute([$adminPassword]);
    echo "<p style='color: green;'>✓ Admin password updated (admin123)</p>";
    
    // Create sample users
    foreach ($users as $user) {
        // Check if user already exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$user['username'], $user['email']]);
        
        if ($stmt->fetch()) {
            echo "<p style='color: orange;'>⚠ User {$user['username']} already exists, skipping...</p>";
            continue;
        }
        
        // Hash password
        $hashedPassword = password_hash($user['password'], PASSWORD_DEFAULT);
        
        // Insert user
        $stmt = $pdo->prepare("
            INSERT INTO users (username, email, password, first_name, last_name, role, department, student_id, staff_id) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        
        $stmt->execute([
            $user['username'],
            $user['email'],
            $hashedPassword,
            $user['first_name'],
            $user['last_name'],
            $user['role'],
            $user['department'],
            $user['role'] === 'student' ? $user['student_id'] : null,
            $user['role'] === 'staff' ? $user['staff_id'] : null
        ]);
        
        echo "<p style='color: green;'>✓ Created {$user['role']}: {$user['username']} ({$user['first_name']} {$user['last_name']})</p>";
    }
    
    echo "<h3 style='color: blue; margin-top: 30px;'>🎉 Setup Complete!</h3>";
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Setup Complete</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 50px auto; padding: 20px; }
        .login-info { background: #f8f9fa; padding: 20px; border-radius: 8px; margin: 20px 0; }
        .user-table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        .user-table th, .user-table td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        .user-table th { background-color: #f2f2f2; }
        .staff-row { background-color: #e3f2fd; }
        .student-row { background-color: #f3e5f5; }
        .btn { display: inline-block; padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 5px; margin: 10px 5px; }
        .btn:hover { background: #0056b3; }
    </style>
</head>
<body>
    <div class="login-info">
        <h3>🔑 Login Credentials</h3>
        
        <h4>Administrator:</h4>
        <ul>
            <li><strong>Username:</strong> admin</li>
            <li><strong>Password:</strong> admin123</li>
            <li><strong>Role:</strong> Staff</li>
        </ul>
        
        <h4>Sample Users Created:</h4>
        <table class="user-table">
            <thead>
                <tr>
                    <th>Role</th>
                    <th>Username</th>
                    <th>Password</th>
                    <th>Name</th>
                    <th>Department</th>
                    <th>ID</th>
                </tr>
            </thead>
            <tbody>
                <tr class="staff-row">
                    <td>Staff</td>
                    <td>dr_smith</td>
                    <td>password123</td>
                    <td>John Smith</td>
                    <td>Computer Science</td>
                    <td>STAFF002</td>
                </tr>
                <tr class="staff-row">
                    <td>Staff</td>
                    <td>prof_johnson</td>
                    <td>password123</td>
                    <td>Mary Johnson</td>
                    <td>Mathematics</td>
                    <td>STAFF003</td>
                </tr>
                <tr class="staff-row">
                    <td>Staff</td>
                    <td>dr_williams</td>
                    <td>password123</td>
                    <td>David Williams</td>
                    <td>Physics</td>
                    <td>STAFF004</td>
                </tr>
                <tr class="student-row">
                    <td>Student</td>
                    <td>alice_brown</td>
                    <td>student123</td>
                    <td>Alice Brown</td>
                    <td>Computer Science</td>
                    <td>STU001</td>
                </tr>
                <tr class="student-row">
                    <td>Student</td>
                    <td>bob_davis</td>
                    <td>student123</td>
                    <td>Bob Davis</td>
                    <td>Computer Science</td>
                    <td>STU002</td>
                </tr>
                <tr class="student-row">
                    <td>Student</td>
                    <td>carol_wilson</td>
                    <td>student123</td>
                    <td>Carol Wilson</td>
                    <td>Mathematics</td>
                    <td>STU003</td>
                </tr>
                <tr class="student-row">
                    <td>Student</td>
                    <td>daniel_moore</td>
                    <td>student123</td>
                    <td>Daniel Moore</td>
                    <td>Physics</td>
                    <td>STU004</td>
                </tr>
                <tr class="student-row">
                    <td>Student</td>
                    <td>emma_taylor</td>
                    <td>student123</td>
                    <td>Emma Taylor</td>
                    <td>Computer Science</td>
                    <td>STU005</td>
                </tr>
                <tr class="student-row">
                    <td>Student</td>
                    <td>frank_anderson</td>
                    <td>student123</td>
                    <td>Frank Anderson</td>
                    <td>Mathematics</td>
                    <td>STU006</td>
                </tr>
                <tr class="student-row">
                    <td>Student</td>
                    <td>grace_thomas</td>
                    <td>student123</td>
                    <td>Grace Thomas</td>
                    <td>Physics</td>
                    <td>STU007</td>
                </tr>
            </tbody>
        </table>
        
        <p><strong>Note:</strong> All staff passwords are <code>password123</code> and all student passwords are <code>student123</code></p>
    </div>
    
    <div style="text-align: center;">
        <a href="index.php" class="btn">🚀 Go to Login Page</a>
        <a href="#" onclick="window.location.reload();" class="btn" style="background: #28a745;">🔄 Run Setup Again</a>
    </div>
    
    <div style="margin-top: 30px; padding: 15px; background: #fff3cd; border-radius: 5px;">
        <strong>⚠️ Security Note:</strong> This setup script is for development/testing only. 
        In production, delete this file and use strong, unique passwords for all accounts.
    </div>
</body>
</html>
