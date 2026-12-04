<?php
declare(strict_types=1);
// Every request that isn't a real file (images, CSS, JS) comes here.

require __DIR__ . '/app/bootstrap.php';

set_exception_handler(function (Throwable $e) {
  error_log((string) $e);
  if (!headers_sent()) { http_response_code(500); header('Content-Type: text/html; charset=utf-8'); }
  echo DEBUG ? '<pre>' . e((string) $e) . '</pre>' : 'Something went wrong. Please try again in a moment.';
});

header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('X-Frame-Options: SAMEORIGIN');

$path = req_path();
$method = req_method();

// Optional: force the main domain and HTTPS (Admin → Settings → Advanced SEO)
if (setting('force_canonical_host') === '1' && setting('site_url') !== '' && $path !== '/healthz') {
  $want = parse_url(setting('site_url'));
  $host = (string) ($_SERVER['HTTP_HOST'] ?? '');
  if (!empty($want['host']) && !preg_match('/localhost|127\.0\.0\.1/', $want['host'] . $host)) {
    $proto = is_https() ? 'https' : 'http';
    $wantHost = $want['host'] . (isset($want['port']) ? ':' . $want['port'] : '');
    if (strcasecmp($host, $wantHost) !== 0 || $proto !== ($want['scheme'] ?? 'https')) {
      redirect(($want['scheme'] ?? 'https') . '://' . $wantHost . ($_SERVER['REQUEST_URI'] ?? '/'), 301);
    }
  }
}

// Clean URLs: drop trailing slashes (except the home page)
if ($method === 'GET' && strlen($path) > 1 && str_ends_with($path, '/')) {
  $qs = $_SERVER['QUERY_STRING'] ?? '';
  redirect(rtrim($path, '/') . ($qs !== '' ? '?' . $qs : ''), 301);
}

// Redirects managed in Admin → Redirects
if ($method === 'GET') {
  $r = row('SELECT * FROM redirects WHERE from_path = ?', [$path]);
  if ($r) {
    q('UPDATE redirects SET hits = hits + 1 WHERE id = ?', [$r['id']]);
    redirect($r['to_path'], (int) $r['code'] === 302 ? 302 : 301);
  }
}

if ($path === '/admin' || str_starts_with($path, '/admin/')) { require APP . '/routes_admin.php'; exit; }
if (str_starts_with($path, '/api/')) { require APP . '/routes_api.php'; exit; }
require APP . '/routes_public.php';
