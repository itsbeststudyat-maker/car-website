-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 26, 2025 at 07:41 PM
-- Server version: 10.4.24-MariaDB
-- PHP Version: 8.1.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `roadside`
--

-- --------------------------------------------------------

--
-- Table structure for table `booking`
--

CREATE TABLE `booking` (
  `sno` int(100) NOT NULL,
  `time_slot` int(11) NOT NULL,
  `name` varchar(155) NOT NULL,
  `contact` int(11) NOT NULL,
  `vechile_name` varchar(100) NOT NULL,
  `problem` varchar(200) NOT NULL,
  `vechile_type` varchar(100) NOT NULL,
  `dt` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

CREATE TABLE `category` (
  `category_id` int(100) NOT NULL,
  `category_name` varchar(100) NOT NULL,
  `category_discription` varchar(100) NOT NULL,
  `created` datetime NOT NULL,
  `dt` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `location` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`category_id`, `category_name`, `category_discription`, `created`, `dt`, `location`) VALUES
(1, 'mathura', 'ganga jjjjjjjjjjjjjjjjjjjjjjjjjjjjjjjjjjjjjjjjjjjjjjjjjjjjjjjjjjjjnnnnnnnnnnnnnnnnnn ', '2023-03-07 14:15:27', '2023-03-07 18:20:13', 'https://maps.app.goo.gl/EW7pomYMtfFuJcb56'),
(2, 'Agara', 'near tajmahal', '2023-03-07 16:41:43', '2023-03-07 15:42:52', ''),
(3, 'Delhi', 'Near knot Place', '2023-03-07 16:41:43', '2023-03-07 15:42:52', ''),
(4, 'Kanpur', 'Near kakadev', '2023-03-07 16:42:57', '2023-03-07 15:43:44', ''),
(5, 'Raybareli', 'Near Akshada Garden', '2023-03-07 16:42:57', '2023-03-07 15:43:44', ''),
(6, 'Banda', 'Near Engineering college', '2023-03-07 16:55:35', '2023-03-07 15:56:19', ''),
(7, 'Allahabad', 'Near buddha Temple', '2023-03-07 16:55:35', '2023-03-07 18:05:48', 'https://www.google.co.in/maps/place/Prayagraj,+Uttar+Pradesh/@25.4022472,81.7315442,12z/data=!3m1!4b1!4m6!3m5!1s0x398534c9b20bd49f:0xa2237856ad4041a!8m2!3d25.4358011!4d81.846311!16zL20vMDIwc2tj?hl=en'),
(8, 'Varansi', 'Near Manikarnika ghat', '2023-03-07 16:56:22', '2023-03-07 15:57:23', ''),
(9, 'Ranchi', 'Near Ambedkar Park', '2023-03-07 16:56:22', '2023-03-07 15:57:23', '');

-- --------------------------------------------------------

--
-- Table structure for table `login`
--

CREATE TABLE `login` (
  `pass` varchar(100) NOT NULL,
  `dob` int(100) NOT NULL,
  `date_time` datetime NOT NULL,
  `sno` int(11) NOT NULL,
  `userid` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `login`
--

INSERT INTO `login` (`pass`, `dob`, `date_time`, `sno`, `userid`) VALUES
('1', 12345678, '2023-03-07 09:31:34', 1, ''),
('12', 2332, '2023-03-07 11:06:16', 2, 'z@gmail.com');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `booking`
--
ALTER TABLE `booking`
  ADD PRIMARY KEY (`sno`);

--
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`category_id`);
ALTER TABLE `category` ADD FULLTEXT KEY `category_name` (`category_name`,`category_discription`);

--
-- Indexes for table `login`
--
ALTER TABLE `login`
  ADD PRIMARY KEY (`sno`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `booking`
--
ALTER TABLE `booking`
  MODIFY `sno` int(100) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `category`
--
ALTER TABLE `category`
  MODIFY `category_id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `login`
--
ALTER TABLE `login`
  MODIFY `sno` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
