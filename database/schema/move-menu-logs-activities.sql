-- Move menu logs activities to the last position, update id if needed

UPDATE menus
SET `number`=127
WHERE id=10000001;