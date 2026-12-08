-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 17, 2026 at 09:26 AM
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
-- Database: `registration`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `PASSWORD` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `email`, `PASSWORD`) VALUES
(1, 'admin@gmail.com', 'papal1234');

-- --------------------------------------------------------

--
-- Table structure for table `donate`
--

CREATE TABLE `donate` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `bank` varchar(20) DEFAULT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  `trxid` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `donate`
--

INSERT INTO `donate` (`id`, `name`, `phone`, `email`, `bank`, `amount`, `trxid`, `created_at`) VALUES
(1, 'Papal Chandro', '01723085830', 'papal897211@gmail.com', 'Bkash', 20000.00, 'hdgadh400', '2026-01-16 11:21:50'),
(2, 'simul ghos', '01745784125', 'simul@gmail.com', 'Nagad', 50000.00, '4518TYS', '2026-01-16 11:23:15');

-- --------------------------------------------------------

--
-- Table structure for table `farmer_project`
--

CREATE TABLE `farmer_project` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `age` int(11) NOT NULL,
  `profession` varchar(100) NOT NULL,
  `address` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `project_title` varchar(200) NOT NULL,
  `pdf_file` varchar(255) NOT NULL,
  `submission_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `farmer_project`
--

INSERT INTO `farmer_project` (`id`, `name`, `age`, `profession`, `address`, `phone`, `project_title`, `pdf_file`, `submission_date`) VALUES
(1, 'simul', 25, 'student', 'janpur,mominpur,rangpur', '0172569841', 'amader krisok', '1767378649_Amder_Krisok_Project.pdf', '2026-01-02 18:30:49');

-- --------------------------------------------------------

--
-- Table structure for table `fertilizer`
--

CREATE TABLE `fertilizer` (
  `id` int(11) NOT NULL,
  `farmer_name` varchar(100) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `nid` varchar(50) DEFAULT NULL,
  `bank` varchar(50) DEFAULT NULL,
  `transaction_id` varchar(50) DEFAULT NULL,
  `product_name` varchar(50) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `order_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `fertilizer`
--

INSERT INTO `fertilizer` (`id`, `farmer_name`, `address`, `nid`, `bank`, `transaction_id`, `product_name`, `quantity`, `order_date`) VALUES
(1, 'papal', 'janpur', '213434535', 'bKash', 'sdfff43', 'Urea', 1000, '2026-01-02 16:59:33'),
(2, 'papal', 'janpur', '213434535', 'bKash', 'sdfff43', 'TSP', 200, '2026-01-02 16:59:33'),
(3, 'papal', 'janpur', '213434535', 'bKash', 'sdfff43', 'Mancozeb', 100, '2026-01-02 16:59:33'),
(4, 'Aditto kumar sen', 'fsfsfd', '1025698154', 'Nagad', 'ssgre4', 'Urea', 500, '2026-01-02 17:03:47'),
(5, 'Aditto kumar sen', 'fsfsfd', '1025698154', 'Nagad', 'ssgre4', 'Urea', 500, '2026-01-02 17:04:21'),
(6, 'Aditto kumar sen', 'fsfsfd', '1025698154', 'Nagad', 'ssgre4', 'Urea', 500, '2026-01-02 17:04:27'),
(7, 'Aditto kumar ', 'fsfsfd', '1025698154', 'Nagad', 'ssgre4', 'Urea', 500, '2026-01-02 17:05:57'),
(8, 'Aditto kumar ', 'fsfsfd', '1025698154', 'Nagad', 'ssgre4', 'TSP', 200, '2026-01-02 17:05:57'),
(9, 'Aditto kumar sen', 'adkjhf', '12154894', 'Nagad', 'sfsfg54', 'MOP', 2000, '2026-01-02 17:52:31'),
(10, 'Aditto kumar sen', 'adkjhf', '12154894', 'Nagad', 'sfsfg54', 'Imidacloprid', 100, '2026-01-02 17:52:31'),
(11, 'sobuj', 'sfaaff', '4598745', 'Nagad', 'erwr45', 'MOP', 100, '2026-01-03 09:05:22'),
(12, 'sobuj', 'sfaaff', '4598745', 'Nagad', 'erwr45', 'Imidacloprid', 50, '2026-01-03 09:05:22'),
(13, 'fgf', 'dfg', 'dfgfd', 'bKash', 'gd', 'Urea', 50, '2026-01-03 13:48:59'),
(14, 'fgf', 'dfg', 'dfgfd', 'bKash', 'gd', 'Urea', 50, '2026-01-03 13:56:44'),
(15, 'sd', 'sdd', 'sd', 'bKash', 'ddsdsd', 'Urea', 100, '2026-01-03 13:57:12'),
(16, 'sdsd', 'sdd', 'sd', 'bKash', 'ddsdsd', 'Urea', 100, '2026-01-03 14:00:14'),
(17, 'chandro', 'janpur', '124578', 'bKash', 'sfd24', 'TSP', 200, '2026-01-03 14:01:37');

-- --------------------------------------------------------

--
-- Table structure for table `loans`
--

CREATE TABLE `loans` (
  `id` int(11) NOT NULL,
  `farmer_name` varchar(100) DEFAULT NULL,
  `contact` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `nid` varchar(30) DEFAULT NULL,
  `loan_amount` decimal(10,2) DEFAULT NULL,
  `bank_account` varchar(50) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `signature` varchar(255) DEFAULT NULL,
  `farm_details` text DEFAULT NULL,
  `loan_reason` text DEFAULT NULL,
  `loan_period` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `loans`
--

INSERT INTO `loans` (`id`, `farmer_name`, `contact`, `address`, `nid`, `loan_amount`, `bank_account`, `photo`, `signature`, `farm_details`, `loan_reason`, `loan_period`, `created_at`) VALUES
(1, 'Papal Chandro', '01723085830', 'Janpur,Mominpur,Rangpur,Sadar Rangpur', '4598745', 99999999.99, '7071256486', '1767345830_photo.jpg', '1767345830_sign.jpg', 'dss', 'dsssdds dssds', '2 Years', '2026-01-02 09:23:50'),
(2, 'Papal Chandro', '01723085830', 'Janpur,Mominpur,Rangpur,Sadar Rangpur', '16548474', 4.00, '7071256486', '1767345897_photo.jpg', '1767345897_sign.jpg', 'sffsff', 'sfsf sffsf fs', '2 Years', '2026-01-02 09:24:57');

-- --------------------------------------------------------

--
-- Table structure for table `our_partner`
--

CREATE TABLE `our_partner` (
  `id` int(11) NOT NULL,
  `company_name` varchar(100) DEFAULT NULL,
  `farmer_name` varchar(100) DEFAULT NULL,
  `mobile` varchar(20) DEFAULT NULL,
  `location` varchar(100) DEFAULT NULL,
  `requirements` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `our_partner`
--

INSERT INTO `our_partner` (`id`, `company_name`, `farmer_name`, `mobile`, `location`, `requirements`, `created_at`) VALUES
(1, 'GreenField Agri Ltd.', 'sobuj', '01745681541', 'rangpur', 'powertrilar', '2026-01-02 11:30:18');

-- --------------------------------------------------------

--
-- Table structure for table `sell`
--

CREATE TABLE `sell` (
  `id` int(11) NOT NULL,
  `farmer_name` varchar(100) DEFAULT NULL,
  `crop_name` varchar(100) DEFAULT NULL,
  `quantity` varchar(50) DEFAULT NULL,
  `pickup_date` date DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` varchar(200) DEFAULT NULL,
  `status` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sell`
--

INSERT INTO `sell` (`id`, `farmer_name`, `crop_name`, `quantity`, `pickup_date`, `phone`, `address`, `status`, `created_at`) VALUES
(1, 'sobuj', 'paddy', '1000 kg', '2026-01-23', '01659847564', 'janpur,rangpur', 'Pending', '2026-01-16 20:45:42'),
(2, 'sobuj', 'paddy', '1000 kg', '2026-01-23', '01727038025', 'sddfsdff', 'Pending', '2026-01-16 20:49:48');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `fullname` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `PASSWORD` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `gender` varchar(10) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `nationality` varchar(50) DEFAULT NULL,
  `nid` varchar(30) DEFAULT NULL,
  `division` varchar(50) DEFAULT NULL,
  `district` varchar(50) DEFAULT NULL,
  `postoffice` varchar(50) DEFAULT NULL,
  `village` varchar(50) DEFAULT NULL,
  `family` int(11) DEFAULT NULL,
  `cropland` varchar(20) DEFAULT NULL,
  `country` varchar(30) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `fullname`, `email`, `PASSWORD`, `phone`, `gender`, `dob`, `nationality`, `nid`, `division`, `district`, `postoffice`, `village`, `family`, `cropland`, `country`, `photo`) VALUES
(5, 'simul ghos', 'simul@gmail.com', '4455', '0123569478', 'Male', '2025-12-09', 'Bangladeshi', '12154894', 'Khulna', 'Khulna', 'jahsja', 'dsffa', 4, '5', 'Bangladesh', NULL),
(6, 'papal chandro', 'papal897211@gmail.com', '1122', '01723085830', 'Male', '2025-12-02', 'Bangladeshi', '6925892397', 'Dhaka', 'Dhaka', 'aaddd', 'Fazilpur', 2, '6', 'Bangladesh', 'uploads/1768042736papal300.jpg'),
(7, 'papal chandro sarkar', 'papal@gmail.com', '2222', '26564654', 'Male', '2025-12-10', 'Bangladeshi', '16548474', 'Rajshahi', 'Rajshahi', 'gazipur', 'fdfdfd', 5, '2', 'Bangladesh', NULL),
(8, 'asds', 'sasd@gmail.com', '1111', '01723085830', 'Male', '2025-12-17', 'Bangladeshi', '12154894', 'Chattogram', 'Comilla', 'gazipur', 'betgari', 1, '4', 'Bangladesh', NULL),
(9, 'papal', 'papal902780@gmail.com', '123456', '01256465445', 'Male', '2025-12-09', 'Bangladeshi', '1025698154', 'Rajshahi', 'Rajshahi', 'gazipur', 'pathonpara', 4, '5', 'Bangladesh', NULL),
(10, 'dg', 'gd@gmail.com', '54', '465', 'Male', '2025-12-02', 'Bangladeshi', '12154894', 'Dhaka', 'Dhaka', 'jahsja', 'Araji Dalua', 2, '6', 'Bangladesh', NULL),
(11, 'dg', 'gd@gmail.com', '54', '465', 'Male', '2025-12-02', 'Bangladeshi', '12154894', 'Dhaka', 'Dhaka', 'jahsja', 'Araji Dalua', 2, '6', 'Bangladesh', NULL),
(12, 'aaa', 'aaa@gmail.com', '11110000', '02154', 'Male', '2025-12-02', 'Bangladeshi', '16548474', 'Chattogram', 'Dhaka', 'sdsdsd', 'pathonpara', 3, '5', 'Bangladesh', NULL),
(13, 'sohel', 'sohel@gmail.com', '12345', '01245781245', 'Male', '2026-01-20', 'Bangladeshi', '6541325', 'Dhaka', 'Dhaka', 'gazipur', 'betgari', 2, '3', 'Bangladesh', ''),
(14, 'babs', 'babu@gmail.com', '1010', '01245781245', 'Male', '2026-01-20', 'Bangladeshi', '6541325', 'Dhaka', 'Dhaka', 'gazipur', 'betgari', 2, '3', 'Bangladesh', NULL),
(15, 'sohag sarkar', 'sohag@gmail.com', '111000', '0124578951', 'Male', '2001-10-16', 'Bangladeshi', '4598316547', 'Dhaka', 'Dhaka', 'daidarpur', '', 0, '', '', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `donate`
--
ALTER TABLE `donate`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `farmer_project`
--
ALTER TABLE `farmer_project`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `fertilizer`
--
ALTER TABLE `fertilizer`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `loans`
--
ALTER TABLE `loans`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `our_partner`
--
ALTER TABLE `our_partner`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sell`
--
ALTER TABLE `sell`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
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
-- AUTO_INCREMENT for table `donate`
--
ALTER TABLE `donate`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `farmer_project`
--
ALTER TABLE `farmer_project`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `fertilizer`
--
ALTER TABLE `fertilizer`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `loans`
--
ALTER TABLE `loans`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `our_partner`
--
ALTER TABLE `our_partner`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `sell`
--
ALTER TABLE `sell`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
