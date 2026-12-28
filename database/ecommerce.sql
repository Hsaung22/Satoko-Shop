-- Satoko Shop Database
-- Anime Figures E-commerce

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

CREATE DATABASE IF NOT EXISTS `ecommerce` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `ecommerce`;

-- Products table
CREATE TABLE `products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) DEFAULT NULL,
  `price` int(11) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL,
  `stock` int(11) DEFAULT 0,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Sample anime figures
INSERT INTO `products` (`title`, `price`, `image`, `category`, `stock`) VALUES
('Miku Hatsune - Starry Night', 185000, 'product1.jpg', 'Scale Figure', 5),
('Gojo Satoru - Domain Expansion', 320000, 'product2.jpg', 'Statue', 3),
('Zero Two - Darling in the Franxx', 95000, 'product3.jpg', 'Nendoroid', 8),
('Tanjiro Kamado - Water Breathing', 145000, 'product4.jpg', 'Scale Figure', 6),
('Asuka Langley - Eva Suit', 48000, 'product5.jpg', 'Prize Figure', 12),
('Rem - Re:Zero Birthday Ver.', 210000, 'product6.jpg', 'Scale Figure', 4),
('Levi Ackerman - Scout Regiment', 275000, 'product7.jpg', 'Statue', 2),
('Nezuko Kamado', 78000, 'product8.jpg', 'Nendoroid', 10),
('Saber - Fate/stay night', 410000, 'product9.jpg', 'Limited Edition', 1);

-- Users table
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

COMMIT;
