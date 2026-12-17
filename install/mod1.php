<?php
/*
provádí vytvoření databáze pro práci celého systému
 */
include "db.php";

$sql = "ALTER TABLE Opatreni ADD COLUMN max_vyska DOUBLE NOT NULL";
if(!$mysqli->query($sql)){
	echo "Selhalo vytváření tabulky Opatření: ".$mysqli->error;
	exit;
}
$mysqli->close();
echo "Všechny úkoly instalace dokončeny!";
?>