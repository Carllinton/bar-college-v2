-- BAR College: add a dedicated super administrator account named `superadmin`.
-- original.sql stays unchanged; run this once after importing it.
--
-- 1. Put a password of 8 to 11 characters between the quotes below.
--    Do not commit the edited file; this repository is public.
-- 2. Run it in phpMyAdmin's SQL tab or the MySQL client.
--
-- Nothing is inserted if the password is blank or the wrong length,
-- or if a `superadmin` username already exists, so it is safe to rerun.
SET @password = '';

INSERT INTO usertbl (username, password, fullname, user_type)
SELECT 'superadmin', @password, 'Super Administrator', 'superadmin'
FROM DUAL
WHERE CHAR_LENGTH(@password) BETWEEN 8 AND 11
  AND NOT EXISTS (SELECT 1 FROM usertbl WHERE username = 'superadmin');

SELECT ID, username, fullname, user_type FROM usertbl WHERE username = 'superadmin';
