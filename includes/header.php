<?php $u = user(); ?>
<!doctype html>
<html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($title ?? 'HostelFair') ?> | HostelFair</title>
<link rel="stylesheet" href="<?= BASE ?>assets/style.css">
</head><body>
<header class="top"><a class="brand" href="<?= BASE ?>">HostelFair</a>
<nav>
<?php if ($u && $u['role'] === 'warden'): ?>
  <a href="<?= BASE ?>admin/dashboard.php">Dashboard</a>
  <a href="<?= BASE ?>admin/allocate.php">Allocate</a>
  <a href="<?= BASE ?>admin/rooms.php">Rooms</a>
  <a href="<?= BASE ?>admin/tickets.php">Faults</a>
  <a href="<?= BASE ?>admin/swaps.php">Swaps</a>
<?php elseif ($u): ?>
  <a href="<?= BASE ?>student/dashboard.php">My room</a>
  <a href="<?= BASE ?>student/apply.php">Apply</a>
  <a href="<?= BASE ?>student/tickets.php">Report a fault</a>
  <a href="<?= BASE ?>student/swap.php">Request swap</a>
<?php endif; ?>
<?php if ($u): ?><a href="<?= BASE ?>auth/logout.php">Log out (<?= e($u['name']) ?>)</a><?php endif; ?>
</nav></header>
<main>
<?php if ($m = flash()): ?><p class="notice"><?= e($m) ?></p><?php endif; ?>
