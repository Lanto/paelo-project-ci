/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
DROP TABLE IF EXISTS `activities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `activities` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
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
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `assigned_training_id` (`assigned_training_id`),
  KEY `activity_presentiel_id` (`activity_presentiel_id`),
  CONSTRAINT `activities_ibfk_1` FOREIGN KEY (`assigned_training_id`) REFERENCES `assigned_training` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `activities_backup_20260922_1800`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `activities_backup_20260922_1800` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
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
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `assigned_training_id` (`assigned_training_id`),
  KEY `activity_presentiel_id` (`activity_presentiel_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `activities_presentiel`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `activities_presentiel` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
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
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_activities_assigned_trainings_fk` (`presentiel_id`),
  CONSTRAINT `fk_activities_assigned_trainings` FOREIGN KEY (`presentiel_id`) REFERENCES `presentiel` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `admin_view`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `admin_view` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) DEFAULT NULL,
  `column_name` varchar(64) NOT NULL,
  `full_name` varchar(64) NOT NULL,
  `visible` tinyint(1) NOT NULL DEFAULT 1,
  `visible_total` tinyint(4) NOT NULL DEFAULT 1,
  `visible_users` tinyint(4) NOT NULL DEFAULT 1,
  `visible_results` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `admin_view_companies_fk` (`company_id`),
  CONSTRAINT `admin_view_companies_fk` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `admin_view_training`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `admin_view_training` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) DEFAULT NULL,
  `column_name` varchar(64) NOT NULL,
  `full_name` varchar(64) NOT NULL,
  `visible_trainings` tinyint(4) NOT NULL DEFAULT 1,
  `visible_results` tinyint(4) NOT NULL DEFAULT 1,
  `visible_dashboard` tinyint(4) NOT NULL DEFAULT 1,
  `visible_folder` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `company_id` (`company_id`),
  CONSTRAINT `admin_view_training_ibfk_1` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `answer`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `answer` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `task_id` int(11) NOT NULL,
  `answer` text NOT NULL,
  `correct` tinyint(1) NOT NULL,
  `feedback` text DEFAULT NULL,
  `filename` varchar(255) DEFAULT NULL,
  `filepath` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `questions_id` (`id`),
  KEY `questions_id_2` (`id`),
  KEY `task_id_3` (`task_id`),
  CONSTRAINT `answer_ibfk_1` FOREIGN KEY (`task_id`) REFERENCES `tasks` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `api_clients`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `api_clients` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `company_id` int(11) DEFAULT NULL,
  `client_id` varchar(191) NOT NULL,
  `client_secret` varchar(191) NOT NULL,
  `scopes` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`scopes`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `api_clients_client_id_unique` (`client_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `assigned_training`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `assigned_training` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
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
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `company_id` (`company_id`),
  KEY `idx_at_company_user` (`company_id`,`user_id`),
  KEY `idx_at_training_id` (`training_id`),
  CONSTRAINT `assigned_training_ibfk_1` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `assigned_training_backup_20260615`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `assigned_training_backup_20260615` (
  `id` int(11) NOT NULL DEFAULT 0,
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
  `comments` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `result` int(11) NOT NULL DEFAULT 0,
  `status` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `training_passed` tinyint(4) NOT NULL,
  `user_training_id` int(11) DEFAULT NULL,
  `documents` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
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
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `azure_connections`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `azure_connections` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `company_id` bigint(20) unsigned NOT NULL,
  `client_id` varchar(191) NOT NULL,
  `client_secret` text NOT NULL,
  `tenant_id` varchar(191) NOT NULL,
  `redirect_uri` varchar(191) NOT NULL,
  `enabled` tinyint(1) NOT NULL DEFAULT 1,
  `enforce_email_uniqueness` tinyint(1) NOT NULL DEFAULT 0,
  `force_status_active` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `azure_connections_company_id_unique` (`company_id`),
  KEY `azure_connections_enabled_index` (`enabled`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `azure_email_domains`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `azure_email_domains` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `company_id` bigint(20) unsigned NOT NULL,
  `email_domain` varchar(191) NOT NULL COMMENT 'e.g., paelo.ca, nsc-fd.com',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `azure_email_domains_email_domain_unique` (`email_domain`),
  KEY `azure_email_domains_company_id_index` (`company_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `cat_name` varchar(60) NOT NULL,
  `cat_num` int(6) NOT NULL,
  `new_name` varchar(60) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `video_fr` varchar(255) DEFAULT NULL,
  `video_en` varchar(255) DEFAULT NULL,
  `video_es` varchar(255) DEFAULT NULL,
  `video_pt` varchar(255) DEFAULT NULL,
  `video_de` varchar(255) DEFAULT NULL,
  `code` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `categoryID` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `companies`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `companies` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `logo2` varchar(255) DEFAULT '',
  `license_type` int(11) NOT NULL DEFAULT 0,
  `max_users` int(11) NOT NULL DEFAULT 500,
  `interforce_api` tinyint(1) NOT NULL DEFAULT 0,
  `isovision_api` tinyint(1) NOT NULL DEFAULT 0,
  `api` tinyint(1) NOT NULL DEFAULT 0,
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
  `temporary_profil` tinyint(4) DEFAULT 0,
  `disabled` tinyint(4) DEFAULT 0,
  `approbation_process` tinyint(4) DEFAULT 0,
  `meeting_tile_visible` tinyint(1) NOT NULL DEFAULT 0,
  `inspection_tile_visible` int(11) NOT NULL DEFAULT 0,
  `auto_reassign_training` int(11) NOT NULL DEFAULT 0,
  `expiry_notify_user_ids` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`expiry_notify_user_ids`)),
  `code` varchar(20) DEFAULT NULL,
  `login_code` varchar(20) DEFAULT NULL,
  `custom_theme_colors` varchar(20) DEFAULT NULL,
  `is_admin_paid_training` tinyint(4) NOT NULL DEFAULT 0,
  `is_parent_company` tinyint(4) NOT NULL DEFAULT 0,
  `pdf_attestation` varchar(100) NOT NULL DEFAULT 'pdf.user-training-attestation',
  `pdf_certification` varchar(100) NOT NULL DEFAULT 'pdf.user-training-attestation',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `group_id` (`group_company_id`),
  CONSTRAINT `companies_ibfk_1` FOREIGN KEY (`group_company_id`) REFERENCES `group_company` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `competency`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `competency` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `prefix` varchar(100) NOT NULL,
  `company_id` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `competency` (`name`,`company_id`),
  KEY `competency_companies_fk` (`company_id`),
  CONSTRAINT `competency_companies_fk` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `competency_backup`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `competency_backup` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `prefix` varchar(100) NOT NULL,
  `company_id` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `competency` (`name`,`company_id`),
  KEY `competency_companies_fk` (`company_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `competency_cards`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `competency_cards` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `competency_name` varchar(255) NOT NULL,
  `training_service` varchar(255) NOT NULL,
  `curriculum` varchar(255) DEFAULT NULL,
  `approved` tinyint(4) DEFAULT NULL,
  `company_id` int(11) NOT NULL,
  `approved_by` int(11) DEFAULT NULL,
  `approvers` text DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `competency_card_company_fk` (`company_id`),
  KEY `fk_users_user_id` (`approved_by`),
  KEY `fk_users_user_id_2` (`created_by`),
  CONSTRAINT `competency_card_company_fk` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_users_user_id` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`),
  CONSTRAINT `fk_users_user_id_2` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `contents`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `contents` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) NOT NULL,
  `prefix` varchar(191) DEFAULT NULL,
  `department_id` int(11) DEFAULT NULL,
  `subdepartment_id` int(11) DEFAULT NULL,
  `work_id` int(11) DEFAULT NULL,
  `equipement_id` int(11) DEFAULT NULL,
  `details` text DEFAULT NULL,
  `content_type` enum('pdf','video') NOT NULL DEFAULT 'pdf',
  `file_path` varchar(191) DEFAULT NULL,
  `file_name` varchar(191) DEFAULT NULL,
  `file_size` bigint(20) DEFAULT NULL,
  `mime_type` varchar(191) DEFAULT NULL,
  `qr_code_path` varchar(191) DEFAULT NULL,
  `qr_code_url` varchar(191) DEFAULT NULL,
  `background_image_path` varchar(191) DEFAULT NULL,
  `access_token` varchar(64) DEFAULT NULL,
  `company_id` int(11) NOT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `contents_access_token_unique` (`access_token`),
  KEY `contents_company_id_is_active_index` (`company_id`),
  KEY `contents_company_id_content_type_index` (`company_id`,`content_type`),
  KEY `fk_contents_departments` (`department_id`),
  KEY `fk_contents_subdepartments` (`subdepartment_id`),
  KEY `fk_contents_works` (`work_id`),
  KEY `fk_contents_equipements` (`equipement_id`),
  KEY `fk_contents_companies` (`company_id`),
  KEY `fk_contents_created_by` (`created_by`),
  KEY `fk_contents_updated_by` (`updated_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `control_ways`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `control_ways` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `company_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_control_ways_company` (`company_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `departments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `departments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `company_id` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `departments` (`name`,`company_id`),
  KEY `departments_companies_fk` (`company_id`),
  CONSTRAINT `departments_companies_fk` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `device_icons`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `device_icons` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `icon` text DEFAULT NULL,
  `description_fr` text DEFAULT NULL,
  `description_en` text DEFAULT NULL,
  `company_id` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_device_icons_company` (`company_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `devices`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `devices` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `device_id` varchar(191) NOT NULL,
  `icon_id` int(11) DEFAULT NULL,
  `energy_id` int(11) DEFAULT NULL,
  `position_id` int(11) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `emplacement` varchar(191) NOT NULL,
  `instruction_id` int(11) DEFAULT NULL,
  `image` varchar(191) DEFAULT NULL,
  `need_lockpad` tinyint(1) NOT NULL DEFAULT 0,
  `mechanism_id` int(11) DEFAULT NULL,
  `position_decad_id` int(11) DEFAULT NULL,
  `company_id` int(11) NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_device_icons` (`icon_id`),
  KEY `fk_energy` (`energy_id`),
  KEY `fk_positions` (`position_id`),
  KEY `fk_instructions` (`instruction_id`),
  KEY `fk_mechanisms` (`mechanism_id`),
  KEY `fk_positions_decad` (`position_decad_id`),
  KEY `fk_devices_company` (`company_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `divisions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `divisions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `company_id` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE KEY `divisions` (`name`,`company_id`) USING BTREE,
  KEY `divisions_companies_fk` (`company_id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `employe_category`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `employe_category` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(2552) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `employer_document`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `employer_document` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `doc_id` int(11) NOT NULL,
  `employer_id` int(11) NOT NULL,
  `date` date NOT NULL,
  `validity` date NOT NULL,
  `proof` varchar(255) NOT NULL,
  `company_id` int(11) NOT NULL,
  `etablissement_id` int(11) NOT NULL,
  `is_approuved` tinyint(4) NOT NULL DEFAULT 0,
  `approved_by` text DEFAULT NULL,
  `approvers` text DEFAULT NULL,
  `creator_id` varchar(64) DEFAULT NULL,
  `is_notified` int(11) NOT NULL DEFAULT 0,
  `updated_at` date NOT NULL DEFAULT current_timestamp(),
  `created_at` date NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `company_id` (`company_id`),
  KEY `employer_id` (`employer_id`),
  KEY `etablissement_id` (`etablissement_id`),
  KEY `employer_document_ibfk_3` (`doc_id`),
  CONSTRAINT `employer_document_ibfk_1` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `employer_document_ibfk_2` FOREIGN KEY (`employer_id`) REFERENCES `employers` (`id`),
  CONSTRAINT `employer_document_ibfk_3` FOREIGN KEY (`doc_id`) REFERENCES `general_document` (`id`),
  CONSTRAINT `employer_document_ibfk_4` FOREIGN KEY (`etablissement_id`) REFERENCES `etablissement` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `employers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `employers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `company_id` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `employers` (`name`,`company_id`),
  KEY `employers_companies_fk` (`company_id`),
  CONSTRAINT `employers_companies_fk` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `energies`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `energies` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `label_fr` varchar(191) NOT NULL,
  `label_en` varchar(191) NOT NULL,
  `type` enum('ELECTRIQUE','MECANIQUE') NOT NULL,
  `company_id` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_energies_company` (`company_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `equipements`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `equipements` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `company_id` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `company_id` (`company_id`),
  CONSTRAINT `equipements_ibfk_1` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `etablissement`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `etablissement` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `doc_id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `is_valid` tinyint(4) NOT NULL,
  `updated_at` date NOT NULL DEFAULT current_timestamp(),
  `created_at` date NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `docID` (`doc_id`),
  KEY `companyID` (`company_id`),
  CONSTRAINT `etablissement_ibfk_1` FOREIGN KEY (`doc_id`) REFERENCES `general_document` (`id`),
  CONSTRAINT `etablissement_ibfk_2` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `evaluations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `evaluations` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `job_id` int(11) NOT NULL,
  `trainee_id` varchar(64) NOT NULL,
  `instructor_id` varchar(64) NOT NULL,
  `is_auto_evaluation` tinyint(1) NOT NULL DEFAULT 0,
  `trainee_submitted` tinyint(1) NOT NULL DEFAULT 0,
  `instructor_submitted` tinyint(1) NOT NULL DEFAULT 0,
  `completion_date` date DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `evaluations_jobs_fk` (`job_id`),
  KEY `evaluations_users_fk` (`trainee_id`),
  KEY `evaluations_users_inst_fk` (`instructor_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `external_training_folder`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `external_training_folder` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `description` text DEFAULT NULL,
  `filename` varchar(255) NOT NULL,
  `filetype` varchar(255) NOT NULL,
  `user_id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `company_id` (`company_id`),
  CONSTRAINT `external_training_folder_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `forbidden_routes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `forbidden_routes` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `route_name` varchar(191) NOT NULL,
  `role_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `form_field_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `form_field_types` (
  `id` int(11) NOT NULL DEFAULT 0,
  `name` varchar(50) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `form_fields`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `form_fields` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `form_id` int(11) NOT NULL,
  `field` varchar(255) NOT NULL,
  `type` int(11) NOT NULL,
  `content` varchar(2048) DEFAULT NULL,
  `order` int(11) NOT NULL,
  `required` tinyint(4) DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `rows_number` int(11) DEFAULT NULL,
  `image_position` varchar(10) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `forms_form_id_fk` (`form_id`),
  CONSTRAINT `form_fields_ibfk_1` FOREIGN KEY (`form_id`) REFERENCES `forms` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `form_images`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `form_images` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `form_id` bigint(20) unsigned NOT NULL,
  `image_path` varchar(191) NOT NULL,
  `order` int(10) unsigned NOT NULL DEFAULT 1,
  `margin_top` int(11) NOT NULL DEFAULT 0,
  `margin_right` int(11) NOT NULL DEFAULT 0,
  `margin_bottom` int(11) NOT NULL DEFAULT 0,
  `margin_left` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `form_images_form_id_foreign` (`form_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `forms`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `forms` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `category_id` int(11) NOT NULL,
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `presentiel` tinyint(4) NOT NULL DEFAULT 0,
  `training_id` int(11) NOT NULL DEFAULT 0,
  `is_archived` tinyint(4) NOT NULL DEFAULT 0,
  `contractor_assign` tinyint(4) NOT NULL DEFAULT 0,
  `is_supervisor` tinyint(4) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_meeting` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `forms_employers_fk` (`company_id`),
  KEY `category_id` (`category_id`),
  KEY `training_id` (`training_id`),
  CONSTRAINT `forms_employers_fk` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `forms_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `general_document`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `general_document` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `company_id` int(11) NOT NULL,
  `is_valid` tinyint(4) NOT NULL DEFAULT 0,
  `created_at` date NOT NULL DEFAULT current_timestamp(),
  `updated_at` date NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `group_company`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `group_company` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `company_id` int(11) DEFAULT NULL,
  `parent_company_id` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `groups`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `groups` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `groups` (`name`,`company_id`),
  KEY `groups_companies_fk` (`company_id`),
  CONSTRAINT `groups_companies_fk` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `guide`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `guide` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `label` varchar(255) NOT NULL,
  `filename` varchar(255) DEFAULT NULL,
  `filepath` varchar(255) DEFAULT NULL,
  `description` varchar(255) NOT NULL,
  `videoname` varchar(255) DEFAULT NULL,
  `photoname` varchar(255) DEFAULT NULL,
  `url` varchar(255) NOT NULL,
  `role_id` int(11) NOT NULL,
  `authorized_role` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `inspection_components`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `inspection_components` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `component_name` varchar(191) NOT NULL,
  `location_id` bigint(20) unsigned NOT NULL,
  `position` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `inspection_components_location_id_position_index` (`location_id`,`position`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `inspection_details`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `inspection_details` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `details_name` varchar(191) NOT NULL,
  `component_id` bigint(20) unsigned NOT NULL,
  `position` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `inspection_details_component_id_position_index` (`component_id`,`position`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `inspection_levels`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `inspection_levels` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `inspection_id` bigint(20) unsigned DEFAULT NULL,
  `level_name` varchar(191) NOT NULL,
  `position` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `inspection_levels_inspection_id_position_index` (`inspection_id`,`position`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `inspection_locations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `inspection_locations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `location_name` varchar(191) NOT NULL,
  `level_id` bigint(20) unsigned NOT NULL,
  `position` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `inspection_locations_level_id_position_index` (`level_id`,`position`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `inspection_non_conformities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `inspection_non_conformities` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `inspection_detail_id` bigint(20) unsigned NOT NULL,
  `user_inspection_id` bigint(20) unsigned DEFAULT NULL,
  `description` text DEFAULT NULL,
  `observation_date` date DEFAULT NULL,
  `deadline_date` date DEFAULT NULL,
  `responsible_id` bigint(20) unsigned DEFAULT NULL,
  `level_name` varchar(191) DEFAULT NULL,
  `location_name` varchar(191) DEFAULT NULL,
  `component_name` varchar(191) DEFAULT NULL,
  `detail_name` varchar(191) DEFAULT NULL,
  `non_conform_image` varchar(191) DEFAULT NULL,
  `resolved_image` varchar(191) DEFAULT NULL,
  `resolved_by_id` bigint(20) unsigned DEFAULT NULL,
  `resolution_date` date DEFAULT NULL,
  `resolved` tinyint(1) NOT NULL DEFAULT 0,
  `resolution_comments` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `inspection_non_conformities_inspection_detail_id_foreign` (`inspection_detail_id`),
  KEY `inspection_non_conformities_responsible_id_foreign` (`responsible_id`),
  KEY `inspection_non_conformities_resolved_by_id_foreign` (`resolved_by_id`),
  KEY `inspection_non_conformities_user_inspection_id_foreign` (`user_inspection_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `inspections`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `inspections` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `inspection_name` varchar(191) NOT NULL,
  `company_id` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `inspections_company_id_foreign` (`company_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `instructions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `instructions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `label_fr` varchar(191) NOT NULL,
  `label_en` varchar(191) NOT NULL,
  `company_id` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_instructions_company` (`company_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `instructors`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `instructors` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_training_id` int(11) NOT NULL,
  `user_id` varchar(64) NOT NULL,
  `prime` tinyint(1) DEFAULT 0,
  `fname` varchar(60) NOT NULL,
  `lname` varchar(60) NOT NULL,
  `updated_at` date DEFAULT NULL,
  `created_at` date DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `itinerary_job_snapshot`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `itinerary_job_snapshot` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `company_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `job_training_group_id` bigint(20) unsigned NOT NULL,
  `item_type` varchar(20) NOT NULL,
  `item_id` bigint(20) unsigned NOT NULL,
  `assigned_training_id` bigint(20) unsigned DEFAULT NULL,
  `user_training_id` bigint(20) unsigned DEFAULT NULL,
  `user_training_job_id` bigint(20) unsigned DEFAULT NULL,
  `uid` varchar(50) DEFAULT NULL,
  `lname` varchar(100) DEFAULT NULL,
  `fname` varchar(100) DEFAULT NULL,
  `username` varchar(100) DEFAULT NULL,
  `person_id` varchar(50) DEFAULT NULL,
  `email` varchar(190) DEFAULT NULL,
  `email2` varchar(190) DEFAULT NULL,
  `user_status` int(11) DEFAULT NULL,
  `user_status_label` varchar(30) DEFAULT NULL,
  `role_id` bigint(20) unsigned DEFAULT NULL,
  `role_name` varchar(100) DEFAULT NULL,
  `department_id` bigint(20) unsigned DEFAULT NULL,
  `department_name` varchar(150) DEFAULT NULL,
  `subdepartment_id` bigint(20) unsigned DEFAULT NULL,
  `subdepartment_name` varchar(150) DEFAULT NULL,
  `employer_id` bigint(20) unsigned DEFAULT NULL,
  `employer_name` varchar(150) DEFAULT NULL,
  `location_id` bigint(20) unsigned DEFAULT NULL,
  `location_name` varchar(150) DEFAULT NULL,
  `team_id` bigint(20) unsigned DEFAULT NULL,
  `team_name` varchar(150) DEFAULT NULL,
  `employe_category_id` bigint(20) unsigned DEFAULT NULL,
  `employe_category_name` varchar(150) DEFAULT NULL,
  `section_id` bigint(20) unsigned DEFAULT NULL,
  `section_name` varchar(150) DEFAULT NULL,
  `work_id` bigint(20) unsigned DEFAULT NULL,
  `work_name` varchar(150) DEFAULT NULL,
  `subjob_id` bigint(20) unsigned DEFAULT NULL,
  `subjob_name` varchar(150) DEFAULT NULL,
  `job_family_id` bigint(20) unsigned DEFAULT NULL,
  `job_family_name` varchar(150) DEFAULT NULL,
  `place_of_birth_id` bigint(20) unsigned DEFAULT NULL,
  `place_of_birth_name` varchar(150) DEFAULT NULL,
  `job_status` int(11) DEFAULT NULL,
  `job_status_name` varchar(150) DEFAULT NULL,
  `supervisor_ids` varchar(255) DEFAULT NULL,
  `supervisor_names` varchar(500) DEFAULT NULL,
  `sex` varchar(10) DEFAULT NULL,
  `minority` tinyint(4) DEFAULT NULL,
  `is_procedure_resp` tinyint(4) DEFAULT NULL,
  `is_lockout_resp` tinyint(4) DEFAULT NULL,
  `lang` varchar(10) DEFAULT NULL,
  `datestart` date DEFAULT NULL,
  `datestop` date DEFAULT NULL,
  `dateofbirth` date DEFAULT NULL,
  `seniority_date` date DEFAULT NULL,
  `nas` varchar(50) DEFAULT NULL,
  `port_attach_id` bigint(20) unsigned DEFAULT NULL,
  `port_attach_name` varchar(150) DEFAULT NULL,
  `itinerary_prefix` varchar(50) DEFAULT NULL,
  `itinerary_name` varchar(190) DEFAULT NULL,
  `itinerary_description` text DEFAULT NULL,
  `itinerary_assigned_at` date DEFAULT NULL,
  `itinerary_completed` tinyint(4) NOT NULL DEFAULT 0,
  `item_prefix` varchar(50) DEFAULT NULL,
  `item_name` varchar(255) DEFAULT NULL,
  `category_id` bigint(20) unsigned DEFAULT NULL,
  `category_name` varchar(150) DEFAULT NULL,
  `platform_id` bigint(20) unsigned DEFAULT NULL,
  `platform_name` varchar(100) DEFAULT NULL,
  `type_id` varchar(30) DEFAULT NULL,
  `progress_percent` decimal(5,2) DEFAULT NULL,
  `progress_color` varchar(20) DEFAULT NULL,
  `is_assigned` tinyint(4) NOT NULL DEFAULT 0,
  `is_valid` tinyint(4) DEFAULT NULL,
  `assigned_date` date DEFAULT NULL,
  `due_date` date DEFAULT NULL,
  `completion_date` date DEFAULT NULL,
  `refresh_date` date DEFAULT NULL,
  `snapshot_at` datetime NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_snapshot_line` (`company_id`,`user_id`,`job_training_group_id`,`item_type`,`item_id`),
  KEY `idx_snapshot_company` (`company_id`),
  KEY `idx_snapshot_user` (`user_id`),
  KEY `idx_snapshot_itinerary` (`job_training_group_id`),
  KEY `idx_snapshot_role` (`role_id`),
  KEY `idx_snapshot_department` (`department_id`),
  KEY `idx_snapshot_work` (`work_id`),
  KEY `idx_snapshot_uid` (`uid`),
  KEY `idx_snapshot_at` (`snapshot_at`),
  KEY `idx_snapshot_item` (`item_type`,`item_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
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
  `finished_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `job_training_group`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_training_group` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(64) NOT NULL,
  `description` text DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `prefix` varchar(255) DEFAULT NULL,
  `contractor_assign` tinyint(1) NOT NULL DEFAULT 0,
  `under_revision` tinyint(4) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `job_training_group` (`name`,`company_id`),
  KEY `job_group_name` (`name`),
  KEY `job_training_group_companies_fk` (`company_id`),
  CONSTRAINT `job_training_group_companies_fk` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `job_training_group_competency`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_training_group_competency` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `job_training_group_id` int(10) unsigned NOT NULL,
  `competency_id` int(10) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `job_training_group_competency_unique` (`job_training_group_id`,`competency_id`),
  KEY `jtgc_competency_fk` (`competency_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `job_training_selection`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_training_selection` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `job_training_group_id` int(11) NOT NULL,
  `training_id` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `job_training_group_id` (`job_training_group_id`),
  KEY `job_training_selection_training_id` (`training_id`),
  KEY `idx_jts_training_jtg` (`training_id`,`job_training_group_id`),
  CONSTRAINT `job_training_selection_ibfk_1` FOREIGN KEY (`job_training_group_id`) REFERENCES `job_training_group` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `job_training_selection_training_id` FOREIGN KEY (`training_id`) REFERENCES `training` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) unsigned NOT NULL,
  `reserved_at` int(10) unsigned DEFAULT NULL,
  `available_at` int(10) unsigned NOT NULL,
  `created_at` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `jobs_family`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs_family` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `company_id` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE KEY `functions` (`name`,`company_id`) USING BTREE,
  KEY `job_family_companies_fk` (`company_id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='job family';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `langs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `langs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `code` varchar(2) NOT NULL,
  `name` varchar(20) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `library_video`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `library_video` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `company_id` int(11) NOT NULL,
  `department_id` int(11) DEFAULT NULL,
  `work_id` int(11) DEFAULT NULL,
  `date_creation` date DEFAULT NULL,
  `filename` varchar(512) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `filetype` varchar(20) DEFAULT NULL,
  `url` varchar(512) DEFAULT NULL,
  `display_order` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `library_companies_fk` (`company_id`),
  KEY `library_departments_fk` (`department_id`),
  KEY `library_works_fk` (`work_id`),
  CONSTRAINT `library_companies_fk` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `library_departments_fk` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE SET NULL ON UPDATE SET NULL,
  CONSTRAINT `library_works_fk` FOREIGN KEY (`work_id`) REFERENCES `works` (`id`) ON DELETE SET NULL ON UPDATE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `library_video_history`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `library_video_history` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `library_video_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `start_time` int(11) DEFAULT NULL,
  `stop_time` int(11) DEFAULT NULL,
  `date` date NOT NULL,
  `duration` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `library_video_id` (`library_video_id`),
  CONSTRAINT `library_video_history_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  CONSTRAINT `library_video_history_ibfk_2` FOREIGN KEY (`library_video_id`) REFERENCES `library_video` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `live_readings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `live_readings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) NOT NULL,
  `training_id` int(11) NOT NULL,
  `date` date NOT NULL,
  `trainees` mediumtext NOT NULL DEFAULT 'a:0:{}',
  `trainer_id` int(11) DEFAULT NULL,
  `completed` tinyint(1) NOT NULL DEFAULT 0,
  `duration` int(11) NOT NULL DEFAULT 0,
  `queue` int(11) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_training_training_id` (`training_id`),
  CONSTRAINT `fk_training_training_id` FOREIGN KEY (`training_id`) REFERENCES `training` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `locations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `locations` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `company_id` int(11) DEFAULT NULL,
  `code` varchar(32) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `locations` (`name`,`company_id`),
  KEY `locations_companies_fk` (`company_id`),
  CONSTRAINT `locations_companies_fk` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `lockout_history`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `lockout_history` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `action` varchar(191) NOT NULL,
  `object` varchar(191) DEFAULT NULL,
  `reference_id` bigint(20) unsigned DEFAULT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp(),
  `comment` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `lockout_history_user_id_action_index` (`user_id`,`action`),
  KEY `lockout_history_object_reference_id_index` (`object`,`reference_id`),
  KEY `lockout_history_date_index` (`date`),
  KEY `lockout_history_action_index` (`action`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `lockout_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `lockout_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `lockout_id` bigint(20) unsigned NOT NULL,
  `itemable_type` varchar(191) NOT NULL,
  `itemable_id` bigint(20) unsigned NOT NULL,
  `order` int(11) NOT NULL DEFAULT 1,
  `position_operation_id` bigint(20) unsigned DEFAULT NULL,
  `position_cad_id` bigint(20) unsigned DEFAULT NULL,
  `instruction_id` bigint(20) unsigned DEFAULT NULL,
  `mechanism_id` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `lockout_items_lockout_id_foreign` (`lockout_id`),
  KEY `lockout_items_itemable_type_itemable_id_index` (`itemable_type`,`itemable_id`),
  KEY `lockout_items_position_operation_id_foreign` (`position_operation_id`),
  KEY `lockout_items_position_cad_id_foreign` (`position_cad_id`),
  KEY `lockout_items_instruction_id_foreign` (`instruction_id`),
  KEY `lockout_items_mechanism_id_foreign` (`mechanism_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `lockout_note_verification`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `lockout_note_verification` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `lockout_id` bigint(20) unsigned NOT NULL,
  `note` text NOT NULL,
  `date` timestamp NULL DEFAULT NULL,
  `state` int(11) NOT NULL DEFAULT 0,
  `user` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `lockout_note_verification_lockout_id_index` (`lockout_id`),
  KEY `lockout_note_verification_state_index` (`state`),
  KEY `lockout_note_verification_date_index` (`date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `lockout_verifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `lockout_verifications` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `lockout_id` bigint(20) unsigned NOT NULL,
  `user_id` varchar(64) NOT NULL,
  `date_verified` timestamp NULL DEFAULT NULL,
  `comment_delete` text DEFAULT NULL,
  `is_deleted` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `lockout_verifications_user_id_foreign` (`user_id`),
  KEY `lockout_verifications_lockout_id_user_id_index` (`lockout_id`,`user_id`),
  KEY `lockout_verifications_is_deleted_index` (`is_deleted`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `lockouts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `lockouts` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `equipment_id` varchar(191) NOT NULL,
  `equipment_description` varchar(191) DEFAULT NULL,
  `equipment_image` varchar(191) DEFAULT NULL,
  `code` varchar(191) DEFAULT NULL,
  `version` varchar(191) DEFAULT NULL,
  `equipment_location` varchar(191) DEFAULT NULL,
  `title` varchar(191) DEFAULT NULL,
  `status` enum('draft','writed','verified','approved','in_verification') NOT NULL DEFAULT 'draft',
  `location_id` int(11) DEFAULT NULL,
  `department_id` int(11) NOT NULL,
  `sub_department_id` int(11) NOT NULL,
  `created_by` int(11) NOT NULL,
  `approved_by` int(11) DEFAULT NULL,
  `approved_at` datetime DEFAULT NULL,
  `is_approved` tinyint(1) NOT NULL DEFAULT 0,
  `affected_at` datetime DEFAULT NULL,
  `company_id` int(11) NOT NULL,
  `linked_lockout_id` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_lockouts_locations` (`location_id`),
  KEY `fk_lockouts_departments` (`department_id`),
  KEY `fk_lockouts_sub_departments` (`sub_department_id`),
  KEY `fk_lockouts_users_created_by` (`created_by`),
  KEY `fk_lockouts_users_approved_by` (`approved_by`),
  KEY `fk_lockouts_companies` (`company_id`),
  KEY `lockouts_linked_lockout_id_foreign` (`linked_lockout_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `lockouts_notes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `lockouts_notes` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order` int(11) NOT NULL DEFAULT 1,
  `lockout_id` int(11) NOT NULL,
  `note_id` int(11) NOT NULL,
  `type` enum('PREPA','DECAD') NOT NULL DEFAULT 'PREPA',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_lockouts_notes_lockouts` (`lockout_id`),
  KEY `fk_lockouts_notes_notes` (`note_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `lockouts_trades`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `lockouts_trades` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order` int(11) NOT NULL DEFAULT 1,
  `lockout_id` int(11) NOT NULL,
  `trade_id` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_lockouts_trades_lockouts` (`lockout_id`),
  KEY `fk_lockouts_trades_trades` (`trade_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `logs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `company_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `activity_type` int(11) NOT NULL,
  `time` timestamp NOT NULL DEFAULT current_timestamp(),
  `comment` text DEFAULT NULL,
  `object_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `logs_company_id_time_index` (`company_id`,`time`),
  KEY `logs_user_id_time_index` (`user_id`,`time`),
  KEY `logs_activity_type_index` (`activity_type`),
  KEY `object_id` (`object_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `matricule`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `matricule` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) DEFAULT NULL,
  `counter` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `mechanisms`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `mechanisms` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `type` varchar(191) NOT NULL,
  `icon` text NOT NULL,
  `company_id` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_mechanisms_companies` (`company_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `meeting_activities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `meeting_activities` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `meeting_activity_name` varchar(191) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `meeting_report_theme`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `meeting_report_theme` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `meeting_report_id` bigint(20) unsigned NOT NULL,
  `meeting_theme_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `meeting_report_theme_meeting_report_id_meeting_theme_id_unique` (`meeting_report_id`,`meeting_theme_id`),
  KEY `meeting_report_theme_meeting_theme_id_foreign` (`meeting_theme_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `meeting_report_user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `meeting_report_user` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `meeting_report_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `meeting_report_user_meeting_report_id_user_id_unique` (`meeting_report_id`,`user_id`),
  KEY `meeting_report_user_user_id_foreign` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `meeting_reports`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `meeting_reports` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `meeting_id` bigint(20) unsigned NOT NULL,
  `meeting_activity_id` bigint(20) unsigned NOT NULL,
  `meeting_date` date NOT NULL,
  `duration_minutes` int(10) unsigned NOT NULL DEFAULT 0,
  `attachment_path` varchar(191) DEFAULT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `is_archived` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `meeting_reports_meeting_id_foreign` (`meeting_id`),
  KEY `meeting_reports_meeting_activity_id_foreign` (`meeting_activity_id`),
  KEY `meeting_reports_created_by_foreign` (`created_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `meeting_themes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `meeting_themes` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `theme` varchar(191) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `meetings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `meetings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `meeting_name` varchar(191) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `menus`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `menus` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `menu_level1` varchar(50) DEFAULT NULL,
  `menu_level2` varchar(50) DEFAULT NULL,
  `menu_level3` varchar(50) DEFAULT NULL,
  `position` enum('LEFT','TOP') NOT NULL DEFAULT 'LEFT',
  `number` tinyint(4) NOT NULL DEFAULT 0,
  `icon` varchar(50) DEFAULT NULL,
  `link` varchar(255) DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `menus_20241024`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `menus_20241024` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `menu_level1` varchar(50) DEFAULT NULL,
  `menu_level2` varchar(50) DEFAULT NULL,
  `menu_level3` varchar(50) DEFAULT NULL,
  `position` enum('LEFT','TOP') NOT NULL DEFAULT 'LEFT',
  `number` tinyint(4) NOT NULL DEFAULT 0,
  `icon` varchar(50) DEFAULT NULL,
  `link` varchar(255) DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `menus_access`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `menus_access` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `super_trainer` varchar(10) DEFAULT NULL,
  `trainer` varchar(10) DEFAULT NULL,
  `supervisor` varchar(10) DEFAULT NULL,
  `contractor_responsible` varchar(10) DEFAULT NULL,
  `instructor` varchar(10) DEFAULT NULL,
  `trainee` varchar(10) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `modules`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `modules` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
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
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_archived` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `module_id` (`id`),
  KEY `category_id` (`category_id`),
  KEY `modules_companies_fk` (`company_id`),
  CONSTRAINT `modules_companies_fk` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `nomadis_staging`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `nomadis_staging` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `matricule_id` varchar(255) NOT NULL,
  `fname` varchar(255) NOT NULL,
  `lname` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `email2` varchar(255) DEFAULT NULL,
  `birthdate` date DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `notes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `notes` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `label_fr` text NOT NULL,
  `label_en` text NOT NULL,
  `image` varchar(191) DEFAULT NULL,
  `company_id` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_notes_companies` (`company_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `notifications` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` varchar(64) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `employer_id` int(11) NOT NULL DEFAULT 0,
  `department_id` int(11) NOT NULL DEFAULT 0,
  `training_id` int(11) NOT NULL,
  `notify_on` int(11) NOT NULL,
  `attachments` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `parkings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `parkings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `company_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_parkings_company` (`company_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `permissions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `description` varchar(100) NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `permits`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `permits` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `company_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_permits_company` (`company_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `personal_access_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(191) NOT NULL,
  `tokenable_id` bigint(20) unsigned NOT NULL,
  `name` text NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  KEY `personal_access_tokens_expires_at_index` (`expires_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `place_of_birth`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `place_of_birth` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `platforms`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `platforms` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `port_attach`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `port_attach` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `port_name` varchar(255) NOT NULL,
  `company_id` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `positions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `positions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `label_fr` varchar(191) NOT NULL,
  `label_en` varchar(191) NOT NULL,
  `company_id` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_positions_company` (`company_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `presentiel`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `presentiel` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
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
  `show_to_calendar` tinyint(4) DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_presentiel_company_company_id` (`company_id`),
  KEY `fk_presentiel_trainings_training_id` (`training_id`),
  CONSTRAINT `fk_presentiel_company_company_id` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_presentiel_trainings_training_id` FOREIGN KEY (`training_id`) REFERENCES `training` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `purchase_history`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `purchase_history` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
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
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_purchasehistory_companies_company_id` (`company_id`),
  KEY `fk_purchasehistory_users_user_id` (`user_id`),
  KEY `fk_purchasehistory_trainings_training_id` (`training_id`),
  CONSTRAINT `fk_purchasehistory_companies_company_id` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_purchasehistory_trainings_training_id` FOREIGN KEY (`training_id`) REFERENCES `training` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_purchasehistory_users_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `r_lists`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `r_lists` (
  `id` varchar(50) DEFAULT NULL,
  `name` varchar(50) DEFAULT NULL,
  `type` varchar(50) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  UNIQUE KEY `id` (`id`,`type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `report_entries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `report_entries` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `module` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `module_note` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `task` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `order` int(11) NOT NULL,
  `reference` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `report_id` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `report_id` (`report_id`),
  CONSTRAINT `report_entries_ibfk_1` FOREIGN KEY (`report_id`) REFERENCES `reports` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `report_v2_configs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `report_v2_configs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `company_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `name` varchar(191) NOT NULL,
  `mode` varchar(191) NOT NULL DEFAULT 'instant',
  `recipient` varchar(191) DEFAULT NULL,
  `frequency` varchar(191) DEFAULT NULL,
  `delivery_day` varchar(191) DEFAULT NULL,
  `format` varchar(191) NOT NULL DEFAULT 'pdf_csv',
  `period_mode` varchar(191) NOT NULL DEFAULT 'previous',
  `cumulative_start` date DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 0,
  `next_run_at` timestamp NULL DEFAULT NULL,
  `last_run_at` timestamp NULL DEFAULT NULL,
  `params` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`params`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `reports`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `reports` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `is_archived` tinyint(4) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `company_id` (`company_id`),
  CONSTRAINT `reports_ibfk_1` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `risks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `risks` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `company_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_risks_company` (`company_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `roles` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `roles_menus`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `roles_menus` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `role_id` int(11) NOT NULL,
  `menu_id` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `role_id_2` (`role_id`,`menu_id`),
  KEY `menu_id` (`menu_id`),
  KEY `role_id` (`role_id`),
  CONSTRAINT `roles_menus_ibfk_1` FOREIGN KEY (`menu_id`) REFERENCES `menus` (`id`),
  CONSTRAINT `roles_menus_ibfk_2` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `roles_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `roles_permissions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `role_id` int(11) NOT NULL,
  `permission_id` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `role_id_2` (`role_id`,`permission_id`),
  KEY `permission_id` (`permission_id`),
  KEY `role_id` (`role_id`),
  CONSTRAINT `roles_permissions_ibfk_1` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`),
  CONSTRAINT `roles_permissions_ibfk_2` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `roles_routes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `roles_routes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `role_id` int(11) DEFAULT NULL,
  `route_id` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `role_id` (`role_id`),
  KEY `route_id` (`route_id`),
  CONSTRAINT `roles_routes_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`),
  CONSTRAINT `roles_routes_ibfk_2` FOREIGN KEY (`route_id`) REFERENCES `routes` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `routes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `routes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(150) DEFAULT NULL,
  `method` varchar(30) DEFAULT NULL,
  `uri` varchar(255) DEFAULT NULL,
  `action` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`),
  UNIQUE KEY `name_2` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_AUTO_VALUE_ON_ZERO' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER `routes_before_insert` BEFORE INSERT ON `routes` FOR EACH ROW BEGIN

	IF LEFT(NEW.uri, 1) != '/' THEN
    	SET NEW.uri = CONCAT('/', NEW.uri);
	END IF;
    
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
DROP TABLE IF EXISTS `rules`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `rules` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `company_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_rules_company` (`company_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `sections`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sections` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `company_id` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `functions` (`name`,`company_id`),
  KEY `jobs_companies_fk` (`company_id`),
  CONSTRAINT `fk_sections_company_company_id` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) DEFAULT NULL,
  `paginate` int(11) NOT NULL DEFAULT 15,
  `table_div_class` varchar(50) DEFAULT NULL,
  `table_class` varchar(50) DEFAULT NULL,
  `table_thead_class` varchar(50) DEFAULT NULL,
  `table_tbody_class` varchar(50) NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `signers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `signers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `attestation` varchar(64) DEFAULT NULL,
  `certification` varchar(64) DEFAULT NULL,
  `company_id` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `signers_companies_fk` (`company_id`),
  CONSTRAINT `signers_companies_fk` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `strainer_operators`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `strainer_operators` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) NOT NULL,
  `email` varchar(191) NOT NULL,
  `code_hash` varchar(191) DEFAULT NULL,
  `code_expires_at` timestamp NULL DEFAULT NULL,
  `must_change_code` tinyint(1) NOT NULL DEFAULT 1,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `is_admin` tinyint(1) NOT NULL DEFAULT 0,
  `failed_attempts` tinyint(3) unsigned NOT NULL DEFAULT 0,
  `locked_until` timestamp NULL DEFAULT NULL,
  `last_authenticated_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `strainer_operators_email_unique` (`email`),
  KEY `strainer_operators_email_index` (`email`),
  KEY `strainer_operators_is_active_index` (`is_active`),
  KEY `strainer_operators_is_admin_index` (`is_admin`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `sub_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sub_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) NOT NULL,
  `company_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `sub_jobs_company_id_foreign` (`company_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `subdepartments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `subdepartments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `company_id` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `subdepartments` (`name`,`company_id`),
  KEY `subdepartments_companies_fk` (`company_id`),
  CONSTRAINT `subdepartments_companies_fk` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `subjobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `subjobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) NOT NULL,
  `company_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `supervisors`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `supervisors` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_training_id` int(11) NOT NULL,
  `user_id` varchar(64) NOT NULL,
  `prime` tinyint(4) DEFAULT 0,
  `fname` varchar(60) NOT NULL,
  `lname` varchar(60) NOT NULL,
  `updated_at` date DEFAULT NULL,
  `created_at` date DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `id` (`id`),
  KEY `user_training_id` (`user_training_id`),
  KEY `user_id` (`user_id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `tasks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tasks` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `data_path` text DEFAULT NULL,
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
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `task_id` (`id`),
  KEY `module_id` (`module_id`),
  CONSTRAINT `tasks_ibfk_1` FOREIGN KEY (`module_id`) REFERENCES `modules` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `teams`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `teams` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `time_banks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `time_banks` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `company_id` int(11) NOT NULL,
  `time_bank_group_id` bigint(20) unsigned DEFAULT NULL,
  `name` varchar(191) NOT NULL,
  `state` tinyint(4) NOT NULL DEFAULT 0,
  `estimated` int(11) NOT NULL DEFAULT 0,
  `spent` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `time_banks_company_id_foreign` (`company_id`),
  KEY `time_banks_time_bank_group_id_foreign` (`time_bank_group_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `time_banks_groups`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `time_banks_groups` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `company_id` int(11) NOT NULL,
  `name` varchar(191) NOT NULL,
  `description` text DEFAULT NULL,
  `global` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `time_banks_groups_company_id_foreign` (`company_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `tools`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tools` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `company_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_tools_company` (`company_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `track_record`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `track_record` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_training_id` int(11) NOT NULL,
  `module_id` int(11) NOT NULL,
  `module_order` int(11) NOT NULL,
  `module_name` varchar(180) NOT NULL,
  `task_id` int(11) NOT NULL,
  `task_order` int(11) NOT NULL,
  `task_title` varchar(255) NOT NULL,
  `task_data_path` text NOT NULL,
  `data_type` varchar(5) NOT NULL,
  `trainee` tinyint(1) DEFAULT NULL,
  `instructor` tinyint(1) DEFAULT NULL,
  `instructor_id` int(11) DEFAULT NULL,
  `supervisor` tinyint(1) DEFAULT NULL,
  `supervisor_id` int(11) DEFAULT NULL,
  `question` text DEFAULT NULL,
  `answer` varchar(255) DEFAULT NULL,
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
  `xapi_statements` longtext DEFAULT NULL,
  `xapi_standard` varchar(191) NOT NULL DEFAULT 'SCORM',
  `xapi_actor_id` varchar(191) DEFAULT NULL,
  `xapi_last_activity` timestamp NULL DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `track_record_id_2` (`id`),
  KEY `track_record_id` (`id`),
  KEY `task_id` (`module_order`),
  KEY `track_record_id_3` (`id`),
  KEY `task_id_2` (`task_order`),
  KEY `user_training_id` (`user_training_id`),
  KEY `module_id` (`module_order`),
  CONSTRAINT `track_record_ibfk_1` FOREIGN KEY (`user_training_id`) REFERENCES `user_training` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `track_record_answer`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `track_record_answer` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `track_record_id` int(11) NOT NULL,
  `answer` text NOT NULL,
  `correct` tinyint(1) NOT NULL,
  `feedback` text DEFAULT NULL,
  `filename` varchar(255) DEFAULT NULL,
  `filepath` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `track_record_questions_id` (`id`),
  KEY `track_record_questions_id_2` (`id`),
  KEY `track_record_id` (`track_record_id`),
  CONSTRAINT `track_recordanswer_ibfk_1` FOREIGN KEY (`track_record_id`) REFERENCES `track_record` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `trades`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `trades` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(191) NOT NULL,
  `details` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `company_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_trades_company` (`company_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `trainers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `trainers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `name` varchar(64) NOT NULL DEFAULT '',
  `lname` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `fname` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `username` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `company_id` int(11) NOT NULL,
  `training_institution` varchar(255) NOT NULL DEFAULT '',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `trainers_users_fk` (`user_id`),
  KEY `trainers_companies_fk` (`company_id`),
  CONSTRAINT `trainers_companies_fk` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `training`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `training` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(180) NOT NULL,
  `category_id` int(11) NOT NULL,
  `prefix` varchar(50) DEFAULT NULL,
  `rev` varchar(16) DEFAULT NULL,
  `course_id` int(11) DEFAULT NULL,
  `department_id` int(11) NOT NULL DEFAULT 0,
  `section_id` bigint(20) unsigned DEFAULT NULL,
  `work_id` bigint(20) unsigned DEFAULT NULL,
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
  `following_training_id` int(11) NOT NULL DEFAULT 0,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `signer_id` int(11) NOT NULL DEFAULT 0,
  `creator_id` int(11) NOT NULL,
  `major_update` tinyint(1) NOT NULL DEFAULT 0,
  `is_archived` tinyint(4) NOT NULL DEFAULT 0,
  `signature_required` tinyint(4) NOT NULL DEFAULT 0,
  `exam_locked` tinyint(4) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `training` (`name`,`company_id`,`platform_id`) USING BTREE,
  KEY `training_subject_id` (`id`),
  KEY `caegory_id` (`category_id`),
  KEY `trainings_companies_fk` (`company_id`),
  KEY `trainings_platform_fk` (`platform_id`),
  KEY `equipement_id` (`equipement_id`) USING BTREE,
  KEY `signer_id` (`signer_id`),
  KEY `department_id` (`department_id`),
  KEY `subdepartment_id` (`subdepartment_id`),
  KEY `location_id` (`location_id`),
  KEY `training_category_id` (`training_category_id`),
  KEY `form_id` (`form_id`),
  KEY `training_level_id` (`training_level_id`),
  KEY `creator_id` (`creator_id`),
  CONSTRAINT `training_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  CONSTRAINT `trainings_companies_fk` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `training_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `training_categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `company_id` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `training_categories_companies_fk` (`company_id`),
  CONSTRAINT `training_categories_companies_fk` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `training_cost_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `training_cost_types` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `company_id` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `company_id` (`company_id`),
  CONSTRAINT `training_cost_types_ibfk_1` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `training_costs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `training_costs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `presentiel_id` int(11) NOT NULL,
  `cost` decimal(10,2) NOT NULL DEFAULT 0.00,
  `type` int(11) NOT NULL,
  `date` date DEFAULT NULL,
  `notes` text NOT NULL DEFAULT '',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `presentiel_id` (`presentiel_id`),
  KEY `type` (`type`),
  CONSTRAINT `training_costs_ibfk_1` FOREIGN KEY (`presentiel_id`) REFERENCES `presentiel` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `training_costs_ibfk_2` FOREIGN KEY (`type`) REFERENCES `training_cost_types` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `training_credit_exchange_rate`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `training_credit_exchange_rate` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `credit` decimal(10,2) NOT NULL DEFAULT 0.00,
  `dollar` decimal(10,2) NOT NULL DEFAULT 0.00,
  `email` varchar(255) DEFAULT '',
  `active` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`) USING BTREE,
  KEY `active` (`active`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `training_credit_purchase`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `training_credit_purchase` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `credit` decimal(10,2) NOT NULL DEFAULT 0.00,
  `amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `date` date NOT NULL,
  `invoice_id` varchar(64) DEFAULT NULL,
  `invoice_number` varchar(64) DEFAULT NULL,
  `paid` tinyint(4) NOT NULL DEFAULT 0,
  `invoice_url` varchar(255) DEFAULT NULL,
  `payment_url` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`) USING BTREE,
  KEY `fk_credit_purchase_companies_company_id` (`company_id`) USING BTREE,
  KEY `fk_credit_purchase_users_user_id` (`user_id`) USING BTREE,
  CONSTRAINT `fk_credit_purchase_companies_company_id` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `fk_credit_purchase_users_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `training_credit_usage`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `training_credit_usage` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `training_id` int(11) NOT NULL,
  `trainees` text NOT NULL,
  `date` date NOT NULL,
  `credit` decimal(10,2) NOT NULL DEFAULT 0.00,
  `queue` int(11) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`) USING BTREE,
  KEY `fk_credit_usage_companies_company_id` (`company_id`) USING BTREE,
  KEY `fk_credit_usage_users_user_id` (`user_id`) USING BTREE,
  KEY `fk_credit_usage_trainings_training_id` (`training_id`) USING BTREE,
  CONSTRAINT `fk_credit_usage_companies_company_id` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `fk_credit_usage_trainings_training_id` FOREIGN KEY (`training_id`) REFERENCES `training` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `fk_credit_usage_users_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `training_demand`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `training_demand` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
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
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `training_location_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `training_id` (`training_id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `training_demand_ibfk_1` FOREIGN KEY (`training_id`) REFERENCES `training` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `training_demand_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `training_demand_levels`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `training_demand_levels` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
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
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `training_demandlevels_users_fk` (`user_id`),
  KEY `training_demandlevels_company_fk` (`company_id`),
  CONSTRAINT `training_demandlevels_company_fk` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `training_demandlevels_users_fk` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `training_demand_users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `training_demand_users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `training_demand_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `jobGroup_id` (`training_demand_id`),
  KEY `job_training_selection_training_id` (`user_id`),
  CONSTRAINT `training_demandusers_demand_fk` FOREIGN KEY (`training_demand_id`) REFERENCES `training_demand` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `training_demandusers_users_fk` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `training_group`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `training_group` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `type` int(11) NOT NULL DEFAULT 0,
  `prefix` varchar(64) DEFAULT NULL,
  `contractor_assign` tinyint(1) NOT NULL DEFAULT 0,
  `company_id` int(11) DEFAULT NULL,
  `interforce_profile_id` int(11) NOT NULL DEFAULT 0,
  `under_revision` tinyint(4) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `training_group` (`name`,`company_id`),
  KEY `name` (`name`),
  KEY `training_group_companies_fk` (`company_id`),
  CONSTRAINT `training_group_companies_fk` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `training_group_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `training_group_types` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `training_levels`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `training_levels` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `company_id` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `company_id` (`company_id`),
  CONSTRAINT `training_levels_ibfk_1` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `training_locations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `training_locations` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `company_id` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `training_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `training_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `category_id` int(11) NOT NULL,
  `training_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `comment` text NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `training_id` (`training_id`),
  CONSTRAINT `training_logs_ibfk_1` FOREIGN KEY (`training_id`) REFERENCES `training` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `training_modules`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `training_modules` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `training_id` int(11) NOT NULL,
  `module_id` int(11) NOT NULL,
  `order` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `training_modules_id` (`id`),
  KEY `training_id` (`training_id`),
  KEY `module_id` (`module_id`),
  CONSTRAINT `training_modules_ibfk_1` FOREIGN KEY (`training_id`) REFERENCES `training` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `training_modules_ibfk_2` FOREIGN KEY (`module_id`) REFERENCES `modules` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_AUTO_VALUE_ON_ZERO' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER `training_modules_before_insert` BEFORE INSERT ON `training_modules` FOR EACH ROW BEGIN

	SET @max_order = (SELECT MAX(`order`) FROM training_modules WHERE training_id = NEW.training_id);
    SET NEW.order = IFNULL(@max_order, 0) + 1;
    
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
DROP TABLE IF EXISTS `training_report_queues`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `training_report_queues` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `training_report_id` int(11) NOT NULL,
  `recipient_id` int(11) DEFAULT NULL,
  `time_to_send` datetime NOT NULL DEFAULT current_timestamp(),
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `training_report_id` (`training_report_id`),
  KEY `recipient_id` (`recipient_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `training_reports`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `training_reports` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `company_id` int(11) NOT NULL,
  `start_date` date DEFAULT NULL,
  `date` date DEFAULT NULL,
  `date_interval` int(11) NOT NULL,
  `description` text DEFAULT NULL,
  `scheduled` tinyint(1) NOT NULL DEFAULT 0,
  `trainings` varchar(1024) NOT NULL DEFAULT 'a:0:{}',
  `results` varchar(255) NOT NULL DEFAULT 'a:0:{}',
  `recipients` varchar(2048) NOT NULL DEFAULT 'a:0:{}',
  `filter_by` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_companies_company_id` (`company_id`),
  CONSTRAINT `fk_companies_company_id` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `training_result`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `training_result` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(20) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `training_selection`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `training_selection` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `training_group_id` int(11) NOT NULL,
  `training_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `training_group_id` (`id`),
  KEY `training_selection_training_id` (`training_id`),
  KEY `training_selection_ibfk_1` (`training_group_id`),
  CONSTRAINT `training_selection_ibfk_1` FOREIGN KEY (`training_group_id`) REFERENCES `training_group` (`id`),
  CONSTRAINT `training_selection_training_id` FOREIGN KEY (`training_id`) REFERENCES `training` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_AUTO_VALUE_ON_ZERO' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER `training_selection_before_insert` BEFORE INSERT ON `training_selection` FOR EACH ROW BEGIN

	SET NEW.category_id = (SELECT category_id FROM training WHERE id = NEW.training_id);
	
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
DROP TABLE IF EXISTS `training_services`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `training_services` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `competency_id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `curriculum` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `services_companies_fk` (`company_id`),
  CONSTRAINT `services_companies_fk` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `training_signers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `training_signers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `company_id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `company_id` (`company_id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `training_subreports`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `training_subreports` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `filters` text NOT NULL,
  `training_report_id` int(11) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `report_order` int(11) NOT NULL DEFAULT 0,
  `images` varchar(2048) DEFAULT NULL,
  `start_date` date NOT NULL,
  `end_date` date DEFAULT NULL,
  `filter_type` int(11) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_trainingreport_id` (`training_report_id`),
  CONSTRAINT `fk_trainingreport_id` FOREIGN KEY (`training_report_id`) REFERENCES `training_reports` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `updates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `updates` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `number` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `status` varchar(20) NOT NULL,
  `date` date DEFAULT NULL,
  `filename` varchar(255) DEFAULT NULL,
  `filepath` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `number` (`number`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `updates_roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `updates_roles` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `update_id` int(11) DEFAULT NULL,
  `role_id` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `role_id` (`role_id`),
  KEY `update_id` (`update_id`),
  CONSTRAINT `updates_roles_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE SET NULL ON UPDATE SET NULL,
  CONSTRAINT `updates_roles_ibfk_2` FOREIGN KEY (`update_id`) REFERENCES `updates` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `user_activity`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_activity` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) NOT NULL,
  `date` date NOT NULL,
  `active` int(11) NOT NULL,
  `inactive` int(11) NOT NULL,
  `temporary` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `user_competencies`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_competencies` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `competency_id` int(11) NOT NULL,
  `service_id` int(11) NOT NULL,
  `date` date NOT NULL,
  `certification` varchar(255) DEFAULT NULL,
  `company_id` int(11) NOT NULL,
  `validity` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `competency` (`user_id`,`competency_id`,`service_id`),
  KEY `usercompetencies_services_fk` (`service_id`),
  CONSTRAINT `usercompetencies_services_fk` FOREIGN KEY (`service_id`) REFERENCES `training_services` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `usercompetencies_users_user_id_fk` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `user_forms`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_forms` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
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
  `is_submitted` tinyint(4) NOT NULL DEFAULT 0,
  `trainee_can_view` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_archived` tinyint(4) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `form_id` (`form_id`),
  CONSTRAINT `form_id_forms_fk` FOREIGN KEY (`form_id`) REFERENCES `forms` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `user_id_users_fk` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `user_groups`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_groups` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `group_id` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_groups_users_user_idFK` (`user_id`),
  KEY `user_groups_groups_group_id_FK` (`group_id`),
  CONSTRAINT `user_groups_groups_group_id_FK` FOREIGN KEY (`group_id`) REFERENCES `groups` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `user_groups_users_user_idFK` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `user_inspection_details`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_inspection_details` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_inspection_id` bigint(20) unsigned NOT NULL,
  `inspection_detail_id` bigint(20) unsigned NOT NULL,
  `is_conform` tinyint(4) DEFAULT 1 COMMENT '1 = conforme, 0 = non conforme, null = non défini',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_inspection_detail_unique` (`user_inspection_id`,`inspection_detail_id`),
  KEY `user_inspection_details_inspection_detail_id_foreign` (`inspection_detail_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `user_inspections`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_inspections` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `inspection_id` bigint(20) unsigned NOT NULL,
  `assigned_date` date DEFAULT NULL,
  `status` varchar(191) NOT NULL DEFAULT 'Assigned',
  `company_id` bigint(20) unsigned DEFAULT NULL,
  `employee_name` varchar(191) DEFAULT NULL,
  `inspection_date` date DEFAULT NULL,
  `periodicity` int(10) unsigned DEFAULT NULL,
  `expiration_date` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_inspections_inspection_id_foreign` (`inspection_id`),
  KEY `user_inspections_user_id_inspection_id_index` (`user_id`,`inspection_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `user_report_tasks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_report_tasks` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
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
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_report_tasks_user_reports_id_fk` (`user_report_id`),
  CONSTRAINT `user_report_tasks_user_reports_id_fk` FOREIGN KEY (`user_report_id`) REFERENCES `user_reports` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `user_reports`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_reports` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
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
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `form_id` (`report_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `user_training`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_training` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `cat_name` varchar(60) DEFAULT NULL,
  `cat_num` varchar(6) DEFAULT NULL,
  `category_id` int(11) NOT NULL,
  `training_id` int(11) NOT NULL,
  `presentiel_id` int(11) DEFAULT NULL,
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
  `prev_attestations` text DEFAULT NULL,
  `documents` text DEFAULT NULL,
  `trainer_documents` text DEFAULT NULL,
  `booklet_attestor_trainer_id` bigint(20) unsigned DEFAULT NULL,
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
  `expired` tinyint(4) DEFAULT NULL,
  `trainer_expiry_notify_30` tinyint(4) NOT NULL DEFAULT 0,
  `trainer_expiry_notify_1` tinyint(4) NOT NULL DEFAULT 0,
  `signature` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id_2` (`user_id`),
  KEY `training_id_4` (`training_id`),
  KEY `training_platform_fk` (`platform_id`),
  KEY `idx_ut_user_training` (`user_id`,`training_id`),
  CONSTRAINT `user_training_users_user_id_fk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `user_training_backup_20260615`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_training_backup_20260615` (
  `id` int(11) NOT NULL DEFAULT 0,
  `cat_name` varchar(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cat_num` varchar(6) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `category_id` int(11) NOT NULL,
  `training_id` int(11) NOT NULL,
  `presentiel_id` int(11) DEFAULT NULL,
  `name` varchar(180) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` int(11) NOT NULL,
  `attestation` tinyint(1) NOT NULL DEFAULT 0,
  `attest_assigner` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `attest_date` date DEFAULT NULL,
  `certification` tinyint(4) NOT NULL DEFAULT 0,
  `cert_assigner` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cert_date` date DEFAULT NULL,
  `assigned_date` date DEFAULT NULL,
  `progress` tinyint(4) NOT NULL DEFAULT 0,
  `fname` varchar(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `lname` varchar(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `counter` int(11) NOT NULL DEFAULT 1,
  `notification` tinyint(4) NOT NULL DEFAULT 0,
  `notification30` tinyint(1) NOT NULL DEFAULT 0,
  `notification0` tinyint(1) NOT NULL DEFAULT 0,
  `prev_attestations` varchar(512) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `documents` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `trainer_documents` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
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
  `expired` tinyint(4) DEFAULT NULL,
  `signature` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `user_training_group`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_training_group` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `training_group_id` int(11) NOT NULL,
  `date` date NOT NULL,
  `completed` tinyint(1) NOT NULL DEFAULT 0,
  `company_id` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `training_group_id` (`training_group_id`),
  KEY `company_id` (`company_id`),
  CONSTRAINT `user_training_group_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  CONSTRAINT `user_training_group_ibfk_2` FOREIGN KEY (`training_group_id`) REFERENCES `training_group` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `user_training_job`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_training_job` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `job_training_group_id` int(11) NOT NULL,
  `date` date NOT NULL,
  `completed` tinyint(1) NOT NULL DEFAULT 0,
  `company_id` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `job_training_group_id` (`job_training_group_id`),
  KEY `idx_company_id` (`company_id`),
  KEY `idx_utj_user_jtg` (`user_id`,`job_training_group_id`),
  CONSTRAINT `user_training_job_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `user_training_job_ibfk_2` FOREIGN KEY (`job_training_group_id`) REFERENCES `job_training_group` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `user_training_modules`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_training_modules` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_training_id` int(11) NOT NULL,
  `module_id` int(11) NOT NULL,
  `type` varchar(100) DEFAULT NULL,
  `completion_date` date DEFAULT NULL,
  `score` int(11) DEFAULT NULL,
  `training` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_training_id` (`user_training_id`),
  KEY `user_training_modules_modules_module_id_fk_1` (`module_id`),
  CONSTRAINT `user_training_modules_ibfk_1` FOREIGN KEY (`user_training_id`) REFERENCES `user_training` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `user_training_modules_modules_module_id_fk_1` FOREIGN KEY (`module_id`) REFERENCES `modules` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `user_training_queue`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_training_queue` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `training_id` int(11) NOT NULL,
  `date_start` date NOT NULL,
  `date_due` date DEFAULT NULL,
  `training_group_id` int(11) NOT NULL DEFAULT 0,
  `job_training_group_id` int(11) NOT NULL DEFAULT 0,
  `company_id` int(11) NOT NULL DEFAULT 0,
  `training_demand_id` int(11) NOT NULL DEFAULT 0,
  `presentiel_id` int(11) NOT NULL DEFAULT 0,
  `priority` int(11) NOT NULL DEFAULT 1,
  `completed` int(11) NOT NULL DEFAULT 0,
  `source` int(11) NOT NULL DEFAULT 0,
  `reassign` tinyint(1) NOT NULL DEFAULT 0,
  `training_update` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `microsoft_id` varchar(191) DEFAULT NULL,
  `azure_id` varchar(255) DEFAULT NULL,
  `uid` varchar(64) NOT NULL DEFAULT '',
  `fname` varchar(60) NOT NULL,
  `lname` varchar(60) NOT NULL,
  `username` varchar(64) NOT NULL DEFAULT '',
  `password` char(64) NOT NULL DEFAULT '',
  `password_ref` varchar(64) DEFAULT NULL,
  `name` varchar(255) NOT NULL DEFAULT '',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `remember_token` char(100) NOT NULL DEFAULT '',
  `microsoft_token` text DEFAULT NULL,
  `microsoft_refresh_token` text DEFAULT NULL,
  `microsoft_token_expires_at` timestamp NULL DEFAULT NULL,
  `authkey` char(50) DEFAULT NULL,
  `authkey_expiry` int(11) NOT NULL DEFAULT 0,
  `password_reset_token` varchar(255) DEFAULT NULL,
  `status` smallint(6) NOT NULL DEFAULT 0,
  `email` varchar(255) DEFAULT NULL,
  `email2` varchar(255) DEFAULT NULL,
  `ref` varchar(255) NOT NULL,
  `lang` varchar(2) NOT NULL DEFAULT 'fr',
  `company_id` int(11) DEFAULT NULL,
  `lockout_role` varchar(191) DEFAULT NULL,
  `department_id` int(11) DEFAULT NULL,
  `work_id` int(11) DEFAULT NULL,
  `sex` tinyint(1) DEFAULT NULL,
  `datestart` tinytext DEFAULT NULL,
  `datestop` tinytext DEFAULT NULL,
  `division` int(11) DEFAULT NULL,
  `subdepartment_id` int(11) DEFAULT NULL,
  `employer_id` int(11) DEFAULT NULL,
  `location_id` int(11) DEFAULT NULL,
  `section_id` int(11) DEFAULT NULL,
  `minority` tinyint(1) DEFAULT NULL,
  `job_status` int(11) DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `dateofbirth` tinytext DEFAULT NULL,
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
  `security_answer` varchar(255) DEFAULT NULL,
  `last_login` date DEFAULT NULL,
  `is_adminreq` tinyint(1) NOT NULL DEFAULT 0,
  `port_attach_id` int(11) DEFAULT NULL,
  `adress` varchar(255) DEFAULT NULL,
  `phone_number` varchar(50) DEFAULT NULL,
  `position` varchar(255) DEFAULT NULL,
  `emergency_contact` varchar(255) DEFAULT NULL,
  `emergency_phone_number` varchar(50) DEFAULT NULL,
  `supervisor` varchar(255) DEFAULT NULL,
  `subjob_id` int(11) DEFAULT NULL,
  `last_login_at` datetime DEFAULT NULL,
  `last_login_ip` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `seniority_date` date DEFAULT NULL,
  `job_family_id` int(11) DEFAULT NULL,
  `unblock_code` int(11) NOT NULL DEFAULT 0,
  `unblock_code_time` timestamp NULL DEFAULT NULL,
  `temporary_log` tinyint(4) DEFAULT NULL,
  `creator_id` varchar(64) DEFAULT NULL,
  `validator_id` varchar(64) DEFAULT NULL,
  `validate_date` tinytext DEFAULT NULL,
  `authorizer` varchar(64) DEFAULT NULL,
  `approval_responsible` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`approval_responsible`)),
  `authorize_date` tinytext DEFAULT NULL,
  `userID` varchar(64) DEFAULT NULL,
  `first_login` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `authkey` (`authkey`),
  UNIQUE KEY `ref` (`ref`,`company_id`,`is_deleted`) USING BTREE,
  UNIQUE KEY `users_azure_id_unique` (`azure_id`) USING BTREE,
  UNIQUE KEY `users_microsoft_id_unique` (`microsoft_id`),
  KEY `users_companies_fk` (`company_id`),
  KEY `users_subdepts_fk` (`subdepartment_id`),
  KEY `users_locations_fk` (`location_id`),
  KEY `users_jobs_fk` (`work_id`),
  KEY `users_employers_fk` (`employer_id`),
  KEY `users_sections_fk` (`section_id`),
  KEY `users_ibfk_1` (`department_id`),
  KEY `employe_category_id` (`employe_category_id`),
  KEY `place_of_birth_id` (`place_of_birth_id`),
  KEY `user_id_2` (`uid`,`company_id`,`is_deleted`) USING BTREE,
  KEY `idx_users_location_company` (`location_id`,`company_id`,`is_deleted`,`status`),
  CONSTRAINT `users_companies_fk` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `users_employers_fk` FOREIGN KEY (`employer_id`) REFERENCES `employers` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `users_ibfk_1` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `users_ibfk_2` FOREIGN KEY (`employe_category_id`) REFERENCES `employe_category` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `users_ibfk_3` FOREIGN KEY (`place_of_birth_id`) REFERENCES `place_of_birth` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `users_jobs_fk` FOREIGN KEY (`work_id`) REFERENCES `works` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `users_locations_fk` FOREIGN KEY (`location_id`) REFERENCES `locations` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `users_sections_fk` FOREIGN KEY (`section_id`) REFERENCES `sections` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `users_subdepts_fk` FOREIGN KEY (`subdepartment_id`) REFERENCES `subdepartments` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_AUTO_VALUE_ON_ZERO' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER `update_layout_horizontal_new_user` AFTER INSERT ON `users` FOR EACH ROW BEGIN
    IF NEW.company_id = '69' THEN
        
        UPDATE users_settings 
        SET layout = 'horizontal'
        WHERE user_id = NEW.id 
        AND (layout IS NULL OR layout != 'horizontal');
    END IF;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_AUTO_VALUE_ON_ZERO' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER `users_before_update` BEFORE UPDATE ON `users` FOR EACH ROW SET NEW.last_login = DATE(NEW.last_login_at) */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
DROP TABLE IF EXISTS `users_backup_20260721`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users_backup_20260721` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `microsoft_id` varchar(191) DEFAULT NULL,
  `azure_id` varchar(255) DEFAULT NULL,
  `uid` varchar(64) NOT NULL DEFAULT '',
  `fname` varchar(60) NOT NULL,
  `lname` varchar(60) NOT NULL,
  `username` varchar(64) NOT NULL DEFAULT '',
  `password` char(64) NOT NULL DEFAULT '',
  `password_ref` varchar(64) DEFAULT NULL,
  `name` varchar(255) NOT NULL DEFAULT '',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `remember_token` char(100) NOT NULL DEFAULT '',
  `microsoft_token` text DEFAULT NULL,
  `microsoft_refresh_token` text DEFAULT NULL,
  `microsoft_token_expires_at` timestamp NULL DEFAULT NULL,
  `authkey` char(50) DEFAULT NULL,
  `authkey_expiry` int(11) NOT NULL DEFAULT 0,
  `password_reset_token` varchar(255) DEFAULT NULL,
  `status` smallint(6) NOT NULL DEFAULT 0,
  `email` varchar(255) DEFAULT NULL,
  `email2` varchar(255) DEFAULT NULL,
  `ref` varchar(255) NOT NULL,
  `lang` varchar(2) NOT NULL DEFAULT 'fr',
  `company_id` int(11) DEFAULT NULL,
  `lockout_role` varchar(191) DEFAULT NULL,
  `department_id` int(11) DEFAULT NULL,
  `work_id` int(11) DEFAULT NULL,
  `sex` tinyint(1) DEFAULT NULL,
  `datestart` tinytext DEFAULT NULL,
  `datestop` tinytext DEFAULT NULL,
  `division` int(11) DEFAULT NULL,
  `subdepartment_id` int(11) DEFAULT NULL,
  `employer_id` int(11) DEFAULT NULL,
  `location_id` int(11) DEFAULT NULL,
  `section_id` int(11) DEFAULT NULL,
  `minority` tinyint(1) DEFAULT NULL,
  `job_status` int(11) DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `dateofbirth` tinytext DEFAULT NULL,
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
  `security_answer` varchar(255) DEFAULT NULL,
  `last_login` date DEFAULT NULL,
  `is_adminreq` tinyint(1) NOT NULL DEFAULT 0,
  `port_attach_id` int(11) DEFAULT NULL,
  `adress` varchar(255) DEFAULT NULL,
  `phone_number` varchar(50) DEFAULT NULL,
  `position` varchar(255) DEFAULT NULL,
  `emergency_contact` varchar(255) DEFAULT NULL,
  `emergency_phone_number` varchar(50) DEFAULT NULL,
  `supervisor` varchar(255) DEFAULT NULL,
  `subjob_id` int(11) DEFAULT NULL,
  `last_login_at` datetime DEFAULT NULL,
  `last_login_ip` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `seniority_date` date DEFAULT NULL,
  `job_family_id` int(11) DEFAULT NULL,
  `unblock_code` int(11) NOT NULL DEFAULT 0,
  `unblock_code_time` timestamp NULL DEFAULT NULL,
  `temporary_log` tinyint(4) DEFAULT NULL,
  `creator_id` varchar(64) DEFAULT NULL,
  `validator_id` varchar(64) DEFAULT NULL,
  `validate_date` tinytext DEFAULT NULL,
  `authorizer` varchar(64) DEFAULT NULL,
  `approval_responsible` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`approval_responsible`)),
  `authorize_date` tinytext DEFAULT NULL,
  `userID` varchar(64) DEFAULT NULL,
  `first_login` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `authkey` (`authkey`),
  UNIQUE KEY `ref` (`ref`,`company_id`,`is_deleted`) USING BTREE,
  UNIQUE KEY `users_azure_id_unique` (`azure_id`) USING BTREE,
  UNIQUE KEY `users_microsoft_id_unique` (`microsoft_id`),
  KEY `users_companies_fk` (`company_id`),
  KEY `users_subdepts_fk` (`subdepartment_id`),
  KEY `users_locations_fk` (`location_id`),
  KEY `users_jobs_fk` (`work_id`),
  KEY `users_employers_fk` (`employer_id`),
  KEY `users_sections_fk` (`section_id`),
  KEY `users_ibfk_1` (`department_id`),
  KEY `employe_category_id` (`employe_category_id`),
  KEY `place_of_birth_id` (`place_of_birth_id`),
  KEY `user_id_2` (`uid`,`company_id`,`is_deleted`) USING BTREE,
  KEY `idx_users_location_company` (`location_id`,`company_id`,`is_deleted`,`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `users_backup_20260730`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users_backup_20260730` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `microsoft_id` varchar(191) DEFAULT NULL,
  `azure_id` varchar(255) DEFAULT NULL,
  `uid` varchar(64) NOT NULL DEFAULT '',
  `fname` varchar(60) NOT NULL,
  `lname` varchar(60) NOT NULL,
  `username` varchar(64) NOT NULL DEFAULT '',
  `password` char(64) NOT NULL DEFAULT '',
  `password_ref` varchar(64) DEFAULT NULL,
  `name` varchar(255) NOT NULL DEFAULT '',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `remember_token` char(100) NOT NULL DEFAULT '',
  `microsoft_token` text DEFAULT NULL,
  `microsoft_refresh_token` text DEFAULT NULL,
  `microsoft_token_expires_at` timestamp NULL DEFAULT NULL,
  `authkey` char(50) DEFAULT NULL,
  `authkey_expiry` int(11) NOT NULL DEFAULT 0,
  `password_reset_token` varchar(255) DEFAULT NULL,
  `status` smallint(6) NOT NULL DEFAULT 0,
  `email` varchar(255) DEFAULT NULL,
  `email2` varchar(255) DEFAULT NULL,
  `ref` varchar(255) NOT NULL,
  `lang` varchar(2) NOT NULL DEFAULT 'fr',
  `company_id` int(11) DEFAULT NULL,
  `lockout_role` varchar(191) DEFAULT NULL,
  `department_id` int(11) DEFAULT NULL,
  `work_id` int(11) DEFAULT NULL,
  `sex` tinyint(1) DEFAULT NULL,
  `datestart` tinytext DEFAULT NULL,
  `datestop` tinytext DEFAULT NULL,
  `division` int(11) DEFAULT NULL,
  `subdepartment_id` int(11) DEFAULT NULL,
  `employer_id` int(11) DEFAULT NULL,
  `location_id` int(11) DEFAULT NULL,
  `section_id` int(11) DEFAULT NULL,
  `minority` tinyint(1) DEFAULT NULL,
  `job_status` int(11) DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `dateofbirth` tinytext DEFAULT NULL,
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
  `security_answer` varchar(255) DEFAULT NULL,
  `last_login` date DEFAULT NULL,
  `is_adminreq` tinyint(1) NOT NULL DEFAULT 0,
  `port_attach_id` int(11) DEFAULT NULL,
  `adress` varchar(255) DEFAULT NULL,
  `phone_number` varchar(50) DEFAULT NULL,
  `position` varchar(255) DEFAULT NULL,
  `emergency_contact` varchar(255) DEFAULT NULL,
  `emergency_phone_number` varchar(50) DEFAULT NULL,
  `supervisor` varchar(255) DEFAULT NULL,
  `subjob_id` int(11) DEFAULT NULL,
  `last_login_at` datetime DEFAULT NULL,
  `last_login_ip` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `seniority_date` date DEFAULT NULL,
  `job_family_id` int(11) DEFAULT NULL,
  `unblock_code` int(11) NOT NULL DEFAULT 0,
  `unblock_code_time` timestamp NULL DEFAULT NULL,
  `temporary_log` tinyint(4) DEFAULT NULL,
  `creator_id` varchar(64) DEFAULT NULL,
  `validator_id` varchar(64) DEFAULT NULL,
  `validate_date` tinytext DEFAULT NULL,
  `authorizer` varchar(64) DEFAULT NULL,
  `approval_responsible` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`approval_responsible`)),
  `authorize_date` tinytext DEFAULT NULL,
  `userID` varchar(64) DEFAULT NULL,
  `first_login` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `authkey` (`authkey`),
  UNIQUE KEY `ref` (`ref`,`company_id`,`is_deleted`) USING BTREE,
  UNIQUE KEY `users_azure_id_unique` (`azure_id`) USING BTREE,
  UNIQUE KEY `users_microsoft_id_unique` (`microsoft_id`),
  KEY `users_companies_fk` (`company_id`),
  KEY `users_subdepts_fk` (`subdepartment_id`),
  KEY `users_locations_fk` (`location_id`),
  KEY `users_jobs_fk` (`work_id`),
  KEY `users_employers_fk` (`employer_id`),
  KEY `users_sections_fk` (`section_id`),
  KEY `users_ibfk_1` (`department_id`),
  KEY `employe_category_id` (`employe_category_id`),
  KEY `place_of_birth_id` (`place_of_birth_id`),
  KEY `user_id_2` (`uid`,`company_id`,`is_deleted`) USING BTREE,
  KEY `idx_users_location_company` (`location_id`,`company_id`,`is_deleted`,`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `users_backup_20260929`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users_backup_20260929` (
  `id` int(11) NOT NULL DEFAULT 0,
  `microsoft_id` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `azure_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `uid` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `fname` varchar(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `lname` varchar(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `password` char(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `password_ref` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `remember_token` char(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `microsoft_token` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `microsoft_refresh_token` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `microsoft_token_expires_at` timestamp NULL DEFAULT NULL,
  `authkey` char(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `authkey_expiry` int(11) NOT NULL DEFAULT 0,
  `password_reset_token` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` smallint(6) NOT NULL DEFAULT 0,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email2` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ref` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `lang` varchar(2) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'fr',
  `company_id` int(11) DEFAULT NULL,
  `lockout_role` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `department_id` int(11) DEFAULT NULL,
  `work_id` int(11) DEFAULT NULL,
  `sex` tinyint(1) DEFAULT NULL,
  `datestart` tinytext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `datestop` tinytext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `division` int(11) DEFAULT NULL,
  `subdepartment_id` int(11) DEFAULT NULL,
  `employer_id` int(11) DEFAULT NULL,
  `location_id` int(11) DEFAULT NULL,
  `section_id` int(11) DEFAULT NULL,
  `minority` tinyint(1) DEFAULT NULL,
  `job_status` int(11) DEFAULT NULL,
  `avatar` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dateofbirth` tinytext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `person_id` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password_plain` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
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
  `stripe_session_id` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `stripe_session_users` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `team_id` int(11) DEFAULT NULL,
  `is_procedure_resp` tinyint(1) NOT NULL DEFAULT 0,
  `is_lockout_resp` tinyint(1) NOT NULL DEFAULT 0,
  `access_demande_courriel` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `access_contact_courriel` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `access_traininggroup` int(11) DEFAULT NULL,
  `access_traininggroup_done` tinyint(1) NOT NULL DEFAULT 0,
  `access_traininggroup_date` date DEFAULT NULL,
  `stripe_customer_id` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `employe_category_id` int(11) DEFAULT NULL,
  `place_of_birth_id` int(11) DEFAULT NULL,
  `is_deleted` tinyint(4) NOT NULL DEFAULT 0,
  `failed_logins` int(11) NOT NULL DEFAULT 0,
  `goal_resp_level` enum('PRINCIPALE','CHEF','') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `capterra_review` tinyint(4) NOT NULL DEFAULT 0,
  `capterra_review_date` date DEFAULT NULL,
  `security_question_id` int(11) NOT NULL DEFAULT 0,
  `security_answer` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_login` date DEFAULT NULL,
  `is_adminreq` tinyint(1) NOT NULL DEFAULT 0,
  `port_attach_id` int(11) DEFAULT NULL,
  `adress` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone_number` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `position` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `emergency_contact` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `emergency_phone_number` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `supervisor` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subjob_id` int(11) DEFAULT NULL,
  `last_login_at` datetime DEFAULT NULL,
  `last_login_ip` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `seniority_date` date DEFAULT NULL,
  `job_family_id` int(11) DEFAULT NULL,
  `unblock_code` int(11) NOT NULL DEFAULT 0,
  `unblock_code_time` timestamp NULL DEFAULT NULL,
  `temporary_log` tinyint(4) DEFAULT NULL,
  `creator_id` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `validator_id` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `validate_date` tinytext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `authorizer` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `approval_responsible` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`approval_responsible`)),
  `authorize_date` tinytext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `userID` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `first_login` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `users_backup_20261119`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users_backup_20261119` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `microsoft_id` varchar(191) DEFAULT NULL,
  `azure_id` varchar(255) DEFAULT NULL,
  `uid` varchar(64) NOT NULL DEFAULT '',
  `fname` varchar(60) NOT NULL,
  `lname` varchar(60) NOT NULL,
  `username` varchar(64) NOT NULL DEFAULT '',
  `password` char(64) NOT NULL DEFAULT '',
  `password_ref` varchar(64) DEFAULT NULL,
  `name` varchar(255) NOT NULL DEFAULT '',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `remember_token` char(100) NOT NULL DEFAULT '',
  `microsoft_token` text DEFAULT NULL,
  `microsoft_refresh_token` text DEFAULT NULL,
  `microsoft_token_expires_at` timestamp NULL DEFAULT NULL,
  `authkey` char(50) DEFAULT NULL,
  `authkey_expiry` int(11) NOT NULL DEFAULT 0,
  `password_reset_token` varchar(255) DEFAULT NULL,
  `status` smallint(6) NOT NULL DEFAULT 0,
  `email` varchar(255) DEFAULT NULL,
  `email2` varchar(255) DEFAULT NULL,
  `ref` varchar(255) NOT NULL,
  `lang` varchar(2) NOT NULL DEFAULT 'fr',
  `company_id` int(11) DEFAULT NULL,
  `lockout_role` varchar(191) DEFAULT NULL,
  `department_id` int(11) DEFAULT NULL,
  `work_id` int(11) DEFAULT NULL,
  `sex` tinyint(1) DEFAULT NULL,
  `datestart` tinytext DEFAULT NULL,
  `datestop` tinytext DEFAULT NULL,
  `division` int(11) DEFAULT NULL,
  `subdepartment_id` int(11) DEFAULT NULL,
  `employer_id` int(11) DEFAULT NULL,
  `location_id` int(11) DEFAULT NULL,
  `section_id` int(11) DEFAULT NULL,
  `minority` tinyint(1) DEFAULT NULL,
  `job_status` int(11) DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `dateofbirth` tinytext DEFAULT NULL,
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
  `security_answer` varchar(255) DEFAULT NULL,
  `last_login` date DEFAULT NULL,
  `is_adminreq` tinyint(1) NOT NULL DEFAULT 0,
  `port_attach_id` int(11) DEFAULT NULL,
  `adress` varchar(255) DEFAULT NULL,
  `phone_number` varchar(50) DEFAULT NULL,
  `position` varchar(255) DEFAULT NULL,
  `emergency_contact` varchar(255) DEFAULT NULL,
  `emergency_phone_number` varchar(50) DEFAULT NULL,
  `supervisor` varchar(255) DEFAULT NULL,
  `subjob_id` int(11) DEFAULT NULL,
  `last_login_at` datetime DEFAULT NULL,
  `last_login_ip` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `seniority_date` date DEFAULT NULL,
  `job_family_id` int(11) DEFAULT NULL,
  `unblock_code` int(11) NOT NULL DEFAULT 0,
  `unblock_code_time` timestamp NULL DEFAULT NULL,
  `temporary_log` tinyint(4) DEFAULT NULL,
  `creator_id` varchar(64) DEFAULT NULL,
  `validator_id` varchar(64) DEFAULT NULL,
  `validate_date` tinytext DEFAULT NULL,
  `authorizer` varchar(64) DEFAULT NULL,
  `approval_responsible` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`approval_responsible`)),
  `authorize_date` tinytext DEFAULT NULL,
  `userID` varchar(64) DEFAULT NULL,
  `first_login` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `authkey` (`authkey`),
  UNIQUE KEY `ref` (`ref`,`company_id`,`is_deleted`) USING BTREE,
  UNIQUE KEY `users_azure_id_unique` (`azure_id`) USING BTREE,
  UNIQUE KEY `users_microsoft_id_unique` (`microsoft_id`),
  KEY `users_companies_fk` (`company_id`),
  KEY `users_subdepts_fk` (`subdepartment_id`),
  KEY `users_locations_fk` (`location_id`),
  KEY `users_jobs_fk` (`work_id`),
  KEY `users_employers_fk` (`employer_id`),
  KEY `users_sections_fk` (`section_id`),
  KEY `users_ibfk_1` (`department_id`),
  KEY `employe_category_id` (`employe_category_id`),
  KEY `place_of_birth_id` (`place_of_birth_id`),
  KEY `user_id_2` (`uid`,`company_id`,`is_deleted`) USING BTREE,
  KEY `idx_users_location_company` (`location_id`,`company_id`,`is_deleted`,`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `users_roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users_roles` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `role_id` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `role_id` (`role_id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `users_roles_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`),
  CONSTRAINT `users_roles_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `users_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users_settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `theme` enum('light','dark') NOT NULL DEFAULT 'light',
  `direction` enum('ltr','rtl') NOT NULL DEFAULT 'ltr',
  `color_theme` enum('Blue_Theme','Aqua_Theme','Purple_Theme','Green_Theme','Cyan_Theme','Orange_Theme','Custom_Theme') NOT NULL DEFAULT 'Blue_Theme',
  `layout` enum('vertical','horizontal') NOT NULL DEFAULT 'vertical',
  `boxed_layout` enum('false','true') NOT NULL DEFAULT 'true',
  `sidebar_type` enum('full','mini-sidebar') NOT NULL DEFAULT 'full',
  `card_border` enum('false','true') NOT NULL DEFAULT 'false',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_AUTO_VALUE_ON_ZERO' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER `users_settings_before_insert` BEFORE INSERT ON `users_settings` FOR EACH ROW BEGIN
    DECLARE v_company_id INT DEFAULT NULL;

    SELECT company_id INTO v_company_id
    FROM users
    WHERE id = NEW.user_id
    LIMIT 1;

    IF v_company_id = 69 THEN
        SET NEW.color_theme = 'Custom_Theme';
    END IF;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
DROP TABLE IF EXISTS `vehicles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `vehicles` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `company_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_vehicles_company` (`company_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `visitor_registrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `visitor_registrations` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `checked_in` datetime NOT NULL,
  `checked_out` datetime DEFAULT NULL,
  `contact_id` varchar(64) NOT NULL,
  `company_id` int(11) NOT NULL,
  `employer_id` int(11) NOT NULL,
  `checkout_notification_sent` tinyint(1) NOT NULL DEFAULT 0,
  `checked_out_sms` tinyint(1) NOT NULL DEFAULT 0,
  `checked_out_app` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `visitor_registrations_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `work_cards`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `work_cards` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `created_by` int(11) DEFAULT NULL,
  `quart` tinyint(1) NOT NULL DEFAULT 0,
  `affected_to` int(11) DEFAULT NULL,
  `status` varchar(191) NOT NULL DEFAULT 'draft',
  `company_id` int(11) DEFAULT NULL,
  `department_id` int(11) DEFAULT NULL,
  `subdepartment_id` int(11) DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `work_cards_created_by_foreign` (`created_by`),
  KEY `work_cards_affected_to_foreign` (`affected_to`),
  KEY `work_cards_company_id_foreign` (`company_id`),
  KEY `work_cards_department_id_foreign` (`department_id`),
  KEY `work_cards_subdepartment_id_foreign` (`subdepartment_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `work_statuses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `work_statuses` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) NOT NULL,
  `company_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `works`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `works` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `is_auto_evaluation` tinyint(1) NOT NULL DEFAULT 0,
  `company_id` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `functions` (`name`,`company_id`),
  KEY `jobs_companies_fk` (`company_id`),
  CONSTRAINT `jobs_companies_fk` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='jobs';
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

