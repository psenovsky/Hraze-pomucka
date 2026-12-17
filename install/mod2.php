<?php
/*
provádí vytvoření databáze pro práci celého systému
povýšení systému na verzi 1.1
 */
include "db.php";
$sql = "ALTER TABLE Opatreni ADD COLUMN popis MEDIUMTEXT";
if(!$mysqli->query($sql)){
	echo "Selhala aktualizace tabulky Opatření: ".$mysqli->error;
	exit;
}

$sql = "ALTER TABLE Vlastnosti ADD COLUMN popis MEDIUMTEXT";
if(!$mysqli->query($sql)){
	echo "Selhala aktualizace tabulky Vlastnosti: ".$mysqli->error;
	exit;
}

$sql = "CREATE TABLE Obrazky (IDObr INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
	IDOpatreni INT NOT NULL,
	url TEXT NOT NULL,
	popisek MEDIUMTEXT) ENGINE = InnoDB CHARACTER SET utf8 COLLATE utf8_czech_ci";
if(!$mysqli->query($sql)){
	echo "Selhalo vytváření tabulky Obrázky: ".$mysqli->error;
	exit;
}

$mysqli->close();
echo "Všechny úkoly instalace dokončeny!";
?>