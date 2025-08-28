-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1:3307
-- Час створення: Трв 14 2025 р., 02:49
-- Версія сервера: 8.0.30
-- Версія PHP: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База даних: `rehab_store`
--

-- --------------------------------------------------------

--
-- Структура таблиці `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп даних таблиці `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `name`, `email`, `message`, `created_at`) VALUES
(1, 'hggfgg', 'fghl@gmail.com', '111', '2025-05-13 13:20:54');

-- --------------------------------------------------------

--
-- Структура таблиці `orders`
--

CREATE TABLE `orders` (
  `id` int NOT NULL,
  `customer_name` varchar(255) NOT NULL,
  `customer_email` varchar(255) NOT NULL,
  `customer_address` varchar(255) DEFAULT NULL,
  `order_date` datetime DEFAULT CURRENT_TIMESTAMP,
  `total_price` decimal(10,2) DEFAULT NULL,
  `order_status` enum('pending','shipped','completed','cancelled') DEFAULT 'pending',
  `customer_phone` varchar(15) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп даних таблиці `orders`
--

INSERT INTO `orders` (`id`, `customer_name`, `customer_email`, `customer_address`, `order_date`, `total_price`, `order_status`, `customer_phone`) VALUES
(4, 'ffgfg', 'ghgh@gmail.com', 'fgfhfg', '2025-05-13 14:04:54', '15.00', 'pending', '4334'),
(5, 'my name', 'hhh@gmail.com', 'gfgf', '2025-05-13 16:34:20', '18.20', 'pending', '5443');

-- --------------------------------------------------------

--
-- Структура таблиці `order_items`
--

CREATE TABLE `order_items` (
  `order_item_id` int NOT NULL,
  `order_id` int NOT NULL,
  `product_id` int NOT NULL,
  `quantity` int NOT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Структура таблиці `products`
--

CREATE TABLE `products` (
  `id` int NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп даних таблиці `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `price`, `image`) VALUES
(26, 'Набір для зупинки кровотечі', 'Комплект для надання першої допомоги при сильних кровотечах, включає джгут, гемостатичну пов’язку та бинти.', '500.00', 'images/tourniquet_kit.jpg'),
(27, 'Плівка для закриття рани', 'Антисептична плівка для закриття ран та запобігання інфекцій.', '120.00', 'images/wound_dressing.jpg'),
(28, 'Пакет для транспортування поранених', 'Мобільний пакет для перевезення поранених, має водовідштовхувальні властивості.', '350.00', 'images/casualty_bag.jpg'),
(29, 'Набір для ін’єкцій', 'Комплект для проведення ін’єкцій та ін’єкційних маніпуляцій у польових умовах.', '150.00', 'images/injection_kit.jpg'),
(30, 'Антисептик для обробки ран', 'Міцний антисептик для обробки ран і запобігання інфекційним захворюванням.', '80.00', 'images/antiseptic.jpg');

-- --------------------------------------------------------

--
-- Структура таблиці `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('user','admin') DEFAULT 'user',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп даних таблиці `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `role`, `created_at`) VALUES
(1, 'ffdfdf', 'dfdf@gmail.com', '$2y$10$Zp/U4QdalQXARLISH6MkfOdF14HS4puzGJhbCfVh/pbR8eENh1./e', 'user', '2025-05-02 12:16:01'),
(2, 'dffddffd', 'sdfdfd@gmail.com', '$2y$10$TVjSCYCnih5fgV2BiMQ.2elIc6.AYUXrYr7v5AsuO8fRJFUHefVmu', 'user', '2025-05-02 13:47:35'),
(3, 'gfkgfg', 'hggh@gmail.com', '$2y$10$92MHvHyxa1ODhe/vhJNsRepEnPYWUP2Kc7wv6Bc2RaGj0HBl2gnqW', 'user', '2025-05-13 11:04:28'),
(4, 'ffdfdf1122', 'hkfgkgf@gmail.com', '$2y$10$RbOf5CTsClz/.1HgXeMhme2liK3WbGxqZeqYUvwP8Y/vOK9PX4rqm', 'user', '2025-05-13 13:38:32'),
(5, 'ffdfdf111', 'useradmin@gmail.com', '$2y$10$CwBh6xXaMT6N2DQRYAF8CuScaQLzuwLitpuA9G4vujRcKmRb9KpD.', 'admin', '2025-05-13 23:24:11');

--
-- Індекси збережених таблиць
--

--
-- Індекси таблиці `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Індекси таблиці `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Індекси таблиці `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`order_item_id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Індекси таблиці `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Індекси таблиці `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT для збережених таблиць
--

--
-- AUTO_INCREMENT для таблиці `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT для таблиці `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT для таблиці `order_items`
--
ALTER TABLE `order_items`
  MODIFY `order_item_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT для таблиці `products`
--
ALTER TABLE `products`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT для таблиці `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Обмеження зовнішнього ключа збережених таблиць
--

--
-- Обмеження зовнішнього ключа таблиці `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
