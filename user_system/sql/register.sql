CREATE DATABASE `school_users`;
USE `school_users`;

CREATE TABLE `register` (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE, -- no two users can have the same email
    password VARCHAR(255) NOT NULL,
    gender VARCHAR(20) NOT NULL,
    hobbies TEXT,
    employment VARCHAR(50),
    income DECIMAL(12, 2),
    profile_picture VARCHAR(255), -- uploaded picture's filename
    age SMALLINT UNSIGNED NOT NULL,
    bio TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;
