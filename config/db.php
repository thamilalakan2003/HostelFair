<?php

if (!defined('BASE')) {
    define('BASE', '/hostelfair/');
}

$host = 'sql212.infinityfree.com';
$dbname = 'if0_43705192_hostelfair';
$username = 'if0_43705192';
$password = 'TTTt190500';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
