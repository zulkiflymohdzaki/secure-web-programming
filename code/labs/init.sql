-- One account for the chapter examples and the lab pages. Practice data only.
CREATE USER 'lab_user'@'%' IDENTIFIED BY 'lab-only-password';
GRANT SELECT, INSERT, UPDATE, DELETE ON booking_demo.* TO 'lab_user'@'%';
GRANT SELECT, INSERT, UPDATE ON booking_lab.* TO 'lab_user'@'%';
