<?php include APP . '/views/partials/head.php'; ?>
<?php include APP . '/views/partials/header.php'; ?>
<main id="main">
  <?php if ($preview): ?><div class="bl-preview">Preview: this post is not published yet. <a href="/admin/posts/<?= (int) $post['id'] ?>">Back to editor</a></div><?php endif; ?>
  <article class="bp">
    <header class="bp-head">
      <div class="container bp-head__inner">
        <nav class="bp-crumb" aria-label="Breadcrumb"><a href="/">Home</a><span>/</span><a href="/blog">Blog</a><?php if ($post['category']): ?><span>/</span><a href="/blog?category=<?= rawurlencode($post['category']) ?>"><?= e($post['category']) ?></a><?php endif; ?></nav>
        <span class="luxs__rule" aria-hidden="true"></span>
        <h1><?= e($post['title']) ?></h1>
        <?php if ($post['excerpt']): ?><p class="bp-lead"><?= e($post['excerpt']) ?></p><?php endif; ?>
        <div class="bp-meta">
          <span class="bp-av" aria-hidden="true"><img src="/assets/img/logo-mark-white.png" width="240" height="144" decoding="async" loading="lazy" alt="" style="width:76%;height:auto"></span>
          <div>
            <b><?= e($post['author_name'] ?: $site['name']) ?></b>
            <span><time datetime="<?= e($seo['publishedTime']) ?>"><?= e(format_date($post['published_at'])) ?></time><?php if ($updated): ?> · Updated <time datetime="<?= e($seo['modifiedTime']) ?>"><?= e(format_date($post['updated_at'])) ?></time><?php endif; ?> · <?= $readMins ?> min read</span>
          </div>
        </div>
      </div>
    </header>

    <?php if ($post['cover_image']): ?>
    <figure class="bp-cover container"><img src="<?= e($post['cover_image']) ?>" alt="<?= e($post['cover_alt'] ?: $post['title']) ?>"></figure>
    <?php endif; ?>

    <div class="container bp-layout">
      <div class="bp-main">
        <?php $h2s = array_values(array_filter($toc, fn($x) => $x['level'] === 2)); if (count($h2s) >= 3): ?>
        <nav class="bp-toc" aria-label="In this article">
          <b>In this article</b>
          <ol><?php foreach ($h2s as $h): ?><li><a href="#<?= e($h['id']) ?>"><?= e($h['text']) ?></a></li><?php endforeach; ?></ol>
        </nav>
        <?php endif; ?>
        <div class="bp-body prose"><?= $body ?></div>

        <?php if ($faqs): ?>
        <section class="bp-faq" id="faq">
          <h2>Frequently asked questions</h2>
          <div class="rs-acc">
            <?php foreach ($faqs as $i => $f): ?><details<?= $i === 0 ? ' open' : '' ?>><summary><?= e($f['q']) ?></summary><p><?= e($f['a']) ?></p></details><?php endforeach; ?>
          </div>
        </section>
        <?php endif; ?>

        <div class="bp-author">
          <span class="bp-author__av" aria-hidden="true"><img src="/assets/img/logo-mark-white.png" width="240" height="144" decoding="async" loading="lazy" alt="" style="width:76%;height:auto"></span>
          <div>
            <small>Written by</small>
            <b><?= e($post['author_name'] ?: $site['name']) ?></b>
            <p><?= e($authorBio ?: 'Platinum Pathway Services helps students, professionals and founders plan their move to the UK, with honest advice on study, work and business routes.') ?></p>
            <a href="/about">About us →</a>
          </div>
        </div>
      </div>
      <aside class="bp-side">
        <div class="bp-box">
          <h3>Talk to us about your plans</h3>
          <p>Every situation is different. Tell us yours and we'll tell you honestly what's realistic.</p>
          <a href="/contact" class="sp-btn">Book a consultation</a>
          <a href="https://wa.me/447442507578" target="_blank" rel="noopener" class="bp-wa">Or message us on WhatsApp</a>
        </div>
        <div class="bp-share">
          <span>Share</span>
          <?php $u = rawurlencode($seo['canonical']); $t = rawurlencode($post['title']); ?>
          <a href="https://wa.me/?text=<?= $t ?>%20<?= $u ?>" target="_blank" rel="noopener">WhatsApp</a>
          <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?= $u ?>" target="_blank" rel="noopener">LinkedIn</a>
          <a href="https://www.facebook.com/sharer/sharer.php?u=<?= $u ?>" target="_blank" rel="noopener">Facebook</a>
          <a href="https://twitter.com/intent/tweet?url=<?= $u ?>&amp;text=<?= $t ?>" target="_blank" rel="noopener">X</a>
        </div>
      </aside>
    </div>

    <?php if ($post['tags']): ?>
    <div class="container bp-tags"><?php foreach (explode(',', $post['tags']) as $tg): $tg = trim($tg); if ($tg !== ''): ?><a href="/blog?q=<?= rawurlencode($tg) ?>">#<?= e($tg) ?></a><?php endif; endforeach; ?></div>
    <?php endif; ?>
    <p class="container bp-note">This article is general information, not legal or immigration advice. UK rules change often, so always check the latest guidance on GOV.UK.</p>
  </article>

  <?php if ($related): ?>
  <section class="bl bl--related">
    <div class="container">
      <div class="luxs__head reveal"><span class="luxs__rule" aria-hidden="true"></span><h2>Keep reading</h2></div>
      <div class="bl-grid">
        <?php foreach ($related as $p): ?>
        <a class="bl-card reveal" href="/blog/<?= e($p['slug']) ?>">
          <div class="bl-card__img"><?php if ($p['cover_image']): ?><img src="<?= e($p['cover_image']) ?>" alt="<?= e($p['cover_alt'] ?: $p['title']) ?>" loading="lazy"><?php endif; ?><?php if ($p['category']): ?><span><?= e($p['category']) ?></span><?php endif; ?></div>
          <div class="bl-card__body"><span class="bl-meta"><?= e(format_date($p['published_at'])) ?></span><h3><?= e($p['title']) ?></h3><p><?= e(truncate($p['excerpt'], 120)) ?></p></div>
        </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
  <?php endif; ?>
</main>
<?php include APP . '/views/partials/footer.php'; ?>
