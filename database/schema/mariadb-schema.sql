/*
--
-- Alter Table companies
--
ALTER TABLE `companies` ADD `is_admin_paid_training` TINYINT NOT NULL DEFAULT '0' AFTER `custom_theme_colors`;


--
-- Insert Company
--
INSERT INTO `companies` (`id`, `name`, `logo`, `logo2`, `license_type`, `max_users`, `interforce_api`, `isovision_api`, `api`, `interforce_org_no`, `task_video_restrict_fstforward`, `task_video_reminder`, `api_url`, `display`, `stripe_customer_id`, `demand_require_team`, `demand_require_division`, `group_company_id`, `apsm_code`, `secret`, `temporary_profil`, `disabled`, `approbation_process`, `login_code`, `custom_theme_colors`, `is_admin_paid_training`, `created_at`, `updated_at`) VALUES
(2, 'FORMATION PAYANTE PAELO', NULL, NULL, 0, 5, 0, 0, 0, 0, 0, 0, NULL, 1, '2', 0, 0, NULL, 0, NULL, 0, 0, 0, 'FPDEMO', NULL, 1, '2025-09-10 02:04:57', '2025-09-10 02:48:06');


--
-- Insert User
--
INSERT INTO `users` (`uid`, `fname`, `lname`, `username`, `password`, `password_ref`, `name`, `email_verified_at`, `remember_token`, `authkey`, `authkey_expiry`, `password_reset_token`, `status`, `email`, `email2`, `ref`, `lang`, `company_id`, `department_id`, `work_id`, `sex`, `datestart`, `datestop`, `division`, `subdepartment_id`, `employer_id`, `location_id`, `section_id`, `minority`, `job_status`, `avatar`, `dateofbirth`, `person_id`, `password_plain`, `logins`, `cat1`, `cat2`, `cat3`, `cat4`, `cat5`, `cat6`, `cat7`, `cat8`, `cat9`, `iscontractor`, `nas`, `cross_id`, `use_automatic_matricule`, `stripe_session_id`, `stripe_session_users`, `team_id`, `is_procedure_resp`, `is_lockout_resp`, `access_demande_courriel`, `access_contact_courriel`, `access_traininggroup`, `access_traininggroup_done`, `access_traininggroup_date`, `stripe_customer_id`, `employe_category_id`, `place_of_birth_id`, `is_deleted`, `failed_logins`, `goal_resp_level`, `capterra_review`, `capterra_review_date`, `security_question_id`, `security_answer`, `last_login`, `is_adminreq`, `port_attach_id`, `adress`, `phone_number`, `position`, `emergency_contact`, `emergency_phone_number`, `supervisor`, `last_login_at`, `last_login_ip`, `created_at`, `updated_at`) VALUES 
('strainer1@formationpayantepaelo', 'Account', 'Strainer1', 'strainer1', '$2y$12$gPrvP5U.Qidk.8rjZmJzSus7NZFt.OkfuRiAbyO0nsWsYOBDbjO6.', 'test@123', 'FORMATION PAYANTE PAELO', NULL, '', NULL, 0, NULL, 1, 'admin@formationpayantepaelo.com', NULL, 'qafOV0bHPAME', 'en', 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, 0, NULL, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, 0, 0, NULL, 0, NULL, 0, '\'\'', '2025-09-10', 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-09-10 02:31:02', '172.20.0.1', '2025-09-10 02:04:58', '2025-09-10 02:31:02');


--
-- Insert Matricule
--
INSERT INTO `matricule` (`company_id`, `counter`, `created_at`, `updated_at`) VALUES 
(2, 1, '2025-09-10 02:04:57', '2025-09-10 02:05:12');


--
-- Menu training purchase
--
UPDATE `paelo`.`menus` SET `link`='/{locale}/training-purchase', `status`=1 WHERE  `id`=23;


--
-- Table training_credit_usage
--
CREATE TABLE `training_credit_usage` (
	`id` INT(11) NOT NULL AUTO_INCREMENT,
	`company_id` INT(11) NOT NULL,
	`user_id` INT(11) NOT NULL,
	`training_id` INT(11) NOT NULL,
	`trainees` TEXT NOT NULL COLLATE 'utf8mb4_general_ci',
	`date` DATE NOT NULL,
	`credit` DECIMAL(10, 2) NOT NULL DEFAULT '0',
	`queue` INT(11) NOT NULL DEFAULT '0',
	`created_at` DATETIME NOT NULL DEFAULT current_timestamp(),
	`updated_at` DATETIME NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
	PRIMARY KEY (`id`) USING BTREE,
	INDEX `fk_credit_usage_companies_company_id` (`company_id`) USING BTREE,
	INDEX `fk_credit_usage_users_user_id` (`user_id`) USING BTREE,
	INDEX `fk_credit_usage_trainings_training_id` (`training_id`) USING BTREE,
	CONSTRAINT `fk_credit_usage_companies_company_id` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT,
	CONSTRAINT `fk_credit_usage_trainings_training_id` FOREIGN KEY (`training_id`) REFERENCES `training` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT,
	CONSTRAINT `fk_credit_usage_users_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT
)
COLLATE='utf8mb4_general_ci'
ENGINE=InnoDB;

--
-- Table training_credit_exchange_rate
--
CREATE TABLE `training_credit_exchange_rate` (
	`id` INT(11) NOT NULL AUTO_INCREMENT,
	`credit` DECIMAL(10,2) NOT NULL DEFAULT '0.00',
	`dollar` DECIMAL(10,2) NOT NULL DEFAULT '0.00',
	`email` VARCHAR(255) NULL DEFAULT '' COLLATE 'utf8mb4_general_ci',
	`active` TINYINT(4) NOT NULL DEFAULT '1',
	`created_at` DATETIME NOT NULL DEFAULT current_timestamp(),
	`updated_at` DATETIME NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
	PRIMARY KEY (`id`) USING BTREE,
	INDEX `active` (`active`) USING BTRE
)
COLLATE='utf8mb4_general_ci'
ENGINE=InnoDB;

-- Data training_credit_exchange_rate
INSERT INTO `training_credit_exchange_rate` (`credit`, `dollar`, `email`, `active`, `created_at`, `updated_at`) VALUES 
(5.00, 20.00, 'sbrouillete@paelo.ca', 1, '2025-09-11 16:48:02', '2025-09-12 02:53:52');

--
-- Table training_credit_purchase
--
CREATE TABLE `training_credit_purchase` (
	`id` INT(11) NOT NULL AUTO_INCREMENT,
	`company_id` INT(11) NOT NULL,
	`user_id` INT(11) NOT NULL,
	`credit` DECIMAL(10,2) NOT NULL DEFAULT '0.00',
	`amount` DECIMAL(10,2) NOT NULL DEFAULT '0.00',
	`date` DATE NOT NULL,
	`invoice_id` VARCHAR(64) NULL DEFAULT NULL COLLATE 'utf8mb4_general_ci',
	`invoice_number` VARCHAR(64) NULL DEFAULT NULL COLLATE 'utf8mb4_general_ci',
	`paid` TINYINT(4) NOT NULL DEFAULT '0',
	`invoice_url` VARCHAR(255) NULL DEFAULT NULL COLLATE 'utf8mb4_general_ci',
	`payment_url` VARCHAR(255) NULL DEFAULT NULL COLLATE 'utf8mb4_general_ci',
	`created_at` DATETIME NOT NULL DEFAULT current_timestamp(),
	`updated_at` DATETIME NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
	PRIMARY KEY (`id`) USING BTREE,
	INDEX `fk_credit_purchase_companies_company_id` (`company_id`) USING BTREE,
	INDEX `fk_credit_purchase_users_user_id` (`user_id`) USING BTREE,
	CONSTRAINT `fk_credit_purchase_companies_company_id` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT,
	CONSTRAINT `fk_credit_purchase_users_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT
)
COLLATE='utf8mb4_general_ci'
ENGINE=InnoDB;


--
-- Alter table group_company
--
ALTER TABLE `group_company` ADD `company_id` INT NULL DEFAULT NULL AFTER `name`;
ALTER TABLE `group_company` CHANGE `company_id` `parent_company_id` INT(11) NULL DEFAULT NULL;

--
-- Menu statistics
--
UPDATE `menus` SET `link` = '/{locale}/statistics/users', `status` = '0' WHERE `menus`.`id` = 66; 
UPDATE `menus` SET `link` = '/{locale}/statistics/trainings', `status` = '1' WHERE `menus`.`id` = 67;
*/

/*
--
-- Alter Table companies
--
ALTER TABLE `companies` ADD `is_parent_company` TINYINT NOT NULL DEFAULT '0' AFTER `is_admin_paid_training`;


--
-- Add new role
--
INSERT INTO `roles` (`id`, `name`, `status`, `created_at`, `updated_at`) VALUES ('8', 'Training administrator', '1', current_timestamp(), current_timestamp());


--
-- Update credit config
--
UPDATE `training_credit_exchange_rate` SET `dollar`=1 WHERE  `id`=1;
UPDATE `training_credit_exchange_rate` SET `email`='sbrouillete@paelo.ca' WHERE  `id`=1;

*/

--
-- Alter Table logs
--
-- ALTER TABLE `logs` ADD `object_id` INT(11) NULL DEFAULT NULL AFTER `comment`, ADD INDEX (`object_id`);


--
-- Alter Table users
--
ALTER TABLE users ADD subjob_id INT NULL DEFAULT NULL AFTER supervisor;

-- Requête SQL pour ajouter la colonne 'azure_id' et modifier 'email'
ALTER TABLE `users`
    -- 1. Ajoute la colonne 'azure_id' de type VARCHAR(255), qui peut être NULL, avec une contrainte UNIQUE.
    ADD COLUMN `azure_id` VARCHAR(255) NULL DEFAULT NULL COLLATE 'utf8mb4_unicode_ci' AFTER `id`,
    ADD UNIQUE INDEX `users_azure_id_unique` (`azure_id`) USING BTREE,