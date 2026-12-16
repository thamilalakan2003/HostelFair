<?php
session_start();
require_once __DIR__ . '/../config/db.php';

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function q($sql, $p = []) { global $pdo; $s = $pdo->prepare($sql); $s->execute($p); return $s; }
function go($path) { header('Location: ' . BASE . $path); exit; }
function user() { return $_SESSION['user'] ?? null; }
function require_login($role = null) {
    if (!user()) go('auth/login.php');
    if ($role && user()['role'] !== $role) { http_response_code(403); exit('Access denied'); }
}
function csrf_field() {
    if (empty($_SESSION['t'])) $_SESSION['t'] = bin2hex(random_bytes(16));
    return '<input type="hidden" name="t" value="' . $_SESSION['t'] . '">';
}
function csrf_check() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hash_equals($_SESSION['t'] ?? '', $_POST['t'] ?? ''))
        exit('Invalid form token. Go back and try again.');
}
function flash($m = null) {
    if ($m !== null) { $_SESSION['f'] = $m; return; }
    $x = $_SESSION['f'] ?? ''; unset($_SESSION['f']); return $x;
}
function log_action($a) { q('INSERT INTO audit_log(user_id,action) VALUES(?,?)', [$_SESSION['user']['id'] ?? null, $a]); }

/* Priority score: higher = higher priority. Returns [score, explanation]. */
function compute_score($distance, $year, $bursary, $special) {
    $d = min(40, (int)floor($distance / 5));                // 1 pt per 5 km, max 40
    $y = [1 => 15, 2 => 10, 3 => 10, 4 => 5][$year] ?? 5;    // junior years first
    $b = $bursary ? 20 : 0;
    $s = $special ? 30 : 0;
    $total = $d + $y + $b + $s;
    return [$total, "Distance $d + Year $y + Bursary $b + Special needs $s"];
}
function current_allocation($uid) {
    return q('SELECT a.*, r.room_no, r.hostel_id, h.name hostel FROM allocations a
              JOIN rooms r ON r.id=a.room_id JOIN hostels h ON h.id=r.hostel_id
              WHERE a.student_id=? AND a.end_date IS NULL', [$uid])->fetch();
}
function rooms_with_space($gender) {
    return q('SELECT r.id, r.room_no, h.name hostel, r.capacity,
                (SELECT COUNT(*) FROM allocations a WHERE a.room_id=r.id AND a.end_date IS NULL) used
              FROM rooms r JOIN hostels h ON h.id=r.hostel_id
              WHERE h.gender_type=? HAVING used < capacity ORDER BY h.name, r.room_no', [$gender])->fetchAll();
}
