<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<title>Untitled Document</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>

<body>
<?php include("p2.php"); ?>
<table width="990" border="0" cellpadding="0" cellspacing="0">
  <!--DWLayoutTable-->
  <tr>
    <td width="341" height="14"></td>
    <td width="262"></td>
    <td width="387"></td>
  </tr>
  <tr>
    <td height="331"></td>
    <td valign="top"><div align="center">
      <p><strong>Security Entry</strong></p>
      <form name="form1" method="post" action="entry2.php">
        <table width="200" border="1">
          <!--DWLayoutTable-->
          <tr>
            <td width="9"></td>
            <td>Pet Name </td>
            <td><input name="t1" type="text" id="t12" onKeyPress="return alphabets(event)"></td>
          </tr>
          <tr>
            <td></td>
            <td>Best Friend </td>
            <td><input name="t2" type="text" id="t2" onKeyPress="return alphabets(event)"></td>
          </tr>
          <tr>
            <td></td>
            <td>First School </td>
            <td><input name="t3" type="text" id="t3" onKeyPress="return alphabets(event)"></td>
          </tr>
          <tr>
            <td></td>
            <td>Date of Birth </td>
            <td><input type="date"name="t4"></td>
          </tr>
          <tr>
            <td></td>
            <td colspan="2"><div align="center">
                <input type="submit" name="Submit" value="Submit">
                <input type="reset" name="Submit2" value="Reset">
            </div></td>
            </tr>
        </table>
      </form>
      </div></td>
    <td></td>
  </tr>
  <tr>
    <td height="51"></td>
    <td>&nbsp;</td>
    <td></td>
  </tr>
</table>
</body>
</html>
