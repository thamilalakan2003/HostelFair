<?php
require '../includes/functions.php';
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $u = q('SELECT * FROM users WHERE email=?', [trim($_POST['email'])])->fetch();
    if ($u && password_verify($_POST['password'], $u['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = ['id' => $u['id'], 'name' => $u['name'], 'role' => $u['role'], 'gender' => $u['gender']];
        log_action('Login');
        go('index.php');
    }
    $err = 'Email or password is incorrect.';
}
$title = 'Log in'; include '../includes/header.php'; ?>
<h1>Log in</h1>
<?php if ($err): ?><p class="error"><?= e($err) ?></p><?php endif; ?>
<form method="post" class="card narrow"><?= csrf_field() ?>
  <label>Email <input type="email" name="email" required></label>
  <label>Password <input type="password" name="password" required></label>
  <button>Log in</button>
  <p>New student? <a href="register.php">Create an account</a></p>
</form>
<?php include '../includes/footer.php'; ?>
