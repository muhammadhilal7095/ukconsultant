<?php include APP . '/views/partials/head.php'; ?>
<?php include APP . '/views/partials/header.php'; ?>
<main id="main">
  <section class="vhero">
    <div class="vhero__bg" style="background-image:url(/assets/img/about-video-poster.webp)" aria-hidden="true">
      <video class="vhero__video" autoplay muted loop playsinline preload="metadata" poster="/assets/img/about-video-poster.webp">
        <source src="/assets/video/hero-3.mp4" type="video/mp4" media="(min-width: 700px)">
        <source src="/assets/video/hero-3-m.mp4" type="video/mp4">
      </video>
    </div>
    <div class="container vhero__inner">
      <nav class="vhero__crumb" aria-label="Breadcrumb"><a href="/">Home</a><span aria-hidden="true">/</span><span>About us</span></nav>
      <span class="vhero__rule" aria-hidden="true"></span>
      <h1>About us</h1>
      <p>A small consultancy that helps people study, work and do business in the UK, and only the UK.</p>
      <ul class="vhero__facts">
        <li><b>UK only</b><span>One country, followed closely</span></li>
        <li><b>9 services</b><span>Study, research, work, business and visas</span></li>
        <li><b>Regulated advice</b><span>Given by authorised advisers</span></li>
      </ul>
    </div>
  </section>

  <!-- NOTE: The "How we started" story below is a sample. Replace it with your real story before publishing. -->
  <section class="section story">
    <div class="container story__grid">
      <div class="story__text">
        <div class="reveal">
          <span class="luxs__rule story__rule" aria-hidden="true"></span>
          <h2>How we started</h2>
          <p class="story__lead">It started because the same questions kept coming up.</p>
          <p>Friends, relatives and former colleagues wanted to know how to get into a UK university, whether their job would qualify for sponsorship, or whether a business idea could get them a visa. A lot of them had already paid someone and come away with the wrong advice.</p>
          <p>So we kept it narrow. We work on the UK, and we try to know it well.</p>
        </div>
        <div class="story__know reveal">
          <div><span>01</span><b>Universities</b><small>Courses, entry requirements and what each city costs</small></div>
          <div><span>02</span><b>Hiring</b><small>Who sponsors, and what UK recruiters look for</small></div>
          <div><span>03</span><b>Company setup</b><small>Structures, registration and business plans</small></div>
          <div><span>04</span><b>Visa routes</b><small>How the routes fit together, and who qualifies</small></div>
        </div>
      </div>
      <div class="story__photo reveal">
        <img src="/assets/img/westminster.webp" width="1600" height="1066" decoding="async" alt="Westminster and the Houses of Parliament, London" loading="lazy">
        <blockquote class="story__quote"><span aria-hidden="true">&ldquo;</span>We don't do Canada, Australia or Dubai. Just the UK.</blockquote>
      </div>
    </div>
  </section>

  <section class="who2s">
    <div class="container">
      <div class="luxs__head reveal">
        <span class="luxs__rule" aria-hidden="true"></span>
        <h2>Who we usually work with</h2>
        <p>Most of our clients fit one of these four groups. If you're somewhere in between, that's fine too.</p>
      </div>
      <div class="who2s__grid">
        <a class="who2 reveal" href="/services/uk-university-admissions">
          <img src="/assets/img/study.webp" width="1600" height="1067" decoding="async" alt="Students in a library" loading="lazy">
          <div class="who2__body">
            <span class="who2__num">01</span>
            <h3>Students</h3>
            <p>Choosing a university, applying and finding funding.</p>
            <span class="who2__more">See how we help <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></span>
          </div>
        </a>
        <a class="who2 reveal" href="/services/skilled-worker-jobs">
          <img src="/assets/img/employment.webp" width="1600" height="1067" decoding="async" alt="Professional in a suit" loading="lazy">
          <div class="who2__body">
            <span class="who2__num">02</span>
            <h3>Professionals</h3>
            <p>Looking for a sponsored job in their field.</p>
            <span class="who2__more">See how we help <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></span>
          </div>
        </a>
        <a class="who2 reveal" href="/services/innovator-founder-visa">
          <img src="/assets/img/innovator.webp" width="1600" height="900" decoding="async" alt="Founder presenting to a team" loading="lazy">
          <div class="who2__body">
            <span class="who2__num">03</span>
            <h3>Founders</h3>
            <p>Starting a business in the UK or moving one here.</p>
            <span class="who2__more">See how we help <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></span>
          </div>
        </a>
        <a class="who2 reveal" href="/services/global-talent-visa">
          <img src="/assets/img/global-talent.webp" width="1600" height="1067" decoding="async" alt="People working at computers" loading="lazy">
          <div class="who2__body">
            <span class="who2__num">04</span>
            <h3>Researchers &amp; tech</h3>
            <p>Checking whether they can apply for Global Talent.</p>
            <span class="who2__more">See how we help <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></span>
          </div>
        </a>
      </div>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <div class="head-row reveal"><div><h2>What we will and won't do</h2><p>Better to say this clearly at the start.</p></div></div>
      <div class="grid grid--2">
        <div class="promise promise--yes reveal">
          <h3><span>✓</span> We will</h3>
          <ul>
            <li>Look at your situation honestly, even if the answer is "not yet"</li>
            <li>Tell you if a route isn't right for you, even if you then don't book anything else</li>
            <li>Help you prepare CVs, statements, shortlists and business plans</li>
            <li>Tell you when your case needs a regulated immigration adviser</li>
          </ul>
        </div>
        <div class="promise promise--no reveal">
          <h3><span>✕</span> We won't</h3>
          <ul>
            <li>Promise you a visa, a job, an admission or a place on a fully funded programme</li>
            <li>Pretend we decide anything. Employers, universities and the Home Office do</li>
            <li>Give regulated immigration advice ourselves unless we're authorised to</li>
            <li>Push you towards a service you don't need</li>
          </ul>
        </div>
      </div>
    </div>
  </section>

  <section class="section" style="padding-top:0">
    <div class="container">
      <div class="cta reveal" style="background-image:url(/assets/img/london-dusk.webp)">
        <div><h2>Want to talk it through?</h2><p>Send us a message and we'll set up a call.</p></div>
        <a href="/contact" class="btn btn--primary">Get in touch</a>
      </div>
    </div>
  </section>
</main>
<?php include APP . '/views/partials/footer.php'; ?>
