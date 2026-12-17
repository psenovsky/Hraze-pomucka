<?php
require_once __DIR__ .'/../util/include_allfiles.php';

try {
	$v = new OpatreniVlastnosti();
	$v->get($_GET['IDOpatreni'], $_GET['IDVlastnosti']);
} catch (Exception $e) { 
	echo "\nNeznámá jednotka!"; 
	exit;
}

header('Content-Type: application/json');
$vysledek = array(
    'stav' => 'OK',
    'IDOpatreni' => $v->IDOpatreni,
    'IDVlastnosti' => $v->IDVlastnosti,
    'kvantifikace' => $v->kvantifikace,
    'vlastnost' => $v->vlastnost,
    'nazev' => $v->nazev);
echo json_encode($vysledek);
?>