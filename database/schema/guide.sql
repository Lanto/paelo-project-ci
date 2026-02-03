
--
-- Structure de la table `guide`
--

CREATE TABLE `guide` (
    `id` int(11) NOT NULL,
    `label` VARCHAR(255) NOT NULL,
    `filename` VARCHAR(255) DEFAULT NULL,
    `filepath` VARCHAR(255) DEFAULT NULL,
    `description` VARCHAR(255) NOT NULL,
    `videoname` VARCHAR(255) NOT NULL,
    `url` VARCHAR(255) NOT NULL,
    `role_id` INT NOT NULL,
    `authorized_role` VARCHAR(255) NOT NULL,
	`created_at` DATETIME NOT NULL DEFAULT current_timestamp(),
	`updated_at` DATETIME NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Index pour la table `guide`
--
ALTER TABLE `guide` ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT pour la table `guide`
--
ALTER TABLE `guide` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `guide` ADD `photoname` VARCHAR(255) NULL DEFAULT NULL AFTER `videoname`;
