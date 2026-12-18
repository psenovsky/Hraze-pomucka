# Editor dat hrází

Jednoduchá jednoformulářová PyQt6 aplikace pro úpravu souborů
`opatreni.v3.json`, `vlastnosti.v3.json`, `jednotky.v3.json` a
`opatrenivlastnosti.v3.json` (případně jejich `*.jsonl` ekvivalentů).

## Spuštění

```bash
cd desktop
uv sync
uv run desktop
```

## Použití

1. **Otevřít…** (`Ctrl+O`) načte soubor z `html/data/`.
2. Typ souboru se pozná z klíčů záznamů (ne z názvu souboru) a formulář se
   přizpůsobí příslušné struktuře.
3. Záznam vyberte v levém seznamu, upravte vpravo a změny se hned promítnou
   do seznamu. Tlačítky **Přidat záznam** / **Smazat záznam** mění počet
   položek. U souborů s jedním ID se nové ID vygeneruje jako `max + 1`.
   Krátká pole jsou seskupena nahoře, víceřádkový popis (u opatření HTML
   zdroj) zabírá celou šířku a zbylou výšku formuláře – při změně velikosti
   okna se automaticky přizpůsobí.
4. **Uložit** (`Ctrl+S`) zapíše změny do původního souboru, **Uložit jako…**
   (`Ctrl+Shift+S`) dovolí zvolit jiný soubor. Formát výstupu se řídí
   příponou (`.json` = pole objektů, `.jsonl` = jeden objekt na řádek).

Před uložením se kontroluje vyplnění povinných polí, kladné rozměry a
duplicitní klíče. Pole `popis` se edituje jako zdrojový text (u opatření HTML)
a prázdná volitelná pole se ukládají jako `null`.

## Testy

```bash
cd desktop
uv run pytest
```
