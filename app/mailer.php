<?php
declare(strict_types=1);
// Email alerts for new enquiries. Uses SMTP when SMTP_HOST is set in config.php,
// otherwise the hosting's built-in mail().

function mail_enabled(): bool { return SMTP_HOST !== '' || function_exists('mail'); }
function smtp_enabled(): bool { return SMTP_HOST !== '' && SMTP_USER !== ''; }

function notify_new_lead(array $lead): bool {
  $to = setting('notify_email');
  if ($to === '') return false;
  $subject = 'New enquiry from ' . $lead['name'] . ($lead['service'] ? ' (' . $lead['service'] . ')' : '');
  $body = implode("\n", [
    'Name: ' . $lead['name'], 'Email: ' . $lead['email'], 'Phone: ' . ($lead['phone'] ?: '-'), 'Country: ' . ($lead['country'] ?: '-'),
    'Service: ' . ($lead['service'] ?: '-'), 'Page: ' . ($lead['source_page'] ?: '-'), '', $lead['message'],
  ]);
  try {
    return smtp_enabled() ? smtp_send($to, $subject, $body, $lead['email']) : basic_mail($to, $subject, $body, $lead['email']);
  } catch (Throwable $e) {
    error_log('Lead email failed: ' . $e->getMessage());
    return false;
  }
}

function mail_from(): array {
  $from = SMTP_FROM !== '' ? SMTP_FROM : (SMTP_USER !== '' ? SMTP_USER : setting('notify_email'));
  if (preg_match('/^\s*(.*?)\s*<([^>]+)>\s*$/', $from, $m)) return [trim($m[1], '" '), trim($m[2])];
  return ['', trim($from)];
}
function header_safe(string $s): string { return trim(str_replace(["\r", "\n"], ' ', $s)); }
function encode_header(string $s): string { return preg_match('/[^\x20-\x7e]/', $s) ? '=?UTF-8?B?' . base64_encode($s) . '?=' : $s; }

function build_headers(string $fromName, string $fromAddr, string $replyTo): string {
  $from = $fromName !== '' ? encode_header(header_safe($fromName)) . ' <' . header_safe($fromAddr) . '>' : header_safe($fromAddr);
  $h = 'From: ' . $from . "\r\n";
  if (filter_var($replyTo, FILTER_VALIDATE_EMAIL)) $h .= 'Reply-To: ' . header_safe($replyTo) . "\r\n";
  return $h . "MIME-Version: 1.0\r\nContent-Type: text/plain; charset=UTF-8\r\nContent-Transfer-Encoding: 8bit\r\n";
}

function basic_mail(string $to, string $subject, string $body, string $replyTo): bool {
  [$name, $addr] = mail_from();
  if ($addr === '') return false;
  return @mail($to, encode_header(header_safe($subject)), $body, build_headers($name, $addr, $replyTo), '-f' . $addr);
}

// Minimal SMTP client (AUTH LOGIN over SSL on 465 or STARTTLS on 587)
function smtp_send(string $to, string $subject, string $body, string $replyTo): bool {
  [$name, $addr] = mail_from();
  $secure = strtolower(SMTP_SECURE);
  $host = ($secure === 'ssl' ? 'ssl://' : '') . SMTP_HOST;
  $fp = @stream_socket_client($host . ':' . SMTP_PORT, $errno, $errstr, 10);
  if (!$fp) throw new RuntimeException("SMTP connect failed: $errstr");
  stream_set_timeout($fp, 10);
  $read = function () use ($fp): string {
    $data = '';
    while (($line = fgets($fp, 515)) !== false) { $data .= $line; if (isset($line[3]) && $line[3] === ' ') break; }
    return $data;
  };
  $cmd = function (string $c, array $ok) use ($fp, $read): string {
    if ($c !== '') fwrite($fp, $c . "\r\n");
    $r = $read();
    if (!in_array((int) substr($r, 0, 3), $ok, true)) throw new RuntimeException('SMTP error: ' . trim($r));
    return $r;
  };
  $hostname = preg_replace('/[^a-z0-9.-]/i', '', $_SERVER['HTTP_HOST'] ?? 'localhost') ?: 'localhost';
  $cmd('', [220]);
  $cmd('EHLO ' . $hostname, [250]);
  if ($secure === 'tls') {
    $cmd('STARTTLS', [220]);
    if (!stream_socket_enable_crypto($fp, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) throw new RuntimeException('STARTTLS failed');
    $cmd('EHLO ' . $hostname, [250]);
  }
  $cmd('AUTH LOGIN', [334]);
  $cmd(base64_encode(SMTP_USER), [334]);
  $cmd(base64_encode(SMTP_PASS), [235]);
  $cmd('MAIL FROM:<' . $addr . '>', [250]);
  $cmd('RCPT TO:<' . header_safe($to) . '>', [250, 251]);
  $cmd('DATA', [354]);
  $msg = 'To: ' . header_safe($to) . "\r\nSubject: " . encode_header(header_safe($subject)) . "\r\nDate: " . gmdate('D, d M Y H:i:s') . " +0000\r\n"
    . build_headers($name, $addr, $replyTo) . "\r\n" . preg_replace('/^\./m', '..', str_replace(["\r\n", "\n"], ["\n", "\r\n"], $body));
  $cmd($msg . "\r\n.", [250]);
  $cmd('QUIT', [221]);
  fclose($fp);
  return true;
}
