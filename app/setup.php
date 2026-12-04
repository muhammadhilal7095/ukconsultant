<?php
declare(strict_types=1);
// First-time setup: shown only while config.php does not exist.
// Asks for the database details, tests them, then writes config.php.
// The host is fixed to localhost, so only a database on this hosting account can be used.

$err = '';
$vals = ['name' => '', 'user' => '', 'url' => ''];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
  $vals['name'] = trim((string) ($_POST['db_name'] ?? ''));
  $vals['user'] = trim((string) ($_POST['db_user'] ?? ''));
  $vals['url'] = rtrim(trim((string) ($_POST['site_url'] ?? '')), '/');
  $pass = (string) ($_POST['db_pass'] ?? '');

  if ($vals['name'] === '' || $vals['user'] === '' || $pass === '') {
    $err = 'Please fill in the database name, username and password.';
  } else {
    try {
      $pdo = new PDO('mysql:host=localhost;dbname=' . $vals['name'] . ';charset=utf8mb4', $vals['user'], $pass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
      $hasTables = (bool) $pdo->query("SHOW TABLES LIKE 'settings'")->fetchColumn();
      if (!$hasTables) {
        $err = 'Connected, but the tables are missing. Import database.sql in phpMyAdmin first, then try again.';
      } else {
        $x = fn($v) => var_export($v, true);
        $cfg = "<?php\n// Written by the setup page. Edit in File Manager if anything changes.\n"
          . "define('DB_HOST', 'localhost');\n"
          . "define('DB_NAME', " . $x($vals['name']) . ");\n"
          . "define('DB_USER', " . $x($vals['user']) . ");\n"
          . "define('DB_PASS', " . $x($pass) . ");\n\n"
          . "define('SITE_URL', " . $x($vals['url']) . ");\n\n"
          . "define('SMTP_HOST', '');\ndefine('SMTP_PORT', 465);\ndefine('SMTP_SECURE', 'ssl');\n"
          . "define('SMTP_USER', '');\ndefine('SMTP_PASS', '');\ndefine('SMTP_FROM', '');\n\n"
          . "define('DEBUG', false);\n";
        if (@file_put_contents(ROOT . '/config.php', $cfg, LOCK_EX) === false) {
          $err = 'The details are correct, but config.php could not be saved (no write permission). '
            . 'Rename config.example.php to config.php in File Manager and type these details in it.';
        } else {
          @chmod(ROOT . '/config.php', 0640);
          header('Location: /', true, 303);
          exit;
        }
      }
    } catch (PDOException $e) {
      $m = $e->getMessage();
      if (str_contains($m, 'Access denied')) $err = 'Wrong username or password. In hPanel → Databases, check the exact username, or change the password there and use the new one.';
      elseif (str_contains($m, 'Unknown database')) $err = 'No database with that name. Copy the name exactly from hPanel → Databases.';
      else $err = 'Could not connect: ' . $m;
    }
  }
}

$h = fn($s) => htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
http_response_code(503);
header('Content-Type: text/html; charset=utf-8');
header('Cache-Control: no-store');
?><!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex">
<title>Website setup</title>
<style>
body{font:16px/1.6 system-ui,sans-serif;background:#f5f6f8;color:#1d2433;margin:0}
.box{max-width:520px;margin:48px auto;background:#fff;padding:28px 32px;border-radius:12px;box-shadow:0 2px 12px rgba(0,0,0,.06)}
h1{font-size:1.35rem;margin:0 0 6px}p{margin:0 0 18px;color:#556}
label{display:block;font-weight:600;font-size:.9rem;margin:14px 0 4px}
input{width:100%;box-sizing:border-box;padding:10px 12px;border:1px solid #cdd3dd;border-radius:8px;font:inherit}
small{color:#778;font-weight:400}
button{margin-top:22px;width:100%;padding:12px;border:0;border-radius:8px;background:#0b3d91;color:#fff;font:600 1rem system-ui;cursor:pointer}
.err{background:#fdecec;color:#9b1c1c;padding:10px 14px;border-radius:8px;margin-bottom:8px}
</style></head><body><div class="box">
<h1>Connect the website to its database</h1>
<p>One-time setup. Copy these from hPanel → Databases → MySQL Databases.</p>
<?php if ($err): ?><div class="err"><?= $h($err) ?></div><?php endif; ?>
<form method="post" autocomplete="off">
  <label>Database name<input name="db_name" required value="<?= $h($vals['name']) ?>" placeholder="u451485872_..."></label>
  <label>Database username<input name="db_user" required value="<?= $h($vals['user']) ?>" placeholder="u451485872_..."></label>
  <label>Database password<input name="db_pass" type="password" required></label>
  <label>Website address <small>(optional)</small><input name="site_url" value="<?= $h($vals['url']) ?>" placeholder="https://platinumpathwayservices.co.uk"></label>
  <button type="submit">Connect and save</button>
</form>
</div></body></html>
<?php exit;
