<?php

/* 
 * datum: 2016-07-30
 * include soubor s definicí databázového přípojení, používaného defeničními
 * skripty
 */
include "../konf.php";
$mysqli = new mysqli($db_server, $db_user, $db_heslo, $db_name, $db_port);
if($mysqli->connect_error) {
	echo "Připojení k MySQL databázi selhalo: ".$mysqli->connect_error;
    exit;
}
?>