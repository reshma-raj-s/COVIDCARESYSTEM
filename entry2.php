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
    <td width="341" height="14"></td>
    <td width="262"></td>
    <td width="387"></td>
  </tr>
  <tr>
    <td height="331"></td>
    <td valign="top"><div align="center">
      <p><strong>Security Entry</strong></p>
      <form name="form1" method="post" action="entry2.php">
	  <?php 
	  $s1=$_POST["t1"];
	  $s2=$_POST["t2"];
	  $s3=$_POST["t3"];
	  $s4=$_POST["t4"];
	  ?>
        <table width="200" border="1">
          <!--DWLayoutTable-->
          <tr>
            <td width="93" height="23" valign="top">Pet Name </td>
            <td width="91"><?php  
			echo $s1;
			?>&nbsp;</td>
          </tr>
          <tr>
            <td height="23" valign="top">Best Friend </td>
            <td><?php  
			echo $s2;
			?>&nbsp;</td>
          </tr>
          <tr>
            <td height="23" valign="top">First School </td>
            <td><?php  
			echo $s3;
			?>&nbsp;</td>
          </tr>
          <tr>
            <td height="42" valign="top">Date of Birth </td>
            <td><?php  
			echo $s4;
			?>&nbsp;</td>
          </tr>
          <tr>
            <td height="23" colspan="2" valign="top"><div align="center">
			<?php
			include("connection.php");
			$s=mysql_query("select * from info");
			if(mysql_num_rows($s)==0)
			{
			$s="insert into info values('anandhu','$s1','$s2','$s3','$s4')";
			mysql_query($s);
			echo"<b>Successfully stored";
			}
			else
			{
			$s="update info set pname='$s1',bfriend='$s2',fschool='$s3',dob='$s4'";
			mysql_query($s);
			echo"<b>Details Updated";
			}
			?>
            </div></td>
            </tr>
        </table>
      </form>
      </div></td>
    <td></td>
  </tr>
  <tr>
    <td height="51"></td>
    <td>&nbsp;</td>
    <td></td>
  </tr>
</table>
</body>
</html>
