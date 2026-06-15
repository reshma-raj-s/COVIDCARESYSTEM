<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<title>Untitled Document</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>

<body>
<?php include("p5.php"); ?>
<table width="1246" border="0" cellpadding="0" cellspacing="0">
  <!--DWLayoutTable-->
  <tr>
    <td width="435" height="26">&nbsp;</td>
    <td width="303">&nbsp;</td>
    <td width="508">&nbsp;</td>
  </tr>
  <tr>
    <td height="395">&nbsp;</td>
    <td valign="top"><div align="center">
      <p><strong>YOUR PROFILE </strong></p>
      <?php 
	  session_start();
	  $pid=$_SESSION["pid"];
	  include("connection.php");
	  $s=mysql_query("select * from patient where pid='$pid'");
	  if($row=mysql_fetch_array($s))
	  {
	  $name=$row[1];
	  $hname=$row[2];
	  $place=$row[3];
	  $pin=$row[4];
	  $phone=$row[5];
	  $gender=$row[6];
	  $age=$row[7];
	  $email=$row[8];
	  $regdate=$row[9];
	  }
	  ?><table width="253" height="317" border="1">
        <tr>
          <td width="116">PID</td>
          <td width="121"><?php
		  echo $pid;
		  ?>&nbsp;</td>
        </tr>
        <tr>
          <td>Name</td>
          <td><?php
		  echo $name;
		  ?>&nbsp;</td>
        </tr>
        <tr>
          <td>House Name </td>
          <td><?php
		  echo $hname;
		  ?>&nbsp;</td>
        </tr>
        <tr>
          <td>Place</td>
          <td><?php
		  echo $place;
		  ?>&nbsp;</td>
        </tr>
        <tr>
          <td>Pin</td>
          <td>
		  <?php
		  echo $pin;
		  ?>&nbsp;</td>
        </tr>
        <tr>
          <td>Phone</td>
          <td><?php
		  echo $phone;
		  ?>&nbsp;</td>
        </tr>
        <tr>
          <td>Gender</td>
          <td><?php
		  echo $gender;
		  ?>&nbsp;</td>
        </tr>
        <tr>
          <td>Age</td>
          <td><?php
		  echo $age;
		  ?>&nbsp;</td>
        </tr>
        <tr>
          <td>Email</td>
          <td><?php
		  echo $email;
		  ?>&nbsp;</td>
        </tr>
        <tr>
          <td>Regdate</td>
          <td><?php
		  echo $regdate;
		  ?>&nbsp;</td>
        </tr>
      </table>
      <p>&nbsp;</p>
    </div></td>
    <td>&nbsp;</td>
  </tr>
</table>
</body>
</html>
