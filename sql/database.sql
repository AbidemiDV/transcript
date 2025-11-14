-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 22, 2025 at 12:23 AM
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
-- Database: `transcript_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--


--
-- Dumping data for table `departments`
--

;

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password`, `email`, `created_at`) VALUES
(1, 'admin', '$2y$10$3nezgShFOcTShdvcc9sTw.czyACGPCxoYwsw6NJocXENZw0.k4eMC', 'admin@gmail.com', '2025-05-02 20:06:38');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `matric_no` varchar(20) NOT NULL UNIQUE,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL UNIQUE,
  `level` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `password` varchar(255) NOT NULL,
  `department_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_students_department` FOREIGN KEY (`department_id`) REFERENCES `departments`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `matric_no`, `name`, `email`, `level`, `created_at`, `password`, `department_id`) VALUES
(1, 'S223303030', 'Linda Rose', 'lindarose24045@gmail.com', 200, '2025-05-02 20:06:38', '', 1),
(2, 'S223303032', 'Barry Jhay', 'barry@gmail.com', 200, '2025-05-02 21:35:45', '$2y$10$3nezgShFOcTShdvcc9sTw.czyACGPCxoYwsw6NJocXENZw0.k4eMC', 1),
(3, 'S223404040', 'Ajanlekoko Julius', 'jude@gmail.com', 100, '2025-05-03 22:55:39', '$2y$10$5i.K6UiugYnJsPJaNl7GMe0wJz810TU2.jKCUvVU/DQUvfEklxU5.', 9),
(4, 'S223202038', 'Badmus Sidney', 'sidney@gmail.com', 400, '2025-07-20 13:56:51', '$2y$10$bbiIvauWT.a8Ln0F/sAAOuBE5.U/QnFLapgfyBacdZ0yjxWH0Al7a', 10);

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `course_code` varchar(10) NOT NULL UNIQUE,
  `course_title` varchar(100) NOT NULL,
  `unit` int(11) NOT NULL,
  `department_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_courses_department` FOREIGN KEY (`department_id`) REFERENCES `departments`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`id`, `course_code`, `course_title`, `unit`, `department_id`) VALUES
(1, 'CSC101', 'Introduction to Computer Science', 3, 1),
(2, 'CSC102', 'Data Structures', 3, 1),
(3, 'CSC103', 'Database Systems', 3, 1),
(4, 'CSC104', 'Software Engineering', 3, 1),
(5, 'CSC105', 'Operating Systems', 3, 1),
(6, 'CSC106', 'Computer Networks', 3, 1),
(7, 'CSC107', 'Web Development', 3, 1),
(8, 'CSC108', 'Mobile App Development', 3, 1),
(9, 'CSC109', 'Artificial Intelligence', 3, 1),
(10, 'CSC110', 'Machine Learning', 3, 1),
(11, 'CSC111', 'Deep Learning', 3, 1),
(12, 'CSC112', 'Data Mining', 3, 1),
(13, 'CSC113', 'Cloud Computing', 3, 1),
(14, 'CSC114', 'Cyber Security', 3, 1),
(15, 'CSC115', 'Blockchain Technology', 3, 1),
(16, 'CSC116', 'Internet of Things', 3, 1),
(17, 'CSC117', 'Big Data Analytics', 3, 1),
(18, 'CSC118', 'Human-Computer Interaction', 3, 1),
(19, 'CSC119', 'Computer Graphics', 3, 1),
(20, 'CSC120', 'Game Development', 3, 1),
(21, 'CSC121', 'Software Testing', 3, 1),
(22, 'CSC122', 'DevOps Practices', 3, 1),
(23, 'CSC123', 'Agile Methodologies', 3, 1),
(24, 'CSC124', 'Project Management', 3, 1),
(25, 'CSC125', 'Business Intelligence', 3, 1),
(26, 'CSC126', 'IT Service Management', 3, 1),
(27, 'CSC127', 'Digital Marketing', 3, 1),
(28, 'CSC128', 'E-commerce Systems', 3, 1),
(29, 'CSC129', 'Enterprise Resource Planning', 3, 1),
(30, 'CSC130', 'Customer Relationship Management', 3, 1),
(31, 'CSC131', 'Supply Chain Management', 3, 1),
(32, 'CSC132', 'Knowledge Management', 3, 1),
(33, 'CSC133', 'Information Systems', 3, 1),
(34, 'CSC134', 'Decision Support Systems', 3, 1),
(35, 'CSC135', 'Expert Systems', 3, 1),
(36, 'CSC136', 'Natural Language Processing', 3, 1),
(37, 'CSC137', 'Robotics', 3, 1),
(38, 'CSC138', 'Computer Vision', 3, 1),
(39, 'CSC139', 'Fuzzy Logic', 3, 1),
(40, 'CSC140', 'Neural Networks', 3, 1);

-- --------------------------------------------------------

--
-- Table structure for table `results`
--

CREATE TABLE `results` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `student_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `score` int(11) NOT NULL,
  `grade` varchar(2) NOT NULL,
  `gp` decimal(3,2) NOT NULL,
  `level` varchar(10) NOT NULL,
  `semester` varchar(10) NOT NULL,
  `session` varchar(20) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_result` (`student_id`,`course_id`,`level`,`semester`),
  CONSTRAINT `results_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE,
  CONSTRAINT `results_ibfk_2` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `results`
--

INSERT INTO `results` (`id`, `student_id`, `course_id`, `score`, `grade`, `gp`, `level`, `semester`, `session`, `created_at`) VALUES
(1, 2, 6, 50, 'C', 3.00, '100', 'Second', '2022/2023', '2025-05-03 22:21:29'),
(2, 2, 49, 80, 'A', 5.00, '100', 'Second', '2022/2023', '2025-05-03 22:21:29'),
(3, 2, 50, 75, 'A', 5.00, '100', 'Second', '2022/2023', '2025-05-03 22:21:29'),
(7, 2, 1, 65, 'B', 4.00, '100', 'First', '2022/2023', '2025-05-03 22:48:59'),
(8, 2, 105, 52, 'C', 3.00, '100', 'First', '2022/2023', '2025-05-03 22:48:59'),
(9, 2, 106, 80, 'A', 5.00, '100', 'First', '2022/2023', '2025-05-03 22:48:59'),
(10, 2, 107, 76, 'A', 5.00, '100', 'First', '2022/2023', '2025-05-03 22:48:59'),
(11, 2, 108, 55, 'C', 3.00, '100', 'First', '2022/2023', '2025-05-03 22:48:59'),
(12, 2, 41, 92, 'A', 5.00, '100', 'First', '2022/2023', '2025-05-03 22:48:59'),
(13, 2, 42, 88, 'A', 5.00, '100', 'First', '2022/2023', '2025-05-03 22:48:59'),
(14, 2, 11, 50, 'C', 3.00, '200', 'First', '2023/2024', '2025-05-09 16:18:15'),
(15, 2, 57, 72, 'A', 5.00, '200', 'First', '2023/2024', '2025-05-09 16:18:15'),
(16, 2, 58, 35, 'F', 0.00, '200', 'First', '2023/2024', '2025-05-09 16:18:15'),
(17, 2, 63, 44, 'E', 1.00, '200', 'First', '2023/2024', '2025-05-09 16:18:15');

-- --------------------------------------------------------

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
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `course_code` (`course_code`);

--
-- Indexes for table `results`
--
ALTER TABLE `results`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_result` (`student_id`,`course_id`,`level`,`semester`),
  ADD KEY `course_id` (`course_id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `matric_no` (`matric_no`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=140;

--
-- AUTO_INCREMENT for table `results`
--
ALTER TABLE `results`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `departments`
--
ALTER TABLE `departments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `results`
--
ALTER TABLE `results`
  ADD CONSTRAINT `results_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `results_ibfk_2` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `students`
--
ALTER TABLE `students`
  ADD CONSTRAINT `fk_students_department` FOREIGN KEY (`department_id`) REFERENCES `departments`(`id`);

--
-- Constraints for table `courses`
--
ALTER TABLE `courses`
  ADD CONSTRAINT `fk_courses_department` FOREIGN KEY (`department_id`) REFERENCES `departments`(`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
