<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/admin.css') ?>">
</head>
<body class="login-body">
    <form class="login-card form" method="post" action="<?= base_url('admin/login') ?>">
        <?= csrf_field() ?>
        <p class="welcome-badge"><span>X</span> Admin <span>X</span></p>
        <h1>Sign in</h1>
        <?php if (session('error')): ?><p class="notice error"><?= esc(session('error')) ?></p><?php endif; ?>
        <?php if (session('success')): ?><p class="notice success"><?= esc(session('success')) ?></p><?php endif; ?>
        <label>Email <input type="email" name="email" value="<?= esc(old('email')) ?>" required></label>
        <label>Password <input type="password" name="password" required></label>
        <button class="btn-purple" type="submit">Enter</button>
    </form>
</body>
</html>
