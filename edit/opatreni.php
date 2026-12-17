<?php
require_once __DIR__ ."/ruzne.inc.php";
require_once __DIR__ .'/../util/include_allfiles.php';

global $max_items_page;

Head();
?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/jodit@latest/es2021/jodit.fat.min.css" />
<script src="https://cdn.jsdelivr.net/npm/jodit@latest/es2021/jodit.fat.min.js"></script>
<?php
//zpracování vstupních parametrů stránky
if(!isset($_GET['str']) || $_GET['str'] == ""){ $str = 1; } else { $str = filter_var($_GET['str'], FILTER_SANITIZE_NUMBER_INT); }
$str_aktual = $str;
//příprava rozčleňování dat po stránkách
$opatreni = new Opatreni();
$paginator = Paginator($opatreni->getPages(), $str_aktual, "opatreni.php");
?>

<h2>Opatření</h2>
<p>opatřeními se rozumí dočasná ochranná protipovodňová opatření jako jsou například hráze z pytlů s pískem apod.</p>
<p>Při nastavování velikosti stavebního bloku dávejte pozor na filozofii práce systému. Budoucí hráz bude sestavena z těchto bloků.
    Pokud tedy výšku bloku nastavím např. na 1 m je přípustná výška hráze při výpočtu 1, 2, 3 m, ... atd. Při návrhu velikosti
    bloku je proto potřeba brát v úvahu budoucí konstrukci hráze a zároveň také fakt, že k bloku o této velikosti jsou vztaženy
    také k jenotlivým zdrojům, které budou potřeba pro konstrukci hráze.</p>
<p><div onclick="hraz.opatreni.poKliknuti('0', 'new')" class="hide">[Nové opatření]</div></p>
<p><?php echo $paginator; ?></p>
<table>
    <tr>
	<th>Opatření</th>
        <th>blok výška [m]</th>
        <th>blok šířka [m]</th>
        <th>max. výška hráze [m]</th>
        <td>&nbsp</td>
    </tr>
    <tbody>
    <?php
    $stranka = ($str == 1) ? 0 : (($str - 1) * $max_items_page);
    foreach($opatreni->getRows($stranka) as $v){
  	echo "<tr class=\"opatreni".$v['IDOpatreni']."\">
            <td><a href=\"zdroje_opatreni.php?IDOpatreni=".$v['IDOpatreni']."\">".stripslashes($v["nazev"])."</a></td>
            <td>".$v["blok_vyska"]."</td>
            <td>".$v["blok_sirka"]."</td>
            <td>".$v["max_vyska"]."</td>
            <td>
                <span class=hide onclick=\"hraz.opatreni.poKliknuti('".$v['IDOpatreni']."', 'edit')\">[editace]</span>
                <span class=hide onclick=\"hraz.opatreni.Vymaz('Opravdu chcete smazet opatření?', '".$v['IDOpatreni']."')\">[smazat]</span>
            </td>
            </tr>";
    }
?>
    </tbody>
</table>
<p><?php echo $paginator; ?></p>

<p><div id="edit" class="collapsed">
<form name=editace method=post>
    <input type=hidden name=IDOpatreni id="IDOpatreni">
    <p><table>
        <tr>
            <th id="thlavicka" colspan="2"><span id="opatreni_hlavicka">Editovat opatření</span></th>
        </tr>
        <tr>
            <td>Název opatření:</td>
            <td><input type=text name=nazev size=40 id="nazev"></td>
        </tr>
        <tr>
            <td>Stavební blok šířka:</td>
            <td><input type=text name="blok_sirka" size=10 id="blok_sirka"> [m] (např. 1.5)</td>
        </tr>
        <tr>
            <td>Stavební blok výška:</td>
            <td><input type=text name="blok_vyska" size=10 id="blok_vyska"> [m] (např. 1.5)</td>
        </tr>
        <tr>
            <td>max. výška hráze:</td>
            <td><input type=text name="max_vyska" size=10 id="max_vyska"> [m] (např. 4.5)</td>
        </tr>
        <tr>
            <td valign=top>Popis opatření:</td>
            <td>
		<textarea name="popis" id="popis"></textarea><br />
		<script>
          const editor = Jodit.make('#popis', {
              buttons: ['bold', 'italic', 'underline', '|', 'ul', 'ol']
          });
        </script>
		<b>Věnujte prosím pozornost autorským právům zadávaných údajů!</b>
            </td>
        </tr>
    </table>
    <input type=button value=OK onClick="hraz.opatreni.poEditaci()" name="opatreni_send" id="opatreni_send">
</form>
<?php
Foot();
?>
