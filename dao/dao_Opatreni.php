<?php
require_once __DIR__ .'/../util/include_allfiles.php';

/**
 * objektové rozhraní nad tabulkou Opatření
 */
class Opatreni extends db
{
  /**
   * identifikátor opatření
   * @var INT
   */
  public $IDOpatreni;
  /**
   * název opatření
   * @var STRING
   */
  public $nazev;
  /**
   * šířka bloku, ze kterého se sestavuje opatření
   * @var DOUBLE
   */
  public $blok_sirka;
  /**
   * výška bloku, ze kterého se sestavuje opatření
   * @var DOUBLE
   */
  public $blok_vyska;
  /**
   * maximální přípustná výška bariéry
   * @var DOUBLE
   */
  public $max_vyska;

  /**
   * dokumentace k danému opatření ve formátu HTML
   * @var MEDIUMTEXT
   */
  public $popis;

  /**
   * Provede načtení záznamu identifikovaného pomocí id
   *
   * @param INT $id identifikační číslo záznamu
   * @throws RowDoesNotExist podle $id nebylo možné nalézt řádek (nevrátil se žádný záznam nebo příliš záznamů)
   * @throws PKNotInteger_Exception zadané id není celočíselného datového typu
   */
  public function get($id)
  {
    if(!$this->val->isINT($id)) throw new PKNotInteger_Exception("id není celočíselného datového typu.");
    $sql = "SELECT * FROM Opatreni WHERE IDOpatreni = $id";
    $v = $this->mysqli->query($sql);
    if($v->num_rows != 1) throw new \RowDoesNotExist("Požadovaný záznam neexistuje!");
    $z = $v->fetch_array();
    
    $this->IDOpatreni = $id;
    $this->nazev = stripslashes($z['nazev']);
    $this->blok_sirka = $z['blok_sirka'];
    $this->blok_vyska = $z['blok_vyska'];
    $this->max_vyska = $z['max_vyska'];
    $this->popis = stripslashes($z['popis']);
  }

  /**
   * vrátí seznam opatření
   *
   * @param  INT $od číslo záznamu od kterého se má načíst seznam
   * @return seznam všech opatření
   * @throws PKNotInteger_Exception zadané číslo od není celočíselného datového typu
   */
  public function getRows($od)
  {
    global $max_items_page;
    if(!$this->val->isINT($od)) throw new PKNotInteger_Exception("od není celočíselného datového typu.");
    if($od < 0) throw new PKNotInteger_Exception("číslo od musí být nezáporné.");
    $sql = "SELECT * FROM Opatreni ORDER BY nazev LIMIT $od, $max_items_page";
    return $this->SQLTable($sql);
  }

  /**
   * zjisti počet stránek, na které se má rozdělit tabulka
   * @return INT počet stránek, které pokryjí všechny záznamy tabulky
   */
  public function getPages()
  {
    global $max_items_page;
    $pocet = $this->SQLCount("Opatreni");
    return ceil($pocet/$max_items_page);
  }

  /**
   * vrátí seznam všech opatření s jednotlivými zavedenými zdroji
   *
   * @return seznam všech opatření
   */
  public function getSeznam()
  {
    //global $max_items_page;
    $sql = "
      SELECT 
        Opatreni.IDOpatreni AS IDOp,
        Opatreni.nazev AS nazevOpatreni,
        blok_sirka,
        blok_vyska,
        max_vyska,
        kvantifikace,
        vlastnost,
        Jednotky.nazev AS nazevJednotky
      FROM Opatreni 
      INNER JOIN OpatreniVlastnosti ON Opatreni.IDOpatreni = OpatreniVlastnosti.IDOpatreni
      INNER JOIN Vlastnosti ON OpatreniVlastnosti.IDVlastnosti = Vlastnosti.IDVlastnosti
      INNER JOIN Jednotky ON Vlastnosti.IDJednotka = Jednotky.IDJednotka
      ORDER BY nazevOpatreni, vlastnost";
    return $this->SQLTable($sql);
  }

  /**
   * vrátí seznam všech opatření s jednotlivými zavedenými zdroji, které jsou technicky možné
   *
   * @param DOUBLE $vyska požadovaná výška hráze
   * @return seznam všech opatření
   */
  public function getSeznamMaxVyska($vyska)
  {
    //global $max_items_page;
    if(!$this->val->isDouble($vyska)) throw new Exception("zadaná výška není číslo! (používejte desetinnou tečku)");
    $sql = "
      SELECT 
        Opatreni.IDOpatreni AS IDOp,
        Opatreni.nazev AS nazevOpatreni,
        blok_sirka,
        blok_vyska,
        max_vyska,
        kvantifikace,
        vlastnost,
        Jednotky.nazev AS nazevJednotky
      FROM Opatreni 
      INNER JOIN OpatreniVlastnosti ON Opatreni.IDOpatreni = OpatreniVlastnosti.IDOpatreni
      INNER JOIN Vlastnosti ON OpatreniVlastnosti.IDVlastnosti = Vlastnosti.IDVlastnosti
      INNER JOIN Jednotky ON Vlastnosti.IDJednotka = Jednotky.IDJednotka
      WHERE max_vyska >= $vyska
      ORDER BY nazevOpatreni, vlastnost";
    return $this->SQLTable($sql);
  }

  /**
   * vloží řádek do tabulky opatření
   *
   * @throws QuerryInsertError údaje nebylo možné uložit do databáze
   */
  public function insert()
  { 
    $sql = "INSERT INTO Opatreni (nazev, blok_sirka, blok_vyska, max_vyska";
    if (isset($this->popis) && $this->popis != "") $sql .= ", popis";
    $sql .= ") VALUES('".addslashes($this->nazev)."',
      ".$this->blok_sirka.", 
      ".$this->blok_vyska.",
      ".$this->max_vyska;
    if (isset($this->popis) && $this->popis != "") $sql .= ", '".addslashes($this->popis)."'";
    $sql .= ")";
    try{ $this->SQL($sql, $this->validate(), "Záznam nebylo možné uložit do databáze."); }catch(Exception $e){ throw new QuerryInsertError($e->getMessage()); }
    $this->IDOpatreni = $this->mysqli->insert_id;
  }

  /**
   * validační funkce pro ověření validity vstupních údajů
   *
   * @return vrací formátovaný seznam chyb
   */
  public function validate()
  {
    $chyba = "";
    if($this->nazev == "") $chyba .= "\n<li>název opatření musí být vyplněn</li>";
    if(!$this->val->isDouble($this->blok_sirka)) $chyba .= "\n<li>šířka stavebního bloku musí být vyplněna</li>";
    if(!$this->val->isDouble($this->blok_vyska)) $chyba .= "\n<li>výška stavebního bloku musí být vyplnena</li>";
    if(!$this->val->isDouble($this->max_vyska)) $chyba .= "\n<li>maximální přípustná výška musí být vyplněna a musí se jednat o číslo</li>";
    if($this->blok_sirka <= 0) $chyba .= "\n<li>šířka stavebního bloku musí být větší než 0</li>";
    if($this->blok_vyska <= 0) $chyba .= "\n<li>výška stavebního bloku musí být větší než 0</li>";
    if($this->max_vyska <= 0) $chyba .= "\n<li>maximální přípusná výška hráze musí být větší než 0</li>";
    return $chyba;
  }

  /**
   * provede aktualizaci záznamu
   *
   * @throws FieldIntegrityError záznamy nejsou z hlediska formátu v pořádku
   * @throws PKNotInteger_Exception ID akce musí být celočíselnho datového typu
   * @throws QuerryUpdateError aktualizace záznamu selhala
   */
  public function update()
  {
    if(!$this->val->isINT($this->IDOpatreni)) throw new PKNotInteger_Exception("ID Opatření musí být celočíselnho datového typu.");
    $sql = "
      UPDATE 
        Opatreni 
      SET 
        nazev = '".addslashes($this->nazev)."', 
        blok_sirka = ".$this->blok_sirka.", 
        blok_vyska = ".$this->blok_vyska.", 
        max_vyska = ".$this->max_vyska.", 
        popis = '".addslashes($this->popis)."' 
      WHERE IDOpatreni = ".$this->IDOpatreni;
    try{ $this->SQL($sql, $this->validate(), "Záznam nebylo možné aktualizovat v databázi."); }catch(Exception $e){ throw new QuerryInsertError($e->getMessage()); }
  }

  /**
   * provede výmaz záznamu z DB
   *
   * @throws PKNotInteger_Exception ID akce musí být celočíselného datového typu
   * @throws QuerryDeleteError záznam nebylo možné smazat z databáze
   */
  public function delete()
  {
    if(!$this->val->isINT($this->IDOpatreni)) throw new PKNotInteger_Exception("ID Opatření musí být celočíselnho datového typu.");
    $ov = new OpatreniVlastnosti();
    if($ov->countVlastnosti($this->IDOpatreni) > 0) throw new QuerryDeleteError("K danému opatření jsou připojeny zdroje, z tohoto důvodu výmaz není možné provést.");
    $sql = "DELETE FROM Opatreni WHERE IDOpatreni=".$this->IDOpatreni;
    try{ $this->SQL($sql, "", "Záznam nebylo možné z databáze smazat."); }catch(Exception $e){ throw new QuerryDeleteError($e->getMessage()); }
  }
}
?>