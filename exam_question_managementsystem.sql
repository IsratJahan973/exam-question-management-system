-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 14, 2026 at 05:53 AM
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
-- Database: `exam_question_managementsystem`
--

-- --------------------------------------------------------

--
-- Table structure for table `course`
--

CREATE TABLE `course` (
  `course_code` varchar(15) NOT NULL,
  `course_name` varchar(100) NOT NULL,
  `dept_id` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `course`
--

INSERT INTO `course` (`course_code`, `course_name`, `dept_id`) VALUES
('BBA101', 'Principles of Management', 'BBA'),
('BBA202', 'Financial Accounting', 'BBA'),
('BBA303', 'Marketing Management', 'BBA'),
('CE101', 'Engineering Mechanics', 'Civil'),
('CE202', 'Structural Analysis', 'Civil'),
('CE303', 'Transportation Engineering', 'Civil'),
('CSE207', 'Data Structures', 'CSE'),
('CSE302', 'Database Management System', 'CSE'),
('CSE325', 'Operating System', 'CSE'),
('EEE202', 'Electronic Devices', 'EEE'),
('EEE251', 'Electrical Circuits', 'EEE'),
('EEE303', 'Digital Electronics', 'EEE'),
('PHR101', 'Human Anatomy', 'PHR'),
('PHR202', 'Pharmacology', 'PHR'),
('PHR303', 'Clinical Pharmacy', 'PHR');

-- --------------------------------------------------------

--
-- Table structure for table `department`
--

CREATE TABLE `department` (
  `dept_id` varchar(10) NOT NULL,
  `dept_name` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `department`
--

INSERT INTO `department` (`dept_id`, `dept_name`) VALUES
('BBA', 'Business Administration'),
('CIVIL', 'Civil Engineering'),
('CSE', 'Computer Science and Engineering'),
('EEE', 'Electrical and Electronic Engineering'),
('PHR', 'Pharmacy');

-- --------------------------------------------------------

--
-- Table structure for table `exam`
--

CREATE TABLE `exam` (
  `exam_id` int(11) NOT NULL,
  `course_code` varchar(20) DEFAULT NULL,
  `teacher_id` int(11) DEFAULT NULL,
  `exam_type` enum('quiz','midterm','final') DEFAULT NULL,
  `exam_date` date DEFAULT NULL,
  `start_time` time DEFAULT NULL,
  `duration` int(11) DEFAULT NULL,
  `room` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `exam`
--

INSERT INTO `exam` (`exam_id`, `course_code`, `teacher_id`, `exam_type`, `exam_date`, `start_time`, `duration`, `room`) VALUES
(1, 'CSE302', 1001, 'midterm', '2024-03-12', '10:00:00', 90, 'A-501'),
(2, 'CSE207', 1002, 'quiz', '2024-05-20', '11:30:00', 30, 'A-402'),
(3, 'EEE251', 1003, 'final', '2024-08-15', '09:00:00', 180, 'B-201'),
(4, 'BBA101', 1004, 'midterm', '2024-10-18', '12:00:00', 90, 'C-301'),
(5, 'PHR101', 1006, 'quiz', '2024-11-25', '10:30:00', 30, 'E-401'),
(6, 'CSE325', 1001, 'final', '2025-02-16', '09:00:00', 180, 'A-503'),
(7, 'EEE202', 1003, 'midterm', '2025-03-10', '10:00:00', 90, 'B-203'),
(8, 'CE101', 1005, 'quiz', '2025-04-22', '11:00:00', 30, 'D-101'),
(9, 'BBA202', 1004, 'final', '2025-06-18', '09:30:00', 180, 'C-302'),
(10, 'PHR202', 1006, 'midterm', '2025-09-14', '10:00:00', 90, 'E-402'),
(11, 'CSE302', 1001, 'quiz', '2026-01-15', '11:00:00', 30, 'A-501'),
(12, 'EEE303', 1003, 'final', '2026-03-20', '09:00:00', 180, 'B-205'),
(13, 'CE202', 1005, 'midterm', '2026-05-08', '10:00:00', 90, 'D-102'),
(14, 'BBA303', 1004, 'quiz', '2026-07-12', '12:00:00', 30, 'C-303'),
(15, 'PHR303', 1006, 'final', '2026-10-28', '09:00:00', 180, 'E-403'),
(16, 'CSE302', 1001, 'final', '2026-08-23', '13:30:00', 80, 'AB3-201');

-- --------------------------------------------------------

--
-- Table structure for table `exam_question`
--

CREATE TABLE `exam_question` (
  `exam_id` int(11) NOT NULL,
  `question_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `exam_question`
--

INSERT INTO `exam_question` (`exam_id`, `question_id`) VALUES
(1, 1),
(1, 2),
(2, 3),
(2, 4),
(3, 5),
(3, 6),
(4, 7),
(4, 8),
(5, 9),
(5, 10),
(6, 11),
(6, 12),
(7, 13),
(7, 14),
(8, 15),
(8, 16),
(9, 17),
(9, 18),
(10, 19),
(10, 20),
(11, 21),
(11, 22),
(12, 23),
(12, 24),
(13, 25),
(13, 26),
(14, 27),
(14, 28),
(15, 29),
(15, 30);

-- --------------------------------------------------------

--
-- Table structure for table `question`
--

CREATE TABLE `question` (
  `question_id` int(11) NOT NULL,
  `course_code` varchar(100) DEFAULT NULL,
  `teacher_id` int(11) DEFAULT NULL,
  `question_text` text DEFAULT NULL,
  `marks` decimal(4,1) DEFAULT NULL,
  `semester` varchar(50) DEFAULT NULL,
  `question_type` enum('mcq','cq','T/F') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `question`
--

INSERT INTO `question` (`question_id`, `course_code`, `teacher_id`, `question_text`, `marks`, `semester`, `question_type`) VALUES
(1, 'CSE302', 1001, 'Explain the three-schema architecture of a DBMS.', 10.0, 'Fall-2024', 'cq'),
(2, 'CSE302', 1001, 'SQL stands for Structured Query Language.', 1.5, 'Fall-2024', 'T/F'),
(3, 'CSE325', 1001, 'What is the primary purpose of an operating system?', 2.0, 'Spring-2025', 'mcq'),
(4, 'CSE325', 1001, 'Explain deadlock and its necessary conditions.', 10.0, 'Spring-2025', 'cq'),
(5, 'CSE207', 1002, 'Which data structure follows the LIFO principle?', 2.0, 'Spring-2024', 'mcq'),
(6, 'CSE207', 1002, 'Write the insertion algorithm for a linked list.', 10.0, 'Spring-2024', 'cq'),
(7, 'EEE251', 1003, 'State Ohm\'s Law.', 2.0, 'Fall-2024', 'mcq'),
(8, 'EEE251', 1003, 'Current is measured in amperes.', 1.0, 'Fall-2024', 'T/F'),
(9, 'EEE202', 1003, 'Explain the working principle of a PN junction diode.', 10.5, 'Spring-2025', 'cq'),
(10, 'EEE202', 1003, 'A Zener diode is mainly used for voltage regulation.', 1.0, 'Spring-2025', 'T/F'),
(11, 'EEE303', 1003, 'Which logic gate is known as the universal gate?', 2.0, 'Fall-2024', 'mcq'),
(12, 'EEE303', 1003, 'Explain the operation of a JK flip-flop.', 10.0, 'Fall-2024', 'cq'),
(13, 'BBA101', 1004, 'What is management?', 2.0, 'Spring-2025', 'mcq'),
(14, 'BBA101', 1004, 'Describe the functions of management.', 10.0, 'Spring-2025', 'cq'),
(15, 'BBA202', 1004, 'Assets = Liabilities + Owner\'s Equity.', 1.0, 'Fall-2024', 'T/F'),
(16, 'BBA202', 1004, 'Prepare a simple balance sheet.', 10.0, 'Fall-2024', 'cq'),
(17, 'BBA303', 1004, 'What are the 4Ps of marketing?', 2.0, 'Spring-2025', 'mcq'),
(18, 'BBA303', 1004, 'Explain market segmentation.', 10.0, 'Spring-2025', 'cq'),
(19, 'CE101', 1005, 'Define force and moment.', 2.0, 'Fall-2024', 'mcq'),
(20, 'CE101', 1005, 'Explain equilibrium of forces.', 10.0, 'Fall-2024', 'cq'),
(21, 'CE202', 1005, 'A simply supported beam has two supports.', 1.0, 'Spring-2025', 'T/F'),
(22, 'CE202', 1005, 'Explain shear force and bending moment.', 10.0, 'Spring-2025', 'cq'),
(23, 'CE303', 1005, 'What is pavement?', 2.0, 'Fall-2024', 'mcq'),
(24, 'CE303', 1005, 'Discuss highway geometric design.', 10.0, 'Fall-2024', 'cq'),
(25, 'PHR101', 1006, 'What is the largest organ of the human body?', 2.0, 'Spring-2025', 'mcq'),
(26, 'PHR101', 1006, 'Explain the human circulatory system.', 10.0, 'Spring-2025', 'cq'),
(27, 'PHR202', 1006, 'Pharmacology studies the effects of drugs.', 1.0, 'Fall-2024', 'T/F'),
(28, 'PHR202', 1006, 'Explain drug metabolism.', 10.0, 'Fall-2024', 'cq'),
(29, 'PHR303', 1006, 'What is clinical pharmacy?', 2.0, 'Spring-2025', 'mcq'),
(30, 'PHR303', 1006, 'Discuss the role of a clinical pharmacist.', 10.0, 'Spring-2025', 'cq');

-- --------------------------------------------------------

--
-- Table structure for table `result`
--

CREATE TABLE `result` (
  `result_id` int(11) NOT NULL,
  `student_id` varchar(30) NOT NULL,
  `exam_id` int(11) DEFAULT NULL,
  `marks` decimal(5,1) DEFAULT NULL,
  `grade` enum('A+','A','A-','B+','B','B-','C','D','F') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `result`
--

INSERT INTO `result` (`result_id`, `student_id`, `exam_id`, `marks`, `grade`) VALUES
(1, '2023-1-60-002', 1, 91.5, 'A+'),
(2, '2023-2-50-001', 4, 84.0, 'A'),
(3, '2023-2-50-002', 5, 76.5, 'B+'),
(4, '2023-3-40-001', 7, 88.0, 'A'),
(5, '2023-3-40-002', 8, 72.0, 'B'),
(6, '2023-4-30-001', 10, 81.5, 'A'),
(7, '2023-4-30-002', 11, 67.0, 'C'),
(8, '2023-5-20-001', 13, 94.5, 'A+'),
(9, '2023-5-20-002', 14, 79.0, 'B+'),
(10, '2024-1-60-004', 2, 86.0, 'A'),
(11, '2024-2-50-004', 6, 74.5, 'B'),
(12, '2024-3-40-003', 9, 90.0, 'A+'),
(13, '2024-3-40-004', 12, 69.0, 'C'),
(14, '2024-3-60-001', 1, 83.0, 'A'),
(15, '2024-3-60-185', 3, 95.5, 'A+'),
(16, '2024-3-60-192', 4, 96.0, 'A+'),
(17, '2024-4-30-003', 10, 73.0, 'B'),
(18, '2024-4-30-004', 11, 65.5, 'D'),
(19, '2024-5-20-003', 13, 87.0, 'A'),
(20, '2024-5-20-004', 14, 80.5, 'A'),
(21, '2025-1-60-005', 15, 78.0, 'B+'),
(22, '2025-1-60-006', 2, 85.5, 'A'),
(23, '2025-2-50-005', 5, 71.0, 'B'),
(24, '2025-2-50-006', 6, 92.5, 'A+'),
(25, '2025-3-40-005', 8, 75.0, 'B'),
(26, '2025-4-30-005', 9, 88.5, 'A'),
(27, '2025-5-20-005', 12, 82.0, 'A');

-- --------------------------------------------------------

--
-- Table structure for table `student`
--

CREATE TABLE `student` (
  `student_id` varchar(30) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `student_name` varchar(100) NOT NULL,
  `email` varchar(200) NOT NULL CHECK (`email` like '%@std.ewubd.edu'),
  `dept_id` varchar(50) DEFAULT NULL,
  `semester` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `student`
--

INSERT INTO `student` (`student_id`, `user_id`, `student_name`, `email`, `dept_id`, `semester`) VALUES
('2022-3-60-345', 345789, 'Imran Ali', '2022-3-60-345@std.ewubd.edu', 'PHR', 8),
('2023-1-60-002', 1002, 'Nusrat Jahan', '2023-1-60-002@std.ewubd.edu', 'CSE', 5),
('2023-2-50-001', 1007, 'Rafi Ahmed', '2023-2-50-001@std.ewubd.edu', 'EEE', 6),
('2023-2-50-002', 1008, 'Tanvir Hossain', '2023-2-50-002@std.ewubd.edu', 'EEE', 5),
('2023-2-60-123', 2133, 'Irfan Ali', '2023-2-60-123@std.ewubd.edu', 'EEE', 7),
('2023-3-40-001', 1013, 'Nabila Noor', '2023-3-40-001@std.ewubd.edu', 'BBA', 6),
('2023-3-40-002', 1014, 'Hasib Ahmed', '2023-3-40-002@std.ewubd.edu', 'BBA', 5),
('2023-4-30-001', 1019, 'Nafisa Akter', '2023-4-30-001@std.ewubd.edu', 'CIVIL', 6),
('2023-4-30-002', 1020, 'Jahid Hasan', '2023-4-30-002@std.ewubd.edu', 'CIVIL', 5),
('2023-5-20-001', 1025, 'Ayesha Siddika', '2023-5-20-001@std.ewubd.edu', 'PHR', 6),
('2023-5-20-002', 1026, 'Shakil Ahmed', '2023-5-20-002@std.ewubd.edu', 'PHR', 5),
('2024-1-60-004', 1004, 'Faria Islam', '2024-1-60-004@std.ewubd.edu', 'CSE', 3),
('2024-2-50-004', 1010, 'Shahriar Kabir', '2024-2-50-004@std.ewubd.edu', 'EEE', 2),
('2024-3-40-003', 1015, 'Tasnia Rahman', '2024-3-40-003@std.ewubd.edu', 'BBA', 3),
('2024-3-40-004', 1016, 'Fahim Chowdhury', '2024-3-40-004@std.ewubd.edu', 'BBA', 2),
('2024-3-60-001', 1001, 'Prionti Saha Piu', '2024-3-60-001@std.ewubd.edu', 'CSE', 6),
('2024-3-60-185', 1003, 'Hafsa Rezwona', '2024-3-60-185@std.ewubd.edu', 'CSE', 3),
('2024-3-60-192', 1009, 'Israt Jahan', '2024-3-60-192@std.ewubd.edu', 'EEE', 3),
('2024-4-30-003', 1021, 'Farzana Islam', '2024-4-30-003@std.ewubd.edu', 'CIVIL', 3),
('2024-4-30-004', 1022, 'Arif Hossain', '2024-4-30-004@std.ewubd.edu', 'CIVIL', 2),
('2024-5-20-003', 1027, 'Lubna Islam', '2024-5-20-003@std.ewubd.edu', 'PHR', 3),
('2024-5-20-004', 1028, 'Rifat Ahmed', '2024-5-20-004@std.ewubd.edu', 'PHR', 2),
('2025-1-60-005', 1005, 'Mahmudul Hasan', '2025-1-60-005@std.ewubd.edu', 'CSE', 1),
('2025-1-60-006', 1006, 'Nafis Ahmed', '2025-1-60-006@std.ewubd.edu', 'CSE', 1),
('2025-2-50-005', 1011, 'Lamisa Anjum', '2024-3-60-005@std.ewubd.edu', 'EEE', 1),
('2025-2-50-006', 1012, 'Adnan Karim', '2025-2-50-006@std.ewubd.edu', 'EEE', 1),
('2025-3-40-005', 1017, 'Mehjabin Islam', '2025-3-40-005@std.ewubd.edu', 'BBA', 1),
('2025-3-40-006', 1018, 'Rakib Hasan', '2025-3-40-006@std.ewubd.edu', 'BBA', 1),
('2025-4-30-005', 1023, 'Tanjim Ahmed', '2025-3-30-005@std.ewubd.edu', 'CIVIL', 1),
('2025-4-30-006', 1024, 'Sumaiya Rahman', '2025-3-30-006@std.ewubd.edu', 'CIVIL', 1),
('2025-5-20-005', 1029, 'Mim Akter', '2025-5-20-005@std.ewubd.edu', 'PHR', 1),
('2025-5-20-006', 1030, 'Sifat Rahman', '2025-5-20-006@std.ewubd.edu', 'PHR', 1);

-- --------------------------------------------------------

--
-- Table structure for table `student_course`
--

CREATE TABLE `student_course` (
  `student_id` varchar(30) NOT NULL,
  `course_code` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `student_course`
--

INSERT INTO `student_course` (`student_id`, `course_code`) VALUES
('2022-3-60-345', 'PHR101'),
('2022-3-60-345', 'PHR202'),
('2023-1-60-002', 'CSE207'),
('2023-1-60-002', 'CSE302'),
('2023-2-50-001', 'EEE202'),
('2023-2-50-001', 'EEE251'),
('2023-2-50-002', 'EEE202'),
('2023-2-50-002', 'EEE303'),
('2023-2-60-123', 'EEE251'),
('2023-2-60-123', 'EEE303'),
('2023-3-40-001', 'BBA101'),
('2023-3-40-001', 'BBA202'),
('2023-3-40-002', 'BBA202'),
('2023-3-40-002', 'BBA303'),
('2023-4-30-001', 'CE101'),
('2023-4-30-001', 'CE202'),
('2023-4-30-002', 'CE202'),
('2023-4-30-002', 'CE303'),
('2023-5-20-001', 'PHR101'),
('2023-5-20-001', 'PHR202'),
('2023-5-20-002', 'PHR202'),
('2023-5-20-002', 'PHR303'),
('2024-1-60-004', 'CSE302'),
('2024-1-60-004', 'CSE325'),
('2024-2-50-004', 'EEE202'),
('2024-2-50-004', 'EEE251'),
('2024-3-40-003', 'BBA101'),
('2024-3-40-003', 'BBA303'),
('2024-3-40-004', 'BBA202'),
('2024-3-40-004', 'BBA303'),
('2024-3-60-001', 'CSE207'),
('2024-3-60-001', 'CSE325'),
('2024-3-60-185', 'CSE207'),
('2024-3-60-185', 'CSE302'),
('2024-3-60-192', 'EEE251'),
('2024-3-60-192', 'EEE303'),
('2024-4-30-003', 'CE101'),
('2024-4-30-003', 'CE303'),
('2024-4-30-004', 'CE202'),
('2024-4-30-004', 'CE303'),
('2024-5-20-003', 'PHR101'),
('2024-5-20-003', 'PHR303'),
('2024-5-20-004', 'PHR202'),
('2024-5-20-004', 'PHR303'),
('2025-1-60-005', 'CSE302'),
('2025-1-60-005', 'CSE325'),
('2025-1-60-006', 'CSE207'),
('2025-1-60-006', 'CSE325'),
('2025-2-50-005', 'EEE202'),
('2025-2-50-005', 'EEE251');

-- --------------------------------------------------------

--
-- Table structure for table `teacher`
--

CREATE TABLE `teacher` (
  `teacher_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `teacher_name` varchar(100) NOT NULL,
  `initial` varchar(50) NOT NULL,
  `email` varchar(150) NOT NULL CHECK (`email` like '%@ewubd.edu'),
  `designation` varchar(50) DEFAULT NULL,
  `dept_id` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `teacher`
--

INSERT INTO `teacher` (`teacher_id`, `user_id`, `teacher_name`, `initial`, `email`, `designation`, `dept_id`) VALUES
(1001, 101, 'Antu Chowdhury', 'ANTU', 'antu.chowdhury@ewubd.edu', 'Lecturer', 'CSE'),
(1002, 102, 'Puja Chakraborty', 'PC', 'puja.chakraborty@ewubd.edu', 'Senior Lecturer', 'CSE'),
(1003, 103, 'Dr.Sarwar Jahan', 'SJ', 'sarwar.jahan@ewubd.edu', 'Associate Professor', 'EEE'),
(1004, 104, 'Foysal Rahman', 'FMAR', 'fmar@ewubd.edu', 'Senior Lecturer', 'BBA'),
(1005, 105, 'Nilufer Yasmin', 'NY', 'nilufar@ewubd.edu', 'Lecturer', 'Civil'),
(1006, 106, 'Khairum Islam', 'KRI', 'khairum.islam@ewubd.edu', 'Lecturer', 'PHR'),
(1007, 107, 'Sheikh Kamal Rasel', 'MKR', 'rasel@ewubd.edu', 'Associate professor', 'PHR'),
(1008, 478, 'Dr.Tauhid Iqbal', 'Dtbi', 'dtbi@ewubd.edu', 'Assistant professor', 'Civil');

-- --------------------------------------------------------

--
-- Table structure for table `teacher_course`
--

CREATE TABLE `teacher_course` (
  `course_code` varchar(15) NOT NULL,
  `teacher_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `teacher_course`
--

INSERT INTO `teacher_course` (`course_code`, `teacher_id`) VALUES
('BBA101', 1004),
('BBA202', 1004),
('BBA303', 1004),
('CE101', 1005),
('CE202', 1005),
('CE303', 1005),
('CSE207', 1002),
('CSE302', 1001),
('CSE325', 1001),
('EEE202', 1003),
('EEE251', 1003),
('EEE303', 1003),
('PHR101', 1006),
('PHR202', 1006),
('PHR303', 1006);

-- --------------------------------------------------------

--
-- Table structure for table `user_table`
--

CREATE TABLE `user_table` (
  `user_id` int(11) NOT NULL,
  `user_name` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `role` enum('admin','teacher','student') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_table`
--

INSERT INTO `user_table` (`user_id`, `user_name`, `password`, `role`) VALUES
(1, 'admin1', 'admin123', 'admin'),
(2, 'admin2', 'admin456', 'admin'),
(101, 'Antu', 'antu123', 'teacher'),
(102, 'PC', 'pc123', 'teacher'),
(103, 'SJ', 'sj123', 'teacher'),
(104, 'NY', 'ny123', 'teacher'),
(105, 'FMAR', 'fmar123', 'teacher'),
(106, 'KRI', 'kri123', 'teacher'),
(107, 'mkr', 'mkr468', 'teacher'),
(478, 'dtbi', 'dtbi998', 'teacher'),
(1001, 'std001', 'student123', 'student'),
(1002, 'std002', 'student123', 'student'),
(1003, 'std003', 'student123', 'student'),
(1004, 'std004', 'student123', 'student'),
(1005, 'std005', 'student123', 'student'),
(1006, 'std006', 'student123', 'student'),
(1007, 'std007', 'student123', 'student'),
(1008, 'std008', 'student123', 'student'),
(1009, 'std009', 'student123', 'student'),
(1010, 'std010', 'student123', 'student'),
(1011, 'std011', 'student123', 'student'),
(1012, 'std012', 'student123', 'student'),
(1013, 'std013', 'student123', 'student'),
(1014, 'std014', 'student123', 'student'),
(1015, 'std015', 'student123', 'student'),
(1016, 'std016', 'student123', 'student'),
(1017, 'std017', 'student123', 'student'),
(1018, 'std018', 'student123', 'student'),
(1019, 'std019', 'student123', 'student'),
(1020, 'std020', 'student123', 'student'),
(1021, 'std021', 'student123', 'student'),
(1022, 'std022', 'student123', 'student'),
(1023, 'std023', 'student123', 'student'),
(1024, 'std024', 'student123', 'student'),
(1025, 'std025', 'student123', 'student'),
(1026, 'std026', 'student123', 'student'),
(1027, 'std027', 'student123', 'student'),
(1028, 'std028', 'student123', 'student'),
(1029, 'std029', 'student123', 'student'),
(1030, 'std030', 'student123', 'student'),
(2133, 'irfan678', 'irfanali', 'student'),
(345789, 'Imran345', 'imranali', 'student');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `course`
--
ALTER TABLE `course`
  ADD PRIMARY KEY (`course_code`),
  ADD KEY `dept_id` (`dept_id`);

--
-- Indexes for table `department`
--
ALTER TABLE `department`
  ADD PRIMARY KEY (`dept_id`),
  ADD UNIQUE KEY `dept_name` (`dept_name`);

--
-- Indexes for table `exam`
--
ALTER TABLE `exam`
  ADD PRIMARY KEY (`exam_id`),
  ADD KEY `teacher_id` (`teacher_id`),
  ADD KEY `course_code` (`course_code`);

--
-- Indexes for table `exam_question`
--
ALTER TABLE `exam_question`
  ADD PRIMARY KEY (`exam_id`,`question_id`),
  ADD KEY `question_id` (`question_id`);

--
-- Indexes for table `question`
--
ALTER TABLE `question`
  ADD PRIMARY KEY (`question_id`),
  ADD KEY `teacher_id` (`teacher_id`),
  ADD KEY `course_code` (`course_code`);

--
-- Indexes for table `result`
--
ALTER TABLE `result`
  ADD PRIMARY KEY (`result_id`),
  ADD KEY `exam_id` (`exam_id`),
  ADD KEY `result_ibfk_1` (`student_id`);

--
-- Indexes for table `student`
--
ALTER TABLE `student`
  ADD PRIMARY KEY (`student_id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `dept_id` (`dept_id`);

--
-- Indexes for table `student_course`
--
ALTER TABLE `student_course`
  ADD PRIMARY KEY (`student_id`,`course_code`),
  ADD KEY `course_code` (`course_code`);

--
-- Indexes for table `teacher`
--
ALTER TABLE `teacher`
  ADD PRIMARY KEY (`teacher_id`),
  ADD UNIQUE KEY `initial` (`initial`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `dept_id` (`dept_id`),
  ADD KEY `teacher_ibfk_1` (`user_id`);

--
-- Indexes for table `teacher_course`
--
ALTER TABLE `teacher_course`
  ADD PRIMARY KEY (`course_code`,`teacher_id`),
  ADD KEY `teacher_id` (`teacher_id`);

--
-- Indexes for table `user_table`
--
ALTER TABLE `user_table`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `user_name` (`user_name`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `exam`
--
ALTER TABLE `exam`
  MODIFY `exam_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `course`
--
ALTER TABLE `course`
  ADD CONSTRAINT `course_ibfk_1` FOREIGN KEY (`dept_id`) REFERENCES `department` (`dept_id`);

--
-- Constraints for table `exam`
--
ALTER TABLE `exam`
  ADD CONSTRAINT `exam_ibfk_1` FOREIGN KEY (`teacher_id`) REFERENCES `teacher` (`teacher_id`),
  ADD CONSTRAINT `exam_ibfk_2` FOREIGN KEY (`course_code`) REFERENCES `course` (`course_code`);

--
-- Constraints for table `exam_question`
--
ALTER TABLE `exam_question`
  ADD CONSTRAINT `exam_question_ibfk_1` FOREIGN KEY (`exam_id`) REFERENCES `exam` (`exam_id`),
  ADD CONSTRAINT `exam_question_ibfk_2` FOREIGN KEY (`question_id`) REFERENCES `question` (`question_id`);

--
-- Constraints for table `question`
--
ALTER TABLE `question`
  ADD CONSTRAINT `question_ibfk_1` FOREIGN KEY (`teacher_id`) REFERENCES `teacher` (`teacher_id`),
  ADD CONSTRAINT `question_ibfk_2` FOREIGN KEY (`course_code`) REFERENCES `course` (`course_code`);

--
-- Constraints for table `result`
--
ALTER TABLE `result`
  ADD CONSTRAINT `result_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `student` (`student_id`),
  ADD CONSTRAINT `result_ibfk_2` FOREIGN KEY (`exam_id`) REFERENCES `exam` (`exam_id`);

--
-- Constraints for table `student`
--
ALTER TABLE `student`
  ADD CONSTRAINT `student_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user_table` (`user_id`),
  ADD CONSTRAINT `student_ibfk_2` FOREIGN KEY (`dept_id`) REFERENCES `department` (`dept_id`);

--
-- Constraints for table `student_course`
--
ALTER TABLE `student_course`
  ADD CONSTRAINT `student_course_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `student` (`student_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `student_course_ibfk_2` FOREIGN KEY (`course_code`) REFERENCES `course` (`course_code`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `teacher`
--
ALTER TABLE `teacher`
  ADD CONSTRAINT `teacher_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user_table` (`user_id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `teacher_ibfk_2` FOREIGN KEY (`dept_id`) REFERENCES `department` (`dept_id`);

--
-- Constraints for table `teacher_course`
--
ALTER TABLE `teacher_course`
  ADD CONSTRAINT `teacher_course_ibfk_1` FOREIGN KEY (`course_code`) REFERENCES `course` (`course_code`),
  ADD CONSTRAINT `teacher_course_ibfk_2` FOREIGN KEY (`teacher_id`) REFERENCES `teacher` (`teacher_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
