<?php
require_once __DIR__ ."/ruzne.inc.php";
require_once __DIR__ .'/../util/include_allfiles.php';

header("Content-type: text/plain");
$v = new Vlastnosti();
$v->IDVlastnosti = $_POST['IDVlastnosti'];
$v->vlastnost = $_POST['vlastnost'];
$v->IDJednotka = $_POST['IDJednotka'];
$v->popisek = $_POST['popisek'];
try{
    if($_POST['co'] == "Nový"){
        $v->insert();				//vytvoření nového opatření
    }else if($_POST['co'] == "Editovat"){
        $v->update();				//editace stávajícího opatření
    }
    echo "OK";
}catch(Exception $e){
    echo $e->getMessage();
    exit;
}
?>
