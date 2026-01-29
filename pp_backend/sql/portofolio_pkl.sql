-- Create database and about table for portfolio
CREATE DATABASE IF NOT EXISTS `portofolio_pkl` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `portofolio_pkl`;

CREATE TABLE IF NOT EXISTS `about` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `pekerjaan` VARCHAR(191) NOT NULL,
  `tanggal_lahir` DATE DEFAULT NULL,
  `instagram` VARCHAR(100) DEFAULT NULL,
  `telepon` VARCHAR(50) DEFAULT NULL,
  `umur` INT DEFAULT NULL,
  `kota` VARCHAR(100) DEFAULT NULL,
  `email` VARCHAR(150) DEFAULT NULL,
  `perkenalan` TEXT DEFAULT NULL,
  `gambar` VARCHAR(255) DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert sample row (id = 1)
INSERT INTO `about` (pekerjaan, tanggal_lahir, instagram, telepon, umur, kota, email, perkenalan, gambar)
VALUES ('Web Developer', '2008-05-22', '@ziidan_co', '+628812667695', 17, 'Bantul, Yogyakarta', 'ziidann011@gmail.com', 'Perkenalkan nama saya Azzidan... (contoh perkenalan)', 'default-profile.jpg');

-- Users table for admin logins (updated schema)
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `name` VARCHAR(100) DEFAULT NULL,
  `email` VARCHAR(100) DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Riwayat (resume) table
CREATE TABLE IF NOT EXISTS `resume` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `tahun` VARCHAR(50) NOT NULL,
  `pekerjaan` VARCHAR(255) NOT NULL,
  `deskripsi` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Keahlian (skills) table
CREATE TABLE IF NOT EXISTS `keahlian` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `skill` VARCHAR(100) COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `persen` INT NOT NULL,
  `deskripsi` TEXT COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
-- Ensure columns exist and have expected types for older installs
ALTER TABLE `keahlian` MODIFY COLUMN `skill` VARCHAR(100) COLLATE utf8mb4_0900_ai_ci DEFAULT NULL;
ALTER TABLE `keahlian` MODIFY COLUMN `persen` INT DEFAULT NULL;

-- Blog table
CREATE TABLE IF NOT EXISTS `blog` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `tanggal` DATE NOT NULL,
  `penulis` VARCHAR(100) COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `judul` VARCHAR(255) COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `deskripsi` TEXT COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `gambar` VARCHAR(255) DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
-- Migration helpers: ensure expected columns/types
ALTER TABLE `blog` MODIFY COLUMN `tanggal` DATE NOT NULL;
ALTER TABLE `blog` MODIFY COLUMN `penulis` VARCHAR(100) COLLATE utf8mb4_0900_ai_ci DEFAULT NULL;
ALTER TABLE `blog` MODIFY COLUMN `judul` VARCHAR(255) COLLATE utf8mb4_0900_ai_ci DEFAULT NULL;

-- Kontak (contact messages from frontend)
CREATE TABLE IF NOT EXISTS `kontak` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nama` VARCHAR(100) COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `email` VARCHAR(100) COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `judul` VARCHAR(255) COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `pesan` TEXT COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `is_read` TINYINT(1) DEFAULT 0,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
ALTER TABLE `kontak` ADD COLUMN IF NOT EXISTS `is_read` TINYINT(1) DEFAULT 0;

-- Proyek (projects managed by admin)
CREATE TABLE IF NOT EXISTS `proyek` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `judul` VARCHAR(255) COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `pekerjaan` VARCHAR(100) COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `deskripsi` TEXT COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `gambar` VARCHAR(255) COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;