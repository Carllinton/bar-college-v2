<section class="login-hero" aria-labelledby="welcome-title">
    <div class="login-introduction">
        <span class="eyebrow light">WELCOME TO BAR COLLEGE</span>
        <h1 id="welcome-title">
            A place to learn.
            <br />
            A future to
            <em>build.</em>
        </h1>
        <p>
            Every great journey starts with a single step.
            <br />
            Take yours at Binary Application Research College.
        </p>
        <a class="hero-link" href="#how-it-works">Discover your campus portal <?= icon("arrow") ?></a>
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
            <span class="eyebrow">YOUR CAMPUS, CONNECTED</span>
            <span class="login-lock"><?= icon("lock") ?></span>
        </div>
        <h2>Welcome back.</h2>
        <p class="muted">Sign in to continue your college journey.</p>
        <aside class="demo-disclosure" role="note" aria-label="Academic demonstration notice">
            <strong>Student project demonstration — fictional college</strong>
            <p>BAR College is a classroom prototype developed by WinBAR, not an official school enrollment service. Use only assigned demo accounts. Do not enter your real school password or personal information.</p>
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
            <button class="button wide" type="submit">Sign in to your portal <?= icon("arrow") ?></button>
        </form>
        <p class="login-help">
            Need an account or help signing in?
            <br />
            <a href="#support">Contact your college registrar</a>
        </p>
        <div class="login-footnote">
            <?= icon("programs") ?> For BAR College students &amp; administrators
        </div>
    </div>
</section>
<section class="portal-benefits" id="how-it-works" aria-label="Your campus portal">
    <article>
        <span class="feature-icon tone-plum"><?= icon("account") ?></span>
        <div>
            <h2>Your student profile</h2>
            <p>Your college details, all in one place.</p>
        </div>
        <span class="step-number" aria-hidden="true">01</span>
    </article>
    <article>
        <span class="feature-icon tone-blue"><?= icon("book") ?></span>
        <div>
            <h2>A clearer path to enrollment</h2>
            <p>Explore subjects and submit your selection.</p>
        </div>
        <span class="step-number" aria-hidden="true">02</span>
    </article>
    <article>
        <span class="feature-icon tone-green"><?= icon("requests") ?></span>
        <div>
            <h2>Stay informed</h2>
            <p>Follow your request through registrar review.</p>
        </div>
        <span class="step-number" aria-hidden="true">03</span>
    </article>
</section>
<section class="portal-support" id="support">
    <div>
        <span class="eyebrow">HERE TO HELP YOU MOVE FORWARD</span>
        <h2>Your next chapter starts here.</h2>
        <p>
            For a new account, password assistance, or a correction to your student record, visit
            your college registrar.
        </p>
    </div>
    <a class="button secondary" href="#sign-in">Back to sign in <?= icon("arrow") ?></a>
</section>
