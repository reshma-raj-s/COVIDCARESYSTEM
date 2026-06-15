<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<title>Untitled Document</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>

<body>
<?php include("p1.php"); ?>
<table width="1060" border="0" cellpadding="0" cellspacing="0">
  <!--DWLayoutTable-->
  <tr>
    <td width="130" height="13"></td>
    <td width="708"></td>
    <td width="222"></td>
  </tr>
  <tr>
    <td height="366"></td>
    <td valign="top"><div align="center"><strong>ORGANIZATION REGISTRATION </strong>
        <form action="orgreg2.php" method="post" enctype="multipart/form-data" name="form1">
          <table width="686" height="376" border="1">
            <tr>
              <td>Org Name </td>
              <td><input name="t1" type="text" id="t1" onKeyPress="return alphabets(event)"></td>
              <td>Owner Name</td>
              <td><input name="t2" type="text" id="t2" onKeyPress="return alphabets(event)"></td>
            </tr>
            <tr>
              <td>Place</td>
              <td><input name="t3" type="text" id="t3" onKeyPress="return alphabets(event)"></td>
              <td>Pin</td>
              <td><input name="t4" type="text" id="t4" onKeyPress="return numbers(event)"></td>
            </tr>
            <tr>
              <td>Phone</td>
              <td><input name="t5" type="text" id="t5" onKeyPress="return numbers(event)"></td>
              <td>Org type </td>
              <td><select name="t6" id="t6">
                <option>select</option>
                <option>Software companies</option>
                <option>Trading companies</option>
                <option>Restaurents</option>
                <option>Educational institution</option>
                            </select></td>
            </tr>
            <tr>
              <td>Upload proof</td>
              <td><input type="file" name="file"></td>
              <td>Email</td>
              <td><input name="t7" type="text" id="t7" onKeyPress="return email(event)"></td>
            </tr>
            <tr>
              <td height="58">Taluk</td>
              <td><select name="t8" id="t8">
                <option>select</option>
                <option>karthikapally</option>
                <option>cherthala</option>
                <option>chengannur</option>
                <option>kuttanad</option>
                <option>ambalappuzha</option>
                <option> mavelikara</option>
              </select></td>
              <td colspan="2" rowspan="3"><input type="submit" name="Submit" value="Submit">
              <input type="reset" name="Submit2" value="Reset"></td>
            </tr>
            <tr>
              <td height="66">Password</td>
              <td><input name="t9" type="password" id="t9"></td>
            </tr>
            <tr>
              <td height="74">Retype password </td>
              <td><input name="t10" type="password" id="t10"></td>
            </tr>
          </table>
        </form>
    </div></td>
    <td></td>
  </tr>
  <tr>
    <td height="132"></td>
    <td>&nbsp;</td>
    <td></td>
  </tr>
</table>
</body>
</html>
