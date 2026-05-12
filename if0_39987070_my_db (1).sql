-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 17, 2025 at 06:46 PM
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
-- Database: `if0_39987070_my_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `name` varchar(150) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password`, `name`, `created_at`) VALUES
(1, 'admin', '1234', 'Admin', '2025-09-25 13:27:01');

-- --------------------------------------------------------

--
-- Table structure for table `blood_donors`
--

CREATE TABLE `blood_donors` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `name` varchar(150) NOT NULL,
  `blood_group` varchar(5) NOT NULL,
  `phone` varchar(40) DEFAULT NULL,
  `last_donation` date DEFAULT NULL,
  `available` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `blood_donors`
--

INSERT INTO `blood_donors` (`id`, `user_id`, `name`, `blood_group`, `phone`, `last_donation`, `available`, `created_at`) VALUES
(1, 1, 'Md Golam Rabbi', 'B+', '01930791594', '2025-11-02', 1, '2025-11-30 06:28:11'),
(2, 2, 'Md Saykot', 'A+', '01854698542', '2025-11-03', 1, '2025-11-30 07:45:15'),
(3, 3, 'MD shakib', 'O+', '01745896541', '2025-11-02', 1, '2025-11-30 07:47:12');

-- --------------------------------------------------------

--
-- Table structure for table `marks`
--

CREATE TABLE `marks` (
  `id` int(11) NOT NULL,
  `roll` varchar(20) NOT NULL,
  `department` varchar(50) NOT NULL,
  `semester` int(2) NOT NULL,
  `subject_id` int(11) NOT NULL,
  `test_type` enum('quiz-test-1','quiz-test-2','class-test-1','class-test-2','mid','attendance') NOT NULL DEFAULT 'quiz-test-1',
  `obtain` int(5) NOT NULL,
  `total` int(5) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `marks`
--

INSERT INTO `marks` (`id`, `roll`, `department`, `semester`, `subject_id`, `test_type`, `obtain`, `total`, `created_at`) VALUES
(5, '743693', 'CST', 6, 16, 'quiz-test-1', 6, 10, '2025-09-20 08:16:56'),
(6, '743693', 'CST', 6, 16, 'quiz-test-2', 0, 0, '2025-09-20 08:16:56'),
(7, '743693', 'CST', 6, 16, 'class-test-1', 0, 0, '2025-09-20 08:16:56'),
(8, '743693', 'CST', 6, 16, 'class-test-2', 0, 0, '2025-09-20 08:16:56'),
(9, '743693', 'CST', 6, 16, 'mid', 0, 0, '2025-09-20 08:16:56'),
(10, '743693', 'CST', 6, 16, 'attendance', 0, 0, '2025-09-20 08:16:56'),
(22, '743693', 'CST', 6, 22, 'quiz-test-1', 5, 5, '2025-09-21 12:49:16'),
(23, '743693', 'CST', 6, 22, 'quiz-test-2', 0, 0, '2025-09-21 12:49:16'),
(24, '743693', 'CST', 6, 22, 'class-test-1', 8, 10, '2025-09-21 12:49:16'),
(25, '743693', 'CST', 6, 22, 'class-test-2', 0, 0, '2025-09-21 12:49:16'),
(26, '743693', 'CST', 6, 22, 'mid', 0, 0, '2025-09-21 12:49:16'),
(27, '743693', 'CST', 6, 22, 'attendance', 0, 0, '2025-09-21 12:49:16'),
(52, '743738', 'CST', 6, 16, 'quiz-test-1', 10, 10, '2025-10-03 05:09:02'),
(53, '743738', 'CST', 6, 16, 'quiz-test-2', 10, 10, '2025-10-03 05:09:02'),
(54, '743738', 'CST', 6, 16, 'class-test-1', 10, 10, '2025-10-03 05:09:02'),
(55, '743738', 'CST', 6, 16, 'class-test-2', 10, 10, '2025-10-03 05:09:02'),
(56, '743738', 'CST', 6, 16, 'mid', 9, 10, '2025-10-03 05:09:02'),
(57, '743738', 'CST', 6, 16, 'attendance', 8, 10, '2025-10-03 05:09:02');

-- --------------------------------------------------------

--
-- Table structure for table `notices`
--

CREATE TABLE `notices` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `teacher_id` int(11) NOT NULL,
  `target_department` varchar(50) DEFAULT 'all',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notices`
--

INSERT INTO `notices` (`id`, `title`, `content`, `teacher_id`, `target_department`, `created_at`) VALUES
(8, 'collage bondo', '20-08-25', 1, 'all', '2025-09-20 11:13:37'),
(9, 'Next Exam', 'Nexy day all exam', 2, 'all', '2025-09-20 11:15:39'),
(10, 'Skill Compitision', 'Today 10 am.', 0, 'all', '2025-09-26 18:09:04');

-- --------------------------------------------------------

--
-- Table structure for table `pending_students`
--

CREATE TABLE `pending_students` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `roll` varchar(100) NOT NULL,
  `registration` varchar(100) DEFAULT NULL,
  `department` varchar(100) DEFAULT NULL,
  `semester` varchar(50) DEFAULT NULL,
  `session` varchar(50) DEFAULT NULL,
  `shift` varchar(50) DEFAULT NULL,
  `father_name` varchar(150) DEFAULT NULL,
  `mother_name` varchar(150) DEFAULT NULL,
  `father_phone` varchar(50) DEFAULT NULL,
  `mother_phone` varchar(50) DEFAULT NULL,
  `present_address` varchar(50) DEFAULT NULL,
  `permanent_address` varchar(50) DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `reg_paper_image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pending_teachers`
--

CREATE TABLE `pending_teachers` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `department` varchar(100) DEFAULT NULL,
  `shift` varchar(50) DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `qualification` varchar(150) DEFAULT NULL,
  `designation` varchar(150) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `roll` varchar(50) NOT NULL,
  `registration` varchar(50) NOT NULL,
  `department` varchar(50) NOT NULL,
  `semester` varchar(20) DEFAULT NULL,
  `session` varchar(20) NOT NULL,
  `shift` varchar(20) DEFAULT NULL,
  `father_name` varchar(100) DEFAULT NULL,
  `mother_name` varchar(100) DEFAULT NULL,
  `father_phone` varchar(20) DEFAULT NULL,
  `mother_phone` varchar(20) DEFAULT NULL,
  `present_address` text DEFAULT NULL,
  `permanent_address` text DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `result` varchar(50) NOT NULL,
  `reg_paper_image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `name`, `roll`, `registration`, `department`, `semester`, `session`, `shift`, `father_name`, `mother_name`, `father_phone`, `mother_phone`, `present_address`, `permanent_address`, `phone`, `image`, `result`, `reg_paper_image`) VALUES
(33, 'Md Golam Rabbi', '743693', '1502269497', 'CST', '6th', '22-23', 'Day', 'MD Omor Ali', 'Mst Nurnahar begum', '01731398212', '01792157028', 'jhalakhati', 'jhalakhati', '01930791594', '1759389831_nano-banana-2025-09-28T15-27-49.png', 'Not Completed', '1758824618_IMG_20230201_214310_591.jpg'),
(45, 'RK Saykot', '743738', '1502269452', 'CST', '6th', '22-23', 'Day', 'Md Mamun', 'Mst Shoke', '01981736667', '01981736667', 'Barishal', 'Barishal', '01981736667', '1759389762_passport.jpg', 'Not Completed', '1759377057_1758913808_passport.jpg'),
(49, 'MD. ABU BAKOR', '743782', '743782', 'CST', '6th', '22-23', 'Day', 'Md Anowar', 'Mst sima', '01761985819', '', '', '', '01600018399', 'stu_1759385776_49142ee6.png', 'Not Completed', NULL),
(50, 'Md Mahir Hossain', '743757', '1502269433', 'CST', '6th', '22-23', 'Day', 'Md Zakir Hossain', 'Mahenur Begum', '01401587672', '01727494977', 'Luthfar Rahman sarok,Block A,Nathullabad, Barisal', 'Luthfar Rahman sarok,Block A,Nathullabad, Barisal', '01727494977', 'stu_1759385762_eb16bc26.jpg', 'Not Completed', NULL),
(51, 'A.R.Sabab', '743723', '1502269467', 'CST', '6th', '22-23', 'Day', 'Shahadat Hossin mMonir', 'Umme salma', '01727492450', '', 'Nobogram Road chowmatha , barishal', 'Nobogram Road chowmatha , barishal', '01727492450', 'stu_1759387179_d1af6c66.jpg', 'Not Completed', NULL),
(52, 'Rup saha', '743715', '1502269475', 'CST', '6th', '22-23', 'Day', 'Jeten saha', 'Sipra saha', '01925743965', '', 'Chok bazar,Barishal', 'Barishal Sadar', '01903853283', 'stu_1759388419_50029aa9.jpg', 'Not Completed', NULL),
(53, 'Rumman Khan', '743739', '', 'CST', '6th', '2022-2023', 'Day', 'MD Mezanur Rahaman', 'Khushi Akter', '01721175878', '01742360028', 'Sagordi , Barishal', 'Sagordi, Barishal', '01318365370', 'stu_1759391774_67b0316e.jpg', 'Not Completed', NULL),
(54, 'Fazla Rabbi', '743780', '1502269420', 'CST', '6th', '22-23', 'Day', '', '', '', '', '', '', '01331632027', NULL, 'Not Completed', NULL),
(55, 'MD.Nirob Hossen', '643896', '1502196260', 'CST', '6th', '21-22', 'Day', 'MD.Mizan Howlader', 'MST.Rubi Begum', '01925743965', '', 'Barishal sadear', 'Barishal Sadar', '01778678252', NULL, 'Not Completed', NULL),
(56, 'Md. Noyon', '743737', '150222222', 'CST', '6th', '22-23', 'Day', '', '', '', '', '', '', '', NULL, 'Not Completed', NULL),
(57, 'Md Kashif Mustari', '743684', '1502269506', 'CST', '6th', '22-23', 'Day', 'Md Kamal Uddin', 'Mahmuda Akter', '01998660757', '01980685168', 'Bhola, Barisal, Bangladesh', 'Barisal, Bangladesh', '01998660758', 'stu_1759484571_703a23a2.jpg', '', NULL),
(58, 'Md Sabbir Ahmad', '841569', '1502340613', 'CST', '4th', '23-24', 'Day', '', '', '', '', '', '', '01982565969', NULL, '', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `student_notices`
--

CREATE TABLE `student_notices` (
  `id` int(11) NOT NULL,
  `student_roll` varchar(50) NOT NULL,
  `teacher_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `student_notices`
--

INSERT INTO `student_notices` (`id`, `student_roll`, `teacher_id`, `title`, `content`, `created_at`) VALUES
(6, '743738', 1, 'Okay', 'Try better', '2025-10-03 04:45:49');

-- --------------------------------------------------------

--
-- Table structure for table `subjects`
--

CREATE TABLE `subjects` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `department` varchar(50) NOT NULL,
  `semester` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `subjects`
--

INSERT INTO `subjects` (`id`, `name`, `department`, `semester`) VALUES
(11, 'Mathematics-I', 'CST', '1st'),
(12, 'Mathematics-II', 'CST', '2nd'),
(13, 'Mathematics-III', 'CST', '3rd'),
(14, 'Java Programming', 'CST', '4th'),
(15, 'Data Communication', 'CST', '5th'),
(16, 'Computer Networking', 'CST', '6th'),
(17, 'Project Work-II', 'CST', '7th'),
(18, 'Industrial Attachement', 'CST', '8th'),
(19, 'Mathmatics-2', 'ET', '2nd'),
(20, 'Principles of Marketing', 'CST', '6th'),
(21, 'Industrial Management', 'CST', '6th'),
(22, 'Database Management System', 'CST', '6th'),
(23, 'Sensor & IOT System', 'CST', '6th'),
(24, 'Microcontroller Based System Design & Development', 'CST', '6th'),
(25, 'Surveillance Security System', 'CST', '6th'),
(26, 'Web Development Project', 'CST', '6th');

-- --------------------------------------------------------

--
-- Table structure for table `teachers`
--

CREATE TABLE `teachers` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `username` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `department` varchar(50) NOT NULL,
  `shift` varchar(50) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `qualification` varchar(100) DEFAULT NULL,
  `designation` varchar(50) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `teachers`
--

INSERT INTO `teachers` (`id`, `name`, `username`, `email`, `password`, `department`, `shift`, `phone`, `qualification`, `designation`, `image`) VALUES
(1, 'Shakibur Rahaman', 'shakibsir', 'Shakibsrs403@gmail.com', '1234', 'CST', 'Day', '01575422037', 'BSc in CSE', 'Junior Instructor', '1758830347_shakib.jpg'),
(2, 'Kishore Kumar Roy', 'kishoresir', 'kkroydu@gmail.com', '1234', 'CST', 'Day', '01307721577', 'BSc in CSE', 'Instructor', '1758830337_1758364542_kishore.jpg'),
(8, 'Md. Sohel Molla', 'sohelsir', 'sohelmolla.cse@gmail.com', '1234', 'CST', 'Day', '01928973719', 'BSc in CSE', 'Junior Instructor', '1759418869_sohel.jpg'),
(9, 'Md. Masum', 'masumsir', 'mohammadmasum.info@gmail.com', '1234', 'CST', 'Day', '01682472489 ', 'BSc in CSE', 'Junior Instructor', '1758830322_1758364577_masum.jpg'),
(13, 'Engr. Shakil Al Masum', 'shakilsir', 'shakil8200@gmail.com', '1234', 'CST', 'Day', '01772489399', 'BSc in CSE', 'Chief Instructor & Head of the Department', '1759337203_1758830313_1758364518_shakil.jpg'),
(15, 'Rabeya Jannat ', 'rabeyamam', 'rabeya@gmail.com', '1234', 'CST', 'Morning', '01650134080', 'BSc in CSE', 'Instructor', '1758830294_1758364620_mam1.jpg'),
(16, 'Lylun Ara Lema', 'lemamam', 'lema@gmail.com', '1234', 'CST', 'Morning', '01606312206', 'BSc in CSE', 'Workshop Super', '1758830285_1758364564_mam.jpg'),
(17, 'Md. Selim Khelifa', 'selimsir', 'sk.aub608@gmail.com', '1234', 'CST', 'Morning', '01797010726', 'BSc in CSE', 'Junior Instructor', '1759337251_1758830278_1758364586_selim.jpg'),
(18, 'Uttam Malakar', 'uttamsir', 'malakaruttam1996@gmail.com', '1234', 'CST', 'Morning', '01732413775', 'BSc in CSE', 'Junior Instructor', '1758830269_1758364631_uttam.jpg'),
(20, 'Kazi Golam Kibria', 'kibriasir', 'gkibria061@gmail.com', '1234', 'CST', 'Morning', '01671932875', 'BSc in CSE', 'Junior Instructor', '1758830258_1758364532_kibria.jpg'),
(21, 'Perveg Mia', 'pervegsir', 'pervegmia@gmail.com', '1234', 'CST', 'Morning', '01736784252', 'BSc in CSE', 'Junior Instructor', '1758830247_1758364612_sir.jpg'),
(28, 'Mezba Uddin Gazi', NULL, 'mezbagazi09@gmail.com', '123456', 'CST', 'Morning', '01703225041', 'Bachelor\'s', 'Instructor', '1759337229_1758830304_1758364603_mezba.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `tests`
--

CREATE TABLE `tests` (
  `id` int(11) NOT NULL,
  `department` varchar(100) NOT NULL,
  `semester` varchar(50) NOT NULL,
  `shift` enum('Day','Morning') NOT NULL,
  `subject_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `type` varchar(50) NOT NULL,
  `date_time` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tests`
--

INSERT INTO `tests` (`id`, `department`, `semester`, `shift`, `subject_id`, `title`, `type`, `date_time`, `created_by`, `created_at`) VALUES
(3, 'CST', '6th', 'Day', 16, 'Chapter -2 QT', 'quiz-test-1', '2025-09-26 15:30:00', 1, '2025-09-25 02:29:04');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `role` enum('student','teacher') NOT NULL,
  `reg_no` varchar(80) DEFAULT NULL,
  `name` varchar(150) NOT NULL,
  `phone` varchar(40) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `role`, `reg_no`, `name`, `phone`, `password`, `created_at`) VALUES
(1, 'student', '1502269497', 'Md Golam Rabbi', '01930791594', NULL, '2025-11-30 06:26:01'),
(2, 'student', '1502264785', 'Md Saykot', '01854698542', NULL, '2025-11-30 07:45:03'),
(3, 'teacher', NULL, 'MD shakib', '01745896541', '$2y$10$0kfh41jiFYFF6NWtIcVUnuPhHYoa7ACrLOI6xKODmmnSJQDbzme7i', '2025-11-30 07:45:52');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `blood_donors`
--
ALTER TABLE `blood_donors`
  ADD PRIMARY KEY (`id`),
  ADD KEY `blood_group` (`blood_group`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `marks`
--
ALTER TABLE `marks`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notices`
--
ALTER TABLE `notices`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pending_students`
--
ALTER TABLE `pending_students`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pending_teachers`
--
ALTER TABLE `pending_teachers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roll` (`roll`),
  ADD UNIQUE KEY `registration` (`registration`),
  ADD UNIQUE KEY `roll_2` (`roll`);

--
-- Indexes for table `student_notices`
--
ALTER TABLE `student_notices`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_roll` (`student_roll`),
  ADD KEY `teacher_id` (`teacher_id`);

--
-- Indexes for table `subjects`
--
ALTER TABLE `subjects`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `teachers`
--
ALTER TABLE `teachers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `username_2` (`username`);

--
-- Indexes for table `tests`
--
ALTER TABLE `tests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `subject_id` (`subject_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_reg_no` (`reg_no`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `blood_donors`
--
ALTER TABLE `blood_donors`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `marks`
--
ALTER TABLE `marks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=58;

--
-- AUTO_INCREMENT for table `notices`
--
ALTER TABLE `notices`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `pending_students`
--
ALTER TABLE `pending_students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `pending_teachers`
--
ALTER TABLE `pending_teachers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=59;

--
-- AUTO_INCREMENT for table `student_notices`
--
ALTER TABLE `student_notices`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `subjects`
--
ALTER TABLE `subjects`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `teachers`
--
ALTER TABLE `teachers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `tests`
--
ALTER TABLE `tests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `blood_donors`
--
ALTER TABLE `blood_donors`
  ADD CONSTRAINT `fk_blood_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `tests`
--
ALTER TABLE `tests`
  ADD CONSTRAINT `tests_ibfk_1` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
