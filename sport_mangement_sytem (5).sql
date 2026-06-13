-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 23, 2025 at 10:51 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sport_mangement_sytem`
--

-- --------------------------------------------------------

--
-- Table structure for table `event_management`
--

CREATE TABLE `event_management` (
  `event_id` int(10) NOT NULL,
  `event_name` varchar(20) NOT NULL,
  `ground_id` int(10) NOT NULL,
  `user_id` int(10) NOT NULL,
  `parisipate_no` int(20) DEFAULT NULL,
  `teem_name` varchar(30) DEFAULT NULL,
  `mater_sports_id` int(11) NOT NULL,
  `event_price` int(11) NOT NULL,
  `created_on` datetime(6) NOT NULL,
  `updated_on` datetime(6) NOT NULL,
  `isActive` tinyint(1) NOT NULL,
  `event_type` varchar(20) NOT NULL,
  `event_from` datetime(6) NOT NULL,
  `event_to` datetime NOT NULL,
  `event_img` varchar(400) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `event_management`
--

INSERT INTO `event_management` (`event_id`, `event_name`, `ground_id`, `user_id`, `parisipate_no`, `teem_name`, `mater_sports_id`, `event_price`, `created_on`, `updated_on`, `isActive`, `event_type`, `event_from`, `event_to`, `event_img`) VALUES
(55, 'Summer Sports Fest', 1, 20, 10, NULL, 1, 100, '2025-04-27 14:01:06.000000', '2025-04-28 00:17:22.000000', 1, 'Single', '2025-04-27 00:00:00.000000', '2025-04-28 00:00:00', '1745742666_1745398200_benar.jpg'),
(56, 'summer football', 12, 20, 0, NULL, 6, 200, '2025-05-09 08:37:17.000000', '2025-05-09 08:37:17.000000', 1, 'Team', '2025-05-23 00:00:00.000000', '2025-05-31 00:00:00', '1746760037_body.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `feedback_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `rating` int(11) DEFAULT NULL CHECK (`rating` >= 1 and `rating` <= 5),
  `comments` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `join_event`
--

CREATE TABLE `join_event` (
  `join_event_id` int(11) NOT NULL,
  `event_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `payment_id` int(11) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `join_event`
--

INSERT INTO `join_event` (`join_event_id`, `event_id`, `user_id`, `payment_id`, `is_active`) VALUES
(1, 55, 34, 6, 1),
(5, 55, 21, 17, 1),
(6, 55, 20, 20, 1);

-- --------------------------------------------------------

--
-- Table structure for table `master_gallery`
--

CREATE TABLE `master_gallery` (
  `gallery_id` int(20) NOT NULL,
  `gallery_name` varchar(60) NOT NULL,
  `gallery_path` varchar(600) NOT NULL,
  `gallery_page` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `master_gallery`
--

INSERT INTO `master_gallery` (`gallery_id`, `gallery_name`, `gallery_path`, `gallery_page`) VALUES
(1, ' Body_Position', 'https://softivuslab.com/wp/golftio/wp-content/uploads/2024/02/Image01.jpg', 'index');

-- --------------------------------------------------------

--
-- Table structure for table `master_ground`
--

CREATE TABLE `master_ground` (
  `master_ground_id` int(10) NOT NULL,
  `master_ground_name` varchar(30) NOT NULL,
  `master_ground_location` varchar(70) NOT NULL,
  `master_ground_type` varchar(50) NOT NULL,
  `created_on` datetime(6) NOT NULL,
  `updated_on` datetime(6) NOT NULL,
  `isActive` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `master_ground`
--

INSERT INTO `master_ground` (`master_ground_id`, `master_ground_name`, `master_ground_location`, `master_ground_type`, `created_on`, `updated_on`, `isActive`) VALUES
(1, 'Green Field stadium', 'Ahmedabad Stadium, Ahmedabad', '2', '2025-04-17 23:48:49.000000', '2025-04-17 23:48:49.000000', 1),
(2, 'Green Field B', 'Maninagar Sports Complex, Ahmedabad', '1', '2025-04-17 23:48:49.000000', '2025-04-17 23:48:49.000000', 1),
(3, 'Green Field C', 'Sardar Patel Ground, Gandhinagar', '1', '2025-04-17 23:48:49.000000', '2025-04-17 23:48:49.000000', 1),
(4, 'Sunrise Arena', 'Race Course Ground, Rajkot', '2', '2025-04-17 23:48:49.000000', '2025-04-17 23:48:49.000000', 1),
(5, 'Sunset Arena', 'University Road Complex, Rajkot', '2', '2025-04-17 23:48:49.000000', '2025-04-17 23:48:49.000000', 1),
(6, 'Thunder Court', 'Pal Lake Side, Surat', '3', '2025-04-17 23:48:49.000000', '2025-04-17 23:48:49.000000', 1),
(7, 'Lightning Court', 'Adajan Club, Surat', '3', '2025-04-17 23:48:49.000000', '2025-04-17 23:48:49.000000', 1),
(8, 'Storm Court', 'Ghod Dod Road Sports Arena, Surat', '3', '2025-04-17 23:48:49.000000', '2025-04-17 23:48:49.000000', 1),
(9, 'Victory Ground', 'Akota Stadium, Vadodara', '4', '2025-04-17 23:48:49.000000', '2025-04-17 23:48:49.000000', 1),
(10, 'Champion Ground', 'Kala Ghoda Complex, Vadodara', '4', '2025-04-17 23:48:49.000000', '2025-04-17 23:48:49.000000', 1),
(11, 'Tiger Field', 'Bhuj Sports Club, Bhuj', '5', '2025-04-17 23:48:49.000000', '2025-04-17 23:48:49.000000', 1),
(12, 'Lion Field', 'Madhapar Ground, Bhuj', '5', '2025-04-17 23:48:49.000000', '2025-04-17 23:48:49.000000', 1),
(13, 'Jaguar Field', 'Vande Mataram Ground, Bhuj', '5', '2025-04-17 23:48:49.000000', '2025-04-17 23:48:49.000000', 1),
(14, 'Arena X', 'Jawahar Chowk Sports Complex, Jamnagar', '6', '2025-04-17 23:48:49.000000', '2025-04-17 23:48:49.000000', 1),
(15, 'Arena Y', 'Park Colony Ground, Jamnagar', '6', '2025-04-17 23:48:49.000000', '2025-04-17 23:48:49.000000', 1),
(16, 'Ocean Ground', 'Junagadh University Ground, Junagadh', '7', '2025-04-17 23:48:49.000000', '2025-04-17 23:48:49.000000', 1),
(17, 'Wave Ground', 'MG Road Sports Arena, Junagadh', '7', '2025-04-17 23:48:49.000000', '2025-04-17 23:48:49.000000', 1),
(18, 'Tide Ground', 'City Club, Junagadh', '7', '2025-04-17 23:48:49.000000', '2025-04-17 23:48:49.000000', 1),
(19, 'Sky Field', 'Sardar Baug, Mehsana', '8', '2025-04-17 23:48:49.000000', '2025-04-17 23:48:49.000000', 1),
(20, 'Cloud Field', 'Radhanpur Road Complex, Mehsana', '8', '2025-04-17 23:48:49.000000', '2025-04-17 23:48:49.000000', 1),
(21, 'mevad', 'Ahmedabad, Gujarat, IND', '5', '2025-04-27 12:32:17.000000', '2025-04-27 12:32:17.000000', 1);

-- --------------------------------------------------------

--
-- Table structure for table `master_sports`
--

CREATE TABLE `master_sports` (
  `mater_sports_id` int(20) NOT NULL,
  `master_sports_name` varchar(20) NOT NULL,
  `sports_catagiri` varchar(20) NOT NULL,
  `isActive` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `master_sports`
--

INSERT INTO `master_sports` (`mater_sports_id`, `master_sports_name`, `sports_catagiri`, `isActive`) VALUES
(1, 'Table Tennis', 'indoor', 1),
(2, 'Badminton', 'indoor', 1),
(3, 'Chess', 'indoor', 1),
(4, 'Carrom', 'indoor', 1),
(5, 'Basketball', 'outdoor', 1),
(6, 'Football', 'outdoor', 1),
(7, 'Cricket', 'outdoor', 1),
(8, 'Volleyball', 'outdoor', 1);

-- --------------------------------------------------------

--
-- Table structure for table `mentor_details`
--

CREATE TABLE `mentor_details` (
  `mentor_id` int(10) NOT NULL,
  `mentor_name` varchar(20) NOT NULL,
  `mentor_email` varchar(255) NOT NULL,
  `mentor_address` varchar(80) NOT NULL,
  `mentor_phone` int(15) NOT NULL,
  `created_on` datetime(6) NOT NULL,
  `updated_on` datetime(6) NOT NULL,
  `isactive` tinyint(1) NOT NULL,
  `master_sport_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mentor_details`
--

INSERT INTO `mentor_details` (`mentor_id`, `mentor_name`, `mentor_email`, `mentor_address`, `mentor_phone`, `created_on`, `updated_on`, `isactive`, `master_sport_id`) VALUES
(1, 'parikshit', 'vaghela12@gmail.com', '115,dharmanath Prabhu soc. Opp satym school, Naroda', 2147483647, '2025-04-28 23:11:52.000000', '2025-04-28 23:11:52.000000', 1, 7),
(2, 'karansinh Vaghela ', 'vaghela12@gmail.com', 'jdnfjksnfsdfn', 123456789, '2025-04-28 23:18:07.000000', '2025-04-28 23:18:07.000000', 1, 3),
(3, 'Malav Parekh', 'vaghela13@gmail.com', 'Nikol', 1258963471, '2025-04-28 23:26:06.000000', '2025-04-28 23:26:06.000000', 1, 5),
(4, 'arjunsinh Vaghela', 'vaghela24@gmail.com', 'Kumarsada', 2147483647, '2025-04-28 23:29:56.000000', '2025-04-28 23:29:56.000000', 0, 1);

-- --------------------------------------------------------

--
-- Table structure for table `payment_details`
--

CREATE TABLE `payment_details` (
  `id` int(11) NOT NULL,
  `payment_id` varchar(255) NOT NULL,
  `order_id` varchar(255) NOT NULL,
  `signature` varchar(512) NOT NULL,
  `user_id` int(11) NOT NULL,
  `amount` int(11) NOT NULL,
  `currency` varchar(10) DEFAULT 'INR',
  `payment_status` varchar(50) DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `description` varchar(256) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payment_details`
--

INSERT INTO `payment_details` (`id`, `payment_id`, `order_id`, `signature`, `user_id`, `amount`, `currency`, `payment_status`, `created_at`, `description`) VALUES
(6, 'pay_QO4yND0VK4M0Wr', 'order_QO4y3AAe0NY4Mn', '208c3c3cc94492f6f724941b1bb0b1d3128696598eada3a51da5deeff3476df8', 34, 100, 'INR', 'Success', '2025-04-27 12:19:01', 'Summer Sports Fest'),
(7, 'pay_QOAnoKrzHpi7om', 'order_QOAnKTAJKz4aSV', '5bb5efcf5e24ccac01cd14447e9a4098ebac20518d691644493973f243e65bf9', 21, 1499, 'INR', 'Success', '2025-04-27 18:01:14', 'upgrade'),
(17, 'pay_QOBBQoJvB5SRqZ', 'order_QOBBDd31Dz02a1', 'fe5163dca87a2d10619c438a060838df34f35df3aaaf688afd710227be136293', 21, 100, 'INR', 'Success', '2025-04-27 18:23:35', 'Summer Sports Fest'),
(18, 'pay_QSfq3xr5uofKPc', 'order_QSfpFzemN8SP6U', '0f45c1817dda69de81af5c420d70f9e25ee69e5f04049aabefef73ba13028e7f', 20, 1499, 'INR', 'Success', '2025-05-09 02:58:49', 'upgrade'),
(19, 'pay_QSfqgqKHJcvkZd', 'order_QSfqVL9SghEpJd', 'f863a0c47c48d15a393878072875db6cc92a172c6031b6d45025531061d62ded', 20, 1499, 'INR', 'Success', '2025-05-09 02:59:24', 'upgrade'),
(20, 'pay_QSfvu5HV1TJXD9', 'order_QSfseVVa9fiTy1', '5d2a0dc49ab3bf694860fb1af83d3d0a7382099203d214b3f77a81e8a9112b8c', 20, 200, 'INR', 'Success', '2025-05-09 03:04:20', 'Summer Sports Fest');

-- --------------------------------------------------------

--
-- Table structure for table `trening`
--

CREATE TABLE `trening` (
  `trening_id` int(10) NOT NULL,
  `master_user_id` int(10) NOT NULL,
  `mentor_id` int(10) NOT NULL,
  `sport_id` int(10) NOT NULL,
  `ground_id` int(30) NOT NULL,
  `trening_from` datetime(6) NOT NULL,
  `trening_to` datetime(6) NOT NULL,
  `created_on` datetime(6) NOT NULL,
  `updated_on` datetime(6) NOT NULL,
  `isActive` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `trening`
--

INSERT INTO `trening` (`trening_id`, `master_user_id`, `mentor_id`, `sport_id`, `ground_id`, `trening_from`, `trening_to`, `created_on`, `updated_on`, `isActive`) VALUES
(1, 21, 2, 7, 1, '2025-05-01 00:00:00.000000', '2025-05-10 00:00:00.000000', '2025-04-30 09:37:13.000000', '2025-04-30 09:37:13.000000', 1),
(2, 34, 1, 7, 3, '2025-04-22 00:00:00.000000', '2025-04-25 00:00:00.000000', '2025-04-30 10:28:12.000000', '2025-04-30 10:28:12.000000', 1);

-- --------------------------------------------------------

--
-- Table structure for table `user_details`
--

CREATE TABLE `user_details` (
  `user_id` int(10) NOT NULL,
  `user_master_id` int(10) NOT NULL,
  `first_name` varchar(20) NOT NULL,
  `last_name` varchar(20) NOT NULL,
  `phone_no` char(20) NOT NULL,
  `dob` date NOT NULL,
  `address` varchar(200) NOT NULL,
  `created_on` datetime(6) NOT NULL,
  `udeted_on` datetime(6) NOT NULL,
  `isActive` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_details`
--

INSERT INTO `user_details` (`user_id`, `user_master_id`, `first_name`, `last_name`, `phone_no`, `dob`, `address`, `created_on`, `udeted_on`, `isActive`) VALUES
(20, 20, 'ruts', 'mangroliya', '2147483647', '2004-10-15', 'junagath', '2025-04-18 00:23:50.000000', '2025-04-18 00:23:50.000000', 1),
(21, 21, 'karan', 'vaghasiya', '8909876545', '0000-00-00', 'Gilshostel ,Gujaratvidyapith, Incom text, Ashram rood,Ahemdabad', '2025-04-22 14:40:14.000000', '2025-04-22 14:40:14.000000', 1),
(22, 22, 'krutika', 'Mangroliya', '2345678901', '2025-04-03', 'Gilshostel ,Gujaratvidyapith, Incom text, Ashram rood,Ahemdabad', '2025-04-22 16:04:49.000000', '2025-04-22 16:04:49.000000', 1),
(23, 23, 'ridhhe', 'asodariya', '9823345680', '2025-04-18', 'Gilshostel ,Gujaratvidyapith, Incom text, Ashram rood,Ahemdabad', '2025-04-22 16:09:24.000000', '2025-04-22 16:09:24.000000', 1),
(24, 24, 'karan', 'chodhri', '9034423456', '0000-00-00', '21,gokildham socity,powdergali,ahmedabad', '2025-04-22 16:13:58.000000', '2025-04-22 16:13:58.000000', 1),
(25, 25, 'praful', 'maheta', '90345567890', '0000-00-00', '21,powdergali,gokuldham socity,mumby', '2025-04-22 16:17:17.000000', '2025-04-22 16:17:17.000000', 1),
(26, 26, 'mahrshi', 'shah', '8909876545', '0000-00-00', 'Gilshostel ,Gujaratvidyapith, Incom text, Ashram rood,Ahemdabad', '2025-04-22 16:19:23.000000', '2025-04-22 16:19:23.000000', 1),
(27, 27, 'mayuri', 'krishan', '9083323103', '0000-00-00', 'Gilshostel ,Gujaratvidyapith, Incom text, Ashram rood,Ahemdabad', '2025-04-22 16:22:34.000000', '2025-04-22 16:22:34.000000', 1),
(28, 28, 'manisha', 'bhakhar', '9726613106', '2025-01-02', 'Gilshostel ,Gujaratvidyapith, Incom text, Ashram rood,Ahemdabad', '2025-04-22 16:38:07.000000', '2025-04-22 16:38:07.000000', 1),
(30, 30, 'kavya', 'hirpara', '9726613102', '2025-04-24', 'Gilshostel ,Gujaratvidyapith, Incom text, Ashram rood,Ahemdabad', '2025-04-22 16:40:11.000000', '2025-04-22 16:40:11.000000', 1),
(31, 31, 'Rutvi', 'Mangroliya', '9726613102', '2025-04-18', 'Gilshostel ,Gujaratvidyapith, Incom text, Ashram rood,Ahemdabad', '2025-04-22 16:41:31.000000', '2025-04-22 16:41:31.000000', 1),
(32, 32, 'Rutvi', 'Mangroliya', '1234567890', '2025-04-10', 'Gilshostel ,Gujaratvidyapith, Incom text, Ashram rood,Ahemdabad', '2025-04-22 16:46:51.000000', '2025-04-22 16:46:51.000000', 1),
(33, 33, 'Rutvi', 'Mangroliya', '1234567890', '2025-04-02', 'Gilshostel ,Gujaratvidyapith, Incom text, Ashram rood,Ahemdabad', '2025-04-22 16:48:02.000000', '2025-04-22 16:48:02.000000', 1),
(34, 34, 'Rutvika', 'Mangroliya', '9726613102', '2025-04-10', 'Gilshostel ,Gujaratvidyapith, Incom text, Ashram rood,Ahemdabad', '2025-04-22 16:52:50.000000', '2025-04-22 16:52:50.000000', 1),
(35, 35, 'Rutvi', 'Mangroliya', '9726613102', '2020-01-30', 'Gilshostel ,Gujaratvidyapith, Incom text, Ashram rood,Ahemdabad', '2025-04-22 17:33:26.000000', '2025-04-22 17:33:26.000000', 1);

-- --------------------------------------------------------

--
-- Table structure for table `user_master`
--

CREATE TABLE `user_master` (
  `user_master_id` int(100) NOT NULL,
  `user_type` varchar(200) NOT NULL,
  `email` varchar(255) NOT NULL,
  `user_password` varchar(20) NOT NULL,
  `user_rool` varchar(20) NOT NULL,
  `created_on` datetime(6) NOT NULL,
  `updeted_on` datetime(6) NOT NULL,
  `isActive` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_master`
--

INSERT INTO `user_master` (`user_master_id`, `user_type`, `email`, `user_password`, `user_rool`, `created_on`, `updeted_on`, `isActive`) VALUES
(20, 'Prime', 'ruts@gmail.com', 'Admin@123', 'ADMIN', '2025-04-18 00:18:48.000000', '2025-04-18 00:18:48.000000', 1),
(21, 'Prime', 'Karan@gmail.com', '1234567', 'USER', '2025-04-22 14:40:14.000000', '2025-04-22 14:40:14.000000', 1),
(22, 'Regular', 'kruti@gmail.com', '1234567', 'USER', '2025-04-22 16:04:49.000000', '2025-04-22 16:04:49.000000', 1),
(23, 'Regular', 'riddhe@gmail.com', '1234567', 'USER', '2025-04-22 16:09:24.000000', '2025-04-22 16:09:24.000000', 1),
(24, 'Regular', 'chodhri@gmail.com', '1234567', 'USER', '2025-04-22 16:13:58.000000', '2025-04-22 16:13:58.000000', 1),
(25, 'Regular', 'maheta@gmail.com', '1234567', 'USER', '2025-04-22 16:17:17.000000', '2025-04-22 16:17:17.000000', 1),
(26, 'Regular', 'shah@gmail.com', '1234567', 'USER', '2025-04-22 16:19:23.000000', '2025-04-22 16:19:23.000000', 1),
(27, 'Regular', 'mayuri@gmail.com', '1234567', 'USER', '2025-04-22 16:22:34.000000', '2025-04-22 16:22:34.000000', 1),
(28, 'Regular', 'manisha@gmail.com', '1234567', 'USER', '2025-04-22 16:38:07.000000', '2025-04-22 16:38:07.000000', 1),
(29, 'Regular', 'manisha@gmail.com', '1234567', 'USER', '2025-04-22 16:38:54.000000', '2025-04-22 16:38:54.000000', 1),
(30, 'Regular', 'kavya@gmail.com', '1234567', 'USER', '2025-04-22 16:40:11.000000', '2025-04-22 16:40:11.000000', 1),
(31, 'Regular', 'kavya@gmail.com', '1234567', 'USER', '2025-04-22 16:41:31.000000', '2025-04-22 16:41:31.000000', 1),
(32, 'Regular', 'Karana@gmail.com', '1234567', 'USER', '2025-04-22 16:46:51.000000', '2025-04-22 16:46:51.000000', 1),
(33, 'Regular', 'Karan@gmail.com', '1234567', 'USER', '2025-04-22 16:48:02.000000', '2025-04-22 16:48:02.000000', 1),
(34, 'Prime', 'kavyaa@gmail.com', '1234567', 'USER', '2025-04-22 16:52:50.000000', '2025-04-22 16:52:50.000000', 1),
(35, 'Regular', 'rutsa@gmail.com', '1234567', 'USER', '2025-04-22 17:33:26.000000', '2025-04-22 17:33:26.000000', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `event_management`
--
ALTER TABLE `event_management`
  ADD PRIMARY KEY (`event_id`),
  ADD KEY `fk_ground_id` (`ground_id`),
  ADD KEY `fk_user_id` (`user_id`),
  ADD KEY `fk_sports_id` (`mater_sports_id`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`feedback_id`),
  ADD KEY `fk_feedback_user` (`user_id`),
  ADD KEY `fk_feedback_event` (`event_id`);

--
-- Indexes for table `join_event`
--
ALTER TABLE `join_event`
  ADD PRIMARY KEY (`join_event_id`),
  ADD KEY `event_id` (`event_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `payment_id` (`payment_id`);

--
-- Indexes for table `master_gallery`
--
ALTER TABLE `master_gallery`
  ADD PRIMARY KEY (`gallery_id`);

--
-- Indexes for table `master_ground`
--
ALTER TABLE `master_ground`
  ADD PRIMARY KEY (`master_ground_id`);

--
-- Indexes for table `master_sports`
--
ALTER TABLE `master_sports`
  ADD PRIMARY KEY (`mater_sports_id`);

--
-- Indexes for table `mentor_details`
--
ALTER TABLE `mentor_details`
  ADD PRIMARY KEY (`mentor_id`),
  ADD KEY `fk_mentor_sport` (`master_sport_id`);

--
-- Indexes for table `payment_details`
--
ALTER TABLE `payment_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `trening`
--
ALTER TABLE `trening`
  ADD PRIMARY KEY (`trening_id`),
  ADD UNIQUE KEY `master_user_id` (`master_user_id`),
  ADD KEY `fk_trening_mentor` (`mentor_id`),
  ADD KEY `fk_trening_sport` (`sport_id`),
  ADD KEY `fk_trening_ground` (`ground_id`);

--
-- Indexes for table `user_details`
--
ALTER TABLE `user_details`
  ADD PRIMARY KEY (`user_id`),
  ADD KEY `fk_user_master_id` (`user_master_id`);

--
-- Indexes for table `user_master`
--
ALTER TABLE `user_master`
  ADD PRIMARY KEY (`user_master_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `event_management`
--
ALTER TABLE `event_management`
  MODIFY `event_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `feedback_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `join_event`
--
ALTER TABLE `join_event`
  MODIFY `join_event_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `master_gallery`
--
ALTER TABLE `master_gallery`
  MODIFY `gallery_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `master_ground`
--
ALTER TABLE `master_ground`
  MODIFY `master_ground_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `master_sports`
--
ALTER TABLE `master_sports`
  MODIFY `mater_sports_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `mentor_details`
--
ALTER TABLE `mentor_details`
  MODIFY `mentor_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `payment_details`
--
ALTER TABLE `payment_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `trening`
--
ALTER TABLE `trening`
  MODIFY `trening_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `user_details`
--
ALTER TABLE `user_details`
  MODIFY `user_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `user_master`
--
ALTER TABLE `user_master`
  MODIFY `user_master_id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `event_management`
--
ALTER TABLE `event_management`
  ADD CONSTRAINT `fk_ground_id` FOREIGN KEY (`ground_id`) REFERENCES `master_ground` (`master_ground_id`),
  ADD CONSTRAINT `fk_sports_id` FOREIGN KEY (`mater_sports_id`) REFERENCES `master_sports` (`mater_sports_id`),
  ADD CONSTRAINT `fk_user_id` FOREIGN KEY (`user_id`) REFERENCES `user_master` (`user_master_id`);

--
-- Constraints for table `feedback`
--
ALTER TABLE `feedback`
  ADD CONSTRAINT `fk_feedback_event` FOREIGN KEY (`event_id`) REFERENCES `event_management` (`event_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_feedback_user` FOREIGN KEY (`user_id`) REFERENCES `user_master` (`user_master_id`) ON DELETE CASCADE;

--
-- Constraints for table `join_event`
--
ALTER TABLE `join_event`
  ADD CONSTRAINT `event_id` FOREIGN KEY (`event_id`) REFERENCES `event_management` (`event_id`),
  ADD CONSTRAINT `payment_id` FOREIGN KEY (`payment_id`) REFERENCES `payment_details` (`id`),
  ADD CONSTRAINT `user_id` FOREIGN KEY (`user_id`) REFERENCES `user_master` (`user_master_id`);

--
-- Constraints for table `mentor_details`
--
ALTER TABLE `mentor_details`
  ADD CONSTRAINT `fk_mentor_sport` FOREIGN KEY (`master_sport_id`) REFERENCES `master_sports` (`mater_sports_id`);

--
-- Constraints for table `trening`
--
ALTER TABLE `trening`
  ADD CONSTRAINT `fk_trening_ground` FOREIGN KEY (`ground_id`) REFERENCES `master_ground` (`master_ground_id`),
  ADD CONSTRAINT `fk_trening_mentor` FOREIGN KEY (`mentor_id`) REFERENCES `mentor_details` (`mentor_id`),
  ADD CONSTRAINT `fk_trening_sport` FOREIGN KEY (`sport_id`) REFERENCES `master_sports` (`mater_sports_id`);

--
-- Constraints for table `user_details`
--
ALTER TABLE `user_details`
  ADD CONSTRAINT `fk_user_master_id` FOREIGN KEY (`user_master_id`) REFERENCES `user_master` (`user_master_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
