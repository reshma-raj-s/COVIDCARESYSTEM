<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<title>Untitled Document</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>

<body>
<?php include("p3.php"); ?>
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
      <form name="form1" method="post" action="staffpasschange2.php">
	  <?php 
	  $s1=$_POST["t1"];
	  $s2=$_POST["t2"];
	  $s3=$_POST["t3"];
	  ?>
        <table width="200" border="1">
          <tr>
            <td>Existing password</td>
            <td><input name="t1" type="password" id="t1"></td>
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
			 $staffid=$_SESSION["staffid"];
			 
				  include("connection.php");
				  $s=mysql_query("select * from staffreg where password='$s1' and staffid='$staffid'");
				  if($row=mysql_num_rows($s)==0)
				  {
				  echo"<b><font color='red'>invalid existing password<br>";
				  ?> <input type="submit" name="Submit" value="Submit">
              <input type="reset" name="Submit2" value="Reset">
            <?php 
			}
			else
			{
			$s="update staffreg set password='$s2'  where staffid='$staffid'";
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
