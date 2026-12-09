CREATE DATABASE IF NOT EXISTS advising_management_db
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE advising_management_db;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS registrations;
DROP TABLE IF EXISTS sections;
DROP TABLE IF EXISTS students;
DROP TABLE IF EXISTS instructors;
DROP TABLE IF EXISTS courses;
DROP TABLE IF EXISTS semesters;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE users (
  user_id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(100) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('admin','student') NOT NULL DEFAULT 'student',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE students (
  student_id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL UNIQUE,
  student_no VARCHAR(30) NOT NULL UNIQUE,
  department VARCHAR(80) NOT NULL DEFAULT 'CSE',
  batch_year SMALLINT NULL,
  CONSTRAINT fk_students_user FOREIGN KEY (user_id) REFERENCES users(user_id)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE instructors (
  instructor_id INT AUTO_INCREMENT PRIMARY KEY,
  instructor_name VARCHAR(100) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  department VARCHAR(80) NOT NULL DEFAULT 'CSE'
) ENGINE=InnoDB;

CREATE TABLE courses (
  course_id INT AUTO_INCREMENT PRIMARY KEY,
  course_code VARCHAR(20) NOT NULL UNIQUE,
  course_title VARCHAR(150) NOT NULL,
  credit DECIMAL(3,1) NOT NULL,
  department VARCHAR(80) NOT NULL DEFAULT 'CSE',
  CHECK (credit > 0 AND credit <= 6)
) ENGINE=InnoDB;

CREATE TABLE semesters (
  semester_id INT AUTO_INCREMENT PRIMARY KEY,
  semester_name VARCHAR(50) NOT NULL UNIQUE,
  start_date DATE NOT NULL,
  end_date DATE NOT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 0,
  CHECK (end_date >= start_date)
) ENGINE=InnoDB;

CREATE TABLE sections (
  section_id INT AUTO_INCREMENT PRIMARY KEY,
  course_id INT NOT NULL,
  instructor_id INT NOT NULL,
  semester_id INT NOT NULL,
  section_no VARCHAR(10) NOT NULL,
  day_time VARCHAR(100) NOT NULL,
  room VARCHAR(50) NOT NULL,
  seat_capacity SMALLINT UNSIGNED NOT NULL,
  enrolled SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  CHECK (seat_capacity > 0),
  CHECK (enrolled <= seat_capacity),
  UNIQUE KEY uq_section (course_id, semester_id, section_no),
  CONSTRAINT fk_sections_course FOREIGN KEY (course_id) REFERENCES courses(course_id)
    ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_sections_instructor FOREIGN KEY (instructor_id) REFERENCES instructors(instructor_id)
    ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_sections_semester FOREIGN KEY (semester_id) REFERENCES semesters(semester_id)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE registrations (
  registration_id INT AUTO_INCREMENT PRIMARY KEY,
  student_id INT NOT NULL,
  section_id INT NOT NULL,
  registered_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_student_section (student_id, section_id),
  CONSTRAINT fk_reg_student FOREIGN KEY (student_id) REFERENCES students(student_id)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_reg_section FOREIGN KEY (section_id) REFERENCES sections(section_id)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Demo password hashes correspond to Admin@123 and Student@123.
INSERT INTO users (full_name,email,password_hash,role) VALUES
('System Administrator','admin@ewubd.edu','$2y$12$i8LQnMFNdue.hZl/Lcu03./ezpwNoIcZsvVJ.Bb4daSIwE3ZlHPSW','admin'),
('Demo Student','student@ewubd.edu','$2y$12$PKpWXEArj2P38HQql/xNNOQtm3Mf5O0FpfivgEpevkpxtYREg5klu','student');

-- Demo passwords are hashed with PHP password_hash().
INSERT INTO students (user_id,student_no,department,batch_year)
SELECT user_id,'2024-1-60-001','CSE',2024 FROM users WHERE email='student@ewubd.edu';

INSERT INTO instructors (instructor_name,email,department) VALUES
('Dr. Ayesha Rahman','ayesha.rahman@ewubd.edu','CSE'),
('Mr. Tanvir Hasan','tanvir.hasan@ewubd.edu','CSE'),
('Dr. Mahmud Karim','mahmud.karim@ewubd.edu','CSE');

INSERT INTO courses (course_code,course_title,credit,department) VALUES
('CSE302','Database Systems',3.0,'CSE'),
('CSE303','Database Systems Lab',1.0,'CSE'),
('CSE311','Algorithms',3.0,'CSE'),
('CSE321','Operating Systems',3.0,'CSE');

INSERT INTO semesters (semester_name,start_date,end_date,is_active) VALUES
('Fall 2026','2026-09-01','2026-12-31',1);

INSERT INTO sections (course_id,instructor_id,semester_id,section_no,day_time,room,seat_capacity,enrolled)
SELECT c.course_id,i.instructor_id,s.semester_id,'01','Sun/Tue 10:00 AM - 11:30 AM','Room  EM 205',35,0
FROM courses c,instructors i,semesters s
WHERE c.course_code='CSE302' AND i.email='ayesha.rahman@ewubd.edu' AND s.semester_name='Fall 2026';
INSERT INTO sections (course_id,instructor_id,semester_id,section_no,day_time,room,seat_capacity,enrolled)
SELECT c.course_id,i.instructor_id,s.semester_id,'02','Mon/Wed 02:00 PM - 03:30 PM','Room  AB 304',30,0
FROM courses c,instructors i,semesters s
WHERE c.course_code='CSE302' AND i.email='tanvir.hasan@ewubd.edu' AND s.semester_name='Fall 2026';
INSERT INTO sections (course_id,instructor_id,semester_id,section_no,day_time,room,seat_capacity,enrolled)
SELECT c.course_id,i.instructor_id,s.semester_id,'01','Sun/Tue 01:00 PM - 02:30 PM','Room  AB 201',25,0
FROM courses c,instructors i,semesters s
WHERE c.course_code='CSE311' AND i.email='mahmud.karim@ewubd.edu' AND s.semester_name='Fall 2026';
