CREATE DATABASE IF NOT EXISTS `finuz_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `finuz_db`;

DROP TABLE IF EXISTS `yangiliklar`;
CREATE TABLE `yangiliklar` (`id` INT AUTO_INCREMENT PRIMARY KEY, `sarlavha` VARCHAR(255) NOT NULL, `toifa` VARCHAR(100) NOT NULL, `matn` TEXT NOT NULL, `sana` DATE NOT NULL) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
INSERT INTO `yangiliklar` (`sarlavha`, `toifa`, `matn`, `sana`) VALUES
('O‘zbekiston YAIM o‘sishi 6.2 foizni tashkil etdi', 'Iqtisodiyot', 'Joriy yilda sanoat, xizmatlar va eksport hajmi hisobiga yalpi ichki mahsulot barqaror o‘sishda davom etmoqda.', '2026-12-15'),
('Kichik biznes uchun imtiyozli kreditlar ajratildi', 'Biznes', 'Tadbirkorlik subyektlarini qo‘llab-quvvatlash maqsadida yillik 14 foizli yangi kredit liniyasi ochildi.', '2026-12-16'),
('Markaziy bank asosiy stavkani 13.5% darajasida saqlab qoldi', 'Moliya', 'Inflyatsiya darajasini jilovlash va milliy valyuta barqarorligini ta‘minlash maqsadida asosiy stavka o‘zgarishsiz qoldirildi.', '2026-12-17'),
('IT-park rezidentlari eksporti 500 mln dollardan oshdi', 'Biznes', 'Raqamli xizmatlar va dasturiy mahsulotlar eksporti o‘tgan yilga nisbatan 1.5 barobarga ko‘paydi.', '2026-12-18'),
('Soliq tizimida tadbirkorlar uchun yangi yengilliklar joriy etildi', 'Iqtisodiyot', 'Kichik va o‘rta biznes subyektlari uchun QQS qaytarish muddati qisqartirildi.', '2026-12-19'),
('Tijorat banklarida omonat stavkalari yangilandi', 'Moliya', 'Milliy valyutadagi muddatli omonatlar bo‘yicha yillik daromadlilik ko‘rsatkichlari qayta ko‘rib chiqildi.', '2026-12-20');

DROP TABLE IF EXISTS `loyihalar`;
CREATE TABLE `loyihalar` (`id` INT AUTO_INCREMENT PRIMARY KEY, `nomi` VARCHAR(255) NOT NULL, `soha` VARCHAR(100) NOT NULL, `sarmoya` VARCHAR(100) NOT NULL, `foyda` VARCHAR(100) NOT NULL, `tavsif` TEXT NOT NULL) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
INSERT INTO `loyihalar` (`nomi`, `soha`, `sarmoya`, `foyda`, `tavsif`) VALUES
('Issiqxona xo‘jaligi tashkil etish', 'Qishloq xo‘jaligi', '35 mln so‘m', '6–8 mln so‘m/oy', 'Yil davomida sabzavot va ko‘katlar yetishtirish loyihasi.'),
('Avtomobillarga tezkor xizmat ko‘rsatish', 'Xizmat ko‘rsatish', '50 mln so‘m', '10–12 mln so‘m/oy', 'Moy almashtirish va kompyuter diagnostikasi shoxobchasi.'),
('Qandolat va non mahsulotlari sexi', 'Ishlab chiqarish', '80 mln so‘m', '15 mln so‘m/oy', 'Mahalliy bozor va do‘konlar uchun kunlik yangi mahsulot yetkazib berish.');

DROP TABLE IF EXISTS `sozlamalar`;
CREATE TABLE `sozlamalar` (`kalit` VARCHAR(50) PRIMARY KEY, `nomi` VARCHAR(150) NOT NULL, `qiymat` VARCHAR(100) NOT NULL, `manba` VARCHAR(150) NOT NULL, `yangilangan` DATE NOT NULL) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
INSERT INTO `sozlamalar` (`kalit`, `nomi`, `qiymat`, `manba`, `yangilangan`) VALUES
('usd', '1 AQSH dollari (USD)', '12850', 'O‘zR Markaziy banki', '2026-12-22'),
('eur', '1 Yevro (EUR)', '13920', 'O‘zR Markaziy banki', '2026-12-22'),
('rub', '1 Rossiya rubli (RUB)', '136', 'O‘zR Markaziy banki', '2026-12-22'),
('yaim', 'YAIM yillik o‘sishi', '+6.2%', 'Statistika agentligi', '2026-12-22'),
('stavka', 'Asosiy stavka', '13.5%', 'O‘zR Markaziy banki', '2026-12-22'),
('eksport', 'Eksport hajmi', '$26.4 mlrd', 'Statistika agentligi', '2026-12-22');
CREATE USER IF NOT EXISTS 'finuz_user'@'localhost' IDENTIFIED BY 'FinUz2026!Secure';
GRANT ALL PRIVILEGES ON `finuz_db`.* TO 'finuz_user'@'localhost';
FLUSH PRIVILEGES;
