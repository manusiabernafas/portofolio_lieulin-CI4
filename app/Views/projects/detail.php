<?php $p = $project; ?>
<article class="case wrap">
    <p class="welcome-badge"><span>X</span> <?= esc($p['category']) ?> <span>X</span></p>
    <h1><?= esc($p['title']) ?></h1>
    <p class="hero-lead"><?= esc($p['short_description']) ?></p>
    <dl class="meta-grid">
        <div><dt>Client</dt><dd><?= esc($p['client']) ?></dd></div>
        <div><dt>Date</dt><dd><?= $p['project_date'] ? esc(date('Y', strtotime($p['project_date']))) : '—' ?></dd></div>
        <div><dt>Role</dt><dd><?= esc($p['role']) ?></dd></div>
        <div><dt>Tools</dt><dd><?= esc($p['technologies']) ?></dd></div>
    </dl>
    <img class="hero-shot" src="<?= upload_url($p['thumbnail'] ?? null, 'projects') ?>" alt="<?= esc($p['title']) ?>">
    <div class="prose">
        <?= nl2br(esc($p['full_description'] ?? '')) ?>
        <h2>Challenge</h2>
        <?= nl2br(esc($p['challenge'] ?? '')) ?>
        <h2>Process</h2>
        <?= nl2br(esc($p['process'] ?? '')) ?>
        <h2>Solution</h2>
        <?= nl2br(esc($p['solution'] ?? '')) ?>
        <h2>Result</h2>
        <?= nl2br(esc($p['result'] ?? '')) ?>
    </div>
    <?php if (! empty($gallery)): ?>
        <h2>Gallery</h2>
        <div class="gallery">
            <?php foreach ($gallery as $img): ?>
                <figure>
                    <img src="<?= upload_url($img['image'], 'projects/gallery') ?>" alt="<?= esc($img['caption'] ?: $p['title']) ?>" loading="lazy">
                    <figcaption><?= esc($img['caption'] ?? '') ?></figcaption>
                </figure>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    <?php if (! empty($caseStudies)): ?>
        <h2>Case Study Gallery</h2>
        <button class="btn-purple" type="button" data-case-study="<?= (int) $p['id'] ?>">Read Case Study</button>
        <div class="gallery">
            <?php foreach ($caseStudies as $img): ?>
                <figure>
                    <img src="<?= upload_url($img['image'], 'projects/case-study') ?>" alt="<?= esc($p['title']) ?> Case Study" loading="lazy">
                    <figcaption><?= esc($img['caption'] ?? '') ?></figcaption>
                </figure>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    <p class="work-actions">
        <?php if ($p['live_url']): ?><a class="btn-purple" href="<?= esc($p['live_url']) ?>" target="_blank" rel="noopener">Live URL</a><?php endif; ?>
        <?php if ($p['repository_url']): ?><a class="text-link" href="<?= esc($p['repository_url']) ?>" target="_blank" rel="noopener">Repository</a><?php endif; ?>
    </p>
</article>
