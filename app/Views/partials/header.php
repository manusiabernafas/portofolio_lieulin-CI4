<?php $profile = $profile ?? []; $name = $profile['name'] ?? setting('site_name', 'Portfolio'); ?>
<header class="site-header">
    <div class="wrap header-inner">
        <a class="brand" href="<?= base_url('/') ?>">
            <span class="brand-burst" aria-hidden="true"></span>
            <span class="brand-name"><?= esc($name) ?></span>
        </a>
        <button class="menu-toggle" type="button" aria-label="Open menu" data-menu-toggle>
            <span></span><span></span>
        </button>
        <nav class="site-nav" data-nav>
            <a href="<?= base_url('/') ?>">Home</a>
            <a href="<?= base_url('about') ?>">About</a>
            <?php if (! empty($profile['resume_file'])): ?>
                <a href="<?= upload_url($profile['resume_file'], 'resume') ?>" target="_blank" rel="noopener">Resume</a>
            <?php else: ?>
                <a href="<?= base_url('experience') ?>">Resume</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
