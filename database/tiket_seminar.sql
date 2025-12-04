-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 30 Nov 2025 pada 18.09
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
-- Database: `tiket_seminar`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `events`
--

CREATE TABLE `events` (
  `id` int(11) NOT NULL,
  `title` varchar(30) DEFAULT NULL,
  `description` varchar(200) DEFAULT NULL,
  `image_url` varchar(50) DEFAULT NULL,
  `date_e` date DEFAULT NULL,
  `lokasi` varchar(25) DEFAULT NULL,
  `kategori` varchar(25) DEFAULT NULL,
  `jam` time NOT NULL,
  `harga` int(11) NOT NULL,
  `jam_akhir` time DEFAULT NULL,
  `detail_lokasi` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `events`
--

INSERT INTO `events` (`id`, `title`, `description`, `image_url`, `date_e`, `lokasi`, `kategori`, `jam`, `harga`, `jam_akhir`, `detail_lokasi`) VALUES
(12, 'GODIGITAL', 'menangkal banjirr ', 'event_1764227226.jpg', '2025-11-30', 'jakarta', 'education', '16:00:00', 90, '20:00:00', 'jakarta utara'),
(13, 'POLITIK', 'tentang demoo', 'event_1764227307.jpg', '2025-11-29', 'jakarta', 'education', '18:00:00', 80000, '22:00:00', 'jakarta pusat'),
(14, 'hijrah', 'dari jahat menjadi baik', 'event_1764227434.jpg', '2025-12-02', 'bekasi', 'healthy', '08:00:00', 30000, '12:00:00', 'bekasi utara'),
(15, 'PERSAINGAN PASAR', 'tentang perdagangan', 'event_1764227563.jpg', '2025-12-03', 'depok', 'technology', '15:00:00', 70000, '18:00:00', 'universitas indonesia');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategori`
--

CREATE TABLE `kategori` (
  `id` int(11) NOT NULL,
  `nama_kategori` varchar(50) NOT NULL,
  `deskripsi` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kategori`
--

INSERT INTO `kategori` (`id`, `nama_kategori`, `deskripsi`) VALUES
(1, 'education', 'Kategori untuk acara pendidikan dan pelatihan'),
(2, 'technology', 'Kategori untuk acara teknologi dan IT'),
(3, 'healthy', 'Kategori untuk acara kesehatan dan kecantikan');

-- --------------------------------------------------------

--
-- Struktur dari tabel `lokasi`
--

CREATE TABLE `lokasi` (
  `id` int(11) NOT NULL,
  `nama_lokasi` varchar(50) NOT NULL,
  `keterangan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `lokasi`
--

INSERT INTO `lokasi` (`id`, `nama_lokasi`, `keterangan`) VALUES
(1, 'jakarta', 'DKI Jakarta'),
(2, 'bogor', 'Kota Bogor'),
(3, 'depok', 'Kota Depok'),
(4, 'tangerang', 'Kota Tangerang'),
(5, 'bekasi', 'Kota Bekasi');

-- --------------------------------------------------------

--
-- Struktur dari tabel `transaksi`
--

CREATE TABLE `transaksi` (
  `id` int(11) NOT NULL,
  `seminar_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `total_harga` int(11) NOT NULL,
  `bukti_bayar` varchar(255) DEFAULT NULL,
  `catatan` text DEFAULT NULL,
  `status` varchar(50) DEFAULT 'menunggu',
  `status_bayar` enum('pending','menunggu_verifikasi','lunas') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `transaksi`
--

INSERT INTO `transaksi` (`id`, `seminar_id`, `user_id`, `jumlah`, `payment_method`, `total_harga`, `bukti_bayar`, `catatan`, `status`, `status_bayar`) VALUES
(35, 14, 9, 3, 'ewallet', 90000, 'bukti_35_1764522447.jpeg', '55555555555555555', 'approved', 'lunas');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `firstname` varchar(15) DEFAULT NULL,
  `lastname` varchar(15) DEFAULT NULL,
  `email` varchar(50) DEFAULT NULL,
  `password` varchar(100) DEFAULT NULL,
  `reset_token` varchar(255) DEFAULT NULL,
  `reset_token_expire` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `firstname`, `lastname`, `email`, `password`, `reset_token`, `reset_token_expire`) VALUES
(7, 'admin', 'wajib admin', 'admin@gmail.com', '7f1de29e6da19d22b51c68001e7e0e54', NULL, NULL),
(8, 'user', 'wajib user', 'user@gmail.com', '202cb962ac59075b964b07152d234b70', NULL, NULL),
(9, 'hfhf', 'sdcdc', 'tumbaltum94@gmail.com', '333222170ab9edca4785c39f55221fe7', NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `lokasi`
--
ALTER TABLE `lokasi`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `events`
--
ALTER TABLE `events`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT untuk tabel `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `lokasi`
--
ALTER TABLE `lokasi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
