<?php
/* 
*  ClassName: Squadremedaglie
*  Generated: 2026-02-14 16:03:41
*  Author: Irene Ucciero
*  Table: squadremedaglie
*  Database: medagliere
*/

define("SQUADREMEDAGLIE_TABLE","squadremedaglie");

class Squadremedaglie extends DBObject
{
	protected $idsquadra;
	protected $idmedaglia;

	// Class Constructor
	public function __construct() {
		parent::__construct(SQUADREMEDAGLIE_TABLE);
        $this->primaryKey="";
		return $this;
	}
	//Getter methods
	function getidsquadra(){
		return $this->idsquadra;
	}

	function getidmedaglia(){
		return $this->idmedaglia;
	}


	//Setter methods
	function setidsquadra($value){
		$this->idsquadra=$value;
	}

	function setidmedaglia($value){
		$this->idmedaglia=$value;
	}

}