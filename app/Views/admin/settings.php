<h1>Settings</h1>
<form class="form" method="post" action="<?= base_url('admin/settings') ?>">
    <?= csrf_field() ?>
    <label>Site name <input name="site_name" value="<?= esc($settings['site_name'] ?? '') ?>"></label>
    <label>Meta description <textarea name="meta_description" rows="3"><?= esc($settings['meta_description'] ?? '') ?></textarea></label>
    <label>Footer note <input name="footer_note" value="<?= esc($settings['footer_note'] ?? '') ?>"></label>
    <label>Contact intro <input name="contact_intro" value="<?= esc($settings['contact_intro'] ?? '') ?>"></label>
    <label>New admin password <input type="password" name="new_password" placeholder="Leave blank to keep current"></label>
    <button class="btn-purple" type="submit">Save Changes</button>
</form>
