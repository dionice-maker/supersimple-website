-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 12, 2025 at 05:23 AM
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
-- Database: `clearance_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `clearance_requests`
--

CREATE TABLE `clearance_requests` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `status` enum('Pending','Approved','Rejected') NOT NULL,
  `request_date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `full_name` varchar(60) NOT NULL,
  `reason` text NOT NULL,
  `department_id` int(11) NOT NULL,
  `sms_status` enum('PENDING','DELIVERED','FAILED') NOT NULL,
  `final_confirmed` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `clearance_requests`
--

INSERT INTO `clearance_requests` (`id`, `student_id`, `status`, `request_date`, `full_name`, `reason`, `department_id`, `sms_status`, `final_confirmed`) VALUES
(2, 1, 'Pending', '2025-11-30 10:15:21', 'DIONICE SILVESTER', 'ok', 3, 'PENDING', ''),
(3, 1, 'Rejected', '2025-12-03 03:57:59', 'DIONICE SILVESTER', 'anadaiwa kitabu', 1, 'PENDING', ''),
(4, 1, 'Pending', '2025-12-06 05:12:36', 'DIONICE SILVESTER', 'nataka kuondoka', 1, 'PENDING', ''),
(5, 1, 'Pending', '2025-12-06 05:54:54', 'DIONICE SILVESTER', 'ok', 2, 'PENDING', ''),
(6, 1, 'Approved', '2025-12-07 13:30:56', 'DIONICE SILVESTER', '', 2, 'PENDING', '1'),
(7, 1, 'Pending', '2025-12-07 12:17:01', 'DIONICE SILVESTER', 'ok', 2, 'PENDING', ''),
(8, 1, 'Pending', '2025-12-07 12:19:06', 'DIONICE SILVESTER', 'ko', 2, 'PENDING', ''),
(9, 1, 'Pending', '2025-12-07 12:32:38', 'DIONICE SILVESTER', 'ok', 2, 'PENDING', ''),
(10, 1, 'Pending', '2025-12-07 12:37:35', 'DIONICE SILVESTER', 'ok', 1, 'PENDING', ''),
(11, 1, 'Pending', '2025-12-07 12:41:21', 'DIONICE SILVESTER', 'ok', 1, 'PENDING', ''),
(12, 1, 'Approved', '2025-12-07 13:30:56', 'DIONICE SILVESTER', '', 2, 'PENDING', '1'),
(13, 1, 'Approved', '2025-12-07 13:30:56', 'DIONICE SILVESTER', '', 2, 'PENDING', '1'),
(14, 1, 'Approved', '2025-12-07 13:18:54', 'DIONICE SILVESTER', '', 2, 'PENDING', '1'),
(15, 1, 'Approved', '2025-12-07 13:18:54', 'DIONICE SILVESTER', '', 2, 'PENDING', '1'),
(16, 1, 'Approved', '2025-12-07 13:18:54', 'DIONICE SILVESTER', '', 2, 'PENDING', '1'),
(17, 2, 'Rejected', '2025-12-08 11:21:33', 'JUMA FESTO', 'hana student id', 2, 'PENDING', ''),
(18, 1, 'Approved', '2025-12-10 07:06:06', 'DIONICE SILVESTER', '', 1, 'PENDING', '1');

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

CREATE TABLE `departments` (
  `id` int(11) NOT NULL,
  `department_name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `departments`
--

INSERT INTO `departments` (`id`, `department_name`) VALUES
(1, 'Mathematics'),
(2, 'History'),
(3, 'Biology');

-- --------------------------------------------------------

--
-- Table structure for table `department_clearances`
--

CREATE TABLE `department_clearances` (
  `id` int(11) NOT NULL,
  `clearance_request_id` int(11) NOT NULL,
  `department_id` int(11) NOT NULL,
  `status` enum('Pending','Cleared','Not Cleared') NOT NULL,
  `comments` text NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `system_settings`
--

CREATE TABLE `system_settings` (
  `id` int(11) NOT NULL,
  `setting_key` varchar(60) NOT NULL,
  `setting_value` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `system_settings`
--

INSERT INTO `system_settings` (`id`, `setting_key`, `setting_value`) VALUES
(1, 'system_name', 'HAYDARER SECONDARY SCHOOL'),
(2, 'system_email', 'festofaustine557@gmail.com'),
(3, 'academic_year', '2025/2026'),
(4, 'semester', 'Semester 1'),
(5, 'clearance_rule', 'be panctual in fillig clearance');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(200) NOT NULL,
  `username` text NOT NULL,
  `password` varchar(200) NOT NULL,
  `role` enum('admin','students','department_officers') NOT NULL,
  `student_id` int(11) NOT NULL,
  `department_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `phone_number` varchar(255) NOT NULL,
  `class` text NOT NULL,
  `year` year(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `username`, `password`, `role`, `student_id`, `department_id`, `created_at`, `phone_number`, `class`, `year`) VALUES
(8, 'DIONICE SILVESTER', 'dionice', '$2y$10$9GwXOH5L/1kMSc0kEYxPYeyPTNYVysNPKy4iIsBo7pQRuH5S7tV0.', 'students', 1, 0, '2025-11-30 17:13:54', '0', '', '0000'),
(12, 'FESTO', 'festo', '$2y$10$EdicG.2PA4EYRNV0xySLJOJmq.zOugln0tan.EfJ95Vb2MBpXX2AW', 'admin', 0, 0, '2025-11-30 17:13:54', '0', '', '0000'),
(15, 'AMINA MUSA', 'amina', '$2y$10$GHyYZjc7VpvoEHRhQgRy8.7SIqXUtHGfPmoP9vdBtWo7gaeR32u.m', 'department_officers', 0, 1, '2025-12-06 05:52:23', '255757595787', '', '0000'),
(16, 'DIONICE SILVESTER', 'Dio', '$2y$10$V/zArQE7DVpy/qwlrClSK.tuPLg8hCogIOxX3q488j2Y7gjlV.YUa', 'department_officers', 0, 2, '2025-12-07 12:18:17', '255617143746', '', '0000'),
(17, 'JUMA FESTO', 'juma', '$2y$10$O49qRPclgrNgHxi3/ae9xe87SlyoRqC/tKFWuLt2m3MDSkMXyOQLa', 'students', 2, 0, '2025-12-08 09:49:56', '255757595787', 'FORM FOUR', '2025');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `clearance_requests`
--
ALTER TABLE `clearance_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `department_id` (`department_id`);

--
-- Indexes for table `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `department_clearances`
--
ALTER TABLE `department_clearances`
  ADD PRIMARY KEY (`id`),
  ADD KEY `department_id` (`department_id`),
  ADD KEY `clearance_request_id` (`clearance_request_id`);

--
-- Indexes for table `system_settings`
--
ALTER TABLE `system_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD KEY `department_id` (`department_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `clearance_requests`
--
ALTER TABLE `clearance_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `departments`
--
ALTER TABLE `departments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `department_clearances`
--
ALTER TABLE `department_clearances`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `system_settings`
--
ALTER TABLE `system_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
