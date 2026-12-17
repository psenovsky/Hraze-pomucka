<?php
/*
 * datum: 2016-07-30
 * povýšení báze dat projektu na verzi 2.0, obsahuje:
 * - kontrolu některých číselných typů (přípustné pouze nezáporné hodnoty)
 * - doplněny cizí klíče
 */

include "db.php";

$sql = "ALTER TABLE Opatreni
            ADD CHECK (blok_sirka >= 0),
            ADD CHECK (blok_vyska >= 0),
            ADD CHECK (max_vyska >= 0)";
if(!$mysqli->query($sql)){
	echo "Selhala aktualizace tabulky Opatření: ".$mysqli->error;
	exit;
}

$sql = "ALTER TABLE Vlastnosti
            ADD FOREIGN KEY (IDJednotka) REFERENCES Jednotky(IDJednotka)";
if(!$mysqli->query($sql)){
	echo "Selhala aktualizace tabulky Vlastnosti: ".$mysqli->error;
	exit;
}

$sql = "ALTER TABLE OpatreniVlastnosti
            ADD FOREIGN KEY (IDVlastnosti) REFERENCES Vlastnosti(IDVlastnosti)";
if(!$mysqli->query($sql)){
	echo "Selhala aktualizace tabulky OpatreniVlastnosti: ".$mysqli->error;
	exit;
}

$sql = "ALTER TABLE Obrazky
            ADD FOREIGN KEY (IDOpatreni) REFERENCES Opatreni(IDOpatreni)";
if(!$mysqli->query($sql)){
	echo "Selhala aktualizace tabulky Obrazky: ".$mysqli->error;
	exit;
}

$mysqli->close();
echo "Všechny úkoly instalace dokončeny!";
?>