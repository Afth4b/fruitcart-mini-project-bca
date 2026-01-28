-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 06, 2025 at 03:12 AM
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
-- Database: `fruitcart`
--

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `customer_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `mobile_number` varchar(15) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `status` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`customer_id`, `name`, `email`, `mobile_number`, `password`, `created_at`, `status`) VALUES
(101, 'Aafthab', 'afthab@gmail.com', '8129232709', '$2y$10$wbxvGhHVyohJfM60cdMw7eixJ/Wyve3SOJcJokdD6aLeG1ovV2tu6', '2024-12-26 13:31:45', 1),
(102, 'Ismail ', 'ismail365@gmail.com', '98546295', '$2y$10$dvv2bpY3t/SoQ9xays0p7eDnAsgLssOCC4mOnR9dLIOKCtmwr.YM2', '2024-12-26 13:32:08', 1),
(103, 'rajeena', 'rajeena@gmail.com', '9400809418', '$2y$10$.F8xRlxAyUPKsCb4AHvcr.Vy6FIiN.d8CElPe7fCHG5aWfG6ld3Sm', '2024-12-26 13:32:23', 1),
(104, 'fabin paul francis', 'fabin@gmail.com', '8089751654', '$2y$10$VMUm50YQc3rBCsaYGw.UKumBnXHHI3VsOHFbRZMUjaKm2BJg3CaHq', '2024-12-26 19:19:12', 1),
(105, 'Ahmed Thanveer', 'thanveer@gmail.com', '7561876012', '$2y$10$lG2h1tc9485weS5.tJTbouO9aaXHRVnB730oaF5X4jC5md9Te5s0O', '2024-12-28 08:11:49', 1),
(106, 'Neha amutha', 'nehaamutha@gmail.com', '9778193617', '$2y$10$6aa5GpASCUIUdIN9KVI/fe2sVXAW/DK0kdBv8P3UYQvChqCfIzjye', '2025-01-03 14:59:42', 1),
(107, 'kadeeja', 'kadeeja@gmail.com', '8192923838', '$2y$10$q31sXurO2SfSzVgjRyBqnunLfgkvDElIxTajNr2kVX3PGiT94OsBm', '2025-01-04 20:15:02', 1),
(108, 'aslam', 'aslam@gmail.com', '9456659823', '$2y$10$/y22MDQwlUKlblHUHefDau8gaKsdBI6ye6OOaRyqVTuiJORnrlRmu', '2025-01-04 21:00:52', 1);

-- --------------------------------------------------------

--
-- Table structure for table `customer_cart`
--

CREATE TABLE `customer_cart` (
  `cart_id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `quantity` int(11) NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `status` enum('Pending','Submitted') DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customer_cart`
--

INSERT INTO `customer_cart` (`cart_id`, `customer_id`, `product_id`, `product_name`, `quantity`, `total_price`, `status`) VALUES
(1, 101, 1004, 'Banana', 1, 30.00, 'Submitted'),
(2, 101, 1001, 'avocado', 2, 400.00, 'Submitted'),
(3, 101, 1004, 'Banana', 3, 90.00, 'Submitted'),
(4, 102, 1002, 'Guava', 3, 300.00, ''),
(5, 103, 1004, 'Banana', 3, 90.00, 'Submitted'),
(6, 103, 1000, 'Pear', 1, 180.00, 'Submitted'),
(7, 102, 1009, 'Citrus', 3, 540.00, ''),
(8, 102, 1010, 'Papaya', 4, 160.00, ''),
(10, 104, 1004, 'Banana', 1, 30.00, 'Submitted'),
(11, 104, 1004, 'Banana', 3, 90.00, 'Submitted'),
(12, 104, 1005, 'Green Apple', 5, 450.00, 'Submitted'),
(13, 101, 1002, 'Guava', 2, 200.00, 'Submitted'),
(14, 101, 1003, 'Plums', 4, 600.00, 'Submitted'),
(15, 105, 1000, 'Pear', 2, 360.00, 'Submitted'),
(16, 105, 1001, 'avocado', 2, 400.00, 'Submitted'),
(17, 105, 1002, 'Guava', 2, 200.00, 'Submitted'),
(18, 104, 1004, 'Banana', 2, 60.00, 'Submitted'),
(19, 104, 1003, 'Plums', 2, 300.00, 'Submitted'),
(20, 103, 1004, 'Banana', 2, 60.00, 'Submitted'),
(21, 103, 1015, 'orange', 3, 210.00, 'Submitted'),
(22, 103, 1025, 'Mangosteen', 1, 400.00, 'Submitted'),
(23, 101, 1005, 'Green Apple', 2, 300.00, 'Submitted'),
(24, 101, 1007, 'pineapple', 1, 80.00, 'Submitted'),
(25, 106, 1001, 'avocado', 1, 200.00, 'Submitted'),
(26, 106, 1010, 'Papaya', 2, 40.00, 'Submitted'),
(27, 106, 1021, 'passion fruit', 3, 600.00, 'Submitted'),
(28, 107, 1001, 'avocado', 2, 400.00, 'Submitted'),
(29, 107, 1002, 'Guava', 2, 200.00, 'Submitted'),
(30, 108, 1003, 'Plums', 10, 1575.00, 'Submitted'),
(31, 108, 1004, 'Banana', 3, 90.00, 'Submitted'),
(32, 105, 1003, 'Plums', 2, 300.00, 'Submitted'),
(33, 105, 1004, 'Banana', 1, 30.00, 'Submitted');

-- --------------------------------------------------------

--
-- Table structure for table `employees`
--

CREATE TABLE `employees` (
  `employee_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `hire_date` datetime DEFAULT current_timestamp(),
  `status` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `employees`
--

INSERT INTO `employees` (`employee_id`, `name`, `username`, `password`, `hire_date`, `status`) VALUES
(1000, 'afnas rafi', 'afnas', '$2y$10$V89d/PcKZ6V5xdg.cFmHO.KPkTI5rmIbPZvmaidU8YyHDVgD3CqW2', '2024-12-26 13:17:51', 1),
(1001, 'sidhiq k', 'sidhiq', '$2y$10$UXdcZtjvKHOeyDVoiR1wDOExcfP4O7.CCjUazWc6SgH4SCLSqg2J2', '2024-12-26 13:18:09', 1),
(1002, 'Ismail k a', 'ismail', '$2y$10$.t8b4Tt1pD0LOwsi2ups/OelnW6iYNs2orDXFmrsusfD3CzukAgJK', '2024-12-26 13:18:20', 1),
(1003, 'Afthab', 'afthab', '$2y$10$iP6RpZeabUwtaFdZPfC9neD8LgzBwFOmXoraiOi52i4oPX5KF.1ai', '2024-12-26 13:18:36', 1),
(1004, 'mohd salman', 'salman', '$2y$10$dORe9L3lt3YwdTXhn7QC5Ovc38inEdy3XlC0kKDQxiqRNfTy4/siC', '2025-01-04 20:13:57', 1);

-- --------------------------------------------------------

--
-- Table structure for table `owners`
--

CREATE TABLE `owners` (
  `owner_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `owners`
--

INSERT INTO `owners` (`owner_id`, `name`, `username`, `password`) VALUES
(1000, 'admin', 'admin', '$2y$10$ReT9mZrC0ECws72c.1FEPehUK/H/nYUj4GNmIHp8LtN.boUg8ueyu');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `product_id` int(11) NOT NULL,
  `product_name` varchar(100) NOT NULL,
  `price_per_kg` decimal(10,2) NOT NULL,
  `quantity_in_stock` int(11) NOT NULL,
  `low_stock_threshold` int(11) DEFAULT NULL,
  `img` varchar(255) DEFAULT NULL,
  `status` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`product_id`, `product_name`, `price_per_kg`, `quantity_in_stock`, `low_stock_threshold`, `img`, `status`) VALUES
(1000, 'Pear', 180.00, 36, 5, 'uploads/#38 IT WAS FRUITFUL BEING AN ILLUSTRATOR – PART 1 (1).jpg', 0),
(1001, 'avocado', 200.00, 110, 5, 'uploads/11 Health Benefits Of Avocados, Nutrition, And Side Effects.jpg', 1),
(1002, 'Guava', 100.00, 2, 20, 'uploads/46 Of The World’s Weirdest Fruits And Vegetables (1).jpg', 1),
(1003, 'Plums', 150.00, 34, 1, 'uploads/Automatic Date Pitting Machine, Top Fruit Pitting Machine Supplier.jpg', 1),
(1004, 'Banana', 30.00, 96, 10, 'uploads/Bananas.jpg', 1),
(1005, 'Green Apple', 150.00, 62, 5, 'uploads/download (1).jpg', 1),
(1006, 'strawberry', 120.00, 16, 1, 'uploads/Feed your face.jpg', 0),
(1007, 'pineapple', 80.00, 498, 20, 'uploads/pineapple-fruit.jpg', 1),
(1008, 'Apple', 150.00, 100, 3, 'uploads/—Pngtree—fresh apple fruit red_13344485.png', 1),
(1009, 'Citrus', 180.00, 150, 3, 'uploads/Top Foods to Help Lower Cholesterol.jpg', 1),
(1010, 'Papaya', 40.00, 244, 10, 'uploads/Yellow Papaya PNG Images (Transparent HD Photo Clipart) (1).jpg', 1),
(1011, 'Sweet Corn', 150.00, 2, 10, 'uploads/download (6).jpg', 1),
(1012, 'Mango', 150.00, 10, 20, 'uploads/download (5).jpg', 1),
(1013, 'Watermelon', 25.00, 150, 50, 'uploads/How to Cut a Watermelon (the Easy Way!).jpg', 1),
(1014, 'pomegranate', 160.00, 100, 3, 'uploads/Pomegranate Seed Oil.png', 1),
(1015, 'orange', 70.00, 497, 10, 'uploads/Ingredients _ StyleCraze.jpeg', 1),
(1016, 'Lychee', 180.00, 50, 2, 'uploads/Premium Photo _ Lychee isolated on white with clipping path.jpeg', 1),
(1017, 'dragon fruit', 200.00, 30, 2, 'uploads/Sweet Fruits Vector Hd PNG Images, Sweet Dragon Fruit, Delicious, Tasty, Red PNG Image For Free Download.jpg', 1),
(1018, 'raspberries', 400.00, 30, 1, 'uploads/Rezepte _ Ideen und Inspirationen _ Tupperware.jpeg', 1),
(1019, 'blueberries', 500.00, 6, 1, 'uploads/How to Grow Blueberries In a Pot or in Your Garden.jpeg', 1),
(1020, 'Mulberries', 150.00, 10, 1, 'uploads/Isolated Mulberry on White Background _ Premium AI-generated image.jpeg', 1),
(1021, 'passion fruit', 200.00, 47, 3, 'uploads/passion fruit.jpeg', 1),
(1022, 'jackfruit', 150.00, 1500, 20, 'uploads/jack fruit.jpeg', 1),
(1023, 'star fruit', 100.00, 20, 2, 'uploads/star fruit.jpeg', 1),
(1024, 'Rambutan', 250.00, 120, 4, 'uploads/Rambutan.jpeg', 1),
(1025, 'Mangosteen', 400.00, 29, 1, 'uploads/mangosteen.jpeg', 1),
(1026, 'Sweet Tamarind', 150.00, 30, 1, 'uploads/tamarind.jpeg', 1),
(1027, 'custard apple', 230.00, 100, 10, 'uploads/Custard Apple 1 unit.jpeg', 1);

-- --------------------------------------------------------

--
-- Table structure for table `sales`
--

CREATE TABLE `sales` (
  `sale_id` int(11) NOT NULL,
  `employee_id` int(11) DEFAULT NULL,
  `customer_name` varchar(100) DEFAULT NULL,
  `mobile_number` varchar(15) DEFAULT NULL,
  `sale_date` date DEFAULT curdate(),
  `total_amount` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sales`
--

INSERT INTO `sales` (`sale_id`, `employee_id`, `customer_name`, `mobile_number`, `sale_date`, `total_amount`) VALUES
(1, 1003, 'surumi', '8129756618', '2024-12-26', 470.00),
(2, 1003, 'Aafthab', '8129232709', '2024-12-26', 30.00),
(3, 1003, 'Aafthab', '8129232709', '2024-12-26', 430.00),
(4, 1003, 'Aafthab', '8129232709', '2024-12-26', 90.00),
(5, 1003, 'Ismail ', '98546295', '2024-12-26', 300.00),
(6, 1003, 'rajeena', '9400809418', '2024-12-26', 90.00),
(7, 1001, 'rajeena', '9400809418', '2024-12-26', 270.00),
(8, 1002, 'fabin paul francis', '9856324520', '2024-12-26', 1000.00),
(9, 1002, 'fabin paul francis', '8089751654', '2024-12-26', 120.00),
(10, 1002, 'fabin paul francis', '8089751654', '2024-12-26', 570.00),
(11, 1000, 'godvin', '9632587410', '2024-12-27', 300.00),
(12, 1000, 'Aafthab', '8129232709', '2024-12-27', 1320.00),
(13, 1001, 'samad', '9072821212', '2024-12-27', 150.00),
(14, 1001, 'samad', '9072821212', '2024-12-27', 150.00),
(15, 1002, 'Ahmed Thanveer', '7561876012', '2024-12-28', 960.00),
(16, 1002, 'amreen', '7561876102', '2024-12-28', 9050.00),
(17, 1000, 'rajeena', '9400809418', '2025-01-02', 720.00),
(18, 1000, 'rajeena', '9400809418', '2025-01-02', 720.00),
(19, 1000, 'sidhiq', '6589325632', '2025-01-02', 200.00),
(20, 1000, 'thanveer', '907282121', '2025-01-02', 1000.00),
(21, 1000, 'fabin paul francis', '8089751654', '2025-01-03', 930.00),
(22, 1000, 'fabin paul francis', '8089751654', '2025-01-03', 930.00),
(23, 1000, 'fabin paul francis', '8089751654', '2025-01-03', 930.00),
(24, 1000, 'fabin paul francis', '8089751654', '2025-01-03', 930.00),
(25, 1000, 'fabin paul francis', '8089751654', '2025-01-03', 930.00),
(26, 1000, 'fabin paul francis', '8089751654', '2025-01-03', 930.00),
(27, 1000, 'fabin paul francis', '8089751654', '2025-01-03', 930.00),
(28, 1000, 'fabin paul francis', '8089751654', '2025-01-03', 930.00),
(29, 1000, 'fabin paul francis', '8089751654', '2025-01-03', 930.00),
(30, 1000, 'fabin paul francis', '8089751654', '2025-01-03', 930.00),
(31, 1002, 'rajeena', '9400809418', '2025-01-03', 940.00),
(32, 1003, 'Neha amutha', '9778193617', '2025-01-03', 840.00),
(33, 1003, 'Aafthab', '8129232709', '2025-01-03', 1700.00),
(34, 1004, 'kadeeja', '8192923838', '2025-01-04', 600.00),
(35, 1004, 'shameer', '7896768695', '2025-01-04', 800.00),
(36, 1000, 'aslam', '9456659823', '2025-01-04', 1575.00),
(37, 1000, 'aslam', '9456659823', '2025-01-04', 90.00),
(38, 1001, 'Ahmed Thanveer', '7561876012', '2025-01-06', 1290.00);

-- --------------------------------------------------------

--
-- Table structure for table `sales_details`
--

CREATE TABLE `sales_details` (
  `detail_id` int(11) NOT NULL,
  `sale_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `total_price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sales_details`
--

INSERT INTO `sales_details` (`detail_id`, `sale_id`, `product_id`, `quantity`, `total_price`) VALUES
(1, 1, 1005, 1, 150.00),
(2, 1, 1006, 2, 240.00),
(3, 1, 1007, 1, 80.00),
(4, 2, 1004, 1, 30.00),
(5, 3, 1004, 1, 30.00),
(6, 3, 1001, 2, 400.00),
(7, 4, 1004, 3, 90.00),
(8, 5, 1002, 3, 300.00),
(9, 6, 1004, 3, 90.00),
(10, 7, 1004, 3, 90.00),
(11, 7, 1000, 1, 180.00),
(12, 8, 1002, 3, 300.00),
(13, 8, 1009, 3, 540.00),
(14, 8, 1010, 4, 160.00),
(15, 9, 1004, 1, 30.00),
(16, 9, 1004, 3, 90.00),
(17, 10, 1004, 1, 30.00),
(18, 10, 1004, 3, 90.00),
(19, 10, 1005, 5, 450.00),
(20, 11, 1003, 2, 300.00),
(21, 12, 1004, 1, 30.00),
(22, 12, 1001, 2, 400.00),
(23, 12, 1004, 3, 90.00),
(24, 12, 1002, 2, 200.00),
(25, 12, 1003, 4, 600.00),
(26, 13, 1004, 5, 150.00),
(27, 14, 1004, 5, 150.00),
(28, 15, 1000, 2, 360.00),
(29, 15, 1001, 2, 400.00),
(30, 15, 1002, 2, 200.00),
(31, 16, 1002, 2, 200.00),
(32, 16, 1004, 5, 150.00),
(33, 16, 1006, 2, 240.00),
(34, 16, 1009, 47, 8460.00),
(35, 17, 1000, 4, 720.00),
(36, 18, 1000, 4, 720.00),
(37, 19, 1001, 1, 200.00),
(38, 20, 1001, 5, 1000.00),
(39, 21, 1004, 1, 30.00),
(40, 21, 1004, 3, 90.00),
(41, 21, 1005, 5, 450.00),
(42, 21, 1004, 2, 60.00),
(43, 21, 1003, 2, 300.00),
(44, 22, 1004, 1, 30.00),
(45, 22, 1004, 3, 90.00),
(46, 22, 1005, 5, 450.00),
(47, 22, 1004, 2, 60.00),
(48, 22, 1003, 2, 300.00),
(49, 23, 1004, 1, 30.00),
(50, 23, 1004, 3, 90.00),
(51, 23, 1005, 5, 450.00),
(52, 23, 1004, 2, 60.00),
(53, 23, 1003, 2, 300.00),
(54, 24, 1004, 1, 30.00),
(55, 24, 1004, 3, 90.00),
(56, 24, 1005, 5, 450.00),
(57, 24, 1004, 2, 60.00),
(58, 24, 1003, 2, 300.00),
(59, 25, 1004, 1, 30.00),
(60, 25, 1004, 3, 90.00),
(61, 25, 1005, 5, 450.00),
(62, 25, 1004, 2, 60.00),
(63, 25, 1003, 2, 300.00),
(64, 26, 1004, 1, 30.00),
(65, 26, 1004, 3, 90.00),
(66, 26, 1005, 5, 450.00),
(67, 26, 1004, 2, 60.00),
(68, 26, 1003, 2, 300.00),
(69, 27, 1004, 1, 30.00),
(70, 27, 1004, 3, 90.00),
(71, 27, 1005, 5, 450.00),
(72, 27, 1004, 2, 60.00),
(73, 27, 1003, 2, 300.00),
(74, 28, 1004, 1, 30.00),
(75, 28, 1004, 3, 90.00),
(76, 28, 1005, 5, 450.00),
(77, 28, 1004, 2, 60.00),
(78, 28, 1003, 2, 300.00),
(79, 29, 1004, 1, 30.00),
(80, 29, 1004, 3, 90.00),
(81, 29, 1005, 5, 450.00),
(82, 29, 1004, 2, 60.00),
(83, 29, 1003, 2, 300.00),
(84, 30, 1004, 1, 30.00),
(85, 30, 1004, 3, 90.00),
(86, 30, 1005, 5, 450.00),
(87, 30, 1004, 2, 60.00),
(88, 30, 1003, 2, 300.00),
(89, 31, 1004, 3, 90.00),
(90, 31, 1000, 1, 180.00),
(91, 31, 1004, 2, 60.00),
(92, 31, 1015, 3, 210.00),
(93, 31, 1025, 1, 400.00),
(94, 32, 1001, 1, 200.00),
(95, 32, 1010, 2, 40.00),
(96, 32, 1021, 3, 600.00),
(97, 33, 1004, 1, 30.00),
(98, 33, 1001, 2, 400.00),
(99, 33, 1004, 3, 90.00),
(100, 33, 1002, 2, 200.00),
(101, 33, 1003, 4, 600.00),
(102, 33, 1005, 2, 300.00),
(103, 33, 1007, 1, 80.00),
(104, 34, 1001, 2, 400.00),
(105, 34, 1002, 2, 200.00),
(106, 35, 1002, 2, 200.00),
(107, 35, 1003, 4, 600.00),
(108, 36, 1003, 10, 1575.00),
(109, 37, 1004, 3, 90.00),
(110, 38, 1000, 2, 360.00),
(111, 38, 1001, 2, 400.00),
(112, 38, 1002, 2, 200.00),
(113, 38, 1003, 2, 300.00),
(114, 38, 1004, 1, 30.00);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`customer_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `customer_cart`
--
ALTER TABLE `customer_cart`
  ADD PRIMARY KEY (`cart_id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `employees`
--
ALTER TABLE `employees`
  ADD PRIMARY KEY (`employee_id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `owners`
--
ALTER TABLE `owners`
  ADD PRIMARY KEY (`owner_id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`product_id`);

--
-- Indexes for table `sales`
--
ALTER TABLE `sales`
  ADD PRIMARY KEY (`sale_id`),
  ADD KEY `employee_id` (`employee_id`);

--
-- Indexes for table `sales_details`
--
ALTER TABLE `sales_details`
  ADD PRIMARY KEY (`detail_id`),
  ADD KEY `sale_id` (`sale_id`),
  ADD KEY `product_id` (`product_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `customer_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=109;

--
-- AUTO_INCREMENT for table `customer_cart`
--
ALTER TABLE `customer_cart`
  MODIFY `cart_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `employees`
--
ALTER TABLE `employees`
  MODIFY `employee_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1005;

--
-- AUTO_INCREMENT for table `owners`
--
ALTER TABLE `owners`
  MODIFY `owner_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1001;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1028;

--
-- AUTO_INCREMENT for table `sales`
--
ALTER TABLE `sales`
  MODIFY `sale_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `sales_details`
--
ALTER TABLE `sales_details`
  MODIFY `detail_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=115;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `customer_cart`
--
ALTER TABLE `customer_cart`
  ADD CONSTRAINT `customer_cart_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`customer_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `customer_cart_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON DELETE CASCADE;

--
-- Constraints for table `sales`
--
ALTER TABLE `sales`
  ADD CONSTRAINT `sales_ibfk_1` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`employee_id`) ON DELETE SET NULL;

--
-- Constraints for table `sales_details`
--
ALTER TABLE `sales_details`
  ADD CONSTRAINT `sales_details_ibfk_1` FOREIGN KEY (`sale_id`) REFERENCES `sales` (`sale_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `sales_details_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
