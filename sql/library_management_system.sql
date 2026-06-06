CREATE DATABASE IF NOT EXISTS library_management_system;
USE library_management_system;

DROP TABLE IF EXISTS wishlist;
DROP TABLE IF EXISTS reservations;
DROP TABLE IF EXISTS notices;
DROP TABLE IF EXISTS acquisitions;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS messages;
DROP TABLE IF EXISTS issued_books;
DROP TABLE IF EXISTS books;
DROP TABLE IF EXISTS members;
DROP TABLE IF EXISTS admins;

CREATE TABLE admins(id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(100),email VARCHAR(120) UNIQUE,password VARCHAR(255));
CREATE TABLE members(id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(100),email VARCHAR(120) UNIQUE,phone VARCHAR(20),address TEXT,password VARCHAR(255),status VARCHAR(20) DEFAULT 'Active',created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE categories(id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(80) UNIQUE,description TEXT,status VARCHAR(20) DEFAULT 'Active');
CREATE TABLE books(id INT AUTO_INCREMENT PRIMARY KEY,title VARCHAR(180),author VARCHAR(120),category VARCHAR(80),isbn VARCHAR(80),publisher VARCHAR(120),rack_no VARCHAR(40),total_copies INT,available_copies INT,image VARCHAR(100),status VARCHAR(20) DEFAULT 'Active',created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE issued_books(id INT AUTO_INCREMENT PRIMARY KEY,member_id INT,book_id INT,issue_date DATE,due_date DATE,return_date DATE NULL,status VARCHAR(30) DEFAULT 'Issued',fine DECIMAL(10,2) DEFAULT 0,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE messages(id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(100),email VARCHAR(120),message TEXT,status VARCHAR(20) DEFAULT 'Unread',created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE reservations(id INT AUTO_INCREMENT PRIMARY KEY,member_id INT,book_id INT,request_date DATE,status VARCHAR(30) DEFAULT 'Pending',admin_note TEXT,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE wishlist(id INT AUTO_INCREMENT PRIMARY KEY,member_id INT,book_id INT,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE notices(id INT AUTO_INCREMENT PRIMARY KEY,title VARCHAR(160),description TEXT,notice_date DATE,status VARCHAR(20) DEFAULT 'Active',created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE acquisitions(id INT AUTO_INCREMENT PRIMARY KEY,title VARCHAR(180),author VARCHAR(120),category VARCHAR(80),quantity INT,supplier VARCHAR(120),cost DECIMAL(10,2),status VARCHAR(40) DEFAULT 'Requested',created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);

INSERT INTO admins(name,email,password) VALUES ('Admin','admin@library.com','$2y$10$LcP/03D4g.DD7H3/LzjWLe1a8UqCxLXpIKxzw68Sv1B5DfEdyXh4C');
INSERT INTO members(name,email,phone,address,password,status) VALUES
('Rahul Sharma','rahul@student.com','9876543210','Pune, Maharashtra','$2y$10$6nhN2Iqtrf6LUMdLO1T23uqePnsmurReTbUtLcOvpGLbVQ/9mD0be','Active'),
('Priya Patil','priya@student.com','9876543211','Mumbai, Maharashtra','$2y$10$6nhN2Iqtrf6LUMdLO1T23uqePnsmurReTbUtLcOvpGLbVQ/9mD0be','Active');
INSERT INTO categories(name,description) VALUES ('Programming','Coding and software development books'),('Science','Physics, chemistry and science books'),('Commerce','Business and accounting books'),('Novel','Fiction and stories'),('History','Indian and world history'),('Competitive Exam','Exam preparation books');
INSERT INTO books(title,author,category,isbn,publisher,rack_no,total_copies,available_copies,image,status) VALUES
('Web Design Basics','Amit Kumar','Programming','ISBN1001','TechPress','A1',8,7,'books.svg','Active'),
('Database Systems','R. Sharma','Programming','ISBN1002','EduWorld','A2',6,5,'reading.svg','Active'),
('Modern Physics','S. Mehta','Science','ISBN1003','Science House','B1',5,5,'issue.svg','Active'),
('Business Accounting','P. Joshi','Commerce','ISBN1004','Commerce Pro','C1',7,7,'return.svg','Active'),
('Indian History','N. Verma','History','ISBN1005','Nation Books','D1',4,4,'books.svg','Active'),
('Classic Stories','K. Rao','Novel','ISBN1006','StoryLine','E1',9,9,'reading.svg','Active');
INSERT INTO issued_books(member_id,book_id,issue_date,due_date,return_date,status,fine) VALUES (1,1,'2026-04-10','2026-04-20',NULL,'Issued',0),(1,2,'2026-03-20','2026-03-30','2026-04-03','Returned',20);
INSERT INTO messages(name,email,message,status) VALUES ('Demo Member','demo@example.com','Please add more programming books.','Unread');
INSERT INTO notices(title,description,notice_date,status) VALUES ('Library Timing Updated','Library will remain open from 9 AM to 6 PM on working days.','2026-06-01','Active'),('Return Reminder','Please return books before due date to avoid fine.','2026-06-02','Active');
INSERT INTO reservations(member_id,book_id,request_date,status,admin_note) VALUES (2,1,'2026-06-01','Pending','Waiting for available copy');
INSERT INTO wishlist(member_id,book_id) VALUES (1,3),(1,5);
INSERT INTO acquisitions(title,author,category,quantity,supplier,cost,status) VALUES ('Python for Data Science','M. Kulkarni','Programming',5,'Pune Book Depot',2500,'Requested');
