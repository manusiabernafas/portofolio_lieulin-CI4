<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($pageTitle ?? 'Portfolio') ?></title>
    <meta name="description" content="<?= esc($metaDescription ?? '') ?>">
    <link rel="canonical" href="<?= esc($canonical ?? current_url()) ?>">
    <meta property="og:title" content="<?= esc($pageTitle ?? '') ?>">
    <meta property="og:description" content="<?= esc($metaDescription ?? '') ?>">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?= esc($canonical ?? current_url()) ?>">
    <meta property="og:image" content="<?= esc($ogImage ?? '') ?>">
    <meta name="csrf-token-name" content="<?= csrf_token() ?>">
    <meta name="csrf-token" content="<?= csrf_hash() ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=Syne:wght@700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
</head>
<body>
    <?= view('partials/header', get_defined_vars()) ?>
    <main>
        <?= $content ?? '' ?>
    </main>
    <?= view('partials/footer', get_defined_vars()) ?>
    <?= view('partials/case_study_viewer') ?>
    <script>window.BASE_URL = <?= json_encode(rtrim(base_url(), '/')) ?>;</script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="<?= base_url('assets/js/app.js') ?>"></script>
</body>
</html>
