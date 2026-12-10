<div class="topbar">
  <div class="container">
    <span class="topbar__tag"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>Monday to Friday, 9:00 to 18:00</span>
    <span class="topbar__right">
      <a href="mailto:support@platinumpathwayservices.co.uk"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg><span class="tb-long">support@<wbr>platinumpathwayservices.co.uk</span><span class="tb-short">Email us</span></a>
      <a href="tel:+447442507578"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/></svg>+44 7442 507578</a>
    </span>
  </div>
</div>

<header class="header">
  <div class="container">
    <a href="/" class="brand brand--logo" aria-label="Platinum Pathway Services home"><img class="brand__img" src="/assets/img/logo-horizontal.png" decoding="async" width="973" height="164" alt="Platinum Pathway Services"></a>
    <button class="nav-toggle" aria-label="Open menu" aria-expanded="false"><span></span></button>
    <nav class="nav" aria-label="Main">
      <?php foreach ([['/', 'Home'], ['/about', 'About Us'], ['/services', 'Our Services'], ['/courses', 'Courses'], ['/uk-opportunities', 'UK Opportunities'], ['/career-resources', 'Resources'], ['/blog', 'Blog'], ['/contact', 'Contact Us']] as $n):
        $active = $n[0] === '/' ? $currentPath === '/' : str_starts_with($currentPath, $n[0]); ?>
      <a href="<?= $n[0] ?>"<?= $active ? ' class="active" aria-current="page"' : '' ?>><?= e($n[1]) ?></a>
      <?php endforeach; ?>
      <a href="/contact" class="btn btn--primary">Book a consultation</a>
    </nav>
  </div>
</header>
