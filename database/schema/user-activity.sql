
--
-- Structure de la table `user_activity`
--

CREATE TABLE `user_activity` (
  `id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `date` date NOT NULL,
  `active` int(11) NOT NULL,
  `inactive` int(11) NOT NULL,
  `temporary` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


--
-- Index pour la table `user_activity`
--
ALTER TABLE `user_activity`
  ADD PRIMARY KEY (`id`);


--
-- AUTO_INCREMENT pour la table `user_activity`
--
ALTER TABLE `user_activity`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;


--
-- Test Data pour la table `user_activity`
--
INSERT INTO `user_activity` (`id`, `company_id`, `date`, `active`, `inactive`, `temporary`, `created_at`, `updated_at`) VALUES (NULL, '1', '2026-01-18', '0', '2', '0', current_timestamp(), current_timestamp());
INSERT INTO `user_activity` (`id`, `company_id`, `date`, `active`, `inactive`, `temporary`, `created_at`, `updated_at`) VALUES (NULL, '1', '2026-01-17', '2', '3', '1', current_timestamp(), current_timestamp());
INSERT INTO `user_activity` (`id`, `company_id`, `date`, `active`, `inactive`, `temporary`, `created_at`, `updated_at`) VALUES (NULL, '1', '2026-01-16', '6', '4', '9', current_timestamp(), current_timestamp());
INSERT INTO `user_activity` (`id`, `company_id`, `date`, `active`, `inactive`, `temporary`, `created_at`, `updated_at`) VALUES (NULL, '1', '2026-01-15', '1', '3', '5', current_timestamp(), current_timestamp());
INSERT INTO `user_activity` (`id`, `company_id`, `date`, `active`, `inactive`, `temporary`, `created_at`, `updated_at`) VALUES (NULL, '1', '2026-01-20', '7', '2', '5', current_timestamp(), current_timestamp());
