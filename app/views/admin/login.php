<!DOCTYPE html>
<html lang="en-GB">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="robots" content="noindex, nofollow">
  <title>Sign in · Admin</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/admin-assets/admin.css?v=<?= e($assetVersion) ?>">
</head>
<body class="ad-login">
  <div class="ad-login__art" aria-hidden="true"><div><span><img src="/assets/img/logo-mark-white.png" width="240" height="144" alt="" style="width:74%;height:auto"></span><h2>Platinum Pathway<br>Services</h2><p>Website admin</p></div></div>
  <main class="ad-login__form">
    <form method="post" action="/admin/login">
      <h1>Sign in</h1>
      <p>Manage your blog, pages, SEO and enquiries.</p>
      <?php if ($error): ?><div class="ad-error"><?= e($error) ?></div><?php endif; ?>
      <input type="hidden" name="next" value="<?= e($next) ?>">
      <label>Email<input type="email" name="email" required autocomplete="username" autofocus></label>
      <label>Password<input type="password" name="password" required autocomplete="current-password"></label>
      <button class="ad-btn ad-btn--primary ad-btn--block" type="submit">Sign in</button>
      <a class="ad-login__back" href="/">← Back to website</a>
    </form>
  </main>
</body>
</html>
