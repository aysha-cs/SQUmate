-- create squmate database
CREATE DATABASE squmate;
USE squmate;
-- --------------------- creating tables ---------------------

-- create table for attendance in attendanceTracker.js
CREATE TABLE attendance(
    id INT PRIMARY KEY AUTO_INCREMENT, 
    course VARCHAR(100) NOT NULL,
    total INT NOT NULL,
    attended INT NOT NULL,
    CHECK (total > 0),
    CHECK (attended >= 0 AND attended <= total)
);

-- create table for courses in gpaCalculator.js
CREATE TABLE courses(
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    credits INT NOT NULL,
    grade CHAR(2) NOT NULL,
    CHECK (credits > 0),
    CHECK (grade IN ('A', 'A-', 'B+', 'B', 'B-', 'C+', 'C', 'C-', 'D+', 'D', 'F'))
);

-- create table for grades in gradeTracjer.js
CREATE TABLE grades(
    id INT PRIMARY KEY AUTO_INCREMENT,
    assessment VARCHAR(100) NOT NULL,
    mark DECIMAL (5,2) NOT NULL,
    totalMarks DECIMAL (5,2) NOT NULL,
    weight DECIMAL (5,2) NOT NULL,
    CHECK (totalMarks > 0),
    CHECK (mark >= 0 AND mark <= totalMarks),
    CHECK (weight > 0 AND weight <= 100)
);


CREATE TABLE week(
    id INT PRIMARY KEY AUTO_INCREMENT,
    number INT NOT NULL,
    sun VARCHAR(100) NOT NULL,
    mon VARCHAR(100) NOT NULL,
    tue VARCHAR(100) NOT NULL,
    wed VARCHAR(100) NOT NULL,
    thu VARCHAR(100) NOT NULL,
    fri VARCHAR(100) NOT NULL,
    sat VARCHAR(100) NOT NULL
);
CREATE TABLE task(
    id INT PRIMARY KEY AUTO_INCREMENT,
  
    name VARCHAR(100) NOT NULL,
    date VARCHAR(100) NOT NULL,
    status VARCHAR(100) NOT NULL
    );

-- create table for login in index.html
CREATE TABLE users(
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(100) NOT NULL
);

-- create table for contact messages in index.html
CREATE TABLE contact_messages(
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_name VARCHAR(100) NOT NULL,
    student_email VARCHAR(100) NOT NULL,
    contact_topic VARCHAR(50) NOT NULL,
    reply_method VARCHAR(20),
    message TEXT NOT NULL,
    attachment VARCHAR(255),
    permission VARCHAR(10)
);

-- create table for contact questionnaire feedback
CREATE TABLE feedback(
    id INT PRIMARY KEY AUTO_INCREMENT,
    fullName VARCHAR(100) NOT NULL,
    studentEmail VARCHAR(100) NOT NULL,
    studentId CHAR(6) NOT NULL,
    rating VARCHAR(50) NOT NULL,
    tools VARCHAR(255) NOT NULL,
    comments TEXT NOT NULL
);

-- create table for event registration
CREATE TABLE event_registrations(
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_name VARCHAR(100) NOT NULL,
    student_email VARCHAR(100) NOT NULL,
    student_id CHAR(6) NOT NULL,
    college VARCHAR(100) NOT NULL,
    club_name VARCHAR(100) NOT NULL,
    event_type VARCHAR(50) NOT NULL,
    interests VARCHAR(255) NOT NULL,
    notes VARCHAR(300)

);


-- --------------------- inserting records ---------------------

-- insert records for attendance
INSERT INTO attendance (id, course, total, attended) VALUES (1, 'Web Development', 20, 18);
INSERT INTO attendance (id, course, total, attended) VALUES (2, 'Computer Organization', 24, 22);
INSERT INTO attendance (id, course, total, attended) VALUES (3, 'Data Structure', 18, 16);
INSERT INTO attendance (id, course, total, attended) VALUES (4, 'Database System', 20, 19);
INSERT INTO attendance (id, course, total, attended) VALUES (5, 'Computer Networks', 16, 15);

-- insert records for courses
INSERT INTO courses (id, name, credits, grade) VALUES (1, 'Web Development', 3, 'A');
INSERT INTO courses (id, name, credits, grade) VALUES (2, 'Computer Organization', 3, 'B+');
INSERT INTO courses (id, name, credits, grade) VALUES (3, 'Data Structure', 3, 'A-');
INSERT INTO courses (id, name, credits, grade) VALUES (4, 'Database System', 3, 'B');
INSERT INTO courses (id, name, credits, grade) VALUES (5, 'Computer Networks', 3, 'A');

-- insert records for grades
INSERT INTO grades (id, assessment, mark, totalMarks, weight) VALUES (1, 'Quiz1', 8, 10, 10);
INSERT INTO grades (id, assessment, mark, totalMarks, weight) VALUES (2, 'Quiz2', 9, 10, 10);
INSERT INTO grades (id, assessment, mark, totalMarks, weight) VALUES (3, 'Project', 18, 20, 15);
INSERT INTO grades (id, assessment, mark, totalMarks, weight) VALUES (4, 'Midterm', 25, 30, 25);
INSERT INTO grades (id, assessment, mark, totalMarks, weight) VALUES (5, 'Final', 35, 40, 40);

-- Insert record for logi
INSERT INTO users (id, name, email, password) VALUES (1, 'Test Student', 'student@student.squ.edu.om', 'Student123');

-- --------------------- display records ---------------------

SELECT * FROM attendance;
SELECT * FROM courses;
SELECT * FROM grades;
SELECT id, email FROM users;
SELECT * FROM feedback;
SELECT * FROM event_registrations;
