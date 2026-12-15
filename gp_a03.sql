-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 15, 2026 at 04:52 PM
-- Server version: 8.4.3
-- PHP Version: 8.3.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `gp_a03`
--
CREATE DATABASE IF NOT EXISTS `gp_a03` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;
USE `gp_a03`;

-- --------------------------------------------------------

--
-- Table structure for table `discount`
--

DROP TABLE IF EXISTS `discount`;
CREATE TABLE `discount` (
  `discount_id` int NOT NULL,
  `member_discount_rate` decimal(5,2) NOT NULL,
  `quantity_discount_rate` decimal(5,2) NOT NULL,
  `minimum_quantity` int NOT NULL,
  `gift_box_fee` decimal(10,2) NOT NULL,
  `card_surcharge_rate` decimal(5,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `discount`
--

INSERT INTO `discount` (`discount_id`, `member_discount_rate`, `quantity_discount_rate`, `minimum_quantity`, `gift_box_fee`, `card_surcharge_rate`) VALUES
(1, 5.00, 10.00, 5, 4.00, 2.00);

-- --------------------------------------------------------

--
-- Table structure for table `discount_setting`
--

DROP TABLE IF EXISTS `discount_setting`;
CREATE TABLE `discount_setting` (
  `settings_id` int NOT NULL,
  `disc_rate` decimal(5,2) NOT NULL,
  `disc_name` varchar(20) NOT NULL,
  `min_qty` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `login_log`
--

DROP TABLE IF EXISTS `login_log`;
CREATE TABLE `login_log` (
  `login_id` int NOT NULL,
  `attempt_time` datetime NOT NULL,
  `username_entered` varchar(50) NOT NULL,
  `status` enum('success','failed') NOT NULL,
  `failure_reason` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `login_log`
--

INSERT INTO `login_log` (`login_id`, `attempt_time`, `username_entered`, `status`, `failure_reason`) VALUES
(1, '2026-11-30 03:23:32', 'owner', 'failed', 'Wrong password'),
(2, '2026-11-30 03:23:40', 'owner', 'failed', 'Wrong password'),
(3, '2026-11-30 03:59:44', 'owner', 'failed', 'Wrong password'),
(4, '2026-11-30 04:00:26', 'owner', 'success', NULL),
(5, '2026-11-30 04:02:10', 'owner', 'success', NULL),
(6, '2026-11-30 04:27:37', 'owner', 'success', NULL),
(7, '2026-11-30 04:27:57', 'owner', 'success', NULL),
(8, '2026-11-30 04:35:13', 'manager', 'success', NULL),
(9, '2026-11-30 04:35:28', 'manager', 'success', NULL),
(10, '2026-11-30 04:48:15', 'manager', 'success', NULL),
(11, '2026-11-30 05:11:40', 'manager', 'success', NULL),
(12, '2026-11-30 06:20:26', 'manager', 'failed', 'Wrong password'),
(13, '2026-11-30 06:20:35', 'manager', 'success', NULL),
(14, '2026-11-30 06:29:53', 'cashier', 'failed', 'Unknown username'),
(15, '2026-11-30 06:30:00', 'cashier', 'failed', 'Unknown username'),
(16, '2026-11-30 06:30:25', 'cashier1', 'success', NULL),
(17, '2026-11-30 06:30:41', 'cashier1', 'success', NULL),
(18, '2026-11-30 06:52:33', 'cashier1', 'success', NULL),
(19, '2026-11-30 07:21:22', 'cashier1', 'success', NULL),
(20, '2026-11-30 07:31:45', 'cashier1', 'success', NULL),
(21, '2026-11-30 07:33:53', 'cashier1', 'success', NULL),
(22, '2026-11-30 11:59:06', 'cashier1', 'success', NULL),
(23, '2026-11-30 13:24:34', 'cashier1', 'success', NULL),
(24, '2026-11-30 15:42:31', 'cashier2', 'failed', 'Wrong password'),
(25, '2026-11-30 15:42:39', 'cashier2', 'success', NULL),
(26, '2026-11-30 16:17:22', 'cashier2', 'failed', 'Wrong password'),
(27, '2026-11-30 16:17:30', 'cashier2', 'failed', 'Wrong password'),
(28, '2026-11-30 16:18:16', 'cashier2', 'failed', 'Wrong password'),
(29, '2026-11-30 16:18:39', 'cashier2', 'failed', 'Wrong password'),
(30, '2026-11-30 16:20:24', 'cashier1', 'success', NULL),
(31, '2026-11-30 16:22:04', 'cashier3', 'failed', 'Wrong password'),
(32, '2026-11-30 16:22:21', 'cashier3', 'failed', 'Wrong password'),
(33, '2026-11-30 16:22:48', 'owner', 'failed', 'Wrong password'),
(34, '2026-11-30 16:22:57', 'owner', 'failed', 'Wrong password'),
(35, '2026-11-30 16:23:04', 'owner', 'success', NULL),
(36, '2026-11-30 16:23:30', 'owner', 'success', NULL),
(37, '2026-11-30 16:24:10', 'cashier1', 'success', NULL),
(38, '2026-11-30 16:28:16', 'manager', 'success', NULL),
(39, '2026-12-01 04:16:34', 'cashier1', 'success', NULL),
(40, '2026-12-01 04:20:57', 'cashier1', 'success', NULL),
(41, '2026-12-01 04:58:05', 'cashier1', 'success', NULL),
(42, '2026-12-01 05:18:32', 'cashier1', 'success', NULL),
(43, '2026-12-01 08:33:40', 'manager', 'success', NULL),
(44, '2026-12-01 08:47:22', 'manager', 'success', NULL),
(45, '2026-12-01 08:47:32', 'manager', 'success', NULL),
(46, '2026-12-01 08:54:58', 'Ali_cashier', 'failed', 'Inactive account'),
(47, '2026-12-01 08:55:07', 'manager', 'failed', 'Wrong password'),
(48, '2026-12-01 09:03:47', 'manager', 'success', NULL),
(49, '2026-12-01 09:05:01', 'Ali_cashier', 'success', NULL),
(50, '2026-12-01 09:05:18', 'Ali_cashier', 'success', NULL),
(51, '2026-12-01 09:21:58', 'cashier1', 'success', NULL),
(52, '2026-12-01 09:29:46', 'manager', 'success', NULL),
(53, '2026-12-01 09:33:24', 'manager', 'success', NULL),
(54, '2026-12-01 10:15:05', 'cashier1', 'success', NULL),
(55, '2026-12-01 10:26:29', 'manager', 'success', NULL),
(56, '2026-12-01 10:37:26', 'cashier1', 'success', NULL),
(57, '2026-12-01 10:39:20', 'manager1', 'failed', 'Unknown username'),
(58, '2026-12-01 10:39:26', 'manager', 'success', NULL),
(59, '2026-12-01 11:00:17', 'manager', 'success', NULL),
(60, '2026-12-01 11:03:09', 'cashier5', 'success', NULL),
(61, '2026-12-01 11:03:23', 'cashier5', 'success', NULL),
(62, '2026-12-01 12:01:24', 'manager', 'success', NULL),
(63, '2026-12-01 13:19:11', 'manager', 'success', NULL),
(64, '2026-12-01 13:20:41', 'cashier6', 'success', NULL),
(65, '2026-12-01 13:20:57', 'cashier6', 'success', NULL),
(66, '2026-12-01 13:22:35', 'manager', 'success', NULL),
(67, '2026-12-01 13:23:23', 'cashier1', 'success', NULL),
(68, '2026-12-01 13:24:53', 'cashier1', 'success', NULL),
(69, '2026-12-01 13:26:53', 'manager', 'success', NULL),
(70, '2026-12-01 13:28:06', 'cashier1', 'failed', 'Inactive account'),
(71, '2026-12-01 13:28:31', 'manager', 'success', NULL),
(72, '2026-12-01 13:29:54', 'manager', 'success', NULL),
(73, '2026-12-01 13:30:29', 'manager', 'success', NULL),
(74, '2026-12-01 23:06:08', 'manager', 'success', NULL),
(75, '2026-12-01 23:56:29', 'cashier1', 'failed', 'Inactive account'),
(76, '2026-12-01 23:56:46', 'cashier2', 'success', NULL),
(77, '2026-12-02 00:32:41', 'manager', 'success', NULL),
(78, '2026-12-02 03:20:36', 'cashier1', 'failed', 'Inactive account'),
(79, '2026-12-02 03:20:45', 'manager', 'success', NULL),
(80, '2026-12-02 03:21:02', 'cahsier1', 'failed', 'Unknown username'),
(81, '2026-12-02 03:21:10', 'cashier1', 'success', NULL),
(82, '2026-12-02 03:23:10', 'manager', 'success', NULL),
(83, '2026-12-02 03:24:05', 'cashier1', 'success', NULL),
(84, '2026-12-02 04:31:30', 'owner', 'failed', 'Wrong password'),
(85, '2026-12-02 04:31:39', 'owner', 'success', NULL),
(86, '2026-12-02 04:33:19', 'manager', 'success', NULL),
(87, '2026-12-02 04:34:04', 'owner', 'failed', 'Wrong password'),
(88, '2026-12-02 04:34:11', 'owner', 'success', NULL),
(89, '2026-12-02 04:35:32', 'owner', 'success', NULL),
(90, '2026-12-02 04:35:59', 'owner', 'success', NULL),
(91, '2026-12-02 04:36:10', 'owner', 'success', NULL),
(92, '2026-12-02 04:36:23', 'owner', 'success', NULL),
(93, '2026-12-02 04:41:04', 'owner', 'success', NULL),
(94, '2026-12-02 04:43:53', 'owner', 'success', NULL),
(95, '2026-12-02 04:49:33', 'owner', 'success', NULL),
(96, '2026-12-02 05:06:13', 'owner', 'success', NULL),
(97, '2026-12-02 05:07:08', 'manager2', 'success', NULL),
(98, '2026-12-02 05:07:21', 'manager2', 'success', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `member`
--

DROP TABLE IF EXISTS `member`;
CREATE TABLE `member` (
  `member_id` int NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `gender` enum('male','female') NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `birthday` date DEFAULT NULL,
  `registered_by_user_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `member`
--

INSERT INTO `member` (`member_id`, `full_name`, `phone`, `gender`, `email`, `birthday`, `registered_by_user_id`) VALUES
(1, 'Nik Demirel', '01126770509', 'male', 'nikdemiral@gmail.com', '2005-09-01', 3),
(2, 'Faiz Ikram', '01926770509', 'male', 'Faiz@gmail.com', '2007-01-29', 3),
(3, 'Faris Hakim', '01726770509', 'male', 'Faris@gmail.com', '2005-01-01', 3),
(4, 'Adib', '01526770509', 'male', 'adib@gmail.com', '2026-12-02', 9);

-- --------------------------------------------------------

--
-- Table structure for table `product`
--

DROP TABLE IF EXISTS `product`;
CREATE TABLE `product` (
  `product_id` int NOT NULL,
  `product_name` varchar(100) NOT NULL,
  `normal_price` decimal(10,2) NOT NULL,
  `status` enum('active','inacitve') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `product`
--

INSERT INTO `product` (`product_id`, `product_name`, `normal_price`, `status`) VALUES
(1, 'Bun', 3.00, 'active'),
(2, 'Doughnut', 4.00, 'active'),
(3, 'Muffin', 5.00, 'active'),
(4, 'Cake Slice', 8.00, 'active');

-- --------------------------------------------------------

--
-- Table structure for table `sale`
--

DROP TABLE IF EXISTS `sale`;
CREATE TABLE `sale` (
  `sale_id` int NOT NULL,
  `sale_datetime` datetime NOT NULL,
  `cashier_user_id` int NOT NULL,
  `member_id` int DEFAULT NULL,
  `gift_box` tinyint(1) NOT NULL,
  `payment_method` enum('cash','online transfer','credit card') NOT NULL,
  `quantity_discount_rate` decimal(5,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `sale`
--

INSERT INTO `sale` (`sale_id`, `sale_datetime`, `cashier_user_id`, `member_id`, `gift_box`, `payment_method`, `quantity_discount_rate`) VALUES
(1, '2026-12-01 07:26:40', 3, 1, 1, 'credit card', 10.00),
(2, '2026-12-01 07:44:02', 3, 1, 0, 'credit card', 10.00),
(3, '2026-12-01 07:45:35', 3, 2, 0, 'cash', 0.00),
(4, '2026-12-01 07:46:15', 3, 2, 1, 'online transfer', 0.00),
(5, '2026-12-01 07:47:03', 3, NULL, 0, 'cash', 0.00),
(6, '2026-12-01 07:47:24', 3, NULL, 1, 'credit card', 10.00),
(7, '2026-12-01 10:38:02', 3, 3, 1, 'credit card', 8.00),
(8, '2026-12-01 11:05:30', 7, 2, 1, 'credit card', 0.00),
(9, '2026-12-01 11:10:03', 7, NULL, 1, 'credit card', 8.00),
(10, '2026-12-01 13:21:28', 8, NULL, 1, 'credit card', 0.00),
(11, '2026-12-01 13:25:21', 3, NULL, 1, 'credit card', 0.00),
(12, '2026-12-02 03:24:29', 3, 2, 1, 'credit card', 8.00);

-- --------------------------------------------------------

--
-- Table structure for table `sale_item`
--

DROP TABLE IF EXISTS `sale_item`;
CREATE TABLE `sale_item` (
  `sale_item_id` int NOT NULL,
  `sale_id` int NOT NULL,
  `product_id` int NOT NULL,
  `product_name` varchar(100) NOT NULL,
  `unit_price` decimal(10,2) NOT NULL,
  `quantity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `sale_item`
--

INSERT INTO `sale_item` (`sale_item_id`, `sale_id`, `product_id`, `product_name`, `unit_price`, `quantity`) VALUES
(1, 1, 1, 'Bun', 2.85, 10),
(2, 2, 1, 'Bun', 2.85, 2),
(3, 2, 2, 'Doughnut', 3.80, 2),
(4, 2, 3, 'Muffin', 4.75, 2),
(5, 2, 4, 'Cake Slice', 7.60, 4),
(6, 3, 1, 'Bun', 2.85, 2),
(7, 3, 2, 'Doughnut', 3.80, 1),
(8, 3, 3, 'Muffin', 4.75, 1),
(9, 3, 4, 'Cake Slice', 7.60, 2),
(10, 4, 1, 'Bun', 2.85, 2),
(11, 4, 3, 'Muffin', 4.75, 2),
(12, 5, 1, 'Bun', 3.00, 2),
(13, 5, 2, 'Doughnut', 4.00, 1),
(14, 5, 3, 'Muffin', 5.00, 1),
(15, 5, 4, 'Cake Slice', 8.00, 1),
(16, 6, 1, 'Bun', 3.00, 5),
(17, 6, 3, 'Muffin', 5.00, 5),
(18, 7, 1, 'Bun', 2.85, 10),
(19, 8, 1, 'Bun', 2.85, 3),
(20, 8, 2, 'Doughnut', 3.80, 5),
(21, 9, 1, 'Bun', 3.00, 5),
(22, 9, 2, 'Doughnut', 4.00, 5),
(23, 10, 1, 'Bun', 3.00, 3),
(24, 10, 2, 'Doughnut', 4.00, 5),
(25, 11, 1, 'Bun', 3.00, 8),
(26, 12, 1, 'Bun', 2.85, 4),
(27, 12, 2, 'Doughnut', 3.80, 5),
(28, 12, 3, 'Muffin', 4.75, 3);

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

DROP TABLE IF EXISTS `user`;
CREATE TABLE `user` (
  `user_id` int NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `gender` enum('male','female') NOT NULL,
  `birthday` date DEFAULT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('owner','manager','cashier') NOT NULL,
  `status` enum('active','inactive') NOT NULL,
  `is_first_login` tinyint(1) NOT NULL,
  `created_by_user_id` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`user_id`, `full_name`, `phone`, `gender`, `birthday`, `username`, `password`, `role`, `status`, `is_first_login`, `created_by_user_id`) VALUES
(1, 'Haikal', '0123456789', 'male', '2016-07-01', 'owner', '$2y$12$SVZwaSfUWn49S2K2Ft23Gu2/SkuZ7O10vfIuH8Pc0EZ7huyYp2KZe', 'owner', 'active', 0, NULL),
(2, 'Maisarah', '012', 'female', '2016-07-01', 'manager', '$2y$12$e9fdyZztaKIGA9IOEHhQueQC7il6Cm5rq.ktLuijG4sRTp.B/U.EK', 'manager', 'active', 0, 1),
(3, 'Aisyah', '011', 'female', '2016-07-01', 'cashier1', '$2y$12$DKPCBbfnzwr25Qz9lMYKUOy9AJ8sVCpS.ys9Bo86TAazOPdLkc/4.', 'cashier', 'inactive', 0, 2),
(4, 'Abu', '019', 'male', '2016-07-01', 'cashier2', '$2y$12$DKPCBbfnzwr25Qz9lMYKUOy9AJ8sVCpS.ys9Bo86TAazOPdLkc/4.', 'cashier', 'active', 0, 2),
(5, 'Ali', '018', 'male', '2016-07-01', 'cashier3', '$2y$12$DKPCBbfnzwr25Qz9lMYKUOy9AJ8sVCpS.ys9Bo86TAazOPdLkc/4.', 'cashier', 'active', 0, 2),
(6, 'Muhammad Ali', '01326770509', 'male', '2005-02-01', 'Ali_cashier', '$2y$12$qoTcgMlXq5ydXPAeuJZ7dO3iSmdI3FoQwXKLxaQ2Q4D4FHawonzFq', 'cashier', 'active', 0, NULL),
(7, 'Zamil Hakim', '01526770509', 'male', '2026-12-01', 'cashier5', '$2y$12$c8nXbJhCqy.kCkzaxPkJj.qN02Irv7OJ3btapK3ZjJT/01icMug8m', 'cashier', 'active', 0, NULL),
(8, 'Ahmad', '01826770509', 'male', '2026-12-01', 'cashier6', '$2y$12$ERVeAsb9JUwnCDtuqUHGEeADr3NrDFwMEUE0N.kVQjo/B0dv8c.sO', 'cashier', 'active', 0, NULL),
(9, 'Muhammad Hakim', '01526770509', 'male', '2026-12-02', 'manager2', '$2y$12$Py9hLOHj0Npvq9c1V4U0ieOrj4RnotJvHjcGYJUAhhzuIBbQuTII2', 'manager', 'active', 0, 1),
(10, 'Muhammad Iman', '01226770509', 'male', '2026-12-25', 'cashier7', '$2y$12$VvtQzx1p0PcyvXHqF.SZ6OxwcAQky3o7pzGLnK6n5ztzyAFuaP4Gm', 'cashier', 'active', 1, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `discount`
--
ALTER TABLE `discount`
  ADD PRIMARY KEY (`discount_id`);

--
-- Indexes for table `discount_setting`
--
ALTER TABLE `discount_setting`
  ADD PRIMARY KEY (`settings_id`);

--
-- Indexes for table `login_log`
--
ALTER TABLE `login_log`
  ADD PRIMARY KEY (`login_id`);

--
-- Indexes for table `member`
--
ALTER TABLE `member`
  ADD PRIMARY KEY (`member_id`),
  ADD KEY `registered_by_user_id` (`registered_by_user_id`);

--
-- Indexes for table `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`product_id`),
  ADD UNIQUE KEY `product_name` (`product_name`);

--
-- Indexes for table `sale`
--
ALTER TABLE `sale`
  ADD PRIMARY KEY (`sale_id`),
  ADD KEY `cashier_user_id` (`cashier_user_id`),
  ADD KEY `member_id` (`member_id`);

--
-- Indexes for table `sale_item`
--
ALTER TABLE `sale_item`
  ADD PRIMARY KEY (`sale_item_id`),
  ADD KEY `sale_id` (`sale_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD KEY `created_by_user_id` (`created_by_user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `discount`
--
ALTER TABLE `discount`
  MODIFY `discount_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `discount_setting`
--
ALTER TABLE `discount_setting`
  MODIFY `settings_id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `login_log`
--
ALTER TABLE `login_log`
  MODIFY `login_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=99;

--
-- AUTO_INCREMENT for table `member`
--
ALTER TABLE `member`
  MODIFY `member_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `product`
--
ALTER TABLE `product`
  MODIFY `product_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `sale`
--
ALTER TABLE `sale`
  MODIFY `sale_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `sale_item`
--
ALTER TABLE `sale_item`
  MODIFY `sale_item_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `user_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `member`
--
ALTER TABLE `member`
  ADD CONSTRAINT `member_ibfk_1` FOREIGN KEY (`registered_by_user_id`) REFERENCES `user` (`user_id`) ON UPDATE CASCADE;

--
-- Constraints for table `sale`
--
ALTER TABLE `sale`
  ADD CONSTRAINT `sale_ibfk_1` FOREIGN KEY (`cashier_user_id`) REFERENCES `user` (`user_id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `sale_ibfk_2` FOREIGN KEY (`member_id`) REFERENCES `member` (`member_id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `sale_item`
--
ALTER TABLE `sale_item`
  ADD CONSTRAINT `sale_item_ibfk_1` FOREIGN KEY (`sale_id`) REFERENCES `sale` (`sale_id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `sale_item_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `product` (`product_id`) ON UPDATE CASCADE;

--
-- Constraints for table `user`
--
ALTER TABLE `user`
  ADD CONSTRAINT `user_ibfk_1` FOREIGN KEY (`created_by_user_id`) REFERENCES `user` (`user_id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
