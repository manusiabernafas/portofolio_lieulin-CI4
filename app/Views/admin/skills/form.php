<h1><?= esc($pageTitle) ?></h1>
<form class="form" method="post" action="<?= isset($item['id']) ? base_url('admin/skills/' . $item['id']) : base_url('admin/skills') ?>">
    <?= csrf_field() ?>
    <label>Name <input name="name" value="<?= esc(old('name', $item['name'] ?? '')) ?>" required></label>
    <label>Category
        <select name="category">
            <?php foreach (['Design','Development','Product','Tools','Soft Skills'] as $cat): ?>
                <option value="<?= $cat ?>" <?= old('category', $item['category'] ?? '') === $cat ? 'selected' : '' ?>><?= $cat ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>Level (1-5) <input type="number" min="1" max="5" name="level" value="<?= esc(old('level', $item['level'] ?? 4)) ?>"></label>
    <label>Percentage <input type="number" min="0" max="100" name="percentage" value="<?= esc(old('percentage', $item['percentage'] ?? 80)) ?>"></label>
    <label>Icon <input name="icon" value="<?= esc(old('icon', $item['icon'] ?? '')) ?>"></label>
    <label>Display Order <input type="number" name="display_order" value="<?= esc(old('display_order', $item['display_order'] ?? 0)) ?>"></label>
    <label class="check"><input type="checkbox" name="published" value="1" <?= old('published', $item['published'] ?? 1) ? 'checked' : '' ?>> Published</label>
    <button class="btn-purple" type="submit">Save</button>
</form>
