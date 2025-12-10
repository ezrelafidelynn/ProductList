-- Database: buku_db
-- Create database
CREATE DATABASE IF NOT EXISTS buku_db;
USE buku_db;

-- Drop table if exists
DROP TABLE IF EXISTS `buku`;

-- Create table
CREATE TABLE `buku` (
  `isbn` VARCHAR(255) NOT NULL,
  `judul` VARCHAR(255) NOT NULL,
  `pengarang` VARCHAR(255) NOT NULL,
  `tahun` INT(11) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`isbn`)
) ENGINE=INNODB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert sample data (10 books for testing)
INSERT INTO `buku`(`isbn`,`judul`,`pengarang`,`tahun`) VALUES 
('0-699-11236-4','Instructors Guide for Applied Data Structures Using Pascal','Guy J Hata, dkk',2021),
('0-07-066781-0','Digital Control A State-space Approach','Richard J.Vaccaro',2020),
('0-07-072832-1','Abstraction for Programmers','J.A Zimmer',2010),
('0-07-120489-X','Database System Concepts 4 Th Edition','Silberschtz',2021),
('0-07-226282-6','Computer Security','Ben Rothke,Cissp',2019),
('978-602-00-0088-6','5 Sistem Populer dengan Java','Yuniar Supardi',2012),
('978-602-00-0384-9','Pemrograman web aplikasi dengan java','Luwis',2015),
('978-602-8758-23-9','Android pemrograman aplikasi mobile smartphone dan tablet pc','Nazruddin Safaat h',2019),
('978-602-8758-76-5','Mudah belajar JAVA','Budi Raharjo',2012),
('978-979-29-0642-4','Membuat Aplikasi Database Dengan Java dan MySQL','Wahana Komputer',2020);
