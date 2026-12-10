<?php include APP . '/views/partials/head.php'; ?>
<?php include APP . '/views/partials/header.php'; ?>
<main id="main">
  <?php if ($page['status'] !== 'published'): ?><div class="bl-preview">Preview: this page is not published yet. <a href="/admin/pages/<?= (int) $page['id'] ?>">Back to editor</a></div><?php endif; ?>
  <section class="vhero vhero--short">
    <div class="vhero__bg" style="background-image:url(<?= e($page['hero_image'] ?: '/assets/img/services-video-poster.webp') ?>)" aria-hidden="true"></div>
    <div class="container vhero__inner">
      <nav class="vhero__crumb" aria-label="Breadcrumb"><a href="/">Home</a><span aria-hidden="true">/</span><span><?= e($page['title']) ?></span></nav>
      <span class="vhero__rule" aria-hidden="true"></span>
      <h1><?= e($page['title']) ?></h1>
      <?php if ($page['subtitle']): ?><p><?= e($page['subtitle']) ?></p><?php endif; ?>
    </div>
  </section>
  <section class="cp">
    <div class="container cp__inner">
      <div class="prose"><?= $page['content'] ?></div>
      <?php if ($faqs): ?>
      <section class="bp-faq" id="faq">
        <h2>Frequently asked questions</h2>
        <div class="rs-acc">
          <?php foreach ($faqs as $i => $f): ?><details<?= $i === 0 ? ' open' : '' ?>><summary><?= e($f['q']) ?></summary><p><?= e($f['a']) ?></p></details><?php endforeach; ?>
        </div>
      </section>
      <?php endif; ?>
    </div>
  </section>
  <section class="sp-end">
    <div class="container">
      <div class="sp-cta reveal">
        <div><span class="luxs__rule" aria-hidden="true"></span><h2>Have a question about this?</h2><p>Tell us about your situation and we'll tell you honestly what's realistic.</p></div>
        <a href="/contact" class="sp-btn sp-btn--gold">Book a consultation</a>
      </div>
    </div>
  </section>
</main>
<?php include APP . '/views/partials/footer.php'; ?>
