-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 10, 2025 at 05:24 AM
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
-- Database: `mini_hris_dods`
--

-- --------------------------------------------------------

--
-- Table structure for table `applicants`
--

CREATE TABLE `applicants` (
  `id` int(11) NOT NULL,
  `position_desired` varchar(100) DEFAULT NULL,
  `position_applied` varchar(100) DEFAULT NULL,
  `full_name` varchar(100) NOT NULL,
  `nickname` varchar(50) DEFAULT NULL,
  `application_date` date DEFAULT NULL,
  `sex` enum('Male','Female') DEFAULT NULL,
  `age` int(11) DEFAULT NULL,
  `civil_status` varchar(20) DEFAULT NULL,
  `height` varchar(20) DEFAULT NULL,
  `weight` varchar(20) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `pob` varchar(100) DEFAULT NULL,
  `religion` varchar(50) DEFAULT NULL,
  `nationality` varchar(50) DEFAULT NULL,
  `languages_spoken` varchar(100) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `present_address` text DEFAULT NULL,
  `permanent_address` text DEFAULT NULL,
  `contact_no` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `spouse` varchar(100) DEFAULT NULL,
  `spouse_occupation` varchar(100) DEFAULT NULL,
  `children_info` text DEFAULT NULL,
  `father` varchar(100) DEFAULT NULL,
  `father_occupation` varchar(100) DEFAULT NULL,
  `mother` varchar(100) DEFAULT NULL,
  `mother_occupation` varchar(100) DEFAULT NULL,
  `emergency_contact_name` varchar(100) DEFAULT NULL,
  `emergency_contact_address` text DEFAULT NULL,
  `emergency_contact_relationship` varchar(50) DEFAULT NULL,
  `emergency_contact_number` varchar(20) DEFAULT NULL,
  `education_history` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`education_history`)),
  `employment_history` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`employment_history`)),
  `skills` text DEFAULT NULL,
  `date_created` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `applicants`
--

INSERT INTO `applicants` (`id`, `position_desired`, `position_applied`, `full_name`, `nickname`, `application_date`, `sex`, `age`, `civil_status`, `height`, `weight`, `dob`, `pob`, `religion`, `nationality`, `languages_spoken`, `address`, `present_address`, `permanent_address`, `contact_no`, `email`, `spouse`, `spouse_occupation`, `children_info`, `father`, `father_occupation`, `mother`, `mother_occupation`, `emergency_contact_name`, `emergency_contact_address`, `emergency_contact_relationship`, `emergency_contact_number`, `education_history`, `employment_history`, `skills`, `date_created`) VALUES
(2, NULL, 'Web Designer', 'Datu Zolkiflee M. Dodig', NULL, NULL, 'Male', NULL, 'Single', '5\'3', '47', '2004-06-07', 'Cotabato City, Maguindanao', 'Islam', 'Filipino', NULL, 'Cotabato City, Philippines', NULL, NULL, '09365014358', 'datudodig@gmail.com', 'N/A', NULL, NULL, 'Esmael Managual Dodig', NULL, 'Nida Mokamad Dodig', NULL, NULL, NULL, NULL, NULL, '[{\"level\":\"College\",\"school\":\"Cotabato State University\",\"degree\":\"BSIT\",\"year\":\"N\\/A\"}]', '[{\"company\":\"N\\/A\",\"position\":\"N\\/A\",\"duration\":\"N\\/A\"}]', 'Php, Html, Javascript, Css.', '2025-12-02 06:07:38'),
(3, NULL, 'Psychologist', 'Nida Mokamd Dodig', NULL, NULL, 'Female', NULL, 'Married', '4\'9', '54', '1971-01-11', 'Cotabato City, Maguindanao', 'Islam', 'Filipino', NULL, 'Cotabato City, Philippines', NULL, NULL, '09655131738', 'nidadodig@gmail.com', 'Esmael Managual Dodig', NULL, NULL, 'Ahmad Mokamad', NULL, 'Rosario Daganio Mokamad', NULL, NULL, NULL, NULL, NULL, '[{\"level\":\"College\",\"school\":\"Notre Dame University\",\"degree\":\"Bachelor of Science in Psychology\",\"year\":\"1990\"}]', '[{\"company\":\"N\\/A\",\"position\":\"N\\/A\",\"duration\":\"N\\/A\"}]', 'N/A', '2025-12-02 10:10:32');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','staff') NOT NULL DEFAULT 'staff',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`, `created_at`) VALUES
(1, 'admin', '$2y$10$rhZiexasc6hlPTnO.dBu6eymz11hbus3jvxTS5CwafgLaJSOKzZ5C', 'admin', '2025-12-02 02:35:27'),
(2, 'staff', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'staff', '2025-12-02 02:35:27');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `applicants`
--
ALTER TABLE `applicants`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `applicants`
--
ALTER TABLE `applicants`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
