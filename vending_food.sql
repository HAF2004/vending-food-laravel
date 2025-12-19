-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 19, 2025 at 06:05 PM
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
-- Database: `vending_food`
--

-- --------------------------------------------------------

--
-- Table structure for table `foods`
--

CREATE TABLE `foods` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `price` int(11) NOT NULL,
  `stock` int(11) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `foods`
--

INSERT INTO `foods` (`id`, `name`, `price`, `stock`, `image`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Nasi Goreng', 15000, 15, 'storage/foods/nasi_goreng.jpg', 1, NULL, '2025-12-19 09:56:34'),
(2, 'Mie Ayam', 12000, 11, 'storage/foods/mie_ayam.png', 1, NULL, '2025-12-19 10:00:01'),
(3, 'Ayam Bakar', 20000, 15, 'storage/foods/ayam_bakar.jpg', 1, NULL, '2025-12-19 09:56:38'),
(4, 'Bebek Goreng', 20000, 14, 'storage/foods/buYPXmRI7rcqxdZCb11OjJMnv5GRotvzVyYFO0IY.jpg', 1, '2025-12-19 09:58:10', '2025-12-19 10:00:01');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `total_price` int(11) NOT NULL,
  `status` enum('success') DEFAULT 'success',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `total_price`, `status`, `created_at`, `updated_at`) VALUES
(1, 2, 27000, 'success', '2025-12-19 09:23:36', '2025-12-19 09:23:36'),
(2, 2, 60000, 'success', '2025-12-19 09:28:57', '2025-12-19 09:28:57'),
(3, 2, 39000, 'success', '2025-12-19 09:56:05', '2025-12-19 09:56:05'),
(4, 3, 32000, 'success', '2025-12-19 10:00:01', '2025-12-19 10:00:01');

-- --------------------------------------------------------

--
-- Table structure for table `order_details`
--

CREATE TABLE `order_details` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `food_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` int(11) NOT NULL,
  `subtotal` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_details`
--

INSERT INTO `order_details` (`id`, `order_id`, `food_id`, `quantity`, `price`, `subtotal`, `created_at`, `updated_at`) VALUES
(1, 1, 2, 1, 12000, 12000, '2025-12-19 09:23:36', '2025-12-19 09:23:36'),
(2, 1, 1, 1, 15000, 15000, '2025-12-19 09:23:36', '2025-12-19 09:23:36'),
(3, 2, 3, 3, 20000, 60000, '2025-12-19 09:28:57', '2025-12-19 09:28:57'),
(4, 3, 2, 2, 12000, 24000, '2025-12-19 09:56:05', '2025-12-19 09:56:05'),
(5, 3, 1, 1, 15000, 15000, '2025-12-19 09:56:05', '2025-12-19 09:56:05'),
(6, 4, 4, 1, 20000, 20000, '2025-12-19 10:00:01', '2025-12-19 10:00:01'),
(7, 4, 2, 1, 12000, 12000, '2025-12-19 10:00:01', '2025-12-19 10:00:01');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','user') DEFAULT 'user',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'admin@vending.test', '$2y$12$aMJMqCZVSlBALhHi/kbYAOi66qAI/ZGUvD3vrES20kkB7OXmZ7EeW', 'admin', NULL, NULL, NULL),
(2, 'User Test', 'user@vending.test', '$2y$12$XCIe/PQvvGiL1w8H.gXOnOfs.Jt7GRhwc9saKtIxAqKSJrLqLs.P2', 'user', 'npeDkfQo2vFeXwdNgiQExxL7AamejcXnP1NO32G9QUhAYUqgcxJR7gwAEnmh', NULL, NULL),
(3, 'Test 2', 'akuntest@gmail.com', '$2y$12$wUudz2AbHPw.uwq8wf285ejuiKB/zXGYWMl9uNr8.Dg3W7nM0YF2K', 'user', NULL, '2025-12-19 09:59:56', '2025-12-19 09:59:56');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `foods`
--
ALTER TABLE `foods`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_orders_users` (`user_id`);

--
-- Indexes for table `order_details`
--
ALTER TABLE `order_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_details_orders` (`order_id`),
  ADD KEY `fk_details_foods` (`food_id`);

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
-- AUTO_INCREMENT for table `foods`
--
ALTER TABLE `foods`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `order_details`
--
ALTER TABLE `order_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `fk_orders_users` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_details`
--
ALTER TABLE `order_details`
  ADD CONSTRAINT `fk_details_foods` FOREIGN KEY (`food_id`) REFERENCES `foods` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_details_orders` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
