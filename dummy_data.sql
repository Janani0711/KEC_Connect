-- Dummy Data for KEC Connect
USE kec_connect_db;

-- 1. Clear existing data
SET FOREIGN_KEY_CHECKS = 0;
TRUNCATE TABLE answers;
TRUNCATE TABLE questions;
TRUNCATE TABLE opportunities;
TRUNCATE TABLE chat_messages;
TRUNCATE TABLE users;
SET FOREIGN_KEY_CHECKS = 1;

-- 2. Insert Users (Password is 'password')
INSERT INTO users (id, roll_no, full_name, department, user_type, password) VALUES 
(1, '21IT101', 'Arjun Kumar', 'Information Technology', 'junior', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
(2, '20CS205', 'Priya Sharma', 'Computer Science', 'senior', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
(3, '15ME301', 'Rahul Nair', 'Mechanical Engineering', 'alumni', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- 3. Insert Opportunities
INSERT INTO opportunities (user_id, job_title, company_name, description, location, job_type, posted_at) VALUES 
(3, 'Software Engineer Intern', 'Google', 'Looking for bright minds for our summer internship program.', 'Bangalore', 'Internship', NOW()),
(3, 'Full Stack Developer', 'Microsoft', 'Seeking experienced developers with React and Node.js knowledge.', 'Hyderabad', 'Full-Time', NOW()),
(3, 'My Journey to Mechanical Excellence', 'Alumni Success', 'I started as a quiet student at KEC and now I lead a team at Tesla. Here is my story...', 'USA', 'Story', NOW());

-- 4. Insert Questions
INSERT INTO questions (question_id, user_id, category, question_text, created_at, status) VALUES 
(1, 1, 'placements', 'What are the most important subjects for IT placements in 2026?', NOW(), 'answered'),
(2, 1, 'it', 'How to get started with Web Development as a beginner?', NOW(), 'pending');

-- 5. Insert Answers
INSERT INTO answers (question_id, user_id, answer_text, created_at) VALUES 
(1, 2, 'Focus on Data Structures, Algorithms, and System Design. Also, make sure your DBMS concepts are strong.', NOW()),
(1, 3, 'In addition to what Priya said, networking and projects on GitHub are highly valued by recruiters today.', NOW());
