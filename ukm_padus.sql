-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Aug 14, 2025 at 08:51 AM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ukm_padus`
--

-- --------------------------------------------------------

--
-- Table structure for table `anggota`
--

CREATE TABLE `anggota` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `nim` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jurusan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `angkatan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `posisi_suara` enum('Sopran','Alto','Tenor','Bass') COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `anggota`
--

INSERT INTO `anggota` (`id`, `user_id`, `nim`, `jurusan`, `angkatan`, `posisi_suara`, `created_at`, `updated_at`) VALUES
(1, 3, '200232003', 'Sistem Informasi', '2022', 'Tenor', '2025-08-06 21:15:18', '2025-08-06 21:15:18');

-- --------------------------------------------------------

--
-- Table structure for table `devisi`
--

CREATE TABLE `devisi` (
  `id` int NOT NULL,
  `nama_devisi` varchar(100) NOT NULL,
  `deskripsi` text,
  `priode` varchar(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `devisi`
--

INSERT INTO `devisi` (`id`, `nama_devisi`, `deskripsi`, `priode`, `created_at`, `updated_at`) VALUES
(1, 'Ketua UKM PDS', 'bla bala lan', '2025/2026', '2025-08-08 09:40:35', '2025-08-08 10:00:52'),
(2, 'Sekretaris I', 'nsjwsbnj jws', '2025/2026', '2025-08-08 09:43:10', '2025-08-08 10:00:43');

-- --------------------------------------------------------

--
-- Table structure for table `dokumentasi`
--

CREATE TABLE `dokumentasi` (
  `id` bigint UNSIGNED NOT NULL,
  `kegiatan_id` bigint UNSIGNED NOT NULL,
  `file_dokumen` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `dokumentasi`
--

INSERT INTO `dokumentasi` (`id`, `kegiatan_id`, `file_dokumen`, `keterangan`, `created_at`, `updated_at`) VALUES
(1, 2, 'dokumen/yejxhUYWtQNmmUofjNQKYqmKFK1aRZk6Fhd4earU.png', 'skdd asnad and s ada', '2025-08-04 10:40:43', '2025-08-04 10:57:33');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kegiatan`
--

CREATE TABLE `kegiatan` (
  `id` bigint UNSIGNED NOT NULL,
  `nama_kegiatan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_mulai` date NOT NULL,
  `tanggal_selesai` date DEFAULT NULL,
  `lokasi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_kegiatan` enum('Latihan','Penampilan','Rapat','Lainnya') COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `created_by` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kegiatan`
--

INSERT INTO `kegiatan` (`id`, `nama_kegiatan`, `tanggal_mulai`, `tanggal_selesai`, `lokasi`, `jenis_kegiatan`, `deskripsi`, `created_by`, `created_at`, `updated_at`) VALUES
(2, 'Latihan', '2025-08-06', '2025-08-06', 'Annuqoyah', 'Latihan', 'sr dfdgv dfd fsfv vddv dfssf', NULL, '2025-08-04 07:42:38', '2025-08-04 07:42:38'),
(3, 'Latihan Paduan Suara', '2025-08-08', '2025-08-08', 'Ponpes anuqoyah', 'Latihan', 'xxx sas d d', NULL, '2025-08-06 20:21:56', '2025-08-06 20:21:56');

-- --------------------------------------------------------

--
-- Table structure for table `lagu_cipta`
--

CREATE TABLE `lagu_cipta` (
  `id` bigint UNSIGNED NOT NULL,
  `judul_lagu` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pencipta` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `file_audio` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tahun_dibuat` year NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `lagu_cipta`
--

INSERT INTO `lagu_cipta` (`id`, `judul_lagu`, `pencipta`, `deskripsi`, `file_audio`, `tahun_dibuat`, `created_at`, `updated_at`) VALUES
(1, 'MARS ANNUQAYAH', 'SUJIO', 'Kala fajar mengusik kegelapan\r\nSemua bangun dari kelelapan\r\nSing-singkan selimut kedinginan\r\nEnyahlah kemalasan\r\n\r\n Adzan memecah di keheningan\r\nSayup-sayup dzikir kedengeran\r\nShalatpun segera ditegakkan\r\nSujud kepada tuhan\r\n\r\n **\r\nPagi mulai membentang\r\nTugas sudah menantikan\r\nMenuntut ilmu pengetahuan\r\n Demi tegak agama islam\r\n\r\n Mari semua kita mendoakan\r\nPara pengasuh dalam lindungan\r\nAnnuqayah tegak di kekalan\r\nSampai di akhir zaman', 'lagu_cipta/audio/bFo5jaboW8hTkwWtXCTsnDU4YdglUW1XzdExHLBE.mp3', '2024', '2025-08-04 08:37:59', '2025-08-04 08:54:31');

-- --------------------------------------------------------

--
-- Table structure for table `materi`
--

CREATE TABLE `materi` (
  `id` bigint UNSIGNED NOT NULL,
  `judul` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal` date NOT NULL,
  `file_materi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `dibuat_oleh` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `materi`
--

INSERT INTO `materi` (`id`, `judul`, `tanggal`, `file_materi`, `deskripsi`, `dibuat_oleh`, `created_at`, `updated_at`) VALUES
(2, 'PULAU PAGERUNGAN', '2025-08-12', 'materi/lWN9mlSpeyGpjasGpDJIwZIqMMElNfiEaTNHLHI9.pdf', 'mznakh bjdvsdvsjd sjdsjd dj adja dja dajsas ajsd ak', NULL, '2025-08-03 09:14:02', '2025-08-03 09:14:02');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2025_08_03_093524_create_anggota', 1),
(6, '2025_08_03_093545_create_kegiatan', 1),
(7, '2025_08_03_093559_create_materi', 1),
(8, '2025_08_03_093614_create_lagu_cipta', 1),
(9, '2025_08_03_093630_create_dokumentasi', 1),
(10, '2025_08_03_093645_create_notifikasi', 1),
(11, '2025_08_04_145223_remove_file_partitur_from_lagu_cipta_table', 2),
(12, '2014_10_12_100000_create_password_resets_table', 3),
(13, '2025_08_08_021459_update_notifikasi', 3);

-- --------------------------------------------------------

--
-- Table structure for table `notifikasi`
--

CREATE TABLE `notifikasi` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `judul` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `isi_pesan` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis` enum('kegiatan','materi','lainnya') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'lainnya',
  `via` enum('whatsapp','email','in-app') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'whatsapp',
  `dikirim_pada` timestamp NULL DEFAULT NULL,
  `status_baca` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notifikasi`
--

INSERT INTO `notifikasi` (`id`, `user_id`, `judul`, `isi_pesan`, `jenis`, `via`, `dikirim_pada`, `status_baca`, `created_at`, `updated_at`) VALUES
(1, 2, 'PULAU PAGERUNGAN', 'jodhsjififbw kjdbskdb', 'materi', 'whatsapp', '2025-08-07 19:53:11', 0, '2025-08-07 19:53:11', '2025-08-07 19:53:11'),
(2, 2, 'Seminar NASIONAL', 'Asslamu\'alaikum', 'kegiatan', 'whatsapp', '2025-08-08 08:46:39', 0, '2025-08-08 08:46:39', '2025-08-08 08:46:39'),
(3, 2, 'Latihan Paduan Suara', 'Assalamu\'alaikum siap', 'kegiatan', 'whatsapp', '2025-08-09 01:02:02', 0, '2025-08-09 01:02:02', '2025-08-09 01:02:02');

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `struktur`
--

CREATE TABLE `struktur` (
  `id` int NOT NULL,
  `nama` varchar(100) NOT NULL,
  `devisi_id` int NOT NULL,
  `status` enum('Ketua','Anggota') NOT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `struktur`
--

INSERT INTO `struktur` (`id`, `nama`, `devisi_id`, `status`, `gambar`, `created_at`, `updated_at`) VALUES
(1, 'ACH. FAUSI', 1, 'Ketua', 'uploads/struktur/1754672493_Foto Faisui.jpg', '2025-08-08 10:01:33', '2025-08-08 10:12:43');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nomor` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role` enum('admin','anggota') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'anggota',
  `status_aktif` tinyint(1) NOT NULL DEFAULT '1',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `nomor`, `role`, `status_aktif`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin Paduan Suara', 'admin@ukmps.com', NULL, '$2y$12$glYjpBhxN1l9piJxdrUL1Olb0A/qJ7fRTLsQCCIxRMEQ1icN1hgWa', '081234567890', 'admin', 1, NULL, '2025-08-03 04:39:33', '2025-08-03 04:39:33'),
(2, 'Anggota Pertama', 'anggota1@ukmps.com', NULL, '$2y$12$e6SY/Uo54kbRURDG84Cxz.8uq8iTIvuz2VraCM7l1USNLApwWv4ea', '6287752367803', 'anggota', 1, NULL, '2025-08-03 04:39:34', '2025-08-03 04:39:34'),
(3, 'Clementine Jacobson', 'sadye08@example.org', '2025-08-03 04:39:34', '$2y$12$1wurVA872RrBwsXWu6QiKOSbPRnI2uvYz/ad9bLjVAnb1ytNU0/Q.', NULL, 'anggota', 1, 'ai3s8vmxtl', '2025-08-03 04:39:34', '2025-08-03 04:39:34'),
(4, 'Cameron Kris', 'bertha.ortiz@example.com', '2025-08-03 04:39:34', '$2y$12$1wurVA872RrBwsXWu6QiKOSbPRnI2uvYz/ad9bLjVAnb1ytNU0/Q.', NULL, 'anggota', 1, 'IQcMSISau4', '2025-08-03 04:39:34', '2025-08-03 04:39:34'),
(5, 'Dr. Eldon Barrows', 'carley08@example.com', '2025-08-03 04:39:34', '$2y$12$1wurVA872RrBwsXWu6QiKOSbPRnI2uvYz/ad9bLjVAnb1ytNU0/Q.', NULL, 'anggota', 1, 'Epr9rBX3V5', '2025-08-03 04:39:34', '2025-08-03 04:39:34'),
(6, 'Kiana Boyle', 'gianni.paucek@example.com', '2025-08-03 04:39:34', '$2y$12$1wurVA872RrBwsXWu6QiKOSbPRnI2uvYz/ad9bLjVAnb1ytNU0/Q.', NULL, 'anggota', 1, 'u39SjUSBNu', '2025-08-03 04:39:34', '2025-08-03 04:39:34'),
(7, 'Monserrat Pfannerstill PhD', 'drobel@example.org', '2025-08-03 04:39:34', '$2y$12$1wurVA872RrBwsXWu6QiKOSbPRnI2uvYz/ad9bLjVAnb1ytNU0/Q.', NULL, 'anggota', 1, '9DwQsmDGdF', '2025-08-03 04:39:34', '2025-08-03 04:39:34');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `anggota`
--
ALTER TABLE `anggota`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `anggota_nim_unique` (`nim`),
  ADD KEY `anggota_user_id_foreign` (`user_id`);

--
-- Indexes for table `devisi`
--
ALTER TABLE `devisi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `dokumentasi`
--
ALTER TABLE `dokumentasi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `dokumentasi_kegiatan_id_foreign` (`kegiatan_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `kegiatan`
--
ALTER TABLE `kegiatan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kegiatan_created_by_foreign` (`created_by`);

--
-- Indexes for table `lagu_cipta`
--
ALTER TABLE `lagu_cipta`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `materi`
--
ALTER TABLE `materi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `materi_dibuat_oleh_foreign` (`dibuat_oleh`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notifikasi`
--
ALTER TABLE `notifikasi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `notifikasi_user_id_foreign` (`user_id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `struktur`
--
ALTER TABLE `struktur`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_devisi` (`devisi_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `anggota`
--
ALTER TABLE `anggota`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `devisi`
--
ALTER TABLE `devisi`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `dokumentasi`
--
ALTER TABLE `dokumentasi`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `kegiatan`
--
ALTER TABLE `kegiatan`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `lagu_cipta`
--
ALTER TABLE `lagu_cipta`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `materi`
--
ALTER TABLE `materi`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `notifikasi`
--
ALTER TABLE `notifikasi`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `struktur`
--
ALTER TABLE `struktur`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `anggota`
--
ALTER TABLE `anggota`
  ADD CONSTRAINT `anggota_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `dokumentasi`
--
ALTER TABLE `dokumentasi`
  ADD CONSTRAINT `dokumentasi_kegiatan_id_foreign` FOREIGN KEY (`kegiatan_id`) REFERENCES `kegiatan` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `kegiatan`
--
ALTER TABLE `kegiatan`
  ADD CONSTRAINT `kegiatan_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `materi`
--
ALTER TABLE `materi`
  ADD CONSTRAINT `materi_dibuat_oleh_foreign` FOREIGN KEY (`dibuat_oleh`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `notifikasi`
--
ALTER TABLE `notifikasi`
  ADD CONSTRAINT `notifikasi_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `struktur`
--
ALTER TABLE `struktur`
  ADD CONSTRAINT `fk_devisi` FOREIGN KEY (`devisi_id`) REFERENCES `devisi` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
