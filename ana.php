<html >
<head>
<title>Insert user form details</title>
</head>
<body>
<?php
$borrow_id =$_POST['borrow_id'];
$borrow_date=$_POST['borrow_date'];
$due_date=$_POST['due_date'];
$return_date=$_POST['return_date'];
$fine_date=$_POST['fine_date'];


if(!$borrow_id || !$borrow_date || !$due_date || !$return_date || !$fine_date)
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
$query="insert into usert  values('".$borrow_id."','".$borrow_date."','".$due_date."','".$return_date."','".$fine_date."')";
$result=mysql_query($query);
if($result)
{
echo mysql_affected_rows().'user is inserted into the database.';
}
else
{
echo 'The user is not inserted in to database';
}
?>
<FORM><INPUT TYPE=button VALUE="Go Back" onclick=window.history.back()></FORM>
</body>
</html>
