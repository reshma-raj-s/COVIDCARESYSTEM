<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<title>Untitled Document</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>

<body>
<?php include("p2.php"); ?>
<table width="1229" border="0" cellpadding="0" cellspacing="0">
  <!--DWLayoutTable-->
  <tr>
    <td width="181" height="23">&nbsp;</td>
    <td width="857">&nbsp;</td>
    <td width="191">&nbsp;</td>
  </tr>
  <tr>
    <td height="398">&nbsp;</td>
    <td valign="top"><div align="center">
      <p><strong>HOSPITAL REGISTRATION </strong></p>
      <form name="form1" method="post" action="hospreg2.php">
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
        <table width="696" height="250" border="1">
          <tr>
            <td width="152">Hospital Name </td>
            <td width="172"><?php
			echo $s1;
			?>&nbsp;</td>
            <td width="171">Place</td>
            <td width="173"><?php
			echo $s2;
			?>&nbsp;</td>
          </tr>
          <tr>
            <td>Pin</td>
            <td><?php echo $s3;
			?>&nbsp;</td>
            <td>Phone</td>
            <td><?php 
			echo $s4;
			?>&nbsp;</td>
          </tr>
          <tr>
            <td>Type</td>
            <td><?php echo $s5;
			?>&nbsp;</td>
            <td>Category</td>
            <td><?php
			echo $s6;
			?>&nbsp;</td>
          </tr>
          <tr>
            <td>Number of beds </td>
            <td><?php 
			echo $s7;
			?>&nbsp;</td>
            <td>Payment</td>
            <td><?php
			echo $s8;
			?>&nbsp;</td>
          </tr>
          <tr>
            <td colspan="4"><div align="center"><?php
			  include("connection.php");
			    $hospid="h100";
	  $s=mysql_query("select * from hospital order by hospid desc");
	  if($row=mysql_fetch_array($s))
	  {
	  $hospid=$row[0];
	  }
	  $hospid++;
	  $regdate=date("y")."_".date("m")."-".date("d");
	  $s="insert into hospital values('$hospid','$s1','$s2','$s3','$s4','$s5','$s6','$s7','$s8','$regdate')";
	  mysql_query($s);
	  echo"Your Registration success..The hospID is $hospid";
	  ?>
            </div></td>
            </tr>
        </table>
      </form>
      <p>&nbsp;</p>
    </div></td>
    <td>&nbsp;</td>
  </tr>
</table>
</body>
</html>
