-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 21, 2026 at 01:43 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `nims`
--

-- --------------------------------------------------------

--
-- Table structure for table `attendance`
--

CREATE TABLE `attendance` (
  `id` int(11) NOT NULL,
  `grade` varchar(50) NOT NULL,
  `subjects` varchar(100) NOT NULL,
  `student_id` int(11) DEFAULT NULL,
  `attendance_date` date DEFAULT NULL,
  `status` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `classfee`
--

CREATE TABLE `classfee` (
  `id` int(11) NOT NULL,
  `student_id` int(11) DEFAULT NULL,
  `student_name` varchar(100) DEFAULT NULL,
  `contact_number` varchar(20) DEFAULT NULL,
  `grade` varchar(20) DEFAULT NULL,
  `months` varchar(100) NOT NULL,
  `total_fee` double DEFAULT NULL,
  `amount_paid` double DEFAULT NULL,
  `balance_due` double DEFAULT NULL,
  `status` varchar(20) DEFAULT NULL,
  `paid_on` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `classfee`
--

INSERT INTO `classfee` (`id`, `student_id`, `student_name`, `contact_number`, `grade`, `months`, `total_fee`, `amount_paid`, `balance_due`, `status`, `paid_on`) VALUES
(87, 29, 'Saman Perera', '0771234567', 'Grade 2', 'July', 800, 1000, -200, 'Fully Paid', '2025-07-23'),
(88, 30, 'Nimali Seneviratne', '0789876543', 'Grade 3', 'July', 1600, 2000, -400, 'Fully Paid', '2025-07-23'),
(89, 31, 'Kasun Ranasinghe', '0754321987', 'Grade 4', 'July', 800, 1000, -200, 'Fully Paid', '2025-07-23'),
(90, 31, 'Kasun Ranasinghe', '0754321987', 'Grade 4', 'June', 800, 1000, -200, 'Fully Paid', '2025-07-23'),
(91, 32, 'Dilani Fernando', '0719876543', 'Grade 5', 'July', 800, 1000, -200, 'Fully Paid', '2025-07-23'),
(92, 33, 'Chathurika Jayasinghe', '0776543210', 'Grade 6', 'July', 1000, 1000, 0, 'Fully Paid', '2025-07-23'),
(93, 35, 'Kumara Kumara', '0765432198', 'Grade 8', 'July', 2000, 2000, 0, 'Fully Paid', '2025-07-23'),
(94, 36, 'Hasini Mendis', '0781234567', 'Grade 9', 'July', 1000, 1000, 0, 'Fully Paid', '2025-07-23'),
(95, 51, 'Niroshan Silva', '0776543210', 'Grade 11', 'July', 1000, 1000, 0, 'Fully Paid', '2025-07-23'),
(96, 32, 'Dilani Fernando', '0719876543', 'Grade 5', 'August', 800, 1000, -200, 'Fully Paid', '2025-08-28'),
(97, 31, 'Kasun Ranasinghe', '0754321987', 'Grade 4', 'August', 800, 1000, -200, 'Fully Paid', '2025-08-28'),
(98, 32, 'Dilani Fernando', '0719876543', 'Grade 5', 'August', 800, 1000, -200, 'Fully Paid', '2025-08-29');

-- --------------------------------------------------------

--
-- Table structure for table `classfee_subjects`
--

CREATE TABLE `classfee_subjects` (
  `id` int(11) NOT NULL,
  `classfee_id` int(11) DEFAULT NULL,
  `subject_name` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `classfee_subjects`
--

INSERT INTO `classfee_subjects` (`id`, `classfee_id`, `subject_name`) VALUES
(227, 87, 'English 1-5'),
(228, 88, 'English 1-5'),
(229, 88, 'Shishyathwa 3-5'),
(230, 89, 'English 1-5'),
(231, 90, 'Shishyathwa 3-5'),
(232, 91, 'Shishyathwa 3-5'),
(233, 92, 'Science - OL'),
(234, 93, 'Sinhala - OL'),
(235, 93, 'Science - OL'),
(236, 94, 'History - OL'),
(237, 95, 'Commerce - OL'),
(238, 96, 'Shishyathwa 3-5'),
(239, 97, 'Shishyathwa 3-5'),
(240, 98, 'Shishyathwa 3-5');

-- --------------------------------------------------------

--
-- Table structure for table `class_list`
--

CREATE TABLE `class_list` (
  `id` int(11) NOT NULL,
  `grade` varchar(20) NOT NULL,
  `subject` varchar(100) NOT NULL,
  `teacher_name` varchar(100) NOT NULL,
  `student_count` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `class_list`
--

INSERT INTO `class_list` (`id`, `grade`, `subject`, `teacher_name`, `student_count`) VALUES
(30, 'Grade 1', 'English 1-5', 'Nimal Perera', 4),
(31, 'Grade 2', 'English 1-5', 'Nimal Perera', 1),
(32, 'Grade 3', 'English 1-5', 'Nimal Perera', 1),
(33, 'Grade 3', 'Shishyathwa 3-5', 'Kamal Jayasinghe', 1),
(34, 'Grade 4', 'English 1-5', 'Nimal Perera', 1),
(35, 'Grade 4', 'Shishyathwa 3-5', 'Kamal Jayasinghe', 1),
(36, 'Grade 5', 'English 1-5', 'Nimal Perera', 1),
(37, 'Grade 5', 'Shishyathwa 3-5', 'Kamal Jayasinghe', 4),
(38, 'Grade 6', 'Science - OL', 'Ruwan Fernando', 5),
(39, 'Grade 6', 'Mathematics - OL', 'Harsha Wickramasinghe', 6),
(40, 'Grade 6', 'History - OL', 'Dilani Rathnayake', 1),
(41, 'Grade 7', 'Sinhala - OL', 'Samanthi Silva', 4),
(42, 'Grade 7', 'Science - OL', 'Ruwan Fernando', 2),
(43, 'Grade 7', 'Mathematics - OL', 'Harsha Wickramasinghe', 3),
(44, 'Grade 8', 'Sinhala - OL', 'Samanthi Silva', 3),
(45, 'Grade 8', 'Science - OL', 'Ruwan Fernando', 3),
(46, 'Grade 8', 'Mathematics - OL', 'Harsha Wickramasinghe', 2),
(47, 'Grade 8', 'History - OL', 'Dilani Rathnayake', 4),
(48, 'Grade 9', 'Sinhala - OL', 'Samanthi Silva', 3),
(49, 'Grade 9', 'Science - OL', 'Ruwan Fernando', 3),
(50, 'Grade 9', 'Mathematics - OL', 'Harsha Wickramasinghe', 4),
(51, 'Grade 9', 'History - OL', 'Dilani Rathnayake', 7),
(52, 'Grade 10', 'History - OL', 'Dilani Rathnayake', 2),
(53, 'Grade 10', 'Commerce - OL', 'Kavindu Dias', 2),
(54, 'Grade 10', 'ICT - OL', 'Nirosha Senanayake', 2),
(55, 'Grade 10', 'Tamil - OL', 'Yasodha Thushari', 2),
(56, 'Grade 11', 'Science - OL', 'Ruwan Fernando', 1),
(57, 'Grade 11', 'Mathematics - OL', 'Harsha Wickramasinghe', 1),
(58, 'Grade 11', 'History - OL', 'Dilani Rathnayake', 1),
(59, 'Grade 11', 'Commerce - OL', 'Kavindu Dias', 1),
(60, 'Grade 11', 'Tamil - OL', 'Yasodha Thushari', 1),
(61, 'Grade 12', 'Accounting', 'Janaka Karunaratne', 2),
(62, 'Grade 12', 'Economics', 'Sanduni Herath', 1);

-- --------------------------------------------------------

--
-- Table structure for table `grades`
--

CREATE TABLE `grades` (
  `id` int(11) NOT NULL,
  `grade_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `grades`
--

INSERT INTO `grades` (`id`, `grade_name`) VALUES
(1, 'Grade 1'),
(2, 'Grade 2'),
(3, 'Grade 3'),
(4, 'Grade 4'),
(5, 'Grade 5'),
(6, 'Grade 6'),
(7, 'Grade 7'),
(8, 'Grade 8'),
(9, 'Grade 9'),
(10, 'Grade 10'),
(11, 'Grade 11'),
(12, 'Grade 12');

-- --------------------------------------------------------

--
-- Table structure for table `payroll`
--

CREATE TABLE `payroll` (
  `id` int(11) NOT NULL,
  `teacher_id` int(11) NOT NULL,
  `payroll_type` varchar(50) NOT NULL,
  `from_date` date NOT NULL,
  `to_date` date NOT NULL,
  `grade` varchar(20) NOT NULL,
  `subject` varchar(100) NOT NULL,
  `fee_per_student` decimal(10,2) NOT NULL,
  `paid_students` int(11) NOT NULL,
  `unpaid_students` int(11) NOT NULL,
  `last_month_fee` int(11) NOT NULL,
  `month` enum('January','February','March','April','May','June','July','August','September','October','November','December') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `total_fee` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payroll`
--

INSERT INTO `payroll` (`id`, `teacher_id`, `payroll_type`, `from_date`, `to_date`, `grade`, `subject`, `fee_per_student`, `paid_students`, `unpaid_students`, `last_month_fee`, `month`, `created_at`, `total_fee`) VALUES
(35, 19, 'Weekly', '2025-07-16', '2025-07-24', 'Grade 2', 'English 1-5', 800.00, 1, 0, 0, 'July', '2025-07-23 10:01:29', 800.00),
(36, 22, 'Monthly', '2025-07-16', '2025-07-24', 'Grade 6', 'Science - OL', 1000.00, 1, 4, 0, 'July', '2025-07-23 10:55:58', 1000.00),
(41, 20, 'monthly', '2025-08-01', '2025-08-31', 'Grade 5', 'Shishyathwa 3-5', 800.00, 1, 3, 0, 'August', '2025-08-28 16:36:02', 800.00);

-- --------------------------------------------------------

--
-- Table structure for table `qr_subject`
--

CREATE TABLE `qr_subject` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `subject_name` varchar(100) NOT NULL,
  `paid_status` varchar(50) NOT NULL,
  `month` varchar(20) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `qr_subject`
--

INSERT INTO `qr_subject` (`id`, `student_id`, `subject_name`, `paid_status`, `month`, `created_at`) VALUES
(35, 30, 'English 1-5', 'Paid', 'January', '2025-07-23 15:57:25'),
(36, 30, 'Shishyathwa 3-5', 'Paid', 'January', '2025-07-23 15:57:25');

-- --------------------------------------------------------

--
-- Table structure for table `regfee_payment`
--

CREATE TABLE `regfee_payment` (
  `id` int(11) NOT NULL,
  `student_id` int(11) DEFAULT NULL,
  `grade` varchar(20) DEFAULT NULL,
  `total_fee` decimal(10,2) DEFAULT NULL,
  `amount_paid` decimal(10,2) DEFAULT NULL,
  `balance_due` decimal(10,2) DEFAULT NULL,
  `status` varchar(20) DEFAULT NULL,
  `paid_on` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `regfee_payment`
--

INSERT INTO `regfee_payment` (`id`, `student_id`, `grade`, `total_fee`, `amount_paid`, `balance_due`, `status`, `paid_on`) VALUES
(19, 29, 'Grade 2', 1500.00, 2000.00, -500.00, 'Fully Paid', '2025-07-23'),
(20, 30, 'Grade 3', 1500.00, 1500.00, 0.00, 'Fully Paid', '2025-07-24'),
(21, 31, 'Grade 4', 1500.00, 2000.00, -500.00, 'Fully Paid', '2025-07-24'),
(22, 32, 'Grade 5', 1500.00, 1500.00, 0.00, 'Fully Paid', '2025-07-25'),
(23, 33, 'Grade 6', 1500.00, 2000.00, -500.00, 'Fully Paid', '2025-07-25'),
(24, 35, 'Grade 8', 1500.00, 1500.00, 0.00, 'Fully Paid', '2025-07-26'),
(25, 36, 'Grade 9', 1500.00, 2000.00, -500.00, 'Fully Paid', '2025-07-26'),
(26, 37, 'Grade 10', 1500.00, 1500.00, 0.00, 'Fully Paid', '2025-07-27'),
(27, 38, 'Grade 11', 1500.00, 2000.00, -500.00, 'Fully Paid', '2025-07-27'),
(28, 39, 'Grade 1', 1500.00, 1500.00, 0.00, 'Fully Paid', '2025-07-28'),
(29, 40, 'Grade 12', 1500.00, 2000.00, -500.00, 'Fully Paid', '2025-07-28'),
(30, 41, 'Grade 8', 1500.00, 1500.00, 0.00, 'Fully Paid', '2025-07-29'),
(31, 42, 'Grade 9', 1500.00, 2000.00, -500.00, 'Fully Paid', '2025-07-29'),
(32, 43, 'Grade 7', 1500.00, 1500.00, 0.00, 'Fully Paid', '2025-07-30'),
(33, 44, 'Grade 6', 1500.00, 2000.00, -500.00, 'Fully Paid', '2025-07-30'),
(34, 45, 'Grade 10', 1500.00, 1500.00, 0.00, 'Fully Paid', '2025-07-31'),
(35, 46, 'Grade 8', 1500.00, 2000.00, -500.00, 'Fully Paid', '2025-07-31'),
(36, 47, 'Grade 9', 1500.00, 1500.00, 0.00, 'Fully Paid', '2025-08-01'),
(37, 48, 'Grade 6', 1500.00, 2000.00, -500.00, 'Fully Paid', '2025-08-01'),
(38, 49, 'Grade 7', 1500.00, 1500.00, 0.00, 'Fully Paid', '2025-08-02'),
(39, 50, 'Grade 8', 1500.00, 2000.00, -500.00, 'Fully Paid', '2025-08-02'),
(40, 51, 'Grade 11', 1500.00, 1500.00, 0.00, 'Fully Paid', '2025-08-03'),
(41, 52, 'Grade 10', 1500.00, 2000.00, -500.00, 'Fully Paid', '2025-08-03'),
(42, 53, 'Grade 6', 1500.00, 1500.00, 0.00, 'Fully Paid', '2025-08-04'),
(43, 54, 'Grade 5', 1500.00, 2000.00, -500.00, 'Fully Paid', '2025-08-04'),
(44, 55, 'Grade 9', 1500.00, 1500.00, 0.00, 'Fully Paid', '2025-08-05'),
(45, 56, 'Grade 7', 1500.00, 2000.00, -500.00, 'Fully Paid', '2025-08-05'),
(46, 57, 'Grade 8', 1500.00, 1500.00, 0.00, 'Fully Paid', '2025-08-06'),
(47, 58, 'Grade 6', 1500.00, 2000.00, -500.00, 'Fully Paid', '2025-08-06'),
(48, 59, 'Grade 12', 1500.00, 1500.00, 0.00, 'Fully Paid', '2025-08-07'),
(49, 60, 'Grade 9', 1500.00, 2000.00, -500.00, 'Fully Paid', '2025-08-07'),
(50, 61, 'Grade 7', 1500.00, 1500.00, 0.00, 'Fully Paid', '2025-08-08'),
(51, 62, 'Grade 6', 1500.00, 2000.00, -500.00, 'Fully Paid', '2025-08-08'),
(52, 63, 'Grade 5', 1500.00, 1500.00, 0.00, 'Fully Paid', '2025-08-09'),
(53, 64, 'Grade 9', 1500.00, 2000.00, -500.00, 'Fully Paid', '2025-08-09'),
(54, 65, 'Grade 7', 1500.00, 1500.00, 0.00, 'Fully Paid', '2025-08-10'),
(55, 66, 'Grade 6', 1500.00, 2000.00, -500.00, 'Fully Paid', '2025-08-10'),
(56, 67, 'Grade 5', 1500.00, 1500.00, 0.00, 'Fully Paid', '2025-08-11'),
(57, 68, 'Grade 12', 1500.00, 2000.00, -500.00, 'Fully Paid', '2025-08-11'),
(58, 69, 'Grade 8', 1500.00, 1500.00, 0.00, 'Fully Paid', '2025-08-12'),
(59, 70, 'Grade 9', 1500.00, 2000.00, -500.00, 'Fully Paid', '2025-08-12'),
(60, 71, 'Grade 7', 1500.00, 1500.00, 0.00, 'Fully Paid', '2025-08-13'),
(61, 72, 'Grade 6', 1500.00, 2000.00, -500.00, 'Fully Paid', '2025-08-13'),
(62, 73, 'Grade 10', 1500.00, 1500.00, 0.00, 'Fully Paid', '2025-08-14'),
(63, 74, 'Grade 8', 1500.00, 2000.00, -500.00, 'Fully Paid', '2025-08-14'),
(64, 75, 'Grade 9', 1500.00, 1500.00, 0.00, 'Fully Paid', '2025-08-15'),
(66, 32, 'Grade 5', 1000.00, 1000.00, 0.00, 'Fully Paid', '2025-08-29');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `first_name` varchar(100) DEFAULT NULL,
  `last_name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `gender` varchar(10) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `parent_name` varchar(100) DEFAULT NULL,
  `parent_contact` varchar(20) DEFAULT NULL,
  `grade` varchar(20) DEFAULT NULL,
  `contact` varchar(20) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `first_name`, `last_name`, `email`, `gender`, `dob`, `parent_name`, `parent_contact`, `grade`, `contact`, `address`, `created_at`) VALUES
(29, 'Saman', 'Perera', 'saman.perera@example.com', 'Male', '2017-01-15', 'Susila', '0712345678', 'Grade 2', '0771234567', '45 Park Road', '2025-05-08 05:50:00'),
(30, 'Nimali', 'Seneviratne', 'nimali.seneviratne@example.com', 'Female', '2016-11-25', 'Sunil', '0709876543', 'Grade 3', '0789876543', '10 River Lane', '2025-05-08 06:45:12'),
(31, 'Kasun', 'Ranasinghe', 'kasun.ranasinghe@example.com', 'Male', '2015-03-03', 'Sarath', '0765432198', 'Grade 4', '0754321987', '22 Hill Street', '2025-05-08 08:05:20'),
(32, 'Dilani', 'Fernando', 'dilani.fernando@example.com', 'Female', '2014-06-07', 'Suneth', '0713456789', 'Grade 5', '0719876543', '88 Lake Avenue', '2025-05-09 04:15:00'),
(33, 'Chathurika', 'Jayasinghe', 'chathurika.j@example.com', 'Female', '2013-04-18', 'Rohan', '0723456789', 'Grade 6', '0776543210', '14 Ocean View', '2025-05-10 08:52:30'),
(35, 'Kumara', 'Kumara', 'kumara.k@example.com', 'Male', '2011-01-05', 'Amara', '0712345987', 'Grade 8', '0765432198', '33 Palm Street', '2025-05-11 10:30:00'),
(36, 'Hasini', 'Mendis', 'hasini.mendis@example.com', 'Female', '2010-11-20', 'Sunil', '0720987654', 'Grade 9', '0781234567', '67 Maple Avenue', '2025-05-12 07:00:45'),
(37, 'Ravindu', 'Kariyawasam', 'ravindu.k@example.com', 'Male', '2009-05-22', 'Saman', '0767890123', 'Grade 10', '0778765432', '89 King Street', '2025-05-12 09:10:00'),
(38, 'Nadeesha', 'Wijesinghe', 'nadeesha.w@example.com', 'Female', '2008-09-10', 'Suneth', '0709871234', 'Grade 11', '0754321987', '21 Queen Road', '2025-05-13 03:45:25'),
(39, 'Sanduni', 'Perera', 'sanduni.perera@example.com', 'Female', '2018-02-15', 'Chandra', '0765432198', 'Grade 1', '0789876543', '34 Birch Street', '2025-05-14 02:30:00'),
(40, 'Prasanna', 'Senanayake', 'prasanna.s@example.com', 'Male', '2007-12-25', 'Kamal', '0701239876', 'Grade 12', '0756789012', '77 Elm Avenue', '2025-05-14 06:30:00'),
(41, 'Chamari', 'Gunawardena', 'chamari.g@example.com', 'Female', '2011-07-30', 'Sunil', '0710987654', 'Grade 8', '0765432198', '18 Oak Street', '2025-05-15 04:50:10'),
(42, 'Ajith', 'Silva', 'ajith.silva@example.com', 'Male', '2010-10-17', 'Nimal', '0723456789', 'Grade 9', '0776543210', '44 Willow Road', '2025-05-15 10:15:00'),
(43, 'Nishantha', 'Rajapaksha', 'nishantha.r@example.com', 'Male', '2012-08-05', 'Rohana', '0708765432', 'Grade 7', '0781234567', '50 Pine Street', '2025-05-16 04:00:30'),
(44, 'Thilini', 'Liyanage', 'thilini.liyanage@example.com', 'Female', '2013-03-14', 'Saman', '0719876543', 'Grade 6', '0754321987', '12 Cedar Lane', '2025-05-16 06:15:00'),
(45, 'Isuru', 'Jayawardena', 'isuru.j@example.com', 'Male', '2009-06-21', 'Suneth', '0765432109', 'Grade 10', '0712345987', '28 Spruce Road', '2025-05-17 03:00:00'),
(46, 'Ayesha', 'Fernando', 'ayesha.f@example.com', 'Female', '2011-01-11', 'Chandra', '0709876543', 'Grade 8', '0776543210', '16 Ash Street', '2025-05-17 04:30:00'),
(47, 'Ruwan', 'Perera', 'ruwan.perera@example.com', 'Male', '2010-04-18', 'Upul', '0712345678', 'Grade 9', '0781234567', '65 Cypress Avenue', '2025-05-18 04:10:20'),
(48, 'Samanthi', 'Dissanayake', 'samanthi.d@example.com', 'Female', '2013-12-30', 'Kamal', '0765432198', 'Grade 6', '0756789012', '20 Fir Lane', '2025-05-18 05:40:00'),
(49, 'Kamal', 'Fernando', 'kamal.f@example.com', 'Male', '2012-07-19', 'Sunil', '0701239876', 'Grade 7', '0719876543', '39 Poplar Street', '2025-05-19 05:00:00'),
(50, 'Niluka', 'Wijeratne', 'niluka.w@example.com', 'Female', '2011-05-22', 'Rohana', '0712345987', 'Grade 8', '0765432198', '25 Alder Road', '2025-05-19 06:45:00'),
(51, 'Niroshan', 'Silva', 'niroshan.silva@example.com', 'Male', '2008-10-10', 'Saman', '0709871234', 'Grade 11', '0776543210', '58 Redwood Street', '2025-05-20 02:30:00'),
(52, 'Umesh', 'Fernando', 'umesh.f@example.com', 'Male', '2009-03-25', 'Suneth', '0712345678', 'Grade 10', '0712345678', '37 Chestnut Lane', '2025-05-20 03:50:00'),
(53, 'Manjula', 'Kumara', 'manjula.k@example.com', 'Female', '2013-09-12', 'Kamal', '0765432198', 'Grade 6', '0756789012', '29 Walnut Street', '2025-05-21 06:15:00'),
(54, 'Rashmi', 'Senarath', 'rashmi.s@example.com', 'Female', '2014-06-07', 'Sunil', '0709876543', 'Grade 5', '0781234567', '14 Magnolia Road', '2025-05-21 07:30:00'),
(55, 'Chamara', 'Perera', 'chamara.p@example.com', 'Male', '2010-02-18', 'Upul', '0712345678', 'Grade 9', '0776543210', '41 Holly Lane', '2025-05-22 04:45:00'),
(56, 'Tharuka', 'Wijesinghe', 'tharuka.w@example.com', 'Female', '2012-11-01', 'Rohana', '0765432198', 'Grade 7', '0756789012', '53 Dogwood Street', '2025-05-22 06:00:00'),
(57, 'Keshan', 'Fernando', 'keshan.f@example.com', 'Male', '2011-07-23', 'Saman', '0709876543', 'Grade 8', '0781234567', '26 Holly Road', '2025-05-23 04:15:00'),
(58, 'Nishadi', 'Perera', 'nishadi.p@example.com', 'Female', '2013-05-05', 'Kamal', '0712345678', 'Grade 6', '0719876543', '18 Maple Avenue', '2025-05-23 06:30:00'),
(59, 'Pradeep', 'Jayawardena', 'pradeep.j@example.com', 'Male', '2007-09-30', 'Sunil', '0765432198', 'Grade 12', '0756789012', '44 Cedar Street', '2025-05-24 02:50:00'),
(60, 'Hiran', 'Gunasekara', 'hiran.g@example.com', 'Male', '2010-06-15', 'Rohana', '0709876543', 'Grade 9', '0781234567', '39 Ash Lane', '2025-05-24 05:05:00'),
(61, 'Sandun', 'Fernando', 'sandun.f@example.com', 'Male', '2012-12-07', 'Upul', '0712345678', 'Grade 7', '0756789012', '30 Oak Road', '2025-05-25 03:40:00'),
(62, 'Dilani', 'Senarath', 'dilani.s@example.com', 'Female', '2013-08-28', 'Suneth', '0765432198', 'Grade 6', '0719876543', '27 Pine Lane', '2025-05-25 06:15:00'),
(63, 'Chathurika', 'Jayawardena', 'chathurika.j@example.com', 'Female', '2014-05-17', 'Kamal', '0709876543', 'Grade 5', '0781234567', '22 Birch Street', '2025-05-26 03:20:00'),
(64, 'Ravindu', 'Kariyawasam', 'ravindu.k@example.com', 'Male', '2010-03-02', 'Saman', '0712345678', 'Grade 9', '0776543210', '18 Redwood Avenue', '2025-05-26 04:45:00'),
(65, 'Nadeesha', 'Wijesinghe', 'nadeesha.w@example.com', 'Female', '2012-10-19', 'Sunil', '0765432198', 'Grade 7', '0754321987', '45 Spruce Street', '2025-05-27 04:00:00'),
(66, 'Dilshan', 'Fernando', 'dilshan.f@example.com', 'Male', '2013-04-10', 'Rohana', '0709876543', 'Grade 6', '0712345987', '33 Walnut Lane', '2025-05-27 05:30:00'),
(67, 'Sanduni', 'Perera', 'sanduni.p@example.com', 'Female', '2014-01-23', 'Kamal', '0712345678', 'Grade 5', '0789876543', '24 Cypress Avenue', '2025-05-28 02:30:00'),
(68, 'Prasanna', 'Senanayake', 'prasanna.s@example.com', 'Male', '2007-11-11', 'Sunil', '0765432198', 'Grade 12', '0756789012', '50 Maple Road', '2025-05-28 03:45:00'),
(69, 'Chamari', 'Gunawardena', 'chamari.g@example.com', 'Female', '2011-09-27', 'Saman', '0709876543', 'Grade 8', '0765432198', '21 Dogwood Lane', '2025-05-29 05:15:00'),
(70, 'Ajith', 'Silva', 'ajith.silva@example.com', 'Male', '2010-12-16', 'Rohana', '0712345678', 'Grade 9', '0776543210', '40 Holly Street', '2025-05-29 07:00:00'),
(71, 'Nishantha', 'Rajapaksha', 'nishantha.r@example.com', 'Male', '2012-06-01', 'Kamal', '0765432198', 'Grade 7', '0754321987', '15 Chestnut Road', '2025-05-30 03:30:00'),
(72, 'Thilini', 'Liyanage', 'thilini.liyanage@example.com', 'Female', '2013-02-14', 'Sunil', '0709876543', 'Grade 6', '0719876543', '28 Magnolia Lane', '2025-05-30 05:40:00'),
(73, 'Isuru', 'Jayawardena', 'isuru.j@example.com', 'Male', '2009-07-04', 'Saman', '0712345678', 'Grade 10', '0781234567', '38 Redwood Road', '2025-05-31 03:15:00'),
(74, 'Ayesha', 'Fernando', 'ayesha.f@example.com', 'Female', '2011-03-19', 'Suneth', '0765432198', 'Grade 8', '0756789012', '19 Pine Street', '2025-05-31 04:50:00'),
(75, 'Ruwan', 'Perera', 'ruwan.perera@example.com', 'Male', '2010-09-25', 'Upul', '0712345678', 'Grade 9', '0781234567', '47 Cedar Avenue', '2025-06-01 04:10:00'),
(76, 'Dasuni', 'naveesha', 'das@gmail.com', 'Female', '2017-01-31', 'Athula', '0783875459', 'Grade 2', '0123456789', 'perera mawatha', '2025-07-23 12:50:55'),
(77, 'Saneesha', 'dulhara', 'san@gmail.com', 'Male', '2018-01-16', 'Pawan', '0783875459', 'Grade 1', '0783875459', '11/samagi mawatha', '2025-07-23 14:33:27'),
(79, 'pawan', 'hansana', 'pawa@gmail.com', 'Male', '2017-06-15', 'upul', '0783875459', 'Grade 3', '0783875489', '222/road', '2025-08-29 05:02:51');

-- --------------------------------------------------------

--
-- Table structure for table `studentsubject`
--

CREATE TABLE `studentsubject` (
  `id` int(11) NOT NULL,
  `student_id` int(11) DEFAULT NULL,
  `subject_id` int(11) DEFAULT NULL,
  `subject_name` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `studentsubject`
--

INSERT INTO `studentsubject` (`id`, `student_id`, `subject_id`, `subject_name`) VALUES
(33, 30, 21, 'English 1-5'),
(34, 30, 22, 'Shishyathwa 3-5'),
(39, 31, 21, 'English 1-5'),
(40, 31, 22, 'Shishyathwa 3-5'),
(41, 32, 22, 'Shishyathwa 3-5'),
(42, 33, 24, 'Science - OL'),
(43, 33, 25, 'Mathematics - OL'),
(44, 35, 23, 'Sinhala - OL'),
(45, 35, 24, 'Science - OL'),
(49, 37, 26, 'History - OL'),
(50, 37, 27, 'Commerce - OL'),
(51, 38, 24, 'Science - OL'),
(52, 38, 25, 'Mathematics - OL'),
(53, 38, 29, 'Tamil - OL'),
(56, 29, 21, 'English 1-5'),
(57, 39, 21, 'English 1-5'),
(58, 40, 30, 'Accounting'),
(59, 41, 23, 'Sinhala - OL'),
(60, 41, 25, 'Mathematics - OL'),
(63, 43, 23, 'Sinhala - OL'),
(64, 43, 24, 'Science - OL'),
(67, 44, 24, 'Science - OL'),
(68, 44, 25, 'Mathematics - OL'),
(69, 45, 27, 'Commerce - OL'),
(70, 45, 28, 'ICT - OL'),
(71, 42, 23, 'Sinhala - OL'),
(72, 42, 24, 'Science - OL'),
(73, 36, 24, 'Science - OL'),
(74, 36, 25, 'Mathematics - OL'),
(75, 36, 26, 'History - OL'),
(76, 46, 25, 'Mathematics - OL'),
(77, 46, 26, 'History - OL'),
(78, 47, 23, 'Sinhala - OL'),
(79, 47, 26, 'History - OL'),
(80, 48, 24, 'Science - OL'),
(81, 48, 25, 'Mathematics - OL'),
(82, 49, 23, 'Sinhala - OL'),
(83, 49, 25, 'Mathematics - OL'),
(84, 50, 26, 'History - OL'),
(85, 75, 24, 'Science - OL'),
(86, 75, 26, 'History - OL'),
(87, 51, 26, 'History - OL'),
(88, 51, 27, 'Commerce - OL'),
(89, 52, 26, 'History - OL'),
(90, 52, 29, 'Tamil - OL'),
(91, 53, 24, 'Science - OL'),
(92, 54, 22, 'Shishyathwa 3-5'),
(93, 55, 23, 'Sinhala - OL'),
(94, 55, 26, 'History - OL'),
(95, 56, 23, 'Sinhala - OL'),
(96, 56, 25, 'Mathematics - OL'),
(97, 57, 24, 'Science - OL'),
(98, 57, 26, 'History - OL'),
(99, 58, 25, 'Mathematics - OL'),
(100, 59, 31, 'Economics'),
(101, 68, 30, 'Accounting'),
(102, 60, 25, 'Mathematics - OL'),
(103, 60, 26, 'History - OL'),
(104, 73, 28, 'ICT - OL'),
(105, 73, 29, 'Tamil - OL'),
(106, 74, 26, 'History - OL'),
(107, 61, 23, 'Sinhala - OL'),
(108, 62, 26, 'History - OL'),
(109, 63, 21, 'English 1-5'),
(110, 63, 22, 'Shishyathwa 3-5'),
(111, 64, 25, 'Mathematics - OL'),
(112, 64, 26, 'History - OL'),
(113, 65, 25, 'Mathematics - OL'),
(114, 66, 24, 'Science - OL'),
(115, 66, 25, 'Mathematics - OL'),
(116, 67, 22, 'Shishyathwa 3-5'),
(117, 69, 23, 'Sinhala - OL'),
(118, 69, 24, 'Science - OL'),
(119, 70, 25, 'Mathematics - OL'),
(120, 70, 26, 'History - OL'),
(121, 71, 24, 'Science - OL'),
(122, 72, 25, 'Mathematics - OL'),
(123, 76, 21, 'English 1-5'),
(124, 77, 21, 'English 1-5'),
(126, 79, 21, 'English 1-5');

-- --------------------------------------------------------

--
-- Table structure for table `student_qr`
--

CREATE TABLE `student_qr` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `qr_code_path` varchar(1000) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `student_qr`
--

INSERT INTO `student_qr` (`id`, `student_id`, `qr_code_path`, `created_at`) VALUES
(50, 30, 'qrcodes/30.png', '2025-07-23 10:27:27'),
(51, 30, 'qrcodes/30.png', '2025-07-23 15:56:52'),
(52, 47, 'qrcodes/47.png', '2025-08-29 04:36:08'),
(53, 32, 'qrcodes/32.png', '2025-08-29 05:07:02'),
(56, 50, 'qrcodes/50.png', '2025-10-13 08:55:19'),
(57, 50, 'qrcodes/50.png', '2025-10-13 09:15:36');

-- --------------------------------------------------------

--
-- Table structure for table `subject`
--

CREATE TABLE `subject` (
  `subject_id` int(11) NOT NULL,
  `subject_name` varchar(100) NOT NULL,
  `fee` decimal(10,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `subject`
--

INSERT INTO `subject` (`subject_id`, `subject_name`, `fee`) VALUES
(21, 'English 1-5', 800.00),
(22, 'Shishyathwa 3-5', 800.00),
(23, 'Sinhala - OL', 1000.00),
(24, 'Science - OL', 1000.00),
(25, 'Mathematics - OL', 1000.00),
(26, 'History - OL', 1000.00),
(27, 'Commerce - OL', 1000.00),
(28, 'ICT - OL', 1000.00),
(29, 'Tamil - OL', 1000.00),
(30, 'Accounting', 1000.00),
(31, 'Economics', 1000.00);

-- --------------------------------------------------------

--
-- Table structure for table `teachers`
--

CREATE TABLE `teachers` (
  `id` int(11) NOT NULL,
  `first_name` varchar(100) DEFAULT NULL,
  `last_name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `gender` varchar(10) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `qualification` varchar(255) DEFAULT NULL,
  `subjects` text DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `teachers`
--

INSERT INTO `teachers` (`id`, `first_name`, `last_name`, `email`, `gender`, `dob`, `phone`, `address`, `qualification`, `subjects`, `photo`) VALUES
(19, 'Nimal', 'Perera', 'nimal.english@example.com', 'Male', '1990-01-10', '0711111111', 'Colombo 5', 'BA English', 'English 1-5', 'uploads/default.jpg'),
(20, 'Kamal', 'Jayasinghe', 'kamal.shishyathwa@example.com', 'Male', '1988-03-12', '0712222222', 'Gampaha', 'BA Education', 'Shishyathwa 3-5', 'uploads/default.jpg'),
(21, 'Samanthi', 'Silva', 'samanthi.sinhala@example.com', 'Female', '1985-07-08', '0713333333', 'Matara', 'BA Sinhala', 'Sinhala - OL', 'uploads/default.jpg'),
(22, 'Ruwan', 'Fernando', 'ruwan.science@example.com', 'Male', '1983-11-22', '0714444444', 'Kandy', 'BSc Science', 'Science - OL', 'uploads/default.jpg'),
(23, 'Harsha', 'Wickramasinghe', 'harsha.math@example.com', 'Male', '1991-09-15', '0715555555', 'Negombo', 'BSc Mathematics', 'Mathematics - OL', 'uploads/default.jpg'),
(24, 'Dilani', 'Rathnayake', 'dilani.history@example.com', 'Female', '1987-02-28', '0716666666', 'Kurunegala', 'BA History', 'History - OL', 'uploads/default.jpg'),
(25, 'Kavindu', 'Dias', 'kavindu.commerce@example.com', 'Male', '1992-04-01', '0717777777', 'Kalutara', 'BCom', 'Commerce - OL', 'uploads/default.jpg'),
(26, 'Nirosha', 'Senanayake', 'nirosha.ict@example.com', 'Female', '1993-06-19', '0718888888', 'Galle', 'BSc ICT', 'ICT - OL', 'uploads/default.jpg'),
(27, 'Yasodha', 'Thushari', 'yasodha.tamil@example.com', 'Female', '1989-08-10', '0719999999', 'Batticaloa', 'BA Tamil', 'Tamil - OL', 'uploads/default.jpg'),
(28, 'Janaka', 'Karunaratne', 'janaka.acc@example.com', 'Male', '1984-05-05', '0701234567', 'Anuradhapura', 'BBA Accounting', 'Accounting', 'uploads/default.jpg'),
(29, 'Sanduni', 'Herath', 'sanduni.econ@example.com', 'Female', '1990-12-12', '0702345678', 'Badulla', 'BA Economics', 'Economics', 'uploads/default.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `timetable`
--

CREATE TABLE `timetable` (
  `id` int(11) NOT NULL,
  `grade` varchar(50) NOT NULL,
  `subject` varchar(100) NOT NULL,
  `teacher_name` varchar(100) NOT NULL,
  `day` varchar(20) NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `timetable`
--

INSERT INTO `timetable` (`id`, `grade`, `subject`, `teacher_name`, `day`, `start_time`, `end_time`) VALUES
(20, 'Grade 1', 'English 1-5', 'Nimal Perera', 'Monday', '15:00:00', '17:00:00'),
(21, 'Grade 1', 'English 1-5', 'Nimal Perera', 'Saturday', '08:00:00', '10:00:00'),
(22, 'Grade 2', 'English 1-5', 'Nimal Perera', 'Saturday', '10:15:00', '12:15:00'),
(23, 'Grade 3', 'English 1-5', 'Nimal Perera', 'Monday', '14:00:00', '16:00:00'),
(24, 'Grade 3', 'Shishyathwa 3-5', 'Kamal Jayasinghe', 'Tuesday', '14:00:00', '16:00:00'),
(25, 'Grade 4', 'English 1-5', 'Nimal Perera', 'Wednesday', '14:00:00', '16:00:00'),
(26, 'Grade 4', 'Shishyathwa 3-5', 'Kamal Jayasinghe', 'Thursday', '15:00:00', '17:00:00'),
(27, 'Grade 5', 'English 1-5', 'Nimal Perera', 'Friday', '14:30:00', '16:30:00'),
(28, 'Grade 5', 'Shishyathwa 3-5', 'Kamal Jayasinghe', 'Saturday', '07:30:00', '09:30:00'),
(29, 'Grade 6', 'Science - OL', 'Ruwan Fernando', 'Monday', '17:00:00', '19:00:00'),
(30, 'Grade 6', 'Mathematics - OL', 'Harsha Wickramasinghe', 'Tuesday', '17:30:00', '19:30:00'),
(31, 'Grade 6', 'History - OL', 'Dilani Rathnayake', 'Wednesday', '14:00:00', '16:00:00'),
(32, 'Grade 7', 'Sinhala - OL', 'Samanthi Silva', 'Thursday', '14:30:00', '16:30:00'),
(33, 'Grade 7', 'Science - OL', 'Ruwan Fernando', 'Friday', '14:00:00', '16:00:00'),
(34, 'Grade 7', 'Mathematics - OL', 'Harsha Wickramasinghe', 'Saturday', '08:00:00', '10:00:00'),
(35, 'Grade 8', 'Sinhala - OL', 'Samanthi Silva', 'Monday', '14:00:00', '16:00:00'),
(36, 'Grade 8', 'Science - OL', 'Ruwan Fernando', 'Tuesday', '15:00:00', '17:00:00'),
(37, 'Grade 8', 'Mathematics - OL', 'Harsha Wickramasinghe', 'Wednesday', '15:30:00', '17:30:00'),
(38, 'Grade 8', 'History - OL', 'Dilani Rathnayake', 'Thursday', '14:00:00', '16:00:00'),
(39, 'Grade 9', 'Sinhala - OL', 'Samanthi Silva', 'Friday', '14:00:00', '16:00:00'),
(40, 'Grade 9', 'Science - OL', 'Ruwan Fernando', 'Saturday', '09:00:00', '11:00:00'),
(41, 'Grade 9', 'Mathematics - OL', 'Harsha Wickramasinghe', 'Monday', '14:00:00', '16:00:00'),
(42, 'Grade 9', 'History - OL', 'Dilani Rathnayake', 'Tuesday', '15:00:00', '17:00:00'),
(43, 'Grade 10', 'History - OL', 'Dilani Rathnayake', 'Wednesday', '16:30:00', '18:30:00'),
(44, 'Grade 10', 'Commerce - OL', 'Kavindu Dias', 'Thursday', '14:00:00', '16:00:00'),
(45, 'Grade 10', 'ICT - OL', 'Nirosha Senanayake', 'Friday', '14:30:00', '16:30:00'),
(46, 'Grade 10', 'Tamil - OL', 'Yasodha Thushari', 'Saturday', '07:30:00', '09:30:00'),
(47, 'Grade 11', 'Science - OL', 'Ruwan Fernando', 'Monday', '16:00:00', '18:00:00'),
(48, 'Grade 11', 'Mathematics - OL', 'Harsha Wickramasinghe', 'Tuesday', '14:00:00', '16:00:00'),
(49, 'Grade 11', 'History - OL', 'Dilani Rathnayake', 'Wednesday', '14:30:00', '16:30:00'),
(50, 'Grade 11', 'Commerce - OL', 'Kavindu Dias', 'Thursday', '15:00:00', '17:00:00'),
(51, 'Grade 11', 'Tamil - OL', 'Yasodha Thushari', 'Friday', '14:00:00', '16:00:00'),
(52, 'Grade 12', 'Accounting', 'Janaka Karunaratne', 'Saturday', '08:30:00', '10:30:00'),
(53, 'Grade 12', 'Economics', 'Sanduni Herath', 'Saturday', '10:45:00', '12:45:00'),
(54, 'Grade 1', 'English 1-5', 'Nimal Perera', 'Monday', '15:00:00', '17:00:00'),
(55, 'Grade 7', 'Science - OL', 'Ruwan Fernando', 'Friday', '14:00:00', '16:00:00'),
(56, 'Grade 1', 'English 1-5', 'Nimal Perera', 'Monday', '15:00:00', '17:00:00'),
(57, 'Grade 1', 'English 1-5', 'Nimal Perera', 'Monday', '15:00:00', '17:00:00'),
(58, 'Grade 1', 'English 1-5', 'Nimal Perera', 'Sunday', '15:00:00', '17:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `update_qr`
--

CREATE TABLE `update_qr` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `student_name` varchar(100) NOT NULL,
  `grade` varchar(20) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `update_qr`
--

INSERT INTO `update_qr` (`id`, `student_id`, `student_name`, `grade`, `created_at`) VALUES
(13, 30, 'Nimali Seneviratne', 'Grade 3', '2025-07-23 15:57:25');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `role` text NOT NULL DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `email`, `role`, `created_at`) VALUES
(1, 'admin', '$2y$10$l0ahC4JKNNBONTC8AIAWi.in3RJ92wtYZOKy2j8QO4sVTzK9Iwts2', 'r@gmail.com', 'admin', '2025-05-11 09:43:58'),
(6, 'owner', '$2y$10$8pnKXjarKt1LefIUWukTme6BhuUksC2fBezUsGE.ht6DecI2/zUhm', 'ow@gmail.com', 'owner', '2025-05-13 19:04:47'),
(7, 'pm', '$2y$10$0YbIjgSD3PZ9Smc28MAEJ.5MIIZDDCx9Y6mjPrp5Q/CEuBVJ0e8vS', 'pm@gmail.com', 'payment manager', '2025-05-13 19:10:39');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `attendance`
--
ALTER TABLE `attendance`
  ADD PRIMARY KEY (`id`),
  ADD KEY `attendance_ibfk_1` (`student_id`);

--
-- Indexes for table `classfee`
--
ALTER TABLE `classfee`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `classfee_subjects`
--
ALTER TABLE `classfee_subjects`
  ADD PRIMARY KEY (`id`),
  ADD KEY `classfee_id` (`classfee_id`);

--
-- Indexes for table `class_list`
--
ALTER TABLE `class_list`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `grades`
--
ALTER TABLE `grades`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payroll`
--
ALTER TABLE `payroll`
  ADD PRIMARY KEY (`id`),
  ADD KEY `teacher_id` (`teacher_id`);

--
-- Indexes for table `qr_subject`
--
ALTER TABLE `qr_subject`
  ADD PRIMARY KEY (`id`),
  ADD KEY `qr_subject_ibfk_1` (`student_id`);

--
-- Indexes for table `regfee_payment`
--
ALTER TABLE `regfee_payment`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_regfee_student` (`student_id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `studentsubject`
--
ALTER TABLE `studentsubject`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `subject_id` (`subject_id`);

--
-- Indexes for table `student_qr`
--
ALTER TABLE `student_qr`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_qr_student` (`student_id`);

--
-- Indexes for table `subject`
--
ALTER TABLE `subject`
  ADD PRIMARY KEY (`subject_id`);

--
-- Indexes for table `teachers`
--
ALTER TABLE `teachers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `timetable`
--
ALTER TABLE `timetable`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `update_qr`
--
ALTER TABLE `update_qr`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_updateqr_student` (`student_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `attendance`
--
ALTER TABLE `attendance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `classfee`
--
ALTER TABLE `classfee`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=99;

--
-- AUTO_INCREMENT for table `classfee_subjects`
--
ALTER TABLE `classfee_subjects`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=241;

--
-- AUTO_INCREMENT for table `class_list`
--
ALTER TABLE `class_list`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=63;

--
-- AUTO_INCREMENT for table `grades`
--
ALTER TABLE `grades`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `payroll`
--
ALTER TABLE `payroll`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `qr_subject`
--
ALTER TABLE `qr_subject`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `regfee_payment`
--
ALTER TABLE `regfee_payment`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=67;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=80;

--
-- AUTO_INCREMENT for table `studentsubject`
--
ALTER TABLE `studentsubject`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=127;

--
-- AUTO_INCREMENT for table `student_qr`
--
ALTER TABLE `student_qr`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=58;

--
-- AUTO_INCREMENT for table `subject`
--
ALTER TABLE `subject`
  MODIFY `subject_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `teachers`
--
ALTER TABLE `teachers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `timetable`
--
ALTER TABLE `timetable`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=59;

--
-- AUTO_INCREMENT for table `update_qr`
--
ALTER TABLE `update_qr`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `attendance`
--
ALTER TABLE `attendance`
  ADD CONSTRAINT `attendance_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `classfee`
--
ALTER TABLE `classfee`
  ADD CONSTRAINT `student_id` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `classfee_subjects`
--
ALTER TABLE `classfee_subjects`
  ADD CONSTRAINT `classfee_subjects_ibfk_1` FOREIGN KEY (`classfee_id`) REFERENCES `classfee` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payroll`
--
ALTER TABLE `payroll`
  ADD CONSTRAINT `teacher_id` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `qr_subject`
--
ALTER TABLE `qr_subject`
  ADD CONSTRAINT `qr_subject_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `regfee_payment`
--
ALTER TABLE `regfee_payment`
  ADD CONSTRAINT `fk_regfee_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `studentsubject`
--
ALTER TABLE `studentsubject`
  ADD CONSTRAINT `studentsubject_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `studentsubject_ibfk_2` FOREIGN KEY (`subject_id`) REFERENCES `subject` (`subject_id`) ON DELETE CASCADE;

--
-- Constraints for table `student_qr`
--
ALTER TABLE `student_qr`
  ADD CONSTRAINT `fk_qr_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `update_qr`
--
ALTER TABLE `update_qr`
  ADD CONSTRAINT `fk_updateqr_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
