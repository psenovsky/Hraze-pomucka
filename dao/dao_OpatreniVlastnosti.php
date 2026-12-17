<?php
require_once __DIR__ .'/../util/include_allfiles.php';

/**
 * objektové rozhraní nad tabulkou OpatreniVlastnosti
 */
class OpatreniVlastnosti extends db
{
  /**
   * identifikátor opatření
   * @var INT
   */
  public $IDOpatreni;
  
  /**
   * identifikátor vlastnosti
   * @var INT
   */
  public $IDVlastnosti;
  /**
   * identifikátor vlastnosti (pro účelu updatu)
   * @var INT
   */
  public $IDVlastnostiOld;
  /**
   * kvantifikace (kolik zdrojů bude potřeba)
   * @var DOUBLE
   */
  public $kvantifikace;

  /**
   * název zdroje
   * @var STRING
   */
  public $vlastnost;

  /**
   * název jednotky
   * @var STRING
   */
  public $nazev;
  
  /**
   * Provede načtení záznamu identifikovaného pomocí id
   *
   * @param INT $IDOpatreni identifikační číslo opatření
   * @param INT $IDVlastnosti identifikační číslo zdroje
   * @throws RowDoesNotExist podle zadaných parametrů nebylo možné nalézt řádek (nevrátil se žádný záznam nebo příliš záznamů)
   * @throws PKNetInteger_Exception zadané id není celočíselného datového typu
   */
  public function get($IDOpatreni, $IDVlastnosti)
  {
    if(!$this->val->isINT($IDOpatreni) || !$this->val->isINT($IDVlastnosti)) throw new PKNotInteger_Exception("id není celočíselného datového typu.");
    $sql = "
      SELECT 
        kvantifikace, 
        vlastnost,
        nazev
      FROM OpatreniVlastnosti 
      INNER JOIN Vlastnosti ON OpatreniVlastnosti.IDVlastnosti = Vlastnosti.IDVlastnosti 
      INNER JOIN Jednotky ON Vlastnosti.IDJednotka = Jednotky.IDJednotka 
      WHERE IDOpatreni = $IDOpatreni AND Vlastnosti.IDVlastnosti = $IDVlastnosti";
    $v = $this->mysqli->query($sql);
    if($v->num_rows != 1) throw new \RowDoesNotExist("Požadovaný záznam neexistuje!");
    $z = $v->fetch_array();
    
    $this->IDOpatreni = $IDOpatreni;
    $this->IDVlastnosti = $IDVlastnosti;
    $this->kvantifikace = $z['kvantifikace'];
    $this->vlastnost = stripslashes($z['vlastnost']);
    $this->nazev = stripslashes($z['nazev']);
  }

  /**
   * vrátí seznam vešech vlastností, které přináležejí k danému opatření
   *
   * @param  INT $IDOpatreni identifikátor opatření, ke kterému se mají zjistit zdroje
   * @return seznam všech zdrojů přináležejících k opatření
   * @throws PKNetInteger_Exception zadané id není celočíselného datového typu
   */
  public function getRowsOpatreni($IDOpatreni)
  {
    if(!$this->val->isINT($IDOpatreni)) throw new PKNotInteger_Exception("id není celočíselného datového typu.");
    $sql = "
      SELECT
        IDOpatreni,
        Vlastnosti.IDVlastnosti AS IDV,
        vlastnost,
        nazev,
        kvantifikace
      FROM OpatreniVlastnosti 
      INNER JOIN Vlastnosti 
      ON OpatreniVlastnosti.IDVlastnosti = Vlastnosti.IDVlastnosti 
      INNER JOIN Jednotky 
      ON Vlastnosti.IDJednotka = Jednotky.IDJednotka
      WHERE IDOpatreni = $IDOpatreni
      ORDER BY nazev";
    return $this->SQLTable($sql);
  }

  /**
   * provede spočtení vlastností přináležejících k danému opatření
   * @param  INT $IDOpatreni ID opatření ke kterému se mají spočítat jednotlivé zdroje
   * @return INT             počet zdrojů, které jsou pro dané opatření nadefinovány
   * @throws PKNotInteger_Exception If id opatření není celočíselného datového typu
   */
  public function countVlastnosti($IDOpatreni)
  {
    if(!$this->val->isINT($IDOpatreni)) throw new PKNotInteger_Exception("id není celočíselného datového typu.");
    return $this->SQLCount("OpatreniVlastnosti", "*", " WHERE IDOpatreni = $IDOpatreni");
  }

  /**
   * provede spočtení opatření řináležejících k danému zdroji
   * @param  INT $IDVlastnosti ID zdroje ke kterému se mají spočítat jednotlivé zdroje
   * @return INT             počet opatření, které jsou pro daný zdroj nadefinovány
   * @throws PKNotInteger_Exception If id zdroje není celočíselného datového typu
   */
  public function countOpatreni($IDVlastnosti)
  {
    if(!$this->val->isINT($IDVlastnosti)) throw new PKNotInteger_Exception("id není celočíselného datového typu.");
    return parent::SQLCount("OpatreniVlastnosti", "*", " WHERE IDVlastnosti = $IDVlastnosti");
  }

  /**
   * vloží řádek OpatřeníVlastnosti
   *
   * @throws QuerryInsertError údaje nebylo možné uložit do databáze
   */
  public function insert()
  { 
    $sql = "INSERT INTO OpatreniVlastnosti (IDOpatreni, IDVlastnosti, kvantifikace) VALUES(".$this->IDOpatreni.", ".$this->IDVlastnosti.",
      ".$this->kvantifikace.")";
    try{ $this->SQL($sql, $this->validate(), "Záznam nebylo možné uložit do databáze."); }catch(Exception $e){ throw new QuerryInsertError($e->getMessage()); }
  }

  /**
   * validační funkce pro ověření validity vstupních údajů
   *
   * @return vrací formátovaný seznam chyb
   * TODO doplnit kontrolu existence zdroje
   */
  public function validate()
  {
    $chyba = "";
    if(!$this->val->isINT($this->IDOpatreni)) $chyba .= "\n<li>identifikátor opatření musí být celočíselného datového typu</li>";
    if(!$this->val->isINT($this->IDVlastnosti)) $chyba .= "\n<li>identifikátor zdroje musí být celočíselného datového typu</li>";
    if(!$this->val->isDouble($this->kvantifikace)) $chyba .= "\n<li>kvantifikace musí být číslo (používejte desetinnou tečku)</li>";
    try{
      $opatreni = new Opatreni();  
      $opatreni->get($this->IDOpatreni);
    }catch (Exception $ex){
      $chyba .= "\n<li>opatření se zadaným identifikátorem neexistuje</li>";
    }
    try{
      $vlastnost = new Vlastnosti();
      $vlastnost->get($this->IDVlastnosti);
    }catch (Exception $ex){
      $chyba .= "\n<li>zdroj se zadaným identifikátorem neexistuje</li>";
    }
    if($this->kvantifikace <= 0) $chyba .= "\n<li>kvantifikace zdroje musí být vetší než 0 (záporná nemá smysl a nulu není potřeba zadávat)</li>";
    return $chyba;
  }

  /**
   * provede aktualizaci záznamu
   *
   * @throws FieldIntegrityError záznamy nejsou z hlediska formátu v pořádku
   * @throws PKNotInteger_Exception používané identifikátory musí být celočíselnho datového typu
   * @throws QuerryUpdateError aktualizace záznamu selhala
   */
  public function update()
  {
    if(
      !$this->val->isINT($this->IDOpatreni) || 
      !$this->val->isINT($this->IDVlastnosti) ||
      !$this->val->isINT($this->IDVlastnostiOld)
    ) throw new PKNotInteger_Exception("identifikátor musí být celočíselnho datového typu.");
    $sql = "
      UPDATE 
        OpatreniVlastnosti 
      SET 
        kvantifikace = ".$this->kvantifikace.",
        IDVlastnosti = ".$this->IDVlastnosti."
      WHERE 
        IDOpatreni = ".$this->IDOpatreni." AND 
        IDVlastnosti = ".$this->IDVlastnostiOld;
    try{ $this->SQL($sql, $this->validate(), "Záznam nebylo možné aktualizovat v databázi."); }catch(Exception $e){ throw new QuerryInsertError($e->getMessage()); }
    $this->IDVlastnostiOld = $this->IDVlastnosti;
  }

  /**
   * provede výmaz záznamu z DB
   *
   * @throws PKNotInteger_Exception ID akce musí být celočíselného datového typu
   * @throws QuerryDeleteError záznam nebylo možné smazat z databáze
   */
  public function delete()
  {
    if(!$this->val->isINT($this->IDOpatreni) || !$this->val->isINT($this->IDVlastnosti)) throw new PKNotInteger_Exception("identifikátor musí být celočíselnho datového typu.");
    $sql = "DELETE FROM OpatreniVlastnosti WHERE IDOpatreni=".$this->IDOpatreni." AND IDVlastnosti = ".$this->IDVlastnosti;
    try{ $this->SQL($sql, "", "Záznam nebylo možné z databáze smazat."); }catch(Exception $e){ throw new QuerryDeleteError($e->getMessage()); }
  }
}
?>