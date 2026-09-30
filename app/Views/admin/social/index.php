<h1>Social Media</h1>
<form class="form inline-form" method="post" action="<?= base_url('admin/social') ?>">
    <?= csrf_field() ?>
    <input name="platform" placeholder="Platform" required>
    <input name="url" placeholder="URL" required>
    <input name="icon" placeholder="Icon">
    <input type="number" name="display_order" value="0">
    <button class="btn-purple" type="submit">Add</button>
</form>
<ul class="admin-list" data-sortable data-reorder="<?= base_url('admin/social/reorder') ?>">
    <?php foreach ($items as $item): ?>
        <li data-id="<?= (int) $item['id'] ?>">
            <form method="post" action="<?= base_url('admin/social/' . $item['id']) ?>" class="inline-form">
                <?= csrf_field() ?>
                <input name="platform" value="<?= esc($item['platform']) ?>">
                <input name="url" value="<?= esc($item['url']) ?>">
                <input name="icon" value="<?= esc($item['icon']) ?>">
                <input type="number" name="display_order" value="<?= (int) $item['display_order'] ?>">
                <label class="check"><input type="checkbox" name="published" value="1" <?= $item['published'] ? 'checked' : '' ?>> On</label>
                <button class="btn-ghost" type="submit">Save</button>
            </form>
            <form method="post" action="<?= base_url('admin/social/' . $item['id'] . '/delete') ?>" onsubmit="return confirm('Delete this link?')">
                <?= csrf_field() ?><button type="submit">Delete</button>
            </form>
        </li>
    <?php endforeach; ?>
</ul>
