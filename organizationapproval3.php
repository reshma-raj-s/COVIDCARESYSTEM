<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<title>Untitled Document</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>

<body>
<?php include("p3.php"); ?>
<table width="990" border="0" cellpadding="0" cellspacing="0">
  <!--DWLayoutTable-->
  <tr>
    <td width="8" height="35">&nbsp;</td>
    <td width="231">&nbsp;</td>
    <td width="9">&nbsp;</td>
    <td width="12">&nbsp;</td>
    <td width="373" valign="top"><div align="center"><strong>ORGANISATION APPROVAL </strong></div></td>
    <td width="16">&nbsp;</td>
    <td width="341">&nbsp;</td>
  </tr>
  <tr>
    <td height="16"></td>
    <td></td>
    <td></td>
    <td></td>
    <td></td>
    <td></td>
    <td></td>
  </tr>
  <tr>
    <td height="362">&nbsp;</td>
    <td rowspan="2" valign="top"><?php
	$s1=$_POST["t1"];
	$s2=$_POST["r1"];
	$s3=$_POST["t2"];
	include("connection.php");
	$s=mysql_query("select * from organization where orgid not in(select orgid from orgapproval) and orgid<>'$s1'");
	if(mysql_num_rows($s)==0)
	echo"<b>No approval";
	else  
	{
	echo"<table border='1'width='100%'><tr><th>orgid</th><th>orgname</th><th>place</th><th>Click</th></tr>";
	while($row=mysql_fetch_array($s))
	{
	echo"<tr align='center'><td>$row[0]</td><td>$row[1]</td><td>$row[3]</td><td><form action='organizationapproval2.php'method='post'><input type='hidden'name='t1'value='$row[0]'><input type='submit'value='view'></form></td></tr>";
	}
	echo"</table>";
	}
	?></td>
    <td>&nbsp;</td>
    <td colspan="2" rowspan="2" valign="top"><div align="center">
        <p><strong>DETAILS</strong></p>
        <form name="form1" method="post" action=""><?php
		$s=mysql_query("select * from organization where orgid='$s1'");
		if($row=mysql_fetch_array($s))
		{
		$orgname=$row[1];
        $ownername=$row[2];
		$place=$row[2];
		$pin=$row[3];
		$phone=$row[3];
		$orgtype=$row[4];
		$email=$row[4];
		$taluk=$row[5];
		$regdate=$row[5];
		}
		?>
          <table width="362" height="271" border="1">
            <tr>
              <td width="90">Org Id </td>
              <td width="81"><?php 
			  echo $s1;
			  ?>&nbsp;</td>
              <td width="80">Org Name </td>
              <td width="77"><?php 
			  echo $orgname;
			  ?>&nbsp;</td>
            </tr>
            <tr>
              <td>Owner Name </td>
              <td>
			  <?php 
			  echo $ownername;
			  ?>&nbsp;</td>
              <td>Place</td>
              <td><?php 
			  echo $place;
			  ?>&nbsp;</td>
            </tr>
            <tr>
              <td>Pin</td>
              <td><?php 
			  echo $pin;
			  ?>&nbsp;</td>
              <td>Phone</td>
              <td><?php 
			  echo $phone;
			  ?>&nbsp;</td>
            </tr>
            <tr>
              <td>Orgtype</td>
              <td><?php 
			  echo $orgtype;
			  ?>&nbsp;</td>
              <td>Email</td>
              <td><?php 
			  echo $email;
			  ?>&nbsp;</td>
            </tr>
            <tr>
              <td>Taluk</td>
              <td><?php 
			  echo $taluk;
			  ?>&nbsp;</td>
              <td>Regdate</td>
              <td><?php 
			  echo $regdate;
			  ?>&nbsp;</td>
            </tr>
          </table>
        </form>
        <p><strong></strong></p>
    </div></td>
    <td></td>
    <td valign="top"><div align="center">
      <p><strong>APPROVAL</strong></p>
      <form name="form2" method="post" action="organizationapproval3.php">
        <table width="223" height="286" border="1">
          <tr>
            <td width="66">Status</td>
            <td width="141"><?php echo $s2; ?>&nbsp;</td>
          </tr>
          <tr>
            <td colspan="2">Comment</td>
            </tr>
          <tr>
            <td colspan="2"><textarea name="t2" cols="50" rows="8" id="t2" disabled><?php echo $s3;  ?></textarea></td>
            </tr>
          <tr>
            <td colspan="2"><div align="center">
              <?php
			  session_start();
			  $staffid=$_SESSION["staffid"];
			  $appdate=date("Y")."-".date("m")."-".date("d");
			  $s="insert into orgapproval values('$s1','$s2','$s3','$appdate','$staffid')";
			  mysql_query($s);
			  echo "<b>Success";
			   
			  
			  ?></div></td>
            </tr>
        </table>
		<?php
		echo "<input type='hidden' name='t1' value='$s1'>";
		?>
      </form>
      <p><strong></strong></p>
    </div></td>
  </tr>
  <tr>
    <td height="14"></td>
    <td></td>
    <td></td>
    <td></td>
  </tr>
  <tr>
    <td height="26"></td>
    <td></td>
    <td></td>
    <td></td>
    <td></td>
    <td></td>
    <td></td>
  </tr>
</table>
</body>
</html>
