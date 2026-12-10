<?php include APP . '/views/partials/head.php'; ?>
<?php include APP . '/views/partials/header.php'; ?>
<main id="main">
  <section class="vhero">
    <div class="vhero__bg" style="background-image:url(/assets/img/resources-video-poster.webp)" aria-hidden="true">
      <video class="vhero__video" autoplay muted loop playsinline preload="metadata" poster="/assets/img/resources-video-poster.webp">
        <source src="/assets/video/hero-4.mp4" type="video/mp4" media="(min-width: 700px)">
        <source src="/assets/video/hero-4-m.mp4" type="video/mp4">
      </video>
    </div>
    <div class="container vhero__inner">
      <nav class="vhero__crumb" aria-label="Breadcrumb"><a href="/">Home</a><span aria-hidden="true">/</span><span>Career resources</span></nav>
      <span class="vhero__rule" aria-hidden="true"></span>
      <h1>Career resources</h1>
      <p>Free tips on UK-style CVs and interviews, plus the official websites worth bookmarking.</p>
      <ul class="vhero__facts vhero__facts--links vhero__facts--3">
        <li><a href="#tips"><b>Checklists</b><span>CVs, interviews and documents</span></a></li>
        <li><a href="#links"><b>Official websites</b><span>Eight sites worth bookmarking</span></a></li>
        <li><a href="#faq"><b>Questions</b><span>What people usually ask us</span></a></li>
      </ul>
    </div>
  </section>

  <section class="rs-tips" id="tips">
    <div class="container">
      <div class="luxs__head reveal">
        <span class="luxs__rule" aria-hidden="true"></span>
        <h2>Before you apply</h2>
        <p>Three checklists we go through with almost every client. Free to use, whether or not you work with us.</p>
      </div>
      <div class="rs-cards">
        <article class="rs-card reveal">
          <span class="rs-card__num">01</span>
          <h3>Writing a UK-style CV</h3>
          <ol>
            <li>Keep it to around two pages</li>
            <li>Leave out your photo, date of birth and marital status</li>
            <li>Start with a short professional profile</li>
            <li>List jobs with the most recent first</li>
            <li>Show results with numbers where you can</li>
            <li>Change it for every job you apply for</li>
          </ol>
        </article>
        <article class="rs-card reveal">
          <span class="rs-card__num">02</span>
          <h3>Preparing for interviews</h3>
          <ol>
            <li>Research the employer and the role</li>
            <li>Answer with STAR: Situation, Task, Action, Result</li>
            <li>Prepare examples of teamwork and problem-solving</li>
            <li>Test your camera and internet for video calls</li>
            <li>Have two or three questions ready to ask them</li>
          </ol>
        </article>
        <article class="rs-card reveal">
          <span class="rs-card__num">03</span>
          <h3>Documents to gather</h3>
          <ol>
            <li>Valid passport</li>
            <li>Degree certificates and transcripts</li>
            <li>English test results, if needed</li>
            <li>Reference letters from employers</li>
            <li>Bank statements, if needed</li>
            <li>Certified translations of non-English documents</li>
          </ol>
        </article>
      </div>
    </div>
  </section>

  <section class="rs-coach">
    <div class="container rs-coach__grid">
      <div class="rs-coach__photo reveal">
        <img src="/assets/img/career.webp" width="1000" height="1498" decoding="async" alt="Young professional ready for an interview" loading="lazy">
      </div>
      <div class="rs-coach__text reveal">
        <span class="sp-block__who">Career coaching</span>
        <h2>Want one-to-one help with your CV or interview?</h2>
        <p>The checklists above are a start. In a coaching session we turn them into a CV, a LinkedIn profile and an interview approach for the UK roles you're going for.</p>
        <div class="sp-get"><b>You'll come away with</b><p>A rewritten CV and LinkedIn profile, and practised answers for UK-style interviews.</p></div>
        <a href="/contact?service=career" class="sp-btn">Book career coaching</a>
      </div>
    </div>
  </section>

  <section class="rs-links" id="links">
    <div class="container">
      <div class="luxs__head reveal">
        <span class="luxs__rule" aria-hidden="true"></span>
        <h2>Official websites</h2>
        <p>Free, reliable, and always more up to date than any blog post.</p>
      </div>
      <div class="rs-dir">
        <a class="rs-link reveal" href="https://www.gov.uk/browse/visas-immigration" target="_blank" rel="noopener"><span class="rs-link__dom">gov.uk</span><h3>UK visas &amp; immigration</h3><p>Official visa and immigration information.</p><span class="rs-link__go" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17L17 7"/><path d="M8 7h9v9"/></svg></span></a>
        <a class="rs-link reveal" href="https://www.ucas.com" target="_blank" rel="noopener"><span class="rs-link__dom">ucas.com</span><h3>UCAS</h3><p>Undergraduate course search and applications.</p><span class="rs-link__go" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17L17 7"/><path d="M8 7h9v9"/></svg></span></a>
        <a class="rs-link reveal" href="https://findajob.dwp.gov.uk" target="_blank" rel="noopener"><span class="rs-link__dom">findajob.dwp.gov.uk</span><h3>Find a Job</h3><p>The UK government's job search service.</p><span class="rs-link__go" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17L17 7"/><path d="M8 7h9v9"/></svg></span></a>
        <a class="rs-link reveal" href="https://www.gov.uk/find-an-immigration-adviser" target="_blank" rel="noopener"><span class="rs-link__dom">gov.uk</span><h3>Find an immigration adviser</h3><p>Check that an adviser is regulated.</p><span class="rs-link__go" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17L17 7"/><path d="M8 7h9v9"/></svg></span></a>
        <a class="rs-link reveal" href="https://www.chevening.org" target="_blank" rel="noopener"><span class="rs-link__dom">chevening.org</span><h3>Chevening</h3><p>The UK government's global scholarship programme.</p><span class="rs-link__go" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17L17 7"/><path d="M8 7h9v9"/></svg></span></a>
        <a class="rs-link reveal" href="https://cscuk.fcdo.gov.uk" target="_blank" rel="noopener"><span class="rs-link__dom">cscuk.fcdo.gov.uk</span><h3>Commonwealth Scholarships</h3><p>Funding for Commonwealth citizens.</p><span class="rs-link__go" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17L17 7"/><path d="M8 7h9v9"/></svg></span></a>
        <a class="rs-link reveal" href="https://www.gov.uk/government/organisations/companies-house" target="_blank" rel="noopener"><span class="rs-link__dom">gov.uk</span><h3>Companies House</h3><p>Register and look up UK companies.</p><span class="rs-link__go" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17L17 7"/><path d="M8 7h9v9"/></svg></span></a>
        <a class="rs-link reveal" href="https://nationalcareers.service.gov.uk" target="_blank" rel="noopener"><span class="rs-link__dom">nationalcareers.service.gov.uk</span><h3>National Careers Service</h3><p>UK career advice and job profiles.</p><span class="rs-link__go" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17L17 7"/><path d="M8 7h9v9"/></svg></span></a>
      </div>
    </div>
  </section>

  <section class="rs-faq" id="faq">
    <div class="container rs-faq__grid">
      <div class="reveal">
        <span class="luxs__rule op-rule" aria-hidden="true"></span>
        <h2>Questions people ask us</h2>
        <p>Can't find yours here? Send it to us and we'll answer it directly.</p>
        <a href="/contact" class="sp-btn">Ask us directly</a>
      </div>
      <div class="rs-acc reveal">
        <details open><summary>Can you guarantee me a UK job or visa?</summary><p>No. Nobody can honestly guarantee a job, visa, admission or fully funded place. Decisions are made by employers, universities, funding bodies and the UK Home Office. We help you make the strongest application you can.</p></details>
        <details><summary>Do you provide immigration advice?</summary><p>We give general information about UK routes and help you prepare. Regulated immigration advice is only given by qualified, authorised advisers, and we'll always tell you which kind of help you're getting.</p></details>
        <details><summary>Can you help me find a sponsored job?</summary><p>We help with your job search plan, finding employers on the official register of licensed sponsors, your CV and interview practice. The employer always makes the hiring decision.</p></details>
        <details><summary>How do consultations work?</summary><p>By video call, WhatsApp or in person. We start by understanding your background and goals, then go through your options and next steps.</p></details>
        <details><summary>Which service should I start with?</summary><p>If you're unsure, book a general consultation. We'll look at your profile and suggest where to begin.</p></details>
      </div>
    </div>
  </section>
</main>
<?php include APP . '/views/partials/footer.php'; ?>
