-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 13, 2026 at 11:09 AM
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
-- Database: `db_laundrygo`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id_admin` int NOT NULL,
  `nama_lengkap` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id_admin`, `nama_lengkap`, `username`, `password`) VALUES
(1, 'Administrator LaundryGo', 'admin', '$2y$10$hnbT610x.DeXADWLLswhjOALHA0MQ7ghD/ShRUKG7uVSIZPk9rtoO');

-- --------------------------------------------------------

--
-- Table structure for table `layanan`
--

CREATE TABLE `layanan` (
  `id_layanan` int NOT NULL,
  `nama_layanan` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `satuan` enum('Kg','Pcs') COLLATE utf8mb4_unicode_ci NOT NULL,
  `harga_standar` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `layanan`
--

INSERT INTO `layanan` (`id_layanan`, `nama_layanan`, `satuan`, `harga_standar`) VALUES
(1, 'Cuci Kering', 'Kg', 5000),
(2, 'Cuci Setrika', 'Kg', 7000),
(3, 'Setrika Saja', 'Kg', 4000),
(4, 'Cuci Selimut', 'Pcs', 15000),
(5, 'Cuci Gorden', 'Pcs', 25000),
(7, 'Cuci Sepatu', 'Pcs', 30000),
(8, 'Cuci Expres', 'Kg', 25000),
(9, 'Cuci Jas/Kebaya', 'Pcs', 20000),
(10, 'Cuci Boneka', 'Pcs', 15000),
(11, 'Cuci Karpet', 'Pcs', 35000);

-- --------------------------------------------------------

--
-- Table structure for table `pesanan`
--

CREATE TABLE `pesanan` (
  `id_pesanan` int NOT NULL,
  `kode_nota` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_pelanggan` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_hp` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_layanan` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `satuan` enum('Kg','Pcs') COLLATE utf8mb4_unicode_ci NOT NULL,
  `berat_jumlah` decimal(10,2) NOT NULL,
  `jenis_parfum` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `opsi_antar_jemput` enum('Ambil Sendiri','Jemput Saja','Antar Saja','Antar-Jemput') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Ambil Sendiri',
  `alamat_jadwal` text COLLATE utf8mb4_unicode_ci,
  `harga_dasar` int NOT NULL DEFAULT '0',
  `biaya_antar_jemput` int NOT NULL DEFAULT '0',
  `diskon` int NOT NULL DEFAULT '0',
  `total_harga` int NOT NULL DEFAULT '0',
  `metode_pembayaran` enum('Cash','QRIS','Transfer') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Cash',
  `tanggal_masuk` date NOT NULL,
  `estimasi_selesai` date NOT NULL,
  `status_pesanan` enum('Baru','Diproses','Selesai') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Baru'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pesanan`
--

INSERT INTO `pesanan` (`id_pesanan`, `kode_nota`, `nama_pelanggan`, `no_hp`, `jenis_layanan`, `satuan`, `berat_jumlah`, `jenis_parfum`, `opsi_antar_jemput`, `alamat_jadwal`, `harga_dasar`, `biaya_antar_jemput`, `diskon`, `total_harga`, `metode_pembayaran`, `tanggal_masuk`, `estimasi_selesai`, `status_pesanan`) VALUES
(1, 'LG-20261205-8505', 'zaky', '082231334212', 'Cuci Kering', 'Kg', '3.00', 'Ocean Fresh', 'Jemput Saja', 'Alamat: air tawar\nJadwal: 08-12-2026 16:45', 5000, 5000, 500, 19500, 'Cash', '2026-12-05', '2026-12-07', 'Selesai'),
(2, 'LG-20261205-4261', 'aris', '082231657802', 'Cuci Setrika', 'Kg', '2.40', 'Lavender', 'Antar Saja', 'Alamat: khatib\nJadwal: 11-12-2026 14:00', 7000, 5000, 0, 21800, 'Cash', '2026-12-05', '2026-12-07', 'Selesai'),
(3, 'LG-20261210-5655', 'Viora', '081235436788', 'Cuci Setrika', 'Kg', '3.50', 'Ocean Fresh', 'Antar-Jemput', 'Alamat: Gunung Pangilun\nJadwal: 15-12-2026 15:01', 7000, 8000, 2000, 30500, 'Transfer', '2026-12-10', '2026-12-12', 'Selesai'),
(4, 'LG-20261210-1299', 'Ayra', '082231331899', 'Selimut', 'Pcs', '1.00', 'Sakura', 'Antar Saja', 'Alamat: Khatib\nJadwal: 14-12-2026 13:21', 15000, 5000, 0, 20000, 'Cash', '2026-12-10', '2026-12-12', 'Diproses');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id_admin`),
  ADD UNIQUE KEY `uq_admin_username` (`username`);

--
-- Indexes for table `layanan`
--
ALTER TABLE `layanan`
  ADD PRIMARY KEY (`id_layanan`);

--
-- Indexes for table `pesanan`
--
ALTER TABLE `pesanan`
  ADD PRIMARY KEY (`id_pesanan`),
  ADD KEY `idx_pesanan_kode_nota` (`kode_nota`),
  ADD KEY `idx_pesanan_status` (`status_pesanan`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id_admin` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `layanan`
--
ALTER TABLE `layanan`
  MODIFY `id_layanan` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `pesanan`
--
ALTER TABLE `pesanan`
  MODIFY `id_pesanan` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
