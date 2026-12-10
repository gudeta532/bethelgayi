<HTML>
<body bgcolor="silver">
<br>
<h1>BORROWER REPORT DETAILS FROM DATABSE: </h1>
<br>
<?php
$db = mysql_connect("localhost", "root", "");
mysql_select_db("hu library",$db);
$result = mysql_query("SELECT * FROM borrower",$db);
echo '<center><table bgcolor="#ffooffoo" border="5">';
echo'<TR><TD bgcolor="pink"  width="60"><B>Borrow_ID</B><TD bgcolor="pink"  width="60"><B>Borrow_Date</B><TD bgcolor="pink"  width="60"><B>Return_Date</B><TD  bgcolor="pink" width="60"><B>Due_Date</B><TD bgcolor="pink"  width="60"><B>Fine</B></TR>';
while ($myrow = mysql_fetch_array($result))
{
echo '<tr>';
echo '<td bgcolor="white" width="75">';
echo $myrow["Borrow_ID"];
echo '</td>';
echo '<td bgcolor="white" width="75">';
echo $myrow["Borrow_Date"];
echo '</td>';
echo '<td bgcolor="white"width="75">';
echo $myrow["Return_Date"];
echo '</td>';
echo '<td bgcolor="white" width="75">';
echo $myrow["Due_Date"];
echo '</td>';

echo '<td bgcolor="white"width="75">';
echo $myrow["Fine"];
echo '</td>';

echo"</tr>";
}
echo "</TABLE>";
echo"<center><a href='finalpgt.html '><h1> </a></h1> ";

?><br><br><br><br><br><br>
<FORM><INPUT TYPE=button VALUE="Goback" onclick=window.history.back()></FORM>
</body>
</HTML>

