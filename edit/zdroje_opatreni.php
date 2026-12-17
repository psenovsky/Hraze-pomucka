<?php
require_once __DIR__ ."/ruzne.inc.php";
require_once __DIR__ .'/../util/include_allfiles.php';

Head();
//zpracování vstupních parametrů stránky
$IDOpatreni = filter_var($_GET['IDOpatreni'], FILTER_SANITIZE_NUMBER_INT);
//příprava rozčleňování dat po stránkách
$ov = new OpatreniVlastnosti();
$opatreni = new Opatreni();
$opatreni->get($IDOpatreni);
?>

<h2>Zdroje realizovaného opatření (<?php echo $opatreni->nazev; ?>)</h2>
<p>kvantifikace potřeb zdrojů na stavední jednotku opatření</p>
<p><div onclick="hraz.opatrenivlastnosti.poKliknuti('<?php $opatreni->IDOpatreni; ?>', '0', 'new')" class="hide">[Nový zdroj]</div></p>
<table>
    <tr>
        <th>zdroj</th>
        <th>množství</th>
	<td>&nbsp</td>
    </tr>
    <tbody>
    <?php
    foreach($ov->getRowsOpatreni($IDOpatreni) as $v){
        echo "<tr class=\"ov".$v['IDOpatreni']."-".$v['IDV']."\">
            <td>".stripslashes($v['vlastnost'])."</td>
            <td>".$v['kvantifikace']." ".stripslashes($v['nazev'])."</td>
            <td>
                <span class=hide onclick=\"hraz.opatrenivlastnosti.poKliknuti('$IDOpatreni', '".$v['IDV']."', 'edit')\">[editace]</span>
                <span class=hide onclick=\"hraz.opatrenivlastnosti.Vymaz('Opravdu chcete smazet zdroj?', '$IDOpatreni', '".$v['IDV']."')\">[smazat]</span>
            </td>
            </tr>";
    }
?>
    </tbody>
</table>

<p><div id="edit" class="collapsed">
<form name=editace method=post>
    <input type=hidden name=IDOpatreni value="<?php echo $IDOpatreni; ?>" id="IDOpatreni">
    <input type=hidden name=IDVlastnostiOld id="IDVlastnostiOld">
<p><table>
<tr>
    <th id="thlavicka" colspan="2"><span id="ov_hlavicka">Editovat zdroje</span></th>
</tr>
<tr>
    <td>Název zdroje:</td>
    <td>
        <select name=IDVlastnosti id="IDVlastnosti">
            <?php
            $v = new Vlastnosti();
            foreach($v->getAllRows() as $v) echo "\n<option value=".$v['IDVlastnosti'].">".$v['vlastnost']."</option>";
            ?>
	</select>
    </td>
</tr>
<tr>
    <td>množství na jednotku:</td>
    <td>
        <input type=text name=kvantifikace size="10" id="kvantifikace"> [<span id="jednotka"></span>]
    </td>
</tr>
</table>
<input type=button value=OK onClick="hraz.opatrenivlastnosti.poEditaci()" name="ov_send" id="ov_send">
</form>
</div></p>
<?php
Foot();
?>