<?php
require '../includes/functions.php'; require_login('warden');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $st = in_array($_POST['status'], ['open', 'in_progress', 'resolved']) ? $_POST['status'] : 'open';
    q("UPDATE tickets SET status=?, resolved_at=IF(?='resolved', NOW(), NULL) WHERE id=?", [$st, $st, (int)$_POST['id']]);
    log_action('Ticket #' . (int)$_POST['id'] . " set to $st"); go('admin/tickets.php');
}
$rows = q("SELECT t.*, u.name, r.room_no FROM tickets t JOIN users u ON u.id=t.student_id JOIN rooms r ON r.id=t.room_id
           ORDER BY t.status='resolved', t.created_at DESC")->fetchAll();
$title = 'Faults'; include '../includes/header.php'; ?>
<h1>Fault reports</h1>
<?php if (!$rows) echo '<p>No fault reports.</p>'; foreach ($rows as $t): ?>
<form method="post" class="card"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $t['id'] ?>">
  <p><strong>#<?= $t['id'] ?> <?= e($t['category']) ?></strong> &ndash; room <?= e($t['room_no']) ?>, reported by <?= e($t['name']) ?> on <?= e($t['created_at']) ?></p>
  <p><?= e($t['description']) ?></p>
  <?php if ($t['photo']): ?><p><a href="<?= BASE ?>assets/uploads/<?= e($t['photo']) ?>" target="_blank">View photo</a></p><?php endif; ?>
  <select name="status"><?php foreach (['open', 'in_progress', 'resolved'] as $s): ?><option <?= $t['status'] === $s ? 'selected' : '' ?>><?= $s ?></option><?php endforeach; ?></select>
  <button>Update</button>
</form>
<?php endforeach; include '../includes/footer.php'; ?>
