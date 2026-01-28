-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : mer. 28 jan. 2026 à 19:24
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `eventmanager`
--

-- --------------------------------------------------------

--
-- Structure de la table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `events`
--

CREATE TABLE `events` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `bannier` varchar(255) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `resume` text NOT NULL,
  `location` varchar(255) NOT NULL,
  `event_date` date NOT NULL,
  `status` enum('pending','published','finished') NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `events`
--

INSERT INTO `events` (`id`, `user_id`, `bannier`, `title`, `resume`, `location`, `event_date`, `status`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 2, 'events/banners/9qMUXccvvOR87YhHTfUXeSL9MojQKsV0rCqX7MSz.jpg', 'Evenement', 'Evenement', 'Evenement', '2026-01-15', 'pending', '2026-01-19 09:02:33', '2026-01-14 15:04:38', '2026-01-19 09:02:33'),
(2, 2, NULL, 'Evenement', 'EVEnement', 'Evenement', '2026-01-15', 'pending', '2026-01-19 09:22:03', '2026-01-15 08:55:58', '2026-01-19 09:22:03'),
(3, 2, NULL, 'Evenemnt', 'Encore', 'Evenement', '2026-01-31', 'pending', '2026-01-19 09:22:06', '2026-01-15 09:11:00', '2026-01-19 09:22:06'),
(4, 2, NULL, 'Event', 'Event', 'Evenement', '2026-01-25', 'pending', '2026-01-19 09:22:09', '2026-01-15 14:31:29', '2026-01-19 09:22:09'),
(5, 2, NULL, 'Evenement du lourd', 'Evenement', 'Evenement', '2026-01-25', 'published', '2026-01-19 09:23:38', '2026-01-16 14:33:15', '2026-01-19 09:23:38'),
(6, 2, NULL, 'Evne', 'evenm', 'Evenement', '2026-01-25', 'pending', '2026-01-19 09:23:42', '2026-01-16 14:35:57', '2026-01-19 09:23:42'),
(7, 2, NULL, 'Event', 'Event', 'Evenement', '2026-01-25', 'pending', '2026-01-19 09:23:44', '2026-01-16 14:49:41', '2026-01-19 09:23:44'),
(8, 2, 'events/banners/mcwSQFkJ7KagymRklZasJ0oVI7oB9cKgVhAfhZVv.jpg', 'Event', 'Event Lorem ipsum dolor, sit amet consectetur adipisicing elit. Est voluptates, officia ad quisquam blanditiis ex quaerat itaque iure in quia tempore eaque, fugit dolorem velit? Voluptate suscipit quos voluptatem libero?', 'Evenement', '2026-01-28', 'finished', NULL, '2026-01-16 14:51:29', '2026-01-28 11:06:07'),
(9, 2, NULL, 'jsdcsd', 'sckjksdc', 'Evenement', '2026-01-25', 'pending', '2026-01-19 09:02:59', '2026-01-16 14:57:14', '2026-01-19 09:02:59'),
(10, 2, NULL, 'jhqwf', 'qwfhqjwf', 'Evenement', '2026-01-25', 'pending', '2026-01-19 09:02:50', '2026-01-16 16:58:00', '2026-01-19 09:02:50'),
(11, 2, 'events/banners/5YxsHO79gQ5zYnhT1BXZf5CjGhpNJQ3iFH6CwIuP.jpg', 'Event', 'Event', 'Event', '2026-01-19', 'published', NULL, '2026-01-19 08:21:47', '2026-01-26 09:03:24'),
(12, 2, 'events/banners/kopiXDilJjSqQuFHczUXq8u3qzXYnOVhMo1qe5zC.jpg', 'Event Du beuz', 'Je suis toujours la', 'Evenement', '2026-01-25', 'published', NULL, '2026-01-19 09:04:45', '2026-01-20 09:24:46'),
(13, 2, 'events/banners/Z2lsRJp5wrbPx9Vur1K8Oz4QCk856Xvi367veJi0.jpg', 'Gala', 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Numquam, obcaecati illum qui magnam recusandae vel odit corrupti doloremque delectus laborum voluptates quas assumenda veniam tempore pariatur corporis aliquid nemo necessitatibus facilis ab ratione sit nihil. Vitae ipsum inventore quis error voluptatum odit dolorem debitis! Fugit quasi neque odit atque possimus?', 'Cotonou', '2026-01-31', 'published', NULL, '2026-01-20 13:47:34', '2026-01-20 13:48:37'),
(14, 2, 'events/banners/w8BfWDWYOGBVWwYcF9xxCmNSycuCtn3FUauRoYQZ.jpg', 'COngregation', 'Encore un nouveau style', 'Cotonou', '2026-01-31', 'published', NULL, '2026-01-27 17:12:28', '2026-01-27 17:14:19'),
(15, 3, 'events/banners/zivgbgUufws2oIwmsAjcqvRfDdD2R83BHUnpavW6.jpg', 'Toujours pour Bouger', 'Encore aujourd\'hui un nouveau jour pour se faire du plaisir', 'Cotonou', '2026-02-08', 'published', NULL, '2026-01-27 18:13:30', '2026-01-27 18:44:48'),
(16, 2, 'events/banners/Ljv9HuEeMsOPplCSA3eeD67301IQqjYZGSGT9qiM.jpg', 'Concert de Jazz en plein air', 'Un concert qui va faire du bruit. On le feran au niveau de la place des Martyrs pour avoir plus de monde. Il y aura beaucoup d\'artiste connu le jour là. Vous n\'avez pas envie de manquer croyez moi.', 'Place des Martyrs', '2026-02-13', 'published', NULL, '2026-01-28 10:46:46', '2026-01-28 11:05:31');

-- --------------------------------------------------------

--
-- Structure de la table `failed_jobs`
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
-- Structure de la table `jobs`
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
-- Structure de la table `job_batches`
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
-- Structure de la table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_01_12_120102_create_events_table', 2),
(5, '2026_01_15_094531_create_tickets_table', 3),
(6, '2026_01_20_152611_create_participants_table', 4),
(7, '2026_01_21_085234_create_payments_table', 5),
(8, '2026_01_21_100313_add_status_table', 6),
(9, '2026_01_26_110313_add_user_id_to_participants_table', 7),
(10, '2026_01_27_132729_add_check_in_columns_to_participants_table', 8);

-- --------------------------------------------------------

--
-- Structure de la table `participants`
--

CREATE TABLE `participants` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `event_id` bigint(20) UNSIGNED NOT NULL,
  `ticket_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `qr_code` varchar(255) NOT NULL,
  `is_checked` tinyint(1) NOT NULL DEFAULT 0,
  `checked_in_at` timestamp NULL DEFAULT NULL,
  `status` enum('pending','confirmed') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `checked_in_by` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `participants`
--

INSERT INTO `participants` (`id`, `event_id`, `ticket_id`, `name`, `email`, `qr_code`, `is_checked`, `checked_in_at`, `status`, `created_at`, `updated_at`, `user_id`, `checked_in_by`) VALUES
(1, 13, 7, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', '17878539-7763-4502-9a52-058d9d39bb03', 0, NULL, 'pending', '2026-01-21 14:53:03', '2026-01-21 14:53:03', NULL, NULL),
(2, 13, 6, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', 'bceb8b93-cf0b-40b5-9252-389e53aefc93', 0, NULL, 'pending', '2026-01-21 14:53:35', '2026-01-21 14:53:35', NULL, NULL),
(3, 13, 6, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', '61f75c9b-35f5-4f04-a56e-92766402f960', 0, NULL, 'pending', '2026-01-21 15:16:14', '2026-01-21 15:16:14', NULL, NULL),
(4, 13, 6, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', '92e19177-1b97-47dd-8e81-be3860661ff6', 0, NULL, 'pending', '2026-01-21 15:16:43', '2026-01-21 15:16:43', NULL, NULL),
(5, 13, 6, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', '376bf33d-964d-435a-b851-2c3910630d3e', 0, NULL, 'pending', '2026-01-21 15:17:22', '2026-01-21 15:17:22', NULL, NULL),
(6, 13, 6, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', 'daeb7578-9110-4f31-bf28-3f5b616a10d1', 0, NULL, 'pending', '2026-01-21 15:17:36', '2026-01-21 15:17:36', NULL, NULL),
(7, 13, 6, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', 'f61bc0d8-f55c-408d-b224-ff8f6b764a4b', 0, NULL, 'pending', '2026-01-21 15:17:45', '2026-01-21 15:17:45', NULL, NULL),
(8, 13, 6, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', '5b867609-5c09-4d16-a1a3-bcb52136d353', 0, NULL, 'pending', '2026-01-21 15:18:14', '2026-01-21 15:18:14', NULL, NULL),
(9, 13, 6, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', '6449a49a-80ef-444c-ad5f-2634eaa6d7c1', 0, NULL, 'pending', '2026-01-21 15:18:19', '2026-01-21 15:18:19', NULL, NULL),
(10, 13, 6, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', 'b630366a-4e38-4440-8704-da7db3963d2b', 0, NULL, 'pending', '2026-01-21 15:18:23', '2026-01-21 15:18:23', NULL, NULL),
(11, 13, 6, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', '51d9d93e-0b06-4eb3-b0ca-e197a789673c', 0, NULL, 'pending', '2026-01-21 15:18:31', '2026-01-21 15:18:31', NULL, NULL),
(12, 13, 6, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', '1e7d03c0-b97a-4e04-8aa2-cb5c89667946', 0, NULL, 'pending', '2026-01-21 15:18:33', '2026-01-21 15:18:33', NULL, NULL),
(13, 13, 6, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', '1bd17de3-269c-4980-b976-dc10f3aa71a8', 0, NULL, 'pending', '2026-01-21 15:18:38', '2026-01-21 15:18:38', NULL, NULL),
(14, 13, 6, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', '889ff37b-6865-474f-913c-17b8bc2c49c0', 0, NULL, 'pending', '2026-01-21 15:18:49', '2026-01-21 15:18:49', NULL, NULL),
(15, 13, 6, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', 'a39946c0-33a8-425e-b154-6c0bc0a0867e', 0, NULL, 'pending', '2026-01-21 15:18:50', '2026-01-21 15:18:50', NULL, NULL),
(16, 13, 6, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', '08e377e1-38fc-449c-8940-3ad2d7096ec9', 0, NULL, 'pending', '2026-01-21 15:18:57', '2026-01-21 15:18:57', NULL, NULL),
(17, 13, 6, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', '587f9041-27e7-49da-90ec-929876567db5', 0, NULL, 'pending', '2026-01-21 15:28:37', '2026-01-21 15:28:37', NULL, NULL),
(18, 13, 6, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', 'e8b8431f-67cc-4431-bcbd-6e06f5920a47', 0, NULL, 'pending', '2026-01-21 15:28:41', '2026-01-21 15:28:41', NULL, NULL),
(19, 13, 6, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', 'e1652347-cedd-4b12-81b0-22ab8d5adde9', 0, NULL, 'pending', '2026-01-21 15:28:45', '2026-01-21 15:28:45', NULL, NULL),
(20, 13, 6, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', '15dcaa90-c4fe-45f6-9f4a-913f7a84c83d', 0, NULL, 'pending', '2026-01-21 15:28:51', '2026-01-21 15:28:51', NULL, NULL),
(21, 13, 6, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', '54c45e81-32ff-4b99-82ff-fd57c91488c4', 0, NULL, 'pending', '2026-01-21 15:28:59', '2026-01-21 15:28:59', NULL, NULL),
(22, 13, 6, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', '11012970-7507-486c-ac0b-68be2e2afaa2', 0, NULL, 'pending', '2026-01-21 15:29:13', '2026-01-21 15:29:13', NULL, NULL),
(23, 13, 6, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', '3938f109-48da-4251-ae9d-eaac3842a50a', 0, NULL, 'pending', '2026-01-21 15:29:14', '2026-01-21 15:29:14', NULL, NULL),
(24, 13, 6, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', '4d440651-c422-49b9-bfbd-b416e97ceae5', 0, NULL, 'pending', '2026-01-21 15:29:32', '2026-01-21 15:29:32', NULL, NULL),
(26, 13, 6, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', '189559a9-8642-4790-b0b0-0985cfbb231b', 0, NULL, 'pending', '2026-01-21 15:30:55', '2026-01-21 15:30:55', NULL, NULL),
(27, 13, 6, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', '08af32a6-e4ea-4fa2-87b4-439ef05da423', 0, NULL, 'pending', '2026-01-21 15:30:56', '2026-01-21 15:30:56', NULL, NULL),
(28, 13, 6, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', '571ceb3c-22d8-4725-873c-894e896193c8', 0, NULL, 'pending', '2026-01-21 15:31:02', '2026-01-21 15:31:02', NULL, NULL),
(29, 13, 6, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', '9e491d53-6e83-43c2-8fdb-6c29dc4b6421', 0, NULL, 'pending', '2026-01-21 15:31:04', '2026-01-21 15:31:04', NULL, NULL),
(30, 13, 6, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', 'dc96f488-913a-4c11-92bd-9e919c4676bf', 0, NULL, 'pending', '2026-01-21 15:31:11', '2026-01-21 15:31:11', NULL, NULL),
(31, 13, 6, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', '4734cc73-7a48-4c0d-bd39-f55710fb38f1', 0, NULL, 'pending', '2026-01-21 15:31:13', '2026-01-21 15:31:13', NULL, NULL),
(32, 13, 6, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', 'f6c7b8de-f23f-4de9-9ff1-5638b635a38d', 0, NULL, 'pending', '2026-01-21 15:31:16', '2026-01-21 15:31:16', NULL, NULL),
(33, 13, 6, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', '82be9127-f5b1-4158-8831-199cdfdaa859', 0, NULL, 'pending', '2026-01-21 15:32:35', '2026-01-21 15:32:35', NULL, NULL),
(34, 13, 6, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', '771bf9b0-8476-47b8-84c3-30e691916bbb', 0, NULL, 'pending', '2026-01-21 15:34:21', '2026-01-21 15:34:21', NULL, NULL),
(35, 13, 6, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', '20d1e030-3054-4e9d-a8e7-2b63340bc944', 0, NULL, 'pending', '2026-01-21 15:34:55', '2026-01-21 15:34:55', NULL, NULL),
(36, 13, 6, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', 'b377d603-6562-4c04-9575-0ba1faf7b93d', 0, NULL, 'pending', '2026-01-21 15:37:02', '2026-01-21 15:37:02', NULL, NULL),
(37, 13, 6, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', '0027e9c6-374d-49ff-8dea-58a06bcb3bc3', 0, NULL, 'pending', '2026-01-21 15:37:06', '2026-01-21 15:37:06', NULL, NULL),
(38, 13, 6, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', 'ff9234f3-e33a-4f2b-aff3-501ef257abbe', 0, NULL, 'pending', '2026-01-21 15:37:11', '2026-01-21 15:37:11', NULL, NULL),
(39, 13, 6, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', 'c4848f51-0f21-43cb-bb3c-8aed8a54f69d', 0, NULL, 'pending', '2026-01-21 15:37:29', '2026-01-21 15:37:29', NULL, NULL),
(40, 13, 6, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', '7be3f9c5-5061-4bf1-97c3-cb892078372d', 0, NULL, 'pending', '2026-01-21 15:39:55', '2026-01-21 15:39:55', NULL, NULL),
(41, 13, 6, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', '8c1d3144-b4d2-4fbf-85a2-6deaa73c2943', 0, NULL, 'pending', '2026-01-21 15:40:10', '2026-01-21 15:40:10', NULL, NULL),
(42, 13, 6, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', 'e68fe17e-8999-46bb-9e7e-1c6a806e6347', 0, NULL, 'pending', '2026-01-21 15:41:27', '2026-01-21 15:41:27', NULL, NULL),
(43, 13, 6, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', '906f7a71-1ca2-40f5-a8d9-786b05d25f62', 0, NULL, 'pending', '2026-01-21 15:45:51', '2026-01-21 15:45:51', NULL, NULL),
(44, 13, 6, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', 'a101afa7-eb5a-403a-88c3-366d0c7fe742', 0, NULL, 'pending', '2026-01-21 15:46:22', '2026-01-21 15:46:22', NULL, NULL),
(45, 13, 6, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', 'a2c6c04a-3c2c-4722-bdd7-c5007dd66481', 0, NULL, 'pending', '2026-01-21 15:47:51', '2026-01-21 15:47:51', NULL, NULL),
(46, 13, 6, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', '705cdae6-683f-4945-b2dd-d52bac6dfa04', 0, NULL, 'pending', '2026-01-21 15:49:37', '2026-01-21 15:49:37', NULL, NULL),
(47, 13, 6, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', '5e567b1b-4795-4fe2-9923-c5518580923a', 0, NULL, 'pending', '2026-01-21 15:51:07', '2026-01-21 15:51:07', NULL, NULL),
(48, 13, 6, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', '0671aec4-4295-4170-83c9-baf21dfe9f7e', 0, NULL, 'pending', '2026-01-21 15:53:44', '2026-01-21 15:53:44', NULL, NULL),
(49, 13, 6, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', '7a9cce0f-823e-403f-8e43-26aec361ada5', 0, NULL, 'pending', '2026-01-21 15:57:12', '2026-01-21 15:57:12', NULL, NULL),
(50, 13, 6, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', 'd66794f2-7085-45f3-b8e3-e2ac670cb226', 0, NULL, 'confirmed', '2026-01-21 16:00:02', '2026-01-21 16:00:02', NULL, NULL),
(51, 13, 6, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', '87937aa6-1860-42b0-8acc-07a8b5b52875', 0, NULL, 'confirmed', '2026-01-21 16:10:26', '2026-01-21 16:10:26', NULL, NULL),
(52, 13, 7, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', '92dff0fe-5a34-4d15-95fd-5cc9c7ee869a', 0, NULL, 'pending', '2026-01-21 16:12:21', '2026-01-21 16:12:21', NULL, NULL),
(53, 13, 7, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', '21099ffc-b384-4e71-9ef5-7626e2d0efbf', 0, NULL, 'pending', '2026-01-22 14:05:57', '2026-01-22 14:05:57', NULL, NULL),
(54, 13, 7, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', '26297f28-b9aa-475c-9aab-44e7ecc6f730', 0, NULL, 'pending', '2026-01-22 14:06:42', '2026-01-22 14:06:42', NULL, NULL),
(55, 13, 7, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', 'f4c931ad-c590-4c13-8b9a-dfff606c84cc', 0, NULL, 'pending', '2026-01-22 14:07:20', '2026-01-22 14:07:20', NULL, NULL),
(56, 13, 6, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', '9898b21f-453d-40d8-afd1-637c3a6b8581', 0, NULL, 'confirmed', '2026-01-22 14:19:42', '2026-01-22 14:19:42', NULL, NULL),
(57, 13, 7, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', '3caeafb2-ad2a-48ab-8eb8-de4735e1e37a', 0, NULL, 'pending', '2026-01-22 14:19:54', '2026-01-22 14:19:54', NULL, NULL),
(58, 13, 7, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', '412ab91a-4fb8-4240-bc74-e3d87239bbb4', 0, NULL, 'pending', '2026-01-22 14:20:14', '2026-01-22 14:20:14', NULL, NULL),
(59, 13, 7, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', 'e26e43c9-1431-4e33-b435-b7d49592d165', 0, NULL, 'pending', '2026-01-22 14:20:53', '2026-01-22 14:20:53', NULL, NULL),
(60, 13, 7, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', '86782d39-7f6c-4319-86bd-493cf794ac58', 0, NULL, 'pending', '2026-01-22 16:20:13', '2026-01-22 16:20:13', NULL, NULL),
(61, 13, 7, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', 'fef69589-6289-42e1-8e49-b0de37677e58', 0, NULL, 'pending', '2026-01-22 17:06:44', '2026-01-22 17:06:44', NULL, NULL),
(62, 13, 7, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', '03e4c3de-83a4-41dc-857c-46e5a1132a19', 0, NULL, 'pending', '2026-01-23 08:21:17', '2026-01-23 08:21:17', NULL, NULL),
(63, 13, 7, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', '52209a6f-d742-42a6-b522-fa99fe8905fb', 0, NULL, 'pending', '2026-01-23 13:41:26', '2026-01-23 13:41:26', NULL, NULL),
(64, 13, 7, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', '7c0979df-d003-4a2d-880f-43469b40ff36', 0, NULL, 'pending', '2026-01-23 13:58:52', '2026-01-23 13:58:52', NULL, NULL),
(65, 13, 7, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', '9a94161b-fc5e-4ee5-8527-0e1f1d73ea1a', 0, NULL, 'pending', '2026-01-23 14:12:34', '2026-01-23 14:12:34', NULL, NULL),
(66, 13, 7, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', '7621a6c4-092c-4695-a2ec-b5037febbdfb', 0, NULL, 'pending', '2026-01-23 14:14:45', '2026-01-23 14:14:45', NULL, NULL),
(67, 13, 7, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', 'c4c14698-433c-48c5-9f0a-3f44942b5ef7', 0, NULL, 'pending', '2026-01-23 14:28:50', '2026-01-23 14:28:50', NULL, NULL),
(68, 13, 7, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', 'fbc8d0ab-3cf2-4427-b3b4-b7f53303e816', 0, NULL, 'pending', '2026-01-23 15:17:57', '2026-01-23 15:17:57', NULL, NULL),
(69, 13, 7, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', 'ae27c9ab-ce2f-4fcd-92fd-a13480630b63', 0, NULL, 'pending', '2026-01-24 08:00:33', '2026-01-24 08:00:33', NULL, NULL),
(70, 13, 7, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', '2fda5f8e-41ed-4a27-95d5-693073459cb1', 0, NULL, 'pending', '2026-01-24 14:59:23', '2026-01-24 14:59:23', NULL, NULL),
(71, 13, 7, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', '9fcd18f3-294f-43dd-8c16-fff5b30ee63d', 0, NULL, 'pending', '2026-01-24 15:01:07', '2026-01-24 15:01:07', NULL, NULL),
(72, 13, 7, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', 'e4a21722-5a54-43c7-a792-8ab507184b08', 0, NULL, 'pending', '2026-01-24 15:02:29', '2026-01-24 15:02:29', NULL, NULL),
(73, 13, 7, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', '52e6a8d9-d004-4466-8a9a-608a2e30ff37', 0, NULL, 'pending', '2026-01-24 15:04:10', '2026-01-24 15:04:10', NULL, NULL),
(74, 13, 7, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', '4c4f0446-769c-442f-b4b3-1fe3517daa3b', 0, NULL, 'pending', '2026-01-24 15:05:43', '2026-01-24 15:05:43', NULL, NULL),
(75, 13, 7, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', 'c769c810-cd2e-44a9-b6cf-c3b146e5f9da', 0, NULL, 'pending', '2026-01-24 15:08:51', '2026-01-24 15:08:51', NULL, NULL),
(76, 13, 7, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', 'cf30d84c-0ed2-4613-9c3b-be3346e05c3b', 0, NULL, 'pending', '2026-01-24 15:09:27', '2026-01-24 15:09:27', NULL, NULL),
(77, 13, 7, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', '09b26006-dae9-4d98-a621-20f7bad4999c', 0, NULL, 'pending', '2026-01-24 15:09:52', '2026-01-24 15:09:52', NULL, NULL),
(78, 13, 7, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', '9f995938-961e-4007-a084-3e2ef952b3c9', 0, NULL, 'pending', '2026-01-24 15:10:14', '2026-01-24 15:10:14', NULL, NULL),
(79, 13, 7, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', '49756d87-8391-44c9-9d71-3b24f7159e53', 0, NULL, 'pending', '2026-01-24 15:10:26', '2026-01-24 15:10:26', NULL, NULL),
(80, 13, 7, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', 'aad8fd1e-efa7-4272-a6cf-7fb7d66341d9', 0, NULL, 'pending', '2026-01-24 15:11:05', '2026-01-24 15:11:05', NULL, NULL),
(81, 13, 7, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', '1d5a4380-a81c-4fd6-9276-0d6def425ac0', 0, NULL, 'pending', '2026-01-24 15:11:56', '2026-01-24 15:11:56', NULL, NULL),
(82, 13, 7, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', 'b10bdaf8-dbd1-49fc-b98a-ec1e1d43d2bd', 0, NULL, 'pending', '2026-01-24 15:27:08', '2026-01-24 15:27:08', NULL, NULL),
(83, 13, 7, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', '5b4b19a4-a572-4e54-83d1-e7897a89908d', 0, NULL, 'pending', '2026-01-24 16:02:36', '2026-01-24 16:02:36', NULL, NULL),
(84, 13, 7, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', 'efb965b9-705a-4076-a5bf-82bdb9e97697', 0, NULL, 'pending', '2026-01-24 16:06:16', '2026-01-24 16:06:16', NULL, NULL),
(85, 13, 7, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', 'b49f0b0e-6064-4a7c-98b4-637b0a7a6d79', 0, NULL, 'pending', '2026-01-24 16:16:50', '2026-01-24 16:16:50', NULL, NULL),
(86, 13, 7, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', '00a50c68-97e5-4a3a-8a1b-1c9d7a2b20ae', 0, NULL, 'confirmed', '2026-01-24 16:31:23', '2026-01-24 16:33:51', NULL, NULL),
(87, 13, 8, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', '763c1770-029d-4d8d-988d-44b23566c448', 0, NULL, 'confirmed', '2026-01-24 16:34:22', '2026-01-24 16:34:43', NULL, NULL),
(88, 13, 8, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', 'f4806c1e-91a6-46a6-8e1e-0fe31d41690a', 0, NULL, 'confirmed', '2026-01-24 16:37:33', '2026-01-24 16:37:55', NULL, NULL),
(89, 13, 8, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', '4429f29a-b86f-4d35-9ac9-f0c255788259', 0, NULL, 'confirmed', '2026-01-24 16:39:03', '2026-01-24 16:39:23', NULL, NULL),
(90, 13, 9, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', '4cdc3795-e64b-4943-a9fa-4c22067aaf4d', 0, NULL, 'confirmed', '2026-01-24 16:42:39', '2026-01-24 16:43:05', NULL, NULL),
(91, 13, 9, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', 'f319c88c-7816-437a-bb47-6d5b9e6b1184', 0, NULL, 'confirmed', '2026-01-24 16:45:15', '2026-01-24 16:45:38', NULL, NULL),
(92, 13, 9, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', 'a068730a-cb5b-438b-ba3d-dfcbb60de96c', 0, NULL, 'confirmed', '2026-01-26 09:05:58', '2026-01-26 09:07:26', NULL, NULL),
(93, 13, 9, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', '07bceb20-d6ad-44c0-82bf-6fd8c1b0a8df', 0, NULL, 'confirmed', '2026-01-26 09:10:09', '2026-01-26 09:10:31', NULL, NULL),
(94, 13, 9, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', '28227476-f34c-41e2-8921-ad35b06850e4', 0, NULL, 'confirmed', '2026-01-26 09:13:21', '2026-01-26 09:13:43', NULL, NULL),
(95, 13, 9, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', '4eda2ab3-51b1-4b9a-b672-a24d522bd897', 0, NULL, 'confirmed', '2026-01-26 09:22:27', '2026-01-26 09:22:49', NULL, NULL),
(96, 11, 4, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', 'e948971b-429d-4bc2-9223-6b83ca751f58', 0, NULL, 'confirmed', '2026-01-26 09:25:34', '2026-01-26 09:25:57', NULL, NULL),
(97, 13, 6, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', '8f2934fd-e36f-4cb4-b82b-e5ac80817646', 0, NULL, 'confirmed', '2026-01-26 09:26:30', '2026-01-26 09:26:30', NULL, NULL),
(98, 11, 4, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', 'd9943aa7-4137-4350-be05-2f990adfa165', 0, NULL, 'confirmed', '2026-01-26 10:15:31', '2026-01-26 10:15:56', NULL, NULL),
(99, 12, 5, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', '40223bd4-219e-4946-b8ac-e033bda2851c', 0, NULL, 'confirmed', '2026-01-26 10:18:08', '2026-01-26 10:18:32', NULL, NULL),
(100, 11, 4, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', '4148d2d3-d873-42fd-8027-17b1cabdfdb1', 0, NULL, 'confirmed', '2026-01-26 10:20:28', '2026-01-26 10:20:49', 2, NULL),
(101, 14, 11, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', '6211d105-8e68-4511-8fc5-316f66cbcd3e', 0, NULL, 'pending', '2026-01-27 17:15:09', '2026-01-27 17:15:09', 2, NULL),
(102, 14, 11, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', 'a9ffdb5b-5ea8-4fd4-b86e-9425ce77b39a', 0, NULL, 'pending', '2026-01-27 17:28:55', '2026-01-27 17:28:55', 2, NULL),
(103, 14, 11, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', '4b1870d4-6d86-46b9-a5b7-52d6344e402c', 0, NULL, 'pending', '2026-01-27 17:48:05', '2026-01-27 17:48:05', 2, NULL),
(104, 14, 10, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', '89b49a4e-0eb0-4cab-9e59-7b07bfa4ce3b', 0, NULL, 'confirmed', '2026-01-27 17:50:26', '2026-01-27 17:50:58', 2, NULL),
(105, 14, 11, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', '5cab4e10-4a10-40cd-bde7-1b1856391efc', 0, NULL, 'pending', '2026-01-28 10:15:39', '2026-01-28 10:15:39', 2, NULL),
(106, 13, 6, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', 'ea095efe-e31e-42bb-85a6-d8e30e0c7041', 0, NULL, 'confirmed', '2026-01-28 10:32:34', '2026-01-28 10:32:34', 2, NULL),
(107, 16, 19, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', '716f2b57-0cd1-4b21-96e1-68825e858a43', 0, NULL, 'confirmed', '2026-01-28 15:21:39', '2026-01-28 15:22:29', 2, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `payments`
--

CREATE TABLE `payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `participant_id` bigint(20) UNSIGNED NOT NULL,
  `ticket_id` bigint(20) UNSIGNED NOT NULL,
  `amount` int(11) NOT NULL,
  `currency` varchar(10) NOT NULL DEFAULT 'XOF',
  `payment_method` varchar(255) NOT NULL,
  `provider` varchar(255) NOT NULL,
  `reference` varchar(255) NOT NULL,
  `provider_transaction_id` varchar(255) DEFAULT NULL,
  `status` enum('pending','success','failed') NOT NULL DEFAULT 'pending',
  `paid_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `payments`
--

INSERT INTO `payments` (`id`, `user_id`, `participant_id`, `ticket_id`, `amount`, `currency`, `payment_method`, `provider`, `reference`, `provider_transaction_id`, `status`, `paid_at`, `created_at`, `updated_at`) VALUES
(1, 2, 74, 7, 20, 'XOF', 'momo', 'kkiapay', '577e4a75-82a9-4b8d-a0cf-962b54660df4', NULL, 'pending', NULL, '2026-01-24 15:05:43', '2026-01-24 15:05:43'),
(2, 2, 75, 7, 20, 'XOF', 'momo', 'kkiapay', '79ef78fe-f180-41cf-a4a4-f81da7950bd3', NULL, 'pending', NULL, '2026-01-24 15:08:51', '2026-01-24 15:08:51'),
(3, 2, 76, 7, 20, 'XOF', 'momo', 'kkiapay', 'e417e82e-ac8c-41c9-83e4-7e3b0f0b64f8', NULL, 'pending', NULL, '2026-01-24 15:09:27', '2026-01-24 15:09:27'),
(4, 2, 77, 7, 20, 'XOF', 'momo', 'kkiapay', 'b3a80f2a-189f-4582-819a-59aa333e0558', NULL, 'pending', NULL, '2026-01-24 15:09:52', '2026-01-24 15:09:52'),
(5, 2, 78, 7, 20, 'XOF', 'momo', 'kkiapay', 'a29d2ec4-112f-47ce-be1f-2d603487d87c', NULL, 'pending', NULL, '2026-01-24 15:10:14', '2026-01-24 15:10:14'),
(6, 2, 79, 7, 20, 'XOF', 'momo', 'kkiapay', 'c6bfeb9a-659c-46e5-b9bb-f58a763898f8', NULL, 'pending', NULL, '2026-01-24 15:10:26', '2026-01-24 15:10:26'),
(7, 2, 80, 7, 20, 'XOF', 'momo', 'kkiapay', '76da90a2-ce6f-4f92-b037-1f1aaf0927fa', NULL, 'pending', NULL, '2026-01-24 15:11:05', '2026-01-24 15:11:05'),
(8, 2, 81, 7, 20, 'XOF', 'momo', 'kkiapay', '8487ca4d-e950-4693-a226-1926e8c4d7d0', NULL, 'pending', NULL, '2026-01-24 15:11:56', '2026-01-24 15:11:56'),
(9, 2, 82, 7, 20, 'XOF', 'momo', 'kkiapay', '1859fea1-bf7c-4fb7-86cc-4f8dcd6f690c', NULL, 'pending', NULL, '2026-01-24 15:27:08', '2026-01-24 15:27:08'),
(10, 2, 83, 7, 20, 'XOF', 'momo', 'kkiapay', '54e085ed-3d46-472a-bec6-ecfc25daf906', NULL, 'pending', NULL, '2026-01-24 16:02:36', '2026-01-24 16:02:36'),
(11, 2, 84, 7, 20, 'XOF', 'momo', 'kkiapay', '394fc811-1a0f-40f8-8d42-c1877291e271', NULL, 'pending', NULL, '2026-01-24 16:06:16', '2026-01-24 16:06:16'),
(12, 2, 85, 7, 20, 'XOF', 'momo', 'kkiapay', '39630839-7bd5-4f40-b5d3-5175afe92324', NULL, 'pending', NULL, '2026-01-24 16:16:50', '2026-01-24 16:16:50'),
(13, 2, 86, 7, 20, 'XOF', 'momo', 'kkiapay', 'f137b69c-fbeb-4c91-99ce-30bd99c28f0e', 'sHqTmy99X', 'success', '2026-01-24 16:33:51', '2026-01-24 16:31:23', '2026-01-24 16:33:51'),
(14, 2, 87, 8, 40, 'XOF', 'momo', 'kkiapay', '69a0b4d0-13cd-474c-b1b1-2d884e4b1150', 'MVbA3Yd_w', 'success', '2026-01-24 16:34:43', '2026-01-24 16:34:22', '2026-01-24 16:34:43'),
(15, 2, 88, 8, 40, 'XOF', 'momo', 'kkiapay', 'd0ec4b2a-6558-4c57-ba6c-6f8a204d3808', '1HD6OKpkT', 'success', '2026-01-24 16:37:55', '2026-01-24 16:37:33', '2026-01-24 16:37:55'),
(16, 2, 89, 8, 40, 'XOF', 'momo', 'kkiapay', 'a7bcce70-abe4-445a-891b-f80303f21dd8', 'vLkG6NFZ6', 'success', '2026-01-24 16:39:23', '2026-01-24 16:39:03', '2026-01-24 16:39:23'),
(17, 2, 90, 9, 90, 'XOF', 'momo', 'kkiapay', 'f7cd8254-68cd-42a5-a7d7-54b6bbb120d8', '7pcQX9TXT', 'success', '2026-01-24 16:43:05', '2026-01-24 16:42:39', '2026-01-24 16:43:05'),
(18, 2, 91, 9, 90, 'XOF', 'momo', 'kkiapay', 'cc79569c-a6c4-48a3-b255-fe1d472086d5', 'QgUkVwadx', 'success', '2026-01-24 16:45:38', '2026-01-24 16:45:15', '2026-01-24 16:45:38'),
(19, 2, 92, 9, 90, 'XOF', 'momo', 'kkiapay', 'f9859e0e-cf82-44be-a55f-3da13a693e7c', 'Nvy-Y-mh4', 'success', '2026-01-26 09:07:26', '2026-01-26 09:05:58', '2026-01-26 09:07:26'),
(20, 2, 93, 9, 90, 'XOF', 'momo', 'kkiapay', '5b1926a0-a71d-4f00-9f11-45c3bf399590', 'ywacqcJVZ', 'success', '2026-01-26 09:10:31', '2026-01-26 09:10:09', '2026-01-26 09:10:31'),
(21, 2, 94, 9, 90, 'XOF', 'momo', 'kkiapay', '1159806c-a99b-41a0-afd0-bc8d003505bb', 'hnY_OeZt_', 'success', '2026-01-26 09:13:42', '2026-01-26 09:13:21', '2026-01-26 09:13:42'),
(22, 2, 95, 9, 90, 'XOF', 'momo', 'kkiapay', '75dce25d-1280-44f9-8fc8-3ad598561e59', 'vnUV3Tlui', 'success', '2026-01-26 09:22:49', '2026-01-26 09:22:27', '2026-01-26 09:22:49'),
(23, 2, 96, 4, 20, 'XOF', 'momo', 'kkiapay', 'badfb112-cfd3-4d05-a748-9e8f4414eb44', 'VpMTIHviG', 'success', '2026-01-26 09:25:57', '2026-01-26 09:25:34', '2026-01-26 09:25:57'),
(24, 2, 98, 4, 20, 'XOF', 'momo', 'kkiapay', '106a62f7-f036-48ba-9343-1c26e6a784e6', 'oZPzoz_-B', 'success', '2026-01-26 10:15:56', '2026-01-26 10:15:31', '2026-01-26 10:15:56'),
(25, 2, 99, 5, 20, 'XOF', 'momo', 'kkiapay', '8d15a591-f4fa-4d33-892f-0b092370abbe', 'Gpk1rwHOg', 'success', '2026-01-26 10:18:32', '2026-01-26 10:18:08', '2026-01-26 10:18:32'),
(26, 2, 100, 4, 20, 'XOF', 'momo', 'kkiapay', '57bb7b25-84e2-4215-90e7-454b8ac061a1', 'b78iX42Mz', 'success', '2026-01-26 10:20:49', '2026-01-26 10:20:28', '2026-01-26 10:20:49'),
(27, 2, 101, 11, 50000, 'XOF', 'momo', 'kkiapay', '30ed93ed-766f-490e-b430-08d3402271e7', NULL, 'pending', NULL, '2026-01-27 17:15:09', '2026-01-27 17:15:09'),
(28, 2, 102, 11, 50000, 'XOF', 'momo', 'kkiapay', '6805ed85-aeca-4513-889c-da26782eacbb', NULL, 'pending', NULL, '2026-01-27 17:28:55', '2026-01-27 17:28:55'),
(29, 2, 103, 11, 50000, 'XOF', 'momo', 'kkiapay', 'c0978617-996f-4c85-8c59-28733652ecc8', NULL, 'pending', NULL, '2026-01-27 17:48:05', '2026-01-27 17:48:05'),
(30, 2, 104, 10, 10000, 'XOF', 'momo', 'kkiapay', '80bea9ed-dbef-4d2f-ad97-21659bdd28af', 'mTvS1zW1t', 'success', '2026-01-27 17:50:58', '2026-01-27 17:50:26', '2026-01-27 17:50:58'),
(31, 2, 105, 11, 50000, 'XOF', 'momo', 'kkiapay', '7916a8b1-c2d6-4d86-8393-2fd4a78b6ec5', NULL, 'pending', NULL, '2026-01-28 10:15:40', '2026-01-28 10:15:40'),
(32, 2, 107, 19, 50000, 'XOF', 'momo', 'kkiapay', '20f4bc0a-bbcb-4936-8761-c338281a337a', '4rCkq4F2U', 'success', '2026-01-28 15:22:29', '2026-01-28 15:21:40', '2026-01-28 15:22:29');

-- --------------------------------------------------------

--
-- Structure de la table `sessions`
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
-- Déchargement des données de la table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('swWCQVes6wKYIJwV9X429zGXlNlQU5SIY1N5o2FW', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoicW00ekY4SDV4ajBCR3BwY2hhZkk1ZDRtZnlFN3V1V2VLcDQ4MVo2WCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzQ6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hdXRoL3Byb2ZpbGUiO3M6NToicm91dGUiO3M6MTI6ImF1dGgucHJvZmlsZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjI7fQ==', 1769617436);

-- --------------------------------------------------------

--
-- Structure de la table `tickets`
--

CREATE TABLE `tickets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `event_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `quantity` int(11) NOT NULL,
  `sold` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `tickets`
--

INSERT INTO `tickets` (`id`, `event_id`, `name`, `price`, `quantity`, `sold`, `created_at`, `updated_at`) VALUES
(1, 9, 'standard', 20.00, 30, 0, '2026-01-16 14:59:17', '2026-01-16 14:59:17'),
(2, 10, 'standard', 20.00, 30, 0, '2026-01-16 16:58:27', '2026-01-16 16:58:27'),
(3, 10, 'gratuit', 0.00, 2, 0, '2026-01-16 17:03:46', '2026-01-16 17:03:46'),
(4, 11, 'standard', 20.00, 30, 3, '2026-01-19 08:22:01', '2026-01-26 10:20:49'),
(5, 12, 'vip', 20.00, 30, 1, '2026-01-19 09:04:55', '2026-01-26 10:18:32'),
(6, 13, 'gratuit', 0.00, 100, 4, '2026-01-20 13:47:42', '2026-01-28 10:32:34'),
(7, 13, 'standard', 20.00, 30, 1, '2026-01-20 13:47:51', '2026-01-24 16:33:51'),
(8, 13, 'vip', 40.00, 75, 3, '2026-01-20 13:48:06', '2026-01-24 16:39:23'),
(9, 13, 'gold', 90.00, 15, 6, '2026-01-20 13:48:21', '2026-01-26 09:22:49'),
(10, 14, 'gold', 10000.00, 40, 1, '2026-01-27 17:12:59', '2026-01-27 17:50:58'),
(11, 14, 'vip', 50000.00, 400, 0, '2026-01-27 17:13:31', '2026-01-27 17:13:31'),
(12, 15, 'gratuit', 0.00, 50, 0, '2026-01-27 18:13:39', '2026-01-27 18:13:39'),
(13, 15, 'standard', 10000.00, 50, 0, '2026-01-27 18:13:53', '2026-01-27 18:13:53'),
(14, 15, 'vip', 50000.00, 15, 0, '2026-01-27 18:14:08', '2026-01-27 18:14:08'),
(15, 15, 'gold', 70000.00, 10, 0, '2026-01-27 18:14:45', '2026-01-27 18:14:45'),
(16, 16, 'gratuit', 0.00, 50, 0, '2026-01-28 10:50:01', '2026-01-28 10:50:01'),
(17, 16, 'standard', 5000.00, 50, 0, '2026-01-28 10:50:33', '2026-01-28 10:50:33'),
(18, 16, 'vip', 100.00, 15000, 0, '2026-01-28 10:53:48', '2026-01-28 10:53:48'),
(19, 16, 'gold', 50000.00, 15, 1, '2026-01-28 10:54:27', '2026-01-28 15:22:29');

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(2, 'Michee Dotou AVIHOUE', 'kavimic@gmail.com', NULL, '$2y$12$Ip/g1C1NsB6XkGAPQ8ZkLOYSV1y1YM9FWc4g8eH/19bAEw98SWzki', NULL, '2026-01-13 17:28:51', '2026-01-13 17:36:05'),
(3, 'John', 'jdoe@gmail.com', NULL, '$2y$12$MhJAMhCEcZoivUUvvXIsuOZo6BN9bC2ovlLnfruAIdzDw5uwhxySO', NULL, '2026-01-27 18:12:39', '2026-01-27 18:12:39');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Index pour la table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Index pour la table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`),
  ADD KEY `events_user_id_foreign` (`user_id`);

--
-- Index pour la table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Index pour la table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Index pour la table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `participants`
--
ALTER TABLE `participants`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `participants_qr_code_unique` (`qr_code`),
  ADD KEY `participants_event_id_foreign` (`event_id`),
  ADD KEY `participants_ticket_id_foreign` (`ticket_id`),
  ADD KEY `participants_user_id_foreign` (`user_id`),
  ADD KEY `participants_checked_in_by_foreign` (`checked_in_by`);

--
-- Index pour la table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Index pour la table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `payments_reference_unique` (`reference`),
  ADD KEY `payments_user_id_foreign` (`user_id`),
  ADD KEY `payments_participant_id_foreign` (`participant_id`),
  ADD KEY `payments_ticket_id_foreign` (`ticket_id`);

--
-- Index pour la table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Index pour la table `tickets`
--
ALTER TABLE `tickets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tickets_event_id_foreign` (`event_id`);

--
-- Index pour la table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `events`
--
ALTER TABLE `events`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT pour la table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT pour la table `participants`
--
ALTER TABLE `participants`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=108;

--
-- AUTO_INCREMENT pour la table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT pour la table `tickets`
--
ALTER TABLE `tickets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT pour la table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `events`
--
ALTER TABLE `events`
  ADD CONSTRAINT `events_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `participants`
--
ALTER TABLE `participants`
  ADD CONSTRAINT `participants_checked_in_by_foreign` FOREIGN KEY (`checked_in_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `participants_event_id_foreign` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `participants_ticket_id_foreign` FOREIGN KEY (`ticket_id`) REFERENCES `tickets` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `participants_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_participant_id_foreign` FOREIGN KEY (`participant_id`) REFERENCES `participants` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `payments_ticket_id_foreign` FOREIGN KEY (`ticket_id`) REFERENCES `tickets` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `payments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `tickets`
--
ALTER TABLE `tickets`
  ADD CONSTRAINT `tickets_event_id_foreign` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
