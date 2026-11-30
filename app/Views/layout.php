<?php
    $isGuest = empty($user);
    $isAdmin = !$isGuest && $user["user_type"] === "admin";
    $flash = $_SESSION["flash"] ?? null;
    unset($_SESSION["flash"]);
    $isLogin = $isGuest && $title === "Sign in";
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <meta name="color-scheme" content="light" />
        <meta name="theme-color" content="#194638" />
        <meta name="google-site-verification" content="ULfir5YSeSL-CTne7kzRlqcjqm_9pDIy7U5kCZnXHhE" />
        <title><?= e($title) ?> · WinBAR School Enrollment Demo</title>
        <meta name="description" content="BAR College is a fictional school enrollment prototype created by the WinBAR student team. For classroom demonstration only; no official admissions or student records." />
        <meta name="robots" content="noindex, nofollow, noarchive, nosnippet" />
        <link rel="icon" href="<?= e(app_url("assets/favicon.svg")) ?>" type="image/svg+xml" />
        <link rel="stylesheet" href="<?= e(app_url("main.css", ["v" => "winbar-security-2"])) ?>" />
        <script src="<?= e(app_url("assets/app.js", ["v" => "winbar-1"])) ?>" defer></script>
    </head>
    <body class="<?= $isGuest ? "guest" : "portal" ?>">
        <a class="skip" href="#main">Skip to content</a>
        <?php if ($isGuest): ?>
        <div class="institution-strip" role="region" aria-label="Academic project disclosure">
            <span><strong>WINBAR CLASSROOM PROJECT</strong> · BAR College is fictional</span>
            <span>No real admissions, enrollment, or student accounts</span>
        </div>
        <header class="site-header">
            <a class="brand" href="<?= e(url("login")) ?>">
                <img class="brand-crest" src="<?= e(app_url("assets/favicon.svg")) ?>" width="48" height="56" alt="" />
                <span>
                    BAR
                    <b>College</b>
                    <small>FICTIONAL ENROLLMENT DEMO</small>
                </span>
            </a>
            <nav aria-label="Portal information">
                <?php if ( $isLogin ): ?>
                <a href="#how-it-works">About this demo</a>
                <a href="#support">Need help?</a>
                <?php endif; ?>
                <a class="button secondary" href="<?= $isLogin ? "#sign-in" : e(url("login")) ?>"><?= icon("account") ?> Sign in</a>
            </nav>
        </header>
        <?php else: ?>
        <button
            class="nav-backdrop"
            type="button"
            aria-label="Close navigation"
            tabindex="-1"
            hidden
        ></button>
        <aside class="sidebar" id="navigation" aria-label="Campus navigation">
            <div class="sidebar-brand-row">
                <a class="brand" href="<?= e(url("dashboard")) ?>">
                    <img class="brand-crest" src="<?= e(app_url("assets/favicon.svg")) ?>" width="44" height="51" alt="" />
                    <span>
                        BAR
                        <b>College</b>
                        <small>FICTIONAL CAMPUS · WINBAR PROJECT</small>
                    </span>
                </a>
                <button class="nav-close icon-button" type="button" aria-label="Close navigation">
                    <?= icon("close") ?>
                </button>
            </div>
            <div class="portal-label"><?= $isAdmin ? "Demo registrar" : "Demo student" ?> portal · academic prototype</div>
            <nav aria-label="Main navigation">
                <?php
                    $groups = ["Campus" => ["dashboard" => ["Overview", "overview"]]];
                    if ($isAdmin) {
                        $groups["Academic records"] = [
                            "records:students" => ["Students", "students"],
                            "enrollments" => ["Enrollment requests", "requests"],
                            "records:subjects" => ["Subjects", "book"],
                            "records:courses" => ["Programs", "programs"],
                            "records:sections" => ["Sections", "sections"],
                            "records:schedules" => ["Schedules", "calendar"],
                        ];
                        $groups["Administration"] = ["records:accounts" => ["Accounts", "account"]];
                    } else {
                        $groups["My academics"] = [
                            "profile" => ["My profile", "account"],
                            "enroll" => ["Choose subjects", "book"],
                            "enrollments" => ["My enrollment", "requests"],
                        ];
                    }
                    $groups["Account"]["settings"] = ["Account settings", "settings"];
                    $currentFile = basename($_SERVER["SCRIPT_NAME"]);
                    foreach ($groups as $group => $links):
                ?>
                <div class="nav-group">
                    <p class="nav-label"><?= e($group) ?></p>
                    <?php
                        foreach ($links as $key => [$label, $iconName]):

                        $bits = explode(":", $key);
                        $target = url($bits[0], isset($bits[1]) ? ["resource" => $bits[1]] : []);
                        $active = $currentFile === basename(parse_url($target, PHP_URL_PATH));
                        if (isset($bits[1])) {
                            $prefix = resource_file($bits[1]);
                            $active =
                                $active ||
                                in_array(
                                    $currentFile,
                                    [$prefix . "-create.php", $prefix . "-edit.php"],
                                    true,
                                );
                        }
                        if (
                            $key === "enrollments" &&
                            in_array(
                                $currentFile,
                                [
                                    "enrollment-review.php",
                                    "enrollment-correct.php",
                                    "enrollment-record.php",
                                ],
                                true,
                            )
                        ) {
                            $active = true;
                        }
                    ?>
                    <a class="nav-link <?= $active ? "active" : "" ?>" <?= $active ? 'aria-current="page"' : "" ?> href="<?= e($target) ?>">
                        <?= icon($iconName) ?>
                        <span><?= e($label) ?></span>
                    </a>
                    <?php endforeach; ?>
                </div>
                <?php endforeach; ?>
            </nav>
            <div class="sidebar-note">
                <span class="book-bars" aria-hidden="true">
                    <i></i>
                    <i></i>
                    <i></i>
                </span>
                <p>
                    Learn with purpose.
                    <br />
                    <em>Build your tomorrow.</em>
                </p>
                <small>THE WINBAR COMMUNITY</small>
            </div>
            <div class="sidebar-account">
                <a class="sidebar-user" href="<?= e(url($isAdmin ? "settings" : "profile")) ?>">
                    <span class="avatar"><?= e(mb_substr($user["fullname"], 0, 1)) ?></span>
                    <span>
                        <strong><?= e($user["fullname"]) ?></strong>
                        <small><?= $isAdmin ? "Demo administrator" : "Demo student" ?></small>
                    </span>
                </a>
                <form method="post" action="<?= e(url("logout")) ?>" class="logout">
                    <?= csrf() ?>
                    <button
                        class="icon-button"
                        type="submit"
                        aria-label="Sign out"
                        title="Sign out"
                    >
                        <?= icon("logout") ?>
                    </button>
                </form>
            </div>
        </aside>
        <div class="workspace">
            <header class="topbar">
                <div class="topbar-left">
                    <button
                        class="mobile-toggle icon-button"
                        aria-controls="navigation"
                        aria-expanded="false"
                        type="button"
                        aria-label="Open navigation"
                    >
                        <?= icon("menu") ?>
                    </button>
                    <nav class="breadcrumb" aria-label="Breadcrumb">
                        <a href="<?= e(url("dashboard")) ?>">Demo campus</a>
                        <span aria-hidden="true">/</span>
                        <span aria-current="page"><?= e($title) ?></span>
                    </nav>
                </div>
                <div class="topbar-right">
                    <time datetime="<?= e(date("Y-m-d")) ?>"><?= icon("calendar") . e(date("d M Y")) ?></time>
                    <a
                        class="topbar-account"
                        href="<?= e(url("settings")) ?>"
                        aria-label="Account settings for <?= e($user["fullname"]) ?>"
                    >
                        <span class="avatar"><?= e(mb_substr($user["fullname"], 0, 1)) ?></span>
                    </a>
                </div>
            </header>
            <?php endif; ?>
            <main id="main" tabindex="-1" class="<?= $isGuest ? "guest-content" : "main-content" ?>">
                <?php if ($flash): ?>
                <div class="flash <?= e($flash[1]) ?>" role="alert">
                    <?= icon($flash[1] === "error" ? "info" : "check") ?>
                    <span><?= e($flash[0]) ?></span>
                </div>
                <?php endif; ?>
                <?= $content ?>
            </main>
            <footer class="<?= $isGuest ? "site-footer" : "footer" ?>">
                <span>
                    © <?= e(date("Y")) ?> WinBAR Student Project
                    <span class="footer-expanded">· Fictional BAR College demonstration</span>
                </span>
                <span class="demo-footer-label">For academic testing only · Not a real college or admissions service</span>
                <span class="footer-signature">
                    <span class="book-dots" aria-hidden="true">
                        <i></i>
                        <i></i>
                        <i></i>
                    </span>
                    Made by WinBAR
                </span>
            </footer>
            <?php if (!$isGuest): ?>
        </div>
        <?php endif; ?>
        <dialog
            class="confirm-dialog"
            id="confirm-dialog"
            aria-labelledby="confirm-title"
            aria-describedby="confirm-message"
        >
            <form method="dialog">
                <span class="dialog-symbol"><?= icon("info") ?></span>
                <span class="eyebrow">BEFORE YOU CONTINUE</span>
                <h2 id="confirm-title">Confirm your action</h2>
                <p id="confirm-message"></p>
                <div class="dialog-actions">
                    <button class="button secondary" value="cancel" autofocus>Cancel</button>
                    <button class="button" id="confirm-accept" value="confirm">Confirm</button>
                </div>
            </form>
        </dialog>
    </body>
</html>
