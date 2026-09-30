<h1>Profile</h1>
<form class="form" method="post" action="<?= base_url('admin/profile') ?>" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <label>Full Name <input name="name" value="<?= esc(old('name', $item['name'] ?? '')) ?>" required></label>
    <label>Professional Title <input name="title" value="<?= esc(old('title', $item['title'] ?? '')) ?>" required></label>
    <label>Short Description <textarea name="short_description" rows="5"><?= esc(old('short_description', $item['short_description'] ?? '')) ?></textarea></label>
    <label>Email <input type="email" name="email" value="<?= esc(old('email', $item['email'] ?? '')) ?>"></label>
    <label>Location <input name="location" value="<?= esc(old('location', $item['location'] ?? '')) ?>"></label>
    <label>Availability <input name="availability" value="<?= esc(old('availability', $item['availability'] ?? '')) ?>"></label>
    <label>Hero badge <input name="hero_badge" value="<?= esc(old('hero_badge', $item['hero_badge'] ?? '')) ?>"></label>
    <label>Starburst text <textarea name="starburst_text" rows="2"><?= esc(old('starburst_text', $item['starburst_text'] ?? '')) ?></textarea></label>
    <label>Circular words <input name="circular_words" value="<?= esc(old('circular_words', $item['circular_words'] ?? '')) ?>"></label>
    <?php if (! empty($item['photo'])): ?>
        <img class="preview" src="<?= upload_url($item['photo'], 'profile') ?>" alt="">
    <?php endif; ?>
    <label>Profile Photo <input type="file" name="photo" accept="image/*"></label>
    <label>Resume PDF <input type="file" name="resume_file" accept="application/pdf"></label>
    <button class="btn-purple" type="submit">Save Changes</button>
</form>
