<?php include APP . '/views/partials/head.php'; ?>
<?php include APP . '/views/partials/header.php'; ?>
<?php
  $arrow = '<svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg>';
  $filtered = $q !== '' || $category !== '';
  $first = $page === 1 && !$filtered && $posts ? $posts[0] : null;
  $rest = array_slice($posts, $first ? 1 : 0);
  $qs = function (int $n) use ($category, $q) {
    $p = [];
    if ($category !== '') $p[] = 'category=' . rawurlencode($category);
    if ($q !== '') $p[] = 'q=' . rawurlencode($q);
    if ($n > 1) $p[] = 'page=' . $n;
    return '/blog' . ($p ? '?' . implode('&', $p) : '');
  };
?>
<main id="main">
  <section class="vhero bh">
    <div class="vhero__bg" style="background-image:url(/assets/img/resources-video-poster.webp)" aria-hidden="true">
      <video class="vhero__video" autoplay muted loop playsinline preload="metadata" poster="/assets/img/resources-video-poster.webp">
        <source src="/assets/video/hero-4.mp4" type="video/mp4" media="(min-width: 700px)">
        <source src="/assets/video/hero-4-m.mp4" type="video/mp4">
      </video>
    </div>
    <div class="container vhero__inner">
      <nav class="vhero__crumb" aria-label="Breadcrumb"><a href="/">Home</a><span aria-hidden="true">/</span><?php if ($filtered): ?><a href="/blog">Blog</a><span aria-hidden="true">/</span><span><?= e($category ?: 'Search') ?></span><?php else: ?><span>Blog</span><?php endif; ?></nav>
      <span class="vhero__rule" aria-hidden="true"></span>
      <h1><?= e($q !== '' ? 'Results for “' . $q . '”' : ($category ?: 'Insights & guides')) ?></h1>
      <p><?= e($filtered ? $total . ' article' . ($total === 1 ? '' : 's') . ($category !== '' && $q === '' ? ' in this topic' : ' found') . '.' : 'Practical, honest guides on studying, working and building a business in the UK, written from what we see with clients every week.') ?></p>
      <form class="bl-search" action="/blog" method="get" role="search">
        <?php if ($category !== ''): ?><input type="hidden" name="category" value="<?= e($category) ?>"><?php endif; ?>
        <input type="search" name="q" value="<?= e($q) ?>" placeholder="Search the guides…" aria-label="Search articles">
        <button type="submit" aria-label="Search"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3"/></svg></button>
      </form>
      <?php if ($categories): ?>
      <div class="bh-topics">
        <span>Topics:</span>
        <?php foreach ($categories as $c): ?><a href="/blog?category=<?= rawurlencode($c['category']) ?>"<?= $category === $c['category'] ? ' class="on"' : '' ?>><?= e($c['category']) ?></a><?php endforeach; ?>
      </div>
      <?php endif; ?>
    </div>
  </section>

  <?php if ($first): ?>
  <section class="bf">
    <div class="container">
      <a class="bf-card reveal" href="/blog/<?= e($first['slug']) ?>">
        <?php if ($first['cover_image']): ?><img src="<?= e($first['cover_image']) ?>" alt="<?= e($first['cover_alt'] ?: $first['title']) ?>"><?php endif; ?>
        <div class="bf-card__shade" aria-hidden="true"></div>
        <div class="bf-card__body">
          <span class="bf-card__label">Latest article<?php if ($first['category']): ?> · <?= e($first['category']) ?><?php endif; ?></span>
          <h2><?= e($first['title']) ?></h2>
          <p><?= e(truncate($first['excerpt'], 190)) ?></p>
          <div class="bf-card__meta">
            <span class="bf-av" aria-hidden="true"><img src="/assets/img/logo-mark-white.png" width="240" height="144" decoding="async" loading="lazy" alt="" style="width:76%;height:auto"></span>
            <span><b><?= e($first['author_name'] ?: $site['name']) ?></b><?= e(format_date($first['published_at'])) ?> · <?= reading_time($first['content']) ?> min read</span>
            <span class="bf-card__go"><?= $arrow ?></span>
          </div>
        </div>
      </a>
    </div>
  </section>
  <?php endif; ?>

  <section class="bl2">
    <div class="container bl2__grid">
      <div class="bl2__main">
        <div class="bl2__head">
          <h2><?= e($filtered ? ($q !== '' ? 'Search results' : $category) : 'All articles') ?></h2>
          <?php if ($filtered): ?><a href="/blog" class="sp-back">Clear filter</a><?php elseif ($total): ?><span><?= $total ?> article<?= $total === 1 ? '' : 's' ?></span><?php endif; ?>
        </div>

        <?php if (!$posts): ?>
          <div class="bl-empty">
            <h2><?= $filtered ? 'No articles found' : 'Articles coming soon' ?></h2>
            <p><?= $filtered ? 'Try a different word, or browse all articles.' : 'We\'re writing our first guides. In the meantime, the team is happy to answer your questions directly.' ?></p>
            <a href="<?= $filtered ? '/blog' : '/contact' ?>" class="sp-btn"><?= $filtered ? 'All articles' : 'Ask us a question' ?></a>
          </div>
        <?php elseif (!$rest): ?>
          <p class="bl2__none">That's everything for now. New guides are added regularly.</p>
        <?php else: ?>
        <div class="bl2__list">
          <?php foreach ($rest as $p): ?>
          <a class="bc reveal" href="/blog/<?= e($p['slug']) ?>">
            <div class="bc__img"><?php if ($p['cover_image']): ?><img src="<?= e($p['cover_image']) ?>" alt="<?= e($p['cover_alt'] ?: $p['title']) ?>" loading="lazy"><?php endif; ?></div>
            <div class="bc__body">
              <span class="bc__meta"><?php if ($p['category']): ?><b><?= e($p['category']) ?></b><?php endif; ?><span><?= e(format_date($p['published_at'])) ?></span><span><?= reading_time($p['content']) ?> min read</span></span>
              <h3><?= e($p['title']) ?></h3>
              <p><?= e(truncate($p['excerpt'], 150)) ?></p>
              <span class="bl-more">Read article <?= $arrow ?></span>
            </div>
          </a>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <?php if ($pages > 1): ?>
        <nav class="bl-pager" aria-label="Pages">
          <?php if ($page > 1): ?><a href="<?= e($qs($page - 1)) ?>" rel="prev">← Newer</a><?php endif; ?>
          <span>Page <?= $page ?> of <?= $pages ?></span>
          <?php if ($page < $pages): ?><a href="<?= e($qs($page + 1)) ?>" rel="next">Older →</a><?php endif; ?>
        </nav>
        <?php endif; ?>
      </div>

      <aside class="bs">
        <div class="bs-box bs-box--navy">
          <span class="bs-kicker">Talk to us</span>
          <h3>Not sure which route fits you?</h3>
          <p>Tell us about your degree, job and plans. We'll tell you honestly what's realistic.</p>
          <a href="/contact" class="sp-btn sp-btn--gold">Book a consultation</a>
          <a href="https://wa.me/447442507578" class="bs-wa" target="_blank" rel="noopener">Or message us on WhatsApp</a>
        </div>

        <?php if ($categories): ?>
        <div class="bs-box">
          <h3 class="bs-title">Browse by topic</h3>
          <ul class="bs-topics">
            <li><a href="/blog"<?= $category === '' ? ' class="on"' : '' ?>><span>All articles</span><em><?= array_sum(array_map('intval', array_column($categories, 'n'))) ?></em></a></li>
            <?php foreach ($categories as $c): ?><li><a href="/blog?category=<?= rawurlencode($c['category']) ?>"<?= $category === $c['category'] ? ' class="on"' : '' ?>><span><?= e($c['category']) ?></span><em><?= (int) $c['n'] ?></em></a></li><?php endforeach; ?>
          </ul>
        </div>
        <?php endif; ?>

        <?php if ($recent): ?>
        <div class="bs-box">
          <h3 class="bs-title">Recent articles</h3>
          <ul class="bs-recent">
            <?php foreach ($recent as $r): ?>
            <li><a href="/blog/<?= e($r['slug']) ?>">
              <span class="bs-recent__img"><?php if ($r['cover_image']): ?><img src="<?= e($r['cover_image']) ?>" alt="" loading="lazy"><?php endif; ?></span>
              <span><b><?= e($r['title']) ?></b><small><?= e(format_date($r['published_at'])) ?></small></span>
            </a></li>
            <?php endforeach; ?>
          </ul>
        </div>
        <?php endif; ?>

        <?php if ($tags): ?>
        <div class="bs-box">
          <h3 class="bs-title">Popular tags</h3>
          <div class="bs-tags"><?php foreach ($tags as $tg): ?><a href="/blog?q=<?= rawurlencode((string) $tg) ?>"><?= e($tg) ?></a><?php endforeach; ?></div>
        </div>
        <?php endif; ?>

        <div class="bs-box bs-box--cream">
          <h3 class="bs-title">Free checklists</h3>
          <p>UK-style CV, interview preparation and the documents to gather before you apply.</p>
          <a href="/career-resources#tips" class="sp-back">See the checklists</a>
        </div>
      </aside>
    </div>
  </section>

  <section class="sp-end">
    <div class="container">
      <div class="sp-cta reveal">
        <div><span class="luxs__rule" aria-hidden="true"></span><h2>Want advice on your own situation?</h2><p>Articles are general. For a plan that fits you, talk to us.</p></div>
        <a href="/contact" class="sp-btn sp-btn--gold">Book a consultation</a>
      </div>
    </div>
  </section>
</main>
<?php include APP . '/views/partials/footer.php'; ?>
