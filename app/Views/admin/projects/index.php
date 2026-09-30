<div class="admin-head">
    <h1>Projects</h1>
    <a class="btn-purple" href="<?= base_url('admin/projects/create') ?>">+ Project</a>
</div>
<form class="filter-bar" method="get">
    <input name="q" value="<?= esc($q ?? '') ?>" placeholder="Search project">
    <input name="category" value="<?= esc($category ?? '') ?>" placeholder="Filter category">
    <select name="status">
        <option value="">All statuses</option>
        <option value="published" <?= ($status ?? '') === 'published' ? 'selected' : '' ?>>Published</option>
        <option value="draft" <?= ($status ?? '') === 'draft' ? 'selected' : '' ?>>Draft</option>
    </select>
    <button class="btn-ghost" type="submit">Filter</button>
</form>
<ul class="admin-list" data-sortable data-reorder="<?= base_url('admin/projects/reorder') ?>">
    <?php foreach ($items as $item): ?>
        <li data-id="<?= (int) $item['id'] ?>">
            <strong><?= esc($item['title']) ?></strong>
            <span><?= esc($item['category']) ?></span>
            <span><?= $item['featured'] ? 'Featured' : '' ?></span>
            <span><?= $item['published'] ? 'Published' : 'Draft' ?></span>
            <a href="<?= base_url('admin/projects/' . $item['id'] . '/edit') ?>">Edit</a>
            <form method="post" action="<?= base_url('admin/projects/' . $item['id'] . '/delete') ?>" onsubmit="return confirm('Delete this project?')">
                <?= csrf_field() ?>
                <button type="submit">Delete</button>
            </form>
        </li>
    <?php endforeach; ?>
</ul>
<?= $pager->links() ?>
