<?php
declare(strict_types=1);
// Cleans HTML from the post/page editor: only safe tags and attributes are kept.

const CLEAN_TAGS = ['h2', 'h3', 'h4', 'p', 'br', 'hr', 'strong', 'b', 'em', 'i', 'u', 's', 'a', 'ul', 'ol', 'li', 'blockquote', 'pre', 'code',
  'img', 'figure', 'figcaption', 'table', 'thead', 'tbody', 'tr', 'th', 'td', 'iframe', 'span', 'sub', 'sup'];
const CLEAN_ATTRS = [
  'a' => ['href', 'target', 'rel', 'title'],
  'img' => ['src', 'alt', 'title', 'width', 'height', 'loading'],
  'iframe' => ['src', 'width', 'height', 'allow', 'allowfullscreen', 'frameborder', 'title'],
  'span' => ['class'], 'p' => ['class'], 'h2' => ['id'], 'h3' => ['id'], 'li' => ['class'], 'pre' => ['class'],
  'td' => ['colspan', 'rowspan'], 'th' => ['colspan', 'rowspan'],
];
const CLEAN_IFRAME_HOSTS = ['www.youtube.com', 'www.youtube-nocookie.com', 'player.vimeo.com'];
// Tags removed together with everything inside them
const CLEAN_DROP = ['script', 'style', 'noscript', 'template', 'object', 'embed', 'form', 'input', 'button', 'select', 'textarea', 'svg', 'math', 'head', 'title', 'meta', 'link'];

function clean_url(string $url, bool $allowRelative = true): ?string {
  $u = trim(preg_replace('/[\x00-\x20]+/', '', $url) ?? '');
  if ($u === '') return null;
  if (preg_match('/^([a-z][a-z0-9+.-]*):/i', $u, $m)) {
    return in_array(strtolower($m[1]), ['http', 'https', 'mailto', 'tel'], true) ? trim($url) : null;
  }
  return $allowRelative ? trim($url) : null;
}

function clean_html(?string $html): string {
  $html = (string) $html;
  if (trim($html) === '') return '';
  if (!class_exists('DOMDocument')) return htmlspecialchars(strip_tags($html), ENT_QUOTES, 'UTF-8');
  $doc = new DOMDocument();
  $prev = libxml_use_internal_errors(true);
  $doc->loadHTML('<?xml encoding="UTF-8"?><html><body><div id="__root">' . $html . '</div></body></html>', LIBXML_NONET);
  libxml_clear_errors();
  libxml_use_internal_errors($prev);
  $root = $doc->getElementById('__root');
  if (!$root) return '';
  clean_children($root, $doc);
  $out = '';
  foreach ($root->childNodes as $child) $out .= $doc->saveHTML($child);
  return $out;
}

function clean_children(DOMNode $node, DOMDocument $doc): void {
  $children = [];
  foreach ($node->childNodes as $c) $children[] = $c;
  foreach ($children as $child) {
    if ($child instanceof DOMText) continue;
    if (!$child instanceof DOMElement) { $node->removeChild($child); continue; } // comments, processing instructions
    $tag = strtolower($child->tagName);
    if (in_array($tag, CLEAN_DROP, true)) { $node->removeChild($child); continue; }
    clean_children($child, $doc);
    if (!in_array($tag, CLEAN_TAGS, true)) {
      // Unknown tag: keep its contents, drop the tag itself
      while ($child->firstChild) $node->insertBefore($child->firstChild, $child);
      $node->removeChild($child);
      continue;
    }
    clean_attributes($child, $tag);
    if ($tag === 'iframe' && !$child->hasAttribute('src')) { $node->removeChild($child); continue; }
    if ($tag === 'img' && !$child->hasAttribute('src')) { $node->removeChild($child); }
  }
}

function clean_attributes(DOMElement $el, string $tag): void {
  $allowed = CLEAN_ATTRS[$tag] ?? [];
  $attrs = [];
  foreach ($el->attributes as $a) $attrs[$a->name] = $a->value;
  foreach ($attrs as $name => $value) {
    $lname = strtolower($name);
    $keep = in_array($lname, $allowed, true);
    if ($keep && in_array($lname, ['href', 'src'], true)) {
      $u = clean_url($value);
      if ($u === null) $keep = false;
      elseif ($tag === 'iframe') {
        $host = strtolower((string) parse_url($u, PHP_URL_HOST));
        $scheme = strtolower((string) parse_url($u, PHP_URL_SCHEME));
        if (!in_array($host, CLEAN_IFRAME_HOSTS, true) || !in_array($scheme, ['http', 'https'], true)) $keep = false;
      }
    }
    if ($keep && $lname === 'class') {
      $classes = array_filter(preg_split('/\s+/', $value) ?: [], function ($c) use ($tag) {
        return $tag === 'pre' ? $c === 'ql-syntax' : str_starts_with($c, 'ql-');
      });
      if (!$classes) $keep = false; else { $el->setAttribute('class', implode(' ', $classes)); continue; }
    }
    if (!$keep) $el->removeAttribute($name);
  }
  if ($tag === 'a' && preg_match('/^https?:\/\//i', $el->getAttribute('href'))) {
    $el->setAttribute('target', '_blank');
    $el->setAttribute('rel', 'noopener');
  }
  if ($tag === 'img' && !$el->hasAttribute('loading')) $el->setAttribute('loading', 'lazy');
}
