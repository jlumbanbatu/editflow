-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 14, 2026 at 09:23 AM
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
-- Database: `db_editflow`
--

-- --------------------------------------------------------

--
-- Table structure for table `tb_paket`
--

CREATE TABLE `tb_paket` (
  `id_paket` int(11) NOT NULL,
  `nama_paket` varchar(50) NOT NULL,
  `harga` int(11) NOT NULL,
  `estimasi_hari` int(2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_paket`
--

INSERT INTO `tb_paket` (`id_paket`, `nama_paket`, `harga`, `estimasi_hari`) VALUES
(1, 'Reels / TikTok Short', 150000, 2),
(2, 'Youtube Content (10m)', 500000, 4),
(3, 'Wedding Highlight', 1500000, 7),
(4, 'Company Profile', 2000000, 5);

-- --------------------------------------------------------

--
-- Table structure for table `tb_pesanan`
--

CREATE TABLE `tb_pesanan` (
  `id_order` varchar(10) NOT NULL,
  `nama_klien` varchar(50) NOT NULL,
  `no_wa` varchar(15) NOT NULL,
  `link_bahan` text NOT NULL,
  `catatan` text DEFAULT NULL,
  `tgl_order` date NOT NULL,
  `status` enum('Pending','Proses','Revisi','Selesai') NOT NULL DEFAULT 'Pending',
  `id_paket` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_pesanan`
--

INSERT INTO `tb_pesanan` (`id_order`, `nama_klien`, `no_wa`, `link_bahan`, `catatan`, `tgl_order`, `status`, `id_paket`) VALUES
('ORD-2529', 'Jonathan Lumbanbatu', '081362031269', 'asdsadskdskdsk', 'Lagu sedih', '2026-01-13', 'Pending', 1),
('ORD-7109', 'Anta', '08112233452', 'kkskskskkss', 'Pendek aja', '2026-01-13', 'Revisi', 3),
('ORD-8821', 'Budi Santoso', '08123456789', 'drive.google.com/link1', 'Musik jangan terlalu keras', '2023-05-20', 'Selesai', 1),
('ORD-9912', 'Siti Aminah', '08987654321', 'drive.google.com/link2', 'Color grading warm', '2023-05-21', 'Proses', 2);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tb_paket`
--
ALTER TABLE `tb_paket`
  ADD PRIMARY KEY (`id_paket`);

--
-- Indexes for table `tb_pesanan`
--
ALTER TABLE `tb_pesanan`
  ADD PRIMARY KEY (`id_order`),
  ADD KEY `id_paket` (`id_paket`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tb_paket`
--
ALTER TABLE `tb_paket`
  MODIFY `id_paket` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tb_pesanan`
--
ALTER TABLE `tb_pesanan`
  ADD CONSTRAINT `tb_pesanan_ibfk_1` FOREIGN KEY (`id_paket`) REFERENCES `tb_paket` (`id_paket`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
