"""Jednoduchý GUI editor statických dat (opatření, vlastnosti, jednotky, vazby)."""

from __future__ import annotations

from pathlib import Path

from PyQt6.QtCore import Qt
from PyQt6.QtWidgets import (
    QApplication,
    QDoubleSpinBox,
    QFileDialog,
    QFormLayout,
    QHBoxLayout,
    QLabel,
    QLineEdit,
    QListWidget,
    QMainWindow,
    QMessageBox,
    QPushButton,
    QScrollArea,
    QSizePolicy,
    QSpinBox,
    QSplitter,
    QTextEdit,
    QToolBar,
    QVBoxLayout,
    QWidget,
)

from .models import (
    Dataset,
    DatasetError,
    FieldKind,
    FieldSpec,
    load_dataset,
    new_record,
    record_label,
    save_dataset,
)

DEFAULT_DATA_DIR = Path(__file__).resolve().parents[3] / "html" / "data"
FILE_FILTER = "Datové soubory (*.v3.json *.json *.jsonl);;Všechny soubory (*)"
SEARCH_STEP = 0.1


class MainWindow(QMainWindow):
    def __init__(self) -> None:
        super().__init__()
        self._dataset: Dataset | None = None
        self._field_widgets: dict[str, QWidget] = {}
        self._building_form = False
        self._dirty = False

        self._setup_ui()
        self._set_enabled(False)
        self._update_title()
        self._update_info()

    # ---------------------------------------------------------------- UI setup

    def _setup_ui(self) -> None:
        self.setWindowTitle("Editor dat hrází")
        self.resize(1050, 700)

        toolbar = QToolBar("Soubor", self)
        toolbar.setMovable(False)
        self._open_action = toolbar.addAction("Otevřít…", self.open_file)
        self._save_action = toolbar.addAction("Uložit", self.save_file)
        self._save_as_action = toolbar.addAction("Uložit jako…", self.save_file_as)
        self._open_action.setShortcut("Ctrl+O")
        self._save_action.setShortcut("Ctrl+S")
        self._save_as_action.setShortcut("Ctrl+Shift+S")
        self.addToolBar(toolbar)

        self._info_label = QLabel("Žádný soubor otevřen")
        self._info_label.setWordWrap(True)

        self._list = QListWidget()
        self._list.currentRowChanged.connect(self._select_record)

        form_container = QWidget()
        form_container.setSizePolicy(QSizePolicy.Policy.Expanding, QSizePolicy.Policy.Expanding)
        self._form_root_layout = QVBoxLayout(form_container)
        self._form_root_layout.setContentsMargins(8, 8, 8, 8)
        form_scroll = QScrollArea()
        form_scroll.setWidgetResizable(True)
        form_scroll.setWidget(form_container)

        splitter = QSplitter(Qt.Orientation.Horizontal)
        splitter.addWidget(self._list)
        splitter.addWidget(form_scroll)
        splitter.setSizes((330, 700))

        self._add_button = QPushButton("Přidat záznam")
        self._add_button.clicked.connect(self.add_record)
        self._remove_button = QPushButton("Smazat záznam")
        self._remove_button.clicked.connect(self.remove_record)

        buttons = QHBoxLayout()
        buttons.addStretch(1)
        buttons.addWidget(self._add_button)
        buttons.addWidget(self._remove_button)

        central = QWidget()
        layout = QVBoxLayout(central)
        layout.addWidget(self._info_label)
        layout.addWidget(splitter, stretch=1)
        layout.addLayout(buttons)
        self.setCentralWidget(central)
        self.statusBar().showMessage("Otevřete soubor *.v3.json nebo *.jsonl.")

    def _set_enabled(self, enabled: bool) -> None:
        self._save_action.setEnabled(enabled)
        self._save_as_action.setEnabled(enabled)
        self._add_button.setEnabled(enabled)
        self._remove_button.setEnabled(enabled)
        self._list.setEnabled(enabled)

    # ------------------------------------------------------------- Formulář

    def _make_widget(self, spec: FieldSpec) -> QWidget:
        if spec.kind is FieldKind.INTEGER:
            widget = QSpinBox()
            widget.setRange(1, 2_147_483_647)
            return widget
        if spec.kind is FieldKind.DECIMAL:
            widget = QDoubleSpinBox()
            widget.setDecimals(6)
            widget.setRange(spec.minimum if spec.minimum is not None else 0.0, 1_000_000_000.0)
            widget.setSingleStep(SEARCH_STEP)
            return widget
        if spec.multiline:
            widget = QTextEdit()
            widget.setAcceptRichText(False)
            widget.setMinimumHeight(180)
            widget.setSizePolicy(QSizePolicy.Policy.Expanding, QSizePolicy.Policy.Expanding)
            return widget
        return QLineEdit()

    def _clear_form(self) -> None:
        """Odstraní z formuláře všechny widgety i vložené layouty."""
        while self._form_root_layout.count():
            item = self._form_root_layout.takeAt(0)
            child_layout = item.layout()
            while child_layout is not None and child_layout.count():
                child_item = child_layout.takeAt(0)
                child_widget = child_item.widget()
                if child_widget is not None:
                    child_widget.deleteLater()
            widget = item.widget()
            if widget is not None:
                widget.deleteLater()
        self._field_widgets.clear()

    def _rebuild_form(self) -> None:
        self._clear_form()
        if self._dataset is None:
            return

        fields_layout: QFormLayout | None = None
        for spec in self._dataset.schema.fields:
            widget = self._make_widget(spec)
            self._field_widgets[spec.name] = widget

            if spec.multiline:
                # Delší text (zejména HTML popis opatření) dostane celou šířku
                # a zbylou výšku formuláře; při změně velikosti okna se roztáhne.
                fields_layout = None
                label = QLabel(spec.label)
                label.setBuddy(widget)
                self._form_root_layout.addWidget(label)
                self._form_root_layout.addWidget(widget, stretch=1)
            else:
                if fields_layout is None:
                    fields_layout = QFormLayout()
                    fields_layout.setFieldGrowthPolicy(QFormLayout.FieldGrowthPolicy.AllNonFixedFieldsGrow)
                    self._form_root_layout.addLayout(fields_layout)
                fields_layout.addRow(spec.label, widget)

            if isinstance(widget, (QSpinBox, QDoubleSpinBox)):
                widget.valueChanged.connect(self._on_field_changed)
            else:
                widget.textChanged.connect(self._on_field_changed)

    def _collect_current_record(self) -> dict[str, object]:
        record: dict[str, object] = {}
        for name, widget in self._field_widgets.items():
            if isinstance(widget, (QSpinBox, QDoubleSpinBox)):
                record[name] = widget.value()
            elif isinstance(widget, QTextEdit):
                record[name] = widget.toPlainText()
            else:
                record[name] = widget.text()
        return record

    def _select_record(self, row: int) -> None:
        if self._dataset is None:
            return

        self._building_form = True
        record = self._dataset.records[row] if 0 <= row < len(self._dataset.records) else {}
        for spec in self._dataset.schema.fields:
            widget = self._field_widgets[spec.name]
            value = record.get(spec.name)
            if isinstance(widget, QSpinBox):
                widget.setValue(int(value) if value is not None else 1)
            elif isinstance(widget, QDoubleSpinBox):
                widget.setValue(float(value) if value is not None else (spec.minimum or 0.0))
            elif isinstance(widget, QTextEdit):
                widget.setPlainText("" if value is None else str(value))
            else:
                widget.setText("" if value is None else str(value))
        self._building_form = False
        self._remove_button.setEnabled(row >= 0)

    def _on_field_changed(self) -> None:
        if self._building_form or self._dataset is None:
            return
        row = self._list.currentRow()
        if row < 0:
            return
        record = self._collect_current_record()
        self._dataset.records[row] = record
        self._list.item(row).setText(record_label(self._dataset.schema, record))
        self._mark_dirty()

    # ------------------------------------------------------------ Seznam/test

    def _refresh_list(self, select: int | None = None) -> None:
        if self._dataset is None:
            self._list.clear()
            return

        self._list.blockSignals(True)
        self._list.clear()
        for record in self._dataset.records:
            self._list.addItem(record_label(self._dataset.schema, record))
        if select is not None and 0 <= select < self._list.count():
            self._list.setCurrentRow(select)
        elif self._list.count():
            self._list.setCurrentRow(0)
        else:
            self._list.setCurrentRow(-1)
        self._list.blockSignals(False)
        self._select_record(self._list.currentRow())
        self._update_info()

    # ------------------------------------------------------------ Akce/soubor

    def _confirm_discard(self) -> bool:
        if not self._dirty:
            return True
        answer = QMessageBox.question(
            self,
            "Neuložené změny",
            "Soubor má neuložené změny. Chcete je zahodit?",
            QMessageBox.StandardButton.Yes | QMessageBox.StandardButton.No,
            QMessageBox.StandardButton.No,
        )
        return answer == QMessageBox.StandardButton.Yes

    def _mark_dirty(self) -> None:
        self._dirty = True
        self._update_title()

    def _update_title(self) -> None:
        name = self._dataset.path.name if self._dataset else "bez souboru"
        prefix = "*" if self._dirty else ""
        self.setWindowTitle(f"{prefix}{name} — Editor dat hrází")

    def _update_info(self) -> None:
        if self._dataset is None:
            self._info_label.setText("Žádný soubor otevřen")
            return
        self._info_label.setText(
            f"Typ souboru: {self._dataset.schema.label} · "
            f"Záznamů: {len(self._dataset.records)} · "
            f"Soubor: {self._dataset.path}"
        )

    def open_file(self) -> None:
        if not self._confirm_discard():
            return

        start_dir = DEFAULT_DATA_DIR if DEFAULT_DATA_DIR.is_dir() else Path.home()
        filename, _ = QFileDialog.getOpenFileName(self, "Otevřít datový soubor", str(start_dir), FILE_FILTER)
        if not filename:
            return

        try:
            dataset = load_dataset(Path(filename))
        except DatasetError as exc:
            QMessageBox.critical(self, "Soubor nelze otevřít", str(exc))
            return

        self._dataset = dataset
        self._dirty = False
        self._rebuild_form()
        self._refresh_list(select=0 if dataset.records else None)
        self._set_enabled(True)
        self._update_title()
        self.statusBar().showMessage(f"Načteno: {dataset.path.name}", 4000)

    def save_file(self) -> None:
        if self._dataset is None:
            return
        try:
            save_dataset(self._dataset, self._dataset.records)
        except DatasetError as exc:
            QMessageBox.critical(self, "Soubor nelze uložit", str(exc))
            return
        self._dirty = False
        self._update_title()
        self.statusBar().showMessage(f"Uloženo: {self._dataset.path.name}", 4000)

    def save_file_as(self) -> None:
        if self._dataset is None:
            return
        filename, _ = QFileDialog.getSaveFileName(
            self,
            "Uložit soubor jako",
            str(self._dataset.path),
            "JSON (*.json *.v3.json);;JSONL (*.jsonl)",
        )
        if not filename:
            return
        target = Path(filename)
        try:
            save_dataset(self._dataset, self._dataset.records, target)
        except DatasetError as exc:
            QMessageBox.critical(self, "Soubor nelze uložit", str(exc))
            return

        self._dataset.path = target
        self._dataset.jsonl = target.suffix.lower() == ".jsonl"
        self._dirty = False
        self._update_title()
        self._update_info()
        self.statusBar().showMessage(f"Uloženo jako: {target.name}", 4000)

    def add_record(self) -> None:
        if self._dataset is None:
            return
        record = new_record(self._dataset.schema, self._dataset.records)
        self._dataset.records.append(record)
        self._refresh_list(select=len(self._dataset.records) - 1)
        self._mark_dirty()

    def remove_record(self) -> None:
        if self._dataset is None:
            return
        row = self._list.currentRow()
        if row < 0:
            return
        label = self._list.item(row).text()
        answer = QMessageBox.question(
            self,
            "Smazat záznam",
            f"Opravdu chcete smazat záznam „{label}“?",
            QMessageBox.StandardButton.Yes | QMessageBox.StandardButton.No,
            QMessageBox.StandardButton.No,
        )
        if answer != QMessageBox.StandardButton.Yes:
            return

        del self._dataset.records[row]
        self._refresh_list(select=min(row, len(self._dataset.records) - 1) if self._dataset.records else None)
        self._mark_dirty()

    def closeEvent(self, event) -> None:  # noqa: N802 - název vyžaduje Qt
        if not self._confirm_discard():
            event.ignore()
            return
        event.accept()


def main(argv: list[str] | None = None) -> int:
    app = QApplication(argv if argv is not None else [])
    app.setApplicationName("Editor dat hrází")
    window = MainWindow()
    window.show()
    return app.exec()
