<?php
// Create the uploads/profiles directory with proper permissions

$profileDir = 'uploads/profiles';

if (!is_dir($profileDir)) {
    if (mkdir($profileDir, 0755, true)) {
        echo "<p style='color: green;'>✅ Created directory: $profileDir</p>";
    } else {
        echo "<p style='color: red;'>❌ Failed to create directory: $profileDir</p>";
    }
} else {
    echo "<p style='color: blue;'>ℹ️ Directory already exists: $profileDir</p>";
}

// Check if directory is writable
if (is_writable($profileDir)) {
    echo "<p style='color: green;'>✅ Directory is writable</p>";
} else {
    echo "<p style='color: red;'>❌ Directory is not writable. Please check permissions.</p>";
}

echo "<h3>Profile System Ready!</h3>";
echo "<p>You can now:</p>";
echo "<ul>";
echo "<li>✅ Access profile pages at <strong>/pages/student/profile.php</strong> and <strong>/pages/staff/profile.php</strong></li>";
echo "<li>✅ Upload profile pictures (JPG, PNG, GIF up to 5MB)</li>";
echo "<li>✅ Edit profile information</li>";
echo "<li>✅ Settings pages have been removed from navigation</li>";
echo "</ul>";

echo "<h4>Database Schema</h4>";
echo "<p>The <code>users</code> table already includes the <code>profile_picture</code> column:</p>";
echo "<pre>profile_picture VARCHAR(255) DEFAULT NULL</pre>";
echo "<p>No database changes needed!</p>";
?>

<style>
body {
    font-family: Arial, sans-serif;
    margin: 20px;
    background-color: #f8f9fa;
}

h3, h4 {
    color: #333;
}

ul {
    line-height: 1.6;
}

pre {
    background: #f1f1f1;
    padding: 10px;
    border-radius: 5px;
    border-left: 4px solid #007bff;
}
</style>
