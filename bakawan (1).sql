-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 04 Des 2026 pada 01.33
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.31

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bakawan`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `aktivitas_pembelajaran`
--

CREATE TABLE `aktivitas_pembelajaran` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `sekolah_id` bigint(20) UNSIGNED DEFAULT NULL,
  `judul` varchar(255) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `jenis` varchar(255) NOT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('laravel-cache-356a192b7913b04c54574d18c28d46e6395428ab', 'i:1;', 1796332288),
('laravel-cache-356a192b7913b04c54574d18c28d46e6395428ab:timer', 'i:1796332288;', 1796332288);

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `coin_packages`
--

CREATE TABLE `coin_packages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `coins` int(10) UNSIGNED NOT NULL,
  `bonus_coins` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `price` int(10) UNSIGNED NOT NULL,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `coin_packages`
--

INSERT INTO `coin_packages` (`id`, `name`, `coins`, `bonus_coins`, `price`, `sort_order`, `active`, `created_at`, `updated_at`) VALUES
(1, '100 Koin', 100, 0, 2000, 1, 1, '2026-12-03 10:34:37', '2026-12-03 10:34:37'),
(2, '250 Koin', 250, 0, 4000, 2, 1, '2026-12-03 10:34:37', '2026-12-03 10:34:37'),
(3, '500 Koin', 500, 0, 7500, 3, 1, '2026-12-03 10:34:37', '2026-12-03 10:34:37'),
(4, '1.000 Koin', 1000, 0, 12000, 4, 1, '2026-12-03 10:34:37', '2026-12-03 10:34:37'),
(5, '1.500 Koin', 1500, 0, 17000, 5, 1, '2026-12-03 10:34:37', '2026-12-03 10:34:37'),
(6, '2.500 Koin', 2500, 0, 25000, 6, 1, '2026-12-03 10:34:37', '2026-12-03 10:34:37');

-- --------------------------------------------------------

--
-- Struktur dari tabel `coin_transactions`
--

CREATE TABLE `coin_transactions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` varchar(255) NOT NULL,
  `player_id` bigint(20) UNSIGNED NOT NULL,
  `package_id` bigint(20) UNSIGNED NOT NULL,
  `coins` int(10) UNSIGNED NOT NULL,
  `bonus_coins` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `amount` int(10) UNSIGNED NOT NULL,
  `balance_before` int(10) UNSIGNED DEFAULT NULL,
  `balance_after` int(10) UNSIGNED DEFAULT NULL,
  `payment_type` varchar(255) DEFAULT NULL,
  `transaction_id` varchar(255) DEFAULT NULL,
  `snap_token` varchar(255) DEFAULT NULL,
  `redirect_url` text DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `is_sandbox` tinyint(1) NOT NULL DEFAULT 1,
  `coins_added` tinyint(1) NOT NULL DEFAULT 0,
  `paid_at` timestamp NULL DEFAULT NULL,
  `credited_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `evaluasi_tokens`
--

CREATE TABLE `evaluasi_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `sekolah_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `kode` varchar(255) NOT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `evaluasi_tokens`
--

INSERT INTO `evaluasi_tokens` (`id`, `sekolah_id`, `user_id`, `kode`, `aktif`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'BK-CHSOAKQUNT', 1, '2026-11-06 00:09:37', '2026-11-06 00:09:37'),
(2, 1, 1, 'BK-9R4O3', 1, '2026-11-06 00:18:02', '2026-11-06 00:18:02'),
(3, 1, 1, 'BK-JHP', 1, '2026-11-06 00:18:32', '2026-11-06 00:18:32'),
(4, 1, 1, 'BK-CT2', 1, '2026-11-06 00:22:23', '2026-11-06 00:22:23'),
(5, 1, 1, 'BK-J18', 1, '2026-11-06 00:58:56', '2026-11-06 00:58:56'),
(6, 1, 1, 'BK-GWX', 1, '2026-11-18 19:02:35', '2026-11-18 19:02:35'),
(7, 1, 1, 'BK-DDS', 1, '2026-12-03 09:58:34', '2026-12-03 09:58:34'),
(8, 1, 1, 'BK-SN7', 1, '2026-12-03 10:02:54', '2026-12-03 10:02:54'),
(9, 1, 1, 'BK-KPL', 1, '2026-12-03 10:32:42', '2026-12-03 10:32:42'),
(10, 1, 1, 'BK-RXT', 1, '2026-12-03 10:55:11', '2026-12-03 10:55:11'),
(11, 1, 1, 'BK-GQ9', 1, '2026-12-03 11:18:52', '2026-12-03 11:18:52'),
(12, 1, 1, 'BK-E3H', 1, '2026-12-03 13:14:26', '2026-12-03 13:14:26'),
(13, 1, 1, 'BK-ABR', 1, '2026-12-03 13:28:26', '2026-12-03 13:28:26');

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `food_drop_characters`
--

CREATE TABLE `food_drop_characters` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `price` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `image` varchar(255) NOT NULL,
  `eating_image` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `habitat` text DEFAULT NULL,
  `role` varchar(255) DEFAULT NULL,
  `foods` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`foods`)),
  `hazards` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`hazards`)),
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `food_drop_characters`
--

INSERT INTO `food_drop_characters` (`id`, `code`, `name`, `price`, `image`, `eating_image`, `description`, `habitat`, `role`, `foods`, `hazards`, `active`, `created_at`, `updated_at`) VALUES
(1, 'bangau', 'Bangau', 0, 'bangau.png', 'bangau-makan.png', 'Burung berkaki panjang yang mencari makanan di sekitar perairan.', 'Sungai, rawa, sawah dan perairan dangkal.', 'Konsumen pemakan hewan', '[\"ikan-kecil\",\"udang\",\"katak-kecil\"]', '[\"batu\",\"botol-plastik\",\"kantong-plastik\",\"kaleng\",\"pecahan-kaca\",\"sampah\"]', 1, '2026-12-03 10:34:37', '2026-12-03 10:34:37'),
(2, 'katak', 'Katak', 150, 'katak.png', 'katak-makan.png', 'Hewan amfibi yang membantu mengendalikan populasi serangga.', 'Rawa, kolam, sawah dan tepian sungai.', 'Konsumen pemakan serangga', '[\"nyamuk\",\"lalat\",\"jangkrik\",\"capung\"]', '[\"batu\",\"botol-plastik\",\"kantong-plastik\",\"kaleng\",\"pecahan-kaca\",\"sampah\"]', 1, '2026-12-03 10:34:37', '2026-12-03 10:34:37'),
(3, 'ikan', 'Ikan', 300, 'ikan.png', 'ikan-makan.png', 'Hewan air yang dalam permainan memakan organisme kecil.', 'Sungai, rawa dan kolam.', 'Konsumen ekosistem air', '[\"plankton\",\"larva\"]', '[\"batu\",\"botol-plastik\",\"kantong-plastik\",\"kaleng\",\"pecahan-kaca\",\"sampah\"]', 1, '2026-12-03 10:34:37', '2026-12-03 10:34:37'),
(4, 'bebek', 'Bebek', 500, 'bebek.png', 'bebek-makan.png', 'Unggas yang dapat memakan tumbuhan dan hewan kecil.', 'Rawa, sawah, kolam dan tepian sungai.', 'Konsumen omnivora', '[\"biji-bijian\",\"tumbuhan-air\",\"larva\"]', '[\"batu\",\"botol-plastik\",\"kantong-plastik\",\"kaleng\",\"pecahan-kaca\",\"sampah\"]', 1, '2026-12-03 10:34:37', '2026-12-03 10:34:37'),
(5, 'biawak', 'Biawak', 750, 'biawak.png', 'biawak-makan.png', 'Reptil yang memangsa berbagai hewan kecil.', 'Tepian sungai, rawa dan kawasan lahan basah.', 'Predator dalam ekosistem', '[\"ikan-kecil\",\"katak-kecil\",\"udang\"]', '[\"batu\",\"botol-plastik\",\"kantong-plastik\",\"kaleng\",\"pecahan-kaca\",\"sampah\"]', 1, '2026-12-03 10:34:37', '2026-12-03 10:34:37');

-- --------------------------------------------------------

--
-- Struktur dari tabel `food_drop_players`
--

CREATE TABLE `food_drop_players` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `siswa_id` bigint(20) UNSIGNED NOT NULL,
  `sekolah_id` bigint(20) UNSIGNED NOT NULL,
  `player_code` varchar(255) NOT NULL,
  `pin_hash` varchar(255) NOT NULL,
  `coins` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `best_score` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `completed_missions` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `selected_character` varchar(255) NOT NULL DEFAULT 'bangau',
  `tutorial_seen` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `food_drop_players`
--

INSERT INTO `food_drop_players` (`id`, `siswa_id`, `sekolah_id`, `player_code`, `pin_hash`, `coins`, `best_score`, `completed_missions`, `selected_character`, `tutorial_seen`, `created_at`, `updated_at`) VALUES
(1, 9, 1, 'MSB-WKCAPRHAFYAO', '$2y$12$/zPxZG/SqBqJZHl8I4NUDebexx3wUuPlcOk.2cflNnlzmqhE2R.Bm', 75, 280, 3, 'bangau', 0, '2026-12-03 11:19:48', '2026-12-03 13:10:29');

-- --------------------------------------------------------

--
-- Struktur dari tabel `food_drop_player_characters`
--

CREATE TABLE `food_drop_player_characters` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `player_id` bigint(20) UNSIGNED NOT NULL,
  `character_id` bigint(20) UNSIGNED NOT NULL,
  `purchase_price` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `unlocked_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `food_drop_player_characters`
--

INSERT INTO `food_drop_player_characters` (`id`, `player_id`, `character_id`, `purchase_price`, `unlocked_at`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 0, '2026-12-03 11:19:48', '2026-12-03 11:19:48', '2026-12-03 11:19:48'),
(2, 1, 2, 150, '2026-12-03 12:26:18', '2026-12-03 12:26:18', '2026-12-03 12:26:18');

-- --------------------------------------------------------

--
-- Struktur dari tabel `food_drop_results`
--

CREATE TABLE `food_drop_results` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `attempt_id` char(36) NOT NULL,
  `player_id` bigint(20) UNSIGNED NOT NULL,
  `character` varchar(255) NOT NULL,
  `mission` int(10) UNSIGNED NOT NULL,
  `score` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `coins_earned` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `food_caught` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `quiz_correct` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `quiz_answered` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `remaining_lives` int(10) UNSIGNED NOT NULL DEFAULT 3,
  `stars` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `medal` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'completed',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `food_drop_results`
--

INSERT INTO `food_drop_results` (`id`, `attempt_id`, `player_id`, `character`, `mission`, `score`, `coins_earned`, `food_caught`, `quiz_correct`, `quiz_answered`, `remaining_lives`, `stars`, `medal`, `status`, `created_at`, `updated_at`) VALUES
(1, '2017c253-bf0b-4a51-aba8-fb6857e34905', 1, 'bangau', 1, 140, 35, 10, 2, 2, 1, 3, 'emas', 'completed', '2026-12-03 12:18:09', '2026-12-03 12:18:09'),
(2, '2a5fa7c8-a6c1-46fe-bee8-154f85da3c4a', 1, 'bangau', 2, 170, 70, 15, 1, 3, 1, 1, 'perunggu', 'completed', '2026-12-03 12:20:07', '2026-12-03 12:20:07'),
(3, '80222c7e-9a2e-4319-8a0f-446aba715158', 1, 'bangau', 3, 280, 80, 20, 4, 4, 2, 3, 'emas', 'completed', '2026-12-03 12:21:44', '2026-12-03 12:21:44'),
(4, 'fdfafae6-ba60-47a2-b455-4f269837c575', 1, 'bangau', 1, 120, 40, 10, 1, 2, 3, 2, 'perak', 'completed', '2026-12-03 13:10:29', '2026-12-03 13:10:29');

-- --------------------------------------------------------

--
-- Struktur dari tabel `games`
--

CREATE TABLE `games` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `judul` varchar(255) NOT NULL,
  `jenis` varchar(255) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `pasangan` longtext NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `games`
--

INSERT INTO `games` (`id`, `judul`, `jenis`, `deskripsi`, `pasangan`, `created_at`, `updated_at`) VALUES
(1, 'Biotik', 'memory', NULL, 'a|b\nc|d', '2026-10-08 03:08:27', '2026-10-08 03:08:27'),
(3, 'novel', 'dragdrop', NULL, 'tyvf | jhhjg\nvgk | jhjg', '2026-10-08 03:23:42', '2026-10-08 03:23:42');

-- --------------------------------------------------------

--
-- Struktur dari tabel `guru_profiles`
--

CREATE TABLE `guru_profiles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `nip_nuptk` varchar(255) DEFAULT NULL,
  `sekolah` varchar(255) DEFAULT NULL,
  `mata_pelajaran` varchar(255) DEFAULT NULL,
  `kelas` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `sekolah_id` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `guru_profiles`
--

INSERT INTO `guru_profiles` (`id`, `user_id`, `nip_nuptk`, `sekolah`, `mata_pelajaran`, `kelas`, `created_at`, `updated_at`, `sekolah_id`) VALUES
(2, 1, NULL, 'SDN 1 Banjarmasin', NULL, NULL, '2026-11-05 23:57:55', '2026-11-05 23:57:55', 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `hasil_kuis`
--

CREATE TABLE `hasil_kuis` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `siswa_id` bigint(20) UNSIGNED NOT NULL,
  `jumlah_benar` tinyint(3) UNSIGNED NOT NULL,
  `jumlah_soal` tinyint(3) UNSIGNED NOT NULL,
  `nilai` tinyint(3) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `evaluasi_token_id` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `hasil_kuis`
--

INSERT INTO `hasil_kuis` (`id`, `siswa_id`, `jumlah_benar`, `jumlah_soal`, `nilai`, `created_at`, `updated_at`, `evaluasi_token_id`) VALUES
(1, 2, 0, 5, 0, '2026-10-14 23:21:32', '2026-10-14 23:21:32', NULL),
(2, 3, 4, 5, 80, '2026-10-14 23:38:07', '2026-10-14 23:38:07', NULL),
(3, 5, 3, 5, 60, '2026-10-30 00:53:10', '2026-10-30 00:53:10', NULL),
(4, 8, 4, 6, 67, '2026-11-06 00:23:23', '2026-11-06 00:23:23', NULL),
(5, 6, 4, 5, 80, '2026-12-03 13:16:28', '2026-12-03 13:16:28', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `hubungan_ekosistem`
--

CREATE TABLE `hubungan_ekosistem` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `objek_kiri` varchar(255) NOT NULL,
  `gambar_kiri` varchar(255) NOT NULL,
  `objek_kanan` varchar(255) NOT NULL,
  `gambar_kanan` varchar(255) NOT NULL,
  `hubungan` text NOT NULL,
  `clue` text NOT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `hubungan_ekosistem`
--

INSERT INTO `hubungan_ekosistem` (`id`, `objek_kiri`, `gambar_kiri`, `objek_kanan`, `gambar_kanan`, `hubungan`, `clue`, `aktif`, `created_at`, `updated_at`) VALUES
(1, 'Ikan', '665ff0a2-75b1-424f-8c6e-ef483c4300c1.png', 'Air', '98fde9d8-adf7-4d0b-9679-611c16a4a3d1.png', 'Ikan membutuhkan air sebagai tempat hidup', 'Di mana ikan hidup dan berenang?', 1, '2026-11-16 13:15:12', '2026-11-16 13:15:12'),
(3, 'Monyet', '06c81151-2ac7-437b-87d5-45a9c41d46c0.png', 'Pohon', 'beae3808-8df0-48b2-b0c6-a695d085d1f9.png', 'Pohon menjadi tempat monyet beraktivitas, berlindung, dan mencari makanan.', 'Di mana monyet dapat memanjat dan berlindung?', 1, '2026-12-01 07:52:01', '2026-12-01 07:52:01');

-- --------------------------------------------------------

--
-- Struktur dari tabel `item_petualangan`
--

CREATE TABLE `item_petualangan` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `misi_petualangan_id` bigint(20) UNSIGNED NOT NULL,
  `kode` varchar(60) NOT NULL,
  `jenis` varchar(20) NOT NULL,
  `label` varchar(150) NOT NULL,
  `asset_key` varchar(50) NOT NULL,
  `posisi_x` tinyint(3) UNSIGNED NOT NULL,
  `posisi_y` tinyint(3) UNSIGNED NOT NULL,
  `poin` smallint(5) UNSIGNED NOT NULL DEFAULT 0,
  `urutan` smallint(5) UNSIGNED NOT NULL DEFAULT 1,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `item_petualangan`
--

INSERT INTO `item_petualangan` (`id`, `misi_petualangan_id`, `kode`, `jenis`, `label`, `asset_key`, `posisi_x`, `posisi_y`, `poin`, `urutan`, `aktif`, `created_at`, `updated_at`) VALUES
(1, 1, 'fish0', 'fish', 'Ikan', 'ikan', 14, 70, 10, 1, 1, '2026-11-20 00:07:32', '2026-11-20 00:07:32'),
(2, 1, 'fish1', 'fish', 'Ikan', 'ikan', 29, 70, 10, 2, 1, '2026-11-20 00:07:32', '2026-11-20 00:07:32'),
(3, 1, 'fish2', 'fish', 'Ikan', 'ikan', 46, 70, 10, 3, 1, '2026-11-20 00:07:32', '2026-11-20 00:07:32'),
(4, 1, 'fish3', 'fish', 'Ikan', 'ikan', 65, 70, 10, 4, 1, '2026-11-20 00:07:32', '2026-11-20 00:07:32'),
(5, 1, 'fish4', 'fish', 'Ikan', 'ikan', 82, 70, 10, 5, 1, '2026-11-20 00:07:32', '2026-11-20 00:07:32'),
(6, 1, 'quiz1', 'quiz', 'Teratai', 'teratai', 20, 59, 20, 6, 1, '2026-11-20 00:07:32', '2026-11-20 00:07:32'),
(7, 1, 'quiz2', 'quiz', 'Air', 'air', 39, 59, 20, 7, 1, '2026-11-20 00:07:32', '2026-11-20 00:07:32'),
(8, 1, 'quiz3', 'quiz', 'Batu', 'batu', 58, 59, 20, 8, 1, '2026-11-20 00:07:32', '2026-11-20 00:07:32'),
(9, 1, 'quiz4', 'quiz', 'Ikan', 'ikan', 76, 59, 20, 9, 1, '2026-11-20 00:07:32', '2026-11-20 00:07:32'),
(10, 1, 'haz1', 'hazard', 'Plastik berbahaya', 'sampah', 35, 78, 0, 10, 1, '2026-11-20 00:07:32', '2026-11-20 00:07:32'),
(11, 1, 'haz2', 'hazard', 'Batu rintangan', 'batu', 70, 78, 0, 11, 1, '2026-11-20 00:07:32', '2026-11-20 00:07:32'),
(12, 1, 'goal', 'goal', 'Bendera akhir', 'bendera', 95, 76, 0, 12, 1, '2026-11-20 00:07:32', '2026-11-20 00:07:32'),
(13, 2, 'q1', 'quiz', 'Teka-teki 1', 'teratai', 18, 59, 20, 1, 1, '2026-11-20 00:07:32', '2026-11-20 00:07:32'),
(14, 2, 'q2', 'quiz', 'Teka-teki 2', 'serangga', 46, 59, 20, 2, 1, '2026-11-20 00:07:32', '2026-11-20 00:07:32'),
(15, 2, 'q3', 'quiz', 'Teka-teki 3', 'ikan', 75, 59, 20, 3, 1, '2026-11-20 00:07:32', '2026-11-20 00:07:32'),
(16, 2, 'post0', 'post', 'Pos 1', 'papan', 25, 70, 10, 4, 1, '2026-11-20 00:07:32', '2026-11-20 00:07:32'),
(17, 2, 'post1', 'post', 'Pos 2', 'papan', 40, 70, 10, 5, 1, '2026-11-20 00:07:32', '2026-11-20 00:07:32'),
(18, 2, 'post2', 'post', 'Pos 3', 'papan', 62, 70, 10, 6, 1, '2026-11-20 00:07:32', '2026-11-20 00:07:32'),
(19, 2, 'post3', 'post', 'Pos 4', 'papan', 84, 70, 10, 7, 1, '2026-11-20 00:07:32', '2026-11-20 00:07:32'),
(20, 2, 'haz1', 'hazard', 'Batu rintangan', 'batu', 34, 78, 0, 8, 1, '2026-11-20 00:07:32', '2026-11-20 00:07:32'),
(21, 2, 'haz2', 'hazard', 'Rintangan', 'sampah', 68, 78, 0, 9, 1, '2026-11-20 00:07:32', '2026-11-20 00:07:32'),
(22, 2, 'goal', 'goal', 'Sarang bangau', 'bendera', 95, 76, 0, 10, 1, '2026-11-20 00:07:32', '2026-11-20 00:07:32'),
(23, 3, 'trash0', 'trash', 'Sampah untuk dibersihkan', 'sampah', 13, 70, 10, 1, 1, '2026-11-20 00:07:32', '2026-11-20 00:07:32'),
(24, 3, 'trash1', 'trash', 'Sampah untuk dibersihkan', 'sampah', 25, 70, 10, 2, 1, '2026-11-20 00:07:32', '2026-11-20 00:07:32'),
(25, 3, 'trash2', 'trash', 'Sampah untuk dibersihkan', 'sampah', 37, 70, 10, 3, 1, '2026-11-20 00:07:32', '2026-11-20 00:07:32'),
(26, 3, 'trash3', 'trash', 'Sampah untuk dibersihkan', 'sampah', 51, 70, 10, 4, 1, '2026-11-20 00:07:32', '2026-11-20 00:07:32'),
(27, 3, 'trash4', 'trash', 'Sampah untuk dibersihkan', 'sampah', 67, 70, 10, 5, 1, '2026-11-20 00:07:32', '2026-11-20 00:07:32'),
(28, 3, 'trash5', 'trash', 'Sampah untuk dibersihkan', 'sampah', 83, 70, 10, 6, 1, '2026-11-20 00:07:32', '2026-11-20 00:07:32'),
(29, 3, 'animal1', 'animal', 'Bantu ikan', 'ikan', 31, 59, 20, 7, 1, '2026-11-20 00:07:32', '2026-11-20 00:07:32'),
(30, 3, 'animal2', 'animal', 'Bantu katak', 'katak', 72, 59, 20, 8, 1, '2026-11-20 00:07:32', '2026-11-20 00:07:32'),
(31, 3, 'q1', 'quiz', 'Tantangan 1', 'papan', 44, 59, 20, 9, 1, '2026-11-20 00:07:32', '2026-11-20 00:07:32'),
(32, 3, 'q2', 'quiz', 'Tantangan 2', 'papan', 80, 59, 20, 10, 1, '2026-11-20 00:07:32', '2026-11-20 00:07:32'),
(33, 3, 'haz1', 'hazard', 'Rintangan berbahaya', 'batu', 57, 78, 0, 11, 1, '2026-11-20 00:07:32', '2026-11-20 00:07:32'),
(34, 3, 'goal', 'goal', 'Tujuan akhir', 'bendera', 95, 76, 0, 12, 1, '2026-11-20 00:07:32', '2026-11-20 00:07:32');

-- --------------------------------------------------------

--
-- Struktur dari tabel `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `job_batches`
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
-- Struktur dari tabel `materis`
--

CREATE TABLE `materis` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `judul` varchar(255) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `konten` longtext NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `durasi` varchar(255) DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `ringkasan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `materis`
--

INSERT INTO `materis` (`id`, `judul`, `deskripsi`, `konten`, `created_at`, `updated_at`, `durasi`, `gambar`, `ringkasan`) VALUES
(7, 'Komponen Biotik dan Abiotik', 'Pembelajaran IPAS Kelas V tentang komponen biotik dan abiotik dalam ekosistem lahan basah Banjarmasin.', 'Ekosistem adalah hubungan antara makhluk hidup dan lingkungan tidak hidup yang berada di suatu tempat. Semua bagian dalam ekosistem saling berinteraksi dan saling memengaruhi.', '2026-10-29 05:24:54', '2026-10-29 06:02:40', NULL, 'materi/LeE2w7sVoc3VsWTMi7UTTWReqIKkgq0MBUtSy7Wj.png', 'Ekosistem merupakan hubungan antara makhluk hidup dan lingkungan tidak hidup yang saling memengaruhi.\r\n\r\nKomponen biotik adalah semua makhluk hidup, contohnya ikan, katak, teratai, dan bangau.\r\n\r\nKomponen abiotik adalah unsur tidak hidup, contohnya air, tanah, udara, cahaya matahari, dan suhu.\r\n\r\nKomponen biotik membutuhkan komponen abiotik. Contohnya ikan membutuhkan air dan teratai membutuhkan cahaya matahari.\r\n\r\nSungai dan rawa di Banjarmasin merupakan contoh lingkungan lahan basah yang memiliki hubungan antara komponen biotik dan abiotik.'),
(10, 'Hubungan dalam Ekosistem', 'Pelajari bagaimana komponen ekosistem saling berhubungan, saling membutuhkan, dan saling memengaruhi dalam menjaga keseimbangan lingkungan.', 'Hubungan dalam ekosistem merupakan interaksi antara komponen biotik dan abiotik yang saling memengaruhi. Komponen biotik meliputi makhluk hidup, seperti manusia, hewan, dan tumbuhan. Sementara itu, komponen abiotik meliputi air, tanah, udara, dan cahaya matahari.\r\n\r\nSemua komponen tersebut saling berhubungan untuk mendukung kehidupan dalam suatu ekosistem.', '2026-11-26 07:19:21', '2026-11-26 07:19:21', '20 Menit', 'materi/PVzFWvdR4viAOUJNxiIfpOhRtZH7yu3bdpi3TXLq.png', 'Ekosistem merupakan hubungan antara makhluk hidup dan lingkungan tidak hidup yang saling berinteraksi.\r\n\r\nDalam ekosistem terdapat berbagai hubungan, yaitu:\r\n1. Hubungan komponen biotik dan abiotik.\r\n2. Hubungan antar makhluk hidup.\r\n3. Rantai makanan.\r\n4. Jaring-jaring makanan.\r\n5. Keseimbangan ekosistem.\r\n\r\nSetiap makhluk hidup saling bergantung untuk memenuhi kebutuhan hidupnya. Oleh karena itu, kita harus menjaga lingkungan agar keseimbangan ekosistem tetap terpelihara.');

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_09_28_042943_create_objek_aktivitas_table', 1),
(5, '2026_10_01_235432_create_hubungan_ekosistems_table', 1),
(6, '2026_10_08_094926_create_materis_table', 2),
(7, '2026_10_08_101415_add_gambar_durasi_to_materis_table', 3),
(8, '2026_10_08_110247_create_games_table', 4),
(9, '2026_10_08_124900_add_ringkasan_to_materis_table', 5),
(10, '2026_10_08_124927_create_subbab_materis_table', 6),
(11, '2026_10_08_141304_add_pengantar_contoh_to_subbab_materis_table', 7),
(12, '2026_10_08_144523_add_pengantar_contoh_to_subbab_materis_table', 8),
(13, '2026_10_08_144725_add_ringkasan_to_materis_table', 9),
(14, '2026_10_09_073629_create_soal_kuis_table', 10),
(15, '2026_10_15_063112_create_siswas_table', 11),
(16, '2026_10_15_064926_create_hasil_kuis_table', 12),
(17, '2026_10_29_114041_add_profile_fields_to_users_table', 13),
(18, '2026_10_29_114720_create_guru_profiles_table', 14),
(19, '2026_11_05_171720_make_materi_id_nullable_in_soal_kuis_table', 15),
(20, '2026_11_05_173512_add_pembahasan_to_soal_kuis_table', 16),
(21, '2026_11_06_074128_create_sekolahs_table', 17),
(22, '2026_11_06_074426_add_sekolah_id_to_guru_profiles_table', 18),
(23, '2026_11_06_074908_add_columns_to_sekolahs_table', 19),
(24, '2026_11_06_080146_create_evaluasi_tokens_table', 20),
(25, '2026_11_13_081832_create_aktivitas_pembelajarans_table', 21),
(26, '2026_11_20_080509_create_misi_petualangans_table', 22),
(27, '2026_11_20_080515_create_item_petualangans_table', 22),
(28, '2026_11_20_080520_create_pertanyaan_petualangans_table', 22),
(29, '2026_12_01_014145_add_deskripsi_konten_to_materis_table', 23),
(30, '2026_12_01_160618_create_produk_wirausaha_table', 23),
(31, '2026_12_01_161232_add_bahan_baku_to_produk_wirausaha_table', 24),
(32, '2026_12_03_144958_add_gambar_to_subbab_materis_table', 25),
(33, '2026_12_03_123514_create_food_drop_system_tables', 26),
(34, '2026_12_03_190317_add_sekolah_id_to_siswa_table', 27),
(35, '2026_12_03_190724_add_sekolah_id_column_to_siswa_table', 28);

-- --------------------------------------------------------

--
-- Struktur dari tabel `misi_petualangan`
--

CREATE TABLE `misi_petualangan` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(150) NOT NULL,
  `tutorial` text NOT NULL,
  `fakta` text DEFAULT NULL,
  `urutan` smallint(5) UNSIGNED NOT NULL DEFAULT 1,
  `background_index` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `platform_layout` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `misi_petualangan`
--

INSERT INTO `misi_petualangan` (`id`, `nama`, `tutorial`, `fakta`, `urutan`, `background_index`, `platform_layout`, `aktif`, `created_at`, `updated_at`) VALUES
(1, 'Kenali Lingkungan', 'Kumpulkan 5 ikan, kenali 4 objek biotik dan abiotik, hindari rintangan, lalu capai bendera.', 'Biotik adalah makhluk hidup, sedangkan abiotik adalah komponen tak hidup.', 1, 0, 0, 1, '2026-11-20 00:07:32', '2026-11-20 00:07:32'),
(2, 'Bantu Si Bangau', 'Selesaikan 3 teka-teki hubungan ekosistem, lewati 4 pos, dan capai tujuan.', 'Rantai makanan menunjukkan perpindahan energi dari produsen ke konsumen.', 2, 1, 1, 1, '2026-11-20 00:07:32', '2026-11-20 00:07:32'),
(3, 'Jaga Keseimbangan', 'Bersihkan 6 sampah, bantu 2 hewan, dan jawab 2 tantangan pelestarian.', 'Mengurangi sampah plastik membantu melindungi habitat hewan air.', 3, 2, 2, 1, '2026-11-20 00:07:32', '2026-11-20 00:07:32');

-- --------------------------------------------------------

--
-- Struktur dari tabel `objek_aktivitas`
--

CREATE TABLE `objek_aktivitas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_objek` varchar(255) NOT NULL,
  `gambar` varchar(255) NOT NULL,
  `kategori` enum('biotik','abiotik') NOT NULL,
  `penjelasan` text NOT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `objek_aktivitas`
--

INSERT INTO `objek_aktivitas` (`id`, `nama_objek`, `gambar`, `kategori`, `penjelasan`, `aktif`, `created_at`, `updated_at`) VALUES
(2, 'Katak', '05a781a9-f998-49e2-ba26-3c8dcf8c3431.png', 'biotik', 'Katak termasuk komponen biotik karena merupakan makhluk hidup', 1, '2026-11-16 13:08:39', '2026-11-16 13:08:39'),
(3, 'Air', '7d77f115-fa7a-455a-ab56-1928556651a3.png', 'abiotik', 'Air termasuk ke dalam komponen abiotik', 1, '2026-11-16 13:09:11', '2026-11-16 13:09:11'),
(4, 'Awan', '6303fe8f-5d2e-4597-959f-c18a987a1216.png', 'abiotik', 'Awan termasuk komponen abiotik karena merupakan kumpulan titik air atau kristal es di atmosfer dan bukan makhluk hidup.', 1, '2026-12-01 07:19:46', '2026-12-01 07:24:45'),
(5, 'Batu', '83958662-8373-4a91-a4db-c7ea109cf9b2.png', 'abiotik', 'Batu termasuk komponen abiotik karena merupakan benda tak hidup yang terdapat di lingkungan alam.', 1, '2026-12-01 07:20:24', '2026-12-01 07:24:58'),
(6, 'Kucing', '52d5adec-afc2-4bb4-ac66-49df007fd89a.png', 'biotik', 'Kucing termasuk komponen biotik karena merupakan hewan yang dapat bernapas, tumbuh, bergerak, berkembang biak, dan membutuhkan makanan.', 1, '2026-12-01 07:45:02', '2026-12-01 07:45:02'),
(7, 'Tomat', 'c2699c1c-11ea-4a99-ac6d-024a3f91dbce.jpg', 'biotik', 'Tomat termasuk komponen biotik karena merupakan tumbuhan hidup yang dapat tumbuh, berkembang, membutuhkan air dan cahaya matahari, serta menghasilkan buah.', 1, '2026-12-02 23:51:05', '2026-12-02 23:51:05');

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pertanyaan_petualangan`
--

CREATE TABLE `pertanyaan_petualangan` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `item_petualangan_id` bigint(20) UNSIGNED NOT NULL,
  `pertanyaan` text NOT NULL,
  `pilihan_jawaban` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`pilihan_jawaban`)),
  `jawaban_benar` tinyint(3) UNSIGNED NOT NULL,
  `penjelasan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `pertanyaan_petualangan`
--

INSERT INTO `pertanyaan_petualangan` (`id`, `item_petualangan_id`, `pertanyaan`, `pilihan_jawaban`, `jawaban_benar`, `penjelasan`, `created_at`, `updated_at`) VALUES
(1, 6, 'Teratai termasuk komponen apa?', '[\"Biotik\",\"Abiotik\"]', 0, 'Teratai termasuk biotik karena merupakan tumbuhan hidup.', '2026-11-20 00:07:32', '2026-11-20 00:07:32'),
(2, 7, 'Air sungai termasuk komponen apa?', '[\"Biotik\",\"Abiotik\"]', 1, 'Air termasuk abiotik karena bukan makhluk hidup.', '2026-11-20 00:07:32', '2026-11-20 00:07:32'),
(3, 8, 'Batu termasuk komponen apa?', '[\"Biotik\",\"Abiotik\"]', 1, 'Batu merupakan komponen abiotik.', '2026-11-20 00:07:32', '2026-11-20 00:07:32'),
(4, 9, 'Mengapa ikan termasuk biotik?', '[\"Karena ikan bernapas dan tumbuh\",\"Karena ikan berada di air\"]', 0, 'Ikan termasuk biotik karena memiliki ciri makhluk hidup.', '2026-11-20 00:07:32', '2026-11-20 00:07:32'),
(5, 13, 'Organisme yang berperan sebagai produsen adalah ...', '[\"Tumbuhan air\",\"Bangau\",\"Katak\"]', 0, 'Tumbuhan air membuat makanan sendiri sehingga menjadi produsen.', '2026-11-20 00:07:32', '2026-11-20 00:07:32'),
(6, 14, 'Urutan rantai makanan yang benar adalah ...', '[\"Tumbuhan \\u2192 serangga \\u2192 katak \\u2192 bangau\",\"Bangau \\u2192 tumbuhan \\u2192 serangga\"]', 0, 'Rantai makanan dimulai dari produsen, kemudian konsumen.', '2026-11-20 00:07:32', '2026-11-20 00:07:32'),
(7, 15, 'Bangau yang memakan ikan berperan sebagai ...', '[\"Produsen\",\"Konsumen\",\"Pengurai\"]', 1, 'Bangau merupakan konsumen karena memakan organisme lain.', '2026-11-20 00:07:32', '2026-11-20 00:07:32'),
(8, 31, 'Mengapa plastik berbahaya bagi hewan air?', '[\"Dapat tertelan dan mencemari habitat\",\"Membuat sungai semakin bersih\"]', 0, 'Sampah plastik dapat mencemari habitat dan membahayakan hewan.', '2026-11-20 00:07:32', '2026-11-20 00:07:32'),
(9, 32, 'Cara terbaik menjaga sungai adalah ...', '[\"Membuang sampah ke sungai\",\"Mengurangi plastik dan membuang sampah dengan benar\"]', 1, 'Menjaga kebersihan sungai membantu keseimbangan ekosistem.', '2026-11-20 00:07:32', '2026-11-20 00:07:32');

-- --------------------------------------------------------

--
-- Struktur dari tabel `produk_wirausaha`
--

CREATE TABLE `produk_wirausaha` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `sekolah_id` bigint(20) UNSIGNED NOT NULL,
  `nama_produk` varchar(150) NOT NULL,
  `kategori` varchar(50) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `gambar_produk` varchar(255) DEFAULT NULL,
  `nama_bahan` varchar(255) DEFAULT NULL,
  `gambar_bahan` varchar(255) DEFAULT NULL,
  `modal` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `harga_jual` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`harga_jual`)),
  `langkah_produksi` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`langkah_produksi`)),
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `bahan_baku` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`bahan_baku`))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `produk_wirausaha`
--

INSERT INTO `produk_wirausaha` (`id`, `sekolah_id`, `nama_produk`, `kategori`, `deskripsi`, `gambar_produk`, `nama_bahan`, `gambar_bahan`, `modal`, `harga_jual`, `langkah_produksi`, `aktif`, `created_at`, `updated_at`, `bahan_baku`) VALUES
(1, 1, 'Ikan Asin', 'Makanan', 'Ikan asin merupakan produk olahan ikan segar yang diawetkan menggunakan garam dan dikeringkan di bawah sinar matahari agar lebih tahan lama.', '4df7e45b-bd56-4d4d-b0d6-a7bd6798fff9.jpg', NULL, NULL, 10000, '[\"12000\",\"15000\",\"18000\"]', '[{\"judul\":\"Membersihkan Ikan\",\"ikon\":null,\"gambar\":\"f510901a-3ea1-4f72-a4b9-e153b490c9e6.jpg\"},{\"judul\":\"Membelah Ikan\",\"ikon\":null,\"gambar\":\"9f9a2c4e-36b1-491e-9466-43675f0a2f29.jpg\"},{\"judul\":\"Memberi Garam\",\"ikon\":null,\"gambar\":\"057a24e5-f82d-4912-b2eb-82d99dbecbda.jpg\"},{\"judul\":\"Menjemur Ikan\",\"ikon\":null,\"gambar\":\"687f3953-4628-4426-806f-2b87b0412b58.png\"},{\"judul\":\"Mengemas Ikan Asin\",\"ikon\":null,\"gambar\":\"d4c3150f-a66e-4f17-9083-3ef6c4927b20.jpg\"}]', 1, '2026-12-01 08:52:08', '2026-12-01 09:48:34', '[{\"nama\":\"Ikan Segar\",\"gambar\":\"59f834e9-770e-4c86-ac47-fdabad5b1343.jpg\"},{\"nama\":\"Garam\",\"gambar\":\"e9205bbe-6379-4678-b4cf-68de50fc8f74.jpg\"},{\"nama\":\"Air Bersih\",\"gambar\":\"42bf3665-34c8-4ceb-bdf6-3519ec37ac2b.jpg\"}]'),
(2, 1, 'Tas Anyaman Purun', 'Kerajinan', 'Tas anyaman purun merupakan kerajinan berbahan dasar tanaman purun yang tumbuh di lahan basah. Tanaman ini dikeringkan dan dianyam menjadi tas yang memiliki nilai guna dan nilai ekonomi.', '367cf660-903e-47c6-8734-bb3a5cc501b7.png', NULL, NULL, 25000, '[\"35000\",\"39990\",\"45000\"]', '[{\"judul\":\"Mengumpulkan Purun\",\"ikon\":null,\"gambar\":\"3c3f53ee-30e1-45e4-a4bc-5a1b810d61e9.png\"},{\"judul\":\"Mengeringkan Purun\",\"ikon\":null,\"gambar\":\"8ee0080c-ee6c-40e0-ba72-dd981041ae95.png\"},{\"judul\":\"Memilah Bahan\",\"ikon\":null,\"gambar\":\"51ace61f-815f-4f3a-be1e-c45fe1138614.png\"},{\"judul\":\"Menganyam Tas\",\"ikon\":null,\"gambar\":\"48570043-45b1-4b92-850e-8f2566753360.png\"},{\"judul\":\"Memasang Pegangan dan Finishing\",\"ikon\":null,\"gambar\":\"301231e1-2996-448d-ac65-c705e41713b5.png\"}]', 1, '2026-12-01 10:19:37', '2026-12-01 10:31:09', '[{\"nama\":\"Tanaman Purun\",\"gambar\":\"2b8a07c3-9efd-4598-bc7f-3564904e6799.png\"},{\"nama\":\"Benang Jahit\",\"gambar\":\"35a14e03-f843-4a6f-a60e-a55d3fc83acc.png\"},{\"nama\":\"Pegangan Tas\",\"gambar\":\"4498f8ab-31a9-4340-b6d5-290373c713cc.png\"}]');

-- --------------------------------------------------------

--
-- Struktur dari tabel `sekolahs`
--

CREATE TABLE `sekolahs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `nama_sekolah` varchar(255) DEFAULT NULL,
  `kode_sekolah` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `sekolahs`
--

INSERT INTO `sekolahs` (`id`, `created_at`, `updated_at`, `nama_sekolah`, `kode_sekolah`) VALUES
(1, '2026-11-05 23:50:24', '2026-11-05 23:50:24', 'SDN 1 Banjarmasin', 'SCH001'),
(2, '2026-12-03 05:31:50', '2026-12-03 05:31:50', 'SDN 2 Banjarmasin', 'SCH002');

-- --------------------------------------------------------

--
-- Struktur dari tabel `sessions`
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
-- Dumping data untuk tabel `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('BkfCq97zzzp3NxUHddarVvaucDH7sv4R6QKv2Dy9', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiRVc4TVVZcnFITTAweTdKVTg3S0ZYcDhCMm5PUlNRY2xDVzkySEEzNyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9kYXNoYm9hcmQiO3M6NToicm91dGUiO3M6OToiZGFzaGJvYXJkIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTtzOjE3OiJwYXNzd29yZF9oYXNoX3dlYiI7czo2NDoiNjZjNDBiMWNiNmVlZmUxZWEyN2Q3MGRhOWE0YTM1NGFhNTQ4M2FiNTQyM2E5MDljMDlhYjNhOGNkMmE5ZjY5OSI7fQ==', 1796341740),
('djJQ3i2RgJnyY3mLOktUfiZ1OZnCvlrHqZsW3b7B', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'YToxMTp7czo2OiJfdG9rZW4iO3M6NDA6InRrellmbjNlNzJhVDdROUIwUnphQk1VM1ltN2lDYmJwaUNzeTYwQ0QiO3M6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjQ4OiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvYWt0aXZpdGFzL21pc2ktc2F0d2EtYmFudWEiO3M6NToicm91dGUiO3M6MTY6ImFrdGl2aXRhcy5iYW5nYXUiO31zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO3M6MTc6InBhc3N3b3JkX2hhc2hfd2ViIjtzOjY0OiI2NmM0MGIxY2I2ZWVmZTFlYTI3ZDcwZGE5YTRhMzU0YWE1NDgzYWI1NDIzYTkwOWMwOWFiM2E4Y2QyYTlmNjk5IjtzOjE5OiJmb29kX2Ryb3BfcGxheWVyX2lkIjtpOjE7czoxNzoiZXZhbHVhc2lfc2lzd2FfaWQiO2k6MTA7czoxMzoiZXZhbHVhc2lfbmFtYSI7czoyOiJhYiI7czoxNDoiZXZhbHVhc2lfa2VsYXMiO3M6MjoiVkEiO3M6MTc6ImV2YWx1YXNpX3Rva2VuX2lkIjtpOjExO3M6MjQ6ImV2YWx1YXNpX2RhZnRhcl9zb2FsX2lkcyI7YTo1OntpOjA7aTo2O2k6MTtpOjc7aToyO2k6ODtpOjM7aTo5O2k6NDtpOjEwO319', 1796331459),
('Zggatc5L8UNnfBLlLF1pLD6eTuNYnLpUOXqlp535', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'YToxMDp7czo2OiJfdG9rZW4iO3M6NDA6IkdUeEZWSUZHQ2lHUWtPcDZiNTM4dkRvb3E5cFZEOVRlRHVNbjRseloiO3M6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjQ4OiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvYWt0aXZpdGFzL21pc2ktc2F0d2EtYmFudWEiO3M6NToicm91dGUiO3M6MTY6ImFrdGl2aXRhcy5iYW5nYXUiO31zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO3M6MTc6InBhc3N3b3JkX2hhc2hfd2ViIjtzOjY0OiI2NmM0MGIxY2I2ZWVmZTFlYTI3ZDcwZGE5YTRhMzU0YWE1NDgzYWI1NDIzYTkwOWMwOWFiM2E4Y2QyYTlmNjk5IjtzOjE3OiJldmFsdWFzaV9zaXN3YV9pZCI7aToxMDtzOjEzOiJldmFsdWFzaV9uYW1hIjtzOjI6ImFiIjtzOjE0OiJldmFsdWFzaV9rZWxhcyI7czoyOiJWQSI7czoxNzoiZXZhbHVhc2lfdG9rZW5faWQiO2k6MTE7czoyNDoiZXZhbHVhc2lfZGFmdGFyX3NvYWxfaWRzIjthOjU6e2k6MDtpOjY7aToxO2k6NztpOjI7aTo4O2k6MztpOjk7aTo0O2k6MTA7fX0=', 1796331510),
('ZndlmVnU5hQ8JilynuZqIZrmhvlnBy50AQC09VD4', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoielFvV1FXaER6c1Y1eDUwODZDSHZHWXNMNkxrWExVbW1ZcVZyTnhTcSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9tYXRlcmktc2lzd2EvMTAiO3M6NToicm91dGUiO3M6MTc6Im1hdGVyaS5zaXN3YS5zaG93Ijt9czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTtzOjE3OiJwYXNzd29yZF9oYXNoX3dlYiI7czo2NDoiNjZjNDBiMWNiNmVlZmUxZWEyN2Q3MGRhOWE0YTM1NGFhNTQ4M2FiNTQyM2E5MDljMDlhYjNhOGNkMmE5ZjY5OSI7fQ==', 1796333533);

-- --------------------------------------------------------

--
-- Struktur dari tabel `siswa`
--

CREATE TABLE `siswa` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `sekolah_id` bigint(20) UNSIGNED DEFAULT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `kelas` varchar(30) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `siswa`
--

INSERT INTO `siswa` (`id`, `sekolah_id`, `nama_lengkap`, `kelas`, `created_at`, `updated_at`) VALUES
(2, NULL, 'tya', 'VA', '2026-10-14 22:57:01', '2026-10-14 22:57:01'),
(3, NULL, 'shintya', 'VB', '2026-10-14 23:37:35', '2026-10-14 23:37:35'),
(4, NULL, 'tya', 'VB', '2026-10-17 13:47:08', '2026-10-17 13:47:08'),
(5, NULL, 'shintyaa', 'VA', '2026-10-30 00:52:37', '2026-10-30 00:52:37'),
(6, NULL, 'Shintya Dwi Putri Mahendra', 'VA', '2026-11-05 09:01:24', '2026-11-05 09:01:24'),
(7, NULL, 'ty', 'VA', '2026-11-05 09:47:24', '2026-11-05 09:47:24'),
(8, NULL, 'shintya', 'VA', '2026-11-06 00:18:52', '2026-11-06 00:18:52'),
(9, 1, 'shintya', 'va', '2026-12-03 11:19:47', '2026-12-03 11:19:47'),
(10, NULL, 'ab', 'VA', '2026-12-03 11:33:25', '2026-12-03 11:33:25');

-- --------------------------------------------------------

--
-- Struktur dari tabel `soal_kuis`
--

CREATE TABLE `soal_kuis` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `materi_id` bigint(20) UNSIGNED DEFAULT NULL,
  `pertanyaan` text NOT NULL,
  `pilihan_a` varchar(255) NOT NULL,
  `pilihan_b` varchar(255) NOT NULL,
  `pilihan_c` varchar(255) NOT NULL,
  `pilihan_d` varchar(255) NOT NULL,
  `jawaban_benar` varchar(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `pembahasan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `soal_kuis`
--

INSERT INTO `soal_kuis` (`id`, `materi_id`, `pertanyaan`, `pilihan_a`, `pilihan_b`, `pilihan_c`, `pilihan_d`, `jawaban_benar`, `created_at`, `updated_at`, `pembahasan`) VALUES
(6, NULL, 'Manakah yang termasuk komponen biotik di lingkungan lahan basah?', 'Air sungai', 'Ikan gabus', 'Cahaya matahari', 'Tanah', 'B', '2026-11-05 09:36:28', '2026-11-05 09:59:03', 'Ikan gabus termasuk komponen biotik karena merupakan makhluk hidup yang dapat bergerak, tumbuh, dan berkembang biak. Air, cahaya matahari, dan tanah termasuk komponen abiotik.'),
(7, NULL, 'Manakah yang termasuk komponen abiotik dalam ekosistem?', 'Katak', 'Bangau', 'Air', 'Teratai', 'C', '2026-11-05 09:36:28', '2026-11-05 09:36:28', 'Air merupakan komponen abiotik karena termasuk benda tak hidup. Katak, bangau, dan teratai termasuk komponen biotik karena merupakan makhluk hidup.'),
(8, NULL, 'Manakah yang termasuk contoh hubungan predasi di lahan basah?', 'Lebah dan bunga', 'Katak dan serangga', 'Bangau dan pohon', 'Pohon dan tanah', 'B', '2026-11-05 09:36:28', '2026-11-05 09:36:28', 'Katak memangsa serangga, sehingga termasuk hubungan predasi antara makhluk hidup. Predasi adalah hubungan ketika satu hewan menangkap dan memakan hewan lainnya.'),
(9, NULL, 'Mengapa tumbuhan teratai membutuhkan cahaya matahari?', 'Untuk berpindah tempat', 'Untuk melakukan fotosintesis', 'Untuk mencari mangsa', 'Untuk menghindari ikan', 'B', '2026-11-05 09:36:28', '2026-11-05 09:36:28', 'Teratai membutuhkan cahaya matahari untuk melakukan fotosintesis, yaitu proses tumbuhan membuat makanannya sendiri. Cahaya matahari merupakan komponen abiotik yang membantu kehidupan tumbuhan.'),
(10, NULL, 'Apa peran air bagi ikan yang hidup di sungai?', 'Sebagai tempat hidup', 'Sebagai pemangsa', 'Sebagai produsen', 'Sebagai pengurai', 'A', '2026-11-05 09:36:28', '2026-11-05 09:36:28', 'Air merupakan tempat hidup atau habitat ikan. Ikan membutuhkan air untuk bernapas melalui insang, bergerak, dan menjalankan aktivitas kehidupannya.');

-- --------------------------------------------------------

--
-- Struktur dari tabel `subbab_materis`
--

CREATE TABLE `subbab_materis` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `materi_id` bigint(20) UNSIGNED NOT NULL,
  `judul` varchar(255) NOT NULL,
  `isi` longtext NOT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `urutan` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `pengantar` text DEFAULT NULL,
  `contoh` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `subbab_materis`
--

INSERT INTO `subbab_materis` (`id`, `materi_id`, `judul`, `isi`, `gambar`, `urutan`, `created_at`, `updated_at`, `pengantar`, `contoh`) VALUES
(55, 7, 'Pengertian Ekosistem', 'Ekosistem adalah hubungan antara makhluk hidup dan lingkungan tidak hidup yang berada di suatu tempat. Semua bagian dalam ekosistem saling berinteraksi dan saling memengaruhi.', 'subbab/08BotSI2LRe8RXzDB73OvXjzSmlNkseBCYDuCZPL.jpg', 1, '2026-11-18 18:34:41', '2026-12-03 07:35:47', 'Sebelum mengenal komponen biotik dan abiotik, mari kita pahami terlebih dahulu apa itu ekosistem melalui lingkungan yang dekat dengan kehidupan kita di Banjarmasin.', 'Contoh di Banjarmasin: Banjarmasin dikenal dengan lingkungan sungai dan lahan basah. Di sekitar sungai atau rawa, kita dapat menemukan ikan, burung, tumbuhan air, air sungai, tanah berlumpur, dan cahaya matahari. Semua bagian tersebut membentuk suatu ekosistem.'),
(56, 7, 'Komponen Biotik', 'Komponen biotik merupakan bagian ekosistem yang berupa makhluk hidup. Makhluk hidup dapat tumbuh, membutuhkan makanan, dan berkembang biak. Contohnya adalah ikan, tumbuhan air, katak, burung, serangga, dan manusia.', 'subbab/loK9buXlByWrWSvB4QiCRCmygsFsbX2Sa4ezSdUv.png', 2, '2026-11-18 18:34:41', '2026-12-03 07:15:31', 'Komponen biotik adalah semua makhluk hidup yang terdapat di dalam ekosistem, termasuk makhluk hidup yang dapat kita temukan di lingkungan lahan basah Banjarmasin.', 'Ikan: Ikan hidup di perairan seperti sungai dan rawa. Ikan membutuhkan air dan oksigen untuk bertahan hidup.\r\n\r\nKatak: Katak dapat ditemukan di lingkungan yang lembap atau dekat perairan. Katak memakan serangga dan membutuhkan air untuk berkembang biak.\r\n\r\nTeratai: Teratai merupakan tumbuhan air yang dapat hidup di perairan tenang. Tumbuhan ini membutuhkan air dan cahaya matahari.\r\n\r\nBurung Bangau: Bangau merupakan salah satu contoh burung yang dapat hidup di kawasan lahan basah. Bangau mencari makanan seperti ikan dan hewan kecil di sekitar perairan.\r\n\r\nPerhatikan! Ikan, katak, teratai, dan bangau termasuk komponen biotik karena semuanya merupakan makhluk hidup. Masing-masing memiliki peran dalam ekosistem lahan basah.'),
(57, 7, 'Komponen Abiotik', 'Komponen abiotik adalah unsur tidak hidup yang terdapat dalam suatu ekosistem. Walaupun tidak hidup, komponen ini sangat penting karena memengaruhi kehidupan makhluk hidup. Contohnya adalah air, tanah, cahaya matahari, udara, suhu, batu, dan mineral.', 'subbab/wFeLH65EC2hor8ZPKYVwfZebKb8ijJjyqTGcoBnd.jpg', 3, '2026-11-18 18:34:41', '2026-12-03 07:19:56', 'Selain makhluk hidup, ekosistem lahan basah Banjarmasin juga memiliki unsur tidak hidup yang mendukung kehidupan ikan, tumbuhan, burung, dan makhluk hidup lainnya.', 'Air Sungai dan Rawa: Air menjadi tempat hidup ikan dan berbagai organisme perairan. Air juga dibutuhkan tumbuhan dan hewan untuk bertahan hidup.\r\n\r\nTanah dan Lumpur: Tanah atau lumpur di sekitar lahan basah menjadi tempat tumbuh beberapa jenis tumbuhan serta tempat hidup organisme tertentu.\r\n\r\nCahaya Matahari: Cahaya matahari membantu tumbuhan air melakukan fotosintesis, yaitu proses membuat makanan dengan bantuan cahaya.\r\n\r\nUdara: Udara mengandung oksigen yang dibutuhkan manusia dan hewan untuk bernapas. Tumbuhan juga membutuhkan gas dari udara.\r\n\r\nSuhu: Suhu lingkungan memengaruhi aktivitas dan pertumbuhan makhluk hidup, termasuk organisme yang hidup di sungai dan rawa.\r\n\r\nBatu dan Mineral: Batu dan mineral merupakan unsur tidak hidup. Mineral tertentu menjadi unsur hara yang dibutuhkan tumbuhan.\r\n\r\nContoh sederhana: Ikan membutuhkan air sebagai tempat hidup, sedangkan teratai membutuhkan air, cahaya matahari, dan unsur hara untuk tumbuh.'),
(58, 7, 'Hubungan Keduanya', 'Komponen biotik membutuhkan komponen abiotik untuk hidup. Contohnya, ikan membutuhkan air sebagai tempat hidup, sedangkan teratai membutuhkan air dan cahaya matahari untuk tumbuh. Kondisi air, tanah, dan suhu juga memengaruhi makhluk hidup yang dapat tinggal di suatu tempat.', 'subbab/4BxRvQb27idr74FIzrWCYn835cLtD7NPzAWFgvT9.jpg', 4, '2026-11-18 18:34:41', '2026-12-03 07:35:47', 'Di lingkungan sungai dan rawa Banjarmasin, komponen biotik dan abiotik saling membutuhkan. Makhluk hidup memanfaatkan air, tanah, udara, dan cahaya matahari untuk mendukung kehidupannya.', 'Komponen Biotik: Ikan, teratai, katak, dan bangau.\r\n\r\nKomponen Abiotik: Air, tanah, udara, dan cahaya matahari.\r\n\r\nContoh hubungan di lahan basah: Di sebuah rawa, teratai menggunakan cahaya matahari untuk membuat makanan. Ikan hidup di dalam air, sedangkan bangau dapat mencari ikan sebagai makanannya. Jika kondisi air berubah, kehidupan ikan dan makhluk hidup lainnya juga dapat terpengaruh.\r\n\r\nSetelah menonton video: Apa yang terjadi pada ikan jika air sungai menjadi sangat kotor? Mengapa tumbuhan air membutuhkan cahaya matahari?\r\n\r\nVideo pembelajaran: https://www.youtube.com/watch?v=msXml9wII8A'),
(59, 7, 'Contoh Ekosistem', 'Ekosistem dapat ditemukan di berbagai tempat seperti sungai, rawa, kolam, dan kebun. Setiap ekosistem memiliki komponen biotik dan abiotik yang saling berhubungan.', 'subbab/ANuiB2KNsKLAaCe8bROnhdQTXIZxrDR3YJlV2ym8.jpg', 5, '2026-11-18 18:34:41', '2026-12-03 07:35:47', 'Ekosistem dapat ditemukan di berbagai tempat. Di Banjarmasin, lingkungan sungai dan rawa menjadi contoh ekosistem yang dekat dengan kehidupan masyarakat.', 'Sungai: Sungai menjadi tempat hidup ikan dan berbagai organisme air. Di dalamnya terdapat komponen biotik seperti ikan serta komponen abiotik seperti air dan cahaya matahari.\r\n\r\nRawa: Rawa merupakan ekosistem lahan basah yang memiliki tanah jenuh air atau tergenang. Lingkungan ini dapat menjadi tempat hidup tumbuhan air, serangga, ikan, dan burung.\r\n\r\nKolam: Kolam memiliki air, ikan, tumbuhan air, dan berbagai organisme lainnya yang saling berhubungan.\r\n\r\nKebun: Kebun memiliki tumbuhan, serangga, tanah, udara, dan cahaya matahari. Semua komponen tersebut membentuk suatu ekosistem.\r\n\r\nAyo bandingkan! Sungai dan rawa memiliki banyak air, sedangkan kebun umumnya memiliki permukaan tanah yang lebih kering. Perbedaan kondisi lingkungan menyebabkan jenis makhluk hidup yang ditemukan juga dapat berbeda.'),
(60, 7, 'Ekosistem Lahan Basah', 'Lahan basah adalah lingkungan yang tanahnya tergenang air atau memiliki kandungan air yang tinggi, baik sepanjang waktu maupun pada periode tertentu. Contohnya adalah rawa. Di lingkungan lahan basah, air menjadi salah satu unsur penting yang memengaruhi kehidupan makhluk hidup.', 'subbab/J6nynZHDkygPqn2PYUfuAggnVyOtfpf5ERaaTCUz.jpg', 6, '2026-11-18 18:34:41', '2026-12-03 07:35:47', 'Banjarmasin memiliki lingkungan yang erat kaitannya dengan sungai dan lahan basah. Lingkungan ini dapat digunakan untuk memahami hubungan antara komponen biotik dan abiotik secara langsung.', 'Makhluk Hidup: Ikan, katak, tumbuhan air, serangga, dan burung merupakan contoh komponen biotik yang dapat ditemukan pada berbagai lingkungan lahan basah.\r\n\r\nLingkungan Tidak Hidup: Air, tanah berlumpur, udara, suhu, dan cahaya matahari merupakan komponen abiotik yang memengaruhi kehidupan di lahan basah.\r\n\r\nContoh di lingkungan Banjarmasin: Ketika mengamati sungai atau rawa, kita dapat melihat air yang menjadi tempat hidup ikan, tumbuhan yang memanfaatkan cahaya matahari, serta burung yang mencari makanan di sekitar perairan.\r\n\r\nMengapa lahan basah penting? Lahan basah menyediakan habitat bagi berbagai makhluk hidup, membantu menyimpan air, dan mendukung keseimbangan lingkungan. Menjaga kebersihan sungai dan rawa merupakan salah satu cara menjaga ekosistem.'),
(61, 10, 'Pengertian Hubungan dalam Ekosistem', 'Hubungan dalam ekosistem merupakan interaksi antara komponen biotik dan abiotik yang saling memengaruhi. Komponen biotik meliputi makhluk hidup, seperti manusia, hewan, dan tumbuhan. Sementara itu, komponen abiotik meliputi air, tanah, udara, dan cahaya matahari.\r\n\r\nSemua komponen tersebut saling berhubungan untuk mendukung kehidupan dalam suatu ekosistem.', 'subbab/YyH6WooXW8MwbTngsq8nSm51Yj8WmnBTJrBrV5z8.jpg', 1, '2026-11-26 07:19:21', '2026-12-03 08:19:14', 'Setiap makhluk hidup tidak dapat hidup sendiri. Makhluk hidup membutuhkan lingkungan dan organisme lain untuk memenuhi kebutuhan hidupnya.', 'Di lingkungan rawa Banjarmasin, ikan membutuhkan air untuk hidup, tumbuhan air membutuhkan cahaya matahari untuk tumbuh, dan burung bangau memanfaatkan ikan sebagai sumber makanan. Hal ini menunjukkan bahwa setiap komponen ekosistem saling berhubungan.'),
(62, 10, 'Interaksi Antar Komponen Biotik dan Abiotik', 'Komponen biotik dan abiotik memiliki hubungan yang saling membutuhkan.\r\n\r\nContohnya, ikan membutuhkan air dan oksigen untuk bernapas. Tumbuhan air membutuhkan air, cahaya matahari, dan unsur hara untuk tumbuh. Burung membutuhkan udara untuk bernapas dan lingkungan yang sesuai untuk mencari makanan.\r\n\r\nJika salah satu komponen abiotik mengalami perubahan, kehidupan makhluk hidup di dalam ekosistem juga dapat terpengaruh.', 'subbab/mmSxgeMNqhe1d14n8PIBh6AxqmPCU3AueVF02cwE.jpg', 2, '2026-11-26 07:19:21', '2026-12-03 08:19:14', 'Makhluk hidup membutuhkan unsur-unsur tidak hidup untuk bertahan hidup. Hubungan ini dapat kita amati dalam kehidupan sehari-hari di lingkungan sungai dan rawa.', 'Ketika air rawa mengering, ikan akan kesulitan bertahan hidup. Tumbuhan air juga dapat mengalami kekeringan karena kehilangan sumber air.'),
(63, 10, 'Hubungan Antar Makhluk Hidup', 'Hubungan antar makhluk hidup dalam ekosistem dapat berupa:\r\n\r\na. Simbiosis Mutualisme\r\nHubungan antara dua makhluk hidup yang saling menguntungkan. Contohnya kupu-kupu memperoleh nektar dari bunga, sedangkan bunga terbantu proses penyerbukannya.\r\n\r\nb. Simbiosis Komensalisme\r\nHubungan antara dua makhluk hidup ketika satu pihak mendapatkan keuntungan, sedangkan pihak lainnya tidak dirugikan maupun diuntungkan. Contohnya anggrek yang menempel pada pohon.\r\n\r\nc. Simbiosis Parasitisme\r\nHubungan antara dua makhluk hidup ketika satu pihak mendapatkan keuntungan, sedangkan pihak lainnya dirugikan. Contohnya kutu yang hidup pada tubuh hewan.\r\n\r\nd. Predasi\r\nHubungan antara pemangsa dan mangsa. Contohnya burung bangau yang memakan ikan kecil.\r\n\r\ne. Kompetisi\r\nPersaingan antar makhluk hidup untuk mendapatkan makanan, tempat hidup, atau sumber daya lainnya.', 'subbab/KmtzCaQUP8fdafzv16Dv6ydjGqJVQVSQOZEUZH2w.jpg', 3, '2026-11-26 07:19:21', '2026-12-03 08:19:14', 'Dalam suatu ekosistem, makhluk hidup saling berinteraksi untuk memenuhi kebutuhan hidupnya. Hubungan tersebut dapat terjadi antara hewan dengan hewan maupun hewan dengan tumbuhan.', 'Di lingkungan rawa Banjarmasin, burung bangau memakan ikan kecil. Sementara itu, beberapa jenis ikan dapat bersaing mendapatkan makanan dan tempat berlindung.'),
(64, 10, 'Rantai Makanan dalam Ekosistem', 'Rantai makanan adalah peristiwa makan dan dimakan antara makhluk hidup dengan urutan tertentu. Dalam rantai makanan, energi berpindah dari organisme yang dimakan menuju organisme yang memakannya.\r\n\r\nRantai makanan memiliki beberapa peran, yaitu:\r\n\r\na. Produsen\r\nMakhluk hidup yang dapat membuat makanannya sendiri, seperti tumbuhan hijau dan alga.\r\n\r\nb. Konsumen\r\nMakhluk hidup yang memperoleh makanan dari organisme lain. Konsumen dapat berupa hewan pemakan tumbuhan maupun hewan pemakan hewan lain.\r\n\r\nc. Pengurai\r\nOrganisme seperti jamur dan bakteri yang menguraikan sisa makhluk hidup menjadi unsur hara yang dapat dimanfaatkan kembali oleh lingkungan.\r\n\r\nContoh rantai makanan di lingkungan perairan:\r\n\r\nAlga → Ikan kecil → Ikan besar → Burung bangau.\r\n\r\nTanda panah menunjukkan arah perpindahan energi, yaitu dari organisme yang dimakan menuju organisme yang memakannya.', 'subbab/mMpY1o8pwex6fwPcqvLqUcsFdGxpNmOSkSpUxogu.jpg', 4, '2026-11-26 07:19:21', '2026-12-03 08:19:14', 'Setiap makhluk hidup membutuhkan makanan untuk memperoleh energi. Dalam ekosistem, hubungan makan dan dimakan membentuk suatu rantai makanan yang menunjukkan perpindahan energi dari satu makhluk hidup ke makhluk hidup lainnya.', 'Di perairan rawa Banjarmasin, alga dimakan oleh ikan kecil. Ikan kecil kemudian dimakan ikan besar, dan ikan besar dapat dimakan burung bangau. Hubungan tersebut membentuk rantai makanan.'),
(65, 10, 'Jaring-Jaring Makanan dalam Ekosistem', 'Jaring-jaring makanan adalah kumpulan beberapa rantai makanan yang saling berhubungan dalam suatu ekosistem.\r\n\r\nDalam jaring-jaring makanan, satu organisme dapat memakan beberapa jenis organisme lain. Selain itu, satu organisme juga dapat menjadi sumber makanan bagi beberapa pemangsa.\r\n\r\nContohnya dalam ekosistem perairan:\r\n\r\n- Alga dimakan oleh ikan kecil.\r\n- Tumbuhan air dapat dimakan oleh ikan herbivor.\r\n- Ikan kecil dapat dimakan oleh ikan besar atau burung bangau.\r\n- Serangga air dapat dimakan oleh ikan dan katak.\r\n- Katak dapat dimakan oleh ular atau burung tertentu.\r\n\r\nHubungan tersebut membentuk jaring-jaring makanan yang saling berkaitan.\r\n\r\nJaring-jaring makanan menunjukkan bahwa makhluk hidup dalam ekosistem saling bergantung untuk memperoleh energi.', 'subbab/T2Qtf8BYjRYlrXhgjdpBwxQrZYPZ05C2spLn1GKX.jpg', 5, '2026-11-26 07:19:21', '2026-12-03 08:19:14', 'Dalam suatu ekosistem, satu makhluk hidup dapat memiliki lebih dari satu sumber makanan. Oleh karena itu, beberapa rantai makanan dapat saling berhubungan dan membentuk jaring-jaring makanan.', 'Di rawa Banjarmasin, ikan kecil dapat memakan alga dan serangga air. Ikan kecil kemudian dapat dimakan ikan besar maupun burung bangau. Hubungan makan dan dimakan tersebut membentuk jaring-jaring makanan.'),
(66, 10, 'Keseimbangan Ekosistem dan Upaya Menjaganya', 'Keseimbangan ekosistem adalah keadaan ketika komponen biotik dan abiotik saling berinteraksi sehingga kehidupan dalam lingkungan dapat berlangsung dengan baik.\r\n\r\nKeseimbangan ekosistem dapat terganggu oleh beberapa faktor, seperti:\r\n\r\na. Pencemaran Air\r\nSampah dan limbah yang dibuang ke sungai dapat mengurangi kualitas air dan mengganggu kehidupan ikan serta organisme air lainnya.\r\n\r\nb. Penebangan Pohon\r\nPenebangan pohon secara berlebihan dapat mengurangi tempat hidup berbagai hewan dan tumbuhan.\r\n\r\nc. Penangkapan Ikan Berlebihan\r\nPenangkapan ikan secara berlebihan dapat mengurangi jumlah ikan dan mengganggu rantai makanan.\r\n\r\nUpaya Menjaga Keseimbangan Ekosistem\r\n\r\n1. Tidak membuang sampah ke sungai dan rawa.\r\n2. Menjaga tumbuhan dan habitat hewan.\r\n3. Tidak menangkap ikan secara berlebihan.\r\n4. Menjaga kebersihan lingkungan.\r\n5. Menggunakan sumber daya alam secara bijaksana.\r\n\r\nDengan menjaga lingkungan, kita turut melindungi kehidupan berbagai makhluk hidup dan mempertahankan keseimbangan ekosistem.', 'subbab/i9eN545XqgC8J490Cpq1uSOBSdmXOZoyvLARSBJZ.jpg', 6, '2026-11-26 07:19:21', '2026-12-03 08:19:14', 'Setiap komponen dalam ekosistem memiliki peran penting untuk menjaga keseimbangan lingkungan. Jika salah satu komponen mengalami perubahan, kehidupan makhluk hidup lainnya juga dapat terpengaruh.', 'Masyarakat Banjarmasin dapat menjaga keseimbangan ekosistem sungai dan rawa dengan tidak membuang sampah sembarangan, menjaga kebersihan perairan, serta tidak menangkap ikan secara berlebihan. Dengan demikian, ikan, tumbuhan air, dan burung dapat tetap hidup di lingkungan tersebut.');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `nip_nuptk` varchar(255) DEFAULT NULL,
  `sekolah` varchar(255) DEFAULT NULL,
  `mata_pelajaran` varchar(255) DEFAULT NULL,
  `kelas` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `nip_nuptk`, `sekolah`, `mata_pelajaran`, `kelas`) VALUES
(1, 'Guru BAKAWAN', 'guru@bakawan.test', NULL, '$2y$12$kvBW3qoZpV2wOPjaSHD7CelsrKenO6URCRBcnjg7aA1JxYgf/OznO', NULL, '2026-10-29 02:45:54', '2026-10-29 02:45:54', NULL, NULL, NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `aktivitas_pembelajaran`
--
ALTER TABLE `aktivitas_pembelajaran`
  ADD PRIMARY KEY (`id`),
  ADD KEY `aktivitas_pembelajaran_sekolah_id_foreign` (`sekolah_id`);

--
-- Indeks untuk tabel `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indeks untuk tabel `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indeks untuk tabel `coin_packages`
--
ALTER TABLE `coin_packages`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `coin_transactions`
--
ALTER TABLE `coin_transactions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `coin_transactions_order_id_unique` (`order_id`),
  ADD UNIQUE KEY `coin_transactions_transaction_id_unique` (`transaction_id`),
  ADD KEY `coin_transactions_package_id_foreign` (`package_id`),
  ADD KEY `coin_transactions_player_id_status_index` (`player_id`,`status`);

--
-- Indeks untuk tabel `evaluasi_tokens`
--
ALTER TABLE `evaluasi_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `evaluasi_tokens_kode_unique` (`kode`),
  ADD KEY `evaluasi_tokens_sekolah_id_foreign` (`sekolah_id`),
  ADD KEY `evaluasi_tokens_user_id_foreign` (`user_id`);

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indeks untuk tabel `food_drop_characters`
--
ALTER TABLE `food_drop_characters`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `food_drop_characters_code_unique` (`code`);

--
-- Indeks untuk tabel `food_drop_players`
--
ALTER TABLE `food_drop_players`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `food_drop_players_siswa_id_sekolah_id_unique` (`siswa_id`,`sekolah_id`),
  ADD UNIQUE KEY `food_drop_players_player_code_unique` (`player_code`),
  ADD KEY `food_drop_players_sekolah_id_foreign` (`sekolah_id`);

--
-- Indeks untuk tabel `food_drop_player_characters`
--
ALTER TABLE `food_drop_player_characters`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `food_drop_player_characters_player_id_character_id_unique` (`player_id`,`character_id`),
  ADD KEY `food_drop_player_characters_character_id_foreign` (`character_id`);

--
-- Indeks untuk tabel `food_drop_results`
--
ALTER TABLE `food_drop_results`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `food_drop_results_attempt_id_unique` (`attempt_id`),
  ADD KEY `food_drop_results_player_id_foreign` (`player_id`);

--
-- Indeks untuk tabel `games`
--
ALTER TABLE `games`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `guru_profiles`
--
ALTER TABLE `guru_profiles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `guru_profiles_user_id_unique` (`user_id`),
  ADD KEY `guru_profiles_sekolah_id_foreign` (`sekolah_id`);

--
-- Indeks untuk tabel `hasil_kuis`
--
ALTER TABLE `hasil_kuis`
  ADD PRIMARY KEY (`id`),
  ADD KEY `hasil_kuis_siswa_id_foreign` (`siswa_id`),
  ADD KEY `hasil_kuis_evaluasi_token_id_foreign` (`evaluasi_token_id`);

--
-- Indeks untuk tabel `hubungan_ekosistem`
--
ALTER TABLE `hubungan_ekosistem`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `item_petualangan`
--
ALTER TABLE `item_petualangan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `item_petualangan_misi_petualangan_id_kode_unique` (`misi_petualangan_id`,`kode`),
  ADD KEY `item_petualangan_misi_petualangan_id_jenis_aktif_index` (`misi_petualangan_id`,`jenis`,`aktif`);

--
-- Indeks untuk tabel `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indeks untuk tabel `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `materis`
--
ALTER TABLE `materis`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `misi_petualangan`
--
ALTER TABLE `misi_petualangan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `misi_petualangan_aktif_urutan_index` (`aktif`,`urutan`);

--
-- Indeks untuk tabel `objek_aktivitas`
--
ALTER TABLE `objek_aktivitas`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indeks untuk tabel `pertanyaan_petualangan`
--
ALTER TABLE `pertanyaan_petualangan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pertanyaan_petualangan_item_petualangan_id_unique` (`item_petualangan_id`);

--
-- Indeks untuk tabel `produk_wirausaha`
--
ALTER TABLE `produk_wirausaha`
  ADD PRIMARY KEY (`id`),
  ADD KEY `produk_wirausaha_sekolah_id_aktif_index` (`sekolah_id`,`aktif`);

--
-- Indeks untuk tabel `sekolahs`
--
ALTER TABLE `sekolahs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sekolahs_kode_sekolah_unique` (`kode_sekolah`);

--
-- Indeks untuk tabel `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indeks untuk tabel `siswa`
--
ALTER TABLE `siswa`
  ADD PRIMARY KEY (`id`),
  ADD KEY `siswa_sekolah_id_foreign` (`sekolah_id`);

--
-- Indeks untuk tabel `soal_kuis`
--
ALTER TABLE `soal_kuis`
  ADD PRIMARY KEY (`id`),
  ADD KEY `soal_kuis_materi_id_foreign` (`materi_id`);

--
-- Indeks untuk tabel `subbab_materis`
--
ALTER TABLE `subbab_materis`
  ADD PRIMARY KEY (`id`),
  ADD KEY `subbab_materis_materi_id_foreign` (`materi_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `aktivitas_pembelajaran`
--
ALTER TABLE `aktivitas_pembelajaran`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `coin_packages`
--
ALTER TABLE `coin_packages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `coin_transactions`
--
ALTER TABLE `coin_transactions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `evaluasi_tokens`
--
ALTER TABLE `evaluasi_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `food_drop_characters`
--
ALTER TABLE `food_drop_characters`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `food_drop_players`
--
ALTER TABLE `food_drop_players`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `food_drop_player_characters`
--
ALTER TABLE `food_drop_player_characters`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `food_drop_results`
--
ALTER TABLE `food_drop_results`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `games`
--
ALTER TABLE `games`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `guru_profiles`
--
ALTER TABLE `guru_profiles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `hasil_kuis`
--
ALTER TABLE `hasil_kuis`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `hubungan_ekosistem`
--
ALTER TABLE `hubungan_ekosistem`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `item_petualangan`
--
ALTER TABLE `item_petualangan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT untuk tabel `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `materis`
--
ALTER TABLE `materis`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT untuk tabel `misi_petualangan`
--
ALTER TABLE `misi_petualangan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `objek_aktivitas`
--
ALTER TABLE `objek_aktivitas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `pertanyaan_petualangan`
--
ALTER TABLE `pertanyaan_petualangan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `produk_wirausaha`
--
ALTER TABLE `produk_wirausaha`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `sekolahs`
--
ALTER TABLE `sekolahs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `siswa`
--
ALTER TABLE `siswa`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `soal_kuis`
--
ALTER TABLE `soal_kuis`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `subbab_materis`
--
ALTER TABLE `subbab_materis`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=68;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `aktivitas_pembelajaran`
--
ALTER TABLE `aktivitas_pembelajaran`
  ADD CONSTRAINT `aktivitas_pembelajaran_sekolah_id_foreign` FOREIGN KEY (`sekolah_id`) REFERENCES `sekolahs` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `coin_transactions`
--
ALTER TABLE `coin_transactions`
  ADD CONSTRAINT `coin_transactions_package_id_foreign` FOREIGN KEY (`package_id`) REFERENCES `coin_packages` (`id`),
  ADD CONSTRAINT `coin_transactions_player_id_foreign` FOREIGN KEY (`player_id`) REFERENCES `food_drop_players` (`id`);

--
-- Ketidakleluasaan untuk tabel `evaluasi_tokens`
--
ALTER TABLE `evaluasi_tokens`
  ADD CONSTRAINT `evaluasi_tokens_sekolah_id_foreign` FOREIGN KEY (`sekolah_id`) REFERENCES `sekolahs` (`id`),
  ADD CONSTRAINT `evaluasi_tokens_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Ketidakleluasaan untuk tabel `food_drop_players`
--
ALTER TABLE `food_drop_players`
  ADD CONSTRAINT `food_drop_players_sekolah_id_foreign` FOREIGN KEY (`sekolah_id`) REFERENCES `sekolahs` (`id`),
  ADD CONSTRAINT `food_drop_players_siswa_id_foreign` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`id`);

--
-- Ketidakleluasaan untuk tabel `food_drop_player_characters`
--
ALTER TABLE `food_drop_player_characters`
  ADD CONSTRAINT `food_drop_player_characters_character_id_foreign` FOREIGN KEY (`character_id`) REFERENCES `food_drop_characters` (`id`),
  ADD CONSTRAINT `food_drop_player_characters_player_id_foreign` FOREIGN KEY (`player_id`) REFERENCES `food_drop_players` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `food_drop_results`
--
ALTER TABLE `food_drop_results`
  ADD CONSTRAINT `food_drop_results_player_id_foreign` FOREIGN KEY (`player_id`) REFERENCES `food_drop_players` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `guru_profiles`
--
ALTER TABLE `guru_profiles`
  ADD CONSTRAINT `guru_profiles_sekolah_id_foreign` FOREIGN KEY (`sekolah_id`) REFERENCES `sekolahs` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `guru_profiles_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `hasil_kuis`
--
ALTER TABLE `hasil_kuis`
  ADD CONSTRAINT `hasil_kuis_evaluasi_token_id_foreign` FOREIGN KEY (`evaluasi_token_id`) REFERENCES `evaluasi_tokens` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `hasil_kuis_siswa_id_foreign` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `item_petualangan`
--
ALTER TABLE `item_petualangan`
  ADD CONSTRAINT `item_petualangan_misi_petualangan_id_foreign` FOREIGN KEY (`misi_petualangan_id`) REFERENCES `misi_petualangan` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `pertanyaan_petualangan`
--
ALTER TABLE `pertanyaan_petualangan`
  ADD CONSTRAINT `pertanyaan_petualangan_item_petualangan_id_foreign` FOREIGN KEY (`item_petualangan_id`) REFERENCES `item_petualangan` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `produk_wirausaha`
--
ALTER TABLE `produk_wirausaha`
  ADD CONSTRAINT `produk_wirausaha_sekolah_id_foreign` FOREIGN KEY (`sekolah_id`) REFERENCES `sekolahs` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `siswa`
--
ALTER TABLE `siswa`
  ADD CONSTRAINT `siswa_sekolah_id_foreign` FOREIGN KEY (`sekolah_id`) REFERENCES `sekolahs` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `soal_kuis`
--
ALTER TABLE `soal_kuis`
  ADD CONSTRAINT `soal_kuis_materi_id_foreign` FOREIGN KEY (`materi_id`) REFERENCES `materis` (`id`);

--
-- Ketidakleluasaan untuk tabel `subbab_materis`
--
ALTER TABLE `subbab_materis`
  ADD CONSTRAINT `subbab_materis_materi_id_foreign` FOREIGN KEY (`materi_id`) REFERENCES `materis` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
