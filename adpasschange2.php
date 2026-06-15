<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<title>Untitled Document</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>

<body>

<table width="959" border="0" cellpadding="0" cellspacing="0">
  <!--DWLayoutTable-->
  <tr>
    <td width="316" height="452">&nbsp;</td>
    <td width="297" valign="top"><div align="center">
      <p><strong>CHANGE PASSWORD </strong></p>
      <form name="form1" method="post" action="adpasschange2.php">
	  <?php 
	  $s1=$_POST["t1"];
	  $s2=$_POST["t2"];
	  $s3=$_POST["t3"];
	  ?>
        <table width="200" border="1">
          <!--DWLayoutTable-->
          <tr>
            <td width="63" height="42">Existing password </td>
            <td width="144"><input name="t1" type="password" id="t1"></td>
          </tr>
          <tr>
            <td height="42">New password </td>
            <td><input name="t2" type="password" id="t2"></td>
          </tr>
          <tr>
            <td height="42">Re type password </td>
            <td><input name="t3" type="password" id="t3"></td>
          </tr>
          <tr>
            <td height="28" colspan="2" valign="top"><div align="center">
                  <?php 
				  include("connection.php");
				  $s=mysql_query("select * from login where password='$s1'");
				  if(mysql_num_rows($s)==0)
				  {
				  echo"<b><font color='red'>invalid existing password<br>";
				  ?>
				  <input type="submit" name="Submit" value="Submit">              
                  <input type="reset" name="Submit2" value="Reset">
            <?php 
			}
			else
			{
			$s="update login set password='$s2'";
			mysql_query($s);
			echo"<b><font color='red'>sucessfully changed";
			}
			?>
			</div></td>
            </tr>
        </table>
      </form>
      <p>&nbsp;</p>
    </div></td>
    <td width="346">&nbsp;</td>
  </tr>
</table>
</body>
</html>
