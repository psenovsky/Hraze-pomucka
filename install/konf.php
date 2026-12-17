<?php
/*
Základní konfigurační údaje, které se berou napříč celým projektem (všemi moduly)

Šablona konfigurace:
1) Zkopírujte tento soubor do kořenového adresáře projektu jako `konf.php`.
2) Doplňte připojení k databázi, URL a heslo pro editační režim.
*/

//konfigurace připojení k databázi
$db_name   = "hraze";			//jméno databáze celého projektu (k této databázi se bude připojovat)

//ostatní
$email_admin = "admin@example.com";	//kontaktní email na administrátora
$pwd = "zmente-heslo";			//heslo pro přístup do editační části (/edit)
$expire    = 3600;			//doba expirace přihlášení, údaj je v sekundách
$max_velikost_souboru = 2000000;	//maximální velikost uploadovaných souborů je 2MB
$max_items_page = 10;		//maximální počet položek v tabulce



//development (příklad)
// $db_server = "localhost";		//konfigurace databázového serveru - kam se připojit (např. db.nikde.cz)
// $db_port   = "3306";
// $db_user   = "root";			//uživatel, který se má použít
// $db_heslo  = "";			//heslo pro daného uživatele
// $srv_url   = "http://localhost/";	//URL k serveru
// $DEBUG		= true;			//nastav true pro vypisování debug hlášek (jinak false)
// $srv_cesta = "hraze/";		//cesta k aplikaci na serveru, pokud není v rootu WWW prostoru

//production (vyplňte)
$db_server = "localhost";		//konfigurace databázového serveru - kam se připojit (např. db.nikde.cz)
$db_port   = "3306";
$db_user   = "db_uzivatel";			//uživatel, který se má použít
$db_heslo  = "db_heslo";		//heslo pro daného uživatele
$srv_url   = "https://example.com/";	//URL k serveru
$DEBUG		= false;			//nastav true pro vypisování debug hlášek (jinak false)
$srv_cesta = "hraze/";		//cesta k aplikaci na serveru, pokud není v rootu WWW prostoru

//server
$verze     = "2.0.1";                 //verze systému hráze
?>