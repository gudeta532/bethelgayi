
	<?php
   $Username=$_POST['uname'];
   $Password=$_POST['passwd1'];
   $usertype=$_POST['usertype'];
if(strlen($Username) && strlen($Password) && strlen($usertype))
{
 	$connect=mysql_connect("localhost","root","");
	mysql_select_db("hu library",$connect);
	
	$query=mysql_query("SELECT * FROM login  WHERE Username='".$Username."' AND Password='".$Password."'"); 
	$x=0;
	    while($row=mysql_fetch_array($query))
	{
		if($Username==$row['Username'] && $Password==$row['Password'] && $usertype=='External user')
		{
			?>
            <script type="text/javascript">
			 location.href = "userpage.html";
            </script>
            <?php
			$x=1;
		}	
        else if($Username==$row['Username'] && $Password==$row['Password'] && $usertype=='Internal user')		
       {
			?>
            <script type="text/javascript">
			 location.href = "internalpage.html";
            </script>
            <?php
			$x=1;
		}
       else if($Username==$row['Username'] && $Password==$row['Password'] && $usertype=='Adminstrator')		
       {
			?>
            <script type="text/javascript">
			 location.href = "adminstrator.html";
            </script>
            <?php
			$x=1;
		}			
	} 
	if($x==0)
	echo'<script type="text/javascript"> alert("UserName and Password Incorrect try again!"); location.href="homepage.html";</script>'; 
}

?>	
</body>
</html>
