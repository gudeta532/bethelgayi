<html >
<head>
<title>Borrower form details</title>
</head>
<body>
<?php
$Borrow_ID =$_POST['Borrow_ID'];
$Borrow_Date=$_POST['Borrow_Date'];
$Return_Date=$_POST['Return_Date'];
$Due_Date=$_POST['Due_Date'];
$Fine=$_POST['Fine'];


if(!$Borrow_ID || !$Borrow_Date ||!$Return_Date || !$Due_Date ||  !$Fine)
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
$query="insert into borrower  values('".$Borrow_ID."','".$Borrow_Date."','".$Return_Date."','".$Due_Date."','".$Fine."')";
$result=mysql_query($query);
if($result)
{
echo mysql_affected_rows().'borrower inserted into the database.';
}
else
{
echo 'The borrow is not inserted the database';
}
?>
<FORM><INPUT TYPE=button VALUE="Go Back" onclick=window.history.back()></FORM>
</body>
</html>
