<?php
$indianplayers=array("MS DHONi","SACHIN TENDULKAR","VIRAT KOHLI","RAVINDRA JADEJA","MOHAMMED SHAMI");
echo"<table border='1'>
<tr>
<th>SL NO</th>
<th>PLAYER NAME</th>
</tr>";
$i=1;
foreach($indianplayers as $player)
{
echo"<tr>
<td>$i</td>
<td>$player</td>
</tr>";
$i++;
}
echo"</table>";
?>
		
