-- SQL Dump for TC Generation System
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

--
-- Table structure for table `register`
--
DROP TABLE IF EXISTS `register`;
CREATE TABLE IF NOT EXISTS `register` (
  `id` int(11) PRIMARY KEY AUTO_INCREMENT,
  `user` varchar(255) UNIQUE NOT NULL,
  `pwd` varchar(255) NOT NULL,
  `role` varchar(50) NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `register`
--
-- Seed default admin user: username 'admin', password 'admin' (hashed via bcrypt)
INSERT INTO `register` (`id`, `user`, `pwd`, `role`) VALUES
(1, 'admin', '$2y$10$s0AqR6rRx9pklFcbzNzK9ORX74WfYKIPEyFrbgAiteDN/HXIfvZgq', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `college_config`
--
DROP TABLE IF EXISTS `college_config`;
CREATE TABLE IF NOT EXISTS `college_config` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `college_name` VARCHAR(255) NOT NULL,
  `college_type` VARCHAR(100) DEFAULT '',
  `trust_info` VARCHAR(255) DEFAULT '',
  `address` VARCHAR(255) DEFAULT '',
  `phone` VARCHAR(100) DEFAULT '',
  `logo_path` VARCHAR(255) DEFAULT 'college_logo_placeholder.png'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `college_config`
--
INSERT INTO `college_config` (`id`, `college_name`, `college_type`, `trust_info`, `address`, `phone`, `logo_path`) VALUES
(1, 'Exemplar College of Engineering & Technology', '(Deemed University)', '(Governed by Exemplar Educational Trust)', 'Exemplar Nagar, Technology Road, Tech City - 600001.', 'Ph: 0123-456789, 9876543210', 'college_logo_placeholder.png');

-- --------------------------------------------------------

--
-- Table structure for table `student`
--
DROP TABLE IF EXISTS `student`;
CREATE TABLE IF NOT EXISTS `student` (
  `sno` BIGINT AUTO_INCREMENT UNIQUE KEY,
  `student_roll_no` varchar(30) NOT NULL,
  `student_name` varchar(50) NOT NULL,
  `parent_name` varchar(50) NOT NULL,
  `nationality` varchar(50) NOT NULL,
  `religion` varchar(50) NOT NULL,
  `community` varchar(60) NOT NULL,
  `date_of_birth` varchar(30) NOT NULL,
  `date_of_join` varchar(30) NOT NULL,
  `class_course` varchar(70) NOT NULL,
  `sem_studied` varchar(70) NOT NULL,
  `qualified` varchar(70) NOT NULL,
  `paid_dues` varchar(70) NOT NULL,
  `course_complete` varchar(70) NOT NULL,
  `stud_left_date` varchar(70) NOT NULL,
  `leave_reason` varchar(90) NOT NULL,
  `conduct_char` varchar(70) NOT NULL,
  PRIMARY KEY (`student_roll_no`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

COMMIT;
