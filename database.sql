-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: mysql_db
-- Generation Time: Dec 10, 2026 at 01:40 PM
-- Server version: 26.10.0
-- PHP Version: 8.3.37

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `dota_shop`
--

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `postcode` varchar(20) NOT NULL,
  `city` varchar(100) NOT NULL,
  `country` varchar(2) NOT NULL,
  `items` json NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `order_number` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int NOT NULL,
  `name` varchar(100) NOT NULL,
  `price` decimal(6,2) NOT NULL,
  `description` text,
  `image` varchar(255) DEFAULT NULL,
  `category` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `price`, `description`, `image`, `category`) VALUES
(1, 'Drow Ranger', 249.99, 'A collectible figure inspired by Drow Ranger, featuring her iconic bow and detailed armor. A great addition to any Dota 2 collection.', 'drow_ranger.png', 'figures'),
(2, 'Frog', 59.99, 'A charming frog figure with golden fans and a playful design. A unique decoration for your desk or gaming setup.', 'frog.png', 'figures'),
(3, 'Shadow Fiend', 349.99, 'A striking Shadow Fiend figure with fiery details and a dark appearance, capturing the mysterious atmosphere of the hero.', 'shadow_fiend.png', 'figures'),
(4, 'Faceless Void', 249.99, 'A collectible figure of Faceless Void, the mysterious master of time. An impressive addition to your gaming collection.', 'faceless_void.png', 'figures'),
(5, 'Tinker', 249.99, 'Inspired by the brilliant inventor Tinker, this figure captures the technological style and mechanical design of the iconic hero.', 'tinker.png', 'figures'),
(6, 'Invoker', 369.99, 'An elegant Invoker figure inspired by the legendary master of magic. A must-have collectible for fans of this powerful hero.', 'invoker.png', 'figures'),
(7, 'Arc Warden', 369.99, 'A mysterious Arc Warden figure inspired by cosmic energy and the unique appearance of the legendary Dota 2 hero.', 'arc_warden.png', 'figures'),
(8, 'Quin of Pain', 369.99, 'A detailed Queen of Pain figure featuring her iconic demonic appearance and elegant design. A striking piece for your collection.', 'quin-of-pain.png', 'figures'),
(9, 'Earthshaker', 369.99, 'An impressive Earthshaker figure inspired by the legendary hero and his iconic totem. A great decoration for any Dota 2 fan.', 'earthshaker.png', 'figures'),
(22, 'Terrorblade Zip-Hoodie', 35.99, 'A stylish zip-up hoodie inspired by Terrorblade. Its dark gaming design makes it a great choice for everyday wear and Dota 2 fans.', 'hoodie-terrorblade.png', 'clothing'),
(23, 'Night Stalker Long-Sleeve', 19.00, 'A long-sleeve shirt inspired by Night Stalker, featuring a mysterious design that reflects the dark atmosphere of the hero.', 'longsleeve-nightstalker.png', 'clothing'),
(24, 'Dota 2 Zip-Hoodie (The International)', 46.99, 'A Dota 2 zip-up hoodie inspired by The International tournament. A great way to show your passion for competitive gaming.', 'hoodie.jpg', 'clothing'),
(25, 'Red-Zip with Emblem Of Aegis', 49.99, 'A red zip-up hoodie featuring the iconic Aegis emblem. Designed for fans who want to celebrate the world of Dota 2.', 'red-zip.png', 'clothing'),
(26, 'Spectre x Phantom Assasin Hoodie', 34.99, 'A gaming hoodie combining the mysterious styles of Spectre and Phantom Assassin. A unique design inspired by two iconic heroes.', 'spectre_x_ph_hoodie.png', 'clothing'),
(27, 'Templar Assasin T-Shirt', 20.99, 'A stylish T-shirt inspired by Templar Assassin. A simple way to bring your favorite Dota 2 hero into your everyday style.', 'templar_assasin_t-shirt.png', 'clothing'),
(28, 'Blink Dagger Keychain', 12.99, 'A keychain inspired by the iconic Blink Dagger item from Dota 2. A small gaming accessory for your keys or backpack.', 'blink-dagger.png', 'accessories'),
(29, 'Keychain with Rune of Gold', 25.99, 'A golden rune-inspired keychain that brings a piece of the Dota 2 universe into your everyday life.', 'gold_keycharm.png', 'accessories'),
(30, 'Phantom-Lancer gaming mousepad', 35.99, 'A gaming mousepad featuring Phantom Lancer artwork. A great way to personalize your desk and gaming setup.', 'pad_phantom_lancer.png', 'accessories'),
(31, 'Dark Willow gaming mousepad', 35.99, 'A gaming mousepad inspired by Dark Willow, featuring a magical design that brings a fantasy atmosphere to your gaming space.', 'pad_dark_willow.png', 'accessories'),
(32, 'Naga-Siren Cup', 20.99, 'A decorative cup inspired by Naga Siren. Enjoy your favorite drink while showing your passion for Dota 2.', 'naga-siren-cup.png', 'accessories'),
(33, 'Terrorblade poster', 15.99, 'A striking Terrorblade poster inspired by the dark and mysterious world of Dota 2. A great decoration for your gaming room.', 'dota2-poster.png', 'accessories');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_number` (`order_number`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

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
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
