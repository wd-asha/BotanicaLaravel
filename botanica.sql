-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Хост: mysql-8.4
-- Время создания: Дек 25 2025 г., 19:06
-- Версия сервера: 8.4.6
-- Версия PHP: 8.4.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `botanica`
--

-- --------------------------------------------------------

--
-- Структура таблицы `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `categories`
--

CREATE TABLE `categories` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `categories`
--

INSERT INTO `categories` (`id`, `name`, `image`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'All Categories', 'all.png', '2025-12-08 06:07:19', '2025-12-08 06:07:19', NULL),
(2, 'Vegetables', 'vegetables.jpg', '2025-12-08 06:02:19', '2025-12-08 06:02:19', NULL),
(3, 'Fruits', 'fruits.jpg', '2025-12-08 06:02:19', '2025-12-08 06:02:19', NULL),
(4, 'Bee products', 'honey.jpg', '2025-12-08 06:04:02', '2025-12-08 06:04:02', NULL),
(5, 'Drinks', 'drinks.jpg', '2025-12-08 06:04:02', '2025-12-08 06:04:02', NULL),
(6, 'Meats', 'meet.jpg', '2025-12-08 06:06:03', '2025-12-08 06:06:03', NULL),
(7, 'Coffees', 'coffee.jpg', '2025-12-08 06:06:03', '2025-12-08 06:06:03', NULL),
(9, 'Fishes', 'fish.jpg', '2025-12-10 05:59:30', '2025-12-10 05:59:30', NULL);

-- --------------------------------------------------------

--
-- Структура таблицы `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `favorites`
--

CREATE TABLE `favorites` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `product_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `favorites`
--

INSERT INTO `favorites` (`id`, `user_id`, `product_id`, `created_at`, `updated_at`) VALUES
(20, 2, 13, '2025-12-15 11:54:30', '2025-12-15 11:54:30'),
(21, 2, 28, '2025-12-16 06:27:06', '2025-12-16 06:27:06');

-- --------------------------------------------------------

--
-- Структура таблицы `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_12_08_054822_create_categories_table', 2),
(5, '2025_12_08_105819_create_products_table', 3),
(6, '2025_12_09_103220_create_posts_table', 4),
(7, '2025_12_11_110625_create_favorites_table', 5),
(8, '2025_12_12_043711_add_fields_to_users_table', 6),
(11, '2025_12_12_070212_create_orders_table', 7),
(12, '2025_12_12_070230_create_order_products_table', 7),
(13, '2025_12_15_110635_add_fild_to_orders_table', 8),
(14, '2025_12_15_110836_add_fild_to_order_products_table', 8);

-- --------------------------------------------------------

--
-- Структура таблицы `orders`
--

CREATE TABLE `orders` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '0',
  `total` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `name`, `email`, `status`, `total`, `created_at`, `updated_at`, `deleted_at`) VALUES
(8, 2, 'user', 'user@gmail.com', 0, 108, '2025-12-13 12:57:40', '2025-12-13 12:57:40', NULL),
(9, 2, 'user', 'user@gmail.com', 0, 33, '2025-12-15 05:24:16', '2025-12-16 00:26:30', '2025-12-16 00:26:30'),
(10, 2, 'user', 'user@gmail.com', 0, 29, '2025-12-15 12:42:08', '2025-12-15 23:54:51', '2025-12-15 23:54:51');

-- --------------------------------------------------------

--
-- Структура таблицы `order_products`
--

CREATE TABLE `order_products` (
  `id` bigint UNSIGNED NOT NULL,
  `order_id` bigint UNSIGNED NOT NULL,
  `product_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` int UNSIGNED NOT NULL,
  `quantity` int UNSIGNED NOT NULL,
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `order_products`
--

INSERT INTO `order_products` (`id`, `order_id`, `product_id`, `name`, `price`, `quantity`, `image`, `created_at`, `updated_at`, `deleted_at`) VALUES
(9, 8, 13, 'Avocado Mexico', 20, 2, 'https://botanica/media/images/products/avocado1.jpg', '2025-12-13 12:57:40', '2025-12-13 12:57:40', NULL),
(10, 8, 5, 'Chile Pepper', 18, 2, 'https://botanica/media/images/products/pepper1.jpg', '2025-12-13 12:57:40', '2025-12-13 12:57:40', NULL),
(11, 8, 18, 'Fermented Apple Juice', 16, 2, 'https://botanica/media/images/products/appleJ1.jpg', '2025-12-13 12:57:40', '2025-12-13 12:57:40', NULL),
(12, 9, 28, 'Flower Honey', 18, 1, 'media/images/products/honeyJ1.jpg', '2025-12-15 05:24:16', '2025-12-15 06:14:07', '2025-12-15 06:14:07'),
(13, 9, 4, 'Fresh Blueberry', 15, 1, 'media/images/products/blueberry1.jpg', '2025-12-15 05:24:16', '2025-12-15 06:14:07', '2025-12-15 06:14:07'),
(14, 10, 2, 'Diced Peaches', 11, 1, 'media/images/products/peach1.jpg', '2025-12-15 12:42:08', '2025-12-15 14:29:19', '2025-12-15 14:29:19'),
(15, 10, 28, 'Flower Honey', 18, 1, 'media/images/products/honeyJ1.jpg', '2025-12-15 12:42:08', '2025-12-15 14:29:19', '2025-12-15 14:29:19');

-- --------------------------------------------------------

--
-- Структура таблицы `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `posts`
--

CREATE TABLE `posts` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` tinytext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `content` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `author` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `published` tinyint(1) NOT NULL DEFAULT '0',
  `in_main` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `posts`
--

INSERT INTO `posts` (`id`, `title`, `description`, `content`, `author`, `image`, `published`, `in_main`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Great bulk recipes to help use all your organic vegetables', 'Nulla nec tincidunt neque, quis placerat risus. Cras eu erat sapien. Ut vitae tellus a nisl commodo suscipit id luctus lacus. Suspendisse faucibus mauris non tellus commodo pretium', NULL, 'Admin', 'post01.jpg', 1, 1, '2025-12-09 10:57:58', '2025-12-09 10:57:58', NULL),
(2, 'Orange Fresh Juice Nutrition Facts, Calories and Health Benefits', 'In feugiat dignissim lectus et laoreet. Aliquam cursus sem sit amet maximus faucibus. Quisque commodo euismod molestie. Morbi dictum turpis et arcu malesuada luctus non eu arcu. Donec eros tellus', NULL, 'Admin', 'post02.jpg', 1, 1, '2025-12-09 11:00:08', '2025-12-09 11:00:08', NULL),
(3, '12 Healthy Fruits and Vegetables Must-Haves to Stock Your Fridge', 'Proin ligula lorem, tempus non imperdiet lacinia, congue at risus. Aliquam maximus porttitor nisi, non aliquet justo pretium in. Aliquam nibh augue, suscipit sit amet commodo vitae, cursus pharetra sem', NULL, 'Admin', 'post03.jpg', 1, 1, '2025-12-09 11:02:15', '2025-12-09 11:02:15', NULL),
(4, 'Cras eget pulvinar dui. Nulla quis lectus eu sem auctor condimentum', 'Duis commodo faucibus lectus, et accumsan quam egestas at. Praesent eros mi, condimentum sit amet felis quis, hendrerit ullamcorper turpis vehicula nibh mauris. gravida odio in sem laoreet', NULL, 'Admin', 'post04.jpg', 1, 0, '2025-12-09 18:46:05', '2025-12-09 18:46:05', NULL),
(5, 'Proin ultrices enim neque, et rutrum sem suscipit vel', 'Pellentesque commodo dictum eros, vel tempus risus aliquam vitae. Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia curae. Mauris feugiat varius bibendum', NULL, 'Admin', 'post05.jpg', 1, 0, '2025-12-09 18:47:19', '2025-12-09 18:47:19', NULL),
(6, 'Morbi dictum turpis et arcu malesuada luctus non eu arcu', 'Aenean tincidunt neque lorem. Duis sollicitudin, ante ut facilisis pellentesque, metus nisl vehicula tellus, et faucibus velit felis sed tellus. Nulla enim eros, tempus at neque vel, luctus', NULL, 'Admin', 'post06.jpg', 1, 0, '2025-12-09 18:49:14', '2025-12-09 18:49:14', NULL);

-- --------------------------------------------------------

--
-- Структура таблицы `products`
--

CREATE TABLE `products` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `short_description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `specifics` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `category_id` bigint UNSIGNED NOT NULL,
  `image1` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image2` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image3` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image4` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image5` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `price` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `discount` int NOT NULL DEFAULT '0',
  `sku` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `new` tinyint(1) NOT NULL DEFAULT '0',
  `tags` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `products`
--

INSERT INTO `products` (`id`, `name`, `short_description`, `description`, `specifics`, `category_id`, `image1`, `image2`, `image3`, `image4`, `image5`, `price`, `discount`, `sku`, `new`, `tags`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Kiwi New Zealand', 'Full of flavour but with palate cleansing acidity, our kiwi fruit are rich in fibre and packed with the enzyme actinidin which are brilliant for digestion', '<p>Donec dapibus tellus sem, quis aliquam libero pharetra non. Nam vitae fermentum leo. Pellentesque bibendum dui eu mi tempor sodales. Integer gravida odio in sem laoreet tempus. Nunc vehicula nibh mauris, id bibendum metus facilisis iaculis. Phasellus suscipit dictum lacus eu auctor. Duis commodo faucibus lectus, et accumsan quam egestas at. Praesent eros mi, condimentum sit amet felis quis, hendrerit ullamcorper turpis. Etiam vel cursus elit, ut semper velit. Aenean sagittis leo massa, fermen sollicitudin sem facilisis vel. Suspendisse potenti. Fusce porta tincidunt interdum.</p>\r\n\r\n<p>Praesent nec diam eleifend, vestibulum justo aliquet, aliquam ipsum. Curabitur egestas, augue a pellentesque ornare, tellus velit pulvinar nisl, sit amet placerat enim sem vel elit. Duis a mi metus. Suspendisse vulputate velit tempus efficitur lacus sit amet nunc ultricies ac gravida ante tempor</p>', 'Origin : New zealand\r\n\r\n<p>Packing : 1000g pack</p>\r\n\r\n<p>Storage way : Storing fruits in refrigerator compartment</p>\r\n\r\n<p>Nutritional value : Over 20 vitamins, Fiber, Kali, enzyme Actinidin</p>\r\n\r\n<p>Season : Spring to Late Fall</p>\r\n\r\n<p>Claims : 100% Organic, Guaranteed Fresh</p>\r\n\r\n<p>Certificate : Food safety certificate</p>\r\n\r\n<p>Expiry date : 1 week</p>', 3, 'kiwi1.jpg', 'kiwi2.jpg', 'kiwi3.jpg', 'kiwi4.jpg', 'kiwi5.jpg', '33.00', 12, 'Woo-Vneck-Tee', 0, 'Food Green Organic Fruits', '2025-12-08 11:17:27', '2025-12-08 11:17:27', NULL),
(2, 'Diced Peaches', 'Full of flavour but with palate cleansing acidity, our peach fruit are rich in fibre and packed with the enzyme actinidin which are brilliant for digestion', '<p>Donec dapibus tellus sem, quis aliquam libero pharetra non. Nam vitae fermentum leo. Pellentesque bibendum dui eu mi tempor sodales. Integer gravida odio in sem laoreet tempus. Nunc vehicula nibh mauris, id bibendum metus facilisis iaculis. Phasellus suscipit dictum lacus eu auctor. Duis commodo faucibus lectus, et accumsan quam egestas at. Praesent eros mi, condimentum sit amet felis quis, hendrerit ullamcorper turpis. Etiam vel cursus elit, ut semper velit. Aenean sagittis leo massa, fermen sollicitudin sem facilisis vel. Suspendisse potenti. Fusce porta tincidunt interdum.</p>\r\n\r\n<p>Praesent nec diam eleifend, vestibulum justo aliquet, aliquam ipsum. Curabitur egestas, augue a pellentesque ornare, tellus velit pulvinar nisl, sit amet placerat enim sem vel elit. Duis a mi metus. Suspendisse vulputate velit tempus efficitur lacus sit amet nunc ultricies ac gravida ante tempor</p>', 'Origin : New zealand\r\n\r\n<p>Packing : 1000g pack</p>\r\n\r\n<p>Storage way : Storing fruits in refrigerator compartment</p>\r\n\r\n<p>Nutritional value : Over 20 vitamins, Fiber, Kali, enzyme Actinidin</p>\r\n\r\n<p>Season : Spring to Late Fall</p>\r\n\r\n<p>Claims : 100% Organic, Guaranteed Fresh</p>\r\n\r\n<p>Certificate : Food safety certificate</p>\r\n\r\n<p>Expiry date : 1 week</p>', 3, 'peach1.jpg', 'peach2.jpg', 'peach3.jpg', 'peach4.jpg', 'peach5.jpg', '11.00', 0, 'Woo-Vneck-Tee', 1, 'Food Green Organic Fruits', '2025-12-08 11:27:58', '2025-12-08 11:27:58', NULL),
(3, 'Orange Valencia', 'Full of flavour but with palate cleansing acidity, our orange fruit are rich in fibre and packed with the enzyme actinidin which are brilliant for digestion', '<p>Donec dapibus tellus sem, quis aliquam libero pharetra non. Nam vitae fermentum leo. Pellentesque bibendum dui eu mi tempor sodales. Integer gravida odio in sem laoreet tempus. Nunc vehicula nibh mauris, id bibendum metus facilisis iaculis. Phasellus suscipit dictum lacus eu auctor. Duis commodo faucibus lectus, et accumsan quam egestas at. Praesent eros mi, condimentum sit amet felis quis, hendrerit ullamcorper turpis. Etiam vel cursus elit, ut semper velit. Aenean sagittis leo massa, fermen sollicitudin sem facilisis vel. Suspendisse potenti. Fusce porta tincidunt interdum.<\\p>\r\n\r\n<p>Praesent nec diam eleifend, vestibulum justo aliquet, aliquam ipsum. Curabitur egestas, augue a pellentesque ornare, tellus velit pulvinar nisl, sit amet placerat enim sem vel elit. Duis a mi metus. Suspendisse vulputate velit tempus efficitur lacus sit amet nunc ultricies ac gravida ante tempor</p>', 'Origin : New zealand\r\n\r\n<p>Packing : 1000g pack</p>\r\n\r\n<p>Storage way : Storing fruits in refrigerator compartment</p>\r\n\r\n<p>Nutritional value : Over 20 vitamins, Fiber, Kali, enzyme Actinidin</p>\r\n\r\n<p>Season : Spring to Late Fall</p>\r\n\r\n<p>Claims : 100% Organic, Guaranteed Fresh</p>\r\n\r\n<p>Certificate : Food safety certificate</p>\r\n\r\n<p>Expiry date : 1 week</p>', 3, 'orange1.jpg', 'orange2.jpg', 'orange3.jpg', 'orange4.jpg', 'orange5.jpg', '13.00', 0, 'Woo-Vneck-Tee', 0, 'Food Green Organic Fruits', '2025-12-08 11:54:52', '2025-12-08 11:54:52', NULL),
(4, 'Fresh Blueberry', 'Full of flavour but with palate cleansing acidity, our blueberry fruit are rich in fibre and packed with the enzyme actinidin which are brilliant for digestion', '<p>Donec dapibus tellus sem, quis aliquam libero pharetra non. Nam vitae fermentum leo. Pellentesque bibendum dui eu mi tempor sodales. Integer gravida odio in sem laoreet tempus. Nunc vehicula nibh mauris, id bibendum metus facilisis iaculis. Phasellus suscipit dictum lacus eu auctor. Duis commodo faucibus lectus, et accumsan quam egestas at. Praesent eros mi, condimentum sit amet felis quis, hendrerit ullamcorper turpis. Etiam vel cursus elit, ut semper velit. Aenean sagittis leo massa, fermen sollicitudin sem facilisis vel. Suspendisse potenti. Fusce porta tincidunt interdum.</p>\r\n\r\n<p>Praesent nec diam eleifend, vestibulum justo aliquet, aliquam ipsum. Curabitur egestas, augue a pellentesque ornare, tellus velit pulvinar nisl, sit amet placerat enim sem vel elit. Duis a mi metus. Suspendisse vulputate velit tempus efficitur lacus sit amet nunc ultricies ac gravida ante tempor</p>', 'Origin : New zealand\r\n\r\n<p>Packing : 1000g pack</p>\r\n\r\n<p>Storage way : Storing fruits in refrigerator compartment</p>\r\n\r\n<p>Nutritional value : Over 20 vitamins, Fiber, Kali, enzyme Actinidin</p>\r\n\r\n<p>Season : Spring to Late Fall</p>\r\n\r\n<p>Claims : 100% Organic, Guaranteed Fresh</p>\r\n\r\n<p>Certificate : Food safety certificate</p>\r\n\r\n<p>Expiry date : 1 week</p>', 3, 'blueberry1.jpg', 'blueberry2.jpg', 'blueberry3.jpg', 'blueberry4.jpg', 'blueberry5.jpg', '15.00', 11, 'Woo-Vneck-Tee', 0, 'Food Green Organic Fruits', '2025-12-08 16:43:50', '2025-12-08 16:43:50', NULL),
(5, 'Chile Pepper', 'Full of flavour but with palate cleansing acidity, our pepper product are rich in fibre and packed with the enzyme actinidin which are brilliant for digestion', '<p>Donec dapibus tellus sem, quis aliquam libero pharetra non. Nam vitae fermentum leo. Pellentesque bibendum dui eu mi tempor sodales. Integer gravida odio in sem laoreet tempus. Nunc vehicula nibh mauris, id bibendum metus facilisis iaculis. Phasellus suscipit dictum lacus eu auctor. Duis commodo faucibus lectus, et accumsan quam egestas at. Praesent eros mi, condimentum sit amet felis quis, hendrerit ullamcorper turpis. Etiam vel cursus elit, ut semper velit. Aenean sagittis leo massa, fermen sollicitudin sem facilisis vel. Suspendisse potenti. Fusce porta tincidunt interdum.</p>\r\n\r\n<p>Praesent nec diam eleifend, vestibulum justo aliquet, aliquam ipsum. Curabitur egestas, augue a pellentesque ornare, tellus velit pulvinar nisl, sit amet placerat enim sem vel elit. Duis a mi metus. Suspendisse vulputate velit tempus efficitur lacus sit amet nunc ultricies ac gravida ante tempor</p>', 'Origin : New zealand\r\n\r\n<p>Packing : 1000g pack</p>\r\n\r\n<p>Storage way : Storing fruits in refrigerator compartment</p>\r\n\r\n<p>Nutritional value : Over 20 vitamins, Fiber, Kali, enzyme Actinidin</p>\r\n\r\n<p>Season : Spring to Late Fall</p>\r\n\r\n<p>Claims : 100% Organic, Guaranteed Fresh</p>\r\n\r\n<p>Certificate : Food safety certificate</p>\r\n\r\n<p>Expiry date : 1 week</p>', 2, 'pepper1.jpg', 'pepper2.jpg', 'pepper3.jpg', 'pepper4.jpg', 'pepper5.jpg', '18.00', 12, 'Woo-Vneck-Tee', 0, 'Food Green Organic Vegetables', '2025-12-08 18:26:22', '2025-12-08 18:26:22', NULL),
(6, 'Purple Onion', 'Full of flavour but with palate cleansing acidity, our onion product are rich in fibre and packed with the enzyme actinidin which are brilliant for digestion', '<p>Donec dapibus tellus sem, quis aliquam libero pharetra non. Nam vitae fermentum leo. Pellentesque bibendum dui eu mi tempor sodales. Integer gravida odio in sem laoreet tempus. Nunc vehicula nibh mauris, id bibendum metus facilisis iaculis. Phasellus suscipit dictum lacus eu auctor. Duis commodo faucibus lectus, et accumsan quam egestas at. Praesent eros mi, condimentum sit amet felis quis, hendrerit ullamcorper turpis. Etiam vel cursus elit, ut semper velit. Aenean sagittis leo massa, fermen sollicitudin sem facilisis vel. Suspendisse potenti. Fusce porta tincidunt interdum.</p>\r\n\r\n<p>Praesent nec diam eleifend, vestibulum justo aliquet, aliquam ipsum. Curabitur egestas, augue a pellentesque ornare, tellus velit pulvinar nisl, sit amet placerat enim sem vel elit. Duis a mi metus. Suspendisse vulputate velit tempus efficitur lacus sit amet nunc ultricies ac gravida ante tempor</p>', '<p>Origin : New zealand</p>\r\n\r\n<p>Packing : 1000g pack</p>\r\n\r\n<p>Storage way : Storing fruits in refrigerator compartment</p>\r\n\r\n<p>Nutritional value : Over 20 vitamins, Fiber, Kali, enzyme Actinidin</p>\r\n\r\n<p>Season : Spring to Late Fall</p>\r\n\r\n<p>Claims : 100% Organic, Guaranteed Fresh</p>\r\n\r\n<p>Certificate : Food safety certificate</p>\r\n\r\n<p>Expiry date : 1 week</p>', 2, 'onion1.jpg', 'onion2.jpg', 'onion3.jpg', 'onion4.jpg', 'onion5.jpg', '12.00', 0, 'Woo-Vneck-Tee', 1, 'Food Green Organic Vegetables', '2025-12-08 19:09:14', '2025-12-08 19:09:14', NULL),
(7, 'Green Cabbage', 'Full of flavour but with palate cleansing acidity, our onion product are rich in fibre and packed with the enzyme actinidin which are brilliant for digestion', '<p>Donec dapibus tellus sem, quis aliquam libero pharetra non. Nam vitae fermentum leo. Pellentesque bibendum dui eu mi tempor sodales. Integer gravida odio in sem laoreet tempus. Nunc vehicula nibh mauris, id bibendum metus facilisis iaculis. Phasellus suscipit dictum lacus eu auctor. Duis commodo faucibus lectus, et accumsan quam egestas at. Praesent eros mi, condimentum sit amet felis quis, hendrerit ullamcorper turpis. Etiam vel cursus elit, ut semper velit. Aenean sagittis leo massa, fermen sollicitudin sem facilisis vel. Suspendisse potenti. Fusce porta tincidunt interdum.</p>\r\n\r\n<p>Praesent nec diam eleifend, vestibulum justo aliquet, aliquam ipsum. Curabitur egestas, augue a pellentesque ornare, tellus velit pulvinar nisl, sit amet placerat enim sem vel elit. Duis a mi metus. Suspendisse vulputate velit tempus efficitur lacus sit amet nunc ultricies ac gravida ante tempor</p>', '<p>Origin : New zealand</p>\r\n\r\n<p>Packing : 1000g pack</p>\r\n\r\n<p>Storage way : Storing fruits in refrigerator compartment</p>\r\n\r\n<p>Nutritional value : Over 20 vitamins, Fiber, Kali, enzyme Actinidin</p>\r\n\r\n<p>Season : Spring to Late Fall</p>\r\n\r\n<p>Claims : 100% Organic, Guaranteed Fresh</p>\r\n\r\n<p>Certificate : Food safety certificate</p>\r\n\r\n<p>Expiry date : 1 week</p>', 2, 'cabbage1.jpg', 'cabbage2.jpg', 'cabbage3.jpg', 'cabbage4.jpg', 'cabbage5.jpg', '15.00', 0, 'Woo-Vneck-Tee', 0, 'Food Green Organic Vegetables', '2025-12-09 05:58:59', '2025-12-09 05:58:59', NULL),
(8, 'Roasted Corn', 'Full of flavour but with palate cleansing acidity, our onion product are rich in fibre and packed with the enzyme actinidin which are brilliant for digestion\r\n', '<p>Donec dapibus tellus sem, quis aliquam libero pharetra non. Nam vitae fermentum leo. Pellentesque bibendum dui eu mi tempor sodales. Integer gravida odio in sem laoreet tempus. Nunc vehicula nibh mauris, id bibendum metus facilisis iaculis. Phasellus suscipit dictum lacus eu auctor. Duis commodo faucibus lectus, et accumsan quam egestas at. Praesent eros mi, condimentum sit amet felis quis, hendrerit ullamcorper turpis. Etiam vel cursus elit, ut semper velit. Aenean sagittis leo massa, fermen sollicitudin sem facilisis vel. Suspendisse potenti. Fusce porta tincidunt interdum.</p>\r\n\r\n<p>Praesent nec diam eleifend, vestibulum justo aliquet, aliquam ipsum. Curabitur egestas, augue a pellentesque ornare, tellus velit pulvinar nisl, sit amet placerat enim sem vel elit. Duis a mi metus. Suspendisse vulputate velit tempus efficitur lacus sit amet nunc ultricies ac gravida ante tempor</p>', '<p>Origin : New zealand</p>\r\n\r\n<p>Packing : 1000g pack</p>\r\n\r\n<p>Storage way : Storing fruits in refrigerator compartment</p>\r\n\r\n<p>Nutritional value : Over 20 vitamins, Fiber, Kali, enzyme Actinidin</p>\r\n\r\n<p>Season : Spring to Late Fall</p>\r\n\r\n<p>Claims : 100% Organic, Guaranteed Fresh</p>\r\n\r\n<p>Certificate : Food safety certificate</p>\r\n\r\n<p>Expiry date : 1 week</p>', 2, 'corn1.jpg', 'corn2.jpg', 'corn3.jpg', 'corn4.jpg', 'corn5.jpg', '15.00', 11, 'Food Green Organic Vegetables', 0, 'Food Green Organic Vegetables', '2025-12-09 06:11:47', '2025-12-09 06:11:48', NULL),
(9, 'Yellow Lemon', NULL, NULL, NULL, 3, 'lemon1.jpg', 'lemon2.jpg', 'lemon3.jpg', 'lemon4.jpg', 'lemon5.jpg', '18.00', 0, 'Woo-Vneck-Tee', 0, 'Food Green Organic Fruits', '2025-12-09 09:04:38', '2025-12-09 09:04:38', NULL),
(10, 'Honeycrisp Apple', NULL, NULL, NULL, 3, 'apple1.jpg', 'apple2.jpg', 'apple3.jpg', 'apple4.jpg', 'apple5.jpg', '14.00', 0, 'Woo-Vneck-Tee', 0, 'Food Green Organic Fruits', '2025-12-09 09:08:11', '2025-12-09 09:08:11', NULL),
(11, 'Organic Strawberry', NULL, NULL, NULL, 3, 'strawberry1.jpg', 'strawberry2.jpg', 'strawberry3.jpg', 'strawberry4.jpg', 'strawberry5.jpg', '18.00', 0, 'Woo-Vneck-Tee', 0, 'Food Green Organic Fruits', '2025-12-09 09:10:29', '2025-12-09 09:10:29', NULL),
(12, 'Fresh Coconut', NULL, NULL, NULL, 3, 'coconut1.jpg', 'coconut2.jpg', 'coconut3.jpg', 'coconut4.jpg', 'coconut5.jpg', '15.00', 0, 'Woo-Vneck-Tee', 0, 'Food Green Organic Fruits', '2025-12-09 09:13:29', '2025-12-09 09:13:29', NULL),
(13, 'Avocado Mexico', NULL, NULL, NULL, 3, 'avocado1.jpg', 'avocado2.jpg', 'avocado3.jpg', 'avocado4.jpg', 'avocado5.jpg', '20.00', 0, 'Woo-Vneck-Tee', 0, 'Food Green Organic Fruits', '2025-12-09 09:15:29', '2025-12-09 09:15:29', NULL),
(14, 'Cherry Tomato', NULL, NULL, NULL, 2, 'tomato1.jpg', 'tomato2.jpg', 'tomato3.jpg', 'tomato4.jpg', 'tomato5.jpg', '14.00', 0, 'Woo-Vneck-Tee', 0, 'Food Green Organic Vegetables', '2025-12-09 09:39:45', '2025-12-09 09:39:45', NULL),
(15, 'Green Broccoli', NULL, NULL, NULL, 2, 'broccoli1.jpg', 'broccoli2.jpg', 'broccoli3.jpg', 'broccoli4.jpg', 'broccoli5.jpg', '8.00', 0, 'Woo-Vneck-Tee', 0, 'Food Green Organic Vegetables', '2025-12-09 09:42:08', '2025-12-09 09:42:08', NULL),
(16, 'Orange Juice', NULL, NULL, NULL, 5, 'orangeJ1.jpg', 'orangeJ2.jpg', 'orangeJ3.jpg', 'orangeJ4.jpg', 'orangeJ5.jpg', '19.00', 0, 'woo-sunglasses', 0, 'Food Green Organic Fruits', '2025-12-09 09:58:22', '2025-12-09 09:58:22', NULL),
(17, 'Cran Strawberry Juice', NULL, NULL, NULL, 5, 'cranJ1.jpg', 'cranJ2.jpg', 'cranJ3.jpg', 'cranJ4.jpg', 'cranJ5.jpg', '25.00', 0, 'woo-sunglasses', 0, 'Food Green Organic Fruits', '2025-12-09 14:05:08', '2025-12-09 14:05:08', NULL),
(18, 'Fermented Apple Juice', NULL, NULL, NULL, 5, 'appleJ1.jpg', 'appleJ2.jpg', 'appleJ3.jpg', 'appleJ4.jpg', 'appleJ5.jpg', '16.00', 0, 'Woo-Cap', 0, 'Food Green Organic Fruits', '2025-12-09 14:08:05', '2025-12-09 14:08:05', NULL),
(19, 'Tropical Fruit Juice', NULL, NULL, NULL, 5, 'tropicalJ1.jpg', 'tropicalJ2.jpg', 'tropicalJ3.jpg', 'tropicalJ4.jpg', 'tropicalJ5.jpg', '33.00', 0, 'Woo-Cap', 0, 'Food Green Organic Fruits', '2025-12-09 14:11:09', '2025-12-09 14:11:09', NULL),
(20, 'Smoked Pork', NULL, NULL, NULL, 6, 'pork1.jpg', 'pork2.jpg', 'pork3.jpg', 'pork4.jpg', 'pork5.jpg', '16.00', 0, NULL, 0, NULL, '2025-12-10 06:31:22', '2025-12-10 06:31:22', NULL),
(21, 'Beef Ribs', NULL, NULL, NULL, 6, 'ribs1.jpg', 'ribs2.jpg', 'ribs3.webp', 'ribs1.jpg', 'ribs5.webp', '30.00', 0, 'Woo-beanie', 0, 'Food, Fruits, Green, Organic, Vegetables', '2025-12-10 06:33:11', '2025-12-10 06:33:11', NULL),
(22, 'Beef Tenderloin', NULL, NULL, NULL, 6, 'beef1.jpg', 'beef2.jpg', 'beef3.webp', 'beef1.jpg', 'beef5.webp', '15.00', 0, 'woo-album', 0, '\nFood, Fruits, Green, Kiwi, Organic, Vegetables', '2025-12-10 06:35:39', '2025-12-10 06:35:39', NULL),
(23, 'Turkey Meat', NULL, NULL, NULL, 6, 'meat1.jpg', 'meat2.jpg', 'meat3.webp', 'meat1.jpg', 'meat4.webp', '33.00', 0, 'woo-hoodie-with-zipper', 0, 'Food, Meat, Green, Kiwi, Organic, Vegetables', '2025-12-10 06:37:24', '2025-12-10 06:37:24', NULL),
(24, 'Salami Sausage', NULL, NULL, NULL, 6, 'salami1.jpg', 'salami2.jpg', 'salami3.webp', 'salami4.jpg', 'salami5.webp', '16.00', 0, 'woo-single', 0, 'Food, Meat, Green, Kiwi, Organic, Vegetables', '2025-12-10 06:39:39', '2025-12-10 06:39:39', NULL),
(25, 'Salmon Fillet', NULL, NULL, NULL, 9, 'salmon1.jpg', 'salmon2.jpg', 'salmon3.webp', 'salmon1.jpg', 'salmon4.webp', '30.00', 0, 'Woo-beanie', 0, 'Food, Fish, Green, Organic, Vegetables', '2025-12-10 07:01:02', '2025-12-10 07:01:02', NULL),
(26, 'Salmon Caviar', NULL, NULL, NULL, 9, 'caviar1.jpg', 'caviar2.jpg', 'caviar3.webp', 'caviar4.webp', 'caviar5.webp', '50.00', 0, 'woo-polo', 0, '\nFruits, Green, Organic, Fish', '2025-12-10 07:02:45', '2025-12-10 07:02:45', NULL),
(27, 'Norwegian Salmon', NULL, NULL, NULL, 9, 'norwegian1.jpg', 'norwegian2.jpg', 'norwegian3.webp', 'norwegian4.webp', 'norwegian5.webp', '30.00', 0, 'woo-fish', 0, '\nFruits, Green, Organic, Fish', '2025-12-10 07:04:29', '2025-12-10 07:04:29', NULL),
(28, 'Flower Honey', NULL, NULL, NULL, 4, 'honeyJ1.jpg', 'honeyJ2.jpg', 'honeyJ3.webp', 'honeyJ4.webp', 'honeyJ5.jpg', '18.00', 0, 'Organic-Honey', 0, '\nHoney, Organic, Vegetables', '2025-12-10 07:08:08', '2025-12-10 07:08:08', NULL),
(29, 'Nutritional Honey', NULL, NULL, NULL, 4, 'nutriJ1.jpg', 'nutriJ2.jpg', 'nutriJ3.jpg', 'nutriJ4.jpg', 'nutriJ5.jpg', '55.00', 0, NULL, 0, NULL, '2025-12-10 07:12:31', '2025-12-10 07:12:31', NULL),
(30, 'Alpine Flower Honey', NULL, NULL, NULL, 4, 'alpine1.webp', 'alpine2.jpg', 'alpine3.webp', 'alpine4.jpg', 'alpine5.webp', '32.00', 0, 'Organic-Honey', 0, '\r\nHoney, Organic, Vegetables', '2025-12-17 09:47:20', '2025-12-17 09:47:20', NULL),
(31, 'Honey Stinger Waffale', NULL, NULL, NULL, 4, 'stinger1.jpg', 'stinger2.jpg', 'stinger3.webp', 'stinger4.jpg', 'stinger5.webp', '44.00', 0, 'Organic-Honey', 0, 'Honey, Organic, Vegetables', '2025-12-17 09:52:32', '2025-12-17 09:52:32', NULL),
(32, 'Arabica Beans', NULL, NULL, NULL, 7, 'arabica1.jpg', 'arabica2.jpg', 'arabica3.webp', 'arabica4.webp', 'arabica5.webp', '33.00', 0, 'Ground-coffee', 0, 'Coffee, Coffee bean, Coffee pot', '2025-12-17 10:14:09', '2025-12-17 10:14:09', NULL),
(33, 'Brazilian Beans', NULL, NULL, NULL, 7, 'brazilian1.jpg', 'brazilian2.jpg', 'brazilian3.webp', 'brazilian4.webp', 'brazilian5.webp', '20.00', 0, 'Ground-coffee', 0, 'Coffee, Coffee bean, Drip coffe', '2025-12-17 10:18:30', '2025-12-17 10:18:30', NULL),
(34, 'Instant Espresso', NULL, NULL, NULL, 7, 'espresso1.webp', 'espresso2.webp', 'espresso3.webp', 'espresso4.webp', 'espresso5.webp', '15.00', 0, 'Ground-coffee', 0, 'Coffee, Coffee bean, Drip coffe', '2025-12-17 10:23:40', '2025-12-17 10:23:40', NULL);

-- --------------------------------------------------------

--
-- Структура таблицы `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('6klddXK3GCc6i3lTYpD4Drxpr4ZioPDrMUOMS33t', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoieVhOeFZSMWJZUUtmSzNTemU3NHpDTnF2S2kwVVRIRlMzdmZmNGo5ZSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHBzOi8vYm90YW5pY2EvcHJvZHVjdC8yMyI7czo1OiJyb3V0ZSI7czo3OiJwcm9kdWN0Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1766305917),
('t2skuW6igZMmdDfDsCuZdTQgprhDyxX6LCzDJSF1', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZUNjMWkwdm5uMjhrSWRuSVdmbkFlaWo3eDZrZlhwU0phNFFGVXo4OSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHBzOi8vYm90YW5pY2EvcG9zdC8zIjtzOjU6InJvdXRlIjtzOjQ6InBvc3QiO319', 1765995116);

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_admin` tinyint(1) NOT NULL DEFAULT '0',
  `remember_token` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `phone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `is_admin`, `remember_token`, `created_at`, `updated_at`, `deleted_at`, `phone`, `address`) VALUES
(1, 'admin', 'admin@gmail.com', NULL, '$2y$12$mVBk3NjoDxLG9BwarBHjjOayE/GhTeqYDdEE3TMnsiv2.2mjVNhra', 1, NULL, '2025-12-08 00:09:41', '2025-12-08 00:09:41', NULL, NULL, NULL),
(2, 'user', 'user@gmail.com', NULL, '$2y$12$PDFNVegsBDHzwRTwOMKblOnZzVPcglbaZcJxCiha6knAXKa.AjGTq', 0, NULL, '2025-12-08 00:10:15', '2025-12-16 04:57:32', NULL, '89043000734', 'Аша, ул.Ленина, 48-60');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Индексы таблицы `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Индексы таблицы `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Индексы таблицы `favorites`
--
ALTER TABLE `favorites`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `favorites_user_id_product_id_unique` (`user_id`,`product_id`),
  ADD KEY `favorites_product_id_foreign` (`product_id`);

--
-- Индексы таблицы `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Индексы таблицы `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `orders_user_id_foreign` (`user_id`);

--
-- Индексы таблицы `order_products`
--
ALTER TABLE `order_products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_products_order_id_foreign` (`order_id`);

--
-- Индексы таблицы `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Индексы таблицы `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `products_category_id_foreign` (`category_id`);

--
-- Индексы таблицы `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT для таблицы `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `favorites`
--
ALTER TABLE `favorites`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT для таблицы `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT для таблицы `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT для таблицы `order_products`
--
ALTER TABLE `order_products`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT для таблицы `posts`
--
ALTER TABLE `posts`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT для таблицы `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `favorites`
--
ALTER TABLE `favorites`
  ADD CONSTRAINT `favorites_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `favorites_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ограничения внешнего ключа таблицы `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Ограничения внешнего ключа таблицы `order_products`
--
ALTER TABLE `order_products`
  ADD CONSTRAINT `order_products_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`);

--
-- Ограничения внешнего ключа таблицы `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
