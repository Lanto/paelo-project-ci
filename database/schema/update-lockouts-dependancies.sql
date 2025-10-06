INSERT INTO menus
(menu_level1, menu_level2, menu_level3, `position`, `number`, icon, link, status, created_at, updated_at)
VALUES('management', 'gestion_lockouts', 'statistics', 'LEFT', 58, 'mdi:file-graph-outline', '/{locale}/lockouts/statistics', 1, '2024-10-07 23:00:44.000', '2025-09-15 00:45:40.000');

INSERT INTO roles_menus
(role_id, menu_id, created_at, updated_at)
VALUES(1, 10000004, '2025-06-30 03:44:00.000', '2025-06-30 03:44:00.000');

INSERT INTO menus
(menu_level1, menu_level2, menu_level3, `position`, `number`, icon, link, status, created_at, updated_at)
VALUES('management', 'gestion_lockouts', 'users', 'LEFT', 58, 'solar:user-id-broken', '/{locale}/lockouts/users', 1, '2024-10-07 23:00:44.000', '2025-09-15 00:45:40.000');

INSERT INTO roles_menus
(role_id, menu_id, created_at, updated_at)
VALUES(1, 10000005, '2025-06-30 03:44:00.000', '2025-06-30 03:44:00.000');

INSERT INTO menus
(menu_level1, menu_level2, menu_level3, `position`, `number`, icon, link, status, created_at, updated_at)
VALUES('management', 'gestion_lockouts', 'history', 'LEFT', 58, 'radix-icons:activity-log', '/{locale}/lockouts/history', 1, '2024-10-07 23:00:44.000', '2025-09-15 00:45:40.000');

INSERT INTO roles_menus
(role_id, menu_id, created_at, updated_at)
VALUES(1, 10000006, '2025-06-30 03:44:00.000', '2025-06-30 03:44:00.000');