-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1
-- Время создания: Дек 19 2026 г., 10:42
-- Версия сервера: 10.11.20-MariaDB
-- Версия PHP: 8.2.37

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `finuz_db`
--

-- --------------------------------------------------------

--
-- Структура таблицы `yangiliklar`
--

CREATE TABLE `yangiliklar` (
  `id` int(11) NOT NULL,
  `sarlavha` varchar(255) NOT NULL,
  `toifa` varchar(100) NOT NULL,
  `matn` text NOT NULL,
  `sana` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `yangiliklar`
--

INSERT INTO `yangiliklar` (`id`, `sarlavha`, `toifa`, `matn`, `sana`) VALUES
(1, 'O‘zbekiston YAIM o‘sishi 6.2 foizni tashkil etdi', 'Iqtisodiyot', 'Joriy yilda sanoat, xizmatlar va eksport hajmi hisobiga yalpi ichki mahsulot barqaror o‘sishda davom etmoqda.', '2026-12-15'),
(2, 'Kichik biznes uchun imtiyozli kreditlar ajratildi', 'Biznes', 'Tadbirkorlik subyektlarini qo‘llab-quvvatlash maqsadida yillik 14 foizli yangi kredit liniyasi ochildi.', '2026-12-16'),
(3, 'Markaziy bank asosiy stavkani 13.5% darajasida saqlab qoldi', 'Moliya', 'Inflyatsiya darajasini jilovlash va milliy valyuta barqarorligini ta‘minlash maqsadida asosiy stavka o‘zgarishsiz qoldirildi.', '2026-12-17'),
(4, 'IT-park rezidentlari eksporti 500 mln dollardan oshdi.', 'Biznes', 'Raqamli xizmatlar va dasturiy mahsulotlar eksporti o‘tgan yilga nisbatan 1.5 barobarga ko‘paydi.', '2026-12-18');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `yangiliklar`
--
ALTER TABLE `yangiliklar`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `yangiliklar`
--
ALTER TABLE `yangiliklar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
