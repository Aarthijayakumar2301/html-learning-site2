-- phpMyAdmin SQL Dump
-- version 4.8.4
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 06, 2025 at 07:16 PM
-- Server version: 10.1.37-MariaDB
-- PHP Version: 5.6.39

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bookstore`
--

-- --------------------------------------------------------

--
-- Table structure for table `books`
--

CREATE TABLE `books` (
  `id` int(11) NOT NULL,
  `title` varchar(150) DEFAULT NULL,
  `author` varchar(100) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`id`, `title`, `author`, `price`, `image`, `category_id`) VALUES
(1, 'Harry Potter', 'J.K. Rowling', '399.00', 'harry.jpg', 1),
(2, 'Clean Code', 'Robert C. Martin', '550.00', 'clean_code.jpg', 2),
(3, 'Atomic Habits', 'James Clear', '299.00', 'atomic.jpg', 3),
(12, 'Learning PHP, MySQL & JavaScript', 'Robin Nixon', '599.00', 'php_mysql_js.jpg', 4),
(13, 'HTML and CSS: Design and Build Websites', 'Jon Duckett', '499.00', 'html_css.jpg', 4),
(14, 'Eloquent JavaScript', NULL, '649.00', 'eloquent_js.jpg', 4),
(15, 'Modern Web Development with React', NULL, '699.00', 'react_dev.jpg', 4),
(16, 'JavaScript: The Good Parts', 'Douglas Crockford', '450.00', 'js_good_parts.jpg', 4),
(17, 'Node.js Design Patterns', NULL, '750.00', 'nodejs_patterns.jpg', 4),
(18, 'Computer Networking: A Top-Down Approach', 'James F. Kurose, Keith W. Ross', '820.00', 'top_down_approach.jpg', 5),
(19, 'Data and Computer Communications', 'Behrouz A. Forouzan', '765.00', 'data_comms.jpg', 5),
(20, 'Computer Networks by Andrew S. Tanenbaum', 'Andrew S. Tanenbaum, David J. Wetherall', '799.00', 'tanenbaum_networks.jpg', 5),
(21, 'Network Security Essentials', 'William Stallings', '630.00', 'network_security.jpg', 5),
(22, 'Guide to Networking Essentials', 'Jeffrey S. Beasley, Piyasat Nilkaew', '550.00', 'networking_essentials.jpg', 5),
(23, 'Fundamentals of Network Security', 'Gert De Laet, Gert Schauwers', '720.00', 'network_security_fundamentals.jpg', 5);

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`) VALUES
(1, 'Fiction'),
(2, 'Technology'),
(3, 'Self Help'),
(4, 'Web Technologies'),
(5, 'Computer Networks');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`) VALUES
(1, 'admin', 'admin', '$2y$10$qb08MrwvqjTL3v5qS7N66O98ZVbVsNvIcWnqzS3bKZxteO9tZtuKK'),
(3, 'anu', 'abc@gmail.com', '$2y$10$jzB2mKgoZSxmL2pDMV8bpeEDTG2dugGCQ8Gqw3exFQkVFf1WjSPtm');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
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
-- AUTO_INCREMENT for table `books`
--
ALTER TABLE `books`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `books`
--
ALTER TABLE `books`
  ADD CONSTRAINT `books_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
