<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<title>Untitled Document</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>

<body>
<?php include("p2.php"); ?>
<table width="1044" border="0" cellpadding="0" cellspacing="0">
  <!--DWLayoutTable-->
  <tr>
    <td width="320" height="18"></td>
    <td width="295"></td>
    <td width="429"></td>
  </tr>
  <tr>
    <td height="361"></td>
    <td valign="top"><div align="center">
      <p><strong>ANNOUNCEMENT TO ALL </strong></p>
      <form name="form1" method="post" action="ann2.php">
	  <?php 
	  $s1=$_POST["t1"];
	  ?>
        <table width="200" border="1">
          <tr>
            <td><textarea name="t1" cols="60" rows="8" id="t1">
			<?php
			echo $s1;
			?>
			</textarea></td>
          </tr>
          <tr>
            <td><div align="center">
			<?php
			include("connection.php");
			$anno=0;
			$s=mysql_query("select * from announcement order by anno desc");
			if($row=mysql_fetch_array($s))
			{
			$anno=$row[0];
			}
			$anno++;
			$andate=date("Y")."_".date("m")."_".date("d");
			$s="insert into announcement values($anno,'$s1','$andate','A')";
			mysql_query($s);
			echo"<b>Announcement send with the no $anno";
			?>
</div></td>
          </tr>
        </table>
      </form>
      <p><strong></strong></p>
    </div></td>
    <td></td>
  </tr>
  <tr>
    <td height="43"></td>
    <td>&nbsp;</td>
    <td></td>
  </tr>
</table>
</body>
</html>
