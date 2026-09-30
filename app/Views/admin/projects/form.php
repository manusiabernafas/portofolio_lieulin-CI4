<h1><?= esc($pageTitle) ?></h1>
<form class="form" method="post" action="<?= isset($item['id']) ? base_url('admin/projects/' . $item['id']) : base_url('admin/projects') ?>" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <label>Title <input name="title" value="<?= esc(old('title', $item['title'] ?? '')) ?>" required></label>
    <label>Slug <input name="slug" value="<?= esc(old('slug', $item['slug'] ?? '')) ?>" placeholder="auto from title if empty"></label>
    <label>Short Description <textarea name="short_description" rows="3"><?= esc(old('short_description', $item['short_description'] ?? '')) ?></textarea></label>
    <label>Full Description <textarea name="full_description" rows="6"><?= esc(old('full_description', $item['full_description'] ?? '')) ?></textarea></label>
    <?php if (! empty($item['thumbnail'])): ?>
        <img class="preview" src="<?= upload_url($item['thumbnail'], 'projects') ?>" alt="">
    <?php endif; ?>
    <label>Thumbnail <input type="file" name="thumbnail" accept="image/*"></label>
    <fieldset>
        <legend>Gallery</legend>
        <input type="file" name="gallery[]" accept="image/*" multiple>
        <div class="thumb-row">
            <?php foreach ($gallery as $img): ?>
                <figure>
                    <img src="<?= upload_url($img['image'], 'projects/gallery') ?>" alt="">
                    <input type="number" name="gallery_order[<?= (int) $img['id'] ?>]" value="<?= (int) $img['display_order'] ?>">
                    <button form="del-gal-<?= (int) $img['id'] ?>">Delete</button>
                </figure>
            <?php endforeach; ?>
        </div>
    </fieldset>
    <fieldset>
        <legend>Case Study Images</legend>
        <p>Upload the large walkthrough frames shown when a visitor clicks Read Case Study.</p>
        <label>Cover case study image <input type="file" name="case_study_image" accept="image/*"></label>
        <label>+ Upload Case Study <input type="file" name="case_studies[]" accept="image/*" multiple></label>
        <div class="thumb-row" data-sortable>
            <?php foreach ($caseStudies as $img): ?>
                <figure data-id="<?= (int) $img['id'] ?>">
                    <img src="<?= upload_url($img['image'], 'projects/case-study') ?>" alt="">
                    <input name="case_studies_captions[]" placeholder="Caption" disabled>
                    <input type="number" name="case_studies_order[<?= (int) $img['id'] ?>]" value="<?= (int) $img['display_order'] ?>">
                    <button form="del-cs-<?= (int) $img['id'] ?>">Delete</button>
                </figure>
            <?php endforeach; ?>
        </div>
    </fieldset>
    <label>Category <input name="category" value="<?= esc(old('category', $item['category'] ?? '')) ?>"></label>
    <label>Client <input name="client" value="<?= esc(old('client', $item['client'] ?? '')) ?>"></label>
    <label>Role <input name="role" value="<?= esc(old('role', $item['role'] ?? '')) ?>"></label>
    <label>Project Date <input type="date" name="project_date" value="<?= esc(old('project_date', $item['project_date'] ?? '')) ?>"></label>
    <label>Technologies <input name="technologies" value="<?= esc(old('technologies', $item['technologies'] ?? '')) ?>"></label>
    <label>Challenge <textarea name="challenge" rows="4"><?= esc(old('challenge', $item['challenge'] ?? '')) ?></textarea></label>
    <label>Process <textarea name="process" rows="4"><?= esc(old('process', $item['process'] ?? '')) ?></textarea></label>
    <label>Solution <textarea name="solution" rows="4"><?= esc(old('solution', $item['solution'] ?? '')) ?></textarea></label>
    <label>Result <textarea name="result" rows="4"><?= esc(old('result', $item['result'] ?? '')) ?></textarea></label>
    <label>Live URL <input name="live_url" value="<?= esc(old('live_url', $item['live_url'] ?? '')) ?>"></label>
    <label>Repository URL <input name="repository_url" value="<?= esc(old('repository_url', $item['repository_url'] ?? '')) ?>"></label>
    <label>Display Order <input type="number" name="display_order" value="<?= esc(old('display_order', $item['display_order'] ?? 0)) ?>"></label>
    <label class="check"><input type="checkbox" name="featured" value="1" <?= old('featured', $item['featured'] ?? 0) ? 'checked' : '' ?>> Featured</label>
    <label class="check"><input type="checkbox" name="published" value="1" <?= old('published', $item['published'] ?? 1) ? 'checked' : '' ?>> Published</label>
    <button class="btn-purple" type="submit">Save Changes</button>
</form>
<?php foreach ($gallery as $img): ?>
    <form id="del-gal-<?= (int) $img['id'] ?>" method="post" action="<?= base_url('admin/projects/gallery/' . $img['id'] . '/delete') ?>"><?= csrf_field() ?></form>
<?php endforeach; ?>
<?php foreach ($caseStudies as $img): ?>
    <form id="del-cs-<?= (int) $img['id'] ?>" method="post" action="<?= base_url('admin/projects/case-study/' . $img['id'] . '/delete') ?>"><?= csrf_field() ?></form>
<?php endforeach; ?>
