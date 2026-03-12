-- School Fees Management System Database Schema
-- Millennium Model School

-- 1. Fee Categories Table
CREATE TABLE IF NOT EXISTS fee_categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    is_mandatory BOOLEAN DEFAULT TRUE,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- 2. Academic Sessions Table
CREATE TABLE IF NOT EXISTS academic_sessions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    session_name VARCHAR(20) NOT NULL, -- e.g., "2024/2025"
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    is_current BOOLEAN DEFAULT FALSE,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- 3. Terms Table
CREATE TABLE IF NOT EXISTS terms (
    id INT AUTO_INCREMENT PRIMARY KEY,
    session_id INT NOT NULL,
    term_name ENUM('First Term', 'Second Term', 'Third Term') NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    is_current BOOLEAN DEFAULT FALSE,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (session_id) REFERENCES academic_sessions(id) ON DELETE CASCADE,
    UNIQUE KEY unique_session_term (session_id, term_name)
);

-- 4. Class Levels Table
CREATE TABLE IF NOT EXISTS class_levels (
    id INT AUTO_INCREMENT PRIMARY KEY,
    class_name VARCHAR(20) NOT NULL, -- JSS1, JSS2, JSS3, SS1, SS2, SS3
    class_order INT NOT NULL, -- For sorting: 1=JSS1, 2=JSS2, etc.
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_class_name (class_name)
);

-- 5. Fee Structure Table
CREATE TABLE IF NOT EXISTS fee_structure (
    id INT AUTO_INCREMENT PRIMARY KEY,
    session_id INT NOT NULL,
    term_id INT NOT NULL,
    class_level_id INT NOT NULL,
    fee_category_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    due_date DATE,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (session_id) REFERENCES academic_sessions(id) ON DELETE CASCADE,
    FOREIGN KEY (term_id) REFERENCES terms(id) ON DELETE CASCADE,
    FOREIGN KEY (class_level_id) REFERENCES class_levels(id) ON DELETE CASCADE,
    FOREIGN KEY (fee_category_id) REFERENCES fee_categories(id) ON DELETE CASCADE,
    UNIQUE KEY unique_fee_structure (session_id, term_id, class_level_id, fee_category_id)
);

-- 6. Student Fee Assignments Table
CREATE TABLE IF NOT EXISTS student_fee_assignments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    fee_structure_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL, -- Can be different from structure if student has discount/scholarship
    discount_amount DECIMAL(10,2) DEFAULT 0.00,
    discount_reason VARCHAR(255),
    due_date DATE,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (fee_structure_id) REFERENCES fee_structure(id) ON DELETE CASCADE,
    UNIQUE KEY unique_student_fee (student_id, fee_structure_id)
);

-- 7. Payment Methods Table
CREATE TABLE IF NOT EXISTS payment_methods (
    id INT AUTO_INCREMENT PRIMARY KEY,
    method_name VARCHAR(50) NOT NULL, -- 'paystack', 'bank_transfer', 'cash', 'cheque'
    display_name VARCHAR(100) NOT NULL,
    is_online BOOLEAN DEFAULT FALSE,
    is_active BOOLEAN DEFAULT TRUE,
    config JSON, -- Store API keys, bank details, etc.
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 8. Fee Payments Table
CREATE TABLE IF NOT EXISTS fee_payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    session_id INT NOT NULL,
    term_id INT NOT NULL,
    payment_reference VARCHAR(100) UNIQUE NOT NULL,
    payment_method_id INT NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    amount_paid DECIMAL(10,2) NOT NULL,
    payment_status ENUM('pending', 'processing', 'completed', 'failed', 'cancelled', 'refunded') DEFAULT 'pending',
    payment_date DATETIME,
    paystack_reference VARCHAR(100),
    paystack_access_code VARCHAR(100),
    gateway_response JSON, -- Store full gateway response
    receipt_number VARCHAR(50),
    notes TEXT,
    processed_by INT, -- Admin user who processed manual payments
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (session_id) REFERENCES academic_sessions(id) ON DELETE CASCADE,
    FOREIGN KEY (term_id) REFERENCES terms(id) ON DELETE CASCADE,
    FOREIGN KEY (payment_method_id) REFERENCES payment_methods(id),
    FOREIGN KEY (processed_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_student_session_term (student_id, session_id, term_id),
    INDEX idx_payment_status (payment_status),
    INDEX idx_payment_date (payment_date)
);

-- 9. Payment Items Table (breakdown of what was paid for)
CREATE TABLE IF NOT EXISTS payment_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    payment_id INT NOT NULL,
    fee_category_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (payment_id) REFERENCES fee_payments(id) ON DELETE CASCADE,
    FOREIGN KEY (fee_category_id) REFERENCES fee_categories(id) ON DELETE CASCADE
);

-- 10. Payment Notifications Table
CREATE TABLE IF NOT EXISTS payment_notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    payment_id INT,
    notification_type ENUM('payment_due', 'payment_reminder', 'payment_success', 'payment_failed') NOT NULL,
    title VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    is_read BOOLEAN DEFAULT FALSE,
    sent_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (payment_id) REFERENCES fee_payments(id) ON DELETE SET NULL,
    INDEX idx_student_unread (student_id, is_read)
);

-- Insert default data

-- Insert default fee categories
INSERT INTO fee_categories (name, description, is_mandatory) VALUES
('School Fees', 'Tuition and basic school fees', TRUE),
('Development Levy', 'School development and infrastructure', TRUE),
('Examination Fees', 'Internal and external examination fees', TRUE),
('Library Fees', 'Library usage and maintenance', TRUE),
('Sports Fees', 'Sports activities and equipment', FALSE),
('ICT Fees', 'Computer lab and technology fees', TRUE),
('Laboratory Fees', 'Science laboratory usage', TRUE),
('Hostel Fees', 'Boarding accommodation (if applicable)', FALSE),
('Transport Fees', 'School bus transportation', FALSE),
('Uniform Fees', 'School uniform and accessories', FALSE),
('Textbook Fees', 'Required textbooks and materials', TRUE),
('Extra-curricular Fees', 'Clubs and societies', FALSE);

-- Insert class levels
INSERT INTO class_levels (class_name, class_order) VALUES
('JSS1', 1),
('JSS2', 2),
('JSS3', 3),
('SS1', 4),
('SS2', 5),
('SS3', 6);

-- Insert current academic session
INSERT INTO academic_sessions (session_name, start_date, end_date, is_current) VALUES
('2024/2025', '2024-09-01', '2025-07-31', TRUE);

-- Insert terms for current session
INSERT INTO terms (session_id, term_name, start_date, end_date, is_current) VALUES
(1, 'First Term', '2024-09-01', '2024-12-20', TRUE),
(1, 'Second Term', '2025-01-08', '2025-04-11', FALSE),
(1, 'Third Term', '2025-04-28', '2025-07-31', FALSE);

-- Insert payment methods
INSERT INTO payment_methods (method_name, display_name, is_online, is_active) VALUES
('paystack', 'Paystack (Card/Bank Transfer)', TRUE, TRUE),
('bank_transfer', 'Direct Bank Transfer', FALSE, TRUE),
('cash', 'Cash Payment', FALSE, TRUE),
('cheque', 'Cheque Payment', FALSE, TRUE);

-- Create indexes for better performance
-- Note: MySQL doesn't support IF NOT EXISTS for indexes, so we'll handle this in the setup script

-- Add student class information to users table if not exists
ALTER TABLE users ADD COLUMN IF NOT EXISTS class_level_id INT NULL;
ALTER TABLE users ADD COLUMN IF NOT EXISTS admission_number VARCHAR(50) NULL;
ALTER TABLE users ADD COLUMN IF NOT EXISTS guardian_name VARCHAR(100) NULL;
ALTER TABLE users ADD COLUMN IF NOT EXISTS guardian_phone VARCHAR(20) NULL;
ALTER TABLE users ADD COLUMN IF NOT EXISTS guardian_email VARCHAR(100) NULL;

-- Add foreign key for class level
-- ALTER TABLE users ADD FOREIGN KEY (class_level_id) REFERENCES class_levels(id) ON DELETE SET NULL;
