<?php
require_once __DIR__ ."/ruzne.inc.php";
require_once __DIR__ .'/../util/include_allfiles.php';

header("Content-type: text/plain");
$o = new Opatreni();
$o->IDOpatreni = $_POST['IDOpatreni'];
$o->nazev      = $_POST['nazev'];
$o->blok_sirka = $_POST['blok_sirka'];
$o->blok_vyska = $_POST['blok_vyska'];
$o->max_vyska  = $_POST['max_vyska'];
$o->popis      = $_POST['popis'];

try{
  if($_POST['co'] == "Nový"){
    $o->insert();				//vytvoření nového opatření
  }else if($_POST['co'] == "Editovat"){
    $o->update();				//editace stávajícího opatření
  }
  echo "OK";
}catch(Exception $e){
  echo $e->getMessage();
  exit;
}
?>
