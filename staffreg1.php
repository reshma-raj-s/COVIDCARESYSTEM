<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<title>Untitled Document</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>

<body>
<?php include("p2.php"); ?>
<table width="1039" border="0" cellpadding="0" cellspacing="0">
  <!--DWLayoutTable-->
  <tr>
    <td width="312" height="19">&nbsp;</td>
    <td width="326">&nbsp;</td>
    <td width="401">&nbsp;</td>
  </tr>
  <tr>
    <td height="360">&nbsp;</td>
    <td valign="top"><div align="center">
      <p><strong>Staff Registration </strong></p>
      <form name="form1" method="post" action="staffreg2.php">
        <table width="200" border="1">
          <tr>
            <td width="90">Name</td>
            <td width="94"><input name="t1" type="text" id="t1" onKeyPress="return alphabets(event)"></td>
          </tr>
          <tr>
            <td>House Name</td>
            <td><input name="t2" type="text" id="t2"></td>
          </tr>
          <tr>
            <td>Place</td>
            <td><input name="t3" type="text" id="t3" onKeyPress="return alphabets(event)"></td>
          </tr>
          <tr>
            <td>Pin</td>
            <td><input name="t4" type="text" id="t4" onKeyPress="return numbers(event)"></td>
          </tr>
          <tr>
            <td>Phone</td>
            <td><input name="t5" type="text" id="t5" onKeyPress="return numbers(event)"></td>
          </tr>
          <tr>
            <td>Gender</td>
            <td><input name="t6" type="radio" value="M" checked>
              Male 
              <input name="t6" type="radio" value="F">
              Female</td>
          </tr>
          <tr>
            <td>Qualification</td>
            <td><select name="t7" id="t7">
              <option>10th</option>
              <option>plustwo</option>
              <option>degree</option>
              <option>PG</option>
            </select></td>
          </tr>
          <tr>
            <td>Email</td>
            <td><input name="t8" type="text" id="t8" onKeyPress="return email(event)"></td>
          </tr>
          <tr>
            <td colspan="2"><div align="center">
                <input type="submit" name="Submit" value="Submit">
                <input type="reset" name="Submit2" value="Reset">
            </div></td>
            </tr>
        </table>
      </form>
      <p><strong></strong></p>
    </div></td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td height="73">&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
</table>
</body>
</html>
