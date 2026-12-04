<?php
declare(strict_types=1);
// Privacy-friendly analytics, stored in your own database.
// - No cookies and nothing stored in the visitor's browser
// - No IP addresses stored: each visitor is a one-way hash of (daily secret + IP + browser), which changes every day
// - Bots, crawlers and signed-in admins are not counted

const BOT_RE = '/bot|crawl|spider|slurp|bingpreview|mediapartners|facebookexternalhit|whatsapp|telegram|discord|skype|preview|headless|lighthouse|pagespeed|gtmetrix|pingdom|uptime|monitor|curl|wget|python|axios|node-fetch|undici|go-http|java\/|okhttp|libwww|scrapy|httpclient/i';

function analytics_salt(string $day): string {
  if (setting('analytics_salt_day') !== $day) {
    save_settings(['analytics_salt_day' => $day, 'analytics_salt' => bin2hex(random_bytes(16))]);
    if (mt_rand(1, 10) === 1) q('DELETE FROM page_views WHERE vday < UTC_DATE() - INTERVAL 400 DAY'); // keep 13 months
  }
  return setting('analytics_salt');
}

function source_name(string $host): string {
  if ($host === '') return 'Direct';
  $map = [
    ['/(^|\.)google\./', 'Google'], ['/(^|\.)bing\.com$/', 'Bing'], ['/duckduckgo/', 'DuckDuckGo'], ['/(^|\.)yahoo\./', 'Yahoo'], ['/(^|\.)yandex\./', 'Yandex'],
    ['/(^|\.)(facebook|fb)\.com$|^l\.facebook|^m\.facebook|^lm\.facebook/', 'Facebook'], ['/instagram/', 'Instagram'], ['/(^|\.)linkedin\.com$|^lnkd\.in$/', 'LinkedIn'],
    ['/whatsapp/', 'WhatsApp'], ['/(^|\.)(t\.co|twitter\.com|x\.com)$/', 'X (Twitter)'], ['/youtube/', 'YouTube'], ['/tiktok/', 'TikTok'], ['/reddit/', 'Reddit'],
    ['/chatgpt|openai/', 'ChatGPT'], ['/perplexity/', 'Perplexity'], ['/gemini\.google|bard\.google/', 'Gemini'],
  ];
  foreach ($map as [$re, $name]) if (preg_match($re, $host)) return $name;
  return preg_replace('/^www\./', '', $host);
}

function device_of(string $ua): string {
  if (preg_match('/ipad|tablet|kindle|silk|playbook|(android(?!.*mobile))/i', $ua)) return 'Tablet';
  if (preg_match('/mobi|iphone|ipod|android|blackberry|opera mini|iemobile/i', $ua)) return 'Mobile';
  return 'Desktop';
}

// Records one view of a public HTML page. Called just before a public page is sent.
function track_view(): void {
  try {
    if (req_method() !== 'GET' || current_user()) return;
    $ua = (string) ($_SERVER['HTTP_USER_AGENT'] ?? '');
    if ($ua === '' || preg_match(BOT_RE, $ua) || ($_SERVER['HTTP_PURPOSE'] ?? '') === 'prefetch' || !empty($_SERVER['HTTP_SEC_PURPOSE'])) return;
    $day = gmdate('Y-m-d');
    $ref = (string) ($_SERVER['HTTP_REFERER'] ?? '');
    $host = strtolower((string) parse_url($ref, PHP_URL_HOST));
    $self = strtolower(preg_replace('/:\d+$/', '', (string) ($_SERVER['HTTP_HOST'] ?? '')));
    if ($host !== '' && $host === $self) $host = '';
    $utm = strtolower(substr(get('utm_source'), 0, 40));
    $source = $utm !== '' ? source_name(str_contains($utm, '.') ? $utm : $utm . '.com') : ($host !== '' ? source_name($host) : ($ref !== '' ? 'Internal' : 'Direct'));
    $visitor = substr(hash('sha256', analytics_salt($day) . '|' . client_ip() . '|' . $ua), 0, 16);
    q('INSERT INTO page_views (vday, path, source, device, visitor) VALUES (?, ?, ?, ?, ?)', [$day, mb_substr(req_path(), 0, 190), mb_substr($source, 0, 60), device_of($ua), $visitor]);
  } catch (Throwable $e) { /* never break the page for analytics */ }
}

// ---------- Reports ----------
function an_range(int $days): array {
  $now = time();
  return ['from' => gmdate('Y-m-d', $now - ($days - 1) * 86400), 'prevFrom' => gmdate('Y-m-d', $now - (2 * $days - 1) * 86400), 'prevTo' => gmdate('Y-m-d', $now - $days * 86400)];
}
function an_totals(string $from, string $to): array {
  $r = row('SELECT COUNT(*) views, COUNT(DISTINCT CONCAT(vday, visitor)) visitors FROM page_views WHERE vday BETWEEN ? AND ?', [$from, $to]);
  return ['views' => (int) $r['views'], 'visitors' => (int) $r['visitors']];
}

function analytics_report(int $days): array {
  $r = an_range($days);
  $today = gmdate('Y-m-d');
  $cur = an_totals($r['from'], $today);
  $prev = an_totals($r['prevFrom'], $r['prevTo']);
  $byDay = [];
  foreach (rows('SELECT vday, COUNT(*) views, COUNT(DISTINCT visitor) visitors FROM page_views WHERE vday >= ? GROUP BY vday', [$r['from']]) as $x) $byDay[(string) $x['vday']] = $x;
  $series = [];
  for ($i = $days - 1; $i >= 0; $i--) {
    $d = gmdate('Y-m-d', time() - $i * 86400);
    $series[] = ['d' => $d, 'views' => (int) ($byDay[$d]['views'] ?? 0), 'visitors' => (int) ($byDay[$d]['visitors'] ?? 0)];
  }
  $leads = (int) val('SELECT COUNT(*) FROM leads WHERE DATE(created_at) >= ?', [$r['from']]);
  $contactVisitors = (int) val("SELECT COUNT(DISTINCT CONCAT(vday, visitor)) FROM page_views WHERE vday >= ? AND path = '/contact'", [$r['from']]);
  $ints = function (array $list, array $keys): array {
    foreach ($list as &$x) foreach ($keys as $k) $x[$k] = (int) $x[$k];
    return $list;
  };
  return [
    'days' => $days, 'cur' => $cur, 'prev' => $prev, 'series' => $series, 'leads' => $leads, 'contactVisitors' => $contactVisitors,
    'conversion' => $cur['visitors'] ? round($leads / $cur['visitors'] * 100, 1) : 0,
    'viewsPerVisitor' => $cur['visitors'] ? round($cur['views'] / $cur['visitors'], 1) : 0,
    'pages' => $ints(rows('SELECT path, COUNT(*) views, COUNT(DISTINCT CONCAT(vday, visitor)) visitors FROM page_views WHERE vday >= ? GROUP BY path ORDER BY views DESC LIMIT 12', [$r['from']]), ['views', 'visitors']),
    'sources' => $ints(rows("SELECT source, COUNT(DISTINCT CONCAT(vday, visitor)) visitors FROM page_views WHERE vday >= ? AND source != 'Internal' GROUP BY source ORDER BY visitors DESC LIMIT 10", [$r['from']]), ['visitors']),
    'devices' => $ints(rows('SELECT device, COUNT(DISTINCT CONCAT(vday, visitor)) visitors FROM page_views WHERE vday >= ? GROUP BY device ORDER BY visitors DESC', [$r['from']]), ['visitors']),
    'posts' => $ints(rows("SELECT v.path, p.title, COUNT(*) views FROM page_views v JOIN posts p ON v.path = CONCAT('/blog/', p.slug) WHERE v.vday >= ? GROUP BY v.path, p.title ORDER BY views DESC LIMIT 6", [$r['from']]), ['views']),
  ];
}

function views_by_path(int $days): array {
  $out = [];
  foreach (rows('SELECT path, COUNT(*) n FROM page_views WHERE vday >= ? GROUP BY path', [an_range($days)['from']]) as $x) $out[$x['path']] = (int) $x['n'];
  return $out;
}
