<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<title>Untitled Document</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>

<body>
<?php include("p3.php"); ?>
<table width="1021" border="0" cellpadding="0" cellspacing="0">
  <!--DWLayoutTable-->
  <tr>
    <td width="324" height="17"></td>
    <td width="286"></td>
    <td width="411"></td>
  </tr>
  <tr>
    <td height="49"></td>
    <td valign="top"><div align="center"><strong>FEEDBACK REPLY</strong></div></td>
    <td></td>
  </tr>
  <tr>
    <td height="311" valign="top"><?php
	include("connection.php");
	session_start();
	$staffid=$_SESSION["staffid"];
	$s=mysql_query("select * from feedback where staffid='$staffid'");
	$s=mysql_query("select * from feedback");
	if(mysql_num_rows($s)==0)
	echo"<b>No feedback";
	else  
	{
	echo"<table border='1'width='100%'><tr><th>fid</th><th>fdate</th><th>Click</th></tr>";
	while($row=mysql_fetch_array($s))
	{
	echo"<tr align='center'><td>$row[0]</td><td>$row[2]</td><td><form action='viewreply2.php'method='post'><input type='hidden'name='t1'value='$row[0]'><input type='submit'value='view'></form></td></tr>";
	}
	echo"</table>";
	}
	?></td>
    <td>&nbsp;</td>
    <td></td>
  </tr>
  <tr>
    <td height="56">&nbsp;</td>
    <td>&nbsp;</td>
    <td></td>
  </tr>
</table>
</body>
</html>
