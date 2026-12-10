/*
  Website chat: an on-page helper that answers common questions about this website's services.
  It runs entirely in the browser (no server, no AI API, no data sent anywhere).
  To change an answer, edit the INTENTS list below.
  To change the WhatsApp number, edit WHATSAPP below (international format, digits only).
*/
(function () {
  'use strict';

  var WHATSAPP = '447442507578';
  var EMAIL = 'support@platinumpathwayservices.co.uk';
  var STORE_KEY = 'mh-assistant-v2';

  var wa = function (text) { return 'https://wa.me/' + WHATSAPP + (text ? '?text=' + encodeURIComponent(text) : ''); };
  var A = {
    book: function (s, label) { return { label: label || 'Book a chat', href: '/contact?service=' + s, primary: true }; },
    details: function (id, label) { var P = { study: 'uk-university-admissions', scholarships: 'fully-funded-programmes', employment: 'skilled-worker-jobs', career: 'career-coaching', business: 'business-consultation', innovator: 'innovator-founder-visa', 'global-talent': 'global-talent-visa', immigration: 'uk-immigration-routes', research: 'research-and-publication' }; return { label: label || 'More about this', href: P[id] ? '/services/' + P[id] : '/services#' + id }; },
    whatsapp: function (t, label) { return { label: label || 'Message us on WhatsApp', href: wa(t), ext: true, wa: true }; },
    page: function (label, href) { return { label: label, href: href }; }
  };

  // Each intent: keywords (any match scores), answer (HTML), actions, follow-up chips
  var INTENTS = [
    { id: 'greet', words: ['hi', 'hello', 'hey', 'salam', 'assalam', 'aoa', 'good morning', 'good evening', 'hola'],
      answer: ['Hi there, good to hear from you! Are you thinking of studying, working or starting a business in the UK?', 'Hello! What are you planning in the UK? Tell me a bit and I\'ll point you in the right direction.'],
      chips: ['I want to study', 'I\'m looking for a job', 'I want to start a business', 'What does it cost?'] },

    { id: 'study', words: ['study', 'student', 'university', 'uni', 'college', 'course', 'admission', 'masters', 'master', 'bachelor', 'degree', 'cas', 'ucas', 'phd', 'parhai', 'parhna', 'tuition'],
      answer: 'Great, that\'s one of the things we help with most. We\'ll help you pick universities and courses that actually suit you (not just the ones at the top of the rankings), get your personal statement into shape, and sort out the CAS and visa paperwork.<br><br>Most students leave with a proper shortlist, a much stronger statement and a clear list of documents to gather.',
      actions: [A.book('study'), A.details('study')],
      chips: ['Any fully funded programmes?', 'Can I work after?', 'Do I need IELTS?'] },
    { id: 'research', words: ['research', 'phd', 'dba', 'thesis', 'dissertation', 'journal', 'publication', 'publish', 'paper', 'proposal', 'spss', 'conference', 'literature review', 'methodology'],
      answer: 'Yes, we mentor researchers. That covers PhD and DBA proposals, dissertations, research methods and data analysis, and getting a paper ready for a journal or conference. You do the research and the writing; we guide you and give feedback on your drafts.',
      actions: [A.book('research'), A.details('research')],
      chips: ['I want to study', 'What does it cost?'] },


    { id: 'scholarships', words: ['scholarship', 'scholarships', 'funding', 'funded', 'chevening', 'commonwealth', 'fully funded', 'bursary', 'grant', 'free study'],
      answer: 'Honestly, fully funded programmes are tough, and a lot of people apply to ones they were never eligible for. We go through Chevening, Commonwealth, GREAT and university awards with you, pick the ones you have a real shot at, and then work on the essays together.',
      actions: [A.book('scholarships'), A.details('scholarships')],
      chips: ['I want to study', 'What does it cost?'] },

    { id: 'employment', words: ['job', 'jobs', 'work', 'skilled worker', 'sponsor', 'sponsorship', 'sponsored', 'employment', 'employer', 'naukri', 'kaam', 'work visa', 'work permit', 'cos'],
      answer: 'Sure. Most sponsored jobs are won or lost before the interview, so that\'s where we start. We go through the official list of employers allowed to sponsor visas, find the ones hiring in your field, and rewrite your CV the way UK recruiters expect to see it. Then we practise interviews with you.<br><br>Just so you know, the employer always makes the final call, so nobody can honestly promise you a job.',
      actions: [A.book('employment'), A.details('employment')],
      chips: ['Help with my CV', 'I\'m a nurse or doctor', 'Can you guarantee a job?'] },

    { id: 'health', words: ['nurse', 'nursing', 'doctor', 'care worker', 'carer', 'nhs', 'health', 'healthcare', 'caregiver'],
      answer: 'Good news, there\'s a route for that. Eligible doctors, nurses and other health professionals can apply through the Health and Care Worker visa. We can help with your CV and finding approved employers. The requirements do change, so we always double-check the latest on GOV.UK with you.',
      actions: [A.book('employment'), A.page('Read about work routes', '/uk-opportunities#work')],
      chips: ['I\'m looking for a job', 'Can you guarantee a job?'] },

    { id: 'career', words: ['cv', 'resume', 'linkedin', 'interview', 'coaching', 'career', 'cover letter'],
      answer: 'Happy to help with that. In a one-to-one session we look at which roles you should be aiming for, rewrite your CV and LinkedIn so they work for UK recruiters, and practise the kind of questions UK interviewers like to ask.<br><br>There are also some free tips on our resources page if you want a head start.',
      actions: [A.book('career'), A.page('Free CV tips', '/career-resources#tips')],
      chips: ['I\'m looking for a job', 'What does it cost?'] },

    { id: 'business', words: ['business', 'company', 'set up', 'setup', 'register', 'companies house', 'invest', 'investor', 'karobar', 'llc', 'ltd', 'limited company', 'expand'],
      answer: 'Nice. Whether you\'re opening a new UK company, moving an existing one or expanding here, we help with the groundwork: which structure makes sense, what registering involves, and a business plan that holds up when a bank or investor reads it.<br><br>One thing people often don\'t realise: owning a UK company doesn\'t by itself give you the right to live or work here.',
      actions: [A.book('business'), A.details('business')],
      chips: ['Tell me about the founder visa', 'What does it cost?'] },

    { id: 'innovator', words: ['innovator', 'founder', 'endorsement', 'endorsing', 'startup visa', 'start up visa', 'start-up'],
      answer: 'The Innovator Founder visa needs an approved body to agree your idea is innovative, viable and scalable. A lot of ideas don\'t get through, so it\'s worth finding out early. We\'ll give you an honest opinion first, and if it\'s strong enough, help you build the business plan.',
      actions: [A.book('innovator'), A.details('innovator')],
      chips: ['I want to start a business', 'What about Global Talent?'] },

    { id: 'talent', words: ['global talent', 'talent', 'researcher', 'research', 'academic', 'scientist', 'artist', 'tech nation', 'exceptional', 'digital technology'],
      answer: 'Global Talent is for people who are already recognised in research, the arts or digital tech, or clearly heading that way. It really comes down to evidence. We\'ll look at what you have, tell you straight whether it\'s enough, and help you put it together properly.',
      actions: [A.book('global-talent'), A.details('global-talent')],
      chips: ['Tell me about the founder visa', 'Not sure where to start'] },

    { id: 'graduate', words: ['graduate route', 'graduate visa', 'psw', 'post study', 'post-study', 'after study', 'after degree', 'work after'],
      answer: 'Yes, usually. The Graduate route lets eligible students stay and work for a while after finishing a UK degree, without needing a job offer. The rules have been under review recently, so check the latest on GOV.UK. We often help people plan the study and the job search together.',
      actions: [A.book('study'), { label: 'GOV.UK Graduate visa', href: 'https://www.gov.uk/graduate-visa', ext: true }],
      chips: ['I want to study', 'I\'m looking for a job'] },

    { id: 'immigration', words: ['visa', 'immigration', 'route', 'ilr', 'settle', 'settlement', 'family visa', 'spouse', 'dependant', 'dependent', 'visit visa', 'pr', 'residence'],
      answer: 'We can go through which routes might fit your situation and help get your documents in order. Formal immigration advice is regulated in the UK, so that part only ever comes from an authorised adviser, and we\'ll always be clear about which kind of help you\'re getting.',
      actions: [A.book('immigration'), A.page('Compare UK routes', '/uk-opportunities')],
      chips: ['Are you regulated?', 'Not sure where to start'] },

    { id: 'english', words: ['ielts', 'english test', 'english', 'pte', 'toefl', 'language test', 'oet'],
      answer: 'Most study and work routes need some proof of English, but the level depends on the route and the course or job. We\'ll include it in your document checklist so nothing gets missed. For the exact score you need, GOV.UK has the rules for each route.',
      actions: [A.book('general', 'Ask about my case'), A.page('Documents checklist', '/career-resources#tips')],
      chips: ['I want to study', 'I\'m looking for a job'] },

    { id: 'price', words: ['price', 'prices', 'fee', 'fees', 'cost', 'costs', 'charge', 'charges', 'how much', 'kitna', 'kitne', 'paisa', 'paise', 'rate', 'package', 'payment'],
      answer: 'It depends on the service and how much help you need, so there isn\'t one fixed price. Send us a couple of lines about your situation and we\'ll tell you the cost upfront, before you commit to anything.',
      actions: [A.whatsapp('Hi, I would like to know your fees for ', 'Ask on WhatsApp'), A.book('general', 'Get a quote')],
      chips: ['How does it work?', 'Not sure where to start'] },

    { id: 'guarantee', words: ['guarantee', 'guaranteed', '100%', 'sure', 'confirm visa', 'surety', 'promise', 'success rate', 'refund'],
      answer: 'I\'ll be straight with you: no, and be careful of anyone who says they can. Visas, jobs, admissions and fully funded places are decided by the Home Office, employers, universities and funding bodies. What we can do is tell you honestly whether you have a real chance, and help make your application as strong as it can be.',
      actions: [A.page('How we work', '/about')],
      chips: ['Are you regulated?', 'How does it work?'] },

    { id: 'regulated', words: ['regulated', 'licensed', 'license', 'licence', 'iaa', 'oisc', 'authorised', 'authorized', 'legit', 'legal', 'genuine', 'trust', 'fake', 'scam'],
      answer: 'Good question to ask. General guidance, career coaching and help with applications are separate from regulated immigration advice, which in the UK can only come from an authorised adviser. You can check any adviser yourself on the official GOV.UK register.',
      actions: [{ label: 'Check an adviser on GOV.UK', href: 'https://www.gov.uk/find-an-immigration-adviser', ext: true }],
      chips: ['Can you guarantee a visa?', 'How can I contact you?'] },

    { id: 'consult', words: ['consultation', 'consult', 'book', 'booking', 'appointment', 'meeting', 'meet', 'call', 'online', 'video', 'how does it work', 'process', 'steps', 'start', 'begin'],
      answer: 'It\'s pretty simple. You send us a message with a few lines about your background (a CV is perfect). We have a call about your qualifications, work history, budget and timeline. Then you get a written plan: which route, which documents, roughly how long. After that we help you prepare whatever your application needs.<br><br>Calls can be on video, WhatsApp or in person.',
      actions: [A.book('general', 'Book a chat'), A.whatsapp('Hi, I would like to book a consultation.')],
      chips: ['What does it cost?', 'How can I contact you?'] },

    { id: 'which', words: ['which service', 'not sure', 'confused', 'help me choose', 'what should i', 'which one', 'recommend', 'suggest', 'best option', 'which visa', 'best visa', 'best for me', 'which visa fits', 'where to start'],
      answer: 'No problem, lots of people aren\'t sure at first. Roughly:<br>• Students usually start with <b>studying in the UK</b> or <b>fully funded programmes</b><br>• Skilled professionals with <b>Skilled Worker jobs</b><br>• Founders with the <b>Innovator Founder visa</b><br>• People recognised in research, arts or tech with <b>Global Talent</b><br>• Business owners with a <b>business consultation</b><br><br>If you\'re still unsure, book a general chat and we\'ll work it out together.',
      actions: [A.book('general', 'Book a general chat'), A.page('See all services', '/services')],
      chips: ['I want to study', 'I\'m looking for a job', 'I want to start a business'] },

    { id: 'contact', words: ['contact', 'phone', 'number', 'email', 'mail', 'address', 'office', 'location', 'where are you', 'whatsapp', 'reach', 'call you'],
      answer: 'You can email us at <a href="mailto:' + EMAIL + '">' + EMAIL + '</a> or call or WhatsApp on +44 7442 507578. We\'re around Monday to Friday, 9:00 to 18:00. WhatsApp is usually the quickest.',
      actions: [A.whatsapp('Hi, I have a question about '), A.page('Contact form', '/contact')],
      chips: ['How does it work?', 'What does it cost?'] },

    { id: 'hours', words: ['hours', 'timing', 'timings', 'open', 'opening', 'closed', 'weekend', 'saturday', 'sunday', 'what time'],
      answer: 'We\'re around Monday to Friday, 9:00 to 18:00. Feel free to message any time though, and we\'ll get back to you during working hours.',
      actions: [A.whatsapp(), A.page('Contact form', '/contact')],
      chips: ['How can I contact you?'] },

    { id: 'countries', words: ['canada', 'australia', 'usa', 'america', 'dubai', 'uae', 'europe', 'germany', 'new zealand', 'ireland', 'schengen'],
      answer: 'Sorry, we only work on the UK. Doing one country properly is enough work on its own, so we don\'t advise on Canada, Australia, the US, Dubai or Europe. If the UK is on your list too, we\'d be glad to help with that.',
      actions: [A.page('Why only the UK?', '/#intro')],
      chips: ['I want to study', 'I\'m looking for a job', 'Not sure where to start'] },

    { id: 'thanks', words: ['thanks', 'thank you', 'thx', 'shukria', 'shukriya', 'great', 'ok thanks', 'perfect', 'jazakallah'],
      answer: ['You\'re welcome! Whenever you\'re ready to talk about your own plans, just drop us a message.', 'Any time! If you want to go through your situation properly, book a chat or message us on WhatsApp.'],
      actions: [A.whatsapp(), A.book('general')] },

    { id: 'bye', words: ['bye', 'goodbye', 'see you', 'allah hafiz', 'khuda hafiz'],
      answer: 'Take care, and good luck with your UK plans!' }
  ];

  // Chip text → intent id (so chips always land on the right answer)
  var CHIP_MAP = {
    'i want to study': 'study', 'i\'m looking for a job': 'employment', 'i want to start a business': 'business', 'what does it cost?': 'price',
    'any fully funded programmes?': 'scholarships', 'can i work after?': 'graduate', 'do i need ielts?': 'english', 'help with my cv': 'career',
    'i\'m a nurse or doctor': 'health', 'can you guarantee a job?': 'guarantee', 'can you guarantee a visa?': 'guarantee',
    'tell me about the founder visa': 'innovator', 'what about global talent?': 'talent', 'not sure where to start': 'which',
    'are you regulated?': 'regulated', 'how does it work?': 'consult', 'how can i contact you?': 'contact'
  };

  var FALLBACK = {
    answer: ['Hmm, I\'m not sure I can answer that one properly here. The team can help you directly though, just send a quick message.', 'That\'s a bit outside what I can answer here. Drop the team a message and they\'ll get back to you.'],
    actions: [A.whatsapp('Hi, I have a question: '), A.page('Send a message', '/contact')],
    chips: ['Not sure where to start', 'What does it cost?', 'How can I contact you?']
  };

  function norm(s) { return (' ' + s.toLowerCase().replace(/[^a-z0-9%+\s-]/g, ' ').replace(/\s+/g, ' ') + ' '); }
  function match(text) {
    var t = norm(text), key = text.trim().toLowerCase();
    if (CHIP_MAP[key]) return INTENTS.filter(function (i) { return i.id === CHIP_MAP[key]; })[0];
    var best = null, bestScore = 0;
    INTENTS.forEach(function (it) {
      var score = 0;
      it.words.forEach(function (w) {
        if (t.indexOf(' ' + w + ' ') !== -1) score += w.indexOf(' ') !== -1 ? 3 : 2;
        else if (w.length > 4 && t.indexOf(w) !== -1) score += 1;
      });
      // Specific services beat the general "visa"/"greet" buckets on ties
      if (score && (it.id === 'immigration' || it.id === 'greet' || it.id === 'consult')) score -= 0.5;
      if (score > bestScore) { bestScore = score; best = it; }
    });
    return best;
  }

  // ---------- UI ----------
  var ICON_CHAT = '<svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/><path d="M8 9h8M8 13h5"/></svg>';
  var ICON_X = '<svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round"><path d="M18 6L6 18M6 6l12 12"/></svg>';
  var ICON_SEND = '<svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 2L11 13"/><path d="M22 2l-7 20-4-9-9-4 20-7z"/></svg>';
  var ICON_RESET = '<svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12a9 9 0 1 0 3-6.7L3 8"/><path d="M3 3v5h5"/></svg>';

  var root = document.createElement('div');
  root.className = 'mha';
  root.innerHTML =
    '<button class="mha-launch" type="button" aria-label="Ask us a question" aria-expanded="false" aria-controls="mha-panel">' + ICON_CHAT + '<span class="mha-dot" aria-hidden="true"></span></button>' +
    '<div class="mha-tip" role="status">Got a question? <b>Ask here</b></div>' +
    '<section class="mha-panel" id="mha-panel" role="dialog" aria-label="Chat with Platinum Pathway Services" aria-hidden="true">' +
      '<header class="mha-head"><span class="mha-av"><img src="/assets/img/logo-mark-white.png" alt="" style="width:78%;height:auto"></span><div><strong>Platinum Pathway Services</strong><small><i></i>Quick answers about our services</small></div>' +
      '<button class="mha-icon mha-reset" type="button" aria-label="Start over" title="Start over">' + ICON_RESET + '</button>' +
      '<button class="mha-icon mha-close" type="button" aria-label="Close">' + ICON_X + '</button></header>' +
      '<div class="mha-body" aria-live="polite"></div>' +
      '<div class="mha-chips"></div>' +
      '<form class="mha-form"><input type="text" placeholder="Type a message…" aria-label="Your question" maxlength="300" autocomplete="off"><button type="submit" aria-label="Send">' + ICON_SEND + '</button></form>' +
      '<p class="mha-note">Quick answers from our website, not advice on your case. <a href="' + wa() + '" target="_blank" rel="noopener">Chat with the team</a></p>' +
    '</section>';
  document.body.appendChild(root);

  var launch = root.querySelector('.mha-launch'), panel = root.querySelector('.mha-panel'), body = root.querySelector('.mha-body');
  var chipsEl = root.querySelector('.mha-chips'), form = root.querySelector('.mha-form'), input = form.querySelector('input');
  var tip = root.querySelector('.mha-tip');
  var history = [];

  function save() { try { sessionStorage.setItem(STORE_KEY, JSON.stringify(history.slice(-40))); } catch (e) {} }
  function load() { try { return JSON.parse(sessionStorage.getItem(STORE_KEY) || '[]'); } catch (e) { return []; } }

  function actionsHTML(actions) {
    if (!actions || !actions.length) return '';
    return '<div class="mha-acts">' + actions.map(function (a) {
      return '<a class="mha-act' + (a.primary ? ' mha-act--primary' : '') + (a.wa ? ' mha-act--wa' : '') + '" href="' + a.href + '"' + (a.ext ? ' target="_blank" rel="noopener"' : '') + '>' + a.label + '</a>';
    }).join('') + '</div>';
  }
  function escapeHTML(s) { return s.replace(/[&<>"']/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]; }); }

  function render(msg, animate) {
    var el = document.createElement('div');
    el.className = 'mha-msg mha-msg--' + msg.from + (animate ? ' mha-in' : '');
    el.innerHTML = msg.from === 'bot' ? '<div class="mha-bubble">' + msg.html + '</div>' + actionsHTML(msg.actions) : '<div class="mha-bubble">' + escapeHTML(msg.text) + '</div>';
    body.appendChild(el);
    body.scrollTop = body.scrollHeight;
  }
  function setChips(list) {
    chipsEl.innerHTML = '';
    (list || []).forEach(function (c) {
      var b = document.createElement('button'); b.type = 'button'; b.className = 'mha-chip'; b.textContent = c;
      b.addEventListener('click', function () { ask(c); });
      chipsEl.appendChild(b);
    });
  }
  function bot(intent) {
    var typing = document.createElement('div');
    typing.className = 'mha-msg mha-msg--bot mha-in';
    typing.innerHTML = '<div class="mha-bubble mha-typing"><span></span><span></span><span></span></div>';
    body.appendChild(typing); body.scrollTop = body.scrollHeight;
    setChips([]);
    setTimeout(function () {
      typing.remove();
      var ans = Array.isArray(intent.answer) ? intent.answer[Math.floor(Math.random() * intent.answer.length)] : intent.answer;
      var msg = { from: 'bot', html: ans, actions: intent.actions, chips: intent.chips };
      history.push(msg); save(); render(msg, true); setChips(intent.chips || FALLBACK.chips);
    }, 700 + Math.random() * 500 + Math.min(String(intent.answer).length, 500));
  }
  function ask(text) {
    text = text.trim(); if (!text) return;
    var msg = { from: 'user', text: text };
    history.push(msg); save(); render(msg, true);
    bot(match(text) || FALLBACK);
  }

  function greet() {
    var msg = { from: 'bot', html: 'Hi there, thanks for stopping by! 👋<br><br>Are you thinking of studying, working or starting a business in the UK? Ask me anything about how we can help.', chips: ['I want to study', 'I\'m looking for a job', 'I want to start a business', 'Not sure where to start', 'What does it cost?'] };
    history.push(msg); save(); render(msg, true); setChips(msg.chips);
  }
  function restore() {
    history = load();
    if (!history.length) { greet(); return; }
    history.forEach(function (m) { render(m, false); });
    var last = history[history.length - 1];
    setChips(last.from === 'bot' ? (last.chips || FALLBACK.chips) : FALLBACK.chips);
  }

  var started = false;
  function open() {
    if (!started) { started = true; restore(); }
    root.classList.add('mha--open'); tip.classList.remove('show');
    panel.setAttribute('aria-hidden', 'false'); launch.setAttribute('aria-expanded', 'true');
    try { sessionStorage.setItem(STORE_KEY + '-tip', '1'); } catch (e) {}
    if (window.matchMedia('(min-width: 601px)').matches) setTimeout(function () { input.focus(); }, 250);
  }
  function close() {
    root.classList.remove('mha--open');
    panel.setAttribute('aria-hidden', 'true'); launch.setAttribute('aria-expanded', 'false');
    launch.focus();
  }
  launch.addEventListener('click', function () { root.classList.contains('mha--open') ? close() : open(); });
  tip.addEventListener('click', open);
  root.querySelector('.mha-close').addEventListener('click', close);
  root.querySelector('.mha-reset').addEventListener('click', function () {
    history = []; save(); body.innerHTML = ''; greet(); input.focus();
  });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && root.classList.contains('mha--open')) close(); });
  form.addEventListener('submit', function (e) { e.preventDefault(); var v = input.value; input.value = ''; ask(v); });

  // Gentle prompt once per visit
  var seenTip = false;
  try { seenTip = sessionStorage.getItem(STORE_KEY + '-tip') === '1'; } catch (e) {}
  if (!seenTip) setTimeout(function () { if (!root.classList.contains('mha--open')) tip.classList.add('show'); }, 5000);
  setTimeout(function () { tip.classList.remove('show'); }, 16000);
})();
