<section class="page-hero wrap">
    <p class="welcome-badge"><span>X</span> Contact <span>X</span></p>
    <h1><?= esc($settings['contact_intro'] ?? "Let's work together.") ?></h1>
    <p class="hero-lead"><?= esc($profile['email'] ?? '') ?> · <?= esc($profile['location'] ?? '') ?></p>
    <div class="social-row">
        <?php foreach ($social as $link): ?>
            <a href="<?= esc($link['url']) ?>" target="_blank" rel="noopener"><?= esc($link['platform']) ?></a>
        <?php endforeach; ?>
    </div>
</section>
<section class="wrap contact-grid">
    <?php if (session('success')): ?><p class="notice success"><?= esc(session('success')) ?></p><?php endif; ?>
    <?php if (session('error')): ?><p class="notice error"><?= esc(session('error')) ?></p><?php endif; ?>
    <form method="post" action="<?= base_url('contact') ?>" class="form">
        <?= csrf_field() ?>
        <label>Name
            <input type="text" name="name" value="<?= esc(old('name')) ?>" required>
        </label>
        <label>Email
            <input type="email" name="email" value="<?= esc(old('email')) ?>" required>
        </label>
        <label>Subject
            <input type="text" name="subject" value="<?= esc(old('subject')) ?>" required>
        </label>
        <label>Message
            <textarea name="message" rows="6" required><?= esc(old('message')) ?></textarea>
        </label>
        <button class="btn-purple" type="submit">Send Message</button>
    </form>
</section>
