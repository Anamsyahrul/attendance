-- Jalankan file ini di MySQL Anda (Laragon: HeidiSQL/phpMyAdmin)
-- Bekerja offline, tidak butuh internet

CREATE DATABASE IF NOT EXISTS `latihan_crud` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `latihan_crud`;

CREATE TABLE IF NOT EXISTS `items` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `description` TEXT NULL,
  `price` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `items` (`name`, `description`, `price`) VALUES
('Pulpen', 'Pulpen tinta hitam', 5000.00),
('Buku Tulis', 'Buku 38 lembar', 8000.00);

