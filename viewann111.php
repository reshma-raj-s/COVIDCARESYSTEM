<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<title>Untitled Document</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>

<body>
<?php include("p3.php"); ?>

<table width="1448" border="0" cellpadding="0" cellspacing="0">
  <!--DWLayoutTable-->
  <tr>
    <td width="35" height="13"></td>
    <td width="318"></td>
    <td width="284"></td>
    <td width="811"></td>
  </tr>
  <tr>
    <td height="41"></td>
    <td></td>
    <td valign="top">Announcement to organization </td>
    <td></td>
  </tr>
  <tr>
    <td height="35">&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td></td>
  </tr>
  <tr>
    <td height="305">&nbsp;</td>
    <td valign="top"><?php
	include("connection.php");
	$s=mysql_query("select * from announcement where anmode='A'");
	if(mysql_num_rows($s)==0)
	echo"<b>No comments";
	else  
	{
	echo"<table border='1'width='100%'><tr><th>Anno</th><th>Anndate</th><th>Click</th></tr>";
	while($row=mysql_fetch_array($s))
	{
	echo"<tr align='center'><td>$row[0]</td><td>$row[2]</td><td><form action='viewann22.php'method='post'><input type='hidden'name='t1'value='$row[0]'><input type='submit'value='view'></form></td></tr>";
	}
	echo"</table>";
	}
	?></td>
    <td>&nbsp;</td>
    <td></td>
  </tr>
  <tr>
    <td height="119">&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td></td>
  </tr>
</table>
</body>
</html>
