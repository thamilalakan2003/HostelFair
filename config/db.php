<?php
// Database settings are read from db.local.php, which is NOT uploaded to GitHub.
$cfgFile = __DIR__ . '/db.local.php';
if (!is_file($cfgFile)) die('Missing config/db.local.php. Copy db.local.example.php and fill in your details.');
$cfg = require $cfgFile;

// Work out the site's base URL, so it runs in htdocs/ or in a sub-folder.
if (!defined('BASE')) {
    $root = str_replace('\\', '/', realpath(dirname(__DIR__)));
    $file = str_replace('\\', '/', realpath($_SERVER['SCRIPT_FILENAME']));
    $rel  = substr($file, strlen($root));                       // e.g. /auth/login.php
    define('BASE', substr($_SERVER['SCRIPT_NAME'], 0, -strlen($rel)) . '/');
}

try {
    $pdo = new PDO(
        "mysql:host={$cfg['host']};port={$cfg['port']};dbname={$cfg['dbname']};charset=utf8mb4",
        $cfg['username'],
        $cfg['password'],
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    $pdo->exec("SET time_zone = '+05:30'");   // Sri Lanka time
} catch (PDOException $e) {
    error_log($e->getMessage());
    die('Database connection failed. Check config/db.local.php.');
}
