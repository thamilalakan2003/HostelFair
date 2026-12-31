<?php
require '../includes/functions.php'; require_login('warden');
header('Content-Type: text/csv'); header('Content-Disposition: attachment; filename="allocations.csv"');
$o = fopen('php://output', 'w'); fputcsv($o, ['Reg no', 'Name', 'Hostel', 'Room', 'Start date'], ',', '"', '');
foreach (q('SELECT u.reg_no,u.name,h.name hostel,r.room_no,a.start_date FROM allocations a JOIN users u ON u.id=a.student_id
            JOIN rooms r ON r.id=a.room_id JOIN hostels h ON h.id=r.hostel_id WHERE a.end_date IS NULL ORDER BY h.name,r.room_no')->fetchAll(PDO::FETCH_ASSOC) as $row) fputcsv($o, $row, ',', '"', '');
