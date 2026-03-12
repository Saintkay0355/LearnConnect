-- Student Results Management System Database Schema
-- Created: 2025-08-23

-- Student Results table
CREATE TABLE IF NOT EXISTS student_results (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    subject VARCHAR(100) NOT NULL,
    class_level ENUM('JSS1', 'JSS2', 'JSS3', 'SS1', 'SS2', 'SS3') NOT NULL,
    term ENUM('First Term', 'Second Term', 'Third Term') NOT NULL,
    session VARCHAR(20) NOT NULL, -- e.g., '2023/2024'
    ca_score DECIMAL(5,2) DEFAULT 0, -- Continuous Assessment (out of 40)
    exam_score DECIMAL(5,2) DEFAULT 0, -- Exam score (out of 60)
    total_score DECIMAL(5,2) GENERATED ALWAYS AS (ca_score + exam_score) STORED,
    grade VARCHAR(2) DEFAULT NULL, -- A, B, C, D, E, F
    position INT DEFAULT NULL, -- Position in class for this subject
    remarks TEXT DEFAULT NULL,
    uploaded_by INT NOT NULL, -- Staff ID who uploaded the result
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (uploaded_by) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_result (student_id, subject, class_level, term, session)
);

-- Class subjects table (to manage subjects per class)
CREATE TABLE IF NOT EXISTS class_subjects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    class_level ENUM('JSS1', 'JSS2', 'JSS3', 'SS1', 'SS2', 'SS3') NOT NULL,
    subject VARCHAR(100) NOT NULL,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_class_subject (class_level, subject)
);

-- Insert default subjects for each class
INSERT IGNORE INTO class_subjects (class_level, subject) VALUES
-- JSS1 Subjects
('JSS1', 'Mathematics'),
('JSS1', 'English Language'),
('JSS1', 'Basic Science'),
('JSS1', 'Basic Technology'),
('JSS1', 'Social Studies'),
('JSS1', 'Civic Education'),
('JSS1', 'Christian Religious Studies'),
('JSS1', 'Physical and Health Education'),
('JSS1', 'Cultural and Creative Arts'),
('JSS1', 'Computer Studies'),
('JSS1', 'French'),
('JSS1', 'Yoruba'),

-- JSS2 Subjects
('JSS2', 'Mathematics'),
('JSS2', 'English Language'),
('JSS2', 'Basic Science'),
('JSS2', 'Basic Technology'),
('JSS2', 'Social Studies'),
('JSS2', 'Civic Education'),
('JSS2', 'Christian Religious Studies'),
('JSS2', 'Physical and Health Education'),
('JSS2', 'Cultural and Creative Arts'),
('JSS2', 'Computer Studies'),
('JSS2', 'French'),
('JSS2', 'Yoruba'),

-- JSS3 Subjects
('JSS3', 'Mathematics'),
('JSS3', 'English Language'),
('JSS3', 'Basic Science'),
('JSS3', 'Basic Technology'),
('JSS3', 'Social Studies'),
('JSS3', 'Civic Education'),
('JSS3', 'Christian Religious Studies'),
('JSS3', 'Physical and Health Education'),
('JSS3', 'Cultural and Creative Arts'),
('JSS3', 'Computer Studies'),
('JSS3', 'French'),
('JSS3', 'Yoruba'),

-- SS1 Subjects
('SS1', 'Mathematics'),
('SS1', 'English Language'),
('SS1', 'Physics'),
('SS1', 'Chemistry'),
('SS1', 'Biology'),
('SS1', 'Geography'),
('SS1', 'Economics'),
('SS1', 'Government'),
('SS1', 'Literature in English'),
('SS1', 'Christian Religious Studies'),
('SS1', 'Computer Studies'),
('SS1', 'Further Mathematics'),

-- SS2 Subjects
('SS2', 'Mathematics'),
('SS2', 'English Language'),
('SS2', 'Physics'),
('SS2', 'Chemistry'),
('SS2', 'Biology'),
('SS2', 'Geography'),
('SS2', 'Economics'),
('SS2', 'Government'),
('SS2', 'Literature in English'),
('SS2', 'Christian Religious Studies'),
('SS2', 'Computer Studies'),
('SS2', 'Further Mathematics'),

-- SS3 Subjects
('SS3', 'Mathematics'),
('SS3', 'English Language'),
('SS3', 'Physics'),
('SS3', 'Chemistry'),
('SS3', 'Biology'),
('SS3', 'Geography'),
('SS3', 'Economics'),
('SS3', 'Government'),
('SS3', 'Literature in English'),
('SS3', 'Christian Religious Studies'),
('SS3', 'Computer Studies'),
('SS3', 'Further Mathematics');

-- Create indexes for better performance
CREATE INDEX idx_results_student ON student_results(student_id);
CREATE INDEX idx_results_class_term_session ON student_results(class_level, term, session);
CREATE INDEX idx_results_subject ON student_results(subject);
CREATE INDEX idx_class_subjects_class ON class_subjects(class_level);

-- Function to calculate grade based on total score
DELIMITER //
CREATE FUNCTION IF NOT EXISTS calculate_grade(score DECIMAL(5,2)) 
RETURNS VARCHAR(2)
READS SQL DATA
DETERMINISTIC
BEGIN
    DECLARE grade VARCHAR(2);
    
    IF score >= 80 THEN
        SET grade = 'A';
    ELSEIF score >= 70 THEN
        SET grade = 'B';
    ELSEIF score >= 60 THEN
        SET grade = 'C';
    ELSEIF score >= 50 THEN
        SET grade = 'D';
    ELSEIF score >= 40 THEN
        SET grade = 'E';
    ELSE
        SET grade = 'F';
    END IF;
    
    RETURN grade;
END//
DELIMITER ;

-- Trigger to automatically calculate grade when result is inserted or updated
DELIMITER //
CREATE TRIGGER IF NOT EXISTS calculate_grade_trigger
    BEFORE INSERT ON student_results
    FOR EACH ROW
BEGIN
    SET NEW.grade = calculate_grade(NEW.total_score);
END//

CREATE TRIGGER IF NOT EXISTS calculate_grade_update_trigger
    BEFORE UPDATE ON student_results
    FOR EACH ROW
BEGIN
    SET NEW.grade = calculate_grade(NEW.total_score);
END//
DELIMITER ;
