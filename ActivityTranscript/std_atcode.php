<?php
require __DIR__ . '/inc/bootstrap.php';
$s = require_student();
$q = db()->prepare('SELECT a.code AS activity_code, a.name, a.organizer, a.type, a.area_no, a.hours,
        c.code, c.expire_date, r.created_at
    FROM registrations r
    JOIN at_codes c ON c.id = r.at_code_id
    JOIN activities a ON a.id = r.activity_id
    WHERE r.student_id = ? AND c.expire_date >= ? ORDER BY r.id');
$q->execute([$s['id'], date('Y-m-d')]);
$pending = $q->fetchAll();
$head = 'align="center" bgcolor="#6666FF" class="auto-style4" style="color: #FFFFFF"';
page_top('
body { text-align: justify; }
.auto-style13 { color: #FF00FF; }
.auto-style22 { text-align: right; font-size: x-large; }
.auto-style22_2 { text-align: right; font-size: x-large; color: #0000FF; }
.auto-style31 { text-align: left; }
.slip { font-size: small; font-weight: bold; padding-left: 16px; }
.slip .expiry { color: #FF0000; }
');
?>
<table width="1000" border="0" align="center" cellpadding="0" cellspacing="0">
  <tr>
    <td align="center" valign="top" bgcolor="#FFFFFF" scope="col">
      <strong><img src="pic/regis%20lanscape.jpg" width="800" alt="ลงทะเบียน AT-Code รับชั่วโมงกิจกรรม" /></strong><br>
      <br>
   <form action="std_login_code.php" method="post">
<?= csrf_field() ?>

      <table width="900" border="0" cellspacing="0" cellpadding="0">
          <tr>
            <td>&nbsp;</td>
          </tr>
          <tr>
            <td align="center">
              <table width="950" border="0" align="center" cellpadding="0" cellspacing="0">
                <tr>
                  <td width="293" class="auto-style22"><label for="stdcode">รหัสนักศึกษา</label>&nbsp;</td>
                  <td width="397" class="auto-style31"><input name="stdcode" type="text" class="auto-style15" id="stdcode" style="width: 280px; height: 47px; font-size: 28px; text-align: center;" value="<?= h($s['student_code']) ?>" size="30" maxlength="14" readonly="readonly" /></td>
                </tr>
                <tr>
                  <td height="5" colspan="2"></td>
                </tr>
                <tr>
                  <td align="right"><span class="auto-style22"><label for="at_code">รหัส AT-Code</label>&nbsp;</span></td>
                  <td><span class="auto-style31">
                    <input name="at_code" type="text" id="at_code" autocomplete="off" autocapitalize="none" spellcheck="false" style="width: 280px; height: 45px; font-size: x-large" size="30" maxlength="16" />
                    </span></td>
                </tr>
                <tr>
                  <td height="7" colspan="2"></td>
                </tr>
                <tr>
                  <td height="35" colspan="2" align="center" valign="bottom"><input name="Submit1" type="submit" class="auto-style22_2" value=" ลงทะเบียน " />
                    &nbsp;&nbsp;&nbsp;&nbsp;
                    <input name="Cancel" type="reset" class="auto-style22" value=" Cancel " /></td>
                </tr>
                <tr>
                  <td height="35" colspan="2" align="center" valign="bottom" class="auto-style13"><b>หากเกินเวลาที่กำหนดถือว่าท่านสละสิทธิ์การรับชั่วโมงกิจกรรม</b></td>
                </tr>
              </table></td>
          </tr>
      </table>
   </form>
      <table width="900" border="0" align="center" cellpadding="0" cellspacing="0">
  <tr>
    <td align="center" valign="bottom"><b>รหัสนักศึกษา :</b> <?= h($s['student_code']) ?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>ชื่อ :</b> <?= h($s['title'] . $s['first_name'] . ' ' . $s['last_name']) ?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>คณะ :</b> <?= h($s['faculty']) ?></td>
  </tr>
</table>
<table width="900" border="1" align="center" cellpadding="0" cellspacing="0">
  <tr>
    <td height="30" colspan="4" <?= $head ?>><b>รายงานการเข้าร่วมกิจกรรมของนักศึกษา</b></td>
  </tr>
  <tr>
    <td width="83" height="30" <?= $head ?>><b>รหัส<br>กิจกรรม</b></td>
    <td width="565" <?= $head ?>><b>ชื่อกิจกรรม</b></td>
    <td width="164" <?= $head ?>><b>ประเภทกิจกรรม / ด้าน</b></td>
    <td width="78" <?= $head ?>><b>ชั่วโมง<br>กิจกรรม</b></td>
  </tr>
<?php foreach ($pending as $i => $r): ?>
  <tr bgcolor="<?= $i % 2 ? '#CCCCCC' : '#FFFFFF' ?>">
    <td align="center"><b><?= h($r['activity_code']) ?></b></td>
    <td align="left"><b style="color: #FF00FF"><?= h($r['organizer']) ?></b><br>
      <span style="color: #0000FF"><?= h($r['name']) ?></span>
      <div class="slip">AT-Code: <?= h($r['code']) ?>&nbsp;&nbsp; ลงวันที่: <?= buddhist_date($r['created_at'], 'm-d_H-i-s') ?>

        <div class="expiry">AT-Code: จะหมดอายุวันที่: <?= buddhist_date($r['expire_date']) ?> เวลา 24.00น.<br>
        <span style="padding-left: 60px">ชั่วโมงกิจกรรมจะเข้าระบบ ActivityTranscript หลังจากหมดอายุแล้ว</span></div>
      </div></td>
    <td align="center"><span style="color: #0000FF"><?= $r['type'] === 'university' ? 'กิจกรรมมหาวิทยาลัย' : 'กิจกรรมบัณฑิตพึงประสงค์' ?></span><?php if ($r['area_no'] !== null): ?><br><span style="color: #800080">ด้าน<?= h(AT_AREAS[(int) $r['area_no']]) ?></span><?php endif; ?></td>
    <td align="center"><b><?= (int) $r['hours'] ?></b></td>
  </tr>
<?php endforeach; ?>
</table>
<br>
<table width="850" border="0" align="center" cellpadding="0" cellspacing="0">
    <tr>
      <td height="30" align="center" style="color: #FF0004; font-size: 24px;"><strong>เมื่อ AT-Code หมดอายุตามระยะเวลาที่กำหนดแล้ว</strong></td>
    </tr>
    <tr>
      <td height="30" align="center"><strong><span style="color: #FF0004; font-size: 24px;">AT-Code นั้นจะหายเข้าไปอยู่ในเมนู</span>&nbsp;&nbsp;<span style="color: #0005FF; font-size: 24px;">รายละเอียดกิจกรรม</span>&nbsp;&nbsp;<span style="color: #FF0004; font-size: 24px;">ของนักศึกษา</span></strong></td>
    </tr>
    <tr>
      <td>&nbsp;</td>
    </tr>
</table>
      <p><br /></p>
      <p>&nbsp;</p>
    </td>
  </tr>
</table>
<?php page_bottom();
