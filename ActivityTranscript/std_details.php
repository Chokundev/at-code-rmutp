<?php
require __DIR__ . '/inc/bootstrap.php';
$s = require_student();
page_top();
?>
<table width="1000" border="0" align="center" cellpadding="0" cellspacing="0">
  <tr>
    <td align="center" valign="top" bgcolor="#FFFFFF" scope="col"><?php student_info($s); ?>
      <br>
<table width="900" border="1" cellspacing="0" cellpadding="0">
  <tr>
    <th height="32" colspan="4" bgcolor="#D5D5D5" scope="col">รายละเอียดการเข้าร่วมกิจกรรมเสริมหลักสูตร</th>
  </tr>
  <tr>
    <td width="54" align="center" bgcolor="#D5D5D5"><strong>ปีการ<br>ศึกษา</strong></td>
    <td width="206" align="center" bgcolor="#D5D5D5"><strong>ประเภทกิจกรรม/ด้าน</strong></td>
    <td width="575" align="center" bgcolor="#D5D5D5"><strong>รหัสกิจกรรม/ชื่อกิจกรรม/โครงการ</strong></td>
    <td width="55" align="center" bgcolor="#D5D5D5"><strong>จำนวน<br>ชั่วโมง</strong></td>
  </tr>
<?php foreach (counted_activities((int) $s['id']) as $a): ?>
  <tr>
    <td align="center"><?= (int) $a['academic_year'] ?></td>
    <td>&nbsp;<b>กิจกรรม</b> <?php if ($a['type'] === 'university'): ?>มหาวิทยาลัย<?php else: ?>บัณฑิตพึงประสงค์ฯ<br> &nbsp;<b>ด้าน</b> <?= h(AT_AREAS[(int) $a['area_no']]) ?><?php endif; ?></td>
    <td>&nbsp;<b><?= h(format_activity_code($a['code'])) ?></b><br>&nbsp;<?= h($a['name']) ?></td>
    <td align="center"><?= (int) $a['hours'] ?></td>
  </tr>
<?php endforeach; ?>
</table>
      <p>&nbsp;</p>
    </td>
  </tr>
</table>
<?php page_bottom();
