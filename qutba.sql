-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 07, 2025 at 03:22 PM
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
-- Database: `qutba`
--

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `sl` int(11) NOT NULL,
  `title` text NOT NULL,
  `description` text NOT NULL,
  `event_date` text NOT NULL,
  `event_time` text NOT NULL,
  `location` text NOT NULL,
  `banner_image` text NOT NULL,
  `creation_date` datetime NOT NULL DEFAULT current_timestamp(),
  `created_by` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`sl`, `title`, `description`, `event_date`, `event_time`, `location`, `banner_image`, `creation_date`, `created_by`) VALUES
(1, 'Demo Event', 'Demo Event Description', '2025-11-26', '17:00', 'S-305', 'event_1764054016.png', '2025-11-25 17:00:16', 'Akash Biswas'),
(2, 'Demo Event', 'Demo Event Description', '2025-11-26', '17:00', 'S-305', 'event_1764054072.png', '2025-11-25 17:01:12', 'Akash Biswas');

-- --------------------------------------------------------

--
-- Table structure for table `qutba_user`
--

CREATE TABLE `qutba_user` (
  `sl` int(11) NOT NULL,
  `qut_id` int(8) NOT NULL,
  `full_name` text NOT NULL,
  `contact` text NOT NULL,
  `email` text NOT NULL,
  `password` text NOT NULL,
  `user_type` int(8) NOT NULL,
  `registered` date NOT NULL DEFAULT current_timestamp(),
  `status` int(2) NOT NULL,
  `profile_picture` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `qutba_user`
--

INSERT INTO `qutba_user` (`sl`, `qut_id`, `full_name`, `contact`, `email`, `password`, `user_type`, `registered`, `status`, `profile_picture`) VALUES
(1, 12371661, 'Akash Biswas', '0418346073', 'akashbiswas.dipto@gmail.com', '$2y$10$udR4us0notKfoq8av4l7Wu37OoQkfS0QYmKwzJhN5oG3I.0TzCCLG', 1, '2025-11-23', 2, ''),
(2, 12341551, 'Tanmay Singh', '0458820934', 'tanmay@gmail.com', '$2y$10$EX1suR4iOYqpP1R55EqGgudpHEK69GCNCMFcSpGjmuQOX8Ebw8WXK', 2, '2025-11-25', 1, '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`sl`);

--
-- Indexes for table `qutba_user`
--
ALTER TABLE `qutba_user`
  ADD PRIMARY KEY (`sl`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `sl` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `qutba_user`
--
ALTER TABLE `qutba_user`
  MODIFY `sl` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
