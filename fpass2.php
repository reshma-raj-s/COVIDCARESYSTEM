<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<title>Untitled Document</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>

<body>
<?php include("p1.php"); ?>
<table width="1036" border="0" cellpadding="0" cellspacing="0">
  <!--DWLayoutTable-->
  <tr>
    <td width="305" height="17"></td>
    <td width="240"></td>
    <td width="491"></td>
  </tr>
  <tr>
    <td height="362"></td>
    <td valign="top"><div align="center">
      <p><strong>Forget Password </strong></p>
      <form name="form1" method="post" action="fpass2.php">
	  <?php
	  $s1=$_POST["t1"];
	  $s2=$_POST["t2"];
	  $s3=$_POST["t3"];
	  $s4=$_POST["t4"];
	  $s5=$_POST["t5"];
	  $s6=$_POST["t6"];
	  $s7=$_POST["t7"];
	  ?>
        <table width="200" border="1">
          <tr>
            <td>User ID </td>
            <td><input type="text" name="t1" value="<?php  
			echo $s1;
			?>" disabled></td>
          </tr>
          <tr>
            <td>Pet Name </td>
            <td><input type="text" name="t2" value="<?php  
			echo $s2;
			?>" disabled></td>
          </tr>
          <tr>
            <td>Best friend </td>
            <td><input type="text" name="t3" value="<?php  
			echo $s3;
			?>" disabled></td>
          </tr>
          <tr>
            <td>First school </td>
            <td><input type="text" name="t4" value="<?php  
			echo $s4;
			?>" disabled></td>
          </tr>
          <tr>
            <td>Date of birth </td>
            <td><input type="text" name="t5" value="<?php  
			echo $s5;
			?>" disabled></td>
          </tr>
          <tr>
            <td>New password </td>
            <td><input type="password" name="t6" value="<?php  
			echo $s6;
			?>" disabled></td>
          </tr>
          <tr>
            <td>Retype password </td>
            <td><input type="password" name="t7" value="<?php  
			echo $s7;
			?>" disabled></td>
          </tr>
          <tr>
            <td colspan="2"><div align="center">
			<?php 
			include("connection.php");
			$s=mysql_query("select *from info where userid='$s1' and pname='$s2' and bfriend='$s3' and fschool='$s4' and dob='$s5'");
			if(mysql_num_rows($s)==0
		)
		echo"<b><font color='red'>Invalid Entries";
		else
		{
		$s="update login set password='$s6' where userid='$s1'";
		mysql_query($s);
		echo"<b>Your old password is reset with new";
		}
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
    <td height="73"></td>
    <td>&nbsp;</td>
    <td></td>
  </tr>
</table>
</body>
</html>
