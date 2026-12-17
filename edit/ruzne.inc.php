<?php
require_once(str_replace('//', '/', dirname(__FILE__))."/../konf.php");
require_once(str_replace('//', '/', dirname(__FILE__))."/../util/valid.class.php");

function Head()
{
    global $verze;
    global $pwd;
?>
<html>
<head>
    <meta http-equiv='Content-Type' content='text/html; charset=utf-8' />
    <meta http-equiv='Content-language' content='cs' />
    <meta http-equiv='pragma' content='no-cache' />
    <meta http-equiv='cache-control' content='no-cache, must-revalidate' />
    <meta http-equiv='expires' content='0' />
    <meta name='author' content='All: Pavel Šenovský, e-mail: pavel.senovsky(@)vsb.cz' />
    <meta name='webmaster' content='All: Pavel Šenovský, e-mail: pavel.senovsky(@)vsb.cz' />
    <title>Metodická pomůcka pro specifikaci dočasných opatření <?php echo $verze; ?></title>
    <link rel="stylesheet" type="text/css" href="../css/styl.css" />
    <script language="JavaScript" type="text/javascript" src="../js/js.js"></script>
    <script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
</head>
<body>
<div class="hlavicka">
<h1>Metodická pomůcka pro specifikaci dočasných opatření <?php echo $verze; ?></h1>
<?php
if(!isset($_COOKIE['hraze_pwd']) || $_COOKIE['hraze_pwd'] != $pwd){ //není přihlášen nakopat
?>
    <p><form name=prihlasit action="prihlasit.php" method=post>
    <table>
        <tr>
            <th colspan=2>Editační režim</th>
	</tr>
        <tr>
            <td align=right>zadejte heslo</td>
            <td><input type=password name=pwd></td>
	</tr>
	<tr align=center colspan=2>
            <td align=center colspan=2><input type=submit value=OK></td>
	</tr>
    </table>
    </form></p>
    <?php
    Foot();
    exit;
}
//běžné ovládací prvky přístupné autentizovaným uživatelům
?>
<div class="menu">
<p>[<a href="../index.php">Domů</a>]
    [<a href="opatreni.php">Opatření</a>]
    [<a href="zdroje.php">Zdroje</a>]
    [<a href="jednotky.php">Jednotky</a>]
    [<a href="odhlasit.php">Odhlásit</a>]</p>
</div>
</div>
<div class="telo">
<?php
}

function HeadStrictBare(){
    global $verze;
?>
<html>
<head>
    <meta http-equiv='Content-Type' content='text/html; charset=utf-8' />
    <meta http-equiv='Content-language' content='cs' />
    <meta name='author' content='All: Pavel Šenovský, e-mail: pavel.senovsky(@)vsb.cz' />
    <meta name='webmaster' content='All: Pavel Šenovský, e-mail: pavel.senovsky(@)vsb.cz' />
    <title>Metodická pomůcka pro specifikaci dočasných opatření <?php echo $verze; ?></title>
    <link rel="stylesheet" type="text/css" href="../css/styl.css">
</head>
<body>
<?php
}

function HeadPresmerovatFAIL($kam){
    global $verze;
    global $pwd;
?>
<html>
<head>
    <meta http-equiv='Content-Type' content='text/html; charset=utf-8' />
    <meta http-equiv='Content-language' content='cs' />
    <meta name='author' content='All: Pavel Šenovský, e-mail: pavel.senovsky(@)vsb.cz' />
    <meta name='webmaster' content='All: Pavel Šenovský, e-mail: pavel.senovsky(@)vsb.cz' />
    <meta http-equiv="refresh" content="1;url=<?php echo $kam; ?>">
    <title>Metodická pomůcka pro specifikaci dočasných opatření <?php echo $verze; ?></title>
</head>
<body>
<?php
    if(!isset($_COOKIE['hraze_pwd']) || $_COOKIE['hraze_pwd'] != $pwd){
        echo "Před započetím práce se musíte přihlásit. Pokračujte na <a href=\"index.php\">hlavní stránku</a>.";
        Foot();
        exit;
    }
}

function HeadPresmerovatOK($kam){
    global $verze;
    global $pwd;
?>
<html>
<head>
    <meta http-equiv='Content-Type' content='text/html; charset=utf-8' />
    <meta http-equiv='Content-language' content='cs' />
    <meta http-equiv="refresh" content="1;url=<?php echo $kam; ?>">
    <meta name='author' content='All: Pavel Šenovský, e-mail: pavel.senovsky(@)vsb.cz' />
    <meta name='webmaster' content='All: Pavel Šenovský, e-mail: pavel.senovsky(@)vsb.cz' />
    <meta http-equiv="refresh" content="1;url=index.php">
    <title>Metodická pomůcka pro specifikaci dočasných opatření <?php echo $verze; ?></title>
</head>
<body>
<?php
    if(!isset($_COOKIE['hraze_pwd']) || $_COOKIE['hraze_pwd'] != $pwd){
        echo "Editační část systému pro rychlé zjišťování zdrojů pro stavby hrází Vás vítá, můžete <a href=\"index.php\">začít pracovat.</a>";
	Foot();
	exit;
    }
}

//Hlavička pro stránky, pro které by uživatel měl být přihlášen
function HeadStrict()
{
    global $verze;
    global $pwd;
    Head();
    $aut = new Auth();
    if(!isset($_COOKIE['hraze_pwd']) || $_COOKIE['hraze_pwd'] != $pwd){
        echo "Před započetím práce se musíte <a href=\"index.php\">přihlásit</a>.";
	Foot();
	exit;
    }
}

function Foot()
{
    global $email_admin;
?>
<hr>
V případě problémů <a href="mailto://<?php echo $email_admin; ?>">nás kontaktujte</a>
</div>
</body>
</html>

<?php
}

/**
 * obecný nástroj pro vytvoření přepínače mezi stránkami tabulky
 *
 * @param INT $strany_celkem  celkový počet stran mezi kterými se má přepínat
 * @param INT $str_aktual  aktuální záznam (k určení aktuální stránky, na které se nacházíme)
 * @param STRING $kde         identifikace sktriptu, který slouží pro příní mezi stránkami
 * @return STRING textový řetězec s vygenerovanými odkazy na jednotlivé stránky
 * @throws PKNotInteger_Exception If strany_celkem nebo aktuální záznam není celočíselného datového typu
 * TODO: provést opravu odkazu - jenom str parametr je potřebný
 */
function Paginator($strany_celkem, $str_aktual, $kde)
{
    $val = new Valid();
    if(!$val->isINT($strany_celkem)) throw new PKNotInteger_Exception("strany celkem není celočíselného datového typu.");
    if(!$val->isINT($str_aktual)) throw new PKNotInteger_Exception("aktuální stránka není celočíselného datového typu.");
    if($strany_celkem < 0) throw new PKNotInteger_Exception("strany selkem musí být nezáporné číslo.");
    if($str_aktual < 0) throw new PKNotInteger_Exception("aktuální stránka musí být nezáporné číslo.");
    $html = "<b>Stránky:</b>";
    for($i = 1; $i <= $strany_celkem; $i++){
        if($i != $str_aktual){
            //TODO: provést opravu odkazu - jenom str parametr je potřebný
            $html .= "<a href=\"".addslashes($kde)."?str=$i&aktual=$str_aktual\">$i</a> ";
	}else{
            $html .= "<b>$i </b>";
	}
    }
    return $html;
}
?>
