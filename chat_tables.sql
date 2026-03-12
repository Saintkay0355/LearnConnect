-- Additional tables for simple chat functionality
-- Run this after the main database_schema.sql

USE student_lecturer_portal;

-- Staff chat messages table
CREATE TABLE IF NOT EXISTS staff_chat_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    content TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- General chat messages table (for both staff and students)
CREATE TABLE IF NOT EXISTS general_chat_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    content TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Student chat messages table
CREATE TABLE IF NOT EXISTS student_chat_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    content TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Create indexes for better performance
CREATE INDEX idx_staff_chat_user ON staff_chat_messages(user_id);
CREATE INDEX idx_staff_chat_created ON staff_chat_messages(created_at);
CREATE INDEX idx_general_chat_user ON general_chat_messages(user_id);
CREATE INDEX idx_general_chat_created ON general_chat_messages(created_at);
CREATE INDEX idx_student_chat_user ON student_chat_messages(user_id);
CREATE INDEX idx_student_chat_created ON student_chat_messages(created_at);
