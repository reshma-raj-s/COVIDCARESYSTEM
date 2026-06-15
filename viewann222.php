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
    <td width="110"></td>
    <td width="174"></td>
    <td width="34"></td>
    <td width="777"></td>
  </tr>
  <tr>
    <td height="41"></td>
    <td></td>
    <td colspan="2" valign="top"><div align="center"><strong>Announcement to organization </strong></div></td>
    <td></td>
    <td></td>
  </tr>
  <tr>
    <td height="35">&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td></td>
    <td></td>
  </tr>
  <tr>
    <td height="290"></td>
    <td rowspan="2" valign="top"><?php
	include("connection.php");
	$s1=$_POST["t1"];
	$s=mysql_query("select * from announcement where anmode='A'");
	if(mysql_num_rows($s)==0)
	echo"<b>No comments";
	else  
	{
	echo"<table border='1'width='100%'><tr><th>Anno</th><th>Anndate</th><th>Click</th></tr>";
	while($row=mysql_fetch_array($s))
	{
	echo"<tr align='center'><td>$row[0]</td><td>$row[2]</td><td><form action='viewann2.php'method='post'><input type='hidden'name='t1'value='$row[0]'><input type='submit'value='view'></form></td></tr>";
	}
	echo"</table>";
	}
	?></td>
    <td></td>
    <td colspan="2" valign="top"><p>Details</p>
      <form name="form1" method="post" action="">
      <?php
	  $s=mysql_query("select * from announcement where anno=$s1");
	  if($row=mysql_fetch_array($s))
	  {
	  $announcement=$row[1];
	  $andate=$row[2];
	  }
	  ?>  <table width="200" border="1">
          <tr>
            <td>Anno</td>
            <td><?php 
			echo $s1;
			?>
			&nbsp;</td>
          </tr>
          <tr>
            <td colspan="2">Announcement</td>
          </tr>
          <tr>
            <td colspan="2"><textarea name="textarea" cols="60" rows="8"><?php
			echo $announcement;
			?></textarea></td>
          </tr>
          <tr>
            <td>Date</td>
            <td><?php
			echo $andate;
			?>&nbsp;</td>
          </tr>
        </table>
      </form>      <p>&nbsp;</p></td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td height="15"></td>
    <td></td>
    <td></td>
    <td></td>
    <td></td>
  </tr>
  <tr>
    <td height="119">&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td></td>
    <td></td>
  </tr>
</table>
</body>
</html>
