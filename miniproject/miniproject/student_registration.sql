-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 19, 2024 at 09:33 AM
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
-- Database: `student_registration`
--

-- --------------------------------------------------------

--
-- Table structure for table `aos`
--

CREATE TABLE `aos` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `designation` varchar(100) NOT NULL,
  `contact` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `aos`
--

INSERT INTO `aos` (`id`, `name`, `email`, `password`, `designation`, `contact`) VALUES
(1, 'Vijaya Nayak', '123@gmail.com', '$2y$10$AbCyZpLbNuD0JPv..naiKOQ.Q1HMtXC8dVoBdM0nmu6.11g5xjwDO', 'asd', '07483843801'),
(2, 'ak', 'ak@gmail.com', '$2y$10$FYucw34DJFuBLz0F7UwCH.NIXW3MWczvw3KLzqf9SBfCBmWC1ST.u', 'bsdk', '07483843801'),
(3, 'Vijaya Nayak', 'vn283630@gmai.com', '$2y$10$7FOW.si.GdDTT8glYYP83OnWFV/mj0xY2eWTips0rMsUgOWN7GqQO', '456', '07483843801');

-- --------------------------------------------------------

--
-- Table structure for table `approval`
--

CREATE TABLE `approval` (
  `id` int(11) NOT NULL,
  `student_id` varchar(50) NOT NULL,
  `Student_name` varchar(100) NOT NULL,
  `leave_reason` text NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `status` varchar(50) DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `leave_applications`
--

CREATE TABLE `leave_applications` (
  `id` int(11) NOT NULL,
  `Student_name` varchar(25) NOT NULL,
  `student_id` varchar(50) NOT NULL,
  `leave_reason` text NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `status` varchar(20) DEFAULT 'Pending',
  `application_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `leave_applications`
--

INSERT INTO `leave_applications` (`id`, `Student_name`, `student_id`, `leave_reason`, `start_date`, `end_date`, `status`, `application_date`) VALUES
(3, '', '4dm22is058', 'q`zwx5tyj', '2024-12-12', '2024-12-20', 'Approved by AO', '2024-12-10 09:57:36'),
(4, '', 'vikram', 'gggg', '2024-12-13', '2024-12-26', 'Approved by AO', '2024-12-11 09:36:18'),
(5, '', 'chikka', 'bsdk', '2024-12-13', '2024-12-20', 'Approved by Warden', '2024-12-11 10:56:08'),
(6, '', '4dm22is055', 'function', '2024-12-14', '2024-12-17', 'Approved by AO', '2024-12-11 16:35:42'),
(7, '', 'veena', 'function', '2024-12-13', '2024-12-16', 'Approved by AO', '2024-12-11 16:36:13'),
(8, 'akshay', '1', 'fever', '2024-12-04', '2024-12-06', 'Approved by AO', '2024-12-12 05:46:10'),
(9, 'hjgj', '44444', 'hhjjj', '2024-12-13', '2024-12-14', 'Approved by AO', '2024-12-12 08:08:45'),
(10, 'vikram', '4dm22is058', 'kkkkkk', '2024-12-17', '2024-12-18', 'Approved by AO', '2024-12-15 06:56:32'),
(11, 'vikram', '4dm22is058', 'hhhhh', '2024-12-20', '2024-12-23', 'Approved by AO', '2024-12-19 04:53:32'),
(12, 'pranita', '4dm22is045', 'function', '2024-12-20', '2024-12-21', 'Approved by AO', '2024-12-19 06:35:27'),
(13, 'pranita', '4dm22is055', 'fff', '2024-12-20', '2024-12-21', 'Approved by AO', '2024-12-19 06:40:24'),
(14, 'vikram', '4dm22is058', 'jhjhhj', '2024-12-20', '2024-12-21', 'Approved by Warden', '2024-12-19 06:45:38'),
(15, 'vikram', '4dm22is058', 'hhghghh', '2024-12-20', '2024-12-23', 'Approved by AO', '2024-12-19 07:05:23');

-- --------------------------------------------------------

--
-- Table structure for table `pending`
--

CREATE TABLE `pending` (
  `id` int(11) NOT NULL,
  `usn` varchar(20) NOT NULL,
  `name` varchar(100) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `reason` text NOT NULL,
  `status` enum('Pending','Approved','Rejected') DEFAULT 'Pending',
  `actions` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `student_id` varchar(50) NOT NULL,
  `department` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `name`, `email`, `password`, `student_id`, `department`, `created_at`) VALUES
(1, 'vikram nayak', 'vn283630@gmail.com', '$2y$10$UA78M9fFqoY8uCL.FpTrLO998YfotabtNtVj/aLx7isMJsyuX24K2', '4etyu', 'ise', '2024-12-11 10:18:33'),
(3, 'kk', 'gmail@gmail.com', '$2y$10$E5YNAXDcI5M6sEn5WeO7bOzutFHF4RiwAoBlRPUyTZTW2a0EkifYe', '4dm22is058', 'ise', '2024-12-11 10:19:41'),
(5, 'amma', 'chikka@gmail.com', '$2y$10$EvtXBOQmRx6L7FLdPMoPcekzJWsEtFW5aUxJu.QALOFUqwdWD8obu', '4dm22is059', 'ise', '2024-12-11 10:54:53'),
(7, 'veena', 'veena@gmail.com', '$2y$10$Rf0fvvnY2D.fb9JequylHOaHCDaYfkX/fxEgrBnMvg84RDK82kEE2', '4dm22is055', 'ise', '2024-12-11 16:28:21'),
(8, 'pranita', 'pranita@gmail.com', '$2y$10$4OETEfNHqgWjBgL326Bb8.OODm1w36GO/37UDvb/yfSmnYmTUC.8u', '123445', 'ise', '2024-12-19 06:31:29');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `created_at`) VALUES
(1, 'vikram', '$2y$10$HNX04E3hRIjs9TInBDP5T.nd32qYTzQ7X4sxBJh9yQj88JKsyxHTS', '2024-12-10 08:56:16'),
(3, 'prekshita', '$2y$10$jIxPPDGpmXsAblVswYOIzeNOCWjPoEAzTyUz1pe4ZH9XNNMLzUEtW', '2024-12-11 09:11:30');

-- --------------------------------------------------------

--
-- Table structure for table `wardens`
--

CREATE TABLE `wardens` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `hostel_name` varchar(100) NOT NULL,
  `contact` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `wardens`
--

INSERT INTO `wardens` (`id`, `name`, `email`, `password`, `hostel_name`, `contact`) VALUES
(1, 'Vijaya Nayak', '123@gmil.com', '$2y$10$DA0SsS6ldMgQ7eeKDiV/D.m14ewNbs2ALxK7nh2EOn2ofw/7KOZBq', 'sfdd', '07483843801'),
(3, 'Vijaya ', 'vn283630@gmail.com', '$2y$10$4njwrxqg/4jUbsr2gf/Mo.XjOjR4imGQKrpmH.JCpjGkD68fBsple', '23', '07483843801');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `aos`
--
ALTER TABLE `aos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `approval`
--
ALTER TABLE `approval`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `leave_applications`
--
ALTER TABLE `leave_applications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pending`
--
ALTER TABLE `pending`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `student_id` (`student_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `wardens`
--
ALTER TABLE `wardens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `aos`
--
ALTER TABLE `aos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `approval`
--
ALTER TABLE `approval`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `leave_applications`
--
ALTER TABLE `leave_applications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `pending`
--
ALTER TABLE `pending`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `wardens`
--
ALTER TABLE `wardens`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
