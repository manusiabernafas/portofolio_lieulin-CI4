<h1><?= esc($pageTitle) ?></h1>
<form class="form" method="post" action="<?= isset($item['id']) ? base_url('admin/experience/' . $item['id']) : base_url('admin/experience') ?>" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <label>Position <input name="position" value="<?= esc(old('position', $item['position'] ?? '')) ?>" required></label>
    <label>Company <input name="company" value="<?= esc(old('company', $item['company'] ?? '')) ?>" required></label>
    <label>Location <input name="location" value="<?= esc(old('location', $item['location'] ?? '')) ?>"></label>
    <label>Start Date <input type="date" name="start_date" value="<?= esc(old('start_date', $item['start_date'] ?? '')) ?>"></label>
    <label>End Date <input type="date" name="end_date" value="<?= esc(old('end_date', $item['end_date'] ?? '')) ?>"></label>
    <label>Description <textarea name="description" rows="5"><?= esc(old('description', $item['description'] ?? '')) ?></textarea></label>
    <label>Display Order <input type="number" name="display_order" value="<?= esc(old('display_order', $item['display_order'] ?? 0)) ?>"></label>
    <label class="check"><input type="checkbox" name="published" value="1" <?= old('published', $item['published'] ?? 1) ? 'checked' : '' ?>> Published</label>
    <label>Company Logo <input type="file" name="company_logo" accept="image/*"></label>
    <button class="btn-purple" type="submit">Save</button>
</form>
