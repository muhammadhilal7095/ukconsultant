/* Admin interactions: editor, slugs, counters, Google preview, SEO tips, image picker, uploads, confirmations */
(function () {
  'use strict';
  var csrf = (document.querySelector('meta[name="csrf-token"]') || {}).content || '';
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };

  // Confirm before destructive actions
  $$('form[data-confirm]').forEach(function (f) {
    f.addEventListener('submit', function (e) { if (!confirm(f.getAttribute('data-confirm'))) e.preventDefault(); });
  });

  // Copy-to-clipboard buttons
  $$('[data-copy]').forEach(function (b) {
    b.addEventListener('click', function () {
      var url = location.origin + b.getAttribute('data-copy');
      (navigator.clipboard ? navigator.clipboard.writeText(url) : Promise.reject()).then(function () {
        var t = b.textContent; b.textContent = 'Copied!'; setTimeout(function () { b.textContent = t; }, 1400);
      }, function () { prompt('Copy this link:', url); });
    });
  });

  // Character counters
  $$('[data-count]').forEach(function (el) {
    var ideal = +el.getAttribute('data-count');
    var c = document.createElement('span'); c.className = 'ad-count'; el.insertAdjacentElement('afterend', c);
    var upd = function () {
      var n = el.value.length;
      c.textContent = n + ' / ' + ideal + ' characters';
      c.className = 'ad-count' + (n > ideal ? ' ad-count--over' : (n && n < ideal * 0.6 ? ' ad-count--warn' : ''));
    };
    el.addEventListener('input', upd); upd();
  });

  // Slug from title
  var slugify = function (s) {
    return s.toLowerCase().normalize('NFKD').replace(/[̀-ͯ]/g, '').replace(/&/g, ' and ').replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '').slice(0, 80);
  };
  var src = $('[data-slug-source]'), slug = $('[data-slug]');
  if (src && slug) {
    var touched = !!slug.value;
    slug.addEventListener('input', function () { touched = true; });
    src.addEventListener('input', function () { if (!touched) slug.value = slugify(src.value); updSerp(); });
    slug.addEventListener('change', function () { slug.value = slugify(slug.value); updSerp(); });
  }

  // Category "new" option
  var cat = $('[data-category]'), catNew = $('[data-category-new]');
  if (cat && catNew) cat.addEventListener('change', function () { catNew.hidden = cat.value !== '__new'; if (!catNew.hidden) catNew.focus(); });

  // Rich text editor (Quill)
  var quill = null;
  var qEl = $('[data-quill-for]');
  if (qEl && window.Quill) {
    quill = new Quill(qEl, {
      theme: 'snow',
      placeholder: 'Start writing… Use headings (H2, H3) to break the article into sections.',
      modules: {
        toolbar: {
          container: [[{ header: [2, 3, 4, false] }], ['bold', 'italic', 'underline', 'strike'], [{ list: 'ordered' }, { list: 'bullet' }], ['blockquote', 'link', 'image', 'video'], [{ align: [] }], ['clean']],
          handlers: { image: function () { openPicker(function (url, alt) { var r = quill.getSelection(true); quill.insertEmbed(r.index, 'image', url, 'user'); quill.setSelection(r.index + 1); }); } }
        }
      }
    });
    var hidden = $('input[name="' + qEl.getAttribute('data-quill-for') + '"]');
    var form = qEl.closest('form');
    form.addEventListener('submit', function () { hidden.value = quill.root.innerHTML === '<p><br></p>' ? '' : quill.root.innerHTML; });
    quill.on('text-change', debounce(updTips, 400));
  }

  // Google preview + SEO tips
  var serp = $('[data-serp]');
  function updSerp() {
    if (!serp) return;
    var t = $('[data-serp-src="title"]'), d = $('[data-serp-src="desc"]'), ex = $('textarea[name="excerpt"]') || $('input[name="subtitle"]');
    $('[data-serp-title]').textContent = (t && t.value) || (src && src.value) || 'Title';
    $('[data-serp-desc]').textContent = (d && d.value) || (ex && ex.value) || 'Add a meta description so Google shows a good summary.';
    var path = location.pathname.indexOf('/admin/posts') === 0 ? 'blog › ' : '';
    if (slug) $('[data-serp-url]').textContent = location.host + ' › ' + path + (slug.value || '…');
    updTips();
  }
  function updTips() {
    var box = $('[data-seo-tips]'); if (!box) return;
    var kw = (($('[data-keyword]') || {}).value || '').trim().toLowerCase();
    var title = (($('[data-serp-src="title"]') || {}).value || (src && src.value) || '').toLowerCase();
    var desc = (($('[data-serp-src="desc"]') || {}).value || '').toLowerCase();
    var text = quill ? quill.getText() : '';
    var words = text.split(/\s+/).filter(Boolean).length;
    var h2 = quill ? quill.root.querySelectorAll('h2').length : 0;
    var imgs = quill ? quill.root.querySelectorAll('img').length : 0;
    var links = quill ? quill.root.querySelectorAll('a').length : 0;
    var cover = ($('input[name="cover_image"]') || {}).value;
    var tips = [];
    if (kw) {
      tips.push([title.indexOf(kw) !== -1, 'Focus keyword appears in the SEO title']);
      tips.push([desc.indexOf(kw) !== -1, 'Focus keyword appears in the meta description']);
      tips.push([(slug && slug.value || '').indexOf(slugify(kw)) !== -1, 'Focus keyword appears in the web address']);
      tips.push([text.toLowerCase().slice(0, 600).indexOf(kw) !== -1, 'Focus keyword appears in the first paragraph']);
    } else tips.push([false, 'Add a focus keyword to get keyword tips']);
    tips.push([words >= 600, 'Article length: ' + words + ' words (aim for 600+)']);
    tips.push([h2 >= 2, 'Uses section headings (H2): ' + h2]);
    tips.push([links >= 1, 'Includes at least one link (to a service page or GOV.UK)']);
    tips.push([!!cover || imgs > 0, 'Has a cover image']);
    tips.push([desc.length >= 120 && desc.length <= 160, 'Meta description is 120–160 characters']);
    box.innerHTML = tips.map(function (t) { return '<li class="' + (t[0] ? 'ok' : '') + '">' + t[1] + '</li>'; }).join('');
  }
  $$('[data-serp-src], [data-keyword], textarea[name="excerpt"], input[name="subtitle"]').forEach(function (el) { el.addEventListener('input', updSerp); });
  if (serp) updSerp();

  // Cover preview
  var coverInput = $('[data-cover-input]'), coverPrev = $('[data-cover-preview]');
  function updCover() { if (coverInput && coverPrev) coverPrev.innerHTML = coverInput.value ? '<img src="' + coverInput.value.replace(/"/g, '') + '" alt="">' : '<span>No image</span>'; updTips(); }
  if (coverInput) coverInput.addEventListener('change', updCover);

  // Image picker modal
  var modal = $('#ad-picker'), pickCb = null;
  function openPicker(cb) {
    if (!modal) return;
    pickCb = cb; modal.hidden = false; loadGrid();
  }
  function closePicker() { if (modal) modal.hidden = true; pickCb = null; }
  function loadGrid() {
    var grid = $('[data-picker-grid]', modal);
    fetch('/admin/media.json', { credentials: 'same-origin' }).then(function (r) { return r.json(); }).then(function (items) {
      if (!items.length) { grid.innerHTML = '<p class="ad-muted">No images yet. Upload one above.</p>'; return; }
      grid.innerHTML = '';
      items.forEach(function (m) {
        var b = document.createElement('button'); b.type = 'button'; b.title = m.alt || m.filename;
        b.innerHTML = '<img src="' + m.url + '" alt="" loading="lazy">';
        b.addEventListener('click', function () { if (pickCb) pickCb(m.url, m.alt); closePicker(); });
        grid.appendChild(b);
      });
    });
  }
  if (modal) {
    $$('[data-close]', modal).forEach(function (b) { b.addEventListener('click', closePicker); });
    modal.addEventListener('click', function (e) { if (e.target === modal) closePicker(); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !modal.hidden) closePicker(); });
    var up = $('[data-picker-upload]', modal), status = $('[data-picker-status]', modal);
    up.addEventListener('change', function () {
      if (!up.files.length) return;
      status.textContent = 'Uploading…';
      uploadFiles(up.files).then(function (res) { status.textContent = res.files.length + ' uploaded'; up.value = ''; loadGrid(); })
        .catch(function () { status.textContent = 'Upload failed'; });
    });
  }
  $$('[data-pick-image]').forEach(function (b) {
    b.addEventListener('click', function () {
      var input = b.getAttribute('data-target') ? $('input[name="' + b.getAttribute('data-target') + '"]') : b.parentNode.querySelector('input');
      openPicker(function (url) { input.value = url; input.dispatchEvent(new Event('change')); });
    });
  });

  function uploadFiles(files) {
    var fd = new FormData();
    Array.prototype.forEach.call(files, function (f) { fd.append('files[]', f); });
    return fetch('/admin/media', { method: 'POST', body: fd, credentials: 'same-origin', headers: { 'x-csrf-token': csrf, 'Accept': 'application/json' } })
      .then(function (r) { if (!r.ok) throw new Error(); return r.json(); });
  }

  // Drag & drop uploads on the Media page
  var drop = $('[data-dropzone]');
  if (drop) {
    ['dragenter', 'dragover'].forEach(function (ev) { drop.addEventListener(ev, function (e) { e.preventDefault(); drop.classList.add('is-over'); }); });
    ['dragleave', 'drop'].forEach(function (ev) { drop.addEventListener(ev, function (e) { e.preventDefault(); drop.classList.remove('is-over'); }); });
    drop.addEventListener('drop', function (e) {
      if (!e.dataTransfer.files.length) return;
      drop.querySelector('p').textContent = 'Uploading…';
      uploadFiles(e.dataTransfer.files).then(function (r) { location.href = '/admin/media?msg=' + encodeURIComponent(r.files.length + ' file(s) uploaded'); })
        .catch(function () { location.href = '/admin/media?msg=' + encodeURIComponent('Upload failed'); });
    });
  }

  // Warn about unsaved changes in editors
  var editor = $('[data-editor]');
  if (editor) {
    var dirty = false;
    editor.addEventListener('input', function () { dirty = true; });
    if (quill) quill.on('text-change', function (d, o, source) { if (source === 'user') dirty = true; });
    editor.addEventListener('submit', function () { dirty = false; });
    window.addEventListener('beforeunload', function (e) { if (dirty) { e.preventDefault(); e.returnValue = ''; } });
  }

  function debounce(fn, ms) { var t; return function () { clearTimeout(t); t = setTimeout(fn, ms); }; }
})();

/* ===== Admin v2 interactions: menus, mobile sidebar, toasts, busy buttons ===== */
(function () {
  'use strict';
  var body = document.body;

  // Mobile sidebar
  var burger = document.querySelector('[data-burger]');
  var scrim = document.querySelector('[data-scrim]');
  function setNav(open) { body.classList.toggle('ad-open', open); if (burger) burger.setAttribute('aria-expanded', open ? 'true' : 'false'); }
  if (burger) burger.addEventListener('click', function () { setNav(!body.classList.contains('ad-open')); });
  if (scrim) scrim.addEventListener('click', function () { setNav(false); });

  // Dropdown menus
  var menus = Array.prototype.slice.call(document.querySelectorAll('[data-menu]'));
  function closeMenus(except) { menus.forEach(function (m) { if (m !== except) { m.classList.remove('open'); var b = m.querySelector('[data-menu-btn]'); if (b) b.setAttribute('aria-expanded', 'false'); } }); }
  menus.forEach(function (m) {
    var btn = m.querySelector('[data-menu-btn]');
    btn.addEventListener('click', function (e) {
      e.stopPropagation();
      var open = !m.classList.contains('open');
      closeMenus(m); m.classList.toggle('open', open); btn.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  });
  document.addEventListener('click', function (e) { if (!e.target.closest('[data-menu]')) closeMenus(); });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape') { closeMenus(); setNav(false); } });

  // Toasts
  var wrap = document.querySelector('[data-toasts]');
  function dismiss(t) { if (!t || t.classList.contains('out')) return; t.classList.add('out'); setTimeout(function () { t.remove(); }, 320); }
  function arm(t) {
    var b = t.querySelector('button'); if (b) b.addEventListener('click', function () { dismiss(t); });
    setTimeout(function () { dismiss(t); }, t.classList.contains('ad-toast--error') ? 8000 : 4500);
  }
  if (wrap) Array.prototype.forEach.call(wrap.children, arm);
  window.adToast = function (text, isError) {
    if (!wrap) return;
    var t = document.createElement('div');
    t.className = 'ad-toast' + (isError ? ' ad-toast--error' : '');
    t.setAttribute('role', 'status');
    t.innerHTML = '<span class="ad-toast__icon">' + (isError ? '!' : '✓') + '</span><span></span><button type="button" aria-label="Dismiss">×</button>';
    t.children[1].textContent = text;
    wrap.appendChild(t); arm(t);
  };
  // Remove ?msg= from the address bar so a refresh doesn't show the toast again
  if (/[?&]msg=/.test(location.search) && history.replaceState) {
    var url = location.pathname + location.search.replace(/([?&])msg=[^&]*(&|$)/, function (m, a, b) { return b ? a : ''; }).replace(/[?&]$/, '') + location.hash;
    history.replaceState(null, '', url);
  }

  // Busy state on submit
  document.querySelectorAll('form[data-busy]').forEach(function (f) {
    f.addEventListener('submit', function () {
      if (f.checkValidity && !f.checkValidity()) return;
      var b = f.querySelector('button[type=submit], .ad-btn--primary[type=submit]');
      if (b) { b.classList.add('is-busy'); b.dataset.label = b.textContent; b.textContent = 'Saving…'; }
    });
  });
  // Restore buttons if the page is shown from the back/forward cache
  window.addEventListener('pageshow', function () {
    document.querySelectorAll('.is-busy').forEach(function (b) { b.classList.remove('is-busy'); if (b.dataset.label) b.textContent = b.dataset.label; });
  });
})();

/* ===== Dashboard area chart tooltip ===== */
(function () {
  document.querySelectorAll('.ch-area[data-chart]').forEach(function (el) {
    var pts; try { pts = JSON.parse(el.getAttribute('data-chart')); } catch (e) { return; }
    var cur = el.querySelector('.ch-cursor'), tip = el.querySelector('.ch-tip');
    var aL = el.getAttribute('data-a'), bL = el.getAttribute('data-b');
    function show(clientX) {
      var r = el.getBoundingClientRect(), xp = (clientX - r.left) / r.width * 100, best = 0;
      pts.forEach(function (p, i) { if (Math.abs(p.x - xp) < Math.abs(pts[best].x - xp)) best = i; });
      var p = pts[best];
      cur.hidden = false; tip.hidden = false;
      cur.style.left = p.x + '%';
      cur.querySelector('i').style.top = (p.y / 100 * r.height - 12 - 5) + 'px';
      var maxV = Math.max.apply(null, pts.map(function (q) { return Math.max(q.a, q.b); }).concat([1]));
      tip.innerHTML = '<b>' + p.l + '</b><span><em><i style="background:#3b5bdb"></i>' + aL + '</em>' + p.a + '</span><span><em><i style="background:#8b5cf6"></i>' + bL + '</em>' + p.b + '</span>';
      var left = p.x / 100 * r.width + 12;
      if (left + tip.offsetWidth > r.width) left = p.x / 100 * r.width - tip.offsetWidth - 12;
      tip.style.left = left + 'px';
    }
    el.addEventListener('mousemove', function (e) { show(e.clientX); });
    el.addEventListener('touchstart', function (e) { show(e.touches[0].clientX); }, { passive: true });
    el.addEventListener('mouseleave', function () { cur.hidden = true; tip.hidden = true; });
  });
})();
