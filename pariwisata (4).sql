-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 04 Des 2024 pada 17.22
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
-- Struktur dari tabel `adminn`
--

CREATE TABLE `adminn` (
  `admin_ID` char(2) NOT NULL,
  `admin_USER` char(30) NOT NULL,
  `admin_PASS` char(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `adminn`
--

INSERT INTO `adminn` (`admin_ID`, `admin_USER`, `admin_PASS`) VALUES
('11', 'Paes', '202cb962ac59075b964b07152d234b70');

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
('B001', 'Gunung Merapi', ' Gunung Merapi adalah salah satu gunung berapi paling aktif di Indonesia', 'Media Sosial', 'KW01', '608bbe9b524d4.jpg'),
('B002', 'Pantai Parangtritis', 'Salah satu pantai paling terkenal di Yogyakarta, terkenal dengan pasir hitamnya dan mitos mengenai Nyi Roro Kidul', 'Media Sosial', 'KW01', 'pantai_parangtritis_jogja.jpeg'),
('B003', 'Gua Jomblang', 'Gua vertikal yang terletak di Gunungkidul, terkenal dengan fenomena cahaya yang masuk ke dalam gua ', 'Media Sosial', 'KW01', '251.png'),
('B004', 'Hutan Pinus Mangunan', 'Terletak di daerah Dlingo, Bantul, hutan pinus ini menawarkan pemandangan yang sangat instagramable dengan pohon pinus', 'Media Sosial', 'KW01', '288.jpg'),
('B005', 'Keraton Yogyakarta', 'Keraton Yogyakarta, atau Istana Sultan, adalah pusat kebudayaan dan pemerintahan Kerajaan Ngayogyakarta Hadiningrat', 'Media Sosial', 'KW02', 'page_20210805_064132.jpg'),
('B006', 'Taman Sari', 'Taman Sari adalah kompleks taman dan istana air yang dibangun oleh Sultan Hamengkubuwono I pada abad ke-18', 'Media Sosial', 'KW02', 'Taman_sari_jogja.jpg'),
('B007', 'Candi Prambanan', 'Candi Prambanan adalah kompleks candi Hindu terbesar di Indonesia, dibangun pada abad ke-9', 'Media Sosial', 'KW02', 'candi-prambanan_169.jpeg'),
('B008', 'Malioboro', 'Jalan Malioboro adalah pusat kehidupan kota Yogyakarta yang kaya akan budaya dan tradisi', 'Media Sosial', 'KW02', 'malioboro.jpg'),
('B009', 'Gudeg', ' Gudeg adalah makanan khas Yogyakarta yang terbuat dari nangka muda yang dimasak dengan santan dan rempah-rempah ', 'Media Sosial', 'KW03', 'gudeg-2.jpg'),
('B010', 'Bakpia Pathok', ' Kue bulat berisi kacang hijau yang manis dan dibalut dengan kulit tipis, bakpia menjadi oleh-oleh khas Yogyakarta  ', 'Media Sosial', 'KW03', 'pathok-25-by-@bakpia25_official.jpg'),
('B011', 'Sate Klathak', 'Sate kambing khas Yogyakarta ini memiliki cita rasa gurih yang sederhana, hanya dibumbui dengan garam dan merica', 'Media Sosial', 'KW03', '62abd136f1f5f.jpeg'),
('B012', 'Nasi Kucing', 'Nasi dengan porsi kecil yang dibungkus daun pisang atau plastik, biasanya disajikan dengan sambal, ayam, dan telur', 'Media Sosial', 'KW03', 'Nasi-Kucing.jpg');

-- --------------------------------------------------------

--
-- Struktur dari tabel `booking`
--

CREATE TABLE `booking` (
  `subjudul` text NOT NULL,
  `judul` text NOT NULL,
  `isidestinasi` text NOT NULL,
  `gambarharga` text NOT NULL,
  `isiharga` text NOT NULL,
  `isitransportasi` text NOT NULL,
  `foto` text NOT NULL,
  `lokasi` text NOT NULL,
  `rating` text NOT NULL,
  `people` text NOT NULL,
  `tanggal` text NOT NULL,
  `juduldestinasi` text NOT NULL,
  `gambardestinasi` text NOT NULL,
  `judulharga` text NOT NULL,
  `judultransportasi` text NOT NULL,
  `gambartransportasi` text NOT NULL,
  `aktivitas` text NOT NULL,
  `nextaktivitas` text NOT NULL,
  `persen` text NOT NULL,
  `teks` text NOT NULL,
  `booking_ID` char(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `booking`
--

INSERT INTO `booking` (`subjudul`, `judul`, `isidestinasi`, `gambarharga`, `isiharga`, `isitransportasi`, `foto`, `lokasi`, `rating`, `people`, `tanggal`, `juduldestinasi`, `gambardestinasi`, `judulharga`, `judultransportasi`, `gambartransportasi`, `aktivitas`, `nextaktivitas`, `persen`, `teks`, `booking_ID`) VALUES
('My Trip My Adventure', 'Enjoy The Trip To Jogja Together', 'Trip ke Jogja pasti seru! Ayo pilih destinasi bareng: mau sunrise di Borobudur, Lava Tour di Merapi, atau santai di pantai-pantai Gunungkidul? Let\\\'s decide together!\'', 'images.png', '100000', '✈ Airplane 🚊 Train  🚗 Car', 'yogya.jpg', 'Yogyakarta, Indonesia', '⭐⭐⭐⭐⭐', '50 people going', '14-16 June | by Intan Ardiani', 'Destination List', 'lokasii.png', 'Price Trip', 'Transportation', 'trans.png', 'On Going', 'Trip To Bali', '70', 'Completed', 'b100');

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
  `destinasi_FOTO` text NOT NULL,
  `harga` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `destinasiwisata`
--

INSERT INTO `destinasiwisata` (`destinasi_ID`, `destinasi_NAMA`, `destinasi_ALAMAT`, `destinasi_KET`, `kecamatan_ID`, `destinasi_FOTO`, `harga`) VALUES
('D001', 'Candi Borobudur', 'Jalan Badrawati, Kecamatan Borobudur, Kabupaten Magelang, Jawa Tengah', 'Candi Borobudur adalah salah satu situs warisan dunia UNESCO yang paling terkenal di dunia. ', 'KC01', 'candi.jpg', '1.000.000'),
('D002', 'Pantai Parangtritis', 'Kalurahan Parangtritis, Kapanéwon Kretek, Kabupaten Bantul, DIY', 'p', 'KC02', 'Pantai-Parangtritis.jpg', '2.000.000'),
('D003', 'hutan pinus mangunan', 'Jl raya Jl. Hutan Pinus Nganjir, Mangunan, Kec. Dlingo, Kabupaten Bantul, DIY', 'p', 'KC03', 'Hutan-Pinus-Mangunan-1.jpg', '');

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
('B001', 'Bantul', 'P003', '288.jpg'),
('B002', 'Gunungkidul', 'P003', 'Malioboro-is-the-most-famous-street-in-Yogyakarta.png'),
('B003', 'Patehan', 'P003', 'taman-sari_169.png');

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
('KW01', 'Alam', 'Yogyakarta memiliki beragam bentang alam, dari dataran rendah hingga pegunungan.', '076642300_1552532855-foto_HL.jpg'),
('KW02', 'Budaya', 'Yogyakarta dikenal sebagai pusat kebudayaan di Indonesia, dengan warisan tradisi yang kaya dan keunikan ', 'images.jpg'),
('KW03', 'Kuliner', 'Yogyakarta terkenal sebagai surga kuliner dengan cita rasa khas yang menggambarkan budaya lokal.', 'gudeg_169.jpeg');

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
('KC01', 'Borobudur', 'B002', 'yogya.jpg'),
('KC02', 'Kretek', 'B002', 'pantai_parangtritis_jogja.jpeg'),
('KC03', 'Dlingo', 'B003', '288.jpg');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengalaman`
--

CREATE TABLE `pengalaman` (
  `JUDUL_TRAVEL` varchar(120) NOT NULL,
  `SUB_JUDUL` varchar(120) NOT NULL,
  `KETERANGAN` varchar(120) NOT NULL,
  `LINK_VIDEO` varchar(120) NOT NULL,
  `FOTO_TRAVEL` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pengalaman`
--

INSERT INTO `pengalaman` (`JUDUL_TRAVEL`, `SUB_JUDUL`, `KETERANGAN`, `LINK_VIDEO`, `FOTO_TRAVEL`) VALUES
('YOGYAKARTA EXPLORER', 'Mengenal Keistimewaan Yogyakarta', 'Filosofi Hidup Yogyakarta', 'https://www.youtube.com/embed/Np3p39cpW5A?si=t4nKZ81O0mzE305x', 'jogja.png');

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
('P001', 'Jawa Timur', 'jatimpark.jpeg'),
('P002', 'DKI Jakarta', 'provinsi_jakarta.jpg'),
('P003', 'Jawa Tengah', 'malioboro.jpg');

-- --------------------------------------------------------

--
-- Struktur dari tabel `testimoni`
--

CREATE TABLE `testimoni` (
  `testimoni_ID` char(4) NOT NULL,
  `testimoni_JUDUL` varchar(50) NOT NULL,
  `testimoni_FOTO` text NOT NULL,
  `testimoni_ISI` varchar(255) NOT NULL,
  `testimoni_NAMA` varchar(255) NOT NULL,
  `testimoni_KOTANEGARA` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `testimoni`
--

INSERT INTO `testimoni` (`testimoni_ID`, `testimoni_JUDUL`, `testimoni_FOTO`, `testimoni_ISI`, `testimoni_NAMA`, `testimoni_KOTANEGARA`) VALUES
('T001', 'Keajaiban Borobudur', 'taylor.jpg', 'Pengalaman Tak Terlupakan Menyaksikan Keindahan Candi Buddha Terbesar di Dunia 9/10', 'Taylor Swift', 'New York, Amerika Serikat'),
('T002', 'Jalan-Jalan ke Malioboro', 'lauv.jpg', 'Saya sangat menikmati kunjungan ke Malioboro! Deretan toko dan pedagang kaki lima menawarkan berbagai barang khas Yogyakarta, terutama batik dan kerajinan tangan yang unik 10/10', 'Lauv', 'Paris, Prancis'),
('T003', 'Pesona Gunung Merapi', 'billie.jpg', 'Gunung Merapi adalah salah satu tempat yang paling memukau yang pernah saya kunjungi. Dari kejauhan, gunung ini terlihat seperti raksasa yang diam, namun penuh dengan energi yang tersimpan.', 'billie eilish ', 'London, Inggris'),
('T004', 'Menyusuri Pasir Pantai Parangtritis', 'WhatsApp Image 2024-11-28 at 16.02.57_32ddec00.jpg', 'Pantai Parangtritis memberikan pengalaman yang tak terlupakan. Saat berjalan menyusuri pasir pantainya, saya merasakan ketenangan luar biasa.', 'Earlene Jovanka', 'Jakarta, Indonesia');

-- --------------------------------------------------------

--
-- Struktur dari tabel `travel`
--

CREATE TABLE `travel` (
  `ID_TRAVEL` int(11) NOT NULL,
  `JUDUL_TRAVEL` varchar(120) NOT NULL,
  `SUB_JUDUL` varchar(120) NOT NULL,
  `KETERANGAN` varchar(120) NOT NULL,
  `LINK_VIDEO` varchar(120) NOT NULL,
  `FOTO` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `adminn`
--
ALTER TABLE `adminn`
  ADD PRIMARY KEY (`admin_ID`);

--
-- Indeks untuk tabel `berita`
--
ALTER TABLE `berita`
  ADD PRIMARY KEY (`berita_ID`);

--
-- Indeks untuk tabel `booking`
--
ALTER TABLE `booking`
  ADD PRIMARY KEY (`booking_ID`);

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
-- Indeks untuk tabel `pengalaman`
--
ALTER TABLE `pengalaman`
  ADD PRIMARY KEY (`JUDUL_TRAVEL`);

--
-- Indeks untuk tabel `provinsi`
--
ALTER TABLE `provinsi`
  ADD PRIMARY KEY (`provinsi_ID`);

--
-- Indeks untuk tabel `testimoni`
--
ALTER TABLE `testimoni`
  ADD PRIMARY KEY (`testimoni_ID`);

--
-- Indeks untuk tabel `travel`
--
ALTER TABLE `travel`
  ADD PRIMARY KEY (`ID_TRAVEL`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
