<?php
require '../includes/functions.php'; require_login('warden');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $s = q("SELECT * FROM swap_requests WHERE id=? AND status='pending'", [(int)$_POST['id']])->fetch();
    if ($s) {
        if ($_POST['do'] === 'approve') {
            $g = q('SELECT gender FROM users WHERE id=?', [$s['student_id']])->fetch()['gender'];
            if (current_allocation($s['student_id']) && array_filter(rooms_with_space($g), fn($r) => $r['id'] == $s['to_room_id'])) {
                q('UPDATE allocations SET end_date=CURDATE() WHERE student_id=? AND end_date IS NULL', [$s['student_id']]);
                q('INSERT INTO allocations(student_id,room_id,start_date) VALUES(?,?,CURDATE())', [$s['student_id'], $s['to_room_id']]);
                q("UPDATE swap_requests SET status='approved', decided_by=? WHERE id=?", [user()['id'], $s['id']]);
                log_action('Approved swap #' . $s['id']); flash('Swap approved.');
            } else flash('Target room is full or not suitable, or the student has no room now.');
        } else {
            q("UPDATE swap_requests SET status='rejected', decided_by=? WHERE id=?", [user()['id'], $s['id']]);
            log_action('Rejected swap #' . $s['id']); flash('Swap rejected.');
        }
    }
    go('admin/swaps.php');
}
$rows = q("SELECT s.*, u.name, r.room_no FROM swap_requests s JOIN users u ON u.id=s.student_id JOIN rooms r ON r.id=s.to_room_id
           WHERE s.status='pending' ORDER BY s.created_at")->fetchAll();
$title = 'Swaps'; include '../includes/header.php'; ?>
<h1>Swap requests</h1>
<?php if (!$rows) echo '<p>No pending requests.</p>'; foreach ($rows as $s): ?>
<form method="post" class="card"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $s['id'] ?>">
  <p><strong><?= e($s['name']) ?></strong> wants room <?= e($s['room_no']) ?>: <?= e($s['reason']) ?></p>
  <button name="do" value="approve">Approve</button> <button name="do" value="reject" class="secondary">Reject</button>
</form>
<?php endforeach; include '../includes/footer.php'; ?>
