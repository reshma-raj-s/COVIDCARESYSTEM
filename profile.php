<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<title>Untitled Document</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>

<body>
<?php include("p3.php"); ?>
<table width="978" border="0" cellpadding="0" cellspacing="0">
  <!--DWLayoutTable-->
  <tr>
    <td width="309" height="17"></td>
    <td width="334"></td>
    <td width="335"></td>
  </tr>
  <tr>
    <td height="379"></td>
    <td valign="top"><div align="center">
      <p><strong>YOUR PROFILE </strong></p>
      <form name="form1" method="post" action="">
        <?php
	  session_start();
	  $staffid=$_SESSION["staffid"];
	  include("connection.php");
	  $s=mysql_query("select * from staffreg where staffid='$staffid'");
	  if($row=mysql_fetch_array($s))
	 {
	  $name=$row[1];
	  $hname=$row[2];
	  $place=$row[3];
	  $pin=$row[4];
	  $phone=$row[5];
	  $gender=$row[6];
	  $qualification=$row[7];
	  $email=$row[8];
	  $regdate=$row[10];
	  } ?>
        <table width="200" border="1">
          <tr>
            <td width="103">Staff Id </td>
            <td width="81"><?php 
			echo $staffid;
			?>
			&nbsp;</td>
          </tr>
          <tr>
            <td>Name</td>
            <td><?php 
			echo $name;
			?>
			&nbsp;</td>
          </tr>
          <tr>
            <td>Hname</td>
            <td><?php 
			echo $hname;
			?>
			&nbsp;</td>
          </tr>
          <tr>
            <td>Place</td>
            <td><?php 
			echo $place;
			?>
			&nbsp;</td>
          </tr>
          <tr>
            <td>Pin</td>
            <td><?php 
			echo $pin;
			?>
			&nbsp;</td>
          </tr>
          <tr>
            <td>Phone</td>
            <td><?php 
			echo $phone;
			?>
			&nbsp;</td>
          </tr>
          <tr>
            <td>Gender</td>
            <td><?php 
			echo $gender;
			?>
			&nbsp;</td>
          </tr>
          <tr>
            <td>Qualification</td>
            <td><?php 
			echo $qualification;
			?>
			&nbsp;</td>
          </tr>
          <tr>
            <td>Email</td>
            <td><?php 
			echo $email;
			?>
			&nbsp;</td>
          </tr>
          <tr>
            <td>Regdate</td>
            <td><?php 
			echo $regdate;
			?>
			&nbsp;</td>
          </tr>
        </table>
      </form>
      <p><strong></strong></p>
    </div></td>
    <td></td>
  </tr>
</table>
</body>
</html>
