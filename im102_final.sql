-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 02, 2026 at 07:32 AM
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
-- Database: `im102_final`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`) VALUES
(1, 'Canned Goods'),
(2, 'Instant Noodles & Pasta'),
(3, 'Beverages'),
(4, 'Snacks & Junk Food'),
(5, 'Condiments & Sauces'),
(6, 'Personal Care'),
(7, 'Laundry & Cleaning'),
(8, 'Bread & Biscuits'),
(9, 'Dairy & Eggs'),
(10, 'Candies & Sweets');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `supplier_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `price`, `stock`, `category_id`, `supplier_id`, `created_at`) VALUES
(1, 'Lucky Me Pancit Canton', 'Original flavor instant noodles', 14.00, 150, 2, 5, '2026-06-29 11:34:38'),
(2, 'Maggi Magic Sarap', '8g sachet all-in-one seasoning', 5.00, 300, 5, 2, '2026-06-29 11:34:38'),
(3, 'Milo 3-in-1', 'Chocolate malt drink sachet', 12.00, 200, 3, 2, '2026-06-29 11:34:38'),
(4, 'Nescafe 3-in-1', 'Original blend coffee sachet', 10.00, 250, 3, 2, '2026-06-29 11:34:38'),
(5, 'Boy Bawang Cornick', 'Garlic flavor corn snack 100g', 20.00, 80, 4, 4, '2026-06-29 11:34:38'),
(6, 'Pik-Nik Shoestring Potatoes', 'Original salted potato sticks', 18.00, 60, 4, 4, '2026-06-29 11:34:38'),
(7, 'Argentina Corned Beef', '150g canned corned beef', 45.00, 90, 1, 3, '2026-06-29 11:34:38'),
(8, 'Ligo Sardines in Tomato Sauce', '155g canned sardines', 22.00, 120, 1, 3, '2026-06-29 11:34:38'),
(9, 'Surf Powder Detergent', '55g sachet laundry detergent', 8.00, 180, 7, 1, '2026-06-29 11:34:38'),
(10, 'Safeguard Bar Soap', 'White 60g bath soap', 22.00, 100, 6, 1, '2026-06-29 11:34:38'),
(11, 'Head & Shoulders Shampoo', '12ml sachet dandruff shampoo', 9.00, 150, 6, 1, '2026-06-29 11:34:38'),
(12, 'Eden Cheese', '165g processed cheese loaf', 55.00, 40, 9, 2, '2026-06-29 11:34:38'),
(13, 'Skyflakes Crackers', '10-piece individually packed crackers', 12.00, 100, 8, 4, '2026-06-29 11:34:38'),
(14, 'White Rabbit Candy', 'Milk candy 100g pack', 25.00, 70, 10, 4, '2026-06-29 11:34:38'),
(15, 'Coke Mismo 250ml', 'Regular Coca-Cola small bottle', 18.00, 10, 3, 3, '2026-06-29 11:34:38'),
(16, 'Chippy BBQ', 'Barbecue flavored corn chips 110g', 20.00, 55, 4, 4, '2026-06-29 11:34:38'),
(17, 'Purefoods Liver Spread', '85g liver spread in can', 28.00, 60, 1, 3, '2026-06-29 11:34:38'),
(18, 'Colgate Toothpaste', '50ml toothpaste tube', 35.00, 75, 6, 1, '2026-06-29 11:34:38'),
(19, 'Tide Liquid Detergent', '65ml sachet liquid detergent', 10.00, 140, 7, 1, '2026-06-29 11:34:38'),
(20, 'Rebisco Sandwich Cookies', 'Cream-filled sandwich cookies 10pcs', 15.00, 90, 8, 4, '2026-06-29 11:34:38');

-- --------------------------------------------------------

--
-- Table structure for table `suppliers`
--

CREATE TABLE `suppliers` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `contact_person` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `suppliers`
--

INSERT INTO `suppliers` (`id`, `name`, `contact_person`, `phone`) VALUES
(1, 'Unilever Philippines', 'Mang Totoy', '0912-111-2222'),
(2, 'Nestle Philippines', 'Aling Cita', '0917-222-3333'),
(3, 'San Miguel Foods', 'Kuya Rodel', '0918-333-4444'),
(4, 'Universal Robina Corp', 'Ate Belen', '0922-444-5555'),
(5, 'Monde Nissin', 'Mang Pedring', '0933-555-6666'),
(6, 'Rebisco Inc', 'Nang Lolit', '0944-666-7777'),
(7, 'Procter and Gamble PH', 'Mang Erning', '0955-777-8888'),
(8, 'Colgate Palmolive PH', 'Ate Girlie', '0966-888-9999'),
(9, 'Del Monte Philippines', 'Kuya Bong', '0977-999-0000'),
(10, 'Century Pacific Food', 'Mang Rudy', '0988-000-1111');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` varchar(20) NOT NULL DEFAULT 'staff'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password_hash`, `role`) VALUES
(11, 'admin', 'admin@gmail.com', '$2y$10$Z.JZBkgBWnWDyGh/qRnjOO2FwAu3I9G.h9Ml..S2zmbjBHdzS98W2', 'admin'),
(12, 'staff', 'staff@gmail.com', '$2y$10$zvaW.yR2bQ5W0ns8j6kCQ.GJ7MLtAFxD4jWB/ri87mbaBhQA/FccG', 'staff'),
(13, 'jydhan', 'jydhan@gmail.com', '$2y$10$P4t25eX.bTJElnpW3qpL9.p0txBt6zy5.sDJQSx147K2836rT.l/i', 'admin'),
(14, 'tae', 'tae@gmail.com', '$2y$10$EFWq4u4nG7IUag15rm8mzemBc/LnU8QoDhOIqwdR6D9iH3Pc69VfS', 'admin'),
(15, 'maloi', 'maloi@gmail.com', '$2y$10$0kuiFPcUDkIZMUKcHFvjnuLGtnoyu2fVnkPw/fwOdBEeV6u3FwwFC', 'admin'),
(16, 'varf', 'varf@gmail.com', '$2y$10$rnwtoMs8lvpb9/zPGAa6l.Z/PeHsJGU7hzS7EQeBYFQm.WjZIsPR.', 'staff'),
(17, 'spc', 'spc@gmail.com', '$2y$10$khfJIBmQb7Jq.2./4wKJ9ul8wIigKNBPPMYA4gtFzM0AClrbp0fn2', 'staff'),
(18, 'jollibee', 'jollibee@gmail.com', '$2y$10$SDtK.6cG1ZARC/X/hVq9l.6dD.O8H0e17cP38czUX6ea/vs3kN05y', 'admin'),
(19, 'secret', 'secret@gmail.com', '$2y$10$GSUZgodytHB.MBaawHlJn.uishZjyYx.f7EQs0k7bH/9XO.HykhSK', 'staff'),
(20, 'test', 'test@gmail.com', '$2y$10$VS6TOSXd4SHZm.6zBQmkf.AKB/.JGrdO5s4LfWksP9pdEmK8yi2s2', 'staff');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`),
  ADD KEY `supplier_id` (`supplier_id`);

--
-- Indexes for table `suppliers`
--
ALTER TABLE `suppliers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `suppliers`
--
ALTER TABLE `suppliers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`),
  ADD CONSTRAINT `products_ibfk_2` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
