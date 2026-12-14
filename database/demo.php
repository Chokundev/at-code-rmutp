<?php
declare(strict_types=1);

// Fictional people. Citizen IDs starting with 0000 are never issued.
const DEMO_STUDENTS = [
    // student code, citizen ID, title, first name, last name, major
    ['000000000001-1', '0000000000001', 'นาย', 'ทดสอบ', 'ยังไม่ผ่าน', 'วิทยาการคอมพิวเตอร์'],
    ['000000000002-2', '0000000000002', 'นางสาว', 'ตัวอย่าง', 'ผ่านเกณฑ์', 'วิทยาการคอมพิวเตอร์'],
];

// Slips nobody has used yet: usable, expired.
const DEMO_OPEN_CODE = '692050901demo001';
const DEMO_EXPIRED_CODE = '692050902demo002';

function seed_demo(PDO $pdo): void
{
    $pdo->beginTransaction();
    $pdo->exec("INSERT INTO faculties (name) VALUES ('วิทยาศาสตร์และเทคโนโลยี'), ('วิศวกรรมศาสตร์')");

    $student = $pdo->prepare('INSERT INTO students
        (student_code, citizen_id_hash, title, first_name, last_name, major, faculty_id, level_id)
        VALUES (?, ?, ?, ?, ?, ?, 1, 1)');
    $studentIds = [];
    foreach (DEMO_STUDENTS as $s) {
        $s[1] = password_hash($s[1], PASSWORD_DEFAULT);
        $student->execute($s);
        $studentIds[] = (int) $pdo->lastInsertId();
    }

    $unit = 'กองพัฒนานักศึกษา';
    $faculty = 'คณะวิทยาศาสตร์และเทคโนโลยี';
    $activities = [
        // code, year, name, organizer, type, core_no, area_no, hours
        ['671050001', 2567, 'ปฐมนิเทศนักศึกษาใหม่ ปีการศึกษา 2567 (AT01.ปฐมนิเทศนักศึกษาใหม่ของมหาวิทยาลัย)', $unit, 'university', 1, null, 3],
        ['671700001', 2567, 'ปฐมนิเทศนักศึกษาใหม่ระดับคณะ (AT02.ปฐมนิเทศนักศึกษาใหม่ของคณะที่สังกัด)', $faculty, 'university', 2, null, 3],
        ['671050002', 2567, 'พิธีบายศรีสู่ขวัญ (AT03.บายศรีสู่ขวัญของมหาวิทยาลัย)', $unit, 'university', 3, null, 3],
        ['671700002', 2567, 'พิธีบายศรีสู่ขวัญระดับคณะ (AT04.บายศรีสู่ขวัญของคณะที่สังกัด)', $faculty, 'university', 4, null, 3],
        ['671050003', 2567, 'พิธีไหว้ครู (AT05.ไหว้ครูของมหาวิทยาลัย)', $unit, 'university', 5, null, 3],
        ['671700003', 2567, 'พิธีไหว้ครูระดับคณะ (AT06.ไหว้ครูของคณะที่สังกัด)', $faculty, 'university', 6, null, 3],
        ['671050004', 2567, 'กิจกรรมตัวอย่าง วันสถาปนามหาวิทยาลัย', $unit, 'university', 8, null, 3],
        ['681050001', 2568, 'กิจกรรมตัวอย่าง เปิดโลกกิจกรรม', $unit, 'university', 8, null, 3],
        ['681050002', 2568, 'กิจกรรมตัวอย่าง เลือกตั้งสโมสรนักศึกษา', $unit, 'university', 8, null, 3],
        ['671700010', 2567, 'อบรมตัวอย่าง การเขียนโปรแกรมเบื้องต้น', $faculty, 'graduate', null, 1, 3],
        ['681700010', 2568, 'อบรมตัวอย่าง ความปลอดภัยไซเบอร์', $faculty, 'graduate', null, 1, 6],
        ['671050010', 2567, 'กีฬาภายในตัวอย่าง', $unit, 'graduate', null, 2, 3],
        ['681050010', 2568, 'เดิน-วิ่งการกุศลตัวอย่าง', $unit, 'graduate', null, 2, 3],
        ['671050011', 2567, 'จิตอาสาพัฒนาชุมชนตัวอย่าง', $unit, 'graduate', null, 3, 3],
        ['681050011', 2568, 'ปลูกป่าชายเลนตัวอย่าง', $unit, 'graduate', null, 3, 6],
        ['671050012', 2567, 'ทำบุญตักบาตรตัวอย่าง', $unit, 'graduate', null, 4, 1],
        ['681050012', 2568, 'บรรยายธรรมตัวอย่าง', $unit, 'graduate', null, 4, 3],
        ['691050010', 2569, 'ลอยกระทงตัวอย่าง', $unit, 'graduate', null, 5, 3],
        // Only the second student holds the next two.
        ['692700001', 2569, 'ปัจฉิมนิเทศระดับคณะ (AT07.ปัจฉิมนิเทศของคณะที่สังกัด)', $faculty, 'university', 7, null, 3],
        ['692050010', 2569, 'สงกรานต์ตัวอย่าง', $unit, 'graduate', null, 5, 3],
        // AT-Code examples.
        ['692050900', 2569, 'โครงการตัวอย่างที่ลงทะเบียนแล้ว (ด้านบำเพ็ญประโยชน์ หรือรักษาสิ่งแวดล้อม)', $unit, 'graduate', null, 3, 3],
        ['692050901', 2569, 'โครงการตัวอย่างสำหรับทดลองลงทะเบียน (ด้านอนุรักษ์ศิลปวัฒนธรรม)', $unit, 'graduate', null, 5, 3],
        ['692050902', 2569, 'โครงการตัวอย่างที่ AT-Code หมดอายุ', $unit, 'graduate', null, 1, 3],
    ];
    $activity = $pdo->prepare('INSERT INTO activities
        (code, academic_year, name, organizer, type, core_no, area_no, hours) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
    $register = $pdo->prepare('INSERT INTO registrations (student_id, activity_id, at_code_id, created_at) VALUES (?, ?, ?, ?)');
    $slip = $pdo->prepare('INSERT INTO at_codes (code, activity_id, serial_no, expire_date) VALUES (?, ?, ?, ?)');
    $now = date('Y-m-d H:i:s');
    $ids = [];
    foreach ($activities as $i => $a) {
        $activity->execute($a);
        $ids[$a[0]] = $id = (int) $pdo->lastInsertId();
        if ($i < 18) {
            $register->execute([$studentIds[0], $id, null, $now]);
        }
        if ($i < 20) {
            $register->execute([$studentIds[1], $id, null, $now]);
        }
    }

    $nextMonth = date('Y-m-d', strtotime('+30 days'));
    $slip->execute(['692050900demo000', $ids['692050900'], 1, $nextMonth]);
    $register->execute([$studentIds[0], $ids['692050900'], (int) $pdo->lastInsertId(), $now]);
    $slip->execute([DEMO_OPEN_CODE, $ids['692050901'], 1, $nextMonth]);
    $slip->execute([DEMO_EXPIRED_CODE, $ids['692050902'], 1, date('Y-m-d', strtotime('-1 day'))]);
    $pdo->commit();
}
