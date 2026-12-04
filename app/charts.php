<?php
declare(strict_types=1);
// Small SVG chart helpers, rendered on the server (no chart library needed).

function r1($n): float { return round((float) $n, 1); }
function num($n): string { $s = rtrim(rtrim(number_format(r1($n), 1, '.', ''), '0'), '.'); return $s === '-0' ? '0' : $s; }

// Smooth line through points (Catmull-Rom → cubic Bézier)
function smooth_path(array $pts): string {
  $n = count($pts);
  if (!$n) return '';
  if ($n === 1) return 'M' . num($pts[0][0]) . ',' . num($pts[0][1]);
  $d = 'M' . num($pts[0][0]) . ',' . num($pts[0][1]);
  for ($i = 0; $i < $n - 1; $i++) {
    $p0 = $pts[$i - 1] ?? $pts[$i]; $p1 = $pts[$i]; $p2 = $pts[$i + 1]; $p3 = $pts[$i + 2] ?? $p2;
    $t = 0.18;
    $c1 = [$p1[0] + ($p2[0] - $p0[0]) * $t, $p1[1] + ($p2[1] - $p0[1]) * $t];
    $c2 = [$p2[0] - ($p3[0] - $p1[0]) * $t, $p2[1] - ($p3[1] - $p1[1]) * $t];
    $d .= ' C' . num($c1[0]) . ',' . num($c1[1]) . ' ' . num($c2[0]) . ',' . num($c2[1]) . ' ' . num($p2[0]) . ',' . num($p2[1]);
  }
  return $d;
}

// 4 gridlines with round steps (1, 2, 5, 10, 20, 25, 50…)
function nice_max(float $v): float {
  $raw = max($v, 4) / 4;
  $p = pow(10, floor(log10($raw)));
  foreach ([1, 2, 2.5, 5, 10] as $m) if ($m * $p >= $raw) return $m * $p * 4;
  return 10 * $p * 4;
}

// Tiny trend line for KPI cards
function chart_sparkline(array $values, string $color, string $id): string {
  $w = 120; $h = 36; $pad = 3;
  $max = max(array_merge($values, [1]));
  $n = count($values);
  $pts = [];
  foreach ($values as $i => $v) $pts[] = [$pad + $i * ($w - $pad * 2) / max($n - 1, 1), $h - $pad - ($v / $max) * ($h - $pad * 2)];
  $line = smooth_path($pts);
  $area = $line . ' L' . num($pts[$n - 1][0]) . ',' . $h . ' L' . num($pts[0][0]) . ',' . $h . ' Z';
  return '<svg class="ch-spark" viewBox="0 0 ' . $w . ' ' . $h . '" preserveAspectRatio="none" aria-hidden="true">'
    . '<defs><linearGradient id="sp-' . $id . '" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="' . $color . '" stop-opacity=".22"/><stop offset="1" stop-color="' . $color . '" stop-opacity="0"/></linearGradient></defs>'
    . '<path d="' . $area . '" fill="url(#sp-' . $id . ')"/><path d="' . $line . '" fill="none" stroke="' . $color . '" stroke-width="1.8" stroke-linecap="round" vector-effect="non-scaling-stroke"/></svg>';
}

// Area chart with two series; data attributes power the hover tooltip in admin.js
function chart_area(array $series, array $o): string {
  $w = 720; $h = 240; $L = 34; $R = 10; $T = 12; $B = 26;
  $a = array_column($series, 'a'); $b = array_column($series, 'b');
  $n = count($series);
  $max = nice_max((float) max(array_merge($a, $b, [1])));
  $x = function ($i) use ($L, $R, $w, $n) { return $L + $i * ($w - $L - $R) / max($n - 1, 1); };
  $y = function ($v) use ($T, $B, $h, $max) { return $T + (1 - $v / $max) * ($h - $T - $B); };
  $ptsA = []; $ptsB = [];
  foreach ($a as $i => $v) $ptsA[] = [$x($i), $y($v)];
  foreach ($b as $i => $v) $ptsB[] = [$x($i), $y($v)];
  $lineA = smooth_path($ptsA); $lineB = smooth_path($ptsB);
  $base = num($y(0));
  $areaA = $lineA . ' L' . num($x($n - 1)) . ',' . $base . ' L' . num($x(0)) . ',' . $base . ' Z';
  $areaB = $lineB . ' L' . num($x($n - 1)) . ',' . $base . ' L' . num($x(0)) . ',' . $base . ' Z';
  $grid = ''; $ylabs = '';
  foreach ([0, .25, .5, .75, 1] as $f) {
    $gy = num($T + $f * ($h - $T - $B));
    $grid .= '<line x1="' . $L . '" x2="' . ($w - $R) . '" y1="' . $gy . '" y2="' . $gy . '" class="ch-grid' . ($f == 1 ? ' ch-grid--base' : '') . '"/>';
    $ylabs .= '<span style="top:' . num(($T + $f * ($h - $T - $B)) / $h * 100) . '%">' . round($max * (1 - $f)) . '</span>';
  }
  $every = $n > 20 ? 5 : 2;
  $xlabs = '';
  $data = [];
  foreach ($series as $i => $s) {
    if (($n - 1 - $i) % $every === 0) $xlabs .= '<span style="left:' . num($x($i) / $w * 100) . '%">' . e($s['label']) . '</span>';
    $data[] = ['x' => r1($x($i) / $w * 100), 'y' => r1($y($s['a']) / $h * 100), 'l' => $s['full'] ?? $s['label'], 'a' => $s['a'], 'b' => $s['b']];
  }
  $id = $o['id'];
  return '<div class="ch-area" data-chart=\'' . str_replace("'", '&#39;', json_encode($data, JSON_UNESCAPED_UNICODE)) . '\' data-a="' . e($o['aLabel']) . '" data-b="' . e($o['bLabel']) . '">
  <svg viewBox="0 0 ' . $w . ' ' . $h . '" preserveAspectRatio="none" role="img" aria-label="' . e($o['title'] ?? 'Chart') . '">
    <defs>
      <linearGradient id="ga-' . $id . '" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="' . $o['aColor'] . '" stop-opacity=".28"/><stop offset="1" stop-color="' . $o['aColor'] . '" stop-opacity="0"/></linearGradient>
      <linearGradient id="gb-' . $id . '" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="' . $o['bColor'] . '" stop-opacity=".12"/><stop offset="1" stop-color="' . $o['bColor'] . '" stop-opacity="0"/></linearGradient>
    </defs>
    ' . $grid . '
    <path d="' . $areaB . '" fill="url(#gb-' . $id . ')"/>
    <path d="' . $lineB . '" fill="none" stroke="' . $o['bColor'] . '" stroke-width="1.6" stroke-dasharray="4 4" vector-effect="non-scaling-stroke"/>
    <path d="' . $areaA . '" fill="url(#ga-' . $id . ')"/>
    <path d="' . $lineA . '" fill="none" stroke="' . $o['aColor'] . '" stroke-width="2.4" stroke-linecap="round" vector-effect="non-scaling-stroke"/>
  </svg>
  <div class="ch-ylabs">' . $ylabs . '</div>
  <div class="ch-xlabs">' . $xlabs . '</div>
  <div class="ch-cursor" hidden><i></i></div>
  <div class="ch-tip" hidden></div>
</div>';
}

// Doughnut chart
function chart_donut(array $parts, $centerTop, string $centerSub): string {
  $total = array_sum(array_column($parts, 'v'));
  $R = 42; $C = 2 * M_PI * $R;
  $off = 0; $segs = '';
  if ($total) foreach ($parts as $p) {
    $len = $p['v'] / $total * $C;
    $segs .= '<circle r="' . $R . '" cx="60" cy="60" fill="none" stroke="' . $p['color'] . '" stroke-width="14" stroke-dasharray="' . num(max($len - 2, 0)) . ' ' . num($C) . '" stroke-dashoffset="' . num(-$off) . '" transform="rotate(-90 60 60)"/>';
    $off += $len;
  }
  return '<svg class="ch-donut" viewBox="0 0 120 120" aria-hidden="true"><circle r="' . $R . '" cx="60" cy="60" fill="none" stroke="#f0eee8" stroke-width="14"/>' . $segs
    . '<text x="60" y="58" text-anchor="middle" class="ch-donut__n">' . e($centerTop) . '</text><text x="60" y="74" text-anchor="middle" class="ch-donut__s">' . e($centerSub) . '</text></svg>';
}

// Semi-circle gauge (0–100)
function chart_gauge(int $score): string {
  $R = 70; $C = M_PI * $R;
  $color = $score >= 85 ? '#16a34a' : ($score >= 60 ? '#e0a100' : '#dc2626');
  return '<svg class="ch-gauge" viewBox="0 0 180 104" aria-hidden="true">'
    . '<path d="M20,94 A70,70 0 0 1 160,94" fill="none" stroke="#f0eee8" stroke-width="14" stroke-linecap="round"/>'
    . '<path d="M20,94 A70,70 0 0 1 160,94" fill="none" stroke="' . $color . '" stroke-width="14" stroke-linecap="round" stroke-dasharray="' . num($C * $score / 100) . ' ' . num($C) . '"/>'
    . '<text x="90" y="82" text-anchor="middle" class="ch-gauge__n">' . $score . '%</text></svg>';
}
