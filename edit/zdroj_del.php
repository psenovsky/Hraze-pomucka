<?php
require_once __DIR__ ."/ruzne.inc.php";
require_once __DIR__ .'/../util/include_allfiles.php';

header('Content-Type: application/json');
$v = new Vlastnosti();
try {
    $v->get($_GET['IDVlastnosti']);	
    $v->delete();
    $vysledek = array(
        'stav' => 'OK',
        'IDVlastnosti' => $_GET['IDVlastnosti']);
    echo json_encode($vysledek);
} catch (Exception $e) {
    echo $e->getMessage();
    exit;
}
?>