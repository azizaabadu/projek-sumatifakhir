-- phpMyAdmin SQL Dump
-- version 6.0.0-dev+20250905.4c34850c0b
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 22, 2025 at 03:04 AM
-- Server version: 8.4.3
-- PHP Version: 8.4.5

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `alor_tourism`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password`, `full_name`, `created_at`) VALUES
(1, 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', '2025-11-18 06:16:54');

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int NOT NULL,
  `user_id` int DEFAULT NULL,
  `item_type` enum('transport','stay') NOT NULL,
  `item_id` int NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `status` enum('pending','confirmed','completed','cancelled') DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `user_id`, `item_type`, `item_id`, `start_date`, `end_date`, `total_price`, `status`, `created_at`) VALUES
(1, 1, 'stay', 4, '2025-11-20', '2025-11-21', 700000.00, 'completed', '2025-11-20 00:11:58'),
(2, 6, 'stay', 2, '2025-11-21', '2025-11-25', 3250000.00, 'completed', '2025-11-21 13:21:52'),
(3, 6, 'transport', 1, '2025-11-21', '2025-11-29', 675000.00, 'completed', '2025-11-21 13:22:21');

-- --------------------------------------------------------

--
-- Table structure for table `discover_items`
--

CREATE TABLE `discover_items` (
  `id` int NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `image` varchar(255) NOT NULL,
  `category` varchar(100) NOT NULL,
  `meta_tags` varchar(255) DEFAULT NULL,
  `featured` tinyint(1) DEFAULT '0',
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `discover_items`
--

INSERT INTO `discover_items` (`id`, `title`, `description`, `image`, `category`, `meta_tags`, `featured`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Gunung Sirung', 'Gunung berapi aktif yang terletak di Pulau Pantar, Kabupaten Alor, Nusa Tenggara Timur (NTT). Gunung ini menawarkan pemandangan alam yang spektakuler dan menjadi daya tarik bagi para pendaki dan wisatawan.', 'gunung-sirung.jpg', 'Nature', 'hiking,photography', 1, 'active', '2025-11-20 01:00:35', '2025-11-20 01:00:35'),
(2, 'Dugong di Alor', 'Dugong di Alor, khususnya yang bernama Navar, merupakan daya tarik wisata unik dan ikonik di kabupaten Alor. Dugong adalah mamalia laut yang dilindungi dan menjadi satu-satunya yang tersisa di Alor.', 'dugong-alor.jpg', 'Marine', 'snorkeling,wildlife', 1, 'active', '2025-11-20 01:00:35', '2025-11-20 01:00:35'),
(3, 'Desa Traditional', 'Desa traditional di Alor adalah cagar budaya dengan tari, syair, dan artefak tradisional masyarakat Alor. Nama Traditional berarti juga pembatas tanpa batas, bertujuan untuk melestarikan warisan budaya yang hidup.', 'desa-takpala.jpeg', 'Culture', 'cultural,traditional', 1, 'active', '2025-11-20 01:00:35', '2025-11-20 01:00:35'),
(4, 'Taman Laut Pantar di Alor', 'SALAH satu objek wisata Alor yang cocok untuk Toppers penggemar diving adalah Taman Laut Pantar. Taman Laut yang terletak di Selat antara Pulau Pantar dan Pulau Alor ini merupakan salah satu taman laut terindah yang ada di Indonesia. Letak persisnya berada di wilayah Kabupaten Alor, Provinsi Nusa Tenggara Timur (NTT).', '1763731101_taman laut.webp', 'Beach', 'Taman Laut', 1, 'active', '2025-11-21 13:18:21', '2025-11-21 13:18:21');

-- --------------------------------------------------------

--
-- Table structure for table `gallery_items`
--

CREATE TABLE `gallery_items` (
  `id` int NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text,
  `image` varchar(255) NOT NULL,
  `category` varchar(100) DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `gallery_items`
--

INSERT INTO `gallery_items` (`id`, `title`, `description`, `image`, `category`, `status`, `created_at`) VALUES
(1, 'Alor Natural Beauty', 'Stunning landscapes that will take your breath away', 'gallery1.webp', 'Landscape', 'active', '2025-11-20 01:00:35'),
(2, 'takpala', 'takpala adaat yg masih ada sampi skerang', 'gallery2.webp', 'traditional', 'active', '2025-11-20 01:00:35'),
(4, 'Dugong', 'perairan Teluk Kabola dan Pantai Mali', 'gallery4.jpg', 'Beach', 'active', '2025-11-20 01:00:35'),
(5, 'Batu putih beach', 'terletek di desa batu puti', '1763642442_batu putih 3.jpg', 'Beach', 'active', '2025-11-20 12:40:42'),
(6, 'sebanjar beach', 'Pantai Sebanjar berada di Desa Alor Besar, Kecamatan Alor Barat Laut, Kabupaten Alor', '1763688091_sbanjar 2.jpg', 'Beach', 'active', '2025-11-21 01:21:31'),
(7, 'batu putih', '', '1763731576_batu putih.jpg', 'Beach', 'active', '2025-11-21 13:26:16'),
(8, 'Bukit bedoe {hulnani}', '', '1763731768_bukit bedoe.jpg', 'Adventure', 'active', '2025-11-21 13:29:28');

-- --------------------------------------------------------

--
-- Table structure for table `stay`
--

CREATE TABLE `stay` (
  `id` int NOT NULL,
  `name` varchar(100) NOT NULL,
  `type` enum('hotel','homestay','resort') NOT NULL,
  `price_per_night` decimal(10,2) NOT NULL,
  `location` varchar(255) DEFAULT NULL,
  `description` text,
  `image` varchar(255) DEFAULT NULL,
  `available` tinyint(1) DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `stay`
--

INSERT INTO `stay` (`id`, `name`, `type`, `price_per_night`, `location`, `description`, `image`, `available`) VALUES
(1, 'Alami Alor Dive & Snorkel Resort', 'resort', 450000.00, 'Desa Wolwal, Wolwal, Kec. Alor Barat Daya, Kabupaten Alor, Nusa Tenggara Tim', 'Resort dengan pemandangan pantai langsung', '69205ecaa288b.jpeg', 1),
(2, 'Homestay Tradisional alor', 'homestay', 650000.00, 'Alor Kecil, Alor Bar. Laut Alor East Nusa Tenggara 85851 Indonesia', 'Bungalow sederhana dan sederhana, tapi bersih dan nyaman. Bagian terbaik dari bungalow mungkin adalah pemandangan dari balkon', '6920600aed55a.jpg', 1),
(3, 'Hotel Marina', 'hotel', 300000.00, 'Kota Alor', 'Hotel nyaman di pusat kota', NULL, 1),
(4, 'Tamala Homestay', 'homestay', 350000.00, 'Jl. Banteng, Kalabahi Tim., Kec. Tlk. Mutiara, Kabupaten Alor, Nusa Tenggara Tim. 85811•0812-3721-0210', 'Terletak hanya 22 menit dari bandara, Tamala Homestay juga menawarkan kemudahan akses bagi para tamu yang ingin menjelajahi keindahan Pulau Alor', '691e59ebc8f0c.jpg', 1);

-- --------------------------------------------------------

--
-- Table structure for table `transport`
--

CREATE TABLE `transport` (
  `id` int NOT NULL,
  `name` varchar(100) NOT NULL,
  `type` enum('motor','boat','car') NOT NULL,
  `price_per_day` decimal(10,2) NOT NULL,
  `description` text,
  `image` varchar(255) DEFAULT NULL,
  `available` tinyint(1) DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `transport`
--

INSERT INTO `transport` (`id`, `name`, `type`, `price_per_day`, `description`, `image`, `available`) VALUES
(1, 'Honda Beat', 'motor', 75000.00, 'Motor matic cocok untuk jelajah Alor', '69205dc63f4fd.jpg', 1),
(2, 'Yamaha NMAX', 'motor', 120000.00, 'Motor matic premium nyaman untuk perjalanan jauh', '69205de771dfd.jpg', 1),
(3, 'Boat 6 Seat', 'boat', 350000.00, 'Boat untuk trip pulau-pulau sekitar Alor', '69205da140105.jpg', 1);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `email`, `password`, `full_name`, `phone`, `created_at`) VALUES
(1, 'afifah@gmail.com', '$2y$12$dFqxgH5J2dl9GFeXtoQBjOLjQdJqUcS50LQ/j/Fo.dUC6gWxV3P12', 'afifah', '081245367483', '2025-11-18 12:57:06'),
(6, 'azizahony5@gmail.com', '$2y$12$61SzwF/JAbXAK9UlX4K6WuwlKGYiRZNOlBgNU8MFLubsmdyjf8ad6', 'ziza', '08457896453454', '2025-11-21 13:21:18');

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
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `discover_items`
--
ALTER TABLE `discover_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `gallery_items`
--
ALTER TABLE `gallery_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `stay`
--
ALTER TABLE `stay`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transport`
--
ALTER TABLE `transport`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `discover_items`
--
ALTER TABLE `discover_items`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `gallery_items`
--
ALTER TABLE `gallery_items`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `stay`
--
ALTER TABLE `stay`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `transport`
--
ALTER TABLE `transport`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
