<?php
/**
 * Read-only local XAMPP preflight. Standalone so it works even when app/start.php
 * cannot boot. Only requests originating on this same computer may access it.
 * No credentials, hashes, or PHP configuration dumps are displayed.
 */
$client = isset($_SERVER['REMOTE_ADDR']) ? (string) $_SERVER['REMOTE_ADDR'] : '';
if (!in_array($client, array('127.0.0.1', '::1', '::ffff:127.0.0.1'), true)) {
    http_response_code(403);
    exit('This setup check is only available on localhost.');
}
header('Content-Type: text/html; charset=UTF-8');
header('Cache-Control: no-store');
header('X-Robots-Tag: noindex, nofollow');
header('X-Content-Type-Options: nosniff');

function check_escape($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
$results = array();
$addCheck = function ($status, $name, $details) use (&$results) {
    $results[] = array('status' => $status, 'name' => $name, 'details' => $details);
};

$addCheck(
    PHP_VERSION_ID >= 80200 ? 'PASS' : 'FAIL',
    'PHP version',
    'Detected PHP ' . PHP_VERSION . '. BAR College requires PHP 8.2 or newer. Upgrade XAMPP when this check fails.'
);
foreach (array('pdo_mysql', 'mbstring', 'ctype') as $extension) {
    $ok = extension_loaded($extension);
    $addCheck(
        $ok ? 'PASS' : 'FAIL',
        'PHP extension: ' . $extension,
        $ok ? 'Enabled' : 'Missing. In XAMPP Control Panel open Apache > Config > PHP (php.ini), enable extension=' .
            $extension . ' (if provided), save, and restart Apache.'
    );
}

$sessionPath = (string) ini_get('session.save_path');
if ($sessionPath === '') {
    $sessionPath = sys_get_temp_dir();
}
if (strpos($sessionPath, ';') !== false) {
    $sessionPath = substr($sessionPath, strrpos($sessionPath, ';') + 1);
}
$sessionOK = is_dir($sessionPath) && is_writable($sessionPath);
$addCheck(
    $sessionOK ? 'PASS' : 'FAIL',
    'PHP session storage',
    $sessionOK ? 'The session directory is writable.' :
        'PHP cannot write session files. Set session.save_path to a writable folder in php.ini, then restart Apache.'
);

$root = dirname(__DIR__);
$configPath = $root . '/config/app.php';
if (!is_file($configPath)) {
    $addCheck('FAIL', 'Database configuration', 'Missing config/app.php. Copy config/app.example.php to config/app.php.');
    $database = null;
} else {
    try {
        $settings = require $configPath;
        $database = isset($settings['database']) && is_array($settings['database'])
            ? $settings['database'] : null;
        $addCheck(
            $database !== null ? 'PASS' : 'FAIL',
            'Database configuration',
            $database !== null ? 'config/app.php loaded.' : 'config/app.php does not contain the database array.'
        );
    } catch (Throwable $error) {
        $database = null;
        $addCheck('FAIL', 'Database configuration', 'Unable to load config/app.php. Check its PHP syntax.');
    }
}

if ($database !== null && extension_loaded('pdo_mysql')) {
    $host = isset($database['host']) ? (string) $database['host'] : '127.0.0.1';
    $name = isset($database['name']) ? (string) $database['name'] : '';
    $username = isset($database['username']) ? (string) $database['username'] : '';
    $password = isset($database['password']) ? (string) $database['password'] : '';
    $port = isset($database['port']) ? (int) $database['port'] : 3306;
    $isLocalHost = in_array(strtolower($host), array('localhost', '127.0.0.1', '::1'), true);
    $ports = $isLocalHost ? array_values(array_unique(array($port, 3306, 3307, 3308))) : array($port);
    $pdo = null;
    $connectedPort = null;
    $lastError = null;
    foreach ($ports as $candidate) {
        try {
            $pdo = new PDO(
                sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4', $host, $candidate, $name),
                $username,
                $password,
                array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_TIMEOUT => 2)
            );
            $connectedPort = $candidate;
            break;
        } catch (PDOException $error) {
            $lastError = $error;
        }
    }
    if ($pdo !== null) {
        $addCheck(
            'PASS',
            'MySQL connection',
            'Connected to database ' . $name . ' on port ' . $connectedPort .
                '. The password is never displayed.'
        );
        try {
            $tables = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
            $expected = array('courses_tbl', 'sched_tbl', 'sections_tbl', 'studenttbl', 'student_subject', 'subjecttbl', 'usertbl');
            $missing = array_diff($expected, $tables);
            if (count($missing) > 0) {
                $addCheck(
                    'FAIL',
                    'Database tables',
                    'Missing: ' . implode(', ', $missing) . '. Import original.sql into a fresh BAR_enroll database.'
                );
            } else {
                $addCheck('PASS', 'Database tables', 'All seven expected tables are available.');
                $accounts = $pdo->query("SELECT username, user_type FROM usertbl WHERE username IN ('superadmin','admins','dennis')")
                    ->fetchAll(PDO::FETCH_ASSOC);
                $seen = array();
                foreach ($accounts as $account) {
                    $seen[$account['username']] = $account['user_type'];
                }
                $expectedRoles = array('superadmin' => 'superadmin', 'admins' => 'admin', 'dennis' => 'student');
                $rolesOK = true;
                foreach ($expectedRoles as $login => $role) {
                    if (!isset($seen[$login]) || $seen[$login] !== $role) {
                        $rolesOK = false;
                    }
                }
                $addCheck(
                    $rolesOK ? 'PASS' : 'WARN',
                    'Demo accounts',
                    $rolesOK ? 'The Superadmin, Admin / Teacher, and Student / Learner accounts exist.' :
                        'Some default accounts are missing or have different roles. Check whether you imported the latest original.sql. Existing data was not changed.'
                );
            }
        } catch (Throwable $error) {
            $addCheck('FAIL', 'Database tables', 'Unable to read the tables. Check imported database and MySQL privileges.');
        }
    } else {
        $errorNumber = $lastError instanceof PDOException ? (int) ($lastError->errorInfo[1] ?? 0) : 0;
        switch ($errorNumber) {
            case 1045:
                $detail = 'MySQL rejected the username/password. Update config/app.php to match the professor\'s MySQL user and password.';
                break;
            case 1049:
                $detail = 'The database ' . $name . ' does not exist on the available MySQL server. Import original.sql in phpMyAdmin.';
                break;
            case 2002:
            case 2003:
                $detail = 'MySQL is not running, or its port is different. Start MySQL in the XAMPP Control Panel and check config/app.php. Common ports 3306, 3307, and 3308 were tried.';
                break;
            default:
                $detail = 'Could not connect to MySQL. Check XAMPP, the database name, and config/app.php. MySQL error code: ' . $errorNumber . '.';
        }
        $addCheck('FAIL', 'MySQL connection', $detail);
    }
}

if (getenv('APP_ENV') === 'production') {
    $addCheck('WARN', 'Environment setting', 'APP_ENV is set to production on localhost. Remove this setting for local XAMPP testing.');
}
$failCount = 0;
foreach ($results as $item) {
    if ($item['status'] === 'FAIL') {
        $failCount++;
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>BAR College • Local setup check</title>
    <link rel="stylesheet" href="../main.css">
</head>
<body>
    <main class="page-shell" style="max-width:1000px;margin:40px auto;padding:20px">
        <section class="card card-pad">
            <span class="eyebrow">BAR COLLEGE · XAMPP DIAGNOSTICS</span>
            <h1>Local setup check</h1>
            <p>This read-only check runs only on this computer. It does not modify the database or display passwords.</p>
            <p class="muted"><?php echo $failCount === 0 ?
                'No required checks failed. If login still fails, use the account credentials from the setup guide.' :
                $failCount . ' check(s) failed. Read the suggested fix beside each result.'; ?></p>
            <div class="table-wrap">
                <table class="data-table">
                    <thead><tr><th>Result</th><th>Check</th><th>What to do</th></tr></thead>
                    <tbody>
                    <?php foreach ($results as $item): ?>
                        <tr>
                            <td><strong><?php echo check_escape($item['status']); ?></strong></td>
                            <td><?php echo check_escape($item['name']); ?></td>
                            <td><?php echo check_escape($item['details']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <p><a class="button" href="../index.php">Return to portal</a></p>
            <p class="muted">If a check fails, fix it in XAMPP/phpMyAdmin and refresh this page. For setup instructions, open docs/XAMPP_SETUP_BAR_ENROLL.md from the extracted project folder.</p>
        </section>
    </main>
</body>
</html>
