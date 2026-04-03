-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 22, 2025 at 02:47 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `vkitchen`
--

-- --------------------------------------------------------

--
-- Table structure for table `recipes`
--

CREATE TABLE `recipes` (
  `rid` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `description` varchar(300) DEFAULT NULL,
  `type` enum('French','Italian','Chinese','Indian','Mexican','Others') NOT NULL,
  `Cookingtime` int(4) DEFAULT NULL,
  `ingredients` varchar(1000) DEFAULT NULL,
  `instructions` varchar(1000) DEFAULT NULL,
  `image` varchar(200) DEFAULT NULL,
  `uid` int(11) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `recipes`
--

INSERT INTO `recipes` (`rid`, `name`, `description`, `type`, `Cookingtime`, `ingredients`, `instructions`, `image`, `uid`) VALUES
(10, 'Tikka Masala', 'A creamy Indian chicken curry packed with spices.', 'Indian', 45, 'Chicken breast, yogurt, garlic, ginger, onion, tomatoes, cream, tikka masala spice blend', '1. Marinate chicken in yogurt and spices.\n2. Sauté onions, garlic, and ginger.\n3. Add tomatoes and cook into a sauce.\n4. Add chicken and simmer.\n5. Stir in cream and serve with rice or naan.', 'https://via.placeholder.com/200x150.png?text=Tikka+Masala', 1),
(11, 'Creamy Chicken Pasta', 'A quick and delicious chicken pasta dish with a creamy garlic sauce.', 'Italian', 30, 'Pasta, chicken breast, garlic, cream, parmesan, olive oil, parsley', '1. Cook pasta until al dente.\n2. Sauté chicken until golden.\n3. Add garlic, cream, and cheese.\n4. Combine with pasta and garnish with parsley.', 'https://via.placeholder.com/200x150.png?text=Chicken+Pasta', 1),
(12, 'Classic Lasagne', 'Layered Italian lasagne with beef ragu, béchamel, and cheese.', 'Italian', 60, 'Lasagne sheets, minced beef, tomato sauce, onion, garlic, béchamel sauce, mozzarella, parmesan', '1. Cook beef with onion and garlic.\n2. Add tomato sauce and simmer.\n3. Layer lasagne with meat, béchamel, and cheese.\n4. Bake until golden and bubbly.', 'https://via.placeholder.com/200x150.png?text=Lasagne', 1);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `uid` int(11) UNSIGNED NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`uid`, `username`, `password`, `email`) VALUES
(1, 'demo_user', '$2y$10$V...SOME_HASHED_STRING\r\n', 'demo@example.com'),
(2, 'testuser', '$2y$10$wzll7KZ0KKr3fyGHkI4s1uZyY0bEeNRy6r6OyKsp3EtcQc8isNjJ2', 'test@example.com');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `recipes`
--
ALTER TABLE `recipes`
  ADD PRIMARY KEY (`rid`),
  ADD KEY `uid` (`uid`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`uid`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `recipes`
--
ALTER TABLE `recipes`
  MODIFY `rid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `uid` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `recipes`
--
ALTER TABLE `recipes`
  ADD CONSTRAINT `recipes_ibfk_1` FOREIGN KEY (`uid`) REFERENCES `users` (`uid`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
