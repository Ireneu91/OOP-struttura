<?php
/* 
*  ClassName: Medaglie
*  Generated: 2026-02-14 16:02:44
*  Author: Irene Ucciero
*  Table: medaglie
*  Database: medagliere
*/

define("MEDAGLIE_TABLE","medaglie");

class Medaglie extends DBObject
{
	protected $idmedaglia;
	protected $tipo;
	protected $valore;

	// Class Constructor
	public function __construct() {
		parent::__construct(MEDAGLIE_TABLE);
        $this->primaryKey="idmedaglia";
		return $this;
	}
	//Getter methods
	function getidmedaglia(){
		return $this->idmedaglia;
	}

	function gettipo(){
		return $this->tipo;
	}

	function getvalore(){
		return $this->valore;
	}


	//Setter methods
	function setidmedaglia($value){
		$this->idmedaglia=$value;
	}

	function settipo($value){
		$this->tipo=$value;
	}

	function setvalore($value){
		$this->valore=$value;
	}

}