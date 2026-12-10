<?php $title = 'Pages'; $subtitle = 'Website pages and your own landing pages.'; $actions = '<a class="ad-btn ad-btn--primary" href="/admin/pages/new">+ New page</a>'; include __DIR__ . '/_top.php'; ?>
<?php
  $DESCS = ['/' => 'Video banner, services, "Why only the UK", FAQ-style guide', '/about' => 'Your story, who you work with, what you will and won\'t do',
    '/services' => 'All 9 services with details and booking buttons', '/uk-opportunities' => 'Study, work and business routes with GOV.UK links',
    '/career-resources' => 'CV & interview checklists, official websites, FAQ', '/courses' => '80 online diplomas, Level 2 to 8, with search and level filter', '/contact' => 'Contact form, details and what happens next',
    '/legal' => 'Disclaimer and privacy policy', '/blog' => 'All articles, topics and search'];
  $cls = fn(int $sc) => $sc >= 85 ? 'good' : ($sc < 60 ? 'bad' : '');
?>
<section class="ad-card ad-card--flush">
  <div class="ad-card__head ad-card__head--pad"><h2>Website pages</h2><span class="ad-muted"><?= count($sitePages) ?> pages · built into the site design</span></div>
  <table class="ad-table ad-table--rows">
    <thead><tr><th>Page</th><th>Address</th><th>SEO score</th><th>Updated</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($sitePages as $r): ?>
      <tr>
        <td>
          <a href="/admin/pages/site?path=<?= rawurlencode($r['path']) ?>"><b><?= e($r['label']) ?></b></a>
          <small><?= e($DESCS[$r['path']] ?? '') ?></small>
        </td>
        <td class="ad-muted"><?= e($r['path']) ?></td>
        <td><span class="db-pct"><span class="db-pct__bar"><i class="<?= $cls($r['seo']) ?>" style="width:<?= $r['seo'] ?>%"></i></span><b><?= $r['seo'] ?>%</b></span><?php if ((int) $r['noindex']): ?> <span class="ad-pill ad-pill--closed">Hidden</span><?php endif; ?></td>
        <td class="ad-muted"><?= e(format_date($r['updated_at'])) ?></td>
        <td class="ad-row-actions"><a href="<?= e($r['path']) ?>" target="_blank" rel="noopener">View</a><a href="/admin/pages/site?path=<?= rawurlencode($r['path']) ?>">Edit SEO</a></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</section>

<section class="ad-card ad-card--flush">
  <div class="ad-card__head ad-card__head--pad"><h2>Your custom pages</h2><a class="ad-btn ad-btn--sm" href="/admin/pages/new">+ New page</a></div>
  <?php if (!$pages): ?>
    <div class="ad-empty"><span class="ad-empty__icon"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/></svg></span><h2>No custom pages yet</h2><p>Landing pages that target one service or one city, such as "Student visa help in Manchester", are one of the best ways to grow on Google.</p><a class="ad-btn ad-btn--primary" href="/admin/pages/new">Create a page</a></div>
  <?php else: ?>
  <table class="ad-table ad-table--rows">
    <thead><tr><th>Title</th><th>Address</th><th>Status</th><th>SEO</th><th>Updated</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($pages as $p): ?>
      <tr>
        <td><a href="/admin/pages/<?= (int) $p['id'] ?>"><b><?= e($p['title']) ?></b></a><?php if ((int) $p['show_in_footer']): ?> <span class="ad-pill">footer</span><?php endif; ?></td>
        <td class="ad-muted">/<?= e($p['slug']) ?></td>
        <td><span class="ad-pill ad-pill--<?= e($p['status']) ?>"><?= e($p['status']) ?></span></td>
        <td><span class="db-pct"><b><?= $p['seo'] ?>%</b></span></td>
        <td class="ad-muted"><?= e(format_date($p['updated_at'])) ?></td>
        <td class="ad-row-actions"><a href="/<?= e($p['slug']) ?><?= $p['status'] !== 'published' ? '?preview=1' : '' ?>" target="_blank" rel="noopener">View</a><a href="/admin/pages/<?= (int) $p['id'] ?>">Edit</a></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  <?php endif; ?>
</section>
<?php include __DIR__ . '/_bottom.php'; ?>
