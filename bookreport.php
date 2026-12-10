<HTML>
<body bgcolor="#00FF00">
<br>
<h1>REPORT BOOK DETAILS FROM DATABASE: </h1>
<br>
<?php
$db = mysql_connect("localhost", "root", "");
mysql_select_db("hu library",$db);
$result = mysql_query("SELECT * FROM book",$db);
echo '<center><table bgcolor="#ffooffoo" border="9">';
echo'<TR><TD bgcolor="pink"  width="60"><B>bookcode</B><TD bgcolor="pink"  width="60"><B>booktitle</B><TD bgcolor="pink"  width="60"><B>author</B><TD  bgcolor="pink" width="60"><B>edition</B><TD bgcolor="pink"  width="60"><B>price</B></TR>';
while ($myrow = mysql_fetch_array($result))
{
echo '<tr>';
echo '<td bgcolor="white" width="100">';
echo $myrow["bookcode"];
echo '</td>';
echo '<td bgcolor="white" width="100">';
echo $myrow["booktitle"];
echo '</td>';
echo '<td bgcolor="white" width="100">';
echo $myrow["author"];
echo '</td>';
echo '<td bgcolor="white"width="100">';
echo $myrow["edition"];
echo '</td>';
echo '<td bgcolor="white" width="120">';
echo $myrow["price"];

echo '</td>';
echo"</tr>";
}
echo "</TABLE>";
echo"<center><a href='sourcecode2.html'><h1> </a></h1> ";

?><br><br><br><br><br><br>
<FORM><INPUT TYPE=button VALUE="GoBack" onclick=window.history.back()></FORM>
</body>
</HTML>

