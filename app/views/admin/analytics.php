<?php
  $pct = function (int $a, int $b): string { if (!$b) return $a ? 'new' : '–'; $d = (int) round(($a - $b) / $b * 100); return ($d > 0 ? '+' : '') . $d . '%'; };
  $up = fn(int $a, int $b) => $a > $b ? 'up' : ($a < $b ? 'down' : '');
  $maxV = max(array_merge(array_column($r['series'], 'views'), [4]));
  $nice = (int) ceil($maxV / 4) * 4;
  $totalDev = array_sum(array_column($r['devices'], 'visitors')) ?: 1;
  $maxSrc = max(array_merge(array_column($r['sources'], 'visitors'), [1]));
  $tabs = '<div class="an-tabs">';
  foreach ([7, 30, 90] as $d) $tabs .= '<a href="/admin/analytics?days=' . $d . '"' . ($r['days'] === $d ? ' class="on"' : '') . '>' . $d . ' days</a>';
  $tabs .= '</div>';
  $title = 'Analytics'; $subtitle = 'Visits to your website. No cookies, no personal data.'; $actions = $tabs;
  include __DIR__ . '/_top.php';
?>
<div class="db-kpis">
  <div class="db-kpi"><span class="db-kpi__label">Visitors</span><span class="db-kpi__value"><?= $r['cur']['visitors'] ?></span><span class="db-kpi__meta <?= $up($r['cur']['visitors'], $r['prev']['visitors']) ?>"><?= $pct($r['cur']['visitors'], $r['prev']['visitors']) ?> vs previous <?= $r['days'] ?> days</span></div>
  <div class="db-kpi"><span class="db-kpi__label">Page views</span><span class="db-kpi__value"><?= $r['cur']['views'] ?></span><span class="db-kpi__meta <?= $up($r['cur']['views'], $r['prev']['views']) ?>"><?= $pct($r['cur']['views'], $r['prev']['views']) ?> vs previous <?= $r['days'] ?> days</span></div>
  <div class="db-kpi"><span class="db-kpi__label">Pages per visit</span><span class="db-kpi__value"><?= $r['viewsPerVisitor'] ?: '–' ?></span><span class="db-kpi__meta"><?= $r['contactVisitors'] ?> reached the contact page</span></div>
  <div class="db-kpi"><span class="db-kpi__label">Enquiries</span><span class="db-kpi__value"><?= $r['leads'] ?></span><span class="db-kpi__meta"><?= $r['cur']['visitors'] ? $r['conversion'] . '% of visitors' : 'No visits yet' ?></span></div>
</div>

<section class="db-panel an-chart-panel">
  <header class="db-panel__head"><h2>Visitors and page views</h2><span class="an-legend"><i class="v"></i>Page views <i class="u"></i>Visitors</span></header>
  <?php if (!$r['cur']['views']): ?>
    <p class="db-none">No visits recorded yet. Visits are counted from now on. Your own visits while signed in to the admin are not counted.</p>
  <?php endif; ?>
  <div class="db-chart an-chart">
    <div class="db-chart__y"><span><?= $nice ?></span><span><?= $nice / 2 ?></span><span>0</span></div>
    <div class="db-chart__plot">
      <div class="db-chart__grid"><i></i><i></i><i></i></div>
      <?php $every = $r['days'] > 30 ? 10 : ($r['days'] > 7 ? 3 : 1); $n = count($r['series']);
        foreach ($r['series'] as $i => $d): $lab = gmdate('j M', strtotime($d['d'] . ' 12:00:00 UTC')); ?>
      <div class="db-chart__col an-col" title="<?= $lab ?>: <?= $d['visitors'] ?> visitors, <?= $d['views'] ?> views">
        <span class="an-bar-v" style="height:<?= $d['views'] ? max(3, round($d['views'] / $nice * 100)) : 0 ?>%"></span>
        <span class="an-bar-u" style="height:<?= $d['visitors'] ? max(3, round($d['visitors'] / $nice * 100)) : 0 ?>%"></span>
        <small><?= (($r['days'] - 1 - $i) % $every === 0) ? $lab : '' ?></small>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<div class="an-grid">
  <section class="db-panel">
    <header class="db-panel__head"><h2>Top pages</h2><span>Views</span></header>
    <?php if (!$r['pages']): ?><p class="db-none">No data yet.</p><?php endif; ?>
    <ul class="an-bars">
      <?php $maxP = $r['pages'] ? max(1, $r['pages'][0]['views']) : 1; foreach ($r['pages'] as $p): ?>
      <li><span class="an-bars__fill" style="width:<?= round($p['views'] / $maxP * 100) ?>%"></span><a href="<?= e($p['path']) ?>" target="_blank" rel="noopener"><?= e($p['path']) ?></a><b><?= $p['views'] ?></b></li>
      <?php endforeach; ?>
    </ul>
  </section>

  <section class="db-panel">
    <header class="db-panel__head"><h2>Where visitors come from</h2><span>Visitors</span></header>
    <?php if (!$r['sources']): ?><p class="db-none">No data yet.</p><?php endif; ?>
    <ul class="an-bars">
      <?php foreach ($r['sources'] as $s2): ?>
      <li><span class="an-bars__fill an-bars__fill--alt" style="width:<?= round($s2['visitors'] / $maxSrc * 100) ?>%"></span><span><?= e($s2['source']) ?></span><b><?= $s2['visitors'] ?></b></li>
      <?php endforeach; ?>
    </ul>
    <p class="an-hint">Tip: add <code>?utm_source=whatsapp</code> (or instagram, newsletter…) to links you share, so those visits are labelled correctly.</p>
  </section>

  <section class="db-panel">
    <header class="db-panel__head"><h2>Devices</h2></header>
    <?php if (!$r['devices']): ?><p class="db-none">No data yet.</p><?php else: ?>
    <div class="an-split">
      <?php foreach ($r['devices'] as $d): ?><span class="an-split__seg an-split__seg--<?= strtolower($d['device']) ?>" style="width:<?= round($d['visitors'] / $totalDev * 100) ?>%"></span><?php endforeach; ?>
    </div>
    <ul class="an-devices">
      <?php foreach ($r['devices'] as $d): ?><li><i class="an-dot an-dot--<?= strtolower($d['device']) ?>"></i><?= e($d['device']) ?><b><?= round($d['visitors'] / $totalDev * 100) ?>%</b></li><?php endforeach; ?>
    </ul>
    <?php endif; ?>
  </section>

  <section class="db-panel">
    <header class="db-panel__head"><h2>Most read articles</h2><a href="/admin/posts">All posts</a></header>
    <?php if (!$r['posts']): ?><p class="db-none">No article views yet.</p><?php endif; ?>
    <ul class="db-list">
      <?php foreach ($r['posts'] as $p): ?><li><a href="<?= e($p['path']) ?>" target="_blank" rel="noopener"><?= e($p['title']) ?></a><b><?= $p['views'] ?></b></li><?php endforeach; ?>
    </ul>
  </section>
</div>
<p class="an-foot">Counted on this website's own server: no cookies, and IP addresses are never stored. Visitors are counted once per day. For Google search terms and rankings, connect <a href="/admin/settings#search">Google Search Console</a>.</p>
<?php include __DIR__ . '/_bottom.php'; ?>
