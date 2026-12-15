-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 15, 2026 at 10:24 AM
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
-- Database: `verrukkulluk`
--
CREATE DATABASE IF NOT EXISTS `verrukkulluk` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `verrukkulluk`;

-- --------------------------------------------------------

--
-- Table structure for table `dish`
--

CREATE TABLE `dish` (
  `id` int(11) NOT NULL,
  `kitchen_id` int(11) NOT NULL,
  `type_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `date_added` date NOT NULL,
  `title` varchar(50) NOT NULL,
  `short_description` varchar(200) NOT NULL,
  `long_description` text NOT NULL,
  `image` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `dish`
--

INSERT INTO `dish` (`id`, `kitchen_id`, `type_id`, `user_id`, `date_added`, `title`, `short_description`, `long_description`, `image`) VALUES
(1, 1, 4, 1, '2026-12-09', 'Spaghetti pomodoro', 'Classic pasta with tomato sauce', 'Boil the spaghetti. Make a sauce from fresh tomatoes and top with grated cheese.', 'spaghetti.jpg'),
(2, 7, 4, 2, '2026-12-09', 'Dutch mash', 'Potatoes mashed with vegetables', 'Boil the floury potatoes and mash them together with vegetables.', 'stamppot.jpg'),
(3, 3, 6, 1, '2026-12-09', 'Vegan rice bowl', 'Basmati rice with vegetables', 'Cook the basmati rice and serve with stir-fried vegetables.', 'ricebowl.jpg'),
(4, 1, 4, 2, '2026-12-09', 'Cheese tomato bake', 'Baked tomatoes with cheese', 'Slice the tomatoes, top with cheese and bake until golden.', 'tomatobake.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `dish_info`
--

CREATE TABLE `dish_info` (
  `id` int(11) NOT NULL,
  `record_type` char(1) NOT NULL,
  `dish_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `date` date DEFAULT NULL,
  `number` int(11) DEFAULT NULL,
  `text` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `dish_info`
--

INSERT INTO `dish_info` (`id`, `record_type`, `dish_id`, `user_id`, `date`, `number`, `text`) VALUES
(1, 'B', 1, NULL, NULL, 1, 'Boil the spaghetti for 10 minutes.'),
(2, 'B', 1, NULL, NULL, 2, 'Cook the tomatoes into a sauce.'),
(3, 'B', 1, NULL, NULL, 3, 'Mix and top with cheese.'),
(4, 'O', 1, 2, '2026-12-09', NULL, 'Really tasty, will make again!'),
(5, 'W', 1, 2, '2026-12-09', 5, NULL),
(6, 'F', 1, 2, '2026-12-09', NULL, NULL),
(7, 'B', 2, NULL, NULL, 1, 'Boil the potatoes until soft.'),
(8, 'B', 2, NULL, NULL, 2, 'Mash the potatoes together with vegetables.'),
(9, 'W', 2, 1, '2026-12-09', 4, NULL),
(10, 'B', 3, NULL, NULL, 1, 'Cook the basmati rice.'),
(11, 'B', 3, NULL, NULL, 2, 'Stir-fry the vegetables and serve on the rice.'),
(12, 'W', 3, 1, '2026-12-09', 5, NULL),
(13, 'B', 4, NULL, NULL, 1, 'Slice the tomatoes and place them in a dish.'),
(14, 'B', 4, NULL, NULL, 2, 'Top with cheese and bake until golden.'),
(15, 'O', 4, 1, '2026-12-09', NULL, 'Nice and easy.');

-- --------------------------------------------------------

--
-- Table structure for table `groceries`
--

CREATE TABLE `groceries` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `ingredient_id` int(11) NOT NULL,
  `amount` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ingredient`
--

CREATE TABLE `ingredient` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `price` decimal(8,2) NOT NULL,
  `unit` varchar(10) NOT NULL,
  `packaging` int(11) NOT NULL,
  `calories` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ingredient`
--

INSERT INTO `ingredient` (`id`, `name`, `description`, `price`, `unit`, `packaging`, `calories`) VALUES
(1, 'Spaghetti', 'Pasta 500g', 1.49, 'gram', 500, 1750),
(2, 'Tomatoes', 'Fresh tomatoes', 2.19, 'gram', 500, 90),
(3, 'Cheese', 'Grated cheese', 2.99, 'gram', 200, 700),
(4, 'Potatoes', 'Floury potatoes', 1.99, 'kilo', 1, 770),
(5, 'Rice', 'Basmati rice', 2.49, 'gram', 500, 1800);

-- --------------------------------------------------------

--
-- Table structure for table `kitchen_type`
--

CREATE TABLE `kitchen_type` (
  `id` int(11) NOT NULL,
  `record_type` char(1) NOT NULL,
  `description` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kitchen_type`
--

INSERT INTO `kitchen_type` (`id`, `record_type`, `description`) VALUES
(1, 'K', 'Italian'),
(2, 'K', 'American'),
(3, 'K', 'Korean'),
(4, 'T', 'Vegetarian'),
(5, 'T', 'Meat'),
(6, 'T', 'Vegan'),
(7, 'K', 'Dutch');

-- --------------------------------------------------------

--
-- Table structure for table `recipe_line`
--

CREATE TABLE `recipe_line` (
  `id` int(11) NOT NULL,
  `dish_id` int(11) NOT NULL,
  `ingredient_id` int(11) NOT NULL,
  `amount` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `recipe_line`
--

INSERT INTO `recipe_line` (`id`, `dish_id`, `ingredient_id`, `amount`) VALUES
(1, 1, 1, 400),
(2, 1, 2, 400),
(3, 1, 3, 100),
(4, 2, 4, 1),
(5, 3, 5, 300),
(6, 4, 2, 500),
(7, 4, 3, 150);

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `user_name` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `image` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `user_name`, `password`, `email`, `image`) VALUES
(1, 'jelle', 'ww123', 'jelle@example.com', 'jelle.jpg'),
(2, 'harry', 'ww123', 'harry@example.com', 'harry.jpg'),
(3, 'anna', 'ww123', 'anna@example.com', 'anna.jpg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `dish`
--
ALTER TABLE `dish`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_dish_kitchen` (`kitchen_id`),
  ADD KEY `fk_dish_type` (`type_id`),
  ADD KEY `fk_dish_user` (`user_id`);

--
-- Indexes for table `dish_info`
--
ALTER TABLE `dish_info`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_dishinfo_dish` (`dish_id`);

--
-- Indexes for table `groceries`
--
ALTER TABLE `groceries`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_groceries_user_ingredient` (`user_id`,`ingredient_id`),
  ADD KEY `fk_groceries_ingredient` (`ingredient_id`);

--
-- Indexes for table `ingredient`
--
ALTER TABLE `ingredient`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `kitchen_type`
--
ALTER TABLE `kitchen_type`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `recipe_line`
--
ALTER TABLE `recipe_line`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_recipeline_dish` (`dish_id`),
  ADD KEY `fk_recipeline_ingredient` (`ingredient_id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `dish`
--
ALTER TABLE `dish`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `dish_info`
--
ALTER TABLE `dish_info`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `groceries`
--
ALTER TABLE `groceries`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ingredient`
--
ALTER TABLE `ingredient`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `kitchen_type`
--
ALTER TABLE `kitchen_type`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `recipe_line`
--
ALTER TABLE `recipe_line`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `dish`
--
ALTER TABLE `dish`
  ADD CONSTRAINT `fk_dish_kitchen` FOREIGN KEY (`kitchen_id`) REFERENCES `kitchen_type` (`id`),
  ADD CONSTRAINT `fk_dish_type` FOREIGN KEY (`type_id`) REFERENCES `kitchen_type` (`id`),
  ADD CONSTRAINT `fk_dish_user` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`);

--
-- Constraints for table `dish_info`
--
ALTER TABLE `dish_info`
  ADD CONSTRAINT `fk_dishinfo_dish` FOREIGN KEY (`dish_id`) REFERENCES `dish` (`id`);

--
-- Constraints for table `groceries`
--
ALTER TABLE `groceries`
  ADD CONSTRAINT `fk_groceries_ingredient` FOREIGN KEY (`ingredient_id`) REFERENCES `ingredient` (`id`),
  ADD CONSTRAINT `fk_groceries_user` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`);

--
-- Constraints for table `recipe_line`
--
ALTER TABLE `recipe_line`
  ADD CONSTRAINT `fk_recipeline_dish` FOREIGN KEY (`dish_id`) REFERENCES `dish` (`id`),
  ADD CONSTRAINT `fk_recipeline_ingredient` FOREIGN KEY (`ingredient_id`) REFERENCES `ingredient` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
