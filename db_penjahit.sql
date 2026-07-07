-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 01, 2026 at 04:39 AM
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
-- Database: `db_penjahit`
--

-- --------------------------------------------------------

--
-- Table structure for table `pesanan_jahit`
--

CREATE TABLE `pesanan_jahit` (
  `id` int(11) NOT NULL,
  `nama_pelanggan` varchar(100) NOT NULL,
  `jenis_pakaian` varchar(50) NOT NULL,
  `ukuran` varchar(30) NOT NULL,
  `catatan_model` text NOT NULL,
  `tanggal_selesai` date NOT NULL,
  `status_produksi` varchar(30) DEFAULT 'Antrean'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pesanan_jahit`
--

INSERT INTO `pesanan_jahit` (`id`, `nama_pelanggan`, `jenis_pakaian`, `ukuran`, `catatan_model`, `tanggal_selesai`, `status_produksi`) VALUES
(1, 'Salsa', 'gaun pesta', 'L', 'adat sunda', '2026-07-06', 'Antrean'),
(3, 'Aprilia', 'gamis', 's', 'overall', '2026-07-05', 'Antrean'),
(4, 'cantika', 'gamis', 'L', 'abaya warna merah muda', '2026-10-10', 'Antrean');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`) VALUES
(1, 'admin', 'admin123'),
(2, 'zahroh', 'zahroh123'),
(3, 'tika', 'tingting'),
(4, 'sasa', 'sassa12');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `pesanan_jahit`
--
ALTER TABLE `pesanan_jahit`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `pesanan_jahit`
--
ALTER TABLE `pesanan_jahit`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
