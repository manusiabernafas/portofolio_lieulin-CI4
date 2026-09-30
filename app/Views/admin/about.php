<h1>About</h1>
<form class="form" method="post" action="<?= base_url('admin/about') ?>">
    <?= csrf_field() ?>
    <label>About Title <input name="title" value="<?= esc(old('title', $item['title'] ?? '')) ?>" required></label>
    <label>Description <textarea name="content" rows="4"><?= esc(old('content', $item['content'] ?? '')) ?></textarea></label>
    <label>Biography <textarea name="biography" rows="8"><?= esc(old('biography', $item['biography'] ?? '')) ?></textarea></label>
    <label>Education <textarea name="education" rows="4"><?= esc(old('education', $item['education'] ?? '')) ?></textarea></label>
    <label>Career Summary <textarea name="career_summary" rows="4"><?= esc(old('career_summary', $item['career_summary'] ?? '')) ?></textarea></label>
    <label>Personal Statement <textarea name="personal_statement" rows="3"><?= esc(old('personal_statement', $item['personal_statement'] ?? '')) ?></textarea></label>
    <button class="btn-purple" type="submit">Save Changes</button>
</form>
