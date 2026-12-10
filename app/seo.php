<?php
declare(strict_types=1);

function site_url(): string {
  $s = trim(setting('site_url'));
  if ($s === '') $s = trim(SITE_URL);
  if ($s === '') $s = (is_https() ? 'https://' : 'http://') . ($_SERVER['HTTP_HOST'] ?? 'localhost');
  return rtrim($s, '/');
}
function abs_url(?string $u): string {
  $u = (string) $u;
  if ($u === '') return '';
  if (preg_match('/^https?:\/\//i', $u)) return $u;
  return site_url() . (str_starts_with($u, '/') ? $u : '/' . $u);
}
// Drops null values (like JSON.stringify drops undefined)
function clean_ld(array $a): array {
  $out = [];
  foreach ($a as $k => $v) {
    if ($v === null) continue;
    $out[$k] = is_array($v) ? clean_ld($v) : $v;
  }
  return $out;
}
function or_null($v) { return ($v === '' || $v === null || $v === false) ? null : $v; }

// ---------- Business identity ----------
function social_profiles(): array {
  $out = [];
  foreach (['social_linkedin', 'social_facebook', 'social_instagram', 'social_youtube', 'social_x', 'social_tiktok'] as $k) {
    $u = trim(setting($k));
    if (preg_match('/^https?:\/\//i', $u)) $out[] = $u;
  }
  return $out;
}

function ld_organization(): array {
  $s = settings();
  $hasAddress = $s['address_street'] || $s['address_city'] || $s['address_postcode'];
  $social = social_profiles();
  return clean_ld([
    '@context' => 'https://schema.org',
    '@type' => ['ProfessionalService', 'Organization'],
    '@id' => site_url() . '/#organization',
    'name' => $s['site_name'],
    'url' => site_url() . '/',
    'logo' => abs_url('/icon-512.png'),
    'image' => abs_url($s['default_og_image']),
    'email' => or_null($s['contact_email']),
    'telephone' => or_null($s['contact_phone']),
    'description' => 'Education consultancy in Manchester, UK, for studying, working and starting a business in the United Kingdom: university admission guidance, fully funded programmes, research and publication support, Skilled Worker job search, career coaching, business setup and visa route guidance.',
    'areaServed' => ['@type' => 'Country', 'name' => 'United Kingdom'],
    'address' => $hasAddress ? ['@type' => 'PostalAddress', 'streetAddress' => or_null($s['address_street']), 'addressLocality' => or_null($s['address_city']),
      'postalCode' => or_null($s['address_postcode']), 'addressCountry' => $s['address_country'] ?: 'GB'] : null,
    'openingHours' => or_null($s['opening_hours']),
    'contactPoint' => ($s['contact_phone'] || $s['contact_email']) ? ['@type' => 'ContactPoint', 'contactType' => 'customer service',
      'telephone' => or_null($s['contact_phone']), 'email' => or_null($s['contact_email']), 'areaServed' => 'GB', 'availableLanguage' => 'English'] : null,
    'sameAs' => $social ?: null,
    'knowsAbout' => ['Studying in the UK', 'UK Student visa', 'UK fully funded programmes', 'Skilled Worker visa', 'UK career coaching', 'Innovator Founder visa', 'Global Talent visa', 'UK company formation'],
  ]);
}

function ld_website(): array {
  return ['@context' => 'https://schema.org', '@type' => 'WebSite', '@id' => site_url() . '/#website', 'name' => setting('site_name'), 'url' => site_url() . '/',
    'inLanguage' => 'en-GB', 'publisher' => ['@id' => site_url() . '/#organization'],
    'potentialAction' => ['@type' => 'SearchAction', 'target' => ['@type' => 'EntryPoint', 'urlTemplate' => site_url() . '/blog?q={search_term_string}'],
      'query-input' => 'required name=search_term_string']];
}

function ld_breadcrumbs(array $items): array {
  $list = [];
  foreach ($items as $i => $it) $list[] = ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $it[0], 'item' => abs_url($it[1])];
  return ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $list];
}

function ld_faq(array $faqs, string $url): ?array {
  if (!$faqs) return null;
  $q = [];
  foreach ($faqs as $f) $q[] = ['@type' => 'Question', 'name' => $f['q'], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']]];
  return ['@context' => 'https://schema.org', '@type' => 'FAQPage', '@id' => abs_url($url) . '#faq', 'mainEntity' => $q];
}

// ---------- Individual service pages (/services/<slug>) ----------
function service_pages(): array {
  static $list = null;
  if ($list === null) $list = json_decode((string) file_get_contents(APP . '/services.json'), true) ?: [];
  return $list;
}
function service_by(string $key, string $value): ?array {
  foreach (service_pages() as $s) if ($s[$key] === $value) return $s;
  return null;
}
function service_url(string $anchor): string {
  $s = service_by('anchor', $anchor);
  return $s ? '/services/' . $s['slug'] : '/services#' . $anchor;
}
function jpg_of(string $img): string { return preg_replace('/\.webp$/', '.jpg', $img); }

// ---------- Content for built-in pages ----------
const SERVICES = [
  ['study', 'Studying in the UK', 'University and course shortlisting, applications, personal statements, and CAS and student visa documents.'],
  ['scholarships', 'UK fully funded programmes', 'Finding Chevening, Commonwealth, GREAT and university awards you are eligible for, and help with essays.'],
  ['research', 'Research and publication support', 'Mentoring for PhD and DBA proposals, dissertations, research methods, data analysis and journal publication.'],
  ['employment', 'Skilled Worker job search', 'Finding UK employers on the register of licensed sponsors, UK-format CVs and interview practice.'],
  ['career', 'UK career coaching', 'One-to-one help with role targeting, CV and LinkedIn, and competency-based interviews.'],
  ['business', 'UK business consultation', 'Company structure, registration steps and a business plan for setting up or expanding in the UK.'],
  ['innovator', 'Innovator Founder visa planning', 'Honest assessment of a business idea and a business plan for endorsement.'],
  ['global-talent', 'Global Talent visa guidance', 'Eligibility assessment and evidence preparation for research, arts and digital technology.'],
  ['immigration', 'UK visa route guidance', 'Explaining which UK routes may fit and the documents each needs; regulated advice given by authorised advisers.'],
];
const RESOURCE_FAQ = [
  ['q' => 'Can you guarantee me a UK job or visa?', 'a' => 'No. Nobody can honestly guarantee a job, visa, admission or fully funded place. Decisions are made by employers, universities, funding bodies and the UK Home Office. We help you make the strongest application you can.'],
  ['q' => 'Do you provide immigration advice?', 'a' => 'We give general information about UK routes and help you prepare. Regulated immigration advice is only given by qualified, authorised advisers, and we will always tell you which kind of help you are getting.'],
  ['q' => 'Can you help me find a sponsored job?', 'a' => 'We help with your job search plan, finding employers on the official register of licensed sponsors, your CV and interview practice. The employer always makes the hiring decision.'],
  ['q' => 'How do consultations work?', 'a' => 'Send us a message through the contact form or WhatsApp and we will arrange a time to talk. We start by understanding your background and goals, then go through your options and next steps.'],
  ['q' => 'Which service should I start with?', 'a' => 'If you are unsure, book a general consultation. We will look at your profile and suggest where to begin.'],
];
// General questions for the /faq page
const GENERAL_FAQ = [
  ['q' => 'What does Platinum Pathway Services do?', 'a' => 'We are an education consultancy based in Manchester, UK. We help students apply to UK universities and fully funded programmes, help professionals find sponsored jobs, and help founders and businesses set up in the UK. We also support PhD and DBA research and publication.'],
  ['q' => 'Where are you based?', 'a' => 'Our office is in Manchester, United Kingdom. We work with clients across the UK and with international students and professionals applying from abroad.'],
  ['q' => 'Do you work with international students?', 'a' => 'Yes. Many of our clients are applying from outside the UK. We help with university choice, applications, personal statements and the documents needed for a Student visa.'],
  ...RESOURCE_FAQ,
  ['q' => 'How quickly will you reply?', 'a' => 'Our office hours are Monday to Friday, 9:00 to 18:00 UK time. Messages sent through the contact form or WhatsApp are answered during those hours.'],
];
// Largest image on each page: preloaded so it appears faster (Core Web Vitals: LCP)
const PRELOAD = [
  '/' => '/assets/img/hero-video-poster.webp', '/about' => '/assets/img/about-video-poster.webp', '/services' => '/assets/img/services-video-poster.webp',
  '/uk-opportunities' => '/assets/img/hero-video-poster.webp', '/career-resources' => '/assets/img/resources-video-poster.webp',
  '/contact' => '/assets/img/contact-video-poster.webp', '/blog' => '/assets/img/resources-video-poster.webp', '/courses' => '/assets/img/students-group.webp',
];
const BUILT_IN_PAGES = [
  ['/', 'Home'], ['/about', 'About us'], ['/services', 'Our services'], ['/uk-opportunities', 'UK opportunities'],
  ['/career-resources', 'Career resources'], ['/contact', 'Contact'], ['/legal', 'Disclaimer & privacy'], ['/blog', 'Blog'], ['/courses', 'Approved courses'],
  ['/faq', 'FAQ'], ['/terms', 'Terms and conditions'],
];
// SEO rows for built-in pages added after the database was first imported
const SEED_PAGES = [
  ['/courses', 9, 'Approved courses', 'Approved Online Courses: Level 2 to Level 8 Diplomas | Platinum Pathway Services', '80 approved diplomas you can study online, from Level 2 certificates to Level 7 and Level 8 diplomas in business, IT, health and social care, education, law and psychology.'],
  ['/faq', 10, 'FAQ', 'FAQ: Education Consultancy and UK Study Questions | Platinum Pathway Services', 'Answers to common questions about our education consultancy: university admissions, fully funded programmes, sponsored jobs, visas, fees and how consultations work.'],
  ['/terms', 11, 'Terms and conditions', 'Terms and Conditions | Platinum Pathway Services', 'The terms that apply when you use the Platinum Pathway Services website and our education, career and business consultancy services.'],
];

// ---------- Build the $seo array every public view receives ----------
function seo_build(array $o): array {
  $s = settings();
  $path = $o['path'] ?? '/';
  $canonical = !empty($o['canonical']) ? abs_url($o['canonical']) : abs_url($path);
  $jsonld = [ld_organization()];
  if ($path === '/') $jsonld[] = ld_website();
  if (($o['webPage'] ?? true) !== false) {
    $jsonld[] = clean_ld(['@context' => 'https://schema.org', '@type' => $o['pageType'] ?? 'WebPage', '@id' => $canonical . '#webpage', 'url' => $canonical,
      'name' => $o['title'] ?? '', 'description' => or_null($o['description'] ?? ''), 'inLanguage' => 'en-GB', 'isPartOf' => ['@id' => site_url() . '/#website'],
      'about' => ['@id' => site_url() . '/#organization'], 'dateModified' => or_null($o['modifiedTime'] ?? ''),
      'primaryImageOfPage' => !empty($o['image']) ? ['@type' => 'ImageObject', 'url' => abs_url($o['image'])] : null]);
  }
  if (!empty($o['crumbs'])) $jsonld[] = ld_breadcrumbs(array_merge([['Home', '/']], $o['crumbs']));
  foreach ($o['extraJsonld'] ?? [] as $b) if ($b) $jsonld[] = $b;
  $tw = trim($s['twitter_handle']);
  return [
    'title' => ($o['title'] ?? '') ?: $s['site_name'],
    'ogTitle' => $o['ogTitle'] ?? '',
    'description' => $o['description'] ?? '',
    'canonical' => $canonical,
    'image' => abs_url(($o['image'] ?? '') ?: $s['default_og_image']),
    'imageAlt' => ($o['imageAlt'] ?? '') ?: $s['site_name'],
    'noindex' => !empty($o['noindex']),
    'type' => $o['type'] ?? 'website',
    'publishedTime' => $o['publishedTime'] ?? '',
    'modifiedTime' => $o['modifiedTime'] ?? '',
    'prev' => !empty($o['prev']) ? abs_url($o['prev']) : '',
    'next' => !empty($o['next']) ? abs_url($o['next']) : '',
    'preload' => ($o['preload'] ?? '') ?: (PRELOAD[$path] ?? ''),
    'twitter' => $tw === '' ? '' : '@' . ltrim($tw, '@'),
    'jsonld' => $jsonld,
  ];
}

// SEO for a built-in page, using values edited in Admin → Pages
// Adds SEO rows for built-in pages created after the database was imported (e.g. /courses).
// Returns true if a row was added.
function seo_seed_pages(): bool {
  static $done = false;
  if ($done) return false;
  $done = true;
  $st = db()->prepare('INSERT IGNORE INTO seo_pages (path, sort, label, title, description) VALUES (?, ?, ?, ?, ?)');
  $added = 0;
  foreach (SEED_PAGES as $p) { $st->execute($p); $added += $st->rowCount(); }
  return $added > 0;
}

function seo_for_builtin(string $path, string $label = ''): array {
  $r = row('SELECT * FROM seo_pages WHERE path = ?', [$path]) ?? [];
  if (!$r && seo_seed_pages()) $r = row('SELECT * FROM seo_pages WHERE path = ?', [$path]) ?? [];
  $extra = [];
  if ($path === '/services') {
    $items = [];
    foreach (SERVICES as $i => $sv) {
      $items[] = ['@type' => 'ListItem', 'position' => $i + 1, 'item' => ['@type' => 'Service', 'name' => $sv[1], 'description' => $sv[2],
        'url' => abs_url(service_url($sv[0])), 'provider' => ['@id' => site_url() . '/#organization'], 'areaServed' => ['@type' => 'Country', 'name' => 'United Kingdom']]];
    }
    $extra[] = ['@context' => 'https://schema.org', '@type' => 'ItemList', 'name' => 'Our services', 'itemListElement' => $items];
  }
  if ($path === '/career-resources') $extra[] = ld_faq(RESOURCE_FAQ, $path);
  $types = ['/about' => 'AboutPage', '/contact' => 'ContactPage', '/blog' => 'CollectionPage'];
  return seo_build([
    'path' => $path,
    'title' => $r['title'] ?? '',
    'description' => $r['description'] ?? '',
    'image' => $r['og_image'] ?? '',
    'canonical' => ($r['canonical'] ?? '') ?: $path,
    'noindex' => !empty($r['noindex']),
    'modifiedTime' => to_iso($r['updated_at'] ?? ''),
    'pageType' => $types[$path] ?? 'WebPage',
    'crumbs' => $path === '/' ? null : [[$label ?: ($r['label'] ?? ''), $path]],
    'extraJsonld' => $extra,
  ]);
}

function xml_esc($s): string { return str_replace(['&', '<', '>'], ['&amp;', '&lt;', '&gt;'], (string) $s); }

// ---------- Sitemap (with images) ----------
function sitemap_xml(): string {
  $urls = [];
  $imgs = function (array $list): array { return array_values(array_unique(array_map('abs_url', array_filter($list)))); };
  $pageImages = ['/' => ['/assets/img/hero-video-poster.jpg', '/assets/img/uk-street-flags.jpg'], '/about' => ['/assets/img/about-video-poster.jpg', '/assets/img/westminster.jpg'],
    '/services' => ['/assets/img/services-video-poster.jpg', '/assets/img/study.jpg', '/assets/img/employment.jpg', '/assets/img/business.jpg'], '/uk-opportunities' => ['/assets/img/hero-video-poster.jpg'],
    '/career-resources' => ['/assets/img/resources-video-poster.jpg', '/assets/img/career.jpg'], '/contact' => ['/assets/img/contact-video-poster.jpg']];
  seo_seed_pages();
  foreach (rows('SELECT path, updated_at, noindex, og_image FROM seo_pages ORDER BY sort') as $r) {
    if (!(int) $r['noindex']) $urls[] = ['loc' => abs_url($r['path']), 'lastmod' => to_iso($r['updated_at']), 'priority' => $r['path'] === '/' ? '1.0' : '0.8',
      'images' => $imgs(array_merge([$r['og_image']], $pageImages[$r['path']] ?? []))];
  }
  foreach (service_pages() as $sv) {
    $urls[] = ['loc' => abs_url('/services/' . $sv['slug']), 'lastmod' => gmdate('Y-m-d', (int) filemtime(APP . '/services.json')), 'priority' => '0.8', 'images' => $imgs([jpg_of($sv['image'])])];
  }
  foreach (rows("SELECT slug, updated_at, hero_image FROM pages WHERE status = 'published' AND noindex = 0") as $p) {
    $urls[] = ['loc' => abs_url('/' . $p['slug']), 'lastmod' => to_iso($p['updated_at']), 'priority' => '0.7', 'images' => $imgs([$p['hero_image']])];
  }
  foreach (rows("SELECT slug, updated_at, cover_image FROM posts WHERE status = 'published' AND noindex = 0 AND published_at <= UTC_TIMESTAMP() ORDER BY published_at DESC") as $p) {
    $urls[] = ['loc' => abs_url('/blog/' . $p['slug']), 'lastmod' => to_iso($p['updated_at']), 'priority' => '0.6', 'images' => $imgs([$p['cover_image']])];
  }
  $out = '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">' . "\n";
  foreach ($urls as $u) {
    $out .= '  <url><loc>' . xml_esc($u['loc']) . '</loc>' . ($u['lastmod'] ? '<lastmod>' . $u['lastmod'] . '</lastmod>' : '') . '<priority>' . $u['priority'] . '</priority>';
    foreach ($u['images'] as $i) $out .= '<image:image><image:loc>' . xml_esc($i) . '</image:loc></image:image>';
    $out .= "</url>\n";
  }
  return $out . "</urlset>\n";
}

function robots_txt(): string {
  return "User-agent: *\nAllow: /\nDisallow: /admin\nDisallow: /api/\nDisallow: /blog?q=\n\nSitemap: " . site_url() . "/sitemap.xml\n";
}

function rss_xml(): string {
  $posts = rows("SELECT * FROM posts WHERE status = 'published' AND published_at <= UTC_TIMESTAMP() ORDER BY published_at DESC LIMIT 30");
  $base = site_url();
  $out = '<?xml version="1.0" encoding="UTF-8"?>' . "\n<rss version=\"2.0\" xmlns:atom=\"http://www.w3.org/2005/Atom\">\n<channel>\n"
    . '  <title>' . xml_esc(setting('site_name')) . " blog</title>\n  <link>$base/blog</link>\n"
    . "  <atom:link href=\"$base/blog/feed.xml\" rel=\"self\" type=\"application/rss+xml\"/>\n"
    . "  <description>Guides on studying, working and starting a business in the UK.</description>\n  <language>en-gb</language>\n";
  foreach ($posts as $p) {
    $url = abs_url('/blog/' . $p['slug']);
    $out .= "  <item>\n    <title>" . xml_esc($p['title']) . "</title>\n    <link>$url</link>\n    <guid isPermaLink=\"true\">$url</guid>\n"
      . '    <pubDate>' . gmdate('D, d M Y H:i:s', (int) to_ts($p['published_at'])) . " GMT</pubDate>\n"
      . '    <description>' . xml_esc($p['excerpt']) . '</description>' . ($p['category'] ? "\n    <category>" . xml_esc($p['category']) . '</category>' : '') . "\n  </item>\n";
  }
  return $out . "</channel>\n</rss>\n";
}

// Plain-text summary for AI assistants and answer engines (llmstxt.org)
function llms_txt(): string {
  $s = settings();
  $posts = rows("SELECT title, slug, excerpt FROM posts WHERE status = 'published' AND noindex = 0 AND published_at <= UTC_TIMESTAMP() ORDER BY published_at DESC LIMIT 30");
  $pages = rows("SELECT title, slug, subtitle FROM pages WHERE status = 'published' AND noindex = 0");
  $out = '# ' . $s['site_name'] . "\n\n> UK-focused consultancy helping students, skilled professionals, entrepreneurs and businesses study, work and do business in the United Kingdom. We do not guarantee visas, jobs, admissions or fully funded programmes; regulated immigration advice is given only by authorised advisers.\n\n"
    . 'Contact: ' . $s['contact_email'] . ' | ' . $s['contact_phone'] . "\n\n## Main pages\n"
    . '- [Services](' . abs_url('/services') . '): ' . implode(', ', array_column(SERVICES, 1)) . "\n"
    . '- [UK opportunities](' . abs_url('/uk-opportunities') . "): overview of study, work, talent and business routes with official GOV.UK links\n"
    . '- [Career resources](' . abs_url('/career-resources') . "): UK CV, interview and document checklists, official websites, FAQ\n"
    . '- [Approved courses](' . abs_url('/courses') . "): 80 online diplomas from Level 2 to Level 8 in business, IT, health and social care, education, law and psychology\n"
    . '- [FAQ](' . abs_url('/faq') . ")\n- [About](" . abs_url('/about') . ")\n- [Contact](" . abs_url('/contact') . ")\n";
  $out .= "\n## Services\n";
  foreach (service_pages() as $sv) $out .= '- [' . $sv['label'] . '](' . abs_url('/services/' . $sv['slug']) . '): ' . $sv['description'] . "\n";
  foreach ($pages as $p) $out .= '- [' . $p['title'] . '](' . abs_url('/' . $p['slug']) . ')' . ($p['subtitle'] ? ': ' . $p['subtitle'] : '') . "\n";
  $out .= "\n## Blog\n";
  foreach ($posts as $p) $out .= '- [' . $p['title'] . '](' . abs_url('/blog/' . $p['slug']) . '): ' . $p['excerpt'] . "\n";
  return $out;
}

// ---------- IndexNow: tell Bing, Yandex, Seznam etc. about new or updated pages ----------
function ping_indexnow(array $paths): void {
  $s = settings();
  $base = site_url();
  if ($s['indexnow_enabled'] !== '1' || !$s['indexnow_key'] || !$s['site_url'] || preg_match('/localhost|127\.0\.0\.1/', $base)) return;
  $body = json_encode(['host' => parse_url($base, PHP_URL_HOST), 'key' => $s['indexnow_key'], 'keyLocation' => $base . '/' . $s['indexnow_key'] . '.txt',
    'urlList' => array_map('abs_url', $paths)], JSON_UNESCAPED_SLASHES);
  $ctx = stream_context_create(['http' => ['method' => 'POST', 'header' => "Content-Type: application/json; charset=utf-8\r\n", 'content' => $body, 'timeout' => 3, 'ignore_errors' => true]]);
  @file_get_contents('https://api.indexnow.org/indexnow', false, $ctx);
}
