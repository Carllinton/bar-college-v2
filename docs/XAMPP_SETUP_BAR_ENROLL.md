# BAR College v2 — XAMPP package (BAR_enroll)

This package uses the latest code from `main` with BAR_enroll as the local database name.

## Install

1. Extract the downloaded ZIP and rename the extracted top-level directory to `bar-college-v2`.
2. Copy `bar-college-v2` into your XAMPP `htdocs` folder, e.g. `C:\xampp\htdocs\bar-college-v2` or `C:\xampp_new\htdocs\bar-college-v2`.
3. Start **Apache** and **MySQL** in XAMPP.
4. Open phpMyAdmin. Import `original.sql` into your local MySQL server. The file now contains `CREATE DATABASE IF NOT EXISTS BAR_enroll;` and `USE BAR_enroll;`. It keeps the original tables, columns and seeded records.
5. `config/app.php` is included and defaults to MySQL at `127.0.0.1:3306`, database `BAR_enroll`, username `root`, blank password. Change this file if your MySQL connection differs.
6. Apache security configuration is in `server/apache-bar-college.conf`. Add a line to the end of your XAMPP `apache/conf/httpd.conf`: 
    `Include "C:/xampp/htdocs/bar-college-v2/server/apache-bar-college.conf"`
    If your XAMPP folder is `xampp_new`, use `C:/xampp_new/htdocs/bar-college-v2/server/apache-bar-college.conf` instead. Also edit the `<Directory>` filesystem path inside that included file to match where the folder was extracted.
7. Restart Apache. Open `http://localhost/bar-college-v2/`.
8. Check `http://localhost/bar-college-v2/original.sql` responds with 403 (do not expose the SQL on a public server).

## Initial demo logins

- Administrator: username `admins`, password `admins`.
- Student: username `dennis`, password `123456`.

## Superadmin

- The application contains the superadmin/admin/student roles.
- The original database has no superadmin account. Run `docs/add-superadmin.sql` in phpMyAdmin after import to promote the `admins` account. Or run `docs/add-superadmin-account.sql` after adding an 8–11 character, private demo password; do not commit this password to GitHub.
- No live Railway data or accounts are included in this ZIP.

## Notes

- All styling remains in `main.css`.
- Main folder file count is five: `conn.php`, `index.php`, `logout.php`, `main.css`, `original.sql`.
- The SQL file was changed **only** to create/select `BAR_enroll` and correct the database-name comment. Original table definitions and seed data remain unchanged.
- For classroom demo purposes only: the legacy schema stores passwords as plain text and limits them to 11 characters.
