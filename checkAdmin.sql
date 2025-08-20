SELECT * FROM admins;
USE library_db;
UPDATE admins SET password = '$2y$12$4lDpM0HCSqdMQjyteYkWvOqM274y2S7YFgYB.hDjXz7GNzcbBohHO' WHERE username = 'admin';
SELECT username, password FROM admins;

