<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<title>Untitled Document</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>

<body>
<?php include("p3.php"); ?>
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <!--DWLayoutTable-->
  <tr>
    <td width="926" height="18"></td>
    <td width="15"></td>
    <td width="272"></td>
    <td width="32"></td>
  </tr>
  <tr>
    <td height="374" valign="top"><p><strong>Patients Release </strong></p>      <p><?php
	include("connection.php");
	$s1=$_POST["t1"];
	$s2=$_POST["t2"];
	$s3=$_POST["t3"];
	$s=mysql_query("select * from patient where pid not in(select pid from releasepatient) and pid<>'$s1'");
	if(mysql_num_rows($s)==0)
	  echo "<b><font color='red'>No Patients";
	  else
	  {
	  
	  echo "<table border='1' width='100%'><tr><th>Patients ID</th><th> Name</th><th>House Name</th><th>Place</th><th>Pin</th><th>Phone</th><th>Gender</th><th>Age</th><th>Email</th><th>View</th></tr>";
	  while($row=mysql_fetch_array($s))
	  {
	  echo "<tr align='center'><td>$row[0]</td><td>$row[1]</td><td>$row[2]</td><td>$row[3]</td><td>$row[4]</td><td>$row[5]</td><td>$row[6]</td><td>$row[7]</td><td>$row[8]</td><td><form action='patient_release2.php' method='post'><input type='submit' value='Click'><input type='hidden' name='t1' value='$row[0]'></form></td></tr>";
	  
	  }
	  echo "</table>";
	  }
	
	
	?>&nbsp; </p></td>
    <td>&nbsp;</td>
    <td valign="top"><p><strong>Selected</strong></p>
      <form name="form1" method="post" action="patient_release3.php">
      <table width="277" border="1">
          <tr>
            <td width="92">Patient ID </td>
            <td width="169"><?php echo $s1; ?>&nbsp;</td>
          </tr>
          <tr>
            <td>Status</td>
            <td><select name="t2" id="t2" disabled>
			<?php echo "<option>$s2</option>"; ?>
              <option>Success</option>
              <option>Failure</option>
            </select></td>
          </tr>
          <tr>
            <td colspan="2">Comment</td>
          </tr>
          <tr>
            <td colspan="2"><textarea name="t3" cols="40" rows="8" id="t3" disabled><?php echo $s3; ?></textarea></td>
          </tr>
          <tr>
            <td height="28" colspan="2"><div align="center">
            <?php
			session_start();
			$staffid=$_SESSION["staffid"];
			$rdate=Date("Y")."-".date("m")."-".date("d");
			$s="insert into releasepatient values('$s1','$rdate','$staffid','$s2','$s3')";
			mysql_query($s);
			echo "<b>Process Done";
			
			?></div></td>
          </tr>
        </table>
		<?php
		echo "<input type='hidden' name='t1' value='$s1'>";
		?>
    </form>      <p>&nbsp;</p></td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td height="29">&nbsp;</td>
    <td></td>
    <td></td>
    <td></td>
  </tr>
</table>
</body>
</html>
