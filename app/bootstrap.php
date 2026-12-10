<?php
declare(strict_types=1);

define('ROOT', dirname(__DIR__));
define('APP', __DIR__);
define('UPLOAD_DIR', ROOT . '/uploads');
define('ASSET_VERSION','70');

if (!is_file(ROOT . '/config.php')) { require APP . '/setup.php'; }
require ROOT . '/config.php';

ini_set('display_errors', DEBUG ? '1' : '0');
error_reporting(E_ALL);
date_default_timezone_set('UTC');
mb_internal_encoding('UTF-8');

// ---------- Database ----------
function db(): PDO {
  static $pdo = null;
  if ($pdo) return $pdo;
  try {
    $pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS, [
      PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
      PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    $pdo->exec("SET time_zone = '+00:00'");
  } catch (PDOException $e) {
    http_response_code(503);
    header('Content-Type: text/html; charset=utf-8');
    echo '<!doctype html><meta charset="utf-8"><title>Database not connected</title><div style="font:16px/1.6 system-ui;max-width:640px;margin:60px auto;padding:0 20px">'
      . '<h1 style="font-size:1.4rem">The website can\'t connect to its database</h1>'
      . '<p>Open <b>config.php</b> and check <b>DB_NAME</b>, <b>DB_USER</b> and <b>DB_PASS</b> match the MySQL database in hPanel → Databases. '
      . 'Also make sure <b>database.sql</b> has been imported in phpMyAdmin.</p>'
      . (DEBUG ? '<pre style="white-space:pre-wrap;background:#f4f4f4;padding:12px">' . htmlspecialchars($e->getMessage()) . '</pre>' : '')
      . '</div>';
    exit;
  }
  return $pdo;
}
function q(string $sql, array $args = []): PDOStatement { $st = db()->prepare($sql); $st->execute($args); return $st; }
function rows(string $sql, array $args = []): array { return q($sql, $args)->fetchAll(); }
function row(string $sql, array $args = []): ?array { $r = q($sql, $args)->fetch(); return $r === false ? null : $r; }
function val(string $sql, array $args = []) { $v = q($sql, $args)->fetchColumn(); return $v === false ? null : $v; }
function insert_id(): int { return (int) db()->lastInsertId(); }

// ---------- Settings ----------
function settings(bool $fresh = false): array {
  static $cache = null;
  if ($cache === null || $fresh) {
    $cache = [];
    foreach (rows('SELECT setting_key, setting_value FROM settings') as $r) $cache[$r['setting_key']] = (string) $r['setting_value'];
    if (!isset($cache['brand_v4']) || !isset($cache['seo_v5'])) {
      if (!isset($cache['brand_v4'])) brand_rename();
      if (!isset($cache['seo_v5'])) seo_update_v5();
      $cache = [];
      foreach (rows('SELECT setting_key, setting_value FROM settings') as $r) $cache[$r['setting_key']] = (string) $r['setting_value'];
    }
    $cache += [
      'site_name' => 'Platinum Pathway Services', 'site_url' => '', 'default_og_image' => '/assets/img/hero-video-poster.jpg',
      'contact_email' => '', 'contact_phone' => '', 'notify_email' => '', 'gsc_verification' => '', 'bing_verification' => '', 'ga4_id' => '',
      'head_code' => '', 'body_code' => '', 'posts_per_page' => '9', 'social_linkedin' => '', 'social_facebook' => '', 'social_instagram' => '',
      'social_youtube' => '', 'social_x' => '', 'social_tiktok' => '', 'twitter_handle' => '', 'address_street' => '', 'address_city' => 'Manchester',
      'address_postcode' => '', 'address_country' => 'GB', 'opening_hours' => '', 'author_bio' => '', 'force_canonical_host' => '0',
      'indexnow_enabled' => '1', 'indexnow_key' => '',
    ];
  }
  return $cache;
}
// One-time rename of the business in existing data: Muhammad Hilal -> Platinum Pathway Services
function brand_rename(): void {
  $n = 'Platinum Pathway Services';
  $pairs = [['Muhammad Hilal Global Consultancy', $n], ['Muhammad Hilal Consultancy', $n], ['Muhammad Hilal Blog', $n . ' Blog'], ['MH Consultancy', $n], ['Muhammad Hilal', $n], ['| MH', '| ' . $n]];
  $cols = [['settings', 'setting_value'], ['seo_pages', 'title'], ['seo_pages', 'description'], ['posts', 'author_name'], ['posts', 'meta_title'], ['posts', 'meta_description'], ['pages', 'meta_title'], ['pages', 'meta_description']];
  foreach ($cols as [$t, $c]) {
    foreach ($pairs as [$a, $b]) {
      try { q("UPDATE `$t` SET `$c` = REPLACE(`$c`, ?, ?) WHERE `$c` LIKE ?", [$a, $b, '%' . $a . '%']); } catch (Throwable $e) {}
    }
  }
  // content fixes: nine services, fully funded programmes, office in Manchester
  $fixes = [
    ["UPDATE seo_pages SET description = ? WHERE path = '/services' AND description LIKE 'Eight UK services%'", ['Nine UK services: study and fully funded programmes, Skilled Worker job search, career coaching, business setup, research and publication, Innovator Founder and Global Talent guidance.']],
    ["UPDATE posts SET content = REPLACE(content, '>scholarships service</a>', '>fully funded programmes service</a>')", []],
    ["UPDATE seo_pages SET description = REPLACE(description, 'fully funded programmes', 'fully funded programmes')", []],
    ["UPDATE seo_pages SET title = REPLACE(title, 'fully funded programmes', 'fully funded programmes')", []],
    ["INSERT INTO settings (setting_key, setting_value) VALUES ('address_city', 'Manchester') ON DUPLICATE KEY UPDATE setting_value = IF(setting_value = '', 'Manchester', setting_value)", []],
    ["INSERT INTO settings (setting_key, setting_value) VALUES ('address_country', 'GB') ON DUPLICATE KEY UPDATE setting_value = IF(setting_value = '', 'GB', setting_value)", []],
  ];
  foreach ($fixes as [$sql, $args]) { try { q($sql, $args); } catch (Throwable $e) {} }
  try { q("INSERT INTO settings (setting_key, setting_value) VALUES ('brand_v4', '1') ON DUPLICATE KEY UPDATE setting_value = '1'"); } catch (Throwable $e) {}
}
// One-time SEO update (education consultancy keywords, new service page links).
// Only rows that still hold the original text are changed, so edits made in the admin are kept.
function seo_update_v5(): void {
  $meta = [
    ['/', 'UK Study, Work & Business Consultancy | Platinum Pathway Services', 'Education Consultancy in Manchester, UK | Platinum Pathway Services',
      'Manchester education consultancy for UK university admissions, fully funded programmes, research support, sponsored jobs and business setup. Honest advice.'],
    ['/about', 'About Us | Platinum Pathway Services', 'About Us: Education Consultancy in Manchester | Platinum Pathway Services',
      'An education consultancy in Manchester helping students, professionals and founders study, work and do business in the UK. Honest advice, no false promises.'],
    ['/services', 'Our Services: UK Study, Jobs & Business | Platinum Pathway Services', 'Education Consultancy Services in the UK | Platinum Pathway Services', null],
    ['/contact', 'Contact Us: Book a UK Consultation | Platinum Pathway Services', 'Contact Us: Book an Education Consultation | Platinum Pathway Services', null],
  ];
  foreach ($meta as [$path, $oldTitle, $title, $desc]) {
    try {
      q('UPDATE seo_pages SET title = ? WHERE path = ? AND title = ?', [$title, $path, $oldTitle]);
      if ($desc) q('UPDATE seo_pages SET description = ? WHERE path = ? AND title = ?', [$desc, $path, $title]);
    } catch (Throwable $e) {}
  }
  // Blog links that pointed at sections of /services now go to the service's own page
  $links = ['study' => 'uk-university-admissions', 'scholarships' => 'fully-funded-programmes', 'employment' => 'skilled-worker-jobs', 'career' => 'career-coaching',
    'business' => 'business-consultation', 'innovator' => 'innovator-founder-visa', 'global-talent' => 'global-talent-visa', 'immigration' => 'uk-immigration-routes', 'research' => 'research-and-publication'];
  foreach ($links as $a => $slug) {
    try { q('UPDATE posts SET content = REPLACE(content, ?, ?) WHERE content LIKE ?', ['/services#' . $a . '"', '/services/' . $slug . '"', '%/services#' . $a . '"%']); } catch (Throwable $e) {}
  }
  try { q("INSERT INTO settings (setting_key, setting_value) VALUES ('seo_v5', '1') ON DUPLICATE KEY UPDATE setting_value = '1'"); } catch (Throwable $e) {}
}
function setting(string $k): string { return settings()[$k] ?? ''; }
function save_settings(array $vals): void {
  $st = db()->prepare('INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)');
  db()->beginTransaction();
  foreach ($vals as $k => $v) $st->execute([$k, (string) $v]);
  db()->commit();
  settings(true);
}
function log_activity(?int $userId, string $action, string $detail = ''): void {
  q('INSERT INTO activity (user_id, action, detail) VALUES (?, ?, ?)', [$userId, $action, mb_substr($detail, 0, 250)]);
}

// ---------- Request ----------
function req_path(): string {
  $p = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
  $p = rawurldecode($p);
  return $p === '' ? '/' : $p;
}
function req_method(): string { return strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET'); }
function is_https(): bool {
  return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https')
    || (($_SERVER['SERVER_PORT'] ?? '') == 443);
}
function client_ip(): string { return (string) ($_SERVER['HTTP_CF_CONNECTING_IP'] ?? $_SERVER['REMOTE_ADDR'] ?? ''); }
function get(string $k): string { $v = $_GET[$k] ?? ''; return is_string($v) ? trim($v) : ''; }
function post(string $k): string { $v = $_POST[$k] ?? ''; return is_string($v) ? trim($v) : ''; }
function checkbox($v): int { return in_array($v, ['on', '1', 1, true], true) ? 1 : 0; }

// ---------- Responses ----------
function e($s): string { return htmlspecialchars((string) $s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function redirect(string $url, int $code = 302): never { header('Location: ' . $url, true, $code); exit; }
function back(string $url, string $msg = ''): never {
  redirect($url . ($msg !== '' ? (str_contains($url, '?') ? '&' : '?') . 'msg=' . rawurlencode($msg) : ''));
}
function json_out($data, int $code = 200): never {
  http_response_code($code);
  header('Content-Type: application/json; charset=utf-8');
  echo json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
  exit;
}
function text_out(string $body, string $type = 'text/plain; charset=utf-8'): never {
  header('Content-Type: ' . $type);
  echo $body;
  exit;
}

// Values every template can use
function view_globals(): array {
  static $g = null;
  if ($g === null) {
    $g = [
      'settings' => settings(),
      'site' => ['name' => setting('site_name'), 'url' => site_url()],
      'currentPath' => req_path(),
      'assetVersion' => ASSET_VERSION,
      'user' => current_user(),
      'csrfToken' => csrf_token(),
    ];
  }
  return $g;
}
function render(string $view, array $vars = [], int $status = 200): never {
  http_response_code($status);
  header('Content-Type: text/html; charset=utf-8');
  echo render_to_string($view, $vars);
  exit;
}
function render_to_string(string $view, array $vars = []): string {
  extract(array_merge(view_globals(), $vars), EXTR_SKIP);
  ob_start();
  include APP . '/views/' . $view . '.php';
  return (string) ob_get_clean();
}

// ---------- Simple rate limiting (stored in the database) ----------
function rate_limited(string $bucket, int $limit, int $windowSeconds): bool {
  $key = substr($bucket . ':' . hash('sha256', client_ip()), 0, 190);
  $now = time();
  $r = row('SELECT hits, reset_at FROM rate_limits WHERE rl_key = ?', [$key]);
  if (!$r || (int) $r['reset_at'] < $now) {
    q('REPLACE INTO rate_limits (rl_key, hits, reset_at) VALUES (?, 1, ?)', [$key, $now + $windowSeconds]);
    if (mt_rand(1, 50) === 1) q('DELETE FROM rate_limits WHERE reset_at < ?', [$now]);
    return false;
  }
  if ((int) $r['hits'] >= $limit) return true;
  q('UPDATE rate_limits SET hits = hits + 1 WHERE rl_key = ?', [$key]);
  return false;
}

require APP . '/util.php';
require APP . '/sanitize.php';
require APP . '/auth.php';
require APP . '/seo.php';
