SELECT student_id, password, name, email FROM students;
USE library_db;
INSERT INTO students (student_id, password, name, email) VALUES
('STU0001', '$2y$12$lZ0N55rzrs/37yr/Wsm0ROeaEVkSKqNyN2.Oj2OredEZSwIcNM33i', 'Nguyễn Văn A', 'nva@gmail.com'),
('STU0002', '$2y$12$8epVcwqAhUNqkjXuO7xLD.zM1OC6OKB1zRmJUMuUZ4529FjZq9hHK', 'Trần Thị B', 'ttb@gmail.com'),
('STU0003', '$2y$12$.kR2U/0EgCWfet4idZ.8../x92jF2z4rfOXX8vwrda20L5yKHvq9a', 'Lê Văn C', 'lvc@gmail.com');
INSERT INTO students (student_id, password, name, email) VALUES
('STU0004', '$2y$12$rKEGcSLc1riDCBXXQfABUOWjU/3vRNce84cfcYB4q1trh./En6s0S', 'Lê Thi D', 'ltd123@gmail.com');

SELECT * FROM students WHERE id = 1;

USE library_db;
DESCRIBE issued_books;
DESCRIBE books;
SELECT * FROM issued_books WHERE student_id = 1 AND returned_at IS NULL;

INSERT INTO books (title) VALUES ('Sách Lập trình PHP');
INSERT INTO issued_books (book_id, student_id, issue_date) VALUES (1, 1, '2025-08-01');

SELECT * FROM issued_books

INSERT INTO books (title) VALUES
('Sách Lập trình PHP'),
('Hướng dẫn JavaScript'),
('Giáo trình Python'),
('Lịch sử Việt Nam'),
('Toán cao cấp');

USE library_db;
INSERT INTO issued_books (book_id, student_id, issue_date) VALUES
(2, 2, '2025-08-02'),
(3, 3, '2025-08-03'),
(4, 1, '2025-08-04'),
(5, 2, '2025-08-05');