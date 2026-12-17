<?php
require_once __DIR__ ."/ruzne.inc.php";
require_once __DIR__ .'/../util/include_allfiles.php';

header('Content-Type: application/json');
$v = new OpatreniVlastnosti();
try {
	$v->get($_GET['IDOpatreni'], $_GET['IDVlastnosti']);	
	$v->delete();
        $vysledek = array(
            'stav' => 'OK',
            'IDOpatreni' => $_GET['IDOpatreni'],
            'IDVlastnosti' => $_GET['IDVlastnosti']);
    echo json_encode($vysledek);
} catch (Exception $e) {
	echo $e->getMessage();
	exit;
}
?>