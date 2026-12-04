<?php
  $title = $lead['name'];
  $subtitle = 'Enquiry received ' . e(format_date($lead['created_at'])) . ($lead['service'] ? ' · ' . e($lead['service']) : '');
  $actions = '<a class="ad-btn" href="/admin/leads">← All enquiries</a>';
  include __DIR__ . '/_top.php';
?>
<div class="ad-grid">
  <section class="ad-card">
    <div class="ad-card__head"><h2><?= e($lead['name']) ?></h2><span class="ad-muted"><?= e(format_date($lead['created_at'])) ?></span></div>
    <dl class="ad-dl">
      <dt>Email</dt><dd><a href="mailto:<?= e($lead['email']) ?>"><?= e($lead['email']) ?></a></dd>
      <dt>Phone / WhatsApp</dt><dd><?= e($lead['phone'] ?: '—') ?></dd>
      <dt>Country</dt><dd><?= e($lead['country'] ?: '—') ?></dd>
      <dt>Service</dt><dd><?= e($lead['service'] ?: '—') ?></dd>
      <dt>Sent from</dt><dd><?= e($lead['source_page'] ?: '—') ?></dd>
    </dl>
    <h3 class="ad-sub">Message</h3>
    <div class="ad-message"><?= e($lead['message']) ?></div>
    <div class="ad-actions ad-actions--mt">
      <a class="ad-btn ad-btn--primary" href="mailto:<?= e($lead['email']) ?>?subject=<?= rawurlencode('Your enquiry to ' . $settings['site_name']) ?>">Reply by email</a>
      <?php if ($lead['phone']): ?><a class="ad-btn ad-btn--wa" href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $lead['phone']) ?>" target="_blank" rel="noopener">WhatsApp</a><?php endif; ?>
    </div>
  </section>
  <section class="ad-card">
    <div class="ad-card__head"><h2>Follow-up</h2></div>
    <form method="post" action="/admin/leads/<?= (int) $lead['id'] ?>" data-busy>
      <input type="hidden" name="_csrf" value="<?= e($csrfToken) ?>">
      <label class="ad-label">Status</label>
      <select name="status">
        <?php foreach (['new', 'read', 'contacted', 'won', 'closed'] as $st): ?><option value="<?= $st ?>"<?= $lead['status'] === $st ? ' selected' : '' ?>><?= ucfirst($st) ?></option><?php endforeach; ?>
      </select>
      <label class="ad-label">Private notes</label>
      <textarea name="notes" rows="8" placeholder="Call notes, next steps…"><?= e($lead['notes']) ?></textarea>
      <button class="ad-btn ad-btn--primary" type="submit">Save</button>
    </form>
    <form class="ad-danger" method="post" action="/admin/leads/<?= (int) $lead['id'] ?>/delete" data-confirm="Delete this enquiry permanently?">
      <input type="hidden" name="_csrf" value="<?= e($csrfToken) ?>"><button type="submit">Delete enquiry</button>
    </form>
  </section>
</div>
<?php include __DIR__ . '/_bottom.php'; ?>
