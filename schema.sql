-- Run this in phpMyAdmin (http://localhost/phpmyadmin) before testing
CREATE DATABASE IF NOT EXISTS hospital_db;
USE hospital_db;

CREATE TABLE IF NOT EXISTS patients (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    name     VARCHAR(100) NOT NULL,
    email    VARCHAR(100) NOT NULL UNIQUE,
    phone    VARCHAR(20)  NOT NULL,
    age      INT          NOT NULL,
    gender   VARCHAR(10)  NOT NULL,
    password VARCHAR(100) NOT NULL,
    photo    VARCHAR(255) NOT NULL
);
