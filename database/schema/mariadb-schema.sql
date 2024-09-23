-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : mariadb
-- Généré le : lun. 09 sep. 2024 à 19:48
-- Version du serveur : 10.11.8-MariaDB-ubu2204
-- Version de PHP : 8.2.19

SET FOREIGN_KEY_CHECKS=0;
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `paelo`
--

-- --------------------------------------------------------

--
-- Structure de la table `activities`
--

DROP TABLE IF EXISTS `activities`;
CREATE TABLE `activities` (
  `id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `assigned_training_id` int(11) NOT NULL,
  `date` date DEFAULT NULL,
  `type` varchar(10) DEFAULT NULL,
  `completed` tinyint(1) NOT NULL DEFAULT 0,
  `trainer_id` int(11) DEFAULT NULL,
  `duration` int(11) DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `notes` varchar(255) DEFAULT NULL,
  `documents` text DEFAULT NULL,
  `activity_presentiel_id` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `activities`
--

INSERT INTO `activities` (`id`, `name`, `assigned_training_id`, `date`, `type`, `completed`, `trainer_id`, `duration`, `status`, `notes`, `documents`, `activity_presentiel_id`, `created_at`, `updated_at`) VALUES
(1, NULL, 1, '2024-09-11', 'Theory', 0, 1, 90000, 'Completed', 'Test', NULL, 1, '2024-09-01 09:58:24', '2024-09-05 17:42:34'),
(3, NULL, 3, '2024-09-12', 'Theory', 1, 3, 108000, 'In Progress', 'Test 2,n,', NULL, 1, '2024-09-01 09:58:24', '2024-09-07 11:54:11');

-- --------------------------------------------------------

--
-- Structure de la table `activities_presentiel`
--

DROP TABLE IF EXISTS `activities_presentiel`;
CREATE TABLE `activities_presentiel` (
  `id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `presentiel_id` int(11) NOT NULL,
  `date` date DEFAULT NULL,
  `type` varchar(10) DEFAULT NULL,
  `completed` tinyint(1) NOT NULL DEFAULT 0,
  `trainer_id` int(11) DEFAULT NULL,
  `duration` int(11) DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `notes` varchar(255) DEFAULT NULL,
  `documents` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `activities_presentiel`
--

INSERT INTO `activities_presentiel` (`id`, `name`, `presentiel_id`, `date`, `type`, `completed`, `trainer_id`, `duration`, `status`, `notes`, `documents`, `created_at`, `updated_at`) VALUES
(1, 'Acti Pres1', 1, '2024-08-21', 'Practice', 1, 3, 1500, 'Completed', 'dsdsff', NULL, '2024-08-31 15:53:14', '2024-09-06 02:49:04'),
(2, 'Acti Pres2', 1, '2024-08-22', 'Theory', 1, 3, 7260, 'Completed', 'dsdsffds', NULL, '2024-08-31 15:53:14', '2024-09-08 14:48:22');

-- --------------------------------------------------------

--
-- Structure de la table `answer`
--

DROP TABLE IF EXISTS `answer`;
CREATE TABLE `answer` (
  `id` int(11) NOT NULL,
  `task_id` int(11) NOT NULL,
  `answer` text NOT NULL,
  `correct` tinyint(1) NOT NULL,
  `feedback` text DEFAULT NULL,
  `filename` varchar(255) DEFAULT NULL,
  `filepath` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `answer`
--

INSERT INTO `answer` (`id`, `task_id`, `answer`, `correct`, `feedback`, `filename`, `filepath`, `created_at`, `updated_at`) VALUES
(1, 1, 'A', 1, NULL, NULL, NULL, '2024-07-23 17:00:32', '2024-07-23 17:00:32'),
(2, 1, 'B', 0, NULL, NULL, NULL, '2024-07-23 17:00:32', '2024-07-23 17:00:32'),
(3, 1, 'C', 0, NULL, NULL, NULL, '2024-07-23 17:00:32', '2024-07-23 17:00:32'),
(4, 7, 'Test', 1, NULL, NULL, NULL, '2024-07-23 17:00:32', '2024-07-23 17:00:32'),
(6, 7, 'Test d', 0, NULL, 'Capture d’écran du 2021-11-03 17-16-51.png', 'public/documents/09847cc5a062c4439983b5494a02371a/TsgscLHlrHhENFDrXIGKfxPZn6OzmjoKBI4KYOY4.png', '2024-08-04 12:57:11', '2024-08-15 12:54:27'),
(8, 2, 'Test1', 0, NULL, NULL, NULL, '2024-08-07 18:35:07', '2024-08-07 18:35:07'),
(9, 2, 'Test 2', 0, NULL, NULL, NULL, '2024-08-07 18:35:15', '2024-08-07 18:35:15');

-- --------------------------------------------------------

--
-- Structure de la table `assigned_training`
--

DROP TABLE IF EXISTS `assigned_training`;
CREATE TABLE `assigned_training` (
  `id` int(11) NOT NULL,
  `platform_id` int(11) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `mygroup_id` int(11) DEFAULT NULL,
  `training_id` int(11) DEFAULT NULL,
  `type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `trainer_id` int(11) DEFAULT 0,
  `start_date` date DEFAULT NULL,
  `due_date` date DEFAULT NULL,
  `cert_date` date DEFAULT NULL,
  `attest_date` date DEFAULT NULL,
  `refresh_date` date DEFAULT NULL,
  `comments` text NOT NULL,
  `result` int(11) NOT NULL DEFAULT 0,
  `status` varchar(30) NOT NULL,
  `training_passed` tinyint(4) NOT NULL,
  `user_training_id` int(11) DEFAULT NULL,
  `documents` text DEFAULT NULL,
  `training_demand_id` int(11) DEFAULT NULL,
  `presentiel_id` int(11) DEFAULT NULL,
  `training_group_id` int(11) DEFAULT NULL,
  `job_training_group_id` int(11) DEFAULT NULL,
  `practice` tinyint(1) DEFAULT NULL,
  `theory` tinyint(1) DEFAULT NULL,
  `form_id` int(11) NOT NULL DEFAULT 0,
  `company_id` int(11) DEFAULT NULL,
  `survey_id` int(11) NOT NULL DEFAULT 0,
  `completed` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `assigned_training`
--

INSERT INTO `assigned_training` (`id`, `platform_id`, `category_id`, `mygroup_id`, `training_id`, `type`, `user_id`, `trainer_id`, `start_date`, `due_date`, `cert_date`, `attest_date`, `refresh_date`, `comments`, `result`, `status`, `training_passed`, `user_training_id`, `documents`, `training_demand_id`, `presentiel_id`, `training_group_id`, `job_training_group_id`, `practice`, `theory`, `form_id`, `company_id`, `survey_id`, `completed`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, 1, '', 1, 4, '2024-09-02', '2024-09-03', '2024-09-04', '2024-09-10', '2024-09-16', 'Test 01', 0, 'Completed', 0, 1, NULL, 1, 1, 1, 1, 1, 1, 1, 1, 0, 0, '2024-09-02 03:06:14', '2024-09-03 17:07:23'),
(3, 1, 3, 1, 3, '', 2, 3, '2024-09-02', '2024-09-03', NULL, NULL, '2024-09-16', 'Test 03', 0, 'In Progress', 0, 1, NULL, 1, 1, NULL, NULL, NULL, NULL, 0, 1, 0, 0, '2024-09-02 03:06:14', '2024-09-07 16:52:18'),
(4, 1, 4, 1, 4, '', 3, 4, '2024-09-02', '2024-09-03', '2024-09-04', '2024-09-10', '2024-09-16', 'Test 04', 0, 'Completed', 0, 1, NULL, 1, 2, NULL, NULL, NULL, NULL, 0, 1, 0, 0, '2024-09-02 03:06:14', '2024-09-07 11:18:13'),
(5, 1, 5, 1, 5, '', 1, 4, '2024-09-02', '2024-09-03', '2024-09-04', '2024-09-10', '2024-09-16', 'Test 05', 0, 'In Progress', 0, 1, NULL, 1, 2, NULL, NULL, NULL, NULL, 0, 1, 0, 0, '2024-09-02 03:06:14', '2024-09-07 11:18:17'),
(6, 1, 6, 1, 6, '', 1, 4, '2024-09-02', '2024-09-03', '2024-09-04', '2024-09-10', '2024-09-16', 'Test 06', 0, 'Completed', 0, 1, NULL, 1, 3, NULL, NULL, NULL, NULL, 0, 1, 0, 0, '2024-09-02 03:06:14', '2024-09-07 11:18:19');

-- --------------------------------------------------------

--
-- Structure de la table `cache`
--

DROP TABLE IF EXISTS `cache`;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `categories`
--

DROP TABLE IF EXISTS `categories`;
CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `cat_name` varchar(60) NOT NULL,
  `cat_num` varchar(6) NOT NULL,
  `new_name` varchar(60) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `video_fr` varchar(255) DEFAULT NULL,
  `video_en` varchar(255) DEFAULT NULL,
  `video_es` varchar(255) DEFAULT NULL,
  `video_pt` varchar(255) DEFAULT NULL,
  `video_de` varchar(255) DEFAULT NULL,
  `code` varchar(50) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `categories`
--

INSERT INTO `categories` (`id`, `cat_name`, `cat_num`, `new_name`, `image`, `video_fr`, `video_en`, `video_es`, `video_pt`, `video_de`, `code`, `created_at`, `updated_at`) VALUES
(1, 'General', '01', 'Online training and evaluation', 'images/7HwgaaD5jGIgUaY2kBY9dc5CGO9EQI7JjhTJ0KNO.png', NULL, NULL, NULL, NULL, NULL, 'online_training_and_evaluation', '2024-06-26 20:43:46', '2024-07-14 12:13:50'),
(2, 'Procedures', '06', 'Online reading procedures', 'images/JMK3HdvYwTBghwO4WtFzfSSqysvzHNsQbU46RgZB.png', NULL, NULL, NULL, NULL, NULL, 'online_reading_procedures', '2024-06-26 21:00:00', '2024-07-14 12:13:58'),
(3, 'Professional', '13', 'Interactive apprentice booklet', 'images/6zYXM7BaQ9wcytV5cBmCxM2KpQ1IvYGbSzhMdz2p.png', NULL, NULL, NULL, NULL, NULL, 'interactive_apprentice_booklet', '2024-06-26 21:10:19', '2024-07-14 12:14:04'),
(4, 'Interactive Survey', '21', 'Interactive Survey', 'images/GrvGZYyLt5z05I3Y9wqlumWvHH9A55VcAUuEMw84.png', 'videos/X7W3izrp9paujbcyfhy5kVudLcaBepID4I8ORJM5.mp4', NULL, NULL, NULL, NULL, 'interactive_survey', '2024-06-26 21:43:05', '2024-07-14 12:14:14'),
(5, 'Personal Survey', '30', 'Personal Survey', 'images/5DzOenVuctaDkurzVAclRI5IPCOfx5gtqbwNQDVp.png', NULL, NULL, NULL, NULL, NULL, 'personal_survey', '2024-06-26 21:44:35', '2024-07-14 12:14:20'),
(6, '3D Inspection', '31', 'Inspection of equipment in 3D', 'images/5qqGPopJRbeIZCIA9RSezQm5TitMVUQDDWFarEJE.png', NULL, NULL, NULL, NULL, NULL, 'inspection_of_equipment_in_3d', '2024-06-26 21:45:51', '2024-07-14 12:14:30'),
(7, 'Form', '40', 'Form', 'images/jDwUXWeMQw9WdaWhV6s5FVP5bOXoFx7yTnvRTNha.png', NULL, NULL, NULL, NULL, NULL, 'form', '2024-06-26 21:46:50', '2024-07-14 12:14:38'),
(8, 'Reports', '41', 'Reports', 'images/cZn7KXjTme2lbl5HNGhwGuB9Cg8qOcOIBU4tfN8S.png', NULL, NULL, NULL, NULL, NULL, 'reports', '2024-06-26 21:48:21', '2024-07-14 12:14:43'),
(9, 'Work Card', '42', 'Work Card', 'images/hsRWreP9Ud0J7CFRoUkrzgkz4UnsZfVv9CgLnbgI.png', NULL, NULL, NULL, NULL, NULL, 'work_card', '2024-06-26 21:49:28', '2024-07-14 12:14:52'),
(10, 'Daily goals', '43', 'Daily goals', NULL, NULL, NULL, NULL, NULL, NULL, 'daily_goals', '2024-07-08 19:08:30', '2024-07-14 12:15:04'),
(11, 'Video Library', '44', 'Video Library', NULL, NULL, NULL, NULL, NULL, NULL, 'video_library', '2024-07-08 19:09:33', '2024-07-14 12:15:14'),
(12, 'Lockout sheets', '45', 'Lockout sheets', NULL, NULL, NULL, NULL, NULL, NULL, 'lockout_sheets', '2024-07-08 19:10:28', '2024-07-14 12:15:20');

-- --------------------------------------------------------

--
-- Structure de la table `companies`
--

DROP TABLE IF EXISTS `companies`;
CREATE TABLE `companies` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `logo2` varchar(255) DEFAULT '',
  `license_type` int(11) NOT NULL DEFAULT 0,
  `max_users` int(11) NOT NULL DEFAULT 500,
  `interforce_api` tinyint(1) NOT NULL DEFAULT 0,
  `isovision_api` tinyint(1) NOT NULL DEFAULT 0,
  `interforce_org_no` int(11) NOT NULL DEFAULT 0,
  `task_video_restrict_fstforward` tinyint(1) NOT NULL DEFAULT 0,
  `task_video_reminder` int(11) NOT NULL DEFAULT 0,
  `api_url` varchar(255) DEFAULT NULL,
  `display` tinyint(1) NOT NULL DEFAULT 1,
  `stripe_customer_id` varchar(64) DEFAULT NULL,
  `demand_require_team` tinyint(1) NOT NULL DEFAULT 0,
  `demand_require_division` tinyint(1) NOT NULL DEFAULT 0,
  `group_company_id` int(11) DEFAULT NULL,
  `apsm_code` int(11) NOT NULL DEFAULT 0,
  `secret` varchar(64) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `companies`
--

INSERT INTO `companies` (`id`, `name`, `logo`, `logo2`, `license_type`, `max_users`, `interforce_api`, `isovision_api`, `interforce_org_no`, `task_video_restrict_fstforward`, `task_video_reminder`, `api_url`, `display`, `stripe_customer_id`, `demand_require_team`, `demand_require_division`, `group_company_id`, `apsm_code`, `secret`, `created_at`, `updated_at`) VALUES
(1, 'DEMO', '20240624213811_1.png', '', 0, 50, 0, 0, 0, 0, 0, NULL, 1, NULL, 0, 0, 1, 0, NULL, '2024-06-15 15:21:39', '2024-06-25 19:14:47'),
(12, 'Administration', 'images/afnCVmYJm3Z6bcDZqzdE4R668s46HQAsox6wWvLc.jpg', NULL, 1, 500, 0, 0, 0, 0, 0, NULL, 0, NULL, 0, 0, NULL, 0, NULL, '2024-06-26 14:29:38', '2024-07-10 21:27:46'),
(13, 'Machineries Pronovost', 'images/p8WEHsvn9OavHhwzhm8Tyw7qKbY4kgnpRQuiwCgh.png', 'images/qgeyMOokzBcjRRAbkrnzTSceesdd61nX02lgd92k.png', 1, 50, 0, 0, 0, 0, 0, NULL, 1, NULL, 0, 0, 1, 0, NULL, '2024-06-26 14:43:59', '2024-07-10 21:29:11'),
(14, 'Sherpa&Co', NULL, NULL, 1, 50, 0, 0, 0, 0, 0, NULL, 0, NULL, 0, 0, NULL, 0, NULL, '2024-07-10 21:29:43', '2024-07-10 21:29:43'),
(15, 'NSC-FD', NULL, NULL, 1, 500, 0, 0, 0, 0, 0, NULL, 1, NULL, 0, 0, NULL, 0, NULL, '2024-07-10 21:30:42', '2024-07-10 21:30:42'),
(16, 'MC Industriel', NULL, NULL, 1, 50, 0, 0, 0, 0, 0, NULL, 1, NULL, 0, 0, NULL, 0, NULL, '2024-07-10 21:31:10', '2024-07-10 21:31:10'),
(17, 'Axiome Génie Conseil', NULL, NULL, 1, 250, 0, 0, 0, 0, 0, NULL, 1, NULL, 0, 0, NULL, 0, NULL, '2024-07-10 21:32:06', '2024-07-10 21:32:06'),
(18, 'Mine Canadian Malartic et Mine Odyssey | Agnico Eagle', NULL, NULL, 1, 6000, 0, 0, 0, 0, 0, NULL, 1, NULL, 0, 0, NULL, 0, NULL, '2024-07-10 21:33:44', '2024-07-10 21:33:44'),
(19, 'Béton Barrette', NULL, NULL, 1, 150, 0, 0, 0, 0, 0, NULL, 1, NULL, 0, 0, NULL, 0, NULL, '2024-07-10 21:35:28', '2024-07-10 21:35:28'),
(20, 'DÉMO PAÉLO', NULL, NULL, 1, 500, 0, 0, 0, 0, 0, NULL, 1, NULL, 0, 0, NULL, 0, NULL, '2024-07-10 21:36:51', '2024-07-10 21:36:51'),
(21, 'Global Formation', NULL, NULL, 1, 500, 0, 0, 0, 0, 0, NULL, 1, NULL, 0, 0, NULL, 0, NULL, '2024-07-10 21:37:28', '2024-07-10 21:37:28'),
(22, 'Eldorado Gold Québec', NULL, NULL, 1, 1250, 0, 0, 0, 0, 0, NULL, 1, NULL, 0, 0, NULL, 0, NULL, '2024-07-10 21:38:53', '2024-07-10 21:38:53'),
(23, 'PROMET', NULL, NULL, 1, 100, 0, 0, 0, 0, 0, NULL, 1, NULL, 0, 0, NULL, 0, NULL, '2024-07-10 21:39:38', '2024-07-10 21:39:38'),
(24, 'Monarch Mining Corporation', NULL, NULL, 1, 250, 0, 0, 0, 0, 0, NULL, 1, NULL, 0, 0, NULL, 0, NULL, '2024-07-10 21:40:36', '2024-07-10 21:40:36'),
(25, 'Arcadium Lithium | Galaxy Lithium (Canada) Inc.', NULL, NULL, 1, 300, 0, 0, 0, 0, 0, NULL, 1, NULL, 0, 0, NULL, 0, NULL, '2024-07-10 21:41:07', '2024-07-10 21:41:07'),
(26, 'For Better Community', NULL, NULL, 1, 100, 0, 0, 0, 0, 0, NULL, 1, NULL, 0, 0, NULL, 0, NULL, '2024-07-10 21:41:39', '2024-07-10 21:41:39'),
(27, 'VersaProfiles', NULL, NULL, 1, 50, 0, 0, 0, 0, 0, NULL, 1, NULL, 0, 0, NULL, 0, NULL, '2024-07-10 21:42:08', '2024-07-10 21:42:08'),
(28, 'Soniplastics', NULL, NULL, 1, 175, 0, 0, 0, 0, 0, NULL, 1, NULL, 0, 0, NULL, 0, NULL, '2024-07-10 21:43:00', '2024-07-10 21:43:00'),
(29, 'Alliance Magnésium', NULL, NULL, 1, 120, 0, 0, 0, 0, 0, NULL, 1, NULL, 0, 0, NULL, 0, NULL, '2024-07-10 21:43:40', '2024-07-10 21:43:40'),
(30, 'Groupe Lebel - Kamouraska', NULL, NULL, 1, 50, 0, 0, 0, 0, 0, NULL, 0, NULL, 0, 0, NULL, 0, NULL, '2024-07-10 21:44:56', '2024-07-10 21:44:56'),
(31, 'Richard', NULL, NULL, 1, 100, 0, 0, 0, 0, 0, NULL, 0, NULL, 0, 0, NULL, 0, NULL, '2024-07-10 21:45:34', '2024-07-10 21:45:34'),
(32, 'Cascades', NULL, NULL, 1, 100, 0, 0, 0, 0, 0, NULL, 1, NULL, 0, 0, NULL, 0, NULL, '2024-07-10 21:46:20', '2024-07-10 21:46:20'),
(33, 'Aspasie', NULL, NULL, 1, 100, 0, 0, 0, 0, 0, NULL, 0, NULL, 0, 0, NULL, 0, NULL, '2024-07-10 21:49:03', '2024-07-10 21:49:03'),
(34, 'AIREX Énergie', NULL, NULL, 1, 50, 0, 0, 0, 0, 0, NULL, 1, NULL, 0, 0, NULL, 0, NULL, '2024-07-10 21:49:31', '2024-07-10 21:49:31'),
(35, 'Groupe Bellemare', NULL, NULL, 1, 200, 0, 0, 0, 0, 0, NULL, 0, NULL, 0, 0, NULL, 0, NULL, '2024-07-10 21:50:01', '2024-07-10 21:50:01'),
(36, 'Nouveau Monde Graphite', NULL, NULL, 1, 150, 0, 0, 0, 0, 0, NULL, 1, NULL, 0, 0, NULL, 0, NULL, '2024-07-10 21:50:28', '2024-07-10 21:50:28'),
(37, 'Aya Gold & Silver', NULL, NULL, 1, 200, 0, 0, 0, 0, 0, NULL, 1, NULL, 0, 0, NULL, 0, NULL, '2024-07-10 21:51:08', '2024-07-10 21:51:08'),
(38, 'LVL Global Inc.', NULL, NULL, 1, 150, 0, 0, 0, 0, 0, NULL, 1, NULL, 0, 0, NULL, 0, NULL, '2024-07-10 21:51:41', '2024-07-10 21:51:41'),
(39, 'IAMGOLD', NULL, NULL, 1, 500, 0, 0, 0, 0, 0, NULL, 1, NULL, 0, 0, NULL, 0, NULL, '2024-07-10 21:52:42', '2024-07-10 21:52:42'),
(40, 'Endeavour Mining', NULL, NULL, 1, 200, 0, 0, 0, 0, 0, NULL, 1, NULL, 0, 0, NULL, 0, NULL, '2024-07-10 21:53:15', '2024-07-10 21:53:15'),
(41, 'APSM', NULL, NULL, 1, 0, 0, 0, 0, 0, 0, NULL, 1, NULL, 0, 0, NULL, 0, NULL, '2024-07-10 21:53:44', '2024-07-10 21:53:44'),
(42, 'Cepsa Chimie Bécancour Inc', NULL, NULL, 1, 100, 0, 0, 0, 0, 0, NULL, 1, NULL, 0, 0, NULL, 0, NULL, '2024-07-10 21:54:17', '2024-07-10 21:54:17'),
(43, 'Sel Windsor | Mines Seleine', NULL, NULL, 1, 200, 0, 0, 0, 0, 0, NULL, 1, NULL, 0, 0, NULL, 0, NULL, '2024-07-10 21:54:34', '2024-07-10 21:54:34'),
(44, 'Equinox Gold', NULL, NULL, 1, 2000, 0, 0, 0, 0, 0, NULL, 1, NULL, 0, 0, NULL, 0, NULL, '2024-07-10 21:55:02', '2024-07-10 21:55:02'),
(45, 'Doucet Machineries', NULL, NULL, 1, 50, 0, 0, 0, 0, 0, NULL, 0, NULL, 0, 0, NULL, 0, NULL, '2024-07-10 21:55:33', '2024-07-10 21:55:33'),
(46, 'Giant Tire Repair', NULL, NULL, 1, 50, 0, 0, 0, 0, 0, NULL, 1, NULL, 0, 0, NULL, 0, NULL, '2024-07-10 21:56:05', '2024-07-10 21:56:05'),
(47, 'QMM Rio Tinto', NULL, NULL, 1, 50, 0, 0, 0, 0, 0, NULL, 1, NULL, 0, 0, NULL, 0, NULL, '2024-07-10 21:56:34', '2024-07-10 21:56:34'),
(48, 'PH Tech', NULL, NULL, 1, 50, 0, 0, 0, 0, 0, NULL, 1, NULL, 0, 0, NULL, 0, NULL, '2024-07-10 21:56:53', '2024-07-10 21:56:53'),
(49, 'Niobec', NULL, NULL, 1, 550, 0, 0, 0, 0, 0, NULL, 1, NULL, 0, 0, NULL, 0, NULL, '2024-07-10 21:57:13', '2024-07-10 21:57:13'),
(50, 'Groupe Minier Windfall', NULL, NULL, 1, 1000, 0, 0, 0, 0, 0, NULL, 1, NULL, 0, 0, NULL, 0, NULL, '2024-07-10 21:57:37', '2024-07-10 21:57:37'),
(51, 'Alstom', NULL, NULL, 1, 500, 0, 0, 0, 0, 0, NULL, 1, NULL, 0, 0, NULL, 0, NULL, '2024-07-10 21:58:05', '2024-07-10 21:58:05'),
(52, 'Groupe Mecanitec', NULL, NULL, 1, 50, 0, 0, 0, 0, 0, NULL, 1, NULL, 0, 0, NULL, 0, NULL, '2024-07-10 21:58:45', '2024-07-10 21:58:45'),
(53, 'Winsome Resources', NULL, NULL, 1, 150, 0, 0, 0, 0, 0, NULL, 1, NULL, 0, 0, NULL, 0, NULL, '2024-07-10 21:59:05', '2024-07-10 21:59:05'),
(54, 'Groupe Lebel - Pohénégamook', NULL, NULL, 1, 50, 0, 0, 0, 0, 0, NULL, 1, NULL, 0, 0, NULL, 0, NULL, '2024-07-10 21:59:32', '2024-07-10 21:59:32'),
(55, 'LAVO', NULL, NULL, 1, 150, 0, 0, 0, 0, 0, NULL, 1, NULL, 0, 0, NULL, 0, NULL, '2024-07-10 21:59:54', '2024-07-10 21:59:54'),
(56, 'Sayona', NULL, NULL, 1, 1000, 0, 0, 0, 0, 0, NULL, 1, NULL, 0, 0, NULL, 0, NULL, '2024-07-10 22:00:13', '2024-07-10 22:00:13'),
(57, 'MARCO Formation', NULL, NULL, 1, 50, 0, 0, 0, 0, 0, NULL, 1, NULL, 0, 0, NULL, 0, NULL, '2024-07-10 22:00:39', '2024-07-10 22:00:39'),
(58, 'Projet Minier Wasamac | Agnico Eagle', NULL, NULL, 1, 50, 0, 0, 0, 0, 0, NULL, 1, NULL, 0, 0, NULL, 0, NULL, '2024-07-10 22:01:00', '2024-07-10 22:01:00'),
(59, 'INFASCO', NULL, NULL, 1, 500, 0, 0, 0, 0, 0, NULL, 1, NULL, 0, 0, NULL, 0, NULL, '2024-07-10 22:01:27', '2024-07-10 22:01:27'),
(60, 'DroneXperts', NULL, NULL, 1, 50, 0, 0, 0, 0, 0, NULL, 1, NULL, 0, 0, NULL, 0, NULL, '2024-07-10 22:01:58', '2024-07-10 22:01:58'),
(61, 'Techno-Combustion', NULL, NULL, 1, 50, 0, 0, 0, 0, 0, NULL, 1, NULL, 0, 0, NULL, 0, NULL, '2024-07-10 22:02:18', '2024-07-10 22:02:18'),
(62, 'Finkl Steel - Sorel', NULL, NULL, 1, 400, 0, 0, 0, 0, 0, NULL, 1, NULL, 0, 0, NULL, 0, NULL, '2024-07-10 22:02:36', '2024-07-10 22:02:36');

-- --------------------------------------------------------

--
-- Structure de la table `competency`
--

DROP TABLE IF EXISTS `competency`;
CREATE TABLE `competency` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `prefix` varchar(100) NOT NULL,
  `company_id` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `departments`
--

DROP TABLE IF EXISTS `departments`;
CREATE TABLE `departments` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `company_id` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `departments`
--

INSERT INTO `departments` (`id`, `name`, `company_id`, `created_at`, `updated_at`) VALUES
(1, 'Santé-Sécurité', 1, '2024-07-05 03:38:48', '2024-07-15 16:30:35'),
(2, 'Ressources Humaines', 1, '2024-07-05 23:09:20', '2024-07-15 16:31:35'),
(3, 'Mine', 1, '2024-07-05 23:09:36', '2024-07-15 16:32:04'),
(4, 'Maintenance', NULL, '2024-07-05 23:09:53', '2024-07-05 23:09:53'),
(5, 'Services Surface', NULL, '2024-07-05 23:10:13', '2024-07-05 23:10:13'),
(6, 'Entrepôt', NULL, '2024-07-05 23:10:25', '2024-07-05 23:10:25'),
(7, 'Environnement', NULL, '2024-07-05 23:10:37', '2024-07-05 23:10:55'),
(8, 'Human Resources (HR)', NULL, '2024-07-05 23:11:16', '2024-07-05 23:11:16'),
(9, 'Maintenance 2', NULL, '2024-07-05 23:11:32', '2024-07-05 23:11:32'),
(10, 'Production', 1, '2024-07-05 23:11:54', '2024-07-15 16:32:13'),
(11, 'Production', NULL, '2024-07-05 23:12:06', '2024-07-05 23:12:06'),
(12, 'Mécaniciens', NULL, '2024-07-05 23:12:22', '2024-07-05 23:12:22'),
(13, 'Direction', NULL, '2024-07-05 23:12:45', '2024-07-05 23:12:45'),
(14, 'MADA', NULL, '2024-07-05 23:12:57', '2024-07-05 23:12:57');

-- --------------------------------------------------------

--
-- Structure de la table `employers`
--

DROP TABLE IF EXISTS `employers`;
CREATE TABLE `employers` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `company_id` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `employers`
--

INSERT INTO `employers` (`id`, `name`, `company_id`, `created_at`, `updated_at`) VALUES
(1, 'Global Formation Inc.', 1, '2024-07-04 21:18:39', '2024-07-04 21:18:39'),
(3, 'NSC Formation Développement', NULL, '2024-07-04 22:25:14', '2024-07-04 22:25:14'),
(4, 'PCM', NULL, '2024-07-04 22:25:30', '2024-07-04 22:25:30'),
(5, 'Béton Barette', NULL, '2024-07-04 22:26:16', '2024-07-04 22:26:32'),
(6, 'Eldorado', NULL, '2024-07-04 22:26:45', '2024-07-04 22:26:45'),
(7, 'Galaxy Lithium (Canada) Inc', NULL, '2024-07-04 22:27:00', '2024-07-04 22:27:37');

-- --------------------------------------------------------

--
-- Structure de la table `employe_category`
--

DROP TABLE IF EXISTS `employe_category`;
CREATE TABLE `employe_category` (
  `id` int(11) NOT NULL,
  `name` varchar(2552) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `employe_category`
--

INSERT INTO `employe_category` (`id`, `name`, `company_id`, `created_at`, `updated_at`) VALUES
(1, 'Category 1', NULL, '2024-07-05 03:40:24', '2024-07-06 14:10:42'),
(2, 'Category 2', NULL, '2024-07-06 14:10:54', '2024-07-06 14:10:54'),
(3, 'categorie test 27 mars malala', NULL, '2024-07-06 14:11:06', '2024-07-06 14:11:40'),
(4, 'Groupe lebel test', NULL, '2024-07-06 14:11:22', '2024-07-06 14:11:22');

-- --------------------------------------------------------

--
-- Structure de la table `equipements`
--

DROP TABLE IF EXISTS `equipements`;
CREATE TABLE `equipements` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `company_id` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `equipements`
--

INSERT INTO `equipements` (`id`, `name`, `company_id`, `created_at`, `updated_at`) VALUES
(1, 'Equipement 1', 19, '2024-07-16 15:42:40', '2024-07-16 15:42:40'),
(2, 'Equipement 2', 19, '2024-07-16 15:42:40', '2024-07-16 15:42:40'),
(3, 'Chargeuse navette', 21, '2024-07-16 15:42:40', '2024-07-16 15:42:40'),
(4, 'Camion CAT', 21, '2024-07-16 15:42:40', '2024-07-16 15:42:40'),
(5, 'Camion Sandvik', 21, '2024-07-16 15:42:40', '2024-07-16 15:42:40'),
(6, 'Jeep', 21, '2024-07-16 15:42:40', '2024-07-16 15:42:40'),
(7, 'Tracteur', 21, '2024-07-16 15:42:40', '2024-07-16 15:42:40'),
(8, 'Ciseau PLA', 21, '2024-07-16 15:42:40', '2024-07-16 15:42:40'),
(9, 'Boulonneuse', 21, '2024-07-16 15:42:40', '2024-07-16 15:42:40'),
(10, 'Jumbo', 21, '2024-07-16 15:42:40', '2024-07-16 15:42:40'),
(11, 'BlocHoler', 21, '2024-07-16 15:42:40', '2024-07-16 15:42:40'),
(12, 'Pépine rétrocaveuse CAT ', 21, '2024-07-16 15:42:40', '2024-07-16 15:42:40'),
(13, 'Pelle Kubota', 21, '2024-07-16 15:42:40', '2024-07-16 15:42:40'),
(14, 'Boomtruck', 21, '2024-07-16 15:42:40', '2024-07-16 15:42:40'),
(15, 'Téléhandler', 21, '2024-07-16 15:42:40', '2024-07-16 15:42:40'),
(16, 'Loader', 21, '2024-07-16 15:42:40', '2024-07-16 15:42:40'),
(17, 'Manitou', 21, '2024-07-16 15:42:40', '2024-07-16 15:42:40'),
(18, 'Skyjack', 21, '2024-07-16 15:42:40', '2024-07-16 15:42:40'),
(19, 'Nacelle', 21, '2024-07-16 15:42:40', '2024-07-16 15:42:40'),
(20, 'Bétonnière', 21, '2024-07-16 15:42:40', '2024-07-16 15:42:40'),
(21, 'Chariot élévateur', 21, '2024-07-16 15:42:40', '2024-07-16 15:42:40'),
(22, 'PAUS- Explosifs', 21, '2024-07-16 15:42:40', '2024-07-16 15:42:40'),
(23, 'PAUS - Sauvetage minier', 21, '2024-07-16 15:42:40', '2024-07-16 15:42:40'),
(24, 'SPLH', 21, '2024-07-16 15:42:40', '2024-07-16 15:42:40'),
(25, 'Petite pelle Bobcat', 21, '2024-07-16 15:42:40', '2024-07-16 15:42:40'),
(26, 'Equipement 1', 1, '2024-07-16 15:42:40', '2024-07-16 15:42:40'),
(27, 'Equipement 2', 1, '2024-07-16 15:42:40', '2024-07-16 15:42:40');

-- --------------------------------------------------------

--
-- Structure de la table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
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
-- Structure de la table `forms`
--

DROP TABLE IF EXISTS `forms`;
CREATE TABLE `forms` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `category_id` int(11) NOT NULL,
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `presentiel` tinyint(4) NOT NULL DEFAULT 0,
  `training_id` int(11) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `forms`
--

INSERT INTO `forms` (`id`, `name`, `category_id`, `image`, `company_id`, `presentiel`, `training_id`, `created_at`, `updated_at`) VALUES
(1, 'Test 1', 7, NULL, 1, 0, 0, '2024-07-14 03:16:44', '2024-07-14 03:16:44'),
(2, 'Test 2', 7, NULL, 1, 1, 2, '2024-07-14 03:16:44', '2024-08-25 04:31:47'),
(3, 'Test 3', 9, NULL, 1, 0, 0, '2024-07-14 03:16:44', '2024-07-14 03:16:44'),
(4, 'Testts', 7, NULL, 1, 1, 1, '2024-08-21 19:38:34', '2024-08-21 19:59:53'),
(6, 'Test Form all Field', 7, NULL, 1, 1, 4, '2024-08-25 09:51:55', '2024-08-25 09:51:55'),
(7, 'Test Work', 9, NULL, 1, 1, 2, '2024-08-25 14:59:42', '2024-08-25 14:59:42');

-- --------------------------------------------------------

--
-- Structure de la table `form_fields`
--

DROP TABLE IF EXISTS `form_fields`;
CREATE TABLE `form_fields` (
  `id` int(11) NOT NULL,
  `form_id` int(11) NOT NULL,
  `field` varchar(255) NOT NULL,
  `type` int(11) NOT NULL,
  `content` varchar(2048) DEFAULT NULL,
  `order` int(11) NOT NULL,
  `required` tinyint(4) DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `form_fields`
--

INSERT INTO `form_fields` (`id`, `form_id`, `field`, `type`, `content`, `order`, `required`, `created_at`, `updated_at`) VALUES
(1, 1, '', 1, NULL, 1, 0, '2024-08-22 17:55:11', '2024-08-22 17:55:11'),
(2, 2, 'Test Field', 3, NULL, 1, 1, '2024-08-24 19:16:39', '2024-08-24 19:16:39'),
(5, 2, 'Test Fiel 2d', 13, 'Blue 2', 3, 0, '2024-08-25 04:59:31', '2024-08-25 05:13:12'),
(6, 2, 'Test Field 454', 2, NULL, 5, 0, '2024-08-25 06:00:57', '2024-08-25 06:07:13'),
(7, 6, 'Section Title', 1, 'Contenu Section Title', 1, 0, '2024-08-25 09:55:58', '2024-08-25 11:27:38'),
(8, 6, 'Separator', 2, 'Contenu Separator', 2, 0, '2024-08-25 09:55:58', '2024-08-25 11:27:38'),
(9, 6, 'Text', 3, 'Contenu Text', 3, 0, '2024-08-25 09:55:58', '2024-08-25 09:55:58'),
(10, 6, 'Number', 4, 'Contenu Number', 4, 0, '2024-08-25 09:55:58', '2024-08-25 09:55:58'),
(11, 6, 'Choice', 5, 'Number of Childer|One|Two|Three', 5, 0, '2024-08-25 09:55:58', '2024-08-25 12:26:15'),
(12, 6, 'Phone', 6, 'Contenu Phone', 6, 0, '2024-08-25 09:55:58', '2024-08-25 09:55:58'),
(13, 6, 'E-mail', 7, 'Contenu E-mail', 7, 0, '2024-08-25 09:55:58', '2024-08-25 09:55:58'),
(14, 6, 'Checkbox', 8, 'Contenu Checkbox', 8, 0, '2024-08-25 09:55:58', '2024-08-25 09:55:58'),
(15, 6, 'Date', 9, 'Contenu Date', 9, 0, '2024-08-25 09:55:58', '2024-08-25 09:55:58'),
(16, 6, 'Social Security Number', 10, 'Contenu Social Security Number', 10, 0, '2024-08-25 09:55:58', '2024-08-25 09:55:58'),
(17, 6, 'Sub-section Title', 11, 'Contenu Sub-section Title', 11, 0, '2024-08-25 09:55:58', '2024-08-25 09:55:58'),
(18, 6, 'Text (Plain)', 12, 'Contenu Text (Plain)', 12, 0, '2024-08-25 09:55:58', '2024-08-25 09:55:58'),
(19, 6, 'Text (Blue)', 13, 'Contenu Text (Blue)', 13, 0, '2024-08-25 09:55:58', '2024-08-25 09:55:58'),
(20, 6, 'Text (Yellow)', 14, 'Contenu Text (Yellow)', 14, 0, '2024-08-25 09:55:58', '2024-08-25 09:55:58'),
(21, 6, 'Text (Red)', 15, 'Contenu Text (Red)', 15, 0, '2024-08-25 09:55:58', '2024-08-25 09:55:58'),
(22, 6, 'Trainee Signature', 16, 'Contenu Trainee Signature', 16, 0, '2024-08-25 09:55:58', '2024-08-25 09:55:58'),
(23, 6, 'Instructor Signature', 17, 'Contenu Instructor Signature', 17, 0, '2024-08-25 09:55:58', '2024-08-25 09:55:58'),
(24, 6, 'Supervisor Signature', 18, 'Contenu Supervisor Signature', 18, 0, '2024-08-25 09:55:58', '2024-08-25 09:55:58'),
(25, 6, 'Assign to User', 19, 'Contenu Assign to User', 19, 0, '2024-08-25 09:55:58', '2024-08-25 09:55:58'),
(38, 7, 'Test Field Work', 1, 'Test Field Work', 1, 0, '2024-08-25 15:03:13', '2024-08-25 15:03:13'),
(39, 7, 'Test Field Work 2', 19, NULL, 2, 1, '2024-08-25 15:04:02', '2024-08-25 15:04:02');

-- --------------------------------------------------------

--
-- Structure de la table `form_field_types`
--

DROP TABLE IF EXISTS `form_field_types`;
CREATE TABLE `form_field_types` (
  `id` int(11) NOT NULL DEFAULT 0,
  `name` varchar(50) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `form_field_types`
--

INSERT INTO `form_field_types` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'Section Title', '2024-08-24 19:29:49', '2024-08-24 19:29:49'),
(2, 'Separator', '2024-08-24 19:29:49', '2024-08-24 19:29:49'),
(3, 'Text', '2024-08-24 19:38:04', '2024-08-24 19:38:04'),
(4, 'Number', '2024-08-24 19:38:04', '2024-08-24 19:38:04'),
(5, 'Choice', '2024-08-24 19:38:04', '2024-08-24 19:38:04'),
(6, 'Phone', '2024-08-24 19:38:04', '2024-08-24 19:38:04'),
(7, 'E-mail', '2024-08-24 19:38:04', '2024-08-24 19:38:04'),
(8, 'Checkbox', '2024-08-24 19:38:04', '2024-08-24 19:38:04'),
(9, 'Date', '2024-08-24 19:38:04', '2024-08-24 19:38:04'),
(10, 'Social Security Number', '2024-08-24 19:38:04', '2024-08-24 19:38:04'),
(11, 'Sub-section Title', '2024-08-24 19:38:04', '2024-08-24 19:38:04'),
(12, 'Text (Plain)', '2024-08-24 19:38:04', '2024-08-24 19:38:04'),
(13, 'Text (Blue)', '2024-08-24 19:38:04', '2024-08-24 19:38:04'),
(14, 'Text (Yellow)', '2024-08-24 19:38:04', '2024-08-24 19:38:04'),
(15, 'Text (Red)', '2024-08-24 19:38:04', '2024-08-24 19:38:04'),
(16, 'Trainee Signature', '2024-08-24 19:38:04', '2024-08-24 19:38:04'),
(17, 'Instructor Signature', '2024-08-24 19:38:04', '2024-08-24 19:38:04'),
(18, 'Supervisor Signature', '2024-08-24 19:38:04', '2024-08-24 19:38:04'),
(19, 'Assign to User', '2024-08-24 19:38:04', '2024-08-24 19:38:04');

-- --------------------------------------------------------

--
-- Structure de la table `groups`
--

DROP TABLE IF EXISTS `groups`;
CREATE TABLE `groups` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `group_company`
--

DROP TABLE IF EXISTS `group_company`;
CREATE TABLE `group_company` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `group_company`
--

INSERT INTO `group_company` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'Groupe test', '2024-06-24 21:51:34', '2024-07-10 21:24:40'),
(2, 'QMM Rio Tinto', '2024-06-24 22:01:04', '2024-07-10 21:24:53'),
(3, 'Agnico Eagle', '2024-06-26 20:21:05', '2024-07-10 21:25:05'),
(4, 'Eldorado Gold Québec', '2024-07-10 21:25:21', '2024-07-10 21:25:21'),
(6, 'Groupe Lebel', '2024-07-10 21:25:41', '2024-07-10 21:25:41'),
(7, 'Groupe Mecanitec', '2024-07-10 21:25:51', '2024-07-10 21:25:51'),
(8, 'Equinox Gold', '2024-07-10 21:25:59', '2024-07-10 21:25:59'),
(9, 'Groupe Bellemare', '2024-07-10 21:26:08', '2024-07-10 21:26:08');

-- --------------------------------------------------------

--
-- Structure de la table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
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

DROP TABLE IF EXISTS `job_batches`;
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
-- Structure de la table `job_training_group`
--

DROP TABLE IF EXISTS `job_training_group`;
CREATE TABLE `job_training_group` (
  `id` int(11) NOT NULL,
  `name` varchar(64) NOT NULL,
  `description` text DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `prefix` varchar(255) DEFAULT NULL,
  `under_revision` tinyint(4) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `job_training_group`
--

INSERT INTO `job_training_group` (`id`, `name`, `description`, `company_id`, `prefix`, `under_revision`, `created_at`, `updated_at`) VALUES
(1, 'JB 1', 'DESC JB1', 1, 'JB1 PRE', 0, '2024-07-27 08:02:47', '2024-07-27 08:02:47'),
(2, 'JB 2', 'DESC JB2', 1, 'JB2 PRE', 1, '2024-07-27 08:02:47', '2024-07-27 08:02:47');

-- --------------------------------------------------------

--
-- Structure de la table `job_training_selection`
--

DROP TABLE IF EXISTS `job_training_selection`;
CREATE TABLE `job_training_selection` (
  `id` int(11) NOT NULL,
  `job_training_group_id` int(11) NOT NULL,
  `training_id` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `job_training_selection`
--

INSERT INTO `job_training_selection` (`id`, `job_training_group_id`, `training_id`, `created_at`, `updated_at`) VALUES
(3, 2, 3, '2024-07-27 12:10:21', '2024-07-27 12:10:21'),
(10, 1, 7, '2024-07-28 09:41:21', '2024-07-28 09:41:21'),
(12, 1, 5, '2024-07-28 09:44:22', '2024-07-28 09:44:22'),
(13, 1, 1, '2024-08-16 04:53:07', '2024-08-16 04:53:07');

-- --------------------------------------------------------

--
-- Structure de la table `langs`
--

DROP TABLE IF EXISTS `langs`;
CREATE TABLE `langs` (
  `id` int(11) NOT NULL,
  `code` varchar(2) NOT NULL,
  `name` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `langs`
--

INSERT INTO `langs` (`id`, `code`, `name`) VALUES
(1, 'en', 'English'),
(2, 'es', 'Español'),
(3, 'fr', 'Français'),
(4, 'pt', 'Portugais');

-- --------------------------------------------------------

--
-- Structure de la table `locations`
--

DROP TABLE IF EXISTS `locations`;
CREATE TABLE `locations` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `company_id` int(11) DEFAULT NULL,
  `code` varchar(32) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `locations`
--

INSERT INTO `locations` (`id`, `name`, `company_id`, `code`, `created_at`, `updated_at`) VALUES
(1, 'Mine Éléonore', 1, NULL, '2024-07-05 03:41:31', '2024-07-15 16:41:20'),
(2, 'Madagascar', 1, NULL, '2024-07-05 20:17:09', '2024-07-15 16:41:24'),
(3, 'Maurice', NULL, NULL, '2024-07-05 20:17:28', '2024-07-05 20:17:28'),
(4, 'France', NULL, NULL, '2024-07-05 20:17:41', '2024-07-05 20:17:41'),
(5, 'Montréal', NULL, NULL, '2024-07-05 20:17:56', '2024-07-05 21:43:02'),
(6, 'Baie-James', NULL, NULL, '2024-07-05 20:18:16', '2024-07-05 20:18:16'),
(7, 'Usine Ste-Claire', NULL, NULL, '2024-07-05 20:18:31', '2024-07-05 20:18:31'),
(8, 'Saint-Joseph-de-Kamouraska (usine de sciage)', NULL, NULL, '2024-07-05 20:18:52', '2024-07-05 20:18:52'),
(9, 'Madagascar Sud', NULL, NULL, '2024-07-05 20:20:12', '2024-07-05 20:25:39');

-- --------------------------------------------------------

--
-- Structure de la table `menus`
--

DROP TABLE IF EXISTS `menus`;
CREATE TABLE `menus` (
  `id` int(11) NOT NULL,
  `menu_level1` varchar(50) DEFAULT NULL,
  `menu_level2` varchar(50) DEFAULT NULL,
  `menu_level3` varchar(50) DEFAULT NULL,
  `position` enum('LEFT','TOP') NOT NULL DEFAULT 'LEFT',
  `number` tinyint(4) NOT NULL DEFAULT 0,
  `icon` varchar(50) DEFAULT NULL,
  `link` varchar(255) DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `menus`
--

INSERT INTO `menus` (`id`, `menu_level1`, `menu_level2`, `menu_level3`, `position`, `number`, `icon`, `link`, `status`, `created_at`, `updated_at`) VALUES
(1, 'home', '', '', 'LEFT', 1, 'solar:home-line-duotone', '/{locale}/admin/home', 1, '2024-07-11 03:44:00', '2024-07-11 03:44:00'),
(2, 'meeting', '', '', 'LEFT', 2, 'fluent:meet-now-16-regular', '/{locale}/meeting', 1, '2024-07-11 03:44:00', '2024-07-11 03:44:00'),
(3, 'tm', '', '', 'LEFT', 3, 'solar:database-line-duotone', '/{locale}/tm', 1, '2024-07-11 03:44:00', '2024-07-11 03:44:00'),
(4, 'trainings', 'training_catalogue', '', 'LEFT', 5, 'solar:book-line-duotone', '/{locale}/trainings/training_catalogue', 1, '2024-07-11 03:44:00', '2024-07-11 03:44:00'),
(5, 'trainings', 'live_reading', '', 'LEFT', 5, 'ri:book-read-line', '/{locale}/trainings/live_reading', 1, '2024-07-11 03:44:00', '2024-07-11 03:44:00'),
(6, 'trainings', 'assign_trainings', 'assign_presentiel_training_to_one_or_more_users', 'LEFT', 6, 'fluent:book-compass-20-regular', '/{locale}/presentiel', 1, '2024-07-11 03:44:00', '2024-08-28 17:00:33'),
(7, 'trainings', 'assign_trainings', 'lms_training_to_one_user', 'LEFT', 7, 'fluent:book-compass-20-regular', '/{locale}/trainings/assign_trainings/lms_training_to_one_user', 1, '2024-07-11 03:44:00', '2024-07-11 03:44:00'),
(8, 'trainings', 'assign_trainings', 'lms_training_to_a_batch_of_users', 'LEFT', 8, 'fluent:book-compass-20-regular', '/{locale}/trainings/assign_trainings/lms_training_to_a_batch_of_users', 1, '2024-07-11 03:44:00', '2024-07-11 03:44:00'),
(9, 'trainings', 'assign_trainings', 'expired_trainings', 'LEFT', 9, 'fluent:book-compass-20-regular', '/{locale}/trainings/assign_trainings/expired_trainings', 1, '2024-07-11 03:44:00', '2024-07-11 03:44:00'),
(10, 'trainings', 'training_management', 'list_of_trainers', 'LEFT', 10, 'solar:book-bookmark-minimalistic-outline', '/{locale}/trainer', 1, '2024-07-11 03:44:00', '2024-07-25 15:43:45'),
(11, 'trainings', 'training_management', 'categorie_of_training', 'LEFT', 11, 'solar:book-bookmark-minimalistic-outline', '/{locale}/training-category', 1, '2024-07-11 03:44:00', '2024-07-26 17:46:30'),
(12, 'trainings', 'training_management', 'training_cost_types', 'LEFT', 12, 'solar:book-bookmark-minimalistic-outline', '/{locale}/training-cost-type', 1, '2024-07-11 03:44:00', '2024-07-26 18:18:45'),
(13, 'trainings', 'training_management', 'training_levels', 'LEFT', 13, 'solar:book-bookmark-minimalistic-outline', '/{locale}/training-level', 1, '2024-07-11 03:44:00', '2024-07-27 05:20:01'),
(14, 'trainings', 'training_management', 'job_itinerary', 'LEFT', 14, 'solar:book-bookmark-minimalistic-outline', '/{locale}/job-training', 1, '2024-07-11 03:44:00', '2024-07-27 12:19:40'),
(15, 'trainings', 'training_management', 'view_edit_training', 'LEFT', 15, 'solar:book-bookmark-minimalistic-outline', '/{locale}/training', 1, '2024-07-11 03:44:00', '2024-07-13 05:42:45'),
(16, 'trainings', 'training_management', 'training_requests', 'LEFT', 16, 'solar:book-bookmark-minimalistic-outline', '/{locale}/training-demand', 1, '2024-07-11 03:44:00', '2024-08-27 17:23:13'),
(17, 'trainings', 'training_management', 'list_of_modules', 'LEFT', 17, 'solar:book-bookmark-minimalistic-outline', '/{locale}/trainings/training_management/list_of_modules', 1, '2024-07-11 03:44:00', '2024-07-11 03:44:00'),
(18, 'trainings', 'training_management', 'group_trainings', 'LEFT', 18, 'solar:book-bookmark-minimalistic-outline', '/{locale}/trainings/training_management/group_trainings', 1, '2024-07-11 03:44:00', '2024-07-11 03:44:00'),
(19, 'trainings', 'training_management', 'equipment', 'LEFT', 19, 'solar:book-bookmark-minimalistic-outline', '/{locale}/trainings/training_management/equipment', 1, '2024-07-11 03:44:00', '2024-07-11 03:44:00'),
(20, 'trainings', 'training_management', 'user_groups', 'LEFT', 20, 'solar:book-bookmark-minimalistic-outline', '/{locale}/trainings/training_management/user_groups', 1, '2024-07-11 03:44:00', '2024-07-11 03:44:00'),
(21, 'trainings', 'training_management', 'dashboard', 'LEFT', 21, 'solar:book-bookmark-minimalistic-outline', '/{locale}/trainings/training_management/dashboard', 1, '2024-07-11 03:44:00', '2024-07-11 03:44:00'),
(22, 'trainings', 'result_and_training_follow_up', '', 'LEFT', 22, 'basil:book-check-outline', '/{locale}/trainings/result_and_training_follow_up', 1, '2024-07-11 03:44:00', '2024-07-11 03:44:00'),
(23, 'trainings', 'training_purchase', '', 'LEFT', 23, 'vaadin:book-dollar', '/{locale}/trainings/training_purchase', 1, '2024-07-11 03:44:00', '2024-07-11 03:44:00'),
(24, 'calendar', '', '', 'LEFT', 24, 'solar:calendar-line-duotone', '/{locale}/calendar', 1, '2024-07-11 03:44:00', '2024-07-11 03:44:00'),
(25, 'management', 'clasify_and_organise', 'employers', 'LEFT', 25, 'eos-icons:cluster-management-outlined', '/{locale}/management/clasify_and_organise/employers', 1, '2024-07-11 03:44:00', '2024-07-11 03:44:00'),
(26, 'management', 'clasify_and_organise', 'location_division', 'LEFT', 26, 'eos-icons:cluster-management-outlined', '/{locale}/management/clasify_and_organise/location_division', 1, '2024-07-11 03:44:00', '2024-07-11 03:44:00'),
(27, 'management', 'clasify_and_organise', 'training_locations', 'LEFT', 27, 'eos-icons:cluster-management-outlined', '/{locale}/management/clasify_and_organise/training_locations', 1, '2024-07-11 03:44:00', '2024-07-11 03:44:00'),
(28, 'management', 'clasify_and_organise', 'departments', 'LEFT', 28, 'eos-icons:cluster-management-outlined', '/{locale}/management/clasify_and_organise/departments', 1, '2024-07-11 03:44:00', '2024-07-11 03:44:00'),
(29, 'management', 'clasify_and_organise', 'sub_departments', 'LEFT', 29, 'eos-icons:cluster-management-outlined', '/{locale}/management/clasify_and_organise/sub_departments', 1, '2024-07-11 03:44:00', '2024-07-11 03:44:00'),
(30, 'management', 'clasify_and_organise', 'sub_postes', 'LEFT', 30, 'eos-icons:cluster-management-outlined', '/{locale}/management/clasify_and_organise/sub_postes', 1, '2024-07-11 03:44:00', '2024-07-11 03:44:00'),
(31, 'management', 'clasify_and_organise', 'jobs', 'LEFT', 31, 'eos-icons:cluster-management-outlined', '/{locale}/management/clasify_and_organise/jobs', 1, '2024-07-11 03:44:00', '2024-07-11 03:44:00'),
(32, 'management', 'clasify_and_organise', 'sections', 'LEFT', 32, 'eos-icons:cluster-management-outlined', '/{locale}/management/clasify_and_organise/sections', 1, '2024-07-11 03:44:00', '2024-07-11 03:44:00'),
(33, 'management', 'clasify_and_organise', 'teams', 'LEFT', 33, 'eos-icons:cluster-management-outlined', '/{locale}/management/clasify_and_organise/teams', 1, '2024-07-11 03:44:00', '2024-07-11 03:44:00'),
(34, 'management', 'clasify_and_organise', 'employee_categories', 'LEFT', 34, 'eos-icons:cluster-management-outlined', '/{locale}/management/clasify_and_organise/employee_categories', 1, '2024-07-11 03:44:00', '2024-07-11 03:44:00'),
(35, 'management', 'clasify_and_organise', 'place_of_birth', 'LEFT', 35, 'eos-icons:cluster-management-outlined', '/{locale}/management/clasify_and_organise/place_of_birth', 1, '2024-07-11 03:44:00', '2024-07-11 03:44:00'),
(36, 'management', 'clasify_and_organise', 'port_of_registry', 'LEFT', 36, 'eos-icons:cluster-management-outlined', '/{locale}/management/clasify_and_organise/port_of_registry', 1, '2024-07-11 03:44:00', '2024-07-11 03:44:00'),
(37, 'management', 'clasify_and_organise', 'information', 'LEFT', 37, 'eos-icons:cluster-management-outlined', '/{locale}/management/clasify_and_organise/information', 1, '2024-07-11 03:44:00', '2024-07-11 03:44:00'),
(38, 'management', 'clasify_and_organise', 'paelo_upd', 'LEFT', 38, 'eos-icons:cluster-management-outlined', '/{locale}/management/clasify_and_organise/paelo_upd', 1, '2024-07-11 03:44:00', '2024-07-12 03:26:55'),
(39, 'management', 'users', 'user_profiles', 'LEFT', 39, 'majesticons:users-line', '/{locale}/management/users/list/0', 1, '2024-07-11 03:44:00', '2024-07-11 03:44:00'),
(40, 'management', 'users', 'temporary_user_profiles', 'LEFT', 40, 'majesticons:users-line', '/{locale}/management/users/list/1', 1, '2024-07-11 03:44:00', '2024-07-11 03:44:00'),
(41, 'management', 'my_trainees', '', 'LEFT', 41, 'healthicons:i-training-class-outline', '/{locale}/management/my_trainees', 1, '2024-07-11 03:44:00', '2024-07-11 03:44:00'),
(42, 'management', 'competency_cards', 'competency_cards', 'LEFT', 42, 'solar:card-line-duotone', '/{locale}/management/competency_cards/competency_cards', 1, '2024-07-11 03:44:00', '2024-07-11 03:44:00'),
(43, 'management', 'competency_cards', 'competency_card_requests', 'LEFT', 43, 'solar:card-line-duotone', '/{locale}/management/competency_cards/competency_card_requests', 1, '2024-07-11 03:44:00', '2024-07-11 03:44:00'),
(44, 'management', 'competency_cards', 'contractor_inventory_consultation', 'LEFT', 44, 'solar:card-line-duotone', '/{locale}/management/competency_cards/contractor_inventory_consultation', 1, '2024-07-11 03:44:00', '2024-07-11 03:44:00'),
(45, 'management', 'requisitions', 'requisition_of_employee_with_competency', 'LEFT', 45, 'pajamas:issue-type-requirements', '/{locale}/management/requisitions/requisition_of_employee_with_competency', 1, '2024-07-11 03:44:00', '2024-07-11 03:44:00'),
(46, 'management', 'non_conform_h_s_inspection_report', '', 'LEFT', 46, 'mdi:user-badge-outline', '/{locale}/management/non_conform_h_s_inspection_report', 1, '2024-07-11 03:44:00', '2024-07-11 03:44:00'),
(47, 'management', 'job_statements', '', 'LEFT', 47, 'hugeicons:new-job', '/{locale}/management/job_statements', 1, '2024-07-11 03:44:00', '2024-07-11 03:44:00'),
(48, 'management', 'statistics_and_training_reports', '', 'LEFT', 48, 'akar-icons:statistic-up', '/{locale}/management/statistics_and_training_reports', 1, '2024-07-11 03:44:00', '2024-07-11 03:44:00'),
(49, 'management', 'preferences', '', 'LEFT', 49, 'healthicons:ui-preferences-outline', '/{locale}/management/preferences', 1, '2024-07-11 03:44:00', '2024-07-11 03:44:00'),
(50, 'management', 'notifications', '', 'LEFT', 50, 'solar:notification-unread-line-duotone', '/{locale}/management/notifications', 1, '2024-07-11 03:44:00', '2024-07-11 03:44:00'),
(51, 'management', 'proof_of_success', '', 'LEFT', 51, 'icon-park-outline:doc-success', '/{locale}/management/proof_of_success', 1, '2024-07-11 03:44:00', '2024-07-11 03:44:00'),
(52, 'management', 'logs', '', 'LEFT', 52, 'hugeicons:identification', '/{locale}/management/logs', 1, '2024-07-11 03:44:00', '2024-07-11 03:44:00'),
(53, 'management', 'evaluation_forms', '', 'LEFT', 53, 'hugeicons:chart-evaluation', '/{locale}/management/evaluation_forms', 1, '2024-07-11 03:44:00', '2024-07-11 03:44:00'),
(54, 'management', 'purchase_history', '', 'LEFT', 54, 'carbon:purchase', '/{locale}/management/purchase_history', 1, '2024-07-11 03:44:00', '2024-07-11 03:44:00'),
(55, 'management', 'import_users_from_excel', '', 'LEFT', 55, 'hugeicons:database-import', '/{locale}/management/import_users_from_excel', 1, '2024-07-11 03:44:00', '2024-07-11 03:44:00'),
(56, 'management', 'procedure_management', '', 'LEFT', 56, 'eos-icons:content-lifecycle-management', '/{locale}/management/procedure_management', 1, '2024-07-11 03:44:00', '2024-07-11 03:44:00'),
(57, 'logout', '', '', 'TOP', 57, 'solar:logout-2-line-duotone', '/{locale}/logout', 1, '2024-07-11 03:44:00', '2024-07-11 03:44:00'),
(58, 'change_password', '', '', 'TOP', 58, 'solar:lock-line-duotone', '/{locale}/change_password', 1, '2024-07-11 03:44:00', '2024-07-11 03:44:00'),
(59, 'change_security_question', '', '', 'TOP', 59, 'icon-park-outline:message-security', '/{locale}/change_security_question', 1, '2024-07-11 03:44:00', '2024-07-11 03:44:00'),
(60, 'my_qr_code', '', '', 'TOP', 60, 'ic:baseline-qrcode', '/{locale}/my_qr_code', 1, '2024-07-11 03:44:00', '2024-07-11 03:44:00'),
(61, 'info', '', '', 'TOP', 61, 'solar:info-circle-line-duotone', '/{locale}/info', 1, '2024-07-11 03:44:00', '2024-07-11 03:44:00'),
(62, 'paelo_upd', '', '', 'TOP', 62, 'clarity:update-line', '/{locale}/update', 1, '2024-07-11 03:44:00', '2024-07-11 03:44:00'),
(63, 'companies', '', '', 'LEFT', 3, 'mdi:company', '/{locale}/admin/companies', 1, '2024-07-11 03:44:00', '2024-07-11 03:44:00'),
(64, 'groups', '', '', 'LEFT', 3, 'clarity:group-line', '/{locale}/groups', 1, '2024-07-11 03:44:00', '2024-07-11 03:44:00'),
(65, 'categories', '', '', 'LEFT', 3, 'material-symbols-light:category-outline', '/{locale}/categories', 1, '2024-07-11 03:44:00', '2024-07-11 03:44:00'),
(66, 'statistiques', 'users_statistiques', '', 'LEFT', 3, 'solar:pie-chart-line-duotone', '/{locale}/statistiques/users_statistiques', 1, '2024-07-11 03:44:00', '2024-07-11 03:44:00'),
(67, 'statistiques', 'trainings_statistics', '', 'LEFT', 3, 'solar:pie-chart-line-duotone', '/{locale}/statistiques/trainings_statistics', 1, '2024-07-11 03:44:00', '2024-07-11 03:44:00'),
(68, 'management', 'users', '', 'LEFT', 56, 'majesticons:users-line', '/{locale}/management/users/list', 1, '2024-07-11 03:44:00', '2024-07-11 03:44:00'),
(69, 'management', 'view_edit_training', '', 'LEFT', 56, 'eos-icons:cluster-management-outlined', '/{locale}/training', 1, '2024-07-11 03:44:00', '2024-07-13 05:43:37'),
(70, 'management', 'list_of_modules', '', 'LEFT', 56, 'mdi-light:view-module', '/{locale}/management/list_of_modules', 1, '2024-07-11 03:44:00', '2024-07-11 03:44:00'),
(71, 'management', 'statistics_and_training_reports', '', 'LEFT', 56, 'akar-icons:statistic-up', '/{locale}/management/statistics_and_training_reports', 1, '2024-07-11 03:44:00', '2024-07-11 03:44:00'),
(72, 'management', 'change_password', '', 'LEFT', 56, 'teenyicons:password-outline', '/{locale}/management/change_password', 1, '2024-07-11 03:44:00', '2024-07-11 03:44:00'),
(73, 'management', 'structure', '', 'LEFT', 56, 'eos-icons:cluster-management-outlined', '/{locale}/management/structure', 1, '2024-07-11 03:44:00', '2024-07-11 03:44:00'),
(74, 'settings', 'preferences', '', 'LEFT', 56, 'hugeicons:preference-vertical', '/{locale}/settings/preferences', 1, '2024-07-11 03:44:00', '2024-07-11 03:44:00'),
(75, 'settings', 'roles', '', 'LEFT', 56, 'mdi:user-access-control', '/{locale}/settings/roles', 1, '2024-07-11 03:44:00', '2024-07-11 03:44:00'),
(76, 'settings', 'permissions', '', 'LEFT', 56, 'carbon:user-access-locked', '/{locale}/settings/permissions', 1, '2024-07-11 03:44:00', '2024-07-11 03:44:00'),
(77, 'settings', 'assignment', '', 'LEFT', 56, 'clarity:assign-user-line', '/{locale}/settings/assignment', 1, '2024-07-11 03:44:00', '2024-07-11 03:44:00'),
(78, 'settings', 'routes', '', 'LEFT', 56, 'lucide:list-end', '/{locale}/settings/routes', 1, '2024-07-11 03:44:00', '2024-07-11 03:44:00'),
(79, 'settings', 'white_list_ips', '', 'LEFT', 56, 'jam:task-list', '/{locale}/settings/white_list_ips', 1, '2024-07-11 03:44:00', '2024-07-11 03:44:00'),
(80, 'settings', 'logo', '', 'LEFT', 56, 'material-symbols:image-outline', '/{locale}/settings/logo', 1, '2024-07-11 03:44:00', '2024-07-11 03:44:00'),
(81, 'settings', 'import_users_from_excel', '', 'LEFT', 56, 'hugeicons:database-import', '/{locale}/settings/import_users_from_excel', 1, '2024-07-11 03:44:00', '2024-07-11 03:44:00'),
(83, 'trainings', 'trainings', 'online_training_and_evaluation', 'LEFT', 4, 'healthicons:i-training-class-outline', '/{locale}/trainings/trainings/category_1', 1, '2024-07-11 03:44:00', '2024-07-11 03:44:00'),
(84, 'trainings', 'trainings', 'online_reading_procedures', 'LEFT', 4, 'ant-design:delivered-procedure-outlined', '/{locale}/trainings/trainings/category_2', 1, '2024-07-11 03:44:00', '2024-07-11 03:44:00'),
(85, 'trainings', 'trainings', 'interactive_apprentice_booklet', 'LEFT', 4, 'lucide:notebook', '/{locale}/trainings/trainings/category_3', 1, '2024-07-11 03:44:00', '2024-07-11 03:44:00'),
(86, 'trainings', 'trainings', 'inspection_of_equipment_in_3d', 'LEFT', 4, 'tdesign:map-3d', '/{locale}/trainings/trainings/category_4', 1, '2024-07-11 03:44:00', '2024-07-11 03:44:00'),
(87, 'trainings', 'trainings', 'video_library', 'LEFT', 4, 'icon-park-outline:video', '/{locale}/trainings/trainings/category_5', 1, '2024-07-11 03:44:00', '2024-07-11 03:44:00'),
(88, 'trainings', 'trainings', 'lockout_sheets', 'LEFT', 4, 'clarity:form-line', '/{locale}/trainings/trainings/category_6', 1, '2024-07-11 03:44:00', '2024-07-11 03:44:00'),
(89, 'trainings', 'trainings', 'form', 'LEFT', 4, 'fluent:notepad-edit-16-regular', '/{locale}/trainings/trainings/category_7', 1, '2024-07-11 03:44:00', '2024-07-11 03:44:00'),
(90, 'trainings', 'trainings', 'reports', 'LEFT', 4, 'mdi:report-multiple', '/{locale}/trainings/trainings/category_8', 1, '2024-07-11 03:44:00', '2024-07-11 03:44:00'),
(91, 'trainings', 'trainings', 'work_card', 'LEFT', 4, 'entypo:v-card', '/{locale}/trainings/trainings/category_9', 1, '2024-07-11 03:44:00', '2024-07-11 03:44:00'),
(92, 'trainings', 'trainings', 'daily_goals', 'LEFT', 4, 'octicon:goal-16', '/{locale}/trainings/trainings/category_10', 1, '2024-07-11 03:44:00', '2024-07-11 03:44:00'),
(93, 'trainings', 'trainings', 'interactive_survey', 'LEFT', 4, 'fluent-mdl2:survey-questions', '/{locale}/trainings/trainings/category_11', 1, '2024-07-11 03:44:00', '2024-07-11 03:44:00'),
(94, 'trainings', 'trainings', 'personal_survey', 'LEFT', 4, 'wpf:survey', '/{locale}/trainings/trainings/category_12', 1, '2024-07-11 03:44:00', '2024-07-11 03:44:00');

-- --------------------------------------------------------

--
-- Structure de la table `menus_access`
--

DROP TABLE IF EXISTS `menus_access`;
CREATE TABLE `menus_access` (
  `id` int(11) NOT NULL,
  `super_trainer` varchar(10) DEFAULT NULL,
  `trainer` varchar(10) DEFAULT NULL,
  `supervisor` varchar(10) DEFAULT NULL,
  `contractor_responsible` varchar(10) DEFAULT NULL,
  `instructor` varchar(10) DEFAULT NULL,
  `trainee` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `menus_access`
--

INSERT INTO `menus_access` (`id`, `super_trainer`, `trainer`, `supervisor`, `contractor_responsible`, `instructor`, `trainee`) VALUES
(1, 'OUI', 'OUI', 'OUI', 'OUI', 'OUI', 'OUI'),
(2, 'OUI', 'OUI', 'OUI', 'OUI', 'OUI', 'OUI'),
(3, 'OUI', 'OUI', '', 'OUI', 'OUI', ''),
(4, 'OUI', 'OUI', 'OUI', '', 'OUI', 'OUI'),
(5, 'OUI', 'OUI', 'OUI', '', 'OUI', ''),
(6, 'OUI', 'OUI', '', '', '', ''),
(7, 'OUI', 'OUI', '', '', '', ''),
(8, 'OUI', 'OUI', '', '', '', ''),
(9, 'OUI', '', '', '', '', ''),
(10, 'OUI', 'OUI', '', '', '', ''),
(11, 'OUI', 'OUI', '', '', '', ''),
(12, 'OUI', '', '', '', '', ''),
(13, 'OUI', '', '', '', '', ''),
(14, 'OUI', 'OUI', '', '', '', ''),
(15, 'OUI', 'OUI', '', '', '', ''),
(16, 'OUI', 'OUI', '', '', '', ''),
(17, 'OUI', '', '', '', '', ''),
(18, 'OUI', 'OUI', '', '', '', ''),
(19, 'OUI', '', '', '', '', ''),
(20, 'OUI', 'OUI', '', '', '', ''),
(21, 'OUI', 'OUI', 'OUI', 'OUI', '', ''),
(22, 'OUI', 'OUI', 'OUI', 'OUI', '', ''),
(23, 'OUI', 'OUI', 'OUI', '', '', ''),
(24, 'OUI', 'OUI', 'OUI', 'OUI', 'OUI', 'OUI'),
(25, 'OUI', '', '', '', '', ''),
(26, 'OUI', '', '', '', '', ''),
(27, 'OUI', '', '', '', '', ''),
(28, 'OUI', '', '', '', '', ''),
(29, 'OUI', '', '', '', '', ''),
(30, 'OUI', '', '', '', '', ''),
(31, 'OUI', '', '', '', '', ''),
(32, 'OUI', '', '', '', '', ''),
(33, 'OUI', '', '', '', '', ''),
(34, 'OUI', '', '', '', '', ''),
(35, 'OUI', '', '', '', '', ''),
(36, 'OUI', '', '', '', '', ''),
(37, 'OUI', '', '', '', '', ''),
(38, 'OUI', '', '', '', '', ''),
(39, 'OUI', 'OUI', 'OUI', '', '', ''),
(40, 'OUI', 'OUI', '', '', '', ''),
(41, 'OUI', 'OUI', 'OUI', '', 'OUI', ''),
(42, 'OUI', 'OUI', 'OUI', 'OUI', '', ''),
(43, 'OUI', 'OUI', 'OUI', 'OUI', '', ''),
(44, 'OUI', '', '', 'OUI', '', ''),
(45, 'OUI', 'OUI', 'OUI', 'OUI', '', ''),
(46, 'OUI', 'OUI', 'OUI', '', '', ''),
(47, 'OUI', '', '', '', '', ''),
(48, 'OUI', 'OUI', 'OUI', '', '', ''),
(49, 'OUI', '', '', '', '', ''),
(50, 'OUI', '', '', '', '', ''),
(51, 'OUI', '', '', '', '', ''),
(52, 'OUI', '', '', '', '', ''),
(53, 'OUI', 'OUI', '', '', '', ''),
(54, 'OUI', '', '', '', '', ''),
(55, 'OUI', '', '', '', '', ''),
(56, 'OUI', '', '', '', '', ''),
(57, 'OUI', 'OUI', 'OUI', 'OUI', 'OUI', 'OUI'),
(58, 'OUI', 'OUI', 'OUI', 'OUI', 'OUI', 'OUI'),
(59, 'OUI', 'OUI', 'OUI', 'OUI', 'OUI', 'OUI'),
(60, 'OUI', 'OUI', 'OUI', 'OUI', 'OUI', 'OUI'),
(61, 'OUI', 'OUI', 'OUI', 'OUI', 'OUI', 'OUI'),
(62, 'OUI', '', '', 'OUI', '', '');

-- --------------------------------------------------------

--
-- Structure de la table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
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
(3, '0001_01_01_000002_create_jobs_table', 1);

-- --------------------------------------------------------

--
-- Structure de la table `modules`
--

DROP TABLE IF EXISTS `modules`;
CREATE TABLE `modules` (
  `id` int(11) NOT NULL,
  `name` varchar(180) NOT NULL,
  `type` varchar(100) DEFAULT NULL,
  `category_id` int(11) NOT NULL,
  `prefix` varchar(50) DEFAULT NULL,
  `rev` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `paid` tinyint(4) NOT NULL DEFAULT 0,
  `is_immutable` tinyint(1) NOT NULL DEFAULT 0,
  `scorm_quiz` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `modules`
--

INSERT INTO `modules` (`id`, `name`, `type`, `category_id`, `prefix`, `rev`, `company_id`, `paid`, `is_immutable`, `scorm_quiz`, `created_at`, `updated_at`) VALUES
(1, 'Test Module', 'Theory / Exercises', 1, 'Test', 1, 1, 0, 0, 0, '2024-07-18 15:21:43', '2024-07-22 17:10:25'),
(5, 'Module 4', 'Theory / Exercises', 1, NULL, NULL, 1, 0, 0, 0, '2024-07-18 20:02:01', '2024-07-18 20:02:01'),
(6, 'Dev', 'Exam', 1, NULL, NULL, 1, 0, 0, 1, '2024-07-18 20:36:31', '2024-07-18 20:36:31'),
(8, 'Module 5', 'Exam', 1, 'Test', 1, 1, 0, 0, 1, '2024-07-19 17:14:15', '2024-07-20 06:10:37'),
(9, 'Module 6', 'Exam', 1, 'Test', 1, 1, 0, 0, 1, '2024-07-19 17:14:15', '2024-07-20 06:10:31'),
(10, 'Module 7', 'Exam', 1, 'Test', 1, 1, 0, 0, 1, '2024-07-19 17:14:15', '2024-07-20 06:10:23'),
(11, 'Module 6', 'Theory / Exercises', 1, 'Test', 1, 1, 0, 0, 1, '2024-07-19 17:14:15', '2024-07-20 06:10:18'),
(12, 'Module 7', 'Exam', 1, 'Test', 1, 1, 0, 0, 1, '2024-07-19 17:14:15', '2024-07-20 06:10:26'),
(13, 'Module 8', 'Theory / Exercises', 1, 'Test', 1, 1, 0, 0, 1, '2024-07-19 17:14:15', '2024-07-20 06:10:16'),
(14, 'Module 9', 'Theory / Exercises', 1, 'Test', 1, 1, 0, 0, 1, '2024-07-19 17:14:15', '2024-07-20 06:10:14'),
(17, 'Test PRocedure 2', 'Field does not apply', 2, NULL, NULL, 1, 0, 0, 0, '2024-08-21 17:15:39', '2024-08-21 17:15:39');

-- --------------------------------------------------------

--
-- Structure de la table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `place_of_birth`
--

DROP TABLE IF EXISTS `place_of_birth`;
CREATE TABLE `place_of_birth` (
  `id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `place_of_birth`
--

INSERT INTO `place_of_birth` (`id`, `name`, `company_id`, `created_at`, `updated_at`) VALUES
(1, 'Madagascar - Antananarivo', 19, '2024-07-05 03:42:12', '2024-07-05 03:42:12'),
(2, 'Canada - Quebec', 19, '2024-07-05 03:42:12', '2024-07-05 03:42:12'),
(3, 'Local - Eastmain', 24, '2024-07-05 03:42:12', '2024-07-05 03:42:12'),
(4, 'Provincial', 24, '2024-07-05 03:42:12', '2024-07-05 03:42:12'),
(5, 'Canada', 24, '2024-07-05 03:42:12', '2024-07-05 03:42:12'),
(6, 'International', 24, '2024-07-05 03:42:12', '2024-07-05 03:42:12'),
(7, 'Local - Autres communautés Cries', 24, '2024-07-05 03:42:12', '2024-07-05 03:42:12'),
(8, 'Local - Communautés Eeyou Itchee', 24, '2024-07-05 03:42:12', '2024-07-05 03:42:12'),
(9, 'lieu de naissance test 27 mars malala', 19, '2024-07-05 03:42:12', '2024-07-05 03:42:12'),
(10, 'Québec', 20, '2024-07-05 03:42:12', '2024-07-05 03:42:12'),
(11, 'naissance aout', 19, '2024-07-05 03:42:12', '2024-07-05 03:42:12');

-- --------------------------------------------------------

--
-- Structure de la table `platforms`
--

DROP TABLE IF EXISTS `platforms`;
CREATE TABLE `platforms` (
  `id` int(11) NOT NULL,
  `type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `platforms`
--

INSERT INTO `platforms` (`id`, `type`, `created_at`, `updated_at`) VALUES
(1, 'LMS', '2024-07-13 09:50:53', '2024-07-13 09:50:53'),
(2, 'External / Presentiel', '2024-07-13 09:50:53', '2024-07-13 09:50:53'),
(3, 'Virtual Online Classroom', '2024-07-13 09:50:53', '2024-07-13 09:50:53'),
(4, 'LMS and TH/PR trainer', '2024-07-13 09:50:53', '2024-07-13 09:50:53');

-- --------------------------------------------------------

--
-- Structure de la table `port_attach`
--

DROP TABLE IF EXISTS `port_attach`;
CREATE TABLE `port_attach` (
  `id` int(11) NOT NULL,
  `port_name` varchar(255) NOT NULL,
  `company_id` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `port_attach`
--

INSERT INTO `port_attach` (`id`, `port_name`, `company_id`, `created_at`, `updated_at`) VALUES
(1, 'Port d\'attache démo Paélo1', 1, '2024-07-06 15:33:10', '2024-07-06 15:34:12');

-- --------------------------------------------------------

--
-- Structure de la table `presentiel`
--

DROP TABLE IF EXISTS `presentiel`;
CREATE TABLE `presentiel` (
  `id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `training_id` int(11) NOT NULL,
  `cost` decimal(10,2) NOT NULL DEFAULT 0.00,
  `duration` int(11) NOT NULL DEFAULT 0,
  `start_date` date NOT NULL,
  `end_date` date DEFAULT NULL,
  `trainees` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `trainer_id` int(11) NOT NULL DEFAULT 0,
  `documents` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'a:0:{}',
  `training_demand_id` int(11) NOT NULL DEFAULT 0,
  `reccuring_calendar` tinyint(1) NOT NULL DEFAULT 0,
  `training_location_id` int(11) DEFAULT NULL,
  `time_start` time DEFAULT NULL,
  `time_stop` time DEFAULT NULL,
  `completed` tinyint(4) NOT NULL DEFAULT 0,
  `followup` tinyint(1) NOT NULL DEFAULT 1,
  `comments` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '\'\'',
  `is_grantable` tinyint(1) NOT NULL DEFAULT 0,
  `cost_redistribution` tinyint(1) NOT NULL DEFAULT 0,
  `training_category_id` int(11) NOT NULL DEFAULT 0,
  `migration_id` int(11) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `presentiel`
--

INSERT INTO `presentiel` (`id`, `company_id`, `training_id`, `cost`, `duration`, `start_date`, `end_date`, `trainees`, `trainer_id`, `documents`, `training_demand_id`, `reccuring_calendar`, `training_location_id`, `time_start`, `time_stop`, `completed`, `followup`, `comments`, `is_grantable`, `cost_redistribution`, `training_category_id`, `migration_id`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 10.00, 10, '2024-08-15', '2024-08-22', 'a:1:{i:0;i:1;}', 5, 'a:0:{}', 1, 1, 1, '22:27:48', '18:32:48', 0, 1, '\'\'', 0, 0, 0, 0, '2024-08-27 15:29:17', '2024-09-04 03:25:02'),
(2, 1, 2, 10.00, 10, '2024-08-15', '2024-08-22', 'a:2:{i:0;i:1;i:1;i:2;}', 5, 'a:0:{}', 1, 1, 2, '22:27:48', '18:32:48', 0, 1, '\'\'', 0, 0, 0, 0, '2024-08-27 15:29:17', '2024-08-29 16:39:57'),
(3, 1, 3, 10.00, 100, '2024-08-15', '2024-08-22', 'a:0:{}', 2, 'a:0:{}', 1, 1, 3, '22:27:48', '18:32:48', 0, 1, '\'\'', 0, 0, 0, 0, '2024-08-27 15:29:17', '2024-08-29 16:30:02'),
(5, 1, 2, 0.00, 15544, '2024-08-21', '2024-08-14', 'a:0:{}', 2, 'a:0:{}', 0, 1, 2, '21:02:00', '00:04:00', 0, 1, '\'\'', 1, 1, 0, 0, '2024-08-30 18:10:48', '2024-08-31 14:48:45');

-- --------------------------------------------------------

--
-- Structure de la table `purchase_history`
--

DROP TABLE IF EXISTS `purchase_history`;
CREATE TABLE `purchase_history` (
  `id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `training_id` int(11) NOT NULL,
  `trainees` text NOT NULL,
  `date` date NOT NULL,
  `invoice_id` varchar(64) DEFAULT NULL,
  `paid` tinyint(4) NOT NULL DEFAULT 0,
  `invoice_url` varchar(255) DEFAULT NULL,
  `payment_url` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `reports`
--

DROP TABLE IF EXISTS `reports`;
CREATE TABLE `reports` (
  `id` int(11) NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `reports`
--

INSERT INTO `reports` (`id`, `name`, `image`, `company_id`, `created_at`, `updated_at`) VALUES
(1, 'Test 1', NULL, 1, '2024-07-14 03:49:48', '2024-07-14 03:49:48'),
(2, 'Qualité assurance 2022-05-05', NULL, 1, '2024-07-14 03:52:44', '2024-07-14 04:31:29');

-- --------------------------------------------------------

--
-- Structure de la table `report_entries`
--

DROP TABLE IF EXISTS `report_entries`;
CREATE TABLE `report_entries` (
  `id` int(11) NOT NULL,
  `module` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `module_note` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `task` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `task_order` int(11) NOT NULL,
  `reference` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `report_id` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `report_entries`
--

INSERT INTO `report_entries` (`id`, `module`, `module_note`, `task`, `task_order`, `reference`, `report_id`, `created_at`, `updated_at`) VALUES
(1, 'Test module 1', 'Test module note 1', 'Test task 1', 1, 'Test ref 1', 1, '2024-07-14 04:21:11', '2024-07-14 04:22:43'),
(2, 'Test module 2', 'Test module note 2', 'Test task 2', 1, 'Test ref 2', 1, '2024-07-14 04:21:11', '2024-07-14 04:21:11'),
(3, 'Test module 3', 'Test module note 3', 'Test task 3', 1, 'Test ref 3', 1, '2024-07-14 04:21:11', '2024-07-14 04:21:11'),
(4, 'Partie 1', 'AVANT', 'Section 1', 1, '000', 2, '2024-07-14 04:33:09', '2024-07-14 04:33:09'),
(5, 'Partie 1', 'AVANT', 'Section 2', 2, '000', 2, '2024-07-14 04:33:09', '2024-07-14 04:33:09'),
(6, 'Partie 2', 'APRES', 'Section I', 3, '111', 2, '2024-07-14 04:33:09', '2024-07-14 04:33:09'),
(7, 'Partie 2', 'APRES', 'Section IIi', 6, '111', 2, '2024-07-14 04:33:09', '2024-07-14 04:33:09'),
(8, 'Partie 2', 'APRES', 'Section II', 5, '111', 2, '2024-07-14 04:33:09', '2024-07-14 04:33:09'),
(9, 'Partie 3', 'ENTRE', 'Section A', 7, '222', 2, '2024-07-14 04:33:09', '2024-07-14 04:33:09'),
(10, 'Partie 3', 'ENTRE', 'Section B', 8, '202', 2, '2024-07-14 04:33:09', '2024-07-14 04:33:09');

-- --------------------------------------------------------

--
-- Structure de la table `roles`
--

DROP TABLE IF EXISTS `roles`;
CREATE TABLE `roles` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `roles`
--

INSERT INTO `roles` (`id`, `name`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Super Trainer', 1, '2024-07-11 03:43:15', '2024-07-11 03:43:15'),
(2, 'Supervisor', 1, '2024-07-11 03:43:15', '2024-07-11 03:43:15'),
(3, 'Instructor', 1, '2024-07-11 03:43:15', '2024-07-11 03:43:15'),
(4, 'Trainee', 1, '2024-07-11 03:43:15', '2024-07-11 03:43:15'),
(5, 'Trainer', 1, '2024-07-11 03:43:15', '2024-07-11 03:43:15'),
(6, 'Contractor responsible', 1, '2024-07-11 03:43:15', '2024-07-11 03:43:15'),
(7, 'Administrator', 1, '2024-07-11 03:43:15', '2024-07-11 03:43:15');

-- --------------------------------------------------------

--
-- Structure de la table `roles_menus`
--

DROP TABLE IF EXISTS `roles_menus`;
CREATE TABLE `roles_menus` (
  `id` int(11) NOT NULL,
  `role_id` int(11) NOT NULL,
  `menu_id` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `roles_menus`
--

INSERT INTO `roles_menus` (`id`, `role_id`, `menu_id`, `created_at`, `updated_at`) VALUES
(1, 1, 1, '2024-06-11 16:44:03', '2024-06-11 16:44:03'),
(2, 1, 2, '2024-06-11 16:44:03', '2024-06-11 16:44:03'),
(3, 1, 3, '2024-06-11 16:44:03', '2024-06-11 16:44:03'),
(4, 1, 4, '2024-06-11 16:44:03', '2024-06-11 16:44:03'),
(5, 1, 5, '2024-06-11 16:44:03', '2024-06-11 16:44:03'),
(6, 1, 6, '2024-06-11 16:44:03', '2024-06-11 16:44:03'),
(7, 1, 7, '2024-06-11 16:44:03', '2024-06-11 16:44:03'),
(8, 1, 8, '2024-06-11 16:44:03', '2024-06-11 16:44:03'),
(9, 1, 9, '2024-06-11 16:44:03', '2024-06-11 16:44:03'),
(10, 1, 10, '2024-06-11 16:44:03', '2024-06-11 16:44:03'),
(11, 1, 11, '2024-06-11 16:44:03', '2024-06-11 16:44:03'),
(12, 1, 12, '2024-06-11 16:44:03', '2024-06-11 16:44:03'),
(13, 1, 13, '2024-06-11 16:44:03', '2024-06-11 16:44:03'),
(14, 1, 14, '2024-06-11 16:44:03', '2024-06-11 16:44:03'),
(15, 1, 15, '2024-06-11 16:44:03', '2024-06-11 16:44:03'),
(16, 1, 16, '2024-06-11 16:44:03', '2024-06-11 16:44:03'),
(17, 1, 17, '2024-06-11 16:44:03', '2024-06-11 16:44:03'),
(18, 1, 18, '2024-06-11 16:44:03', '2024-06-11 16:44:03'),
(19, 1, 19, '2024-06-11 16:44:03', '2024-06-11 16:44:03'),
(20, 1, 20, '2024-06-11 16:44:03', '2024-06-11 16:44:03'),
(21, 1, 21, '2024-06-11 16:44:03', '2024-06-11 16:44:03'),
(22, 1, 22, '2024-06-11 16:44:03', '2024-06-11 16:44:03'),
(23, 1, 23, '2024-06-11 16:44:03', '2024-06-11 16:44:03'),
(24, 1, 24, '2024-06-11 16:44:03', '2024-06-11 16:44:03'),
(25, 1, 25, '2024-06-11 16:44:03', '2024-06-11 16:44:03'),
(26, 1, 26, '2024-06-11 16:44:03', '2024-06-11 16:44:03'),
(27, 1, 27, '2024-06-11 16:44:03', '2024-06-11 16:44:03'),
(28, 1, 28, '2024-06-11 16:44:03', '2024-06-11 16:44:03'),
(29, 1, 29, '2024-06-11 16:44:03', '2024-06-11 16:44:03'),
(30, 1, 30, '2024-06-11 16:44:03', '2024-06-11 16:44:03'),
(31, 1, 31, '2024-06-11 16:44:03', '2024-06-11 16:44:03'),
(32, 1, 32, '2024-06-11 16:44:03', '2024-06-11 16:44:03'),
(33, 1, 33, '2024-06-11 16:44:03', '2024-06-11 16:44:03'),
(34, 1, 34, '2024-06-11 16:44:03', '2024-06-11 16:44:03'),
(35, 1, 35, '2024-06-11 16:44:03', '2024-06-11 16:44:03'),
(36, 1, 36, '2024-06-11 16:44:03', '2024-06-11 16:44:03'),
(37, 1, 37, '2024-06-11 16:44:03', '2024-06-11 16:44:03'),
(38, 1, 38, '2024-06-11 16:44:03', '2024-06-11 16:44:03'),
(39, 1, 39, '2024-06-11 16:44:03', '2024-06-11 16:44:03'),
(40, 1, 40, '2024-06-11 16:44:03', '2024-06-11 16:44:03'),
(41, 1, 41, '2024-06-11 16:44:03', '2024-06-11 16:44:03'),
(42, 1, 42, '2024-06-11 16:44:03', '2024-06-11 16:44:03'),
(43, 1, 43, '2024-06-11 16:44:03', '2024-06-11 16:44:03'),
(44, 1, 44, '2024-06-11 16:44:03', '2024-06-11 16:44:03'),
(45, 1, 45, '2024-06-11 16:44:03', '2024-06-11 16:44:03'),
(46, 1, 46, '2024-06-11 16:44:03', '2024-06-11 16:44:03'),
(47, 1, 47, '2024-06-11 16:44:03', '2024-06-11 16:44:03'),
(48, 1, 48, '2024-06-11 16:44:03', '2024-06-11 16:44:03'),
(49, 1, 49, '2024-06-11 16:44:03', '2024-06-11 16:44:03'),
(50, 1, 50, '2024-06-11 16:44:03', '2024-06-11 16:44:03'),
(51, 1, 51, '2024-06-11 16:44:03', '2024-06-11 16:44:03'),
(52, 1, 52, '2024-06-11 16:44:03', '2024-06-11 16:44:03'),
(53, 1, 53, '2024-06-11 16:44:03', '2024-06-11 16:44:03'),
(54, 1, 54, '2024-06-11 16:44:03', '2024-06-11 16:44:03'),
(55, 1, 55, '2024-06-11 16:44:03', '2024-06-11 16:44:03'),
(56, 1, 56, '2024-06-11 16:44:03', '2024-06-11 16:44:03'),
(57, 1, 57, '2024-06-11 16:44:03', '2024-06-11 16:44:03'),
(58, 1, 58, '2024-06-11 16:44:03', '2024-06-11 16:44:03'),
(59, 1, 59, '2024-06-11 16:44:03', '2024-06-11 16:44:03'),
(60, 1, 60, '2024-06-11 16:44:03', '2024-06-11 16:44:03'),
(61, 1, 61, '2024-06-11 16:44:03', '2024-06-11 16:44:03'),
(62, 1, 62, '2024-06-11 16:44:03', '2024-06-11 16:44:03'),
(64, 5, 1, '2024-06-11 16:49:10', '2024-06-11 16:49:10'),
(65, 5, 2, '2024-06-11 16:49:10', '2024-06-11 16:49:10'),
(66, 5, 3, '2024-06-11 16:49:10', '2024-06-11 16:49:10'),
(67, 5, 4, '2024-06-11 16:49:10', '2024-06-11 16:49:10'),
(68, 5, 5, '2024-06-11 16:49:10', '2024-06-11 16:49:10'),
(69, 5, 6, '2024-06-11 16:49:10', '2024-06-11 16:49:10'),
(70, 5, 7, '2024-06-11 16:49:10', '2024-06-11 16:49:10'),
(71, 5, 8, '2024-06-11 16:49:10', '2024-06-11 16:49:10'),
(72, 5, 10, '2024-06-11 16:49:10', '2024-06-11 16:49:10'),
(73, 5, 11, '2024-06-11 16:49:10', '2024-06-11 16:49:10'),
(74, 5, 14, '2024-06-11 16:49:10', '2024-06-11 16:49:10'),
(75, 5, 15, '2024-06-11 16:49:10', '2024-06-11 16:49:10'),
(76, 5, 16, '2024-06-11 16:49:10', '2024-06-11 16:49:10'),
(77, 5, 18, '2024-06-11 16:49:10', '2024-06-11 16:49:10'),
(78, 5, 20, '2024-06-11 16:49:10', '2024-06-11 16:49:10'),
(79, 5, 21, '2024-06-11 16:49:10', '2024-06-11 16:49:10'),
(80, 5, 22, '2024-06-11 16:49:10', '2024-06-11 16:49:10'),
(81, 5, 23, '2024-06-11 16:49:10', '2024-06-11 16:49:10'),
(82, 5, 24, '2024-06-11 16:49:10', '2024-06-11 16:49:10'),
(83, 5, 39, '2024-06-11 16:49:10', '2024-06-11 16:49:10'),
(84, 5, 40, '2024-06-11 16:49:10', '2024-06-11 16:49:10'),
(85, 5, 41, '2024-06-11 16:49:10', '2024-06-11 16:49:10'),
(86, 5, 42, '2024-06-11 16:49:10', '2024-06-11 16:49:10'),
(87, 5, 43, '2024-06-11 16:49:10', '2024-06-11 16:49:10'),
(88, 5, 45, '2024-06-11 16:49:10', '2024-06-11 16:49:10'),
(89, 5, 46, '2024-06-11 16:49:10', '2024-06-11 16:49:10'),
(90, 5, 48, '2024-06-11 16:49:10', '2024-06-11 16:49:10'),
(91, 5, 53, '2024-06-11 16:49:10', '2024-06-11 16:49:10'),
(92, 5, 57, '2024-06-11 16:49:10', '2024-06-11 16:49:10'),
(93, 5, 58, '2024-06-11 16:49:10', '2024-06-11 16:49:10'),
(94, 5, 59, '2024-06-11 16:49:10', '2024-06-11 16:49:10'),
(95, 5, 60, '2024-06-11 16:49:10', '2024-06-11 16:49:10'),
(96, 5, 61, '2024-06-11 16:49:10', '2024-06-11 16:49:10'),
(127, 2, 1, '2024-06-11 16:51:26', '2024-06-11 16:51:26'),
(128, 2, 2, '2024-06-11 16:51:26', '2024-06-11 16:51:26'),
(129, 2, 4, '2024-06-11 16:51:26', '2024-06-11 16:51:26'),
(130, 2, 5, '2024-06-11 16:51:26', '2024-06-11 16:51:26'),
(131, 2, 21, '2024-06-11 16:51:26', '2024-06-11 16:51:26'),
(132, 2, 22, '2024-06-11 16:51:26', '2024-06-11 16:51:26'),
(133, 2, 23, '2024-06-11 16:51:26', '2024-06-11 16:51:26'),
(134, 2, 24, '2024-06-11 16:51:26', '2024-06-11 16:51:26'),
(135, 2, 39, '2024-06-11 16:51:26', '2024-06-11 16:51:26'),
(136, 2, 41, '2024-06-11 16:51:26', '2024-06-11 16:51:26'),
(137, 2, 42, '2024-06-11 16:51:26', '2024-06-11 16:51:26'),
(138, 2, 43, '2024-06-11 16:51:26', '2024-06-11 16:51:26'),
(139, 2, 45, '2024-06-11 16:51:26', '2024-06-11 16:51:26'),
(140, 2, 46, '2024-06-11 16:51:26', '2024-06-11 16:51:26'),
(141, 2, 48, '2024-06-11 16:51:26', '2024-06-11 16:51:26'),
(142, 2, 57, '2024-06-11 16:51:26', '2024-06-11 16:51:26'),
(143, 2, 58, '2024-06-11 16:51:26', '2024-06-11 16:51:26'),
(144, 2, 59, '2024-06-11 16:51:26', '2024-06-11 16:51:26'),
(145, 2, 60, '2024-06-11 16:51:26', '2024-06-11 16:51:26'),
(146, 2, 61, '2024-06-11 16:51:26', '2024-06-11 16:51:26'),
(158, 6, 1, '2024-06-11 16:52:16', '2024-06-11 16:52:16'),
(159, 6, 2, '2024-06-11 16:52:16', '2024-06-11 16:52:16'),
(160, 6, 3, '2024-06-11 16:52:16', '2024-06-11 16:52:16'),
(161, 6, 21, '2024-06-11 16:52:16', '2024-06-11 16:52:16'),
(162, 6, 22, '2024-06-11 16:52:16', '2024-06-11 16:52:16'),
(163, 6, 24, '2024-06-11 16:52:16', '2024-06-11 16:52:16'),
(164, 6, 42, '2024-06-11 16:52:16', '2024-06-11 16:52:16'),
(165, 6, 43, '2024-06-11 16:52:16', '2024-06-11 16:52:16'),
(166, 6, 44, '2024-06-11 16:52:16', '2024-06-11 16:52:16'),
(167, 6, 45, '2024-06-11 16:52:16', '2024-06-11 16:52:16'),
(168, 6, 57, '2024-06-11 16:52:16', '2024-06-11 16:52:16'),
(169, 6, 58, '2024-06-11 16:52:16', '2024-06-11 16:52:16'),
(170, 6, 59, '2024-06-11 16:52:16', '2024-06-11 16:52:16'),
(171, 6, 60, '2024-06-11 16:52:16', '2024-06-11 16:52:16'),
(172, 6, 61, '2024-06-11 16:52:16', '2024-06-11 16:52:16'),
(173, 6, 62, '2024-06-11 16:52:16', '2024-06-11 16:52:16'),
(189, 3, 1, '2024-06-11 16:53:15', '2024-06-11 16:53:15'),
(190, 3, 2, '2024-06-11 16:53:15', '2024-06-11 16:53:15'),
(191, 3, 3, '2024-06-11 16:53:15', '2024-06-11 16:53:15'),
(192, 3, 4, '2024-06-11 16:53:15', '2024-06-11 16:53:15'),
(193, 3, 5, '2024-06-11 16:53:15', '2024-06-11 16:53:15'),
(194, 3, 24, '2024-06-11 16:53:15', '2024-06-11 16:53:15'),
(195, 3, 41, '2024-06-11 16:53:15', '2024-06-11 16:53:15'),
(196, 3, 57, '2024-06-11 16:53:15', '2024-06-11 16:53:15'),
(197, 3, 58, '2024-06-11 16:53:15', '2024-06-11 16:53:15'),
(198, 3, 59, '2024-06-11 16:53:15', '2024-06-11 16:53:15'),
(199, 3, 60, '2024-06-11 16:53:15', '2024-06-11 16:53:15'),
(200, 3, 61, '2024-06-11 16:53:15', '2024-06-11 16:53:15'),
(204, 4, 1, '2024-06-11 16:54:40', '2024-06-11 16:54:40'),
(205, 4, 2, '2024-06-11 16:54:40', '2024-06-11 16:54:40'),
(206, 4, 4, '2024-06-11 16:54:40', '2024-06-11 16:54:40'),
(207, 4, 24, '2024-06-11 16:54:40', '2024-06-11 16:54:40'),
(208, 4, 57, '2024-06-11 16:54:40', '2024-06-11 16:54:40'),
(209, 4, 58, '2024-06-11 16:54:40', '2024-06-11 16:54:40'),
(210, 4, 59, '2024-06-11 16:54:40', '2024-06-11 16:54:40'),
(211, 4, 60, '2024-06-11 16:54:40', '2024-06-11 16:54:40'),
(212, 4, 61, '2024-06-11 16:54:40', '2024-06-11 16:54:40'),
(213, 7, 1, '2024-06-12 18:30:51', '2024-06-12 18:30:51'),
(214, 7, 3, '2024-06-12 18:30:51', '2024-06-12 18:30:51'),
(215, 7, 63, '2024-06-12 18:30:51', '2024-06-12 18:30:51'),
(216, 7, 64, '2024-06-12 18:30:51', '2024-06-12 18:30:51'),
(217, 7, 65, '2024-06-12 18:30:51', '2024-06-12 18:30:51'),
(218, 7, 66, '2024-06-12 18:30:51', '2024-06-12 18:30:51'),
(219, 7, 67, '2024-06-12 18:30:51', '2024-06-12 18:30:51'),
(220, 7, 68, '2024-06-12 18:30:51', '2024-06-12 18:30:51'),
(221, 7, 69, '2024-06-12 18:30:51', '2024-06-12 18:30:51'),
(222, 7, 70, '2024-06-12 18:30:51', '2024-06-12 18:30:51'),
(223, 7, 71, '2024-06-12 18:30:51', '2024-06-12 18:30:51'),
(224, 7, 72, '2024-06-12 18:30:51', '2024-06-12 18:30:51'),
(225, 7, 73, '2024-06-12 18:30:51', '2024-06-12 18:30:51'),
(226, 7, 74, '2024-06-12 18:30:51', '2024-06-12 18:30:51'),
(227, 7, 75, '2024-06-12 18:30:51', '2024-06-12 18:30:51'),
(228, 7, 76, '2024-06-12 18:30:51', '2024-06-12 18:30:51'),
(229, 7, 77, '2024-06-12 18:30:51', '2024-06-12 18:30:51'),
(230, 7, 78, '2024-06-12 18:30:51', '2024-06-12 18:30:51'),
(231, 7, 79, '2024-06-12 18:30:51', '2024-06-12 18:30:51'),
(232, 7, 80, '2024-06-12 18:30:51', '2024-06-12 18:30:51'),
(233, 7, 81, '2024-06-12 18:30:51', '2024-06-12 18:30:51'),
(234, 7, 57, '2024-06-12 18:30:51', '2024-06-12 18:30:51'),
(235, 7, 58, '2024-06-12 18:30:51', '2024-06-12 18:30:51'),
(236, 7, 60, '2024-06-12 18:30:51', '2024-06-12 18:30:51'),
(237, 7, 61, '2024-06-12 18:30:51', '2024-06-12 18:30:51'),
(238, 7, 62, '2024-06-12 18:30:51', '2024-06-12 18:30:51'),
(240, 1, 83, '2024-07-08 19:01:18', '2024-07-08 19:01:18'),
(241, 1, 84, '2024-07-08 19:01:18', '2024-07-08 19:01:18'),
(242, 1, 85, '2024-07-08 19:01:18', '2024-07-08 19:01:18'),
(243, 1, 86, '2024-07-08 19:01:18', '2024-07-08 19:01:18'),
(244, 1, 87, '2024-07-08 19:01:18', '2024-07-08 19:01:18'),
(245, 1, 88, '2024-07-08 19:01:18', '2024-07-08 19:01:18'),
(246, 1, 89, '2024-07-08 19:01:18', '2024-07-08 19:01:18'),
(247, 1, 90, '2024-07-08 19:01:18', '2024-07-08 19:01:18'),
(248, 1, 91, '2024-07-08 19:01:18', '2024-07-08 19:01:18'),
(249, 1, 92, '2024-07-08 19:01:18', '2024-07-08 19:01:18'),
(250, 1, 93, '2024-07-08 19:01:18', '2024-07-08 19:01:18'),
(251, 1, 94, '2024-07-08 19:01:18', '2024-07-08 19:01:18'),
(252, 7, 83, '2024-07-08 19:01:18', '2024-07-08 19:01:18'),
(253, 7, 84, '2024-07-08 19:01:18', '2024-07-08 19:01:18'),
(254, 7, 85, '2024-07-08 19:01:18', '2024-07-08 19:01:18'),
(255, 7, 86, '2024-07-08 19:01:18', '2024-07-08 19:01:18'),
(256, 7, 87, '2024-07-08 19:01:18', '2024-07-08 19:01:18'),
(257, 7, 88, '2024-07-08 19:01:18', '2024-07-08 19:01:18'),
(258, 7, 89, '2024-07-08 19:01:18', '2024-07-08 19:01:18'),
(259, 7, 90, '2024-07-08 19:01:18', '2024-07-08 19:01:18'),
(260, 7, 91, '2024-07-08 19:01:18', '2024-07-08 19:01:18'),
(261, 7, 92, '2024-07-08 19:01:18', '2024-07-08 19:01:18'),
(262, 7, 93, '2024-07-08 19:01:18', '2024-07-08 19:01:18'),
(263, 7, 94, '2024-07-08 19:01:18', '2024-07-08 19:01:18');

-- --------------------------------------------------------

--
-- Structure de la table `roles_routes`
--

DROP TABLE IF EXISTS `roles_routes`;
CREATE TABLE `roles_routes` (
  `id` int(11) NOT NULL,
  `role_id` int(11) DEFAULT NULL,
  `route_id` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `roles_routes`
--

INSERT INTO `roles_routes` (`id`, `role_id`, `route_id`, `created_at`, `updated_at`) VALUES
(3, 7, 27, '2024-06-15 15:05:17', '2024-06-15 15:05:17'),
(4, 7, 8, '2024-06-15 15:05:17', '2024-06-15 15:05:17'),
(5, 7, 9, '2024-06-15 15:05:17', '2024-06-15 15:05:17'),
(6, 7, 7, '2024-06-15 15:05:17', '2024-06-15 15:07:02'),
(7, 7, 5, '2024-06-15 15:05:17', '2024-06-15 15:05:17'),
(8, 7, 6, '2024-06-15 15:05:17', '2024-06-15 15:05:17'),
(9, 7, 11, '2024-06-15 15:05:17', '2024-06-15 15:05:17'),
(10, 7, 12, '2024-06-15 15:05:17', '2024-06-15 15:05:17'),
(11, 7, 1, '2024-06-15 15:05:17', '2024-06-15 15:05:17'),
(12, 7, 2, '2024-06-15 15:05:17', '2024-06-15 15:05:17'),
(13, 7, 3, '2024-06-15 15:05:17', '2024-06-15 15:05:17'),
(14, 7, 4, '2024-06-15 15:05:17', '2024-06-15 15:05:17'),
(15, 7, 16, '2024-06-15 15:05:17', '2024-06-15 15:05:17'),
(16, 7, 17, '2024-06-15 15:05:17', '2024-06-15 15:05:17'),
(17, 7, 18, '2024-06-15 15:05:17', '2024-06-15 15:05:17'),
(18, 7, 10, '2024-06-15 15:05:17', '2024-06-15 15:05:17'),
(19, 7, 15, '2024-06-15 15:05:17', '2024-06-15 15:05:17'),
(20, 7, 14, '2024-06-15 15:05:17', '2024-06-15 15:05:17'),
(21, 7, 26, '2024-06-15 15:05:17', '2024-06-15 15:05:17'),
(22, 7, 25, '2024-06-15 15:05:17', '2024-06-15 15:05:17'),
(23, 7, 19, '2024-06-15 15:05:17', '2024-06-15 15:05:17'),
(24, 7, 22, '2024-06-15 15:05:17', '2024-06-15 15:05:17'),
(25, 7, 20, '2024-06-15 15:05:17', '2024-06-15 15:05:17'),
(26, 7, 21, '2024-06-15 15:05:17', '2024-06-15 15:05:17'),
(27, 7, 23, '2024-06-15 15:05:17', '2024-06-15 15:05:17'),
(28, 7, 24, '2024-06-15 15:05:17', '2024-06-15 15:05:17'),
(29, 7, 28, '2024-06-15 15:05:17', '2024-06-15 15:05:17'),
(30, 7, 13, '2024-06-15 15:05:17', '2024-06-15 15:05:17'),
(31, 7, 29, '2024-06-15 15:05:17', '2024-06-15 15:05:17'),
(32, 1, 8, '2024-06-16 03:45:32', '2024-06-16 03:45:32'),
(33, 1, 30, '2024-06-16 06:13:59', '2024-06-16 06:13:59'),
(34, 1, 31, '2024-06-16 06:14:12', '2024-06-16 06:14:12'),
(35, 1, 18, '2024-06-16 12:44:46', '2024-06-16 12:44:46'),
(36, 1, 32, '2024-06-17 17:49:08', '2024-06-17 17:49:08'),
(37, 1, 33, '2024-06-17 18:37:10', '2024-06-17 18:37:10'),
(38, 1, 10, '2024-06-22 11:50:40', '2024-06-22 11:50:40'),
(39, 7, 34, '2024-06-24 21:28:16', '2024-06-24 21:28:16'),
(40, 7, 35, '2024-06-24 21:28:16', '2024-06-24 21:28:16'),
(41, 7, 43, '2024-06-25 18:57:13', '2024-06-25 18:57:13'),
(42, 7, 44, '2024-06-25 19:00:19', '2024-06-25 19:00:19'),
(43, 1, 48, '2024-07-04 21:55:32', '2024-07-04 21:55:32'),
(44, 1, 49, '2024-07-04 21:55:32', '2024-07-04 21:55:32'),
(45, 1, 50, '2024-07-04 21:55:32', '2024-07-04 21:55:32'),
(46, 1, 51, '2024-07-04 21:55:32', '2024-07-04 21:55:32'),
(47, 1, 52, '2024-07-04 21:55:32', '2024-07-04 21:55:32'),
(48, 1, 53, '2024-07-04 21:55:32', '2024-07-04 21:55:32');

-- --------------------------------------------------------

--
-- Structure de la table `routes`
--

DROP TABLE IF EXISTS `routes`;
CREATE TABLE `routes` (
  `id` int(11) NOT NULL,
  `name` varchar(50) DEFAULT NULL,
  `method` varchar(10) DEFAULT NULL,
  `uri` varchar(255) DEFAULT NULL,
  `action` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `routes`
--

INSERT INTO `routes` (`id`, `name`, `method`, `uri`, `action`, `created_at`, `updated_at`) VALUES
(1, 'home', 'GET|HEAD', '/', 'Closure', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(2, 'ignition.executeSolution', 'POST', '/_ignition/execute-solution', 'Spatie\\LaravelIgnition\\Http\\Controllers\\ExecuteSolutionController', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(3, 'ignition.healthCheck', 'GET|HEAD', '/_ignition/health-check', 'Spatie\\LaravelIgnition\\Http\\Controllers\\HealthCheckController', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(4, 'ignition.updateConfig', 'POST', '/_ignition/update-config', 'Spatie\\LaravelIgnition\\Http\\Controllers\\UpdateConfigController', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(5, 'companies.index', 'GET|HEAD', '/admin/companies', 'App\\Http\\Controllers\\Admin\\CompaniesController@index', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(6, 'companies.store', 'POST', '/admin/companies', 'App\\Http\\Controllers\\Admin\\CompaniesController@store', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(7, 'companies.create', 'GET|HEAD', '/admin/companies/create', 'App\\Http\\Controllers\\Admin\\CompaniesController@create', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(8, 'admin.dashboard', 'GET|HEAD', '/admin/dashboard', 'App\\Http\\Controllers\\Admin\\AdminController@index', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(9, 'admin.register', 'GET|HEAD', '/admin/register', 'App\\Http\\Controllers\\Admin\\AdminController@create', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(10, 'password.confirm', 'GET|HEAD', '/confirm-password', 'App\\Http\\Controllers\\Auth\\ConfirmablePasswordController@show', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(11, 'confirm.password', 'POST', '/confirm-password', 'App\\Http\\Controllers\\Auth\\ConfirmablePasswordController@store', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(12, 'dashboard', 'GET|HEAD', '/dashboard', 'App\\Http\\Controllers\\User\\UserController@index', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(13, 'verification.send', 'POST', '/email/verification-notification', 'App\\Http\\Controllers\\Auth\\EmailVerificationNotificationController@store', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(14, 'password.request', 'GET|HEAD', '/forgot-password', 'App\\Http\\Controllers\\Auth\\PasswordResetLinkController@create', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(15, 'password.email', 'POST', '/forgot-password', 'App\\Http\\Controllers\\Auth\\PasswordResetLinkController@store', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(16, 'login', 'GET|HEAD', '/login', 'App\\Http\\Controllers\\Auth\\AuthenticatedSessionController@create', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(17, 'login.send', 'POST', '/login', 'App\\Http\\Controllers\\Auth\\AuthenticatedSessionController@store', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(18, 'logout', 'GET|HEAD', '/logout', 'App\\Http\\Controllers\\Auth\\AuthenticatedSessionController@destroy', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(19, 'password.update', 'PUT', '/password', 'App\\Http\\Controllers\\Auth\\PasswordController@update', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(20, 'profile.edit', 'GET|HEAD', '/profile', 'App\\Http\\Controllers\\Admin\\ProfileController@edit', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(21, 'profile.update', 'PATCH', '/profile', 'App\\Http\\Controllers\\Admin\\ProfileController@update', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(22, 'profile.destroy', 'DELETE', '/profile', 'App\\Http\\Controllers\\Admin\\ProfileController@destroy', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(23, 'register', 'GET|HEAD', '/register', 'App\\Http\\Controllers\\Auth\\RegisteredUserController@create', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(24, 'register.send', 'POST', '/register', 'App\\Http\\Controllers\\Auth\\RegisteredUserController@store', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(25, 'password.store', 'POST', '/reset-password', 'App\\Http\\Controllers\\Auth\\NewPasswordController@store', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(26, 'password.reset', 'GET|HEAD', '/reset-password/{token}', 'App\\Http\\Controllers\\Auth\\NewPasswordController@create', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(27, '', 'GET|HEAD', '/up', 'Closure', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(28, 'verification.notice', 'GET|HEAD', '/verify-email', 'App\\Http\\Controllers\\Auth\\EmailVerificationPromptController', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(29, 'verification.verify', 'GET|HEAD', '/verify-email/{id}/{hash}', 'App\\Http\\Controllers\\Auth\\VerifyEmailController', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(30, 'management.users', 'GET|HEAD', '/management/users', NULL, '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(31, 'management.users.temporary', 'GET|HEAD', '/management/users/temporary', NULL, '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(32, 'management.users.create', 'GET|HEAD', '/management/users/create', NULL, '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(33, 'management.users.save', 'POST', '/management/users/save', NULL, '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(34, 'companies.edit', 'GET|HEAD', '/admin/companies/{id}/edit', 'App\\Http\\Controllers\\Admin\\CompaniesController@create', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(35, 'companies.update', 'PUT', '/admin/companies/{id}', 'App\\Http\\Controllers\\Admin\\CompaniesController@create', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(36, 'companies.destroy', 'DELETE', '/admin/companies/{id}', 'App\\Http\\Controllers\\Admin\\CompaniesController@create', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(37, 'group.index', 'GET|HEAD', '/groups', 'App\\Http\\Controllers\\Admin\\GroupController@index', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(38, 'group.store', 'POST', '/groups', 'App\\Http\\Controllers\\Admin\\GroupController@store', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(39, 'group.create', 'GET|HEAD', '/groups/create', 'App\\Http\\Controllers\\Admin\\GroupController@create', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(40, 'group.edit', 'GET|HEAD', '/groups/{id}/edit', 'App\\Http\\Controllers\\Admin\\GroupController@edit', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(41, 'group.update', 'PUT', '/groups/{id}', 'App\\Http\\Controllers\\Admin\\GroupController@update', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(42, 'group.destroy', 'DELETE', '/groups/{id}', 'App\\Http\\Controllers\\Admin\\GroupController@destroy', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(43, 'categorie.index', 'GET|HEAD', '/categories', 'App\\Http\\Controllers\\CategoryController@index', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(44, 'categorie.create', 'GET|HEAD', '/categories/create', 'App\\Http\\Controllers\\CategoryController@create', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(45, 'categorie.destroy', 'DELETE', '/categories/{id}', 'App\\Http\\Controllers\\CategoryController@create', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(46, 'categorie.update', 'PUT', '/categories/{id}', 'App\\Http\\Controllers\\CategoryController@create', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(47, 'categorie.edit', 'GET|HEAD', '/categories/{id}/edit', 'App\\Http\\Controllers\\CategoryController@create', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(48, 'employer.index', 'GET|HEAD', '/management/clasify_and_organise/employers', 'App\\Http\\Controllers\\Clasify_Organise\\EmployerController@index', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(49, 'employer.store', 'POST', '/management/clasify_and_organise/employers', 'App\\Http\\Controllers\\Clasify_Organise\\EmployerController@store', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(50, 'employer.create', 'GET|HEAD', '/management/clasify_and_organise/employers/create', 'App\\Http\\Controllers\\Clasify_Organise\\EmployerController@create', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(51, 'employer.edit', 'GET|HEAD', '/management/clasify_and_organise/employers/{id}/ed', 'App\\Http\\Controllers\\Clasify_Organise\\EmployerController@edit', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(52, 'employer.update', 'PUT', '/management/clasify_and_organise/employers/{id}', 'App\\Http\\Controllers\\Clasify_Organise\\EmployerController@update', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(53, 'employer.destroy', 'DELETE', '/management/clasify_and_organise/employers/{id}', 'App\\Http\\Controllers\\Clasify_Organise\\EmployerController@destroy', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(66, 'location.index', 'GET|HEAD', '/management/clasify_and_organise/location_division', 'App\\Http\\Controllers\\Clasify_Organise\\LocationController@index', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(67, 'location.store', 'POST', '/management/clasify_and_organise/location_division', 'App\\Http\\Controllers\\Clasify_Organise\\LocationController@store', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(68, 'location.create', 'GET|HEAD', '/management/clasify_and_organise/location_division/create', 'App\\Http\\Controllers\\Clasify_Organise\\LocationController@create', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(69, 'location.edit', 'GET|HEAD', '/management/clasify_and_organise/location_division/{id}/editer', 'App\\Http\\Controllers\\Clasify_Organise\\LocationController@edit', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(70, 'location.update', 'PUT', '/management/clasify_and_organise/location_division/{id}', 'App\\Http\\Controllers\\Clasify_Organise\\LocationController@update', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(71, 'location.destroy', 'DELETE', '/management/clasify_and_organise/location_division/{id}', 'App\\Http\\Controllers\\Clasify_Organise\\LocationController@destroy', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(72, 'training_location.index', 'GET|HEAD', '/management/clasify_and_organise/training_locations', 'App\\Http\\Controllers\\Clasify_Organise\\TraininglocationController@index', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(73, 'training_location.store', 'POST', '/management/clasify_and_organise/training_locations', 'App\\Http\\Controllers\\Clasify_Organise\\TraininglocationController@store', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(74, 'training_location.create', 'GET|HEAD', '/management/clasify_and_organise/training_locations/create', 'App\\Http\\Controllers\\Clasify_Organise\\TraininglocationController@create', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(75, 'training_location.edit', 'GET|HEAD', '/management/clasify_and_organise/training_locations/{id}/ed', 'App\\Http\\Controllers\\Clasify_Organise\\TraininglocationController@edit', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(76, 'training_location.update', 'PUT', '/management/clasify_and_organise/training_locations/{id}', 'App\\Http\\Controllers\\Clasify_Organise\\TraininglocationController@update', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(77, 'training_location.destroy', 'DELETE', '/management/clasify_and_organise/training_locations/{id}', 'App\\Http\\Controllers\\Clasify_Organise\\TraininglocationController@destroy', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(78, 'department.index', 'GET|HEAD', '/management/clasify_and_organise/departments', 'App\\Http\\Controllers\\Clasify_Organise\\DepartmentController@index', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(79, 'department.store', 'POST', '/management/clasify_and_organise/departments', 'App\\Http\\Controllers\\Clasify_Organise\\DepartmentController@store', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(80, 'department.create', 'GET|HEAD', '/management/clasify_and_organise/departments/create', 'App\\Http\\Controllers\\Clasify_Organise\\DepartmentController@create', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(81, 'department.edit', 'GET|HEAD', '/management/clasify_and_organise/departments/{id}/ed', 'App\\Http\\Controllers\\Clasify_Organise\\DepartmentController@edit', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(82, 'department.update', 'PUT', '/management/clasify_and_organise/departments/{id}', 'App\\Http\\Controllers\\Clasify_Organise\\DepartmentController@update', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(83, 'department.destroy', 'DELETE', '/management/clasify_and_organise/departments/{id}', 'App\\Http\\Controllers\\Clasify_Organise\\DepartmentController@destroy', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(84, 'subdepartment.index', 'GET|HEAD', '/management/clasify_and_organise/sub_departments', 'App\\Http\\Controllers\\Clasify_Organise\\SubdepartmentController@index', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(85, 'subdepartment.store', 'POST', '/management/clasify_and_organise/sub_departments', 'App\\Http\\Controllers\\Clasify_Organise\\SubdepartmentController@store', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(86, 'subdepartment.create', 'GET|HEAD', '/management/clasify_and_organise/sub_departments/create', 'App\\Http\\Controllers\\Clasify_Organise\\SubdepartmentController@create', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(87, 'subdepartment.edit', 'GET|HEAD', '/management/clasify_and_organise/sub_departments/{id}/ed', 'App\\Http\\Controllers\\Clasify_Organise\\SubdepartmentController@edit', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(88, 'subdepartment.update', 'PUT', '/management/clasify_and_organise/sub_departments/{id}', 'App\\Http\\Controllers\\Clasify_Organise\\SubdepartmentController@update', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(89, 'subdepartment.destroy', 'DELETE', '/management/clasify_and_organise/sub_departments/{id}', 'App\\Http\\Controllers\\Clasify_Organise\\SubdepartmentController@destroy', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(90, 'work.index', 'GET|HEAD', '/management/clasify_and_organise/jobs', 'App\\Http\\Controllers\\Clasify_Organise\\WorkController@index', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(91, 'work.store', 'POST', '/management/clasify_and_organise/jobs', 'App\\Http\\Controllers\\Clasify_Organise\\WorkController@store', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(92, 'work.create', 'GET|HEAD', '/management/clasify_and_organise/jobs/create', 'App\\Http\\Controllers\\Clasify_Organise\\WorkController@create', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(93, 'work.edit', 'GET|HEAD', '/management/clasify_and_organise/jobs/{id}/ed', 'App\\Http\\Controllers\\Clasify_Organise\\WorkController@edit', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(94, 'work.update', 'PUT', '/management/clasify_and_organise/jobs/{id}', 'App\\Http\\Controllers\\Clasify_Organise\\WorkController@update', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(95, 'work.destroy', 'DELETE', '/management/clasify_and_organise/jobs/{id}', 'App\\Http\\Controllers\\Clasify_Organise\\WorkController@destroy', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(96, 'section.index', 'GET|HEAD', '/management/clasify_and_organise/sections', 'App\\Http\\Controllers\\Clasify_Organise\\SectionController@index', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(97, 'section.store', 'POST', '/management/clasify_and_organise/sections', 'App\\Http\\Controllers\\Clasify_Organise\\SectionController@store', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(98, 'section.create', 'GET|HEAD', '/management/clasify_and_organise/sections/create', 'App\\Http\\Controllers\\Clasify_Organise\\SectionController@create', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(99, 'section.edit', 'GET|HEAD', '/management/clasify_and_organise/sections/{id}/ed', 'App\\Http\\Controllers\\Clasify_Organise\\SectionController@edit', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(100, 'section.update', 'PUT', '/management/clasify_and_organise/sections/{id}', 'App\\Http\\Controllers\\Clasify_Organise\\SectionController@update', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(101, 'section.destroy', 'DELETE', '/management/clasify_and_organise/sections/{id}', 'App\\Http\\Controllers\\Clasify_Organise\\SectionController@destroy', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(102, 'team.index', 'GET|HEAD', '/management/clasify_and_organise/teams', 'App\\Http\\Controllers\\Clasify_Organise\\TeamController@index', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(103, 'team.store', 'POST', '/management/clasify_and_organise/teams', 'App\\Http\\Controllers\\Clasify_Organise\\TeamController@store', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(104, 'team.create', 'GET|HEAD', '/management/clasify_and_organise/teams/create', 'App\\Http\\Controllers\\Clasify_Organise\\TeamController@create', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(105, 'team.edit', 'GET|HEAD', '/management/clasify_and_organise/teams/{id}/ed', 'App\\Http\\Controllers\\Clasify_Organise\\TeamController@edit', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(106, 'team.update', 'PUT', '/management/clasify_and_organise/teams/{id}', 'App\\Http\\Controllers\\Clasify_Organise\\TeamController@update', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(107, 'team.destroy', 'DELETE', '/management/clasify_and_organise/teams/{id}', 'App\\Http\\Controllers\\Clasify_Organise\\TeamController@destroy', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(108, 'employecategory.index', 'GET|HEAD', '/management/clasify_and_organise/employee_categories', 'App\\Http\\Controllers\\Clasify_Organise\\EmployeCategoryController@index', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(109, 'employecategory.store', 'POST', '/management/clasify_and_organise/employee_categories', 'App\\Http\\Controllers\\Clasify_Organise\\EmployeCategoryController@store', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(110, 'employecategory.create', 'GET|HEAD', '/management/clasify_and_organise/employee_categories/create', 'App\\Http\\Controllers\\Clasify_Organise\\EmployeCategoryController@create', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(111, 'employecategory.edit', 'GET|HEAD', '/management/clasify_and_organise/employee_categories/{id}/ed', 'App\\Http\\Controllers\\Clasify_Organise\\EmployeCategoryController@edit', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(112, 'employecategory.update', 'PUT', '/management/clasify_and_organise/employee_categories/{id}', 'App\\Http\\Controllers\\Clasify_Organise\\EmployeCategoryController@update', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(113, 'employecategory.destroy', 'DELETE', '/management/clasify_and_organise/employee_categories/{id}', 'App\\Http\\Controllers\\Clasify_Organise\\EmployeCategoryController@destroy', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(114, 'placeofbirth.index', 'GET|HEAD', '/management/clasify_and_organise/place_of_birth', 'App\\Http\\Controllers\\Clasify_Organise\\PlaceOfBirthController@index', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(115, 'placeofbirth.store', 'POST', '/management/clasify_and_organise/place_of_birth', 'App\\Http\\Controllers\\Clasify_Organise\\PlaceOfBirthController@store', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(116, 'placeofbirth.create', 'GET|HEAD', '/management/clasify_and_organise/place_of_birth/create', 'App\\Http\\Controllers\\Clasify_Organise\\PlaceOfBirthController@create', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(117, 'placeofbirth.edit', 'GET|HEAD', '/management/clasify_and_organise/place_of_birth/{id}/ed', 'App\\Http\\Controllers\\Clasify_Organise\\PlaceOfBirthController@edit', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(118, 'placeofbirth.update', 'PUT', '/management/clasify_and_organise/place_of_birth/{id}', 'App\\Http\\Controllers\\Clasify_Organise\\PlaceOfBirthController@update', '2024-07-11 03:45:17', '2024-07-11 03:45:17'),
(119, 'placeofbirth.destroy', 'DELETE', '/management/clasify_and_organise/place_of_birth/{id}', 'App\\Http\\Controllers\\Clasify_Organise\\PlaceOfBirthController@destroy', '2024-07-11 03:45:17', '2024-07-11 03:45:17');

--
-- Déclencheurs `routes`
--
DROP TRIGGER IF EXISTS `routes_before_insert`;
DELIMITER $$
CREATE TRIGGER `routes_before_insert` BEFORE INSERT ON `routes` FOR EACH ROW BEGIN

	IF LEFT(NEW.uri, 1) != '/' THEN
    	SET NEW.uri = CONCAT('/', NEW.uri);
	END IF;
    
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Structure de la table `r_lists`
--

DROP TABLE IF EXISTS `r_lists`;
CREATE TABLE `r_lists` (
  `id` varchar(50) DEFAULT NULL,
  `name` varchar(50) DEFAULT NULL,
  `type` varchar(50) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `r_lists`
--

INSERT INTO `r_lists` (`id`, `name`, `type`, `created_at`, `updated_at`) VALUES
('0', 'No', 'yes_or_no', '2024-07-14 16:58:18', '2024-07-14 16:58:18'),
('1', 'Yes', 'yes_or_no', '2024-07-14 16:58:32', '2024-07-14 16:58:32');

-- --------------------------------------------------------

--
-- Structure de la table `sections`
--

DROP TABLE IF EXISTS `sections`;
CREATE TABLE `sections` (
  `id` int(11) NOT NULL,
  `name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `company_id` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `sections`
--

INSERT INTO `sections` (`id`, `name`, `company_id`, `created_at`, `updated_at`) VALUES
(1, 'section test 27 mars malala', NULL, '2024-07-06 13:23:59', '2024-07-06 13:23:59'),
(2, 'section aout', NULL, '2024-07-06 13:24:14', '2024-07-06 13:24:58'),
(3, 'Gauche', NULL, '2024-07-06 13:24:25', '2024-07-06 13:24:25'),
(4, 'Droite', NULL, '2024-07-06 13:24:37', '2024-07-06 13:24:37');

-- --------------------------------------------------------

--
-- Structure de la table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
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
('H5G7n11N59avWS4Z7UfOjMRPwC1phTl50AWnkn8H', 1, '172.18.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/127.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiV3I2ekg3S1lmVmFBUThXUXYwUmpDMzZHNmJFSXNhSGx0bUg2cTZweiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzc6Imh0dHA6Ly9sb2NhbGhvc3QvZW4vcHJlc2VudGllbC92aWV3LzEiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO30=', 1725728218),
('i707TGvdGfK45PR68leLJbYCPpXAP1OsqJB32lG0', 1, '172.18.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/127.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiR2dwSUlvUVRNYngxR1F3czQxeU9TTHNld29DYzlnSzM5MFZkaFRCZyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly9sb2NhbGhvc3QiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO30=', 1725911279),
('ovxvyLn82cKXTDXbbOjPumgMYiCZ8lgJbtcGEQEr', 1, '172.18.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/127.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiRE9IbzhZTjJ2QlhZUDc4N3pXMFlwalI3MEhsZTJ6eGVZUDY1R1ZVNCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzc6Imh0dHA6Ly9sb2NhbGhvc3QvZW4vcHJlc2VudGllbC92aWV3LzEiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO30=', 1725712141),
('RM5FA9F6wR3WZtGsIRPTfbDKeJYXPkCW8sgGToyN', 1, '172.18.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/127.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiV0xic05MYjVxZ0I0REU1SkhxUFozZmNwVWJmS0x4R0xhOGRPNXd2OCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzc6Imh0dHA6Ly9sb2NhbGhvc3QvZW4vcHJlc2VudGllbC92aWV3LzEiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO30=', 1725806902),
('UhmXJqQDK3Spkb7kQ1pt1l8RpNGfgpLWTgemt5t1', 1, '172.18.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/127.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiR0hqUnhwTmxOSHlOeFlweDBwRmpqeVd1RDFuRHVka0hycG1vM1EwdSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzc6Imh0dHA6Ly9sb2NhbGhvc3QvZW4vcHJlc2VudGllbC92aWV3LzEiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO30=', 1725895464);

-- --------------------------------------------------------

--
-- Structure de la table `settings`
--

DROP TABLE IF EXISTS `settings`;
CREATE TABLE `settings` (
  `id` int(11) NOT NULL,
  `name` varchar(50) DEFAULT NULL,
  `paginate` int(11) NOT NULL DEFAULT 15,
  `table_div_class` varchar(50) DEFAULT NULL,
  `table_class` varchar(50) DEFAULT NULL,
  `table_thead_class` varchar(50) DEFAULT NULL,
  `table_tbody_class` varchar(50) NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `settings`
--

INSERT INTO `settings` (`id`, `name`, `paginate`, `table_div_class`, `table_class`, `table_thead_class`, `table_tbody_class`, `status`) VALUES
(1, 'Setting 1', 5, 'table-responsive border rounded-1', 'table mb-0 table-hover display text-nowrap', 'table-info', '', 1);

-- --------------------------------------------------------

--
-- Structure de la table `signers`
--

DROP TABLE IF EXISTS `signers`;
CREATE TABLE `signers` (
  `id` int(11) NOT NULL,
  `attestation` varchar(64) DEFAULT NULL,
  `certification` varchar(64) DEFAULT NULL,
  `company_id` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `signers`
--

INSERT INTO `signers` (`id`, `attestation`, `certification`, `company_id`, `created_at`, `updated_at`) VALUES
(1, '2', '3', 1, '2024-07-14 13:12:24', '2024-07-15 17:51:05'),
(2, 'Test 2', 'Test 2', 1, '2024-07-14 13:12:24', '2024-07-14 13:12:24');

-- --------------------------------------------------------

--
-- Structure de la table `subdepartments`
--

DROP TABLE IF EXISTS `subdepartments`;
CREATE TABLE `subdepartments` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `company_id` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `subdepartments`
--

INSERT INTO `subdepartments` (`id`, `name`, `company_id`, `created_at`, `updated_at`) VALUES
(1, 'Maintenance garage', 1, '2024-07-05 03:43:34', '2024-07-15 16:40:52'),
(2, 'Maintenance usine', 1, '2024-07-06 12:29:38', '2024-07-15 16:40:56'),
(3, 'Maintenance mécanique', NULL, '2024-07-06 12:29:50', '2024-07-06 12:29:50'),
(4, 'Mine development', NULL, '2024-07-06 12:30:02', '2024-07-06 12:30:02'),
(5, 'Mine production', NULL, '2024-07-06 12:30:12', '2024-07-06 12:30:12'),
(6, 'sous departementt test 27 mars malala', NULL, '2024-07-06 12:30:24', '2024-07-06 12:30:24'),
(7, 'Préposé à la production', NULL, '2024-07-06 12:30:34', '2024-07-06 12:30:34'),
(8, 'Opérateur', NULL, '2024-07-06 12:30:44', '2024-07-06 12:30:44'),
(9, 'administration', NULL, '2024-07-06 12:30:57', '2024-07-06 12:30:57'),
(10, 'aide-mécanicien', NULL, '2024-07-06 12:31:10', '2024-07-06 12:31:10'),
(11, 'Électromécanicien', NULL, '2024-07-06 12:31:20', '2024-07-06 12:31:20'),
(12, 'TANA', NULL, '2024-07-06 12:31:34', '2024-07-06 12:31:34'),
(13, 'FANA', NULL, '2024-07-06 12:31:49', '2024-07-06 12:31:49');

-- --------------------------------------------------------

--
-- Structure de la table `tasks`
--

DROP TABLE IF EXISTS `tasks`;
CREATE TABLE `tasks` (
  `id` int(11) NOT NULL,
  `order` int(11) NOT NULL,
  `title` varchar(180) NOT NULL,
  `data_path` varchar(512) DEFAULT NULL,
  `data_type` varchar(5) NOT NULL,
  `module_id` int(11) NOT NULL,
  `question` text DEFAULT NULL,
  `answer_type` tinyint(4) NOT NULL,
  `prefix` varchar(50) DEFAULT NULL,
  `rev` int(11) DEFAULT NULL,
  `duration` int(11) NOT NULL DEFAULT 0,
  `extra_link` varchar(1024) DEFAULT NULL,
  `timer` int(11) NOT NULL DEFAULT 0,
  `documents` text NOT NULL DEFAULT 'a:0:{}',
  `serial` longtext NOT NULL DEFAULT '\'[]\'',
  `scorm_version` int(11) NOT NULL DEFAULT 0,
  `scorm_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`scorm_data`)),
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `tasks`
--

INSERT INTO `tasks` (`id`, `order`, `title`, `data_path`, `data_type`, `module_id`, `question`, `answer_type`, `prefix`, `rev`, `duration`, `extra_link`, `timer`, `documents`, `serial`, `scorm_version`, `scorm_data`, `created_at`, `updated_at`) VALUES
(1, 1, 'Question 1', NULL, 'image', 1, 'ABC', 1, NULL, NULL, 0, NULL, 0, 'a:0:{}', '\'[]\'', 0, NULL, '2024-07-22 03:34:24', '2024-08-16 17:40:13'),
(2, 2, 'Question 2', NULL, 'video', 1, NULL, 1, NULL, NULL, 0, NULL, 0, 'a:0:{}', '\'[]\'', 0, NULL, '2024-07-22 03:34:41', '2024-08-16 17:40:13'),
(3, 3, 'Question 3', NULL, 'image', 1, 'AB', 1, NULL, NULL, 0, NULL, 0, 'a:0:{}', '\'[]\'', 0, NULL, '2024-07-22 19:49:34', '2024-08-16 17:37:49'),
(7, 4, 'Test IMAGE', 'a:1:{s:14:\"logo_paelo.png\";s:91:\"public/images/09847cc5a062c4439983b5494a02371a/zwcRaOW5AgkRjH0W34PL8VLKApYQnkGWoMcjJi0a.png\";}', 'image', 1, 'Vous ete qui ?\r\nOK\r\n<br> OUI', 1, NULL, NULL, 0, 'test', 0, 'a:1:{s:19:\"breeze_register.png\";s:94:\"public/documents/09847cc5a062c4439983b5494a02371a/wrCYH20GM33lNbfQCicoKtQyKHcApKcXEAKZHMoy.png\";}', '\'[]\'', 0, NULL, '2024-07-31 18:54:41', '2024-08-16 17:31:53'),
(12, 5, 'Test URL', 'https://integrationrh.nsc-fd.com/index.php/en/tasks/create?tr=1431&mid=6312', 'url', 1, NULL, 1, NULL, NULL, 0, 'https://integrationrh.nsc-fd.com/index.php/en/tasks/create?tr=1431&mid=6312', 0, 'a:1:{s:16:\"breeze_login.png\";s:94:\"public/documents/09847cc5a062c4439983b5494a02371a/NWNVFnf5gwrvk3kUbzrEtqJCpRmcajB4X4eCAdgC.png\";}', '\'[]\'', 0, NULL, '2024-08-11 13:23:10', '2024-08-16 17:31:53'),
(21, 6, 'Test SCORM', 'a:1:{s:14:\"logo_paelo.png\";s:91:\"public/scorms/09847cc5a062c4439983b5494a02371a/kXHXtxmcywsbP1waAL1qV8YHO6D94mPFpOZOXWnI.png\";}', 'scorm', 1, NULL, 1, NULL, NULL, 0, NULL, 0, 'a:0:{}', '\'[]\'', 1, NULL, '2024-08-15 09:34:02', '2024-08-16 17:31:53'),
(23, 7, 'Test  IMG 2', 'a:1:{s:11:\"laravel.png\";s:91:\"public/images/09847cc5a062c4439983b5494a02371a/iyQRL0pn7ly4NHLcpe5iDchUCmO4b9oyQEjDpObm.png\";}', 'image', 1, 'yes', 1, NULL, NULL, 0, NULL, 0, 'a:0:{}', '\'[]\'', 0, NULL, '2024-08-16 16:58:15', '2024-08-16 17:31:53');

-- --------------------------------------------------------

--
-- Structure de la table `teams`
--

DROP TABLE IF EXISTS `teams`;
CREATE TABLE `teams` (
  `id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `teams`
--

INSERT INTO `teams` (`id`, `name`, `company_id`, `created_at`, `updated_at`) VALUES
(1, 'Equipe 1', NULL, '2024-07-06 13:46:02', '2024-07-06 13:46:02'),
(2, 'Equipe 2', NULL, '2024-07-06 13:46:24', '2024-07-06 13:46:24'),
(3, 'Equipe 3', NULL, '2024-07-06 13:46:35', '2024-07-06 13:46:35'),
(4, 'Equipe 5', NULL, '2024-07-06 13:46:52', '2024-07-06 13:46:52'),
(5, 'Team Paelo', NULL, '2024-07-06 13:47:21', '2024-07-06 13:47:21'),
(6, 'Team C', NULL, '2024-07-06 13:47:36', '2024-07-06 13:50:08'),
(7, 'Equipe test 27 mars malala', NULL, '2024-07-06 13:47:50', '2024-07-06 13:47:50'),
(8, 'Équipe B', NULL, '2024-07-06 13:48:02', '2024-07-06 13:48:02'),
(9, 'Équipe A', NULL, '2024-07-06 13:48:15', '2024-07-06 13:48:15');

-- --------------------------------------------------------

--
-- Structure de la table `trainers`
--

DROP TABLE IF EXISTS `trainers`;
CREATE TABLE `trainers` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `lname` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `fname` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `username` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `company_id` int(11) NOT NULL,
  `training_institution` varchar(255) NOT NULL DEFAULT '',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `trainers`
--

INSERT INTO `trainers` (`id`, `user_id`, `lname`, `fname`, `username`, `company_id`, `training_institution`, `created_at`, `updated_at`) VALUES
(1, 1, 'TestLNAME', 'TestFNAME', 'test.test1', 1, 'test', '2024-07-25 03:41:42', '2024-07-25 03:41:42'),
(2, 2, 'TestLNAME 2', 'TestFNAME 2', 'test.test2', 1, 'test', '2024-07-25 03:42:03', '2024-07-25 03:42:03'),
(3, 3, 'LNAME 3', 'Fname 3', 'test.test3', 1, 'test hjh', '2024-07-25 03:42:19', '2024-07-25 18:17:09'),
(4, 0, 'Demo', 'DEMO', NULL, 1, 'Test', '2024-07-26 16:19:23', '2024-07-26 16:19:23');

-- --------------------------------------------------------

--
-- Structure de la table `training`
--

DROP TABLE IF EXISTS `training`;
CREATE TABLE `training` (
  `id` int(11) NOT NULL,
  `name` varchar(180) NOT NULL,
  `category_id` int(11) NOT NULL,
  `prefix` varchar(50) DEFAULT NULL,
  `rev` varchar(16) DEFAULT NULL,
  `course_id` int(11) DEFAULT NULL,
  `department_id` int(11) NOT NULL DEFAULT 0,
  `subdepartment_id` int(11) DEFAULT NULL,
  `location_id` int(11) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `details` text DEFAULT NULL,
  `documents` text NOT NULL DEFAULT 'a:0:{}',
  `company_id` int(11) DEFAULT NULL,
  `requires_theory` tinyint(1) NOT NULL DEFAULT 0,
  `requires_practice` tinyint(1) NOT NULL DEFAULT 0,
  `duration_th` int(11) NOT NULL DEFAULT 0,
  `duration_pr` int(11) NOT NULL DEFAULT 0,
  `cost` decimal(10,2) NOT NULL DEFAULT 0.00,
  `refresh` int(11) DEFAULT 0,
  `training_type` int(11) DEFAULT NULL,
  `platform_id` int(11) NOT NULL DEFAULT 1,
  `needs_exam_th` tinyint(1) NOT NULL DEFAULT 0,
  `needs_exam_pr` tinyint(1) NOT NULL DEFAULT 0,
  `training_category_id` int(11) NOT NULL DEFAULT 0,
  `result` int(11) NOT NULL DEFAULT 1,
  `threshold` int(11) NOT NULL DEFAULT 80,
  `randomize` tinyint(1) NOT NULL DEFAULT 0,
  `disable` tinyint(1) NOT NULL DEFAULT 0,
  `interforce_training_id` int(11) NOT NULL DEFAULT 0,
  `interforce_procedure_id` varchar(64) DEFAULT NULL,
  `max_attendancy` int(11) NOT NULL DEFAULT 0,
  `paid` tinyint(1) NOT NULL DEFAULT 0,
  `self_assign` tinyint(1) NOT NULL DEFAULT 0,
  `contractor_assign` tinyint(1) NOT NULL DEFAULT 0,
  `stripe_prod_id` varchar(64) DEFAULT NULL,
  `stripe_price_id` varchar(64) DEFAULT NULL,
  `under_revision` tinyint(4) NOT NULL DEFAULT 0,
  `under_revision_by` varchar(1536) NOT NULL DEFAULT 'a:0:{}',
  `form_id` int(11) NOT NULL DEFAULT 0,
  `training_level_id` int(11) NOT NULL DEFAULT 0,
  `task_video_restrict_fstforward` tinyint(1) NOT NULL DEFAULT 0,
  `is_immutable` tinyint(1) NOT NULL DEFAULT 0,
  `equipement_id` int(11) NOT NULL DEFAULT 0,
  `is_grantable` tinyint(1) NOT NULL DEFAULT 0,
  `cost_redistribution` tinyint(1) NOT NULL DEFAULT 0,
  `survey_id` int(11) NOT NULL DEFAULT 0,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `signer_id` int(11) NOT NULL DEFAULT 0,
  `creator_id` int(11) NOT NULL,
  `major_update` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `training`
--

INSERT INTO `training` (`id`, `name`, `category_id`, `prefix`, `rev`, `course_id`, `department_id`, `subdepartment_id`, `location_id`, `image`, `details`, `documents`, `company_id`, `requires_theory`, `requires_practice`, `duration_th`, `duration_pr`, `cost`, `refresh`, `training_type`, `platform_id`, `needs_exam_th`, `needs_exam_pr`, `training_category_id`, `result`, `threshold`, `randomize`, `disable`, `interforce_training_id`, `interforce_procedure_id`, `max_attendancy`, `paid`, `self_assign`, `contractor_assign`, `stripe_prod_id`, `stripe_price_id`, `under_revision`, `under_revision_by`, `form_id`, `training_level_id`, `task_video_restrict_fstforward`, `is_immutable`, `equipement_id`, `is_grantable`, `cost_redistribution`, `survey_id`, `active`, `signer_id`, `creator_id`, `major_update`, `created_at`, `updated_at`) VALUES
(1, 'Test 1', 1, 'pref', '1', 1, 1, 1, 1, 'a:1:{s:20:\"breeze_login.png\";s:91:\"public/images/09847cc5a062c4439983b5494a02371a/n70ohu4eIAtkaTvt7i0m6L26cRj5rJAbvoBBYx6z.png\";}', 'Test', 'a:2:{s:16:\"breeze_login.png\";s:94:\"public/documents/09847cc5a062c4439983b5494a02371a/NWNVFnf5gwrvk3kUbzrEtqJCpRmcajB4X4eCAdgC.png\";s:19:\"breeze_register.png\";s:94:\"public/documents/09847cc5a062c4439983b5494a02371a/wrCYH20GM33lNbfQCicoKtQyKHcApKcXEAKZHMoy.png\";}', 1, 1, 1, 3600, 1800, 10.00, 1, 1, 1, 1, 1, 1, 1, 80, 1, 1, 0, NULL, 1, 1, 1, 1, NULL, NULL, 0, 'a:0:{}', 1, 8, 1, 1, 26, 1, 1, 1, 1, 1, 1, 0, '2024-07-13 07:30:11', '2024-09-09 18:49:26'),
(2, 'Test 2', 2, 'pref2', '1', NULL, 2, 1, 1, NULL, 'Test', 'a:0:{}', 1, 0, 0, 3600, 1800, 0.00, 0, NULL, 1, 0, 0, 1, 1, 80, 0, 0, 0, NULL, 0, 1, 0, 0, NULL, NULL, 0, 'a:0:{}', 2, 6, 0, 0, 26, 0, 0, 0, 1, 2, 1, 0, '2024-07-13 07:30:44', '2024-08-18 05:16:11'),
(3, 'Test 3', 3, 'pref3', '1', NULL, 3, 5, 8, NULL, 'Test', 'a:0:{}', 1, 0, 0, 3600, 1800, 0.00, 0, NULL, 1, 0, 0, 1, 1, 80, 0, 1, 0, NULL, 0, 0, 0, 0, NULL, NULL, 0, 'a:0:{}', 6, 2, 0, 0, 1, 0, 0, 0, 1, 2, 1, 0, '2024-07-13 07:30:58', '2024-07-27 17:29:51'),
(4, 'Test 4', 4, 'pref4', '1', NULL, 1, 1, 1, NULL, 'Test', 'a:0:{}', 1, 0, 0, 3600, 1800, 0.00, 0, NULL, 2, 0, 0, 1, 1, 80, 0, 0, 0, NULL, 0, 0, 0, 0, NULL, NULL, 0, 'a:0:{}', 1, 1, 0, 0, 2, 0, 0, 0, 1, 1, 1, 0, '2024-07-13 07:30:58', '2024-07-27 17:29:54'),
(5, 'Test 5', 5, 'pref5', '1', NULL, 1, 4, 1, NULL, 'Test', 'a:0:{}', 1, 0, 0, 3600, 1800, 0.00, 0, NULL, 2, 0, 0, 1, 1, 80, 0, 0, 0, NULL, 0, 0, 0, 0, NULL, NULL, 0, 'a:0:{}', 5, 3, 0, 0, 1, 0, 0, 0, 1, 3, 1, 0, '2024-07-13 07:30:58', '2024-09-02 03:10:27'),
(6, 'Test 6', 6, 'pref6', '1', NULL, 6, 1, 3, NULL, 'Test', 'a:0:{}', 1, 0, 0, 3600, 1800, 0.00, 0, NULL, 1, 0, 0, 1, 1, 80, 0, 0, 0, NULL, 0, 0, 0, 0, NULL, NULL, 0, 'a:0:{}', 1, 1, 0, 0, 3, 0, 0, 0, 1, 1, 1, 0, '2024-07-13 07:30:58', '2024-07-27 17:30:00'),
(7, 'Test 7', 1, 'Test7', '1', NULL, 1, 1, 1, NULL, 'Test', 'a:0:{}', 1, 0, 0, 3600, 1800, 0.00, 0, NULL, 1, 0, 0, 1, 1, 80, 0, 0, 0, NULL, 0, 0, 0, 0, NULL, NULL, 0, 'a:0:{}', 1, 1, 0, 1, 1, 0, 0, 0, 1, 1, 1, 0, '2024-07-13 07:30:11', '2024-07-27 17:30:03'),
(8, 'Dev', 1, 'Dev', '12', NULL, 1, 1, 1, NULL, 'Test', 'a:0:{}', 12, 0, 0, 0, 0, 0.00, 0, NULL, 1, 0, 0, 0, 1, 80, 0, 0, 0, NULL, 0, 1, 1, 0, NULL, NULL, 0, 'a:0:{}', 2, 0, 0, 0, 26, 0, 0, 0, 1, 1, 1, 0, '2024-07-17 03:57:44', '2024-07-27 17:39:03'),
(11, 'Test PRocedure', 2, 'PRO', NULL, NULL, 1, 2, NULL, NULL, 'Test', 'a:0:{}', 1, 0, 0, 0, 0, 0.00, 1, NULL, 1, 0, 0, 0, 1, 80, 0, 0, 0, NULL, 0, 0, 0, 0, NULL, NULL, 0, 'a:0:{}', 0, 0, 0, 0, 0, 0, 0, 0, 1, 0, 1, 0, '2024-08-18 15:44:14', '2024-08-18 15:44:14'),
(12, 'Test Booklet', 3, 'BOOKLET', NULL, NULL, 2, 1, NULL, 'a:1:{s:11:\"laravel.png\";s:91:\"public/images/09847cc5a062c4439983b5494a02371a/JMamHJ2zGA15IESRmZm6BR0oMHBsr2ktE8C3KFvm.png\";}', 'est dsdfff', 'a:0:{}', 1, 0, 0, 0, 0, 0.00, 544, NULL, 1, 0, 0, 0, 2, 80, 0, 0, 0, NULL, 0, 0, 0, 0, NULL, NULL, 0, 'a:0:{}', 0, 0, 0, 0, 26, 0, 0, 0, 1, 0, 1, 0, '2024-08-18 17:12:30', '2024-08-18 17:12:30'),
(13, 'Test PS', 5, 'PS', NULL, NULL, 2, 2, NULL, NULL, 'Test', 'a:0:{}', 1, 0, 0, 0, 0, 0.00, 54545, NULL, 3, 0, 0, 0, 1, 80, 0, 0, 0, NULL, 0, 0, 0, 0, NULL, NULL, 0, 'a:0:{}', 0, 0, 0, 0, 27, 0, 0, 0, 1, 0, 1, 0, '2024-08-18 17:28:45', '2024-08-18 17:28:45'),
(14, 'Test PRocedure 2', 2, 'PRO2', NULL, NULL, 0, NULL, NULL, NULL, NULL, 'a:0:{}', 1, 0, 0, 0, 0, 0.00, 4545, NULL, 1, 0, 0, 0, 1, 80, 0, 0, 0, NULL, 0, 0, 0, 0, NULL, NULL, 0, 'a:0:{}', 0, 0, 0, 0, 0, 0, 0, 0, 1, 0, 1, 0, '2024-08-21 17:15:38', '2024-08-21 17:15:38');

-- --------------------------------------------------------

--
-- Structure de la table `training_categories`
--

DROP TABLE IF EXISTS `training_categories`;
CREATE TABLE `training_categories` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `company_id` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `training_categories`
--

INSERT INTO `training_categories` (`id`, `name`, `company_id`, `created_at`, `updated_at`) VALUES
(1, 'Test 1', 1, '2024-07-26 16:52:13', '2024-07-26 16:52:13'),
(2, 'Test 2 d', 1, '2024-07-26 16:52:31', '2024-07-26 18:37:17'),
(3, 'Test 3', 1, '2024-07-26 18:07:37', '2024-07-26 18:07:37');

-- --------------------------------------------------------

--
-- Structure de la table `training_costs`
--

DROP TABLE IF EXISTS `training_costs`;
CREATE TABLE `training_costs` (
  `id` int(11) NOT NULL,
  `presentiel_id` int(11) NOT NULL,
  `cost` decimal(10,2) NOT NULL DEFAULT 0.00,
  `type` int(11) NOT NULL,
  `date` date DEFAULT NULL,
  `notes` text NOT NULL DEFAULT '',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `training_cost_types`
--

DROP TABLE IF EXISTS `training_cost_types`;
CREATE TABLE `training_cost_types` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `company_id` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `training_cost_types`
--

INSERT INTO `training_cost_types` (`id`, `name`, `company_id`, `created_at`, `updated_at`) VALUES
(1, 'Indemnité de formation', 1, '2024-08-31 14:14:29', '2024-08-31 14:14:29'),
(2, 'Panier repas', 1, '2024-08-31 14:14:29', '2024-08-31 14:14:29'),
(3, 'type malala', 1, '2024-08-31 14:14:29', '2024-08-31 14:14:29'),
(4, 'Test Henri', 15, '2024-08-31 14:14:29', '2024-08-31 14:14:29'),
(6, 'Hébergement', 15, '2024-08-31 14:14:29', '2024-08-31 14:14:29'),
(7, 'Repas', 15, '2024-08-31 14:14:29', '2024-08-31 14:14:29'),
(8, 'Formateur', 15, '2024-08-31 14:14:29', '2024-08-31 14:14:29'),
(9, 'Formation', 15, '2024-08-31 14:14:29', '2024-08-31 14:14:29'),
(10, 'Base', 15, '2024-08-31 14:14:29', '2024-08-31 14:14:29');

-- --------------------------------------------------------

--
-- Structure de la table `training_demand`
--

DROP TABLE IF EXISTS `training_demand`;
CREATE TABLE `training_demand` (
  `id` int(11) NOT NULL,
  `applicant_id` int(11) DEFAULT NULL COMMENT 'users',
  `demand_date` date NOT NULL DEFAULT current_timestamp(),
  `user_id` int(11) DEFAULT NULL,
  `training_id` int(11) DEFAULT NULL,
  `status` varchar(255) DEFAULT 'pending',
  `decision_date` date DEFAULT NULL,
  `decision_made` varchar(255) DEFAULT NULL,
  `completed_date` date DEFAULT NULL,
  `not_completed_date` date DEFAULT NULL,
  `company_id` int(11) NOT NULL,
  `start_date` date DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `level2` varchar(512) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `level3` varchar(512) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `refusal_raison_level2` text DEFAULT NULL,
  `refusal_raison_level3` text DEFAULT NULL,
  `is_closed` tinyint(4) DEFAULT NULL,
  `team_id` int(11) DEFAULT NULL,
  `description` varchar(2048) DEFAULT NULL,
  `presentiel_id` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `training_demand`
--

INSERT INTO `training_demand` (`id`, `applicant_id`, `demand_date`, `user_id`, `training_id`, `status`, `decision_date`, `decision_made`, `completed_date`, `not_completed_date`, `company_id`, `start_date`, `location`, `level2`, `level3`, `refusal_raison_level2`, `refusal_raison_level3`, `is_closed`, `team_id`, `description`, `presentiel_id`, `created_at`, `updated_at`) VALUES
(1, 5, '2024-08-27', 1, 1, 'pending', '2024-08-28', 'ddd', '2024-08-28', '2024-08-28', 1, '2024-08-25', 'jjj', '1', '3', 'test', 'test', NULL, NULL, NULL, 1, '2024-08-27 16:41:55', '2024-08-27 16:41:55'),
(2, 5, '2024-08-14', 1, 2, 'approved', '2024-08-28', 'dsdf', '2024-08-01', '2024-08-28', 1, '2024-08-25', 'jjj', '1', '3', 'test', 'test', NULL, NULL, NULL, 1, '2024-08-27 16:42:27', '2024-08-27 16:43:31');

-- --------------------------------------------------------

--
-- Structure de la table `training_demand_levels`
--

DROP TABLE IF EXISTS `training_demand_levels`;
CREATE TABLE `training_demand_levels` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `level` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `linked_above` text DEFAULT NULL,
  `req_step1_notification` tinyint(1) NOT NULL DEFAULT 1,
  `req_step2_notification` tinyint(1) NOT NULL DEFAULT 1,
  `req_step3_notification` tinyint(1) NOT NULL DEFAULT 1,
  `req_step4_notification` tinyint(1) NOT NULL DEFAULT 1,
  `trdem_step1_notification` tinyint(1) NOT NULL DEFAULT 1,
  `trdem_step2_notification` tinyint(1) NOT NULL DEFAULT 1,
  `trdem_step3_notification` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `training_demand_users`
--

DROP TABLE IF EXISTS `training_demand_users`;
CREATE TABLE `training_demand_users` (
  `id` int(11) NOT NULL,
  `training_demand_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `training_group`
--

DROP TABLE IF EXISTS `training_group`;
CREATE TABLE `training_group` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `type` int(11) NOT NULL DEFAULT 0,
  `prefix` varchar(64) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `interforce_profile_id` int(11) NOT NULL DEFAULT 0,
  `under_revision` tinyint(4) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `training_group_types`
--

DROP TABLE IF EXISTS `training_group_types`;
CREATE TABLE `training_group_types` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Structure de la table `training_levels`
--

DROP TABLE IF EXISTS `training_levels`;
CREATE TABLE `training_levels` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `company_id` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `training_levels`
--

INSERT INTO `training_levels` (`id`, `name`, `company_id`, `created_at`, `updated_at`) VALUES
(1, 'Niveau 1', 19, '2024-07-14 12:41:09', '2024-07-14 12:41:09'),
(2, 'Niveau 2', 19, '2024-07-14 12:41:09', '2024-07-14 12:41:09'),
(3, 'niveau de formation', 19, '2024-07-14 12:41:09', '2024-07-14 12:41:09'),
(4, 'Cursus ', 24, '2024-07-14 12:41:09', '2024-07-14 12:41:09'),
(5, 'Adhoc', 24, '2024-07-14 12:41:09', '2024-07-14 12:41:09'),
(6, 'Niveau 1', 1, '2024-07-14 12:41:09', '2024-07-14 12:41:09'),
(7, 'Niveau 2', 1, '2024-07-14 12:41:09', '2024-07-14 12:41:09'),
(8, 'Niveau de formation', 1, '2024-07-14 12:41:09', '2024-07-27 05:37:56');

-- --------------------------------------------------------

--
-- Structure de la table `training_locations`
--

DROP TABLE IF EXISTS `training_locations`;
CREATE TABLE `training_locations` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `company_id` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `training_locations`
--

INSERT INTO `training_locations` (`id`, `name`, `company_id`, `created_at`, `updated_at`) VALUES
(1, 'Web NSC', 0, '2024-07-05 22:31:56', '2024-07-05 23:07:50'),
(2, 'Salle démo PAELO', 0, '2024-07-05 22:33:01', '2024-07-05 23:08:08');

-- --------------------------------------------------------

--
-- Structure de la table `training_modules`
--

DROP TABLE IF EXISTS `training_modules`;
CREATE TABLE `training_modules` (
  `id` int(11) NOT NULL,
  `training_id` int(11) NOT NULL,
  `module_id` int(11) NOT NULL,
  `order` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `training_modules`
--

INSERT INTO `training_modules` (`id`, `training_id`, `module_id`, `order`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, '2024-07-18 15:24:16', '2024-08-16 17:39:52'),
(4, 1, 5, 2, '2024-07-18 20:02:01', '2024-08-16 17:39:52'),
(6, 1, 6, 3, '2024-07-20 06:06:56', '2024-07-20 13:19:24'),
(10, 1, 13, 4, '2024-07-20 13:21:08', '2024-07-20 13:21:08'),
(11, 1, 9, 5, '2024-08-14 16:02:21', '2024-08-14 16:02:21'),
(12, 14, 17, 1, '2024-08-21 17:15:39', '2024-08-21 17:15:39');

--
-- Déclencheurs `training_modules`
--
DROP TRIGGER IF EXISTS `training_modules_before_insert`;
DELIMITER $$
CREATE TRIGGER `training_modules_before_insert` BEFORE INSERT ON `training_modules` FOR EACH ROW BEGIN

	SET @max_order = (SELECT MAX(`order`) FROM training_modules WHERE training_id = NEW.training_id);
    SET NEW.order = IFNULL(@max_order, 0) + 1;
    
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Structure de la table `training_result`
--

DROP TABLE IF EXISTS `training_result`;
CREATE TABLE `training_result` (
  `id` int(11) NOT NULL,
  `name` varchar(20) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `training_result`
--

INSERT INTO `training_result` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'Attestation', '2024-07-14 12:32:19', '2024-07-14 12:32:19'),
(2, 'Certification', '2024-07-14 12:32:19', '2024-07-14 12:32:19');

-- --------------------------------------------------------

--
-- Structure de la table `training_selection`
--

DROP TABLE IF EXISTS `training_selection`;
CREATE TABLE `training_selection` (
  `id` int(11) NOT NULL,
  `training_group_id` int(11) NOT NULL,
  `training_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `training_services`
--

DROP TABLE IF EXISTS `training_services`;
CREATE TABLE `training_services` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `competency_id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `curriculum` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `updates`
--

DROP TABLE IF EXISTS `updates`;
CREATE TABLE `updates` (
  `id` int(11) NOT NULL,
  `number` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `status` varchar(20) NOT NULL,
  `date` date DEFAULT NULL,
  `filename` varchar(255) DEFAULT NULL,
  `filepath` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `updates`
--

INSERT INTO `updates` (`id`, `number`, `description`, `status`, `date`, `filename`, `filepath`, `created_at`, `updated_at`) VALUES
(1, 'PAELO-001', 'Mise en place de l\'environnement', 'Installed', '2024-06-10', NULL, NULL, '2024-07-05 03:46:42', '2024-07-05 03:46:42'),
(2, 'PAELO-002', 'Migration de IIS vers Laravel 11', 'Comming', '2024-06-17', NULL, NULL, '2024-07-05 03:46:42', '2024-07-05 03:46:42');

-- --------------------------------------------------------

--
-- Structure de la table `updates_roles`
--

DROP TABLE IF EXISTS `updates_roles`;
CREATE TABLE `updates_roles` (
  `id` int(11) NOT NULL,
  `update_id` int(11) DEFAULT NULL,
  `role_id` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `updates_roles`
--

INSERT INTO `updates_roles` (`id`, `update_id`, `role_id`, `created_at`, `updated_at`) VALUES
(1, 1, 7, '2024-06-23 13:29:58', '2024-06-23 13:29:58'),
(2, 1, 1, '2024-06-23 13:29:58', '2024-06-23 13:29:58'),
(3, 2, 1, '2024-06-23 13:29:58', '2024-06-23 13:29:58');

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `uid` varchar(64) NOT NULL DEFAULT '',
  `fname` varchar(60) NOT NULL DEFAULT '',
  `lname` varchar(60) NOT NULL DEFAULT '',
  `username` varchar(64) NOT NULL DEFAULT '',
  `password` char(64) NOT NULL DEFAULT '',
  `password_ref` varchar(64) DEFAULT NULL,
  `name` varchar(255) NOT NULL DEFAULT '',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `remember_token` char(100) NOT NULL DEFAULT '',
  `authkey` char(50) DEFAULT NULL,
  `authkey_expiry` int(11) NOT NULL DEFAULT 0,
  `password_reset_token` varchar(255) DEFAULT NULL,
  `status` smallint(6) NOT NULL DEFAULT 0,
  `email` varchar(255) DEFAULT NULL,
  `email2` varchar(50) DEFAULT NULL,
  `ref` varchar(64) NOT NULL DEFAULT '',
  `lang` varchar(2) NOT NULL DEFAULT 'fr',
  `company_id` int(11) DEFAULT NULL,
  `department_id` int(11) DEFAULT NULL,
  `work_id` int(11) DEFAULT NULL,
  `sex` tinyint(1) DEFAULT NULL,
  `datestart` date DEFAULT NULL,
  `datestop` date DEFAULT NULL,
  `division` int(11) DEFAULT NULL,
  `subdepartment_id` int(11) DEFAULT NULL,
  `employer_id` int(11) DEFAULT NULL,
  `location_id` int(11) DEFAULT NULL,
  `section_id` int(11) DEFAULT NULL,
  `minority` tinyint(1) DEFAULT NULL,
  `job_status` int(11) DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `dateofbirth` date DEFAULT NULL,
  `person_id` varchar(64) DEFAULT NULL,
  `password_plain` varchar(64) DEFAULT NULL,
  `logins` int(11) NOT NULL DEFAULT 0,
  `cat1` int(11) NOT NULL DEFAULT 0,
  `cat2` int(11) NOT NULL DEFAULT 0,
  `cat3` int(11) NOT NULL DEFAULT 0,
  `cat4` int(11) NOT NULL DEFAULT 0,
  `cat5` int(11) NOT NULL DEFAULT 0,
  `cat6` int(11) NOT NULL DEFAULT 0,
  `cat7` int(11) NOT NULL DEFAULT 0,
  `cat8` int(11) NOT NULL DEFAULT 0,
  `cat9` int(11) NOT NULL DEFAULT 0,
  `iscontractor` tinyint(1) NOT NULL DEFAULT 0,
  `nas` int(3) DEFAULT NULL,
  `cross_id` int(11) NOT NULL DEFAULT 0,
  `use_automatic_matricule` tinyint(4) DEFAULT NULL,
  `stripe_session_id` varchar(128) DEFAULT NULL,
  `stripe_session_users` text DEFAULT NULL,
  `team_id` int(11) DEFAULT NULL,
  `is_procedure_resp` tinyint(1) NOT NULL DEFAULT 0,
  `is_lockout_resp` tinyint(1) NOT NULL DEFAULT 0,
  `access_demande_courriel` varchar(64) DEFAULT NULL,
  `access_contact_courriel` varchar(64) DEFAULT NULL,
  `access_traininggroup` int(11) DEFAULT NULL,
  `access_traininggroup_done` tinyint(1) NOT NULL DEFAULT 0,
  `access_traininggroup_date` date DEFAULT NULL,
  `stripe_customer_id` varchar(64) DEFAULT NULL,
  `employe_category_id` int(11) DEFAULT NULL,
  `place_of_birth_id` int(11) DEFAULT NULL,
  `is_deleted` tinyint(4) NOT NULL DEFAULT 0,
  `failed_logins` int(11) NOT NULL DEFAULT 0,
  `goal_resp_level` enum('PRINCIPALE','CHEF','') DEFAULT NULL,
  `capterra_review` tinyint(4) NOT NULL DEFAULT 0,
  `capterra_review_date` date DEFAULT NULL,
  `security_question_id` int(11) NOT NULL DEFAULT 0,
  `security_answer` varchar(255) NOT NULL DEFAULT '''''',
  `last_login` date DEFAULT NULL,
  `is_adminreq` tinyint(1) NOT NULL DEFAULT 0,
  `port_attach_id` int(11) DEFAULT NULL,
  `adress` varchar(255) DEFAULT NULL,
  `phone_number` varchar(50) DEFAULT NULL,
  `position` varchar(255) DEFAULT NULL,
  `emergency_contact` varchar(255) DEFAULT NULL,
  `emergency_phone_number` varchar(50) DEFAULT NULL,
  `supervisor` varchar(255) DEFAULT NULL,
  `last_login_at` datetime DEFAULT NULL,
  `last_login_ip` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id`, `uid`, `fname`, `lname`, `username`, `password`, `password_ref`, `name`, `email_verified_at`, `remember_token`, `authkey`, `authkey_expiry`, `password_reset_token`, `status`, `email`, `email2`, `ref`, `lang`, `company_id`, `department_id`, `work_id`, `sex`, `datestart`, `datestop`, `division`, `subdepartment_id`, `employer_id`, `location_id`, `section_id`, `minority`, `job_status`, `avatar`, `dateofbirth`, `person_id`, `password_plain`, `logins`, `cat1`, `cat2`, `cat3`, `cat4`, `cat5`, `cat6`, `cat7`, `cat8`, `cat9`, `iscontractor`, `nas`, `cross_id`, `use_automatic_matricule`, `stripe_session_id`, `stripe_session_users`, `team_id`, `is_procedure_resp`, `is_lockout_resp`, `access_demande_courriel`, `access_contact_courriel`, `access_traininggroup`, `access_traininggroup_done`, `access_traininggroup_date`, `stripe_customer_id`, `employe_category_id`, `place_of_birth_id`, `is_deleted`, `failed_logins`, `goal_resp_level`, `capterra_review`, `capterra_review_date`, `security_question_id`, `security_answer`, `last_login`, `is_adminreq`, `port_attach_id`, `adress`, `phone_number`, `position`, `emergency_contact`, `emergency_phone_number`, `supervisor`, `last_login_at`, `last_login_ip`, `created_at`, `updated_at`) VALUES
(1, 'super_trainer', 'Super trainer', 'TEST', 'super_trainer', '$2y$12$gPrvP5U.Qidk.8rjZmJzSus7NZFt.OkfuRiAbyO0nsWsYOBDbjO6.', 'super_trainer', 'Super Trainer', NULL, 'MYqf8CT68bHoRQ4zR5K06piiEYcOsCpUxUQXkGjWsk70CaTp0tIAIjCgfn0T', NULL, 0, NULL, 1, 'super_trainer@gmail.com', NULL, 'super_trainer', 'en', 1, 1, 1, NULL, NULL, NULL, 1, 1, 1, 1, 1, NULL, NULL, 'avatars/rncoj6jgRHByzNNqKgsflU9TvCe6aKnwduQbarR5.png', NULL, '1', NULL, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, 1, NULL, NULL, NULL, NULL, 1, 1, NULL, NULL, NULL, 0, NULL, NULL, 1, NULL, 0, 0, NULL, 0, NULL, 0, '', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2024-09-09 18:41:55', '172.18.0.1', '2024-06-15 14:27:02', '2024-09-09 18:41:55'),
(2, 'supervisor', 'Supervisor', 'TEST', 'supervisor', '$2y$12$gPrvP5U.Qidk.8rjZmJzSus7NZFt.OkfuRiAbyO0nsWsYOBDbjO6.', 'supervisor', 'Supervisor', NULL, '', NULL, 0, NULL, 0, 'supervisor@gmail.com', NULL, 'supervisor', 'fr', 1, 13, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, 0, NULL, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, 0, 0, NULL, 0, NULL, 0, '', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2024-06-15 14:27:02', '2024-09-04 18:29:20'),
(3, 'instructor', 'Instructor', 'TEST', 'instructor', '$2y$12$gPrvP5U.Qidk.8rjZmJzSus7NZFt.OkfuRiAbyO0nsWsYOBDbjO6.', 'instructor', 'Instructor', NULL, '', NULL, 0, NULL, 0, 'instructor@gmail.com', NULL, 'instructor', 'fr', 1, 7, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, 0, NULL, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, 0, 0, NULL, 0, NULL, 0, '', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2024-07-06 16:48:27', '172.18.0.1', '2024-06-15 14:27:02', '2024-09-04 18:29:17'),
(4, 'trainee', 'Trainee', 'TEST', 'trainee', '$2y$12$gPrvP5U.Qidk.8rjZmJzSus7NZFt.OkfuRiAbyO0nsWsYOBDbjO6.', 'trainee', 'Trainee', NULL, '', NULL, 0, NULL, 0, 'trainee@gmail.com', NULL, 'trainee', 'fr', 1, 8, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, 0, NULL, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, 0, 0, NULL, 0, NULL, 0, '', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2024-07-06 16:48:59', '172.18.0.1', '2024-06-15 14:27:02', '2024-09-04 18:29:03'),
(5, 'trainer', 'Trainer', 'TEST', 'trainer', '$2y$12$gPrvP5U.Qidk.8rjZmJzSus7NZFt.OkfuRiAbyO0nsWsYOBDbjO6.', 'trainer', 'Trainer', NULL, '', NULL, 0, NULL, 0, 'trainer@gmail.com', NULL, 'trainer', 'fr', 1, 9, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, 0, NULL, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, 0, 0, NULL, 0, NULL, 0, '', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2024-07-06 16:49:29', '172.18.0.1', '2024-06-15 14:27:02', '2024-09-04 18:29:10'),
(6, 'contractor_responsible', 'Contractor responsible', 'TEST', 'contractor_responsible', '$2y$12$gPrvP5U.Qidk.8rjZmJzSus7NZFt.OkfuRiAbyO0nsWsYOBDbjO6.', 'contractor_responsible', 'Contractor responsible', NULL, '', NULL, 0, NULL, 0, 'contractor_responsible@gmail.com', NULL, 'contractor_responsible', 'fr', 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, 0, NULL, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, 0, 0, NULL, 0, NULL, 0, '', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2024-06-15 14:27:02', '2024-09-04 18:29:14'),
(7, 'administrator', 'Administrator', 'TEST', 'administrator', '$2y$12$gPrvP5U.Qidk.8rjZmJzSus7NZFt.OkfuRiAbyO0nsWsYOBDbjO6.', 'administrator', 'Administrator', NULL, '', NULL, 0, NULL, 0, 'administrator@gmail.com', NULL, 'administrator', 'fr', 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, 0, NULL, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, 0, 0, NULL, 0, NULL, 0, '', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2024-07-16 03:39:42', '172.18.0.1', '2024-06-15 14:27:02', '2024-07-16 03:39:42');

-- --------------------------------------------------------

--
-- Structure de la table `users_roles`
--

DROP TABLE IF EXISTS `users_roles`;
CREATE TABLE `users_roles` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `role_id` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `users_roles`
--

INSERT INTO `users_roles` (`id`, `user_id`, `role_id`, `created_at`, `updated_at`) VALUES
(1, 1, 1, '2024-06-15 14:38:57', '2024-06-15 14:39:13'),
(2, 2, 2, '2024-06-15 14:40:30', '2024-06-15 14:40:30'),
(3, 3, 3, '2024-06-15 14:40:30', '2024-06-15 14:40:30'),
(4, 4, 4, '2024-06-15 14:40:30', '2024-06-15 14:40:30'),
(5, 5, 5, '2024-06-15 14:40:30', '2024-06-15 14:40:30'),
(6, 6, 6, '2024-06-15 14:40:30', '2024-06-15 14:40:30'),
(7, 7, 7, '2024-06-15 14:40:30', '2024-06-15 14:40:30');

-- --------------------------------------------------------

--
-- Structure de la table `users_settings`
--

DROP TABLE IF EXISTS `users_settings`;
CREATE TABLE `users_settings` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `theme` enum('light','dark') NOT NULL DEFAULT 'light',
  `direction` enum('ltr','rtl') NOT NULL DEFAULT 'ltr',
  `color_theme` enum('Blue_Theme','Aqua_Theme','Purple_Theme','Green_Theme','Cyan_Theme','Orange_Theme') NOT NULL DEFAULT 'Blue_Theme',
  `layout` enum('vertical','horizontal') NOT NULL DEFAULT 'vertical',
  `boxed_layout` enum('false','true') NOT NULL DEFAULT 'true',
  `sidebar_type` enum('full','mini-sidebar') NOT NULL DEFAULT 'full',
  `card_border` enum('false','true') NOT NULL DEFAULT 'false',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `users_settings`
--

INSERT INTO `users_settings` (`id`, `user_id`, `theme`, `direction`, `color_theme`, `layout`, `boxed_layout`, `sidebar_type`, `card_border`, `created_at`, `updated_at`) VALUES
(0, 0, 'light', 'ltr', 'Blue_Theme', 'vertical', 'true', 'full', 'true', '2024-07-03 17:36:17', '2024-07-04 03:44:38'),
(1, 1, 'light', 'ltr', 'Cyan_Theme', 'vertical', 'false', 'full', 'true', '2024-07-03 17:37:14', '2024-07-25 03:51:34'),
(3, 3, 'light', 'ltr', 'Blue_Theme', 'vertical', 'true', 'full', 'false', '2024-07-06 16:48:27', '2024-07-06 16:48:27'),
(4, 4, 'light', 'ltr', 'Blue_Theme', 'vertical', 'true', 'full', 'false', '2024-07-06 16:48:59', '2024-07-06 16:48:59'),
(5, 5, 'light', 'ltr', 'Blue_Theme', 'vertical', 'true', 'full', 'false', '2024-07-06 16:49:29', '2024-07-06 16:49:29'),
(7, 7, 'light', 'ltr', 'Blue_Theme', 'vertical', 'true', 'full', 'false', '2024-07-09 03:08:31', '2024-07-11 03:24:13');

-- --------------------------------------------------------

--
-- Structure de la table `user_competencies`
--

DROP TABLE IF EXISTS `user_competencies`;
CREATE TABLE `user_competencies` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `competency_id` int(11) NOT NULL,
  `service_id` int(11) NOT NULL,
  `date` date NOT NULL,
  `certification` varchar(255) DEFAULT NULL,
  `company_id` int(11) NOT NULL,
  `validity` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `user_forms`
--

DROP TABLE IF EXISTS `user_forms`;
CREATE TABLE `user_forms` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `form_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `completed` tinyint(4) DEFAULT 0,
  `completed_date` date DEFAULT NULL,
  `active` tinyint(4) NOT NULL DEFAULT 1,
  `notification` tinyint(4) DEFAULT 0,
  `answers` mediumtext DEFAULT NULL,
  `modified` tinyint(11) NOT NULL DEFAULT 0,
  `images` mediumtext DEFAULT NULL,
  `assigned_training_id` int(11) NOT NULL DEFAULT 0,
  `signature` text DEFAULT NULL,
  `signature_i` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `signature_s` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `user_forms`
--

INSERT INTO `user_forms` (`id`, `user_id`, `form_id`, `category_id`, `completed`, `completed_date`, `active`, `notification`, `answers`, `modified`, `images`, `assigned_training_id`, `signature`, `signature_i`, `signature_s`, `created_at`, `updated_at`) VALUES
(1, 1, 6, 7, 0, '2024-09-19', 1, 0, NULL, 0, NULL, 1, NULL, NULL, NULL, '2024-09-02 03:42:40', '2024-09-09 19:31:04'),
(2, 1, 6, 8, 0, '2024-09-18', 1, 0, NULL, 0, NULL, 0, NULL, NULL, NULL, '2024-09-02 03:42:40', '2024-09-02 03:42:40'),
(3, 1, 6, 9, 0, '2024-09-18', 1, 0, NULL, 0, NULL, 0, NULL, NULL, NULL, '2024-09-02 03:42:40', '2024-09-02 03:42:40');

-- --------------------------------------------------------

--
-- Structure de la table `user_groups`
--

DROP TABLE IF EXISTS `user_groups`;
CREATE TABLE `user_groups` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `group_id` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `user_reports`
--

DROP TABLE IF EXISTS `user_reports`;
CREATE TABLE `user_reports` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `report_id` int(11) NOT NULL,
  `completed` tinyint(4) DEFAULT 0,
  `completed_date` date DEFAULT NULL,
  `active` tinyint(4) NOT NULL DEFAULT 1,
  `notification` tinyint(4) DEFAULT 0,
  `modified` tinyint(11) NOT NULL DEFAULT 0,
  `localisation` varchar(255) DEFAULT NULL,
  `responsible` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `date` date DEFAULT NULL,
  `hour` time DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `user_reports`
--

INSERT INTO `user_reports` (`id`, `user_id`, `report_id`, `completed`, `completed_date`, `active`, `notification`, `modified`, `localisation`, `responsible`, `date`, `hour`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 0, '2024-09-03', 1, 0, 0, NULL, '', NULL, NULL, '2024-09-02 03:49:08', '2024-09-02 03:49:08'),
(2, 1, 2, 0, '2024-09-03', 1, 0, 0, NULL, '', NULL, NULL, '2024-09-02 03:49:08', '2024-09-02 03:49:08');

-- --------------------------------------------------------

--
-- Structure de la table `user_report_tasks`
--

DROP TABLE IF EXISTS `user_report_tasks`;
CREATE TABLE `user_report_tasks` (
  `id` int(11) NOT NULL,
  `report_id` int(11) NOT NULL,
  `task_id` int(11) NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `reference` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `order` int(11) NOT NULL,
  `module` varchar(255) NOT NULL,
  `module_note` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_report_id` int(11) NOT NULL,
  `conform` tinyint(1) NOT NULL DEFAULT 1,
  `non_conform` tinyint(1) NOT NULL DEFAULT 0,
  `na` tinyint(1) NOT NULL DEFAULT 0,
  `priority` int(11) NOT NULL DEFAULT 0,
  `reason` text DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `comments` text DEFAULT NULL,
  `riskcomments` text DEFAULT NULL,
  `risk` int(11) NOT NULL DEFAULT 0,
  `risktype` int(11) NOT NULL DEFAULT 0,
  `observation_date` date DEFAULT NULL,
  `deadline_date` date DEFAULT NULL,
  `preventionist` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `foreman` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `resolved` tinyint(1) NOT NULL DEFAULT 0,
  `foreman_resolved` tinyint(1) NOT NULL DEFAULT 0,
  `foreman_date` date DEFAULT NULL,
  `resolved_comments` text DEFAULT NULL,
  `resolved_images` tinyint(4) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `user_report_tasks`
--

INSERT INTO `user_report_tasks` (`id`, `report_id`, `task_id`, `name`, `reference`, `order`, `module`, `module_note`, `user_report_id`, `conform`, `non_conform`, `na`, `priority`, `reason`, `photo`, `comments`, `riskcomments`, `risk`, `risktype`, `observation_date`, `deadline_date`, `preventionist`, `foreman`, `resolved`, `foreman_resolved`, `foreman_date`, `resolved_comments`, `resolved_images`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'Test', 'Tetst', 1, 'Test', 'Test', 1, 1, 0, 0, 0, NULL, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, 0, 0, NULL, NULL, 0, '2024-09-02 03:53:03', '2024-09-02 03:53:03'),
(2, 2, 1, 'Test', 'Tetst', 1, 'Test', 'Test', 2, 1, 0, 0, 0, NULL, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, 0, 0, NULL, NULL, 0, '2024-09-02 03:53:03', '2024-09-02 03:53:03');

-- --------------------------------------------------------

--
-- Structure de la table `user_training`
--

DROP TABLE IF EXISTS `user_training`;
CREATE TABLE `user_training` (
  `id` int(11) NOT NULL,
  `cat_name` varchar(60) DEFAULT NULL,
  `cat_num` varchar(6) DEFAULT NULL,
  `category_id` int(11) NOT NULL,
  `training_id` int(11) NOT NULL,
  `name` varchar(180) NOT NULL,
  `user_id` int(11) NOT NULL,
  `attestation` tinyint(1) NOT NULL DEFAULT 0,
  `attest_assigner` varchar(64) DEFAULT NULL,
  `attest_date` date DEFAULT NULL,
  `certification` tinyint(4) NOT NULL DEFAULT 0,
  `cert_assigner` varchar(64) DEFAULT NULL,
  `cert_date` date DEFAULT NULL,
  `assigned_date` date DEFAULT NULL,
  `progress` tinyint(4) NOT NULL DEFAULT 0,
  `fname` varchar(60) NOT NULL,
  `lname` varchar(60) NOT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `counter` int(11) NOT NULL DEFAULT 1,
  `notification` tinyint(4) NOT NULL DEFAULT 0,
  `notification30` tinyint(1) NOT NULL DEFAULT 0,
  `notification0` tinyint(1) NOT NULL DEFAULT 0,
  `prev_attestations` varchar(512) DEFAULT NULL,
  `documents` text DEFAULT NULL,
  `refresh_date` date DEFAULT NULL,
  `platform_id` int(11) NOT NULL DEFAULT 1,
  `training_group_id` int(11) DEFAULT NULL,
  `job_training_group_id` int(11) DEFAULT NULL,
  `last_update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `activate_on` date DEFAULT NULL,
  `due_date` date DEFAULT NULL,
  `th_duration_taken` int(11) NOT NULL DEFAULT 0,
  `pr_duration_taken` int(11) NOT NULL DEFAULT 0,
  `company_id` int(11) DEFAULT NULL,
  `survey_id` int(11) NOT NULL DEFAULT 0,
  `form_id` int(11) NOT NULL DEFAULT 0,
  `reassigned` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `user_training`
--

INSERT INTO `user_training` (`id`, `cat_name`, `cat_num`, `category_id`, `training_id`, `name`, `user_id`, `attestation`, `attest_assigner`, `attest_date`, `certification`, `cert_assigner`, `cert_date`, `assigned_date`, `progress`, `fname`, `lname`, `active`, `counter`, `notification`, `notification30`, `notification0`, `prev_attestations`, `documents`, `refresh_date`, `platform_id`, `training_group_id`, `job_training_group_id`, `last_update`, `activate_on`, `due_date`, `th_duration_taken`, `pr_duration_taken`, `company_id`, `survey_id`, `form_id`, `reassigned`, `created_at`, `updated_at`) VALUES
(1, 'Test', 'Test', 1, 1, 'Test', 4, 0, NULL, NULL, 0, NULL, NULL, NULL, 0, 'dd', 'd', 1, 1, 0, 0, 0, NULL, NULL, NULL, 1, NULL, NULL, '2024-09-03 16:47:47', NULL, NULL, 0, 0, NULL, 0, 0, 0, '2024-09-03 16:47:47', '2024-09-03 16:47:47'),
(2, 'Test', 'Test', 1, 2, 'Test', 3, 0, NULL, NULL, 0, NULL, NULL, NULL, 0, 'dd', 'd', 1, 1, 0, 0, 0, NULL, NULL, NULL, 1, NULL, NULL, '2024-09-03 16:48:02', NULL, NULL, 0, 0, NULL, 0, 0, 0, '2024-09-03 16:47:47', '2024-09-03 16:48:02');

-- --------------------------------------------------------

--
-- Structure de la table `user_training_group`
--

DROP TABLE IF EXISTS `user_training_group`;
CREATE TABLE `user_training_group` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `training_group_id` int(11) NOT NULL,
  `date` date NOT NULL,
  `completed` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `works`
--

DROP TABLE IF EXISTS `works`;
CREATE TABLE `works` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `is_auto_evaluation` tinyint(1) NOT NULL DEFAULT 0,
  `company_id` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='jobs';

--
-- Déchargement des données de la table `works`
--

INSERT INTO `works` (`id`, `name`, `is_auto_evaluation`, `company_id`, `created_at`, `updated_at`) VALUES
(1, 'Coordonnateur-trice', 0, NULL, '2024-07-05 03:46:05', '2024-07-06 12:57:16'),
(2, 'Contremaitre', 0, NULL, '2024-07-06 12:57:53', '2024-07-06 12:57:53'),
(3, 'Surintendant(e)', 0, NULL, '2024-07-06 12:58:10', '2024-07-06 12:58:10'),
(4, 'Opérateur Usine', 0, NULL, '2024-07-06 12:58:20', '2024-07-06 12:58:20'),
(5, 'Mécanicien machinerie mobile', 0, NULL, '2024-07-06 12:58:30', '2024-07-06 12:58:30'),
(6, 'Formateur', 0, NULL, '2024-07-06 12:58:39', '2024-07-06 12:58:39'),
(7, 'Opérateur', 0, NULL, '2024-07-06 12:58:50', '2024-07-06 12:58:50'),
(8, 'poste test 27 mars malala', 0, NULL, '2024-07-06 12:58:59', '2024-07-06 13:06:07'),
(9, 'Poste Mai', 0, NULL, '2024-07-06 12:59:12', '2024-07-06 12:59:12'),
(10, 'Journalier', 0, NULL, '2024-07-06 12:59:21', '2024-07-06 12:59:21'),
(11, 'Administration', 0, NULL, '2024-07-06 12:59:30', '2024-07-06 12:59:30'),
(12, 'Directeur(trice)', 0, NULL, '2024-07-06 12:59:41', '2024-07-06 12:59:41'),
(13, 'Mécanicien', 0, NULL, '2024-07-06 12:59:52', '2024-07-06 12:59:52'),
(14, 'Électricien', 0, NULL, '2024-07-06 13:00:05', '2024-07-06 13:00:05');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `activities`
--
ALTER TABLE `activities`
  ADD PRIMARY KEY (`id`),
  ADD KEY `assigned_training_id` (`assigned_training_id`),
  ADD KEY `activity_presentiel_id` (`activity_presentiel_id`);

--
-- Index pour la table `activities_presentiel`
--
ALTER TABLE `activities_presentiel`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_activities_assigned_trainings_fk` (`presentiel_id`);

--
-- Index pour la table `answer`
--
ALTER TABLE `answer`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `questions_id` (`id`),
  ADD KEY `questions_id_2` (`id`),
  ADD KEY `task_id_3` (`task_id`);

--
-- Index pour la table `assigned_training`
--
ALTER TABLE `assigned_training`
  ADD PRIMARY KEY (`id`),
  ADD KEY `company_id` (`company_id`);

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
-- Index pour la table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `categoryID` (`id`);

--
-- Index pour la table `companies`
--
ALTER TABLE `companies`
  ADD PRIMARY KEY (`id`),
  ADD KEY `group_id` (`group_company_id`);

--
-- Index pour la table `competency`
--
ALTER TABLE `competency`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `competency` (`name`,`company_id`),
  ADD KEY `competency_companies_fk` (`company_id`);

--
-- Index pour la table `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `departments` (`name`,`company_id`),
  ADD KEY `departments_companies_fk` (`company_id`);

--
-- Index pour la table `employers`
--
ALTER TABLE `employers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `employers` (`name`,`company_id`),
  ADD KEY `employers_companies_fk` (`company_id`);

--
-- Index pour la table `employe_category`
--
ALTER TABLE `employe_category`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `equipements`
--
ALTER TABLE `equipements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `company_id` (`company_id`);

--
-- Index pour la table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Index pour la table `forms`
--
ALTER TABLE `forms`
  ADD PRIMARY KEY (`id`),
  ADD KEY `forms_employers_fk` (`company_id`),
  ADD KEY `category_id` (`category_id`),
  ADD KEY `training_id` (`training_id`);

--
-- Index pour la table `form_fields`
--
ALTER TABLE `form_fields`
  ADD PRIMARY KEY (`id`),
  ADD KEY `forms_form_id_fk` (`form_id`);

--
-- Index pour la table `form_field_types`
--
ALTER TABLE `form_field_types`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `groups`
--
ALTER TABLE `groups`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `groups` (`name`,`company_id`),
  ADD KEY `groups_companies_fk` (`company_id`);

--
-- Index pour la table `group_company`
--
ALTER TABLE `group_company`
  ADD PRIMARY KEY (`id`);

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
-- Index pour la table `job_training_group`
--
ALTER TABLE `job_training_group`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `job_training_group` (`name`,`company_id`),
  ADD KEY `job_group_name` (`name`),
  ADD KEY `job_training_group_companies_fk` (`company_id`);

--
-- Index pour la table `job_training_selection`
--
ALTER TABLE `job_training_selection`
  ADD PRIMARY KEY (`id`),
  ADD KEY `job_training_group_id` (`job_training_group_id`),
  ADD KEY `job_training_selection_training_id` (`training_id`);

--
-- Index pour la table `langs`
--
ALTER TABLE `langs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`);

--
-- Index pour la table `locations`
--
ALTER TABLE `locations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `locations` (`name`,`company_id`),
  ADD KEY `locations_companies_fk` (`company_id`);

--
-- Index pour la table `menus`
--
ALTER TABLE `menus`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `menus_access`
--
ALTER TABLE `menus_access`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `modules`
--
ALTER TABLE `modules`
  ADD PRIMARY KEY (`id`),
  ADD KEY `module_id` (`id`),
  ADD KEY `category_id` (`category_id`),
  ADD KEY `modules_companies_fk` (`company_id`);

--
-- Index pour la table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Index pour la table `place_of_birth`
--
ALTER TABLE `place_of_birth`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `platforms`
--
ALTER TABLE `platforms`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `port_attach`
--
ALTER TABLE `port_attach`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `presentiel`
--
ALTER TABLE `presentiel`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_presentiel_company_company_id` (`company_id`),
  ADD KEY `fk_presentiel_trainings_training_id` (`training_id`);

--
-- Index pour la table `purchase_history`
--
ALTER TABLE `purchase_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_purchasehistory_companies_company_id` (`company_id`),
  ADD KEY `fk_purchasehistory_users_user_id` (`user_id`),
  ADD KEY `fk_purchasehistory_trainings_training_id` (`training_id`);

--
-- Index pour la table `reports`
--
ALTER TABLE `reports`
  ADD PRIMARY KEY (`id`),
  ADD KEY `company_id` (`company_id`);

--
-- Index pour la table `report_entries`
--
ALTER TABLE `report_entries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `report_id` (`report_id`);

--
-- Index pour la table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `roles_menus`
--
ALTER TABLE `roles_menus`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `role_id_2` (`role_id`,`menu_id`),
  ADD KEY `menu_id` (`menu_id`),
  ADD KEY `role_id` (`role_id`);

--
-- Index pour la table `roles_routes`
--
ALTER TABLE `roles_routes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `role_id` (`role_id`),
  ADD KEY `route_id` (`route_id`);

--
-- Index pour la table `routes`
--
ALTER TABLE `routes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Index pour la table `r_lists`
--
ALTER TABLE `r_lists`
  ADD UNIQUE KEY `id` (`id`,`type`);

--
-- Index pour la table `sections`
--
ALTER TABLE `sections`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `functions` (`name`,`company_id`),
  ADD KEY `jobs_companies_fk` (`company_id`);

--
-- Index pour la table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Index pour la table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Index pour la table `signers`
--
ALTER TABLE `signers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `signers_companies_fk` (`company_id`);

--
-- Index pour la table `subdepartments`
--
ALTER TABLE `subdepartments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `subdepartments` (`name`,`company_id`),
  ADD KEY `subdepartments_companies_fk` (`company_id`);

--
-- Index pour la table `tasks`
--
ALTER TABLE `tasks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `task_id` (`id`),
  ADD KEY `module_id` (`module_id`);

--
-- Index pour la table `teams`
--
ALTER TABLE `teams`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `trainers`
--
ALTER TABLE `trainers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `trainers_users_fk` (`user_id`),
  ADD KEY `trainers_companies_fk` (`company_id`);

--
-- Index pour la table `training`
--
ALTER TABLE `training`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `training` (`name`,`company_id`,`platform_id`) USING BTREE,
  ADD KEY `training_subject_id` (`id`),
  ADD KEY `caegory_id` (`category_id`),
  ADD KEY `trainings_companies_fk` (`company_id`),
  ADD KEY `trainings_platform_fk` (`platform_id`),
  ADD KEY `equipement_id` (`equipement_id`) USING BTREE,
  ADD KEY `signer_id` (`signer_id`),
  ADD KEY `department_id` (`department_id`),
  ADD KEY `subdepartment_id` (`subdepartment_id`),
  ADD KEY `location_id` (`location_id`),
  ADD KEY `training_category_id` (`training_category_id`),
  ADD KEY `form_id` (`form_id`),
  ADD KEY `training_level_id` (`training_level_id`),
  ADD KEY `creator_id` (`creator_id`);

--
-- Index pour la table `training_categories`
--
ALTER TABLE `training_categories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `training_categories_companies_fk` (`company_id`);

--
-- Index pour la table `training_costs`
--
ALTER TABLE `training_costs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `presentiel_id` (`presentiel_id`),
  ADD KEY `type` (`type`);

--
-- Index pour la table `training_cost_types`
--
ALTER TABLE `training_cost_types`
  ADD PRIMARY KEY (`id`),
  ADD KEY `company_id` (`company_id`);

--
-- Index pour la table `training_demand`
--
ALTER TABLE `training_demand`
  ADD PRIMARY KEY (`id`),
  ADD KEY `training_id` (`training_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Index pour la table `training_demand_levels`
--
ALTER TABLE `training_demand_levels`
  ADD PRIMARY KEY (`id`),
  ADD KEY `training_demandlevels_users_fk` (`user_id`),
  ADD KEY `training_demandlevels_company_fk` (`company_id`);

--
-- Index pour la table `training_demand_users`
--
ALTER TABLE `training_demand_users`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobGroup_id` (`training_demand_id`),
  ADD KEY `job_training_selection_training_id` (`user_id`);

--
-- Index pour la table `training_group`
--
ALTER TABLE `training_group`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `training_group` (`name`,`company_id`),
  ADD KEY `name` (`name`),
  ADD KEY `training_group_companies_fk` (`company_id`);

--
-- Index pour la table `training_group_types`
--
ALTER TABLE `training_group_types`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `training_levels`
--
ALTER TABLE `training_levels`
  ADD PRIMARY KEY (`id`),
  ADD KEY `company_id` (`company_id`);

--
-- Index pour la table `training_locations`
--
ALTER TABLE `training_locations`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `training_modules`
--
ALTER TABLE `training_modules`
  ADD PRIMARY KEY (`id`),
  ADD KEY `training_modules_id` (`id`),
  ADD KEY `training_id` (`training_id`),
  ADD KEY `module_id` (`module_id`);

--
-- Index pour la table `training_result`
--
ALTER TABLE `training_result`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `training_selection`
--
ALTER TABLE `training_selection`
  ADD PRIMARY KEY (`id`),
  ADD KEY `training_group_id` (`id`),
  ADD KEY `training_selection_training_id` (`training_id`),
  ADD KEY `training_selection_ibfk_1` (`training_group_id`);

--
-- Index pour la table `training_services`
--
ALTER TABLE `training_services`
  ADD PRIMARY KEY (`id`),
  ADD KEY `services_companies_fk` (`company_id`);

--
-- Index pour la table `updates`
--
ALTER TABLE `updates`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `number` (`number`);

--
-- Index pour la table `updates_roles`
--
ALTER TABLE `updates_roles`
  ADD PRIMARY KEY (`id`),
  ADD KEY `role_id` (`role_id`),
  ADD KEY `update_id` (`update_id`);

--
-- Index pour la table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id_3` (`uid`),
  ADD UNIQUE KEY `ref` (`ref`),
  ADD UNIQUE KEY `authkey` (`authkey`),
  ADD KEY `user_id` (`id`),
  ADD KEY `user_id_2` (`uid`),
  ADD KEY `user_id_ref` (`ref`),
  ADD KEY `users_companies_fk` (`company_id`),
  ADD KEY `users_subdepts_fk` (`subdepartment_id`),
  ADD KEY `users_locations_fk` (`location_id`),
  ADD KEY `users_jobs_fk` (`work_id`),
  ADD KEY `users_employers_fk` (`employer_id`),
  ADD KEY `users_sections_fk` (`section_id`),
  ADD KEY `users_ibfk_1` (`department_id`),
  ADD KEY `employe_category_id` (`employe_category_id`),
  ADD KEY `place_of_birth_id` (`place_of_birth_id`);

--
-- Index pour la table `users_roles`
--
ALTER TABLE `users_roles`
  ADD PRIMARY KEY (`id`),
  ADD KEY `role_id` (`role_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Index pour la table `users_settings`
--
ALTER TABLE `users_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`);

--
-- Index pour la table `user_competencies`
--
ALTER TABLE `user_competencies`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `competency` (`user_id`,`competency_id`,`service_id`),
  ADD KEY `usercompetencies_services_fk` (`service_id`);

--
-- Index pour la table `user_forms`
--
ALTER TABLE `user_forms`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `form_id` (`form_id`);

--
-- Index pour la table `user_groups`
--
ALTER TABLE `user_groups`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_groups_users_user_idFK` (`user_id`),
  ADD KEY `user_groups_groups_group_id_FK` (`group_id`);

--
-- Index pour la table `user_reports`
--
ALTER TABLE `user_reports`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `form_id` (`report_id`);

--
-- Index pour la table `user_report_tasks`
--
ALTER TABLE `user_report_tasks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_report_tasks_user_reports_id_fk` (`user_report_id`);

--
-- Index pour la table `user_training`
--
ALTER TABLE `user_training`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id_2` (`user_id`),
  ADD KEY `training_id_4` (`training_id`),
  ADD KEY `training_platform_fk` (`platform_id`);

--
-- Index pour la table `user_training_group`
--
ALTER TABLE `user_training_group`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `training_group_id` (`training_group_id`);

--
-- Index pour la table `works`
--
ALTER TABLE `works`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `functions` (`name`,`company_id`),
  ADD KEY `jobs_companies_fk` (`company_id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `activities`
--
ALTER TABLE `activities`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `activities_presentiel`
--
ALTER TABLE `activities_presentiel`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `answer`
--
ALTER TABLE `answer`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT pour la table `assigned_training`
--
ALTER TABLE `assigned_training`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT pour la table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT pour la table `companies`
--
ALTER TABLE `companies`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=63;

--
-- AUTO_INCREMENT pour la table `competency`
--
ALTER TABLE `competency`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT pour la table `departments`
--
ALTER TABLE `departments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT pour la table `employers`
--
ALTER TABLE `employers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT pour la table `employe_category`
--
ALTER TABLE `employe_category`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `equipements`
--
ALTER TABLE `equipements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT pour la table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `forms`
--
ALTER TABLE `forms`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT pour la table `form_fields`
--
ALTER TABLE `form_fields`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT pour la table `groups`
--
ALTER TABLE `groups`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `group_company`
--
ALTER TABLE `group_company`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT pour la table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `job_training_group`
--
ALTER TABLE `job_training_group`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `job_training_selection`
--
ALTER TABLE `job_training_selection`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT pour la table `langs`
--
ALTER TABLE `langs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `locations`
--
ALTER TABLE `locations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT pour la table `menus`
--
ALTER TABLE `menus`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=95;

--
-- AUTO_INCREMENT pour la table `menus_access`
--
ALTER TABLE `menus_access`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=63;

--
-- AUTO_INCREMENT pour la table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `modules`
--
ALTER TABLE `modules`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT pour la table `place_of_birth`
--
ALTER TABLE `place_of_birth`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT pour la table `platforms`
--
ALTER TABLE `platforms`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `port_attach`
--
ALTER TABLE `port_attach`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `presentiel`
--
ALTER TABLE `presentiel`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `purchase_history`
--
ALTER TABLE `purchase_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `reports`
--
ALTER TABLE `reports`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `report_entries`
--
ALTER TABLE `report_entries`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT pour la table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT pour la table `roles_menus`
--
ALTER TABLE `roles_menus`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=264;

--
-- AUTO_INCREMENT pour la table `roles_routes`
--
ALTER TABLE `roles_routes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT pour la table `routes`
--
ALTER TABLE `routes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=120;

--
-- AUTO_INCREMENT pour la table `sections`
--
ALTER TABLE `sections`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `signers`
--
ALTER TABLE `signers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `subdepartments`
--
ALTER TABLE `subdepartments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT pour la table `tasks`
--
ALTER TABLE `tasks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT pour la table `teams`
--
ALTER TABLE `teams`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT pour la table `trainers`
--
ALTER TABLE `trainers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `training`
--
ALTER TABLE `training`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT pour la table `training_categories`
--
ALTER TABLE `training_categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `training_costs`
--
ALTER TABLE `training_costs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `training_cost_types`
--
ALTER TABLE `training_cost_types`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT pour la table `training_demand`
--
ALTER TABLE `training_demand`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `training_demand_levels`
--
ALTER TABLE `training_demand_levels`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `training_demand_users`
--
ALTER TABLE `training_demand_users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `training_group`
--
ALTER TABLE `training_group`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `training_group_types`
--
ALTER TABLE `training_group_types`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `training_levels`
--
ALTER TABLE `training_levels`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT pour la table `training_locations`
--
ALTER TABLE `training_locations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `training_modules`
--
ALTER TABLE `training_modules`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT pour la table `training_result`
--
ALTER TABLE `training_result`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `training_selection`
--
ALTER TABLE `training_selection`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `training_services`
--
ALTER TABLE `training_services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `updates`
--
ALTER TABLE `updates`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `updates_roles`
--
ALTER TABLE `updates_roles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT pour la table `users_roles`
--
ALTER TABLE `users_roles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT pour la table `users_settings`
--
ALTER TABLE `users_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT pour la table `user_competencies`
--
ALTER TABLE `user_competencies`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `user_forms`
--
ALTER TABLE `user_forms`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `user_groups`
--
ALTER TABLE `user_groups`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `user_reports`
--
ALTER TABLE `user_reports`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `user_report_tasks`
--
ALTER TABLE `user_report_tasks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `user_training`
--
ALTER TABLE `user_training`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `user_training_group`
--
ALTER TABLE `user_training_group`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `works`
--
ALTER TABLE `works`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `activities_presentiel`
--
ALTER TABLE `activities_presentiel`
  ADD CONSTRAINT `fk_activities_assigned_trainings` FOREIGN KEY (`presentiel_id`) REFERENCES `presentiel` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `answer`
--
ALTER TABLE `answer`
  ADD CONSTRAINT `answer_ibfk_1` FOREIGN KEY (`task_id`) REFERENCES `tasks` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `assigned_training`
--
ALTER TABLE `assigned_training`
  ADD CONSTRAINT `assigned_training_ibfk_1` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `companies`
--
ALTER TABLE `companies`
  ADD CONSTRAINT `companies_ibfk_1` FOREIGN KEY (`group_company_id`) REFERENCES `group_company` (`id`);

--
-- Contraintes pour la table `competency`
--
ALTER TABLE `competency`
  ADD CONSTRAINT `competency_companies_fk` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `departments`
--
ALTER TABLE `departments`
  ADD CONSTRAINT `departments_companies_fk` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `employers`
--
ALTER TABLE `employers`
  ADD CONSTRAINT `employers_companies_fk` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `equipements`
--
ALTER TABLE `equipements`
  ADD CONSTRAINT `equipements_ibfk_1` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`);

--
-- Contraintes pour la table `forms`
--
ALTER TABLE `forms`
  ADD CONSTRAINT `forms_employers_fk` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `forms_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`);

--
-- Contraintes pour la table `form_fields`
--
ALTER TABLE `form_fields`
  ADD CONSTRAINT `form_fields_ibfk_1` FOREIGN KEY (`form_id`) REFERENCES `forms` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `groups`
--
ALTER TABLE `groups`
  ADD CONSTRAINT `groups_companies_fk` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `job_training_group`
--
ALTER TABLE `job_training_group`
  ADD CONSTRAINT `job_training_group_companies_fk` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `job_training_selection`
--
ALTER TABLE `job_training_selection`
  ADD CONSTRAINT `job_training_selection_ibfk_1` FOREIGN KEY (`job_training_group_id`) REFERENCES `job_training_group` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `job_training_selection_training_id` FOREIGN KEY (`training_id`) REFERENCES `training` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `locations`
--
ALTER TABLE `locations`
  ADD CONSTRAINT `locations_companies_fk` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `modules`
--
ALTER TABLE `modules`
  ADD CONSTRAINT `modules_companies_fk` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE SET NULL ON UPDATE SET NULL;

--
-- Contraintes pour la table `presentiel`
--
ALTER TABLE `presentiel`
  ADD CONSTRAINT `fk_presentiel_company_company_id` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_presentiel_trainings_training_id` FOREIGN KEY (`training_id`) REFERENCES `training` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `purchase_history`
--
ALTER TABLE `purchase_history`
  ADD CONSTRAINT `fk_purchasehistory_companies_company_id` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_purchasehistory_trainings_training_id` FOREIGN KEY (`training_id`) REFERENCES `training` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_purchasehistory_users_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `reports`
--
ALTER TABLE `reports`
  ADD CONSTRAINT `reports_ibfk_1` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE SET NULL ON UPDATE SET NULL;

--
-- Contraintes pour la table `report_entries`
--
ALTER TABLE `report_entries`
  ADD CONSTRAINT `report_entries_ibfk_1` FOREIGN KEY (`report_id`) REFERENCES `reports` (`id`);

--
-- Contraintes pour la table `roles_menus`
--
ALTER TABLE `roles_menus`
  ADD CONSTRAINT `roles_menus_ibfk_1` FOREIGN KEY (`menu_id`) REFERENCES `menus` (`id`),
  ADD CONSTRAINT `roles_menus_ibfk_2` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`);

--
-- Contraintes pour la table `roles_routes`
--
ALTER TABLE `roles_routes`
  ADD CONSTRAINT `roles_routes_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`),
  ADD CONSTRAINT `roles_routes_ibfk_2` FOREIGN KEY (`route_id`) REFERENCES `routes` (`id`);

--
-- Contraintes pour la table `sections`
--
ALTER TABLE `sections`
  ADD CONSTRAINT `fk_sections_company_company_id` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `signers`
--
ALTER TABLE `signers`
  ADD CONSTRAINT `signers_companies_fk` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `subdepartments`
--
ALTER TABLE `subdepartments`
  ADD CONSTRAINT `subdepartments_companies_fk` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `tasks`
--
ALTER TABLE `tasks`
  ADD CONSTRAINT `tasks_ibfk_1` FOREIGN KEY (`module_id`) REFERENCES `modules` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `trainers`
--
ALTER TABLE `trainers`
  ADD CONSTRAINT `trainers_companies_fk` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `training`
--
ALTER TABLE `training`
  ADD CONSTRAINT `training_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `trainings_companies_fk` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE SET NULL ON UPDATE SET NULL;

--
-- Contraintes pour la table `training_categories`
--
ALTER TABLE `training_categories`
  ADD CONSTRAINT `training_categories_companies_fk` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `training_costs`
--
ALTER TABLE `training_costs`
  ADD CONSTRAINT `training_costs_ibfk_1` FOREIGN KEY (`presentiel_id`) REFERENCES `presentiel` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `training_costs_ibfk_2` FOREIGN KEY (`type`) REFERENCES `training_cost_types` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `training_cost_types`
--
ALTER TABLE `training_cost_types`
  ADD CONSTRAINT `training_cost_types_ibfk_1` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `training_demand`
--
ALTER TABLE `training_demand`
  ADD CONSTRAINT `training_demand_ibfk_1` FOREIGN KEY (`training_id`) REFERENCES `training` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `training_demand_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `training_demand_levels`
--
ALTER TABLE `training_demand_levels`
  ADD CONSTRAINT `training_demandlevels_company_fk` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `training_demandlevels_users_fk` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `training_demand_users`
--
ALTER TABLE `training_demand_users`
  ADD CONSTRAINT `training_demandusers_demand_fk` FOREIGN KEY (`training_demand_id`) REFERENCES `training_demand` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `training_demandusers_users_fk` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `training_group`
--
ALTER TABLE `training_group`
  ADD CONSTRAINT `training_group_companies_fk` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `training_levels`
--
ALTER TABLE `training_levels`
  ADD CONSTRAINT `training_levels_ibfk_1` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `training_modules`
--
ALTER TABLE `training_modules`
  ADD CONSTRAINT `training_modules_ibfk_1` FOREIGN KEY (`training_id`) REFERENCES `training` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `training_modules_ibfk_2` FOREIGN KEY (`module_id`) REFERENCES `modules` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `training_selection`
--
ALTER TABLE `training_selection`
  ADD CONSTRAINT `training_selection_ibfk_1` FOREIGN KEY (`training_group_id`) REFERENCES `training_group` (`id`),
  ADD CONSTRAINT `training_selection_training_id` FOREIGN KEY (`training_id`) REFERENCES `training` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `training_services`
--
ALTER TABLE `training_services`
  ADD CONSTRAINT `services_companies_fk` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `updates_roles`
--
ALTER TABLE `updates_roles`
  ADD CONSTRAINT `updates_roles_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE SET NULL ON UPDATE SET NULL,
  ADD CONSTRAINT `updates_roles_ibfk_2` FOREIGN KEY (`update_id`) REFERENCES `updates` (`id`) ON DELETE SET NULL;

--
-- Contraintes pour la table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_companies_fk` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE SET NULL ON UPDATE SET NULL,
  ADD CONSTRAINT `users_employers_fk` FOREIGN KEY (`employer_id`) REFERENCES `employers` (`id`) ON DELETE SET NULL ON UPDATE SET NULL,
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE SET NULL ON UPDATE SET NULL,
  ADD CONSTRAINT `users_ibfk_2` FOREIGN KEY (`employe_category_id`) REFERENCES `employe_category` (`id`) ON DELETE SET NULL ON UPDATE SET NULL,
  ADD CONSTRAINT `users_ibfk_3` FOREIGN KEY (`place_of_birth_id`) REFERENCES `place_of_birth` (`id`) ON DELETE SET NULL ON UPDATE SET NULL,
  ADD CONSTRAINT `users_jobs_fk` FOREIGN KEY (`work_id`) REFERENCES `works` (`id`) ON DELETE SET NULL ON UPDATE SET NULL,
  ADD CONSTRAINT `users_locations_fk` FOREIGN KEY (`location_id`) REFERENCES `locations` (`id`) ON DELETE SET NULL ON UPDATE SET NULL,
  ADD CONSTRAINT `users_sections_fk` FOREIGN KEY (`section_id`) REFERENCES `sections` (`id`) ON DELETE SET NULL ON UPDATE SET NULL,
  ADD CONSTRAINT `users_subdepts_fk` FOREIGN KEY (`subdepartment_id`) REFERENCES `subdepartments` (`id`) ON DELETE SET NULL ON UPDATE SET NULL;

--
-- Contraintes pour la table `users_roles`
--
ALTER TABLE `users_roles`
  ADD CONSTRAINT `users_roles_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`),
  ADD CONSTRAINT `users_roles_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Contraintes pour la table `user_competencies`
--
ALTER TABLE `user_competencies`
  ADD CONSTRAINT `usercompetencies_services_fk` FOREIGN KEY (`service_id`) REFERENCES `training_services` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `usercompetencies_users_user_id_fk` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `user_forms`
--
ALTER TABLE `user_forms`
  ADD CONSTRAINT `form_id_forms_fk` FOREIGN KEY (`form_id`) REFERENCES `forms` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `user_id_users_fk` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `user_groups`
--
ALTER TABLE `user_groups`
  ADD CONSTRAINT `user_groups_groups_group_id_FK` FOREIGN KEY (`group_id`) REFERENCES `groups` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `user_groups_users_user_idFK` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `user_report_tasks`
--
ALTER TABLE `user_report_tasks`
  ADD CONSTRAINT `user_report_tasks_user_reports_id_fk` FOREIGN KEY (`user_report_id`) REFERENCES `user_reports` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `user_training`
--
ALTER TABLE `user_training`
  ADD CONSTRAINT `user_training_users_user_id_fk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `user_training_group`
--
ALTER TABLE `user_training_group`
  ADD CONSTRAINT `user_training_group_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `user_training_group_ibfk_2` FOREIGN KEY (`training_group_id`) REFERENCES `training_group` (`id`);

--
-- Contraintes pour la table `works`
--
ALTER TABLE `works`
  ADD CONSTRAINT `jobs_companies_fk` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
SET FOREIGN_KEY_CHECKS=1;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;