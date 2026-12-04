<?php $title = 'Media library'; $subtitle = 'Images and PDFs used on the site.'; include __DIR__ . '/_top.php'; ?>
<section class="ad-card">
  <form class="ad-drop" method="post" action="/admin/media" enctype="multipart/form-data" data-dropzone>
    <input type="hidden" name="_csrf" value="<?= e($csrfToken) ?>">
    <span class="ad-drop__icon"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M17 8l-5-5-5 5M12 3v12"/></svg></span>
    <p><b>Drag images here</b> or <label class="ad-link">choose files<input type="file" name="files[]" accept="image/jpeg,image/png,image/webp,image/gif,image/avif,application/pdf" multiple hidden onchange="this.form.submit()"></label></p>
    <small class="ad-muted">JPG, PNG, WebP, GIF, AVIF or PDF, up to 10 MB each. Photos around 2000px wide load fastest.</small>
  </form>
</section>
<?php if (!$items): ?>
  <div class="ad-card"><p class="ad-muted">No files yet.</p></div>
<?php else: ?>
<div class="ad-media">
  <?php foreach ($items as $m): $url = '/uploads/' . $m['filename']; ?>
  <div class="ad-media__item">
    <div class="ad-media__thumb"><?php if (str_starts_with($m['mime'], 'image/')): ?><img src="<?= e($url) ?>" alt="<?= e($m['alt']) ?>" loading="lazy"><?php else: ?><span>PDF</span><?php endif; ?></div>
    <div class="ad-media__body">
      <small title="<?= e($m['original_name']) ?>"><?= e($m['original_name']) ?> · <?= round($m['size'] / 1024) ?> KB</small>
      <form method="post" action="/admin/media/<?= (int) $m['id'] ?>" class="ad-inline"><input type="hidden" name="_csrf" value="<?= e($csrfToken) ?>"><input type="text" name="alt" value="<?= e($m['alt']) ?>" placeholder="Alt text"><button class="ad-btn ad-btn--sm" type="submit">Save</button></form>
      <div class="ad-media__actions">
        <button type="button" class="ad-link" data-copy="<?= e($url) ?>">Copy link</button>
        <form method="post" action="/admin/media/<?= (int) $m['id'] ?>/delete" data-confirm="Delete this file? Posts using it will show a broken image."><input type="hidden" name="_csrf" value="<?= e($csrfToken) ?>"><button type="submit" class="ad-link ad-link--danger">Delete</button></form>
      </div>
    </div>
  </div>
  <?php endforeach; ?>
</div>
<?php endif; ?>
<?php include __DIR__ . '/_bottom.php'; ?>
