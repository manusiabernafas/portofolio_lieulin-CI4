<section class="page-hero wrap">
    <p class="welcome-badge"><span>X</span> Resume <span>X</span></p>
    <h1>Experience</h1>
</section>
<section class="wrap timeline">
    <?php if (empty($experiences)): ?>
        <p class="empty">No experience published yet.</p>
    <?php endif; ?>
    <?php foreach ($experiences as $job): ?>
        <article class="timeline-item">
            <p class="year"><?= $job['start_date'] ? esc(date('Y', strtotime($job['start_date']))) : '' ?></p>
            <div>
                <h2><?= esc($job['position']) ?></h2>
                <p class="meta"><?= esc($job['company']) ?><?= $job['location'] ? ' · ' . esc($job['location']) : '' ?></p>
                <p class="meta"><?= esc(format_period($job['start_date'], $job['end_date'])) ?></p>
                <p><?= esc($job['description']) ?></p>
            </div>
        </article>
    <?php endforeach; ?>
</section>
