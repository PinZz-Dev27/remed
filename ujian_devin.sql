-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 06 Des 2026 pada 13.58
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
-- Struktur dari tabel `kategori_kelompok`
--

CREATE TABLE `kategori_kelompok` (
  `no` int(10) DEFAULT NULL,
  `kode` varchar(30) NOT NULL,
  `kompetensi` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `kategori_kelompok`
--

INSERT INTO `kategori_kelompok` (`no`, `kode`, `kompetensi`) VALUES
(1, 'k01', 'SIJA'),
(2, 'k02', 'TKJ'),
(3, 'k03', 'RPL'),
(4, 'k04', 'DKV');

-- --------------------------------------------------------

--
-- Struktur dari tabel `login_user`
--

CREATE TABLE `login_user` (
  `no` int(11) NOT NULL,
  `user` varchar(50) NOT NULL,
  `password` int(11) NOT NULL,
  `status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `login_user`
--

INSERT INTO `login_user` (`no`, `user`, `password`, `status`) VALUES
(1, 'admin', 1234, 0),
(2, 'guest', 1234, 1);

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
(2, 'k01', 'SIJA', '1001002', 'Raka', '2024', 'gb1.jpg'),
(8, 'k01', 'SIJA', '100220', 'Fiqrul Shafwaan', '2028', 'Screenshot (3).png'),
(9, 'k01', 'SIJA', '100220', 'anjay', '2028', 'Screenshot (3).png'),
(10, 'k02', 'TKJ', '100220', 'kaiza', '2030', 'Screenshot 2026-12-02 121939.png');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `nama_kelas`
--
ALTER TABLE `nama_kelas`
  ADD PRIMARY KEY (`no`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `nama_kelas`
--
ALTER TABLE `nama_kelas`
  MODIFY `no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
