<div class="page-heading">
    <div>
        <span class="eyebrow">YOUR CAMPUS ACCOUNT</span>
        <h1>Account settings</h1>
        <p class="muted">Manage the password you use to access the BAR College portal.</p>
    </div>
</div>
<div class="settings-layout">
    <form method="post" action="<?= e(url("password")) ?>" class="card editor narrow">
        <?= csrf() ?>
        <h2>Change password</h2>
        <div class="stack-form">
            <label for="current-password">Current password</label>
            <div class="password-wrap">
                <input
                    id="current-password"
                    type="password"
                    name="current_password"
                    autocomplete="current-password"
                    required
                    maxlength="11"
                />
                <button
                    type="button"
                    class="show-password"
                    aria-controls="current-password"
                    aria-pressed="false"
                    aria-label="Show password"
                >
                    Show
                </button>
            </div>
            <label for="new-password">New password</label>
            <div class="password-wrap">
                <input
                    id="new-password"
                    type="password"
                    name="password"
                    autocomplete="new-password"
                    minlength="8"
                    maxlength="11"
                    required
                    aria-describedby="password-hint"
                />
                <button
                    type="button"
                    class="show-password"
                    aria-controls="new-password"
                    aria-pressed="false"
                    aria-label="Show password"
                >
                    Show
                </button>
            </div>
            <small class="muted" id="password-hint">
                8 to 11 characters. Use a unique classroom password.
            </small>
            <label for="confirm-password">Confirm new password</label>
            <div class="password-wrap">
                <input
                    id="confirm-password"
                    type="password"
                    name="confirmation"
                    autocomplete="new-password"
                    minlength="8"
                    maxlength="11"
                    required
                />
                <button
                    type="button"
                    class="show-password"
                    aria-controls="confirm-password"
                    aria-pressed="false"
                    aria-label="Show password"
                >
                    Show
                </button>
            </div>
            <button class="button" type="submit">Update password <?= icon("arrow") ?></button>
        </div>
    </form>
    <aside class="card settings-summary">
        <span class="feature-icon tone-plum"><?= icon("account") ?></span>
        <h2>Your account details</h2>
        <p>
            Use unique credentials created for this WinBAR classroom demo. Do not reuse a real
            school or personal password. This is a fictional enrollment system.
        </p>
        <dl>
            <dt>Display name</dt>
            <dd><?= e($user["fullname"]) ?></dd>
            <dt>Username</dt>
            <dd><?= e($user["username"]) ?></dd>
            <dt>Account type</dt>
            <dd><?= e(ucfirst($user["user_type"])) ?></dd>
        </dl>
    </aside>
</div>
