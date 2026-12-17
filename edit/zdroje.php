<?php
require_once __DIR__ ."/ruzne.inc.php";
require_once __DIR__ .'/../util/include_allfiles.php';

global $max_items_page;

Head();
//zpracování vstupních parametrů stránky
if(!isset($_GET['str']) || $_GET['str'] == ""){ $str = 1; } else { $str = filter_var($_GET['str'], FILTER_SANITIZE_NUMBER_INT); }
$str_aktual = $str;
//příprava rozčleňování dat po stránkách
$vlastnosti = new Vlastnosti();
$paginator = Paginator($vlastnosti->getPages(), $str_aktual, "zdroje.php");
?>
<h2>Zdroje</h2>
<p>zde můžete vyplnit jednotlivé druhy omezení lidé, písek, ...</p>
<p><div onclick="hraz.zdroje.poKliknuti('0', 'new')" class="hide">[Nová jednotka]</div></p>
<p><?php echo $paginator; ?></p>
<table>
    <tr>
        <th>zdroj</th>
	<th>jednotka</th>
	<td>&nbsp</td>
    </tr>
    <tbody>
    <?php
    $stranka = ($str == 1) ? 0 : (($str - 1) * $max_items_page);
    foreach($vlastnosti->getRows($stranka) as $v){
        echo "<tr class=\"zdroje".$v['IDVlastnosti']."\">
            <td>".stripslashes($v['vlastnost'])."</td>
            <td>".stripslashes($v['nazev'])."</td>
            <td>
                <span class=hide onclick=\"hraz.zdroje.poKliknuti('".$v['IDVlastnosti']."', 'edit')\">[editace]</span>
		<span class=hide onclick=\"hraz.zdroje.Vymaz('Opravdu chcete smazet jednotku?', '".$v['IDVlastnosti']."')\">[smazat]</span>
            </td>
            </tr>";
    }
?>
    </tbody>
</table>
<p><?php echo $paginator; ?></p>

<p><div id="edit" class="collapsed">
<form name=editace method=post>
    <input type=hidden name="IDVlastnosti" id="IDVlastnosti">
    <p><table>
    <tr>
	<th id="thlavicka" colspan="2"><span id="vlastnost_hlavicka">Editovat zdroj</span></th>
    </tr>
    <tr>
	<td>Název zdroje:</td>
	<td><input type=text name="vlastnost" size=40 id="vlastnost"></td>
    </tr>
    <tr>
	<td>Jednotka:</td>
	<td>
            <select name="IDJednotka" id="IDJednotka">
                <?php
                $j = new Jednotky();
		foreach($j->getAllRows() as $v) echo "\n<option value=".$v['IDJednotka'].">".$v['nazev']."</option>";
		?>
		</select>
	</td>
    </tr>
    </table>
    <input type=button value=OK onClick="hraz.zdroje.poEditaci()" name="zdroj_send" id="zdroj_send">
</form>
</div></p>
<p><div id=chyba></div></p>

<?php
Foot();
?>