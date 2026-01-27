
DELETE FROM `admin_view` WHERE `column_name` = 'company_id' AND `full_name` = 'Company ID';

UPDATE `admin_view` SET `visible` = 1, `visible_total` = 1, `visible_users` = 1, `visible_results` = 1 WHERE `column_name` NOT IN ('nap', 'port_attach_id', 'company_id');

INSERT INTO `admin_view` (`id`, `company_id`, `column_name`, `full_name`, `visible`, `visible_total`, `visible_users`, `visible_results`, `created_at`, `updated_at`) 
VALUES (NULL, NULL, 'nap', 'NAS', '0', '0', '0', '0', NOW(), NOW());

INSERT INTO `admin_view` (`id`, `company_id`, `column_name`, `full_name`, `visible`, `visible_total`, `visible_users`, `visible_results`, `created_at`, `updated_at`) 
VALUES (NULL, NULL, 'port_attach_id', 'Port attach', '0', '0', '0', '0', NOW(), NOW());

UPDATE `admin_view` SET `visible` = 0 WHERE `column_name` IN ('lang', 'department_id', 'work_id', 'sex', 'company_id');

UPDATE `admin_view` SET `visible_total` = 0 WHERE `column_name` IN ('company_id');

UPDATE `admin_view` SET `visible_users` = 0 WHERE `column_name` IN ('work_id', 'sex', 'team_id', 'section_id', 'company_id');

UPDATE `admin_view` SET `visible_results` = 0 WHERE `column_name` IN ('work_id', 'section_id', 'company_id');

DELETE FROM `admin_view` WHERE company_id IS NOT NULL;
