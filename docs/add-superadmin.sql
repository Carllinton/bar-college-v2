-- BAR College: promote the original administrator to super administrator.
-- Run once on a database imported from original.sql (phpMyAdmin SQL tab or the MySQL client).
-- original.sql itself stays unchanged. Safe to rerun: it only affects the `admins` account.
UPDATE usertbl SET user_type = 'superadmin' WHERE username = 'admins' AND user_type = 'admin';
