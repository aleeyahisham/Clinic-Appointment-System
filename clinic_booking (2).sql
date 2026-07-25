-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 21, 2024 at 04:49 AM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 8.0.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `clinic_booking`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `adminID` varchar(255) NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `gender` varchar(30) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`adminID`, `full_name`, `email`, `phone`, `gender`, `password`) VALUES
('101010001', 'MUHAMMAD IRSHAD BIN ABU', 'irsyad99@gmail.com', '0125428429', 'male', 'irsyadkiki'),
('770250870014', 'MUHAMMAD IZUDDIN BIN ZAHIR', 'zuddin48@gmail.com', '0152469875', 'Male', 'izzlahhh77'),
('887788059988', 'IZZAT BIN ISMAIL', 'izza@gmail.com', '0112015469', 'male', 'hihi'),
('980210457859', 'MUHAMMAD ALI BIN HUSSIN', 'ali@gmail.com', '0115638524', 'male', 'al');

-- --------------------------------------------------------

--
-- Table structure for table `appointment`
--

CREATE TABLE `appointment` (
  `appID` int(20) NOT NULL,
  `patientID` varchar(255) NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `gender` varchar(255) NOT NULL,
  `department` varchar(255) NOT NULL,
  `doctor` varchar(255) NOT NULL,
  `time` varchar(255) NOT NULL,
  `symptoms` varchar(255) NOT NULL,
  `appointment_date` varchar(50) NOT NULL,
  `date_booked` varchar(50) NOT NULL,
  `status` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointment`
--

INSERT INTO `appointment` (`appID`, `patientID`, `full_name`, `email`, `phone`, `gender`, `department`, `doctor`, `time`, `symptoms`, `appointment_date`, `date_booked`, `status`) VALUES
(1, '1508065678', 'SITI NURFARZANA BINTI ROSLEE', 'farrosee@gmail.com', '0198764587', 'Female', 'Family Medicine', 'DR. NURAIDA BINTI BAHARUDDIN', '12.01', 'Flu', '2024-7-20', '2024-07-19', 'approved'),
(2009160922, '2147483647', 'MUHAMMAD HAKIMI BIN ISMADI', 'hakim@gmail.com', '0121589627', 'male', 'rehab', 'DR. IZWAN ZUHRIN BIN ABDUL MALEK', '09:51', 'pysiotherapy', '2024-07-22', '2024-07-21 09:51:33', 'approved');

-- --------------------------------------------------------

--
-- Table structure for table `doctors`
--

CREATE TABLE `doctors` (
  `doctorID` varchar(255) NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `gender` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `position` varchar(40) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `doctors`
--

INSERT INTO `doctors` (`doctorID`, `full_name`, `email`, `phone`, `gender`, `password`, `position`) VALUES
('691605070258', 'DR. NURAIDA BINTI BAHARUDDIN', 'aidabb@gmail.com', '0148572695', 'Female', 'aidaaaa@', 'Family Medicine Specialist'),
('752015208415', 'DR. IMMA ISNIZA BINTI ISMAIL', 'immaniza@gmail.com', '0142578960', 'Female', 'immaniza7890', 'Pediatric'),
('768520107524', 'DR. KHADIJAH MOHD NOR', 'drkhadijah@gmail.com', '0125846974', 'Female', 'khadijah', 'Gynecologist'),
('890212054219', 'DR. RAJA ABDUL WAFY RAJA MUHAMMAD ROOSHDI', 'wafiy@gmail.com', '0162548925', 'Male', 'wafiy@', 'Internal Specialist'),
('910251072255', 'DR. IZWAN ZUHRIN BIN ABDUL MALEK', 'izwanz@gamil.com', '0142587859', 'Male', 'haha', 'Rehab Specialist'),
('951202074455', 'DR. ATIQAH FARAH BINTI ZAKARIA', 'atiqahf@gmail.com', '0112546298', 'Female', 'atiqah@', 'Otolaryngologist');

-- --------------------------------------------------------

--
-- Table structure for table `patient`
--

CREATE TABLE `patient` (
  `patientID` int(255) NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `gender` varchar(20) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(25) NOT NULL,
  `email` varchar(40) NOT NULL,
  `emergency_contact` varchar(40) NOT NULL,
  `age` varchar(15) NOT NULL,
  `dob` date NOT NULL,
  `religion` varchar(40) NOT NULL,
  `maritial_status` varchar(40) NOT NULL,
  `bloodGroup` varchar(25) NOT NULL,
  `date_reg` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `patient`
--

INSERT INTO `patient` (`patientID`, `full_name`, `gender`, `password`, `phone`, `email`, `emergency_contact`, `age`, `dob`, `religion`, `maritial_status`, `bloodGroup`, `date_reg`) VALUES
(1508065678, 'SITI NURFARZANA BINTI ROSLEE', 'Female', 'farrr44', '0198764587', 'farrosee@gmail.com', '0125487934', '20', '2014-09-20', 'Islam', 'Single', 'B+', '2024-05-01'),
(2147483647, 'NUR ANIS BINTI MUHD', 'female', 'hihi', '0121589627', 'anis@gmail.com', '0142584267', '21', '2009-02-18', 'Islam', 'single', 'B-', '2024-07-21');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`adminID`);

--
-- Indexes for table `appointment`
--
ALTER TABLE `appointment`
  ADD PRIMARY KEY (`appID`);

--
-- Indexes for table `doctors`
--
ALTER TABLE `doctors`
  ADD PRIMARY KEY (`doctorID`);

--
-- Indexes for table `patient`
--
ALTER TABLE `patient`
  ADD PRIMARY KEY (`patientID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointment`
--
ALTER TABLE `appointment`
  MODIFY `appID` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2009160923;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
