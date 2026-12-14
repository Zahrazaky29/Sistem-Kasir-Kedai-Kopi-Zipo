-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 14, 2026 at 10:19 AM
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
-- Database: `kasir_kedai_kopi`
--

-- --------------------------------------------------------

--
-- Table structure for table `transaksi`
--

CREATE TABLE `transaksi` (
  `id` int(11) NOT NULL,
  `id_transaksi` varchar(50) DEFAULT NULL,
  `tanggal` datetime DEFAULT NULL,
  `nama_pelanggan` varchar(100) DEFAULT NULL,
  `pesanan` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`pesanan`)),
  `subtotal` decimal(12,2) DEFAULT NULL,
  `total_bayar` decimal(12,2) DEFAULT NULL,
  `metode_pembayaran` varchar(50) DEFAULT NULL,
  `uang_dibayar` decimal(12,2) DEFAULT NULL,
  `kembalian` decimal(12,2) DEFAULT NULL,
  `status` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transaksi`
--

INSERT INTO `transaksi` (`id`, `id_transaksi`, `tanggal`, `nama_pelanggan`, `pesanan`, `subtotal`, `total_bayar`, `metode_pembayaran`, `uang_dibayar`, `kembalian`, `status`) VALUES
(1, 'TRX-20261214100023', '2026-12-14 10:00:23', 'asdfgjkl', '[{\"nama_menu\":\"Butterscotch\",\"kategori\":\"Kopi\",\"varian\":\"Large\",\"harga_satuan\":27000,\"jumlah\":3,\"subtotal\":81000}]', 81000.00, 81000.00, 'Tunai', 100000.00, 19000.00, 'LUNAS'),
(2, 'TRX-20261214100325', '2026-12-14 10:03:25', 'qwedfgbn', '[{\"nama_menu\":\"Matcha Latte\",\"kategori\":\"NonCoffee\",\"varian\":\"Large\",\"harga_satuan\":27000,\"jumlah\":5,\"subtotal\":135000}]', 135000.00, 135000.00, 'QRIS', 135000.00, 0.00, 'LUNAS');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `transaksi`
--
ALTER TABLE `transaksi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
