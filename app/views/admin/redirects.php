<?php $title = 'Redirects'; $subtitle = 'Forward old addresses to new ones.'; include __DIR__ . '/_top.php'; ?>
<div class="ad-split">
  <section class="ad-card ad-card--accent">
    <div class="ad-card__head"><h2>Add a redirect</h2></div>
    <form class="ad-form-grid" method="post" action="/admin/redirects" data-busy>
      <input type="hidden" name="_csrf" value="<?= e($csrfToken) ?>">
      <label class="ad-field">
        <span>Old address</span>
        <div class="ad-input-prefix"><i>yoursite.com</i><input type="text" name="from_path" placeholder="/old-page" required autocomplete="off" value="<?= e($prefill) ?>"></div>
        <small>The address that no longer exists.</small>
      </label>
      <label class="ad-field">
        <span>New address</span>
        <div class="ad-input-prefix"><i>→</i><input type="text" name="to_path" placeholder="/new-page or https://…" required autocomplete="off"></div>
        <small>A page on this site, or a full web address.</small>
      </label>
      <label class="ad-field">
        <span>Type</span>
        <select name="code"><option value="301">Permanent (301), recommended</option><option value="302">Temporary (302)</option></select>
        <small>Use permanent unless the change is short-term.</small>
      </label>
      <div class="ad-form-grid__submit"><button class="ad-btn ad-btn--primary" type="submit">Add redirect</button></div>
    </form>
  </section>

  <aside class="ad-help">
    <h3>When to add one</h3>
    <p>If you rename a post or page, or delete one, add a redirect from the old address so links and search rankings carry over. Use permanent (301) unless the change is temporary.</p>
    <div class="ad-help__eg"><code>/student-visa</code><span>→</span><code>/services#study</code></div>
  </aside>
</div>

<section class="ad-card ad-card--flush">
  <div class="ad-card__head ad-card__head--pad"><h2>Active redirects</h2><span class="ad-muted"><?= count($items) ?> total</span></div>
  <?php if (!$items): ?>
    <div class="ad-empty">
      <span class="ad-empty__icon"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M17 1l4 4-4 4"/><path d="M3 11V9a4 4 0 0 1 4-4h14M7 23l-4-4 4-4"/><path d="M21 13v2a4 4 0 0 1-4 4H3"/></svg></span>
      <h2>No redirects yet</h2>
      <p>That's normal for a new site. Add one above whenever you change a page's address.</p>
    </div>
  <?php else: ?>
  <table class="ad-table ad-table--rows">
    <thead><tr><th>From</th><th></th><th>To</th><th>Type</th><th>Used</th><th></th></tr></thead>
    <tbody>
      <?php foreach ($items as $r): ?>
      <tr><td><code><?= e($r['from_path']) ?></code></td><td class="ad-muted">→</td><td><code><?= e($r['to_path']) ?></code></td><td><span class="ad-pill"><?= (int) $r['code'] === 301 ? 'Permanent' : 'Temporary' ?></span></td><td><?= (int) $r['hits'] ?>×</td>
        <td class="ad-row-actions"><a href="<?= e($r['from_path']) ?>" target="_blank" rel="noopener">Test</a><form method="post" action="/admin/redirects/<?= (int) $r['id'] ?>/delete" data-confirm="Remove this redirect?"><input type="hidden" name="_csrf" value="<?= e($csrfToken) ?>"><button class="ad-link ad-link--danger" type="submit">Remove</button></form></td></tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <?php endif; ?>
</section>
<?php include __DIR__ . '/_bottom.php'; ?>
