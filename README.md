# Metodická pomůcka pro návrh dočasných protipovodňových opatření

Verze 3 je statická webová aplikace pro odhad materiálových, komponentních a personálních nároků dočasných protipovodňových opatření (hrází a mobilních zábran). Po výběru typu opatření a zadání délky a výšky hráze se potřeby vypočítají přímo v prohlížeči.

Projekt vznikl jako podpora plánování zdrojů ochrany obyvatelstva před povodněmi (krizové štáby, pracovní skupiny). Současná verze nemá serverovou část, databázi ani přihlašování; místo databáze používá statické soubory v repozitáři.

## Funkce

- **Výběr opatření** - seznam typů opatření, jejich parametry (šířka/výška bloku, maximální výška) a dokumentace (`popis`).
- **Výpočet zdrojů** - potřeby na blok a škálované potřeby pro zadanou délku a výšku hráze.
- **Validace vstupu** - desetinná tečka i čárka, kontrola kladných rozměrů a maximální výšky opatření.
- **Okamžitý přepočet** - změna typu opatření nebo rozměrů aktualizuje výsledek; dokumentace se vždy zobrazí pro vybraný typ.
- **Lokální editor dat** - PyQt6 aplikace v `desktop/` pro úpravu číselníků.

## Struktura repozitáře

- `html/index.html`, `html/style.css`, `html/app.js` - statický web (bez build kroku a frameworku)
- `html/data/*.v3.json` - data, která web načítá (`opatreni`, `vlastnosti`, `jednotky`, `opatrenivlastnosti`)
- `desktop/` - Python/PyQt6 editor dat, používá `uv` (`pyproject.toml`, `uv.lock`, `src/`, `tests/`, `README.md`)
- `AGENTS.md` - orientace a pravidla pro vývoj
- `LICENSE` - GNU GPL v3

V `html/data/` mohou být kromě souborů `*.v3.json` také původní exporty a `*.jsonl` varianty. Webové rozhraní je nepoužívá.

## Spuštění webové aplikace

Aplikaci je nutné otevřít přes HTTP (data se načítají pomocí `fetch`), ne přímo jako soubor ze disku:

```bash
python3 -m http.server 8000 --directory html
```

Poté otevřete <http://localhost:8000>.

Pro nasazení stačí obsah složky `html/` nahrát na libovolný statický hosting. Není potřeba PHP, databáze, konfigurace ani přihlašování.

## Data

Web načítá čtyři soubory (`*.v3.json`) jako pole objektů; číselné hodnoty jsou v nich uloženy jako čísla:

| Soubor | Obsah | Záznamů |
| --- | --- | ---: |
| `opatreni.v3.json` | typy opatření, rozměry bloku, maximální výška, HTML popis | 27 |
| `vlastnosti.v3.json` | číselník zdrojů/vlastností a vazba na jednotku | 38 |
| `jednotky.v3.json` | číselník jednotek | 6 |
| `opatrenivlastnosti.v3.json` | vazby opatření–vlastnost s kvantifikací na blok | 126 |

Změny dat se projeví po úpravě příslušného JSON souboru a novém nasazení; administrátorské rozhraní v této verzi není.

## Výpočet

- počet bloků = `ceil(výška / blok_vyska) * ceil(délka / blok_sirka)`;
- odvozené (projektované) rozměry se zaokrouhlují nahoru na celé násobky bloku;
- potřeba položky = `kvantifikace * počet bloků`, výjimkou je „Čas“, který se neškáluje;
- výsledek je dostupný jen pro opatření, kde `max_vyska >= zadaná výška`.

## Úprava dat

```bash
cd desktop
uv sync
uv run desktop
```

Editor ve výchozím stavu otevírá soubory z `html/data/`. Typ souboru pozná podle klíčů záznamů, formulář se přizpůsobí jeho struktuře; umí přidávat, měnit a mazat záznamy a ukládat do formátu `.json` (pole objektů) nebo `.jsonl` (jeden objekt na řádek). Před uložením kontroluje povinná pole, rozměry a duplicitní klíče.

Podrobnosti k ovládání a testům jsou v [`desktop/README.md`](desktop/README.md).

## Bezpečnost

Veřejná část je čistě výpočetní: žádné uživatelské vstupy se neukládají a na serveru nic neběží. Pole `popis` obsahuje důvěryhodný HTML spravovaný autory a ve webu se vkládá jako HTML; neukládejte do něj neověřený obsah.

## Licence

Tento projekt je licencován pod licencí **GNU GPL v3** - viz soubor [`LICENSE`](LICENSE).

## Původ

Aplikace vznikla v rámci projektu **PAMM (TA01021374)** - *Nové technologie ochrany životního prostředí před negativními následky pohybujících se přírodních hmot*, za podpory TAČR. Aktuální verze je jeho statickou, klientskou podobou bez serverové části.
