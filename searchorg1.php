<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<title>Untitled Document</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>

<body>
<?php include("p1.php"); ?>
<table width="1218" border="0" cellpadding="0" cellspacing="0">
  <!--DWLayoutTable-->
  <tr>
    <td width="208" height="15"></td>
    <td width="761"></td>
    <td width="249"></td>
  </tr>
  <tr>
    <td height="84"></td>
    <td valign="top"><p><strong>Organization Details</strong></p>      <form name="form1" method="post" action="searchorg2.php">
     <?php
	 include("connection.php");
	 $s=mysql_query("select distinct(orgtype) from organization where orgid in(select orgid from orgapproval)");
	 if(mysql_num_rows($s)==0)
	   echo "<b><font color='red'>No Approved organizations";
	   else
	   {
	 
	 
	 ?>   <table width="518" border="1">
          <tr>
            <td>Select Organization Type </td>
            <td><select name="c1" id="c1">
			<?php
			while($row=mysql_fetch_array($s))
			{
			echo "<option>$row[0]</option>";
			}
			
			
			?>
            </select></td>
            <td><input type="submit" name="Submit" value="View==&gt;&gt;"></td>
          </tr>
        </table><?php }?>
      </form></td>
    <td></td>
  </tr>
  <tr>
    <td height="291"></td>
    <td>&nbsp;</td>
    <td></td>
  </tr>
</table>
</body>
</html>
