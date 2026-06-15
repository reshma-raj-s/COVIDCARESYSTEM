<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<title>Untitled Document</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>

<body>
<?php include("p2.php"); ?>
<table width="990" border="0" cellpadding="0" cellspacing="0">
  <!--DWLayoutTable-->
  <tr>
    <td width="343" height="16"></td>
    <td width="19"></td>
    <td width="261"></td>
    <td width="367"></td>
  </tr>
  <tr>
    <td height="37"></td>
    <td></td>
    <td valign="top"><div align="center"><strong>Feedback reply to organization </strong></div></td>
    <td></td>
  </tr>
  <tr>
    <td height="295" valign="top"><?php
	include("connection.php");
	$s=mysql_query("select * from feedback");
	if(mysql_num_rows($s)==0)
	echo"<b>No feedback";
	else  
	{
	echo"<table border='1'width='100%'><tr><th>fid</th><th>fdate</th><th>orgid</th><th>Click</th></tr>";
	while($row=mysql_fetch_array($s))
	{
	echo"<tr align='center'><td>$row[0]</td><td>$row[2]</td><td>$row[5]</td><td><form action='freply22.php'method='post'><input type='hidden'name='t1'value='$row[0]'><input type='submit'value='view'></form></td></tr>";
	}
	echo"</table>";
	}
	?></td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td></td>
  </tr>
  <tr>
    <td height="32">&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td></td>
  </tr>
</table>
</body>
</html>
