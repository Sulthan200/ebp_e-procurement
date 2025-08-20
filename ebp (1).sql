-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jun 30, 2025 at 05:26 AM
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
-- Database: `ebp`
--

-- --------------------------------------------------------

--
-- Table structure for table `aanwijzing`
--

CREATE TABLE `aanwijzing` (
  `id` bigint UNSIGNED NOT NULL,
  `tender_id` bigint UNSIGNED NOT NULL,
  `tanggal` datetime NOT NULL,
  `tempat` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `catatan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'dijadwalkan',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `aanwijzing`
--

INSERT INTO `aanwijzing` (`id`, `tender_id`, `tanggal`, `tempat`, `catatan`, `status`, `created_at`, `updated_at`) VALUES
(3, 10, '2025-06-26 19:00:00', 'file:///C:/Users/Dimas%20Putra%20Perdana/Downloads/Rq%20-%20%20Sistem%20E-Procurement[1].pdf', 'slliflh', 'dijadwalkan', '2025-06-24 23:00:45', '2025-06-24 23:00:45'),
(4, 10, '2025-06-26 19:00:00', 'file:///C:/Users/Dimas%20Putra%20Perdana/Downloads/Rq%20-%20%20Sistem%20E-Procurement[1].pdf', 'slliflh', 'dijadwalkan', '2025-06-24 23:00:50', '2025-06-24 23:00:50'),
(6, 12, '2025-06-27 20:26:00', 'file:///C:/Users/Dimas%20Putra%20Perdana/Downloads/Rq%20-%20%20Sistem%20E-Procurement[1].pdf', 'lknlinli', 'dijadwalkan', '2025-06-27 06:25:52', '2025-06-27 06:25:52'),
(7, 13, '2025-06-30 21:19:00', 'file:///C:/Users/Dimas%20Putra%20Perdana/Downloads/Rq%20-%20%20Sistem%20E-Procurement[1].pdf', 'bjkbkb', 'dijadwalkan', '2025-06-27 07:18:28', '2025-06-27 10:14:12');

-- --------------------------------------------------------

--
-- Table structure for table `aanwijzing_kehadiran`
--

CREATE TABLE `aanwijzing_kehadiran` (
  `id` bigint UNSIGNED NOT NULL,
  `aanwijzing_id` bigint UNSIGNED NOT NULL,
  `vendor_id` bigint UNSIGNED NOT NULL,
  `hadir` tinyint(1) DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `aanwijzing_kehadiran`
--

INSERT INTO `aanwijzing_kehadiran` (`id`, `aanwijzing_id`, `vendor_id`, `hadir`, `created_at`, `updated_at`) VALUES
(2, 3, 1, 1, '2025-06-25 09:01:19', '2025-06-25 09:02:46'),
(3, 4, 1, 1, '2025-06-25 09:01:27', '2025-06-25 09:01:28'),
(4, 6, 1, 1, '2025-06-27 10:04:08', '2025-06-27 10:04:08'),
(5, 7, 1, 1, '2025-06-27 10:04:09', '2025-06-27 10:04:09'),
(6, 7, 23, 1, '2025-06-27 10:10:11', '2025-06-27 10:10:11');

-- --------------------------------------------------------

--
-- Table structure for table `evaluasi_penawarans`
--

CREATE TABLE `evaluasi_penawarans` (
  `id` bigint UNSIGNED NOT NULL,
  `tender_id` bigint UNSIGNED NOT NULL,
  `vendor_id` bigint UNSIGNED NOT NULL,
  `penawaran_id` bigint UNSIGNED DEFAULT NULL,
  `evaluasi_administratif` enum('lulus','tidak_lulus') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `evaluasi_teknis` enum('lulus','tidak_lulus') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `catatan_admin` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `evaluasi_penawarans`
--

INSERT INTO `evaluasi_penawarans` (`id`, `tender_id`, `vendor_id`, `penawaran_id`, `evaluasi_administratif`, `evaluasi_teknis`, `catatan_admin`, `created_at`, `updated_at`) VALUES
(1, 10, 1, NULL, 'lulus', 'lulus', NULL, '2025-06-28 06:07:28', '2025-06-28 06:07:28');

-- --------------------------------------------------------

--
-- Table structure for table `invoices`
--

CREATE TABLE `invoices` (
  `id` bigint UNSIGNED NOT NULL,
  `kode_invoice` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `purchase_order_id` bigint UNSIGNED NOT NULL,
  `total` decimal(18,2) NOT NULL,
  `tanggal_invoice` date NOT NULL,
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'menunggu',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `invoices`
--

INSERT INTO `invoices` (`id`, `kode_invoice`, `purchase_order_id`, `total`, `tanggal_invoice`, `status`, `created_at`, `updated_at`) VALUES
(1, 'INV-20250626-001', 1, 12000.00, '2025-06-26', 'menunggu', '2025-06-25 19:35:40', '2025-06-25 19:35:40'),
(2, 'INV-20250627-001', 2, 500000.00, '2025-06-27', 'menunggu', '2025-06-27 07:01:42', '2025-06-27 07:01:42'),
(3, 'INV-20250627-002', 3, 100000.00, '2025-06-27', 'menunggu', '2025-06-27 07:22:25', '2025-06-27 07:22:25');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(2, '2025_05_15_092338_create_users_table', 1),
(3, '2025_05_15_092409_create_vendors_table', 1),
(4, '2025_05_15_170410_add_google_fields_to_users_table', 1),
(5, '2025_05_20_071309_create_pre_vendor_registrations_table', 1),
(6, '2025_06_05_021342_create_tenders_table', 1),
(7, '2025_06_05_032738_create_penawaran_table', 1),
(8, '2025_06_05_041650_create_aanwijzing_table', 1),
(9, '2025_06_05_043202_create_aanwijzing_kehadiran_table', 1),
(10, '2025_06_06_065117_add_po_file_to_penawaran_table', 1),
(11, '2025_06_12_063828_add_is_approved_to_users_table', 1),
(12, '2025_06_15_141630_add_is_approved_to_vendors_table', 2),
(13, '2025_06_16_031847_remove_is_approved_from_users_and_vendors_table', 3),
(14, '2025_06_16_032030_add_approval_status_to_vendors_table', 4),
(15, '2025_06_17_071633_create_pengadaan_table', 5),
(16, '2025_06_18_031146_add_is_archived_to_tenders_table', 6),
(17, '2025_06_19_055502_add_nilai_to_penawaran_table', 7),
(18, '2025_06_19_074009_remove_po_file_from_penawaran_table', 8),
(19, '2025_06_19_074250_create_purchase_orders_table', 9),
(20, '2025_06_21_065433_add_catatan_to_penawaran_table', 10),
(21, '2025_06_22_065731_add_pic_columns_to_vendors_table', 11),
(22, '2025_06_22_075919_create_vendor_documents_table', 12),
(23, '2025_06_22_083054_add_npwp_file_to_vendor_documents_table', 13),
(24, '2025_06_23_150254_add_validasi_fields_to_vendor_documents_table', 14),
(25, '2025_06_24_045701_reorder_npwp_columns_in_vendor_documents_table', 15),
(26, '2025_06_24_051636_create_vendor_logs_table', 16),
(27, '2025_06_24_062540_create_evaluasi_penawarans_table', 17),
(28, '2025_06_24_075654_add_total_and_deskripsi_to_purchase_orders_table', 18),
(29, '2025_06_24_092627_add_performed_by_to_vendor_logs_table', 19),
(30, '2025_06_24_202823_add_kode_penawaran_to_penawaran_table', 20),
(31, '2025_06_24_205407_create_invoices_table', 21),
(32, '2025_06_25_091940_add_status_to_aanwijzing_table', 22),
(33, '2025_06_25_145724_add_unique_penawaran_constraint', 23),
(34, '2025_06_27_053051_create_pengajuans_table', 24),
(35, '2025_06_27_060536_drop_pengajuans_table', 25),
(36, '2025_06_27_075134_add_status_admin_to_pengadaan_table', 26);

-- --------------------------------------------------------

--
-- Table structure for table `penawaran`
--

CREATE TABLE `penawaran` (
  `id` bigint UNSIGNED NOT NULL,
  `kode_penawaran` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `vendor_id` bigint UNSIGNED NOT NULL,
  `tender_id` bigint UNSIGNED NOT NULL,
  `dokumen_administrasi` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `dokumen_teknis` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `dokumen_harga` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nilai_teknis` int DEFAULT NULL,
  `nilai_harga` int DEFAULT NULL,
  `total_nilai` int DEFAULT NULL,
  `catatan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `status` enum('pending','diterima','ditolak') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `penawaran`
--

INSERT INTO `penawaran` (`id`, `kode_penawaran`, `vendor_id`, `tender_id`, `dokumen_administrasi`, `dokumen_teknis`, `dokumen_harga`, `nilai_teknis`, `nilai_harga`, `total_nilai`, `catatan`, `status`, `created_at`, `updated_at`) VALUES
(2, 'PEN-TEST', 1, 10, 'test/admin.pdf', 'test/teknis.pdf', 'test/harga.pdf', 100, 100, 200, 'Penawaran diterima oleh admin.', 'diterima', '2025-06-25 08:43:34', '2025-06-25 08:44:58'),
(5, 'PEN-20250627-001', 1, 12, 'penawaran/1/12/47vyw5W56of3vK3s6NlrReaNSPJRBM1GVNj6QWZV.pdf', 'penawaran/1/12/mWcO50URwf3NpWplsDXAv8sj10fx7uNHteSroU9k.pdf', 'penawaran/1/12/C47KWmvQKuN21PJ8Xe68lJxSFGy0jl4HopLE1Rm4.pdf', 100, 90, 190, 'gkugho', 'diterima', '2025-06-27 06:43:46', '2025-06-27 06:48:26'),
(7, 'PEN-20250627-002', 1, 13, 'penawaran/1/13/8xrvL9kvkpMyuzzA907nQsdv0cjHuXS7wwvYmMKD.pdf', 'penawaran/1/13/U4boHSuy7ywjJl2q8MlmrO0Ib8vNbW3a71qMPtFR.pdf', 'penawaran/1/13/Wr6TQoVCyWYfxb60KJwuEQAUH0LrKiMKcZEjEfDW.pdf', 90, 90, 180, NULL, 'diterima', '2025-06-27 07:19:38', '2025-06-27 07:20:25'),
(9, 'PEN-20250627-003', 1, 15, 'penawaran/1/15/uMjRK0UEhwZuu7hWDYYDaljhtUw09Sdjp9BZ1AK9.pdf', 'penawaran/1/15/1Sbop9y5zEBv36u95N811HW8T6Wg48uAn8TZf2FI.pdf', 'penawaran/1/15/yEbTsWzRB43MwmuPpEbG7U6gtf69vlYW6bnUqtLS.pdf', 90, 90, 180, 'jioonon', 'diterima', '2025-06-27 10:34:37', '2025-06-28 05:29:31');

-- --------------------------------------------------------

--
-- Table structure for table `pengadaan`
--

CREATE TABLE `pengadaan` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `kode_pengadaan` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_barang` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `spesifikasi` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `kuantitas` int NOT NULL,
  `alasan` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `divisi` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `status_atasan` enum('pending','disetujui','ditolak') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `status_admin` enum('draft','proses','selesai') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pengadaan`
--

INSERT INTO `pengadaan` (`id`, `user_id`, `kode_pengadaan`, `nama_barang`, `spesifikasi`, `kuantitas`, `alasan`, `divisi`, `status_atasan`, `status_admin`, `created_at`, `updated_at`) VALUES
(6, 3, 'PRJ-20250627-001', 'lknn', 'uhihll', 1, 'bjkkbhl', 'bkguku', 'pending', 'draft', '2025-06-26 23:41:19', '2025-06-26 23:41:19'),
(7, 3, 'PRJ-20250627-002', 'jkbjkbkjawfb,jaf', 'nlhwkibhflkf', 1, 'bbkseubfalbfw', 'Logistik', 'pending', 'draft', '2025-06-27 00:12:22', '2025-06-27 00:12:22'),
(8, 3, 'PRJ-20250627-003', 'jkbjkbkjawfb,jaf', 'nlhwkibhflkf', 1, 'bbkseubfalbfw', 'Logistik', 'pending', 'draft', '2025-06-27 00:12:22', '2025-06-27 00:12:22'),
(15, 3, 'PRJ-20250627-004', 'blhoihoihoih', 'bblnlibo', 1, 'bjkbkbb', 'Produksi', 'disetujui', 'selesai', '2025-06-27 01:30:27', '2025-06-27 01:34:53'),
(16, 3, 'PRJ-20250627-005', 'hkjbbikb', 'bbibiubui', 1, 'bkbubouh', 'SDM', 'disetujui', 'selesai', '2025-06-27 06:17:58', '2025-06-27 06:23:15');

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `personal_access_tokens`
--

INSERT INTO `personal_access_tokens` (`id`, `tokenable_type`, `tokenable_id`, `name`, `token`, `abilities`, `last_used_at`, `expires_at`, `created_at`, `updated_at`) VALUES
(1, 'App\\Models\\User', 2, 'auth_token', '554847c441bfd414a477f73d9b4ea51342740e3fae3cfebf16dbb528331f3696', '[\"*\"]', NULL, NULL, '2025-06-18 21:23:24', '2025-06-18 21:23:24'),
(2, 'App\\Models\\User', 2, 'auth_token', 'd6adb1af4881acd7ac28f745429a661286ea4fc6694f1f54cf72e414d3226112', '[\"*\"]', NULL, NULL, '2025-06-18 21:23:26', '2025-06-18 21:23:26'),
(3, 'App\\Models\\User', 2, 'auth_token', 'c438938f39c46183fa56299561a63914b08c1960190eb16af250daa2caa0fe76', '[\"*\"]', NULL, NULL, '2025-06-18 21:23:26', '2025-06-18 21:23:26'),
(4, 'App\\Models\\User', 2, 'auth_token', 'de4904a42679d88675a300180f52304ad3d9d0b54c3fd5057595ae5ca798a5c5', '[\"*\"]', NULL, NULL, '2025-06-18 21:23:27', '2025-06-18 21:23:27'),
(5, 'App\\Models\\User', 2, 'auth_token', '0b4dbaae93ba453d839c1970b4d94f65aaaa58679dd09c0c740aa1e23a5dbb53', '[\"*\"]', NULL, NULL, '2025-06-18 21:23:31', '2025-06-18 21:23:31'),
(6, 'App\\Models\\User', 3, 'auth_token', 'e6422bd902493f8132a381e12c2e6d8ec49215767d32936e8a73c3c944f13daf', '[\"*\"]', NULL, NULL, '2025-06-18 21:24:02', '2025-06-18 21:24:02'),
(7, 'App\\Models\\User', 3, 'auth_token', '401014d87dbf01ea8dab48c080d4c7e6e30ffddb8e97d57f68f5ab1bb2df04ec', '[\"*\"]', NULL, NULL, '2025-06-26 11:23:10', '2025-06-26 11:23:10'),
(8, 'App\\Models\\User', 3, 'auth_token', '0d73ce3661454283a62f5f78bf46556404bd765f51d2ecaf2b62e0fc57b6c12f', '[\"*\"]', NULL, NULL, '2025-06-26 11:25:11', '2025-06-26 11:25:11'),
(9, 'App\\Models\\User', 3, 'auth_token', '6d5bc84528ba5d0c253c15c89c53c2199ecdb69ea3e0709c320f1f9cfa44b5cf', '[\"*\"]', NULL, NULL, '2025-06-26 11:27:17', '2025-06-26 11:27:17'),
(12, 'App\\Models\\User', 3, 'auth_token', 'd1a70e7e9dd6930868d940cf2cabcff5b974b847cc3e066306913333e7aedc9e', '[\"*\"]', '2025-06-26 20:07:16', NULL, '2025-06-26 19:09:23', '2025-06-26 20:07:16'),
(13, 'App\\Models\\User', 3, 'auth_token', 'ca3a4a412b210e2952549d8d7c4926adb712307d930979e1eebaafbc3ed829d4', '[\"*\"]', '2025-06-26 20:51:54', NULL, '2025-06-26 20:08:28', '2025-06-26 20:51:54'),
(14, 'App\\Models\\User', 3, 'auth_token', 'e7649b4ce9b0d2d546cd265c92030920480c8a10e0de3f2b34862e4a3ef7a240', '[\"*\"]', '2025-06-26 20:52:11', NULL, '2025-06-26 20:52:09', '2025-06-26 20:52:11'),
(15, 'App\\Models\\User', 3, 'auth_token', '8c3dab69fba9694593b157af6085a652668df2a334baa50dbb34ae70e53c2d0f', '[\"*\"]', '2025-06-26 20:52:58', NULL, '2025-06-26 20:52:57', '2025-06-26 20:52:58'),
(16, 'App\\Models\\User', 3, 'auth_token', 'a9c056a385f0104fa29a40ed2e9c45ec2c5ffd7758903467f3af410b5e528878', '[\"*\"]', '2025-06-26 21:45:32', NULL, '2025-06-26 21:35:58', '2025-06-26 21:45:32'),
(17, 'App\\Models\\User', 3, 'auth_token', '17d63ba54d25d668dc1978d941913e02ebf3cd87bf221e09dc21839a1c42ff05', '[\"*\"]', '2025-06-26 21:49:13', NULL, '2025-06-26 21:46:15', '2025-06-26 21:49:13'),
(18, 'App\\Models\\User', 3, 'auth_token', 'd396935f9b8094994c04b335b3f52ade446feaf9ae187dbf004df20d8744a3b3', '[\"*\"]', '2025-06-27 01:30:29', NULL, '2025-06-26 21:50:00', '2025-06-27 01:30:29'),
(19, 'App\\Models\\User', 3, 'auth_token', 'c9e5d00beedbb47d219295a9b3e4f22db98268465a080179ca7299ab07ff6865', '[\"*\"]', '2025-06-27 06:17:58', NULL, '2025-06-27 06:17:35', '2025-06-27 06:17:58'),
(20, 'App\\Models\\User', 3, 'auth_token', '5241aeb795aca4bf997f4ddff198f5f2dd1b8a6361479d830e2ba3ff84d0cbce', '[\"*\"]', '2025-06-28 00:46:34', NULL, '2025-06-28 00:46:33', '2025-06-28 00:46:34');

-- --------------------------------------------------------

--
-- Table structure for table `pre_vendor_registrations`
--

CREATE TABLE `pre_vendor_registrations` (
  `id` bigint UNSIGNED NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pre_vendor_registrations`
--

INSERT INTO `pre_vendor_registrations` (`id`, `email`, `token`, `created_at`, `updated_at`) VALUES
(3, 'if23.dimasperdana@mhs.ubpkarawang.ac.id', 'KRwSsVBM2VatTBtIzOOc0HKHsLzLjuk4rzdc31gaYpVhkrm9bSzvThm6ApsEe79e', '2025-06-22 00:03:46', '2025-06-22 00:03:46'),
(5, 'dimasputra.ix@gmail.com', 'nhQ823gHrT0xZEJBU12o7zD9IFV5sJF9DCnc9CCuogc8xAHcsow6Sr7Pno768TyU', '2025-06-22 21:12:36', '2025-06-22 21:12:36');

-- --------------------------------------------------------

--
-- Table structure for table `purchase_orders`
--

CREATE TABLE `purchase_orders` (
  `id` bigint UNSIGNED NOT NULL,
  `penawaran_id` bigint UNSIGNED NOT NULL,
  `kode_po` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_terbit` date NOT NULL,
  `total` decimal(18,2) DEFAULT NULL,
  `deskripsi` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `file_po` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `purchase_orders`
--

INSERT INTO `purchase_orders` (`id`, `penawaran_id`, `kode_po`, `tanggal_terbit`, `total`, `deskripsi`, `file_po`, `created_at`, `updated_at`) VALUES
(1, 2, 'PO-20250625-001', '2025-06-28', 100.00, 'rdggwf', 'po/p7OfXSLxwyyvnHmHoyaO8wAFZW2b7MF3Sn7o5Gct.pdf', '2025-06-25 09:09:14', '2025-06-25 09:09:14'),
(2, 5, 'PO-20250627-001', '2025-06-27', 10.00, 'hhoihoh', 'po/1gVO3HpMM3y3VMBs8RqGMjayoihSKiQOdaPc5iDh.pdf', '2025-06-27 06:57:53', '2025-06-27 06:57:53'),
(3, 7, 'PO-20250627-002', '2025-06-28', 180.00, NULL, 'po/Gkl0RI4Bt7V9WXpx6yfH0LUABlmnwnBUUvQt6CvT.pdf', '2025-06-27 07:21:56', '2025-06-27 07:21:56');

-- --------------------------------------------------------

--
-- Table structure for table `tenders`
--

CREATE TABLE `tenders` (
  `id` bigint UNSIGNED NOT NULL,
  `kode_tender` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `kategori` enum('barang','jasa') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `divisi_peminta` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nilai_estimasi` decimal(15,2) DEFAULT NULL,
  `batas_akhir` date NOT NULL,
  `dokumen_pendukung` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('draft','dibuka','ditutup','selesai','gagal') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'draft',
  `is_archived` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tenders`
--

INSERT INTO `tenders` (`id`, `kode_tender`, `nama`, `kategori`, `divisi_peminta`, `deskripsi`, `nilai_estimasi`, `batas_akhir`, `dokumen_pendukung`, `status`, `is_archived`, `created_at`, `updated_at`) VALUES
(9, 'TDR-20250624-001', 'asd', 'barang', 'Umum', 'asd', 20001.00, '2025-06-23', NULL, 'gagal', 1, '2025-06-24 15:35:30', '2025-06-24 20:40:41'),
(10, 'TDR-20250625-001', 'asd', 'barang', 'Umum', 'gukk', 80001.00, '2025-06-25', NULL, 'ditutup', 1, '2025-06-24 22:26:03', '2025-06-28 05:10:36'),
(12, 'TDR-20250627-001', 'yt', 'barang', 'yt', 'h7h7h', 20001.00, '2025-06-28', NULL, 'ditutup', 1, '2025-06-27 05:43:12', '2025-06-28 05:28:17'),
(13, 'TDR-20250627-002', 'bjkbkbb', 'barang', 'Umum', 'bjlbkbk', 40001.00, '2025-06-28', NULL, 'dibuka', 0, '2025-06-27 07:17:11', '2025-06-27 07:17:26'),
(14, 'TDR-20250627-003', 'pppp', 'barang', 'Umum', 'nilionb', 60001.00, '2025-06-29', NULL, 'draft', 0, '2025-06-27 10:30:46', '2025-06-27 10:30:46'),
(15, 'TDR-20250627-004', 'dimas', 'barang', 'Umum', 'fafaefaf', 50001.00, '2025-06-28', 'dokumen/cuJbzjGimBOEdSs35fEDZC0fbEie57mJfCUoIr9c.pdf', 'ditutup', 1, '2025-06-27 10:33:51', '2025-06-28 05:29:31');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `username` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('karyawan','atasan','admin','vendor') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `google_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `avatar` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `role`, `created_at`, `updated_at`, `google_id`, `avatar`) VALUES
(1, 'admin1', 'admin@example.com', '$2y$10$LPwX5XFZ8DNvhGL79ZjgSujzM7cziXTNZRIgxcD2peTDro2tyxRyO', 'admin', '2025-06-13 07:53:27', '2025-06-13 07:53:27', NULL, NULL),
(2, 'atasan1', 'atasan@example.com', '$2y$10$KLYkBs5tCe2IY08iYe4f4uhFnmlTD/4D/rmn.qZtbYxcbpjjJhnFq', 'atasan', '2025-06-13 07:53:27', '2025-06-13 07:53:27', NULL, NULL),
(3, 'karyawan1', 'karyawan@example.com', '$2y$10$7tG2wBwJsSH4IGJ.Lw4t/OFUIUo9y2v6iFLz0P63eLRifxBxj9to2', 'karyawan', '2025-06-13 07:53:27', '2025-06-26 21:49:49', NULL, 'storage/avatar/avatar_3.jpg'),
(4, 'mase', 'dimasputraperdana.12@gmail.com', '$2y$10$MDhIGTXaauEvQNdNuSS.i.oJnNFJD8LrTpBOypxdcdMdCXJRmJMJ.', 'vendor', '2025-06-13 08:10:12', '2025-06-13 08:10:12', NULL, NULL),
(5, 'samid', 'if23.dimasperdana@mhs.ubpkarawang.ac.id', '$2y$10$rMv6Brf4o.BA517xi3S1O.iysypp5P.HmjPbnnmWoeEQVf8bBY3HG', 'vendor', '2025-06-16 08:11:09', '2025-06-16 08:11:09', NULL, NULL),
(8, 'dontol', 'if23.rizkysaputra@mhs.ubpkarawang.ac.id', '$2y$10$UR67SSRUFVdY0M76v1vbleWQjrZpph7RGCW8YMHF3B2EuvANad4Du', 'vendor', '2025-06-22 21:05:44', '2025-06-22 21:05:44', NULL, NULL),
(9, 'denis', 'dimasputra.ixf@gmail.com', '$2y$10$eCBaRWf/29HPXoX2hOzUB.5OKB/lbIxrv3IFRByPLTj3ASqJz2RFy', 'vendor', '2025-06-22 21:15:20', '2025-06-22 21:15:20', NULL, NULL),
(10, 'tailah', 'noturpay@gmail.com', '$2y$10$zffoXuafCs7JBi5dU6anjuDYFBDyq5P66SFw2cdLb54/81sBfBfNe', 'vendor', '2025-06-22 21:33:15', '2025-06-22 21:33:15', NULL, NULL),
(11, 'king hitam', 'if23.rezawibowo@mhs.ubpkarawang.ac.id', '$2y$10$nY/.Y5JRVtpj.n9FPTvA7eAfyYtPw.SAElU.dAhnx.Gg4tsy4J.8G', 'vendor', '2025-06-27 02:01:02', '2025-06-27 02:01:02', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `vendors`
--

CREATE TABLE `vendors` (
  `id` bigint UNSIGNED NOT NULL,
  `username` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `company_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `province` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `city` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `postal_code` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `npwp` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `category` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'vendor',
  `approval_status` enum('pending','approved','rejected') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `pic_nama` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pic_jabatan` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pic_telepon` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pic_email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `vendors`
--

INSERT INTO `vendors` (`id`, `username`, `company_name`, `email`, `password`, `phone`, `address`, `province`, `city`, `postal_code`, `npwp`, `category`, `status`, `role`, `approval_status`, `created_at`, `updated_at`, `pic_nama`, `pic_jabatan`, `pic_telepon`, `pic_email`) VALUES
(1, 'mase', 'pt.iklas', 'dimasputraperdana.12@gmail.com', '$2y$10$MDhIGTXaauEvQNdNuSS.i.oJnNFJD8LrTpBOypxdcdMdCXJRmJMJ.', '089678908765', 'perumperuri', '32', 'KAB. KARAWANG', '41361', '1111111111111111', 'PT', 'Pusat', 'vendor', 'approved', '2025-06-13 08:10:12', '2025-06-22 21:51:32', NULL, NULL, NULL, NULL),
(23, 'dontol', 'pt.mmk', 'if23.rizkysaputra@mhs.ubpkarawang.ac.id', '$2y$10$UR67SSRUFVdY0M76v1vbleWQjrZpph7RGCW8YMHF3B2EuvANad4Du', '089678908765', 'perum peruri blok c 11 no 23', '32', 'KAB. BEKASI', '41361', '000000000000000', 'Perorangan', NULL, 'vendor', 'rejected', '2025-06-22 21:05:44', '2025-06-22 21:52:02', 'rikzy', 'founder', '089576544321', 'if23.rizkysaputra@mhs.ubpkarawang.ac.id'),
(24, 'denis', 'pt.mmw', 'dimasputra.ixf@gmail.com', '$2y$10$eCBaRWf/29HPXoX2hOzUB.5OKB/lbIxrv3IFRByPLTj3ASqJz2RFy', '089678908765', 'perum peruri blok c 11 no 23', '32', 'KAB. KARAWANG', '41361', '123456789012345', 'PT', 'Pusat', 'vendor', 'pending', '2025-06-22 21:15:20', '2025-06-28 02:37:27', 'adit', 'founder', '089576544321', 'dimasputra.ixf@gmail.com'),
(25, 'tailah', 'pt. tai', 'noturpay@gmail.com', '$2y$10$zffoXuafCs7JBi5dU6anjuDYFBDyq5P66SFw2cdLb54/81sBfBfNe', '000000000000', 'pppp', '34', 'KAB. BANTUL', '00000', '098765432112345', 'PT', 'Pusat', 'vendor', 'rejected', '2025-06-22 21:33:15', '2025-06-27 04:18:35', 'siapaya', 'apaaja', '999999999999', 'masterfps.38@gmail.com'),
(26, 'king hitam', 'pt,niga', 'if23.rezawibowo@mhs.ubpkarawang.ac.id', '$2y$10$nY/.Y5JRVtpj.n9FPTvA7eAfyYtPw.SAElU.dAhnx.Gg4tsy4J.8G', '089533334444', 'TelukJambe Timur Perum Peruri Blok C11 No23', '32', 'KAB. KARAWANG', '41361', '999999999912345', 'Perorangan', NULL, 'vendor', 'approved', '2025-06-27 02:01:02', '2025-06-27 02:07:29', 'reza', 'pembantu', '089678907654', 'reza@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `vendor_documents`
--

CREATE TABLE `vendor_documents` (
  `id` bigint UNSIGNED NOT NULL,
  `vendor_id` bigint UNSIGNED NOT NULL,
  `siup` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `siup_status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `tdp` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tdp_status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `akta_perusahaan` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `akta_perusahaan_status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `domisili` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `domisili_status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `npwp_file` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `npwp_status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `lainnya` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lainnya_status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `vendor_documents`
--

INSERT INTO `vendor_documents` (`id`, `vendor_id`, `siup`, `siup_status`, `tdp`, `tdp_status`, `akta_perusahaan`, `akta_perusahaan_status`, `domisili`, `domisili_status`, `npwp_file`, `npwp_status`, `lainnya`, `lainnya_status`, `created_at`, `updated_at`) VALUES
(9, 1, NULL, 'valid', NULL, 'valid', NULL, 'valid', NULL, 'valid', NULL, 'valid', NULL, 'valid', '2025-06-25 07:32:54', '2025-06-25 08:02:00');

-- --------------------------------------------------------

--
-- Table structure for table `vendor_logs`
--

CREATE TABLE `vendor_logs` (
  `id` bigint UNSIGNED NOT NULL,
  `vendor_id` bigint UNSIGNED NOT NULL,
  `action` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `performed_by` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `vendor_logs`
--

INSERT INTO `vendor_logs` (`id`, `vendor_id`, `action`, `performed_by`, `description`, `created_at`, `updated_at`) VALUES
(1, 1, 'validasi_dokumen', 'admin', 'Admin memvalidasi dokumen vendor. Status terbaru: {\"npwp_status\":\"valid\",\"siup_status\":\"valid\",\"tdp_status\":\"valid\",\"akta_perusahaan_status\":\"valid\",\"domisili_status\":\"valid\",\"lainnya_status\":\"valid\"}', '2025-06-25 03:50:45', '2025-06-25 03:50:45'),
(2, 1, 'validasi_dokumen', 'admin', 'Admin memvalidasi dokumen vendor. Status terbaru: {\"npwp_status\":\"invalid\",\"siup_status\":\"invalid\",\"tdp_status\":\"invalid\",\"akta_perusahaan_status\":\"invalid\",\"domisili_status\":\"invalid\",\"lainnya_status\":\"invalid\"}', '2025-06-25 03:54:24', '2025-06-25 03:54:24'),
(3, 1, 'dokumen_upload', 'pt.iklas', 'Vendor mengunggah/memperbarui dokumen: siup, tdp, akta_perusahaan, domisili, lainnya, npwp_file', '2025-06-25 03:58:01', '2025-06-25 03:58:01'),
(4, 1, 'validasi_dokumen', 'admin', 'Admin memvalidasi dokumen vendor. Status terbaru: {\"npwp_status\":\"valid\",\"siup_status\":\"valid\",\"tdp_status\":\"valid\",\"akta_perusahaan_status\":\"valid\",\"domisili_status\":\"valid\",\"lainnya_status\":\"valid\"}', '2025-06-25 03:58:37', '2025-06-25 03:58:37'),
(5, 1, 'validasi_dokumen', 'admin', 'Admin memvalidasi dokumen vendor. Status terbaru: {\"npwp_status\":\"valid\",\"siup_status\":\"valid\",\"tdp_status\":\"valid\",\"akta_perusahaan_status\":\"valid\",\"domisili_status\":\"valid\",\"lainnya_status\":\"valid\"}', '2025-06-25 07:19:50', '2025-06-25 07:19:50'),
(6, 1, 'validasi_dokumen', 'admin', 'Admin memvalidasi dokumen vendor. Status terbaru: {\"npwp_status\":\"valid\",\"siup_status\":\"valid\",\"tdp_status\":\"valid\",\"akta_perusahaan_status\":\"valid\",\"domisili_status\":\"valid\",\"lainnya_status\":\"valid\"}', '2025-06-25 08:02:00', '2025-06-25 08:02:00'),
(7, 1, 'Terbitkan PO', 'Admin', 'PO PO-20250625-001 diterbitkan untuk tender asd.', '2025-06-25 09:09:18', '2025-06-25 09:09:18'),
(8, 26, 'status_update', 'admin', 'Admin mengubah status menjadi APPROVED', '2025-06-27 02:07:33', '2025-06-27 02:07:33'),
(9, 25, 'status_update', 'admin', 'Admin mengubah status menjadi APPROVED', '2025-06-27 04:18:25', '2025-06-27 04:18:25'),
(10, 25, 'status_update', 'admin', 'Admin mengubah status menjadi REJECTED', '2025-06-27 04:18:35', '2025-06-27 04:18:35'),
(11, 1, 'Terbitkan PO', 'Admin', 'PO PO-20250627-001 diterbitkan untuk tender yt.', '2025-06-27 06:57:57', '2025-06-27 06:57:57'),
(12, 1, 'Terbitkan PO', 'Admin', 'PO PO-20250627-002 diterbitkan untuk tender bjkbkbb.', '2025-06-27 07:22:00', '2025-06-27 07:22:00'),
(13, 1, 'Edit PO', 'Admin', 'PO PO-20250627-002 diperbarui oleh admin.', '2025-06-28 02:28:44', '2025-06-28 02:28:44'),
(14, 24, 'status_update', 'admin', 'Admin mengubah status menjadi APPROVED', '2025-06-28 02:37:26', '2025-06-28 02:37:26'),
(15, 24, 'status_update', 'admin', 'Admin mengubah status menjadi PENDING', '2025-06-28 02:37:27', '2025-06-28 02:37:27');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `aanwijzing`
--
ALTER TABLE `aanwijzing`
  ADD PRIMARY KEY (`id`),
  ADD KEY `aanwijzing_tender_id_foreign` (`tender_id`);

--
-- Indexes for table `aanwijzing_kehadiran`
--
ALTER TABLE `aanwijzing_kehadiran`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `aanwijzing_kehadiran_aanwijzing_id_vendor_id_unique` (`aanwijzing_id`,`vendor_id`),
  ADD KEY `aanwijzing_kehadiran_vendor_id_foreign` (`vendor_id`);

--
-- Indexes for table `evaluasi_penawarans`
--
ALTER TABLE `evaluasi_penawarans`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `evaluasi_penawarans_tender_id_vendor_id_unique` (`tender_id`,`vendor_id`),
  ADD KEY `evaluasi_penawarans_vendor_id_foreign` (`vendor_id`),
  ADD KEY `fk_penawaran_id` (`penawaran_id`);

--
-- Indexes for table `invoices`
--
ALTER TABLE `invoices`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `invoices_kode_invoice_unique` (`kode_invoice`),
  ADD KEY `invoices_purchase_order_id_foreign` (`purchase_order_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `penawaran`
--
ALTER TABLE `penawaran`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `penawaran_kode_penawaran_unique` (`kode_penawaran`),
  ADD UNIQUE KEY `penawaran_vendor_tender_unique` (`vendor_id`,`tender_id`),
  ADD KEY `penawaran_tender_id_foreign` (`tender_id`);

--
-- Indexes for table `pengadaan`
--
ALTER TABLE `pengadaan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pengadaan_kode_pengadaan_unique` (`kode_pengadaan`),
  ADD KEY `pengadaan_user_id_foreign` (`user_id`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `pre_vendor_registrations`
--
ALTER TABLE `pre_vendor_registrations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pre_vendor_registrations_email_unique` (`email`),
  ADD UNIQUE KEY `pre_vendor_registrations_token_unique` (`token`);

--
-- Indexes for table `purchase_orders`
--
ALTER TABLE `purchase_orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `purchase_orders_nomor_po_unique` (`kode_po`),
  ADD KEY `purchase_orders_penawaran_id_foreign` (`penawaran_id`);

--
-- Indexes for table `tenders`
--
ALTER TABLE `tenders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tenders_kode_tender_unique` (`kode_tender`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_username_unique` (`username`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `vendors`
--
ALTER TABLE `vendors`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `vendors_email_unique` (`email`);

--
-- Indexes for table `vendor_documents`
--
ALTER TABLE `vendor_documents`
  ADD PRIMARY KEY (`id`),
  ADD KEY `vendor_documents_vendor_id_foreign` (`vendor_id`);

--
-- Indexes for table `vendor_logs`
--
ALTER TABLE `vendor_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `vendor_logs_vendor_id_foreign` (`vendor_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `aanwijzing`
--
ALTER TABLE `aanwijzing`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `aanwijzing_kehadiran`
--
ALTER TABLE `aanwijzing_kehadiran`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `evaluasi_penawarans`
--
ALTER TABLE `evaluasi_penawarans`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `invoices`
--
ALTER TABLE `invoices`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `penawaran`
--
ALTER TABLE `penawaran`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `pengadaan`
--
ALTER TABLE `pengadaan`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `pre_vendor_registrations`
--
ALTER TABLE `pre_vendor_registrations`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `purchase_orders`
--
ALTER TABLE `purchase_orders`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tenders`
--
ALTER TABLE `tenders`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `vendors`
--
ALTER TABLE `vendors`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `vendor_documents`
--
ALTER TABLE `vendor_documents`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `vendor_logs`
--
ALTER TABLE `vendor_logs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `aanwijzing`
--
ALTER TABLE `aanwijzing`
  ADD CONSTRAINT `aanwijzing_tender_id_foreign` FOREIGN KEY (`tender_id`) REFERENCES `tenders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `aanwijzing_kehadiran`
--
ALTER TABLE `aanwijzing_kehadiran`
  ADD CONSTRAINT `aanwijzing_kehadiran_aanwijzing_id_foreign` FOREIGN KEY (`aanwijzing_id`) REFERENCES `aanwijzing` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `aanwijzing_kehadiran_vendor_id_foreign` FOREIGN KEY (`vendor_id`) REFERENCES `vendors` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `evaluasi_penawarans`
--
ALTER TABLE `evaluasi_penawarans`
  ADD CONSTRAINT `evaluasi_penawarans_tender_id_foreign` FOREIGN KEY (`tender_id`) REFERENCES `tenders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `evaluasi_penawarans_vendor_id_foreign` FOREIGN KEY (`vendor_id`) REFERENCES `vendors` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_penawaran_id` FOREIGN KEY (`penawaran_id`) REFERENCES `penawaran` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `invoices`
--
ALTER TABLE `invoices`
  ADD CONSTRAINT `invoices_purchase_order_id_foreign` FOREIGN KEY (`purchase_order_id`) REFERENCES `purchase_orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `penawaran`
--
ALTER TABLE `penawaran`
  ADD CONSTRAINT `penawaran_tender_id_foreign` FOREIGN KEY (`tender_id`) REFERENCES `tenders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `penawaran_vendor_id_foreign` FOREIGN KEY (`vendor_id`) REFERENCES `vendors` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `pengadaan`
--
ALTER TABLE `pengadaan`
  ADD CONSTRAINT `pengadaan_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `purchase_orders`
--
ALTER TABLE `purchase_orders`
  ADD CONSTRAINT `purchase_orders_penawaran_id_foreign` FOREIGN KEY (`penawaran_id`) REFERENCES `penawaran` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `vendor_documents`
--
ALTER TABLE `vendor_documents`
  ADD CONSTRAINT `vendor_documents_vendor_id_foreign` FOREIGN KEY (`vendor_id`) REFERENCES `vendors` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `vendor_logs`
--
ALTER TABLE `vendor_logs`
  ADD CONSTRAINT `vendor_logs_vendor_id_foreign` FOREIGN KEY (`vendor_id`) REFERENCES `vendors` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
