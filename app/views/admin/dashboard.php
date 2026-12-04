<?php $title = 'Dashboard'; include __DIR__ . '/_top.php'; ?>
<?php
  $T = $traffic;
  $delta = function (int $a, int $b): array {
    if (!$b && !$a) return ['t' => '0%', 'c' => 'flat'];
    if (!$b) return ['t' => 'New', 'c' => 'up'];
    $d = (int) round(($a - $b) / $b * 100);
    return ['t' => ($d > 0 ? '▲ ' : ($d < 0 ? '▼ ' : '')) . abs($d) . '%', 'c' => $d > 0 ? 'up' : ($d < 0 ? 'down' : 'flat')];
  };
  $dV = $delta($T['cur']['visitors'], $T['prev']['visitors']); $dP = $delta($T['cur']['views'], $T['prev']['views']); $dL = $delta($stats['leads14'], $stats['leadsPrev14']);
  $fmtDay = fn(string $d, bool $long = false) => gmdate($long ? 'D j M' : 'j M', strtotime($d . ' 12:00:00 UTC'));
  $london = new DateTime('now', new DateTimeZone('Europe/London'));
  $hr = (int) $london->format('G');
  $DEV = ['Mobile' => '#3b5bdb', 'Desktop' => '#93a5ef', 'Tablet' => '#e0a100'];
  $devTotal = array_sum(array_column($T['devices'], 'visitors'));
  $srcMax = max(array_merge(array_column($T['sources'], 'visitors'), [1]));
  $pipe = [['new', 'New', '#3b5bdb'], ['read', 'Read', '#94a3b8'], ['contacted', 'Contacted', '#e0a100'], ['won', 'Won', '#16a34a'], ['closed', 'Closed', '#cbd5e1']];
  $pipeTotal = 0; foreach ($pipe as $p) $pipeTotal += $byStatus[$p[0]] ?? 0;
  $AV = ['#3b5bdb', '#0ea5e9', '#16a34a', '#e0a100', '#db2777', '#7c3aed'];
  $high = count(array_filter($tips, fn($x) => $x['impact'] === 'High'));
  $cls = fn(int $sc) => $sc >= 85 ? 'good' : ($sc < 60 ? 'bad' : '');
  $num = fn($n) => number_format((float) $n);
?>
<div class="dx-head">
  <div>
    <p class="dx-eyebrow"><?= e($london->format('l j F Y')) ?></p>
    <h1><?= $hr < 12 ? 'Good morning' : ($hr < 18 ? 'Good afternoon' : 'Good evening') ?><?= e($user['name'] ? ', ' . explode(' ', $user['name'])[0] : '') ?></h1>
  </div>
  <div class="dx-head__actions">
    <a class="ad-btn" href="/admin/analytics">Analytics</a>
    <a class="ad-btn" href="/" target="_blank" rel="noopener">View site ↗</a>
    <a class="ad-btn ad-btn--primary" href="/admin/posts/new">+ New post</a>
  </div>
</div>

<!-- KPI cards -->
<div class="dx-kpis">
  <a class="dx-kpi" href="/admin/analytics">
    <div class="dx-kpi__top"><span>Visitors</span><em class="dx-delta dx-delta--<?= $dV['c'] ?>"><?= $dV['t'] ?></em></div>
    <b><?= $num($T['cur']['visitors']) ?></b>
    <small>Last 14 days</small>
    <?= chart_sparkline(array_column($T['series'], 'visitors'), '#3b5bdb', 'v') ?>
  </a>
  <a class="dx-kpi" href="/admin/analytics">
    <div class="dx-kpi__top"><span>Page views</span><em class="dx-delta dx-delta--<?= $dP['c'] ?>"><?= $dP['t'] ?></em></div>
    <b><?= $num($T['cur']['views']) ?></b>
    <small><?= $T['viewsPerVisitor'] ? $T['viewsPerVisitor'] . ' pages per visit' : 'Last 14 days' ?></small>
    <?= chart_sparkline(array_column($T['series'], 'views'), '#7c3aed', 'p') ?>
  </a>
  <a class="dx-kpi" href="/admin/leads">
    <div class="dx-kpi__top"><span>Enquiries</span><em class="dx-delta dx-delta--<?= $dL['c'] ?>"><?= $dL['t'] ?></em></div>
    <b><?= $stats['leads14'] ?></b>
    <small><?= $stats['newLeads'] ?> unread<?= $T['cur']['visitors'] ? ' · ' . $T['conversion'] . '% conversion' : '' ?></small>
    <?= chart_sparkline(array_column($days, 'n'), '#16a34a', 'l') ?>
  </a>
  <a class="dx-kpi dx-kpi--seo" href="/admin/audit">
    <div class="dx-kpi__top"><span>SEO score</span><em class="dx-delta dx-delta--<?= $S['overall'] >= 85 ? 'up' : ($S['overall'] < 60 ? 'down' : 'flat') ?>"><?= $S['overall'] >= 85 ? 'Excellent' : ($S['overall'] >= 60 ? 'Good' : 'Needs work') ?></em></div>
    <b><?= $S['overall'] ?>%</b>
    <small><?= $high ?> high-impact fix<?= $high === 1 ? '' : 'es' ?></small>
    <span class="dx-kpi__meter"><i class="<?= $cls($S['overall']) ?>" style="width:<?= $S['overall'] ?>%"></i></span>
  </a>
</div>

<div class="dx-row dx-row--a">
  <!-- Traffic -->
  <section class="dx-card">
    <header class="dx-card__head">
      <div><h2>Website traffic</h2><p>Visitors and page views, last 14 days</p></div>
      <div class="dx-legend"><span><i style="background:#3b5bdb"></i>Visitors</span><span><i class="dash"></i>Page views</span></div>
    </header>
    <?= chart_area(array_map(fn($d) => ['label' => $fmtDay($d['d']), 'full' => $fmtDay($d['d'], true), 'a' => $d['visitors'], 'b' => $d['views']], $T['series']),
      ['id' => 'traffic', 'aColor' => '#3b5bdb', 'bColor' => '#8b5cf6', 'aLabel' => 'Visitors', 'bLabel' => 'Page views', 'title' => 'Visitors and page views, last 14 days']) ?>
    <?php if (!$T['cur']['views']): ?><p class="dx-empty">No visits recorded yet. Visits appear here as people use the website (your own visits while signed in aren't counted).</p><?php endif; ?>
    <div class="dx-split">
      <div>
        <h3>Top pages</h3>
        <?php if (!$T['pages']): ?><p class="dx-muted">No data yet</p><?php endif; ?>
        <ul class="dx-rank">
          <?php $pMax = $T['pages'] ? max(1, $T['pages'][0]['views']) : 1; foreach (array_slice($T['pages'], 0, 5) as $p): ?>
          <li><span class="dx-rank__fill" style="width:<?= round($p['views'] / $pMax * 100) ?>%"></span><span><?= e($p['path']) ?></span><b><?= $p['views'] ?></b></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <div>
        <h3>Traffic sources</h3>
        <?php if (!$T['sources']): ?><p class="dx-muted">No data yet</p><?php endif; ?>
        <ul class="dx-rank dx-rank--alt">
          <?php foreach (array_slice($T['sources'], 0, 5) as $s2): ?>
          <li><span class="dx-rank__fill" style="width:<?= round($s2['visitors'] / $srcMax * 100) ?>%"></span><span><?= e($s2['source']) ?></span><b><?= $s2['visitors'] ?></b></li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>
  </section>

  <!-- SEO -->
  <section class="dx-card">
    <header class="dx-card__head"><div><h2>SEO health</h2><p><?= $tips ? 'Top suggestions to improve' : 'Everything looks good' ?></p></div><a class="dx-link" href="/admin/audit">Full audit →</a></header>
    <div class="dx-gauge">
      <?= chart_gauge($S['overall']) ?>
      <ul class="dx-areas">
        <?php foreach ($S['areas'] as $a): ?>
        <li><a href="<?= e($a['href']) ?>"><span><?= e($a['name']) ?></span><span class="dx-bar"><i class="<?= $cls($a['score']) ?>" style="width:<?= $a['score'] ?>%"></i></span><b><?= $a['score'] ?>%</b></a></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <ul class="dx-tips">
      <?php foreach ($tips as $x): ?>
      <li><span class="dx-imp dx-imp--<?= strtolower($x['impact']) ?>"></span><?php if ($x['href']): ?><a href="<?= e($x['href']) ?>"><?= e($x['title']) ?></a><?php else: ?><span><?= e($x['title']) ?></span><?php endif; ?><em><?= e($x['impact']) ?></em></li>
      <?php endforeach; ?>
    </ul>
  </section>
</div>

<div class="dx-row dx-row--b">
  <!-- Enquiries -->
  <section class="dx-card">
    <header class="dx-card__head"><div><h2>Enquiries</h2><p><?= $stats['leads14'] ?> in the last 14 days</p></div><a class="dx-link" href="/admin/leads">View all →</a></header>
    <div class="dx-pipe">
      <div class="dx-pipe__bar"><?php foreach ($pipe as $p): $n = $byStatus[$p[0]] ?? 0; if ($n): ?><i style="flex:<?= $n ?>;background:<?= $p[2] ?>" title="<?= $p[1] ?>: <?= $n ?>"></i><?php endif; endforeach; ?><?php if (!$pipeTotal): ?><i style="flex:1;background:#f0eee8"></i><?php endif; ?></div>
      <ul><?php foreach ($pipe as $p): ?><li><a href="/admin/leads?status=<?= $p[0] ?>"><i style="background:<?= $p[2] ?>"></i><?= $p[1] ?><b><?= $byStatus[$p[0]] ?? 0 ?></b></a></li><?php endforeach; ?></ul>
    </div>
    <?php if (!$recentLeads): ?>
      <div class="dx-none"><span>✉</span><p>No enquiries yet. Messages from the contact form will appear here.</p></div>
    <?php else: ?>
    <ul class="dx-leads">
      <?php foreach ($recentLeads as $l): ?>
      <li class="<?= $l['status'] === 'new' ? 'is-new' : '' ?>">
        <span class="dx-avatar" style="background:<?= $AV[mb_strlen($l['name']) % count($AV)] ?>"><?= e(initials($l['name'])) ?></span>
        <div><a href="/admin/leads/<?= (int) $l['id'] ?>"><?= e($l['name']) ?></a><small><?= e($l['service'] ?: 'General') ?> · <?= e(format_date($l['created_at'])) ?></small></div>
        <span class="db-status db-status--<?= e($l['status']) ?>"><?= e($l['status']) ?></span>
      </li>
      <?php endforeach; ?>
    </ul>
    <?php endif; ?>
  </section>

  <!-- Audience -->
  <section class="dx-card">
    <header class="dx-card__head"><div><h2>Audience</h2><p>Devices, last 14 days</p></div></header>
    <div class="dx-donut">
      <?= chart_donut(array_map(fn($d) => ['v' => $d['visitors'], 'color' => $DEV[$d['device']] ?? '#94a3b8'], $T['devices']), $devTotal, 'visitors') ?>
      <ul>
        <?php foreach (['Mobile', 'Desktop', 'Tablet'] as $k): $v = 0; foreach ($T['devices'] as $d) if ($d['device'] === $k) $v = $d['visitors']; ?>
        <li><i style="background:<?= $DEV[$k] ?>"></i><span><?= $k ?></span><b><?= $devTotal ? round($v / $devTotal * 100) : 0 ?>%</b></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <div class="dx-stats">
      <div><b><?= $T['viewsPerVisitor'] ?: 0 ?></b><span>Pages per visit</span></div>
      <div><b><?= $T['contactVisitors'] ?></b><span>Reached contact</span></div>
      <div><b><?= $T['cur']['visitors'] ? $T['conversion'] . '%' : '–' ?></b><span>Enquiry rate</span></div>
    </div>
  </section>

  <!-- Pages -->
  <section class="dx-card">
    <header class="dx-card__head"><div><h2>Pages</h2><p>SEO score · views in 30 days</p></div><a class="dx-link" href="/admin/pages">Manage →</a></header>
    <ul class="dx-pages">
      <?php foreach ($sitePages as $p): $sc = $scoreOf[$p['path']] ?? 0; ?>
      <li><a href="/admin/pages/site?path=<?= rawurlencode($p['path']) ?>"><span class="dx-pages__name"><?= e($p['label']) ?></span><span class="dx-bar dx-bar--sm"><i class="<?= $cls($sc) ?>" style="width:<?= $sc ?>%"></i></span><b><?= $sc ?>%</b><em><?= $views30[$p['path']] ?? 0 ?></em></a></li>
      <?php endforeach; ?>
      <?php foreach ($customPages as $p): $sc2 = $scoreOf['/' . $p['slug']] ?? 0; ?>
      <li><a href="/admin/pages/<?= (int) $p['id'] ?>"><span class="dx-pages__name"><?= e($p['title']) ?></span><?php if ($p['status'] !== 'published'): ?><span class="db-status db-status--draft">Draft</span><b></b><?php else: ?><span class="dx-bar dx-bar--sm"><i class="<?= $cls($sc2) ?>" style="width:<?= $sc2 ?>%"></i></span><b><?= $sc2 ?>%</b><?php endif; ?><em><?= $views30['/' . $p['slug']] ?? 0 ?></em></a></li>
      <?php endforeach; ?>
    </ul>
    <div class="dx-pages__foot">Recent posts</div>
    <ul class="dx-pages">
      <?php foreach ($recentPosts as $p): $sc3 = $postScore[(int) $p['id']] ?? null; ?>
      <li><a href="/admin/posts/<?= (int) $p['id'] ?>"><span class="dx-pages__name"><?= e($p['title']) ?></span><?php if ($sc3 !== null): ?><span class="dx-bar dx-bar--sm"><i class="<?= $cls($sc3) ?>" style="width:<?= $sc3 ?>%"></i></span><b><?= $sc3 ?>%</b><?php else: ?><span class="db-status db-status--draft">Draft</span><b></b><?php endif; ?><em><?= $views30['/blog/' . $p['slug']] ?? 0 ?></em></a></li>
      <?php endforeach; ?>
    </ul>
  </section>
</div>
<?php include __DIR__ . '/_bottom.php'; ?>
