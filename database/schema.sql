-- Student Grade System Database
-- Activity 6 - Arevalo, Zach Alfred M. (IT2R1)

CREATE DATABASE IF NOT EXISTS student_grade;
USE student_grade;

-- Students table
CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    school_id VARCHAR(20) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    course VARCHAR(100),
    age INT,
    gender VARCHAR(20)
);

-- Subjects table
CREATE TABLE subjects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    subject_code VARCHAR(20) NOT NULL,
    subject_name VARCHAR(100) NOT NULL
);

-- Grades table
CREATE TABLE grades (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT,
    subject_id INT,
    grade DECIMAL(3,2),
    FOREIGN KEY (student_id) REFERENCES students(id),
    FOREIGN KEY (subject_id) REFERENCES subjects(id)
);

-- Sample Data
INSERT INTO students (school_id, full_name, course, age, gender) VALUES
('2023300115', 'Zach Alfred Arevalo', 'Information Technology', 20, 'Male'),
('2023300116', 'Zyra Nadine Flores', 'Information Technology', 20, 'Female');

INSERT INTO subjects (subject_code, subject_name) VALUES
('NET 101', 'Networking 1 (Intro to Connectivity)'),
('PROG 101', 'Programming 1'),
('WEB 101', 'Web Development'),
('DB 101', 'Database Management'),
('SIA 101', 'Systems Integration');

INSERT INTO grades (student_id, subject_id, grade) VALUES
(1, 1, 1.75), (1, 2, 1.50), (1, 3, 2.00), (1, 4, 1.75), (1, 5, 1.25),
(2, 1, 1.50), (2, 2, 1.75), (2, 3, 2.00), (2, 4, 1.50), (2, 5, 1.75);

-- CLI Verification Commands:
-- SELECT * FROM students;
-- SELECT * FROM subjects;
-- SELECT s.full_name, sub.subject_code, g.grade FROM students s JOIN grades g ON s.id = g.student_id JOIN subjects sub ON g.subject_id = sub.id;
