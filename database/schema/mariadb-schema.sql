
UPDATE `menus` SET `link` = '/{locale}/trainings/live-reading' WHERE `menus`.`id` = 5;

INSERT INTO `platforms` (`id`, `type`, `created_at`, `updated_at`) VALUES ('5', 'Meeting / Presentation', current_timestamp(), current_timestamp());

DROP TABLE IF EXISTS `matricule`;
CREATE TABLE `matricule` (
  `id` int(11) NOT NULL,
  `company_id` int(11) DEFAULT NULL,
  `counter` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;



ALTER TABLE `instructors`
	CHANGE COLUMN `user_id` `user_id` INT NOT NULL DEFAULT 0 COLLATE 'utf8mb4_unicode_ci' AFTER `user_training_id`,
	CHANGE COLUMN `created_at` `created_at` DATETIME NULL DEFAULT CURRENT_TIMESTAMP() AFTER `lname`,
	CHANGE COLUMN `updated_at` `updated_at` DATETIME NULL DEFAULT CURRENT_TIMESTAMP() ON UPDATE CURRENT_TIMESTAMP() AFTER `created_at`,
	ADD UNIQUE INDEX `user_training_id_user_id` (`user_training_id`, `user_id`);

ALTER TABLE `supervisors`
	DROP INDEX `id`,
	DROP INDEX `user_training_id`,
	DROP INDEX `user_id`;

ALTER TABLE `supervisors`
	CHANGE COLUMN `user_id` `user_id` INT NOT NULL DEFAULT 0 COLLATE 'utf8mb4_unicode_ci' AFTER `user_training_id`,
	CHANGE COLUMN `created_at` `created_at` DATETIME NULL DEFAULT CURRENT_TIMESTAMP() AFTER `lname`,
	CHANGE COLUMN `updated_at` `updated_at` DATETIME NULL DEFAULT CURRENT_TIMESTAMP() ON UPDATE CURRENT_TIMESTAMP() AFTER `created_at`,
	ADD UNIQUE INDEX `user_training_id_user_id` (`user_training_id`, `user_id`);

CREATE TABLE `instructors` (
	`id` INT(11) NOT NULL AUTO_INCREMENT,
	`user_training_id` INT(11) NOT NULL,
	`user_id` INT(11) NOT NULL DEFAULT '0',
	`prime` TINYINT(1) NULL DEFAULT '0',
	`fname` VARCHAR(60) NOT NULL COLLATE 'utf8mb4_unicode_ci',
	`lname` VARCHAR(60) NOT NULL COLLATE 'utf8mb4_unicode_ci',
	`created_at` DATETIME NULL DEFAULT current_timestamp(),
	`updated_at` DATETIME NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
	PRIMARY KEY (`id`) USING BTREE,
	UNIQUE INDEX `user_training_id_user_id` (`user_training_id`, `user_id`) USING BTREE
)
COLLATE='utf8mb4_unicode_ci'
ENGINE=InnoDB;

CREATE TABLE `supervisors` (
	`id` INT(11) NOT NULL AUTO_INCREMENT,
	`user_training_id` INT(11) NOT NULL,
	`user_id` INT(11) NOT NULL DEFAULT '0',
	`prime` TINYINT(4) NULL DEFAULT '0',
	`fname` VARCHAR(60) NOT NULL COLLATE 'utf8mb4_unicode_ci',
	`lname` VARCHAR(60) NOT NULL COLLATE 'utf8mb4_unicode_ci',
	`created_at` DATETIME NULL DEFAULT current_timestamp(),
	`updated_at` DATETIME NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
	PRIMARY KEY (`id`) USING BTREE,
	UNIQUE INDEX `user_training_id_user_id` (`user_training_id`, `user_id`) USING BTREE
)
COLLATE='utf8mb4_unicode_ci'
ENGINE=InnoDB;
