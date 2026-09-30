<div class="admin-head">
    <h1>Skills</h1>
    <a class="btn-purple" href="<?= base_url('admin/skills/create') ?>">+ Skill</a>
</div>
<ul class="admin-list" data-sortable data-reorder="<?= base_url('admin/skills/reorder') ?>">
    <?php foreach ($items as $item): ?>
        <li data-id="<?= (int) $item['id'] ?>">
            <strong><?= esc($item['name']) ?></strong>
            <span><?= esc($item['category']) ?></span>
            <a href="<?= base_url('admin/skills/' . $item['id'] . '/edit') ?>">Edit</a>
            <form method="post" action="<?= base_url('admin/skills/' . $item['id'] . '/delete') ?>" onsubmit="return confirm('Delete this skill?')">
                <?= csrf_field() ?><button type="submit">Delete</button>
            </form>
        </li>
    <?php endforeach; ?>
</ul>
