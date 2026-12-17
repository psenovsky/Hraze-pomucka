<?php
require_once(str_replace('//', '/', dirname(__FILE__))."/konf.php");

function Head()
{ 
	global $verze;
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
	<link rel="stylesheet" type="text/css" href="css/styl.css" />
</head>
<body>
<div class="hlavicka">
<h1>Metodická pomůcka pro specifikaci dočasných opatření <?php echo $verze; ?></h1>
<div class="menu">
<p>
	[<a href="index.php">Úvod</a>]
	[<a href="vypocet.php">Výpočetní modul</a>]
	[<a href="opatreni.php">Přehled opatření</a>]
	[<a href="edit/index.php">Editace číselníků</a>]
	[<a href="verze.php">Historie verzí</a>]
</p>
</div>
</div>
<div class="telo">
<?php
}

function Foot()
{
	global $email_admin;
?>
</div>
<hr>
V případě problémů <a href="mailto://<?php echo $email_admin; ?>">nás kontaktujte</a>
</body>
</html>

<?php
}
?>