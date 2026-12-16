<?php
// Run once in the browser: http://localhost/hostelfair/setup.php  then DELETE this file.
require 'includes/functions.php';
if (q("SELECT COUNT(*) c FROM users WHERE role='warden'")->fetch()['c'] > 0) exit('Warden already exists. Delete setup.php.');
q('INSERT INTO users(reg_no,name,email,gender,password_hash,role) VALUES(?,?,?,?,?,?)',
  ['WARDEN01', 'Hostel Warden', 'warden@hostel.local', 'male', password_hash('Warden@123', PASSWORD_DEFAULT), 'warden']);
echo 'Warden created. Login: warden@hostel.local / Warden@123 . Now delete setup.php.';
