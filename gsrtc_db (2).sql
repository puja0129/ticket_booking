-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 11, 2024 at 10:36 AM
-- Server version: 10.4.24-MariaDB
-- PHP Version: 7.4.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `gsrtc_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_master`
--

CREATE TABLE `admin_master` (
  `admin_id` int(10) NOT NULL,
  `admin_name` varchar(50) NOT NULL,
  `admin_email` varchar(50) NOT NULL,
  `admin_password` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `admin_master`
--

INSERT INTO `admin_master` (`admin_id`, `admin_name`, `admin_email`, `admin_password`) VALUES
(1, 'admin', 'admin123@gmail.com', '123');

-- --------------------------------------------------------

--
-- Table structure for table `booking_master`
--

CREATE TABLE `booking_master` (
  `booking_id` int(25) NOT NULL,
  `user_id` int(25) NOT NULL,
  `tt_id` varchar(25) NOT NULL,
  `adult` varchar(25) NOT NULL,
  `child` varchar(25) NOT NULL,
  `single_lady` varchar(25) NOT NULL,
  `booking_day` varchar(25) NOT NULL,
  `booking_date` varchar(25) NOT NULL,
  `total_fair` varchar(25) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `booking_master`
--

INSERT INTO `booking_master` (`booking_id`, `user_id`, `tt_id`, `adult`, `child`, `single_lady`, `booking_day`, `booking_date`, `total_fair`) VALUES
(8, 1, '4', '1', '0', '1', '2024-09-19', '2024-09-26', '250'),
(9, 2, '6', '3', '1', '0', '2024-09-19', '2024-09-22', '290'),
(10, 3, '8', '4', '2', '1', '2024-09-19', '2024-09-25', '500'),
(12, 4, '2', '0', '2', '1', '2024-09-30', '2024-10-25', '400'),
(13, 5, '44', '1', '1', '0', '2024-09-30', '2024-10-01', '300'),
(14, 8, '22', '3', '0', '0', '2024-10-17', '2024-10-09', '500');

-- --------------------------------------------------------

--
-- Table structure for table `bus_type_master`
--

CREATE TABLE `bus_type_master` (
  `bt_id` int(25) NOT NULL,
  `bt_name` varchar(25) NOT NULL,
  `bt_description` varchar(300) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `bus_type_master`
--

INSERT INTO `bus_type_master` (`bt_id`, `bt_name`, `bt_description`) VALUES
(1, 'Local', 'this is local bus.'),
(2, 'Express', 'express bus design for your comfort and convenience'),
(3, 'Volvo ', 'Luxurious seating , climate control, free wi-fi , '),
(4, 'Sleeper Coach', 'comfartable Breaths,Air conditioning,free wifi, ch'),
(5, 'Gurjar Nagari', 'comfartable Breaths,Air conditioning,free wifi, ch'),
(9, 'Luxury', 'wifi,blanket,charging point,ac');

-- --------------------------------------------------------

--
-- Table structure for table `depo_manager`
--

CREATE TABLE `depo_manager` (
  `dm_id` int(11) NOT NULL,
  `dm_name` varchar(25) NOT NULL,
  `dm_address` varchar(150) NOT NULL,
  `dm_city` varchar(25) NOT NULL,
  `dm_pincode` varchar(15) NOT NULL,
  `dm_deponame` varchar(25) NOT NULL,
  `dm_contactno` varchar(20) NOT NULL,
  `dm_email` varchar(50) NOT NULL,
  `dm_password` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `depo_manager`
--

INSERT INTO `depo_manager` (`dm_id`, `dm_name`, `dm_address`, `dm_city`, `dm_pincode`, `dm_deponame`, `dm_contactno`, `dm_email`, `dm_password`) VALUES
(1, 'shruti', 'surendranagar', 'joravaer nagar\r\n', '345678', 'surendranagar', '45678938483', 'shruti@gmail.com', '234567'),
(2, 'ram', 'ayodhya', 'up', '456789', 'dhrangadhra', '6789543214', 'ram2212@gmail.com', 'ram2212');

-- --------------------------------------------------------

--
-- Table structure for table `feedback_master`
--

CREATE TABLE `feedback_master` (
  `feedback_id` int(15) NOT NULL,
  `feedback_message` varchar(150) NOT NULL,
  `feedback_date` varchar(50) NOT NULL,
  `user_id` int(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `feedback_master`
--

INSERT INTO `feedback_master` (`feedback_id`, `feedback_message`, `feedback_date`, `user_id`) VALUES
(1, 'this site very useful for this information thank you provide this type of facility', '2024-08-03', 6),
(2, 'nice website', '2024-09-04', 1),
(3, 'better service provide', '2024-09-04', 7),
(4, 'easy to use', '2024-09-04', 8),
(5, 'your website service is very useful', '2024-09-04', 5),
(6, 'your website is user-friendly', '2024-09-18', 6),
(14, 'this site is very use ful', '07/10/2024', 2);

-- --------------------------------------------------------

--
-- Table structure for table `route_master`
--

CREATE TABLE `route_master` (
  `route_id` int(25) NOT NULL,
  `route_name` varchar(50) NOT NULL,
  `route_from_place` varchar(50) NOT NULL,
  `route_to_place` varchar(50) NOT NULL,
  `route_description` varchar(300) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `route_master`
--

INSERT INTO `route_master` (`route_id`, `route_name`, `route_from_place`, `route_to_place`, `route_description`) VALUES
(1, 'Surendranagar-Dhrangadhra', 'Surendranagar', 'Dhrangadhra', 'Surendranagar-dudhrej-latuda-katuda-sitapur-khambhada-navalgh-Dhrangadhra'),
(2, 'Dhrangadhra-Ahmedabad', 'Dhrangadhra', 'Ahmedabad', 'Dhrangadhra-haripar-malvan-viramgam-sanad-Ahmedabad'),
(3, 'Dhrangadhra-Surendranagar', 'Dhrangadhra', 'Surendranagar', 'Dhrangadhra-navalgadh-khambhada-sitapur-latuda-dudhrej-Surendranagar'),
(4, 'Dhrangadhra-Rajkot', 'Dhrangadhra', 'Rajkot', 'Dhrangadhra-sitapur-surendranagar-muli-sayla-chotila-kuvadava-Rajkot'),
(5, 'Rajkot-Dhrangadhra', 'Rajkot', 'Dhrangadhra', 'Rajkot-kuvadva-chotila-sayla-muli-surendranagar-sitapur-Dhrangadhra'),
(6, 'Ahmedabad-Dhrangadhra', 'Ahmedabad', 'Dhrangadhra', 'Ahmedabad-sanand-viramgam-malvan-haripar-Dhrangadhra'),
(7, 'Limbdi-Surendranagar', 'Limbdi', 'Surendranagar', 'Limbdi-ankevaliya-samla-nanakerala-wadhwan-Surendranagar'),
(8, 'Surendranagar-Limbdi', 'Surendranagar', 'Limbdi', 'Surendranagar-wadhwan-nanakerala-samla-ankevaliva-Limbdi'),
(9, 'Limbdi-Dhrangadhra', 'Limbdi', 'Dhrangadhra', 'Limbdi-nanakerala-wadhwan-surendranagar-sitapur-Dhrangadhra'),
(10, 'Dhrangadhra-Limbdi', 'Dhrangadhra', 'Limbdi', 'Dhrangadhra-sitapur-surendranagar-wadhwan-nanakerala-Limbdi'),
(11, 'Dhrangadhra-Sayla', 'Dhrangadhra', 'Sayla', 'Dhrangadhra-sitapur-snagar-shekhpar-muli-Sayla'),
(12, 'Sayla-Dhrangadhra', 'Sayla', 'Dhrangadhra', 'Sayla-muli-shekhpar-snagar-sitapur-Dhrangadhra'),
(13, 'Surendranagar-Ahmedabad', 'Surendranagar', 'Ahmedabad', 'Surendranagar-limbdi-bagodara-bavla-changodar-Ahmedabad'),
(14, 'Ahemdabad-Surendranagar', 'Ahmedabad', 'Surendranagar', 'Ahmedabad-changodar-bavla-bagodara-limbdi-Surendranagar'),
(15, 'Halvad-Dhrangadhra', 'Halvad', 'Dhrangadhra', 'Halvad-sukhpar-chuli-soladi-Dhrangadhra'),
(16, 'Dhrangadhra-Halvad', 'Dhrangadhra', 'Halvad', 'Dhrangadhra-soladi-chuli-sukhpar-Halvad'),
(17, 'Surendranagar-Halvad', 'Surendranagar', 'Halvad', 'Surendranagar-sitapur-dhrangadhra-chuli-sukhpar-Halvad'),
(18, 'Halvad-Surendranagar', 'Halvad', 'Surendranagar', 'Halvad-sukhpar-chuli-dhrangadhra-sitapur-Surendranagar'),
(19, 'Surendranagar-Mehsana', 'Surendranagar', 'Mehsana', 'Surendranagar-lakhtar-sachana-kadi-nandasan-palavasana-Mehsana'),
(20, 'Mehsana-Surendranagar', 'Mehsana', 'Surendranagar', 'Mehsana-palavasna-nandasan-kadi-sachana-lakhatar-Surendranagar'),
(21, 'Surendranagar-Barvala', 'Surendranagar', 'Barvala', 'Surendranagar-limbdi-khandiya-dhandhuka-polapur-Barvala'),
(22, 'Barvala-Surendranagar', 'Barvala', 'Surendranagar', 'Barvala-polapur-dhandhuka-khandiya-limbdi-surendranagar'),
(23, 'Morbi-Limbdi', 'Morbi', 'Limbdi', 'Morbi-halvad-dhrangadhra-Surendranagar-Limbdi'),
(24, 'Limbdi-Morbi', 'Limbdi', 'Morbi', 'Limbdi-snagar-dhrangadhra-halvad-Mordi'),
(25, 'Morbi-Jamnagar', 'Morbi', 'Jamnagar', 'Morbi-halvad-dhrangadhra-surendranagar-rajkot-kalavad-Jamnagar'),
(26, 'Jamnagar-Morbi', 'Jamnagar', 'Morbi', 'Jamnagar-kalavad-rajkot-surendranagar-dhrangadhra-halvad-Morbi'),
(27, 'Surendranagar-Bhavnagar', 'Surendranagar', 'Bhavnagar', 'Surendranagar-limbdi-dhandhuka-dholera-kotda-Bhavnagar'),
(28, 'Bhavnagar-Surendranagar', 'Bhavnagr', 'Surendranagar', 'Bhavnagar-kotda-dholera-dhandhuka-limbdi-Surendranagar'),
(29, 'Surendranagar-Dwarka', 'Surendranagar', 'Dwarka', 'Surendranagar-rajkot-jamnagar-khambhalia-charkla-Dwarka'),
(30, 'Dwarka-Surendranagar', 'Dwarka', 'Surendranagar', 'Dwarka-charkla-khambhalia-jamnagar-rajkot-Surendranagar\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n'),
(31, 'Surendranagar-Viramgam', 'Surendranagar', 'Viramgam', 'Surendranagar-lakhatar-olak-Viramgam'),
(32, 'Viramgam-Surendranagar', 'Viramgam', 'Surendranagar', 'Viramgam-olak-lakhatar-Surendranagar'),
(33, 'Lakhatar-Surendranagar', 'Lakhatar', 'Surendranagar', 'Lakhatar-zamar-kothariya-Surendranagar'),
(34, 'Surendranagar-Lakhatar', 'Surendranagar', 'Lakhatar', 'Surendranagar-kothariya-zamar-Lakhatar'),
(35, 'Sayla-Surendranagar', 'Sayla', 'Surendranagar', 'Sayla-muli-shekhpar-Surendranagar'),
(36, 'Surendranagar-Sayla', 'Surendranagar', 'Sayla', 'Surendranagar-shekspar-muli-Sayla'),
(37, 'Halvad-Khambhat', 'Halvad', 'Khambhat', 'Halvad-dhrangadhra-surendranagar-limbdi-bagodara-Khambhat'),
(38, 'Khambhat-Halvad', 'Khambhat', 'Halvad', 'Khambhat-bagodara-limbdi-surendranagar-dhrangadhra-Halvad'),
(39, 'Bhuj-Surendranagar', 'Bhuj', 'Surendranagar', 'Bhuj-dudhai-maliya-halvad-dhrangadhra-Surendranagar'),
(40, 'Surendranagar-Bhuj', 'Surendranagar', 'Bhuj', 'Surendranagar-dhrangadhra-halvad-maliya-dudhai-Bhuj'),
(41, 'Suerendranagar-Botad', 'Surendranagar', 'Botad', 'Surendranagar-limbadi-karol-ranpur-Botad'),
(42, 'Botad-Sureandranagar', 'Botad', 'Surendranagar', 'Botad-ranpur-karol-limbadi-Surendranagar'),
(43, 'Halvad-Morbi', 'Halvad', 'Morbi', 'Halvad-charadva-ghuntu-Morbi'),
(44, 'Morbi-Halvad', 'Morbi', 'Halvad', 'Morbi-ghuntu-chradava-Halvad'),
(330, 'Rajkot-Dhrangadhra', 'Rajkot', 'Dhrangadhra', 'Rajkot-kuvadva-chotila-sayla-muli-surendranagar-sitapur-Dhrangadhra');

-- --------------------------------------------------------

--
-- Table structure for table `time_table_master`
--

CREATE TABLE `time_table_master` (
  `tt_id` int(25) NOT NULL,
  `route_id` int(25) NOT NULL,
  `bt_id` int(25) NOT NULL,
  `dm_id` int(25) NOT NULL,
  `arrival_time` varchar(11) NOT NULL,
  `departure_time` varchar(11) NOT NULL,
  `total_hours` varchar(10) NOT NULL,
  `fair_charge` varchar(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `time_table_master`
--

INSERT INTO `time_table_master` (`tt_id`, `route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) VALUES
(2, 2, 1, 1, '6:28', '8:28', '02:00:00', '250'),
(3, 4, 2, 2, '5:30', '9:30', '04:00:00', '300'),
(8, 37, 1, 2, '05:30', '13:30', '08:00:00', '364'),
(9, 24, 2, 1, '12:30', '16:45', '04:15:00', '130'),
(10, 2, 3, 1, '06:15', '09:45', '03:30:00 ', '350'),
(11, 3, 2, 1, '07:00', '07:45', '00:45:00', '51'),
(12, 3, 1, 2, '14:30', '16:00', '01:30:00', '34'),
(13, 1, 1, 1, '06:00', '07:15', '01:15:00', '34'),
(14, 1, 1, 2, '13:15', '14:45', '01:30:00', '34'),
(15, 2, 2, 1, '14:30', '17:45', '03:05:00', '125'),
(16, 3, 1, 1, '14:50', '16:00', '01:50:00', '34'),
(17, 4, 1, 2, '08:30', '12:30', '04:00:00', '130'),
(18, 6, 5, 2, '06:39', '10:12', '03:30:00', '125');

-- --------------------------------------------------------

--
-- Table structure for table `user_master`
--

CREATE TABLE `user_master` (
  `user_id` int(15) NOT NULL,
  `user_name` varchar(50) NOT NULL,
  `user_address` varchar(150) NOT NULL,
  `user_city` varchar(50) NOT NULL,
  `user_pincode` varchar(15) NOT NULL,
  `user_email` varchar(50) NOT NULL,
  `user_password` varchar(15) NOT NULL,
  `user_mobile` varchar(15) NOT NULL,
  `select_gender` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `user_master`
--

INSERT INTO `user_master` (`user_id`, `user_name`, `user_address`, `user_city`, `user_pincode`, `user_email`, `user_password`, `user_mobile`, `select_gender`) VALUES
(1, 'Bhlala vaidehi n', 'behind bus stand, limbadi', 'limbadi', '302060', 'vaidehi0405@gmail.com', '0405', '9876543210', 'women'),
(2, 'Parmar shruti n', 'joravernagar,snagar', 'snagar', '56784', 'shruti@gmail.com', '56shruti', '76858499393', 'women'),
(3, ' Lakum Puja s', 'shivaranjani park ,B/H sadhna school,N/B halvad road, dhrangadhra', 'dhrangadhra', '363310', 'lakum005148@gmail.com', '005148', '8758632908', 'Women'),
(4, 'krishna', 'mathura', 'up', '345678', 'krishna@gmail.com', '3445667', '8758632908', 'Men'),
(5, 'Dabhi Kajal s', 'near by stavarasamajvadi, bhagupur', 'Bhagupur', '345678', 'dabhi10@gmail.com', 'kaju45678', '7655432334', 'women'),
(6, 'Patel vishwa p', 'house no 13,avadh socity,visnagar', 'Visnagar', '567893', 'vishu789@gmail.com', '5678vishu', '4567892313', 'women'),
(7, 'Daslaniya Jaimin m', 'house no 23,shivdhara soceity,behind sadhana school,Dhrangadhra', 'Dhrangadhra', '363310', 'jaimin345@gmail.com', '678jaimin', '7655432334', 'Men'),
(8, 'Dhoraliya Vasudev g', 'narshinhpara, dhrangadhra', 'dhrangadhra', '363310', 'dhoraliya5678@gmail.com', 'vasu5678', '2345678956', 'Men'),
(9, 'Upara Nirav h', 'behind mahadev mandir,shidhdhanath park,halvad', 'halvad', '234567', 'nirav789@gmail.com', '789upara', '8976543210', 'Men'),
(10, 'Kanjariya Harsh j', 'houseno 17,umiya 3,Near by Axn hotel,rajkot bypass,snagar', 'snagar', '345678', 'harsh783@gmail.com', 'harsh345', '6789452345', 'Men'),
(15, 'mahi', '102,nimbarksociaty,iskontemple ahemdabad', 'ahemdabad', '363402', 'mahimori12345@gmail.com', 'mahira@12', '9875634212', 'Women'),
(16, 'mahira', 'memadnagr colony,22002 flatno', 'ahemdabad', '363404', 'mahiradhurv104025@gmail.com', 'mahi123@123', '9874563242', 'Women');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_master`
--
ALTER TABLE `admin_master`
  ADD PRIMARY KEY (`admin_id`);

--
-- Indexes for table `booking_master`
--
ALTER TABLE `booking_master`
  ADD PRIMARY KEY (`booking_id`);

--
-- Indexes for table `bus_type_master`
--
ALTER TABLE `bus_type_master`
  ADD PRIMARY KEY (`bt_id`);

--
-- Indexes for table `depo_manager`
--
ALTER TABLE `depo_manager`
  ADD PRIMARY KEY (`dm_id`);

--
-- Indexes for table `feedback_master`
--
ALTER TABLE `feedback_master`
  ADD PRIMARY KEY (`feedback_id`);

--
-- Indexes for table `route_master`
--
ALTER TABLE `route_master`
  ADD PRIMARY KEY (`route_id`);

--
-- Indexes for table `time_table_master`
--
ALTER TABLE `time_table_master`
  ADD PRIMARY KEY (`tt_id`);

--
-- Indexes for table `user_master`
--
ALTER TABLE `user_master`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_master`
--
ALTER TABLE `admin_master`
  MODIFY `admin_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `booking_master`
--
ALTER TABLE `booking_master`
  MODIFY `booking_id` int(25) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `bus_type_master`
--
ALTER TABLE `bus_type_master`
  MODIFY `bt_id` int(25) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `depo_manager`
--
ALTER TABLE `depo_manager`
  MODIFY `dm_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `feedback_master`
--
ALTER TABLE `feedback_master`
  MODIFY `feedback_id` int(15) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `route_master`
--
ALTER TABLE `route_master`
  MODIFY `route_id` int(25) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=331;

--
-- AUTO_INCREMENT for table `time_table_master`
--
ALTER TABLE `time_table_master`
  MODIFY `tt_id` int(25) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `user_master`
--
ALTER TABLE `user_master`
  MODIFY `user_id` int(15) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
