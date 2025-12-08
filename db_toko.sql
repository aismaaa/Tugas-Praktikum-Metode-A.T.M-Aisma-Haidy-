-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 08, 2025 at 09:54 AM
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
-- Database: `db_toko`
--

-- --------------------------------------------------------

--
-- Table structure for table `absensi_ukri`
--

CREATE TABLE `absensi_ukri` (
  `id` int(15) NOT NULL,
  `nama_mahasiswa` varchar(150) NOT NULL,
  `npm` varchar(20) NOT NULL,
  `kelas` varchar(15) NOT NULL,
  `status_kehadiran` enum('Hadir','Sakit','Izin') NOT NULL,
  `bukti_foto` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `absensi_ukri`
--

INSERT INTO `absensi_ukri` (`id`, `nama_mahasiswa`, `npm`, `kelas`, `status_kehadiran`, `bukti_foto`) VALUES
(2, 'aisma', '20241320001', 'A1', 'Hadir', '589-aisma.jpeg'),
(4, 'haidy', '20241320002', 'A1', 'Hadir', '389-haidy.jpeg'),
(5, 'putri', '20241320003', 'A1', 'Sakit', '657-putri.jpeg'),
(6, 'berry', '20241320004', 'A1', 'Izin', '597-berry.jpeg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `absensi_ukri`
--
ALTER TABLE `absensi_ukri`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `absensi_ukri`
--
ALTER TABLE `absensi_ukri`
  MODIFY `id` int(15) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
