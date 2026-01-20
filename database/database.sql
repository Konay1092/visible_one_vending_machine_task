CREATE DATABASE vending_machine;
USE vending_machine;

CREATE TABLE users (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(100),
 email VARCHAR(150) UNIQUE,
 password_hash VARCHAR(255),
 role ENUM('ADMIN','USER') DEFAULT 'USER'
);

CREATE TABLE products (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(100),
 price DECIMAL(10,3),
 quantity_available INT
);

CREATE TABLE transactions (
 id INT AUTO_INCREMENT PRIMARY KEY,
 user_id INT,
 product_id INT,
 quantity INT,
 total_price DECIMAL(10,3),
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
INSERT INTO users VALUES
(NULL,'Admin','admin@gmail.com','$2y$12$Nlp4RFG9KWAkETTPhPthdufwYcQu5QiA.uCvAh.Gi/hnMkSt6rrl.', 'ADMIN'),
(NULL,'user','user@gmail.com','$2y$12$Nlp4RFG9KWAkETTPhPthdufwYcQu5QiA.uCvAh.Gi/hnMkSt6rrl.', 'USER');

INSERT INTO products VALUES
(NULL,'Coke',3.990,50),
(NULL,'Pepsi',6.885,50),
(NULL,'Water',0.500,100);