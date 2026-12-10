<?php
declare(strict_types=1);
require_once APP . '/analytics.php';

function footer_pages(): array {
  return rows("SELECT title, slug FROM pages WHERE status = 'published' AND show_in_footer = 1 ORDER BY title");
}
// Render a public page and count the visit
function public_page(string $view, array $vars): never {
  track_view();
  render($view, $vars + ['footerPages' => footer_pages()]);
}

function not_found(): never {
  $path = req_path();
  if (req_method() === 'GET' && !preg_match('#^/(admin|assets|uploads|admin-assets)\b#', $path)
    && !preg_match('/\.(php|env|asp|aspx|jsp|cgi|sql|bak|ini|git)/i', $path) && strlen($path) < 190) {
    try {
      q('INSERT INTO not_found (path, referrer) VALUES (?, ?) ON DUPLICATE KEY UPDATE hits = hits + 1, last_seen = UTC_TIMESTAMP(), referrer = IF(VALUES(referrer) != \'\', VALUES(referrer), referrer)',
        [$path, mb_substr((string) ($_SERVER['HTTP_REFERER'] ?? ''), 0, 300)]);
    } catch (Throwable $e) {}
  }
  render('404', ['seo' => seo_build(['path' => $path, 'title' => 'Page not found | ' . setting('site_name'), 'description' => 'This page could not be found.', 'noindex' => true]),
    'footerPages' => footer_pages()], 404);
}

function latest_posts(int $limit): array {
  return rows("SELECT title, slug, excerpt, cover_image, cover_alt, category, published_at, content FROM posts WHERE status = 'published' AND published_at <= UTC_TIMESTAMP() ORDER BY published_at DESC LIMIT " . (int) $limit);
}

if ($method !== 'GET' && $method !== 'HEAD') not_found();

// ---------- Built-in pages ----------
$PAGES = [
  '/' => ['home', 'Home'], '/about' => ['about', 'About us'], '/services' => ['services', 'Our services'],
  '/uk-opportunities' => ['opportunities', 'UK opportunities'], '/career-resources' => ['resources', 'Career resources'],
  '/contact' => ['contact', 'Contact'], '/courses' => ['courses', 'Approved courses'], '/legal' => ['legal', 'Disclaimer & privacy'],
];
if (isset($PAGES[$path])) {
  [$view, $label] = $PAGES[$path];
  public_page('pages/' . $view, ['seo' => seo_for_builtin($path, $label), 'latestPosts' => $view === 'home' ? latest_posts(3) : []]);
}

// ---------- Individual service pages ----------
if (preg_match('#^/services/([a-z0-9-]+)$#', $path, $m)) {
  $svc = service_by('slug', $m[1]);
  if (!$svc) {
    // /services/study → /services/uk-university-admissions (old anchor names)
    $old = service_by('anchor', $m[1]);
    if ($old) redirect('/services/' . $old['slug'], 301);
    not_found();
  }
  $url = '/services/' . $svc['slug'];
  $related = array_values(array_filter(array_map(fn($sl) => service_by('slug', $sl), $svc['related'])));
  $faqs = array_map(fn($f) => ['q' => $f[0], 'a' => $f[1]], $svc['faqs']);
  $s = seo_build([
    'path' => $url,
    'title' => $svc['title'],
    'description' => $svc['description'],
    'image' => jpg_of($svc['image']),
    'imageAlt' => $svc['imageAlt'],
    'preload' => $svc['image'],
    'crumbs' => [['Our services', '/services'], [$svc['name'], $url]],
    'extraJsonld' => [clean_ld([
      '@context' => 'https://schema.org', '@type' => 'Service', '@id' => abs_url($url) . '#service',
      'name' => $svc['label'], 'serviceType' => $svc['label'], 'description' => $svc['description'], 'url' => abs_url($url),
      'image' => abs_url(jpg_of($svc['image'])), 'provider' => ['@id' => site_url() . '/#organization'],
      'areaServed' => ['@type' => 'Country', 'name' => 'United Kingdom'], 'audience' => ['@type' => 'Audience', 'audienceType' => $svc['kicker']],
    ]), ld_faq($faqs, $url)],
  ]);
  public_page('pages/service', ['seo' => $s, 'svc' => $svc, 'related' => $related]);
}

// ---------- FAQ and terms ----------
if ($path === '/faq') {
  $s = seo_for_builtin('/faq', 'FAQ');
  $s['jsonld'][] = ld_faq(GENERAL_FAQ, '/faq');
  public_page('pages/faq', ['seo' => $s, 'general' => GENERAL_FAQ, 'services' => service_pages()]);
}
if ($path === '/terms') public_page('pages/terms', ['seo' => seo_for_builtin('/terms', 'Terms and conditions')]);

// ---------- Friendly aliases → the real page (301) ----------
$ALIASES = [
  '/about-us' => '/about', '/contact-us' => '/contact', '/our-services' => '/services', '/faqs' => '/faq',
  '/privacy' => '/legal#privacy', '/privacy-policy' => '/legal#privacy', '/disclaimer' => '/legal', '/terms-and-conditions' => '/terms',
  '/education-consultancy' => '/services/uk-university-admissions', '/study-abroad' => '/services/uk-university-admissions',
  '/study-in-the-uk' => '/services/uk-university-admissions', '/university-admission-guidance' => '/services/uk-university-admissions',
  '/student-consultation' => '/contact?service=study', '/approved-courses' => '/courses',
];
if (isset($ALIASES[$path])) redirect($ALIASES[$path], 301);

// Old .html addresses → clean URLs
if (preg_match('#^/([a-z]+)\.html$#', $path, $m)) {
  $OLD = ['index' => '/', 'about' => '/about', 'services' => '/services', 'opportunities' => '/uk-opportunities', 'resources' => '/career-resources', 'contact' => '/contact', 'legal' => '/legal'];
  if (isset($OLD[$m[1]])) { $qs = $_SERVER['QUERY_STRING'] ?? ''; redirect($OLD[$m[1]] . ($qs !== '' ? '?' . $qs : ''), 301); }
}

// ---------- SEO files ----------
switch ($path) {
  case '/sitemap.xml': text_out(sitemap_xml(), 'application/xml; charset=utf-8');
  case '/robots.txt': text_out(robots_txt());
  case '/llms.txt': text_out(llms_txt());
  case '/blog/feed.xml': text_out(rss_xml(), 'application/rss+xml; charset=utf-8');
  case '/healthz': json_out(['ok' => true]);
  case '/site.webmanifest':
    text_out(json_encode(['name' => setting('site_name'), 'short_name' => 'Platinum Pathway', 'start_url' => '/', 'display' => 'standalone', 'background_color' => '#0a1630', 'theme_color' => '#0a1630',
      'icons' => [['src' => '/icon-192.png', 'sizes' => '192x192', 'type' => 'image/png'], ['src' => '/icon-512.png', 'sizes' => '512x512', 'type' => 'image/png'], ['src' => '/favicon.svg', 'sizes' => 'any', 'type' => 'image/svg+xml']]],
      JSON_UNESCAPED_SLASHES), 'application/manifest+json');
}
// IndexNow ownership file: /<key>.txt
if (preg_match('#^/([a-f0-9]{16,64})\.txt$#', $path, $m) && setting('indexnow_key') !== '' && hash_equals(setting('indexnow_key'), $m[1])) text_out($m[1]);

// ---------- Blog ----------
if ($path === '/blog') {
  $per = max(3, (int) setting('posts_per_page') ?: 9);
  $page = max(1, (int) get('page') ?: 1);
  $category = get('category');
  $qq = mb_substr(get('q'), 0, 80);
  $where = ["status = 'published'", 'published_at <= UTC_TIMESTAMP()'];
  $args = [];
  if ($category !== '') { $where[] = 'category = ?'; $args[] = $category; }
  if ($qq !== '') { $where[] = '(title LIKE ? OR excerpt LIKE ? OR content LIKE ? OR tags LIKE ?)'; $l = '%' . addcslashes($qq, '%_\\') . '%'; array_push($args, $l, $l, $l, $l); }
  $w = implode(' AND ', $where);
  $total = (int) val("SELECT COUNT(*) FROM posts WHERE $w", $args);
  $posts = rows("SELECT * FROM posts WHERE $w ORDER BY published_at DESC LIMIT " . (int) $per . ' OFFSET ' . (int) (($page - 1) * $per), $args);
  $categories = rows("SELECT category, COUNT(*) n FROM posts WHERE status = 'published' AND category != '' AND published_at <= UTC_TIMESTAMP() GROUP BY category ORDER BY n DESC");
  $recent = rows("SELECT title, slug, cover_image, cover_alt, published_at FROM posts WHERE status = 'published' AND published_at <= UTC_TIMESTAMP() ORDER BY published_at DESC LIMIT 4");
  $tagCount = [];
  foreach (rows("SELECT tags FROM posts WHERE status = 'published' AND tags != '' AND published_at <= UTC_TIMESTAMP()") as $r) {
    foreach (explode(',', $r['tags']) as $tg) { $tg = mb_strtolower(trim($tg)); if ($tg !== '') $tagCount[$tg] = ($tagCount[$tg] ?? 0) + 1; }
  }
  arsort($tagCount);
  $tags = array_slice(array_keys($tagCount), 0, 14);
  $s = seo_for_builtin('/blog', 'Blog');
  // Filtered / paginated listings stay out of the index
  if ($category !== '' || $qq !== '' || $page > 1) $s['noindex'] = true;
  $pages = max(1, (int) ceil($total / $per));
  if ($page > 1 && $category === '' && $qq === '') { $s['canonical'] = abs_url('/blog?page=' . $page); $s['noindex'] = false; }
  if ($category === '' && $qq === '') {
    if ($page > 1) $s['prev'] = abs_url($page === 2 ? '/blog' : '/blog?page=' . ($page - 1));
    if ($page < $pages) $s['next'] = abs_url('/blog?page=' . ($page + 1));
  }
  if ($posts) {
    $items = [];
    foreach ($posts as $i => $p) $items[] = ['@type' => 'ListItem', 'position' => ($page - 1) * $per + $i + 1, 'url' => abs_url('/blog/' . $p['slug']), 'name' => $p['title']];
    $s['jsonld'][] = ['@context' => 'https://schema.org', '@type' => 'ItemList', 'itemListElement' => $items];
  }
  public_page('blog/index', ['seo' => $s, 'posts' => $posts, 'categories' => $categories, 'category' => $category, 'q' => $qq, 'page' => $page,
    'pages' => $pages, 'total' => $total, 'recent' => $recent, 'tags' => $tags]);
}

if (preg_match('#^/blog/([a-z0-9-]+)$#', $path, $m)) {
  $post = row('SELECT * FROM posts WHERE slug = ?', [$m[1]]);
  if (!$post) not_found();
  $preview = current_user() && get('preview') === '1';
  $live = $post['status'] === 'published' && $post['published_at'] && to_ts($post['published_at']) <= time();
  if (!$live && !$preview) not_found();
  $related = rows("SELECT title, slug, cover_image, cover_alt, category, published_at, excerpt FROM posts WHERE status = 'published' AND published_at <= UTC_TIMESTAMP() AND id != ? ORDER BY (category = ?) DESC, published_at DESC LIMIT 3", [$post['id'], $post['category']]);
  $url = '/blog/' . $post['slug'];
  $st = settings();
  $faqs = parse_faq($post['faq']);
  $body = add_heading_ids($post['content']);
  $updated = (to_ts($post['updated_at']) ?? 0) - (to_ts($post['published_at']) ?? 0) > 86400;
  $s = seo_build([
    'path' => $url,
    'title' => $post['meta_title'] ?: $post['title'] . ' | ' . $st['site_name'],
    'ogTitle' => $post['meta_title'] ?: $post['title'],
    'description' => $post['meta_description'] ?: $post['excerpt'],
    'image' => $post['og_image'] ?: $post['cover_image'],
    'canonical' => $post['canonical'] ?: $url,
    'noindex' => (int) $post['noindex'] || !$live,
    'type' => 'article',
    'publishedTime' => to_iso($post['published_at']),
    'modifiedTime' => to_iso($post['updated_at']),
    'imageAlt' => $post['cover_alt'] ?: $post['title'],
    'preload' => $post['cover_image'],
    'crumbs' => [['Blog', '/blog'], [$post['title'], $url]],
    'extraJsonld' => [ld_faq($faqs, $url), clean_ld([
      '@context' => 'https://schema.org', '@type' => 'BlogPosting',
      'headline' => $post['title'], 'description' => $post['meta_description'] ?: $post['excerpt'],
      'image' => abs_url($post['og_image'] ?: ($post['cover_image'] ?: $st['default_og_image'])),
      'datePublished' => to_iso($post['published_at']), 'dateModified' => to_iso($post['updated_at']),
      'author' => $post['author_name'] ? ['@type' => 'Person', 'name' => $post['author_name'], 'description' => or_null($st['author_bio']), 'worksFor' => ['@id' => site_url() . '/#organization'], 'url' => abs_url('/about')] : ['@id' => site_url() . '/#organization'],
      'wordCount' => word_count($post['content']), 'inLanguage' => 'en-GB',
      'publisher' => ['@id' => site_url() . '/#organization'],
      'mainEntityOfPage' => abs_url($url),
      'keywords' => or_null($post['tags']),
      'articleSection' => or_null($post['category']),
    ])],
  ]);
  public_page('blog/post', ['seo' => $s, 'post' => $post, 'body' => $body['html'], 'toc' => $body['toc'], 'faqs' => $faqs, 'updated' => $updated,
    'authorBio' => $st['author_bio'], 'related' => $related, 'readMins' => reading_time($post['content']), 'preview' => !$live]);
}

// ---------- Custom pages created in the admin (keep last) ----------
if (preg_match('#^/([a-z0-9-]+)$#', $path, $m) && !in_array($m[1], RESERVED, true)) {
  $page = row('SELECT * FROM pages WHERE slug = ?', [$m[1]]);
  if ($page) {
    $preview = current_user() && get('preview') === '1';
    if ($page['status'] === 'published' || $preview) {
      $url = '/' . $page['slug'];
      $faqs = parse_faq($page['faq']);
      $s = seo_build([
        'path' => $url,
        'title' => $page['meta_title'] ?: $page['title'] . ' | ' . setting('site_name'),
        'description' => $page['meta_description'] ?: $page['subtitle'],
        'image' => $page['og_image'] ?: $page['hero_image'],
        'canonical' => $page['canonical'] ?: $url,
        'noindex' => (int) $page['noindex'] || $page['status'] !== 'published',
        'modifiedTime' => to_iso($page['updated_at']),
        'crumbs' => [[$page['title'], $url]],
        'extraJsonld' => [ld_faq($faqs, $url)],
      ]);
      public_page('page', ['seo' => $s, 'page' => $page, 'faqs' => $faqs]);
    }
  }
}

not_found();
