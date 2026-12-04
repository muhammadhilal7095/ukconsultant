<?php $title = 'Blog posts'; $subtitle = 'All articles, published and draft.'; $actions = '<a class="ad-btn ad-btn--primary" href="/admin/posts/new">+ New post</a>'; include __DIR__ . '/_top.php'; ?>
<div class="ad-bar">
  <form class="ad-filter" method="get">
    <select name="status" onchange="this.form.submit()">
      <option value="">All posts</option>
      <option value="published"<?= $status === 'published' ? ' selected' : '' ?>>Published</option>
      <option value="draft"<?= $status === 'draft' ? ' selected' : '' ?>>Drafts</option>
    </select>
    <input type="search" name="q" value="<?= e($q) ?>" placeholder="Search title, tag or category">
    <button class="ad-btn" type="submit">Search</button>
  </form>
</div>

<div class="ad-card ad-card--flush">
  <?php if (!$posts): ?>
    <div class="ad-empty"><span class="ad-empty__icon"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg></span><h2>No posts<?= $status !== '' || $q !== '' ? ' match' : ' yet' ?></h2><p>Blog posts help you rank on Google for the questions your clients ask.</p><a class="ad-btn ad-btn--primary" href="/admin/posts/new">Write your first post</a></div>
  <?php else: ?>
  <table class="ad-table ad-table--rows">
    <thead><tr><th>Title</th><th>Category</th><th>Status</th><th>SEO</th><th>Date</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($posts as $p): $sc = $p['seo']; ?>
      <tr>
        <td class="ad-title-cell">
          <?php if ($p['cover_image']): ?><img src="<?= e($p['cover_image']) ?>" alt=""><?php else: ?><span class="ad-thumb"></span><?php endif; ?>
          <div><a href="/admin/posts/<?= (int) $p['id'] ?>"><b><?= e($p['title']) ?></b></a><small>/blog/<?= e($p['slug']) ?></small></div>
        </td>
        <td><?= e($p['category'] ?: '—') ?></td>
        <td><span class="ad-pill ad-pill--<?= e($p['status']) ?>"><?= e($p['status']) ?></span><?php if ((int) $p['noindex']): ?> <span class="ad-pill">noindex</span><?php endif; ?></td>
        <td><span class="db-pct"><span class="db-pct__bar"><i class="<?= $sc >= 85 ? 'good' : ($sc < 60 ? 'bad' : '') ?>" style="width:<?= $sc ?>%"></i></span><b><?= $sc ?>%</b></span></td>
        <td class="ad-muted"><?= e(format_date($p['published_at'] ?: $p['updated_at'])) ?></td>
        <td class="ad-row-actions"><a href="/blog/<?= e($p['slug']) ?><?= $p['status'] !== 'published' ? '?preview=1' : '' ?>" target="_blank" rel="noopener">View</a><a href="/admin/posts/<?= (int) $p['id'] ?>">Edit</a></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  <?php endif; ?>
</div>
<?php include __DIR__ . '/_bottom.php'; ?>
