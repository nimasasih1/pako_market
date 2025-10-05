-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Oct 05, 2025 at 11:00 PM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_koperasi`
--

-- --------------------------------------------------------

--
-- Table structure for table `barang`
--

CREATE TABLE `barang` (
  `kode_barang` varchar(10) NOT NULL,
  `nama_barang` varchar(100) NOT NULL,
  `harga` int NOT NULL,
  `stok` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `barang`
--

INSERT INTO `barang` (`kode_barang`, `nama_barang`, `harga`, `stok`) VALUES
('BRG01', 'Ban', 1500000, 8),
('BRG03', 'Pelek Steel', 125000, 1),
('BRG04', 'm n', 900000000, 1),
('BRG05', 'huhuy', 5000000, 3),
('BRG07', 'huh', 900000000, 2),
('BRG08', 'tiyu', 2000, 6),
('BRG09', 'huh', 900000000, 13),
('BRG10', 'tiyu', 10000000, 9),
('BRG11', 'miyu', 200000, 6);

-- --------------------------------------------------------

--
-- Table structure for table `transaksi`
--

CREATE TABLE `transaksi` (
  `id_transaksi` int NOT NULL,
  `tanggal_transaksi` date NOT NULL,
  `kode_barang` varchar(10) DEFAULT NULL,
  `username` varchar(50) DEFAULT NULL,
  `qty` int NOT NULL,
  `harga` decimal(15,2) NOT NULL,
  `subtotal` decimal(15,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `transaksi`
--

INSERT INTO `transaksi` (`id_transaksi`, `tanggal_transaksi`, `kode_barang`, `username`, `qty`, `harga`, `subtotal`) VALUES
(1, '2024-05-23', 'BRG01', 'anggota1', 1, '0.00', '0.00'),
(8, '2025-09-22', 'BRG04', NULL, 4, '900000000.00', '3600000000.00'),
(9, '2025-09-22', 'BRG03', NULL, 8, '125000.00', '1000000.00'),
(10, '2025-09-22', 'BRG04', NULL, 8, '900000000.00', '7200000000.00'),
(11, '2025-09-22', 'BRG04', NULL, 2, '900000000.00', '1800000000.00'),
(12, '2025-09-22', 'BRG05', NULL, 4, '5000000.00', '20000000.00'),
(17, '2025-09-22', 'BRG07', 'admin', 2, '900000000.00', '1800000000.00'),
(19, '2025-09-23', 'BRG09', 'admin', 1, '900000000.00', '900000000.00'),
(23, '2025-09-23', 'BRG08', NULL, 1, '2000.00', '2000.00'),
(24, '2025-09-23', 'BRG07', 'kasir', 1, '900000000.00', '900000000.00'),
(25, '2025-09-23', 'BRG09', 'kasir', 1, '900000000.00', '810000000.00'),
(26, '2025-09-23', 'BRG10', 'anggota2', 1, '10000000.00', '9000000.00'),
(27, '2025-09-24', 'BRG10', 'admin', 7, '10000000.00', '63000000.00'),
(28, '2025-09-24', 'BRG09', 'anggota2', 2, '900000000.00', '1620000000.00'),
(30, '2025-09-24', 'BRG11', 'admin', 4, '200000.00', '800000.00'),
(31, '2025-09-24', 'BRG01', 'admin', 1, '150000.00', '150000.00'),
(32, '2025-09-24', 'BRG09', 'kasir', 1, '900000000.00', '810000000.00'),
(33, '2025-10-05', 'BRG07', 'mini', 2, '900000000.00', '1620000000.00'),
(34, '2025-10-05', 'BRG09', 'admin', 7, '900000000.00', '5670000000.00');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `username` varchar(50) NOT NULL,
  `akses` varchar(20) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`username`, `akses`, `password`) VALUES
('admin', 'admin', '$2y$10$L4g6Zw1oJAbUaHOzEhCfD.d4UegviSko5TDmcHNZq2QuDpNXirHBu'),
('anggota1', 'anggota', '$2y$10$L4g6Zw1oJAbUaHOzEhCfD.d4UegviSko5TDmcHNZq2QuDpNXirHBu'),
('anggota2', 'anggota', '$2y$10$L4g6Zw1oJAbUaHOzEhCfD.d4UegviSko5TDmcHNZq2QuDpNXirHBu'),
('kasir', 'kasir', '8d969eef6ecad3c29a3a629280e686cf0c3f5d5a86aff3ca12020c923adc6c92'),
('mini', 'kasir', '$2a$12$q0XQkArhnLbaVpoInS1QVexrP07/2D/R7e8Qp1w3DLtemsxUpPhRe');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `barang`
--
ALTER TABLE `barang`
  ADD PRIMARY KEY (`kode_barang`);

--
-- Indexes for table `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`id_transaksi`),
  ADD KEY `kode_barang` (`kode_barang`),
  ADD KEY `fk_transaksi_user` (`username`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `transaksi`
--
ALTER TABLE `transaksi`
  MODIFY `id_transaksi` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `transaksi`
--
ALTER TABLE `transaksi`
  ADD CONSTRAINT `fk_transaksi_user` FOREIGN KEY (`username`) REFERENCES `user` (`username`) ON DELETE SET NULL,
  ADD CONSTRAINT `transaksi_ibfk_1` FOREIGN KEY (`kode_barang`) REFERENCES `barang` (`kode_barang`),
  ADD CONSTRAINT `transaksi_ibfk_2` FOREIGN KEY (`username`) REFERENCES `user` (`username`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
