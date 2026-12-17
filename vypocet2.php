<?php

require_once(str_replace('//', '/', dirname(__FILE__))."/sablona.inc.php");
require_once __DIR__ .'/util/include_allfiles.php';
require_once(str_replace('//', '/', dirname(__FILE__))."/util/valid.class.php");

Head(); 
?>

<h2>Výpočet opatření</h2>
<p>Vypočet zdrojových potřeb hrází podle specifických požadavků.</p>

<?php
$o = new Opatreni();
$IDOpatreniOld = 0;
$IDOpatreni = "";
$val = new Valid();
if(!$val->isDouble($_POST['vyska']) || !$val->isDouble($_POST['delka'])){
	echo "Zadané parametry výpočtu nejsou desetinné číslo. Problém může být např. použitím desetinné čárky místo desetinné tečky.";
	echo "<br>Výška".$_POST['vyska'].", šířka: ".$_POST['delka'];
	Foot();
	exit;
}
$blok_vlastnosti = "";
$blok_skalovany = "";
foreach($o->getSeznamMaxVyska($_POST['vyska']) as $v){
	$IDOpatreni = $v['IDOp'];
	if($IDOpatreni != $IDOpatreniOld){
		$vyska = ceil($_POST['vyska'] / $v['blok_vyska']);
		$sirka = ceil($_POST['delka'] / $v['blok_sirka']);
		$bloky = $vyska * $sirka;
		if($IDOpatreniOld != ""){
			echo "	<th>Zdrojové potřeby na blok</th>
					<th>Škálované potřeby na mobilní systém<br />
						<i>předpoklad souběžně probíhající stavby bloků</i></th>
				</tr>
				<tr>
					<td valign=\"top\">$blok_vlastnosti</td>
					<td valign=\"top\">$blok_skalovany</td>
				</tr>
			</table>";
			$blok_vlastnosti = "";
			$blok_skalovany = "";
		} 
		echo "<h3>".stripslashes($v['nazevOpatreni'])."</h3>
			<p>
				projektovaná výška hráze: ".($vyska * $v['blok_vyska'])." m, delka hráze: ".($sirka * $v['blok_sirka'])." m, <br />
				počet bloků: $bloky (šířka bloku: ".$v['blok_sirka']." m, výška bloku: ".$v['blok_vyska']." m) <br />
				<a href=\"dokumentace.php?idOpatreni=".$v['IDOp']."\">Dokumentace opatření</a>
			</p>
			<p><i>Odhadované zdroje</i>:</p>
			<table>
			<tr>";
		$IDOpatreniOld = $IDOpatreni;
	}
	$blok_vlastnosti .= stripslashes($v['vlastnost']).": ".$v['kvantifikace']." ".stripslashes($v['nazevJednotky'])."<br />";
	if($v["vlastnost"] == "Čas"){
		$blok_skalovany .= stripslashes($v['vlastnost']).": ".$v['kvantifikace']." ".stripslashes($v['nazevJednotky'])."<br />";	
	}else{
		$blok_skalovany .= stripslashes($v['vlastnost']).": ".($v['kvantifikace'] * $bloky)." ".stripslashes($v['nazevJednotky'])."<br />";
	}
}
//vypsat poslední mobilní systém, který mi zůstal nevypsaný po načtení všech potřebných údajů z databáze
echo "	<th>Zdrojové potřeby na blok</th>
					<th>Škálované potřeby na mobilní systém<br />
						<i>předpoklad souběžně probíhající stavby bloků</i></th>
				</tr>
				<tr>
					<td valign=\"top\">$blok_vlastnosti</td>
					<td valign=\"top\">$blok_skalovany</td>
				</tr>
			</table>";

Foot();
?>