-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : mariadb
-- Généré le : mer. 23 oct. 2024 à 04:12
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

DELIMITER $$
--
-- Procédures
--
DROP PROCEDURE IF EXISTS `fillable`$$
CREATE DEFINER=`root`@`%` PROCEDURE `fillable` (IN `table_param` VARCHAR(50))  COMMENT 'fillable laravel model' BEGIN

	SELECT GROUP_CONCAT(CONCAT("'", c.`COLUMN_NAME`, "'") SEPARATOR ',\n') AS fillable
	FROM information_schema.`COLUMNS` c
	WHERE 1
		AND c.TABLE_SCHEMA = 'paelo'
		AND c.`TABLE_NAME` = table_param
		AND c.`COLUMN_NAME` NOT IN ('id', 'created_at', 'updated_at');
	
END$$

DELIMITER ;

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
(6, NULL, 16, '2024-09-21', 'Theory', 0, 4, 1800, 'Not Completed', 'test', NULL, 9, '2024-09-22 16:17:45', '2024-09-22 16:17:45'),
(7, NULL, 17, '2024-09-21', 'Theory', 0, 4, 1800, 'Not Completed', 'test', NULL, 9, '2024-09-22 16:17:45', '2024-09-22 16:17:45'),
(8, NULL, 18, '2024-10-11', 'Theory', 0, 0, 0, 'Not Completed', NULL, NULL, NULL, '2024-10-11 16:25:38', '2024-10-11 16:25:38'),
(9, NULL, 19, '2024-10-11', 'Theory', 0, 0, 0, 'Not Completed', NULL, NULL, NULL, '2024-10-11 16:30:10', '2024-10-11 16:30:10'),
(10, NULL, 20, '2024-10-11', 'Theory', 0, 0, 0, 'Not Completed', NULL, NULL, NULL, '2024-10-11 16:30:10', '2024-10-11 16:30:10'),
(11, NULL, 21, '2024-10-11', 'Theory', 0, 0, 0, 'Not Completed', NULL, NULL, NULL, '2024-10-11 16:32:12', '2024-10-11 16:32:12'),
(12, NULL, 22, '2024-10-11', 'Theory', 0, 0, 0, 'Not Completed', NULL, NULL, NULL, '2024-10-11 16:32:12', '2024-10-11 16:32:12'),
(13, NULL, 23, '2024-10-12', 'Theory', 0, 1, 0, 'Not Completed', NULL, NULL, NULL, '2024-10-12 04:28:18', '2024-10-12 04:28:18'),
(14, NULL, 24, '2024-10-12', 'Theory', 0, 1, 0, 'Not Completed', NULL, NULL, NULL, '2024-10-12 04:28:18', '2024-10-12 04:28:18'),
(15, NULL, 25, '2024-10-17', 'Theory', 0, 1, 0, 'Not Completed', NULL, NULL, NULL, '2024-10-17 19:34:39', '2024-10-17 19:34:39'),
(16, NULL, 26, '2024-10-17', 'Theory', 0, 1, 0, 'Not Completed', NULL, NULL, NULL, '2024-10-17 19:34:39', '2024-10-17 19:34:39');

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
(1, 'Acti Pres1', 1, '2024-08-21', 'Practice', 1, 1, 1500, 'Completed', 'dsdsff', NULL, '2024-08-31 15:53:14', '2024-09-22 09:48:34'),
(2, 'Acti Pres2', 1, '2024-08-22', 'Theory', 1, 3, 7260, 'Completed', 'dsdsffds', NULL, '2024-08-31 15:53:14', '2024-09-08 14:48:22'),
(9, NULL, 1, '2024-09-21', 'Theory', 0, 4, 1800, 'Not Completed', 'test', NULL, '2024-09-22 16:17:45', '2024-09-22 16:17:45');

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
(9, 2, 'Test 2', 0, NULL, NULL, NULL, '2024-08-07 18:35:15', '2024-08-07 18:35:15'),
(14, 25, '3', 1, NULL, NULL, NULL, '2024-10-12 14:14:49', '2024-10-12 14:14:49'),
(15, 25, '2', 0, NULL, NULL, NULL, '2024-10-12 14:14:55', '2024-10-12 14:14:55'),
(16, 25, '1', 0, NULL, NULL, NULL, '2024-10-12 14:15:01', '2024-10-12 14:15:01'),
(17, 26, 'Teste', 1, NULL, NULL, NULL, '2024-10-14 18:03:18', '2024-10-14 18:03:18'),
(18, 26, 'Test d01', 1, NULL, NULL, NULL, '2024-10-14 18:03:37', '2024-10-14 18:03:37'),
(19, 27, '2', 0, NULL, NULL, NULL, '2024-10-17 19:08:45', '2024-10-17 19:08:45'),
(20, 27, '4', 0, NULL, NULL, NULL, '2024-10-17 19:08:58', '2024-10-17 19:08:58'),
(21, 27, '6', 1, NULL, NULL, NULL, '2024-10-17 19:09:12', '2024-10-17 19:09:12'),
(22, 28, 'Rouge', 1, NULL, NULL, NULL, '2024-10-17 19:11:03', '2024-10-17 19:11:03'),
(23, 28, 'Violet', 0, NULL, NULL, NULL, '2024-10-17 19:11:19', '2024-10-17 19:11:19'),
(24, 28, 'Vert', 1, NULL, NULL, NULL, '2024-10-17 19:11:29', '2024-10-17 19:11:29');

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
  `user_form_id` int(11) NOT NULL DEFAULT 0,
  `company_id` int(11) DEFAULT NULL,
  `survey_id` int(11) NOT NULL DEFAULT 0,
  `completed` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `assigned_training`
--

INSERT INTO `assigned_training` (`id`, `platform_id`, `category_id`, `mygroup_id`, `training_id`, `type`, `user_id`, `trainer_id`, `start_date`, `due_date`, `cert_date`, `attest_date`, `refresh_date`, `comments`, `result`, `status`, `training_passed`, `user_training_id`, `documents`, `training_demand_id`, `presentiel_id`, `training_group_id`, `job_training_group_id`, `practice`, `theory`, `user_form_id`, `company_id`, `survey_id`, `completed`, `created_at`, `updated_at`) VALUES
(4, 1, 4, 1, 4, '', 3, 4, '2024-09-02', '2024-09-03', '2024-09-04', '2024-09-10', '2024-09-16', 'Test 04', 0, 'Completed', 0, 1, NULL, 1, 2, NULL, NULL, NULL, NULL, 0, 1, 0, 0, '2024-09-02 03:06:14', '2024-09-07 11:18:13'),
(5, 1, 5, 1, 5, '', 1, 4, '2024-09-02', '2024-09-03', '2024-09-04', '2024-09-10', '2024-09-16', 'Test 05', 0, 'In Progress', 0, 1, NULL, 1, 2, NULL, NULL, NULL, NULL, 0, 1, 0, 0, '2024-09-02 03:06:14', '2024-09-07 11:18:17'),
(6, 1, 6, 1, 6, '', 1, 4, '2024-09-02', '2024-09-03', '2024-09-04', '2024-09-10', '2024-09-16', 'Test 06', 0, 'Completed', 0, 1, NULL, 1, 3, NULL, NULL, NULL, NULL, 0, 1, 0, 0, '2024-09-02 03:06:14', '2024-09-07 11:18:19'),
(16, 1, 1, NULL, 1, NULL, 4, 5, '2024-08-15', NULL, NULL, NULL, NULL, '', 0, 'In Progress', 0, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, 0, 1, 0, 0, '2024-09-22 16:16:41', '2024-09-22 16:16:41'),
(17, 1, 1, NULL, 1, NULL, 9, 5, '2024-08-15', NULL, NULL, NULL, NULL, '', 0, 'In Progress', 0, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, 0, 1, 0, 0, '2024-09-22 16:16:41', '2024-09-22 16:16:41'),
(18, 1, 1, NULL, 7, NULL, 9, 0, '2024-10-11', NULL, NULL, NULL, NULL, '', 0, 'In Progress', 0, 56, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 1, 0, 0, '2024-10-11 16:25:38', '2024-10-11 16:25:38'),
(19, 1, 1, NULL, 7, NULL, 9, 0, '2024-10-11', NULL, NULL, NULL, NULL, '', 0, 'In Progress', 0, 57, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 1, 58, 0, '2024-10-11 16:30:10', '2024-10-11 16:30:10'),
(20, 2, 5, NULL, 5, NULL, 9, 0, '2024-10-11', NULL, NULL, NULL, NULL, '', 0, 'In Progress', 0, 58, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 1, 0, 0, '2024-10-11 16:30:10', '2024-10-11 16:30:10'),
(21, 1, 1, NULL, 7, NULL, 9, 0, '2024-10-11', NULL, NULL, NULL, NULL, '', 0, 'In Progress', 0, 59, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 1, 60, 0, '2024-10-11 16:32:12', '2024-10-11 16:32:12'),
(22, 2, 5, NULL, 5, NULL, 9, 0, '2024-10-11', NULL, NULL, NULL, NULL, '', 0, 'In Progress', 0, 60, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 1, 0, 0, '2024-10-11 16:32:12', '2024-10-11 16:32:12'),
(23, 1, 1, NULL, 7, NULL, 1, 1, '2024-10-12', NULL, NULL, NULL, NULL, '', 0, 'In Progress', 0, 61, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 1, 62, 0, '2024-10-12 04:28:18', '2024-10-12 04:28:18'),
(24, 2, 5, NULL, 5, NULL, 1, 1, '2024-10-12', NULL, NULL, NULL, NULL, '', 0, 'In Progress', 0, 62, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 1, 0, 0, '2024-10-12 04:28:18', '2024-10-12 04:28:18'),
(25, 1, 1, NULL, 15, NULL, 1, 1, '2024-10-17', NULL, NULL, NULL, NULL, '', 0, 'In Progress', 0, 63, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 1, 64, 0, '2024-10-17 19:34:39', '2024-10-17 19:34:39'),
(26, 2, 5, NULL, 5, NULL, 1, 1, '2024-10-17', NULL, NULL, NULL, NULL, '', 0, 'In Progress', 0, 64, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 1, 0, 0, '2024-10-17 19:34:39', '2024-10-17 19:34:39');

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
(1, 'General', '01', 'Online training and evaluation', 'images/7HwgaaD5jGIgUaY2kBY9dc5CGO9EQI7JjhTJ0KNO.png', 'videos/KmKaCTxd5bpjgZ1Lap3zu6ThmGtfHejujtYwzt6T.mp4', 'videos/KmKaCTxd5bpjgZ1Lap3zu6ThmGtfHejujtYwzt6T.mp4', NULL, NULL, NULL, 'online_training_and_evaluation', '2024-06-26 20:43:46', '2024-10-22 02:09:50'),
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
-- Structure de la table `competency_cards`
--

DROP TABLE IF EXISTS `competency_cards`;
CREATE TABLE `competency_cards` (
  `id` int(11) NOT NULL,
  `competency_name` varchar(255) NOT NULL,
  `training_service` varchar(255) NOT NULL,
  `curriculum` varchar(255) NOT NULL,
  `approved` tinyint(4) DEFAULT NULL,
  `company_id` int(11) NOT NULL,
  `approved_by` int(11) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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
(14, 'MADA', NULL, '2024-07-05 23:12:57', '2024-07-05 23:12:57'),
(24, 'Usine procédé', 15, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(25, 'Garage', 15, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(26, 'Traitement des eaux', 15, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(27, 'Environnement', 15, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(28, 'Ressources Humaines', 15, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(29, 'Entrepôt', 15, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(30, 'Santé-Sécurité', 15, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(31, 'Formation', 15, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(32, 'Mine, surface', 15, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(33, 'Mine sous terre', 15, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(34, 'Administration', 18, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(35, 'Garage', 18, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(36, 'Opér.local +Pit', 18, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(37, 'PBA', 18, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(38, 'PBO', 18, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(42, 'Formation', 19, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(43, 'Santé-Sécurité', 19, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(44, 'Ressources Humaines', 19, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(45, 'Mine', 19, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(46, 'Maintenance ', 19, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(48, 'Services Surface', 19, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(49, 'Entrepôt', 19, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(50, 'Environnement', 19, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(51, 'Human Resources (HR)', 19, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(52, 'CCQ', 18, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(53, 'Santé-Sécurité', 21, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(54, 'Formation', 21, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(55, 'Ressources Humaines', 21, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(59, 'Environnement', 21, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(69, 'Maintenance  2', 19, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(72, 'Administration', 23, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(73, 'Comptabilité', 23, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(74, 'Direction ', 23, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(75, 'Entretien', 23, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(76, 'Exploration', 23, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(77, 'Géologie', 23, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(78, 'Ingénierie', 23, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(79, 'Mécanique', 23, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(80, 'RH', 23, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(81, 'Sous-terre', 23, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(82, 'SST', 23, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(83, 'Surface', 23, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(84, 'Usine', 23, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(85, 'Beacon', 23, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(86, 'Environnement', 23, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(87, 'Electrique', 23, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(340, 'Administration', 36, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(341, 'Composé', 36, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(342, 'Contrôle qualité', 36, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(343, 'Emballage', 36, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(344, 'Expédition', 36, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(345, 'Extrusion', 36, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(346, 'Maintenance', 36, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(347, 'Opérations secondaires', 36, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(348, 'Outillage', 36, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(349, 'Recursos humanos', 36, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(350, 'Environnement', 20, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(358, 'Construction', 15, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(359, 'Department 2', 15, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(360, 'Entretien', 15, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(361, 'Opérations Minières', 15, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(362, 'Administration', 15, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(363, 'Services Techniques', 15, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(364, 'Exploitation', 15, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(365, 'Usine', 15, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(366, 'Entrepreneur', 15, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(367, 'Ressources humaines et santé-sécurité', 15, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(368, 'Technique ', 32, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(369, 'Logistique', 32, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(370, 'Exploration', 15, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(371, 'FBC-Admin', 31, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(372, 'AVP-AA', 31, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(373, 'AVP-CC', 31, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(374, 'AVP-SAC', 31, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(375, 'PP-COPY', 31, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(376, 'FBC-Membre', 31, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(377, 'Maintenance', 32, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(378, 'Odyssey - Administration', 15, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(379, '100         Haldes - Préparation', 37, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(380, '200         Lixiviation', 37, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(381, '300         Deshydratation', 37, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(382, '400         Électrolyse', 37, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(383, '500        Centre de coulée', 37, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(384, '500E     Fonderie recyclage', 37, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(385, '600         Synthese HCL', 37, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(386, '700         Infrastructure', 37, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(387, '800         Services', 37, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(388, '900         Cout indirect', 37, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(389, '010         Admin', 37, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(390, '020         Ventes et Marketing', 37, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(391, '030         R&D', 37, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(392, '040         Entretien Mines', 37, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(393, '050         RH', 37, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(394, '060         Communications', 37, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(395, '070         Laboratoire', 37, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(396, '080         R & D ', 37, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(397, '090         .', 37, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(398, 'Santé-Sécurité', 38, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(399, 'Ressources Humaines', 38, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(400, 'Production', 38, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(401, 'Environnement', 38, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(402, 'Direction', 38, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(403, 'Ventes', 38, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(404, 'Achats', 38, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(405, 'Qualité', 38, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(406, 'Opération Minières', 15, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(407, 'Odyssey - Construction', 15, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(408, 'Ressources humaines et santé sécurité', 15, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(409, 'Projets', 15, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(410, 'Odyssey - Mine', 15, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(411, 'Mécanique', 15, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(412, 'Developpement durable et environnement partenariat', 15, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(413, 'Communication et relation avec le milieu', 15, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(414, 'Odyssey', 15, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(415, 'Opération minière Sandvik', 15, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(416, 'Juridique', 15, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(417, 'Mine Géologie', 15, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(418, 'Mine Mécanique', 15, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(419, 'Ressources Naturelles Canada', 15, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(420, 'Ventes', 15, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(421, 'Santé et sécurité', 15, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(422, 'Mine entretien', 15, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(423, 'Soudeur', 15, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(424, 'Norascon', 15, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(425, 'Op.Mine - Maintenance', 15, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(426, 'Instrumentation', 15, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(427, 'Usine Planification', 15, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(428, 'Rochester NH', 15, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(429, 'Support technique', 15, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(430, 'Stagiaire', 15, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(431, 'Saint-Laurent QC', 15, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(432, 'Informatique', 15, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(433, '900         Indirects construction', 37, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(434, 'Administration', 37, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(435, 'Service technique', 37, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(436, 'Laminé', 36, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(437, 'Granulation', 36, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(438, 'Nettoyage', 36, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(439, 'Service d\'Impartition Industriel', 15, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(443, 'Usine', 40, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(444, 'Ressources Humaines', 40, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(445, 'Production', 40, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(446, 'Mécanique', 40, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(447, 'Électrique', 40, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(448, 'Amélioration continue', 15, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(449, 'Automatisation', 15, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(450, 'Ressources Humaines', 41, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(451, 'Santé-Sécurité', 41, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(452, 'Direction', 41, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(453, 'Production', 41, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(454, 'Maintenance', 41, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(455, 'departement test 27 mars  malala', 19, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(456, 'Opérations | Production', 45, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(457, 'Ressources Humaines', 45, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(458, 'Santé-Sécurité', 45, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(459, 'Maintenance', 45, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(460, 'Santé-Sécurité', 49, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(461, 'Ressources Humaines', 49, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(462, 'Formation', 49, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(463, 'Mine surface', 49, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(464, 'Usine', 49, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(466, 'Maintenance', 49, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(467, 'Services Surface', 49, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(468, 'Direction', 49, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(469, 'Santé-Sécurité', 50, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(470, 'Ressources Humaines', 50, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(471, 'Formation', 50, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(472, 'Mine surface', 50, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(473, 'Mine sous terre', 50, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(474, 'Usine', 50, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(475, 'Direction', 50, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(476, 'Garage', 50, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(477, 'Environnement', 50, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(478, 'Entrepôt', 50, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(479, 'Services Surface', 50, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(480, 'Santé-Sécurité', 51, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(481, 'Ressources Humaines', 51, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(482, 'Formation', 51, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(483, 'Maintenance mécanique', 51, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(484, 'Maintenance électrique', 51, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(485, 'Opérations | Production', 51, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(486, 'Bureau/ administration', 38, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(487, 'Mécaniciens', 38, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(488, 'Étudiant', 15, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(489, 'Parcs à résidus', 15, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(490, '11-Mine Operations', 24, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(491, '12-Mine Maintenance', 24, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(492, '13-Mine Geology', 24, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(493, '14-Mine Engineering', 24, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(494, '15-Mill Administration', 24, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(495, '16-Mill Operation', 24, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(496, '17-Mill Maintenance', 24, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(497, '18-Mill Metallurgy', 24, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(498, '19-Mill Assay Laboratory', 24, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(499, '20-General Management', 24, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(500, '21-Supply Chain', 24, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(501, '22-Human Resources', 24, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(502, '23-Security', 24, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(503, '24-IT', 24, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(504, '25-Accounting', 24, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(505, '26-Surface Support', 24, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(506, '27-Environment', 24, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(507, '28-Health&Safety', 24, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(508, 'Supervision', 15, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(509, 'Développement durable', 15, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(510, 'Direction', 51, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(511, 'Centrale Énergie', 50, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(512, 'Services Techniques', 50, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(513, 'Production', 52, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(514, 'Administration', 52, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(515, 'Garage', 52, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(516, 'AVP', 31, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(517, 'Camp', 54, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(518, 'Environnement', 54, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(519, 'Garage', 54, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(520, 'Géologie', 54, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(521, 'Groupe Endeavour', 54, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(522, 'Ressources-Humaines', 54, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(523, 'Santé-Sécurité', 54, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(524, 'Usine', 54, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(525, '10-Construction', 24, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(526, 'Approvisionnement', 21, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(527, 'Entretien mécanique', 21, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(528, 'Entretien électrique', 21, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(529, 'Instrumentation', 21, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(530, 'Entretien surface', 21, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(531, 'Mine', 21, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(532, 'Exploration', 21, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(533, 'Usine', 21, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(534, 'Ingénierie', 21, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(535, 'Géologie', 21, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(536, 'Direction', 15, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(537, 'Santé-Sécurité', 56, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(538, 'Ressources Humaines', 56, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(539, 'Usine', 56, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(540, 'Maintenance', 56, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(541, 'Laboratoire', 56, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(542, 'Entrepôt', 56, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(543, 'Planification', 56, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(544, 'Achats', 56, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(545, 'Comptabilité', 56, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(546, 'Mine sous terre', 57, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(547, 'Usine', 57, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(548, 'Maintenance', 57, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(549, 'Santé-Sécurité', 57, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(550, 'Ressources Humaines', 57, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(551, 'Administration', 57, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(552, 'Planification', 57, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(553, 'Comptabilité', 57, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(554, 'Entrepôt', 57, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(555, 'Expédition', 57, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(556, 'Services Surface', 57, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(557, 'Environnement', 57, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(558, 'Laboratoire', 57, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(559, 'open pit | mina a cielo abierto | mina a céu aberto', 58, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(560, 'underground mine | mina subterránea | mina subterrânea', 58, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(561, 'process plant | planta de procesado|fábrica de processamento', 58, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(562, 'maintenance | mantenimiento | manutenção', 58, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(563, 'human resources | recursos humanos | recursos humanos', 58, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(564, 'health & safety | salud y seguridad | saúde e segurança', 58, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(565, 'laboratory | laboratorio | laboratório', 58, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(566, 'management | gestión | gestão', 58, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(567, 'environment | entorno | ambiente', 58, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(568, 'Communication', 15, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(569, 'Ressources Humaines', 59, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(570, 'Production', 59, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(571, 'Maintenance', 59, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(572, 'Ressources Humaines', 61, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(573, 'Santé-Sécurité', 61, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(574, 'Formation', 61, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(575, 'Maintenance', 61, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(576, 'Usine', 61, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(577, 'Services Surface', 61, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(578, 'Ressources Humaines | Human Resources', 62, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(580, 'Expédition | Shipping', 62, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(582, 'Administration | Management', 62, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(583, 'Santé-Sécurité | Health & Safety', 62, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(584, 'Usine | Factory', 62, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(585, 'Approvisionnement', 15, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(593, 'Santé sécurité', 15, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(599, 'TRIAN', 21, '2024-10-05 06:40:37', '2024-10-05 06:40:37'),
(609, 'EXPLO', 21, '2024-10-05 06:40:37', '2024-10-05 06:40:37');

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
(1, 'Création de formulaire relié à une formation présentielle', 7, NULL, 1, 0, 0, '2024-07-14 03:16:44', '2024-09-10 16:54:59'),
(2, 'Test 2', 7, NULL, 1, 1, 2, '2024-07-14 03:16:44', '2024-08-25 04:31:47'),
(3, 'Test 3', 9, NULL, 1, 0, 0, '2024-07-14 03:16:44', '2024-07-14 03:16:44'),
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
(39, 7, 'Test Field Work 2', 19, NULL, 2, 1, '2024-08-25 15:04:02', '2024-08-25 15:04:02'),
(40, 1, 'Nom & prénom', 3, 'Test', 2, 0, '2024-09-10 16:36:32', '2024-09-10 17:10:56'),
(41, 1, 'Nombre d\'enfants', 5, 'Nombre d\'enfants|Un|Deux|Trois', 3, 0, '2024-09-10 16:38:03', '2024-09-10 16:38:03'),
(42, 1, 'User Signature', 16, NULL, 5, 0, '2024-09-13 18:10:04', '2024-09-13 18:10:55');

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
(2, 'JB 2', 'DESC JB2', 1, 'JB2 PRE', 1, '2024-07-27 08:02:47', '2024-07-27 08:02:47'),
(6, 'Opérateur de cam.prod PBO', '', 18, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(8, 'Opérateur Usine', 'Liste des pré-requis pour occuper un poste d\'opérateur à l\'usine', 15, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(211, 'ADM-001-Paie maître', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(212, 'ADM-002-Commis aux comptes payables', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(213, 'ADM-003-Accountant', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(214, 'ADM-004-Comptable senior', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(215, 'ADM-006-Technicien comptable', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(216, 'ADM-007-Technicien paie et comptabilité', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(217, 'ADM-008-Contrôleur', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(218, 'ADM-009-Étudiant', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(219, 'ADM-011-Comptable junior', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(220, 'ADM-014-Comptable junior', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(221, 'ADM-015-Coordonnateur de la paie', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(222, 'APP-001-Acheteur junior', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(223, 'APP-003-Opérateur d\'équipement lourd classe 2', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(224, 'APP-004-Commis à l\'entrepôt', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(225, 'APP-005-Coordonnateur en approvisionnement', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(226, 'APP-006-Surintendant approvisionnement', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(227, 'APP-007-Acheteur', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(228, 'APP-008-Opérateur d\'équipement lourd classe 1', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(229, 'APP-009-Opérateur d\'équipement lourd classe 3', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(230, 'APP-010-Étudiant', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(231, 'APP-011-Coordonnateur senior en approvisionnement', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(232, 'APP-013-Coordonnateur senior achats et entrepôts', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(233, 'APP-014-Coordonnateur en approvisionnement stratégique', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(234, 'CAP-001-Coordonnateur senior  Rampe de transport', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(235, 'CON-001-Construction project superintendent', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(236, 'CON-002-Ingénieur sr géotechnique', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(237, 'DIR-001-Adjoint à la direction', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(238, 'DIR-002-Adjoint administratif', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(239, 'DIR-003-Directeur de l\'exploration Est du Canada', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(240, 'DIR-006-Directeur finances et administration', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(241, 'DIR-010-Conseiller en communication', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(242, 'DIR-011-Stagiaire', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(243, 'DIR-014-Directeur santé et sécurité mondial', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(244, 'DIR-015-Adjoint exécutif au VPDG', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(245, 'DIR-016-Directeur projets construction', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(246, 'DIR-018-Directeur principal opérations et SST', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(247, 'DIR-019-Directeur operations et entretien Mine', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(248, 'DIR-021-Directeur usine', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(249, 'DIR-022-Directeur RH', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(250, 'DIR-024-Surintendant com stratégiques relations communauté', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(251, 'ELD-001-Employé Eldoradogold', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(252, 'ELE-001-Coordonnateur en automatisation', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(253, 'ELE-002-Électricien classe 2', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(254, 'ELE-003-Électricien classe 1', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(255, 'ELE-004-Électricien classe 3', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(256, 'ELE-005-Planificateur électrique', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(257, 'ELE-006-Superviseur entretien électrique', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(258, 'ELE-007-General electrical supervisor', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(259, 'ELE-008-Surintendant électrique', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(260, 'ELE-009-Instrumentation and control technician class 1', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(261, 'ELE-010-Technicien en instrumentation et contrôle classe 1', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(262, 'ELE-011-Technicien en instrumentation et contrôle classe 2', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(263, 'ELE-012-Technicien en instrumentation et contrôle classe 3', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(264, 'ELE-013-Stagiaire', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(265, 'ELE-014-Stagiaire', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(266, 'ELE-015-Surintendant électrique et services surface', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(267, 'ELE-016-Coordonnateur senior électrique', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(268, 'ELE-017-Superviseur général électrique et services surface', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(269, 'ELE-099-chef d\'équipe instrumentation et contrôle', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(270, 'ELE-100-Entrepreneur Électrique surface', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(271, 'ELE-101-Entrepreneur Électrique surface et sous terre', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(272, 'ENV-001-Coordonnateur en environnement', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(273, 'ENV-002-Sustainable development superintendent', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(274, 'ENV-003-Environment operation superintendant', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(275, 'ENV-004-Technicien en environnement', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(276, 'ENV-005-Conseiller en environnement', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(277, 'ENV-006-Coordonnateur senior en environnement', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(278, 'ENV-007-Stagiaire', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(279, 'ENV-008-Surintendant Principal Environnement', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(280, 'ENV-010-Expert-conseil  projets et permis', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(281, 'ENV-011-Gestionnaire de système en environnement', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(282, 'ENV-012-Surintendant Environnement', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(283, 'ETU-001-Étudiant Cégep 2 - Usine', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(284, 'ETU-002-Étudiant Universitaire 1 - Adm.', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(285, 'ETU-003-Étudiant Universitaire 1 - Approv.', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(286, 'ETU-004-Étudiant Universitaire 2 - Surface', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(287, 'EXP-001-Assistant technique à l\'exploration', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(288, 'EXP-002-Géologue', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(289, 'EXP-003-Géologue d\'exploration Intermédiaire - Explo', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(290, 'EXP-004-Géologue modélisation et ressources - Explo', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(291, 'EXP-005-Géologue senior', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(292, 'EXP-006-Préposé à la carothèque classe 1', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(293, 'EXP-007-Coreshack attendant class 2', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(294, 'EXP-008-Superviseur technique', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(295, 'EXP-010-Chef géologue', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(296, 'EXP-011-Stagiaire', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(297, 'EXP-012-Étudiant', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(298, 'EXP-013-Technicien en gestion de données', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(299, 'EXP-014-Géologue junior', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(300, 'EXP-015-Préposé à la carothèque classe 1', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(301, 'EXP-016-Préposé à la carothèque classe 2', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(302, 'EXP-017-Préposé à la carothèque classe 3', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(303, 'EXP-018-Surintendante exploration', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(304, 'EXP-100-Entrepreneur Exploration', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(305, 'EXP-102-Forage Orbit Garant Surface', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(306, 'EXP-103-Étudiant CFPVD Forage Surface', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(307, 'GEO-001-Chef géologue', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(308, 'GEO-002-Géologue', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(309, 'GEO-003-Geologue junior de production', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(310, 'GEO-004-Géologue junior', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(311, 'GEO-005-Géologue senior', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(312, 'GEO-006-Coreshack attendant class 1', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(313, 'GEO-007-Technicien en géologie base de données et dessin', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(314, 'GEO-010-Stagiaire', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(315, 'GEO-011-Étudiant', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(316, 'GEO-012-Technicien en géologie', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(317, 'GEO-013-Préposé à la carothèque classe 1', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(318, 'GEO-021-Géologue exploration', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(319, 'INF_005-Surintendant TI', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(320, 'INF-001-IT chief', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(321, 'INF-002-Technicien en informatique', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(322, 'INF-003-Administrateur systèmes', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(323, 'INF-004-Senior system administrator IT technician', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(324, 'INF-006-Coordonnateur TI', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(325, 'INF-007-Stagiaire', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(326, 'INF-008-Étudiant', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(327, 'ING-001-Chef ingénieur', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(328, 'ING-002-Ingenieur en mecanique des roches', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(329, 'ING-003-Ingenieur en planification', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(330, 'ING-004-Ingénieur minier', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(331, 'ING-005-Ingénieur minier junior', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(332, 'ING-006-Ingénieur minier senior', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(333, 'ING-007-Adjoint administratif', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(334, 'ING-008-Stagiaire', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(335, 'ING-009-Technicien minier', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(336, 'ING-010-Technicien minier senior', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(337, 'ING-011-Technicien minier senior', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(338, 'ING-012-Administrative assistant', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(339, 'ING-013-Stagiaire', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(340, 'ING-014-Junior mining technician', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(341, 'ING-015-Ingénieur construction', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(342, 'ING-016-Ingénieur minier planification', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(343, 'ING-017-Surintendant ingénierie', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(344, 'ING-018-Surintendant  services technique', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(345, 'ING-019-Technicien contrôle de terrain', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(346, 'ING-021-Adjoint à la direction principal', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(347, 'ING-022-Coordonnateur senior  Rampe de transport', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(348, 'ING-100-Géoposition', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(349, 'MEC-001-Planificateur mécanique', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(350, 'MEC-002-Planificateur mécanique senior', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(351, 'MEC-003-Superviseur entretien mécanique', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(352, 'MEC-005-Mecanicien fixe classe 2', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(353, 'MEC-006-Mécanicien fixe classe 1', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(354, 'MEC-007-Mécanicien fixe classe 2', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(355, 'MEC-008-Mécanicien foreuse classe 1 - Ent. méc', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(356, 'MEC-009-Mécanicien mobile classe 2', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(357, 'MEC-010-Mécanicien mobile classe 3', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(358, 'MEC-011-Superviseur général mécanique', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(359, 'MEC-012-Journalier entretien', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(360, 'MEC-013-Surintendant mécanique', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(361, 'MEC-014-Mécanicien mobile classe 1', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(362, 'MEC-015-Continuous improvement specialist', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(363, 'MEC-016-Mécanicien fixe classe 3', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(364, 'MEC-017-Fiabiliste', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(365, 'MEC-019-Stagiaire', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(366, 'MEC-020-Coordonnateur senior entretien', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(367, 'MEC-023-Spécialiste senior en amélioration continue', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(368, 'MEC-100-Entrepreneur Mécanique Surface', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(369, 'MEC-101-Entrepreneur mécanique surface et sous-terre', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(370, 'MIN-001-Capitaine', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(371, 'MIN-002-Dynamiteur chargement', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(372, 'MIN-003-Dynamiteur long trou', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(373, 'MIN-004-Ingénieur de production - Mine', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(374, 'MIN-005-Foreur long trou', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(375, 'MIN-006-Mineur de construction', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(376, 'MIN-007-Mineur de développement boulonneuse', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(377, 'MIN-008-Mineur de développement jumbo', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(378, 'MIN-009-Mineur de service général', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(379, 'MIN-010-Mineur de service au développement', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(380, 'MIN-011-Opérateur camion production', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(381, 'MIN-012-Opérateur chargeuse navette', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(382, 'MIN-013-Opérateur de niveleuse', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(383, 'MIN-014-Superviseur mine', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(384, 'MIN-015-Surintendant mine', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(385, 'MIN-016-Technicien salle de contrôle', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(386, 'MIN-017-Assistant surintendant mine', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(387, 'MIN-018-Mineur de préparation de chantier', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(388, 'MIN-019-Apprenti mineur de service général', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(389, 'MIN-020-Capitaine senior', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(390, 'MIN-021-Stagiaire', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(391, 'MIN-022-Senior technician control room', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(392, 'MIN-023-Superviseur mine - Forage dynamitage', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(393, 'MIN-024-Commis', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(394, 'MIN-025-Superviseur salle de contrôle', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(395, 'MIN-026-Ingénieur logistique opérationnelle', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(396, 'MIN-099-Apte au temps suplémentaire de mineur de service', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(397, 'MIN-100-Entrepreneur mine surface et sous terre', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(398, 'MIN-101-Machine Roger International Inc.', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(399, 'MIN-103-Etudiants CFPVD Mine extraction', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(400, 'MIN-104-Forage Orbit Garant Sous-Terre', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(401, 'MIN-108-Groupe minier CMAC Thyssen Inc.', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(402, 'MIN-109-Procon est du canada', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(403, 'MIN-110-L. Fournier & Fils inc.', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(404, 'MIN-113-Métal Plus Inc.', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(405, 'MIN-114-Moreau Industries', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(406, 'MIN-115-Orica Canada Inc.', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(407, 'MIN-116-PL Industries Inc', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(408, 'MIN-117-Procon Est du Canada Ltée', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(409, 'MIN-120-Soudure DuFer', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(410, 'MIN-123-Méga Centre Kubota', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(411, 'MIN-126-Meglab', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(412, 'RHU-001-Agente aux ressources humaines', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(413, 'RHU-002-Concierge', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(414, 'RHU-003-Conseiller aux ressources humaines', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(415, 'RHU-004-Coordonnatrice en developpement organisationnel', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(416, 'RHU-005-Coordonnateur senior aux ressources humaines', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(417, 'RHU-006-Housekeeping attendant', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(418, 'RHU-007-Formateur', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(419, 'RHU-008-Superviseur formateur formation opérationnelle', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(420, 'RHU-009-Surintendant aux ressources humaines', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(421, 'RHU-010-Commis administratif à la formation', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(422, 'RHU-011-Human resources coordinator', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(423, 'RHU-012-Réceptionniste/Commis administratif', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(424, 'RHU-013-Stagiaire', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(425, 'RHU-014-Coordonnateur senior développement organisationnel', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(426, 'RHU-016-Étudiant', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(427, 'RHU-018-Préposé à l\'entretien ménager', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(428, 'SST-001-Agent d\'accueil et santé sécurité', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(429, 'SST-002-Coordonnateur en santé sécurité', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(430, 'SST-003-Surintendant santé sécurité', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(431, 'SST-004-Infirmier', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(432, 'SST-005-Coordonnateur senior santé et sécurité', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(433, 'SST-006-Expert conseil stratégique et projets spéciaux', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(434, 'SST-007-Stagiaire', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(435, 'SST-008-Étudiant', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(436, 'SST-099-Membre du CSS', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(437, 'SST-100-Membre équipe Sauvatage Minier', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(438, 'SST-101-Secouriste en milieu de travail', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(439, 'SST-111-Industrial scientific', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(440, 'STA-001-Stagiaire Cégep 1 - Entretien électrique', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(441, 'STA-002-Stagiaire Cégep 2 - Ingénierie', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(442, 'STA-003-Stag. Universitaire 1 - Mécanique', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(443, 'STA-004-Stag. Universitaire 1 - Environnement', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(444, 'STA-005-Stagiaire', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(445, 'STA-006-Stagiaire', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(446, 'STA-007-Stagiaire', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(447, 'STA-008-Stagiaire', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(448, 'STA-009-Stag. Universitaire 3 - SST', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(449, 'STA-010-Stagiaire', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(450, 'STA-011-Stag. Universitaire 4 - Entretien', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(451, 'STA-012-Stag. Universitaire 4 - Mine', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(452, 'SUR-001-Menuisier classe 1', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(453, 'SUR-002-Opérateur d\'équipement lourd classe 1', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(454, 'SUR-003-Opérateur d\'équipement lourd classe 2', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(455, 'SUR-004-Opérateur d\'équipement lourd classe 3', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(456, 'SUR-005-Superviseur de chantier', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(457, 'SUR-006-Menuisier et services surface', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(458, 'SUR-007-Étudiant', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(459, 'SUR-008-Etudiant', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(460, 'SUR-009-Superviseur services surface', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(461, 'SUR-010-Services surface supervisor', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(462, 'SUR-011-Préposé à la sècherie', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(463, 'SUR-012-Journalier surface', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(464, 'SUR-100-Agent de sureté Garda', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(465, 'SUR-101-Construction Sayeur Électrique', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(466, 'SUR-102-CB Prévention', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(467, 'SUR-103-Groupe Canam', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(468, 'SUR-104-Structures MFV', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(469, 'SUR-105-Construction T.S.L inc.', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(470, 'SUR-106-Distribution Mécalex', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(471, 'SUR-107-Inno Hyg', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(472, 'SUR-108-Toitures Moses', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(473, 'SUR-109-Chapiteaux Abitibi', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(474, 'SUR-110-SBD Consultant', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(475, 'SUR-111-Immeuble Dion', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(476, 'SUR-112-Technicom Nord-Ouest', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(477, 'SUR-113-Ciment PG Inc.', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(478, 'SUR-114-Le groupe Renocontrol', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(479, 'SUR-115-SPI Santé Sécurité', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(480, 'SUR-116-Alarme La-Sar', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(481, 'SUR-117-Trimline', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(482, 'SUR-118-Ébénisterie AMB', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(483, 'SUR-119-Nettoyage C-Pro', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(484, 'SUR-120-Adama Productions', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(485, 'SUR-122-Béton surface A-T', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(486, 'SUR-123-ALS minerals', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(487, 'USI-Mecanicien fixe classe 1', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(488, 'USI-001-Journalier opération', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(489, 'USI-002-Mécanicien fixe classe 2', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(490, 'USI-003-Mécanicien fixe classe 3', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(491, 'USI-004-Métallurgiste', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(492, 'USI-005-Opérateur d\'utilité', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(493, 'USI-006-Superviseur opérations', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(494, 'USI-007-Mill superintendant', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(495, 'USI-008-Technicien senior en metallurgie', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(496, 'USI-009-Opérateur concasseur', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(497, 'USI-010-Opérateur broyage', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(498, 'USI-011-Opérateur solution', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(499, 'USI-012-Planificateur mécanique', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(500, 'USI-013-Raffineur', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(501, 'USI-014-Superviseur entretien électrique', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(502, 'USI-015-Superviseur entretien électrique/ services surface', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(503, 'USI-016-', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(504, 'USI-017-Superviseur entretien mécanique', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(505, 'USI-018-Concierge - Journalier surface', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(506, 'USI-019-Mécanicien fixe classe 1', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(507, 'USI-020-Électricien classe 3', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(508, 'USI-021-Électricien classe 2', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(509, 'USI-022-Électricien classe 1', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(510, 'USI-023-Technicien en instrumentation et contrôle classe 3', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(511, 'USI-024-Technicien en instrumentation et contrôle classe 2', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(512, 'USI-025-Technicien en instrumentation et contrôle classe 1', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(513, 'USI-026-Senior metallurgist', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(514, 'USI-027-Apprenti journalier opérations', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(515, 'USI-028-Apprenti mécanicien fixe', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(516, 'USI-029-Opérateur d\'équipement lourd classe 1', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(517, 'USI-030-Heavy equipment operator class 2', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(518, 'USI-031-Opérateur d\'équipement lourd classe 3 - surface', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(519, 'USI-032-Stagaire entretien mécanique', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(520, 'USI-033-Etudiant', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(521, 'USI-0331-Étudiant', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(522, 'USI-034-Acheteur senior', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(523, 'USI-035-Commis à l\'entrepôt', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(524, 'USI-036-Mécanicien de bâtiment', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(525, 'USI-037-Menuisier et services surface', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(526, 'USI-038-Chef équipe services surface', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(527, 'USI-039-Apprenti électricien', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(528, 'USI-040-Coordonnateur senior santé et sécurité', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(529, 'USI-041-Adjoint administratif', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(530, 'USI-042-Coordonnateur en automatisation', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(531, 'USI-043-Stagiaire', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(532, 'USI-044-Stagiaire', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(533, 'USI-045-Superviseur général entretien usine', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(534, 'USI-046-Heavy equipment operator class 1', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(535, 'USI-047-Opérateur d\'équipement  lourd classe 2 - usine', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(536, 'USI-048-Opérateur d\'équipement lourd classe 3 - usine', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(537, 'USI-049-Trainee', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(538, 'USI-050-Étudiant', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(539, 'USI-051-Superviseur général opérations', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(540, 'USI-052-Surintendant usine en développement', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(541, 'USI-053-Conseiller en santé sécurité', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(542, 'USI-054-Acheteur stratégique', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(543, 'USI-055-Coordonnateur senior approvisionnement stratégique', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(544, 'USI-056-Acheteur', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(545, 'USI-058-Commis à l\'entrepôt', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(546, 'USI-059-Spécialiste  Instrumentation et contrôle', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(547, 'USI-060-Technicien métallurgie', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(548, 'USI-061-Surintendant  Entretien et projets', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(549, 'USI-062-Adjoint à la direction', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(550, 'USI-100-Entrepreneurs Usine', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(551, 'USI-101-Entrepreneur électrique Usine', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(552, 'USI-102-Entrepreneur mécanique Usine', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(553, 'USI-103-Etudiant CFPVD Traitement', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(554, 'USI-104-A.B.F. Mines Inc.', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(555, 'USI-105-ASDR Solution', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(556, 'USI-106-Blais Industries', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(557, 'USI-107-Construction Sayeur Électrique', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(558, 'USI-108-Construction Tech inc', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(559, 'USI-109-L. Fournier & Fils Inc.', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(560, 'USI-110-GP Construction de Val-D\'Or', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(561, 'USI-111-Guay Inc.', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(562, 'USI-112-Moreau Industries', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(563, 'USI-113-Groupe Promec Inc.', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(564, 'USI-114-Service SC Inc.', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(565, 'USI-115-Soudure DuFer', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(566, 'USI-116-Construction Talbon', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(567, 'USI-117-Corriveau J.L.', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(568, 'USI-118-Métal Plus Inc.', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(569, 'USI-119-PDG Industries', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(570, 'USI-120-MP Solution', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(571, 'USI-121-Lanexco', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(572, 'USI-123-Immeuble DION', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(573, 'USI-124-Aspirateur du Nord', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(574, 'USI-125-MEGLAB', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(575, 'USI-126-Qualipro', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(576, 'USI-128-DUMCO', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(577, 'USI-129-BBA', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(578, 'USI-130-WSP', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(579, 'USI-131-Techno lignes', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(580, 'USI-132-L. Boutin et associés', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(581, 'USI-133-Gestion PB', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(582, 'USI-134-Hamel Arpentage', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(583, 'USI-135-Dynamitage Castonguay', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(584, 'USI-136-AAC Solution Inc.', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(585, 'USI-137-Tycin', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(586, 'USI-138-Intervention Swat Crete', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(587, 'USI-139-Les puits RH inc.', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(588, 'USI-140-Location JL', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(589, 'USI-141-Rematech Bremo', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(590, 'USI-142-Construction Audet & Knight', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(591, 'USI-143-Ciment Gobeil', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(592, 'USI-144-Poly Dalle', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(593, 'USI-145-Installation D', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(594, 'USI-150-Acier AGF', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(595, 'USI-151-Construction Socomec', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(596, 'USI-152-Construction Pro-Mine', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(597, 'USI-153-Gicleur du Nord', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(598, 'USI-154-Excavation DG', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(599, 'USI-155-Construction KG2', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(600, 'USI-156-Excavation René St-Pierre', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(601, 'USI-157-Logitech', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(602, 'USI-158-Technosub', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(603, 'USI-159-Propane Nord Ouest', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(604, 'USI-161-Armature nationale', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(605, 'USI-163-Services TGL', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(606, 'USI-164-Forage Giroux', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(607, 'USI-165-Wood', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(608, 'USI-166-AmNor', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(609, 'USI-167-Conetec', '', 21, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(610, 'test', '', 19, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(611, 'contre maitre mine production', 'formation et procedre', 19, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(612, 'test01', 'fq', 19, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(614, 'Test pour mes apprentis', 'Va aider à comprendre comment marche mes apprentis', 19, 'PA555', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(616, 'Manoeuvre BPO', '', 18, '', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(618, 'Itinéraire par poste test MAJ', '', 19, 'IP MAJ', 1, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(835, 'Electromécanicien', '', 36, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(836, 'Emballeur', '', 36, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(837, 'Monteur / Régleur / Échantillonneur', '', 36, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(838, 'Machiniste / Outilleur', '', 36, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(840, 'Contrôleur qualité', '', 36, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(841, 'Cariste', '', 36, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(842, 'Opérateur opérations secondaires', '', 36, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(843, 'Opérateur composé', '', 36, NULL, 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(845, 'Poste Empaquetage', 'Formations nécessaires en lien avec le poste d\'empaquetage.', 20, 'PACK-001', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(849, 'test concasseur', 'sfgjhsjsh', 19, 'test concasseur', 1, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(850, 'Assistant technique', '', 36, '', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(851, 'Nettoyeur', '', 36, '', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(852, 'Opérateur granulation', '', 36, '', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(853, 'Opérateur laminé', '', 36, '', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(854, 'test itinéraire 27 mars malala', 'test itinéraire 27 mars malala', 19, 'ti27m', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(855, 'Alimentation', 'package de formation', 38, 'alim', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(863, 'Mine Operations - Mine Manager', '', 24, '11001', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(864, 'Mine Operations - Mine Superintendent', '', 24, '11002', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(865, 'Mine Operations - Mine Ops. General Foreman', '', 24, '11003', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(866, 'Mine Operations - Supervisor', '', 24, '11004', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(867, 'Mine Operations - Mine D&B  Supervisor', '', 24, '11005', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(868, 'Mine Operations - Clerk', '', 24, '11006', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(869, 'Mine Operations - Trainer', '', 24, '11007', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(870, 'Mine Operations - Shovel/Excavator Operator', '', 24, '11008', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(871, 'Mine Operations - Loader Operator', '', 24, '11009', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(872, 'Mine Operations - Haul Truck Operator', '', 24, '11010', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(873, 'Mine Operations - Drill & Blast Operator', '', 24, '11011', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(874, 'Mine Operations - Dozer Operator', '', 24, '11012', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(875, 'Mine Operations - Grade Operator', '', 24, '11013', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(876, 'Mine Operations - Ancillary Equipement Operator', '', 24, '11014', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(877, 'Mine Maintenance - Superintendent', '', 24, '12001', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(878, 'Mine Maintenance - General Foreman', '', 24, '12002', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(879, 'Mine Maintenance - Supervisor', '', 24, '12003', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(880, 'Mine Maintenance - Planner', '', 24, '12004', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(881, 'Mine Maintenance - Clerk', '', 24, '12005', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(882, 'Mine Maintenance - Mechanic', '', 24, '12006', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(883, 'Mine Maintenance - Electrician', '', 24, '12007', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(884, 'Mine Maintenance - Welder/Machinist', '', 24, '12008', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(885, 'Mine Maintenance - Fuel & Lube Technician', '', 24, '12009', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(886, 'Mine Maintenance - Toolcrib attendant', '', 24, '12010', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(887, 'Mine Maintenance - Maint. Helper', '', 24, '12011', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(888, 'Geology - Chief Geologist', '', 24, '13001', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(889, 'Geology - Geologist', '', 24, '13002', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(890, 'Geology - Geology Technician', '', 24, '13003', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(891, 'Geology - Grade Control Laborers / Samplers', '', 24, '13004', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(892, 'Engineering - Chief Mine Engineer', '', 24, '14001', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(893, 'Engineering - Short-Term Planning Engineer', '', 24, '14002', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(894, 'Engineering - Junior Mine Engineer', '', 24, '14003', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(895, 'Engineering - Technician', '', 24, '14004', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(896, 'Engineering - Clerk', '', 24, '14005', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(897, 'Mill Administration - Mill Superintendent', '', 24, '15001', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(898, 'Mill Administration - Assistant Mill Superintendent', '', 24, '15002', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(899, 'Mill Operations - Supervisor', '', 24, '16001', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(900, 'Mill Operations - Processing Milling Operator IV', '', 24, '16002', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(901, 'Mill Operations - Processing Milling Operator III', '', 24, '16003', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(902, 'Mill Operations - Processing Milling Operator II', '', 24, '16004', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(903, 'Mill Operations - Processing Milling Operator I', '', 24, '16005', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(904, 'Mill Operations - Processing Mobile Equipment Operator', '', 24, '16006', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(905, 'Mill Maintenance - Maint. Mechanical Foreman', '', 24, '17001', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(906, 'Mill Maintenance - Mechanical Planner', '', 24, '17002', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(907, 'Mill Maintenance - Mechanic', '', 24, '17003', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(908, 'Mill Maintenance - Pipefitter', '', 24, '17004', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(909, 'Mill Maintenance - Welder', '', 24, '17005', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(910, 'Mill Maintenance - Electrical Planner', '', 24, '17006', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(911, 'Mill Maintenance - Electrician', '', 24, '17007', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(912, 'Mill Maintenance - Technician', '', 24, '17008', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(913, 'Mill Metallurgy - Chief Metallurgist', '', 24, '18001', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(914, 'Mill Metallurgy - Metallurgist', '', 24, '18002', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(915, 'Mill Metallurgy - Junior Metallurgist', '', 24, '18003', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(916, 'Mill Metallurgy - Metallurgical Technician', '', 24, '18004', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56');
INSERT INTO `job_training_group` (`id`, `name`, `description`, `company_id`, `prefix`, `under_revision`, `created_at`, `updated_at`) VALUES
(917, 'Mill Assay Laboratory - Chief Chemist', '', 24, '19001', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(918, 'Mill Assay Laboratory - Chemist', '', 24, '19002', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(919, 'Mill Assay Laboratory - Sample Preparation', '', 24, '19003', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(920, 'Mill Assay Laboratory - Fusion Technician', '', 24, '19004', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(921, 'Mill Assay Laboratory - Wet Laboratory Technician', '', 24, '19005', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(922, 'General Manager', '', 24, '20001', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(923, 'Receptionist/Executive assistant', '', 24, '20002', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(924, 'Supply Chain / Warehouse Manager', '', 24, '21001', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(925, 'Supply Chain - Senior Buyer / Contracts Specialist', '', 24, '21002', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(926, 'Supply Chain - Purchasing agent', '', 24, '21003', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(927, 'Supply Chain Supervisor', '', 24, '21004', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(928, 'Supply Chain - Purchasing / Inventory agent', '', 24, '21005', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(929, 'Supply Chain - Warehouse Technician', '', 24, '21006', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(930, 'HR Superintendent', '', 24, '22001', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(931, 'HR Advisor', '', 24, '22002', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(932, 'HR First Nations/Community Liaison', '', 24, '22003', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(933, 'HR Training Coordinator', '', 24, '22004', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(934, 'HR Mine Ops. Trainer', '', 24, '22005', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(935, 'HR Mine Maint. Trainer', '', 24, '22006', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(936, 'HR H&S Trainer/Inductions', '', 24, '22007', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(937, 'Security Supervisor', '', 24, '23001', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(938, 'Security Agent', '', 24, '23002', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(939, 'IT Technicians', '', 24, '24001', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(940, ' Accounting Chief Accountant', '', 24, '25001', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(941, ' Accounting Accountant', '', 24, '25002', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(942, ' Accounting Payables clerk', '', 24, '25003', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(943, ' Accounting Payroll clerk', '', 24, '25004', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(944, ' Accounting Project Control Specialist', '', 24, '25005', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(945, 'Surface Support Supervisor', '', 24, '26001', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(946, 'Surface Support Water treatment plant operator', '', 24, '26002', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(947, 'Surface Support Electrican', '', 24, '26003', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(948, 'Surface Support Carpenter', '', 24, '26004', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(949, 'Surface Support Plumber', '', 24, '26005', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(950, 'Surface Support Heavy Equipment operator', '', 24, '26006', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(951, 'Environmental Superintendant', '', 24, '27001', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(952, 'Environmental Coordinator', '', 24, '27002', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(953, 'Environment Laborer', '', 24, '27003', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(954, 'Environmental Technician', '', 24, '27004', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(955, 'HSE Manager', '', 24, '28001', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(956, 'H&S Coordinator & Emergency Response', '', 24, '28002', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(957, 'H&S Site Medical / Paramedic / ERT Specialist', '', 24, '28003', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(959, 'ODY - Mineur de service', '', 15, 'ODY_MIN_POSTE_001', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(960, 'ODY - Opérateur camion', '', 15, 'ODY_MIN_POSTE_002', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(961, 'ODY - Opérateur de chargeuse navette', '', 15, 'ODY_MIN_POSTE_003', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(962, 'ODY - Mineur support aux opérations', '', 15, 'ODY_MIN_POSTE_004', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(963, 'ODY - Mineur chargement d\'explosifs', '', 15, 'ODY_MIN_POSTE_005', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(964, 'ODY - Opérateur de boulonneuse', '', 15, 'ODY_MIN_POSTE_006', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(965, 'ODY - Spécialiste forage', '', 15, 'ODY_MIN_POSTE_007', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(966, 'Itinéraire mai', 'desc mai', 19, 'itm', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(967, 'im', 'desc', 19, 'Itinéraire mai', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(968, 'Opérateur de chargeuse sur roues, PBO', '', 18, '', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(969, 'MCM_Accueil_Usine_de_remblais', '', 15, 'MCM_IND_USI_002', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(970, 'MCM_Usine : Remblais abrégé', 'Formation pour les travailleurs de l\'usine qui doivent avoir accès à l\'usine de remblais.', 15, 'MCM_USI_REM1', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(971, 'Créer une itinéraire par poste formateur', '', 19, 'Form0135', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(972, 'Acceuil', 'Formation d\'accueil des nouveaux arrivants st-joseph', 38, '', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(973, 'Préposé Lattes Emballage', 'Carnet de tâches', 38, 'P. LE', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(974, 'Opérateur Empileuse', 'Carnet de tâches et procédures', 38, 'OE', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56'),
(975, 'Opérateur Classement Ébouteur', 'Carnet de tâche et procédures', 38, 'OCE', 0, '2024-10-05 06:35:56', '2024-10-05 06:35:56');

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
(13, 1, 1, '2024-08-16 04:53:07', '2024-08-16 04:53:07'),
(14, 972, 6, '2024-10-05 06:38:22', '2024-10-05 06:38:22');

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
-- Structure de la table `library_video`
--

DROP TABLE IF EXISTS `library_video`;
CREATE TABLE `library_video` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `company_id` int(11) NOT NULL,
  `department_id` int(11) DEFAULT NULL,
  `work_id` int(11) DEFAULT NULL,
  `date_creation` date DEFAULT NULL,
  `filename` varchar(512) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `filetype` varchar(20) DEFAULT NULL,
  `url` varchar(512) DEFAULT NULL,
  `display_order` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `library_video_history`
--

DROP TABLE IF EXISTS `library_video_history`;
CREATE TABLE `library_video_history` (
  `id` int(11) NOT NULL,
  `library_video_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `start_time` int(11) DEFAULT NULL,
  `stop_time` int(11) DEFAULT NULL,
  `date` date NOT NULL,
  `duration` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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
(7, 'trainings', 'assign_trainings', 'lms_training_to_one_user', 'LEFT', 7, 'fluent:book-compass-20-regular', '/{locale}/assign-users', 1, '2024-07-11 03:44:00', '2024-09-24 18:50:56'),
(8, 'trainings', 'assign_trainings', 'lms_training_to_a_batch_of_users', 'LEFT', 8, 'fluent:book-compass-20-regular', '/{locale}/assign-groups', 1, '2024-07-11 03:44:00', '2024-09-24 18:51:04'),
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
(17, 'Test PRocedure 2', 'Theory / Exercises', 1, NULL, NULL, 1, 0, 0, 0, '2024-08-21 17:15:39', '2024-10-12 14:12:53'),
(18, 'Test Module EXam', 'Exam', 1, NULL, NULL, 1, 0, 0, 0, '2024-10-12 14:13:12', '2024-10-12 14:13:12'),
(19, 'TT Mod 1', 'Theory / Exercises', 1, NULL, NULL, 1, 0, 0, 0, '2024-10-17 19:07:18', '2024-10-17 19:07:18'),
(20, 'TT Mod 2', 'Theory / Exercises', 1, NULL, NULL, 1, 0, 0, 0, '2024-10-17 19:07:27', '2024-10-17 19:07:27');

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
(1, 1, 1, 10.00, 10, '2024-08-15', '2024-08-22', 'a:1:{i:0;i:1;}', 5, 'a:1:{s:11:\"laravel.png\";s:94:\"public/documents/09847cc5a062c4439983b5494a02371a/0ZscD41hmBoGCgAOR5aJmLTUEHKM7wcyHIEZuRem.png\";}', 1, 1, 1, '22:27:48', '18:32:48', 0, 1, '\'\'', 0, 0, 0, 0, '2024-08-27 15:29:17', '2024-09-22 06:15:37'),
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
(2, 'Qualité assurance 2022-05-05', NULL, 1, '2024-07-14 03:52:44', '2024-07-14 04:31:29'),
(3, 'Test report 2', NULL, 1, '2024-07-14 03:52:44', '2024-07-14 04:31:29');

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
('2xcrjIMbAP1wOnBjWf2RLbSlnoCxp3pA6FwYJSjt', NULL, '172.18.0.1', 'Transmission/3.00', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiVjRla05EUVR6WjJKQXZqS3lGRXNQYTdyTHdPanZ3ZzlFdEpYb0pEMSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjM4OiJodHRwOi8vdHJhY2tlci50b3JyZW50eW9yZy5wbC9hbm5vdW5jZT9jb21wYWN0PTEmZG93bmxvYWRlZD05NDg5NjEyODAmaW5mb19oYXNoPSU4NSVGMyU5QSUyOSVCQyVDRUslQkQlOTAlQUF3JUMwJTA5JTAxJURDJTg4aSUxRlN3JmtleT0yMjFhOGIxNiZsZWZ0PTEwNDQ0NDA2Nzg0Jm51bXdhbnQ9ODAmcGVlcl9pZD0tVFIzMDAwLWJ4eTNxZnVxMDcxdSZwb3J0PTUxNDEzJnN1cHBvcnRjcnlwdG89MSZ1cGxvYWRlZD0wIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1729649125),
('31hFrYKNO91CciT4MOh7gs4Nzy7wOIIB66r4t4H1', NULL, '172.18.0.1', 'Transmission/3.00', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiRkpBRVkzMHhteXlSRnZtQWRyeHY5Q1dQaDZHcVlPZ2MzTUZOOGYxeCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzg6Imh0dHA6Ly90cmFja2VyLnRvcnJlbnR5b3JnLnBsL2VuL2xvZ2luIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1729653927),
('32RgcNB3T4agy9ajFGDsUGFsQsAg6bafL8b0pykG', NULL, '172.18.0.1', 'Transmission/3.00', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiVUdEbTJaNkFyY0cwSnNURVowNjZ5V0NvS2ZGZExVOUdRS3NMUFhwQSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6OTc6Imh0dHA6Ly90cmFja2VyLnRvcnJlbnR5b3JnLnBsL3NjcmFwZT9pbmZvX2hhc2g9JTg1JUYzJTlBJTI5JUJDJUNFSyVCRCU5MCVBQXclQzAlMDklMDElREMlODhpJTFGU3ciO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1729649141),
('3HbnasMDFNYKPQA9YczuJFKn4hpE8xSlFqXSqHsy', NULL, '172.18.0.1', 'Transmission/3.00', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiRk42ZlJ5clg2amhIZGUzazVNWmNsamdrTWswaG1SZFpaN2xCaWNrViI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjM4OiJodHRwOi8vdHJhY2tlci50b3JyZW50eW9yZy5wbC9hbm5vdW5jZT9jb21wYWN0PTEmZG93bmxvYWRlZD02MjgwOTcwMjQmaW5mb19oYXNoPSU4NSVGMyU5QSUyOSVCQyVDRUslQkQlOTAlQUF3JUMwJTA5JTAxJURDJTg4aSUxRlN3JmtleT0yMjFhOGIxNiZsZWZ0PTEwNzY2OTI1ODI0Jm51bXdhbnQ9ODAmcGVlcl9pZD0tVFIzMDAwLWJ4eTNxZnVxMDcxdSZwb3J0PTUxNDEzJnN1cHBvcnRjcnlwdG89MSZ1cGxvYWRlZD0wIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1729648525),
('3j4eDJyz1rLYkXAIVVLaSVO3kfm6Q1AgRUNPpq8B', NULL, '172.18.0.1', 'Transmission/3.00', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiUXRkZFVmbFBLSmc0VjUwanNTSmZKdjU1MlhaUFZMb1E1WTFqd09qaSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6OTc6Imh0dHA6Ly90cmFja2VyLnRvcnJlbnR5b3JnLnBsL3NjcmFwZT9pbmZvX2hhc2g9JTg1JUYzJTlBJTI5JUJDJUNFSyVCRCU5MCVBQXclQzAlMDklMDElREMlODhpJTFGU3ciO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1729654550),
('4mctrT3rzDrCp8Fj9wPY3tbAs5ivfzBw1jHHmJPp', NULL, '172.18.0.1', 'Transmission/3.00', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoidG54Skp3Y3RQaGhqNGlHb3l6THgzRWZxNk95ZmRybGJ2OVpJanFVaiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzg6Imh0dHA6Ly90cmFja2VyLnRvcnJlbnR5b3JnLnBsL2VuL2xvZ2luIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1729654529),
('4woNiRQE6voro2QkFiddEUxvS0428Nnf8kEHEAhX', NULL, '172.18.0.1', 'Transmission/3.00', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoidWRXc1RoOUZDUm5XNHJLODFWR3JpM1dmYmc0aTVwYXRVbnRZcUZOOSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzg6Imh0dHA6Ly90cmFja2VyLnRvcnJlbnR5b3JnLnBsL2VuL2xvZ2luIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1729651527),
('5kSGtuftBFI3vBeAA8kRBqSucuA5chcHikI13Yf1', NULL, '172.18.0.1', 'Transmission/3.00', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiTlh4V2kxN1BlZ1hIY1B2UUllUExzT3hCbzRqa3JYRjdIUUFBa1dzNiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzg6Imh0dHA6Ly90cmFja2VyLnRvcnJlbnR5b3JnLnBsL2VuL2xvZ2luIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1729655732),
('63Ogtgn1vgiAnzIRicu5C4UhFvpbaJTxVpyVsUiN', NULL, '172.18.0.1', 'Transmission/3.00', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMmdSQTlLajlJUlV6eDhRa05HYmRNYktOZDdrQU9TUTVPRjBJNGlkWiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjM4OiJodHRwOi8vdHJhY2tlci50b3JyZW50eW9yZy5wbC9hbm5vdW5jZT9jb21wYWN0PTEmZG93bmxvYWRlZD0yNTA4MTkzNzkyJmluZm9faGFzaD0lODUlRjMlOUElMjklQkMlQ0VLJUJEJTkwJUFBdyVDMCUwOSUwMSVEQyU4OGklMUZTdyZrZXk9MjIxYThiMTYmbGVmdD04ODg2Njk3OTg0Jm51bXdhbnQ9ODAmcGVlcl9pZD0tVFIzMDAwLWJ4eTNxZnVxMDcxdSZwb3J0PTUxNDEzJnN1cHBvcnRjcnlwdG89MSZ1cGxvYWRlZD0wIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1729652127),
('ABZr7Hv7D3vDDupz0A1zAM3HFeKqtnXfnJrn0GGr', NULL, '172.18.0.1', 'Transmission/3.00', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiTlBuNGZ4elVnYkxqMncxUUpYRlpSbkpzZEsyTW5KZ0lNM0JhcUNQYSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjM4OiJodHRwOi8vdHJhY2tlci50b3JyZW50eW9yZy5wbC9hbm5vdW5jZT9jb21wYWN0PTEmZG93bmxvYWRlZD0xNjUwNDU4NjI0JmluZm9faGFzaD0lODUlRjMlOUElMjklQkMlQ0VLJUJEJTkwJUFBdyVDMCUwOSUwMSVEQyU4OGklMUZTdyZrZXk9MjIxYThiMTYmbGVmdD05NzQzNjk1ODcyJm51bXdhbnQ9ODAmcGVlcl9pZD0tVFIzMDAwLWJ4eTNxZnVxMDcxdSZwb3J0PTUxNDEzJnN1cHBvcnRjcnlwdG89MSZ1cGxvYWRlZD0wIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1729650327),
('agqTfBHqRxtW4HA2D5MWRXpb06QFVNkw7PkPz4IX', NULL, '172.18.0.1', 'Transmission/3.00', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiaWRXNGpMVmVYS3lrdTE2RnNDZExNeEFuN2JiQ0NEUFdpY1JBODFqayI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzg6Imh0dHA6Ly90cmFja2VyLnRvcnJlbnR5b3JnLnBsL2VuL2xvZ2luIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1729650327),
('BhTlvOakPn3aHYxSONwCGxcM0EcbV55nR7wfPs0U', NULL, '172.18.0.1', 'Transmission/3.00', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoib0I4aWZKVEpNYXZ0M0VuSGh0RHIzdE90MFFNMFNlRFo5Qm5NY29VSyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzg6Imh0dHA6Ly90cmFja2VyLnRvcnJlbnR5b3JnLnBsL2VuL2xvZ2luIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1729655131),
('cJHL74m9JBnAdtYZVCvUXtTqqEsXrwHUaMRnWO5d', NULL, '172.18.0.1', 'Transmission/3.00', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiYU5zY24yUm5SdWhNTlRyT1prZ3pzdnFDdmlsR2ZOV1lBZ3d2aUVNRyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzg6Imh0dHA6Ly90cmFja2VyLnRvcnJlbnR5b3JnLnBsL2VuL2xvZ2luIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1729650928),
('cm2Q34p1qWYxeixNA3DysOb5D5imtGtssV833Pnv', NULL, '172.18.0.1', 'Transmission/3.00', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoicGVOeE1rTjFYUDQzS0JmVU1jNldCSlFYd3BJNERON2ViSUczbHRnYiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6OTc6Imh0dHA6Ly90cmFja2VyLnRvcnJlbnR5b3JnLnBsL3NjcmFwZT9pbmZvX2hhc2g9JTg1JUYzJTlBJTI5JUJDJUNFSyVCRCU5MCVBQXclQzAlMDklMDElREMlODhpJTFGU3ciO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1729650942),
('cmcvcf6Va3sNhbanYUjADEeDCNVpcTMKzpZ5yMQ8', NULL, '172.18.0.1', 'Transmission/3.00', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiR2VIcEJGRXdTZHJtbHpvZVh5UGcxQkNmRjRScXFwdFJFcVk0WGVFOSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzg6Imh0dHA6Ly90cmFja2VyLnRvcnJlbnR5b3JnLnBsL2VuL2xvZ2luIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1729652127),
('ENfnS7e4RKNnIdOYydz07gWe0ZdkEve7bZ2T0LUq', NULL, '172.18.0.1', 'Transmission/3.00', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoic01jUFJacnI4RHJCU1BsNWpsajNWaTk3T1A5a1RkekJ6MHRtUnoxUSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzg6Imh0dHA6Ly90cmFja2VyLnRvcnJlbnR5b3JnLnBsL2VuL2xvZ2luIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1729656361),
('EU53ozdqfDifygdQ4Cj19G0cuSiDjSN5qrgXn5X3', NULL, '172.18.0.1', 'Transmission/3.00', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiQWdRT1VRR2VtRlV6NHFWbDAxMWhrNmJlRU1RWm4xS205bGZKaklLYSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjM4OiJodHRwOi8vdHJhY2tlci50b3JyZW50eW9yZy5wbC9hbm5vdW5jZT9jb21wYWN0PTEmZG93bmxvYWRlZD0yMjI2MTI2ODQ4JmluZm9faGFzaD0lODUlRjMlOUElMjklQkMlQ0VLJUJEJTkwJUFBdyVDMCUwOSUwMSVEQyU4OGklMUZTdyZrZXk9MjIxYThiMTYmbGVmdD05MTY4ODMwNDY0Jm51bXdhbnQ9ODAmcGVlcl9pZD0tVFIzMDAwLWJ4eTNxZnVxMDcxdSZwb3J0PTUxNDEzJnN1cHBvcnRjcnlwdG89MSZ1cGxvYWRlZD0wIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1729651527),
('eyNzWh7lJZTaAGYVE865NCshSAqcXeTMSTDq7xA1', NULL, '172.18.0.1', 'Transmission/3.00', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoieEhpQXdzMjd1ejBtWlFPajB0NVpIV3BvUElVMTk5SkdOYnRFRFVTViI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjM4OiJodHRwOi8vdHJhY2tlci50b3JyZW50eW9yZy5wbC9hbm5vdW5jZT9jb21wYWN0PTEmZG93bmxvYWRlZD0zNTU0NjcyNjQwJmluZm9faGFzaD0lODUlRjMlOUElMjklQkMlQ0VLJUJEJTkwJUFBdyVDMCUwOSUwMSVEQyU4OGklMUZTdyZrZXk9MjIxYThiMTYmbGVmdD03ODM5OTU2OTkyJm51bXdhbnQ9ODAmcGVlcl9pZD0tVFIzMDAwLWJ4eTNxZnVxMDcxdSZwb3J0PTUxNDEzJnN1cHBvcnRjcnlwdG89MSZ1cGxvYWRlZD0wIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1729655131),
('HvJK9lRftYGiDfNnkNFF1gVv6nDPggbrXxa2UfJA', NULL, '172.18.0.1', 'Transmission/3.00', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoicmFuYW1jRUpNRWdTTG1ZZjVNbnZEN3NwcU9ZMzRPNmJVbzBRMmFHViI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzg6Imh0dHA6Ly90cmFja2VyLnRvcnJlbnR5b3JnLnBsL2VuL2xvZ2luIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1729654551),
('IIIYRvReKSBo3GRhzYLklxDbwvf3cYNpeiSQ8xrU', NULL, '172.18.0.1', 'Transmission/3.00', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoicTV3bnJzOG4yTjB5M3dtOERFOTc3V29MZFI1OEh2VVF1Q2RidmRZNSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjM4OiJodHRwOi8vdHJhY2tlci50b3JyZW50eW9yZy5wbC9hbm5vdW5jZT9jb21wYWN0PTEmZG93bmxvYWRlZD0xOTgzOTA1NzkyJmluZm9faGFzaD0lODUlRjMlOUElMjklQkMlQ0VLJUJEJTkwJUFBdyVDMCUwOSUwMSVEQyU4OGklMUZTdyZrZXk9MjIxYThiMTYmbGVmdD05NDA4MjY2MjQwJm51bXdhbnQ9ODAmcGVlcl9pZD0tVFIzMDAwLWJ4eTNxZnVxMDcxdSZwb3J0PTUxNDEzJnN1cHBvcnRjcnlwdG89MSZ1cGxvYWRlZD0wIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1729650927),
('J4DDNlu5hpH3YVPDD4cg710gtjaCeS8k6kqgFOGb', NULL, '172.18.0.1', 'Transmission/3.00', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiaWxHS3VKVFVHSmFNT05rV0plcUVaOVJMU2J1ajhvaUVQWGxZMkxuSiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzg6Imh0dHA6Ly90cmFja2VyLnRvcnJlbnR5b3JnLnBsL2VuL2xvZ2luIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1729648525),
('jFj55FpEjMqrxMEwAJlgKIhhDzrqo9bjtnIFPQFh', NULL, '172.18.0.1', 'Transmission/3.00', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoieTNUU3gyRTBzSXFoSktLQjd4bkNhVlFORFpmTFhKVmRUTlJGY2NjQiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6OTc6Imh0dHA6Ly90cmFja2VyLnRvcnJlbnR5b3JnLnBsL3NjcmFwZT9pbmZvX2hhc2g9JTg1JUYzJTlBJTI5JUJDJUNFSyVCRCU5MCVBQXclQzAlMDklMDElREMlODhpJTFGU3ciO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1729652751),
('K3gFZOpTxSPoepBTEJiw8FIjanGPApTcoDWA9zCv', NULL, '172.18.0.1', 'Transmission/3.00', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoic2N2MFFqbVNRZmF6VWJ1cUVITXhFWk1wYUVKVzRMZUxWZ0N5QVlHNyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjQ2OiJodHRwOi8vdHJhY2tlci50b3JyZW50eW9yZy5wbC9hbm5vdW5jZT9jb21wYWN0PTEmZG93bmxvYWRlZD0zODk2NTA4NDE2JmluZm9faGFzaD0lODUlRjMlOUElMjklQkMlQ0VLJUJEJTkwJUFBdyVDMCUwOSUwMSVEQyU4OGklMUZTdyZrZXk9MjIxYThiMTYmbGVmdD03NDk3NTk2OTI4Jm51bXdhbnQ9ODAmcGVlcl9pZD0tVFIzMDAwLWJ4eTNxZnVxMDcxdSZwb3J0PTUxNDEzJnN1cHBvcnRjcnlwdG89MSZ1cGxvYWRlZD0xMTE5NTg0OTIiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1729656332),
('kBCVdxhRKwbhEvjENWkW5UTq8LnnviKH22EAmW8H', NULL, '172.18.0.1', 'Transmission/3.00', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiczh2M3N3YkowZVE1VzNEdmhZNFYwTWFMemc0elh4R01Ub1JiTXpQSSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjM4OiJodHRwOi8vdHJhY2tlci50b3JyZW50eW9yZy5wbC9hbm5vdW5jZT9jb21wYWN0PTEmZG93bmxvYWRlZD0yNzkwMjYwNzM2JmluZm9faGFzaD0lODUlRjMlOUElMjklQkMlQ0VLJUJEJTkwJUFBdyVDMCUwOSUwMSVEQyU4OGklMUZTdyZrZXk9MjIxYThiMTYmbGVmdD04NjA0NDUwODE2Jm51bXdhbnQ9ODAmcGVlcl9pZD0tVFIzMDAwLWJ4eTNxZnVxMDcxdSZwb3J0PTUxNDEzJnN1cHBvcnRjcnlwdG89MSZ1cGxvYWRlZD0wIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1729652728),
('LhmO4aqJJCRdnXqeCXHAOmcWqBkqEKh8uFxZiJuK', NULL, '172.18.0.1', 'Transmission/3.00', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiOWtEbEpjbDhudGNWRmQzaXdnS0RMbnM2dDY4emQwSmoweklCZ1NibiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjM4OiJodHRwOi8vdHJhY2tlci50b3JyZW50eW9yZy5wbC9hbm5vdW5jZT9jb21wYWN0PTEmZG93bmxvYWRlZD0zMjQ5NTM3MDI0JmluZm9faGFzaD0lODUlRjMlOUElMjklQkMlQ0VLJUJEJTkwJUFBdyVDMCUwOSUwMSVEQyU4OGklMUZTdyZrZXk9MjIxYThiMTYmbGVmdD04MTQ2NTAxNjMyJm51bXdhbnQ9ODAmcGVlcl9pZD0tVFIzMDAwLWJ4eTNxZnVxMDcxdSZwb3J0PTUxNDEzJnN1cHBvcnRjcnlwdG89MSZ1cGxvYWRlZD0wIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1729653927),
('lIfvqm96chu7kmJ8UulFGrRKaqXYA5VRjHlrCDyZ', NULL, '172.18.0.1', 'Transmission/3.00', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiSWFKc0N6WmFBbk04THBRMEZnZHNhZ0JHSUdHV3I4clZkU0p5SlhFMCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzg6Imh0dHA6Ly90cmFja2VyLnRvcnJlbnR5b3JnLnBsL2VuL2xvZ2luIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1729652728),
('Ng4LtmNBdJXbyOjbKIKqDKCTBTYI6pICuGbHPOOv', NULL, '172.18.0.1', 'Transmission/3.00', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiS05BVmc1aVE1ZmhZbzVmWXM1dldJVjBwOVRJMDZpQmp1ZnRWemZwcyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjQ1OiJodHRwOi8vdHJhY2tlci50b3JyZW50eW9yZy5wbC9hbm5vdW5jZT9jb21wYWN0PTEmZG93bmxvYWRlZD0zNjgyNTk4OTEyJmluZm9faGFzaD0lODUlRjMlOUElMjklQkMlQ0VLJUJEJTkwJUFBdyVDMCUwOSUwMSVEQyU4OGklMUZTdyZrZXk9MjIxYThiMTYmbGVmdD03NzEyNTcxMzkyJm51bXdhbnQ9ODAmcGVlcl9pZD0tVFIzMDAwLWJ4eTNxZnVxMDcxdSZwb3J0PTUxNDEzJnN1cHBvcnRjcnlwdG89MSZ1cGxvYWRlZD0xMzY0MjMwNCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1729655732),
('nQKO61HO296Im7fGYBtdpw2FdSrFo7J080Y8GL4a', 1, '172.18.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'YTo3OntzOjY6Il90b2tlbiI7czo0MDoiMWg0M0NkcVVzZnl4S1BMc0l3Q2FKMlJHMDJ0OWF1TTBKc3RnUkxWNSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly9sb2NhbGhvc3QiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO3M6OToiZG93bmxvYWRzIjthOjA6e31zOjY6ImFuc3dlciI7czo2OiJSRVZJRVciO3M6MTA6Imxhc3Rfc3RhcnQiO2k6MTcyOTY0ODg3Mzt9', 1729656649),
('oDZrxVh83rEueQRkzsq0eLtv6gvQ0DgTKwswm3AK', NULL, '172.18.0.1', 'Transmission/3.00', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZXhTV3NRdFdma3BXR2l0Q2xtZkk1MmJieTJ1ZkdwV3NrQjN3d0wzRSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzg6Imh0dHA6Ly90cmFja2VyLnRvcnJlbnR5b3JnLnBsL2VuL2xvZ2luIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1729652751),
('oNz4yYiUhBnErhkdGXtBUwNlfWATlsgSScCbDgDT', NULL, '172.18.0.1', 'Transmission/3.00', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZHJERjdheDBib3VHMkNmV2h4c1BCOWtwN0ZQSmJDTXJPWDliQjFyQyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjM4OiJodHRwOi8vdHJhY2tlci50b3JyZW50eW9yZy5wbC9hbm5vdW5jZT9jb21wYWN0PTEmZG93bmxvYWRlZD0zMzcwMTIzMjY0JmluZm9faGFzaD0lODUlRjMlOUElMjklQkMlQ0VLJUJEJTkwJUFBdyVDMCUwOSUwMSVEQyU4OGklMUZTdyZrZXk9MjIxYThiMTYmbGVmdD04MDI1NjA0MDk2Jm51bXdhbnQ9ODAmcGVlcl9pZD0tVFIzMDAwLWJ4eTNxZnVxMDcxdSZwb3J0PTUxNDEzJnN1cHBvcnRjcnlwdG89MSZ1cGxvYWRlZD0wIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1729654528),
('QhTNm8T2YZaqrmSEOxbqy3XrzHzi4awAMbqAXweg', NULL, '172.18.0.1', 'Transmission/3.00', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZE5BdFVIYWQ3ZkpZVEVRZG1WR1g1SXJZanVoODNWOWxkM1Q4TVUxUiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzg6Imh0dHA6Ly90cmFja2VyLnRvcnJlbnR5b3JnLnBsL2VuL2xvZ2luIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1729656332),
('qiOnBl0vw6mb4INEWM8xPLAEle6XpxqU5WN3gxRK', NULL, '172.18.0.1', 'Transmission/3.00', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiekswVms2cm93ZEJYS1d4Q0xScXlSS0VNa25kTmRLUTAxRVZPMnZnWCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzg6Imh0dHA6Ly90cmFja2VyLnRvcnJlbnR5b3JnLnBsL2VuL2xvZ2luIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1729650942),
('rtUt482f1PohCv9KRxA42nEdendXTuNGbnFymZv4', NULL, '172.18.0.1', 'Transmission/3.00', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiTWRXOWpsVnI5V3hIdGpzVTI4VXU1OWpDS2UyWFNqVFNVRFI1UWUzTCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjM4OiJodHRwOi8vdHJhY2tlci50b3JyZW50eW9yZy5wbC9hbm5vdW5jZT9jb21wYWN0PTEmZG93bmxvYWRlZD0yOTg4NDQxNjAmaW5mb19oYXNoPSU4NSVGMyU5QSUyOSVCQyVDRUslQkQlOTAlQUF3JUMwJTA5JTAxJURDJTg4aSUxRlN3JmtleT0yMjFhOGIxNiZsZWZ0PTExMDk1OTMyOTI4Jm51bXdhbnQ9ODAmcGVlcl9pZD0tVFIzMDAwLWJ4eTNxZnVxMDcxdSZwb3J0PTUxNDEzJnN1cHBvcnRjcnlwdG89MSZ1cGxvYWRlZD0wIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1729647924),
('SI3qL4SH9IgbWqaGcH1a9CrTdsutjX29LBxS1NkL', NULL, '172.18.0.1', 'Transmission/3.00', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiRzJDeVU4RTZNVXRhSnU4anM5UktHSTBNbXBhbkJ5MVlOUkI1Q0xNYSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjM5OiJodHRwOi8vdHJhY2tlci50b3JyZW50eW9yZy5wbC9hbm5vdW5jZT9jb21wYWN0PTEmZG93bmxvYWRlZD0xMjkyODk0MjA4JmluZm9faGFzaD0lODUlRjMlOUElMjklQkMlQ0VLJUJEJTkwJUFBdyVDMCUwOSUwMSVEQyU4OGklMUZTdyZrZXk9MjIxYThiMTYmbGVmdD0xMDEwMTIxMTEzNiZudW13YW50PTgwJnBlZXJfaWQ9LVRSMzAwMC1ieHkzcWZ1cTA3MXUmcG9ydD01MTQxMyZzdXBwb3J0Y3J5cHRvPTEmdXBsb2FkZWQ9MCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1729649725),
('tKYpg3ecJRdywZpfrDBgHr8jmFhhT4rtvz9wWoGh', NULL, '172.18.0.1', 'Transmission/3.00', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiYUNaNnRieEJKNXdyZHkzdElGWnlqd0xDMW0xbzNGYmxwUkUzTXZUNSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6OTc6Imh0dHA6Ly90cmFja2VyLnRvcnJlbnR5b3JnLnBsL3NjcmFwZT9pbmZvX2hhc2g9JTg1JUYzJTlBJTI5JUJDJUNFSyVCRCU5MCVBQXclQzAlMDklMDElREMlODhpJTFGU3ciO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1729656361),
('uquxwsO16vLQMuSG9ft9xjccIwzKOI0eb0jp26wW', NULL, '172.18.0.1', 'Transmission/3.00', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiRVJySUZJQ1lObFlBeVNUUzE0c3BCaTBSRVE2RTFtMm1CdTZNcGNVeCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzg6Imh0dHA6Ly90cmFja2VyLnRvcnJlbnR5b3JnLnBsL2VuL2xvZ2luIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1729649141),
('UWhGMdxXnqKQMDi51u5WbD2GRshzx2ciUyVfxblO', NULL, '172.18.0.1', 'Transmission/3.00', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiTjJURE5Jbld4cG5HQ0VWWFZzNzA4eUNVTkZhdjZLOHJub2Z3cjdBWSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjM4OiJodHRwOi8vdHJhY2tlci50b3JyZW50eW9yZy5wbC9hbm5vdW5jZT9jb21wYWN0PTEmZG93bmxvYWRlZD0zMDYxODQxOTIwJmluZm9faGFzaD0lODUlRjMlOUElMjklQkMlQ0VLJUJEJTkwJUFBdyVDMCUwOSUwMSVEQyU4OGklMUZTdyZrZXk9MjIxYThiMTYmbGVmdD04MzMzODAzNTIwJm51bXdhbnQ9ODAmcGVlcl9pZD0tVFIzMDAwLWJ4eTNxZnVxMDcxdSZwb3J0PTUxNDEzJnN1cHBvcnRjcnlwdG89MSZ1cGxvYWRlZD0wIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1729653328),
('V4sEqI8TcnYq9vdyobbLkWjccNHc8Q9CiJU5bvfc', NULL, '172.18.0.1', 'Transmission/3.00', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiSTZhZ3dPQjNYN2oyOFFHcWlwVVNpaHlSZ0JjYnhFM0lwWlNNcEg2eCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzg6Imh0dHA6Ly90cmFja2VyLnRvcnJlbnR5b3JnLnBsL2VuL2xvZ2luIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1729649725),
('vzpA4m6IobAzGAN0vaGhhEWFTzDe2a8PucDDI8u7', NULL, '172.18.0.1', 'Transmission/3.00', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZW1INDZHa0ZOemJUVnIzZFZwOTA1SEJOVWlrcjV2dk9nN0RpYVJpaSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzg6Imh0dHA6Ly90cmFja2VyLnRvcnJlbnR5b3JnLnBsL2VuL2xvZ2luIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1729653328),
('wIubUFv3RLhnmHLZDbpvMgum2BzpIqJwqSOZ247i', NULL, '172.18.0.1', 'Transmission/3.00', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiYmxOTmlBTEE5ZGZBTEpuejN4R09pWmxzRGZxOWJoV0NWdkNWU0FBUiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzg6Imh0dHA6Ly90cmFja2VyLnRvcnJlbnR5b3JnLnBsL2VuL2xvZ2luIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1729647924),
('yQPMI9Mb6k1rO8qBwQrGN0CL4Hv5YfEtFqu8Z9x0', NULL, '172.18.0.1', 'Transmission/3.00', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoid2E1Qm1qVGVkNTdXMGNzalFNQVVXYmVoREZsUmg4SmJ5VkZ5VFIxeiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzg6Imh0dHA6Ly90cmFja2VyLnRvcnJlbnR5b3JnLnBsL2VuL2xvZ2luIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1729649125);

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
(1, 1, 'Question 1', 'a:1:{s:11:\"my-card.jpg\";s:91:\"public/images/09847cc5a062c4439983b5494a02371a/bnhI4fCPl7ENi7il60WuADFEqmtxNCIu5Z7Nx4MN.jpg\";}', 'image', 1, 'Parmi ces images, laquelle ou lesquelles ne sont pas acceptées chez Groupe Lebel, Division Poutrelles ?\r\n', 1, NULL, NULL, 10, NULL, 0, 'a:0:{}', '\'[]\'', 0, NULL, '2024-07-22 03:34:24', '2024-10-17 10:12:12'),
(2, 2, 'Question 2', 'a:1:{s:14:\"logo_paelo.png\";s:91:\"public/images/09847cc5a062c4439983b5494a02371a/zwcRaOW5AgkRjH0W34PL8VLKApYQnkGWoMcjJi0a.png\";}', 'video', 1, NULL, 1, NULL, NULL, 45, NULL, 0, 'a:0:{}', '\'[]\'', 0, NULL, '2024-07-22 03:34:41', '2024-10-13 05:37:14'),
(3, 3, 'Question 3', 'a:1:{s:14:\"logo_paelo.png\";s:91:\"public/images/09847cc5a062c4439983b5494a02371a/zwcRaOW5AgkRjH0W34PL8VLKApYQnkGWoMcjJi0a.png\";}', 'image', 1, 'AB', 1, NULL, NULL, 11, NULL, 0, 'a:0:{}', '\'[]\'', 0, NULL, '2024-07-22 19:49:34', '2024-10-13 05:37:16'),
(7, 4, 'Test IMAGE', 'a:1:{s:14:\"logo_paelo.png\";s:91:\"public/images/09847cc5a062c4439983b5494a02371a/zwcRaOW5AgkRjH0W34PL8VLKApYQnkGWoMcjJi0a.png\";}', 'image', 1, 'Vous ete qui ?\r\nOK\r\n<br> OUI', 1, NULL, NULL, 15, 'test', 0, 'a:1:{s:19:\"breeze_register.png\";s:94:\"public/documents/09847cc5a062c4439983b5494a02371a/wrCYH20GM33lNbfQCicoKtQyKHcApKcXEAKZHMoy.png\";}', '\'[]\'', 0, NULL, '2024-07-31 18:54:41', '2024-10-13 05:37:18'),
(12, 5, 'Test URL', 'https://integrationrh.nsc-fd.com/index.php/en/tasks/create?tr=1431&mid=6312', 'url', 1, NULL, 1, NULL, NULL, 20, 'https://integrationrh.nsc-fd.com/index.php/en/tasks/create?tr=1431&mid=6312', 0, 'a:1:{s:16:\"breeze_login.png\";s:94:\"public/documents/09847cc5a062c4439983b5494a02371a/NWNVFnf5gwrvk3kUbzrEtqJCpRmcajB4X4eCAdgC.png\";}', '\'[]\'', 0, NULL, '2024-08-11 13:23:10', '2024-10-13 05:37:20'),
(21, 6, 'Test SCORM', 'a:1:{s:14:\"logo_paelo.png\";s:91:\"public/scorms/09847cc5a062c4439983b5494a02371a/kXHXtxmcywsbP1waAL1qV8YHO6D94mPFpOZOXWnI.png\";}', 'scorm', 1, NULL, 1, NULL, NULL, 2, NULL, 0, 'a:0:{}', '\'[]\'', 1, NULL, '2024-08-15 09:34:02', '2024-10-13 05:37:23'),
(23, 7, 'Test  IMG 2', 'a:1:{s:11:\"laravel.png\";s:91:\"public/images/09847cc5a062c4439983b5494a02371a/iyQRL0pn7ly4NHLcpe5iDchUCmO4b9oyQEjDpObm.png\";}', 'image', 1, 'yes', 1, NULL, NULL, 85, NULL, 0, 'a:0:{}', '\'[]\'', 0, NULL, '2024-08-16 16:58:15', '2024-10-13 05:37:25'),
(24, 1, 'Test 02', 'a:1:{s:16:\"breeze_login.png\";s:91:\"public/images/09847cc5a062c4439983b5494a02371a/XFdD7PF8q5mTkFyxIU8klCcvyr8axekpU9YOnuj4.png\";}', 'image', 17, 'yes', 1, NULL, NULL, 15, NULL, 0, 'a:0:{}', '\'[]\'', 0, NULL, '2024-09-29 17:28:11', '2024-10-13 05:37:27'),
(25, 1, 'Test Task 01', 'a:1:{s:11:\"laravel.png\";s:91:\"public/images/09847cc5a062c4439983b5494a02371a/wNPC0BNf8RhddZEPhWVuFwi3YmynIwXjr2uoirKH.png\";}', 'image', 18, 'Combien de cube ?', 1, NULL, NULL, 0, NULL, 0, 'a:0:{}', '\'[]\'', 0, NULL, '2024-10-12 14:13:43', '2024-10-13 05:37:32'),
(26, 1, 'Test Task me', 'a:1:{s:11:\"my-card.jpg\";s:91:\"public/images/09847cc5a062c4439983b5494a02371a/bnhI4fCPl7ENi7il60WuADFEqmtxNCIu5Z7Nx4MN.jpg\";}', 'image', 6, NULL, 4, NULL, NULL, 0, NULL, 0, 'a:0:{}', '\'[]\'', 0, NULL, '2024-10-14 18:02:51', '2024-10-14 18:03:07'),
(27, 1, 'TT Mod 1 Task 1', 'a:1:{s:11:\"my-card.jpg\";s:91:\"public/images/09847cc5a062c4439983b5494a02371a/Lf05llVkVt3XVn2isOAuU26hdRzdvucZJS8r3WaH.jpg\";}', 'image', 19, 'Combien de couleur trouvez-vous ?', 1, NULL, NULL, 10, NULL, 0, 'a:0:{}', '\'[]\'', 0, NULL, '2024-10-17 19:08:01', '2024-10-20 11:56:14'),
(28, 2, 'TT Mod 1 Task 2', 'a:1:{s:9:\"image.png\";s:91:\"public/images/09847cc5a062c4439983b5494a02371a/2A2uxSbOePODcCMayI3VrAN9z4pONQVMc5g30TnV.png\";}', 'image', 19, 'Combien de couleur ?', 2, NULL, NULL, 20, NULL, 0, 'a:0:{}', '\'[]\'', 0, NULL, '2024-10-17 19:10:11', '2024-10-20 11:56:17'),
(29, 1, 'TT Mod 2 Task 1', 'a:1:{s:38:\"How to install Oracle 12c on Linux.mp4\";s:91:\"public/videos/09847cc5a062c4439983b5494a02371a/x27IB3Ygwco24r0DsT7JBU7so4db681d46nHaRIl.mp4\";}', 'video', 20, 'yes', 1, NULL, NULL, 132, NULL, 0, 'a:0:{}', '\'[]\'', 0, NULL, '2024-10-17 19:17:04', '2024-10-20 11:56:34'),
(30, 2, 'TT Mod 2 Task 2', 'https://www.youtube.com/embed/7alxMLVL3yE', 'url', 20, NULL, 1, NULL, NULL, 50, NULL, 0, 'a:0:{}', '\'[]\'', 0, NULL, '2024-10-17 19:24:37', '2024-10-20 11:56:24');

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
-- Structure de la table `track_record`
--

DROP TABLE IF EXISTS `track_record`;
CREATE TABLE `track_record` (
  `id` int(11) NOT NULL,
  `user_training_id` int(11) NOT NULL,
  `module_id` int(11) NOT NULL,
  `module_order` int(11) NOT NULL,
  `module_name` varchar(180) NOT NULL,
  `task_id` int(11) NOT NULL,
  `task_order` int(11) NOT NULL,
  `task_title` varchar(180) NOT NULL,
  `task_data_path` varchar(512) NOT NULL,
  `data_type` varchar(5) NOT NULL,
  `trainee` tinyint(1) NOT NULL,
  `instructor` tinyint(1) NOT NULL,
  `instructor_id` int(11) DEFAULT NULL,
  `supervisor` tinyint(1) NOT NULL,
  `supervisor_id` int(11) DEFAULT NULL,
  `question` text DEFAULT NULL,
  `answer_type` tinyint(4) NOT NULL DEFAULT 1,
  `answer_points` int(11) DEFAULT NULL,
  `last_start` int(11) NOT NULL DEFAULT 0,
  `last_stop` int(11) NOT NULL DEFAULT 0,
  `duration` int(11) NOT NULL DEFAULT 0,
  `trainee_date` date DEFAULT NULL,
  `instructor_date` date DEFAULT NULL,
  `supervisor_date` date DEFAULT NULL,
  `playback_position` int(11) NOT NULL DEFAULT 0,
  `task_duration` int(11) NOT NULL DEFAULT 0,
  `comments` varchar(1024) DEFAULT NULL,
  `comments2` varchar(1024) DEFAULT NULL,
  `comments3` varchar(1024) DEFAULT NULL,
  `scorm_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`scorm_data`)),
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `track_record`
--

INSERT INTO `track_record` (`id`, `user_training_id`, `module_id`, `module_order`, `module_name`, `task_id`, `task_order`, `task_title`, `task_data_path`, `data_type`, `trainee`, `instructor`, `instructor_id`, `supervisor`, `supervisor_id`, `question`, `answer_type`, `answer_points`, `last_start`, `last_stop`, `duration`, `trainee_date`, `instructor_date`, `supervisor_date`, `playback_position`, `task_duration`, `comments`, `comments2`, `comments3`, `scorm_data`, `created_at`, `updated_at`) VALUES
(41, 59, 1, 1, 'Test Module', 1, 1, 'Question 1', 'a:1:{s:14:\"logo_paelo.png\";s:91:\"public/images/09847cc5a062c4439983b5494a02371a/zwcRaOW5AgkRjH0W34PL8VLKApYQnkGWoMcjJi0a.png\";}', 'image', 0, 0, NULL, 0, NULL, 'ABC', 1, -1, 0, 0, 10, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, '2024-10-11 16:32:12', '2024-10-20 15:10:57'),
(42, 59, 1, 1, 'Test Module', 2, 2, 'Question 2', 'a:1:{s:14:\"logo_paelo.png\";s:91:\"public/images/09847cc5a062c4439983b5494a02371a/zwcRaOW5AgkRjH0W34PL8VLKApYQnkGWoMcjJi0a.png\";}', 'video', 0, 0, NULL, 0, NULL, NULL, 1, -1, 0, 0, 0, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, '2024-10-11 16:32:12', '2024-10-20 15:10:33'),
(43, 59, 1, 1, 'Test Module', 3, 3, 'Question 3', 'a:1:{s:14:\"logo_paelo.png\";s:91:\"public/images/09847cc5a062c4439983b5494a02371a/zwcRaOW5AgkRjH0W34PL8VLKApYQnkGWoMcjJi0a.png\";}', 'image', 0, 0, NULL, 0, NULL, 'AB', 1, -1, 0, 0, 5, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, '2024-10-11 16:32:12', '2024-10-20 15:10:57'),
(44, 59, 1, 1, 'Test Module', 7, 4, 'Test IMAGE', 'a:1:{s:14:\"logo_paelo.png\";s:91:\"public/images/09847cc5a062c4439983b5494a02371a/zwcRaOW5AgkRjH0W34PL8VLKApYQnkGWoMcjJi0a.png\";}', 'image', 0, 0, NULL, 0, NULL, 'Vous ete qui ?\r\nOK\r\n<br> OUI', 1, -1, 0, 0, 3, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, '2024-10-11 16:32:12', '2024-10-20 15:10:57'),
(45, 59, 1, 1, 'Test Module', 12, 5, 'Test URL', 'https://integrationrh.nsc-fd.com/index.php/en/tasks/create?tr=1431&mid=6312', 'url', 0, 0, NULL, 0, NULL, NULL, 1, -1, 0, 0, 0, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, '2024-10-11 16:32:12', '2024-10-20 15:10:57'),
(46, 59, 1, 1, 'Test Module', 21, 6, 'Test SCORM', 'a:1:{s:14:\"logo_paelo.png\";s:91:\"public/scorms/09847cc5a062c4439983b5494a02371a/kXHXtxmcywsbP1waAL1qV8YHO6D94mPFpOZOXWnI.png\";}', 'scorm', 0, 0, NULL, 0, NULL, NULL, 1, -1, 0, 0, 8, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, '2024-10-11 16:32:12', '2024-10-20 15:10:57'),
(47, 59, 1, 1, 'Test Module', 23, 7, 'Test  IMG 2', 'a:1:{s:11:\"laravel.png\";s:91:\"public/images/09847cc5a062c4439983b5494a02371a/iyQRL0pn7ly4NHLcpe5iDchUCmO4b9oyQEjDpObm.png\";}', 'image', 0, 0, NULL, 0, NULL, 'yes', 1, -1, 0, 0, 0, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, '2024-10-11 16:32:12', '2024-10-20 15:10:57'),
(48, 59, 17, 2, 'Test PRocedure 2', 24, 1, 'Test 02', 'a:1:{s:16:\"breeze_login.png\";s:91:\"public/images/09847cc5a062c4439983b5494a02371a/XFdD7PF8q5mTkFyxIU8klCcvyr8axekpU9YOnuj4.png\";}', 'image', 0, 0, NULL, 0, NULL, 'yes', 1, -1, 0, 0, 1, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, '2024-10-11 16:32:12', '2024-10-20 15:10:57'),
(49, 61, 1, 1, 'Test Module', 1, 1, 'Question 1', 'a:1:{s:14:\"logo_paelo.png\";s:91:\"public/images/09847cc5a062c4439983b5494a02371a/zwcRaOW5AgkRjH0W34PL8VLKApYQnkGWoMcjJi0a.png\";}', 'image', 0, 0, NULL, 0, NULL, 'ABC', 1, -1, 1728848269, 1728848274, 5, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, '2024-10-12 04:28:18', '2024-10-20 15:10:57'),
(50, 61, 1, 1, 'Test Module', 2, 2, 'Question 2', 'a:1:{s:14:\"logo_paelo.png\";s:91:\"public/images/09847cc5a062c4439983b5494a02371a/zwcRaOW5AgkRjH0W34PL8VLKApYQnkGWoMcjJi0a.png\";}', 'video', 0, 0, NULL, 0, NULL, NULL, 1, -1, 1728848274, 1728848277, 3, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, '2024-10-12 04:28:18', '2024-10-20 15:10:57'),
(51, 61, 1, 1, 'Test Module', 3, 3, 'Question 3', 'a:1:{s:14:\"logo_paelo.png\";s:91:\"public/images/09847cc5a062c4439983b5494a02371a/zwcRaOW5AgkRjH0W34PL8VLKApYQnkGWoMcjJi0a.png\";}', 'image', 0, 0, NULL, 0, NULL, 'AB', 1, -1, 1728848277, 1728848280, 3, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, '2024-10-12 04:28:18', '2024-10-20 15:10:57'),
(52, 61, 1, 1, 'Test Module', 7, 4, 'Test IMAGE', 'a:1:{s:14:\"logo_paelo.png\";s:91:\"public/images/09847cc5a062c4439983b5494a02371a/zwcRaOW5AgkRjH0W34PL8VLKApYQnkGWoMcjJi0a.png\";}', 'image', 0, 0, NULL, 0, NULL, 'Vous ete qui ?\r\nOK\r\n<br> OUI', 1, -1, 1728848280, 1728848284, 4, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, '2024-10-12 04:28:18', '2024-10-20 15:10:57'),
(53, 61, 1, 1, 'Test Module', 12, 5, 'Test URL', 'https://integrationrh.nsc-fd.com/index.php/en/tasks/create?tr=1431&mid=6312', 'url', 0, 0, NULL, 0, NULL, NULL, 1, -1, 1728848284, 1728848287, 3, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, '2024-10-12 04:28:18', '2024-10-20 15:10:57'),
(54, 61, 1, 1, 'Test Module', 21, 6, 'Test SCORM', 'a:1:{s:14:\"logo_paelo.png\";s:91:\"public/scorms/09847cc5a062c4439983b5494a02371a/kXHXtxmcywsbP1waAL1qV8YHO6D94mPFpOZOXWnI.png\";}', 'scorm', 0, 0, NULL, 0, NULL, NULL, 1, -1, 1728848287, 1728848290, 3, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, '2024-10-12 04:28:18', '2024-10-20 15:10:57'),
(55, 61, 1, 1, 'Test Module', 23, 7, 'Test  IMG 2', 'a:1:{s:11:\"laravel.png\";s:91:\"public/images/09847cc5a062c4439983b5494a02371a/iyQRL0pn7ly4NHLcpe5iDchUCmO4b9oyQEjDpObm.png\";}', 'image', 0, 0, NULL, 0, NULL, 'yes', 1, -1, 1728848290, 1728848293, 3, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, '2024-10-12 04:28:18', '2024-10-20 15:10:57'),
(56, 61, 17, 2, 'Test PRocedure 2', 24, 1, 'Test 02', 'a:1:{s:16:\"breeze_login.png\";s:91:\"public/images/09847cc5a062c4439983b5494a02371a/XFdD7PF8q5mTkFyxIU8klCcvyr8axekpU9YOnuj4.png\";}', 'image', 0, 0, NULL, 0, NULL, 'yes', 1, -1, 1728848293, 1728848297, 4, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, '2024-10-12 04:28:18', '2024-10-20 15:10:57'),
(57, 61, 18, 3, 'Test Module EXam', 25, 1, 'Test Task 01', 'a:1:{s:11:\"laravel.png\";s:91:\"public/images/09847cc5a062c4439983b5494a02371a/wNPC0BNf8RhddZEPhWVuFwi3YmynIwXjr2uoirKH.png\";}', 'image', 0, 0, NULL, 0, NULL, 'Combien de cube ?', 1, -1, 1728848297, 1728848384, 87, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, '2024-10-12 16:24:17', '2024-10-20 15:10:57'),
(58, 32, 1, 1, 'Test Module', 1, 1, 'Question 1', 'a:1:{s:14:\"logo_paelo.png\";s:91:\"public/images/09847cc5a062c4439983b5494a02371a/zwcRaOW5AgkRjH0W34PL8VLKApYQnkGWoMcjJi0a.png\";}', 'image', 0, 0, NULL, 0, NULL, 'ABC', 1, 1, 1729191867, 1729191873, 6, NULL, NULL, NULL, 0, 10, NULL, NULL, NULL, NULL, '2024-10-14 16:14:12', '2024-10-17 19:04:33'),
(59, 32, 1, 1, 'Test Module', 2, 2, 'Question 2', 'a:1:{s:14:\"logo_paelo.png\";s:91:\"public/images/09847cc5a062c4439983b5494a02371a/zwcRaOW5AgkRjH0W34PL8VLKApYQnkGWoMcjJi0a.png\";}', 'video', 0, 0, NULL, 0, NULL, NULL, 1, -9, 1729191924, 1729191929, 5, NULL, NULL, NULL, 0, 45, NULL, NULL, NULL, NULL, '2024-10-14 16:14:12', '2024-10-17 19:05:29'),
(60, 32, 1, 1, 'Test Module', 3, 3, 'Question 3', 'a:1:{s:14:\"logo_paelo.png\";s:91:\"public/images/09847cc5a062c4439983b5494a02371a/zwcRaOW5AgkRjH0W34PL8VLKApYQnkGWoMcjJi0a.png\";}', 'image', 0, 0, NULL, 0, NULL, 'AB', 1, -1, 1728928520, 1728928525, 5, NULL, NULL, NULL, 0, 11, NULL, NULL, NULL, NULL, '2024-10-14 16:14:12', '2024-10-20 15:10:57'),
(61, 32, 1, 1, 'Test Module', 7, 4, 'Test IMAGE', 'a:1:{s:14:\"logo_paelo.png\";s:91:\"public/images/09847cc5a062c4439983b5494a02371a/zwcRaOW5AgkRjH0W34PL8VLKApYQnkGWoMcjJi0a.png\";}', 'image', 0, 0, NULL, 0, NULL, 'Vous ete qui ?\r\nOK\r\n<br> OUI', 1, -1, 1728928525, 1728928530, 5, NULL, NULL, NULL, 0, 15, NULL, NULL, NULL, NULL, '2024-10-14 16:14:12', '2024-10-20 15:10:57'),
(62, 32, 1, 1, 'Test Module', 12, 5, 'Test URL', 'https://integrationrh.nsc-fd.com/index.php/en/tasks/create?tr=1431&mid=6312', 'url', 0, 0, NULL, 0, NULL, NULL, 1, -1, 1728928531, 1728928536, 5, NULL, NULL, NULL, 0, 20, NULL, NULL, NULL, NULL, '2024-10-14 16:14:12', '2024-10-20 15:10:57'),
(63, 32, 1, 1, 'Test Module', 21, 6, 'Test SCORM', 'a:1:{s:14:\"logo_paelo.png\";s:91:\"public/scorms/09847cc5a062c4439983b5494a02371a/kXHXtxmcywsbP1waAL1qV8YHO6D94mPFpOZOXWnI.png\";}', 'scorm', 0, 0, NULL, 0, NULL, NULL, 1, -1, 1728928536, 1728928541, 5, NULL, NULL, NULL, 0, 2, NULL, NULL, NULL, NULL, '2024-10-14 16:14:12', '2024-10-20 15:10:57'),
(64, 32, 1, 1, 'Test Module', 23, 7, 'Test  IMG 2', 'a:1:{s:11:\"laravel.png\";s:91:\"public/images/09847cc5a062c4439983b5494a02371a/iyQRL0pn7ly4NHLcpe5iDchUCmO4b9oyQEjDpObm.png\";}', 'image', 0, 0, NULL, 0, NULL, 'yes', 1, -1, 1728928541, 1728928546, 5, NULL, NULL, NULL, 0, 85, NULL, NULL, NULL, NULL, '2024-10-14 16:14:12', '2024-10-20 15:10:57'),
(65, 32, 6, 3, 'Dev', 26, 1, 'Test Task me', 'a:1:{s:11:\"my-card.jpg\";s:91:\"public/images/09847cc5a062c4439983b5494a02371a/bnhI4fCPl7ENi7il60WuADFEqmtxNCIu5Z7Nx4MN.jpg\";}', 'image', 0, 0, NULL, 0, NULL, NULL, 4, -1, 0, 0, 0, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, '2024-10-14 18:14:03', '2024-10-20 15:10:57'),
(66, 63, 19, 1, 'TT Mod 1', 27, 1, 'TT Mod 1 Task 1', 'a:1:{s:11:\"my-card.jpg\";s:91:\"public/images/09847cc5a062c4439983b5494a02371a/Lf05llVkVt3XVn2isOAuU26hdRzdvucZJS8r3WaH.jpg\";}', 'image', 0, 0, NULL, 0, NULL, 'Combien de couleur trouvez-vous ?', 1, -1, 1729320026, 1729320032, 6, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, '2024-10-17 19:34:39', '2024-10-23 02:01:52'),
(67, 63, 19, 1, 'TT Mod 1', 28, 2, 'TT Mod 1 Task 2', 'a:1:{s:9:\"image.png\";s:91:\"public/images/09847cc5a062c4439983b5494a02371a/2A2uxSbOePODcCMayI3VrAN9z4pONQVMc5g30TnV.png\";}', 'image', 0, 0, NULL, 0, NULL, 'Combien de couleur ?', 2, 46, 1729648866, 1729648873, 7, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, '2024-10-17 19:34:39', '2024-10-23 02:01:13'),
(68, 63, 20, 2, 'TT Mod 2', 29, 1, 'TT Mod 2 Task 1', 'a:1:{s:38:\"How to install Oracle 12c on Linux.mp4\";s:91:\"public/videos/09847cc5a062c4439983b5494a02371a/x27IB3Ygwco24r0DsT7JBU7so4db681d46nHaRIl.mp4\";}', 'video', 0, 0, NULL, 0, NULL, 'yes', 0, 29, 1729424786, 1729425207, 421, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, '2024-10-17 19:34:39', '2024-10-20 11:53:27'),
(69, 63, 20, 2, 'TT Mod 2', 30, 2, 'TT Mod 2 Task 2', 'https://www.youtube.com/watch?v=7alxMLVL3yE', 'url', 0, 0, NULL, 0, NULL, NULL, 1, 30, 1729648731, 1729648737, 6, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, '2024-10-17 19:34:39', '2024-10-23 01:58:57');

-- --------------------------------------------------------

--
-- Structure de la table `track_record_answer`
--

DROP TABLE IF EXISTS `track_record_answer`;
CREATE TABLE `track_record_answer` (
  `id` int(11) NOT NULL,
  `track_record_id` int(11) NOT NULL,
  `answer` text NOT NULL,
  `correct` tinyint(1) NOT NULL,
  `feedback` text DEFAULT NULL,
  `filename` varchar(255) DEFAULT NULL,
  `filepath` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `track_record_answer`
--

INSERT INTO `track_record_answer` (`id`, `track_record_id`, `answer`, `correct`, `feedback`, `filename`, `filepath`, `created_at`, `updated_at`) VALUES
(36, 41, 'A', 1, NULL, NULL, NULL, '2024-10-11 16:32:12', '2024-10-11 16:32:12'),
(37, 41, 'B', 0, NULL, NULL, NULL, '2024-10-11 16:32:12', '2024-10-11 16:32:12'),
(38, 41, 'C', 0, NULL, NULL, NULL, '2024-10-11 16:32:12', '2024-10-11 16:32:12'),
(39, 42, 'Test1', 0, NULL, NULL, NULL, '2024-10-11 16:32:12', '2024-10-11 16:32:12'),
(40, 42, 'Test 2', 0, NULL, NULL, NULL, '2024-10-11 16:32:12', '2024-10-11 16:32:12'),
(41, 44, 'Test', 1, NULL, NULL, NULL, '2024-10-11 16:32:12', '2024-10-11 16:32:12'),
(42, 44, 'Test d', 0, NULL, 'Capture d’écran du 2021-11-03 17-16-51.png', 'public/documents/09847cc5a062c4439983b5494a02371a/TsgscLHlrHhENFDrXIGKfxPZn6OzmjoKBI4KYOY4.png', '2024-10-11 16:32:12', '2024-10-11 16:32:12'),
(43, 49, 'A', 1, NULL, NULL, NULL, '2024-10-12 04:28:18', '2024-10-12 04:28:18'),
(44, 49, 'B', 0, NULL, NULL, NULL, '2024-10-12 04:28:18', '2024-10-12 04:28:18'),
(45, 49, 'C', 0, NULL, NULL, NULL, '2024-10-12 04:28:18', '2024-10-12 04:28:18'),
(46, 50, 'Test1', 0, NULL, NULL, NULL, '2024-10-12 04:28:18', '2024-10-12 04:28:18'),
(47, 50, 'Test 2', 0, NULL, NULL, NULL, '2024-10-12 04:28:18', '2024-10-12 04:28:18'),
(48, 52, 'Test', 1, NULL, NULL, NULL, '2024-10-12 04:28:18', '2024-10-12 04:28:18'),
(49, 52, 'Test d', 0, NULL, 'Capture d’écran du 2021-11-03 17-16-51.png', 'public/documents/09847cc5a062c4439983b5494a02371a/TsgscLHlrHhENFDrXIGKfxPZn6OzmjoKBI4KYOY4.png', '2024-10-12 04:28:18', '2024-10-12 04:28:18'),
(50, 57, '3', 1, NULL, NULL, NULL, '2024-10-12 16:24:17', '2024-10-12 16:24:17'),
(51, 57, '2', 0, NULL, NULL, NULL, '2024-10-12 16:24:17', '2024-10-12 16:24:17'),
(52, 57, '1', 0, NULL, NULL, NULL, '2024-10-12 16:24:17', '2024-10-12 16:24:17'),
(53, 58, 'A', 1, NULL, NULL, NULL, '2024-10-14 16:14:12', '2024-10-14 16:14:12'),
(54, 58, 'B', 0, NULL, NULL, NULL, '2024-10-14 16:14:12', '2024-10-14 16:14:12'),
(55, 58, 'C', 0, NULL, NULL, NULL, '2024-10-14 16:14:12', '2024-10-14 16:14:12'),
(56, 59, 'Test1', 0, NULL, NULL, NULL, '2024-10-14 16:14:12', '2024-10-14 16:14:12'),
(57, 59, 'Test 2', 0, NULL, NULL, NULL, '2024-10-14 16:14:12', '2024-10-14 16:14:12'),
(58, 61, 'Test', 1, NULL, NULL, NULL, '2024-10-14 16:14:12', '2024-10-14 16:14:12'),
(59, 61, 'Test d', 0, NULL, 'Capture d’écran du 2021-11-03 17-16-51.png', 'public/documents/09847cc5a062c4439983b5494a02371a/TsgscLHlrHhENFDrXIGKfxPZn6OzmjoKBI4KYOY4.png', '2024-10-14 16:14:12', '2024-10-14 16:14:12'),
(60, 65, 'Teste', 1, NULL, NULL, NULL, '2024-10-14 18:14:03', '2024-10-14 18:14:03'),
(61, 65, 'Test d01', 1, NULL, NULL, NULL, '2024-10-14 18:14:03', '2024-10-14 18:14:03'),
(62, 66, '2', 0, NULL, NULL, NULL, '2024-10-17 19:34:39', '2024-10-17 19:34:39'),
(63, 66, '4', 0, NULL, NULL, NULL, '2024-10-17 19:34:39', '2024-10-17 19:34:39'),
(64, 66, '6', 1, NULL, NULL, NULL, '2024-10-17 19:34:39', '2024-10-17 19:34:39'),
(65, 67, 'Rouge', 1, NULL, NULL, NULL, '2024-10-17 19:34:39', '2024-10-17 19:34:39'),
(66, 67, 'Violet', 0, NULL, NULL, NULL, '2024-10-17 19:34:39', '2024-10-17 19:34:39'),
(67, 67, 'Vert', 1, NULL, NULL, NULL, '2024-10-17 19:34:39', '2024-10-17 19:34:39');

-- --------------------------------------------------------

--
-- Structure de la table `trainers`
--

DROP TABLE IF EXISTS `trainers`;
CREATE TABLE `trainers` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `name` varchar(64) NOT NULL DEFAULT '',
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

INSERT INTO `trainers` (`id`, `user_id`, `name`, `lname`, `fname`, `username`, `company_id`, `training_institution`, `created_at`, `updated_at`) VALUES
(1, 1, '', 'TestLNAME', 'TestFNAME', 'test.test1', 1, 'test', '2024-07-25 03:41:42', '2024-07-25 03:41:42'),
(2, 2, '', 'TestLNAME 2', 'TestFNAME 2', 'test.test2', 1, 'test', '2024-07-25 03:42:03', '2024-07-25 03:42:03'),
(3, 3, '', 'LNAME 3', 'Fname 3', 'test.test3', 1, 'test hjh', '2024-07-25 03:42:19', '2024-07-25 18:17:09'),
(4, 4, 'LMS', 'Demo', 'DEMO', NULL, 1, 'Test', '2024-07-26 16:19:23', '2024-10-10 18:14:02');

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
(1, 'Test 1', 1, 'pref', '1', 1, 1, 1, 1, 'a:1:{s:11:\"laravel.png\";s:91:\"public/images/09847cc5a062c4439983b5494a02371a/JMamHJ2zGA15IESRmZm6BR0oMHBsr2ktE8C3KFvm.png\";}', 'Test', 'a:2:{s:16:\"breeze_login.png\";s:94:\"public/documents/09847cc5a062c4439983b5494a02371a/NWNVFnf5gwrvk3kUbzrEtqJCpRmcajB4X4eCAdgC.png\";s:19:\"breeze_register.png\";s:94:\"public/documents/09847cc5a062c4439983b5494a02371a/wrCYH20GM33lNbfQCicoKtQyKHcApKcXEAKZHMoy.png\";}', 1, 1, 1, 3600, 1800, 10.00, 1, 1, 1, 1, 1, 1, 1, 80, 1, 1, 0, NULL, 1, 1, 1, 1, NULL, NULL, 0, 'a:0:{}', 1, 8, 1, 1, 26, 1, 1, 1, 1, 1, 1, 0, '2024-07-13 07:30:11', '2024-10-06 18:39:48'),
(2, 'Test 2', 2, 'pref2', '1', NULL, 2, 1, 1, NULL, 'Test', 'a:0:{}', 1, 0, 0, 3600, 1800, 0.00, 0, NULL, 1, 0, 0, 1, 1, 80, 0, 0, 0, NULL, 0, 1, 0, 0, NULL, NULL, 0, 'a:0:{}', 2, 6, 0, 0, 26, 0, 0, 0, 1, 2, 1, 0, '2024-07-13 07:30:44', '2024-08-18 05:16:11'),
(3, 'Test 3', 3, 'pref3', '1', NULL, 3, 5, 8, NULL, 'Test', 'a:0:{}', 1, 0, 0, 3600, 1800, 0.00, 0, NULL, 1, 0, 0, 1, 1, 80, 0, 1, 0, NULL, 0, 0, 0, 0, NULL, NULL, 0, 'a:0:{}', 6, 2, 0, 0, 1, 0, 0, 0, 1, 2, 1, 0, '2024-07-13 07:30:58', '2024-07-27 17:29:51'),
(4, 'Test 4', 4, 'pref4', '1', NULL, 1, 1, 1, NULL, 'Test', 'a:0:{}', 1, 0, 0, 3600, 1800, 0.00, 0, NULL, 2, 0, 0, 1, 1, 80, 0, 0, 0, NULL, 0, 0, 0, 0, NULL, NULL, 0, 'a:0:{}', 1, 1, 0, 0, 2, 0, 0, 0, 1, 1, 1, 0, '2024-07-13 07:30:58', '2024-07-27 17:29:54'),
(5, 'Test 5', 5, 'pref5', '1', NULL, 1, 4, 1, NULL, 'Test', 'a:0:{}', 1, 0, 0, 3600, 1800, 0.00, 0, NULL, 2, 0, 0, 1, 1, 80, 0, 0, 0, NULL, 0, 0, 0, 0, NULL, NULL, 0, 'a:0:{}', 5, 3, 0, 0, 1, 0, 0, 0, 1, 3, 1, 0, '2024-07-13 07:30:58', '2024-09-02 03:10:27'),
(6, 'Test 6', 6, 'pref6', '1', NULL, 6, 1, 3, NULL, 'Test', 'a:0:{}', 1, 0, 0, 3600, 1800, 0.00, 0, NULL, 1, 0, 0, 1, 1, 80, 0, 0, 0, NULL, 0, 0, 0, 0, NULL, NULL, 0, 'a:0:{}', 1, 1, 0, 0, 3, 0, 0, 0, 1, 1, 1, 0, '2024-07-13 07:30:58', '2024-07-27 17:30:00'),
(7, 'Test assign training', 1, 'TAT', '1', NULL, 1, 1, 1, NULL, 'Ceci est une formation de test\r\nMerci', 'a:2:{s:16:\"breeze_login.png\";s:94:\"public/documents/09847cc5a062c4439983b5494a02371a/6pZnCufyw0gsi2FqjhH3zCGnoIWkoJnJpsxJ564Q.png\";s:19:\"breeze_register.png\";s:94:\"public/documents/09847cc5a062c4439983b5494a02371a/Sx4ox3X8akuIdH7Z3YVPbhwfXHlwJqMn3O1VkMyp.png\";}', 1, 0, 0, 3600, 1800, 0.00, 0, NULL, 1, 0, 0, 1, 1, 80, 0, 0, 0, NULL, 0, 0, 0, 0, NULL, NULL, 0, 'a:0:{}', 1, 1, 0, 1, 1, 0, 0, 0, 1, 1, 1, 0, '2024-07-13 07:30:11', '2024-10-12 16:47:35'),
(8, 'Dev', 1, 'Dev', '12', NULL, 1, 1, 1, NULL, 'Test', 'a:0:{}', 12, 0, 0, 0, 0, 0.00, 0, NULL, 1, 0, 0, 0, 1, 80, 0, 0, 0, NULL, 0, 1, 1, 0, NULL, NULL, 0, 'a:0:{}', 2, 0, 0, 0, 26, 0, 0, 0, 1, 1, 1, 0, '2024-07-17 03:57:44', '2024-07-27 17:39:03'),
(11, 'Test PRocedure', 2, 'PRO', NULL, NULL, 1, 2, NULL, NULL, 'Test', 'a:0:{}', 1, 0, 0, 0, 0, 0.00, 1, NULL, 1, 0, 0, 0, 1, 80, 0, 0, 0, NULL, 0, 0, 0, 0, NULL, NULL, 0, 'a:0:{}', 0, 0, 0, 0, 0, 0, 0, 0, 1, 0, 1, 0, '2024-08-18 15:44:14', '2024-08-18 15:44:14'),
(12, 'Test Booklet', 3, 'BOOKLET', NULL, NULL, 2, 1, NULL, 'a:1:{s:11:\"laravel.png\";s:91:\"public/images/09847cc5a062c4439983b5494a02371a/JMamHJ2zGA15IESRmZm6BR0oMHBsr2ktE8C3KFvm.png\";}', 'est dsdfff', 'a:0:{}', 1, 0, 0, 0, 0, 0.00, 544, NULL, 1, 0, 0, 0, 2, 80, 0, 0, 0, NULL, 0, 0, 0, 0, NULL, NULL, 0, 'a:0:{}', 0, 0, 0, 0, 26, 0, 0, 0, 1, 0, 1, 0, '2024-08-18 17:12:30', '2024-08-18 17:12:30'),
(13, 'Test PS', 5, 'PS', NULL, NULL, 2, 2, NULL, NULL, 'Test', 'a:0:{}', 1, 0, 0, 0, 0, 0.00, 54545, NULL, 3, 0, 0, 0, 1, 80, 0, 0, 0, NULL, 0, 0, 0, 0, NULL, NULL, 0, 'a:0:{}', 0, 0, 0, 0, 27, 0, 0, 0, 1, 0, 1, 0, '2024-08-18 17:28:45', '2024-08-18 17:28:45'),
(14, 'Test PRocedure 2', 2, 'PRO2', NULL, NULL, 0, NULL, NULL, NULL, NULL, 'a:0:{}', 1, 0, 0, 0, 0, 0.00, 4545, NULL, 1, 0, 0, 0, 1, 80, 0, 1, 0, NULL, 0, 0, 0, 0, NULL, NULL, 0, 'a:0:{}', 0, 0, 0, 0, 0, 0, 0, 0, 1, 0, 1, 0, '2024-08-21 17:15:38', '2024-10-23 02:33:42'),
(15, 'Test Training 2', 1, 'TT2', NULL, NULL, 0, NULL, NULL, NULL, NULL, 'a:2:{s:13:\"image (1).png\";s:94:\"public/documents/09847cc5a062c4439983b5494a02371a/XTp8nWQA6O18MWOdCciho9vOCGihTJ8bA9yzZxIc.png\";s:11:\"my-card.jpg\";s:94:\"public/documents/09847cc5a062c4439983b5494a02371a/nhZo0A8Dg8daEXY2F2x9q2iuaAkFSOyXcv3uqVeL.jpg\";}', 1, 0, 0, 0, 0, 0.00, 0, NULL, 1, 0, 0, 0, 1, 80, 0, 1, 0, NULL, 0, 0, 0, 0, NULL, NULL, 0, 'a:0:{}', 0, 0, 0, 0, 0, 0, 0, 0, 1, 0, 1, 0, '2024-10-17 19:06:59', '2024-10-20 12:55:53');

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

--
-- Déchargement des données de la table `training_group`
--

INSERT INTO `training_group` (`id`, `name`, `description`, `type`, `prefix`, `company_id`, `interforce_profile_id`, `under_revision`, `created_at`, `updated_at`) VALUES
(1, 'Test 01', NULL, 0, NULL, 1, 0, 0, '2024-10-05 07:29:24', '2024-10-05 07:29:24'),
(2, 'Test 02', NULL, 0, NULL, 1, 0, 0, '2024-10-05 07:29:24', '2024-10-05 07:29:24'),
(3, 'Test 03', NULL, 0, NULL, 1, 0, 0, '2024-10-05 07:29:24', '2024-10-05 07:30:30'),
(11, 'IUC_ Cameroun ', 'Département des Sciences infirmières ', 0, NULL, 14, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(12, 'Nouvel employé', '', 0, NULL, 18, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(14, 'MCM_Tour d\'éclairage', '', 0, 'MCM_FOR_001', 15, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(15, 'Groupe formation mécanique ', 'test description', 0, 'gfm', 19, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(16, 'hgdhgdh', 'gfdhgd', 0, NULL, 19, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(18, 'test', '', 0, NULL, 19, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(20, 'Groupe formation paélo', '', 0, NULL, 19, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(21, 'pour les opeateur usine ', '', 0, NULL, 19, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(24, 'MCM_Accueil_Opérations minières', 'Accueil en ligne | Opérations minières et parc à résidus. |\r\n\r\nAccueil nécessaire pour le travail et la circulation dans le secteur des opérations minières.', 0, 'MCM_IND_OPM_001', 15, 73, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(25, 'Groupe formation test 01', 'description gft', 0, 'gft', 19, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(26, 'Mineur de service général', 'Formations et Procédures pour le poste de mineur de service', 0, '', 21, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(28, 'ODY_Accueil_Construction', 'Parcours de formation spécifique au site d\'intervention Odyssey - Construction.', 0, 'ODY_IND_CON_001', 15, 66, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(29, 'ODY_Accueil_Surface', 'Parcours de formation spécifique aux employés qui œuvrent sur le site de la mine Odyssey à la surface', 0, 'ODY_IND_MIN_002', 15, 115, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(30, 'ODY_Accueil_Souterrain', 'Parcours de formation des employés qui œuvrent sous-terre.', 0, 'ODY_IND_MIN_001', 15, 114, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(31, 'ODY_Accueil_Administration', 'Groupe de formation d\'accueil spécifique aux employés qui œuvrent dans les bureaux.', 0, 'ODY_IND_BUR_001', 15, 111, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(32, 'No More test', '', 0, 'test001', 19, 0, 1, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(33, 'Formation Tracteur L6060 et M5', 'Formation tracteur théorique en ligne', 0, 'MIN-3038 et MIN-3035', 21, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(35, 'Accueil SST Sous terre', 'Accueil SST Eldorado Gold Québec Sous terre', 0, 'FOR-INT-STR', 21, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(36, 'Accueil SST Usine', 'Accueil SST Eldorado Gold Québec Usine Sigma', 0, 'FOR-INT-USI', 21, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(37, 'Accueil SST Surface', 'Accueil SST Eldorado Gold Quebec Surface', 0, 'FOR-INT-SUR', 21, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(38, 'Formation Poste de Boulonneur', 'Formation théorique requise au poste de boulonneur', 0, 'MIN-POS-09', 21, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(41, 'Poste chargeuse-navette', 'Formation Poste opérateur de chargeuse navette', 0, 'MIN-POS-05', 21, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(42, 'Poste opérateur de camion', 'Formation poste opérateur de camion', 0, 'MIN-POS-02', 21, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(43, 'Remote chargeuse navette', 'Formation remote pour les opérateurs de chargeuses. \r\nCompétences manquantes', 0, 'MIN-3081-3018', 21, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(44, 'Loader WA500', 'Donne la formation à tout les loaders sur le site', 0, 'MIN-3057', 21, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(45, 'Chargeuse sur roue CAT 910M', '', 0, 'MIN-3019', 21, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(46, 'Formation Générale téléhandler', 'Formation générale Téléhandler', 0, 'MIN-3005 ', 21, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(47, 'Groupe de formation test MAJ', '', 0, 'GF MAJ', 19, 0, 1, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(48, 'Accueil court terme', 'Accueil SST court terme', 0, 'ELD-1023', 21, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(49, 'Formation pour mécanicien mobile', 'Formation d\'équipement pour mécanicien mobile', 0, 'MEC-1000', 21, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(50, 'Mineur de Construction', 'Formation pour le poste de mineur de construction', 0, 'MIN-POS-04', 21, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(51, 'Groupe de formation PAELO', 'Ensemble de formations créées par PAELO ', 0, 'PAELO-FORM', 20, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(54, 'Opérateur d\'équipement lourd ', 'Opérateur d\'équipement lourd Usine Classe 1', 0, 'USI-POS-046', 21, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(56, 'Formation NXBurst', '', 0, 'MIN-5002', 21, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(57, 'Formation Block holer BH3', '', 0, 'MIN-3047', 21, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(58, 'MCM_Accueil_Usine', 'Formation en ligne | Secteur de l\'usine | Nécessaire pour aller travailler dans le secteur de l\'usine et circuler à l\'intérieur de l\'usine.', 0, 'MCM_IND_USI_001', 15, 79, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(59, 'Préparation de chantier généra', 'Procédures seulement pour entrepreneur en location\r\n', 0, 'MIN-POS-12', 21, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(60, 'ACM_Accueil_Explo', 'Accueil en ligne | Département de l\'exploration | Le personnel travaillant pour le département de l\'exploration doit suivre cet accueil.', 0, 'MCM_IND_EXP_001', 15, 74, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(61, 'Test groupe de formation Mario', 'NOn', 0, 'Mario21058', 19, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(62, 'MCM_Accueil_Admin', 'Formation d\'accueil en ligne | La formation est donnée à tout le personnel administratif.', 0, 'MCM_IND_BUR_001', 15, 84, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(63, 'MCM_Accueil_Construction', 'Formation d\'Accueil en ligne | Le groupe de formation est nécessaire pour tout le personnel travaillant dans le domaine de la construction sur le site de Mine Canadian Malartic.', 0, 'MCM_IND_CONS_001', 15, 81, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(64, 'MCM_Accueil_Entretien mobile', 'Formations d\'accueil en ligne | Formation d\'accueil en ligne du département des Opérations minières, secteur maintenance.', 0, 'MCM_IND_OPM_002', 15, 113, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(65, 'ACM_Accueil_Montréal', 'Formation d\'accueil en ligne | Formation nécessaire pour le personnel des bureaux de Montréal.', 0, 'ACM_IND_MTL_001', 15, 116, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(66, 'ACM_Accueil_Camflo Usine', 'Formation d\'accueil en ligne | Formation nécessaire pour le personnel travaillant sur le site de l\'usine Camflo.', 0, 'ACM_IND_CAM_001', 15, 117, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(67, 'MCM_Accueil_Camflo Parc', 'Formation d\'accueil en ligne | Le personnel ayant à travailler dans le secteur du parc à résidus sur le site de Camflo doivent suivre cette formation.', 0, 'MCM_IND_CAM_002', 15, 118, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(68, 'MCM_Accueil_Parc à résidus', 'Formation d\'accueil en ligne | Les travailleurs ayant à effectuer des travaux dans le secteur du parc à résidus doivent suivre cette formation.', 0, 'MCM_IND_PAR_001', 15, 75, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(69, 'Shutdown 12 avril 2023', 'Travaux sur réservoir 310-TK-0001', 0, 'PKG-001', 20, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(70, 'MCM_Accueil_Représentant', 'Formations d\'accueil en ligne | Les formations sont à compléter pour un travailleur ayant à accéder au site pour une courte durée. Le travailleur sera accompagné en tout temps.', 0, 'MCM_IND_BUR_003', 15, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(71, 'Nouveau superviseur', 'procédures opération Eldoradogold Québec à lire', 0, 'SUP-001', 21, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(72, 'Mineur de service développement', 'Poste de ciseau', 0, 'MIN-POS-010', 21, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(73, 'Poste dynamiteur de chargement', 'Chargement de volées', 0, 'MIN-POS-07', 21, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(74, 'Poste dynamiteur long trou', '', 0, 'MIN-POS-06', 21, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(75, 'Poste opérateur Jumbo', 'Poste opérateur Jumbo', 0, 'MIN-POS-11', 21, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(76, 'Poste préparation de chantier', 'Poste préparation de chantier', 0, 'MIN-POS-12', 21, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(77, 'MCM_Induction_Mine Operation', 'Accueil général en ligne de langue anglaise | General online induction, in English.', 0, 'MCM_IND_OPM_002', 15, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(78, 'MCM_Induction_Mine Plant', 'Accueil général en ligne du secteur de l\'usine en anglais. | General online induction for the Plant sector in English.', 0, 'MCM_IND_USI_002', 15, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(80, 'Poste électricien classe 1', 'Formations et procédures électriciens', 0, 'ELE-004', 21, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(81, 'Groupe de formation NSC', '', 0, 'NSC-JANV-2023', 12, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(84, 'MCM_Induction_general', 'General welcome training for all workers.\r\nDuring this training, you will learn  about the company, is relations with the community and the risks and measures to prevent incidents.\r\n\r\nMCM being concerned to offer a safe working environment for all employees and partners requires that this training be completed to access its facilities.', 0, 'MCM_IND_BUR_004', 15, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(85, 'Groupe de janvier Paelo 2023', 'NANANANA', 0, '2023PAELO', 19, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(86, 'Adjointe Admin', '', 0, 'AVP', 31, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(87, 'Adjointes Administratives ', '', 0, 'AVP', 31, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(88, 'MCM_Accueil_old.Parc à résidus', 'Accueil nécessaire pour le travail et la circulation dans le secteur des opérations minières et du parc à résidus.', 0, 'MCM_IND_PAR_002', 15, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(89, 'Opé. Équipements lourd usine', 'Équipements lourd usine et surface Sigma', 0, 'USI-POS-029', 21, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(90, 'Accueil SST Explo', 'Département exploration sur le site Explo', 0, 'FOR-INT-EXP', 21, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(91, 'concierge-journalier usine', '', 0, 'USI-POS-018', 21, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(92, 'menuisier-services usine-surfa', 'menuiserie et entretien surface', 0, 'USI-POS-037', 21, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(93, 'mécanicien bâtiment-surface', '', 0, 'USI-SUR-013', 21, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(94, 'Exemples pour les clients', 'Différents exemples de projets que l\'on retrouve dans différentes catégories', 0, 'DEMO', 41, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(95, 'Formation télé-opération', '', 0, 'SDC-800', 21, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(96, 'MCM_Accueil_Usine de remblai', 'Formation d\'Accueil en ligne préalable à l\'accès au site pour les employés travaillant sur le site de l\'usine de remblai de Mine Canadian Malartic sur le site de Mine Odyssey.', 0, 'MCM_IND_USI_002', 15, 134, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(97, 'ODY- MCM pour remblai', 'Formation minimale pour employé et entrepreneur MCM remblai', 0, 'MCM_IND_USI_002', 15, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(98, 'groupe de formation 27 mars', 'groupe de formation test 27 mars malala', 0, 'gf27', 19, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(99, 'Exemples pour des clients', 'Exemples de formations pour un potentiel client', 0, 'DEMO', 45, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(100, 'Exemples_pour les clients', 'Exemples de formations dans PAÉLO pour des clients potentiels', 0, 'DEMO', 47, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(101, 'Exemples_pour_les clients', 'Groupe de formation démo pour un potentiel client', 0, 'DEMO', 48, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(102, 'Formation Poste foreur long trou', '', 0, 'MIN-POS-10', 21, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(103, 'Test groupe de formation', '', 0, 'Test groupe de formation', 19, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(104, 'Copie de groupe de formation 0125', '', 0, 'ezaefergtgtr', 19, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(106, 'Poste Journalier Usine - Phase 1 ', 'Phase 1 du poste de journalier usine', 0, 'USI-POS-001-1', 21, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(107, 'Formation électricien', '', 0, 'POS-ELE-001', 21, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(108, 'Poste Journalier Usine - Phase 2', 'Phase 2 du poste de journalier usine\r\n', 0, 'USI-POS-001-2', 21, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(109, 'Poste Journalier Usine - Phase 3', 'Phase 3 du poste de journalier usine', 0, 'USI-POS-001-3', 21, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(110, 'Poste opérateur de concasseur', '', 0, 'USI-POS-002', 21, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(111, 'Poste d\'opérateur d\'utilités - Phase 1', 'Phase 1 du poste d\'opérateur d\'utilités', 0, 'USI-POS-005-1', 21, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(112, 'Test maintenance', 'démo', 0, 'Test maintenance', 37, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(113, 'Poste d\'opérateur d\'utilités - Phase 2', 'Phase 2 du poste d\'opérateur d\'utilités', 0, 'USI-POS-005-2', 21, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(115, 'Poste d\'opérateur de broyage - Phase 1', 'Phase 1 du poste d\'opérateur de broyage', 0, 'USI-POS-010-1', 21, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(116, 'Poste d\'opérateur de broyage - Phase 2', 'Phase 2 du poste d\'opérateur de broyage', 0, 'USI-POS-010-2', 21, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(117, 'MCM_Accueil_Entretien bureaux', 'Formations d\'accueil en ligne préalable à l\'accès au site pour le personnel d\'entretien de bureau sous la supervision du département d\'infrastructures.', 0, 'MCM_IND_INFRA_001', 15, 135, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(118, 'Procédures d\'opération à la coulée', '', 0, 'PRO', 37, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(119, 'télé-opération Cat et automine', '', 0, 'TELEOP-01', 21, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(120, 'Opérateur de solutions - Phase 1 ', 'Phase 1 de la formation au poste d\'opérateur de solutions (Initiation aux solutions)', 0, 'USI-POS-0011-1', 21, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(122, 'Opérateur de solutions - Phase 2', 'Phase 2 de poste d\'opérateur de solutions', 0, 'USI-POS-0011-2', 21, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(123, 'Opérateur de solutions - Phase 3 ', 'Phase 3 du poste d\'opérateur de solutions (Toutes tâches reliées au poste de solutions)', 0, 'USI-POS-0011-3', 21, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(124, 'Groupe de formation MAJ Mai', '', 0, 'PAELO-MAI-MAJ', 19, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(126, 'groupe de formation mai', 'desc', 0, 'gfm', 19, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(127, 'Formations Test Connexion', 'Groupe de formation pour tester la connexion internet chez un client', 0, 'DEMO-001', 20, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(129, 'Juin Groupe MAJ', '', 0, 'MAJuin004', 19, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(130, 'groupe gg', 'ggh', 0, 'gg', 19, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(131, 'Poste Concassage', '', 0, 'Poste Concassage', 54, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(132, 'Poste Supervision', '', 0, 'Poste Supervision', 54, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(133, 'Programme circulation', '', 0, 'Programme', 15, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(134, 'Groupe de formation pour SHUTDOWN', 'Ensemble des formations à attribuer pour le SHUTDOWN', 0, 'GROUPE-001', 19, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(137, 'Chariot élévateur et cariste', '', 0, 'MIN-3017', 21, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(138, 'Rappel de la formation générale sur le Cyanure en usine', 'Rappel annuel de la formation sur le cyanure de sodium. À suivre par tout les employés d\'Eldorado Gold.', 0, 'USI-RAP-001', 21, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(139, 'Groupe comprenant tout les employés d\'Eldorado Gold', 'Ce groupe contient tout les employés d\'Eldorado Gold en vue d\'attribuer des formations ayant à être suivies par tous.', 0, 'GEN-RAP-001', 21, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(141, 'Group training for SHUTDOWN', 'TRAINING COURSES TO ASSIGNED FOR SHUTDOWN', 0, 'GROUP-001', 19, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(142, 'Cohorte 2_IUC', 'Formation - certification Santé Sécurité au Travail SST', 0, '2ème Cohorte IUC', 14, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(143, 'Test doublon par assignation groupe', '', 0, 'doub01245', 19, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(144, 'Test octobre de Mario', '', 0, 'TESTpaelo', 21, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(145, 'Poste Mécanicien fixe-mine', 'mécanique fixe mine', 0, 'MEC-007', 21, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(146, 'PH Tech demo', 'Training group for a free trial period', 0, 'DEMO', 62, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(148, 'Accueil SST - 7 jours', 'Accueil destiner pour les travailleurs qui seront sur nos sites moins de 7 jours', 0, 'FOR-INT-TEST', 21, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(149, 'Journalier surface', 'Journalier surface', 0, 'POS-SUR-01', 21, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(152, 'Nouvel arrivant', 'Formations pour un nouvel employé', 0, 'NOUV-001', 38, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(154, 'Formations pour CFP', 'formation et procédure pour étudiant CFP', 0, 'CFP-0001', 21, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(156, 'Mini-grue IC-35-2F', '', 0, 'MIN-3065', 21, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(157, 'Pont roulant, levage et gréage', '', 0, 'MIN-3062', 21, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(158, 'Toutes les procédures Eldorado', '', 0, 'ELD-01', 21, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(160, 'Exemples_pour_les_clients', 'Exemples de formations, procédures, carnets et 3D', 0, 'DEMO', 50, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(161, 'Readiness troncon commun', '', 0, '001', 24, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10'),
(163, 'Mécanicien fixe usine', 'Regroupe toutes les formations à suivre et les procédures à lire par les membres du département d\'entretien mécanique de l\'usine.', 0, 'USI-POS-019', 21, 0, 0, '2024-10-05 06:35:10', '2024-10-05 06:35:10');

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
(12, 14, 17, 1, '2024-08-21 17:15:39', '2024-08-21 17:15:39'),
(13, 7, 1, 1, '2024-10-08 19:15:02', '2024-10-08 19:15:02'),
(14, 7, 17, 2, '2024-10-08 19:15:02', '2024-10-08 19:15:02'),
(15, 7, 18, 3, '2024-10-12 14:13:12', '2024-10-12 14:13:12'),
(16, 15, 19, 1, '2024-10-17 19:07:18', '2024-10-17 19:07:18'),
(17, 15, 20, 2, '2024-10-17 19:07:27', '2024-10-17 19:07:27');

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

--
-- Déchargement des données de la table `training_selection`
--

INSERT INTO `training_selection` (`id`, `training_group_id`, `training_id`, `category_id`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, '2024-10-05 06:36:52', '2024-10-05 16:05:02'),
(2, 1, 2, 2, '2024-10-05 06:37:04', '2024-10-05 16:05:04'),
(3, 90, 3, 3, '2024-10-05 06:37:22', '2024-10-05 06:37:22'),
(4, 66, 4, 4, '2024-10-05 06:37:37', '2024-10-05 06:37:37'),
(5, 45, 5, 5, '2024-10-05 06:37:52', '2024-10-05 06:37:52'),
(6, 137, 6, 6, '2024-10-05 06:38:06', '2024-10-05 06:38:06');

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
(1, 'super_trainer', 'Super trainer', 'TEST', 'super_trainer', '$2y$12$gPrvP5U.Qidk.8rjZmJzSus7NZFt.OkfuRiAbyO0nsWsYOBDbjO6.', 'super_trainer', 'Super Trainer', NULL, 'aiCMUl1VqQdze4IJnoAW1HbrdIcIE66x4jCCb59Pya6KebmNSuwgSA69saLL', NULL, 0, NULL, 1, 'super_trainer@gmail.com', NULL, 'super_trainer', 'en', 1, 1, 1, NULL, NULL, NULL, 1, 1, 1, 1, 1, NULL, NULL, 'avatars/rncoj6jgRHByzNNqKgsflU9TvCe6aKnwduQbarR5.png', NULL, '1', NULL, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, 1, NULL, NULL, NULL, NULL, 1, 1, NULL, NULL, NULL, 0, NULL, NULL, 1, NULL, 0, 0, NULL, 0, NULL, 0, '', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2024-10-23 01:37:35', '172.18.0.1', '2024-06-15 14:27:02', '2024-10-23 01:37:35'),
(2, 'supervisor', 'Supervisor', 'TEST', 'supervisor', '$2y$12$gPrvP5U.Qidk.8rjZmJzSus7NZFt.OkfuRiAbyO0nsWsYOBDbjO6.', 'supervisor', 'Supervisor', NULL, '', NULL, 0, NULL, 1, 'supervisor@gmail.com', NULL, 'supervisor', 'fr', 1, 13, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, 0, NULL, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, 0, 0, NULL, 0, NULL, 0, '', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2024-06-15 14:27:02', '2024-09-16 20:19:22'),
(3, 'instructor', 'Instructor', 'TEST', 'instructor', '$2y$12$gPrvP5U.Qidk.8rjZmJzSus7NZFt.OkfuRiAbyO0nsWsYOBDbjO6.', 'instructor', 'Instructor', NULL, '', NULL, 0, NULL, 1, 'instructor@gmail.com', NULL, 'instructor', 'fr', 1, 7, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, 0, NULL, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, 0, 0, NULL, 0, NULL, 0, '', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2024-07-06 16:48:27', '172.18.0.1', '2024-06-15 14:27:02', '2024-09-16 20:19:22'),
(4, 'trainee', 'Trainee', 'TEST', 'trainee', '$2y$12$gPrvP5U.Qidk.8rjZmJzSus7NZFt.OkfuRiAbyO0nsWsYOBDbjO6.', 'trainee', 'Trainee', NULL, '', NULL, 0, NULL, 0, 'trainee@gmail.com', NULL, 'trainee', 'fr', 1, 8, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, 0, NULL, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, 0, 0, NULL, 0, NULL, 0, '', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2024-10-17 16:59:48', '172.18.0.1', '2024-06-15 14:27:02', '2024-10-17 16:59:48'),
(5, 'trainer', 'Trainer', 'TEST', 'trainer', '$2y$12$gPrvP5U.Qidk.8rjZmJzSus7NZFt.OkfuRiAbyO0nsWsYOBDbjO6.', 'trainer', 'Trainer', NULL, '', NULL, 0, NULL, 1, 'trainer@gmail.com', NULL, 'trainer', 'fr', 1, 9, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, 0, NULL, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, 0, 0, NULL, 0, NULL, 0, '', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2024-07-06 16:49:29', '172.18.0.1', '2024-06-15 14:27:02', '2024-09-16 20:19:24'),
(6, 'contractor_responsible', 'Contractor responsible', 'TEST', 'contractor_responsible', '$2y$12$gPrvP5U.Qidk.8rjZmJzSus7NZFt.OkfuRiAbyO0nsWsYOBDbjO6.', 'contractor_responsible', 'Contractor responsible', NULL, '', NULL, 0, NULL, 1, 'contractor_responsible@gmail.com', NULL, 'contractor_responsible', 'fr', 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, 0, NULL, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, 0, 0, NULL, 0, NULL, 0, '', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2024-06-15 14:27:02', '2024-09-16 20:19:25'),
(7, 'administrator', 'Administrator', 'TEST', 'administrator', '$2y$12$gPrvP5U.Qidk.8rjZmJzSus7NZFt.OkfuRiAbyO0nsWsYOBDbjO6.', 'administrator', 'Administrator', NULL, '', NULL, 0, NULL, 1, 'administrator@gmail.com', NULL, 'administrator', 'fr', 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, 0, NULL, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, 0, 0, NULL, 0, NULL, 0, '', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2024-10-22 02:07:46', '172.18.0.1', '2024-06-15 14:27:02', '2024-10-22 02:07:46'),
(9, 'trainee2', 'Trainee2', 'TEST', 'trainee2', '$2y$12$gPrvP5U.Qidk.8rjZmJzSus7NZFt.OkfuRiAbyO0nsWsYOBDbjO6.', 'trainee', 'Trainee', NULL, '', NULL, 0, NULL, 1, 'trainee2@gmail.com', NULL, 'trainee2', 'fr', 1, 8, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, 0, NULL, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, 0, 0, NULL, 0, NULL, 0, '', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2024-07-06 16:48:59', '172.18.0.1', '2024-06-15 14:27:02', '2024-09-25 18:30:02'),
(11, 'Test 123', 'Test', 'Fab', 'testfab', '$2y$12$0W3GgQ9Ne8IJtLXjzS54AOWrA/SSBW83T133NOSqp1ceQizu20SXK', NULL, '', NULL, '', NULL, 0, NULL, 1, NULL, NULL, 'Test 123', '1', 19, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, 0, NULL, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, 0, 0, NULL, 0, NULL, 0, '\'\'', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2024-10-16 18:10:06', '2024-10-16 18:10:06');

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
(7, 7, 7, '2024-06-15 14:40:30', '2024-06-15 14:40:30'),
(9, 9, 4, '2024-06-15 14:40:30', '2024-06-15 14:40:30');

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
(1, 1, 'light', 'ltr', 'Cyan_Theme', 'vertical', 'false', 'full', 'true', '2024-07-03 17:37:14', '2024-09-30 18:04:06'),
(3, 3, 'light', 'ltr', 'Blue_Theme', 'vertical', 'true', 'full', 'false', '2024-07-06 16:48:27', '2024-07-06 16:48:27'),
(4, 4, 'light', 'ltr', 'Blue_Theme', 'vertical', 'true', 'full', 'false', '2024-07-06 16:48:59', '2024-07-06 16:48:59'),
(5, 5, 'light', 'ltr', 'Blue_Theme', 'vertical', 'true', 'full', 'false', '2024-07-06 16:49:29', '2024-07-06 16:49:29'),
(7, 7, 'light', 'ltr', 'Blue_Theme', 'horizontal', 'true', 'full', 'false', '2024-07-09 03:08:31', '2024-09-28 02:35:43');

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
(2, 4, 6, 8, 0, '2024-09-18', 1, 0, 'a:2:{s:13:\"Nom & prénom\";s:4:\"test\";s:16:\"Nombre d\'enfants\";s:2:\"Un\";}', 0, NULL, 0, NULL, NULL, NULL, '2024-09-02 03:42:40', '2024-10-01 02:08:02'),
(3, 4, 7, 9, 0, '2024-09-18', 1, 0, 'a:2:{s:13:\"Nom & prénom\";s:4:\"test\";s:16:\"Nombre d\'enfants\";s:2:\"Un\";}', 0, NULL, 0, NULL, NULL, NULL, '2024-09-02 03:42:40', '2024-10-01 02:35:09'),
(7, 4, 1, 1, 0, NULL, 1, 0, 'a:2:{s:13:\"Nom & prénom\";s:5:\"test2\";s:16:\"Nombre d\'enfants\";s:4:\"Deux\";}', 0, NULL, 13, 'data:image/png;base64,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', NULL, NULL, '2024-09-22 09:47:30', '2024-09-22 09:47:30'),
(8, 4, 2, 7, 0, NULL, 1, 0, NULL, 0, NULL, 0, NULL, NULL, NULL, '2024-10-03 18:23:02', '2024-10-03 18:23:02'),
(9, 4, 3, 9, 0, NULL, 1, 0, NULL, 0, NULL, 0, NULL, NULL, NULL, '2024-10-03 18:23:33', '2024-10-03 18:23:33');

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
(1, 4, 1, 0, '2024-09-03', 1, 0, 0, NULL, '', NULL, NULL, '2024-09-02 03:49:08', '2024-10-01 02:07:40'),
(2, 4, 2, 0, '2024-09-03', 1, 0, 0, NULL, '', NULL, NULL, '2024-09-02 03:49:08', '2024-10-01 02:07:43'),
(3, 4, 3, 0, NULL, 1, 0, 0, NULL, '4', NULL, NULL, '2024-10-03 18:50:22', '2024-10-03 18:50:22'),
(4, 9, 1, 0, NULL, 1, 0, 0, NULL, '9', NULL, NULL, '2024-10-05 17:27:29', '2024-10-05 17:27:29');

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
(1, 'Test', 'Test', 1, 1, 'Test', 4, 1, NULL, '2024-09-29', 0, NULL, NULL, NULL, 0, 'dd', 'd', 1, 1, 0, 0, 0, NULL, NULL, NULL, 1, NULL, NULL, '2024-09-29 15:21:20', NULL, NULL, 100, 515, NULL, 0, 0, 0, '2024-09-03 16:47:47', '2024-09-29 15:21:20'),
(2, 'Test', 'Test', 2, 14, 'Test', 4, 0, NULL, NULL, 1, NULL, '2024-09-25', NULL, 0, 'dd', 'd', 1, 1, 0, 0, 0, NULL, NULL, NULL, 1, NULL, NULL, '2024-09-29 17:44:25', NULL, NULL, 2552, 551, NULL, 0, 0, 0, '2024-09-03 16:47:47', '2024-09-29 17:44:25'),
(3, 'Test', 'Test', 2, 2, 'Test', 4, 0, NULL, NULL, 1, NULL, '2024-09-25', NULL, 0, 'dd', 'd', 1, 1, 0, 0, 0, NULL, NULL, NULL, 1, NULL, NULL, '2024-09-29 17:44:25', NULL, NULL, 2552, 551, NULL, 0, 0, 0, '2024-09-03 16:47:47', '2024-09-29 17:44:25'),
(4, 'Test', 'Test', 2, 3, 'Test', 4, 0, NULL, NULL, 1, NULL, '2024-09-25', NULL, 0, 'dd', 'd', 1, 1, 0, 0, 0, NULL, NULL, NULL, 1, NULL, NULL, '2024-09-29 17:44:25', NULL, NULL, 2552, 551, NULL, 0, 0, 0, '2024-09-03 16:47:47', '2024-09-29 17:44:25'),
(5, 'Test', 'Test', 2, 5, 'Test', 4, 0, NULL, NULL, 1, NULL, '2024-09-25', NULL, 0, 'dd', 'd', 1, 1, 0, 0, 0, NULL, NULL, NULL, 1, NULL, NULL, '2024-09-29 17:44:25', NULL, NULL, 2552, 551, NULL, 0, 0, 0, '2024-09-03 16:47:47', '2024-09-29 17:44:25'),
(6, 'Test', 'Test', 1, 4, 'Test', 4, 1, NULL, '2024-09-29', 0, NULL, NULL, NULL, 0, 'dd', 'd', 1, 1, 0, 0, 0, NULL, NULL, NULL, 1, NULL, NULL, '2024-09-29 15:21:20', NULL, NULL, 100, 515, NULL, 0, 0, 0, '2024-09-03 16:47:47', '2024-09-29 15:21:20'),
(7, 'Test', 'Test', 1, 6, 'Test', 4, 1, NULL, '2024-09-29', 0, NULL, NULL, NULL, 0, 'dd', 'd', 1, 1, 0, 0, 0, NULL, NULL, NULL, 1, NULL, NULL, '2024-09-29 15:21:20', NULL, NULL, 100, 515, NULL, 0, 0, 0, '2024-09-03 16:47:47', '2024-09-29 15:21:20'),
(8, 'Test', 'Test', 1, 7, 'Test', 4, 1, NULL, '2024-09-29', 0, NULL, NULL, NULL, 0, 'dd', 'd', 1, 1, 0, 0, 0, NULL, NULL, NULL, 1, NULL, NULL, '2024-09-29 15:21:20', NULL, NULL, 100, 515, NULL, 0, 0, 0, '2024-09-03 16:47:47', '2024-09-29 15:21:20'),
(9, 'Test', 'Test', 1, 8, 'Test', 4, 1, NULL, '2024-09-29', 0, NULL, NULL, NULL, 0, 'dd', 'd', 1, 1, 0, 0, 0, NULL, NULL, NULL, 1, NULL, NULL, '2024-09-29 15:21:20', NULL, NULL, 100, 515, NULL, 0, 0, 0, '2024-09-03 16:47:47', '2024-09-29 15:21:20'),
(10, 'Test', 'Test', 1, 9, 'Test', 4, 1, NULL, '2024-09-29', 0, NULL, NULL, NULL, 0, 'dd', 'd', 1, 1, 0, 0, 0, NULL, NULL, NULL, 1, NULL, NULL, '2024-09-29 15:21:20', NULL, NULL, 100, 515, NULL, 0, 0, 0, '2024-09-03 16:47:47', '2024-09-29 15:21:20'),
(11, 'Test', 'Test', 1, 10, 'Test', 4, 1, NULL, '2024-09-29', 0, NULL, NULL, NULL, 0, 'dd', 'd', 1, 1, 0, 0, 0, NULL, NULL, NULL, 1, NULL, NULL, '2024-09-29 15:21:20', NULL, NULL, 100, 515, NULL, 0, 0, 0, '2024-09-03 16:47:47', '2024-09-29 15:21:20'),
(12, 'Test', 'Test', 1, 11, 'Test', 4, 1, NULL, '2024-09-29', 0, NULL, NULL, NULL, 0, 'dd', 'd', 1, 1, 0, 0, 0, NULL, NULL, NULL, 1, NULL, NULL, '2024-09-29 15:21:20', NULL, NULL, 100, 515, NULL, 0, 0, 0, '2024-09-03 16:47:47', '2024-09-29 15:21:20'),
(13, 'Test', 'Test', 1, 12, 'Test', 4, 1, NULL, '2024-09-29', 0, NULL, NULL, NULL, 0, 'dd', 'd', 1, 1, 0, 0, 0, NULL, NULL, NULL, 1, NULL, NULL, '2024-09-29 15:21:20', NULL, NULL, 100, 515, NULL, 0, 0, 0, '2024-09-03 16:47:47', '2024-09-29 15:21:20'),
(14, 'Test', 'Test', 1, 13, 'Test', 4, 1, NULL, '2024-09-29', 0, NULL, NULL, NULL, 0, 'dd', 'd', 1, 1, 0, 0, 0, NULL, NULL, NULL, 1, NULL, NULL, '2024-09-29 15:21:20', NULL, NULL, 100, 515, NULL, 0, 0, 0, '2024-09-03 16:47:47', '2024-09-29 15:21:20'),
(28, 'Interactive Survey', '21', 4, 4, 'Test 4', 9, 0, NULL, NULL, 0, NULL, NULL, NULL, 0, 'Trainee2', 'TEST', 1, 1, 0, 0, 0, NULL, NULL, NULL, 2, NULL, NULL, '2024-10-05 16:44:01', '2024-10-05', '2024-10-06', 0, 0, 1, 0, 0, 0, '2024-10-05 16:44:01', '2024-10-05 16:44:01'),
(29, 'Personal Survey', '30', 5, 5, 'Test 5', 9, 0, NULL, NULL, 0, NULL, NULL, NULL, 0, 'Trainee2', 'TEST', 1, 1, 0, 0, 0, NULL, NULL, NULL, 2, NULL, NULL, '2024-10-05 16:44:01', '2024-10-05', '2024-10-06', 0, 0, 1, 0, 0, 0, '2024-10-05 16:44:01', '2024-10-05 16:44:01'),
(32, 'General', '01', 1, 1, 'Test 1', 1, 0, NULL, NULL, 0, NULL, NULL, NULL, 0, 'Super trainer', 'TEST', 1, 1, 0, 0, 0, NULL, NULL, NULL, 1, 1, NULL, '2024-10-06 18:07:06', '2024-10-06', NULL, 0, 0, 1, 0, 0, 0, '2024-10-06 18:07:06', '2024-10-06 18:07:06'),
(33, 'Procedures', '06', 2, 2, 'Test 2', 1, 0, NULL, NULL, 0, NULL, NULL, NULL, 0, 'Super trainer', 'TEST', 1, 1, 0, 0, 0, NULL, NULL, NULL, 1, 1, NULL, '2024-10-06 18:07:06', '2024-10-06', NULL, 0, 0, 1, 0, 0, 0, '2024-10-06 18:07:06', '2024-10-06 18:07:06'),
(34, 'Professional', '13', 3, 3, 'Test 3', 1, 0, NULL, NULL, 0, NULL, NULL, NULL, 0, 'Super trainer', 'TEST', 1, 1, 0, 0, 0, NULL, NULL, NULL, 1, NULL, 2, '2024-10-06 18:07:15', '2024-10-06', NULL, 0, 0, 1, 0, 0, 0, '2024-10-06 18:07:15', '2024-10-06 18:07:15'),
(36, 'General', '01', 1, 1, 'Test 1', 1, 0, NULL, NULL, 0, NULL, NULL, NULL, 0, 'Super trainer', 'TEST', 1, 1, 0, 0, 0, NULL, NULL, NULL, 1, NULL, NULL, '2024-10-06 18:07:23', '2024-10-06', NULL, 0, 0, 1, 0, 0, 0, '2024-10-06 18:07:23', '2024-10-06 18:07:23'),
(37, 'Interactive Survey', '21', 4, 4, 'Test 4', 1, 0, NULL, NULL, 0, NULL, NULL, NULL, 0, 'Super trainer', 'TEST', 1, 1, 0, 0, 0, NULL, NULL, NULL, 2, NULL, NULL, '2024-10-06 18:07:23', '2024-10-06', NULL, 0, 0, 1, 0, 0, 0, '2024-10-06 18:07:23', '2024-10-06 18:07:23'),
(38, 'Personal Survey', '30', 5, 5, 'Test 5', 1, 0, NULL, NULL, 0, NULL, NULL, NULL, 0, 'Super trainer', 'TEST', 1, 1, 0, 0, 0, NULL, NULL, NULL, 2, NULL, NULL, '2024-10-06 18:07:23', '2024-10-06', NULL, 0, 0, 1, 0, 0, 0, '2024-10-06 18:07:23', '2024-10-06 18:07:23'),
(40, 'Procedures', '06', 2, 11, 'Test PRocedure', 1, 0, NULL, NULL, 0, NULL, NULL, NULL, 0, 'Super trainer', 'TEST', 1, 1, 0, 0, 0, NULL, NULL, NULL, 1, NULL, NULL, '2024-10-06 18:07:23', '2024-10-06', NULL, 0, 0, 1, 0, 0, 0, '2024-10-06 18:07:23', '2024-10-06 18:07:23'),
(58, 'Personal Survey', '30', 5, 5, 'Test 5', 9, 0, NULL, NULL, 0, NULL, NULL, NULL, 0, 'Trainee2', 'TEST', 1, 1, 0, 0, 0, NULL, NULL, NULL, 2, NULL, NULL, '2024-10-11 16:30:10', '2024-10-11', NULL, 0, 0, 1, 0, 0, 0, '2024-10-11 16:30:10', '2024-10-11 16:30:10'),
(59, 'General', '01', 1, 7, 'Test 7', 9, 0, NULL, NULL, 0, NULL, NULL, NULL, 0, 'Trainee2', 'TEST', 1, 1, 0, 0, 0, NULL, NULL, NULL, 1, NULL, NULL, '2024-10-11 16:32:12', '2024-10-11', NULL, 0, 0, 1, 60, 0, 0, '2024-10-11 16:32:12', '2024-10-11 16:32:12'),
(60, 'Personal Survey', '30', 5, 5, 'Test 5', 9, 0, NULL, NULL, 0, NULL, NULL, NULL, 0, 'Trainee2', 'TEST', 1, 1, 0, 0, 0, NULL, NULL, NULL, 2, NULL, NULL, '2024-10-11 16:32:12', '2024-10-11', NULL, 0, 0, 1, 0, 0, 0, '2024-10-11 16:32:12', '2024-10-11 16:32:12'),
(61, 'General', '01', 1, 7, 'Test 7', 1, 0, NULL, NULL, 0, NULL, NULL, NULL, 0, 'Super trainer', 'TEST', 1, 1, 0, 0, 0, NULL, NULL, NULL, 1, NULL, NULL, '2024-10-12 04:28:18', '2024-10-12', NULL, 0, 0, 1, 62, 0, 0, '2024-10-12 04:28:17', '2024-10-12 04:28:18'),
(62, 'Personal Survey', '30', 5, 5, 'Test 5', 1, 0, NULL, NULL, 0, NULL, NULL, NULL, 0, 'Super trainer', 'TEST', 1, 1, 0, 0, 0, NULL, NULL, NULL, 2, NULL, NULL, '2024-10-12 04:28:18', '2024-10-12', NULL, 0, 0, 1, 0, 0, 0, '2024-10-12 04:28:18', '2024-10-12 04:28:18'),
(63, 'General', '01', 1, 15, 'Test Training 2', 1, 0, NULL, NULL, 0, NULL, NULL, NULL, 0, 'Super trainer', 'TEST', 1, 1, 0, 0, 0, NULL, 'a:1:{s:45:\"Capture d’écran du 2024-10-08 07-35-41.png\";s:94:\"public/documents/09847cc5a062c4439983b5494a02371a/iwEc09wo1Ix5r15sySTdNW84T2jcP8S4xoum8mEv.png\";}', NULL, 1, NULL, NULL, '2024-10-20 13:30:17', '2024-10-17', NULL, 0, 0, 1, 64, 0, 0, '2024-10-17 19:34:39', '2024-10-20 13:30:17'),
(64, 'Personal Survey', '30', 5, 5, 'Test 5', 1, 0, NULL, NULL, 0, NULL, NULL, NULL, 0, 'Super trainer', 'TEST', 1, 1, 0, 0, 0, NULL, NULL, NULL, 2, NULL, NULL, '2024-10-17 19:34:39', '2024-10-17', NULL, 0, 0, 1, 0, 0, 0, '2024-10-17 19:34:39', '2024-10-17 19:34:39');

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
-- Structure de la table `user_training_modules`
--

DROP TABLE IF EXISTS `user_training_modules`;
CREATE TABLE `user_training_modules` (
  `id` int(11) NOT NULL,
  `user_training_id` int(11) NOT NULL,
  `module_id` int(11) NOT NULL,
  `type` varchar(100) DEFAULT NULL,
  `completion_date` date DEFAULT NULL,
  `score` int(11) DEFAULT NULL,
  `training` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `user_training_modules`
--

INSERT INTO `user_training_modules` (`id`, `user_training_id`, `module_id`, `type`, `completion_date`, `score`, `training`, `created_at`, `updated_at`) VALUES
(9, 59, 1, 'Theory / Exercises', NULL, -1, NULL, '2024-10-11 16:32:12', '2024-10-11 16:32:12'),
(10, 59, 17, 'Field does not apply', NULL, -1, NULL, '2024-10-11 16:32:12', '2024-10-11 16:32:12'),
(11, 61, 1, 'Theory / Exercises', NULL, -1, NULL, '2024-10-12 04:28:18', '2024-10-12 04:28:18'),
(12, 61, 17, 'Field does not apply', NULL, -1, NULL, '2024-10-12 04:28:18', '2024-10-12 04:28:18'),
(13, 63, 19, 'Theory / Exercises', NULL, -1, NULL, '2024-10-17 19:34:39', '2024-10-17 19:34:39'),
(14, 63, 20, 'Theory / Exercises', NULL, -1, NULL, '2024-10-17 19:34:39', '2024-10-17 19:34:39');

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
-- Index pour la table `competency_cards`
--
ALTER TABLE `competency_cards`
  ADD PRIMARY KEY (`id`),
  ADD KEY `competency_card_company_fk` (`company_id`),
  ADD KEY `fk_users_user_id` (`approved_by`),
  ADD KEY `fk_users_user_id_2` (`created_by`);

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
-- Index pour la table `library_video`
--
ALTER TABLE `library_video`
  ADD PRIMARY KEY (`id`),
  ADD KEY `library_companies_fk` (`company_id`),
  ADD KEY `library_departments_fk` (`department_id`),
  ADD KEY `library_works_fk` (`work_id`);

--
-- Index pour la table `library_video_history`
--
ALTER TABLE `library_video_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `library_video_id` (`library_video_id`);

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
-- Index pour la table `track_record`
--
ALTER TABLE `track_record`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `track_record_id_2` (`id`),
  ADD KEY `track_record_id` (`id`),
  ADD KEY `task_id` (`module_order`),
  ADD KEY `track_record_id_3` (`id`),
  ADD KEY `task_id_2` (`task_order`),
  ADD KEY `user_training_id` (`user_training_id`),
  ADD KEY `module_id` (`module_order`);

--
-- Index pour la table `track_record_answer`
--
ALTER TABLE `track_record_answer`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `track_record_questions_id` (`id`),
  ADD KEY `track_record_questions_id_2` (`id`),
  ADD KEY `track_record_id` (`track_record_id`);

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
-- Index pour la table `user_training_modules`
--
ALTER TABLE `user_training_modules`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_training_id` (`user_training_id`),
  ADD KEY `user_training_modules_modules_module_id_fk_1` (`module_id`);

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT pour la table `activities_presentiel`
--
ALTER TABLE `activities_presentiel`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT pour la table `answer`
--
ALTER TABLE `answer`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT pour la table `assigned_training`
--
ALTER TABLE `assigned_training`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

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
-- AUTO_INCREMENT pour la table `competency_cards`
--
ALTER TABLE `competency_cards`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `departments`
--
ALTER TABLE `departments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=611;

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=976;

--
-- AUTO_INCREMENT pour la table `job_training_selection`
--
ALTER TABLE `job_training_selection`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT pour la table `langs`
--
ALTER TABLE `langs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `library_video`
--
ALTER TABLE `library_video`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `library_video_history`
--
ALTER TABLE `library_video_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT pour la table `teams`
--
ALTER TABLE `teams`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT pour la table `track_record`
--
ALTER TABLE `track_record`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=73;

--
-- AUTO_INCREMENT pour la table `track_record_answer`
--
ALTER TABLE `track_record_answer`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=68;

--
-- AUTO_INCREMENT pour la table `trainers`
--
ALTER TABLE `trainers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `training`
--
ALTER TABLE `training`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=165;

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT pour la table `training_result`
--
ALTER TABLE `training_result`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `training_selection`
--
ALTER TABLE `training_selection`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT pour la table `users_roles`
--
ALTER TABLE `users_roles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT pour la table `user_groups`
--
ALTER TABLE `user_groups`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `user_reports`
--
ALTER TABLE `user_reports`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `user_report_tasks`
--
ALTER TABLE `user_report_tasks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `user_training`
--
ALTER TABLE `user_training`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=65;

--
-- AUTO_INCREMENT pour la table `user_training_group`
--
ALTER TABLE `user_training_group`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `user_training_modules`
--
ALTER TABLE `user_training_modules`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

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
-- Contraintes pour la table `competency_cards`
--
ALTER TABLE `competency_cards`
  ADD CONSTRAINT `competency_card_company_fk` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_users_user_id` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `fk_users_user_id_2` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`);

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
-- Contraintes pour la table `library_video`
--
ALTER TABLE `library_video`
  ADD CONSTRAINT `library_companies_fk` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `library_departments_fk` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE SET NULL ON UPDATE SET NULL,
  ADD CONSTRAINT `library_works_fk` FOREIGN KEY (`work_id`) REFERENCES `works` (`id`) ON DELETE SET NULL ON UPDATE SET NULL;

--
-- Contraintes pour la table `library_video_history`
--
ALTER TABLE `library_video_history`
  ADD CONSTRAINT `library_video_history_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `library_video_history_ibfk_2` FOREIGN KEY (`library_video_id`) REFERENCES `library_video` (`id`);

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
-- Contraintes pour la table `track_record`
--
ALTER TABLE `track_record`
  ADD CONSTRAINT `track_record_ibfk_1` FOREIGN KEY (`user_training_id`) REFERENCES `user_training` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `track_record_answer`
--
ALTER TABLE `track_record_answer`
  ADD CONSTRAINT `track_recordanswer_ibfk_1` FOREIGN KEY (`track_record_id`) REFERENCES `track_record` (`id`) ON DELETE CASCADE;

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
-- Contraintes pour la table `user_training_modules`
--
ALTER TABLE `user_training_modules`
  ADD CONSTRAINT `user_training_modules_ibfk_1` FOREIGN KEY (`user_training_id`) REFERENCES `user_training` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `user_training_modules_modules_module_id_fk_1` FOREIGN KEY (`module_id`) REFERENCES `modules` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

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
