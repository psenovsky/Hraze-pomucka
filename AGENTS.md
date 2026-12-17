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

## Plán

Připravujeme novou verzi. Ta by měla pracovat diametrálně odlišně. Vzhledem k tomu, že to rozhraní pro běžného uživatele je veřejně přístupné, vlastně není důvod, aby se používalo PHP. Pro verzi 3 by šlo vytvořit úplně novou HTML stránku, která vše bude dělat přímo v prohlížeči. Načtou se statická data o vlastnostech hrází uložená v souborech JSONL a pomocí JavaScriptu se pak dá dohromady ovládání celé aplikace.

- JSON data jsou v data/
- nová webová aplikace bude v složce html/

Původní PHP aplikaci zatím necháme být, resp. použijeme ji jako zdroj inspirace. 

Administrátorské rozhraní zatím nebudeme řešit.