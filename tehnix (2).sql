-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1:3306
-- Время создания: Июн 22 2026 г., 01:02
-- Версия сервера: 8.0.30
-- Версия PHP: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `tehnix`
--

-- --------------------------------------------------------

--
-- Структура таблицы `messages`
--

CREATE TABLE `messages` (
  `id` int NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `messages`
--

INSERT INTO `messages` (`id`, `name`, `email`, `message`, `created_at`) VALUES
(1, 'Иван', 'ivan@mail.ru', 'Будут ли в продаже пылесосы?', '2026-05-13 20:36:17'),
(2, 'Виктория', 'vika@mail.ru', 'Отличный магазин', '2026-05-13 20:36:42'),
(3, 'Лика', 'lika@mail.ru', 'Класс', '2026-05-13 20:39:31');

-- --------------------------------------------------------

--
-- Структура таблицы `orders`
--

CREATE TABLE `orders` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `products` text CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `products`, `created_at`) VALUES
(10, 1, '[{\"id\":2,\"title\":\"JBL Charge 5\",\"price\":14990}]', '2026-05-12 22:35:18'),
(11, 1, '[{\"id\":7,\"title\":\"LG OLED 55\\\"\",\"price\":64990}]', '2026-05-12 22:37:13'),
(12, 1, '[{\"id\":3,\"title\":\"DeLonghi EC685\",\"price\":22990},{\"id\":1,\"title\":\"Bosch Serie 2\",\"price\":55990},{\"id\":1,\"title\":\"Bosch Serie 2\",\"price\":55990}]', '2026-05-12 22:41:37'),
(13, 3, '[{\"id\":5,\"title\":\"Dyson V8\",\"price\":39990},{\"id\":6,\"title\":\"LG F2J3NS0W\",\"price\":42990}]', '2026-05-12 22:42:08'),
(14, 1, '[{\"id\":\"3\",\"title\":\"DeLonghi EC685\",\"price\":\"22990.00\"}]', '2026-05-12 22:53:13'),
(15, 1, '[{\"id\":10,\"title\":\"kfkfkf\",\"price\":\"987654.00\"}]', '2026-05-12 23:06:23'),
(16, 1, '[{\"id\":2,\"title\":\"JBL Charge 5\",\"price\":\"14990.00\"}]', '2026-05-12 23:10:18'),
(17, 1, '[{\"id\":4,\"title\":\"ASUS VivoBook 15\",\"price\":\"74990.00\"},{\"id\":3,\"title\":\"DeLonghi EC685\",\"price\":\"22990.00\"}]', '2026-05-13 14:07:08'),
(18, 1, '[{\"id\":2,\"title\":\"JBL Charge 5\",\"price\":\"14990.00\"},{\"id\":3,\"title\":\"DeLonghi EC685\",\"price\":\"22990.00\"}]', '2026-05-13 14:48:32'),
(19, 1, '[{\"id\":4,\"title\":\"ASUS VivoBook 15\",\"price\":\"74990.00\"}]', '2026-05-13 14:48:55'),
(20, 4, '[{\"id\":1,\"title\":\"Bosch Serie 2\",\"price\":\"55999.00\"}]', '2026-05-13 17:37:11'),
(21, 1, '[{\"id\":6,\"title\":\"LG F2J3NS0W\",\"price\":\"42990.00\"},{\"id\":4,\"title\":\"ASUS VivoBook 15\",\"price\":\"74990.00\"}]', '2026-05-23 20:12:19'),
(22, 1, '[{\"id\":5,\"title\":\"Dyson V8\",\"price\":\"39990.00\"}]', '2026-05-23 22:12:13'),
(23, 4, '[{\"id\":8,\"title\":\"iPhone 15\",\"price\":\"51990.00\"}]', '2026-05-29 20:57:18'),
(24, 1, '[{\"id\":2,\"title\":\"JBL Charge 5\",\"price\":\"14990.00\"},{\"id\":1,\"title\":\"Bosch Serie 2\",\"price\":\"55999.00\"}]', '2026-06-09 20:12:24'),
(25, 1, '[{\"id\":3,\"title\":\"DeLonghi EC685\",\"price\":\"22990.00\"}]', '2026-06-09 20:38:24');

-- --------------------------------------------------------

--
-- Структура таблицы `products`
--

CREATE TABLE `products` (
  `id` int NOT NULL,
  `title` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `category` varchar(50) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `specs` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `products`
--

INSERT INTO `products` (`id`, `title`, `price`, `category`, `image`, `specs`) VALUES
(1, 'Bosch Serie 3', '55999.00', 'fridge', 'img/holod-categoriessection-one.png', '{\"Объём\":\"297 л\",\"Класс\":\"A+\",\"Уровень шума\":\"39 дБ\",\"Гарантия\":\"2 года\"}'),
(2, 'JBL Charge 5', '14990.00', 'speaker', 'img/kolonka-categoriessection-one.png', '{\"Мощность\":\"40 Вт\",\"Bluetooth\":\"5.1\",\"Время работы\":\"20 ч\",\"Влагозащита\":\"IP67\"}'),
(3, 'DeLonghi EC685', '22990.00', 'coffee', 'img/kofemashina-categoriessection-one.png', '{\"Мощность\":\"1350 Вт\",\"Объём\":\"1.1 л\",\"Капучинатор\":\"Да\",\"Гарантия\":\"1 год\"}'),
(4, 'ASUS VivoBook 15', '74990.00', 'laptop', 'img/laptop-categoriessection-one.png', '{\"Экран\":\"15.6\"\",\"Память\":\"8 ГБ\",\"Процессор\":\"Intel i5\",\"SSD\":\"512 ГБ\"}'),
(5, 'Dyson V8', '39990.00', 'vacuum', 'img/vacuum-one-card.png', '{\"Мощность\":\"425 Вт\",\"Время работы\":\"40 мин\",\"Пылесборник\":\"0.54 л\",\"Вес\":\"2.6 кг\"}'),
(6, 'LG F2J3NS0W', '42990.00', 'washer', 'img/wash-categoriessection-one.png', '{\"Объём\":\"7 кг\",\"Класс\":\"A+++\",\"Скорость\":\"1200 об/мин\",\"Гарантия\":\"2 года\"}'),
(7, 'LG OLED 55\"', '64990.00', 'tv', 'images/tv-two-card-catalog.png', '{\"Диагональ\":\"55\"\",\"Разрешение\":\"4K\",\"HDR\":\"Да\",\"Гарантия\":\"2 года\"}'),
(8, 'iPhone 15', '51990.00', 'phone', 'img/iphone15-card.png', '{\"Экран\":\"6.67\"\",\"Память\":\"256 ГБ\",\"Камера\":\"108 Мп\",\"Батарея\":\"5000 мАч\"}');

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('user','admin') NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`) VALUES
(1, 'nastya', '$2y$10$9N7nDu/gEJ2Ya0.Ue4rFu.hPUesJTUdNNalQ8e3wBmaJtTyOLfU7W', 'user'),
(3, 'admin', '$2y$10$xzcZttIjXMWlawex9TMxYec9f285wb/VoDkE2S8XUwr5FF0gvctGC', 'admin'),
(4, 'in', '$2y$10$OIdSe9HVcMfIUUCLx9Sxe.TMvZCTC57Oagqnu0AZmXLvBQCvS9pLe', 'user');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Индексы таблицы `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблицы `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT для таблицы `products`
--
ALTER TABLE `products`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
