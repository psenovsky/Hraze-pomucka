<?php
require_once __DIR__ .'/../util/include_allfiles.php';

try {
    $jednotky = new jednotky();
    $jednotky->get($_GET['IDJednotky']);
} catch (Exception $e) { 
    echo "Neznámá jednotka!"; 
    exit;
}

header('Content-Type: application/json');
$vysledek = array(
    'stav' => 'OK',
    'IDJednotky' => $jednotky->IDJednotka,
    'nazevJednotky' => $jednotky->nazev);
echo json_encode($vysledek);
?>