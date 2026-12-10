<?php include APP . '/views/partials/head.php'; ?>
<?php include APP . '/views/partials/header.php'; ?>
<?php $tick = '<span><svg viewBox="0 0 24 24" fill="none" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></span>'; ?>
<main id="main">
  <section class="vhero vhero--svc svp-hero">
    <div class="vhero__bg" style="background-image:url(<?= e($svc['image']) ?>)" aria-hidden="true"></div>
    <div class="container vhero__inner">
      <nav class="vhero__crumb" aria-label="Breadcrumb"><a href="/">Home</a><span aria-hidden="true">/</span><a href="/services">Our services</a><span aria-hidden="true">/</span><span><?= e($svc['name']) ?></span></nav>
      <span class="vhero__rule" aria-hidden="true"></span>
      <span class="svp-kicker"><?= e($svc['kicker']) ?></span>
      <h1><?= e($svc['h1']) ?></h1>
      <p><?= e($svc['description']) ?></p>
      <div class="vhero__actions"><a href="/contact?service=<?= e($svc['anchor']) ?>" class="btn btn--primary">Book a consultation</a><a href="https://wa.me/447442507578" class="btn btn--outline" target="_blank" rel="noopener">Ask on WhatsApp</a></div>
    </div>
  </section>

  <section class="sp-block">
    <div class="container sp-block__grid">
      <div class="sp-block__media reveal">
        <img src="<?= e($svc['image']) ?>" width="1600" height="1067" decoding="async" alt="<?= e($svc['imageAlt']) ?>">
      </div>
      <div class="sp-block__text reveal">
        <h2>How we help</h2>
        <?php foreach ($svc['intro'] as $para): ?><p class="sp-block__desc"><?= e($para) ?></p><?php endforeach; ?>
        <?php if (!empty($svc['regulated'])): ?><p class="svp-note">Formal immigration advice is regulated in the UK and is only given by authorised advisers. We always tell you which kind of help you're getting.</p><?php endif; ?>
        <h3 class="sp-h">What we help with</h3>
        <ul class="sp-list"><?php foreach ($svc['help'] as $h): ?><li><?= $tick ?><?= e($h) ?></li><?php endforeach; ?></ul>
        <div class="sp-get"><b>You'll come away with</b><p><?= e($svc['outcome']) ?></p></div>
      </div>
    </div>
  </section>

  <section class="section svp-two">
    <div class="container svp-two__grid">
      <div class="svp-who reveal">
        <h2>Is this service for you?</h2>
        <ul class="sp-list"><?php foreach ($svc['who'] as $w): ?><li><?= $tick ?><?= e($w) ?></li><?php endforeach; ?></ul>
      </div>
      <div class="svp-steps reveal">
        <h2>How it works</h2>
        <ol>
          <?php foreach ($svc['steps'] as $i => $st): ?>
          <li><span class="svp-steps__n"><?= sprintf('%02d', $i + 1) ?></span><div><h3><?= e($st[0]) ?></h3><p><?= e($st[1]) ?></p></div></li>
          <?php endforeach; ?>
        </ol>
      </div>
    </div>
  </section>

  <section class="section svp-faq" id="faq">
    <div class="container svp-narrow">
      <h2>Frequently asked questions</h2>
      <?php foreach ($svc['faqs'] as $f): ?>
      <details class="svp-faq__item"><summary><?= e($f[0]) ?></summary><p><?= e($f[1]) ?></p></details>
      <?php endforeach; ?>
      <p class="svp-more">More answers on our <a href="/faq">frequently asked questions</a> page.</p>
    </div>
  </section>

  <section class="section svp-rel">
    <div class="container">
      <h2>Related services</h2>
      <div class="svp-rel__grid">
        <?php foreach ($related as $r): ?>
        <a class="svp-rel__card" href="/services/<?= e($r['slug']) ?>">
          <img src="<?= e($r['image']) ?>" width="1600" height="1067" decoding="async" loading="lazy" alt="<?= e($r['imageAlt']) ?>">
          <span class="svp-rel__body"><b><?= e($r['label']) ?></b><small><?= e($r['kicker']) ?></small></span>
        </a>
        <?php endforeach; ?>
      </div>
      <p class="svp-more"><a href="/services">See all nine services</a></p>
    </div>
  </section>

  <section class="section" style="padding-top:0">
    <div class="container">
      <div class="cta reveal" style="background-image:url(/assets/img/london-dusk.webp)">
        <div><h2>Ready to talk it through?</h2><p>Tell us a little about your situation and we'll suggest the next step.</p></div>
        <a href="/contact?service=<?= e($svc['anchor']) ?>" class="btn btn--primary">Book a consultation</a>
      </div>
    </div>
  </section>
</main>
<?php include APP . '/views/partials/footer.php'; ?>
