<?php
   $Username=$_POST['uname'];
   $Password=$_POST['passwd1'];
   
if(strlen($Username) && strlen($Password))
{
 	$connect=mysql_connect("localhost","root","");
	mysql_select_db("hu library",$connect);
	
	$query=mysql_query("SELECT * FROM internal user login  WHERE Username='".$Username."' AND Password='".$Password."'"); 
	$x=0;
	    while($row=mysql_fetch_array($query))
	{
		if($Username==$row['Username'] && $Password==$row['Password'])
		{
			?>
            <script type="text/javascript">
			 location.href = "internalpage.html";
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
