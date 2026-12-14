-- phpMyAdmin SQL Dump
-- version 5.2.3deb1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 14, 2026 at 03:36 PM
-- Server version: 11.8.6-MariaDB-5ubuntu0.1 from Ubuntu
-- PHP Version: 8.5.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `np03cy4a250104`
--

-- --------------------------------------------------------

--
-- Stand-in structure for view `CourseResources`
-- (See below for the actual view)
--
CREATE TABLE `CourseResources` (
`CourseName` varchar(100)
,`Title` varchar(150)
,`ResourceType` varchar(50)
);

-- --------------------------------------------------------

--
-- Table structure for table `Courses`
--

CREATE TABLE `Courses` (
  `CourseID` int(11) NOT NULL,
  `CourseName` varchar(100) NOT NULL,
  `Description` text DEFAULT NULL,
  `Image` varchar(255) DEFAULT NULL,
  `AltText` varchar(100) DEFAULT NULL,
  `Level` varchar(50) DEFAULT NULL,
  `Duration` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Courses`
--

INSERT INTO `Courses` (`CourseID`, `CourseName`, `Description`, `Image`, `AltText`, `Level`, `Duration`) VALUES
(1, 'Cyber Security', 'Learn about cyber threats and how to stay safe online.', 'images/cyber.jpg', 'Cyber Security', 'Beginner', 6),
(2, 'Networking', 'Learn how computers connect and communicate.', 'images/network.jpg', 'Computer Networking', 'Beginner', 4),
(3, 'Programming', 'Learn programming and improve your coding skills.', 'images/programming.jpg', 'Computer Programming', 'Intermediate', 5);

-- --------------------------------------------------------

--
-- Table structure for table `Resources`
--

CREATE TABLE `Resources` (
  `ResourceID` int(11) NOT NULL,
  `CourseID` int(11) NOT NULL,
  `Title` varchar(150) NOT NULL,
  `ResourceType` varchar(50) DEFAULT NULL,
  `Description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Resources`
--

INSERT INTO `Resources` (`ResourceID`, `CourseID`, `Title`, `ResourceType`, `Description`) VALUES
(1, 1, 'Introduction to Cyber Security', 'Article', 'Learn the basics of cyber security.'),
(2, 1, 'Password Security', 'Tutorial', 'Learn how to create secure passwords.'),
(3, 1, 'Understanding Phishing', 'Video', 'Learn how to identify phishing attacks.'),
(4, 2, 'Introduction to IP Addresses', 'Article', 'Learn about IP addresses.'),
(5, 2, 'Network Devices', 'Tutorial', 'Learn about routers and switches.');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `Courses`
--
ALTER TABLE `Courses`
  ADD PRIMARY KEY (`CourseID`);

--
-- Indexes for table `Resources`
--
ALTER TABLE `Resources`
  ADD PRIMARY KEY (`ResourceID`),
  ADD KEY `CourseID` (`CourseID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `Courses`
--
ALTER TABLE `Courses`
  MODIFY `CourseID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `Resources`
--
ALTER TABLE `Resources`
  MODIFY `ResourceID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

-- --------------------------------------------------------

--
-- Structure for view `CourseResources`
--
DROP TABLE IF EXISTS `CourseResources`;

CREATE ALGORITHM=UNDEFINED DEFINER=`np03cy4a250104`@`localhost` SQL SECURITY DEFINER VIEW `CourseResources`  AS SELECT `c`.`CourseName` AS `CourseName`, `r`.`Title` AS `Title`, `r`.`ResourceType` AS `ResourceType` FROM (`Courses` `c` join `Resources` `r` on(`c`.`CourseID` = `r`.`CourseID`)) ;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `Resources`
--
ALTER TABLE `Resources`
  ADD CONSTRAINT `Resources_ibfk_1` FOREIGN KEY (`CourseID`) REFERENCES `Courses` (`CourseID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
