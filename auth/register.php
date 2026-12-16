<?php
require '../includes/functions.php';
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $reg = trim($_POST['reg_no']); 
	$name = trim($_POST['name']); 
	$email = trim($_POST['email']);
	$password=trim ($_POST['password']);
    if (!preg_match('~^\d{4}/[A-Z]{3,5}/\d{1,4}$~', $reg)) 
		{
			$err = 'Registration number format: 2022/ICTS/142';
		}
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) 
	{
		$err = 'Enter a valid email.';
	}
    elseif (strlen($_POST['password']) < 8)
	{
		$err = 'Password needs at least 8 characters.';
	}
    elseif (q('SELECT id FROM users WHERE reg_no=? OR email=?', [$reg, $email])->fetch()) 
	{
		$err = 'That registration number or email is already registered.';
	}
    else {
        q('INSERT INTO users(reg_no,name,email,gender,password,password_hash) VALUES(?,?,?,?,?,?)',
          [$reg, $name, $email, $_POST['gender'] === 'female' ? 'female' : 'male',$password, password_hash($_POST['password'], PASSWORD_DEFAULT)]);
        flash('Account created. Please log in.'); go('auth/login.php');
    }
}
$title = 'Register'; include '../includes/header.php'; ?>
<h1>Create student account</h1>
<?php if ($err): ?><p class="error"><?= e($err) ?></p><?php endif; ?>
<form method="post" class="card narrow"><?= csrf_field() ?>
  <label>Registration number <input name="reg_no" placeholder="2022/ICTS/142" required></label>
  <label>Full name <input name="name" placeholder="Sivanathan Thamilalakan" required></label>
  <label>Email <input type="email" name="email" placeholder="example@mail.com" required></label>
  <label>Gender <select name="gender"><option value="male">Male</option><option value="female">Female</option></select></label>
  <label>Password (8+ characters) <input type="password" name="password" required></label>
  <button>Create account</button>
</form>
<?php include '../includes/footer.php'; ?>
