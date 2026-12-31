<?php
require '../includes/functions.php'; require_login('student');
$uid = user()['id']; $err = '';
if (current_allocation($uid)) { flash('You already have a room.'); go('student/dashboard.php'); }
$pending = q("SELECT id FROM applications WHERE student_id=? AND status='pending'", [$uid])->fetch();
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$pending) {
    csrf_check();
    $d = (int)$_POST['distance_km']; $y = (int)$_POST['academic_year'];
    if ($d < 0 || $d > 1000 || $y < 1 || $y > 4) $err = 'Check the distance (0-1000 km) and year (1-4).';
    else {
        $b = isset($_POST['bursary']) ? 1 : 0; $s = isset($_POST['special_needs']) ? 1 : 0;
        [$score, $why] = compute_score($d, $y, $b, $s);
        q('INSERT INTO applications(student_id,distance_km,academic_year,bursary,special_needs,score,breakdown) VALUES(?,?,?,?,?,?,?)',
          [$uid, $d, $y, $b, $s, $score, $why]);
        log_action("Application submitted, score $score");
        flash("Application submitted. Your priority score is $score ($why)."); go('student/dashboard.php');
    }
}
$title = 'Apply'; include '../includes/header.php'; ?>
<h1>Apply for a hostel room</h1>
<?php if ($pending): ?><p class="notice">You already have a pending application.</p>
<?php else: ?>
<?php if ($err): ?><p class="error"><?= e($err) ?></p><?php endif; ?>
<form method="post" class="card narrow"><?= csrf_field() ?>
  <label>Distance from home to campus (km) <input type="number" name="distance_km" min="0" max="1000" required></label>
  <label>Academic year <select name="academic_year"><option>1</option><option>2</option><option>3</option><option>4</option></select></label>
  <label class="inline"><input type="checkbox" name="bursary"> I receive a bursary / Mahapola</label>
  <label class="inline"><input type="checkbox" name="special_needs"> I have a medical or special need</label>
  <p class="hint">Your score is calculated from these answers and shown to you, so you can see how your priority was decided.</p>
  <button>Submit application</button>
</form>
<?php endif; include '../includes/footer.php'; ?>
