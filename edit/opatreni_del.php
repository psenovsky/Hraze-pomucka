<?php
require_once __DIR__ ."/ruzne.inc.php";
require_once __DIR__ .'/../util/include_allfiles.php';

header('Content-Type: application/json');
$o = new Opatreni();
try {
    $o->get($_GET['IDOpatreni']);	
    $o->delete();
    $vysledek = array(
        'stav' => 'OK',
        'IDJednotky' => $_GET['IDOpatreni']);
    echo json_encode($vysledek);
} catch (Exception $e) {
	echo $e->getMessage();
	exit;
}
?>