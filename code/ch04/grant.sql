CREATE USER IF NOT EXISTS 'booking_app'@'localhost'
  IDENTIFIED BY 'change-this-password';
GRANT SELECT, INSERT, UPDATE, DELETE
  ON booking_demo.* TO 'booking_app'@'localhost';
