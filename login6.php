<?php
  $UserName=$_POST['uname'];
   $Password=$_POST['passwd1'];
   
if(strlen($UserName) && strlen($Password))
{
 	$connect=mysql_connect("localhost","root","");
	mysql_select_db("hu library ",$connect);
	
	$query=mysql_query("SELECT * FROM login WHERE UserName='".$UserName."' AND Password='".$Password."'"); 
	$x=0;
	    while($row=mysql_fetch_array($query))
	{
		if($UserName==$row['UserName'] && $Password==$row['Password'])
		{
			?>
            <script type="text/javascript">
			include['userpage.html'];
			 //location.href = "userpage.html";
            </script>
            <?php
			$x=1;
		}		

	} 
	if($x==0)
	echo'<script type="text/javascript"> alert("UserName and Password Incorrect try again!"); location.href="mainpage.html";</script>'; 
}

?>	
</body>
</html>
