<?php
  $P = fn(string $k) => (string) ($page[$k] ?? '');
  $pid = (int) ($page['id'] ?? 0);
  $title = $pid ? 'Edit page' : 'New page'; $editor = true;
  include __DIR__ . '/_top.php';
?>
<form class="ad-editor" method="post" action="/admin/pages<?= $pid ? '/' . $pid : '' ?>" data-editor data-busy>
  <input type="hidden" name="_csrf" value="<?= e($csrfToken) ?>">
  <?php if ($errors): ?><div class="ad-error"><?= e(implode(' ', $errors)) ?></div><?php endif; ?>
  <div class="ad-editor__main">
    <input class="ad-title-input" type="text" name="title" value="<?= e($P('title')) ?>" placeholder="Page title" required data-slug-source maxlength="200">
    <div class="ad-slug">www.yoursite.com/<input type="text" name="slug" value="<?= e($P('slug')) ?>" data-slug placeholder="auto-from-title"></div>
    <label class="ad-label" for="subtitle">Subtitle <small>Shown under the title in the page banner.</small></label>
    <input id="subtitle" type="text" name="subtitle" value="<?= e($P('subtitle')) ?>" maxlength="300">
    <label class="ad-label">Content</label>
    <div class="ad-quill" data-quill-for="content"><?= $P('content') ?></div>
    <input type="hidden" name="content" value="">

    <section class="ad-card ad-seo">
      <div class="ad-card__head"><h2>SEO</h2><span class="ad-muted">How this page appears on Google</span></div>
      <div class="ad-serp" data-serp>
        <small data-serp-url>yoursite.com › <?= e($P('slug') ?: '…') ?></small>
        <b data-serp-title><?= e($P('meta_title') ?: ($P('title') ?: 'Page title')) ?></b>
        <p data-serp-desc><?= e($P('meta_description') ?: ($P('subtitle') ?: 'Add a meta description so Google shows a good summary.')) ?></p>
      </div>
      <label class="ad-label">SEO title <small>Best under 60 characters.</small></label>
      <input type="text" name="meta_title" value="<?= e($P('meta_title')) ?>" maxlength="120" data-count="60" data-serp-src="title">
      <label class="ad-label">Meta description <small>Best 120–160 characters.</small></label>
      <textarea name="meta_description" rows="3" maxlength="300" data-count="160" data-serp-src="desc"><?= e($P('meta_description')) ?></textarea>
      <label class="ad-label">FAQ <small>Optional. Shown at the end of the page and can appear as expandable questions in Google results. Format: a line starting with <b>Q:</b>, the next line starting with <b>A:</b>, and a blank line between each pair.</small></label>
      <textarea name="faq" rows="6" placeholder="Q: How long does a Skilled Worker application take?&#10;A: …&#10;&#10;Q: …&#10;A: …"><?= e($P('faq')) ?></textarea>
      <details class="ad-adv"><summary>Advanced</summary>
        <label class="ad-label">Social share image</label>
        <div class="ad-imgfield"><input type="text" name="og_image" value="<?= e($P('og_image')) ?>" placeholder="/uploads/…"><button type="button" class="ad-btn" data-pick-image>Choose</button></div>
        <label class="ad-label">Canonical URL</label>
        <input type="text" name="canonical" value="<?= e($P('canonical')) ?>" placeholder="https://…">
        <label class="ad-check-row"><input type="checkbox" name="noindex" <?= (int) $P('noindex') ? 'checked' : '' ?>> Hide this page from search engines (noindex)</label>
      </details>
    </section>
  </div>
  <aside class="ad-editor__side">
    <section class="ad-card">
      <h3 class="ad-card__title">Publish</h3>
      <label class="ad-label">Status</label>
      <select name="status">
        <option value="draft"<?= $P('status') !== 'published' ? ' selected' : '' ?>>Draft</option>
        <option value="published"<?= $P('status') === 'published' ? ' selected' : '' ?>>Published</option>
      </select>
      <label class="ad-check-row"><input type="checkbox" name="show_in_footer" <?= (int) $P('show_in_footer') ? 'checked' : '' ?>> Show a link in the footer</label>
      <div class="ad-publish">
        <button class="ad-btn ad-btn--primary ad-btn--block" type="submit">Save</button>
        <?php if ($pid): ?><a class="ad-btn ad-btn--block" href="/<?= e($P('slug')) ?>?preview=1" target="_blank" rel="noopener">Preview ↗</a><?php endif; ?>
      </div>
    </section>
    <section class="ad-card">
      <h3 class="ad-card__title">Banner image</h3>
      <div class="ad-cover" data-cover-preview><?php if ($P('hero_image')): ?><img src="<?= e($P('hero_image')) ?>" alt=""><?php else: ?><span>Default London image</span><?php endif; ?></div>
      <div class="ad-imgfield"><input type="text" name="hero_image" value="<?= e($P('hero_image')) ?>" placeholder="/uploads/…" data-cover-input><button type="button" class="ad-btn" data-pick-image data-target="hero_image">Choose</button></div>
    </section>
  </aside>
</form>
<?php if ($pid): ?>
<form class="ad-danger" method="post" action="/admin/pages/<?= $pid ?>/delete" data-confirm="Delete this page permanently?">
  <input type="hidden" name="_csrf" value="<?= e($csrfToken) ?>"><button type="submit">Delete page</button>
</form>
<?php endif; ?>
<?php include __DIR__ . '/_picker.php'; ?>
<?php include __DIR__ . '/_bottom.php'; ?>
