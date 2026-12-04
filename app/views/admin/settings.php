<?php $title = 'Site settings'; $subtitle = 'Business details, search and tracking.'; include __DIR__ . '/_top.php'; ?>
<form method="post" action="/admin/settings" class="ad-settings" data-busy>
  <input type="hidden" name="_csrf" value="<?= e($csrfToken) ?>">

  <section class="ad-card" id="general">
    <div class="ad-card__head"><h2>General</h2></div>
    <div class="ad-two">
      <label class="ad-label">Business name<input type="text" name="site_name" value="<?= e($st['site_name']) ?>"></label>
      <label class="ad-label">Website address (domain)
        <input type="url" name="site_url" value="<?= e($st['site_url']) ?>" placeholder="https://www.yourdomain.co.uk">
        <small>Used for Google, the sitemap and social sharing. Set this once your domain is live. Currently: <code><?= e($siteUrl) ?></code></small>
      </label>
      <label class="ad-label">Contact email<input type="email" name="contact_email" value="<?= e($st['contact_email']) ?>"></label>
      <label class="ad-label">Contact phone<input type="text" name="contact_phone" value="<?= e($st['contact_phone']) ?>"></label>
      <label class="ad-label">Default social share image
        <div class="ad-imgfield"><input type="text" name="default_og_image" value="<?= e($st['default_og_image']) ?>"><button type="button" class="ad-btn" data-pick-image>Choose</button></div>
      </label>
      <label class="ad-label">Blog posts per page<input type="number" name="posts_per_page" min="3" max="30" value="<?= e($st['posts_per_page']) ?>"></label>
    </div>
  </section>

  <section class="ad-card" id="search">
    <div class="ad-card__head"><h2>Google Search Console & Analytics</h2></div>
    <ol class="ad-steps">
      <li>Open <a href="https://search.google.com/search-console" target="_blank" rel="noopener">Google Search Console</a> and add your domain as a <b>URL prefix</b> property.</li>
      <li>Choose <b>HTML tag</b> verification, copy the tag, and paste it below. Save, then click <b>Verify</b> in Search Console.</li>
      <li>In Search Console go to <b>Sitemaps</b> and submit: <code><?= e($siteUrl) ?>/sitemap.xml</code></li>
    </ol>
    <div class="ad-two">
      <label class="ad-label">Google Search Console verification
        <input type="text" name="gsc_verification" value="<?= e($st['gsc_verification']) ?>" placeholder='Paste the whole &lt;meta name="google-site-verification" …&gt; tag or just the code'>
      </label>
      <label class="ad-label">Bing Webmaster verification <small>(optional)</small>
        <input type="text" name="bing_verification" value="<?= e($st['bing_verification']) ?>" placeholder="msvalidate.01 code">
      </label>
      <label class="ad-label">Google Analytics 4 Measurement ID
        <input type="text" name="ga4_id" value="<?= e($st['ga4_id']) ?>" placeholder="G-XXXXXXXXXX">
        <small>Contact form submissions are sent to Analytics as a <code>generate_lead</code> event.</small>
      </label>
    </div>
  </section>

  <section class="ad-card" id="social">
    <div class="ad-card__head"><h2>Social profiles</h2></div>
    <p class="ad-muted">Shown as icons in the website footer and shared with Google, which helps it connect your business across the web. Leave empty to hide.</p>
    <div class="ad-two">
      <label class="ad-label">LinkedIn<input type="url" name="social_linkedin" value="<?= e($st['social_linkedin']) ?>" placeholder="https://www.linkedin.com/company/…"></label>
      <label class="ad-label">Facebook<input type="url" name="social_facebook" value="<?= e($st['social_facebook']) ?>" placeholder="https://www.facebook.com/…"></label>
      <label class="ad-label">Instagram<input type="url" name="social_instagram" value="<?= e($st['social_instagram']) ?>" placeholder="https://www.instagram.com/…"></label>
      <label class="ad-label">YouTube<input type="url" name="social_youtube" value="<?= e($st['social_youtube']) ?>" placeholder="https://www.youtube.com/@…"></label>
      <label class="ad-label">X (Twitter)<input type="url" name="social_x" value="<?= e($st['social_x']) ?>" placeholder="https://x.com/…"></label>
      <label class="ad-label">TikTok<input type="url" name="social_tiktok" value="<?= e($st['social_tiktok']) ?>" placeholder="https://www.tiktok.com/@…"></label>
      <label class="ad-label">X / Twitter handle <small>For link previews, e.g. @mhconsultancy</small><input type="text" name="twitter_handle" value="<?= e($st['twitter_handle']) ?>"></label>
    </div>
  </section>

  <section class="ad-card" id="local">
    <div class="ad-card__head"><h2>Business address & hours (local SEO)</h2></div>
    <p class="ad-muted">Used in Google's business data so you can appear for searches like "UK visa consultant near me". Use exactly the same details as your Google Business Profile.</p>
    <div class="ad-two">
      <label class="ad-label">Street address<input type="text" name="address_street" value="<?= e($st['address_street']) ?>"></label>
      <label class="ad-label">Town or city<input type="text" name="address_city" value="<?= e($st['address_city']) ?>"></label>
      <label class="ad-label">Postcode<input type="text" name="address_postcode" value="<?= e($st['address_postcode']) ?>"></label>
      <label class="ad-label">Country code <small>GB for the United Kingdom, PK for Pakistan</small><input type="text" name="address_country" value="<?= e($st['address_country']) ?>" maxlength="2"></label>
      <label class="ad-label">Opening hours <small>Format: Mo-Fr 09:00-18:00 (add more separated by commas, e.g. Mo-Fr 09:00-18:00, Sa 10:00-14:00)</small><input type="text" name="opening_hours" value="<?= e($st['opening_hours']) ?>"></label>
    </div>
  </section>

  <section class="ad-card" id="author">
    <div class="ad-card__head"><h2>Author bio</h2></div>
    <p class="ad-muted">Shown under every blog post. Google rewards content written by people with real experience, so mention yours: years in the field, qualifications, and the kind of clients you help.</p>
    <label class="ad-label">Bio<textarea name="author_bio" rows="4" maxlength="600" data-count="300"><?= e($st['author_bio']) ?></textarea></label>
  </section>

  <section class="ad-card" id="advanced">
    <div class="ad-card__head"><h2>Advanced SEO</h2></div>
    <input type="hidden" name="_checks" value="1">
    <label class="ad-check-row"><input type="checkbox" name="force_canonical_host" <?= $st['force_canonical_host'] === '1' ? 'checked' : '' ?>> <span><b>Always use the main website address</b><br><small class="ad-muted">Redirects http → https and www ↔ non-www to match the address above, so Google only sees one version of each page. Turn on once the site is live.</small></span></label>
    <label class="ad-check-row"><input type="checkbox" name="indexnow_enabled" <?= $st['indexnow_enabled'] === '1' ? 'checked' : '' ?>> <span><b>Notify search engines instantly when you publish (IndexNow)</b><br><small class="ad-muted">Bing, Yandex and others are told about new and updated posts and pages straight away. Works once the website address is set. Your key file: <code>/<?= e($st['indexnow_key']) ?>.txt</code></small></span></label>
    <div class="ad-note">
      <b>Files search engines read</b>
      <p><a href="/sitemap.xml" target="_blank" rel="noopener">sitemap.xml</a> · <a href="/robots.txt" target="_blank" rel="noopener">robots.txt</a> · <a href="/llms.txt" target="_blank" rel="noopener">llms.txt</a> (for AI assistants) · <a href="/blog/feed.xml" target="_blank" rel="noopener">RSS feed</a> · <a href="/site.webmanifest" target="_blank" rel="noopener">web app manifest</a></p>
    </div>
  </section>

  <section class="ad-card" id="email">
    <div class="ad-card__head"><h2>Enquiry notifications</h2></div>
    <label class="ad-label">Send new enquiry alerts to<input type="email" name="notify_email" value="<?= e($st['notify_email']) ?>"></label>
    <p class="ad-note <?= $smtp ? 'ad-note--ok' : '' ?>"><?= $smtp ? '✓ Email sending is set up through SMTP.' : 'Alerts are sent with the hosting\'s built-in email. If they don\'t arrive (check spam too), add your email account\'s SMTP details to <code>config.php</code>. Enquiries are always saved here in the admin either way.' ?></p>
  </section>

  <section class="ad-card" id="code">
    <div class="ad-card__head"><h2>Tracking & custom code</h2></div>
    <p class="ad-muted">For tools like Google Tag Manager, Meta Pixel, Microsoft Clarity, live chat or cookie banners. Only paste code from services you trust: it runs on every public page.</p>
    <label class="ad-label">Code inside &lt;head&gt;<textarea name="head_code" rows="5" class="ad-code" spellcheck="false"><?= e($st['head_code']) ?></textarea></label>
    <label class="ad-label">Code before &lt;/body&gt;<textarea name="body_code" rows="5" class="ad-code" spellcheck="false"><?= e($st['body_code']) ?></textarea></label>
  </section>

  <div class="ad-sticky-save"><button class="ad-btn ad-btn--primary" type="submit">Save settings</button></div>
</form>
<?php include __DIR__ . '/_picker.php'; ?>
<?php include __DIR__ . '/_bottom.php'; ?>
