<?php include APP . '/views/partials/head.php'; ?>
<?php include APP . '/views/partials/header.php'; ?>
<main id="main">
  <section class="page-hero" style="background-image:url(/assets/img/students-group.webp)">
    <div class="container">
      <div class="breadcrumb"><a href="/">Home</a> / FAQ</div>
      <h1>Frequently asked questions</h1>
      <p>Straight answers about our education consultancy, how consultations work and what we can and can't do for you.</p>
    </div>
  </section>

  <section class="section">
    <div class="container legal-layout">
      <aside class="legal-toc">
        <strong>On this page</strong>
        <a href="#general">General questions</a>
        <?php foreach ($services as $sv): ?><a href="#<?= e($sv['slug']) ?>"><?= e($sv['label']) ?></a><?php endforeach; ?>
      </aside>
      <div class="legal-body svp-faq">
        <h2 id="general">General questions</h2>
        <?php foreach ($general as $f): ?>
        <details class="svp-faq__item"><summary><?= e($f['q']) ?></summary><p><?= e($f['a']) ?></p></details>
        <?php endforeach; ?>

        <?php foreach ($services as $sv): ?>
        <h2 id="<?= e($sv['slug']) ?>"><?= e($sv['label']) ?></h2>
        <?php foreach ($sv['faqs'] as $f): ?>
        <details class="svp-faq__item"><summary><?= e($f[0]) ?></summary><p><?= e($f[1]) ?></p></details>
        <?php endforeach; ?>
        <p class="svp-more">Read more about our <a href="/services/<?= e($sv['slug']) ?>"><?= e($sv['label']) ?> service</a>.</p>
        <?php endforeach; ?>

        <div class="sp-get" style="margin-top:48px"><b>Still have a question?</b><p><a href="/contact">Send us a message</a> or <a href="https://wa.me/447442507578" target="_blank" rel="noopener">ask on WhatsApp</a> and we'll get back to you.</p></div>
      </div>
    </div>
  </section>
</main>
<?php include APP . '/views/partials/footer.php'; ?>
