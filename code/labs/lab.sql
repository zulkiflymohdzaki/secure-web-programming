CREATE DATABASE IF NOT EXISTS booking_lab CHARACTER SET utf8mb4;
USE booking_lab;
CREATE TABLE users (id INT PRIMARY KEY, email VARCHAR(100), password VARCHAR(255));
CREATE TABLE rooms (id INT PRIMARY KEY, name VARCHAR(100), capacity INT);
CREATE TABLE comments (id INT AUTO_INCREMENT PRIMARY KEY, body TEXT);
CREATE TABLE bookings (id INT PRIMARY KEY, user_id INT, purpose VARCHAR(200));
-- MD5 values of 'sunshine' and 'dragon2024'. MD5() is not built in to MySQL 9.7.
INSERT INTO users VALUES
  (1, 'aisyah@example.com', '0571749e2ac330a7455809c6b0e7af90'),
  (2, 'wei.ling@example.com', '936ca969784bfe546a096ff543db8270');
INSERT INTO rooms VALUES (1, 'Discussion Room A', 8), (2, 'Discussion Room B', 8),
                         (3, 'Computer Lab 3', 40);
INSERT INTO bookings VALUES (101, 1, 'Study group'),
                            (102, 2, 'Counselling session');
