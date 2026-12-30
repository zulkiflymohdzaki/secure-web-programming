CREATE DATABASE IF NOT EXISTS campus_rooms CHARACTER SET utf8mb4;
USE campus_rooms;

CREATE TABLE users (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  full_name     VARCHAR(100) NOT NULL,
  email         VARCHAR(254) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role          ENUM('student', 'staff', 'admin') NOT NULL DEFAULT 'student',
  created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE rooms (
  id       INT AUTO_INCREMENT PRIMARY KEY,
  name     VARCHAR(100) NOT NULL UNIQUE,
  capacity SMALLINT UNSIGNED NOT NULL
);

CREATE TABLE bookings (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  user_id      INT NOT NULL,
  room_id      INT NOT NULL,
  booking_date DATE NOT NULL,
  slot         ENUM('am', 'pm') NOT NULL,
  purpose      VARCHAR(200) NOT NULL,
  FOREIGN KEY (user_id) REFERENCES users (id),
  FOREIGN KEY (room_id) REFERENCES rooms (id),
  UNIQUE KEY one_booking_per_slot (room_id, booking_date, slot)
);

CREATE TABLE login_attempts (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  email        VARCHAR(254) NOT NULL,
  ip           VARCHAR(45) NOT NULL,
  attempted_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY by_email (email, attempted_at),
  KEY by_ip (ip, attempted_at)
);

CREATE TABLE password_resets (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  user_id    INT NOT NULL,
  token_hash CHAR(64) NOT NULL UNIQUE,
  expires_at DATETIME NOT NULL,
  used_at    DATETIME NULL,
  FOREIGN KEY (user_id) REFERENCES users (id)
);

CREATE TABLE documents (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  user_id       INT NOT NULL,
  stored_name   CHAR(36) NOT NULL UNIQUE,
  original_name VARCHAR(150) NOT NULL,
  mime          VARCHAR(50) NOT NULL,
  FOREIGN KEY (user_id) REFERENCES users (id)
);

INSERT INTO rooms (name, capacity) VALUES
  ('Discussion Room A', 8), ('Discussion Room B', 8), ('Computer Lab 3', 40);
