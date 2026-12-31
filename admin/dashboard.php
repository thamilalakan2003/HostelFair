<?php
require '../includes/functions.php'; require_login('warden');
$stats = q('SELECT h.name, COALESCE(SUM(r.capacity),0) cap,
   (SELECT COUNT(*) FROM allocations a JOIN rooms r2 ON r2.id=a.room_id WHERE r2.hostel_id=h.id AND a.end_date IS NULL) used
   FROM hostels h LEFT JOIN rooms r ON r.hostel_id=h.id GROUP BY h.id, h.name')->fetchAll();
$pending = q("SELECT COUNT(*) c FROM applications WHERE status='pending'")->fetch()['c'];
$openT = q("SELECT COUNT(*) c FROM tickets WHERE status<>'resolved'")->fetch()['c'];
$swaps = q("SELECT COUNT(*) c FROM swap_requests WHERE status='pending'")->fetch()['c'];
$title = 'Dashboard'; include '../includes/header.php'; ?>
<h1>Warden dashboard</h1>
<section class="grid">
  <a class="card stat" href="allocate.php"><strong><?= $pending ?></strong> applications waiting</a>
  <a class="card stat" href="tickets.php"><strong><?= $openT ?></strong> unresolved faults</a>
  <a class="card stat" href="swaps.php"><strong><?= $swaps ?></strong> swap requests</a>
</section>
<section class="card"><h2>Occupancy</h2>
<?php foreach ($stats as $s): $p = $s['cap'] ? round($s['used'] / $s['cap'] * 100) : 0; ?>
  <p><?= e($s['name']) ?>: <?= $s['used'] ?> / <?= (int)$s['cap'] ?> beds (<?= $p ?>%)</p>
  <div class="bar"><span style="width:<?= $p ?>%"></span></div>
<?php endforeach; ?>
</section>
<p><a class="btn" href="export.php">Download allocations (CSV)</a></p>
<?php include '../includes/footer.php'; ?>
