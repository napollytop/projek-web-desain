-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Dec 22, 2025 at 09:55 AM
-- Server version: 12.1.2-MariaDB
-- PHP Version: 8.5.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `blog`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password`, `created_at`) VALUES
(1, 'admin', '0192023a7bbd73250516f069df18b500', '2025-12-17 08:10:27');

-- --------------------------------------------------------

--
-- Table structure for table `posts`
--

CREATE TABLE `posts` (
  `id` int(11) NOT NULL,
  `judul` varchar(255) DEFAULT NULL,
  `konten` text DEFAULT NULL,
  `user_id` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `posts`
--

INSERT INTO `posts` (`id`, `judul`, `konten`, `user_id`, `created_at`) VALUES
(1, 'judul1', 'konten', 1, '2025-12-10 07:53:33'),
(2, 'judul2', 'konten2', 1, '2025-12-10 07:54:39'),
(4, 'testing4', 'test4jaazaa', 1, '2025-12-17 08:27:40'),
(5, 'Pelatihan kepemudaan di bidang konten creator dan Affiliate', 'Desa Gandasoli mengadakan pelatihan untuk warga sekitar, dan pelatihan tersebut di gunakan untuk meningkatkan kapasitas pemuda(<i>warga sekitar</i>) dalam bidang konten creator dan bidang Affiliate', 1, '2025-12-21 06:56:30');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `jabatan` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama`, `email`, `jabatan`, `created_at`) VALUES
(1, 'nurjaman', 'nurjaman@example.com', 'ketua', '2025-12-10 15:08:57'),
(2, 'Ahmad Jawadul kirom', 'kirom@test.com', 'wakil ketua', '2025-12-10 16:55:35'),
(3, 'yoga priadi', 'yoga@gmail.com', 'sekretaris', '2025-12-18 12:36:31'),
(6, 'Gito rahmadi', 'Gito@gmail.com', 'Bendahara', '2025-12-21 11:28:46'),
(9, 'Ucup', 'ucup@mail.com', 'Seksi Sosial', '2025-12-21 11:35:19'),
(10, 'Afdal Fata', 'afdal@mail.com', 'Seksi Sosial', '2025-12-21 11:35:19'),
(11, 'Yayat Hidayat', 'yayat@mail.com', 'Seksi Olah raga', '2025-12-21 11:35:19'),
(12, 'Galih Albanza DaSilva', 'galih@mail.com', 'Seksi Olah raga', '2025-12-21 11:35:19'),
(13, 'Deni', 'deni@mail.com', 'Seksi Olah raga', '2025-12-21 11:35:19'),
(14, 'Regi', 'regi@mail.com', 'Seksi Olah raga', '2025-12-21 11:35:19'),
(15, 'Andri/Ajid', 'andri@mail.com', 'Seksi Keagamaan', '2025-12-21 11:35:19'),
(16, 'Yogi', 'yogi@mail.com', 'Seksi Keagamaan', '2025-12-21 11:35:19'),
(18, 'Rama', 'rama@mail.com', 'Seksi Kewirausahaan', '2025-12-21 11:35:19'),
(19, 'Fahmi', 'fahmi@mail.com', 'Seksi Kewirausahaan', '2025-12-21 11:35:19'),
(20, 'Afip Mestreng', 'afip@mail.com', 'Seksi Kewirausahaan', '2025-12-21 11:35:19'),
(21, 'RT.Ono', 'ono@mail.com', 'Humas', '2025-12-21 11:35:19'),
(22, 'Erik', 'erik@mail.com', 'Humas', '2025-12-21 11:35:19'),
(23, 'Rizki', 'rizki@mail.com', 'Humas', '2025-12-21 11:35:19');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_user_post` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `posts`
--
ALTER TABLE `posts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `posts`
--
ALTER TABLE `posts`
  ADD CONSTRAINT `fk_user_post` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
