<?php
  $ICONS = [
    'dashboard' => '<path d="M3 13h8V3H3zM13 21h8V11h-8zM3 21h8v-6H3zM13 3v6h8V3z"/>',
    'posts' => '<path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/><path d="M9 7h7M9 11h5"/>',
    'pages' => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M8 13h8M8 17h5"/>',
    'media' => '<rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/>',
    'seo' => '<circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3M8 11h6M11 8v6"/>',
    'leads' => '<path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/>',
    'redirects' => '<path d="M17 1l4 4-4 4"/><path d="M3 11V9a4 4 0 0 1 4-4h14M7 23l-4-4 4-4"/><path d="M21 13v2a4 4 0 0 1-4 4H3"/>',
    'settings' => '<circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/>',
    'audit' => '<path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>',
    'notfound' => '<path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><path d="M12 9v4M12 17h.01"/>',
    'analytics' => '<path d="M3 3v18h18"/><path d="M7 15l4-4 3 3 6-6"/>',
    'account' => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>',
  ];
  $icon = fn(string $k, string $cls = '') => '<svg class="' . $cls . '" viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">' . ($ICONS[$k] ?? '') . '</svg>';
  $GROUPS = [
    ['', [['/', 'Dashboard', 'dashboard']]],
    ['Content', [['/posts', 'Blog posts', 'posts'], ['/pages', 'Pages', 'pages'], ['/media', 'Media library', 'media']]],
    ['Growth', [['/analytics', 'Analytics', 'analytics'], ['/leads', 'Enquiries', 'leads']]],
    ['SEO', [['/audit', 'SEO audit', 'audit'], ['/seo', 'Page titles & descriptions', 'seo'], ['/redirects', 'Redirects', 'redirects'], ['/404s', '404 monitor', 'notfound']]],
    ['Settings', [['/settings', 'Site settings', 'settings'], ['/account', 'Account & users', 'account']]],
  ];
  $newCount = $newLeadCount ?? 0;
  $section = 'dashboard'; $sectionLabel = 'Dashboard';
  foreach ($GROUPS as $g) foreach ($g[1] as $n) if ($n[0] !== '/' && str_starts_with($path, $n[0])) { $section = $n[2]; $sectionLabel = $n[1]; }
  $pageTitle = $title ?? 'Dashboard';
  $initials = initials($user['name'] ?: $user['email']);
  $firstName = explode(' ', trim($user['name'] ?: $user['email']))[0];
?><!DOCTYPE html>
<html lang="en-GB">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="robots" content="noindex, nofollow">
  <meta name="csrf-token" content="<?= e($csrfToken) ?>">
  <title><?= e($pageTitle) ?> · Admin · <?= e($settings['site_name']) ?></title>
  <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='14' fill='%230a1630'/%3E%3Ctext x='32' y='42' font-family='Georgia' font-weight='700' font-size='26' fill='%23c9a24a' text-anchor='middle'%3EMH%3C/text%3E%3C/svg%3E">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@500;600&display=swap" rel="stylesheet">
  <?php if (!empty($editor)): ?><link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/quill@1.3.7/dist/quill.snow.css"><?php endif; ?>
  <link rel="stylesheet" href="/admin-assets/admin.css?v=<?= e($assetVersion) ?>">
</head>
<body class="ad">
<aside class="ad-side" id="ad-side" aria-label="Admin menu">
  <a class="ad-brand" href="/admin"><span><img src="/assets/img/logo-mark-white.png" alt="" style="width:76%;height:auto"></span><div><b>Admin</b><small><?= e($settings['site_name']) ?></small></div></a>
  <nav class="ad-nav">
    <?php foreach ($GROUPS as $g): ?>
      <?php if ($g[0]): ?><div class="ad-nav__group"><?= e($g[0]) ?></div><?php endif; ?>
      <?php foreach ($g[1] as $n): $on = $n[0] === '/' ? $path === '/' : str_starts_with($path, $n[0]); ?>
      <a href="/admin<?= $n[0] === '/' ? '' : $n[0] ?>"<?= $on ? ' class="on" aria-current="page"' : '' ?>><?= $icon($n[2]) ?><span><?= e($n[1]) ?></span><?php if ($n[0] === '/leads' && $newCount): ?><em><?= $newCount ?></em><?php endif; ?></a>
      <?php endforeach; ?>
    <?php endforeach; ?>
  </nav>
  <a class="ad-side__site" href="/" target="_blank" rel="noopener">
    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15 15 0 0 1 0 20 15 15 0 0 1 0-20z"/></svg>
    <span>View website</span><i>↗</i>
  </a>
  <div class="ad-side__user">
    <span class="ad-av"><?= e($initials) ?></span>
    <div><b><?= e($user['name'] ?: 'Admin') ?></b><small><?= e($user['email']) ?></small></div>
    <form method="post" action="/admin/logout"><input type="hidden" name="_csrf" value="<?= e($csrfToken) ?>"><button type="submit" title="Sign out" aria-label="Sign out"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/></svg></button></form>
  </div>
</aside>

<div class="ad-main">
  <header class="ad-top">
    <button class="ad-burger" type="button" aria-label="Open menu" aria-controls="ad-side" data-burger><span></span></button>
    <nav class="ad-crumbs" aria-label="Breadcrumb">
      <a href="/admin">Admin</a>
      <?php if ($section !== 'dashboard'): ?><span>/</span><a href="/admin/<?= e(explode('/', $path)[1] ?? '') ?>"><?= e($sectionLabel) ?></a><?php endif; ?>
      <?php if ($section !== 'dashboard' && $pageTitle !== $sectionLabel): ?><span>/</span><b><?= e($pageTitle) ?></b><?php endif; ?>
    </nav>
    <div class="ad-top__tools">
      <div class="ad-menu" data-menu>
        <button type="button" class="ad-btn ad-btn--primary ad-btn--sm" data-menu-btn aria-haspopup="true" aria-expanded="false">+ <span class="ad-hide-sm">Create</span></button>
        <div class="ad-menu__list" role="menu">
          <a href="/admin/posts/new" role="menuitem"><?= $icon('posts') ?>Blog post</a>
          <a href="/admin/pages/new" role="menuitem"><?= $icon('pages') ?>Page</a>
          <a href="/admin/media" role="menuitem"><?= $icon('media') ?>Upload images</a>
          <a href="/admin/redirects" role="menuitem"><?= $icon('redirects') ?>Redirect</a>
        </div>
      </div>
      <a class="ad-icon-btn" href="/admin/leads<?= $newCount ? '?status=new' : '' ?>" title="<?= $newCount ? $newCount . ' new enquir' . ($newCount === 1 ? 'y' : 'ies') : 'No new enquiries' ?>" aria-label="Enquiries">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9M13.73 21a2 2 0 0 1-3.46 0"/></svg>
        <?php if ($newCount): ?><i><?= $newCount > 9 ? '9+' : $newCount ?></i><?php endif; ?>
      </a>
      <a class="ad-icon-btn ad-hide-sm" href="/" target="_blank" rel="noopener" title="View website" aria-label="View website"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6M15 3h6v6M10 14L21 3"/></svg></a>
      <div class="ad-menu" data-menu>
        <button type="button" class="ad-userbtn" data-menu-btn aria-haspopup="true" aria-expanded="false"><span class="ad-av ad-av--sm"><?= e($initials) ?></span><span class="ad-hide-sm"><?= e($firstName) ?></span><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round"><path d="M6 9l6 6 6-6"/></svg></button>
        <div class="ad-menu__list ad-menu__list--right" role="menu">
          <div class="ad-menu__who"><b><?= e($user['name'] ?: 'Admin') ?></b><small><?= e($user['email']) ?></small></div>
          <a href="/admin/account" role="menuitem"><?= $icon('account') ?>Profile & password</a>
          <a href="/admin/settings" role="menuitem"><?= $icon('settings') ?>Site settings</a>
          <form method="post" action="/admin/logout"><input type="hidden" name="_csrf" value="<?= e($csrfToken) ?>"><button type="submit" role="menuitem"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/></svg>Sign out</button></form>
        </div>
      </div>
    </div>
  </header>

  <div class="ad-content">
    <?php if (isset($subtitle)): ?>
    <div class="ad-pagehead">
      <span class="ad-pagehead__icon"><?= $icon($section) ?></span>
      <div class="ad-pagehead__text">
        <h1><?= e($pageTitle) ?></h1>
        <p><?= $subtitle ?></p>
      </div>
      <?php if (!empty($actions)): ?><div class="ad-pagehead__actions"><?= $actions ?></div><?php endif; ?>
    </div>
    <?php endif; ?>
