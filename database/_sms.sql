-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Feb 27, 2025 at 09:17 AM
-- Server version: 8.3.0
-- PHP Version: 8.2.18

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `_sms`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

DROP TABLE IF EXISTS `admins`;
CREATE TABLE IF NOT EXISTS `admins` (
  `s_no` int NOT NULL AUTO_INCREMENT,
  `id` varchar(30) NOT NULL,
  `fname` varchar(100) NOT NULL,
  `lname` varchar(100) NOT NULL,
  `dob` varchar(20) NOT NULL,
  `image` varchar(40) NOT NULL DEFAULT '1701517055user.png',
  `phone` varchar(20) NOT NULL,
  `gender` varchar(20) NOT NULL,
  `address` varchar(700) NOT NULL,
  PRIMARY KEY (`s_no`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`s_no`, `id`, `fname`, `lname`, `dob`, `image`, `phone`, `gender`, `address`) VALUES
(2, 'A9876543210', 'Admin', 'Kibou', '12/11/2024', 'A98765432101740326646.png', '1234567890', 'Male', '575 divlapitiya');

-- --------------------------------------------------------

--
-- Table structure for table `attendence`
--

DROP TABLE IF EXISTS `attendence`;
CREATE TABLE IF NOT EXISTS `attendence` (
  `s_no` int NOT NULL AUTO_INCREMENT,
  `student_id` varchar(40) COLLATE utf8mb4_general_ci NOT NULL,
  `attendence` varchar(10) COLLATE utf8mb4_general_ci NOT NULL,
  `class` varchar(30) COLLATE utf8mb4_general_ci NOT NULL,
  `section` varchar(5) COLLATE utf8mb4_general_ci NOT NULL,
  `date` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`s_no`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `attendence`
--

INSERT INTO `attendence` (`s_no`, `student_id`, `attendence`, `class`, `section`, `date`) VALUES
(1, 'S1718791292', '1', '12c', 'A', '2024-06-19 15:32:37'),
(2, 'S1740120300', '1', '12c', 'A', '2025-02-21 12:16:16'),
(3, 'S1718791292', '0', '12c', 'A', '2025-02-21 12:16:16'),
(4, 'S1740120300', '1', '12c', 'A', '2025-02-24 22:40:34'),
(5, 'S1718791292', '1', '12c', 'A', '2025-02-24 22:40:34'),
(6, 'S1740120300', '1', '12c', 'A', '2025-02-25 10:17:51'),
(7, 'S1740458136', '1', '12c', 'A', '2025-02-25 10:17:51'),
(8, 'S1718791292', '0', '12c', 'A', '2025-02-25 10:17:51');

-- --------------------------------------------------------

--
-- Table structure for table `buses`
--

DROP TABLE IF EXISTS `buses`;
CREATE TABLE IF NOT EXISTS `buses` (
  `s_no` int NOT NULL AUTO_INCREMENT,
  `bus_id` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `bus_title` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `bus_number` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `request` varchar(11) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`s_no`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `buses`
--

INSERT INTO `buses` (`s_no`, `bus_id`, `bus_title`, `bus_number`, `request`) VALUES
(10, '1718791847', 'Bus 1', 'XXXXXX', ''),
(11, '1718791949', 'Bus 2', '999999', ''),
(12, '1718791984', 'Another bus', 'OOOOOOOO', '');

-- --------------------------------------------------------

--
-- Table structure for table `bus_root`
--

DROP TABLE IF EXISTS `bus_root`;
CREATE TABLE IF NOT EXISTS `bus_root` (
  `s_no` int NOT NULL AUTO_INCREMENT,
  `bus_id` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `location` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `arrival_time` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `serial` int NOT NULL,
  PRIMARY KEY (`s_no`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `bus_root`
--

INSERT INTO `bus_root` (`s_no`, `bus_id`, `location`, `arrival_time`, `serial`) VALUES
(7, '1718791847', 'Stop 1', '06:50 AM', 1),
(8, '1718791847', 'Stop 2', '07:00 AM', 2),
(9, '1718791847', 'Stop 3', '07:10 AM', 3),
(10, '1718791847', 'SCHOOL', '10:00 AM', 4),
(13, '1718791949', 'Stop z', '06:35 AM', 1),
(14, '1718791949', 'SCHOOL', '10:00 AM', 2),
(15, '1718791984', 'Stop x', '06:45 AM', 1),
(16, '1718791984', 'SCHOOL', '10:00 AM', 2);

-- --------------------------------------------------------

--
-- Table structure for table `bus_staff`
--

DROP TABLE IF EXISTS `bus_staff`;
CREATE TABLE IF NOT EXISTS `bus_staff` (
  `s_no` int NOT NULL AUTO_INCREMENT,
  `id` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `bus_id` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `contact` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`s_no`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `bus_staff`
--

INSERT INTO `bus_staff` (`s_no`, `id`, `bus_id`, `name`, `contact`, `role`) VALUES
(1, 'B1718791847', '1718791847', 'driver ', '8080808080', 'driver'),
(2, 'B1718791847', '1718791847', 'helper ', '0000000000', 'helper'),
(3, 'B1718791949', '1718791949', 'driver 2', '7897898988', 'driver'),
(4, 'B1718791949', '1718791949', 'helper', '7897898988', 'helper'),
(5, 'B1718791984', '1718791984', 'another driver', '7897897898', 'driver'),
(6, 'B1718791984', '1718791984', 'another helper', '7894568796', 'helper');

-- --------------------------------------------------------

--
-- Table structure for table `classes`
--

DROP TABLE IF EXISTS `classes`;
CREATE TABLE IF NOT EXISTS `classes` (
  `id` int NOT NULL AUTO_INCREMENT,
  `class_name` varchar(255) NOT NULL,
  `section` varchar(50) NOT NULL,
  `teacher` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `classes`
--

INSERT INTO `classes` (`id`, `class_name`, `section`, `teacher`, `created_at`, `updated_at`) VALUES
(20, '9', 'B', '', '2025-02-26 11:18:43', '2025-02-26 11:18:43'),
(19, '13', 'S', '', '2025-02-26 11:16:38', '2025-02-26 11:16:38'),
(17, '12', 'C', '', '2025-02-26 11:03:27', '2025-02-26 11:03:27'),
(18, '11', 'A', '', '2025-02-26 11:03:45', '2025-02-26 11:03:45'),
(15, '12', 'A', '', '2025-02-26 10:42:45', '2025-02-26 10:42:45');

-- --------------------------------------------------------

--
-- Table structure for table `exams`
--

DROP TABLE IF EXISTS `exams`;
CREATE TABLE IF NOT EXISTS `exams` (
  `s_no` int NOT NULL AUTO_INCREMENT,
  `exam_id` varchar(40) COLLATE utf8mb4_general_ci NOT NULL,
  `exam_title` varchar(512) COLLATE utf8mb4_general_ci NOT NULL,
  `subject` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `class` varchar(30) COLLATE utf8mb4_general_ci NOT NULL,
  `section` varchar(10) COLLATE utf8mb4_general_ci NOT NULL,
  `total_marks` varchar(10) COLLATE utf8mb4_general_ci NOT NULL,
  `passing_marks` varchar(10) COLLATE utf8mb4_general_ci NOT NULL,
  `timestamp` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`s_no`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `exams`
--

INSERT INTO `exams` (`s_no`, `exam_id`, `exam_title`, `subject`, `class`, `section`, `total_marks`, `passing_marks`, `timestamp`) VALUES
(3, 'E17187917486672ae442b976', 'Monthly test ', 'ALL', '12c', 'A', '100', '33', '2024-06-19 15:39:08'),
(4, 'E17187928006672b26095672', 'Hindi exam result', 'Hindi', '12c', 'A', '100', '33', '2024-06-19 15:56:40'),
(5, 'E17187929656672b305cbb25', 'sldfj', 'ALL', '12c', 'A', '100', '33', '2024-06-19 15:59:25'),
(6, 'E174016054867b8be24c8006', '2019 3rd Sem', 'Commerce', '12c', 'A', '70', '65', '2025-02-21 23:25:48');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

DROP TABLE IF EXISTS `feedback`;
CREATE TABLE IF NOT EXISTS `feedback` (
  `s_no` int NOT NULL AUTO_INCREMENT,
  `sender_id` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `receiver_id` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `msg` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
  `timestamp` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`s_no`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`s_no`, `sender_id`, `receiver_id`, `msg`, `timestamp`) VALUES
(7, 'T1718791191', 'S1718791292', 'Hello student', '2024-06-19 15:46:58'),
(8, 'T1718791191', 'S1718791292', 'You are so naughty\n', '2024-06-19 15:47:11');

-- --------------------------------------------------------

--
-- Table structure for table `fee_record`
--

DROP TABLE IF EXISTS `fee_record`;
CREATE TABLE IF NOT EXISTS `fee_record` (
  `s_no` int NOT NULL AUTO_INCREMENT,
  `id` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `month` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `other_collection` int NOT NULL,
  `total` int NOT NULL,
  `paid` int NOT NULL,
  `balance` int NOT NULL,
  `timestamp` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`s_no`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `leaves`
--

DROP TABLE IF EXISTS `leaves`;
CREATE TABLE IF NOT EXISTS `leaves` (
  `s_no` int NOT NULL AUTO_INCREMENT,
  `sender_id` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `send_date` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `leave_type` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `leave_desc` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `start_date` datetime NOT NULL,
  `end_date` datetime NOT NULL,
  `status` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  PRIMARY KEY (`s_no`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `leaves`
--

INSERT INTO `leaves` (`s_no`, `sender_id`, `send_date`, `leave_type`, `leave_desc`, `start_date`, `end_date`, `status`) VALUES
(12, 'T1718791191', '2024-06-19 15:48:43', 'Medical Leave', 'accept my leave otherwise ....... ', '2024-06-20 00:00:00', '2024-06-27 00:00:00', 'rejected'),
(13, 'T1718791191', '2024-06-19 15:49:23', 'Casual Leave', 'I want some rest please give me leave', '2024-06-29 00:00:00', '2024-07-03 00:00:00', 'rejected'),
(14, 'T1718791191', '2025-02-23 21:42:09', 'Medical Leave', 'Sick', '2025-02-24 00:00:00', '2025-02-25 00:00:00', 'approved');

-- --------------------------------------------------------

--
-- Table structure for table `marks`
--

DROP TABLE IF EXISTS `marks`;
CREATE TABLE IF NOT EXISTS `marks` (
  `s_no` int NOT NULL AUTO_INCREMENT,
  `exam_id` varchar(40) COLLATE utf8mb4_general_ci NOT NULL,
  `subject` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `student_id` varchar(40) COLLATE utf8mb4_general_ci NOT NULL,
  `marks` varchar(10) COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
  PRIMARY KEY (`s_no`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `marks`
--

INSERT INTO `marks` (`s_no`, `exam_id`, `subject`, `student_id`, `marks`) VALUES
(1, 'E17187917486672ae442b976', 'Hindi', 'S1718791292', '86'),
(2, 'E17187917486672ae442b976', 'Commerce', 'S1718791292', '62'),
(3, 'E17187917486672ae442b976', 'English', 'S1718791292', '59'),
(4, 'E17187928006672b26095672', 'Hindi', 'S1718791292', '33'),
(5, 'E17187929656672b305cbb25', 'Hindi', 'S1718791292', '55'),
(6, 'E17187929656672b305cbb25', 'Commerce', 'S1718791292', '55'),
(7, 'E17187929656672b305cbb25', 'English', 'S1718791292', '21'),
(8, 'E174016054867b8be24c8006', 'Commerce', 'S1740120300', '69'),
(9, 'E174016054867b8be24c8006', 'Commerce', 'S1718791292', '55');

-- --------------------------------------------------------

--
-- Table structure for table `notes`
--

DROP TABLE IF EXISTS `notes`;
CREATE TABLE IF NOT EXISTS `notes` (
  `s_no` int NOT NULL AUTO_INCREMENT,
  `sender_id` varchar(40) COLLATE utf8mb4_general_ci NOT NULL,
  `editor_id` varchar(40) COLLATE utf8mb4_general_ci NOT NULL,
  `class` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `subject` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `title` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `comment` varchar(1000) COLLATE utf8mb4_general_ci NOT NULL,
  `file` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `timestamp` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`s_no`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notes`
--

INSERT INTO `notes` (`s_no`, `sender_id`, `editor_id`, `class`, `subject`, `title`, `comment`, `file`, `timestamp`) VALUES
(1, 'A9876543210', 'A9876543210', '12c', 'Hindi', 'Hindi Homework ', 'do this on time', 'A98765432101718791715.png', '2024-06-19 15:38:35');

-- --------------------------------------------------------

--
-- Table structure for table `notice`
--

DROP TABLE IF EXISTS `notice`;
CREATE TABLE IF NOT EXISTS `notice` (
  `s_no` int NOT NULL AUTO_INCREMENT,
  `sender_id` varchar(40) COLLATE utf8mb4_general_ci NOT NULL,
  `editor_id` varchar(40) COLLATE utf8mb4_general_ci NOT NULL,
  `title` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `body` varchar(1000) COLLATE utf8mb4_general_ci NOT NULL,
  `file` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `importance` varchar(5) COLLATE utf8mb4_general_ci NOT NULL DEFAULT '1',
  `timestamp` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `role` varchar(11) COLLATE utf8mb4_general_ci NOT NULL,
  `class` varchar(11) COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`s_no`)
) ENGINE=InnoDB AUTO_INCREMENT=55 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notice`
--

INSERT INTO `notice` (`s_no`, `sender_id`, `editor_id`, `title`, `body`, `file`, `importance`, `timestamp`, `role`, `class`) VALUES
(51, 'A9876543210', 'A9876543210', 'Notice title', 'body', 'A98765432101718791385.png', '2', '2024-06-19 15:33:05', '', ''),
(52, 'A9876543210', 'A9876543210', 'Title 2', 'body 2', 'A98765432101718791411.png', '3', '2024-06-19 15:33:31', '', ''),
(53, 'A9876543210', 'A9876543210', 'Holiday notice', 'enjoy your holidays', 'A98765432101718791447.png', '1', '2024-06-19 15:34:07', '', ''),
(54, 'A9876543210', 'A9876543210', 'English Day', '27 Feb 2025', '', '3', '2025-02-23 21:31:44', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

DROP TABLE IF EXISTS `notifications`;
CREATE TABLE IF NOT EXISTS `notifications` (
  `s_no` int NOT NULL AUTO_INCREMENT,
  `sender_id` varchar(40) COLLATE utf8mb4_general_ci NOT NULL,
  `class` varchar(30) COLLATE utf8mb4_general_ci NOT NULL,
  `section` varchar(10) COLLATE utf8mb4_general_ci NOT NULL,
  `type` varchar(10) COLLATE utf8mb4_general_ci NOT NULL,
  `title` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `message` varchar(1000) COLLATE utf8mb4_general_ci NOT NULL,
  `file` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `datetime` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`s_no`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payroll`
--

DROP TABLE IF EXISTS `payroll`;
CREATE TABLE IF NOT EXISTS `payroll` (
  `s_no` int NOT NULL AUTO_INCREMENT,
  `id` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `amount` int NOT NULL,
  `date` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `account_no` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ifsc_code` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`s_no`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reminders`
--

DROP TABLE IF EXISTS `reminders`;
CREATE TABLE IF NOT EXISTS `reminders` (
  `s_no` int NOT NULL AUTO_INCREMENT,
  `id` varchar(40) NOT NULL,
  `message` varchar(2000) NOT NULL,
  `status` varchar(15) NOT NULL DEFAULT 'pending',
  PRIMARY KEY (`s_no`)
) ENGINE=InnoDB AUTO_INCREMENT=72 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `reminders`
--

INSERT INTO `reminders` (`s_no`, `id`, `message`, `status`) VALUES
(68, 'T1718791191', 'Post a homework daily', 'completed'),
(69, 'T1718791191', 'principal meeting', 'pending'),
(70, 'A9876543210', 'Reminder for myself : have a good day', 'pending'),
(71, 'A9876543210', '\nBest of luck', 'completed');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

DROP TABLE IF EXISTS `students`;
CREATE TABLE IF NOT EXISTS `students` (
  `s_no` int NOT NULL AUTO_INCREMENT,
  `id` varchar(40) COLLATE utf8mb4_general_ci NOT NULL,
  `fname` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `lname` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `gender` varchar(10) COLLATE utf8mb4_general_ci NOT NULL,
  `class` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `section` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `dob` varchar(15) COLLATE utf8mb4_general_ci NOT NULL,
  `image` varchar(50) COLLATE utf8mb4_general_ci NOT NULL DEFAULT '1701517055user.png',
  `phone` varchar(15) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `address` varchar(200) COLLATE utf8mb4_general_ci NOT NULL,
  `city` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `zip` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `state` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `request_date` varchar(30) COLLATE utf8mb4_general_ci NOT NULL,
  `request_time` varchar(30) COLLATE utf8mb4_general_ci NOT NULL,
  `request` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `birth_certificate` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `admission_document` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `admission_no` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `admission_date` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `full_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `initial_name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`s_no`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`s_no`, `id`, `fname`, `lname`, `gender`, `class`, `section`, `dob`, `image`, `phone`, `email`, `address`, `city`, `zip`, `state`, `request_date`, `request_time`, `request`, `birth_certificate`, `admission_document`, `admission_no`, `admission_date`, `full_name`, `initial_name`) VALUES
(13, 'S1740646309', 'Chalana', 'Kaluararchchi', 'Male', '12', 'B', '27-06-2001', 'S17406463091740646309.jpeg', '0711489159', 'chalanaravishka2000@gmail.com', '575 Divlapitiya', 'Veyangoda', '11114', 'North-Western', '', '', '', '', 'S17406463091740646309.jpg', '21', '11-02-2025', 'Chalana Ravishka Kaluarachchi', 'C R Kaluararchchi');

-- --------------------------------------------------------

--
-- Table structure for table `student_guardian`
--

DROP TABLE IF EXISTS `student_guardian`;
CREATE TABLE IF NOT EXISTS `student_guardian` (
  `s_no` int NOT NULL AUTO_INCREMENT,
  `id` varchar(40) COLLATE utf8mb4_general_ci NOT NULL,
  `gname` varchar(200) COLLATE utf8mb4_general_ci NOT NULL,
  `gphone` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `gaddress` varchar(200) COLLATE utf8mb4_general_ci NOT NULL,
  `gcity` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `gzip` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `relation` varchar(256) COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`s_no`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `student_guardian`
--

INSERT INTO `student_guardian` (`s_no`, `id`, `gname`, `gphone`, `gaddress`, `gcity`, `gzip`, `relation`) VALUES
(1, 'S1718791292', 'Regan Clemons', '4567894562', 'Eum sit et laboriosa', 'Abbot', 'Hunter', 'Culpa odio laboriosa'),
(2, 'S1740120300', 'C P K Kaluarachchi', '0711111111', '575/20 Divlapitiya', 'Veyangoda', '11114', 'Farther'),
(4, 'S1740389225', 'C P K Kaluarachchi', '0711111111', '575/20 Divlapitiya', 'Veyangoda', '11114', 'Farther'),
(5, 'S1740458136', 'C P K Kaluarachchi', '0711111111', '575/20 Divlapitiya', 'Veyangoda', '11114', 'Farther'),
(6, 'S1740504889', 'C P K Kaluarachchi', '0711111111', '575/20 Divlapitiya', 'Veyangoda', '11114', 'Farther'),
(7, 'S1740505694', 'C P K Kaluarachchi', '0778484256', '575/20 Divlapitiya', 'Veyangoda', '11114', 'Farther'),
(8, 'S1740506632', 'C P K Kaluarachchi', '0711111111', '575/20 Divlapitiya', 'Veyangoda', '11114', 'Farther'),
(9, 'S1740507035', 'C P K Kaluarachchi', '0778484256', '575/20 Divlapitiya', 'Veyangoda', '11114', 'Farther'),
(10, 'S1740559698', 'C P K Kaluarachchi', '0711111111', '575/20 Divlapitiya', 'Veyangoda', '11114', 'Farther'),
(11, 'S1740559857', 'C P K Kaluarachchi', '0778484256', '575/20 Divlapitiya', 'Veyangoda', '11114', 'Farther'),
(13, 'S1740646309', 'C P K Kaluarachchi', '0711111111', '575/20 Divlapitiya', 'Veyangoda', '11114', 'Farther');

-- --------------------------------------------------------

--
-- Table structure for table `subjects`
--

DROP TABLE IF EXISTS `subjects`;
CREATE TABLE IF NOT EXISTS `subjects` (
  `s_no` int NOT NULL AUTO_INCREMENT,
  `subject_id` varchar(40) COLLATE utf8mb4_general_ci NOT NULL,
  `subject_name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `class` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`s_no`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `subjects`
--

INSERT INTO `subjects` (`s_no`, `subject_id`, `subject_name`, `class`) VALUES
(2, '12c6672ac9c45d68', 'Commerce', '12c'),
(3, '12c6672aca78c3c7', 'English', '12c'),
(4, '12c67b8212493f8e', 'Sinhala', '12c'),
(5, '1067b8baad3f208', 'sinhala', '10');

-- --------------------------------------------------------

--
-- Table structure for table `syllabus`
--

DROP TABLE IF EXISTS `syllabus`;
CREATE TABLE IF NOT EXISTS `syllabus` (
  `s_no` int NOT NULL AUTO_INCREMENT,
  `class` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `subject` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `file` varchar(100) COLLATE utf8mb4_general_ci NOT NULL DEFAULT '-1',
  PRIMARY KEY (`s_no`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `syllabus`
--

INSERT INTO `syllabus` (`s_no`, `class`, `subject`, `file`) VALUES
(12, '12c', 'Hindi', 'T17187911911718792274.png'),
(13, '12c', 'English', 'T17187911911718792285.png');

-- --------------------------------------------------------

--
-- Table structure for table `teachers`
--

DROP TABLE IF EXISTS `teachers`;
CREATE TABLE IF NOT EXISTS `teachers` (
  `s_no` int NOT NULL AUTO_INCREMENT,
  `id` varchar(40) NOT NULL,
  `fname` varchar(100) NOT NULL,
  `lname` varchar(100) NOT NULL,
  `father` varchar(150) NOT NULL,
  `subject` varchar(50) NOT NULL,
  `gender` varchar(10) NOT NULL,
  `dob` varchar(20) NOT NULL,
  `image` varchar(30) NOT NULL DEFAULT '1701517055user.png',
  `phone` varchar(20) NOT NULL,
  `email` varchar(50) NOT NULL,
  `address` varchar(512) NOT NULL,
  `city` varchar(50) NOT NULL,
  `zip` varchar(20) NOT NULL,
  `state` varchar(50) NOT NULL,
  `class` varchar(20) NOT NULL,
  `section` varchar(20) NOT NULL,
  PRIMARY KEY (`s_no`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `teachers`
--

INSERT INTO `teachers` (`s_no`, `id`, `fname`, `lname`, `father`, `subject`, `gender`, `dob`, `image`, `phone`, `email`, `address`, `city`, `zip`, `state`, `class`, `section`) VALUES
(1, 'T1718791191', 'teacher', 'kumar', '', 'Hindi', 'Male', '19-06-2024', 'T17187911911718792416.png', '7896541230', 'teacher@gmail.com', 'near admins house', 'home town', '478548', 'Delhi', '12c', 'A'),
(2, 'T1740159967', 'malkanthi', 'Priyangani', '', 'sinhala', 'Male', '15-02-1995', '1701517055user.png', '0711489159', 'nidinawo@gmail.com', '575 Divlapitiya', 'Veyangoda', '11114', 'UP', '10', 'A');

-- --------------------------------------------------------

--
-- Table structure for table `teacher_guardian`
--

DROP TABLE IF EXISTS `teacher_guardian`;
CREATE TABLE IF NOT EXISTS `teacher_guardian` (
  `s_no` int NOT NULL AUTO_INCREMENT,
  `id` varchar(40) NOT NULL,
  `gname` varchar(256) NOT NULL,
  `gphone` varchar(20) NOT NULL,
  `gaddress` varchar(256) NOT NULL,
  `gcity` varchar(50) NOT NULL,
  `gzip` varchar(20) NOT NULL,
  `relation` varchar(100) NOT NULL,
  PRIMARY KEY (`s_no`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `teacher_guardian`
--

INSERT INTO `teacher_guardian` (`s_no`, `id`, `gname`, `gphone`, `gaddress`, `gcity`, `gzip`, `relation`) VALUES
(1, 'T1718791191', 'Velma Walker', '1234567895', 'Sit voluptas nisi v', 'Maggie', 'Mckee', 'Consequatur Volupta'),
(2, 'T1740159967', 'C P K Kaluarachchi', '0711111111', '575/20 Divlapitiya', 'Veyangoda', '11114', 'Farther');

-- --------------------------------------------------------

--
-- Table structure for table `time_table`
--

DROP TABLE IF EXISTS `time_table`;
CREATE TABLE IF NOT EXISTS `time_table` (
  `s_no` int NOT NULL AUTO_INCREMENT,
  `class` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `section` varchar(10) COLLATE utf8mb4_general_ci NOT NULL,
  `start_time` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `end_time` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `mon` varchar(30) COLLATE utf8mb4_general_ci NOT NULL,
  `tue` varchar(30) COLLATE utf8mb4_general_ci NOT NULL,
  `wed` varchar(30) COLLATE utf8mb4_general_ci NOT NULL,
  `thu` varchar(30) COLLATE utf8mb4_general_ci NOT NULL,
  `fri` varchar(30) COLLATE utf8mb4_general_ci NOT NULL,
  `sat` varchar(30) COLLATE utf8mb4_general_ci NOT NULL,
  `editor_id` varchar(40) COLLATE utf8mb4_general_ci NOT NULL,
  `timestamp` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`s_no`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `time_table`
--

INSERT INTO `time_table` (`s_no`, `class`, `section`, `start_time`, `end_time`, `mon`, `tue`, `wed`, `thu`, `fri`, `sat`, `editor_id`, `timestamp`) VALUES
(1, '12c', 'A', '07:00', '08:00', 'Hindi', '', '', '', '', '', 'A9876543210', '2024-06-19 15:37:37'),
(2, '12c', 'A', '08:00', '09:00', 'English', '', '', '', '', '', 'A9876543210', '2024-06-19 15:37:37'),
(3, '12c', 'A', '09:00', '10:00', 'Math', '', '', '', '', '', 'A9876543210', '2024-06-19 15:37:37'),
(4, '12c', 'A', '10:00', '11:00', 'Hindi', '', '', '', '', '', 'A9876543210', '2024-06-19 15:37:37'),
(5, '12c', 'A', '11:00', '12:00', 'English', '', '', '', '', '', 'A9876543210', '2024-06-19 15:37:37'),
(6, '12c', 'A', '12:00', '01:00', 'Commerce', '', '', '', '', '', 'A9876543210', '2024-06-19 15:37:37'),
(7, '12c', 'A', '01:00', '02:00', 'Commerce', '', '', '', '', '', 'A9876543210', '2024-06-19 15:37:37'),
(8, '12c', 'A', '02:00', '03:00', 'Hindi', '', '', '', '', '', 'A9876543210', '2024-06-19 15:37:37'),
(9, '11c', 'A', '', '', '', '', '', '', '', '', 'A9876543210', '2025-02-21 12:16:43'),
(10, '11c', 'A', '', '', '', '', '', '', '', '', 'A9876543210', '2025-02-21 12:16:43'),
(11, '11c', 'A', '', '', '', '', '', '', '', '', 'A9876543210', '2025-02-21 12:16:43'),
(12, '11c', 'A', '', '', '', '', '', '', '', '', 'A9876543210', '2025-02-21 12:16:43'),
(13, '11c', 'A', '', '', '', '', '', '', '', '', 'A9876543210', '2025-02-21 12:16:43'),
(14, '11c', 'A', '', '', '', '', '', '', '', '', 'A9876543210', '2025-02-21 12:16:43'),
(15, '11c', 'A', '', '', '', '', '', '', '', '', 'A9876543210', '2025-02-21 12:16:43'),
(16, '11c', 'A', '', '', '', '', '', '', '', '', 'A9876543210', '2025-02-21 12:16:43');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `s_no` int NOT NULL AUTO_INCREMENT,
  `id` varchar(40) NOT NULL,
  `email` varchar(256) NOT NULL,
  `password_hash` varchar(700) NOT NULL,
  `role` varchar(20) NOT NULL,
  `theme` varchar(20) NOT NULL DEFAULT 'light',
  PRIMARY KEY (`s_no`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`s_no`, `id`, `email`, `password_hash`, `role`, `theme`) VALUES
(1, 'A9876543210', 'admin@gmail.com', '$2y$10$XuzEh.vng4rRSOtIWU/ekOZIwhJAgvrwd2gRcZ7PZGR/jFNaYOyR2', 'admin', 'light'),
(2, 'T1718791191', 'teacher@gmail.com', '$2y$10$2MrhbQa30mll8mKG6LPyjuI7CQPC4abCvqrSvczxXVRu4RVueRfoe', 'teacher', 'light'),
(3, 'S1718791292', 'student@gmail.com', '$2y$10$2MrhbQa30mll8mKG6LPyjuI7CQPC4abCvqrSvczxXVRu4RVueRfoe', 'student', 'light'),
(4, 'O7898987845', 'owner@gmail.com', '$2y$10$2MrhbQa30mll8mKG6LPyjuI7CQPC4abCvqrSvczxXVRu4RVueRfoe', 'owner', 'light'),
(5, 'S1740120300', 'chalanaravishka10@gmail.com', '$2y$10$ufyfjm5JWozG/qDDNvJRlOdppOsgXfbrtNulJIK0zav2wQ.LEQocy', 'student', 'light'),
(8, 'S1740389225', 'chalanaravishka27@gmail.com', '$2y$10$fyn0R17gimPiKteGhWrdFeCWxEPW3JKZZ4/RW8j1NXsfuWaA0sXDW', 'student', 'light'),
(9, 'S1740458136', 'chalanaravishka11@gmail.com', '$2y$10$jfiaRlAiTsYla8F3O2zkoeJWaSlE3s.dOfQ8cLGO7.1TAQ2Daridm', 'student', 'light'),
(10, 'S1740504889', 'nidinawoooo@gmail.com', '$2y$10$SlaT1sPON/NSz0UGWUBKEOB7ggatwRD9d1x2xFBTUiHyr/I0o91Am', 'student', 'light'),
(11, 'S1740505694', 'chalanaravishka1000@gmail.com', '$2y$10$waIhZXmQ02b7UHmgwZzUUecLkxholiUAzzDRiQ.wA56YXt3XXEIN.', 'student', 'light'),
(12, 'S1740506632', 'chalanaravishka10g@gmail.com', '$2y$10$ijk04Y16GAlh6XeBiuF7cujdLZ8gbPwlsPV.BCKYVyG2vCtMkIiZu', 'student', 'light'),
(13, 'S1740507035', 'chalanaravishka10cc@gmail.com', '$2y$10$jXrmUzuXrt7sj4d1pLPEM.tWtBez6hSMdxHghln2iUf1QXsUaoH9S', 'student', 'light'),
(14, 'S1740559698', 'chalanaravishka2799@gmail.com', '$2y$10$bxOoo.tgJ2EQHzS.2oiLuOuDYG6LXztWnrCvsYotR4Iy.AuxpnGJK', 'student', 'light'),
(15, 'S1740559857', 'chalanaravishka2@gmail.com', '$2y$10$OHil7vXwPHWLQ.B4W3AwY.asinObpZLQEjM8FE0s8WipCXqn5GuK2', 'student', 'light'),
(17, 'S1740646309', 'chalanaravishka2000@gmail.com', '$2y$10$9YMRayEs8SkHqYIXail4BemfXDSNXUSrEGdk3yCh56Clw6pyZGu.i', 'student', 'light');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
