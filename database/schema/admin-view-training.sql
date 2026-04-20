
-- Mise à jour
UPDATE `admin_view_training` SET `visible_trainings` = 1 WHERE `column_name` = 'equipement_id';
UPDATE `admin_view_training` SET `visible_results` = 1 WHERE `column_name` = 'equipement_id';
UPDATE `admin_view_training` SET `visible_dashboard` = 1 WHERE `column_name` = 'equipement_id';
UPDATE `admin_view_training` SET `visible_folder` = 0 WHERE `column_name` = 'equipement_id';


-- Insertion
INSERT INTO `admin_view_training` (`id`, `company_id`, `column_name`, `full_name`, `visible_trainings`, `visible_results`, `visible_dashboard`, `visible_folder`, `created_at`, `updated_at`) 
VALUES (NULL, NULL, 'training_department_id', 'Department', 1, 1, 1, 1, NOW(), NOW());

INSERT INTO `admin_view_training` (`id`, `company_id`, `column_name`, `full_name`, `visible_trainings`, `visible_results`, `visible_dashboard`, `visible_folder`, `created_at`, `updated_at`) 
VALUES (NULL, NULL, 'training_subdepartment_id', 'SubDepartment', 1, 1, 1, 1, NOW(), NOW());

INSERT INTO `admin_view_training` (`id`, `company_id`, `column_name`, `full_name`, `visible_trainings`, `visible_results`, `visible_dashboard`, `visible_folder`, `created_at`, `updated_at`) 
VALUES (NULL, NULL, 'training_location_id', 'Location/Division', 0, 0, 1, 0, NOW(), NOW());


-- Suppression
DELETE FROM `admin_view_training` WHERE `company_id` IS NOT NULL;
