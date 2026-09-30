<div class="admin-head">
    <h1>Software</h1>
    <a class="btn-purple" href="<?= base_url('admin/software/create') ?>">+ Software</a>
</div>
<ul class="admin-list" data-sortable data-reorder="<?= base_url('admin/software/reorder') ?>">
    <?php foreach ($items as $item): ?>
        <li data-id="<?= (int) $item['id'] ?>">
            <strong><?= esc($item['name']) ?></strong>
            <span><?= esc($item['category']) ?></span>
            <a href="<?= base_url('admin/software/' . $item['id'] . '/edit') ?>">Edit</a>
            <form method="post" action="<?= base_url('admin/software/' . $item['id'] . '/delete') ?>" onsubmit="return confirm('Delete this software?')">
                <?= csrf_field() ?><button type="submit">Delete</button>
            </form>
        </li>
    <?php endforeach; ?>
</ul>
