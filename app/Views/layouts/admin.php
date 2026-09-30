<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($pageTitle ?? 'Admin') ?> — Studio</title>
    <meta name="csrf-token-name" content="<?= csrf_token() ?>">
    <meta name="csrf-token" content="<?= csrf_hash() ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;700&family=Syne:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/admin.css') ?>">
</head>
<body class="admin-body">
    <button class="admin-menu" type="button" data-admin-toggle aria-label="Open menu">Menu</button>
    <aside class="admin-side" data-admin-side>
        <a class="brand" href="<?= base_url('admin') ?>">Studio</a>
        <nav>
            <a href="<?= base_url('admin') ?>">Dashboard</a>
            <a href="<?= base_url('admin/profile') ?>">Profile</a>
            <a href="<?= base_url('admin/about') ?>">About</a>
            <a href="<?= base_url('admin/experience') ?>">Experience</a>
            <a href="<?= base_url('admin/projects') ?>">Projects</a>
            <a href="<?= base_url('admin/skills') ?>">Skills</a>
            <a href="<?= base_url('admin/software') ?>">Software</a>
            <a href="<?= base_url('admin/social') ?>">Social Media</a>
            <a href="<?= base_url('admin/messages') ?>">Messages</a>
            <a href="<?= base_url('admin/settings') ?>">Settings</a>
            <a href="<?= base_url('admin/logout') ?>">Logout</a>
        </nav>
        <a class="side-link" href="<?= base_url('/') ?>" target="_blank">View site</a>
    </aside>
    <div class="admin-main">
        <?php if (session('success')): ?><p class="notice success"><?= esc(session('success')) ?></p><?php endif; ?>
        <?php if (session('error')): ?><p class="notice error"><?= esc(session('error')) ?></p><?php endif; ?>
        <?= $content ?? '' ?>
    </div>
    <script src="<?= base_url('assets/js/admin.js') ?>"></script>
</body>
</html>
