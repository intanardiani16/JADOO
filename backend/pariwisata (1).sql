-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 12 Nov 2024 pada 08.06
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pariwisata`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `berita`
--

CREATE TABLE `berita` (
  `berita_ID` char(4) NOT NULL,
  `berita_JUDUL` char(255) NOT NULL,
  `berita_ISI` varchar(120) NOT NULL,
  `berita_SUMBER` char(50) NOT NULL,
  `kategori_ID` char(4) NOT NULL,
  `berita_FOTO` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `berita`
--

INSERT INTO `berita` (`berita_ID`, `berita_JUDUL`, `berita_ISI`, `berita_SUMBER`, `kategori_ID`, `berita_FOTO`) VALUES
('B001', 'Wisata Jawa Tengah', 'Pusat oleh oleh murah', 'Media Sosial', 'K001', 'malioboro.jpg'),
('B002', 'Wisata Jawa Timur', 'Taman Bermain', 'Media Sosial', 'K002', 'jatimpark.jpeg');

-- --------------------------------------------------------

--
-- Struktur dari tabel `destinasiwisata`
--

CREATE TABLE `destinasiwisata` (
  `destinasi_ID` char(4) NOT NULL,
  `destinasi_NAMA` varchar(50) NOT NULL,
  `destinasi_ALAMAT` varchar(120) NOT NULL,
  `destinasi_KET` varchar(120) NOT NULL,
  `kecamatan_ID` char(4) NOT NULL,
  `destinasi_FOTO` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `destinasiwisata`
--

INSERT INTO `destinasiwisata` (`destinasi_ID`, `destinasi_NAMA`, `destinasi_ALAMAT`, `destinasi_KET`, `kecamatan_ID`, `destinasi_FOTO`) VALUES
('D001', 'Titik Nol Malioboro', 'Gunungkidul Malioboro', 'Pusat perbelanjaan', 'KC02', 'malioboro.jpg'),
('D002', 'Jatimpark', 'Batu Malang', 'taman bermain', 'KC01', 'jatimpark.jpeg');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kabupaten`
--

CREATE TABLE `kabupaten` (
  `kabupaten_ID` char(4) NOT NULL,
  `kabupaten_NAMA` varchar(50) NOT NULL,
  `provinsi_ID` char(4) NOT NULL,
  `kabupaten_FOTO` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kabupaten`
--

INSERT INTO `kabupaten` (`kabupaten_ID`, `kabupaten_NAMA`, `provinsi_ID`, `kabupaten_FOTO`) VALUES
('KB01', 'Gunungkidul', 'P001', 'malioboro.jpg'),
('KB02', 'MH Thamrin', 'P002', 'kabupaten_jakarta_barat.jpg');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategori`
--

CREATE TABLE `kategori` (
  `kategori_ID` char(4) NOT NULL,
  `kategori_NAMA` char(30) NOT NULL,
  `kategori_KET` varchar(120) NOT NULL,
  `kategori_FOTO` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kategori`
--

INSERT INTO `kategori` (`kategori_ID`, `kategori_NAMA`, `kategori_KET`, `kategori_FOTO`) VALUES
('K001', 'Malioboro', 'Pusat perbelanjaan', 'malioboro.jpg'),
('K002', 'Jatimpark', 'Wahana Permainan', 'jatimpark.jpeg'),
('K003', 'Farmhouse', 'Tempat Permainan', 'farmhouse.jpg');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kecamatan`
--

CREATE TABLE `kecamatan` (
  `kecamatan_ID` varchar(4) NOT NULL,
  `kecamatan_NAMA` char(50) NOT NULL,
  `kabupaten_ID` varchar(4) NOT NULL,
  `kecamatan_FOTO` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kecamatan`
--

INSERT INTO `kecamatan` (`kecamatan_ID`, `kecamatan_NAMA`, `kabupaten_ID`, `kecamatan_FOTO`) VALUES
('KC01', 'Mantrijeron', 'KB01', 'malioboro.jpg'),
('KC02', 'Menteng', 'KB02', 'provinsi_jakarta.jpg');

-- --------------------------------------------------------

--
-- Struktur dari tabel `provinsi`
--

CREATE TABLE `provinsi` (
  `provinsi_ID` char(4) NOT NULL,
  `provinsi_NAMA` varchar(50) NOT NULL,
  `provinsi_FOTO` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `provinsi`
--

INSERT INTO `provinsi` (`provinsi_ID`, `provinsi_NAMA`, `provinsi_FOTO`) VALUES
('P001', 'Jawa Timur', 'jawa_tengah.jpg'),
('P002', 'DKI Jakarta', 'provinsi_jakarta.jpg');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `berita`
--
ALTER TABLE `berita`
  ADD PRIMARY KEY (`berita_ID`);

--
-- Indeks untuk tabel `destinasiwisata`
--
ALTER TABLE `destinasiwisata`
  ADD PRIMARY KEY (`destinasi_ID`);

--
-- Indeks untuk tabel `kabupaten`
--
ALTER TABLE `kabupaten`
  ADD PRIMARY KEY (`kabupaten_ID`);

--
-- Indeks untuk tabel `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`kategori_ID`);

--
-- Indeks untuk tabel `kecamatan`
--
ALTER TABLE `kecamatan`
  ADD PRIMARY KEY (`kecamatan_ID`);

--
-- Indeks untuk tabel `provinsi`
--
ALTER TABLE `provinsi`
  ADD PRIMARY KEY (`provinsi_ID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
