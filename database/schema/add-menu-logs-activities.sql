INSERT INTO menus
(menu_level1, menu_level2, menu_level3, `position`, `number`, icon, link, status, created_at, updated_at)
VALUES('logs', '', '', 'LEFT', 1, 'radix-icons:activity-log', '/{locale}/admin/logs', 1, '2025-06-30 03:44:00.000', '2025-06-30 03:44:00.000');

INSERT INTO roles_menus
(role_id, menu_id, created_at, updated_at)
VALUES(1, 109, '2025-06-30 03:44:00.000', '2025-06-30 03:44:00.000');