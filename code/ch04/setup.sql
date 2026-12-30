CREATE DATABASE IF NOT EXISTS booking_demo
  CHARACTER SET utf8mb4;
USE booking_demo;

CREATE TABLE rooms (
  id        INT AUTO_INCREMENT PRIMARY KEY,
  name      VARCHAR(100) NOT NULL UNIQUE,
  capacity  SMALLINT UNSIGNED NOT NULL
);

CREATE TABLE bookings (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  room_id      INT NOT NULL,
  email        VARCHAR(254) NOT NULL,
  booking_date DATE NOT NULL,
  slot         ENUM('am', 'pm') NOT NULL,
  FOREIGN KEY (room_id) REFERENCES rooms (id),
  UNIQUE KEY one_booking_per_slot (room_id, booking_date, slot)
);

INSERT INTO rooms (name, capacity) VALUES
  ('Discussion Room A', 8),
  ('Discussion Room B', 8),
  ('Computer Lab 3', 40);
