CREATE DATABASE herald_db;
USE herald_db;

CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id VARCHAR(20) UNIQUE NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    password_hash VARCHAR(255) NOT NULL
);

INSERT INTO students (student_id, full_name, password_hash) VALUES
('np03cs4a240023', 'Swornim Sanjel', '$2y$10$Something'),
('np03cs4a240025', 'Ram Sanjel', '$2y$10$pass'),
('np03cs4a240035', 'Anmol Sanjel', '$2y$10$pass');
