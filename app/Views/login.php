<section class="login-hero" aria-labelledby="welcome-title">
    <div class="login-introduction">
        <span class="eyebrow light">BAR COLLEGE · STUDENT PORTAL</span>
        <h1 id="welcome-title">
            Your campus.
            <br />
            Your learning
            <em>journey.</em>
        </h1>
        <p>
            Sign in to view your student profile, choose your subjects,
            <br />
            and track your enrollment requests.
        </p>
        <a class="hero-link" href="#how-it-works">How it works <?= icon("arrow") ?></a>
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
            <span class="eyebrow">SECURE SIGN IN</span>
            <span class="login-lock"><?= icon("lock") ?></span>
        </div>
        <h2>Welcome back.</h2>
        <p class="muted">Sign in with the account issued by the registrar.</p>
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
            <button class="button wide" type="submit">Sign in <?= icon("arrow") ?></button>
        </form>
        <p class="login-help">
            Need help signing in?
            <br />
            <a href="#support">Contact support</a>
        </p>
        <div class="login-footnote">
            <?= icon("programs") ?> For enrolled students and staff
        </div>
    </div>
</section>
<section class="portal-benefits" id="how-it-works" aria-label="Your campus portal">
    <article>
        <span class="feature-icon tone-plum"><?= icon("account") ?></span>
        <div>
            <h2>Student profile</h2>
            <p>Keep your student record up to date.</p>
        </div>
        <span class="step-number" aria-hidden="true">01</span>
    </article>
    <article>
        <span class="feature-icon tone-blue"><?= icon("book") ?></span>
        <div>
            <h2>Subject enrollment</h2>
            <p>Choose your subjects for the term.</p>
        </div>
        <span class="step-number" aria-hidden="true">02</span>
    </article>
    <article>
        <span class="feature-icon tone-green"><?= icon("requests") ?></span>
        <div>
            <h2>Track your request</h2>
            <p>See how your enrollment request is reviewed.</p>
        </div>
        <span class="step-number" aria-hidden="true">03</span>
    </article>
</section>
<section class="portal-support" id="support">
    <div>
        <span class="eyebrow">NEED HELP?</span>
        <h2>We're here to help.</h2>
        <p>
            For account access or enrollment questions, contact the BAR College registrar's office.
        </p>
    </div>
    <a class="button secondary" href="#sign-in">Return to sign in <?= icon("arrow") ?></a>
</section>
