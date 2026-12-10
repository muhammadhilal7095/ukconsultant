<!DOCTYPE html>
<html lang="en-GB">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($seo['title']) ?></title>
  <meta name="description" content="<?= e($seo['description']) ?>">
  <link rel="canonical" href="<?= e($seo['canonical']) ?>">
  <link rel="alternate" hreflang="en-gb" href="<?= e($seo['canonical']) ?>">
  <link rel="alternate" hreflang="x-default" href="<?= e($seo['canonical']) ?>">
  <?php if ($seo['prev']): ?><link rel="prev" href="<?= e($seo['prev']) ?>"><?php endif; ?>
  <?php if ($seo['next']): ?><link rel="next" href="<?= e($seo['next']) ?>"><?php endif; ?>
  <?php if ($seo['noindex']): ?><meta name="robots" content="noindex, follow"><?php else: ?><meta name="robots" content="index, follow, max-image-preview:large"><?php endif; ?>
  <meta name="theme-color" content="#0a1630">

  <!-- Open Graph / social sharing -->
  <meta property="og:site_name" content="<?= e($site['name']) ?>">
  <meta property="og:locale" content="en_GB">
  <meta property="og:type" content="<?= e($seo['type'] ?: 'website') ?>">
  <meta property="og:title" content="<?= e($seo['ogTitle'] ?: $seo['title']) ?>">
  <meta property="og:description" content="<?= e($seo['description']) ?>">
  <meta property="og:url" content="<?= e($seo['canonical']) ?>">
  <?php if ($seo['image']): ?><meta property="og:image" content="<?= e($seo['image']) ?>">
  <meta property="og:image:alt" content="<?= e($seo['imageAlt']) ?>"><?php endif; ?>
  <meta name="twitter:card" content="summary_large_image">
  <?php if ($seo['twitter']): ?><meta name="twitter:site" content="<?= e($seo['twitter']) ?>"><?php endif; ?>
  <meta name="twitter:title" content="<?= e($seo['ogTitle'] ?: $seo['title']) ?>">
  <meta name="twitter:description" content="<?= e($seo['description']) ?>">
  <?php if ($seo['image']): ?><meta name="twitter:image" content="<?= e($seo['image']) ?>"><?php endif; ?>
  <?php if ($seo['publishedTime']): ?><meta property="article:published_time" content="<?= e($seo['publishedTime']) ?>"><?php endif; ?>
  <?php if ($seo['modifiedTime']): ?><meta property="article:modified_time" content="<?= e($seo['modifiedTime']) ?>"><?php endif; ?>

  <!-- Search engine verification (set in Admin → Settings) -->
  <?php if ($settings['gsc_verification']): ?><meta name="google-site-verification" content="<?= e($settings['gsc_verification']) ?>"><?php endif; ?>
  <?php if ($settings['bing_verification']): ?><meta name="msvalidate.01" content="<?= e($settings['bing_verification']) ?>"><?php endif; ?>

  <link rel="icon" href="/favicon.svg?v=<?= e($assetVersion) ?>" type="image/svg+xml">
  <link rel="icon" href="/favicon-48.png?v=<?= e($assetVersion) ?>" sizes="48x48" type="image/png">
  <link rel="apple-touch-icon" href="/apple-touch-icon.png?v=<?= e($assetVersion) ?>">
  <link rel="manifest" href="/site.webmanifest">
  <link rel="alternate" type="application/rss+xml" title="<?= e($site['name']) ?> blog" href="/blog/feed.xml">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&family=Inter:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,500;0,600;1,500&display=swap" rel="stylesheet">
  <?php if ($seo['preload']): ?><link rel="preload" as="image" href="<?= e($seo['preload']) ?>" fetchpriority="high"><?php endif; ?>
  <link rel="stylesheet" href="/assets/css/styles.css?v=<?= e($assetVersion) ?>">

  <!-- Structured data -->
  <?php foreach ($seo['jsonld'] as $block): ?>
  <script type="application/ld+json"><?= json_encode($block, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?></script>
  <?php endforeach; ?>

  <!-- Google Analytics 4 (set the Measurement ID in Admin → Settings) -->
  <?php if ($settings['ga4_id']): ?>
  <script async src="https://www.googletagmanager.com/gtag/js?id=<?= e($settings['ga4_id']) ?>"></script>
  <script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','<?= e($settings['ga4_id']) ?>');</script>
  <?php endif; ?>

  <!-- Custom head code (Admin → Settings) -->
  <?= $settings['head_code'] ?>
</head>
<body>
<a class="skip-link" href="#main">Skip to content</a>
