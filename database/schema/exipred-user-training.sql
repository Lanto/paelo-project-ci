
UPDATE `menus` SET `menu_level2` = 'formation_assignier' WHERE `menus`.`menu_level3` = 'expired_trainings';

UPDATE `menus` SET `status` = '1' WHERE `menus`.`menu_level3` = 'expired_trainings';

UPDATE `menus` SET `link` = '/{locale}/user-training/expired' WHERE `menus`.`menu_level3` = 'expired_trainings';

ALTER TABLE `user_training` ADD `expired` TINYINT NULL DEFAULT NULL AFTER `reassigned`;
