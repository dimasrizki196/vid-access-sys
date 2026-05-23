-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: May 23, 2026 at 05:09 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_video_access`
--

-- --------------------------------------------------------

--
-- Table structure for table `access_requests`
--

CREATE TABLE `access_requests` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `video_id` bigint(20) UNSIGNED NOT NULL,
  `status` enum('pending','approved','rejected','expired') NOT NULL DEFAULT 'pending',
  `rejection_reason` text DEFAULT NULL,
  `activity_history` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`activity_history`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `access_requests`
--

INSERT INTO `access_requests` (`id`, `user_id`, `video_id`, `status`, `rejection_reason`, `activity_history`, `created_at`, `updated_at`) VALUES
(1, 2, 2, 'expired', 'sabar ya', '[{\"status\":\"rejected\",\"date\":\"2026-05-22 16:41:05\",\"note\":\"maaf ya\"},{\"status\":\"approved\",\"date\":\"2026-05-22 16:42:51\",\"note\":\"Akses disetujui sampai 2026-05-22T16:44\"},{\"status\":\"approved\",\"date\":\"2026-05-22 16:49:57\",\"note\":\"Akses disetujui sampai 2026-05-22T16:51\"},{\"status\":\"rejected\",\"date\":\"2026-05-22 16:57:50\",\"note\":\"sabar ya\"},{\"status\":\"approved\",\"date\":\"2026-05-22 17:06:47\",\"note\":\"Akses disetujui sampai 2026-05-22T17:08\"},{\"status\":\"expired\",\"date\":\"2026-05-22 17:20:00\",\"note\":\"Batas waktu akses telah berakhir.\"},{\"status\":\"approved\",\"date\":\"2026-05-22 17:31:13\",\"note\":\"Akses disetujui sampai 2026-05-22T17:32\"},{\"status\":\"expired\",\"date\":\"2026-05-22 17:32:00\",\"note\":\"Batas waktu akses telah berakhir secara otomatis.\"}]', '2026-05-21 21:40:15', '2026-05-22 10:32:00'),
(2, 2, 1, 'expired', 'maaf ya', '[{\"status\":\"approved\",\"date\":\"2026-05-22 15:34:13\",\"note\":\"Akses disetujui sampai 2026-05-22T15:42\"},{\"status\":\"approved\",\"date\":\"2026-05-22 16:57:57\",\"note\":\"Akses disetujui sampai 2026-05-22T16:59\"},{\"status\":\"expired\",\"date\":\"2026-05-22 17:20:00\",\"note\":\"Batas waktu akses telah berakhir.\"}]', '2026-05-22 00:03:48', '2026-05-22 10:20:00'),
(3, 3, 2, 'pending', NULL, '[{\"status\":\"pending\",\"date\":\"2026-05-23 02:24:56\",\"note\":\"Mengajukan akses video untuk pertama kalinya.\"}]', '2026-05-22 19:24:56', '2026-05-22 19:24:56');

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

CREATE TABLE `audit_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `action` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `audit_logs`
--

INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `created_at`, `updated_at`) VALUES
(1, 1, 'APPROVE_ACCESS', '2026-05-22 08:34:13', '2026-05-22 08:34:13'),
(2, 1, 'REJECT_ACCESS', '2026-05-22 09:41:05', '2026-05-22 09:41:05'),
(3, 1, 'APPROVE_ACCESS', '2026-05-22 09:42:51', '2026-05-22 09:42:51'),
(4, 1, 'APPROVE_ACCESS', '2026-05-22 09:49:57', '2026-05-22 09:49:57'),
(5, 1, 'REJECT_ACCESS', '2026-05-22 09:57:50', '2026-05-22 09:57:50'),
(6, 1, 'APPROVE_ACCESS', '2026-05-22 09:57:57', '2026-05-22 09:57:57'),
(7, 1, 'APPROVE_ACCESS', '2026-05-22 10:06:47', '2026-05-22 10:06:47'),
(8, 1, 'APPROVE_ACCESS', '2026-05-22 10:31:13', '2026-05-22 10:31:13');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('laravel-cache-356a192b7913b04c54574d18c28d46e6395428ab', 'i:2;', 1779284777),
('laravel-cache-356a192b7913b04c54574d18c28d46e6395428ab:timer', 'i:1779284777;', 1779284777),
('laravel-cache-77de68daecd823babbb58edb1c8e14d7106e83bb', 'i:1;', 1779477950),
('laravel-cache-77de68daecd823babbb58edb1c8e14d7106e83bb:timer', 'i:1779477950;', 1779477950),
('laravel-cache-da4b9237bacccdf19c0760cab7aec4a8359010b0', 'i:1;', 1779380203),
('laravel-cache-da4b9237bacccdf19c0760cab7aec4a8359010b0:timer', 'i:1779380203;', 1779380203);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Edukasi', '2026-05-20 08:28:25', '2026-05-20 08:28:25', NULL),
(2, 'Motivasi', '2026-05-21 06:58:03', '2026-05-21 06:58:03', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` varchar(255) NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` smallint(5) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_05_20_092248_create_categories_table', 1),
(5, '2026_05_20_092248_create_videos_table', 1),
(6, '2026_05_20_092249_create_access_requests_table', 1),
(7, '2026_05_20_092249_create_audit_logs_table', 1),
(9, '2026_05_20_092249_create_video_accesses_table', 2),
(11, '2026_05_21_130931_add_deleted_at_to_categories_table', 3);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('IkdpNOgjZqJ60EwXw8fVV4J7SFm7BfmjT1XF6sBu', 3, '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiIzend2WTBQNDBma3J1NTI1dkpmRmdLS0lldW51eVNYOFJUZE42SjB1IiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2Rhc2hib2FyZCIsInJvdXRlIjoiZGFzaGJvYXJkIn0sImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjozfQ==', 1779478780),
('QC5L2TrU3fxH20e6EkDerfOqW9OKh33PuVGGlNVd', 2, '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJ1VnZrR1BKamJ4ellJMDFGSU9TazR1WEQ0dVJlVklnVWE4S29tcFlIIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2Rhc2hib2FyZCIsInJvdXRlIjoiZGFzaGJvYXJkIn0sImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjoyfQ==', 1779505375);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `role` enum('admin','customer') NOT NULL DEFAULT 'customer',
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `role`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Dimas Rizki', 'admin', 'dimasrizki2004@gmail.com', '2026-05-20 06:46:13', '$2y$12$Hv/O4I32oQ3Ew0Jc6fdI4u0IzhA2iCuGbWr4XASE8IHoB/lA/W632', 'FEbahSj3NrxXdL3iySdXYPUFZ1sXMY6g6HG75z1EU4TIfFtdfogBkmhlSBFG', '2026-05-20 06:11:27', '2026-05-20 06:51:10'),
(2, 'CS1', 'customer', 'cs1@gmail.com', '2026-05-21 09:15:43', '$2y$12$7D0Lt0t..Fr3bhvgTuOEF.XcjmgTqQB/tbS8wFB5Pst1miUvKHfDy', 'hhyRhgwgCT2cho6ZuDc04nvG0L9uYnvsTWYPEPJdf7kvds0tgyeZB8KB6y9l', '2026-05-21 09:15:10', '2026-05-21 20:51:38'),
(3, 'Budi', 'customer', 'cs2@gmail.com', '2026-05-22 19:24:50', '$2y$12$Jkq8QY0fimlnJ.F1OQ.yqOH/J9EwNS9s6LnaEFj0SmJQacpxD1VCi', NULL, '2026-05-22 19:08:27', '2026-05-22 19:24:50');

-- --------------------------------------------------------

--
-- Table structure for table `videos`
--

CREATE TABLE `videos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `thumbnail_path` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `videos`
--

INSERT INTO `videos` (`id`, `category_id`, `title`, `slug`, `file_path`, `thumbnail_path`, `description`, `created_at`, `updated_at`) VALUES
(1, 1, 'Hemat Energi', 'hemat-energi', 'videos/BR6AdXjzzJGarnclIUrMwwLkcSuGoAlalz3cpdPZ.mp4', NULL, 'Menjaga bumi dan kantong tetap aman itu mudah. Video ini membahas cara simpel mengurangi penggunaan listrik harian tanpa ribet.🔋 Apa yang akan kamu pelajari:Tips pakai elektronik secara bijak.Trik memotong tagihan listrik bulanan.Langkah kecil untuk selamatkan lingkungan.', '2026-05-21 07:29:57', '2026-05-21 07:29:57'),
(2, 2, 'Motivasi Berorganisasi', 'motivasi-berorganisasi', 'videos/xk40HVCsv71kPMzDrft7LJ2zHztWIaid27U6hdwc.mp4', 'thumbnails/fdp7JS64foYdvY7o5TAq2i54lDakovFxrwHaQRsR.png', 'bersosial itu penting. cari wadah yaitu di organisasi', '2026-05-21 08:00:28', '2026-05-21 21:14:07');

-- --------------------------------------------------------

--
-- Table structure for table `video_accesses`
--

CREATE TABLE `video_accesses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `access_request_id` bigint(20) UNSIGNED NOT NULL,
  `start_time` timestamp NOT NULL DEFAULT current_timestamp(),
  `end_time` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `video_accesses`
--

INSERT INTO `video_accesses` (`id`, `access_request_id`, `start_time`, `end_time`, `created_at`, `updated_at`) VALUES
(2, 2, '2026-05-22 09:57:57', '2026-05-22 09:59:00', '2026-05-22 08:34:13', '2026-05-22 09:57:57'),
(4, 1, '2026-05-22 10:31:13', '2026-05-22 10:32:00', '2026-05-22 10:06:47', '2026-05-22 10:31:13');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `access_requests`
--
ALTER TABLE `access_requests`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`,`video_id`),
  ADD KEY `access_requests_video_id_foreign` (`video_id`);

--
-- Indexes for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `audit_logs_user_id_foreign` (`user_id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  ADD KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `videos`
--
ALTER TABLE `videos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `videos_slug_unique` (`slug`),
  ADD KEY `videos_category_id_foreign` (`category_id`);

--
-- Indexes for table `video_accesses`
--
ALTER TABLE `video_accesses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `video_accesses_access_request_id_foreign` (`access_request_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `access_requests`
--
ALTER TABLE `access_requests`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `videos`
--
ALTER TABLE `videos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `video_accesses`
--
ALTER TABLE `video_accesses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `access_requests`
--
ALTER TABLE `access_requests`
  ADD CONSTRAINT `access_requests_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `access_requests_video_id_foreign` FOREIGN KEY (`video_id`) REFERENCES `videos` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD CONSTRAINT `audit_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `videos`
--
ALTER TABLE `videos`
  ADD CONSTRAINT `videos_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `video_accesses`
--
ALTER TABLE `video_accesses`
  ADD CONSTRAINT `video_accesses_access_request_id_foreign` FOREIGN KEY (`access_request_id`) REFERENCES `access_requests` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
