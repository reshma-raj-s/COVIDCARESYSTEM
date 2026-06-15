<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<title>Untitled Document</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>

<body>
<?php include("p1.php"); ?>
<table width="1086" border="0" cellpadding="0" cellspacing="0">
  <!--DWLayoutTable-->
  <tr>
    <td width="305" height="13"></td>
    <td width="321"></td>
    <td width="460"></td>
  </tr>
  <tr>
    <td height="366"></td>
    <td valign="top">ORGANIZATION LOGIN
      <form name="form1" method="post" action="orglogin2.php">
        <table width="200" border="1">
          <tr>
            <td>ORG  ID </td>
            <td><input name="t1" type="text" id="t1"></td>
          </tr>
          <tr>
            <td>PASSWORD</td>
            <td><input name="t2" type="password" id="t2"></td>
          </tr>
          <tr>
            <td colspan="2"><input type="submit" name="Submit" value="sign in"></td>
          </tr>
          <tr>
            <td colspan="2"><?php 
			$s1=$_POST["t1"];
			$s2=$_POST["t2"];
			include("connection.php");
			$s=mysql_query("select * from organization where orgid='$s1' and password='$s2'");
			if(mysql_num_rows($s)==0)
			echo"<b><font color='red'>invalid Id or Password";
			else
			{
			$s=mysql_query("select * from orgapproval where orgid='$s1'");
			$appstatus="";
			if($row=mysql_fetch_array($s))
			{
			$appstatus=$row[1];
			}
			if($appstatus=="")
			echo"<b>Please wait for an approval";
			else if($appstatus=="N")
			echo"<b>Your registration rejected";
			else
			{
			session_start();
			$_SESSION["orgid"]=$s1;
			header('location:organizationprocess.php');
			}
			}
			?>&nbsp;</td>
          </tr>
        </table>
    </form> </td>
    <td></td>
  </tr>
</table>
</body>
</html>
