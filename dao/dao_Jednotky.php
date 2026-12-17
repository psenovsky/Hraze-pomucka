<?php
require_once __DIR__ .'/../util/include_allfiles.php';

/**
 * objektové rozhraní nad tabulkou Jednotky
 */
class Jednotky extends db
{
  /**
   * identifikátor opatření
   * @var INT
   */
  public $IDJednotka;
  /**
   * název opatření
   * @var STRING
   */
  public $nazev;
  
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
    $sql = "SELECT * FROM Jednotky WHERE IDJednotka = $id";
    $v = $this->mysqli->query($sql);
    if($v->num_rows != 1) throw new \RowDoesNotExist("Požadovaný záznam neexistuje!");
    $z = $v->fetch_array();
    
    $this->IDJednotka = $id;
    $this->nazev = stripslashes($z['nazev']);
  }

  /**
   * vrátí seznam jednotek
   *
   * @param  INT $od číslo záznamu od kterého se má načíst seznam
   * @return seznam jednotek
   * @throws PKNotInteger_Exception zadané číslo od není celočíselného datového typu
   */
  public function getRows($od)
  {
    global $max_items_page;
    if(!$this->val->isINT($od)) throw new PKNotInteger_Exception("od není celočíselného datového typu.");
    if($od < 0) throw new PKNotInteger_Exception("číslo od musí být nezáporné.");
    $sql = "SELECT * FROM Jednotky ORDER BY nazev LIMIT $od, $max_items_page";
    return $this->SQLTable($sql);
  }

  /**
   * vrátí seznam všech jednotek
   *
   * @return seznam všech jednotek
   */
  public function getAllRows()
  {
    $sql = "SELECT * FROM Jednotky ORDER BY nazev";
    return $this->SQLTable($sql);
  }

  /**
   * zjisti počet stránek, na které se má rozdělit tabulka
   * @return INT počet stránek, které pokryjí všechny záznamy tabulky
   */
  public function getPages()
  {
    global $max_items_page;
    $pocet = $this->SQLCount("Jednotky");
    return ceil($pocet/$max_items_page);
  }

  /**
   * vloží řádek akce
   *
   * @throws QuerryInsertError údaje nebylo možné uložit do databáze
   */
  public function insert()
  { 
    $sql = "INSERT INTO Jednotky (nazev) VALUES('".addslashes($this->nazev)."')";
    try{ $this->SQL($sql, $this->validate(), "Záznam nebylo možné uložit do databáze."); }catch(Exception $e){ throw new QuerryInsertError($e->getMessage()); }
    $this->IDJednotka = $this->mysqli->insert_id;
  }

  /**
   * validační funkce pro ověření validity vstupních údajů
   *
   * @return vrací formátovaný seznam chyb
   */
  public function validate()
  {
    $chyba = "";
    if($this->nazev == "") $chyba .= "\n<li>název jednotky musí být vyplněn</li>";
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
    if(!$this->val->isINT($this->IDJednotka)) throw new PKNotInteger_Exception("ID jednotky musí být celočíselnho datového typu.");
    $sql = "UPDATE Jednotky SET nazev = '".addslashes($this->nazev)."' WHERE IDJednotka = ".$this->IDJednotka;
    try{ $this->SQL($sql, $this->validate(), "Záznam nebylo možné aktualizovat v databázi."); }catch(Exception $e){ throw new QuerryInsertError($e->getMessage()); }
  }

  /**
   * provede výmaz záznamu z DB
   *
   * @param INT $IDJednotka ID jednotky, která se má smazat
   * @throws PKNotInteger_Exception ID jednotky musí být celočíselného datového typu
   * @throws QuerryDeleteError záznam nebylo možné smazat z databáze
   */
  public function delete($IDJednotka)
  {
    if(!$this->val->isINT($IDJednotka)) throw new PKNotInteger_Exception("ID jednotky musí být celočíselnho datového typu.");
    $v = new Vlastnosti();
    if($v->countJednotky($IDJednotka) > 0) throw new QuerryDeleteError("Daná jednotka je využívána některým ze zdrojů, z tohoto důvodu výmaz není možné provést.");
    $sql = "DELETE FROM Jednotky WHERE IDJednotka=".$IDJednotka;
    try{ $this->SQL($sql, "", "Záznam nebylo možné z databáze smazat."); }catch(Exception $e){ throw new QuerryDeleteError($e->getMessage()); }
  }
}
?>