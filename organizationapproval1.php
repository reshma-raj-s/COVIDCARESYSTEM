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
    <td width="11" height="35">&nbsp;</td>
    <td width="308">&nbsp;</td>
    <td width="374" valign="top"><div align="center"><strong>ORGANISATION APPROVAL </strong></div></td>
    <td width="297">&nbsp;</td>
  </tr>
  <tr>
    <td height="335">&nbsp;</td>
    <td valign="top"><?php
	include("connection.php");
	$s=mysql_query("select * from organization");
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
    <td></td>
    <td></td>
  </tr>
  <tr>
    <td height="26">&nbsp;</td>
    <td>&nbsp;</td>
    <td></td>
    <td></td>
  </tr>
</table>
</body>
</html>
