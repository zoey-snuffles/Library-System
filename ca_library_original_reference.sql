-- SQL

--copy of the sql that exists on the phpmyadmin server--

CREATE DATABASE IF NOT EXISTS ca_library;
USE ca_library;


/* create the tables*/
CREATE TABLE users (
    username VARCHAR(50) PRIMARY KEY,
    password VARCHAR(255) NOT NULL,
    first_name VARCHAR(50) NOT NULL,
    surname VARCHAR(50) NOT NULL,
    address_line1 VARCHAR(150) NOT NULL,
    address_line2 VARCHAR(150),
    city VARCHAR(100) NOT NULL,
    telephone VARCHAR(20),
    mobile VARCHAR(10) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE categories (
    category_id CHAR(3) PRIMARY KEY,
    category_description VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE books (
    ISBN VARCHAR(20) PRIMARY KEY,
    book_title VARCHAR(200) NOT NULL,
    author VARCHAR(150) NOT NULL,
    edition INT,
    `year` INT,
    category_id CHAR(3) NOT NULL REFERENCES categories(category_id),
    reserved CHAR(1) NOT NULL DEFAULT 'N'
) ENGINE=InnoDB;

CREATE TABLE Reservations (
    ISBN VARCHAR(20) PRIMARY KEY REFERENCES Books(ISBN),
    username VARCHAR(50) NOT NULL REFERENCES users(username),
    reserved_date DATE NOT NULL
) ENGINE=InnoDB;

/* add the data*/

USE ca_library;


-- 1. CATEGORIES
INSERT INTO categories
    (category_id, category_description)
VALUES
    ('01', 'Health'),
    ('02', 'Business'),
    ('03', 'Biography'),
    ('04', 'Technology'),
    ('05', 'Travel'),
    ('06', 'Self-Help'),
    ('07', 'Cookery'),
    ('08', 'Fiction');


-- 2. USERS
INSERT INTO users
    (username, password, first_name, surname,
     address_line1, address_line2, city,
     phone, mobile)
VALUES
    ('alanjmckenna', 't1234s', 'Alan', 'McKenna',
     '38 Cranley Road', 'Fairview', 'Dublin',
     '9998377', '856625567'),

    ('joecrotty', 'kj7899', 'Joseph', 'Crotty',
     'Apt 5 Clyde Road', 'Donnybrook', 'Dublin',
     '8887889', '876654456'),

    ('tommy100', '123456', 'tom', 'behan',
     '14 hyde road', 'dalkey', 'dublin',
     '9983747', '876738782');



-- 3. BOOKS
INSERT INTO books
    (ISBN, book_title, author, edition,
     `year`, category_id, reserved)
VALUES
    ('093-403992', 'Computers in Business',
     'Alicia Oneill', 3, 1997, '003', 'N'),

    ('23472-8729', 'Exploring Peru',
     'Stephanie Birchi', 4, 2005, '005', 'N'),

    ('237-34823', 'Business Strategy',
     'Joe Peppard', 2, 2002, '002', 'N'),

    ('23u8-923849', 'A guide to nutrition',
     'John Thorpe', 2, 1997, '001', 'N'),

    ('2983-3494', 'Cooking for children',
     'Anabelle Sharpe', 1, 2003, '007', 'N'),

    ('82n8-308', 'computers for idiots',
     'Susan O''Neill', 5, 1998, '004', 'N'),

    ('9823-23984', 'My life in picture',
     'Kevin Graham', 8, 2004, '001', 'N'),

    ('9823-2403-0', 'DaVinci Code',
     'Dan Brown', 1, 2003, '008', 'N'),

    ('98234-029384', 'My ranch in Texas',
     'George Bush', 1, 2005, '001', 'Y'),

    ('9823-98345', 'How to cook Italian food',
     'Jamie Oliver', 2, 2005, '007', 'Y'),

    ('9823-98487', 'Optimising your business',
     'Cleo Blair', 1, 2001, '002', 'N'),

    ('988745-234', 'Tara Road',
     'Maeve Binchy', 4, 2002, '008', 'N'),

    ('993-004-00', 'My life in bits',
     'John Smith', 1, 2001, '001', 'N'),

    ('9987-0039882', 'Shooting History',
     'Jon Snow', 1, 2003, '001', 'N');


-- 4. RESERVATIONS
INSERT INTO reservations
    (ISBN, username, reserved_date)
VALUES
    ('98234-029384', 'joecrotty', '2008-10-11'),
    ('9823-98345', 'tommy100', '2008-10-11');


--adding in my pictures for each book--
ALTER TABLE Books
ADD Image VARCHAR(100);

UPDATE Books
SET Image = CASE ISBN
    WHEN '093-403992' THEN 'computing in business.jpg'
    WHEN '23472-8729' THEN 'exploring peru.jpg'
    WHEN '237-34823' THEN 'business strategy.jpg'
    WHEN '23u8-923849' THEN 'guide to nutrition.jpg'
    WHEN '2983-3494' THEN 'cooking for children.jpg'
    WHEN '82n8-308' THEN 'computers for idiots.jpg'
    WHEN '9823-23984' THEN 'my life in picture.jpg'
    WHEN '9823-2403-0' THEN 'davinci code.jpg'
    WHEN '98234-029384' THEN 'my ranch in texas.jpg'
    WHEN '9823-98345' THEN 'how to cook italian food.jpg'
    WHEN '9823-98487' THEN 'optimising your business.jpg'
    WHEN '988745-234' THEN 'tara road.jpg'
    WHEN '993-004-00' THEN 'my life in bits.jpg'
    WHEN '9987-0039882' THEN 'shooting history.jpg'
END
WHERE ISBN IN (
    '093-403992','23472-8729','237-34823',
    '23u8-923849','2983-3494','82n8-308',
    '9823-23984','9823-2403-0','98234-029384',
    '9823-98345','9823-98487','988745-234',
    '993-004-00','9987-0039882'
);

--remove the a 0 from cateogry_id in books, i messed up the data lol
UPDATE Books
SET category_id = CASE ISBN
    WHEN '093-403992' THEN '03'
    WHEN '23472-8729' THEN '05'
    WHEN '237-34823' THEN '02'
    WHEN '23u8-923849' THEN '01'
    WHEN '2983-3494' THEN '07'
    WHEN '82n8-308' THEN '04'
    WHEN '9823-23984' THEN '01'
    WHEN '9823-2403-0' THEN '08'
    WHEN '98234-029384' THEN '01'
    WHEN '9823-98345' THEN '07'
    WHEN '9823-98487' THEN '02'
    WHEN '988745-234' THEN '08'
    WHEN '993-004-00' THEN '01'
    WHEN '9987-0039882' THEN '01'
END
WHERE ISBN IN (
    '093-403992','23472-8729','237-34823',
    '23u8-923849','2983-3494','82n8-308',
    '9823-23984','9823-2403-0','98234-029384',
    '9823-98345','9823-98487','988745-234',
    '993-004-00','9987-0039882'
);
