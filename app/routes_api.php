<?php
declare(strict_types=1);

$clip = fn($v, int $n) => mb_substr(trim(is_string($v) ? $v : ''), 0, $n);

// Contact form → saved as a lead (Admin → Enquiries), plus optional email alert
if ($path === '/api/contact' && $method === 'POST') {
  require_once APP . '/mailer.php';
  $b = json_decode((string) file_get_contents('php://input'), true);
  if (!is_array($b)) $b = $_POST;
  if (!empty($b['website'])) json_out(['ok' => true]); // honeypot: bots fill hidden fields
  if (rate_limited('contact', 8, 15 * 60)) json_out(['ok' => false, 'error' => 'Too many messages. Please try again a little later, or contact us on WhatsApp.'], 429);
  $SERVICES = ['business', 'employment', 'study', 'scholarships', 'research', 'courses', 'innovator', 'global-talent', 'career', 'immigration', 'general'];
  $lead = [
    'name' => $clip($b['name'] ?? '', 120), 'email' => $clip($b['email'] ?? '', 160), 'phone' => $clip($b['phone'] ?? '', 40), 'country' => $clip($b['country'] ?? '', 80),
    'service' => in_array($b['service'] ?? '', $SERVICES, true) ? $b['service'] : '', 'message' => $clip($b['message'] ?? '', 5000), 'source_page' => $clip($b['source_page'] ?? '', 200),
  ];
  $errors = [];
  if ($lead['name'] === '') $errors[] = 'Please enter your name.';
  if (!preg_match('/^[^\s@]+@[^\s@]+\.[^\s@]+$/', $lead['email'])) $errors[] = 'Please enter a valid email address.';
  if ($lead['message'] === '') $errors[] = 'Please add a short message.';
  if (empty($b['consent'])) $errors[] = 'Please tick the consent box.';
  if ($errors) json_out(['ok' => false, 'error' => implode(' ', $errors)], 400);
  q('INSERT INTO leads (name, email, phone, country, service, message, source_page, ip, user_agent) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)',
    [$lead['name'], $lead['email'], $lead['phone'], $lead['country'], $lead['service'], $lead['message'], $lead['source_page'], client_ip(), $clip($_SERVER['HTTP_USER_AGENT'] ?? '', 300)]);
  $id = insert_id();
  // Send the reply to the browser first, then email (so the visitor isn't kept waiting)
  $json = json_encode(['ok' => true, 'id' => $id]);
  http_response_code(200);
  header('Content-Type: application/json; charset=utf-8');
  header('Content-Length: ' . strlen($json));
  echo $json;
  if (function_exists('fastcgi_finish_request')) fastcgi_finish_request(); elseif (function_exists('litespeed_finish_request')) litespeed_finish_request(); else flush();
  notify_new_lead($lead);
  exit;
}

// Read-only JSON feed of published posts
if ($path === '/api/posts' && $method === 'GET') {
  $limit = min(50, max(1, (int) get('limit') ?: 10));
  $posts = rows("SELECT title, slug, excerpt, cover_image, category, tags, published_at, updated_at FROM posts WHERE status = 'published' AND published_at <= UTC_TIMESTAMP() ORDER BY published_at DESC LIMIT " . $limit);
  foreach ($posts as &$p) { $p['url'] = abs_url('/blog/' . $p['slug']); $p['cover_image'] = abs_url($p['cover_image']); }
  json_out(['site' => setting('site_name'), 'posts' => $posts]);
}

json_out(['error' => 'Not found'], 404);
