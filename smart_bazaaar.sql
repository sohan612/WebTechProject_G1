-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 28, 2026 at 08:29 PM
-- Server version: 10.11.20-MariaDB
-- PHP Version: 8.4.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `smart_bazaaar`
--

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `user_id` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `name`, `user_id`, `email`, `password`, `created_at`) VALUES
(1, 'SOHAN', 'sohan001', 'sohanur.rahman.sohan001@gmail.com', '$2y$12$2yW7jSxBsGVhtFEZyGP7Kei3M6MmfecKqI62yU7NdRHbzK1RjzPIa', '2026-12-28 15:50:20'),
(2, 'MD SOHANUR RAHMAN', 'sohan007', 'sssohan770@gmail.com', '$2y$12$2tydK2WOfixtstFRhg0D.uWpbUNXpImcjPBQrpQNnS0CQcN5oZK8i', '2026-12-28 16:14:14');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `category` varchar(50) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `quantity` int(11) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `icon` varchar(20) DEFAULT NULL,
  `is_default` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `category`, `price`, `quantity`, `description`, `image`, `created_at`, `icon`, `is_default`) VALUES
(1, 'Mango', 'Food', 250.00, 0, NULL, 'images/mango.jpg', '2026-12-28 14:11:52', NULL, 0),
(2, 'Wireless Headphone', 'Electronics', 1500.00, 0, 'High quality wireless headphone.', NULL, '2026-12-28 15:15:04', '🎧', 1),
(3, 'Smart Watch', 'Electronics', 2200.00, 0, 'Modern smartwatch for daily use.', NULL, '2026-12-28 15:15:04', '⌚', 1),
(4, 'Men\'s T-Shirt', 'Clothing', 650.00, 0, 'Comfortable cotton t-shirt.', NULL, '2026-12-28 15:15:04', '👕', 1),
(5, 'Backpack', 'Clothing', 1200.00, 0, 'Stylish backpack for students.', NULL, '2026-12-28 15:15:04', '🎒', 1),
(6, 'Running Shoes', 'Clothing', 2500.00, 0, 'Comfortable running shoes.', NULL, '2026-12-28 15:15:04', '👟', 1),
(7, 'Smartphone', 'Electronics', 18000.00, 0, 'Modern smartphone.', NULL, '2026-12-28 15:15:04', '📱', 1),
(8, 'Coffee Mug', 'Accessories', 350.00, 0, 'Simple ceramic coffee mug.', NULL, '2026-12-28 15:15:04', '☕', 1),
(9, 'Laptop', 'Electronics', 55000.00, 0, 'Laptop for study and work.', NULL, '2026-12-28 15:15:04', '💻', 1),
(10, 'Iphone 17 pro Max', 'Electronics', 150000.00, 0, NULL, 'images/iphone17.jpg', '2026-12-28 16:46:37', NULL, 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
