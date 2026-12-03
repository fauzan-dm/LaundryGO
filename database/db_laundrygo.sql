-- ============================================================================
-- File        : database/db_laundrygo.sql
-- Fungsi      : Skrip SQL untuk membuat database dan tabel awal LaundryGo.
-- Pemilik     : Tim Backend (PHP)
-- Catatan     : Impor file ini melalui phpMyAdmin atau HeidiSQL di Laragon.
-- ============================================================================

CREATE DATABASE IF NOT EXISTS `db_laundrygo`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `db_laundrygo`;

-- ----------------------------------------------------------------------------
-- 1. Tabel `admin`
-- Menyimpan akun admin yang berhak masuk ke aplikasi kasir LaundryGo.
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `admin` (
  `id_admin` INT(11) NOT NULL AUTO_INCREMENT,
  `nama_lengkap` VARCHAR(100) NOT NULL,
  `username` VARCHAR(50) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  PRIMARY KEY (`id_admin`),
  UNIQUE KEY `uq_admin_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data awal admin (username: admin | password teks asli: admin123)
INSERT INTO `admin` (`nama_lengkap`, `username`, `password`) VALUES
('Administrator LaundryGo', 'admin', '$2y$10$hnbT610x.DeXADWLLswhjOALHA0MQ7ghD/ShRUKG7uVSIZPk9rtoO');

-- ----------------------------------------------------------------------------
-- 2. Tabel `layanan`
-- Menyimpan daftar layanan & tarif dasar untuk sistem tarif hybrid semi-otomatis.
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `layanan` (
  `id_layanan` INT(11) NOT NULL AUTO_INCREMENT,
  `nama_layanan` VARCHAR(100) NOT NULL,
  `satuan` ENUM('Kg', 'Pcs') NOT NULL,
  `harga_standar` INT(11) NOT NULL,
  PRIMARY KEY (`id_layanan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5 data awal layanan standar
INSERT INTO `layanan` (`nama_layanan`, `satuan`, `harga_standar`) VALUES
('Cuci Kering', 'Kg', 5000),
('Cuci Setrika', 'Kg', 7000),
('Setrika Saja', 'Kg', 4000),
('Selimut', 'Pcs', 15000),
('Gorden', 'Pcs', 25000);

-- ----------------------------------------------------------------------------
-- 3. Tabel `pesanan`
-- Menyimpan seluruh data transaksi pesanan laundry, opsi antar-jemput, dan status.
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `pesanan` (
  `id_pesanan` INT(11) NOT NULL AUTO_INCREMENT,
  `kode_nota` VARCHAR(20) NOT NULL,
  `nama_pelanggan` VARCHAR(100) NOT NULL,
  `no_hp` VARCHAR(20) NOT NULL,
  `jenis_layanan` VARCHAR(100) NOT NULL,
  `satuan` ENUM('Kg', 'Pcs') NOT NULL,
  `berat_jumlah` DECIMAL(10,2) NOT NULL,
  `jenis_parfum` VARCHAR(50) NOT NULL,
  `opsi_antar_jemput` ENUM('Ambil Sendiri', 'Jemput Saja', 'Antar Saja', 'Antar-Jemput') NOT NULL DEFAULT 'Ambil Sendiri',
  `alamat_jadwal` TEXT NULL,
  `harga_dasar` INT(11) NOT NULL DEFAULT 0,
  `biaya_antar_jemput` INT(11) NOT NULL DEFAULT 0,
  `diskon` INT(11) NOT NULL DEFAULT 0,
  `total_harga` INT(11) NOT NULL DEFAULT 0,
  `metode_pembayaran` ENUM('Cash', 'QRIS', 'Transfer') NOT NULL DEFAULT 'Cash',
  `tanggal_masuk` DATE NOT NULL,
  `estimasi_selesai` DATE NOT NULL,
  `status_pesanan` ENUM('Baru', 'Diproses', 'Selesai') NOT NULL DEFAULT 'Baru',
  PRIMARY KEY (`id_pesanan`),
  KEY `idx_pesanan_kode_nota` (`kode_nota`),
  KEY `idx_pesanan_status` (`status_pesanan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
