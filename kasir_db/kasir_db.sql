-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jun 06, 2026 at 09:49 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.31

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `kasir_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `detail_transaksis`
--

CREATE TABLE `detail_transaksis` (
  `id` bigint UNSIGNED NOT NULL,
  `transaksi_id` bigint UNSIGNED NOT NULL,
  `produk_id` bigint UNSIGNED NOT NULL,
  `qty` int NOT NULL DEFAULT '1',
  `harga` int NOT NULL,
  `subtotal` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `detail_transaksis`
--

INSERT INTO `detail_transaksis` (`id`, `transaksi_id`, `produk_id`, `qty`, `harga`, `subtotal`, `created_at`, `updated_at`) VALUES
(6, 4, 4, 1, 5000, 5000, '2026-05-17 01:34:06', '2026-05-17 01:34:06'),
(7, 5, 4, 3, 5000, 15000, '2026-05-17 01:34:48', '2026-05-17 01:34:48'),
(10, 6, 4, 1, 5000, 5000, '2026-05-17 01:35:05', '2026-05-17 01:35:05'),
(13, 7, 4, 2, 5000, 10000, '2026-05-18 02:39:20', '2026-05-18 02:39:20'),
(15, 8, 4, 5, 5000, 25000, '2026-05-18 23:09:29', '2026-05-18 23:09:29'),
(18, 9, 4, 4, 5000, 20000, '2026-05-18 23:23:46', '2026-05-18 23:23:46'),
(19, 10, 4, 2, 5000, 10000, '2026-05-19 01:31:59', '2026-05-19 01:31:59'),
(23, 12, 5, 1, 18000, 18000, '2026-05-19 01:48:59', '2026-05-19 01:48:59'),
(27, 14, 5, 3, 18000, 54000, '2026-05-19 02:01:05', '2026-05-19 02:01:05'),
(29, 14, 4, 1, 5000, 5000, '2026-05-19 02:01:05', '2026-05-19 02:01:05'),
(30, 15, 5, 1, 18000, 18000, '2026-05-19 02:24:24', '2026-05-19 02:24:24'),
(31, 16, 5, 2, 18000, 36000, '2026-05-19 02:26:57', '2026-05-19 02:26:57'),
(32, 17, 5, 2, 18000, 36000, '2026-05-19 02:34:35', '2026-05-19 02:34:35'),
(33, 18, 6, 2, 18000, 36000, '2026-05-19 09:01:56', '2026-05-19 09:01:56'),
(34, 18, 9, 2, 2500, 5000, '2026-05-19 09:01:56', '2026-05-19 09:01:56'),
(35, 18, 5, 2, 18000, 36000, '2026-05-19 09:01:56', '2026-05-19 09:01:56'),
(36, 18, 4, 2, 5000, 10000, '2026-05-19 09:01:56', '2026-05-19 09:01:56'),
(37, 18, 7, 3, 4000, 12000, '2026-05-19 09:01:56', '2026-05-19 09:01:56'),
(38, 19, 4, 1, 5000, 5000, '2026-05-19 09:09:48', '2026-05-19 09:09:48'),
(39, 19, 5, 1, 18000, 18000, '2026-05-19 09:09:48', '2026-05-19 09:09:48'),
(40, 19, 6, 1, 18000, 18000, '2026-05-19 09:09:48', '2026-05-19 09:09:48'),
(41, 19, 7, 1, 4000, 4000, '2026-05-19 09:09:48', '2026-05-19 09:09:48'),
(42, 19, 8, 1, 2500, 2500, '2026-05-19 09:09:48', '2026-05-19 09:09:48'),
(43, 19, 9, 1, 2500, 2500, '2026-05-19 09:09:48', '2026-05-19 09:09:48'),
(44, 20, 5, 1, 18000, 18000, '2026-05-19 09:15:14', '2026-05-19 09:15:14'),
(45, 20, 6, 1, 18000, 18000, '2026-05-19 09:15:14', '2026-05-19 09:15:14'),
(46, 21, 5, 1, 18000, 18000, '2026-05-19 09:23:03', '2026-05-19 09:23:03'),
(47, 21, 6, 1, 18000, 18000, '2026-05-19 09:23:03', '2026-05-19 09:23:03'),
(48, 22, 6, 1, 18000, 18000, '2026-05-19 09:23:49', '2026-05-19 09:23:49'),
(49, 22, 5, 1, 18000, 18000, '2026-05-19 09:23:49', '2026-05-19 09:23:49'),
(50, 22, 4, 1, 5000, 5000, '2026-05-19 09:23:49', '2026-05-19 09:23:49'),
(51, 23, 4, 3, 5000, 15000, '2026-05-19 09:38:23', '2026-05-19 09:38:23'),
(52, 24, 4, 3, 5000, 15000, '2026-05-19 09:39:14', '2026-05-19 09:39:14'),
(53, 25, 8, 4, 2500, 10000, '2026-05-19 09:41:34', '2026-05-19 09:41:34'),
(54, 25, 9, 4, 2500, 10000, '2026-05-19 09:41:34', '2026-05-19 09:41:34'),
(55, 26, 4, 3, 5000, 15000, '2026-05-19 09:43:18', '2026-05-19 09:43:18'),
(56, 26, 6, 4, 18000, 72000, '2026-05-19 09:43:18', '2026-05-19 09:43:18'),
(57, 27, 6, 3, 18000, 54000, '2026-05-19 19:55:47', '2026-05-19 19:55:47'),
(58, 28, 6, 3, 18000, 54000, '2026-05-22 10:18:36', '2026-05-22 10:18:36'),
(59, 29, 4, 1, 5000, 5000, '2026-05-22 11:32:35', '2026-05-22 11:32:35'),
(60, 29, 5, 2, 18000, 36000, '2026-05-22 11:32:35', '2026-05-22 11:32:35'),
(61, 29, 6, 1, 18000, 18000, '2026-05-22 11:32:35', '2026-05-22 11:32:35'),
(62, 29, 8, 2, 2500, 5000, '2026-05-22 11:32:35', '2026-05-22 11:32:35'),
(63, 30, 6, 4, 18000, 72000, '2026-05-23 11:23:20', '2026-05-23 11:23:20'),
(64, 30, 5, 3, 18000, 54000, '2026-05-23 11:23:20', '2026-05-23 11:23:20'),
(65, 30, 7, 6, 4000, 24000, '2026-05-23 11:23:20', '2026-05-23 11:23:20'),
(66, 30, 4, 3, 5000, 15000, '2026-05-23 11:23:20', '2026-05-23 11:23:20'),
(67, 31, 6, 1, 18000, 18000, '2026-05-23 12:48:17', '2026-05-23 12:48:17'),
(68, 32, 6, 3, 18000, 54000, '2026-05-25 00:05:03', '2026-05-25 00:05:03'),
(69, 33, 6, 3, 18000, 54000, '2026-05-26 12:11:19', '2026-05-26 12:11:19'),
(70, 34, 9, 5, 2500, 12500, '2026-05-26 12:46:59', '2026-05-26 12:46:59'),
(71, 35, 6, 2, 18000, 36000, '2026-05-28 01:26:49', '2026-05-28 01:26:49'),
(72, 36, 6, 2, 18000, 36000, '2026-05-28 01:30:46', '2026-05-28 01:30:46'),
(73, 36, 5, 2, 18000, 36000, '2026-05-28 01:30:46', '2026-05-28 01:30:46'),
(74, 37, 5, 3, 18000, 54000, '2026-05-28 01:32:11', '2026-05-28 01:32:11');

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
-- Table structure for table `kategoris`
--

CREATE TABLE `kategoris` (
  `id` bigint UNSIGNED NOT NULL,
  `nama_kategori` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kategoris`
--

INSERT INTO `kategoris` (`id`, `nama_kategori`, `created_at`, `updated_at`) VALUES
(3, 'mie instan', '2026-05-17 01:10:35', '2026-05-17 01:10:35'),
(4, 'minyak', '2026-05-19 00:51:18', '2026-05-19 00:51:18'),
(5, 'minuman', '2026-05-19 08:56:38', '2026-05-19 08:56:38'),
(6, 'snack', '2026-05-19 08:56:48', '2026-05-19 08:56:48'),
(7, 'minuman botol', '2026-05-26 12:04:57', '2026-05-26 12:04:57');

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
(5, '2026_05_12_163140_create_penggunas_table', 2),
(6, '2026_05_12_164049_create_kategoris_table', 3),
(7, '2026_05_12_164425_create_produks_table', 4),
(8, '2026_05_13_040159_create_transaksis_table', 5),
(9, '2026_05_13_040223_create_detail_transaksis_table', 5),
(10, '2026_05_13_053035_add_role_to_users_table', 6),
(11, '2026_05_19_083956_add_bayar_kembalian_to_transaksis_table', 7),
(12, '2026_05_19_162849_add_info_to_transaksis_table', 8);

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
-- Table structure for table `penggunas`
--

CREATE TABLE `penggunas` (
  `id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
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
-- Table structure for table `produks`
--

CREATE TABLE `produks` (
  `id` bigint UNSIGNED NOT NULL,
  `kategori_id` bigint UNSIGNED NOT NULL,
  `nama_produk` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `barcode` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `harga` int NOT NULL DEFAULT '0',
  `stok` int NOT NULL DEFAULT '0',
  `gambar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `produks`
--

INSERT INTO `produks` (`id`, `kategori_id`, `nama_produk`, `barcode`, `harga`, `stok`, `gambar`, `created_at`, `updated_at`) VALUES
(4, 3, 'mie sedaap cup', NULL, 5000, 3, 'produk/mLeU58oq6vmW1pK6CPOp3OuFWuaUS0Rp2zcXIF4B.png', '2026-05-17 01:11:07', '2026-05-23 11:23:20'),
(5, 4, 'bimoli', NULL, 18000, 12, 'produk/f3QE0UVRJovau4FSqXCaWndPVNLONLEu4DTpwW34.jpg', '2026-05-19 01:48:22', '2026-05-28 01:32:11'),
(6, 6, 'chitato lite', NULL, 18000, 5, 'produk/9uSPIU5dud5l5wAXT8qbK5MLwkJMKG7pIgqJxkFw.jpg', '2026-05-19 08:59:26', '2026-05-28 01:30:46'),
(7, 5, 'aqua', NULL, 4000, 10, 'produk/nJcMrM4SFQjd0Zm0Pt5nahpVSiGZBYGD94KrmEeF.webp', '2026-05-19 09:00:09', '2026-05-23 11:23:20'),
(8, 5, 'aqua gelas', NULL, 2500, 13, 'produk/qofZvXZ7Bx0Jaj5yCp5MnD8lRfH8gOkB6S2l5o63.jpg', '2026-05-19 09:00:37', '2026-05-22 11:32:35'),
(9, 6, 'french fries', NULL, 2500, 8, 'produk/lloGoG8TduPX9MMjSjelQlD8KNX43F5Vbh5xVzlz.jpg', '2026-05-19 09:01:12', '2026-05-26 12:46:59');

-- --------------------------------------------------------

--
-- Table structure for table `transaksis`
--

CREATE TABLE `transaksis` (
  `id` bigint UNSIGNED NOT NULL,
  `tanggal` date NOT NULL,
  `total` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `bayar` bigint NOT NULL DEFAULT '0',
  `kembalian` bigint NOT NULL DEFAULT '0',
  `nama_pelanggan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `metode_pembayaran` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Tunai',
  `total_item` int NOT NULL DEFAULT '0',
  `kasir` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `transaksis`
--

INSERT INTO `transaksis` (`id`, `tanggal`, `total`, `created_at`, `updated_at`, `bayar`, `kembalian`, `nama_pelanggan`, `metode_pembayaran`, `total_item`, `kasir`) VALUES
(1, '2026-05-13', 32000, '2026-05-12 21:24:19', '2026-05-12 21:24:19', 0, 0, NULL, 'Tunai', 0, NULL),
(2, '2026-05-17', 16000, '2026-05-16 23:09:59', '2026-05-16 23:09:59', 0, 0, NULL, 'Tunai', 0, NULL),
(3, '2026-05-17', 32000, '2026-05-16 23:10:18', '2026-05-16 23:10:18', 0, 0, NULL, 'Tunai', 0, NULL),
(4, '2026-05-17', 8500, '2026-05-17 01:34:06', '2026-05-17 01:34:06', 0, 0, NULL, 'Tunai', 0, NULL),
(5, '2026-05-17', 21000, '2026-05-17 01:34:48', '2026-05-17 01:34:48', 0, 0, NULL, 'Tunai', 0, NULL),
(6, '2026-05-17', 6000, '2026-05-17 01:35:05', '2026-05-17 01:35:05', 0, 0, NULL, 'Tunai', 0, NULL),
(7, '2026-05-18', 13500, '2026-05-18 02:39:20', '2026-05-18 02:39:20', 0, 0, NULL, 'Tunai', 0, NULL),
(8, '2026-05-19', 25500, '2026-05-18 23:09:29', '2026-05-18 23:09:29', 0, 0, NULL, 'Tunai', 0, NULL),
(9, '2026-05-19', 23500, '2026-05-18 23:23:46', '2026-05-18 23:23:46', 0, 0, NULL, 'Tunai', 0, NULL),
(10, '2026-05-19', 16000, '2026-05-19 01:31:58', '2026-05-19 01:31:58', 0, 0, NULL, 'Tunai', 0, NULL),
(11, '2026-05-19', 7000, '2026-05-19 01:36:50', '2026-05-19 01:36:50', 0, 0, NULL, 'Tunai', 0, NULL),
(12, '2026-05-19', 24000, '2026-05-19 01:48:59', '2026-05-19 01:48:59', 0, 0, NULL, 'Tunai', 0, NULL),
(13, '2026-05-19', 5000, '2026-05-19 01:53:17', '2026-05-19 01:53:17', 0, 0, NULL, 'Tunai', 0, NULL),
(14, '2026-05-19', 68000, '2026-05-19 02:01:05', '2026-05-19 02:01:05', 0, 0, NULL, 'Tunai', 0, NULL),
(15, '2026-05-19', 18000, '2026-05-19 02:24:24', '2026-05-19 02:24:24', 0, 0, NULL, 'Tunai', 0, NULL),
(16, '2026-05-19', 36000, '2026-05-19 02:26:57', '2026-05-19 02:26:57', 0, 0, NULL, 'Tunai', 0, NULL),
(17, '2026-05-19', 36000, '2026-05-19 02:34:35', '2026-05-19 02:34:35', 0, 0, NULL, 'Tunai', 0, NULL),
(18, '2026-05-19', 99000, '2026-05-19 09:01:56', '2026-05-19 09:01:56', 0, 0, NULL, 'Tunai', 0, NULL),
(19, '2026-05-19', 50000, '2026-05-19 09:09:48', '2026-05-19 09:09:48', 0, 0, NULL, 'Tunai', 0, NULL),
(20, '2026-05-19', 36000, '2026-05-19 09:15:14', '2026-05-19 09:15:14', 50000, 14000, NULL, 'Tunai', 0, NULL),
(21, '2026-05-19', 36000, '2026-05-19 09:23:03', '2026-05-19 09:23:03', 100000, 64000, NULL, 'Tunai', 0, NULL),
(22, '2026-05-19', 41000, '2026-05-19 09:23:49', '2026-05-19 09:23:49', 70000, 29000, NULL, 'Tunai', 0, NULL),
(23, '2026-05-19', 15000, '2026-05-19 09:38:23', '2026-05-19 09:38:23', 20000, 5000, 'Umum', 'Tunai', 3, 'gafar'),
(24, '2026-05-19', 15000, '2026-05-19 09:39:14', '2026-05-19 09:39:14', 50000, 35000, 'syahrul', 'Tunai', 3, 'gafar'),
(25, '2026-05-19', 20000, '2026-05-19 09:41:33', '2026-05-19 09:41:33', 80000, 60000, 'gafar', 'Tunai', 8, 'gafar'),
(26, '2026-05-19', 87000, '2026-05-19 09:43:18', '2026-05-19 09:43:18', 150000, 63000, 'gopal', 'Tunai', 7, 'admin'),
(27, '2026-05-20', 54000, '2026-05-19 19:55:47', '2026-05-19 19:55:47', 60000, 6000, 'farel', 'Tunai', 3, 'admin'),
(28, '2026-05-22', 54000, '2026-05-22 10:18:35', '2026-05-22 10:18:35', 100000, 46000, 'cham', 'tunai', 3, 'gafar'),
(29, '2026-05-22', 64000, '2026-05-22 11:32:35', '2026-05-22 11:32:35', 79998, 15998, 'jefry nicole', 'tunai', 6, 'gafar'),
(30, '2026-05-23', 165000, '2026-05-23 11:23:20', '2026-05-23 11:23:20', 200000, 35000, 'Umum', 'tunai', 16, 'gafar'),
(31, '2026-05-23', 18000, '2026-05-23 12:48:17', '2026-05-23 12:48:17', 20000, 2000, 'amin', 'tunai', 1, 'gafar'),
(32, '2026-05-25', 54000, '2026-05-25 00:05:03', '2026-05-25 00:05:03', 80, -53920, 'cut', 'tunai', 3, 'gafar'),
(33, '2026-05-26', 54000, '2026-05-26 12:11:19', '2026-05-26 12:11:19', 79999, 25999, 'jefry nicole', 'tunai', 3, 'gafar'),
(34, '2026-05-26', 12500, '2026-05-26 12:46:59', '2026-05-26 12:46:59', 20000, 7500, 'amar', 'tunai', 5, 'gafar'),
(35, '2026-05-28', 36000, '2026-05-28 01:26:49', '2026-05-28 01:26:49', 50000, 14000, 'rizky', 'tunai', 2, 'gafar'),
(36, '2026-05-28', 72000, '2026-05-28 01:30:46', '2026-05-28 01:30:46', 70000, -2000, 'preman', 'tunai', 4, 'gafar'),
(37, '2026-05-28', 54000, '2026-05-28 01:32:11', '2026-05-28 01:32:11', 100000, 46000, 'farel', 'tunai', 3, 'gafar');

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
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `role` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'admin'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `role`) VALUES
(1, 'gafar', 'ghafarullahn@gmail.com', NULL, '$2y$12$yhT/2FCZanq0lo5Npu/R/ONhE4zTNeltfmNI7FMQUW6pqc9ltNPmi', 'L2I2lXAA0YDRmT7KNy4vFElh72iOQKPavjJNeWQibojjnPsk8M7RJOklqmCS', '2026-05-13 03:18:27', '2026-05-13 03:18:27', 'admin'),
(2, 'admin', 'admin@gmail.com', NULL, '$2y$12$iXR5iMX/h0spUojxeHtm9u2GUGJ7YiyvYRbgtPWvdpxb9kDkxvMta', NULL, '2026-05-19 09:42:43', '2026-05-19 09:42:43', 'admin');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `detail_transaksis`
--
ALTER TABLE `detail_transaksis`
  ADD PRIMARY KEY (`id`),
  ADD KEY `detail_transaksis_transaksi_id_foreign` (`transaksi_id`),
  ADD KEY `detail_transaksis_produk_id_foreign` (`produk_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `kategoris`
--
ALTER TABLE `kategoris`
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
-- Indexes for table `penggunas`
--
ALTER TABLE `penggunas`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `produks`
--
ALTER TABLE `produks`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `produks_barcode_unique` (`barcode`),
  ADD KEY `produks_kategori_id_foreign` (`kategori_id`);

--
-- Indexes for table `transaksis`
--
ALTER TABLE `transaksis`
  ADD PRIMARY KEY (`id`);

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
-- AUTO_INCREMENT for table `detail_transaksis`
--
ALTER TABLE `detail_transaksis`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=75;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `kategoris`
--
ALTER TABLE `kategoris`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `penggunas`
--
ALTER TABLE `penggunas`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `produks`
--
ALTER TABLE `produks`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `transaksis`
--
ALTER TABLE `transaksis`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `detail_transaksis`
--
ALTER TABLE `detail_transaksis`
  ADD CONSTRAINT `detail_transaksis_produk_id_foreign` FOREIGN KEY (`produk_id`) REFERENCES `produks` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `detail_transaksis_transaksi_id_foreign` FOREIGN KEY (`transaksi_id`) REFERENCES `transaksis` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `produks`
--
ALTER TABLE `produks`
  ADD CONSTRAINT `produks_kategori_id_foreign` FOREIGN KEY (`kategori_id`) REFERENCES `kategoris` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
