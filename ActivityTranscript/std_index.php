<?php
require __DIR__ . '/inc/bootstrap.php';
$s = require_student();
$r = student_summary($s);
[$have, $need, $left] = [$r['have'], $r['need'], $r['left']];

/** One "number + unit" cell. $bad paints the number red like the original. */
function cell($value, string $unit, int $height, bool $boldUnit = true, bool $bad = false, int $width = 134): string
{
    $paint = $bad ? ' bgcolor="#ff0000" class="auto-style_Ex"' : '';
    $unit = $boldUnit ? "<b>&nbsp;$unit</b>" : "&nbsp;$unit";
    return "<table width=\"$width\" border=\"0\" cellspacing=\"0\" cellpadding=\"0\"><tr>"
        . "<td width=\"57\" height=\"$height\" align=\"right\" valign=\"middle\"$paint><b>" . h($value) . '</b>&nbsp;&nbsp;</td>'
        . "<td width=\"77\" align=\"left\" valign=\"middle\">$unit</td></tr></table>";
}

/** A bordered column of [background, cell html] rows. */
function column(array $rows): string
{
    $out = '<table width="134" border="1" cellspacing="0" cellpadding="0">';
    foreach ($rows as [$bg, $html]) {
        $out .= "<tr><td bgcolor=\"$bg\">$html</td></tr>";
    }
    return $out . '</table>';
}

$act = 'กิจกรรม';
$hrs = 'ชั่วโมง';
$area = 'ด้าน';
$remaining = fn(string $key, string $unit, int $height = 25) => cell($left[$key], $unit, $height, true, false, 130);

$coreNeed = [['#7373FB', cell($need['core'], $act, 20)]];
foreach ($r['core'] as $item) {
    $coreNeed[] = ['#9999FF', strip_tags(cell('>= ' . $item['min'], $act, 20, false), ['table', 'tr', 'td'])];
}
$gradNeed = [['#0099FF', cell($need['grad_n'], $act, 25)], ['#0099FF', cell($need['grad_h'], $hrs, 25)]];
foreach (AT_AREAS as $unused) {
    $gradNeed[] = ['#99CCFF', cell('>= 1', $act, 25, false)];
}
$gradNeed[] = ['#99CCFF', cell($need['areas'], $area, 25)];
$gap = '<tr><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td bgcolor="#FFCCFF">&nbsp;</td></tr>';

page_top();
?>
<table width="1000" border="0" align="center" cellpadding="0" cellspacing="0">
  <tr>
    <td align="center" valign="top" bgcolor="#FFFFFF" scope="col"><?php student_info($s); ?>
      <table width="824" border="0" align="center" cellpadding="0" cellspacing="0">
        <tr><td height="10" colspan="5"></td></tr>
        <tr>
          <td><table width="520" border="1" cellspacing="0" cellpadding="0">
            <tr>
              <th height="52" bgcolor="#FFFF00" scope="col"><span style="color: <?= $r['passed'] ? '#0000FF' : '#FF0000' ?>; font-size: 40px;"><b><?= $r['passed'] ? 'ผ่าน' : 'ไม่ผ่าน' ?></b></span></th>
            </tr>
          </table></td>
          <td width="10">&nbsp;</td>
          <td><table width="138" border="1" cellspacing="0" cellpadding="0">
            <tr>
              <td height="52" align="center" bgcolor="#6633FF" class="auto-style5"><b>เกณฑ์มาตรฐาน</b></td>
            </tr>
          </table></td>
          <td width="10">&nbsp;</td>
          <td width="146" rowspan="2" align="center" valign="middle" bgcolor="#FFCCFF" class="auto-style14Hbig"><strong>จำนวน<br />ที่เหลือ</strong></td>
        </tr>
        <tr><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td></tr>
        <tr>
          <td><table width="520" border="1" cellspacing="0" cellpadding="0">
            <tr>
              <td width="380" rowspan="2" bgcolor="#9966FF"><table width="380" border="0" cellspacing="0" cellpadding="1">
                <tr><td height="25" valign="middle"><b>&nbsp;กิจกรรมมหาวิทยาลัย</b></td></tr>
                <tr><td height="25" align="right" valign="middle"><b>รวม&nbsp;</b></td></tr>
              </table></td>
              <td width="134" height="25" bgcolor="#9966FF"><?= cell($have['uni_n'], $act, 25, true, $left['uni_n'] > 0) ?></td>
            </tr>
            <tr><td bgcolor="#9966FF"><?= cell($have['uni_h'], $hrs, 25, true, $left['uni_h'] > 0) ?></td></tr>
          </table></td>
          <td>&nbsp;</td>
          <td bgcolor="#999999"><?= column([['#9966FF', cell($need['uni_n'], $act, 25)], ['#9966FF', cell($need['uni_h'], $hrs, 25)]]) ?></td>
          <td>&nbsp;</td>
          <td align="center" valign="bottom" bgcolor="#FFCCFF"><?= column([['#9966FF', $remaining('uni_n', $act)], ['#9966FF', $remaining('uni_h', $hrs)]]) ?></td>
        </tr>
        <tr>
          <td valign="top"><table width="520" border="1" cellspacing="0" cellpadding="0">
            <tr>
              <td width="380" valign="bottom" bgcolor="#7373FB"><b>&nbsp;กิจกรรมบังคับแกน</b></td>
              <td width="134" bgcolor="#7373FB"><?= cell($have['core'], $act, 20, true, $left['core'] > 0, 133) ?></td>
            </tr>
<?php foreach ($r['core'] as $item): ?>
            <tr>
              <td valign="bottom" bgcolor="#9999FF">&nbsp;&nbsp;(<?= $item['no'] ?>.<?= h($item['name']) ?>)</td>
              <td bgcolor="#9999FF"><?= cell($item['n'], $act, 20, false, $item['n'] < $item['min'], 133) ?></td>
            </tr>
<?php endforeach; ?>
          </table></td>
          <td>&nbsp;</td>
          <td align="center" valign="top" bgcolor="#999999"><?= column($coreNeed) ?></td>
          <td>&nbsp;</td>
          <td align="center" valign="top" bgcolor="#FFCCFF"><?= column([['#7373FB', $remaining('core', $act, 20)]]) ?></td>
        </tr>
        <?= $gap ?>

        <tr>
          <td><table width="520" border="1" cellspacing="0" cellpadding="0">
            <tr>
              <td width="380" rowspan="2" bgcolor="#0099FF"><table width="380" border="0" cellspacing="0" cellpadding="1">
                <tr><td height="25"><b>&nbsp;กิจกรรมพัฒนานักศึกษาสู่การเป็นบัณฑิตพึงประสงค์</b></td></tr>
                <tr><td height="25" align="right"><b>รวม&nbsp;</b></td></tr>
              </table></td>
              <td width="134" bgcolor="#0099FF"><?= cell($have['grad_n'], $act, 25, true, $left['grad_n'] > 0) ?></td>
            </tr>
            <tr><td bgcolor="#0099FF"><?= cell($have['grad_h'], $hrs, 25, true, $left['grad_h'] > 0) ?></td></tr>
<?php foreach (AT_AREAS as $no => $name): ?>
            <tr>
              <td bgcolor="#99CCFF">&nbsp;ด้าน<?= h($name) ?></td>
              <td bgcolor="#99CCFF"><?= cell($r['areas'][$no]['n'], $act, 25, false, $r['areas'][$no]['n'] < 1) ?></td>
            </tr>
<?php endforeach; ?>
            <tr>
              <td align="right" bgcolor="#99CCFF">รวม&nbsp;</td>
              <td bgcolor="#99CCFF"><?= cell($have['areas'], $area, 25, true, $left['areas'] > 0) ?></td>
            </tr>
          </table></td>
          <td>&nbsp;</td>
          <td><?= column($gradNeed) ?></td>
          <td>&nbsp;</td>
          <td align="center" bgcolor="#FFCCFF"><?= column([
              ['#0099FF', $remaining('grad_n', $act)],
              ['#0099FF', $remaining('grad_h', $hrs)],
              ['#99CCFF', '<table width="130" border="0" cellspacing="0" cellpadding="0"><tr><td height="133">&nbsp;</td></tr></table>'],
              ['#99CCFF', $remaining('areas', $area)],
          ]) ?></td>
        </tr>
        <?= $gap ?>

        <tr>
          <td valign="top"><table width="520" border="1" cellspacing="0" cellpadding="0">
            <tr>
              <td width="380" align="right" bgcolor="#6699FF"><b>รวม กิจกรรม ทั้งสิ้น&nbsp;</b></td>
              <td width="134" bgcolor="#6699FF"><?= cell($have['total_n'], $act, 25, true, $left['total_n'] > 0) ?></td>
            </tr>
            <tr>
              <td align="right" bgcolor="#6699FF"><b>รวม ชั่วโมง ทั้งสิ้น&nbsp;</b></td>
              <td bgcolor="#6699FF"><?= cell($have['total_h'], $hrs, 25, true, $left['total_h'] > 0) ?></td>
            </tr>
          </table></td>
          <td>&nbsp;</td>
          <td valign="top"><?= column([['#6699FF', cell($need['total_n'], $act, 25)], ['#6699FF', cell($need['total_h'], $hrs, 25)]]) ?></td>
          <td height="62">&nbsp;</td>
          <td align="center" valign="top" bgcolor="#FFCCFF"><?= column([['#6699FF', $remaining('total_n', $act)], ['#6699FF', $remaining('total_h', $hrs)]]) ?></td>
        </tr>
        <tr><td colspan="5">&nbsp;</td></tr>
      </table><br />
      <p><br /></p>
      <p>&nbsp;</p>
    </td>
  </tr>
</table>
<?php page_bottom();
