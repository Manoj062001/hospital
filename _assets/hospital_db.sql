-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 24, 2025 at 09:55 AM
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
-- Database: `hospital_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `patients`
--

CREATE TABLE `patients` (
  `id` int(11) NOT NULL,
  `name` varchar(120) NOT NULL,
  `age` int(11) NOT NULL,
  `gender` enum('Male','Female','Other') NOT NULL,
  `origin` varchar(150) NOT NULL,
  `initial_diagnosis` text DEFAULT NULL,
  `current_status` enum('Needs Surgery','Under Medication','Referred to Dept','Discharged','Deceased') NOT NULL DEFAULT 'Under Medication',
  `profile_picture` varchar(255) DEFAULT NULL,
  `admitted_at` datetime NOT NULL DEFAULT current_timestamp(),
  `admitted_by` int(11) DEFAULT NULL,
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `patients`
--

INSERT INTO `patients` (`id`, `name`, `age`, `gender`, `origin`, `initial_diagnosis`, `current_status`, `profile_picture`, `admitted_at`, `admitted_by`, `updated_at`) VALUES
(5, 'Manoj', 24, 'Male', 'testing', 'testing', 'Referred to Dept', 'assets/img/uploads/p_1758644696_c0ff1161.jpg', '2025-09-23 21:21:58', NULL, '2025-09-23 21:54:56'),
(6, 'manu', 25, 'Male', 'test', 'test', 'Discharged', 'assets/img/uploads/p_1758644519_2acdccef.png', '2025-09-23 21:51:26', 1, '2025-09-23 21:54:19');

-- --------------------------------------------------------

--
-- Table structure for table `patient_comments`
--

CREATE TABLE `patient_comments` (
  `id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `comment` text NOT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `patient_photos`
--

CREATE TABLE `patient_photos` (
  `id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `path` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `patient_photos`
--

INSERT INTO `patient_photos` (`id`, `patient_id`, `path`, `created_at`) VALUES
(1, 5, 'assets/img/uploads/p_1758642718_42da2c0b.jpg', '2025-09-23 21:21:58'),
(2, 5, 'assets/img/uploads/p_1758644332_e671c203.png', '2025-09-23 21:48:52'),
(3, 6, 'assets/img/uploads/p_1758644486_cab9f006.jpeg', '2025-09-23 21:51:26'),
(4, 6, 'assets/img/uploads/p_1758644519_2acdccef.png', '2025-09-23 21:51:59'),
(5, 5, 'assets/img/uploads/p_1758644696_c0ff1161.jpg', '2025-09-23 21:54:56');

-- --------------------------------------------------------

--
-- Table structure for table `patient_status_history`
--

CREATE TABLE `patient_status_history` (
  `id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `status` enum('Needs Surgery','Under Medication','Referred to Dept','Discharged','Deceased') NOT NULL,
  `note` varchar(255) DEFAULT NULL,
  `changed_by` int(11) DEFAULT NULL,
  `changed_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `patient_status_history`
--

INSERT INTO `patient_status_history` (`id`, `patient_id`, `status`, `note`, `changed_by`, `changed_at`) VALUES
(7, 5, 'Needs Surgery', 'Initial status on admission', NULL, '2025-09-23 21:21:58'),
(9, 5, 'Needs Surgery', '', 1, '2025-09-23 21:48:56'),
(10, 5, 'Needs Surgery', '', 1, '2025-09-23 21:48:58'),
(11, 5, 'Referred to Dept', '', 1, '2025-09-23 21:49:07'),
(12, 6, 'Referred to Dept', 'Initial status on admission', 1, '2025-09-23 21:51:26');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('admin','staff') NOT NULL DEFAULT 'staff',
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password_hash`, `role`, `created_at`) VALUES
(1, 'admin', 'admin', '$2y$10$1fR7yq7Z4plfiV6pYbcewezP7QAWs4A7El.2JLPdxzsrZxauPXR8e', 'admin', '2025-09-23 21:47:07');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `patients`
--
ALTER TABLE `patients`
  ADD PRIMARY KEY (`id`),
  ADD KEY `current_status` (`current_status`),
  ADD KEY `fk_patients_user` (`admitted_by`);

--
-- Indexes for table `patient_comments`
--
ALTER TABLE `patient_comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `patient_id` (`patient_id`),
  ADD KEY `fk_comment_user` (`created_by`);

--
-- Indexes for table `patient_photos`
--
ALTER TABLE `patient_photos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `patient_id` (`patient_id`);

--
-- Indexes for table `patient_status_history`
--
ALTER TABLE `patient_status_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `patient_id` (`patient_id`),
  ADD KEY `fk_status_user` (`changed_by`);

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
-- AUTO_INCREMENT for table `patients`
--
ALTER TABLE `patients`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `patient_comments`
--
ALTER TABLE `patient_comments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `patient_photos`
--
ALTER TABLE `patient_photos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `patient_status_history`
--
ALTER TABLE `patient_status_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `patients`
--
ALTER TABLE `patients`
  ADD CONSTRAINT `fk_patients_user` FOREIGN KEY (`admitted_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `patient_comments`
--
ALTER TABLE `patient_comments`
  ADD CONSTRAINT `fk_comment_patient` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_comment_user` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `patient_photos`
--
ALTER TABLE `patient_photos`
  ADD CONSTRAINT `fk_photo_patient` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `patient_status_history`
--
ALTER TABLE `patient_status_history`
  ADD CONSTRAINT `fk_status_patient` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_status_user` FOREIGN KEY (`changed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
