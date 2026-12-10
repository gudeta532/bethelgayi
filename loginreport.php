<HTML>
<body bgcolor="#00FF00">
<br>
<h1>LOGIN REPORT DETAILS FROM DATABASE: </h1>
<br>
<?php
$db = mysql_connect("localhost", "root", "");
mysql_select_db("hu library",$db);
$result = mysql_query("SELECT * FROM login",$db);
echo '<center><table bgcolor="#ffooffoo" border="5">';
echo'<TR><TD bgcolor="pink"  width="60"><B>Usename</B><TD bgcolor="pink"  width="60"><B>Password</B><TD  bgcolor="pink" width="60"><B>firstname</B><TD bgcolor="pink"  width="60"><B>lastname</B><TD bgcolor="pink"  width="60"><B>usertype</B></TR>';
while ($myrow = mysql_fetch_array($result))
{
echo '<tr>';
echo '<td bgcolor="white" width="100">';
echo $myrow["Username"];
echo '</td>';
echo '<td bgcolor="white" width="120">';
echo $myrow["Password"];
echo '</td>';
echo '<td bgcolor="white" width="100">';
echo $myrow["firstname"];
echo '</td>';
echo '<td bgcolor="white" width="100">';
echo $myrow["lastname"];
echo '</td>';
echo '<td bgcolor="white" width="100">';
echo $myrow["usertype"];
echo '</td>';
echo"</tr>";
}
echo "</TABLE>";
echo"<center><a href='internalpage.html '><h1> </a></h1> ";
?><br><br><br><br><br><br><br>
<FORM><INPUT TYPE=button VALUE="GoBack" onclick=window.history.back()></FORM>
</body>
</HTML>

