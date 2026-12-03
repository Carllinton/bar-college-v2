# BAR College v2 — XAMPP package (BAR_enroll)

This package uses the latest code from `main` with BAR_enroll as the local database name.

## Install

1. Extract the downloaded ZIP and rename the extracted top-level directory to `bar-college-v2`.
2. Copy `bar-college-v2` into your XAMPP `htdocs` folder, e.g. `C:\xampp\htdocs\bar-college-v2` or `C:\xampp_new\htdocs\bar-college-v2`.
3. Start **Apache** and **MySQL** in XAMPP.
4. Open phpMyAdmin. Import `original.sql` into your local MySQL server. The file now contains `CREATE DATABASE IF NOT EXISTS BAR_enroll;` and `USE BAR_enroll;`. It preserves the original table structures and existing seed records, and includes a separate Superadmin account with a fixed classroom-demo password.
5. `config/app.php` is included and defaults to MySQL at `127.0.0.1:3306`, database `BAR_enroll`, username `root`, blank password. Change this file if your MySQL connection differs.
6. Apache security configuration is in `server/apache-bar-college.conf`. Add a line to the end of your XAMPP `apache/conf/httpd.conf`: 
    `Include "C:/xampp/htdocs/bar-college-v2/server/apache-bar-college.conf"`
    If your XAMPP folder is `xampp_new`, use `C:/xampp_new/htdocs/bar-college-v2/server/apache-bar-college.conf` instead. Also edit the `<Directory>` filesystem path inside that included file to match where the folder was extracted.
7. Restart Apache. Open `http://localhost/bar-college-v2/`.
8. Check `http://localhost/bar-college-v2/original.sql` responds with 403 (do not expose the SQL on a public server).

## If the portal does not load on another computer

1. Open the BAR College `pages/system-check.php` address in the same browser, for example:
   `http://localhost/bar-college-v2/pages/system-check.php`.
   If installed in nested folders, keep that same prefix: `http://localhost/your/folders/bar-college-v2/pages/system-check.php`.
2. The page checks PHP version (8.2+), required PHP extensions (`pdo_mysql`, `mbstring`, `ctype`), session storage, database connectivity, seven tables and demo account roles. It is read-only and accessible only from localhost.
3. If the checks report **database not found / missing tables**, open phpMyAdmin and import `original.sql` into a **fresh empty** `BAR_enroll` database. Do not re-import over a populated database because the seed rows can conflict with existing data.
4. If MySQL connection fails, the app now also checks common local ports 3306, 3307 and 3308. Review `config/app.php` only if the diagnostic page reports an error. Do not change XAMPP's global settings just for this system.
5. If PHP is older than 8.2, upgrade XAMPP/PHP. If an extension is disabled, enable the relevant extension in XAMPP's active `php.ini` and restart Apache.
6. The portal supports installations in nested folders with spaces in their URLs (like `Student%20Output/Finals/.../bar-college-v2`).

The page should work on supported Windows XAMPP installations, but no ZIP can guarantee operation without the PHP and MySQL requirements. The standalone diagnostic page identifies environment-specific blockers without disclosing credentials.

## Initial demo logins

- **Superadmin**: username `superadmin`, password `admin123` (fixed classroom demo credential for fresh imports).
- **Admin / Teacher**: username `admins`, password `admins`.
- **Student / Learner**: username `dennis`, password `123456`.

## Superadmin password

For fresh `BAR_enroll` imports, sign in with username `superadmin` and password `admin123`. The password is stored as a literal in the seed, so importing on another computer will not generate a different password.

**Existing installations:** A database you imported previously keeps its already-saved password. To change just the existing local Superadmin account without reinstalling or losing data, select `BAR_enroll` in phpMyAdmin and run:

```sql
UPDATE usertbl
SET password = 'admin123'
WHERE username = 'superadmin' AND user_type = 'superadmin';
```

This fixed password is publicly documented and appropriate only for a disposable classroom demonstration on localhost. Do not use it for publicly accessible systems or reuse it for real accounts.

**Role values in the unchanged table** are `superadmin`, `admin`, and `student`. They display as **Superadmin**, **Admin / Teacher**, and **Student / Learner**, respectively. The full display labels are not stored in `user_type`, whose maximum length is 11.

- Do **not** run `docs/add-superadmin.sql` on a fresh import; it promotes the existing `admins` account and is unnecessary when the separate `superadmin` account already exists.
- No live Railway data or accounts are included in this ZIP.

## Notes

- All styling remains in `main.css`.
- Main folder file count is five: `conn.php`, `index.php`, `logout.php`, `main.css`, `original.sql`.
- The SQL file creates/selects `BAR_enroll` and includes one new Superadmin seed account with the fixed demo password `admin123`. The existing tables, columns and two original demo accounts are unchanged.
- For classroom demo purposes only: the legacy schema stores passwords as plain text and limits them to 11 characters.
