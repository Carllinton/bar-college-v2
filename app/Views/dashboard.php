<div class="page-heading">
    <div>
        <span class="eyebrow">REGISTRAR’S OFFICE</span>
        <h1>Your campus at a glance</h1>
        <p class="muted">Welcome back, <?= e($user["fullname"]) ?>. Here’s what’s happening at BAR College.</p>
    </div>
    <a class="button" href="<?= e(url("edit", ["resource" => "students"])) ?>"><?= icon("plus") ?> Add student</a>
</div>
<section class="welcome-banner">
    <div class="banner-copy">
        <span class="eyebrow light">A COMMUNITY BUILT ON POSSIBILITIES</span>
        <h2>
            Supporting every student.
            <br />
            <em>Shaping every tomorrow.</em>
        </h2>
        <p>A little less administration. A little more opportunity.</p>
        <a href="<?= e(url("enrollments")) ?>" class="button gold">Review enrollment requests <?= icon("arrow") ?></a>
    </div>
    <span class="banner-caption">BAR COLLEGE · LEARN. BUILD. BECOME.</span>
</section>
<div class="section-heading">
    <h2>Campus overview</h2>
    <span class="muted">From your college records</span>
</div>
<section class="stats" aria-label="Campus statistics">
    <?php
        $i = 0;
        $statIcons = ["students", "book", "programs", "requests"];
        $tones = ["plum", "blue", "green", "gold"];
        foreach ($stats as $label => $number):
    ?>
    <article class="stat tone-<?= e($tones[$i]) ?>">
        <div class="stat-top">
            <span><?= e($label) ?></span>
            <span class="stat-icon"><?= icon($statIcons[$i++]) ?></span>
        </div>
        <strong><?= e(number_format($number)) ?></strong>
        <small><?= $label === "Pending requests" ? "Awaiting registrar review" : "In the college directory" ?></small>
    </article>
    <?php endforeach; ?>
</section>
<div class="dashboard-bottom">
    <section class="card">
        <div class="card-heading">
            <div>
                <span class="eyebrow">ENROLLMENT DESK</span>
                <h2>Latest enrollment requests</h2>
                <p class="muted">Most recently added records</p>
            </div>
            <a href="<?= e(url("enrollments")) ?>" class="text-link">View all <?= icon("arrow") ?></a>
        </div>
        <?php if (!$recent): ?>
        <div class="empty">
            <span class="empty-icon"><?= icon("requests") ?></span>
            <h3>No requests yet</h3>
            <p>Enrollment requests appear here when students submit their subjects.</p>
        </div>
        <?php else: ?>
        <div class="table-scroll">
            <table>
                <caption class="sr-only">Latest enrollment requests</caption>
                <thead>
                    <tr>
                        <th scope="col">Student number</th>
                        <th scope="col">Units</th>
                        <th scope="col">Status</th>
                        <th scope="col"><span class="sr-only">Action</span></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recent as $row): ?>
                    <tr>
                        <td>
                            <strong><?= e($row["studentID"] ?: "Missing student") ?></strong>
                            <small class="cell-sub">Request #<?= e($row["ID"]) ?></small>
                        </td>
                        <td><?= e($row["totalunits"]) ?></td>
                        <td><span class="badge <?= $row[ "approved" ] === "1" ? "approved" : "pending" ?>"><?= e(status_label($row["approved"])) ?></span></td>
                        <td>
                            <a
                                class="text-link"
                                href="<?= e(url("enrollment", ["id" => $row["ID"]])) ?>"
                                aria-label="Open enrollment request <?= e($row["ID"]) ?>"
                            >
                                Open <?= icon("arrow") ?>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </section>
    <aside class="card quick-start">
        <span class="eyebrow">QUICK ACCESS</span>
        <h2>
            Make room for
            <br />
            <em>what’s next.</em>
        </h2>
        <p class="muted">Create an account, link a student profile, then explore the curriculum.</p>
        <a class="quick-link" href="<?= e(url("edit", ["resource" => "accounts"])) ?>">
            <span class="quick-number tone-plum">01</span>
            <span>Create an account</span>
            <?= icon("arrow") ?>
        </a>
        <a class="quick-link" href="<?= e(url("edit", ["resource" => "students"])) ?>">
            <span class="quick-number tone-blue">02</span>
            <span>Add a student profile</span>
            <?= icon("arrow") ?>
        </a>
        <a class="quick-link" href="<?= e(url("records", ["resource" => "subjects"])) ?>">
            <span class="quick-number tone-green">03</span>
            <span>Manage subjects</span>
            <?= icon("arrow") ?>
        </a>
    </aside>
</div>
