# Metodická pomůcka pro návrh dočasných protipovodňových opatření

Jednoduchá webová aplikace pro odhad materiálových a personálních nároků dočasných protipovodňových opatření (hráze / mobilní zábrany). Na základě zvoleného typu opatření, délky a výšky hráze spočítá potřebné zdroje (materiál, komponenty, pracnost apod.) podle údajů uložených v databázi.

Projekt vznikl jako podpora pro plánování zdrojů ochrany obyvatelstva před povodněmi (krizové štáby, pracovní skupiny). Stávající verze je funkčně hotová a provozovaná jako jednoduchá PHP aplikace bez frameworku.

## Funkce

- **Výpočetní modul** - výběr typu opatření a výpočet potřebných zdrojů pro zadané rozměry.
- **Přehled opatření** - popis dostupných typů dočasných opatření.
- **Editace číselníků** (chráněno heslem) - správa opatření, zdrojů a jednotek.
- **Manuál** - `docasna_opatreni_pomucka.pdf`.

Veřejná část (výpočty/přehled) je dostupná bez přihlášení. Editace dat je chráněna heslem, aby se předešlo nekonzistencím v databázi.

## Technologie

- PHP (bez frameworku)
- MySQL / MariaDB (`mysqli`)
- HTML/CSS/JavaScript (jQuery, Jodit editor v editační části)

## Struktura repozitáře

- `index.php`, `vypocet.php`, `opatreni.php` - veřejné rozhraní
- `edit/` - editační rozhraní (heslo)
- `dao/` - datová vrstva
- `xml/` - JSON endpointy pro front-end
- `js/`, `css/` - klientské assety
- `util/` - pomocné třídy/funkce
- `install/` - instalační/aktualizační skripty a SQL
- `docasna_opatreni_pomucka.pdf` - uživatelský manuál

## Instalace

Podrobný postup je v [`install/INSTALL.md`](install/INSTALL.md).

Rychle:

1. Zkopírujte projekt na webový server s PHP a MySQL/MariaDB.
2. Vytvořte `konf.php` v kořeni projektu podle šablony [`install/konf.php`](install/konf.php) a vyplňte přístup k DB a heslo pro editaci.
3. Naimportujte `install/create_db.sql` (prázdné schéma) nebo `install/Hraze 2025-06-25.sql` (data).
4. Na produkci odstraňte/zamezte přístup ke složce `install/`.

## Konfigurace

Konfigurace se načítá z kořenového `konf.php` (není verzovaný v Gitu). Šablona je v `install/konf.php`. Důležité hodnoty:

- připojení k DB (`$db_server`, `$db_port`, `$db_user`, `$db_heslo`, `$db_name`)
- `$srv_url`, `$srv_cesta` - URL/cesta aplikace
- `$pwd` - heslo pro `/edit/`
- `$email_admin` - kontaktní e-mail

## Data a bezpečnost

- Databázový model/skripty jsou v `install/`.
- `konf.php` obsahuje tajemství a je ignorován (`.gitignore`).
- Editace je chráněna jedním sdíleným heslem; před veřejným nasazením je vhodné omezit přístup k `/edit/` i na úrovni serveru.

## Licence

Tento projekt je licencován pod licencí **GNU GPL v3** - viz soubor [`LICENSE`](LICENSE).

## Původ

Aplikace vznikla v rámci projektu **PAMM (TA01021374)** - *Nové technologie ochrany životního prostředí před negativními následky pohybujících se přírodních hmot*, za podpory TAČR.
