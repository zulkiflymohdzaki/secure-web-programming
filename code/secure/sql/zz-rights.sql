-- The MySQL image gives the new account every right on the database.
-- Take them back and grant only what the application needs.
REVOKE ALL PRIVILEGES ON `campus\_rooms`.* FROM 'booking_app'@'%';
GRANT SELECT, INSERT, UPDATE, DELETE ON campus_rooms.* TO 'booking_app'@'%';
