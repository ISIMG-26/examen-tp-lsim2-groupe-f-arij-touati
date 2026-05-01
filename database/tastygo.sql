-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 01, 2026 at 02:23 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `tastygo`
--

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `qty` int(11) NOT NULL DEFAULT 1,
  `added_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`id`, `user_id`, `product_id`, `qty`, `added_at`) VALUES
(24, 3, 46, 2, '2026-05-01 11:12:32'),
(25, 4, 46, 1, '2026-05-01 11:23:29'),
(26, 4, 31, 2, '2026-05-01 11:23:34'),
(27, 4, 40, 1, '2026-05-01 11:23:37'),
(28, 4, 30, 2, '2026-05-01 11:23:40'),
(58, 1, 45, 1, '2026-05-01 12:21:39');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(80) NOT NULL,
  `slug` varchar(80) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `created_at`) VALUES
(1, 'Burgers', 'burgers', '2026-04-29 15:12:41'),
(2, 'Pizza', 'pizza', '2026-04-29 15:12:41'),
(3, 'Desserts', 'desserts', '2026-04-29 15:12:41'),
(4, 'Juice', 'juice', '2026-04-29 15:12:41');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `status` enum('pending','preparing','on_the_way','delivered','cancelled') DEFAULT 'pending',
  `address` text DEFAULT NULL,
  `note` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `total`, `status`, `address`, `note`, `created_at`) VALUES
(6, 3, 18.99, 'pending', 'Gabes Cité des Juges', '', '2026-05-01 11:08:36'),
(8, 3, 47.99, 'pending', 'Gabes Cité des Juges', '', '2026-05-01 11:09:40'),
(11, 1, 77.99, 'pending', 'Gabes Cité des Juges', '', '2026-05-01 12:19:20'),
(12, 1, 39.99, 'pending', 'Gabes Cité des Juges', '', '2026-05-01 12:21:13');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `product_name` varchar(150) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `qty` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `product_name`, `price`, `qty`) VALUES
(9, 6, 45, 'Spicy Burger', 13.00, 1),
(12, 8, 46, 'BBQ Burger', 14.00, 3),
(23, 11, 46, 'BBQ Burger', 14.00, 2),
(24, 11, 40, 'Lemon Juice', 4.00, 1),
(25, 11, 30, 'Pepperoni Pizza', 20.00, 2),
(26, 12, 43, 'Chicken Burger', 11.00, 2),
(27, 12, 40, 'Lemon Juice', 4.00, 1),
(28, 12, 37, 'Orange Juice', 4.00, 2);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `old_price` decimal(10,2) DEFAULT NULL,
  `image` varchar(200) DEFAULT NULL,
  `is_featured` tinyint(1) DEFAULT 0,
  `is_offer` tinyint(1) DEFAULT 0,
  `stock` int(11) DEFAULT 99,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `name`, `description`, `price`, `old_price`, `image`, `is_featured`, `is_offer`, `stock`, `created_at`) VALUES
(27, 2, 'Margherita Pizza', 'Tomato sauce, mozzarella, olives\r\n', 15.00, 0.00, 'pizza1.jpg', 0, 0, 99, '2026-04-29 16:38:51'),
(28, 2, 'Four Cheese Pizza\r\n', 'Mozzarella, cheddar, parmesan, blue cheese', 23.00, 25.00, 'pizza2.jpg', 0, 1, 99, '2026-04-29 16:38:51'),
(29, 2, 'Tuna Pizza', 'Tuna, cheese, black olives', 18.00, 0.00, 'pizza3.jpg', 0, 0, 99, '2026-04-29 16:38:51'),
(30, 2, 'Pepperoni Pizza', 'Pepperoni, mozzarella, tomato sauce', 20.00, 21.00, 'pizza4.jpg', 0, 1, 99, '2026-04-29 16:38:51'),
(31, 2, 'Chicken Pizza', 'Grilled chicken, cheese, peppers', 23.00, 0.00, 'pizza5.jpg', 0, 0, 99, '2026-04-29 16:38:51'),
(32, 3, 'Strawberry Cheesecake', 'Creamy cheesecake with strawberry sauce', 8.00, 10.00, 'dessert1.jpg', 0, 1, 99, '2026-04-29 16:43:14'),
(33, 3, 'Oreo Cheesecake', 'Creamy cheesecake with Oreo cookies', 9.00, 0.00, 'dessert2.jpg', 0, 0, 99, '2026-04-29 16:43:14'),
(35, 3, 'Caramel Cheesecake', 'Soft cheesecake with salted caramel sauce', 9.00, 0.00, 'dessert4.jpg', 0, 0, 99, '2026-04-29 16:43:14'),
(36, 3, 'Red Berry Cheesecake', 'Fresh cheesecake with mixed red berries', 8.50, 0.00, 'dessert5.jpg', 0, 0, 99, '2026-04-29 16:43:14'),
(37, 4, 'Orange Juice', 'Fresh natural orange juice', 4.00, 5.00, 'jus1.jpg', 0, 1, 99, '2026-04-29 16:54:19'),
(38, 4, 'Strawberry Juice', 'Fresh natural strawberry juice', 5.00, 0.00, 'jus2.jpg', 0, 0, 99, '2026-04-29 16:54:19'),
(39, 4, 'Banana Juice', 'Fresh banana drink', 5.00, 0.00, 'jus3.jpg', 0, 0, 99, '2026-04-29 16:54:19'),
(40, 4, 'Lemon Juice', 'Refreshing iced lemon juice', 4.00, 0.00, 'jus4.jpg', 0, 0, 99, '2026-04-29 16:54:19'),
(41, 4, 'Kiwi Juice', 'Fresh natural kiwi juice', 6.00, 0.00, 'jus5.jpg', 0, 0, 99, '2026-04-29 16:54:19'),
(42, 1, 'Classic Burger', 'Juicy beef patty with cheese, lettuce and sauce.', 12.00, 0.00, 'burger1.jpg', 1, 0, 99, '2026-04-29 21:45:53'),
(43, 1, 'Chicken Burger', 'Crispy chicken fillet with fresh salad.', 11.00, 0.00, 'burger2.jpg', 1, 0, 99, '2026-04-29 21:45:53'),
(44, 1, 'Double Burger', 'Double beef patties with melted cheese.', 16.00, 0.00, 'burger3.jpg', 1, 0, 99, '2026-04-29 21:45:53'),
(45, 1, 'Spicy Burger', 'Hot spicy burger with jalapenos and special sauce.', 13.00, 0.00, 'burger4.jpg', 1, 0, 99, '2026-04-29 21:45:53'),
(46, 1, 'BBQ Burger', 'Grilled beef burger with BBQ sauce.', 14.00, 0.00, 'burger5.jpg', 1, 0, 99, '2026-04-29 21:45:53'),
(48, 3, 'Chocolate Cheesecake', 'Cheesecake topped with chocolate sauce', 8.50, 10.00, 'desert3.jpg', 0, 1, 99, '2026-04-30 18:20:59');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(120) NOT NULL,
  `email` varchar(180) NOT NULL,
  `phone` varchar(30) DEFAULT '',
  `address` text DEFAULT '',
  `password` varchar(255) NOT NULL,
  `role` enum('customer','admin') DEFAULT 'customer',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `address`, `password`, `role`, `created_at`) VALUES
(1, 'Arij Touati', 'arij.touati@isimg.tn', '56517043', 'Gabes', '$2y$10$9kIMff5z945IFie2iGZnmO/u9Y0BiGLSNlq8Oio/FEz.ic9KlvT5i', 'customer', '2026-04-29 18:41:49'),
(2, 'test', 'test@gmail.com', '20202020', 'test tes', '$2y$10$GfgJE7ZtBSp/T9CD3pCOhOwQcXjjylKAtT9S5MYNw7nROtl17Elzq', 'customer', '2026-04-30 21:41:32'),
(3, 'Ahmed', 'ahmed@gmail.com', '', '', '$2y$10$h7aDxDXKTWdThKgNm5qE0OcDaqmrcwmzz8THm6tJhRrByr4NIp8dC', 'customer', '2026-05-01 11:06:19'),
(4, 'ons', 'on@gmail.com', '', '', '$2y$10$8TuLAQpfSkjcXg.XISDFEuQSaCzJyagCIByprgdWg.6/ehjF77KM2', 'customer', '2026-05-01 11:22:49');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_user_product` (`user_id`,`product_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=59;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
