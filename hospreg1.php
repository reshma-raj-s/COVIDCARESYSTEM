<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<title>Untitled Document</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>

<body>
<?php include("p2.php"); ?>
<table width="1229" border="0" cellpadding="0" cellspacing="0">
  <!--DWLayoutTable-->
  <tr>
    <td width="181" height="23">&nbsp;</td>
    <td width="857">&nbsp;</td>
    <td width="191">&nbsp;</td>
  </tr>
  <tr>
    <td height="398">&nbsp;</td>
    <td valign="top"><div align="center">
      <p><strong>HOSPITAL REGISTRATION </strong></p>
      <form name="form1" method="post" action="hospreg2.php">
        <table width="696" height="250" border="1">
          <tr>
            <td width="152">Hospital Name </td>
            <td width="172"><input name="t1" type="text" id="t1" onKeyPress="return alphabets(event)"></td>
            <td width="171">Place</td>
            <td width="173"><input name="t2" type="text" id="t2" onKeyPress="return alphabets(event)"></td>
          </tr>
          <tr>
            <td>Pin</td>
            <td><input name="t3" type="text" id="t3" onKeyPress="return numbers(event)"></td>
            <td>Phone</td>
            <td><input name="t4" type="text" id="t42" onKeyPress="return numbers(event)"></td>
          </tr>
          <tr>
            <td>Type</td>
            <td><input name="t5" type="radio" value="Govt" checked>              
              Govt 
                  <input name="t5" type="radio" value="Pvt">
              Pvt</td>
            <td>Category</td>
            <td><select name="t6" size="1" id="t6">
              <option>select</option>
              <option> General</option>
              <option>Medical college</option>
              <option>Multispeciality hospital</option>
              <option>Dispensaries</option>
            </select></td>
          </tr>
          <tr>
            <td>Number of beds </td>
            <td><input name="t7" type="text" id="t7" onKeyPress="return numbers(event)"></td>
            <td>Payment</td>
            <td><input name="t8" type="text" id="t8" onKeyPress="return numbers(event)"></td>
          </tr>
          <tr>
            <td colspan="4"><div align="center">
                <input type="submit" name="Submit" value="Submit">
                <input type="reset" name="Submit2" value="Reset">
            </div></td>
            </tr>
        </table>
      </form>
      <p>&nbsp;</p>
    </div></td>
    <td>&nbsp;</td>
  </tr>
</table>
</body>
</html>
