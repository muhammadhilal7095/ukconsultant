<?php include APP . '/views/partials/head.php'; ?>
<?php include APP . '/views/partials/header.php'; ?>
<main id="main">
  <section class="page-hero crs-hero" style="background-image:url(/assets/img/students-group.jpg)">
    <div class="container">
      <div class="breadcrumb"><a href="/">Home</a> / Approved courses</div>
      <h1>Approved courses</h1>
      <p>Approved diplomas you can study online from home, from Level 2 certificates to a Level 8 diploma. Choose a course and we'll check the entry requirements with you.</p>
      <ul class="crs-stats">
        <li><b>80</b><span>Courses</span></li>
        <li><b>Level 2 to 8</b><span>7 levels</span></li>
        <li><b>9</b><span>Subject areas</span></li>
        <li><b>100%</b><span>Online study</span></li>
      </ul>
    </div>
  </section>

  <section class="section crs">
    <div class="container">
      <div class="crs-intro">
        <div class="crs-intro__text">
          <p class="kicker">Distance learning</p>
          <h2>Study for a UK qualification without moving</h2>
          <p class="lead">Every course on this list is taught remotely, so you can study around work and family. Pick a subject and a level, and we'll take you through what the course involves before you commit.</p>
          <ul class="crs-points">
            <li><svg viewBox="0 0 24 24" fill="none" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>Study online, at your own pace</li>
            <li><svg viewBox="0 0 24 24" fill="none" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>Business, IT, health and care, education, law and more</li>
            <li><svg viewBox="0 0 24 24" fill="none" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>Entry requirements, length and fees confirmed before you enrol</li>
          </ul>
        </div>
        <aside class="crs-guide" aria-label="What the levels mean">
          <h3>What the levels mean</h3>
          <p>Roughly what each level compares to in the UK system.</p>
          <ul><li><span class="crs-guide__lv">Level 2</span><span>GCSE level (grades 9 to 4)</span></li><li><span class="crs-guide__lv">Level 3</span><span>A level</span></li><li><span class="crs-guide__lv">Level 4</span><span>First year of a university degree</span></li><li><span class="crs-guide__lv">Level 5</span><span>Foundation degree or HND</span></li><li><span class="crs-guide__lv">Level 6</span><span>Bachelor's degree level</span></li><li><span class="crs-guide__lv">Level 7</span><span>Master's degree level</span></li><li><span class="crs-guide__lv">Level 8</span><span>Doctorate level</span></li></ul>
        </aside>
      </div>

      <div class="crs-tools" role="search" aria-label="Find a course">
        <div class="crs-tools__row">
          <label class="crs-search"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3"/></svg><span class="sr-only">Search courses</span><input type="search" id="crs-q" placeholder="Search courses, e.g. cyber security, psychology" autocomplete="off"></label>
        </div>
        <div class="crs-filter"><span class="crs-filter__label">Subject</span><div class="crs-chips" id="crs-subjects" aria-label="Filter by subject"><button type="button" class="crs-chip crs-chip--subj on" data-subject="all" aria-pressed="true">All subjects</button><button type="button" class="crs-chip crs-chip--subj" data-subject="it" aria-pressed="false">IT, Cyber &amp; AI <b>24</b></button><button type="button" class="crs-chip crs-chip--subj" data-subject="business" aria-pressed="false">Business &amp; Management <b>19</b></button><button type="button" class="crs-chip crs-chip--subj" data-subject="education" aria-pressed="false">Education &amp; Childcare <b>10</b></button><button type="button" class="crs-chip crs-chip--subj" data-subject="care" aria-pressed="false">Health &amp; Social Care <b>8</b></button><button type="button" class="crs-chip crs-chip--subj" data-subject="safety" aria-pressed="false">Health &amp; Safety <b>5</b></button><button type="button" class="crs-chip crs-chip--subj" data-subject="hospitality" aria-pressed="false">Hospitality &amp; Tourism <b>4</b></button><button type="button" class="crs-chip crs-chip--subj" data-subject="psychology" aria-pressed="false">Psychology <b>4</b></button><button type="button" class="crs-chip crs-chip--subj" data-subject="law" aria-pressed="false">Law <b>4</b></button><button type="button" class="crs-chip crs-chip--subj" data-subject="finance" aria-pressed="false">Accounting &amp; Finance <b>2</b></button></div></div>
        <div class="crs-filter"><span class="crs-filter__label">Level</span><div class="crs-chips" id="crs-levels" aria-label="Filter by level"><button type="button" class="crs-chip crs-chip--lvl on" data-level="all" aria-pressed="true">All levels</button><button type="button" class="crs-chip crs-chip--lvl" data-level="2" aria-pressed="false">Level 2</button><button type="button" class="crs-chip crs-chip--lvl" data-level="3" aria-pressed="false">Level 3</button><button type="button" class="crs-chip crs-chip--lvl" data-level="4" aria-pressed="false">Level 4</button><button type="button" class="crs-chip crs-chip--lvl" data-level="5" aria-pressed="false">Level 5</button><button type="button" class="crs-chip crs-chip--lvl" data-level="6" aria-pressed="false">Level 6</button><button type="button" class="crs-chip crs-chip--lvl" data-level="7" aria-pressed="false">Level 7</button><button type="button" class="crs-chip crs-chip--lvl" data-level="8" aria-pressed="false">Level 8</button></div></div>
        <div class="crs-tools__row crs-tools__row--chips">
          <p class="crs-result" id="crs-result" aria-live="polite">Showing <b>80</b> courses</p>
        </div>
      </div>
      <p class="crs-empty" id="crs-empty" hidden>No course matches your search. <a href="/contact?service=courses">Ask us</a> and we'll tell you what's available.</p>

      <section class="crs-group" data-level="2" id="level-2" aria-labelledby="lv2-title">
        <header class="crs-group__head">
          <span class="crs-group__badge" aria-hidden="true">L2</span>
          <div><h3 id="lv2-title">Level 2</h3><p>GCSE level (grades 9 to 4)</p></div>
          <span class="crs-group__count">6 courses</span>
        </header>
        <ul class="crs-list">
          <li class="crs-item" data-name="adult social care certificate" data-subject="care">
            <div class="crs-item__text"><span class="crs-item__name">Adult Social Care Certificate</span><span class="crs-item__meta">Certificate <i></i> Health &amp; Social Care</span></div>
            <a class="crs-item__ask" href="/contact?service=courses&amp;course=Level%202%20Adult%20Social%20Care%20Certificate" aria-label="Enquire about the Level 2 Adult Social Care Certificate"><span>Enquire</span><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></a>
          </li>
          <li class="crs-item" data-name="diploma for the early years practitioner" data-subject="education">
            <div class="crs-item__text"><span class="crs-item__name">Diploma for the Early Years Practitioner</span><span class="crs-item__meta">Diploma <i></i> Education &amp; Childcare</span></div>
            <a class="crs-item__ask" href="/contact?service=courses&amp;course=Level%202%20Diploma%20for%20the%20Early%20Years%20Practitioner" aria-label="Enquire about the Level 2 Diploma for the Early Years Practitioner"><span>Enquire</span><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></a>
          </li>
          <li class="crs-item" data-name="diploma in business beginners in cyber security" data-subject="it">
            <div class="crs-item__text"><span class="crs-item__name">Diploma in Business Beginners in Cyber Security</span><span class="crs-item__meta">Diploma <i></i> IT, Cyber &amp; AI</span></div>
            <a class="crs-item__ask" href="/contact?service=courses&amp;course=Level%202%20Diploma%20in%20Business%20Beginners%20in%20Cyber%20Security" aria-label="Enquire about the Level 2 Diploma in Business Beginners in Cyber Security"><span>Enquire</span><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></a>
          </li>
          <li class="crs-item" data-name="diploma in care care and learning disabilities" data-subject="care">
            <div class="crs-item__text"><span class="crs-item__name">Diploma in Care Care and Learning Disabilities</span><span class="crs-item__meta">Diploma <i></i> Health &amp; Social Care</span></div>
            <a class="crs-item__ask" href="/contact?service=courses&amp;course=Level%202%20Diploma%20in%20Care%20Care%20and%20Learning%20Disabilities" aria-label="Enquire about the Level 2 Diploma in Care Care and Learning Disabilities"><span>Enquire</span><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></a>
          </li>
          <li class="crs-item" data-name="diploma in care care and mental health" data-subject="care">
            <div class="crs-item__text"><span class="crs-item__name">Diploma in Care Care and Mental Health</span><span class="crs-item__meta">Diploma <i></i> Health &amp; Social Care</span></div>
            <a class="crs-item__ask" href="/contact?service=courses&amp;course=Level%202%20Diploma%20in%20Care%20Care%20and%20Mental%20Health" aria-label="Enquire about the Level 2 Diploma in Care Care and Mental Health"><span>Enquire</span><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></a>
          </li>
          <li class="crs-item" data-name="diploma in care" data-subject="care">
            <div class="crs-item__text"><span class="crs-item__name">Diploma in Care</span><span class="crs-item__meta">Diploma <i></i> Health &amp; Social Care</span></div>
            <a class="crs-item__ask" href="/contact?service=courses&amp;course=Level%202%20Diploma%20in%20Care" aria-label="Enquire about the Level 2 Diploma in Care"><span>Enquire</span><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></a>
          </li>
        </ul>
      </section>
      <section class="crs-group" data-level="3" id="level-3" aria-labelledby="lv3-title">
        <header class="crs-group__head">
          <span class="crs-group__badge" aria-hidden="true">L3</span>
          <div><h3 id="lv3-title">Level 3</h3><p>A level</p></div>
          <span class="crs-group__count">13 courses</span>
        </header>
        <ul class="crs-list">
          <li class="crs-item" data-name="award in emergency first aid at work" data-subject="safety">
            <div class="crs-item__text"><span class="crs-item__name">Award in Emergency First Aid at Work</span><span class="crs-item__meta">Award <i></i> Health &amp; Safety</span></div>
            <a class="crs-item__ask" href="/contact?service=courses&amp;course=Level%203%20Award%20in%20Emergency%20First%20Aid%20at%20Work" aria-label="Enquire about the Level 3 Award in Emergency First Aid at Work"><span>Enquire</span><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></a>
          </li>
          <li class="crs-item" data-name="diploma in business innovation and entrepreneurship" data-subject="business">
            <div class="crs-item__text"><span class="crs-item__name">Diploma in Business Innovation and Entrepreneurship</span><span class="crs-item__meta">Diploma <i></i> Business &amp; Management</span></div>
            <a class="crs-item__ask" href="/contact?service=courses&amp;course=Level%203%20Diploma%20in%20Business%20Innovation%20and%20Entrepreneurship" aria-label="Enquire about the Level 3 Diploma in Business Innovation and Entrepreneurship"><span>Enquire</span><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></a>
          </li>
          <li class="crs-item" data-name="diploma in business management" data-subject="business">
            <div class="crs-item__text"><span class="crs-item__name">Diploma in Business Management</span><span class="crs-item__meta">Diploma <i></i> Business &amp; Management</span></div>
            <a class="crs-item__ask" href="/contact?service=courses&amp;course=Level%203%20Diploma%20in%20Business%20Management" aria-label="Enquire about the Level 3 Diploma in Business Management"><span>Enquire</span><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></a>
          </li>
          <li class="crs-item" data-name="diploma in cyber security management and operations" data-subject="it">
            <div class="crs-item__text"><span class="crs-item__name">Diploma in Cyber Security Management and Operations</span><span class="crs-item__meta">Diploma <i></i> IT, Cyber &amp; AI</span></div>
            <a class="crs-item__ask" href="/contact?service=courses&amp;course=Level%203%20Diploma%20in%20Cyber%20Security%20Management%20and%20Operations" aria-label="Enquire about the Level 3 Diploma in Cyber Security Management and Operations"><span>Enquire</span><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></a>
          </li>
          <li class="crs-item" data-name="diploma in data science" data-subject="it">
            <div class="crs-item__text"><span class="crs-item__name">Diploma in Data Science</span><span class="crs-item__meta">Diploma <i></i> IT, Cyber &amp; AI</span></div>
            <a class="crs-item__ask" href="/contact?service=courses&amp;course=Level%203%20Diploma%20in%20Data%20Science" aria-label="Enquire about the Level 3 Diploma in Data Science"><span>Enquire</span><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></a>
          </li>
          <li class="crs-item" data-name="diploma in early years education and care (early years educator)" data-subject="education">
            <div class="crs-item__text"><span class="crs-item__name">Diploma in Early Years Education and Care (Early Years Educator)</span><span class="crs-item__meta">Diploma <i></i> Education &amp; Childcare</span></div>
            <a class="crs-item__ask" href="/contact?service=courses&amp;course=Level%203%20Diploma%20in%20Early%20Years%20Education%20and%20Care%20(Early%20Years%20Educator)" aria-label="Enquire about the Level 3 Diploma in Early Years Education and Care (Early Years Educator)"><span>Enquire</span><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></a>
          </li>
          <li class="crs-item" data-name="diploma in information technology" data-subject="it">
            <div class="crs-item__text"><span class="crs-item__name">Diploma in Information Technology</span><span class="crs-item__meta">Diploma <i></i> IT, Cyber &amp; AI</span></div>
            <a class="crs-item__ask" href="/contact?service=courses&amp;course=Level%203%20Diploma%20in%20Information%20Technology" aria-label="Enquire about the Level 3 Diploma in Information Technology"><span>Enquire</span><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></a>
          </li>
          <li class="crs-item" data-name="extended diploma in business and law" data-subject="law">
            <div class="crs-item__text"><span class="crs-item__name">Extended Diploma in Business and Law</span><span class="crs-item__meta">Extended Diploma <i></i> Law</span></div>
            <a class="crs-item__ask" href="/contact?service=courses&amp;course=Level%203%20Extended%20Diploma%20in%20Business%20and%20Law" aria-label="Enquire about the Level 3 Extended Diploma in Business and Law"><span>Enquire</span><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></a>
          </li>
          <li class="crs-item" data-name="extended diploma in business management" data-subject="business">
            <div class="crs-item__text"><span class="crs-item__name">Extended Diploma in Business Management</span><span class="crs-item__meta">Extended Diploma <i></i> Business &amp; Management</span></div>
            <a class="crs-item__ask" href="/contact?service=courses&amp;course=Level%203%20Extended%20Diploma%20in%20Business%20Management" aria-label="Enquire about the Level 3 Extended Diploma in Business Management"><span>Enquire</span><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></a>
          </li>
          <li class="crs-item" data-name="extended diploma in business, management and study skills" data-subject="business">
            <div class="crs-item__text"><span class="crs-item__name">Extended Diploma in Business, Management and Study Skills</span><span class="crs-item__meta">Extended Diploma <i></i> Business &amp; Management</span></div>
            <a class="crs-item__ask" href="/contact?service=courses&amp;course=Level%203%20Extended%20Diploma%20in%20Business%2C%20Management%20and%20Study%20Skills" aria-label="Enquire about the Level 3 Extended Diploma in Business, Management and Study Skills"><span>Enquire</span><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></a>
          </li>
          <li class="crs-item" data-name="extended diploma in hospitality and tourism management" data-subject="hospitality">
            <div class="crs-item__text"><span class="crs-item__name">Extended Diploma in Hospitality and Tourism Management</span><span class="crs-item__meta">Extended Diploma <i></i> Hospitality &amp; Tourism</span></div>
            <a class="crs-item__ask" href="/contact?service=courses&amp;course=Level%203%20Extended%20Diploma%20in%20Hospitality%20and%20Tourism%20Management" aria-label="Enquire about the Level 3 Extended Diploma in Hospitality and Tourism Management"><span>Enquire</span><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></a>
          </li>
          <li class="crs-item" data-name="extended diploma in it and cyber security" data-subject="it">
            <div class="crs-item__text"><span class="crs-item__name">Extended Diploma in IT and Cyber Security</span><span class="crs-item__meta">Extended Diploma <i></i> IT, Cyber &amp; AI</span></div>
            <a class="crs-item__ask" href="/contact?service=courses&amp;course=Level%203%20Extended%20Diploma%20in%20IT%20and%20Cyber%20Security" aria-label="Enquire about the Level 3 Extended Diploma in IT and Cyber Security"><span>Enquire</span><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></a>
          </li>
          <li class="crs-item" data-name="extended diploma in it and data science" data-subject="it">
            <div class="crs-item__text"><span class="crs-item__name">Extended Diploma in IT and Data Science</span><span class="crs-item__meta">Extended Diploma <i></i> IT, Cyber &amp; AI</span></div>
            <a class="crs-item__ask" href="/contact?service=courses&amp;course=Level%203%20Extended%20Diploma%20in%20IT%20and%20Data%20Science" aria-label="Enquire about the Level 3 Extended Diploma in IT and Data Science"><span>Enquire</span><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></a>
          </li>
        </ul>
      </section>
      <section class="crs-group" data-level="4" id="level-4" aria-labelledby="lv4-title">
        <header class="crs-group__head">
          <span class="crs-group__badge" aria-hidden="true">L4</span>
          <div><h3 id="lv4-title">Level 4</h3><p>First year of a university degree</p></div>
          <span class="crs-group__count">15 courses</span>
        </header>
        <ul class="crs-list">
          <li class="crs-item" data-name="diploma in artificial intelligence" data-subject="it">
            <div class="crs-item__text"><span class="crs-item__name">Diploma in Artificial Intelligence</span><span class="crs-item__meta">Diploma <i></i> IT, Cyber &amp; AI</span></div>
            <a class="crs-item__ask" href="/contact?service=courses&amp;course=Level%204%20Diploma%20in%20Artificial%20Intelligence" aria-label="Enquire about the Level 4 Diploma in Artificial Intelligence"><span>Enquire</span><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></a>
          </li>
          <li class="crs-item" data-name="diploma in business management" data-subject="business">
            <div class="crs-item__text"><span class="crs-item__name">Diploma in Business Management</span><span class="crs-item__meta">Diploma <i></i> Business &amp; Management</span></div>
            <a class="crs-item__ask" href="/contact?service=courses&amp;course=Level%204%20Diploma%20in%20Business%20Management" aria-label="Enquire about the Level 4 Diploma in Business Management"><span>Enquire</span><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></a>
          </li>
          <li class="crs-item" data-name="diploma in cyber security" data-subject="it">
            <div class="crs-item__text"><span class="crs-item__name">Diploma in Cyber Security</span><span class="crs-item__meta">Diploma <i></i> IT, Cyber &amp; AI</span></div>
            <a class="crs-item__ask" href="/contact?service=courses&amp;course=Level%204%20Diploma%20in%20Cyber%20Security" aria-label="Enquire about the Level 4 Diploma in Cyber Security"><span>Enquire</span><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></a>
          </li>
          <li class="crs-item" data-name="diploma in early learning and childcare" data-subject="education">
            <div class="crs-item__text"><span class="crs-item__name">Diploma in Early Learning and Childcare</span><span class="crs-item__meta">Diploma <i></i> Education &amp; Childcare</span></div>
            <a class="crs-item__ask" href="/contact?service=courses&amp;course=Level%204%20Diploma%20in%20Early%20Learning%20and%20Childcare" aria-label="Enquire about the Level 4 Diploma in Early Learning and Childcare"><span>Enquire</span><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></a>
          </li>
          <li class="crs-item" data-name="diploma in education and training" data-subject="education">
            <div class="crs-item__text"><span class="crs-item__name">Diploma in Education and Training</span><span class="crs-item__meta">Diploma <i></i> Education &amp; Childcare</span></div>
            <a class="crs-item__ask" href="/contact?service=courses&amp;course=Level%204%20Diploma%20in%20Education%20and%20Training" aria-label="Enquire about the Level 4 Diploma in Education and Training"><span>Enquire</span><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></a>
          </li>
          <li class="crs-item" data-name="diploma in entrepreneurship" data-subject="business">
            <div class="crs-item__text"><span class="crs-item__name">Diploma in Entrepreneurship</span><span class="crs-item__meta">Diploma <i></i> Business &amp; Management</span></div>
            <a class="crs-item__ask" href="/contact?service=courses&amp;course=Level%204%20Diploma%20in%20Entrepreneurship" aria-label="Enquire about the Level 4 Diploma in Entrepreneurship"><span>Enquire</span><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></a>
          </li>
          <li class="crs-item" data-name="diploma in health and social care" data-subject="care">
            <div class="crs-item__text"><span class="crs-item__name">Diploma in Health and Social Care</span><span class="crs-item__meta">Diploma <i></i> Health &amp; Social Care</span></div>
            <a class="crs-item__ask" href="/contact?service=courses&amp;course=Level%204%20Diploma%20in%20Health%20and%20Social%20Care" aria-label="Enquire about the Level 4 Diploma in Health and Social Care"><span>Enquire</span><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></a>
          </li>
          <li class="crs-item" data-name="diploma in hospitality and tourism management" data-subject="hospitality">
            <div class="crs-item__text"><span class="crs-item__name">Diploma in Hospitality and Tourism Management</span><span class="crs-item__meta">Diploma <i></i> Hospitality &amp; Tourism</span></div>
            <a class="crs-item__ask" href="/contact?service=courses&amp;course=Level%204%20Diploma%20in%20Hospitality%20and%20Tourism%20Management" aria-label="Enquire about the Level 4 Diploma in Hospitality and Tourism Management"><span>Enquire</span><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></a>
          </li>
          <li class="crs-item" data-name="diploma in information technology" data-subject="it">
            <div class="crs-item__text"><span class="crs-item__name">Diploma in Information Technology</span><span class="crs-item__meta">Diploma <i></i> IT, Cyber &amp; AI</span></div>
            <a class="crs-item__ask" href="/contact?service=courses&amp;course=Level%204%20Diploma%20in%20Information%20Technology" aria-label="Enquire about the Level 4 Diploma in Information Technology"><span>Enquire</span><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></a>
          </li>
          <li class="crs-item" data-name="diploma in innovation and future foresight" data-subject="business">
            <div class="crs-item__text"><span class="crs-item__name">Diploma in Innovation and Future Foresight</span><span class="crs-item__meta">Diploma <i></i> Business &amp; Management</span></div>
            <a class="crs-item__ask" href="/contact?service=courses&amp;course=Level%204%20Diploma%20in%20Innovation%20and%20Future%20Foresight" aria-label="Enquire about the Level 4 Diploma in Innovation and Future Foresight"><span>Enquire</span><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></a>
          </li>
          <li class="crs-item" data-name="diploma in internet of things (smart home)" data-subject="it">
            <div class="crs-item__text"><span class="crs-item__name">Diploma in Internet of Things (Smart Home)</span><span class="crs-item__meta">Diploma <i></i> IT, Cyber &amp; AI</span></div>
            <a class="crs-item__ask" href="/contact?service=courses&amp;course=Level%204%20Diploma%20in%20Internet%20of%20Things%20(Smart%20Home)" aria-label="Enquire about the Level 4 Diploma in Internet of Things (Smart Home)"><span>Enquire</span><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></a>
          </li>
          <li class="crs-item" data-name="diploma in it e-commerce" data-subject="it">
            <div class="crs-item__text"><span class="crs-item__name">Diploma in IT E-commerce</span><span class="crs-item__meta">Diploma <i></i> IT, Cyber &amp; AI</span></div>
            <a class="crs-item__ask" href="/contact?service=courses&amp;course=Level%204%20Diploma%20in%20IT%20E-commerce" aria-label="Enquire about the Level 4 Diploma in IT E-commerce"><span>Enquire</span><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></a>
          </li>
          <li class="crs-item" data-name="diploma in it networking" data-subject="it">
            <div class="crs-item__text"><span class="crs-item__name">Diploma in IT Networking</span><span class="crs-item__meta">Diploma <i></i> IT, Cyber &amp; AI</span></div>
            <a class="crs-item__ask" href="/contact?service=courses&amp;course=Level%204%20Diploma%20in%20IT%20Networking" aria-label="Enquire about the Level 4 Diploma in IT Networking"><span>Enquire</span><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></a>
          </li>
          <li class="crs-item" data-name="diploma in it web design" data-subject="it">
            <div class="crs-item__text"><span class="crs-item__name">Diploma in IT Web Design</span><span class="crs-item__meta">Diploma <i></i> IT, Cyber &amp; AI</span></div>
            <a class="crs-item__ask" href="/contact?service=courses&amp;course=Level%204%20Diploma%20in%20IT%20Web%20Design" aria-label="Enquire about the Level 4 Diploma in IT Web Design"><span>Enquire</span><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></a>
          </li>
          <li class="crs-item" data-name="diploma in psychology" data-subject="psychology">
            <div class="crs-item__text"><span class="crs-item__name">Diploma in Psychology</span><span class="crs-item__meta">Diploma <i></i> Psychology</span></div>
            <a class="crs-item__ask" href="/contact?service=courses&amp;course=Level%204%20Diploma%20in%20Psychology" aria-label="Enquire about the Level 4 Diploma in Psychology"><span>Enquire</span><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></a>
          </li>
        </ul>
      </section>
      <section class="crs-group" data-level="5" id="level-5" aria-labelledby="lv5-title">
        <header class="crs-group__head">
          <span class="crs-group__badge" aria-hidden="true">L5</span>
          <div><h3 id="lv5-title">Level 5</h3><p>Foundation degree or HND</p></div>
          <span class="crs-group__count">21 courses</span>
        </header>
        <ul class="crs-list">
          <li class="crs-item" data-name="diploma in artificial intelligence" data-subject="it">
            <div class="crs-item__text"><span class="crs-item__name">Diploma in Artificial Intelligence</span><span class="crs-item__meta">Diploma <i></i> IT, Cyber &amp; AI</span></div>
            <a class="crs-item__ask" href="/contact?service=courses&amp;course=Level%205%20Diploma%20in%20Artificial%20Intelligence" aria-label="Enquire about the Level 5 Diploma in Artificial Intelligence"><span>Enquire</span><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></a>
          </li>
          <li class="crs-item" data-name="diploma in cyber security" data-subject="it">
            <div class="crs-item__text"><span class="crs-item__name">Diploma in Cyber Security</span><span class="crs-item__meta">Diploma <i></i> IT, Cyber &amp; AI</span></div>
            <a class="crs-item__ask" href="/contact?service=courses&amp;course=Level%205%20Diploma%20in%20Cyber%20Security" aria-label="Enquire about the Level 5 Diploma in Cyber Security"><span>Enquire</span><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></a>
          </li>
          <li class="crs-item" data-name="diploma in early learning and childcare" data-subject="education">
            <div class="crs-item__text"><span class="crs-item__name">Diploma in Early Learning and Childcare</span><span class="crs-item__meta">Diploma <i></i> Education &amp; Childcare</span></div>
            <a class="crs-item__ask" href="/contact?service=courses&amp;course=Level%205%20Diploma%20in%20Early%20Learning%20and%20Childcare" aria-label="Enquire about the Level 5 Diploma in Early Learning and Childcare"><span>Enquire</span><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></a>
          </li>
          <li class="crs-item" data-name="diploma in education and training" data-subject="education">
            <div class="crs-item__text"><span class="crs-item__name">Diploma in Education and Training</span><span class="crs-item__meta">Diploma <i></i> Education &amp; Childcare</span></div>
            <a class="crs-item__ask" href="/contact?service=courses&amp;course=Level%205%20Diploma%20in%20Education%20and%20Training" aria-label="Enquire about the Level 5 Diploma in Education and Training"><span>Enquire</span><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></a>
          </li>
          <li class="crs-item" data-name="diploma in health and social care" data-subject="care">
            <div class="crs-item__text"><span class="crs-item__name">Diploma in Health and Social Care</span><span class="crs-item__meta">Diploma <i></i> Health &amp; Social Care</span></div>
            <a class="crs-item__ask" href="/contact?service=courses&amp;course=Level%205%20Diploma%20in%20Health%20and%20Social%20Care" aria-label="Enquire about the Level 5 Diploma in Health and Social Care"><span>Enquire</span><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></a>
          </li>
          <li class="crs-item" data-name="diploma in psychology" data-subject="psychology">
            <div class="crs-item__text"><span class="crs-item__name">Diploma in Psychology</span><span class="crs-item__meta">Diploma <i></i> Psychology</span></div>
            <a class="crs-item__ask" href="/contact?service=courses&amp;course=Level%205%20Diploma%20in%20Psychology" aria-label="Enquire about the Level 5 Diploma in Psychology"><span>Enquire</span><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></a>
          </li>
          <li class="crs-item" data-name="extended diploma in accounting and finance" data-subject="finance">
            <div class="crs-item__text"><span class="crs-item__name">Extended Diploma in Accounting and Finance</span><span class="crs-item__meta">Extended Diploma <i></i> Accounting &amp; Finance</span></div>
            <a class="crs-item__ask" href="/contact?service=courses&amp;course=Level%205%20Extended%20Diploma%20in%20Accounting%20and%20Finance" aria-label="Enquire about the Level 5 Extended Diploma in Accounting and Finance"><span>Enquire</span><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></a>
          </li>
          <li class="crs-item" data-name="extended diploma in business management" data-subject="business">
            <div class="crs-item__text"><span class="crs-item__name">Extended Diploma in Business Management</span><span class="crs-item__meta">Extended Diploma <i></i> Business &amp; Management</span></div>
            <a class="crs-item__ask" href="/contact?service=courses&amp;course=Level%205%20Extended%20Diploma%20in%20Business%20Management" aria-label="Enquire about the Level 5 Extended Diploma in Business Management"><span>Enquire</span><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></a>
          </li>
          <li class="crs-item" data-name="extended diploma in cyber security" data-subject="it">
            <div class="crs-item__text"><span class="crs-item__name">Extended Diploma in Cyber Security</span><span class="crs-item__meta">Extended Diploma <i></i> IT, Cyber &amp; AI</span></div>
            <a class="crs-item__ask" href="/contact?service=courses&amp;course=Level%205%20Extended%20Diploma%20in%20Cyber%20Security" aria-label="Enquire about the Level 5 Extended Diploma in Cyber Security"><span>Enquire</span><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></a>
          </li>
          <li class="crs-item" data-name="extended diploma in education and training management" data-subject="education">
            <div class="crs-item__text"><span class="crs-item__name">Extended Diploma in Education and Training Management</span><span class="crs-item__meta">Extended Diploma <i></i> Education &amp; Childcare</span></div>
            <a class="crs-item__ask" href="/contact?service=courses&amp;course=Level%205%20Extended%20Diploma%20in%20Education%20and%20Training%20Management" aria-label="Enquire about the Level 5 Extended Diploma in Education and Training Management"><span>Enquire</span><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></a>
          </li>
          <li class="crs-item" data-name="extended diploma in health and social care" data-subject="care">
            <div class="crs-item__text"><span class="crs-item__name">Extended Diploma in Health and Social Care</span><span class="crs-item__meta">Extended Diploma <i></i> Health &amp; Social Care</span></div>
            <a class="crs-item__ask" href="/contact?service=courses&amp;course=Level%205%20Extended%20Diploma%20in%20Health%20and%20Social%20Care" aria-label="Enquire about the Level 5 Extended Diploma in Health and Social Care"><span>Enquire</span><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></a>
          </li>
          <li class="crs-item" data-name="extended diploma in hospitality and tourism management" data-subject="hospitality">
            <div class="crs-item__text"><span class="crs-item__name">Extended Diploma in Hospitality and Tourism Management</span><span class="crs-item__meta">Extended Diploma <i></i> Hospitality &amp; Tourism</span></div>
            <a class="crs-item__ask" href="/contact?service=courses&amp;course=Level%205%20Extended%20Diploma%20in%20Hospitality%20and%20Tourism%20Management" aria-label="Enquire about the Level 5 Extended Diploma in Hospitality and Tourism Management"><span>Enquire</span><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></a>
          </li>
          <li class="crs-item" data-name="extended diploma in information technology" data-subject="it">
            <div class="crs-item__text"><span class="crs-item__name">Extended Diploma in Information Technology</span><span class="crs-item__meta">Extended Diploma <i></i> IT, Cyber &amp; AI</span></div>
            <a class="crs-item__ask" href="/contact?service=courses&amp;course=Level%205%20Extended%20Diploma%20in%20Information%20Technology" aria-label="Enquire about the Level 5 Extended Diploma in Information Technology"><span>Enquire</span><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></a>
          </li>
          <li class="crs-item" data-name="extended diploma in international business administration" data-subject="business">
            <div class="crs-item__text"><span class="crs-item__name">Extended Diploma in International Business Administration</span><span class="crs-item__meta">Extended Diploma <i></i> Business &amp; Management</span></div>
            <a class="crs-item__ask" href="/contact?service=courses&amp;course=Level%205%20Extended%20Diploma%20in%20International%20Business%20Administration" aria-label="Enquire about the Level 5 Extended Diploma in International Business Administration"><span>Enquire</span><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></a>
          </li>
          <li class="crs-item" data-name="extended diploma in it-e-commerce" data-subject="it">
            <div class="crs-item__text"><span class="crs-item__name">Extended Diploma in IT-E-commerce</span><span class="crs-item__meta">Extended Diploma <i></i> IT, Cyber &amp; AI</span></div>
            <a class="crs-item__ask" href="/contact?service=courses&amp;course=Level%205%20Extended%20Diploma%20in%20IT-E-commerce" aria-label="Enquire about the Level 5 Extended Diploma in IT-E-commerce"><span>Enquire</span><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></a>
          </li>
          <li class="crs-item" data-name="extended diploma in it-networking" data-subject="it">
            <div class="crs-item__text"><span class="crs-item__name">Extended Diploma in IT-Networking</span><span class="crs-item__meta">Extended Diploma <i></i> IT, Cyber &amp; AI</span></div>
            <a class="crs-item__ask" href="/contact?service=courses&amp;course=Level%205%20Extended%20Diploma%20in%20IT-Networking" aria-label="Enquire about the Level 5 Extended Diploma in IT-Networking"><span>Enquire</span><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></a>
          </li>
          <li class="crs-item" data-name="extended diploma in it-web design" data-subject="it">
            <div class="crs-item__text"><span class="crs-item__name">Extended Diploma in IT-Web Design</span><span class="crs-item__meta">Extended Diploma <i></i> IT, Cyber &amp; AI</span></div>
            <a class="crs-item__ask" href="/contact?service=courses&amp;course=Level%205%20Extended%20Diploma%20in%20IT-Web%20Design" aria-label="Enquire about the Level 5 Extended Diploma in IT-Web Design"><span>Enquire</span><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></a>
          </li>
          <li class="crs-item" data-name="extended diploma in law" data-subject="law">
            <div class="crs-item__text"><span class="crs-item__name">Extended Diploma in Law</span><span class="crs-item__meta">Extended Diploma <i></i> Law</span></div>
            <a class="crs-item__ask" href="/contact?service=courses&amp;course=Level%205%20Extended%20Diploma%20in%20Law" aria-label="Enquire about the Level 5 Extended Diploma in Law"><span>Enquire</span><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></a>
          </li>
          <li class="crs-item" data-name="extended diploma in networking and cyber security" data-subject="it">
            <div class="crs-item__text"><span class="crs-item__name">Extended Diploma in Networking and Cyber Security</span><span class="crs-item__meta">Extended Diploma <i></i> IT, Cyber &amp; AI</span></div>
            <a class="crs-item__ask" href="/contact?service=courses&amp;course=Level%205%20Extended%20Diploma%20in%20Networking%20and%20Cyber%20Security" aria-label="Enquire about the Level 5 Extended Diploma in Networking and Cyber Security"><span>Enquire</span><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></a>
          </li>
          <li class="crs-item" data-name="extended diploma in occupational health and safety" data-subject="safety">
            <div class="crs-item__text"><span class="crs-item__name">Extended Diploma in Occupational Health and Safety</span><span class="crs-item__meta">Extended Diploma <i></i> Health &amp; Safety</span></div>
            <a class="crs-item__ask" href="/contact?service=courses&amp;course=Level%205%20Extended%20Diploma%20in%20Occupational%20Health%20and%20Safety" aria-label="Enquire about the Level 5 Extended Diploma in Occupational Health and Safety"><span>Enquire</span><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></a>
          </li>
          <li class="crs-item" data-name="extended diploma in psychology" data-subject="psychology">
            <div class="crs-item__text"><span class="crs-item__name">Extended Diploma in Psychology</span><span class="crs-item__meta">Extended Diploma <i></i> Psychology</span></div>
            <a class="crs-item__ask" href="/contact?service=courses&amp;course=Level%205%20Extended%20Diploma%20in%20Psychology" aria-label="Enquire about the Level 5 Extended Diploma in Psychology"><span>Enquire</span><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></a>
          </li>
        </ul>
      </section>
      <section class="crs-group" data-level="6" id="level-6" aria-labelledby="lv6-title">
        <header class="crs-group__head">
          <span class="crs-group__badge" aria-hidden="true">L6</span>
          <div><h3 id="lv6-title">Level 6</h3><p>Bachelor's degree level</p></div>
          <span class="crs-group__count">5 courses</span>
        </header>
        <ul class="crs-list">
          <li class="crs-item" data-name="diploma in business administration" data-subject="business">
            <div class="crs-item__text"><span class="crs-item__name">Diploma in Business Administration</span><span class="crs-item__meta">Diploma <i></i> Business &amp; Management</span></div>
            <a class="crs-item__ask" href="/contact?service=courses&amp;course=Level%206%20Diploma%20in%20Business%20Administration" aria-label="Enquire about the Level 6 Diploma in Business Administration"><span>Enquire</span><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></a>
          </li>
          <li class="crs-item" data-name="diploma in business management, leadership and innovation" data-subject="business">
            <div class="crs-item__text"><span class="crs-item__name">Diploma in Business Management, Leadership and Innovation</span><span class="crs-item__meta">Diploma <i></i> Business &amp; Management</span></div>
            <a class="crs-item__ask" href="/contact?service=courses&amp;course=Level%206%20Diploma%20in%20Business%20Management%2C%20Leadership%20and%20Innovation" aria-label="Enquire about the Level 6 Diploma in Business Management, Leadership and Innovation"><span>Enquire</span><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></a>
          </li>
          <li class="crs-item" data-name="diploma in global teaching practice" data-subject="education">
            <div class="crs-item__text"><span class="crs-item__name">Diploma in Global Teaching Practice</span><span class="crs-item__meta">Diploma <i></i> Education &amp; Childcare</span></div>
            <a class="crs-item__ask" href="/contact?service=courses&amp;course=Level%206%20Diploma%20in%20Global%20Teaching%20Practice" aria-label="Enquire about the Level 6 Diploma in Global Teaching Practice"><span>Enquire</span><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></a>
          </li>
          <li class="crs-item" data-name="diploma in occupational health and safety management" data-subject="safety">
            <div class="crs-item__text"><span class="crs-item__name">Diploma in Occupational Health and Safety Management</span><span class="crs-item__meta">Diploma <i></i> Health &amp; Safety</span></div>
            <a class="crs-item__ask" href="/contact?service=courses&amp;course=Level%206%20Diploma%20in%20Occupational%20Health%20and%20Safety%20Management" aria-label="Enquire about the Level 6 Diploma in Occupational Health and Safety Management"><span>Enquire</span><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></a>
          </li>
          <li class="crs-item" data-name="extended diploma in global teaching practice" data-subject="education">
            <div class="crs-item__text"><span class="crs-item__name">Extended Diploma in Global Teaching Practice</span><span class="crs-item__meta">Extended Diploma <i></i> Education &amp; Childcare</span></div>
            <a class="crs-item__ask" href="/contact?service=courses&amp;course=Level%206%20Extended%20Diploma%20in%20Global%20Teaching%20Practice" aria-label="Enquire about the Level 6 Extended Diploma in Global Teaching Practice"><span>Enquire</span><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></a>
          </li>
        </ul>
      </section>
      <section class="crs-group" data-level="7" id="level-7" aria-labelledby="lv7-title">
        <header class="crs-group__head">
          <span class="crs-group__badge" aria-hidden="true">L7</span>
          <div><h3 id="lv7-title">Level 7</h3><p>Master's degree level</p></div>
          <span class="crs-group__count">19 courses</span>
        </header>
        <ul class="crs-list">
          <li class="crs-item" data-name="diploma in accounting and finance" data-subject="finance">
            <div class="crs-item__text"><span class="crs-item__name">Diploma in Accounting and Finance</span><span class="crs-item__meta">Diploma <i></i> Accounting &amp; Finance</span></div>
            <a class="crs-item__ask" href="/contact?service=courses&amp;course=Level%207%20Diploma%20in%20Accounting%20and%20Finance" aria-label="Enquire about the Level 7 Diploma in Accounting and Finance"><span>Enquire</span><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></a>
          </li>
          <li class="crs-item" data-name="diploma in cyber security" data-subject="it">
            <div class="crs-item__text"><span class="crs-item__name">Diploma in Cyber Security</span><span class="crs-item__meta">Diploma <i></i> IT, Cyber &amp; AI</span></div>
            <a class="crs-item__ask" href="/contact?service=courses&amp;course=Level%207%20Diploma%20in%20Cyber%20Security" aria-label="Enquire about the Level 7 Diploma in Cyber Security"><span>Enquire</span><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></a>
          </li>
          <li class="crs-item" data-name="diploma in data science" data-subject="it">
            <div class="crs-item__text"><span class="crs-item__name">Diploma in Data Science</span><span class="crs-item__meta">Diploma <i></i> IT, Cyber &amp; AI</span></div>
            <a class="crs-item__ask" href="/contact?service=courses&amp;course=Level%207%20Diploma%20in%20Data%20Science" aria-label="Enquire about the Level 7 Diploma in Data Science"><span>Enquire</span><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></a>
          </li>
          <li class="crs-item" data-name="diploma in educational management and leadership" data-subject="education">
            <div class="crs-item__text"><span class="crs-item__name">Diploma in Educational Management and Leadership</span><span class="crs-item__meta">Diploma <i></i> Education &amp; Childcare</span></div>
            <a class="crs-item__ask" href="/contact?service=courses&amp;course=Level%207%20Diploma%20in%20Educational%20Management%20and%20Leadership" aria-label="Enquire about the Level 7 Diploma in Educational Management and Leadership"><span>Enquire</span><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></a>
          </li>
          <li class="crs-item" data-name="diploma in health and social care" data-subject="care">
            <div class="crs-item__text"><span class="crs-item__name">Diploma in Health and Social Care</span><span class="crs-item__meta">Diploma <i></i> Health &amp; Social Care</span></div>
            <a class="crs-item__ask" href="/contact?service=courses&amp;course=Level%207%20Diploma%20in%20Health%20and%20Social%20Care" aria-label="Enquire about the Level 7 Diploma in Health and Social Care"><span>Enquire</span><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></a>
          </li>
          <li class="crs-item" data-name="diploma in hospitality and tourism management" data-subject="hospitality">
            <div class="crs-item__text"><span class="crs-item__name">Diploma in Hospitality and Tourism Management</span><span class="crs-item__meta">Diploma <i></i> Hospitality &amp; Tourism</span></div>
            <a class="crs-item__ask" href="/contact?service=courses&amp;course=Level%207%20Diploma%20in%20Hospitality%20and%20Tourism%20Management" aria-label="Enquire about the Level 7 Diploma in Hospitality and Tourism Management"><span>Enquire</span><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></a>
          </li>
          <li class="crs-item" data-name="diploma in human resource management" data-subject="business">
            <div class="crs-item__text"><span class="crs-item__name">Diploma in Human Resource Management</span><span class="crs-item__meta">Diploma <i></i> Business &amp; Management</span></div>
            <a class="crs-item__ask" href="/contact?service=courses&amp;course=Level%207%20Diploma%20in%20Human%20Resource%20Management" aria-label="Enquire about the Level 7 Diploma in Human Resource Management"><span>Enquire</span><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></a>
          </li>
          <li class="crs-item" data-name="diploma in information technology" data-subject="it">
            <div class="crs-item__text"><span class="crs-item__name">Diploma in Information Technology</span><span class="crs-item__meta">Diploma <i></i> IT, Cyber &amp; AI</span></div>
            <a class="crs-item__ask" href="/contact?service=courses&amp;course=Level%207%20Diploma%20in%20Information%20Technology" aria-label="Enquire about the Level 7 Diploma in Information Technology"><span>Enquire</span><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></a>
          </li>
          <li class="crs-item" data-name="diploma in international business law" data-subject="law">
            <div class="crs-item__text"><span class="crs-item__name">Diploma in International Business Law</span><span class="crs-item__meta">Diploma <i></i> Law</span></div>
            <a class="crs-item__ask" href="/contact?service=courses&amp;course=Level%207%20Diploma%20in%20International%20Business%20Law" aria-label="Enquire about the Level 7 Diploma in International Business Law"><span>Enquire</span><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></a>
          </li>
          <li class="crs-item" data-name="diploma in law" data-subject="law">
            <div class="crs-item__text"><span class="crs-item__name">Diploma in Law</span><span class="crs-item__meta">Diploma <i></i> Law</span></div>
            <a class="crs-item__ask" href="/contact?service=courses&amp;course=Level%207%20Diploma%20in%20Law" aria-label="Enquire about the Level 7 Diploma in Law"><span>Enquire</span><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></a>
          </li>
          <li class="crs-item" data-name="diploma in logistics and supply chain crisis management" data-subject="business">
            <div class="crs-item__text"><span class="crs-item__name">Diploma in Logistics and Supply Chain Crisis Management</span><span class="crs-item__meta">Diploma <i></i> Business &amp; Management</span></div>
            <a class="crs-item__ask" href="/contact?service=courses&amp;course=Level%207%20Diploma%20in%20Logistics%20and%20Supply%20Chain%20Crisis%20Management" aria-label="Enquire about the Level 7 Diploma in Logistics and Supply Chain Crisis Management"><span>Enquire</span><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></a>
          </li>
          <li class="crs-item" data-name="diploma in occupational health and safety management" data-subject="safety">
            <div class="crs-item__text"><span class="crs-item__name">Diploma in Occupational Health and Safety Management</span><span class="crs-item__meta">Diploma <i></i> Health &amp; Safety</span></div>
            <a class="crs-item__ask" href="/contact?service=courses&amp;course=Level%207%20Diploma%20in%20Occupational%20Health%20and%20Safety%20Management" aria-label="Enquire about the Level 7 Diploma in Occupational Health and Safety Management"><span>Enquire</span><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></a>
          </li>
          <li class="crs-item" data-name="diploma in project management" data-subject="business">
            <div class="crs-item__text"><span class="crs-item__name">Diploma in Project Management</span><span class="crs-item__meta">Diploma <i></i> Business &amp; Management</span></div>
            <a class="crs-item__ask" href="/contact?service=courses&amp;course=Level%207%20Diploma%20in%20Project%20Management" aria-label="Enquire about the Level 7 Diploma in Project Management"><span>Enquire</span><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></a>
          </li>
          <li class="crs-item" data-name="diploma in psychology" data-subject="psychology">
            <div class="crs-item__text"><span class="crs-item__name">Diploma in Psychology</span><span class="crs-item__meta">Diploma <i></i> Psychology</span></div>
            <a class="crs-item__ask" href="/contact?service=courses&amp;course=Level%207%20Diploma%20in%20Psychology" aria-label="Enquire about the Level 7 Diploma in Psychology"><span>Enquire</span><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></a>
          </li>
          <li class="crs-item" data-name="diploma in risk management" data-subject="business">
            <div class="crs-item__text"><span class="crs-item__name">Diploma in Risk Management</span><span class="crs-item__meta">Diploma <i></i> Business &amp; Management</span></div>
            <a class="crs-item__ask" href="/contact?service=courses&amp;course=Level%207%20Diploma%20in%20Risk%20Management" aria-label="Enquire about the Level 7 Diploma in Risk Management"><span>Enquire</span><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></a>
          </li>
          <li class="crs-item" data-name="diploma in strategic management and innovation" data-subject="business">
            <div class="crs-item__text"><span class="crs-item__name">Diploma in Strategic Management and Innovation</span><span class="crs-item__meta">Diploma <i></i> Business &amp; Management</span></div>
            <a class="crs-item__ask" href="/contact?service=courses&amp;course=Level%207%20Diploma%20in%20Strategic%20Management%20and%20Innovation" aria-label="Enquire about the Level 7 Diploma in Strategic Management and Innovation"><span>Enquire</span><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></a>
          </li>
          <li class="crs-item" data-name="diploma in strategic management and leadership" data-subject="business">
            <div class="crs-item__text"><span class="crs-item__name">Diploma in Strategic Management and Leadership</span><span class="crs-item__meta">Diploma <i></i> Business &amp; Management</span></div>
            <a class="crs-item__ask" href="/contact?service=courses&amp;course=Level%207%20Diploma%20in%20Strategic%20Management%20and%20Leadership" aria-label="Enquire about the Level 7 Diploma in Strategic Management and Leadership"><span>Enquire</span><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></a>
          </li>
          <li class="crs-item" data-name="diploma in strategic marketing" data-subject="business">
            <div class="crs-item__text"><span class="crs-item__name">Diploma in Strategic Marketing</span><span class="crs-item__meta">Diploma <i></i> Business &amp; Management</span></div>
            <a class="crs-item__ask" href="/contact?service=courses&amp;course=Level%207%20Diploma%20in%20Strategic%20Marketing" aria-label="Enquire about the Level 7 Diploma in Strategic Marketing"><span>Enquire</span><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></a>
          </li>
          <li class="crs-item" data-name="international diploma in occupational health and safety management" data-subject="safety">
            <div class="crs-item__text"><span class="crs-item__name">International Diploma in Occupational Health and Safety Management</span><span class="crs-item__meta">International Diploma <i></i> Health &amp; Safety</span></div>
            <a class="crs-item__ask" href="/contact?service=courses&amp;course=Level%207%20International%20Diploma%20in%20Occupational%20Health%20and%20Safety%20Management" aria-label="Enquire about the Level 7 International Diploma in Occupational Health and Safety Management"><span>Enquire</span><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></a>
          </li>
        </ul>
      </section>
      <section class="crs-group" data-level="8" id="level-8" aria-labelledby="lv8-title">
        <header class="crs-group__head">
          <span class="crs-group__badge" aria-hidden="true">L8</span>
          <div><h3 id="lv8-title">Level 8</h3><p>Doctorate level</p></div>
          <span class="crs-group__count">1 course</span>
        </header>
        <ul class="crs-list">
          <li class="crs-item" data-name="diploma in strategic management and leadership" data-subject="business">
            <div class="crs-item__text"><span class="crs-item__name">Diploma in Strategic Management and Leadership</span><span class="crs-item__meta">Diploma <i></i> Business &amp; Management</span></div>
            <a class="crs-item__ask" href="/contact?service=courses&amp;course=Level%208%20Diploma%20in%20Strategic%20Management%20and%20Leadership" aria-label="Enquire about the Level 8 Diploma in Strategic Management and Leadership"><span>Enquire</span><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></a>
          </li>
        </ul>
      </section>
    </div>
  </section>

  <section class="section crs-how">
    <div class="container">
      <div class="section-head">
        <p class="kicker">How enrolment works</p>
        <h2>From enquiry to your first module</h2>
      </div>
      <ol class="crs-steps">
        <li><span>1</span><h3>Choose a course</h3><p>Find a course above, or tell us your goals and we'll suggest a subject and level.</p></li>
        <li><span>2</span><h3>We check your eligibility</h3><p>Send your current qualifications and experience. We confirm the entry requirements, length and fees.</p></li>
        <li><span>3</span><h3>Enrol and start online</h3><p>Once you're happy, we help you enrol. You study from home and work through the course at your own pace.</p></li>
      </ol>
      <div class="crs-cta">
        <div>
          <h2>Not sure which level fits you?</h2>
          <p>Send us your qualifications and work experience. We'll suggest the right level before you spend anything.</p>
        </div>
        <a href="/contact?service=courses" class="btn btn--primary">Ask about a course</a>
      </div>
    </div>
  </section>
</main>
<?php include APP . '/views/partials/footer.php'; ?>
