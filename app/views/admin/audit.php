<?php
  $title = 'SEO audit'; $subtitle = 'Checks across pages, posts and settings.'; $actions = '<a class="ad-btn" href="/admin/audit">↻ Run again</a>';
  include __DIR__ . '/_top.php';
  $grade = $S['overall'] >= 85 ? ['Excellent', 'good'] : ($S['overall'] >= 60 ? ['Good, with room to improve', 'ok'] : ['Needs work', 'bad']);
  $cls = fn(int $sc) => $sc >= 85 ? 'good' : ($sc < 60 ? 'bad' : '');
?>
<section class="au-hero">
  <div class="au-ring au-ring--<?= $grade[1] ?>">
    <svg viewBox="0 0 120 120" aria-hidden="true"><circle cx="60" cy="60" r="52" class="bg"/><circle cx="60" cy="60" r="52" class="fg" style="stroke-dasharray:<?= round(327 * $S['overall'] / 100) ?> 327"/></svg>
    <div><b><?= $S['overall'] ?>%</b><small>overall</small></div>
  </div>
  <div class="au-hero__text">
    <span class="au-grade au-grade--<?= $grade[1] ?>"><?= $grade[0] ?></span>
    <ul class="db-areas au-areas">
      <?php foreach ($S['areas'] as $a): ?>
      <li><a href="<?= e($a['href']) ?>"><span><?= e($a['name']) ?><?php if (isset($a['count'])): ?> <small>(<?= $a['count'] ?>)</small><?php endif; ?></span><span class="db-areas__bar"><i class="<?= $cls($a['score']) ?>" style="width:<?= $a['score'] ?>%"></i></span><b><?= $a['score'] ?>%</b></a></li>
      <?php endforeach; ?>
    </ul>
    <p class="au-note">Site setup carries the most weight: connecting your domain and Search Console alone raises the overall score a lot.</p>
  </div>
</section>

<section class="ad-card">
  <div class="ad-card__head"><h2>Suggestions to improve your SEO</h2><span class="ad-muted"><?= count($tips) ?> suggestions, most important first</span></div>
  <ul class="au-tips">
    <?php foreach ($tips as $x): ?>
    <li>
      <span class="db-imp db-imp--<?= strtolower($x['impact']) ?>"><?= e($x['impact']) ?></span>
      <div><b><?= e($x['title']) ?></b><p><?= e($x['detail']) ?></p></div>
      <?php if ($x['href']): ?><a class="ad-btn ad-btn--sm" href="<?= e($x['href']) ?>"><?= e($x['action']) ?></a><?php endif; ?>
    </li>
    <?php endforeach; ?>
  </ul>
</section>

<?php if ($S['posts']): ?>
<section class="ad-card ad-card--flush">
  <div class="ad-card__head ad-card__head--pad"><h2>Blog posts</h2><span class="ad-muted">SEO score per article</span></div>
  <table class="ad-table ad-table--rows">
    <thead><tr><th>Article</th><th>Words</th><th>SEO score</th><th>Missing</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($S['posts'] as $p): $miss = array_filter($p['checks'], fn($c) => !$c['ok']); ?>
      <tr>
        <td><a href="/admin/posts/<?= (int) $p['id'] ?>"><b><?= e($p['title']) ?></b></a></td>
        <td><?= $p['words'] ?></td>
        <td><span class="db-pct"><span class="db-pct__bar"><i class="<?= $cls($p['score']) ?>" style="width:<?= $p['score'] ?>%"></i></span><b><?= $p['score'] ?>%</b></span></td>
        <td class="ad-muted"><?= e($miss ? implode(' · ', array_column($miss, 'text')) : 'Nothing') ?></td>
        <td class="ad-row-actions"><a href="/admin/posts/<?= (int) $p['id'] ?>">Edit</a></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</section>
<?php endif; ?>

<h2 class="au-h">All checks</h2>
<div class="au-groups">
  <?php foreach ($groups as $g): $pct = round($g['passed'] / max(1, count($g['items'])) * 100); ?>
  <details class="ad-card au-group"<?= $g['passed'] < count($g['items']) ? ' open' : '' ?>>
    <summary>
      <span class="au-group__bar"><i style="width:<?= $pct ?>%" class="<?= $pct == 100 ? 'full' : '' ?>"></i></span>
      <b><?= e($g['name']) ?></b>
      <span class="au-group__count"><?= $g['passed'] ?>/<?= count($g['items']) ?></span>
      <?php if ($g['href']): ?><a href="<?= e($g['href']) ?>" class="ad-link" onclick="event.stopPropagation()">Open</a><?php endif; ?>
    </summary>
    <ul class="au-checks">
      <?php foreach ($g['items'] as $i): ?><li class="<?= $i['ok'] ? 'ok' : 'no au-' . $i['sev'] ?>"><span><?= $i['ok'] ? '✓' : '!' ?></span><?= e($i['text']) ?><?php if (!$i['ok'] && $i['fix']): ?> <a href="<?= e($i['fix']) ?>">Fix →</a><?php endif; ?></li><?php endforeach; ?>
    </ul>
  </details>
  <?php endforeach; ?>
</div>
<?php include __DIR__ . '/_bottom.php'; ?>
