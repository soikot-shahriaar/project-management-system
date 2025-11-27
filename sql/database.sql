-- Project Management System Database Schema
-- Created by Manus AI
-- This file contains the complete database structure for the project management system

-- Create database
CREATE DATABASE IF NOT EXISTS project_management;
USE project_management;

-- Drop tables if they exist (for clean setup)
DROP TABLE IF EXISTS tasks;
DROP TABLE IF EXISTS projects;
DROP TABLE IF EXISTS users;

-- Users table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    is_active BOOLEAN DEFAULT TRUE,
    INDEX idx_username (username),
    INDEX idx_email (email)
);

-- Projects table
CREATE TABLE projects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    deadline DATE,
    status ENUM('planning', 'active', 'completed', 'on_hold') DEFAULT 'planning',
    created_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_created_by (created_by),
    INDEX idx_status (status),
    INDEX idx_deadline (deadline)
);

-- Tasks table
CREATE TABLE tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    project_id INT NOT NULL,
    assigned_to INT,
    status ENUM('todo', 'in_progress', 'done') DEFAULT 'todo',
    priority ENUM('low', 'medium', 'high') DEFAULT 'medium',
    due_date DATE,
    created_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (project_id) REFERENCES projects(id) ON DELETE CASCADE,
    FOREIGN KEY (assigned_to) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_project_id (project_id),
    INDEX idx_assigned_to (assigned_to),
    INDEX idx_status (status),
    INDEX idx_due_date (due_date),
    INDEX idx_priority (priority)
);

-- Insert sample data

-- Sample users
-- Password for all users: 'password123'
INSERT INTO users (username, email, password_hash, first_name, last_name) VALUES
('admin', 'admin@example.com', '$2y$10$2dRTYFHrVol4pGOHJaBIaOxNYHgCrBmBGQg3aKXuTyV9Td5YBbLQC', 'Admin', 'User'),
('john_doe', 'john@example.com', '$2y$10$2dRTYFHrVol4pGOHJaBIaOxNYHgCrBmBGQg3aKXuTyV9Td5YBbLQC', 'John', 'Doe'),
('jane_smith', 'jane@example.com', '$2y$10$2dRTYFHrVol4pGOHJaBIaOxNYHgCrBmBGQg3aKXuTyV9Td5YBbLQC', 'Jane', 'Smith'),
('mike_wilson', 'mike@example.com', '$2y$10$2dRTYFHrVol4pGOHJaBIaOxNYHgCrBmBGQg3aKXuTyV9Td5YBbLQC', 'Mike', 'Wilson');

-- Sample projects
INSERT INTO projects (title, description, deadline, status, created_by) VALUES
('Website Redesign', 'Complete redesign of company website with modern UI/UX', '2024-03-15', 'active', 1),
('Mobile App Development', 'Develop a mobile application for iOS and Android platforms', '2024-04-30', 'planning', 1),
('Database Migration', 'Migrate legacy database to new cloud infrastructure', '2024-02-28', 'active', 2),
('Marketing Campaign', 'Launch new product marketing campaign across multiple channels', '2024-03-31', 'planning', 3);

-- Sample tasks
INSERT INTO tasks (title, description, project_id, assigned_to, status, priority, due_date, created_by) VALUES
-- Website Redesign tasks
('Create wireframes', 'Design wireframes for all main pages', 1, 2, 'done', 'high', '2024-01-15', 1),
('Design mockups', 'Create high-fidelity mockups based on wireframes', 1, 3, 'in_progress', 'high', '2024-01-25', 1),
('Frontend development', 'Implement responsive frontend using HTML, CSS, and JavaScript', 1, 2, 'todo', 'medium', '2024-02-15', 1),
('Backend integration', 'Integrate frontend with existing backend systems', 1, 4, 'todo', 'medium', '2024-02-28', 1),
('Testing and QA', 'Comprehensive testing of all website functionality', 1, 3, 'todo', 'high', '2024-03-10', 1),

-- Mobile App Development tasks
('Market research', 'Research competitor apps and user requirements', 2, 3, 'todo', 'medium', '2024-02-10', 1),
('UI/UX design', 'Design user interface and user experience for mobile app', 2, 3, 'todo', 'high', '2024-02-25', 1),
('iOS development', 'Develop native iOS application', 2, 2, 'todo', 'high', '2024-04-15', 1),
('Android development', 'Develop native Android application', 2, 4, 'todo', 'high', '2024-04-15', 1),

-- Database Migration tasks
('Data analysis', 'Analyze current database structure and data', 3, 2, 'done', 'high', '2024-01-20', 2),
('Migration plan', 'Create detailed migration plan and timeline', 3, 2, 'in_progress', 'high', '2024-01-30', 2),
('Setup cloud infrastructure', 'Configure new cloud database environment', 3, 4, 'todo', 'medium', '2024-02-10', 2),
('Data migration', 'Execute data migration from legacy to new system', 3, 2, 'todo', 'high', '2024-02-25', 2),

-- Marketing Campaign tasks
('Campaign strategy', 'Develop comprehensive marketing strategy', 4, 3, 'todo', 'high', '2024-02-15', 3),
('Content creation', 'Create marketing content for various channels', 4, 3, 'todo', 'medium', '2024-03-01', 3),
('Social media setup', 'Setup and configure social media campaigns', 4, 4, 'todo', 'low', '2024-03-15', 3),
('Launch campaign', 'Execute marketing campaign launch', 4, 3, 'todo', 'high', '2024-03-25', 3);

-- Create views for easier data retrieval

-- View for project overview with task counts
CREATE VIEW project_overview AS
SELECT 
    p.id,
    p.title,
    p.description,
    p.deadline,
    p.status,
    CONCAT(u.first_name, ' ', u.last_name) AS created_by_name,
    p.created_at,
    COUNT(t.id) AS total_tasks,
    SUM(CASE WHEN t.status = 'todo' THEN 1 ELSE 0 END) AS todo_tasks,
    SUM(CASE WHEN t.status = 'in_progress' THEN 1 ELSE 0 END) AS in_progress_tasks,
    SUM(CASE WHEN t.status = 'done' THEN 1 ELSE 0 END) AS completed_tasks
FROM projects p
LEFT JOIN users u ON p.created_by = u.id
LEFT JOIN tasks t ON p.id = t.project_id
GROUP BY p.id, p.title, p.description, p.deadline, p.status, u.first_name, u.last_name, p.created_at;

-- View for task details with user and project information
CREATE VIEW task_details AS
SELECT 
    t.id,
    t.title,
    t.description,
    t.status,
    t.priority,
    t.due_date,
    p.title AS project_title,
    CONCAT(assigned.first_name, ' ', assigned.last_name) AS assigned_to_name,
    CONCAT(creator.first_name, ' ', creator.last_name) AS created_by_name,
    t.created_at,
    t.updated_at
FROM tasks t
LEFT JOIN projects p ON t.project_id = p.id
LEFT JOIN users assigned ON t.assigned_to = assigned.id
LEFT JOIN users creator ON t.created_by = creator.id;

-- Create stored procedures for common operations

DELIMITER //

-- Procedure to get project statistics
CREATE PROCEDURE GetProjectStats(IN project_id INT)
BEGIN
    SELECT 
        COUNT(*) as total_tasks,
        SUM(CASE WHEN status = 'todo' THEN 1 ELSE 0 END) as todo_count,
        SUM(CASE WHEN status = 'in_progress' THEN 1 ELSE 0 END) as in_progress_count,
        SUM(CASE WHEN status = 'done' THEN 1 ELSE 0 END) as done_count,
        ROUND((SUM(CASE WHEN status = 'done' THEN 1 ELSE 0 END) / COUNT(*)) * 100, 2) as completion_percentage
    FROM tasks 
    WHERE project_id = project_id;
END //

-- Procedure to get user task summary
CREATE PROCEDURE GetUserTaskSummary(IN user_id INT)
BEGIN
    SELECT 
        p.title as project_title,
        COUNT(t.id) as assigned_tasks,
        SUM(CASE WHEN t.status = 'todo' THEN 1 ELSE 0 END) as todo_tasks,
        SUM(CASE WHEN t.status = 'in_progress' THEN 1 ELSE 0 END) as in_progress_tasks,
        SUM(CASE WHEN t.status = 'done' THEN 1 ELSE 0 END) as completed_tasks
    FROM tasks t
    JOIN projects p ON t.project_id = p.id
    WHERE t.assigned_to = user_id
    GROUP BY p.id, p.title
    ORDER BY p.title;
END //

DELIMITER ;

-- Grant permissions (adjust as needed for your environment)
-- GRANT ALL PRIVILEGES ON project_management_system.* TO 'pms_user'@'localhost' IDENTIFIED BY 'secure_password';
-- FLUSH PRIVILEGES;

