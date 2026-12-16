<?php
require '../includes/functions.php'; require_login('warden');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    if ($_POST['do'] === 'add_room') {
        try { q('INSERT INTO rooms(hostel_id,room_no,capacity) VALUES(?,?,?)', [(int)$_POST['hostel_id'], trim($_POST['room_no']), max(1, min(8, (int)$_POST['capacity']))]); flash('Room added.'); }
        catch (PDOException $ex) { flash('That room number already exists in this hostel.'); }
    } elseif ($_POST['do'] === 'checkout') {
        q('UPDATE allocations SET end_date=CURDATE() WHERE id=? AND end_date IS NULL', [(int)$_POST['alloc_id']]);
        log_action('Checked out allocation #' . (int)$_POST['alloc_id']); flash('Student checked out.');
    }
    go('admin/rooms.php');
}
$hostels = q('SELECT * FROM hostels')->fetchAll();
$rooms = q('SELECT r.*, h.name hostel FROM rooms r JOIN hostels h ON h.id=r.hostel_id ORDER BY h.name, r.room_no')->fetchAll();
$title = 'Rooms'; include '../includes/header.php'; ?>
<h1>Rooms</h1>
<form method="post" class="card"><?= csrf_field() ?><input type="hidden" name="do" value="add_room">
  <select name="hostel_id"><?php foreach ($hostels as $h): ?><option value="<?= $h['id'] ?>"><?= e($h['name']) ?></option><?php endforeach; ?></select>
  <input name="room_no" placeholder="Room no." required>
  <input type="number" name="capacity" value="2" min="1" max="8">
  <button>Add room</button>
</form>
<?php foreach ($rooms as $r):
  $res = q('SELECT a.id, u.name, u.reg_no FROM allocations a JOIN users u ON u.id=a.student_id WHERE a.room_id=? AND a.end_date IS NULL', [$r['id']])->fetchAll(); ?>
<div class="card"><strong><?= e($r['hostel']) ?> &ndash; <?= e($r['room_no']) ?></strong> (<?= count($res) ?>/<?= $r['capacity'] ?>)
  <?php foreach ($res as $x): ?>
    <form method="post" class="row"><?= csrf_field() ?><input type="hidden" name="do" value="checkout"><input type="hidden" name="alloc_id" value="<?= $x['id'] ?>">
      <?= e($x['name']) ?> (<?= e($x['reg_no']) ?>) <button class="secondary">Check out</button></form>
  <?php endforeach; ?>
</div>
<?php endforeach; include '../includes/footer.php'; ?>
