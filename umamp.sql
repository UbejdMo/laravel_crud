-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 31, 2024 at 07:16 PM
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
-- Database: `db_crud`
--

-- --------------------------------------------------------

--
-- Table structure for table `crudapp_artetmarcialeteperziera`
--

CREATE TABLE `crudapp_artetmarcialeteperziera` (
  `id` bigint(20) NOT NULL,
  `garat_umamp` varchar(255) DEFAULT NULL,
  `renditja_umamp` varchar(255) DEFAULT NULL,
  `lajmet_umamp` varchar(255) DEFAULT NULL,
  `DataRegjistrimit` datetime(6) NOT NULL DEFAULT current_timestamp(6)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `crudapp_artetmarcialeteperziera`
--

INSERT INTO `crudapp_artetmarcialeteperziera` (`id`, `garat_umamp`, `renditja_umamp`, `lajmet_umamp`, `DataRegjistrimit`) VALUES
(5, 'UFC311', 'Lightweight No#1', 'Makhachev vs. Tsarukyan 2 is an upcoming mixed martial arts event...', '2024-12-13 02:29:27.197787'),
(8, 'UFC310', 'Flyweight No#1', 'Pantoja vs. Asakura was a mixed martial arts event produced by the Ultimate Fighting Championship that took place on December 7, 2024...', '2024-12-31 19:11:38.969653');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `crudapp_artetmarcialeteperziera`
--
ALTER TABLE `crudapp_artetmarcialeteperziera`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `crudapp_artetmarcialeteperziera`
--
ALTER TABLE `crudapp_artetmarcialeteperziera`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
