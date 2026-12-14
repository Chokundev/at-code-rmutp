<?php
require __DIR__ . '/inc/bootstrap.php';
$s = require_student();
$icons = [
    [['std_atcode.php', 'icon_reg_AT.png', 'ลงทะเบียน AT-Code'], ['std_index.php', 'icon_sum_AT.png', 'สรุปชั่วโมงกิจกรรม']],
    [['std_details.php', 'icon_details_AT.png', 'รายละเอียดกิจกรรม'], ['std_transcript.php', 'icon_certificate_AT.png', 'ใบทรานสคริปต์กิจกรรม (จำลอง)']],
];
page_top('.auto-style4 { font-size: 36px; }');
?>
<table width="1000" border="0" align="center" cellpadding="0" cellspacing="0">
  <tr>
    <td align="center" valign="top" bgcolor="#FFFFFF" scope="col"><p class="auto-style4"><span style="color: #999999"><strong>ยินดีต้อนรับ</strong></span><strong> <?= h($s['title'] . $s['first_name']) ?>&nbsp;<?= h($s['last_name']) ?><br> คณะ<?= h($s['faculty']) ?><br />
    </strong></p>
      <table width="900" border="0" cellspacing="0" cellpadding="0">
          <tr>
            <td width="60" height="20">&nbsp;</td>
            <td width="360">&nbsp;</td>
            <td width="60">&nbsp;</td>
            <td width="360">&nbsp;</td>
            <td width="60">&nbsp;</td>
          </tr>
<?php foreach ($icons as $row): ?>
          <tr>
            <td>&nbsp;</td>
<?php foreach ($row as [$href, $img, $alt]): ?>
            <td align="center" valign="middle"><a href="<?= $href ?>"><img src="pic/<?= $img ?>" width="360" height="360" alt="<?= h($alt) ?>"/></a></td>
            <td>&nbsp;</td>
<?php endforeach; ?>
          </tr>
          <tr>
            <td height="50" colspan="5"></td>
          </tr>
<?php endforeach; ?>
      </table>
    <p class="auto-style4"><strong>      </strong></p></td>
  </tr>
</table>
<?php page_bottom();
