<?php
require '../includes/functions.php';
session_destroy(); header('Location: ' . BASE . 'auth/login.php');
