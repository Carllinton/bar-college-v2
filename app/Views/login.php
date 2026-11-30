<section class="login-hero" aria-labelledby="welcome-title">
    <div class="login-introduction">
        <span class="eyebrow light">WINBAR · ACADEMIC PROTOTYPE</span>
        <h1 id="welcome-title">
            A fictional campus.
            <br />
            A real learning
            <em>project.</em>
        </h1>
        <p>
            BAR College is a fictional campus portal created by the WinBAR student team.
            <br />
            This academic project is not an official college website or enrollment service.
        </p>
        <a class="hero-link" href="#how-it-works">Explore the project <?= icon("arrow") ?></a>
        <div class="hero-signature">
            <span class="book-bars" aria-hidden="true">
                <i></i>
                <i></i>
                <i></i>
            </span>
            <span>Knowledge. Opportunity. Community.</span>
        </div>
    </div>
    <div class="login-panel" id="sign-in">
        <div class="login-panel-heading">
            <span class="eyebrow">WINBAR TEST ACCOUNTS ONLY</span>
            <span class="login-lock"><?= icon("lock") ?></span>
        </div>
        <h2>Welcome back.</h2>
        <p class="muted">Use a demo account issued by the WinBAR project team.</p>
        <aside class="demo-disclosure" role="note" aria-label="Academic demonstration notice">
            <strong>ACADEMIC DEMO — NOT AN OFFICIAL SCHOOL WEBSITE</strong>
            <p>BAR College is fictional. This site demonstrates enrollment workflows for a student assignment; it does not accept actual applications or issue real school records. Use only a project-specific test account. Never enter a real school password or personal information.</p>
        </aside>
        <form method="post" action="<?= e(url("login")) ?>" class="stack-form">
            <?= csrf() ?>
            <div class="field">
                <label for="username">Username</label>
                <input
                    id="username"
                    name="username"
                    maxlength="11"
                    autocomplete="username"
                    required
                    placeholder="Enter your username"
                />
            </div>
            <div class="field">
                <label for="password">Password</label>
                <div class="password-wrap">
                    <input
                        id="password"
                        type="password"
                        name="password"
                        maxlength="11"
                        autocomplete="current-password"
                        required
                        placeholder="Enter your password"
                    />
                    <button
                        type="button"
                        class="show-password"
                        aria-controls="password"
                        aria-pressed="false"
                        aria-label="Show password"
                    >
                        Show
                    </button>
                </div>
            </div>
            <button class="button wide" type="submit">Open demo portal <?= icon("arrow") ?></button>
        </form>
        <p class="login-help">
            Need access to a test account?
            <br />
            <a href="#support">About this WinBAR project</a>
        </p>
        <div class="login-footnote">
            <?= icon("programs") ?> For authorized classroom testers only
        </div>
    </div>
</section>
<section class="portal-benefits" id="how-it-works" aria-label="Your campus portal">
    <article>
        <span class="feature-icon tone-plum"><?= icon("account") ?></span>
        <div>
            <h2>Demo student profiles</h2>
            <p>Test how fictional student records are displayed.</p>
        </div>
        <span class="step-number" aria-hidden="true">01</span>
    </article>
    <article>
        <span class="feature-icon tone-blue"><?= icon("book") ?></span>
        <div>
            <h2>Enrollment workflow demo</h2>
            <p>Try subject selection using demonstration data.</p>
        </div>
        <span class="step-number" aria-hidden="true">02</span>
    </article>
    <article>
        <span class="feature-icon tone-green"><?= icon("requests") ?></span>
        <div>
            <h2>Review the process</h2>
            <p>Explore how a sample request is reviewed.</p>
        </div>
        <span class="step-number" aria-hidden="true">03</span>
    </article>
</section>
<section class="portal-support" id="support">
    <div>
        <span class="eyebrow">ABOUT THE CLASS PROJECT</span>
        <h2>Built by WinBAR for learning.</h2>
        <p>
            This classroom project modernizes a legacy PHP enrollment system while preserving the original
            database structure. BAR College is an invented institution. There is no real admissions office,
            registrar, or affiliation with an operating school. Contact your WinBAR project team for demo access.
        </p>
    </div>
    <a class="button secondary" href="#sign-in">Return to demo sign in <?= icon("arrow") ?></a>
</section>
