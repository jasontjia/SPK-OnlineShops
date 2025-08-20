-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 18, 2023 at 08:34 AM
-- Server version: 10.4.22-MariaDB
-- PHP Version: 7.4.27

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ahp`
--

-- --------------------------------------------------------

--
-- Table structure for table `alternatif`
--

CREATE TABLE `alternatif` (
  `id` int(11) NOT NULL,
  `nama` varchar(20) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `alternatif`
--

INSERT INTO `alternatif` (`id`, `nama`) VALUES
(19, 'Shopee'),
(20, 'Bukalapak'),
(21, 'Lazada'),
(22, 'Blibli'),
(23, 'Tokopedia');

-- --------------------------------------------------------

--
-- Table structure for table `ir`
--

CREATE TABLE `ir` (
  `jumlah` int(11) NOT NULL,
  `nilai` float NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `ir`
--

INSERT INTO `ir` (`jumlah`, `nilai`) VALUES
(1, 0),
(2, 0),
(3, 0.58),
(4, 0.9),
(5, 1.12),
(6, 1.24),
(7, 1.32),
(8, 1.41),
(9, 1.45),
(10, 1.49),
(11, 1.51),
(12, 1.48),
(13, 1.56),
(14, 1.57),
(15, 1.59);

-- --------------------------------------------------------

--
-- Table structure for table `kriteria`
--

CREATE TABLE `kriteria` (
  `id` int(11) NOT NULL,
  `nama` varchar(20) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `kriteria`
--

INSERT INTO `kriteria` (`id`, `nama`) VALUES
(28, 'Harga'),
(29, 'Promo'),
(30, 'Waktu Pengiriman'),
(31, 'Variasi Produk'),
(32, 'Jumlah Seller'),
(33, 'Jumlah Pengguna');

-- --------------------------------------------------------

--
-- Table structure for table `perbandingan_alternatif`
--

CREATE TABLE `perbandingan_alternatif` (
  `id` int(11) NOT NULL,
  `alternatif1` int(11) NOT NULL,
  `alternatif2` int(11) NOT NULL,
  `pembanding` int(11) NOT NULL,
  `nilai` float NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `perbandingan_alternatif`
--

INSERT INTO `perbandingan_alternatif` (`id`, `alternatif1`, `alternatif2`, `pembanding`, `nilai`) VALUES
(16, 19, 20, 28, 4),
(17, 19, 20, 29, 2),
(18, 19, 21, 28, 4),
(19, 19, 22, 28, 3),
(20, 19, 23, 28, 1),
(21, 20, 21, 28, 2),
(22, 20, 22, 28, 1),
(23, 20, 23, 28, 1),
(24, 21, 22, 28, 1),
(25, 21, 23, 28, 1),
(26, 22, 23, 28, 1),
(27, 19, 21, 29, 3),
(28, 19, 22, 29, 3),
(29, 19, 23, 29, 2),
(30, 20, 21, 29, 2),
(31, 20, 22, 29, 2),
(32, 20, 23, 29, 1),
(33, 21, 22, 29, 2),
(34, 21, 23, 29, 1),
(35, 22, 23, 29, 1),
(36, 19, 20, 30, 3),
(37, 19, 21, 30, 2),
(38, 19, 22, 30, 3),
(39, 19, 23, 30, 2),
(40, 20, 21, 30, 1),
(41, 20, 22, 30, 2),
(42, 20, 23, 30, 1),
(43, 21, 22, 30, 3),
(44, 21, 23, 30, 1),
(45, 22, 23, 30, 1),
(46, 19, 20, 31, 3),
(47, 19, 21, 31, 4),
(48, 19, 22, 31, 4),
(49, 19, 23, 31, 1),
(50, 20, 21, 31, 3),
(51, 20, 22, 31, 3),
(52, 20, 23, 31, 1),
(53, 21, 22, 31, 1),
(54, 21, 23, 31, 1),
(55, 22, 23, 31, 1),
(56, 19, 20, 32, 4),
(57, 19, 21, 32, 4),
(58, 19, 22, 32, 4),
(59, 19, 23, 32, 3),
(60, 20, 21, 32, 2),
(61, 20, 22, 32, 2),
(62, 20, 23, 32, 1),
(63, 21, 22, 32, 2),
(64, 21, 23, 32, 1),
(65, 22, 23, 32, 1),
(66, 19, 20, 33, 4),
(67, 19, 21, 33, 4),
(68, 19, 22, 33, 5),
(69, 19, 23, 33, 2),
(70, 20, 21, 33, 2),
(71, 20, 22, 33, 3),
(72, 20, 23, 33, 1),
(73, 21, 22, 33, 3),
(74, 21, 23, 33, 1),
(75, 22, 23, 33, 1);

-- --------------------------------------------------------

--
-- Table structure for table `perbandingan_kriteria`
--

CREATE TABLE `perbandingan_kriteria` (
  `id` int(11) NOT NULL,
  `kriteria1` int(11) NOT NULL,
  `kriteria2` int(11) NOT NULL,
  `nilai` float NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `perbandingan_kriteria`
--

INSERT INTO `perbandingan_kriteria` (`id`, `kriteria1`, `kriteria2`, `nilai`) VALUES
(7, 28, 29, 2),
(8, 28, 30, 4),
(9, 28, 31, 3),
(10, 28, 32, 4),
(11, 28, 33, 3),
(12, 29, 30, 3),
(13, 29, 31, 2),
(14, 29, 32, 3),
(15, 29, 33, 2),
(16, 30, 31, 1),
(17, 30, 32, 1),
(18, 30, 33, 1),
(19, 31, 32, 2),
(20, 31, 33, 1),
(21, 32, 33, 1);

-- --------------------------------------------------------

--
-- Table structure for table `pv_alternatif`
--

CREATE TABLE `pv_alternatif` (
  `id` int(11) NOT NULL,
  `id_alternatif` int(11) NOT NULL,
  `id_kriteria` int(11) NOT NULL,
  `nilai` float NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `pv_alternatif`
--

INSERT INTO `pv_alternatif` (`id`, `id_alternatif`, `id_kriteria`, `nilai`) VALUES
(40, 19, 28, 0.391858),
(41, 20, 28, 0.15733),
(42, 19, 29, 0.368333),
(43, 20, 29, 0.208611),
(44, 21, 28, 0.121774),
(45, 22, 28, 0.14099),
(46, 23, 28, 0.188049),
(47, 21, 29, 0.149444),
(48, 22, 29, 0.113889),
(49, 23, 29, 0.159722),
(50, 19, 30, 0.368974),
(51, 20, 30, 0.166603),
(52, 21, 30, 0.199103),
(53, 22, 30, 0.106218),
(54, 23, 30, 0.159103),
(55, 19, 31, 0.376471),
(56, 20, 31, 0.218824),
(57, 21, 31, 0.109412),
(58, 22, 31, 0.109412),
(59, 23, 31, 0.185882),
(60, 19, 32, 0.470118),
(61, 20, 32, 0.168202),
(62, 21, 32, 0.130387),
(63, 22, 32, 0.0986218),
(64, 23, 32, 0.132672),
(65, 19, 33, 0.447572),
(66, 20, 33, 0.179483),
(67, 21, 33, 0.140849),
(68, 22, 33, 0.0846559),
(69, 23, 33, 0.147441);

-- --------------------------------------------------------

--
-- Table structure for table `pv_kriteria`
--

CREATE TABLE `pv_kriteria` (
  `id_kriteria` int(11) NOT NULL,
  `nilai` float NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `pv_kriteria`
--

INSERT INTO `pv_kriteria` (`id_kriteria`, `nilai`) VALUES
(28, 0.364469),
(29, 0.230338),
(30, 0.0946965),
(31, 0.119746),
(32, 0.0848926),
(33, 0.105857);

-- --------------------------------------------------------

--
-- Table structure for table `ranking`
--

CREATE TABLE `ranking` (
  `id_alternatif` int(11) NOT NULL,
  `nilai` float NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `ranking`
--

INSERT INTO `ranking` (`id_alternatif`, `nilai`) VALUES
(19, 0.394971),
(20, 0.180652),
(21, 0.13674),
(22, 0.118113),
(23, 0.169524);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `alternatif`
--
ALTER TABLE `alternatif`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ir`
--
ALTER TABLE `ir`
  ADD PRIMARY KEY (`jumlah`);

--
-- Indexes for table `kriteria`
--
ALTER TABLE `kriteria`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `perbandingan_alternatif`
--
ALTER TABLE `perbandingan_alternatif`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `perbandingan_kriteria`
--
ALTER TABLE `perbandingan_kriteria`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pv_alternatif`
--
ALTER TABLE `pv_alternatif`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pv_kriteria`
--
ALTER TABLE `pv_kriteria`
  ADD PRIMARY KEY (`id_kriteria`);

--
-- Indexes for table `ranking`
--
ALTER TABLE `ranking`
  ADD PRIMARY KEY (`id_alternatif`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `alternatif`
--
ALTER TABLE `alternatif`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `kriteria`
--
ALTER TABLE `kriteria`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `perbandingan_alternatif`
--
ALTER TABLE `perbandingan_alternatif`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=76;

--
-- AUTO_INCREMENT for table `perbandingan_kriteria`
--
ALTER TABLE `perbandingan_kriteria`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `pv_alternatif`
--
ALTER TABLE `pv_alternatif`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=70;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
