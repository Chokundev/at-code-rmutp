<?php
require __DIR__ . '/inc/bootstrap.php';
$s = require_student();
$r = student_summary($s);
$months = [1 => 'มกราคม', 'กุมภาพันธ์', 'มีนาคม', 'เมษายน', 'พฤษภาคม', 'มิถุนายน', 'กรกฎาคม', 'สิงหาคม', 'กันยายน', 'ตุลาคม', 'พฤศจิกายน', 'ธันวาคม'];

/** A value on a dotted line; without a width it takes the rest of the row. */
function fill($value, ?int $width = null): string
{
    return '<span class="fill" style="' . ($width ? "width: {$width}px" : 'flex: 1') . '"><b>' . h($value) . '</b></span>';
}

$lines = [
    ['1. กิจกรรมมหาวิทยาลัย', $r['uni'], true],
    ['2. กิจกรรมพัฒนานักศึกษาสู่การเป็นบัณฑิตพึงประสงค์', $r['grad'], true],
];
foreach (AT_AREAS as $no => $name) {
    $lines[] = ["2.$no ด้าน$name", $r['areas'][$no], false];
}
page_top('
body { text-align: justify; }
.cert { width: 900px; min-height: 1200px; box-sizing: border-box; padding: 110px 25px 60px 25px; background: url(pic/sample.jpg) no-repeat; text-align: left; }
.cert .title { text-align: center; font-size: 24px; margin: 60px 0 45px 0; }
.cert .row { display: flex; align-items: flex-end; white-space: pre; line-height: 30px; }
.cert .fill { text-align: center; border-bottom: 1px dashed #000; line-height: 22px; }
.cert .body { text-indent: 60px; line-height: 23px; letter-spacing: 1px; margin: 25px 0 40px 0; }
');
?>
<table width="1000" border="0" align="center" cellpadding="0" cellspacing="0">
  <tr>
    <td align="center" valign="top" bgcolor="#FFFFFF" scope="col">
      <br>
      <br>
<?php if (!$r['passed']): ?>
      <table width="824" height="236" border="0" align="center" cellpadding="0" cellspacing="0"><tr><td>&nbsp;</td></tr></table>
      <table width="700" border="3" cellspacing="0" cellpadding="0">
        <tr>
          <th height="150" bgcolor="#FFFF00" scope="col"><span style="color: #FF0000; font-size: 40px;"><b>นักศึกษา ยังไม่ผ่าน<br>การเข้าร่วมกิจกรรมเสริมหลักสูตร</b></span></th>
        </tr>
      </table>
      <table width="824" height="236" border="0" align="center" cellpadding="0" cellspacing="0"><tr><td>&nbsp;</td></tr></table>
<?php else: ?>
      <div class="cert">
        <div style="text-align: center"><img src="pic/emblem.png" height="150" alt="ตรามหาวิทยาลัยเทคโนโลยีราชมงคลพระนคร" /></div>
        <div class="title">หนังสือรับรองการเข้าร่วมกิจกรรมเสริมหลักสูตร</div>
        <div class="row" style="padding-left: 45px">หนังสือฉบับนี้ให้ไว้เพื่อรับรองว่า <?= fill($s['title'] . $s['first_name'] . '  ' . $s['last_name']) ?> รหัสนักศึกษา<?= fill($s['student_code'], 160) ?></div>
        <div class="row">สาขาวิชา <?= fill($s['major']) ?>  คณะ<?= fill($s['faculty'], 310) ?></div>
        <div class="row">ได้เข้าร่วมกิจกรรมเสริมหลักสูตรระดับปริญญาตรี หลักสูตร <?= fill($s['level_name']) ?>ครบตามที่มหาวิทยาลัยกำหนด</div>
        <div class="row">ตลอดหลักสูตรการศึกษา รวมทั้งสิ้น จำนวน <?= fill($r['total']['n'], 80) ?>กิจกรรม  <?= fill($r['total']['h'], 90) ?>ชั่วโมงกิจกรรม โดยมีรายละเอียดดังต่อไปนี้</div>
        <br />
<?php foreach ($lines as [$label, $sum, $main]): ?>
        <div class="row" style="padding: 0 15px 0 <?= $main ? 65 : 105 ?>px"><span style="flex: 1"><?= $main ? '<b>' . h($label) . '</b>' : h($label) ?></span>จำนวน<?= fill($sum['n'], 60) ?>กิจกรรม  <?= fill($sum['h'], 60) ?>ชั่วโมงกิจกรรม</div>
<?php endforeach; ?>
        <div class="body">กองพัฒนานักศึกษา ขอรับรองว่านักศึกษาได้รับการพัฒนาทักษะ สมรรถนะและศักยภาพ มีคุณสมบัติที่พึงประสงค์ของสถานประกอบการ อาทิ การมีความคิดเชิงสร้างสรรค์ การมีทักษะในการประกอบอาชีพ การรู้จักใช้เทคโนโลยีที่ทันสมัย การมีทักษะในการติดต่อสื่อสาร การมีวุฒิภาวะทางสังคม และการมีทักษะด้านวิทยาศาสตร์และเทคโนโลยี ตรงตามอัตลักษณ์ของมหาวิทยาลัย "บัณฑิตนักปฏิบัติ ใฝ่รู้ สู้งาน เชี่ยวชาญเทคโนโลยี มีคุณธรรม" หากเห็นควรโปรดพิจารณารับเข้าเป็นพนักงานในสถานประกอบการของท่าน</div>
        <div class="row" style="justify-content: center; padding-right: 60px">ให้ไว้ ณ วันที่<?= fill(date('j'), 50) ?>เดือน<?= fill($months[(int) date('n')], 220) ?>พ.ศ.<?= fill((int) date('Y') + 543, 80) ?></div>
      </div>
<?php endif; ?>
      <p><br /></p>
      <p>&nbsp;</p>
    </td>
  </tr>
</table>
<?php page_bottom();
