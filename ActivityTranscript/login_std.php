<?php
require __DIR__ . '/inc/bootstrap.php';
page_head('ระบบทรานสคริปต์กิจกรรม', '
.auto-style4 { text-align: center; color: #0000FF; font-size: 20px; }
.auto-style5 { color: #FF00FF; font-size: 24px; }
.auto-style7 { font-size: 20px; text-align: center; }
.auto-style11 { text-align: right; font-size: 24px; }
');
?>
<form action="login_std_code.php" method="post">
<?= csrf_field() ?>

<table width="1000" height="198" border="0" align="center" cellpadding="0" cellspacing="0" background="image/Hbackground.png">
  <tr>
    <td width="1000" height="198" align="right" valign="top"></td>
  </tr>
  <tr>
    <td height="30" bgcolor="#CCCCCC">
        &nbsp;&nbsp;
<input type="button" name="button" id="button" value="คู่มือการใช้งาน" onClick="window.open('https://at.rmutp.ac.th/ActivityTranscript/manual_AT-Code.pdf','_parent')"/></td>
  </tr>
</table>
<table width="1000" border="0" align="center" cellpadding="0" cellspacing="0">
  <tr>
    <td align="center" bgcolor="#FFFFFF" scope="col"><p class="auto-style5">นักศึกษาสามารถลงทะเบียน AT-Code และตรวจสอบชั่วโมงกิจกรรม</p>
      <table width="962" border="0" align="center" cellpadding="0" cellspacing="0">
        <tr>
          <td align="center" bgcolor="#FFFFFF">&nbsp;</td>
        </tr>
        <tr>
          <td align="center" bgcolor="#FFFFFF"><p class="auto-style4"><strong>Login เข้าสู่ระบบ<br />
          </strong></p>
            <table width="700" border="0" bgcolor="#FFFFFF">
              <tr>
                <td width="342" height="55" align="left" class="auto-style11"><label for="suser">รหัสนักศึกษา</label>&nbsp;</td>
                <td width="348" align="left"><input name="suser" type="text" required="required" id="suser" maxlength="14" style="width: 280px; height: 47px; font-size: 28px; text-align: center;" /></td>
              </tr>
              <tr>
                <td height="55" align="left" class="auto-style11"><label for="spass">หมายเลขบัตรประชาชน</label>&nbsp;</td>
                <td align="left"><input name="spass" type="password" required="required" id="spass" maxlength="17" autocomplete="off" style="width: 280px; height: 47px; font-size: 28px; text-align: center;" /></td>
              </tr>
            </table>
            <br/>
            <input name="Submit1" type="submit" class="auto-style7" value="Login" />
            &nbsp;&nbsp;&nbsp;&nbsp;
            <input name="Cancel" type="reset" class="auto-style7" value="Cancel" /></td>
        </tr>
        <tr>
          <td bgcolor="#FFFFFF" height="34">&nbsp;</td>
        </tr>
      </table>
      <p>&nbsp;</p>
      <p>&nbsp;</p>
      <p>&nbsp;</p>
      <p>&nbsp;</p></td>
  </tr>
</table></form>
<?php page_bottom();
