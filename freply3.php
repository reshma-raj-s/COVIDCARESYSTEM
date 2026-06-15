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
    <td width="20"></td>
    <td width="264"></td>
  </tr>
  <tr>
    <td height="37"></td>
    <td></td>
    <td valign="top"><div align="center"><strong>FEEDBACK REPLY TO STAFF </strong></div></td>
    <td></td>
    <td></td>
  </tr>
  <tr>
    <td height="332" valign="top"><?php
	  $s1=$_POST["t1"];
	   $s2=$_POST["t2"];
	include("connection.php");
	$s=mysql_query("select * from feedback");
	if(mysql_num_rows($s)==0)
	echo"<b>No feedback";
	else  
	{
	echo"<table border='1'width='100%'><tr><th>fid</th><th>fdate</th><th>staffid</th><th>Click</th></tr>";
	while($row=mysql_fetch_array($s))
	{
	echo"<tr align='center'><td>$row[0]</td><td>$row[2]</td><td>$row[5]</td><td><form action='freply2.php'method='post'><input type='hidden'name='t1'value='$row[0]'><input type='submit'value='view'></form></td></tr>";
	}
	echo"</table>";
	}
	?></td>
    <td>&nbsp;</td>
    <td valign="top"><div align="center">
      <p><strong>DETAILS</strong></p>
      <?php 
	
	  $s=mysql_query("select * from feedback where fid='$s1'");
	  if($row=mysql_fetch_array($s))
	  {
	  $feedback=$row[1];
	  $fdate=$row[2];
	  $staffid=$row[5];
	  }
	  ?>
	  <table width="200" border="1">
        <!--DWLayoutTable-->
        <tr>
          <td width="18"></td>
          <td width="157">Fid</td>
          <td width="162"><?php
		  echo $s1;
		  ?>&nbsp;</td>
        </tr>
        <tr>
          <td></td>
          <td colspan="2"><div align="center">Feedback</div></td>
          </tr>
        <tr>
          <td></td>
          <td colspan="2"><form name="form1" method="post" action="freply3.php">
            <textarea name="textarea" cols="50" rows="9"><?php
			echo $feedback;
			?></textarea>
          </form></td>
          </tr>
        <tr>
          <td></td>
          <td>Fdate</td>
          <td>
		  <?php
		  echo $fdate;
		  ?>&nbsp;</td>
        </tr>
        <tr>
          <td></td>
          <td>Staffid</td>
          <td>
		  <?php
		  echo $staffid;
		  ?>&nbsp;</td>
        </tr>
      </table>
      </div></td>
    <td>&nbsp;</td>
    <td valign="top"><div align="center">
      <p>REPLY </p>
      <form name="form2" method="post" action="freply3.php">
        <table width="200" border="1">
          <tr>
            <td><textarea name="t2" cols="40" rows="9" id="textarea"><?php
			echo $s2;
			?></textarea></td>
          </tr>
          <tr>
            <td><div align="center"><?php
			$rdate=date("y")."-".date("m")."-".date("d");
			$s="update feedback set reply='$s2',rdate='$rdate' where fid=$s1";
			mysql_query($s);
			echo"<b> Reply Successfully Send";
			?>
            </div></td>
          </tr>
        </table>
		<?php
		echo"<input type='hidden'name='t1'value='$s1'>";
		?>
      </form>
      <p>&nbsp;</p>
    </div></td>
  </tr>
  <tr>
    <td height="32">&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td></td>
    <td></td>
  </tr>
</table>
</body>
</html>
