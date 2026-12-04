<?php
declare(strict_types=1);
require_once APP . '/analytics.php';
require_once APP . '/seoscore.php';
require_once APP . '/charts.php';
require_once APP . '/mailer.php';

session_begin();
header('X-Robots-Tag: noindex, nofollow');
header('Cache-Control: no-store');

$sub = substr($path, strlen('/admin')) ?: '/';
$ADMIN = ['msg' => get('msg'), 'path' => $sub];

function admin_render(string $view, array $vars = [], int $status = 200): never {
  global $ADMIN;
  $vars += $ADMIN;
  $vars['newLeadCount'] = (int) val("SELECT COUNT(*) FROM leads WHERE status = 'new'");
  render('admin/' . $view, $vars, $status);
}
function admin_404(): never { http_response_code(404); admin_render('missing', [], 404); }

// ---------- Login ----------
if ($sub === '/login') {
  if ($method === 'POST') {
    $next = post('next');
    if (rate_limited('login', 10, 15 * 60)) render('admin/login', ['error' => 'Too many attempts. Please wait 15 minutes and try again.', 'next' => ''], 429);
    $email = strtolower(post('email'));
    $user = row('SELECT * FROM users WHERE email = ?', [$email]);
    if (!$user || !check_password((string) ($_POST['password'] ?? ''), $user['password_hash'])) {
      render('admin/login', ['error' => 'That email and password don\'t match.', 'next' => $next], 401);
    }
    login_user((int) $user['id']);
    log_activity((int) $user['id'], 'login', $user['email']);
    redirect(str_starts_with($next, '/admin') ? $next : '/admin');
  }
  if (current_user()) redirect('/admin');
  render('admin/login', ['error' => '', 'next' => get('next')]);
}

// Everything below needs a signed-in user
$me = current_user();
if (!$me) {
  if (str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json')) json_out(['error' => 'Not signed in'], 401);
  redirect('/admin/login?next=' . rawurlencode($_SERVER['REQUEST_URI'] ?? '/admin'));
}
if ($method === 'POST' && !csrf_valid()) {
  http_response_code(403);
  exit('Your session has expired. Please go back, refresh the page and try again.');
}

if ($sub === '/logout' && $method === 'POST') { logout_user(); redirect('/admin/login'); }

$seoFields = fn() => [
  'meta_title' => mb_substr(post('meta_title'), 0, 120), 'meta_description' => mb_substr(post('meta_description'), 0, 300),
  'og_image' => post('og_image'), 'canonical' => post('canonical'), 'noindex' => checkbox($_POST['noindex'] ?? ''),
];
// <input type="datetime-local"> gives "YYYY-MM-DDTHH:MM" (treated as UTC)
$toDbDate = function (string $v): ?string {
  return preg_match('/^(\d{4}-\d{2}-\d{2})T(\d{2}:\d{2})/', $v, $m) ? $m[1] . ' ' . $m[2] . ':00' : null;
};
$id = 0;
if (preg_match('#^/(posts|pages|leads|media|redirects|users)/(\d+)(/delete)?$#', $sub, $mm)) $id = (int) $mm[2];

// ---------- Dashboard ----------
if ($sub === '/' && $method === 'GET') {
  $n = fn(string $sql) => (int) val($sql);
  $stats = [
    'published' => $n("SELECT COUNT(*) FROM posts WHERE status = 'published'"),
    'drafts' => $n("SELECT COUNT(*) FROM posts WHERE status != 'published'"),
    'pages' => $n('SELECT COUNT(*) FROM pages'),
    'newLeads' => $n("SELECT COUNT(*) FROM leads WHERE status = 'new'"),
    'leadsTotal' => $n('SELECT COUNT(*) FROM leads'),
    'leads14' => $n('SELECT COUNT(*) FROM leads WHERE created_at >= UTC_TIMESTAMP() - INTERVAL 14 DAY'),
    'leadsPrev14' => $n('SELECT COUNT(*) FROM leads WHERE created_at >= UTC_TIMESTAMP() - INTERVAL 28 DAY AND created_at < UTC_TIMESTAMP() - INTERVAL 14 DAY'),
  ];
  $byDay = [];
  foreach (rows('SELECT DATE(created_at) d, COUNT(*) n FROM leads WHERE created_at >= UTC_DATE() - INTERVAL 13 DAY GROUP BY DATE(created_at)') as $r) $byDay[(string) $r['d']] = (int) $r['n'];
  $days = [];
  for ($i = 13; $i >= 0; $i--) { $d = gmdate('Y-m-d', time() - $i * 86400); $days[] = ['d' => $d, 'n' => $byDay[$d] ?? 0]; }
  $byStatus = [];
  foreach (rows('SELECT status, COUNT(*) n FROM leads GROUP BY status') as $r) $byStatus[$r['status']] = (int) $r['n'];
  $S = seo_summary();
  $scoreOf = [];
  foreach ($S['built'] as $b) $scoreOf[$b['path']] = $b['score'];
  foreach ($S['pages'] as $p) $scoreOf['/' . $p['slug']] = $p['score'];
  $postScore = [];
  foreach ($S['posts'] as $p) $postScore[(int) $p['id']] = $p['score'];
  admin_render('dashboard', [
    'stats' => $stats, 'days' => $days, 'byStatus' => $byStatus,
    'recentLeads' => rows('SELECT * FROM leads ORDER BY created_at DESC LIMIT 6'),
    'recentPosts' => rows('SELECT id, title, status, updated_at, slug FROM posts ORDER BY updated_at DESC LIMIT 5'),
    'traffic' => analytics_report(14), 'views30' => views_by_path(30),
    'sitePages' => rows('SELECT path, label, title, description, noindex FROM seo_pages ORDER BY sort'),
    'customPages' => rows('SELECT id, title, slug, status FROM pages ORDER BY updated_at DESC'),
    'S' => $S, 'scoreOf' => $scoreOf, 'postScore' => $postScore, 'tips' => array_slice(seo_suggestions(), 0, 5),
  ]);
}

// ---------- Posts ----------
$postForm = function (array $post, array $errors = []) {
  $cats = array_column(rows("SELECT DISTINCT category FROM posts WHERE category != '' ORDER BY category"), 'category');
  admin_render('post-form', ['post' => $post, 'errors' => $errors, 'categories' => $cats]);
};
if ($sub === '/posts' && $method === 'GET') {
  $status = get('status'); $qq = get('q');
  $where = []; $args = [];
  if ($status !== '') { $where[] = 'status = ?'; $args[] = $status; }
  if ($qq !== '') { $where[] = '(title LIKE ? OR tags LIKE ? OR category LIKE ?)'; $l = '%' . addcslashes($qq, '%_\\') . '%'; array_push($args, $l, $l, $l); }
  $posts = rows('SELECT * FROM posts ' . ($where ? 'WHERE ' . implode(' AND ', $where) : '') . ' ORDER BY COALESCE(published_at, updated_at) DESC', $args);
  foreach ($posts as &$p) $p['seo'] = score_post($p)['score'];
  unset($p);
  admin_render('posts', ['posts' => $posts, 'status' => $status, 'q' => $qq]);
}
if ($sub === '/posts/new' && $method === 'GET') $postForm(['id' => 0, 'status' => 'draft', 'author_name' => $me['name']]);
if (preg_match('#^/posts/\d+$#', $sub) && $method === 'GET') {
  $post = row('SELECT * FROM posts WHERE id = ?', [$id]);
  if (!$post) admin_404();
  $postForm($post);
}
if (($sub === '/posts' || preg_match('#^/posts/\d+$#', $sub)) && $method === 'POST') {
  $cat = post('category') === '__new' ? post('category_new') : post('category');
  $tags = implode(', ', array_filter(array_map('trim', explode(',', post('tags'))), 'strlen'));
  $data = [
    'title' => mb_substr(post('title'), 0, 200), 'excerpt' => mb_substr(post('excerpt'), 0, 400), 'content' => clean_html((string) ($_POST['content'] ?? '')),
    'cover_image' => post('cover_image'), 'cover_alt' => mb_substr(post('cover_alt'), 0, 200), 'category' => mb_substr($cat, 0, 60),
    'tags' => mb_substr($tags, 0, 300), 'status' => in_array(post('status'), ['draft', 'published'], true) ? post('status') : 'draft',
    'author_name' => mb_substr(post('author_name'), 0, 80), 'focus_keyword' => mb_substr(post('focus_keyword'), 0, 80), 'faq' => mb_substr(post('faq'), 0, 8000),
  ] + $seoFields();
  $errors = [];
  if ($data['title'] === '') $errors[] = 'Please add a title.';
  $data['slug'] = unique_slug('posts', post('slug') ?: $data['title'], $id);
  if ($data['excerpt'] === '' && $data['content'] !== '') $data['excerpt'] = truncate(strip_html($data['content']), 200);
  $data['published_at'] = $toDbDate(post('published_at'));
  if ($data['status'] === 'published' && !$data['published_at']) $data['published_at'] = now_db();
  if ($errors) $postForm(['id' => $id] + $data, $errors);
  $cols = array_keys($data);
  if ($id) {
    q('UPDATE posts SET ' . implode(', ', array_map(fn($c) => "$c = ?", $cols)) . ', updated_at = UTC_TIMESTAMP() WHERE id = ?', array_merge(array_values($data), [$id]));
    log_activity($me['id'], 'post.update', $data['title']);
  } else {
    q('INSERT INTO posts (' . implode(', ', $cols) . ', created_at, updated_at) VALUES (' . implode(', ', array_fill(0, count($cols), '?')) . ', UTC_TIMESTAMP(), UTC_TIMESTAMP())', array_values($data));
    $id = insert_id();
    log_activity($me['id'], 'post.create', $data['title']);
  }
  if ($data['status'] === 'published' && !$data['noindex']) ping_indexnow(['/blog/' . $data['slug'], '/blog', '/sitemap.xml']);
  back('/admin/posts/' . $id, $data['status'] === 'published' ? 'Saved and published' : 'Draft saved');
}
if (preg_match('#^/posts/\d+/delete$#', $sub) && $method === 'POST') {
  $p = row('SELECT title FROM posts WHERE id = ?', [$id]);
  q('DELETE FROM posts WHERE id = ?', [$id]);
  if ($p) log_activity($me['id'], 'post.delete', $p['title']);
  back('/admin/posts', 'Post deleted');
}

// ---------- Pages ----------
if ($sub === '/pages' && $method === 'GET') {
  $pages = rows('SELECT * FROM pages ORDER BY updated_at DESC');
  foreach ($pages as &$p) $p['seo'] = score_page($p)['score'];
  unset($p);
  $sitePages = rows('SELECT * FROM seo_pages ORDER BY sort');
  foreach ($sitePages as &$r) $r['seo'] = score_builtin($r)['score'];
  unset($r);
  admin_render('pages', ['pages' => $pages, 'sitePages' => $sitePages]);
}
// Built-in website pages (Home, About, Services…): edit their Google title, description and visibility
if ($sub === '/pages/site') {
  $row = row('SELECT * FROM seo_pages WHERE path = ?', [$method === 'POST' ? post('path') : get('path')]);
  if (!$row) admin_404();
  if ($method === 'POST') {
    q('UPDATE seo_pages SET title = ?, description = ?, og_image = ?, canonical = ?, noindex = ?, updated_at = UTC_TIMESTAMP() WHERE path = ?',
      [mb_substr(post('meta_title'), 0, 120), mb_substr(post('meta_description'), 0, 300), post('og_image'), post('canonical'), checkbox($_POST['noindex'] ?? ''), $row['path']]);
    log_activity($me['id'], 'seo.update', $row['path']);
    if (!checkbox($_POST['noindex'] ?? '')) ping_indexnow([$row['path']]);
    back('/admin/pages/site?path=' . rawurlencode($row['path']), $row['label'] . ' saved');
  }
  admin_render('site-page', ['row' => $row, 'siteUrl' => site_url()]);
}
$pageForm = fn(array $page, array $errors = []) => admin_render('page-form', ['page' => $page, 'errors' => $errors]);
if ($sub === '/pages/new' && $method === 'GET') $pageForm(['id' => 0, 'status' => 'draft']);
if (preg_match('#^/pages/\d+$#', $sub) && $method === 'GET') {
  $page = row('SELECT * FROM pages WHERE id = ?', [$id]);
  if (!$page) admin_404();
  $pageForm($page);
}
if (($sub === '/pages' || preg_match('#^/pages/\d+$#', $sub)) && $method === 'POST') {
  $data = [
    'title' => mb_substr(post('title'), 0, 200), 'subtitle' => mb_substr(post('subtitle'), 0, 300), 'content' => clean_html((string) ($_POST['content'] ?? '')),
    'hero_image' => post('hero_image'), 'status' => in_array(post('status'), ['draft', 'published'], true) ? post('status') : 'draft',
    'show_in_footer' => checkbox($_POST['show_in_footer'] ?? ''), 'faq' => mb_substr(post('faq'), 0, 8000),
  ] + $seoFields();
  $errors = [];
  if ($data['title'] === '') $errors[] = 'Please add a title.';
  $slug = slugify(post('slug') ?: $data['title']);
  if (in_array($slug, RESERVED, true)) $slug .= '-page';
  $data['slug'] = unique_slug('pages', $slug, $id);
  if ($errors) $pageForm(['id' => $id] + $data, $errors);
  $cols = array_keys($data);
  if ($id) {
    q('UPDATE pages SET ' . implode(', ', array_map(fn($c) => "$c = ?", $cols)) . ', updated_at = UTC_TIMESTAMP() WHERE id = ?', array_merge(array_values($data), [$id]));
    log_activity($me['id'], 'page.update', $data['title']);
  } else {
    q('INSERT INTO pages (' . implode(', ', $cols) . ', created_at, updated_at) VALUES (' . implode(', ', array_fill(0, count($cols), '?')) . ', UTC_TIMESTAMP(), UTC_TIMESTAMP())', array_values($data));
    $id = insert_id();
    log_activity($me['id'], 'page.create', $data['title']);
  }
  if ($data['status'] === 'published' && !$data['noindex']) ping_indexnow(['/' . $data['slug'], '/sitemap.xml']);
  back('/admin/pages/' . $id, 'Page saved');
}
if (preg_match('#^/pages/\d+/delete$#', $sub) && $method === 'POST') {
  q('DELETE FROM pages WHERE id = ?', [$id]);
  log_activity($me['id'], 'page.delete', (string) $id);
  back('/admin/pages', 'Page deleted');
}

// ---------- SEO for built-in pages ----------
if ($sub === '/seo') {
  if ($method === 'POST') {
    db()->beginTransaction();
    foreach (rows('SELECT path FROM seo_pages') as $r) {
      $k = bin2hex($r['path']);
      if (!isset($_POST['title_' . $k])) continue;
      q('UPDATE seo_pages SET title = ?, description = ?, og_image = ?, canonical = ?, noindex = ?, updated_at = UTC_TIMESTAMP() WHERE path = ?',
        [mb_substr(post('title_' . $k), 0, 120), mb_substr(post('desc_' . $k), 0, 300), post('og_' . $k), post('canon_' . $k), checkbox($_POST['noindex_' . $k] ?? ''), $r['path']]);
    }
    db()->commit();
    log_activity($me['id'], 'seo.update', '');
    back('/admin/seo', 'SEO settings saved');
  }
  admin_render('seo', ['rows' => rows('SELECT * FROM seo_pages ORDER BY sort'), 'siteUrl' => site_url()]);
}

// ---------- Enquiries (leads) ----------
if ($sub === '/leads' && $method === 'GET') {
  $status = get('status'); $qq = get('q');
  $where = []; $args = [];
  if ($status !== '') { $where[] = 'status = ?'; $args[] = $status; }
  if ($qq !== '') { $where[] = '(name LIKE ? OR email LIKE ? OR phone LIKE ? OR message LIKE ?)'; $l = '%' . addcslashes($qq, '%_\\') . '%'; array_push($args, $l, $l, $l, $l); }
  $counts = [];
  foreach (rows('SELECT status, COUNT(*) n FROM leads GROUP BY status') as $r) $counts[$r['status']] = (int) $r['n'];
  admin_render('leads', ['leads' => rows('SELECT * FROM leads ' . ($where ? 'WHERE ' . implode(' AND ', $where) : '') . ' ORDER BY created_at DESC LIMIT 500', $args),
    'status' => $status, 'q' => $qq, 'counts' => $counts]);
}
if ($sub === '/leads.csv') {
  $cols = ['id', 'created_at', 'status', 'name', 'email', 'phone', 'country', 'service', 'message', 'source_page', 'notes'];
  // Prefix cells that start with = + - @ so spreadsheets don't run them as formulas
  $cell = function ($v) { $t = (string) $v; if (preg_match('/^[=+\-@]/', $t)) $t = "'" . $t; return '"' . str_replace('"', '""', $t) . '"'; };
  $csv = "\xEF\xBB\xBF" . implode(',', $cols) . "\n";
  foreach (rows('SELECT ' . implode(', ', $cols) . ' FROM leads ORDER BY created_at DESC') as $r) $csv .= implode(',', array_map(fn($c) => $cell($r[$c]), $cols)) . "\n";
  header('Content-Disposition: attachment; filename="enquiries-' . gmdate('Y-m-d') . '.csv"');
  text_out($csv, 'text/csv; charset=utf-8');
}
if (preg_match('#^/leads/\d+$#', $sub)) {
  if ($method === 'POST') {
    $status = in_array(post('status'), ['new', 'read', 'contacted', 'won', 'closed'], true) ? post('status') : 'read';
    q('UPDATE leads SET status = ?, notes = ?, updated_at = UTC_TIMESTAMP() WHERE id = ?', [$status, mb_substr(post('notes'), 0, 5000), $id]);
    back('/admin/leads/' . $id, 'Enquiry updated');
  }
  $lead = row('SELECT * FROM leads WHERE id = ?', [$id]);
  if (!$lead) admin_404();
  if ($lead['status'] === 'new') { q("UPDATE leads SET status = 'read', updated_at = UTC_TIMESTAMP() WHERE id = ?", [$id]); $lead['status'] = 'read'; }
  admin_render('lead', ['lead' => $lead]);
}
if (preg_match('#^/leads/\d+/delete$#', $sub) && $method === 'POST') {
  q('DELETE FROM leads WHERE id = ?', [$id]);
  log_activity($me['id'], 'lead.delete', (string) $id);
  back('/admin/leads', 'Enquiry deleted');
}

// ---------- Media ----------
if ($sub === '/media' && $method === 'GET') admin_render('media', ['items' => rows('SELECT * FROM media ORDER BY created_at DESC')]);
if ($sub === '/media.json') {
  $items = rows("SELECT id, filename, alt, mime FROM media WHERE mime LIKE 'image/%' ORDER BY created_at DESC LIMIT 200");
  foreach ($items as &$m) $m['url'] = '/uploads/' . $m['filename'];
  json_out($items);
}
if ($sub === '/media' && $method === 'POST') {
  $ALLOWED = ['image/jpeg' => '.jpg', 'image/png' => '.png', 'image/webp' => '.webp', 'image/gif' => '.gif', 'image/avif' => '.avif', 'application/pdf' => '.pdf'];
  $wantsJson = str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json');
  if (!is_dir(UPLOAD_DIR)) @mkdir(UPLOAD_DIR, 0755, true);
  $f = $_FILES['files'] ?? null;
  $list = [];
  if ($f && is_array($f['name'])) { foreach ($f['name'] as $i => $nm) $list[] = ['name' => $nm, 'tmp' => $f['tmp_name'][$i], 'error' => $f['error'][$i], 'size' => $f['size'][$i]]; }
  elseif ($f) $list[] = ['name' => $f['name'], 'tmp' => $f['tmp_name'], 'error' => $f['error'], 'size' => $f['size']];
  $saved = [];
  $finfo = class_exists('finfo') ? new finfo(FILEINFO_MIME_TYPE) : null;
  foreach (array_slice($list, 0, 20) as $file) {
    if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > 10 * 1024 * 1024 || !is_uploaded_file($file['tmp'])) continue;
    $mime = $finfo ? (string) $finfo->file($file['tmp']) : (string) (mime_content_type($file['tmp']) ?: '');
    if (!isset($ALLOWED[$mime])) continue;
    $base = substr(slugify(pathinfo($file['name'], PATHINFO_FILENAME)), 0, 50);
    $filename = $base . '-' . bin2hex(random_bytes(4)) . $ALLOWED[$mime];
    if (!move_uploaded_file($file['tmp'], UPLOAD_DIR . '/' . $filename)) continue;
    @chmod(UPLOAD_DIR . '/' . $filename, 0644);
    $alt = post('alt') ?: preg_replace('/[-_]+/', ' ', pathinfo($file['name'], PATHINFO_FILENAME));
    q('INSERT INTO media (filename, original_name, mime, size, alt) VALUES (?, ?, ?, ?, ?)', [$filename, mb_substr($file['name'], 0, 200), $mime, (int) $file['size'], mb_substr($alt, 0, 200)]);
    $saved[] = ['url' => '/uploads/' . $filename, 'alt' => $alt];
  }
  if ($saved) log_activity($me['id'], 'media.upload', count($saved) . ' file(s)');
  if ($wantsJson) json_out(['files' => $saved]);
  back('/admin/media', $saved ? count($saved) . ' file(s) uploaded' : 'No supported files were uploaded (use JPG, PNG, WebP, GIF, AVIF or PDF up to 10 MB)');
}
if (preg_match('#^/media/\d+$#', $sub) && $method === 'POST') {
  q('UPDATE media SET alt = ? WHERE id = ?', [mb_substr(post('alt'), 0, 200), $id]);
  back('/admin/media', 'Alt text saved');
}
if (preg_match('#^/media/\d+/delete$#', $sub) && $method === 'POST') {
  $m = row('SELECT * FROM media WHERE id = ?', [$id]);
  if ($m) {
    @unlink(UPLOAD_DIR . '/' . basename($m['filename']));
    q('DELETE FROM media WHERE id = ?', [$id]);
    log_activity($me['id'], 'media.delete', $m['filename']);
  }
  back('/admin/media', 'File deleted');
}

// ---------- Redirects ----------
if ($sub === '/redirects' && $method === 'GET') admin_render('redirects', ['items' => rows('SELECT * FROM redirects ORDER BY created_at DESC'), 'prefill' => get('from')]);
if ($sub === '/redirects' && $method === 'POST') {
  $from = post('from_path'); $to = post('to_path');
  $code = post('code') === '302' ? 302 : 301;
  if (!str_starts_with($from, '/')) $from = '/' . $from;
  $from = rtrim($from, '/') ?: '/';
  if ($to === '') back('/admin/redirects', 'Please fill in both addresses');
  if (!preg_match('/^https?:\/\//', $to) && !str_starts_with($to, '/')) $to = '/' . $to;
  try { q('INSERT INTO redirects (from_path, to_path, code) VALUES (?, ?, ?)', [mb_substr($from, 0, 190), $to, $code]); }
  catch (PDOException $e) { back('/admin/redirects', 'A redirect from that address already exists'); }
  q('DELETE FROM not_found WHERE path = ?', [$from]);
  back('/admin/redirects', 'Redirect added');
}
if (preg_match('#^/redirects/\d+/delete$#', $sub) && $method === 'POST') {
  q('DELETE FROM redirects WHERE id = ?', [$id]);
  back('/admin/redirects', 'Redirect removed');
}

// ---------- Settings ----------
if ($sub === '/settings') {
  if ($method === 'POST') {
    $KEYS = ['site_name', 'site_url', 'default_og_image', 'contact_email', 'contact_phone', 'notify_email', 'gsc_verification', 'bing_verification', 'ga4_id', 'head_code', 'body_code', 'posts_per_page',
      'social_linkedin', 'social_facebook', 'social_instagram', 'social_youtube', 'social_x', 'social_tiktok', 'twitter_handle',
      'address_street', 'address_city', 'address_postcode', 'address_country', 'opening_hours', 'author_bio'];
    $out = [];
    foreach ($KEYS as $k) if (isset($_POST[$k]) && is_string($_POST[$k])) $out[$k] = trim($_POST[$k]);
    if (post('_checks') === '1') foreach (['force_canonical_host', 'indexnow_enabled'] as $k) $out[$k] = checkbox($_POST[$k] ?? '') ? '1' : '0';
    foreach (['social_linkedin', 'social_facebook', 'social_instagram', 'social_youtube', 'social_x', 'social_tiktok'] as $k) {
      if (!empty($out[$k]) && !preg_match('/^https?:\/\//i', $out[$k])) back('/admin/settings', 'Social profile links must start with https://');
    }
    if (($out['force_canonical_host'] ?? '') === '1' && ($out['site_url'] ?? setting('site_url')) === '') back('/admin/settings', 'Please set the website address before forcing the main domain');
    // Accept a full <meta> tag or just the code for Search Console / Bing
    $code = function ($v): string {
      return preg_match('/content=["\']([^"\']+)["\']/', (string) $v, $m) ? $m[1] : trim((string) $v);
    };
    if (isset($out['gsc_verification'])) $out['gsc_verification'] = $code($out['gsc_verification']);
    if (isset($out['bing_verification'])) $out['bing_verification'] = $code($out['bing_verification']);
    if (!empty($out['ga4_id']) && !preg_match('/^G-[A-Z0-9]+$/i', $out['ga4_id'])) back('/admin/settings', 'The Google Analytics ID should look like G-XXXXXXXXXX');
    if (isset($out['site_url'])) $out['site_url'] = rtrim($out['site_url'], '/');
    save_settings($out);
    log_activity($me['id'], 'settings.update', '');
    back('/admin/settings', 'Settings saved');
  }
  admin_render('settings', ['st' => settings(), 'smtp' => smtp_enabled(), 'siteUrl' => site_url()]);
}

// ---------- 404 monitor ----------
if ($sub === '/404s' && $method === 'GET') admin_render('notfound', ['items' => rows('SELECT * FROM not_found ORDER BY hits DESC, last_seen DESC LIMIT 300')]);
if ($sub === '/404s/clear' && $method === 'POST') {
  if (post('path') !== '') q('DELETE FROM not_found WHERE path = ?', [post('path')]); else q('DELETE FROM not_found');
  back('/admin/404s', post('path') !== '' ? 'Removed from the list' : 'List cleared');
}

// ---------- SEO audit ----------
function compute_audit(): array {
  $st = settings();
  $groups = [];
  $add = function (array $group, array $item) use (&$groups) {
    if (!isset($groups[$group['name']])) $groups[$group['name']] = $group + ['items' => []];
    $groups[$group['name']]['items'][] = $item + ['fix' => ''];
  };
  $plural = fn(int $n, string $one, string $many) => $n === 1 ? $one : $many;

  $site = ['name' => 'Site setup', 'href' => '/admin/settings'];
  $add($site, ['ok' => $st['site_url'] !== '', 'sev' => 'high', 'text' => 'Website address (domain) is set', 'fix' => '/admin/settings#general']);
  $add($site, ['ok' => $st['gsc_verification'] !== '', 'sev' => 'high', 'text' => 'Google Search Console is verified', 'fix' => '/admin/settings#search']);
  $add($site, ['ok' => $st['ga4_id'] !== '', 'sev' => 'med', 'text' => 'Google Analytics 4 is connected', 'fix' => '/admin/settings#search']);
  $add($site, ['ok' => count(social_profiles()) > 0, 'sev' => 'low', 'text' => 'At least one social profile is linked (helps Google trust the business)', 'fix' => '/admin/settings#social']);
  $add($site, ['ok' => ($st['address_city'] . $st['address_street']) !== '', 'sev' => 'med', 'text' => 'Business address is filled in (local SEO)', 'fix' => '/admin/settings#local']);
  $add($site, ['ok' => $st['author_bio'] !== '', 'sev' => 'low', 'text' => 'Author bio is written (shows expertise on articles)', 'fix' => '/admin/settings#author']);
  $add($site, ['ok' => str_starts_with($st['site_url'], 'https:'), 'sev' => 'med', 'text' => 'Site address uses HTTPS', 'fix' => '/admin/settings#general']);

  $titles = [];
  $pagesG = ['name' => 'Main pages', 'href' => '/admin/seo'];
  foreach (rows('SELECT * FROM seo_pages ORDER BY sort') as $r) {
    $tl = mb_strlen($r['title']); $dl = mb_strlen($r['description']);
    $titles[$r['title']] = ($titles[$r['title']] ?? 0) + 1;
    $add($pagesG, ['ok' => $tl >= 30 && $tl <= 65, 'sev' => $tl ? 'med' : 'high', 'text' => $r['label'] . ': SEO title ' . ($tl ? $tl . ' characters' : 'missing') . ' (aim for 30–65)', 'fix' => '/admin/seo']);
    $add($pagesG, ['ok' => $dl >= 110 && $dl <= 165, 'sev' => $dl ? 'med' : 'high', 'text' => $r['label'] . ': meta description ' . ($dl ? $dl . ' characters' : 'missing') . ' (aim for 110–165)', 'fix' => '/admin/seo']);
    if ((int) $r['noindex']) $add($pagesG, ['ok' => false, 'sev' => 'high', 'text' => $r['label'] . ': hidden from Google (noindex is on)', 'fix' => '/admin/seo']);
  }

  foreach (rows("SELECT * FROM posts WHERE status = 'published'") as $p) {
    $g = ['name' => 'Post: ' . $p['title'], 'href' => '/admin/posts/' . $p['id']];
    $title = $p['meta_title'] ?: $p['title']; $desc = (string) $p['meta_description'];
    $tl = mb_strlen($title); $dl = mb_strlen($desc);
    $words = word_count($p['content']); $h2 = count_re('/<h2/i', $p['content']);
    $internal = count_re('/href="\/(?!\/)/i', $p['content']);
    $noAlt = count_re('/<img(?![^>]*\balt="[^"]+")[^>]*>/i', $p['content']);
    $kw = mb_strtolower((string) $p['focus_keyword']);
    $titles[$title] = ($titles[$title] ?? 0) + 1;
    $add($g, ['ok' => $tl >= 30 && $tl <= 65, 'sev' => 'med', 'text' => "SEO title is $tl characters (aim for 30–65)"]);
    $add($g, ['ok' => $dl >= 110 && $dl <= 165, 'sev' => $dl ? 'med' : 'high', 'text' => $dl ? "Meta description is $dl characters (aim for 110–165)" : 'Meta description is missing']);
    $add($g, ['ok' => $words >= 600, 'sev' => $words < 300 ? 'high' : 'med', 'text' => "$words words (aim for 600+; short posts rarely rank)"]);
    $add($g, ['ok' => $h2 >= 2, 'sev' => 'low', 'text' => "$h2 section heading" . $plural($h2, '', 's') . ' (H2) (aim for 2+)']);
    $add($g, ['ok' => $internal >= 1, 'sev' => 'med', 'text' => $internal ? "$internal link" . $plural($internal, '', 's') . ' to other pages on your site' : 'No links to your service pages or other articles']);
    $add($g, ['ok' => (bool) $p['cover_image'], 'sev' => 'med', 'text' => 'Has a cover image']);
    $add($g, ['ok' => !$p['cover_image'] || $p['cover_alt'], 'sev' => 'low', 'text' => 'Cover image has alt text']);
    if ($noAlt) $add($g, ['ok' => false, 'sev' => 'low', 'text' => "$noAlt image" . $plural($noAlt, '', 's') . ' in the article without alt text']);
    $add($g, ['ok' => $kw !== '', 'sev' => 'low', 'text' => $kw !== '' ? 'Focus keyword: "' . $p['focus_keyword'] . '"' : 'No focus keyword set']);
    if ($kw !== '') {
      $add($g, ['ok' => str_contains(mb_strtolower($title), $kw), 'sev' => 'med', 'text' => 'Focus keyword appears in the SEO title']);
      $add($g, ['ok' => str_contains(mb_strtolower($desc), $kw), 'sev' => 'low', 'text' => 'Focus keyword appears in the meta description']);
    }
    if ((int) $p['noindex']) $add($g, ['ok' => false, 'sev' => 'high', 'text' => 'Hidden from Google (noindex is on)']);
  }

  foreach (rows("SELECT * FROM pages WHERE status = 'published'") as $p) {
    $g = ['name' => 'Page: ' . $p['title'], 'href' => '/admin/pages/' . $p['id']];
    $title = $p['meta_title'] ?: $p['title']; $desc = (string) $p['meta_description']; $words = word_count($p['content']);
    $tl = mb_strlen($title); $dl = mb_strlen($desc);
    $titles[$title] = ($titles[$title] ?? 0) + 1;
    $add($g, ['ok' => $tl >= 30 && $tl <= 65, 'sev' => 'med', 'text' => "SEO title is $tl characters (aim for 30–65)"]);
    $add($g, ['ok' => $dl >= 110 && $dl <= 165, 'sev' => $dl ? 'med' : 'high', 'text' => $dl ? "Meta description is $dl characters" : 'Meta description is missing']);
    $add($g, ['ok' => $words >= 400, 'sev' => 'med', 'text' => "$words words (aim for 400+ on landing pages)"]);
  }

  $dupes = array_filter($titles, fn($n, $t) => $t !== '' && $n > 1, ARRAY_FILTER_USE_BOTH);
  $other = ['name' => 'Across the site', 'href' => ''];
  $dn = count($dupes);
  $add($other, ['ok' => !$dn, 'sev' => 'high', 'text' => $dn ? "$dn title" . $plural($dn, ' is', 's are') . ' used on more than one page: ' . implode(', ', array_map(fn($t) => '"' . truncate((string) $t, 40) . '"', array_keys($dupes))) : 'Every page has a unique title']);
  $nf = (int) val('SELECT COUNT(*) FROM not_found WHERE hits >= 2');
  $add($other, ['ok' => !$nf, 'sev' => 'med', 'text' => $nf ? "$nf broken address" . $plural($nf, '', 'es') . ' visited more than once' : 'No repeated broken links', 'fix' => '/admin/404s']);
  $pc = (int) val("SELECT COUNT(*) FROM posts WHERE status = 'published'");
  $add($other, ['ok' => $pc >= 10, 'sev' => 'low', 'text' => "$pc published article" . $plural($pc, '', 's') . ' (aim for 10+, then 2–4 new per month)', 'fix' => '/admin/posts/new']);

  $groups = array_values($groups);
  $all = [];
  foreach ($groups as &$g) { $g['passed'] = count(array_filter($g['items'], fn($i) => $i['ok'])); foreach ($g['items'] as $i) $all[] = $i; }
  unset($g);
  return ['groups' => $groups, 'total' => count($all), 'passed' => count(array_filter($all, fn($i) => $i['ok']))];
}
if ($sub === '/audit') admin_render('audit', compute_audit() + ['S' => seo_summary(), 'tips' => seo_suggestions()]);

// ---------- Analytics ----------
if ($sub === '/analytics') {
  $days = in_array((int) get('days'), [7, 30, 90], true) ? (int) get('days') : 30;
  admin_render('analytics', ['r' => analytics_report($days)]);
}

// ---------- Account & users ----------
if ($sub === '/account' && $method === 'GET') {
  admin_render('account', [
    'users' => rows('SELECT id, email, name, role, created_at, last_login_at FROM users ORDER BY id'),
    'activity' => rows('SELECT a.*, u.email FROM activity a LEFT JOIN users u ON u.id = a.user_id ORDER BY a.id DESC LIMIT 25'),
  ]);
}
if ($sub === '/account/password' && $method === 'POST') {
  $u = row('SELECT * FROM users WHERE id = ?', [$me['id']]);
  if (!check_password((string) ($_POST['current'] ?? ''), $u['password_hash'])) back('/admin/account', 'Your current password is not correct');
  $pw = (string) ($_POST['password'] ?? '');
  if (mb_strlen($pw) < 10) back('/admin/account', 'Use at least 10 characters for the new password');
  if ($pw !== (string) ($_POST['confirm'] ?? '')) back('/admin/account', 'The new passwords don\'t match');
  q('UPDATE users SET password_hash = ? WHERE id = ?', [hash_password($pw), $me['id']]);
  log_activity($me['id'], 'password.change');
  back('/admin/account', 'Password changed');
}
if ($sub === '/account/profile' && $method === 'POST') {
  q('UPDATE users SET name = ? WHERE id = ?', [mb_substr(post('name'), 0, 80), $me['id']]);
  back('/admin/account', 'Profile saved');
}
if ($sub === '/users' && $method === 'POST') {
  $email = strtolower(post('email')); $pw = (string) ($_POST['password'] ?? '');
  if (!preg_match('/^[^\s@]+@[^\s@]+\.[^\s@]+$/', $email)) back('/admin/account', 'Enter a valid email');
  if (mb_strlen($pw) < 10) back('/admin/account', 'Use at least 10 characters for the password');
  $role = post('role') === 'editor' ? 'editor' : 'admin';
  try { q('INSERT INTO users (email, name, password_hash, role) VALUES (?, ?, ?, ?)', [$email, post('name'), hash_password($pw), $role]); }
  catch (PDOException $e) { back('/admin/account', 'A user with that email already exists'); }
  log_activity($me['id'], 'user.create', $email);
  back('/admin/account', 'User added');
}
if (preg_match('#^/users/\d+/delete$#', $sub) && $method === 'POST') {
  if ($id === $me['id']) back('/admin/account', 'You can\'t delete your own account');
  q('DELETE FROM users WHERE id = ?', [$id]);
  log_activity($me['id'], 'user.delete', (string) $id);
  back('/admin/account', 'User removed');
}

admin_404();
