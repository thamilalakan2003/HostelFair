<?php
require 'includes/functions.php';
if (!user()) go('auth/login.php');
go(user()['role'] === 'warden' ? 'admin/dashboard.php' : 'student/dashboard.php');
