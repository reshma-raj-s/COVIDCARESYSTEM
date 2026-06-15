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
    <td width="79" height="18"></td>
    <td width="1007"></td>
    <td width="85"></td>
  </tr>
  <tr>
    <td height="374"></td>
    <td valign="top"><p><strong>Patients Release </strong></p>
      <p><?php
	include("connection.php");
	$s=mysql_query("select * from patient where pid not in(select pid from releasepatient)");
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
    <td></td>
  </tr>
  <tr>
    <td height="29"></td>
    <td>&nbsp;</td>
    <td></td>
  </tr>
</table>
</body>
</html>
