<?php
// Open once in the browser, then DELETE this file from the server.
require 'includes/functions.php';
if (q("SELECT COUNT(*) c FROM users WHERE role='warden'")->fetch()['c'] > 0) exit('Warden already exists. Delete setup.php.');
$pw = $cfg['warden_password'] ?? '';
if (strlen($pw) < 8) exit('Set warden_password (8+ characters) in config/db.local.php first.');
q('INSERT INTO users(reg_no,name,email,gender,password_hash,role) VALUES(?,?,?,?,?,?)',
  ['WARDEN01', 'Hostel Warden', 'warden@hostel.local', 'male', password_hash($pw, PASSWORD_DEFAULT), 'warden']);
echo 'Warden created (warden@hostel.local). Now delete setup.php.';
