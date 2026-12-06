-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 01 Des 2026 pada 13.50
-- Versi server: 10.4.21-MariaDB
-- Versi PHP: 7.3.31

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ujian_devin`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `nama_kelas`
--

CREATE TABLE `nama_kelas` (
  `no` int(11) NOT NULL,
  `kode` varchar(50) NOT NULL,
  `kompeten` varchar(50) NOT NULL,
  `nis` varchar(50) NOT NULL,
  `nama` varchar(20) NOT NULL,
  `tahun_angkatan` varchar(10) NOT NULL,
  `file_foto` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `nama_kelas`
--

INSERT INTO `nama_kelas` (`no`, `kode`, `kompeten`, `nis`, `nama`, `tahun_angkatan`, `file_foto`) VALUES
(1, 'k01', 'SIJA', '1001001', 'Albert', '2025', 'gb.jpg'),
(2, 'k01', 'SIJA', '1001002', 'Raka', '2024', 'gb1.jpg'),
(0, '', 'SIJA', '100220', 'banyu tamvan', '2028', ''),
(0, '', '', '100220', 'Fiqrul Shafwaan', '2028', ''),
(0, '', '', '', '', '', ''),
(0, '', '', '100220', 'DEVIN HARDIANSYAH', '2028', ''),
(0, '', '', '100220', 'banyu', '2028', ''),
(0, 'k01', 'SIJA', '100220', 'Fiqrul Shafwaan', '2028', 'Screenshot (3).png'),
(0, 'k01', 'SIJA', '100220', 'anjay', '2028', 'Screenshot (3).png');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
