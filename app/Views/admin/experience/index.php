<div class="admin-head">
    <h1>Experience</h1>
    <a class="btn-purple" href="<?= base_url('admin/experience/create') ?>">+ Experience</a>
</div>
<ul class="admin-list" data-sortable data-reorder="<?= base_url('admin/experience/reorder') ?>">
    <?php foreach ($items as $item): ?>
        <li data-id="<?= (int) $item['id'] ?>">
            <strong><?= esc($item['position']) ?></strong>
            <span><?= esc($item['company']) ?></span>
            <span><?= $item['published'] ? 'Published' : 'Draft' ?></span>
            <a href="<?= base_url('admin/experience/' . $item['id'] . '/edit') ?>">Edit</a>
            <form method="post" action="<?= base_url('admin/experience/' . $item['id'] . '/delete') ?>" onsubmit="return confirm('Delete this experience?')">
                <?= csrf_field() ?>
                <button type="submit">Delete</button>
            </form>
        </li>
    <?php endforeach; ?>
</ul>
