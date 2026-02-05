-- Ajouter la colonne sub_job_id à la table admin_view

INSERT INTO `admin_view` (`id`, `company_id`, `column_name`, `full_name`, `visible`, `visible_total`, `visible_users`, `visible_results`, `created_at`, `updated_at`) 
VALUES (NULL, NULL, 'sub_job_id', 'Sub Position', '1', '1', '1', '1', NOW(), NOW());

