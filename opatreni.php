<?php

require_once __DIR__ ."/sablona.inc.php";
require_once __DIR__ .'/util/include_allfiles.php';

Head(); 
?>

<h2>Opatření</h2>
<p>seznam v současnosti evidovaných opatření s jejich technickými parametry.</p>

<p>Pozn.: Stavebním blokem se rozumí výpočetní jednotka nikoliv konstrukční jednotka. Např. konstrukční jednotka je pytel s pískem, výpočetní 
	jednotka je blok 1x1 m složený z pytlů s pískem. Úkolem stavebního bloku je umožnit aproximaci zdrojových potřeb pro konstrukci hrází.</p>
<?php
$o = new Opatreni();
$IDopatreniOld = "";
$IDopatreni = "";
foreach($o->getSeznam() as $v){
    $IDopatreni = $v['IDOp'];
    if($IDopatreni != $IDopatreniOld){
        if($IDopatreniOld != "") echo "</ul>";
        echo "<h3>".stripcslashes($v['nazevOpatreni'])."</h3>
            <p>
                <a href=\"dokumentace.php?idOpatreni=".$v['IDOp']."\">Dokumentace opatření</a><br />
		<i>Stavební blok</i>:
            </p>
            <ul>
                <li>šířka: ".$v['blok_sirka']." m</li>
                <li>výška: ".$v['blok_vyska']." m</li>
		<li>maximální výška hráze: ".$v['max_vyska']."</li>
            </ul>
            <p><i>Potřebné zdroje</i> (na jeden stavební blok):</p>
            <ul>";
	$IDopatreniOld = $IDopatreni;
    }
    echo "\n<li>".stripslashes($v['vlastnost']).": ".$v['kvantifikace']." ".stripslashes($v['nazevJednotky'])."</li>";
}
echo "</ul>";
Foot();
?>