<?php
declare(strict_types=1);

// Install the handler BEFORE bootstrap so missing PHP extensions, session
// setup failures, and DB connection errors all get a useful local explanation.
set_exception_handler(static function (Throwable $error): void {
    while (ob_get_level() > 0) {
        ob_end_clean();
    }

    $production = getenv("APP_ENV") === "production";
    $visitor = (string) ($_SERVER["REMOTE_ADDR"] ?? "");
    $local = !$production && in_array(
        $visitor,
        ["127.0.0.1", "::1", "::ffff:127.0.0.1"],
        true,
    );

    if ($error instanceof InvalidArgumentException && function_exists("view")) {
        http_response_code(400);
        view("error", [
            "user" => $GLOBALS["current_user"] ?? null,
            "title" => "Check this request",
            "message" => $error->getMessage(),
        ]);
        return;
    }

    $reference = bin2hex(random_bytes(4));
    $message = "Please try again. If the problem continues, contact your college registrar with this reference: " .
        $reference;

    if ($local) {
        $mysqlCode = $error instanceof PDOException
            ? (int) ($error->errorInfo[1] ?? 0)
            : 0;
        $message = match ($mysqlCode) {
            2002, 2003 => "MySQL could not be reached. Start MySQL in XAMPP or check the host and port in config/app.php.",
            1045 => "MySQL rejected the configured username/password. Check the local credentials in config/app.php.",
            1049 => "The BAR_enroll database was not found. Import original.sql into MySQL using phpMyAdmin.",
            1146 => "The BAR_enroll database is missing tables. Import original.sql into an empty BAR_enroll database.",
            default => $error instanceof PDOException
                ? "The local MySQL connection failed. Check the XAMPP setup and database configuration."
                : "A local PHP or database requirement failed: " . $error->getMessage(),
        };
        $message .= " Open Local setup check below for diagnostic details (reference: " . $reference . ").";
    }

    error_log(
        "BAR College v2 incident " . $reference . ": " .
        get_class($error) . " at " . basename($error->getFile()) .
        ":" . $error->getLine() . ($local ? " " . $error->getMessage() : ""),
    );
    http_response_code(503);

    if (function_exists("view") && function_exists("app_url")) {
        try {
            view("error", [
                "user" => null,
                "title" => "We could not load the portal",
                "message" => $message,
                "showDiagnostics" => $local,
            ]);
            return;
        } catch (Throwable $renderError) {
            error_log("BAR College error view failure: " . get_class($renderError));
        }
    }

    // Even if autoload/bootstrap did not finish, keep a safe fallback page.
    header("Content-Type: text/html; charset=UTF-8");
    echo '<!doctype html><html lang="en"><head><meta charset="UTF-8"><title>BAR College setup</title></head><body>';
    echo '<main><h1>We could not load the portal</h1><p>' .
        htmlspecialchars($message, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") . '</p>';
    if ($local) {
        echo '<p><a href="../pages/system-check.php">Check local XAMPP setup</a></p>';
    }
    echo '</main></body></html>';
});

$config = require __DIR__ . "/bootstrap.php";
return new BarCollege\Core\Application($config);
