-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 14 Nov 2025 pada 19.14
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
-- Database: `db_hotel`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `bookings`
--

CREATE TABLE `bookings` (
  `booking_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `room_id` int(11) NOT NULL,
  `tanggal_check_in` date NOT NULL,
  `tanggal_check_out` date NOT NULL,
  `total_bayar` decimal(10,2) NOT NULL,
  `status_booking` enum('Pending','Confirmed','Cancelled') NOT NULL DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `bookings`
--

INSERT INTO `bookings` (`booking_id`, `user_id`, `room_id`, `tanggal_check_in`, `tanggal_check_out`, `total_bayar`, `status_booking`, `created_at`) VALUES
(9, 5, 1, '2025-11-14', '2025-11-15', 350000.00, 'Confirmed', '2025-11-14 13:17:06'),
(10, 5, 3, '2025-11-15', '2025-11-16', 550000.00, 'Confirmed', '2025-11-14 13:20:21'),
(11, 5, 4, '2025-11-27', '2025-11-29', 2400000.00, 'Confirmed', '2025-11-14 17:33:23');

-- --------------------------------------------------------

--
-- Struktur dari tabel `payments`
--

CREATE TABLE `payments` (
  `payment_id` int(11) NOT NULL,
  `booking_id` int(11) NOT NULL,
  `metode_bayar` varchar(50) DEFAULT NULL,
  `jumlah_bayar` decimal(10,2) NOT NULL,
  `status_bayar` enum('Pending','Success','Failed') NOT NULL DEFAULT 'Pending',
  `bukti_bayar` varchar(255) DEFAULT NULL,
  `tanggal_bayar` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `payments`
--

INSERT INTO `payments` (`payment_id`, `booking_id`, `metode_bayar`, `jumlah_bayar`, `status_bayar`, `bukti_bayar`, `tanggal_bayar`) VALUES
(6, 9, NULL, 350000.00, 'Success', 'payment_6_1763126234.png', NULL),
(7, 10, NULL, 550000.00, 'Success', 'payment_7_1763126428.png', NULL),
(8, 11, NULL, 2400000.00, 'Pending', 'payment_8_1763143091.png', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `reviews`
--

CREATE TABLE `reviews` (
  `review_id` int(11) NOT NULL,
  `booking_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `rating` int(11) NOT NULL CHECK (`rating` >= 1 and `rating` <= 5),
  `komentar` text DEFAULT NULL,
  `tanggal_review` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `reviews`
--

INSERT INTO `reviews` (`review_id`, `booking_id`, `user_id`, `rating`, `komentar`, `tanggal_review`) VALUES
(2, 9, 5, 5, 'adadwd', '2025-11-14 13:18:24'),
(3, 10, 5, 5, 'keren bangett', '2025-11-14 15:07:16');

-- --------------------------------------------------------

--
-- Struktur dari tabel `rooms`
--

CREATE TABLE `rooms` (
  `room_id` int(11) NOT NULL,
  `room_type_id` int(11) NOT NULL,
  `nomor_kamar` varchar(10) NOT NULL,
  `status` enum('Available','Under Maintenance') NOT NULL DEFAULT 'Available'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `rooms`
--

INSERT INTO `rooms` (`room_id`, `room_type_id`, `nomor_kamar`, `status`) VALUES
(1, 1, '101', 'Available'),
(2, 1, '102', 'Available'),
(3, 2, '201', 'Available'),
(4, 3, '301', 'Available');

-- --------------------------------------------------------

--
-- Struktur dari tabel `room_types`
--

CREATE TABLE `room_types` (
  `room_type_id` int(11) NOT NULL,
  `nama_tipe` varchar(100) NOT NULL,
  `harga_per_malam` decimal(10,2) NOT NULL,
  `deskripsi_tipe` text DEFAULT NULL,
  `foto_utama` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `room_types`
--

INSERT INTO `room_types` (`room_type_id`, `nama_tipe`, `harga_per_malam`, `deskripsi_tipe`, `foto_utama`) VALUES
(1, 'Standard Room', 350000.00, 'Kamar standar dengan fasilitas dasar, TV, AC, dan kamar mandi pribadi.', 'kamar 2 kasur.jpg'),
(2, 'Deluxe Room', 550000.00, 'Kamar yang lebih luas dengan pemandangan kota, sofa kecil, dan bathtub.', 'kamar solo.jpg'),
(3, 'Presidential Suite', 1200000.00, 'Fasilitas termewah kami dengan ruang tamu terpisah, pemandangan terbaik, dan layanan premium.', 'kamar keluarga.jpg');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `nik` varchar(20) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `birthday` date DEFAULT NULL,
  `address` text DEFAULT NULL,
  `gender` enum('Pria','Wanita') DEFAULT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `profile_photo` varchar(255) DEFAULT NULL,
  `role` enum('customer','admin') NOT NULL DEFAULT 'customer',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`user_id`, `nama`, `username`, `nik`, `phone`, `birthday`, `address`, `gender`, `email`, `password`, `profile_photo`, `role`, `created_at`) VALUES
(1, 'Administrator', NULL, NULL, NULL, NULL, NULL, NULL, 'admin@hotel.com', '$2y$10$3y.Wl.tS8.9.Pz.T.h.e.I.r.P.a.s.s.w.o.r.d/./O', NULL, 'admin', '2025-11-14 11:23:09'),
(2, 'Pelanggan Biasa', NULL, NULL, NULL, NULL, NULL, NULL, 'pelanggan@gmail.com', '$2y$10$a.B.c.D.e.F.g.H.i.J.k.L.m.N.o.P.q.R.s.T.u.V', NULL, 'customer', '2025-11-14 11:23:09'),
(3, 'akuntes', NULL, NULL, NULL, NULL, NULL, NULL, 'tes@gmail.com', '$2y$10$/7fctJovz.h49z0SHSAFIeW/JN3wMJslE29ELAESxKWZbi5NjDCbS', NULL, 'customer', '2025-11-14 12:05:47'),
(4, 'admincadangan', NULL, NULL, NULL, NULL, NULL, NULL, 'adminsubs@gmail.com', '$2y$10$kma.2uit7WRWXW9VvZNpHuBp8NEs/1vjCHdgDOsNBe3Ms1C5mvp7.', NULL, 'admin', '2025-11-14 12:13:20'),
(5, 'user1', NULL, NULL, NULL, NULL, NULL, NULL, 'user1@gmail.com', '$2y$10$Nj/837yKTFuB76QLe8GM0OBoAifK.aO1afhop8FT1eTYeVaxdQKeu', 'user_5_1763138949.png', 'customer', '2025-11-14 12:17:56'),
(6, 'adminfix', NULL, NULL, NULL, NULL, NULL, NULL, 'adminfix@gmail.com', '$2y$10$D6z/mB1sKACuKoFBAbL8COnTL3f.RstbE/RHEETJCoyyhk6d1kqvO', NULL, 'admin', '2025-11-14 12:19:01'),
(7, 'coba', NULL, NULL, NULL, NULL, NULL, NULL, 'coba@gmail.com', '$2y$10$2UTuSzj/uWOQcies037QiuNqD4pxQYKd1N7Jl2ROWFv99bpTfTqYq', NULL, 'customer', '2025-11-14 12:36:09');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`booking_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `room_id` (`room_id`);

--
-- Indeks untuk tabel `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`payment_id`),
  ADD KEY `booking_id` (`booking_id`);

--
-- Indeks untuk tabel `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`review_id`),
  ADD KEY `booking_id` (`booking_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `rooms`
--
ALTER TABLE `rooms`
  ADD PRIMARY KEY (`room_id`),
  ADD UNIQUE KEY `nomor_kamar` (`nomor_kamar`),
  ADD KEY `room_type_id` (`room_type_id`);

--
-- Indeks untuk tabel `room_types`
--
ALTER TABLE `room_types`
  ADD PRIMARY KEY (`room_type_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `bookings`
--
ALTER TABLE `bookings`
  MODIFY `booking_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `payments`
--
ALTER TABLE `payments`
  MODIFY `payment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `reviews`
--
ALTER TABLE `reviews`
  MODIFY `review_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `rooms`
--
ALTER TABLE `rooms`
  MODIFY `room_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `room_types`
--
ALTER TABLE `room_types`
  MODIFY `room_type_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `bookings_ibfk_2` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`room_id`);

--
-- Ketidakleluasaan untuk tabel `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`booking_id`);

--
-- Ketidakleluasaan untuk tabel `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`booking_id`),
  ADD CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Ketidakleluasaan untuk tabel `rooms`
--
ALTER TABLE `rooms`
  ADD CONSTRAINT `rooms_ibfk_1` FOREIGN KEY (`room_type_id`) REFERENCES `room_types` (`room_type_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
