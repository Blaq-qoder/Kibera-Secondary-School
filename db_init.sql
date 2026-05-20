CREATE DATABASE IF NOT EXISTS kibera_school CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE kibera_school;

CREATE TABLE IF NOT EXISTS contacts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL,
  subject VARCHAR(150) DEFAULT NULL,
  message TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS admissions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(150) NOT NULL,
  email VARCHAR(150) NOT NULL,
  phone VARCHAR(50) DEFAULT NULL,
  current_school VARCHAR(150) DEFAULT NULL,
  message TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS library_resources (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  author VARCHAR(150) DEFAULT NULL,
  category VARCHAR(100) DEFAULT NULL,
  description TEXT,
  url VARCHAR(512) DEFAULT NULL,
  available TINYINT(1) DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO library_resources (title, author, category, description, url, available) VALUES
('The Oxford English Dictionary', 'Oxford University Press', 'Reference', 'Comprehensive English language dictionary for research and writing.', '', 1),
('Principles of Mathematics', 'K. Ross', 'Mathematics', 'Foundational concepts and problem solving for high school learners.', '', 1),
('Biology for School', 'N. Mwangi', 'Science', 'A practical guide to biology topics aligned with national exams.', '', 1),
('Shakespeare for Students', 'William Shakespeare', 'Literature', 'A collection of plays and study notes for literature studies.', '', 1);
