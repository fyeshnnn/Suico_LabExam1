-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 09, 2025 at 05:58 PM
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
-- Database: `suico_labexam1`
--

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` varchar(50) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `middle_name` varchar(100) DEFAULT NULL,
  `last_name` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `course` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `first_name`, `middle_name`, `last_name`, `email`, `course`, `created_at`, `updated_at`) VALUES
('S001', 'Himeko', NULL, 'Murata', 'himeko@hsr.com', 'Astronomy', '2025-09-09 15:38:35', '2025-09-09 15:38:35'),
('S002', 'Kafka', NULL, 'Hunter', 'kafka@hsr.com', 'Psychology', '2025-09-09 15:38:35', '2025-09-09 15:38:35'),
('S003', 'Black', NULL, 'Swan', 'blackswan@hsr.com', 'Literature', '2025-09-09 15:38:35', '2025-09-09 15:38:35'),
('S004', 'Acheron', NULL, 'Raiden', 'acheron@hsr.com', 'Philosophy', '2025-09-09 15:38:35', '2025-09-09 15:38:35'),
('S006', 'Yae', NULL, 'Miko', 'yae@genshin.com', 'Cultural Arts', '2025-09-09 15:37:44', '2025-09-09 15:37:44'),
('S007', 'Rumi', NULL, 'Huntrix', 'rumi@kdh.com', 'Music', '2025-09-09 15:40:55', '2025-09-09 15:40:55'),
('S008', 'Mira', NULL, 'Huntrix', 'mira@kdh.com', 'Dance', '2025-09-09 15:40:55', '2025-09-09 15:40:55'),
('S009', 'Zoey', NULL, 'Huntrix', 'zoey@kdh.com', 'Performing Arts', '2025-09-09 15:40:55', '2025-09-09 15:40:55'),
('S010', 'Kagura', '', 'Onmyouji', 'kagura@mlbb.com', 'Magic Arts I', '2025-09-09 15:52:43', '2025-09-09 15:53:19');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` varchar(50) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `middle_name` varchar(100) DEFAULT NULL,
  `last_name` varchar(100) NOT NULL,
  `course` varchar(100) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','student') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `first_name`, `middle_name`, `last_name`, `course`, `email`, `password`, `role`, `created_at`, `updated_at`) VALUES
('', 'Hanabi', '', 'Scarlet', NULL, 'hanabi@mlbb.com', '$2y$10$Rl2FgFaFjGqvDu0BYpBnzO/fNFl1AvvJOk7VlCU3V56obT/fCtjI6', 'admin', '2025-09-09 15:53:05', '2025-09-09 15:53:05'),
('S010', 'Kagura', '', 'Onmyouji', 'Magic Arts I', 'kagura@mlbb.com', '$2y$10$fbmhlsxOBED/6gKePxpn4.q.3AhnzODMwiaZLAbPb/1DmbMKcZwkC', 'student', '2025-09-09 15:52:43', '2025-09-09 15:53:19');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
