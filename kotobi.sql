-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 16, 2026 at 06:25 PM
-- Server version: 10.11.19-MariaDB
-- PHP Version: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `kotobi`
--

-- --------------------------------------------------------

--
-- Table structure for table `books`
--

CREATE TABLE `books` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `author` varchar(100) DEFAULT NULL,
  `price` decimal(8,2) NOT NULL DEFAULT 0.00,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` enum('available','pending','sold') DEFAULT 'available',
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`id`, `user_id`, `category_id`, `title`, `author`, `price`, `description`, `image`, `status`, `created_at`) VALUES
(7, 10, 1, 'Clean Code', 'Robert C. Martin', 250.00, NULL, NULL, 'available', '2026-12-15 19:23:07'),
(8, 10, 1, 'The Pragmatic Programmer', 'David Thomas', 300.00, NULL, NULL, 'available', '2026-12-15 19:23:36'),
(9, 10, 1, 'JavaScript: The Good Parts', 'Douglas Crockford', 400.00, NULL, NULL, 'available', '2026-12-15 19:23:57'),
(10, 10, 1, 'Learning PHP, MySQL & JavaScript', 'Robin Nixon', 280.00, NULL, NULL, 'available', '2026-12-15 19:24:43'),
(11, 10, 1, 'Head First Java', 'Kathy Sierra', 120.00, NULL, NULL, 'available', '2026-12-15 19:25:36'),
(12, 10, 2, 'Discrete Mathematics', 'Kenneth Rosen', 350.00, NULL, NULL, 'available', '2026-12-15 19:26:38'),
(13, 10, 2, 'Introduction to Probability', 'Dimitri P. Bertsekas', 350.00, NULL, NULL, 'available', '2026-12-15 19:27:24'),
(14, 10, 2, 'Engineering Mathematics', 'K. A. Stroud', 248.00, NULL, NULL, 'available', '2026-12-15 19:28:00'),
(15, 10, 2, 'Discrete Mathematics', 'Kenneth Rosen', 300.00, NULL, NULL, 'available', '2026-12-15 19:28:29'),
(16, 10, 3, 'University Physics', 'Hugh D. Young', 10001.00, NULL, NULL, 'available', '2026-12-15 19:29:08'),
(17, 10, 3, 'Physics for Scientists and Engineers', 'Quibusdam ut necessi', 380.00, NULL, NULL, 'available', '2026-12-15 19:29:35');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`) VALUES
(1, 'برمجة'),
(2, 'رياضيات'),
(3, 'فيزياء'),
(4, 'شبكات');

-- --------------------------------------------------------

--
-- Table structure for table `requests`
--

CREATE TABLE `requests` (
  `id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `buyer_id` int(11) NOT NULL,
  `message` text DEFAULT NULL,
  `status` enum('pending','accepted','rejected') DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `reviewer_id` int(11) NOT NULL,
  `rating` tinyint(4) NOT NULL,
  `comment` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `role` enum('user','admin') NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `phone`, `created_at`, `role`) VALUES
(1, 'Abdullah Mahmoud', 'bobypyluz@mailinator.com', '$2y$12$GJdyzoFHotoBnMmEEUHs0OUQ9s2NsmtDUPj6XF5M/XC1i.o1wFucG', NULL, '2026-12-07 15:17:28', 'user'),
(5, 'yasmin_2007', 'yasmin_2007@gmail.com', '$2y$12$GAJMH9I5V6N7ltmKvKseXOx3KUn6HV1sNQ7acNNXrm541tOIPy6si', NULL, '2026-12-07 15:24:11', 'user'),
(6, 'Abdullah Mahmoud', 'Abdullah@gmail.com555', '$2y$12$ZRmY1DQy0RjjPFS5xu3D2ORAU79bd88Qlod7vp0Kdb.a1UcwtHoP2', NULL, '2026-12-08 06:29:44', 'user'),
(7, 'mohamed', 'mohamed@gmail.com5555', '$2y$12$eMP6C3KZ4AIhafNGyGewmeWi0.XCPKwlVzeS3zW3UwSWIRiTjRtze', NULL, '2026-12-08 06:35:27', 'user'),
(8, 'Harding Avila', 'tupagejyku@mailinator.com', '$2y$12$8ZX8o11RN59Wp9Zc2s272OY9tu0HZrP6NZP6XBRcCepN3WFkB67BW', NULL, '2026-12-08 06:38:10', 'user'),
(9, 'Eaton Mayo', 'vinunuku@mailinator.com', '$2y$12$qQiSlqzp9o5Ww2U7TbR4Yucihd8wdcBOxqUFkezlT2EWKi5ox7NCG', NULL, '2026-12-08 13:43:00', 'user'),
(10, 'Abdullah Mahmoud', 'abdullah.codecanvas@gmail.com', '$2y$12$lUgkiy/Zw.tU6B2D7BjRsuHf/JVRKNjopA5nCbWxfdSIF4pmfqusC', NULL, '2026-12-15 19:20:05', 'admin');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `requests`
--
ALTER TABLE `requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `book_id` (`book_id`),
  ADD KEY `buyer_id` (`buyer_id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `book_id` (`book_id`),
  ADD KEY `reviewer_id` (`reviewer_id`);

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
-- AUTO_INCREMENT for table `books`
--
ALTER TABLE `books`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `requests`
--
ALTER TABLE `requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `books`
--
ALTER TABLE `books`
  ADD CONSTRAINT `books_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `books_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`);

--
-- Constraints for table `requests`
--
ALTER TABLE `requests`
  ADD CONSTRAINT `requests_ibfk_1` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `requests_ibfk_2` FOREIGN KEY (`buyer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`reviewer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
