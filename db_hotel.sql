-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 28, 2025 at 06:43 AM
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
-- Database: `db_hotel`
--

-- --------------------------------------------------------

--
-- Table structure for table `kamar`
--

CREATE TABLE `kamar` (
  `id` int(11) NOT NULL,
  `tipe_id` int(11) NOT NULL,
  `nomor_kamar` varchar(10) NOT NULL,
  `status` enum('tersedia','dipesan','perbaikan') NOT NULL DEFAULT 'tersedia'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kamar`
--

INSERT INTO `kamar` (`id`, `tipe_id`, `nomor_kamar`, `status`) VALUES
(1, 2, '101', 'tersedia'),
(2, 6, '201', 'tersedia'),
(4, 2, '102', 'tersedia');

-- --------------------------------------------------------

--
-- Table structure for table `reservasi`
--

CREATE TABLE `reservasi` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `kamar_id` int(11) NOT NULL,
  `tgl_checkin` date NOT NULL,
  `tgl_checkout` date NOT NULL,
  `total_harga` decimal(12,2) NOT NULL,
  `status_pembayaran` enum('pending','lunas','batal') NOT NULL DEFAULT 'pending',
  `tgl_reservasi` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reservasi`
--

INSERT INTO `reservasi` (`id`, `user_id`, `kamar_id`, `tgl_checkin`, `tgl_checkout`, `total_harga`, `status_pembayaran`, `tgl_reservasi`) VALUES
(3, 4, 1, '2025-11-17', '2025-11-18', 110000.00, 'batal', '2025-11-17 23:09:01'),
(4, 4, 2, '2025-11-17', '2025-11-18', 160000.00, 'batal', '2025-11-17 23:38:48'),
(5, 4, 1, '2025-11-18', '2025-11-20', 220000.00, 'pending', '2025-11-18 12:14:31'),
(6, 32, 1, '2025-11-29', '2025-11-30', 110000.00, 'batal', '2025-11-18 19:31:49'),
(7, 4, 2, '2025-12-01', '2025-12-03', 300000.00, 'pending', '2025-11-26 11:32:08'),
(8, 32, 2, '2025-12-04', '2025-12-05', 150000.00, 'batal', '2025-11-26 11:33:09'),
(9, 4, 1, '2025-12-04', '2025-12-05', 110000.00, 'pending', '2025-11-28 11:44:28'),
(10, 4, 1, '2025-11-28', '2025-11-29', 110000.00, 'pending', '2025-11-28 11:47:15'),
(11, 38, 2, '2025-11-28', '2025-11-29', 150000.00, 'pending', '2025-11-28 12:05:56'),
(12, 38, 4, '2025-11-28', '2025-11-29', 110000.00, 'pending', '2025-11-28 12:42:00');

-- --------------------------------------------------------

--
-- Table structure for table `tipe_kamar`
--

CREATE TABLE `tipe_kamar` (
  `id` int(11) NOT NULL,
  `nama_tipe` varchar(50) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `harga_per_malam` decimal(10,2) NOT NULL,
  `foto` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tipe_kamar`
--

INSERT INTO `tipe_kamar` (`id`, `nama_tipe`, `deskripsi`, `harga_per_malam`, `foto`) VALUES
(2, 'Standard Room', 'Fasilitas Standard, seperti tempat tidur, AC, TV, perlengkapan mandi, dan air minum.', 110000.00, '1763386487-691b247797755.jpg'),
(6, 'Deluxe Room', 'Ruangkan lebih luas dan memiliki fasilitas, seperti tempat tidur, AC, TV, perlengkapan mandi, dan air minum.', 150000.00, '1763387348-691b27d4ecbf4.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','tamu') NOT NULL DEFAULT 'tamu',
  `verification_code` varchar(10) DEFAULT NULL,
  `is_verified` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama_lengkap`, `email`, `password`, `role`, `verification_code`, `is_verified`) VALUES
(4, 'tamu', 'tamu@gmail.com', '$2y$10$HGs68jztVhQwe0CkA4tsZOYPfL9.NwToW8OAZc8JZzRdvFwbFoFLa', 'tamu', NULL, 0),
(6, 'admin', 'admin@gmail.com', '$2y$10$bfyhPcbv4cuPZtzKMROpVOYhFiXmXXNvtBcS7eImeakboxI9boU/S', 'admin', NULL, 0),
(32, 'Max1st', 'max1sttttt@gmail.com', '$2y$10$1YtW7k/rWma1n1a9cIeHwenXaPZBSDoEVxd98BIL/WWAt5utd7uOq', 'tamu', '887490', 0),
(38, 'Elloc', 'elloc@gmail.com', '$2y$10$uIoy1oz21pTJankM/dfd1unhUoo2ZZSlqCa3Kg/PdDdKegVQ1UuMe', 'tamu', NULL, 1),
(39, 'Max', 'max@gmail.com', '$2y$10$EzPIENFHaXvzYxL8T5yyy.bQ4XuI6JVdl0tApby8m0yHuAT5VzsbK', 'admin', NULL, 1);

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_detail_reservasi`
-- (See below for the actual view)
--
CREATE TABLE `v_detail_reservasi` (
`reservasi_id` int(11)
,`tgl_reservasi` datetime
,`tgl_checkin` date
,`tgl_checkout` date
,`total_harga` decimal(12,2)
,`status_pembayaran` enum('pending','lunas','batal')
,`nama_tamu` varchar(100)
,`nomor_kamar` varchar(10)
,`nama_tipe` varchar(50)
);

-- --------------------------------------------------------

--
-- Structure for view `v_detail_reservasi`
--
DROP TABLE IF EXISTS `v_detail_reservasi`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_detail_reservasi`  AS SELECT `r`.`id` AS `reservasi_id`, `r`.`tgl_reservasi` AS `tgl_reservasi`, `r`.`tgl_checkin` AS `tgl_checkin`, `r`.`tgl_checkout` AS `tgl_checkout`, `r`.`total_harga` AS `total_harga`, `r`.`status_pembayaran` AS `status_pembayaran`, `u`.`nama_lengkap` AS `nama_tamu`, `k`.`nomor_kamar` AS `nomor_kamar`, `tk`.`nama_tipe` AS `nama_tipe` FROM (((`reservasi` `r` join `users` `u` on(`r`.`user_id` = `u`.`id`)) join `kamar` `k` on(`r`.`kamar_id` = `k`.`id`)) join `tipe_kamar` `tk` on(`k`.`tipe_id` = `tk`.`id`)) ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `kamar`
--
ALTER TABLE `kamar`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tipe_id` (`tipe_id`);

--
-- Indexes for table `reservasi`
--
ALTER TABLE `reservasi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `kamar_id` (`kamar_id`);

--
-- Indexes for table `tipe_kamar`
--
ALTER TABLE `tipe_kamar`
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
-- AUTO_INCREMENT for table `kamar`
--
ALTER TABLE `kamar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `reservasi`
--
ALTER TABLE `reservasi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `tipe_kamar`
--
ALTER TABLE `tipe_kamar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `kamar`
--
ALTER TABLE `kamar`
  ADD CONSTRAINT `kamar_ibfk_1` FOREIGN KEY (`tipe_id`) REFERENCES `tipe_kamar` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `reservasi`
--
ALTER TABLE `reservasi`
  ADD CONSTRAINT `reservasi_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `reservasi_ibfk_2` FOREIGN KEY (`kamar_id`) REFERENCES `kamar` (`id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
