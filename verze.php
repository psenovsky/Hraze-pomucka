<?php
require_once(str_replace('//', '/', dirname(__FILE__))."/sablona.inc.php");

Head();
?>

<h2>Historie verzí</h2>
<h3>Verze 2.0.1 (červen 2025)</h3>
<ul>
    <li>nahrazena komponenta TinyMCE editorem Jodit</li>
    <li>knihovna JQuery povýšena na aktuální verzi</li>
    <li>opravena chyba kdy některé stránky se v hlavičce hlásily, jako jiný content-type než měly</li>
</ul>

<h3>Verze 2.0 (srpen 2016)</h3>
<ul>
    <li>úprava databáze, doplněny některá omezení, lepší kontrola konzistence dat</li>
    <li>zavedení autoloader funkcí</li>
    <li>přepsána datová vrstva, aby lépe využívala dědičnost</li>
    <li>upraveno stylování tabulek v editační části systému</li>
    <li>povýšena knihovna JQuery na verzi 3.1</li>
    <li>povýšena knihovna tinyMCE</li>
    <li>refaktorován JavaScriptová knihovna starající se o interaktivitu v editační části systému</li>
    <li>opravena chyba kdy při zavádění nového dočasného opatření nemusel být automaticky vynulován název opatření</li>
</ul>

<h3>verze 1.2 (srpen 2013)</h3>
<ul>
	<li>opravena chyba při výpočtu velikosti projektovaného opatření</li>
	<li>upraven způsob výpočtu a zobrazování zdrojových potřeb jednotlivých opatření</li>
</ul>

<h3>verze 1.1 (srpen 2013)</h3>
<ul>
	<li>implementovány dokumentační funkce systému k jednotlivým typům opatření za účelem usnadnění interpretace výsledků práce systému</li>
	<li>opraveny drobné chyby v systému</li>
</ul>

<h3>verze 1.0 (květen 2013)</h3>
<ul>
	<li>první funkční verze systému</li>
	<li>implementována podpora různých mobilních systémů ochrany před povodněmi</li>
	<li>implementovány zdrojové potřeby jednotlivých systémů</li>
	<li>naplnění databáze počátečními údaji</li>
</ul>

<?php

Foot();

?>
