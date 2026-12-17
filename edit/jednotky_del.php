<?php
require_once(str_replace('//', '/', dirname(__FILE__))."/ruzne.inc.php");
require_once __DIR__ .'/../util/include_allfiles.php';

header('Content-Type: application/json');
$j = new Jednotky();
try {
    $j->delete($_GET['IDJednotky']);
    $vysledek = array(
        'stav' => 'OK',
        'IDJednotky' => $_GET['IDJednotky']);
    echo json_encode($vysledek);
} catch (Exception $e) {
    echo $e->getMessage();
    exit;
}
?>