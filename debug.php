<?php
/**
 * Debug Script for Index.php Issues
 * Use this to diagnose why index.php is not loading
 */

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>🔍 Debug Information for Index.php</h2>";

// Test 1: PHP Version
echo "<h3>1. PHP Version Check</h3>";
echo "PHP Version: " . phpversion() . "<br>";
echo "PHP SAPI: " . php_sapi_name() . "<br><br>";

// Test 2: File Existence
echo "<h3>2. File Existence Check</h3>";
$files_to_check = [
    'index.php',
    'includes/config.php',
    'includes/auth.php',
    'images/scholarship.png'
];

foreach ($files_to_check as $file) {
    if (file_exists($file)) {
        echo "✅ {$file} - EXISTS<br>";
    } else {
        echo "❌ {$file} - MISSING<br>";
    }
}
echo "<br>";

// Test 3: Include Files Test
echo "<h3>3. Include Files Test</h3>";
try {
    echo "Testing config.php include...<br>";
    require_once 'includes/config.php';
    echo "✅ config.php loaded successfully<br>";
    
    echo "Testing auth.php include...<br>";
    require_once 'includes/auth.php';
    echo "✅ auth.php loaded successfully<br>";
    
} catch (Exception $e) {
    echo "❌ Include error: " . $e->getMessage() . "<br>";
} catch (Error $e) {
    echo "❌ Fatal error: " . $e->getMessage() . "<br>";
}
echo "<br>";

// Test 4: Database Connection
echo "<h3>4. Database Connection Test</h3>";
try {
    if (isset($pdo)) {
        echo "✅ Database connection exists<br>";
        $stmt = $pdo->query("SELECT 1");
        echo "✅ Database query successful<br>";
    } else {
        echo "❌ Database connection not found<br>";
    }
} catch (Exception $e) {
    echo "❌ Database error: " . $e->getMessage() . "<br>";
}
echo "<br>";

// Test 5: Session Test
echo "<h3>5. Session Test</h3>";
if (session_status() === PHP_SESSION_ACTIVE) {
    echo "✅ Session is active<br>";
    echo "Session ID: " . session_id() . "<br>";
    if (isset($_SESSION['user_id'])) {
        echo "User ID in session: " . $_SESSION['user_id'] . "<br>";
        echo "User role: " . ($_SESSION['role'] ?? 'not set') . "<br>";
    } else {
        echo "No user logged in<br>";
    }
} else {
    echo "❌ Session not active<br>";
}
echo "<br>";

// Test 6: Memory and Execution
echo "<h3>6. System Resources</h3>";
echo "Memory Limit: " . ini_get('memory_limit') . "<br>";
echo "Max Execution Time: " . ini_get('max_execution_time') . " seconds<br>";
echo "Current Memory Usage: " . round(memory_get_usage() / 1024 / 1024, 2) . " MB<br>";
echo "<br>";

// Test 7: Error Log Check
echo "<h3>7. Recent PHP Errors</h3>";
$error_log = ini_get('error_log');
if ($error_log && file_exists($error_log)) {
    echo "Error log location: {$error_log}<br>";
    $errors = file($error_log);
    if ($errors) {
        $recent_errors = array_slice($errors, -10); // Last 10 errors
        echo "Recent errors:<br>";
        foreach ($recent_errors as $error) {
            if (strpos($error, date('Y-m-d')) !== false) { // Today's errors
                echo "<code style='color: red;'>" . htmlspecialchars($error) . "</code><br>";
            }
        }
    } else {
        echo "No errors in log file<br>";
    }
} else {
    echo "No error log file found or configured<br>";
}
echo "<br>";

// Test 8: Apache/Server Info
echo "<h3>8. Server Information</h3>";
echo "Server Software: " . ($_SERVER['SERVER_SOFTWARE'] ?? 'Unknown') . "<br>";
echo "Document Root: " . ($_SERVER['DOCUMENT_ROOT'] ?? 'Unknown') . "<br>";
echo "Script Name: " . ($_SERVER['SCRIPT_NAME'] ?? 'Unknown') . "<br>";
echo "Request URI: " . ($_SERVER['REQUEST_URI'] ?? 'Unknown') . "<br>";
echo "<br>";

// Test 9: Try to include index.php content
echo "<h3>9. Index.php Content Test</h3>";
try {
    ob_start();
    
    // Capture any output from index.php
    $index_content = file_get_contents('index.php');
    
    if ($index_content === false) {
        echo "❌ Cannot read index.php file<br>";
    } else {
        echo "✅ Index.php file readable (" . strlen($index_content) . " bytes)<br>";
        
        // Check for syntax errors
        $syntax_check = php_check_syntax('index.php');
        if ($syntax_check) {
            echo "✅ Index.php syntax is valid<br>";
        } else {
            echo "❌ Index.php has syntax errors<br>";
        }
    }
    
    ob_end_clean();
    
} catch (Exception $e) {
    echo "❌ Error testing index.php: " . $e->getMessage() . "<br>";
}
echo "<br>";

// Test 10: Permissions Check
echo "<h3>10. File Permissions</h3>";
$perms = fileperms('index.php');
echo "Index.php permissions: " . substr(sprintf('%o', $perms), -4) . "<br>";
if (is_readable('index.php')) {
    echo "✅ Index.php is readable<br>";
} else {
    echo "❌ Index.php is not readable<br>";
}
echo "<br>";

// Test 11: .htaccess Check
echo "<h3>11. .htaccess Check</h3>";
if (file_exists('.htaccess')) {
    echo "✅ .htaccess file exists<br>";
    $htaccess_content = file_get_contents('.htaccess');
    echo "Content preview:<br>";
    echo "<pre>" . htmlspecialchars(substr($htaccess_content, 0, 500)) . "</pre>";
} else {
    echo "ℹ️ No .htaccess file found<br>";
}
echo "<br>";

// Recommendations
echo "<h3>🔧 Troubleshooting Steps</h3>";
echo "<ol>";
echo "<li><strong>Check Apache Error Log:</strong> Look in XAMPP/logs/apache_error.log for specific errors</li>";
echo "<li><strong>Check PHP Error Log:</strong> Look in XAMPP/logs/php_error.log for PHP errors</li>";
echo "<li><strong>Restart Apache:</strong> Restart Apache server in XAMPP control panel</li>";
echo "<li><strong>Clear Browser Cache:</strong> Clear browser cache and try again</li>";
echo "<li><strong>Check URL:</strong> Make sure you're using http://localhost/final/index.php</li>";
echo "<li><strong>File Permissions:</strong> Ensure files have proper read permissions</li>";
echo "</ol>";

echo "<br><hr>";
echo "<p><strong>Next Steps:</strong></p>";
echo "<ul>";
echo "<li><a href='index.php'>Try loading index.php again</a></li>";
echo "<li><a href='login.php'>Try loading login.php</a></li>";
echo "<li><a href='admin/dashboard.php'>Try loading admin dashboard</a></li>";
echo "</ul>";

// Function to check syntax (if available)
function php_check_syntax($filename) {
    if (!function_exists('php_check_syntax')) {
        // Alternative syntax check using php -l
        $output = shell_exec("php -l " . escapeshellarg($filename) . " 2>&1");
        return strpos($output, 'No syntax errors') !== false;
    }
    return php_check_syntax($filename);
}
?>
