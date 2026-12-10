<?php
session_start();
$con=mysql_connect("localhost","root","");
if(!$con){
die("error:".mysql_error());}
$db=mysql_select_db("hu library",$con);
if(!$db){
die("error:".mysql_error());
}
$query="select * from clerk";
$result=mysql_query($query,$con);
while($row=mysql_fetch_array($result)){
if($_POST['user']==$row['Username'] && $_POST['pass']==$row['Password'])
{$i=$i+1;
session_register("Username");
}}
mysql_close($con);
if($i>=1)
header("location:clerklogin page.html");
//<a href=".html" target="library"> Click here </a>
else
//echo "Wow you made an error, please try again!";
header("location:clerklogin page.html");
//<a href="page1.html" target="tg" >
?>