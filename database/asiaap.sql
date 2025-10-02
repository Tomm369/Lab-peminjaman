-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 01, 2025 at 07:40 AM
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
-- Database: `asiaap`
--

-- --------------------------------------------------------

--
-- Table structure for table `tb_akun`
--

CREATE TABLE `tb_akun` (
  `id_akun` varchar(255) NOT NULL,
  `foto_akun` varchar(255) DEFAULT NULL,
  `nama_akun` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `Institusi` varchar(255) NOT NULL,
  `nomor_wa_akun` int(255) NOT NULL,
  `status_akun` enum('Core Admin','Admin','Petugas','') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_akun`
--

INSERT INTO `tb_akun` (`id_akun`, `foto_akun`, `nama_akun`, `username`, `password`, `Institusi`, `nomor_wa_akun`, `status_akun`) VALUES
('C001', NULL, 'Daffa Dary Darmawan', 'cadmindd', 'plnddd25', 'IPB University', 2147483647, 'Core Admin'),
('P001', NULL, 'Naufan Akbar Darmawan', 'admin12345', 'naufan09', 'PLN', 2147483647, 'Petugas');

-- --------------------------------------------------------

--
-- Table structure for table `tb_aset`
--

CREATE TABLE `tb_aset` (
  `id_aset` int(11) NOT NULL,
  `site` varchar(100) NOT NULL,
  `nama_barang` varchar(150) NOT NULL,
  `merk` varchar(100) DEFAULT NULL,
  `tipe_model` varchar(100) DEFAULT NULL,
  `serial_nomor` varchar(100) DEFAULT NULL,
  `kalibrasi_current` date DEFAULT NULL,
  `kalibrasi_next` date DEFAULT NULL,
  `sertifikat_kalibrasi` varchar(255) DEFAULT NULL,
  `foto_barang` varchar(255) DEFAULT NULL,
  `barcode` varchar(255) DEFAULT NULL,
  `kategori_aset` enum('Peralatan Kerja','Alat Ukur','Simulator','APD','Material') NOT NULL,
  `jumlah_aset` varchar(50) NOT NULL,
  `satuan_aset` enum('Unit','Pcs (Pieces)','Set','Box','Pack','Roll','Pair (Pasang)','Meter (m)','Centimeter (cm)','Mililiter (ml)','Gram (gr)','Kilogram (kg)','Toolset','Kit','Bungkus','Lembar','Liter (L)','Botol') DEFAULT NULL,
  `status` enum('Tersedia','Dipinjam','Rusak') NOT NULL DEFAULT 'Tersedia'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_aset`
--

INSERT INTO `tb_aset` (`id_aset`, `site`, `nama_barang`, `merk`, `tipe_model`, `serial_nomor`, `kalibrasi_current`, `kalibrasi_next`, `sertifikat_kalibrasi`, `foto_barang`, `barcode`, `kategori_aset`, `jumlah_aset`, `satuan_aset`, `status`) VALUES
(1, 'Lab Distribusi', 'Power Supply', 'Hewlett Packard', 'E3631A', 'SN100001', '2025-01-05', '2026-01-05', NULL, NULL, NULL, 'Alat Ukur', '5', 'Unit', 'Tersedia'),
(2, 'Lab Transmisi', 'Oscilloscope', 'Tektronix', 'TBS1102B', 'SN100002', '2025-02-10', '2026-02-10', NULL, NULL, NULL, 'Alat Ukur', '3', 'Unit', 'Dipinjam'),
(3, 'Lab PLTD', 'Multimeter', 'Fluke', '117', 'SN100003', '2025-03-15', '2026-03-15', NULL, NULL, NULL, 'Alat Ukur', '10', 'Unit', 'Tersedia'),
(4, 'Lab Proyek', 'Function Generator', 'Keysight', '33500B', 'SN100004', '2025-04-01', '2026-04-01', NULL, NULL, NULL, 'Alat Ukur', '4', 'Unit', 'Tersedia'),
(5, 'Lab PLTD', 'LCR Meter', 'HIOKI', 'IM3536', 'SN100005', '2025-05-20', '2026-05-20', NULL, NULL, NULL, 'Alat Ukur', '2', 'Unit', 'Dipinjam'),
(6, 'Lab Transmisi', 'Power Meter', 'Anritsu', 'ML2437A', 'SN100006', '2025-06-11', '2025-10-15', NULL, NULL, NULL, 'Alat Ukur', '6', 'Unit', 'Rusak'),
(7, 'Lab Distribusi', 'Spectrum Analyzer', 'Rohde & Schwarz', 'FSH4', 'SN100007', '2025-07-01', '2025-10-20', NULL, NULL, NULL, 'Alat Ukur', '1', 'Unit', 'Rusak'),
(8, 'Lab PLTD', 'Clamp Meter', 'Fluke', '376FC', 'SN100008', '2025-08-12', '2026-08-12', NULL, NULL, NULL, 'Alat Ukur', '8', 'Unit', 'Dipinjam'),
(9, 'Lab Proyek', 'Power Quality Analyzer', 'Fluke', '435-II', 'SN100009', '2025-09-05', '2026-09-05', NULL, NULL, NULL, 'Alat Ukur', '2', 'Unit', 'Tersedia'),
(10, 'Lab PLTD', 'Earth Tester', 'Kyoritsu', '4105A', 'SN100010', '2025-10-01', '2026-10-01', NULL, NULL, NULL, 'Alat Ukur', '7', 'Unit', 'Tersedia'),
(11, 'Gudang', 'Safety Helmet', '3M', 'H-700', 'SN200011', '2025-01-15', '2026-01-15', NULL, NULL, NULL, 'APD', '25', 'Pcs (Pieces)', 'Tersedia'),
(12, 'Gudang', 'Safety Shoes', 'Kings', 'KWD805', 'SN200012', '2025-02-17', '2026-02-17', NULL, NULL, NULL, 'APD', '15', 'Pair (Pasang)', 'Tersedia'),
(13, 'Gudang', 'Safety Glasses', 'Uvex', 'Skyper', 'SN200013', '2025-03-20', '2026-03-20', NULL, NULL, NULL, 'APD', '40', 'Pcs (Pieces)', 'Dipinjam'),
(14, 'Lab Distribusi', 'Safety Gloves', 'Ansell', 'HyFlex', 'SN200014', '2025-04-22', '2026-04-22', NULL, NULL, NULL, 'APD', '30', 'Pair (Pasang)', 'Tersedia'),
(15, 'Lab Transmisi', 'Ear Protection', '3M', '1100', 'SN200015', '2025-05-19', '2026-05-19', NULL, NULL, NULL, 'APD', '50', 'Pcs (Pieces)', 'Tersedia'),
(16, 'Lab PLTD', 'Full Body Harness', 'MSA', 'V-Flex', 'SN200016', '2025-06-25', '2026-06-25', NULL, NULL, NULL, 'APD', '12', 'Set', 'Dipinjam'),
(17, 'Gudang', 'Face Shield', 'Honeywell', 'Bionic', 'SN200017', '2025-07-30', '2026-07-30', NULL, NULL, NULL, 'APD', '18', 'Pcs (Pieces)', 'Tersedia'),
(18, 'Lab Proyek', 'Respirator', '3M', '6200', 'SN200018', '2025-08-12', '2025-10-12', NULL, NULL, NULL, 'APD', '20', 'Set', 'Rusak'),
(19, 'Gudang', 'Raincoat', 'Panther', 'RC-01', 'SN200019', '2025-09-08', '2025-10-18', NULL, NULL, NULL, 'APD', '10', 'Set', 'Rusak'),
(20, 'Lab PLTD', 'Life Jacket', 'Mustang', 'MV3120', 'SN200020', '2025-10-10', '2026-10-10', NULL, NULL, NULL, 'APD', '14', 'Unit', 'Dipinjam'),
(21, 'Lab Proyek', 'Toolbox Elektrik', 'Stanley', 'STMT74167', 'SN300021', '2025-01-25', '2026-01-25', NULL, NULL, NULL, 'Peralatan Kerja', '12', 'Set', 'Tersedia'),
(22, 'Lab PLTD', 'Drill Machine', 'Makita', 'HP1630', 'SN300022', '2025-02-15', '2026-02-15', NULL, NULL, NULL, 'Peralatan Kerja', '6', 'Unit', 'Tersedia'),
(23, 'Lab Distribusi', 'Solder Station', 'Hakko', 'FX-888D', 'SN300023', '2025-03-01', '2026-03-01', NULL, NULL, NULL, 'Peralatan Kerja', '8', 'Unit', 'Dipinjam'),
(24, 'Lab PLTD', 'Cutting Pliers', 'Knipex', '7401-200', 'SN300024', '2025-04-17', '2026-04-17', NULL, NULL, NULL, 'Peralatan Kerja', '20', 'Pcs (Pieces)', 'Tersedia'),
(25, 'Gudang', 'Hammer', 'Stanley', 'STHT51304', 'SN300025', '2025-05-19', '2026-05-19', NULL, NULL, NULL, 'Peralatan Kerja', '15', 'Pcs (Pieces)', 'Tersedia'),
(26, 'Lab Transmisi', 'Screwdriver Set', 'Bosch', 'SDR6', 'SN300026', '2025-06-22', '2026-06-22', NULL, NULL, NULL, 'Peralatan Kerja', '10', 'Set', 'Tersedia'),
(27, 'Lab Proyek', 'Wrench Set', 'Tekiro', 'WR-10', 'SN300027', '2025-07-03', '2025-09-01', NULL, NULL, NULL, 'Peralatan Kerja', '7', 'Set', 'Dipinjam'),
(28, 'Lab PLTD', 'Heat Gun', 'Bosch', 'GHG 600', 'SN300028', '2025-08-09', '2025-09-10', NULL, NULL, NULL, 'Peralatan Kerja', '5', 'Unit', 'Dipinjam'),
(29, 'Gudang', 'Portable Grinder', 'Makita', '9557NB', 'SN300029', '2025-09-14', '2026-09-14', NULL, NULL, NULL, 'Peralatan Kerja', '3', 'Unit', 'Tersedia'),
(30, 'Lab PLTD', 'Hydraulic Jack', 'Masada', 'MH-10', 'SN300030', '2025-10-01', '2026-10-01', NULL, NULL, NULL, 'Peralatan Kerja', '2', 'Unit', 'Dipinjam'),
(31, 'Lab Distribusi', 'Transmission Line Simulator', 'Edibon', 'TL-100', 'SN400031', '2025-01-10', '2026-01-10', NULL, NULL, NULL, 'Simulator', '1', 'Unit', 'Tersedia'),
(32, 'Lab Transmisi', 'Protection Relay Trainer', 'Lucas Nülle', 'PRT-200', 'SN400032', '2025-02-12', '2026-02-12', NULL, NULL, NULL, 'Simulator', '2', 'Unit', 'Tersedia'),
(33, 'Lab PLTD', 'Generator Set Simulator', 'Festo', 'GENSIM-01', 'SN400033', '2025-03-18', '2026-03-18', NULL, NULL, NULL, 'Simulator', '1', 'Unit', 'Dipinjam'),
(34, 'Lab Proyek', 'PLC Trainer Kit', 'Siemens', 'S7-1200T', 'SN400034', '2025-04-25', '2026-04-25', NULL, NULL, NULL, 'Simulator', '4', 'Set', 'Tersedia'),
(35, 'Lab Distribusi', 'Motor Control Simulator', 'Mitsubishi', 'MC-300', 'SN400035', '2025-05-16', '2026-05-16', NULL, NULL, NULL, 'Simulator', '1', 'Unit', 'Tersedia'),
(36, 'Lab PLTD', 'Power System Trainer', 'LabVolt', 'PST-500', 'SN400036', '2025-06-21', '2026-06-21', NULL, NULL, NULL, 'Simulator', '3', 'Set', 'Dipinjam'),
(37, 'Lab Transmisi', 'Substation Simulator', 'Edibon', 'SS-101', 'SN400037', '2025-07-28', '2025-09-05', NULL, NULL, NULL, 'Simulator', '1', 'Unit', 'Dipinjam'),
(38, 'Lab PLTD', 'Smart Grid Simulator', 'Festo', 'SG-200', 'SN400038', '2025-08-14', '2025-09-12', NULL, NULL, NULL, 'Simulator', '1', 'Unit', 'Dipinjam'),
(39, 'Lab Proyek', 'Distribution Panel Trainer', 'Lucas Nülle', 'DPT-300', 'SN400039', '2025-09-09', '2026-09-09', NULL, NULL, NULL, 'Simulator', '2', 'Set', 'Dipinjam'),
(40, 'Lab Distribusi', 'Inverter Trainer', 'Mitsubishi', 'INV-400', 'SN400040', '2025-10-02', '2026-10-02', NULL, NULL, NULL, 'Simulator', '1', 'Unit', 'Tersedia'),
(41, 'Gudang', 'Copper Wire Roll', 'Supreme', 'CW-10', 'SN500041', '2025-01-07', '2026-01-07', NULL, NULL, NULL, 'Material', '20', 'Roll', 'Tersedia'),
(42, 'Gudang', 'PVC Pipe', 'Wavin', 'PVC-3inch', 'SN500042', '2025-02-09', '2026-02-09', NULL, NULL, NULL, 'Material', '50', 'Meter (m)', 'Tersedia'),
(43, 'Lab PLTD', 'Transformer Oil', 'Shell', 'Diala S2', 'SN500043', '2025-03-11', '2026-03-11', NULL, NULL, NULL, 'Material', '200', 'Liter (L)', 'Dipinjam'),
(44, 'Lab Proyek', 'Resistor Pack', 'Epcos', 'R-100', 'SN500044', '2025-04-13', '2026-04-13', NULL, NULL, NULL, 'Material', '1000', 'Pcs (Pieces)', 'Tersedia'),
(45, 'Gudang', 'Capacitor Pack', 'Epcos', 'C-200', 'SN500045', '2025-05-15', '2026-05-15', NULL, NULL, NULL, 'Material', '800', 'Pcs (Pieces)', 'Tersedia'),
(46, 'Lab PLTD', 'Fiber Optic Cable', 'Furukawa', 'FOC-01', 'SN500046', '2025-06-17', '2026-06-17', NULL, NULL, NULL, 'Material', '300', 'Meter (m)', 'Dipinjam'),
(47, 'Lab Distribusi', 'LAN Cable Roll', 'Belden', 'LAN-CAT6', 'SN500047', '2025-07-19', '2025-10-01', NULL, NULL, NULL, 'Material', '50', 'Roll', 'Rusak'),
(48, 'Lab Transmisi', 'Solder Wire', 'Senju', 'SW-01', 'SN500048', '2025-08-21', '2025-10-01', NULL, NULL, NULL, 'Material', '40', 'Roll', 'Rusak'),
(49, 'Gudang', 'Silica Gel Pack', 'Drypak', 'SG-02', 'SN500049', '2025-09-23', '2025-10-01', NULL, NULL, NULL, 'Material', '500', 'Pack', 'Rusak'),
(50, 'Lab PLTD', 'Insulation Tape', '3M', 'IT-100', 'SN500050', '2025-10-25', '2026-10-25', NULL, NULL, NULL, 'Material', '150', 'Roll', 'Dipinjam');

-- --------------------------------------------------------

--
-- Table structure for table `tb_minjam`
--

CREATE TABLE `tb_minjam` (
  `id_minjam` int(11) NOT NULL,
  `nama_instruktur` varchar(255) NOT NULL,
  `wa_instruktur` varchar(255) NOT NULL,
  `judul_praktik` varchar(255) NOT NULL,
  `tgl_praktik` date NOT NULL,
  `tgl_minjam` date NOT NULL,
  `waktu_minjam` time NOT NULL,
  `ruang_guna` varchar(255) NOT NULL,
  `gedung_guna` varchar(255) NOT NULL,
  `barang_minjam` varchar(255) NOT NULL,
  `jumlah_minjam` int(11) NOT NULL,
  `satuan_jumlah` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `status_minjam` enum('Pending','Accepted','Rejected') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_minjam`
--

INSERT INTO `tb_minjam` (`id_minjam`, `nama_instruktur`, `wa_instruktur`, `judul_praktik`, `tgl_praktik`, `tgl_minjam`, `waktu_minjam`, `ruang_guna`, `gedung_guna`, `barang_minjam`, `jumlah_minjam`, `satuan_jumlah`, `created_at`, `status_minjam`) VALUES
(1, 'Daffa', '085777658978', 'Coba-Coba', '2025-10-15', '2025-10-15', '12:14:09', 'Sutomo Dalam 2', 'Lab Sutomo', 'Barang', 15, 'Unit', '2025-10-01 05:16:40', 'Pending');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tb_akun`
--
ALTER TABLE `tb_akun`
  ADD PRIMARY KEY (`id_akun`);

--
-- Indexes for table `tb_aset`
--
ALTER TABLE `tb_aset`
  ADD PRIMARY KEY (`id_aset`),
  ADD UNIQUE KEY `serial_nomor` (`serial_nomor`);

--
-- Indexes for table `tb_minjam`
--
ALTER TABLE `tb_minjam`
  ADD PRIMARY KEY (`id_minjam`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tb_aset`
--
ALTER TABLE `tb_aset`
  MODIFY `id_aset` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=77;

--
-- AUTO_INCREMENT for table `tb_minjam`
--
ALTER TABLE `tb_minjam`
  MODIFY `id_minjam` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
