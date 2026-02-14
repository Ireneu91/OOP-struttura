<?php
/* 
*  ClassName: Classifica
*  Generated: 2026-02-14 16:01:54
*  Author: Irene Ucciero
*  Table: classifica
*  Database: medagliere
*/

define("CLASSIFICA_TABLE","classifica");

class Classifica extends DBObject
{
	protected $idsquadra;
	protected $punteggio;

	// Class Constructor
	public function __construct() {
		parent::__construct(CLASSIFICA_TABLE);
        $this->primaryKey="idsquadra";
		return $this;
	}
	//Getter methods
	function getidsquadra(){
		return $this->idsquadra;
	}

	function getpunteggio(){
		return $this->punteggio;
	}


	//Setter methods
	function setidsquadra($value){
		$this->idsquadra=$value;
	}

	function setpunteggio($value){
		$this->punteggio=$value;
	}

}