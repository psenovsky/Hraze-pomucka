<?php
require_once __DIR__ ."/ruzne.inc.php";

global $pwd;
global $expire;

if($_POST['pwd'] != $pwd){
    HeadPresmerovatFAIL("index.php");
    echo "chyba přihlášení. Zkuste štěstí znovu.";
}else{
    setcookie("hraze_pwd", $pwd);
    HeadPresmerovatOK("index.php");
    echo "Vítejte v systému. Pokračujte na <a href=\"index.php\">hlavní stránku</a>.";
}
Foot();
?>