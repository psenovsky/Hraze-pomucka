# Instrukce pro agenty pro vývoj projektu

## Úvod

Projekt poskytuje veřejné webové rozhraní pro členy krizového štábu: podle typu dočasného protipovodňového opatření a požadované délky a výšky hráze určí, kolik materiálu, komponent a pracnosti je třeba.

Aktuální verze 3 je hotová statická jednostránková aplikace. Výpočet probíhá výhradně v prohlížeči, takže aplikace nepotřebuje server, přihlášení ani zápis.

Orientační poznámky:

- `html/` obsahuje celý web: `index.html`, `style.css`, `app.js`. Není zde žádný build krok ani framework.
- `html/data/` obsahuje čtyři soubory `*.v3.json`, které aplikace načítá; ostatní soubory v adresáři jsou jen zdrojové/pomocné exporty a web je nečte.
- `desktop/` obsahuje PyQt6 editor těchto dat; projekt používá `uv` jako package manager.
- Změny dat se dělají úpravou JSON souborů a novým nasazením, nikoli přes webové rozhraní.

## Struktura repozitáře

- `html/app.js` - načtení dat, výpočet a vykreslení výsledků
- `html/index.html`, `html/style.css` - jediná stránka a styly
- `html/data/opatreni.v3.json` - typy opatření, rozměry bloku, maximální výška, HTML popis
- `html/data/vlastnosti.v3.json` - číselník vlastností/zdrojů s vazbou na jednotku
- `html/data/jednotky.v3.json` - číselník jednotek
- `html/data/opatrenivlastnosti.v3.json` - vazby opatření–vlastnost s kvantifikací
- `desktop/src/desktop/app.py` - GUI formulář editoru
- `desktop/src/desktop/models.py` - detekce typu souboru, validace a zápis JSON/JSONL
- `desktop/tests/` - testy datového modelu
- `desktop/README.md` - ovládání editoru

## Webová aplikace

- Data se načítají pomocí `fetch` ze čtyř `*.v3.json`; stránku je proto třeba otevřít přes HTTP, ne jako soubor (`python3 -m http.server 8000 --directory html`).
- Výběr opatření aktualizuje jeho parametry a dokumentaci; při vyplněných rozměrech se výsledek přepočítá i při změně typu.
- Vstup podporuje desetinnou tečku i čárku; kontrolují se kladné rozměry a dodržení `max_vyska`.

## Výpočetní pravidla

- počet bloků = `ceil(výška / blok_vyska) * ceil(délka / blok_sirka)`;
- projektované rozměry se zaokrouhlují nahoru na násobky bloku a zobrazují se spolu se zadanými hodnotami;
- potřeby = `kvantifikace * počet bloků`, výjimkou je položka „Čas“, která se neškáluje;
- zobrazují se jen opatření splňující `max_vyska >= zadaná výška`.

## Datové soubory

- Struktura souborů se považuje za stabilní: pole objektů, číselné hodnoty jako čísla.
- `opatreni`: `IDOpatreni`, `nazev`, `blok_sirka`, `blok_vyska`, `max_vyska`, `popis`.
- `vlastnosti`: `IDVlastnosti`, `vlastnost`, `IDJednotka`, `popis`.
- `jednotky`: `IDJednotka`, `nazev`.
- `opatrenivlastnosti`: `IDOpatreni`, `IDVlastnosti`, `kvantifikace`.
- Opatření seřazujeme podle `IDOpatreni`, vazby podle `IDVlastnosti`, aby byl výstup predikovatelný.

## Editor dat

- Spouští se z `desktop/` příkazy `uv sync` a `uv run desktop`, testy běží přes `uv run pytest`.
- Typ souboru se určuje z klíčů záznamů, ne z názvu souboru; při chybějícím volitelném poli se použije jednoznačná shoda.
- Výstupní formát se řídí příponou: `.json` ukládá pole objektů, `.jsonl` jeden objekt na řádek. Prázdná volitelná pole se ukládají jako `null`.
- Před uložením se kontrolují povinná pole, kladné rozměry a duplicitní klíče.

## Bezpečnost a konvence

- Pole `popis` je důvěryhodný HTML spravovaný autory a ve webu se vkládá přes `innerHTML`. Nikdy do něj nevkládejte uživatelský vstup ani neověřený obsah.
- Ostatní textové hodnoty se při vykreslování escapeují.
- Do repozitáře nepatří žádná tajemství ani konfigurační soubory s hesly.
