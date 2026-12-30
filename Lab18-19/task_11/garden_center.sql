-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1
-- Час створення: Гру 30 2026 р., 20:11
-- Версія сервера: 10.11.19-MariaDB
-- Версія PHP: 8.3.37

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База даних: `garden_center`
--

-- --------------------------------------------------------

--
-- Структура таблиці `categories`
--

CREATE TABLE `categories` (
  `catid` int(11) NOT NULL,
  `catname` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп даних таблиці `categories`
--

INSERT INTO `categories` (`catid`, `catname`) VALUES
(1, 'Обробка ґрунту'),
(2, 'Обрізка та догляд'),
(3, 'Системи поливу'),
(4, 'Садова техніка'),
(5, 'Догляд і захист'),
(6, 'Тачки та прибирання');

-- --------------------------------------------------------

--
-- Структура таблиці `goods`
--

CREATE TABLE `goods` (
  `goodsid` int(11) NOT NULL,
  `namemodel` varchar(150) NOT NULL,
  `catid` int(11) NOT NULL,
  `brand` varchar(100) NOT NULL,
  `amount` int(11) NOT NULL,
  `Image` varchar(225) NOT NULL,
  `price` float NOT NULL,
  `description` text NOT NULL,
  `old_price` int(11) NOT NULL DEFAULT 0,
  `is_new` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп даних таблиці `goods`
--

INSERT INTO `goods` (`goodsid`, `namemodel`, `catid`, `brand`, `amount`, `Image`, `price`, `description`, `old_price`, `is_new`) VALUES
(1, 'Лопата штикова Fiskars Solid', 1, 'Fiskars', 12, 'image/1.jpg', 1070, 'Ефективна та зручна базова лопата високої якості для щоденних робіт із ґрунтом.', 0, 1),
(2, 'Ручна сапка для видалення бур\'янів WeedKnife', 1, 'WeedKnife', 18, 'image/2.jpg', 429, 'Компактна ручна сапка для прополювання городу й клумб - швидко видаляє бур\'яни та розпушує ґрунт.', 490, 0),
(3, 'Граблі Gardena Combisystem 30 см із держаком', 1, 'Gardena', 10, 'image/3.jpg', 1490, 'Практичні граблі шириною 30 см (12 зубців) із дерев\'яним держаком для розпушування та вирівнювання грядок.', 0, 0),
(4, 'Секатор Gruntek Silber-Schnitt', 2, 'Gruntek', 15, 'image/4.jpg', 897, 'Секатор для акуратного обрізання зелених гілок, кущів, лози та квітів із діаметром різу до 25 мм.', 1050, 0),
(5, 'Гілкоріз штанговий Gartner телескопічний', 2, 'Gartner', 7, 'image/5.jpg', 1288, 'Зручний телескопічний гілкоріз для легкої обрізки високих гілок на кущах і плодових деревах.', 0, 1),
(6, 'Пила садова дугова Gruntek Orca 450 мм', 2, 'Gruntek', 14, 'image/6.jpg', 284, 'Обрізна дугова пилка довжиною 450 мм для швидкого спилювання гілок та невеликих дерев.', 0, 0),
(7, 'Шланг для поливу 20 м GRAND', 3, 'GRAND', 16, 'image/7.jpg', 799, 'Міцний армований садовий шланг 3/4 дюйма довжиною 20 м, стійкий до заломів, тріщин і тиску води.', 920, 1),
(8, 'Пістолет-розпилювач Grad 7-режимний', 3, 'Grad', 25, 'image/8.jpg', 105, 'Насадка на поливальний шланг із 7 режимами подачі води та підключенням через швидкознімний конектор.', 0, 0),
(9, 'Лійка садова Plastkon Spring 10.5 л', 3, 'Plastkon', 20, 'image/9.jpg', 395, 'Легка та містка садова лійка об\'ємом 10.5 л для зручного поливу грядок, клумб і розсади.', 0, 0),
(10, 'Газонокосарка електрична Bosch EasyRotak 32-205', 4, 'Bosch', 4, 'image/10.jpg', 4938, 'Компактна електрична газонокосарка для домашнього використання та легкого догляду за газоном.', 5490, 0),
(11, 'Акумуляторний кущоріз-тример Garden 21В', 4, 'Garden', 6, 'image/11.jpg', 1499, 'Мобільний акумуляторний кущоріз 21В для зручного підрівнювання кущів, живоплоту та країв газону.', 0, 1),
(12, 'Електричний культиватор Daewoo DAT 1800E', 4, 'Daewoo', 3, 'image/12.jpg', 7499, 'Компактний та ергономічний електрокультиватор для швидкої обробки землі на невеликих ділянках.', 0, 0),
(13, 'Обприскувач акумуляторний Nowa OP 3812m', 5, 'Nowa', 9, 'image/13.jpg', 1436, 'Переносний акумуляторний обприскувач, що значно спрощує обробку дерев, кущів і рослин.', 1650, 0),
(14, 'Овочева сівалка Tossa TS-Z01-4', 5, 'Tossa', 2, 'image/14.jpg', 16900, 'Чотирирядна сівалка точного висіву для швидкого та рівномірного посіву овочевих культур.', 0, 1),
(15, 'Садові рукавички з пазурами Garden Genie Gloves', 5, 'Garden Genie', 30, 'image/15.jpg', 64, 'Практичні садові рукавички із захисними наконечниками для зручного розпушування ґрунту та посадки рослин.', 0, 0),
(16, 'Садовий візок 4-колісний 55 л Siker TC2145', 6, 'Siker', 5, 'image/16.jpg', 2864, 'Багатофункціональний садовий візок 3-в-1 на 55 л, який поєднує функції тачки, візка та самоскида.', 3200, 0),
(17, 'Граблі для листя Fiskars Solid XL', 6, 'Fiskars', 11, 'image/17.jpg', 2099, 'Широкі віялові граблі на 27 пластикових зубців із легким алюмінієвим держаком для збору опалого листя.', 0, 0),
(18, 'Мітла віялова садова 130х30 см Valsar', 6, 'Valsar', 14, 'image/18.jpg', 421, 'Довговічна садова мітла з ПВХ зі складною ручкою для швидкого прибирання доріжок і подвір\'я.', 0, 0);

-- --------------------------------------------------------

--
-- Структура таблиці `users`
--

CREATE TABLE `users` (
  `userid` int(11) NOT NULL,
  `fullname` varchar(150) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(20) NOT NULL DEFAULT 'client'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп даних таблиці `users`
--

INSERT INTO `users` (`userid`, `fullname`, `email`, `phone`, `password`, `role`) VALUES
(2, 'VLADYSLAV ZIAKUN', 'vlod3333333@gmail.com', '0991234567', '$2y$10$aUthiA1a0WcaP8gtiOiM3ekrBkYIPxhNX12ujWsKBqmwQtkzNvNm6', 'client'),
(4, 'Admin', 'admin@mail.ua', '0991234567', '$2y$10$95LsJZgdJvWddYQgQ7LAdOjgPx787oqhsrmgQMmGnVEeZe98Zs1J6', 'admin'),
(6, 'client1', 'client11@gmail.com', '0993231251', '$2y$10$mjJH7eCtthY7XU3JoI9t4uyY77f.k/0qAKkSGuTY0XHBBoTM1WFNy', 'client');

--
-- Індекси збережених таблиць
--

--
-- Індекси таблиці `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`catid`);

--
-- Індекси таблиці `goods`
--
ALTER TABLE `goods`
  ADD PRIMARY KEY (`goodsid`),
  ADD KEY `catid` (`catid`);

--
-- Індекси таблиці `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`userid`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT для збережених таблиць
--

--
-- AUTO_INCREMENT для таблиці `categories`
--
ALTER TABLE `categories`
  MODIFY `catid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT для таблиці `goods`
--
ALTER TABLE `goods`
  MODIFY `goodsid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT для таблиці `users`
--
ALTER TABLE `users`
  MODIFY `userid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Обмеження зовнішнього ключа збережених таблиць
--

--
-- Обмеження зовнішнього ключа таблиці `goods`
--
ALTER TABLE `goods`
  ADD CONSTRAINT `goods_ibfk_1` FOREIGN KEY (`catid`) REFERENCES `categories` (`catid`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
