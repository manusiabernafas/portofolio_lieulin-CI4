<?php $about = $about ?? []; ?>
<section class="page-hero wrap">
    <p class="welcome-badge"><span>X</span> About <span>X</span></p>
    <h1><?= esc($about['title'] ?? 'About') ?></h1>
    <p class="hero-lead"><?= esc($about['content'] ?? '') ?></p>
</section>
<section class="wrap editorial">
    <div class="portrait">
        <img src="<?= upload_url($profile['photo'] ?? null, 'profile') ?>" alt="<?= esc($profile['name'] ?? '') ?>">
        <p class="meta"><?= esc($profile['title'] ?? '') ?></p>
        <p><?= esc($profile['location'] ?? '') ?></p>
    </div>
    <div class="prose">
        <h2>Biography</h2>
        <?= nl2br(esc($about['biography'] ?? '')) ?>
        <h2>Personal statement</h2>
        <p><?= esc($about['personal_statement'] ?? '') ?></p>
        <h2>Education</h2>
        <?= nl2br(esc($about['education'] ?? '')) ?>
        <h2>Career summary</h2>
        <?= nl2br(esc($about['career_summary'] ?? '')) ?>
    </div>
</section>
