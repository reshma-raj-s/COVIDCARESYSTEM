<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<title>Untitled Document</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>

<body>
<?php include("p4.php"); ?>
<table width="959" border="0" cellpadding="0" cellspacing="0">
  <!--DWLayoutTable-->
  <tr>
    <td width="320" height="19">&nbsp;</td>
    <td width="317">&nbsp;</td>
    <td width="322">&nbsp;</td>
  </tr>
  <tr>
    <td height="344">&nbsp;</td>
    <td valign="top"><p>CHANGE PASSWORD </p>
      <form name="form1" method="post" action="orgpasschange2.php">
        <table width="302" border="1">
          <tr>
            <td width="128">Existing password</td>
            <td width="158"><input name="t1" type="password" id="t1"></td>
          </tr>
          <tr>
            <td>New password </td>
            <td><input name="t2" type="password" id="t2"></td>
          </tr>
          <tr>
            <td>Retype password </td>
            <td><input name="t3" type="password" id="t3"></td>
          </tr>
          <tr>
            <td colspan="2"><div align="center">
              <?php 
			 session_start();
			 $orgid=$_SESSION["orgid"];
			 $s1=$_POST["t1"];
			 $s2=$_POST["t2"];
				  include("connection.php");
				  $s=mysql_query("select * from organization where password='$s1' and orgid='$orgid'");
				  if($row=mysql_num_rows($s)==0)
				  {
				  echo"<b><font color='red'>invalid existing password<br>";
				  ?>
				  <input type="submit" name="Submit" value="Submit">
              <input type="reset" name="Submit2" value="Reset">
            <?php 
			}
			else
			{
			$s="update organization set password='$s2' where orgid='$orgid'";
			mysql_query($s);
			echo"<b><font color='red'>sucessfully changed";
			}
			?></div></td>
          </tr>
        </table>
      </form>      <p>&nbsp;</p></td>
    <td>&nbsp;</td>
  </tr>
</table>

</body>
</html>
