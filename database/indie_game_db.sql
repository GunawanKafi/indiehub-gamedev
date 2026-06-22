-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 22 Jun 2026 pada 15.36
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
-- Database: `indie_game_db`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `devlogarticle`
--

CREATE TABLE `devlogarticle` (
  `id_artikel` int(11) NOT NULL,
  `id_game` int(11) NOT NULL,
  `judul_artikel` varchar(255) NOT NULL,
  `konten` text NOT NULL,
  `tanggal_publikasi` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `devlogarticle`
--

INSERT INTO `devlogarticle` (`id_artikel`, `id_game`, `judul_artikel`, `konten`, `tanggal_publikasi`) VALUES
(1, 3, 'Update 1.20', 'penambahan mekanik game', '0000-00-00'),
(2, 5, 'Update 1.20', 'menambahkan banyak fitur', '0000-00-00');

-- --------------------------------------------------------

--
-- Struktur dari tabel `gameproject`
--

CREATE TABLE `gameproject` (
  `id_game` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `judul` varchar(150) NOT NULL,
  `genre` varchar(50) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `cover_image_url` varchar(255) DEFAULT NULL,
  `file_build_url` varchar(255) DEFAULT NULL,
  `ukuran_file` float DEFAULT NULL,
  `tanggal_unggah` date DEFAULT NULL,
  `status` enum('Pending','Draft','Published','Banned') DEFAULT 'Pending',
  `jumlah_download` int(11) DEFAULT 0,
  `jumlah_view` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `gameproject`
--

INSERT INTO `gameproject` (`id_game`, `id_user`, `judul`, `genre`, `deskripsi`, `cover_image_url`, `file_build_url`, `ukuran_file`, `tanggal_unggah`, `status`, `jumlah_download`, `jumlah_view`) VALUES
(1, 1, 'EVIL', 'RPG', 'Game ini menceritakan tentang kekuatan jahat yang menyelimuti dunia', NULL, 'evil.zip', 0.637813, '2026-06-15', 'Banned', 0, 0),
(2, 1, 'EVIL', 'RPG', 'Game ini menceritakan tentang kekuatan jahat yang menyelimuti dunia', NULL, 'evil.zip', 0.637813, '2026-06-15', 'Published', 0, 7),
(3, 4, 'Bermain di kampus', 'Platformer', 'seorang mahasiswa yang sedang bermain di kampus', NULL, 'kampus.zip', 0.0290565, '2026-06-15', 'Published', 1, 23),
(4, 2, 'Luar Biasa', 'RPG', 'Luar Biasa Banget', NULL, 'luar-biasa.zip', 0.0506983, '2026-06-20', 'Pending', 0, 0),
(5, 4, 'Aku dan Tugas Besar', 'Puzzle', 'Tugas Besar Aku Sangat Banyakkkkk', NULL, 'tugas.zip', 4.48612, '2026-06-22', 'Published', 0, 4);

-- --------------------------------------------------------

--
-- Struktur dari tabel `komentar`
--

CREATE TABLE `komentar` (
  `id_komentar` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `id_game` int(11) NOT NULL,
  `isi_komentar` text NOT NULL,
  `tanggal_post` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `komentar`
--

INSERT INTO `komentar` (`id_komentar`, `id_user`, `id_game`, `isi_komentar`, `tanggal_post`) VALUES
(1, 3, 3, 'mantap sekali game nya, sungguh luar biasa', '2026-06-20 12:27:02');

-- --------------------------------------------------------

--
-- Struktur dari tabel `studioprofile`
--

CREATE TABLE `studioprofile` (
  `id_studio` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `nama_studio` varchar(255) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `logo_url` varchar(255) DEFAULT NULL,
  `trust_score` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `studioprofile`
--

INSERT INTO `studioprofile` (`id_studio`, `id_user`, `nama_studio`, `deskripsi`, `logo_url`, `trust_score`) VALUES
(1, 4, 'gamers gabut', 'terdiri dari tim sebuah gamers yang gabut', '', 0),
(2, 2, 'hayyuk', 'hayyuk', '', 0);

-- --------------------------------------------------------

--
-- Struktur dari tabel `user`
--

CREATE TABLE `user` (
  `id_user` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `tanggal_daftar` date DEFAULT NULL,
  `role` enum('Admin','Creator','Player') DEFAULT 'Player'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `user`
--

INSERT INTO `user` (`id_user`, `username`, `email`, `password`, `tanggal_daftar`, `role`) VALUES
(1, 'CreatorSatu', 'creator@test.com', 'password123', '2026-06-15', 'Creator'),
(2, 'kafiagungg', 'uhuy@gmail.com', '$2y$10$y0CN1DFHHoFKecrlQuaOVunxNIAws1Ljiav2JXLljJZapzLp631Cq', '2026-06-15', 'Admin'),
(3, 'kafi', 'kafi@gmail.com', '$2y$10$t58L3w2BXmmigQeq8szywOFI48hyN0YlLfMmyO7AwkK2eAfGM4ngi', '2026-06-15', 'Player'),
(4, 'creator', 'creator@gmail.com', '$2y$10$ZtqGEc4NxdQlZ4d7qPfjT.O6OyasHpRLDAf9Bl4vqL3VKUNy1jxtS', '2026-06-15', 'Creator');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `devlogarticle`
--
ALTER TABLE `devlogarticle`
  ADD PRIMARY KEY (`id_artikel`),
  ADD KEY `id_game` (`id_game`);

--
-- Indeks untuk tabel `gameproject`
--
ALTER TABLE `gameproject`
  ADD PRIMARY KEY (`id_game`),
  ADD KEY `id_user` (`id_user`);

--
-- Indeks untuk tabel `komentar`
--
ALTER TABLE `komentar`
  ADD PRIMARY KEY (`id_komentar`),
  ADD KEY `id_user` (`id_user`),
  ADD KEY `id_game` (`id_game`);

--
-- Indeks untuk tabel `studioprofile`
--
ALTER TABLE `studioprofile`
  ADD PRIMARY KEY (`id_studio`),
  ADD KEY `id_user` (`id_user`);

--
-- Indeks untuk tabel `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `devlogarticle`
--
ALTER TABLE `devlogarticle`
  MODIFY `id_artikel` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `gameproject`
--
ALTER TABLE `gameproject`
  MODIFY `id_game` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `komentar`
--
ALTER TABLE `komentar`
  MODIFY `id_komentar` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `studioprofile`
--
ALTER TABLE `studioprofile`
  MODIFY `id_studio` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `user`
--
ALTER TABLE `user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `devlogarticle`
--
ALTER TABLE `devlogarticle`
  ADD CONSTRAINT `devlogarticle_ibfk_1` FOREIGN KEY (`id_game`) REFERENCES `gameproject` (`id_game`);

--
-- Ketidakleluasaan untuk tabel `gameproject`
--
ALTER TABLE `gameproject`
  ADD CONSTRAINT `gameproject_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `user` (`id_user`);

--
-- Ketidakleluasaan untuk tabel `komentar`
--
ALTER TABLE `komentar`
  ADD CONSTRAINT `komentar_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `user` (`id_user`) ON DELETE CASCADE,
  ADD CONSTRAINT `komentar_ibfk_2` FOREIGN KEY (`id_game`) REFERENCES `gameproject` (`id_game`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `studioprofile`
--
ALTER TABLE `studioprofile`
  ADD CONSTRAINT `studioprofile_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `user` (`id_user`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
