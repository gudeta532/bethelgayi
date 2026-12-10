
<html>
<head>
<title>Book Details</title>
</head>
<body bgcolor="white">
<?php
$user_id=$_POST['user_id'];
$usertype=$_POST['usertype'];
$Dormnumber=$_POST['Dormnumber'];
$FirstName=$_POST['FirstName'];
$LastName=$_POST['LastName'];
$Department=$_POST['Department'];
$Sex=$_POST['Sex'];
$bookcode=$_POST['bookcode'];
$booktitle=$_POST['booktitle'];
$author=$_POST['author'];
$edition=$_POST['edition'];
$price=$_POST['price'];

if(!$user_id || !$usertype || !$Dormnumber || !$FirstName ||!$LastName ||!$Department || !$Sex || !$bookcode || !$booktitle || !$author || !$edition|| !$price)
{
echo 'you have not entered search details';
exit;
}
$username = 'root';
$password = '';
$hostname = 'localhost'; 
//connection to the database
$dbhandle = mysql_connect($hostname, $username, $password);
$selected = mysql_select_db("hu library",$dbhandle);
$query="insert into userbookregistration values('".$user_id."','".$usertype."','".$Dormnumber."','".$FirstName."','".$LastName."','".$Department."','".$Sex."','".$bookcode."','".$booktitle."','".$author."','".$edition."','".$price."')";
$result=mysql_query($query);
if($result)
{
echo mysql_affected_rows().'user and book are inserted into the database.';
}
else
{
echo 'The user and book are not inserted to the database';
}
?><br>


</body>
</html>
