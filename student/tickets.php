<?php
require '../includes/functions.php'; require_login('student');
$uid = user()['id']; $alloc = current_allocation($uid); $err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $alloc) {
    csrf_check();
    $photo = null;
    if (!empty($_FILES['photo']['name'])) {
        $ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, ['jpg', 'jpeg', 'png']) || $_FILES['photo']['size'] > 2097152 || !@getimagesize($_FILES['photo']['tmp_name'])) $err = 'Photo must be JPG or PNG under 2 MB.';
        else {
            $photo = bin2hex(random_bytes(8)) . '.' . $ext;
            if (!move_uploaded_file($_FILES['photo']['tmp_name'], __DIR__ . '/../assets/uploads/' . $photo)) { $photo = null; $err = 'Photo upload failed. Try again.'; }
        }
    }
    $cat = in_array($_POST['category'], ['electrical', 'plumbing', 'furniture', 'other']) ? $_POST['category'] : 'other';
    if (!$err && trim($_POST['description']) !== '') {
        q('INSERT INTO tickets(student_id,room_id,category,description,photo) VALUES(?,?,?,?,?)',
          [$uid, $alloc['room_id'], $cat, trim($_POST['description']), $photo]);
        flash('Fault reported. You can track its status on your dashboard.'); go('student/dashboard.php');
    }
}
$title = 'Report a fault'; include '../includes/header.php'; ?>
<h1>Report a fault</h1>
<?php if (!$alloc): ?><p class="notice">You need an allocated room to report a fault.</p>
<?php else: ?>
<?php if ($err): ?><p class="error"><?= e($err) ?></p><?php endif; ?>
<form method="post" enctype="multipart/form-data" class="card narrow"><?= csrf_field() ?>
  <p>Room: <?= e($alloc['hostel']) ?> <?= e($alloc['room_no']) ?></p>
  <label>Category <select name="category"><option>electrical</option><option>plumbing</option><option>furniture</option><option>other</option></select></label>
  <label>What is broken? <textarea name="description" rows="3" required></textarea></label>
  <label>Photo (optional) <input type="file" name="photo" accept=".jpg,.jpeg,.png"></label>
  <button>Send report</button>
</form>
<?php endif; include '../includes/footer.php'; ?>
