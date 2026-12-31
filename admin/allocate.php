<?php
require '../includes/functions.php'; require_login('warden');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $app = q("SELECT a.*, u.gender FROM applications a JOIN users u ON u.id=a.student_id WHERE a.id=? AND a.status='pending'", [(int)$_POST['app_id']])->fetch();
    if ($app) {
        if ($_POST['do'] === 'reject') {
            q("UPDATE applications SET status='rejected' WHERE id=?", [$app['id']]); log_action('Rejected application #' . $app['id']);
            flash('Application rejected.');
        } else {
            $ok = array_filter(rooms_with_space($app['gender']), fn($r) => $r['id'] == (int)$_POST['room_id']);
            if ($ok) {
                q('INSERT INTO allocations(student_id,room_id,start_date) VALUES(?,?,CURDATE())', [$app['student_id'], (int)$_POST['room_id']]);
                q("UPDATE applications SET status='allocated' WHERE id=?", [$app['id']]);
                log_action('Allocated application #' . $app['id'] . ' to room ' . (int)$_POST['room_id']);
                flash('Room allocated.');
            } else flash('That room is full or not suitable for this student.');
        }
    }
    go('admin/allocate.php');
}
$apps = q("SELECT a.*, u.name, u.reg_no, u.gender FROM applications a JOIN users u ON u.id=a.student_id
           WHERE a.status='pending' ORDER BY a.score DESC, a.applied_at ASC")->fetchAll();
$title = 'Allocate'; include '../includes/header.php'; ?>
<h1>Allocate rooms</h1>
<p class="hint">Applicants are sorted by priority score, highest first. The score breakdown is visible to the student.</p>
<?php if (!$apps): ?><p>No pending applications.</p><?php endif; ?>
<?php foreach ($apps as $a): $rooms = rooms_with_space($a['gender']); ?>
<form method="post" class="card"><?= csrf_field() ?>
  <input type="hidden" name="app_id" value="<?= $a['id'] ?>">
  <p><strong><?= e($a['name']) ?></strong> (<?= e($a['reg_no']) ?>, <?= e($a['gender']) ?>) &mdash; score <strong><?= $a['score'] ?></strong></p>
  <p class="hint"><?= e($a['breakdown']) ?></p>
  <select name="room_id"><?php foreach ($rooms as $r): ?><option value="<?= $r['id'] ?>"><?= e($r['hostel']) ?> <?= e($r['room_no']) ?> (<?= $r['capacity'] - $r['used'] ?> free)</option><?php endforeach; ?></select>
  <button name="do" value="allocate" <?= $rooms ? '' : 'disabled' ?>>Allocate</button>
  <button name="do" value="reject" class="secondary">Reject</button>
</form>
<?php endforeach; include '../includes/footer.php'; ?>
