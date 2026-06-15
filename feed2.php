<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<title>Untitled Document</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>

<body>
<?php include("p3.php"); ?>
<table width="1045" border="0" cellpadding="0" cellspacing="0">
  <!--DWLayoutTable-->
  <tr>
    <td width="285" height="17"></td>
    <td width="358"></td>
    <td width="402"></td>
  </tr>
  <tr>
    <td height="362"></td>
    <td valign="top"><div align="center">
        <p><strong>SEND FEEDBACK </strong></p>
        <form name="form1" method="post" action="feed2.php">
		<?php
		$s1=$_POST["t1"];
		?>
          <table width="200" border="1">
            <tr>
              <td><textarea name="t1" cols="50" rows="9" id="textarea">
			  <?php 
			  echo $s1;
			  ?></textarea></td>
            </tr>
            <tr>
              <td><div align="center">
<?php
include("connection.php");
$fid=0;
$s=mysql_query("select * from feedback order by fid desc");
if($row=mysql_fetch_array($s))
{
$fid=$row[0];
}
$fid++;
$fdate=date("y")."-".date("m")."-".date("d");
session_start();
$staffid=$_SESSION["staffid"];
$s="insert into feedback(fid,feedback,fdate,staffid)values($fid,'$s1','$fdate','$staffid')";
mysql_query($s);
echo"<b> Your feedback recieved with the id $fid...Please wait for the reply";
?>
<br>
              </div></td>
            </tr>
          </table>
        </form>
        <p><strong></strong></p>
    </div></td>
    <td></td>
  </tr>
</table>
</body>
</html>
