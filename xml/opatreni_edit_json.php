<?php
require_once __DIR__ .'/../util/include_allfiles.php';

try {
	$opatreni = new Opatreni();
	$opatreni->get($_GET['IDOpatreni']);
} catch (Exception $e) { 
	echo "Neznámé opatření!"; 
	exit;
}

header('Content-Type: application/json');
$vysledek = array(
    'stav' => 'OK',
    'IDOpatreni' => $opatreni->IDOpatreni,
    'nazev' => $opatreni->nazev,
    'blok_sirka' => $opatreni->blok_sirka,
    'blok_vyska' => $opatreni->blok_vyska,
    'max_vyska' => $opatreni->max_vyska,
    'popis' => $opatreni->popis);
echo json_encode($vysledek);
?>