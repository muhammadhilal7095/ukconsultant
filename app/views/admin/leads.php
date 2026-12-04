<?php $title = 'Enquiries'; $subtitle = 'Messages from the contact form.'; $actions = '<a class="ad-btn" href="/admin/leads.csv">Download CSV</a>'; include __DIR__ . '/_top.php'; ?>
<div class="ad-bar">
  <form class="ad-filter" method="get">
    <select name="status" onchange="this.form.submit()">
      <option value="">All (<?= array_sum($counts) ?>)</option>
      <?php foreach (['new', 'read', 'contacted', 'won', 'closed'] as $st): ?><option value="<?= $st ?>"<?= $status === $st ? ' selected' : '' ?>><?= ucfirst($st) ?> (<?= $counts[$st] ?? 0 ?>)</option><?php endforeach; ?>
    </select>
    <input type="search" name="q" value="<?= e($q) ?>" placeholder="Search name, email, phone or message">
    <button class="ad-btn" type="submit">Search</button>
  </form>
</div>
<div class="ad-card ad-card--flush">
  <?php if (!$leads): ?>
    <div class="ad-empty"><span class="ad-empty__icon"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg></span><h2>No enquiries<?= $status !== '' || $q !== '' ? ' match' : ' yet' ?></h2><p>Messages sent through the website contact form are saved here.</p></div>
  <?php else: ?>
  <table class="ad-table ad-table--rows">
    <thead><tr><th>Name</th><th>Service</th><th>Message</th><th>Status</th><th>Received</th></tr></thead>
    <tbody>
    <?php foreach ($leads as $l): ?>
      <tr class="<?= $l['status'] === 'new' ? 'ad-row-new' : '' ?>">
        <td><a href="/admin/leads/<?= (int) $l['id'] ?>"><b><?= e($l['name']) ?></b></a><small><?= e($l['email']) ?><?= $l['phone'] ? ' · ' . e($l['phone']) : '' ?></small></td>
        <td><?= e($l['service'] ?: '—') ?></td>
        <td class="ad-muted"><?= e(truncate($l['message'], 90)) ?></td>
        <td><span class="ad-pill ad-pill--<?= e($l['status']) ?>"><?= e($l['status']) ?></span></td>
        <td class="ad-muted"><?= e(format_date($l['created_at'])) ?></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  <?php endif; ?>
</div>
<?php include __DIR__ . '/_bottom.php'; ?>
