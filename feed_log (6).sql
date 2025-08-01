-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- ホスト: localhost
-- 生成日時: 2025 年 8 月 01 日 04:45
-- サーバのバージョン： 10.4.28-MariaDB
-- PHP のバージョン: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- データベース: `feed_log`
--

-- --------------------------------------------------------

--
-- テーブルの構造 `feed_table`
--

CREATE TABLE `feed_table` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `pond_id` int(11) NOT NULL,
  `feed_date` date NOT NULL,
  `feed_type` varchar(128) NOT NULL,
  `feed_used_kg` int(11) NOT NULL,
  `fish_dead_count` int(11) NOT NULL,
  `liming_w_exch_drug_use` varchar(128) NOT NULL,
  `observation_notes` varchar(128) NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

--
-- テーブルのデータのダンプ `feed_table`
--

INSERT INTO `feed_table` (`id`, `user_id`, `pond_id`, `feed_date`, `feed_type`, `feed_used_kg`, `fish_dead_count`, `liming_w_exch_drug_use`, `observation_notes`, `created_at`, `updated_at`) VALUES
(1, 1, 0, '2025-06-29', 'CommercialFeed', 10, 0, 'antibacterial agent', 'nothing', '2025-07-04 05:58:44', '2025-07-04 05:58:44'),
(2, 1, 0, '2025-06-30', 'BSF', 5, 0, 'water exchange', 'nothing', '2025-07-04 06:00:11', '2025-07-04 06:00:11'),
(3, 1, 0, '2025-07-01', 'CommercialFeed', 10, 2, 'salt', 'nothing', '2025-07-04 06:39:52', '2025-07-04 06:39:52'),
(6, 1, 0, '2025-07-10', 'CommercialFeed', 23, 5, 'nothing', 'nothing', '2025-07-10 12:19:29', '2025-07-10 12:19:29'),
(8, 1, 0, '2025-07-30', 'CommercialFeed', 24, 11, 'nothing', 'nothing', '2025-07-25 06:40:15', '2025-07-25 06:40:32'),
(9, 1, 0, '2025-07-08', 'BSF', 20, 19, 'nothing', 'jump out', '2025-07-25 09:44:07', '2025-07-25 09:44:07'),
(10, 1, 0, '2025-07-24', 'CommercialFeed', 14, 4, 'water exchange', '活性高い', '2025-07-26 15:29:14', '2025-07-26 15:29:14'),
(11, 1, 0, '2025-07-08', 'CommercialFeed', 20, 0, 'nothing', 'nothing', '2025-07-26 17:42:45', '2025-07-26 17:42:45'),
(12, 2, 0, '2025-09-03', 'CommercialFeed', 2, 4, 'nothing', 'nothing', '2025-07-26 17:43:47', '2025-07-26 17:43:47'),
(13, 4, 0, '2025-08-30', 'BSF', 50, 4, 'nothing', 'nothing', '2025-07-26 17:45:05', '2025-07-26 17:45:05'),
(14, 2, 0, '2025-09-11', 'CommercialFeed', 20, 28, 'nothing', 'nothing', '2025-07-26 18:17:37', '2025-07-26 18:17:37'),
(15, 2, 2, '2025-08-02', 'CommercialFeed', 24, 5, 'nothing', 'nothing', '2025-07-31 09:17:22', '2025-07-31 09:17:22'),
(16, 2, 1, '2025-07-09', 'CommercialFeed', 10, 10, 'nothing', 'nothing', '2025-07-31 10:38:53', '2025-07-31 10:38:53'),
(17, 2, 2, '2025-07-01', 'CommercialFeed', 1, 10, 'nothing', 'nothing', '2025-07-31 10:39:54', '2025-07-31 10:39:54');

-- --------------------------------------------------------

--
-- テーブルの構造 `ponds_table`
--

CREATE TABLE `ponds_table` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `pond_name` varchar(128) NOT NULL,
  `species` varchar(128) NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

--
-- テーブルのデータのダンプ `ponds_table`
--

INSERT INTO `ponds_table` (`id`, `user_id`, `pond_name`, `species`, `created_at`, `updated_at`) VALUES
(1, 2, 'A_pond', 'catfish\r\n', '2025-07-31 04:09:10', '2025-07-31 04:09:10'),
(2, 2, 'A', 'tirapia', '2025-07-31 09:16:15', '2025-07-31 09:16:15');

-- --------------------------------------------------------

--
-- テーブルの構造 `users_table`
--

CREATE TABLE `users_table` (
  `id` int(12) NOT NULL,
  `username` varchar(128) NOT NULL,
  `password` varchar(128) NOT NULL,
  `is_admin` int(1) NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

--
-- テーブルのデータのダンプ `users_table`
--

INSERT INTO `users_table` (`id`, `username`, `password`, `is_admin`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'testuser01', '111111', 1, '2025-07-24 11:55:48', '2025-07-24 11:55:48', NULL),
(2, 'testuser02', '222222', 0, '2025-07-24 11:55:48', '2025-07-24 11:55:48', NULL),
(3, 'testuser03', '333333', 0, '2025-07-24 11:55:48', '2025-07-24 11:55:48', NULL),
(4, 'testuser04', '444444', 0, '2025-07-24 11:55:48', '2025-07-24 11:55:48', NULL),
(5, 'testuser05', '555555', 0, '2025-07-25 09:42:55', '2025-07-25 09:42:55', NULL);

--
-- ダンプしたテーブルのインデックス
--

--
-- テーブルのインデックス `feed_table`
--
ALTER TABLE `feed_table`
  ADD PRIMARY KEY (`id`);

--
-- テーブルのインデックス `ponds_table`
--
ALTER TABLE `ponds_table`
  ADD PRIMARY KEY (`id`);

--
-- テーブルのインデックス `users_table`
--
ALTER TABLE `users_table`
  ADD PRIMARY KEY (`id`);

--
-- ダンプしたテーブルの AUTO_INCREMENT
--

--
-- テーブルの AUTO_INCREMENT `feed_table`
--
ALTER TABLE `feed_table`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- テーブルの AUTO_INCREMENT `ponds_table`
--
ALTER TABLE `ponds_table`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- テーブルの AUTO_INCREMENT `users_table`
--
ALTER TABLE `users_table`
  MODIFY `id` int(12) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
