-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 28, 2024 at 05:21 AM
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
-- Database: `luminouslift`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_login`
--

CREATE TABLE `admin_login` (
  `id` int(3) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin_login`
--

INSERT INTO `admin_login` (`id`, `username`, `password`) VALUES
(1, 'jspm', '123');

-- --------------------------------------------------------

--
-- Table structure for table `booking`
--

CREATE TABLE `booking` (
  `id` int(3) NOT NULL,
  `cat` int(10) NOT NULL,
  `vehicle` int(10) NOT NULL,
  `driver` int(10) NOT NULL,
  `name` varchar(100) NOT NULL,
  `mail` varchar(100) NOT NULL,
  `mobile` bigint(20) NOT NULL,
  `npass` int(3) NOT NULL,
  `adds` varchar(100) NOT NULL,
  `bdate` date NOT NULL,
  `pdate` date NOT NULL,
  `ptime` time NOT NULL,
  `ppoint` varchar(100) NOT NULL,
  `ddate` date NOT NULL,
  `dplace` varchar(100) NOT NULL,
  `ndays` int(3) NOT NULL,
  `rate` int(11) NOT NULL,
  `total` int(11) NOT NULL,
  `status` varchar(10) NOT NULL,
  `extra_charge` int(11) NOT NULL,
  `reason` varchar(110) NOT NULL,
  `BID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `booking`
--

INSERT INTO `booking` (`id`, `cat`, `vehicle`, `driver`, `name`, `mail`, `mobile`, `npass`, `adds`, `bdate`, `pdate`, `ptime`, `ppoint`, `ddate`, `dplace`, `ndays`, `rate`, `total`, `status`, `extra_charge`, `reason`, `BID`) VALUES
(1, 1, 2, 7, 'Omkardd', 'om@gmail.com', 9156892131, 2, 'ganj golai   ', '2024-08-05', '2024-06-05', '15:45:00', 'shivaji chauk latur', '2024-02-07', 'latur', 6, 67, 402, 'ok', 500, 'extra one day', 1),
(2, 2, 6, 3, 'vedant', 'bbb@gmail.com', 9156892131, 69, 'latur', '2024-01-30', '2024-02-08', '15:48:00', 'golia', '2024-02-23', 'pune', 6, 23, 138, 'Drop', 0, '0', 1),
(3, 1, 4, 7, 'abhishek', 'js@gmail.com', 12452345234, 34, 'latur', '2024-01-31', '2024-02-22', '12:55:00', 'shivaji chauk latur', '2024-02-11', 'pune', 6, 12, 72, 'Drop', 5, 'chaha pilla', 1),
(4, 2, 7, 3, 'shailesh', 'sspA@mail.com', 9156892131, 5, '67', '2024-02-03', '2024-02-09', '15:52:00', 'svip', '2024-02-14', 'pune', 5, 7, 35, 'Pick', 0, '0', 1),
(5, 2, 3, 7, '', '', 0, 0, '', '0000-00-00', '0000-00-00', '00:00:00', 'ajsdhfsj', '0000-00-00', '', 0, 50, 100, 'Drop', 0, 'ff', 1),
(6, 5, 8, 8, 'Ajay Mane', 'ajay@gmail.com', 9148448485845, 20, 'Latur', '2024-02-13', '2024-02-14', '22:04:00', 'Ambahanuman road latur', '2024-02-16', 'Ausa road latur', 2, 30, 60, 'Drop', 0, '', 1),
(7, 5, 10, 9, 'Mohit patil', 'mohit@gmail.com', 9156892131, 3, 'latur', '2024-02-14', '2024-02-14', '11:54:00', 'Ghandhi chauk', '2024-02-15', 'Renapur ', 1, 30, 30, 'ok', 0, '', 1),
(8, 1, 11, 3, 'Ritesh Joshi', 'ritesh@gmail.com', 9345845845, 1, 'latur', '2024-02-13', '2024-02-14', '01:18:00', 'shivaji chauk', '2024-02-15', 'solapur', 1, 40, 40, 'Pick', 0, '', 1),
(9, 9, 12, 3, 'Mahesh Kumar ', 'mahesh@gmail.com', 9232347384, 10, 'latur', '2024-02-16', '2024-02-16', '01:23:00', 'renapur', '2024-02-17', 'Ausa road latur', 1, 30, 30, 'Pick', 0, '', 1),
(10, 4, 13, 3, 'Narendra deshmukh', 'narenda@gmail.com', 93438448434, 2, 'latur', '2024-02-14', '2024-02-15', '06:33:00', 'ambahanuman road latur', '2024-02-15', 'ambedkar chauk latur', 1, 30, 30, 'ok', 0, '', 1),
(11, 5, 8, 3, 'Akshay lahane', 'akshay@gmail.com', 922384348, 2, 'latur', '2024-02-13', '2024-02-14', '01:32:00', 'yashwant nagar latur', '2024-02-15', 'sharsha nagar latur', 1, 30, 30, 'ok', 0, '', 1),
(12, 1, 4, 0, '', '', 0, 0, '', '0000-00-00', '0000-00-00', '00:00:00', '', '0000-00-00', '', 100, 12, 1200, 'ok', 0, '', 1),
(13, 4, 9, 9, 'asdfasd', 'asdfasdf@mail.com', 23452345, 34, 'fsfd', '2024-02-09', '2024-02-02', '23:21:00', 'werfgesrg', '2024-02-28', 'werfwert', 45, 40, 1800, 'ok', 0, '', 1),
(14, 0, 0, 0, 'fhjg', 'fgfhg9@lk.com', 5657, 2, 'jgfuhfg', '2024-03-30', '2024-03-31', '11:50:00', 'fc', '2024-04-03', 'kjgf', 0, 0, 0, 'ok', 0, '', 0),
(15, 0, 0, 0, 'jhgcjhg', 'asdfd@sdf.cv', 234234, 34, 'assdfasdsf', '2024-03-29', '2024-03-26', '03:42:00', 'asdf', '2024-03-29', 'asdfads', 0, 0, 0, 'ok', 0, '', 0),
(16, 0, 0, 0, '', '', 0, 0, '', '0000-00-00', '0000-00-00', '00:00:00', '', '0000-00-00', '', 0, 0, 0, 'ok', 0, '', 0),
(17, 1, 4, 0, 'asdfasdf', 'wsesesessesse2323@sdkjf.ckh', 34, 2423, 'adfasef334rwdfw334r', '2024-03-08', '2024-03-22', '12:41:00', 'sdfsfdg', '2024-03-29', 'hgfjh', 0, 0, 0, 'ok', 0, '', 0);

-- --------------------------------------------------------

--
-- Table structure for table `b_reg`
--

CREATE TABLE `b_reg` (
  `id` int(11) NOT NULL,
  `ownername` varchar(20) NOT NULL,
  `branchname` varchar(30) NOT NULL,
  `o_address` varchar(30) NOT NULL,
  `b_address` varchar(30) NOT NULL,
  `o_mobile` int(20) NOT NULL,
  `b_mobile` int(20) NOT NULL,
  `o_email` varchar(60) NOT NULL,
  `b_email` varchar(50) NOT NULL,
  `o_date` date NOT NULL,
  `dob` date NOT NULL,
  `username` varchar(20) NOT NULL,
  `password` varchar(30) NOT NULL,
  `logo` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `b_reg`
--

INSERT INTO `b_reg` (`id`, `ownername`, `branchname`, `o_address`, `b_address`, `o_mobile`, `b_mobile`, `o_email`, `b_email`, `o_date`, `dob`, `username`, `password`, `logo`) VALUES
(1, 'abhishek bachchan   ', 'Cap Services', 'Latur', 'Shivaji chauk, Latur.', 987654321, 1234567890, 'cabserviceses@gmail.com', 'bigBa@email.com', '2024-02-02', '1980-01-31', 'abhi', '123', 'upload/1_branch.png'),
(2, 'Ranveer Kapoors', 'Alpha Travel Agencys', 'Rajiv gadhi chauk, Laturs', 'LIC colony, laturs', 214748000, 2147483000, 'alphas123@gmail.com', 'rans@gmail.com', '2020-06-22', '1980-03-30', 'alphas', '1234', 'upload/2_branch.png'),
(3, 'ajeeth doval', 'Easy Travel', 'nanded naka latur', 'Basweshavar chauk, Latur.', 1234567890, 1234234526, 'easytravel@gmail.com', 'ad@mail.com', '2024-02-02', '2000-04-23', 'Ajeeth', '123', 'upload/3_branch.png'),
(4, 'Vidyut Jammwal', 'vista travel agencies', 'ganj golai, latur', 'Ambejogai road, latur', 2147483647, 1234567899, 'vistaa@gmail.com', 'vj@gmail.com', '2323-05-04', '2005-04-04', 'vidyut', '1234', 'upload/4_branch.png');

-- --------------------------------------------------------

--
-- Table structure for table `newcat`
--

CREATE TABLE `newcat` (
  `cid` int(3) NOT NULL,
  `catName` varchar(40) NOT NULL,
  `BID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `newcat`
--

INSERT INTO `newcat` (`cid`, `catName`, `BID`) VALUES
(1, 'CAR', 1),
(2, 'Truck', 1),
(3, 'Bike', 2),
(4, 'Travels', 1),
(5, 'Bus', 1),
(6, 'Truck', 4),
(7, 'car', 4),
(8, 'travalse', 4),
(9, 'taxi', 1),
(11, 'sport bike', 1),
(12, 'auto', 1);

-- --------------------------------------------------------

--
-- Table structure for table `new_driver`
--

CREATE TABLE `new_driver` (
  `id` int(4) NOT NULL,
  `dname` varchar(100) NOT NULL,
  `num` int(10) NOT NULL,
  `email` varchar(100) NOT NULL,
  `anum` int(10) NOT NULL,
  `edu` varchar(100) NOT NULL,
  `gen` varchar(10) NOT NULL,
  `exp` varchar(100) NOT NULL,
  `dob` date NOT NULL,
  `photo` varchar(200) NOT NULL,
  `BID` int(11) NOT NULL,
  `uname` varchar(100) NOT NULL,
  `pass` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `new_driver`
--

INSERT INTO `new_driver` (`id`, `dname`, `num`, `email`, `anum`, `edu`, `gen`, `exp`, `dob`, `photo`, `BID`, `uname`, `pass`) VALUES
(3, 'aaee', 8, 'askjdh@gmail.com', 6, 'mba', 'Male', '', '0000-00-00', 'upload/1_driver.png', 1, 'a', 'a'),
(5, 'vedant', 1235678976, 'yftyd@gmail.com', 12345678, 'diploma in computer engg.', 'Female', '-1', '2024-02-08', 'upload/5_driver.png', 5, 'v', 'v'),
(8, 'Rohan', 2147483647, 'rohan@gmail.com', 2147483647, '12th ', 'Male', '3years', '1996-01-01', 'upload/8_driver.png', 1, 'roh12', 'pass12'),
(9, 'Aniket Joshi', 939493489, 'aniket@gmail.com', 2147483647, '10th', 'Male', '4years', '1994-01-13', 'upload/9_driver.png', 1, 'aniket12', '133'),
(10, 'Mohan deshmukh', 2147483647, 'mohan@gmail.com', 2147483647, 'bcom', 'Male', '4years', '1995-09-08', 'upload/10_driver.png', 1, 'mohan12', '123');

-- --------------------------------------------------------

--
-- Table structure for table `new_vehicle`
--

CREATE TABLE `new_vehicle` (
  `vid` int(3) NOT NULL,
  `CAT_ID` int(11) NOT NULL,
  `model` varchar(40) NOT NULL,
  `vehicle_no` varchar(40) NOT NULL,
  `vehicle_name` varchar(40) NOT NULL,
  `passenger_no` int(2) NOT NULL,
  `rate_per_km` int(3) NOT NULL,
  `facilities` varchar(100) NOT NULL,
  `photo` varchar(100) NOT NULL,
  `BID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `new_vehicle`
--

INSERT INTO `new_vehicle` (`vid`, `CAT_ID`, `model`, `vehicle_no`, `vehicle_name`, `passenger_no`, `rate_per_km`, `facilities`, `photo`, `BID`) VALUES
(4, 1, 'T55', 'MH 24 yz6788', 'ninja h2r', 1234, 12, 'asdf akdb aksdfaks dasksc alkddjalkdjf', 'upload/4_vehicle.png', 1),
(8, 5, 'mod234', 'MH 12 8743', 'express ', 20, 30, 'comfortable seat', 'upload/8_vehicle.png', 1),
(9, 4, 'MOd234', 'MH24 9845', 'taxi express', 20, 40, 'free service', 'upload/9_vehicle.png', 1),
(10, 5, 'mod34', 'MH23 8475', 'taxicab express', 30, 30, 'fast service', 'upload/10_vehicle.png', 1),
(11, 1, 'mod23', 'MH23 8444', 'CITY10', 5, 40, 'air conditionar', 'upload/11_vehicle.png', 1),
(12, 9, 'mod434', 'MH23 84444', 'city100', 3, 30, 'fast service', 'upload/12_vehicle.png', 1),
(13, 4, 'Mod455', 'MH33 3334', 'namo travel', 20, 30, 'customer service', 'upload/13_vehicle.png', 1),
(15, 0, 'hgfjhfkjhgkjhgkjoooooooooo', '76', 'jhgkljhgljhgoooooooooooooo', 60, 780, 'rrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrr', 'upload/16_vehicle.png', 1);

-- --------------------------------------------------------

--
-- Table structure for table `registration`
--

CREATE TABLE `registration` (
  `id` int(3) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ureg`
--

CREATE TABLE `ureg` (
  `uid` int(3) NOT NULL,
  `name` varchar(100) NOT NULL,
  `mobile` int(10) NOT NULL,
  `email` varchar(100) NOT NULL,
  `uname` varchar(100) NOT NULL,
  `pass` varchar(300) NOT NULL,
  `cpass` varchar(300) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ureg`
--

INSERT INTO `ureg` (`uid`, `name`, `mobile`, `email`, `uname`, `pass`, `cpass`) VALUES
(1, 'asdfasdfa', 1234, 'mail@mail.com', 'aasdf', '123', '123'),
(2, '', 0, '', '', '', ''),
(3, 'jghdjb', 54545, 'hgjghj@ghfh.jhg', 'hdfhgf', '456', '456');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_login`
--
ALTER TABLE `admin_login`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `booking`
--
ALTER TABLE `booking`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `b_reg`
--
ALTER TABLE `b_reg`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `newcat`
--
ALTER TABLE `newcat`
  ADD PRIMARY KEY (`cid`);

--
-- Indexes for table `new_driver`
--
ALTER TABLE `new_driver`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `new_vehicle`
--
ALTER TABLE `new_vehicle`
  ADD PRIMARY KEY (`vid`);

--
-- Indexes for table `registration`
--
ALTER TABLE `registration`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ureg`
--
ALTER TABLE `ureg`
  ADD PRIMARY KEY (`uid`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_login`
--
ALTER TABLE `admin_login`
  MODIFY `id` int(3) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `booking`
--
ALTER TABLE `booking`
  MODIFY `id` int(3) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `b_reg`
--
ALTER TABLE `b_reg`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `newcat`
--
ALTER TABLE `newcat`
  MODIFY `cid` int(3) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `new_driver`
--
ALTER TABLE `new_driver`
  MODIFY `id` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `new_vehicle`
--
ALTER TABLE `new_vehicle`
  MODIFY `vid` int(3) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `registration`
--
ALTER TABLE `registration`
  MODIFY `id` int(3) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ureg`
--
ALTER TABLE `ureg`
  MODIFY `uid` int(3) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
