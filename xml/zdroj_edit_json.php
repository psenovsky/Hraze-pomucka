<?php
require_once __DIR__ .'/../util/include_allfiles.php';

try {
	$v = new Vlastnosti();
	$v->get($_GET['IDVlastnosti']);
} catch (Exception $e) { 
	echo "\nNeznámá jednotka!"; 
	exit;
}

header('Content-Type: application/json');
$vysledek = array(
    'stav' => 'OK',
    'IDVlastnosti' => $v->IDVlastnosti,
    'vlastnost' => $v->vlastnost,
    'IDJednotka' => $v->IDJednotka);
echo json_encode($vysledek);
?>