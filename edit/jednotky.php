<?php
require_once __DIR__ ."/ruzne.inc.php";
require_once __DIR__ .'/../util/include_allfiles.php';

global $max_items_page;

Head();
//zpracování vstupních parametrů stránky
if(!isset($_GET['str']) || $_GET['str'] == ""){ $str = 1; }else{ $str = filter_var($_GET['str'], FILTER_SANITIZE_NUMBER_INT); }
if(!isset($_GET['str_aktual']) || $_GET['str_aktual'] == ""){ $str_aktual = 1; }else{ $str_aktual = filter_var($_GET['str_aktual'], FILTER_SANITIZE_NUMBER_INT);; }
//příprava rozčleňování dat po stránkách
$jednotky = new Jednotky();
$paginator = Paginator($jednotky->getPages(), $str_aktual, "opatreni.php");
?>
<h2>Jednotky</h2>
<p>jednotky jako jsou kusy, tuny, ...</p>
<p><div onclick="hraz.jednotky.poKliknuti('0', 'new')" class="hide">[Nová jednotka]</div></p>
<p><?php echo $paginator; ?></p>
<table>
    <tr>
	<th>jednotka</th>
	<td>&nbsp</td>
    </tr>
    <tbody>
    <?php
    $stranka = ($str_aktual == 1) ? 0 : ($str_aktual * $max_items_page) - 1;
    foreach($jednotky->getRows($stranka) as $v){
        echo "<tr class=\"jednotky".$v['IDJednotka']."\">
            <td>".stripslashes($v['nazev'])."</td>
            <td>
		<span class=hide onclick=\"hraz.jednotky.poKliknuti('".$v['IDJednotka']."', 'edit')\">[editace]</span>
		<span class=hide onclick=\"hraz.jednotky.Vymaz('Opravdu chcete smazet jednotku?', '".$v['IDJednotka']."')\">[smazat]</span>
            </td>
	</tr>";
    }
?>
    </tbody>
</table>
<p><?php echo $paginator; ?></p>

<p><div id="edit" class="collapsed">
<form name=editace method=post>
    <input type=hidden name="IDJednotky" id="IDJednotky">
    <p><table>
        <tr>
            <th id="thlavicka" colspan="2"><span id="jednotka_hlavicka">Editovat jednotky</span></th>
        </tr>
        <tr>
            <td>Název jednotky:</td>
            <td><input type=text name=nazevJednotky size=40 id="nazevJednotky"> např. ks, t, apod.</td>
        </tr>
    </table>
    <input type=button value=OK onClick="hraz.jednotky.poEditaci()" name="jednotka_send" id="jednotka_send">
</form>
</div></p>

<?php
Foot();
?>