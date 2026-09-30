<div class="admin-head">
    <h1>Contact Messages</h1>
</div>

<?php if (empty($items)): ?>
    <p class="empty" style="margin-top: 24px;">No messages received yet.</p>
<?php else: ?>
    <div style="display: grid; gap: 16px; margin-top: 20px;">
        <?php foreach ($items as $msg): ?>
            <article style="border: 1px solid var(--ink); background: #fff; padding: 20px;">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; flex-wrap: wrap; margin-bottom: 12px; border-bottom: 1px solid #e5e5e5; padding-bottom: 10px;">
                    <div>
                        <strong style="font-size: 18px;"><?= esc($msg['subject']) ?></strong>
                        <p style="margin: 4px 0 0; color: #555; font-size: 14px;">
                            From: <strong><?= esc($msg['name']) ?></strong> &lt;<a href="mailto:<?= esc($msg['email']) ?>" style="color: inherit;"><?= esc($msg['email']) ?></a>&gt;
                            <?php if (! empty($msg['ip_address'])): ?>
                                · <span style="font-size: 12px; color: #888;">IP: <?= esc($msg['ip_address']) ?></span>
                            <?php endif; ?>
                        </p>
                    </div>
                    <div style="display: flex; align-items: center; gap: 14px;">
                        <time style="font-size: 13px; color: #777;"><?= esc(date('M j, Y H:i', strtotime($msg['created_at'] ?? 'now'))) ?></time>
                        <form method="post" action="<?= base_url('admin/messages/' . $msg['id'] . '/delete') ?>" onsubmit="return confirm('Delete this message permanently?')">
                            <?= csrf_field() ?>
                            <button type="submit" style="color: #c1121f; font-weight: 600; cursor: pointer; background: none; border: 0; text-decoration: underline;">Delete</button>
                        </form>
                    </div>
                </div>
                <div style="white-space: pre-wrap; font-size: 15px; line-height: 1.6; color: #222;"><?= esc($msg['message']) ?></div>
            </article>
        <?php endforeach; ?>
    </div>
    <div style="margin-top: 20px;">
        <?= $pager->links() ?>
    </div>
<?php endif; ?>
