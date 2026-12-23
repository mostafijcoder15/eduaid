-- phpMyAdmin SQL Dump
-- version 4.8.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 03, 2019 at 12:51 AM
-- Server version: 5.6.41-84.1
-- PHP Version: 7.2.7

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `eduaid_main`
--

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL,
  `name` varchar(191) COLLATE utf8_unicode_ci DEFAULT NULL,
  `email` varchar(191) COLLATE utf8_unicode_ci DEFAULT NULL,
  `phone` varchar(20) COLLATE utf8_unicode_ci DEFAULT NULL,
  `at_file` varchar(191) COLLATE utf8_unicode_ci DEFAULT NULL,
  `mesage` longtext COLLATE utf8_unicode_ci,
  `country_id` int(4) DEFAULT NULL,
  `status` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `name`, `email`, `phone`, `at_file`, `mesage`, `country_id`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Maruf al Bashir', 'dhaka@gmail.com', '01773587897', 'a.jpg', 'Hello Eduaid ', 16, 'pending', '2019-10-31 10:24:18', '2019-10-31 10:36:36'),
(2, 'Maruf al Bashir', 'dhaka@gmail.com', '01773587897', 'a.jpg', 'Hello Eduaid ', 16, 'pending', '2019-10-31 10:24:18', '2019-10-31 10:36:39'),
(3, 'Maruf Al Bashir', 'admin@revinr.com', '01773587897', NULL, 'Hello Check', NULL, 'pending', '2019-10-31 22:00:08', '2019-10-31 22:00:08'),
(4, 'Maruf Al Bashir', 'asraful3161@gmail.com', '01773587897', NULL, '345645', NULL, 'pending', '2019-10-31 22:00:25', '2019-10-31 22:00:25'),
(5, 'Jakir Ali', 'admin@revinr.com', '01773587897', NULL, 'Jakir Ali revinr', NULL, 'pending', '2019-10-31 22:38:23', '2019-10-31 22:38:23'),
(8, 'Maruf Al Bashir', 'marufalbashir@gmail.com', '01773587897', '1648913364472849.png', 'Contact Message  from homepage', NULL, 'pending', '2019-10-31 23:52:05', '2019-10-31 23:52:05'),
(9, 'Maruf Al Bashir', 'marufalbashir@gmail.com', '01773587897', '1648913441030905.png', 'Contact Message  from homepage', NULL, 'pending', '2019-10-31 23:53:18', '2019-10-31 23:53:18'),
(10, 'Maruf Al Bashir', 'asraful3161@gmail.com', '01773587897', NULL, '12345', NULL, 'pending', '2019-10-31 23:54:47', '2019-10-31 23:54:47'),
(11, 'Maruf Al Bashir', 'admin@revinr.com', '01773587897', '1648913646488871.png', 'Test file upload', NULL, 'pending', '2019-10-31 23:56:34', '2019-10-31 23:56:34'),
(12, 'Maruf Al Bashir', 'admin@revinr.com', '01773587897', '1648913690214199.png', 'Test file upload', NULL, 'pending', '2019-10-31 23:57:16', '2019-10-31 23:57:16'),
(13, 'Maruf Al Bashir', 'admin@revinr.com', '01773587897', '1648913723930174.png', 'File upload check', NULL, 'pending', '2019-10-31 23:57:48', '2019-10-31 23:57:48'),
(14, 'Maruf Al Bashir', 'asraful3161@gmail.com', '01773587897', '1648913813223020.png', 'file upload check 41441', NULL, 'pending', '2019-10-31 23:59:13', '2019-10-31 23:59:13'),
(15, 'Jakir Ali', 'helal@revinr.com', '01773587897', '1648913994098416.png', 'checker asf', NULL, 'pending', '2019-11-01 00:02:06', '2019-11-01 00:02:06'),
(16, 'Jakir Ali', 'helal@revinr.com', '01773587897', '1648914104193073.png', 'checker asf', NULL, 'pending', '2019-11-01 00:03:51', '2019-11-01 00:03:51'),
(17, 'rardjal', 'mitelite@eclipso.eu', '87975699225', NULL, 'hi :) bross :)', NULL, 'pending', '2019-11-02 22:55:00', '2019-11-02 22:55:00');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
