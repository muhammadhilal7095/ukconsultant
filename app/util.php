<?php
declare(strict_types=1);

function slugify(?string $s): string {
  $s = (string) $s;
  if (function_exists('transliterator_transliterate')) {
    $t = @transliterator_transliterate('Any-Latin; Latin-ASCII', $s);
    if (is_string($t)) $s = $t;
  } elseif (function_exists('iconv')) {
    $t = @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $s);
    if (is_string($t)) $s = $t;
  }
  $s = strtolower($s);
  $s = str_replace('&', ' and ', $s);
  $s = preg_replace('/[^a-z0-9]+/', '-', $s);
  $s = trim((string) $s, '-');
  $s = substr($s, 0, 80);
  return $s !== '' ? $s : 'untitled';
}

// Make a slug unique within a table (posts or pages)
function unique_slug(string $table, string $base, int $excludeId = 0): string {
  $table = $table === 'pages' ? 'pages' : 'posts';
  $root = slugify($base);
  $slug = $root;
  $n = 2;
  while (val("SELECT id FROM $table WHERE slug = ? AND id != ?", [$slug, $excludeId])) $slug = $root . '-' . $n++;
  return $slug;
}

// Slugs that would clash with the site's own addresses
const RESERVED = ['admin', 'faq', 'terms', 'api', 'blog', 'assets', 'uploads', 'about', 'services', 'uk-opportunities', 'career-resources', 'contact', 'legal',
  'sitemap.xml', 'robots.txt', 'healthz', 'admin-assets', 'app', 'index', 'config'];

function strip_html(?string $html): string {
  $t = html_entity_decode(strip_tags(preg_replace('/<(br|\/p|\/h[1-6]|\/li|\/div)[^>]*>/i', ' $0', (string) $html)), ENT_QUOTES | ENT_HTML5, 'UTF-8');
  return trim((string) preg_replace('/\s+/u', ' ', $t));
}
function word_count(?string $html): int {
  $t = strip_html($html);
  return $t === '' ? 0 : count(explode(' ', $t));
}
function reading_time(?string $html): int { return max(1, (int) round(word_count($html) / 220)); }

function to_ts($d): ?int {
  if (!$d) return null;
  $t = strtotime(str_contains((string) $d, 'T') ? (string) $d : $d . ' UTC');
  return $t === false ? null : $t;
}
function format_date($d): string { $t = to_ts($d); return $t ? gmdate('j F Y', $t) : ''; }
function to_iso($d): string { $t = to_ts($d); return $t ? gmdate('Y-m-d\TH:i:s.000\Z', $t) : ''; }

function truncate(?string $s, int $n): string {
  $s = (string) $s;
  if (mb_strlen($s) <= $n) return $s;
  $cut = mb_substr($s, 0, $n - 1);
  $cut = preg_replace('/\s+\S*$/u', '', $cut);
  return $cut . '…';
}

// FAQ text format (in the admin):
//   Q: Question one?
//   A: Answer one.
//   (blank line)
//   Q: Question two? ...
function parse_faq(?string $text): array {
  $out = [];
  foreach (preg_split('/\n\s*\n/', str_replace("\r", '', (string) $text)) as $block) {
    if (preg_match('/^\s*Q[:.]\s*([\s\S]+?)\n\s*A[:.]\s*([\s\S]+)$/i', $block, $m)) {
      $out[] = ['q' => trim((string) preg_replace('/\s+/', ' ', trim($m[1]))), 'a' => trim($m[2])];
    }
  }
  return $out;
}

// Give h2/h3 headings an id (for jump links) and build a table of contents
function add_heading_ids(?string $html): array {
  $toc = [];
  $used = [];
  $out = preg_replace_callback('/<(h[23])(\s[^>]*)?>([\s\S]*?)<\/\1>/i', function ($m) use (&$toc, &$used) {
    [$all, $tag, $attrs, $inner] = [$m[0], $m[1], $m[2] ?? '', $m[3]];
    $text = strip_html($inner);
    if ($text === '') return $all;
    $id = substr(slugify($text), 0, 60);
    if (isset($used[$id])) { $used[$id]++; $id .= '-' . $used[$id]; } else { $used[$id] = 1; }
    $toc[] = ['level' => strtolower($tag) === 'h2' ? 2 : 3, 'id' => $id, 'text' => $text];
    $clean = preg_replace('/\sid="[^"]*"/i', '', (string) $attrs);
    return "<$tag$clean id=\"$id\">$inner</$tag>";
  }, (string) $html);
  return ['html' => (string) $out, 'toc' => $toc];
}

function initials(string $s): string {
  $parts = preg_split('/\s+/', trim($s)) ?: [];
  $out = '';
  foreach ($parts as $w) if ($w !== '') $out .= mb_substr($w, 0, 1);
  return mb_strtoupper(mb_substr($out, 0, 2));
}

function now_db(): string { return gmdate('Y-m-d H:i:s'); }
