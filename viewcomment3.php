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
    <td width="25">&nbsp;</td>
    <td width="155">&nbsp;</td>
    <td width="123">&nbsp;</td>
    <td width="263">&nbsp;</td>
  </tr>
  <tr>
    <td height="39">&nbsp;</td>
    <td colspan="3" valign="top"><div align="center"><strong>Users Comments </strong></div></td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td height="15"></td>
    <td></td>
    <td></td>
    <td></td>
    <td></td>
    <td></td>
  </tr>
  <tr>
    <td height="336" colspan="2" valign="top">
	<?php
	include("connection.php");
	$s1=$_POST["t1"];
	$s=mysql_query("select * from comment where cmno<>$s1");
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
    <td colspan="2" valign="top"><div align="center">
        <p><strong>Details</strong></p>
        <form name="form1" method="post" action="viewcomment3.php">
		<?php
		$s=mysql_query("select * from comment where cmno=$s1");
		if($row=mysql_fetch_array($s))
		{
		$name=$row[1];
		$phone=$row[2];
		$email=$row[3];
		$comment=$row[4];
		$cdate=$row[5];
		}
		?>
            <table width="276" border="1">
            <tr>
              <td width="99">Cmno</td>
              <td width="161"><?php
			  echo $s1;
			  ?>&nbsp;</td>
            </tr>
            <tr>
              <td>Name</td>
              <td><?php
			  echo $name;
			  ?>&nbsp;</td>
            </tr>
            <tr>
              <td>Phone</td>
              <td><?php
			  echo $phone;
			  ?>&nbsp;</td>
            </tr>
            <tr>
              <td>Email</td>
              <td><?php
			  echo $email;
			  ?>&nbsp;</td>
            </tr>
            <tr>
              <td colspan="2">Comment</td>
            </tr>
            <tr>
              <td colspan="2"><textarea name="textarea" cols="40" rows="6"><?php
			  echo $comment;
			  ?></textarea></td>
            </tr>
            <tr>
              <td>Date</td>
              <td><?php
			  echo $cdate;
			  ?>&nbsp;</td>
            </tr>
            <tr>
              <td colspan="2"><div align="center">
<?php
$s="delete from comment where cmno=$s1";
mysql_query($s);
echo"<b>Removed";
?>
</div></td>
            </tr>
          </table><?php
				echo"<input type='hidden'name='t1'value='$s1'>";
				?>
        </form>
        <p>&nbsp;</p>
    </div></td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td height="14"></td>
    <td></td>
    <td></td>
    <td></td>
    <td></td>
    <td></td>
  </tr>
</table>
</body>
</html>
