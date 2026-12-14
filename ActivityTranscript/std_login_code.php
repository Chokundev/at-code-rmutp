<?php
// Claims an AT-Code. The file name is the original system's.
require __DIR__ . '/inc/bootstrap.php';
$s = require_student();
require_post('std_atcode.php');

function finish(string $message): void
{
    flash($message);
    redirect('std_atcode.php');
}

$key = 'atcode:' . $s['id'];
if (throttled($key, 10, 10)) {
    finish('กรอก AT-Code ผิดหลายครั้ง กรุณารอ 10 นาทีแล้วลองใหม่');
}

$code = strtolower(post_string('at_code'));
$slip = false;
if (preg_match('/^\d{9}[a-z0-9]{7}$/', $code)) {
    $q = db()->prepare('SELECT id, activity_id, expire_date FROM at_codes WHERE code = ?');
    $q->execute([$code]);
    $slip = $q->fetch();
}
if (!$slip) {
    record_attempt($key);
    finish('ไม่พบ AT-Code นี้ กรุณาตรวจสอบรหัสอีกครั้ง');
}
if ($slip['expire_date'] < date('Y-m-d')) {
    finish('AT-Code นี้หมดอายุแล้ว ถือว่าท่านสละสิทธิ์การรับชั่วโมงกิจกรรม');
}

// No check-then-insert: the unique keys decide, so simultaneous requests cannot both win.
try {
    db()->prepare('INSERT INTO registrations (student_id, activity_id, at_code_id, created_at) VALUES (?, ?, ?, ?)')
        ->execute([$s['id'], $slip['activity_id'], $slip['id'], date('Y-m-d H:i:s')]);
} catch (PDOException $e) {
    if (($e->errorInfo[1] ?? 0) !== 1062) {
        throw $e;
    }
    $q = db()->prepare('SELECT 1 FROM registrations WHERE student_id = ? AND activity_id = ?');
    $q->execute([$s['id'], $slip['activity_id']]);
    finish($q->fetch() ? 'ท่านลงทะเบียนกิจกรรมนี้ไปแล้ว' : 'AT-Code นี้ถูกใช้ลงทะเบียนไปแล้ว');
}
finish('ลงทะเบียน AT-Code เรียบร้อยแล้ว');
