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
    <td width="251" height="17"></td>
    <td width="73"></td>
    <td width="286"></td>
    <td width="87"></td>
    <td width="227"></td>
    <td width="97"></td>
  </tr>
  <tr>
    <td height="28"></td>
    <td></td>
    <td valign="top"><div align="center"><strong>FEEDBACK REPLY</strong></div></td>
    <td></td>
    <td></td>
    <td></td>
  </tr>
  <tr>
    <td height="21"></td>
    <td></td>
    <td>&nbsp;</td>
    <td></td>
    <td></td>
    <td></td>
  </tr>
  <tr>
    <td height="311" valign="top"><?php
	$s1=$_POST["t1"];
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
    <td rowspan="3" valign="top"><div align="center">
      <p><strong>DETAILS</strong></p>
      
	  <?php
	  $s=mysql_query("select * from feedback where fid='$s1'");
	  if($row=mysql_fetch_array($s))
	  {
	  $feedback=$row[1];
	  $fdate=$row[2];
	  $reply=$row[3];
	  $rdate=$row[4];
	  }
	  ?><table width="220" height="232" border="1">
        <tr>
          <td width="130">FID</td>
          <td width="129"><?php
		  echo $s1;
		  ?>&nbsp;</td>
        </tr>
        <tr>
          <td colspan="2"><div align="center"><strong>Feedback</strong></div></td>
          </tr>
        <tr>
          <td colspan="2"><form name="form2" method="post" action="">
            <textarea name="textarea" cols="40" rows="7"><?php echo $feedback;
			?></textarea>
          </form></td>
          </tr>
        <tr>
          <td>Fdate</td>
          <td><?php
		  echo $fdate;
		  ?>&nbsp;</td>
        </tr>
      </table>
      <form name="form1" method="post" action="">
      </form>
      <p><strong></strong></p>
    </div></td>
    <td>&nbsp;</td>
    <td rowspan="2" valign="top"><div align="center">
      <p><strong>REPLY</strong></p>
	  <?php 
	  if($reply=="")
	  echo"<b>Reply not ready...Please wait";
	  else
	  {
	  ?>
      <form name="form3" method="post" action="">
        <table width="200" height="90" border="1">
          <tr>
            <td colspan="2"><textarea name="textarea2" cols="40" rows="6">
			<?php 
			echo $reply;
			?> </textarea></td>
            </tr>
          <tr>
            <td width="115">Date</td>
            <td width="144"><?php
			echo $rdate;
			?>&nbsp;</td>
          </tr>
        </table>
		<?php
		}
		?>
      </form>
      <p><strong></strong></p>
    </div></td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td height="2"></td>
    <td></td>
    <td></td>
    <td></td>
  </tr>
  <tr>
    <td height="51"></td>
    <td></td>
    <td></td>
    <td>&nbsp;</td>
    <td></td>
  </tr>
  <tr>
    <td height="54"></td>
    <td></td>
    <td>&nbsp;</td>
    <td></td>
    <td></td>
    <td></td>
  </tr>
</table>
</body>
</html>
