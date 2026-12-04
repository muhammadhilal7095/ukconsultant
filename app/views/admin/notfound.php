<?php
  $title = '404 monitor'; $subtitle = 'Addresses visitors tried that don\'t exist.';
  $actions = $items ? '<form method="post" action="/admin/404s/clear" data-confirm="Clear the whole list?"><input type="hidden" name="_csrf" value="' . e($csrfToken) . '"><button class="ad-btn" type="submit">Clear list</button></form>' : '';
  include __DIR__ . '/_top.php';
?>
<section class="ad-card ad-card--flush">
  <?php if (!$items): ?>
    <div class="ad-empty">
      <span class="ad-empty__icon"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><path d="M12 9v4M12 17h.01"/></svg></span>
      <h2>No broken links found</h2>
      <p>When someone visits an address that doesn't exist, it will appear here so you can redirect it.</p>
    </div>
  <?php else: ?>
  <table class="ad-table ad-table--rows">
    <thead><tr><th>Address</th><th>Visits</th><th>Came from</th><th>Last seen</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($items as $n): ?>
      <tr>
        <td><code><?= e($n['path']) ?></code></td>
        <td><b><?= (int) $n['hits'] ?></b></td>
        <td class="ad-muted"><?= e($n['referrer'] ? truncate(preg_replace('#^https?://#', '', $n['referrer']), 40) : 'Direct / unknown') ?></td>
        <td class="ad-muted"><?= e(format_date($n['last_seen'])) ?></td>
        <td class="ad-row-actions">
          <a href="/admin/redirects?from=<?= rawurlencode($n['path']) ?>">Redirect</a>
          <form method="post" action="/admin/404s/clear"><input type="hidden" name="_csrf" value="<?= e($csrfToken) ?>"><input type="hidden" name="path" value="<?= e($n['path']) ?>"><button class="ad-link" type="submit">Ignore</button></form>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  <?php endif; ?>
</section>
<?php include __DIR__ . '/_bottom.php'; ?>
