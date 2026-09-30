<?php $profile = $profile ?? []; $social = $social ?? []; ?>
<footer class="site-footer">
    <div class="wrap footer-grid">
        <div class="footer-brand">
            <div class="starburst starburst--sm">
                <span><?= esc(site_initials($profile['name'] ?? 'N V')) ?></span>
            </div>
        </div>
        <div>
            <p class="eyebrow">Navigation</p>
            <a href="<?= base_url('/') ?>">Home</a>
            <a href="<?= base_url('about') ?>">About Me</a>
            <a href="<?= base_url('projects') ?>">Projects</a>
            <a href="<?= base_url('experience') ?>">Resume</a>
        </div>
        <div>
            <p class="eyebrow">Social</p>
            <?php foreach ($social as $link): ?>
                <a href="<?= esc($link['url']) ?>" target="_blank" rel="noopener"><?= esc($link['platform']) ?></a>
            <?php endforeach; ?>
        </div>
    </div>
    <div class="wrap footer-copy">
        <p>© <?= date('Y') ?> <?= esc($profile['name'] ?? '') ?></p>
        <p><?= esc($settings['footer_note'] ?? 'All Rights Reserved.') ?></p>
    </div>
</footer>
