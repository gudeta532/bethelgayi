<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>
<html>
</head>
<html>
<style type="text/css">
<!--
body
{
background-image: url(../back.jpg);
}
-->
</style>
<body>
<div id="header">
<img src="u30128927[1].jpg" alt="welcome"/>
</div>
<div id="footer">
</div>
<table background="back.jpg">
<tr>
<td>
<body>
<?php
$Yourname=$_POST['Yourname'];
$E_mail=$_POST['E_mail'];
$Yourcomment=$_POST['Yourcomment'];
if(!$Yourname||!$E_mail ||!$Yourcomment)
{
echo 'you have not entered Information details';
exit;
}
$username = 'root';
$password = '';
$hostname = 'localhost'; 
//connection to the database
$dbhandle = mysql_connect($hostname, $username, $password);
$selected = mysql_select_db('hu,$dbhandle');
$query="insert into feedback values('".$Yourname."','".$E_mail."',.$Yourcomment."')";
$result=mysql_query($query);
if($result)
{
echo mysql_affected_rows().'Your Feedback is successfull!.';
}
else
{
echo 'Your Feedback is not inserted into the database';
}
	
?>
</body>
</HTML>