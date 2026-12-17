<?php
require_once __DIR__ .'/util/include_allfiles.php';
require_once(str_replace('//', '/', dirname(__FILE__))."/sablona.inc.php");

Head();

if(!isset($_GET['idOpatreni']) || $_GET['idOpatreni'] == ""){
	echo "Chybný parametr skriptu!";
} else {
	$o = new Opatreni();
	try{
		$o->get($_GET['idOpatreni']);
		echo "<h1>".$o->nazev."</h1>\n".$o->popis;
	}catch (Exception $e){
		echo "Požadované opatření neexistuje";
	}
}

Foot();
?>