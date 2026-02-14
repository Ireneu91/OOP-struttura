<?php
/* 
*  ClassName: Squadre
*  Generated: 2026-02-14 16:03:11
*  Author: Irene Ucciero
*  Table: squadre
*  Database: medagliere
*/

define("SQUADRE_TABLE","squadre");

class Squadre extends DBObject
{
	protected $idsquadra;
	protected $nomesquadra;

	// Class Constructor
	public function __construct() {
		parent::__construct(SQUADRE_TABLE);
        $this->primaryKey="idsquadra";
		return $this;
	}
	//Getter methods
	function getidsquadra(){
		return $this->idsquadra;
	}

	function getnomesquadra(){
		return $this->nomesquadra;
	}


	//Setter methods
	function setidsquadra($value){
		$this->idsquadra=$value;
	}

	function setnomesquadra($value){
		$this->nomesquadra=$value;
	}

}