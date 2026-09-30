<h1>Dashboard</h1>
<div class="stat-grid">
    <article><p>Projects</p><strong><?= (int) $counts['projects'] ?></strong></article>
    <article><p>Skills</p><strong><?= (int) $counts['skills'] ?></strong></article>
    <article><p>Exp.</p><strong><?= (int) $counts['experiences'] ?></strong></article>
    <article><p>Tools</p><strong><?= (int) $counts['software'] ?></strong></article>
</div>
<p class="eyebrow">Quick Actions</p>
<div class="quick">
    <a class="btn-purple" href="<?= base_url('admin/projects/create') ?>">+ Project</a>
    <a class="btn-ghost" href="<?= base_url('admin/experience/create') ?>">+ Experience</a>
    <a class="btn-ghost" href="<?= base_url('admin/skills/create') ?>">+ Skill</a>
    <a class="btn-ghost" href="<?= base_url('admin/software/create') ?>">+ Software</a>
</div>
