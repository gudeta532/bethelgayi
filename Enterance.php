<html>
<body bgcolor="#5f6760" text="white">
<?php
$FirstName=$_POST['FirstName'];
$Newpassword=$_POST['Newpassword'];
if($FirstName && $Newpassword)
{
 	$connect=mysql_connect("localhost","root","");
	mysql_select_db("hu library",$connect);
	
	$q=mysql_query("SELECT * FROM signup WHERE FirstName='$FirstName'"); 
	
	while($row=mysql_fetch_array($q))
	{
		if($FirstName==$row['FirstName'] && $Newpassword==$row['Newpassword'])
		{
			include("finalpgt.html");
		}
		
		else
		{
          echo "please reenter your username or password!";
	
		
		}	
		
	}  
}
?>
</body>
</html>