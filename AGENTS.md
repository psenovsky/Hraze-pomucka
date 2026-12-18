# Instrukce pro agenty pro vývoj projekt

## Úvod

Tento projekt poskutuje jednoduché webové rozhraní umožňující členům krizového štábu v průběhu povodní dle požadované délky a výšky hráze podle typu hráze určit kolik materiálu, komponent je potřeba pro konstrukci takové hráze.

Stávající verze projektu je zpohledu vlastností považována za hotovou a přiměřeně dobře fungující. 

Data jako taková nejsou nějak citlivá. Z hlediska možnosti výpočtu hrází je proto základní rozhraní přístupné bez omezení. Pro editaci obsahu databáze je ale potřeba heslo, zejména aby se předešlo vzniku nekonzistencí v uložených datech.

Projekt je napsán v PHP a používá MySQLdatabázový backend. Není používán žádný framework a pouze minimum externích komponent.

Kde, co najít:
- install/Hraze 2025-06-25.sql - obsahuje zálohu dat z DB
- install/create_db.sql - instalační skript pro vytvoření prázdné databáze
- install/ - jinak jsou ve složce transformační skripty pro různé verze databázového schématu
- css/ - kaskádní styly projektu
- dao/ - prstva pro přístup k databázi
- edit/ - editační aktivity pro DB, skripty jsou obvykle volány pomocí AJAX
- js/ - obsahuje AJAX vrstvu aplikace
- util/ - obsahuje utility (obecné, znovupoužitelné funkce pro využití v rámci projektu)
- xml/ - generátory JSON dat z databáze pro využití front-endem
- konf.php - skript s konfigurací prostředí - *nesmí jít do repozitáře Git*
- docasna_opatreni_pomucka.pdf - manuál programu

## Plán - web klient [HOTOVO]

Připravujeme novou verzi. Ta by měla pracovat diametrálně odlišně. Vzhledem k tomu, že to rozhraní pro běžného uživatele je veřejně přístupné, vlastně není důvod, aby se používalo PHP. Pro verzi 3 by šlo vytvořit úplně novou HTML stránku, která vše bude dělat přímo v prohlížeči. Načtou se statická data o vlastnostech hrází uložená v souborech JSONL a pomocí JavaScriptu se pak dá dohromady ovládání celé aplikace.

- JSON data jsou v html/data/
- nová webová aplikace bude v složce html/

Původní PHP aplikaci zatím necháme být, resp. použijeme ji jako zdroj inspirace. 

Na mysli mám jednostránkovou aplikaci, která v comboboxu nechá uživatele vybrat si typ hráze. V stále viditelném formuláři se vyplní požadovaná velikost hráze. A po kliknutí na tlačítko se zformuluje doporučení na potřebné zdroje.

Změna typu opatření by měla načíst dokumentaci a vložit ji někam na stránku a také aktualizovat proměnné formuláře.

Administrátorské rozhraní zatím nebudeme řešit.

### Poznámky k realizaci (doplnění)

- **Realizovatelnost:** Posun je proveditelný. Veřejná část je čistě výpočetní (bez serverového stavu a zápisu), takže ji lze 1:1 přenést do klientského JavaScriptu a provozovat jako statickou stránku.
- **Výpočetní jádro k portování (viz `vypocet2.php`):** počet bloků = `ceil(výška / blok_vyska) * ceil(délka / blok_sirka)`. Potřeby na blok se berou z vazby opatření–vlastnost; škálované potřeby = `kvantifikace * počet_bloků`, výjimka: položka „Čas“ se neškáluje. Zobrazují se jen opatření splňující `max_vyska >= zadaná výška`.
- **Data:** V `html/data/` jsou připravené zdrojové exporty z phpMyAdmin (`opatreni.json`, `vlastnosti.json`, `jednotky.json`, `opatrenivlastnosti.json`; obal `header/database/table`, hodnoty jako řetězce) s malým objemem (27 opatření, 38 vlastností, 126 vazeb). Pro v3 jsou z nich odvozené čisté soubory `*.v3.json` (pole záznamů, číselné typy jako čísla) a ekvivalentní `*.jsonl` (1 objekt na řádek). **Doporučení:** v aplikaci používat jednotně `*.v3.json` (načtení jedním `fetch`), původní phpMyAdmin exporty ponechat jen jako zdrojová data.
- **Bezpečnost/provoz:** Statické hostování (jen HTML/CSS/JS + JSON) odstraní serverovou útočnou plochu (žádné PHP, DB, přihlášení, upload). Pole `popis` obsahuje důvěryhodný HTML spravovaný autory (ne uživatelský vstup); při vykreslování s tím počítat (nevkládat neověřený obsah), aby nevzniklo XSS na klientu.
- **Zachovat chování:** desetinná tečka/čárka ve vstupu, neškálování „Času“, filtrování podle `max_vyska`, zobrazení dokumentace (`popis`) vybraného opatření a přepočet při změně typu.
- **Kompromis:** Bez administrátorského rozhraní se změny dat dělají úpravou JSON souborů a novým nasazením, což je pro bezúdržbové provozování přijatelná výměna.

## Plán - JSONL editor

Klientsou část bude tvořit jednoduchý JSONL editor pro `*.v3.json` napsaný v Python. Projekt bude používat GUI s použitím pyqt6. Stačila by jednoduchá jednoformulářová aplikace pro soubory `opatreni.v3.json`, `vlastnosti.v3.json`, `jednotky.v3.json`, `opatrenivlastnosti.v3.json`. 

Struktura těchto souborů se nebude měnit, může ale být potřeba doplnit položky nové do těchto souborů, nebo změnit stávající.

Po načtení souboru by měla proběhnout strukturální analýza obsahu JSON s cílem zjistit, který z výše uvedených souborů je editován. Formulář by se měl nabídnout takový, aby odpovídal danému typu JSON.

Složky
- `html/data/` - jsou všechny `*.v3.json` soubory
- `desktop/` - bude obsahovat samotnou Python aplikaci

Projekt Python používá package manager uv.
