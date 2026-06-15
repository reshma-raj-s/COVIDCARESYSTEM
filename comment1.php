<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<title>Untitled Document</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>

<body>
<?php include("p1.php"); ?>

<table width="1087" border="0" cellpadding="0" cellspacing="0">
  <!--DWLayoutTable-->
  <tr>
    <td width="226" height="378">&nbsp;</td>
    <td width="425" valign="top"><div align="center"><strong>Post Your Comments 
      </strong></div>      <form name="form2" method="post" action="comment2.php">
        <table width="200" border="1" align="center">
          <tr>
            <td width="182">Name</td>
            <td width="197"><input name="t1" type="text" id="t1" onKeyPress="return alphabets(event)"></td>
          </tr>
          <tr>
            <td>Phone</td>
            <td><input name="t2" type="text" id="t2" onKeyPress="return numbers(event)"></td>
          </tr>
          <tr>
            <td>Email</td>
            <td><input name="t3" type="text" id="t3" onKeyPress="return email(event)"></td>
          </tr>
          <tr>
            <td colspan="2"> <div align="center">Comment</div></td>
          </tr>
          <tr>
            <td colspan="2"><textarea name="t4" cols="60" rows="8" id="t4"></textarea></td>
          </tr>
          <tr>
            <td colspan="2">            <div align="center">
              <input type="submit" name="Submit" value="Submit">
              <input type="reset" name="Submit2" value="Reset">
            </div></td>
          </tr>
        </table>
      </form></td>
    <td width="436">&nbsp;</td>
  </tr>
</table>
<form name="form1" method="post" action="">
</form>
</body>
</html>
