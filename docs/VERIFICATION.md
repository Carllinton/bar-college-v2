# WinBAR academic redesign verification

Date: December 1, 2026 (Asia/Manila).

| Check | Result |
| --- | --- |
| Existing folder and file inventory | Preserved exactly; only existing files modified |
| Original SQL | Byte-for-byte unchanged; SHA-256 below |
| PHP syntax | All 60 PHP files on the deployment branch pass with PHP 8.4.28 |
| JavaScript syntax | Passed |
| Existing unit checks | 15 passed |
| Existing HTTP workflows | 108 passed on a disposable MariaDB 11.8.9 import |
| Root and XAMPP-style subfolder navigation | 633 checks passed at each location |
| Chromium UI checks | 83 passed |
| Automated accessibility checks | No axe-core violations on the tested pages/states for WCAG 2 A/AA, WCAG 2.1 AA and best-practice rules |
| Browser JavaScript errors | None observed |
| Responsive viewports | 320, 390, 768, 1024 and 1440 pixels checked |
| Print output | Sample enrollment produced one landscape A4 page; navigation/actions excluded |

The browser checks cover administrator and student dashboards, all six directories, grouped
student forms, subject/account forms, settings, request search and status filtering, empty results,
password visibility, confirmation cancellation/Escape/acceptance, deletion, new student account
and profile creation, subject selection and unit counts, enrollment submission, withdrawal
cancellation, registrar approval, printing, mobile focus containment/restoration, and navigation
without JavaScript. Desktop and phone screenshots were inspected. Contrast and narrow-screen
table overflow found during verification were corrected before the final run.

All record mutations in these checks used frontend forms on an isolated local test database.
No test fixtures, schema changes, or sample records were written to the deployed database.
The application services, repositories, database configuration, sessions and deployment rules
were preserved; only a user-facing error message changed in app/start.php.

The exact original SQL SHA-256 remains:

```text
4e4da37f246d5b237402baf6d808d88e3f93f3b6974aea288435ba96960ed932
```

These checks are not a full manual accessibility audit or a native Windows/XAMPP execution.
Use the existing Apache setup instructions on XAMPP. The original password-storage constraint
and other schema limits remain documented in MODERNIZATION_GUIDE.md and DATABASE_CONTRACT.md.

---

# Earlier verification — November 6, 2026

Date: November 6, 2026 (Asia/Manila).

## Completed

| Check | Result |
| --- | --- |
| PHP syntax checks across all pages and supporting code | Passed using PHP 8.3.6 |
| JavaScript syntax | Passed |
| Validation, parsing, escaping unit checks | 15 passed |
| Direct-page HTTP workflow checks | 108 passed using PHP 8.3.6 and MariaDB 10.11.7 |
| Exact main-folder file inventory | `conn.php`, `index.php`, `logout.php`, `main.css`, `original.sql` only |
| Public page relocation | 22 admin pages, 4 student pages, and 2 shared pages moved to their subfolders |
| Root CSS and relocated JavaScript/favicon | All served successfully |
| Navigation and link checks at web root | Passed: 513 assertions |
| Navigation and link checks in `/bar-college-v2/` | Passed: 513 assertions |
| Main-folder SQL and private source protection | HTTP 403 using the supplied development-server gatekeeper |
| SQL preservation | Exact SHA-256 match with the uploaded SQL |
| Database schema before/after workflow tests | No change to columns, types, defaults, keys, charsets, collations, or engines |
| PHP application log during HTTP tests | No application warnings, notices, fatal errors, or incident entries |

The 108 HTTP checks include CRUD for all six administrator directories, separate create/edit screens, original/new login, password changes, CSRF rejection, escaped output, field limits, schedule relationship guards, ownership and role checks, subject selection, server-owned enrollment identity/status/units, duplicate prevention, withdrawal, approval, pending correction/removal, protected approved history, and GET rejection for the logout action.

All test writes were submitted through the relocated physical PHP pages on a **disposable database import**. They did not modify the original ZIP, original SQL file, Version 1 package, or the user's installation. Test fixtures are not included in the delivered `original.sql`.

Original SQL SHA-256:

```text
4e4da37f246d5b237402baf6d808d88e3f93f3b6974aea288435ba96960ed932
```

## Earlier verification limitations (superseded for the redesigned UI)

The initial November 6 package was not visually verified because the earlier browser environment could not launch. The December 1 redesign has since been checked in Chromium as described above.

Follow `DEMO_AND_TESTING.md` to repeat checks in your own browser.

XAMPP/Apache on Windows was not executed here. The PHP development-server access rules were tested. On Apache, include `server/apache-bar-college.conf` using the instructions in `docs/README.md` and verify the access restrictions locally; requesting `original.sql` through the website must return 403.

Public deployment, load testing, crash recovery, and secure credential storage are not certified. The unchanged 11-character plaintext password field remains a documented limitation.
