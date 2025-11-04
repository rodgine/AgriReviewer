-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 31, 2025 at 02:27 PM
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
-- Database: `db_reviewer`
--

-- --------------------------------------------------------

--
-- Table structure for table `examproper`
--

CREATE TABLE `examproper` (
  `test_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `total_questions` int(11) NOT NULL,
  `passing_rate` int(11) NOT NULL,
  `time_limit` int(11) NOT NULL,
  `access_code` text NOT NULL,
  `test_desc` text NOT NULL,
  `category_exam` text NOT NULL,
  `date_time` datetime NOT NULL,
  `date_expired` datetime NOT NULL,
  `Semester` varchar(90) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `examproper`
--

INSERT INTO `examproper` (`test_id`, `user_id`, `total_questions`, `passing_rate`, `time_limit`, `access_code`, `test_desc`, `category_exam`, `date_time`, `date_expired`, `Semester`) VALUES
(2, 25, 18, 100, 120, 'BNXUL3', 'Agriculture', 'All Subjects', '2025-06-14 16:30:00', '2025-06-30 16:30:00', '1ST SEMESTER'),
(6, 25, 3, 10, 60, 'SJUJB5', 'Agriculture', 'All Subjects', '2025-08-29 16:45:00', '2025-08-30 16:45:00', '1ST SEMESTER'),
(17, 25, 1, 100, 60, 'UUXLHF', 'Agriculture', 'All Subjects', '2025-08-31 19:02:00', '2025-09-01 19:02:00', '1ST SEMESTER'),
(18, 25, 1, 100, 60, '6VBI62', 'Agriculture', 'All Subjects', '2025-08-31 19:53:00', '2025-09-01 19:53:00', '1ST SEMESTER'),
(19, 25, 3, 100, 60, '3YUA3D', 'Agriculture', 'All Subjects', '2025-08-31 20:08:00', '2025-09-01 20:08:00', '1ST SEMESTER'),
(20, 25, 8, 100, 60, 'RFSZZL', 'Agriculture', 'All Subjects', '2025-08-31 20:11:00', '2025-09-01 20:12:00', '1ST SEMESTER');

-- --------------------------------------------------------

--
-- Table structure for table `exam_parts`
--

CREATE TABLE `exam_parts` (
  `part_id` int(11) NOT NULL,
  `test_id` int(11) DEFAULT NULL,
  `subject` varchar(90) DEFAULT NULL,
  `total_questions` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `questions`
--

CREATE TABLE `questions` (
  `q_id` int(11) NOT NULL,
  `question_desc` text NOT NULL,
  `option_a` text NOT NULL,
  `option_b` text NOT NULL,
  `option_c` text NOT NULL,
  `option_d` text NOT NULL,
  `correct_answer` text NOT NULL,
  `user_id` int(11) NOT NULL,
  `attachment_file` varchar(90) NOT NULL,
  `difficulty_id` int(11) NOT NULL,
  `subject` varchar(90) NOT NULL,
  `Course` varchar(90) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `questions`
--

INSERT INTO `questions` (`q_id`, `question_desc`, `option_a`, `option_b`, `option_c`, `option_d`, `correct_answer`, `user_id`, `attachment_file`, `difficulty_id`, `subject`, `Course`) VALUES
(1, 'Which of the following animals is a ruminant?', 'Pig', 'Horse', 'Cow', 'Dog', 'Cow', 25, 'files/', 1, 'Animal Science', 'Agriculture'),
(2, 'What is the primary product of layers?', 'Milk', 'Eggs', 'Wool', 'Meat', 'Eggs', 25, 'files/', 1, 'Animal Science', 'Agriculture'),
(3, 'Which vitamin is commonly added to animal feeds to improve bone health?', 'Vitamin C', 'Vitamin D', 'Vitamin K', 'Vitamin A', 'Vitamin D', 25, 'files/', 1, 'Animal Science', 'Agriculture'),
(4, 'What is the term for giving birth in pigs?', 'Calving', 'Kindling', 'Farrowing', 'Lambing', 'Farrowing', 25, 'files/', 1, 'Animal Science', 'Agriculture'),
(5, 'Identify the digestive system of a cow', 'Monogastric', 'Polygastric', 'Ruminant', 'Carnivore', 'Ruminant', 25, 'files/a6910d6f-8b8f-43d0-96df-5a27246421ec3942038577721710428.jpg', 1, 'Animal Science', 'Agriculture'),
(6, 'Which part of the plant is responsible for photosynthesis?', 'Stem', 'Leaf', 'Root', 'Flower', 'Leaf', 25, 'files/', 1, 'Crop Science', 'Agriculture'),
(7, 'Which crop is commonly referred to as the “Golden Grain”?', 'Rice', 'Corn', 'Wheat', 'Soybean', 'Wheat', 25, 'files/', 1, 'Crop Science', 'Agriculture'),
(8, 'What is the most common method of plant reproduction in corn?', 'Budding', 'Grafting', 'Seeds', 'Cuttings', 'Seeds', 25, 'files/', 1, 'Crop Science', 'Agriculture'),
(9, 'What is the ideal time to water crops?', 'Midday', 'Afternoon', 'Early morning', 'Midnight', 'Early morning', 25, 'files/', 1, 'Crop Science', 'Agriculture'),
(10, 'Which of the following crops is a legume?', 'Rice', 'Mungbean', 'Sugarcane', 'Banana', 'Mungbean', 25, 'files/', 1, 'Crop Science', 'Agriculture'),
(11, 'Which soil type retains the most water?', 'Clay', 'Sandy', 'Loamy', 'Silty', 'Clay', 25, 'files/', 1, 'Soil Science', 'Agriculture'),
(12, 'Which of the following best describes topsoil?', 'Deepest soil layer', 'Uppermost fertile layer', 'Non-organic layer', 'Bedrock layer', 'Uppermost fertile layer', 25, 'files/', 1, 'Soil Science', 'Agriculture'),
(13, 'What is the pH value of a neutral soil?', '5', '6', '7', '8', '7', 25, 'files/', 1, 'Soil Science', 'Agriculture'),
(14, 'Which of these is used to measure soil pH?', 'Thermometer', 'Rain gauge', 'pH meter', 'Barometer', 'pH meter', 25, 'files/', 1, 'Soil Science', 'Agriculture'),
(15, 'Identify this soil profile diagram:', 'Bedrock map', 'Soil triangle', 'Soil horizon', 'Irrigation system', 'Soil horizon', 25, 'files/Soil-Horizons-Layers-Diagram-Chart.jpg', 1, 'Soil Science', 'Agriculture'),
(16, 'What is the law of supply?', 'Price ?, supply ?', 'Price ?, supply ?', 'Demand ?, supply ?', 'Supply remains fixed', 'Price ?, supply ?', 25, 'files/', 1, 'Agricultural Economics and Marketing', 'Agriculture'),
(17, 'Which is an example of a fixed cost in farming?', 'Seeds', 'Fuel', 'Machinery', 'Fertilizer', 'Machinery', 25, 'files/', 1, 'Agricultural Economics and Marketing', 'Agriculture'),
(18, 'What is a common unit of measurement in agricultural marketing?', 'Kilometer', 'Liter', 'Kilogram', 'Newton', 'Kilogram', 25, 'files/', 1, 'Agricultural Economics and Marketing', 'Agriculture'),
(19, 'What does ROI stand for?', ' Rate of Input', 'Return on Investment', 'Revenue on Insurance', 'Run Over Inventory', 'Return on Investment', 25, 'files/', 1, 'Agricultural Economics and Marketing', 'Agriculture'),
(20, 'Which of the following is a marketing function?', 'Planting', 'Irrigation', 'Transportation', 'Harvesting', 'Transportation', 25, 'files/', 1, 'Agricultural Economics and Marketing', 'Agriculture'),
(21, 'What is the main goal of agricultural extension?', 'Increase land area', 'Teach farmers new techniques', 'Produce seeds', 'Monitor weather', 'Teach farmers new techniques', 25, 'files/', 1, 'Agricultural Extension and Communication', 'Agriculture'),
(22, 'Which tool is used to gather feedback from farmers?', 'Leaflet', 'Survey', 'Brochure', 'Poster', 'Survey', 25, 'files/', 1, 'Agricultural Extension and Communication', 'Agriculture'),
(23, 'Which of the following is a mass communication method?', 'Field demonstration', 'Seminar', 'Radio broadcast', 'Group meeting', 'Radio broadcast', 25, 'files/', 2, 'Agricultural Extension and Communication', 'Agriculture'),
(24, 'Which term describes two-way communication in extension?', 'Transfer', 'Feedback', 'Dialog', 'Dissemination', 'Dialog', 25, 'files/', 2, 'Agricultural Extension and Communication', 'Agriculture'),
(25, 'What is an extension worker expected to do?', 'Harvest crops', 'Diagnose diseases', 'Share innovations with farmers', 'Sell farm inputs', 'Share innovations with farmers', 25, 'files/', 2, 'Agricultural Extension and Communication', 'Agriculture'),
(26, 'Which organism causes plant diseases?', 'Fungus', 'Clay', 'Sand', 'Sunlight', 'Fungus', 25, 'files/', 3, 'CRO Protection', 'Agriculture'),
(27, 'What is the common pest of rice plants?', 'Brown planthopper', 'Mosquito', 'Ladybug', 'Dragonfly', 'Brown planthopper', 25, 'files/OIP (1).jpg', 3, 'CRO Protection', 'Agriculture'),
(28, 'Which method of pest control uses chemicals?', 'Biological', 'Cultural', 'Mechanical', 'Chemical', 'Chemical', 25, 'files/', 3, 'CRO Protection', 'Agriculture'),
(29, 'The use of resistant varieties is an example of:', 'Cultural control', 'Biological control', 'Genetic control', 'Mechanical control', 'Genetic control', 25, 'files/', 1, 'CRO Protection', 'Agriculture'),
(30, 'Which tool is commonly used to spray pesticides?', 'Hoe', 'Sprayer', 'Tractor', 'Weeder', 'Sprayer', 25, 'files/', 3, 'CRO Protection', 'Agriculture');

-- --------------------------------------------------------

--
-- Table structure for table `studentdata_exams`
--

CREATE TABLE `studentdata_exams` (
  `id` int(11) NOT NULL,
  `test_id` int(11) NOT NULL,
  `q_id` int(11) NOT NULL,
  `answer` text NOT NULL,
  `status` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `access_code` varchar(90) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `studentdata_exams`
--

INSERT INTO `studentdata_exams` (`id`, `test_id`, `q_id`, `answer`, `status`, `student_id`, `access_code`) VALUES
(1, 6, 1, 'Cow', 1, 55, 'SJUJB5'),
(2, 6, 11, 'Clay', 1, 55, 'SJUJB5'),
(3, 6, 6, 'Leaf', 1, 55, 'SJUJB5'),
(4, 17, 1, '', 0, 0, 'UUXLHF'),
(5, 18, 26, '', 0, 55, '6VBI62'),
(6, 19, 20, 'Transportation', 1, 55, '3YUA3D'),
(7, 19, 25, '', 0, 55, '3YUA3D'),
(8, 19, 30, '', 0, 55, '3YUA3D'),
(9, 20, 1, 'Cow', 1, 55, 'RFSZZL'),
(10, 20, 2, 'Eggs', 1, 55, 'RFSZZL'),
(11, 20, 3, 'Vitamin D', 1, 55, 'RFSZZL'),
(12, 20, 16, '', 0, 55, 'RFSZZL'),
(13, 20, 17, '', 0, 55, 'RFSZZL'),
(14, 20, 18, '', 0, 55, 'RFSZZL'),
(15, 20, 21, '', 0, 55, 'RFSZZL'),
(16, 20, 26, '', 0, 55, 'RFSZZL'),
(17, 21, 1, '', 0, 55, 'TG7454'),
(18, 21, 1, 'No Answer', 0, 55, 'TG7454'),
(19, 21, 1, 'No Answer', 0, 55, 'TG7454'),
(20, 21, 1, 'No Answer', 0, 55, 'TG7454'),
(21, 21, 1, 'No Answer', 0, 55, 'TG7454'),
(22, 21, 1, 'No Answer', 0, 55, 'TG7454'),
(23, 22, 1, '', 0, 55, 'YY8WDW'),
(24, 22, 1, 'No Answer', 0, 55, 'YY8WDW'),
(25, 22, 1, 'No Answer', 0, 55, 'YY8WDW'),
(26, 22, 1, 'No Answer', 0, 55, 'YY8WDW'),
(27, 23, 1, '', 0, 55, 'P5NW24'),
(28, 23, 1, 'No Answer', 0, 55, 'P5NW24'),
(29, 23, 1, '', 0, 55, 'P5NW24'),
(30, 23, 1, 'No Answer', 0, 55, 'P5NW24'),
(31, 24, 2, '', 0, 55, '5QAMZ7');

-- --------------------------------------------------------

--
-- Table structure for table `studentdata_tests`
--

CREATE TABLE `studentdata_tests` (
  `id` int(11) NOT NULL,
  `test_id` int(11) NOT NULL,
  `q_id` int(11) NOT NULL,
  `answer` text NOT NULL,
  `status` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `ID_PERTAKE` varchar(90) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `studentresult_exams`
--

CREATE TABLE `studentresult_exams` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `test_id` int(11) NOT NULL,
  `score` int(11) NOT NULL,
  `percentage` int(11) NOT NULL,
  `remarks` text NOT NULL,
  `date_taken` text NOT NULL,
  `access_code` varchar(90) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `studentresult_exams`
--

INSERT INTO `studentresult_exams` (`id`, `student_id`, `test_id`, `score`, `percentage`, `remarks`, `date_taken`, `access_code`) VALUES
(1, 55, 6, 3, 100, 'PASSED', '2025-08-31', 'SJUJB5'),
(2, 55, 17, 0, 0, 'FAILED', '2025-08-31', 'UUXLHF'),
(3, 55, 18, 0, 0, 'FAILED', '2025-08-31', '6VBI62'),
(4, 55, 19, 1, 33, 'FAILED', '2025-08-31', '3YUA3D'),
(5, 55, 20, 3, 38, 'FAILED', '2025-08-31', 'RFSZZL'),
(6, 55, 21, 0, 0, 'FAILED', '2025-08-31', 'TG7454'),
(7, 55, 22, 0, 0, 'FAILED', '2025-08-31', 'YY8WDW'),
(8, 55, 23, 0, 0, 'FAILED', '2025-08-31', 'P5NW24'),
(9, 55, 24, 0, 0, 'FAILED', '2025-08-31', '5QAMZ7');

-- --------------------------------------------------------

--
-- Table structure for table `studentresult_test`
--

CREATE TABLE `studentresult_test` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `test_id` int(11) NOT NULL,
  `score` int(11) NOT NULL,
  `percentage` int(11) NOT NULL,
  `remarks` text NOT NULL,
  `date_taken` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tblactivities`
--

CREATE TABLE `tblactivities` (
  `ActivityID` int(11) NOT NULL,
  `Title` varchar(90) NOT NULL,
  `Description` varchar(90) NOT NULL,
  `Course` varchar(90) NOT NULL,
  `Subject` varchar(90) NOT NULL,
  `Image1` varchar(90) NOT NULL,
  `Image2` varchar(90) NOT NULL,
  `Image3` varchar(90) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tblactivities`
--

INSERT INTO `tblactivities` (`ActivityID`, `Title`, `Description`, `Course`, `Subject`, `Image1`, `Image2`, `Image3`) VALUES
(3, 'sad', 'asd', 'Agriculture', 'Agricultural Extension and Communication', 'files/cutomer.png', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `tblcourse`
--

CREATE TABLE `tblcourse` (
  `CourseID` int(11) NOT NULL,
  `Course` varchar(90) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tblcourse`
--

INSERT INTO `tblcourse` (`CourseID`, `Course`) VALUES
(6, 'Agriculture');

-- --------------------------------------------------------

--
-- Table structure for table `tblexamquestion`
--

CREATE TABLE `tblexamquestion` (
  `eq_id` int(11) NOT NULL,
  `q_id` int(11) NOT NULL,
  `access_code` varchar(90) NOT NULL,
  `subject` varchar(90) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tblexamquestion`
--

INSERT INTO `tblexamquestion` (`eq_id`, `q_id`, `access_code`, `subject`) VALUES
(1, 3, 'XZ51DQ', 'Animal Science'),
(2, 4, 'XZ51DQ', 'Animal Science'),
(3, 5, 'XZ51DQ', 'Animal Science'),
(4, 6, 'XZ51DQ', 'Crop Science'),
(5, 7, 'XZ51DQ', 'Crop Science'),
(6, 8, 'XZ51DQ', 'Crop Science'),
(7, 13, 'XZ51DQ', 'Soil Science'),
(8, 14, 'XZ51DQ', 'Soil Science'),
(9, 15, 'XZ51DQ', 'Soil Science'),
(10, 16, 'XZ51DQ', 'Agricultural Economics and Marketing'),
(11, 17, 'XZ51DQ', 'Agricultural Economics and Marketing'),
(12, 18, 'XZ51DQ', 'Agricultural Economics and Marketing'),
(13, 1, 'BNXUL3', 'Animal Science'),
(14, 3, 'BNXUL3', 'Animal Science'),
(15, 5, 'BNXUL3', 'Animal Science'),
(16, 7, 'BNXUL3', 'Crop Science'),
(17, 8, 'BNXUL3', 'Crop Science'),
(18, 9, 'BNXUL3', 'Crop Science'),
(19, 11, 'BNXUL3', 'Soil Science'),
(20, 12, 'BNXUL3', 'Soil Science'),
(21, 15, 'BNXUL3', 'Soil Science'),
(22, 17, 'BNXUL3', 'Agricultural Economics and Marketing'),
(23, 18, 'BNXUL3', 'Agricultural Economics and Marketing'),
(24, 19, 'BNXUL3', 'Agricultural Economics and Marketing'),
(25, 23, 'BNXUL3', 'Agricultural Extension and Communication'),
(26, 24, 'BNXUL3', 'Agricultural Extension and Communication'),
(27, 25, 'BNXUL3', 'Agricultural Extension and Communication'),
(28, 26, 'BNXUL3', 'CRO Protection'),
(29, 27, 'BNXUL3', 'CRO Protection'),
(30, 28, 'BNXUL3', 'CRO Protection'),
(31, 1, '7531RQ', 'Animal Science'),
(32, 2, '7531RQ', 'Animal Science'),
(33, 3, '7531RQ', 'Animal Science'),
(34, 4, '7531RQ', 'Animal Science'),
(35, 5, '7531RQ', 'Animal Science'),
(36, 6, '7531RQ', 'Crop Science'),
(37, 7, '7531RQ', 'Crop Science'),
(38, 8, '7531RQ', 'Crop Science'),
(39, 9, '7531RQ', 'Crop Science'),
(40, 10, '7531RQ', 'Crop Science'),
(41, 11, '7531RQ', 'Soil Science'),
(42, 17, '7531RQ', 'Agricultural Economics and Marketing'),
(43, 22, '7531RQ', 'Agricultural Extension and Communication'),
(44, 29, '7531RQ', 'CRO Protection'),
(45, 1, 'IG9N2Y', 'Animal Science'),
(46, 6, 'IG9N2Y', 'Crop Science'),
(47, 11, 'IG9N2Y', 'Soil Science'),
(48, 16, 'IG9N2Y', 'Agricultural Economics and Marketing'),
(49, 21, 'IG9N2Y', 'Agricultural Extension and Communication'),
(50, 26, 'IG9N2Y', 'CRO Protection'),
(51, 5, 'J5BINO', 'Animal Science'),
(52, 7, 'J5BINO', 'Crop Science'),
(53, 11, 'J5BINO', 'Soil Science'),
(54, 16, 'J5BINO', 'Agricultural Economics and Marketing'),
(55, 21, 'J5BINO', 'Agricultural Extension and Communication'),
(56, 26, 'J5BINO', 'CRO Protection'),
(57, 1, 'SJUJB5', 'Animal Science'),
(58, 6, 'SJUJB5', 'Crop Science'),
(59, 11, 'SJUJB5', 'Soil Science'),
(60, 1, 'AK14Q3', 'Animal Science'),
(61, 1, 'T7Q8BM', 'Animal Science'),
(62, 1, 'AIIBP7', 'Animal Science'),
(63, 1, 'N9GOQI', 'Animal Science'),
(64, 2, 'N9GOQI', 'Animal Science'),
(65, 3, 'N9GOQI', 'Animal Science'),
(66, 4, 'N9GOQI', 'Animal Science'),
(67, 5, 'N9GOQI', 'Animal Science'),
(68, 6, 'N9GOQI', 'Crop Science'),
(69, 12, 'N9GOQI', 'Soil Science'),
(70, 1, '1WGPQN', 'Animal Science'),
(71, 1, 'KQP4NP', 'Animal Science'),
(72, 6, 'KQP4NP', 'Crop Science'),
(73, 11, 'KQP4NP', 'Soil Science'),
(74, 1, 'F76I1X', 'Animal Science'),
(75, 6, 'F76I1X', 'Crop Science'),
(76, 11, 'F76I1X', 'Soil Science'),
(77, 1, 'K2FD7A', 'Animal Science'),
(78, 6, 'K2FD7A', 'Crop Science'),
(79, 1, 'B7LQRH', 'Animal Science'),
(80, 1, 'Q8Q4EJ', 'Animal Science'),
(81, 1, 'UUXLHF', 'Animal Science'),
(82, 26, '6VBI62', 'CRO Protection'),
(83, 20, '3YUA3D', 'Agricultural Economics and Marketing'),
(84, 25, '3YUA3D', 'Agricultural Extension and Communication'),
(85, 30, '3YUA3D', 'CRO Protection'),
(86, 1, 'RFSZZL', 'Animal Science'),
(87, 2, 'RFSZZL', 'Animal Science'),
(88, 3, 'RFSZZL', 'Animal Science'),
(89, 16, 'RFSZZL', 'Agricultural Economics and Marketing'),
(90, 17, 'RFSZZL', 'Agricultural Economics and Marketing'),
(91, 18, 'RFSZZL', 'Agricultural Economics and Marketing'),
(92, 21, 'RFSZZL', 'Agricultural Extension and Communication'),
(93, 26, 'RFSZZL', 'CRO Protection'),
(94, 1, 'TG7454', 'Animal Science'),
(95, 1, 'YY8WDW', 'Animal Science'),
(96, 1, 'P5NW24', 'Animal Science'),
(97, 2, '5QAMZ7', 'Animal Science');

-- --------------------------------------------------------

--
-- Table structure for table `tblprequestion`
--

CREATE TABLE `tblprequestion` (
  `pq_id` int(11) NOT NULL,
  `q_id` int(11) NOT NULL,
  `test_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tblprequestion`
--

INSERT INTO `tblprequestion` (`pq_id`, `q_id`, `test_id`) VALUES
(1, 1, 1),
(2, 2, 1),
(3, 3, 1),
(4, 4, 1),
(5, 5, 1),
(6, 26, 2),
(7, 27, 2),
(8, 28, 2),
(9, 30, 2);

-- --------------------------------------------------------

--
-- Table structure for table `tblsubject`
--

CREATE TABLE `tblsubject` (
  `SubjectID` int(11) NOT NULL,
  `Subject` varchar(90) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tblsubject`
--

INSERT INTO `tblsubject` (`SubjectID`, `Subject`) VALUES
(1, 'Animal Science'),
(2, 'Crop Science'),
(3, 'Soil Science'),
(4, 'Agricultural Economics and Marketing'),
(5, 'Agricultural Extension and Communication'),
(6, 'CRO Protection');

-- --------------------------------------------------------

--
-- Table structure for table `tests`
--

CREATE TABLE `tests` (
  `test_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `difficulty_id` int(11) NOT NULL,
  `total_questions` int(11) NOT NULL,
  `passing_rate` int(11) NOT NULL,
  `time_limit` int(11) NOT NULL,
  `test_desc` text NOT NULL,
  `test_subject` text NOT NULL,
  `access_code` text NOT NULL,
  `Semester` varchar(90) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tests`
--

INSERT INTO `tests` (`test_id`, `user_id`, `difficulty_id`, `total_questions`, `passing_rate`, `time_limit`, `test_desc`, `test_subject`, `access_code`, `Semester`) VALUES
(1, 25, 1, 5, 40, 5, 'Agriculture', 'Animal Science', '', ''),
(2, 25, 3, 4, 60, 5, 'Agriculture', 'CRO Protection', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `usertype_id` int(11) NOT NULL,
  `fname` text NOT NULL,
  `mname` text NOT NULL,
  `lname` text NOT NULL,
  `username` text NOT NULL,
  `password` text NOT NULL,
  `user_type` text NOT NULL DEFAULT 'Student',
  `course` text NOT NULL,
  `year` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `usertype_id`, `fname`, `mname`, `lname`, `username`, `password`, `user_type`, `course`, `year`) VALUES
(25, 1, 'admin', 'admin', 'admin', 'admin', 'admin', 'Admin', '', ''),
(55, 3, 'jan', 'a', 'jan', 'jan', 'jan', 'Student', 'Agriculture', '1ST SEMESTER'),
(2025001, 3, 'Juan', 'D', 'Dela Cruz', 'juandelacruz', 'pass123', 'Student', 'BSIT', '1ST SEMESTER'),
(2025002, 3, 'Maria', 'S', 'Santos', 'mariasantos', 'secret456', 'Student', 'BSA', '2ND SEMESTER'),
(2025003, 3, 'Jose', 'P', 'Reyes', 'josereyes', 'welcome789', 'Student', 'BSBA', '1ST SEMESTER'),
(2130306, 3, 'Jaimaica Gloria', 'Viernes', 'Rosario', 'rjaimaica', 'rjaimaica@_123', 'Student', 'BSIT', '1ST SEMESTER'),
(2130566, 3, 'Rodgine', 'Baclig', 'Mallari', 'rujang123', 'rod@123', 'Student', 'BSIT', '1ST SEMESTER');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `examproper`
--
ALTER TABLE `examproper`
  ADD PRIMARY KEY (`test_id`);

--
-- Indexes for table `exam_parts`
--
ALTER TABLE `exam_parts`
  ADD PRIMARY KEY (`part_id`);

--
-- Indexes for table `questions`
--
ALTER TABLE `questions`
  ADD PRIMARY KEY (`q_id`);

--
-- Indexes for table `studentdata_exams`
--
ALTER TABLE `studentdata_exams`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `studentdata_tests`
--
ALTER TABLE `studentdata_tests`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `studentresult_exams`
--
ALTER TABLE `studentresult_exams`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `studentresult_test`
--
ALTER TABLE `studentresult_test`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tblactivities`
--
ALTER TABLE `tblactivities`
  ADD PRIMARY KEY (`ActivityID`);

--
-- Indexes for table `tblcourse`
--
ALTER TABLE `tblcourse`
  ADD PRIMARY KEY (`CourseID`);

--
-- Indexes for table `tblexamquestion`
--
ALTER TABLE `tblexamquestion`
  ADD PRIMARY KEY (`eq_id`);

--
-- Indexes for table `tblprequestion`
--
ALTER TABLE `tblprequestion`
  ADD PRIMARY KEY (`pq_id`);

--
-- Indexes for table `tblsubject`
--
ALTER TABLE `tblsubject`
  ADD PRIMARY KEY (`SubjectID`);

--
-- Indexes for table `tests`
--
ALTER TABLE `tests`
  ADD PRIMARY KEY (`test_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `examproper`
--
ALTER TABLE `examproper`
  MODIFY `test_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `exam_parts`
--
ALTER TABLE `exam_parts`
  MODIFY `part_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `questions`
--
ALTER TABLE `questions`
  MODIFY `q_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `studentdata_exams`
--
ALTER TABLE `studentdata_exams`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `studentdata_tests`
--
ALTER TABLE `studentdata_tests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `studentresult_exams`
--
ALTER TABLE `studentresult_exams`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `studentresult_test`
--
ALTER TABLE `studentresult_test`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tblactivities`
--
ALTER TABLE `tblactivities`
  MODIFY `ActivityID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tblcourse`
--
ALTER TABLE `tblcourse`
  MODIFY `CourseID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tblexamquestion`
--
ALTER TABLE `tblexamquestion`
  MODIFY `eq_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=98;

--
-- AUTO_INCREMENT for table `tblprequestion`
--
ALTER TABLE `tblprequestion`
  MODIFY `pq_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `tblsubject`
--
ALTER TABLE `tblsubject`
  MODIFY `SubjectID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tests`
--
ALTER TABLE `tests`
  MODIFY `test_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2130567;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
