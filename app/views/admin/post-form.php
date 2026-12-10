<?php
  $P = fn(string $k) => (string) ($post[$k] ?? '');
  $title = $P('id') && $P('id') !== '0' ? 'Edit post' : 'New post'; $editor = true;
  include __DIR__ . '/_top.php';
  $pid = (int) ($post['id'] ?? 0);
  $dt = $P('published_at') !== '' ? substr(str_replace(' ', 'T', $P('published_at')), 0, 16) : '';
?>
<form class="ad-editor" method="post" action="/admin/posts<?= $pid ? '/' . $pid : '' ?>" data-editor data-busy>
  <input type="hidden" name="_csrf" value="<?= e($csrfToken) ?>">
  <?php if ($errors): ?><div class="ad-error"><?= e(implode(' ', $errors)) ?></div><?php endif; ?>

  <div class="ad-editor__main">
    <input class="ad-title-input" type="text" name="title" value="<?= e($P('title')) ?>" placeholder="Post title" required data-slug-source maxlength="200">
    <div class="ad-slug">www.yoursite.com/blog/<input type="text" name="slug" value="<?= e($P('slug')) ?>" data-slug placeholder="auto-from-title"></div>

    <label class="ad-label">Content</label>
    <div class="ad-quill" data-quill-for="content"><?= $P('content') ?></div>
    <input type="hidden" name="content" value="">

    <label class="ad-label" for="excerpt">Short summary <small>Shown on the blog list. If empty, the start of the post is used.</small></label>
    <textarea id="excerpt" name="excerpt" rows="3" maxlength="400" data-count="160"><?= e($P('excerpt')) ?></textarea>

    <section class="ad-card ad-seo">
      <div class="ad-card__head"><h2>SEO</h2><span class="ad-muted">How this post appears on Google</span></div>
      <div class="ad-serp" data-serp>
        <small data-serp-url>yoursite.com › blog › <?= e($P('slug') ?: '…') ?></small>
        <b data-serp-title><?= e($P('meta_title') ?: ($P('title') ?: 'Post title')) ?></b>
        <p data-serp-desc><?= e($P('meta_description') ?: ($P('excerpt') ?: 'Add a meta description so Google shows a good summary.')) ?></p>
      </div>
      <label class="ad-label">Focus keyword <small>The main search phrase you want this post to rank for, e.g. "UK skilled worker visa sponsor"</small></label>
      <input type="text" name="focus_keyword" value="<?= e($P('focus_keyword')) ?>" data-keyword>
      <ul class="ad-seo-tips" data-seo-tips></ul>
      <label class="ad-label">SEO title <small>Best under 60 characters. Leave empty to use the post title.</small></label>
      <input type="text" name="meta_title" value="<?= e($P('meta_title')) ?>" maxlength="120" data-count="60" data-serp-src="title">
      <label class="ad-label">Meta description <small>Best 120–160 characters.</small></label>
      <textarea name="meta_description" rows="3" maxlength="300" data-count="160" data-serp-src="desc"><?= e($P('meta_description')) ?></textarea>
      <label class="ad-label">FAQ <small>Optional. Shown at the end of the article and can appear as expandable questions in Google results. Format: a line starting with <b>Q:</b>, the next line starting with <b>A:</b>, and a blank line between each pair.</small></label>
      <textarea name="faq" rows="6" placeholder="Q: How long does a Skilled Worker application take?&#10;A: …&#10;&#10;Q: …&#10;A: …"><?= e($P('faq')) ?></textarea>
      <details class="ad-adv"><summary>Advanced</summary>
        <label class="ad-label">Social share image <small>Shown when the post is shared on WhatsApp, Facebook or LinkedIn. Defaults to the cover image.</small></label>
        <div class="ad-imgfield"><input type="text" name="og_image" value="<?= e($P('og_image')) ?>" placeholder="/uploads/…"><button type="button" class="ad-btn" data-pick-image>Choose</button></div>
        <label class="ad-label">Canonical URL <small>Only if this content first appeared elsewhere.</small></label>
        <input type="text" name="canonical" value="<?= e($P('canonical')) ?>" placeholder="https://…">
        <label class="ad-check-row"><input type="checkbox" name="noindex" <?= (int) $P('noindex') ? 'checked' : '' ?>> Hide this post from search engines (noindex)</label>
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
      <label class="ad-label">Publish date <small>(UTC). Set a future date to schedule.</small></label>
      <input type="datetime-local" name="published_at" value="<?= e($dt) ?>">
      <label class="ad-label">Author name</label>
      <input type="text" name="author_name" value="<?= e($P('author_name')) ?>" placeholder="e.g. Platinum Pathway Services">
      <div class="ad-publish">
        <button class="ad-btn ad-btn--primary ad-btn--block" type="submit">Save</button>
        <?php if ($pid): ?><a class="ad-btn ad-btn--block" href="/blog/<?= e($P('slug')) ?>?preview=1" target="_blank" rel="noopener">Preview ↗</a><?php endif; ?>
      </div>
    </section>

    <section class="ad-card">
      <h3 class="ad-card__title">Cover image</h3>
      <div class="ad-cover" data-cover-preview><?php if ($P('cover_image')): ?><img src="<?= e($P('cover_image')) ?>" alt=""><?php else: ?><span>No image</span><?php endif; ?></div>
      <div class="ad-imgfield"><input type="text" name="cover_image" value="<?= e($P('cover_image')) ?>" placeholder="/uploads/…" data-cover-input><button type="button" class="ad-btn" data-pick-image data-target="cover_image">Choose</button></div>
      <label class="ad-label">Image description (alt text) <small>Helps Google and screen readers.</small></label>
      <input type="text" name="cover_alt" value="<?= e($P('cover_alt')) ?>">
    </section>

    <section class="ad-card">
      <h3 class="ad-card__title">Category & tags</h3>
      <label class="ad-label">Category</label>
      <select name="category" data-category>
        <option value="">None</option>
        <?php foreach ($categories as $c): ?><option<?= $P('category') === $c ? ' selected' : '' ?>><?= e($c) ?></option><?php endforeach; ?>
        <?php if ($P('category') !== '' && !in_array($P('category'), $categories, true)): ?><option selected><?= e($P('category')) ?></option><?php endif; ?>
        <option value="__new">+ New category…</option>
      </select>
      <input type="text" name="category_new" placeholder="New category name" hidden data-category-new>
      <label class="ad-label">Tags <small>Separate with commas</small></label>
      <input type="text" name="tags" value="<?= e($P('tags')) ?>" placeholder="cv, interviews, skilled worker">
    </section>
  </aside>
</form>
<?php if ($pid): ?>
<form class="ad-danger" method="post" action="/admin/posts/<?= $pid ?>/delete" data-confirm="Delete this post permanently?">
  <input type="hidden" name="_csrf" value="<?= e($csrfToken) ?>"><button type="submit">Delete post</button>
</form>
<?php endif; ?>
<?php include __DIR__ . '/_picker.php'; ?>
<?php include __DIR__ . '/_bottom.php'; ?>
