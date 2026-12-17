<?php

require_once(str_replace('//', '/', dirname(__FILE__))."/sablona.inc.php");

Head(); 
?>

<h2>Výpočet opatření</h2>
<p>Vypočet zdrojových potřeb hrází podle specifických požadvků.</p>

<form method="post" action="vypocet2.php">
<table>
	<tr>
		<th colspan="2">Vlastnosti hráze</th>
	</tr>
	<tr>
		<td>délka hráze:</td>
		<td><input type="text" name="delka" size="10"> [m] </td>
	</tr>
	<tr>
		<td>výška hráze:</td>
		<td><input type="text" name="vyska" size="10"> [m] např. 1.5 </td>
	</tr>
</table>
<input type="submit" value="OK">
</form>
<?php
Foot();
?>