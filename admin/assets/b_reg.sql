-- phpMyAdmin SQL Dump
-- version 4.6.5.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 31, 2024 at 04:29 AM
-- Server version: 10.1.21-MariaDB
-- PHP Version: 5.6.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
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
  `password` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `b_reg`
--

INSERT INTO `b_reg` (`id`, `ownername`, `branchname`, `o_address`, `b_address`, `o_mobile`, `b_mobile`, `o_email`, `b_email`, `o_date`, `dob`, `username`, `password`) VALUES
(1, '0', '0', '0', '0', 2147483647, 2147483647, 'amilpureabhishek012@gmail.com ', 'narendra@gmail.com', '2024-01-05', '2024-01-17', 'Amilpure Abhishek Ma', '4787487487487784748'),
(2, '0', '0', '0', '0', 2147483647, 2147483647, '0', 'narendra@gmail.com', '2024-01-05', '2024-01-17', 'Amilpure Abhishek Ma', '4787487487487784748'),
(3, '0', '0', '0', '0', 2147483647, 2147483647, '0', 'narendra@gmail.com', '0000-00-00', '0000-00-00', 'Amilpure Abhishek Ma', '4787487487487784748'),
(4, 'Abhishek', 'car', '', 'latur', 2147483647, 2147483647, 'amilpureabhishek012@gmail.com', 'narendra@gmail.com', '0000-00-00', '0000-00-00', 'Amilpure Abhishek Ma', '4787487487487784748'),
(5, 'Abhishek', 'car', 'latur', 'latur', 2147483647, 2147483647, 'amilpureabhishek012@gmail.com', 'narendra@gmail.com', '0000-00-00', '2024-02-10', 'Amilpure Abhishek Ma', '4787487487487784748'),
(6, 'Abhishek', 'car', 'latur', 'nagpur', 2147483647, 2147483647, 'abhishek@gamil.com', 'narendra@gmail.com', '0000-00-00', '2024-02-10', 'amilpureabhishek@gma', '288272'),
(7, 'Abhishek', 'car', '', 'nagpur', 2147483647, 2147483647, 'abhishek@gamil.com', 'narendra@gmail.com', '0000-00-00', '0000-00-00', 'amilpureabhishek@gma', '288272');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `b_reg`
--
ALTER TABLE `b_reg`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `b_reg`
--
ALTER TABLE `b_reg`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
