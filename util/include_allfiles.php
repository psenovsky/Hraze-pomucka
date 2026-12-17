<?php
/* 
 * tento skript obsahuje základní nastavení potřebná ve všech skriptech
 */

require_once __DIR__ .'/../konf.php';

/**
 * definice autoload funkce pro účely automatizovaného načítání php tříd pomocí 
 * lazy load
 * 
 * @param STRING $class jméno třídy, která se má použít
 */
function my_autoloader($class){
    require_once __DIR__ .'/../dao/dao_'.$class.'.php';
}

spl_autoload_register('my_autoloader');
?>