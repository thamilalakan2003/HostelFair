<?php
require '../includes/functions.php'; require_login('student');
$uid = user()['id'];
$alloc = current_allocation($uid);
$app = q('SELECT * FROM applications WHERE student_id=? ORDER BY id DESC LIMIT 1', [$uid])->fetch();
$tickets = q('SELECT * FROM tickets WHERE student_id=? ORDER BY id DESC LIMIT 5', [$uid])->fetchAll();
$title = 'My room'; include '../includes/header.php'; ?>
<h1>My room</h1>
<section class="card">
<?php if ($alloc): ?>
  <p class="big"><?= e($alloc['hostel']) ?>, room <?= e($alloc['room_no']) ?></p>
  <p>Since <?= e($alloc['start_date']) ?></p>
<?php else: ?>
  <p>You do not have a room yet. <a href="apply.php">Apply now</a>.</p>
<?php endif; ?>
</section>
<?php if ($app): ?>
<section class="card"><h2>My application</h2>
  <p>Status: <span class="tag <?= e($app['status']) ?>"><?= e($app['status']) ?></span></p>
  <p>Priority score: <strong><?= e($app['score']) ?></strong> (<?= e($app['breakdown']) ?>)</p>
</section>
<?php endif; ?>
<section class="card"><h2>My recent fault reports</h2>
<?php if (!$tickets): ?><p>No reports yet.</p><?php endif; ?>
<?php foreach ($tickets as $t): ?>
  <p>#<?= $t['id'] ?> <?= e($t['category']) ?>: <?= e($t['description']) ?> <span class="tag <?= e($t['status']) ?>"><?= e($t['status']) ?></span></p>
<?php endforeach; ?>
</section>
<?php include '../includes/footer.php'; ?>
