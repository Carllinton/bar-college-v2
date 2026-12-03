<?php
declare(strict_types=1);

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8");
}

/** Account roles stored in usertbl.user_type, highest access first. */
const ROLES = [
    "superadmin" => "Super administrator",
    "admin" => "Admin / Teacher",
    "student" => "Student / Learner",
];

/** Superadmins and admins share the registrar pages; only superadmins manage staff accounts. */
function is_staff(?array $user): bool
{
    return in_array($user["user_type"] ?? "", ["superadmin", "admin"], true);
}

function is_superadmin(?array $user): bool
{
    return ($user["user_type"] ?? "") === "superadmin";
}

function role_label(string $role): string
{
    return ROLES[$role] ?? $role;
}

function resource_file(string $resource): string
{
    return match ($resource) {
        "accounts" => "account",
        "students" => "student",
        "subjects" => "subject",
        "courses" => "program",
        "sections" => "section",
        "schedules" => "schedule",
        default => throw new InvalidArgumentException("Unknown resource."),
    };
}

/** Build a project-relative URL that works at the web root and in an XAMPP subfolder. */
function app_url(string $path, array $params = []): string
{
    $root = realpath(dirname(__DIR__));
    $scriptFile = realpath($_SERVER["SCRIPT_FILENAME"] ?? "");
    // Apache may report URL-encoded directory names (e.g. Student%20Output).
    // Decode once before matching the physical PHP file path.
    $scriptName = rawurldecode(str_replace("\\", "/", $_SERVER["SCRIPT_NAME"] ?? ""));
    if (!$root || !$scriptFile || !str_starts_with($scriptFile, $root . DIRECTORY_SEPARATOR)) {
        throw new RuntimeException("Cannot resolve the application URL.");
    }
    $relativeScript = str_replace("\\", "/", substr($scriptFile, strlen($root) + 1));
    if (!str_ends_with($scriptName, $relativeScript)) {
        throw new RuntimeException("Unexpected script URL.");
    }
    $prefix = substr($scriptName, 0, -strlen($relativeScript));
    $prefix = "/" . (trim($prefix, "/") !== "" ? trim($prefix, "/") . "/" : "");
    return $prefix . $path . ($params ? "?" . http_build_query($params) : "");
}

// Build links to actual pages in their role-specific folders; this does not dispatch requests.
function url(string $page, array $params = []): string
{
    $isAdmin = is_staff($GLOBALS["current_user"] ?? null);
    $resource = (string) ($params["resource"] ?? "");
    $id = (int) ($params["id"] ?? 0);
    $file = match ($page) {
        "login" => "index.php",
        "dashboard" => $isAdmin ? "Admin/admin-dashboard.php" : "student/student-dashboard.php",
        "records", "delete" => "Admin/" . resource_file($resource) . "s.php",
        "edit", "save" => "Admin/" . resource_file($resource) . ($id ? "-edit.php" : "-create.php"),
        "enrollments" => $isAdmin ? "Admin/enrollment-requests.php" : "student/my-enrollments.php",
        "enrollment" => $isAdmin ? "Admin/enrollment-review.php" : "pages/enrollment-record.php",
        "edit-enrollment", "revise" => "Admin/enrollment-correct.php",
        "approve", "remove-pending" => "Admin/enrollment-review.php",
        "withdraw" => "student/my-enrollments.php",
        "submit", "enroll" => "student/enroll.php",
        "profile" => "student/my-profile.php",
        "settings", "password" => "pages/account-settings.php",
        "logout" => "logout.php",
        default => throw new InvalidArgumentException("Unknown page."),
    };
    unset($params["resource"]);
    if (!$id) {
        unset($params["id"]);
    }
    return app_url($file, $params);
}

function redirect(string $page, array $params = []): never
{
    header("Location: " . url($page, $params), true, 303);
    exit();
}

function csrf(): string
{
    return '<input type="hidden" name="csrf" value="' . e($_SESSION["csrf"]) . '">';
}

function flash(string $message, string $type = "success"): void
{
    $_SESSION["flash"] = [$message, $type];
}

function view(string $template, array $data = []): void
{
    extract($data, EXTR_SKIP);
    ob_start();
    require __DIR__ . "/Views/" . $template . ".php";
    $content = ob_get_clean();
    require __DIR__ . "/Views/layout.php";
}

function codes(string $value): array
{
    return array_values(
        array_filter(array_map("trim", explode(",", $value)), static fn($v) => $v !== ""),
    );
}

function status_label(mixed $value): string
{
    return match ((string) $value) {
        "0" => "Pending",
        "1" => "Approved",
        default => "Needs review",
    };
}

function query_id(): int
{
    $value = $_GET["id"] ?? null;
    if (
        !is_string($value) ||
        !ctype_digit($value) ||
        (int) $value < 1 ||
        (int) $value > 2147483647
    ) {
        throw new InvalidArgumentException("A valid record ID is required.");
    }
    return (int) $value;
}

function posted_id(): int
{
    $value = $_POST["id"] ?? null;
    if (
        !is_string($value) ||
        !ctype_digit($value) ||
        (int) $value < 1 ||
        (int) $value > 2147483647
    ) {
        throw new InvalidArgumentException("A valid record ID is required.");
    }
    return (int) $value;
}

/** Decorative, locally defined icons. Callers supply the visible text label. */
function icon(string $name): string
{
    $paths = [
        "overview" =>
            '<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>',
        "students" =>
            '<circle cx="9" cy="8" r="3"/><path d="M3 21v-3a6 6 0 0 1 12 0v3M16 5a3 3 0 0 1 0 6M21 21v-3a6 6 0 0 0-3-5"/>',
        "book" =>
            '<path d="M12 6c-3-2-6-2-10-1v15c4-1 7-1 10 1 3-2 6-2 10-1V5c-4-1-7-1-10 1Zm0 0v15M5 9h3M16 9h3M5 13h3M16 13h3"/>',
        "programs" => '<path d="m2 9 10-6 10 6-10 6-10-6Zm4 3v6c4 3 8 3 12 0v-6M22 9v9"/>',
        "sections" =>
            '<rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 10h18M10 10v10"/>',
        "calendar" =>
            '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M7 3v4M17 3v4M3 11h18M7 15h2M15 15h2"/>',
        "requests" =>
            '<path d="M9 3H5a2 2 0 0 0-2 2v15a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2h-4"/><rect x="8" y="1" width="8" height="5" rx="1"/><path d="m8 14 3 3 5-6"/>',
        "account" => '<circle cx="12" cy="8" r="4"/><path d="M4 21v-2a8 8 0 0 1 16 0v2"/>',
        "settings" =>
            '<path d="M4 6h16M4 12h16M4 18h16"/><circle cx="8" cy="6" r="2"/><circle cx="16" cy="12" r="2"/><circle cx="9" cy="18" r="2"/>',
        "arrow" => '<path d="M4 12h16m-6-6 6 6-6 6"/>',
        "logout" => '<path d="M9 4H4v16h5M10 12h11m-5-5 5 5-5 5"/>',
        "search" => '<circle cx="10.5" cy="10.5" r="6.5"/><path d="m16 16 5 5"/>',
        "menu" => '<path d="M4 6h16M4 12h16M4 18h16"/>',
        "close" => '<path d="m6 6 12 12M6 18 18 6"/>',
        "lock" =>
            '<rect x="5" y="10" width="14" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3M12 14v3"/>',
        "check" => '<path d="m5 12 4 4L19 6"/>',
        "info" => '<circle cx="12" cy="12" r="9"/><path d="M12 11v6M12 7v.1"/>',
        "plus" => '<path d="M12 5v14M5 12h14"/>',
    ];
    return '<svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' .
        ($paths[$name] ?? $paths["book"]) .
        "</svg>";
}

/** View-only groups; original field names, values and validation stay in Catalog. */
function form_sections(string $resource, array $fields): array
{
    $groups = match ($resource) {
        "students" => [
            "Enrollment details" => ["accountID", "studnum", "course", "yearlvl"],
            "Personal information" => [
                "fname",
                "minitial",
                "lname",
                "birthdate",
                "birthplace",
                "gender",
                "civilstatus",
            ],
            "Contact details" => ["address", "contact", "emailaddress"],
            "Family & guardian" => ["fathername", "mothername", "guardianname"],
            "Educational background" => [
                "elemschool",
                "dategradelem",
                "hsschool",
                "datehsgrad",
                "lastgrad",
                "datelastgrad",
                "addresslastgrad",
            ],
        ],
        "subjects" => [
            "Subject details" => [
                "subjectcode",
                "subjecttitle",
                "course_con",
                "numofunits",
                "description",
            ],
            "Class arrangements" => ["instructor", "day", "time", "room", "islab", "istutorial"],
        ],
        default => ["Record details" => array_keys($fields)],
    };
    return array_map(
        static fn(array $names): array => array_intersect_key($fields, array_flip($names)),
        $groups,
    );
}
