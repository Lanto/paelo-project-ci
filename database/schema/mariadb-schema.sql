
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


/*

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

*/

--
-- Alter Table companies
--
ALTER TABLE `companies` ADD `code` VARCHAR(20) NULL DEFAULT NULL AFTER `approbation_process`;
ALTER TABLE `companies` CHANGE `code` `login_code` VARCHAR(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL;


--
-- Trigger before update
--
CREATE TRIGGER `users_before_update` BEFORE UPDATE ON `users` FOR EACH ROW SET NEW.last_login = DATE(NEW.last_login_at);


--
-- Alter Table companies
--
ALTER TABLE `companies` ADD `custom_theme_colors` VARCHAR(20) NULL DEFAULT NULL AFTER `login_code`;

--
-- Alter Table users_settings
--
ALTER TABLE `users_settings` CHANGE `color_theme` `color_theme` ENUM('Blue_Theme','Aqua_Theme','Purple_Theme','Green_Theme','Cyan_Theme','Orange_Theme','Custom_Theme') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'Blue_Theme';


--
-- Alter Table training
--
ALTER TABLE `training` ADD `signature_required` TINYINT NOT NULL DEFAULT '0' AFTER `is_archived`;

--
-- Alter Table user_training
--
ALTER TABLE `user_training` ADD `signature` TEXT NULL DEFAULT NULL AFTER `reassigned`;


--
-- Maj pour la table `routes`
--
ALTER TABLE `routes` CHANGE `method` `method` VARCHAR(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL;
ALTER TABLE `routes` CHANGE `name` `name` VARCHAR(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL;
ALTER TABLE `routes` ADD UNIQUE(`name`);

-- --------------------------------------------------------

--
-- Structure de la table `permissions`
--

CREATE TABLE `permissions` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `description` varchar(100) NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `description`, `status`, `created_at`, `updated_at`) VALUES
(1, 'act_as_super_trainer', 'Action as Super Trainer', 1, '2025-06-21 03:43:15', '2025-06-21 03:43:15'),
(2, 'act_as_supervisor', 'Action as Supervisor', 1, '2025-06-21 03:43:15', '2025-06-21 03:43:15'),
(3, 'act_as_instructor', 'Action as Instructor', 1, '2025-06-21 03:43:15', '2025-06-21 03:43:15'),
(4, 'act_as_trainee', 'Action as Trainee', 1, '2025-06-21 03:43:15', '2025-06-21 03:43:15'),
(5, 'act_as_trainer', 'Action as Trainer', 1, '2025-06-21 03:43:15', '2025-06-21 03:43:15'),
(6, 'act_as_contractor', 'Action as Contractor responsible', 1, '2025-06-21 03:43:15', '2025-06-21 03:43:15'),
(7, 'act_as_admin', 'Action as Administrator', 1, '2025-06-21 03:43:15', '2025-06-21 03:43:15'),
(8, 'remote_access', 'Remote access', 1, '2025-06-21 03:43:15', '2025-06-21 03:43:15');

-- --------------------------------------------------------

--
-- Structure de la table `roles_permissions`
--

CREATE TABLE `roles_permissions` (
  `id` int(11) NOT NULL,
  `role_id` int(11) NOT NULL,
  `permission_id` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `roles_permissions`
--

INSERT INTO `roles_permissions` (`id`, `role_id`, `permission_id`, `created_at`, `updated_at`) VALUES
(1, 1, 1, '2024-06-11 16:44:03', '2024-06-11 16:44:03'),
(2, 2, 2, '2024-06-11 16:44:03', '2024-06-11 16:44:03'),
(3, 3, 3, '2024-06-11 16:44:03', '2024-06-11 16:44:03'),
(4, 4, 4, '2024-06-11 16:44:03', '2024-06-11 16:44:03'),
(5, 5, 5, '2024-06-11 16:44:03', '2024-06-11 16:44:03'),
(6, 6, 6, '2024-06-11 16:44:03', '2024-06-11 16:44:03'),
(7, 7, 7, '2024-06-11 16:44:03', '2024-06-11 16:44:03');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `roles_permissions`
--
ALTER TABLE `roles_permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `role_id_2` (`role_id`,`permission_id`),
  ADD KEY `permission_id` (`permission_id`),
  ADD KEY `role_id` (`role_id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT pour la table `roles_permissions`
--
ALTER TABLE `roles_permissions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `roles_permissions`
--
ALTER TABLE `roles_permissions`
  ADD CONSTRAINT `roles_permissions_ibfk_1` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`),
  ADD CONSTRAINT `roles_permissions_ibfk_2` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`);