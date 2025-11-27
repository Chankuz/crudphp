📌 PHP CRUD Application (MySQL + OOP)

A simple CRUD (Create, Read, Update, Delete) application built using PHP (OOP style) and MySQL.
This project demonstrates basic database operations such as inserting records, displaying users, updating user data, and deleting users — all using object-oriented PHP.

🚀 Features

Add new user

View all users

Update user information

Delete user by ID

OOP-based PHP structure

MySQL database connection using mysqli

Simple UI using Bootstrap

📁 Project Structure
crud_oop/
│── function.php       # Database class (CRUD operations)
│── index.php          # Display user list
│── insert.php         # Insert form
│── update.php         # Update form
│── delete.php         # Delete user
│── formget.php        # (optional form example)
└── tblusers.sql       # Database schema

🗄 Database Setup

Create database:

CREATE DATABASE crud_oop;


Create table:

CREATE TABLE tblusers (
    id INT(11) NOT NULL PRIMARY KEY AUTO_INCREMENT,
    firstname VARCHAR(255) NOT NULL,
    lastname VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phonenumber CHAR(11) NOT NULL,
    address VARCHAR(255) NOT NULL,
    postingdate TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

🔧 Configuration

Edit database config inside function.php:

define("DB_SERVER", "localhost");
define("DB_USER", "root");
define("DB_PASS", "");
define("DB_NAME", "crud_oop");


Make sure your Apache/MySQL server is running (XAMPP, MAMP, WAMP, etc.)
https://localhost/crud_oop
