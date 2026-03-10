
SET @id_training_requests = (SELECT `id` FROM `menus` WHERE `menus`.`menu_level1` = 'trainings' AND `menus`.`menu_level2` = 'training_management' AND `menus`.`menu_level3` = 'training_requests' LIMIT 1);
SET @number_training_purchase = (SELECT `number` FROM `menus` WHERE `menus`.`menu_level1` = 'trainings' AND `menus`.`menu_level2` = 'training_purchase' LIMIT 1);

UPDATE `menus` SET `menu_level3` = NULL WHERE `menus`.`id` = @id_training_requests;

UPDATE `menus` SET `menu_level2` = 'training_requests' WHERE `menus`.`id` = @id_training_requests;

UPDATE `menus` SET `status` = '1' WHERE `menus`.`id` = @id_training_requests;

UPDATE `menus` SET `number` = @number_training_purchase WHERE `menus`.`id` = @id_training_requests AND @number_training_purchase IS NOT NULL;

REPLACE INTO `roles_menus` (`role_id`, `menu_id`) VALUES (1, @id_training_requests);
REPLACE INTO `roles_menus` (`role_id`, `menu_id`) VALUES (2, @id_training_requests);
REPLACE INTO `roles_menus` (`role_id`, `menu_id`) VALUES (5, @id_training_requests);


ALTER TABLE `training_demand` CHANGE `location` `training_location_id` INT NULL DEFAULT NULL;
