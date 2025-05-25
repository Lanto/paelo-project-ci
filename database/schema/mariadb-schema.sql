
--
-- Maj pour la table `track_record`
--

ALTER TABLE `track_record` ADD `answer` VARCHAR(255) NULL DEFAULT NULL AFTER `question`;


--
-- Ajout colonne pour la file d'attente `live_readings`
--
ALTER TABLE `live_readings` ADD `queue` INT NOT NULL DEFAULT '0' AFTER `duration`;


--
-- Ajout colonne da la table `presentiel`
--
ALTER TABLE `presentiel` ADD `show_to_calendar` TINYINT NULL DEFAULT '1' AFTER `migration_id`;
