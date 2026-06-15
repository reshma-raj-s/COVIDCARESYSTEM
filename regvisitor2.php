<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<title>Untitled Document</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>

<body>
<?php include("p4.php"); ?>
<table width="990" border="0" cellpadding="0" cellspacing="0">
  <!--DWLayoutTable-->
  <tr>
    <td width="319" height="396">&nbsp;</td>
    <td width="279" valign="top"><div align="center">
      <p><strong>REGISTER VISITOR </strong></p>
      <form name="form1" method="post" action="regvisitor2.php">
	  <?php 
	  $s1=$_POST["t1"];
	  $s2=$_POST["t2"];
	  ?>
        <table width="277" height="162" border="1">
          <tr>
            <td width="95">Name</td>
            <td width="89"><?php
			echo $s1;
			?>&nbsp;</td>
          </tr>
          <tr>
            <td>Phone no </td>
            <td><?php
			echo $s2;
			?>&nbsp;</td>
          </tr>
          <tr>
            <td colspan="2"><div align="center">
<?php
$s1=$_POST["t1"];
$s2=$_POST["t2"];
include("connection.php");
$vno=0;
$s=mysql_query("select * from visitor");
if($row=mysql_fetch_array($s))
{
$vno=$row[0];
}
$vno++;
$vdate=date("Y")."-".date("m")."-".date("d");
$vtime="10:45 am";
session_start();
$orgid=$_SESSION["orgid"];
$s="insert into visitor values('$vno','$s1',$'s2','$vdate','$vtime','$orgid')";
mysql_query($s);
echo"<b>Your Registration Successfull...";
?>            </div></td>
            </tr>
        </table>
      </form>
      <p><strong></strong></p>
    </div></td>
    <td width="392">&nbsp;</td>
  </tr>
</table>
</body>
</html>
