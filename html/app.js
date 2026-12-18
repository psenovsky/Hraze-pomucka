/**
 * Pomůcka pro volbu protipovodňových opatření - v3 (statická, client-side)
 *
 * Výpočetní jádro je portované z vypocet2.php:
 * - počet bloků = ceil(výška / blok_vyska) * ceil(délka / blok_sirka)
 * - potřeby na blok se berou z vazby opatření–vlastnost
 * - škálované potřeby = kvantifikace * počet_bloků
 * - výjimka: položka "Čas" se neškáluje
 * - zobrazují se jen opatření splňující max_vyska >= zadaná výška
 *
 * Data: statické JSON soubory v ./data/*.v3.json (odvozené z phpMyAdmin exportů).
 * Pole `popis` je důvěryhodný HTML spravovaný autory (viz AGENTS.md) a je vykresleno
 * jako innerHTML. Neověřený/uživatelský obsah do popisu nevkládat.
 */
(function () {
  'use strict';

  var DATA_FILES = {
    opatreni: 'data/opatreni.v3.json',
    vlastnosti: 'data/vlastnosti.v3.json',
    jednotky: 'data/jednotky.v3.json',
    vazby: 'data/opatrenivlastnosti.v3.json'
  };

  var state = {
    opatreni: [],
    vlastnostiById: {},
    jednotkyById: {},
    vazbyByOpatreni: {}
  };

  // ---------- utilities ----------

  function $(id) {
    return document.getElementById(id);
  }

  function escapeHtml(str) {
    return String(str)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#39;');
  }

  function parseDecimalInput(value) {
    // Accept decimal comma and decimal dot, trim whitespace.
    var s = String(value == null ? '' : value).trim().replace(/\s+/g, '');
    if (s === '') return NaN;
    // Allow only a simple decimal number (optional sign not needed, but harmless to reject).
    if (!/^[0-9]+([.,][0-9]+)?$/.test(s)) return NaN;
    return parseFloat(s.replace(',', '.'));
  }

  function formatNumber(n) {
    if (!isFinite(n)) return '';
    // Keep reasonable precision; avoid floating noise like 1.2000000000000002.
    var rounded = Math.round(n * 1000000) / 1000000;
    var s = String(rounded);
    // Use Czech decimal comma for display.
    return s.replace('.', ',');
  }

  function showError(msg) {
    var el = $('form-error');
    el.textContent = msg;
    el.className = 'message error';
  }

  function clearError() {
    var el = $('form-error');
    el.textContent = '';
    el.className = 'message';
  }

  function fetchJson(url) {
    return fetch(url, { cache: 'no-cache' }).then(function (res) {
      if (!res.ok) {
        throw new Error('Nepodařilo se načíst ' + url + ' (HTTP ' + res.status + ').');
      }
      return res.json();
    });
  }

  // ---------- data loading ----------

  function loadData() {
    return Promise.all([
      fetchJson(DATA_FILES.opatreni),
      fetchJson(DATA_FILES.vlastnosti),
      fetchJson(DATA_FILES.jednotky),
      fetchJson(DATA_FILES.vazby)
    ]).then(function (results) {
      var opatreni = results[0];
      var vlastnosti = results[1];
      var jednotky = results[2];
      var vazby = results[3];

      state.opatreni = opatreni.slice().sort(function (a, b) {
        return Number(a.IDOpatreni) - Number(b.IDOpatreni);
      });

      state.vlastnostiById = {};
      vlastnosti.forEach(function (v) {
        state.vlastnostiById[v.IDVlastnosti] = v;
      });

      state.jednotkyById = {};
      jednotky.forEach(function (j) {
        state.jednotkyById[j.IDJednotka] = j;
      });

      state.vazbyByOpatreni = {};
      vazby.forEach(function (vazba) {
        var id = vazba.IDOpatreni;
        if (!state.vazbyByOpatreni[id]) state.vazbyByOpatreni[id] = [];
        state.vazbyByOpatreni[id].push(vazba);
      });

      // Keep linkage order stable by property id (matches typical DB order / predictable output).
      Object.keys(state.vazbyByOpatreni).forEach(function (id) {
        state.vazbyByOpatreni[id].sort(function (a, b) {
          return Number(a.IDVlastnosti) - Number(b.IDVlastnosti);
        });
      });
    });
  }

  // ---------- UI ----------

  function populateSelect() {
    var select = $('opatreni');
    select.innerHTML = '';

    var placeholder = document.createElement('option');
    placeholder.value = '';
    placeholder.textContent = '— Vyberte typ opatření —';
    select.appendChild(placeholder);

    state.opatreni.forEach(function (o) {
      var opt = document.createElement('option');
      opt.value = String(o.IDOpatreni);
      opt.textContent = o.nazev;
      select.appendChild(opt);
    });
  }

  function getSelectedOpatreni() {
    var id = parseInt($('opatreni').value, 10);
    if (!id) return null;
    for (var i = 0; i < state.opatreni.length; i++) {
      if (Number(state.opatreni[i].IDOpatreni) === id) return state.opatreni[i];
    }
    return null;
  }

  function renderOpatreniMeta(o) {
    var el = $('opatreni-meta');
    if (!o) {
      el.textContent = '';
      return;
    }
    var parts = [];
    parts.push('blok: ' + formatNumber(o.blok_sirka) + ' m (šířka) × ' + formatNumber(o.blok_vyska) + ' m (výška)');
    parts.push('max. výška opatření: ' + formatNumber(o.max_vyska) + ' m');
    el.textContent = parts.join(' · ');
  }

  function renderDoc(o) {
    var el = $('doc');
    if (!o) {
      el.innerHTML = '<p class="muted">Dokumentace se zobrazí po výběru opatření.</p>';
      return;
    }
    var html = '<div class="doc-content">';
    html += '<h3>' + escapeHtml(o.nazev) + '</h3>';
    // `popis` is trusted author-managed HTML (from the original DB). Render as HTML.
    // Do NOT use this for untrusted/user-supplied content.
    html += (o.popis ? o.popis : '<p class="muted">K tomuto opatření není k dispozici popis.</p>');
    html += '</div>';
    el.innerHTML = html;
  }

  function getNeedsForOpatreni(opatreniId) {
    var vazby = state.vazbyByOpatreni[opatreniId] || [];
    return vazby.map(function (vazba) {
      var vlastnost = state.vlastnostiById[vazba.IDVlastnosti];
      var jednotka = vlastnost ? state.jednotkyById[vlastnost.IDJednotka] : null;
      return {
        vlastnost: vlastnost ? vlastnost.vlastnost : ('ID ' + vazba.IDVlastnosti),
        jednotka: jednotka ? jednotka.nazev : '',
        kvantifikace: Number(vazba.kvantifikace)
      };
    });
  }

  function compute(opatreni, delka, vyska) {
    // Port of vypocet2.php
    var blokyVyska = Math.ceil(vyska / Number(opatreni.blok_vyska));
    var blokySirka = Math.ceil(delka / Number(opatreni.blok_sirka));
    var bloky = blokyVyska * blokySirka;
    var projektovanaVyska = blokyVyska * Number(opatreni.blok_vyska);
    var projektovanaDelka = blokySirka * Number(opatreni.blok_sirka);

    var needs = getNeedsForOpatreni(opatreni.IDOpatreni).map(function (n) {
      var scaled = (n.vlastnost === 'Čas') ? n.kvantifikace : (n.kvantifikace * bloky);
      return {
        vlastnost: n.vlastnost,
        jednotka: n.jednotka,
        perBlock: n.kvantifikace,
        scaled: scaled,
        isTime: n.vlastnost === 'Čas'
      };
    });

    return {
      opatreni: opatreni,
      bloky: bloky,
      blokyVyska: blokyVyska,
      blokySirka: blokySirka,
      projektovanaVyska: projektovanaVyska,
      projektovanaDelka: projektovanaDelka,
      needs: needs
    };
  }

  function renderNeedsList(needs, field) {
    if (!needs || needs.length === 0) {
      return '<p class="empty">Pro toto opatření nejsou evidované žádné položky.</p>';
    }
    var html = '<ul>';
    needs.forEach(function (n) {
      var value = (field === 'perBlock') ? n.perBlock : n.scaled;
      var label = escapeHtml(n.vlastnost) + ': ' + formatNumber(value);
      if (n.jednotka) label += ' ' + escapeHtml(n.jednotka);
      html += '<li>' + label + '</li>';
    });
    html += '</ul>';
    return html;
  }

  function renderResult(calc, inputVyska, inputDelka) {
    var o = calc.opatreni;
    var html = '';
    html += '<div class="result-block">';
    html += '<div class="result-summary">';
    html += '<h3>' + escapeHtml(o.nazev) + '</h3>';
    html += '<p><strong>Projektovaná výška hráze:</strong> ' + formatNumber(calc.projektovanaVyska) + ' m'
      + ' <span class="muted">(zadaná: ' + formatNumber(inputVyska) + ' m)</span></p>';
    html += '<p><strong>Projektovaná délka hráze:</strong> ' + formatNumber(calc.projektovanaDelka) + ' m'
      + ' <span class="muted">(zadaná: ' + formatNumber(inputDelka) + ' m)</span></p>';
    html += '<p><strong>Počet bloků:</strong> ' + formatNumber(calc.bloky)
      + ' <span class="muted">(šířka bloku: ' + formatNumber(o.blok_sirka) + ' m, výška bloku: ' + formatNumber(o.blok_vyska) + ' m)</span></p>';
    if (Number(o.max_vyska) < inputVyska) {
      // Should not happen because of validation, but keep safe.
      html += '<p class="notice-warn">Pozor: zadaná výška přesahuje maximální výšku tohoto opatření (' + formatNumber(o.max_vyska) + ' m).</p>';
    }
    if (calc.projektovanaVyska !== inputVyska || calc.projektovanaDelka !== inputDelka) {
      html += '<p class="note">Projektované rozměry jsou zaokrouhleny nahoru na celé násobky bloku (stejně jako v původním výpočtu).</p>';
    }
    html += '</div>';

    html += '<table class="needs">';
    html += '<thead><tr>';
    html += '<th>Zdrojové potřeby na blok</th>';
    html += '<th>Škálované potřeby na mobilní systém<span class="sub">předpoklad souběžně probíhající stavby bloků</span></th>';
    html += '</tr></thead>';
    html += '<tbody><tr>';
    html += '<td data-label="Zdrojové potřeby na blok">' + renderNeedsList(calc.needs, 'perBlock') + '</td>';
    html += '<td data-label="Škálované potřeby na mobilní systém">' + renderNeedsList(calc.needs, 'scaled') + '</td>';
    html += '</tr></tbody></table>';
    html += '</div>';

    $('result').innerHTML = html;
  }

  function onOpatreniChange() {
    var o = getSelectedOpatreni();
    renderOpatreniMeta(o);
    renderDoc(o);
    clearError();
    // When a type is selected, keep last result but make it clear inputs apply to selected type.
    // No automatic recalculation unless the form was already validly calculated and inputs exist.
    var delka = parseDecimalInput($('delka').value);
    var vyska = parseDecimalInput($('vyska').value);
    if (o && isFinite(delka) && delka > 0 && isFinite(vyska) && vyska > 0) {
      // Auto-recalculate to reflect "Změna typu opatření..." should update.
      handleCalculate(false);
    }
  }

  function handleCalculate(showNoSelectionMessage) {
    clearError();
    var o = getSelectedOpatreni();
    if (!o) {
      if (showNoSelectionMessage) {
        showError('Vyberte typ protipovodňového opatření.');
      }
      return;
    }

    var delkaRaw = $('delka').value;
    var vyskaRaw = $('vyska').value;
    var delka = parseDecimalInput(delkaRaw);
    var vyska = parseDecimalInput(vyskaRaw);

    if (!isFinite(vyska) || !isFinite(delka)) {
      showError('Zadané parametry výpočtu nejsou platné desetinné číslo. Použijte číslo (např. 1,5 nebo 1.5).');
      $('result').innerHTML = '<p class="muted">Výpočet nelze provést kvůli neplatnému zadání.</p>';
      return;
    }
    if (delka <= 0 || vyska <= 0) {
      showError('Délka i výška hráze musí být kladná čísla větší než nula.');
      $('result').innerHTML = '<p class="muted">Výpočet nelze provést kvůli neplatnému zadání.</p>';
      return;
    }

    // Filter/guard: only measures satisfying max_vyska >= entered height.
    if (Number(o.max_vyska) < vyska) {
      showError('Vybrané opatření umožňuje maximální výšku ' + formatNumber(o.max_vyska)
        + ' m, ale zadaná výška je ' + formatNumber(vyska) + ' m. Zvolte jiné opatření nebo nižší výšku.');
      $('result').innerHTML = '<p class="muted">Pro zadanou výšku není vybrané opatření použitelné.</p>';
      return;
    }

    var calc = compute(o, delka, vyska);
    renderResult(calc, vyska, delka);
  }

  function bindEvents() {
    $('opatreni').addEventListener('change', onOpatreniChange);
    $('calc-form').addEventListener('submit', function (e) {
      e.preventDefault();
      handleCalculate(true);
    });

    // Recalculate on input change when a valid selection exists (convenient, keeps result fresh).
    ['delka', 'vyska'].forEach(function (id) {
      $(id).addEventListener('change', function () {
        var o = getSelectedOpatreni();
        if (o && parseDecimalInput($('delka').value) > 0 && parseDecimalInput($('vyska').value) > 0) {
          handleCalculate(false);
        }
      });
    });
  }

  function showLoadError(err) {
    var msg = (err && err.message) ? err.message : String(err);
    $('opatreni').innerHTML = '<option value="">Data se nepodařilo načíst</option>';
    $('result').innerHTML = '<p class="message error" style="display:block">Nepodařilo se načíst data aplikace. '
      + escapeHtml(msg)
      + '<br><span class="muted">Ověřte, že soubory <code>data/*.v3.json</code> jsou dostupné (stránku je nutné otevřít přes webový server, ne přímo jako soubor bez serveru).</span></p>';
    $('doc').innerHTML = '<p class="muted">Dokumentace není dostupná bez načtených dat.</p>';
  }

  // ---------- init ----------

  function init() {
    bindEvents();
    loadData().then(function () {
      populateSelect();
      // Select first measure by default for convenience.
      if (state.opatreni.length > 0) {
        $('opatreni').value = String(state.opatreni[0].IDOpatreni);
        onOpatreniChange();
      } else {
        $('opatreni').innerHTML = '<option value="">Žádná opatření v datech</option>';
      }
    }).catch(showLoadError);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
