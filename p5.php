<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<title>Untitled Document</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>

<style>
body,
.bg
{
background-image:url("./back/covid2.jpg");
background-repeat:no-repeat;
background-size:100%;
color: black;
background-position:fit;
}
</style>


<style type="text/css">

input[type=text],input[type=password]{
border-radius: 7px;
padding:7px;
background-color:;
color:#000000;



}
input[type=submit],input[type=reset]{
padding:10px;
background-color:#666666;
font-size: 14px;
margin: 10px;
width:auto;
border-radius:20px;
border: 1px solid #ff7101;
color:#FFFFFF;

}

textarea {
	
	border: 3px solid #cccccc;
	padding: 5px;
	font-family: Tahoma, sans-serif;
	background-image: url(bg.gif);
	background-position: bottom right;
	background-repeat: no-repeat;
	border-radius: 8px;
	background-color:#666666;
	color:#FFFFFF;
}

select {
	
	border: 3px solid #cccccc;
	padding: 5px;
	font-family: Tahoma, sans-serif;
	background-image: url(bg.gif);
	background-position: bottom right;
	background-repeat: no-repeat;
	border-radius: 8px;
	background-color:#666666;
	color:#FFFFFF;
}
</style>
<script  language="javascript">

function numbers(event)
{

var charCode=event.keyCode;
if(charCode>31&&(charCode<48||charCode>57))
return false;

}
function alphabets(event)
{

var charCode=event.keyCode;
if((charCode>=65&&charCode<=90)||(charCode>=97&&charCode<=122)||charCode==32)
return true;
else
return false;
}

function email(event)
{
var charCode=event.keyCode;
if((charCode>=65&&charCode<=90)||(charCode==32))
return false;
else
return true;
}



function numbers(event)
{

var charCode=event.keyCode;
if(charCode>31&&(charCode<48||charCode>57))
{
	if(charCode==46)
				return true;
	else			
				return false;

}
}




</script>



<body>

<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <!--DWLayoutTable-->
  <tr>
    <td width="100%" height="239" valign="top"><img src="back/head.jpg" width="100%" height="239"></td>
  <td width="4">&nbsp;</td>
  </tr>
  <tr bgcolor="#66CCFF">
    <td height="22" colspan="2" valign="top"><?php //include("homemenu1.htm"); ?>      <a href="staffprocess.php">&nbsp;</a><a href="patientprocess.php">Back</a> Welcome to Patient Process </td>
  </tr>
</table>
</body>
</html>
