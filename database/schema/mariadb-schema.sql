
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
