<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<title>Untitled Document</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>

<body>
<?php include("p1.php"); ?>
<table width="1060" border="0" cellpadding="0" cellspacing="0">
  <!--DWLayoutTable-->
  <tr>
    <td width="130" height="13"></td>
    <td width="708"></td>
    <td width="222"></td>
  </tr>
  <tr>
    <td height="366"></td>
    <td valign="top"><div align="center"><strong>ORGANIZATION REGISTRATION </strong>
        <form action="orgreg2.php" method="post" enctype="multipart/form-data" name="form1">
         <?php
		 $s1=$_POST["t1"];
		 $s2=$_POST["t2"];
		 $s3=$_POST["t3"];
		 $s4=$_POST["t4"];
		 $s5=$_POST["t5"];
		 $s6=$_POST["t6"]; 
		 $s7=$_POST["t7"];
	     $s8=$_POST["t8"];
		 $s9=$_POST["t9"];
		 ?>
		  <table width="686" height="362" border="1">
            <tr>
              <td>Org Name </td>
              <td><?php
			echo $s1;
			?>&nbsp;</td>
              <td>Owner Name</td>
              <td><?php
			echo $s2;
			?>&nbsp;</td>
            </tr>
            <tr>
              <td>Place</td>
              <td><?php
			echo $s3;
			?>&nbsp;</td>
              <td>Pin</td>
              <td><?php
			echo $s4;
			?>&nbsp;</td>
            </tr>
            <tr>
              <td>Phone</td>
              <td><?php
			echo $s5;
			?>&nbsp;</td>
              <td>Org type </td>
              <td><?php
			echo $s6;
			?>&nbsp;</td>
            </tr>
            <tr>
              <td>Upload proof</td>
              <td>Selected</td>
              <td>Email</td>
              <td><?php
			echo $s7;
			?>&nbsp;</td>
            </tr>
            <tr>
              <td>Taluk</td>
              <td><?php
			echo $s8;
			?>&nbsp;</td>
              <td colspan="2"><?php
			  include("connection.php");
			  
			    $orgid="O100";
	  $s=mysql_query("select * from organization order by orgid desc");
	  if($row=mysql_fetch_array($s))
	  {
	  $orgid=$row[0];
	  }
	  $orgid++;
	  $filename=$_FILES["file"]["name"];
		
		$x=explode(".",$filename);
		$n=count($x);
		$n--;
		$ext=$x[$n];
		$filename="$orgid.$ext";
			 
	 
	  move_uploaded_file($_FILES["file"]["tmp_name"],"./orgproof/$filename");
	  $regdate=date("y")."_".date("m")."-".date("d");
	  $s="insert into organization values('$orgid','$s1','$s2','$s3','$s4','$s5','$s6','$filename','$s7','$s8','$s9','$regdate')";
	  mysql_query($s);
	 
	  echo"Your Registration success..The ORGID is $orgid";
	
			  ?>&nbsp;</td>
            </tr>
          </table>
        </form>
    </div></td>
    <td></td>
  </tr>
  <tr>
    <td height="132"></td>
    <td>&nbsp;</td>
    <td></td>
  </tr>
</table>
</body>
</html>
