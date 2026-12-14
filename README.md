# ระบบทรานสคริปต์กิจกรรม (AT-Code) ฝั่งนักศึกษา

PHP 8 ล้วน + MySQL/MariaDB + Apache ไม่มี framework และไม่ต้อง build

## ติดตั้งบน XAMPP

1. เปิด Apache และ MySQL ใน XAMPP Control Panel
2. สร้างฐานข้อมูลพร้อมข้อมูลสมมติ (ถ้ามีตารางอยู่แล้ว สคริปต์จะหยุดโดยไม่แก้อะไร)

       C:\xampp\php\php.exe database\install.php --demo

3. เปิด http://localhost/at-code-rmutp/ ค่าสำหรับ login และ AT-Code ตัวอย่างอยู่ใน `database/demo.php`

ถ้า MySQL ไม่ได้ใช้ root แบบไม่มีรหัสผ่าน ให้คัดลอก `ActivityTranscript/inc/config.sample.php` เป็น `config.php` แล้วแก้ค่า

## กติกา

- AT-Code = รหัสกิจกรรม 9 หลัก + อักขระ 7 ตัว ใช้ได้ครั้งเดียว และนักศึกษารับได้กิจกรรมละครั้ง
- ชั่วโมงจาก AT-Code เริ่มนับหลังพ้นวันหมดอายุ ระหว่างนั้นแสดงที่หน้า "ลง AT-Code"
- เกณฑ์ผ่านอยู่ในตาราง `education_levels` และ `core_items` แยกตามระดับการศึกษา ตอนนี้มีเฉพาะ ป.ตรี 4 ปี ภาคปกติ

## ทดสอบ

    C:\xampp\php\php.exe tests\summary_test.php

## ก่อนใช้จริง

- เปิดผ่าน HTTPS เท่านั้น และสร้างผู้ใช้ MySQL เฉพาะของระบบนี้
- ไฟล์ `.htaccess` ต้องมีผล (`AllowOverride`) เพื่อปิดโฟลเดอร์ `.git`, `inc`, `database`, `tests`
- อย่าใช้ `--demo` กับฐานข้อมูลจริง
