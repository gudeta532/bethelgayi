
<html>
<head>
<title>accout</title>
</head>
<body bgcolor="white">
<?php
$Username=$_POST['Username'];
$Password=$_POST['Password'];
$firstname=$_POST['firstname'];
$lastname=$_POST['lastname'];
$usertype=$_POST['usertype'];



if(!$Username ||!$Password ||!$firstname ||!$lastname ||!$usertype)
{
echo 'you have not entered user details';
exit;
}
$username = 'root';
$password = '';
$hostname = 'localhost'; 
//connection to the database
$dbhandle = mysql_connect($hostname, $username, $password);
$selected = mysql_select_db("hu library",$dbhandle);
$query="insert into login values('".$Username."','".$Password."','".$firstname."','".$lastname."','".$usertype."')";
$result=mysql_query($query);
if($result)
{
echo mysql_affected_rows().'the account is successfully created.';
}
else
{
echo 'The account is not successfully created';
}
?>

</body>
</html>
