-- Admin System Setup for Millennium Model School
-- Run this script to add admin functionality to existing database

-- 1. Modify users table to include admin role
ALTER TABLE users MODIFY COLUMN role ENUM('student', 'staff', 'admin') NOT NULL;

-- 2. Create admin-specific tables

-- Admin settings table
CREATE TABLE IF NOT EXISTS admin_settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) UNIQUE NOT NULL,
    setting_value TEXT,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- System announcements table
CREATE TABLE IF NOT EXISTS announcements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    admin_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    content TEXT NOT NULL,
    target_audience ENUM('all', 'students', 'staff') DEFAULT 'all',
    is_active BOOLEAN DEFAULT TRUE,
    priority ENUM('low', 'medium', 'high') DEFAULT 'medium',
    expires_at DATETIME NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (admin_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Admin activity log
CREATE TABLE IF NOT EXISTS admin_activity_log (
    id INT AUTO_INCREMENT PRIMARY KEY,
    admin_id INT NOT NULL,
    action VARCHAR(100) NOT NULL,
    target_type VARCHAR(50), -- 'user', 'announcement', 'setting', etc.
    target_id INT,
    description TEXT,
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (admin_id) REFERENCES users(id) ON DELETE CASCADE
);

-- User registration requests (for admin approval)
CREATE TABLE IF NOT EXISTS registration_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    role ENUM('student', 'staff') NOT NULL,
    phone VARCHAR(20),
    department VARCHAR(100),
    student_id VARCHAR(20),
    staff_id VARCHAR(20),
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    admin_notes TEXT,
    requested_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    processed_at TIMESTAMP NULL,
    processed_by INT NULL,
    FOREIGN KEY (processed_by) REFERENCES users(id) ON DELETE SET NULL
);

-- 3. Insert default admin user
INSERT INTO users (username, email, password, first_name, last_name, role, is_active) 
VALUES ('admin', 'admin@millenniumschool.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'System', 'Administrator', 'admin', 1)
ON DUPLICATE KEY UPDATE role = 'admin';

-- 4. Insert default admin settings
INSERT INTO admin_settings (setting_key, setting_value, description) VALUES
('school_name', 'Millennium Model School', 'Official school name'),
('school_address', '123 Education Street, Learning City, LC 12345', 'School physical address'),
('school_phone', '+1 (555) 123-4567', 'Main school phone number'),
('school_email', 'info@millenniumschool.edu', 'Main school email address'),
('academic_year', '2024-2025', 'Current academic year'),
('semester', 'Fall 2024', 'Current semester'),
('registration_open', 'true', 'Whether new registrations are allowed'),
('maintenance_mode', 'false', 'System maintenance mode'),
('max_file_size', '10485760', 'Maximum file upload size in bytes (10MB)'),
('allowed_file_types', 'pdf,doc,docx,txt,jpg,jpeg,png', 'Allowed file extensions for uploads')
ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value);

-- 5. Create indexes for better performance
CREATE INDEX idx_announcements_target ON announcements(target_audience);
CREATE INDEX idx_announcements_active ON announcements(is_active);
CREATE INDEX idx_admin_log_admin ON admin_activity_log(admin_id);
CREATE INDEX idx_admin_log_action ON admin_activity_log(action);
CREATE INDEX idx_registration_status ON registration_requests(status);

-- 6. Update forum categories to include admin access
ALTER TABLE forum_categories MODIFY COLUMN access_level ENUM('student', 'staff', 'admin', 'general') NOT NULL;

-- Insert admin-only forum category
INSERT INTO forum_categories (name, description, access_level) VALUES
('Admin Discussion', 'Private discussion area for administrators', 'admin')
ON DUPLICATE KEY UPDATE access_level = 'admin';
