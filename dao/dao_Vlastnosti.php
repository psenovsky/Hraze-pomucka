<?php
require_once __DIR__ .'/../util/include_allfiles.php';

/**
 * objektové rozhraní nad tabulkou Vlastnosti
 */
class Vlastnosti extends db
{
  /**
   * identifikátor zdroje
   * @var INT
   */
  public $IDVlastnosti;
  
  /**
   * název zdroje
   * @var STRING
   */
  public $vlastnost;
  
  /**
   * ID jednotky, která se používá pro kvantifikaci požadovaného zdroje
   * @var INT
   */
  public $IDJednotka;
  
  /**
   * dokumentace vlastnosti ve formátu HTML
   * @var MEDIUMTEXT
   */
  public $popis;
  
  /**
   * Provede načtení záznamu identifikovaného pomocí id
   *
   * @param INT $id identifikační číslo záznamu
   * @throws RowDoesNotExist podle $id nebylo možné nalézt řádek (nevrátil se žádný záznam nebo příliš záznamů)
   * @throws PKNetInteger_Exception zadané id není celočíselného datového typu
   */
  public function get($id)
  {
    if(!$this->val->isINT($id)) throw new PKNotInteger_Exception("id není celočíselného datového typu.");
    $sql = "SELECT * FROM Vlastnosti WHERE IDVlastnosti = $id";
    $v = $this->mysqli->query($sql);
    if($v->num_rows != 1) throw new \RowDoesNotExist("Požadovaný záznam neexistuje!");
    $z = $v->fetch_array();
    
    $this->IDVlastnosti = $id;
    $this->vlastnost = stripslashes($z['vlastnost']);
    $this->IDJednotka = $z['IDJednotka'];
    $this->popis = stripslashes($z['popis']);
  }

  /**
   * vrátí seznam zdrojů
   *
   * @param  INT $od číslo záznamu od kterého se má načíst seznam
   * @return seznam zdrojů
   * @throws PKNotInteger_Exception zadané číslo od není celočíselného datového typu
   */
  public function getRows($od)
  {
    global $max_items_page;
    if(!$this->val->isINT($od)) throw new PKNotInteger_Exception("od není celočíselného datového typu.");
    if($od < 0) throw new PKNotInteger_Exception("číslo od musí být nezáporné.");
    $sql = "
      SELECT 
        IDVlastnosti, 
        vlastnost, 
        Vlastnosti.IDJednotka AS idJ, 
        nazev 
      FROM 
        Vlastnosti
      INNER JOIN Jednotky ON Vlastnosti.IDJednotka = Jednotky.IDJednotka
      ORDER BY vlastnost 
      LIMIT $od, $max_items_page";
    return $this->SQLTable($sql);
  }

  /**
   * vrátí seznam všech zdrojů
   *
   * @return seznam všech zdrojů
   */
  public function getAllRows()
  {
    $sql = "SELECT IDVlastnosti, vlastnost FROM Vlastnosti ORDER BY vlastnost";
    return $this->SQLTable($sql);
  }

  /**
   * zjisti počet stránek, na které se má rozdělit tabulka
   * @return INT počet stránek, které pokryjí všechny záznamy tabulky
   */
  public function getPages()
  {
    global $max_items_page;
    $pocet = $this->SQLCount("Vlastnosti");
    return ceil($pocet/$max_items_page);
  }

  /**
   * provede spočtení jednotek zavedených ve zdrojích
   * @param  INT $IDJednotky ID jednotky ke kterému se mají spočítat jednotlivé zdroje
   * @return INT             počet záznamů používajících danou jednotku
   * @throws PKNotInteger_Exception If id jednotky není celočíselného datového typu
   */
  public function countJednotky($IDJednotky)
  {
    if(!$this->val->isINT($IDJednotky)) throw new PKNotInteger_Exception("id není celočíselného datového typu.");
    return $this->SQLCount("Vlastnosti", "*", " WHERE IDJednotka = $IDJednotky");
  }

  /**
   * vloží řádek zdroje
   *
   * @throws QuerryInsertError údaje nebylo možné uložit do databáze
   */
  public function insert()
  { 
    $sql = "INSERT INTO Vlastnosti (vlastnost, IDJednotka";
    if(isset($this->popis) && $this->popis != "") $sql .= ", popis";
    $sql .= ") VALUES('".addslashes($this->vlastnost)."', ".$this->IDJednotka;
    if(isset($this->popis) && $this->popis != "") $sql .= ", '".addslashes($this->popis)."'";
    $sql .= ")";
    try{ $this->SQL($sql, $this->validate(), "Záznam nebylo možné uložit do databáze."); }catch(Exception $e){ throw new QuerryInsertError($e->getMessage()); }
    $this->IDVlastnosti = $this->mysqli->insert_id;
  }

  /**
   * validační funkce pro ověření validity vstupních údajů
   *
   * @return vrací formátovaný seznam chyb
   */
  public function validate()
  {
    $chyba = "";
    if($this->vlastnost == "") $chyba .= "\n<li>název zdroje musí být vyplněn</li>";
    if(!$this->val->isINT($this->IDJednotka)) $chyba .= "\n<li>identifikace použité jednotky musí být vyplněno a celočíselného datavého typu</li>";
    $jednotky = new Jednotky(); //kontrtola existence zadávané jednotky
    try{
      $jednotky->get($this->IDJednotka);
    }catch (Exception $e){
      $chyba .= "\n<li>".$e->getMessage()."</li>";
    }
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
    if(!$this->val->isINT($this->IDVlastnosti)) throw new PKNotInteger_Exception("ID vlastnosti musí být celočíselnho datového typu.");
    $sql = "
      UPDATE 
        Vlastnosti 
      SET 
        vlastnost = '".addslashes($this->vlastnost)."', 
        IDJednotka = ".$this->IDJednotka; 
    if(isset($this->popis) && $this->popis != "") $sql .= ", popis = ".addslashes($this->popis);
    $sql .= " WHERE 
        IDVlastnosti = ".$this->IDVlastnosti;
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
    if(!$this->val->isINT($this->IDVlastnosti)) throw new PKNotInteger_Exception("ID vlastnosti musí být celočíselnho datového typu.");
    $ov = new OpatreniVlastnosti();
    if($ov->countOpatreni($this->IDVlastnosti) > 0) throw new QuerryDeleteError("Daný zdroj je již připojen k některému z opatření, výmaz není možné provést.");
    $sql = "DELETE FROM Vlastnosti WHERE IDVlastnosti=".$this->IDVlastnosti;
    try{ $this->SQL($sql, "", "Záznam nebylo možné z databáze smazat."); }catch(Exception $e){ throw new QuerryDeleteError($e->getMessage()); }
  }
}
?>