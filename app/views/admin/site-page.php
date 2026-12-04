<?php
  $title = $row['label'];
  $subtitle = 'Website page at <code>' . e($row['path']) . '</code>. Edit how it appears on Google and when shared on WhatsApp, Facebook or LinkedIn.';
  $actions = '<a class="ad-btn" href="/admin/pages">← All pages</a><a class="ad-btn" href="' . e($row['path']) . '" target="_blank" rel="noopener">View page ↗</a>';
  include __DIR__ . '/_top.php';
  $host = preg_replace('#^https?://#', '', $siteUrl);
?>
<form class="ad-editor" method="post" action="/admin/pages/site" data-editor data-busy>
  <input type="hidden" name="_csrf" value="<?= e($csrfToken) ?>">
  <input type="hidden" name="path" value="<?= e($row['path']) ?>">

  <div class="ad-editor__main">
    <section class="ad-card ad-seo" style="margin-top:0">
      <div class="ad-card__head"><h2>Google listing</h2><span class="ad-muted">Live preview</span></div>
      <div class="ad-serp" data-serp>
        <small data-serp-url><?= e($host) ?><?= $row['path'] === '/' ? '' : ' › ' . e(substr($row['path'], 1)) ?></small>
        <b data-serp-title><?= e($row['title'] ?: $row['label']) ?></b>
        <p data-serp-desc><?= e($row['description'] ?: 'Add a meta description so Google shows a good summary.') ?></p>
      </div>
      <label class="ad-label">SEO title <small>Shown as the blue link on Google. Best 30–65 characters; put the most important words first.</small></label>
      <input type="text" name="meta_title" value="<?= e($row['title']) ?>" maxlength="120" data-count="60" data-serp-src="title">
      <label class="ad-label">Meta description <small>The grey text under the link. Best 110–160 characters; say what the visitor gets and why they should click.</small></label>
      <textarea name="meta_description" rows="4" maxlength="300" data-count="160" data-serp-src="desc"><?= e($row['description']) ?></textarea>
      <details class="ad-adv"><summary>Advanced</summary>
        <label class="ad-label">Canonical URL <small>Leave empty unless this page's content officially lives at another address.</small></label>
        <input type="text" name="canonical" value="<?= e($row['canonical']) ?>" placeholder="<?= e($siteUrl . $row['path']) ?>">
        <label class="ad-check-row"><input type="checkbox" name="noindex" <?= (int) $row['noindex'] ? 'checked' : '' ?>> <span><b>Hide this page from Google</b> (noindex)<br><small class="ad-muted">Only for pages you don't want in search results.</small></span></label>
      </details>
    </section>

    <div class="ad-note">
      <b>Changing the words or photos on this page</b>
      <p>This page's layout, text and images are part of the website design, so they're edited in the site files rather than here. For new content you can manage yourself, create a <a href="/admin/pages/new">custom page</a> or a <a href="/admin/posts/new">blog post</a>.</p>
    </div>
  </div>

  <aside class="ad-editor__side">
    <section class="ad-card">
      <h3 class="ad-card__title">Save</h3>
      <p class="ad-muted" style="margin:0 0 14px;font-size:.88rem">Last updated <?= e(format_date($row['updated_at'])) ?></p>
      <div class="ad-publish">
        <button class="ad-btn ad-btn--primary ad-btn--block" type="submit">Save changes</button>
        <a class="ad-btn ad-btn--block" href="<?= e($row['path']) ?>" target="_blank" rel="noopener">View page ↗</a>
      </div>
    </section>
    <section class="ad-card">
      <h3 class="ad-card__title">Share image</h3>
      <div class="ad-cover" data-cover-preview><?php if ($row['og_image']): ?><img src="<?= e($row['og_image']) ?>" alt=""><?php else: ?><span>Default site image</span><?php endif; ?></div>
      <div class="ad-imgfield"><input type="text" name="og_image" value="<?= e($row['og_image']) ?>" placeholder="Default image" data-cover-input><button type="button" class="ad-btn" data-pick-image data-target="og_image">Choose</button></div>
      <small class="ad-muted" style="display:block;margin-top:8px">Shown when someone shares this page. Best size 1200 × 630.</small>
    </section>
  </aside>
</form>
<?php include __DIR__ . '/_picker.php'; ?>
<?php include __DIR__ . '/_bottom.php'; ?>
