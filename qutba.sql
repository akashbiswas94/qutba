-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 22, 2025 at 05:18 AM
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
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `event_date` date DEFAULT NULL,
  `event_time` time DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `banner_image` varchar(255) DEFAULT NULL,
  `created_by` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`sl`, `title`, `description`, `event_date`, `event_time`, `location`, `banner_image`, `created_by`, `created_at`) VALUES
(1, 'National Victory Day Celebration', 'Date: Sunday, 21 December\r\nTime: 4:00 PM – 6:00 PM\r\nLocation: C-301, YourSpace, C- Block, QUT, Kelvin Grove\r\n✨ An Afternoon of Memories & Joy:\r\nWe have curated a programme designed to bring us closer together:\r\nFrom National Anthem & Tribute to Cultural Melodies, then Surprise Events to Refreshments and so on\r\n???? Be Part of the Celebration:\r\nThis event belongs to all of us. We want it to reflect the talent and warmth of our entire community.\r\nHave a suggestion? We’d love to hear your ideas for the programme.\r\nWant to perform? Whether it’s a song, a poem, or a memory you’d like to share, the stage is open to you! Please let us know if you’d like to participate.\r\nWe eagerly look forward to welcoming you (and seeing you in your red and green best!). There is no dress code, we just prefer to see you guys in red & green.', '2025-12-21', '16:00:00', 'C-301, YourSpace, C- Block, QUT, Kelvin Grove', 'event_1766343462.jpg', 'Akash Biswas', '2025-12-21 18:57:42');

-- --------------------------------------------------------

--
-- Table structure for table `faqs`
--

CREATE TABLE `faqs` (
  `sl` int(11) NOT NULL,
  `question` varchar(255) NOT NULL,
  `answer` text NOT NULL,
  `status` int(2) NOT NULL,
  `created_at` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `faqs`
--

INSERT INTO `faqs` (`sl`, `question`, `answer`, `status`, `created_at`) VALUES
(1, 'demo question', 'demo answer\r\n', 1, '2025-12-18'),
(2, 'demo question 2', 'demo answer 2\r\n', 1, '2025-12-18');

-- --------------------------------------------------------

--
-- Table structure for table `gallery`
--

CREATE TABLE `gallery` (
  `id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `uploaded_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `gallery`
--

INSERT INTO `gallery` (`id`, `event_id`, `image_path`, `uploaded_at`) VALUES
(1, 1, '1766343543_about.jpg', '2025-12-21 18:59:03');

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
(2, 12341551, 'Tanmay Singh', '0458820934', 'tanmay@gmail.com', '$2y$10$EX1suR4iOYqpP1R55EqGgudpHEK69GCNCMFcSpGjmuQOX8Ebw8WXK', 2, '2025-11-25', 2, '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`sl`);

--
-- Indexes for table `faqs`
--
ALTER TABLE `faqs`
  ADD PRIMARY KEY (`sl`);

--
-- Indexes for table `gallery`
--
ALTER TABLE `gallery`
  ADD PRIMARY KEY (`id`),
  ADD KEY `event_id` (`event_id`);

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
  MODIFY `sl` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `faqs`
--
ALTER TABLE `faqs`
  MODIFY `sl` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `gallery`
--
ALTER TABLE `gallery`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `qutba_user`
--
ALTER TABLE `qutba_user`
  MODIFY `sl` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `gallery`
--
ALTER TABLE `gallery`
  ADD CONSTRAINT `gallery_ibfk_1` FOREIGN KEY (`event_id`) REFERENCES `events` (`sl`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
