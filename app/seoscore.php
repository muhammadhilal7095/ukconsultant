<?php
declare(strict_types=1);
// Per-page SEO scores (0–100) and prioritised suggestions, built from the site's own data.

function ss_pct(array $checks): int {
  $total = 0; $got = 0;
  foreach ($checks as $c) { $total += $c['w']; if ($c['ok']) $got += $c['w']; }
  return $total ? (int) round($got / $total * 100) : 100;
}
function len_ok(int $n, int $lo, int $hi): bool { return $n >= $lo && $n <= $hi; }
function mlen(?string $s): int { return mb_strlen((string) $s); }
function count_re(string $re, ?string $s): int { return preg_match_all($re, (string) $s); }

// ---------- Scores ----------
function score_builtin(array $r): array {
  $checks = [
    ['ok' => (string) $r['title'] !== '', 'w' => 3, 'text' => 'Has an SEO title'],
    ['ok' => len_ok(mlen($r['title']), 30, 65), 'w' => 2, 'text' => 'Title is 30–65 characters'],
    ['ok' => (string) $r['description'] !== '', 'w' => 3, 'text' => 'Has a meta description'],
    ['ok' => len_ok(mlen($r['description']), 110, 165), 'w' => 2, 'text' => 'Description is 110–165 characters'],
    ['ok' => !(int) $r['noindex'], 'w' => 4, 'text' => 'Visible to Google'],
    ['ok' => (string) $r['og_image'] !== '' || $r['path'] !== '/', 'w' => 1, 'text' => 'Has a share image'],
  ];
  return ['score' => ss_pct($checks), 'checks' => $checks];
}

function score_post(array $p): array {
  $title = $p['meta_title'] ?: $p['title']; $desc = (string) $p['meta_description'];
  $kw = mb_strtolower(trim((string) $p['focus_keyword']));
  $content = (string) $p['content'];
  $n = word_count($content);
  $h2 = count_re('/<h2/i', $content);
  $internal = count_re('/href="\/(?!\/)/i', $content);
  $external = count_re('/href="https?:\/\//i', $content);
  $imgsNoAlt = count_re('/<img(?![^>]*\balt="[^"]+")[^>]*>/i', $content);
  $has = function (string $hay) use ($kw) { return $kw !== '' && str_contains(mb_strtolower($hay), $kw); };
  $checks = [
    ['ok' => len_ok(mlen($title), 30, 65), 'w' => 2, 'text' => 'SEO title is 30–65 characters', 'key' => 'title'],
    ['ok' => len_ok(mlen($desc), 110, 165), 'w' => 2, 'text' => 'Meta description is 110–165 characters', 'key' => 'desc'],
    ['ok' => $n >= 600, 'w' => 4, 'text' => 'At least 600 words', 'key' => 'words'],
    ['ok' => $h2 >= 2, 'w' => 1, 'text' => 'Two or more H2 headings', 'key' => 'h2'],
    ['ok' => $internal >= 2, 'w' => 2, 'text' => 'Links to 2+ pages on your site', 'key' => 'internal'],
    ['ok' => $external >= 1, 'w' => 1, 'text' => 'Links to an official source (e.g. GOV.UK)', 'key' => 'external'],
    ['ok' => $p['cover_image'] && $p['cover_alt'], 'w' => 1, 'text' => 'Cover image with alt text', 'key' => 'cover'],
    ['ok' => $imgsNoAlt === 0, 'w' => 1, 'text' => 'All images have alt text', 'key' => 'alt'],
    ['ok' => $kw !== '', 'w' => 1, 'text' => 'Has a focus keyword', 'key' => 'kw'],
    ['ok' => $has($title), 'w' => 2, 'text' => 'Keyword in the SEO title', 'key' => 'kwtitle'],
    ['ok' => $has($desc), 'w' => 1, 'text' => 'Keyword in the description', 'key' => 'kwdesc'],
    ['ok' => $has(mb_substr(strip_html($content), 0, 700)), 'w' => 1, 'text' => 'Keyword in the first paragraph', 'key' => 'kwintro'],
    ['ok' => count(parse_faq($p['faq'])) >= 2, 'w' => 1, 'text' => 'Has an FAQ section (2+ questions)', 'key' => 'faq'],
    ['ok' => !(int) $p['noindex'], 'w' => 4, 'text' => 'Visible to Google', 'key' => 'noindex'],
  ];
  foreach ($checks as &$c) $c['ok'] = (bool) $c['ok'];
  return ['score' => ss_pct($checks), 'checks' => $checks, 'words' => $n];
}

function score_page(array $p): array {
  $title = $p['meta_title'] ?: $p['title']; $desc = (string) $p['meta_description'];
  $content = (string) $p['content'];
  $n = word_count($content);
  $checks = [
    ['ok' => len_ok(mlen($title), 30, 65), 'w' => 2, 'text' => 'SEO title is 30–65 characters'],
    ['ok' => len_ok(mlen($desc), 110, 165), 'w' => 2, 'text' => 'Meta description is 110–165 characters'],
    ['ok' => $n >= 400, 'w' => 3, 'text' => 'At least 400 words'],
    ['ok' => count_re('/<h2/i', $content) >= 2, 'w' => 1, 'text' => 'Two or more H2 headings'],
    ['ok' => count_re('/href="\/(?!\/)/i', $content) >= 1, 'w' => 1, 'text' => 'Links to other pages on your site'],
    ['ok' => count(parse_faq($p['faq'])) >= 2, 'w' => 1, 'text' => 'Has an FAQ section'],
    ['ok' => !(int) $p['noindex'], 'w' => 4, 'text' => 'Visible to Google'],
  ];
  return ['score' => ss_pct($checks), 'checks' => $checks, 'words' => $n];
}

function site_checks(): array {
  $st = settings();
  return [
    ['ok' => $st['site_url'] !== '', 'w' => 4, 'text' => 'Domain set'],
    ['ok' => str_starts_with($st['site_url'], 'https:'), 'w' => 2, 'text' => 'HTTPS'],
    ['ok' => $st['gsc_verification'] !== '', 'w' => 4, 'text' => 'Search Console verified'],
    ['ok' => $st['ga4_id'] !== '', 'w' => 1, 'text' => 'Google Analytics'],
    ['ok' => count(social_profiles()) > 0, 'w' => 1, 'text' => 'Social profiles linked'],
    ['ok' => ($st['address_city'] . $st['address_street']) !== '', 'w' => 2, 'text' => 'Business address'],
    ['ok' => $st['author_bio'] !== '', 'w' => 1, 'text' => 'Author bio'],
    ['ok' => $st['force_canonical_host'] === '1', 'w' => 1, 'text' => 'Main domain enforced'],
  ];
}

// ---------- Whole-site summary ----------
function seo_summary(): array {
  static $cache = null;
  if ($cache) return $cache;
  $built = array_map(fn($r) => $r + score_builtin($r), rows('SELECT * FROM seo_pages ORDER BY sort'));
  $posts = array_map(fn($p) => $p + score_post($p), rows("SELECT * FROM posts WHERE status = 'published'"));
  $pages = array_map(fn($p) => $p + score_page($p), rows("SELECT * FROM pages WHERE status = 'published'"));
  $avg = fn(array $l) => $l ? (int) round(array_sum(array_column($l, 'score')) / count($l)) : null;
  $nf = (int) val('SELECT COUNT(*) FROM not_found WHERE hits >= 2');
  $titles = [];
  foreach (array_merge(array_column($built, 'title'), array_map(fn($p) => $p['meta_title'] ?: $p['title'], $posts), array_map(fn($p) => $p['meta_title'] ?: $p['title'], $pages)) as $t) {
    if ($t) $titles[$t] = ($titles[$t] ?? 0) + 1;
  }
  $dupes = count(array_filter($titles, fn($n) => $n > 1));
  $tech = [
    ['ok' => true, 'w' => 2, 'text' => 'Sitemap, robots.txt and structured data'],
    ['ok' => !$dupes, 'w' => 2, 'text' => 'Unique page titles'],
    ['ok' => !$nf, 'w' => 1, 'text' => 'No repeated broken links'],
  ];
  $site = site_checks();
  $areas = array_values(array_filter([
    ['key' => 'site', 'name' => 'Site setup', 'score' => ss_pct($site), 'href' => '/admin/settings'],
    ['key' => 'main', 'name' => 'Main pages', 'score' => $avg($built), 'href' => '/admin/pages'],
    ['key' => 'posts', 'name' => 'Blog posts', 'score' => $avg($posts), 'href' => '/admin/posts', 'count' => count($posts)],
    ['key' => 'pages', 'name' => 'Custom pages', 'score' => $avg($pages), 'href' => '/admin/pages', 'count' => count($pages)],
    ['key' => 'tech', 'name' => 'Technical', 'score' => ss_pct($tech), 'href' => '/admin/audit'],
  ], fn($a) => $a['score'] !== null));
  // Overall: weighted toward setup and content
  $weights = ['site' => 3, 'main' => 2, 'posts' => 3, 'pages' => 1, 'tech' => 1];
  $wsum = 0; $tot = 0;
  foreach ($areas as $a) { $wsum += $weights[$a['key']]; $tot += $a['score'] * $weights[$a['key']]; }
  $overall = (int) round($tot / max($wsum, 1));
  return $cache = ['overall' => $overall, 'areas' => $areas, 'built' => $built, 'posts' => $posts, 'pages' => $pages, 'site' => $site, 'dupes' => $dupes, 'nf' => $nf];
}

// ---------- Suggestions ----------
const TOPICS = [
  ['study', 'Study in the UK', ['university', 'student visa', 'study'], ['UK Student visa documents checklist', 'How much it really costs to study in London vs other UK cities', 'How to write a UK personal statement that stands out']],
  ['scholarships', 'Study in the UK', ['scholarship', 'chevening', 'commonwealth', 'funding'], ['Chevening scholarship: who qualifies and how to apply', 'Fully funded UK scholarships for international students', 'How to write a winning scholarship essay']],
  ['employment', 'Work in the UK', ['skilled worker', 'sponsor', 'job'], ['Skilled Worker visa salary rules explained', 'Which UK jobs are eligible for sponsorship', 'How to tailor your CV for UK sponsored jobs']],
  ['career', 'Careers', ['interview', 'linkedin', 'cv'], ['How to answer competency questions in UK interviews', 'How to optimise your LinkedIn profile for UK recruiters', 'How to write a UK cover letter']],
  ['business', 'Business in the UK', ['company', 'business', 'companies house'], ['How to register a UK limited company as a non-resident', 'UK business bank accounts for overseas founders', 'How to write a UK business plan']],
  ['innovator', 'Business in the UK', ['innovator', 'founder', 'endorsement'], ['Innovator Founder visa: what endorsing bodies look for', 'Innovator Founder vs other UK business routes', 'Common reasons Innovator Founder applications fail']],
  ['global-talent', 'Work in the UK', ['global talent', 'tech nation', 'researcher'], ['Global Talent visa: evidence checklist for digital technology', 'Global Talent visa for researchers and academics', 'How to get strong recommendation letters for Global Talent']],
  ['immigration', 'Visas', ['graduate route', 'visa', 'dependant'], ['Graduate route: how it works after your degree', 'Bringing dependants to the UK: what to know', 'How to check an immigration adviser is regulated']],
];

function seo_suggestions(): array {
  $S = seo_summary(); $st = settings(); $out = [];
  $add = function (string $impact, string $title, string $detail, string $href, string $action = 'Fix') use (&$out) {
    $out[] = ['impact' => $impact, 'title' => $title, 'detail' => $detail, 'href' => $href, 'action' => $action];
  };

  // 1. Foundations
  if ($st['site_url'] === '') $add('High', 'Set your website address (domain)', 'Canonical links, the sitemap and social previews all use it. Without it Google may index the wrong address.', '/admin/settings#general', 'Add domain');
  if ($st['gsc_verification'] === '') $add('High', 'Connect Google Search Console', 'It shows which searches bring people to you and alerts you to indexing problems. Then submit your sitemap there.', '/admin/settings#search', 'Connect');
  if (($st['address_city'] . $st['address_street']) === '') $add('High', 'Add your business address and create a Google Business Profile', 'Local results ("visa consultant near me") rely on a matching name, address and phone number on your site and your Google profile.', '/admin/settings#local', 'Add address');
  if ($S['dupes']) $add('High', 'Give every page a unique title', $S['dupes'] . ' title' . ($S['dupes'] === 1 ? ' is' : 's are') . ' used on more than one page, which makes pages compete with each other.', '/admin/audit', 'Review');
  foreach ($S['built'] as $b) if ((int) $b['noindex']) $add('High', '"' . $b['label'] . '" is hidden from Google', 'Untick "Hide from Google" unless you meant to.', '/admin/pages/site?path=' . rawurlencode($b['path']), 'Open');
  if ($S['nf']) $add('Medium', 'Redirect broken links', $S['nf'] . ' missing address' . ($S['nf'] === 1 ? ' has' : 'es have') . ' been visited more than once. Redirect them to the right page.', '/admin/404s', 'Open 404 monitor');

  // 2. Content quality: each post
  $posts = $S['posts'];
  usort($posts, fn($a, $b) => $a['score'] <=> $b['score']);
  foreach ($posts as $p) {
    $href = '/admin/posts/' . $p['id'];
    $c = []; foreach ($p['checks'] as $x) $c[$x['key']] = $x['ok'];
    if (!$c['words']) $add($p['words'] < 400 ? 'High' : 'Medium', 'Expand "' . truncate($p['title'], 48) . '"', $p['words'] . ' words now. Aim for 600–1,200: add a worked example, common mistakes, and a short FAQ. Longer, more useful articles rank far better.', $href, 'Edit post');
    if (!$c['internal']) $add('Medium', 'Add internal links to "' . truncate($p['title'], 40) . '"', 'Link to the matching service and to 1–2 related articles. It helps Google understand your site and keeps readers moving towards booking.', $href, 'Edit post');
    if (!$c['kwtitle'] && $p['focus_keyword']) $add('Medium', 'Put "' . $p['focus_keyword'] . '" in the title of "' . truncate($p['title'], 36) . '"', 'The main search phrase should appear in the SEO title, ideally near the start.', $href, 'Edit post');
    if (!$c['kw']) $add('Low', 'Choose a focus keyword for "' . truncate($p['title'], 40) . '"', 'Pick the one phrase people would search to find this article, then use it in the title, description and first paragraph.', $href, 'Edit post');
    if (!$c['faq']) $add('Low', 'Add an FAQ to "' . truncate($p['title'], 40) . '"', 'Two or three short questions and answers can appear directly in Google results.', $href, 'Edit post');
    if (!$c['desc']) $add('Medium', 'Rewrite the meta description of "' . truncate($p['title'], 36) . '"', 'Aim for 110–165 characters that say what the reader will learn and include the keyword.', $href, 'Edit post');
    if (!$c['external']) $add('Low', 'Cite an official source in "' . truncate($p['title'], 40) . '"', 'A link to GOV.UK or the relevant official body builds trust for visa and immigration topics.', $href, 'Edit post');
  }

  // 3. Content strategy
  $published = count($S['posts']);
  if ($published < 10) $add('High', 'Publish more articles', 'You have ' . $published . '. Aim for 10 well-written guides, then 2–4 new ones a month. Each article is another way for people to find you on Google.', '/admin/posts/new', 'Write a post');
  $allText = mb_strtolower(implode(' | ', array_map(fn($p) => $p['title'] . ' ' . $p['tags'] . ' ' . $p['category'], $S['posts'])));
  $gaps = array_filter(TOPICS, function ($t) use ($allText) { foreach ($t[2] as $k) if (str_contains($allText, $k)) return false; return true; });
  foreach (array_slice(array_values($gaps), 0, 3) as $t) $add('Medium', 'Write about: ' . $t[3][0], 'You don\'t have an article on this topic yet, and it matches your "' . $t[1] . '" service. Other ideas: ' . implode('; ', array_slice($t[3], 1)) . '.', '/admin/posts/new', 'Write it');
  if (!$S['pages']) $add('Medium', 'Create landing pages for your main services or cities', 'For example "Student visa help for Pakistani students" or "UK Skilled Worker job search support". Pages focused on one search do better than one page covering everything.', '/admin/pages/new', 'Create page');

  // 4. Trust and reach
  if ($st['author_bio'] === '') $add('Medium', 'Write your author bio', 'Shown under every article. Google rewards content from people with real experience, so mention yours.', '/admin/settings#author', 'Write bio');
  if (!social_profiles()) $add('Low', 'Link your social profiles', 'It helps Google connect your business across the web and adds icons to your footer.', '/admin/settings#social', 'Add links');
  if ($st['ga4_id'] === '') $add('Low', 'Add Google Analytics (optional)', 'The built-in analytics already counts visits. GA4 adds more detail if you want it.', '/admin/settings#search', 'Add');
  if ($st['site_url'] !== '' && $st['force_canonical_host'] !== '1') $add('Low', 'Enforce your main domain', 'Turn on "Always use the main website address" so Google sees one version of each page.', '/admin/settings#advanced', 'Turn on');
  $add('Low', 'Get links from other websites', 'Ask universities, partners, community groups and directories to link to you. Links from trusted sites are one of the strongest ranking signals.', '', 'Tip');

  $order = ['High' => 0, 'Medium' => 1, 'Low' => 2];
  $i = 0;
  foreach ($out as &$x) $x['_i'] = $i++;
  unset($x);
  usort($out, fn($a, $b) => [$order[$a['impact']], $a['_i']] <=> [$order[$b['impact']], $b['_i']]);
  return $out;
}
