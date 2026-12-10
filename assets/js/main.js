// Mobile navigation, header shadow, scroll reveal, back-to-top, contact form handling, footer year
(function () {
  var toggle = document.querySelector('.nav-toggle');
  var nav = document.querySelector('.nav');
  if (toggle && nav) {
    toggle.addEventListener('click', function () {
      var open = nav.classList.toggle('open');
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  }

  var header = document.querySelector('.header');
  var toTop = document.querySelector('.to-top');
  function onScroll() {
    var y = window.scrollY;
    if (header) header.classList.toggle('scrolled', y > 10);
    if (toTop) toTop.classList.toggle('show', y > 600);
  }
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();
  if (toTop) toTop.addEventListener('click', function () { window.scrollTo({ top: 0, behavior: 'smooth' }); });

  var els = document.querySelectorAll('.reveal, .wipe');
  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) {
        if (e.isIntersecting) { e.target.classList.add('visible'); io.unobserve(e.target); }
      });
    }, { threshold: 0.12 });
    els.forEach(function (el) { io.observe(el); });
  } else {
    els.forEach(function (el) { el.classList.add('visible'); });
  }

  // Pre-select service from ?service= query on contact page
  var select = document.getElementById('service');
  if (select) {
    var s = new URLSearchParams(location.search).get('service');
    if (s) {
      Array.prototype.forEach.call(select.options, function (o) { if (o.value === s) select.value = s; });
    }
  }

  // Contact form: sends to /api/contact, which saves the enquiry (Admin > Enquiries)
  var form = document.getElementById('contact-form');
  if (form) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      if (!form.checkValidity()) { form.reportValidity(); return; }
      var msg = document.getElementById('form-msg');
      var btn = form.querySelector('[type=submit]');
      var data = {};
      new FormData(form).forEach(function (v, k) { data[k] = v; });
      data.source_page = location.pathname + location.search;
      btn.disabled = true; var label = btn.textContent; btn.textContent = 'Sending…';
      msg.classList.remove('show', 'form-msg--error');
      fetch('/api/contact', { method: 'POST', headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' }, body: JSON.stringify(data) })
        .then(function (r) { return r.json().catch(function () { return { ok: false }; }); })
        .then(function (res) {
          if (res.ok) {
            msg.textContent = 'Thank you. Your enquiry has been received and we\'ll be in touch shortly.';
            form.reset();
            if (window.gtag) window.gtag('event', 'generate_lead', { form: 'contact' });
          } else {
            msg.textContent = res.error || 'Sorry, something went wrong. Please try again or message us on WhatsApp.';
            msg.classList.add('form-msg--error');
          }
        })
        .catch(function () {
          msg.textContent = 'Sorry, we couldn\'t send your message. Please check your connection, or message us on WhatsApp.';
          msg.classList.add('form-msg--error');
        })
        .then(function () {
          msg.classList.add('show');
          btn.disabled = false; btn.textContent = label;
          msg.scrollIntoView({ behavior: 'smooth', block: 'center' });
        });
    });
  }

  // Services page: highlight the current service in the sticky sub-menu
  var subnav = document.querySelector('.svc-subnav');
  if (subnav && 'IntersectionObserver' in window) {
    var links = {};
    subnav.querySelectorAll('a').forEach(function (a) { links[a.getAttribute('href').slice(1)] = a; });
    var so = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) {
        if (!e.isIntersecting) return;
        Object.keys(links).forEach(function (k) { links[k].classList.remove('active'); });
        var a = links[e.target.id];
        if (a) {
          a.classList.add('active');
          var row = subnav.querySelector('.container');
          if (row.scrollWidth > row.clientWidth) {
            row.scrollTo({ left: a.offsetLeft - row.offsetLeft - 20, behavior: 'smooth' });
          }
        }
      });
    }, { rootMargin: '-45% 0px -50% 0px' });
    document.querySelectorAll('.svc-block, .sp-block').forEach(function (s) { so.observe(s); });
  }

  // Homepage hero: background video reel with crossfades
  var bg = document.querySelector('.hero__bg[data-scenes]');
  if (bg) {
    var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var scenes = JSON.parse(bg.getAttribute('data-scenes'));
    var vids = bg.querySelectorAll('.hero__video');
    var reel = document.querySelector('.hero__scenes');
    var btn = document.querySelector('.hero__vbtn');
    var conn = navigator.connection || {};
    var lite = conn.saveData || /(^|-)2g|3g/.test(conn.effectiveType || '');
    var cur = 0, active = 0, paused = false, fading = false;
    var FADE = 1.4;

    var bars = scenes.map(function (s, i) {
      var b = document.createElement('button');
      b.type = 'button'; b.className = 'hero__scene';
      b.innerHTML = '<span class="hero__scene-label">' + s.label + '</span><span class="hero__scene-bar"><i></i></span>';
      b.addEventListener('click', function () { if (i !== cur) go(i); });
      if (reel) reel.appendChild(b);
      return b;
    });
    function src(i) { return lite ? scenes[i].lite : scenes[i].src; }
    function mark() {
      bars.forEach(function (b, i) { b.classList.toggle('on', i === cur); b.classList.toggle('done', i < cur); });
    }
    function prime(v, i) { if (v.getAttribute('src') !== src(i)) { v.src = src(i); v.load(); } }

    function go(i) {
      var next = vids[1 - active], now = vids[active];
      fading = true;
      prime(next, i);
      next.currentTime = 0;
      var start = function () {
        var p = next.play(); if (p && p.catch) p.catch(function () {});
        next.classList.remove('on'); void next.offsetWidth; next.classList.add('on');
        now.classList.remove('on');
        active = 1 - active; cur = i; mark();
        setTimeout(function () { now.pause(); fading = false; prime(now, (cur + 1) % scenes.length); }, FADE * 1000);
      };
      if (next.readyState >= 3) start(); else next.addEventListener('canplay', start, { once: true });
    }

    if (!reduceMotion) {
      var first = vids[0];
      prime(first, 0);
      first.addEventListener('canplay', function () {
        first.classList.add('on'); mark();
        var p = first.play(); if (p && p.catch) p.catch(function () {});
        prime(vids[1], 1);
      }, { once: true });

      (function tick() {
        var v = vids[active];
        if (v.duration) {
          var fill = bars[cur].querySelector('i');
          fill.style.transform = 'scaleX(' + Math.min(v.currentTime / v.duration, 1) + ')';
          if (!fading && !paused && v.duration - v.currentTime < FADE) go((cur + 1) % scenes.length);
        }
        requestAnimationFrame(tick);
      })();

      if (btn) btn.addEventListener('click', function () {
        var v = vids[active];
        paused = !paused;
        if (paused) v.pause(); else v.play();
        btn.classList.toggle('paused', paused);
        btn.setAttribute('aria-label', paused ? 'Play background video' : 'Pause background video');
      });
      // Save battery: stop the video when the hero is off screen
      if ('IntersectionObserver' in window) {
        new IntersectionObserver(function (es) {
          var v = vids[active];
          if (es[0].isIntersecting) { if (!paused) v.play().catch(function () {}); } else v.pause();
        }).observe(bg);
      }
    }
  }

  // Homepage service explorer: tabs + auto-advance
  var sx = document.querySelector('.sx__wrap');
  if (sx) {
    var tabs = sx.querySelectorAll('.sx__tab'), panels = sx.querySelectorAll('.sx__panel');
    var idx = 0, timer = null, TIME = 7000, inView = false;
    var still = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    function show(i, user) {
      idx = i;
      tabs.forEach(function (t, k) { t.classList.toggle('on', k === i); t.setAttribute('aria-selected', k === i ? 'true' : 'false'); });
      panels.forEach(function (p, k) { p.classList.toggle('on', k === i); });
      var row = sx.querySelector('.sx__tabs');
      if (row.scrollWidth > row.clientWidth) row.scrollTo({ left: tabs[i].offsetLeft - row.offsetLeft - 16, behavior: 'smooth' });
      if (user) stopAuto(); else restart();
    }
    function restart() { clearTimeout(timer); if (!still && inView && !sx.classList.contains('paused')) timer = setTimeout(function () { show((idx + 1) % tabs.length); }, TIME); }
    function stopAuto() { clearTimeout(timer); sx.classList.add('paused'); }
    tabs.forEach(function (t, k) {
      t.addEventListener('click', function () { show(k, true); });
      t.addEventListener('mouseenter', function () { if (window.matchMedia('(hover: hover)').matches) show(k, true); });
    });
    sx.querySelector('.sx__stage').addEventListener('mouseenter', stopAuto);
    sx.addEventListener('mouseleave', function () {
      sx.classList.remove('paused');
      var b = tabs[idx]; b.classList.remove('on'); void b.offsetWidth; b.classList.add('on');
      restart();
    });
    if ('IntersectionObserver' in window) {
      new IntersectionObserver(function (es) {
        inView = es[0].isIntersecting;
        if (inView) { tabs[idx].classList.remove('on'); void tabs[idx].offsetWidth; tabs[idx].classList.add('on'); restart(); } else clearTimeout(timer);
      }, { threshold: .35 }).observe(sx);
    }
  }

  // Homepage services: swipe dots on phones
  var lg = document.querySelector('.luxs__grid'), ld = document.querySelector('.luxs__swipe');
  if (lg && ld) {
    var lc = lg.querySelectorAll('.lux');
    lc.forEach(function () { ld.appendChild(document.createElement('i')); });
    var dots = ld.querySelectorAll('i');
    var upd = function () {
      var mid = lg.scrollLeft + lg.clientWidth / 2, best = 0, bd = 1e9;
      lc.forEach(function (c, k) { var d = Math.abs(c.offsetLeft + c.offsetWidth / 2 - mid); if (d < bd) { bd = d; best = k; } });
      dots.forEach(function (d, k) { d.classList.toggle('on', k === best); });
    };
    lg.addEventListener('scroll', upd, { passive: true }); upd();
  }

  // Inner page video heroes
  document.querySelectorAll('.vhero__video').forEach(function (v) {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) { v.pause(); return; }
    var on = function () { v.classList.add('ready'); };
    if (v.readyState >= 3) on(); else v.addEventListener('canplay', on, { once: true });
    var p = v.play(); if (p && p.catch) p.catch(function () {});
    if ('IntersectionObserver' in window) new IntersectionObserver(function (es) {
      if (es[0].isIntersecting) v.play().catch(function () {}); else v.pause();
    }).observe(v);
  });

  var y = document.getElementById('year');
  if (y) y.textContent = new Date().getFullYear();
})();

// Courses page: search, subject and level filters (+ tap-to-open levels on phones)
(function () {
  var q = document.getElementById('crs-q');
  if (!q) return;
  var chips = document.querySelectorAll('.crs-chip--lvl');
  var subjChips = document.querySelectorAll('.crs-chip--subj');
  var subj = 'all';
  var groups = document.querySelectorAll('.crs-group');
  var empty = document.getElementById('crs-empty');
  var result = document.getElementById('crs-result');
  var phone = window.matchMedia('(max-width: 700px)');
  var level = 'all';

  function setOpen(g, open) {
    var head = g.querySelector('.crs-group__head');
    g.classList.toggle('is-open', open);
    g.classList.toggle('is-closed', !open);
    head.setAttribute('aria-expanded', open ? 'true' : 'false');
  }
  // Phones: each level is a tap-to-open section; desktop: everything open
  function layout() {
    Array.prototype.forEach.call(groups, function (g) {
      var head = g.querySelector('.crs-group__head');
      if (phone.matches) {
        head.setAttribute('role', 'button');
        head.setAttribute('tabindex', '0');
        setOpen(g, false);
      } else {
        head.removeAttribute('role'); head.removeAttribute('tabindex'); head.removeAttribute('aria-expanded');
        g.classList.remove('is-open', 'is-closed');
      }
    });
    apply();
  }
  Array.prototype.forEach.call(groups, function (g) {
    var head = g.querySelector('.crs-group__head');
    var t = document.createElement('span');
    t.className = 'crs-group__toggle';
    t.setAttribute('aria-hidden', 'true');
    head.appendChild(t);
    function toggle() { if (phone.matches) setOpen(g, !g.classList.contains('is-open')); }
    head.addEventListener('click', toggle);
    head.addEventListener('keydown', function (e) { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); toggle(); } });
  });

  function apply() {
    var term = q.value.trim().toLowerCase();
    var filtering = term !== '' || subj !== 'all' || level !== 'all';
    var shown = 0;
    Array.prototype.forEach.call(groups, function (g) {
      var okLevel = level === 'all' || g.getAttribute('data-level') === level;
      var count = 0;
      Array.prototype.forEach.call(g.querySelectorAll('.crs-item'), function (it) {
        var ok = okLevel && (subj === 'all' || it.getAttribute('data-subject') === subj) &&
          (!term || it.getAttribute('data-name').indexOf(term) !== -1);
        it.hidden = !ok;
        if (ok) count++;
      });
      g.hidden = count === 0;
      var c = g.querySelector('.crs-group__count');
      if (c) c.textContent = count + (count === 1 ? ' course' : ' courses');
      if (phone.matches && filtering && count) setOpen(g, true);
      shown += count;
    });
    empty.hidden = shown !== 0;
    if (result) result.innerHTML = 'Showing <b>' + shown + '</b> ' + (shown === 1 ? 'course' : 'courses');
  }
  Array.prototype.forEach.call(chips, function (c) {
    c.addEventListener('click', function () {
      Array.prototype.forEach.call(chips, function (x) { x.classList.remove('on'); x.setAttribute('aria-pressed', 'false'); });
      c.classList.add('on');
      c.setAttribute('aria-pressed', 'true');
      level = c.getAttribute('data-level');
      apply();
    });
  });
  q.addEventListener('input', apply);
  Array.prototype.forEach.call(subjChips, function (c) {
    c.addEventListener('click', function () {
      Array.prototype.forEach.call(subjChips, function (x) { x.classList.remove('on'); x.setAttribute('aria-pressed', 'false'); });
      c.classList.add('on');
      c.setAttribute('aria-pressed', 'true');
      subj = c.getAttribute('data-subject');
      apply();
    });
  });
  if (phone.addEventListener) phone.addEventListener('change', layout); else phone.addListener(layout);
  layout();
})();

// Contact page: "Ask about this course" fills in the message
(function () {
  var msg = document.getElementById('message');
  var course = new URLSearchParams(location.search).get('course');
  if (msg && course && !msg.value) msg.value = "I'm interested in the " + course.slice(0, 120) + '. ';
})();
