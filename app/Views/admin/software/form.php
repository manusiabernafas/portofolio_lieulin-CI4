<h1><?= esc($pageTitle) ?></h1>
<form class="form" method="post" action="<?= isset($item['id']) ? base_url('admin/software/' . $item['id']) : base_url('admin/software') ?>" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <label>Name <input name="name" value="<?= esc(old('name', $item['name'] ?? '')) ?>" required></label>
    <label>Category <input name="category" value="<?= esc(old('category', $item['category'] ?? '')) ?>"></label>
    <label>Description <textarea name="description" rows="3"><?= esc(old('description', $item['description'] ?? '')) ?></textarea></label>
    <label>Website <input name="website" value="<?= esc(old('website', $item['website'] ?? '')) ?>"></label>
    <label>Usage Level <input name="usage_level" value="<?= esc(old('usage_level', $item['usage_level'] ?? '')) ?>"></label>
    <?php if (! empty($item['logo'])): ?>
        <img class="preview preview-sq" src="<?= upload_url($item['logo'], 'software') ?>" alt="">
        <label class="check"><input type="checkbox" name="delete_logo" value="1"> Delete logo</label>
    <?php endif; ?>
    <label>Logo (square PNG/JPG/WEBP/SVG, max 1MB) <input type="file" name="logo" accept="image/*"></label>
    <label>Display Order <input type="number" name="display_order" value="<?= esc(old('display_order', $item['display_order'] ?? 0)) ?>"></label>
    <label class="check"><input type="checkbox" name="published" value="1" <?= old('published', $item['published'] ?? 1) ? 'checked' : '' ?>> Published</label>
    <button class="btn-purple" type="submit">Save</button>
</form>
