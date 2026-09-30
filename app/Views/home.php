<?php
$profile = $profile ?? [];
$words = array_filter(array_map('trim', preg_split('/[·|,]/', $profile['circular_words'] ?? 'Creative,Digital,Design,Development,Strategy,Experience') ?: []));
$burst = $profile['starburst_text'] ?? site_initials($profile['name'] ?? 'NV');
?>
<section class="hero wrap">
    <div class="hero-copy fade-up">
        <div class="welcome-badge">
            <span>X</span>
            <?= esc($profile['hero_badge'] ?? 'Welcome') ?>
            <span>X</span>
        </div>
        <p class="hero-hello">Hello, my name is <?= esc($profile['name'] ?? '') ?>.</p>
        <p class="hero-lead"><?= esc($profile['short_description'] ?? '') ?></p>
        <a class="text-link" href="<?= base_url('about') ?>">Learn more about me here →</a>
        <a class="scroll-hint" href="#featured">Scroll down</a>
    </div>
    <div class="hero-graphic">
        <svg class="orbit" viewBox="0 0 400 400" aria-hidden="true">
            <defs>
                <path id="circlePath" d="M200,200 m-150,0 a150,150 0 1,1 300,0 a150,150 0 1,1 -300,0"/>
            </defs>
            <text class="orbit-text">
                <textPath href="#circlePath">
                    <?= esc(strtoupper(implode('  ·  ', $words)) . '  ·  ') ?>
                </textPath>
            </text>
        </svg>
        <div class="starburst starburst--lg">
            <span><?= nl2br(esc($burst)) ?></span>
        </div>
    </div>
</section>

<section class="band" id="featured">
    <div class="section-bar">
        <span>X</span>
        <h2>Featured Work</h2>
        <span>X</span>
    </div>
    <div class="wrap">
        <?php if (empty($projects)): ?>
            <p class="empty">No featured work yet. Publish a project from the admin.</p>
        <?php endif; ?>
        <?php foreach ($projects as $project): ?>
            <article class="work-card">
                <a class="work-media" href="<?= base_url('projects/' . $project['slug']) ?>">
                    <img src="<?= upload_url($project['thumbnail'] ?? null, 'projects') ?>" alt="<?= esc($project['title']) ?>" width="800" height="600">
                </a>
                <div class="work-body">
                    <h3><?= esc($project['title']) ?></h3>
                    <p class="meta"><?= esc($project['client']) ?></p>
                    <p class="kicker">Case Study</p>
                    <p><?= esc($project['short_description']) ?></p>
                    <p class="tools"><?= esc($project['technologies']) ?></p>
                    <div class="work-actions">
                        <button class="btn-purple" type="button" data-case-study="<?= (int) $project['id'] ?>">Read Case Study</button>
                        <a class="text-link" href="<?= base_url('projects/' . $project['slug']) ?>">Open project</a>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<?php if (! empty($skillGroups)): ?>
<section class="wrap block">
    <div class="section-bar section-bar--ghost">
        <span>X</span><h2>Skills</h2><span>X</span>
    </div>
    <div class="skill-grid">
        <?php foreach ($skillGroups as $cat => $items): ?>
            <?php foreach ($items as $skill): ?>
                <article class="skill-card">
                    <p class="eyebrow"><?= esc($cat) ?></p>
                    <h3><?= esc($skill['name']) ?></h3>
                    <div class="dots"><?= skill_dots((int) $skill['level']) ?></div>
                </article>
            <?php endforeach; ?>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<?php if (! empty($software)): ?>
<section class="wrap block">
    <div class="section-bar section-bar--ghost">
        <span>X</span><h2>Tools I Use</h2><span>X</span>
    </div>
    <div class="tool-list">
        <?php foreach ($software as $tool): ?>
            <a class="tool-row" href="<?= esc($tool['website'] ?: '#') ?>" <?= $tool['website'] ? 'target="_blank" rel="noopener"' : '' ?>>
                <div>
                    <h3><?= esc($tool['name']) ?></h3>
                    <p><?= esc($tool['category']) ?></p>
                </div>
                <img src="<?= upload_url($tool['logo'] ?? null, 'software') ?>" alt="" width="48" height="48" loading="lazy">
            </a>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>
