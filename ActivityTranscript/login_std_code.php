<?php
require __DIR__ . '/inc/bootstrap.php';
require_post('login_std.php');

// Accept the student code with or without its dash, and the ID with or without separators.
$code = preg_replace('/\D/', '', post_string('suser'));
$citizenId = preg_replace('/\D/', '', post_string('spass'));
$code = strlen($code) === 13 ? substr($code, 0, 12) . '-' . substr($code, 12) : '';

$codeKey = 'login:' . $code;
$ipKey = $codeKey . ':' . $_SERVER['REMOTE_ADDR'];
if ($code !== '' && (throttled($ipKey, 5, 15) || throttled($codeKey, 20, 15))) {
    flash('เข้าสู่ระบบผิดหลายครั้ง กรุณารอ 15 นาทีแล้วลองใหม่');
    redirect('login_std.php');
}

$q = db()->prepare('SELECT id, citizen_id_hash FROM students WHERE student_code = ?');
$q->execute([$code]);
$student = $q->fetch();
// Verify against a throwaway hash when there is no such student, so timing reveals nothing.
$hash = $student ? $student['citizen_id_hash'] : '$2y$10$853HcYXu4cmXfswVajkzJ.xmORvRyeBTa8eAmmtQ9ZKFhoeV49wyG';
if (!password_verify($citizenId, $hash) || !$student) {
    if ($code !== '') {
        record_attempt($ipKey);
        record_attempt($codeKey);
    }
    flash('รหัสนักศึกษา หรือหมายเลขบัตรประชาชนไม่ถูกต้อง');
    redirect('login_std.php');
}

session_regenerate_id(true);
unset($_SESSION['csrf']);
$_SESSION['sess_ATstduser'] = (int) $student['id'];
redirect('std_menu.php');
