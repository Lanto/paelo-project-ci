/*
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


--
-- Ajout colonne da la table `forms`
--
ALTER TABLE `forms` ADD `contractor_assign` TINYINT NOT NULL DEFAULT '0' AFTER `is_archived`, 
    ADD `is_supervisor` TINYINT NOT NULL DEFAULT '0' AFTER `contractor_assign`;

--
-- Ajout colonne da la table `user_formss`
--
ALTER TABLE `user_forms` ADD `is_submitted` TINYINT NOT NULL DEFAULT '0' AFTER `signature_s`;


*/
--
-- Structure de la table `training_signers`
--

CREATE TABLE `training_signers` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `company_id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Index pour la table `training_signers`
--
ALTER TABLE `training_signers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `company_id` (`company_id`),
  ADD KEY `user_id` (`user_id`);

--
-- AUTO_INCREMENT pour la table `training_signers`
--
ALTER TABLE `training_signers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;


/*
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
*/


--
-- Structure de la table `user_training_queue`
--

CREATE TABLE `user_training_queue` (
  `id` int(11) NOT NULL,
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
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Index pour la table `user_training_queue`
--
ALTER TABLE `user_training_queue`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT pour la table `user_training_queue`
--
ALTER TABLE `user_training_queue`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;

