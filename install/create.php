<?php
/*
provádí vytvoření databáze pro práci celého systému
 */
include "db.php";

$sql = "CREATE TABLE Opatreni (
            IDOpatreni INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
            nazev VARCHAR(50) NOT NULL,
            blok_sirka DOUBLE NOT NULL,
            blok_vyska DOUBLE NOT NULL,
            max_vyska DOUBLE NOT NULL,
            popis MEDIUMTEXT,
            CHECK (blok_sirka >= 0),
            CHECK (blok_vyska >= 0),
            CHECK (max_vyska >= 0)
        ) ENGINE = InnoDB CHARACTER SET utf8 COLLATE utf8_czech_ci";
if(!$mysqli->query($sql)){
	echo "Selhalo vytváření tabulky Opatření: ".$mysqli->error;
	exit;
}

$sql = "CREATE TABLE Jednotky (
            IDJednotka INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
            nazev VARCHAR(50) NOT NULL
        ) ENGINE = InnoDB CHARACTER SET utf8 COLLATE utf8_czech_ci";
if(!$mysqli->query($sql)){
	echo "Selhalo vytváření tabulky Jenotky: ".$mysqli->error;
	exit;
}

$sql = "CREATE TABLE Vlastnosti (
            IDVlastnosti INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
            vlastnost VARCHAR(50) NOT NULL,
            IDJednotka INT NOT NULL,
            popis MEDIUMTEXT,
            FOREIGN KEY (IDJednotka) REFERENCES Jednotky(IDJednotka)
        ) ENGINE = InnoDB CHARACTER SET utf8 COLLATE utf8_czech_ci";
if(!$mysqli->query($sql)){
	echo "Selhalo vytváření tabulky Vlastnosti: ".$mysqli->error;
	exit;
}

$sql = "CREATE TABLE OpatreniVlastnosti (
            IDOpatreni INT NOT NULL,
            IDVlastnosti INT NOT NULL,
            kvantifikace DOUBLE NOT NULL,
            PRIMARY KEY (IDOpatreni, IDVlastnosti),
            FOREIGN KEY (IDVlastnosti) REFERENCES Vlastnosti(IDVlastnosti)
        ) ENGINE = InnoDB CHARACTER SET utf8 COLLATE utf8_czech_ci";
if(!$mysqli->query($sql)){
	echo "Selhalo vytváření tabulky OpatreniVlastnosti: ".$mysqli->error;
	exit;
}

$sql = "CREATE TABLE Obrazky (
            IDObr INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
            IDOpatreni INT NOT NULL,
            url TEXT NOT NULL,
            popisek MEDIUMTEXT,
            FOREIGN KEY (IDOpatreni) REFERENCES Opatreni(IDOpatreni)
        ) ENGINE = InnoDB CHARACTER SET utf8 COLLATE utf8_czech_ci;";
if(!$mysqli->query($sql)){
	echo "Selhalo vytváření tabulky Obrázky: ".$mysqli->error;
	exit;
}

$mysqli->close();
echo "Všechny úkoly instalace dokončeny!";
?>