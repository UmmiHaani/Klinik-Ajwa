-- Klinik Ajwa — import this in MySQL/MariaDB before running the PHP app.
-- Created for lab deployment; adjust credentials in header.php if needed.

CREATE DATABASE IF NOT EXISTS klinik_ajwa CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE klinik_ajwa;

CREATE TABLE IF NOT EXISTS Doktor (
    ID INT UNSIGNED NOT NULL AUTO_INCREMENT,
    FirstName VARCHAR(150) NOT NULL,
    LastName VARCHAR(60) NOT NULL,
    Specialization VARCHAR(12) NOT NULL,
    Password VARCHAR(60) NOT NULL,
    PRIMARY KEY (ID)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS pesakit (
    ID_P INT UNSIGNED NOT NULL AUTO_INCREMENT,
    FirstName_P VARCHAR(150) NOT NULL,
    LastName_P VARCHAR(60) NOT NULL,
    InsuranceNumber VARCHAR(12) NOT NULL,
    Diagnose TEXT,
    PRIMARY KEY (ID_P)
) ENGINE=InnoDB;
