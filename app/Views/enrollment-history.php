<div class="page-heading">
    <div>
        <span class="eyebrow">ACADEMICS, IN ONE PLACE</span>
        <h1><?= e($title) ?>.</h1>
        <p class="muted"><?= $user["user_type"] === "admin" ? "Open each request to inspect its subjects and approve it." : "Follow the status of your submitted subjects." ?></p>
    </div>
    <?php if ( $user["user_type"] === "student" ): ?>
    <a class="button" href="<?= e(url("enroll")) ?>">Choose subjects <?= icon("arrow") ?></a>
    <?php endif; ?>
</div>
<section class="card enrollment-history" data-enrollment-directory>
    <div class="card-heading">
        <div>
            <h2><?= $user["user_type"] === "admin" ? "Requests directory" : "My requests" ?></h2>
            <p class="muted"><?= $user["user_type"] === "admin" ? "Showing up to 250 latest records. Open a record to review its subject details." : "A submitted request stays pending until approved." ?></p>
        </div>
        <span class="count-pill"><?= e(count($rows)) ?></span>
    </div>
    <?php if (!$rows): ?>
    <div class="empty">
        <span aria-hidden="true"><?= icon("arrow") ?></span>
        <h3>No requests yet.</h3>
        <p>Submitted enrollments will appear here.</p>
    </div>
    <?php else: ?>
    <div class="enrollment-filters" hidden data-enrollment-filters>
        <div class="field">
            <label for="request-search">Find a request</label>
            <div class="search-field">
                <?= icon("search") ?>
                <input
                    type="search"
                    id="request-search"
                    placeholder="Student no., request or subject…"
                />
            </div>
        </div>
        <div class="field">
            <label for="request-status">Status</label>
            <select id="request-status">
                <option value="">All statuses</option>
                <option value="0">Pending</option>
                <option value="1">Approved</option>
                <option value="other">Needs review</option>
            </select>
        </div>
        <small class="muted" id="request-count" aria-live="polite"><?= e(count($rows)) ?> shown</small>
    </div>
    <div class="table-scroll">
        <table>
            <caption class="sr-only">Enrollment requests</caption>
            <thead>
                <tr>
                    <th>Request</th>
                    <th>Student number</th>
                    <th>Subjects</th>
                    <th>Units</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $row): ?>
                <tr data-request-status="<?= e(in_array($row["approved"], ["0", "1"], true) ? $row["approved"] : "other") ?>">
                    <td>#<?= e($row["ID"]) ?></td>
                    <td><?= e($row["studentID"] ?: "Missing student") ?></td>
                    <td class="code-list"><?= e(implode(", ", codes($row["subjects"]))) ?></td>
                    <td><?= e($row["totalunits"]) ?></td>
                    <td><span class="badge <?= $row["approved"] === "1" ? "approved" : "pending" ?>"><?= e(status_label($row["approved"])) ?></span></td>
                    <td class="actions">
                        <a class="text-link" href="<?= e(url("enrollment", ["id" => $row["ID"]])) ?>">Review</a>
                        <?php if ($user["user_type"] === "student" && $row["approved"] === "0"): ?>
                        <form
                            method="post"
                            action="<?= e(url("withdraw")) ?>"
                            data-confirm="Withdraw this pending request? You can submit another selection afterward."
                        >
                            <?= csrf() ?>
                            <input type="hidden" name="id" value="<?= e($row["ID"]) ?>" />
                            <button type="submit" class="text-button danger">Withdraw</button>
                        </form>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="empty" id="request-empty" hidden>
        <span><?= icon("search") ?></span>
        <h3>No matching requests</h3>
        <p>Try another search or choose a different status.</p>
    </div>
    <?php endif; ?>
</section>
<p class="form-note">
    Records are displayed together without term grouping. Contact the registrar if you notice a
    duplicate or need a correction.
</p>
