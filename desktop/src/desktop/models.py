"""Čtení, zápis a validace datových souborů v3 pro editor hrází."""

from __future__ import annotations

import json
import math
from dataclasses import dataclass
from enum import Enum
from pathlib import Path
from typing import Any, Callable


class DatasetError(Exception):
    """Neplatný nebo nepodporovaný datový soubor."""


class FieldKind(Enum):
    INTEGER = "integer"
    DECIMAL = "decimal"
    TEXT = "text"


@dataclass(frozen=True)
class FieldSpec:
    name: str
    label: str
    kind: FieldKind
    required: bool = True
    minimum: float | None = None
    multiline: bool = False
    default: Any = None


@dataclass(frozen=True)
class DatasetSchema:
    key: str
    label: str
    fields: tuple[FieldSpec, ...]
    unique_fields: tuple[str, ...]
    describe: Callable[[dict[str, Any]], str]

    @property
    def keys(self) -> frozenset[str]:
        return frozenset(field.name for field in self.fields)

    @property
    def id_field(self) -> str | None:
        """Jednosloupcový klíč, pro který lze vygenerovat nové ID."""
        if len(self.unique_fields) == 1 and self.unique_fields[0] in self.keys:
            return self.unique_fields[0]
        return None

    def field(self, name: str) -> FieldSpec:
        return next(field for field in self.fields if field.name == name)


def _show(value: Any) -> str:
    """Lidsky čitelné číslo bez zbytečného .0."""
    if isinstance(value, float) and value.is_integer():
        return str(int(value))
    return "" if value is None else str(value)


SCHEMAS: tuple[DatasetSchema, ...] = (
    DatasetSchema(
        key="opatreni",
        label="Opatření",
        fields=(
            FieldSpec("IDOpatreni", "ID opatření", FieldKind.INTEGER, minimum=1),
            FieldSpec("nazev", "Název opatření", FieldKind.TEXT),
            FieldSpec("blok_sirka", "Šířka bloku (m)", FieldKind.DECIMAL, minimum=1e-6, default=1.0),
            FieldSpec("blok_vyska", "Výška bloku (m)", FieldKind.DECIMAL, minimum=1e-6, default=1.0),
            FieldSpec("max_vyska", "Maximální výška hráze (m)", FieldKind.DECIMAL, minimum=1e-6, default=1.0),
            FieldSpec("popis", "Popis (HTML)", FieldKind.TEXT, required=False, multiline=True, default=None),
        ),
        unique_fields=("IDOpatreni",),
        describe=lambda record: f"{_show(record.get('IDOpatreni'))}: {_show(record.get('nazev'))}",
    ),
    DatasetSchema(
        key="vlastnosti",
        label="Vlastnosti",
        fields=(
            FieldSpec("IDVlastnosti", "ID vlastnosti", FieldKind.INTEGER, minimum=1),
            FieldSpec("vlastnost", "Název vlastnosti", FieldKind.TEXT),
            FieldSpec("IDJednotka", "ID jednotky", FieldKind.INTEGER, minimum=1, default=1),
            FieldSpec("popis", "Popis", FieldKind.TEXT, required=False, multiline=True, default=None),
        ),
        unique_fields=("IDVlastnosti",),
        describe=lambda record: f"{_show(record.get('IDVlastnosti'))}: {_show(record.get('vlastnost'))}",
    ),
    DatasetSchema(
        key="jednotky",
        label="Jednotky",
        fields=(
            FieldSpec("IDJednotka", "ID jednotky", FieldKind.INTEGER, minimum=1),
            FieldSpec("nazev", "Název jednotky", FieldKind.TEXT),
        ),
        unique_fields=("IDJednotka",),
        describe=lambda record: f"{_show(record.get('IDJednotka'))}: {_show(record.get('nazev'))}",
    ),
    DatasetSchema(
        key="opatrenivlastnosti",
        label="Vazby opatření – vlastnosti",
        fields=(
            FieldSpec("IDOpatreni", "ID opatření", FieldKind.INTEGER, minimum=1, default=1),
            FieldSpec("IDVlastnosti", "ID vlastnosti", FieldKind.INTEGER, minimum=1, default=1),
            FieldSpec("kvantifikace", "Kvantifikace", FieldKind.DECIMAL, minimum=0, default=0.0),
        ),
        unique_fields=("IDOpatreni", "IDVlastnosti"),
        describe=lambda record: (
            f"{_show(record.get('IDOpatreni'))} → {_show(record.get('IDVlastnosti'))}: "
            f"{_show(record.get('kvantifikace'))}"
        ),
    ),
)


@dataclass
class Dataset:
    path: Path
    schema: DatasetSchema
    records: list[dict[str, Any]]
    jsonl: bool


def detect_schema(records: list[dict[str, Any]]) -> DatasetSchema:
    """Určí typ souboru z klíčů záznamů, ne z jeho názvu."""
    if not records:
        raise DatasetError("Soubor neobsahuje žádné záznamy, nelze určit jeho typ.")

    keys = frozenset().union(*(record.keys() for record in records))
    for schema in SCHEMAS:
        if keys == schema.keys:
            return schema

    # Chybí-li volitelné pole (např. popis), zkusíme najít jediné sedící schéma.
    candidates = [schema for schema in SCHEMAS if keys <= schema.keys]
    if len(candidates) == 1:
        return candidates[0]
    if not candidates:
        raise DatasetError(f"Neznámá struktura záznamu: {', '.join(sorted(keys))}.")
    raise DatasetError("Struktura souboru odpovídá více typům, nelze jej jednoznačně určit.")


def _parse_jsonl(text: str, original_error: json.JSONDecodeError) -> list[dict[str, Any]]:
    records: list[dict[str, Any]] = []
    for line_number, line in enumerate(text.splitlines(), start=1):
        line = line.strip()
        if not line:
            continue
        try:
            record = json.loads(line)
        except json.JSONDecodeError as exc:
            raise DatasetError(f"Řádek {line_number} není platné JSON: {exc.msg}.") from exc
        if not isinstance(record, dict):
            raise DatasetError(f"Řádek {line_number} neobsahuje objekt.")
        records.append(record)

    if not records:
        raise DatasetError(f"Soubor není platné JSON pole ani JSONL: {original_error.msg}.")
    return records


def _parse_records(text: str) -> list[dict[str, Any]]:
    try:
        data = json.loads(text)
    except json.JSONDecodeError as exc:
        return _parse_jsonl(text, exc)

    if not isinstance(data, list):
        raise DatasetError("Očekáváno pole záznamů.")
    if not all(isinstance(record, dict) for record in data):
        raise DatasetError("Záznamy musí být objekty.")
    return data


def load_dataset(path: Path) -> Dataset:
    try:
        text = path.read_text(encoding="utf-8")
    except OSError as exc:
        raise DatasetError(f"Soubor nelze načíst: {exc}") from exc

    records = _parse_records(text)
    return Dataset(
        path=path,
        schema=detect_schema(records),
        records=records,
        jsonl=path.suffix.lower() == ".jsonl" or not text.lstrip().startswith("["),
    )


def validate_record(schema: DatasetSchema, values: dict[str, Any]) -> dict[str, Any]:
    """Převede hodnoty z formuláře na očekávané typy a zkontroluje je."""
    result: dict[str, Any] = {}
    for field in schema.fields:
        value = values.get(field.name)

        if field.kind in (FieldKind.INTEGER, FieldKind.DECIMAL):
            if value is None or value == "":
                if field.required:
                    raise ValueError(f"Pole „{field.label}“ je povinné.")
                result[field.name] = None
                continue
            try:
                if field.kind is FieldKind.INTEGER:
                    if isinstance(value, float) and not value.is_integer():
                        raise ValueError
                    number = int(value)
                else:
                    number = float(value)
            except (TypeError, ValueError, OverflowError) as exc:
                raise ValueError(f"Pole „{field.label}“ musí být číslo.") from exc
            if not math.isfinite(number):
                raise ValueError(f"Pole „{field.label}“ musí být konečné číslo.")
            if field.minimum is not None and number < field.minimum:
                raise ValueError(f"Pole „{field.label}“ musí být alespoň {_show(field.minimum)}.")
            if field.kind is FieldKind.DECIMAL and not number.is_integer():
                result[field.name] = number
            else:
                result[field.name] = int(number)
            continue

        text = "" if value is None else str(value).strip()
        if not text:
            if field.required:
                raise ValueError(f"Pole „{field.label}“ je povinné.")
            result[field.name] = None
        else:
            result[field.name] = text
    return result


def validate_records(schema: DatasetSchema, records: list[dict[str, Any]]) -> list[dict[str, Any]]:
    """Validuje všechny záznamy a odhalí duplicitní klíče."""
    cleaned: list[dict[str, Any]] = []
    for index, record in enumerate(records, start=1):
        try:
            cleaned.append(validate_record(schema, record))
        except ValueError as exc:
            raise DatasetError(f"Záznam {index}: {exc}") from exc

    seen: set[tuple[Any, ...]] = set()
    for index, record in enumerate(cleaned, start=1):
        key = tuple(record[name] for name in schema.unique_fields)
        if key in seen:
            names = ", ".join(schema.unique_fields)
            values = ", ".join(_show(part) for part in key)
            raise DatasetError(f"Záznam {index}: duplicitní {names} = {values}.")
        seen.add(key)
    return cleaned


def new_record(schema: DatasetSchema, records: list[dict[str, Any]]) -> dict[str, Any]:
    """Vytvoří prázdný záznam s novým ID (tam, kde má smysl ho vygenerovat)."""
    record = {field.name: field.default for field in schema.fields}
    if schema.id_field:
        record[schema.id_field] = max((int(row[schema.id_field]) for row in records), default=0) + 1
    elif schema.unique_fields == ("IDOpatreni", "IDVlastnosti"):
        # Vazby nemají vlastní ID: nabídněme dosud nepoužitý pár.
        used = {(int(row["IDOpatreni"]), int(row["IDVlastnosti"])) for row in records}
        opatreni_id = max((int(row["IDOpatreni"]) for row in records), default=1)
        vlastnosti_id = 1
        while (opatreni_id, vlastnosti_id) in used:
            vlastnosti_id += 1
        record["IDOpatreni"] = opatreni_id
        record["IDVlastnosti"] = vlastnosti_id
    return record


def save_dataset(dataset: Dataset, records: list[dict[str, Any]], path: Path | None = None) -> Path:
    """Zapíše záznamy ve formátu odpovídajícím příponě souboru."""
    target = path if path is not None else dataset.path
    cleaned = validate_records(dataset.schema, records)

    if target.suffix.lower() == ".jsonl":
        text = "\n".join(json.dumps(row, ensure_ascii=False) for row in cleaned) + "\n"
    else:
        text = json.dumps(cleaned, ensure_ascii=False, indent=2) + "\n"

    try:
        target.write_text(text, encoding="utf-8")
    except OSError as exc:
        raise DatasetError(f"Soubor nelze uložit: {exc}") from exc
    return target


def record_label(schema: DatasetSchema, record: dict[str, Any]) -> str:
    return schema.describe(record)
