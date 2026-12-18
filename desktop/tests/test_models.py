from pathlib import Path

import pytest

from desktop.models import (
    Dataset,
    DatasetError,
    detect_schema,
    load_dataset,
    new_record,
    save_dataset,
    validate_record,
)

DATA_DIR = Path(__file__).resolve().parents[2] / "html" / "data"


@pytest.mark.parametrize(
    ("filename", "key", "count"),
    [
        ("opatreni.v3.json", "opatreni", 27),
        ("vlastnosti.v3.json", "vlastnosti", 38),
        ("jednotky.v3.json", "jednotky", 6),
        ("opatrenivlastnosti.v3.json", "opatrenivlastnosti", 126),
    ],
)
def test_load_and_detect(filename: str, key: str, count: int) -> None:
    dataset = load_dataset(DATA_DIR / filename)
    assert dataset.schema.key == key
    assert len(dataset.records) == count
    assert not dataset.jsonl


def test_load_jsonl(tmp_path: Path) -> None:
    source = load_dataset(DATA_DIR / "jednotky.v3.json")
    target = tmp_path / "jednotky.jsonl"
    save_dataset(source, source.records, target)

    dataset = load_dataset(target)
    assert dataset.schema.key == "jednotky"
    assert dataset.jsonl
    assert len(dataset.records) == 6


def test_detect_schema_with_optional_field_missing() -> None:
    schema = detect_schema([{"IDVlastnosti": 1, "vlastnost": "Pytel", "IDJednotka": 1}])
    assert schema.key == "vlastnosti"


def test_detect_schema_rejects_unknown() -> None:
    with pytest.raises(DatasetError):
        detect_schema([{"neocekavane": True}])


def test_save_json_roundtrip(tmp_path: Path) -> None:
    dataset = load_dataset(DATA_DIR / "jednotky.v3.json")
    target = tmp_path / "jednotky.v3.json"
    save_dataset(dataset, dataset.records, target)

    loaded = load_dataset(target)
    assert loaded.schema.key == "jednotky"
    assert loaded.records == dataset.records
    assert target.read_text(encoding="utf-8").startswith("[\n")


def test_save_jsonl_roundtrip(tmp_path: Path) -> None:
    dataset = load_dataset(DATA_DIR / "jednotky.v3.json")
    target = tmp_path / "jednotky.jsonl"
    save_dataset(dataset, dataset.records, target)

    assert len(target.read_text(encoding="utf-8").splitlines()) == 6
    loaded = load_dataset(target)
    assert loaded.jsonl
    assert loaded.records == dataset.records


def test_new_record_generates_id() -> None:
    dataset = load_dataset(DATA_DIR / "jednotky.v3.json")
    record = new_record(dataset.schema, dataset.records)
    assert record["IDJednotka"] == 8
    assert record["nazev"] is None


def test_new_relation_uses_unused_pair() -> None:
    dataset = load_dataset(DATA_DIR / "opatrenivlastnosti.v3.json")
    record = new_record(dataset.schema, dataset.records)
    used = {(row["IDOpatreni"], row["IDVlastnosti"]) for row in dataset.records}
    assert (record["IDOpatreni"], record["IDVlastnosti"]) not in used


def test_new_record_can_be_saved_after_filling_text(tmp_path: Path) -> None:
    dataset = load_dataset(DATA_DIR / "jednotky.v3.json")
    record = new_record(dataset.schema, dataset.records)
    record["nazev"] = "kg"
    target = tmp_path / "jednotky.v3.json"
    save_dataset(dataset, dataset.records + [record], target)
    assert load_dataset(target).records[-1] == {"IDJednotka": 8, "nazev": "kg"}


def test_validation_rejects_missing_required_value() -> None:
    dataset = load_dataset(DATA_DIR / "jednotky.v3.json")
    with pytest.raises(DatasetError, match="povinné"):
        save_dataset(dataset, [{"IDJednotka": 1, "nazev": ""}])


def test_validation_rejects_duplicate_ids() -> None:
    dataset = Dataset(
        path=DATA_DIR / "jednotky.v3.json",
        schema=detect_schema([{"IDJednotka": 1, "nazev": "ks"}]),
        records=[{"IDJednotka": 1, "nazev": "ks"}, {"IDJednotka": 1, "nazev": "t"}],
        jsonl=False,
    )
    with pytest.raises(DatasetError, match="duplicitní"):
        save_dataset(dataset, dataset.records)


def test_optional_empty_text_is_saved_as_null() -> None:
    dataset = load_dataset(DATA_DIR / "vlastnosti.v3.json")
    record = validate_record(dataset.schema, {"IDVlastnosti": 1, "vlastnost": "Pytel", "IDJednotka": 1, "popis": "  "})
    assert record["popis"] is None
