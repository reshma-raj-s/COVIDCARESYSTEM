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
    <td width="335" height="19">&nbsp;</td>
    <td width="89">&nbsp;</td>
    <td width="180">&nbsp;</td>
    <td width="386">&nbsp;</td>
  </tr>
  <tr>
    <td height="39">&nbsp;</td>
    <td colspan="2" valign="top"><div align="center">Users Comments </div></td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td height="15"></td>
    <td></td>
    <td></td>
    <td></td>
  </tr>
  <tr>
    <td height="309" colspan="2" valign="top">
<?php
	include("connection.php");
	$s=mysql_query("select * from comment");
	if(mysql_num_rows($s)==0)
	echo"<b>No comments";
	else  
	{
	echo"<table border='1'width='100%'><tr><th>cmno</th><th>Name</th><th>Date</th><th>Click</th></tr>";
	while($row=mysql_fetch_array($s))
	{
	echo"<tr align='center'><td>$row[0]</td><td>$row[1]</td><td>$row[5]</td><td><form action='viewcomment2.php'method='post'><input type='hidden'name='t1'value='$row[0]'><input type='submit'value='view'></form></td></tr>";
	}
	echo"</table>";
	}
	?>	
&nbsp;</td>
    <td>&nbsp;</td>
    <td></td>
  </tr>
  <tr>
    <td height="14"></td>
    <td></td>
    <td></td>
    <td></td>
  </tr>
</table>
</body>
</html>
