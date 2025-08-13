
--
-- Insertion Menu Training Demande
--

INSERT INTO `menus` (`id`, `menu_level1`, `menu_level2`, `menu_level3`, `position`, `number`, `icon`, `link`, `status`, `created_at`, `updated_at`) 
VALUES (113, 'training_requests', NULL, NULL, 'LEFT', 4, 'solar:book-bookmark-minimalistic-outline', '/{locale}/training-demand', 1, '2025-07-25 07:02:39', '2025-07-25 04:02:57');


--
-- Alter Table Training Demande
--
ALTER TABLE `training_demand` CHANGE `location` `location_id` INT NULL DEFAULT NULL;
ALTER TABLE `training_demand` CHANGE `location_id` `training_location_id` INT NULL DEFAULT NULL;


UPDATE `menus` SET `id`=18, `menu_level1`='trainings', `menu_level2`='training_management', `menu_level3`='group_trainings', `position`='LEFT', `number`=11, `icon`='solar:book-bookmark-minimalistic-outline', `link`='/{locale}/training-group', `status`=1, `created_at`='2024-07-11 03:44:00', `updated_at`='2025-08-01 17:37:49' WHERE `id`=18;
UPDATE `menus` SET `id`=106, `menu_level1`='management', `menu_level2`='notification', `menu_level3`='training_reminder', `position`='LEFT', `number`=4, `icon`='streamline:send-email', `link`='/{locale}/trainings/reminder/create', `status`=1, `created_at`='2024-07-11 03:44:00', `updated_at`='2025-08-01 16:54:46' WHERE `id`=106;
UPDATE `menus` SET `id`=110, `menu_level1`='trainings', `menu_level2`='training_management', `menu_level3`='import_from_excel_training', `position`='LEFT', `number`=30, `icon`='stash:file-import-light', `link`='/{locale}/training/import', `status`=1, `created_at`='2025-06-03 11:10:13', `updated_at`='2025-08-01 17:04:13' WHERE `id`=110;
UPDATE `menus` SET `id`=96, `menu_level1`='management', `menu_level2`='gestion_lockouts', `menu_level3`='lockouts', `position`='LEFT', `number`=58, `icon`='material-symbols-light:flowsheet-outline', `link`='/{locale}/lockouts', `status`=1, `created_at`='2024-07-11 03:44:00', `updated_at`='2025-08-01 18:02:36' WHERE `id`=96;
UPDATE `menus` SET `id`=97, `menu_level1`='management', `menu_level2`='gestion_lockouts', `menu_level3`='mechanisms', `position`='LEFT', `number`=58, `icon`='mdi:settings-transfer', `link`='/{locale}/mechanisms', `status`=1, `created_at`='2024-10-07 23:00:44', `updated_at`='2025-08-01 18:03:38' WHERE `id`=97;
UPDATE `menus` SET `id`=98, `menu_level1`='management', `menu_level2`='gestion_lockouts', `menu_level3`='devices', `position`='LEFT', `number`=58, `icon`='material-symbols-light:device-hub-rounded', `link`='/{locale}/devices', `status`=1, `created_at`='2024-10-07 23:00:44', `updated_at`='2025-08-01 18:03:39' WHERE `id`=98;
UPDATE `menus` SET `id`=99, `menu_level1`='management', `menu_level2`='gestion_lockouts', `menu_level3`='notes', `position`='LEFT', `number`=58, `icon`='fluent-mdl2:edit-note', `link`='/{locale}/notes', `status`=1, `created_at`='2024-10-07 23:00:44', `updated_at`='2025-08-01 18:03:40' WHERE `id`=99;
UPDATE `menus` SET `id`=100, `menu_level1`='management', `menu_level2`='gestion_lockouts', `menu_level3`='trades', `position`='LEFT', `number`=58, `icon`='mdi:worker-outline', `link`='/{locale}/trades', `status`=1, `created_at`='2024-10-07 23:00:44', `updated_at`='2025-08-01 18:03:40' WHERE `id`=100;
UPDATE `menus` SET `id`=101, `menu_level1`='management', `menu_level2`='gestion_lockouts', `menu_level3`='energies', `position`='LEFT', `number`=58, `icon`='icon-park-outline:energy-socket', `link`='/{locale}/energies', `status`=1, `created_at`='2024-10-07 23:00:44', `updated_at`='2025-08-01 18:03:41' WHERE `id`=101;
UPDATE `menus` SET `id`=102, `menu_level1`='management', `menu_level2`='gestion_lockouts', `menu_level3`='positions', `position`='LEFT', `number`=58, `icon`='solar:target-line-duotone', `link`='/{locale}/positions', `status`=1, `created_at`='2024-10-07 23:00:44', `updated_at`='2025-08-01 18:03:41' WHERE `id`=102;
UPDATE `menus` SET `id`=103, `menu_level1`='management', `menu_level2`='gestion_lockouts', `menu_level3`='device_icons', `position`='LEFT', `number`=58, `icon`='arcticons:minimal-o-icon-pack', `link`='/{locale}/device_icons', `status`=1, `created_at`='2024-10-07 23:00:44', `updated_at`='2025-08-01 18:03:42' WHERE `id`=103;
UPDATE `menus` SET `id`=104, `menu_level1`='management', `menu_level2`='gestion_lockouts', `menu_level3`='instructions', `position`='LEFT', `number`=58, `icon`='fluent:lightbulb-checkmark-20-regular', `link`='/{locale}/instructions', `status`=1, `created_at`='2024-10-07 23:00:44', `updated_at`='2025-08-01 18:03:43' WHERE `id`=104;




UPDATE `roles` SET `id`=1, `name`='super_Trainer', `status`=1, `created_at`='2024-07-11 03:43:15', `updated_at`='2025-08-05 14:29:12' WHERE `id`=1;
UPDATE `roles` SET `id`=2, `name`='supervisor', `status`=1, `created_at`='2024-07-11 03:43:15', `updated_at`='2025-08-05 14:29:16' WHERE `id`=2;
UPDATE `roles` SET `id`=3, `name`='instructor', `status`=1, `created_at`='2024-07-11 03:43:15', `updated_at`='2025-08-05 14:29:20' WHERE `id`=3;
UPDATE `roles` SET `id`=4, `name`='trainee', `status`=1, `created_at`='2024-07-11 03:43:15', `updated_at`='2025-08-05 14:29:24' WHERE `id`=4;
UPDATE `roles` SET `id`=5, `name`='trainer', `status`=1, `created_at`='2024-07-11 03:43:15', `updated_at`='2025-08-05 14:29:28' WHERE `id`=5;
UPDATE `roles` SET `id`=6, `name`='contractor_responsible', `status`=1, `created_at`='2024-07-11 03:43:15', `updated_at`='2025-08-05 14:29:36' WHERE `id`=6;
UPDATE `roles` SET `id`=7, `name`='Administrator', `status`=1, `created_at`='2024-07-11 03:43:15', `updated_at`='2024-07-11 03:43:15' WHERE `id`=7;


CREATE TABLE `work_statuses` (
	`id` BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
	`name` VARCHAR(191) NOT NULL COLLATE 'utf8mb4_unicode_ci',
	`company_id` BIGINT(20) UNSIGNED NOT NULL,
	`created_at` TIMESTAMP NULL DEFAULT NULL,
	`updated_at` TIMESTAMP NULL DEFAULT NULL,
	PRIMARY KEY (`id`) USING BTREE
)
COLLATE='utf8mb4_unicode_ci'
ENGINE=InnoDB
AUTO_INCREMENT=7
;
--
ALTER TABLE `companies` ADD `code` VARCHAR(20) NULL DEFAULT NULL AFTER `approbation_process`;
ALTER TABLE `companies` CHANGE `code` `login_code` VARCHAR(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL;

INSERT INTO `work_statuses` (`id`, `name`, `company_id`, `created_at`, `updated_at`) VALUES (1, 'permanent', 1, '2025-08-13 18:12:41', '2025-08-13 18:25:23');
INSERT INTO `work_statuses` (`id`, `name`, `company_id`, `created_at`, `updated_at`) VALUES (2, 'permanent_part_time', 1, '2025-08-13 18:12:58', '2025-08-13 18:25:42');
INSERT INTO `work_statuses` (`id`, `name`, `company_id`, `created_at`, `updated_at`) VALUES (3, 'temporary_full_time', 1, '2025-08-13 18:25:57', '2025-08-13 18:25:57');
INSERT INTO `work_statuses` (`id`, `name`, `company_id`, `created_at`, `updated_at`) VALUES (4, 'temporary_part_time', 1, '2025-08-13 18:26:18', '2025-08-13 18:26:18');


INSERT INTO `menus` (`id`, `menu_level1`, `menu_level2`, `menu_level3`, `position`, `number`, `icon`, `link`, `status`, `created_at`, `updated_at`) VALUES (10000003, 'management', 'clasify_and_organise', 'works_status', 'LEFT', 32, 'eos-icons:cluster-management-outlined', '/{locale}/management/clasify_and_organise/employers', 1, '2024-07-11 03:44:00', '2024-11-05 13:56:55');
INSERT INTO `menus_access` (`id`, `super_trainer`, `trainer`, `supervisor`, `contractor_responsible`, `instructor`, `trainee`) VALUES (10000003, 'OUI', '', '', 'OUI', '', '');
INSERT INTO `roles_menus` (`id`, `role_id`, `menu_id`, `created_at`, `updated_at`) VALUES (10000003, 1, 10000003, '2025-06-10 10:11:24', '2025-06-10 10:11:24');
