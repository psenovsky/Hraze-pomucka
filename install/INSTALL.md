# Instalace a nastavení prostředí

Tento dokument popisuje minimální kroky pro lokální spuštění i nasazení aplikace.

## Požadavky

- Webový server s podporou PHP (Apache/Nginx + PHP; projekt je psán jako jednoduchá PHP aplikace bez frameworku).
- PHP s rozšířením `mysqli` (přístup k MySQL/MariaDB).
- MySQL nebo MariaDB databáze.
- Přístup k souborovému systému webu pro umístění souborů aplikace.

Ověřeno historicky na PHP 7/8 s MySQL/MariaDB; konkrétní verze může záviset na hostingu.

## 1. Umístění souborů

Nakopírujte obsah repozitáře do adresáře webového serveru (např. `hraze/`). Aplikace nevyžaduje build krok.

## 2. Konfigurace

1. Zkopírujte šablonu `install/konf.php` do kořenového adresáře projektu jako `konf.php`.
2. V `konf.php` nastavte:
   - připojení k databázi (`$db_server`, `$db_port`, `$db_user`, `$db_heslo`, `$db_name`),
   - URL a cestu aplikace (`$srv_url`, `$srv_cesta`),
   - kontaktní e-mail (`$email_admin`),
   - heslo pro editační režim (`$pwd`).
3. Soubor `konf.php` obsahuje citlivé údaje (hesla) a **nesmí být commitnut do Gitu** (je v `.gitignore`).

## 3. Vytvoření databáze

Máte dvě možnosti:

### A) Instalace přes webový skript

1. Upravte `konf.php` tak, aby ukazoval na cílovou databázi.
2. Otevřete v prohlížeči `install/create.php` (např. `https://example.com/hraze/install/create.php`).
3. Skript vytvoří potřebné tabulky.

### B) Instalace pomocí SQL skriptu

- Pro prázdné schéma použijte `install/create_db.sql`.
- Pro databázi s ukázkovými/produkčními daty můžete použít zálohu `install/Hraze 2025-06-25.sql` (importujte do prázdné databáze).

Import lze provést např. přes phpMyAdmin, Adminer nebo MySQL klienta.

## 4. Aktualizace existující instalace

Pokud aktualizujete starší databázi, ve složce `install/` jsou modifikační skripty:

- `mod1.php` (6.6.2013) - maximální přípustná výška opatření
- `mod2.php` (26.7.2013) - podpora dokumentace k jednotlivým opatřením
- `mod3.php` (30.7.2016) - drobné úpravy DB

Spouštějte pouze ty, které odpovídají verzi vaší databáze. Před úpravami si databázi zálohujte.

## 5. Po instalaci (produkce)

- Po dokončení instalace odstraňte nebo znepřístupněte složku `install/` na produkčním serveru.
- Ověřte, že veřejná část funguje (`index.php`, `vypocet.php`, `opatreni.php`).
- Ověřte přihlášení do editace (`/edit/`, heslo z `konf.php`).

## Struktura projektu (orientačně)

- `dao/` - datová vrstva (přístup k DB)
- `edit/` - editační rozhraní a AJAX endpointy pro správu dat
- `xml/` - JSON výstupy pro front-end
- `js/`, `css/` - front-end assety
- `util/` - pomocné třídy/funkce
- `docasna_opatreni_pomucka.pdf` - uživatelský manuál

## Bezpečnostní poznámka

Editace dat je chráněna jedním sdíleným heslem z `konf.php` (bez uživatelských účtů). Aplikace počítá s důvěryhodným provozem; před veřejným nasazením zvažte omezení přístupu k `/edit/` na úrovni webového serveru.
