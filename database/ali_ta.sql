-- phpMyAdmin SQL Dump
-- version 4.5.1
-- http://www.phpmyadmin.net
--
-- Host: 127.0.0.1
-- Generation Time: May 28, 2020 at 12:59 PM
-- Server version: 10.1.13-MariaDB
-- PHP Version: 5.6.23

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ali_ta`
--

-- --------------------------------------------------------

--
-- Table structure for table `cup_a`
--

CREATE TABLE `cup_a` (
  `id` int(11) NOT NULL,
  `kode_cup_single_a` varchar(50) NOT NULL,
  `isi_cup_a` varchar(5) NOT NULL,
  `status_cup_a` int(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `cup_a`
--

INSERT INTO `cup_a` (`id`, `kode_cup_single_a`, `isi_cup_a`, `status_cup_a`) VALUES
(38, 'CupA5ecce4d122e65', '30', 0),
(39, 'CupA5ecce50ab7e75', '30', 0),
(40, 'CupA5ecce58f260b7', '30', 0),
(41, 'CupA5ecce65db5b62', '30', 0),
(42, 'CupA5ecce795afc83', '30', 0),
(43, 'CupA5ecce7cb43db1', '30', 0),
(44, 'CupA5ecdfff171193', '30', 0),
(45, 'CupA5ece05da4fdb4', '30', 0);

-- --------------------------------------------------------

--
-- Table structure for table `cup_b`
--

CREATE TABLE `cup_b` (
  `id` int(11) NOT NULL,
  `kode_cup_single_b` varchar(50) NOT NULL,
  `isi_cup_b` varchar(5) NOT NULL,
  `status_cup_b` int(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `cup_b`
--

INSERT INTO `cup_b` (`id`, `kode_cup_single_b`, `isi_cup_b`, `status_cup_b`) VALUES
(38, 'CupB5ecce4d122e65', '30', 0),
(39, 'CupB5ecce50ab7e75', '30', 0),
(40, 'CupB5ecce58f260b7', '30', 0),
(41, 'CupB5ecce65db5b62', '30', 0),
(42, 'CupB5ecce795afc83', '30', 0),
(43, 'CupB5ecce7cb43db1', '30', 0),
(44, 'CupB5ecdfff171193', '30', 0),
(45, 'CupB5ece05da4fdb4', '30', 0);

-- --------------------------------------------------------

--
-- Table structure for table `cup_c`
--

CREATE TABLE `cup_c` (
  `id` int(11) NOT NULL,
  `kode_cup_single_c` varchar(50) NOT NULL,
  `isi_cup_c` varchar(5) NOT NULL,
  `status_cup_c` int(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `cup_c`
--

INSERT INTO `cup_c` (`id`, `kode_cup_single_c`, `isi_cup_c`, `status_cup_c`) VALUES
(38, 'CupC5ecce4d122e65', '30', 0),
(39, 'CupC5ecce50ab7e75', '30', 0),
(40, 'CupC5ecce58f260b7', '30', 0),
(41, 'CupC5ecce65db5b62', '30', 0),
(42, 'CupC5ecce795afc83', '30', 0),
(43, 'CupC5ecce7cb43db1', '30', 0),
(44, 'CupC5ecdfff171193', '30', 0),
(45, 'CupC5ece05da4fdb4', '30', 0);

-- --------------------------------------------------------

--
-- Table structure for table `cup_d`
--

CREATE TABLE `cup_d` (
  `id` int(11) NOT NULL,
  `kode_cup_single_d` varchar(50) NOT NULL,
  `isi_cup_d` varchar(5) NOT NULL,
  `status_cup_d` int(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `cup_d`
--

INSERT INTO `cup_d` (`id`, `kode_cup_single_d`, `isi_cup_d`, `status_cup_d`) VALUES
(38, 'CupD5ecce4d122e65', '30', 0),
(39, 'CupD5ecce50ab7e75', '30', 0),
(40, 'CupD5ecce58f260b7', '30', 0),
(41, 'CupD5ecce65db5b62', '30', 0),
(42, 'CupD5ecce795afc83', '30', 0),
(43, 'CupD5ecce7cb43db1', '30', 0),
(44, 'CupD5ecdfff171193', '30', 0),
(45, 'CupD5ece05da4fdb4', '30', 0);

-- --------------------------------------------------------

--
-- Table structure for table `cup_e`
--

CREATE TABLE `cup_e` (
  `id` int(11) NOT NULL,
  `kode_cup_single_e` varchar(50) NOT NULL,
  `isi_cup_e` varchar(5) NOT NULL,
  `status_cup_e` int(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `cup_e`
--

INSERT INTO `cup_e` (`id`, `kode_cup_single_e`, `isi_cup_e`, `status_cup_e`) VALUES
(38, 'CupE5ecce4d122e65', '30', 0),
(39, 'CupE5ecce50ab7e75', '30', 0),
(40, 'CupE5ecce58f260b7', '30', 0),
(41, 'CupE5ecce65db5b62', '30', 0),
(42, 'CupE5ecce795afc83', '30', 0),
(43, 'CupE5ecce7cb43db1', '30', 0),
(44, 'CupE5ecdfff171193', '30', 0),
(45, 'CupE5ece05da4fdb4', '30', 0);

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

CREATE TABLE `customer` (
  `id_customer` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `alamat` text NOT NULL,
  `no_telp` varchar(13) NOT NULL,
  `dibuat` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `customer_diperbarui` datetime DEFAULT NULL,
  `customer_dihapus` enum('TRUE','FALSE') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `customer`
--

INSERT INTO `customer` (`id_customer`, `nama`, `alamat`, `no_telp`, `dibuat`, `customer_diperbarui`, `customer_dihapus`) VALUES
(4, 'KSTEX', 'PONDOK REJEKI', '0895', '2020-05-07 15:24:34', '2020-05-13 20:06:37', 'FALSE'),
(5, 'SBK', 'PONDOK PERMAI', '0896', '2020-05-10 02:15:47', '2020-05-13 20:06:22', 'FALSE'),
(6, 'LKTEX', 'PERUM WALET', '0813', '2020-05-13 20:05:57', NULL, 'FALSE'),
(7, 'Gemilang', 'PONDOK SEJAHTERA', '0857', '2020-05-13 20:08:01', NULL, 'FALSE');

-- --------------------------------------------------------

--
-- Table structure for table `kp`
--

CREATE TABLE `kp` (
  `id` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `kode_kp` varchar(30) NOT NULL,
  `no_po` varchar(30) NOT NULL,
  `id_customer` varchar(30) NOT NULL DEFAULT '',
  `kode_warna` varchar(50) NOT NULL,
  `handfeel` varchar(10) NOT NULL,
  `gramasi` varchar(10) NOT NULL,
  `jenis_kain` varchar(50) NOT NULL,
  `lebar_kain` varchar(10) NOT NULL,
  `tanggal_po` date NOT NULL,
  `tanggal_produksi` date DEFAULT NULL,
  `tanggal_kp` date NOT NULL,
  `keterangan` text,
  `approve_kantor` enum('TRUE','FALSE') DEFAULT NULL,
  `approve_gudang` enum('TRUE','FALSE','PROGRESS') DEFAULT NULL,
  `approve_pewarnaan` enum('TRUE','FALSE','PROGRESS') DEFAULT NULL,
  `approve_pengeringan` enum('TRUE','FALSE','PROGRESS') DEFAULT NULL,
  `approve_penguapan` enum('TRUE','FALSE','PROGRESS') DEFAULT NULL,
  `approve_qcpenguapan` enum('TRUE','FALSE','REJECT') DEFAULT NULL,
  `approve_logistik` enum('TRUE','FALSE','PROGRESS') DEFAULT NULL,
  `status` text NOT NULL,
  `tanggal_arsip` varchar(19) DEFAULT NULL,
  `diperbarui` varchar(19) DEFAULT NULL,
  `dihapus` enum('TRUE','FALSE') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `kp`
--

INSERT INTO `kp` (`id`, `id_user`, `kode_kp`, `no_po`, `id_customer`, `kode_warna`, `handfeel`, `gramasi`, `jenis_kain`, `lebar_kain`, `tanggal_po`, `tanggal_produksi`, `tanggal_kp`, `keterangan`, `approve_kantor`, `approve_gudang`, `approve_pewarnaan`, `approve_pengeringan`, `approve_penguapan`, `approve_qcpenguapan`, `approve_logistik`, `status`, `tanggal_arsip`, `diperbarui`, `dihapus`) VALUES
(43, 7, 'M 17022', '890', '4', '19', 'L/5', '320-330', '12', '12', '2020-05-26', '2020-05-26', '2020-05-26', 'Hajar                                              ', 'TRUE', 'TRUE', 'TRUE', 'TRUE', 'TRUE', 'TRUE', '', '', '', '2020-05-26 17:22:08', 'FALSE'),
(44, 7, 'T 8780', '123', '5', '19', 'L/5', '320-330', 'PE30s', '12', '2020-05-27', '2020-05-27', '2020-05-27', 'Hajar                                              ', 'TRUE', '', '', '', '', '', '', 'reject', '', '2020-05-27 15:04:33', 'FALSE'),
(45, 7, 'T 8785', '124', '7', '19', 'L/5', '320-323', 'PE30s', '12', '2020-05-27', '2020-05-27', '2020-05-27', 'Hajar                                              ', 'TRUE', 'TRUE', 'TRUE', 'TRUE', 'TRUE', 'TRUE', 'TRUE', '', '', '2020-05-27 15:08:57', 'FALSE');

-- --------------------------------------------------------

--
-- Table structure for table `kumpulan_cup`
--

CREATE TABLE `kumpulan_cup` (
  `id` int(11) NOT NULL,
  `kode_kp` varchar(30) NOT NULL,
  `kode_cup_single_a` varchar(50) DEFAULT NULL,
  `kode_cup_single_b` varchar(50) DEFAULT NULL,
  `kode_cup_single_c` varchar(50) DEFAULT NULL,
  `kode_cup_single_d` varchar(50) DEFAULT NULL,
  `kode_cup_single_e` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `kumpulan_cup`
--

INSERT INTO `kumpulan_cup` (`id`, `kode_kp`, `kode_cup_single_a`, `kode_cup_single_b`, `kode_cup_single_c`, `kode_cup_single_d`, `kode_cup_single_e`) VALUES
(38, 'T 8089', 'CupA5ecce4d122e65', 'CupB5ecce4d122e65', 'CupC5ecce4d122e65', 'CupD5ecce4d122e65', 'CupE5ecce4d122e65'),
(39, 'M 13202', 'CupA5ecce50ab7e75', 'CupB5ecce50ab7e75', 'CupC5ecce50ab7e75', 'CupD5ecce50ab7e75', 'CupE5ecce50ab7e75'),
(40, 'M 17022', 'CupA5ecce58f260b7', 'CupB5ecce58f260b7', 'CupC5ecce58f260b7', 'CupD5ecce58f260b7', 'CupE5ecce58f260b7'),
(41, 'M 17022', 'CupA5ecce65db5b62', 'CupB5ecce65db5b62', 'CupC5ecce65db5b62', 'CupD5ecce65db5b62', 'CupE5ecce65db5b62'),
(42, 'M 17022', 'CupA5ecce795afc83', 'CupB5ecce795afc83', 'CupC5ecce795afc83', 'CupD5ecce795afc83', 'CupE5ecce795afc83'),
(43, 'M 17022', 'CupA5ecce7cb43db1', 'CupB5ecce7cb43db1', 'CupC5ecce7cb43db1', 'CupD5ecce7cb43db1', 'CupE5ecce7cb43db1'),
(44, 'T 8780', 'CupA5ecdfff171193', 'CupB5ecdfff171193', 'CupC5ecdfff171193', 'CupD5ecdfff171193', 'CupE5ecdfff171193'),
(45, 'T 8785', 'CupA5ece05da4fdb4', 'CupB5ece05da4fdb4', 'CupC5ece05da4fdb4', 'CupD5ece05da4fdb4', 'CupE5ece05da4fdb4');

-- --------------------------------------------------------

--
-- Table structure for table `logistik`
--

CREATE TABLE `logistik` (
  `id` int(11) NOT NULL,
  `no_po` varchar(30) NOT NULL,
  `status` enum('PROGRESS','FINISH','DICETAK') NOT NULL,
  `dibuat` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `logistik`
--

INSERT INTO `logistik` (`id`, `no_po`, `status`, `dibuat`) VALUES
(1, '124', 'PROGRESS', '2020-05-27 15:13:40');

-- --------------------------------------------------------

--
-- Table structure for table `pengeringan`
--

CREATE TABLE `pengeringan` (
  `id` int(11) NOT NULL,
  `kode_kp` varchar(30) NOT NULL,
  `kode_mesin` varchar(30) NOT NULL,
  `status` enum('PROGRESS','FINISH') NOT NULL,
  `dibuat` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `pengeringan`
--

INSERT INTO `pengeringan` (`id`, `kode_kp`, `kode_mesin`, `status`, `dibuat`) VALUES
(19, 'M 17022', 'PENGERINGAN', 'FINISH', '2020-05-26 17:12:49'),
(20, 'T 8780', 'PENGERINGAN', 'FINISH', '2020-05-27 12:55:27'),
(21, 'T 8785', 'PENGERINGAN', 'FINISH', '2020-05-27 14:43:46');

-- --------------------------------------------------------

--
-- Table structure for table `penguapan`
--

CREATE TABLE `penguapan` (
  `id` int(11) NOT NULL,
  `kode_kp` varchar(30) NOT NULL,
  `kode_mesin` varchar(30) NOT NULL,
  `temperatur` varchar(50) NOT NULL,
  `kecepatan` varchar(50) NOT NULL,
  `press` varchar(50) NOT NULL,
  `status` enum('PROGRESS','FINISH') NOT NULL,
  `diperbarui` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `penguapan`
--

INSERT INTO `penguapan` (`id`, `kode_kp`, `kode_mesin`, `temperatur`, `kecepatan`, `press`, `status`, `diperbarui`) VALUES
(9, 'M 17022', 'PENGUAPAN', '30', '30', '30', 'FINISH', '2020-05-26 17:16:03'),
(10, 'T 8780', 'PENGUAPAN', '20', '20', '20', 'FINISH', '2020-05-27 12:56:53'),
(11, 'T 8785', 'PENGUAPAN', '20', '20', '20', 'FINISH', '2020-05-27 14:50:15');

-- --------------------------------------------------------

--
-- Table structure for table `pewarnaan`
--

CREATE TABLE `pewarnaan` (
  `id` int(11) NOT NULL,
  `kode_kp` varchar(30) NOT NULL,
  `mesin` varchar(30) NOT NULL,
  `warna` varchar(30) NOT NULL,
  `proses_awal` varchar(30) NOT NULL,
  `proses_akhir` varchar(30) NOT NULL,
  `waktu_mulai` varchar(5) NOT NULL,
  `waktu_berakhir` varchar(5) NOT NULL,
  `jumlah_roll` decimal(10,0) NOT NULL,
  `jumlah_berat` int(11) NOT NULL,
  `status` enum('PROGRESS','FINISH') NOT NULL,
  `diperbarui` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `pewarnaan`
--

INSERT INTO `pewarnaan` (`id`, `kode_kp`, `mesin`, `warna`, `proses_awal`, `proses_akhir`, `waktu_mulai`, `waktu_berakhir`, `jumlah_roll`, `jumlah_berat`, `status`, `diperbarui`) VALUES
(36, 'M 17022', 'PEWARNAAN', '19', 'PEWARNAAN', 'PEWARNAAN', '00:00', '01:00', '5', 150, 'FINISH', '2020-05-26 17:08:32'),
(37, 'T 8780', 'PEWARNAAN', '19', 'PEWARNAAN', 'PEWARNAAN', '01:00', '01:03', '5', 150, 'FINISH', '2020-05-27 12:53:35'),
(38, 'T 8785', 'PEWARNAAN', '19', 'PEWARNAAN', 'PEWARNAAN', '01:00', '02:00', '5', 150, 'FINISH', '2020-05-27 14:30:02');

-- --------------------------------------------------------

--
-- Table structure for table `qc_penguapan`
--

CREATE TABLE `qc_penguapan` (
  `id` int(11) NOT NULL,
  `kode_kp` varchar(30) NOT NULL,
  `koterangan` text NOT NULL,
  `diperbarui` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `qc_penguapan`
--

INSERT INTO `qc_penguapan` (`id`, `kode_kp`, `koterangan`, `diperbarui`) VALUES
(1, 'T 8780', 'kain nya belum kering', '2020-05-27 14:56:43');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `user_id` int(11) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `gambar` varchar(100) NOT NULL,
  `role` enum('ADMIN','KANTOR','GUDANG','PEWARNAAN','DRAYER','STENTER','SETTING','QCSETTING','QCSTENTER','LOGISTIK','M_PEWARNAAN','M_PENGERINGAN','M_PENGUAPAN') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`user_id`, `nama`, `username`, `password`, `gambar`, `role`) VALUES
(1, 'hanif', 'gudang', 'gudang', 'default.jpg', 'GUDANG'),
(2, 'ali', 'kantor', 'kantor', 'default.jpg', 'KANTOR'),
(3, 'faiz', 'root', 'root', 'default.jpg', 'ADMIN'),
(5, 'stenter', 'stenter', 'stenter', 'default.jpg', 'STENTER'),
(6, 'penguapan', 'penguapan', 'penguapan', 'default.jpg', 'SETTING'),
(7, 'qcsetting', 'qcpenguapan', 'qcpenguapan', 'default.jpg', 'QCSETTING'),
(8, 'qcstenter', 'qcstenter', 'qcstenter', 'default.jpg', 'QCSTENTER'),
(9, 'logistik', 'logistik', 'logistik', 'default.jpg', 'LOGISTIK'),
(10, 'REX_DRY', 'REX_DRY', 'REX_DRY', 'default.jpg', 'M_PENGERINGAN'),
(13, 'SATRIA', 'drone498', 'drone498', 'default.jpg', 'M_PEWARNAAN'),
(14, '123drone', '123drone', '123drone', 'default.jpg', 'M_PEWARNAAN'),
(15, 'REX001', 'REX001', 'REX001', 'default.jpg', 'M_PENGERINGAN'),
(16, 'MU-001', 'MU-001', 'MU-001', 'default.jpg', 'M_PENGUAPAN'),
(18, 'coba1', 'power009', 'power009', 'default.jpg', 'M_PEWARNAAN'),
(19, 'pewarnaan', 'pewarnaan', 'pewarnaan', 'default.jpg', 'PEWARNAAN'),
(20, 'pengeringan', 'pengeringan', 'pengeringan', 'default.jpg', 'DRAYER'),
(22, '321power', '321power', '321power', 'default.jpg', 'M_PEWARNAAN'),
(23, 'MU-002', 'MU-002', 'MU-002', 'default.jpg', 'M_PENGUAPAN'),
(24, 'MU-005', 'MU-005', 'MU-005', 'default.jpg', 'M_PENGUAPAN'),
(25, 'MU-003', 'MU-003', 'MU-003', 'default.jpg', 'M_PENGUAPAN');

-- --------------------------------------------------------

--
-- Table structure for table `warna`
--

CREATE TABLE `warna` (
  `id` int(11) NOT NULL,
  `kode_warna` varchar(15) NOT NULL DEFAULT '',
  `nama_warna` varchar(20) DEFAULT NULL,
  `dibuat` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `diperbarui` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `warna`
--

INSERT INTO `warna` (`id`, `kode_warna`, `nama_warna`, `dibuat`, `diperbarui`) VALUES
(19, 'PS 19-3202', 'Merah', '2020-05-26 14:30:25', '2020-05-26 14:30:25');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cup_a`
--
ALTER TABLE `cup_a`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cup_b`
--
ALTER TABLE `cup_b`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cup_c`
--
ALTER TABLE `cup_c`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cup_d`
--
ALTER TABLE `cup_d`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cup_e`
--
ALTER TABLE `cup_e`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `customer`
--
ALTER TABLE `customer`
  ADD PRIMARY KEY (`id_customer`);

--
-- Indexes for table `kp`
--
ALTER TABLE `kp`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_kp` (`kode_kp`);

--
-- Indexes for table `kumpulan_cup`
--
ALTER TABLE `kumpulan_cup`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `logistik`
--
ALTER TABLE `logistik`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pengeringan`
--
ALTER TABLE `pengeringan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `penguapan`
--
ALTER TABLE `penguapan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pewarnaan`
--
ALTER TABLE `pewarnaan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `qc_penguapan`
--
ALTER TABLE `qc_penguapan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `warna`
--
ALTER TABLE `warna`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cup_a`
--
ALTER TABLE `cup_a`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;
--
-- AUTO_INCREMENT for table `cup_b`
--
ALTER TABLE `cup_b`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;
--
-- AUTO_INCREMENT for table `cup_c`
--
ALTER TABLE `cup_c`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;
--
-- AUTO_INCREMENT for table `cup_d`
--
ALTER TABLE `cup_d`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;
--
-- AUTO_INCREMENT for table `cup_e`
--
ALTER TABLE `cup_e`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;
--
-- AUTO_INCREMENT for table `customer`
--
ALTER TABLE `customer`
  MODIFY `id_customer` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
--
-- AUTO_INCREMENT for table `kp`
--
ALTER TABLE `kp`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;
--
-- AUTO_INCREMENT for table `kumpulan_cup`
--
ALTER TABLE `kumpulan_cup`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;
--
-- AUTO_INCREMENT for table `logistik`
--
ALTER TABLE `logistik`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
--
-- AUTO_INCREMENT for table `pengeringan`
--
ALTER TABLE `pengeringan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;
--
-- AUTO_INCREMENT for table `penguapan`
--
ALTER TABLE `penguapan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;
--
-- AUTO_INCREMENT for table `pewarnaan`
--
ALTER TABLE `pewarnaan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;
--
-- AUTO_INCREMENT for table `qc_penguapan`
--
ALTER TABLE `qc_penguapan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;
--
-- AUTO_INCREMENT for table `warna`
--
ALTER TABLE `warna`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
