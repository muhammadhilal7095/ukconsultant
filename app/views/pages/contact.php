<?php include APP . '/views/partials/head.php'; ?>
<?php include APP . '/views/partials/header.php'; ?>
<main id="main">
  <section class="vhero">
    <div class="vhero__bg" style="background-image:url(/assets/img/contact-video-poster.jpg)" aria-hidden="true">
      <video class="vhero__video" autoplay muted loop playsinline preload="metadata" poster="/assets/img/contact-video-poster.jpg">
        <source src="/assets/video/hero-5.mp4" type="video/mp4" media="(min-width: 700px)">
        <source src="/assets/video/hero-5-m.mp4" type="video/mp4">
      </video>
    </div>
    <div class="container vhero__inner">
      <nav class="vhero__crumb" aria-label="Breadcrumb"><a href="/">Home</a><span aria-hidden="true">/</span><span>Contact us</span></nav>
      <span class="vhero__rule" aria-hidden="true"></span>
      <h1>Get in touch</h1>
      <p>Fill in the form below or send us a WhatsApp message. We'll reply and set up a time to talk.</p>
      <ul class="vhero__facts vhero__facts--links vhero__facts--3">
        <li><a href="#contact-form"><b>Send a message</b><span>Use the form below</span></a></li>
        <li><a href="https://wa.me/447442507578" target="_blank" rel="noopener"><b>WhatsApp</b><span>+44 7442 507578</span></a></li>
        <li><a href="mailto:support@platinumpathwayservices.co.uk"><b>Email</b><span>support@<wbr>platinumpathwayservices.co.uk</span></a></li>
      </ul>
    </div>
  </section>

  <section class="ct">
    <div class="container ct__grid">
      <div class="ct__form reveal">
        <span class="luxs__rule op-rule" aria-hidden="true"></span>
        <h2>Send us a message</h2>
        <p class="ct__intro">A few lines about your background and what you want to do in the UK is enough to start.</p>
        <form id="contact-form" class="form" action="/api/contact" method="post" novalidate>
          <div class="hp" aria-hidden="true"><label>Leave this empty <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
          <div class="form-row">
            <div><label for="name">Full name *</label><input id="name" name="name" type="text" required autocomplete="name"></div>
            <div><label for="email">Email address *</label><input id="email" name="email" type="email" required autocomplete="email"></div>
          </div>
          <div class="form-row">
            <div><label for="phone">Phone / WhatsApp</label><input id="phone" name="phone" type="tel" autocomplete="tel"></div>
            <div><label for="country">Country of residence</label><input id="country" name="country" type="text" autocomplete="country-name"></div>
          </div>
          <div>
            <label for="service">Service of interest *</label>
            <select id="service" name="service" required>
              <option value="">Select a service</option>
              <option value="business">UK Business Consultation</option>
              <option value="employment">UK Skilled Worker Jobs &amp; Employment</option>
              <option value="study">UK Student Visa &amp; Study Abroad</option>
              <option value="scholarships">UK Funded Courses &amp; Scholarships</option>
              <option value="research">Research &amp; Publication Support</option>
              <option value="courses">Approved courses (online study)</option>
              <option value="innovator">UK Innovator Founder Visa</option>
              <option value="global-talent">UK Global Talent Visa</option>
              <option value="career">UK Career Coaching &amp; Professional Development</option>
              <option value="immigration">UK Immigration Consultancy</option>
              <option value="general">Not sure – general consultation</option>
            </select>
          </div>
          <div><label for="message">Your message *</label><textarea id="message" name="message" required placeholder="Briefly describe your background and what you want to achieve in the UK."></textarea></div>
          <label class="consent"><input type="checkbox" name="consent" value="1" required><span>I agree to my details being used to respond to my enquiry, as described in the <a href="/legal#privacy">Privacy Policy</a>. I understand no outcome is guaranteed.</span></label>
          <div><button type="submit" class="sp-btn ct-submit">Send message</button></div>
          <div id="form-msg" class="form-msg" role="status">Thank you. Your enquiry has been received and our team will be in touch shortly.</div>
        </form>
      </div>
      <aside class="ct__side reveal">
        <div class="ct__card">
          <h3>Contact details</h3>
          <ul class="ct__list">
            <li><span class="ct__ic"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg></span><div><small>Email</small><a href="mailto:support@platinumpathwayservices.co.uk">support@<wbr>platinumpathwayservices.co.uk</a></div></li>
            <li><span class="ct__ic"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/></svg></span><div><small>Phone / WhatsApp</small><a href="tel:+447442507578">+44 7442 507578</a></div></li>
            <li><span class="ct__ic"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg></span><div><small>Office</small><span>[Your office address]</span></div></li>
            <li><span class="ct__ic"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></span><div><small>Office hours</small><span>Monday to Friday, 9:00 to 18:00</span></div></li>
          </ul>
          <p class="ct__note">Consultations by video call, WhatsApp or in person.</p>
        </div>
        <div class="ct__next">
          <h3>What happens next</h3>
          <ol>
            <li><span>01</span><div><b>We read your message</b><small>And reply to set up a time to talk.</small></div></li>
            <li><span>02</span><div><b>First conversation</b><small>Your background, goals, budget and timeline.</small></div></li>
            <li><span>03</span><div><b>A written plan</b><small>The route that fits, and what you'll need.</small></div></li>
          </ol>
        </div>
      </aside>
    </div>
  </section>
</main>
<?php include APP . '/views/partials/footer.php'; ?>
