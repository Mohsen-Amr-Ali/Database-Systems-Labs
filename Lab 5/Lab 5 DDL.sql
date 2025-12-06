CREATE DATABASE Lab5;
USE Lab5;

CREATE TABLE BOOK(
    book_id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255),
    price DECIMAL(10,2),
    pub_id INT,
    category_id INT
);

CREATE TABLE CATEGORY(
    category_id INT PRIMARY KEY AUTO_INCREMENT,
	name VARCHAR(255)
);

CREATE TABLE PUBLISHER(
    pub_id INT PRIMARY KEY,
	name VARCHAR(255),
	address VARCHAR(255)
);

CREATE TABLE MEMBER(
    member_id INT PRIMARY KEY,
    name VARCHAR(255),
    address VARCHAR(255),
    join_date DATETIME
);

CREATE TABLE BORROWING_BOOK(
    member_id INT REFERENCES MEMBER(member_id),
    book_id INT REFERENCES BOOK(book_id),
    borrow_date DATETIME,
    due_date DATETIME,
    return_date DATETIME,
    PRIMARY KEY (member_id, book_id, borrow_date)
);

ALTER TABLE BOOK
    ADD CONSTRAINT fk_publisher FOREIGN KEY (pub_id) REFERENCES PUBLISHER(pub_id),
    ADD CONSTRAINT fk_category FOREIGN KEY (category_id) REFERENCES CATEGORY(category_id);





  
