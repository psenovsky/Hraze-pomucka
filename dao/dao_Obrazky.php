<?php
require_once __DIR__ .'/../util/include_allfiles.php';

/**
 * objektové rozhraní nad tabulkou Vlastnosti
 */
class Obrazky extends db
{
  /**
   * identifikátor Obrázku
   * @var INT
   */
  public $IDObr;
  
  /**
   * identifikátor opatření, ke kterému je obrázek vztažen
   * @var INT
   */
  public $IDOpatreni;

  /**
   * úplné URL k obrázku
   * @var STRING
   */
  public $url;
  
  /**
   * dokumentace k obrázku ve formátu HTML. Měl by obsahovat především citaci, popřípadě další údaje
   * @var MEDIUMTEXT
   */
  public $popisek;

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
    $sql = "SELECT * FROM Obrazky WHERE IDObr = $id";
    $v = $this->mysqli->query($sql);
    if($v->num_rows != 1) throw new \RowDoesNotExist("Požadovaný záznam neexistuje!");
    $z = $v->fetch_array();
    
    $this->IDObr = $id;
    $this->IDOpatreni = stripslashes($z['IDOpatreni']);
    $this->url = $z['url'];
    $this->popisek = stripslashes($z['popisek']);
  }

  /**
   * vrátí seznam zdrojů spojených s opatřením
   *
   * @param  INT $idOpatreni identifikátor opatření, pro které se má získat seznam zavedených obrázků
   * @return seznam zdrojů
   * @throws PKNotInteger_Exception zadané číslo od není celočíselného datového typu
   */
  public function getRowsOpatreni($idOpatreni)
  {
    if(!$this->val->isINT($idOpatreni)) throw new PKNotInteger_Exception("id opatření není celočíselného datového typu.");
    if($idOpatreni < 0) throw new PKNotInteger_Exception("číslo od musí být nezáporné.");
    $sql = "
      SELECT 
        IDObr, 
        url, 
        popisek
      FROM 
        Obrazky
      WHERE IDOpatreni = $idOpatreni";
    return $this->SQLTable($sql);
  }

  /**
   * vloží řádek obrázku
   *
   * @throws QuerryInsertError údaje nebylo možné uložit do databáze
   */
  public function insert()
  { 
    $sql = "
      INSERT INTO 
        Obrazky (
          IDOpatreni, 
          url, 
          popisek) 
      VALUES(
        ".$this->IDOpatreni.",
        '".addslashes($this->url)."',
        '".addslashes($this->popisek)."'
      )";
    try{ $this->SQL($sql, $this->validate(), "Záznam nebylo možné uložit do databáze."); }catch(Exception $e){ throw new QuerryInsertError($e->getMessage()); }
    $this->IDObr = $this->mysqli->insert_id;
  }

  /**
   * validační funkce pro ověření validity vstupních údajů
   *
   * @return vrací formátovaný seznam chyb
   * TODO kontrola fyzické existence obrázku
   */
  public function validate()
  {
    $chyba = "";
    if($this->url == "") {
      $chyba .= "\n<li>jméno souboru, by mělo být vyplněno, obrázek se jinak nebude načítat</li>";
    } else {
      $pripona = substr($this->url, -3);
      if($pripona != "jpg" && $pripona != "png" && $pripona != "gif" && $pripona != "svg") $chyba .= "\n<li>soubor obrázku není v podporovaném datovém formátu (jpg, png, gif, svg).</li>";
      if(!$this->val->isFileExists($this->url)) $chyba .= "\n<li>soubor odkazovaný v URL není možné načíst, ověřte existenci souboru</li>";
    }
    if(!$this->val->isINT($this->IDOpatreni)) $chyba .= "\n<li>idOpatreni musí být celočíselného datového typu</li>";
    $opatreni = new Opatreni(); //kontrtola existence zadávaného opatření
    try{
      $opatreni->get($this->IDOpatreni);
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
    if(!$this->val->isINT($this->IDObr)) throw new PKNotInteger_Exception("ID obrázku musí být celočíselnho datového typu.");
    $sql = "
      UPDATE 
        Obrazky 
      SET 
        IDOpatreni = ".$this->IDOpatreni.", 
        url = '".addslashes($this->url)."',
        popisek = '".addslashes($this->popisek)."' 
      WHERE
        IDObr = ".$this->IDObr; 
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
    if(!$this->val->isINT($this->IDObr)) throw new PKNotInteger_Exception("ID obrázku musí být celočíselnho datového typu.");
    $sql = "DELETE FROM Obrazky WHERE IDObr=".$this->IDObr;
    try{ $this->SQL($sql, "", "Záznam nebylo možné z databáze smazat."); }catch(Exception $e){ throw new QuerryDeleteError($e->getMessage()); }
  }
}
?>