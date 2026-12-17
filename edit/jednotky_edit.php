<?php
require_once __DIR__ ."/ruzne.inc.php";
require_once __DIR__ .'/../util/include_allfiles.php';

header("Content-type: text/plain");
$j = new Jednotky();
$j->IDJednotka = $_POST['IDJednotky'];
$j->nazev = $_POST['nazevJednotky'];
try{
  if($_POST['co'] == "Nový"){
    $j->insert();				//vytvoření nového opatření
  }else if($_POST['co'] == "Editovat"){
    $j->update();				//editace stávajícího opatření
  }
  echo "OK";
}catch(Exception $e){
  echo $e->getMessage();
  exit;
}
?>
