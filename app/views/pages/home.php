<?php include APP . '/views/partials/head.php'; ?>
<?php include APP . '/views/partials/header.php'; ?>
<main id="main">
  <!-- Hero -->
  <section class="hero">
    <div class="hero__bg" style="background-image:url(/assets/img/hero-video-poster.webp)" aria-hidden="true"
         data-scenes='[{"src":"/assets/video/hero-1.mp4","lite":"/assets/video/hero-1-m.mp4","label":"Tower Bridge"},{"src":"/assets/video/hero-2.mp4","lite":"/assets/video/hero-2-m.mp4","label":"The City"},{"src":"/assets/video/hero-3.mp4","lite":"/assets/video/hero-3-m.mp4","label":"The Thames"}]'>
      <video class="hero__video" muted playsinline preload="auto" poster="/assets/img/hero-video-poster.webp"></video>
      <video class="hero__video" muted playsinline preload="none"></video>
    </div>
    <div class="hero__glow" aria-hidden="true"></div>
    <div class="container">
      <div class="hero__text">
        <p class="hero__kicker"><span class="pulse"></span>Education consultancy in Manchester, UK</p>
        <h1 aria-label="Study, work or start a business in the UK"><span class="w" style="--i:0"><span>Study,</span></span> <span class="w" style="--i:1"><span>work</span></span> <span class="w" style="--i:2"><span>or</span></span> <span class="w" style="--i:3"><span>start</span></span> <span class="w" style="--i:4"><span>a</span></span> <span class="w" style="--i:5"><span>business</span></span> <span class="w" style="--i:6"><span>in</span></span> <span class="w" style="--i:7"><span>the</span></span> <span class="w" style="--i:8"><em>UK<svg class="uline" viewBox="0 0 120 12" preserveAspectRatio="none" aria-hidden="true"><path d="M3 9 C 30 3, 70 2, 117 6"/></svg></em></span></h1>
        <p class="lead hero__in" style="--d:.9s">We only work on the UK. Tell us about your degree, your job and your plans, and we'll go through which routes are realistic for you and which ones aren't worth your money.</p>
        <div class="hero__actions hero__in" style="--d:1.05s">
          <a href="/contact" class="btn btn--primary btn--shine">Book a consultation</a>
          <a href="/services" class="btn btn--outline">See what we do</a>
        </div>
      </div>
      <div class="hero__card">
        <div class="hero__card-head">
          <h2 class="hero__card-title">Where do you want to start?</h2>
          <p>Pick the closest one. It takes you straight to the details.</p>
        </div>
        <ul class="hero__list">
          <li style="--i:0"><a href="/services/uk-university-admissions"><span class="dot"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10L12 5 2 10l10 5 10-5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg></span><span class="txt"><b>I want to study in the UK</b><small>Universities, applications, fully funded programmes</small></span><svg class="go" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></a></li>
          <li style="--i:1"><a href="/services/skilled-worker-jobs"><span class="dot"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg></span><span class="txt"><b>I'm looking for a UK job</b><small>Sponsored roles and a UK-style CV</small></span><svg class="go" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></a></li>
          <li style="--i:2"><a href="/services/business-consultation"><span class="dot"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/></svg></span><span class="txt"><b>I want to set up a business</b><small>Company setup and Innovator Founder</small></span><svg class="go" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></a></li>
          <li style="--i:3"><a href="/services/global-talent-visa"><span class="dot"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg></span><span class="txt"><b>I might qualify for Global Talent</b><small>Research, digital tech and the arts</small></span><svg class="go" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></a></li>
          <li style="--i:4"><a href="/contact?service=general"><span class="dot"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg></span><span class="txt"><b>I'm not sure yet</b><small>Tell us your situation and we'll suggest one</small></span><svg class="go" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></a></li>
        </ul>
        <a class="hero__card-foot" href="https://wa.me/447442507578" target="_blank" rel="noopener">Prefer to just ask? <b>Message us on WhatsApp</b></a>
      </div>
    </div>
    <div class="hero__reel">
      <button class="hero__vbtn" type="button" aria-label="Pause background video"><svg class="i-pause" viewBox="0 0 24 24"><rect x="6" y="5" width="4" height="14" rx="1"/><rect x="14" y="5" width="4" height="14" rx="1"/></svg><svg class="i-play" viewBox="0 0 24 24"><path d="M7 5l12 7-12 7z"/></svg></button>
      <div class="hero__scenes"></div>
    </div>
    <a class="hero__scroll" href="#intro" aria-label="Scroll down"><span></span></a>
  </section>

  <!-- Trust strip -->
  <section class="trust" aria-label="Why people choose us">
    <div class="container trust__grid">
      <div class="trust__item reveal"><span class="trust__icon"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M2 12h20"/><path d="M12 2a15 15 0 0 1 0 20a15 15 0 0 1 0-20z"/></svg></span><div><b>UK only</b><small>One country, followed closely</small></div></div>
      <div class="trust__item reveal"><span class="trust__icon"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg></span><div><b>9 services</b><small>Study, research, jobs and business</small></div></div>
      <div class="trust__item reveal"><span class="trust__icon"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.4 8.4 0 0 1-12.6 7.3L3 21l2.2-5.2A8.4 8.4 0 1 1 21 11.5z"/></svg></span><div><b>Video, WhatsApp, in person</b><small>Mon to Fri, 9:00 to 18:00</small></div></div>
      <div class="trust__item reveal"><span class="trust__icon"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="M9 12l2 2 4-4"/></svg></span><div><b>Honest advice</b><small>No false promises or guarantees</small></div></div>
    </div>
  </section>

  <!-- Intro -->
  <section class="section why2" id="intro">
    <div class="container why2__grid">
      <div class="why2__photo reveal">
        <img src="/assets/img/uk-street-flags.webp" width="1000" height="1500" decoding="async" alt="Union Jack bunting over a London street with a red bus and a black cab" loading="lazy">
        <div class="why2__badge"><b>Always up to date</b><span>We follow every UK rule change</span></div>
      </div>

      <div class="why2__text">
        <p class="kicker">Why us</p>
        <h2 class="reveal">Why only the UK?</h2>
        <p class="why2__lead reveal">Most consultancies we've come across do Canada, Australia, the UK and half a dozen other countries. We picked one and stuck with it.</p>
        <p class="reveal">The UK system changes too often to follow it part-time. In the last couple of years alone:</p>

        <ol class="why2__list">
          <li class="reveal">The general salary threshold for a Skilled Worker visa went from £26,200 to £41,700.</li>
          <li class="reveal">The Shortage Occupation List was scrapped and replaced with the Immigration Salary List.</li>
          <li class="reveal">The Graduate route was reviewed, and the government has said it will be cut to 18 months.</li>
        </ol>

        <p class="reveal">If we were also tracking four other countries, we'd miss things like this. Our clients are mostly <a href="/services/uk-university-admissions">students</a>, <a href="/services/skilled-worker-jobs">people after a sponsored job</a> and <a href="/services/innovator-founder-visa">founders</a>.</p>

        <div class="why2__actions reveal">
          <a href="/about" class="btn btn--dark">About us</a>
          <a href="/contact" class="why2__link">Or just send us a message</a>
        </div>
      </div>
    </div>
  </section>

  <!-- Services -->
  <section id="what-we-do" class="luxs">
    <div class="container">
      <div class="luxs__head reveal">
        <span class="luxs__rule" aria-hidden="true"></span>
        <p class="kicker">Our services</p>
        <h2>How our education consultancy can help</h2>
        <p>Nine services, all focused on the UK. Choose one to book a consultation, or open it to read what's included.</p>
      </div>
      <div class="luxs__grid">
        <article class="lux reveal">
          <a class="lux__img" href="/services/uk-university-admissions" tabindex="-1" aria-hidden="true"><img src="/assets/img/study.webp" width="1600" height="1067" decoding="async" alt="Students in a library" loading="lazy"><span class="lux__cat">Study</span></a>
          <div class="lux__body">
            <span class="lux__num">01</span>
            <h3><a href="/services/uk-university-admissions">Studying in the UK</a></h3>
            <p>University and course choice, applications, and your CAS and visa documents.</p>
            <div class="lux__foot">
              <a class="lux__book" href="/contact?service=study">Book a consultation</a>
              <a class="lux__go" href="/services/uk-university-admissions" aria-label="Details about Studying in the UK"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17L17 7"/><path d="M8 7h9v9"/></svg></a>
            </div>
          </div>
        </article>
        <article class="lux reveal">
          <a class="lux__img" href="/services/skilled-worker-jobs" tabindex="-1" aria-hidden="true"><img src="/assets/img/employment.webp" width="1600" height="1067" decoding="async" alt="Professional in a suit" loading="lazy"><span class="lux__cat">Work</span></a>
          <div class="lux__body">
            <span class="lux__num">02</span>
            <h3><a href="/services/skilled-worker-jobs">Skilled Worker jobs</a></h3>
            <p>Employers who can sponsor you, and a CV written the way UK recruiters expect.</p>
            <div class="lux__foot">
              <a class="lux__book" href="/contact?service=employment">Book a consultation</a>
              <a class="lux__go" href="/services/skilled-worker-jobs" aria-label="Details about Skilled Worker jobs"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17L17 7"/><path d="M8 7h9v9"/></svg></a>
            </div>
          </div>
        </article>
        <article class="lux reveal">
          <a class="lux__img" href="/services/business-consultation" tabindex="-1" aria-hidden="true"><img src="/assets/img/business.webp" width="1600" height="1067" decoding="async" alt="Two colleagues in an office" loading="lazy"><span class="lux__cat">Business</span></a>
          <div class="lux__body">
            <span class="lux__num">03</span>
            <h3><a href="/services/business-consultation">Business consultation</a></h3>
            <p>Company setup, the right structure, and a business plan that holds up.</p>
            <div class="lux__foot">
              <a class="lux__book" href="/contact?service=business">Book a consultation</a>
              <a class="lux__go" href="/services/business-consultation" aria-label="Details about Business consultation"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17L17 7"/><path d="M8 7h9v9"/></svg></a>
            </div>
          </div>
        </article>
        <article class="lux reveal">
          <a class="lux__img" href="/services/fully-funded-programmes" tabindex="-1" aria-hidden="true"><img src="/assets/img/scholarships.webp" width="1600" height="1066" decoding="async" alt="Notebook and laptop on a desk" loading="lazy"><span class="lux__cat">Study</span></a>
          <div class="lux__body">
            <span class="lux__num">04</span>
            <h3><a href="/services/fully-funded-programmes">Fully funded programmes</a></h3>
            <p>Chevening, Commonwealth and university awards you can realistically win.</p>
            <div class="lux__foot">
              <a class="lux__book" href="/contact?service=scholarships">Book a consultation</a>
              <a class="lux__go" href="/services/fully-funded-programmes" aria-label="Details about Fully funded programmes"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17L17 7"/><path d="M8 7h9v9"/></svg></a>
            </div>
          </div>
        </article>
        <article class="lux reveal">
          <a class="lux__img" href="/services/research-and-publication" tabindex="-1" aria-hidden="true"><img src="/assets/img/research.webp" width="1200" height="901" decoding="async" alt="Open books and handwritten research notes" loading="lazy"><span class="lux__cat">Research</span></a>
          <div class="lux__body">
            <span class="lux__num">09</span>
            <h3><a href="/services/research-and-publication">Research &amp; publication</a></h3>
            <p>Mentoring for PhD proposals, dissertations, research methods and getting your work published in a journal.</p>
            <div class="lux__foot">
              <a class="lux__book" href="/contact?service=research">Book a consultation</a>
              <a class="lux__go" href="/services/research-and-publication" aria-label="Details about Research &amp; publication"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17L17 7"/><path d="M8 7h9v9"/></svg></a>
            </div>
          </div>
        </article>
        <article class="lux reveal">
          <a class="lux__img" href="/services/career-coaching" tabindex="-1" aria-hidden="true"><img src="/assets/img/career.webp" width="1000" height="1498" decoding="async" alt="Young professional woman" loading="lazy"><span class="lux__cat">Work</span></a>
          <div class="lux__body">
            <span class="lux__num">05</span>
            <h3><a href="/services/career-coaching">Career coaching</a></h3>
            <p>One-to-one help with your CV, LinkedIn and UK-style interviews.</p>
            <div class="lux__foot">
              <a class="lux__book" href="/contact?service=career">Book a consultation</a>
              <a class="lux__go" href="/services/career-coaching" aria-label="Details about Career coaching"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17L17 7"/><path d="M8 7h9v9"/></svg></a>
            </div>
          </div>
        </article>
        <article class="lux reveal">
          <a class="lux__img" href="/services/innovator-founder-visa" tabindex="-1" aria-hidden="true"><img src="/assets/img/innovator.webp" width="1600" height="900" decoding="async" alt="Founder presenting to a team" loading="lazy"><span class="lux__cat">Visa</span></a>
          <div class="lux__body">
            <span class="lux__num">06</span>
            <h3><a href="/services/innovator-founder-visa">Innovator Founder visa</a></h3>
            <p>An honest view of your idea, then a plan for endorsement if it's ready.</p>
            <div class="lux__foot">
              <a class="lux__book" href="/contact?service=innovator">Book a consultation</a>
              <a class="lux__go" href="/services/innovator-founder-visa" aria-label="Details about Innovator Founder visa"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17L17 7"/><path d="M8 7h9v9"/></svg></a>
            </div>
          </div>
        </article>
        <article class="lux reveal">
          <a class="lux__img" href="/services/global-talent-visa" tabindex="-1" aria-hidden="true"><img src="/assets/img/global-talent.webp" width="1600" height="1067" decoding="async" alt="People working at computers" loading="lazy"><span class="lux__cat">Visa</span></a>
          <div class="lux__body">
            <span class="lux__num">07</span>
            <h3><a href="/services/global-talent-visa">Global Talent visa</a></h3>
            <p>For researchers, tech people and artists. We organise your evidence.</p>
            <div class="lux__foot">
              <a class="lux__book" href="/contact?service=global-talent">Book a consultation</a>
              <a class="lux__go" href="/services/global-talent-visa" aria-label="Details about Global Talent visa"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17L17 7"/><path d="M8 7h9v9"/></svg></a>
            </div>
          </div>
        </article>
        <article class="lux reveal">
          <a class="lux__img" href="/services/uk-immigration-routes" tabindex="-1" aria-hidden="true"><img src="/assets/img/westminster.webp" width="1600" height="1066" decoding="async" alt="Westminster, London" loading="lazy"><span class="lux__cat">Visa</span></a>
          <div class="lux__body">
            <span class="lux__num">08</span>
            <h3><a href="/services/uk-immigration-routes">Immigration routes</a></h3>
            <p>Which visa fits you and what it needs. Formal advice from an authorised adviser.</p>
            <div class="lux__foot">
              <a class="lux__book" href="/contact?service=immigration">Book a consultation</a>
              <a class="lux__go" href="/services/uk-immigration-routes" aria-label="Details about Immigration routes"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17L17 7"/><path d="M8 7h9v9"/></svg></a>
            </div>
          </div>
        </article>
      </div>
      <div class="luxs__swipe" aria-hidden="true"></div>
      <div class="luxs__end reveal">
        <p>Not sure which one fits you?</p>
        <a href="/contact?service=general" class="luxs__btn">Book a general consultation</a>
        <a href="/services" class="luxs__link">View all services</a>
      </div>
    </div>
  </section>

  <!-- Who we help -->
  <section class="section paths">
    <div class="container paths__grid">
      <div class="paths__text">
        <div class="reveal">
          <span class="luxs__rule paths__rule" aria-hidden="true"></span>
          <p class="kicker">Find your route</p>
          <h2>Not sure which one is you?</h2>
          <p>Find the description closest to you and start there. If you fit more than one, that's normal. Plenty of students end up asking about jobs too.</p>
        </div>
        <div class="paths__head reveal" aria-hidden="true"><span>If you are a</span><span>Start with</span></div>
        <nav class="paths__list" aria-label="Find your service">
          <a class="path reveal" href="/services/uk-university-admissions"><span class="path__who">Student</span><span class="path__to">Studying in the UK &amp; fully funded programmes</span><span class="path__go"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17L17 7"/><path d="M8 7h9v9"/></svg></span></a>
          <a class="path reveal" href="/services/skilled-worker-jobs"><span class="path__who">Skilled professional</span><span class="path__to">Skilled Worker jobs</span><span class="path__go"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17L17 7"/><path d="M8 7h9v9"/></svg></span></a>
          <a class="path reveal" href="/services/innovator-founder-visa"><span class="path__who">Entrepreneur</span><span class="path__to">Innovator Founder visa</span><span class="path__go"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17L17 7"/><path d="M8 7h9v9"/></svg></span></a>
          <a class="path reveal" href="/services/global-talent-visa"><span class="path__who">Senior or award-winning professional</span><span class="path__to">Global Talent visa</span><span class="path__go"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17L17 7"/><path d="M8 7h9v9"/></svg></span></a>
          <a class="path reveal" href="/services/research-and-publication"><span class="path__who">PhD student or researcher</span><span class="path__to">Research &amp; publication</span><span class="path__go"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17L17 7"/><path d="M8 7h9v9"/></svg></span></a>
          <a class="path reveal" href="/services/career-coaching"><span class="path__who">Job seeker</span><span class="path__to">Career coaching</span><span class="path__go"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17L17 7"/><path d="M8 7h9v9"/></svg></span></a>
          <a class="path reveal" href="/services/business-consultation"><span class="path__who">Business owner</span><span class="path__to">Business consultation</span><span class="path__go"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17L17 7"/><path d="M8 7h9v9"/></svg></span></a>
          <a class="path reveal" href="/services/uk-immigration-routes"><span class="path__who">Visa applicant</span><span class="path__to">Immigration routes</span><span class="path__go"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17L17 7"/><path d="M8 7h9v9"/></svg></span></a>
        </nav>
        <p class="paths__more reveal">Still unsure? <a href="/contact?service=general">Book a general consultation</a> and we'll work it out together.</p>
      </div>
      <div class="paths__photo reveal">
        <img src="/assets/img/students-group.webp" width="1600" height="1067" decoding="async" alt="Students talking around a table" loading="lazy">
      </div>
    </div>
  </section>

  <!-- Process -->
  <section class="section section--photo" style="background-image:url(/assets/img/london-dusk.webp)">
    <div class="container">
      <div class="section-head section-head--left reveal">
        <p class="kicker">Our process</p>
        <h2>How it works</h2>
      </div>
      <div class="steps">
        <div class="step reveal"><h3>You get in touch</h3><p>Send a message through the form or WhatsApp. A CV or a few lines about your background is enough.</p></div>
        <div class="step reveal"><h3>We talk it through</h3><p>On the first call we ask a lot of questions: your qualifications, work history, budget and timeline.</p></div>
        <div class="step reveal"><h3>You get a written plan</h3><p>Which route to go for, what documents you'll need and roughly how long it takes.</p></div>
        <div class="step reveal"><h3>We help you prepare</h3><p>CV rewrites, personal statements, business plans. Whatever your application needs, we work on it with you.</p></div>
      </div>
    </div>
  </section>

  <?php if (!empty($latestPosts)): ?>
  <!-- From the blog -->
  <section class="bl bl--home">
    <div class="container">
      <div class="luxs__head reveal">
        <span class="luxs__rule" aria-hidden="true"></span>
        <p class="kicker">Guides</p>
        <h2>From the blog</h2>
        <p>Practical guides on studying, working and starting a business in the UK.</p>
      </div>
      <div class="bl-grid">
        <?php foreach ($latestPosts as $p): ?>
        <a class="bl-card reveal" href="/blog/<?= e($p['slug']) ?>">
          <div class="bl-card__img"><?php if ($p['cover_image']): ?><img src="<?= e($p['cover_image']) ?>" alt="<?= e($p['cover_alt'] ?: $p['title']) ?>" loading="lazy"><?php endif; ?><?php if ($p['category']): ?><span><?= e($p['category']) ?></span><?php endif; ?></div>
          <div class="bl-card__body"><span class="bl-meta"><?= e(format_date($p['published_at'])) ?> · <?= reading_time($p['content']) ?> min read</span><h3><?= e($p['title']) ?></h3><p><?= e(truncate($p['excerpt'], 130)) ?></p><span class="bl-more">Read more <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></span></div>
        </a>
        <?php endforeach; ?>
      </div>
      <div class="bl-all reveal"><a href="/blog" class="sp-back">View all articles</a></div>
    </div>
  </section>
  <?php endif; ?>

  <!-- A note on guarantees -->
  <section class="note">
    <div class="container">
      <div class="note__card reveal">
        <div class="note__quote">
          <span class="note__mark" aria-hidden="true">&ldquo;</span>
          <p>Nobody outside the Home Office decides visas, and no consultant can make an employer hire you.</p>
        </div>
        <div class="note__body">
          <span class="luxs__rule note__rule" aria-hidden="true"></span>
          <h2>A word about guarantees</h2>
          <p>If anyone promises you a UK visa, a guaranteed job or a confirmed place on a fully funded programme, be careful.</p>
          <p>What we can do is tell you honestly whether your application has a real chance, help you make it as strong as possible, and stop you spending money on routes you don't qualify for.</p>
          <p>Formal immigration advice, the kind regulated by law in the UK, is only given by an authorised adviser. We'll always tell you which kind of help you're getting.</p>
          <div class="note__sign">
            <span class="note__avatar" aria-hidden="true"><img src="/assets/img/logo-mark-white.png" decoding="async" loading="lazy" width="240" height="144" alt="" style="width:74%;height:auto"></span>
            <div><span class="note__name">Platinum Pathway Services</span><span class="note__role">UK study, work and business consultancy</span></div>
          </div>
          <a class="note__check" href="https://www.gov.uk/find-an-immigration-adviser" target="_blank" rel="noopener">Check any immigration adviser on GOV.UK <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17L17 7"/><path d="M8 7h9v9"/></svg></a>
        </div>
      </div>
    </div>
  </section>

  <!-- CTA -->
  <section class="section section--soft">
    <div class="container">
      <div class="cta reveal" style="background-image:url(/assets/img/london-thames.webp)">
        <div>
          <h2>Tell us what you're planning</h2>
          <p>A few lines about your background and what you want to do in the UK is enough to start.</p>
        </div>
        <a href="/contact" class="btn btn--primary">Get in touch</a>
      </div>
    </div>
  </section>
</main>
<?php include APP . '/views/partials/footer.php'; ?>
