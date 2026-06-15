<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<title>Untitled Document</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>

<body>
<?php include("p3.php"); ?>
<table width="1246" border="0" cellpadding="0" cellspacing="0">
  <!--DWLayoutTable-->
  <tr>
    <td width="408" height="421">&nbsp;</td>
    <td width="391" valign="top"><div align="center">
      <p><strong>PATIENT REGISTRATION</strong>
</p>
      <p>&nbsp;      </p>
      <form name="form1" method="post" action="patientreg2.php">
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
        <table width="319" height="386" border="1">
          <tr>
            <td width="108">Name</td>
            <td width="185"><?php
			echo $s1;
			?>&nbsp;</td>
          </tr>
          <tr>
            <td>House Name </td>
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
            <td>&nbsp;
			 <?php
			echo $s6;
			?></td>
          </tr>
          <tr>
            <td>Age</td>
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
            <td colspan="2"><div align="center">
<?php
			  include("connection.php");
			   $pid="p100";
	  $s=mysql_query("select * from patient order by pid desc");
	  if($row=mysql_fetch_array($s))
	  {
	  $pid=$row[0];
	  }
	  $pid++;
	  $regdate=date("Y")."-".date("m")."-".date("d");
	  session_start();
	  $staffid=$_SESSION["staffid"];
	  $s="insert into patient values('$pid','$s1','$s2','$s3','$s4','$s5','$s6','$s7','$s8','$pid','$regdate')";
	  mysql_query($s);
	  echo"<b>Your Registration success..The pID is $pid";
	  ?>            </div></td>
            </tr>
        </table>
      </form>
    <strong> </strong></div></td>
    <td width="447">&nbsp;</td>
  </tr>
</table>
</body>
</html>
