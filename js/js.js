//společné proměnné
"use strict";
var xhr = vytvorXHR();	//ovladač XML Http Request

/**
 * funkce clicky provádí rozbalení resp sbalení prvků html stránky,
 * které mají id nastavené v parametru funkce id.
 *
 * @param {STRING} id ID prvku, který se má schovat nebo zobrazit
 * @returns {VOID}
 */
function clicky(id){
  if(document.getElementById(id).className === "collapsed"){
    document.getElementById(id).className = "expanded";
  }else{
    document.getElementById(id).className = "collapsed";
  }
}

/**
 * Funkce zobrazí prvek na stránce identifikovaný pomocí CSS ID
 *
 * @param {STRING} id CSS ID prvku, který má být zobrazen
 * @returns {VOID}
 */
function show(id){
  document.getElementById(id).className = "expanded";
}

/**
 * Funkce skryje prvek na stránce identifikovaný pomocí CSS ID
 *
 * @param {STRING} id CSS ID prvku, který má být skryt
 * @returns {VOID}
 */
function hide(id){
  document.getElementById(id).className = "collapsed";
}

/**
 * funcke se zeptá na hlášení a v případě potvrzení přesměruje browser na
 * zadanou adresu
 *
 * @param {STRING} hlaseni  Otázka, na kterou se ptáme (ano/ne)
 * @param {STRING} adresa   URL adresa i s parametry, kam se v případě potvrzení má přesměrovat prohlížeč
 * @returns {VOID}
 */
function potvrd(hlaseni, adresa){
  pokracovat = confirm(hlaseni);
  if(pokracovat) window.open(adresa, "_self");
}

/**
 * vytvoří XMLHttpRequest nutný pro fungování AJAX
 *
 * @returns {XMLHttpRequest}    vraxí XMLHttpRequest objekt pro manipulaci s AJAX
 */
function vytvorXHR(){
  var xhr;
  try{
    xhr = new XMLHttpRequest();
  }catch(e){
    //pro starší prohlížeče
    var MSXmlVerze = new Array('MSXML2.XMLHttp.6.0', 'MSXML2.XMLHttp.5.0', 'MSXML2.XMLHttp.4.0', 'MSXML2.XMLHttp.3.0', 'MSXML2.XMLHttp.2.0', 'Microsoft.XMLHttp');
    for(var i = 0; i <= MSXmlVerze.length; i++){
      try{
        xhr = new ActiveXObject(MSXmlVerze[i]);
        break;
      }catch(e){ }
    }
  }
  if(!xhr){
    alert("Došlo k chybě při vytváření objektu XMLHttpRequest!");
  }else{
    return xhr;
  }
}

//jmenný prostor metodické pomůcky ke kontrukci hrází
var hraz = {};

hraz.Spolecne = {
  /**
   * událost uložení nového záznamu nebo editace stávajícího
   */
  Save: function(){
    if(xhr.readyState === 4){ //požadavek byl dokončen
      if(xhr.status === 200){ //vše OK - zpracováváme údaje
        try{
          var vysledek = xhr.responseText;
          if(vysledek === "OK"){
            window.location.reload();
          }else{
            alert("Byly nalezeny následující chyby: " + vysledek);
          }
        }catch(e){
          alert("Prostředek selhal, ověřte prosím, že požadované změny byly skutečně provedeny a případně požadavek opakujte.");
        }
      }else{
        alert("Požadovaný prostředek nebylo možné nalézt!");
      }
    }
  }
},

hraz.opatreni = {
  /**
    * ovladač události po kliknutí na editaci opatření nebo nové opatření.
    *
    * @param {STRING} IDOpatreni id opatření, které se má editovat
    * @param {STRING} akce akce, která se má provést (new/edit)
    */
  poKliknuti: function(IDOpatreni, akce){
    if(akce === 'new'){
      document.getElementById('opatreni_hlavicka').innerHTML = "Nové opatření";	//nastavení vzhledu formuláře
      $('#opatreni_send').val('Nový');
      $('#blok_sirka').val('');						//vynulování formuláře
      $('#blok_vyska').val('');
      $('#max_vyska').val('');
      $('#nazev').val('');
      editor.value = '';
      show("edit");
    }else if(akce === 'edit'){
      document.getElementById('opatreni_hlavicka').innerHTML = "Editace opatření";	//nastavení vzhledu formuláře
      document.editace.opatreni_send.value = "Editovat";
      xhr.open("GET", "../xml/opatreni_edit_json.php?IDOpatreni=" + IDOpatreni);
      xhr.onreadystatechange = function(){
        if(xhr.readyState === 4){ //požadavek byl dokončen
          if(xhr.status === 200){ //vše OK - zpracováváme údaje
            try{
              show("edit");
              var vysledek = xhr.responseText;
              var v = JSON.parse(vysledek);
              if(v.stav === "OK"){
                $('#IDOpatreni').val(v.IDOpatreni);
                $('#nazev').val(v.nazev);
                $('#blok_sirka').val(v.blok_sirka);
                $('#blok_vyska').val(v.blok_vyska);
                $('#max_vyska').val(v.max_vyska);
                editor.value = v.popis;
              }
            }catch(e){
              alert("Chyba při čtení odpovědi: " + e.toString());
            }
          }else{
            alert("Požadovaný prostředek nebylo možné nalézt!");
          }
        }
      };
      xhr.send(null);
    }
  },

  /**
   * provede výmaz opatření
   *
   * @param {STRING} hlaseni hlášení, které se má zobrazit při potvrzování
   * @param {STRING} id identifikace opatření, které se má smazat.
   */
  Vymaz: function(hlaseni, id){
    var pokracovat = confirm(hlaseni);
    if(pokracovat){
      xhr.open("GET", "opatreni_del.php?IDOpatreni="+id);
      xhr.onreadystatechange = function(){
        if(xhr.readyState === 4){ //požadavek byl dokončen
          if(xhr.status === 200){ //vše OK - zpracováváme údaje
            try{
              var vysledek = xhr.responseText;
              var v = JSON.parse(vysledek);
              if(v.stav === "OK"){
                $("tr.opatreni" + v.IDJednotky).remove();	//smaže z HTML řádek určený k výmazu
              }else{
                alert("Byly nalezeny následující chyby: " + vysledek);
              }
            }catch(e){
              alert("Výmaz proběhl, není možné aktualizovat tabulku opatření on-the-fly: stiskněte F5 pro znovunačtení aktualizované tabulky." + e.toString());
            }
          }else{
            alert("Požadovaný prostředek nebylo možné nalézt!");
          }
        }
      };
    xhr.send(null);
	}
},

  /**
   * po kliknutí na tlačítko OK nebo nový editace opatření.
   */
  poEditaci: function(){
    var co = $('#opatreni_send').val();
    var IDOpatreni = $('#IDOpatreni').val();
    var nazev = $('#nazev').val();
    var blok_sirka = $('#blok_sirka').val();
    var blok_vyska = $('#blok_vyska').val();
    var max_vyska = $('#max_vyska').val();
    var popis = editor.value;
    var parametry = "co="+co+"&IDOpatreni="+IDOpatreni+"&nazev="+nazev+"&blok_sirka="+blok_sirka+"&blok_vyska="+blok_vyska+"&max_vyska="+max_vyska+"&popis="+encodeURIComponent(popis);
    xhr.open("POST", "opatreni_edit.php");
    xhr.onreadystatechange = hraz.Spolecne.Save;
    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhr.send(parametry);
  }
},

hraz.jednotky = {
  /**
    * ovladač události po kliknutí na editaci jednotky nebo nová jednotka.
    *
    * @param {STRING} IDJednotky id jednotky, které se má editovat
    * @param {STRING} akce akce, která se má provést (new/edit)
    */
  poKliknuti: function(IDJednotky, akce){
    if(akce === 'new'){
      document.getElementById('jednotka_hlavicka').innerHTML = "Nová jednotka";	//nastavení vzhledu formuláře
      document.editace.jednotka_send.value = "Nový";
      document.editace.nazevJednotky.value = "";					//vynulování formuláře
      show("edit");
    }else if(akce === 'edit'){
      document.getElementById('jednotka_hlavicka').innerHTML = "Editace jednotky";	//nastavení vzhledu formuláře
      document.editace.jednotka_send.value = "Editovat";
      xhr.open("GET", "../xml/jednotka_edit_json.php?IDJednotky=" + IDJednotky);
      xhr.onreadystatechange = function(){
        if(xhr.readyState === 4){ //požadavek byl dokončen
          if(xhr.status === 200){ //vše OK - zpracováváme údaje
            try{
              show("edit");
              var vysledek = xhr.responseText;
              var v = JSON.parse(vysledek);
              if(v.stav === "OK"){
                $('#IDJednotky').val(v.IDJednotky);
                $('#nazevJednotky').val(v.nazevJednotky);
              }
            }catch(e){
              alert("Chyba při čtení odpovědi: " + e.toString());
            }
          }else{
            alert("Požadovaný prostředek nebylo možné nalézt!");
          }
        }
      };
      xhr.send(null);
    }
  },

  /**
   * provede výmaz
   *
   * @param {STRING} hlaseni hlášení, které se má zobrazit při potvrzování
   * @param {STRING} id identifikace jednotky, která se má smazat.
   */
  Vymaz: function(hlaseni, id){
    var pokracovat = confirm(hlaseni);
    if(pokracovat){
      xhr.open("GET", "jednotky_del.php?IDJednotky="+id);
      xhr.onreadystatechange = function(){
        if(xhr.readyState === 4){ //požadavek byl dokončen
          if(xhr.status === 200){ //vše OK - zpracováváme údaje
            try{
              var vysledek = xhr.responseText;
              var v = JSON.parse(vysledek);
              if(v.stav === "OK"){
                jQuery("tr.jednotky" + v.IDJednotky).remove();	//smaže z HTML řádek určený k výmazu
              }else{
                alert("Byly nalezeny následující chyby: " + vysledek);
              }
            }catch(e){
              alert("Výmaz proběhl, není možné aktualizovat tabulku jednotek on-the-fly: stiskněte F5 pro znovunačtení aktualizované tabulky." + e.toString());
            }
          }else{
            alert("Požadovaný prostředek nebylo možné nalézt!");
          }
        }
      };
      xhr.send(null);
    }
  },

  /**
   * po kliknutí na tlačítko OK nebo nový editace jednotky.
   */
  poEditaci: function(){
    var co = $('#jednotka_send').val();
  	var IDJednotky = $('#IDJednotky').val();
  	var nazevJednotky = $('#nazevJednotky').val();
  	xhr.open("POST", "jednotky_edit.php");
  	xhr.onreadystatechange = hraz.Spolecne.Save;
  	xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
  	xhr.send("co="+co+"&IDJednotky="+IDJednotky+"&nazevJednotky="+nazevJednotky);
  }
},

hraz.zdroje = {
  /**
    * ovladač události po kliknutí na editaci opatření nebo nový zdroj.
    *
    * @param {STRING} IDVlastnosti id zdroje, které se má editovat
    * @param {STRING} akce akce, která se má provést (new/edit)
    */
  poKliknuti: function(IDVlastnosti, akce){
    if(akce === 'new'){
      document.getElementById('vlastnost_hlavicka').innerHTML = "Nový zdroj";	//nastavení vzhledu formuláře
      $('#zdroj_send').val('Nový');
      $('#vlastnost').val('');						//vynulování formuláře
      $('#IDJednotka').val('1');
      show("edit");
    }else if(akce === 'edit'){
      document.getElementById('vlastnost_hlavicka').innerHTML = "Editace zdroje";	//nastavení vzhledu formuláře
      document.editace.zdroj_send.value = "Editovat";
      xhr.open("GET", "../xml/zdroj_edit_json.php?IDVlastnosti=" + IDVlastnosti);
      xhr.onreadystatechange = function(){
        if(xhr.readyState === 4){ //požadavek byl dokončen
          if(xhr.status === 200){ //vše OK - zpracováváme údaje
            try{
              show("edit");
              var vysledek = xhr.responseText;
              var v = JSON.parse(vysledek);
              if(v.stav === "OK"){
                $('#IDVlastnosti').val(v.IDVlastnosti);
        				$('#vlastnost').val(v.vlastnost);
        				$('#IDJednotka').val(v.IDJednotka);
              }else{
                alert("Během načítání záznamu došlo k chybě: " + vysledek);
              }
            }catch(e){
              alert("Chyba při čtení odpovědi: " + e.toString());
            }
          }else{
            alert("Požadovaný prostředek nebylo možné nalézt!");
          }
        }
      };
      xhr.send(null);
    }
  },

  /**
   * provede výmaz
   *
   * @param {STRING} hlaseni hlášení, které se má zobrazit při potvrzování
   * @param {STRING} id identifikace zdroje, který se má vymazat
   */
  Vymaz: function(hlaseni, id){
    var pokracovat = confirm(hlaseni);
    if(pokracovat){
      xhr.open("GET", "zdroj_del.php?IDVlastnosti="+id);
      xhr.onreadystatechange = function(){
        if(xhr.readyState === 4){ //požadavek byl dokončen
          if(xhr.status === 200){ //vše OK - zpracováváme údaje
            try{
              var vysledek = xhr.responseText;
              var v = JSON.parse(vysledek);
              if(v.stav === "OK"){
                jQuery("tr.zdroje" + v.IDVlastnosti).remove();	//smaže z HTML řádek určený k výmazu
              }else{
                alert("Byly nalezeny následující chyby: " + vysledek);
              }
            }catch(e){
              alert("Výmaz proběhl, není možné aktualizovat tabulku zdrojů on-the-fly: stiskněte F5 pro znovunačtení aktualizované tabulky." + e.toString());
            }
          }else{
            alert("Požadovaný prostředek nebylo možné nalézt!");
          }
        }
      };
      xhr.send(null);
    }
  },

  /**
   * po kliknutí na tlačítko OK nebo nový editace jednotky.
   */
  poEditaci: function(){
    var co = $('#zdroj_send').val();
    var IDVlastnosti = $('#IDVlastnosti').val();
    var vlastnost = $('#vlastnost').val();
  	var IDJednotka = $('#IDJednotka').val();
  	xhr.open("POST", "zdroj_edit.php");
  	xhr.onreadystatechange = hraz.Spolecne.Save;
  	xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
  	xhr.send("co="+co+"&IDVlastnosti="+IDVlastnosti+"&vlastnost="+vlastnost+"&IDJednotka="+IDJednotka);
  }
},

hraz.opatrenivlastnosti = {
  /**
   * ovladač události po kliknutí na editaci opatření nebo nový zdroj.
   *
   * @param {STRING} IDOpatreni Idenitifikace opatření, ke kterému je vztažen daný zdroj
   * @param {STRING} IDVlastnosti id vlastnosti, které se má připojit k opatření
   * @param {STRING} akce akce, která se má provést (new/edit)
   */
  poKliknuti: function(IDOpatreni, IDVlastnosti, akce){
    if(akce === 'new'){
      document.getElementById('ov_hlavicka').innerHTML = "Nový zdroj";	//nastavení vzhledu formuláře
      $('#ov_send').val('Nový');						//vynulování formuláře
      $('#IDVlastnostiOld').val('1');
      $('#IDVlastnosti').val('1');
      $('#kvantifikace').val('');
      show("edit");
    }else if(akce === 'edit'){
      document.getElementById('ov_hlavicka').innerHTML = "Editace zdroje";	//nastavení vzhledu formuláře
      $('#ov_send').val('Editovat');
      xhr.open("GET", "../xml/zdrojopatreni_edit_json.php?IDOpatreni=" + IDOpatreni + "&IDVlastnosti=" + IDVlastnosti);
      xhr.onreadystatechange = function(){
        if(xhr.readyState === 4){ //požadavek byl dokončen
          if(xhr.status === 200){ //vše OK - zpracováváme údaje
            try{
              show("edit");
              var vysledek = xhr.responseText;
              var v = JSON.parse(vysledek);
              if(v.stav === "OK"){
        				$('#IDOpatreni').val(v.IDOpatreni);
        				$('#IDVlastnostiOld').val(v.IDVlastnosti);
        				$('#IDVlastnosti').val(v.IDVlastnosti);
        				$('#kvantifikace').val(v.kvantifikace);
        				document.getElementById('jednotka').innerHTML = v.nazev;
              }else{
                alert("Byly nalezeny následující chyby: " + vysledek);
              }
            }catch(e){
              alert("Chyba při čtení odpovědi: " + e.toString());
            }
          }else{
            alert("Požadovaný prostředek nebylo možné nalézt!");
          }
        }
      };
      xhr.send(null);
    }
  },

  /**
   * provede výmaz
   *
   * @param {STRING} hlaseni hlášení, které se má zobrazit při potvrzování
   * @param {STRING} IDOpatreni identifikace předmětného opatření
   * @param {STRING} IDVlastnosti identifikace zdroje připojeného k opatření
   */
  Vymaz: function(hlaseni, IDOpatreni, IDVlastnosti){
    var pokracovat = confirm(hlaseni);
    if(pokracovat){
      xhr.open("GET", "zdrojopatreni_del.php?IDOpatreni=" + IDOpatreni + "&IDVlastnosti="+IDVlastnosti);
      xhr.onreadystatechange = function(){
        if(xhr.readyState === 4){ //požadavek byl dokončen
          if(xhr.status === 200){ //vše OK - zpracováváme údaje
            try{
              var vysledek = xhr.responseText;
              var v = JSON.parse(vysledek);
              if(v.stav === "OK"){
                jQuery("tr.ov" + v.IDOpatreni + "-" + v.IDVlastnosti).remove();	//smaže z HTML řádek určený k výmazu
              }else{
                alert("Byly nalezeny následující chyby: " + vysledek);
              }
            }catch(e){
              alert("Výmaz proběhl, není možné aktualizovat tabulku zdrojů přiřazených k opatření on-the-fly: stiskněte F5 pro znovunačtení aktualizované tabulky." + e.toString());
            }
          }else{
            alert("Požadovaný prostředek nebylo možné nalézt!");
          }
        }
      };
      xhr.send(null);
    }
  },

  /**
   * po kliknutí na tlačítko OK nebo nový editace jednotky.
   */
  poEditaci: function(){
    var co = document.editace.ov_send.value;
    var IDOpatreni = document.editace.IDOpatreni.value;
  	var IDVlastnosti = document.editace.IDVlastnosti.value;
  	var IDVlastnostiOld = document.editace.IDVlastnostiOld.value;
  	var kvantifikace = document.editace.kvantifikace.value;
  	xhr.open("POST", "zdrojopatreni_edit.php");
  	xhr.onreadystatechange = hraz.Spolecne.Save;
  	xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
  	xhr.send("co="+co+"&IDOpatreni="+IDOpatreni+"&IDVlastnostiOld="+IDVlastnostiOld+"&IDVlastnosti="+IDVlastnosti+"&kvantifikace="+kvantifikace);
  }
};
