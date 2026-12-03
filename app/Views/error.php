<section class="card error-card">
    <span class="feature-icon tone-plum"><?= icon("info") ?></span>
    <span class="eyebrow">LET’S GET YOU BACK ON TRACK</span>
    <h1><?= e($title) ?></h1>
    <p class="muted"><?= e($message) ?></p>
    <a class="button" href="<?= e(url(empty($user) ? "login" : "dashboard")) ?>">Return to portal <?= icon("arrow") ?></a>
    <?php if (!empty($showDiagnostics)): ?>
    <a class="button secondary" href="<?= e(app_url("pages/system-check.php")) ?>">Local setup check <?= icon("arrow") ?></a>
    <?php endif; ?>
</section>
