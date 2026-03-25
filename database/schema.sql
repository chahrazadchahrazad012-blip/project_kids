-- Fun Classes Database Schema
-- Create database and tables for the educational platform

CREATE DATABASE IF NOT EXISTS fun_classes;
USE fun_classes;

-- Users table with role-based access
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('student', 'teacher', 'admin') DEFAULT 'student',
    age_group ENUM('6-9', '10-14', '15+') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    is_active BOOLEAN DEFAULT TRUE
);

-- Courses table for different programming topics
CREATE TABLE courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    description TEXT,
    age_group ENUM('6-9', '10-14', '15+') NOT NULL,
    difficulty_level ENUM('beginner', 'intermediate', 'advanced') DEFAULT 'beginner',
    content_type ENUM('scratch', 'python', 'html', 'css', 'javascript', 'php') NOT NULL,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    is_active BOOLEAN DEFAULT TRUE,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
);

-- Lessons within courses
CREATE TABLE lessons (
    id INT AUTO_INCREMENT PRIMARY KEY,
    course_id INT NOT NULL,
    title VARCHAR(100) NOT NULL,
    content TEXT NOT NULL,
    lesson_order INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
);

-- Exercises for hands-on practice
CREATE TABLE exercises (
    id INT AUTO_INCREMENT PRIMARY KEY,
    lesson_id INT NOT NULL,
    title VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    starter_code TEXT,
    solution_code TEXT,
    points INT DEFAULT 10,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (lesson_id) REFERENCES lessons(id) ON DELETE CASCADE
);

-- User progress tracking
CREATE TABLE user_progress (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    course_id INT NOT NULL,
    lesson_id INT,
    exercise_id INT,
    status ENUM('not_started', 'in_progress', 'completed') DEFAULT 'not_started',
    score INT DEFAULT 0,
    completed_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
    FOREIGN KEY (lesson_id) REFERENCES lessons(id) ON DELETE CASCADE,
    FOREIGN KEY (exercise_id) REFERENCES exercises(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_exercise (user_id, exercise_id)
);

-- Sessions table for secure session management
CREATE TABLE user_sessions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    session_token VARCHAR(255) NOT NULL,
    expires_at TIMESTAMP NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_session_token (session_token),
    INDEX idx_expires_at (expires_at)
);

-- Insert default admin user (password: admin123)
INSERT INTO users (username, email, password_hash, role, age_group) VALUES 
('admin', 'admin@funclasses.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', '15+');

-- Insert sample courses
INSERT INTO courses (title, description, age_group, content_type, created_by) VALUES 
('Visual Programming Basics', 'Learn programming concepts through drag-and-drop blocks', '6-9', 'scratch', 1),
('Python for Kids', 'Introduction to Python programming language', '10-14', 'python', 1),
('Web Development Fundamentals', 'Learn HTML, CSS, and JavaScript', '15+', 'html', 1),
('Advanced Python Programming', 'Object-oriented programming and advanced concepts', '15+', 'python', 1);

-- Insert sample lessons
INSERT INTO lessons (course_id, title, content, lesson_order) VALUES 
(1, 'What is Programming?', 'Programming is like giving instructions to a computer. Just like you follow a recipe to bake cookies, computers follow programs to do tasks.', 1),
(1, 'Your First Block Program', 'Let''s create your first program using colorful blocks! We''ll make a character move and say hello.', 2),
(2, 'Python Basics', 'Python is a friendly programming language. Let''s start with printing messages and using variables.', 1),
(2, 'Working with Numbers', 'Learn how to do math in Python and create simple calculators.', 2),
(3, 'HTML Structure', 'HTML is the skeleton of web pages. Learn how to create headings, paragraphs, and links.', 1),
(3, 'Styling with CSS', 'CSS makes web pages beautiful. Learn colors, fonts, and layouts.', 2);

-- Insert sample exercises
INSERT INTO exercises (lesson_id, title, description, starter_code, solution_code, points) VALUES 
(1, 'Understanding Instructions', 'Arrange the blocks to make the character say "Hello World!"', '<!-- Drag blocks here -->', '<!-- Solution: Say "Hello World!" block -->', 5),
(3, 'Print Your Name', 'Write a Python program that prints your name', 'print("Your name here")', 'print("Student Name")', 10),
(5, 'Create a Heading', 'Create an HTML page with a main heading', '<html><body></body></html>', '<html><body><h1>My First Webpage</h1></body></html>', 10);