-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1:3306
-- Время создания: Июн 11 2026 г., 07:20
-- Версия сервера: 8.0.30
-- Версия PHP: 8.1.9

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `foodmarket_db`
--

-- --------------------------------------------------------

--
-- Структура таблицы `categories`
--

CREATE TABLE `categories` (
  `id` int NOT NULL,
  `name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `categories`
--

INSERT INTO `categories` (`id`, `name`, `code`) VALUES
(1, 'Пицца', 'pizza'),
(2, 'Роллы', 'rolls'),
(3, 'Бургеры', 'burgers'),
(4, 'Салаты', 'salads'),
(5, 'Паста', 'pasta'),
(6, 'Десерты', 'desserts'),
(7, 'Напитки', 'drinks');

-- --------------------------------------------------------

--
-- Дублирующая структура для представления `categories_with_count`
-- (См. Ниже фактическое представление)
--
CREATE TABLE `categories_with_count` (
`code` varchar(50)
,`id` int
,`name` varchar(100)
,`products_count` bigint
,`products_list` text
);

-- --------------------------------------------------------

--
-- Структура таблицы `messages`
--

CREATE TABLE `messages` (
  `id` int NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `topic` varchar(50) NOT NULL,
  `message` text NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `messages`
--

INSERT INTO `messages` (`id`, `name`, `email`, `phone`, `topic`, `message`, `created_at`) VALUES
(1, 'Fat Burner Extreme', 'dfdsf@gmail.com', '+79526848578', 'delivery', 'sgSEgA', '2026-06-09 18:34:07'),
(2, 'Футболка Aviced', 'iuhgiuA@USGHSGH.COM', '6579746456', 'other', 'фкпыкпцы', '2026-06-11 07:15:30');

-- --------------------------------------------------------

--
-- Структура таблицы `orders`
--

CREATE TABLE `orders` (
  `id` int NOT NULL,
  `user_id` int DEFAULT NULL,
  `name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `delivery` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payment` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `comment` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `total` int NOT NULL,
  `status` enum('new','processing','shipped','completed','cancelled') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'new',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `name`, `email`, `phone`, `address`, `delivery`, `payment`, `comment`, `total`, `status`, `created_at`) VALUES
(1, NULL, 'МЯК ШМЯК', 'asdf@gmail.com', '+79526848578', 'чсмитьлдлопасваполбю 45654', 'courier', 'card', '', 1330, 'new', '2026-06-07 18:40:30'),
(2, NULL, 'МЯК ШМЯК', 'asdf@gmail.com', '+79526848578', 'смтьбюждшгне56789', 'courier', 'cash', '', 820, 'new', '2026-06-07 18:40:58'),
(3, NULL, 'Алиса', 'kahary22@icloud.com', '+79080500941', 'митьбю.юб 45', 'pickup', 'cash', 'быстраааааа', 520, 'completed', '2026-06-07 18:42:44'),
(4, NULL, 'МЯК ШМЯКк', 'asdf@gmail.com', '+79526848570', 'asdfghjhgfds', 'pickup', 'cash', 'zxbnm,,mhg', 450, 'processing', '2026-06-10 15:24:10'),
(5, NULL, 'МЯК ШМЯК ШМЯК', 'asdf@gmail.com', '+79526848570', '234567еками', 'courier', 'card', 'вапроь', 820, 'new', '2026-06-10 15:28:21'),
(6, NULL, 'МЯК ШМЯКОВНПА', 'asdf@gmail.com', '+79526848570', 'ЫКНОЛДЖ345', 'courier', 'card', '', 3620, 'new', '2026-06-10 19:48:17'),
(7, NULL, 'МЯК ШМЯК ШМЯК', 'asdf@gmail.com', '+79526848570', 'ывапрол', 'courier', 'cash', 'всапролю', 1100, 'new', '2026-06-10 20:10:05');

-- --------------------------------------------------------

--
-- Структура таблицы `order_items`
--

CREATE TABLE `order_items` (
  `id` int NOT NULL,
  `order_id` int NOT NULL,
  `product_id` int NOT NULL,
  `product_name` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `quantity` int NOT NULL,
  `price` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `product_name`, `quantity`, `price`) VALUES
(1, 1, 4, NULL, 1, 550),
(2, 1, 12, NULL, 1, 480),
(3, 2, 2, NULL, 1, 520),
(4, 3, 2, NULL, 1, 520),
(5, 4, 1, NULL, 1, 450),
(6, 5, 2, NULL, 1, 520),
(7, 6, 1, NULL, 2, 450),
(8, 6, 2, NULL, 3, 520),
(9, 6, 3, NULL, 2, 580),
(10, 7, 7, NULL, 1, 320),
(11, 7, 11, NULL, 1, 480);

-- --------------------------------------------------------

--
-- Структура таблицы `products`
--

CREATE TABLE `products` (
  `id` int NOT NULL,
  `category_id` int NOT NULL,
  `name` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` int NOT NULL,
  `old_price` int DEFAULT NULL,
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `images` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `specs` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `stock` int DEFAULT '999',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `products`
--

INSERT INTO `products` (`id`, `category_id`, `name`, `price`, `old_price`, `image`, `images`, `description`, `specs`, `stock`, `created_at`) VALUES
(1, 1, 'Пицца Маргарита', 450, NULL, 'images/pizzamargherita.jpg', NULL, 'Классическая итальянская пицца с томатным соусом, моцареллой и базиликом.', NULL, 999, '2026-06-05 18:10:30'),
(2, 1, 'Пицца Пепперони', 520, 650, 'images/ppizzapepperoni.jpg', NULL, 'Пицца с пикантной пепперони, моцареллой и томатным соусом.', NULL, 999, '2026-06-05 18:10:30'),
(3, 2, 'Роллы Филадельфия', 580, NULL, 'images/roll-philadelphia.jpg', NULL, 'Нежные роллы с лососем, сливочным сыром, огурцом и авокадо.', NULL, 999, '2026-06-05 18:10:30'),
(4, 2, 'Роллы Калифорния', 550, 690, 'images/roll-california.jpg', NULL, 'Популярные роллы с крабом, авокадо, огурцом и икрой тобико.', NULL, 999, '2026-06-05 18:10:30'),
(5, 3, 'Гамбургер ', 350, NULL, 'images/burger-hamburger.jpg', NULL, 'Сочная говяжья котлета, свежие овощи, сыр чеддер и секретный соус.', NULL, 999, '2026-06-05 18:10:30'),
(6, 4, 'Цезарь с курицей', 380, 450, 'images/caesar-salad.jpg', NULL, 'Свежий салат романо, куриное филе, пармезан, соус Цезарь и гренки.', NULL, 999, '2026-06-05 18:10:30'),
(7, 6, 'Тирамису', 320, NULL, 'images/tiramisu.jpg', NULL, 'Классический итальянский десерт с кофе и сыром маскарпоне.', NULL, 999, '2026-06-05 18:10:30'),
(8, 5, 'Паста Карбонара', 420, NULL, 'images/pastacarbonara.jpg', NULL, 'Спагетти с беконом, сливочным соусом, яйцом и пармезаном.', NULL, 999, '2026-06-05 18:15:50'),
(9, 5, 'Паста Болоньезе', 450, 520, 'images/pastabolognese.jpg', NULL, 'Спагетти с мясным соусом болоньезе и пармезаном.', NULL, 999, '2026-06-05 18:15:50'),
(10, 4, 'Греческий салат', 320, 380, 'images/greeksalad.jpg', NULL, 'Салат с фетой, маслинами, свежими овощами и оливковым маслом.', NULL, 999, '2026-06-05 18:15:50'),
(11, 3, 'Бургер Двойной', 480, 580, 'images/hburger-double.jpg', NULL, 'Две сочные котлеты, двойной сыр, бекон и специальный соус.', NULL, 999, '2026-06-05 18:15:50'),
(12, 7, 'Лимонад', 180, NULL, 'images/lemonadi.jpg', NULL, 'Освежающий лимонад с лимоном и мятой', NULL, 100, '2026-06-10 17:51:01');

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `login` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('user','admin') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'user',
  `remember_token` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `login`, `password`, `role`, `remember_token`, `created_at`) VALUES
(2, 'Тестовый Пользователь', 'test@foodmarket.ru', '+7 (999) 123-45-67', 'testuser', '123456', 'user', NULL, '2026-06-02 18:52:09'),
(5, 'МЯК ШМЯК ШМЯК', 'asdf@gmail.com', '+79526848578', 'МЯК ШМЯК.ШМЯК', '$2y$10$rK42LPT0EhViLESiFsOXreC43/a1dqaeEnKc3OAp9ih5SKeMYuADi', 'user', NULL, '2026-06-02 18:55:34'),
(9, 'Администратор', 'admin@foodmarket.ru', NULL, 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', NULL, '2026-06-10 16:49:40'),
(11, 'Администратор', 'admin2@foodmarket.ru', NULL, 'admin2', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', NULL, '2026-06-11 07:00:11');

-- --------------------------------------------------------

--
-- Структура для представления `categories_with_count`
--
DROP TABLE IF EXISTS `categories_with_count`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`%` SQL SECURITY DEFINER VIEW `categories_with_count`  AS SELECT `c`.`id` AS `id`, `c`.`name` AS `name`, `c`.`code` AS `code`, count(`p`.`id`) AS `products_count`, group_concat(`p`.`name` separator ', ') AS `products_list` FROM (`categories` `c` left join `products` `p` on((`p`.`category_id` = `c`.`id`))) GROUP BY `c`.`id` ORDER BY `c`.`id` ASC  ;

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT для таблицы `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT для таблицы `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT для таблицы `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT для таблицы `products`
--
ALTER TABLE `products`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
