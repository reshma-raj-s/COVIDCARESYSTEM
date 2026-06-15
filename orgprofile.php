<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<title>Untitled Document</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>

<body>
<?php include("p4.php"); ?>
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
      <form name="form1" method="post" action=""><?php
	  session_start();
	  $orgid=$_SESSION["orgid"];
	  include("connection.php");
	  $s=mysql_query("select * from organization where orgid='$orgid'");
	  if($row=mysql_fetch_array($s))
	 {
	  $orgname=$row[1];
	  $owname=$row[2];
	  $place=$row[3];
	  $pin=$row[4];
	  $phone=$row[5];
	  $orgtype=$row[6];
	  $uploadproof=$row[7];
	  $email=$row[8];
	  $taluk=$row[9];
	  $regdate=$row[11];
	  } ?>
        <table width="200" border="1">
          <tr>
            <td width="103">Org Id </td>
            <td width="81"><?php 
			echo $orgid;
			?>
			&nbsp;</td>
          </tr>
          <tr>
            <td>OrgName</td>
            <td><?php 
			echo $orgname;
			?>
			&nbsp;</td>
          </tr>
          <tr>
            <td>Owname</td>
            <td><?php 
			echo $owname;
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
            <td>Orgtype</td>
            <td><?php 
			echo $orgtype;
			?>
			&nbsp;</td>
          </tr>
          <tr>
            <td>Upload proof</td>
            <td>selected</td>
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
            <td>Taluk</td>
            <td><?php 
			echo $taluk;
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
