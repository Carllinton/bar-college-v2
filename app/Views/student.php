<div class="page-heading">
    <div>
        <span class="eyebrow">YOUR CAMPUS, YOUR NEXT CHAPTER</span>
        <h1>Hello, <?= e($profile["fname"] ?? $user["fullname"]) ?>.</h1>
        <p class="muted">Welcome to your home for everything enrollment.</p>
    </div>
    <a class="button" href="<?= e(url("enroll")) ?>"><?= icon("book") ?> Choose subjects</a>
</div>
<section class="welcome-banner student-banner">
    <div class="banner-copy">
        <span class="eyebrow light">LEARN. BUILD. BECOME.</span>
        <h2>
            Great things begin
            <br />
            <em>with a curious mind.</em>
        </h2>
        <p>Your next chapter at BAR College starts with you.</p>
        <a class="button gold" href="<?= e(url("enrollments")) ?>">View my enrollment <?= icon("arrow") ?></a>
    </div>
    <span class="banner-caption">BINARY APPLICATION RESEARCH COLLEGE</span>
</section>
<?php if (!$profile): ?>
<div class="notice">
    <?= icon("info") ?>
    <span>
        Your account is ready. Ask the registrar to link your student profile before enrolling.
    </span>
</div>
<?php else: ?>
<div class="section-heading">
    <h2>Your academic snapshot</h2>
    <span class="muted">Your registered details</span>
</div>
<section class="stats" aria-label="Your academic details">
    <article class="stat tone-plum">
        <div class="stat-top">
            <span>Student number</span>
            <span class="stat-icon"><?= icon("account") ?></span>
        </div>
        <strong class="stat-text"><?= e($profile["studnum"]) ?></strong>
        <small>Your campus identity</small>
    </article>
    <article class="stat tone-blue">
        <div class="stat-top">
            <span>Program</span>
            <span class="stat-icon"><?= icon("programs") ?></span>
        </div>
        <strong class="stat-text"><?= e(strtoupper($profile["course"])) ?></strong>
        <small>Your chosen field of study</small>
    </article>
    <article class="stat tone-green">
        <div class="stat-top">
            <span>Year / section</span>
            <span class="stat-icon"><?= icon("sections") ?></span>
        </div>
        <strong class="stat-text"><?= e($profile["yearlvl"]) ?></strong>
        <small>As recorded by the registrar</small>
    </article>
    <article class="stat tone-gold">
        <div class="stat-top">
            <span>Enrollment</span>
            <span class="stat-icon"><?= icon("requests") ?></span>
        </div>
        <strong class="stat-text"><?= e($recent ? status_label($recent[0]["approved"]) : "Not submitted") ?></strong>
        <small><?= e(count($recent)) ?> enrollment records</small>
    </article>
</section>
<?php endif; ?>
<div class="section-heading">
    <h2>A simple path forward</h2>
    <span class="muted">One step at a time</span>
</div>
<section class="journey-grid" aria-label="Enrollment steps">
    <a class="journey-card" href="<?= e(url("profile")) ?>">
        <span class="feature-icon tone-plum"><?= icon("account") ?></span>
        <span class="step-number">01</span>
        <h3>Know your details</h3>
        <p>Check your student profile and contact the registrar for corrections.</p>
        <span class="text-link">View my profile <?= icon("arrow") ?></span>
    </a>
    <a class="journey-card" href="<?= e(url("enroll")) ?>">
        <span class="feature-icon tone-blue"><?= icon("book") ?></span>
        <span class="step-number">02</span>
        <h3>Choose your subjects</h3>
        <p>Review available subjects for your program and submit your selection.</p>
        <span class="text-link">Explore subjects <?= icon("arrow") ?></span>
    </a>
    <a class="journey-card" href="<?= e(url("enrollments")) ?>">
        <span class="feature-icon tone-green"><?= icon("requests") ?></span>
        <span class="step-number">03</span>
        <h3>Follow your progress</h3>
        <p>Check your request’s status and view or print your enrollment record.</p>
        <span class="text-link">View my enrollment <?= icon("arrow") ?></span>
    </a>
</section>
