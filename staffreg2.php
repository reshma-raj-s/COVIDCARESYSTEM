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
	  <?php
	  $s1=$_POST["t1"];
	  $s2=$_POST["t2"];
	  $s3=$_POST["t3"];
	  $s4=$_POST["t4"];
	  $s5=$_POST["t5"];
	  $s6=$_POST["t6"];
	  $s7=$_POST["t7"];
	  $s8=$_POST["t8"];
	  
	  ?>
	  <table width="200" border="1">
          <tr>
            <td width="90">Name</td>
            <td width="94"><?php
			echo $s1;
			?>&nbsp;</td>
          </tr>
          <tr>
            <td>House Name</td>
            <td><?php
			echo $s2;
			?>&nbsp;</td>
          </tr>
          <tr>
            <td>Place</td>
            <td><?php
			echo $s3;
			?>&nbsp;</td>
          </tr>
          <tr>
            <td>Pin</td>
            <td><?php
			echo $s4;
			?>&nbsp;</td>
          </tr>
          <tr>
            <td>Phone</td>
            <td><?php
			echo $s5;
			?>&nbsp;</td>
          </tr>
          <tr>
            <td>Gender</td>
            <td><?php
			echo $s6;
			?>&nbsp;</td>
          </tr>
          <tr>
            <td>Qualification</td>
            <td><?php
			echo $s7;
			?>&nbsp;</td>
          </tr>
          <tr>
            <td>Email</td>
            <td><?php
			echo $s8;
			?>&nbsp;</td>
          </tr>
          <tr>
            <td colspan="2"><div align="center"><?php
			  include("connection.php");
	  $staffid="s100";
	  $s=mysql_query("select * from staffreg order by staffid desc");
	  if($row=mysql_fetch_array($s))
	  {
	  $staffid=$row[0];
	  }
	  $staffid++;
	  $regdate=date("y")."_".date("m")."-".date("d");
	  $s="insert into staffreg values('$staffid','$s1','$s2','$s3','$s4','$s5','$s6','$s7','$s8','$staffid','$regdate')";
	  mysql_query($s);
	  echo"Your Registration success..The staffID is $staffid";
	  ?>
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
