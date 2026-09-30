<section class="page-hero wrap">
    <p class="welcome-badge"><span>X</span> Work <span>X</span></p>
    <h1>Projects</h1>
</section>
<section class="wrap">
    <?php if (empty($projects)): ?>
        <p class="empty">No published projects yet.</p>
    <?php endif; ?>
    <?php foreach ($projects as $project): ?>
        <article class="work-card">
            <a class="work-media" href="<?= base_url('projects/' . $project['slug']) ?>">
                <img src="<?= upload_url($project['thumbnail'] ?? null, 'projects') ?>" alt="<?= esc($project['title']) ?>" loading="lazy">
            </a>
            <div class="work-body">
                <h3><?= esc($project['title']) ?></h3>
                <p class="meta"><?= esc($project['client']) ?> · <?= esc($project['category']) ?></p>
                <p><?= esc($project['short_description']) ?></p>
                <div class="work-actions">
                    <button class="btn-purple" type="button" data-case-study="<?= (int) $project['id'] ?>">Read Case Study</button>
                    <a class="text-link" href="<?= base_url('projects/' . $project['slug']) ?>">Open project</a>
                </div>
            </div>
        </article>
    <?php endforeach; ?>
</section>
