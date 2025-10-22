-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 14, 2024 at 12:41 PM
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
-- Database: `repository_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `favorites`
--

CREATE TABLE `favorites` (
  `id` int(11) NOT NULL,
  `video_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `favorites`
--

INSERT INTO `favorites` (`id`, `video_id`, `user_id`, `created_at`) VALUES
(15, 71, NULL, '2024-02-06 16:14:16'),
(16, 70, NULL, '2024-02-06 16:14:20'),
(0, 3, NULL, '2024-02-07 07:53:55'),
(0, 5, NULL, '2024-02-08 00:26:48');

-- --------------------------------------------------------

--
-- Table structure for table `grade_levels`
--

CREATE TABLE `grade_levels` (
  `grade_id` int(11) NOT NULL,
  `grade_name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `quiz_scores`
--

CREATE TABLE `quiz_scores` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `video_id` int(11) DEFAULT NULL,
  `score` int(11) DEFAULT NULL,
  `quiz_answers` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `quiz_tb`
--

CREATE TABLE `quiz_tb` (
  `quiz_id` int(11) NOT NULL,
  `video_id` int(11) DEFAULT NULL,
  `question` text DEFAULT NULL,
  `option_a` text DEFAULT NULL,
  `option_b` text DEFAULT NULL,
  `option_c` text DEFAULT NULL,
  `correct_option` char(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `quiz_tb`
--

INSERT INTO `quiz_tb` (`quiz_id`, `video_id`, `question`, `option_a`, `option_b`, `option_c`, `correct_option`) VALUES
(101, 70, 'mk', 'fsd', '3', 'r', 'A'),
(102, 70, '', '', '', '', 'A'),
(103, 70, '', '', '', '', 'A'),
(104, 70, '', '', '', '', 'A'),
(105, 70, '', '', '', '', 'A'),
(106, 70, '', '', '', '', 'A'),
(107, 70, '', '', '', '', 'A'),
(108, 70, '', '', '', '', 'A'),
(109, 70, '', '', '', '', 'A'),
(110, 70, '', '', '', '', 'A'),
(111, 0, 'sad', 'sd', 'ds', 'sda', 'A'),
(112, 0, '', '', '', '', 'A'),
(113, 0, '', '', '', '', 'A'),
(114, 0, '', '', '', '', 'A'),
(115, 0, '', '', '', '', 'A'),
(116, 0, '', '', '', '', 'A'),
(117, 0, '', '', '', '', 'A'),
(118, 0, '', '', '', '', 'A'),
(119, 0, '', '', '', '', 'A'),
(120, 0, '', '', '', '', 'A'),
(121, 1, 'wda', 'asd', 'd', 'sd', 'A'),
(122, 1, '', '', '', '', 'A'),
(123, 1, '', '', '', '', 'A'),
(124, 1, '', '', '', '', 'A'),
(125, 1, '', '', '', '', 'A'),
(126, 1, '', '', '', '', 'A'),
(127, 1, '', '', '', '', 'A'),
(128, 1, '', '', '', '', 'A'),
(129, 1, '', '', '', '', 'A'),
(130, 1, '', '', '', '', 'A'),
(131, 1, 'sadad', 'd', 'ds', 'sd', 'B'),
(132, 1, 'sda', 'd', 'ds', 'sd', 'B'),
(133, 1, '', '', '', '', 'A'),
(134, 1, '', '', '', '', 'A'),
(135, 1, '', '', '', '', 'A'),
(136, 1, '', '', '', '', 'A'),
(137, 1, '', '', '', '', 'A'),
(138, 1, '', '', '', '', 'A'),
(139, 1, '', '', '', '', 'A'),
(140, 1, '', '', '', '', 'A'),
(141, 1, 'asd', 'sd', 'ds', 'sd', 'B'),
(142, 1, 'dsa', 'ds', 'ds', 'sd', 'B'),
(143, 1, '', '', '', '', 'A'),
(144, 1, '', '', '', '', 'A'),
(145, 1, '', '', '', '', 'A'),
(146, 1, '', '', '', '', 'A'),
(147, 1, '', '', '', '', 'A'),
(148, 1, '', '', '', '', 'A'),
(149, 1, '', '', '', '', 'A'),
(150, 1, '', '', '', '', 'A'),
(151, 1, '', '', '', '', 'A'),
(152, 1, '', '', '', '', 'A'),
(153, 1, '', '', '', '', 'A'),
(154, 1, '', '', '', '', 'A'),
(155, 1, '', '', '', '', 'A'),
(156, 1, '', '', '', '', 'A'),
(157, 1, '', '', '', '', 'A'),
(158, 1, '', '', '', '', 'A'),
(159, 1, '', '', '', '', 'A'),
(160, 1, '', '', '', '', 'A'),
(161, 3, '112', '112', '211', '3', 'B'),
(162, 3, '213321', '2331', '23', '321', 'B'),
(163, 3, '', '', '', '', 'A'),
(164, 3, '', '', '', '', 'A'),
(165, 3, '', '', '', '', 'A'),
(166, 3, '', '', '', '', 'A'),
(167, 3, '', '', '', '', 'A'),
(168, 3, '', '', '', '', 'A'),
(169, 3, '', '', '', '', 'A'),
(170, 3, '', '', '', '', 'A'),
(171, 4, '3423', '545', '6', '5', 'B'),
(172, 4, '867', '45', '453', '54', 'B'),
(173, 4, '', '', '', '', 'A'),
(174, 4, '', '', '', '', 'A'),
(175, 4, '', '', '', '', 'A'),
(176, 4, '', '', '', '', 'A'),
(177, 4, '', '', '', '', 'A'),
(178, 4, '', '', '', '', 'A'),
(179, 4, '', '', '', '', 'A'),
(180, 4, '', '', '', '', 'A'),
(181, 7, 'what is biology?', '1', '2', '3', 'B'),
(182, 7, '', '', '', '', 'A'),
(183, 7, '', '', '', '', 'A'),
(184, 7, '', '', '', '', 'A'),
(185, 7, '', '', '', '', 'A'),
(186, 7, '', '', '', '', 'A'),
(187, 7, '', '', '', '', 'A'),
(188, 7, '', '', '', '', 'A'),
(189, 7, '', '', '', '', 'A'),
(190, 7, '', '', '', '', 'A');

-- --------------------------------------------------------

--
-- Table structure for table `strands_tb`
--

CREATE TABLE `strands_tb` (
  `strand_id` int(11) NOT NULL,
  `strand_name` varchar(255) NOT NULL,
  `grade_level` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `strands_tb`
--

INSERT INTO `strands_tb` (`strand_id`, `strand_name`, `grade_level`) VALUES
(15, 'HUMSS', 0),
(17, 'ABM', 0),
(18, 'STEM', 0);

-- --------------------------------------------------------

--
-- Table structure for table `subjects_tb`
--

CREATE TABLE `subjects_tb` (
  `subject_id` int(11) NOT NULL,
  `subject_name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `subjects_tb`
--

INSERT INTO `subjects_tb` (`subject_id`, `subject_name`) VALUES
(18, 'Physics'),
(20, 'Solidarity and Citizenship'),
(21, 'Community Engagement'),
(23, 'Earth Science'),
(24, 'Business Math'),
(25, 'Biology');

-- --------------------------------------------------------

--
-- Table structure for table `tags_tb`
--

CREATE TABLE `tags_tb` (
  `tag_id` int(11) NOT NULL,
  `tag_name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tags_tb`
--

INSERT INTO `tags_tb` (`tag_id`, `tag_name`) VALUES
(1, '#tawa'),
(2, 'gagu'),
(3, 'swimming'),
(4, 'swim'),
(5, 'comsci'),
(6, 'secret'),
(7, 'herzon-bading'),
(8, 'herzon'),
(9, 'bading'),
(10, 'herzon bading'),
(11, 'bscs'),
(12, 'tanginamo darrem'),
(13, 'fish'),
(14, 'isda'),
(15, 'water'),
(16, 'langoy'),
(17, 'Physics'),
(18, 'Albert Einstein'),
(19, 'grade11'),
(20, 'Earth'),
(21, 'World'),
(22, 'Atmosphere'),
(23, 'bio'),
(24, '11'),
(25, 'cell'),
(26, 'g11'),
(27, 'albert'),
(28, 'sddsaad'),
(29, 'ds'),
(30, 'a'),
(31, 'biology');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(225) NOT NULL,
  `user_type` varchar(255) NOT NULL,
  `quiz_score` int(11) DEFAULT 0,
  `status` varchar(10) NOT NULL DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `name`, `username`, `email`, `password`, `user_type`, `quiz_score`, `status`) VALUES
(33, '', 'charles0123', 'charlesdave01@gmail.com', '$2y$10$Gx7M0IAfV.5ALzW7PqBVJOz3OlsdMkNGSnYAhLj0vXI2kLz6IEpZK', 'admin', 0, 'active'),
(34, 'darrem', 'DANrrem', 'darremg@gmail.com', '$2y$10$5qbMImgR22rnPpFqpayK2ePhRlHSo2oKQwSkARLrCZ8VV7F9Ih7D2', 'student', 0, 'active'),
(35, '', 'charles123', 'charlesdave0123@gmail.com', '$2y$10$5XQXUJAGdx/3w1J4vVKIR.091fNQPm2yPjKPO7rnvG.FggAZ82SOe', 'admin', 0, 'active'),
(36, 'Charles Dave Arevalo', 'charles01234', 'charlesdave01234@gmail.com', '$2y$10$fjt.7aTY64kPNMTxz9vhL.UNe8sZgdf6hvSNcyuHST4gkJOPI8VU2', 'student', 0, 'active'),
(40, 'elio', 'elio10', 'elio@gmail.com', '$2y$10$zdcw6F9EU0vZHWg/k.HFx.51DVGUx.VY2lIcNght5Q2GWc3NVn.Tu', 'student', 0, 'active'),
(41, 'teacher', 'teacher1', 'teacher1@gmail.com', '$2y$10$1OjLH8RoaFsI2ZrdsMwweeIybmc2LCUrCvstOM7ahZZSLLdv.pOu.', 'Teacher', 0, 'active'),
(42, 'arevalo dave', 'arevalo00001', 'arevalo01234@gmail.com', '$2y$10$5MZMQEv6cWOCyxy5XHRxt.CBs3paFu.oMSgsoDPFNsPO5Ka7.2Yu.', 'student', 0, 'active'),
(43, 'Charisse Mae', 'charisse091002', 'charissemae10@gmail.com', '$2y$10$gxrbyuSocrsWcBY6GaHrpeXh/bG1k0RAxhbnSTlPR/wbfMC4LMIAy', 'student', 0, 'active'),
(44, 'teacher2', 'teacher2', 'teacher2@gmail.com', '$2y$10$YYm2/3Kgh37STz2.MmyfIuK999rwsR3ZqcAQC6Dw.nyQSFdOMAxAa', 'Teacher', 0, 'active'),
(45, 'rey', 'rey01', 'rey01@gmail.com', '$2y$10$UmSxrYfOCgBWgeX4sIqR6uPA2z65QTzxkDVM.5Db3UVmrQ/pnd.i2', 'student', 0, 'active');

-- --------------------------------------------------------

--
-- Table structure for table `user_favorites`
--

CREATE TABLE `user_favorites` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `video_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_favorites`
--

INSERT INTO `user_favorites` (`id`, `user_id`, `video_id`, `created_at`) VALUES
(3, NULL, 72, '2024-02-06 15:40:16'),
(4, NULL, 72, '2024-02-06 15:40:20'),
(5, NULL, 72, '2024-02-06 15:40:24'),
(6, NULL, 70, '2024-02-06 15:43:53'),
(7, NULL, 70, '2024-02-06 15:44:00'),
(8, NULL, 70, '2024-02-06 15:46:19'),
(9, NULL, 73, '2024-02-06 15:47:51');

-- --------------------------------------------------------

--
-- Table structure for table `user_quiz_answers`
--

CREATE TABLE `user_quiz_answers` (
  `user_id` int(11) NOT NULL,
  `video_id` int(11) NOT NULL,
  `question_id` int(11) NOT NULL,
  `question_number` int(11) DEFAULT NULL,
  `selected_answer` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `video_stats`
--

CREATE TABLE `video_stats` (
  `id` int(11) NOT NULL,
  `video_id` int(11) DEFAULT NULL,
  `views` int(11) DEFAULT 0,
  `favorites` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `video_tags`
--

CREATE TABLE `video_tags` (
  `video_id` int(11) NOT NULL,
  `tag_id` int(11) NOT NULL,
  `tag_name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `video_tags`
--

INSERT INTO `video_tags` (`video_id`, `tag_id`, `tag_name`) VALUES
(0, 17, ''),
(0, 18, ''),
(0, 19, ''),
(1, 20, ''),
(1, 21, ''),
(1, 22, ''),
(3, 17, ''),
(3, 18, ''),
(3, 19, ''),
(4, 17, ''),
(4, 18, ''),
(4, 19, ''),
(5, 20, ''),
(5, 21, ''),
(5, 22, ''),
(7, 31, ''),
(71, 30, ''),
(72, 28, ''),
(72, 29, '');

-- --------------------------------------------------------

--
-- Table structure for table `video_tb`
--

CREATE TABLE `video_tb` (
  `video_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `location` varchar(255) NOT NULL,
  `subject_name` varchar(255) NOT NULL,
  `grade_level` int(11) DEFAULT NULL,
  `strand` varchar(255) DEFAULT NULL,
  `subject_id` int(11) DEFAULT NULL,
  `strand_id` int(11) DEFAULT NULL,
  `grade_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `video_tb`
--

INSERT INTO `video_tb` (`video_id`, `name`, `description`, `location`, `subject_name`, `grade_level`, `strand`, `subject_id`, `strand_id`, `grade_id`) VALUES
(1, 'Earth Science.mp4', NULL, 'uploads/STEM/Earth Science.mp4', 'Earth Science', NULL, 'STEM', 23, 16, NULL),
(3, 'Biology_11.mp4', 'sda', 'uploads/STEM/Biology_11.mp4', 'Biology', NULL, 'STEM', 22, 16, NULL),
(4, 'What is Physics.mp4', NULL, 'uploads/STEM/What is Physics.mp4', 'Physics', NULL, 'STEM', 18, 16, NULL),
(5, 'What is Physics.mp4', '', 'uploads/HUMSS/What is Physics.mp4', 'Solidarity and Citizenship', NULL, 'HUMSS', 20, 15, NULL),
(7, 'Biomolecules (Older Video 2016).mp4', 'lecture video 1biology is fun', 'uploads/STEM/Biomolecules (Older Video 2016).mp4', 'Biology', NULL, 'STEM', 25, 18, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `grade_levels`
--
ALTER TABLE `grade_levels`
  ADD PRIMARY KEY (`grade_id`);

--
-- Indexes for table `quiz_scores`
--
ALTER TABLE `quiz_scores`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `video_id` (`video_id`);

--
-- Indexes for table `quiz_tb`
--
ALTER TABLE `quiz_tb`
  ADD PRIMARY KEY (`quiz_id`),
  ADD KEY `video_id` (`video_id`);

--
-- Indexes for table `strands_tb`
--
ALTER TABLE `strands_tb`
  ADD PRIMARY KEY (`strand_id`);

--
-- Indexes for table `subjects_tb`
--
ALTER TABLE `subjects_tb`
  ADD PRIMARY KEY (`subject_id`);

--
-- Indexes for table `tags_tb`
--
ALTER TABLE `tags_tb`
  ADD PRIMARY KEY (`tag_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `user_favorites`
--
ALTER TABLE `user_favorites`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `video_id` (`video_id`);

--
-- Indexes for table `user_quiz_answers`
--
ALTER TABLE `user_quiz_answers`
  ADD PRIMARY KEY (`user_id`,`video_id`,`question_id`),
  ADD KEY `video_id` (`video_id`),
  ADD KEY `question_id` (`question_id`);

--
-- Indexes for table `video_stats`
--
ALTER TABLE `video_stats`
  ADD PRIMARY KEY (`id`),
  ADD KEY `video_id` (`video_id`);

--
-- Indexes for table `video_tags`
--
ALTER TABLE `video_tags`
  ADD PRIMARY KEY (`video_id`,`tag_id`),
  ADD KEY `tag_id` (`tag_id`);

--
-- Indexes for table `video_tb`
--
ALTER TABLE `video_tb`
  ADD PRIMARY KEY (`video_id`),
  ADD KEY `fk_grade_id` (`grade_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `grade_levels`
--
ALTER TABLE `grade_levels`
  MODIFY `grade_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `quiz_scores`
--
ALTER TABLE `quiz_scores`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `quiz_tb`
--
ALTER TABLE `quiz_tb`
  MODIFY `quiz_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=191;

--
-- AUTO_INCREMENT for table `strands_tb`
--
ALTER TABLE `strands_tb`
  MODIFY `strand_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `subjects_tb`
--
ALTER TABLE `subjects_tb`
  MODIFY `subject_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `tags_tb`
--
ALTER TABLE `tags_tb`
  MODIFY `tag_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `user_favorites`
--
ALTER TABLE `user_favorites`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `video_stats`
--
ALTER TABLE `video_stats`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `video_tb`
--
ALTER TABLE `video_tb`
  MODIFY `video_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
