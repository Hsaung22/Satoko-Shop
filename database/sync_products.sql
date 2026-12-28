
USE `ecommerce`;


ALTER TABLE `products` ADD COLUMN IF NOT EXISTS `badge` varchar(50) DEFAULT '';

TRUNCATE TABLE `products`;

INSERT INTO `products` (`title`, `price`, `image`, `category`, `stock`, `badge`) VALUES
('Miku Hatsune - Birthday Figure', 185000, 'Hatsune miku birthday figure.jpg', 'Scale Figure • 1/7', 5, 'New'),
('Gojo Satoru - Domain Expansion', 320000, 'gojo.jpg', 'Statue • Premium', 5, ''),
('Zero Two - Darling in the Franxx', 450000, 'zero two.jpg', 'Prize Figure', 5, 'Limited'),
('Tanjiro Kamado', 145000, 'tanjiro.jpg', 'Scale Figure • 1/8', 5, ''),
('Asuka Langley', 48000, 'asuka.jpg', 'Prize Figure', 5, ''),
('Rem - Re:Zero Birthday Ver.', 210000, 'rem.jpg', 'Scale Figure • 1/7', 5, 'New'),
('Sasuke Uchiha Figure', 275000, 'sasuke.jpg', 'Statue', 5, ''),
('Kara no shoujo figure', 78000, 'kara no.jpg', 'Statue', 5, ''),
('Mikasa Figure', 410000, 'mikasa.jpg', 'Limited Edition', 5, 'Limited'),
('Luffy Gear 5 Action Figure', 480000, 'luffy.jpg', 'Statue', 5, 'Limited'),
('Kaneki Ken', 510000, 'kaneki.jpg', 'Scale Figure • 1/7', 5, ''),
('Waguri Figure', 299000, 'waguri.jpg', 'Statue • Premium', 5, ''),
('Ruby Hoshino', 187000, 'ruby.jpg', 'Statue', 5, 'New'),
('Attact On Titan Figure', 1115000, 'titan.jpg', 'Statue • Premium', 5, 'Limited'),
('Reze Figure', 705000, 'reze_boom.jpg', 'Statue', 5, ''),
('Towa Figure', 523000, 'towa.jpg', 'Prize Figure', 5, ''),
('Gojo x Geto Chibi', 270000, 'gojogeto.jpg', 'Nendoroid', 5, 'New'),
('Sawako nenoroid', 62500, 'sawako.jpg', 'Nendoroid', 5, ''),
('Misa amane Nendoroid', 85000, 'misamisa.jpg', 'Nendoroid', 5, ''),
('Giyu Tomioka', 72000, 'Giyu_tomioka.jpg', 'Nendoroid', 5, ''),
('Toji Nendoroid', 94000, 'toji_chibi.jpg', 'Nendoroid', 5, 'Limited'),
('Geno- One Punch Man', 84000, 'Geno_One Punch Man.jpg', 'Nendoroid', 5, 'New'),
('Nanami & Tomoe Couple Set', 298000, 'nanami&tomoe.jpg', 'Nendoroid', 5, ''),
('Mao Mao', 41000, 'maomao.jpg', 'Nendoroid', 5, ''),
('Mash Burnedead Mashle', 50000, 'mash.jpg', 'Nendoroid', 5, ''),
('L Lawliet', 69000, 'deathnoteL.jpg', 'Nendoroid', 5, 'Limited'),
('Hatsune Miku: Senbonzakura Ver.', 93000, 'miku.jpg', 'Nendoroid', 5, 'New');
