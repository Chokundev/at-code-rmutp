<?php
declare(strict_types=1);

// Errors go to the server log, never to the page.
ini_set('display_errors', '0');
ini_set('log_errors', '1');
date_default_timezone_set('Asia/Bangkok');

require __DIR__ . '/db.php';
require __DIR__ . '/summary.php';
require __DIR__ . '/layout.php';

set_exception_handler(function (Throwable $e): void {
    error_log((string) $e);
    if (!headers_sent()) {
        http_response_code(500);
    }
    echo 'ระบบขัดข้องชั่วคราว กรุณาลองใหม่อีกครั้ง';
});

header('Content-Type: text/html; charset=UTF-8');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('Permissions-Policy: camera=(), microphone=(), geolocation=()');

session_name('ATSESSID');
session_set_cookie_params([
    'path' => '/',
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'httponly' => true,
    'samesite' => 'Lax',
]);
ini_set('session.use_strict_mode', '1');
session_start();

function h($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function redirect(string $to): void
{
    header("Location: $to", true, 303);
    exit;
}

function csrf_field(): string
{
    $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '" />';
}

/** Only accept a POST that carries this session's token. */
function require_post(string $back): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        redirect($back);
    }
    $sent = $_POST['csrf'] ?? '';
    if (!is_string($sent) || !hash_equals($_SESSION['csrf'] ?? '', $sent) || $sent === '') {
        flash('หน้านี้หมดอายุ กรุณาลองใหม่อีกครั้ง');
        redirect($back);
    }
}

function post_string(string $name): string
{
    $value = $_POST[$name] ?? '';
    return is_string($value) ? trim($value) : '';
}

function flash(string $message): void
{
    $_SESSION['flash'] = $message;
}

/** Emits the pending message as the kind of alert box the old system era uses. */
function flash_script(): string
{
    $message = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $message === null ? '' : '<script>alert('
        . json_encode($message, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT)
        . ');</script>';
}

function require_student(): array
{
    $id = $_SESSION['sess_ATstduser'] ?? null;
    if ($id !== null) {
        $q = db()->prepare('SELECT s.*, f.name AS faculty, l.name AS level_name
            FROM students s JOIN faculties f ON f.id = s.faculty_id
            JOIN education_levels l ON l.id = s.level_id WHERE s.id = ?');
        $q->execute([$id]);
        if ($student = $q->fetch()) {
            return $student;
        }
        unset($_SESSION['sess_ATstduser']);
    }
    redirect('login_std.php');
}

/** True once $key has $max or more recorded attempts in the last $minutes. */
function throttled(string $key, int $max, int $minutes): bool
{
    $q = db()->prepare('SELECT COUNT(*) FROM attempts WHERE throttle_key = ? AND created_at > ?');
    $q->execute([$key, date('Y-m-d H:i:s', time() - $minutes * 60)]);
    return (int) $q->fetchColumn() >= $max;
}

function record_attempt(string $key): void
{
    db()->prepare('DELETE FROM attempts WHERE created_at < ?')->execute([date('Y-m-d H:i:s', time() - 86400)]);
    db()->prepare('INSERT INTO attempts (throttle_key, created_at) VALUES (?, ?)')
        ->execute([$key, date('Y-m-d H:i:s')]);
}

function buddhist_date(string $date, string $format = 'm-d'): string
{
    $t = new DateTimeImmutable($date);
    return ((int) $t->format('Y') + 543) . '-' . $t->format($format);
}

/** 652050038 -> 652-050-038 */
function format_activity_code(string $code): string
{
    return implode('-', str_split($code, 3));
}

const AT_AREAS = [
    1 => 'วิชาการและวิชาชีพ',
    2 => 'กีฬาและนันทนาการ',
    3 => 'บำเพ็ญประโยชน์ หรือรักษาสิ่งแวดล้อม',
    4 => 'เสริมสร้างคุณธรรม จริยธรรม',
    5 => 'อนุรักษ์ศิลปวัฒนธรรม',
];

/**
 * Activities whose hours count: entered directly by staff, or claimed with an
 * AT-Code whose expiry date has passed.
 */
function counted_activities(int $studentId): array
{
    $q = db()->prepare('SELECT a.* FROM registrations r
        JOIN activities a ON a.id = r.activity_id
        LEFT JOIN at_codes c ON c.id = r.at_code_id
        WHERE r.student_id = ? AND (c.id IS NULL OR c.expire_date < ?)
        ORDER BY a.academic_year, a.type, a.area_no, r.id');
    $q->execute([$studentId, date('Y-m-d')]);
    return $q->fetchAll();
}

function student_summary(array $student): array
{
    $q = db()->prepare('SELECT * FROM education_levels WHERE id = ?');
    $q->execute([$student['level_id']]);
    $criteria = $q->fetch();
    $q = db()->prepare('SELECT no, name, min_activities FROM core_items WHERE level_id = ? ORDER BY no');
    $q->execute([$student['level_id']]);
    return at_summarize(counted_activities((int) $student['id']), $criteria, $q->fetchAll());
}
