-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 19, 2025 at 06:25 PM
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
-- Database: `db_eventura`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_admin`
--

CREATE TABLE `tbl_admin` (
  `admin_id` int(11) NOT NULL,
  `admin_name` varchar(100) DEFAULT NULL,
  `admin_email` varchar(100) DEFAULT NULL,
  `admin_password` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_admin`
--

INSERT INTO `tbl_admin` (`admin_id`, `admin_name`, `admin_email`, `admin_password`) VALUES
(1, 'shadan hussain tk', 'shadxx891@gmail.com', '8156863091');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_complaint`
--

CREATE TABLE `tbl_complaint` (
  `complaint_id` int(11) NOT NULL,
  `complaint_title` varchar(200) DEFAULT NULL,
  `complaint_content` text DEFAULT NULL,
  `complaint_date` date DEFAULT NULL,
  `complaint_status` int(11) DEFAULT 0,
  `user_id` int(11) DEFAULT NULL,
  `eventmanagement_id` int(11) DEFAULT NULL,
  `complaint_reply` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_custombooking`
--

CREATE TABLE `tbl_custombooking` (
  `custombooking_id` int(11) NOT NULL,
  `custombooking_date` date DEFAULT NULL,
  `custombooking_description` text DEFAULT NULL,
  `custombooking_amount` decimal(10,2) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `eventmanagement_id` int(11) DEFAULT NULL,
  `custombooking_fordate` varchar(50) NOT NULL,
  `event_id` int(11) NOT NULL,
  `custombooking_status` int(11) NOT NULL DEFAULT 0,
  `custombooking_services` int(11) NOT NULL,
  `custombooking_advance` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_custombooking`
--

INSERT INTO `tbl_custombooking` (`custombooking_id`, `custombooking_date`, `custombooking_description`, `custombooking_amount`, `user_id`, `eventmanagement_id`, `custombooking_fordate`, `event_id`, `custombooking_status`, `custombooking_services`, `custombooking_advance`) VALUES
(1, '2025-09-19', 'Hey', 1000.00, 9, 2, '2025-09-20', 1, 3, 1, 500);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_district`
--

CREATE TABLE `tbl_district` (
  `district_id` int(11) NOT NULL,
  `district_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_district`
--

INSERT INTO `tbl_district` (`district_id`, `district_name`) VALUES
(4, 'Kasaragod'),
(5, 'Kannur'),
(6, 'Wayanad'),
(7, 'Kozhikode'),
(8, 'Malappuram'),
(9, 'Thrissur'),
(10, 'Palakkad'),
(11, 'Ernakulam'),
(12, 'Idukki'),
(13, 'Kottayam'),
(14, 'Alappuzha'),
(15, 'Pathanamthitta'),
(16, 'kollam'),
(17, 'Thiruvananthapuram');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_event`
--

CREATE TABLE `tbl_event` (
  `event_id` int(11) NOT NULL,
  `event_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_event`
--

INSERT INTO `tbl_event` (`event_id`, `event_name`) VALUES
(1, 'Stage decoration'),
(2, 'Videography'),
(3, 'Catering service');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_eventmanagement`
--

CREATE TABLE `tbl_eventmanagement` (
  `eventmanagement_id` int(11) NOT NULL,
  `event_id` int(11) DEFAULT NULL,
  `managementtype_id` int(11) DEFAULT NULL,
  `place_id` int(11) DEFAULT NULL,
  `eventmanagement_contact` varchar(20) DEFAULT NULL,
  `eventmanagement_email` varchar(100) DEFAULT NULL,
  `eventmanagement_password` varchar(100) DEFAULT NULL,
  `eventmanagement_status` int(11) NOT NULL DEFAULT 0,
  `eventmanagement_name` varchar(100) NOT NULL,
  `eventmanagement_photo` varchar(255) NOT NULL,
  `eventmanagement_proof` varchar(255) NOT NULL,
  `eventmanagement_address` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_eventmanagement`
--

INSERT INTO `tbl_eventmanagement` (`eventmanagement_id`, `event_id`, `managementtype_id`, `place_id`, `eventmanagement_contact`, `eventmanagement_email`, `eventmanagement_password`, `eventmanagement_status`, `eventmanagement_name`, `eventmanagement_photo`, `eventmanagement_proof`, `eventmanagement_address`) VALUES
(1, NULL, 14, 4, '7902730891', 'shadxx891@gmail.com', '8156863091', 1, 'shadan hussain tk', '1752294499870 (2).jpg', '20250712_141136.jpg', 'tharayankandathil (h)\r\nvalanchery'),
(2, NULL, 12, 37, '9846790651', 'soorajs1@gmail.com', '8156863091', 1, 'Sooraj', '20250712_141136.jpg', '20250712_141136.jpg', 'tharayankandathil (h)\r\nvalanchery'),
(3, NULL, 12, 27, '7656463423', 'nafihk1@gmail.com', '8156863091', 1, 'nafih', 'quality_restoration_20250418202228275 (2).jpg', 'quality_restoration_20250418202228275 (2).jpg', 'tharayankandathil (h)\r\nvalanchery'),
(4, NULL, 13, 3, '7867453221', 'muhsinm@gmail.com', '8156863091', 1, 'muhsin m', 'quality_restoration_20250527093157758.jpg', 'quality_restoration_20250527093157758.jpg', 'tharayankandathil (h)\r\nvalanchery'),
(5, NULL, 15, 33, '7896543219', 'nahasnahas@gmail.com', '8156863091', 1, 'nahas', 'quality_restoration_20250713184835254.jpg', 'quality_restoration_20250713184835254.jpg', 'tharayankandathil (h)\r\nvalanchery'),
(6, NULL, 14, 12, '9876564534', 'shamnadmon@gmail.com', '8156863091', 1, 'shamnad', '20250509_181404.jpg', '20250509_181404.jpg', 'tharayankandathil (h)\r\nvalanchery'),
(7, NULL, 14, 35, '9867654312', 'appukuttan@gmail.com', 'appukuttan', 1, 'Appukuttan', '1752294499870 (2).jpg', 'quality_restoration_20250418202228275 (2).jpg', 'perillaathaveed'),
(8, NULL, 14, 23, '7902730891', 'shadxxshadz@gmail.com', '7902730891', 1, 'shadx', '20250712_141136.jpg', '20250712_141136.jpg', 'tharayankandathil (h)\r\nvalanchery'),
(9, NULL, 15, 10, '7656545334', 'shadxxshadz@gmail.com', '7902730891', 2, 'shibin', '1752294499870 (2).jpg', '1752294499870.jpg', 'EVDEYOVEETTIL'),
(10, NULL, 15, 10, '7656545323', 'shibin@gmail.com', '7902730891', 1, 'shibin', '1752294499870 (2).jpg', '1752294499870 (2).jpg', 'perillaathaveed');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_feedback`
--

CREATE TABLE `tbl_feedback` (
  `feedback_id` int(11) NOT NULL,
  `feedback_content` text DEFAULT NULL,
  `feedback_date` date DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `eventmanagement_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_gallery`
--

CREATE TABLE `tbl_gallery` (
  `gallery_id` int(11) NOT NULL,
  `gallery_file` varchar(255) DEFAULT NULL,
  `package_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_managementservice`
--

CREATE TABLE `tbl_managementservice` (
  `managementservice_id` int(11) NOT NULL,
  `servicetype_id` int(11) DEFAULT NULL,
  `managementservice_details` text DEFAULT NULL,
  `managementservice_rate` decimal(10,2) DEFAULT NULL,
  `eventmanagement_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_managementservice`
--

INSERT INTO `tbl_managementservice` (`managementservice_id`, `servicetype_id`, `managementservice_details`, `managementservice_rate`, `eventmanagement_id`) VALUES
(1, 1, 'videography, stage decorations, catering service', 135000.00, 2),
(2, 2, 'videography, Decorations', 35000.00, 2),
(4, 4, 'Videography, Decorations, Catering services', 80000.00, 2),
(6, 6, 'Videography, Decorations', 40000.00, 2),
(7, 7, 'Videography', 20000.00, 2),
(9, 9, 'Videography, catering services\r\n\r\n\r\n', 60000.00, 2),
(10, 10, 'Videography', 25000.00, 2),
(12, 7, 'catering service 100-200', 30000.00, 8),
(13, 2, 'videography', 25000.00, 8),
(15, 4, 'decorations', 15000.00, 8),
(16, 5, 'videography', 15000.00, 8),
(17, 6, 'videography', 20000.00, 8),
(18, 7, 'videography', 15000.00, 8),
(19, 9, 'videography', 8000.00, 8),
(20, 10, 'videography', 10000.00, 8),
(21, 1, 'videography', 20000.00, 10),
(22, 2, 'videography', 20000.00, 10),
(23, 4, 'videography', 10000.00, 10);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_managementtype`
--

CREATE TABLE `tbl_managementtype` (
  `managementtype_id` int(11) NOT NULL,
  `managementtype_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_managementtype`
--

INSERT INTO `tbl_managementtype` (`managementtype_id`, `managementtype_name`) VALUES
(12, 'Stage Decorations'),
(13, 'Catering Service'),
(14, 'Videography'),
(15, 'Full Package');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_package`
--

CREATE TABLE `tbl_package` (
  `package_id` int(11) NOT NULL,
  `package_name` varchar(100) DEFAULT NULL,
  `package_description` text DEFAULT NULL,
  `package_rate` decimal(10,2) DEFAULT NULL,
  `eventmanagement_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_package`
--

INSERT INTO `tbl_package` (`package_id`, `package_name`, `package_description`, `package_rate`, `eventmanagement_id`) VALUES
(6, 'Silver', 'Let me explain our Premium Package,  this we mean a package that provides excellent light works, Costly Decorations, this will give us a premium look.', 60000.00, 2),
(8, 'Gold', 'In this package, Minimal decorations and minimal light works are included at a low cost', 40000.00, 2),
(9, 'Platinum', 'In this package, Minimal decorations and minimal light works are included at a low cost', 25000.00, 2),
(10, 'SILVER', 'Silver package have luxury stage decorations and luxury lightworks, videography, catering services', 130000.00, 8),
(11, 'GOLD', 'Gold package have average stage decorations and lightworks, videography, catering service', 80000.00, 8),
(12, 'PLATINUM', 'Platinum package have low cost premium decorations, catering', 50000.00, 8),
(13, 'SILVER', 'Let me explain our Premium Package, this we mean a package that provides excellent light works, Costly Decorations, this will give us a premium look.', 55000.00, 2),
(14, 'PLATINUM', 'In this package, Minimal decorations and minimal light works are included at a low cost', 35000.00, 2),
(15, 'SILVER', 'Let me explain our Premium Package, this we mean a package that provides excellent light works, Costly Decorations, this will give us a premium look.', 50000.00, 10),
(16, 'GOLD', 'In this package, Minimal decorations and minimal light works are included at a low cost', 35000.00, 10),
(17, 'PLATINUM', 'In this package, Minimal decorations and minimal light works are included at a low cost', 24000.00, 10),
(18, 'COSTUMIZE', 'Select the services you needed\r\n', 0.00, 10);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_packagebooking`
--

CREATE TABLE `tbl_packagebooking` (
  `packagebooking_id` int(11) NOT NULL,
  `package_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `packagebooking_date` date DEFAULT NULL,
  `packagebooking_status` int(11) DEFAULT 0,
  `packagebooking_fordate` varchar(100) NOT NULL,
  `packagebooking_amount` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `managementservice_id` int(11) NOT NULL,
  `packagebooking_paid` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_packagebooking`
--

INSERT INTO `tbl_packagebooking` (`packagebooking_id`, `package_id`, `user_id`, `packagebooking_date`, `packagebooking_status`, `packagebooking_fordate`, `packagebooking_amount`, `event_id`, `managementservice_id`, `packagebooking_paid`) VALUES
(2, 18, 6, '2025-09-18', 3, '2025-12-12', 20000, 2, 21, 20000),
(3, 6, 9, '2025-09-19', 3, '2025-09-20', 195000, 1, 1, 195000);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_place`
--

CREATE TABLE `tbl_place` (
  `place_id` int(11) NOT NULL,
  `place_name` varchar(100) NOT NULL,
  `district_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_place`
--

INSERT INTO `tbl_place` (`place_id`, `place_name`, `district_id`) VALUES
(1, 'Edappal', 8),
(2, 'Kuttippuram', 0),
(3, 'Kuttippuram', 8),
(4, 'Valanchery', 8),
(5, 'Kottakkal', 8),
(6, 'Thamarassery', 7),
(7, 'Koduvally', 7),
(8, 'kappad', 7),
(9, 'Bekal fort', 4),
(10, 'Ananthapura Lake Temple', 4),
(11, 'Chandragiri Fort', 4),
(12, 'Payyambalam', 5),
(13, 'Muzhappilangad', 5),
(14, 'Ezhimala', 5),
(15, 'Sulthan bathery', 6),
(16, 'Lakkidi', 6),
(17, 'Edakkal', 6),
(18, 'Kunnamkulam', 9),
(19, 'Chalakkudy', 9),
(20, 'Pudukkad', 9),
(21, 'Wadakkanchery', 10),
(22, 'Shornur', 10),
(23, 'Malampuzha', 10),
(24, 'Edappally', 11),
(25, 'Perumbavoor', 11),
(26, 'Cochi', 11),
(27, 'Eravikkulam', 12),
(28, 'Thekkadi', 12),
(29, 'Ramakkalmedu', 12),
(30, 'Thodupuzha', 13),
(31, 'Kumarakom', 13),
(32, 'Illikkal Kallu', 13),
(33, 'Changanassery', 13),
(34, 'Harippad', 14),
(35, 'Ambalappuzha', 14),
(36, 'Chengannur', 14),
(37, 'Mallapally', 15),
(38, 'Karukachal', 15),
(39, 'Perunad', 15),
(40, 'Kayamkulam', 16),
(41, 'Karinagappally', 16),
(42, 'Varkala', 16),
(43, 'varkala', 17),
(44, 'bheemapally', 17);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_rating`
--

CREATE TABLE `tbl_rating` (
  `rating_id` int(11) NOT NULL,
  `rating_data` int(11) DEFAULT NULL,
  `rating_datetime` date DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `eventmanagement_id` int(11) DEFAULT NULL,
  `rating_content` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_rating`
--

INSERT INTO `tbl_rating` (`rating_id`, `rating_data`, `rating_datetime`, `user_id`, `eventmanagement_id`, `rating_content`) VALUES
(1, 5, '2025-09-19', 9, 2, 'heY');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_servicetype`
--

CREATE TABLE `tbl_servicetype` (
  `servicetype_id` int(11) NOT NULL,
  `servicetype_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_servicetype`
--

INSERT INTO `tbl_servicetype` (`servicetype_id`, `servicetype_name`) VALUES
(1, 'Wedding'),
(2, 'Bride/groom to be'),
(4, 'Birthday party'),
(6, 'Rangoli Night'),
(7, 'Nikkah'),
(9, 'Housewarming'),
(10, 'Advertisement');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_user`
--

CREATE TABLE `tbl_user` (
  `user_id` int(11) NOT NULL,
  `user_name` varchar(100) DEFAULT NULL,
  `user_contact` varchar(15) DEFAULT NULL,
  `user_address` text DEFAULT NULL,
  `user_photo` varchar(255) DEFAULT NULL,
  `place_id` int(11) DEFAULT NULL,
  `user_password` varchar(50) NOT NULL,
  `user_email` varchar(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_user`
--

INSERT INTO `tbl_user` (`user_id`, `user_name`, `user_contact`, `user_address`, `user_photo`, `place_id`, `user_password`, `user_email`) VALUES
(1, 'shadan hussain tk', '7902730891', 'tharayankandathil (h)\r\nvalanchery', '1752294499870 (2).jpg', 4, '8156863091', ''),
(6, 'arshidhil hakkim', '8156863091', 'tharayankandathil (h)\r\nvalanchery', '1752294499870 (2).jpg', 21, '7902730891', 'arshidarshi@gmail.com'),
(7, 'dathan', '8113808922', 'oulinthazhe h neendoor po kottayam', '1681490069088_045858.jpg', 31, '8156863091', 'shadxx891@gmail.com'),
(8, 'ARSHIDIL HAKKIM', '9061395294', 'EVDEYOVEETTIL', '1752294499870 (2).jpg', 18, '8156863091', 'APPUKUTTAN@gmail.com'),
(9, 'FARSANA', '7675645344', 'VEEDILLAAA', '1752294499870.jpg', 18, 'FARSANAMOL', 'FARSU@gmail.com');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_admin`
--
ALTER TABLE `tbl_admin`
  ADD PRIMARY KEY (`admin_id`),
  ADD UNIQUE KEY `admin_email` (`admin_email`);

--
-- Indexes for table `tbl_complaint`
--
ALTER TABLE `tbl_complaint`
  ADD PRIMARY KEY (`complaint_id`);

--
-- Indexes for table `tbl_custombooking`
--
ALTER TABLE `tbl_custombooking`
  ADD PRIMARY KEY (`custombooking_id`);

--
-- Indexes for table `tbl_district`
--
ALTER TABLE `tbl_district`
  ADD PRIMARY KEY (`district_id`);

--
-- Indexes for table `tbl_event`
--
ALTER TABLE `tbl_event`
  ADD PRIMARY KEY (`event_id`);

--
-- Indexes for table `tbl_eventmanagement`
--
ALTER TABLE `tbl_eventmanagement`
  ADD PRIMARY KEY (`eventmanagement_id`);

--
-- Indexes for table `tbl_feedback`
--
ALTER TABLE `tbl_feedback`
  ADD PRIMARY KEY (`feedback_id`);

--
-- Indexes for table `tbl_gallery`
--
ALTER TABLE `tbl_gallery`
  ADD PRIMARY KEY (`gallery_id`);

--
-- Indexes for table `tbl_managementservice`
--
ALTER TABLE `tbl_managementservice`
  ADD PRIMARY KEY (`managementservice_id`);

--
-- Indexes for table `tbl_managementtype`
--
ALTER TABLE `tbl_managementtype`
  ADD PRIMARY KEY (`managementtype_id`);

--
-- Indexes for table `tbl_package`
--
ALTER TABLE `tbl_package`
  ADD PRIMARY KEY (`package_id`);

--
-- Indexes for table `tbl_packagebooking`
--
ALTER TABLE `tbl_packagebooking`
  ADD PRIMARY KEY (`packagebooking_id`);

--
-- Indexes for table `tbl_place`
--
ALTER TABLE `tbl_place`
  ADD PRIMARY KEY (`place_id`);

--
-- Indexes for table `tbl_rating`
--
ALTER TABLE `tbl_rating`
  ADD PRIMARY KEY (`rating_id`);

--
-- Indexes for table `tbl_servicetype`
--
ALTER TABLE `tbl_servicetype`
  ADD PRIMARY KEY (`servicetype_id`);

--
-- Indexes for table `tbl_user`
--
ALTER TABLE `tbl_user`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_admin`
--
ALTER TABLE `tbl_admin`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_complaint`
--
ALTER TABLE `tbl_complaint`
  MODIFY `complaint_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_custombooking`
--
ALTER TABLE `tbl_custombooking`
  MODIFY `custombooking_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_district`
--
ALTER TABLE `tbl_district`
  MODIFY `district_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `tbl_event`
--
ALTER TABLE `tbl_event`
  MODIFY `event_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_eventmanagement`
--
ALTER TABLE `tbl_eventmanagement`
  MODIFY `eventmanagement_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `tbl_feedback`
--
ALTER TABLE `tbl_feedback`
  MODIFY `feedback_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_gallery`
--
ALTER TABLE `tbl_gallery`
  MODIFY `gallery_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_managementservice`
--
ALTER TABLE `tbl_managementservice`
  MODIFY `managementservice_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `tbl_managementtype`
--
ALTER TABLE `tbl_managementtype`
  MODIFY `managementtype_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `tbl_package`
--
ALTER TABLE `tbl_package`
  MODIFY `package_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `tbl_packagebooking`
--
ALTER TABLE `tbl_packagebooking`
  MODIFY `packagebooking_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_place`
--
ALTER TABLE `tbl_place`
  MODIFY `place_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `tbl_rating`
--
ALTER TABLE `tbl_rating`
  MODIFY `rating_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_servicetype`
--
ALTER TABLE `tbl_servicetype`
  MODIFY `servicetype_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `tbl_user`
--
ALTER TABLE `tbl_user`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
