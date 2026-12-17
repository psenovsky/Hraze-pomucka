<?php
/**
* Třída obsahuje v projektu používané validační mechanismy pro kontrolu vstupů zadávaných uživateli.
*
* @author Pavel Šenovský <pavel.senovsky@vsb.cz>
* @copyright Copyright 2010, Pavel Šenovský
* @version v1.2
*
* v1.2 doplněna validace Datetime a upraavena validace Date
*/
class Valid
{
	/**
	* Funkce provede konrolu vstupu, zda by se mohlo jednat o e-mailovou adresu nebo ne.
	*
	* @param string $mail adresa e-mailu, která se má zkonstrolovat
	* @return bool TRUE pokud kontrola proběhne v pořádku (jinak FALSE)
	*/
	function isMail($mail){
		$e = "/^[a-z0-9_\+-]+(\.[a-z0-9_\+-]+)*@[a-z0-9-]+(\.[a-z0-9-]+)*\.([a-z]{2,4})$/";
		if(preg_match($e, $mail)) return true;
		return false;
	}

	/**
	* Funkce provede kontrolu, zda vyplněné datum je ve formátu rok-měsíc-den (např. 2000-01-17)
	*
	* @param string $datum textový řetězec, který chceme zkontrolovat na to, zda by se mohlo jednat o datum
	* @return bool TRUE pokud kontrola data proběhne v pořádku (jinak FALSE);
	*/
	function isDatum($datum){
		$e = "/^[1-9][0-9]{3}-[0-9]{1,2}-[0-9]{1,2}$/";
		if(preg_match($e, $datum)) return true;
		return false;
	}

	/**
	 * funkce provede kontrolu zda je předložený řetězec ve formátu YYYY-MM-DD HH:MM:SS
	 *
	 * @param string $d textový řetězec, který se má posuzovat
	 * @return bool TRUE pokud kontrola data proběhne v pořádku (jinak FALSE);
	 */
	function isDatetime($d)
	{
	  $e = "/^[1-9][0-9]{3}-[0-9]{1,2}-[0-9]{1,2} [0-9]{2}:[0-9]{2}:[0-9]{2}$/";
	  if(!preg_match($e, $d)) return false;
	  return true;
	}

	/**
	* Funkce provede kontrolu, zda v parametru zadaná adresa by hohla být adresou URL.
	* aktuakizovaná funkce, zvládá 
	*
	* $url = "https://user:pass@www.somewhere.com:8080/login.php?do=login&style=%23#pagetop";
	* $url = "http://user@www.somewhere.com/#pagetop";
	* $url = "https://somewhere.com/index.html";
	* $url = "ftp://user:****@somewhere.com:21/";
	* $url = "http://somewhere.com/index.html/";  
	*
	* @param string $url posuzovaná adresa URL
	* @return bool TRUE pokud adresa testem projde
	*/
	function isURL($url){

		$urlregex = "/^(https?|ftp)\:\/\/([a-z0-9+!*(),;?&=\$_.-]+(\:[a-z0-9+!*(),;?&=\$_.-]+)?@)?[a-z0-9+\$_-]+(\.[a-z0-9+\$_-]+)*(\:[0-9]{2,5})?(\/([a-z0-9+\$_-]\.?)+)*\/?(\?[a-z+&\$_.-][a-z0-9;:@/&%=+\$_.-]*)?(#[a-z_.-][a-z0-9+\$_.-]*)?\$$/";
		if (preg_match($urlregex, $url)) {
		  return true;
		}
		return false;
	}

	/**
	 * projeden kontrolu url na to zda soubor v URL odkazovaný skutečně existuje
	 * @param  string  $url URL zdroje, jehož existence se má ověřit
	 * @return boolean      vrací TRUE pokuk zdroj existuje (je dosažitelný)
	 */
	function isFileExists($url){
		if (@file_get_contents($url, 0, NULL, 0, 1)) return true;
        return false;  	
	}

	/**
	 * Funkce provede konstrolu stringu na to, zda by se mohlo jednat o celé číslo (tedy zda obsahuje pouze číslice).
	 *
	 * @param string $cislo textový řetězec, který se má vyhodnotit, zdali se jedná o celé číslo nebo ne.
	 * @return bool TRUE pokud řetězec může být interpretován jako číslo
	 */
	function isINT($cislo){
		if(preg_match("/^[0-9]{1,}$/", $cislo)) return true;
		return false;
	}

	/**
	 * Funkce provede kontrolu textového řetězce, zdali předložené číslo by mohlo být double.
	 *
	 * @param string $cislo - textový řetězec, který se má vyhodnotit, zda se jedná o double nebo ne
	 * @return bool TRUE pokud řetězec může být desetinné číslo (jinak FALSE)
	 */
	function isDouble($cislo){
		if(preg_match("/^[0-9]{1,}([0-9.]{0,})$/", $cislo)){
			return true;      
		}
		return false;
	}

	/**
	 * Funkce provede kontrolu předloženého řetězce na to, zda by se mohlo jednat o číslo ISSN.
	 *
	 * ISSN je zkratka pro International Standard Serial Number. Jedná se o číslo, které jednoznačně identifiku pravidelně (opakovaně) vycházející
	 * publikaci. ISSN se obvykle přiděluje časopisům, denníkům, ale také sborníkům (např. vědeckých praci, nebo sborníků periodicky opakovaných 
	 * konferencí). ISSN se používá ve dvou formách a to ISSN 1234-5678 nebo ISSN 12345678, vždy se tedy jedná o sled 8-mi čísel, které mohou ale nemusí 
	 * být odděleny pomlčkou.
	 *
	 * @param string $issn - řetězec obsahující číslo podstupující posouzení, zda se jedná o ISSN.
	 * @return bool TRUE pokud se může jednat o ISSN (jinak FALSE)
	 */
	function isISSN($issn){
		if(preg_match("/^[0-9]{8}$/", $issn)||preg_match("/^[0-9]{4}-[0-9]{4}$/", $issn)) return true;
		return false;
	}

	/**
	 * Funkce provede kontrolu předloženého řetězce na to, zda by se mohlo jednat o ISBN-10.
	 *
	 * ISBN je zkratka pro International Standard Book Number. ISBN 10 je starší notace používaná pro 
	 * označování knih, od roku 2007 se povinně bude používat ISBN-13. Tato funkce ale ISBN 13 nehodnotí.
	 * Jedná se o desetimístné číslo ve formátu 1234567890 nebo X-X-X-X, kde X je nahraditelné 
	 * jedním nebo více čísly. Správnost čísla je možné ověřit provedením kontrolního součtu z číslic
	 * <code>
	 * 8  0 2  0 4  0 1 0 5  9 - ISBN číslo (bez pomlček)
	 * 10 9 8  7 6  5 4 3 2  1 - obrácené pořadí
	 * 80+0+16+0+24+0+4+0+10+9 = 143	číslice v obou řádcích vynásobíme a výsledek sečteme
	 *
	 * 143 mod 11 = 0 - pokud výsledek bude 0 jedná se o korektní ISBN číslo
	 * </code>
	 *
	 * @param string $isbn - řetězec, který se má proskoumat jestli se jedná o ISBN číslo
	 * @return bool TRUE pokud řetězec může být ISBN.
	 */
	function isISBN10($isbn){
		if(strlen($isbn)!=10||strlen($isbn)!=13) return false;
		$isbn = str_replace("-", "", $isbn);
		if(!$this->isINT($isbn)) return false;
		//kontrolní součet
		$j = 0;
		$soucet = 0;
		for($i=10;$i>0;$i--){
			$soucet += $isbn[$j]*$i;
			$j++;
		}
		if($soucet%11==0) return true;
		return false;
	}

	/**
	 * Funkce provede kontrolu předloženého řetězce na to, zda by se mohlo jednat o ISBN-13 číslo.
	 *
	 * ISBN je zkratka pro International Standard Book Number. ISBN-13 je novější varianta čísla ISBN,
	 * která se povinně používá od roku 1.1.2007. Důvodem pro větší počet číslic bylo vyčerpání číselného prostoru,
	 * který se používal pro přidělování čísel. Nové číslo je ve formátu 1234567890123 nebo 123-4-5-6-7. Stávající ISBN
	 * čísla jsou převoditelná na ISBN-13 přidáním předčíslí 978 a dopočtením poslední kontrolní číslice podle následujícího
	 * algoritmu
	 * <code>
	 * 9 7  8 0 9 4  0 0 1 6  7 3 - ISBN-13 bez číslice kontrolního součtu
	 * 1 3  1 3 1 3  1 3 1 3  1 3 - kombinace 1 a 3
	 * 9+21+8+0+9+12+0+0+1+18+7+9 = 94	číslice v obou šádcích vynásobíme a výsledek sečteme
	 *
	 * 94 mod 10 = 4 (zbytek 4)
	 * kontrolní číslice bude 10 - 4 = 6
	 * v případě, že zbytek po dělění je 0, pak i kontrolní součet je nula
	 * </code>
	 *
	 * @param string $isbn - řetězec, který se má proskoumat jestli se jedná o ISBN číslo
	 * @return bool TRUE pokud řetězec může být ISBN.
	 */
	function isISBN13($isbn){
		if(strlen($isbn)!=13||strlen($isbn)!=17) return false;
		$isbn = str_replace("-", "", $isbn);
		if(!$this->isINT($isbn)) return false;
		//kontrolní součet
		$j = 0;
		$soucet = 0;
		for($i=13;$i>1;$i--){
			if($i%2 == 1){
				$soucet += $isbn[$j];
			}else{
				$soucet += $isbn[$j]*3;
			}
			$soucet += $isbn[$j]*$i;
			$j++;
		}
		$zbytek = $soucet%10;
		$kontrola = 0;
		if($zbytek > 0) $kontrola = 10 - $zbytek;
		if($isbn[12]==$kontrola) return true;
		return false;
	}

	/**
	 * Funkce provede kontrolu řetězce na to, zda by se mohlo jednat o rok ve formátu 1234.
	 *
	 * @param string $rok - řetězec, který se má vyhodnocovat na rok
	 * @return bool TRUE, pokud řetězec může být rokem (jinak FALSE)
	 */
	function isRok($rok){
		if(preg_match("/^[12][0-9]{3}$/", $rok)) return true;
		return false;
	}

	/**
	 * Funkce provede kontrolu řetězce na to, že by mohl být rozsahem stránek
	 *
	 * @param string $rozsah - řetězec obsahující rozsah stránek podstupující posouzení, zda se může jednat o rozsah stránek.
	 * @return bool TRUE pokud se může jednat o o rozsah stránek (jinak FALSE)
	 */
	function isRozsahStranek($rozsah){
		if(!preg_match("/^([0-9]{1,})-([0-9]{1,})$/", $rozsah, $stranky)) return false;
		if($stranky[1]>$stranky[2]) return false;
		return true;
	}
}

?>