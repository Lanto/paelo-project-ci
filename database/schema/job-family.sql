
ALTER TABLE `users` ADD `job_family_id` INT NULL DEFAULT NULL AFTER `seniority_date`;


INSERT INTO `menus` (`id`, `menu_level1`, `menu_level2`, `menu_level3`, `position`, `number`, `icon`, `link`, `status`, `created_at`, `updated_at`) 
VALUES (NULL, 'management', 'clasify_and_organise', 'job_family', 'LEFT', '46', 'eos-icons:cluster-management-outlined', '/{locale}/management/clasify_and_organise/job_family', '1', '2026-02-11 03:44:00', '2026-02-11 03:44:00');


INSERT INTO `roles_menus` (`role_id`, `menu_id`)
SELECT 1 AS `role_id`, id AS `menu_id` FROM `menus` WHERE `menu_level2` = 'clasify_and_organise' AND `menu_level3` = 'job_family';


CREATE TABLE `jobs_family` (
	`id` INT(11) NOT NULL AUTO_INCREMENT,
	`name` VARCHAR(100) NOT NULL COLLATE 'utf8mb4_general_ci',
	`company_id` INT(11) NULL DEFAULT NULL,
	`created_at` DATETIME NOT NULL DEFAULT current_timestamp(),
	`updated_at` DATETIME NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
	PRIMARY KEY (`id`) USING BTREE,
	UNIQUE INDEX `functions` (`name`, `company_id`) USING BTREE,
	INDEX `job_family_companies_fk` (`company_id`) USING BTREE
)
COMMENT='job family'
COLLATE='utf8mb4_general_ci'
ENGINE=InnoDB
AUTO_INCREMENT=10000001;


INSERT INTO `admin_view` (`id`, `company_id`, `column_name`, `full_name`, `visible`, `visible_total`, `visible_users`, `visible_results`, `created_at`, `updated_at`) 
VALUES (NULL, NULL, 'job_family_id', 'Job family', '0', '0', '0', '0', '2026-01-24 03:39:26', '2026-01-24 03:40:31');

INSERT INTO `admin_view` (`id`, `company_id`, `column_name`, `full_name`, `visible`, `visible_total`, `visible_users`, `visible_results`, `created_at`, `updated_at`) 
VALUES (NULL, NULL, 'supervisor', 'Supervisor', '0', '0', '0', '0', '2026-01-24 03:39:26', '2026-01-24 03:40:31');


DELETE FROM `admin_view` WHERE `company_id` IS NOT NULL;
