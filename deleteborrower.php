<html>
<head>
<title> Delete borrower Form</title>
</head>
<body bgcolor="white">
<h1> Delete borrower details</h1>
<?php
$searchtype=$_POST['searchtype'];
$searchterm=$_POST['searchterm'];
$searchterm=trim($searchterm);
if(!$searchtype || !$searchterm)
{
	echo'Please enter the search details.';
	exit;
}
@ $db= mysql_pconnect('localhost','root','');
if(!$db)
{
	echo'Error';
	exit;
}
mysql_select_db('hu library');
$query="deleteborrower from borrower where ".$searchtype." = '".$searchterm."'";
$result=mysql_query($query);
if($result)
{
echo mysql_affected_rows().'record(s) Deleted';
}
else
{
echo 'No record deleted';
}
?>
<FORM><INPUT TYPE=button VALUE="Go Back" onclick=window.history.back()></FORM>
</body>
</html>