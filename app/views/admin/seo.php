<?php
  $title = 'Page titles & descriptions'; $subtitle = 'How each main page appears in search results.';
  $actions = '<a class="ad-btn" href="/sitemap.xml" target="_blank" rel="noopener">Sitemap ↗</a><a class="ad-btn" href="/robots.txt" target="_blank" rel="noopener">robots.txt ↗</a>';
  include __DIR__ . '/_top.php';
  $host = preg_replace('#^https?://#', '', $siteUrl);
?>
<form method="post" action="/admin/seo" data-busy>
  <input type="hidden" name="_csrf" value="<?= e($csrfToken) ?>">
  <?php foreach ($rows as $r): $k = bin2hex($r['path']); ?>
  <section class="ad-card ad-seo-row">
    <div class="ad-card__head"><h2><?= e($r['label']) ?></h2><a href="<?= e($r['path']) ?>" target="_blank" rel="noopener"><?= e($r['path']) ?> ↗</a></div>
    <div class="ad-seo-row__grid">
      <div>
        <label class="ad-label">SEO title</label>
        <input type="text" name="title_<?= $k ?>" value="<?= e($r['title']) ?>" maxlength="120" data-count="60">
        <label class="ad-label">Meta description</label>
        <textarea name="desc_<?= $k ?>" rows="3" maxlength="300" data-count="160"><?= e($r['description']) ?></textarea>
        <details class="ad-adv"><summary>Advanced</summary>
          <label class="ad-label">Social share image</label>
          <div class="ad-imgfield"><input type="text" name="og_<?= $k ?>" value="<?= e($r['og_image']) ?>" placeholder="Default image"><button type="button" class="ad-btn" data-pick-image>Choose</button></div>
          <label class="ad-label">Canonical URL</label>
          <input type="text" name="canon_<?= $k ?>" value="<?= e($r['canonical']) ?>" placeholder="<?= e($siteUrl . $r['path']) ?>">
          <label class="ad-check-row"><input type="checkbox" name="noindex_<?= $k ?>" <?= (int) $r['noindex'] ? 'checked' : '' ?>> Hide from search engines (noindex)</label>
        </details>
      </div>
      <div class="ad-serp ad-serp--static">
        <small><?= e($host) ?><?= $r['path'] === '/' ? '' : ' › ' . e(substr($r['path'], 1)) ?></small>
        <b><?= e($r['title'] ?: '(no title set)') ?></b>
        <p><?= e($r['description'] ?: '(no description set)') ?></p>
      </div>
    </div>
  </section>
  <?php endforeach; ?>
  <div class="ad-sticky-save"><button class="ad-btn ad-btn--primary" type="submit">Save all SEO settings</button></div>
</form>
<?php include __DIR__ . '/_picker.php'; ?>
<?php include __DIR__ . '/_bottom.php'; ?>
