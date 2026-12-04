<?php
declare(strict_types=1);
// Admin sign-in with PHP sessions. The session cookie is only started on /admin pages,
// so public pages stay cookie-free.

const SESSION_DAYS = 7;

function session_begin(): void {
  if (session_status() === PHP_SESSION_ACTIVE) return;
  session_name('mh_sid');
  session_set_cookie_params([
    'lifetime' => SESSION_DAYS * 86400, 'path' => '/', 'secure' => is_https(), 'httponly' => true, 'samesite' => 'Lax',
  ]);
  ini_set('session.gc_maxlifetime', (string) (SESSION_DAYS * 86400));
  ini_set('session.use_strict_mode', '1');
  session_start();
}

// Starts the session only if the browser already has one (so public pages don't set cookies)
function session_resume(): void {
  if (session_status() !== PHP_SESSION_ACTIVE && !empty($_COOKIE['mh_sid'])) session_begin();
}

function current_user(): ?array {
  static $user = false;
  if ($user !== false) return $user;
  $user = null;
  session_resume();
  $uid = (int) ($_SESSION['uid'] ?? 0);
  if ($uid && (int) ($_SESSION['expires'] ?? 0) > time()) {
    $u = row('SELECT id, email, name, role FROM users WHERE id = ?', [$uid]);
    if ($u) { $u['id'] = (int) $u['id']; $user = $u; }
  }
  return $user;
}

function csrf_token(): string {
  if (session_status() !== PHP_SESSION_ACTIVE) return '';
  if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(24));
  return (string) $_SESSION['csrf'];
}

function csrf_valid(): bool {
  $sent = (string) ($_POST['_csrf'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
  $have = session_status() === PHP_SESSION_ACTIVE ? (string) ($_SESSION['csrf'] ?? '') : '';
  return $have !== '' && hash_equals($have, $sent);
}

function login_user(int $userId): void {
  session_begin();
  session_regenerate_id(true);
  $_SESSION['uid'] = $userId;
  $_SESSION['expires'] = time() + SESSION_DAYS * 86400;
  $_SESSION['csrf'] = bin2hex(random_bytes(24));
  q('UPDATE users SET last_login_at = UTC_TIMESTAMP() WHERE id = ?', [$userId]);
}

function logout_user(): void {
  session_resume();
  $_SESSION = [];
  if (session_status() === PHP_SESSION_ACTIVE) {
    $p = session_get_cookie_params();
    setcookie(session_name(), '', ['expires' => time() - 3600, 'path' => '/', 'secure' => $p['secure'], 'httponly' => true, 'samesite' => 'Lax']);
    session_destroy();
  }
}

function hash_password(string $pw): string { return password_hash($pw, PASSWORD_BCRYPT, ['cost' => 12]); }
function check_password(string $pw, string $hash): bool {
  // Hashes made by the old Node.js site start with $2b$ / $2a$; PHP reads them as $2y$
  if (str_starts_with($hash, '$2b$') || str_starts_with($hash, '$2a$')) $hash = '$2y$' . substr($hash, 4);
  return password_verify($pw, $hash);
}
