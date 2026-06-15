<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<title>Untitled Document</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>

<body>
<?php include("p1.php"); ?>
<table width="990" border="0" cellpadding="0" cellspacing="0">
  <!--DWLayoutTable-->
  <tr>
    <td width="313" height="13"></td>
    <td width="315"></td>
    <td width="362"></td>
  </tr>
  <tr>
    <td height="299"></td>
    <td valign="top"><div align="center">
      <p><strong>PATIENT LOGIN </strong></p>
      <form name="form1" method="post" action="Patientlog2.php">
        <table width="200" border="1">
          <tr>
            <td>Patient id </td>
            <td><input name="t1" type="text" id="t1"></td>
          </tr>
          <tr>
            <td>Password</td>
            <td><input name="t2" type="password" id="t2"></td>
          </tr>
          <tr>
            <td colspan="2">
              <div align="center">
                <input type="submit" name="Submit" value="Sign in"> <tr>
            <td colspan="2">
              <?php 
			$s1=$_POST["t1"];
			$s2=$_POST["t2"];
			include("connection.php");
			$s=mysql_query("select * from patient where pid='$s1' and password='$s2'  and pid not in(select pid from releasepatient)");
			if(mysql_num_rows($s)==0)
			echo"<b><font color='red'>invalid Id or Password or released.....";
			else
			{
			session_start();
			$_SESSION["pid"]=$s1;
			header('location:patientprocess.php');
			}
			?></td></tr></div></td>
            </tr>
        </table>
      </form>
      <p><strong></strong></p>
    </div></td>
    <td></td>
  </tr>
  <tr>
    <td height="71"></td>
    <td>&nbsp;</td>
    <td></td>
  </tr>
</table>

</body>
</html>
