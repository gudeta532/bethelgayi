
<html>
<head>
<title>Book Details</title>
</head>
<body bgcolor="white">
<?php
$bookcode=$_POST['bookcode'];
$booktitle=$_POST['booktitle'];
$author=$_POST['author'];
$edition=$_POST['edition'];
$price=$_POST['price'];

if(!$bookcode || !$booktitle || !$author || !$edition|| !$price)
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
$query="insert into book values('".$bookcode."','".$booktitle."','".$author."','".$edition."','".$price."')";
$result=mysql_query($query);
if($result)
{
echo mysql_affected_rows().'book inserted into the database.';
}
else
{
echo 'The book is already exist';
}
?><br>


</body>
</html>
