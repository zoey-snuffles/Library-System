-- Fresh installation for Zoey's Library.
-- Import ONCE using phpMyAdmin. Uses the same four tables and columns as the existing project.
-- If your ca_library database is already working, you DO NOT need to import this file.
CREATE DATABASE IF NOT EXISTS ca_library CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ca_library;
CREATE TABLE IF NOT EXISTS Users (
 Username VARCHAR(50) PRIMARY KEY, Password VARCHAR(255) NOT NULL,
 first_name VARCHAR(50) NOT NULL, surname VARCHAR(50) NOT NULL,
 address_line1 VARCHAR(150) NOT NULL, address_line2 VARCHAR(150) NOT NULL,
 city VARCHAR(100) NOT NULL, telephone VARCHAR(20) NOT NULL, mobile VARCHAR(10) NOT NULL
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS Categories (
 category_id CHAR(3) PRIMARY KEY, category_description VARCHAR(100) NOT NULL
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS Books (
 ISBN VARCHAR(20) PRIMARY KEY, book_title VARCHAR(200) NOT NULL, author VARCHAR(150) NOT NULL,
 edition INT, `year` INT, category_id CHAR(3) NOT NULL, reserved CHAR(1) NOT NULL DEFAULT 'N', Image VARCHAR(100),
 CONSTRAINT books_category_fk FOREIGN KEY (category_id) REFERENCES Categories(category_id)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS Reservations (
 ISBN VARCHAR(20) PRIMARY KEY, username VARCHAR(50) NOT NULL, reserved_date DATE NOT NULL,
 CONSTRAINT reservations_book_fk FOREIGN KEY (ISBN) REFERENCES Books(ISBN),
 CONSTRAINT reservations_user_fk FOREIGN KEY (username) REFERENCES Users(Username)
) ENGINE=InnoDB;
INSERT IGNORE INTO Categories (category_id,category_description) VALUES
('01','Health'),('02','Business'),('03','Biography'),('04','Technology'),
('05','Travel'),('06','Self-Help'),('07','Cookery'),('08','Fiction');
INSERT IGNORE INTO Users (Username,Password,first_name,surname,address_line1,address_line2,city,telephone,mobile) VALUES
('alanjmckenna','t1234s','Alan','McKenna','38 Cranley Road','Fairview','Dublin','9998377','0856625567'),
('joecrotty','kj7899','Joseph','Crotty','Apt 5 Clyde Road','Donnybrook','Dublin','8887889','0876654456'),
('tommy100','123456','Tom','Behan','14 Hyde Road','Dalkey','Dublin','9983747','0876738782');
INSERT IGNORE INTO Books (ISBN,book_title,author,edition,`year`,category_id,reserved,Image) VALUES
('093-403992','Computers in Business','Alicia Oneill',3,1997,'03','N','computing in business.jpg'),
('23472-8729','Exploring Peru','Stephanie Birchi',4,2005,'05','N','exploring peru.jpg'),
('237-34823','Business Strategy','Joe Peppard',2,2002,'02','N','business strategy.jpg'),
('23u8-923849','A guide to nutrition','John Thorpe',2,1997,'01','N','guide to nutrition.jpg'),
('2983-3494','Cooking for children','Anabelle Sharpe',1,2003,'07','N','cooking for children.jpg'),
('82n8-308','computers for idiots','Susan O''Neill',5,1998,'04','N','computers for idiots.jpg'),
('9823-23984','My life in picture','Kevin Graham',8,2004,'01','N','my life in picture.jpg'),
('9823-2403-0','DaVinci Code','Dan Brown',1,2003,'08','N','davinci code.jpg'),
('98234-029384','My ranch in Texas','George Bush',1,2005,'01','Y','my ranch in texas.jpg'),
('9823-98345','How to cook Italian food','Jamie Oliver',2,2005,'07','Y','how to cook italian food.jpg'),
('9823-98487','Optimising your business','Cleo Blair',1,2001,'02','N','optimising your business.jpg'),
('988745-234','Tara Road','Maeve Binchy',4,2002,'08','N','tara road.jpg'),
('993-004-00','My life in bits','John Smith',1,2001,'01','N','my life in bits.jpg'),
('9987-0039882','Shooting History','Jon Snow',1,2003,'01','N','shooting history.jpg');
INSERT IGNORE INTO Reservations (ISBN,username,reserved_date) VALUES
('98234-029384','joecrotty','2008-10-11'),('9823-98345','tommy100','2008-10-11');
