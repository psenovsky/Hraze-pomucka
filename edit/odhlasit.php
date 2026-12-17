<?php
require_once __DIR__ ."/ruzne.inc.php";

setcookie ("hraze_pwd", "", time() - 3600);
HeadPresmerovatFAIL("index.php");
echo "Úspěšně jste se odhlásil(-a), pokračujte na <a href=\"index.php\">úvodní stránku</a>.";
Foot();
?>