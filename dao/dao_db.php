<?php
/*
 * připojovací skript k DB - předělat do hlavní knihovny
 */
require_once __DIR__ .'/../util/include_allfiles.php';
require_once __DIR__ ."/../util/valid.class.php";
require_once __DIR__ ."/../util/myexception.class.php";

/**
  * obecná třída pro provádění oběcných operací s databází
  */
class db
{
  /**
   * ovladač mysqli připojení
   * 
   * @var OBJECT 
   */  
  protected $mysqli;
  /**
   * validační třída (obsahuje funkce pro validaci parametrů
   * 
   * @var OBJECT 
   */
  protected $val;

  public function __construct(){
      $this->mysqli = new mysqli(
              $GLOBALS['db_server'], $GLOBALS['db_user'], 
              $GLOBALS['db_heslo'], $GLOBALS['db_name'], $GLOBALS['db_port']);
      if($this->mysqli->connect_error) echo $this->mysqli->connect_error;
      $this->val = new Valid();
  }
  
  /**
    * provede SELECT SQL příkaz a vrátí výsledek ve formě pole
    *
    * @param STRING $sql SQL příkaz, typu SELECT, který se má provést
    * @return vrací tabulku formou datového pole
    */
  public function SQLTable($sql)
  {
    $v = $this->mysqli->query($sql);
    //if(!$v) echo $mysqli->error;
    $tabulka = Array();
    while($r = $v->fetch_assoc()) $tabulka[] = $r;
    return $tabulka;
  }

  /**
    * provede nevýběrový SQL dotaz
    *
    * @param STRING $sql SQL Příkaz, který se má provést
    * @param STRING $chyba chyby z validace parametrů SQL příkazu
    * @param STRING $rep_err hlášení které probublá nahoru v případě, že SQL příkaz selhal
    * @throws FieldIntegrityError parametry SQL dotazu nejsou v pořádku
    * @throws QuerryInsertError SQL příkaz nebylo možné provést
    */
  public function SQL($sql, $chyba, $rep_err)
  {
    global $DEBUG;
    if($chyba!="") throw new FieldIntegrityError($chyba);
    if(!$this->mysqli->query($sql)){
      if($DEBUG) $rep_err .= "<br>$sql <br>".$this->mysqli->error;
      throw new QuerryInsertError($rep_err);
    }
  }

  /**
    * provede spočtení řádků
    *
    * @param STRING $tab jméno tabulky, ve které se má počítat
    * @param STRING $col jméno sloupce, který se má použít pro výpočet
    * @param STRING $where případná WHERE klauzile pro SQL příkaz
    * @return počet řádků v tabulce, podle zadaných parametrů
    */
  public function SQLCount($tab, $col = "*", $where = "")
  {
    global $DEBUG;
    $sql = "SELECT COUNT($col) AS pocet FROM $tab";
    if($where != "") $sql .= " $where";
    $v = $this->mysqli->query($sql);
    $chyba = "";
    if(!$v){
      if($DEBUG) $chyba = "<br />$sql <br />".$this->mysqli->error;
      throw new FieldIntegrityError("Nastala chyba: $chyba");
    }
    $z = $v->fetch_array();
    return $z['pocet'];
  }
}
?>