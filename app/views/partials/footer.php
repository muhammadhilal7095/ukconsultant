<footer class="footer fx fx2">
  <div class="fx2__band">
    <div class="container fx__cta">
      <div>
        <h2>Planning your move to the UK?</h2>
        <p>Tell us about your background and we'll tell you honestly which routes are worth your time.</p>
      </div>
      <div class="fx__cta-btns">
        <a href="/contact" class="sp-btn sp-btn--gold">Book a consultation</a>
        <a href="https://wa.me/447442507578" class="fx__wa" target="_blank" rel="noopener"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.4 8.4 0 0 1-12.6 7.3L3 21l2.2-5.2A8.4 8.4 0 1 1 21 11.5z"/></svg>Chat on WhatsApp</a>
      </div>
    </div>
  </div>
  <div class="container">
    <div class="fx__grid">
      <div class="fx__brand">
        <a href="/" class="brand brand--full" aria-label="Platinum Pathway Services home"><img src="/assets/img/logo-white.png" decoding="async" loading="lazy" width="900" height="508" alt="Platinum Pathway Services: Your Education. Our Guidance. A Brighter Future."></a>
        <p>UK study, work and business guidance for people moving to or building a career in the UK.</p>
        <?php require_once __DIR__ . '/social-icons.php';
        $socials = array_filter([['social_linkedin', 'LinkedIn'], ['social_facebook', 'Facebook'], ['social_instagram', 'Instagram'], ['social_youtube', 'YouTube'], ['social_x', 'X']], fn($s2) => $settings[$s2[0]] !== '');
        if ($socials): ?><div class="social">
          <?php foreach ($socials as $s2): ?><a href="<?= e($settings[$s2[0]]) ?>" target="_blank" rel="noopener me" aria-label="<?= $s2[1] ?>"><?= SOCIAL_ICONS[$s2[1]] ?></a><?php endforeach; ?>
        </div><?php endif; ?>
      </div>
      <div>
        <h3 class="fx__h">Company</h3>
        <ul class="fx__links">
          <li><a href="/about">About us</a></li>
          <li><a href="/uk-opportunities">UK opportunities</a></li>
          <li><a href="/career-resources">Career resources</a></li>
          <li><a href="/blog">Blog</a></li>
          <li><a href="/contact">Contact us</a></li>
          <li><a href="/courses">Approved courses</a></li>
          <li><a href="/faq">FAQ</a></li>
          <li><a href="/legal">Disclaimer &amp; privacy</a></li>
          <li><a href="/terms">Terms and conditions</a></li>
          <?php foreach ($footerPages ?? [] as $fp): ?><li><a href="/<?= e($fp['slug']) ?>"><?= e($fp['title']) ?></a></li><?php endforeach; ?>
        </ul>
      </div>
      <div>
        <h3 class="fx__h">Services</h3>
        <ul class="fx__links">
          <li><a href="/services/uk-university-admissions">Study in the UK</a></li>
          <li><a href="/services/skilled-worker-jobs">Skilled Worker jobs</a></li>
          <li><a href="/services/business-consultation">Business consultation</a></li>
          <li><a href="/services/fully-funded-programmes">Fully funded programmes</a></li>
          <li><a href="/services/research-and-publication">Research &amp; publication</a></li>
          <li><a href="/services/global-talent-visa">Global Talent</a></li>
          <li><a href="/services/uk-immigration-routes">Immigration routes</a></li>
        </ul>
      </div>
      <div>
        <h3 class="fx__h">Get in touch</h3>
        <ul class="fx__contact">
          <li><span class="fx__ic"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg></span><a href="mailto:support@platinumpathwayservices.co.uk">support@<wbr>platinumpathwayservices.co.uk</a></li>
          <li><span class="fx__ic"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/></svg></span><a href="tel:+447442507578">+44 7442 507578</a></li>
          <li><span class="fx__ic"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg></span><span>Manchester, United Kingdom</span></li>
          <li><span class="fx__ic"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></span><span>Monday to Friday, 9:00 to 18:00</span></li>
        </ul>
      </div>
    </div>
  </div>
  <div class="fx2__bottom">
    <div class="container fx__bottom">
      <span>&copy; <span id="year"><?= gmdate('Y') ?></span> Platinum Pathway Services. All rights reserved.</span>
      <nav aria-label="Legal"><a href="/legal">Disclaimer</a><a href="/legal#privacy">Privacy policy</a><a href="/terms">Terms</a><a href="#top" class="fx__top" onclick="window.scrollTo({top:0,behavior:'smooth'});return false;">Back to top &uarr;</a></nav>
    </div>
  </div>
</footer>

<a class="whatsapp" href="https://wa.me/447442507578" target="_blank" rel="noopener" aria-label="Chat on WhatsApp"><svg viewBox="0 0 24 24"><path d="M17.47 14.38c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.64.07-.3-.15-1.26-.46-2.39-1.47-.88-.79-1.48-1.76-1.65-2.06-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48s1.07 2.88 1.21 3.08c.15.2 2.1 3.2 5.08 4.49.71.31 1.26.49 1.69.62.71.23 1.36.2 1.87.12.57-.08 1.76-.72 2.01-1.42.25-.7.25-1.29.17-1.42-.07-.12-.27-.2-.57-.35zM12.05 21.5h-.01a9.43 9.43 0 0 1-4.8-1.32l-.35-.2-3.57.93.96-3.48-.23-.36a9.4 9.4 0 0 1-1.44-5.02c0-5.2 4.24-9.44 9.45-9.44a9.38 9.38 0 0 1 6.68 2.77 9.38 9.38 0 0 1 2.76 6.68c0 5.21-4.24 9.44-9.45 9.44zm8.04-17.48A11.3 11.3 0 0 0 12.05.7C5.78.7.68 5.8.68 12.06c0 2 .52 3.96 1.52 5.68L.58 23.7l6.1-1.6a11.33 11.33 0 0 0 5.37 1.37h.01c6.26 0 11.36-5.1 11.36-11.36 0-3.04-1.18-5.89-3.33-8.04z"/></svg></a>
<button class="to-top" aria-label="Back to top"><svg viewBox="0 0 24 24" fill="none" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="18 15 12 9 6 15"/></svg></button>

<script src="/assets/js/main.js?v=<?= e($assetVersion) ?>" defer></script>
<script src="/assets/js/assistant.js?v=<?= e($assetVersion) ?>" defer></script>
<?= $settings['body_code'] ?>
</body>
</html>
