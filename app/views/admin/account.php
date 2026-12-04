<?php $title = 'Account & users'; $subtitle = 'Your profile, password and team.'; include __DIR__ . '/_top.php'; ?>
<div class="ad-grid">
  <div class="ad-stack">
    <section class="ad-card">
      <div class="ad-card__head"><h2>Your profile</h2></div>
      <form method="post" action="/admin/account/profile">
        <input type="hidden" name="_csrf" value="<?= e($csrfToken) ?>">
        <label class="ad-label">Name<input type="text" name="name" value="<?= e($user['name']) ?>"></label>
        <label class="ad-label">Email<input type="email" value="<?= e($user['email']) ?>" disabled></label>
        <button class="ad-btn" type="submit">Save</button>
      </form>
    </section>
    <section class="ad-card">
      <div class="ad-card__head"><h2>Change password</h2></div>
      <form method="post" action="/admin/account/password">
        <input type="hidden" name="_csrf" value="<?= e($csrfToken) ?>">
        <label class="ad-label">Current password<input type="password" name="current" required autocomplete="current-password"></label>
        <label class="ad-label">New password <small>At least 10 characters</small><input type="password" name="password" required minlength="10" autocomplete="new-password"></label>
        <label class="ad-label">Repeat new password<input type="password" name="confirm" required minlength="10" autocomplete="new-password"></label>
        <button class="ad-btn ad-btn--primary" type="submit">Change password</button>
      </form>
    </section>
  </div>
  <div class="ad-stack">
    <section class="ad-card">
      <div class="ad-card__head"><h2>Users</h2></div>
      <table class="ad-table">
        <tbody>
        <?php foreach ($users as $u): ?>
          <tr><td><b><?= e($u['name'] ?: $u['email']) ?></b><small><?= e($u['email']) ?></small></td><td><span class="ad-pill"><?= e($u['role']) ?></span></td><td class="ad-muted"><?= $u['last_login_at'] ? 'Last in ' . e(format_date($u['last_login_at'])) : 'Never signed in' ?></td>
            <td class="ad-row-actions"><?php if ((int) $u['id'] !== $user['id']): ?><form method="post" action="/admin/users/<?= (int) $u['id'] ?>/delete" data-confirm="Remove this user?"><input type="hidden" name="_csrf" value="<?= e($csrfToken) ?>"><button class="ad-link ad-link--danger" type="submit">Remove</button></form><?php endif; ?></td></tr>
        <?php endforeach; ?>
        </tbody>
      </table>
      <h3 class="ad-sub">Add a user</h3>
      <form method="post" action="/admin/users" class="ad-two">
        <input type="hidden" name="_csrf" value="<?= e($csrfToken) ?>">
        <label class="ad-label">Name<input type="text" name="name"></label>
        <label class="ad-label">Email<input type="email" name="email" required></label>
        <label class="ad-label">Temporary password<input type="text" name="password" required minlength="10"></label>
        <label class="ad-label">Role<select name="role"><option value="admin">Admin</option><option value="editor">Editor</option></select></label>
        <div><button class="ad-btn ad-btn--primary" type="submit">Add user</button></div>
      </form>
    </section>
    <section class="ad-card">
      <div class="ad-card__head"><h2>Recent activity</h2></div>
      <ul class="ad-list ad-list--small">
        <?php foreach ($activity as $a): ?><li><span><b><?= e($a['email'] ?: 'system') ?></b> <?= e(preg_replace('/\./', ' ', $a['action'], 1)) ?><?= $a['detail'] ? ': ' . e(truncate($a['detail'], 50)) : '' ?></span><small><?= e(format_date($a['created_at'])) ?></small></li><?php endforeach; ?>
      </ul>
    </section>
  </div>
</div>
<?php include __DIR__ . '/_bottom.php'; ?>
