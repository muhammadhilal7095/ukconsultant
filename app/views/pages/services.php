<?php include APP . '/views/partials/head.php'; ?>
<?php include APP . '/views/partials/header.php'; ?>
<main id="main">
  <section class="vhero vhero--svc">
    <div class="vhero__bg" style="background-image:url(/assets/img/services-video-poster.webp)" aria-hidden="true">
      <video class="vhero__video" autoplay muted loop playsinline preload="metadata" poster="/assets/img/services-video-poster.webp">
        <source src="/assets/video/hero-2.mp4" type="video/mp4" media="(min-width: 700px)">
        <source src="/assets/video/hero-2-m.mp4" type="video/mp4">
      </video>
    </div>
    <div class="container vhero__inner">
      <nav class="vhero__crumb" aria-label="Breadcrumb"><a href="/">Home</a><span aria-hidden="true">/</span><span>Our services</span></nav>
      <span class="vhero__rule" aria-hidden="true"></span>
      <h1>What we do</h1>
      <p>Nine services, all of them UK only. Pick the one closest to your situation, or ask us and we'll point you to the right one.</p>
      <div class="vhero__actions"><a href="/contact?service=general" class="btn btn--primary">Book a consultation</a><a href="#overview" class="btn btn--outline">Browse services</a></div>
      <ul class="vhero__facts vhero__facts--links">
        <li><a href="#study"><b>Study</b><span>University and fully funded programmes</span></a></li>
        <li><a href="#employment"><b>Work</b><span>Sponsored jobs and coaching</span></a></li>
        <li><a href="#business"><b>Business</b><span>Company setup and planning</span></a></li>
        <li><a href="#innovator"><b>Visas</b><span>Founder, Global Talent, routes</span></a></li>
      </ul>
    </div>
  </section>

  <section class="sp-over" id="overview">
    <div class="container">
      <div class="luxs__head reveal">
        <span class="luxs__rule" aria-hidden="true"></span>
        <h2>Choose a service</h2>
        <p>Each one is explained below: who it's for, what we help with and what you walk away with.</p>
      </div>
      <div class="sp-index">
        <a class="sp-item reveal" href="#business"><span class="sp-item__icon"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg></span><span class="sp-item__num">01</span><h3>Business consultation</h3><p>Company setup and planning</p><span class="sp-item__go"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14"/><path d="M6 13l6 6 6-6"/></svg></span></a>
        <a class="sp-item reveal" href="#employment"><span class="sp-item__icon"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></span><span class="sp-item__num">02</span><h3>Skilled Worker jobs</h3><p>Sponsored job search</p><span class="sp-item__go"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14"/><path d="M6 13l6 6 6-6"/></svg></span></a>
        <a class="sp-item reveal" href="#study"><span class="sp-item__icon"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10L12 5 2 10l10 5 10-5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg></span><span class="sp-item__num">03</span><h3>Studying in the UK</h3><p>Universities and applications</p><span class="sp-item__go"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14"/><path d="M6 13l6 6 6-6"/></svg></span></a>
        <a class="sp-item reveal" href="#scholarships"><span class="sp-item__icon"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="7"/><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"/></svg></span><span class="sp-item__num">04</span><h3>Fully funded programmes</h3><p>Funding and applications</p><span class="sp-item__go"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14"/><path d="M6 13l6 6 6-6"/></svg></span></a>
        <a class="sp-item reveal" href="#innovator"><span class="sp-item__icon"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18h6"/><path d="M10 22h4"/><path d="M12 2a7 7 0 0 0-4 12.7c.6.5 1 1.3 1 2.1V17h6v-.2c0-.8.4-1.6 1-2.1A7 7 0 0 0 12 2z"/></svg></span><span class="sp-item__num">05</span><h3>Innovator Founder</h3><p>Founder visa planning</p><span class="sp-item__go"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14"/><path d="M6 13l6 6 6-6"/></svg></span></a>
        <a class="sp-item reveal" href="#global-talent"><span class="sp-item__icon"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg></span><span class="sp-item__num">06</span><h3>Global Talent</h3><p>Evidence and endorsement</p><span class="sp-item__go"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14"/><path d="M6 13l6 6 6-6"/></svg></span></a>
        <a class="sp-item reveal" href="#career"><span class="sp-item__icon"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/></svg></span><span class="sp-item__num">07</span><h3>Career coaching</h3><p>CV, LinkedIn and interviews</p><span class="sp-item__go"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14"/><path d="M6 13l6 6 6-6"/></svg></span></a>
        <a class="sp-item reveal" href="#immigration"><span class="sp-item__icon"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg></span><span class="sp-item__num">08</span><h3>Immigration</h3><p>Routes and paperwork</p><span class="sp-item__go"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14"/><path d="M6 13l6 6 6-6"/></svg></span></a>
        <a class="sp-item reveal" href="#research"><span class="sp-item__icon"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg></span><span class="sp-item__num">09</span><h3>Research &amp; publication</h3><p>PhD, dissertations and journals</p><span class="sp-item__go"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14"/><path d="M6 13l6 6 6-6"/></svg></span></a>
      </div>
    </div>
  </section>

  <nav class="svc-subnav sp-subnav" aria-label="Services">
    <div class="container">
      <a href="#business">Business consultation</a><a href="#employment">Skilled Worker jobs</a><a href="#study">Studying in the UK</a><a href="#scholarships">Fully funded programmes</a><a href="#innovator">Innovator Founder</a><a href="#global-talent">Global Talent</a><a href="#career">Career coaching</a><a href="#immigration">Immigration</a><a href="#research">Research</a>
    </div>
  </nav>

  <section class="sp-block" id="business">
    <div class="container sp-block__grid">
      <div class="sp-block__media reveal">
        <img src="/assets/img/business.webp" width="1600" height="1067" decoding="async" alt="Two colleagues celebrating in an office" loading="lazy">
        <span class="sp-block__cat">Business</span>
        <span class="sp-block__num">01</span>
      </div>
      <div class="sp-block__text reveal">
        <div class="sp-block__meta"><span class="sp-block__who">For business owners &amp; entrepreneurs</span></div>
        <h2>UK Business Consultation</h2>
        <p class="sp-block__desc">If you're thinking of opening a UK company, moving an existing business here or expanding into the UK market, we help with the groundwork: what structure to use, what registering involves, and a business plan that holds up when a bank or investor reads it.</p>
        <h3 class="sp-h">What we help with</h3>
        <ul class="sp-list"><li><span><svg viewBox="0 0 24 24" fill="none" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></span>UK company formation guidance</li><li><span><svg viewBox="0 0 24 24" fill="none" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></span>Business planning and development</li><li><span><svg viewBox="0 0 24 24" fill="none" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></span>Startup consultancy</li><li><span><svg viewBox="0 0 24 24" fill="none" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></span>Business growth strategies</li><li><span><svg viewBox="0 0 24 24" fill="none" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></span>UK business opportunities</li></ul>
        <div class="sp-get"><b>You'll come away with</b><p>A recommended company structure, a business plan draft and a step-by-step list for registering.</p></div>
        <div class="sp-block__actions"><a href="/contact?service=business" class="sp-btn">Book this service</a><a href="/services/business-consultation" class="sp-back">More about business consultation</a></div>
      </div>
    </div>
  </section>

  <section class="sp-block sp-block--alt" id="employment">
    <div class="container sp-block__grid">
      <div class="sp-block__media reveal">
        <img src="/assets/img/employment.webp" width="1600" height="1067" decoding="async" alt="Professional in a suit" loading="lazy">
        <span class="sp-block__cat">Work</span>
        <span class="sp-block__num">02</span>
      </div>
      <div class="sp-block__text reveal">
        <div class="sp-block__meta"><span class="sp-block__who">For skilled professionals</span></div>
        <h2>UK Skilled Worker Jobs &amp; Employment</h2>
        <p class="sp-block__desc">Most Skilled Worker jobs are won or lost before the interview. We go through the Home Office register of licensed sponsors with you, find employers in your field, and rewrite your CV the way UK recruiters expect to see it.</p>
        <h3 class="sp-h">What we help with</h3>
        <ul class="sp-list"><li><span><svg viewBox="0 0 24 24" fill="none" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></span>UK job search assistance</li><li><span><svg viewBox="0 0 24 24" fill="none" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></span>Skilled Worker route information</li><li><span><svg viewBox="0 0 24 24" fill="none" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></span>CV and cover letter preparation</li><li><span><svg viewBox="0 0 24 24" fill="none" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></span>Interview preparation</li><li><span><svg viewBox="0 0 24 24" fill="none" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></span>Employer and vacancy research</li></ul>
        <div class="sp-get"><b>You'll come away with</b><p>A UK-format CV, a target list of employers who can sponsor you, and interview practice.</p></div>
        <div class="sp-block__actions"><a href="/contact?service=employment" class="sp-btn">Book this service</a><a href="/services/skilled-worker-jobs" class="sp-back">More about Skilled Worker jobs</a></div>
      </div>
    </div>
  </section>

  <section class="sp-block" id="study">
    <div class="container sp-block__grid">
      <div class="sp-block__media reveal">
        <img src="/assets/img/study.webp" width="1600" height="1067" decoding="async" alt="Students in a library" loading="lazy">
        <span class="sp-block__cat">Study</span>
        <span class="sp-block__num">03</span>
      </div>
      <div class="sp-block__text reveal">
        <div class="sp-block__meta"><span class="sp-block__who">For students</span></div>
        <h2>UK Student Visa &amp; Study Abroad</h2>
        <p class="sp-block__desc">The ranking tables don't tell you much about whether a course suits you or what it costs to live in that city. We help you shortlist universities, put together your application and personal statement, and get your CAS and visa documents ready.</p>
        <h3 class="sp-h">What we help with</h3>
        <ul class="sp-list"><li><span><svg viewBox="0 0 24 24" fill="none" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></span>UK university selection</li><li><span><svg viewBox="0 0 24 24" fill="none" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></span>Course selection guidance</li><li><span><svg viewBox="0 0 24 24" fill="none" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></span>University admission applications</li><li><span><svg viewBox="0 0 24 24" fill="none" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></span>Student visa guidance</li><li><span><svg viewBox="0 0 24 24" fill="none" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></span>Application documentation support</li></ul>
        <div class="sp-get"><b>You'll come away with</b><p>A university shortlist, a reviewed personal statement and a checklist of visa documents.</p></div>
        <div class="sp-block__actions"><a href="/contact?service=study" class="sp-btn">Book this service</a><a href="/services/uk-university-admissions" class="sp-back">More about university admission guidance</a></div>
      </div>
    </div>
  </section>

  <section class="sp-block sp-block--alt" id="scholarships">
    <div class="container sp-block__grid">
      <div class="sp-block__media reveal">
        <img src="/assets/img/scholarships.webp" width="1600" height="1066" decoding="async" alt="Notebook and laptop on a desk" loading="lazy">
        <span class="sp-block__cat">Study</span>
        <span class="sp-block__num">04</span>
      </div>
      <div class="sp-block__text reveal">
        <div class="sp-block__meta"><span class="sp-block__who">For students &amp; professionals</span></div>
        <h2>UK Fully Funded Programmes</h2>
        <p class="sp-block__desc">Fully funded programmes are competitive, and most applicants apply to the wrong ones. We help you find the programmes you're actually eligible for, then work on the essays and references with you.</p>
        <h3 class="sp-h">What we help with</h3>
        <ul class="sp-list"><li><span><svg viewBox="0 0 24 24" fill="none" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></span>UK fully funded programme opportunities</li><li><span><svg viewBox="0 0 24 24" fill="none" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></span>Fully funded study options</li><li><span><svg viewBox="0 0 24 24" fill="none" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></span>University funding opportunities</li><li><span><svg viewBox="0 0 24 24" fill="none" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></span>Professional training courses</li><li><span><svg viewBox="0 0 24 24" fill="none" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></span>Application guidance for funded programmes</li></ul>
        <div class="sp-get"><b>You'll come away with</b><p>A list of fully funded programmes you qualify for, with deadlines, and edited application essays.</p></div>
        <div class="sp-block__actions"><a href="/contact?service=scholarships" class="sp-btn">Book this service</a><a href="/services/fully-funded-programmes" class="sp-back">More about fully funded programmes</a></div>
      </div>
    </div>
  </section>

  <section class="sp-block" id="innovator">
    <div class="container sp-block__grid">
      <div class="sp-block__media reveal">
        <img src="/assets/img/innovator.webp" width="1600" height="900" decoding="async" alt="Founder presenting to a team" loading="lazy">
        <span class="sp-block__cat">Visa</span>
        <span class="sp-block__num">05</span>
      </div>
      <div class="sp-block__text reveal">
        <div class="sp-block__meta"><span class="sp-block__who">For entrepreneurs</span><span class="sp-reg">Immigration route</span></div>
        <h2>UK Innovator Founder Visa</h2>
        <p class="sp-block__desc">This route needs an endorsing body to agree your business is innovative, viable and scalable. Many ideas don't pass that test, and it's better to find out early. We look at your idea critically, then help build the business plan if it's worth pursuing.</p>
        <h3 class="sp-h">What we help with</h3>
        <ul class="sp-list"><li><span><svg viewBox="0 0 24 24" fill="none" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></span>Business idea assessment</li><li><span><svg viewBox="0 0 24 24" fill="none" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></span>Innovative business planning</li><li><span><svg viewBox="0 0 24 24" fill="none" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></span>Business proposal preparation</li><li><span><svg viewBox="0 0 24 24" fill="none" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></span>Endorsement process guidance</li><li><span><svg viewBox="0 0 24 24" fill="none" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></span>Application preparation support</li></ul>
        <div class="sp-get"><b>You'll come away with</b><p>An honest view of your idea and, if it's strong enough, a business plan ready for endorsement.</p></div>
        <div class="sp-block__actions"><a href="/contact?service=innovator" class="sp-btn">Book this service</a><a href="/services/innovator-founder-visa" class="sp-back">More about the Innovator Founder visa</a></div>
      </div>
    </div>
  </section>

  <section class="sp-block sp-block--alt" id="global-talent">
    <div class="container sp-block__grid">
      <div class="sp-block__media reveal">
        <img src="/assets/img/global-talent.webp" width="1600" height="1067" decoding="async" alt="People working at computers" loading="lazy">
        <span class="sp-block__cat">Visa</span>
        <span class="sp-block__num">06</span>
      </div>
      <div class="sp-block__text reveal">
        <div class="sp-block__meta"><span class="sp-block__who">For talented professionals</span><span class="sp-reg">Immigration route</span></div>
        <h2>UK Global Talent Visa</h2>
        <p class="sp-block__desc">Global Talent is for people who are already recognised, or clearly on their way, in research, the arts or digital technology. The evidence matters more than anything else. We help you work out if you have enough of it and how to present it.</p>
        <h3 class="sp-h">What we help with</h3>
        <ul class="sp-list"><li><span><svg viewBox="0 0 24 24" fill="none" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></span>Initial eligibility assessment</li><li><span><svg viewBox="0 0 24 24" fill="none" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></span>Talent profile development</li><li><span><svg viewBox="0 0 24 24" fill="none" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></span>Evidence preparation</li><li><span><svg viewBox="0 0 24 24" fill="none" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></span>Recommendation letter guidance</li><li><span><svg viewBox="0 0 24 24" fill="none" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></span>Endorsement application guidance</li></ul>
        <div class="sp-get"><b>You'll come away with</b><p>A clear view on whether your evidence is strong enough, and an organised evidence pack.</p></div>
        <div class="sp-block__actions"><a href="/contact?service=global-talent" class="sp-btn">Book this service</a><a href="/services/global-talent-visa" class="sp-back">More about the Global Talent visa</a></div>
      </div>
    </div>
  </section>

  <section class="sp-block" id="career">
    <div class="container sp-block__grid">
      <div class="sp-block__media reveal">
        <img src="/assets/img/career.webp" width="1000" height="1498" decoding="async" alt="Young professional woman" loading="lazy">
        <span class="sp-block__cat">Work</span>
        <span class="sp-block__num">07</span>
      </div>
      <div class="sp-block__text reveal">
        <div class="sp-block__meta"><span class="sp-block__who">For job seekers</span></div>
        <h2>UK Career Coaching &amp; Professional Development</h2>
        <p class="sp-block__desc">Sometimes the problem isn't the visa, it's the job search. We work with you one to one on what roles to target, how your CV and LinkedIn come across, and how to answer competency questions in UK interviews.</p>
        <h3 class="sp-h">What we help with</h3>
        <ul class="sp-list"><li><span><svg viewBox="0 0 24 24" fill="none" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></span>Career counselling</li><li><span><svg viewBox="0 0 24 24" fill="none" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></span>CV and LinkedIn development</li><li><span><svg viewBox="0 0 24 24" fill="none" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></span>Job application support</li><li><span><svg viewBox="0 0 24 24" fill="none" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></span>Interview preparation</li><li><span><svg viewBox="0 0 24 24" fill="none" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></span>Professional skills development</li></ul>
        <div class="sp-get"><b>You'll come away with</b><p>A rewritten CV and LinkedIn profile, and practised answers for UK-style interviews.</p></div>
        <div class="sp-block__actions"><a href="/contact?service=career" class="sp-btn">Book this service</a><a href="/services/career-coaching" class="sp-back">More about career coaching</a></div>
      </div>
    </div>
  </section>

  <section class="sp-block sp-block--alt" id="immigration">
    <div class="container sp-block__grid">
      <div class="sp-block__media reveal">
        <img src="/assets/img/westminster.webp" width="1600" height="1066" decoding="async" alt="Westminster, London" loading="lazy">
        <span class="sp-block__cat">Visa</span>
        <span class="sp-block__num">08</span>
      </div>
      <div class="sp-block__text reveal">
        <div class="sp-block__meta"><span class="sp-block__who">For visa applicants</span><span class="sp-reg">Regulated advice by authorised advisers only</span></div>
        <h2>UK Immigration Consultancy</h2>
        <p class="sp-block__desc">We explain the routes that might apply to you and help you get your documents in order. Formal immigration advice is regulated in the UK, so that part is only given by an authorised adviser.</p>
        <h3 class="sp-h">What we help with</h3>
        <ul class="sp-list"><li><span><svg viewBox="0 0 24 24" fill="none" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></span>UK immigration pathway information</li><li><span><svg viewBox="0 0 24 24" fill="none" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></span>Visa category guidance</li><li><span><svg viewBox="0 0 24 24" fill="none" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></span>Eligibility information</li><li><span><svg viewBox="0 0 24 24" fill="none" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></span>Documentation preparation</li><li><span><svg viewBox="0 0 24 24" fill="none" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></span>Application process guidance</li></ul>
        <div class="sp-get"><b>You'll come away with</b><p>A summary of the routes that may apply to you and a checklist of the documents each one needs.</p></div>
        <div class="sp-block__actions"><a href="/contact?service=immigration" class="sp-btn">Book this service</a><a href="/services/uk-immigration-routes" class="sp-back">More about UK immigration routes</a></div>
      </div>
    </div>
  </section>
  <section class="sp-block" id="research">
    <div class="container sp-block__grid">
      <div class="sp-block__media reveal">
        <img src="/assets/img/research.webp" width="1200" height="901" decoding="async" alt="Open books and handwritten research notes" loading="lazy">
        <span class="sp-block__cat">Research</span>
        <span class="sp-block__num">09</span>
      </div>
      <div class="sp-block__text reveal">
        <div class="sp-block__meta"><span class="sp-block__who">For PhD, DBA and master's students and academics</span></div>
        <h2>Research &amp; Publication Support</h2>
        <p class="sp-block__desc">Research goes faster with someone who has done it before. We mentor you from the first idea to a published paper: a proposal supervisors take seriously, methods that fit your question, and a manuscript ready for the right journal. You do the research and the writing; we guide, review and explain.</p>
        <h3 class="sp-h">What we help with</h3>
        <ul class="sp-list"><li><span><svg viewBox="0 0 24 24" fill="none" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></span>PhD and DBA research proposals</li><li><span><svg viewBox="0 0 24 24" fill="none" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></span>Dissertation and thesis planning</li><li><span><svg viewBox="0 0 24 24" fill="none" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></span>Literature review and research methods</li><li><span><svg viewBox="0 0 24 24" fill="none" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></span>Data analysis guidance (SPSS, qualitative and mixed methods)</li><li><span><svg viewBox="0 0 24 24" fill="none" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></span>Journal selection and manuscript preparation</li><li><span><svg viewBox="0 0 24 24" fill="none" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></span>Responding to reviewer comments</li><li><span><svg viewBox="0 0 24 24" fill="none" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></span>Conference abstracts and presentations</li></ul>
        <div class="sp-get"><b>You'll come away with</b><p>A clear research plan, written feedback on your drafts, and a shortlist of journals or conferences that suit your work.</p></div>
        <div class="sp-block__actions"><a href="/contact?service=research" class="sp-btn">Book this service</a><a href="/services/research-and-publication" class="sp-back">More about research and publication support</a></div>
      </div>
    </div>
  </section>


  <section class="sp-steps">
    <div class="container">
      <div class="luxs__head reveal">
        <span class="luxs__rule" aria-hidden="true"></span>
        <h2>How every service works</h2>
        <p>The same four steps, whichever service you choose.</p>
      </div>
      <ol class="sp-steps__list">
        <li class="reveal"><span>01</span><h3>You get in touch</h3><p>Send a message through the form or WhatsApp. A CV or a few lines about your background is enough.</p></li>
        <li class="reveal"><span>02</span><h3>We talk it through</h3><p>On the first call we ask about your qualifications, work history, budget and timeline.</p></li>
        <li class="reveal"><span>03</span><h3>You get a written plan</h3><p>Which route to go for, what documents you'll need and roughly how long it takes.</p></li>
        <li class="reveal"><span>04</span><h3>We help you prepare</h3><p>CVs, statements, business plans. Whatever your application needs, we work on it with you.</p></li>
      </ol>
    </div>
  </section>

  <section class="sp-end">
    <div class="container">
      <div class="sp-notice reveal">
        <h3>Important information</h3>
        <ul>
          <li>We do not guarantee jobs, visas, university admissions or fully funded programmes. Final decisions rest with employers, institutions, funding bodies and the UK Home Office.</li>
          <li>General information and career coaching are separate from regulated immigration advice, which is provided only by authorised advisers.</li>
          <li>Employment-related services are delivered in line with applicable UK recruitment and employment agency rules.</li>
        </ul>
      </div>
      <div class="sp-cta reveal">
        <div><span class="luxs__rule" aria-hidden="true"></span><h2>Not sure which one you need?</h2><p>Tell us a bit about yourself and we'll suggest where to start.</p></div>
        <a href="/contact?service=general" class="sp-btn sp-btn--gold">Book a general consultation</a>
      </div>
    </div>
  </section>
</main>
<?php include APP . '/views/partials/footer.php'; ?>
