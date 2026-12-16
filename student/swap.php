<?php
require '../includes/functions.php'; require_login('student');
$uid = user()['id']; $alloc = current_allocation($uid);
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $alloc) {
    csrf_check();
    q('INSERT INTO swap_requests(student_id,to_room_id,reason) VALUES(?,?,?)', [$uid, (int)$_POST['to_room_id'], trim($_POST['reason'])]);
    flash('Swap request sent to the warden.'); go('student/swap.php');
}
$rooms = $alloc ? array_filter(rooms_with_space(user()['gender']), fn($r) => $r['id'] != $alloc['room_id']) : [];
$mine = q('SELECT s.*, r.room_no FROM swap_requests s JOIN rooms r ON r.id=s.to_room_id WHERE student_id=? ORDER BY s.id DESC', [$uid])->fetchAll();
$title = 'Request swap'; include '../includes/header.php'; ?>
<h1>Request a room swap</h1>
<?php if (!$alloc): ?><p class="notice">You need a room before you can request a swap.</p>
<?php else: ?>
<form method="post" class="card narrow"><?= csrf_field() ?>
  <label>Move to <select name="to_room_id" required>
    <?php foreach ($rooms as $r): ?><option value="<?= $r['id'] ?>"><?= e($r['hostel']) ?> <?= e($r['room_no']) ?> (<?= $r['capacity'] - $r['used'] ?> free)</option><?php endforeach; ?>
  </select></label>
  <label>Reason <input name="reason" maxlength="255" required></label>
  <button>Send request</button>
</form>
<?php endif; ?>
<h2>My requests</h2>
<?php foreach ($mine as $s): ?><p>Room <?= e($s['room_no']) ?>: <?= e($s['reason']) ?> <span class="tag <?= e($s['status']) ?>"><?= e($s['status']) ?></span></p><?php endforeach; ?>
<?php include '../includes/footer.php'; ?>
