<?php
declare(strict_types=1);

function page_head(string $title, string $css): void
{
    ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="th">
<head>
<meta content="text/html; charset=utf-8" http-equiv="Content-Type" />
<title><?= h($title) ?></title>
<style type="text/css">
body { background-color: #06F; }
<?= $css ?>
</style>
</head>
<body>
<?php
}

/** Document head, banner and grey menu bar. Markup follows the original 1000px tables. */
function page_top(string $extraCss = ''): void
{
    $buttons = [
        'std_atcode.php' => ' ลง AT-Code ',
        'std_index.php' => ' สรุปชั่วโมงกิจกรรม ',
        'std_details.php' => ' รายละเอียดกิจกรรม ',
        'std_transcript.php' => 'ใบทรานสคิปต์กิจกรรม(จำลอง)',
    ];
    page_head('ระบบการจัดการข้อมูลทรานสคริปต์กิจกรรมแบบออนไลน์', '
.auto-style2 { color: #FFF; font-size: 18px; font-weight: bold; }
.auto-style4 { text-align: center; color: #0000FF; }
.auto-style5 { color: #FFFFFF; }
.auto-style14Hbig { background-color: #FFCCFF; font-size: 26px; color: #FF0000; }
.auto-style15 { background-color: #FCC862; }
.auto-style_Ex { color: #FFFFFF; }
' . $extraCss);
    ?>
<table width="1000" height="198" border="0" align="center" cellpadding="0" cellspacing="0" background="image/Hbackground.png">
  <tr>
    <td width="1000" height="198" align="right" valign="top"></td>
  </tr>
  <tr>
    <td height="30" bgcolor="#CCCCCC">
<table width="940" border="0" cellpadding="0" cellspacing="0">
<tr>
  <td width="153" align="center"><table width="1000" border="0" cellpadding="0" cellspacing="0">
    <tr>
      <td width="6" height="70" align="center">&nbsp;</td>
      <td width="77" height="55" align="center" valign="middle"><a href="std_menu.php"><img src="pic/icon_home2.png" width="60" alt="หน้าหลัก"/></a></td>
      <td width="842" align="left">
<?php $i = 0; foreach ($buttons as $href => $label): $i++; ?>
      <input name="button<?= $i ?>" type="submit" class="auto-style2" id="button<?= $i ?>" style="height: 35px; background-color: #09F;" onClick="window.open('<?= $href ?>','_parent')" value="<?= h($label) ?>">
<?php endforeach; ?>
      </td>
      <td width="65" align="right" valign="middle"><span class="auto-style2"><a href="logout_std.php"><img src="pic/icon_Exit.png" height="60" alt="ออกจากระบบ"/></a></span></td>
      <td width="10" align="right" valign="bottom"></td>
    </tr>
  </table></td>
</tr>
</table></td>
  </tr>
</table>
<?php
}

function page_bottom(): void
{
    ?>
<table width="1000" height="100" border="0" align="center" cellpadding="0" cellspacing="0" background="image/Fbackground.png">
  <tr>
    <td width="1000" height="100" scope="col"><table width="400" height="81" border="0" align="right" cellpadding="0" cellspacing="0">
        <tr>
          <td width="400" height="64" align="right" valign="bottom"><font color="#FFFFFF"><em><b>งานกิจกรรมนักศึกษา กองพัฒนานักศึกษา&nbsp;&nbsp;&nbsp;&nbsp;</b></em></font></td>
        </tr>
      </table>
      <p>&nbsp;</p>
      <p>&nbsp;</p>
    </td>
  </tr>
</table>
<?= flash_script() ?>

</body>
</html>
<?php
}

/** Welcome line and the name / level / faculty / major block. */
function student_info(array $s): void
{
    $rows = ['ระดับการศึกษา' => $s['level_name'], 'คณะ' => $s['faculty'], 'สาขา' => $s['major']];
    ?>
<p class="auto-style4"><strong>ยินดีต้อนรับ <?= h($s['title'] . $s['first_name']) ?>&nbsp;<?= h($s['last_name']) ?><br> คณะ<?= h($s['faculty']) ?></strong></p>
      <table width="824" border="0" align="center" cellpadding="0" cellspacing="0">
        <tr>
          <td height="27"><table width="809" border="0" cellspacing="0" cellpadding="0">
            <tr>
              <td width="132"><strong>&nbsp;ชื่อ</strong></td>
              <td width="260">&nbsp;<?= h($s['title'] . ' ' . $s['first_name']) ?>&nbsp;&nbsp;<?= h($s['last_name']) ?></td>
              <td width="104"><strong>รหัสนักศึกษา</strong></td>
              <td width="313">&nbsp;<?= h($s['student_code']) ?></td>
            </tr>
          </table></td>
        </tr>
<?php foreach ($rows as $label => $value): ?>
        <tr>
          <td height="27"><table width="809" border="0" cellspacing="0" cellpadding="0">
            <tr>
              <td width="131"><strong>&nbsp;<?= h($label) ?></strong></td>
              <td>&nbsp;<?= h($value) ?></td>
            </tr>
          </table></td>
        </tr>
<?php endforeach; ?>
      </table>
<?php
}
