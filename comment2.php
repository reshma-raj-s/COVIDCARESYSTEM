<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<title>Untitled Document</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>

<body>
<?php include("p1.php"); ?>
<table width="900" border="0" cellpadding="0" cellspacing="0">
  <!--DWLayoutTable-->
  <tr>
    <td width="195" rowspan="2" valign="top"><!--DWLayoutEmptyCell-->&nbsp;</td>
    <td width="395" height="337" valign="top"><div align="center"><strong>Post Your Comments 
      </strong></div>      <form name="form2" method="post" action="comment2.php">
	  <?php 
	  $s1=$_POST["t1"];
	  $s2=$_POST["t2"];
	  $s3=$_POST["t3"];
	  $s4=$_POST["t4"];
	  ?>
        <table width="200" border="1">
          <tr>
            <td width="182">Name</td>
            <td width="197">
			<?php 
			echo $s1;
			?>
			&nbsp;</td>
          </tr>
          <tr>
            <td>Phone</td>
            <td><?php 
			echo $s2;
			?>&nbsp;</td>
          </tr>
          <tr>
            <td>Email</td>
            <td><?php 
			echo $s3;
			?>&nbsp;</td>
          </tr>
          <tr>
            <td colspan="2"> <div align="center">Comment</div></td>
          </tr>
          <tr>
            <td colspan="2"><textarea name="t4" cols="60" rows="8" id="t4"><?php 
			echo $s4;
			?></textarea></td>
          </tr>
          <tr>
            <td colspan="2">            <div align="center">
       <?php 
         include("connection.php");
		 $cmno=0;
		 $s=mysql_query("select * from comment order by cmno desc");
		 if($row=mysql_fetch_array($s))
		 {
		 $cmno=$row[0];
		 }
		 $cmno++;
		 $cdate=date("Y")."_".date("m")."_".date("d");
		 $s="insert into comment values($cmno,'$s1','$s2','$s3','$s4','$cdate')";
		 mysql_query($s);
		 echo"<b>Your comment recieved with the no $cmno";
		 ?>
		 </div></td>
          </tr>
        </table>
      </form></td>
    <td width="310">&nbsp;</td>
  </tr>
  <tr>
    <td height="41">&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td height="79">&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
</table>
<form name="form1" method="post" action="">
</form>
</body>
</html>
